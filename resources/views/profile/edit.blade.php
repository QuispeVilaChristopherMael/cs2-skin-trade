@extends('layouts.app')

@section('title', 'Mi Perfil - CS2 Skin Trade')

@section('content')
<div class="space-y-6">
    <h2 class="text-2xl font-bold text-neutral-100 mb-2">Mi Perfil</h2>

    <div class="bg-neutral-900 border border-neutral-800 rounded-lg p-6">
        <h3 class="text-lg font-medium text-neutral-100">Mi Saldo</h3>
        <p class="mt-2 text-2xl font-bold text-orange-500">
            ${{ number_format($user->balance, 2) }}
        </p>

        <form method="POST" action="{{ route('saldo.recargar') }}" class="mt-4 flex items-end gap-3">
            @csrf
            <div>
                <label for="monto" class="block text-sm font-medium text-neutral-300 mb-1">Recargar saldo</label>
                <input type="number" id="monto" name="monto" min="1" max="10000" step="0.01" placeholder="Ej: 100"
                       class="rounded-md bg-neutral-950 border-neutral-700 text-neutral-100 focus:border-orange-500 focus:ring-orange-500 w-40">
            </div>
            <button type="submit" class="bg-orange-600 hover:bg-orange-500 text-white text-sm font-medium px-4 py-2 rounded-md transition-colors">
                Recargar
            </button>
        </form>
        @error('monto')
            <p class="text-red-400 text-sm mt-2">{{ $message }}</p>
        @enderror
    </div>

    <div class="bg-neutral-900 border border-neutral-800 rounded-lg p-6">
        <h3 class="text-lg font-medium text-neutral-100">Mi Inventario</h3>

        @if($inventario->isEmpty())
            <p class="mt-4 text-neutral-500">No tienes skins en tu inventario todavía.</p>
        @else
            <div class="mt-4 grid grid-cols-1 sm:grid-cols-2 gap-4">
                @foreach($inventario as $item)
                    <div class="border border-neutral-700 rounded-lg p-3 bg-neutral-950">
                        <div class="bg-neutral-900 h-24 flex items-center justify-center rounded mb-2 p-2 overflow-hidden">
                            <img src="{{ route('skin.image', ['url' => $item->skin->image]) }}"
                                 alt="{{ $item->skin->name }}"
                                 onerror="this.onerror=null; this.src='https://placehold.co/400x300/18181b/f97316?text=CS2+Skin';"
                                 class="max-h-full max-w-full object-contain">
                        </div>
                        <p class="font-semibold text-neutral-100">{{ $item->skin->name }}</p>
                        <p class="text-sm text-neutral-400">{{ $item->skin->weapon_type }} — {{ $item->skin->rarity }}</p>
                        <p class="text-xs text-neutral-500">Desgaste: {{ $item->wear }}</p>
                        @if($item->is_stat_trak)
                            <span class="inline-block mt-1 text-xs bg-orange-900/40 text-orange-400 px-2 py-1 rounded">StatTrak™</span>
                        @endif
                        <span class="inline-block mt-1 text-xs bg-neutral-800 text-neutral-400 px-2 py-1 rounded">{{ $item->status }}</span>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

    <div class="bg-neutral-900 border border-neutral-800 rounded-lg p-6">
        @include('profile.partials.update-profile-information-form')
    </div>

    <div class="bg-neutral-900 border border-neutral-800 rounded-lg p-6">
        @include('profile.partials.update-password-form')
    </div>

    <div class="bg-neutral-900 border border-neutral-800 rounded-lg p-6">
        @include('profile.partials.delete-user-form')
    </div>
</div>
@endsection