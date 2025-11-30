@extends('layouts.dashboard')

@section('title', 'Crear Usuario')

@section('content')
<h1 class="text-2xl font-bold mb-4">➕ Crear Usuario</h1>

<form action="{{ route('admin.usuarios.store') }}" method="POST" class="bg-black text-white p-6 rounded shadow space-y-4">
    @csrf

    <div>
        <label>Nombre</label>
        <input type="text" name="nom_us" class="border rounded p-2 w-full text-black" required value="{{ old('nom_us') }}">
    </div>

    <div>
        <label>Apellido</label>
        <input type="text" name="ape_us" class="border rounded p-2 w-full text-black" required value="{{ old('ape_us') }}">
    </div>

    <div>
        <label>Correo</label>
        <input type="email" name="corr_us" class="border rounded p-2 w-full text-black" required value="{{ old('corr_us') }}">
    </div>

    <div>
        <label>Contraseña</label>
        <input type="password" name="contrasena_us" class="border rounded p-2 w-full text-black" required>
    </div>

    <div>
        <label>Teléfono</label>
        <input type="text" name="tel_us" class="border rounded p-2 w-full text-black" value="{{ old('tel_us') }}">
    </div>

    <div>
        <label>Rol</label>
        <select name="id_rolFK" class="border rounded p-2 w-full text-black" required>
            <option value="">Selecciona un rol</option>
            <option value="1" {{ old('id_rolFK') == 1 ? 'selected' : '' }}>Admin</option>
            <option value="2" {{ old('id_rolFK') == 2 ? 'selected' : '' }}>Empleado</option>
            <option value="3" {{ old('id_rolFK') == 3 ? 'selected' : '' }}>Cliente</option>
        </select>
    </div>

    <div class="flex gap-2">
        <button type="submit" class="bg-green-600 px-4 py-2 rounded">Guardar</button>
        <a href="{{ route('admin.usuarios.index') }}" class="bg-gray-400 px-4 py-2 rounded">Cancelar</a>
    </div>
</form>
@endsection
