<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\MealPlannerController;

// Rute Guest (Belum Login)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.post');
});

// Rute Terproteksi Auth (Harus Login)
Route::middleware('auth')->group(function () {
    // Update profil & logout tetap bisa diakses meski profil nutrisi belum lengkap
    Route::put('/meal-planner/profile', [MealPlannerController::class, 'updateProfile'])->name('planner.profile.update');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::delete('/meal-planner/recipes/{code}', [MealPlannerController::class, 'deleteRecipe'])
    ->name('planner.recipes.delete');
    // Fitur inti Meal Planner dilindungi middleware cek profil nutrisi
    Route::middleware('nutrition.profile')->group(function () {
        Route::get('/', [MealPlannerController::class, 'index'])->name('home');
        Route::get('/meal-planner', [MealPlannerController::class, 'index'])->name('planner.index');
        Route::post('/meal-planner/ai-recipe', [MealPlannerController::class, 'generateAiRecipe'])->name('planner.ai.recipe');
        Route::post('/meal-planner/slot', [MealPlannerController::class, 'updateMealSlot'])->name('planner.slot.update');
        Route::post('/meal-planner/auto-generate', [MealPlannerController::class, 'autoGenerate'])->name('planner.auto');
        Route::post('/meal-planner/favorites/toggle', [MealPlannerController::class, 'toggleFavorite'])->name('planner.favorites.toggle');
        Route::post('/meal-planner/weights', [MealPlannerController::class, 'storeWeightLog'])->name('planner.weights.store');
        Route::post('/meal-planner/checklist/toggle', [MealPlannerController::class, 'toggleChecklist'])->name('planner.checklist.toggle');
    });
});