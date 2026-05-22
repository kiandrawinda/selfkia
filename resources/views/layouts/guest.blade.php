<!DOCTYPE html>
<html lang="en" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Self Growth Journal - @yield('title')</title>
    <link rel="icon" href="data:image/svg+xml,<svg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 100 100%22><text y=%22.9em%22 font-size=%2290%22>🌸</text></svg>">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="h-full font-body">
    <div class="min-h-screen flex">
        <!-- Left decorative panel -->
        <div class="hidden lg:flex lg:w-1/2 bg-gradient-to-br from-pink-200 via-rose-100 to-pink-300 relative overflow-hidden flex-col items-center justify-center p-12">
            <div class="absolute inset-0 opacity-20">
                <div class="absolute top-10 left-10 text-9xl">🌸</div>
                <div class="absolute top-32 right-16 text-7xl">✨</div>
                <div class="absolute bottom-20 left-16 text-8xl">🌷</div>
                <div class="absolute bottom-10 right-10 text-6xl">💕</div>
                <div class="absolute top-1/2 left-1/4 text-5xl">⭐</div>
            </div>
            <div class="relative text-center">
                <div class="text-7xl mb-6 animate-float inline-block">🌸</div>
                <h1 class="font-display text-4xl text-pink-900 mb-4 leading-tight">
                    Your Personal<br>Growth Journey
                </h1>
                <p class="text-pink-700 text-lg leading-relaxed font-body max-w-md">
                    Track your daily tasks, plan your dreams, and celebrate every step of your beautiful journey. 💕
                </p>
                <div class="mt-8 flex flex-wrap gap-3 justify-center">
                    <span class="badge-pink text-sm px-4 py-2">📓 Daily Journal</span>
                    <span class="badge-rose text-sm px-4 py-2">✅ To-Do Lists</span>
                    <span class="badge-lavender text-sm px-4 py-2">✨ Vision Board</span>
                    <span class="badge-cream text-sm px-4 py-2">📅 Planner</span>
                </div>
            </div>
        </div>

        <!-- Right auth form -->
        <div class="flex-1 flex items-center justify-center p-6 lg:p-12">
            <div class="w-full max-w-md">
                <div class="text-center mb-8 lg:hidden">
                    <span class="text-5xl animate-float inline-block">🌸</span>
                    <h1 class="font-display text-3xl text-pink-700 mt-2">Self Growth</h1>
                </div>
                {{ $slot }}
            </div>
        </div>
    </div>
</body>
</html>