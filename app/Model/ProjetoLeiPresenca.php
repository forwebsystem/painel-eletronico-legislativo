<?php

namespace Votacao\Model;

use Ferramentas\Model\AModel;

/**
 * Class ProjetoLeiPresenca.
 *
 * @package namespace Votacao\Model;
 */
class ProjetoLeiPresenca extends AModel 
{

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'projeto_lei_id',
        'usuario_id',
        'ip_address',
        'user_agent',
    ];

    public function projetoLei()
    {
      return $this->belongsTo(ProjetoLei::class);
    }

    public function votacao()
    {
      return $this->belongsTo(
            ProjetoLeiVotacao::class, 
            'projeto_lei_id', 
            'projeto_lei_id'
        )->where('usuario_id', $this->usuario_id);
    }

    public function usuario()
    {
        return $this->belongsTo(Usuario::class);
    }

}
