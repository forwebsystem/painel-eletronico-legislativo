<?php

namespace Votacao\Model;

use Ferramentas\Model\AModel;

/**
 * Class ConfiguracaoAba.
 *
 * @package namespace Votacao\Model;
 */
class ConfiguracaoAba extends  AModel
{

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'icone',
        'classe_fundo',
        'descricao',
        'titulo',
    ];

    public function configuracoes()
    {
        return $this->hasMany(Configuracao::class);
    }

}
