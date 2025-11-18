<x-app-layout>
    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <h2 class="text-2xl font-bold mb-6">Criar Nova Tarefa - Acompanhamento de Experiência</h2>
                    <p class="text-gray-600 mb-6">Preencha os dados básicos do colaborador e da tarefa. Após salvar, o formulário completo será disponibilizado para o gestor designado.</p>
                    
                    <form method="POST" action="{{ route('acompanhamento-experiencia.store-inicial') }}">
                        @csrf

                        <!-- Dados do Colaborador -->
                        <div class="mb-8">
                            <h3 class="text-xl font-semibold mb-4 pb-2 border-b">Dados do Colaborador</h3>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <x-input-label for="nome_colaborador" :value="__('Nome do Colaborador')" />
                                    <x-text-input id="nome_colaborador" class="block mt-1 w-full" type="text" name="nome_colaborador" :value="old('nome_colaborador')" required autofocus />
                                    <x-input-error :messages="$errors->get('nome_colaborador')" class="mt-2" />
                                </div>

                                <div>
                                    <x-input-label for="setor" :value="__('Setor')" />
                                    <x-text-input id="setor" class="block mt-1 w-full" type="text" name="setor" :value="old('setor')" required />
                                    <x-input-error :messages="$errors->get('setor')" class="mt-2" />
                                </div>

                                <div>
                                    <x-input-label for="cargo" :value="__('Cargo')" />
                                    <x-text-input id="cargo" class="block mt-1 w-full" type="text" name="cargo" :value="old('cargo')" required />
                                    <x-input-error :messages="$errors->get('cargo')" class="mt-2" />
                                </div>

                                <div>
                                    <x-input-label for="data_admissao" :value="__('Data de Admissão')" />
                                    <x-text-input id="data_admissao" class="block mt-1 w-full" type="date" name="data_admissao" :value="old('data_admissao')" required />
                                    <x-input-error :messages="$errors->get('data_admissao')" class="mt-2" />
                                </div>

                                <div>
                                    <x-input-label for="horario_trabalho" :value="__('Horário de Trabalho')" />
                                    <x-text-input id="horario_trabalho" class="block mt-1 w-full" type="text" name="horario_trabalho" :value="old('horario_trabalho')" placeholder="Ex: 07:00/17:00" required />
                                    <x-input-error :messages="$errors->get('horario_trabalho')" class="mt-2" />
                                </div>

                                <div>
                                    <x-input-label for="chefia_imediata" :value="__('Chefia Imediata')" />
                                    <x-text-input id="chefia_imediata" class="block mt-1 w-full" type="text" name="chefia_imediata" :value="old('chefia_imediata')" />
                                    <x-input-error :messages="$errors->get('chefia_imediata')" class="mt-2" />
                                </div>

                                <div>
                                    <x-input-label for="data_termino_experiencia" :value="__('Data de Término da Experiência')" />
                                    <x-text-input id="data_termino_experiencia" class="block mt-1 w-full" type="date" name="data_termino_experiencia" :value="old('data_termino_experiencia')" required />
                                    <x-input-error :messages="$errors->get('data_termino_experiencia')" class="mt-2" />
                                </div>
                            </div>
                            
                            <div class="mt-4 p-3 bg-blue-50 rounded-lg">
                                <p class="text-sm text-gray-700">
                                    <strong>Prazo de Devolução:</strong> O formulário deverá ser devolvido ao RH em até 
                                    <strong id="prazo_devolucao" class="text-red-600">2 dias úteis</strong> após o término da experiência.
                                </p>
                            </div>
                        </div>

                        <!-- Dados da Tarefa -->
                        <div class="mb-8">
                            <h3 class="text-xl font-semibold mb-4 pb-2 border-b">Dados da Tarefa</h3>
                            
                            <div class="mb-4">
                                <x-input-label for="descricao" :value="__('Descrição')" />
                                <textarea id="descricao" name="descricao" rows="4" class="block mt-1 w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" required>{{ old('descricao') }}</textarea>
                                <x-input-error :messages="$errors->get('descricao')" class="mt-2" />
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                                <div>
                                    <x-input-label for="prioridade" :value="__('Prioridade')" />
                                    <select id="prioridade" name="prioridade" class="block mt-1 w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" required>
                                        <option value="">Selecione a prioridade</option>
                                        <option value="baixa" {{ old('prioridade') == 'baixa' ? 'selected' : '' }}>Baixa</option>
                                        <option value="media" {{ old('prioridade') == 'media' ? 'selected' : '' }}>Média</option>
                                        <option value="alta" {{ old('prioridade') == 'alta' ? 'selected' : '' }}>Alta</option>
                                        <option value="urgente" {{ old('prioridade') == 'urgente' ? 'selected' : '' }}>Urgente</option>
                                    </select>
                                    <x-input-error :messages="$errors->get('prioridade')" class="mt-2" />
                                </div>

                                <div>
                                    <x-input-label for="data_vencimento" :value="__('Data de Vencimento')" />
                                    <x-text-input id="data_vencimento" class="block mt-1 w-full" type="date" name="data_vencimento" :value="old('data_vencimento')" required />
                                    <x-input-error :messages="$errors->get('data_vencimento')" class="mt-2" />
                                </div>
                            </div>

                            <div class="mb-4">
                                <x-input-label for="designar_para_id" :value="__('Designar para')" />
                                <select id="designar_para_id" name="designar_para_id" class="block mt-1 w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" required>
                                    <option value="">Selecione o gestor</option>
                                    @php
                                        $gestores = \App\Models\User::where('role', 'gestor')->orWhere('role', 'rh')->get();
                                    @endphp
                                    @foreach($gestores as $gestor)
                                        <option value="{{ $gestor->id }}" {{ old('designar_para_id') == $gestor->id ? 'selected' : '' }}>
                                            {{ $gestor->name }} ({{ ucfirst($gestor->role) }})
                                        </option>
                                    @endforeach
                                </select>
                                <x-input-error :messages="$errors->get('designar_para_id')" class="mt-2" />
                            </div>

                            <div>
                                <x-input-label for="observacao" :value="__('Observação')" />
                                <textarea id="observacao" name="observacao" rows="3" class="block mt-1 w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">{{ old('observacao') }}</textarea>
                                <x-input-error :messages="$errors->get('observacao')" class="mt-2" />
                            </div>
                        </div>

                        <!-- Botões -->
                        <div class="flex items-center justify-end space-x-4">
                            <a href="{{ route('acompanhamento-experiencia.index') }}" class="px-4 py-2 bg-gray-500 text-white rounded-md hover:bg-gray-600">
                                Cancelar
                            </a>
                            <button type="submit" class="px-4 py-2 bg-blue-500 text-white rounded-md hover:bg-blue-600">
                                Salvar e Continuar
                            </button>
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

        // Atualizar prazo quando a data de término mudar
        document.getElementById('data_termino_experiencia')?.addEventListener('change', function(e) {
            if (e.target.value) {
                const dataTermino = new Date(e.target.value);
                const dataDevolucao = calcularDiasUteis(dataTermino, 2);
                const prazoTexto = dataDevolucao.toLocaleDateString('pt-BR');
                document.getElementById('prazo_devolucao').textContent = `2 dias úteis (até ${prazoTexto})`;
            }
        });
    </script>
</x-app-layout>
