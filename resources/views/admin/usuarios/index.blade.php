@extends('layouts.dashboard')

@section('title', 'Usuarios')

@section('content')
<section id="usuarios">
    <h1 class="text-3xl font-bold text-gray-800 mb-6">👥 Usuarios</h1>

    <!-- Mensaje de éxito -->
    @if(session('success'))
        <div id="flash-message" class="fixed top-5 right-5 bg-blue-600 text-white px-4 py-2 rounded shadow opacity-0 transition-opacity duration-500">
            {{ session('success') }}
        </div>
        <script>
            window.addEventListener('DOMContentLoaded', () => {
                const msg = document.getElementById('flash-message');
                if(msg){
                    msg.classList.remove('opacity-0');
                    msg.classList.add('opacity-100');
                    setTimeout(() => msg.remove(), 3000);
                }
            });
        </script>
    @endif

    <a href="{{ route('admin.usuarios.create') }}" class="bg-green-600 hover:bg-green-500 text-white px-4 py-2 rounded mb-4 inline-block">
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
                <th class="px-4 py-2">Acciones</th>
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
                <td class="px-4 py-2 flex gap-2">
                    <a href="{{ route('admin.usuarios.edit', $usuario->id_usPK) }}" class="bg-yellow-400 hover:bg-yellow-300 text-white px-3 py-1 rounded transition">✏️ Editar</a>
                    <form action="{{ route('admin.usuarios.destroy', $usuario->id_usPK) }}" method="POST" onsubmit="return confirm('¿Seguro de eliminar?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="bg-red-600 hover:bg-red-500 text-white px-3 py-1 rounded transition">❌ Eliminar</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</section>
@endsection
