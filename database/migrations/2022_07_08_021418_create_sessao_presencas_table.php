<?php

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

/**
 * Class CreateSessaoPresencasTable.
 */
class CreateSessaoPresencasTable extends Migration
{
	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('sessao_presencas', function(Blueprint $table) {
            $table->increments('id');

			$table->integer('plenario_sessao_id')->unsigned()->nullable();
            $table->integer('usuario_id')->unsigned()->nullable();
			$table->ipAddress('ip_address')->nullable();
            $table->string('user_agent')->nullable();
			
			$table->unique(['plenario_sessao_id', 'usuario_id']);
			$table->foreign('plenario_sessao_id')->references('id')->on('plenario_sessoes');
			$table->foreign('usuario_id')->references('id')->on('users');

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
		Schema::drop('sessao_presencas');
	}
}
