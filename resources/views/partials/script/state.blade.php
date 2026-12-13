<script>
  const LARAVEL_CSRF_TOKEN = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';

  // 1. RECIPE DATABASE
  const RECIPES = @json($recipes ?? null) || [
    {
      id: 'r1',
      title: 'Whole-Wheat Toast with Scrambled Eggs & Avocado',
      category: 'sarapan',
      categoryLabel: 'Breakfast',
      kcal: 375, protein: 24, carbs: 35, fat: 15, prep: 10,
      img: 'https://images.unsplash.com/photo-1541519227354-08fa5d50c44d?auto=format&fit=crop&w=600&q=80',
      steps: 'Toast 2 slices of whole-wheat bread, scramble 2 eggs with minimal oil, and serve with 40g of fresh sliced avocado.'
    },
    {
      id: 'r2',
      title: 'Banana & Chia Seed Oatmeal',
      category: 'sarapan',
      categoryLabel: 'Breakfast',
      kcal: 330, protein: 16, carbs: 48, fat: 8, prep: 8,
      img: 'https://images.unsplash.com/photo-1517673132405-a56a62b18caf?auto=format&fit=crop&w=600&q=80',
      steps: 'Simmer 50g rolled oats in low-fat milk for 5 minutes, then top with sliced banana, 1 tbsp chia seeds, and cinnamon.'
    },
    {
      id: 'r3',
      title: 'Mixed Berry & Greek Yogurt Smoothie Bowl',
      category: 'sarapan',
      categoryLabel: 'Breakfast',
      kcal: 310, protein: 20, carbs: 42, fat: 6, prep: 7,
      img: 'https://images.unsplash.com/photo-1590301157890-4810ed352733?auto=format&fit=crop&w=600&q=80',
      steps: 'Blend 150g plain Greek yogurt with frozen strawberries & blueberries, and finish with a sprinkle of low-sugar granola.'
    },
    {
      id: 'r4',
      title: 'Grilled Chicken Breast with Herb Relish & Brown Rice',
      category: 'siang',
      categoryLabel: 'Lunch',
      kcal: 495, protein: 45, carbs: 48, fat: 12, prep: 15,
      img: 'https://images.unsplash.com/photo-1532550907401-a500c9a57435?auto=format&fit=crop&w=600&q=80',
      steps: 'Grill 150g garlic-lime marinated chicken breast and serve with 100g steamed brown rice and fresh lemongrass-shallot relish.'
    },
    {
      id: 'r5',
      title: 'Teriyaki Salmon & Steamed Broccoli Bowl',
      category: 'siang',
      categoryLabel: 'Lunch',
      kcal: 520, protein: 38, carbs: 46, fat: 18, prep: 18,
      img: 'https://images.unsplash.com/photo-1467003909585-2f8a72700288?auto=format&fit=crop&w=600&q=80',
      steps: 'Pan-sear 130g salmon fillet with reduced-sodium teriyaki glaze, paired with steamed broccoli florets and portioned rice.'
    },
    {
      id: 'r6',
      title: 'Steamed Basil Tofu & Garlic Sautéed Greens',
      category: 'siang',
      categoryLabel: 'Lunch',
      kcal: 380, protein: 28, carbs: 34, fat: 14, prep: 15,
      img: 'https://images.unsplash.com/photo-1512621776951-a57141f2eefd?auto=format&fit=crop&w=600&q=80',
      steps: 'Steam seasoned tofu and oyster mushrooms with sweet basil for 12 minutes, served alongside garlic-sautéed leafy greens.'
    },
    {
      id: 'r7',
      title: 'Clear Chicken Vegetable & Baby Potato Soup',
      category: 'malam',
      categoryLabel: 'Dinner',
      kcal: 410, protein: 32, carbs: 34, fat: 15, prep: 15,
      img: 'https://images.unsplash.com/photo-1547592166-23ac45744acd?auto=format&fit=crop&w=600&q=80',
      steps: 'Simmer skinless chicken breast in clear broth with carrots, green beans, baby potatoes, and celery for a light, filling dinner.'
    },
    {
      id: 'r8',
      title: 'Black Pepper Grilled Tempeh & Garden Salad',
      category: 'malam',
      categoryLabel: 'Dinner',
      kcal: 365, protein: 26, carbs: 32, fat: 14, prep: 12,
      img: 'https://images.unsplash.com/photo-1546069901-ba9599a7e63c?auto=format&fit=crop&w=600&q=80',
      steps: 'Grill black-pepper marinated tempeh slices and pair with crisp romaine lettuce, cherry tomatoes, and cucumber.'
    },
    {
      id: 'r9',
      title: 'Lemon Herb Baked White Fish & Asparagus',
      category: 'malam',
      categoryLabel: 'Dinner',
      kcal: 390, protein: 34, carbs: 24, fat: 16, prep: 14,
      img: 'https://images.unsplash.com/photo-1519708227418-c8fd9a32b7a2?auto=format&fit=crop&w=600&q=80',
      steps: 'Bake white fish fillet with fresh lemon juice and cracked black pepper for 10 minutes, served with tender roasted asparagus.'
    },
    {
      id: 'r10',
      title: 'Steamed Edamame & Sliced Fuji Apple',
      category: 'camilan',
      categoryLabel: 'Healthy Snack',
      kcal: 195, protein: 15, carbs: 26, fat: 4, prep: 6,
      img: 'https://images.unsplash.com/photo-1576045057995-568f588f82fb?auto=format&fit=crop&w=600&q=80',
      steps: 'Steam 100g edamame pods with a pinch of sea salt for 5 minutes and enjoy with 1 crisp sliced apple.'
    }
  ];

  // 2. REAL-TIME DATE HELPERS & DAYS/SLOTS CONFIG
  const DAY_DEFS = [
    { key: 'mon', label: 'Mon' },
    { key: 'tue', label: 'Tue' },
    { key: 'wed', label: 'Wed' },
    { key: 'thu', label: 'Thu' },
    { key: 'fri', label: 'Fri' },
    { key: 'sat', label: 'Sat' },
    { key: 'sun', label: 'Sun' }
  ];

  function getMondayOfWeek(baseDate = new Date(), offsetWeeks = 0) {
    const d = new Date(baseDate.getFullYear(), baseDate.getMonth(), baseDate.getDate());
    const day = d.getDay(); // 0 = Sun, 1 = Mon, ..., 6 = Sat
    const diffToMonday = day === 0 ? -6 : 1 - day;
    d.setDate(d.getDate() + diffToMonday + (offsetWeeks * 7));
    return d;
  }

  function formatIsoDateLocal(dateObj) {
    const y = dateObj.getFullYear();
    const m = String(dateObj.getMonth() + 1).padStart(2, '0');
    const d = String(dateObj.getDate()).padStart(2, '0');
    return `${y}-${m}-${d}`;
  }

  function formatShortDate(dateObj, withYear = false) {
    const opts = withYear
      ? { month: 'short', day: 'numeric', year: 'numeric' }
      : { month: 'short', day: 'numeric' };
    return dateObj.toLocaleDateString('en-US', opts);
  }

  function buildDaysForWeek(offsetWeeks = 0) {
    const monday = getMondayOfWeek(new Date(), offsetWeeks);
    return DAY_DEFS.map((def, idx) => {
      const current = new Date(monday);
      current.setDate(monday.getDate() + idx);
      return {
        key: def.key,
        label: def.label,
        dateNum: formatShortDate(current, false),
        fullDate: formatShortDate(current, true),
        isoDate: formatIsoDateLocal(current),
        dateObj: current
      };
    });
  }

  function getWeekRangeLabel(daysArr) {
    const first = daysArr[0];
    const last = daysArr[6];
    return `${first.dateNum} – ${last.dateNum}, ${last.dateObj.getFullYear()}`;
  }

  function getTodayDayKey() {
    const map = ['sun', 'mon', 'tue', 'wed', 'thu', 'fri', 'sat'];
    return map[new Date().getDay()];
  }

  let weekOffset = 0;
  let DAYS = buildDaysForWeek(weekOffset);
  let activeWeekStartIso = DAYS[0].isoDate;

  const MEAL_SLOTS = [
    { key: 'sarapan', label: 'Breakfast', time: '07:00 – 08:30' },
    { key: 'siang', label: 'Lunch', time: '12:00 – 13:30' },
    { key: 'malam', label: 'Dinner', time: '18:30 – 20:00' },
    { key: 'camilan', label: 'Healthy Snacks', time: '15:30 – 16:30' }
  ];

  // 3. USER PROFILE & APP STATE
  let userProfile = @json($userProfile ?? $activeProfile ?? null);
  let tempModalAvatarUrl = '';
  let selectedDay = getTodayDayKey();
  let plannerHighlight = 'all';
  let favorites = @json($favoriteIds ?? null) || ['r1', 'r4', 'r5', 'r8'];

  let weeklyPlan = @json($weeklyPlan ?? null) || {
    mon: { sarapan: 'r1', siang: 'r4', malam: 'r7', camilan: 'r10' },
    tue: { sarapan: 'r2', siang: 'r5', malam: 'r8', camilan: 'r10' },
    wed: { sarapan: 'r3', siang: 'r6', malam: 'r9', camilan: 'r10' },
    thu: { sarapan: 'r1', siang: 'r4', malam: 'r8', camilan: 'r10' },
    fri: { sarapan: 'r2', siang: 'r5', malam: 'r7', camilan: 'r10' },
    sat: { sarapan: 'r3', siang: 'r4', malam: 'r9', camilan: 'r10' },
    sun: { sarapan: 'r1', siang: null, malam: 'r7', camilan: null }
  };

  let dailyChecklist = @json($dailyChecklist ?? null) || [
    { id: '1', text: 'Log morning body weight', done: false },
    { id: '2', text: 'Zero sugary packaged drinks', done: false },
    { id: '3', text: 'Drink 2.5L of water', done: true },
    { id: '4', text: 'Meal prep chicken & veggies', done: true }
  ];

  let weightLogs = @json($weightLogs ?? null) || [];

  let activeModalContext = { recipeId: null, dayKey: null, slotKey: null };
  let activePickerContext = { dayKey: null, slotKey: null };

  // 4. API & HELPER FUNCTIONS
  async function sendToLaravel(url, method = 'POST', payload = {}, isFormData = false) {
    try {
      const headers = { 'X-CSRF-TOKEN': LARAVEL_CSRF_TOKEN, 'Accept': 'application/json' };
      if (!isFormData) headers['Content-Type'] = 'application/json';

      const response = await fetch(url, {
        method,
        headers,
        body: isFormData ? payload : JSON.stringify(payload)
      });
      return response.ok ? await response.json() : null;
    } catch (err) {
      return null;
    }
  }

  function getRecipeById(id) {
    return RECIPES.find(r => r.id === id) || null;
  }

  function getInitials(name) {
    const parts = (name || 'User').trim().split(/\s+/);
    return parts.length === 1
      ? parts[0].substring(0, 2).toUpperCase()
      : (parts[0][0] + parts[1][0]).toUpperCase();
  }

  function showToast(msg) {
    const toast = document.getElementById('toastBanner');
    toast.textContent = msg;
    toast.classList.remove('hidden');
    clearTimeout(window._toastTimer);
    window._toastTimer = setTimeout(() => toast.classList.add('hidden'), 2600);
  }

  function closeModal(modalId) {
    document.getElementById(modalId).classList.add('hidden');
  }

  function computeDayTotals(dayKey) {
    const slots = weeklyPlan[dayKey] || {};
    let kcal = 0, protein = 0, carbs = 0, fat = 0;
    Object.values(slots).forEach(rId => {
      const r = getRecipeById(rId);
      if (r) {
        kcal += r.kcal;
        protein += r.protein;
        carbs += r.carbs;
        fat += r.fat;
      }
    });
    return { kcal, protein, carbs, fat };
  }

  function switchView(viewName) {
    ['planner', 'catalog', 'favorites', 'progress'].forEach(v => {
      document.getElementById(`view-${v}`).classList.add('hidden');
      const navBtn = document.getElementById(`nav-${v}`);
      if (navBtn) {
        const justifyClass = v === 'favorites' ? 'justify-between' : 'justify-start';
        navBtn.className = `nav-item shrink-0 lg:w-full flex items-center ${justifyClass} gap-2.5 px-3 py-2.5 rounded-xl text-xs font-medium text-ink-500 hover:bg-surfaceMuted hover:text-ink-900 border border-transparent transition-all text-left`;
      }
    });

    document.getElementById(`view-${viewName}`).classList.remove('hidden');
    const activeNav = document.getElementById(`nav-${viewName}`);
    if (activeNav) {
      const activeJustifyClass = viewName === 'favorites' ? 'justify-between' : 'justify-start';
      activeNav.className = `nav-item shrink-0 lg:w-full flex items-center ${activeJustifyClass} gap-2.5 px-3 py-2.5 rounded-xl text-xs font-bold bg-olive-50 text-olive-700 border border-olive-100 transition-all text-left`;
    }

    if (viewName === 'catalog') renderCatalogView();
    if (viewName === 'favorites') renderFavoritesView();
    if (viewName === 'progress') renderProgressView();
  }
</script>