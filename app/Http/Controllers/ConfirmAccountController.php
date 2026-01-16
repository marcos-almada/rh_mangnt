<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class ConfirmAccountController extends Controller
{
    //  Apresentar a View
    public function show($token)
    {
        // Verifica se o token existe
        $user = User::where('confirmation_token', $token)->first();

        if (!$user) {
            return redirect()->route('login')->with('error', 'Link de confirmação inválido ou expirado.');
        }

        // Retorna a view enviando o token junto
        return view('auth.confirm-account', compact('token', 'user'));
    }

    // Processar o Formulário (POST)
    public function store(Request $request, $token)
    {
        // Validação novamente
        $user = User::where('confirmation_token', $token)->first();

        if (!$user) {
            return redirect()->route('login')->with('error', 'Token inválido.');
        }

        // Validar a senha digitada
        $request->validate([
            'password' => 'required|string|min:8|max:16|confirmed',
        ]);

        // Atualizar o Usuário
        $user->update([
            'password' => encrypt($request->password),
            'email_verified_at' => now(),
            'confirmation_token' => null,
        ]);

        // Logar o usuário automaticamente (Opcional, mas boa prática de UX)
        Auth::login($user);

        return redirect()->route('home')->with('success', 'Conta confirmada com sucesso! Bem-vindo.');
    }
}
