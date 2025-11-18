<div class="py-12" wire:key="dashboard-gestor-{{ Auth::id() }}">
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
        <div class="mb-6">
            <h3 class="text-2xl font-bold text-gray-900">Bem-vindo, {{ Auth::user()->name }}!</h3>
            <p class="text-gray-600 mt-1">Painel do Gestor - Minhas Tarefas</p>
            @if(isset($integracoes))
                <p class="text-xs text-gray-400 mt-1">Debug: {{ $integracoes->count() }} checklist(s) encontrado(s) | Seu ID: {{ Auth::id() }}</p>
            @else
                <p class="text-xs text-red-400 mt-1">Debug: Variável $integracoes não está definida</p>
            @endif
        </div>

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
                        <p class="text-sm font-medium text-gray-500">Minhas Tarefas</p>
                        <p class="text-2xl font-semibold text-gray-900">{{ $estatisticas['minhas_tarefas'] }}</p>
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

        <!-- Filtros -->
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-4 mb-6">
            <div class="flex items-center space-x-4">
                <label class="text-sm font-medium text-gray-700">Filtrar por Status:</label>
                <select wire:model.live="filtroStatus" class="rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                    <option value="">Todas</option>
                    <option value="pendente">Pendente</option>
                    <option value="em_andamento">Em Andamento</option>
                    <option value="concluida">Concluída</option>
                    <option value="cancelada">Cancelada</option>
                </select>
            </div>
        </div>

        <!-- Acompanhamentos de Experiência Pendentes -->
        @if(isset($acompanhamentos) && $acompanhamentos->where('status', 'pendente')->count() > 0)
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
            <div class="p-6 text-gray-900">
                <h3 class="text-lg font-semibold mb-4 text-green-700">📋 Acompanhamentos de Experiência - A Fazer</h3>
                
                <div class="space-y-4">
                    @foreach($acompanhamentos->where('status', 'pendente') as $acompanhamento)
                    <div class="border-2 border-green-300 rounded-lg p-4 bg-green-50">
                        <div class="flex justify-between items-start">
                            <div class="flex-1">
                                <div class="flex items-center space-x-3 mb-2">
                                    <h4 class="text-lg font-semibold text-gray-900">
                                        Acompanhamento: {{ $acompanhamento->nome_colaborador }}
                                    </h4>
                                    @if($acompanhamento->prioridade)
                                    <span class="px-2 py-1 text-xs font-semibold rounded-full
                                        {{ $acompanhamento->prioridade == 'urgente' ? 'bg-red-100 text-red-800' : '' }}
                                        {{ $acompanhamento->prioridade == 'alta' ? 'bg-orange-100 text-orange-800' : '' }}
                                        {{ $acompanhamento->prioridade == 'media' ? 'bg-yellow-100 text-yellow-800' : '' }}
                                        {{ $acompanhamento->prioridade == 'baixa' ? 'bg-green-100 text-green-800' : '' }}
                                    ">
                                        {{ ucfirst($acompanhamento->prioridade) }}
                                    </span>
                                    @endif
                                </div>
                                
                                <div class="grid grid-cols-2 gap-4 text-sm text-gray-600 mb-3">
                                    <div>
                                        <span class="font-medium">Setor:</span> {{ $acompanhamento->setor }}
                                    </div>
                                    <div>
                                        <span class="font-medium">Cargo:</span> {{ $acompanhamento->cargo }}
                                    </div>
                                    <div>
                                        <span class="font-medium">Término da Experiência:</span> 
                                        {{ $acompanhamento->data_termino_experiencia->format('d/m/Y') }}
                                    </div>
                                    <div>
                                        <span class="font-medium">Solicitado por:</span> 
                                        {{ $acompanhamento->solicitante->name ?? 'N/A' }}
                                    </div>
                                </div>

                                @if($acompanhamento->descricao)
                                    <p class="text-gray-700 mb-2"><strong>Descrição:</strong> {{ $acompanhamento->descricao }}</p>
                                @endif

                                @if($acompanhamento->observacao)
                                    <p class="text-gray-600 text-sm"><strong>Observação:</strong> {{ $acompanhamento->observacao }}</p>
                                @endif
                            </div>

                            <div class="ml-4 flex flex-col items-end space-y-2">
                                <span class="px-3 py-1 text-xs font-semibold rounded-full bg-yellow-100 text-yellow-800">
                                    Pendente
                                </span>
                                
                                <a href="{{ route('acompanhamento-experiencia.preencher', $acompanhamento->id) }}" 
                                   class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded text-sm font-medium">
                                    Preencher Formulário
                                </a>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
        @endif

        <!-- Checklists de Integração Pendentes -->
        @php
            // Debug temporário
            $debugIntegracoes = isset($integracoes) ? $integracoes->count() : 0;
            $debugGestorId = Auth::id();
        @endphp
        
        @if(isset($integracoes) && $integracoes->count() > 0)
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
            <div class="p-6 text-gray-900">
                <h3 class="text-lg font-semibold mb-4 text-purple-700">📋 Checklists de Integração - A Fazer</h3>
                
                <div class="space-y-4">
                    @foreach($integracoes as $integracao)
                        @php
                            // Buscar etapas pendentes para este gestor
                            $etapasPendentes = collect();
                            
                            // Etapas enviadas para este gestor (usar collection já que está eager loaded)
                            $etapasEnviadas = $integracao->etapas
                                ->where('setor_destino_id', Auth::id())
                                ->whereIn('status_workflow', ['enviado', 'recebido'])
                                ->where('realizado', false);
                            
                            // Se é o gestor designado, buscar etapas do GESTOR IMEDIATO
                            if ($integracao->gestor_id == Auth::id()) {
                                $etapasGestor = $integracao->etapas
                                    ->where('setor_responsavel', 'GESTOR IMEDIATO')
                                    ->where('realizado', false);
                                $etapasPendentes = $etapasPendentes->merge($etapasGestor);
                            }
                            
                            $etapasPendentes = $etapasPendentes->merge($etapasEnviadas)->unique('id');
                        @endphp
                        
                        {{-- Mostrar sempre se for o gestor designado, mesmo sem etapas pendentes --}}
                        @if($integracao->gestor_id == Auth::id())
                        <div class="border-2 border-purple-300 rounded-lg p-4 bg-purple-50">
                            <div class="flex justify-between items-start">
                                <div class="flex-1">
                                    <div class="flex items-center space-x-3 mb-2">
                                        <h4 class="text-lg font-semibold text-gray-900">
                                            Checklist: {{ $integracao->nome_colaborador }}
                                        </h4>
                                        <span class="px-2 py-1 text-xs font-semibold rounded-full
                                            {{ $integracao->status == 'pendente' ? 'bg-yellow-100 text-yellow-800' : '' }}
                                            {{ $integracao->status == 'em_andamento' ? 'bg-blue-100 text-blue-800' : '' }}
                                            {{ $integracao->status == 'concluida' ? 'bg-green-100 text-green-800' : '' }}
                                        ">
                                            {{ ucfirst(str_replace('_', ' ', $integracao->status)) }}
                                        </span>
                                        @if($integracao->gestor_id == Auth::id())
                                            <span class="px-2 py-1 text-xs font-semibold rounded-full bg-purple-100 text-purple-800">
                                                Designado para você
                                            </span>
                                        @endif
                                    </div>
                                    
                                    <div class="grid grid-cols-2 gap-4 text-sm text-gray-600 mb-3">
                                        <div>
                                            <span class="font-medium">Cargo:</span> {{ $integracao->cargo }}
                                        </div>
                                        <div>
                                            <span class="font-medium">Setor:</span> {{ $integracao->setor_lotacao }}
                                        </div>
                                        <div>
                                            <span class="font-medium">Data Integração:</span> 
                                            {{ $integracao->data_integracao->format('d/m/Y') }}
                                        </div>
                                        <div>
                                            <span class="font-medium">Etapas Pendentes:</span> 
                                            {{ $etapasPendentes->count() > 0 ? $etapasPendentes->count() : 'Aguardando início' }}
                                        </div>
                                    </div>

                                    @if($etapasPendentes->count() > 0)
                                        <div class="mt-3">
                                            <p class="text-sm font-medium text-gray-700 mb-2">Etapas que precisam de sua atenção:</p>
                                            <ul class="list-disc list-inside text-sm text-gray-600 space-y-1">
                                                @foreach($etapasPendentes->take(3) as $etapa)
                                                    <li>{{ $etapa->etapa_nome }} ({{ $etapa->setor_responsavel }})</li>
                                                @endforeach
                                                @if($etapasPendentes->count() > 3)
                                                    <li class="text-gray-500">... e mais {{ $etapasPendentes->count() - 3 }} etapa(s)</li>
                                                @endif
                                            </ul>
                                        </div>
                                    @elseif($integracao->gestor_id == Auth::id())
                                        <div class="mt-3 p-3 bg-blue-50 rounded border border-blue-200">
                                            <p class="text-sm text-blue-800">
                                                <strong>Novo Checklist:</strong> Este checklist foi designado para você. 
                                                Clique em "Ver Checklist" para iniciar o processo de integração.
                                            </p>
                                        </div>
                                    @endif
                                </div>

                                <div class="ml-4 flex flex-col items-end space-y-2">
                                    <a href="{{ route('integracao-colaborador.show', $integracao->id) }}" 
                                       class="bg-purple-600 hover:bg-purple-700 text-white px-4 py-2 rounded text-sm font-medium">
                                        Ver Checklist
                                    </a>
                                </div>
                            </div>
                        </div>
                        @endif
                    @endforeach
                </div>
            </div>
        </div>
        @endif

        <!-- Lista de Tarefas -->
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 text-gray-900">
                <h3 class="text-lg font-semibold mb-4">Minhas Tarefas</h3>
                
                @if($tarefas->count() > 0)
                    <div class="space-y-4">
                        @foreach($tarefas as $tarefa)
                        <div class="border border-gray-200 rounded-lg p-4 {{ $tarefa->isVencida() ? 'bg-red-50 border-red-200' : '' }}">
                            <div class="flex justify-between items-start">
                                <div class="flex-1">
                                    <div class="flex items-center space-x-3 mb-2">
                                        <h4 class="text-lg font-semibold text-gray-900">{{ $tarefa->titulo }}</h4>
                                        <span class="px-2 py-1 text-xs font-semibold rounded-full {{ $tarefa->getCorPrioridade() }}">
                                            {{ ucfirst($tarefa->prioridade) }}
                                        </span>
                                    </div>
                                    
                                    @if($tarefa->descricao)
                                        <p class="text-gray-600 mb-3">{{ $tarefa->descricao }}</p>
                                    @endif

                                    <div class="flex flex-wrap gap-4 text-sm text-gray-500">
                                        <div>
                                            <span class="font-medium">Criada por:</span> {{ $tarefa->criador->name }}
                                        </div>
                                        @if($tarefa->data_vencimento)
                                            <div>
                                                <span class="font-medium">Vencimento:</span> 
                                                {{ $tarefa->data_vencimento->format('d/m/Y') }}
                                                @if($tarefa->isVencida())
                                                    <span class="text-red-500 font-semibold">(Vencida)</span>
                                                @endif
                                            </div>
                                        @endif
                                        @if($tarefa->observacoes)
                                            <div class="w-full mt-2">
                                                <span class="font-medium">Observações:</span> {{ $tarefa->observacoes }}
                                            </div>
                                        @endif
                                    </div>
                                </div>

                                <div class="ml-4 flex flex-col items-end space-y-2">
                                    <span class="px-3 py-1 text-xs font-semibold rounded-full {{ $tarefa->getCorStatus() }}">
                                        {{ ucfirst(str_replace('_', ' ', $tarefa->status)) }}
                                    </span>
                                    
                                    <div class="flex space-x-2">
                                        @if($tarefa->status !== 'em_andamento')
                                            <button wire:click="atualizarStatus({{ $tarefa->id }}, 'em_andamento')" 
                                                    wire:loading.attr="disabled"
                                                    wire:target="atualizarStatus({{ $tarefa->id }}, 'em_andamento')"
                                                    class="text-xs bg-blue-500 hover:bg-blue-600 text-white px-3 py-1 rounded disabled:opacity-50 disabled:cursor-not-allowed">
                                                <span wire:loading.remove wire:target="atualizarStatus({{ $tarefa->id }}, 'em_andamento')">Iniciar</span>
                                                <span wire:loading wire:target="atualizarStatus({{ $tarefa->id }}, 'em_andamento')">Processando...</span>
                                            </button>
                                        @endif
                                        
                                        @if($tarefa->status !== 'concluida' && $tarefa->status !== 'cancelada')
                                            <button wire:click="atualizarStatus({{ $tarefa->id }}, 'concluida')" 
                                                    wire:loading.attr="disabled"
                                                    wire:target="atualizarStatus({{ $tarefa->id }}, 'concluida')"
                                                    class="text-xs bg-green-500 hover:bg-green-600 text-white px-3 py-1 rounded disabled:opacity-50 disabled:cursor-not-allowed">
                                                <span wire:loading.remove wire:target="atualizarStatus({{ $tarefa->id }}, 'concluida')">Concluir</span>
                                                <span wire:loading wire:target="atualizarStatus({{ $tarefa->id }}, 'concluida')">Processando...</span>
                                            </button>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endforeach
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

