<x-layout-app pageTitle="Home">


    <div class="w-100 p-4">

        <h3>Home</h3>
        <hr>

        <x-info-title-value item-Title="Total Colaboradores" :item-Value="$data['total_colaboradores']" />
        <x-info-title-value item-Title="Total Colaboradores Eliminados" :item-Value="$data['total_colaboradores_eliminados']" />
        <x-info-title-value item-Title="Total Salários" :item-Value="$data['total_salarios']" />

    </div>


</x-layout-app>
