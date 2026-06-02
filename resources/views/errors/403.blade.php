<x-layouts.guest title="Forbidden">
    <section class="flex flex-1 items-center justify-center px-4 py-24">
        <div class="glass-card max-w-md text-center">
            <p class="text-6xl font-bold gradient-text">403</p>
            <h1 class="mt-4 text-xl font-semibold">Access Denied</h1>
            <p class="mt-2 text-sm text-gray-500">You do not have permission to access this resource.</p>
            <a href="{{ auth()->check() ? route('dashboard') : route('home') }}" class="btn-primary mt-8 inline-flex">Go Back</a>
        </div>
    </section>
</x-layouts.guest>
