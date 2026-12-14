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
        $this->route = 'admin.projeto-lei';
    }

    public function index()
    {

        $entities = $this->repository->orderBy('data_votacao', 'desc')->orderBy('status', 'asc')->paginate();

        if ($this->isJson()) {
            return response()->json($entities);
        }

        return view("{$this->route}.index", compact('entities'));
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
        \Cache::forget("painel-dados.{$projetoLei->id}");

        return response()->json([
            'valid' => true,
            'mensagem' => 'Votação resgistrada com sucesso',
            'dados' => $projetoLeiPresenca,
        ]);
    }

    public function painelVotacao(ProjetoLei $projetoLei)
    {
        if ($projetoLei->status !== \Votacao\Enum\StatusProjeto::EM_VOTACAO) {
            return redirect()
                ->route('home')
                ->withErrors(['Só e possível acessar informações de projeto em votação'])
                ->withInput();
        }

        return view("{$this->route}.painel-votacao", compact('projetoLei'));
    }

    public function painelTotalQuorum(ProjetoLei $projetoLei)
    {
        if ($projetoLei->status !== \Votacao\Enum\StatusProjeto::EM_VOTACAO) {
            return redirect()
                ->route('home')
                ->withErrors(['Só e possível acessar informações de projeto em votação'])
                ->withInput();
        }

        $totais = [
            [
                'chave' => 'sim',
                'texto' => 'SIM',
                'total' => $projetoLei->getOpcao(\Votacao\Enum\VotacaoOpcao::SIM)->count(),
                'classe' => 'bg-green',
                'columas' => '4'
            ], [
                'chave' => 'nao',
                'texto' => 'NÃO',
                'total' => $projetoLei->getOpcao(\Votacao\Enum\VotacaoOpcao::NAO)->count(),
                'classe' => 'bg-red',
                'columas' => '4'
            ], [
                'chave' => 'abstencao',
                'texto' => 'Abstenção',
                'total' => $projetoLei->getAbstencao()->count(),
                'classe' => 'bg-yellow',
                'columas' => '4'
            ], [
                'chave' => 'quorum',
                'texto' => 'Quorum',
                'total' => $projetoLei->getPresencas()->count(),
                'classe' => 'bg-gray',
                'columas' => '12'
            ], 
        ];

        $modoQuorum = true;

        return view("{$this->route}.painel-total", compact('projetoLei', 'totais', 'modoQuorum'));
    }

    public function painelTotal(ProjetoLei $projetoLei)
    {
        if ($projetoLei->status !== \Votacao\Enum\StatusProjeto::EM_VOTACAO) {
            return redirect()
                ->route('home')
                ->withErrors(['Só e possível acessar informações de projeto em votação'])
                ->withInput();
        }

        $totalSim = $projetoLei->getOpcao(\Votacao\Enum\VotacaoOpcao::SIM)->count();
        $totalNao = $projetoLei->getOpcao(\Votacao\Enum\VotacaoOpcao::NAO)->count();
        $totalAbstencao = $projetoLei->getOpcao(\Votacao\Enum\VotacaoOpcao::ABSTENCAO)->count();

        $totais = [
            [
                'chave' => 'sim',
                'texto' => 'SIM',
                'total' => $totalSim,
                'classe' => 'bg-green',
                'columas' => '4'
            ], [
                'chave' => 'nao',
                'texto' => 'NÃO',
                'total' => $totalNao,
                'classe' => 'bg-red',
                'columas' => '4'
            ], [
                'chave' => 'abstencao',
                'texto' => 'Abstenção',
                'total' => $totalAbstencao,
                'classe' => 'bg-yellow',
                'columas' => '4'
            ], [
                'chave' => 'quorum',
                'texto' => 'Quorum',
                'total' => ($totalSim+$totalNao+$totalAbstencao),
                'classe' => 'bg-gray',
                'columas' => '12'
            ], 
        ];

        $modoQuorum = false;

        return view("{$this->route}.painel-total", compact('projetoLei', 'totais', 'modoQuorum'));
    }

    // JSON leve para o polling dos paineis (so o que muda durante a votacao). Cache de 1s por projeto.
    public function painelDados(ProjetoLei $projetoLei)
    {
        $dados = \Cache::remember("painel-dados.{$projetoLei->id}", 1, function () use ($projetoLei) {
            $sim = $projetoLei->getOpcao(\Votacao\Enum\VotacaoOpcao::SIM)->count();
            $nao = $projetoLei->getOpcao(\Votacao\Enum\VotacaoOpcao::NAO)->count();
            $abs = $projetoLei->getOpcao(\Votacao\Enum\VotacaoOpcao::ABSTENCAO)->count();

            return [
                'status' => $projetoLei->status,
                // painel-total: quorum = votos computados
                'total' => ['sim' => $sim, 'nao' => $nao, 'abstencao' => $abs, 'quorum' => $sim + $nao + $abs],
                // painel-total-quorum: quorum = presencas, abstencao = presentes sem voto ou abstencao
                'quorum' => [
                    'sim' => $sim,
                    'nao' => $nao,
                    'abstencao' => $projetoLei->getAbstencao()->count(),
                    'quorum' => $projetoLei->getPresencas()->count(),
                ],
                'votos' => (object) $projetoLei->votacao()->pluck('opcao', 'usuario_id')->all(),
            ];
        });

        return response()->json($dados);
    }

    public function atualizarStatusProjeto(ProjetoLei $projetoLei, $status)
    {

        switch($status):
            case \Votacao\Enum\StatusProjeto::EM_VOTACAO:
                $existeProjetoEmVotacao = $this->repository->findByField("status", \Votacao\Enum\StatusProjeto::EM_VOTACAO)->count();

                if ($existeProjetoEmVotacao > 0) {
                    return redirect()
                        ->route('home')
                        ->withErrors(['Já existe projeto em votação'])
                        ->withInput();
                }
            break;
            case \Votacao\Enum\StatusProjeto::FINALIZADO:
                $projetoLei->data_votacao = date('Y-m-d');
            break;

        endswitch;

        $projetoLei->status = $status;
        $projetoLei->save();
        \Cache::forget("painel-dados.{$projetoLei->id}");

        return redirect()->back()->with('message', 'Projeto atualizado com sucesso');
    }

    public function relatorio(ProjetoLei $projetoLei)
    {

        $totalSim = $projetoLei->getOpcao(\Votacao\Enum\VotacaoOpcao::SIM)->count();
        $totalNao = $projetoLei->getOpcao(\Votacao\Enum\VotacaoOpcao::NAO)->count();
        $totalAbstencao = $projetoLei->getOpcao(\Votacao\Enum\VotacaoOpcao::ABSTENCAO)->count();

        $totais = [
            [
                'texto' => 'Sim',
                'total' => $totalSim,
            ], [
                'texto' => 'Não',
                'total' => $totalNao,
            ], [
                'chave' => 'abstencao',
                'texto' => 'Abstenção',
                'total' => $totalAbstencao,
            ], [
                'chave' => 'quorum',
                'texto' => 'Quorum',
                'total' => ($totalSim+$totalNao+$totalAbstencao),
            ], 
        ];

        return view("{$this->route}.relatorio", compact('projetoLei', 'totais'));

        $data = [
            'projetoLei' => $projetoLei,
            'totais' => $totais
        ];

        $pdf = \PDF::loadView("{$this->route}.relatorio", $data);
        return $pdf->download('relatorio_votacao.pdf');
    }

    public function destroy($idProjetoLei)
    {
        $projetoLei = ProjetoLei::find($idProjetoLei);
        $projetoLei->status = \Votacao\Enum\StatusProjeto::EXCLUIDO;
        $projetoLei->save();

        if ($this->isJson()) {

            return response()->json([
                'valid' => true,
                'message' => 'Registro deletado com sucesso.',
            ]);
        }

        return redirect()->back()->with('message', 'Registro deletado.');
    }
}
