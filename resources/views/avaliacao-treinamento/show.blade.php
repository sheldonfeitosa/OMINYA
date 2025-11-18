<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Visualizar Avaliação de Treinamento') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="mb-6">
                        <h3 class="text-2xl font-bold mb-2">ATIVIDADE DE TREINAMENTO</h3>
                        <h4 class="text-xl font-semibold mb-4">AVALIAÇÃO DE REAÇÃO</h4>
                    </div>

                    <!-- Informações do Treinamento -->
                    <div class="mb-8 p-4 bg-gray-50 rounded-lg">
                        <h3 class="text-lg font-semibold mb-4">Informações do Treinamento</h3>
                        
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-4">
                            <div>
                                <strong>Atividade/Curso:</strong> {{ $avaliacao->atividade_curso }}
                            </div>
                            <div>
                                <strong>Período:</strong> {{ $avaliacao->periodo ?? 'Não informado' }}
                            </div>
                            <div>
                                <strong>Carga Horária:</strong> {{ $avaliacao->carga_horaria ?? 'Não informado' }}
                            </div>
                        </div>

                        <div class="p-3 bg-blue-50 rounded">
                            <p class="text-sm text-gray-700">
                                <strong>Gestor/Instrutor:</strong> {{ $avaliacao->gestorAvaliado->name ?? 'N/A' }}<br>
                                <strong>Colaborador:</strong> {{ $avaliacao->colaborador->name ?? 'N/A' }}<br>
                                @if($avaliacao->etapa)
                                    <strong>Etapa:</strong> {{ $avaliacao->etapa->etapa_nome }}
                                @endif
                            </p>
                        </div>
                    </div>

                    <!-- Legenda -->
                    <div class="mb-6 p-4 bg-gray-50 rounded-lg">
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
                                        <th class="border border-gray-300 px-4 py-2 text-center">Avaliação</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td class="border border-gray-300 px-4 py-2">a) Adequação do conteúdo do programa</td>
                                        <td class="border border-gray-300 px-4 py-2 text-center font-semibold">
                                            {{ $avaliacao->adequacao_conteudo }} - {{ \App\Models\AvaliacaoTreinamento::getDescricaoNota($avaliacao->adequacao_conteudo) }}
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="border border-gray-300 px-4 py-2">b) Aplicabilidade do conteúdo à realidade profissional</td>
                                        <td class="border border-gray-300 px-4 py-2 text-center font-semibold">
                                            {{ $avaliacao->aplicabilidade_conteudo }} - {{ \App\Models\AvaliacaoTreinamento::getDescricaoNota($avaliacao->aplicabilidade_conteudo) }}
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="border border-gray-300 px-4 py-2">c) Equilíbrio entre teoria e prática</td>
                                        <td class="border border-gray-300 px-4 py-2 text-center font-semibold">
                                            {{ $avaliacao->equilibrio_teoria_pratica }} - {{ \App\Models\AvaliacaoTreinamento::getDescricaoNota($avaliacao->equilibrio_teoria_pratica) }}
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="border border-gray-300 px-4 py-2">d) Nível de obtenção de novos conhecimentos</td>
                                        <td class="border border-gray-300 px-4 py-2 text-center font-semibold">
                                            {{ $avaliacao->nivel_conhecimentos }} - {{ \App\Models\AvaliacaoTreinamento::getDescricaoNota($avaliacao->nivel_conhecimentos) }}
                                        </td>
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
                                        <th class="border border-gray-300 px-4 py-2 text-center">Avaliação</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td class="border border-gray-300 px-4 py-2">a) Conhecimentos do assunto tratado</td>
                                        <td class="border border-gray-300 px-4 py-2 text-center font-semibold">
                                            {{ $avaliacao->conhecimento_assunto }} - {{ \App\Models\AvaliacaoTreinamento::getDescricaoNota($avaliacao->conhecimento_assunto) }}
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="border border-gray-300 px-4 py-2">b) Didática utilizada</td>
                                        <td class="border border-gray-300 px-4 py-2 text-center font-semibold">
                                            {{ $avaliacao->didatica_utilizada }} - {{ \App\Models\AvaliacaoTreinamento::getDescricaoNota($avaliacao->didatica_utilizada) }}
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="border border-gray-300 px-4 py-2">c) Facilidade e objetividade na comunicação</td>
                                        <td class="border border-gray-300 px-4 py-2 text-center font-semibold">
                                            {{ $avaliacao->comunicacao }} - {{ \App\Models\AvaliacaoTreinamento::getDescricaoNota($avaliacao->comunicacao) }}
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="border border-gray-300 px-4 py-2">d) Capacidade do instrutor em esclarecer dúvidas e garantir a compreensão</td>
                                        <td class="border border-gray-300 px-4 py-2 text-center font-semibold">
                                            {{ $avaliacao->capacidade_esclarecer_duvidas }} - {{ \App\Models\AvaliacaoTreinamento::getDescricaoNota($avaliacao->capacidade_esclarecer_duvidas) }}
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="border border-gray-300 px-4 py-2">e) Apresentação de aplicações práticas dos assuntos tratados</td>
                                        <td class="border border-gray-300 px-4 py-2 text-center font-semibold">
                                            {{ $avaliacao->apresentacao_aplicacoes_praticas }} - {{ \App\Models\AvaliacaoTreinamento::getDescricaoNota($avaliacao->apresentacao_aplicacoes_praticas) }}
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Média Geral -->
                    <div class="mb-6 p-4 bg-green-50 rounded-lg">
                        <h3 class="text-lg font-semibold mb-2">Média Geral da Avaliação</h3>
                        <p class="text-2xl font-bold text-green-700">{{ number_format($avaliacao->media_geral, 2) }} / 5.00</p>
                    </div>

                    <!-- Observações -->
                    @if($avaliacao->observacoes)
                    <div class="mb-6">
                        <h3 class="text-lg font-semibold mb-2">Observações Adicionais</h3>
                        <p class="text-gray-700">{{ $avaliacao->observacoes }}</p>
                    </div>
                    @endif

                    <!-- Informações Adicionais -->
                    <div class="mt-6 p-4 bg-gray-50 rounded-lg text-sm text-gray-600">
                        <p><strong>Data de Criação:</strong> {{ $avaliacao->created_at->format('d/m/Y H:i') }}</p>
                        @if($avaliacao->updated_at != $avaliacao->created_at)
                            <p><strong>Última Atualização:</strong> {{ $avaliacao->updated_at->format('d/m/Y H:i') }}</p>
                        @endif
                    </div>

                    <!-- Botão Voltar -->
                    <div class="mt-6">
                        <a href="{{ route('avaliacao-treinamento.index') }}" class="px-4 py-2 bg-gray-500 text-white rounded-md hover:bg-gray-600">
                            Voltar
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

