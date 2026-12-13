<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class WeightLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'recorded_date',
        'weight',
        'note',
    ];

    protected function casts(): array
    {
        return [
            'recorded_date' => 'date',
            'weight'        => 'float',
        ];
    }

    // Relasi: Catatan berat badan milik 1 User
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
