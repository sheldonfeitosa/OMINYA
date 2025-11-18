<x-app-layout>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="flex justify-between items-center mb-6">
                        <h2 class="text-2xl font-bold">Acompanhamento no Período de Experiência</h2>
                        <div class="space-x-2">
                            @if($acompanhamento->gestor_id === Auth::id() && $acompanhamento->status !== 'enviado')
                                <a href="{{ route('acompanhamento-experiencia.edit', $acompanhamento->id) }}" class="px-4 py-2 bg-blue-500 text-white rounded-md hover:bg-blue-600">
                                    Editar
                                </a>
                            @endif
                            <a href="{{ route('acompanhamento-experiencia.pdf', $acompanhamento->id) }}" target="_blank" class="px-4 py-2 bg-red-600 text-white rounded-md hover:bg-red-700">
                                📄 Gerar PDF
                            </a>
                            <a href="{{ route('acompanhamento-experiencia.index') }}" class="px-4 py-2 bg-gray-500 text-white rounded-md hover:bg-gray-600">
                                Voltar
                            </a>
                        </div>
                    </div>

                    @if(session('success'))
                        <div class="mb-4 p-4 bg-green-100 text-green-700 rounded-md">
                            {{ session('success') }}
                        </div>
                    @endif

                    <!-- Cabeçalho da Empresa -->
                    <div class="mb-8 p-4 bg-gray-50 rounded-lg">
                        <div class="flex items-center mb-4">
                            <div class="text-2xl font-bold mr-4">INMCEB</div>
                            <div>
                                <div class="font-bold">Instituto de Medicina do Comportamento Euripedes Barsanulfo</div>
                                <div class="text-sm text-gray-600">
                                    CNPJ: 01.029.180/0001-05<br>
                                    Administração: (62) 3311-9064 | Serviço Social: (62) 3311-9023 | Geral: (62) 3311-9000<br>
                                    R. Allan Kardec, 39 - CP: 121 - Bairro Boa Vista - CEP: 75083-560 - Anápolis-GO<br>
                                    contato@inmceb.med.br | ouvidoria@inmceb.med.br | ti@inmceb.med.br
                                </div>
                            </div>
                        </div>
                    </div>


                    <!-- Informações do Colaborador -->
                    <div class="mb-6 grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <strong>Nome do Colaborador:</strong> {{ $acompanhamento->nome_colaborador }}
                        </div>
                        <div>
                            <strong>Setor:</strong> {{ $acompanhamento->setor }}
                        </div>
                        <div>
                            <strong>Cargo:</strong> {{ $acompanhamento->cargo }}
                        </div>
                        <div>
                            <strong>Data de Admissão:</strong> {{ $acompanhamento->data_admissao->format('d/m/Y') }}
                        </div>
                        <div>
                            <strong>Horário de Trabalho:</strong> {{ $acompanhamento->horario_trabalho }}
                        </div>
                        <div>
                            <strong>Chefia Imediata:</strong> {{ $acompanhamento->chefia_imediata ?? 'Não informado' }}
                        </div>
                        <div>
                            <strong>Data de Término da Experiência:</strong> {{ $acompanhamento->data_termino_experiencia->format('d/m/Y') }}
                        </div>
                        <div>
                            <strong>Data de Devolução ao RH:</strong> {{ $acompanhamento->data_devolucao_rh ? $acompanhamento->data_devolucao_rh->format('d/m/Y') : 'Não informado' }}
                        </div>
                    </div>

                    <!-- Tabela de Avaliação -->
                    <div class="mb-6 overflow-x-auto">
                        <table class="min-w-full border-collapse border border-gray-300">
                            <thead>
                                <tr class="bg-gray-100">
                                    <th class="border border-gray-300 px-4 py-2 w-16">N°</th>
                                    <th class="border border-gray-300 px-4 py-2">FATORES DE AVALIAÇÃO</th>
                                    <th class="border border-gray-300 px-4 py-2 w-32">CONCEITO</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php
                                    $fatores = [
                                        'assiduidade' => 'Assiduidade',
                                        'pontualidade' => 'Pontualidade',
                                        'produtividade' => 'Produtividade',
                                        'conhecimento_trabalho' => 'Conhecimento do Trabalho',
                                        'adaptacao_trabalho' => 'Adaptação ao Trabalho',
                                        'adaptacao_normas' => 'Adaptação às Normas do INMCEB',
                                        'interesse' => 'Interesse',
                                        'iniciativa' => 'Iniciativa',
                                        'relacionamento_gestor' => 'Relacionamento com o Gestor',
                                        'organizacao' => 'Organização',
                                        'senso_responsabilidade' => 'Senso de Responsabilidade',
                                        'planejamento_trabalho' => 'Planejamento do Trabalho',
                                        'lideranca' => 'Liderança',
                                    ];
                                @endphp
                                @foreach($fatores as $key => $label)
                                <tr>
                                    <td class="border border-gray-300 px-4 py-2 text-center">{{ $loop->iteration }}</td>
                                    <td class="border border-gray-300 px-4 py-2">{{ $label }}</td>
                                    <td class="border border-gray-300 px-4 py-2 text-center font-bold">
                                        {{ $acompanhamento->$key ?? '-' }}
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <!-- Parecer do Supervisor -->
                    <div class="mb-6 p-4 bg-gray-50 rounded-lg">
                        <h3 class="font-bold mb-4">PARECER DO SUPERVISOR:</h3>
                        
                        <div class="space-y-2 mb-4">
                            @if($acompanhamento->prorrogacao_experiencia)
                                <div>
                                    <strong>Prorrogação da experiência no mesmo cargo:</strong> 
                                    {{ $acompanhamento->prorrogacao_sim ? 'Sim' : 'Não' }}
                                </div>
                            @endif
                            
                            @if($acompanhamento->admissao_definitiva)
                                <div>
                                    <strong>Admissão Definitiva:</strong> Sim
                                </div>
                            @endif
                            
                            @if($acompanhamento->desligamento)
                                <div>
                                    <strong>Desligamento do colaborador:</strong> Sim
                                </div>
                            @endif
                        </div>

                        @if($acompanhamento->justificativa)
                        <div>
                            <strong>Justificativa:</strong>
                            <p class="mt-2 p-3 bg-white rounded border border-gray-300">{{ $acompanhamento->justificativa }}</p>
                        </div>
                        @endif
                    </div>

                    <!-- Informações do Sistema -->
                    <div class="mt-6 p-4 bg-blue-50 rounded-lg text-sm">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <strong>Gestor:</strong> {{ $acompanhamento->gestor->name ?? 'N/A' }}
                            </div>
                            @if($acompanhamento->solicitante)
                            <div>
                                <strong>Solicitante:</strong> {{ $acompanhamento->solicitante->name }}
                            </div>
                            @endif
                            <div>
                                <strong>Status:</strong> 
                                <span class="px-2 py-1 rounded text-xs
                                    {{ $acompanhamento->status == 'pendente' ? 'bg-yellow-100 text-yellow-800' : '' }}
                                    {{ $acompanhamento->status == 'preenchido' ? 'bg-blue-100 text-blue-800' : '' }}
                                    {{ $acompanhamento->status == 'enviado' ? 'bg-green-100 text-green-800' : '' }}
                                    {{ $acompanhamento->status == 'finalizado' ? 'bg-gray-100 text-gray-800' : '' }}
                                ">
                                    {{ ucfirst($acompanhamento->status) }}
                                </span>
                            </div>
                            <div>
                                <strong>Criado em:</strong> {{ $acompanhamento->created_at->format('d/m/Y H:i') }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

