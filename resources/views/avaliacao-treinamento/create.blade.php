<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Avaliação de Treinamento') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="mb-6">
                        <h3 class="text-2xl font-bold mb-2">ATIVIDADE DE TREINAMENTO</h3>
                        <h4 class="text-xl font-semibold mb-4">AVALIAÇÃO DE REAÇÃO</h4>
                        <p class="text-gray-600 mb-6">
                            Solicitamos a sua colaboração nesta avaliação, muito importante para o planejamento didático e para aperfeiçoamento do treinamento.
                        </p>
                    </div>

                    <form method="POST" action="{{ route('avaliacao-treinamento.store') }}">
                        @csrf
                        
                        <input type="hidden" name="integracao_id" value="{{ $integracao->id }}">
                        <input type="hidden" name="gestor_avaliado_id" value="{{ $gestor->id }}">
                        <input type="hidden" name="etapa_id" value="{{ $etapa->id ?? '' }}">

                        <!-- Informações do Treinamento -->
                        <div class="mb-8 p-4 bg-gray-50 rounded-lg">
                            <h3 class="text-lg font-semibold mb-4">Informações do Treinamento</h3>
                            
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                <div>
                                    <x-input-label for="atividade_curso" :value="__('Atividade/Curso')" />
                                    <x-text-input id="atividade_curso" class="block mt-1 w-full" type="text" name="atividade_curso" :value="old('atividade_curso', $etapa->etapa_nome ?? 'Treinamento de Integração')" required />
                                    <x-input-error :messages="$errors->get('atividade_curso')" class="mt-2" />
                                </div>

                                <div>
                                    <x-input-label for="periodo" :value="__('Período')" />
                                    <x-text-input id="periodo" class="block mt-1 w-full" type="text" name="periodo" :value="old('periodo')" placeholder="Ex: 18/11/2025" />
                                    <x-input-error :messages="$errors->get('periodo')" class="mt-2" />
                                </div>

                                <div>
                                    <x-input-label for="carga_horaria" :value="__('Carga Horária')" />
                                    <x-text-input id="carga_horaria" class="block mt-1 w-full" type="text" name="carga_horaria" :value="old('carga_horaria')" placeholder="Ex: 2h" />
                                    <x-input-error :messages="$errors->get('carga_horaria')" class="mt-2" />
                                </div>
                            </div>

                            <div class="mt-4 p-3 bg-blue-50 rounded">
                                <p class="text-sm text-gray-700">
                                    <strong>Gestor/Instrutor:</strong> {{ $gestor->name }}<br>
                                    <strong>Colaborador:</strong> {{ $integracao->nome_colaborador }}<br>
                                    @if($etapa)
                                        <strong>Etapa:</strong> {{ $etapa->etapa_nome }}
                                    @endif
                                </p>
                            </div>
                        </div>

                        <!-- Legenda -->
                        <div class="mb-6 p-4 bg-gray-50 rounded-lg">
                            <p class="mb-3 text-sm text-gray-700">
                                Marque com um "X" ao lado de cada item descrito, sob o número que mais se aproxima de seu julgamento, de acordo com a seguinte legenda:
                            </p>
                            <div class="flex justify-around text-sm font-semibold">
                                <span>1 - Excelente</span>
                                <span>2 - Bom</span>
                                <span>3 - Regular</span>
                                <span>4 - Ruim</span>
                                <span>5 - Péssimo</span>
                            </div>
                        </div>

                        <!-- Seção 1: Conteúdo/Programa -->
                        <div class="mb-8">
                            <h3 class="text-lg font-bold mb-4">1. Conteúdo / Programa</h3>
                            
                            <div class="overflow-x-auto">
                                <table class="min-w-full border border-gray-300">
                                    <thead class="bg-gray-100">
                                        <tr>
                                            <th class="border border-gray-300 px-4 py-2 text-left">Critério</th>
                                            <th class="border border-gray-300 px-4 py-2 text-center">1</th>
                                            <th class="border border-gray-300 px-4 py-2 text-center">2</th>
                                            <th class="border border-gray-300 px-4 py-2 text-center">3</th>
                                            <th class="border border-gray-300 px-4 py-2 text-center">4</th>
                                            <th class="border border-gray-300 px-4 py-2 text-center">5</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td class="border border-gray-300 px-4 py-2">a) Adequação do conteúdo do programa</td>
                                            @for($i = 1; $i <= 5; $i++)
                                            <td class="border border-gray-300 px-4 py-2 text-center">
                                                <input type="radio" name="adequacao_conteudo" value="{{ $i }}" {{ old('adequacao_conteudo') == $i ? 'checked' : '' }} required>
                                            </td>
                                            @endfor
                                        </tr>
                                        <tr>
                                            <td class="border border-gray-300 px-4 py-2">b) Aplicabilidade do conteúdo à realidade profissional</td>
                                            @for($i = 1; $i <= 5; $i++)
                                            <td class="border border-gray-300 px-4 py-2 text-center">
                                                <input type="radio" name="aplicabilidade_conteudo" value="{{ $i }}" {{ old('aplicabilidade_conteudo') == $i ? 'checked' : '' }} required>
                                            </td>
                                            @endfor
                                        </tr>
                                        <tr>
                                            <td class="border border-gray-300 px-4 py-2">c) Equilíbrio entre teoria e prática</td>
                                            @for($i = 1; $i <= 5; $i++)
                                            <td class="border border-gray-300 px-4 py-2 text-center">
                                                <input type="radio" name="equilibrio_teoria_pratica" value="{{ $i }}" {{ old('equilibrio_teoria_pratica') == $i ? 'checked' : '' }} required>
                                            </td>
                                            @endfor
                                        </tr>
                                        <tr>
                                            <td class="border border-gray-300 px-4 py-2">d) Nível de obtenção de novos conhecimentos</td>
                                            @for($i = 1; $i <= 5; $i++)
                                            <td class="border border-gray-300 px-4 py-2 text-center">
                                                <input type="radio" name="nivel_conhecimentos" value="{{ $i }}" {{ old('nivel_conhecimentos') == $i ? 'checked' : '' }} required>
                                            </td>
                                            @endfor
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <!-- Seção 2: Atuação do Instrutor -->
                        <div class="mb-8">
                            <h3 class="text-lg font-bold mb-4">2. Atuação do Instrutor / Palestrante</h3>
                            
                            <div class="overflow-x-auto">
                                <table class="min-w-full border border-gray-300">
                                    <thead class="bg-gray-100">
                                        <tr>
                                            <th class="border border-gray-300 px-4 py-2 text-left">Critério</th>
                                            <th class="border border-gray-300 px-4 py-2 text-center">1</th>
                                            <th class="border border-gray-300 px-4 py-2 text-center">2</th>
                                            <th class="border border-gray-300 px-4 py-2 text-center">3</th>
                                            <th class="border border-gray-300 px-4 py-2 text-center">4</th>
                                            <th class="border border-gray-300 px-4 py-2 text-center">5</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td class="border border-gray-300 px-4 py-2">a) Conhecimentos do assunto tratado</td>
                                            @for($i = 1; $i <= 5; $i++)
                                            <td class="border border-gray-300 px-4 py-2 text-center">
                                                <input type="radio" name="conhecimento_assunto" value="{{ $i }}" {{ old('conhecimento_assunto') == $i ? 'checked' : '' }} required>
                                            </td>
                                            @endfor
                                        </tr>
                                        <tr>
                                            <td class="border border-gray-300 px-4 py-2">b) Didática utilizada</td>
                                            @for($i = 1; $i <= 5; $i++)
                                            <td class="border border-gray-300 px-4 py-2 text-center">
                                                <input type="radio" name="didatica_utilizada" value="{{ $i }}" {{ old('didatica_utilizada') == $i ? 'checked' : '' }} required>
                                            </td>
                                            @endfor
                                        </tr>
                                        <tr>
                                            <td class="border border-gray-300 px-4 py-2">c) Facilidade e objetividade na comunicação</td>
                                            @for($i = 1; $i <= 5; $i++)
                                            <td class="border border-gray-300 px-4 py-2 text-center">
                                                <input type="radio" name="comunicacao" value="{{ $i }}" {{ old('comunicacao') == $i ? 'checked' : '' }} required>
                                            </td>
                                            @endfor
                                        </tr>
                                        <tr>
                                            <td class="border border-gray-300 px-4 py-2">d) Capacidade do instrutor em esclarecer dúvidas e garantir a compreensão</td>
                                            @for($i = 1; $i <= 5; $i++)
                                            <td class="border border-gray-300 px-4 py-2 text-center">
                                                <input type="radio" name="capacidade_esclarecer_duvidas" value="{{ $i }}" {{ old('capacidade_esclarecer_duvidas') == $i ? 'checked' : '' }} required>
                                            </td>
                                            @endfor
                                        </tr>
                                        <tr>
                                            <td class="border border-gray-300 px-4 py-2">e) Apresentação de aplicações práticas dos assuntos tratados</td>
                                            @for($i = 1; $i <= 5; $i++)
                                            <td class="border border-gray-300 px-4 py-2 text-center">
                                                <input type="radio" name="apresentacao_aplicacoes_praticas" value="{{ $i }}" {{ old('apresentacao_aplicacoes_praticas') == $i ? 'checked' : '' }} required>
                                            </td>
                                            @endfor
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <!-- Observações -->
                        <div class="mb-6">
                            <x-input-label for="observacoes" :value="__('Observações Adicionais (Opcional)')" />
                            <textarea id="observacoes" name="observacoes" rows="4" class="block mt-1 w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">{{ old('observacoes') }}</textarea>
                            <x-input-error :messages="$errors->get('observacoes')" class="mt-2" />
                        </div>

                        <!-- Botões -->
                        <div class="flex items-center justify-end space-x-4">
                            <a href="{{ route('avaliacao-treinamento.index') }}" class="px-4 py-2 bg-gray-500 text-white rounded-md hover:bg-gray-600">
                                Cancelar
                            </a>
                            <x-primary-button>
                                {{ __('Salvar Avaliação') }}
                            </x-primary-button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

