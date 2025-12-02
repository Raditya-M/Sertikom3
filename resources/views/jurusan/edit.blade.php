<x-app-layout>
    <x-slot name="header">
        <!-- Enhanced header with better hierarchy and improved spacing -->
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-3xl sm:text-4xl font-bold text-gray-900 dark:text-gray-100">Edit Jurusan</h1>
                <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">Update study program details</p>
            </div>
            <a href="{{ route('jurusan.index') }}" class="p-2 rounded-lg text-gray-600 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-neutral-800 transition-colors">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </a>
        </div>
    </x-slot>

    <!-- Better container with max-width and improved card styling -->
    <div class="max-w-2xl mx-auto">
        <div class="bg-white dark:bg-neutral-900 border border-gray-200 dark:border-neutral-800 rounded-2xl p-8 shadow-sm">
            <form action="{{ route('jurusan.update', $jurusan->id) }}" method="POST" class="space-y-6">
                @csrf
                @method('PUT')

                <!-- Improved form field styling with better spacing and focus states -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">Kode Jurusan</label>
                    <input type="text" name="kode_jurusan" placeholder="e.g. RPL" value="{{ old('kode_jurusan', $jurusan->kode_jurusan) }}" class="w-full px-4 py-2.5 rounded-xl border border-gray-300 dark:border-neutral-700 dark:bg-neutral-800 dark:text-gray-100 text-gray-900 placeholder-gray-500 dark:placeholder-gray-400 focus:ring-2 focus:ring-blue-500 focus:border-transparent transition shadow-sm">
                    @error('kode_jurusan')
                        <p class="mt-2 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">Nama Jurusan</label>
                    <input type="text" name="nama_jurusan" placeholder="e.g. Rekayasa Perangkat Lunak" value="{{ old('nama_jurusan', $jurusan->nama_jurusan) }}" class="w-full px-4 py-2.5 rounded-xl border border-gray-300 dark:border-neutral-700 dark:bg-neutral-800 dark:text-gray-100 text-gray-900 placeholder-gray-500 dark:placeholder-gray-400 focus:ring-2 focus:ring-blue-500 focus:border-transparent transition shadow-sm">
                    @error('nama_jurusan')
                        <p class="mt-2 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Enhanced button container with better spacing and improved button styling -->
                <div class="flex gap-3 justify-end pt-6 border-t border-gray-200 dark:border-neutral-800">
                    <a href="{{ route('jurusan.index') }}" class="px-6 py-2.5 text-gray-700 dark:text-gray-200 bg-gray-200 dark:bg-neutral-800 hover:bg-gray-300 dark:hover:bg-neutral-700 font-semibold rounded-xl transition-all duration-200">
                        Cancel
                    </a>
                    <button type="submit" class="px-6 py-2.5 bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-xl transition-all duration-200 shadow-sm hover:shadow-md">
                        Update Jurusan
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
