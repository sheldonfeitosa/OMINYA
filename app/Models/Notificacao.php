<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Notificacao extends Model
{
    use HasFactory;

    protected $table = 'notificacoes';

    protected $fillable = [
        'user_id',
        'tipo',
        'titulo',
        'mensagem',
        'integracao_id',
        'etapa_id',
        'lida',
        'lida_em',
        'dados_extras',
    ];

    protected $casts = [
        'lida' => 'boolean',
        'lida_em' => 'datetime',
        'dados_extras' => 'array',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function integracao()
    {
        return $this->belongsTo(IntegracaoColaborador::class, 'integracao_id');
    }

    public function etapa()
    {
        return $this->belongsTo(IntegracaoEtapa::class, 'etapa_id');
    }

    public function marcarComoLida()
    {
        $this->update([
            'lida' => true,
            'lida_em' => now(),
        ]);
    }
}
