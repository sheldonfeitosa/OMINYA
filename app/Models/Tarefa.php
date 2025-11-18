<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Tarefa extends Model
{
    use HasFactory;

    protected $fillable = [
        'titulo',
        'descricao',
        'status',
        'prioridade',
        'data_vencimento',
        'criado_por',
        'designado_para',
        'observacoes',
        'integracao_id',
        'acompanhamento_experiencia_id',
    ];

    protected $casts = [
        'data_vencimento' => 'date',
    ];

    /**
     * Usuário que criou a tarefa (RH)
     */
    public function criador(): BelongsTo
    {
        return $this->belongsTo(User::class, 'criado_por');
    }

    /**
     * Usuário designado para a tarefa
     */
    public function designado(): BelongsTo
    {
        return $this->belongsTo(User::class, 'designado_para');
    }

    /**
     * Relacionamento com Checklist de Integração
     */
    public function integracao(): BelongsTo
    {
        return $this->belongsTo(IntegracaoColaborador::class, 'integracao_id');
    }

    /**
     * Relacionamento com Acompanhamento de Experiência
     */
    public function acompanhamentoExperiencia(): BelongsTo
    {
        return $this->belongsTo(AcompanhamentoExperiencia::class, 'acompanhamento_experiencia_id');
    }

    /**
     * Verifica se a tarefa está vencida
     */
    public function isVencida(): bool
    {
        if (!$this->data_vencimento) {
            return false;
        }

        return $this->data_vencimento->isPast() && $this->status !== 'concluida';
    }

    /**
     * Retorna a cor da prioridade
     */
    public function getCorPrioridade(): string
    {
        return match($this->prioridade) {
            'baixa' => 'bg-green-100 text-green-800',
            'media' => 'bg-yellow-100 text-yellow-800',
            'alta' => 'bg-orange-100 text-orange-800',
            'urgente' => 'bg-red-100 text-red-800',
            default => 'bg-gray-100 text-gray-800',
        };
    }

    /**
     * Retorna a cor do status
     */
    public function getCorStatus(): string
    {
        return match($this->status) {
            'pendente' => 'bg-gray-100 text-gray-800',
            'em_andamento' => 'bg-blue-100 text-blue-800',
            'concluida' => 'bg-green-100 text-green-800',
            'cancelada' => 'bg-red-100 text-red-800',
            default => 'bg-gray-100 text-gray-800',
        };
    }
}

