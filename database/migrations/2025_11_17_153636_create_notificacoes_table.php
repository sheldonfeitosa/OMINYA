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
        Schema::create('notificacoes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->string('tipo'); // 'integracao_etapa_assinada', 'integracao_status_alterado', etc.
            $table->string('titulo');
            $table->text('mensagem');
            $table->foreignId('integracao_id')->nullable()->constrained('integracao_colaborador')->onDelete('cascade');
            $table->foreignId('etapa_id')->nullable()->constrained('integracao_etapas')->onDelete('cascade');
            $table->boolean('lida')->default(false);
            $table->timestamp('lida_em')->nullable();
            $table->json('dados_extras')->nullable(); // Para armazenar informações adicionais
            $table->timestamps();
            
            $table->index(['user_id', 'lida']);
            $table->index('tipo');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('notificacoes');
    }
};
