<x-app-layout>
    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <h2 class="text-2xl font-bold mb-6">Criar Checklist de Integração</h2>
                    
                    <form method="POST" action="{{ route('integracao-colaborador.store') }}">
                        @csrf

                        <div class="mb-6">
                            <h3 class="text-xl font-semibold mb-4 pb-2 border-b">Dados do Colaborador</h3>
                            
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <x-input-label for="nome_colaborador" :value="__('Nome do Colaborador(a)')" />
                                    <x-text-input id="nome_colaborador" class="block mt-1 w-full" type="text" name="nome_colaborador" :value="old('nome_colaborador')" required autofocus />
                                    <x-input-error :messages="$errors->get('nome_colaborador')" class="mt-2" />
                                </div>

                                <div>
                                    <x-input-label for="cargo" :value="__('Cargo')" />
                                    <x-text-input id="cargo" class="block mt-1 w-full" type="text" name="cargo" :value="old('cargo')" required />
                                    <x-input-error :messages="$errors->get('cargo')" class="mt-2" />
                                </div>

                                <div>
                                    <x-input-label for="setor_lotacao" :value="__('Setor de Lotação')" />
                                    <x-text-input id="setor_lotacao" class="block mt-1 w-full" type="text" name="setor_lotacao" :value="old('setor_lotacao')" required />
                                    <x-input-error :messages="$errors->get('setor_lotacao')" class="mt-2" />
                                </div>

                                <div>
                                    <x-input-label for="data_integracao" :value="__('Data da Integração')" />
                                    <x-text-input id="data_integracao" class="block mt-1 w-full" type="date" name="data_integracao" :value="old('data_integracao', date('Y-m-d'))" required />
                                    <x-input-error :messages="$errors->get('data_integracao')" class="mt-2" />
                                </div>

                                <div>
                                    <x-input-label for="turno" :value="__('Turno')" />
                                    <div class="mt-2 space-x-4">
                                        <label class="inline-flex items-center">
                                            <input type="radio" name="turno" value="12/36h" class="form-radio" {{ old('turno') == '12/36h' ? 'checked' : '' }}>
                                            <span class="ml-2">12/36h</span>
                                        </label>
                                        <label class="inline-flex items-center">
                                            <input type="radio" name="turno" value="horario_comercial_8h" class="form-radio" {{ old('turno') == 'horario_comercial_8h' ? 'checked' : '' }}>
                                            <span class="ml-2">Horário Comercial 8h</span>
                                        </label>
                                    </div>
                                    <x-input-error :messages="$errors->get('turno')" class="mt-2" />
                                </div>

                                <div>
                                    <x-input-label for="gestor_id" :value="__('Designar para Gestor')" />
                                    <select id="gestor_id" name="gestor_id" class="block mt-1 w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" required>
                                        <option value="">Selecione o gestor</option>
                                        @foreach($gestores as $gestor)
                                            <option value="{{ $gestor->id }}" {{ old('gestor_id') == $gestor->id ? 'selected' : '' }}>
                                                {{ $gestor->name }} ({{ ucfirst($gestor->role) }})
                                            </option>
                                        @endforeach
                                    </select>
                                    <x-input-error :messages="$errors->get('gestor_id')" class="mt-2" />
                                </div>
                            </div>

                            <div class="mt-4">
                                <x-input-label for="observacoes" :value="__('Observações')" />
                                <textarea id="observacoes" name="observacoes" rows="3" class="block mt-1 w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">{{ old('observacoes') }}</textarea>
                                <x-input-error :messages="$errors->get('observacoes')" class="mt-2" />
                            </div>
                        </div>

                        <div class="flex items-center justify-end space-x-4">
                            <a href="{{ route('integracao-colaborador.index') }}" class="px-4 py-2 bg-gray-500 text-white rounded-md hover:bg-gray-600">
                                Cancelar
                            </a>
                            <button type="submit" class="px-4 py-2 bg-blue-500 text-white rounded-md hover:bg-blue-600">
                                Criar Checklist
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

