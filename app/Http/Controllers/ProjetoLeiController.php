<?php

namespace Votacao\Http\Controllers;

use Ferramentas\Http\Controllers\AController;
use Votacao\Http\Requests\ProjetoLeiRequest;
use Votacao\Model\ProjetoLei;
use Votacao\Repositories\ProjetoLeiPresencaRepository;
use Votacao\Repositories\ProjetoLeiRepository;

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
}
