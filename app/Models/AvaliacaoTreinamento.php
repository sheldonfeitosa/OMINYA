<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AvaliacaoTreinamento extends Model
{
    use HasFactory;

    protected $table = 'avaliacao_treinamento';

    protected $fillable = [
        'atividade_curso',
        'periodo',
        'carga_horaria',
        'adequacao_conteudo',
        'aplicabilidade_conteudo',
        'equilibrio_teoria_pratica',
        'nivel_conhecimentos',
        'conhecimento_assunto',
        'didatica_utilizada',
        'comunicacao',
        'capacidade_esclarecer_duvidas',
        'apresentacao_aplicacoes_praticas',
        'integracao_id',
        'colaborador_id',
        'gestor_avaliado_id',
        'etapa_id',
        'status',
        'observacoes',
    ];

    protected $casts = [
        'adequacao_conteudo' => 'integer',
        'aplicabilidade_conteudo' => 'integer',
        'equilibrio_teoria_pratica' => 'integer',
        'nivel_conhecimentos' => 'integer',
        'conhecimento_assunto' => 'integer',
        'didatica_utilizada' => 'integer',
        'comunicacao' => 'integer',
        'capacidade_esclarecer_duvidas' => 'integer',
        'apresentacao_aplicacoes_praticas' => 'integer',
    ];

    /**
     * Relacionamento com IntegracaoColaborador
     */
    public function integracao()
    {
        return $this->belongsTo(IntegracaoColaborador::class, 'integracao_id');
    }

    /**
     * Relacionamento com Colaborador (User)
     */
    public function colaborador()
    {
        return $this->belongsTo(User::class, 'colaborador_id');
    }

    /**
     * Relacionamento com Gestor Avaliado (User)
     */
    public function gestorAvaliado()
    {
        return $this->belongsTo(User::class, 'gestor_avaliado_id');
    }

    /**
     * Relacionamento com Etapa
     */
    public function etapa()
    {
        return $this->belongsTo(IntegracaoEtapa::class, 'etapa_id');
    }

    /**
     * Retorna a média geral da avaliação
     */
    public function getMediaGeralAttribute()
    {
        $notas = [
            $this->adequacao_conteudo,
            $this->aplicabilidade_conteudo,
            $this->equilibrio_teoria_pratica,
            $this->nivel_conhecimentos,
            $this->conhecimento_assunto,
            $this->didatica_utilizada,
            $this->comunicacao,
            $this->capacidade_esclarecer_duvidas,
            $this->apresentacao_aplicacoes_praticas,
        ];

        $notasValidas = array_filter($notas, fn($nota) => $nota !== null);
        
        if (empty($notasValidas)) {
            return null;
        }

        return round(array_sum($notasValidas) / count($notasValidas), 2);
    }

    /**
     * Retorna a descrição da nota
     */
    public static function getDescricaoNota($nota)
    {
        return match($nota) {
            1 => 'Excelente',
            2 => 'Bom',
            3 => 'Regular',
            4 => 'Ruim',
            5 => 'Péssimo',
            default => '-',
        };
    }
}
