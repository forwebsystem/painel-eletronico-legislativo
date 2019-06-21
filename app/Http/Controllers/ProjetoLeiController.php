<?php

namespace Votacao\Http\Controllers;

use Ferramentas\Http\Controllers\AController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Votacao\Http\Requests\ProjetoLeiRequest;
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
}
