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
        Schema::table('integracao_etapas', function (Blueprint $table) {
            $table->enum('status_workflow', ['pendente', 'enviado', 'recebido', 'em_andamento', 'assinado', 'concluido'])->default('pendente')->after('realizado');
            $table->foreignId('setor_anterior_id')->nullable()->after('setor_responsavel')->constrained('users')->onDelete('set null');
            $table->foreignId('setor_destino_id')->nullable()->after('setor_anterior_id')->constrained('users')->onDelete('set null');
            $table->timestamp('enviado_em')->nullable()->after('data_realizacao');
            $table->timestamp('recebido_em')->nullable()->after('enviado_em');
            $table->text('historico_workflow')->nullable()->after('observacoes'); // JSON para histórico de movimentações
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('integracao_etapas', function (Blueprint $table) {
            $table->dropForeign(['setor_anterior_id']);
            $table->dropForeign(['setor_destino_id']);
            $table->dropColumn([
                'status_workflow',
                'setor_anterior_id',
                'setor_destino_id',
                'enviado_em',
                'recebido_em',
                'historico_workflow'
            ]);
        });
    }
};
