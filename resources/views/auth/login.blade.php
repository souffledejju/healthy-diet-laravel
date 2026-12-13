<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale() ?? 'en') }}">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Sign In — Healthy-Diet (SDG 3)</title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Instrument+Sans:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet" />
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = {
      theme: {
        extend: {
          fontFamily: {
            sans: ['"Plus Jakarta Sans"', 'system-ui', 'sans-serif'],
            display: ['"Instrument Sans"', 'sans-serif']
          }
        }
      }
    };
  </script>
</head>
<body class="bg-[#F4F7FB] text-[#0F172A] min-h-screen flex items-center justify-center p-4 font-sans">
  <div class="w-full max-w-md bg-white border border-[#DCE5F2] rounded-2xl shadow-lg p-6 sm:p-8 space-y-6">
    <!-- Brand Header -->
    <div class="flex items-center gap-3">
      <div class="w-11 h-11 rounded-xl bg-blue-600 flex items-center justify-center text-white shadow-sm shrink-0">
        <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
          <path stroke-linecap="round" stroke-linejoin="round" d="M12 21a9 9 0 0 0 9-9c0-4.97-4.03-9-9-9S3 7.03 3 12c0 2.38.92 4.55 2.43 6.16" />
          <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.5c1.5-2.5 4.5-3.5 7-2.5-1 2.5-3 4.5-6 4.5-.6 0-1-.4-1-2Z" />
        </svg>
      </div>
      <div>
        <h1 class="font-display text-xl font-bold text-slate-900">Healthy-Diet</h1>
        <p class="text-xs text-slate-500">SDG 3 • Weight-Loss & Nutrition Planner</p>
      </div>
    </div>

    <div>
      <h2 class="font-display text-lg font-bold text-slate-900">Welcome Back</h2>
      <p class="text-xs text-slate-500 mt-1">Sign in to access your daily meal schedule & weight-loss progress.</p>
    </div>

    @if ($errors->any())
      <div class="p-3 rounded-xl bg-red-50 border border-red-200 text-xs text-red-700 font-medium">
        {{ $errors->first() }}
      </div>
    @endif

    <form method="POST" action="{{ route('login.post') }}" class="space-y-4">
      @csrf
      <div>
        <label for="email" class="block text-xs font-bold text-slate-700 mb-1">Email Address</label>
        <input
          id="email"
          name="email"
          type="email"
          value="{{ old('email') }}"
          placeholder="you@example.com"
          required
          autofocus
          class="w-full px-3.5 py-2.5 rounded-xl bg-[#F4F7FB] border border-[#DCE5F2] text-xs font-semibold text-slate-900 focus:outline-none focus:border-blue-600"
        />
      </div>

      <div>
        <label for="password" class="block text-xs font-bold text-slate-700 mb-1">Password</label>
        <input
          id="password"
          name="password"
          type="password"
          placeholder="Enter your password"
          required
          class="w-full px-3.5 py-2.5 rounded-xl bg-[#F4F7FB] border border-[#DCE5F2] text-xs font-semibold text-slate-900 focus:outline-none focus:border-blue-600"
        />
      </div>

      <div class="flex items-center justify-between text-xs">
        <label class="inline-flex items-center gap-2 text-slate-600 cursor-pointer">
          <input type="checkbox" name="remember" class="rounded border-slate-300 text-blue-600 focus:ring-blue-600" />
          <span>Remember me</span>
        </label>
      </div>

      <button
        type="submit"
        class="w-full py-2.5 px-4 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold shadow-sm transition-all"
      >
        Sign In to Meal Planner
      </button>
    </form>

    <p class="text-center text-xs text-slate-500 pt-2 border-t border-[#DCE5F2]">
      Don't have an account yet?
      <a href="{{ route('register') }}" class="font-bold text-blue-600 hover:underline">Create an Account</a>
    </p>
  </div>
</body>
</html>