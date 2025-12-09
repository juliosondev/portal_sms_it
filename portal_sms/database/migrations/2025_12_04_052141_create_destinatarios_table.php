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
        Schema::create('destinatarios', function (Blueprint $table) {
            $table->id();
            $table->string('nome')->nullable();
            $table->string('cod_estudante')->unique()->nullable(false);
            // $table->string('cod_estudante')->nullable(false);
            $table->string('email')->nullable();
            $table->string('curso')->nullable();
            $table->string('telefone')->nullable();
            $table->string('telefone_alternativo')->nullable();
            $table->string('status')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('dados_s_m_s'); 
        Schema::dropIfExists('destinatarios');
    }
};
