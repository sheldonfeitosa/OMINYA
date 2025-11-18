<?php

namespace App\Livewire;

use App\Models\Tarefa;
use App\Models\AcompanhamentoExperiencia;
use App\Models\IntegracaoColaborador;
use App\Models\IntegracaoEtapa;
use Livewire\Component;
use Livewire\WithPagination;

class DashboardGestor extends Component
{
    use WithPagination;

    public $filtroStatus = '';

    public function atualizarFiltro()
    {
        // Força atualização do componente
        $this->resetPage();
    }

    public function atualizarStatus($tarefaId, $status)
    {
        try {
            $tarefa = Tarefa::findOrFail($tarefaId);
            
            // Verificar se a tarefa foi designada para este gestor
            if ($tarefa->designado_para !== auth()->id()) {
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
        $query = Tarefa::with(['criador', 'designado'])
            ->where('designado_para', auth()->id())
            ->orderBy('created_at', 'desc');

        if ($this->filtroStatus) {
            $query->where('status', $this->filtroStatus);
        }

        $tarefas = $query->paginate(10);

        // Buscar acompanhamentos de experiência designados para este gestor
        $acompanhamentos = AcompanhamentoExperiencia::with(['solicitante', 'designarPara'])
            ->where('designar_para_id', auth()->id())
            ->orderBy('created_at', 'desc')
            ->get();

        // Contar acompanhamentos pendentes
        $acompanhamentosPendentes = $acompanhamentos->where('status', 'pendente')->count();

        // Buscar checklists de integração designados para este gestor
        $userId = auth()->id();
        
        // Buscar todas as integrações onde o gestor é designado diretamente
        $integracoes = IntegracaoColaborador::with(['gestor', 'solicitante', 'colaborador', 'etapas'])
            ->where('gestor_id', $userId)
            ->orderBy('created_at', 'desc')
            ->get();
        
        // Log para debug (remover depois)
        \Log::info('DashboardGestor - Buscando checklists', [
            'user_id' => $userId,
            'user_name' => auth()->user()->name,
            'integracoes_encontradas' => $integracoes->count(),
            'integracoes_ids' => $integracoes->pluck('id')->toArray(),
        ]);

        // Contar integrações com etapas pendentes
        // Se é o gestor designado, sempre conta como pendente se status não for concluída
        $integracoesPendentes = $integracoes->where('status', '!=', 'concluida')->count();

        $estatisticas = [
            'minhas_tarefas' => Tarefa::where('designado_para', auth()->id())->count() + $acompanhamentos->count() + $integracoes->count(),
            'pendentes' => Tarefa::where('designado_para', auth()->id())
                ->where('status', 'pendente')->count() + $acompanhamentosPendentes + $integracoesPendentes,
            'em_andamento' => Tarefa::where('designado_para', auth()->id())
                ->where('status', 'em_andamento')->count(),
            'concluidas' => Tarefa::where('designado_para', auth()->id())
                ->where('status', 'concluida')->count(),
        ];

        return view('livewire.dashboard-gestor', [
            'tarefas' => $tarefas,
            'estatisticas' => $estatisticas,
            'acompanhamentos' => $acompanhamentos,
            'integracoes' => $integracoes,
        ]);
    }
}

