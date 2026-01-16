<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;

class ColaboratorsController extends Controller
{
    //
    public function index()
    {
        // verificar se o usuario tem permisao de adm
        Gate::authorize('admin');

        $colaboradores = User::with('detail','department')
            ->where('role', '<>', 'admin')
            ->get();

        return view('colaboradores.admin-all-colaborators', compact('colaboradores'));
    }

    public function show($id)
    {
        // verificar se o usuario tem permisao de adm
        Gate::authorize('admin');

        // verificar se  o ID é de algum colaborador autenticado - nao pode ver detalhes dele mesmo
        if (Auth::user()->id == $id) {
            return redirect()->route('home');
        }

        $colaboradores = User::with('detail','department')
            ->where('id', $id)
            ->first();

        return view('colaboradores.show-details', compact('colaboradores'));

    }
}
