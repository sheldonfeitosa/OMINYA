<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard - Gestor') }}
        </h2>
    </x-slot>

    @livewire('dashboard-gestor')
</x-app-layout>

