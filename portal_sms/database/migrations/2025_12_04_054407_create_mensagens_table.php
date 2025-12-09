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
        Schema::create('mensagens', function (Blueprint $table) {
           // Chave estrangeira para destinatarios
            $table->id();
            $table->unsignedBigInteger('destinatario_id');
            $table->unsignedBigInteger('dados_s_m_s_id');
            $table->text('mensagem')->nullable();
            $table->text('api_response')->nullable();            
            $table->string('status')->default('pendente');
            $table->timestamps();

            $table->foreign('destinatario_id')->references('id')->on('destinatarios')->onDelete('cascade');
            $table->foreign('dados_s_m_s_id')->references('id')->on('dados_s_m_s')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('mensagens');
    }
};
