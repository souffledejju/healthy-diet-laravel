<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Carbon\Carbon;

class MealPlannerController extends Controller
{
    /**
     * Ambil ID user yang sedang login (sudah diproteksi middleware auth)
     */
    private function currentUserId(): int
    {
        return (int) auth()->id();
    }

    /**
     * Ambil tanggal Senin dari minggu berjalan secara real-time
     */
    private function currentWeekStart(): string
    {
        return now()->startOfWeek(Carbon::MONDAY)->toDateString();
    }

    /**
     * Menampilkan halaman utama Meal Planner dengan seluruh data dari MySQL
     */
    public function index(Request $request)
    {
        $userId = $this->currentUserId();
        $weekStart = $request->query('week_start', $this->currentWeekStart());

        // 1. Ambil Profil User dari tabel `users`
        $user = DB::table('users')->where('id', $userId)->first();

        $userProfile = [
            'name'        => $user->name ?? 'Raka Pratama',
            'role'        => $user->role ?? 'Healthy Member',
            'avatarUrl'   => $user->avatar_url ? asset('storage/' . $user->avatar_url) : '',
            'tdee'        => (int) ($user->tdee ?? 2200),
            'targetKcal'  => (int) ($user->target_kcal ?? 1750),
            'startWeight' => (float) ($user->start_weight ?? 78.0),
            'goalWeight'  => (float) ($user->goal_weight ?? 71.5),
        ];

        // 2. Ambil Katalog Resep dari tabel `recipes` + Terjemahkan via Laravel Localization
        $recipes = DB::table('recipes')
            ->orderBy('id')
            ->get()
            ->map(function ($r) {
                $titleKey = "meals.recipes.{$r->code}.title";
                $stepsKey = "meals.recipes.{$r->code}.steps";
                $catKey   = "meals.categories.{$r->category}";

                return [
                    'id'            => $r->code,
                    'db_id'         => $r->id,
                    'title'         => __($titleKey) !== $titleKey ? __($titleKey) : $r->title,
                    'category'      => $r->category,
                    'categoryLabel' => __($catKey) !== $catKey ? __($catKey) : $r->category_label,
                    'kcal'          => (int) $r->kcal,
                    'protein'       => (int) $r->protein,
                    'carbs'         => (int) $r->carbs,
                    'fat'           => (int) $r->fat,
                    'prep'          => (int) $r->prep_minutes,
                    'img'           => $r->image_url,
                    'steps'         => __($stepsKey) !== $stepsKey ? __($stepsKey) : $r->steps,
                ];
            })
            ->values()
            ->toArray();

        // 3. Ambil ID Resep Favorit dari tabel `favorite_recipes`
        $favoriteIds = DB::table('favorite_recipes')
            ->join('recipes', 'favorite_recipes.recipe_id', '=', 'recipes.id')
            ->where('favorite_recipes.user_id', $userId)
            ->pluck('recipes.code')
            ->toArray();

        // 4. Susun Jadwal 7 Hari dari tabel `meal_plans`
        $days = ['mon', 'tue', 'wed', 'thu', 'fri', 'sat', 'sun'];
        $slots = ['sarapan', 'siang', 'malam', 'camilan'];
        $weeklyPlan = [];

        foreach ($days as $day) {
            foreach ($slots as $slot) {
                $weeklyPlan[$day][$slot] = null;
            }
        }

        $planRows = DB::table('meal_plans')
            ->leftJoin('recipes', 'meal_plans.recipe_id', '=', 'recipes.id')
            ->where('meal_plans.user_id', $userId)
            ->where('meal_plans.week_start_date', $weekStart)
            ->select('meal_plans.day_key', 'meal_plans.slot_key', 'recipes.code as recipe_code')
            ->get();

        // Fallback: jika minggu ini belum ada jadwal, ambil jadwal dari minggu terakhir user agar tidak kosong
        if ($planRows->isEmpty()) {
            $latestWeek = DB::table('meal_plans')
                ->where('user_id', $userId)
                ->orderByDesc('week_start_date')
                ->value('week_start_date');

            if ($latestWeek) {
                $planRows = DB::table('meal_plans')
                    ->leftJoin('recipes', 'meal_plans.recipe_id', '=', 'recipes.id')
                    ->where('meal_plans.user_id', $userId)
                    ->where('meal_plans.week_start_date', $latestWeek)
                    ->select('meal_plans.day_key', 'meal_plans.slot_key', 'recipes.code as recipe_code')
                    ->get();
            }
        }

        foreach ($planRows as $row) {
            $weeklyPlan[$row->day_key][$row->slot_key] = $row->recipe_code;
        }

        // 5. Ambil Riwayat Penimbangan dari tabel `weight_logs` + Terjemahkan via Laravel Localization
        $weightNoteTranslations = trans('meals.weight_notes');

        $weightLogs = DB::table('weight_logs')
            ->where('user_id', $userId)
            ->orderBy('recorded_date', 'asc')
            ->get()
            ->map(function ($log) use ($weightNoteTranslations) {
                $rawNote = $log->note ?? '';

                return [
                    'date'   => Carbon::parse($log->recorded_date)->translatedFormat('j M Y'),
                    'weight' => (float) $log->weight,
                    'note'   => is_array($weightNoteTranslations) && isset($weightNoteTranslations[$rawNote])
                        ? $weightNoteTranslations[$rawNote]
                        : $rawNote,
                ];
            })
            ->values()
            ->toArray();

        // 6. Ambil Checklist Harian dari tabel `daily_checklists` + Terjemahkan via Laravel Localization
        $checklistTranslations = trans('meals.checklists');

        $dailyChecklist = DB::table('daily_checklists')
            ->where('user_id', $userId)
            ->orderBy('id', 'asc')
            ->get()
            ->map(function ($item) use ($checklistTranslations) {
                return [
                    'id'   => (string) $item->id,
                    'text' => is_array($checklistTranslations) && isset($checklistTranslations[$item->title])
                        ? $checklistTranslations[$item->title]
                        : $item->title,
                    'done' => (bool) $item->is_done,
                ];
            })
            ->values()
            ->toArray();

        return view('healthy-diet', compact(
            'userProfile',
            'recipes',
            'favoriteIds',
            'weeklyPlan',
            'weightLogs',
            'dailyChecklist'
        ));
    }

    /**
     * Simpan perubahan Profil & Target Nutrisi ke MySQL (`users`)
     */
    public function updateProfile(Request $request)
    {
        $userId = $this->currentUserId();

        $validated = $request->validate([
            'name'         => 'required|string|max:120',
            'role'         => 'nullable|string|max:100',
            'tdee'         => 'required|integer|min:1000|max:6000',
            'target_kcal'  => 'required|integer|min:800|max:5000',
            'start_weight' => 'required|numeric|min:30|max:250',
            'goal_weight'  => 'required|numeric|min:30|max:250',
            'avatar'       => 'nullable|image|max:2048',
        ]);

        $updateData = [
            'name'         => $validated['name'],
            'role'         => $validated['role'] ?? 'Healthy Member',
            'tdee'         => $validated['tdee'],
            'target_kcal'  => $validated['target_kcal'],
            'start_weight' => $validated['start_weight'],
            'goal_weight'  => $validated['goal_weight'],
            'updated_at'   => now(),
        ];

        if ($request->hasFile('avatar')) {
            $path = $request->file('avatar')->store('avatars', 'public');
            $updateData['avatar_url'] = $path;
        }

        DB::table('users')->where('id', $userId)->update($updateData);

        return response()->json([
            'status'    => 'success',
            'message'   => 'Profile & nutrition targets saved successfully!',
            'avatarUrl' => isset($updateData['avatar_url']) ? asset('storage/' . $updateData['avatar_url']) : null,
        ]);
    }

    /**
     * Tambah / Ganti / Hapus Menu pada Slot Hari & Waktu Makan ke MySQL (`meal_plans`)
     */
    public function updateMealSlot(Request $request)
    {
        $userId = $this->currentUserId();

        $validated = $request->validate([
            'week_start_date' => 'nullable|date',
            'day_key'         => 'required|in:mon,tue,wed,thu,fri,sat,sun',
            'slot_key'        => 'required|in:sarapan,siang,malam,camilan',
            'recipe_code'     => 'nullable|string|exists:recipes,code',
        ]);

        $weekStart = $validated['week_start_date'] ?? $this->currentWeekStart();
        $recipeId = null;

        if (!empty($validated['recipe_code'])) {
            $recipeId = DB::table('recipes')
                ->where('code', $validated['recipe_code'])
                ->value('id');
        }

        DB::table('meal_plans')->updateOrInsert(
            [
                'user_id'         => $userId,
                'week_start_date' => $weekStart,
                'day_key'         => $validated['day_key'],
                'slot_key'        => $validated['slot_key'],
            ],
            [
                'recipe_id'  => $recipeId,
                'updated_at' => now(),
                'created_at' => now(),
            ]
        );

        return response()->json([
            'status'  => 'success',
            'message' => 'Meal schedule updated successfully.',
        ]);
    }

    /**
     * Auto-Generate Jadwal 7 Hari sesuai Goal (Weight Loss / Weight Gain) & Simpan ke MySQL (`meal_plans`)
     */
    public function autoGenerate(Request $request)
    {
        $userId = $this->currentUserId();
        $weekStart = $request->input('week_start_date', $this->currentWeekStart());

        $user = DB::table('users')->where('id', $userId)->first();
        $isWeightLoss = ($user->goal_weight ?? 71.5) < ($user->start_weight ?? 78.0);
        $goalLabel = $isWeightLoss ? 'calorie deficit (weight loss)' : 'calorie surplus (weight gain)';

        $days = ['mon', 'tue', 'wed', 'thu', 'fri', 'sat', 'sun'];
        $slots = ['sarapan', 'siang', 'malam', 'camilan'];
        $generatedPlan = [];

        foreach ($days as $idx => $day) {
            foreach ($slots as $slot) {
                $candidates = DB::table('recipes')
                    ->where('category', $slot)
                    ->orderBy('kcal', $isWeightLoss ? 'asc' : 'desc')
                    ->get();

                if ($candidates->isEmpty()) {
                    continue;
                }

                $poolSize = min(3, $candidates->count());
                $chosen = $candidates[$idx % $poolSize];
                $generatedPlan[$day][$slot] = $chosen->code;

                DB::table('meal_plans')->updateOrInsert(
                    [
                        'user_id'         => $userId,
                        'week_start_date' => $weekStart,
                        'day_key'         => $day,
                        'slot_key'        => $slot,
                    ],
                    [
                        'recipe_id'  => $chosen->id,
                        'updated_at' => now(),
                        'created_at' => now(),
                    ]
                );
            }
        }

        return response()->json([
            'status'     => 'success',
            'weeklyPlan' => $generatedPlan,
            'message'    => "7-day {$goalLabel} meal plan generated and saved!",
        ]);
    }

    /**
     * Generate Resep & Gambar Makanan via Gemini API & Simpan ke MySQL (`recipes`)
     */
    public function generateAiRecipe(Request $request)
    {
        $validated = $request->validate([
            'prompt'   => 'required|string|max:300',
            'category' => 'required|in:sarapan,siang,malam,camilan',
        ]);

        $apiKey = config('services.gemini.key');
        if (empty($apiKey)) {
            return response()->json(['message' => 'GEMINI_API_KEY is not configured.'], 500);
        }

        $user = DB::table('users')->where('id', $this->currentUserId())->first();
        $goal = (($user->goal_weight ?? 71.5) < ($user->start_weight ?? 78.0))
            ? 'weight loss (calorie deficit)'
            : 'weight gain (calorie surplus)';

        $categoryLabels = [
            'sarapan' => 'Breakfast',
            'siang'   => 'Lunch',
            'malam'   => 'Dinner',
            'camilan' => 'Healthy Snacks',
        ];

        $categoryStyleHints = [
            'sarapan' => 'overhead shot on a bright white marble table, pastel ceramic bowl, morning sunlight',
            'siang'   => '45-degree angle on a dark slate plate, crisp studio lighting, vibrant garnish',
            'malam'   => 'moody warm restaurant lighting on a matte black ceramic plate, gourmet plating',
            'camilan' => 'close-up flatlay on a warm natural oak wood board, minimalist snack styling',
        ];

        $systemPrompt = "Create 1 healthy {$categoryLabels[$validated['category']]} recipe in English tailored for {$goal} (daily target: {$user->target_kcal} kcal). User request: \"{$validated['prompt']}\". Return ONLY valid JSON with exact keys: title (string), kcal (integer), protein (integer), carbs (integer), fat (integer), prep_minutes (integer), steps (string, concise 1-2 sentences), image_prompt (string, vivid visual description of the exact dish ingredients, main colors, and plating style, max 30 words).";

        try {
            $response = Http::withoutVerifying()
                ->timeout(25)
                ->post(
                    "https://generativelanguage.googleapis.com/v1beta/models/gemini-3.5-flash-lite:generateContent?key={$apiKey}",
                    [
                        'contents' => [
                            ['parts' => [['text' => $systemPrompt]]]
                        ],
                        'generationConfig' => [
                            'responseMimeType' => 'application/json',
                        ],
                    ]
                );
        } catch (\Throwable $e) {
            return response()->json([
                'message' => 'Connection Error: ' . Str::limit($e->getMessage(), 140)
            ], 500);
        }

        if ($response->failed()) {
            $errDetail = $response->json('error.message') ?? $response->body();
            return response()->json([
                'message' => 'Gemini Error (' . $response->status() . '): ' . Str::limit($errDetail, 140)
            ], 500);
        }

        $rawText = $response->json('candidates.0.content.parts.0.text');
        $aiData = json_decode($rawText, true);

        if (!is_array($aiData) || empty($aiData['title'])) {
            return response()->json(['message' => 'Invalid AI response format.'], 422);
        }

        $nextNumber = (DB::table('recipes')->max('id') ?? 10) + 1;
        $code = 'r' . $nextNumber;

        // Pool gambar fallback per kategori agar lebih bervariasi & tidak langsung kembar
        $fallbackImagesByCategory = [
            'sarapan' => [
                'https://images.unsplash.com/photo-1525351484163-7529414344d8?auto=format&fit=crop&w=600&q=80',
                'https://images.unsplash.com/photo-1517673400267-0251440c45dc?auto=format&fit=crop&w=600&q=80',
                'https://images.unsplash.com/photo-1484723091739-30a097e8f929?auto=format&fit=crop&w=600&q=80',
                'https://images.unsplash.com/photo-1533089860892-a7c6f0a88666?auto=format&fit=crop&w=600&q=80',
            ],
            'siang' => [
                'https://images.unsplash.com/photo-1546069901-ba9599a7e63c?auto=format&fit=crop&w=600&q=80',
                'https://images.unsplash.com/photo-1512621776951-a57141f2eefd?auto=format&fit=crop&w=600&q=80',
                'https://images.unsplash.com/photo-1504674900247-0877df9cc836?auto=format&fit=crop&w=600&q=80',
                'https://images.unsplash.com/photo-1540420773420-3366772f4999?auto=format&fit=crop&w=600&q=80',
            ],
            'malam' => [
                'https://images.unsplash.com/photo-1467003909585-2f8a72700288?auto=format&fit=crop&w=600&q=80',
                'https://images.unsplash.com/photo-1532550907401-a500c9a57435?auto=format&fit=crop&w=600&q=80',
                'https://images.unsplash.com/photo-1555939594-58d7cb561ad1?auto=format&fit=crop&w=600&q=80',
                'https://images.unsplash.com/photo-1544025162-d76694265947?auto=format&fit=crop&w=600&q=80',
            ],
            'camilan' => [
                'https://images.unsplash.com/photo-1490474418585-ba9bad8fd0ea?auto=format&fit=crop&w=600&q=80',
                'https://images.unsplash.com/photo-1505252585461-04db1eb84625?auto=format&fit=crop&w=600&q=80',
                'https://images.unsplash.com/photo-1563805042-7684c019e1cb?auto=format&fit=crop&w=600&q=80',
                'https://images.unsplash.com/photo-1511690656952-34342bb7c2f2?auto=format&fit=crop&w=600&q=80',
            ],
        ];

        $categoryPool = $fallbackImagesByCategory[$validated['category']] ?? $fallbackImagesByCategory['siang'];
        $recentUrls = DB::table('recipes')
            ->where('category', $validated['category'])
            ->orderByDesc('id')
            ->limit(count($categoryPool))
            ->pluck('image_url')
            ->toArray();

        $unusedPool = array_values(array_diff($categoryPool, $recentUrls));
        $poolToPick = !empty($unusedPool) ? $unusedPool : $categoryPool;
        $fallbackImageUrl = $poolToPick[array_rand($poolToPick)];
        $imageUrl = $fallbackImageUrl;

        // Generate gambar makanan AI menggunakan model image Gemini yang tersedia
        $styleHint = $categoryStyleHints[$validated['category']] ?? 'clean food photography, natural lighting';
        $imagePrompt = trim((string) ($aiData['image_prompt'] ?? ''));

        if ($imagePrompt !== '') {
            $imagePrompt = "{$aiData['title']} — {$imagePrompt}. Style: {$styleHint}.";
        } else {
            $imagePrompt = "{$aiData['title']}, {$validated['prompt']}, {$styleHint}.";
        }

        try {
            $imgResponse = Http::withoutVerifying()
                ->timeout(35)
                ->post(
                    "https://generativelanguage.googleapis.com/v1beta/models/gemini-3.1-flash-lite-image:generateContent?key={$apiKey}",
                    [
                        'contents' => [
                            ['parts' => [['text' => $imagePrompt]]]
                        ],
                        'generationConfig' => [
                            'responseModalities' => ['IMAGE'],
                        ],
                    ]
                );

            if ($imgResponse->successful()) {
                $parts = $imgResponse->json('candidates.0.content.parts', []);
                $base64Image = null;
                $mimeType = 'image/png';

                foreach ($parts as $part) {
                    if (!empty($part['inlineData']['data'])) {
                        $base64Image = $part['inlineData']['data'];
                        $mimeType = $part['inlineData']['mimeType'] ?? 'image/png';
                        break;
                    }
                }

                if (!empty($base64Image)) {
                    $binary = base64_decode($base64Image, true);
                    if ($binary !== false) {
                        $ext = str_contains($mimeType, 'jpeg') || str_contains($mimeType, 'jpg') ? 'jpg' : 'png';
                        $relativePath = "ai-recipes/{$code}.{$ext}";
                        Storage::disk('public')->put($relativePath, $binary);
                        $imageUrl = asset("storage/{$relativePath}");
                    }
                }
            } else {
                Log::warning('AI image generation failed', [
                    'status' => $imgResponse->status(),
                    'body'   => Str::limit($imgResponse->body(), 300),
                ]);
            }
        } catch (\Throwable $e) {
            Log::warning('AI image generation exception', [
                'error' => Str::limit($e->getMessage(), 300),
            ]);
        }

        $dbId = DB::table('recipes')->insertGetId([
            'code'           => $code,
            'title'          => Str::limit($aiData['title'], 175),
            'category'       => $validated['category'],
            'category_label' => $categoryLabels[$validated['category']],
            'kcal'           => max(50, (int) ($aiData['kcal'] ?? 350)),
            'protein'        => max(1, (int) ($aiData['protein'] ?? 20)),
            'carbs'          => max(1, (int) ($aiData['carbs'] ?? 30)),
            'fat'            => max(1, (int) ($aiData['fat'] ?? 10)),
            'prep_minutes'   => max(5, (int) ($aiData['prep_minutes'] ?? 15)),
            'image_url'      => $imageUrl,
            'steps'          => $aiData['steps'] ?? 'Prepare ingredients and cook until done.',
            'created_at'     => now(),
            'updated_at'     => now(),
        ]);

        return response()->json([
            'status' => 'success',
            'recipe' => [
                'id'            => $code,
                'db_id'         => $dbId,
                'title'         => $aiData['title'],
                'category'      => $validated['category'],
                'categoryLabel' => $categoryLabels[$validated['category']],
                'kcal'          => (int) $aiData['kcal'],
                'protein'       => (int) $aiData['protein'],
                'carbs'         => (int) $aiData['carbs'],
                'fat'           => (int) $aiData['fat'],
                'prep'          => (int) $aiData['prep_minutes'],
                'img'           => $imageUrl,
                'steps'         => $aiData['steps'],
            ],
        ]);
    }

    /**
     * Toggle Favorite / Unfavorite Resep di MySQL (`favorite_recipes`)
     */
    public function toggleFavorite(Request $request)
    {
        $userId = $this->currentUserId();

        $validated = $request->validate([
            'recipe_code' => 'required|string|exists:recipes,code',
        ]);

        $recipe = DB::table('recipes')->where('code', $validated['recipe_code'])->first();

        $exists = DB::table('favorite_recipes')
            ->where('user_id', $userId)
            ->where('recipe_id', $recipe->id)
            ->exists();

        if ($exists) {
            DB::table('favorite_recipes')
                ->where('user_id', $userId)
                ->where('recipe_id', $recipe->id)
                ->delete();
            $isFavorite = false;
        } else {
            DB::table('favorite_recipes')->insert([
                'user_id'    => $userId,
                'recipe_id'  => $recipe->id,
                'created_at' => now(),
            ]);
            $isFavorite = true;
        }

        return response()->json([
            'status'     => 'success',
            'isFavorite' => $isFavorite,
        ]);
    }

    /**
     * Simpan Catatan Berat Badan Baru ke MySQL (`weight_logs`)
     */
    public function storeWeightLog(Request $request)
    {
        $userId = $this->currentUserId();

        $validated = $request->validate([
            'weight' => 'required|numeric|min:30|max:250',
            'note'   => 'nullable|string|max:255',
        ]);

        $today = now()->toDateString();
        $note = $validated['note'] ?? 'Morning routine weigh-in';

        DB::table('weight_logs')->insert([
            'user_id'       => $userId,
            'recorded_date' => $today,
            'weight'        => round((float) $validated['weight'], 1),
            'note'          => $note,
            'created_at'    => now(),
            'updated_at'    => now(),
        ]);

        return response()->json([
            'status' => 'success',
            'log'    => [
                'date'   => Carbon::parse($today)->translatedFormat('j M Y'),
                'weight' => round((float) $validated['weight'], 1),
                'note'   => $note,
            ],
        ]);
    }

    /**
     * Toggle Status Checklist Harian di MySQL (`daily_checklists`)
     */
    public function toggleChecklist(Request $request)
    {
        $userId = $this->currentUserId();

        $validated = $request->validate([
            'id' => 'required|integer|exists:daily_checklists,id',
        ]);

        $item = DB::table('daily_checklists')
            ->where('id', $validated['id'])
            ->where('user_id', $userId)
            ->first();

        if ($item) {
            DB::table('daily_checklists')
                ->where('id', $item->id)
                ->update([
                    'is_done'    => !$item->is_done,
                    'updated_at' => now(),
                ]);
        }

        return response()->json([
            'status' => 'success',
        ]);
    }

    /**
     * Hapus resep dari MySQL (`recipes`) beserta relasi & file gambar AI lokal jika ada
     */
    public function deleteRecipe(string $code)
    {
        $recipe = DB::table('recipes')->where('code', $code)->first();

        if (!$recipe) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Recipe not found.',
            ], 404);
        }

        if (!empty($recipe->image_url)) {
            $parsedPath = parse_url($recipe->image_url, PHP_URL_PATH) ?? '';
            if (preg_match('#/storage/(ai-recipes/.+)$#', $parsedPath, $matches)) {
                Storage::disk('public')->delete($matches[1]);
            }
        }

        DB::table('favorite_recipes')->where('recipe_id', $recipe->id)->delete();
        DB::table('meal_plans')->where('recipe_id', $recipe->id)->update(['recipe_id' => null]);
        DB::table('recipes')->where('id', $recipe->id)->delete();

        return response()->json([
            'status'  => 'success',
            'code'    => $code,
            'message' => 'Recipe deleted successfully.',
        ]);
    }
}