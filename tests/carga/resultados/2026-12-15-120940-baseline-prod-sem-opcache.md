# Resultado: baseline-prod-sem-opcache

10 vereadores, 3 teloes, 2 rodadas (projetos 3141, 3142), hold 60s, votos espalhados em 20s. Duracao medida: 124s. Erros: **0**.

## CPU / memoria dos containers
| container | CPU media % | CPU p95 % | CPU max % | Mem media MiB | Mem max MiB |
|---|---|---|---|---|---|
| painel_legislativo_app | 54.7 | 105.8 | 200.6 | 409 | 650 |
| devserver_mysql | 4.6 | 8.8 | 17.5 | 616 | 617 |

## Requisicoes ao Apache
| tipo | total | req/s medio | pico req/s | 5xx |
|---|---|---|---|---|
| **todas** | 1040 | 8.4 | 23 | - |
| painel | 688 | 5.5 | 6 | 0 |
| assets | 0 | 0.0 | 0 | 0 |
| outros | 352 | 2.8 | 17 | 0 |

## Latencia clique -> voto visivel (ms; todas as amostras voto x telao)
| medida | n | media | p95 | max |
|---|---|---|---|---|
| painel-votacao | 60 | 776 | 1245 | 1283 |
| painel-total | 60 | 805 | 1245 | 1362 |
| resposta POST /votar | 20 | 112 | 154 | 172 |

## Erros
nenhum
