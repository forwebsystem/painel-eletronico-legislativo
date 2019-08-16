<?php

namespace Votacao\Model;

use Ferramentas\Model\AModel;

/**
 * Class ProjetoLeiVotacao.
 *
 * @package namespace Votacao\Model;
 */
class ProjetoLeiVotacao extends AModel
{

    protected $table = 'projeto_lei_votacoes';
    
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'projeto_lei_id',
        'usuario_id',
        'opcao',
        'ip_address',
        'user_agent'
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
