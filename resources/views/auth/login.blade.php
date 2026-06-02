<x-layouts.guest title="Login">
    <section class="flex flex-1 items-center justify-center px-4 py-12">
        <div class="glass-card w-full max-w-md">
            <h2 class="text-2xl font-bold text-gray-900 dark:text-white">Welcome back</h2>
            <p class="mt-1 text-sm text-gray-500">Sign in to your account</p>

            <form method="POST" action="{{ route('login') }}" class="mt-8 space-y-5" data-loading>
                @csrf
                <div>
                    <label for="email" class="mb-1 block text-sm font-medium">Email</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus class="glass-input @error('email') border-red-500 @enderror">
                    @error('email')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="password" class="mb-1 block text-sm font-medium">Password</label>
                    <input id="password" type="password" name="password" required class="glass-input @error('password') border-red-500 @enderror">
                    @error('password')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror
                </div>
                <label class="flex items-center gap-2 text-sm">
                    <input type="checkbox" name="remember" class="rounded border-gray-300 text-brand-primary focus:ring-brand-primary">
                    Remember me
                </label>
                <button type="submit" class="btn-primary w-full">Sign In</button>
            </form>
            <p class="mt-6 text-center text-sm text-gray-500">
                No account? <a href="{{ route('register') }}" class="font-medium text-brand-primary hover:underline">Register</a>
            </p>
        </div>
    </section>
</x-layouts.guest>
