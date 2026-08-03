@extends('layouts.app')

@section('title', 'Soporte - CS2 Skin Trade')

@section('content')
<div class="max-w-2xl mx-auto space-y-6">
    <h1 class="text-2xl font-bold text-white">Centro de Soporte</h1>

    {{-- Datos de contacto --}}
    <div class="bg-neutral-900 border border-neutral-800 rounded-lg p-6">
        <h2 class="text-lg font-medium text-neutral-100 mb-4">Información de contacto</h2>
        <div class="space-y-2 text-sm">
            <p class="text-neutral-300">
                <span class="text-neutral-500">Email:</span> soporte@cs2skintrade.com
            </p>
            <p class="text-neutral-300">
                <span class="text-neutral-500">Teléfono:</span> +51 999 999 999
            </p>
            <p class="text-neutral-300">
                <span class="text-neutral-500">Horario:</span> Lunes a Viernes, 9:00 AM - 6:00 PM
            </p>
        </div>
    </div>

    {{-- Formulario de reporte de bug --}}
    <div class="bg-neutral-900 border border-neutral-800 rounded-lg p-6">
        <h2 class="text-lg font-medium text-neutral-100 mb-4">Reportar un problema</h2>

        <form method="POST" action="{{ route('inventory.store') }}" class="space-y-4">
            @csrf

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="reporter_name" class="block text-sm font-medium text-neutral-300 mb-1">Nombre</label>
                    <input type="text" id="reporter_name" name="reporter_name" value="{{ old('reporter_name', auth()->user()->name ?? '') }}" required
                           class="block w-full rounded-md bg-neutral-950 border-neutral-700 text-neutral-100 focus:border-orange-500 focus:ring-orange-500">
                    @error('reporter_name')
                        <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="reporter_email" class="block text-sm font-medium text-neutral-300 mb-1">Email</label>
                    <input type="email" id="reporter_email" name="reporter_email" value="{{ old('reporter_email', auth()->user()->email ?? '') }}" required
                           class="block w-full rounded-md bg-neutral-950 border-neutral-700 text-neutral-100 focus:border-orange-500 focus:ring-orange-500">
                    @error('reporter_email')
                        <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div>
                <label for="reporter_phone" class="block text-sm font-medium text-neutral-300 mb-1">Celular (opcional)</label>
                <input type="text" id="reporter_phone" name="reporter_phone" value="{{ old('reporter_phone') }}"
                       class="block w-full rounded-md bg-neutral-950 border-neutral-700 text-neutral-100 focus:border-orange-500 focus:ring-orange-500">
                @error('reporter_phone')
                    <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="title" class="block text-sm font-medium text-neutral-300 mb-1">Título</label>
                <input type="text" id="title" name="title" value="{{ old('title') }}" required
                       class="block w-full rounded-md bg-neutral-950 border-neutral-700 text-neutral-100 focus:border-orange-500 focus:ring-orange-500">
                @error('title')
                    <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="description" class="block text-sm font-medium text-neutral-300 mb-1">Descripción</label>
                <textarea id="description" name="description" rows="4" required
                          class="block w-full rounded-md bg-neutral-950 border-neutral-700 text-neutral-100 focus:border-orange-500 focus:ring-orange-500">{{ old('description') }}</textarea>
                @error('description')
                    <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <button type="submit" class="bg-orange-600 hover:bg-orange-500 text-white text-sm font-medium px-4 py-2 rounded-md transition-colors">
                Enviar reporte
            </button>
        </form>
    </div>

    {{-- Historial de reportes del usuario --}}
    <div class="bg-neutral-900 border border-neutral-800 rounded-lg p-6">
        <h2 class="text-lg font-medium text-neutral-100 mb-4">Mis reportes enviados</h2>

        @if($misReportes->isEmpty())
            <p class="text-neutral-500 text-sm">No has enviado ningún reporte todavía.</p>
        @else
            <div class="space-y-3">
                @foreach($misReportes as $reporte)
                    <div class="border border-neutral-700 rounded-lg p-3 bg-neutral-950">
                        <div class="flex justify-between items-start">
                            <p class="font-semibold text-neutral-100 text-sm">{{ $reporte->title }}</p>
                            <span class="text-xs px-2 py-0.5 rounded bg-neutral-800 text-neutral-400">{{ $reporte->status }}</span>
                        </div>
                        <p class="text-neutral-400 text-sm mt-1">{{ $reporte->description }}</p>
                        <p class="text-neutral-600 text-xs mt-2">{{ $reporte->created_at->diffForHumans() }}</p>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</div>
@endsection