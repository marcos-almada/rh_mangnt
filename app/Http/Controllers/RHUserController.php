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
}
