<x-layouts.app title="Edit Student" header="Edit Student">
    <div class="mx-auto max-w-2xl glass-card">
        <form method="POST" action="{{ route('students.update', $student) }}" enctype="multipart/form-data" class="space-y-6" data-loading>
            @csrf @method('PUT')
            @include('students._form', ['student' => $student])
            <div class="flex gap-3 pt-4">
                <button type="submit" class="btn-primary">Update Student</button>
                <a href="{{ route('students.index') }}" class="btn-ghost">Cancel</a>
            </div>
        </form>
    </div>
</x-layouts.app>
