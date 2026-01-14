<?php

namespace App\Http\Controllers;

use App\Models\Department;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;

class DepartmentController extends Controller
{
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
}
