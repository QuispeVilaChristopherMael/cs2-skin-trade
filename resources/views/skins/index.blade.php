@extends('layouts.app')
@section('title', 'Catálogo de Skins')
@section('content')
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-bold text-white">Catálogo de Skins</h1>
        <span class="text-neutral-400 text-sm">{{ $skins->total() }} resultados</span>
    </div>

<<<<<<< HEAD
    <form method="GET" action="{{ route('skins.index') }}" class="bg-neutral-900 border border-neutral-800 rounded-lg p-4 mb-6 flex flex-wrap gap-4 items-end">
        <div>
            <label class="block text-xs text-neutral-400 mb-1">Nombre</label>
            <input type="text" name="name" value="{{ request('name') }}" placeholder="Buscar skin..."
                   class="rounded-md bg-neutral-950 border-neutral-700 text-neutral-100 text-sm focus:border-orange-500 focus:ring-orange-500 w-40">
        </div>
=======
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-5">
        @foreach ($skins as $skin)
            <a href="{{ route('catalog.show', $skin) }}"
               class="bg-neutral-900 border border-neutral-800 rounded-lg overflow-hidden hover:border-orange-600/50 transition-colors group">
>>>>>>> origin/main

        <div>
            <label class="block text-xs text-neutral-400 mb-1">Rareza</label>
            <select name="rarity" class="rounded-md bg-neutral-950 border-neutral-700 text-neutral-100 text-sm focus:border-orange-500 focus:ring-orange-500">
                <option value="">Todas</option>
                @foreach(['Consumer Grade', 'Industrial Grade', 'Mil-Spec Grade', 'Restricted', 'Classified', 'Covert', 'Extraordinary', 'Contraband'] as $r)
                    <option value="{{ $r }}" @selected(request('rarity') === $r)>{{ $r }}</option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="block text-xs text-neutral-400 mb-1">Precio mín.</label>
            <input type="number" name="precio_min" value="{{ request('precio_min') }}" step="0.01" min="0" placeholder="0"
                   class="rounded-md bg-neutral-950 border-neutral-700 text-neutral-100 text-sm focus:border-orange-500 focus:ring-orange-500 w-24">
        </div>

        <div>
            <label class="block text-xs text-neutral-400 mb-1">Precio máx.</label>
            <input type="number" name="precio_max" value="{{ request('precio_max') }}" step="0.01" min="0" placeholder="1000"
                   class="rounded-md bg-neutral-950 border-neutral-700 text-neutral-100 text-sm focus:border-orange-500 focus:ring-orange-500 w-24">
        </div>

        <button type="submit" class="bg-orange-600 hover:bg-orange-500 text-white text-sm font-medium px-4 py-2 rounded-md transition-colors">
            Filtrar
        </button>

        @if(request()->anyFilled(['name', 'rarity', 'precio_min', 'precio_max']))
            <a href="{{ route('skins.index') }}" class="text-neutral-400 hover:text-orange-500 text-sm underline">
                Limpiar filtros
            </a>
        @endif
    </form>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-5">
        @forelse ($skins as $skin)
            <div class="bg-neutral-900 border border-neutral-800 rounded-lg overflow-hidden hover:border-orange-600/50 transition-colors group">
                {{-- Imagen --}}
                <div class="bg-neutral-800/50 h-40 flex items-center justify-center p-4">
<<<<<<< HEAD
                    <img 
                        src="{{ route('skin.image', ['url' => $skin['image_url'] ?? $skin['image'] ?? '']) }}" 
                        alt="{{ $skin['name'] ?? 'CS2 Skin' }}" 
                        onerror="this.onerror=null; this.src='https://placehold.co/400x300/18181b/f97316?text=CS2+Skin';"
                        class="w-full h-full object-contain"
                    >
=======
                    <img src="{{ $skin->image }}" alt="{{ $skin->name }}"
                         class="max-h-full max-w-full object-contain group-hover:scale-105 transition-transform">
>>>>>>> origin/main
                </div>
                {{-- Info --}}
                <div class="p-4">
                    <p class="text-neutral-500 text-xs uppercase tracking-wide mb-1">
                        {{ $skin->weapon_type }}
                    </p>
<<<<<<< HEAD
                    <a href="{{ route('skins.show', $skin['id']) }}" class="block">
                        <h2 class="text-white font-semibold text-sm mb-2 truncate hover:text-orange-500 transition-colors">
                            {{ $skin['name'] }}
                        </h2>
                    </a>
=======
                    <h2 class="text-white font-semibold text-sm mb-2 truncate">
                        {{ $skin->name }}
                    </h2>

>>>>>>> origin/main
                    @php
                        $rarityColors = [
                            'Consumer Grade' => 'bg-neutral-600 text-neutral-200',
                            'Industrial Grade' => 'bg-sky-700 text-sky-100',
                            'Mil-Spec Grade' => 'bg-blue-700 text-blue-100',
                            'Restricted' => 'bg-purple-700 text-purple-100',
                            'Classified' => 'bg-pink-700 text-pink-100',
                            'Covert' => 'bg-red-700 text-red-100',
                            'Extraordinary' => 'bg-amber-700 text-amber-100',
                        ];
                        $rarityClass = $rarityColors[$skin->rarity] ?? 'bg-neutral-700 text-neutral-200';
                    @endphp
                    <span class="inline-block text-xs font-medium px-2 py-1 rounded {{ $rarityClass }}">
                        {{ $skin->rarity }}
                    </span>

<<<<<<< HEAD
                    <div class="mt-3 flex items-center justify-between">
                        <span class="text-orange-500 font-bold text-sm">
                            ${{ number_format($skin['price'], 2) }}
                        </span>

                        @auth
                            <form method="POST" action="{{ route('skins.comprar', $skin['id']) }}">
                                @csrf
                                <button type="submit" class="bg-orange-600 hover:bg-orange-500 text-white text-xs font-medium px-3 py-1.5 rounded transition-colors">
                                    Comprar
                                </button>
                            </form>
                        @else
                            <a href="{{ route('login') }}" class="text-neutral-500 text-xs underline">
                                Inicia sesión para comprar
                            </a>
                        @endauth
                    </div>
                </div>
            </div>
        @empty
            <p class="text-neutral-500 col-span-full text-center py-10">No se encontraron skins con esos filtros.</p>
        @endforelse
    </div>

    <div class="mt-8">
        {{ $skins->links() }}
    </div>
=======
            </a>
        @endforeach
    </div>

    {{-- Paginación --}}
    <div class="mt-8">
        {{ $skins->links() }}
    </div>

>>>>>>> origin/main
@endsection