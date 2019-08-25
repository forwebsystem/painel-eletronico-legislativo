<?php

namespace Votacao\Http\Controllers;

use Ferramentas\Http\Controllers\AController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Votacao\Http\Requests\UsuarioRequest;
use Votacao\Repositories\UsuarioRepository;

class UsuarioController extends AController
{

    /**
     * UsuarioController constructor.
     * @param $repository
     */
    public function __construct(UsuarioRepository $repository)
    {
        $this->repository = $repository;
        $this->route = 'admin.usuario';
    }

    public function edit($id)
    {
        try {
            $entity = $this->repository->find($id);
            $partidos = app(\Votacao\Repositories\PartidoRepository::class)->pluck('sigla', 'id');

            return view("{$this->route}.edit", compact('entity', 'partidos'));

        } catch (\Exception $exception) {
            return redirect()->route("{$this->route}.index");
        }
    }

    public function create()
    {
        $classEntity = $this->repository->model();
        $entity = new $classEntity();
        $partidos = app(\Votacao\Repositories\PartidoRepository::class)->pluck('sigla', 'id');


        return view("{$this->route}.create", compact('entity', 'partidos'));
    }

    public function perfil()
    {

        $entity = $this->repository->find(Auth::id());

        return view("{$this->route}.edit", compact('entity'));
    }

    public function store(UsuarioRequest $request)
    {
        $request->merge([
            'password' => bcrypt(random_bytes(12)),
        ]);

        $usuario = null;

        $resposta = parent::storeRepositoty($request, $usuario);

        if ($request->hasFile('foto') && $request->file('foto')->isValid()) {

            $imagem = $request->file('foto');
            $perfil = $imagem->storeAs(
                "perfils", "{$usuario->id}.{$imagem->extension()}"
            );

            $usuario->perfil = $perfil;
            $usuario->save();
        }

        return $resposta;
    }

    public function novaSenha(\Votacao\Model\Usuario $usuario)
    {
        return view("{$this->route}.novoSenha", compact('usuario'));
    }

    public function atualizarSenha(Request $request, \Votacao\Model\Usuario $usuario)
    {

        $request->validate([
            'password' => 'required|confirmed|min:4',
        ]);

        $usuario->password = bcrypt($request->get('password'));
        $usuario->save();

        return redirect()->route("{$this->route}.index");
    }

    public function update(UsuarioRequest $request, $id)
    {

        $resposta = parent::updateRepository($request, $id);

        if ($request->hasFile('foto') && $request->file('foto')->isValid()) {

            $imagem = $request->file('foto');
            $perfil = $imagem->storeAs(
                "perfils", "{$id}.{$imagem->extension()}"
            );

            $usuario = $this->repository->find($id);
            $usuario->perfil = $perfil;
            $usuario->save();
        }

        return $resposta;
    }
}
