<x-layout-app page-title="Delete RH colaborator">

    <div class="w-25 p-4">

        <h3>Excluir colaborador RH</h3>
        <hr>

        <p>Tem certeza de que deseja excluir este colaborador?</p>

        <div class="text-center">
            <h3 class="my-5">{{ $colaborador->name }}</h3>
            <a href="{{ route('rh-users.index') }}" class="btn btn-secondary-app px-5">Não</a>
            <form action="{{ route('rh-users.destroy', encrypt($colaborador->id)) }}" method="POST" class="d-inline">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-delete px-5">Sim</button>
            </form>
        </div>

    </div>

</x-layout-app>
