# Comparativo: baseline (reload de pagina) x json (polling `painel-dados`)

Mesmos parametros: 10 vereadores, 3 telões, 2 rodadas, hold 60s, intervalo 1s.

| metrica | baseline | json |
|---|---|---|
| CPU app media % | 118.9 | 117.1 |
| CPU app p95 % | 231.6 | 237.3 |
| CPU app max % | 460.9 | 261.4 |
| CPU mysql media % | 7.2 | 3.5 |
| CPU mysql p95 % | 11.8 | 8.4 |
| req/s total (medio) | 10.4 | 16.3 |
| req/s paginas painel (HTML) | 5.1 | 0.2 |
| req/s `painel-dados` (JSON, em "outros") | - | ~10.8 |
| bytes/s | nao medido | nao medido |
| latencia clique->painel-votacao media/p95/max (ms) | 973 / 1571 / 1705 | 690 / 1166 / 1253 |
| latencia clique->painel-total media/p95/max (ms) | 952 / 1459 / 1985 | 685 / 1133 / 1207 |
| POST /votar media/p95/max (ms) | 203 / 324 / 454 | 110 / 131 / 151 |
| erros | 0 | 0 |

Conclusao:
- Latencia de voto visivel caiu ~30% (media ~970 -> ~690 ms) e o POST /votar ~45%; picos de CPU do app cairam (max 461% -> 261%) e MySQL caiu pela metade.
- A CPU media do app ficou igual: cada poll JSON ainda sobe o Laravel (sessao, auth, middlewares) e o numero de requisicoes subiu (10 -> 16 req/s); o ganho vem de payload menor, sem render Blade/N queries da pagina, e do cache de 1s.
- Para reduzir CPU media de verdade o proximo passo e baratear o request (rota sem sessao/middlewares pesados, OPcache, ou SSE/WebSocket), nao so trocar reload por JSON.

## Rodada 2: ambiente parecido com prod (APP_DEBUG=false, sem Debugbar, OPcache ligado)

A rodada 1 foi com APP_DEBUG=true, então o Debugbar estava ativo: ~1800 requisições a `/_debugbar/open` e sem OPcache. Isso inflou a CPU cerca de 10x.

| métrica | baseline-prodlike | json-prodlike |
|---|---|---|
| CPU app média / p95 / max % | 11.5 / 22.2 / 25.0 | 8.7 / 20.3 / 32.2 |
| CPU mysql média / p95 % | 4.8 / 10.6 | 3.8 / 13.8 |
| req/s de páginas de painel (HTML) | 5.9 | 0.2 |
| latência clique→painel-votacao média / p95 (ms) | 647 / 1112 | 566 / 1036 |
| latência clique→painel-total média / p95 (ms) | 580 / 1011 | 590 / 1049 |
| erros | 0 | 0 |

Conclusões:
- O que mais pesa é a configuração: Debugbar/APP_DEBUG e a falta de OPcache multiplicam a CPU por ~10.
- Com o ambiente correto, o JSON reduz ~25% da CPU média do app e praticamente elimina as recargas de HTML, sem piorar a latência.
- A carga que sobra vem principalmente de `gadgets/html/Votacao` (a home do vereador, recarregada a cada 5s).

## Rodada 3: flags de prod (APP_ENV=production, APP_DEBUG=false, file cache/session), 2 CPUs, com e sem OPcache

| cenário | CPU app média / p95 / max % | latência painel-votacao média / p95 (ms) | POST /votar média (ms) |
|---|---|---|---|
| reload de página, sem OPcache (= prod hoje) | 54.7 / 105.8 / 200.6 | 776 / 1245 | 112 |
| JSON, sem OPcache | 56.5 / 113.6 / 197.7 | 723 / 1171 | 119 |
| reload de página, com OPcache (rodada 2) | 11.5 / 22.2 / 25.0 | 647 / 1112 | 45 |
| JSON, com OPcache (rodada 2) | 8.7 / 20.3 / 32.2 | 566 / 1036 | 44 |

Conclusões:
- Sem OPcache, o JSON não reduz CPU: o custo de cada requisição é dominado pela compilação do Laravel, e o número de requisições por segundo é parecido.
- O OPcache corta ~5x a CPU do app. É a mudança de maior impacto.
- O JSON só reduz CPU (~25%) com o OPcache ligado. Ele também tira as recargas de página e diminui a latência.
