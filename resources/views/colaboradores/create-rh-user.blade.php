<x-layout-app page-title="Novo colaborador RH">

    <div class="w-100 p-4">

        <div class="container-fluid">
            <div class="row">
                <div class="col-4">

                    <h3>Novo Colaborador RH</h3>

                    <hr>

                    <form action="{{ route('rh-users.store') }}" method="post">
                        @method('put')

                        @csrf

                        <div class="mb-3">
                            <label for="name" class="form-label">Nome</label>
                            <input type="text" class="form-control" id="name" name="name" required>
                            @error('name')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" class="form-control" id="email" name="email" required>
                            @error('email')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="select_department">Departamento</label>
                            <select class="form-select" id="department" name="department">
                                @foreach ($departments as $department)
                                    <option value="{{ $department->id }}">{{ $department->name }}</option>
                                @endforeach
                            </select>
                            @error('department')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>


                        <p class="mb-3">Perfil: <strong>Recursos Humanos</strong></p>

                        <div class="mb-3">
                            <a href="{{ route('rh-users.index') }}" class="btn btn-outline-danger me-3">Cancelar</a>
                            <button type="submit" class="btn btn-primary">Criar colaborador</button>
                        </div>

                    </form>

                </div>
            </div>
        </div>


    </div>

</x-layout-app>
