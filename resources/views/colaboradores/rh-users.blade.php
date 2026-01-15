<x-layout-app page-title="Recursos Humanos">

    <div class="w-100 p-4">

        <h3>Recursos Humanos - Colaboradores</h3>

        <hr>

        @if ($colaboradores->count() == 0)
            <div class="text-center my-5">
                <p>Nenhum colaborador encontrado.</p>
                <a href="{{ route('rh-users.create') }}" class="btn btn-color-1">Adicionar novo colaborador</a>
            </div>
        @else

            <div class="mb-3">
                <a href="{{ route('rh-users.create') }}" class="btn btn-color-1 ">Adicionar novo colaborador</a>
            </div>

            <table class="table w-50" id="table">
                <thead class="table-light">
                    <th>Nome</th>
                    <th>Email</th>
                    <th>Permissões</th>
                    <th></th>
                </thead>
                <tbody>
                    @foreach ($colaboradores as $colaborador)

                        <tr>
                            <td>{{ $colaborador->name }}</td>
                            <td>{{ $colaborador->email }}</td>

                            @php
                                $permisions = json_decode($colaborador->permissions)
                            @endphp
                            {{-- // resolver erro ao exibir permissoes vazias que so tem um valor no array --}}

                            <td>{{implode($permisions, ', ') }}</td>

                            <td>

                                <div class="d-flex gap-3 justify-content-end">
                                    <a href="{{ route('rh-users.edit', encrypt($colaborador->id)) }}" class="btn btn-sm btn-outline-dark"><i class="fa-regular fa-pen-to-square me-2"></i>Editar</a>
                                    <a href="{{ route('rh-users.delete', encrypt($colaborador->id)) }}" class="btn btn-sm btn-outline-dark"><i class="fa-regular fa-trash-can me-2"></i>Excluir</a>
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
            <div class="alert alert-success mt-3 w-50">
                {{ session('success') }}
            </div>
        @endif




    </div>

</x-layout-app>
