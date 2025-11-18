<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\EmailVerificationNotificationController;
use App\Http\Controllers\Auth\NewPasswordController;
use App\Http\Controllers\Auth\PasswordResetLinkController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\Auth\VerifyEmailController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AcompanhamentoExperienciaController;
use App\Http\Controllers\IntegracaoColaboradorController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AvaliacaoTreinamentoController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::middleware('guest')->group(function () {
    // Rotas de registro removidas - apenas RH pode criar usuários

    Route::get('login', [AuthenticatedSessionController::class, 'create'])
        ->name('login');

    Route::post('login', [AuthenticatedSessionController::class, 'store']);

    Route::get('forgot-password', [PasswordResetLinkController::class, 'create'])
        ->name('password.request');

    Route::post('forgot-password', [PasswordResetLinkController::class, 'store'])
        ->name('password.email');

    Route::get('reset-password/{token}', [NewPasswordController::class, 'create'])
        ->name('password.reset');

    Route::post('reset-password', [NewPasswordController::class, 'store'])
        ->name('password.store');
});

Route::middleware('auth')->group(function () {
    Route::get('verify-email', function () {
        return view('auth.verify-email');
    })->name('verification.notice');

    Route::get('verify-email/{id}/{hash}', VerifyEmailController::class)
        ->middleware(['signed', 'throttle:6,1'])
        ->name('verification.verify');

    Route::post('email/verification-notification', [EmailVerificationNotificationController::class, 'store'])
        ->middleware('throttle:6,1')
        ->name('verification.send');

    Route::get('profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::put('password', [ProfileController::class, 'updatePassword'])
        ->name('password.update');

    Route::delete('profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');

    Route::post('logout', [AuthenticatedSessionController::class, 'destroy'])
        ->name('logout');

    // Dashboard por tipo de usuário
    Route::get('/dashboard', function () {
        $user = auth()->user();
        
        if ($user->isRh()) {
            return redirect()->route('dashboard.rh');
        } elseif ($user->isGestor()) {
            return redirect()->route('dashboard.gestor');
        } else {
            return redirect()->route('home.colaborador');
        }
    })->name('dashboard');

    // Home do Colaborador (página de módulos)
    Route::get('/home/colaborador', function () {
        return view('home-colaborador');
    })->name('home.colaborador')->middleware('role:colaborador');

    // Módulo de Tarefas
    Route::get('/modulo/tarefas', function () {
        return view('modulo.tarefas');
    })->name('modulo.tarefas')->middleware('role:colaborador');

    // Módulo Booker
    Route::get('/modulo/booker', function () {
        return view('modulo.booker');
    })->name('modulo.booker')->middleware('role:colaborador');

    // Módulo HelpDesk
    Route::get('/modulo/helpdesk', function () {
        return view('modulo.helpdesk');
    })->name('modulo.helpdesk')->middleware('role:colaborador');

    // Módulo SIGA POP
    Route::get('/modulo/siga-pop', function () {
        return view('modulo.siga-pop');
    })->name('modulo.siga-pop')->middleware('role:colaborador');

    Route::get('/dashboard/colaborador', function () {
        return redirect()->route('home.colaborador');
    })->name('dashboard.colaborador')->middleware('role:colaborador');

    Route::get('/dashboard/gestor', function () {
        return view('dashboard.gestor');
    })->name('dashboard.gestor')->middleware('role:gestor');

    Route::get('/dashboard/rh', function () {
        return view('dashboard.rh');
    })->name('dashboard.rh')->middleware('role:rh');

    // Acompanhamento de Experiência
    Route::get('acompanhamento-experiencia', [AcompanhamentoExperienciaController::class, 'index'])->name('acompanhamento-experiencia.index');
    Route::get('acompanhamento-experiencia/create', [AcompanhamentoExperienciaController::class, 'create'])->name('acompanhamento-experiencia.create');
    Route::post('acompanhamento-experiencia/store-inicial', [AcompanhamentoExperienciaController::class, 'storeInicial'])->name('acompanhamento-experiencia.store-inicial');
    Route::get('acompanhamento-experiencia/{id}/preencher', [AcompanhamentoExperienciaController::class, 'preencher'])->name('acompanhamento-experiencia.preencher');
    Route::post('acompanhamento-experiencia', [AcompanhamentoExperienciaController::class, 'store'])->name('acompanhamento-experiencia.store');
    Route::get('acompanhamento-experiencia/{id}', [AcompanhamentoExperienciaController::class, 'show'])->name('acompanhamento-experiencia.show');
    Route::get('acompanhamento-experiencia/{id}/pdf', [AcompanhamentoExperienciaController::class, 'pdf'])->name('acompanhamento-experiencia.pdf');
    Route::get('acompanhamento-experiencia/{id}/edit', [AcompanhamentoExperienciaController::class, 'preencher'])->name('acompanhamento-experiencia.edit');
    Route::put('acompanhamento-experiencia/{id}', [AcompanhamentoExperienciaController::class, 'update'])->name('acompanhamento-experiencia.update');

    // Integração de Colaborador
    Route::resource('integracao-colaborador', IntegracaoColaboradorController::class);
    Route::put('integracao-colaborador/{id}/etapa/{etapaId}/update', [IntegracaoColaboradorController::class, 'updateEtapa'])->name('integracao-colaborador.etapa.update');
    Route::post('integracao-colaborador/{id}/etapa/{etapaId}/receber', [IntegracaoColaboradorController::class, 'receberEtapa'])->name('integracao-colaborador.etapa.receber');
    Route::post('integracao-colaborador/{id}/assinar-colaborador', [IntegracaoColaboradorController::class, 'assinarColaborador'])->name('integracao-colaborador.assinar-colaborador');
    Route::post('notificacoes/{id}/marcar-lida', [IntegracaoColaboradorController::class, 'marcarNotificacaoLida'])->name('notificacoes.marcar-lida');

    // Avaliação de Treinamento (apenas Colaborador)
    Route::middleware('role:colaborador')->group(function () {
        Route::get('avaliacao-treinamento', [AvaliacaoTreinamentoController::class, 'index'])->name('avaliacao-treinamento.index');
        Route::get('avaliacao-treinamento/create/{integracaoId}/{gestorId}/{etapaId?}', [AvaliacaoTreinamentoController::class, 'create'])->name('avaliacao-treinamento.create');
        Route::post('avaliacao-treinamento', [AvaliacaoTreinamentoController::class, 'store'])->name('avaliacao-treinamento.store');
        Route::get('avaliacao-treinamento/{id}', [AvaliacaoTreinamentoController::class, 'show'])->name('avaliacao-treinamento.show');
    });

    // Gerenciamento de usuários (apenas RH)
    Route::middleware('role:rh')->group(function () {
        Route::resource('users', UserController::class);
    });
});

