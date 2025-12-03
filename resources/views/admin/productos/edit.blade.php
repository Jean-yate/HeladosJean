@extends('layouts.dashboard')

@section('title', 'Editar Producto')

@section('content')
<h1 class="text-2xl font-bold mb-4">✏️ Editar Producto</h1>

<form action="{{ route('admin.productos.update', $producto->id_prodPK) }}" method="POST" class="bg-black text-white p-6 rounded shadow space-y-4">
    @csrf
    @method('PUT')

    <div>
        <label>Nombre</label>
        <input type="text" name="nom_prod" class="border rounded p-2 w-full text-black" required value="{{ old('nom_prod', $producto->nom_prod) }}">
    </div>

    <div>
        <label>Tipo</label>
        <select name="id_tipoprodFK" class="border rounded p-2 w-full text-black" required>
            <option value="">Selecciona un tipo</option>
            @foreach($tipos as $tipo)
                <option value="{{ $tipo->id_tipoprodPK }}" {{ old('id_tipoprodFK', $producto->id_tipoprodFK) == $tipo->id_tipoprodPK ? 'selected' : '' }}>
                    {{ $tipo->nom_tipoprod }}
                </option>
            @endforeach
        </select>
    </div>

    <div>
        <label>Distribuidor</label>
        <select name="id_disFK" class="border rounded p-2 w-full text-black" required>
            <option value="">Selecciona un distribuidor</option>
            @foreach($distribuidores as $dist)
                <option value="{{ $dist->id_disPK }}" {{ old('id_disFK', $producto->id_disFK) == $dist->id_disPK ? 'selected' : '' }}>
                    {{ $dist->nom_dis }}
                </option>
            @endforeach
        </select>
    </div>

    <div>
        <label>Precio</label>
        <input type="number" name="pre_prod" class="border rounded p-2 w-full text-black" required value="{{ old('pre_prod', $producto->pre_prod) }}">
    </div>

    <div class="flex gap-2">
        <button type="submit" class="bg-yellow-400 hover:bg-yellow-300 px-4 py-2 rounded">Actualizar</button>
        <a href="{{ route('admin.productos.index') }}" class="bg-gray-400 hover:bg-gray-500 px-4 py-2 rounded">Cancelar</a>
    </div>
</form>
@endsection
