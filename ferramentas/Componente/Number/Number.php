<?php
/**
 * Created by PhpStorm.
 * User: joaopaulo
 * Date: 06/08/18
 * Time: 23:01
 */

namespace Ferramentas\Componente\Number;

use Form;
use Ferramentas\Componente\AComponente;

class Number extends AComponente
{
    protected $opcoes = [];

    public function html()
    {
        $titulo = Form::label($this->id, $this->descricao);

        /** @var \Illuminate\Support\HtmlString $select */
        $select = Form::number($this->id, $this->valor, $this->opcoesCopmponente);

        return
            '<div>' .
            $titulo->toHtml() .
            $select->toHtml() .
            "<small>{$this->ajuda}</small>" .
            "</div>";
    }

}