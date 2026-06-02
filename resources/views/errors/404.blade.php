<x-layouts.guest title="Not Found">
    <section class="flex flex-1 items-center justify-center px-4 py-24">
        <div class="glass-card max-w-md text-center">
            <p class="text-6xl font-bold gradient-text">404</p>
            <h1 class="mt-4 text-xl font-semibold">Page Not Found</h1>
            <p class="mt-2 text-sm text-gray-500">The page you are looking for does not exist.</p>
            <a href="{{ route('home') }}" class="btn-primary mt-8 inline-flex">Home</a>
        </div>
    </section>
</x-layouts.guest>
