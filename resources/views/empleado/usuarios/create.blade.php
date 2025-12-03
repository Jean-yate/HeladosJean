@extends('layouts.dashboardempleado')

@section('title', 'Crear Usuario')

@section('content')
<section id="crear-usuario">
    <h1 class="text-3xl font-bold mb-6">➕ Crear Usuario</h1>

    <form action="{{ route('empleado.usuarios.store') }}" method="POST" class="bg-white p-6 rounded shadow space-y-4">
        @csrf

        <div>
            <label>Nombre</label>
            <input type="text" name="nom_us" class="border rounded p-2 w-full" required value="{{ old('nom_us') }}">
        </div>

        <div>
            <label>Apellido</label>
            <input type="text" name="ape_us" class="border rounded p-2 w-full" required value="{{ old('ape_us') }}">
        </div>

        <div>
            <label>Correo</label>
            <input type="email" name="corr_us" class="border rounded p-2 w-full" required value="{{ old('corr_us') }}">
        </div>

        <div>
            <label>Contraseña</label>
            <input type="password" name="contrasena_us" class="border rounded p-2 w-full" required>
        </div>

        <div>
            <label>Teléfono</label>
            <input type="text" name="tel_us" class="border rounded p-2 w-full" value="{{ old('tel_us') }}">
        </div>

        <div>
            <label>Rol</label>
            <select name="id_rolFK" class="border rounded p-2 w-full" required>
                <option value="">Selecciona un rol</option>
                <option value="3">Cliente</option>
            </select>
        </div>

        <div class="flex gap-2">
            <button type="submit" class="bg-green-600 hover:bg-green-500 text-white px-4 py-2 rounded">Guardar</button>
            <a href="{{ route('empleado.usuarios.index') }}" class="bg-gray-400 hover:bg-gray-500 text-white px-4 py-2 rounded">Cancelar</a>
        </div>
    </form>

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
