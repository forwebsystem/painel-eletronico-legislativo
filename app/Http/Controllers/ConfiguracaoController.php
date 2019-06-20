<?php

namespace Votacao\Http\Controllers;

use Ferramentas\Http\Controllers\AController;
use Votacao\Repositories\ConfiguracaoAbaRepository;
use Votacao\Repositories\ConfiguracaoRepository;
use Illuminate\Http\Request;

class ConfiguracaoController extends AController
{

    public function __construct(ConfiguracaoAbaRepository $repository)
    {
        $this->repository = $repository;
        $this->route = 'admin.configuracao';
    }

    public function abas()
    {
        $abas = $this->repository->all();

        return view('admin.configuracao.abas', compact('abas'));
    }

    public function configurar($idAba)
    {
        $aba = $this->repository->find($idAba);

        return view('admin.configuracao.configurar', compact('aba'));
    }

    public function salvar(Request $request, ConfiguracaoRepository $configuracaoRepository)
    {
        $configuracoes = $request->keys();
        foreach ($configuracoes as $configuracao):

            $configuracaoAba = $configuracaoRepository->findByField('chave', $configuracao)->first();

            if (is_null($configuracaoAba)) {
                continue;
            }

            $configuracaoAba->valor = $request->get($configuracao);
            $configuracaoAba->update();

        endforeach;

        return redirect()->back()->with('message', 'Atualizado com sucesso');

    }
}
