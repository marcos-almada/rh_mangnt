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
    Route::get('rh-users/{id}/restore', [RHUserController::class, 'restore'])->name('rh-users.restore');

    // admin colaboradores listagem
    Route::resource('colaboradores', ColaboratorsController::class)
    ->only(['index', 'show', 'destroy']);

    Route::get('/colaboradores/{id}/delete', [ColaboratorsController::class, 'delete'])->name('colaboradores.delete');
    Route::get('/colaboradores/{id}/restore', [ColaboratorsController::class, 'restore'])->name('colaboradores.restore');



});


// Rotas Públicas - Guest
Route::middleware('guest')->group(function () {

Route::get('/confirm-account/{token}', [ConfirmAccountController::class, 'show'])->name('confirm-account.show');

Route::post('/confirm-account/{token}', [ConfirmAccountController::class, 'store'])->name('confirm-account.store');
});



