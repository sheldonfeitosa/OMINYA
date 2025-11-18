<x-app-layout>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="flex justify-between items-center mb-6">
                        <h2 class="text-2xl font-bold">Checklist de Integração</h2>
                        <div class="space-x-2">
                            <a href="{{ route('integracao-colaborador.index') }}" class="px-4 py-2 bg-gray-500 text-white rounded-md hover:bg-gray-600">
                                Voltar
                            </a>
                        </div>
                    </div>

                    @if(session('success'))
                        <div class="mb-4 p-4 bg-green-100 text-green-700 rounded-md">
                            {{ session('success') }}
                        </div>
                    @endif

                    @if($errors->any())
                        <div class="mb-4 p-4 bg-red-100 text-red-700 rounded-md">
                            <ul>
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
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

                    <!-- Dados do Colaborador -->
                    <div class="mb-6 p-4 bg-blue-50 rounded-lg">
                        <h3 class="font-bold mb-4">Dados do Colaborador</h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
                            <div><strong>Nome do Colaborador(a):</strong> {{ $integracao->nome_colaborador }}</div>
                            <div><strong>Cargo:</strong> {{ $integracao->cargo }}</div>
                            <div><strong>Setor de Lotação:</strong> {{ $integracao->setor_lotacao }}</div>
                            <div><strong>Data da Integração:</strong> {{ $integracao->data_integracao->format('d/m/Y') }}</div>
                            <div><strong>Turno:</strong> 
                                @if($integracao->turno == '12/36h')
                                    ☑ 12/36h ☐ Horário comercial 8h
                                @else
                                    ☐ 12/36h ☑ Horário comercial 8h
                                @endif
                            </div>
                            <div><strong>Status:</strong> 
                                <span class="px-2 py-1 rounded text-xs
                                    {{ $integracao->status == 'pendente' ? 'bg-yellow-100 text-yellow-800' : '' }}
                                    {{ $integracao->status == 'em_andamento' ? 'bg-blue-100 text-blue-800' : '' }}
                                    {{ $integracao->status == 'concluida' ? 'bg-green-100 text-green-800' : '' }}
                                ">
                                    {{ ucfirst(str_replace('_', ' ', $integracao->status)) }}
                                </span>
                            </div>
                        </div>
                    </div>

                    <!-- Checklist de Etapas -->
                    <div class="mb-6">
                        <h3 class="text-xl font-bold mb-4">ETAPAS DA INTEGRAÇÃO</h3>
                        
                        <div class="overflow-x-auto">
                            <table class="min-w-full border-collapse border border-gray-300">
                                <thead>
                                    <tr class="bg-gray-100">
                                        <th class="border border-gray-300 px-4 py-2 w-16">N°</th>
                                        <th class="border border-gray-300 px-4 py-2">ETAPA</th>
                                        <th class="border border-gray-300 px-4 py-2">SETOR</th>
                                        <th class="border border-gray-300 px-4 py-2 w-32">REALIZADO</th>
                                        <th class="border border-gray-300 px-4 py-2 w-40">ASSINATURA</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($integracao->etapas()->orderBy('ordem')->get() as $etapa)
                                    <tr class="{{ $etapa->realizado ? 'bg-green-50' : ($etapa->status_workflow == 'enviado' ? 'bg-yellow-50' : '') }}">
                                        <td class="border border-gray-300 px-4 py-2 text-center">{{ $etapa->ordem }}</td>
                                        <td class="border border-gray-300 px-4 py-2">
                                            {{ $etapa->etapa_nome }}
                                            @if($etapa->status_workflow == 'enviado')
                                                <span class="ml-2 text-xs text-yellow-600">📤 Enviado</span>
                                            @elseif($etapa->status_workflow == 'recebido')
                                                <span class="ml-2 text-xs text-blue-600">📥 Recebido</span>
                                            @endif
                                        </td>
                                        <td class="border border-gray-300 px-4 py-2">
                                            {{ $etapa->setor_responsavel }}
                                            @if($etapa->setor_destino)
                                                <div class="text-xs text-gray-500">→ {{ $etapa->setorDestino->name ?? '' }}</div>
                                            @endif
                                        </td>
                                        <td class="border border-gray-300 px-4 py-2 text-center">
                                            @if($etapa->realizado)
                                                <span class="text-green-600 font-bold">SIM</span>
                                            @else
                                                <span class="text-red-600 font-bold">NÃO</span>
                                            @endif
                                        </td>
                                        <td class="border border-gray-300 px-4 py-2 text-center">
                                            @if($etapa->assinatura_responsavel)
                                                <div class="space-y-1">
                                                    <span class="text-green-600 text-xs">✓ Assinado com PIN</span><br>
                                                    <span class="text-xs text-gray-500">{{ $etapa->responsavel->name ?? 'N/A' }}</span>
                                                    @if($etapa->data_realizacao)
                                                        <div class="text-xs text-gray-400">{{ $etapa->data_realizacao->format('d/m/Y H:i') }}</div>
                                                    @endif
                                                </div>
                                            @else
                                                @if($etapa->status_workflow == 'enviado' && $etapa->setor_destino_id == Auth::id())
                                                    <form action="{{ route('integracao-colaborador.etapa.receber', [$integracao->id, $etapa->id]) }}" method="POST" class="inline">
                                                        @csrf
                                                        <button type="submit" class="text-xs bg-yellow-500 hover:bg-yellow-600 text-white px-2 py-1 rounded">
                                                            Receber
                                                        </button>
                                                    </form>
                                                @else
                                                    @php
                                                        // Verificar se o usuário tem permissão para assinar
                                                        $podeAssinar = false;
                                                        if (Auth::user()->isRh()) {
                                                            $podeAssinar = true;
                                                        } elseif (Auth::user()->isGestor()) {
                                                            // Verificar se o gestor pertence ao setor responsável
                                                            if (Auth::user()->setor === $etapa->setor_responsavel) {
                                                                $podeAssinar = true;
                                                            }
                                                            // Verificar se a etapa foi enviada para este gestor
                                                            elseif ($etapa->setor_destino_id == Auth::id()) {
                                                                $podeAssinar = true;
                                                            }
                                                            // Verificar se é o gestor imediato designado
                                                            elseif ($integracao->gestor_id == Auth::id() && $etapa->setor_responsavel == 'GESTOR IMEDIATO') {
                                                                $podeAssinar = true;
                                                            }
                                                        }
                                                    @endphp
                                                    
                                                    @if($podeAssinar)
                                                        <button onclick="abrirModalAssinatura({{ $etapa->id }}, '{{ $etapa->etapa_nome }}')" 
                                                                class="text-xs bg-blue-500 hover:bg-blue-600 text-white px-2 py-1 rounded">
                                                            Assinar
                                                        </button>
                                                    @else
                                                        <span class="text-gray-400 text-xs">Pendente</span>
                                                    @endif
                                                @endif
                                            @endif
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Declaração do Colaborador -->
                    <div class="mb-6 p-4 bg-gray-50 rounded-lg">
                        <h3 class="font-bold mb-4">Declaração do Colaborador</h3>
                        
                        @if($integracao->assinatura_colaborador)
                            <div class="p-4 bg-green-50 border border-green-300 rounded">
                                <p class="mb-2"><strong>Declaração:</strong></p>
                                <p class="mb-4">{{ $integracao->declaracao_colaborador }}</p>
                                <div class="flex items-center space-x-4">
                                    <div>
                                        <strong>Status:</strong> <span class="text-green-600">✓ Assinado com PIN</span>
                                    </div>
                                    <div>
                                        <strong>Data:</strong> {{ $integracao->data_assinatura_colaborador->format('d/m/Y H:i') }}
                                    </div>
                                </div>
                            </div>
                        @else
                            @php
                                // Verificar se o usuário tem permissão para assinar como colaborador
                                $podeAssinarColaborador = false;
                                if (Auth::user()->isRh()) {
                                    $podeAssinarColaborador = true;
                                } elseif ($integracao->colaborador_id && $integracao->colaborador_id == Auth::id()) {
                                    $podeAssinarColaborador = true;
                                } elseif (!$integracao->colaborador_id && Auth::user()->isColaborador()) {
                                    // Se não há colaborador_id definido, qualquer colaborador pode assinar (caso especial)
                                    $podeAssinarColaborador = true;
                                }
                            @endphp
                            
                            @if($podeAssinarColaborador)
                            <form method="POST" action="{{ route('integracao-colaborador.assinar-colaborador', $integracao->id) }}" id="formAssinaturaColaborador">
                                @csrf
                                
                                <div class="mb-4">
                                    <label class="block text-sm font-medium text-gray-700 mb-2">
                                        Declaro ter participado de todas as etapas do processo de integração institucional e recebido as orientações necessárias para o início das minhas atividades no INMCEB.
                                    </label>
                                    <textarea name="declaracao" rows="3" class="block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" required>{{ $integracao->declaracao_colaborador ?? 'Declaro ter participado de todas as etapas do processo de integração institucional e recebido as orientações necessárias para o início das minhas atividades no INMCEB.' }}</textarea>
                                </div>

                                <div class="mb-4">
                                    <label class="block text-sm font-medium text-gray-700 mb-2">PIN do Token *</label>
                                    <input type="password" name="pin_token" id="pinTokenColaborador" class="block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" 
                                           placeholder="Digite o PIN do token" required maxlength="16" autocomplete="off">
                                    <p class="mt-1 text-xs text-gray-500">Digite o PIN do seu token A3 (letras e números) para validar a assinatura eletrônica</p>
                                    <input type="hidden" name="assinatura" value="assinado_com_pin">
                                </div>

                                <button type="submit" class="px-4 py-2 bg-green-600 text-white rounded-md hover:bg-green-700">
                                    Assinar Checklist
                                </button>
                            </form>
                            @else
                                <div class="p-4 bg-yellow-50 border border-yellow-300 rounded">
                                    <p class="text-yellow-800 text-sm">
                                        <strong>Atenção:</strong> Apenas o colaborador designado ou o RH pode assinar este checklist.
                                    </p>
                                </div>
                            @endif
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal de Assinatura para Etapas -->
    <div id="modalAssinatura" class="hidden fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50">
        <div class="relative top-20 mx-auto p-5 border w-11/12 md:w-3/4 lg:w-1/2 shadow-lg rounded-md bg-white">
            <div class="mt-3">
                <h3 class="text-lg font-bold mb-4">Assinar Etapa: <span id="modalEtapaNome"></span></h3>
                
                <form id="formAssinaturaEtapa" method="POST">
                    @csrf
                    <input type="hidden" name="realizado" value="1">
                    
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-2">PIN do Token *</label>
                        <input type="password" name="pin_token" id="pinTokenEtapa" class="block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" 
                               placeholder="Digite o PIN do token" required maxlength="16" autocomplete="off">
                        <p class="mt-1 text-xs text-gray-500">Digite o PIN do seu token A3 (letras e números) para validar a assinatura eletrônica</p>
                        <input type="hidden" name="assinatura" value="assinado_com_pin">
                    </div>

                    <div class="flex justify-end space-x-2">
                        <button type="button" onclick="fecharModal()" class="px-4 py-2 bg-gray-500 text-white rounded-md hover:bg-gray-600">
                            Cancelar
                        </button>
                        <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">
                            Assinar e Confirmar
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        let etapaAtualId = null;

        function abrirModalAssinatura(etapaId, etapaNome) {
            etapaAtualId = etapaId;
            document.getElementById('modalEtapaNome').textContent = etapaNome;
            document.getElementById('formAssinaturaEtapa').action = `/integracao-colaborador/{{ $integracao->id }}/etapa/${etapaId}/update`;
            
            // Limpar campo PIN
            document.getElementById('pinTokenEtapa').value = '';
            
            // Adicionar campo _method para PUT
            let methodInput = document.getElementById('_method');
            if (!methodInput) {
                methodInput = document.createElement('input');
                methodInput.type = 'hidden';
                methodInput.name = '_method';
                methodInput.id = '_method';
                methodInput.value = 'PUT';
                document.getElementById('formAssinaturaEtapa').appendChild(methodInput);
            }
            document.getElementById('modalAssinatura').classList.remove('hidden');
        }

        function fecharModal() {
            document.getElementById('modalAssinatura').classList.add('hidden');
            document.getElementById('pinTokenEtapa').value = '';
            etapaAtualId = null;
        }

        // Validar PIN antes de submeter (letras e números, 4-16 caracteres)
        document.getElementById('formAssinaturaColaborador')?.addEventListener('submit', function(e) {
            const pin = document.getElementById('pinTokenColaborador').value;
            if (!pin || pin.length < 4 || pin.length > 16 || !/^[a-zA-Z0-9]+$/.test(pin)) {
                e.preventDefault();
                alert('Por favor, digite um PIN válido (4 a 16 caracteres alfanuméricos - letras e números).');
                return false;
            }
        });

        document.getElementById('formAssinaturaEtapa')?.addEventListener('submit', function(e) {
            const pin = document.getElementById('pinTokenEtapa').value;
            if (!pin || pin.length < 4 || pin.length > 16 || !/^[a-zA-Z0-9]+$/.test(pin)) {
                e.preventDefault();
                alert('Por favor, digite um PIN válido (4 a 16 caracteres alfanuméricos - letras e números).');
                return false;
            }
        });

        // Permitir apenas letras e números no campo PIN
        document.getElementById('pinTokenColaborador')?.addEventListener('input', function(e) {
            this.value = this.value.replace(/[^a-zA-Z0-9]/g, '');
        });

        document.getElementById('pinTokenEtapa')?.addEventListener('input', function(e) {
            this.value = this.value.replace(/[^a-zA-Z0-9]/g, '');
        });
    </script>
</x-app-layout>

