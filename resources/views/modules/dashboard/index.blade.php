<x-layouts.app title="Dashboard | BigFox" header="Dashboard">
    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        @foreach($stats as $label => $value)
            <section class="rounded-lg border border-zinc-200 bg-white p-5 shadow-sm dark:border-zinc-800 dark:bg-zinc-900">
                <p class="text-sm text-zinc-500">{{ Str::headline($label) }}</p>
                <p class="mt-2 text-3xl font-bold">{{ is_numeric($value) ? number_format($value) : $value }}</p>
            </section>
        @endforeach
    </div>
    <section class="mt-6 rounded-lg border border-zinc-200 bg-white p-5 dark:border-zinc-800 dark:bg-zinc-900">
        <h2 class="font-semibold">Active Projects</h2>
        <div class="mt-4 overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead><tr class="text-left text-zinc-500"><th class="p-2">SO</th><th class="p-2">Project</th><th class="p-2">Customer</th><th class="p-2">Health</th></tr></thead>
                <tbody>
                @foreach($projects as $project)
                    <tr><td class="p-2">{{ $project->sales_order_number }}</td><td class="p-2"><a class="font-semibold text-brand-700" href="{{ route('projects.show',$project) }}">{{ $project->title }}</a></td><td class="p-2">{{ $project->customer->name }}</td><td class="p-2">{{ ucfirst($project->health_status) }}</td></tr>
                @endforeach
                </tbody>
            </table>
        </div>
    </section>
</x-layouts.app>
