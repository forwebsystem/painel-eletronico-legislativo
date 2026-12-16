# Resultado: json-prod-sem-opcache

10 vereadores, 3 teloes, 2 rodadas (projetos 3141, 3142), hold 60s, votos espalhados em 20s. Duracao medida: 124s. Erros: **0**.

## CPU / memoria dos containers
| container | CPU media % | CPU p95 % | CPU max % | Mem media MiB | Mem max MiB |
|---|---|---|---|---|---|
| painel_legislativo_app | 56.5 | 113.6 | 197.7 | 384 | 648 |
| devserver_mysql | 4.1 | 7.3 | 15.4 | 616 | 616 |

## Requisicoes ao Apache
| tipo | total | req/s medio | pico req/s | 5xx |
|---|---|---|---|---|
| **todas** | 1028 | 8.3 | 27 | - |
| painel | 18 | 0.1 | 7 | 0 |
| assets | 0 | 0.0 | 0 | 0 |
| outros | 1010 | 8.1 | 21 | 0 |

## Latencia clique -> voto visivel (ms; todas as amostras voto x telao)
| medida | n | media | p95 | max |
|---|---|---|---|---|
| painel-votacao | 60 | 723 | 1171 | 1353 |
| painel-total | 60 | 731 | 1212 | 1250 |
| resposta POST /votar | 20 | 119 | 224 | 320 |

## Erros
nenhum
