<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function index(): View
    {
        // Logic to show user profile
        return view('user.profile');
    }

    public function updatePassword(Request $request)
    {
        // validar formulário
        $request->validate([
            'current_password' => 'required',
            'new_password' => 'required|min:8|max:16|different:current_password',
            'new_password_confirmation' => 'required|same:new_password',
        ],
        [
            'current_password.required' => 'O campo senha atual é obrigatório.',
            'new_password.required' => 'O campo nova senha é obrigatório.',
            'new_password.min' => 'A nova senha deve ter no mínimo 8 caracteres.',
            'new_password.max' => 'A nova senha deve ter no máximo 16 caracteres.',
            'new_password.different' => 'A nova senha deve ser diferente da senha atual.',
            'new_password_confirmation.required' => 'O campo confirmar nova senha é obrigatório.',
            'new_password_confirmation.same' => 'A confirmação da nova senha não corresponde.',
        ]);

        $user = $request->user();

        // Verificar se a senha atual está correta
        if (!password_verify($request->current_password, $user->password)) {
            return redirect()->back()->with('error', 'A senha atual está incorreta.');
        }

        // Atualizar a senha do usuário no banco de dados
        $user->password = bcrypt($request->new_password);
        $user->save();

        return redirect()->back()->with('success', 'Senha atualizada com sucesso.');

    }

}
