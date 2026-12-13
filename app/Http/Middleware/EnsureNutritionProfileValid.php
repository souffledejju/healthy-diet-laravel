<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureNutritionProfileValid
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (! $user) {
            return redirect()->route('login');
        }

        // Pastikan parameter nutrisi dasar (TDEE, Target Kalori, Berat Awal, Target Berat) valid
        $isProfileIncomplete = empty($user->tdee)
            || empty($user->target_kcal)
            || $user->start_weight <= 0
            || $user->goal_weight <= 0;

        if ($isProfileIncomplete) {
            if ($request->expectsJson()) {
                return response()->json([
                    'message' => 'Lengkapi profil berat badan dan target kalori terlebih dahulu.',
                    'require_profile_setup' => true,
                ], 422);
            }

            // Flash flag agar frontend bisa otomatis membuka modal setup profil
            session()->flash('open_profile_modal', true);
        }

        return $next($request);
    }
}