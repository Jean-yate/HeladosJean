@extends('layouts.dashboard')

@section('title', 'Tipos de Producto')

@section('content')
<section id="tipoprod">
    <h1 class="text-3xl font-bold text-gray-800 mb-6">Tipos de Producto</h1>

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

    <a href="{{ route('admin.tipoprod.create') }}" 
    class="bg-green-600 hover:bg-green-500 text-white px-4 py-2 rounded mb-4 inline-block">
        ➕ Crear Tipo
    </a>

    <table class="w-full table-auto bg-black text-white rounded shadow">
        <thead>
            <tr class="bg-gray-800 text-left">
                <th class="px-4 py-2">ID</th>
                <th class="px-4 py-2">Nombre del Tipo</th>
                <th class="px-4 py-2">Acciones</th>
            </tr>
        </thead>

        <tbody>
            @foreach($tipos as $tipo)
            <tr class="border-t border-gray-700">
                <td class="px-4 py-2">{{ $tipo->id_tipoprodPK }}</td>
                <td class="px-4 py-2">{{ $tipo->nom_tipoprod }}</td>

                <td class="px-4 py-2 flex gap-2">
                    <a href="{{ route('admin.tipoprod.edit', $tipo->id_tipoprodPK) }}" 
                    class="bg-yellow-400 hover:bg-yellow-300 text-white px-3 py-1 rounded transition">
                        ✏️ Editar
                    </a>

                    <form action="{{ route('admin.tipoprod.destroy', $tipo->id_tipoprodPK) }}" 
                        method="POST"
                        onsubmit="return confirm('¿Seguro de eliminar este tipo?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                                class="bg-red-600 hover:bg-red-500 text-white px-3 py-1 rounded transition">
                            ❌ Eliminar
                        </button>
                    </form>

                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</section>
@endsection
