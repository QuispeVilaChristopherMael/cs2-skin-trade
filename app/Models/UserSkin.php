<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class UserSkin extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'skin_id',
        'wear',
        'is_stat_trak',
        'status',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function skin(): BelongsTo
    {
        return $this->belongsTo(Skin::class);
    }

    public function listings(): HasMany
    {
        return $this->hasMany(Listing::class);
    }
}
