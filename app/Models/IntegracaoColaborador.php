<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class IntegracaoColaborador extends Model
{
    use HasFactory;

    protected $table = 'integracao_colaborador';

    protected $fillable = [
        'nome_colaborador',
        'cargo',
        'setor_lotacao',
        'data_integracao',
        'turno',
        'declaracao_colaborador',
        'assinatura_colaborador',
        'data_assinatura_colaborador',
        'solicitante_id',
        'gestor_id',
        'colaborador_id',
        'status',
        'observacoes',
    ];

    protected $casts = [
        'data_integracao' => 'date',
        'data_assinatura_colaborador' => 'date',
    ];

    public function solicitante()
    {
        return $this->belongsTo(User::class, 'solicitante_id');
    }

    public function gestor()
    {
        return $this->belongsTo(User::class, 'gestor_id');
    }

    public function colaborador()
    {
        return $this->belongsTo(User::class, 'colaborador_id');
    }

    public function etapas()
    {
        return $this->hasMany(IntegracaoEtapa::class, 'integracao_id');
    }
}
