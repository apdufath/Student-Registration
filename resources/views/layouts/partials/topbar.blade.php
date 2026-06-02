<header class="sticky top-0 z-30 glass-panel !rounded-none border-b border-white/20 px-4 py-3 lg:px-8">
    <div class="flex items-center justify-between gap-4">
        <div class="flex items-center gap-3">
            <button id="sidebar-open" type="button" class="btn-ghost lg:hidden !p-2">
                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
            </button>
            <h1 class="text-lg font-semibold">{{ $header ?? 'Dashboard' }}</h1>
        </div>

        <div class="flex items-center gap-3">
            <button type="button" data-theme-toggle class="btn-ghost !p-2" aria-label="Toggle theme">
                <svg class="h-5 w-5 hidden dark:block" fill="currentColor" viewBox="0 0 20 20"><path d="M10 2a1 1 0 011 1v1a1 1 0 11-2 0V3a1 1 0 011-1zm4 8a4 4 0 11-8 0 4 4 0 018 0zm.464 4.95l.707.707a1 1 0 001.414-1.414l-.707-.707a1 1 0 00-1.414 1.414zm2.12-10.607a1 1 0 010 1.414l-.706.707a1 1 0 11-1.414-1.414l.707-.707a1 1 0 011.414 0zM17 11a1 1 0 100-2h-1a1 1 0 100 2h1zm-7 4a1 1 0 011 1v1a1 1 0 11-2 0v-1a1 1 0 011-1zM5.05 14.464a1 1 0 10-1.414 1.414l.707.707a1 1 0 001.414-1.414l-.707-.707zM3 11a1 1 0 100-2H2a1 1 0 000 2h1z"/></svg>
                <svg class="h-5 w-5 block dark:hidden" fill="currentColor" viewBox="0 0 20 20"><path d="M17.293 13.293A8 8 0 016.707 2.707a8.001 8.001 0 1010.586 10.586z"/></svg>
            </button>

            <div class="relative" x-data>
                <button type="button" class="btn-ghost !p-2 relative" title="Notifications">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
                    @if(($notificationCount ?? 0) > 0)
                        <span class="absolute -top-0.5 -right-0.5 flex h-4 w-4 items-center justify-center rounded-full bg-brand-secondary text-[10px] font-bold text-gray-900">{{ $notificationCount }}</span>
                    @endif
                </button>
            </div>

            <div class="relative group">
                <button type="button" class="flex items-center gap-2 rounded-xl p-1 transition hover:bg-white/20">
                    <img src="{{ auth()->user()->avatarUrl() }}" alt="" class="h-9 w-9 rounded-full object-cover ring-2 ring-brand-primary/30" loading="lazy">
                    <span class="hidden sm:block text-sm font-medium">{{ auth()->user()->name }}</span>
                </button>
                <div class="invisible absolute right-0 top-full mt-2 w-48 glass-panel py-2 opacity-0 transition group-hover:visible group-hover:opacity-100 group-focus-within:visible group-focus-within:opacity-100">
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
</header>
