@php use App\Enums\AttendanceStatus; @endphp
<x-layouts.app title="Take Attendance" header="Take Attendance">
    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <form method="GET" action="{{ route('attendance.create') }}" class="flex flex-wrap items-end gap-3">
            <div>
                <label for="date" class="mb-1 block text-sm font-medium">Attendance Date</label>
                <input type="date" id="date" name="date" value="{{ $date }}" max="{{ now()->toDateString() }}" class="glass-input w-auto" required>
            </div>
            <button type="submit" class="btn-secondary">Load Date</button>
        </form>
        <a href="{{ route('attendance.index') }}" class="btn-ghost">View Records</a>
    </div>

    @if($existing->isNotEmpty())
        <div class="glass-panel mb-6 border-brand-primary/30 bg-brand-primary/10 p-4 text-sm text-green-800 dark:text-green-200">
            Attendance for this date has already been recorded. Saving will update existing entries.
        </div>
    @endif

    <form method="POST" action="{{ route('attendance.store') }}" class="glass-panel overflow-hidden" data-loading>
        @csrf
        <input type="hidden" name="date" value="{{ $date }}">

        <div class="overflow-x-auto">
            <table class="table-glass">
                <thead>
                    <tr>
                        <th>Student</th>
                        <th>Email</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($students as $student)
                        @php($current = $existing->get($student->id, AttendanceStatus::Present->value))
                        <tr>
                            <td>
                                <div class="flex items-center gap-3">
                                    <img src="{{ $student->photoUrl() }}" alt="" class="h-10 w-10 rounded-full object-cover" loading="lazy">
                                    <span class="font-medium">{{ $student->name }}</span>
                                </div>
                            </td>
                            <td>{{ $student->email }}</td>
                            <td>
                                <div class="flex flex-wrap gap-2">
                                    @foreach(AttendanceStatus::cases() as $status)
                                        <label class="attendance-status-option">
                                            <input type="radio" name="attendance[{{ $student->id }}]" value="{{ $status->value }}"
                                                   class="sr-only peer" @checked($current === $status->value) required>
                                            <span class="attendance-status-label attendance-status-{{ $status->value }}">{{ $status->label() }}</span>
                                        </label>
                                    @endforeach
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="py-12 text-center text-gray-500">No students registered yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($students->isNotEmpty())
            <div class="border-t border-white/10 px-4 py-4 flex justify-end gap-3">
                <a href="{{ route('attendance.index') }}" class="btn-ghost">Cancel</a>
                <button type="submit" class="btn-primary">Save Attendance</button>
            </div>
        @endif
    </form>
</x-layouts.app>
