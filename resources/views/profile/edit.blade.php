<x-layouts.app title="Profile" header="Profile">
    <div class="grid gap-8 lg:grid-cols-2">
        <div class="glass-card">
            <h3 class="font-semibold">Profile Information</h3>
            <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data" class="mt-6 space-y-5" data-loading>
                @csrf @method('PATCH')
                <div class="flex items-center gap-4">
                    <img id="avatar-preview" src="{{ $user->avatarUrl() }}" alt="" class="h-20 w-20 rounded-full object-cover ring-4 ring-brand-primary/20">
                    <div class="flex-1">
                        <label class="mb-1 block text-sm font-medium">Profile Picture</label>
                        <input type="file" name="profile_photo" accept="image/jpeg,image/jpg,image/png,image/webp" data-image-preview="avatar-preview" class="glass-input file:mr-4 file:rounded-lg file:border-0 file:bg-brand-primary file:px-4 file:py-2 file:text-sm file:text-white">
                    </div>
                </div>
                <div>
                    <label for="name" class="mb-1 block text-sm font-medium">Full Name</label>
                    <input id="name" type="text" name="name" value="{{ old('name', $user->name) }}" required class="glass-input">
                    @error('name')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="email" class="mb-1 block text-sm font-medium">Email</label>
                    <input id="email" type="email" name="email" value="{{ old('email', $user->email) }}" required class="glass-input">
                    @error('email')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror
                </div>
                <button type="submit" class="btn-primary">Save Profile</button>
            </form>
        </div>

        <div class="glass-card">
            <h3 class="font-semibold">Change Password</h3>
            <form method="POST" action="{{ route('profile.password') }}" class="mt-6 space-y-5" data-loading>
                @csrf @method('PUT')
                <div>
                    <label for="current_password" class="mb-1 block text-sm font-medium">Current Password</label>
                    <input id="current_password" type="password" name="current_password" required class="glass-input">
                    @error('current_password')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="new_password" class="mb-1 block text-sm font-medium">New Password</label>
                    <input id="new_password" type="password" name="password" required class="glass-input">
                    @error('password')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="password_confirmation" class="mb-1 block text-sm font-medium">Confirm Password</label>
                    <input id="password_confirmation" type="password" name="password_confirmation" required class="glass-input">
                </div>
                <button type="submit" class="btn-secondary">Update Password</button>
            </form>
        </div>
    </div>
</x-layouts.app>
