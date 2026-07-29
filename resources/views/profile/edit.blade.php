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
    </div>

    <div class="bg-neutral-900 border border-neutral-800 rounded-lg p-6">
        <h3 class="text-lg font-medium text-neutral-100">Mi Inventario</h3>

        @if($inventario->isEmpty())
            <p class="mt-4 text-neutral-500">No tienes skins en tu inventario todavía.</p>
        @else
            <div class="mt-4 grid grid-cols-1 sm:grid-cols-2 gap-4">
                @foreach($inventario as $item)
                    <div class="border border-neutral-700 rounded-lg p-3 bg-neutral-950">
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