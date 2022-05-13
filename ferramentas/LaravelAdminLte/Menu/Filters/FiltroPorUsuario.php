<?php 

namespace Ferramentas\LaravelAdminLte\Menu\Filters;

use Exception;
use JeroenNoten\LaravelAdminLte\Menu\Filters\FilterInterface;
use JeroenNoten\LaravelAdminLte\Menu\Builder;
use JeroenNoten\LaravelAdminLte\Menu\ActiveChecker;

class FiltroPorUsuario implements FilterInterface
{
    private $activeChecker;

    private $usuarios = [
        \Votacao\Enum\TipoUsuario::PARLAMENTAR => [
            'principal',
            'votar'
        ],
        \Votacao\Enum\TipoUsuario::GESTOR => [
            'principal',
            'projetosDeLeis',
        ]
    ];

    public function __construct(ActiveChecker $activeChecker)
    {
        $this->activeChecker = $activeChecker;
    }

    public function transform($item, Builder $builder)
    {
        try { 
            if( \Auth::user()->tipo_usuario == \Votacao\Enum\TipoUsuario::ADMINISTRADOR ){
                return $item;
            }

            if(in_array($item['name'], $this->usuarios[\Auth::user()->tipo_usuario])){
                return $item;
            }
        } catch (Exception $e){
            return false;
        }
        // Verificar qual o tipo de usuario que será carregadao
        return false;
    }
}



?>