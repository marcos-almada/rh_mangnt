<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class RhManagementController extends Controller
{

    public function home()
    {
        Gate::authorize('rh');

        // buscar todos os colaboradores que nao sao adm e rh
        $colaboradores = User::with('detail', 'department')
            ->where('role', 'colaborador')
            ->withTrashed()
            ->get();

        return view('colaboradores.get-all-colaborators', compact('colaboradores'));
    }
}
