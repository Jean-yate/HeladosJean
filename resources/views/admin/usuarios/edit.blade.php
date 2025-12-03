@extends('layouts.dashboard')

@section('title', 'Editar Usuario')

@section('content')
<h1 class="text-2xl font-bold mb-4">✏️ Editar Usuario</h1>

<form action="{{ route('admin.usuarios.update', $usuario->id_usPK) }}" method="POST" class="bg-black text-white p-6 rounded shadow space-y-4">
    @csrf
    @method('PUT')

    <div>
        <label>Nombre</label>
        <input type="text" name="nom_us" class="border rounded p-2 w-full text-black" required value="{{ old('nom_us', $usuario->nom_us) }}">
    </div>

    <div>
        <label>Apellido</label>
        <input type="text" name="ape_us" class="border rounded p-2 w-full text-black" required value="{{ old('ape_us', $usuario->ape_us) }}">
    </div>

    <div>
        <label>Correo</label>
        <input type="email" name="corr_us" class="border rounded p-2 w-full text-black" required value="{{ old('corr_us', $usuario->corr_us) }}">
    </div>

    <div>
        <label>Contraseña (dejar en blanco si no cambia)</label>
        <input type="password" name="contrasena_us" class="border rounded p-2 w-full text-black">
    </div>

    <div>
        <label>Teléfono</label>
        <input type="text" name="tel_us" class="border rounded p-2 w-full text-black" value="{{ old('tel_us', $usuario->tel_us) }}">
    </div>

    <div>
        <label>Rol</label>
        <select name="id_rolFK" class="border rounded p-2 w-full text-black" required>
            <option value="1" {{ old('id_rolFK', $usuario->id_rolFK) == 1 ? 'selected' : '' }}>Admin</option>
            <option value="2" {{ old('id_rolFK', $usuario->id_rolFK) == 2 ? 'selected' : '' }}>Empleado</option>
            <option value="3" {{ old('id_rolFK', $usuario->id_rolFK) == 3 ? 'selected' : '' }}>Cliente</option>
        </select>
    </div>

    <div class="flex gap-2">
        <button type="submit" class="bg-green-600 px-4 py-2 rounded">Actualizar</button>
        <a href="{{ route('admin.usuarios.index') }}" class="bg-gray-400 px-4 py-2 rounded">Cancelar</a>
    </div>
</form>
@endsection
