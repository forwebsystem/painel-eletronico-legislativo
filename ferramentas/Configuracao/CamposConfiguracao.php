<?php

namespace Ferramentas\Configuracao;


use Votacao\Repositories\ConfiguracaoRepository;

class CamposConfiguracao
{

    public static function getConfiguracao($chave, $valorPadrao=null)
    {
        $respositorio = app(ConfiguracaoRepository::class);

        $configuracao = $respositorio->findByField('chave', $chave)->first();

        return isset($configuracao->valor) ? $configuracao->valor : $valorPadrao;
    }

    public static function setConfiguracao($chave, $valor)
    {
        $respositorio = app(ConfiguracaoRepository::class);

        $configuracao = $respositorio->findByField('chave', $chave)->first();

        $configuracao->valor = $valor;

        $configuracao->save();

        return isset($configuracao->valor) ? $configuracao->valor : $valor;
    }
}