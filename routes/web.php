
<?php

use Illuminate\Support\Facades\Route;

use Illuminate\Http\Request;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\SobreController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PerfilController;
use App\Http\Controllers\ServicosController;
use App\Http\Controllers\ProcessoController;
use App\Http\Controllers\SolucaoController;
use App\Http\Controllers\ConsultaController;
use App\Http\Controllers\GoogleCalendarController;
use App\Http\Controllers\ClienteController;

// Página inicial
Route::get('/', [HomeController::class, 'index'])->name('home');

// Páginas públicas
Route::get('/sobre', [SobreController::class, 'index'])->name('sobre');
Route::get('/servicos', [ServicosController::class, 'index'])->name('servicos');
Route::get('/solucoes', [SolucaoController::class, 'index'])->name('solucoes');
Route::get('/recursos', fn() => view('recursos'))->name('recursos');
Route::get('/contato', fn() => view('contato'))->name('contato');

// Autenticação
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.store');

Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.store');

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Verificação 2FA


Route::get('/verificar-codigo', function () {
    if (!session()->has('usuario_2fa_id')) {
        return redirect()->route('login');
}

    return view('auth.verificar-2fa');
})->name('2fa.form');

Route::post('/verificar-codigo', [
    AuthController::class,
    'verificarCodigo2FA'
])->name('2fa.verificar');

// Clientes
Route::middleware(['auth'])->group(function () {

    Route::resource('clientes', ClienteController::class);

    // Dashboard
    Route::get('/dashboard', function () {
        return redirect()->route('home');
    })->name('dashboard');

    // Perfil
    Route::get('/perfil', [PerfilController::class, 'index'])->name('perfil');

    // Processos
    Route::post('processos/da-consulta', [
        ProcessoController::class,
        'createFromConsulta'
    ])->name('processos.createFromConsulta');

    Route::resource('processos', ProcessoController::class);

    // Consulta
    Route::get('/consulta', [ConsultaController::class, 'index'])
        ->name('consulta.index');

    Route::post('/consulta', [ConsultaController::class, 'buscar'])
        ->name('consulta.buscar');

    // Agenda Google
    Route::prefix('agenda-google')->name('google-calendar.')->group(function () {

        Route::get('/', [GoogleCalendarController::class, 'index'])
            ->name('index');

        Route::get('/eventos', [GoogleCalendarController::class, 'events'])
            ->name('events');

    });

});

Route::middleware('auth')->group(function () {
    Route::resource(
        'audiencias',
        \App\Http\Controllers\AudienciaController::class
    );
});
