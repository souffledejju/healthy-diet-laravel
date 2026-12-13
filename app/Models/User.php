<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'avatar_url',
        'tdee',
        'target_kcal',
        'start_weight',
        'goal_weight',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password'          => 'hashed',
            'tdee'              => 'integer',
            'target_kcal'       => 'integer',
            'start_weight'      => 'float',
            'goal_weight'       => 'float',
        ];
    }

    // Relasi: 1 User memiliki banyak jadwal makan (MealPlan)
    public function mealPlans(): HasMany
    {
        return $this->hasMany(MealPlan::class);
    }

    // Relasi: 1 User memiliki banyak resep favorit (Many-to-Many via favorite_recipes)
    public function favoriteRecipes(): BelongsToMany
    {
        return $this->belongsToMany(Recipe::class, 'favorite_recipes')
                    ->withPivot('created_at');
    }

    // Relasi: 1 User memiliki banyak catatan berat badan (WeightLog)
    public function weightLogs(): HasMany
    {
        return $this->hasMany(WeightLog::class);
    }

    // Relasi: 1 User memiliki banyak checklist harian (DailyChecklist)
    public function dailyChecklists(): HasMany
    {
        return $this->hasMany(DailyChecklist::class);
    }
}