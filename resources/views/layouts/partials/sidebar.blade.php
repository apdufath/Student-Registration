<aside id="sidebar" class="sidebar-shell">
    <div class="sidebar-header">
        <a href="{{ route('dashboard') }}" class="sidebar-brand" title="Dashboard">
            <span class="sidebar-logo">SR</span>
            <span class="sidebar-label">StudentReg</span>
        </a>
        <button id="sidebar-close" type="button" class="sidebar-close-btn" aria-label="Close menu">&times;</button>
    </div>

    <nav class="sidebar-nav">
        @include('layouts.partials.nav-menu-items', ['showSidebarLabels' => true])
    </nav>

    <div class="sidebar-footer">
        <button id="sidebar-collapse" type="button" class="nav-link sidebar-collapse-btn" aria-expanded="true" aria-label="Collapse sidebar" title="Collapse sidebar">
            <svg class="sidebar-icon sidebar-icon-when-expanded" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 19l-7-7 7-7m8 14l-7-7 7-7"/>
            </svg>
            <svg class="sidebar-icon sidebar-icon-when-collapsed" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 5l7 7-7 7M5 5l7 7-7 7"/>
            </svg>
            <span class="sidebar-label">Collapse</span>
        </button>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="nav-link sidebar-logout-btn" title="Logout">
                <svg class="sidebar-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                <span class="sidebar-label">Logout</span>
            </button>
        </form>
    </div>
</aside>
