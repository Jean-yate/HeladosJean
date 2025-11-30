@extends('layouts.dashboardempleado')

@section('title', 'Productos')

@section('content')
<section id="productos">
    <h1 class="text-3xl font-bold text-gray-800 mb-6">🍦 Productos</h1>

    <a href="{{ route('empleado.productos.create') }}" class="bg-green-600 hover:bg-green-500 text-white px-4 py-2 rounded mb-4 inline-block">
        ➕ Crear Producto
    </a>

    <table class="w-full table-auto bg-black text-white rounded shadow">
        <thead>
            <tr class="bg-gray-800 text-left">
                <th class="px-4 py-2">Nombre</th>
                <th class="px-4 py-2">Tipo</th>
                <th class="px-4 py-2">Distribuidor</th>
                <th class="px-4 py-2">Precio</th>
                <th class="px-4 py-2">Acciones</th>
            </tr>
        </thead>
        <tbody>
            @foreach($productos as $producto)
            <tr class="border-t border-gray-700">
                <td class="px-4 py-2">{{ $producto->nom_prod }}</td>
                <td class="px-4 py-2">{{ $producto->tipo->nom_tipoprod ?? 'N/A' }}</td>
                <td class="px-4 py-2">{{ $producto->distribuidor->nom_dis ?? 'N/A' }}</td>
                <td class="px-4 py-2">${{ number_format($producto->pre_prod, 0, ',', '.') }}</td>
                <td class="px-4 py-2 flex gap-2">
                    <!-- Solo botón de editar -->
                    <a href="{{ route('empleado.productos.edit', $producto->id_prodPK) }}" class="bg-yellow-400 hover:bg-yellow-300 text-white px-3 py-1 rounded">✏️ Editar</a>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <!-- Mensaje de éxito -->
    @if(session('success'))
        <div id="success-message" class="fixed top-5 right-5 bg-green-600 text-white px-4 py-2 rounded shadow">
            {{ session('success') }}
        </div>
        <script>
            setTimeout(function() {
                let msg = document.getElementById('success-message');
                if(msg) msg.remove();
            }, 3000);
        </script>
    @endif
</section>
@endsection
