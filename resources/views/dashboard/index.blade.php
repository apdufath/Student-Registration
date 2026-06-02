<x-layouts.app title="Dashboard" header="Dashboard">
    <div class="mb-8">
        <p class="text-gray-500">Welcome back, <span class="font-semibold text-gray-800 dark:text-white">{{ auth()->user()->name }}</span></p>
    </div>

    <div class="grid gap-6 sm:grid-cols-2 xl:grid-cols-4">
        <!-- Total Students (Blue Theme) -->
        <div class="glass-card-blue">
            <div class="flex items-center justify-between">
                <div>
                    <p class="card-title">Total Students</p>
                    <p class="card-value">{{ $totalStudents }}</p>
                </div>
                <div class="stat-icon-blue">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1z"/></svg>
                </div>
            </div>
        </div>

        <!-- Total Users (Green Theme) -->
        <div class="glass-card-green">
            <div class="flex items-center justify-between">
                <div>
                    <p class="card-title">Total Users</p>
                    <p class="card-value">{{ $totalUsers }}</p>
                </div>
                <div class="stat-icon-green">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                </div>
            </div>
        </div>

        <!-- New This Month (Orange Theme) -->
        <div class="glass-card-orange">
            <div class="flex items-center justify-between">
                <div>
                    <p class="card-title">New This Month</p>
                    <p class="card-value">{{ $newStudentsThisMonth }}</p>
                </div>
                <div class="stat-icon-orange">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                </div>
            </div>
        </div>

        <!-- Recent (7 days) (Purple Theme) -->
        <div class="glass-card-purple">
            <div class="flex items-center justify-between">
                <div>
                    <p class="card-title">Recent (7 days)</p>
                    <p class="card-value">{{ $recentRegistrations }}</p>
                </div>
                <div class="stat-icon-purple">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/></svg>
                </div>
            </div>
        </div>
    </div>

    <div class="mb-8">
        <h2 class="text-lg font-semibold text-gray-900 dark:text-white">Today's Attendance</h2>
        <p class="mt-1 text-sm text-gray-500">{{ now()->format('l, F j, Y') }}</p>
    </div>

    <div class="grid gap-6 sm:grid-cols-2 xl:grid-cols-4">
        <div class="glass-card-green">
            <div class="flex items-center justify-between">
                <div>
                    <p class="card-title">Present Today</p>
                    <p class="card-value">{{ $attendanceToday['present'] }}</p>
                </div>
                <div class="stat-icon-green">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                </div>
            </div>
        </div>
        <div class="glass-card-orange">
            <div class="flex items-center justify-between">
                <div>
                    <p class="card-title">Absent Today</p>
                    <p class="card-value">{{ $attendanceToday['absent'] }}</p>
                </div>
                <div class="stat-icon-orange">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </div>
            </div>
        </div>
        <div class="glass-card-purple">
            <div class="flex items-center justify-between">
                <div>
                    <p class="card-title">Late Today</p>
                    <p class="card-value">{{ $attendanceToday['late'] }}</p>
                </div>
                <div class="stat-icon-purple">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
            </div>
        </div>
        <div class="glass-card-blue">
            <div class="flex items-center justify-between">
                <div>
                    <p class="card-title">Attendance Rate</p>
                    <p class="card-value">{{ $attendanceToday['rate'] }}%</p>
                </div>
                <div class="stat-icon-blue">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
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
