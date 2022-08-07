<?php

namespace Votacao\Gadgets;

use Ferramentas\Gadgets\Abstrato\AGadgets;

class ProjetoLeiVotacao extends AGadgets
{

    private $projetosEmVotacao;
    private $projetoLeiRN;

    public function __construct()
    {
        $this->projetoLeiRN = new \Votacao\RegraDeNegocio\ProjetoLei();

        $this->projetosEmVotacao = $this->projetoLeiRN->getProjetoLeiEmVotacao();
    }

    public function getTitulo()
    {
        return 'Votação no projeto de lei';
    }

    public function ativo()
    {
        return false;
        return \Auth::user()->tipo_usuario == \Votacao\Enum\TipoUsuario::PARLAMENTAR;
    }

    public function ordem()
    {
        return 2;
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
        return 3;
        return is_null($this->projetosEmVotacao) ? 2 : 0;
    }

    public function getDisplay()
    {
        return is_null( $this->projetosEmVotacao ) ? 'none' : 'block';
    }

    public function html()
    {

        if( is_null( $this->projetosEmVotacao )):
            return '';
        endif;
        $projetosEmVotacao = $this->projetosEmVotacao;

        if (is_null($projetosEmVotacao)) {
            return view('gadgets.projetoLeiVotacao', compact('projetosEmVotacao'));
        }

        if (is_null($projetosEmVotacao->data_presenca)) {

            $projetoLeiRN = new \Votacao\RegraDeNegocio\ProjetoLei();
            $projetoLeiRN->registrarPresenca($projetosEmVotacao);
            $projetosEmVotacao->data_presenca = \Carbon\Carbon::now();
        } else {
            $projetosEmVotacao->data_presenca = \Carbon\Carbon::createFromFormat('Y-m-d H:i:s', $projetosEmVotacao->data_presenca);
        }

        $presencaRegistrada = $this->projetoLeiRN->getProjetoVotacao($projetosEmVotacao);

        return view('gadgets.projetoLeiVotacao', compact('projetosEmVotacao', 'presencaRegistrada'));
    }
}
