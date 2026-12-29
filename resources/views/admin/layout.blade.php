<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <title>@yield('title', 'Administration') — Portfolio</title>

    <script>
        (function () {
            const theme = localStorage.getItem('theme');
            if (theme === 'dark' || (!theme && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
                document.documentElement.classList.add('dark');
            }
        })();
    </script>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        body { font-family: 'Space Grotesk', sans-serif; }
    </style>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50 dark:bg-gray-950 text-gray-900 dark:text-gray-100 antialiased min-h-screen">
    @php
        $projectsCount = \App\Models\Project::count();
        $skillsCount = \App\Models\Skill::count();
        $journeysCount = \App\Models\Journey::count();
        $isProjects = request()->routeIs('admin.projects.*');
        $isSkills = request()->routeIs('admin.skills.*');
        $isJourneys = request()->routeIs('admin.journeys.*');
    @endphp

    <div class="min-h-screen flex">
        {{-- Overlay mobile --}}
        <div id="sidebar-backdrop" class="fixed inset-0 bg-gray-950/60 backdrop-blur-xs z-30 hidden lg:hidden" onclick="toggleSidebar(false)"></div>

        {{-- Sidebar --}}
        <aside id="admin-sidebar" class="fixed lg:sticky top-0 left-0 z-40 h-screen w-64 shrink-0 -translate-x-full lg:translate-x-0 transition-transform duration-200 bg-white dark:bg-gray-900 border-r border-gray-200/80 dark:border-gray-800 flex flex-col">
            {{-- Brand --}}
            <div class="h-16 px-5 flex items-center justify-between border-b border-gray-100 dark:border-gray-800">
                <a href="{{ route('admin.projects.index') }}" class="flex items-center gap-3">
                    <div class="w-9 h-9 rounded-xl bg-gray-900 dark:bg-blue-600 text-white flex items-center justify-center font-bold text-sm shadow-sm">
                        P
                    </div>
                    <div>
                        <div class="text-sm font-bold leading-tight text-gray-900 dark:text-white">Cheick DAO</div>
                        <div class="flex items-center gap-1.5 text-[11px] text-gray-500 dark:text-gray-400">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                            Admin local
                        </div>
                    </div>
                </a>
                <button type="button" onclick="toggleSidebar(false)" class="lg:hidden p-1.5 rounded-lg text-gray-400 hover:text-gray-600 dark:hover:text-gray-200" aria-label="Fermer le menu">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            {{-- Navigation --}}
            <nav class="flex-1 px-3 py-5 space-y-1 overflow-y-auto">
                <p class="px-3 mb-2 text-[11px] font-semibold uppercase tracking-wider text-gray-400 dark:text-gray-500">Ressources</p>

                <a href="{{ route('admin.projects.index') }}"
                   class="group flex items-center justify-between px-3 py-2.5 rounded-xl text-sm font-medium transition-colors {{ $isProjects ? 'bg-blue-50 dark:bg-blue-950/60 text-blue-700 dark:text-blue-400' : 'text-gray-600 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-800/70 hover:text-gray-900 dark:hover:text-white' }}">
                    <span class="flex items-center gap-3">
                        <svg class="w-5 h-5 {{ $isProjects ? 'text-blue-600 dark:text-blue-400' : 'text-gray-400 group-hover:text-gray-600 dark:group-hover:text-gray-300' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
                        </svg>
                        Projets
                    </span>
                    <span class="px-2 py-0.5 text-xs font-semibold rounded-full {{ $isProjects ? 'bg-blue-100 dark:bg-blue-900/70 text-blue-700 dark:text-blue-300' : 'bg-gray-100 dark:bg-gray-800 text-gray-600 dark:text-gray-400' }}">
                        {{ $projectsCount }}
                    </span>
                </a>

                <a href="{{ route('admin.skills.index') }}"
                   class="group flex items-center justify-between px-3 py-2.5 rounded-xl text-sm font-medium transition-colors {{ $isSkills ? 'bg-blue-50 dark:bg-blue-950/60 text-blue-700 dark:text-blue-400' : 'text-gray-600 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-800/70 hover:text-gray-900 dark:hover:text-white' }}">
                    <span class="flex items-center gap-3">
                        <svg class="w-5 h-5 {{ $isSkills ? 'text-blue-600 dark:text-blue-400' : 'text-gray-400 group-hover:text-gray-600 dark:group-hover:text-gray-300' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                        </svg>
                        Compétences
                    </span>
                    <span class="px-2 py-0.5 text-xs font-semibold rounded-full {{ $isSkills ? 'bg-blue-100 dark:bg-blue-900/70 text-blue-700 dark:text-blue-300' : 'bg-gray-100 dark:bg-gray-800 text-gray-600 dark:text-gray-400' }}">
                        {{ $skillsCount }}
                    </span>
                </a>

                <a href="{{ route('admin.journeys.index') }}"
                   class="group flex items-center justify-between px-3 py-2.5 rounded-xl text-sm font-medium transition-colors {{ $isJourneys ? 'bg-blue-50 dark:bg-blue-950/60 text-blue-700 dark:text-blue-400' : 'text-gray-600 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-800/70 hover:text-gray-900 dark:hover:text-white' }}">
                    <span class="flex items-center gap-3">
                        <svg class="w-5 h-5 {{ $isJourneys ? 'text-blue-600 dark:text-blue-400' : 'text-gray-400 group-hover:text-gray-600 dark:group-hover:text-gray-300' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                        </svg>
                        Parcours
                    </span>
                    <span class="px-2 py-0.5 text-xs font-semibold rounded-full {{ $isJourneys ? 'bg-blue-100 dark:bg-blue-900/70 text-blue-700 dark:text-blue-300' : 'bg-gray-100 dark:bg-gray-800 text-gray-600 dark:text-gray-400' }}">
                        {{ $journeysCount }}
                    </span>
                </a>
            </nav>

            {{-- Footer actions --}}
            <div class="p-3 border-t border-gray-100 dark:border-gray-800 space-y-1">
                <button type="button" onclick="toggleTheme()" class="w-full flex items-center justify-between px-3 py-2 rounded-xl text-sm font-medium text-gray-600 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-800/70 hover:text-gray-900 dark:hover:text-white transition-colors">
                    <span class="flex items-center gap-3">
                        <svg class="w-4 h-4 hidden dark:block text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                        <svg class="w-4 h-4 block dark:hidden text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/></svg>
                        <span class="dark:hidden">Mode sombre</span>
                        <span class="hidden dark:inline">Mode clair</span>
                    </span>
                </button>

                <a href="/" target="_blank" rel="noopener noreferrer" class="flex items-center justify-between px-3 py-2 rounded-xl text-sm font-medium text-gray-600 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-800/70 hover:text-gray-900 dark:hover:text-white transition-colors">
                    <span class="flex items-center gap-3">
                        <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                        Voir le portfolio
                    </span>
                </a>
            </div>
        </aside>

        {{-- Main container --}}
        <div class="flex-1 flex flex-col min-w-0">
            {{-- Topbar --}}
            <header class="sticky top-0 z-20 h-16 bg-white/80 dark:bg-gray-900/80 backdrop-blur-md border-b border-gray-200/80 dark:border-gray-800 px-4 sm:px-8 flex items-center justify-between gap-4">
                <div class="flex items-center gap-3 min-w-0">
                    <button type="button" onclick="toggleSidebar(true)" class="lg:hidden p-2 -ml-2 rounded-lg text-gray-500 hover:bg-gray-100 dark:hover:bg-gray-800" aria-label="Ouvrir le menu">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                    </button>
                    <h1 class="text-lg font-bold text-gray-900 dark:text-white truncate">@yield('header', 'Administration')</h1>
                </div>
                <div class="flex items-center gap-3 shrink-0">
                    @yield('header_actions')
                </div>
            </header>

            {{-- Content --}}
            <main class="flex-1 max-w-6xl w-full mx-auto px-4 sm:px-8 py-8">
                @if(session('success'))
                    <div id="flash-success" class="mb-6 px-4 py-3.5 rounded-xl bg-emerald-50 dark:bg-emerald-950/50 border border-emerald-200 dark:border-emerald-800/80 text-emerald-800 dark:text-emerald-300 text-sm font-medium flex items-center justify-between gap-3">
                        <div class="flex items-center gap-2.5">
                            <svg class="w-5 h-5 text-emerald-600 dark:text-emerald-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            <span>{{ session('success') }}</span>
                        </div>
                        <button type="button" onclick="this.parentElement.remove()" class="text-emerald-600/70 hover:text-emerald-800 dark:hover:text-emerald-200" aria-label="Fermer">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                        </button>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>

    <script>
        function toggleSidebar(open) {
            const sidebar = document.getElementById('admin-sidebar');
            const backdrop = document.getElementById('sidebar-backdrop');
            sidebar.classList.toggle('-translate-x-full', !open);
            backdrop.classList.toggle('hidden', !open);
        }

        function toggleTheme() {
            const isDark = document.documentElement.classList.toggle('dark');
            localStorage.setItem('theme', isDark ? 'dark' : 'light');
        }
    </script>
</body>
</html>
