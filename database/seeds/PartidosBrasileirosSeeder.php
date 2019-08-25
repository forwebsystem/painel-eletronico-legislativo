<?php

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PartidosBrasileirosSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $partidos = [
            [
                'id' => '15',
                'sigla' => 'MDB',
                'descricao' => 'Movimento Democrático Brasileiro',
            ], [
                'id' => '13',
                'sigla' => 'PT',
                'descricao' => 'Partido dos Trabalhadores',
            ], [
                'id' => '45',
                'sigla' => 'PSDB',
                'descricao' => 'Partido da Social Democracia Brasileira',
            ], [
                'id' => '11',
                'sigla' => 'PP',
                'descricao' => 'Progressistas',
            ], [
                'id' => '12',
                'sigla' => 'PDT',
                'descricao' => 'Partido Democrático Trabalhista',
            ], [
                'id' => '14',
                'sigla' => 'PTB',
                'descricao' => 'Partido Trabalhista Brasileiro',
            ], [
                'id' => '25',
                'sigla' => 'DEM',
                'descricao' => 'Democratas',
            ], [
                'id' => '22',
                'sigla' => 'PR',
                'descricao' => 'Partido Liberal',
            ], [
                'id' => '40',
                'sigla' => 'PSB',
                'descricao' => 'Partido Socialista Brasileiro',
            ], [
                'id' => '23',
                'sigla' => 'PPS',
                'descricao' => 'Cidadania',
            ], [
                'id' => '20',
                'sigla' => 'PSC',
                'descricao' => 'Partido Social Cristão',
            ], [
                'id' => '10',
                'sigla' => 'PRB',
                'descricao' => 'Republicano',
            ], [
                'id' => '65',
                'sigla' => 'PCdoB',
                'descricao' => 'Partido Comunista do Brasil',
            ], [
                'id' => '43',
                'sigla' => 'PV',
                'descricao' => 'Partido Verde',
            ], [
                'id' => '55',
                'sigla' => 'PSD',
                'descricao' => 'Partido Social Democrático',
            ], [
                'id' => '17',
                'sigla' => 'PSL',
                'descricao' => 'Partido Social Liberal',
            ], [
                'id' => '33',
                'sigla' => 'PMN',
                'descricao' => 'Partido da Mobilização Nacional',
            ], [
                'id' => '77',
                'sigla' => 'SD',
                'descricao' => 'Solidariedade',
            ], [
                'id' => '31',
                'sigla' => 'PHS',
                'descricao' => 'Partido Humanista da Solidariedade',
            ], [
                'id' => '36',
                'sigla' => 'PTC',
                'descricao' => 'Partido Trabalhista Cristão',
            ], [
                'id' => '27',
                'sigla' => 'DC',
                'descricao' => 'Democracia Cristã',
            ], [
                'id' => '19',
                'sigla' => 'PODE',
                'descricao' => 'Podemos',
            ], [
                'id' => '50',
                'sigla' => 'PSOL',
                'descricao' => 'Partido Socialismo e Liberdade',
            ], [
                'id' => '28',
                'sigla' => 'PRTB',
                'descricao' => 'Partido Renovador Trabalhista Brasileiro',
            ], [
                'id' => '90',
                'sigla' => 'PROS',
                'descricao' => 'Partido Republicano da Ordem Social',
            ], [
                'id' => '35',
                'sigla' => 'PMB',
                'descricao' => 'Partido da Mulher Brasileira',
            ], [
                'id' => '30',
                'sigla' => 'NOVO',
                'descricao' => 'Partido Novo',
            ], [
                'id' => '18',
                'sigla' => 'REDE',
                'descricao' => 'Rede Sustentabilidade',
            ], [
                'id' => '16',
                'sigla' => 'PSTU',
                'descricao' => 'Partido Socialista dos Trabalhadores Unificado',
            ], [
                'id' => '21',
                'sigla' => 'PCB',
                'descricao' => 'Partido Comunista Brasileiro',
            ], [
                'id' => '29',
                'sigla' => 'PCO',
                'descricao' => 'Partido da Causa Operária',
            ], [
                'id' => '44',
                'sigla' => 'PRP',
                'descricao' => 'Partido Republicano Progressista',
            ], 
        ];

        foreach ($partidos as $partido) {
            DB::table('partidos')->insert($partido);
        }
    }
}
