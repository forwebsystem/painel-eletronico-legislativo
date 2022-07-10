<?php

namespace Votacao\Model;

use Ferramentas\Model\AModel;
use Votacao\User;

class QuestaoOrdem extends AModel
{
    protected $table = 'questao_ordens';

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

    public function pedidos()
    {
        return $this->hasMany(OrdemPedido::class);
    }

    public function pedidoUsuario(User $user)
    {
        return $this->pedidos()->where('usuario_id', $user->id)->get() ;
    }
}
