<x-layout-app page-title="Detalhes do Colaborador">

    <div class="w-100 p-4">

        <h3>Detalhes do Colaborador</h3>

        <hr>

        <div class="container-fluid">
            <div class="row mb-3">

                <div class="col">

                    <p>Nome: <strong>{{ $colaboradores->name }}</strong></p>
                    <p>Email: <strong>{{ $colaboradores->email }}</strong></p>
                    <p>Função: <strong>{{ $colaboradores->role }}</strong></p>
                    <p>Permissões: </p>

                    <!-- permissions -->
                    <ul>
                        @foreach ($colaboradores->permissions as $permission)
                            <li>{{ $permission}}</li>
                        @endforeach
                    </ul>

                    <p>Departamento: <strong>{{ $colaboradores->department->name ?? 'N/A' }}</strong></p>
                    <p>Ativo:
                        @empty($colaboradores->email_verified_at)
                            <span class="badge bg-danger">Não</span>
                        @else
                            <span class="badge bg-success">Sim</span>
                        @endempty
                    </p>
                </div>

                <div class="col">
                    <p>Endereço: <strong>{{ $colaboradores->detail->address ?? 'N/A' }}</strong></p>
                    <p>CEP: <strong>{{ $colaboradores->detail->cep ?? 'N/A' }}</strong></p>
                    <p>Cidade: <strong>{{ $colaboradores->detail->city ?? 'N/A' }}</strong></p>
                    <p>Telefone: <strong>{{ $colaboradores->detail->phone ?? 'N/A' }}</strong></p>
                    <p>Data de admissão: <strong>{{ $colaboradores->detail->admission_date ?? 'N/A' }}</strong></p>
                    <p>Salário: <strong>{{ $colaboradores->detail->salary ?? 'N/A' }}</strong></p>
                </div>
            </div>
        </div>

        <a href="{{ route('colaboradores.index') }}" class="btn-app btn-secondary-app"><i class="fas fa-arrow-left me-2"></i>Voltar</a>

    </div>

</x-layout-app>
