<?php

use App\Http\Controllers\ColaboratorsController;
use App\Http\Controllers\ConfirmAccountController;
use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RHUserController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;


// Authentication Routes
Route::middleware('auth')->group(function () {
    Route::redirect('/', '/home');
    Route::view('/home', 'home')->name('home');

    // User Profile (Essas não são padrão CRUD)
    Route::get('/profile', [ProfileController::class, 'index'])->name('user.profile');
    Route::post('/profile/update-password', [ProfileController::class, 'updatePassword'])->name('user.profile.update-password');
    Route::post('/profile/update-data', [ProfileController::class, 'updateUserData'])->name('user.profile.update-user-data');


    Route::get('/departments/{id}/delete', [DepartmentController::class, 'delete'])->name('departments.delete');

    // Rotas Deparatamentos - Resource Routes (index, create, store, edit, update, destroy) - ** Delete é separado por ser get **
    Route::resource('departments', DepartmentController::class);

    Route::get('/departments/{id}/delete', [DepartmentController::class, 'delete'])->name('departments.delete');

    // Rotas Colaboradores RH - Resource Routes (index, create, store, edit, update, destroy)
    Route::resource('rh-users', RHUserController::class);

    Route::get('/rh-users/{id}/delete', [RHUserController::class, 'delete'])->name('rh-users.delete');

    // admin colaboradores listagem
    Route::resource('colaboradores', ColaboratorsController::class)
    ->only(['index', 'show', 'destroy']);



});


// Rotas Públicas - Guest
Route::middleware('guest')->group(function () {

    // Rota para confirmar conta via token - email
// 1. GET: Valida o token e mostra o formulário (A que você já fez)
Route::get('/confirm-account/{token}', [ConfirmAccountController::class, 'show'])->name('confirm-account.show');

// 2. POST: Recebe a senha do formulário e salva no banco
Route::post('/confirm-account/{token}', [ConfirmAccountController::class, 'store'])->name('confirm-account.store');
});



