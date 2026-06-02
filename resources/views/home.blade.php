<x-layouts.guest title="Student Registration System">
    <section class="flex flex-1 flex-col items-center justify-center px-4 py-16 lg:py-24">
        <div class="mx-auto max-w-4xl text-center">
            <span class="inline-flex rounded-full border border-brand-primary/30 bg-brand-primary/10 px-4 py-1 text-sm font-medium text-brand-primary">Premium Education Management</span>
            <h1 class="mt-6 text-4xl font-bold tracking-tight sm:text-6xl">
                <span class="gradient-text">Student Registration</span><br>
                <span class="text-gray-900 dark:text-white">Management System</span>
            </h1>
            <p class="mx-auto mt-6 max-w-2xl text-lg text-gray-600 dark:text-gray-300">
                A modern, secure platform to register, search, and manage student records with role-based access and a beautiful liquid glass interface.
            </p>
            <div class="mt-10 flex flex-wrap items-center justify-center gap-4">
                @auth
                    <a href="{{ route('dashboard') }}" class="btn-primary text-base px-8 py-3">Go to Dashboard</a>
                @else
                    <a href="{{ route('register') }}" class="btn-primary text-base px-8 py-3">Get Started</a>
                    <a href="{{ route('login') }}" class="btn-secondary text-base px-8 py-3">Sign In</a>
                @endauth
            </div>
        </div>

        <div class="mx-auto mt-20 grid max-w-5xl gap-6 sm:grid-cols-2 lg:grid-cols-3 px-4">
            @foreach([
                ['title' => 'Student CRUD', 'desc' => 'Full create, read, update, and delete with soft deletes and photo uploads.'],
                ['title' => 'Role-Based Access', 'desc' => 'Admins manage everything; guests can view and search students.'],
                ['title' => 'Real-Time Search', 'desc' => 'Instantly find students by name, email, or phone number.'],
            ] as $feature)
                <div class="glass-card text-left">
                    <div class="stat-icon mb-4 !h-10 !w-10 text-lg">✓</div>
                    <h3 class="font-semibold text-gray-900 dark:text-white">{{ $feature['title'] }}</h3>
                    <p class="mt-2 text-sm text-gray-600 dark:text-gray-400">{{ $feature['desc'] }}</p>
                </div>
            @endforeach
        </div>
    </section>
</x-layouts.guest>
