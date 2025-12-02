{{-- Modern kelas edit form with enhanced styling --}}
<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-3xl sm:text-4xl font-bold text-gray-900 dark:text-gray-100">
                    Edit Kelas
                </h2>
                <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">Perbarui informasi kelas</p>
            </div>
            <a href="{{ route('kelas.index') }}" class="p-2 rounded-lg text-gray-600 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-neutral-800 transition-colors">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </a>
        </div>
    </x-slot>

    <div class="max-w-2xl mx-auto">
        <div class="bg-white dark:bg-neutral-900 border border-gray-200 dark:border-neutral-800 rounded-2xl p-8 shadow-sm">
            <form action="{{ route('kelas.update', $kelas->id) }}" method="POST" class="space-y-6">
                @csrf
                @method('PUT')

                <div>
                    <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">Level Kelas</label>
                    <input type="text" name="level_kelas" placeholder="Contoh: X, XI, XII" value="{{ old('level_kelas', $kelas->level_kelas) }}" class="w-full px-4 py-2.5 rounded-xl border border-gray-300 dark:border-neutral-700 dark:bg-neutral-800 dark:text-gray-100 text-gray-900 placeholder-gray-500 dark:placeholder-gray-400 focus:ring-2 focus:ring-blue-500 focus:border-transparent transition shadow-sm">
                    @error('level_kelas')
                        <p class="mt-2 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">Nama Kelas</label>
                    <input type="text" name="nama_kelas" placeholder="Masukkan nama kelas" value="{{ old('nama_kelas', $kelas->nama_kelas) }}" class="w-full px-4 py-2.5 rounded-xl border border-gray-300 dark:border-neutral-700 dark:bg-neutral-800 dark:text-gray-100 text-gray-900 placeholder-gray-500 dark:placeholder-gray-400 focus:ring-2 focus:ring-blue-500 focus:border-transparent transition shadow-sm">
                    @error('nama_kelas')
                        <p class="mt-2 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">Jurusan</label>
                    <select name="jurusan_id" class="w-full px-4 py-2.5 rounded-xl border border-gray-300 dark:border-neutral-700 dark:bg-neutral-800 dark:text-gray-100 text-gray-900 focus:ring-2 focus:ring-blue-500 focus:border-transparent transition shadow-sm">
                        @foreach ($jurusan as $j)
                            <option value="{{ $j->id }}" {{ old('jurusan_id', $kelas->jurusan_id) == $j->id ? 'selected' : '' }}>{{ $j->nama_jurusan }}</option>
                        @endforeach
                    </select>
                    @error('jurusan_id')
                        <p class="mt-2 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex gap-3 justify-end pt-6 border-t border-gray-200 dark:border-neutral-800">
                    <a href="{{ route('kelas.index') }}" class="px-6 py-2.5 text-gray-700 dark:text-gray-200 bg-gray-200 dark:bg-neutral-800 hover:bg-gray-300 dark:hover:bg-neutral-700 font-semibold rounded-xl transition-all duration-200">
                        Batal
                    </a>
                    <button type="submit" class="px-6 py-2.5 bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-xl transition-all duration-200 shadow-sm hover:shadow-md">
                        Update Kelas
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>