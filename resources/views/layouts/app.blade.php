<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'NetRent Hub — Оренда мережевого обладнання')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen flex flex-col bg-slate-50 text-slate-800 antialiased">

    <header class="bg-slate-900 text-white shadow-md sticky top-0 z-30">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">

                <a href="{{ route('home') }}" class="flex items-center gap-2 font-bold text-xl tracking-tight text-white">
                    <span class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-sky-500 text-slate-950 font-extrabold">N</span>
                    <span>NetRent <span class="text-sky-400">Hub</span></span>
                </a>

                <nav class="hidden md:flex items-center gap-6 text-sm font-medium">
                    <a href="{{ route('home') }}"
                       class="{{ request()->routeIs('home') ? 'text-sky-400' : 'text-slate-300 hover:text-white' }} transition">
                        Головна
                    </a>
                    <a href="{{ route('equipment.index') }}"
                       class="{{ request()->routeIs('equipment.*') ? 'text-sky-400' : 'text-slate-300 hover:text-white' }} transition">
                        Каталог обладнання
                    </a>

                    @auth
                        <a href="{{ route('profile.index') }}"
                           class="{{ request()->routeIs('profile.*') ? 'text-sky-400' : 'text-slate-300 hover:text-white' }} transition">
                            Особистий кабінет
                        </a>

                        @if(auth()->user()->isAdmin())
                            <a href="{{ route('admin.dashboard') }}"
                               class="{{ request()->routeIs('admin.*') ? 'text-amber-300' : 'text-amber-400 hover:text-amber-300' }} transition">
                                Адмінпанель
                            </a>
                        @endif

                        <form method="POST" action="{{ route('logout') }}" class="inline">
                            @csrf
                            <button type="submit"
                                    class="ml-2 px-3 py-1.5 rounded-lg bg-slate-800 hover:bg-slate-700 text-slate-200 border border-slate-700 transition cursor-pointer">
                                Вийти ({{ auth()->user()->name }})
                            </button>
                        </form>
                    @else
                        <div class="flex items-center gap-3 ml-2">
                            <a href="{{ route('login') }}"
                               class="px-3 py-1.5 rounded-lg text-slate-200 hover:text-white hover:bg-slate-800 transition">
                                Вхід
                            </a>
                            <a href="{{ route('register') }}"
                               class="px-4 py-1.5 rounded-lg bg-sky-500 hover:bg-sky-400 text-slate-950 font-semibold transition">
                                Реєстрація
                            </a>
                        </div>
                    @endauth
                </nav>

                <button id="mobile-menu-btn" type="button"
                        class="md:hidden inline-flex items-center justify-center p-2 rounded-lg text-slate-300 hover:text-white hover:bg-slate-800 focus:outline-none"
                        aria-label="Відкрити меню">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>
            </div>
        </div>

        <div id="mobile-menu" class="hidden md:hidden bg-slate-800 border-t border-slate-700 px-4 py-3 space-y-2 text-sm">
            <a href="{{ route('home') }}" class="block py-2 text-slate-200 hover:text-sky-400">Головна</a>
            <a href="{{ route('equipment.index') }}" class="block py-2 text-slate-200 hover:text-sky-400">Каталог обладнання</a>
            @auth
                <a href="{{ route('profile.index') }}" class="block py-2 text-slate-200 hover:text-sky-400">Особистий кабінет</a>
                @if(auth()->user()->isAdmin())
                    <a href="{{ route('admin.dashboard') }}" class="block py-2 text-amber-400">Адмінпанель</a>
                @endif
                <form method="POST" action="{{ route('logout') }}" class="pt-2 border-t border-slate-700">
                    @csrf
                    <button type="submit" class="w-full text-left py-2 text-rose-400">Вийти</button>
                </form>
            @else
                <div class="pt-2 border-t border-slate-700 flex gap-3">
                    <a href="{{ route('login') }}" class="flex-1 text-center py-2 rounded-lg bg-slate-700 text-white">Вхід</a>
                    <a href="{{ route('register') }}" class="flex-1 text-center py-2 rounded-lg bg-sky-500 text-slate-950 font-semibold">Реєстрація</a>
                </div>
            @endauth
        </div>
    </header>

    <div class="max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 mt-4">
        @if(session('success'))
            <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm flex justify-between items-center">
                <span>{{ session('success') }}</span>
            </div>
        @endif

        @if(session('error'))
            <div class="p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-sm flex justify-between items-center">
                <span>{{ session('error') }}</span>
            </div>
        @endif
    </div>

    <main class="flex-1 max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-8">
        @yield('content')
    </main>

    <footer class="bg-slate-900 text-slate-400 text-sm mt-auto border-t border-slate-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 flex flex-col sm:flex-row justify-between items-center gap-3">
            <p>&copy; {{ date('Y') }} NetRent Hub — Система надання та бронювання мережевого обладнання.</p>
            <p class="text-xs text-slate-500">Laravel + Blade + Tailwind CSS + MySQL</p>
        </div>
    </footer>

</body>
</html>