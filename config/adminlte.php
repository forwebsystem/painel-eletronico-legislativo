<?php

return [

    /*
    | ------------------------------------------------- -------------------------
    |           Título
    | ------------------------------------------------- -------------------------
    |
    | O título padrão do seu painel de administração, isso vai para a tag de título
    | da sua página. Você pode substituí-lo por página com a seção de título.
    | Opcionalmente, você também pode especificar um prefixo de título e / ou um postfix.
    |
    */

    'title' => 'Painel eletrônico legislativo',

    'title_prefix' => 'PEL :: ',

    'title_postfix' => '',

    /*
    | ------------------------------------------------- -------------------------
    |           Logotipo
    | ------------------------------------------------- -------------------------
    |
    | Este logotipo é exibido no canto superior esquerdo do seu painel de administração.
    | Você pode usar HTML básico aqui, se quiser. O logotipo também tem um mini
    | variante, usada para a mini barra lateral. Faça 3 letras ou mais
    |
    */

    'logo' => '<b>Painel </b>Eletrônico',

    'logo_mini' => '<b>P</b>E',

    /*
    | ------------------------------------------------- -------------------------
    |           Cor da pele
    | ------------------------------------------------- -------------------------
    |
    | Escolha uma cor de pele para o seu painel de administração. As cores da pele disponíveis:
    | azul, preto, roxo, amarelo, vermelho e verde. Cada pele também tem um
    | ligth variante: luz azul, luz púrpura, luz púrpura, etc.
    |
    */

    'skin' => 'green',

    /*
    |-------------------------------------------------- ------------------------
    |           Layout
    | ------------------------------------------------- -------------------------
    |
    | Escolha um layout para o seu painel de administração. As opções de layout disponíveis:
    | null, 'boxed', 'fixed', 'top-nav'. null é o padrão, top-nav
    | remove a barra lateral e coloca seu menu na barra de navegação superior
    |
    */

    'layout' => null,

    /*
    | ------------------------------------------------- -------------------------
    |           Recolher barra lateral
    | ------------------------------------------------- -------------------------
    |
    | Aqui escolhemos e opção para poder começar com um lado recolhido
    | Barra. Para ajustar o layout da barra lateral, basta definir isso como verdadeiro
    | isso é compatível com layouts, exceto a opção de layout top-nav
    |
    */

    'collapse_sidebar' => false,

    /*
    | ------------------------------------------------- -------------------------
    |           URLs
    | ------------------------------------------------- -------------------------
    |
    | Cadastre aqui seu painel, faça o logout, faça o login e registre os URLs. o
    | URL de logout envia automaticamente uma solicitação POST no Laravel 5.3 ou superior.
    | Você pode definir a solicitação para um GET ou POST com logout_method.
    | Configure register_url para null se você não quiser um link de registro.
    |
    */

    'dashboard_url' => 'home',

    'logout_url' => 'logout',

    'logout_method' => null,

    'login_url' => 'login',

    'register_url' => null,

    /*
    |--------------------------------------------------------------------------
    | Menu Items
    |--------------------------------------------------------------------------
    |
    | Especifique seus itens de menu para exibir na barra lateral esquerda. Cada item de menu
    | deve ter um texto e um URL. Você também pode especificar um ícone
    | Fonte Incrível. Uma string em vez de uma matriz representa um cabeçalho na barra lateral
    | layout. O 'can' é um filtro na funcionalidade Gate do Laravel.
    |
    */

    'menu' => [
        [
            'text' => 'Principal',
            'route'  => 'home',
            'icon' => 'home',
            'name' => 'principal',
        ],
        'GERAL',
        [
            'text' => 'Projetos de Leis',
            'route'  => 'admin.projeto-lei.index',
            'icon' => 'balance-scale',
            'name' => 'projetosDeLeis'
        ],
        [
            'text' => 'Ponto eletrônico',
            'route'  => 'admin.plenario-sessao.index',
            'icon' => 'tasks',
            'name' => 'plenarioSessao'
        ],
        [
            'text' => 'Questão de ordem',
            'route'  => 'admin.questao-ordem.index',
            'icon' => 'clock',
            'name' => 'questaoOrdem'
        ],
        'CONFIGURAÇÃO',

        [
            'text' => 'Partidos',
            'route'  => 'admin.partido.index',
            'icon' => 'bank',
            'name' => 'partidos',
            'can' => false
        ],
        [
            'text'    => 'Acesso',
            'icon'    => 'users',
            'name'    => 'acesso',
            'submenu' => [
                [
                    'text' => 'Usuarios',
                    'route'  => 'admin.usuario.index',
                    'icon' => 'user',
                    'name' => 'usuario'
                ]
            ],
        ],
        [
            'text' => 'Configurações gerais',
            'route'  => 'admin.configuracao.abas',
            'icon' => 'sliders',
            'name' => 'configuracao',
            'active'  => ['admin/configuracao/*'],

        ]
    ],

    /*
    | ------------------------------------------------- -------------------------
    | Filtros de Menu
    | ------------------------------------------------- -------------------------
    |
    | Escolha quais filtros você deseja incluir para renderizar o menu.
    | Você pode adicionar seus próprios filtros a este array depois de criá-los.
    | Você pode comentar o GateFilter se não quiser usar o Laravel
    | construído na funcionalidade Gate
    |
    */

    'filters' => [
        JeroenNoten\LaravelAdminLte\Menu\Filters\HrefFilter::class,
        JeroenNoten\LaravelAdminLte\Menu\Filters\ActiveFilter::class,
        JeroenNoten\LaravelAdminLte\Menu\Filters\SubmenuFilter::class,
        JeroenNoten\LaravelAdminLte\Menu\Filters\ClassesFilter::class,
        JeroenNoten\LaravelAdminLte\Menu\Filters\GateFilter::class,
        Ferramentas\LaravelAdminLte\Menu\Filters\FiltroPorUsuario::class,
    ],

    /*
    | ------------------------------------------------- -------------------------
    | Inicialização de Plugins
    | ------------------------------------------------- -------------------------
    |
    | Escolha quais plug-ins JavaScript devem ser incluídos. Neste momento,
    | apenas DataTables é suportado como um plugin. Configure o valor para true
    | para incluir o arquivo JavaScript de um CDN por meio de uma tag de script.
    |
    */

    'plugins' => [
        'datatables' => true,
        'select2'    => true,
        'chartjs'    => true,
    ],
];
