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
        Schema::create('dados_s_m_s', function (Blueprint $table) {
            $table->id();
            // Chave estrangeira para destinatarios
            $table->unsignedBigInteger('destinatario_id');
            $table->text('campo_mensagem_1')->nullable();
            $table->text('campo_mensagem_2')->nullable();
            $table->string('status')->default('pendente');
            $table->timestamps();

            $table->foreign('destinatario_id')->references('id')->on('destinatarios')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('dados_s_m_s');
    }
};
