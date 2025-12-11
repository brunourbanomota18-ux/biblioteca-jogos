<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('jogos', function (Blueprint $table) {
            $table->id();
            
            // Informações principais
            $table->string('titulo');              // Nome do jogo
            $table->string('desenvolvedora');      // Quem criou
            $table->string('genero');              // Ação, RPG...
            $table->string('plataforma');          // PC, PS5...
            $table->integer('ano_lancamento');     // 2024
            
            // Gerenciamento pessoal
            $table->string('status');              // Jogando, Zerado...
            $table->decimal('nota', 3, 1)->nullable(); // 0.0 a 10.0 (pode ser nulo)
            $table->text('observacoes')->nullable();   // Texto longo (opcional)
            $table->string('capa')->nullable();        // Caminho da imagem (opcional)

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
        Schema::dropIfExists('jogos');
    }
};