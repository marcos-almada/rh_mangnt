<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ConfirmAccountCrontroller extends Controller
{
    //
    public function confirmAccount($token)
    {
        // Lógica para confirmar a conta usando o token
        // Exemplo: encontrar o usuário pelo token, ativar a conta, etc.

        echo 'Conta confirmada com sucesso para o token: ' . $token;
    }
}
