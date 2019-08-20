<?php

namespace Votacao\Http\Controllers;

use Ferramentas\Http\Controllers\AController;
use Votacao\Http\Requests\ProjetoLeiRequest;
use Votacao\Model\ProjetoLei;
use Votacao\Repositories\ProjetoLeiPresencaRepository;
use Votacao\Repositories\ProjetoLeiRepository;
use Votacao\Repositories\ProjetoLeiVotacaoRepository;

class ProjetoLeiController extends AController
{

    /**
     * UsuarioController constructor.
     * @param $repository
     */
    public function __construct(ProjetoLeiRepository $repository)
    {
        $this->repository = $repository;
        $this->route = 'admin.projetolei';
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

    public function store(ProjetoLeiRequest $request)
    {
        return parent::storeRepositoty($request);
    }

    public function update(ProjetoLeiRequest $request, $id)
    {
        return parent::updateRepository($request, $id);
    }

    public function registrarPresenca(ProjetoLei $projetoLei, ProjetoLeiPresencaRepository $projetoLeiPresencaRepository)
    {

        $presencaRegistrada = $projetoLeiPresencaRepository
            ->findWhere([
                'projeto_lei_id' => $projetoLei->id,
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
            'projeto_lei_id' => $projetoLei->id,
            'usuario_id' => \Auth::user()->id,
            'ip_address' => \OwenIt\Auditing\Resolvers\IpAddressResolver::resolve(),
            'user_agent' => \OwenIt\Auditing\Resolvers\UserAgentResolver::resolve(),
        ];

        $projetoLeiPresenca = $projetoLeiPresencaRepository->create($dados);

        return response()->json([
            'valid' => true,
            'mensagem' => 'Presença resgistrada com sucesso',
            'dados' => $projetoLeiPresenca,
        ]);
    }

    public function votar($idProjetoLei, ProjetoLeiVotacaoRepository $projetoLeiVotacaoRepository)
    {

        $projetoLei = ProjetoLei::find($idProjetoLei);

        $presencaRegistrada = $projetoLeiVotacaoRepository
            ->findWhere([
                'projeto_lei_id' => $projetoLei->id,
                'usuario_id' => \Auth::user()->id,
            ])
            ->first();

        if (!is_null($presencaRegistrada)) {
            return response()->json([
                'valid' => false,
                'mensagem' => 'Votação já registrada',
                'dados' => $presencaRegistrada,
            ]);
        }

        $dados = [
            'projeto_lei_id' => $projetoLei->id,
            'usuario_id' => \Auth::user()->id,
            'opcao' => \Request::post('tipo'),
            'ip_address' => \OwenIt\Auditing\Resolvers\IpAddressResolver::resolve(),
            'user_agent' => \OwenIt\Auditing\Resolvers\UserAgentResolver::resolve(),
        ];

        $projetoLeiPresenca = $projetoLeiVotacaoRepository->create($dados);

        return response()->json([
            'valid' => true,
            'mensagem' => 'Votação resgistrada com sucesso',
            'dados' => $projetoLeiPresenca,
        ]);
    }

    public function painelVotacao(ProjetoLei $projetoLei)
    {
        if ($projetoLei->status !== \Votacao\Enum\StatusProjeto::EM_VOTACAO) {
            return redirect()->back()->withErrors(['Só e possível acessar informações de projeto em votação'])->withInput();
        }

        return view("{$this->route}.painel-votacao", compact('projetoLei'));
    }

    public function painelTotal(ProjetoLei $projetoLei)
    {
        if ($projetoLei->status !== \Votacao\Enum\StatusProjeto::EM_VOTACAO) {
            return redirect()->back()->withErrors(['Só e possível acessar informações de projeto em votação'])->withInput();
        }

        return view("{$this->route}.painel-total", compact('projetoLei'));
    }

    public function atualizarStatusProjeto(ProjetoLei $projetoLei, $status)
    {

        if ($status == \Votacao\Enum\StatusProjeto::EM_VOTACAO) {
            $existeProjetoEmVotacao = $this->repository->findByField("status", \Votacao\Enum\StatusProjeto::EM_VOTACAO)->count();

            if ($existeProjetoEmVotacao > 0) {
                return redirect()->back()->withErrors(['Já existe projeto em votação'])->withInput();
            }
        }

        $projetoLei->status = $status;
        $projetoLei->save();

        return redirect()->back()->with('message', 'Projeto atualizado com sucesso');
    }

    public function relatorio(ProjetoLei $projetoLei)
    {

        return view("{$this->route}.relatorio", compact('projetoLei'));

        $data = [
            'projetoLei' => $projetoLei,
        ];

        $pdf = \PDF::loadView("{$this->route}.relatorio", $data);
        return $pdf->download('relatorio_votacao.pdf');
    }
}
