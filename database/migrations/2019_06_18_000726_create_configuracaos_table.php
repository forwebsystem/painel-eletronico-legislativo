<?php

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

/**
 * Class CreateConfiguracaosTable.
 */
class CreateConfiguracaosTable extends Migration
{
	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('configuracaos', function(Blueprint $table) {
            $table->increments('id');

            $table->string('chave')->unique()->nullable();
            $table->string('titulo');
            $table->string('descricao');

            $table->integer('configuracao_aba_id')->unsigned()->nullable();
            $table->foreign('configuracao_aba_id')->references('id')->on('configuracao_abas');

            $table->string('componente_tipo');
            $table->string('componente_opcoes');
            $table->string('valor')->nullable();

            $table->softDeletes();
            $table->timestamps();
		});
	}

	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('configuracaos');
	}
}
