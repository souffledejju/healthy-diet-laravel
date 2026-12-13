<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale() ?? 'en') }}">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Create Account — Healthy-Diet (SDG 3)</title>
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
  <div class="w-full max-w-md bg-white border border-[#DCE5F2] rounded-2xl shadow-lg p-6 sm:p-8 space-y-5">
    <div>
      <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-blue-50 border border-blue-100 text-[11px] font-semibold text-blue-700 mb-2">
        SDG 3 • Healthy Living
      </span>
      <h1 class="font-display text-xl font-bold text-slate-900">Create Your Healthy-Diet Account</h1>
      <p class="text-xs text-slate-500 mt-1">Set your weight goals and start planning a sustainable calorie deficit.</p>
    </div>

    @if ($errors->any())
      <div class="p-3 rounded-xl bg-red-50 border border-red-200 text-xs text-red-700 font-medium">
        <ul class="list-disc pl-4 space-y-1">
          @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
          @endforeach
        </ul>
      </div>
    @endif

    <form method="POST" action="{{ route('register.post') }}" class="space-y-3.5">
      @csrf
      <div>
        <label for="name" class="block text-xs font-bold text-slate-700 mb-1">Full Name</label>
        <input id="name" name="name" type="text" value="{{ old('name') }}" required placeholder="e.g., Alex Morgan" class="w-full px-3.5 py-2.5 rounded-xl bg-[#F4F7FB] border border-[#DCE5F2] text-xs font-semibold text-slate-900 focus:outline-none focus:border-blue-600" />
      </div>

      <div>
        <label for="email" class="block text-xs font-bold text-slate-700 mb-1">Email Address</label>
        <input id="email" name="email" type="email" value="{{ old('email') }}" required placeholder="you@example.com" class="w-full px-3.5 py-2.5 rounded-xl bg-[#F4F7FB] border border-[#DCE5F2] text-xs font-semibold text-slate-900 focus:outline-none focus:border-blue-600" />
      </div>

      <div class="grid grid-cols-2 gap-3">
        <div>
          <label for="start_weight" class="block text-xs font-bold text-slate-700 mb-1">Starting Weight (kg)</label>
          <input id="start_weight" name="start_weight" type="number" step="0.1" value="{{ old('start_weight', '70.0') }}" class="w-full px-3.5 py-2 rounded-xl bg-[#F4F7FB] border border-[#DCE5F2] text-xs font-bold text-slate-900 focus:outline-none focus:border-blue-600" />
        </div>
        <div>
          <label for="goal_weight" class="block text-xs font-bold text-slate-700 mb-1">Goal Weight (kg)</label>
          <input id="goal_weight" name="goal_weight" type="number" step="0.1" value="{{ old('goal_weight', '64.0') }}" class="w-full px-3.5 py-2 rounded-xl bg-[#F4F7FB] border border-[#DCE5F2] text-xs font-bold text-blue-700 focus:outline-none focus:border-blue-600" />
        </div>
      </div>

      <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
        <div>
          <label for="password" class="block text-xs font-bold text-slate-700 mb-1">Password</label>
          <input id="password" name="password" type="password" required placeholder="Min. 6 characters" class="w-full px-3.5 py-2 rounded-xl bg-[#F4F7FB] border border-[#DCE5F2] text-xs font-semibold text-slate-900 focus:outline-none focus:border-blue-600" />
        </div>
        <div>
          <label for="password_confirmation" class="block text-xs font-bold text-slate-700 mb-1">Confirm Password</label>
          <input id="password_confirmation" name="password_confirmation" type="password" required placeholder="Repeat password" class="w-full px-3.5 py-2 rounded-xl bg-[#F4F7FB] border border-[#DCE5F2] text-xs font-semibold text-slate-900 focus:outline-none focus:border-blue-600" />
        </div>
      </div>

      <button
        type="submit"
        class="w-full py-2.5 px-4 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold shadow-sm transition-all mt-2"
      >
        Create Account & Start Planning
      </button>
    </form>

    <p class="text-center text-xs text-slate-500 pt-2 border-t border-[#DCE5F2]">
      Already have an account?
      <a href="{{ route('login') }}" class="font-bold text-blue-600 hover:underline">Sign In</a>
    </p>
  </div>
</body>
</html>