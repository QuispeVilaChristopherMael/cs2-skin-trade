@extends('layouts.app')

@section('title', 'Admin - Reportes de Bugs')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-bold text-white">Panel de Administración — Reportes</h1>
        <div class="flex items-center gap-4">
            <span class="text-neutral-400 text-sm">{{ $reportes->total() }} reportes</span>
            <a href="{{ route('admin.bug-reports.create') }}" class="bg-orange-600 hover:bg-orange-500 text-white text-sm font-medium px-3 py-1.5 rounded-md transition-colors">
                + Nuevo reporte
            </a>
        </div>
    </div>

    <form method="GET" action="{{ route('admin.bug-reports.index') }}" class="flex gap-3 items-end">
        <div>
            <label class="block text-xs text-neutral-400 mb-1">Filtrar por estado</label>
            <select name="status" onchange="this.form.submit()" class="rounded-md bg-neutral-900 border-neutral-700 text-neutral-100 text-sm focus:border-orange-500 focus:ring-orange-500">
                <option value="">Todos</option>
                <option value="open" @selected(request('status') === 'open')>Abierto</option>
                <option value="reviewed" @selected(request('status') === 'reviewed')>Revisado</option>
                <option value="closed" @selected(request('status') === 'closed')>Cerrado</option>
            </select>
        </div>
    </form>

    <div class="bg-neutral-900 border border-neutral-800 rounded-lg overflow-hidden">
        <table class="w-full text-sm text-left">
            <thead class="bg-neutral-800 text-neutral-400 uppercase text-xs">
                <tr>
                    <th class="px-4 py-3">Título</th>
                    <th class="px-4 py-3">Reportado por</th>
                    <th class="px-4 py-3">Contacto</th>
                    <th class="px-4 py-3">Estado</th>
                    <th class="px-4 py-3">Fecha</th>
                    <th class="px-4 py-3">Acciones</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-neutral-800">
                @forelse($reportes as $reporte)
                    <tr class="hover:bg-neutral-800/50">
                        <td class="px-4 py-3 text-neutral-100 font-medium">{{ $reporte->title }}</td>
                        <td class="px-4 py-3 text-neutral-300">
                            {{ $reporte->reporter_name }}
                            @if($reporte->user)
                                <span class="text-neutral-500 text-xs">(cuenta: {{ $reporte->user->name }})</span>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-neutral-400 text-xs">
                            {{ $reporte->reporter_email }}<br>
                            {{ $reporte->reporter_phone ?? '—' }}
                        </td>
                        <td class="px-4 py-3">
                            <span class="text-xs px-2 py-0.5 rounded bg-neutral-800 text-neutral-300">{{ $reporte->status }}</span>
                        </td>
                        <td class="px-4 py-3 text-neutral-500 text-xs">{{ $reporte->created_at->diffForHumans() }}</td>
                        <td class="px-4 py-3">
                            <a href="{{ route('admin.bug-reports.show', $reporte) }}" class="text-orange-500 hover:text-orange-400 text-xs underline">
                                Ver / Gestionar
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-4 py-6 text-center text-neutral-500">No hay reportes todavía.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div>
        {{ $reportes->links() }}
    </div>
</div>
@endsection