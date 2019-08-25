<?php

namespace Votacao\Model;

use Illuminate\Database\Eloquent\Model;
use Ferramentas\Model\AModel;

/**
 * Class Partido.
 *
 * @package namespace Votacao\Model;
 */
class Partido extends AModel
{

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'descricao',
        'sigla',
    ];

    public function usuarios()
    {
        return $this->hasMany(Usuario::class);
    }

}
