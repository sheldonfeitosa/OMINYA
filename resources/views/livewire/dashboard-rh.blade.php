<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <!-- Mensagens Flash -->
        @if (session('mensagem'))
            <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative" role="alert">
                <span class="block sm:inline">{{ session('mensagem') }}</span>
            </div>
        @endif

        @if (session('erro'))
            <div class="mb-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative" role="alert">
                <span class="block sm:inline">{{ session('erro') }}</span>
            </div>
        @endif

        <!-- Cabeçalho -->
        <div class="mb-6 flex justify-between items-center">
            <div>
                <h3 class="text-2xl font-bold text-gray-900">Bem-vindo, {{ Auth::user()->name }}!</h3>
                <p class="text-gray-600 mt-1">Painel Administrativo - Gerenciamento de Tarefas</p>
                @if($notificacoesNaoLidas > 0)
                    <div class="mt-2">
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-red-100 text-red-800">
                            🔔 {{ $notificacoesNaoLidas }} notificação(ões) não lida(s)
                        </span>
                    </div>
                @endif
            </div>
            <div class="flex space-x-2">
                <a href="{{ route('users.create') }}" class="bg-orange-600 hover:bg-orange-700 text-white font-bold py-2 px-4 rounded">
                    + Criar Usuário
                </a>
                <a href="{{ route('acompanhamento-experiencia.create') }}" class="bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-4 rounded">
                    + Nova Tarefa
                </a>
                <a href="{{ route('integracao-colaborador.create') }}" class="bg-purple-600 hover:bg-purple-700 text-white font-bold py-2 px-4 rounded">
                    + Checklist Integração
                </a>
                <button wire:click="abrirFormulario" 
                        wire:loading.attr="disabled"
                        wire:target="abrirFormulario"
                        class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded disabled:opacity-50 disabled:cursor-not-allowed">
                    <span wire:loading.remove wire:target="abrirFormulario">+ Tarefa Simples</span>
                    <span wire:loading wire:target="abrirFormulario">Abrindo...</span>
                </button>
            </div>
        </div>

        <!-- Notificações -->
        @if($notificacoes->count() > 0)
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
            <div class="p-6 text-gray-900">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-lg font-semibold">🔔 Notificações Recentes</h3>
                    <span class="text-sm text-gray-500">{{ $notificacoesNaoLidas }} não lidas</span>
                </div>
                
                <div class="space-y-3">
                    @foreach($notificacoes as $notificacao)
                    <div class="border-l-4 {{ $notificacao->lida ? 'border-gray-300 bg-gray-50' : 'border-blue-500 bg-blue-50' }} p-4 rounded">
                        <div class="flex justify-between items-start">
                            <div class="flex-1">
                                <div class="flex items-center space-x-2">
                                    @if(!$notificacao->lida)
                                        <span class="w-2 h-2 bg-blue-500 rounded-full"></span>
                                    @endif
                                    <h4 class="font-semibold text-gray-900">{{ $notificacao->titulo }}</h4>
                                </div>
                                <p class="text-sm text-gray-700 mt-1">{{ $notificacao->mensagem }}</p>
                                <div class="flex items-center space-x-4 mt-2 text-xs text-gray-500">
                                    <span>{{ $notificacao->created_at->format('d/m/Y H:i') }}</span>
                                    @if($notificacao->integracao)
                                        <a href="{{ route('integracao-colaborador.show', $notificacao->integracao_id) }}" class="text-blue-600 hover:text-blue-800">
                                            Ver Checklist
                                        </a>
                                    @endif
                                </div>
                            </div>
                            @if(!$notificacao->lida)
                            <form action="{{ route('notificacoes.marcar-lida', $notificacao->id) }}" method="POST" class="ml-4">
                                @csrf
                                <button type="submit" class="text-xs text-gray-500 hover:text-gray-700">
                                    Marcar como lida
                                </button>
                            </form>
                            @endif
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
        @endif

        <!-- Estatísticas -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <div class="flex items-center">
                    <div class="flex-shrink-0 bg-blue-500 rounded-md p-3">
                        <svg class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                        </svg>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-500">Total de Tarefas</p>
                        <p class="text-2xl font-semibold text-gray-900">{{ $estatisticas['total'] }}</p>
                    </div>
                </div>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <div class="flex items-center">
                    <div class="flex-shrink-0 bg-yellow-500 rounded-md p-3">
                        <svg class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-500">Pendentes</p>
                        <p class="text-2xl font-semibold text-gray-900">{{ $estatisticas['pendentes'] }}</p>
                    </div>
                </div>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <div class="flex items-center">
                    <div class="flex-shrink-0 bg-blue-500 rounded-md p-3">
                        <svg class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                        </svg>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-500">Em Andamento</p>
                        <p class="text-2xl font-semibold text-gray-900">{{ $estatisticas['em_andamento'] }}</p>
                    </div>
                </div>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <div class="flex items-center">
                    <div class="flex-shrink-0 bg-green-500 rounded-md p-3">
                        <svg class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-500">Concluídas</p>
                        <p class="text-2xl font-semibold text-gray-900">{{ $estatisticas['concluidas'] }}</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Formulário Modal -->
        @if($mostrarFormulario)
        <div class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50" id="modal">
            <div class="relative top-20 mx-auto p-5 border w-11/12 md:w-3/4 lg:w-1/2 shadow-lg rounded-md bg-white">
                <div class="mt-3">
                    <div class="flex justify-between items-center mb-4">
                        <h3 class="text-lg font-bold text-gray-900">
                            {{ $tarefaId ? 'Editar Tarefa' : 'Nova Tarefa' }}
                        </h3>
                        <button wire:click="fecharFormulario" class="text-gray-400 hover:text-gray-600">
                            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>

                    <form wire:submit.prevent="salvarTarefa">
                        <div class="space-y-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Título *</label>
                                <input type="text" wire:model="titulo" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                @error('titulo') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700">Descrição</label>
                                <textarea wire:model="descricao" rows="3" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"></textarea>
                                @error('descricao') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                            </div>

                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Prioridade *</label>
                                    <select wire:model="prioridade" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                        <option value="baixa">Baixa</option>
                                        <option value="media">Média</option>
                                        <option value="alta">Alta</option>
                                        <option value="urgente">Urgente</option>
                                    </select>
                                    @error('prioridade') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Data de Vencimento</label>
                                    <input type="date" wire:model="data_vencimento" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                    @error('data_vencimento') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                                </div>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700">Designar para *</label>
                                <select wire:model="designado_para" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                    <option value="">Selecione um usuário</option>
                                    @foreach($usuarios as $usuario)
                                        <option value="{{ $usuario->id }}">{{ $usuario->name }} ({{ ucfirst($usuario->role) }})</option>
                                    @endforeach
                                </select>
                                @error('designado_para') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700">Observações</label>
                                <textarea wire:model="observacoes" rows="2" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"></textarea>
                                @error('observacoes') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                            </div>
                        </div>

                        <div class="mt-6 flex justify-end space-x-3">
                            <button type="button" wire:click="fecharFormulario" class="px-4 py-2 bg-gray-300 text-gray-700 rounded-md hover:bg-gray-400">
                                Cancelar
                            </button>
                            <button type="submit" 
                                    wire:loading.attr="disabled"
                                    wire:target="salvarTarefa"
                                    class="px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700 disabled:opacity-50 disabled:cursor-not-allowed">
                                <span wire:loading.remove wire:target="salvarTarefa">{{ $tarefaId ? 'Atualizar' : 'Criar' }} Tarefa</span>
                                <span wire:loading wire:target="salvarTarefa">Salvando...</span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        @endif

        <!-- Lista de Acompanhamentos de Experiência -->
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
            <div class="p-6 text-gray-900">
                <h3 class="text-lg font-semibold mb-4">Acompanhamentos de Experiência</h3>
                
                @if($acompanhamentos->count() > 0)
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Colaborador</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Setor/Cargo</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Designado para</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Prioridade</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Término Experiência</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Ações</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @foreach($acompanhamentos as $acompanhamento)
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm font-medium text-gray-900">{{ $acompanhamento->nome_colaborador }}</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm text-gray-900">{{ $acompanhamento->setor }}</div>
                                        <div class="text-sm text-gray-500">{{ $acompanhamento->cargo }}</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm text-gray-900">{{ $acompanhamento->designarPara->name ?? 'N/A' }}</div>
                                        <div class="text-sm text-gray-500">{{ $acompanhamento->designarPara->role ? ucfirst($acompanhamento->designarPara->role) : '' }}</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        @if($acompanhamento->prioridade)
                                        <span class="px-2 py-1 text-xs font-semibold rounded-full
                                            {{ $acompanhamento->prioridade == 'urgente' ? 'bg-red-100 text-red-800' : '' }}
                                            {{ $acompanhamento->prioridade == 'alta' ? 'bg-orange-100 text-orange-800' : '' }}
                                            {{ $acompanhamento->prioridade == 'media' ? 'bg-yellow-100 text-yellow-800' : '' }}
                                            {{ $acompanhamento->prioridade == 'baixa' ? 'bg-green-100 text-green-800' : '' }}
                                        ">
                                            {{ ucfirst($acompanhamento->prioridade) }}
                                        </span>
                                        @else
                                        <span class="text-gray-400">-</span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="px-2 py-1 text-xs font-semibold rounded-full
                                            {{ $acompanhamento->status == 'pendente' ? 'bg-yellow-100 text-yellow-800' : '' }}
                                            {{ $acompanhamento->status == 'preenchido' ? 'bg-blue-100 text-blue-800' : '' }}
                                            {{ $acompanhamento->status == 'enviado' ? 'bg-green-100 text-green-800' : '' }}
                                            {{ $acompanhamento->status == 'finalizado' ? 'bg-gray-100 text-gray-800' : '' }}
                                        ">
                                            {{ ucfirst($acompanhamento->status) }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                        {{ $acompanhamento->data_termino_experiencia->format('d/m/Y') }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium space-x-2">
                                        <a href="{{ route('acompanhamento-experiencia.show', $acompanhamento->id) }}" class="text-indigo-600 hover:text-indigo-900">Ver</a>
                                        @if($acompanhamento->status == 'pendente' || $acompanhamento->status == 'preenchido')
                                            <a href="{{ route('acompanhamento-experiencia.preencher', $acompanhamento->id) }}" class="text-green-600 hover:text-green-900">Preencher</a>
                                        @endif
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-4">
                        {{ $acompanhamentos->links() }}
                    </div>
                @else
                    <div class="text-center py-8">
                        <p class="text-gray-500">Nenhum acompanhamento de experiência encontrado.</p>
                    </div>
                @endif
            </div>
        </div>

        <!-- Lista de Checklists de Integração -->
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
            <div class="p-6 text-gray-900">
                <h3 class="text-lg font-semibold mb-4">Checklists de Integração</h3>
                
                @if($integracoes->count() > 0)
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Colaborador</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Cargo/Setor</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Data Integração</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Gestor</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Progresso</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Ações</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @foreach($integracoes as $integracao)
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm font-medium text-gray-900">{{ $integracao->nome_colaborador }}</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm text-gray-900">{{ $integracao->cargo }}</div>
                                        <div class="text-sm text-gray-500">{{ $integracao->setor_lotacao }}</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                        {{ $integracao->data_integracao->format('d/m/Y') }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm text-gray-900">{{ $integracao->gestor->name ?? 'N/A' }}</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="px-2 py-1 text-xs font-semibold rounded-full
                                            {{ $integracao->status == 'pendente' ? 'bg-yellow-100 text-yellow-800' : '' }}
                                            {{ $integracao->status == 'em_andamento' ? 'bg-blue-100 text-blue-800' : '' }}
                                            {{ $integracao->status == 'concluida' ? 'bg-green-100 text-green-800' : '' }}
                                        ">
                                            {{ ucfirst(str_replace('_', ' ', $integracao->status)) }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        @php
                                            $totalEtapas = $integracao->etapas()->count();
                                            $etapasConcluidas = $integracao->etapas()->where('realizado', true)->count();
                                            $percentual = $totalEtapas > 0 ? round(($etapasConcluidas / $totalEtapas) * 100) : 0;
                                        @endphp
                                        <div class="text-sm text-gray-900">{{ $etapasConcluidas }}/{{ $totalEtapas }}</div>
                                        <div class="w-full bg-gray-200 rounded-full h-2 mt-1">
                                            <div class="bg-purple-600 h-2 rounded-full" style="width: {{ $percentual }}%"></div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                        <a href="{{ route('integracao-colaborador.show', $integracao->id) }}" class="text-indigo-600 hover:text-indigo-900">Ver</a>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-4">
                        {{ $integracoes->links() }}
                    </div>
                @else
                    <div class="text-center py-8">
                        <p class="text-gray-500">Nenhum checklist de integração encontrado.</p>
                    </div>
                @endif
            </div>
        </div>

        <!-- Lista de Tarefas -->
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 text-gray-900">
                <h3 class="text-lg font-semibold mb-4">Todas as Tarefas</h3>
                
                @if($tarefas->count() > 0)
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Título</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Designado para</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Prioridade</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Vencimento</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Ações</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @foreach($tarefas as $tarefa)
                                <tr class="{{ $tarefa->isVencida() ? 'bg-red-50' : '' }}">
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm font-medium text-gray-900">{{ $tarefa->titulo }}</div>
                                        @if($tarefa->descricao)
                                            <div class="text-sm text-gray-500">{{ \Illuminate\Support\Str::limit($tarefa->descricao, 50) }}</div>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm text-gray-900">{{ $tarefa->designado->name }}</div>
                                        <div class="text-sm text-gray-500">{{ ucfirst($tarefa->designado->role) }}</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="px-2 py-1 text-xs font-semibold rounded-full {{ $tarefa->getCorPrioridade() }}">
                                            {{ ucfirst($tarefa->prioridade) }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="px-2 py-1 text-xs font-semibold rounded-full {{ $tarefa->getCorStatus() }}">
                                            {{ ucfirst(str_replace('_', ' ', $tarefa->status)) }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                        {{ $tarefa->data_vencimento ? $tarefa->data_vencimento->format('d/m/Y') : '-' }}
                                        @if($tarefa->isVencida())
                                            <span class="text-red-500 text-xs">(Vencida)</span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium space-x-2">
                                        <button wire:click="abrirFormulario({{ $tarefa->id }})" 
                                                wire:loading.attr="disabled"
                                                wire:target="abrirFormulario({{ $tarefa->id }})"
                                                class="text-indigo-600 hover:text-indigo-900 disabled:opacity-50 disabled:cursor-not-allowed">
                                            <span wire:loading.remove wire:target="abrirFormulario({{ $tarefa->id }})">Editar</span>
                                            <span wire:loading wire:target="abrirFormulario({{ $tarefa->id }})">Abrindo...</span>
                                        </button>
                                        <button wire:click="excluirTarefa({{ $tarefa->id }})" 
                                                wire:loading.attr="disabled"
                                                wire:target="excluirTarefa({{ $tarefa->id }})"
                                                onclick="return confirm('Tem certeza que deseja excluir esta tarefa?')"
                                                class="text-red-600 hover:text-red-900 disabled:opacity-50 disabled:cursor-not-allowed">
                                            <span wire:loading.remove wire:target="excluirTarefa({{ $tarefa->id }})">Excluir</span>
                                            <span wire:loading wire:target="excluirTarefa({{ $tarefa->id }})">Excluindo...</span>
                                        </button>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-4">
                        {{ $tarefas->links() }}
                    </div>
                @else
                    <div class="text-center py-8">
                        <p class="text-gray-500">Nenhuma tarefa encontrada.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

