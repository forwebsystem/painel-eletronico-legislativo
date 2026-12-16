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
    Route::resource('projeto-lei', 'ProjetoLeiController');
    Route::resource('plenario-sessao', 'PlenarioSessaoController');
    Route::resource('questao-ordem', 'QuestaoOrdemController');
    Route::resource('partido', 'PartidoController');
    
    Route::get('usuario/altera-senha/{usuario}', ['as' => 'usuario.alterarSenha', 'uses' => 'UsuarioController@novaSenha']);
    Route::post('usuario/atualizar-senha/{usuario}', ['as' => 'usuario.atualizarSenha', 'uses' => 'UsuarioController@atualizarSenha']);

    Route::get('gadgets', ['as' => 'gadgets.index', 'uses' => 'GadgestController@gadgets']);
    Route::get('gadgets/html/{nome_gadget}', ['as' => 'gadgets.html', 'uses' => 'GadgestController@html']);


    Route::get('configuracao/abas', ['as' => 'configuracao.abas', 'uses' => 'ConfiguracaoController@abas']);
    Route::get('configuracao/configurar/{idAba}', ['as' => 'configuracao.configurar', 'uses' => 'ConfiguracaoController@configurar']);
    Route::post('configuracao/salvar', ['as' => 'configuracao.salvar', 'uses' => 'ConfiguracaoController@salvar']);

    Route::get('projeto-lei/{projetoLei}/destroy', ['as' => 'projeto-lei.destroy', 'uses' => 'ProjetoLeiController@destroy']);
    Route::get('projeto-lei/{projetoLei}/registrar-presenca', ['as' => 'projeto-lei.registrarPresenaca', 'uses' => 'ProjetoLeiController@registrarPresenca']);
    Route::post('projeto-lei/{idProjetoLei}/votar', ['as' => 'projeto-lei.votar', 'uses' => 'ProjetoLeiController@votar']);
    Route::get('projeto-lei/{projetoLei}/painel-votacao', ['as' => 'projeto-lei.painelVotacao', 'uses' => 'ProjetoLeiController@painelVotacao']);
    Route::get('projeto-lei/{projetoLei}/painel-dados', ['as' => 'projeto-lei.painelDados', 'uses' => 'ProjetoLeiController@painelDados']);
    Route::get('projeto-lei/{projetoLei}/painel-total-quorum', ['as' => 'projeto-lei.painelTotalQuorum', 'uses' => 'ProjetoLeiController@painelTotalQuorum']);
    Route::get('projeto-lei/{projetoLei}/painel-total', ['as' => 'projeto-lei.painelTotal', 'uses' => 'ProjetoLeiController@painelTotal']);
    Route::get('projeto-lei/{projetoLei}/avanca-projeto/{novoStatus}', ['as' => 'projeto-lei.avancaProjeto', 'uses' => 'ProjetoLeiController@atualizarStatusProjeto']);
    Route::get('projeto-lei/{projetoLei}/relatorio', ['as' => 'projeto-lei.relatorio', 'uses' => 'ProjetoLeiController@relatorio']);

    Route::get('plenario-sessao/{plenarioSessao}/destroy', ['as' => 'plenario-sessao.destroy', 'uses' => 'PlenarioSessaoController@destroy']);
    Route::post('plenario-sessao/{plenarioSessao}/registrar-presenca', ['as' => 'plenario-sessao.registrarPresenaca', 'uses' => 'PlenarioSessaoController@registrarPresenca']);
    Route::get('plenario-sessao/{plenarioSessao}/avanca-projeto/{novoStatus}', ['as' => 'plenario-sessao.avancaProjeto', 'uses' => 'PlenarioSessaoController@atualizarStatusProjeto']);
    Route::get('plenario-sessao/{plenarioSessao}/relatorio', ['as' => 'plenario-sessao.relatorio', 'uses' => 'PlenarioSessaoController@relatorio']);
    Route::get('plenario-sessao/{plenarioSessao}/painel-total', ['as' => 'plenario-sessao.painel-total', 'uses' => 'PlenarioSessaoController@painelTotal']);
    Route::get('plenario-sessao/{plenarioSessao}/painel', ['as' => 'plenario-sessao.painel', 'uses' => 'PlenarioSessaoController@painel']);

    Route::get('questao-ordem/{questaoOrdem}/destroy', ['as' => 'questao-ordem.destroy', 'uses' => 'QuestaoOrdemController@destroy']);
    Route::post('questao-ordem/{questaoOrdem}/registrar-presenca', ['as' => 'questao-ordem.registrarPresenaca', 'uses' => 'QuestaoOrdemController@registrarPresenca']);
    Route::get('questao-ordem/{questaoOrdem}/avanca-projeto/{novoStatus}', ['as' => 'questao-ordem.avancaProjeto', 'uses' => 'QuestaoOrdemController@atualizarStatusProjeto']);
    Route::get('questao-ordem/{questaoOrdem}/relatorio', ['as' => 'questao-ordem.relatorio', 'uses' => 'QuestaoOrdemController@relatorio']);
    Route::get('questao-ordem/{questaoOrdem}/painel-total', ['as' => 'questao-ordem.painel-total', 'uses' => 'QuestaoOrdemController@painelTotal']);

});