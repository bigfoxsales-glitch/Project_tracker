<x-layouts.app title="Dashboard | BigFox Project Tracking" header="Dashboard">
    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <section class="rounded-lg border border-zinc-200 bg-white p-5 shadow-sm dark:border-zinc-800 dark:bg-zinc-900">
            <p class="text-sm text-zinc-500 dark:text-zinc-400">Active Projects</p>
            <p class="mt-2 text-3xl font-bold text-zinc-950 dark:text-white">0</p>
        </section>

        <section class="rounded-lg border border-zinc-200 bg-white p-5 shadow-sm dark:border-zinc-800 dark:bg-zinc-900">
            <p class="text-sm text-zinc-500 dark:text-zinc-400">Missing Updates</p>
            <p class="mt-2 text-3xl font-bold text-zinc-950 dark:text-white">0</p>
        </section>

        <section class="rounded-lg border border-zinc-200 bg-white p-5 shadow-sm dark:border-zinc-800 dark:bg-zinc-900">
            <p class="text-sm text-zinc-500 dark:text-zinc-400">Pending Expenses</p>
            <p class="mt-2 text-3xl font-bold text-zinc-950 dark:text-white">0</p>
        </section>

        <section class="rounded-lg border border-zinc-200 bg-white p-5 shadow-sm dark:border-zinc-800 dark:bg-zinc-900">
            <p class="text-sm text-zinc-500 dark:text-zinc-400">Budget Alerts</p>
            <p class="mt-2 text-3xl font-bold text-zinc-950 dark:text-white">0</p>
        </section>
    </div>

    <section class="mt-6 rounded-lg border border-zinc-200 bg-white p-6 shadow-sm dark:border-zinc-800 dark:bg-zinc-900">
        <h2 class="text-lg font-semibold text-zinc-950 dark:text-white">Foundation Ready</h2>
        <p class="mt-2 max-w-3xl text-sm leading-6 text-zinc-600 dark:text-zinc-300">
            Batch 1 has the Laravel foundation, authentication routes, Blade layouts, Tailwind, Alpine, Vite, and database-ready configuration. Batch 2 will add migrations, roles, permissions, seeders, factories, and demo users.
        </p>
    </section>
</x-layouts.app>
