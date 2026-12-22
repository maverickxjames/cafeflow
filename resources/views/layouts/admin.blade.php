<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    <title>{{ $title ?? 'Super Admin' }} | {{ \App\Models\Setting::get('app_name', 'Restogic') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
    
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }
        /* Custom scrollbar */
        ::-webkit-scrollbar {
            width: 6px;
            height: 6px;
        }
        ::-webkit-scrollbar-track {
            background: #070a13;
        }
        ::-webkit-scrollbar-thumb {
            background: rgba(255, 255, 255, 0.1);
            border-radius: 3px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: rgba(255, 255, 255, 0.2);
        }
    </style>
</head>
<body class="bg-[#070a13] text-gray-100 antialiased min-h-screen flex" x-data="{ mobileSidebarOpen: false }">

    <!-- Desktop Sidebar -->
    <aside class="hidden md:flex flex-col w-64 bg-[#090d16] border-r border-gray-800 flex-shrink-0">
        <div class="h-16 flex items-center px-6 border-b border-gray-800 gap-3">
            @if($logo = \App\Models\Setting::get('app_logo'))
                <img src="{{ asset('storage/' . $logo) }}" alt="Logo" class="h-8 w-auto object-contain">
            @else
                <div class="h-8 w-8 rounded-lg bg-gradient-to-tr from-indigo-500 to-purple-600 flex items-center justify-center font-bold text-white text-sm">
                    R
                </div>
            @endif
            <span class="text-lg font-bold bg-gradient-to-r from-white to-gray-400 bg-clip-text text-transparent">
                {{ \App\Models\Setting::get('app_name', 'Restogic') }}
            </span>
            <span class="px-2 py-0.5 text-[10px] font-semibold text-indigo-400 bg-indigo-500/10 rounded-full border border-indigo-500/20">
                Admin
            </span>
        </div>

        <nav class="flex-1 px-4 py-6 space-y-7 overflow-y-auto">
            <!-- Restaurant Management -->
            <div>
                <div class="text-xs font-semibold text-gray-500 uppercase tracking-wider px-3 mb-3">Restaurant Management</div>
                <div class="space-y-1">
                    <a href="{{ route('admin.dashboard') }}" class="group flex items-center px-3 py-2 text-sm font-medium rounded-xl transition-all duration-200 {{ request()->routeIs('admin.dashboard') ? 'bg-indigo-500/10 text-white border-l-4 border-indigo-500' : 'text-gray-400 hover:text-white hover:bg-white/5' }}">
                        <svg class="mr-3 h-5 w-5 {{ request()->routeIs('admin.dashboard') ? 'text-indigo-400' : 'text-gray-400 group-hover:text-white' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z" />
                        </svg>
                        Dashboard
                    </a>
                    <a href="{{ route('admin.restaurants') }}" class="group flex items-center px-3 py-2 text-sm font-medium rounded-xl transition-all duration-200 {{ request()->routeIs('admin.restaurants') ? 'bg-indigo-500/10 text-white border-l-4 border-indigo-500' : 'text-gray-400 hover:text-white hover:bg-white/5' }}">
                        <svg class="mr-3 h-5 w-5 {{ request()->routeIs('admin.restaurants') ? 'text-indigo-400' : 'text-gray-400 group-hover:text-white' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                        </svg>
                        Restaurants
                    </a>
                </div>
            </div>

            <!-- Users & Access -->
            <div>
                <div class="text-xs font-semibold text-gray-500 uppercase tracking-wider px-3 mb-3">Users & Access</div>
                <div class="space-y-1">
                    <a href="{{ route('admin.users') }}" class="group flex items-center px-3 py-2 text-sm font-medium rounded-xl transition-all duration-200 {{ request()->routeIs('admin.users') ? 'bg-indigo-500/10 text-white border-l-4 border-indigo-500' : 'text-gray-400 hover:text-white hover:bg-white/5' }}">
                        <svg class="mr-3 h-5 w-5 {{ request()->routeIs('admin.users') ? 'text-indigo-400' : 'text-gray-400 group-hover:text-white' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                        Staff & Users
                    </a>
                    <a href="{{ route('admin.customers') }}" class="group flex items-center px-3 py-2 text-sm font-medium rounded-xl transition-all duration-200 {{ request()->routeIs('admin.customers') ? 'bg-indigo-500/10 text-white border-l-4 border-indigo-500' : 'text-gray-400 hover:text-white hover:bg-white/5' }}">
                        <svg class="mr-3 h-5 w-5 {{ request()->routeIs('admin.customers') ? 'text-indigo-400' : 'text-gray-400 group-hover:text-white' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                        </svg>
                        Customers
                    </a>
                </div>
            </div>

            <!-- Orders & Payments -->
            <div>
                <div class="text-xs font-semibold text-gray-500 uppercase tracking-wider px-3 mb-3">Orders & Payments</div>
                <div class="space-y-1">
                    <a href="{{ route('admin.orders') }}" class="group flex items-center px-3 py-2 text-sm font-medium rounded-xl transition-all duration-200 {{ request()->routeIs('admin.orders') ? 'bg-indigo-500/10 text-white border-l-4 border-indigo-500' : 'text-gray-400 hover:text-white hover:bg-white/5' }}">
                        <svg class="mr-3 h-5 w-5 {{ request()->routeIs('admin.orders') ? 'text-indigo-400' : 'text-gray-400 group-hover:text-white' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                        </svg>
                        All Orders
                    </a>
                    <a href="{{ route('admin.payments') }}" class="group flex items-center px-3 py-2 text-sm font-medium rounded-xl transition-all duration-200 {{ request()->routeIs('admin.payments') ? 'bg-indigo-500/10 text-white border-l-4 border-indigo-500' : 'text-gray-400 hover:text-white hover:bg-white/5' }}">
                        <svg class="mr-3 h-5 w-5 {{ request()->routeIs('admin.payments') ? 'text-indigo-400' : 'text-gray-400 group-hover:text-white' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        Payments
                    </a>
                    <a href="{{ route('admin.revenue') }}" class="group flex items-center px-3 py-2 text-sm font-medium rounded-xl transition-all duration-200 {{ request()->routeIs('admin.revenue') ? 'bg-indigo-500/10 text-white border-l-4 border-indigo-500' : 'text-gray-400 hover:text-white hover:bg-white/5' }}">
                        <svg class="mr-3 h-5 w-5 {{ request()->routeIs('admin.revenue') ? 'text-indigo-400' : 'text-gray-400 group-hover:text-white' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                        </svg>
                        Revenue & Expenses
                    </a>
                </div>
            </div>

            <!-- SaaS Management -->
            <div>
                <div class="text-xs font-semibold text-gray-500 uppercase tracking-wider px-3 mb-3">SaaS Management</div>
                <div class="space-y-1">
                    <a href="{{ route('admin.plans') }}" class="group flex items-center px-3 py-2 text-sm font-medium rounded-xl transition-all duration-200 {{ request()->routeIs('admin.plans') ? 'bg-indigo-500/10 text-white border-l-4 border-indigo-500' : 'text-gray-400 hover:text-white hover:bg-white/5' }}">
                        <svg class="mr-3 h-5 w-5 {{ request()->routeIs('admin.plans') ? 'text-indigo-400' : 'text-gray-400 group-hover:text-white' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z" />
                        </svg>
                        Subscription Plans
                    </a>
                    <a href="{{ route('admin.features') }}" class="group flex items-center px-3 py-2 text-sm font-medium rounded-xl transition-all duration-200 {{ request()->routeIs('admin.features') ? 'bg-indigo-500/10 text-white border-l-4 border-indigo-500' : 'text-gray-400 hover:text-white hover:bg-white/5' }}">
                        <svg class="mr-3 h-5 w-5 {{ request()->routeIs('admin.features') ? 'text-indigo-400' : 'text-gray-400 group-hover:text-white' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                        </svg>
                        System Features
                    </a>
                </div>
            </div>

            <!-- System settings -->
            <div>
                <div class="text-xs font-semibold text-gray-500 uppercase tracking-wider px-3 mb-3">System Settings</div>
                <div class="space-y-1">
                    <a href="{{ route('admin.settings') }}" class="group flex items-center px-3 py-2 text-sm font-medium rounded-xl transition-all duration-200 {{ request()->routeIs('admin.settings') ? 'bg-indigo-500/10 text-white border-l-4 border-indigo-500' : 'text-gray-400 hover:text-white hover:bg-white/5' }}">
                        <svg class="mr-3 h-5 w-5 {{ request()->routeIs('admin.settings') ? 'text-indigo-400' : 'text-gray-400 group-hover:text-white' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4" />
                        </svg>
                        Global Settings
                    </a>
                </div>
            </div>
        </nav>

        <div class="p-4 border-t border-gray-800 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <div class="h-9 w-9 rounded-full bg-indigo-600 flex items-center justify-center font-bold text-sm text-white">
                    {{ substr(auth()->user()->name, 0, 1) }}
                </div>
                <div class="overflow-hidden">
                    <div class="text-xs font-semibold text-white truncate">{{ auth()->user()->name }}</div>
                    <div class="text-[10px] text-gray-400 truncate">{{ auth()->user()->email }}</div>
                </div>
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="text-gray-400 hover:text-rose-500 transition-colors p-1" title="Sign Out">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                    </svg>
                </button>
            </form>
        </div>
    </aside>

    <!-- Mobile Navigation Drawer -->
    <div x-show="mobileSidebarOpen" class="fixed inset-0 z-40 md:hidden" style="display: none;">
        <!-- Backdrop -->
        <div class="fixed inset-0 bg-black/60 backdrop-blur-sm" @click="mobileSidebarOpen = false"></div>

        <div class="fixed inset-y-0 left-0 w-64 bg-[#090d16] flex flex-col z-50">
            <div class="h-16 flex items-center justify-between px-6 border-b border-gray-800">
                <span class="text-lg font-bold text-white">{{ \App\Models\Setting::get('app_name', 'Restogic') }}</span>
                <button @click="mobileSidebarOpen = false" class="text-gray-400 hover:text-white p-1">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <!-- Copied links for mobile -->
            <nav class="flex-1 px-4 py-6 space-y-7 overflow-y-auto">
                <div class="space-y-1">
                    <a href="{{ route('admin.dashboard') }}" class="group flex items-center px-3 py-2 text-sm font-medium rounded-xl {{ request()->routeIs('admin.dashboard') ? 'bg-indigo-500/10 text-white' : 'text-gray-400 hover:text-white' }}">Dashboard</a>
                    <a href="{{ route('admin.restaurants') }}" class="group flex items-center px-3 py-2 text-sm font-medium rounded-xl {{ request()->routeIs('admin.restaurants') ? 'bg-indigo-500/10 text-white' : 'text-gray-400 hover:text-white' }}">Restaurants</a>
                    <a href="{{ route('admin.users') }}" class="group flex items-center px-3 py-2 text-sm font-medium rounded-xl {{ request()->routeIs('admin.users') ? 'bg-indigo-500/10 text-white' : 'text-gray-400 hover:text-white' }}">Staff & Users</a>
                    <a href="{{ route('admin.customers') }}" class="group flex items-center px-3 py-2 text-sm font-medium rounded-xl {{ request()->routeIs('admin.customers') ? 'bg-indigo-500/10 text-white' : 'text-gray-400 hover:text-white' }}">Customers</a>
                    <a href="{{ route('admin.orders') }}" class="group flex items-center px-3 py-2 text-sm font-medium rounded-xl {{ request()->routeIs('admin.orders') ? 'bg-indigo-500/10 text-white' : 'text-gray-400 hover:text-white' }}">All Orders</a>
                    <a href="{{ route('admin.payments') }}" class="group flex items-center px-3 py-2 text-sm font-medium rounded-xl {{ request()->routeIs('admin.payments') ? 'bg-indigo-500/10 text-white' : 'text-gray-400 hover:text-white' }}">Payments</a>
                    <a href="{{ route('admin.revenue') }}" class="group flex items-center px-3 py-2 text-sm font-medium rounded-xl {{ request()->routeIs('admin.revenue') ? 'bg-indigo-500/10 text-white' : 'text-gray-400 hover:text-white' }}">Revenue & Expenses</a>
                    <a href="{{ route('admin.plans') }}" class="group flex items-center px-3 py-2 text-sm font-medium rounded-xl {{ request()->routeIs('admin.plans') ? 'bg-indigo-500/10 text-white' : 'text-gray-400 hover:text-white' }}">Subscription Plans</a>
                    <a href="{{ route('admin.features') }}" class="group flex items-center px-3 py-2 text-sm font-medium rounded-xl {{ request()->routeIs('admin.features') ? 'bg-indigo-500/10 text-white' : 'text-gray-400 hover:text-white' }}">System Features</a>
                    <a href="{{ route('admin.settings') }}" class="group flex items-center px-3 py-2 text-sm font-medium rounded-xl {{ request()->routeIs('admin.settings') ? 'bg-indigo-500/10 text-white' : 'text-gray-400 hover:text-white' }}">Global Settings</a>
                </div>
            </nav>
        </div>
    </div>

    <!-- Main Content Area -->
    <div class="flex-1 flex flex-col min-w-0 overflow-hidden">
        <!-- Top Navbar -->
        <header class="h-16 bg-[#090d16]/80 backdrop-blur-md border-b border-gray-800 flex items-center justify-between px-6 z-10">
            <div class="flex items-center gap-4">
                <button @click="mobileSidebarOpen = true" class="md:hidden text-gray-400 hover:text-white p-1">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </button>
                <h1 class="text-lg font-semibold text-white">
                    @yield('page-title', 'Super Admin')
                </h1>
            </div>

            <div class="flex items-center gap-4">
                <!-- Environment Info -->
                <span class="hidden sm:inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-emerald-500/10 text-emerald-400 border border-emerald-500/20">
                    Live Environment
                </span>
            </div>
        </header>

        <!-- Page Content -->
        <main class="flex-1 overflow-y-auto p-6 md:p-8 space-y-6">
            {{ $slot ?? '' }}
            @yield('content')
        </main>
    </div>

    @livewireScripts
</body>
</html>
