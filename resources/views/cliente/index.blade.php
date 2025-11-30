@extends('layouts.app')

@section('title', 'Dashboard Cliente')

@section('content')

<section class="text-center mt-10">
    
    <h2 class="text-5xl font-extrabold">Bienvenido a nuestra tienda</h2>
    <p class="text-lg mt-2 opacity-80">Los mejores helados para tu negocio</p>
</section>

<section id="dashboard" class="p-6">

<section class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-10 px-10 py-14">
    @foreach($productos as $producto)
    <div class="bg-white text-black rounded-2xl shadow-xl overflow-hidden hover:scale-105 transition">
        <img src="{{ asset('img/' . ($producto->imagen ?? 'default.png')) }}" class="w-full h-48 object-cover" alt="{{ $producto->nom_prod }}">
        <div class="p-5">
            <h3 class="text-xl font-bold">{{ $producto->nom_prod }}</h3>
            <p class="text-sm mt-2">{{ $producto->tipo->nom_tipoprod ?? 'Tipo desconocido' }}</p>
            <p class="text-sm mt-1">Distribuidor: {{ $producto->distribuidor->nom_dis ?? 'Desconocido' }}</p>
            <p class="font-bold text-lg mt-3">${{ number_format($producto->pre_prod, 0, ',', '.') }}</p>
            <button class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 mt-4 rounded-lg w-full font-semibold">
                Agregar al carrito
            </button>
        </div>
    </div>
    @endforeach
</section>
@endsection




