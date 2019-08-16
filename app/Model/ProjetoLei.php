<?php

namespace Votacao\Model;

use Illuminate\Database\Eloquent\Model;
use Prettus\Repository\Contracts\Transformable;
use Prettus\Repository\Traits\TransformableTrait;

/**
 * Class ProjetoLei.
 *
 * @package namespace Votacao\Model;
 */
class ProjetoLei extends Model implements Transformable
{
    use TransformableTrait;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'numero_lei',
        'titulo',
        'descricao',
        'data_votacao',
        'status',
    ];

    protected $date = [
        'data_votacao',
    ];

    public function presencas()
    {
        return $this->hasMany(ProjetoLeiPresenca::class);
    }

    public function votacao()
    {
      return $this->hasMany(ProjetoLeiVotacao::class);
    }
}
