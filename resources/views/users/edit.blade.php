<x-app-layout>
    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <h2 class="text-2xl font-bold mb-6">Editar Usuário</h2>
                    
                    <form method="POST" action="{{ route('users.update', $usuario->id) }}">
                        @csrf
                        @method('PUT')

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <x-input-label for="name" :value="__('Nome')" />
                                <x-text-input id="name" class="block mt-1 w-full" type="text" name="name" :value="old('name', $usuario->name)" required autofocus />
                                <x-input-error :messages="$errors->get('name')" class="mt-2" />
                            </div>

                            <div>
                                <x-input-label for="email" :value="__('Email')" />
                                <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email', $usuario->email)" required />
                                <x-input-error :messages="$errors->get('email')" class="mt-2" />
                            </div>

                            <div>
                                <x-input-label for="role" :value="__('Perfil')" />
                                <select id="role" name="role" class="block mt-1 w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" required onchange="toggleSetorField()">
                                    <option value="">Selecione um perfil</option>
                                    <option value="colaborador" {{ old('role', $usuario->role) == 'colaborador' ? 'selected' : '' }}>Colaborador</option>
                                    <option value="gestor" {{ old('role', $usuario->role) == 'gestor' ? 'selected' : '' }}>Gestor</option>
                                    <option value="rh" {{ old('role', $usuario->role) == 'rh' ? 'selected' : '' }}>RH</option>
                                </select>
                                <x-input-error :messages="$errors->get('role')" class="mt-2" />
                            </div>

                            <div id="setor-field">
                                <x-input-label for="setor" :value="__('Setor')" />
                                <select id="setor" name="setor" class="block mt-1 w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                    <option value="">Selecione o setor</option>
                                    @foreach($setores as $key => $value)
                                        <option value="{{ $key }}" {{ old('setor', $usuario->setor) == $key ? 'selected' : '' }}>{{ $value }}</option>
                                    @endforeach
                                </select>
                                <x-input-error :messages="$errors->get('setor')" class="mt-2" />
                                <p class="mt-1 text-sm text-gray-500">Obrigatório para gestores</p>
                            </div>

                            <div>
                                <x-input-label for="password" :value="__('Nova Senha (deixe em branco para manter a atual)')" />
                                <x-text-input id="password" class="block mt-1 w-full" type="password" name="password" autocomplete="new-password" />
                                <x-input-error :messages="$errors->get('password')" class="mt-2" />
                            </div>

                            <div>
                                <x-input-label for="password_confirmation" :value="__('Confirmar Nova Senha')" />
                                <x-text-input id="password_confirmation" class="block mt-1 w-full" type="password" name="password_confirmation" autocomplete="new-password" />
                                <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
                            </div>
                        </div>

                        <div class="flex items-center justify-end space-x-4 mt-6">
                            <a href="{{ route('users.index') }}" class="px-4 py-2 bg-gray-500 text-white rounded-md hover:bg-gray-600">
                                Cancelar
                            </a>
                            <button type="submit" class="px-4 py-2 bg-blue-500 text-white rounded-md hover:bg-blue-600">
                                Atualizar Usuário
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        function toggleSetorField() {
            const role = document.getElementById('role').value;
            const setorField = document.getElementById('setor-field');
            const setorSelect = document.getElementById('setor');
            
            if (role === 'gestor') {
                setorField.style.display = 'block';
                setorSelect.setAttribute('required', 'required');
            } else {
                setorField.style.display = 'none';
                setorSelect.removeAttribute('required');
            }
        }

        // Executar ao carregar a página
        document.addEventListener('DOMContentLoaded', function() {
            toggleSetorField();
        });
    </script>
</x-app-layout>

