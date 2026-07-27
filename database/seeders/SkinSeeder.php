<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Http;
use App\Models\Skin;

class SkinSeeder extends Seeder
{
    public function run(): void
    {
        // Usamos la URL raw oficial del repositorio de ByMykel
        $response = Http::get('https://raw.githubusercontent.com/ByMykel/CSGO-API/main/public/api/en/skins.json');

        if ($response->successful()) {
            $skins = $response->json();

            // Tomamos las primeras 30 skins para el seeder
            foreach (array_slice($skins, 0, 30) as $item) {
                Skin::create([
                    'name'        => $item['name'] ?? 'Unknown Skin',
                    'weapon_type' => $item['category']['name'] ?? 'Weapon',
                    'rarity'      => $item['rarity']['name'] ?? 'Common',
                    'image'       => $item['image'] ?? null,
                ]);
            }
        }
    }
}