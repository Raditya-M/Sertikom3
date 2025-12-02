{{-- Student detail page with enhanced styling --}}
<x-app-layout>
    <div class="max-w-7xl mx-auto">
        <!-- Header -->
        <div class="flex items-center justify-between mb-8">
            <div>
                <h1 class="text-3xl font-bold text-gray-900 dark:text-gray-100">Detail Siswa</h1>
                <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">Informasi lengkap siswa</p>
            </div>
            <a href="{{ route('siswa.index') }}" class="p-2 rounded-lg text-gray-600 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-neutral-800 transition-colors">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                </svg>
            </a>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Main Content -->
            <div class="lg:col-span-2 space-y-6">
                <!-- Data Siswa -->
                <div class="bg-white dark:bg-neutral-900 border border-gray-200 dark:border-neutral-800 rounded-2xl p-8 shadow-sm">
                    <div class="flex items-center gap-3 mb-6 pb-4 border-b border-gray-200 dark:border-neutral-800">
                        <div class="w-10 h-10 rounded-lg bg-blue-100 dark:bg-blue-900/30 flex items-center justify-center">
                            <svg class="w-6 h-6 text-blue-600 dark:text-blue-400" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" />
                            </svg>
                        </div>
                        <h2 class="text-xl font-bold text-gray-900 dark:text-gray-100">Data Siswa</h2>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <p class="text-sm font-semibold text-gray-600 dark:text-gray-400">Nama Lengkap</p>
                            <p class="text-lg font-medium text-gray-900 dark:text-gray-100">{{ $siswa->nama_lengkap }}</p>
                        </div>
                        <div>
                            <p class="text-sm font-semibold text-gray-600 dark:text-gray-400">NISN</p>
                            <p class="text-lg font-medium text-gray-900 dark:text-gray-100">{{ $siswa->nisn }}</p>
                        </div>
                        <div>
                            <p class="text-sm font-semibold text-gray-600 dark:text-gray-400">Kelas</p>
                            <p class="text-lg font-medium text-gray-900 dark:text-gray-100">{{ $kelasSekarang->nama_kelas }}</p>
                        </div>
                        <div>
                            <p class="text-sm font-semibold text-gray-600 dark:text-gray-400">Jurusan</p>
                            <p class="text-lg font-medium text-gray-900 dark:text-gray-100">{{ $siswa->jurusan->nama_jurusan }}</p>
                        </div>
                        <div>
                            <p class="text-sm font-semibold text-gray-600 dark:text-gray-400">Tahun Ajar</p>
                            <p class="text-lg font-medium text-gray-900 dark:text-gray-100">{{ $siswa->tahunAjar->kode_tahun_ajar }}</p>
                        </div>
                        <div>
                            <p class="text-sm font-semibold text-gray-600 dark:text-gray-400">Jenis Kelamin</p>
                            <p class="text-lg font-medium text-gray-900 dark:text-gray-100">{{ ucfirst($siswa->jenis_kelamin) }}</p>
                        </div>
                        <div class="col-span-1 md:col-span-2">
                            <p class="text-sm font-semibold text-gray-600 dark:text-gray-400">Alamat</p>
                            <p class="text-base text-gray-900 dark:text-gray-100 leading-relaxed">{{ $siswa->alamat }}</p>
                        </div>
                        <div>
                            <p class="text-sm font-semibold text-gray-600 dark:text-gray-400">Status</p>
                            <span class="inline-block px-3 py-1 text-sm font-bold text-blue-700 dark:text-blue-300 bg-blue-100 dark:bg-blue-900/30 rounded-full">{{ $siswa->status ?? 'Aktif' }}</span>
                        </div>
                    </div>
                </div>

                <!-- Riwayat Kelas -->
                <div class="bg-white dark:bg-neutral-900 border border-gray-200 dark:border-neutral-800 rounded-2xl p-8 shadow-sm">
                    <div class="flex items-center gap-3 mb-6 pb-4 border-b border-gray-200 dark:border-neutral-800">
                        <div class="w-10 h-10 rounded-lg bg-emerald-100 dark:bg-emerald-900/30 flex items-center justify-center">
                            <svg class="w-6 h-6 text-emerald-600 dark:text-emerald-400" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M9 2a1 1 0 000 2h2a1 1 0 100-2H9z" />
                                <path fill-rule="evenodd" d="M4 5a2 2 0 012-2 1 1 0 000-2H2a2 2 0 00-2 2v12a2 2 0 002 2h12a2 2 0 002-2V5a1 1 0 10-2 0v12H4V5zm12-3a1 1 0 100 2 1 1 0 000-2z" clip-rule="evenodd" />
                            </svg>
                        </div>
                        <h2 class="text-xl font-bold text-gray-900 dark:text-gray-100">Riwayat Kelas</h2>
                    </div>
                    <div class="space-y-3">
                        @forelse($siswa->kelasDetails()->with('kelas','tahunAjar')->orderBy('created_at','desc')->get() as $detail)
                            <div class="bg-gray-50 dark:bg-neutral-800 rounded-xl p-4 border border-gray-200 dark:border-neutral-700">
                                <div class="space-y-1">
                                    <p class="text-lg font-semibold text-gray-900 dark:text-gray-100">{{ $detail->kelas->nama_kelas }}</p>
                                    <p class="text-sm text-gray-600 dark:text-gray-400">{{ $detail->tahunAjar->kode_tahun_ajar }}</p>
                                </div>
                                <span class="inline-block px-3 py-1 mt-2 text-sm font-semibold rounded-full {{ $detail->status === 'aktif' ? 'bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-300' : 'bg-gray-200 text-gray-800 dark:bg-neutral-700 dark:text-gray-200' }}">
                                    {{ ucfirst($detail->status) }}
                                </span>
                            </div>
                        @empty
                            <p class="text-gray-600 dark:text-gray-400 py-4 text-center">Belum ada riwayat kelas.</p>
                        @endforelse
                    </div>
                </div>
            </div>

            <!-- Sidebar Actions -->
            <div class="lg:col-span-1">
                <div class="bg-white dark:bg-neutral-900 border border-gray-200 dark:border-neutral-800 rounded-2xl p-6 shadow-sm sticky top-6">
                    <div class="flex items-center gap-3 mb-6 pb-4 border-b border-gray-200 dark:border-neutral-800">
                        <div class="w-10 h-10 rounded-lg bg-purple-100 dark:bg-purple-900/30 flex items-center justify-center">
                            <svg class="w-6 h-6 text-purple-600 dark:text-purple-400" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M13.586 3.586a2 2 0 112.828 2.828l-.793.793-2.828-2.828.793-.793zM11.379 5.793L3 14.172V17h2.828l8.38-8.379-2.83-2.828z" />
                            </svg>
                        </div>
                        <h3 class="text-lg font-bold text-gray-900 dark:text-gray-100">Aksi</h3>
                    </div>

                    <form action="{{ route('siswa.naikKelas', $siswa->id) }}" method="POST" class="space-y-4 mb-6">
                        @csrf
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">Naik Kelas ke:</label>
                            <select name="kelas_baru" class="w-full px-4 py-2.5 rounded-xl border border-gray-300 dark:border-neutral-700 dark:bg-neutral-800 dark:text-gray-100 text-gray-900 focus:ring-2 focus:ring-blue-500 focus:border-transparent transition shadow-sm">
                                <option value="">-- Pilih Kelas Baru --</option>
                                @foreach($kelas as $k)
                                    <option value="{{ $k->id }}">
                                        {{ $k->nama_kelas }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <button type="submit" class="w-full px-4 py-2.5 bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-xl transition-all duration-200 shadow-sm hover:shadow-md">
                            Naik Kelas
                        </button>
                    </form>

                    <div class="space-y-3 pt-6 border-t border-gray-200 dark:border-neutral-800">
                        <a href="{{ route('siswa.edit', $siswa->id) }}" class="flex items-center justify-center px-4 py-2.5 bg-gray-200 dark:bg-neutral-800 hover:bg-gray-300 dark:hover:bg-neutral-700 text-gray-700 dark:text-gray-200 font-semibold rounded-xl transition-all duration-200">
                            <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M13.586 3.586a2 2 0 112.828 2.828l-.793.793-2.828-2.828.793-.793zM11.379 5.793L3 14.172V17h2.828l8.38-8.379-2.83-2.828z" />
                            </svg>
                            Edit Siswa
                        </a>
                        <a href="{{ route('siswa.index') }}" class="flex items-center justify-center px-4 py-2.5 bg-gray-200 dark:bg-neutral-800 hover:bg-gray-300 dark:hover:bg-neutral-700 text-gray-700 dark:text-gray-200 font-semibold rounded-xl transition-all duration-200">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                            </svg>
                            Kembali ke Daftar
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>