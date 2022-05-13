<?php

namespace Votacao\Enum;

use Ferramentas\Enum\AEnum;

class StatusProjeto extends AEnum
{

    const AGUARDANDO = 'AG';
    const EM_VOTACAO = 'EV';
    const FINALIZADO = 'FL';
    const EXCLUIDO   = 'EX';

    public static function lists()
    {
        return [
            self::AGUARDANDO => 'Aguardando',
            self::EM_VOTACAO => 'Em votação',
            self::FINALIZADO => 'Finalizado',
            self::EXCLUIDO => 'Excluído'
        ];
    }


}