<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Avaliações de Treinamento') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <h3 class="text-lg font-semibold mb-6">Avaliações Pendentes e Concluídas</h3>

                    @if(session('success'))
                        <div class="mb-4 p-4 bg-green-100 text-green-700 rounded-md">
                            {{ session('success') }}
                        </div>
                    @endif

                    @if(session('info'))
                        <div class="mb-4 p-4 bg-blue-100 text-blue-700 rounded-md">
                            {{ session('info') }}
                        </div>
                    @endif

                    @if($avaliacoes->count() > 0)
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Treinamento</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Gestor Avaliado</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Etapa</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Data</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Ações</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    @foreach($avaliacoes as $avaliacao)
                                    <tr>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="text-sm font-medium text-gray-900">{{ $avaliacao->atividade_curso }}</div>
                                            @if($avaliacao->periodo)
                                                <div class="text-sm text-gray-500">Período: {{ $avaliacao->periodo }}</div>
                                            @endif
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="text-sm text-gray-900">{{ $avaliacao->gestorAvaliado->name ?? 'N/A' }}</div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="text-sm text-gray-900">{{ $avaliacao->etapa->etapa_nome ?? 'Geral' }}</div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <span class="px-2 py-1 text-xs font-semibold rounded-full
                                                {{ $avaliacao->status == 'pendente' ? 'bg-yellow-100 text-yellow-800' : '' }}
                                                {{ $avaliacao->status == 'preenchida' ? 'bg-blue-100 text-blue-800' : '' }}
                                                {{ $avaliacao->status == 'finalizada' ? 'bg-green-100 text-green-800' : '' }}
                                            ">
                                                {{ ucfirst($avaliacao->status) }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                            {{ $avaliacao->created_at->format('d/m/Y H:i') }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                            @if($avaliacao->status === 'pendente')
                                                <a href="{{ route('avaliacao-treinamento.create', [
                                                    'integracaoId' => $avaliacao->integracao_id,
                                                    'gestorId' => $avaliacao->gestor_avaliado_id,
                                                    'etapaId' => $avaliacao->etapa_id
                                                ]) }}" class="text-indigo-600 hover:text-indigo-900">
                                                    Preencher Avaliação
                                                </a>
                                            @else
                                                <a href="{{ route('avaliacao-treinamento.show', $avaliacao->id) }}" class="text-blue-600 hover:text-blue-900">
                                                    Ver Avaliação
                                                </a>
                                            @endif
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <div class="mt-4">
                            {{ $avaliacoes->links() }}
                        </div>
                    @else
                        <div class="text-center py-8">
                            <p class="text-gray-500">Nenhuma avaliação de treinamento encontrada.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

