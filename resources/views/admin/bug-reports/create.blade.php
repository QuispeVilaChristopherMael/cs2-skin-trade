@extends('layouts.app')

@section('title', 'Crear Reporte - Admin')

@section('content')
<div class="max-w-2xl mx-auto space-y-6">
    <a href="{{ route('admin.bug-reports.index') }}" class="text-neutral-400 hover:text-orange-500 text-sm inline-flex items-center gap-1">
        &larr; Volver a reportes
    </a>

    <div class="bg-neutral-900 border border-neutral-800 rounded-lg p-6">
        <h1 class="text-xl font-bold text-white mb-4">Crear reporte manual</h1>

        <form method="POST" action="{{ route('admin.bug-reports.store') }}" class="space-y-4">
            @csrf

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-neutral-300 mb-1">Nombre</label>
                    <input type="text" name="reporter_name" value="{{ old('reporter_name') }}" required
                           class="block w-full rounded-md bg-neutral-950 border-neutral-700 text-neutral-100 focus:border-orange-500 focus:ring-orange-500">
                    @error('reporter_name')<p class="text-red-400 text-sm mt-1">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-neutral-300 mb-1">Email</label>
                    <input type="email" name="reporter_email" value="{{ old('reporter_email') }}" required
                           class="block w-full rounded-md bg-neutral-950 border-neutral-700 text-neutral-100 focus:border-orange-500 focus:ring-orange-500">
                    @error('reporter_email')<p class="text-red-400 text-sm mt-1">{{ $message }}</p>@enderror
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-neutral-300 mb-1">Celular (opcional)</label>
                <input type="text" name="reporter_phone" value="{{ old('reporter_phone') }}"
                       class="block w-full rounded-md bg-neutral-950 border-neutral-700 text-neutral-100 focus:border-orange-500 focus:ring-orange-500">
            </div>

            <div>
                <label class="block text-sm font-medium text-neutral-300 mb-1">Título</label>
                <input type="text" name="title" value="{{ old('title') }}" required
                       class="block w-full rounded-md bg-neutral-950 border-neutral-700 text-neutral-100 focus:border-orange-500 focus:ring-orange-500">
                @error('title')<p class="text-red-400 text-sm mt-1">{{ $message }}</p>@enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-neutral-300 mb-1">Descripción</label>
                <textarea name="description" rows="4" required
                          class="block w-full rounded-md bg-neutral-950 border-neutral-700 text-neutral-100 focus:border-orange-500 focus:ring-orange-500">{{ old('description') }}</textarea>
                @error('description')<p class="text-red-400 text-sm mt-1">{{ $message }}</p>@enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-neutral-300 mb-1">Estado</label>
                <select name="status" class="rounded-md bg-neutral-950 border-neutral-700 text-neutral-100 focus:border-orange-500 focus:ring-orange-500">
                    <option value="open">Abierto</option>
                    <option value="reviewed">Revisado</option>
                    <option value="closed">Cerrado</option>
                </select>
            </div>

            <button type="submit" class="bg-orange-600 hover:bg-orange-500 text-white text-sm font-medium px-4 py-2 rounded-md transition-colors">
                Crear reporte
            </button>
        </form>
    </div>
</div>
@endsection