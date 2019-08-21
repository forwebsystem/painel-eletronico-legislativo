<?php
/**
 * Created by PhpStorm.
 * User: joaopaulo
 * Date: 06/08/18
 * Time: 23:01
 */

namespace Ferramentas\Componente\Texto;

use Ferramentas\Componente\AComponente;
use Form;

class Texto extends AComponente
{

    public function html()
    {
        $titulo = Form::label($this->id, $this->descricao);

        /** @var \Illuminate\Support\HtmlString $texto */
        $texto = Form::text($this->id, $this->valor, $this->opcoesCopmponente);

        return
        '<div>' .
        $titulo->toHtml() .
        $texto->toHtml() .
            "<small>{$this->ajuda}</small>" .
            "</div>";
    }

}
