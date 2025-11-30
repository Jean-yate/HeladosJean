@extends('layouts.app')

@section('title', 'Registro')

@section('content')
<section class="w-full h-[calc(100vh-96px)] flex items-center justify-center px-4">
    <!-- 96px es la altura estimada del navbar -->
    <div class="bg-black/40 backdrop-blur-md p-10 rounded-2xl shadow-2xl w-full max-w-md">

        <h1 class="text-4xl font-bold text-center mb-6">Crear Cuenta</h1>

        <form action="{{ route('register') }}" method="POST" class="flex flex-col gap-5">
            @csrf

            <input name="nombre" type="text" placeholder="Nombre" value="{{ old('nombre') }}" required
                   class="w-full px-4 py-3 rounded-lg text-black">
            @error('nombre')
                <span class="text-red-500 text-sm">{{ $message }}</span>
            @enderror

            <input name="apellido" type="text" placeholder="Apellido" value="{{ old('apellido') }}" required
                   class="w-full px-4 py-3 rounded-lg text-black">
            @error('apellido')
                <span class="text-red-500 text-sm">{{ $message }}</span>
            @enderror

            <input name="email" type="email" placeholder="Correo" value="{{ old('email') }}" required
                   class="w-full px-4 py-3 rounded-lg text-black">
            @error('email')
                <span class="text-red-500 text-sm">{{ $message }}</span>
            @enderror

            <input name="password" type="password" placeholder="Contraseña" required
                   class="w-full px-4 py-3 rounded-lg text-black">
            @error('password')
                <span class="text-red-500 text-sm">{{ $message }}</span>
            @enderror

            <input name="telefono" type="text" placeholder="Teléfono (opcional)" value="{{ old('telefono') }}"
                   class="w-full px-4 py-3 rounded-lg text-black">

            <button type="submit"
                    class="bg-white text-black font-bold py-3 rounded-xl shadow-lg hover:bg-gray-200 transition">
                Registrarme
            </button>
        </form>

        <p class="text-center mt-4">
            ¿Ya tienes cuenta?
            <a href="{{ route('login') }}" class="font-bold underline">Iniciar sesión</a>
        </p>

    </div>
</section>
@endsection
