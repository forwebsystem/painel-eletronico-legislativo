<?php

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

/**
 * Class CreateProjetoLeiVotacaosTable.
 */
class CreateProjetoLeiVotacoesTable extends Migration
{
	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('projeto_lei_votacoes', function(Blueprint $table) {
            $table->increments('id');

			$table->integer('projeto_lei_id')->unsigned()->nullable();
			$table->integer('usuario_id')->unsigned()->nullable();
			$table->char('opcao')->nullable();
			$table->ipAddress('ip_address')->nullable();
            $table->string('user_agent')->nullable();

            $table->timestamps();

			$table->unique(['projeto_lei_id', 'usuario_id']);
			$table->foreign('projeto_lei_id')->references('id')->on('projeto_leis');
			$table->foreign('usuario_id')->references('id')->on('users');

		});
	}

	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('projeto_lei_votacoes');
	}
}
