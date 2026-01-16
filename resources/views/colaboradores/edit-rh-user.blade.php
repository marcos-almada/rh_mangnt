<x-layout-app page-title="Editar Colaborador de Recursos Humanos">

    <div class="w-100 p-4">

        <h3>Editar Colaborador de Recursos Humanos</h3>
        <hr>

        <form action="{{ route('rh-users.update', encrypt($colaborador->id)) }}" method="post">
            @method('PUT')

            @csrf

            <input type="hidden" name="user_id" value="{{ encrypt($colaborador->id) }}">
            <div class="container-fluid">
                <div class="row gap-3">

                    {{-- user --}}
                    <div class="col border border-black p-4">

                        <div class="mb-3">
                            <label for="name" class="form-label">Nome  <i class="fa-solid fa-lock" ></i></label>
                            <input type="text" class="form-control bg-light" id="name" name="name" value="{{ old('name', $colaborador->name) }}" readonly>
                            @error('name')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="email" class="form-label">Email  <i class="fa-solid fa-lock" ></i></label>
                            <input type="email" class="form-control bg-light" id="email" name="email" value="{{ old('email', $colaborador->email) }}" readonly>
                            @error('email')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>

                        <p class="mb-3">Perfil: <strong>Recursos Humanos</strong></p>
                        <hr>

                    </div>

                    {{-- user details --}}
                    <div class="col border border-black p-4">

                        <div class="mb-3">
                            <label for="address" class="form-label">Endereço</label>
                            <input type="text" class="form-control" id="address" name="address" value="{{ old('address', $colaborador->detail->address) }} ">
                            @error('address')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row">
                            <div class="col">
                                <div class="mb-3">
                                    <label for="cep" class="form-label">CEP</label>
                                    <input type="text" class="form-control" id="cep" name="cep" value="{{ old('cep', $colaborador->detail->cep) }}">
                                    @error('cep')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col">
                                <div class="mb-3">
                                    <label for="city" class="form-label">Cidade</label>
                                    <input type="text" class="form-control" id="city" name="city" value="{{ old('city', $colaborador->detail->city) }}">
                                    @error('city')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col">
                                <div class="mb-3">
                                    <label for="phone" class="form-label">Telefone</label>
                                    <input type="text" class="form-control" id="phone" name="phone" value="{{ old('phone', $colaborador->detail->phone) }}">
                                    @error('phone')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col">
                                <div class="mb-3">
                                    <label for="salary" class="form-label">Salário</label>
                                    <input type="number" class="form-control" id="salary" name="salary" step=".01" placeholder="0,00" value="{{ old('salary', $colaborador->detail->salary) }}">
                                    @error('salary')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col">
                                <div class="mb-3">
                                    <label for="admission_date" class="form-label">Data de Admissão</label>
                                    <input type="date" class="form-control" id="admission_date" name="admission_date" placeholder="" value="{{ old('admission_date', $colaborador->detail->admission_date) }}">
                                    @error('admission_date')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                    </div>

                </div>

                <div class="mt-3">
                    <a href="{{ route('rh-users.index') }}" class="btn btn-outline-danger btn-secondary-app me-3">Cancelar</a>
                    <button type="submit" class="btn btn-primary-app">Atualizar colaborador</button>
                </div>

            </div>

        </form>

    </div>

</x-layout-app>
