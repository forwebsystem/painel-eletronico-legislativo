# Resultado: baseline-prodlike

10 vereadores, 3 teloes, 2 rodadas (projetos 3141, 3142), hold 60s, votos espalhados em 20s. Duracao medida: 122s. Erros: **0**.

## CPU / memoria dos containers
| container | CPU media % | CPU p95 % | CPU max % | Mem media MiB | Mem max MiB |
|---|---|---|---|---|---|
| painel_legislativo_app | 11.5 | 22.2 | 25.0 | 143 | 202 |
| devserver_mysql | 4.8 | 10.6 | 15.7 | 613 | 617 |

## Requisicoes ao Apache
| tipo | total | req/s medio | pico req/s | 5xx |
|---|---|---|---|---|
| **todas** | 1040 | 8.5 | 24 | - |
| painel | 715 | 5.9 | 7 | 0 |
| assets | 0 | 0.0 | 0 | 0 |
| outros | 325 | 2.7 | 18 | 0 |

## Latencia clique -> voto visivel (ms; todas as amostras voto x telao)
| medida | n | media | p95 | max |
|---|---|---|---|---|
| painel-votacao | 60 | 647 | 1112 | 1178 |
| painel-total | 60 | 580 | 1011 | 1102 |
| resposta POST /votar | 20 | 45 | 61 | 63 |

## Erros
nenhum
