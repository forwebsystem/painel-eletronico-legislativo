<?php

namespace Votacao\RegraDeNegocio;

use Votacao\Model\ProjetoLei as ProjetoLeiModel;
use Votacao\Repositories\ProjetoLeiPresencaRepository;
use Votacao\Repositories\ProjetoLeiVotacaoRepository;


class ProjetoLei
{

    private $repositorio;

    public function __construct()
    {
        $this->repositorio = \app(\Votacao\Repositories\ProjetoLeiRepository::class);
    }

    public function getProjetoLeiEmVotacao()
    {
        $projetosEmVotacao = $this->repositorio
            ->scopeQuery(function ($query) {
                return $query
                ->leftJoin('projeto_lei_presencas', function($query){
                    return $query->where('projeto_lei_id', 'projeto_leis.id')
                                ->where('usuario_id', \Auth::user()->id );
                } );
            })
            ->findWhere(
                [
                    'status' => \Votacao\Enum\StatusProjeto::EM_VOTACAO,
                ],
                ['projeto_leis.*', 'projeto_lei_presencas.created_at as data_presenca']
            )
            ->first()
        ;

        return $projetosEmVotacao;
    }

    public function registrarPresenca(ProjetoLeiModel $projetoLei)
    {

        $projetoLeiPresencaRepository = \app(ProjetoLeiPresencaRepository::class);

        $presencaRegistrada = $projetoLeiPresencaRepository
            ->findWhere([
                'projeto_lei_id' => $projetoLei->id,
                'usuario_id' => \Auth::user()->id,
            ])
            ->first();

        if (!is_null($presencaRegistrada)) {
            return $presencaRegistrada;
        }

        $dados = [
            'projeto_lei_id' => $projetoLei->id,
            'usuario_id' => \Auth::user()->id,
            'ip_address' => \OwenIt\Auditing\Resolvers\IpAddressResolver::resolve(),
            'user_agent' => \OwenIt\Auditing\Resolvers\UserAgentResolver::resolve(),
        ];

        return $projetoLeiPresencaRepository->create($dados);
    }

    public function getProjetoVotacao(ProjetoLeiModel $projetoLei)
    {
        $projetoLeiVotacaoRepository = app(ProjetoLeiVotacaoRepository::class);
        
        return $projetoLeiVotacaoRepository
            ->findWhere([
                'projeto_lei_id' => $projetoLei->id,
                'usuario_id' => \Auth::user()->id,
            ])
            ->first();
    }

}
