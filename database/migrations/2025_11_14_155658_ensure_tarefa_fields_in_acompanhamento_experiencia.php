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
        Schema::table('acompanhamento_experiencia', function (Blueprint $table) {
            if (!Schema::hasColumn('acompanhamento_experiencia', 'descricao')) {
                $table->text('descricao')->nullable()->after('data_termino_experiencia');
            }
            if (!Schema::hasColumn('acompanhamento_experiencia', 'prioridade')) {
                $table->enum('prioridade', ['baixa', 'media', 'alta', 'urgente'])->nullable()->after('descricao');
            }
            if (!Schema::hasColumn('acompanhamento_experiencia', 'data_vencimento')) {
                $table->date('data_vencimento')->nullable()->after('prioridade');
            }
            if (!Schema::hasColumn('acompanhamento_experiencia', 'designar_para_id')) {
                $table->foreignId('designar_para_id')->nullable()->after('data_vencimento')->constrained('users')->onDelete('set null');
            }
            if (!Schema::hasColumn('acompanhamento_experiencia', 'observacao')) {
                $table->text('observacao')->nullable()->after('designar_para_id');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('acompanhamento_experiencia', function (Blueprint $table) {
            if (Schema::hasColumn('acompanhamento_experiencia', 'designar_para_id')) {
                $table->dropForeign(['designar_para_id']);
            }
            $columns = ['descricao', 'prioridade', 'data_vencimento', 'designar_para_id', 'observacao'];
            foreach ($columns as $column) {
                if (Schema::hasColumn('acompanhamento_experiencia', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
