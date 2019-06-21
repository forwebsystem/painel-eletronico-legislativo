<?php
/**
 * Created by PhpStorm.
 * User: joaopaulo
 * Date: 15/04/18
 * Time: 20:59
 */

namespace Votacao\Enum;


use Ferramentas\Enum\AEnum;

class TipoUsuario extends AEnum
{

    const GESTOR = 'GT';
    const PARLAMENTAR = 'PL';
    const ADMINISTRADOR = 'AD';

    public static function lists()
    {
        return [
            self::GESTOR => 'Gestor',
            self::PARLAMENTAR => 'Parlamentar',
            self::ADMINISTRADOR => 'Administrador'
        ];
    }


}