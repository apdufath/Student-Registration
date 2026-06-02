<x-layouts.app :title="$student->name" :header="$student->name">
    <div class="mb-6">
        <a href="{{ route('students.index') }}" class="btn-ghost">&larr; Back to Students</a>
    </div>

    <div class="grid gap-6 lg:grid-cols-3">
        <div class="glass-card lg:col-span-1">
            <div class="flex flex-col items-center text-center">
                <img src="{{ $student->photoUrl() }}" alt="" class="h-24 w-24 rounded-full object-cover ring-4 ring-brand-primary/20" loading="lazy">
                <h2 class="mt-4 text-xl font-bold text-gray-900 dark:text-white">{{ $student->name }}</h2>
                <p class="mt-1 text-sm text-gray-500">{{ $student->email }}</p>
                <p class="mt-1 text-sm text-gray-500">{{ $student->phone }}</p>
                <p class="mt-2 text-sm text-gray-600 dark:text-gray-400">{{ $student->address }}</p>
                <p class="mt-4 text-xs text-gray-400">Registered {{ $student->created_at->format('M d, Y') }}</p>
            </div>
            @can('update', $student)
                <div class="mt-6 flex justify-center">
                    <a href="{{ route('students.edit', $student) }}" class="btn-primary">Edit Student</a>
                </div>
            @endcan
        </div>

        <div class="glass-card lg:col-span-2">
            <h3 class="font-semibold text-gray-900 dark:text-white">Attendance History</h3>
            <div class="mt-4 overflow-x-auto">
                <table class="table-glass">
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Status</th>
                            <th>Recorded By</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($attendances as $attendance)
                            <tr>
                                <td>{{ $attendance->date->format('M d, Y') }}</td>
                                <td>
                                    <span class="badge badge-attendance-{{ $attendance->status->value }}">{{ $attendance->statusLabel() }}</span>
                                </td>
                                <td>{{ $attendance->recordedBy?->name ?? '—' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="py-8 text-center text-gray-500">No attendance records yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($attendances->hasPages())
                <div class="mt-4">{{ $attendances->links() }}</div>
            @endif
        </div>
    </div>
</x-layouts.app>
