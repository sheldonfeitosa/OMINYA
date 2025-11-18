<?php if (isset($component)) { $__componentOriginal4619374cef299e94fd7263111d0abc69 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal4619374cef299e94fd7263111d0abc69 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.app-layout','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('app-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
     <?php $__env->slot('header', null, []); ?> 
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                <?php echo e(__('Módulo de Enfermagem')); ?>

            </h2>
            <a href="<?php echo e(route('home.colaborador')); ?>" class="text-sm text-gray-600 hover:text-gray-900">
                ← Voltar para Home
            </a>
        </div>
     <?php $__env->endSlot(); ?>

    <style>
        /* Paleta de Cores: Usaremos o Verde (Sucesso/Saúde) da sua paleta */
        :root {
            --color-enfermagem-green: #77BFA3; /* Verde do Logo */
        }

        /* Container principal para centralizar e dar cor de fundo */
        .logo-enfermagem-container {
            display: flex;
            justify-content: center;
            align-items: center;
            flex-direction: column;
            width: 100%;
            height: 100%;
            margin: 0 auto;
            background-color: transparent; /* Para simular o PNG */
        }

        /* Elemento principal: Simulação da Lâmpada/Taça */
        .lamp-base {
            position: relative;
            width: 80px;
            height: 100px;
            background-color: var(--color-enfermagem-green);
            clip-path: polygon(0 100%, 50% 0%, 100% 100%); /* Forma de triângulo/cone (base da taça) */
            transform: translateY(10px); /* Ajuste vertical */
        }

        /* Pseudo-elemento para simular a abertura/cálice (parte superior) */
        .lamp-base::before {
            content: '';
            position: absolute;
            bottom: 95px; /* Posição acima da base do triângulo */
            left: -25px;
            width: 130px;
            height: 20px;
            border-radius: 50% 50% 0 0; /* Forma oval no topo */
            border-top: 5px solid var(--color-enfermagem-green);
            border-left: 5px solid var(--color-enfermagem-green);
            border-right: 5px solid var(--color-enfermagem-green);
            background-color: transparent;
        }

        /* Pseudo-elemento para simular as alças/curvas laterais (a "Serpente" estilizada) */
        .lamp-base::after {
            content: '';
            position: absolute;
            bottom: 90px;
            left: -60px;
            width: 200px; 
            height: 40px;
            border: 5px solid transparent;
            border-top: 5px solid var(--color-enfermagem-green); /* Curva superior */
            border-radius: 50%;
            transform: rotate(0deg); 
        }

        /* Estilo para o texto "Enfermagem" */
        .logo-text {
            color: var(--color-enfermagem-green);
            font-size: 2em;
            font-weight: bold;
            margin-top: 30px; /* Espaço após o símbolo */
            letter-spacing: -2px; /* Simula o espaçamento apertado da fonte original */
            font-family: sans-serif;
            /* Adicionar um efeito de sombra para simular a sobreposição/borda do texto original */
            text-shadow: 1px 1px 1px rgba(0, 0, 0, 0.1); 
        }
    </style>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="text-center py-12">
                        <div class="mb-4">
                            <div class="bg-green-100 rounded-lg p-6 inline-block logo-enfermagem-container" style="min-height: 200px; width: 200px;">
                                <div class="lamp-base"></div>
                            </div>
                        </div>
                        <h3 class="text-2xl font-semibold text-gray-900 mb-2">Módulo de Enfermagem</h3>
                        <p class="text-gray-600 mb-4">Gestão de Pacientes, Prontuários Eletrônicos e Escala Plantões</p>
                        <p class="text-gray-500">Este módulo está em desenvolvimento e estará disponível em breve.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal4619374cef299e94fd7263111d0abc69)): ?>
<?php $attributes = $__attributesOriginal4619374cef299e94fd7263111d0abc69; ?>
<?php unset($__attributesOriginal4619374cef299e94fd7263111d0abc69); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal4619374cef299e94fd7263111d0abc69)): ?>
<?php $component = $__componentOriginal4619374cef299e94fd7263111d0abc69; ?>
<?php unset($__componentOriginal4619374cef299e94fd7263111d0abc69); ?>
<?php endif; ?>

<?php /**PATH C:\Users\sheld\jornada do colaborador\resources\views/modulo/booker.blade.php ENDPATH**/ ?>