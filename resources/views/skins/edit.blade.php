@extends('layouts.app')

@section('title', 'Editar Skin')

@section('content')

    <div class="max-w-2xl mx-auto">

        <h1 class="text-2xl font-bold text-white mb-6">Editar Skin</h1>

        @php
            // Dato de prueba, mientras se conecta con el backend real
            $skin = [
                'id' => 1,
                'name' => 'AK-47 | Redline',
                'weapon_type' => 'AK-47',
                'rarity' => 'Classified',
                'image' => 'https://community.cloudflare.steamstatic.com/economy/image/i0CoZ81Ui0m-9KwlBY1kBW9SFPWZQOFwFTk-1DBcoIvHY6NZFOx9khyIu5j65-i89agYbaTecXcXIeQmVLLDsbYXAzKPEs2Iv3ItPWQKlnKemzUpVOO9lRw27yUmIhryd8ZAeF0lZ_ekY0y3Y6xF6EVCU3bDwODP9EjaeC7QU8ELCiPTJ7hStvvyVdVw6RcZ7YIA/360fx360f',
            ];
        @endphp

        <form action="#" method="POST" class="bg-neutral-900 border border-neutral-800 rounded-lg p-6 space-y-5">
            @csrf
            @method('PUT')

            {{-- Preview de imagen actual --}}
            <div class="flex justify-center bg-neutral-800/50 rounded-md p-4">
                <img src="{{ $skin['image'] }}" alt="{{ $skin['name'] }}" class="h-32 object-contain">
            </div>

            {{-- Nombre --}}
            <div>
                <label for="name" class="block text-sm font-medium text-neutral-300 mb-1">
                    Nombre de la skin
                </label>
                <input type="text" name="name" id="name" value="{{ $skin['name'] }}"
                       class="w-full bg-neutral-800 border border-neutral-700 rounded-md px-3 py-2 text-white placeholder-neutral-500 focus:outline-none focus:ring-2 focus:ring-orange-600">
            </div>

            {{-- Tipo de arma --}}
            <div>
                <label for="weapon_type" class="block text-sm font-medium text-neutral-300 mb-1">
                    Tipo de arma
                </label>
                <input type="text" name="weapon_type" id="weapon_type" value="{{ $skin['weapon_type'] }}"
                       class="w-full bg-neutral-800 border border-neutral-700 rounded-md px-3 py-2 text-white placeholder-neutral-500 focus:outline-none focus:ring-2 focus:ring-orange-600">
            </div>

            {{-- Rareza --}}
            <div>
                <label for="rarity" class="block text-sm font-medium text-neutral-300 mb-1">
                    Rareza
                </label>
                <select name="rarity" id="rarity"
                        class="w-full bg-neutral-800 border border-neutral-700 rounded-md px-3 py-2 text-white focus:outline-none focus:ring-2 focus:ring-orange-600">
                    @foreach (['Consumer Grade', 'Industrial Grade', 'Mil-Spec', 'Restricted', 'Classified', 'Covert'] as $rarity)
                        <option value="{{ $rarity }}" {{ $skin['rarity'] === $rarity ? 'selected' : '' }}>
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
                <input type="text" name="image" id="image" value="{{ $skin['image'] }}"
                       class="w-full bg-neutral-800 border border-neutral-700 rounded-md px-3 py-2 text-white placeholder-neutral-500 focus:outline-none focus:ring-2 focus:ring-orange-600">
            </div>

            {{-- Botones --}}
            <div class="flex gap-3 pt-2">
                <button type="submit"
                        class="bg-orange-600 hover:bg-orange-500 text-white font-medium px-5 py-2 rounded-md transition-colors">
                    Guardar Cambios
                </button>
                <a href="{{ url('/skins') }}"
                   class="bg-neutral-800 hover:bg-neutral-700 text-neutral-300 font-medium px-5 py-2 rounded-md transition-colors">
                    Cancelar
                </a>
            </div>

        </form>

    </div>

@endsection