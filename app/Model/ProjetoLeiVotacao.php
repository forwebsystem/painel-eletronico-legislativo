<?php

namespace Votacao\Model;

use Ferramentas\Model\AModel;

/**
 * Class ProjetoLeiVotacao.
 *
 * @package namespace Votacao\Model;
 */
class ProjetoLeiVotacao extends AModel
{

    protected $table = 'projeto_lei_votacoes';
    
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'projeto_lei_id',
        'usuario_id',
        'opcao',
        'ip_address',
        'user_agent'
    ];

}
