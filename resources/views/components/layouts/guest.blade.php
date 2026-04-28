<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" x-data x-init="$store.ui.init()">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'Login | BigFox Project Tracking' }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <main class="flex min-h-screen items-center justify-center bg-zinc-100 px-4 py-10 dark:bg-zinc-950">
        <section class="w-full max-w-md rounded-lg border border-zinc-200 bg-white p-6 shadow-sm dark:border-zinc-800 dark:bg-zinc-900">
            <div class="mb-6">
                <div class="flex h-12 w-12 items-center justify-center rounded-lg bg-brand-700 text-lg font-bold text-white">
                    BF
                </div>
                <h1 class="mt-4 text-2xl font-bold tracking-tight text-zinc-950 dark:text-white">
                    BigFox Project Tracking
                </h1>
                <p class="mt-1 text-sm text-zinc-500 dark:text-zinc-400">
                    Sign in to manage project updates, expenses, and live dashboards.
                </p>
            </div>

            {{ $slot }}
        </section>
    </main>
</body>
</html>
