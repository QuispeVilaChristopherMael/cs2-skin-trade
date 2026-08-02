@extends('layouts.app')
@section('title', 'Catálogo de Skins')
@section('content')
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-bold text-white">Catálogo de Skins</h1>
        <span class="text-neutral-400 text-sm">{{ count($skins) }} resultados</span>
    </div>
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-5">
        @foreach ($skins as $skin)
            <div class="bg-neutral-900 border border-neutral-800 rounded-lg overflow-hidden hover:border-orange-600/50 transition-colors group">
                {{-- Imagen --}}
                <div class="bg-neutral-800/50 h-40 flex items-center justify-center p-4">
                    <img 
                        src="{{ route('skin.image', ['url' => $skin['image_url'] ?? $skin['image'] ?? '']) }}" 
                        alt="{{ $skin['name'] ?? 'CS2 Skin' }}" 
                        onerror="this.onerror=null; this.src='https://placehold.co/400x300/18181b/f97316?text=CS2+Skin';"
                        class="w-full h-full object-contain"
                    >
                </div>
                {{-- Info --}}
                <div class="p-4">
                    <p class="text-neutral-500 text-xs uppercase tracking-wide mb-1">
                        {{ $skin['weapon_type'] }}
                    </p>
                    <h2 class="text-white font-semibold text-sm mb-2 truncate">
                        {{ $skin['name'] }}
                    </h2>
                    @php
                        $rarityColors = [
                            'Consumer Grade' => 'bg-neutral-600 text-neutral-200',
                            'Industrial Grade' => 'bg-sky-700 text-sky-100',
                            'Mil-Spec' => 'bg-blue-700 text-blue-100',
                            'Restricted' => 'bg-purple-700 text-purple-100',
                            'Classified' => 'bg-pink-700 text-pink-100',
                            'Covert' => 'bg-red-700 text-red-100',
                        ];
                        $rarityClass = $rarityColors[$skin['rarity']] ?? 'bg-neutral-700 text-neutral-200';
                    @endphp
                    <span class="inline-block text-xs font-medium px-2 py-1 rounded {{ $rarityClass }}">
                        {{ $skin['rarity'] }}
                    </span>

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
        @endforeach
    </div>
@endsection