<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DailyChecklist extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'task_date',
        'title',
        'is_done',
    ];

    protected function casts(): array
    {
        return [
            'task_date' => 'date',
            'is_done'   => 'boolean',
        ];
    }

    // Relasi: Checklist harian milik 1 User
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
