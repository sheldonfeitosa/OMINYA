<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard - RH') }}
        </h2>
    </x-slot>

    @livewire('dashboard-rh')
</x-app-layout>

