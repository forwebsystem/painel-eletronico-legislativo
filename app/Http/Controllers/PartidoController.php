<?php

namespace Votacao\Http\Controllers;

use Ferramentas\Http\Controllers\AController;
use Votacao\Repositories\PartidoRepository;
use Illuminate\Http\Request;



class PartidoController extends AController
{
    public function __construct(PartidoRepository $repository)
    {
        $this->repository = $repository;
        $this->route = 'admin.partido';
    }

    public function update(Request $request, $id)
    {
        return parent::updateRepository($request, $id);
    }

    public function store(Request $request)
    {
        return parent::storeRepositoty($request);
    }
}
