<?php

namespace Votacao\Http\Controllers;

use Ferramentas\Http\Controllers\AController;
use Votacao\Http\Requests\PlenarioSessaoRequest;
use Votacao\Model\PlenarioSessao;
use Votacao\Repositories\PlenarioSessaoRepository;
use Votacao\Repositories\PlenarioSessaoPresencaRepository;

class PlenarioSessaoController extends AController
{

    /**
     * UsuarioController constructor.
     * @param $repository
     */
    public function __construct(PlenarioSessaoRepository $repository)
    {
        $this->repository = $repository;
        $this->route = 'admin.plenarioSessao';
    }

    public function edit($id)
    {
        try {
            $entity = $this->repository->find($id);

            return view("{$this->route}.edit", compact('entity'));

        } catch (\Exception $exception) {
            return redirect()->route("{$this->route}.index");
        }
    }

    public function store(PlenarioSessaoRequest $request)
    {
        return parent::storeRepositoty($request);
    }

    public function update(PlenarioSessaoRequest $request, $id)
    {
        return parent::updateRepository($request, $id);
    }

    /* public function registrarPresenca(PlenarioSessao $plenarioSessao, PlenarioSessaoPresencaRepository $plenarioSessaoPresencaRepository)
    {

        $presencaRegistrada = $plenarioSessaoPresencaRepository
            ->findWhere([
                'projeto_lei_id' => $plenarioSessao->id,
                'usuario_id' => \Auth::user()->id,
            ])
            ->first();

        if (!is_null($presencaRegistrada)) {
            return response()->json([
                'valid' => true,
                'mensagem' => 'Presença já registrada',
                'dados' => $presencaRegistrada,
            ]);
        }

        $dados = [
            'projeto_lei_id' => $plenarioSessao->id,
            'usuario_id' => \Auth::user()->id,
            'ip_address' => \OwenIt\Auditing\Resolvers\IpAddressResolver::resolve(),
            'user_agent' => \OwenIt\Auditing\Resolvers\UserAgentResolver::resolve(),
        ];

        $plenarioSessaoPresenca = $plenarioSessaoPresencaRepository->create($dados);

        return response()->json([
            'valid' => true,
            'mensagem' => 'Presença resgistrada com sucesso',
            'dados' => $plenarioSessaoPresenca,
        ]);
    }

    public function painelVotacao(PlenarioSessao $plenarioSessao)
    {
        if ($plenarioSessao->status !== \Votacao\Enum\StatusProjeto::EM_VOTACAO) {
            return redirect()
                ->route('home')
                ->withErrors(['Só e possível acessar informações de projeto em votação'])
                ->withInput();
        }

        return view("{$this->route}.painel-votacao", compact('PlenarioSessao'));
    } */

    public function atualizarStatusProjeto(PlenarioSessao $plenarioSessao, $status)
    {
        
        switch($status):
            case \Votacao\Enum\StatusProjeto::EM_VOTACAO:
                $existeProjetoEmVotacao = $this->repository->findByField("status", \Votacao\Enum\StatusProjeto::EM_VOTACAO)->count();
                $plenarioSessao->data_inicio = date('Y-m-d');

                if ($existeProjetoEmVotacao > 0) {
                    return redirect()
                        ->route('home')
                        ->withErrors(['Já existe projeto em votação'])
                        ->withInput();
                }
            break;

            case \Votacao\Enum\StatusProjeto::FINALIZADO:
                $plenarioSessao->data_fim = date('Y-m-d');
            break;

        endswitch;

        $plenarioSessao->status = $status;
        $plenarioSessao->save();

        return redirect()->back()->with('message', 'Projeto atualizado com sucesso');
    }

    public function relatorio(PlenarioSessao $plenarioSessao)
    {

        $totais = [
            [
                'texto' => 'Sim',
                'total' => rand(1000,9999) # $plenarioSessao->getOpcao(\Votacao\Enum\VotacaoOpcao::SIM)->count(),
            ], [
                'texto' => 'Não',
                'total' => rand(1000,9999) # $plenarioSessao->getOpcao(\Votacao\Enum\VotacaoOpcao::NAO)->count(),
            ], [
                'texto' => 'Abstenção',
                'total' => rand(1000,9999) # $plenarioSessao->getOpcao(\Votacao\Enum\VotacaoOpcao::ABSTENCAO)->count(),
            ], [
                'texto' => 'Quorum',
                'total' => rand(1000,9999) # $plenarioSessao->getPresencas()->count(),
            ], 
        ];

        return view("{$this->route}.relatorio", compact('plenarioSessao', 'totais'));

        $data = [
            'PlenarioSessao' => $plenarioSessao,
            'totais' => $totais
        ];

        $pdf = \PDF::loadView("{$this->route}.relatorio", $data);
        return $pdf->download('relatorio_votacao.pdf');
    }

    public function destroy($idPlenarioSessao)
    {
        $plenarioSessao = PlenarioSessao::find($idPlenarioSessao);
        $plenarioSessao->status = \Votacao\Enum\StatusProjeto::EXCLUIDO;
        $plenarioSessao->save();

        if ($this->isJson()) {

            return response()->json([
                'valid' => true,
                'message' => 'Registro deletado com sucesso.',
            ]);
        }

        return redirect()->back()->with('message', 'Registro deletado.');
    }
}
