<?php

namespace Ferramentas\Helpers;

class Formatacao
{

    public static function cpf($numero)
    {
        $numero = self::apenasNumero($numero);
        if (empty($numero)) {
            return '';
        }
        return vsprintf('%03d.%3d.%3d-%2d', sscanf($numero, '%3d%3d%3d%2d'));
    }

    public static function telefone($numero)
    {
        $numero = self::apenasNumero($numero);
        if (empty($numero)) {
            return '';
        }

        return vsprintf('(%2d) %5d-%4d', sscanf($numero, '%2d%5d%4d'));
    }

    public static function apenasNumero($numero)
    {
        return preg_replace('/[^0-9]/', '', $numero);
    }

    public static function numero($numero)
    {
        return number_format($numero, '2', ',', '.');
    }

    public static function limparNumero($numero)
    {
        $numero = str_replace(['R$', '%'], '', $numero);
        $numero = str_replace('.', '', $numero);
        return trim(str_replace(',', '.', $numero));
    }

}