<div class="d-flex flex-column sidebar bg-color-3 bg-color-sidebar sidebar">

    <a href="{{ route('home') }}"><i class="fas fa-home me-3"></i>Home</a>

    @can('admin')
        <a href="{{ route('colaboradores.index') }}" class=""><i class="fas fa-users me-3"></i>Colaboradores</a>
        <a href="{{ route('rh-users.index') }}" class=""><i class="fas fa-user-gear me-3"></i>RH Colaboradores</a>
        <a href="{{ route('departments.index') }}" class=""><i class="fas fa-industry me-3"></i>Departamentos</a>
    @endcan

    <hr>

    <a href="{{ route('user.profile') }}" class=""><i class="fas fa-cog me-3"></i>Perfil</a>

    <hr>

    {{-- logout --}}
    <div class="text-center mt-3">
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="btn btn-sm btn-outline-danger btn-danger-app">
                <i class="fas fa-sign-out-alt me-2"></i>Sair
            </button>
        </form>
    </div>

</div>
