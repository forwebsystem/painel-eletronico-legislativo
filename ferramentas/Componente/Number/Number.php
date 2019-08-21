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
    protected $min = 0;
    protected $max = 0;

    public function html()
    {
        $titulo = Form::label($this->id, $this->descricao);

        $opcoes = array_merge($this->opcoesCopmponente, [
            'min' => $this->min,
            'max' => $this->max,
        ]);
        /** @var \Illuminate\Support\HtmlString $number */
        $number = Form::number($this->id, $this->valor, $opcoes);

        return
            '<div>' .
            $titulo->toHtml() .
            $number->toHtml() .
            "<small>{$this->ajuda}</small>" .
            "</div>";
    }

}