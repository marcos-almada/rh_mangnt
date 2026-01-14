<x-layout-app pageTitle="Home">

    <h1 class="text-2xl font-bold mb-6 text-center">DENTRO DO APP - Home</h1>

    {{-- @php
        dump(auth()->user());
    @endphp --}}

    <div class="bg-white p-5 rounded-lg shadow-md text-center">
        <h1>Usuário: {{ auth()->user()->name }}</h1>
        <h2>Email: {{ auth()->user()->email }}</h2>

    </div>

</x-layout-app>
