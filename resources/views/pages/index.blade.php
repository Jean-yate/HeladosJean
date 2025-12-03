<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Helados Jean</title>
    <!-- Tailwind CDN -->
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
    <header class="flex justify-between items-center px-10 py-6 font-semibold">
        <div class="text-2xl font-bold">Helados Jean</div>

        <nav class="hidden sm:flex gap-8 text-lg">
            <a href="{{ route('inicio') }}" class="hover:underline">Inicio</a>
            <a href="{{ route('catalogo') }}" class="hover:underline">Catálogo</a>
            <a href="{{ route('nosotros') }}" class="hover:underline">Sobre Nosotros</a>
        </nav>

        @guest
            <a href="{{ route('login') }}"
               class="bg-white text-black font-bold px-5 py-2 rounded-full shadow-md hover:bg-gray-200">
               Inicio de sesión
            </a>
        @else
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit"
                    class="bg-white text-black font-bold px-5 py-2 rounded-full shadow-md hover:bg-gray-200">
                    Cerrar sesión
                </button>
            </form>
        @endguest
    </header>

    <!-- HERO -->
    <section class="relative flex flex-col items-center text-center px-6 py-20">

        <!-- IMAGEN HELADO IZQUIERDO -->
        <img src="{{ asset('img/helados1.png') }}"
             class="absolute left-0 bottom-0 w-64 md:w-80 pointer-events-none">

        <!-- IMAGEN HELADO DERECHO -->
        <img src="{{ asset('img/helados2.png') }}"
             class="absolute right-0 bottom-0 w-64 md:w-80 pointer-events-none">

        <h1 class="text-5xl md:text-6xl lg:text-7xl font-extrabold drop-shadow-lg">
            Bienvenidos
        </h1>

        <h2 class="text-4xl md:text-5xl lg:text-6xl font-extrabold mt-2 drop-shadow-lg">
            Helados Jean
        </h2>

        <p class="max-w-2xl text-lg mt-6 font-light">
            Somos su socio estratégico en la distribución de helados,
            llevando los sabores más populares de Colombia directamente a su negocio.
            Garantizamos un suministro constante y variado de marcas líderes como
            <span class="font-bold">Crem Helado</span> y <span class="font-bold">Colombina</span>.
        </p>

        <a href="{{ route('catalogo') }}"
           class="mt-8 bg-white text-black font-extrabold px-8 py-3 rounded-full text-lg shadow-xl
                  hover:bg-gray-200 transition flex items-center gap-2">
            En tendencia →
        </a>
    </section>
</body>
</html>
