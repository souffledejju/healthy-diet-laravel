<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Tambah kolom profil nutrisi ke tabel users bawaan Laravel
        Schema::table('users', function (Blueprint $table) {
            $table->string('role', 100)->default('Mahasiswa Tingkat Akhir')->after('password');
            $table->string('avatar_url')->nullable()->after('role');
            $table->unsignedInteger('tdee')->default(2200)->after('avatar_url');
            $table->unsignedInteger('target_kcal')->default(1750)->after('tdee');
            $table->decimal('start_weight', 5, 1)->default(78.0)->after('target_kcal');
            $table->decimal('goal_weight', 5, 1)->default(71.5)->after('start_weight');
        });

        // Tabel katalog resep sehat
        Schema::create('recipes', function (Blueprint $table) {
            $table->id();
            $table->string('code', 20)->unique();
            $table->string('title', 180);
            $table->enum('category', ['sarapan', 'siang', 'malam', 'camilan']);
            $table->string('category_label', 50);
            $table->unsignedSmallInteger('kcal');
            $table->unsignedSmallInteger('protein');
            $table->unsignedSmallInteger('carbs');
            $table->unsignedSmallInteger('fat');
            $table->unsignedSmallInteger('prep_minutes')->default(10);
            $table->string('image_url', 500);
            $table->text('steps');
            $table->timestamps();
        });

        // Tabel jadwal makan 7 hari
        Schema::create('meal_plans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('recipe_id')->nullable()->constrained()->nullOnDelete();
            $table->date('week_start_date');
            $table->enum('day_key', ['mon', 'tue', 'wed', 'thu', 'fri', 'sat', 'sun']);
            $table->enum('slot_key', ['sarapan', 'siang', 'malam', 'camilan']);
            $table->timestamps();

            $table->unique(['user_id', 'week_start_date', 'day_key', 'slot_key'], 'uq_user_week_day_slot');
        });

        // Tabel resep favorit
        Schema::create('favorite_recipes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('recipe_id')->constrained()->cascadeOnDelete();
            $table->timestamp('created_at')->useCurrent();

            $table->unique(['user_id', 'recipe_id']);
        });

        // Tabel riwayat berat badan
        Schema::create('weight_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->date('recorded_date');
            $table->decimal('weight', 5, 1);
            $table->string('note')->nullable();
            $table->timestamps();
        });

        // Tabel checklist kepatuhan harian
        Schema::create('daily_checklists', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->date('task_date');
            $table->string('title', 160);
            $table->boolean('is_done')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('daily_checklists');
        Schema::dropIfExists('weight_logs');
        Schema::dropIfExists('favorite_recipes');
        Schema::dropIfExists('meal_plans');
        Schema::dropIfExists('recipes');

        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['role', 'avatar_url', 'tdee', 'target_kcal', 'start_weight', 'goal_weight']);
        });
    }
};