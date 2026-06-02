<x-layouts.app title="Add User" header="Add User">
    <div class="mx-auto max-w-2xl glass-card">
        <form method="POST" action="{{ route('users.store') }}" enctype="multipart/form-data" class="space-y-6" data-loading>
            @csrf
            @include('users._form')
            <div class="flex gap-3">
                <button type="submit" class="btn-primary">Create User</button>
                <a href="{{ route('users.index') }}" class="btn-ghost">Cancel</a>
            </div>
        </form>
    </div>
</x-layouts.app>
