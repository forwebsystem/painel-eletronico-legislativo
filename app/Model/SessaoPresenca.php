<?php

namespace Votacao\Model;

use Ferramentas\Model\AModel;

/**
 * Class SessaoPresenca.
 *
 * @package namespace Votacao\Model;
 */
class SessaoPresenca extends AModel 
{

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'plenario_sessao_id',
        'usuario_id',
        'ip_address',
        'user_agent',
    ];

    public function projetoLei()
    {
      return $this->belongsTo(ProjetoLei::class);
    }

    public function usuario()
    {
        return $this->belongsTo(Usuario::class);
    }

}
