<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Helados Jean')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        .background {
            background-image: url('{{ asset("img/background.png") }}');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
        }
    </style>
</head>
<body class="background min-h-screen text-white">

    <!-- NAVBAR -->
    <header class="w-full px-10 py-6 font-semibold backdrop-blur-md">
        <div class="max-w-7xl mx-auto flex justify-between items-center">
            <div class="text-2xl font-bold">Helados Jean</div>

            <nav class="hidden sm:flex gap-8 text-lg">
                <a href="{{ route('inicio') }}" class="hover:underline">Inicio</a>
                <a href="{{ route('catalogo') }}" class="hover:underline">Catálogo</a>
                <a href="{{ route('nosotros') }}" class="hover:underline">Sobre Nosotros</a>
            </nav>

            @auth
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="bg-white text-black font-bold px-5 py-2 rounded-full hover:bg-gray-200">
                        Cerrar sesión
                    </button>
                </form>
            @else
                <a href="{{ route('login') }}" class="bg-white text-black font-bold px-5 py-2 rounded-full hover:bg-gray-200">
                    Inicio de sesión
                </a>
            @endauth
        </div>
    </header>

    <!-- CONTENIDO -->
    <main>
        @yield('content')
    </main>

</body>
</html>
