<?php

namespace Votacao\Model;

use Ferramentas\Model\AModel;

/**
 * Class ProjetoLei.
 *
 * @package namespace Votacao\Model;
 */
class ProjetoLei extends AModel
{
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'numero_lei',
        'titulo',
        'descricao',
        'data_votacao',
        'status',
    ];

    protected $date = [
        'data_votacao',
    ];

    public function presencas()
    {
        return $this->hasMany(ProjetoLeiPresenca::class);
    }

    public function votacao()
    {
        return $this->hasMany(ProjetoLeiVotacao::class);
    }

    public function getOpcao(string $opcao)
    {
        if (!key_exists($opcao, \Votacao\Enum\VotacaoOpcao::lists())) {
            return 0;
        }

        if ($opcao == \Votacao\Enum\VotacaoOpcao::ABSTENCAO) {
            return $this->getAbstencao();
        }

        $query = $this->join('projeto_lei_votacoes', 'projeto_leis.id', 'projeto_lei_votacoes.projeto_lei_id');
        $query->where('projeto_lei_id', $this->id);
        $query->where('opcao', $opcao);

        return $query;
    }

    public function getPresencas()
    {
        $query = $this->join('users', 'projeto_leis.data_votacao', '>=', 'users.created_at');
        $query->join('projeto_lei_presencas', 'projeto_leis.id', 'projeto_lei_presencas.projeto_lei_id');

        $query->where('users.tipo_usuario', \Votacao\Enum\TipoUsuario::PARLAMENTAR);
        $query->where('projeto_lei_id', $this->id);

        return $query;
    }

    public function getQuorum()
    {
        $query = $this->join('users', 'projeto_leis.data_votacao', '>=', 'users.created_at');
        $query->join('partidos', 'users.partido_id', 'partidos.id');
        $query->leftJoin('projeto_lei_votacoes', function ($query) {

            $query->where('projeto_lei_votacoes.projeto_lei_id', \DB::raw('`projeto_leis`.`id`'));
            $query->where('projeto_lei_votacoes.usuario_id',\DB::raw('`users`.`id`'));

            return $query;
        });
        $query->where('users.tipo_usuario', \Votacao\Enum\TipoUsuario::PARLAMENTAR);
        $query->where('projeto_leis.id', $this->id);

        return $query;
    }

    public function getAbstencao()
    {

        $query = $this->join('users', 'projeto_leis.data_votacao', '>=', 'users.created_at');
        $query->leftJoin('projeto_lei_votacoes', function ($query) {
            $query->where('projeto_lei_votacoes.projeto_lei_id', \DB::raw('`projeto_leis`.`id`'));
            $query->where('projeto_lei_votacoes.usuario_id',\DB::raw('`users`.`id`'));
            return $query;
        });

        $query->where(function ($query) {

            $query->where('projeto_lei_votacoes.opcao', \Votacao\Enum\VotacaoOpcao::ABSTENCAO);
            $query->orWhereNull('projeto_lei_votacoes.id');

            return $query;
        });

        $query->where('users.tipo_usuario', \Votacao\Enum\TipoUsuario::PARLAMENTAR);
        $query->where('projeto_leis.id', $this->id);

        return $query;

    }
}
