<?php

namespace App\Http\Controllers;

use App\Models\IntegracaoColaborador;
use App\Models\IntegracaoEtapa;
use App\Models\User;
use App\Models\Tarefa;
use App\Models\AvaliacaoTreinamento;
use App\Services\WorkflowIntegracaoService;
use App\Services\NotificacaoService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class IntegracaoColaboradorController extends Controller
{
    protected $workflowService;
    protected $notificacaoService;

    public function __construct(WorkflowIntegracaoService $workflowService, NotificacaoService $notificacaoService)
    {
        $this->workflowService = $workflowService;
        $this->notificacaoService = $notificacaoService;
    }

    // Etapas padrão do checklist
    private function getEtapasPadrao()
    {
        return [
            ['nome' => 'Boas-vindas, história e valores do INMCEB', 'setor' => 'RH', 'ordem' => 1],
            ['nome' => 'Apresentar organograma e cultura institucional', 'setor' => 'RH', 'ordem' => 2],
            ['nome' => 'Apresentar função e atribuições do cargo', 'setor' => 'RH', 'ordem' => 3],
            ['nome' => 'Entregar Manual do Colaborador', 'setor' => 'RH', 'ordem' => 4],
            ['nome' => 'Assinar termos (Normas, LGPD, Uso de Celular)', 'setor' => 'RH', 'ordem' => 5],
            ['nome' => 'Informação sobre data de pagamento e banco conveniado', 'setor' => 'DP', 'ordem' => 6],
            ['nome' => 'Abertura ou apresentação da conta salário', 'setor' => 'DP', 'ordem' => 7],
            ['nome' => 'Orientações sobre faltas, atrasos e pontualidade', 'setor' => 'DP', 'ordem' => 8],
            ['nome' => 'Entrega de informações sobre benefícios e convênios (saúde, farmácia etc.)', 'setor' => 'DP', 'ordem' => 9],
            ['nome' => 'Procedimento para entrega de atestados médicos', 'setor' => 'DP', 'ordem' => 10],
            ['nome' => 'Entrega e orientação sobre contrato de trabalho', 'setor' => 'DP', 'ordem' => 11],
            ['nome' => 'Apresentação Projeto institucional', 'setor' => 'DIREÇÃO EQUIPE MULTI', 'ordem' => 12],
            ['nome' => 'Introdução à Segurança do Trabalho e Saúde Ocupacional', 'setor' => 'SESMT', 'ordem' => 13],
            ['nome' => 'Orientar sobre acidentes, doenças ocupacionais e exames médicos', 'setor' => 'SESMT', 'ordem' => 14],
            ['nome' => 'Apresentar riscos ambientais, uso e conservação de EPI', 'setor' => 'SESMT', 'ordem' => 15],
            ['nome' => 'Entregar EPI e Ordem de Serviço (com assinatura)', 'setor' => 'SESMT', 'ordem' => 16],
            ['nome' => 'Visita guiada ao setor de trabalho', 'setor' => 'SESMT', 'ordem' => 17],
            ['nome' => 'Validar token e criação de login institucional', 'setor' => 'TI', 'ordem' => 18],
            ['nome' => 'Explicar sobre os sistemas utilizados e boas práticas digitais', 'setor' => 'TI', 'ordem' => 19],
            ['nome' => 'Apresentar setores institucionais', 'setor' => 'GESTORES SETORIAIS', 'ordem' => 20],
            ['nome' => 'Acolhimento final pelo gestor imediato', 'setor' => 'GESTOR IMEDIATO', 'ordem' => 21],
            ['nome' => 'Apresentar rotinas, protocolos e POP\'s da área', 'setor' => 'GESTOR IMEDIATO', 'ordem' => 22],
            ['nome' => 'Definição de tarefas iniciais e indicação de colaborador referência', 'setor' => 'GESTOR IMEDIATO', 'ordem' => 23],
        ];
    }

    /**
     * Lista todas as integrações
     */
    public function index()
    {
        $integracoes = IntegracaoColaborador::with(['solicitante', 'gestor', 'colaborador'])
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('integracao-colaborador.index', compact('integracoes'));
    }

    /**
     * Mostra o formulário de criação
     */
    public function create()
    {
        $gestores = User::whereIn('role', ['gestor', 'rh'])->get();
        return view('integracao-colaborador.create', compact('gestores'));
    }

    /**
     * Salva nova integração
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nome_colaborador' => 'required|string|max:255',
            'cargo' => 'required|string|max:255',
            'setor_lotacao' => 'required|string|max:255',
            'data_integracao' => 'required|date',
            'turno' => 'nullable|in:12/36h,horario_comercial_8h',
            'gestor_id' => 'required|exists:users,id',
            'observacoes' => 'nullable|string',
        ]);

        $validated['solicitante_id'] = Auth::id();
        $validated['status'] = 'pendente';

        // Log para debug
        \Log::info('IntegracaoColaboradorController - Criando checklist', [
            'gestor_id' => $validated['gestor_id'],
            'solicitante_id' => $validated['solicitante_id'],
            'nome_colaborador' => $validated['nome_colaborador'],
        ]);

        $integracao = IntegracaoColaborador::create($validated);
        
        // Log após criação
        \Log::info('IntegracaoColaboradorController - Checklist criado', [
            'integracao_id' => $integracao->id,
            'gestor_id_salvo' => $integracao->gestor_id,
        ]);

        // Criar etapas padrão
        foreach ($this->getEtapasPadrao() as $etapa) {
            IntegracaoEtapa::create([
                'integracao_id' => $integracao->id,
                'etapa_nome' => $etapa['nome'],
                'setor_responsavel' => $etapa['setor'],
                'ordem' => $etapa['ordem'],
                'realizado' => false,
            ]);
        }

        // Criar tarefas automaticamente para gestores do setor correspondente
        $this->criarTarefasParaGestores($integracao);

        return redirect()->route('integracao-colaborador.show', $integracao->id)
            ->with('success', 'Checklist de integração criado com sucesso!');
    }

    /**
     * Mostra o checklist de integração
     */
    public function show($id)
    {
        $integracao = IntegracaoColaborador::with(['etapas.responsavel', 'solicitante', 'gestor', 'colaborador'])
            ->findOrFail($id);

        return view('integracao-colaborador.show', compact('integracao'));
    }

    /**
     * Atualiza uma etapa do checklist com workflow automático
     */
    public function updateEtapa(Request $request, $integracaoId, $etapaId)
    {
        $request->validate([
            'realizado' => 'required|boolean',
            'pin_token' => 'required|string|min:4|max:16|regex:/^[a-zA-Z0-9]+$/', // PIN alfanumérico de 4 a 16 caracteres
        ]);

        $etapa = IntegracaoEtapa::where('integracao_id', $integracaoId)
            ->findOrFail($etapaId);

        $usuario = Auth::user();

        // VALIDAÇÃO DE SEGURANÇA: Verificar se o gestor tem permissão para assinar esta etapa
        if (!$this->verificarPermissaoAssinatura($etapa, $usuario)) {
            return back()->withErrors(['error' => 'Você não tem permissão para assinar esta etapa. Apenas gestores do setor responsável podem assinar.']);
        }

        // Validar PIN do token
        if (!$this->validarPinToken($request->pin_token, $usuario)) {
            return back()->withErrors(['pin_token' => 'PIN do token inválido ou incorreto.']);
        }

        // Assinar etapa (armazenar informação de que foi assinado com PIN)
        $etapa->realizado = $request->realizado;
        $etapa->assinatura_responsavel = 'assinado_com_pin_' . now()->format('Y-m-d_H-i-s') . '_' . $usuario->id;
        $etapa->responsavel_id = $usuario->id;
        $etapa->data_realizacao = now();
        $etapa->status_workflow = 'assinado';
        $etapa->save();

        // Adicionar ao histórico
        $etapa->adicionarHistorico('assinado', $usuario, [
            'setor' => $etapa->setor_responsavel,
            'token_validado' => true,
        ]);

        // Notificar RH sobre a assinatura
        $this->notificacaoService->notificarEtapaAssinada($etapa, $usuario);

        // Criar avaliação de treinamento para o colaborador avaliar este gestor
        $this->criarAvaliacaoTreinamento($etapa, $usuario);

        // Enviar automaticamente para próximo setor
        $proximaEtapa = $this->workflowService->enviarParaProximoSetor($etapa, $usuario);

        if ($proximaEtapa) {
            return back()->with('success', 'Etapa assinada e enviada automaticamente para o próximo setor!');
        } else {
            return back()->with('success', 'Etapa assinada! Todas as etapas foram concluídas.');
        }
    }

    /**
     * Assina o checklist pelo colaborador
     */
    public function assinarColaborador(Request $request, $id)
    {
        $request->validate([
            'declaracao' => 'required|string',
            'pin_token' => 'required|string|min:4|max:16|regex:/^[a-zA-Z0-9]+$/', // PIN alfanumérico de 4 a 16 caracteres
        ]);

        $integracao = IntegracaoColaborador::findOrFail($id);
        $usuario = Auth::user();

        // VALIDAÇÃO DE SEGURANÇA: Verificar se o usuário tem permissão para assinar como colaborador
        // Apenas o próprio colaborador ou RH pode assinar
        if (!$usuario->isRh() && $integracao->colaborador_id && $integracao->colaborador_id !== $usuario->id) {
            return back()->withErrors(['error' => 'Você não tem permissão para assinar este checklist. Apenas o colaborador designado pode assinar.']);
        }

        // Validar PIN do token
        if (!$this->validarPinToken($request->pin_token, $usuario)) {
            return back()->withErrors(['pin_token' => 'PIN do token inválido ou incorreto.']);
        }

        $integracao->declaracao_colaborador = $request->declaracao;
        $integracao->assinatura_colaborador = 'assinado_com_pin_' . now()->format('Y-m-d_H-i-s') . '_' . $usuario->id;
        $integracao->data_assinatura_colaborador = now();
        $integracao->colaborador_id = $usuario->id; // Associar colaborador à integração
        $integracao->status = 'concluida';
        $integracao->save();

        // Atualizar avaliações pendentes que não tinham colaborador_id (criadas quando gestor assinou antes)
        $this->atualizarAvaliacoesSemColaborador($integracao, $usuario);

        // Criar avaliações para todos os gestores que assinaram etapas
        $this->criarAvaliacoesParaTodosGestores($integracao, $usuario);

        return back()->with('success', 'Checklist assinado com sucesso!');
    }

    /**
     * Valida PIN do token A3
     * 
     * @param string $pin PIN digitado pelo usuário
     * @param User $usuario Usuário que está assinando
     * @return bool
     */
    private function validarPinToken($pin, $usuario)
    {
        // Validar formato: letras e números, 4 a 16 caracteres
        if (!preg_match('/^[a-zA-Z0-9]{4,16}$/', $pin)) {
            return false;
        }

        // TODO: Implementar validação real do PIN com o token A3 físico
        // Em produção, integrar com:
        // - API do token A3 (ex: SafeNet, eToken, etc.)
        // - Verificar se o PIN está correto para o token conectado
        // - Verificar se o token pertence ao usuário
        
        // Por enquanto, validação básica:
        // - PIN deve ter entre 4 e 16 caracteres alfanuméricos (letras e números)
        // - Em produção, adicionar verificação com hardware do token
        
        // Exemplo de validação futura:
        // return $this->tokenService->validarPin($pin, $usuario->token_serial);
        
        return true; // Aceita qualquer PIN válido (formato correto) por enquanto
    }

    /**
     * Verifica se o usuário tem permissão para assinar a etapa
     * 
     * @param IntegracaoEtapa $etapa Etapa a ser assinada
     * @param User $usuario Usuário que está tentando assinar
     * @return bool
     */
    private function verificarPermissaoAssinatura(IntegracaoEtapa $etapa, $usuario)
    {
        // RH pode assinar qualquer etapa
        if ($usuario->isRh()) {
            return true;
        }

        // Verificar se o usuário é gestor
        if (!$usuario->isGestor()) {
            return false;
        }

        // Verificar se o gestor pertence ao setor responsável pela etapa
        if ($usuario->setor === $etapa->setor_responsavel) {
            return true;
        }

        // Verificar se a etapa foi enviada especificamente para este gestor
        if ($etapa->setor_destino_id === $usuario->id) {
            return true;
        }

        // Verificar se o gestor é o gestor imediato designado da integração
        $integracao = $etapa->integracao;
        if ($integracao->gestor_id === $usuario->id && $etapa->setor_responsavel === 'GESTOR IMEDIATO') {
            return true;
        }

        // Caso contrário, não tem permissão
        return false;
    }

    /**
     * Recebe etapa no setor destino
     */
    public function receberEtapa(Request $request, $integracaoId, $etapaId)
    {
        $etapa = IntegracaoEtapa::where('integracao_id', $integracaoId)
            ->findOrFail($etapaId);

        if ($this->workflowService->receberEtapa($etapa, Auth::user())) {
            return back()->with('success', 'Etapa recebida com sucesso!');
        }

        return back()->withErrors(['error' => 'Você não tem permissão para receber esta etapa.']);
    }

    /**
     * Marca notificação como lida
     */
    public function marcarNotificacaoLida(Request $request, $id)
    {
        if ($this->notificacaoService->marcarComoLida($id, Auth::user())) {
            return back()->with('success', 'Notificação marcada como lida!');
        }

        return back()->withErrors(['error' => 'Notificação não encontrada.']);
    }

    /**
     * Cria tarefas automaticamente para gestores do setor correspondente
     */
    private function criarTarefasParaGestores(IntegracaoColaborador $integracao)
    {
        // Buscar todos os setores únicos das etapas
        $setores = $integracao->etapas()->distinct()->pluck('setor_responsavel');
        
        // Para cada setor, buscar gestores desse setor
        foreach ($setores as $setor) {
            $gestores = User::where('role', 'gestor')
                ->where('setor', $setor)
                ->get();
            
            foreach ($gestores as $gestor) {
                // Verificar se já existe uma tarefa para este gestor e integração
                $tarefaExistente = Tarefa::where('integracao_id', $integracao->id)
                    ->where('designado_para', $gestor->id)
                    ->first();
                
                if (!$tarefaExistente) {
                    Tarefa::create([
                        'titulo' => "Checklist de Integração - {$integracao->nome_colaborador}",
                        'descricao' => "Novo checklist de integração criado para o colaborador {$integracao->nome_colaborador} ({$integracao->cargo}). Setor responsável: {$setor}.",
                        'status' => 'pendente',
                        'prioridade' => 'media',
                        'criado_por' => Auth::id(),
                        'designado_para' => $gestor->id,
                        'data_vencimento' => $integracao->data_integracao->copy()->addDays(30), // 30 dias após a integração
                        'integracao_id' => $integracao->id,
                    ]);
                }
            }
        }
    }

    /**
     * Cria avaliação de treinamento automaticamente quando gestor assina etapa
     */
    private function criarAvaliacaoTreinamento(IntegracaoEtapa $etapa, User $gestor)
    {
        $integracao = $etapa->integracao;
        
        // Verificar se há colaborador associado à integração
        $colaboradorId = $integracao->colaborador_id ?? null;
        
        // Se não há colaborador_id, tentar encontrar pelo nome de forma mais flexível
        if (!$colaboradorId) {
            // Buscar usuário colaborador pelo nome (múltiplas estratégias)
            $nomeBusca = trim($integracao->nome_colaborador);
            
            // Estratégia 1: Busca exata
            $colaborador = User::where('name', $nomeBusca)
                ->where('role', 'colaborador')
                ->first();
            
            // Estratégia 2: Busca parcial (contém)
            if (!$colaborador) {
                $colaborador = User::where('name', 'like', '%' . $nomeBusca . '%')
                    ->where('role', 'colaborador')
                    ->first();
            }
            
            // Estratégia 3: Busca por partes do nome (primeiro e último nome)
            if (!$colaborador && strpos($nomeBusca, ' ') !== false) {
                $partesNome = explode(' ', $nomeBusca);
                $primeiroNome = $partesNome[0];
                $ultimoNome = end($partesNome);
                
                $colaborador = User::where(function($query) use ($primeiroNome, $ultimoNome) {
                        $query->where('name', 'like', $primeiroNome . '%')
                              ->orWhere('name', 'like', '%' . $ultimoNome);
                    })
                    ->where('role', 'colaborador')
                    ->first();
            }
            
            // Estratégia 4: Busca por email (se o nome do colaborador estiver no email)
            if (!$colaborador) {
                $colaborador = User::where('email', 'like', '%' . str_replace(' ', '', $nomeBusca) . '%')
                    ->where('role', 'colaborador')
                    ->first();
            }
            
            if ($colaborador) {
                $colaboradorId = $colaborador->id;
                // Atualizar a integração com o colaborador_id encontrado
                $integracao->colaborador_id = $colaboradorId;
                $integracao->save();
                
                \Log::info('Colaborador encontrado e associado à integração', [
                    'integracao_id' => $integracao->id,
                    'colaborador_id' => $colaboradorId,
                    'nome_busca' => $nomeBusca,
                ]);
            }
        }

        // Se ainda não encontrou colaborador, não criar avaliação ainda
        // A avaliação será criada quando o colaborador assinar o checklist final
        if (!$colaboradorId) {
            \Log::info('Avaliação de treinamento não criada - colaborador não encontrado. Será criada quando colaborador assinar checklist', [
                'integracao_id' => $integracao->id,
                'nome_colaborador' => $integracao->nome_colaborador,
                'gestor_id' => $gestor->id,
                'etapa_id' => $etapa->id,
            ]);
            return;
        }

        // Verificar se já existe avaliação para este gestor nesta etapa
        $avaliacaoExistente = AvaliacaoTreinamento::where('integracao_id', $integracao->id)
            ->where('colaborador_id', $colaboradorId)
            ->where('gestor_avaliado_id', $gestor->id)
            ->where('etapa_id', $etapa->id)
            ->first();

        if (!$avaliacaoExistente) {
            AvaliacaoTreinamento::create([
                'integracao_id' => $integracao->id,
                'colaborador_id' => $colaboradorId,
                'gestor_avaliado_id' => $gestor->id,
                'etapa_id' => $etapa->id,
                'atividade_curso' => $etapa->etapa_nome,
                'status' => 'pendente',
            ]);

            \Log::info('Avaliação de treinamento criada automaticamente', [
                'integracao_id' => $integracao->id,
                'colaborador_id' => $colaboradorId,
                'gestor_id' => $gestor->id,
                'etapa_id' => $etapa->id,
            ]);
        } else {
            // Se existe avaliação sem colaborador_id, atualizar com o ID encontrado
            if (!$avaliacaoExistente->colaborador_id && $colaboradorId) {
                $avaliacaoExistente->colaborador_id = $colaboradorId;
                $avaliacaoExistente->save();
                
                \Log::info('Avaliação de treinamento atualizada com colaborador_id', [
                    'avaliacao_id' => $avaliacaoExistente->id,
                    'colaborador_id' => $colaboradorId,
                ]);
            }
        }
    }

    /**
     * Atualiza avaliações que foram criadas sem colaborador_id
     */
    private function atualizarAvaliacoesSemColaborador(IntegracaoColaborador $integracao, User $colaborador)
    {
        // Buscar todas as avaliações desta integração que não têm colaborador_id
        $avaliacoesSemColaborador = AvaliacaoTreinamento::where('integracao_id', $integracao->id)
            ->whereNull('colaborador_id')
            ->get();

        foreach ($avaliacoesSemColaborador as $avaliacao) {
            $avaliacao->colaborador_id = $colaborador->id;
            $avaliacao->save();
            
            \Log::info('Avaliação de treinamento atualizada com colaborador_id', [
                'avaliacao_id' => $avaliacao->id,
                'colaborador_id' => $colaborador->id,
                'gestor_id' => $avaliacao->gestor_avaliado_id,
            ]);
        }
    }

    /**
     * Cria avaliações de treinamento para todos os gestores que assinaram etapas
     * Chamado quando o colaborador assina o checklist final
     */
    private function criarAvaliacoesParaTodosGestores(IntegracaoColaborador $integracao, User $colaborador)
    {
        // Buscar todas as etapas assinadas por gestores
        $etapasAssinadas = $integracao->etapas()
            ->whereNotNull('responsavel_id')
            ->where('realizado', true)
            ->get();

        foreach ($etapasAssinadas as $etapa) {
            if ($etapa->responsavel_id) {
                $gestor = User::find($etapa->responsavel_id);
                
                if (!$gestor) {
                    continue;
                }
                
                // Verificar se já existe avaliação para este gestor nesta etapa
                $avaliacaoExistente = AvaliacaoTreinamento::where('integracao_id', $integracao->id)
                    ->where('colaborador_id', $colaborador->id)
                    ->where('gestor_avaliado_id', $gestor->id)
                    ->where('etapa_id', $etapa->id)
                    ->first();

                if (!$avaliacaoExistente) {
                    AvaliacaoTreinamento::create([
                        'integracao_id' => $integracao->id,
                        'colaborador_id' => $colaborador->id,
                        'gestor_avaliado_id' => $gestor->id,
                        'etapa_id' => $etapa->id,
                        'atividade_curso' => $etapa->etapa_nome,
                        'status' => 'pendente',
                    ]);

                    \Log::info('Avaliação de treinamento criada para gestor', [
                        'integracao_id' => $integracao->id,
                        'colaborador_id' => $colaborador->id,
                        'gestor_id' => $gestor->id,
                        'etapa_id' => $etapa->id,
                    ]);
                }
            }
        }
    }
}
