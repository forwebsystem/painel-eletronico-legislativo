<?php

namespace Votacao\Model;

use Ferramentas\Model\AModel;
use Votacao\Enum\TipoUsuario;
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

    public function sessaoPresencas()
    {
        return SessaoPresenca::from('users')
            ->select(['sessao_presencas.*', 'users.id as usuario_id'])
            ->leftJoin(
                'sessao_presencas',
                fn ($query) => $query
                    ->where('users.id', \DB::raw('`sessao_presencas`.`usuario_id`'))
                    ->where('plenario_sessao_id', $this->id)
            )
            ->where('users.tipo_usuario', TipoUsuario::PARLAMENTAR)
            ->where(
                fn ($query) =>
                $query->where('sessao_presencas.plenario_sessao_id', $this->id)
                    ->orWhereNull('sessao_presencas.id')
            )
            ->orderBy('users.name', 'ASC');
    }

    public function presencaUsuario(User $user)
    {
        return $this->presencas()->where('usuario_id', $user->id)->first();
    }
}
