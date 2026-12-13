<!-- ==================== MODAL 1: NUTRITION DETAILS & SWAP MEAL ==================== -->
<div id="detailModal" class="hidden fixed inset-0 z-50 bg-ink-900/45 backdrop-blur-xs flex items-center justify-center p-4">
  <div class="bg-surface border border-borderSubtle rounded-2xl max-w-lg w-full overflow-hidden shadow-2xl">
    <div class="relative h-44 bg-surfaceMuted">
      <img id="modalRecipeImg" src="" alt="Recipe Photo" class="w-full h-full object-cover" />
      <button type="button" onclick="closeModal('detailModal')" class="absolute top-3 right-3 w-8 h-8 rounded-full bg-surface/90 hover:bg-surface text-ink-900 flex items-center justify-center text-sm font-bold shadow">✕</button>
      <span id="modalRecipeTag" class="absolute bottom-3 left-3 px-2.5 py-1 rounded-full bg-ink-900/80 text-white text-[11px] font-semibold"></span>
    </div>
    <div class="p-5 space-y-4">
      <div class="flex items-start justify-between gap-3">
        <div>
          <h3 id="modalRecipeTitle" class="font-display text-lg font-bold text-ink-900"></h3>
          <p id="modalRecipeMeta" class="text-xs text-ink-500 mt-0.5"></p>
        </div>
        <button type="button" id="modalFavBtn" onclick="toggleModalFavorite()" class="px-3 py-1.5 rounded-xl border border-borderSubtle text-xs font-semibold hover:bg-olive-50 transition-all">
          ♡ Favorite
        </button>
      </div>

      <div class="grid grid-cols-4 gap-2 p-3 rounded-xl bg-canvas border border-borderSubtle text-center">
        <div>
          <p class="text-[10px] text-ink-400">Calories</p>
          <p id="modalKcal" class="text-sm font-bold text-ochre-600"></p>
        </div>
        <div>
          <p class="text-[10px] text-ink-400">Protein</p>
          <p id="modalPro" class="text-sm font-bold text-olive-700"></p>
        </div>
        <div>
          <p class="text-[10px] text-ink-400">Carbs</p>
          <p id="modalCarb" class="text-sm font-bold text-ink-900"></p>
        </div>
        <div>
          <p class="text-[10px] text-ink-400">Fats</p>
          <p id="modalFat" class="text-sm font-bold text-terracotta-600"></p>
        </div>
      </div>

      <div>
        <p class="text-xs font-bold text-ink-900 mb-1">Ingredients & Quick Prep:</p>
        <p id="modalSteps" class="text-xs text-ink-500 leading-relaxed"></p>
      </div>

      <div id="modalSlotActions" class="flex items-center justify-between gap-2 pt-2 border-t border-borderSubtle">
        <button type="button" onclick="removeCurrentSlotMeal()" class="px-3.5 py-2 rounded-xl border border-terracotta-100 text-terracotta-600 hover:bg-terracotta-50 text-xs font-semibold">
          Remove from Slot
        </button>
        <button type="button" onclick="switchToPickerFromDetail()" class="px-4 py-2 rounded-xl bg-olive-600 hover:bg-olive-700 text-white text-xs font-bold">
          Swap Meal
        </button>
      </div>
    </div>
  </div>
</div>

<!-- ==================== MODAL 2: PICK MEAL FOR SLOT ==================== -->
<div id="pickerModal" class="hidden fixed inset-0 z-50 bg-ink-900/45 backdrop-blur-xs flex items-center justify-center p-4">
  <div class="bg-surface border border-borderSubtle rounded-2xl max-w-xl w-full max-h-[82vh] flex flex-col overflow-hidden shadow-2xl">
    <div class="px-5 py-4 border-b border-borderSubtle flex items-center justify-between gap-2">
      <div>
        <h3 class="font-display text-base font-bold text-ink-900">Select a Healthy Meal</h3>
        <p id="pickerSubtitle" class="text-xs text-ink-500">Add to your meal schedule</p>
      </div>
      <div class="flex items-center gap-2">
        <button type="button" onclick="openAiRecipeModal(activePickerContext?.slotKey || 'siang')" class="px-3 py-1.5 rounded-xl bg-olive-50 border border-olive-200 hover:bg-olive-100 text-olive-700 text-xs font-bold transition-colors">
          ✨ Generate with AI
        </button>
        <button type="button" onclick="closeModal('pickerModal')" class="w-8 h-8 rounded-full bg-canvas hover:bg-surfaceMuted text-ink-700 flex items-center justify-center text-xs font-bold">✕</button>
      </div>
    </div>
    <div id="pickerList" class="p-4 grid grid-cols-1 sm:grid-cols-2 gap-3 overflow-y-auto custom-scroll"></div>
  </div>
</div>

<!-- ==================== MODAL 3: LOG BODY WEIGHT ==================== -->
<div id="weightModal" class="hidden fixed inset-0 z-50 bg-ink-900/45 backdrop-blur-xs flex items-center justify-center p-4">
  <form onsubmit="event.preventDefault(); saveWeightLog();" class="bg-surface border border-borderSubtle rounded-2xl max-w-sm w-full p-5 space-y-4 shadow-2xl">
    @csrf
    <div class="flex items-center justify-between">
      <h3 class="font-display text-base font-bold text-ink-900">Log Daily Body Weight</h3>
      <button type="button" onclick="closeModal('weightModal')" class="w-7 h-7 rounded-full bg-canvas text-ink-500 text-xs font-bold">✕</button>
    </div>
    <p class="text-xs text-ink-500">Weigh yourself in the morning before breakfast for consistent tracking.</p>
    <div class="space-y-3">
      <div>
        <label for="weightInput" class="block text-xs font-semibold text-ink-700 mb-1">Body Weight (kg)</label>
        <input id="weightInput" name="weight" type="number" step="0.1" value="75.2" required class="w-full px-3.5 py-2.5 rounded-xl bg-canvas border border-borderSubtle text-sm font-bold text-ink-900 focus:outline-none focus:border-olive-600" />
      </div>
      <div>
        <label for="weightNoteInput" class="block text-xs font-semibold text-ink-700 mb-1">Short Note (Optional)</label>
        <input id="weightNoteInput" name="note" type="text" placeholder="e.g., Slept 7 hours, well hydrated" class="w-full px-3.5 py-2 rounded-xl bg-canvas border border-borderSubtle text-xs text-ink-900 focus:outline-none focus:border-olive-600" />
      </div>
    </div>
    <div class="flex justify-end gap-2 pt-2">
      <button type="button" onclick="closeModal('weightModal')" class="px-4 py-2 rounded-xl bg-canvas text-ink-700 text-xs font-semibold">Cancel</button>
      <button type="submit" class="px-4 py-2 rounded-xl bg-olive-600 hover:bg-olive-700 text-white text-xs font-bold">Save Progress</button>
    </div>
  </form>
</div>

<!-- ==================== MODAL 4: EDIT PROFILE & PERSONAL TARGETS ==================== -->
<div id="profileModal" class="hidden fixed inset-0 z-50 bg-ink-900/45 backdrop-blur-xs flex items-center justify-center p-4">
  <form onsubmit="event.preventDefault(); saveUserProfile();" enctype="multipart/form-data" class="bg-surface border border-borderSubtle rounded-2xl max-w-md w-full overflow-hidden shadow-2xl">
    @csrf
    @method('PUT')
    <div class="px-5 py-4 border-b border-borderSubtle flex items-center justify-between bg-canvas/70">
      <div>
        <h3 class="font-display text-base font-bold text-ink-900">Edit Profile & Nutrition Targets</h3>
        <p class="text-[11px] text-ink-500">Customize your profile photo, name, and daily calorie deficit targets</p>
      </div>
      <button type="button" onclick="closeModal('profileModal')" class="w-8 h-8 rounded-full bg-surface border border-borderSubtle text-ink-700 text-xs font-bold hover:bg-surfaceMuted">✕</button>
    </div>

    <div class="p-5 space-y-4">
      <div class="flex items-center gap-4 p-3.5 rounded-xl bg-canvas border border-borderSubtle">
        <div id="profileModalPreview" class="w-16 h-16 rounded-full bg-olive-600 text-white font-display text-xl font-bold flex items-center justify-center shrink-0 overflow-hidden border-2 border-white shadow-sm">
          AM
        </div>
        <div class="space-y-2 flex-1">
          <p class="text-xs font-bold text-ink-900">Your Profile Photo</p>
          <div class="flex flex-wrap items-center gap-2">
            <label class="cursor-pointer px-3 py-1.5 rounded-lg bg-olive-600 hover:bg-olive-700 text-white text-[11px] font-bold transition-colors">
              <span>Upload Photo</span>
              <input id="avatarUploadInput" name="avatar" type="file" accept="image/*" onchange="handleAvatarUpload(event)" class="hidden" />
            </label>
            <button type="button" onclick="resetAvatarToInitials()" class="px-3 py-1.5 rounded-lg bg-surface border border-borderSubtle hover:bg-surfaceMuted text-[11px] font-semibold text-ink-700">
              Use Initials
            </button>
          </div>
          <p class="text-[10px] text-ink-400">Supports JPG, PNG, or WEBP formats</p>
        </div>
      </div>

      <div class="space-y-3">
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
          <div>
            <label for="profNameInput" class="block text-[11px] font-bold text-ink-700 mb-1">Full Name</label>
            <input id="profNameInput" name="name" type="text" oninput="updateAvatarModalPreview()" required class="w-full px-3 py-2 rounded-xl bg-canvas border border-borderSubtle text-xs font-semibold text-ink-900 focus:outline-none focus:border-olive-600" />
          </div>
          <div>
            <label for="profRoleInput" class="block text-[11px] font-bold text-ink-700 mb-1">Role / Activity</label>
            <input id="profRoleInput" name="role" type="text" placeholder="Student / Professional" class="w-full px-3 py-2 rounded-xl bg-canvas border border-borderSubtle text-xs font-semibold text-ink-900 focus:outline-none focus:border-olive-600" />
          </div>
        </div>

        <div class="grid grid-cols-2 gap-3">
          <div>
            <label for="profTdeeInput" class="block text-[11px] font-bold text-ink-700 mb-1">Daily TDEE (kcal)</label>
            <input id="profTdeeInput" name="tdee" type="number" step="50" required class="w-full px-3 py-2 rounded-xl bg-canvas border border-borderSubtle text-xs font-bold text-ink-900 focus:outline-none focus:border-olive-600" />
          </div>
          <div>
            <label for="profTargetKcalInput" class="block text-[11px] font-bold text-ink-700 mb-1">Target Calories (kcal)</label>
            <input id="profTargetKcalInput" name="target_kcal" type="number" step="50" required class="w-full px-3 py-2 rounded-xl bg-canvas border border-borderSubtle text-xs font-bold text-olive-700 focus:outline-none focus:border-olive-600" />
          </div>
        </div>

        <div class="grid grid-cols-2 gap-3">
          <div>
            <label for="profStartWeightInput" class="block text-[11px] font-bold text-ink-700 mb-1">Starting Weight (kg)</label>
            <input id="profStartWeightInput" name="start_weight" type="number" step="0.1" required class="w-full px-3 py-2 rounded-xl bg-canvas border border-borderSubtle text-xs font-bold text-ink-900 focus:outline-none focus:border-olive-600" />
          </div>
          <div>
            <label for="profGoalWeightInput" class="block text-[11px] font-bold text-ink-700 mb-1">Goal Weight (kg)</label>
            <input id="profGoalWeightInput" name="goal_weight" type="number" step="0.1" required class="w-full px-3 py-2 rounded-xl bg-canvas border border-borderSubtle text-xs font-bold text-terracotta-600 focus:outline-none focus:border-olive-600" />
          </div>
        </div>
      </div>
    </div>

    <div class="px-5 py-3.5 bg-canvas/70 border-t border-borderSubtle flex items-center justify-end gap-2">
      <button type="button" onclick="closeModal('profileModal')" class="px-4 py-2 rounded-xl bg-surface border border-borderSubtle text-ink-700 text-xs font-semibold hover:bg-surfaceMuted">Cancel</button>
      <button type="submit" class="px-4 py-2 rounded-xl bg-olive-600 hover:bg-olive-700 text-white text-xs font-bold shadow-sm">Save Changes</button>
    </div>
  </form>
</div>

<!-- ==================== MODAL 5: AI RECIPE GENERATOR ==================== -->
<div id="aiRecipeModal" class="hidden fixed inset-0 z-50 bg-ink-900/45 backdrop-blur-xs flex items-center justify-center p-4">
  <form onsubmit="event.preventDefault(); submitAiRecipe();" class="bg-surface border border-borderSubtle rounded-2xl max-w-md w-full overflow-hidden shadow-2xl">
    @csrf
    <div class="px-5 py-4 border-b border-borderSubtle flex items-center justify-between bg-canvas/70">
      <div>
        <h3 class="font-display text-base font-bold text-ink-900">✨ AI Recipe Generator</h3>
        <p class="text-[11px] text-ink-500">Create a custom healthy meal tailored to your calorie goal</p>
      </div>
      <button type="button" onclick="closeModal('aiRecipeModal')" class="w-8 h-8 rounded-full bg-surface border border-borderSubtle text-ink-700 text-xs font-bold hover:bg-surfaceMuted">✕</button>
    </div>

    <div class="p-5 space-y-4">
      <div>
        <label for="aiRecipeCategory" class="block text-[11px] font-bold text-ink-700 mb-1">Meal Category</label>
        <select id="aiRecipeCategory" class="w-full px-3 py-2.5 rounded-xl bg-canvas border border-borderSubtle text-xs font-semibold text-ink-900 focus:outline-none focus:border-olive-600">
          <option value="sarapan">Breakfast (07:00 – 08:30)</option>
          <option value="siang" selected>Lunch (12:00 – 13:30)</option>
          <option value="malam">Dinner (18:30 – 20:00)</option>
          <option value="camilan">Healthy Snacks (15:30 – 16:30)</option>
        </select>
      </div>

      <div>
        <label for="aiRecipePrompt" class="block text-[11px] font-bold text-ink-700 mb-1">Ingredients or Craving</label>
        <textarea id="aiRecipePrompt" rows="3" required placeholder="e.g., High-protein chicken breast with broccoli and garlic, quick 15-minute prep, under 450 kcal" class="w-full px-3.5 py-2.5 rounded-xl bg-canvas border border-borderSubtle text-xs text-ink-900 focus:outline-none focus:border-olive-600"></textarea>
        <p class="text-[10px] text-ink-400 mt-1">Generated recipes are automatically calculated for macros and saved to your MySQL catalog.</p>
      </div>
    </div>

    <div class="px-5 py-3.5 bg-canvas/70 border-t border-borderSubtle flex items-center justify-end gap-2">
      <button type="button" onclick="closeModal('aiRecipeModal')" class="px-4 py-2 rounded-xl bg-surface border border-borderSubtle text-ink-700 text-xs font-semibold hover:bg-surfaceMuted">Cancel</button>
      <button type="submit" id="aiRecipeSubmitBtn" class="px-4 py-2 rounded-xl bg-olive-600 hover:bg-olive-700 text-white text-xs font-bold shadow-sm transition-all">
        ✨ Generate & Save Recipe
      </button>
    </div>
  </form>
</div>

<!-- Toast Notification -->
<div id="toastBanner" class="hidden fixed bottom-5 left-1/2 -translate-x-1/2 z-50 px-4 py-2.5 rounded-xl bg-ink-900 text-white text-xs font-semibold shadow-lg"></div>