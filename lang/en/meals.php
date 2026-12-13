<?php

return [
    'categories' => [
        'sarapan' => 'Breakfast',
        'siang'   => 'Lunch',
        'malam'   => 'Dinner',
        'camilan' => 'Healthy Snacks',
    ],

    // Cocok 100% dengan kode 'r1' - 'r10' di DatabaseSeeder
    'recipes' => [
        'r1' => [
            'title' => 'Whole Wheat Toast with Scrambled Eggs & Avocado',
            'steps' => 'Toast 2 slices of whole wheat bread, scramble 2 eggs without excess butter, and serve with 40g of fresh sliced avocado.',
        ],
        'r2' => [
            'title' => 'Banana & Chia Seed Oatmeal',
            'steps' => 'Cook 50g rolled oats with low-fat milk for 5 minutes, top with sliced banana, 1 tbsp chia seeds, and cinnamon.',
        ],
        'r3' => [
            'title' => 'Berry & Greek Yogurt Smoothie Bowl',
            'steps' => 'Blend 150g plain Greek yogurt with frozen strawberries & blueberries, then top with low-sugar granola.',
        ],
        'r4' => [
            'title' => 'Grilled Chicken Breast with Sambal Matah & Brown Rice',
            'steps' => 'Grill 150g garlic-lime marinated chicken breast, serve with 100g warm brown rice and fresh oil-free sambal matah relish.',
        ],
        'r5' => [
            'title' => 'Teriyaki Salmon & Broccoli Bowl',
            'steps' => 'Pan-sear 130g salmon fillet with low-sodium teriyaki glaze, serve alongside steamed broccoli and portioned rice.',
        ],
        'r6' => [
            'title' => 'Steamed Tofu & Mushroom with Sautéed Water Spinach',
            'steps' => 'Steam basil-seasoned white tofu & oyster mushrooms for 12 minutes, serve alongside garlic-sautéed water spinach.',
        ],
        'r7' => [
            'title' => 'Clear Chicken Soup with Vegetables & Potatoes',
            'steps' => 'Simmer skinless chicken broth with carrots, green beans, boiled potatoes, and celery for a light, filling dinner.',
        ],
        'r8' => [
            'title' => 'Black Pepper Grilled Tempeh & Vegetable Salad',
            'steps' => 'Grill tempeh slices marinated in black pepper & low-sugar sweet soy sauce, pair with lettuce, cherry tomatoes, and cucumber salad.',
        ],
        'r9' => [
            'title' => 'Lemon Baked Dory & Asparagus',
            'steps' => 'Bake dory fillet with lemon juice and black pepper for 10 minutes, serve alongside sautéed asparagus.',
        ],
        'r10' => [
            'title' => 'Steamed Edamame & Sliced Fuji Apple',
            'steps' => 'Boil 100g edamame pods with a pinch of sea salt for 5 minutes and serve with 1 fresh sliced Fuji apple.',
        ],
    ],

    // Cocok dengan checklist default di DatabaseSeeder & AuthController
    'checklists' => [
        'Catat berat badan pagi'       => 'Log morning body weight',
        'Tanpa minuman manis kemasan'  => 'No packaged sugary drinks',
        'Minum 2.5L air mineral'       => 'Drink 2.5L of mineral water',
        'Meal prep dada ayam & sayur'  => 'Meal prep chicken breast & veggies',
    ],
    // Cocok dengan catatan default di DatabaseSeeder & AuthController
    'weight_notes' => [
        'Hari pertama program defisit sehat'   => 'Day 1 of healthy deficit program',
        'Konsisten jalan kaki 8.000 langkah'    => 'Consistent 8,000 steps daily walk',
        'Meal prep 5 hari berjalan lancar'      => '5-day meal prep went smoothly',
        'Energi stabil & tidur lebih nyenyak'   => 'Stable energy & better sleep quality',
        'Pemantauan rutin pagi hari'            => 'Morning routine weigh-in',
    ],
];