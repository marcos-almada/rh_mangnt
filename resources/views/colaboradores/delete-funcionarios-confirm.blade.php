<x-layout-app page-title="Excluir colaborador">

    <div class="w-50 p-4">

        <h3>Excluir colaborador</h3>
        <hr>

        <p>Tem certeza de que deseja excluir este colaborador?</p>

        <div class="text-center">
            <h3 class="my-5">{{ $colaborador->name }}</h3>
            <a href="{{ route('funcionarios.index') }}" class="btn btn-secondary-app">Não</a>
            <form action="{{ route('funcionarios.destroy', encrypt($colaborador->id)) }}" method="POST" class="d-inline">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-delete">Sim</button>
            </form>
        </div>

    </div>

</x-layout-app>
