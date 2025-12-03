@extends('layouts.dashboardempleado')

@section('title', 'Usuarios')

@section('content')
<section id="usuarios">
    <h1 class="text-3xl font-bold text-gray-800 mb-6">👥 Usuarios</h1>

    <a href="{{ route('empleado.usuarios.create') }}" class="bg-green-600 hover:bg-green-500 text-white px-4 py-2 rounded mb-4 inline-block">
        ➕ Crear Usuario
    </a>

    <table class="w-full table-auto bg-black text-white rounded shadow">
        <thead>
    <tr class="bg-gray-800 text-left">
        <th class="px-4 py-2">Nombre</th>
        <th class="px-4 py-2">Apellido</th>
        <th class="px-4 py-2">Correo</th>
        <th class="px-4 py-2">Teléfono</th>
        <th class="px-4 py-2">Rol</th>
    </tr>
</thead>
<tbody>
    @foreach($usuarios as $usuario)
    <tr class="border-t border-gray-700">
        <td class="px-4 py-2">{{ $usuario->nom_us }}</td>
        <td class="px-4 py-2">{{ $usuario->ape_us }}</td>
        <td class="px-4 py-2">{{ $usuario->corr_us }}</td>
        <td class="px-4 py-2">{{ $usuario->tel_us }}</td>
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
