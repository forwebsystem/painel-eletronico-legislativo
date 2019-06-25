<?php

namespace Votacao\Model;

use Ferramentas\Model\AModel;

/**
 * Class ProjetoLeiPresenca.
 *
 * @package namespace Votacao\Model;
 */
class ProjetoLeiPresenca extends AModel 
{

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'projeto_lei_id',
        'usuario_id',
        'ip_address',
        'user_agent',
    ];

}
