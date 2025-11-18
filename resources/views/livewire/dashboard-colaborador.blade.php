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
        <div class="mb-6">
            <h3 class="text-2xl font-bold text-gray-900">Bem-vindo, {{ Auth::user()->name }}!</h3>
            <p class="text-gray-600 mt-1">Painel do Colaborador - Minhas Tarefas</p>
        </div>

        <!-- Estatísticas -->
        <div class="grid grid-cols-1 md:grid-cols-5 gap-4 mb-6">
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

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <div class="flex items-center">
                    <div class="flex-shrink-0 bg-purple-500 rounded-md p-3">
                        <svg class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-500">Avaliações Pendentes</p>
                        <p class="text-2xl font-semibold text-gray-900">{{ $estatisticas['avaliacoes_pendentes'] ?? 0 }}</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Avaliações de Treinamento Pendentes -->
        @if(isset($avaliacoesPendentes) && $avaliacoesPendentes->count() > 0)
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
            <div class="p-6 text-gray-900">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-lg font-semibold">Avaliações de Treinamento Pendentes</h3>
                    <a href="{{ route('avaliacao-treinamento.index') }}" class="text-sm text-indigo-600 hover:text-indigo-900">
                        Ver todas →
                    </a>
                </div>
                
                <div class="space-y-3">
                    @foreach($avaliacoesPendentes as $avaliacao)
                    <div class="border border-yellow-200 rounded-lg p-4 bg-yellow-50">
                        <div class="flex justify-between items-start">
                            <div class="flex-1">
                                <h4 class="text-md font-semibold text-gray-900">{{ $avaliacao->atividade_curso }}</h4>
                                <p class="text-sm text-gray-600 mt-1">
                                    <strong>Gestor/Instrutor:</strong> {{ $avaliacao->gestorAvaliado->name ?? 'N/A' }}
                                    @if($avaliacao->etapa)
                                        | <strong>Etapa:</strong> {{ $avaliacao->etapa->etapa_nome }}
                                    @endif
                                </p>
                                <p class="text-xs text-gray-500 mt-1">
                                    Criada em: {{ $avaliacao->created_at->format('d/m/Y H:i') }}
                                </p>
                            </div>
                            <a href="{{ route('avaliacao-treinamento.create', [
                                'integracaoId' => $avaliacao->integracao_id,
                                'gestorId' => $avaliacao->gestor_avaliado_id,
                                'etapaId' => $avaliacao->etapa_id ?? null
                            ]) }}" class="ml-4 px-4 py-2 bg-indigo-600 text-white text-sm rounded-md hover:bg-indigo-700">
                                Preencher Avaliação
                            </a>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
        @endif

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
                                        @if($tarefa->acompanhamentoExperiencia)
                                            <div>
                                                <span class="font-medium">Tipo:</span> 
                                                <span class="text-blue-600 font-semibold">Avaliação de Período de Experiência</span>
                                            </div>
                                            <div>
                                                <span class="font-medium">Colaborador:</span> {{ $tarefa->acompanhamentoExperiencia->nome_colaborador }}
                                            </div>
                                            <div>
                                                <span class="font-medium">Gestor Avaliador:</span> {{ $tarefa->acompanhamentoExperiencia->designarPara->name ?? 'N/A' }}
                                            </div>
                                            <div>
                                                <a href="{{ route('acompanhamento-experiencia.show', $tarefa->acompanhamentoExperiencia->id) }}" 
                                                   class="text-blue-600 hover:text-blue-800 underline">
                                                    Ver Detalhes da Avaliação
                                                </a>
                                            </div>
                                        @endif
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

