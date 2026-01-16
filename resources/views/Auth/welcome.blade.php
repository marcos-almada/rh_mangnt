<x-layout-guest pageTitle="Bem-vindo ao Sistema de Gestão de RH">

    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col">

                {{-- logo --}}
                <div class="text-center mb-5">
                    <img src="{{ asset('assets/images/logo.png') }}" alt="Logo" width="200px">
                </div>

                {{-- Mensagem de boas-vindas --}}
                <div class="card p-5">
                    <p class="text-center">
                        Bem-vindo, <strong>{{ $user->name }}</strong>!
                    </p>
                    <p class="text-center">
                        Sua conta foi criada com sucesso!
                    </p>
                    <p class="text-center">
                        Voce pode fazer login clicando no botão abaixo:
                    </p>
                    <div class="d-flex justify-content-center align-items-center ">
                        <a href="{{ route('login') }}" class="btn btn-primary px-4">Fazer Login</a>
                    </div>

            </div>
        </div>
    </div>

</x-layout-guest>
