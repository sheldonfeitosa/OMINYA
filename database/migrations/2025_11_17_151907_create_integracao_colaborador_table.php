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
        Schema::create('integracao_colaborador', function (Blueprint $table) {
            $table->id();
            $table->string('nome_colaborador');
            $table->string('cargo');
            $table->string('setor_lotacao');
            $table->date('data_integracao');
            $table->enum('turno', ['12/36h', 'horario_comercial_8h'])->nullable();
            $table->text('declaracao_colaborador')->nullable();
            $table->text('assinatura_colaborador')->nullable(); // Base64 da assinatura
            $table->date('data_assinatura_colaborador')->nullable();
            $table->foreignId('solicitante_id')->nullable()->constrained('users')->onDelete('set null');
            $table->foreignId('gestor_id')->nullable()->constrained('users')->onDelete('set null');
            $table->foreignId('colaborador_id')->nullable()->constrained('users')->onDelete('set null');
            $table->enum('status', ['pendente', 'em_andamento', 'concluida'])->default('pendente');
            $table->text('observacoes')->nullable();
            $table->timestamps();
        });

        Schema::create('integracao_etapas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('integracao_id')->constrained('integracao_colaborador')->onDelete('cascade');
            $table->string('etapa_nome');
            $table->string('setor_responsavel');
            $table->boolean('realizado')->default(false);
            $table->text('assinatura_responsavel')->nullable(); // Base64 da assinatura
            $table->foreignId('responsavel_id')->nullable()->constrained('users')->onDelete('set null');
            $table->date('data_realizacao')->nullable();
            $table->text('observacoes')->nullable();
            $table->integer('ordem')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('integracao_etapas');
        Schema::dropIfExists('integracao_colaborador');
    }
};
