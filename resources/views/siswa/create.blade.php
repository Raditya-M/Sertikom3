<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-bold text-3xl text-gray-900 dark:text-gray-100">Tambah Siswa</h2>
            <a href="{{ route('siswa.index') }}" class="text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-gray-100">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </a>
        </div>
    </x-slot>

    <div class="max-w-3xl mx-auto">
        <div class="bg-white dark:bg-neutral-900 border border-gray-200 dark:border-neutral-800 rounded-xl p-6 shadow-sm">
            @if ($errors->any())
                <div class="mb-6 p-4 bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 rounded-lg">
                    <h3 class="text-sm font-bold text-red-800 dark:text-red-200 mb-2">Terjadi Kesalahan</h3>
                    <ul class="text-sm text-red-700 dark:text-red-300 space-y-1">
                        @foreach ($errors->all() as $err)
                            <li>• {{ $err }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('siswa.store') }}" method="POST" class="space-y-6">
                @csrf

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">NISN</label>
                        <input type="text" name="nisn" placeholder="Nomor Induk Siswa Nasional" value="{{ old('nisn') }}" class="w-full px-4 py-2.5 rounded-lg border border-gray-300 dark:border-neutral-700 dark:bg-neutral-800 dark:text-gray-100 text-gray-900 focus:ring-2 focus:ring-blue-500 focus:border-transparent transition shadow-sm">
                        @error('nisn') <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">Nama Lengkap</label>
                        <input type="text" name="nama_lengkap" placeholder="Nama Lengkap Siswa" value="{{ old('nama_lengkap') }}" class="w-full px-4 py-2.5 rounded-lg border border-gray-300 dark:border-neutral-700 dark:bg-neutral-800 dark:text-gray-100 text-gray-900 focus:ring-2 focus:ring-blue-500 focus:border-transparent transition shadow-sm">
                        @error('nama_lengkap') <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">Jenis Kelamin</label>
                        <select name="jenis_kelamin" class="w-full px-4 py-2.5 rounded-lg border border-gray-300 dark:border-neutral-700 dark:bg-neutral-800 dark:text-gray-100 text-gray-900 focus:ring-2 focus:ring-blue-500 focus:border-transparent transition shadow-sm">
                            <option value="">Pilih Jenis Kelamin</option>
                            <option value="laki-laki" {{ old('jenis_kelamin')=='laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                            <option value="perempuan" {{ old('jenis_kelamin')=='perempuan' ? 'selected' : '' }}>Perempuan</option>
                        </select>
                        @error('jenis_kelamin') <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">Tanggal Lahir</label>
                        <input type="date" name="tanggal_lahir" value="{{ old('tanggal_lahir') }}" class="w-full px-4 py-2.5 rounded-lg border border-gray-300 dark:border-neutral-700 dark:bg-neutral-800 dark:text-gray-100 text-gray-900 focus:ring-2 focus:ring-blue-500 focus:border-transparent transition shadow-sm">
                        @error('tanggal_lahir') <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">Alamat</label>
                    <textarea name="alamat" placeholder="Masukkan alamat lengkap" class="w-full px-4 py-2.5 rounded-lg border border-gray-300 dark:border-neutral-700 dark:bg-neutral-800 dark:text-gray-100 text-gray-900 focus:ring-2 focus:ring-blue-500 focus:border-transparent transition shadow-sm h-28" style="resize: none;">{{ old('alamat') }}</textarea>
                    @error('alamat') <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p> @enderror
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">Jurusan</label>
                        <select name="jurusan_id" class="w-full px-4 py-2.5 rounded-lg border border-gray-300 dark:border-neutral-700 dark:bg-neutral-800 dark:text-gray-100 text-gray-900 focus:ring-2 focus:ring-blue-500 focus:border-transparent transition shadow-sm">
                            <option value="">Pilih Jurusan</option>
                            @foreach ($jurusan as $j)
                                <option value="{{ $j->id }}" {{ old('jurusan_id')==$j->id ? 'selected' : '' }}>{{ $j->nama_jurusan }}</option>
                            @endforeach
                        </select>
                        @error('jurusan_id') <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">Kelas</label>
                        <select name="kelas_id" class="w-full px-4 py-2.5 rounded-lg border border-gray-300 dark:border-neutral-700 dark:bg-neutral-800 dark:text-gray-100 text-gray-900 focus:ring-2 focus:ring-blue-500 focus:border-transparent transition shadow-sm">
                            <option value="">Pilih Kelas</option>
                            @foreach ($kelas as $k)
                                <option value="{{ $k->id }}" {{ old('kelas_id')==$k->id ? 'selected' : '' }}>{{ $k->nama_kelas }}</option>
                            @endforeach
                        </select>
                        @error('kelas_id') <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">Tahun Ajar</label>
                    <select name="tahun_ajar_id" class="w-full px-4 py-2.5 rounded-lg border border-gray-300 dark:border-neutral-700 dark:bg-neutral-800 dark:text-gray-100 text-gray-900 focus:ring-2 focus:ring-blue-500 focus:border-transparent transition shadow-sm">
                        <option value="">Pilih Tahun Ajar</option>
                        @foreach ($tahunAjar as $t)
                            <option value="{{ $t->id }}" {{ old('tahun_ajar_id')==$t->id ? 'selected' : '' }}>{{ $t->kode_tahun_ajar }}</option>
                        @endforeach
                    </select>
                    @error('tahun_ajar_id') <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p> @enderror
                </div>

                <div class="flex gap-3 justify-end pt-6 border-t border-gray-200 dark:border-neutral-800">
                    <a href="{{ route('siswa.index') }}" class="px-6 py-2.5 text-gray-700 dark:text-gray-200 bg-gray-200 dark:bg-neutral-800 hover:bg-gray-300 dark:hover:bg-neutral-700 font-bold rounded-lg transition shadow-sm">
                        Batal
                    </a>
                    <button type="submit" class="px-6 py-2.5 bg-blue-600 hover:bg-blue-700 text-white font-bold rounded-lg transition shadow-sm">
                        Simpan Siswa
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
