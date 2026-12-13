<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. User Default
        DB::table('users')->insert([
            'id'           => 1,
            'name'         => 'Raka Pratama',
            'email'        => 'raka@healthydiet.id',
            'password'     => Hash::make('password'),
            'role'         => 'Mahasiswa Tingkat Akhir',
            'tdee'         => 2200,
            'target_kcal'  => 1750,
            'start_weight' => 78.0,
            'goal_weight'  => 71.5,
            'created_at'   => now(),
            'updated_at'   => now(),
        ]);

        // 2. 10 Resep Sehat
        DB::table('recipes')->insert([
            ['id' => 1, 'code' => 'r1', 'title' => 'Roti Gandum Telur Orak-Arik Alpukat', 'category' => 'sarapan', 'category_label' => 'Sarapan', 'kcal' => 375, 'protein' => 24, 'carbs' => 35, 'fat' => 15, 'prep_minutes' => 10, 'image_url' => 'https://images.unsplash.com/photo-1541519227354-08fa5d50c44d?auto=format&fit=crop&w=600&q=80', 'steps' => 'Panggang 2 lembar roti gandum utuh, masak 2 butir telur orak-arik tanpa mentega berlebih, dan sajikan dengan 40g irisan alpukat segar.'],
            ['id' => 2, 'code' => 'r2', 'title' => 'Oatmeal Pisang & Chia Seed', 'category' => 'sarapan', 'category_label' => 'Sarapan', 'kcal' => 330, 'protein' => 16, 'carbs' => 48, 'fat' => 8, 'prep_minutes' => 8, 'image_url' => 'https://images.unsplash.com/photo-1517673132405-a56a62b18caf?auto=format&fit=crop&w=600&q=80', 'steps' => 'Masak 50g rolled oats dengan susu rendah lemak selama 5 menit, tambahkan irisan pisang, 1 sdm chia seed, dan kayu manis.'],
            ['id' => 3, 'code' => 'r3', 'title' => 'Smoothie Bowl Berry & Greek Yogurt', 'category' => 'sarapan', 'category_label' => 'Sarapan', 'kcal' => 310, 'protein' => 20, 'carbs' => 42, 'fat' => 6, 'prep_minutes' => 7, 'image_url' => 'https://images.unsplash.com/photo-1590301157890-4810ed352733?auto=format&fit=crop&w=600&q=80', 'steps' => 'Blender 150g plain Greek yogurt dengan stroberi & blueberry beku, lalu beri taburan granola rendah gula.'],
            ['id' => 4, 'code' => 'r4', 'title' => 'Dada Ayam Panggang Sambal Matah & Nasi Merah', 'category' => 'siang', 'category_label' => 'Makan Siang', 'kcal' => 495, 'protein' => 45, 'carbs' => 48, 'fat' => 12, 'prep_minutes' => 15, 'image_url' => 'https://images.unsplash.com/photo-1532550907401-a500c9a57435?auto=format&fit=crop&w=600&q=80', 'steps' => 'Panggang 150g dada ayam marinasi bawang putih & jeruk nipis, sajikan dengan 100g nasi merah hangat dan sambal matah tanpa minyak berlebih.'],
            ['id' => 5, 'code' => 'r5', 'title' => 'Bowl Ikan Salmon Teriyaki & Brokoli', 'category' => 'siang', 'category_label' => 'Makan Siang', 'kcal' => 520, 'protein' => 38, 'carbs' => 46, 'fat' => 18, 'prep_minutes' => 18, 'image_url' => 'https://images.unsplash.com/photo-1467003909585-2f8a72700288?auto=format&fit=crop&w=600&q=80', 'steps' => 'Pan-sear 130g fillet salmon dengan saus teriyaki rendah sodium, lengkapi dengan brokoli kukus dan nasi putih porsi terukur.'],
            ['id' => 6, 'code' => 'r6', 'title' => 'Pepes Tahu Jamur & Tumis Kangkung', 'category' => 'siang', 'category_label' => 'Makan Siang', 'kcal' => 380, 'protein' => 28, 'carbs' => 34, 'fat' => 14, 'prep_minutes' => 15, 'image_url' => 'https://images.unsplash.com/photo-1512621776951-a57141f2eefd?auto=format&fit=crop&w=600&q=80', 'steps' => 'Kukus tahu putih & jamur tiram berbumbu kemangi selama 12 menit, sajikan bersama tumis kangkung bawang putih.'],
            ['id' => 7, 'code' => 'r7', 'title' => 'Sup Ayam Bening Sayuran & Kentang', 'category' => 'malam', 'category_label' => 'Makan Malam', 'kcal' => 410, 'protein' => 32, 'carbs' => 34, 'fat' => 15, 'prep_minutes' => 15, 'image_url' => 'https://images.unsplash.com/photo-1547592166-23ac45744acd?auto=format&fit=crop&w=600&q=80', 'steps' => 'Rebus kaldu ayam tanpa kulit bersama wortel, buncis, kentang rebus, dan seledri untuk makan malam ringan dan mengenyangkan.'],
            ['id' => 8, 'code' => 'r8', 'title' => 'Tempe Bakar Lada Hitam & Salad Sayur', 'category' => 'malam', 'category_label' => 'Makan Malam', 'kcal' => 365, 'protein' => 26, 'carbs' => 32, 'fat' => 14, 'prep_minutes' => 12, 'image_url' => 'https://images.unsplash.com/photo-1546069901-ba9599a7e63c?auto=format&fit=crop&w=600&q=80', 'steps' => 'Panggang potongan tempe marinasi lada hitam & kecap manis rendah gula, padukan dengan salad selada, tomat ceri, dan timun.'],
            ['id' => 9, 'code' => 'r9', 'title' => 'Ikan Dori Panggang Lemon & Asparagus', 'category' => 'malam', 'category_label' => 'Makan Malam', 'kcal' => 390, 'protein' => 34, 'carbs' => 24, 'fat' => 16, 'prep_minutes' => 14, 'image_url' => 'https://images.unsplash.com/photo-1519708227418-c8fd9a32b7a2?auto=format&fit=crop&w=600&q=80', 'steps' => 'Panggang fillet ikan dori dengan perasan lemon dan lada hitam selama 10 menit, sajikan bersama tumis asparagus.'],
            ['id' => 10, 'code' => 'r10', 'title' => 'Edamame Rebus & Apel Fuji Potong', 'category' => 'camilan', 'category_label' => 'Camilan Sehat', 'kcal' => 195, 'protein' => 15, 'carbs' => 26, 'fat' => 4, 'prep_minutes' => 6, 'image_url' => 'https://images.unsplash.com/photo-1576045057995-568f588f82fb?auto=format&fit=crop&w=600&q=80', 'steps' => 'Rebus 100g edamame dengan sedikit garam laut selama 5 menit dan sajikan bersama 1 buah apel segar.'],
        ]);

        // 3. Resep Favorit Default
        DB::table('favorite_recipes')->insert([
            ['user_id' => 1, 'recipe_id' => 1],
            ['user_id' => 1, 'recipe_id' => 4],
            ['user_id' => 1, 'recipe_id' => 5],
            ['user_id' => 1, 'recipe_id' => 8],
        ]);

        // 4. Jadwal 7 Hari
        $plans = [
            ['mon', 'sarapan', 1], ['mon', 'siang', 4], ['mon', 'malam', 7], ['mon', 'camilan', 10],
            ['tue', 'sarapan', 2], ['tue', 'siang', 5], ['tue', 'malam', 8], ['tue', 'camilan', 10],
            ['wed', 'sarapan', 3], ['wed', 'siang', 6], ['wed', 'malam', 9], ['wed', 'camilan', 10],
            ['thu', 'sarapan', 1], ['thu', 'siang', 4], ['thu', 'malam', 8], ['thu', 'camilan', 10],
            ['fri', 'sarapan', 2], ['fri', 'siang', 5], ['fri', 'malam', 7], ['fri', 'camilan', 10],
            ['sat', 'sarapan', 3], ['sat', 'siang', 4], ['sat', 'malam', 9], ['sat', 'camilan', 10],
            ['sun', 'sarapan', 1], ['sun', 'siang', null], ['sun', 'malam', 7], ['sun', 'camilan', null],
        ];

        foreach ($plans as [$day, $slot, $recipeId]) {
            DB::table('meal_plans')->insert([
                'user_id'         => 1,
                'recipe_id'       => $recipeId,
                'week_start_date' => '2026-11-24',
                'day_key'         => $day,
                'slot_key'        => $slot,
                'created_at'      => now(),
                'updated_at'      => now(),
            ]);
        }

        // 5. Riwayat Penimbangan Berat Badan
        DB::table('weight_logs')->insert([
            ['user_id' => 1, 'recorded_date' => '2026-11-01', 'weight' => 78.0, 'note' => 'Hari pertama program defisit sehat'],
            ['user_id' => 1, 'recorded_date' => '2026-11-08', 'weight' => 77.1, 'note' => 'Konsisten jalan kaki 8.000 langkah'],
            ['user_id' => 1, 'recorded_date' => '2026-11-15', 'weight' => 76.2, 'note' => 'Meal prep 5 hari berjalan lancar'],
            ['user_id' => 1, 'recorded_date' => '2026-11-23', 'weight' => 75.4, 'note' => 'Energi stabil & tidur lebih nyenyak'],
        ]);

        // 6. Checklist Harian
        DB::table('daily_checklists')->insert([
            ['user_id' => 1, 'task_date' => '2026-11-24', 'title' => 'Catat berat badan pagi', 'is_done' => 0],
            ['user_id' => 1, 'task_date' => '2026-11-24', 'title' => 'Tanpa minuman manis kemasan', 'is_done' => 0],
            ['user_id' => 1, 'task_date' => '2026-11-24', 'title' => 'Minum 2.5L air mineral', 'is_done' => 1],
            ['user_id' => 1, 'task_date' => '2026-11-24', 'title' => 'Meal prep dada ayam & sayur', 'is_done' => 1],
        ]);
    }
}
