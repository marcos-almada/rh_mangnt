<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use App\Mail\ConfirmAccountEmail;
use Illuminate\Support\Facades\Auth;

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
        Gate::authorize('rh');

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
            'admission_date' => 'required|date',
        ]);

        // verificar se o departamento selecionado maior que 2 (RH e Admin sao 1 e 2)
        if ($request->select_department <= 2) {
            return redirect()->route('home');
        }

        // criação do token de confirmação
        $token = Str::random(60);

        // criação do usuário e detalhes associados
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'confirmation_token' => $token,
            'role' => 'colaborador',
            'department_id' => $request->select_department,
            'permissions' => ["colaborador"],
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

        return redirect()->route('funcionarios.index')->with('success', 'Colaborador criado com sucesso.');
    }

    public function edit($id)
    {
        Gate::authorize('rh');

        $id = decrypt($id);

        $colaborador = User::with('detail')->findOrFail($id);
        $departments = Department::where('id', '>', 2)->get();

        return view('colaboradores.edit-colaborator', compact('colaborador', 'departments'));
    }

    public function update(Request $request, $id)
    {
        Gate::authorize('rh');

        $id = decrypt($id);

        $colaborador = User::findOrFail($id);

        // validação dos dados do formulário
        $request->validate([
            'select_department' => 'required|exists:departments,id',
            'address' => 'required|string|max:255',
            'cep' => 'required|string|max:10',
            'city' => 'required|string|max:50',
            'phone' => 'required|string|max:20',
            'salary' => 'required|decimal:2',
            'admission_date' => 'required|date',
        ]);

        // atualização do departamento do colaborador
        $colaborador->update([
            'department_id' => $request->select_department,
        ]);

        // atualização dos detalhes do colaborador RH, na tabela user_details
        $colaborador->detail->update([
            'address' => $request->address,
            'cep' => $request->cep,
            'city' => $request->city,
            'phone' => $request->phone,
            'salary' => $request->salary,
            'admission_date' => $request->admission_date,
        ]);



        return redirect()->route('funcionarios.index')->with('success', 'Colaborador atualizado com sucesso.');
    }

    public function show($id)
    {
        // verificar se o usuario tem permisao de adm
        Gate::authorize('rh');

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
        Gate::authorize('rh');

        $id = decrypt($id);

        $colaborador = User::findOrFail($id);

        return View('colaboradores.delete-funcionarios-confirm', compact('colaborador'));
    }

    public function destroy($id)
    {
        Gate::authorize('rh');

        $id = decrypt($id);

        $colaborador = User::findOrFail($id);

        $colaborador->delete();

        return redirect()->route('funcionarios.index')->with('success', 'Colaborador RH excluído com sucesso.');
    }

    public function restore($id)
    {
        Gate::authorize('rh');

        $id = decrypt($id);

        $colaborador = User::withTrashed()->findOrFail($id);

        $colaborador->restore();

        return redirect()->route('funcionarios.index')->with('success', 'Colaborador RH restaurado com sucesso.');

    }
}
