<?php

namespace Database\Seeders;

use App\Models\Skin;
use Illuminate\Database\Seeder;

class SkinSeeder extends Seeder
{
    protected array $imagesByWeapon = [
        'AK-47' => 'https://cdn.statically.io/gh/ByMyKel/counter-strike-image-api/main/assets/econ/default_generated/weapon_ak47_cu_ak47_cobra_light_large.png',
        'AWP' => 'https://cdn.statically.io/gh/ByMyKel/counter-strike-image-api/main/assets/econ/default_generated/weapon_awp_cu_awp_asimov_light_large.png',
        'M4A4' => 'https://cdn.statically.io/gh/ByMyKel/counter-strike-image-api/main/assets/econ/default_generated/weapon_m4a1_cu_m4a1_howl_light_large.png',
    ];

    public function run(): void
    {
        $skins = [
            ['name' => 'AK-47 | Redline', 'weapon_type' => 'AK-47', 'rarity' => 'Classified'],
            ['name' => 'AWP | Asiimov', 'weapon_type' => 'AWP', 'rarity' => 'Covert'],
            ['name' => 'M4A4 | Howl', 'weapon_type' => 'M4A4', 'rarity' => 'Covert'],
            ['name' => 'Glock-18 | Fade', 'weapon_type' => 'Glock-18', 'rarity' => 'Restricted'],
            ['name' => 'USP-S | Kill Confirmed', 'weapon_type' => 'USP-S', 'rarity' => 'Covert'],
            ['name' => 'P250 | Sand Dune', 'weapon_type' => 'P250', 'rarity' => 'Consumer Grade'],
        ];

        foreach ($skins as $skin) {
            Skin::create([
                'name' => $skin['name'],
                'weapon_type' => $skin['weapon_type'],
                'rarity' => $skin['rarity'],
                'image' => $this->imagesByWeapon[$skin['weapon_type']] ?? 'https://cdn.statically.io/gh/ByMyKel/counter-strike-image-api/main/assets/econ/default_generated/weapon_ak47_cu_ak47_cobra_light_large.png',
            ]);
        }
    }
}
