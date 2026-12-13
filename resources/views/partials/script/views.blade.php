<script>
  // CATALOG & FAVORITES VIEWS
  function buildRecipeCardHTML(r) {
    const isFav = favorites.includes(r.id);
    return `
      <div class="rounded-2xl bg-surface border border-borderSubtle shadow-card hover:shadow-cardHover overflow-hidden flex flex-col justify-between transition-all">
        <div>
          <div class="relative h-40 bg-surfaceMuted overflow-hidden">
            <img src="${r.img}" alt="${r.title}" onerror="this.src='https://placehold.co/400x220/EFF6FF/2563EB?text=Healthy+Meal'" class="w-full h-full object-cover" />
            <span class="absolute top-3 left-3 px-2.5 py-0.5 rounded-full bg-surface/95 text-[10px] font-bold text-ink-900 shadow-xs">${r.prep}m</span>
            <button type="button" onclick="toggleFavoriteRecipe('${r.id}')" title="Save to Favorites"
              class="absolute top-3 right-3 w-7 h-7 rounded-full bg-surface/95 flex items-center justify-center text-xs shadow-xs ${
                isFav ? 'text-olive-600' : 'text-ink-400 hover:text-olive-600'
              }">
              ${isFav ? '♥' : '♡'}
            </button>
          </div>
          <div class="p-4 space-y-2.5">
            <div class="flex items-center justify-between">
              <span class="text-[10px] font-bold uppercase tracking-wider text-olive-700">${r.categoryLabel}</span>
              <span class="px-2 py-0.5 rounded-md bg-terracotta-50 text-terracotta-600 text-[11px] font-bold">${r.kcal} kcal</span>
            </div>
            <h3 class="text-sm font-bold text-ink-900 leading-snug line-clamp-1">${r.title}</h3>
            <div class="grid grid-cols-3 gap-1.5 pt-1 text-center text-[10px]">
              <div class="py-1 rounded-lg bg-olive-50 text-olive-700 font-bold">P: ${r.protein}g</div>
              <div class="py-1 rounded-lg bg-canvas text-ink-700 font-semibold">C: ${r.carbs}g</div>
              <div class="py-1 rounded-lg bg-canvas text-ink-700 font-semibold">F: ${r.fat}g</div>
            </div>
          </div>
        </div>

        <div class="px-4 pb-4 pt-1 flex items-center gap-1.5">
          <button type="button" onclick="openDetailModal('${r.id}')" class="flex-1 py-2 rounded-xl border border-borderSubtle hover:bg-canvas text-xs font-semibold text-ink-700 transition-colors">
            Details
          </button>
          <button type="button" onclick="quickAddRecipeToSelectedDay('${r.id}')" class="flex-1 py-2 rounded-xl bg-olive-600 hover:bg-olive-700 text-white text-xs font-bold transition-colors">
            + Schedule
          </button>
          <button type="button" onclick="deleteRecipe('${r.id}')" title="Delete Recipe"
            class="px-2.5 py-2 rounded-xl border border-red-200 bg-red-50 hover:bg-red-100 text-red-600 text-xs font-bold transition-colors">
            Delete
          </button>
        </div>
      </div>
    `;
  }

  async function deleteRecipe(code) {
    const recipe = typeof getRecipeById === 'function'
      ? getRecipeById(code)
      : RECIPES.find(r => r.id === code);

    const label = recipe?.title ? `"${recipe.title}"` : 'this recipe';
    if (!confirm(`Delete ${label} from catalog?`)) return;

    const csrfToken = (typeof LARAVEL_CSRF_TOKEN !== 'undefined' && LARAVEL_CSRF_TOKEN)
      ? LARAVEL_CSRF_TOKEN
      : (document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '');

    try {
      const res = await fetch(`/meal-planner/recipes/${encodeURIComponent(code)}`, {
        method: 'DELETE',
        headers: {
          'X-CSRF-TOKEN': csrfToken,
          'Accept': 'application/json',
          'Content-Type': 'application/json',
        },
      });

      const data = await res.json();

      if (!res.ok || data.status !== 'success') {
        showToast(data?.message || 'Failed to delete recipe.');
        return;
      }

      const recipeIdx = RECIPES.findIndex(r => r.id === code);
      if (recipeIdx !== -1) {
        RECIPES.splice(recipeIdx, 1);
      }

      if (Array.isArray(favorites)) {
        const favIdx = favorites.indexOf(code);
        if (favIdx !== -1) {
          favorites.splice(favIdx, 1);
        }
      }

      if (typeof weeklyPlan === 'object' && weeklyPlan !== null) {
        Object.keys(weeklyPlan).forEach(day => {
          Object.keys(weeklyPlan[day] || {}).forEach(slot => {
            if (weeklyPlan[day][slot] === code) {
              weeklyPlan[day][slot] = null;
            }
          });
        });
      }

      renderCatalogView();
      renderFavoritesView();
      if (typeof renderPlannerGrid === 'function') renderPlannerGrid();
      if (typeof renderRightSummary === 'function') renderRightSummary();
      showToast('Recipe deleted.');
    } catch (err) {
      showToast('Network error while deleting recipe.');
    }
  }

  function quickAddRecipeToSelectedDay(recipeId) {
    const recipe = getRecipeById(recipeId);
    if (!recipe) return;
    weeklyPlan[selectedDay][recipe.category] = recipe.id;
    sendToLaravel('/meal-planner/slot', 'POST', {
      week_start_date: activeWeekStartIso, day_key: selectedDay, slot_key: recipe.category, recipe_code: recipe.id
    });
    renderPlannerGrid();
    renderRightSummary();
    const dayObj = DAYS.find(d => d.key === selectedDay);
    showToast(`${recipe.title} added to ${dayObj.label}!`);
  }

  function renderCatalogView() {
    const search = (document.getElementById('catalogSearchInput')?.value || '').toLowerCase();
    const cat = document.getElementById('catalogCategoryFilter')?.value || 'ALL';

    const filtered = RECIPES.filter(r => {
      const matchCat = cat === 'ALL' || r.category === cat;
      const matchSearch = r.title.toLowerCase().includes(search) || r.steps.toLowerCase().includes(search);
      return matchCat && matchSearch;
    });

    document.getElementById('catalogGrid').innerHTML = filtered.map(buildRecipeCardHTML).join('');
  }

  function renderFavoritesView() {
    const favRecipes = RECIPES.filter(r => favorites.includes(r.id));
    const grid = document.getElementById('favoritesGrid');
    if (favRecipes.length === 0) {
      grid.innerHTML = `<div class="col-span-full p-10 rounded-2xl bg-surface border border-borderSubtle text-center text-sm text-ink-500">No favorite recipes yet. Click the heart icon in the Recipe Catalog to save your favorites.</div>`;
      return;
    }
    grid.innerHTML = favRecipes.map(buildRecipeCardHTML).join('');
  }

  // AI RECIPE GENERATOR MODAL & API CALL
  function openAiRecipeModal(defaultCategory = 'siang') {
    const catSelect = document.getElementById('aiRecipeCategory');
    if (catSelect && defaultCategory) {
      catSelect.value = defaultCategory;
    }
    document.getElementById('aiRecipePrompt').value = '';
    document.getElementById('aiRecipeModal').classList.remove('hidden');
  }

  async function submitAiRecipe() {
    const category = document.getElementById('aiRecipeCategory').value;
    const promptVal = document.getElementById('aiRecipePrompt').value.trim();
    const submitBtn = document.getElementById('aiRecipeSubmitBtn');

    if (!promptVal) {
      showToast('Please describe the ingredients or meal you want.');
      return;
    }

    submitBtn.disabled = true;
    submitBtn.textContent = 'Generating with AI...';

    try {
      const response = await fetch('/meal-planner/ai-recipe', {
        method: 'POST',
        headers: {
          'X-CSRF-TOKEN': LARAVEL_CSRF_TOKEN,
          'Accept': 'application/json',
          'Content-Type': 'application/json'
        },
        body: JSON.stringify({ prompt: promptVal, category })
      });

      const data = await response.json();

      if (!response.ok || !data?.recipe) {
        showToast(data?.message || 'Failed to generate recipe. Please check your Gemini API key.');
        return;
      }

      // Masukkan resep baru ke state frontend
      RECIPES.unshift(data.recipe);
      closeModal('aiRecipeModal');

      // Jika user membuka AI generator dari Modal Pilih Makanan (+ Add Meal), langsung pasang ke slotnya
      const pickerModalEl = document.getElementById('pickerModal');
      if (pickerModalEl && !pickerModalEl.classList.contains('hidden') && activePickerContext?.dayKey && activePickerContext?.slotKey) {
        assignRecipeToSlot(data.recipe.id);
      }

      renderCatalogView();
      renderPlannerGrid();
      renderRightSummary();
      showToast(`✨ "${data.recipe.title}" generated & saved to database!`);
    } catch (err) {
      showToast('Network error while connecting to Gemini AI.');
    } finally {
      submitBtn.disabled = false;
      submitBtn.textContent = '✨ Generate & Save Recipe';
    }
  }

  // PROGRESS TRACKER VIEW & SVG LINE CHART
  function renderProgressView() {
    const startW = userProfile.startWeight;
    const goalW = userProfile.goalWeight;
    const latest = weightLogs[weightLogs.length - 1];
    const currentW = latest ? latest.weight : startW;
    const delta = (currentW - startW).toFixed(1);
    const remaining = Math.max(0, currentW - goalW).toFixed(1);

    document.getElementById('progStartWeight').textContent = `${startW.toFixed(1)} kg`;
    document.getElementById('progCurrentWeight').textContent = `${currentW.toFixed(1)} kg`;
    document.getElementById('progDeltaWeight').textContent = `${delta} kg achieved`;
    document.getElementById('progGoalWeight').textContent = `${goalW.toFixed(1)} kg`;
    document.getElementById('progRemainingWeight').textContent = `${remaining} kg to go`;
    document.getElementById('progTargetBadge').textContent = `Goal: ${goalW.toFixed(1)} kg`;

    document.getElementById('weightHistoryList').innerHTML = [...weightLogs].reverse().map(log => `
      <div class="p-3 rounded-xl bg-canvas border border-borderSubtle flex items-center justify-between gap-2">
        <div>
          <p class="text-xs font-bold text-ink-900">${log.date}</p>
          <p class="text-[11px] text-ink-500">${log.note}</p>
        </div>
        <span class="px-2.5 py-1 rounded-lg bg-olive-50 text-olive-700 text-xs font-extrabold">${log.weight.toFixed(1)} kg</span>
      </div>
    `).join('');

    const chartEl = document.getElementById('weightChartWrapper');
    const w = 640, h = 210, padX = 42, padY = 26;
    const weights = weightLogs.map(l => l.weight);
    const maxW = Math.max(...weights, startW) + 0.6;
    const minW = Math.min(...weights, goalW) - 0.6;

    const points = weightLogs.map((log, i) => {
      const x = weightLogs.length === 1 ? w / 2 : padX + (i / (weightLogs.length - 1)) * (w - padX * 2);
      const y = padY + ((maxW - log.weight) / (maxW - minW)) * (h - padY * 2);
      return { x, y, ...log };
    });

    const polylineStr = points.map(p => `${p.x},${p.y}`).join(' ');
    const targetY = padY + ((maxW - goalW) / (maxW - minW)) * (h - padY * 2);

    chartEl.innerHTML = `
      <svg viewBox="0 0 ${w} ${h}" class="w-full h-full overflow-visible">
        <line x1="${padX}" y1="${targetY}" x2="${w - padX}" y2="${targetY}" stroke="#0284C7" stroke-dasharray="5 5" stroke-width="1.5" />
        <text x="${w - padX}" y="${targetY - 6}" text-anchor="end" fill="#0369A1" font-size="10" font-weight="700">Goal Weight ${goalW.toFixed(1)} kg</text>
        <polyline fill="none" stroke="#2563EB" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" points="${polylineStr}" />
        ${points.map(p => `
          <circle cx="${p.x}" cy="${p.y}" r="5" fill="#FFFFFF" stroke="#2563EB" stroke-width="3" />
          <text x="${p.x}" y="${p.y - 10}" text-anchor="middle" fill="#0F172A" font-size="11" font-weight="700">${p.weight.toFixed(1)}</text>
          <text x="${p.x}" y="${h - 4}" text-anchor="middle" fill="#64748B" font-size="10">${p.date.replace(/,\s*\d{4}/, '')}</text>
        `).join('')}
      </svg>
    `;
  }

  // INITIALIZE ON LOAD
  window.addEventListener('DOMContentLoaded', () => {
    // Otomatis tambahkan tombol "✨ Generate with AI" di sebelah filter Recipe Catalog
    const catFilter = document.getElementById('catalogCategoryFilter');
    if (catFilter && catFilter.parentElement && !document.getElementById('openAiCatalogBtn')) {
      const aiBtn = document.createElement('button');
      aiBtn.id = 'openAiCatalogBtn';
      aiBtn.type = 'button';
      aiBtn.onclick = () => openAiRecipeModal('siang');
      aiBtn.className = 'px-3.5 py-2 rounded-xl bg-olive-600 hover:bg-olive-700 text-white text-xs font-bold shadow-xs shrink-0 transition-colors';
      aiBtn.textContent = '✨ Generate with AI';
      catFilter.parentElement.appendChild(aiBtn);
    }

    renderProfileUI();
    renderCatalogView();
    renderFavoritesView();
  });
</script>