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

    private function configuracaoAbas()
    {

        $configuracaoAbas = [
            [
                'id' => '1',
                'icone' => 'fa fa-gears',
                'classe_fundo' => 'bg-blue',
                'titulo' => 'Cadastrar plenário',
                'descricao' => 'Configurações plenário',
            ], [
                'id' => '2',
                'icone' => 'fa fa-television',
                'classe_fundo' => 'bg-blue',
                'titulo' => 'Painel de votação',
                'descricao' => 'Configurações do painel de votação',
            ], [
                'id' => '3',
                'icone' => 'fa fa-object-group',
                'classe_fundo' => 'bg-blue',
                'titulo' => 'Painel de resultado',
                'descricao' => 'Configurações do painel de resultado',
            ]

        ];

        foreach ($configuracaoAbas as $configuracao):
            \Votacao\Model\ConfiguracaoAba::updateOrCreate(['id' => $configuracao['id']], $configuracao);
        endforeach;

    }

    private function configuracao()
    {
        $configuracoes = [
            [
                'configuracao_aba_id' => '1',
                'chave' => 'titulo_plenario',
                'titulo' => 'Nome do plenário',
                'descricao' => 'Nome que será mostrado tanto nos paineis quanto no relatório',
                'componente_tipo' => 'Texto',
                'componente_opcoes' => json_encode([]),
            ], [
                'configuracao_aba_id' => '2',
                'chave' => 'painel_resultado_fonte',
                'titulo' => 'Tamanho da fonte',
                'descricao' => 'Tamanho da fonte que será apresentado no painel de votação',
                'componente_tipo' => 'Number',
                'componente_opcoes' => json_encode(['min' => '15', 'max' => '150']),
            ], [
                'configuracao_aba_id' => '2',
                'chave' => 'painel_resultado_cor',
                'titulo' => 'Cor de fundo',
                'descricao' => 'Cor de fundo do painel de votação',
                'componente_tipo' => 'Color',
                'componente_opcoes' => json_encode([]),
            ], [
                'configuracao_aba_id' => '2',
                'chave' => 'painel_resultado_cor_painel',
                'titulo' => 'Cor do painel',
                'descricao' => 'Cor do painel de votação',
                'componente_tipo' => 'Color',
                'componente_opcoes' => json_encode([]),
            ], [
                'configuracao_aba_id' => '2',
                'chave' => 'painel_resultado_tempo_recarregar',
                'titulo' => 'Tempo de recarregar',
                'descricao' => 'Quanto tempo em segundos que a tela deve ser recarregada?',
                'componente_tipo' => 'Number',
                'componente_opcoes' => json_encode(['min' => '1', 'max' => '60']),
            ], [
                'configuracao_aba_id' => '3',
                'chave' => 'painel_total_fonte',
                'titulo' => 'Tamanho da fonte',
                'descricao' => 'Tamanho da fonte que será apresentado no painel de votação',
                'componente_tipo' => 'Number',
                'componente_opcoes' => json_encode(['min' => '15', 'max' => '150']),
            ], [
                'configuracao_aba_id' => '3',
                'chave' => 'painel_total_cor',
                'titulo' => 'Cor de fundo',
                'descricao' => 'Cor de fundo do painel de votação',
                'componente_tipo' => 'Color',
                'componente_opcoes' => json_encode([]),
            ], [
                'configuracao_aba_id' => '3',
                'chave' => 'painel_total_cor_painel',
                'titulo' => 'Cor do painel',
                'descricao' => 'Cor do painel de votação',
                'componente_tipo' => 'Color',
                'componente_opcoes' => json_encode([]),
            ], [
                'configuracao_aba_id' => '3',
                'chave' => 'painel_total_tempo_recarregar',
                'titulo' => 'Tempo de recarregar',
                'descricao' => 'Quanto tempo em segundos que a tela deve ser recarregada?',
                'componente_tipo' => 'Number',
                'componente_opcoes' => json_encode(['min' => '1', 'max' => '60']),
            ],
        ];

        foreach ($configuracoes as $configuracao):
            \Votacao\Model\Configuracao::updateOrCreate(['chave' => $configuracao['chave']], $configuracao);
        endforeach;

    }

}
