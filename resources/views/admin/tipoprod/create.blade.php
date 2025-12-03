@extends('layouts.dashboard')

@section('title', 'Crear Tipo de Producto')

@section('content')
<section id="crear-tipoprod">
    <h1 class="text-3xl font-bold text-gray-800 mb-6">Crear Tipo de Producto</h1>

    <div class="bg-white p-6 rounded-lg shadow w-full max-w-md text-black">

        <form action="{{ route('admin.tipoprod.store') }}" method="POST" class="space-y-4">
            @csrf

            <label class="font-semibold">Nombre del Tipo</label>
            <input type="text" name="nom_tipoprod" class="w-full px-4 py-2 rounded" required>

            <button class="bg-green-600 hover:bg-green-500 text-white px-4 py-2 rounded">
                Crear
            </button>
        </form>

    </div>
</section>
@endsection
