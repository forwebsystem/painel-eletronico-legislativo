<?php

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

/**
 * Class CreateConfiguracaoAbasTable.
 */
class CreateConfiguracaoAbasTable extends Migration
{
	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('configuracao_abas', function(Blueprint $table) {
            $table->increments('id');

            $table->string('icone');
            $table->string('classe_fundo');
            $table->string('descricao');
            $table->string('titulo');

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
		Schema::drop('configuracao_abas');
	}
}
