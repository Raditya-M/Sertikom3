<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-bold text-3xl text-gray-900 dark:text-gray-100">Tambah User</h2>
            <a href="{{ route('user-management.index') }}" class="text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-gray-100">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </a>
        </div>
    </x-slot>

    <div class="max-w-2xl mx-auto">
        <div class="bg-white dark:bg-neutral-900 border border-gray-200 dark:border-neutral-800 rounded-xl p-6 shadow-sm">
            <form action="{{ route('user-management.store') }}" method="POST" class="space-y-6">
                @csrf

                <div>
                    <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">Nama</label>
                    <input type="text" name="name" placeholder="Masukkan nama user" value="{{ old('name') }}" class="w-full px-4 py-2.5 rounded-lg border border-gray-300 dark:border-neutral-700 dark:bg-neutral-800 dark:text-gray-100 text-gray-900 focus:ring-2 focus:ring-blue-500 focus:border-transparent transition shadow-sm">
                    @error('name') <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">Email</label>
                    <input type="email" name="email" placeholder="Masukkan email" value="{{ old('email') }}" class="w-full px-4 py-2.5 rounded-lg border border-gray-300 dark:border-neutral-700 dark:bg-neutral-800 dark:text-gray-100 text-gray-900 focus:ring-2 focus:ring-blue-500 focus:border-transparent transition shadow-sm">
                    @error('email') <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">Password</label>
                    <input type="password" name="password" placeholder="Masukkan password" class="w-full px-4 py-2.5 rounded-lg border border-gray-300 dark:border-neutral-700 dark:bg-neutral-800 dark:text-gray-100 text-gray-900 focus:ring-2 focus:ring-blue-500 focus:border-transparent transition shadow-sm">
                    @error('password') <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">Konfirmasi Password</label>
                    <input type="password" name="password_confirmation" placeholder="Konfirmasi password" class="w-full px-4 py-2.5 rounded-lg border border-gray-300 dark:border-neutral-700 dark:bg-neutral-800 dark:text-gray-100 text-gray-900 focus:ring-2 focus:ring-blue-500 focus:border-transparent transition shadow-sm">
                    @error('password_confirmation') <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">Role</label>
                    <select name="role" class="w-full px-4 py-2.5 rounded-lg border border-gray-300 dark:border-neutral-700 dark:bg-neutral-800 dark:text-gray-100 text-gray-900 focus:ring-2 focus:ring-blue-500 focus:border-transparent transition shadow-sm">
                        <option value="">Pilih Role</option>
                        <option value="admin" {{ old('role')=='admin' ? 'selected' : '' }}>Admin</option>
                        <option value="guru" {{ old('role')=='guru' ? 'selected' : '' }}>Guru</option>
                        <option value="siswa" {{ old('role')=='siswa' ? 'selected' : '' }}>Siswa</option>
                    </select>
                    @error('role') <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p> @enderror
                </div>

                <div class="flex gap-3 justify-end pt-6 border-t border-gray-200 dark:border-neutral-800">
                    <a href="{{ route('user-management.index') }}" class="px-6 py-2.5 text-gray-700 dark:text-gray-200 bg-gray-200 dark:bg-neutral-800 hover:bg-gray-300 dark:hover:bg-neutral-700 font-bold rounded-lg transition shadow-sm">
                        Batal
                    </a>
                    <button type="submit" class="px-6 py-2.5 bg-blue-600 hover:bg-blue-700 text-white font-bold rounded-lg transition shadow-sm">
                        Simpan User
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
