<?php
/**
 * Created by PhpStorm.
 * User: joaopaulo
 * Date: 16/07/18
 * Time: 19:29
 */

namespace Votacao\Gadgets;


use Ferramentas\Gadgets\Abstrato\AGadgets;
use Illuminate\Support\Facades\Auth;

class Links extends AGadgets
{

    public function getTitulo()
    {
        return 'Links do sistema';
    }

    public function ativo()
    {
        return true;
    }

    public function ordem()
    {
        return 3;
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
        $links = [
            [
                'nome' => 'Canal Instagram',
                'link' => 'https://instagram.com/purosanguecouros/'
            ],
            [
                'nome' => 'Loja virtual',
                'link' => 'https://www.purosanguecouros.com.br'
            ],
        ];

        return view('gadgets.links', compact('links'));
    }
}