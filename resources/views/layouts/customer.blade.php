<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <meta name="theme-color" content="#FFFFFF">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="default">
    <title>{{ $title ?? 'Restogic' }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --bg-primary: #FFFFFF;
            --bg-secondary: #F8F9FA;
            --bg-card: #FFFFFF;
            --bg-card-hover: #F8F9FA;
            --bg-glass: rgba(255, 255, 255, 0.9);
            --border: #E8E9EB;
            --border-light: #F0F0F0;
            --text-primary: #1C1C1C;
            --text-secondary: #4A4A4A;
            --text-muted: #828282;
            --accent: #E23744;
            --accent-light: #ED5A65;
            --accent-dark: #C92A36;
            --accent-glow: rgba(226, 55, 68, 0.15);
            --success: #1E9E4A;
            --danger: #E23744;
            --warning: #F59E0B;
            --info: #3B82F6;
            --veg: #1E9E4A;
            --nonveg: #E23744;
            --radius: 16px;
            --radius-sm: 10px;
            --radius-full: 9999px;
            --shadow: 0 4px 12px rgba(0,0,0,0.05);
            --shadow-lg: 0 8px 24px rgba(0,0,0,0.08);
        }

        body {
            font-family: 'Outfit', -apple-system, BlinkMacSystemFont, sans-serif;
            background: var(--bg-primary);
            color: var(--text-primary);
            min-height: 100vh;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
            overflow-x: hidden;
        }

        /* Scrollbar */
        ::-webkit-scrollbar { width: 4px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: var(--border); border-radius: 4px; }

        /* Animations */
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }
        @keyframes slideUp {
            from { transform: translateY(100%); }
            to { transform: translateY(0); }
        }
        @keyframes pulse-glow {
            0%, 100% { box-shadow: 0 0 0 0 rgba(255, 107, 0, 0.4); }
            50% { box-shadow: 0 0 0 8px rgba(255, 107, 0, 0); }
        }
        @keyframes shimmer {
            0% { background-position: -200% 0; }
            100% { background-position: 200% 0; }
        }

        .animate-fade-in-up { animation: fadeInUp 0.4s ease-out forwards; }
        .animate-fade-in { animation: fadeIn 0.3s ease-out; }
        .animate-slide-up { animation: slideUp 0.3s ease-out; }

        /* Skeleton loader */
        .skeleton {
            background: linear-gradient(90deg, #E8E8E8 25%, #D8D8D8 50%, #E8E8E8 75%);
            background-size: 200% 100%;
            animation: shimmer 1.4s infinite ease-in-out;
        }

        /* Category pill loading state */
        .pill-loading {
            opacity: 0.5;
            pointer-events: none;
        }

        /* Prevent Alpine.js flash of un-initialized content */
        [x-cloak] { display: none !important; }

        /* Layout */
        .container { max-width: 480px; margin: 0 auto; padding: 0 16px; }
        .safe-bottom { padding-bottom: 100px; }

        /* Header */
        .header {
            position: sticky;
            top: 0;
            z-index: 40;
            background: rgba(255, 255, 255, 0.92);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border-bottom: 1px solid var(--border-light);
            padding: 8px 16px;
        }
        .header-inner {
            max-width: 480px;
            margin: 0 auto;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .header-title {
            font-size: 17px;
            font-weight: 700;
            color: var(--text-primary);
            letter-spacing: -0.3px;
        }
        .header-subtitle {
            font-size: 12px;
            color: var(--text-muted);
        }

        /* Cards */
        .card {
            background: var(--bg-card);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            overflow: hidden;
            transition: all 0.2s ease;
        }
        .card:hover {
            border-color: var(--border-light);
            transform: translateY(-1px);
            box-shadow: var(--shadow);
        }
        .glass-card {
            background: var(--bg-glass);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid rgba(255,255,255,0.06);
            border-radius: var(--radius);
        }

        /* Buttons */
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 12px 24px;
            border-radius: var(--radius-sm);
            font-weight: 600;
            font-size: 14px;
            cursor: pointer;
            border: none;
            transition: all 0.2s ease;
            text-decoration: none;
        }
        .btn-primary {
            background: linear-gradient(135deg, var(--accent), var(--accent-light));
            color: white;
        }
        .btn-primary:hover { filter: brightness(1.1); transform: translateY(-1px); }
        .btn-primary:active { transform: translateY(0); }
        .btn-outline {
            background: transparent;
            border: 1px solid var(--border);
            color: var(--text-primary);
        }
        .btn-outline:hover { border-color: var(--accent); color: var(--accent); }
        .btn-sm { padding: 6px 12px; font-size: 12px; border-radius: 8px; }
        .btn-icon {
            width: 36px;
            height: 36px;
            padding: 0;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .btn-full { width: 100%; }

        /* Badge */
        .badge {
            display: inline-flex;
            align-items: center;
            padding: 3px 8px;
            border-radius: var(--radius-full);
            font-size: 11px;
            font-weight: 600;
            letter-spacing: 0.02em;
        }
        .badge-veg { background: rgba(34, 197, 94, 0.15); color: var(--veg); }
        .badge-nonveg { background: rgba(239, 68, 68, 0.15); color: var(--nonveg); }
        .badge-accent { background: var(--accent-glow); color: var(--accent); }

        /* Veg/Non-veg indicator */
        .veg-indicator {
            width: 16px;
            height: 16px;
            border: 2px solid;
            border-radius: 3px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
        .veg-indicator::after {
            content: '';
            width: 8px;
            height: 8px;
            border-radius: 50%;
        }
        .veg-indicator.veg { border-color: var(--veg); }
        .veg-indicator.veg::after { background: var(--veg); }
        .veg-indicator.nonveg { border-color: var(--nonveg); }
        .veg-indicator.nonveg::after { background: var(--nonveg); }

        /* Input */
        .input {
            width: 100%;
            padding: 12px 16px;
            background: var(--bg-secondary);
            border: 1px solid var(--border);
            border-radius: var(--radius-sm);
            color: var(--text-primary);
            font-size: 14px;
            font-family: inherit;
            transition: border-color 0.2s;
            outline: none;
        }
        .input:focus { border-color: var(--accent); }
        .input::placeholder { color: var(--text-muted); }

        /* Search */
        .search-wrap {
            position: relative;
            margin-bottom: 16px;
        }
        .search-wrap svg {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--text-muted);
            width: 18px;
            height: 18px;
        }
        .search-wrap .input { padding-left: 42px; }

        /* Category pills */
        .category-scroll {
            display: flex;
            gap: 8px;
            overflow-x: auto;
            padding-bottom: 8px;
            -webkit-overflow-scrolling: touch;
            scrollbar-width: none;
        }
        .category-scroll::-webkit-scrollbar { display: none; }
        .category-pill {
            flex-shrink: 0;
            padding: 8px 18px;
            border-radius: var(--radius-full);
            font-size: 13px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.2s;
            border: 1px solid var(--border);
            background: var(--bg-card);
            color: var(--text-secondary);
            white-space: nowrap;
        }
        .category-pill.active {
            background: linear-gradient(135deg, var(--accent), var(--accent-light));
            color: white;
            border-color: transparent;
        }
        .category-pill:hover:not(.active) {
            border-color: var(--accent);
            color: var(--accent);
        }

        /* Filter chips */
        .filter-row {
            display: flex;
            gap: 8px;
            margin-bottom: 16px;
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
            scrollbar-width: none;
        }
        .filter-row::-webkit-scrollbar { display: none; }
        .filter-chip {
            padding: 8px 16px;
            border-radius: var(--radius-full);
            font-size: 13px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.2s;
            border: 1px solid var(--border);
            background: transparent;
            color: var(--text-secondary);
            white-space: nowrap;
            flex-shrink: 0;
        }
        .filter-chip.active {
            background: var(--accent-glow);
            border-color: var(--accent);
            color: var(--accent);
        }

        /* Zomato Style Card */
        .zomato-card {
            display: flex;
            justify-content: space-between;
            gap: 16px;
            padding: 20px 0;
            background: var(--bg-card);
            border-bottom: 1px dashed var(--border-light);
            animation: fadeInUp 0.4s ease-out forwards;
        }
        .zomato-card:last-child {
            border-bottom: none;
        }
        .zomato-info {
            flex: 1;
            display: flex;
            flex-direction: column;
            gap: 6px;
        }
        .zomato-title {
            font-size: 16px;
            font-weight: 600;
            color: var(--text-primary);
            line-height: 1.2;
        }
        .zomato-price {
            font-size: 14px;
            font-weight: 600;
            color: var(--text-primary);
        }
        .zomato-desc {
            font-size: 13px;
            color: var(--text-muted);
            line-height: 1.4;
            margin-top: 4px;
        }
        .zomato-image-wrap {
            position: relative;
            width: 140px;
            height: 140px;
            flex-shrink: 0;
            border-radius: 16px;
        }
        .zomato-image-wrap img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            border-radius: 16px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
        }
        .zomato-add-btn {
            position: absolute;
            bottom: -14px;
            left: 50%;
            transform: translateX(-50%);
            background: #FFF0F1;
            color: var(--accent);
            border: 1px solid var(--accent);
            border-radius: 8px;
            padding: 8px 24px;
            font-size: 14px;
            font-weight: 800;
            box-shadow: 0 2px 8px rgba(226, 55, 68, 0.15);
            cursor: pointer;
            text-transform: uppercase;
        }
        .customisable-text {
            text-align: center;
            font-size: 10px;
            color: var(--text-muted);
            margin-top: 18px;
            width: 100%;
            display: block;
        }

        /* FAB Button */
        .fab-menu {
            position: fixed;
            bottom: 80px;
            right: 20px;
            background: #1C1C1C;
            color: white;
            border: none;
            border-radius: 24px;
            padding: 12px 20px;
            font-size: 14px;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 8px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.2);
            cursor: pointer;
            z-index: 45;
        }

        /* Modal / Overlay */
        .modal-overlay {
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, 0.7);
            z-index: 50;
            display: flex;
            align-items: flex-end;
            justify-content: center;
            animation: fadeIn 0.2s ease;
        }
        .modal-content {
            background: var(--bg-secondary);
            border-radius: var(--radius) var(--radius) 0 0;
            width: 100%;
            max-width: 480px;
            max-height: 85vh;
            overflow-y: auto;
            animation: slideUp 0.3s ease;
        }
        .modal-close {
            position: absolute;
            top: 12px;
            right: 12px;
            width: 32px;
            height: 32px;
            background: rgba(0,0,0,0.5);
            border: none;
            border-radius: 50%;
            color: white;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 10;
        }

        /* Quantity control */
        .qty-control {
            display: flex;
            align-items: center;
            gap: 0;
            border: 1px solid var(--border);
            border-radius: var(--radius-sm);
            overflow: hidden;
        }
        .qty-btn {
            width: 36px;
            height: 36px;
            background: var(--bg-card);
            border: none;
            color: var(--accent);
            font-size: 18px;
            font-weight: 600;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: background 0.2s;
        }
        .qty-btn:hover { background: var(--bg-card-hover); }
        .qty-value {
            width: 40px;
            text-align: center;
            font-weight: 600;
            font-size: 14px;
            background: var(--bg-secondary);
        }

        /* Bottom navigation */
        .bottom-nav {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            background: rgba(255, 255, 255, 0.96);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border-top: 1px solid var(--border-light);
            box-shadow: 0 -4px 20px rgba(0,0,0,0.06);
            z-index: 45;
            padding: 10px 16px;
            padding-bottom: max(10px, env(safe-area-inset-bottom));
        }
        .bottom-nav-inner {
            max-width: 480px;
            margin: 0 auto;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
        }
        .cart-summary {
            flex: 1;
            display: flex;
            align-items: center;
            gap: 12px;
        }
        .cart-count-badge {
            background: var(--accent);
            color: white;
            width: 28px;
            height: 28px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 13px;
            font-weight: 700;
        }

        /* Toast */
        .toast {
            position: fixed;
            top: 80px;
            left: 50%;
            transform: translateX(-50%);
            background: #1C1C1C;
            border: none;
            color: #FFFFFF;
            padding: 12px 24px;
            border-radius: var(--radius-sm);
            font-size: 13px;
            font-weight: 600;
            z-index: 100;
            animation: fadeInUp 0.3s ease;
            box-shadow: 0 4px 24px rgba(0,0,0,0.25);
            white-space: nowrap;
        }

        /* Status stepper */
        .stepper {
            display: flex;
            flex-direction: column;
            gap: 0;
            position: relative;
        }
        .step {
            display: flex;
            align-items: flex-start;
            gap: 16px;
            padding: 16px 0;
            position: relative;
        }
        .step-icon {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            flex-shrink: 0;
            background: var(--bg-card);
            border: 2px solid var(--border);
            position: relative;
            z-index: 2;
            transition: all 0.3s ease;
        }
        .step.completed .step-icon {
            background: var(--accent);
            border-color: var(--accent);
            color: white;
        }
        .step.current .step-icon {
            background: var(--accent);
            border-color: var(--accent);
            color: white;
            box-shadow: 0 0 0 6px rgba(226, 55, 68, 0.12);
        }
        .step-line {
            position: absolute;
            left: 19px;
            top: 56px;
            width: 2px;
            height: calc(100% - 40px);
            background: var(--border-light);
        }
        .step.completed .step-line { background: var(--accent); }
        .step:last-child .step-line { display: none; }
        .step-content { flex: 1; padding-top: 8px; }
        .step-label { font-size: 14px; font-weight: 600; color: var(--text-primary); }
        .step-time { font-size: 12px; color: var(--text-muted); font-weight: 500; }

        /* Empty state */
        .empty-state {
            text-align: center;
            padding: 48px 24px;
            color: var(--text-muted);
        }
        .empty-state svg { width: 64px; height: 64px; margin: 0 auto 16px; opacity: 0.3; }
        .empty-state h3 { font-size: 18px; font-weight: 600; color: var(--text-secondary); margin-bottom: 8px; }
        .empty-state p { font-size: 14px; }

        /* Section titles */
        .section-title {
            font-size: 16px;
            font-weight: 700;
            margin-bottom: 12px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        /* Most selling horizontal scroll */
        .horizontal-scroll {
            display: flex;
            gap: 12px;
            overflow-x: auto;
            padding-bottom: 12px;
            -webkit-overflow-scrolling: touch;
            scrollbar-width: none;
        }
        .horizontal-scroll::-webkit-scrollbar { display: none; }
        .horizontal-card {
            flex-shrink: 0;
            width: 140px;
            background: var(--bg-card);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            overflow: hidden;
            cursor: pointer;
            transition: all 0.2s;
        }
        .horizontal-card:hover { border-color: var(--accent); transform: translateY(-2px); }
        .horizontal-card img {
            width: 100%;
            height: 100px;
            object-fit: cover;
        }
        .horizontal-card-body {
            padding: 10px;
        }
        .horizontal-card-name {
            font-size: 13px;
            font-weight: 600;
            line-height: 1.3;
            display: -webkit-box;
            -webkit-line-clamp: 1;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
        .horizontal-card-price {
            font-size: 14px;
            font-weight: 700;
            color: var(--accent);
            margin-top: 4px;
        }
    </style>

    @livewireStyles
</head>
<body>
    {{ $slot }}

    @livewireScripts
    <script>
        function initCartStore() {
            if (window.Alpine && !Alpine.store('cart')) {
                Alpine.store('cart', {
                    count: {{ session('cart_' . (session('restaurant_id', '0'))) ? count(session('cart_' . session('restaurant_id', '0'), [])) : 0 }},
                    setCount(c) { this.count = c; }
                });
            }
        }

        if (window.Alpine) {
            initCartStore();
        } else {
            document.addEventListener('alpine:init', initCartStore);
        }

        function initLivewireListeners() {
            if (window.Livewire) {
                Livewire.on('cart-updated', ({ count }) => {
                    if (window.Alpine && Alpine.store('cart')) {
                        Alpine.store('cart').setCount(count);
                    }
                });
            }
        }

        if (window.Livewire) {
            initLivewireListeners();
        } else {
            document.addEventListener('livewire:init', initLivewireListeners);
        }
    </script>
</body>
</html>
