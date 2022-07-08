<?php

namespace Votacao\Model;

use Ferramentas\Model\AModel;

class PlenarioSessao extends AModel
{
    protected $table = 'plenario_sessoes';

    protected $fillable = [
        'titulo',
        'descricao',
        'data_inicio',
        'data_fim',
        'status',
    ];

    protected $dates = [
        'data_inicio',
        'data_fim',
    ];
}
