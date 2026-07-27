<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Skin extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'weapon_type',
        'rarity',
        'image_path',
    ];

    public function userSkins(): HasMany
    {
        return $this->hasMany(UserSkin::class);
    }
}
