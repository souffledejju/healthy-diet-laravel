<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MealPlan extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'recipe_id',
        'week_start_date',
        'day_key',
        'slot_key',
    ];

    protected function casts(): array
    {
        return [
            'week_start_date' => 'date',
        ];
    }

    // Relasi: Jadwal makan milik 1 User
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // Relasi: Slot jadwal makan merujuk ke 1 Recipe (bisa null jika kosong)
    public function recipe(): BelongsTo
    {
        return $this->belongsTo(Recipe::class);
    }
}