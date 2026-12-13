<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    /**
     * Tampilkan halaman Login
     */
    public function showLogin()
    {
        return view('auth.login');
    }

    /**
     * Proses Login menggunakan Auth::attempt() bawaan Laravel
     */
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $remember = $request->boolean('remember');

        if (Auth::attempt($credentials, $remember)) {
            $request->session()->regenerate();

            return redirect()->intended(route('planner.index'));
        }

        return back()->withErrors([
            'email' => 'Email atau kata sandi tidak sesuai dengan data kami.',
        ])->onlyInput('email');
    }

    /**
     * Tampilkan halaman Register
     */
    public function showRegister()
    {
        return view('auth.register');
    }

    /**
     * Proses Registrasi Akun Baru + Inisialisasi Data Diet Awal di MySQL
     */
    public function register(Request $request)
    {
        $validated = $request->validate([
            'name'         => ['required', 'string', 'max:120'],
            'email'        => ['required', 'string', 'email', 'max:160', 'unique:users,email'],
            'password'     => ['required', 'string', 'min:6', 'confirmed'],
            'start_weight' => ['nullable', 'numeric', 'min:30', 'max:250'],
            'goal_weight'  => ['nullable', 'numeric', 'min:30', 'max:250'],
        ]);

        $startWeight = (float) ($validated['start_weight'] ?? 70.0);
        $goalWeight  = (float) ($validated['goal_weight'] ?? 64.0);

        $user = User::create([
            'name'         => $validated['name'],
            'email'        => $validated['email'],
            'password'     => Hash::make($validated['password']),
            'role'         => 'Pengguna Sehat',
            'tdee'         => 2200,
            'target_kcal'  => 1750,
            'start_weight' => $startWeight,
            'goal_weight'  => $goalWeight,
        ]);

        // Buat catatan berat awal & checklist harian default untuk user baru
        DB::table('weight_logs')->insert([
            'user_id'       => $user->id,
            'recorded_date' => now()->toDateString(),
            'weight'        => $startWeight,
            'note'          => 'Berat awal saat mendaftar Healthy-Diet',
            'created_at'    => now(),
            'updated_at'    => now(),
        ]);

        DB::table('daily_checklists')->insert([
            ['user_id' => $user->id, 'task_date' => now()->toDateString(), 'title' => 'Catat berat badan pagi', 'is_done' => 0, 'created_at' => now(), 'updated_at' => now()],
            ['user_id' => $user->id, 'task_date' => now()->toDateString(), 'title' => 'Tanpa minuman manis kemasan', 'is_done' => 0, 'created_at' => now(), 'updated_at' => now()],
            ['user_id' => $user->id, 'task_date' => now()->toDateString(), 'title' => 'Minum 2.5L air mineral', 'is_done' => 0, 'created_at' => now(), 'updated_at' => now()],
            ['user_id' => $user->id, 'task_date' => now()->toDateString(), 'title' => 'Siapkan menu defisit hari ini', 'is_done' => 0, 'created_at' => now(), 'updated_at' => now()],
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('planner.index');
    }

    /**
     * Proses Logout & Hapus Session
     */
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}