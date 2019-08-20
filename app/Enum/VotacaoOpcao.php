<?php

namespace Votacao\Enum;

use Ferramentas\Enum\AEnum;

class VotacaoOpcao extends AEnum
{

    const SIM = '2';
    const NAO = '1';
    const ABSTENCAO = '3';

    public static function lists()
    {
        return [
            self::SIM => 'Sim',
            self::NAO => 'Não',
            self::ABSTENCAO => 'Abstenção'
        ];
    }


}