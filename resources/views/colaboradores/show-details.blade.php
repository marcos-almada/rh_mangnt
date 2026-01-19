<x-layout-app page-title="Detalhes do Colaborador">

    <div class="w-100 p-4">

        <h3>Detalhes do Colaborador</h3>

        <hr>

        <div class="container-fluid">
            <div class="row mb-3">

                <div class="col">

                    <p>Nome: <strong>{{ $colaborador->name }}</strong></p>
                    <p>Email: <strong>{{ $colaborador->email }}</strong></p>
                    <p>Função: <strong>{{ $colaborador->role }}</strong></p>
                    <p>Permissões: </p>

                    <!-- permissions -->
                    <ul>
                        @foreach ($colaborador->permissions as $permission)
                            <li>{{ $permission}}</li>
                        @endforeach
                    </ul>

                    <p>Departamento: <strong>{{ $colaborador->department->name ?? 'N/A' }}</strong></p>
                    <p>Ativo:
                        @empty($colaborador->email_verified_at)
                            <span class="badge bg-danger">Não</span>
                        @else
                            <span class="badge bg-success">Sim</span>
                        @endempty
                    </p>
                </div>

                <div class="col">
                    <p>Endereço: <strong>{{ $colaborador->detail->address ?? 'N/A' }}</strong></p>
                    <p>CEP: <strong>{{ $colaborador->detail->cep ?? 'N/A' }}</strong></p>
                    <p>Cidade: <strong>{{ $colaborador->detail->city ?? 'N/A' }}</strong></p>
                    <p>Telefone: <strong>{{ $colaborador->detail->phone ?? 'N/A' }}</strong></p>
                    <p>Data de admissão: <strong>{{ $colaborador->detail->admission_date ?? 'N/A' }}</strong></p>
                    <p>Salário: <strong>{{ $colaborador->detail->salary ?? 'N/A' }}</strong></p>
                </div>
            </div>
        </div>

        @if (Auth::user()->role != 'colaborador')
             <a onclick="window.history.back()" class="btn btn-app btn-secondary-app"><i class="fas fa-arrow-left me-2"></i>Voltar</a>
        @endif


    </div>

</x-layout-app>
