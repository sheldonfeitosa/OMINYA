<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <!-- Mensagens Flash -->
        <!--[if BLOCK]><![endif]--><?php if(session('mensagem')): ?>
            <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative" role="alert">
                <span class="block sm:inline"><?php echo e(session('mensagem')); ?></span>
            </div>
        <?php endif; ?><!--[if ENDBLOCK]><![endif]-->

        <!--[if BLOCK]><![endif]--><?php if(session('erro')): ?>
            <div class="mb-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative" role="alert">
                <span class="block sm:inline"><?php echo e(session('erro')); ?></span>
            </div>
        <?php endif; ?><!--[if ENDBLOCK]><![endif]-->

        <!-- Cabeçalho -->
        <div class="mb-6">
            <h3 class="text-2xl font-bold text-gray-900">Módulo de Tarefas</h3>
            <p class="text-gray-600 mt-1">Gerencie suas tarefas e acompanhamentos</p>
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
                        <p class="text-2xl font-semibold text-gray-900"><?php echo e($estatisticas['minhas_tarefas']); ?></p>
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
                        <p class="text-2xl font-semibold text-gray-900"><?php echo e($estatisticas['pendentes']); ?></p>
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
                        <p class="text-2xl font-semibold text-gray-900"><?php echo e($estatisticas['em_andamento']); ?></p>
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
                        <p class="text-2xl font-semibold text-gray-900"><?php echo e($estatisticas['concluidas']); ?></p>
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
                        <p class="text-2xl font-semibold text-gray-900"><?php echo e($estatisticas['avaliacoes_pendentes'] ?? 0); ?></p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Avaliações de Treinamento Pendentes -->
        <!--[if BLOCK]><![endif]--><?php if(isset($avaliacoesPendentes) && $avaliacoesPendentes->count() > 0): ?>
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
            <div class="p-6 text-gray-900">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-lg font-semibold">Avaliações de Treinamento Pendentes</h3>
                    <a href="<?php echo e(route('avaliacao-treinamento.index')); ?>" class="text-sm text-indigo-600 hover:text-indigo-900">
                        Ver todas →
                    </a>
                </div>
                
                <div class="space-y-3">
                    <!--[if BLOCK]><![endif]--><?php $__currentLoopData = $avaliacoesPendentes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $avaliacao): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="border border-yellow-200 rounded-lg p-4 bg-yellow-50">
                        <div class="flex justify-between items-start">
                            <div class="flex-1">
                                <h4 class="text-md font-semibold text-gray-900"><?php echo e($avaliacao->atividade_curso); ?></h4>
                                <p class="text-sm text-gray-600 mt-1">
                                    <strong>Gestor/Instrutor:</strong> <?php echo e($avaliacao->gestorAvaliado->name ?? 'N/A'); ?>

                                    <!--[if BLOCK]><![endif]--><?php if($avaliacao->etapa): ?>
                                        | <strong>Etapa:</strong> <?php echo e($avaliacao->etapa->etapa_nome); ?>

                                    <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
                                </p>
                                <p class="text-xs text-gray-500 mt-1">
                                    Criada em: <?php echo e($avaliacao->created_at->format('d/m/Y H:i')); ?>

                                </p>
                            </div>
                            <a href="<?php echo e(route('avaliacao-treinamento.create', [
                                'integracaoId' => $avaliacao->integracao_id,
                                'gestorId' => $avaliacao->gestor_avaliado_id,
                                'etapaId' => $avaliacao->etapa_id ?? null
                            ])); ?>" class="ml-4 px-4 py-2 bg-indigo-600 text-white text-sm rounded-md hover:bg-indigo-700">
                                Preencher Avaliação
                            </a>
                        </div>
                    </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><!--[if ENDBLOCK]><![endif]-->
                </div>
            </div>
        </div>
        <?php endif; ?><!--[if ENDBLOCK]><![endif]-->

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
                
                <!--[if BLOCK]><![endif]--><?php if($tarefas->count() > 0): ?>
                    <div class="space-y-4">
                        <!--[if BLOCK]><![endif]--><?php $__currentLoopData = $tarefas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $tarefa): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="border border-gray-200 rounded-lg p-4 <?php echo e($tarefa->isVencida() ? 'bg-red-50 border-red-200' : ''); ?>">
                            <div class="flex justify-between items-start">
                                <div class="flex-1">
                                    <div class="flex items-center space-x-3 mb-2">
                                        <h4 class="text-lg font-semibold text-gray-900"><?php echo e($tarefa->titulo); ?></h4>
                                        <span class="px-2 py-1 text-xs font-semibold rounded-full <?php echo e($tarefa->getCorPrioridade()); ?>">
                                            <?php echo e(ucfirst($tarefa->prioridade)); ?>

                                        </span>
                                    </div>
                                    
                                    <!--[if BLOCK]><![endif]--><?php if($tarefa->descricao): ?>
                                        <p class="text-gray-600 mb-3"><?php echo e($tarefa->descricao); ?></p>
                                    <?php endif; ?><!--[if ENDBLOCK]><![endif]-->

                                    <div class="flex flex-wrap gap-4 text-sm text-gray-500">
                                        <div>
                                            <span class="font-medium">Criada por:</span> <?php echo e($tarefa->criador->name); ?>

                                        </div>
                                        <!--[if BLOCK]><![endif]--><?php if($tarefa->acompanhamentoExperiencia): ?>
                                            <div>
                                                <span class="font-medium">Tipo:</span> 
                                                <span class="text-blue-600 font-semibold">Avaliação de Período de Experiência</span>
                                            </div>
                                            <div>
                                                <span class="font-medium">Colaborador:</span> <?php echo e($tarefa->acompanhamentoExperiencia->nome_colaborador); ?>

                                            </div>
                                            <div>
                                                <span class="font-medium">Gestor Avaliador:</span> <?php echo e($tarefa->acompanhamentoExperiencia->designarPara->name ?? 'N/A'); ?>

                                            </div>
                                            <div>
                                                <a href="<?php echo e(route('acompanhamento-experiencia.show', $tarefa->acompanhamentoExperiencia->id)); ?>" 
                                                   class="text-blue-600 hover:text-blue-800 underline">
                                                    Ver Detalhes da Avaliação
                                                </a>
                                            </div>
                                        <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
                                        <!--[if BLOCK]><![endif]--><?php if($tarefa->data_vencimento): ?>
                                            <div>
                                                <span class="font-medium">Vencimento:</span> 
                                                <?php echo e($tarefa->data_vencimento->format('d/m/Y')); ?>

                                                <!--[if BLOCK]><![endif]--><?php if($tarefa->isVencida()): ?>
                                                    <span class="text-red-500 font-semibold">(Vencida)</span>
                                                <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
                                            </div>
                                        <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
                                        <!--[if BLOCK]><![endif]--><?php if($tarefa->observacoes): ?>
                                            <div class="w-full mt-2">
                                                <span class="font-medium">Observações:</span> <?php echo e($tarefa->observacoes); ?>

                                            </div>
                                        <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
                                    </div>
                                </div>

                                <div class="ml-4 flex flex-col items-end space-y-2">
                                    <span class="px-3 py-1 text-xs font-semibold rounded-full <?php echo e($tarefa->getCorStatus()); ?>">
                                        <?php echo e(ucfirst(str_replace('_', ' ', $tarefa->status))); ?>

                                    </span>
                                    
                                    <div class="flex space-x-2">
                                        <!--[if BLOCK]><![endif]--><?php if($tarefa->status !== 'em_andamento'): ?>
                                            <button wire:click="atualizarStatus(<?php echo e($tarefa->id); ?>, 'em_andamento')" 
                                                    wire:loading.attr="disabled"
                                                    wire:target="atualizarStatus(<?php echo e($tarefa->id); ?>, 'em_andamento')"
                                                    class="text-xs bg-blue-500 hover:bg-blue-600 text-white px-3 py-1 rounded disabled:opacity-50 disabled:cursor-not-allowed">
                                                <span wire:loading.remove wire:target="atualizarStatus(<?php echo e($tarefa->id); ?>, 'em_andamento')">Iniciar</span>
                                                <span wire:loading wire:target="atualizarStatus(<?php echo e($tarefa->id); ?>, 'em_andamento')">Processando...</span>
                                            </button>
                                        <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
                                        
                                        <!--[if BLOCK]><![endif]--><?php if($tarefa->status !== 'concluida' && $tarefa->status !== 'cancelada'): ?>
                                            <button wire:click="atualizarStatus(<?php echo e($tarefa->id); ?>, 'concluida')" 
                                                    wire:loading.attr="disabled"
                                                    wire:target="atualizarStatus(<?php echo e($tarefa->id); ?>, 'concluida')"
                                                    class="text-xs bg-green-500 hover:bg-green-600 text-white px-3 py-1 rounded disabled:opacity-50 disabled:cursor-not-allowed">
                                                <span wire:loading.remove wire:target="atualizarStatus(<?php echo e($tarefa->id); ?>, 'concluida')">Concluir</span>
                                                <span wire:loading wire:target="atualizarStatus(<?php echo e($tarefa->id); ?>, 'concluida')">Processando...</span>
                                            </button>
                                        <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><!--[if ENDBLOCK]><![endif]-->
                    </div>

                    <div class="mt-4">
                        <?php echo e($tarefas->links()); ?>

                    </div>
                <?php else: ?>
                    <div class="text-center py-8">
                        <p class="text-gray-500">Nenhuma tarefa encontrada.</p>
                    </div>
                <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
            </div>
        </div>
    </div>
</div>

<?php /**PATH C:\Users\sheld\jornada do colaborador\resources\views/livewire/modulo-tarefas.blade.php ENDPATH**/ ?>