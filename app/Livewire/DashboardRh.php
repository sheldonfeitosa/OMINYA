<?php

namespace App\Livewire;

use App\Models\Tarefa;
use App\Models\User;
use App\Models\AcompanhamentoExperiencia;
use App\Models\IntegracaoColaborador;
use App\Models\Notificacao;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Livewire\WithPagination;

class DashboardRh extends Component
{
    use WithPagination;

    public $mostrarFormulario = false;
    public $tarefaId = null;
    public $titulo = '';
    public $descricao = '';
    public $prioridade = 'media';
    public $data_vencimento = '';
    public $designado_para = '';
    public $observacoes = '';

    protected $rules = [
        'titulo' => 'required|string|max:255',
        'descricao' => 'nullable|string',
        'prioridade' => 'required|in:baixa,media,alta,urgente',
        'data_vencimento' => 'nullable|date',
        'designado_para' => 'required|exists:users,id',
        'observacoes' => 'nullable|string',
    ];

    public function mount()
    {
        $this->resetarFormulario();
    }

    public function abrirFormulario($tarefaId = null)
    {
        $this->tarefaId = $tarefaId;
        
        if ($tarefaId) {
            $tarefa = Tarefa::findOrFail($tarefaId);
            $this->titulo = $tarefa->titulo;
            $this->descricao = $tarefa->descricao;
            $this->prioridade = $tarefa->prioridade;
            $this->data_vencimento = $tarefa->data_vencimento?->format('Y-m-d');
            $this->designado_para = $tarefa->designado_para;
            $this->observacoes = $tarefa->observacoes;
        }
        
        $this->mostrarFormulario = true;
    }

    public function fecharFormulario()
    {
        $this->mostrarFormulario = false;
        $this->resetarFormulario();
    }

    public function salvarTarefa()
    {
        try {
            $this->validate();

            if ($this->tarefaId) {
                $tarefa = Tarefa::findOrFail($this->tarefaId);
                $tarefa->update([
                    'titulo' => $this->titulo,
                    'descricao' => $this->descricao,
                    'prioridade' => $this->prioridade,
                    'data_vencimento' => $this->data_vencimento ?: null,
                    'designado_para' => $this->designado_para,
                    'observacoes' => $this->observacoes,
                ]);
                session()->flash('mensagem', 'Tarefa atualizada com sucesso!');
            } else {
                Tarefa::create([
                    'titulo' => $this->titulo,
                    'descricao' => $this->descricao,
                    'prioridade' => $this->prioridade,
                    'data_vencimento' => $this->data_vencimento ?: null,
                    'criado_por' => auth()->id(),
                    'designado_para' => $this->designado_para,
                    'observacoes' => $this->observacoes,
                ]);
                session()->flash('mensagem', 'Tarefa criada com sucesso!');
            }

            $this->fecharFormulario();
        } catch (\Exception $e) {
            session()->flash('erro', 'Erro ao salvar tarefa: ' . $e->getMessage());
        }
    }

    public function excluirTarefa($tarefaId)
    {
        try {
            Tarefa::findOrFail($tarefaId)->delete();
            session()->flash('mensagem', 'Tarefa excluída com sucesso!');
        } catch (\Exception $e) {
            session()->flash('erro', 'Erro ao excluir tarefa: ' . $e->getMessage());
        }
    }

    public function atualizarStatus($tarefaId, $status)
    {
        try {
            Tarefa::findOrFail($tarefaId)->update(['status' => $status]);
            session()->flash('mensagem', 'Status da tarefa atualizado!');
        } catch (\Exception $e) {
            session()->flash('erro', 'Erro ao atualizar status: ' . $e->getMessage());
        }
    }

    private function resetarFormulario()
    {
        $this->tarefaId = null;
        $this->titulo = '';
        $this->descricao = '';
        $this->prioridade = 'media';
        $this->data_vencimento = '';
        $this->designado_para = '';
        $this->observacoes = '';
    }

    public function render()
    {
        $tarefas = Tarefa::with(['criador', 'designado'])
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        $usuarios = User::whereIn('role', ['colaborador', 'gestor'])
            ->orderBy('name')
            ->get();

        $estatisticas = [
            'total' => Tarefa::count(),
            'pendentes' => Tarefa::where('status', 'pendente')->count(),
            'em_andamento' => Tarefa::where('status', 'em_andamento')->count(),
            'concluidas' => Tarefa::where('status', 'concluida')->count(),
        ];

        $acompanhamentos = AcompanhamentoExperiencia::with(['gestor', 'solicitante', 'colaborador', 'designarPara'])
            ->orderBy('created_at', 'desc')
            ->paginate(10, ['*'], 'acompanhamentos_page');

        $integracoes = IntegracaoColaborador::with(['gestor', 'solicitante', 'colaborador'])
            ->orderBy('created_at', 'desc')
            ->paginate(10, ['*'], 'integracoes_page');

        $notificacoes = Notificacao::where('user_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        $notificacoesNaoLidas = $notificacoes->where('lida', false)->count();

        return view('livewire.dashboard-rh', [
            'tarefas' => $tarefas,
            'usuarios' => $usuarios,
            'estatisticas' => $estatisticas,
            'acompanhamentos' => $acompanhamentos,
            'integracoes' => $integracoes,
            'notificacoes' => $notificacoes,
            'notificacoesNaoLidas' => $notificacoesNaoLidas,
        ]);
    }
}

