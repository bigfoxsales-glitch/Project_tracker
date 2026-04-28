<x-layouts.guest title="Login | BigFox Project Tracking">
    @include('partials.flash')

    <form method="POST" action="{{ route('login.store') }}" class="space-y-4">
        @csrf

        <div>
            <label for="email" class="form-label">Email address</label>
            <input
                id="email"
                name="email"
                type="email"
                value="{{ old('email') }}"
                autocomplete="email"
                required
                autofocus
                class="form-control"
            >
            @error('email')
                <p class="mt-1 text-sm text-red-600 dark:text-red-300">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="password" class="form-label">Password</label>
            <input
                id="password"
                name="password"
                type="password"
                autocomplete="current-password"
                required
                class="form-control"
            >
            @error('password')
                <p class="mt-1 text-sm text-red-600 dark:text-red-300">{{ $message }}</p>
            @enderror
        </div>

        <label class="flex items-center gap-2 text-sm text-zinc-600 dark:text-zinc-300">
            <input type="checkbox" name="remember" value="1" class="rounded border-zinc-300 text-brand-700 focus:ring-brand-600">
            Remember this device
        </label>

        <button type="submit" class="btn-primary w-full">
            Sign in
        </button>
    </form>
</x-layouts.guest>
