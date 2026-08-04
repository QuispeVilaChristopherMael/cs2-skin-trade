@extends('layouts.app')

@section('title', 'Detalle del Reporte')

@section('content')
<div class="max-w-2xl mx-auto space-y-6">
    <a href="{{ route('admin.bug-reports.index') }}" class="text-neutral-400 hover:text-orange-500 text-sm inline-flex items-center gap-1">
        &larr; Volver a reportes
    </a>

    <div class="bg-neutral-900 border border-neutral-800 rounded-lg p-6 space-y-4">
        <h1 class="text-xl font-bold text-white">{{ $reporte->title }}</h1>

        <div class="grid grid-cols-2 gap-4 text-sm">
            <div>
                <p class="text-neutral-500">Nombre</p>
                <p class="text-neutral-100">{{ $reporte->reporter_name }}</p>
            </div>
            <div>
                <p class="text-neutral-500">Email</p>
                <p class="text-neutral-100">{{ $reporte->reporter_email }}</p>
            </div>
            <div>
                <p class="text-neutral-500">Celular</p>
                <p class="text-neutral-100">{{ $reporte->reporter_phone ?? '—' }}</p>
            </div>
            <div>
                <p class="text-neutral-500">Cuenta asociada</p>
                <p class="text-neutral-100">{{ $reporte->user->name ?? 'Anónimo' }}</p>
            </div>
        </div>

        <div>
            <p class="text-neutral-500 text-sm mb-1">Descripción</p>
            <p class="text-neutral-200">{{ $reporte->description }}</p>
        </div>

        <p class="text-neutral-600 text-xs">Enviado {{ $reporte->created_at->diffForHumans() }}</p>
    </div>

    <div class="bg-neutral-900 border border-neutral-800 rounded-lg p-6">
        <h2 class="text-lg font-medium text-neutral-100 mb-4">Cambiar estado</h2>
        <form method="POST" action="{{ route('admin.bug-reports.update', $reporte) }}" class="flex gap-3">
            @csrf
            @method('PATCH')
            <select name="status" class="rounded-md bg-neutral-950 border-neutral-700 text-neutral-100 text-sm focus:border-orange-500 focus:ring-orange-500">
                <option value="open" @selected($reporte->status === 'open')>Abierto</option>
                <option value="reviewed" @selected($reporte->status === 'reviewed')>Revisado</option>
                <option value="closed" @selected($reporte->status === 'closed')>Cerrado</option>
            </select>
            <button type="submit" class="bg-orange-600 hover:bg-orange-500 text-white text-sm font-medium px-4 py-2 rounded-md transition-colors">
                Actualizar
            </button>
        </form>
    </div>

    <form method="POST" action="{{ route('admin.bug-reports.destroy', $reporte) }}" onsubmit="return confirm('¿Seguro que quieres eliminar este reporte?');">
        @csrf
        @method('DELETE')
        <button type="submit" class="text-red-400 hover:text-red-300 text-sm underline">
            Eliminar reporte
        </button>
    </form>
</div>
@endsection