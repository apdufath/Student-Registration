<header id="user-navbar" class="user-navbar">
    <div class="user-navbar-bar">
        <div class="user-navbar-start">
            <a href="{{ route('dashboard') }}" class="user-navbar-brand">
                <span class="sidebar-logo">SR</span>
                <span class="font-semibold text-gray-900 dark:text-white">StudentReg</span>
            </a>
            <button id="navbar-toggle" type="button" class="navbar-toggle-btn" aria-expanded="false" aria-controls="navbar-mobile-menu" aria-label="Open menu">
                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
            </button>
        </div>

        <nav class="user-navbar-desktop" aria-label="Main navigation">
            @include('layouts.partials.nav-menu-items', ['showIcons' => false])
        </nav>

        <div class="user-navbar-actions">
            <button type="button" data-theme-toggle class="btn-ghost !p-2" aria-label="Toggle theme">
                <svg class="h-5 w-5 hidden dark:block" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true"><path d="M10 2a1 1 0 011 1v1a1 1 0 11-2 0V3a1 1 0 011-1zm4 8a4 4 0 11-8 0 4 4 0 018 0zm.464 4.95l.707.707a1 1 0 001.414-1.414l-.707-.707a1 1 0 00-1.414 1.414zm2.12-10.607a1 1 0 010 1.414l-.706.707a1 1 0 11-1.414-1.414l.707-.707a1 1 0 011.414 0zM17 11a1 1 0 100-2h-1a1 1 0 100 2h1zm-7 4a1 1 0 011 1v1a1 1 0 11-2 0v-1a1 1 0 011-1zM5.05 14.464a1 1 0 10-1.414 1.414l.707.707a1 1 0 001.414-1.414l-.707-.707zM3 11a1 1 0 100-2H2a1 1 0 000 2h1z"/></svg>
                <svg class="h-5 w-5 block dark:hidden" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true"><path d="M17.293 13.293A8 8 0 016.707 2.707a8.001 8.001 0 1010.586 10.586z"/></svg>
            </button>

            <div class="relative group">
                <button type="button" class="flex items-center gap-2 rounded-xl p-1 transition hover:bg-white/20">
                    <img src="{{ auth()->user()->avatarUrl() }}" alt="" class="h-9 w-9 rounded-full object-cover ring-2 ring-brand-primary/30" loading="lazy">
                    <span class="hidden sm:block text-sm font-medium">{{ auth()->user()->name }}</span>
                </button>
                <div class="invisible absolute right-0 top-full z-50 mt-2 w-48 glass-panel py-2 opacity-0 transition group-hover:visible group-hover:opacity-100 group-focus-within:visible group-focus-within:opacity-100">
                    <a href="{{ route('profile.edit') }}" class="block px-4 py-2 text-sm hover:bg-white/10">Profile</a>
                    <a href="{{ route('settings.index') }}" class="block px-4 py-2 text-sm hover:bg-white/10">Settings</a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="w-full px-4 py-2 text-left text-sm text-red-500 hover:bg-white/10">Logout</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div id="navbar-mobile-menu" class="user-navbar-mobile hidden" aria-hidden="true">
        <nav class="user-navbar-mobile-nav" aria-label="Mobile navigation">
            @include('layouts.partials.nav-menu-items', ['showIcons' => false])
            <form method="POST" action="{{ route('logout') }}" class="border-t border-white/20 pt-2">
                @csrf
                <button type="submit" class="nav-link w-full text-red-500 hover:text-red-600">Logout</button>
            </form>
        </nav>
    </div>
</header>

<div id="navbar-overlay" class="navbar-overlay hidden" aria-hidden="true"></div>
