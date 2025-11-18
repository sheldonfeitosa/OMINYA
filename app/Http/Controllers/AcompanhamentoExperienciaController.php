<?php

namespace App\Http\Controllers;

use App\Models\AcompanhamentoExperiencia;
use App\Models\Tarefa;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Dompdf\Dompdf;
use Dompdf\Options;

class AcompanhamentoExperienciaController extends Controller
{
    /**
     * Mostra o formulário inicial (Step 1) - Dados básicos do colaborador
     */
    public function create()
    {
        return view('acompanhamento-experiencia.create-inicial');
    }

    /**
     * Calcula 2 dias úteis a partir de uma data
     */
    private function calcularDiasUteis($data, $dias = 2)
    {
        $dataAtual = \Carbon\Carbon::parse($data);
        $diasAdicionados = 0;
        
        while ($diasAdicionados < $dias) {
            $dataAtual->addDay();
            // Se não for sábado (6) nem domingo (0), conta como dia útil
            if ($dataAtual->dayOfWeek !== 6 && $dataAtual->dayOfWeek !== 0) {
                $diasAdicionados++;
            }
        }
        
        return $dataAtual;
    }

    /**
     * Salva os dados iniciais e redireciona para o formulário completo
     */
    public function storeInicial(Request $request)
    {
        $validated = $request->validate([
            'nome_colaborador' => 'required|string|max:255',
            'setor' => 'required|string|max:255',
            'cargo' => 'required|string|max:255',
            'data_admissao' => 'required|date',
            'horario_trabalho' => 'required|string|max:255',
            'chefia_imediata' => 'nullable|string|max:255',
            'data_termino_experiencia' => 'required|date',
            'descricao' => 'required|string',
            'prioridade' => 'required|in:baixa,media,alta,urgente',
            'data_vencimento' => 'required|date',
            'designar_para_id' => 'required|exists:users,id',
            'observacao' => 'nullable|string',
        ]);

        // Calcular data de devolução ao RH (2 dias úteis após o término da experiência)
        $dataTermino = \Carbon\Carbon::parse($validated['data_termino_experiencia']);
        $validated['data_devolucao_rh'] = $this->calcularDiasUteis($dataTermino, 2)->format('Y-m-d');

        $validated['solicitante_id'] = Auth::id();
        $validated['status'] = 'pendente';
        
        $acompanhamento = AcompanhamentoExperiencia::create($validated);

        // Criar tarefa para o gestor designado
        $this->criarTarefaParaGestor($acompanhamento);

        // Criar tarefa para o colaborador (se encontrado)
        $this->criarTarefaParaColaborador($acompanhamento);

        return redirect()->route('acompanhamento-experiencia.preencher', $acompanhamento->id)
            ->with('success', 'Dados básicos salvos. Agora preencha o formulário de avaliação.');
    }

    /**
     * Mostra o formulário completo de avaliação (Step 2)
     */
    public function preencher($id)
    {
        $acompanhamento = AcompanhamentoExperiencia::findOrFail($id);
        
        // Verificar se o usuário designado pode preencher
        if ($acompanhamento->designar_para_id !== Auth::id() && !Auth::user()->isRh()) {
            abort(403, 'Você não tem permissão para preencher este formulário.');
        }
        
        return view('acompanhamento-experiencia.create', compact('acompanhamento'));
    }

    /**
     * Gera o PDF do acompanhamento de experiência
     */
    public function pdf($id)
    {
        $acompanhamento = AcompanhamentoExperiencia::with(['gestor', 'solicitante', 'designarPara'])->findOrFail($id);
        
        // Configurar opções do DomPDF
        $options = new Options();
        $options->set('isHtml5ParserEnabled', true);
        $options->set('isRemoteEnabled', true);
        $options->set('defaultFont', 'Arial');
        
        $dompdf = new Dompdf($options);
        
        // Renderizar a view para HTML
        $html = view('acompanhamento-experiencia.pdf', compact('acompanhamento'))->render();
        
        // Carregar HTML no DomPDF
        $dompdf->loadHtml($html);
        
        // Configurar papel A4 e orientação retrato
        $dompdf->setPaper('A4', 'portrait');
        
        // Renderizar PDF
        $dompdf->render();
        
        // Nome do arquivo
        $filename = 'Acompanhamento_Experiencia_' . str_replace(' ', '_', $acompanhamento->nome_colaborador) . '_' . date('Y-m-d') . '.pdf';
        
        // Retornar o PDF para download
        return $dompdf->stream($filename);
    }

    /**
     * Salva o formulário preenchido (Step 2)
     */
    public function store(Request $request)
    {
        $id = $request->input('acompanhamento_id');
        if (!$id) {
            return redirect()->back()->withErrors(['error' => 'ID do acompanhamento não encontrado.']);
        }
        return $this->save($request, $id);
    }

    /**
     * Atualiza o formulário
     */
    public function update(Request $request, $id)
    {
        return $this->save($request, $id);
    }

    /**
     * Salva ou atualiza o formulário
     */
    private function save(Request $request, $id = null)
    {
        $validated = $request->validate([
            'nome_colaborador' => 'required|string|max:255',
            'setor' => 'required|string|max:255',
            'cargo' => 'required|string|max:255',
            'data_admissao' => 'required|date',
            'horario_trabalho' => 'required|string|max:255',
            'chefia_imediata' => 'nullable|string|max:255',
            'data_termino_experiencia' => 'required|date',
            'data_devolucao_rh' => 'nullable|date',
            'assiduidade' => 'nullable|in:O,B,R,I',
            'pontualidade' => 'nullable|in:O,B,R,I',
            'produtividade' => 'nullable|in:O,B,R,I',
            'conhecimento_trabalho' => 'nullable|in:O,B,R,I',
            'adaptacao_trabalho' => 'nullable|in:O,B,R,I',
            'adaptacao_normas' => 'nullable|in:O,B,R,I',
            'interesse' => 'nullable|in:O,B,R,I',
            'iniciativa' => 'nullable|in:O,B,R,I',
            'relacionamento_gestor' => 'nullable|in:O,B,R,I',
            'organizacao' => 'nullable|in:O,B,R,I',
            'senso_responsabilidade' => 'nullable|in:O,B,R,I',
            'planejamento_trabalho' => 'nullable|in:O,B,R,I',
            'lideranca' => 'nullable|in:O,B,R,I',
            'prorrogacao_experiencia' => 'nullable',
            'prorrogacao_sim' => 'nullable',
            'admissao_definitiva' => 'nullable',
            'desligamento' => 'nullable',
            'justificativa' => 'nullable|string',
        ]);

        // Tratar checkboxes e booleanos
        $validated['prorrogacao_experiencia'] = $request->has('prorrogacao_experiencia');
        $validated['admissao_definitiva'] = $request->has('admissao_definitiva');
        $validated['desligamento'] = $request->has('desligamento');
        
        // Tratar prorrogacao_sim (radio button)
        if ($request->has('prorrogacao_sim')) {
            $validated['prorrogacao_sim'] = $request->input('prorrogacao_sim') == '1';
        } else {
            $validated['prorrogacao_sim'] = null;
        }

        // Recalcular data de devolução ao RH (2 dias úteis) se a data de término foi alterada
        if (isset($validated['data_termino_experiencia'])) {
            $dataTermino = \Carbon\Carbon::parse($validated['data_termino_experiencia']);
            $validated['data_devolucao_rh'] = $this->calcularDiasUteis($dataTermino, 2)->format('Y-m-d');
        }

        if ($id) {
            $acompanhamento = AcompanhamentoExperiencia::findOrFail($id);
            
            // Verificar permissão
            if ($acompanhamento->designar_para_id !== Auth::id() && $acompanhamento->gestor_id !== Auth::id() && !Auth::user()->isRh()) {
                abort(403, 'Você não tem permissão para editar este formulário.');
            }
            
            // Se ainda não tem gestor_id, definir como o designar_para_id
            if (!$acompanhamento->gestor_id) {
                $validated['gestor_id'] = $acompanhamento->designar_para_id;
            }
            
            $acompanhamento->update($validated);
        } else {
            // Se não tem ID, significa que está vindo do formulário de preenchimento
            // O gestor_id deve ser o designar_para_id
            $acompanhamento = AcompanhamentoExperiencia::findOrFail($request->input('acompanhamento_id'));
            $validated['gestor_id'] = $acompanhamento->designar_para_id;
            $validated['status'] = 'preenchido';
            $acompanhamento->update($validated);
        }

        // Se o formulário está completo, enviar ao solicitante
        if ($request->has('enviar') && $acompanhamento->solicitante_id) {
            $acompanhamento->status = 'enviado';
            $acompanhamento->save();
            
            // Aqui você pode adicionar lógica de notificação (email, etc.)
            
            return redirect()->route('acompanhamento-experiencia.show', $acompanhamento->id)
                ->with('success', 'Formulário enviado com sucesso ao solicitante!');
        }

        return redirect()->route('acompanhamento-experiencia.show', $acompanhamento->id)
            ->with('success', 'Formulário salvo com sucesso!');
    }

    /**
     * Mostra o formulário preenchido
     */
    public function show($id)
    {
        $acompanhamento = AcompanhamentoExperiencia::with(['gestor', 'solicitante', 'colaborador', 'designarPara'])->findOrFail($id);
        
        return view('acompanhamento-experiencia.show', compact('acompanhamento'));
    }

    /**
     * Lista os acompanhamentos
     */
    public function index()
    {
        $user = Auth::user();
        
        if ($user->isRh()) {
            $acompanhamentos = AcompanhamentoExperiencia::with(['gestor', 'solicitante', 'colaborador', 'designarPara'])
                ->latest()
                ->get();
        } elseif ($user->isGestor()) {
            $acompanhamentos = AcompanhamentoExperiencia::where(function($query) use ($user) {
                $query->where('gestor_id', $user->id)
                      ->orWhere('designar_para_id', $user->id);
            })
                ->with(['gestor', 'solicitante', 'colaborador', 'designarPara'])
                ->latest()
                ->get();
        } else {
            $acompanhamentos = AcompanhamentoExperiencia::where('solicitante_id', $user->id)
                ->with(['gestor', 'solicitante', 'colaborador', 'designarPara'])
                ->latest()
                ->get();
        }
        
        return view('acompanhamento-experiencia.index', compact('acompanhamentos'));
    }

    /**
     * Cria tarefa para o gestor designado
     */
    private function criarTarefaParaGestor(AcompanhamentoExperiencia $acompanhamento)
    {
        // Verificar se já existe tarefa para este acompanhamento e gestor
        $tarefaExistente = Tarefa::where('acompanhamento_experiencia_id', $acompanhamento->id)
            ->where('designado_para', $acompanhamento->designar_para_id)
            ->first();

        if (!$tarefaExistente) {
            Tarefa::create([
                'titulo' => "Avaliar Período de Experiência - {$acompanhamento->nome_colaborador}",
                'descricao' => $acompanhamento->descricao,
                'status' => 'pendente',
                'prioridade' => $acompanhamento->prioridade,
                'data_vencimento' => $acompanhamento->data_vencimento,
                'criado_por' => Auth::id(),
                'designado_para' => $acompanhamento->designar_para_id,
                'observacoes' => $acompanhamento->observacao,
                'acompanhamento_experiencia_id' => $acompanhamento->id,
            ]);
        }
    }

    /**
     * Cria tarefa para o colaborador relacionado ao acompanhamento
     */
    private function criarTarefaParaColaborador(AcompanhamentoExperiencia $acompanhamento)
    {
        // Tentar encontrar o colaborador pelo nome
        $colaborador = User::where('name', 'like', '%' . $acompanhamento->nome_colaborador . '%')
            ->where('role', 'colaborador')
            ->first();

        // Se não encontrou pelo nome, verificar se há colaborador_id já definido
        if (!$colaborador && $acompanhamento->colaborador_id) {
            $colaborador = User::find($acompanhamento->colaborador_id);
        }

        if ($colaborador) {
            // Verificar se já existe tarefa para este acompanhamento e colaborador
            $tarefaExistente = Tarefa::where('acompanhamento_experiencia_id', $acompanhamento->id)
                ->where('designado_para', $colaborador->id)
                ->first();

            if (!$tarefaExistente) {
                // Carregar relacionamento designarPara
                $acompanhamento->load('designarPara');
                $gestorNome = $acompanhamento->designarPara ? $acompanhamento->designarPara->name : 'N/A';
                
                Tarefa::create([
                    'titulo' => "Avaliação de Período de Experiência - {$acompanhamento->nome_colaborador}",
                    'descricao' => "Uma avaliação do seu período de experiência está sendo realizada pelo gestor {$gestorNome}. Você pode acompanhar o processo através desta tarefa.",
                    'status' => 'pendente',
                    'prioridade' => $acompanhamento->prioridade,
                    'data_vencimento' => $acompanhamento->data_vencimento,
                    'criado_por' => Auth::id(),
                    'designado_para' => $colaborador->id,
                    'observacoes' => "Avaliação do período de experiência que termina em {$acompanhamento->data_termino_experiencia->format('d/m/Y')}.",
                    'acompanhamento_experiencia_id' => $acompanhamento->id,
                ]);
            }
        }
    }
}

