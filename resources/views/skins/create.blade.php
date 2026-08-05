@extends('layouts.app')

@section('title', 'Agregar Skin')

@section('content')

    <div class="max-w-2xl mx-auto">

        <h1 class="text-2xl font-bold text-white mb-6">Agregar Nueva Skin</h1>

        <form action="{{ route('skins.store') }}" method="POST" class="bg-neutral-900 border border-neutral-800 rounded-lg p-6 space-y-5">
            @csrf

            {{-- Nombre --}}
            <div>
                <label for="name" class="block text-sm font-medium text-neutral-300 mb-1">
                    Nombre de la skin
                </label>
                <input type="text" name="name" id="name" value="{{ old('name') }}" placeholder="Ej: AK-47 | Redline"
                       class="w-full bg-neutral-800 border border-neutral-700 rounded-md px-3 py-2 text-white placeholder-neutral-500 focus:outline-none focus:ring-2 focus:ring-orange-600">
            </div>

            {{-- Tipo de arma --}}
            <div>
                <label for="weapon_type" class="block text-sm font-medium text-neutral-300 mb-1">
                    Tipo de arma
                </label>
                <input type="text" name="weapon_type" id="weapon_type" value="{{ old('weapon_type') }}" placeholder="Ej: AK-47, AWP, Glock-18"
                       class="w-full bg-neutral-800 border border-neutral-700 rounded-md px-3 py-2 text-white placeholder-neutral-500 focus:outline-none focus:ring-2 focus:ring-orange-600">
            </div>

            {{-- Rareza --}}
            <div>
                <label for="rarity" class="block text-sm font-medium text-neutral-300 mb-1">
                    Rareza
                </label>
                <select name="rarity" id="rarity"
                        class="w-full bg-neutral-800 border border-neutral-700 rounded-md px-3 py-2 text-white focus:outline-none focus:ring-2 focus:ring-orange-600">
                    <option value="">Selecciona una rareza</option>
                    @foreach (['Consumer Grade', 'Industrial Grade', 'Mil-Spec', 'Restricted', 'Classified', 'Covert', 'Extraordinary', 'Contraband'] as $rarity)
                        <option value="{{ $rarity }}" {{ old('rarity') === $rarity ? 'selected' : '' }}>
                            {{ $rarity }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- Imagen (URL) --}}
            <div>
                <label for="image" class="block text-sm font-medium text-neutral-300 mb-1">
                    URL de la imagen
                </label>
                <input type="text" name="image" id="image" value="{{ old('image') }}" placeholder="https://..."
                       class="w-full bg-neutral-800 border border-neutral-700 rounded-md px-3 py-2 text-white placeholder-neutral-500 focus:outline-none focus:ring-2 focus:ring-orange-600">
            </div>

            {{-- Botones --}}
            <div class="flex gap-3 pt-2">
                <button type="submit"
                        class="bg-orange-600 hover:bg-orange-500 text-white font-medium px-5 py-2 rounded-md transition-colors">
                    Guardar Skin
                </button>
                <a href="{{ url('/skins') }}"
                   class="bg-neutral-800 hover:bg-neutral-700 text-neutral-300 font-medium px-5 py-2 rounded-md transition-colors">
                    Cancelar
                </a>
            </div>

        </form>

    </div>

@endsection