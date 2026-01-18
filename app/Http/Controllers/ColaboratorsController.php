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

        $colaboradores = User::withTrashed()
            ->with('detail','department')
            ->where('role', '<>', 'admin')
            ->get();

        return view('colaboradores.admin-all-colaborators', compact('colaboradores'));
    }

    public function show($id)
    {
        // verificar se o usuario tem permisao de adm
        Gate::authorize('admin', 'rh');

        $id = decrypt($id);

        // verificar se  o ID é de algum colaborador autenticado - nao pode ver detalhes dele mesmo
        if (Auth::user()->id == $id) {
            return redirect()->route('home');
        }

        $colaboradores = User::with('detail','department')
            ->where('id', $id)
            ->first();

        // verificar se o colaborador existe
        if (!$colaboradores) {
            return abort(404, 'Colaborador não encontrado.');
        }

        return view('colaboradores.show-details', compact('colaboradores'));

    }

    public function delete($id)
    {
        // verificar se o usuario tem permisao de adm
        Gate::authorize('admin', 'rh');

        $id = decrypt($id);

        // verificar se  o ID é de algum colaborador autenticado - nao pode deletar ele mesmo
        if (Auth::user()->id == $id) {
            return redirect()->route('home');
        }

        $colaborador = User::findOrFail($id);
        return view('colaboradores.delete-colaborator-confirm', compact('colaborador'));
    }

    public function destroy($id)
    {
        // verificar se o usuario tem permisao de adm
        Gate::authorize('admin', 'rh');

        $id = decrypt($id);

        // verificar se  o ID é de algum colaborador autenticado - nao pode deletar ele mesmo
        if (Auth::user()->id == $id) {
            return redirect()->route('home');
        }

        $colaborador = User::findOrFail($id);
        $colaborador->delete();

        return redirect()->route('colaboradores.index')->with('success', 'Colaborador deletado com sucesso.');
    }

    public function restore($id)
    {
        // verificar se o usuario tem permisao de adm
        Gate::authorize('admin', 'rh');

        $id = decrypt($id);

        $colaborador = User::withTrashed()->findOrFail($id);
        $colaborador->restore();

        return redirect()->route('colaboradores.index')->with('success', 'Colaborador restaurado com sucesso.');
    }
}
