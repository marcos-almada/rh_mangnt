<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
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
}
