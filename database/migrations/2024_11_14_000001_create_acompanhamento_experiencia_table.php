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
        Schema::create('acompanhamento_experiencia', function (Blueprint $table) {
            $table->id();
            $table->string('nome_colaborador');
            $table->string('setor');
            $table->string('cargo');
            $table->date('data_admissao');
            $table->string('horario_trabalho');
            $table->string('chefia_imediata')->nullable();
            $table->date('data_termino_experiencia');
            $table->date('data_devolucao_rh')->nullable();
            
            // Avaliações (O, B, R, I)
            $table->string('assiduidade')->nullable();
            $table->string('pontualidade')->nullable();
            $table->string('produtividade')->nullable();
            $table->string('conhecimento_trabalho')->nullable();
            $table->string('adaptacao_trabalho')->nullable();
            $table->string('adaptacao_normas')->nullable();
            $table->string('interesse')->nullable();
            $table->string('iniciativa')->nullable();
            $table->string('relacionamento_gestor')->nullable();
            $table->string('organizacao')->nullable();
            $table->string('senso_responsabilidade')->nullable();
            $table->string('planejamento_trabalho')->nullable();
            $table->string('lideranca')->nullable();
            
            // Parecer do supervisor
            $table->boolean('prorrogacao_experiencia')->default(false);
            $table->boolean('prorrogacao_sim')->nullable();
            $table->boolean('admissao_definitiva')->default(false);
            $table->boolean('desligamento')->default(false);
            $table->text('justificativa')->nullable();
            
            // Relacionamentos
            $table->foreignId('gestor_id')->nullable()->constrained('users')->onDelete('cascade');
            $table->foreignId('solicitante_id')->nullable()->constrained('users')->onDelete('set null');
            $table->foreignId('colaborador_id')->nullable()->constrained('users')->onDelete('set null');
            
            // Status
            $table->enum('status', ['pendente', 'preenchido', 'enviado', 'finalizado'])->default('pendente');
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('acompanhamento_experiencia');
    }
};

