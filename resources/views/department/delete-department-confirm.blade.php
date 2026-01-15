<x-layout-app page-title="Excluir departamento">

    <div class="w-25 p-4">

        <h3>Excluir departamento</h3>

        <hr>

        <p>Tem certeza de que deseja excluir este departamento?</p>

        <div class="text-center">
            <h3 class="my-5">{{ $department->name }}</h3>
            <a href="{{ route('departments.index') }}" class="btn btn-secondary px-5">Não</a>
            <form action="{{ route('departments.destroy', encrypt($department->id)) }}" method="POST" class="d-inline">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger px-5">Sim</button>
            </form>
        </div>

    </div>

</x-layout-app>
