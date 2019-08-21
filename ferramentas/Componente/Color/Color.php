<?php
/**
 * Created by PhpStorm.
 * User: joaopaulo
 * Date: 06/08/18
 * Time: 23:01
 */

namespace Ferramentas\Componente\Color;

use Ferramentas\Componente\AComponente;
use Form;

class Color extends AComponente
{

    public function html()
    {
        $titulo = Form::label($this->id, $this->descricao);

        /** @var \Illuminate\Support\HtmlString $color */
        $color = Form::input('color', $this->id, $this->valor, $this->opcoesCopmponente);

        return
        '<div>' .
        $titulo->toHtml() .
        $color->toHtml() .
            "<small>{$this->ajuda}</small>" .
            "</div>";
    }

}
