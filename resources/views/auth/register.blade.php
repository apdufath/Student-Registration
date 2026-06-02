<x-layouts.guest title="Register">
    <section class="flex flex-1 items-center justify-center px-4 py-12">
        <div class="glass-card w-full max-w-md">
            <h2 class="text-2xl font-bold text-gray-900 dark:text-white">Create account</h2>
            <p class="mt-1 text-sm text-gray-500">Register as a guest user</p>

            <form method="POST" action="{{ route('register') }}" class="mt-8 space-y-5" data-loading>
                @csrf
                <div>
                    <label for="name" class="mb-1 block text-sm font-medium">Full Name</label>
                    <input id="name" type="text" name="name" value="{{ old('name') }}" required class="glass-input @error('name') border-red-500 @enderror">
                    @error('name')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="email" class="mb-1 block text-sm font-medium">Email Address</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required class="glass-input @error('email') border-red-500 @enderror">
                    @error('email')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="password" class="mb-1 block text-sm font-medium">Password</label>
                    <input id="password" type="password" name="password" required class="glass-input @error('password') border-red-500 @enderror">
                    @error('password')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="password_confirmation" class="mb-1 block text-sm font-medium">Confirm Password</label>
                    <input id="password_confirmation" type="password" name="password_confirmation" required class="glass-input">
                </div>
                <button type="submit" class="btn-primary w-full">Create Account</button>
            </form>
            <p class="mt-6 text-center text-sm text-gray-500">
                Already registered? <a href="{{ route('login') }}" class="font-medium text-brand-primary hover:underline">Sign in</a>
            </p>
        </div>
    </section>
</x-layouts.guest>
