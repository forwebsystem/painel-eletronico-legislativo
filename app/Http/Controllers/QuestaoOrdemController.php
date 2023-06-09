<?php

namespace Votacao\Http\Controllers;

use Ferramentas\Http\Controllers\AController;
use Votacao\Http\Requests\QuestaoOrdemRequest;
use Votacao\Model\OrdemPedido;
use Votacao\Model\QuestaoOrdem;
use Votacao\Repositories\OrdemPedidoRepository;
use Votacao\Repositories\QuestaoOrdemRepository;
use Votacao\Repositories\SessaoPresencaRepository;

class QuestaoOrdemController extends AController
{

    /**
     * UsuarioController constructor.
     * @param $repository
     */
    public function __construct(QuestaoOrdemRepository $repository)
    {
        $this->repository = $repository;
        $this->route = 'admin.questao-ordem';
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

    public function store(QuestaoOrdemRequest $request)
    {
        return parent::storeRepositoty($request);
    }

    public function update(QuestaoOrdemRequest $request, $id)
    {
        return parent::updateRepository($request, $id);
    }

    public function registrarPresenca(QuestaoOrdem $questaoOrdem, OrdemPedidoRepository $ordemPedidoRepository)
    {
        if( $questaoOrdem->pedidoUsuario(auth()->user())->count() > 0 ){
            return response()->json([
                'valid' => true,
                'mensagem' => 'Pedido já realizado',
                'dados' => [],
            ]);
        }

        $dados = [
            'ordem' => OrdemPedido::where('questao_ordem_id',$questaoOrdem->id)->max('ordem') + 1 ,
            'questao_ordem_id' => $questaoOrdem->id,
            'usuario_id' => \Auth::user()->id,
            'ip_address' => \OwenIt\Auditing\Resolvers\IpAddressResolver::resolve(),
            'user_agent' => \OwenIt\Auditing\Resolvers\UserAgentResolver::resolve(),
        ];

        $questaoOrdemPresenca = $ordemPedidoRepository->create($dados);

        return response()->json([
            'valid' => true,
            'mensagem' => 'Pedido realizado com sucesso',
            'dados' => $questaoOrdemPresenca,
        ]);
    }

    public function painelTotal(QuestaoOrdem $questaoOrdem)
    {
        if ($questaoOrdem->status == \Votacao\Enum\StatusProjeto::EXCLUIDO) {
            return redirect()
                ->route('home')
                ->withErrors(['Só e possível acessar informações de projeto em votação'])
                ->withInput();
        }

        return view("{$this->route}.painel-total", compact('questaoOrdem'));
    }

    public function atualizarStatusProjeto(QuestaoOrdem $questaoOrdem, $status)
    {
        
        switch($status):
            case \Votacao\Enum\StatusProjeto::EM_VOTACAO:
                $existeProjetoEmVotacao = $this->repository->findByField("status", \Votacao\Enum\StatusProjeto::EM_VOTACAO)->count();
                $questaoOrdem->data_inicio = date('Y-m-d');

                if ($existeProjetoEmVotacao > 0) {
                    return redirect()
                        ->route('home')
                        ->withErrors(['Já existe projeto em votação'])
                        ->withInput();
                }
            break;

            case \Votacao\Enum\StatusProjeto::FINALIZADO:
                $questaoOrdem->data_fim = date('Y-m-d');
            break;

        endswitch;

        $questaoOrdem->status = $status;
        $questaoOrdem->save();

        return redirect()->back()->with('message', 'Projeto atualizado com sucesso');
    }

    public function relatorio(QuestaoOrdem $questaoOrdem)
    {
        return view("{$this->route}.relatorio", compact('questaoOrdem'));

        $data = [
            'questaoOrdem' => $questaoOrdem,
        ];

        $pdf = \PDF::loadView("{$this->route}.relatorio", $data);
        return $pdf->download('relatorio_votacao.pdf');
    }

    public function destroy($idQuestaoOrdem)
    {
        $questaoOrdem = QuestaoOrdem::find($idQuestaoOrdem);
        $questaoOrdem->status = \Votacao\Enum\StatusProjeto::EXCLUIDO;
        $questaoOrdem->save();

        if ($this->isJson()) {

            return response()->json([
                'valid' => true,
                'message' => 'Registro deletado com sucesso.',
            ]);
        }

        return redirect()->back()->with('message', 'Registro deletado.');
    }
}
