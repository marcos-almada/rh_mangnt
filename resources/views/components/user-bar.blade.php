<div class="d-flex justify-content-between bg-color-user-bar text-white py-2 px-3 user-bar-container">

    <!-- logo -->
    <div class="d-flex align-items-center">
        <a href="{{ route('home') }}">
            <img src="{{ asset('assets/images/favicon.png') }}" alt="logo" width="50px" class="img-fluid">
        </a>
        <h4 class="ms-3 name-color-1 m-0 p-0">
            {{ env('APP_NAME') }}
        </h4>
    </div>

    <!-- user -->
    <div class="d-flex align-items-center">
        {{-- <i class="fas fa-user-circle me-3"></i> --}}
        <i class="fa-solid fa-user m-3" style="color: #1e3a8a;"></i>
        <a href="{{ route('user.profile') }}" class="name-color-1 me-3">
            {{ auth()->user()->name }}
        </a>

        {{-- logout --}}
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="btn btn-danger btn-sm">
                <i class="fas fa-sign-out-alt"></i>
            </button>
        </form>


    </div>

</div>
