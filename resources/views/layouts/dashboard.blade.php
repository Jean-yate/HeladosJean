<!-- resources/views/layouts/dashboard.blade.php -->
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') | Helados Jean</title>
    <!-- Tailwind CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="flex h-screen bg-gray-100">

    <!-- Sidebar -->
    <aside class="w-64 bg-black text-white flex-shrink-0 flex flex-col">
        <div class="p-6 text-xl font-bold border-b border-gray-700">Helados Jean</div>
        <nav class="flex-1 p-4 space-y-2">
            <a href="{{ route('admin.index') }}" class="block px-4 py-2 rounded hover:bg-gray-800 {{ request()->routeIs('admin.index') ? 'bg-gray-900' : '' }}">Dashboard</a>
            <a href="{{ route('admin.usuarios.index') }}" class="block px-4 py-2 rounded hover:bg-gray-800 {{ request()->routeIs('admin.usuarios.*') ? 'bg-gray-900' : '' }}">Usuarios</a>
            <a href="{{ route('admin.productos.index') }}" class="block px-4 py-2 rounded hover:bg-gray-800 {{ request()->routeIs('admin.productos.*') ? 'bg-gray-900' : '' }}">Productos</a>
            <a href="{{ route('admin.tipoprod.index') }}" class="block px-4 py-2 rounded hover:bg-gray-800 {{ request()->routeIs('admin.tipoprod.*') ? 'bg-gray-900' : '' }}">Tipos de Producto</a>
            <a href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();" class="block px-4 py-2 rounded hover:bg-gray-800">Cerrar Sesión</a>
            <form id="logout-form" action="{{ route('logout') }}" method="POST" class="hidden">@csrf</form>
        </nav>
    </aside>

    <!-- Contenido principal -->
    <main class="flex-1 p-8 overflow-auto">
        @yield('content')
    </main>

</body>
</html>
