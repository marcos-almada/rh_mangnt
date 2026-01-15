<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;

class RHUserController extends Controller
{
    //
    public function index()
    {
        Gate::authorize('admin');

        $colaboradores = User::where('role', 'rh')->get();

        return view('colaboradores.rh-users', compact('colaboradores'));

    }

    public function create()
    {
        Gate::authorize('admin');

        // busca departamentos para popular o select nform a view
        $departments = Department::all();

        return view('colaboradores.create-rh-user', compact('departments'));
    }

    public function store(Request $request)
    {
        Gate::authorize('admin');

        // validação dos dados do formulário
        $request->validate([
            'name' => 'required|string|min:3|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'select_department' => 'nullable|exists:departments,id',
        ]);

        // criação do usuário RH
        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => bcrypt($request->password),
            'role' => 'rh',
            'department_id' => $request->select_department,
            'permissions' => '["rh"]',
        ]);

        return redirect()->route('rh-users.index')->with('success', 'Colaborador RH criado com sucesso.');
    }
}
