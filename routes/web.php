<?php

use App\Models\User;
use Illuminate\Mail\Message;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    echo 'Hello, RH Mangnt!';
});

Route::get('/email', function () {
    Mail::raw('Este é um email de teste para RH MANGNT.', function (Message $message) {
        $message->to('example@example.com')->subject('Teste de Email RH MANGNT')->from('rh@rhmangnt.com');
    });

    echo 'Email de teste enviado com sucesso!';
});

Route::get('/admin', function () {
    $admin = User::with('detail', 'department')->find(1);

    return view('admin', compact('admin'));

});
