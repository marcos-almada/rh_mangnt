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
            'role' => 'rh',
            'department_id' => $request->select_department,
            'permissions' => ["rh, colaborador"],
        ]);

        return redirect()->route('rh-users.index')->with('success', 'Colaborador RH criado com sucesso.');
    }

    public function edit($id)
    {
        Gate::authorize('admin');

        $id = decrypt($id);

        $colaborador = User::findOrFail($id);

        // busca departamentos para popular o select nform a view
        $departments = Department::all();

        return view('colaboradores.edit-rh-user', compact('colaborador', 'departments'));
    }

    public function update(Request $request, $id)
    {
        Gate::authorize('admin');

        $id = decrypt($id);

        $colaborador = User::findOrFail($id);

        // validação dos dados do formulário
        $request->validate([
            'name' => 'required|string|min:3|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $colaborador->id,
            'select_department' => 'nullable|exists:departments,id',
            'address' => 'nullable|string|max:255',
            'cep' => 'nullable|string|max:20',
            'city' => 'nullable|string|max:100',
            'phone' => 'nullable|string|max:20',
            'salary' => 'nullable|numeric',
            'admission_date' => 'nullable|date',
        ]);

        // atualização do usuário RH
        $colaborador->update([
            'name' => $request->name,
            'email' => $request->email,
            'department_id' => $request->select_department,
        ]);

        return redirect()->route('rh-users.index')->with('success', 'Colaborador RH atualizado com sucesso.');
    }

    public function delete($id)
    {
        Gate::authorize('admin');

        $id = decrypt($id);

        $colaborador = User::findOrFail($id);

        return View('colaboradores.delete-rh-user-confirm', compact('colaborador'));
    }

}
