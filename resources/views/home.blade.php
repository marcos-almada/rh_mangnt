<x-layout-app pageTitle="Home">


    <div class="w-100 p-4">

        <h3>Home</h3>
        <hr>

        <div class="d-flex">
            <x-info-title-value item-Title="Total Colaboradores" :item-Value="$data['total_colaboradores']" />
            <x-info-title-value item-Title="Total Colaboradores Eliminados" :item-Value="$data['total_colaboradores_eliminados']" />
            <x-info-title-value item-Title="Total Salários" :item-Value="$data['total_salarios']" />
        </div>

        <hr>

        <div class="d-flex">
            <x-info-title-collection item-Title="Total Colaboradores por Departamento" :collection="$data['total_colaboradores_departamento']" />
            <x-info-title-collection item-Title="Total Salários por Departamento" :collection="$data['total_salarios_departamento']" />
        </div>


    </div>


</x-layout-app>
