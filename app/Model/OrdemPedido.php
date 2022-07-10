<?php

namespace Votacao\Model;

use Ferramentas\Model\AModel;

/**
 * Class OrdemPedido.
 *
 * @package namespace Votacao\Model;
 */
class OrdemPedido extends AModel 
{

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'ordem',
        'questao_ordem_id',
        'usuario_id',
        'ip_address',
        'user_agent',
    ];

    public function questaoOrdem()
    {
      return $this->belongsTo(QuestaoOrdem::class);
    }

    public function usuario()
    {
        return $this->belongsTo(Usuario::class);
    }

}
