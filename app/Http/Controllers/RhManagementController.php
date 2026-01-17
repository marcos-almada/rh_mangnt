<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class RhManagementController extends Controller
{

    public function index()
    {
        Gate::authorize('rh');

        // buscar todos os colaboradores que nao sao adm e rh
        $colaboradores = User::with('detail', 'department')
            ->where('role', 'colaborador')
            ->withTrashed()
            ->get();

        return view('colaboradores.get-all-colaborators', compact('colaboradores'));
    }

    public function create()
    {
        Gate::authorize('rh');

        $departments = Department::where('id', '>', 2)->get();

        // se nao houver departamentos, abortar com mensagem para contatar o admin
        if ($departments->count() === 0) {
            abort(403, 'Nenhum departamento encontrado. Por favor, contate o administrador para criar departamentos antes de adicionar colaboradores.');
        }

        return view('colaboradores.create-colaborator', compact('departments'));

    }

    public function store(Request $request)
    {
//
    }

    public function edit($id)
    {
//
    }

    public function update(Request $request, $id)
    {
//
    }

    public function delete($id)
    {
    //
    }

    public function destroy($id)
    {
    //
    }

    public function restore($id)
    {
//
    }
}
