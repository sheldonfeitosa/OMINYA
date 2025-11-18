<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class IntegracaoEtapa extends Model
{
    use HasFactory;

    protected $table = 'integracao_etapas';

    protected $fillable = [
        'integracao_id',
        'etapa_nome',
        'setor_responsavel',
        'realizado',
        'assinatura_responsavel',
        'responsavel_id',
        'data_realizacao',
        'observacoes',
        'ordem',
        'status_workflow',
        'setor_anterior_id',
        'setor_destino_id',
        'enviado_em',
        'recebido_em',
        'historico_workflow',
    ];

    protected $casts = [
        'realizado' => 'boolean',
        'data_realizacao' => 'date',
        'enviado_em' => 'datetime',
        'recebido_em' => 'datetime',
        'historico_workflow' => 'array',
    ];

    public function integracao()
    {
        return $this->belongsTo(IntegracaoColaborador::class, 'integracao_id');
    }

    public function responsavel()
    {
        return $this->belongsTo(User::class, 'responsavel_id');
    }

    public function setorAnterior()
    {
        return $this->belongsTo(User::class, 'setor_anterior_id');
    }

    public function setorDestino()
    {
        return $this->belongsTo(User::class, 'setor_destino_id');
    }

    public function adicionarHistorico($acao, $usuario, $detalhes = [])
    {
        $historico = $this->historico_workflow ?? [];
        $historico[] = [
            'acao' => $acao,
            'usuario' => $usuario->name,
            'usuario_id' => $usuario->id,
            'data' => now()->toDateTimeString(),
            'detalhes' => $detalhes,
        ];
        $this->historico_workflow = $historico;
        $this->save();
    }
}
