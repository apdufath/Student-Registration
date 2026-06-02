<x-layouts.app title="Edit User" header="Edit User">
    <div class="mx-auto max-w-2xl glass-card">
        <form method="POST" action="{{ route('users.update', $user) }}" enctype="multipart/form-data" class="space-y-6" data-loading>
            @csrf @method('PUT')
            @include('users._form', ['user' => $user, 'editing' => true])
            <div class="flex gap-3">
                <button type="submit" class="btn-primary">Update User</button>
                <a href="{{ route('users.index') }}" class="btn-ghost">Cancel</a>
            </div>
        </form>
    </div>
</x-layouts.app>
