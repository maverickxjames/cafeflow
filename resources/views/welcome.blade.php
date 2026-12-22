<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ \App\Models\Setting::get('app_name', 'Restogic') }} — Smart Restaurant Operating System</title>
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        :root {
            --bg-page: #ffffff;
            --bg-muted: #f8fafc;
            --bg-card: #ffffff;
            --border-color: #e2e8f0;
            --border-hover: #cbd5e1;
            --primary: #4f46e5;
            --primary-hover: #4338ca;
            --primary-light: #eef2ff;
            --text-heading: #0f172a;
            --text-body: #475569;
            --text-subtle: #64748b;
            --text-light: #94a3b8;
            --accent-green: #10b981;
            --accent-amber: #f59e0b;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            background-color: var(--bg-page);
            color: var(--text-body);
            line-height: 1.6;
            -webkit-font-smoothing: antialiased;
        }

        /* Container */
        .rg-container {
            width: 100%;
            max-width: 1180px;
            margin-left: auto;
            margin-right: auto;
            padding-left: 1.5rem;
            padding-right: 1.5rem;
        }

        /* Header Navigation */
        .rg-nav-wrapper {
            position: sticky;
            top: 0;
            z-index: 100;
            background: rgba(255, 255, 255, 0.92);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border-bottom: 1px solid var(--border-color);
        }

        .rg-nav-inner {
            display: flex;
            align-items: center;
            justify-content: space-between;
            height: 72px;
        }

        .rg-logo-link {
            display: flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
        }

        .rg-logo-icon {
            width: 38px;
            height: 38px;
            background: linear-gradient(135deg, #4f46e5 0%, #6366f1 100%);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #ffffff;
            font-weight: 800;
            font-size: 19px;
            box-shadow: 0 4px 12px rgba(79, 70, 229, 0.25);
        }

        .rg-logo-text {
            font-size: 21px;
            font-weight: 800;
            color: var(--text-heading);
            letter-spacing: -0.02em;
        }

        .rg-logo-dot {
            color: var(--primary);
        }

        .rg-nav-links {
            display: none;
            align-items: center;
            gap: 2rem;
            list-style: none;
        }

        @media (min-width: 768px) {
            .rg-nav-links {
                display: flex;
            }
        }

        .rg-nav-links a {
            text-decoration: none;
            color: var(--text-body);
            font-size: 14.5px;
            font-weight: 500;
            transition: color 0.15s ease;
        }

        .rg-nav-links a:hover {
            color: var(--primary);
        }

        .rg-nav-actions {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        /* Buttons */
        .rg-btn-primary {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            background: var(--primary);
            color: #ffffff !important;
            font-weight: 600;
            font-size: 14px;
            padding: 9px 18px;
            border-radius: 10px;
            text-decoration: none;
            transition: all 0.2s ease;
            box-shadow: 0 2px 8px rgba(79, 70, 229, 0.25);
            border: 1px solid transparent;
            cursor: pointer;
        }

        .rg-btn-primary:hover {
            background: var(--primary-hover);
            transform: translateY(-1px);
            box-shadow: 0 4px 14px rgba(79, 70, 229, 0.35);
        }

        .rg-btn-secondary {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            background: #ffffff;
            color: var(--text-heading) !important;
            font-weight: 600;
            font-size: 14px;
            padding: 9px 18px;
            border-radius: 10px;
            text-decoration: none;
            border: 1px solid var(--border-color);
            transition: all 0.2s ease;
            cursor: pointer;
        }

        .rg-btn-secondary:hover {
            background: var(--bg-muted);
            border-color: var(--border-hover);
            transform: translateY(-1px);
        }

        .rg-btn-lg {
            padding: 13px 26px;
            font-size: 15.5px;
            border-radius: 12px;
        }

        /* Hero Section */
        .rg-hero {
            padding-top: 64px;
            padding-bottom: 72px;
            text-align: center;
            background: linear-gradient(180deg, #ffffff 0%, #f8fafc 100%);
            border-bottom: 1px solid var(--border-color);
        }

        .rg-pill-tag {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: var(--primary-light);
            border: 1px solid rgba(79, 70, 229, 0.2);
            color: var(--primary);
            padding: 5px 14px;
            border-radius: 9999px;
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 24px;
        }

        .rg-pill-dot {
            width: 7px;
            height: 7px;
            background: var(--accent-green);
            border-radius: 50%;
        }

        .rg-hero-title {
            font-size: 42px;
            line-height: 1.18;
            font-weight: 800;
            color: var(--text-heading);
            letter-spacing: -0.03em;
            max-width: 820px;
            margin-left: auto;
            margin-right: auto;
            margin-bottom: 20px;
        }

        @media (min-width: 768px) {
            .rg-hero-title {
                font-size: 58px;
            }
        }

        .rg-hero-highlight {
            color: var(--primary);
            position: relative;
        }

        .rg-hero-subtitle {
            font-size: 18px;
            line-height: 1.6;
            color: var(--text-body);
            max-width: 660px;
            margin-left: auto;
            margin-right: auto;
            margin-bottom: 32px;
            font-weight: 400;
        }

        .rg-hero-cta-group {
            display: flex;
            flex-direction: column;
            gap: 12px;
            align-items: center;
            justify-content: center;
            margin-bottom: 40px;
        }

        @media (min-width: 640px) {
            .rg-hero-cta-group {
                flex-direction: row;
            }
        }

        /* Trust Chips */
        .rg-trust-bar {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: center;
            gap: 20px;
            padding-top: 24px;
            border-top: 1px solid #e2e8f0;
            max-width: 860px;
            margin: 0 auto 52px auto;
        }

        .rg-trust-item {
            display: flex;
            align-items: center;
            gap: 6px;
            font-size: 13px;
            font-weight: 600;
            color: var(--text-subtle);
        }

        .rg-trust-item svg {
            color: var(--accent-green);
            width: 17px;
            height: 17px;
            flex-shrink: 0;
        }

        /* Live Preview Showcase Card */
        .rg-preview-wrapper {
            max-width: 1020px;
            margin: 0 auto;
            background: #ffffff;
            border: 1px solid var(--border-color);
            border-radius: 18px;
            box-shadow: 0 20px 40px -15px rgba(15, 23, 42, 0.08), 0 0 1px 1px rgba(15, 23, 42, 0.04);
            overflow: hidden;
            text-align: left;
        }

        .rg-preview-bar {
            background: #f8fafc;
            border-bottom: 1px solid var(--border-color);
            padding: 12px 18px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .rg-window-dots {
            display: flex;
            gap: 6px;
        }

        .rg-window-dot {
            width: 11px;
            height: 11px;
            border-radius: 50%;
        }
        .rg-dot-red { background: #f87171; }
        .rg-dot-yellow { background: #fbbf24; }
        .rg-dot-green { background: #34d399; }

        .rg-preview-url {
            font-size: 12px;
            font-family: monospace;
            background: #ffffff;
            border: 1px solid var(--border-color);
            padding: 4px 14px;
            border-radius: 20px;
            color: var(--text-subtle);
        }

        .rg-preview-status {
            display: flex;
            align-items: center;
            gap: 6px;
            font-size: 12px;
            font-weight: 700;
            color: var(--accent-green);
        }

        .rg-live-badge {
            width: 7px;
            height: 7px;
            background: var(--accent-green);
            border-radius: 50%;
        }

        .rg-preview-grid {
            padding: 24px;
            display: grid;
            grid-template-columns: 1fr;
            gap: 18px;
            background: #ffffff;
        }

        @media (min-width: 768px) {
            .rg-preview-grid {
                grid-template-columns: repeat(3, 1fr);
            }
        }

        .rg-mock-box {
            background: #f8fafc;
            border: 1px solid var(--border-color);
            border-radius: 12px;
            padding: 18px;
        }

        .rg-mock-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 14px;
        }

        .rg-mock-title {
            font-size: 11.5px;
            font-weight: 700;
            color: var(--text-light);
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        .rg-mock-badge {
            font-size: 11px;
            font-weight: 700;
            padding: 2px 8px;
            border-radius: 6px;
        }
        .badge-green { background: #ecfdf5; color: #047857; }
        .badge-amber { background: #fffbeb; color: #b45309; }
        .badge-indigo { background: #eef2ff; color: #4338ca; }

        /* Sections */
        .rg-section {
            padding-top: 88px;
            padding-bottom: 88px;
        }

        .rg-section-muted {
            background-color: var(--bg-muted);
            border-top: 1px solid var(--border-color);
            border-bottom: 1px solid var(--border-color);
        }

        .rg-section-header {
            text-align: center;
            max-width: 680px;
            margin: 0 auto 56px auto;
        }

        .rg-section-tag {
            font-size: 12px;
            font-weight: 700;
            color: var(--primary);
            text-transform: uppercase;
            letter-spacing: 0.08em;
            margin-bottom: 10px;
            display: block;
        }

        .rg-section-title {
            font-size: 32px;
            font-weight: 800;
            color: var(--text-heading);
            letter-spacing: -0.025em;
            line-height: 1.25;
            margin-bottom: 14px;
        }

        @media (min-width: 768px) {
            .rg-section-title {
                font-size: 38px;
            }
        }

        .rg-section-desc {
            font-size: 16px;
            color: var(--text-body);
            line-height: 1.6;
        }

        /* Cards Grid */
        .rg-grid-3 {
            display: grid;
            grid-template-columns: 1fr;
            gap: 24px;
        }

        @media (min-width: 768px) {
            .rg-grid-3 {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (min-width: 1024px) {
            .rg-grid-3 {
                grid-template-columns: repeat(3, 1fr);
            }
        }

        .rg-feature-card {
            background: #ffffff;
            border: 1px solid var(--border-color);
            border-radius: 16px;
            padding: 28px;
            transition: all 0.2s ease;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.03);
            text-align: left;
        }

        .rg-feature-card:hover {
            border-color: var(--border-hover);
            transform: translateY(-3px);
            box-shadow: 0 12px 24px -6px rgba(15, 23, 42, 0.06);
        }

        .rg-feature-icon {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 20px;
        }
        .icon-indigo { background: #eef2ff; color: #4f46e5; }
        .icon-rose { background: #ffe4e6; color: #e11d48; }
        .icon-amber { background: #fef3c7; color: #d97706; }
        .icon-emerald { background: #d1fae5; color: #059669; }
        .icon-violet { background: #ede9fe; color: #7c3aed; }
        .icon-sky { background: #e0f2fe; color: #0284c7; }

        .rg-feature-name {
            font-size: 18px;
            font-weight: 700;
            color: var(--text-heading);
            margin-bottom: 10px;
        }

        .rg-feature-text {
            font-size: 14.5px;
            color: var(--text-body);
            line-height: 1.6;
        }

        /* How it works */
        .rg-step-card {
            background: #ffffff;
            border: 1px solid var(--border-color);
            border-radius: 16px;
            padding: 32px 28px;
            text-align: left;
            position: relative;
        }

        .rg-step-num {
            font-size: 32px;
            font-weight: 800;
            color: var(--primary-light);
            -webkit-text-stroke: 1.5px var(--primary);
            margin-bottom: 14px;
            font-family: monospace;
        }

        .rg-step-title {
            font-size: 18px;
            font-weight: 700;
            color: var(--text-heading);
            margin-bottom: 8px;
        }

        /* Pricing Cards */
        .rg-pricing-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 24px;
            align-items: stretch;
        }

        @media (min-width: 768px) {
            .rg-pricing-grid {
                grid-template-columns: repeat(3, 1fr);
            }
        }

        .rg-pricing-card {
            background: #ffffff;
            border: 1px solid var(--border-color);
            border-radius: 18px;
            padding: 32px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            position: relative;
        }

        .rg-pricing-card.featured {
            border: 2px solid var(--primary);
            box-shadow: 0 16px 36px -10px rgba(79, 70, 229, 0.15);
        }

        .rg-featured-pill {
            position: absolute;
            top: -13px;
            left: 50%;
            transform: translateX(-50%);
            background: var(--primary);
            color: #ffffff;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            padding: 3px 12px;
            border-radius: 20px;
            letter-spacing: 0.04em;
        }

        .rg-plan-name {
            font-size: 18px;
            font-weight: 700;
            color: var(--text-heading);
            margin-bottom: 8px;
        }

        .rg-plan-price-wrap {
            display: flex;
            align-items: baseline;
            gap: 4px;
            margin-bottom: 14px;
        }

        .rg-plan-price {
            font-size: 40px;
            font-weight: 800;
            color: var(--text-heading);
            letter-spacing: -0.02em;
        }

        .rg-plan-interval {
            font-size: 14px;
            color: var(--text-subtle);
        }

        .rg-plan-desc {
            font-size: 14px;
            color: var(--text-body);
            margin-bottom: 24px;
            min-height: 42px;
        }

        .rg-plan-features {
            list-style: none;
            padding-top: 20px;
            border-top: 1px solid var(--border-color);
            margin-bottom: 32px;
            space-y: 12px;
        }

        .rg-plan-features li {
            font-size: 13.5px;
            display: flex;
            align-items: center;
            gap: 10px;
            color: var(--text-heading);
            margin-bottom: 11px;
        }

        .rg-plan-features li.disabled {
            color: var(--text-light);
        }

        .rg-check {
            color: var(--accent-green);
            font-weight: bold;
        }

        .rg-cross {
            color: var(--text-light);
        }

        /* FAQ Section */
        .rg-faq-list {
            max-width: 760px;
            margin: 0 auto;
            display: flex;
            flex-direction: column;
            gap: 16px;
        }

        .rg-faq-item {
            background: #ffffff;
            border: 1px solid var(--border-color);
            border-radius: 14px;
            padding: 22px 24px;
            text-align: left;
        }

        .rg-faq-q {
            font-size: 16px;
            font-weight: 700;
            color: var(--text-heading);
            margin-bottom: 8px;
        }

        .rg-faq-a {
            font-size: 14.5px;
            color: var(--text-body);
            line-height: 1.6;
        }

        /* Bottom Banner */
        .rg-cta-banner {
            background: linear-gradient(135deg, #4f46e5 0%, #4338ca 100%);
            color: #ffffff;
            border-radius: 24px;
            padding: 56px 32px;
            text-align: center;
            margin: 60px 0;
            box-shadow: 0 20px 40px -15px rgba(79, 70, 229, 0.3);
        }

        .rg-cta-banner h2 {
            font-size: 32px;
            font-weight: 800;
            margin-bottom: 14px;
            letter-spacing: -0.02em;
        }

        @media (min-width: 768px) {
            .rg-cta-banner h2 {
                font-size: 38px;
            }
        }

        .rg-cta-banner p {
            font-size: 17px;
            color: #e0e7ff;
            max-width: 580px;
            margin: 0 auto 30px auto;
        }

        .rg-btn-white {
            background: #ffffff;
            color: var(--primary) !important;
            font-weight: 700;
            font-size: 15px;
            padding: 12px 28px;
            border-radius: 10px;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
            transition: all 0.2s ease;
        }

        .rg-btn-white:hover {
            background: #f8fafc;
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(0, 0, 0, 0.2);
        }

        /* Footer */
        .rg-footer {
            border-top: 1px solid var(--border-color);
            background: #ffffff;
            padding: 40px 0;
            font-size: 13.5px;
            color: var(--text-subtle);
        }

        .rg-footer-inner {
            display: flex;
            flex-direction: column;
            gap: 20px;
            align-items: center;
            justify-content: space-between;
        }

        @media (min-width: 768px) {
            .rg-footer-inner {
                flex-direction: row;
            }
        }

        .rg-footer-links {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
            list-style: none;
        }

        .rg-footer-links a {
            text-decoration: none;
            color: var(--text-subtle);
            transition: color 0.15s ease;
        }

        .rg-footer-links a:hover {
            color: var(--primary);
        }
    </style>
</head>
<body>

    <!-- Header Navigation -->
    <header class="rg-nav-wrapper">
        <div class="rg-container">
            <div class="rg-nav-inner">
                <!-- Brand Logo -->
                <a href="/" class="rg-logo-link">
                    @if($logo = \App\Models\Setting::get('app_logo'))
                        <img src="{{ asset('storage/' . $logo) }}" alt="Restogic" style="height: 34px; width: auto; object-fit: contain;">
                    @else
                        <div class="rg-logo-icon">R</div>
                    @endif
                    <span class="rg-logo-text">
                        {{ \App\Models\Setting::get('app_name', 'Restogic') }}<span class="rg-logo-dot">.</span>
                    </span>
                </a>

                <!-- Nav Links -->
                <ul class="rg-nav-links">
                    <li><a href="#features">Features</a></li>
                    <li><a href="#workflow">How It Works</a></li>
                    <li><a href="#pricing">Pricing</a></li>
                    <li><a href="#faq">FAQ</a></li>
                </ul>

                <!-- Action Buttons -->
                <div class="rg-nav-actions">
                    @auth
                        @php
                            $dashUrl = '/';
                            if(auth()->user()->isSuperAdmin()) $dashUrl = '/admin';
                            elseif(auth()->user()->hasRole('kitchen_staff')) $dashUrl = route('kitchen.dashboard', auth()->user()->currentRestaurant()?->slug ?? '');
                            elseif(auth()->user()->hasRole('waiter')) $dashUrl = route('waiter.dashboard');
                            elseif(auth()->user()->hasAnyRole(['restaurant_owner','manager','cashier'])) $dashUrl = route('owner.dashboard');
                        @endphp
                        <a href="{{ $dashUrl }}" class="rg-btn-primary">
                            Dashboard →
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="rg-btn-secondary">
                            Staff Login
                        </a>
                        <a href="{{ route('onboard') }}" class="rg-btn-primary">
                            Get Started
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </header>

    <!-- Hero Section -->
    <section class="rg-hero">
        <div class="rg-container">
            <!-- Top Tag -->
            <div>
                <span class="rg-pill-tag">
                    <span class="rg-pill-dot"></span>
                    Next-Gen Restaurant & Cafe Management Platform
                </span>
            </div>

            <!-- Main Heading -->
            <h1 class="rg-hero-title">
                Restaurant Operations, <br>
                <span class="rg-hero-highlight">Perfected by Logic.</span>
            </h1>

            <!-- Subtitle -->
            <p class="rg-hero-subtitle">
                From contactless QR table ordering and live Kitchen Displays to counter POS and automated profit analytics — Restogic runs your entire dining room with seamless precision.
            </p>

            <!-- CTA Buttons -->
            <div class="rg-hero-cta-group">
                <a href="{{ route('onboard') }}" class="rg-btn-primary rg-btn-lg">
                    Start Free Trial →
                </a>
                <a href="{{ route('login') }}" class="rg-btn-secondary rg-btn-lg">
                    Staff & Owner Login
                </a>
            </div>

            <!-- Trust Bar -->
            <div class="rg-trust-bar">
                <div class="rg-trust-item">
                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                    </svg>
                    <span>Zero Hardware Lock-In</span>
                </div>
                <div class="rg-trust-item">
                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                    </svg>
                    <span>No App Download for Diners</span>
                </div>
                <div class="rg-trust-item">
                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                    </svg>
                    <span>Real-Time Kitchen KDS</span>
                </div>
                <div class="rg-trust-item">
                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                    </svg>
                    <span>Automated Profit & Tax Ledger</span>
                </div>
            </div>

            <!-- Live Operations Preview Showcase -->
            <div class="rg-preview-wrapper">
                <div class="rg-preview-bar">
                    <div class="rg-window-dots">
                        <span class="rg-window-dot rg-dot-red"></span>
                        <span class="rg-window-dot rg-dot-yellow"></span>
                        <span class="rg-window-dot rg-dot-green"></span>
                    </div>
                    <div class="rg-preview-url">
                        app.restogic.com/owner/dashboard
                    </div>
                    <div class="rg-preview-status">
                        <span class="rg-live-badge"></span>
                        Live Operations
                    </div>
                </div>

                <div class="rg-preview-grid">
                    <!-- Widget 1: Live Tables -->
                    <div class="rg-mock-box">
                        <div class="rg-mock-header">
                            <span class="rg-mock-title">Active Tables</span>
                            <span class="rg-mock-badge badge-green">8 / 10 Active</span>
                        </div>
                        <div style="display:flex; flex-direction:column; gap:8px;">
                            <div style="background:#ffffff; border:1px solid #e2e8f0; border-radius:8px; padding:10px; display:flex; justify-content:space-between; align-items:center;">
                                <div>
                                    <div style="font-weight:700; font-size:13px; color:#0f172a;">Table 04 • 4 Guests</div>
                                    <div style="font-size:11.5px; color:#64748b;">3 Items • ORD-8924</div>
                                </div>
                                <span class="rg-mock-badge badge-amber">Preparing</span>
                            </div>
                            <div style="background:#ffffff; border:1px solid #e2e8f0; border-radius:8px; padding:10px; display:flex; justify-content:space-between; align-items:center;">
                                <div>
                                    <div style="font-weight:700; font-size:13px; color:#0f172a;">Table 07 • 2 Guests</div>
                                    <div style="font-size:11.5px; color:#64748b;">Desserts Delivered</div>
                                </div>
                                <span class="rg-mock-badge badge-green">Served</span>
                            </div>
                        </div>
                    </div>

                    <!-- Widget 2: Live KOT Kitchen Display -->
                    <div class="rg-mock-box">
                        <div class="rg-mock-header">
                            <span class="rg-mock-title">Kitchen Order Ticket</span>
                            <span class="rg-mock-badge badge-indigo">KOT-019</span>
                        </div>
                        <div style="background:#ffffff; border:1px solid #e2e8f0; border-radius:8px; padding:10px;">
                            <div style="display:flex; justify-content:space-between; font-size:11.5px; color:#64748b; margin-bottom:8px;">
                                <span>Elapsed: <strong style="color:#0f172a;">6m 40s</strong></span>
                                <span style="color:#059669; font-weight:700;">Grill Station</span>
                            </div>
                            <div style="font-size:12px; color:#334155; line-height:1.7;">
                                <div><span style="color:#059669; font-weight:bold;">✓</span> 2× Artisan Truffle Burger</div>
                                <div><span style="color:#059669; font-weight:bold;">✓</span> 1× Peri Peri Fries (Extra Spicy)</div>
                                <div style="color:#d97706;"><span style="font-weight:bold;">●</span> 2× Classic Cold Brew</div>
                            </div>
                        </div>
                    </div>

                    <!-- Widget 3: Real-Time Revenue -->
                    <div class="rg-mock-box" style="display:flex; flex-direction:column; justify-content:space-between;">
                        <div>
                            <div class="rg-mock-header" style="margin-bottom:6px;">
                                <span class="rg-mock-title">Today's Revenue</span>
                                <span class="rg-mock-badge badge-green">+19.4%</span>
                            </div>
                            <div style="font-size:28px; font-weight:800; color:#0f172a; letter-spacing:-0.02em;">
                                ₹48,250.00
                            </div>
                            <div style="font-size:12px; color:#64748b; margin-top:2px;">
                                74 Orders Completed • 0 Returns
                            </div>
                        </div>

                        <div style="padding-top:12px; margin-top:12px; border-top:1px solid #e2e8f0; display:grid; grid-template-columns:1fr 1fr; gap:8px;">
                            <div style="background:#ffffff; padding:6px 10px; border-radius:6px; border:1px solid #e2e8f0;">
                                <span style="font-size:10.5px; color:#64748b; display:block;">Avg Prep Time</span>
                                <span style="font-size:13px; font-weight:700; color:#0f172a;">13.2 mins</span>
                            </div>
                            <div style="background:#ffffff; padding:6px 10px; border-radius:6px; border:1px solid #e2e8f0;">
                                <span style="font-size:10.5px; color:#64748b; display:block;">Net Margin</span>
                                <span style="font-size:13px; font-weight:700; color:#059669;">34.8%</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </section>

    <!-- Core Features Section -->
    <section id="features" class="rg-section rg-section-muted">
        <div class="rg-container">
            <!-- Section Header -->
            <div class="rg-section-header">
                <span class="rg-section-tag">Core Operating Modules</span>
                <h2 class="rg-section-title">
                    Everything you need to run your food & beverage venue.
                </h2>
                <p class="rg-section-desc">
                    No patchwork of third-party plugins. Restogic is your unified operating system engineered from the ground up for speed, reliability, and ease of use.
                </p>
            </div>

            <!-- Features Grid -->
            <div class="rg-grid-3">
                <!-- 1. Contactless QR Dine-in -->
                <div class="rg-feature-card">
                    <div class="rg-feature-icon icon-indigo">
                        <svg width="24" height="24" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"/>
                        </svg>
                    </div>
                    <h3 class="rg-feature-name">Contactless QR Dine-in</h3>
                    <p class="rg-feature-text">
                        Guests scan their table QR code to browse your visual digital menu, choose item variants, add customized toppings, apply discount coupons, and track their order live in browser.
                    </p>
                </div>

                <!-- 2. Kitchen Display System (KDS) -->
                <div class="rg-feature-card">
                    <div class="rg-feature-icon icon-rose">
                        <svg width="24" height="24" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17V7m0 10a2 2 0 01-2 2H5a2 2 0 01-2-2V7a2 2 0 012-2h2a2 2 0 012 2m0 10a2 2 0 002 2h2a2 2 0 002-2M9 7a2 2 0 012-2h2a2 2 0 012 2m0 10V7m0 10a2 2 0 002 2h2a2 2 0 002-2V7a2 2 0 00-2-2h-2a2 2 0 00-2 2"/>
                        </svg>
                    </div>
                    <h3 class="rg-feature-name">Real-Time Kitchen Display</h3>
                    <p class="rg-feature-text">
                        Replace messy paper receipts with a digital ticket display. Includes audible chime notifications on new tickets, category station routing, and item-by-item completion checks.
                    </p>
                </div>

                <!-- 3. Counter POS & Billing -->
                <div class="rg-feature-card">
                    <div class="rg-feature-icon icon-amber">
                        <svg width="24" height="24" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/>
                        </svg>
                    </div>
                    <h3 class="rg-feature-name">Counter POS & Billing</h3>
                    <p class="rg-feature-text">
                        Fast Point of Sale for counter walk-ins and takeaway phone orders. Seamlessly accept Cash, Cards, and UPI with automatic tax calculations and thermal receipt printouts.
                    </p>
                </div>

                <!-- 4. Waiter Floor Portal -->
                <div class="rg-feature-card">
                    <div class="rg-feature-icon icon-emerald">
                        <svg width="24" height="24" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                        </svg>
                    </div>
                    <h3 class="rg-feature-name">Waiter Floor App</h3>
                    <p class="rg-feature-text">
                        Empower your floor team. Waiters can claim unassigned customer orders, get notified when dishes are marked ready by the chef, advance order statuses, and monitor shift sales.
                    </p>
                </div>

                <!-- 5. Combos & Coupons -->
                <div class="rg-feature-card">
                    <div class="rg-feature-icon icon-violet">
                        <svg width="24" height="24" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
                        </svg>
                    </div>
                    <h3 class="rg-feature-name">Combos & Promo Coupons</h3>
                    <p class="rg-feature-text">
                        Increase Average Order Value (AOV) by offering bundled meal combos and percentage or flat-rate discount codes with minimum cart thresholds and expiration controls.
                    </p>
                </div>

                <!-- 6. Peak Hours & Net Profit Ledger -->
                <div class="rg-feature-card">
                    <div class="rg-feature-icon icon-sky">
                        <svg width="24" height="24" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                        </svg>
                    </div>
                    <h3 class="rg-feature-name">Peak Hours & Net Profit</h3>
                    <p class="rg-feature-text">
                        Analyze 7×24 peak dining heatmaps to optimize staff scheduling. Subtract real operating expenses from daily gross sales to monitor true net business margins.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Workflow Section -->
    <section id="workflow" class="rg-section">
        <div class="rg-container">
            <div class="rg-section-header">
                <span class="rg-section-tag">Simple Workflow</span>
                <h2 class="rg-section-title">
                    Live in your restaurant in 3 simple steps.
                </h2>
                <p class="rg-section-desc">
                    No complex hardware installations or expensive training. Restogic is built to be intuitive from day one.
                </p>
            </div>

            <div class="rg-grid-3">
                <!-- Step 1 -->
                <div class="rg-step-card">
                    <div class="rg-step-num">01</div>
                    <h3 class="rg-step-title">Configure & Print QRs</h3>
                    <p class="rg-feature-text">
                        Add your categories and menu items with appetizing photos and prices. Generate and print table QR code stands in one click from your owner dashboard.
                    </p>
                </div>

                <!-- Step 2 -->
                <div class="rg-step-card">
                    <div class="rg-step-num">02</div>
                    <h3 class="rg-step-title">Guests Scan & Order</h3>
                    <p class="rg-feature-text">
                        Diners sit at their table and scan the QR code. They browse your digital menu, select customizations, and send orders directly without waiting for staff.
                    </p>
                </div>

                <!-- Step 3 -->
                <div class="rg-step-card">
                    <div class="rg-step-num">03</div>
                    <h3 class="rg-step-title">Kitchen Prepares & Serves</h3>
                    <p class="rg-feature-text">
                        Orders immediately appear on the digital Kitchen Display screen. Cooks prepare dishes, floor waiters deliver them to the table, and payments settle smoothly.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Pricing Section -->
    <section id="pricing" class="rg-section rg-section-muted">
        <div class="rg-container">
            <div class="rg-section-header">
                <span class="rg-section-tag">Transparent Pricing</span>
                <h2 class="rg-section-title">
                    Simple plans that scale with your business.
                </h2>
                <p class="rg-section-desc">
                    Zero commission fees on your orders. Keep 100% of your earnings.
                </p>
            </div>

            <!-- Pricing Grid -->
            <div class="rg-pricing-grid">
                <!-- 1. Starter -->
                <div class="rg-pricing-card">
                    <div>
                        <h3 class="rg-plan-name">Starter</h3>
                        <div class="rg-plan-price-wrap">
                            <span class="rg-plan-price">₹0</span>
                            <span class="rg-plan-interval">/ month</span>
                        </div>
                        <p class="rg-plan-desc">Essential digital ordering for cafes, bakeries, and small eateries.</p>

                        <ul class="rg-plan-features">
                            <li><span class="rg-check">✓</span> Digital QR Dine-in Menu</li>
                            <li><span class="rg-check">✓</span> Menu Customizations & Variants</li>
                            <li><span class="rg-check">✓</span> Table Management & QR Generation</li>
                            <li class="disabled"><span class="rg-cross">✕</span> Promo Coupons & Combos</li>
                            <li class="disabled"><span class="rg-cross">✕</span> Peak Hour & Efficiency Analytics</li>
                        </ul>
                    </div>

                    <a href="{{ route('onboard') }}" class="rg-btn-secondary" style="width: 100%;">
                        Get Started Free
                    </a>
                </div>

                <!-- 2. Plus (Featured) -->
                <div class="rg-pricing-card featured">
                    <div class="rg-featured-pill">Most Popular</div>
                    <div>
                        <h3 class="rg-plan-name">Plus</h3>
                        <div class="rg-plan-price-wrap">
                            <span class="rg-plan-price">₹1,999</span>
                            <span class="rg-plan-interval">/ month</span>
                        </div>
                        <p class="rg-plan-desc">Grow sales with marketing coupons, customer reviews, and analytics.</p>

                        <ul class="rg-plan-features">
                            <li><span class="rg-check">✓</span> Everything in Starter</li>
                            <li><span class="rg-check">✓</span> Customer Reviews & Star Ratings</li>
                            <li><span class="rg-check">✓</span> Promo Coupon Discount Engine</li>
                            <li><span class="rg-check">✓</span> Top Selling Items Analytics</li>
                            <li><span class="rg-check">✓</span> Revenue Growth Charts</li>
                        </ul>
                    </div>

                    <a href="{{ route('onboard') }}" class="rg-btn-primary" style="width: 100%;">
                        Start Plus Trial
                    </a>
                </div>

                <!-- 3. Pro -->
                <div class="rg-pricing-card">
                    <div>
                        <h3 class="rg-plan-name">Pro</h3>
                        <div class="rg-plan-price-wrap">
                            <span class="rg-plan-price">₹3,999</span>
                            <span class="rg-plan-interval">/ month</span>
                        </div>
                        <p class="rg-plan-desc">Complete automation and intelligence suite for high-volume dining rooms.</p>

                        <ul class="rg-plan-features">
                            <li><span class="rg-check">✓</span> Everything in Plus</li>
                            <li><span class="rg-check">✓</span> Bundled Combo Campaigns</li>
                            <li><span class="rg-check">✓</span> Inventory Stock & Reorder Alerts</li>
                            <li><span class="rg-check">✓</span> 7×24 Peak Dining Heatmaps</li>
                            <li><span class="rg-check">✓</span> Staff Turnaround Efficiency Audits</li>
                            <li><span class="rg-check">✓</span> Net Profit & Expense Ledger</li>
                        </ul>
                    </div>

                    <a href="{{ route('onboard') }}" class="rg-btn-secondary" style="width: 100%;">
                        Upgrade to Pro
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- FAQ Section -->
    <section id="faq" class="rg-section">
        <div class="rg-container">
            <div class="rg-section-header">
                <span class="rg-section-tag">Frequently Asked Questions</span>
                <h2 class="rg-section-title">
                    Answers to common questions.
                </h2>
            </div>

            <div class="rg-faq-list">
                <div class="rg-faq-item">
                    <h3 class="rg-faq-q">Do my customers need to download an application?</h3>
                    <p class="rg-faq-a">
                        No app download is needed. When guests scan your table's QR code with their mobile camera, your digital menu instantly opens in their browser (Safari, Chrome, etc.). No installation friction.
                    </p>
                </div>

                <div class="rg-faq-item">
                    <h3 class="rg-faq-q">Do I need specialized POS machines or hardware?</h3>
                    <p class="rg-faq-a">
                        No specialized hardware is required. Restogic runs entirely in the cloud. You can display the Kitchen KDS on any tablet, iPad, TV, or laptop, while waiters can use their smartphones on the floor.
                    </p>
                </div>

                <div class="rg-faq-item">
                    <h3 class="rg-faq-q">Can we still take manual walk-in and phone orders?</h3>
                    <p class="rg-faq-a">
                        Yes! Restogic includes a built-in Counter POS module. Cashiers can enter walk-in or phone takeaway orders in seconds, select Cash, Card, or UPI payments, and send tickets directly to the kitchen.
                    </p>
                </div>

                <div class="rg-faq-item">
                    <h3 class="rg-faq-q">How does subscription billing work?</h3>
                    <p class="rg-faq-a">
                        We accept credit/debit cards, net banking, and UPI powered by Razorpay. You can start on our free Starter plan and upgrade to Plus or Pro at any time directly from your owner dashboard.
                    </p>
                </div>
            </div>

            <!-- Bottom CTA Banner -->
            <div class="rg-cta-banner">
                <h2>Ready to modernize your restaurant?</h2>
                <p>
                    Join growing cafes, bars, and eateries using Restogic to streamline operations, reduce kitchen mistakes, and increase profits.
                </p>
                <div>
                    <a href="{{ route('onboard') }}" class="rg-btn-white">
                        Partner with Restogic Free →
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="rg-footer">
        <div class="rg-container">
            <div class="rg-footer-inner">
                <div style="display:flex; align-items:center; gap:10px;">
                    <div class="rg-logo-icon" style="width:30px; height:30px; font-size:15px;">R</div>
                    <strong style="color:var(--text-heading); font-size:16px;">
                        {{ \App\Models\Setting::get('app_name', 'Restogic') }}
                    </strong>
                    <span style="font-size:12px; color:var(--text-light);">• Smart Restaurant Operating System</span>
                </div>

                <ul class="rg-footer-links">
                    <li><a href="#features">Features</a></li>
                    <li><a href="#workflow">Workflow</a></li>
                    <li><a href="#pricing">Pricing</a></li>
                    <li><a href="{{ route('login') }}">Staff Login</a></li>
                    <li><a href="{{ route('onboard') }}">Register Restaurant</a></li>
                    <li><a href="mailto:{{ \App\Models\Setting::get('support_email', 'support@restogic.com') }}">Support</a></li>
                </ul>

                <div>
                    © {{ date('Y') }} {{ \App\Models\Setting::get('app_name', 'Restogic') }} Technologies. All rights reserved.
                </div>
            </div>
        </div>
    </footer>

</body>
</html>
