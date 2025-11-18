<x-app-layout>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="flex justify-between items-center mb-6">
                        <h2 class="text-2xl font-bold">Acompanhamentos de Experiência</h2>
                        <a href="{{ route('acompanhamento-experiencia.create') }}" class="px-4 py-2 bg-blue-500 text-white rounded-md hover:bg-blue-600">
                            Novo Acompanhamento
                        </a>
                    </div>

                    @if($acompanhamentos->isEmpty())
                        <div class="text-center py-8 text-gray-500">
                            Nenhum acompanhamento encontrado.
                        </div>
                    @else
                        <div class="overflow-x-auto">
                            <table class="min-w-full border-collapse border border-gray-300">
                                <thead>
                                    <tr class="bg-gray-100">
                                        <th class="border border-gray-300 px-4 py-2">Colaborador</th>
                                        <th class="border border-gray-300 px-4 py-2">Setor</th>
                                        <th class="border border-gray-300 px-4 py-2">Cargo</th>
                                        <th class="border border-gray-300 px-4 py-2">Término Experiência</th>
                                        <th class="border border-gray-300 px-4 py-2">Status</th>
                                        <th class="border border-gray-300 px-4 py-2">Ações</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($acompanhamentos as $acompanhamento)
                                    <tr>
                                        <td class="border border-gray-300 px-4 py-2">{{ $acompanhamento->nome_colaborador }}</td>
                                        <td class="border border-gray-300 px-4 py-2">{{ $acompanhamento->setor }}</td>
                                        <td class="border border-gray-300 px-4 py-2">{{ $acompanhamento->cargo }}</td>
                                        <td class="border border-gray-300 px-4 py-2">{{ $acompanhamento->data_termino_experiencia->format('d/m/Y') }}</td>
                                        <td class="border border-gray-300 px-4 py-2">
                                            <span class="px-2 py-1 rounded text-xs
                                                {{ $acompanhamento->status == 'pendente' ? 'bg-yellow-100 text-yellow-800' : '' }}
                                                {{ $acompanhamento->status == 'preenchido' ? 'bg-blue-100 text-blue-800' : '' }}
                                                {{ $acompanhamento->status == 'enviado' ? 'bg-green-100 text-green-800' : '' }}
                                                {{ $acompanhamento->status == 'finalizado' ? 'bg-gray-100 text-gray-800' : '' }}
                                            ">
                                                {{ ucfirst($acompanhamento->status) }}
                                            </span>
                                        </td>
                                        <td class="border border-gray-300 px-4 py-2">
                                            <div class="flex space-x-2">
                                                <a href="{{ route('acompanhamento-experiencia.show', $acompanhamento->id) }}" class="text-blue-600 hover:text-blue-800">
                                                    Ver
                                                </a>
                                                @if($acompanhamento->gestor_id === Auth::id() && $acompanhamento->status !== 'enviado')
                                                    <a href="{{ route('acompanhamento-experiencia.edit', $acompanhamento->id) }}" class="text-green-600 hover:text-green-800">
                                                        Editar
                                                    </a>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>





