# Teste de carga do painel de votacao

Simula N vereadores votando e M telões (painel-votacao + painel-total) com Chromium (Playwright), e mede latencia clique -> voto visivel nos paineis, CPU/mem dos containers e requisicoes ao Apache. Usado para comparar linha de base x otimizacao (`LABEL`).

## Pre-requisitos
- App em `BASE_URL` (padrao http://localhost:8090), containers `painel_legislativo_app` (Apache, log no `docker logs`) e `devserver_mysql` (root/root, db `painel_legislativo`); `docker` acessivel ao usuario.
- Senha `123456` em todos os usuarios (so no banco local).
- Dois projetos de teste (`CARGA-1`/`CARGA-2`, ids 3141 e 3142, status `AG`, `data_votacao` = hoje). Perfis: admin `admin` (abre/fecha votacao e serve de telao), 25 parlamentares (`tipo_usuario='PL'`) votam.
- Node 18+: `cd tests/carga`, instalar dependencias (`npm install`) e baixar o browser (`npx playwright install chromium`).

## Rodar
```
LABEL=baseline node painel-carga.mjs
```
Env: `BASE_URL`, `VEREADORES=10`, `TELOES=3`, `PROJETO_IDS=3141,3142` (1 rodada por id), `SPREAD_S=20` (votos espalhados), `HOLD_S=60` (duracao da rodada), `HEADED=1`, `LABEL`, `APP_CONTAINER`, `DB_CONTAINER`, `DB_PASS`, `DB_NAME`, `RESET=1` (limpa antes e depois), `OUT_DIR`.
Saida: `resultados/<data>-<LABEL>.json` (tudo, incl. amostras) e `.md` (resumo).

## O que mede
- CPU/mem do app e do mysql (`docker stats` a cada 1s, so durante as rodadas).
- Requisicoes ao Apache (docker logs): req/s medio e pico, por tipo `painel` (painel-votacao/total), `assets`, `outros`. Cada contexto baixa os assets no login (fora da janela medida), entao `assets` tende a 0.
- Latencia clique -> voto visivel em cada telao, por painel (polling do DOM a cada 100ms) + tempo de resposta do POST `/votar`. painel-total: considera visivel quando o contador da opcao >= ordem do clique (aproximacao).
- Erros: HTTP >= 400 nos paineis, voto recusado, voto que nao aparece em 30s, erros JS. (O erro JS `parents` apos votar e bug conhecido do app e e ignorado.)

Seletores/leitura do DOM do painel ficam no bloco `SEL` + `lerVotacao`/`lerTotal` no topo do script; se a otimizacao mudar o HTML dos paineis (ex: JSON), ajuste so ali.

## Resetar o banco
O proprio script ja reseta no inicio e no fim (`RESET=1`). Manualmente:
```sql
delete from projeto_lei_votacoes where projeto_lei_id in (3141,3142);
delete from projeto_lei_presencas where projeto_lei_id in (3141,3142);
update projeto_leis set status='AG', data_votacao=CURDATE() where id in (3141,3142);
update projeto_leis set status='FL' where status='EV';  -- so um projeto pode estar em votacao
```
Recriar projetos de teste: `insert into projeto_leis (numero_lei,titulo,descricao,data_votacao,status,created_at,updated_at) values ('CARGA-1','[CARGA] Projeto de teste 1','teste',CURDATE(),'AG',now(),now()),('CARGA-2','[CARGA] Projeto de teste 2','teste',CURDATE(),'AG',now(),now());`
Senha de todos: `update users set password='<bcrypt de 123456>';`
