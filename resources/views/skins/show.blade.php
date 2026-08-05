@extends('layouts.app')
<<<<<<< HEAD
@section('title', $skin->name)
=======

@section('title', $skin->name)

>>>>>>> origin/main
@section('content')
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
<<<<<<< HEAD
    <a href="{{ route('skins.index') }}" class="text-neutral-400 hover:text-orange-500 text-sm inline-flex items-center gap-1 mb-6 transition-colors">
=======

    <a href="{{ route('catalog.index') }}" class="text-neutral-400 hover:text-orange-500 text-sm inline-flex items-center gap-1 mb-6 transition-colors">
>>>>>>> origin/main
        &larr; Volver al catálogo
    </a>
    <div class="bg-neutral-900 border border-neutral-800 rounded-lg overflow-hidden md:flex">
        {{-- Imagen grande --}}
        <div class="bg-neutral-800/50 md:w-1/2 flex items-center justify-center p-10">
<<<<<<< HEAD
            <img src="{{ route('skin.image', ['url' => $skin->image]) }}"
                 alt="{{ $skin->name }}"
                 onerror="this.onerror=null; this.src='https://placehold.co/400x300/18181b/f97316?text=CS2+Skin';"
                 class="max-h-72 object-contain">
=======
            <img src="{{ $skin->image }}" alt="{{ $skin->name }}" class="max-h-72 object-contain">
>>>>>>> origin/main
        </div>
        {{-- Info --}}
        <div class="p-8 md:w-1/2">
            <p class="text-neutral-500 text-sm uppercase tracking-wide mb-2">
                {{ $skin->weapon_type }}
            </p>
            <h1 class="text-3xl font-bold text-white mb-4">
                {{ $skin->name }}
            </h1>
            <span class="inline-block text-sm font-medium px-3 py-1 rounded mb-6 {{ $rarityClass }}">
                {{ $skin->rarity }}
            </span>
            <div class="border-t border-neutral-800 pt-6 space-y-3">
                <div class="flex justify-between text-sm">
                    <span class="text-neutral-500">Tipo de arma</span>
                    <span class="text-neutral-200">{{ $skin->weapon_type }}</span>
                </div>
                <div class="flex justify-between text-sm">
                    <span class="text-neutral-500">Rareza</span>
                    <span class="text-neutral-200">{{ $skin->rarity }}</span>
<<<<<<< HEAD
                </div>
                <div class="flex justify-between text-sm">
                    <span class="text-neutral-500">Precio</span>
                    <span class="text-orange-500 font-bold">${{ number_format($skin->price, 2) }}</span>
                </div>
            </div>
            <div class="flex gap-3 mt-8">
                @auth
                    <form method="POST" action="{{ route('skins.comprar', $skin->id) }}">
                        @csrf
                        <button type="submit"
                                class="bg-orange-600 hover:bg-orange-500 text-white font-medium px-5 py-2 rounded-md transition-colors">
                            Comprar por ${{ number_format($skin->price, 2) }}
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}"
                       class="bg-neutral-800 hover:bg-neutral-700 text-neutral-300 font-medium px-5 py-2 rounded-md transition-colors">
                        Inicia sesión para comprar
                    </a>
                @endauth
            </div>
=======
                </div>
            </div>
>>>>>>> origin/main
        </div>
    </div>
@endsection