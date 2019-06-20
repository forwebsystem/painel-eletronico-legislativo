<?php
/**
 * Created by PhpStorm.
 * User: joaopaulo
 * Date: 16/07/18
 * Time: 19:25
 */

namespace Ferramentas\Gadgets;


use Ferramentas\Gadgets\Interfaces\IGadGet;

class Gadgets
{

    /**
     * @param $nomeGadget
     * @return IGadGet
     * @throws \Exception
     */
    public static function getInstancia($nomeGadget)
    {
        $instancia = "\\Votacao\\Gadgets\\{$nomeGadget}";

        $gadget = new $instancia();

        if (!$gadget instanceof IGadGet) {
            throw new \Exception("A classe {$nomeGadget} não e um gadget valido");
        }

        return $gadget;
    }

    /**
     * @return IGadGet[]
     * @throws \Exception
     */
    public function getGadgets()
    {

        $diretorioBase = app_path('Gadgets/*.php');

        $arquivos = glob($diretorioBase);

        $gadgetsPorLinha = [];

        foreach ($arquivos as $caminhoCompleto):

            $nomeGadget = pathinfo($caminhoCompleto, PATHINFO_FILENAME);

            $gadget = $this->getInstancia($nomeGadget);

            if (!$gadget->ativo()) {
                continue;
            }

            if (empty($gadgetsPorLinha[$gadget->getLinha()])) {
                $gadgetsPorLinha[$gadget->getLinha()] = [];
            }

            array_push($gadgetsPorLinha[$gadget->getLinha()], [
                'gadget' => $gadget,
                'ordem' => $gadget->ordem()
            ]);

        endforeach;

        $linhas = [];
        foreach ($gadgetsPorLinha as $linha => $gadgets):

            usort($gadgets, function ($a, $b) {
                return $a['ordem'] > $b['ordem'];
            });

            $linhas[$linha] = array_map(function ($gadget) {
                return $gadget['gadget'];
            }, $gadgets);

        endforeach;

        return $linhas;
    }

}