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
        Schema::create('sangues', function (Blueprint $table) {
             $table->id();
              $table->unsignedBigInteger('doacao_id');
            $table->foreign('doacao_id')->references('id')->on('doacoes')->onDelete('cascade');
            $table->string('codigo_bolsa')->unique();
            $table->enum('status', ['pendente', 'concluida', 'cancelada'])->default('pendente');

            // Exames após a doação
            $table->boolean('hiv')->default(false);
            $table->boolean('hepatite_b')->default(false);
            $table->boolean('hepatite_c')->default(false);
            $table->boolean('sifilis')->default(false);
            $table->boolean('malaria')->default(false);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sangues');
    }
};
