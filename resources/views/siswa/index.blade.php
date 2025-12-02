<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h2 class="font-bold text-2xl sm:text-3xl text-gray-900 dark:text-gray-100">Data Siswa</h2>
                <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">Kelola data siswa sekolah</p>
            </div>
            <a href="{{ route('siswa.create') }}" class="inline-flex items-center justify-center gap-2 px-4 py-2.5 sm:px-6 bg-blue-600 hover:bg-blue-700 text-white font-bold text-sm rounded-lg transition shadow-sm w-full sm:w-auto">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                <span>Tambah Siswa</span>
            </a>
        </div>
    </x-slot>

    {{-- Filters --}}
    <form method="GET" action="{{ route('siswa.index') }}" class="mb-6">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mb-4">
            <div>
                <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">Cari Nama / NISN</label>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Nama atau NISN" class="w-full px-4 py-2.5 rounded-lg border border-gray-300 dark:border-neutral-700 dark:bg-neutral-800 dark:text-gray-100 text-gray-900 focus:ring-2 focus:ring-blue-500 focus:border-transparent transition shadow-sm">
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">Kelas</label>
                <select name="kelas" class="w-full px-4 py-2.5 rounded-lg border border-gray-300 dark:border-neutral-700 dark:bg-neutral-800 dark:text-gray-100 text-gray-900 focus:ring-2 focus:ring-blue-500 focus:border-transparent transition shadow-sm">
                    <option value="">Semua Kelas</option>
                    @foreach ($kelas as $k)
                        <option value="{{ $k->id }}" {{ request('kelas') == $k->id ? 'selected' : '' }}>{{ $k->nama_kelas }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">Jurusan</label>
                <select name="jurusan" class="w-full px-4 py-2.5 rounded-lg border border-gray-300 dark:border-neutral-700 dark:bg-neutral-800 dark:text-gray-100 text-gray-900 focus:ring-2 focus:ring-blue-500 focus:border-transparent transition shadow-sm">
                    <option value="">Semua Jurusan</option>
                    @foreach ($jurusan as $j)
                        <option value="{{ $j->id }}" {{ request('jurusan') == $j->id ? 'selected' : '' }}>{{ $j->nama_jurusan }}</option>
                    @endforeach
                </select>
            </div>

            <div class="flex items-end gap-2">
                <button type="submit" class="w-full px-4 py-2.5 bg-blue-600 hover:bg-blue-700 text-white font-bold text-sm rounded-lg transition shadow-sm">
                    Terapkan Filter
                </button>
                <a href="{{ route('siswa.index') }}" class="w-full px-4 py-2.5 bg-gray-200 dark:bg-neutral-800 text-gray-900 dark:text-gray-100 hover:bg-gray-300 dark:hover:bg-neutral-700 font-bold text-sm rounded-lg transition shadow-sm text-center">
                    Reset
                </a>
            </div>
        </div>
    </form>

    {{-- Mobile Cards View --}}
    <div class="lg:hidden space-y-4">
        @foreach ($siswas as $siswa)
        <div class="bg-white dark:bg-neutral-900 border border-gray-200 dark:border-neutral-800 rounded-xl shadow-sm p-4">
            <div class="flex items-start justify-between mb-3">
                <div>
                    <h3 class="font-bold text-lg text-gray-900 dark:text-gray-100">{{ $siswa->nama_lengkap }}</h3>
                    <p class="text-sm text-gray-600 dark:text-gray-400">{{ $siswa->nisn }}</p>
                </div>
                <div class="flex items-center gap-1">
                    <span class="px-2 py-1 text-xs font-semibold rounded-full {{ $siswa->jenis_kelamin == 'laki-laki' ? 'bg-blue-100 text-blue-800 dark:bg-blue-900/30 dark:text-blue-300' : 'bg-pink-100 text-pink-800 dark:bg-pink-900/30 dark:text-pink-300' }}">
                        {{ ucfirst($siswa->jenis_kelamin) }}
                    </span>
                </div>
            </div>

            <div class="grid grid-cols-2 gap-3 mb-4">
                <div>
                    <p class="text-xs text-gray-500 dark:text-gray-400">Tanggal Lahir</p>
                    <p class="text-sm font-medium text-gray-900 dark:text-gray-100">{{ $siswa->tanggal_lahir ? $siswa->tanggal_lahir->format('d/m/Y') : '-' }}</p>
                </div>
                <div>
                    <p class="text-xs text-gray-500 dark:text-gray-400">Kelas</p>
                    <p class="text-sm font-medium text-gray-900 dark:text-gray-100">{{ $siswa->kelas->nama_kelas ?? '-' }}</p>
                </div>
                <div>
                    <p class="text-xs text-gray-500 dark:text-gray-400">Jurusan</p>
                    <p class="text-sm font-medium text-gray-900 dark:text-gray-100">{{ $siswa->jurusan->nama_jurusan ?? '-' }}</p>
                </div>
                <div>
                    <p class="text-xs text-gray-500 dark:text-gray-400">Status</p>
                    <p class="text-sm font-medium text-gray-900 dark:text-gray-100">{{ $siswa->status ?? 'Aktif' }}</p>
                </div>
            </div>

            <div class="flex items-center justify-between pt-3 border-t border-gray-200 dark:border-neutral-800">
                <div class="flex items-center gap-2">
                    <a href="{{ route('siswa.show', $siswa->id) }}" class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-gray-100 dark:bg-neutral-800 hover:bg-gray-200 dark:hover:bg-neutral-700 text-gray-700 dark:text-gray-200 transition" title="Detail">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                        </svg>
                    </a>
                    <a href="{{ route('siswa.edit', $siswa->id) }}" class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-blue-100 dark:bg-blue-900/20 hover:bg-blue-200 dark:hover:bg-blue-900/40 text-blue-700 dark:text-blue-300 transition" title="Edit">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                        </svg>
                    </a>
                </div>
                <form action="{{ route('siswa.destroy', $siswa->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus siswa ini?')" class="inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-red-100 dark:bg-red-900/20 hover:bg-red-200 dark:hover:bg-red-900/40 text-red-700 dark:text-red-300 transition" title="Hapus">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                        </svg>
                    </button>
                </form>
            </div>
        </div>
        @endforeach
    </div>

    {{-- Desktop Table View --}}
    <div class="hidden lg:block bg-white dark:bg-neutral-900 border border-gray-200 dark:border-neutral-800 rounded-xl shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead>
                    <tr class="bg-gray-50 dark:bg-neutral-800/50 border-b border-gray-200 dark:border-neutral-800">
                        <th class="px-6 py-3 text-xs font-bold text-gray-700 dark:text-gray-300 uppercase tracking-wider">Nama</th>
                        <th class="px-6 py-3 text-xs font-bold text-gray-700 dark:text-gray-300 uppercase tracking-wider">NISN</th>
                        <th class="px-6 py-3 text-xs font-bold text-gray-700 dark:text-gray-300 uppercase tracking-wider">Gender</th>
                        <th class="px-6 py-3 text-xs font-bold text-gray-700 dark:text-gray-300 uppercase tracking-wider">Lahir</th>
                        <th class="px-6 py-3 text-xs font-bold text-gray-700 dark:text-gray-300 uppercase tracking-wider">Kelas</th>
                        <th class="px-6 py-3 text-xs font-bold text-gray-700 dark:text-gray-300 uppercase tracking-wider">Jurusan</th>
                        <th class="px-6 py-3 text-xs font-bold text-gray-700 dark:text-gray-300 uppercase tracking-wider">Status</th>
                        <th class="px-6 py-3 text-center text-xs font-bold text-gray-700 dark:text-gray-300 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 dark:divide-neutral-800">
                    @foreach ($siswas as $siswa)
                    <tr class="hover:bg-gray-50 dark:hover:bg-neutral-800/50 transition">
                        <td class="px-6 py-4">
                            <div class="font-semibold text-gray-900 dark:text-gray-100">{{ $siswa->nama_lengkap }}</div>
                            <div class="text-xs text-gray-500 dark:text-gray-400 mt-1">{{ $siswa->alamat ? Str::limit($siswa->alamat, 30) : '-' }}</div>
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-600 dark:text-gray-400">{{ $siswa->nisn }}</td>
                        <td class="px-6 py-4">
                            <span class="px-2 py-1 text-xs font-semibold rounded-full {{ $siswa->jenis_kelamin == 'laki-laki' ? 'bg-blue-100 text-blue-800 dark:bg-blue-900/30 dark:text-blue-300' : 'bg-pink-100 text-pink-800 dark:bg-pink-900/30 dark:text-pink-300' }}">
                                {{ ucfirst($siswa->jenis_kelamin) }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-600 dark:text-gray-400">{{ $siswa->tanggal_lahir ? $siswa->tanggal_lahir->format('d/m/Y') : '-' }}</td>
                        <td class="px-6 py-4 text-sm text-gray-600 dark:text-gray-400">{{ $siswa->kelas->nama_kelas ?? '-' }}</td>
                        <td class="px-6 py-4 text-sm text-gray-600 dark:text-gray-400">{{ $siswa->jurusan->nama_jurusan ?? '-' }}</td>
                        <td class="px-6 py-4">
                            <span class="px-2 py-1 text-xs font-semibold rounded-full {{ ($siswa->status ?? 'aktif') == 'aktif' ? 'bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-300' : 'bg-gray-100 text-gray-800 dark:bg-gray-900/30 dark:text-gray-300' }}">
                                {{ ucfirst($siswa->status ?? 'aktif') }}
                            </span>
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex items-center justify-center gap-2">
                                <a href="{{ route('siswa.show', $siswa->id) }}" class="inline-flex items-center px-3 py-1.5 rounded-lg bg-gray-100 dark:bg-neutral-800 hover:bg-gray-200 dark:hover:bg-neutral-700 text-gray-700 dark:text-gray-200 text-xs font-bold transition" title="Detail">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                    </svg>
                                </a>
                                <a href="{{ route('siswa.edit', $siswa->id) }}" class="inline-flex items-center px-3 py-1.5 rounded-lg bg-blue-100 dark:bg-blue-900/20 hover:bg-blue-200 dark:hover:bg-blue-900/40 text-blue-700 dark:text-blue-300 text-xs font-bold transition" title="Edit">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                    </svg>
                                </a>
                                <form action="{{ route('siswa.destroy', $siswa->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus siswa ini?')" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="inline-flex items-center px-3 py-1.5 rounded-lg bg-red-100 dark:bg-red-900/20 hover:bg-red-200 dark:hover:bg-red-900/40 text-red-700 dark:text-red-300 text-xs font-bold transition" title="Hapus">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                        </svg>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    {{-- Pagination --}}
    @if ($siswas->hasPages())
    <div class="mt-6">
        {{ $siswas->links() }}
    </div>
    @endif

    {{-- Empty State --}}
    @if ($siswas->isEmpty())
    <div class="bg-white dark:bg-neutral-900 border border-gray-200 dark:border-neutral-800 rounded-xl shadow-sm p-8 text-center">
        <svg class="w-16 h-16 mx-auto text-gray-400 dark:text-gray-600 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
        </svg>
        <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100 mb-2">Tidak ada data siswa</h3>
        <p class="text-gray-600 dark:text-gray-400 mb-4">Mulai tambahkan siswa baru untuk mengelola data</p>
        <a href="{{ route('siswa.create') }}" class="inline-flex items-center gap-2 px-6 py-2.5 bg-blue-600 hover:bg-blue-700 text-white font-bold text-sm rounded-lg transition shadow-sm">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
            </svg>
            Tambah Siswa Pertama
        </a>
    </div>
    @endif
</x-app-layout>