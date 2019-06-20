<?php
/**
 * Created by PhpStorm.
 * User: joaopaulo
 * Date: 06/08/18
 * Time: 23:01
 */

namespace Ferramentas\Componente\Select;

use Form;
use Ferramentas\Componente\AComponente;
use Votacao\Enum\Status;

class Select extends AComponente
{
    protected $opcoes = [];

    public function html()
    {
        $titulo = Form::label($this->id, $this->descricao);

        /** @var \Illuminate\Support\HtmlString $select */
        $select = Form::select($this->id, $this->opcoes, $this->valor, $this->opcoesCopmponente);

        return
            '<div>' .
            $titulo->toHtml() .
            $select->toHtml() .
            "<small>{$this->ajuda}</small>" .
            "</div>";
    }

}