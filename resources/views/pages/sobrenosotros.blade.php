@extends('layouts.app')

@section('title', 'Sobre Nosotros')

@section('content')

<!-- SECCIÓN PRINCIPAL -->
<main class="flex flex-col md:flex-row min-h-screen">

    <!-- COLUMNA IZQUIERDA -->
    <section class="flex-1 p-10 flex items-center justify-center bg-gradient-to-r ">
        <div class="max-w-xl">

            <h1 class="text-5xl md:text-6xl font-extrabold leading-tight mb-6">
                ¿Quiénes <br> Somos?
            </h1>

            <p class="text-lg leading-relaxed">
                Actuamos como intermediarios autorizados y especializados entre grandes fabricantes como
                <span class="font-extrabold">Crem Helado</span> y
                <span class="font-extrabold">Colombina</span>, y el mercado minorista,
                institucional y de food service.
                <br><br>
                Somos el puente estratégico que garantiza acceso rápido y eficiente a estas marcas,
                gestionando almacenamiento, transporte y logística con excelencia.
                <br><br>
                Nuestro equipo ofrece asesoría personalizada, optimización de inventarios y un
                suministro constante de productos líderes para impulsar el éxito de su negocio.
            </p>

        </div>
    </section>

    <!-- COLUMNA DERECHA (IMAGEN DE FONDO) -->
    <section class="flex-1 bg-cover bg-center"
    style="background-image: url('img/fondo12.png');">
    </section>

</main>

@endsection
