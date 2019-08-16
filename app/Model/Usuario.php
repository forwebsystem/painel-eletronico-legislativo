<?php
/**
 * Created by PhpStorm.
 * User: joaopaulo
 * Date: 26/04/18
 * Time: 23:18
 */

namespace Votacao\Model;


use Artesaos\Cidade;
use Carbon\Carbon;
use Ferramentas\Helpers\Formatacao;
use Ferramentas\Model\AModel;

class Usuario extends AModel
{

    protected $table = 'users';

    protected $fillable = [
        'name',
        'email',
        'password',
        'tipo_usuario',
    ];

    protected $hidden = [
        'password'
    ];

    protected $dates = [
    ];

    public function preSave(): array
    {
        return [
//            'data_nascimento' => $this->data_nascimento->format('Y-m-d'),
//            'data_validade' => $this->data_validade->format('Y-m-d'),
        ];
    }

}