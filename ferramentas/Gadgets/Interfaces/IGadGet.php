<?php
/**
 * Created by PhpStorm.
 * User: joaopaulo
 * Date: 16/07/18
 * Time: 19:20
 */

namespace Ferramentas\Gadgets\Interfaces;


interface IGadGet
{

    public function getNome();

    public function getTitulo();

    public function ativo();

    public function ordem();

    public function getLinha();

    public function getColumas();

    public function getTempoRecarregar();

    public function getDisplay();
    
    public function html();


}