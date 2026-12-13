<script>
  // PROFILE UI & CUSTOMIZATION
  function renderProfileUI() {
    const diffWeight = (userProfile.goalWeight - userProfile.startWeight).toFixed(1);
    const weightSign = diffWeight > 0 ? '+' : '';
    const kcalDiff = userProfile.targetKcal - userProfile.tdee;
    const kcalSign = kcalDiff > 0 ? '+' : '';

    document.getElementById('sidebarUserName').textContent = userProfile.name;
    document.getElementById('sidebarUserGoal').textContent = `Goal ${weightSign}${diffWeight} kg • Edit Profile`;
    document.getElementById('sidebarTargetKcal').textContent = `${userProfile.targetKcal.toLocaleString('en-US')} kcal`;
    document.getElementById('sidebarTdeeInfo').innerHTML = `TDEE ${userProfile.tdee.toLocaleString('en-US')} kcal • <span class="text-olive-700 font-semibold">${kcalSign}${kcalDiff} kcal/day</span>`;
    document.getElementById('sdgFocusCopy').textContent = kcalDiff <= 0
      ? `A moderate calorie deficit (${kcalDiff} kcal/day) preserves lean muscle & daily energy without extreme dieting.`
      : `A controlled calorie surplus (+${kcalDiff} kcal/day) supports healthy weight gain & muscle recovery.`;

    const avatarContainer = document.getElementById('sidebarAvatarContainer');
    if (userProfile.avatarUrl) {
      avatarContainer.innerHTML = `<img src="${userProfile.avatarUrl}" alt="${userProfile.name}" class="w-full h-full object-cover" />`;
    } else {
      avatarContainer.textContent = getInitials(userProfile.name);
    }

    renderPlannerGrid();
    renderRightSummary();
    renderProgressView();
  }

  function openProfileModal() {
    tempModalAvatarUrl = userProfile.avatarUrl;
    document.getElementById('profNameInput').value = userProfile.name;
    document.getElementById('profRoleInput').value = userProfile.role;
    document.getElementById('profTdeeInput').value = userProfile.tdee;
    document.getElementById('profTargetKcalInput').value = userProfile.targetKcal;
    document.getElementById('profStartWeightInput').value = userProfile.startWeight;
    document.getElementById('profGoalWeightInput').value = userProfile.goalWeight;
    updateAvatarModalPreview();
    document.getElementById('profileModal').classList.remove('hidden');
  }

  function updateAvatarModalPreview() {
    const preview = document.getElementById('profileModalPreview');
    const nameVal = document.getElementById('profNameInput').value || userProfile.name;
    if (tempModalAvatarUrl) {
      preview.innerHTML = `<img src="${tempModalAvatarUrl}" alt="Preview" class="w-full h-full object-cover" />`;
    } else {
      preview.textContent = getInitials(nameVal);
    }
  }

  function handleAvatarUpload(event) {
    const file = event.target.files[0];
    if (!file) return;
    const reader = new FileReader();
    reader.onload = e => {
      tempModalAvatarUrl = e.target.result;
      updateAvatarModalPreview();
    };
    reader.readAsDataURL(file);
  }

  function resetAvatarToInitials() {
    tempModalAvatarUrl = '';
    document.getElementById('avatarUploadInput').value = '';
    updateAvatarModalPreview();
  }

  function saveUserProfile() {
    const newName = document.getElementById('profNameInput').value.trim();
    const newRole = document.getElementById('profRoleInput').value.trim();
    const newTdee = parseInt(document.getElementById('profTdeeInput').value, 10);
    const newTargetKcal = parseInt(document.getElementById('profTargetKcalInput').value, 10);
    const newStartW = parseFloat(document.getElementById('profStartWeightInput').value);
    const newGoalW = parseFloat(document.getElementById('profGoalWeightInput').value);

    if (!newName || isNaN(newTdee) || isNaN(newTargetKcal) || isNaN(newStartW) || isNaN(newGoalW)) {
      showToast('Please fill in all profile fields with valid numbers.');
      return;
    }

    const formData = new FormData();
    formData.append('_method', 'PUT');
    formData.append('name', newName);
    formData.append('role', newRole || 'Healthy Member');
    formData.append('tdee', newTdee);
    formData.append('target_kcal', newTargetKcal);
    formData.append('start_weight', newStartW);
    formData.append('goal_weight', newGoalW);
    const avatarFile = document.getElementById('avatarUploadInput').files[0];
    if (avatarFile) formData.append('avatar', avatarFile);

    sendToLaravel('/meal-planner/profile', 'POST', formData, true);

    userProfile = {
      name: newName,
      role: newRole || 'Healthy Member',
      avatarUrl: tempModalAvatarUrl,
      tdee: newTdee,
      targetKcal: newTargetKcal,
      startWeight: newStartW,
      goalWeight: newGoalW
    };

    closeModal('profileModal');
    renderProfileUI();
    showToast('Profile & nutrition targets saved!');
  }

  // DETAIL, PICKER & WEIGHT MODALS
  function openDetailModal(recipeId, dayKey = null, slotKey = null) {
    const recipe = getRecipeById(recipeId);
    if (!recipe) return;

    activeModalContext = { recipeId, dayKey, slotKey };
    document.getElementById('modalRecipeImg').src = recipe.img;
    document.getElementById('modalRecipeTag').textContent = `${recipe.categoryLabel} • ${recipe.prep} Mins`;
    document.getElementById('modalRecipeTitle').textContent = recipe.title;
    document.getElementById('modalRecipeMeta').textContent = `Balanced low-calorie meal (${recipe.kcal} kcal) for healthy weight management`;
    document.getElementById('modalKcal').textContent = `${recipe.kcal} kcal`;
    document.getElementById('modalPro').textContent = `${recipe.protein}g`;
    document.getElementById('modalCarb').textContent = `${recipe.carbs}g`;
    document.getElementById('modalFat').textContent = `${recipe.fat}g`;
    document.getElementById('modalSteps').textContent = recipe.steps;

    const isFav = favorites.includes(recipe.id);
    const favBtn = document.getElementById('modalFavBtn');
    favBtn.textContent = isFav ? '♥ Saved' : '♡ Favorite';
    favBtn.className = isFav
      ? 'px-3 py-1.5 rounded-xl bg-olive-50 border border-olive-200 text-olive-700 text-xs font-bold'
      : 'px-3 py-1.5 rounded-xl border border-borderSubtle text-ink-700 text-xs font-semibold hover:bg-olive-50';

    document.getElementById('modalSlotActions').classList.toggle('hidden', !(dayKey && slotKey));
    document.getElementById('detailModal').classList.remove('hidden');
  }

  function toggleModalFavorite() {
    if (!activeModalContext.recipeId) return;
    toggleFavoriteRecipe(activeModalContext.recipeId);
    openDetailModal(activeModalContext.recipeId, activeModalContext.dayKey, activeModalContext.slotKey);
  }

  function toggleFavoriteRecipe(recipeId) {
    if (favorites.includes(recipeId)) {
      favorites = favorites.filter(id => id !== recipeId);
      showToast('Removed from favorite recipes');
    } else {
      favorites.push(recipeId);
      showToast('Added to favorite recipes!');
    }
    sendToLaravel('/meal-planner/favorites/toggle', 'POST', { recipe_code: recipeId });
    document.getElementById('sidebarFavCount').textContent = favorites.length;
    document.getElementById('favHeaderBadge').textContent = `${favorites.length} Saved Recipes`;
    renderPlannerGrid();
    renderCatalogView();
    renderFavoritesView();
  }

  function removeCurrentSlotMeal() {
    const { dayKey, slotKey } = activeModalContext;
    if (dayKey && slotKey) {
      weeklyPlan[dayKey][slotKey] = null;
      sendToLaravel('/meal-planner/slot', 'POST', {
        week_start_date: activeWeekStartIso, day_key: dayKey, slot_key: slotKey, recipe_code: null
      });
      closeModal('detailModal');
      renderPlannerGrid();
      renderRightSummary();
      showToast('Meal removed from schedule slot');
    }
  }

  function switchToPickerFromDetail() {
    const { dayKey, slotKey } = activeModalContext;
    closeModal('detailModal');
    if (dayKey && slotKey) openSlotPicker(dayKey, slotKey);
  }

  function openSlotPicker(dayKey, slotKey) {
    activePickerContext = { dayKey, slotKey };
    const dayObj = DAYS.find(d => d.key === dayKey);
    const slotObj = MEAL_SLOTS.find(s => s.key === slotKey);
    document.getElementById('pickerSubtitle').textContent = `${dayObj.label}, ${dayObj.dateNum} • ${slotObj.label}`;

    const ordered = [
      ...RECIPES.filter(r => r.category === slotKey),
      ...RECIPES.filter(r => r.category !== slotKey)
    ];

    document.getElementById('pickerList').innerHTML = ordered.map(r => `
      <button type="button" onclick="assignRecipeToSlot('${r.id}')"
        class="p-2.5 rounded-xl border border-borderSubtle hover:border-olive-600 bg-canvas/60 hover:bg-olive-50/40 flex items-center gap-3 text-left transition-all">
        <img src="${r.img}" alt="${r.title}" class="w-14 h-14 rounded-lg object-cover shrink-0" />
        <div class="min-w-0 flex-1">
          <p class="text-xs font-bold text-ink-900 truncate">${r.title}</p>
          <p class="text-[11px] text-ink-500 mt-0.5">${r.categoryLabel} • ${r.prep}m</p>
          <div class="flex items-center gap-2 mt-1 text-[10px] font-bold">
            <span class="text-ochre-600">${r.kcal} kcal</span>
            <span class="text-olive-700">Protein ${r.protein}g</span>
          </div>
        </div>
      </button>
    `).join('');

    document.getElementById('pickerModal').classList.remove('hidden');
  }

  function assignRecipeToSlot(recipeId) {
    const { dayKey, slotKey } = activePickerContext;
    if (dayKey && slotKey) {
      weeklyPlan[dayKey][slotKey] = recipeId;
      sendToLaravel('/meal-planner/slot', 'POST', {
        week_start_date: activeWeekStartIso, day_key: dayKey, slot_key: slotKey, recipe_code: recipeId
      });
      closeModal('pickerModal');
      renderPlannerGrid();
      renderRightSummary();
      showToast('Healthy meal added & saved to your schedule!');
    }
  }

  function openWeightModal() {
    const latest = weightLogs[weightLogs.length - 1];
    document.getElementById('weightInput').value = latest ? latest.weight : userProfile.startWeight;
    document.getElementById('weightNoteInput').value = '';
    document.getElementById('weightModal').classList.remove('hidden');
  }

  function saveWeightLog() {
    const val = parseFloat(document.getElementById('weightInput').value);
    const note = document.getElementById('weightNoteInput').value.trim() || 'Morning routine weigh-in';
    if (isNaN(val) || val < 30 || val > 250) {
      showToast('Please enter a valid weight between 30 and 250 kg');
      return;
    }
    const todayFormatted = formatShortDate(new Date(), true);
    sendToLaravel('/meal-planner/weights', 'POST', { weight: Number(val.toFixed(1)), note });
    weightLogs.push({ date: todayFormatted, weight: Number(val.toFixed(1)), note });
    closeModal('weightModal');
    renderProgressView();
    showToast(`Weight ${val.toFixed(1)} kg logged successfully!`);
  }

  @if(session('open_profile_modal'))
    document.addEventListener('DOMContentLoaded', () => {
      if (typeof openProfileModal === 'function') openProfileModal();
    });
  @endif
</script>