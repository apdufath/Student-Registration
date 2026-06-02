<x-layouts.app title="Settings" header="Settings">
    <div class="mx-auto max-w-xl glass-card">
        <h3 class="font-semibold text-gray-900 dark:text-white">Appearance</h3>
        <p class="mt-1 text-sm text-gray-500">Choose your preferred theme. Preference is saved to your account.</p>

        <div class="mt-8 flex items-center justify-between rounded-xl bg-white/10 p-4">
            <div>
                <p class="font-medium">Dark Mode</p>
                <p class="text-sm text-gray-500">Toggle between light and dark themes</p>
            </div>
            <button type="button" data-theme-toggle
                    class="relative h-8 w-14 rounded-full bg-gray-300 transition dark:bg-brand-primary"
                    aria-checked="{{ $user->theme === 'dark' ? 'true' : 'false' }}">
                <span class="absolute left-1 top-1 h-6 w-6 rounded-full bg-white shadow transition translate-x-0 dark:translate-x-6"></span>
            </button>
        </div>

        <form method="POST" action="{{ route('settings.theme') }}" class="mt-6 hidden" id="theme-form">
            @csrf @method('PATCH')
            <input type="hidden" name="theme" id="theme-input" value="{{ $user->theme }}">
        </form>

        <div class="mt-8 border-t border-white/20 pt-6">
            <h4 class="text-sm font-medium text-gray-500">Account</h4>
            <dl class="mt-4 space-y-2 text-sm">
                <div class="flex justify-between"><dt class="text-gray-500">Role</dt><dd class="font-medium capitalize">{{ $user->role }}</dd></div>
                <div class="flex justify-between"><dt class="text-gray-500">Member since</dt><dd>{{ $user->created_at->format('F j, Y') }}</dd></div>
            </dl>
        </div>
    </div>
</x-layouts.app>
