<x-layout-app page-title="Perfil de Usuario">
    <div class="w-100 p-4">

        <h3>Perfil de Usuario</h3>
        <hr>

        <x-profile-user-data />

        <hr>

        <div class="container-fluid m-0 p-0 mt-5">
            <div class="row">
                <x-profile-user-change-password />

                {{-- component: name - email --}}

                <x-profile-user-change-data />

                {{-- component: address --}}
                <x-profile-user-change-address />

            </div>
        </div>

    </div>

</x-layout-app>
