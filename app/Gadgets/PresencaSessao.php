<?php

namespace Votacao\Gadgets;

use Ferramentas\Gadgets\Abstrato\AGadgets;
use Votacao\Repositories\PlenarioSessaoRepository;

class PresencaSessao extends AGadgets
{

    private $plenariaSessao;

    public function __construct()
    {
        $this->plenariaSessao = app(PlenarioSessaoRepository::class)->getPlenarioSessaoEmVotacao();
    }

    public function getTitulo()
    {
        return 'Presença na sessão';
    }

    public function ativo()
    {
        return false;
        return \Auth::user()->tipo_usuario == \Votacao\Enum\TipoUsuario::PARLAMENTAR;
    }

    public function ordem()
    {
        return 1;
    }

    public function getLinha()
    {
        return 2;
    }

    public function getColumas()
    {
        return 4;
    }

    public function getTempoRecarregar()
    {
        return 0;
        return is_null($this->plenariaSessao) ? 2 : 0;
    }

    public function getDisplay()
    {
        return $this->plenariaSessao == null ||
        $this->plenariaSessao->presencaUsuario(auth()->user()) != null ? 'none' : 'block';
    }

    public function html()
    {

        if (
            $this->plenariaSessao == null ||
            $this->plenariaSessao->presencaUsuario(auth()->user()) != null
        ) :
            return '';
        endif;

        return view('gadgets.plenariaSessao', [
            'plenariaSessao' => $this->plenariaSessao,
            'presencaRegistrada' => $this->plenariaSessao == null ? null : $this->plenariaSessao->presencaUsuario(auth()->user()),
        ]);
    }
}
