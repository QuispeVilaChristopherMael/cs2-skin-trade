<?php

namespace Database\Seeders;

use App\Models\Skin;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Http;

class SkinSeeder extends Seeder
{
    public function run(): void
    {
        $response = Http::get('https://raw.githubusercontent.com/ByMykel/CSGO-API/main/public/api/en/skins.json');

        if (! $response->successful()) {
            $this->command->error('No se pudo obtener datos de la API de CS2.');
            return;
        }

        $skins = collect($response->json())
            ->groupBy(fn($skin) => $skin['weapon']['name'] ?? 'Desconocido')
            ->shuffle()
            ->map(fn($grupo) => $grupo->random())
            ->take(12);

        foreach ($skins as $skin) {
            Skin::create([
                'name' => $skin['name'] ?? 'Skin sin nombre',
                'weapon_type' => $skin['weapon']['name'] ?? 'Desconocido',
                'rarity' => $skin['rarity']['name'] ?? 'Desconocida',
                'image' => $skin['image'] ?? null,
            ]);
        }
    }
}