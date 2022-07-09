<?php

namespace Votacao\Gadgets;

use Ferramentas\Gadgets\Abstrato\AGadgets;

class BemVindo extends AGadgets
{

    public function __construct()
    {
    }

    public function getTitulo()
    {
        return 'Bem vindo';
    }

    public function ativo()
    {
        return true;
    }

    public function ordem()
    {
        return 1;
    }

    public function getLinha()
    {
        return 1;
    }

    public function getColumas()
    {
        return 12;
    }

    public function getTempoRecarregar()
    {
        return 0;
    }

    public function html()
    {
        return view('gadgets.bemVindo');
    }
}
