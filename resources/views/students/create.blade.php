<x-layouts.app title="Add Student" header="Add Student">
    <div class="mx-auto max-w-2xl glass-card">
        <form method="POST" action="{{ route('students.store') }}" enctype="multipart/form-data" class="space-y-6" data-loading>
            @csrf
            @include('students._form')
            <div class="flex gap-3 pt-4">
                <button type="submit" class="btn-primary">Create Student</button>
                <a href="{{ route('students.index') }}" class="btn-ghost">Cancel</a>
            </div>
        </form>
    </div>
</x-layouts.app>
