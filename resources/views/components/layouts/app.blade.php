@props(['title' => null, 'header' => null])
@php
    $pageHeader = $header ?? $title ?? 'Dashboard';
    $isAdmin = auth()->user()->isAdmin();
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="{{ auth()->user()->theme === 'dark' ? 'dark' : '' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'Dashboard' }} — {{ config('app.name', 'Student Registration') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @if($isAdmin)
        <script>
            try {
                if (localStorage.getItem('sidebar-collapsed') === 'true') {
                    document.documentElement.classList.add('sidebar-collapsed');
                }
            } catch (e) {}
        </script>
    @endif
</head>
<body class="mesh-bg min-h-screen text-gray-800 dark:text-gray-100 {{ $isAdmin ? 'layout-admin' : 'layout-user' }}"
      data-user-theme="{{ auth()->user()->theme }}"
      data-theme-url="{{ route('settings.theme') }}"
      data-layout="{{ $isAdmin ? 'admin' : 'user' }}"
      data-user-avatar="{{ auth()->user()->avatarUrl() }}">
    <div id="toast-container" class="fixed top-4 right-4 z-[100] flex flex-col gap-3 max-w-sm w-full pointer-events-none"
         @if(session('toast')) data-flash="{{ json_encode(session('toast')) }}" @endif></div>

    @if($isAdmin)
        <div id="sidebar-overlay" class="fixed inset-0 z-40 hidden bg-black/40 lg:hidden"></div>
        @include('layouts.partials.sidebar')

        <div id="main-content" class="main-with-sidebar">
            @include('layouts.partials.topbar', ['header' => $pageHeader])
            <main class="p-4 lg:p-8">
                @if ($errors->any())
                    <div class="glass-panel mb-6 border-red-500/30 bg-red-500/10 p-4 text-sm text-red-700 dark:text-red-200">
                        <ul class="list-disc pl-5 space-y-1">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                {{ $slot }}
            </main>
            @include('layouts.partials.footer')
        </div>
    @else
        @include('layouts.partials.navbar')

        <div id="main-content" class="main-full-width">
            @include('layouts.partials.page-header', ['header' => $pageHeader])
            <main class="p-4 lg:p-8">
                @if ($errors->any())
                    <div class="glass-panel mb-6 border-red-500/30 bg-red-500/10 p-4 text-sm text-red-700 dark:text-red-200">
                        <ul class="list-disc pl-5 space-y-1">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                {{ $slot }}
            </main>
            @include('layouts.partials.footer')
        </div>
    @endif

    <style>@keyframes slideIn { from { opacity: 0; transform: translateX(100%); } to { opacity: 1; transform: translateX(0); } }</style>
</body>
</html>
