<?php
/**
 * Created by PhpStorm.
 * User: joaopaulo
 * Date: 26/04/18
 * Time: 23:18
 */

namespace Votacao\Model;

use Ferramentas\Model\AModel;

class Usuario extends AModel
{

    protected $table = 'users';

    protected $fillable = [
        'name',
        'email',
        'password',
        'perfil',
        'tipo_usuario',
        'partido_id'
    ];

    protected $hidden = [
        'password',
    ];

    protected $dates = [
    ];

    public function preSave(): array
    {
        return [
        ];
    }


    public function partido()
    {
        return $this->belongsTo(Partido::class);
    }

}
