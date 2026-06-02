<x-layouts.app title="Students" header="Students">
    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div class="relative flex-1 max-w-md">
            <input type="search" id="student-search" placeholder="Search by name, email, or phone..."
                   data-search-url="{{ route('students.search') }}"
                   data-can-edit="{{ auth()->user()->isAdmin() ? '1' : '0' }}"
                   value="{{ request('search') }}"
                   class="glass-input pl-10">
            <svg class="absolute left-3 top-1/2 h-5 w-5 -translate-y-1/2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
        </div>
        @can('create', App\Models\Student::class)
            <a href="{{ route('students.create') }}" class="btn-primary shrink-0">+ Add Student</a>
        @endcan
    </div>

    <div class="glass-panel overflow-hidden">
        <div class="overflow-x-auto">
            <table class="table-glass">
                <thead>
                    <tr>
                        <th>Photo</th>
                        <th>
                            <a href="{{ route('students.index', ['sort' => 'name', 'direction' => $sort === 'name' && $direction === 'asc' ? 'desc' : 'asc', 'search' => request('search')]) }}" class="hover:text-brand-primary">Name</a>
                        </th>
                        <th class="hidden md:table-cell">Address</th>
                        <th>
                            <a href="{{ route('students.index', ['sort' => 'phone', 'direction' => $sort === 'phone' && $direction === 'asc' ? 'desc' : 'asc']) }}" class="hover:text-brand-primary">Phone</a>
                        </th>
                        <th>
                            <a href="{{ route('students.index', ['sort' => 'email', 'direction' => $sort === 'email' && $direction === 'asc' ? 'desc' : 'asc']) }}" class="hover:text-brand-primary">Email</a>
                        </th>
                        <th class="hidden sm:table-cell">
                            <a href="{{ route('students.index', ['sort' => 'created_at', 'direction' => $sort === 'created_at' && $direction === 'asc' ? 'desc' : 'asc']) }}" class="hover:text-brand-primary">Created</a>
                        </th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody id="student-search-results">
                    @forelse($students as $student)
                        <tr>
                            <td><img src="{{ $student->photoUrl() }}" alt="" class="h-10 w-10 rounded-full object-cover" loading="lazy"></td>
                            <td class="font-medium">{{ $student->name }}</td>
                            <td class="hidden md:table-cell max-w-xs truncate">{{ $student->address }}</td>
                            <td>{{ $student->phone }}</td>
                            <td>{{ $student->email }}</td>
                            <td class="hidden sm:table-cell">{{ $student->created_at->format('M d, Y') }}</td>
                            <td>
                                <div class="flex gap-2">
                                    @can('update', $student)
                                        <a href="{{ route('students.edit', $student) }}" class="btn-ghost !px-2 !py-1 text-brand-primary">Edit</a>
                                    @endcan
                                    @can('delete', $student)
                                        <button type="button" data-modal-open="delete-modal-{{ $student->id }}" class="btn-ghost !px-2 !py-1 text-red-500">Delete</button>
                                        <div id="delete-modal-{{ $student->id }}" data-modal class="fixed inset-0 z-[60] hidden flex items-center justify-center bg-black/50 p-4">
                                            <div class="glass-card max-w-md w-full">
                                                <h3 class="text-lg font-semibold">Delete Student?</h3>
                                                <p class="mt-2 text-sm text-gray-500">This will soft-delete <strong>{{ $student->name }}</strong>. You can restore from database if needed.</p>
                                                <div class="mt-6 flex justify-end gap-3">
                                                    <button type="button" data-modal-close class="btn-ghost">Cancel</button>
                                                    <form method="POST" action="{{ route('students.destroy', $student) }}">
                                                        @csrf @method('DELETE')
                                                        <button type="submit" class="btn-danger">Delete</button>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    @endcan
                                    @cannot('update', $student)
                                        <span class="text-xs text-gray-400">View only</span>
                                    @endcannot
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-4 py-16 text-center">
                                <p class="text-gray-500">No students found.</p>
                                @can('create', App\Models\Student::class)
                                    <a href="{{ route('students.create') }}" class="btn-primary mt-4 inline-flex">Add your first student</a>
                                @endcan
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($students->hasPages())
            <div class="border-t border-white/10 px-4 py-3">{{ $students->links() }}</div>
        @endif
    </div>
</x-layouts.app>
