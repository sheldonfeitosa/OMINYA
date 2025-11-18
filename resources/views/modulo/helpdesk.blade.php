<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Módulo HelpDesk') }}
            </h2>
            <a href="{{ route('home.colaborador') }}" class="text-sm text-gray-600 hover:text-gray-900">
                ← Voltar para Home
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="text-center py-12">
                        <div class="mb-4">
                            <div class="bg-yellow-100 rounded-lg p-6 inline-block">
                                <svg class="w-24 h-24 text-yellow-600 mx-auto" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <!-- Headset -->
                                    <path d="M12 2C8 2 5 5 5 9V11C5 12.1 5.9 13 7 13H8V11H7V9C7 6.24 9.24 4 12 4C14.76 4 17 6.24 17 9V11H16V13H17C18.1 13 19 12.1 19 11V9C19 5 16 2 12 2Z" fill="currentColor" opacity="0.15"/>
                                    <path d="M12 2C8 2 5 5 5 9V11C5 12.1 5.9 13 7 13H8V11H7V9C7 6.24 9.24 4 12 4C14.76 4 17 6.24 17 9V11H16V13H17C18.1 13 19 12.1 19 11V9C19 5 16 2 12 2Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" fill="none"/>
                                    <circle cx="6.5" cy="12" r="2.5" stroke="currentColor" stroke-width="2" fill="none"/>
                                    <circle cx="17.5" cy="12" r="2.5" stroke="currentColor" stroke-width="2" fill="none"/>
                                    <circle cx="6.5" cy="12" r="1.5" fill="currentColor" opacity="0.3"/>
                                    <circle cx="17.5" cy="12" r="1.5" fill="currentColor" opacity="0.3"/>
                                    <!-- Microfone -->
                                    <path d="M19 14H17.5V17C17.5 18.1 16.6 19 15.5 19H13V17H15.5V14H17.5V12H19C20.1 12 21 12.9 21 14V16C21 17.1 20.1 18 19 18Z" fill="currentColor" opacity="0.2"/>
                                    <path d="M19 14H17.5V17C17.5 18.1 16.6 19 15.5 19H13V17H15.5V14H17.5V12H19C20.1 12 21 12.9 21 14V16C21 17.1 20.1 18 19 18Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" fill="none"/>
                                    <!-- Balão de fala -->
                                    <path d="M6 18C4.9 18 4 18.9 4 20V22C4 22.55 4.45 23 5 23H10V20C10 18.9 9.1 18 8 18H6Z" fill="currentColor" opacity="0.15"/>
                                    <path d="M6 18C4.9 18 4 18.9 4 20V22C4 22.55 4.45 23 5 23H10V20C10 18.9 9.1 18 8 18H6Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" fill="none"/>
                                    <circle cx="7.5" cy="20.5" r="0.8" fill="currentColor"/>
                                    <circle cx="9.5" cy="20.5" r="0.8" fill="currentColor"/>
                                    <circle cx="11.5" cy="20.5" r="0.8" fill="currentColor"/>
                                </svg>
                            </div>
                        </div>
                        <h3 class="text-2xl font-semibold text-gray-900 mb-2">Módulo HelpDesk</h3>
                        <p class="text-gray-600 mb-4">Suporte Técnico, Chamados e Tickets, Base do Conhecimento</p>
                        <div class="max-w-2xl mx-auto mt-8">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-left">
                                <div class="p-4 bg-gray-50 rounded-lg">
                                    <h4 class="font-semibold text-gray-900 mb-2">Funcionalidades:</h4>
                                    <ul class="space-y-2 text-sm text-gray-600">
                                        <li class="flex items-center">
                                            <svg class="w-4 h-4 text-green-500 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                                            </svg>
                                            Suporte Técnico
                                        </li>
                                        <li class="flex items-center">
                                            <svg class="w-4 h-4 text-green-500 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                                            </svg>
                                            Chamados e Tickets
                                        </li>
                                        <li class="flex items-center">
                                            <svg class="w-4 h-4 text-green-500 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                                            </svg>
                                            Base do Conhecimento
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <p class="text-gray-500 mt-8">Este módulo está em desenvolvimento e estará disponível em breve.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

