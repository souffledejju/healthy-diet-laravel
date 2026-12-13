<!-- ==================== 1. LEFT SIDEBAR ==================== -->
<aside class="w-full lg:w-[235px] xl:w-[250px] shrink-0 bg-surface border-b lg:border-b-0 lg:border-r border-borderSubtle p-4 sm:p-5 flex flex-col justify-between gap-4">
  <!-- Top Group: Brand, SDG Badge & Navigation -->
  <div class="space-y-4">
    <div class="flex items-center justify-between gap-3">
      <a href="{{ url('/') }}" class="flex items-center gap-3 group">
        <div class="w-10 h-10 rounded-xl bg-olive-600 flex items-center justify-center text-white shadow-sm shrink-0">
          <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 21a9 9 0 0 0 9-9c0-4.97-4.03-9-9-9S3 7.03 3 12c0 2.38.92 4.55 2.43 6.16" />
            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.5c1.5-2.5 4.5-3.5 7-2.5-1 2.5-3 4.5-6 4.5-.6 0-1-.4-1-2Z" />
          </svg>
        </div>
        <div>
          <h1 class="font-display text-base font-bold text-ink-900 tracking-tight leading-tight group-hover:text-olive-700 transition-colors">
            {{ config('app.name', 'Healthy-Diet') }}
          </h1>
          <p class="text-[11px] font-medium text-ink-400">Weight-Loss Planner</p>
        </div>
      </a>

      <span class="lg:hidden inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-olive-50 border border-olive-100 text-[10px] font-bold text-olive-700">
        <span class="w-1.5 h-1.5 rounded-full bg-olive-600"></span>
        SDG 3
      </span>
    </div>

    <!-- SDG 3 Pill (Desktop) -->
    <div class="hidden lg:inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-olive-50 border border-olive-100 text-[11px] font-semibold text-olive-700">
      <span class="w-1.5 h-1.5 rounded-full bg-olive-600"></span>
      <span>SDG 3 • Good Health</span>
    </div>

    <!-- Navigation Menu -->
    <div>
      <p class="hidden lg:block px-2.5 mb-2 text-[10px] font-bold uppercase tracking-wider text-ink-400">Main Menu</p>
      <nav class="flex lg:flex-col gap-1.5 overflow-x-auto no-scrollbar pb-1 lg:pb-0" aria-label="Main Navigation">
        <button
          type="button"
          id="nav-planner"
          onclick="switchView('planner')"
          class="nav-item shrink-0 lg:w-full flex items-center justify-start gap-2.5 px-3 py-2.5 rounded-xl text-xs font-bold bg-olive-50 text-olive-700 border border-olive-100 transition-all text-left"
        >
          <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <rect x="3" y="4" width="18" height="18" rx="2" />
            <path d="M16 2v4M8 2v4M3 10h18" />
          </svg>
          <span>7-Day Meal Planner</span>
        </button>

        <button
          type="button"
          id="nav-catalog"
          onclick="switchView('catalog')"
          class="nav-item shrink-0 lg:w-full flex items-center justify-start gap-2.5 px-3 py-2.5 rounded-xl text-xs font-medium text-ink-500 hover:bg-surfaceMuted hover:text-ink-900 border border-transparent transition-all text-left"
        >
          <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
          </svg>
          <span>Recipe Catalog</span>
        </button>

        <button
          type="button"
          id="nav-favorites"
          onclick="switchView('favorites')"
          class="nav-item shrink-0 lg:w-full flex items-center justify-between gap-2 px-3 py-2.5 rounded-xl text-xs font-medium text-ink-500 hover:bg-surfaceMuted hover:text-ink-900 border border-transparent transition-all text-left"
        >
          <span class="flex items-center gap-2.5">
            <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
              <path stroke-linecap="round" stroke-linejoin="round" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
            </svg>
            <span>Favorite Recipes</span>
          </span>
          <span id="sidebarFavCount" class="px-1.5 py-0.5 text-[10px] font-bold rounded-full bg-olive-100 text-olive-700">4</span>
        </button>

        <button
          type="button"
          id="nav-progress"
          onclick="switchView('progress')"
          class="nav-item shrink-0 lg:w-full flex items-center justify-start gap-2.5 px-3 py-2.5 rounded-xl text-xs font-medium text-ink-500 hover:bg-surfaceMuted hover:text-ink-900 border border-transparent transition-all text-left"
        >
          <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6" />
          </svg>
          <span>Progress Tracker</span>
        </button>
      </nav>
    </div>

    <!-- Weekly Consistency Mini Card (Desktop) -->
    <div class="hidden lg:block pt-1">
      <p class="px-2.5 mb-2 text-[10px] font-bold uppercase tracking-wider text-ink-400">Weekly Overview</p>
      <div class="p-3 rounded-xl bg-olive-50/80 border border-olive-100 space-y-2">
        <div class="flex items-center justify-between">
          <span class="text-[11px] font-semibold text-ink-900">Week 4</span>
          <span class="text-[10px] font-bold text-olive-700 bg-surface px-2 py-0.5 rounded-full border border-olive-100">Active Deficit</span>
        </div>
        <p class="text-[11px] text-ink-500 leading-relaxed">
          Average <strong id="sidebarAvgKcal" class="text-ink-900">1,680 kcal</strong>/day
        </p>
        <div class="w-full h-1.5 bg-surface rounded-full overflow-hidden">
          <div class="h-full bg-olive-600 rounded-full" style="width: 92%;"></div>
        </div>
        <p class="text-[10px] font-semibold text-olive-700">92% schedule consistency</p>
      </div>
    </div>
  </div>

  <!-- Bottom Group: Daily Deficit Target, Editable Profile & Sign Out -->
  <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-1 gap-2 pt-2 border-t border-borderSubtle lg:border-t-0 lg:pt-0">
    <!-- Daily Deficit Target Card -->
    <div class="p-3 rounded-xl bg-canvas border border-borderSubtle">
      <div class="flex items-center justify-between mb-1">
        <span class="text-[10px] font-bold uppercase tracking-wider text-ink-400">Daily Deficit Target</span>
        <span class="w-2 h-2 rounded-full bg-olive-600"></span>
      </div>
      <p id="sidebarTargetKcal" class="font-display text-lg font-bold text-ink-900 leading-tight">
        {{ number_format($activeProfile['targetKcal'], 0, '.', ',') }} kcal
      </p>
      <p id="sidebarTdeeInfo" class="text-[11px] text-ink-500 mt-0.5">
        TDEE {{ number_format($activeProfile['tdee'], 0, '.', ',') }} kcal • <span class="text-olive-700 font-semibold">-{{ $activeProfile['tdee'] - $activeProfile['targetKcal'] }} kcal/day</span>
      </p>
    </div>

    <!-- Customizable Profile Card -->
    <button
      type="button"
      onclick="openProfileModal()"
      title="Click to edit your photo, name, and nutrition targets"
      class="w-full p-2.5 rounded-xl bg-surface border border-borderSubtle hover:border-olive-600 hover:bg-olive-50/40 flex items-center justify-between gap-2.5 transition-all text-left group"
    >
      <div class="flex items-center gap-2.5 min-w-0">
        <div id="sidebarAvatarContainer" class="w-9 h-9 rounded-full bg-olive-600 text-white font-bold text-xs flex items-center justify-center shrink-0 overflow-hidden border border-olive-200">
          AM
        </div>
        <div class="min-w-0">
          <p id="sidebarUserName" class="text-xs font-bold text-ink-900 truncate group-hover:text-olive-700 transition-colors">{{ $activeProfile['name'] }}</p>
          <p id="sidebarUserGoal" class="text-[10px] font-semibold text-terracotta-600 truncate">Goal -6.5 kg • Edit Profile</p>
        </div>
      </div>
      <span class="w-6 h-6 rounded-lg bg-surfaceMuted group-hover:bg-olive-600 group-hover:text-white text-ink-500 flex items-center justify-center shrink-0 transition-colors">
        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
          <path stroke-linecap="round" stroke-linejoin="round" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
        </svg>
      </span>
    </button>

    <!-- Sign Out Button -->
    <form method="POST" action="{{ route('logout') }}" class="sm:col-span-2 lg:col-span-1">
      @csrf
      <button
        type="submit"
        class="w-full py-2 px-3 rounded-xl border border-red-100 bg-red-50/70 hover:bg-red-100 text-red-600 text-[11px] font-bold flex items-center justify-center gap-1.5 transition-colors"
      >
        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
          <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
        </svg>
        <span>Sign Out</span>
      </button>
    </form>
  </div>
</aside>