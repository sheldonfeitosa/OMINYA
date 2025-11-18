<?php

namespace App\Services;

use App\Models\IntegracaoColaborador;
use App\Models\IntegracaoEtapa;
use App\Models\Notificacao;
use App\Models\User;
use App\Notifications\IntegracaoEtapaAssinada;
use Illuminate\Support\Facades\Notification;

class NotificacaoService
{
    /**
     * Notifica RH sobre movimentações no checklist
     */
    public function notificarRHMovimentacao(
        IntegracaoColaborador $integracao,
        ?IntegracaoEtapa $etapa,
        User $usuario,
        string $mensagem
    ) {
        $usuariosRH = User::where('role', 'rh')->get();

        foreach ($usuariosRH as $rh) {
            Notificacao::create([
                'user_id' => $rh->id,
                'tipo' => 'integracao_movimentacao',
                'titulo' => 'Movimentação no Checklist de Integração',
                'mensagem' => "{$mensagem}. Colaborador: {$integracao->nome_colaborador}" . 
                             ($etapa ? ". Etapa: {$etapa->etapa_nome}" : ''),
                'integracao_id' => $integracao->id,
                'etapa_id' => $etapa?->id,
                'dados_extras' => [
                    'colaborador' => $integracao->nome_colaborador,
                    'usuario' => $usuario->name,
                    'etapa' => $etapa?->etapa_nome,
                    'setor' => $etapa?->setor_responsavel,
                ],
            ]);

            // Enviar notificação por email também
            try {
                $rh->notify(new IntegracaoEtapaAssinada($integracao, $etapa ?? new IntegracaoEtapa(), $usuario));
            } catch (\Exception $e) {
                \Log::error('Erro ao enviar notificação por email: ' . $e->getMessage());
            }
        }
    }

    /**
     * Notifica quando etapa é assinada
     */
    public function notificarEtapaAssinada(IntegracaoEtapa $etapa, User $usuarioAssinante)
    {
        $integracao = $etapa->integracao;
        $usuariosRH = User::where('role', 'rh')->get();

        foreach ($usuariosRH as $rh) {
            Notificacao::create([
                'user_id' => $rh->id,
                'tipo' => 'integracao_etapa_assinada',
                'titulo' => 'Etapa de Integração Assinada',
                'mensagem' => "A etapa '{$etapa->etapa_nome}' foi assinada por {$usuarioAssinante->name} para o colaborador {$integracao->nome_colaborador}.",
                'integracao_id' => $integracao->id,
                'etapa_id' => $etapa->id,
                'dados_extras' => [
                    'colaborador' => $integracao->nome_colaborador,
                    'etapa' => $etapa->etapa_nome,
                    'setor' => $etapa->setor_responsavel,
                    'assinante' => $usuarioAssinante->name,
                ],
            ]);

            // Enviar email
            try {
                $rh->notify(new IntegracaoEtapaAssinada($integracao, $etapa, $usuarioAssinante));
            } catch (\Exception $e) {
                \Log::error('Erro ao enviar notificação por email: ' . $e->getMessage());
            }
        }
    }

    /**
     * Notifica gestor quando etapa é enviada para ele
     */
    public function notificarEtapaEnviada(IntegracaoEtapa $etapa, User $gestorDestino, User $usuarioEnviante)
    {
        $integracao = $etapa->integracao;

        Notificacao::create([
            'user_id' => $gestorDestino->id,
            'tipo' => 'integracao_etapa_enviada',
            'titulo' => 'Nova Etapa de Integração para Assinar',
            'mensagem' => "Uma nova etapa do checklist de integração foi enviada para você. Colaborador: {$integracao->nome_colaborador}. Etapa: {$etapa->etapa_nome}",
            'integracao_id' => $integracao->id,
            'etapa_id' => $etapa->id,
            'dados_extras' => [
                'colaborador' => $integracao->nome_colaborador,
                'etapa' => $etapa->etapa_nome,
                'setor' => $etapa->setor_responsavel,
                'enviado_por' => $usuarioEnviante->name,
            ],
        ]);
    }

    /**
     * Marca notificação como lida
     */
    public function marcarComoLida($notificacaoId, User $usuario)
    {
        $notificacao = Notificacao::where('id', $notificacaoId)
            ->where('user_id', $usuario->id)
            ->first();

        if ($notificacao) {
            $notificacao->marcarComoLida();
            return true;
        }

        return false;
    }
}

