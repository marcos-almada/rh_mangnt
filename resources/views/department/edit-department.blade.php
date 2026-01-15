<x-layout-app page-title="Editar Departamento">

    <div class="w-25 p-4">

        <h3>Editar Departamento</h3>
        <hr>

        <form action="{{ route('departments.update', $department->id) }}" method="post">
            @method('put')
            @csrf

            <input type="hidden" name="id" value="{{ $department->id }}">
            <div class="mb-3">
                <label for="name" class="form-label">Nome do Departamento</label>
                <input type="text" class="form-control" id="name" name="name" required value="{{ $department->name }}">
                @error('name')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <a href="{{ route('departments.index') }}" class="btn btn-secondary me-2">Cancelar</a>
                <button type="submit" class="btn btn-primary">Atualizar Departamento</button>
            </div>

        </form>

    </div>



</x-layout-app>
