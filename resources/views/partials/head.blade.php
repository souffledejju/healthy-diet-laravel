<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="csrf-token" content="{{ csrf_token() ?? 'laravel-csrf-token-placeholder' }}" />
  <title>{{ $pageTitle ?? 'Healthy-Diet — Weight-Loss & Nutrition Planner (SDG 3)' }}</title>

  <!-- Google Fonts: Instrument Sans & Plus Jakarta Sans -->
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Instrument+Sans:wght@500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet" />

  <!-- Tailwind CSS CDN -->
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = {
      theme: {
        extend: {
          fontFamily: {
            sans: ['"Plus Jakarta Sans"', 'system-ui', 'sans-serif'],
            display: ['"Instrument Sans"', '"Plus Jakarta Sans"', 'sans-serif']
          },
          colors: {
            canvas: '#F4F7FB',
            surface: '#FFFFFF',
            surfaceMuted: '#EDF2F9',
            borderSubtle: '#DCE5F2',
            olive: {
              50: '#EFF6FF',
              100: '#DBEAFE',
              200: '#BFDBFE',
              600: '#2563EB',
              700: '#1D4ED8',
              800: '#1E40AF'
            },
            terracotta: {
              50: '#F0F9FF',
              100: '#E0F2FE',
              500: '#0284C7',
              600: '#0369A1'
            },
            ochre: {
              50: '#FEF3C7',
              500: '#D97706',
              600: '#B45309',
              700: '#92400E'
            },
            ink: {
              900: '#0F172A',
              700: '#334155',
              500: '#64748B',
              400: '#94A3B8'
            }
          },
          boxShadow: {
            card: '0 2px 10px -2px rgba(15, 23, 42, 0.05), 0 1px 3px -1px rgba(15, 23, 42, 0.03)',
            cardHover: '0 10px 24px -4px rgba(37, 99, 235, 0.14), 0 4px 10px -2px rgba(15, 23, 42, 0.05)'
          }
        }
      }
    };
  </script>
  <style>
    * {
      box-sizing: border-box;
    }
    html,
    body {
      background-color: #f4f7fb;
      color: #0f172a;
      -webkit-font-smoothing: antialiased;
    }
    .no-scrollbar::-webkit-scrollbar {
      display: none;
    }
    .no-scrollbar {
      -ms-overflow-style: none;
      scrollbar-width: none;
    }
    .custom-scroll::-webkit-scrollbar {
      width: 6px;
      height: 6px;
    }
    .custom-scroll::-webkit-scrollbar-track {
      background: transparent;
    }
    .custom-scroll::-webkit-scrollbar-thumb {
      background: #cbd5e1;
      border-radius: 9999px;
    }
    .custom-scroll::-webkit-scrollbar-thumb:hover {
      background: #94a3b8;
    }
  </style>
</head>