<?php

namespace Ferramentas\Http\Controllers;


use Illuminate\Foundation\Bus\DispatchesJobs;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Input;
use Prettus\Validator\Exceptions\ValidatorException;

abstract class AController extends  BaseController
{
    use AuthorizesRequests, DispatchesJobs, ValidatesRequests;


    protected $route;

    /**
     * Repositorio principal do controller
     *
     * @var \Prettus\Repository\Eloquent\BaseRepository
     */
    protected $repository;

    protected function isJson()
    {
        return (request()->wantsJson() || request()->is('api/*'));
    }

    public function index()
    {

        $entities = $this->repository->orderBy('id', 'desc')->paginate();

        if ($this->isJson()) {
            return response()->json($entities);
        }

        return view("{$this->route}.index", compact('entities'));
    }


    public function pluck()
    {

        $query = filter_input(INPUT_GET, 'query');
        $array = $this->repository->pluck('', $query)->toArray();

        $data = [];

        array_walk($array, function ($value, $key) use (&$data) {

            array_push($data, [
                'id' => $key,
                'value' => $value
            ]);
        });

        return response()->json(['suggestions' => $data]);
    }

    public function storeRepositoty(Request $request, &$entity=null)
    {

        try {

            $entity = $this->repository->create($request->all());

            $response = [
                'valid' => true,
                'message' => 'Creado com sucesso.',
                'data' => $entity->toArray(),
            ];

            if ($this->isJson()) {

                return response()->json($response);
            }

            return redirect()->back()->with('message', $response['message']);

        } catch (ValidatorException $e) {

            if (request()->wantsJson()) {
                return response()->json([
                    'valid' => false,
                    'message' => $e->getMessageBag()
                ]);
            }

            return redirect()->back()->withErrors($e->getMessageBag())->withInput();

        }

    }

    public function create()
    {
        $classEntity = $this->repository->model();
        $entity = new $classEntity();

        return view("{$this->route}.create", compact('entity'));
    }

    public function show($id)
    {
        try {

            $entity = $this->repository->find($id);

            if ($this->isJson()) {


                return response()->json([
                    'valid' => true,
                    'data' => $entity,
                ]);
            }

            return view("{$this->route}.edit", compact('entity'));

        } catch (\Exception $exception) {
            return redirect()->route("{$this->route}.index");
        }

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

    protected function updateRepository(Request $request, $id)
    {
        try {
            $entity = $this->repository->update($request->all(), $id);

            $response = [
                'valid' => true,
                'message' => 'Informações atualizado com sucesso!',
                'data' => $entity->toArray(),
            ];

            if ($this->isJson()) {

                return response()->json($response);
            }

            return redirect()->back()->with('message', $response['message']);

        } catch (ValidatorException $e) {

            if (request()->wantsJson()) {

                return response()->json([
                    'error' => true,
                    'message' => $e->getMessageBag()
                ]);
            }

            return redirect()->back()->withErrors($e->getMessageBag())->withInput();
        }
    }

    public function destroy($id)
    {
        $deleted = $this->repository->delete($id);

        if ($this->isJson()) {

            return response()->json([
                'valid' => true,
                'message' => 'Registro deletado com sucesso.',
                'deleted' => $deleted,
            ]);
        }

        return redirect()->back()->with('message', 'Registro deletado.');
    }
}
