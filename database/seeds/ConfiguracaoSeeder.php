<?php

use Illuminate\Database\Seeder;

class ConfiguracaoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {

        $this->configuracaoAbas();
        $this->configuracao();
    }

    private function configuracao()
    {
        $configuracoes = [
            [
                'configuracao_aba_id' => '1',
                'chave' => 'distribuidor_ativo',
                'titulo' => 'Distribuidores ativo',
                'descricao' => 'Se deve ou não mostrar os distribuidores atibos',
                'componente_tipo' => 'Select',
                'componente_opcoes' => json_encode(['opcoes' => ['S' => 'Sim', 'N' => 'Não']]),
            ], [
                'configuracao_aba_id' => '2',
                'chave' => 'bonus_primeira_compra_geracao',
                'titulo' => 'Geração de bonus de primeira cmpra',
                'descricao' => '',
                'componente_tipo' => 'Number',
                'componente_opcoes' => json_encode([]),
            ], [
                'configuracao_aba_id' => '3',
                'chave' => 'bonus_ativacao_mensal_valor_bonus',
                'titulo' => 'Valor Bônus:',
                'descricao' => '',
                'componente_tipo' => 'Number',
                'componente_opcoes' => json_encode([])
            ], [
                'configuracao_aba_id' => '3',
                'chave' => 'bonus_ativacao_mensal_valor_pontuacao_binaria',
                'titulo' => 'Pontuacao Binaria:',
                'descricao' => '',
                'componente_tipo' => 'Number',
                'componente_opcoes' => json_encode([]),
            ], [
                'configuracao_aba_id' => '3',
                'chave' => 'bonus_ativacao_mensal_pontuacao_unilevel',
                'titulo' => 'Pontuacao Unilevel:',
                'descricao' => '',
                'componente_tipo' => 'Number',
                'componente_opcoes' => json_encode([]),
            ], [
                'configuracao_aba_id' => '3',
                'chave' => 'bonus_ativacao_mensal_geracao_maxina_pagamento',
                'titulo' => 'Geração maxima para pagamento do bonus:',
                'descricao' => '',
                'componente_tipo' => 'Number',
                'componente_opcoes' => json_encode([]),
            ]
        ];

        foreach ($configuracoes as $configuracao):
            \Votacao\Model\Configuracao::updateOrCreate(['chave' => $configuracao['chave']], $configuracao);
        endforeach;

    }

    private function configuracaoAbas()
    {

        $configuracaoAbas = [
            [
                'id' => '1',
                'icone' => 'fa fa-th',
                'classe_fundo' => 'bg-blue',
                'titulo' => 'Gadgets',
                'descricao' => 'Configuração dos gadgets',
            ], [
                'id' => '2',
                'icone' => 'fa fa-gears',
                'classe_fundo' => 'bg-blue',
                'titulo' => 'Bonus',
                'descricao' => 'Configurações de bônus',
            ], [
                'id' => '3',
                'icone' => 'fa fa-calendar',
                'classe_fundo' => 'bg-blue',
                'titulo' => 'Ativação mensal',
                'descricao' => 'Configurações da ativação mensal',
            ]

        ];

        foreach ($configuracaoAbas as $configuracao):
            \Votacao\Model\ConfiguracaoAba::updateOrCreate(['id' => $configuracao['id']], $configuracao);
        endforeach;

    }
}
