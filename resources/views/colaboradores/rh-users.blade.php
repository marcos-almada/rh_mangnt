<x-layout-app page-title="Recursos Humanos">

    <div class="w-100 p-4">

        <h3>Recursos Humanos - Colaboradores</h3>

        <hr>

        @if ($colaboradores->count() == 0)
            <div class="text-center my-5">
                <p>Nenhum colaborador encontrado.</p>
                <a href="{{ route('rh-users.create') }}" class="btn btn-app btn-primary-app">Adicionar novo colaborador</a>
            </div>
        @else

            <div class="mb-3">
                <a href="{{ route('rh-users.create') }}" class="btn btn-app btn-primary-app">Adicionar novo colaborador</a>
            </div>

            <table class="table" id="table">
                <thead class="table-light">
                    <th>ID</th>
                    <th>Nome</th>
                    <th>Email</th>
                    <th>Salario</th>
                    <th>Função</th>
                    <th>Permissões</th>
                    <th>Data de Admissão</th>
                    <th>Cidade</th>
                    <th></th>
                </thead>
                <tbody>
                    @foreach ($colaboradores as $colaborador)

                        <tr>
                            <td>{{ $colaborador->id }}</td>
                            <td>{{ $colaborador->name }}</td>
                            <td>{{ $colaborador->email }}</td>
                            <td>R$ {{ $colaborador->detail->salary ?? 'N/A' }}</td>
                            <td>{{ $colaborador->role }}</td>


                            {{-- // resolver erro ao exibir permissoes vazias que so tem um valor no array --}}

                            <td>{{implode(',', $colaborador->permissions ?? []) }}</td>
                            <td>{{ $colaborador->detail->admission_date ?? 'N/A' }}</td>
                            <td>{{ $colaborador->detail->city ?? 'N/A' }}</td>

                            <td>

                                <div class="d-flex gap-3 justify-content-end">
                                    <a href="{{ route('rh-users.edit', encrypt($colaborador->id)) }}" class="btn btn-sm btn-edit ms-3"><i class="fa-regular fa-pen-to-square me-2"></i>Editar</a>
                                    <a href="{{ route('rh-users.delete', encrypt($colaborador->id)) }}" class="btn btn-sm btn-delete ms-3"><i class="fa-regular fa-trash-can me-2"></i>Excluir</a>
                                </div>

                                <div class="d-flex gap-3 justify-content-end">

                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif

        @if (session('success'))
            <div class="alert alert-success mt-3 w-50 mx-auto text-center">
                {{ session('success') }}
            </div>
        @endif




    </div>

</x-layout-app>
