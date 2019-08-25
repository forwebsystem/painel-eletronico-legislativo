<?php

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

/**
 * Class CreatePartidosTable.
 */
class CreatePartidosTable extends Migration
{
	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('partidos', function(Blueprint $table) {
            $table->increments('id');
			$table->string('descricao');
			$table->string('sigla')->unique();

            $table->timestamps();
		});

		Schema::table('users', function(Blueprint $table) {

			$table->integer('partido_id')->unsigned()->nullable();
			$table->foreign('partido_id')->references('id')->on('partidos');

		});
	}

	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{

		Schema::table('users', function(Blueprint $table) {

			$table->dropForeign("users_partido_id_foreign");
			$table->dropSpatialIndex('users_partido_id_foreign');
			$table->dropColumn('partido_id');

		});

		Schema::drop('partidos');

	}
}
