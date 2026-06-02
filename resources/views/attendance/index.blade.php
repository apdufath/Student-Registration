@php use App\Enums\AttendanceStatus; @endphp
<x-layouts.app title="Attendance Records" header="Attendance Records">
    <div class="mb-6 flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
        <form method="GET" action="{{ route('attendance.index') }}" class="flex flex-1 flex-wrap items-end gap-3">
            <div class="min-w-[140px]">
                <label for="date" class="mb-1 block text-sm font-medium">Date</label>
                <input type="date" id="date" name="date" value="{{ request('date') }}" class="glass-input">
            </div>
            <div class="min-w-[160px]">
                <label for="status" class="mb-1 block text-sm font-medium">Status</label>
                @php
                    $statusOptions = ['' => 'All statuses'];
                    foreach (AttendanceStatus::cases() as $statusOption) {
                        $statusOptions[$statusOption->value] = $statusOption->label();
                    }
                @endphp
                <x-glass-select name="status" id="status" :selected="request('status', '')" :options="$statusOptions" />
            </div>
            <div class="min-w-[200px] flex-1">
                <label for="search" class="mb-1 block text-sm font-medium">Search student</label>
                <input type="search" id="search" name="search" value="{{ request('search') }}" placeholder="Name, email, phone..." class="glass-input">
            </div>
            <button type="submit" class="btn-secondary">Filter</button>
            @if(request()->hasAny(['date', 'status', 'search']))
                <a href="{{ route('attendance.index') }}" class="btn-ghost">Clear</a>
            @endif
        </form>
        @can('create', App\Models\Attendance::class)
            <a href="{{ route('attendance.create') }}" class="btn-primary shrink-0">+ Take Attendance</a>
        @endcan
    </div>

    <div class="glass-panel overflow-hidden">
        <div class="overflow-x-auto">
            <table class="table-glass">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Student</th>
                        <th>Email</th>
                        <th>Status</th>
                        <th>Recorded By</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($records as $record)
                        <tr>
                            <td>{{ $record->date->format('M d, Y') }}</td>
                            <td>
                                <a href="{{ route('students.show', $record->student) }}" class="font-medium hover:text-brand-primary">{{ $record->student->name }}</a>
                            </td>
                            <td>{{ $record->student->email }}</td>
                            <td>
                                <span class="badge badge-attendance-{{ $record->status->value }}">{{ $record->statusLabel() }}</span>
                            </td>
                            <td>{{ $record->recordedBy?->name ?? '—' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-16 text-center text-gray-500">
                                No attendance records found.
                                @can('create', App\Models\Attendance::class)
                                    <a href="{{ route('attendance.create') }}" class="btn-primary mt-4 inline-flex">Take Attendance</a>
                                @endcan
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($records->hasPages())
            <div class="border-t border-white/10 px-4 py-3">{{ $records->links() }}</div>
        @endif
    </div>
</x-layouts.app>
