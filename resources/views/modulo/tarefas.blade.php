<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Módulo de Tarefas') }}
            </h2>
            <a href="{{ route('home.colaborador') }}" class="text-sm text-gray-600 hover:text-gray-900">
                ← Voltar para Home
            </a>
        </div>
    </x-slot>

    @livewire('modulo-tarefas')
</x-app-layout>

