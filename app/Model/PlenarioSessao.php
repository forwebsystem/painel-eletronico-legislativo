<?php

namespace Votacao\Model;

use Ferramentas\Model\AModel;
use Votacao\User;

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

    public function presencas()
    {
        return $this->hasMany(SessaoPresenca::class);
    }

    public function presencaUsuario(User $user)
    {
        return $this->presencas()->where('usuario_id', $user->id)->first();
    }
}
