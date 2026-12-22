<?php

namespace App\Providers\Filament;

use App\Http\Middleware\SetFilamentRestaurant;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Pages\Dashboard;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\Widgets\AccountWidget;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;

class AdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->default()
            ->id('admin')
            ->path('admin')
            ->login()
            ->brandName(\App\Models\Setting::get('app_name', 'Restogic'))
            ->brandLogo(fn () => (\App\Models\Setting::get('app_logo') ? asset('storage/' . \App\Models\Setting::get('app_logo')) : null))
            ->darkMode(true) // Enable dark mode toggle (not forced)
            ->colors([
                'primary' => Color::Indigo,
                'danger' => Color::Rose,
                'info' => Color::Sky,
                'success' => Color::Emerald,
                'warning' => Color::Amber,
                'gray' => Color::Slate,
            ])
            ->font('Plus Jakarta Sans')
            ->sidebarCollapsibleOnDesktop()
            ->navigationGroups([
                'Restaurant Management',
                'Users & Access',
                'Orders & Payments',
                'SaaS Management',
                'System',
            ])
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\\Filament\\Resources')
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\\Filament\\Pages')
            ->pages([
                Dashboard::class,
            ])
            ->discoverWidgets(in: app_path('Filament/Widgets'), for: 'App\\Filament\\Widgets')
            ->widgets([
                AccountWidget::class,
            ])
            ->middleware([
                EncryptCookies::class,
                AddQueuedCookiesToResponse::class,
                StartSession::class,
                AuthenticateSession::class,
                ShareErrorsFromSession::class,
                VerifyCsrfToken::class,
                SubstituteBindings::class,
                DisableBladeIconComponents::class,
                DispatchServingFilamentEvent::class,
            ])
            ->authMiddleware([
                Authenticate::class,
            ]);
    }

    public function boot(): void
    {
        \Filament\Support\Facades\FilamentView::registerRenderHook(
            'panels::head.end',
            fn (): \Illuminate\Support\HtmlString => new \Illuminate\Support\HtmlString('
                <style>
                    /* World-Class SaaS Design System Override - Deep Navy Slate Theme */
                    :root, html, body, .dark {
                        /* Deep Dark SaaS Palette */
                        --gray-50: 250 250 250;
                        --gray-100: 244 244 245;
                        --gray-200: 228 228 231;
                        --gray-300: 148 163 184; /* slate-400 */
                        --gray-400: 100 116 139; /* slate-500 */
                        --gray-500: 71 85 105;   /* slate-600 */
                        --gray-600: 51 65 85;    /* slate-700 */
                        --gray-700: 30 41 59;    /* slate-800 */
                        --gray-800: 15 23 42;    /* slate-900 */
                        --gray-900: 9 15 26;     /* slate-950/deep navy */
                        --gray-950: 5 8 16;      /* pitch dark navy */

                        /* Primary Brand Accent - Electric Purple/Indigo */
                        --primary-50: 245 243 255;
                        --primary-100: 237 233 254;
                        --primary-200: 221 214 254;
                        --primary-300: 196 181 253;
                        --primary-400: 167 139 250;
                        --primary-500: 99 102 241;   /* Indigo-500 */
                        --primary-600: 124 58 237;   /* Violet-600 */
                        --primary-700: 109 40 217;
                        --primary-800: 91 33 182;
                        --primary-900: 76 29 149;
                        --primary-950: 20 10 60;
                    }

                    /* Global Canvas */
                    body {
                        font-family: "Plus Jakarta Sans", sans-serif;
                        text-rendering: optimizeLegibility;
                        -webkit-font-smoothing: antialiased;
                        background-color: #070a13 !important;
                        color: #f1f5f9 !important;
                    }
                    .dark body {
                        background-color: #070a13 !important;
                    }

                    /* Structural layout overrides */
                    .fi-layout, .fi-main {
                        background-color: #070a13 !important;
                    }

                    /* Sticky Top Navbar */
                    .fi-topbar {
                        background-color: rgba(7, 10, 19, 0.75) !important;
                        backdrop-filter: blur(16px) !important;
                        border-bottom: 1px solid rgba(255, 255, 255, 0.05) !important;
                    }

                    /* Premium Collapsible Sidebar */
                    .fi-sidebar {
                        background-color: #090d16 !important;
                        border-right: 1px solid rgba(255, 255, 255, 0.05) !important;
                    }
                    .fi-sidebar-item-button {
                        border-radius: 12px !important;
                        margin: 4px 10px !important;
                        padding: 8px 12px !important;
                        transition: all 0.2s cubic-bezier(0.16, 1, 0.3, 1) !important;
                    }
                    .fi-sidebar-item-button:hover {
                        background-color: rgba(255, 255, 255, 0.03) !important;
                    }
                    .fi-sidebar-item-button-active {
                        background: linear-gradient(90deg, rgba(99, 102, 241, 0.12) 0%, rgba(124, 58, 237, 0.02) 100%) !important;
                        border-left: 3px solid #6366f1 !important;
                        color: #ffffff !important;
                    }

                    /* Cards & Widgets - Glassmorphism Layering */
                    .fi-section, 
                    .fi-wi-widget,
                    .fi-wi-stats-overview-stat-card {
                        background: linear-gradient(180deg, #0e1322 0%, #090d18 100%) !important;
                        border: 1px solid rgba(255, 255, 255, 0.05) !important;
                        border-radius: 18px !important;
                        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3), inset 0 1px 0 rgba(255, 255, 255, 0.05) !important;
                        transition: all 0.25s cubic-bezier(0.16, 1, 0.3, 1) !important;
                    }
                    .fi-section:hover, 
                    .fi-wi-stats-overview-stat-card:hover {
                        transform: translateY(-2px) !important;
                        border-color: rgba(99, 102, 241, 0.3) !important;
                        box-shadow: 0 15px 35px rgba(99, 102, 241, 0.06), inset 0 1px 0 rgba(255, 255, 255, 0.08) !important;
                    }

                    /* Tables: Borderless Framer Style */
                    .fi-ta-ctn {
                        background: #090d18 !important;
                        border-radius: 18px !important;
                        border: 1px solid rgba(255, 255, 255, 0.05) !important;
                        box-shadow: 0 15px 40px rgba(0, 0, 0, 0.4) !important;
                        overflow: hidden !important;
                    }
                    .fi-ta-header {
                        background: #0d1222 !important;
                        border-bottom: 1px solid rgba(255, 255, 255, 0.05) !important;
                    }
                    .fi-ta-row {
                        background-color: transparent !important;
                        transition: background-color 0.2s ease !important;
                    }
                    .fi-ta-row:hover {
                        background-color: rgba(255, 255, 255, 0.02) !important;
                    }
                    .fi-ta-col {
                        border-bottom: 1px solid rgba(255, 255, 255, 0.03) !important;
                    }

                    /* Sleek Forms, Inputs & Floating Labels */
                    input, select, textarea {
                        background-color: rgba(255, 255, 255, 0.015) !important;
                        border: 1px solid rgba(255, 255, 255, 0.08) !important;
                        border-radius: 12px !important;
                        color: #ffffff !important;
                        padding: 10px 14px !important;
                        box-shadow: inset 0 1px 2px rgba(0, 0, 0, 0.6) !important;
                        transition: all 0.2s cubic-bezier(0.16, 1, 0.3, 1) !important;
                    }
                    input:focus, select:focus, textarea:focus {
                        border-color: #6366f1 !important;
                        background-color: rgba(255, 255, 255, 0.035) !important;
                        box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.25), inset 0 1px 2px rgba(0, 0, 0, 0.6) !important;
                    }

                    /* Buttons - Gradient Accent */
                    .fi-btn-color-primary, .fi-ac-btn-color-primary {
                        background: linear-gradient(135deg, #6366f1 0%, #7c3aed 100%) !important;
                        border: 1px solid rgba(255, 255, 255, 0.15) !important;
                        border-radius: 12px !important;
                        box-shadow: 0 4px 15px rgba(99, 102, 241, 0.25), inset 0 1px 0 rgba(255, 255, 255, 0.25) !important;
                        font-weight: 600 !important;
                        transition: all 0.2s cubic-bezier(0.16, 1, 0.3, 1) !important;
                    }
                    .fi-btn-color-primary:hover, .fi-ac-btn-color-primary:hover {
                        transform: translateY(-1px) !important;
                        box-shadow: 0 8px 20px rgba(99, 102, 241, 0.4), inset 0 1px 0 rgba(255, 255, 255, 0.35) !important;
                    }

                    /* Sleek Tabs */
                    .fi-tabs {
                        background-color: rgba(255, 255, 255, 0.02) !important;
                        border-radius: 14px !important;
                        padding: 4px !important;
                        border: 1px solid rgba(255, 255, 255, 0.05) !important;
                    }
                    .fi-tabs-item-active {
                        background-color: rgba(255, 255, 255, 0.05) !important;
                        border-radius: 10px !important;
                        color: #ffffff !important;
                    }

                    /* Elegant Modal Popup Overlays */
                    .fi-modal-window {
                        background: linear-gradient(180deg, #0e1424 0%, #080b14 100%) !important;
                        border: 1px solid rgba(255, 255, 255, 0.08) !important;
                        border-radius: 20px !important;
                        box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.6) !important;
                        backdrop-filter: blur(10px) !important;
                    }
                    .fi-modal-close-btn {
                        background-color: rgba(255, 255, 255, 0.03) !important;
                        border-radius: 50% !important;
                    }

                    /* Modern Badges */
                    .fi-badge {
                        font-weight: 600 !important;
                        letter-spacing: 0.03em !important;
                        text-transform: uppercase !important;
                        font-size: 0.65rem !important;
                        padding: 3px 10px !important;
                        border-radius: 9999px !important;
                        border: 1px solid rgba(255, 255, 255, 0.05) !important;
                    }

                    /* Premium Glassmorphic Login Screen */
                    .fi-simple-layout {
                        background: radial-gradient(circle at center, #13192f 0%, #060913 100%) !important;
                    }
                    .fi-simple-layout .fi-simple-main-ctn {
                        background: rgba(14, 20, 36, 0.75) !important;
                        backdrop-filter: blur(20px) !important;
                        border: 1px solid rgba(255, 255, 255, 0.06) !important;
                        border-radius: 24px !important;
                        box-shadow: 0 20px 50px rgba(0, 0, 0, 0.6) !important;
                        padding: 40px !important;
                    }

                    /* Custom Thin Dark Scrollbars */
                    ::-webkit-scrollbar {
                        width: 8px;
                        height: 8px;
                    }
                    ::-webkit-scrollbar-track {
                        background: #070a13;
                    }
                    ::-webkit-scrollbar-thumb {
                        background: rgba(255, 255, 255, 0.08);
                        border-radius: 4px;
                        border: 2px solid #070a13;
                    }
                    ::-webkit-scrollbar-thumb:hover {
                        background: rgba(255, 255, 255, 0.15);
                    }
                </style>
            ')
        );
    }
}
