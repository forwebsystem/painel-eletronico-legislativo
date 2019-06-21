<?php

namespace Votacao\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Request;

class UsuarioRequest extends FormRequest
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
        $unique = '';
        if( in_array($this->method(), ['PUT'] ) ) {
            $unique = ",email,{$request->get('id')}";
        }

        return [
            'name' => 'required',
            'email' => 'required|unique:users'.$unique,
        ];
    }
}
