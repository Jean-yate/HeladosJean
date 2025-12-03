@extends('layouts.dashboard')

@section('title', 'Editar Tipo de Producto')

@section('content')
<section id="editar-tipoprod">
    <h1 class="text-3xl font-bold text-gray-800 mb-6">Editar Tipo de Producto</h1>

    <div class="bg-white p-6 rounded-lg shadow w-full max-w-md text-black">

        <form action="{{ route('admin.tipoprod.update', $tipo->id_tipoprodPK) }}" method="POST" class="space-y-4">
            @csrf
            @method('PUT')

            <label class="font-semibold">Nombre del Tipo</label>
            <input type="text" name="nom_tipoprod"
                value="{{ $tipo->nom_tipoprod }}"
                class="w-full px-4 py-2 rounded" required>

            <button class="bg-blue-600 hover:bg-blue-500 text-white px-4 py-2 rounded">
                Actualizar
            </button>
        </form>

    </div>
</section>
@endsection
