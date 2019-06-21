<?php

namespace Votacao\Providers;

use Illuminate\Support\ServiceProvider;
use Votacao\Repositories\ConfiguracaoRepository;
use Votacao\Repositories\ConfiguracaoAbaRepository;
use Votacao\Repositories\UsuarioRepository;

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
        ];

        foreach ($repositories as $repository):
            $list = explode('\\', $repository);

            array_splice($list, -1, 0, 'Eloquent');

            $eloquent = implode('\\', $list);

            $this->app->bind($repository, "${eloquent}Eloquent");

        endforeach;

    }

}
