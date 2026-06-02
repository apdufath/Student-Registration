@props(['student' => null])
<div class="grid gap-6 md:grid-cols-2">
    <div class="md:col-span-2 flex flex-col items-center gap-4 sm:flex-row">
        <img id="photo-preview" src="{{ $student?->photoUrl() ?? asset('images/default-avatar.svg') }}" alt="Preview" class="h-24 w-24 rounded-full object-cover ring-4 ring-brand-primary/20 {{ $student?->photo ? '' : '' }}">
        <div class="flex-1 w-full">
            <label class="mb-1 block text-sm font-medium">Photo</label>
            <input type="file" name="photo" accept="image/jpeg,image/jpg,image/png,image/webp" data-image-preview="photo-preview" class="glass-input file:mr-4 file:rounded-lg file:border-0 file:bg-brand-primary file:px-4 file:py-2 file:text-sm file:text-white">
            <p class="mt-1 text-xs text-gray-500">JPG, PNG, WEBP. Max 2MB.</p>
            @error('photo')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror
        </div>
    </div>
    <div>
        <label for="name" class="mb-1 block text-sm font-medium">Student Name</label>
        <input id="name" type="text" name="name" value="{{ old('name', $student?->name) }}" required class="glass-input @error('name') border-red-500 @enderror">
        @error('name')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror
    </div>
    <div>
        <label for="email" class="mb-1 block text-sm font-medium">Email Address</label>
        <input id="email" type="email" name="email" value="{{ old('email', $student?->email) }}" required class="glass-input @error('email') border-red-500 @enderror">
        @error('email')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror
    </div>
    <div>
        <label for="phone" class="mb-1 block text-sm font-medium">Phone Number</label>
        <input id="phone" type="text" name="phone" value="{{ old('phone', $student?->phone) }}" required class="glass-input @error('phone') border-red-500 @enderror">
        @error('phone')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror
    </div>
    <div class="md:col-span-2">
        <label for="address" class="mb-1 block text-sm font-medium">Address</label>
        <textarea id="address" name="address" rows="3" required class="glass-input @error('address') border-red-500 @enderror">{{ old('address', $student?->address) }}</textarea>
        @error('address')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror
    </div>
</div>
