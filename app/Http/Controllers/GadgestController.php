<?php

namespace Votacao\Http\Controllers;

use Ferramentas\Gadgets\Gadgets;
use Ferramentas\Http\Controllers\AController;
use Illuminate\Http\Request;

class GadgestController extends AController
{
    public function gadgets()
    {
        $gadget1 = new Gadgets();

        $linhas = $gadget1->getGadgets();

        $lista = [];

        foreach ($linhas as $linha => $gadgets):

            $lista[$linha] = [];

            foreach ($gadgets as $gadget):

                array_push($lista[$linha],
                    [
                        'linha' => $gadget->getLinha(),
                        'columas' => $gadget->getColumas(),
                        'titulo' => $gadget->getTitulo(),
                        'nome' => $gadget->getNome(),
                        'recarregar_em' => $gadget->getTempoRecarregar(),
                        'display' => $gadget->getDisplay()
                    ]
                );

            endforeach;

        endforeach;

        return response()->json([
            'valid' => true,
            'dados' => $lista
        ]);
    }

    public function html($nomeGadget)
    {

        $gadget = Gadgets::getInstancia($nomeGadget);

        return response()->json([
            'valid' => true,
            'html' => html_entity_decode($gadget->html()),
            'recarregar_em' => $gadget->getTempoRecarregar(),
            'display' => $gadget->getDisplay()
        ]);
    }
}
