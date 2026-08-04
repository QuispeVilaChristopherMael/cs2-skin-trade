@extends('layouts.app')

@section('title', 'Registrarse - CS2 Skin Trade')

@section('content')
<div class="max-w-md mx-auto">
    <h2 class="text-2xl font-bold text-neutral-100 mb-6">Crear cuenta</h2>

    <form method="POST" action="{{ route('register') }}" class="space-y-4">
        @csrf

        {{-- Name --}}
        <div>
            <label for="name" class="block text-sm font-medium text-neutral-300 mb-1">Nombre</label>
            <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus autocomplete="name"
                   class="block w-full rounded-md bg-neutral-900 border-neutral-700 text-neutral-100 focus:border-orange-500 focus:ring-orange-500">
            @error('name')
                <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        {{-- Email Address --}}
        <div>
            <label for="email" class="block text-sm font-medium text-neutral-300 mb-1">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="username"
                   class="block w-full rounded-md bg-neutral-900 border-neutral-700 text-neutral-100 focus:border-orange-500 focus:ring-orange-500">
            @error('email')
                <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        {{-- Password --}}
        <div>
            <label for="password" class="block text-sm font-medium text-neutral-300 mb-1">Contraseña</label>
            <input id="password" type="password" name="password" required autocomplete="new-password"
                   class="block w-full rounded-md bg-neutral-900 border-neutral-700 text-neutral-100 focus:border-orange-500 focus:ring-orange-500">
            @error('password')
                <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        {{-- Confirm Password --}}
        <div>
            <label for="password_confirmation" class="block text-sm font-medium text-neutral-300 mb-1">Confirmar contraseña</label>
            <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password"
                   class="block w-full rounded-md bg-neutral-900 border-neutral-700 text-neutral-100 focus:border-orange-500 focus:ring-orange-500">
            @error('password_confirmation')
                <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex items-center justify-between mt-6">
            <a class="text-sm text-neutral-400 hover:text-orange-500 underline" href="{{ route('login') }}">
                ¿Ya tienes cuenta?
            </a>

            <button type="submit" class="bg-orange-600 hover:bg-orange-500 text-white text-sm font-medium px-4 py-2 rounded-md transition-colors">
                Registrarse
            </button>
        </div>
    </form>
</div>
@endsection