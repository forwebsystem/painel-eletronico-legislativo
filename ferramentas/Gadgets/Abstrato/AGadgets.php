<?php

namespace Ferramentas\Gadgets\Abstrato;

use Ferramentas\Gadgets\Interfaces\IGadGet;

abstract class AGadgets implements IGadGet
{


    public function getNome(){

        $namespace = get_class( $this );

        $classes = explode('\\', $namespace);

        return end($classes);
    }

    public function __toString()
    {
        return $this->html();
    }

    public function getDisplay()
    {
        return 'block';
    }

}