<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\ColaboratorsController;
use App\Http\Controllers\ConfirmAccountController;
use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RHUserController;
use App\Http\Controllers\RhManagementController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

// --- ROTAS PÚBLICAS (GUEST) ---
Route::middleware('guest')->group(function () {
    Route::get('/confirm-account/{token}', [ConfirmAccountController::class, 'show'])->name('confirm-account.show');
    Route::post('/confirm-account/{token}', [ConfirmAccountController::class, 'store'])->name('confirm-account.store');
});

// --- ROTAS AUTENTICADAS ---
Route::middleware('auth')->group(function () {

    // Redirecionamento Inicial
    Route::redirect('/', '/home');

    Route::get('/home', function () {
        $role = Auth::user()->role;

        if ($role === 'admin') {

            return redirect()->route('admin.home');
        } elseif ($role === 'rh') {

            return redirect()->route('funcionarios.index'); // Redirecionei para a lista de funcionários (exemplo)
        } else {
            return redirect()->route('colaborador.home');
        }
    })->name('home');


    // 2. Perfil do Usuário
    Route::get('/profile', [ProfileController::class, 'index'])->name('user.profile');
    Route::put('/profile/update-data', [ProfileController::class, 'updateUserData'])->name('user.profile.update-user-data');
    Route::put('/profile/update-address', [ProfileController::class, 'updateUserAddress'])->name('user.profile.update-user-address');
    Route::put('/profile/update-password', [ProfileController::class, 'updatePassword'])->name('user.profile.update-password');


    // 3. Departamentos
    Route::get('/departments/{id}/delete', [DepartmentController::class, 'delete'])->name('departments.delete');
    Route::resource('departments', DepartmentController::class);


    // 4. Usuários do RH (Gestores de RH)
    Route::get('/rh-users/{id}/delete', [RHUserController::class, 'delete'])->name('rh-users.delete');
    Route::resource('rh-users', RHUserController::class);
    Route::patch('/rh-users/{id}/restore', [RHUserController::class, 'restore'])->name('rh-users.restore');


    // 5. Funcionários (Gestão feita pelo RH)
    Route::get('/funcionarios/{id}/delete', [RhManagementController::class, 'delete'])->name('funcionarios.delete');
    Route::resource('funcionarios', RhManagementController::class);
    Route::patch('/funcionarios/{id}/restore', [RhManagementController::class, 'restore'])->name('funcionarios.restore');

    // 6. Colaboradores (Visão do Admin)
    Route::get('/colaboradores/{id}/delete', [ColaboratorsController::class, 'delete'])->name('colaboradores.delete');
    Route::patch('/colaboradores/{id}/restore', [ColaboratorsController::class, 'restore'])->name('colaboradores.restore');

    Route::resource('colaboradores', ColaboratorsController::class)
        ->only(['index', 'show', 'destroy']);

    // 7. Área do Admin
    Route::get('/admin/home', [AdminController::class, 'index'])->name('admin.home');

    // 8. colaborador - home
    Route::get('/funcionario', [ColaboratorsController::class, 'home'])->name('colaborador.home');

});


