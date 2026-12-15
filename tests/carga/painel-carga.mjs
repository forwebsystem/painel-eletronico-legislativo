// Teste de carga/fluxo do painel de votacao. Veja README.md.
import { chromium } from 'playwright';
import { execFileSync, execFile } from 'node:child_process';
import { promisify } from 'node:util';
const execA = promisify(execFile); // stats assincrono: execFileSync travaria o event loop do Playwright
import { mkdirSync, writeFileSync } from 'node:fs';

const env = (k, d) => process.env[k] ?? d;
const C = {
  base: env('BASE_URL', 'http://localhost:8090').replace(/\/$/, ''),
  vereadores: +env('VEREADORES', 10),
  teloes: +env('TELOES', 3),
  projetos: env('PROJETO_IDS', '3141,3142').split(',').map(s => s.trim()),
  spread: +env('SPREAD_S', 20),      // votos espalhados em 0..SPREAD_S
  hold: +env('HOLD_S', 60),          // duracao de cada rodada
  headed: ['1', 'true'].includes(env('HEADED', '')),
  label: env('LABEL', 'baseline'),
  app: env('APP_CONTAINER', 'painel_legislativo_app'),
  db: env('DB_CONTAINER', 'devserver_mysql'),
  dbPass: env('DB_PASS', 'root'), dbName: env('DB_NAME', 'painel_legislativo'),
  adminUser: env('ADMIN_USER', 'admin'), senha: env('SENHA', '123456'),
  reset: env('RESET', '1') === '1',
  outDir: env('OUT_DIR', new URL('./resultados/', import.meta.url).pathname),
};

// ---- PONTO UNICO DE AJUSTE: como o voto aparece nos paineis ----------------
const SEL = {
  botaoVoto: '[data-tipo=votar]',                 // botao no /home do vereador (value 1=NAO 2=SIM 3=ABS)
  linhaVereador: '.description-block',            // painel-votacao: um bloco por vereador ("NOME - SIGLA")
  textoVereador: 'h5',
  totalBloco: '.description-block',               // painel-total: blocos SIM / NÃO / Abstenção / Quorum
  totalTexto: '.description-text',
  totalValor: '.description-header',
};
const OPCOES = { '1': { classe: 'bg-red', total: 'NÃO' }, '2': { classe: 'bg-green', total: 'SIM' }, '3': { classe: 'bg-yellow', total: 'ABSTENÇÃO' } };
// Le o estado do painel-votacao: { "NOME": "bg-green", ... }
const lerVotacao = (sel) => {
  const r = {};
  document.querySelectorAll(sel.linhaVereador).forEach(b => {
    const t = (b.querySelector(sel.textoVereador)?.textContent || '').trim();
    const nome = t.split(' - ')[0].trim();
    r[nome] = [...b.classList].find(c => c.startsWith('bg-')) || '';
  });
  return r;
};
// Le o estado do painel-total: { "SIM": n, "NÃO": n, "ABSTENÇÃO": n, "QUORUM": n }
const lerTotal = (sel) => {
  const r = {};
  document.querySelectorAll(sel.totalBloco).forEach(b => {
    const k = (b.querySelector(sel.totalTexto)?.textContent || '').trim().toUpperCase();
    const v = parseInt((b.querySelector(sel.totalValor)?.textContent || '').trim(), 10);
    if (k) r[k] = v;
  });
  return r;
};
// -------------------------------------------------------------------------------

const sleep = ms => new Promise(r => setTimeout(r, ms));
const now = () => performance.now();
const erros = [];
const err = (m) => { erros.push(m); console.error('ERRO:', m); };
const sql = (q) => execFileSync('docker', ['exec', C.db, 'mysql', '--default-character-set=utf8mb4', `-uroot`, `-p${C.dbPass}`, C.dbName, '-N', '-B', '-e', q], { encoding: 'utf8', stdio: ['ignore', 'pipe', 'ignore'] }).trim();

function resetDb() {
  const ids = C.projetos.join(',');
  sql(`delete from projeto_lei_votacoes where projeto_lei_id in (${ids}); delete from projeto_lei_presencas where projeto_lei_id in (${ids}); update projeto_leis set status='AG', data_votacao=CURDATE() where id in (${ids}); update projeto_leis set status='FL' where status='EV';`);
}

async function login(browser, usuario) {
  const ctx = await browser.newContext();
  const page = await ctx.newPage();
  await page.goto(C.base + '/login');
  await page.fill('input[name=email]', usuario);
  await page.fill('input[name=password]', C.senha);
  await Promise.all([page.waitForURL(u => !u.pathname.endsWith('/login'), { timeout: 60000 }), page.click('button[type=submit]')]);
  return { ctx, page, usuario };
}

// ---- monitores ----
function startStats() {
  const out = []; let on = true;
  const loop = (async () => {
    while (on) {
      const t = Date.now();
      try {
        const { stdout: txt } = await execA('docker', ['stats', '--no-stream', '--format', '{{.Name}}|{{.CPUPerc}}|{{.MemUsage}}', C.app, C.db]);
        for (const l of txt.trim().split('\n')) {
          const [name, cpu, mem] = l.split('|');
          out.push({ t, name, cpu: parseFloat(cpu), memMiB: toMiB(mem.split('/')[0]) });
        }
      } catch (e) { /* ignora amostra perdida */ }
      await sleep(Math.max(0, 1000 - (Date.now() - t)));
    }
  })();
  return { out, stop: async () => { on = false; await loop; } };
}
const toMiB = s => { const m = s.trim().match(/([\d.]+)\s*(\w+)/); const f = { B: 1 / 1048576, KiB: 1 / 1024, MiB: 1, GiB: 1024 }[m[2]] ?? 1; return +m[1] * f; };

const pct = (a, p) => { if (!a.length) return null; const s = [...a].sort((x, y) => x - y); return s[Math.min(s.length - 1, Math.ceil(p / 100 * s.length) - 1)]; };
const avg = a => a.length ? a.reduce((x, y) => x + y, 0) / a.length : null;
const f = (n, d = 1) => n == null ? '-' : n.toFixed(d);
const statsOf = a => ({ n: a.length, avg: avg(a), p95: pct(a, 95), max: a.length ? Math.max(...a) : null });

function parseAccessLog(sinceIso) {
  const raw = execFileSync('docker', ['logs', '--since', sinceIso, C.app], { encoding: 'utf8', stdio: ['ignore', 'pipe', 'pipe'], maxBuffer: 1 << 28 });
  const reqs = [];
  const re = /^(\S+) \S+ \S+ \[([^\]]+)\] "(\S+) (\S+) [^"]*" (\d+)/;
  for (const l of raw.split('\n')) {
    const m = l.match(re); if (!m || m[1] === '127.0.0.1') continue;
    const [d, mon, y, h, mi, s] = m[2].match(/(\d+)\/(\w+)\/(\d+):(\d+):(\d+):(\d+)/).slice(1);
    const t = Date.parse(`${d} ${mon} ${y} ${h}:${mi}:${s} UTC`);
    const path = m[4].split('?')[0];
    const tipo = /\/painel-(votacao|total)/.test(path) ? 'painel' : /\.(css|js|png|jpe?g|gif|svg|ico|woff2?|ttf|eot|map|webp)$/i.test(path) ? 'assets' : 'outros';
    reqs.push({ t, tipo, status: +m[5], path });
  }
  return reqs;
}

// ---- principal ----
async function main() {
  mkdirSync(C.outDir, { recursive: true });
  if (C.reset) resetDb();
  const vers = sql(`select id,email,name from users where tipo_usuario='PL' order by id limit ${C.vereadores}`).split('\n').map(l => { const [id, email, name] = l.split('\t'); return { id, email, name }; });
  if (vers.length < C.vereadores) throw new Error('vereadores insuficientes no banco');

  // HEADED=1 mostra só os telões (painéis de apuração); admin e vereadores rodam ocultos
  const browser = await chromium.launch({ headless: true });
  const telaBrowser = C.headed ? await chromium.launch({ headless: false, args: ['--start-maximized'] }) : browser;
  console.log('login...');
  const admin = await login(browser, C.adminUser);
  const telList = []; for (let i = 0; i < C.teloes; i++) telList.push(await login(telaBrowser, C.adminUser)); // login sequencial: setup nao deve competir com a medicao
  // pageerror 'parents' = bug conhecido do app (carregarConteudoGadget indefinido apos votar): ignorado
  const vs = []; for (const v of vers) { const s = await login(browser, v.email); Object.assign(s, v); s.page.on('pageerror', e => { if (!/parents/.test(e.message)) err(`pageerror ${v.email}: ${e.message}`); }); vs.push(s); }
  await Promise.all(vs.map(v => v.page.goto(C.base + '/home')));
  const teloes = telList.map((t, i) => ({ ...t, i, vot: null, tot: null }));

  const sinceIso = new Date().toISOString();
  const stats = startStats();
  const tStart = Date.now();
  const rodadas = [];
  const latencias = []; // {rodada,user,opcao,telao,painel,ms}

  for (const [ri, pid] of C.projetos.entries()) {
    console.log(`rodada ${ri + 1}/${C.projetos.length} projeto ${pid}`);
    // abre votacao (admin)
    await admin.page.goto(`${C.base}/admin/projeto-lei/${pid}/avanca-projeto/EV`);
    // (re)abre janelas dos teloes
    for (const t of teloes) {
      await Promise.all([t.vot?.close(), t.tot?.close()].filter(Boolean));
      t.vot = await t.ctx.newPage(); t.tot = await t.ctx.newPage();
      for (const p of [t.vot, t.tot]) {
        p.on('response', r => { if (r.url().includes('/painel-') && r.status() >= 400) err(`telao${t.i} HTTP ${r.status()} ${r.url()}`); });
      }
      await Promise.all([t.vot.goto(`${C.base}/admin/projeto-lei/${pid}/painel-votacao`), t.tot.goto(`${C.base}/admin/projeto-lei/${pid}/painel-total`)]);
      if (!/painel-votacao/.test(t.vot.url())) err(`telao${t.i}: painel-votacao redirecionou (projeto ${pid} nao esta em votacao?) -> ${t.vot.url()}`);
    }
    console.log('  janelas abertas');
    const t0 = now(); const ini = Date.now();
    const votos = []; const clicksPorOpcao = { '1': 0, '2': 0, '3': 0 };
    let fim = false;

    // watchers dos teloes
    const watchers = teloes.map(async t => {
      while (!fim) {
        const pend = votos.filter(v => v.clicado && !(v.vis[t.i]?.painel) );
        const [vst, tst] = await Promise.all([
          t.vot.evaluate(lerVotacao_s, SEL).catch(() => null),
          t.tot.evaluate(lerTotal_s, SEL).catch(() => null),
        ]);
        const ts = now();
        for (const v of votos) {
          if (!v.clicado) continue;
          v.vis[t.i] ??= {};
          if (vst && v.vis[t.i].votacao == null && vst[v.nome] === OPCOES[v.opcao].classe) v.vis[t.i].votacao = ts - v.t0;
          if (tst && v.vis[t.i].total == null && (tst[OPCOES[v.opcao].total] ?? 0) >= v.ordinal) v.vis[t.i].total = ts - v.t0;
        }
        await sleep(100);
      }
    });

    // vereadores votam
    const votam = vs.map(async v => {
      await sleep(Math.random() * C.spread * 1000);
      const opcao = String(1 + Math.floor(Math.random() * 3));
      try {
        const btn = v.page.locator(`${SEL.botaoVoto}[value="${opcao}"]`).first();
        await btn.waitFor({ state: 'visible', timeout: 30000 });
        const reg = { user: v.email, nome: v.name, opcao, vis: [], clicado: false };
        votos.push(reg);
        const resp = v.page.waitForResponse(r => r.url().includes('/votar') && r.request().method() === 'POST', { timeout: 30000 });
        reg.ordinal = ++clicksPorOpcao[opcao]; reg.t0 = now(); reg.clicado = true;
        await btn.click();
        const r = await resp; const j = await r.json().catch(() => ({}));
        reg.tResp = now() - reg.t0;
        if (r.status() !== 200 || j.valid !== true) err(`voto ${v.email} status ${r.status()} ${j.mensagem || ''}`);
      } catch (e) { err(`vereador ${v.email}: ${e.message.split('\n')[0]}`); }
    });
    await Promise.all(votam); console.log('  votos enviados');

    // espera confirmacao em todos os paineis (max 30s) e completa o hold
    const limite = now() + 30000;
    const completo = () => votos.every(v => v.clicado === false || teloes.every(t => v.vis[t.i]?.votacao != null && v.vis[t.i]?.total != null));
    while (!completo() && now() < limite) await sleep(100);
    const restante = C.hold * 1000 - (now() - t0);
    if (restante > 0) await sleep(restante);
    fim = true; await Promise.all(watchers);

    for (const v of votos) for (const t of teloes) for (const painel of ['votacao', 'total']) {
      const ms = v.vis[t.i]?.[painel];
      if (ms == null) err(`voto ${v.user} nao apareceu em painel-${painel} do telao${t.i} (rodada ${ri + 1})`);
      else latencias.push({ rodada: ri + 1, user: v.user, opcao: v.opcao, telao: t.i, painel, ms });
    }
    rodadas.push({ rodada: ri + 1, projeto: pid, inicio: ini, fim: Date.now(), votos: votos.length, respMs: votos.map(v => v.tResp) });
    await admin.page.goto(`${C.base}/admin/projeto-lei/${pid}/avanca-projeto/FL`);
  }

  const tEnd = Date.now();
  await stats.stop();
  const reqs = parseAccessLog(sinceIso).filter(r => r.t >= tStart - 1000 && r.t <= tEnd + 1000);
  await browser.close();
  if (telaBrowser !== browser) await telaBrowser.close();
  if (C.reset) resetDb();

  // ---- agregacao ----
  const dur = (tEnd - tStart) / 1000;
  const porTipo = {};
  for (const tipo of ['painel', 'assets', 'outros']) {
    const l = reqs.filter(r => r.tipo === tipo); const seg = {};
    l.forEach(r => { const k = Math.floor(r.t / 1000); seg[k] = (seg[k] || 0) + 1; });
    porTipo[tipo] = { total: l.length, reqPorSeg: l.length / dur, pico: Math.max(0, ...Object.values(seg)), erros5xx: l.filter(r => r.status >= 500).length };
  }
  const rps = {}; reqs.forEach(r => { const k = Math.floor(r.t / 1000); rps[k] = (rps[k] || 0) + 1; });
  const cont = { total: reqs.length, reqPorSeg: reqs.length / dur, pico: Math.max(0, ...Object.values(rps)), porTipo };
  const cpuMem = {};
  for (const name of [C.app, C.db]) {
    const a = stats.out.filter(s => s.name === name);
    cpuMem[name] = { amostras: a.length, cpu: { avg: avg(a.map(s => s.cpu)), p95: pct(a.map(s => s.cpu), 95), max: a.length ? Math.max(...a.map(s => s.cpu)) : null }, memMiB: { avg: avg(a.map(s => s.memMiB)), max: a.length ? Math.max(...a.map(s => s.memMiB)) : null } };
  }
  const lat = { votacao: statsOf(latencias.filter(l => l.painel === 'votacao').map(l => l.ms)), total: statsOf(latencias.filter(l => l.painel === 'total').map(l => l.ms)), respostaVotar: statsOf(rodadas.flatMap(r => r.respMs).filter(x => x != null)) };
  const resultado = { label: C.label, data: new Date(tStart).toISOString(), config: { ...C, outDir: undefined }, duracaoS: dur, rodadas: rodadas.map(({ respMs, ...r }) => r), contagemRequisicoes: cont, cpuMem, latenciaMs: lat, erros, nErros: erros.length, latencias, statsRaw: stats.out };

  const stamp = new Date(tStart).toISOString().slice(0, 10) + '-' + new Date(tStart).toISOString().slice(11, 19).replace(/:/g, '');
  const base = `${C.outDir}/${stamp}-${C.label}`;
  writeFileSync(base + '.json', JSON.stringify(resultado, null, 1));
  const L = (n, s) => `| ${n} | ${s.n} | ${f(s.avg, 0)} | ${f(s.p95, 0)} | ${f(s.max, 0)} |`;
  const md = `# Resultado: ${C.label}

${C.vereadores} vereadores, ${C.teloes} teloes, ${C.projetos.length} rodadas (projetos ${C.projetos.join(', ')}), hold ${C.hold}s, votos espalhados em ${C.spread}s. Duracao medida: ${f(dur, 0)}s. Erros: **${erros.length}**.

## CPU / memoria dos containers
| container | CPU media % | CPU p95 % | CPU max % | Mem media MiB | Mem max MiB |
|---|---|---|---|---|---|
${Object.entries(cpuMem).map(([n, c]) => `| ${n} | ${f(c.cpu.avg)} | ${f(c.cpu.p95)} | ${f(c.cpu.max)} | ${f(c.memMiB.avg, 0)} | ${f(c.memMiB.max, 0)} |`).join('\n')}

## Requisicoes ao Apache
| tipo | total | req/s medio | pico req/s | 5xx |
|---|---|---|---|---|
| **todas** | ${cont.total} | ${f(cont.reqPorSeg)} | ${cont.pico} | - |
${Object.entries(porTipo).map(([t, p]) => `| ${t} | ${p.total} | ${f(p.reqPorSeg)} | ${p.pico} | ${p.erros5xx} |`).join('\n')}

## Latencia clique -> voto visivel (ms; todas as amostras voto x telao)
| medida | n | media | p95 | max |
|---|---|---|---|---|
${L('painel-votacao', lat.votacao)}
${L('painel-total', lat.total)}
${L('resposta POST /votar', lat.respostaVotar)}

## Erros
${erros.length ? erros.slice(0, 30).map(e => '- ' + e).join('\n') : 'nenhum'}
`;
  writeFileSync(base + '.md', md);
  console.log(md); console.log('gravado em', base + '.{json,md}');
}

// funcoes serializaveis para page.evaluate (precisam ser autocontidas)
const lerVotacao_s = new Function('sel', `return (${lerVotacao.toString()})(sel)`);
const lerTotal_s = new Function('sel', `return (${lerTotal.toString()})(sel)`);

main().catch(e => { console.error(e); process.exit(1); });
