<?php

namespace App\Http\Controllers;

use App\Models\User;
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

    public function updateUserData(Request $request)
    {
        // validar formulário
        $request->validate([
            'name' => 'required|min:3|max:255',
            'email' => 'required|email|max:255|unique:users,email,' . $request->user()->id,
        ],
        [
            'name.required' => 'O campo nome é obrigatório.',
            'name.min' => 'O campo nome deve ter no mínimo 3 caracteres.',
            'name.max' => 'O campo nome deve ter no máximo 255 caracteres.',
            'email.required' => 'O campo email é obrigatório.',
            'email.email' => 'O campo email deve ser um endereço de email válido.',
            'email.max' => 'O campo email deve ter no máximo 255 caracteres.',
            'email.unique' => 'O email já está em uso por outro usuário.',
        ]);

        $user = $request->user();

        // Atualizar os dados do usuário no banco de dados
        $user->name = $request->name;
        $user->email = $request->email;
        $user->save();

        return redirect()->back()->with('success_change_data', 'Dados do usuário atualizados com sucesso.');
    }

    public function updateUserAddress(Request $request)
    {
        // validar formulário
        $request->validate([
            'address' => 'required|min:3|max:100',
            'cep' => 'required|min:8|max:10',
            'city' => 'required|min:3|max:50',
            'phone' => 'required|min:8|max:20',
        ]);

        // buscar o detalhe do usuário autenticado
        $user = User::with('detail')->findOrFail($request->user()->id);

        // Atualizar os dados de endereço do usuário no banco de dados
        $user->detail()->update([
            'address' => $request->address,
            'cep' => $request->cep,
            'city' => $request->city,
            'phone' => $request->phone,
        ]);


        return redirect()->back()->with('success_change_address', 'Dados atualizados com sucesso.');
    }
}
