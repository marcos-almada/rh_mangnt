<x-layout-app page-title="Departamentos">

    <div class="w-100 p-4">

        <h3>Departamentos</h3>

        <hr>

        @if ($departments->count() == 0)
            <div class="text-center my-5">
                <p>Nenhum departamento encontrado.</p>
                <a href="{{ route('departments.create') }}" class="btn btn-color-1">Criar um novo departamento</a>
            </div>
        @else

            <div class="mb-3">
                <a href="{{ route('departments.create') }}" class="btn btn-color-1 ">Criar um novo departamento</a>
            </div>

            <table class="table w-50" id="table">
                <thead class="table-light">
                    <th>ID</th>
                    <th>Departamento</th>
                    <th></th>
                </thead>
                <tbody>
                    @foreach ($departments as $department)

                        <tr>
                            <td>{{ $department->id }}</td>
                            <td>{{ $department->name }}</td>
                            <td>

                                <div class="d-flex gap-3 justify-content-end">
                                    @if (in_array($department->id, [1,2]))
                                        <i class="fa-solid fa-lock"></i>
                                    @else
                                        <a href="{{ route('departments.edit', encrypt($department->id)) }}" class="btn btn-sm btn-outline-dark ms-3"><i class="fa-regular fa-pen-to-square me-2"></i>Editar</a>
                                        <a href="{{ route('departments.delete', encrypt($department->id)) }}" class="btn btn-sm btn-outline-dark ms-3"><i class="fa-regular fa-trash-can me-2"></i>Excluir</a>
                                    @endif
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
