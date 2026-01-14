<x-layout-app pageTitle="Home">

    <h1 class="text-2xl font-bold mb-6 text-center">DENTRO DO APP - Home</h1>

    {{-- @php
        dump(auth()->user());
    @endphp --}}

    @can('admin')

        <div class="alert alert-info text-center">
            <strong>Bem-vindo, Administrador!</strong> Você tem acesso total ao sistema.
        </div>

    @endcan


</x-layout-app>
