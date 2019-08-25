<?php

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class VereadoresAparecidaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $usuarios = [
            [
                'email' => 'admin',
                'name' => 'Administrador Geral',
                'sigla' => '',
                'tipo_usuario' => \Votacao\Enum\TipoUsuario::ADMINISTRADOR,
                'perfil' => 'perfils/1.png',
                'password' => bcrypt('147258'),
            ], [
                'email' => 'regis',
                'name' => 'Regis',
                'sigla' => '',
                'tipo_usuario' => \Votacao\Enum\TipoUsuario::GESTOR,
                'perfil' => 'perfils/2.png',
                'password' => bcrypt('369258'),
            ], [
                'email' => 'Almeida',
                'name' => 'Almeida Ferreira Da Silva',
                'sigla' => 'MDB',
                'tipo_usuario' => \Votacao\Enum\TipoUsuario::PARLAMENTAR,
                'perfil' => 'perfils/3.jpeg',
                'password' => bcrypt('alm0315'),
            ], [
                'email' => 'Andre',
                'name' => 'André Fortaleza',
                'sigla' => 'PRTB',
                'tipo_usuario' => \Votacao\Enum\TipoUsuario::PARLAMENTAR,
                'perfil' => 'perfils/4.jpeg',
                'password' => bcrypt('and0415'),
            ], [
                'email' => 'Aldivo',
                'name' => 'Aldivo Araújo',
                'sigla' => 'PPS',
                'tipo_usuario' => \Votacao\Enum\TipoUsuario::PARLAMENTAR,
                'perfil' => 'perfils/5.jpeg',
                'password' => bcrypt('ald0515'),
            ], [
                'email' => 'Arnaldo',
                'name' => 'Arnaldo Leite Souza',
                'sigla' => 'MDB',
                'tipo_usuario' => \Votacao\Enum\TipoUsuario::PARLAMENTAR,
                'perfil' => 'perfils/6.jpeg',
                'password' => bcrypt('arn0615'),
            ], [
                'email' => 'Ataides',
                'name' => 'Ataídes Teixeira De Souza',
                'sigla' => 'PSDB',
                'tipo_usuario' => \Votacao\Enum\TipoUsuario::PARLAMENTAR,
                'perfil' => 'perfils/7.jpeg',
                'password' => bcrypt('ata0715'),
            ], [
                'email' => 'Ubiraci',
                'name' => 'Ubiraci Silva Santos',
                'sigla' => 'DC',
                'tipo_usuario' => \Votacao\Enum\TipoUsuario::PARLAMENTAR,
                'perfil' => 'perfils/8.jpeg',
                'password' => bcrypt('ubi0815'),
            ], [
                'email' => 'Edilson',
                'name' => 'Edilson Ferreira da Silva',
                'sigla' => 'MDB',
                'tipo_usuario' => \Votacao\Enum\TipoUsuario::PARLAMENTAR,
                'perfil' => 'perfils/9.jpeg',
                'password' => bcrypt('edi0915'),
            ], [
                'email' => 'Edson',
                'name' => 'Edson de Sousa Carvalho Filho',
                'sigla' => 'DC',
                'tipo_usuario' => \Votacao\Enum\TipoUsuario::PARLAMENTAR,
                'perfil' => 'perfils/10.jpeg',
                'password' => bcrypt('eds1015'),
            ], [
                'email' => 'Elias',
                'name' => 'Elias Junior',
                'sigla' => 'PDT',
                'tipo_usuario' => \Votacao\Enum\TipoUsuario::PARLAMENTAR,
                'perfil' => 'perfils/11.jpeg',
                'password' => bcrypt('eli1115'),
            ], [
                'email' => 'Erivelton',
                'name' => 'Erivelton Passos Silva',
                'sigla' => 'DC',
                'tipo_usuario' => \Votacao\Enum\TipoUsuario::PARLAMENTAR,
                'perfil' => 'perfils/12.jpeg',
                'password' => bcrypt('eri1215'),
            ], [
                'email' => 'Fabio',
                'name' => 'Fábio Rosa Florentino',
                'sigla' => 'PSC',
                'tipo_usuario' => \Votacao\Enum\TipoUsuario::PARLAMENTAR,
                'perfil' => 'perfils/13.jpeg',
                'password' => bcrypt('fab1315'),
            ], [
                'email' => 'Gilson',
                'name' => 'Gilson Rodrigues da Mata',
                'sigla' => 'MDB',
                'tipo_usuario' => \Votacao\Enum\TipoUsuario::PARLAMENTAR,
                'perfil' => 'perfils/14.jpeg',
                'password' => bcrypt('gil1415'),
            ], [
                'email' => 'Gleison',
                'name' => 'Gleison de Oliveira Flávio',
                'sigla' => 'MDB',
                'tipo_usuario' => \Votacao\Enum\TipoUsuario::PARLAMENTAR,
                'perfil' => 'perfils/15.jpeg',
                'password' => bcrypt('gle1515'),
            ], [
                'email' => 'Hilario',
                'name' => 'Hilário Silva Giacomet',
                'sigla' => 'PSB',
                'tipo_usuario' => \Votacao\Enum\TipoUsuario::PARLAMENTAR,
                'perfil' => 'perfils/16.jpeg',
                'password' => bcrypt('hil1615'),
            ], [
                'email' => 'Isaac',
                'name' => 'Isaac Afonso Martins',
                'sigla' => 'PR',
                'tipo_usuario' => \Votacao\Enum\TipoUsuario::PARLAMENTAR,
                'perfil' => 'perfils/17.jpeg',
                'password' => bcrypt('isa1715'),
            ], [
                'email' => 'Leandro',
                'name' => 'Leandro Junior Maurilho da Silva',
                'sigla' => 'PV',
                'tipo_usuario' => \Votacao\Enum\TipoUsuario::PARLAMENTAR,
                'perfil' => 'perfils/18.jpeg',
                'password' => bcrypt('lea1815'),
            ], [
                'email' => 'Lelis',
                'name' => 'Lelis Pereira Rodrigues',
                'sigla' => 'DEM',
                'tipo_usuario' => \Votacao\Enum\TipoUsuario::PARLAMENTAR,
                'perfil' => 'perfils/19.jpeg',
                'password' => bcrypt('lel1915'),
            ], [
                'email' => 'Velomar',
                'name' => 'Velomar Vieira de Souza',
                'sigla' => 'SD',
                'tipo_usuario' => \Votacao\Enum\TipoUsuario::PARLAMENTAR,
                'perfil' => 'perfils/20.jpeg',
                'password' => bcrypt('vel2015'),
            ], [
                'email' => 'Helvecino',
                'name' => 'Helvecino Moura',
                'sigla' => 'PT',
                'tipo_usuario' => \Votacao\Enum\TipoUsuario::PARLAMENTAR,
                'perfil' => 'perfils/21.jpeg',
                'password' => bcrypt('hel2115'),
            ], [
                'email' => 'Manoel',
                'name' => 'Manoel Nascimento Macedo',
                'sigla' => 'DEM',
                'tipo_usuario' => \Votacao\Enum\TipoUsuario::PARLAMENTAR,
                'perfil' => 'perfils/22.jpeg',
                'password' => bcrypt('man2215'),
            ], [
                'email' => 'Claudio',
                'name' => 'Claúdio José Pires do Nascimento',
                'sigla' => 'PRB',
                'tipo_usuario' => \Votacao\Enum\TipoUsuario::PARLAMENTAR,
                'perfil' => 'perfils/23.jpeg',
                'password' => bcrypt('cla2315'),
            ], [
                'email' => 'Joao',
                'name' => 'João de Lima Santana',
                'sigla' => 'PRP',
                'tipo_usuario' => \Votacao\Enum\TipoUsuario::PARLAMENTAR,
                'perfil' => 'perfils/24.jpeg',
                'password' => bcrypt('joa2415'),
            ], [
                'email' => 'Rosildo',
                'name' => 'Rosildo Manoel da Silva',
                'sigla' => 'PP',
                'tipo_usuario' => \Votacao\Enum\TipoUsuario::PARLAMENTAR,
                'perfil' => 'perfils/25.jpeg',
                'password' => bcrypt('ros2515'),
            ], [
                'email' => 'Vilmar',
                'name' => 'Vilmar Mariano',
                'sigla' => 'MDB',
                'tipo_usuario' => \Votacao\Enum\TipoUsuario::PARLAMENTAR,
                'perfil' => 'perfils/26.jpeg',
                'password' => bcrypt('vil2615'),
            ], [
                'email' => 'Willian',
                'name' => 'Willian Rodrigues Figueiredo',
                'sigla' => 'PCdoB',
                'tipo_usuario' => \Votacao\Enum\TipoUsuario::PARLAMENTAR,
                'perfil' => 'perfils/27.jpeg',
                'password' => bcrypt('wil2715'),
            ],
        ];

        foreach ($usuarios as $usuario):

            if (!empty($usuario['sigla'])) {

                $partido = \Votacao\Model\Partido::where('sigla', $usuario['sigla'])->first();

                $usuario['partido_id'] = $partido->id;
            }

            unset($usuario['sigla']);

            DB::table('users')->insert($usuario);
        endforeach;
    }
}
