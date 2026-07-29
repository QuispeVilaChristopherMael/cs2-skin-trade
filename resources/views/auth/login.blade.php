@extends('layouts.app')

@section('title', 'Iniciar sesión - CS2 Skin Trade')

@section('content')
<div class="max-w-md mx-auto">
    <h2 class="text-2xl font-bold text-neutral-100 mb-6">Iniciar sesión</h2>

    {{-- Session Status --}}
    @if (session('status'))
        <div class="bg-green-900/40 border border-green-700 text-green-300 px-4 py-3 rounded-md mb-4 text-sm">
            {{ session('status') }}
        </div>
    @endif

    <form method="POST" action="{{ route('login') }}" class="space-y-4">
        @csrf

        {{-- Email Address --}}
        <div>
            <label for="email" class="block text-sm font-medium text-neutral-300 mb-1">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username"
                   class="block w-full rounded-md bg-neutral-900 border-neutral-700 text-neutral-100 focus:border-orange-500 focus:ring-orange-500">
            @error('email')
                <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        {{-- Password --}}
        <div>
            <label for="password" class="block text-sm font-medium text-neutral-300 mb-1">Contraseña</label>
            <input id="password" type="password" name="password" required autocomplete="current-password"
                   class="block w-full rounded-md bg-neutral-900 border-neutral-700 text-neutral-100 focus:border-orange-500 focus:ring-orange-500">
            @error('password')
                <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        {{-- Remember Me --}}
        <div class="flex items-center">
            <input id="remember_me" type="checkbox" name="remember"
                   class="rounded border-neutral-700 bg-neutral-900 text-orange-600 focus:ring-orange-500">
            <label for="remember_me" class="ms-2 text-sm text-neutral-400">Recuérdame</label>
        </div>

        <div class="flex items-center justify-between mt-6">
            @if (Route::has('password.request'))
                <a class="text-sm text-neutral-400 hover:text-orange-500 underline" href="{{ route('password.request') }}">
                    ¿Olvidaste tu contraseña?
                </a>
            @endif

            <button type="submit" class="bg-orange-600 hover:bg-orange-500 text-white text-sm font-medium px-4 py-2 rounded-md transition-colors">
                Iniciar sesión
            </button>
        </div>
    </form>
</div>
@endsection