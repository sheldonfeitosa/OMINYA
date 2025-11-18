<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AcompanhamentoExperiencia extends Model
{
    use HasFactory;

    protected $table = 'acompanhamento_experiencia';

    protected $fillable = [
        'nome_colaborador',
        'setor',
        'cargo',
        'data_admissao',
        'horario_trabalho',
        'chefia_imediata',
        'data_termino_experiencia',
        'descricao',
        'prioridade',
        'data_vencimento',
        'designar_para_id',
        'observacao',
        'data_devolucao_rh',
        'assiduidade',
        'pontualidade',
        'produtividade',
        'conhecimento_trabalho',
        'adaptacao_trabalho',
        'adaptacao_normas',
        'interesse',
        'iniciativa',
        'relacionamento_gestor',
        'organizacao',
        'senso_responsabilidade',
        'planejamento_trabalho',
        'lideranca',
        'prorrogacao_experiencia',
        'prorrogacao_sim',
        'admissao_definitiva',
        'desligamento',
        'justificativa',
        'gestor_id',
        'solicitante_id',
        'colaborador_id',
        'status',
    ];

    protected $casts = [
        'data_admissao' => 'date',
        'data_termino_experiencia' => 'date',
        'data_vencimento' => 'date',
        'data_devolucao_rh' => 'date',
        'prorrogacao_experiencia' => 'boolean',
        'prorrogacao_sim' => 'boolean',
        'admissao_definitiva' => 'boolean',
        'desligamento' => 'boolean',
    ];

    public function gestor()
    {
        return $this->belongsTo(User::class, 'gestor_id');
    }

    public function solicitante()
    {
        return $this->belongsTo(User::class, 'solicitante_id');
    }

    public function colaborador()
    {
        return $this->belongsTo(User::class, 'colaborador_id');
    }

    public function designarPara()
    {
        return $this->belongsTo(User::class, 'designar_para_id');
    }

    /**
     * Relacionamento com Tarefas
     */
    public function tarefas()
    {
        return $this->hasMany(Tarefa::class, 'acompanhamento_experiencia_id');
    }
}

