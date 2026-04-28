<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" x-data x-init="$store.ui.init()">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'BigFox Project Tracking' }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <div class="min-h-screen bg-zinc-50 dark:bg-zinc-950">
        <aside
            class="fixed inset-y-0 left-0 z-40 w-72 -translate-x-full border-r border-zinc-200 bg-white transition duration-200 lg:translate-x-0 dark:border-zinc-800 dark:bg-zinc-900"
            :class="{ 'translate-x-0': $store.ui.sidebarOpen }"
        >
            <div class="flex h-16 items-center border-b border-zinc-200 px-5 dark:border-zinc-800">
                <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-brand-700 font-bold text-white">BF</div>
                <div class="ml-3">
                    <div class="text-sm font-bold text-zinc-950 dark:text-white">BigFox</div>
                    <div class="text-xs text-zinc-500 dark:text-zinc-400">Control Center</div>
                </div>
            </div>

            <nav class="space-y-1 px-3 py-4">
                <a href="{{ route('dashboard') }}" class="block rounded-lg bg-brand-50 px-3 py-2 text-sm font-semibold text-brand-800 dark:bg-brand-900/40 dark:text-brand-100">
                    Dashboard
                </a>
                <div class="rounded-lg px-3 py-2 text-sm text-zinc-500 dark:text-zinc-400">Projects</div>
                <div class="rounded-lg px-3 py-2 text-sm text-zinc-500 dark:text-zinc-400">Daily Updates</div>
                <div class="rounded-lg px-3 py-2 text-sm text-zinc-500 dark:text-zinc-400">Expenses</div>
            </nav>
        </aside>

        <div class="lg:pl-72">
            <header class="sticky top-0 z-30 flex h-16 items-center justify-between border-b border-zinc-200 bg-white/90 px-4 backdrop-blur dark:border-zinc-800 dark:bg-zinc-950/90 sm:px-6">
                <div class="flex items-center gap-3">
                    <button type="button" class="rounded-lg border border-zinc-300 px-3 py-2 text-sm lg:hidden dark:border-zinc-700" @click="$store.ui.toggleSidebar()">
                        Menu
                    </button>
                    <div>
                        <div class="text-sm font-semibold text-zinc-950 dark:text-white">{{ $header ?? 'Dashboard' }}</div>
                        <div class="text-xs text-zinc-500 dark:text-zinc-400">Project Tracking & Expense Control</div>
                    </div>
                </div>

                <div class="flex items-center gap-2">
                    <button type="button" class="btn-secondary" @click="$store.ui.toggleDark()">Theme</button>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="btn-primary">Logout</button>
                    </form>
                </div>
            </header>

            <main class="mx-auto w-full max-w-7xl px-4 py-6 sm:px-6 lg:px-8">
                @include('partials.flash')
                {{ $slot }}
            </main>
        </div>
    </div>
</body>
</html>
