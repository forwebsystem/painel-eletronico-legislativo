<?php

namespace Votacao\Gadgets;

use Ferramentas\Gadgets\Abstrato\AGadgets;
use Votacao\Repositories\PlenarioSessaoRepository;
use Votacao\Repositories\QuestaoOrdemRepository;

class Votacao extends AGadgets
{

    private $projetosEmVotacao;
    private $projetoLeiRN;
    private $questaoOrdem;
    private $plenariaSessao;
    private $display = null;

    public function __construct()
    {
        $this->projetoLeiRN      = new \Votacao\RegraDeNegocio\ProjetoLei();
        $this->projetosEmVotacao = $this->projetoLeiRN->getProjetoLeiEmVotacao();
        $this->questaoOrdem      = app(QuestaoOrdemRepository::class)->getOrdemPedidoEmVotacao();
        $this->plenariaSessao    = app(PlenarioSessaoRepository::class)->getPlenarioSessaoEmVotacao();
    }

    public function getTitulo()
    {
        return 'Votação';
    }

    public function ativo()
    {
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
        return 12;
    }

    public function getTempoRecarregar()
    {
        return 5;
    }

    public function getDisplay()
    {
        if ($this->display != null) {
            return $this->display;
        }
        return (
            ($this->plenariaSessao == null ||
                $this->plenariaSessao->presencaUsuario(auth()->user()) != null)
            &&
            is_null($this->questaoOrdem)
            &&
            is_null($this->projetosEmVotacao)
        ) ? 'none' : 'block';
    }

    public function html()
    {
        $gadgets                = [];
        $plenariaSessaoHtml     = $this->getPlenariaSessaoHtml();
        $questaoOrdemHtml       = $this->getQuestaoOrdemHtml();
        $projetosEmVotacaoHtml  = $this->getProjetosEmVotacaoHtml();

        if ($plenariaSessaoHtml != '') {
            array_push($gadgets, $plenariaSessaoHtml);
        }
        if ($questaoOrdemHtml != '') {
            array_push($gadgets, $questaoOrdemHtml);
        }
        if ($projetosEmVotacaoHtml != '') {
            array_push($gadgets, $projetosEmVotacaoHtml);
        }

        if (count($gadgets) == 0) {
            $this->display = 'none';
            return '';
        }

        $tamanho = 12 / count($gadgets);

        $html = implode('</div> <div class="col-xs-' . $tamanho . '">', $gadgets);

        return '<div class="row"><div class="col-xs-' . $tamanho . '">' . $html . '</div></div>';
    }

    public function getPlenariaSessaoHtml()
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
        ])->render();
    }

    public function getQuestaoOrdemHtml()
    {

        if (is_null($this->questaoOrdem)) :
            return '';
        endif;

        return view('gadgets.questaoOrdem', [ 
            'questaoOrdem' => $this->questaoOrdem,
        ])->render();
    }

    public function getProjetosEmVotacaoHtml()
    {

        if (is_null($this->projetosEmVotacao)) :
            return '';
        endif;
        
        if ($this->projetoLeiRN->getProjetoVotacao($this->projetosEmVotacao) != null) {
            return '';
        }

        return view('gadgets.projetoLeiVotacao', [
            'projetosEmVotacao' => $this->projetosEmVotacao, 
            'presencaRegistrada' => null
        ])->render();
    }
}
