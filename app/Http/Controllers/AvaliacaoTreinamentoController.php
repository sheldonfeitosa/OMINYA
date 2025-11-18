<?php

namespace App\Http\Controllers;

use App\Models\AvaliacaoTreinamento;
use App\Models\IntegracaoColaborador;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AvaliacaoTreinamentoController extends Controller
{
    /**
     * Lista todas as avaliações pendentes do colaborador
     */
    public function index()
    {
        $avaliacoes = AvaliacaoTreinamento::with(['gestorAvaliado', 'integracao', 'etapa'])
            ->where('colaborador_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('avaliacao-treinamento.index', compact('avaliacoes'));
    }

    /**
     * Mostra formulário de avaliação
     */
    public function create($integracaoId, $gestorId, $etapaId = null)
    {
        $integracao = IntegracaoColaborador::findOrFail($integracaoId);
        $gestor = \App\Models\User::findOrFail($gestorId);
        
        // Verificar se já existe avaliação para este gestor nesta integração
        $avaliacaoExistente = AvaliacaoTreinamento::where('integracao_id', $integracaoId)
            ->where('colaborador_id', Auth::id())
            ->where('gestor_avaliado_id', $gestorId)
            ->where('etapa_id', $etapaId)
            ->first();

        if ($avaliacaoExistente && $avaliacaoExistente->status === 'finalizada') {
            return redirect()->route('avaliacao-treinamento.index')
                ->with('info', 'Esta avaliação já foi preenchida.');
        }

        $etapa = $etapaId ? \App\Models\IntegracaoEtapa::find($etapaId) : null;

        return view('avaliacao-treinamento.create', compact('integracao', 'gestor', 'etapa', 'avaliacaoExistente'));
    }

    /**
     * Salva a avaliação
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'integracao_id' => 'required|exists:integracao_colaborador,id',
            'gestor_avaliado_id' => 'required|exists:users,id',
            'etapa_id' => 'nullable|exists:integracao_etapas,id',
            'atividade_curso' => 'required|string|max:255',
            'periodo' => 'nullable|string|max:255',
            'carga_horaria' => 'nullable|string|max:255',
            'adequacao_conteudo' => 'required|integer|between:1,5',
            'aplicabilidade_conteudo' => 'required|integer|between:1,5',
            'equilibrio_teoria_pratica' => 'required|integer|between:1,5',
            'nivel_conhecimentos' => 'required|integer|between:1,5',
            'conhecimento_assunto' => 'required|integer|between:1,5',
            'didatica_utilizada' => 'required|integer|between:1,5',
            'comunicacao' => 'required|integer|between:1,5',
            'capacidade_esclarecer_duvidas' => 'required|integer|between:1,5',
            'apresentacao_aplicacoes_praticas' => 'required|integer|between:1,5',
            'observacoes' => 'nullable|string',
        ]);

        // Verificar se já existe avaliação
        $avaliacaoExistente = AvaliacaoTreinamento::where('integracao_id', $validated['integracao_id'])
            ->where('colaborador_id', Auth::id())
            ->where('gestor_avaliado_id', $validated['gestor_avaliado_id'])
            ->where('etapa_id', $validated['etapa_id'] ?? null)
            ->first();

        if ($avaliacaoExistente) {
            // Atualizar avaliação existente
            $avaliacaoExistente->update(array_merge($validated, [
                'colaborador_id' => Auth::id(),
                'status' => 'finalizada',
            ]));
            
            return redirect()->route('avaliacao-treinamento.index')
                ->with('success', 'Avaliação atualizada com sucesso!');
        }

        // Criar nova avaliação
        AvaliacaoTreinamento::create(array_merge($validated, [
            'colaborador_id' => Auth::id(),
            'status' => 'finalizada',
        ]));

        return redirect()->route('avaliacao-treinamento.index')
            ->with('success', 'Avaliação registrada com sucesso!');
    }

    /**
     * Mostra uma avaliação específica
     */
    public function show($id)
    {
        $avaliacao = AvaliacaoTreinamento::with(['gestorAvaliado', 'integracao', 'etapa', 'colaborador'])
            ->where('colaborador_id', Auth::id())
            ->findOrFail($id);

        return view('avaliacao-treinamento.show', compact('avaliacao'));
    }
}
