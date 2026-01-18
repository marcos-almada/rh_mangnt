<x-layout-app page-title="Colaboradores">

    <div class="w-100 p-4">

        <h3>Todos os Colaboradores</h3>
        <hr>

        @if ($colaboradores->count() == 0)
            <div class="text-center my-5">
                <p>Nenhum colaborador encontrado.</p>
                <a href="{{ route('funcionarios.create') }}" class="btn btn-app btn-primary-app">Adicionar novo
                    colaborador</a>
            </div>
        @else
            <div class="mb-3">
                <a href="{{ route('funcionarios.create') }}" class="btn btn-app btn-primary-app">Adicionar novo
                    colaborador</a>
            </div>
            <div class="table-responsive">

                <table class="table table-hover text-nowrap align-middle" id="table">
                    <thead class="table-light">
                        <tr>
                            <th>ID</th>
                            <th>Nome</th>
                            <th>Email</th>
                            <th class="text-center">Ativo</th>
                            <th>Departamento</th>
                            <th>Função</th>
                            <th>Data de Admissão</th>
                            <th>Salário</th>
                            <th class="text-end">Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($colaboradores as $colaborador)
                            <tr>
                                <td>{{ $colaborador->id }}</td>
                                <td>{{ $colaborador->name }}</td>
                                <td>{{ $colaborador->email }}</td>

                                <td class="text-center">
                                    @empty($colaborador->email_verified_at)
                                        <span class="badge bg-danger">Não</span>
                                    @else
                                        <span class="badge bg-success">Sim</span>
                                    @endempty
                                </td>

                                <td>{{ $colaborador->department->name ?? 'N/A' }}</td>
                                <td>{{ ucfirst($colaborador->role ?? 'N/A') }}</td>

                                {{-- FORMATAÇÃO DE DATA BRASILEIRA --}}
                                <td>
                                    {{ $colaborador->detail && $colaborador->detail->admission_date
                                        ? \Carbon\Carbon::parse($colaborador->detail->admission_date)->format('d/m/Y')
                                        : 'N/A' }}
                                </td>

                                <td>
                                    R$ {{ number_format($colaborador->detail->salary ?? 0, 2, ',', '.') }}
                                </td>


                                <td class="text-end">
                                    <div class="d-flex gap-2 justify-content-end">

                                        @empty($colaborador->deleted_at)
                                            <a href="{{ route('funcionarios.edit', encrypt($colaborador->id)) }}"
                                                class="btn btn-sm btn-secondary-app">
                                                <i class="fas fa-edit me-1"></i> Editar
                                            </a>
                                            <a href="{{ route('funcionarios.show', encrypt($colaborador->id)) }}"
                                                class="btn btn-sm btn-edit">
                                                <i class="fas fa-eye me-1"></i> Detalhes
                                            </a>
                                            <a href="{{ route('funcionarios.delete', encrypt($colaborador->id)) }}"
                                                class="btn btn-sm btn-delete">
                                                <i class="fa-regular fa-trash-can me-1"></i> Excluir
                                            </a>
                                        @else
                                            <form action="{{ route('funcionarios.restore', encrypt($colaborador->id)) }}" method="POST">
                                                @csrf
                                                @method('PATCH')

                                                <button type="submit" class="btn btn-sm btn-secondary-app" title="Restaurar">
                                                    <i class="fas fa-trash-restore"></i> Restaurar
                                                </button>
                                            </form>
                                        @endempty
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
        @if (session('success'))
            <div class="alert alert-success mt-3 w-50 mx-auto text-center">
                {{ session('success') }}
            </div>
        @endif

    </div>

</x-layout-app>
