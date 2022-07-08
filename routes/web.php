<?php

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});

Auth::routes();

Route::get('/home', 'HomeController@index')->name('home');

Route::get('/', 'HomeController@index')->name('base');

Route::group(['prefix' => 'admin', 'as' => 'admin.', 'middleware' => 'auth'], function () {

    Route::resource('usuario', 'UsuarioController');
    Route::resource('projetolei', 'ProjetoLeiController');
    Route::resource('plenarioSessao', 'PlenarioSessaoController');
    Route::resource('partido', 'PartidoController');
    
    Route::get('usuario/altera-senha/{usuario}', ['as' => 'usuario.alterarSenha', 'uses' => 'UsuarioController@novaSenha']);
    Route::post('usuario/atualizar-senha/{usuario}', ['as' => 'usuario.atualizarSenha', 'uses' => 'UsuarioController@atualizarSenha']);

    Route::get('gadgets', ['as' => 'gadgets.index', 'uses' => 'GadgestController@gadgets']);
    Route::get('gadgets/html/{nome_gadget}', ['as' => 'gadgets.html', 'uses' => 'GadgestController@html']);


    Route::get('configuracao/abas', ['as' => 'configuracao.abas', 'uses' => 'ConfiguracaoController@abas']);
    Route::get('configuracao/configurar/{idAba}', ['as' => 'configuracao.configurar', 'uses' => 'ConfiguracaoController@configurar']);
    Route::post('configuracao/salvar', ['as' => 'configuracao.salvar', 'uses' => 'ConfiguracaoController@salvar']);

    Route::get('projetolei/{projetoLei}/destroy', ['as' => 'projetolei.destroy', 'uses' => 'ProjetoLeiController@destroy']);
    Route::get('projetolei/{projetoLei}/registrar-presenca', ['as' => 'projetolei.registrarPresenaca', 'uses' => 'ProjetoLeiController@registrarPresenca']);

    Route::post('projetoLei/{idProjetoLei}/votar', ['as' => 'projetolei.votar', 'uses' => 'ProjetoLeiController@votar']);

    Route::get('projetoLei/{projetoLei}/painel-votacao', ['as' => 'projetolei.painelVotacao', 'uses' => 'ProjetoLeiController@painelVotacao']);

    Route::get('projetoLei/{projetoLei}/painel-total-quorum', ['as' => 'projetolei.painelTotalQuorum', 'uses' => 'ProjetoLeiController@painelTotalQuorum']);
    Route::get('projetoLei/{projetoLei}/painel-total', ['as' => 'projetolei.painelTotal', 'uses' => 'ProjetoLeiController@painelTotal']);

    Route::get('projetoLei/{projetoLei}/avanca-projeto/{novoStatus}', ['as' => 'projetolei.avancaProjeto', 'uses' => 'ProjetoLeiController@atualizarStatusProjeto']);


    Route::get('projetoLei/{projetoLei}/relatorio', ['as' => 'projetolei.relatorio', 'uses' => 'ProjetoLeiController@relatorio']);

    Route::get('plenarioSessao/{plenarioSessao}/destroy', ['as' => 'plenarioSessao.destroy', 'uses' => 'PlenarioSessaoController@destroy']);
    Route::post('plenarioSessao/{plenarioSessao}/registrar-presenca', ['as' => 'plenarioSessao.registrarPresenaca', 'uses' => 'PlenarioSessaoController@registrarPresenca']);
    Route::get('plenarioSessao/{plenarioSessao}/avanca-projeto/{novoStatus}', ['as' => 'plenarioSessao.avancaProjeto', 'uses' => 'PlenarioSessaoController@atualizarStatusProjeto']);
    Route::get('plenarioSessao/{plenarioSessao}/relatorio', ['as' => 'plenarioSessao.relatorio', 'uses' => 'PlenarioSessaoController@relatorio']);

});