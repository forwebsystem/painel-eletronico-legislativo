<?php

namespace Votacao\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Request;

class QuestaoOrdemRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules(Request $request)
    {
        $unique = $request->get('status') == \Votacao\Enum\StatusProjeto::EM_VOTACAO ? 
                    "|unique:questao_ordens,status,{$request->get('id')}" : 
                    '';

        return [
            'titulo' => 'required',
            'descricao' => 'required',
            'status' => 'required|in:' . implode(',', \Votacao\Enum\StatusProjeto::keys()) . $unique,
        ];
    }
}
