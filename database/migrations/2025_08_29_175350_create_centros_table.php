<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('centros', function (Blueprint $table) {
            $table->id();
    $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();

    $table->string('nome_centro'); // Nome oficial do centro
    $table->string('bairro')->nullable();// Endereço ou bairro
    $table->string('provincia'); // Para facilitar filtragem por província
    $table->string('municipio')->nullable();
    $table->decimal('latitude', 10, 7);
    $table->decimal('longitude', 10, 7);
    $table->string('telefone'); // Telefone de contato
    $table->string('email')->nullable(); // Email institucional

    $table->string('numero_alvara')->nullable(); // Número do alvará de funcionamento
    $table->date('validade_alvara')->nullable(); // Validade do alvará

    $table->string('imagem')->nullable(); // Caminho da imagem do centro (logo ou foto)
    $table->string('responsavel')->nullable(); // Nome do responsável pelo centro

    $table->boolean('ativo')->default(true); // Status do centro

    $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('centros');
    }
};
