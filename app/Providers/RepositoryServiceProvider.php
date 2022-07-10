<?php

namespace Votacao\Providers;

use Illuminate\Support\ServiceProvider;
use Votacao\Repositories\ConfiguracaoRepository;
use Votacao\Repositories\ConfiguracaoAbaRepository;
use Votacao\Repositories\OrdemPedidoRepository;
use Votacao\Repositories\UsuarioRepository;
use Votacao\Repositories\ProjetoLeiRepository;
use Votacao\Repositories\ProjetoLeiPresencaRepository;
use Votacao\Repositories\ProjetoLeiVotacaoRepository;
use Votacao\Repositories\PartidoRepository;
use Votacao\Repositories\PlenarioSessaoRepository;
use Votacao\Repositories\QuestaoOrdemRepository;
use Votacao\Repositories\SessaoPresencaRepository;

class RepositoryServiceProvider extends ServiceProvider
{

    /**
     * Register the application services.
     *
     * @return void
     */
    public function register()
    {
        
        $repositories = [
            ConfiguracaoRepository::class,
            ConfiguracaoAbaRepository::class,
            UsuarioRepository::class,
            ProjetoLeiRepository::class,
            PlenarioSessaoRepository::class,
            SessaoPresencaRepository::class,
            ProjetoLeiPresencaRepository::class,
            ProjetoLeiVotacaoRepository::class,
            QuestaoOrdemRepository::class,
            OrdemPedidoRepository::class,
            PartidoRepository::class
        ];

        foreach ($repositories as $repository):
            $list = explode('\\', $repository);

            array_splice($list, -1, 0, 'Eloquent');

            $eloquent = implode('\\', $list);

            $this->app->bind($repository, "${eloquent}Eloquent");

        endforeach;

    }

}
