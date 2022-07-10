<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateOrdemPedidoTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('ordem_pedidos', function (Blueprint $table) {
            $table->increments('id');

            $table->integer('ordem')->unsigned();
            $table->integer('questao_ordem_id')->unsigned();
            $table->integer('usuario_id')->unsigned();
            $table->ipAddress('ip_address')->nullable();
            $table->string('user_agent')->nullable();

            $table->foreign('questao_ordem_id')->references('id')->on('questao_ordens');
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
        Schema::dropIfExists('ordem_pedidos');
    }
}
