@extends('layouts.app')

@section('title', $skin['name'])

@section('content')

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

    <a href="{{ url('/skins') }}" class="text-neutral-400 hover:text-orange-500 text-sm inline-flex items-center gap-1 mb-6 transition-colors">
        &larr; Volver al catálogo
    </a>

    <div class="bg-neutral-900 border border-neutral-800 rounded-lg overflow-hidden md:flex">

        {{-- Imagen grande --}}
        <div class="bg-neutral-800/50 md:w-1/2 flex items-center justify-center p-10">
            <img src="{{ $skin['image'] }}" alt="{{ $skin['name'] }}" class="max-h-72 object-contain">
        </div>

        {{-- Info --}}
        <div class="p-8 md:w-1/2">
            <p class="text-neutral-500 text-sm uppercase tracking-wide mb-2">
                {{ $skin['weapon_type'] }}
            </p>
            <h1 class="text-3xl font-bold text-white mb-4">
                {{ $skin['name'] }}
            </h1>

            <span class="inline-block text-sm font-medium px-3 py-1 rounded mb-6 {{ $rarityClass }}">
                {{ $skin['rarity'] }}
            </span>

            <div class="border-t border-neutral-800 pt-6 space-y-3">
                <div class="flex justify-between text-sm">
                    <span class="text-neutral-500">Tipo de arma</span>
                    <span class="text-neutral-200">{{ $skin['weapon_type'] }}</span>
                </div>
                <div class="flex justify-between text-sm">
                    <span class="text-neutral-500">Rareza</span>
                    <span class="text-neutral-200">{{ $skin['rarity'] }}</span>
                </div>
            </div>

            <div class="flex gap-3 mt-8">
                <a href="{{ url('/skins/1/edit') }}"
                   class="bg-orange-600 hover:bg-orange-500 text-white font-medium px-5 py-2 rounded-md transition-colors">
                    Editar
                </a>
                <button type="button"
                        class="bg-neutral-800 hover:bg-neutral-700 text-neutral-300 font-medium px-5 py-2 rounded-md transition-colors">
                    Poner en venta
                </button>
            </div>
        </div>

    </div>

@endsection