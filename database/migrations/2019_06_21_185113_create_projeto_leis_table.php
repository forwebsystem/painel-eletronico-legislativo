<?php

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

/**
 * Class CreateProjetoLeisTable.
 */
class CreateProjetoLeisTable extends Migration
{
	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('projeto_leis', function(Blueprint $table) {
            $table->increments('id');
			$table->string('numero_lei')->nullable();;
			$table->string('titulo');
			$table->text('descricao');
			$table->date('data_votacao')->nullable();;
			$table->char('status');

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
		Schema::drop('projeto_leis');
	}
}
