<?php

namespace Database\Seeders;

use App\Models\Skin;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Http;

class SkinSeeder extends Seeder
{
    protected array $preciosPorRareza = [
        'Consumer Grade' => 10.00,
        'Industrial Grade' => 25.00,
        'Mil-Spec Grade' => 50.00,
        'Restricted' => 100.00,
        'Classified' => 250.00,
        'Covert' => 500.00,
        'Contraband' => 1000.00,
        'Extraordinary' => 800.00, // guantes y cuchillos suelen venir bajo esta categoría
    ];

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
            ->take(120);

        foreach ($skins as $skin) {
            $rarity = $skin['rarity']['name'] ?? 'Desconocida';

            Skin::create([
                'name' => $skin['name'] ?? 'Skin sin nombre',
                'weapon_type' => $skin['weapon']['name'] ?? 'Desconocido',
                'rarity' => $rarity,
                'price' => $this->preciosPorRareza[$rarity] ?? 10.00,
                'image' => $skin['image'] ?? null,
            ]);
        }
    }
}