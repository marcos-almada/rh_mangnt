<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class AdminController extends Controller
{
    //
    public function index()
    {
        //
        Gate::authorize('admin');

        // coletar todas as informaçoes sobre a organizaçao
        $data = [];

        // buscar total de numeros de colaboradores( deleted_at = null)
        $data['total_colaboradores'] = User::whereNull('deleted_at')->count();

        // buscar total de numeros de colaboradores( deleted_at != null) - eliminados
        $data['total_colaboradores_eliminados'] = User::onlyTrashed()->count();

        // total de salarios de todos os colaboradores
        $data['total_salarios'] = User::withoutTrashed()
            ->with('detail')
            ->get()
            ->sum(function ($colaborador) {
                return $colaborador->detail->salary;
            });

        $data['total_salarios'] = 'R$ ' . number_format($data['total_salarios'], 2, ',', '.');

        // total de colaboradores por departamento
        $data['total_colaboradores_departamento'] = User::withoutTrashed()
            ->with('department')
            ->get()
            ->groupBy('department_id')
            ->map(function ($department) {
                return [
                    'department' => $department->first()->department->name ?? 'Sem Departamento',
                    'total' => $department->count()
                ];
            });

        // total salarios por departamento
        $data['total_salarios_departamento'] = User::withoutTrashed()
            ->with(['department', 'detail'])
            ->get()
            ->groupBy('department_id')
            ->map(function ($department) {
                return [
                    'department' => $department->first()->department->name ?? 'Sem Departamento',
                    'total' => $department->sum(function ($colaborador) {
                        return $colaborador->detail->salary;
                    })
                ];
            });

        $data['total_salarios_departamento'] = $data['total_salarios_departamento']->map(function ($item) {
            $item['total'] = 'R$ ' . number_format($item['total'], 2, ',', '.');
            return $item;
        });


        // display admin home page
        return view('home' , compact('data'));
    }
}
