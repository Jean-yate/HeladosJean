@extends('layouts.dashboard') <!-- Sidebar incluido -->

@section('title', 'Dashboard Admin')

@section('content')
<section id="dashboard" class="p-6 bg-gray-900 min-h-screen text-white">
    <h1 class="text-3xl font-bold mb-6">📊 Dashboard</h1>
    
    <!-- Contadores generales -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-10">
        <div class="bg-gray-800 p-6 rounded shadow">
            <p class="text-gray-300">Usuarios registrados</p>
            <h2 class="text-2xl font-bold">{{ $totalUsuarios }}</h2>
        </div>
        <div class="bg-gray-800 p-6 rounded shadow">
            <p class="text-gray-300">Clientes</p>
            <h2 class="text-2xl font-bold">{{ $totalClientes }}</h2>
        </div>
        <div class="bg-gray-800 p-6 rounded shadow">
            <p class="text-gray-300">Empleados</p>
            <h2 class="text-2xl font-bold">{{ $totalEmpleados }}</h2>
        </div>
        <div class="bg-gray-800 p-6 rounded shadow">
            <p class="text-gray-300">Productos</p>
            <h2 class="text-2xl font-bold">{{ $totalProductos }}</h2>
        </div>
    </div>

    <!-- Sección de Usuarios -->
    <section class="mb-10">
        <h2 class="text-2xl font-semibold mb-4">👥 Usuarios</h2>
        <table class="w-full table-auto bg-gray-800 rounded shadow">
            <thead>
                <tr class="bg-gray-700 text-left text-white">
                    <th class="px-4 py-2">Nombre</th>
                    <th class="px-4 py-2">Apellido</th>
                    <th class="px-4 py-2">Correo</th>
                    <th class="px-4 py-2">Rol</th>
                </tr>
            </thead>
            <tbody>
                @foreach($usuarios as $usuario)
                <tr class="border-t border-gray-600">
                    <td class="px-4 py-2">{{ $usuario->nom_us }}</td>
                    <td class="px-4 py-2">{{ $usuario->ape_us }}</td>
                    <td class="px-4 py-2">{{ $usuario->corr_us }}</td>
                    <td class="px-4 py-2">
                        @if($usuario->id_rolFK == 1) Admin
                        @elseif($usuario->id_rolFK == 2) Empleado
                        @elseif($usuario->id_rolFK == 3) Cliente
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </section>

    <!-- Sección de Productos -->
    <section class="mb-10">
        <h2 class="text-2xl font-semibold mb-4">🍦 Productos</h2>
        <table class="w-full table-auto bg-gray-800 rounded shadow">
            <thead>
                <tr class="bg-gray-700 text-left text-white">
                    <th class="px-4 py-2">Nombre</th>
                    <th class="px-4 py-2">Tipo</th>
                    <th class="px-4 py-2">Distribuidor</th>
                    <th class="px-4 py-2">Precio</th>
                </tr>
            </thead>
            <tbody>
                @foreach($productos as $producto)
                <tr class="border-t border-gray-600">
                    <td class="px-4 py-2">{{ $producto->nom_prod }}</td>
                    <td class="px-4 py-2">{{ $producto->tipo->nom_tipoprod ?? 'N/A' }}</td>
                    <td class="px-4 py-2">{{ $producto->distribuidor->nom_dis ?? 'N/A' }}</td>
                    <td class="px-4 py-2">${{ $producto->pre_prod }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </section>

    <!-- Sección de Distribuidores -->
    <section class="mb-10">
        <h2 class="text-2xl font-semibold mb-4">🚚 Distribuidores</h2>
        <ul class="list-disc pl-5">
            @foreach($distribuidores as $dist)
                <li>{{ $dist->nom_dis }}</li>
            @endforeach
        </ul>
    </section>

    <!-- Sección de Tipos -->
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
