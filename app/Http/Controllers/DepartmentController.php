<?php

namespace App\Http\Controllers;

use App\Models\Department;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class DepartmentController extends Controller
{
    const LOCKED_IDS = [1, 2];

    public function index()
    {
        // gate de autorização
        // Auth::user()->can('admin')?: abort(403, 'Acesso não autorizado');
        // Isso faz exatamente a mesma coisa: verifica se é admin, se não for, joga o erro 403.
        // E o melhor: O VS Code entende nativamente.
        Gate::authorize('admin');

        $departments = Department::all();
        return view('department.departments', compact('departments'));
    }

    public function create()
    {
        Gate::authorize('admin');

        return view('department.create-department');
    }

    public function store(Request $request)
    {
        Gate::authorize('admin');

        $validated = $request->validate([
            'name' => 'required|string|min:2|max:255|unique:departments,name',
        ]);

        Department::create($validated);

        return redirect()->route('departments.index')->with('success', 'Departamento criado com sucesso!');
    }

    public function edit($id)
    {
        Gate::authorize('admin');

        $id = decrypt($id);

        // verificar se é o id do ADN, que nao es permitido editar
        // oque é intval? é uma função que converte uma string em um número inteiro
        if($this->isSystemDepartment(intval($id))){
            return redirect()->route('departments.index');
        }

        $department = Department::findOrFail($id);
        return view('department.edit-department', compact('department'));
    }

    public function update(Request $request, $id)
    {
        Gate::authorize('admin');

        $department = Department::findOrFail($id);

        if($this->isSystemDepartment(intval($id))){
            return redirect()->route('departments.index');
        }

        $validated = $request->validate([
            'name' => 'required|string|min:2|max:255|unique:departments,name,' . $department->id,
        ]);

        $department->update($validated);

        return redirect()->route('departments.index')->with('success', 'Departamento atualizado com sucesso!');
    }

    public function delete($id)
    {
        Gate::authorize('admin');

        $id = decrypt($id);

        if($this->isSystemDepartment(intval($id))){
            return redirect()->route('departments.index');
        }

        $department = Department::findOrFail($id);

        return View('department.delete-department-confirm', compact('department'));
    }

    public function destroy($id)
    {
        Gate::authorize('admin');

        $id = decrypt($id);

        if($this->isSystemDepartment(intval($id))){
            return redirect()->route('departments.index');
        }

        $department = Department::findOrFail($id);

        $department->delete();

        return redirect()->route('departments.index')->with('success', 'Departamento excluído com sucesso!');
    }

    private function isSystemDepartment($id)
    {
        return in_array((int)$id, self::LOCKED_IDS);
    }

}
