<?php

namespace App\Livewire;

use App\Models\Tarefa;
use App\Models\AvaliacaoTreinamento;
use App\Models\AcompanhamentoExperiencia;
use Livewire\Component;
use Livewire\WithPagination;

class DashboardColaborador extends Component
{
    use WithPagination;

    public $filtroStatus = '';

    public function atualizarStatus($tarefaId, $status)
    {
        try {
            $tarefa = Tarefa::findOrFail($tarefaId);
            
            // Verificar se a tarefa foi designada para este colaborador OU se é relacionada a um acompanhamento dele
            $podeAlterar = false;
            
            if ($tarefa->designado_para === auth()->id()) {
                $podeAlterar = true;
            } elseif ($tarefa->acompanhamento_experiencia_id) {
                $acompanhamento = $tarefa->acompanhamentoExperiencia;
                // Verificar se o nome do colaborador corresponde ou se há colaborador_id
                if ($acompanhamento && (
                    str_contains(strtolower($acompanhamento->nome_colaborador), strtolower(auth()->user()->name)) ||
                    $acompanhamento->colaborador_id === auth()->id()
                )) {
                    $podeAlterar = true;
                }
            }
            
            if (!$podeAlterar) {
                session()->flash('erro', 'Você não tem permissão para alterar esta tarefa.');
                return;
            }

            $tarefa->update(['status' => $status]);
            session()->flash('mensagem', 'Status da tarefa atualizado!');
        } catch (\Exception $e) {
            session()->flash('erro', 'Erro ao atualizar status: ' . $e->getMessage());
        }
    }

    public function render()
    {
        // Buscar acompanhamentos de experiência relacionados ao colaborador pelo nome
        $acompanhamentosRelacionados = AcompanhamentoExperiencia::where(function($q) {
                $q->where('nome_colaborador', 'like', '%' . auth()->user()->name . '%')
                  ->orWhere('colaborador_id', auth()->id());
            })
            ->pluck('id');

        // Buscar tarefas: designadas diretamente OU relacionadas a acompanhamentos do colaborador
        $query = Tarefa::with(['criador', 'designado', 'acompanhamentoExperiencia'])
            ->where(function($q) use ($acompanhamentosRelacionados) {
                $q->where('designado_para', auth()->id());
                
                // Adicionar tarefas relacionadas a acompanhamentos do colaborador
                if ($acompanhamentosRelacionados->isNotEmpty()) {
                    $q->orWhereIn('acompanhamento_experiencia_id', $acompanhamentosRelacionados);
                }
            })
            ->orderBy('created_at', 'desc');

        if ($this->filtroStatus) {
            $query->where('status', $this->filtroStatus);
        }

        $tarefas = $query->paginate(10);

        // Buscar avaliações de treinamento pendentes
        // Incluir avaliações onde colaborador_id corresponde OU onde integracao tem o nome do colaborador
        $avaliacoesPendentes = AvaliacaoTreinamento::with(['gestorAvaliado', 'integracao', 'etapa'])
            ->where(function($query) {
                $query->where('colaborador_id', auth()->id())
                      ->orWhereHas('integracao', function($q) {
                          $q->where('nome_colaborador', 'like', '%' . auth()->user()->name . '%')
                            ->orWhere('colaborador_id', auth()->id());
                      });
            })
            ->where('status', 'pendente')
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        // Contar tarefas incluindo as relacionadas a acompanhamentos
        $tarefasQuery = Tarefa::where(function($q) use ($acompanhamentosRelacionados) {
            $q->where('designado_para', auth()->id());
            if ($acompanhamentosRelacionados->isNotEmpty()) {
                $q->orWhereIn('acompanhamento_experiencia_id', $acompanhamentosRelacionados);
            }
        });

        $estatisticas = [
            'minhas_tarefas' => (clone $tarefasQuery)->count(),
            'pendentes' => (clone $tarefasQuery)->where('status', 'pendente')->count(),
            'em_andamento' => (clone $tarefasQuery)->where('status', 'em_andamento')->count(),
            'concluidas' => (clone $tarefasQuery)->where('status', 'concluida')->count(),
            'avaliacoes_pendentes' => AvaliacaoTreinamento::where(function($query) {
                    $query->where('colaborador_id', auth()->id())
                          ->orWhereHas('integracao', function($q) {
                              $q->where('nome_colaborador', 'like', '%' . auth()->user()->name . '%')
                                ->orWhere('colaborador_id', auth()->id());
                          });
                })
                ->where('status', 'pendente')->count(),
        ];

        return view('livewire.dashboard-colaborador', [
            'tarefas' => $tarefas,
            'estatisticas' => $estatisticas,
            'avaliacoesPendentes' => $avaliacoesPendentes,
        ]);
    }
}

