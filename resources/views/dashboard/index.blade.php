<x-layouts.app title="Dashboard" header="Dashboard">
    <div class="mb-8">
        <p class="text-gray-500">Welcome back, <span class="font-semibold text-gray-800 dark:text-white">{{ auth()->user()->name }}</span></p>
    </div>

    <div class="grid gap-6 sm:grid-cols-2 xl:grid-cols-4">
        <div class="glass-card">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500">Total Students</p>
                    <p class="mt-1 text-3xl font-bold">{{ $totalStudents }}</p>
                </div>
                <div class="stat-icon">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1z"/></svg>
                </div>
            </div>
        </div>
        <div class="glass-card">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500">Total Users</p>
                    <p class="mt-1 text-3xl font-bold">{{ $totalUsers }}</p>
                </div>
                <div class="stat-icon alt">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                </div>
            </div>
        </div>
        <div class="glass-card">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500">New This Month</p>
                    <p class="mt-1 text-3xl font-bold">{{ $newStudentsThisMonth }}</p>
                </div>
                <div class="stat-icon">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                </div>
            </div>
        </div>
        <div class="glass-card">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500">Recent (7 days)</p>
                    <p class="mt-1 text-3xl font-bold">{{ $recentRegistrations }}</p>
                </div>
                <div class="stat-icon alt">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/></svg>
                </div>
            </div>
        </div>
    </div>

    <div class="mt-8 grid gap-6 lg:grid-cols-2">
        <div class="glass-card">
            <h3 class="font-semibold text-gray-900 dark:text-white">Recently Added Students</h3>
            <ul class="mt-4 space-y-3">
                @forelse($recentStudents as $student)
                    <li class="flex items-center gap-3 rounded-xl bg-white/10 p-3">
                        <img src="{{ $student->photoUrl() }}" alt="" class="h-10 w-10 rounded-full object-cover" loading="lazy">
                        <div class="min-w-0 flex-1">
                            <p class="truncate font-medium">{{ $student->name }}</p>
                            <p class="truncate text-xs text-gray-500">{{ $student->email }}</p>
                        </div>
                        <span class="text-xs text-gray-400">{{ $student->created_at->diffForHumans() }}</span>
                    </li>
                @empty
                    <li class="py-8 text-center text-sm text-gray-500">No students yet.</li>
                @endforelse
            </ul>
        </div>
        <div class="glass-card">
            <h3 class="font-semibold text-gray-900 dark:text-white">Recent User Registrations</h3>
            <ul class="mt-4 space-y-3">
                @forelse($recentUsers as $user)
                    <li class="flex items-center gap-3 rounded-xl bg-white/10 p-3">
                        <img src="{{ $user->avatarUrl() }}" alt="" class="h-10 w-10 rounded-full object-cover" loading="lazy">
                        <div class="min-w-0 flex-1">
                            <p class="truncate font-medium">{{ $user->name }}</p>
                            <p class="truncate text-xs text-gray-500">{{ $user->email }}</p>
                        </div>
                        <span class="badge {{ $user->isAdmin() ? 'badge-admin' : 'badge-guest' }}">{{ $user->role }}</span>
                    </li>
                @empty
                    <li class="py-8 text-center text-sm text-gray-500">No users yet.</li>
                @endforelse
            </ul>
        </div>
    </div>
</x-layouts.app>
