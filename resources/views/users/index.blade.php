<x-layouts.app title="Users" header="User Management">
    <div class="mb-6 flex justify-end">
        <a href="{{ route('users.create') }}" class="btn-primary">+ Add User</a>
    </div>

    <div class="glass-panel overflow-hidden">
        <div class="overflow-x-auto">
            <table class="table-glass">
                <thead>
                    <tr>
                        <th>Avatar</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Joined</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($users as $user)
                        <tr>
                            <td><img src="{{ $user->avatarUrl() }}" alt="" class="h-10 w-10 rounded-full object-cover" loading="lazy"></td>
                            <td class="font-medium">{{ $user->name }}</td>
                            <td>{{ $user->email }}</td>
                            <td><span class="badge {{ $user->isAdmin() ? 'badge-admin' : 'badge-guest' }}">{{ $user->role }}</span></td>
                            <td>{{ $user->created_at->format('M d, Y') }}</td>
                            <td>
                                <div class="flex gap-2">
                                    <a href="{{ route('users.edit', $user) }}" class="btn-ghost !px-2 !py-1 text-brand-primary">Edit</a>
                                    @can('delete', $user)
                                        <button type="button" data-modal-open="delete-user-{{ $user->id }}" class="btn-ghost !px-2 !py-1 text-red-500">Delete</button>
                                        <div id="delete-user-{{ $user->id }}" data-modal class="fixed inset-0 z-[60] hidden flex items-center justify-center bg-black/50 p-4">
                                            <div class="glass-card max-w-md w-full">
                                                <h3 class="text-lg font-semibold">Delete User?</h3>
                                                <p class="mt-2 text-sm text-gray-500">Remove <strong>{{ $user->name }}</strong> from the system?</p>
                                                <div class="mt-6 flex justify-end gap-3">
                                                    <button type="button" data-modal-close class="btn-ghost">Cancel</button>
                                                    <form method="POST" action="{{ route('users.destroy', $user) }}">
                                                        @csrf @method('DELETE')
                                                        <button type="submit" class="btn-danger">Delete</button>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    @endcan
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="py-16 text-center text-gray-500">No users found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($users->hasPages())
            <div class="border-t border-white/10 px-4 py-3">{{ $users->links() }}</div>
        @endif
    </div>
</x-layouts.app>
