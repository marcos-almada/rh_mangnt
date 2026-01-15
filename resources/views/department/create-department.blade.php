<x-layout-app page-title="Novo Departamento">

    <div class="w-25 p-4">

        <h3>Novo Departamento</h3>

        <hr>

        <form action="{{ route('departments.store') }}" method="post">
            @csrf

            <div class="mb-3">
                <label for="name" class="form-label">Nome do Departamento</label>
                <input type="text" class="form-control" id="name" name="name" required>
                @error('name')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <a href="{{ route('departments.index') }}" class="btn btn-secondary me-2">Cancelar</a>
                <button type="submit" class="btn btn-primary">Criar Departamento</button>
            </div>

        </form>

    </div>



</x-layout-app>
