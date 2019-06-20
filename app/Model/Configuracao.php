<?php

namespace Votacao\Model;

use Ferramentas\Model\AModel;

/**
 * Class Configuracao.
 *
 * @package namespace Votacao\Model;
 */
class Configuracao extends AModel
{

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'chave',
        'titulo',
        'descricao',
        'configuracao_aba_id',
        'componente_tipo',
        'componente_opcoes',
        'valor',
    ];


    public function configuracaoAba()
    {
        return $this->hasOne(ConfiguracaoAba::class);
    }

}
