<footer class="site-footer">
    <div class="site-footer-inner">
        <div class="site-footer-brand">
            <a href="{{ route('home') }}" class="flex items-center gap-2">
                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-brand-primary text-sm font-bold text-white">SR</span>
                <span class="font-semibold text-gray-900 dark:text-white">StudentReg</span>
            </a>
            <p class="site-footer-tagline">Student Registration Management System</p>
        </div>

        <nav class="site-footer-nav" aria-label="Footer navigation">
            <a href="{{ route('home') }}">Home</a>
            @auth
                <a href="{{ route('dashboard') }}">Dashboard</a>
                <a href="{{ route('students.index') }}">Students</a>
                <a href="{{ route('attendance.index') }}">Attendance</a>
                <a href="{{ route('profile.edit') }}">Profile</a>
            @else
                <a href="{{ route('login') }}">Login</a>
                <a href="{{ route('register') }}">Register</a>
            @endauth
        </nav>

        <div class="site-footer-meta">
            <p>Hargeisa, Somaliland</p>
            <p>&copy; {{ date('Y') }} {{ config('app.name', 'Student Registration') }}. All rights reserved.</p>
        </div>
    </div>
</footer>
