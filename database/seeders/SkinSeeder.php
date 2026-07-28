<?php

namespace Database\Seeders;

use App\Models\Skin;
use Illuminate\Database\Seeder;

class SkinSeeder extends Seeder
{
    protected array $fallbackImages = [
        'ak47' => 'https://community.cloudflare.steamstatic.com/economy/image/-9a81dlWLwJ2MVU36c7hP3G2d0hFUQ0b6rYv4_bNfL5eK2hLu7P41YzVxCvqJc6o2_GtP7AAw6n2b4TQobI7CwO0BQFXfQ8mQeLw9c9H0EZQ0g1r8cEJ0V8p3R8N5rY5FCLN3U1M1R8f0AqJ8JqI1A6d4UR36vQ0s0M8Q/360fx360f',
        'awp' => 'https://community.cloudflare.steamstatic.com/economy/image/-9a81dlWLwJ2MVU36c7hP3G2d0hFUQ0b6rYv4_bNfL5eK2hLu7P41YzVxCvqJc6o2_GtP7AAw6n2b4TQobI7CwO0BQFXfQ8mQeLw9c9H0EZQ0g1r8cEJ0V8p3R8N5rY5FCLN3U1M1R8f0AqJ8JqI1A6d4UR36vQ0s0M8Q/360fx360f',
        'm4a4' => 'https://community.cloudflare.steamstatic.com/economy/image/-9a81dlWLwJ2MVU36c7hP3G2d0hFUQ0b6rYv4_bNfL5eK2hLu7P41YzVxCvqJc6o2_GtP7AAw6n2b4TQobI7CwO0BQFXfQ8mQeLw9c9H0EZQ0g1r8cEJ0V8p3R8N5rY5FCLN3U1M1R8f0AqJ8JqI1A6d4UR36vQ0s0M8Q/360fx360f',
        'glock18' => 'https://community.cloudflare.steamstatic.com/economy/image/-9a81dlWLwJ2MVU36c7hP3G2d0hFUQ0b6rYv4_bNfL5eK2hLu7P41YzVxCvqJc6o2_GtP7AAw6n2b4TQobI7CwO0BQFXfQ8mQeLw9c9H0EZQ0g1r8cEJ0V8p3R8N5rY5FCLN3U1M1R8f0AqJ8JqI1A6d4UR36vQ0s0M8Q/360fx360f',
        'usps' => 'https://community.cloudflare.steamstatic.com/economy/image/-9a81dlWLwJ2MVU36c7hP3G2d0hFUQ0b6rYv4_bNfL5eK2hLu7P41YzVxCvqJc6o2_GtP7AAw6n2b4TQobI7CwO0BQFXfQ8mQeLw9c9H0EZQ0g1r8cEJ0V8p3R8N5rY5FCLN3U1M1R8f0AqJ8JqI1A6d4UR36vQ0s0M8Q/360fx360f',
        'p250' => 'https://community.cloudflare.steamstatic.com/economy/image/-9a81dlWLwJ2MVU36c7hP3G2d0hFUQ0b6rYv4_bNfL5eK2hLu7P41YzVxCvqJc6o2_GtP7AAw6n2b4TQobI7CwO0BQFXfQ8mQeLw9c9H0EZQ0g1r8cEJ0V8p3R8N5rY5FCLN3U1M1R8f0AqJ8JqI1A6d4UR36vQ0s0M8Q/360fx360f',
        'default' => '/images/skins/placeholder.png',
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
                'image' => $this->resolveImage($skin['weapon_type']),
            ]);
        }
    }

    protected function resolveImage(string $weaponType): string
    {
        $weaponKey = strtolower(str_replace(['-', ' '], '', $weaponType));

        return $this->fallbackImages[$weaponKey] ?? $this->fallbackImages['default'];
    }
}