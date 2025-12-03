@extends('layouts.dashboardempleado')

@section('title', 'Editar Producto')

@section('content')
<h1 class="text-2xl font-bold mb-4">✏️ Editar Producto</h1>

<form action="{{ route('empleado.productos.update', $producto->id_prodPK) }}" method="POST" class="bg-white p-6 rounded shadow space-y-4">
    @csrf
    @method('PUT')

    <div>
        <label>Nombre</label>
        <input type="text" name="nom_prod" class="border rounded p-2 w-full" required value="{{ old('nom_prod', $producto->nom_prod) }}">
    </div>

    <div>
        <label>Tipo de producto</label>
        <select name="id_tipoprodFK" class="border rounded p-2 w-full" required>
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
        <select name="id_disFK" class="border rounded p-2 w-full" required>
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
        <input type="number" name="pre_prod" class="border rounded p-2 w-full" required value="{{ old('pre_prod', $producto->pre_prod) }}">
    </div>

    <button type="submit" class="bg-green-600 hover:bg-green-500 text-white px-4 py-2 rounded">Actualizar</button>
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
@endsection
