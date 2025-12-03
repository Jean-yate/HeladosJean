@extends('layouts.dashboardempleado')

@section('title', 'Dashboard Empleado')

@section('content')
<section id="dashboard">
    <h1 class="text-3xl font-bold text-gray-800 mb-6">📊 Dashboard Empleado</h1>

    <!-- Contadores generales -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-10">
        <div class="bg-white p-6 rounded shadow">
            <p class="text-gray-500">Clientes</p>
            <h2 class="text-2xl font-bold">{{ $totalClientes }}</h2>
        </div>
        <div class="bg-white p-6 rounded shadow">
            <p class="text-gray-500">Productos</p>
            <h2 class="text-2xl font-bold">{{ $totalProductos }}</h2>
        </div>
        <div class="bg-white p-6 rounded shadow">
            <p class="text-gray-500">Distribuidores</p>
            <h2 class="text-2xl font-bold">{{ $totalDistribuidores }}</h2>
        </div>
        <div class="bg-white p-6 rounded shadow">
            <p class="text-gray-500">Tipos de Producto</p>
            <h2 class="text-2xl font-bold">{{ $totalTipos }}</h2>
        </div>
    </div>

    <!-- Sección de Productos -->
    <section class="mb-10">
        <h2 class="text-2xl font-semibold mb-4">🍦 Productos</h2>
        <table class="w-full table-auto bg-black text-white rounded shadow">
            <thead>
                <tr class="bg-gray-800 text-left">
                    <th class="px-4 py-2">Nombre</th>
                    <th class="px-4 py-2">Tipo</th>
                    <th class="px-4 py-2">Distribuidor</th>
                    <th class="px-4 py-2">Precio</th>
                </tr>
            </thead>
            <tbody>
                @foreach($productos as $producto)
                <tr class="border-t border-gray-700">
                    <td class="px-4 py-2">{{ $producto->nom_prod }}</td>
                    <td class="px-4 py-2">{{ $producto->tipo->nom_tipoprod ?? 'N/A' }}</td>
                    <td class="px-4 py-2">{{ $producto->distribuidor->nom_dis ?? 'N/A' }}</td>
                    <td class="px-4 py-2">${{ $producto->pre_prod }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </section>

    <!-- Distribuidores -->
    <section class="mb-10">
        <h2 class="text-2xl font-semibold mb-4">🚚 Distribuidores</h2>
        <ul class="list-disc pl-5">
            @foreach($distribuidores as $dist)
                <li>{{ $dist->nom_dis }}</li>
            @endforeach
        </ul>
    </section>

    <!-- Tipos de Producto -->
    <section class="mb-10">
        <h2 class="text-2xl font-semibold mb-4">🏷️ Tipos de Producto</h2>
        <ul class="list-disc pl-5">
            @foreach($tipos as $tipo)
                <li>{{ $tipo->nom_tipoprod }}</li>
            @endforeach
        </ul>
    </section>
</section>
@endsection
