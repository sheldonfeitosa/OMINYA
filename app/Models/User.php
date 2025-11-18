<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'setor',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     * Verifica se o usuário é um Colaborador
     */
    public function isColaborador(): bool
    {
        return $this->role === 'colaborador';
    }

    /**
     * Verifica se o usuário é um Gestor
     */
    public function isGestor(): bool
    {
        return $this->role === 'gestor';
    }

    /**
     * Verifica se o usuário é RH
     */
    public function isRh(): bool
    {
        return $this->role === 'rh';
    }

    /**
     * Verifica se o usuário é Gestor ou RH
     */
    public function isGestorOrRh(): bool
    {
        return $this->isGestor() || $this->isRh();
    }

    /**
     * Tarefas criadas por este usuário (RH)
     */
    public function tarefasCriadas()
    {
        return $this->hasMany(Tarefa::class, 'criado_por');
    }

    /**
     * Tarefas designadas para este usuário
     */
    public function tarefasDesignadas()
    {
        return $this->hasMany(Tarefa::class, 'designado_para');
    }

    /**
     * Notificações do usuário
     */
    public function notificacoes()
    {
        return $this->hasMany(Notificacao::class);
    }

    /**
     * Notificações não lidas
     */
    public function notificacoesNaoLidas()
    {
        return $this->notificacoes()->where('lida', false);
    }
}

