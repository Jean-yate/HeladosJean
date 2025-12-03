@extends('layouts.app')

@section('title', 'Iniciar Sesión')

@section('content')
<section class="w-full h-[calc(100vh-96px)] flex items-center justify-center px-4">
    <div class="bg-black/40 backdrop-blur-md p-10 rounded-2xl shadow-2xl w-full max-w-md">

        <h1 class="text-4xl font-bold text-center mb-6">Iniciar Sesión</h1>

        <form action="{{ route('login') }}" method="POST" class="flex flex-col gap-5">
            @csrf

            <div>
                <label class="font-bold">Correo</label>
                <input type="email" name="corr_us" value="{{ old('corr_us') }}" required
                    class="w-full px-4 py-3 rounded-lg text-black">
                @error('corr_us')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="font-bold">Contraseña</label>
                <input type="password" name="contrasena_us" required
                    class="w-full px-4 py-3 rounded-lg text-black">
                @error('contrasena_us')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            @if(session('error'))
                <p class="text-red-500 text-sm mt-1">{{ session('error') }}</p>
            @endif

            <button type="submit"
                class="bg-white text-black font-bold py-3 rounded-xl shadow-lg hover:bg-gray-200 transition">
                Ingresar
            </button>
        </form>

        <p class="text-center mt-4">
            ¿No tienes cuenta?
            <a href="{{ route('register') }}" class="font-bold underline">Regístrate</a>
        </p>
    </div>
</section>
@endsection
