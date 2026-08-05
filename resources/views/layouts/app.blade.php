<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'CS2 Skin Trade')</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-neutral-950 text-neutral-100 font-sans min-h-screen flex flex-col">

    {{-- NAVBAR --}}
    <nav class="bg-neutral-900 border-b border-neutral-800 sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">

                {{-- Logo --}}
                <a href="{{ url('/') }}" class="flex items-center gap-2">
                    <span class="text-orange-500 font-bold text-xl tracking-wide">CS2</span>
                    <span class="text-neutral-300 font-semibold text-xl">SkinTrade</span>
                </a>

                {{-- Links principales (desktop) --}}
                <div class="hidden md:flex items-center gap-6">
<<<<<<< HEAD
                    <a href="{{ route('skins.index') }}" class="text-neutral-300 hover:text-orange-500 transition-colors text-sm font-medium">
                        Catálogo
                    </a>
                    @auth
                        <a href="{{ route('profile.edit') }}" class="text-neutral-300 hover:text-orange-500 transition-colors text-sm font-medium">
                            Mi Perfil
                        </a>
                        <a href="{{ route('inventory.index') }}" class="text-neutral-300 hover:text-orange-500 transition-colors text-sm font-medium">
                            Soporte
                        </a>
                    @endauth
=======
                    <a href="{{ url('/skins') }}" class="text-neutral-300 hover:text-orange-500 transition-colors text-sm font-medium">
                        Catálogo
                    </a>
                    <a href="{{ route('inventory.index') }}" class="text-neutral-300 hover:text-orange-500 transition-colors text-sm font-medium">
                        Mi Inventario
                    </a>
                    <a href="#" class="text-neutral-300 hover:text-orange-500 transition-colors text-sm font-medium">
                        Mercado
                    </a>
>>>>>>> origin/main
                </div>

                {{-- Usuario / Auth (desktop) --}}
                <div class="hidden md:flex items-center gap-4">
<<<<<<< HEAD
                    @guest
                        <a href="{{ route('login') }}" class="text-neutral-300 hover:text-white text-sm">
                            Iniciar sesión
                        </a>
                        <a href="{{ route('register') }}" class="bg-orange-600 hover:bg-orange-500 text-white text-sm font-medium px-4 py-2 rounded-md transition-colors">
                            Registrarse
                        </a>
                    @endguest

                    @auth
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="text-neutral-300 hover:text-white text-sm">
                                Cerrar sesión
                            </button>
                        </form>
                    @endauth
=======
                    <a href="{{ route('login') }}" class="text-neutral-300 hover:text-white text-sm">
                        Iniciar sesión
                    </a>
                    <a href="{{ route('register') }}" class="bg-orange-600 hover:bg-orange-500 text-white text-sm font-medium px-4 py-2 rounded-md transition-colors">
                        Registrarse
                    </a>
>>>>>>> origin/main
                </div>

                {{-- Botón hamburguesa (mobile) --}}
                <button id="menu-toggle" type="button" class="md:hidden text-neutral-300 hover:text-white">
                    <svg id="icon-open" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                    <svg id="icon-close" class="w-6 h-6 hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>

            </div>

            {{-- Menú desplegable (mobile) --}}
            <div id="mobile-menu" class="hidden md:hidden pb-4 space-y-3">
<<<<<<< HEAD
                <a href="{{ route('skins.index') }}" class="block text-neutral-300 hover:text-orange-500 transition-colors text-sm font-medium">
                    Catálogo
                </a>
                @auth
                    <a href="{{ route('profile.edit') }}" class="block text-neutral-300 hover:text-orange-500 transition-colors text-sm font-medium">
                        Mi Perfil
                    </a>
                    <a href="{{ route('inventory.index') }}" class="block text-neutral-300 hover:text-orange-500 transition-colors text-sm font-medium">
                        Soporte
                    </a>
                @endauth
                <div class="border-t border-neutral-800 pt-3 flex flex-col gap-2">
                    @guest
                        <a href="{{ route('login') }}" class="text-neutral-300 hover:text-white text-sm">
                            Iniciar sesión
                        </a>
                        <a href="{{ route('register') }}" class="bg-orange-600 hover:bg-orange-500 text-white text-sm font-medium px-4 py-2 rounded-md transition-colors text-center">
                            Registrarse
                        </a>
                    @endguest

                    @auth
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="text-neutral-300 hover:text-white text-sm text-left">
                                Cerrar sesión
                            </button>
                        </form>
                    @endauth
=======
                <a href="{{ url('/skins') }}" class="block text-neutral-300 hover:text-orange-500 transition-colors text-sm font-medium">
                    Catálogo
                </a>
                <a href="{{ route('inventory.index') }}" class="block text-neutral-300 hover:text-orange-500 transition-colors text-sm font-medium">
                    Mi Inventario
                </a>
                <a href="#" class="block text-neutral-300 hover:text-orange-500 transition-colors text-sm font-medium">
                    Mercado
                </a>
                <div class="border-t border-neutral-800 pt-3 flex flex-col gap-2">
                    <a href="{{ route('login') }}" class="text-neutral-300 hover:text-white text-sm">
                        Iniciar sesión
                    </a>
                    <a href="{{ route('register') }}" class="bg-orange-600 hover:bg-orange-500 text-white text-sm font-medium px-4 py-2 rounded-md transition-colors text-center">
                        Registrarse
                    </a>
>>>>>>> origin/main
                </div>
            </div>

        </div>
    </nav>

    <script>
        document.getElementById('menu-toggle').addEventListener('click', function () {
            document.getElementById('mobile-menu').classList.toggle('hidden');
            document.getElementById('icon-open').classList.toggle('hidden');
            document.getElementById('icon-close').classList.toggle('hidden');
        });
    </script>

    {{-- ALERTAS FLASH --}}
    <div class="max-w-7xl mx-auto w-full px-4 sm:px-6 lg:px-8 mt-4">
        @if (session('success'))
            <div class="bg-green-900/40 border border-green-700 text-green-300 px-4 py-3 rounded-md mb-4 text-sm">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="bg-red-900/40 border border-red-700 text-red-300 px-4 py-3 rounded-md mb-4 text-sm">
                {{ session('error') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="bg-red-900/40 border border-red-700 text-red-300 px-4 py-3 rounded-md mb-4 text-sm">
                <ul class="list-disc list-inside">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
    </div>

    {{-- CONTENIDO PRINCIPAL --}}
    <main class="flex-1 max-w-7xl mx-auto w-full px-4 sm:px-6 lg:px-8 py-8">
        @yield('content')
    </main>

    {{-- FOOTER --}}
    <footer class="bg-neutral-900 border-t border-neutral-800 mt-auto">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 text-center text-neutral-500 text-sm">
            &copy; {{ date('Y') }} CS2 Skin Trade. Proyecto académico.
        </div>
    </footer>

</body>
</html>