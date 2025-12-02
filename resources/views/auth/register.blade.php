<x-guest-layout>
    <h1 class="text-2xl font-bold text-gray-900 dark:text-gray-100 mb-6">Create Account</h1>

    <form method="POST" action="{{ route('register') }}" class="space-y-4">
        @csrf

        <div>
            <label for="name" class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">Name</label>
            <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus autocomplete="name" placeholder="Full name" class="w-full px-4 py-2.5 rounded-lg border border-gray-300 dark:border-neutral-700 dark:bg-neutral-800 dark:text-gray-100 text-gray-900 focus:ring-2 focus:ring-blue-500 focus:border-transparent transition shadow-sm">
            @error('name')
                <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="email" class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="username" placeholder="your@email.com" class="w-full px-4 py-2.5 rounded-lg border border-gray-300 dark:border-neutral-700 dark:bg-neutral-800 dark:text-gray-100 text-gray-900 focus:ring-2 focus:ring-blue-500 focus:border-transparent transition shadow-sm">
            @error('email')
                <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="password" class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">Password</label>
            <input id="password" type="password" name="password" required autocomplete="new-password" placeholder="••••••••" class="w-full px-4 py-2.5 rounded-lg border border-gray-300 dark:border-neutral-700 dark:bg-neutral-800 dark:text-gray-100 text-gray-900 focus:ring-2 focus:ring-blue-500 focus:border-transparent transition shadow-sm">
            @error('password')
                <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="password_confirmation" class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">Confirm Password</label>
            <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password" placeholder="••••••••" class="w-full px-4 py-2.5 rounded-lg border border-gray-300 dark:border-neutral-700 dark:bg-neutral-800 dark:text-gray-100 text-gray-900 focus:ring-2 focus:ring-blue-500 focus:border-transparent transition shadow-sm">
            @error('password_confirmation')
                <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex items-center justify-between">
            <a href="{{ route('login') }}" class="text-sm text-blue-600 dark:text-blue-400 hover:text-blue-700 dark:hover:text-blue-300 font-medium">
                Already registered?
            </a>
            <button type="submit" class="px-6 py-2.5 bg-blue-600 hover:bg-blue-700 text-white font-bold text-sm rounded-lg transition shadow-sm">
                Register
            </button>
        </div>
    </form>
</x-guest-layout>
