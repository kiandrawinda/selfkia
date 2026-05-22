<!DOCTYPE html>
<html lang="en" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Self Growth') }} - @yield('title', 'Dashboard')</title>
    <link rel="icon" href="data:image/svg+xml,<svg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 100 100%22><text y=%22.9em%22 font-size=%2290%22>🌸</text></svg>">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="h-full font-body">
    <div class="min-h-screen flex" x-data="{ sidebarOpen: false }">
        
        <!-- Mobile overlay -->
        <div x-show="sidebarOpen" x-transition.opacity 
             class="fixed inset-0 bg-black/20 backdrop-blur-sm z-20 lg:hidden"
             @click="sidebarOpen = false"></div>

        <!-- Sidebar -->
        <aside class="fixed inset-y-0 left-0 z-30 w-64 transform -translate-x-full lg:translate-x-0 lg:static lg:inset-0 transition-transform duration-300 ease-in-out"
               :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'">
            <div class="h-full bg-white/90 backdrop-blur-md border-r border-pink-100 flex flex-col shadow-pink">
                <!-- Logo -->
                <div class="p-6 border-b border-pink-100">
                    <a href="{{ route('dashboard') }}" class="flex items-center gap-3">
                        <span class="text-3xl animate-float inline-block">🌸</span>
                        <div>
                            <h1 class="font-display text-lg text-pink-700 leading-tight">Self Growth</h1>
                            <p class="text-xs text-pink-400 font-accent">Journal & Planner</p>
                        </div>
                    </a>
                </div>

                <!-- User info -->
                <div class="px-4 py-3 bg-gradient-to-r from-pink-50 to-rose-50 mx-3 mt-3 rounded-2xl">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-2xl bg-gradient-rose flex items-center justify-center text-white font-semibold overflow-hidden">
                            @if(auth()->user()->avatar)
                                <img src="{{ auth()->user()->avatar }}" class="w-full h-full object-cover" alt="Avatar">
                            @else
                                {{ substr(auth()->user()->name, 0, 1) }}
                            @endif
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="text-sm font-semibold text-pink-800 truncate">{{ auth()->user()->first_name }}</p>
                            <p class="text-xs text-pink-400 flex items-center gap-1">
                                <span class="streak-flame text-sm">🔥</span>
                                {{ auth()->user()->streak_count }} day streak
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Navigation -->
                <nav class="flex-1 px-3 py-4 space-y-1 overflow-y-auto">
                    <a href="{{ route('dashboard') }}" 
                       class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                        <span class="text-lg">🏠</span>
                        <span>Dashboard</span>
                    </a>
                    <a href="{{ route('todos.index') }}" 
                       class="nav-link {{ request()->routeIs('todos.*') ? 'active' : '' }}">
                        <span class="text-lg">✅</span>
                        <span>Daily To-Do</span>
                    </a>
                    <a href="{{ route('planner.index') }}" 
                       class="nav-link {{ request()->routeIs('planner.*') ? 'active' : '' }}">
                        <span class="text-lg">📅</span>
                        <span>Monthly Planner</span>
                    </a>
                    <a href="{{ route('wishlist.index') }}" 
                       class="nav-link {{ request()->routeIs('wishlist.*') ? 'active' : '' }}">
                        <span class="text-lg">✨</span>
                        <span>Year Wishlist</span>
                    </a>
                    <a href="{{ route('journal.index') }}" 
                       class="nav-link {{ request()->routeIs('journal.*') ? 'active' : '' }}">
                        <span class="text-lg">📓</span>
                        <span>Journal</span>
                    </a>

                    <div class="pt-4 pb-2">
                        <p class="text-xs text-pink-300 px-4 uppercase tracking-wider font-semibold">Account</p>
                    </div>
                    <a href="{{ route('profile.edit') }}" 
                       class="nav-link {{ request()->routeIs('profile.*') ? 'active' : '' }}">
                        <span class="text-lg">👤</span>
                        <span>Profile</span>
                    </a>
                </nav>

                <!-- Logout -->
                <div class="p-3 border-t border-pink-100">
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="w-full nav-link text-gray-500 hover:text-rose-500 hover:bg-rose-50">
                            <span class="text-lg">👋</span>
                            <span>Sign Out</span>
                        </button>
                    </form>
                </div>
            </div>
        </aside>

        <!-- Main content -->
        <div class="flex-1 flex flex-col min-w-0">
            <!-- Top bar -->
            <header class="sticky top-0 z-10 bg-white/80 backdrop-blur-md border-b border-pink-100 px-4 py-3 lg:px-6">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <button @click="sidebarOpen = !sidebarOpen" class="lg:hidden p-2 rounded-xl hover:bg-pink-50 text-pink-500">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                            </svg>
                        </button>
                        <h2 class="font-display text-pink-800 text-lg">@yield('page-title', 'Dashboard')</h2>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="text-sm text-pink-400 hidden sm:block">{{ now()->format('D, d M Y') }}</span>
                        <a href="{{ route('profile.edit') }}" class="w-8 h-8 rounded-xl bg-gradient-rose flex items-center justify-center text-white text-sm font-semibold overflow-hidden">
                            @if(auth()->user()->avatar)
                                <img src="{{ auth()->user()->avatar }}" class="w-full h-full object-cover">
                            @else
                                {{ substr(auth()->user()->name, 0, 1) }}
                            @endif
                        </a>
                    </div>
                </div>
            </header>

            <!-- Flash messages -->
            @if(session('success'))
                <div class="alert-auto-hide mx-4 mt-4 px-4 py-3 bg-pink-50 border border-pink-200 text-pink-700 rounded-2xl flex items-center gap-2 text-sm transition-all duration-300 animate-slide-in">
                    <span>🌸</span>
                    {{ session('success') }}
                </div>
            @endif

            @if($errors->any())
                <div class="mx-4 mt-4 px-4 py-3 bg-rose-50 border border-rose-200 text-rose-700 rounded-2xl text-sm">
                    @foreach($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <!-- Page content -->
            <main class="flex-1 p-4 lg:p-6 overflow-auto">
                @yield('content')
            </main>
        </div>
    </div>

    <!-- Motivation Popup -->
    <div id="motivation-popup" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4">
        <div class="bg-white/95 backdrop-blur-sm rounded-4xl shadow-pink-lg p-8 max-w-sm w-full text-center motivation-popup relative">
            <div class="text-5xl mb-4 animate-float inline-block">🌸</div>
            <p class="font-accent text-2xl text-pink-600 mb-2">Daily Boost</p>
            <p id="popup-quote" class="text-gray-600 font-body text-base leading-relaxed mb-6"></p>
            <button id="close-popup" class="btn-primary w-full">
                Let's Go! ✨
            </button>
        </div>
    </div>

    @stack('scripts')
</body>
</html>