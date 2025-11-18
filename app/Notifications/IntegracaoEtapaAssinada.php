<?php

namespace App\Notifications;

use App\Models\IntegracaoColaborador;
use App\Models\IntegracaoEtapa;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class IntegracaoEtapaAssinada extends Notification implements ShouldQueue
{
    use Queueable;

    protected $integracao;
    protected $etapa;
    protected $usuarioAssinante;

    /**
     * Create a new notification instance.
     */
    public function __construct(IntegracaoColaborador $integracao, IntegracaoEtapa $etapa, $usuarioAssinante)
    {
        $this->integracao = $integracao;
        $this->etapa = $etapa;
        $this->usuarioAssinante = $usuarioAssinante;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['database', 'mail'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
                    ->subject('Etapa de Integração Assinada - ' . $this->integracao->nome_colaborador)
                    ->line("A etapa '{$this->etapa->etapa_nome}' foi assinada por {$this->usuarioAssinante->name}.")
                    ->line("Colaborador: {$this->integracao->nome_colaborador}")
                    ->line("Setor: {$this->etapa->setor_responsavel}")
                    ->action('Ver Checklist', route('integracao-colaborador.show', $this->integracao->id))
                    ->line('Obrigado por usar nosso sistema!');
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'tipo' => 'integracao_etapa_assinada',
            'titulo' => 'Etapa de Integração Assinada',
            'mensagem' => "A etapa '{$this->etapa->etapa_nome}' foi assinada por {$this->usuarioAssinante->name} para o colaborador {$this->integracao->nome_colaborador}.",
            'integracao_id' => $this->integracao->id,
            'etapa_id' => $this->etapa->id,
            'dados_extras' => [
                'colaborador' => $this->integracao->nome_colaborador,
                'etapa' => $this->etapa->etapa_nome,
                'setor' => $this->etapa->setor_responsavel,
                'assinante' => $this->usuarioAssinante->name,
            ],
        ];
    }
}
