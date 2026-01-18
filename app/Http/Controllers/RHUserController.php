<?php

namespace App\Http\Controllers;

use App\Mail\ConfirmAccountEmail;
use App\Models\Department;
use App\Models\User;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Mail;

class RHUserController extends Controller
{
    //
    public function index()
    {
        Gate::authorize('admin');

        // $colaboradores = User::where('role', 'rh')->get();
        $colaboradores = User::withTrashed()
            ->with('detail')
            ->where('role', 'rh')
            ->get();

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
            'address' => 'required|string|max:255',
            'cep' => 'required|string|max:10',
            'city' => 'required|string|max:50',
            'phone' => 'required|string|max:20',
            'salary' => 'required|decimal:2',
            'admission_date' => 'required|date', // qual o formato brasileiro? dd-mm-aaaa, e o eua? aaaa-mm-dd, e como coloca no laravel esses tipos de formato? coloca no formato d-m-Y
        ]);

        // verificar se o departamento selecionado é o RH (id 2)
        if ($request->select_department != 2) {
            return redirect()->route('home');
        }

        // criação do token de confirmação
        $token = Str::random(60);

        // criação do usuário RH
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'confirmation_token' => $token,
            'role' => 'rh',
            'department_id' => $request->select_department,
            'permissions' => ["rh"],
        ]);

        $user->detail()->create([
            'address' => $request->address,
            'cep' => $request->cep,
            'city' => $request->city,
            'phone' => $request->phone,
            'salary' => $request->salary,
            'admission_date' => $request->admission_date,
        ]);

        // enviar email de confirmação de conta
        Mail::to($user->email)->send(new ConfirmAccountEmail(route('confirm-account.show', $token)));

        return redirect()->route('rh-users.index')->with('success', 'Colaborador RH criado com sucesso.');
    }

    public function edit($id)
    {
        Gate::authorize('admin');

        $id = decrypt($id);

        $colaborador = User::with('detail')->where('role', 'rh')->findOrFail($id);


        return view('colaboradores.edit-rh-user', compact('colaborador'));
    }

    public function update(Request $request, $id)
    {
        Gate::authorize('admin');

        $id = decrypt($id);

        $colaborador = User::findOrFail($id);

        // validação dos dados do formulário
        $request->validate([
            'address' => 'required|string|max:255',
            'cep' => 'required|string|max:10',
            'city' => 'required|string|max:50',
            'phone' => 'required|string|max:20',
            'salary' => 'required|decimal:2',
            'admission_date' => 'required|date',
        ]);

        // atualização dos detalhes do colaborador RH
        $colaborador->detail->update([
            'address' => $request->address,
            'cep' => $request->cep,
            'city' => $request->city,
            'phone' => $request->phone,
            'salary' => $request->salary,
            'admission_date' => $request->admission_date,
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

    public function destroy($id)
    {
        Gate::authorize('admin');

        $id = decrypt($id);

        $colaborador = User::findOrFail($id);

        $colaborador->delete();

        return redirect()->route('rh-users.index')->with('success', 'Colaborador RH excluído com sucesso.');
    }

    public function restore($id)
    {
        Gate::authorize('admin');

        $id = decrypt($id);

        $colaborador = User::withTrashed()->findOrFail($id);

        $colaborador->restore();

        return redirect()->route('rh-users.index')->with('success', 'Colaborador RH restaurado com sucesso.');
    }
}
