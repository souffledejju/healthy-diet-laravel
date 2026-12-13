<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Recipe extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'title',
        'category',
        'category_label',
        'kcal',
        'protein',
        'carbs',
        'fat',
        'prep_minutes',
        'image_url',
        'steps',
    ];

    protected function casts(): array
    {
        return [
            'kcal'         => 'integer',
            'protein'      => 'integer',
            'carbs'        => 'integer',
            'fat'          => 'integer',
            'prep_minutes' => 'integer',
        ];
    }

    // Relasi: Resep dipakai di banyak slot MealPlan
    public function mealPlans(): HasMany
    {
        return $this->hasMany(MealPlan::class);
    }

    // Relasi: Resep difavoritkan oleh banyak User
    public function favoritedByUsers(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'favorite_recipes')
                    ->withPivot('created_at');
    }
}