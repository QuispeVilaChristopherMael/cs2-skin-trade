<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Profile') }}
        </h2>
    </x-slot>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                <div class="max-w-xl">
                    <h3 class="text-lg font-medium text-gray-900">Mi Saldo</h3>
                    <p class="mt-2 text-2xl font-bold text-green-600">
                        ${{ number_format($user->balance, 2) }}
                    </p>
                </div>
            </div>

            <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                <div class="max-w-xl">
                    <h3 class="text-lg font-medium text-gray-900">Mi Inventario</h3>

                    @if($inventario->isEmpty())
                        <p class="mt-4 text-gray-500">No tienes skins en tu inventario todavía.</p>
                    @else
                        <div class="mt-4 grid grid-cols-1 sm:grid-cols-2 gap-4">
                            @foreach($inventario as $item)
                                <div class="border rounded-lg p-3">
                                    <p class="font-semibold">{{ $item->skin->name }}</p>
                                    <p class="text-sm text-gray-600">{{ $item->skin->weapon_type }} — {{ $item->skin->rarity }}</p>
                                    <p class="text-xs text-gray-500">Desgaste: {{ $item->wear }}</p>
                                    @if($item->is_stat_trak)
                                        <span class="inline-block mt-1 text-xs bg-orange-100 text-orange-700 px-2 py-1 rounded">StatTrak™</span>
                                    @endif
                                    <span class="inline-block mt-1 text-xs bg-gray-100 text-gray-700 px-2 py-1 rounded">{{ $item->status }}</span>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>

            <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                <div class="max-w-xl">
                    @include('profile.partials.update-profile-information-form')
                </div>
            </div>
            <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                <div class="max-w-xl">
                    @include('profile.partials.update-password-form')
                </div>
            </div>
            <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                <div class="max-w-xl">
                    @include('profile.partials.delete-user-form')
                </div>
            </div>
        </div>
    </div>
</x-app-layout>