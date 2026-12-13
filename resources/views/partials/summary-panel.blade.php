<!-- ==================== 3. RIGHT SUMMARY PANEL ==================== -->
<aside class="w-full lg:w-[290px] xl:w-[320px] shrink-0 bg-surface border-t lg:border-t-0 lg:border-l border-borderSubtle p-4 sm:p-5 flex flex-col justify-between gap-4">
  <!-- Top Group: Daily Summary + Macros + Checklist -->
  <div class="space-y-4">
    <!-- Header -->
    <div>
      <div class="flex items-center justify-between mb-1">
        <span class="text-[10px] font-bold uppercase tracking-wider text-olive-700">Daily Summary</span>
        <span id="rightStatusPill" class="px-2 py-0.5 rounded-full bg-olive-50 border border-olive-100 text-[10px] font-bold text-olive-700">Deficit On Track</span>
      </div>
      <h3 id="rightDayHeading" class="font-display text-base font-bold text-ink-900 leading-tight">Mon, Nov 24 Summary</h3>
      <p id="rightDeficitSub" class="text-[11px] text-ink-500 mt-0.5">Healthy Deficit: -725 kcal below TDEE</p>
    </div>

    <!-- Donut Progress Card -->
    <div class="p-3.5 rounded-2xl bg-canvas border border-borderSubtle flex items-center gap-3.5">
      <div class="relative w-16 h-16 shrink-0">
        <svg class="w-16 h-16 -rotate-90" viewBox="0 0 64 64">
          <circle cx="32" cy="32" r="25" stroke="#DCE5F2" stroke-width="6" fill="none" />
          <circle
            id="calorieRingCircle"
            cx="32"
            cy="32"
            r="25"
            stroke="#2563EB"
            stroke-width="6"
            stroke-linecap="round"
            fill="none"
            stroke-dasharray="157.08"
            stroke-dashoffset="25"
          />
        </svg>
        <div class="absolute inset-0 flex items-center justify-center">
          <span id="caloriePercentLabel" class="text-xs font-extrabold text-ink-900">84%</span>
        </div>
      </div>

      <div class="min-w-0">
        <div class="flex items-baseline gap-1">
          <span id="rightTotalKcal" class="font-display text-xl font-bold text-ink-900">1,475</span>
          <span id="rightGoalKcal" class="text-xs font-medium text-ink-400">/ 1,750</span>
        </div>
        <p class="text-[10px] text-ink-400">kcal planned</p>
        <p id="rightRemainingKcal" class="text-[11px] font-bold text-olive-700 mt-0.5">275 kcal remaining</p>
      </div>
    </div>

    <!-- Macronutrient Bars -->
    <div class="space-y-2.5">
      <p class="text-[10px] font-bold uppercase tracking-wider text-ink-400">Macronutrient Breakdown</p>

      <div>
        <div class="flex items-center justify-between text-[11px] mb-1">
          <span class="font-semibold text-ink-700">Protein</span>
          <span><strong id="macroProVal" class="text-ink-900">116g</strong> <span class="text-ink-400">/ 130g</span></span>
        </div>
        <div class="w-full h-2 rounded-full bg-surfaceMuted overflow-hidden">
          <div id="macroProBar" class="h-full rounded-full bg-olive-600 transition-all duration-300" style="width: 89%;"></div>
        </div>
      </div>

      <div>
        <div class="flex items-center justify-between text-[11px] mb-1">
          <span class="font-semibold text-ink-700">Carbohydrates</span>
          <span><strong id="macroCarbVal" class="text-ink-900">143g</strong> <span class="text-ink-400">/ 175g</span></span>
        </div>
        <div class="w-full h-2 rounded-full bg-surfaceMuted overflow-hidden">
          <div id="macroCarbBar" class="h-full rounded-full bg-ochre-500 transition-all duration-300" style="width: 82%;"></div>
        </div>
      </div>

      <div>
        <div class="flex items-center justify-between text-[11px] mb-1">
          <span class="font-semibold text-ink-700">Healthy Fats</span>
          <span><strong id="macroFatVal" class="text-ink-900">46g</strong> <span class="text-ink-400">/ 55g</span></span>
        </div>
        <div class="w-full h-2 rounded-full bg-surfaceMuted overflow-hidden">
          <div id="macroFatBar" class="h-full rounded-full bg-terracotta-500 transition-all duration-300" style="width: 84%;"></div>
        </div>
      </div>
    </div>

    <!-- Daily Habit & Prep Checklist -->
    <div class="space-y-2">
      <div id="dailyChecklistContainer" class="space-y-1.5"></div>
      <div class="flex items-center justify-between pt-0.5">
        <span class="text-[10px] font-bold uppercase tracking-wider text-ink-400">Daily Habit & Prep Checklist</span>
        <span id="checklistProgressBadge" class="text-[11px] font-bold text-olive-700">2/4</span>
      </div>
    </div>
  </div>

  <!-- Bottom Group: SDG 3 Info & CTA Button -->
  <div class="space-y-2.5">
    <div class="p-3 rounded-xl bg-olive-50 border border-olive-100 text-[11px] text-ink-700 leading-relaxed">
      <strong class="text-olive-700">SDG 3 Focus:</strong> <span id="sdgFocusCopy">A moderate calorie deficit (-450 kcal/day) preserves lean muscle & daily energy without extreme dieting.</span>
    </div>

    <button
      type="button"
      onclick="openWeightModal()"
      class="w-full py-2.5 px-4 rounded-xl bg-ink-900 hover:bg-olive-700 text-white text-xs font-bold flex items-center justify-center gap-2 shadow-sm transition-all"
    >
      <span>⚖️</span>
      <span>Log Today's Weight</span>
    </button>
  </div>
</aside>
