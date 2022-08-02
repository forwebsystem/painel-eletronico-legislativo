<?php

namespace Votacao\Gadgets;

use Ferramentas\Gadgets\Abstrato\AGadgets;
use Votacao\Repositories\QuestaoOrdemRepository;

class OrdemPedido extends AGadgets
{

    private $questaoOrdem;

    public function __construct()
    {
        $this->questaoOrdem = app(QuestaoOrdemRepository::class)->getOrdemPedidoEmVotacao();
    }

    public function getTitulo()
    {
        return 'Pedido de Ordem';
    }

    public function ativo()
    {
        return false;
        return \Auth::user()->tipo_usuario == \Votacao\Enum\TipoUsuario::PARLAMENTAR;
    }

    public function ordem()
    {
        return 3;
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
        return is_null($this->questaoOrdem) ? 2 : 0;

    }

    public function getDisplay()
    {
        return is_null( $this->questaoOrdem ) ? 'none' : 'block';
    }
    
    public function html()
    {

        if( is_null( $this->questaoOrdem )):
            return '';
        endif;
        
        return view('gadgets.questaoOrdem', [
            'questaoOrdem' => $this->questaoOrdem,
        ]);
    }
}
