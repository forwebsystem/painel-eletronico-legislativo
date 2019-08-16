<?php

namespace Votacao\Gadgets;

use Ferramentas\Gadgets\Abstrato\AGadgets;

class ProjetoLeiPresenca extends AGadgets
{

    private $projetosEmVotacao;

    public function __construct()
    {
        $projetoLeiRN = new \Votacao\RegraDeNegocio\ProjetoLei();

        $this->projetosEmVotacao = $projetoLeiRN->getProjetoLeiEmVotacao();

    }

    public function getTitulo()
    {
        return 'Presença no projeto de lei';
    }

    public function ativo()
    {
        return false;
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
        return 6;
    }

    public function getTempoRecarregar()
    {
        return is_null($this->projetosEmVotacao) ? 2 : 0;
    }

    public function html()
    {
        $projetosEmVotacao = $this->projetosEmVotacao;

        if (is_null($projetosEmVotacao)) {
            return view('gadgets.projetoLeiPresenca', compact('projetosEmVotacao'));
        }

        if (is_null($projetosEmVotacao->data_presenca)) {

            $projetoLeiRN = new \Votacao\RegraDeNegocio\ProjetoLei();
            $projetoLeiRN->registrarPresenca($projetosEmVotacao);
            $projetosEmVotacao->data_presenca = \Carbon\Carbon::now();
        } else {
            $projetosEmVotacao->data_presenca = \Carbon\Carbon::createFromFormat('Y-m-d H:i:s', $projetosEmVotacao->data_presenca);
        }

        return view('gadgets.projetoLeiPresenca', compact('projetosEmVotacao'));
    }
}
