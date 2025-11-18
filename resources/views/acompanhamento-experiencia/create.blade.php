<x-app-layout>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <h2 class="text-2xl font-bold mb-6">Acompanhamento no Período de Experiência</h2>
                    
                    <form method="POST" action="{{ $acompanhamento ? route('acompanhamento-experiencia.update', $acompanhamento->id) : route('acompanhamento-experiencia.store') }}">
                        @csrf
                        @if($acompanhamento)
                            @method('PUT')
                            <input type="hidden" name="acompanhamento_id" value="{{ $acompanhamento->id }}">
                        @endif

                        @if(session('success'))
                            <div class="mb-4 p-4 bg-green-100 text-green-700 rounded-md">
                                {{ session('success') }}
                            </div>
                        @endif

                        <!-- Informações da Tarefa -->
                        <div class="mb-6 p-4 bg-blue-50 rounded-lg">
                            <h3 class="font-bold mb-2">Informações da Tarefa</h3>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
                                <div><strong>Descrição:</strong> {{ $acompanhamento->descricao }}</div>
                                <div><strong>Prioridade:</strong> <span class="px-2 py-1 rounded text-xs
                                    {{ $acompanhamento->prioridade == 'urgente' ? 'bg-red-100 text-red-800' : '' }}
                                    {{ $acompanhamento->prioridade == 'alta' ? 'bg-orange-100 text-orange-800' : '' }}
                                    {{ $acompanhamento->prioridade == 'media' ? 'bg-yellow-100 text-yellow-800' : '' }}
                                    {{ $acompanhamento->prioridade == 'baixa' ? 'bg-green-100 text-green-800' : '' }}
                                ">{{ ucfirst($acompanhamento->prioridade) }}</span></div>
                                <div><strong>Data de Vencimento:</strong> {{ $acompanhamento->data_vencimento->format('d/m/Y') }}</div>
                                <div><strong>Designado para:</strong> {{ $acompanhamento->designarPara->name ?? 'N/A' }}</div>
                                @if($acompanhamento->observacao)
                                <div class="md:col-span-2"><strong>Observação:</strong> {{ $acompanhamento->observacao }}</div>
                                @endif
                            </div>
                        </div>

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
                                <x-input-label for="nome_colaborador" :value="__('Nome do Colaborador')" />
                                <x-text-input id="nome_colaborador" class="block mt-1 w-full" type="text" name="nome_colaborador" :value="old('nome_colaborador', $acompanhamento->nome_colaborador ?? '')" required />
                                <x-input-error :messages="$errors->get('nome_colaborador')" class="mt-2" />
                            </div>

                            <div>
                                <x-input-label for="setor" :value="__('Setor')" />
                                <x-text-input id="setor" class="block mt-1 w-full" type="text" name="setor" :value="old('setor', $acompanhamento->setor ?? '')" required />
                                <x-input-error :messages="$errors->get('setor')" class="mt-2" />
                            </div>

                            <div>
                                <x-input-label for="cargo" :value="__('Cargo')" />
                                <x-text-input id="cargo" class="block mt-1 w-full" type="text" name="cargo" :value="old('cargo', $acompanhamento->cargo ?? '')" required />
                                <x-input-error :messages="$errors->get('cargo')" class="mt-2" />
                            </div>

                            <div>
                                <x-input-label for="data_admissao" :value="__('Data de Admissão')" />
                                <x-text-input id="data_admissao" class="block mt-1 w-full" type="date" name="data_admissao" :value="old('data_admissao', $acompanhamento->data_admissao ? $acompanhamento->data_admissao->format('Y-m-d') : '')" required />
                                <x-input-error :messages="$errors->get('data_admissao')" class="mt-2" />
                            </div>

                            <div>
                                <x-input-label for="horario_trabalho" :value="__('Horário de Trabalho')" />
                                <x-text-input id="horario_trabalho" class="block mt-1 w-full" type="text" name="horario_trabalho" :value="old('horario_trabalho', $acompanhamento->horario_trabalho ?? '')" placeholder="Ex: 07:00/17:00" required />
                                <x-input-error :messages="$errors->get('horario_trabalho')" class="mt-2" />
                            </div>

                            <div>
                                <x-input-label for="chefia_imediata" :value="__('Chefia Imediata')" />
                                <x-text-input id="chefia_imediata" class="block mt-1 w-full" type="text" name="chefia_imediata" :value="old('chefia_imediata', $acompanhamento->chefia_imediata ?? '')" />
                                <x-input-error :messages="$errors->get('chefia_imediata')" class="mt-2" />
                            </div>

                            <div>
                                <x-input-label for="data_termino_experiencia" :value="__('Data de Término da Experiência')" />
                                <x-text-input id="data_termino_experiencia" class="block mt-1 w-full" type="date" name="data_termino_experiencia" :value="old('data_termino_experiencia', $acompanhamento->data_termino_experiencia ? $acompanhamento->data_termino_experiencia->format('Y-m-d') : '')" required />
                                <x-input-error :messages="$errors->get('data_termino_experiencia')" class="mt-2" />
                            </div>

                            <div>
                                <x-input-label for="data_devolucao_rh" :value="__('Data de Devolução ao RH (2 dias úteis)')" />
                                <x-text-input id="data_devolucao_rh" class="block mt-1 w-full" type="date" name="data_devolucao_rh" :value="old('data_devolucao_rh', $acompanhamento->data_devolucao_rh ? $acompanhamento->data_devolucao_rh->format('Y-m-d') : '')" readonly />
                                <p class="mt-1 text-sm text-gray-500">Calculada automaticamente: 2 dias úteis após o término da experiência</p>
                                <x-input-error :messages="$errors->get('data_devolucao_rh')" class="mt-2" />
                            </div>
                        </div>

                        <!-- Texto Explicativo -->
                        <div class="mb-6 p-4 bg-blue-50 rounded-lg text-sm">
                            <p class="mb-2">
                                Comunico que o período de experiência do colaborador acima identificado termina em 
                                <strong id="data_termino_texto">{{ $acompanhamento->data_termino_experiencia ? $acompanhamento->data_termino_experiencia->format('d/m/Y') : '' }}</strong>, 
                                devendo o gestor imediato avaliar seu desempenho conforme os fatores abaixo, devolvendo em seguida ao Recursos Humanos até o dia 
                                <strong id="data_devolucao_texto" class="text-red-600">
                                    @if($acompanhamento->data_devolucao_rh)
                                        {{ $acompanhamento->data_devolucao_rh->format('d/m/Y') }}
                                    @else
                                        @php
                                            // Calcular 2 dias úteis a partir da data de término
                                            $dataTermino = $acompanhamento->data_termino_experiencia ? \Carbon\Carbon::parse($acompanhamento->data_termino_experiencia) : \Carbon\Carbon::now();
                                            $diasAdicionados = 0;
                                            $dataCalculada = $dataTermino->copy();
                                            
                                            while ($diasAdicionados < 2) {
                                                $dataCalculada->addDay();
                                                if ($dataCalculada->dayOfWeek !== 6 && $dataCalculada->dayOfWeek !== 0) {
                                                    $diasAdicionados++;
                                                }
                                            }
                                        @endphp
                                        {{ $dataCalculada->format('d/m/Y') }}
                                    @endif
                                </strong> 
                                (prazo de 2 dias úteis) a fim de que possamos adotar as providências que se fizerem necessárias.
                            </p>
                            <p>
                                Os itens a seguir relacionados abrangem os principais fatores de avaliação para todos os cargos existentes no INMCEB, devendo o gestor imediato avaliar somente aqueles que traduzem o desempenho do colaborador no exercício de suas funções.
                            </p>
                        </div>

                        <!-- Conceitos -->
                        <div class="mb-6 p-4 bg-gray-50 rounded-lg">
                            <h3 class="font-bold mb-3">CONCEITOS:</h3>
                            <div class="grid grid-cols-1 md:grid-cols-4 gap-4 text-sm">
                                <div>
                                    <strong>O (Ótimo):</strong> Apresenta resultado eficaz, sendo a produtividade e qualidade do trabalho acima do esperado.
                                </div>
                                <div>
                                    <strong>B (Bom):</strong> Apresenta resultado eficaz.
                                </div>
                                <div>
                                    <strong>R (Regular):</strong> Algumas vezes atende o resultado esperado e em outras deixa a desejar.
                                </div>
                                <div>
                                    <strong>I (Insatisfatório):</strong> Apresenta sérias falhas na maioria das vezes.
                                </div>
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
                                        <td class="border border-gray-300 px-4 py-2">
                                            <select name="{{ $key }}" class="w-full border-gray-300 rounded-md">
                                                <option value="">-</option>
                                                <option value="O" {{ old($key, $acompanhamento->$key ?? '') == 'O' ? 'selected' : '' }}>O</option>
                                                <option value="B" {{ old($key, $acompanhamento->$key ?? '') == 'B' ? 'selected' : '' }}>B</option>
                                                <option value="R" {{ old($key, $acompanhamento->$key ?? '') == 'R' ? 'selected' : '' }}>R</option>
                                                <option value="I" {{ old($key, $acompanhamento->$key ?? '') == 'I' ? 'selected' : '' }}>I</option>
                                            </select>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <!-- Parecer do Supervisor -->
                        <div class="mb-6 p-4 bg-gray-50 rounded-lg">
                            <h3 class="font-bold mb-4">PARECER DO SUPERVISOR:</h3>
                            
                            <div class="space-y-4">
                                <div class="flex items-center space-x-4">
                                    <input type="checkbox" id="prorrogacao_experiencia" name="prorrogacao_experiencia" value="1" {{ old('prorrogacao_experiencia', $acompanhamento->prorrogacao_experiencia ?? false) ? 'checked' : '' }} class="rounded border-gray-300">
                                    <label for="prorrogacao_experiencia">Prorrogação da experiência no mesmo cargo:</label>
                                    <div class="flex items-center space-x-4 ml-4">
                                        <label class="flex items-center">
                                            <input type="radio" name="prorrogacao_sim" value="1" {{ old('prorrogacao_sim', $acompanhamento->prorrogacao_sim ?? false) ? 'checked' : '' }} class="ml-2 rounded border-gray-300">
                                            <span class="ml-1">Sim</span>
                                        </label>
                                        <label class="flex items-center">
                                            <input type="radio" name="prorrogacao_sim" value="0" {{ old('prorrogacao_sim', $acompanhamento->prorrogacao_sim ?? false) === false && $acompanhamento ? 'checked' : '' }} class="ml-2 rounded border-gray-300">
                                            <span class="ml-1">Não</span>
                                        </label>
                                    </div>
                                </div>

                                <div class="flex items-center space-x-4">
                                    <input type="checkbox" id="admissao_definitiva" name="admissao_definitiva" value="1" {{ old('admissao_definitiva', $acompanhamento->admissao_definitiva ?? false) ? 'checked' : '' }} class="rounded border-gray-300">
                                    <label for="admissao_definitiva">Admissão Definitiva</label>
                                </div>

                                <div class="flex items-center space-x-4">
                                    <input type="checkbox" id="desligamento" name="desligamento" value="1" {{ old('desligamento', $acompanhamento->desligamento ?? false) ? 'checked' : '' }} class="rounded border-gray-300">
                                    <label for="desligamento">Desligamento do colaborador</label>
                                </div>
                            </div>

                            <div class="mt-4">
                                <x-input-label for="justificativa" :value="__('Justificativa')" />
                                <textarea id="justificativa" name="justificativa" rows="5" class="block mt-1 w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">{{ old('justificativa', $acompanhamento->justificativa ?? '') }}</textarea>
                                <x-input-error :messages="$errors->get('justificativa')" class="mt-2" />
                            </div>
                        </div>

                        <!-- Botões -->
                        <div class="flex items-center justify-end space-x-4">
                            <a href="{{ route('acompanhamento-experiencia.index') }}" class="px-4 py-2 bg-gray-500 text-white rounded-md hover:bg-gray-600">
                                Cancelar
                            </a>
                            <button type="submit" name="salvar" class="px-4 py-2 bg-blue-500 text-white rounded-md hover:bg-blue-600">
                                Salvar
                            </button>
                            @if($acompanhamento && $acompanhamento->solicitante_id)
                            <button type="submit" name="enviar" value="1" class="px-4 py-2 bg-green-500 text-white rounded-md hover:bg-green-600">
                                Enviar ao Solicitante
                            </button>
                            @endif
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Função para calcular 2 dias úteis
        function calcularDiasUteis(data, dias = 2) {
            const dataAtual = new Date(data);
            let diasAdicionados = 0;
            
            while (diasAdicionados < dias) {
                dataAtual.setDate(dataAtual.getDate() + 1);
                const diaSemana = dataAtual.getDay();
                // Se não for sábado (6) nem domingo (0), conta como dia útil
                if (diaSemana !== 6 && diaSemana !== 0) {
                    diasAdicionados++;
                }
            }
            
            return dataAtual;
        }

        // Atualizar datas no texto explicativo quando os campos mudarem
        document.getElementById('data_termino_experiencia')?.addEventListener('change', function(e) {
            const date = new Date(e.target.value);
            document.getElementById('data_termino_texto').textContent = date.toLocaleDateString('pt-BR');
            
            // Calcular e atualizar data de devolução (2 dias úteis)
            const dataDevolucao = calcularDiasUteis(date, 2);
            document.getElementById('data_devolucao_texto').textContent = dataDevolucao.toLocaleDateString('pt-BR');
            
            // Atualizar campo de data (formato YYYY-MM-DD)
            const ano = dataDevolucao.getFullYear();
            const mes = String(dataDevolucao.getMonth() + 1).padStart(2, '0');
            const dia = String(dataDevolucao.getDate()).padStart(2, '0');
            document.getElementById('data_devolucao_rh').value = `${ano}-${mes}-${dia}`;
        });
    </script>
</x-app-layout>

