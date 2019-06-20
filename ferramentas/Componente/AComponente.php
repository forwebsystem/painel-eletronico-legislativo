<?php
/**
 * Created by PhpStorm.
 * User: joaopaulo
 * Date: 06/08/18
 * Time: 22:59
 */

namespace Ferramentas\Componente;


abstract class AComponente
{
    protected $id;

    protected $descricao;

    protected $valor;

    protected $opcoesCopmponente = [];

    protected $ajuda;

    abstract public function html();


    /**
     * @param mixed $id
     * @return AComponente
     */
    public function setId($id)
    {
        $this->id = $id;
        return $this;
    }

    /**
     * @param mixed $descricao
     * @return AComponente
     */
    public function setDescricao($descricao)
    {
        $this->descricao = $descricao;
        return $this;
    }

    /**
     * @param mixed $valor
     * @return AComponente
     */
    public function setValor($valor)
    {
        $this->valor = $valor;
        return $this;
    }

    /**
     * @param array $opcoesCopmponente
     * @return AComponente
     */
    public function setOpcoesCopmponente(array $opcoesCopmponente)
    {
        $this->opcoesCopmponente = $opcoesCopmponente;
        return $this;
    }

    public function __construct(array $opcoes)
    {
        foreach ($opcoes as $opcao => $valor):
            $this->{$opcao} = $valor;
        endforeach;
    }

    public function __toString()
    {
        echo $this->html();
        return '';
    }

    public static function getComponente($configuracao, array $opcoes = [])
    {
        $tipo = $configuracao->componente_tipo;

        $elemento = "\Ferramentas\Componente\\{$tipo}\\{$tipo}";
        $opcoesValidas = (array)json_decode($configuracao->componente_opcoes);

        $componente = new $elemento($opcoesValidas);

        //->componente_tipo, $configuracao->titulo, $configuracao->componente_opcoes, $configuracao->valor
        $componente->id = $configuracao->chave;
        $componente->descricao = $configuracao->titulo;
        $componente->opcoesCopmponente =  array_merge(['class' => 'form-control'], $opcoes );
        $componente->ajuda = $configuracao->descricao;
        $componente->valor = $configuracao->valor;

        return $componente;
    }


}