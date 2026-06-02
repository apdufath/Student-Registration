@props(['user' => null, 'editing' => false])
<div class="grid gap-6 md:grid-cols-2">
    <div class="md:col-span-2 flex flex-col items-center gap-4 sm:flex-row">
        <img id="profile-preview" src="{{ $user?->avatarUrl() ?? asset('images/default-avatar.svg') }}" alt="" class="h-24 w-24 rounded-full object-cover ring-4 ring-brand-primary/20">
        <div class="flex-1 w-full">
            <label class="mb-1 block text-sm font-medium">Profile Photo</label>
            <input type="file" name="profile_photo" accept="image/jpeg,image/jpg,image/png,image/webp" data-image-preview="profile-preview" class="glass-input file:mr-4 file:rounded-lg file:border-0 file:bg-brand-primary file:px-4 file:py-2 file:text-sm file:text-white">
            @error('profile_photo')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror
        </div>
    </div>
    <div>
        <label for="name" class="mb-1 block text-sm font-medium">Full Name</label>
        <input id="name" type="text" name="name" value="{{ old('name', $user?->name) }}" required class="glass-input @error('name') border-red-500 @enderror">
        @error('name')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror
    </div>
    <div>
        <label for="email" class="mb-1 block text-sm font-medium">Email</label>
        <input id="email" type="email" name="email" value="{{ old('email', $user?->email) }}" required class="glass-input @error('email') border-red-500 @enderror">
        @error('email')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror
    </div>
    <div>
        <label for="role" class="mb-1 block text-sm font-medium">Role</label>
        <select id="role" name="role" required class="glass-input">
            <option value="guest" @selected(old('role', $user?->role) === 'guest')>Guest</option>
            <option value="admin" @selected(old('role', $user?->role) === 'admin')>Admin</option>
        </select>
        @error('role')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror
    </div>
    <div>
        <label for="password" class="mb-1 block text-sm font-medium">Password {{ $editing ? '(leave blank to keep)' : '' }}</label>
        <input id="password" type="password" name="password" {{ $editing ? '' : 'required' }} class="glass-input @error('password') border-red-500 @enderror">
        @error('password')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror
    </div>
    <div>
        <label for="password_confirmation" class="mb-1 block text-sm font-medium">Confirm Password</label>
        <input id="password_confirmation" type="password" name="password_confirmation" class="glass-input">
    </div>
</div>
