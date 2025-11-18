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
        Schema::create('avaliacao_treinamento', function (Blueprint $table) {
            $table->id();
            
            // Dados do treinamento
            $table->string('atividade_curso');
            $table->string('periodo')->nullable();
            $table->string('carga_horaria')->nullable();
            
            // Seção 1: Conteúdo/Programa (4 critérios)
            $table->integer('adequacao_conteudo')->nullable(); // 1-5
            $table->integer('aplicabilidade_conteudo')->nullable(); // 1-5
            $table->integer('equilibrio_teoria_pratica')->nullable(); // 1-5
            $table->integer('nivel_conhecimentos')->nullable(); // 1-5
            
            // Seção 2: Atuação do Instrutor (5 critérios)
            $table->integer('conhecimento_assunto')->nullable(); // 1-5
            $table->integer('didatica_utilizada')->nullable(); // 1-5
            $table->integer('comunicacao')->nullable(); // 1-5
            $table->integer('capacidade_esclarecer_duvidas')->nullable(); // 1-5
            $table->integer('apresentacao_aplicacoes_praticas')->nullable(); // 1-5
            
            // Relacionamentos
            $table->foreignId('integracao_id')->constrained('integracao_colaborador')->onDelete('cascade');
            $table->foreignId('colaborador_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('gestor_avaliado_id')->constrained('users')->onDelete('cascade'); // Gestor que ministrou o treinamento
            $table->foreignId('etapa_id')->nullable()->constrained('integracao_etapas')->onDelete('set null'); // Etapa relacionada
            
            // Status
            $table->enum('status', ['pendente', 'preenchida', 'finalizada'])->default('pendente');
            
            // Observações adicionais
            $table->text('observacoes')->nullable();
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('avaliacao_treinamento');
    }
};
