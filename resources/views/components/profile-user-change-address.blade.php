<div class="col-4">
    <div class="border p-5 shadow-sm">
        <form action="{{ route('user.profile.update-user-address') }}" method="post">
            @csrf
            @method('PUT')

            <h3>Alterar dados de endereço</h3>

            <div class="mb-3">
                <label for="address" class="form-label">Endereço</label>
                <input type="text" name="address" id="address" class="form-control" value="{{ old('address', auth()->user()->detail->address ?? '') }}">
                @error('address')
                    <div class="text-danger mt-1">{{ $message }}</div>
                @enderror
            </div>

            <div class="d-flex">
                <div class="mb-3 me-2 w-50">
                    <label for="cep" class="form-label">Cep</label>
                    <input type="text" name="cep" id="cep" class="form-control" value="{{ old('cep', auth()->user()->detail->cep ?? '') }}">
                    @error('cep')
                        <div class="text-danger mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3 w-50 ">
                    <label for="city" class="form-label">Cidade</label>
                    <input type="text" name="city" id="city" class="form-control" value="{{ old('city', auth()->user()->detail->city ?? '') }}">
                    @error('city')
                        <div class="text-danger mt-1">{{ $message }}</div>
                    @enderror
                </div>
            </div>
            <div class="mb-3">
                <label for="phone" class="form-label">Telefone</label>
                <input type="text" name="phone" id="phone" class="form-control" value="{{ old('phone', auth()->user()->detail->phone ?? '') }}">
                @error('phone')
                    <div class="text-danger mt-1">{{ $message }}</div>
                @enderror
            </div>

            <div class="text-center">
                <button type="submit" class="btn btn-primary-app">Atualizar dados do usuário</button>
            </div>

        </form>

        @if (session('success_change_address'))
            <div class="alert alert-success mt-3">
                {{ session('success_change_address') }}
            </div>
        @endif
    </div>
</div>
