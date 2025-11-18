<?php

namespace App\Services;

use App\Models\IntegracaoColaborador;
use App\Models\IntegracaoEtapa;
use App\Models\User;
use App\Services\NotificacaoService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class WorkflowIntegracaoService
{
    protected $notificacaoService;

    public function __construct(NotificacaoService $notificacaoService)
    {
        $this->notificacaoService = $notificacaoService;
    }

    /**
     * Mapeia setores para usuários gestores
     */
    private function getUsuariosPorSetor($setor)
    {
        // Mapear setores para roles ou buscar por setor específico
        // Por enquanto, retorna gestores e RH
        return User::whereIn('role', ['gestor', 'rh'])->get();
    }

    /**
     * Envia etapa para o próximo setor responsável
     */
    public function enviarParaProximoSetor(IntegracaoEtapa $etapa, User $usuarioAssinante)
    {
        $integracao = $etapa->integracao;
        $setorAtual = $etapa->setor_responsavel;

        // Buscar próxima etapa do mesmo setor ou próximo setor
        $proximaEtapa = $this->buscarProximaEtapa($integracao, $etapa);

        if ($proximaEtapa) {
            // Atualizar etapa atual
            $etapa->status_workflow = 'assinado';
            $etapa->setor_anterior_id = $usuarioAssinante->id;
            $etapa->adicionarHistorico('assinado', $usuarioAssinante, [
                'setor' => $setorAtual,
                'assinatura' => 'confirmada',
            ]);
            $etapa->save();

            // Enviar para próxima etapa
            $proximaEtapa->status_workflow = 'enviado';
            $proximaEtapa->setor_anterior_id = $usuarioAssinante->id;
            $proximaEtapa->enviado_em = now();
            
            // Buscar gestor responsável pelo próximo setor
            $gestorDestino = $this->buscarGestorPorSetor($proximaEtapa->setor_responsavel, $integracao);
            if ($gestorDestino) {
                $proximaEtapa->setor_destino_id = $gestorDestino->id;
            }

            $proximaEtapa->adicionarHistorico('enviado', $usuarioAssinante, [
                'de' => $setorAtual,
                'para' => $proximaEtapa->setor_responsavel,
            ]);
            $proximaEtapa->save();

            // Notificar gestor destino
            if ($gestorDestino) {
                $this->notificacaoService->notificarEtapaEnviada($proximaEtapa, $gestorDestino, $usuarioAssinante);
            }

            // Notificar RH sobre a movimentação
            $this->notificacaoService->notificarRHMovimentacao($integracao, $etapa, $usuarioAssinante, 'Etapa assinada e enviada para próximo setor');

            return $proximaEtapa;
        } else {
            // Última etapa, marcar como concluída
            $etapa->status_workflow = 'concluido';
            $etapa->adicionarHistorico('concluido', $usuarioAssinante);
            $etapa->save();

            // Verificar se todas as etapas foram concluídas
            $this->verificarConclusaoIntegracao($integracao);

            return null;
        }
    }

    /**
     * Busca próxima etapa na sequência
     */
    private function buscarProximaEtapa(IntegracaoColaborador $integracao, IntegracaoEtapa $etapaAtual)
    {
        return $integracao->etapas()
            ->where('ordem', '>', $etapaAtual->ordem)
            ->where('status_workflow', '!=', 'concluido')
            ->orderBy('ordem')
            ->first();
    }

    /**
     * Busca gestor responsável por um setor
     */
    private function buscarGestorPorSetor($setor, IntegracaoColaborador $integracao)
    {
        // Se a integração tem gestor designado, usar ele para etapas do GESTOR IMEDIATO
        if ($setor === 'GESTOR IMEDIATO' && $integracao->gestor_id) {
            return User::find($integracao->gestor_id);
        }

        // Buscar primeiro gestor disponível (pode ser melhorado com mapeamento específico)
        return User::whereIn('role', ['gestor', 'rh'])->first();
    }

    /**
     * Verifica se todas as etapas foram concluídas
     */
    private function verificarConclusaoIntegracao(IntegracaoColaborador $integracao)
    {
        $totalEtapas = $integracao->etapas()->count();
        $etapasConcluidas = $integracao->etapas()
            ->where('status_workflow', 'concluido')
            ->orWhere('realizado', true)
            ->count();

        if ($totalEtapas > 0 && $etapasConcluidas == $totalEtapas) {
            $integracao->status = 'em_andamento';
            $integracao->save();

            // Notificar RH que todas as etapas foram concluídas
            $usuarioAtual = Auth::user() ?? User::where('role', 'rh')->first();
            $this->notificacaoService->notificarRHMovimentacao(
                $integracao,
                null,
                $usuarioAtual,
                'Todas as etapas do checklist foram concluídas'
            );
        }
    }

    /**
     * Recebe etapa no setor destino
     */
    public function receberEtapa(IntegracaoEtapa $etapa, User $usuario)
    {
        if ($etapa->setor_destino_id === $usuario->id) {
            $etapa->status_workflow = 'recebido';
            $etapa->recebido_em = now();
            $etapa->adicionarHistorico('recebido', $usuario);
            $etapa->save();

            // Notificar RH
            $this->notificacaoService->notificarRHMovimentacao(
                $etapa->integracao,
                $etapa,
                $usuario,
                'Etapa recebida pelo setor destino'
            );

            return true;
        }

        return false;
    }
}

