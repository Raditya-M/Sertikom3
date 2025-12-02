<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h1 class="text-xl sm:text-2xl lg:text-3xl xl:text-4xl font-bold text-gray-900 dark:text-gray-100">Dashboard</h1>
                <p class="text-xs sm:text-sm text-gray-600 dark:text-gray-400 mt-1">Welcome back, {{ Auth::user()->name }}!</p>
            </div>
        </div>
    </x-slot>

    {{-- Mobile stats - Stacked vertical --}}
    <div class="lg:hidden space-y-4 mb-5">
        {{-- Tahun Ajar Card --}}
        <div class="bg-white dark:bg-neutral-900 border border-gray-200 dark:border-neutral-800 rounded-xl p-4 shadow-sm">
            <div class="flex items-center justify-between">
                <div class="flex-1">
                    <p class="text-xs font-semibold text-gray-600 dark:text-gray-400 uppercase tracking-wide">Tahun Ajar</p>
                    <h3 class="text-xl sm:text-2xl font-bold text-gray-900 dark:text-gray-100 mt-1">{{ $tahunAjarAktif->kode_tahun_ajar ?? '-' }}</h3>
                    <p class="text-xs font-semibold text-green-600 dark:text-green-400 mt-2 flex items-center gap-1">
                        <span class="w-2 h-2 bg-green-600 dark:bg-green-400 rounded-full"></span> Aktif
                    </p>
                </div>
                <div class="p-2.5 rounded-lg bg-blue-100 dark:bg-blue-900/30 text-blue-600 dark:text-blue-400 flex-shrink-0">
                    <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                    </svg>
                </div>
            </div>
        </div>

        {{-- Jurusan Card --}}
        <div class="bg-white dark:bg-neutral-900 border border-gray-200 dark:border-neutral-800 rounded-xl p-4 shadow-sm">
            <div class="flex items-center justify-between">
                <div class="flex-1">
                    <p class="text-xs font-semibold text-gray-600 dark:text-gray-400 uppercase tracking-wide">Jurusan</p>
                    <h3 class="text-xl sm:text-2xl font-bold text-gray-900 dark:text-gray-100 mt-1">{{ $totalJurusan }}</h3>
                    @if(Auth::user()->role !== 'siswa')
                    <a href="{{ route('jurusan.index') }}" class="text-blue-600 dark:text-blue-400 text-xs font-semibold hover:text-blue-700 dark:hover:text-blue-300 mt-2 inline-flex items-center gap-1 group">
                        Lihat Semua <span class="group-hover:translate-x-1 transition-transform">→</span>
                    </a>
                    @endif
                </div>
                <div class="p-2.5 rounded-lg bg-emerald-100 dark:bg-emerald-900/30 text-emerald-600 dark:text-emerald-400 flex-shrink-0">
                    <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C6.5 6.253 2 10.998 2 17s4.5 10.747 10 10.747c5.5 0 10-4.998 10-10.747S17.5 6.253 12 6.253z" />
                    </svg>
                </div>
            </div>
        </div>

        {{-- Kelas Card --}}
        <div class="bg-white dark:bg-neutral-900 border border-gray-200 dark:border-neutral-800 rounded-xl p-4 shadow-sm">
            <div class="flex items-center justify-between">
                <div class="flex-1">
                    <p class="text-xs font-semibold text-gray-600 dark:text-gray-400 uppercase tracking-wide">Kelas</p>
                    <h3 class="text-xl sm:text-2xl font-bold text-gray-900 dark:text-gray-100 mt-1">{{ $totalKelas }}</h3>
                    @if(Auth::user()->role !== 'siswa')
                    <a href="{{ route('kelas.index') }}" class="text-blue-600 dark:text-blue-400 text-xs font-semibold hover:text-blue-700 dark:hover:text-blue-300 mt-2 inline-flex items-center gap-1 group">
                        Lihat Semua <span class="group-hover:translate-x-1 transition-transform">→</span>
                    </a>
                    @endif
                </div>
                <div class="p-2.5 rounded-lg bg-amber-100 dark:bg-amber-900/30 text-amber-600 dark:text-amber-400 flex-shrink-0">
                    <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                    </svg>
                </div>
            </div>
        </div>

        {{-- Siswa Card --}}
        <div class="bg-white dark:bg-neutral-900 border border-gray-200 dark:border-neutral-800 rounded-xl p-4 shadow-sm">
            <div class="flex items-center justify-between">
                <div class="flex-1">
                    <p class="text-xs font-semibold text-gray-600 dark:text-gray-400 uppercase tracking-wide">Siswa</p>
                    <h3 class="text-xl sm:text-2xl font-bold text-gray-900 dark:text-gray-100 mt-1">{{ $totalSiswa }}</h3>
                    @if(Auth::user()->role !== 'siswa')
                    <a href="{{ route('siswa.index') }}" class="text-blue-600 dark:text-blue-400 text-xs font-semibold hover:text-blue-700 dark:hover:text-blue-300 mt-2 inline-flex items-center gap-1 group">
                        Lihat Semua <span class="group-hover:translate-x-1 transition-transform">→</span>
                    </a>
                    @endif
                </div>
                <div class="p-2.5 rounded-lg bg-rose-100 dark:bg-rose-900/30 text-rose-600 dark:text-rose-400 flex-shrink-0">
                    <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.856-1.487M15 10a3 3 0 11-6 0 3 3 0 016 0zM4.318 20H3c-1.1 0-2-1.1-2-2.469V4.469C1 3.369 1.899 2.5 3.217 2.5h15.566c1.318 0 2.217 0.869 2.217 1.969v13.062c0 1.369-.9 2.469-2.217 2.469h-15.405" />
                    </svg>
                </div>
            </div>
        </div>
    </div>

    {{-- Tablet/Desktop stats grid --}}
    <div class="hidden lg:grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-5 lg:gap-6 mb-5">
        {{-- Tahun Ajar Card --}}
        <div class="bg-white dark:bg-neutral-900 border border-gray-200 dark:border-neutral-800 rounded-xl sm:rounded-2xl p-4 sm:p-5 lg:p-6 shadow-sm">
            <div class="flex items-start justify-between">
                <div class="flex-1">
                    <p class="text-xs font-semibold text-gray-600 dark:text-gray-400 uppercase tracking-wide">Tahun Ajar</p>
                    <h3 class="text-xl sm:text-2xl lg:text-3xl font-bold text-gray-900 dark:text-gray-100 mt-1 sm:mt-2">{{ $tahunAjarAktif->kode_tahun_ajar ?? '-' }}</h3>
                    <p class="text-xs font-semibold text-green-600 dark:text-green-400 mt-2 sm:mt-3 flex items-center gap-1">
                        <span class="w-2 h-2 bg-green-600 dark:bg-green-400 rounded-full"></span> Aktif
                    </p>
                </div>
                <div class="p-2 sm:p-2.5 lg:p-3 rounded-lg sm:rounded-xl bg-blue-100 dark:bg-blue-900/30 text-blue-600 dark:text-blue-400 flex-shrink-0">
                    <svg class="w-4 h-4 sm:w-5 sm:h-5 lg:w-6 lg:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                    </svg>
                </div>
            </div>
        </div>

        {{-- Jurusan Card --}}
        <div class="bg-white dark:bg-neutral-900 border border-gray-200 dark:border-neutral-800 rounded-xl sm:rounded-2xl p-4 sm:p-5 lg:p-6 shadow-sm">
            <div class="flex items-start justify-between">
                <div class="flex-1">
                    <p class="text-xs font-semibold text-gray-600 dark:text-gray-400 uppercase tracking-wide">Jurusan</p>
                    <h3 class="text-xl sm:text-2xl lg:text-3xl font-bold text-gray-900 dark:text-gray-100 mt-1 sm:mt-2">{{ $totalJurusan }}</h3>
                    @if(Auth::user()->role !== 'siswa')
                    <a href="{{ route('jurusan.index') }}" class="text-blue-600 dark:text-blue-400 text-xs font-semibold hover:text-blue-700 dark:hover:text-blue-300 mt-2 sm:mt-3 inline-flex items-center gap-1 group">
                        Lihat Semua <span class="group-hover:translate-x-1 transition-transform">→</span>
                    </a>
                    @endif
                </div>
                <div class="p-2 sm:p-2.5 lg:p-3 rounded-lg sm:rounded-xl bg-emerald-100 dark:bg-emerald-900/30 text-emerald-600 dark:text-emerald-400 flex-shrink-0">
                    <svg class="w-4 h-4 sm:w-5 sm:h-5 lg:w-6 lg:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C6.5 6.253 2 10.998 2 17s4.5 10.747 10 10.747c5.5 0 10-4.998 10-10.747S17.5 6.253 12 6.253z" />
                    </svg>
                </div>
            </div>
        </div>

        {{-- Kelas Card --}}
        <div class="bg-white dark:bg-neutral-900 border border-gray-200 dark:border-neutral-800 rounded-xl sm:rounded-2xl p-4 sm:p-5 lg:p-6 shadow-sm">
            <div class="flex items-start justify-between">
                <div class="flex-1">
                    <p class="text-xs font-semibold text-gray-600 dark:text-gray-400 uppercase tracking-wide">Kelas</p>
                    <h3 class="text-xl sm:text-2xl lg:text-3xl font-bold text-gray-900 dark:text-gray-100 mt-1 sm:mt-2">{{ $totalKelas }}</h3>
                    @if(Auth::user()->role !== 'siswa')
                    <a href="{{ route('kelas.index') }}" class="text-blue-600 dark:text-blue-400 text-xs font-semibold hover:text-blue-700 dark:hover:text-blue-300 mt-2 sm:mt-3 inline-flex items-center gap-1 group">
                        Lihat Semua <span class="group-hover:translate-x-1 transition-transform">→</span>
                    </a>
                    @endif
                </div>
                <div class="p-2 sm:p-2.5 lg:p-3 rounded-lg sm:rounded-xl bg-amber-100 dark:bg-amber-900/30 text-amber-600 dark:text-amber-400 flex-shrink-0">
                    <svg class="w-4 h-4 sm:w-5 sm:h-5 lg:w-6 lg:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                    </svg>
                </div>
            </div>
        </div>

        {{-- Siswa Card --}}
        <div class="bg-white dark:bg-neutral-900 border border-gray-200 dark:border-neutral-800 rounded-xl sm:rounded-2xl p-4 sm:p-5 lg:p-6 shadow-sm">
            <div class="flex items-start justify-between">
                <div class="flex-1">
                    <p class="text-xs font-semibold text-gray-600 dark:text-gray-400 uppercase tracking-wide">Siswa</p>
                    <h3 class="text-xl sm:text-2xl lg:text-3xl font-bold text-gray-900 dark:text-gray-100 mt-1 sm:mt-2">{{ $totalSiswa }}</h3>
                    @if(Auth::user()->role !== 'siswa')
                    <a href="{{ route('siswa.index') }}" class="text-blue-600 dark:text-blue-400 text-xs font-semibold hover:text-blue-700 dark:hover:text-blue-300 mt-2 sm:mt-3 inline-flex items-center gap-1 group">
                        Lihat Semua <span class="group-hover:translate-x-1 transition-transform">→</span>
                    </a>
                    @endif
                </div>
                <div class="p-2 sm:p-2.5 lg:p-3 rounded-lg sm:rounded-xl bg-rose-100 dark:bg-rose-900/30 text-rose-600 dark:text-rose-400 flex-shrink-0">
                    <svg class="w-4 h-4 sm:w-5 sm:h-5 lg:w-6 lg:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.856-1.487M15 10a3 3 0 11-6 0 3 3 0 016 0zM4.318 20H3c-1.1 0-2-1.1-2-2.469V4.469C1 3.369 1.899 2.5 3.217 2.5h15.566c1.318 0 2.217 0.869 2.217 1.969v13.062c0 1.369-.9 2.469-2.217 2.469h-15.405" />
                    </svg>
                </div>
            </div>
        </div>
    </div>

    {{-- Filter section --}}
    <div class="bg-white dark:bg-neutral-900 border border-gray-200 dark:border-neutral-800 rounded-xl sm:rounded-2xl p-4 sm:p-5 lg:p-6 shadow-sm mb-5">
        <h3 class="text-base sm:text-lg font-bold text-gray-900 dark:text-gray-100 mb-3 sm:mb-4">Filter Siswa</h3>
        <form method="GET" class="space-y-4 sm:space-y-0 sm:grid sm:grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
            <div>
                <label class="block text-xs sm:text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1 sm:mb-2">Cari Nama / NISN</label>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Nama atau NISN" class="w-full px-3 py-2 sm:px-4 sm:py-2.5 rounded-lg sm:rounded-xl border border-gray-300 dark:border-neutral-700 dark:bg-neutral-800 dark:text-gray-100 text-gray-900 placeholder-gray-500 dark:placeholder-gray-400 focus:ring-2 focus:ring-blue-500 focus:border-transparent transition shadow-sm text-sm">
            </div>

            <div>
                <label class="block text-xs sm:text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1 sm:mb-2">Filter Kelas</label>
                <select name="kelas" class="w-full px-3 py-2 sm:px-4 sm:py-2.5 rounded-lg sm:rounded-xl border border-gray-300 dark:border-neutral-700 dark:bg-neutral-800 dark:text-gray-100 text-gray-900 focus:ring-2 focus:ring-blue-500 focus:border-transparent transition shadow-sm text-sm">
                    <option value="">Semua Kelas</option>
                    @foreach ($kelas as $k)
                        <option value="{{ $k->id }}" {{ request('kelas') == $k->id ? 'selected' : '' }}>{{ $k->nama_kelas }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-xs sm:text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1 sm:mb-2">Filter Jurusan</label>
                <select name="jurusan" class="w-full px-3 py-2 sm:px-4 sm:py-2.5 rounded-lg sm:rounded-xl border border-gray-300 dark:border-neutral-700 dark:bg-neutral-800 dark:text-gray-100 text-gray-900 focus:ring-2 focus:ring-blue-500 focus:border-transparent transition shadow-sm text-sm">
                    <option value="">Semua Jurusan</option>
                    @foreach ($jurusan as $j)
                        <option value="{{ $j->id }}" {{ request('jurusan') == $j->id ? 'selected' : '' }}>{{ $j->nama_jurusan }}</option>
                    @endforeach
                </select>
            </div>

            <div class="sm:col-span-1 md:col-span-2 lg:col-span-3 flex flex-col sm:flex-row items-center gap-2 sm:gap-3 mt-1 sm:mt-2">
                <button type="submit" class="w-full sm:w-auto px-4 py-2.5 sm:px-5 sm:py-2.5 bg-blue-600 hover:bg-blue-700 text-white font-semibold text-xs sm:text-sm rounded-lg sm:rounded-xl transition-all duration-200 shadow-sm hover:shadow-md">
                    Cari
                </button>
                <a href="{{ route('dashboard') }}" class="w-full sm:w-auto px-4 py-2.5 sm:px-5 sm:py-2.5 bg-gray-200 dark:bg-neutral-800 text-gray-900 dark:text-gray-100 hover:bg-gray-300 dark:hover:bg-neutral-700 font-semibold text-xs sm:text-sm rounded-lg sm:rounded-xl transition-all duration-200 text-center">
                    Reset
                </a>
            </div>
        </form>
    </div>

    {{-- Mobile cards view for students --}}
    <div class="lg:hidden space-y-3 sm:space-y-4 mb-5">
        @foreach ($siswas as $siswa)
        <div class="bg-white dark:bg-neutral-900 border border-gray-200 dark:border-neutral-800 rounded-xl shadow-sm p-3 sm:p-4">
            <div class="flex items-start justify-between mb-2 sm:mb-3">
                <div class="flex-1 min-w-0">
                    <h3 class="font-bold text-base sm:text-lg text-gray-900 dark:text-gray-100 truncate">{{ $siswa->nama_lengkap }}</h3>
                    <p class="text-xs sm:text-sm text-gray-600 dark:text-gray-400 mt-0.5">{{ $siswa->nisn }}</p>
                </div>
                <span class="px-2 py-0.5 sm:px-2 sm:py-1 text-xs font-semibold rounded-full bg-blue-100 text-blue-800 dark:bg-blue-900/30 dark:text-blue-300 whitespace-nowrap ml-2">
                    {{ $siswa->kelas->nama_kelas ?? '-' }}
                </span>
            </div>
            
            <div class="grid grid-cols-2 gap-2 sm:gap-3 mb-2 sm:mb-3">
                <div class="truncate">
                    <p class="text-xs text-gray-500 dark:text-gray-400">Jurusan</p>
                    <p class="text-sm font-medium text-gray-900 dark:text-gray-100 truncate">{{ $siswa->jurusan->nama_jurusan ?? '-' }}</p>
                </div>
                <div class="truncate">
                    <p class="text-xs text-gray-500 dark:text-gray-400">Tahun Ajar</p>
                    <p class="text-sm font-medium text-gray-900 dark:text-gray-100 truncate">{{ $siswa->tahunAjar->kode_tahun_ajar ?? '-' }}</p>
                </div>
            </div>
        </div>
        @endforeach
        
        @if($siswas->isEmpty())
        <div class="bg-white dark:bg-neutral-900 border border-gray-200 dark:border-neutral-800 rounded-xl shadow-sm p-6 sm:p-8 text-center">
            <svg class="w-12 h-12 sm:w-16 sm:h-16 mx-auto text-gray-400 dark:text-gray-600 mb-3 sm:mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <h3 class="text-base sm:text-lg font-semibold text-gray-900 dark:text-gray-100 mb-1 sm:mb-2">Tidak ada siswa ditemukan</h3>
            <p class="text-xs sm:text-sm text-gray-600 dark:text-gray-400 mb-3 sm:mb-4">Coba ubah filter pencarian Anda</p>
            <a href="{{ route('dashboard') }}" class="inline-block px-4 py-2 sm:px-5 sm:py-2.5 bg-gray-200 dark:bg-neutral-800 text-gray-900 dark:text-gray-100 hover:bg-gray-300 dark:hover:bg-neutral-700 font-semibold text-xs sm:text-sm rounded-lg transition-all duration-200">
                Reset Filter
            </a>
        </div>
        @endif
    </div>

    {{-- Desktop table view --}}
    <div class="hidden lg:block bg-white dark:bg-neutral-900 border border-gray-200 dark:border-neutral-800 rounded-xl sm:rounded-2xl shadow-sm overflow-hidden">
        <div class="px-4 py-3 sm:px-5 sm:py-4 lg:px-6 lg:py-4 border-b border-gray-200 dark:border-neutral-800 bg-gray-50 dark:bg-neutral-800/50">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
                <div>
                    <h3 class="text-base font-bold text-gray-900 dark:text-gray-100">Siswa Terbaru</h3>
                    @if($siswas->count() > 0)
                    <p class="text-xs sm:text-sm text-gray-600 dark:text-gray-400 mt-0.5">{{ $siswas->count() }} siswa ditemukan</p>
                    @endif
                </div>
            </div>
        </div>

        @if($siswas->count() > 0)
        <div class="overflow-x-auto">
            <div class="min-w-full inline-block align-middle">
                <table class="w-full text-left text-xs sm:text-sm">
                    <thead>
                        <tr class="bg-gray-50 dark:bg-neutral-800/50 border-b border-gray-200 dark:border-neutral-800">
                            <th class="px-3 py-2.5 sm:px-4 sm:py-3 lg:px-6 lg:py-3 font-bold text-gray-700 dark:text-gray-300 uppercase tracking-wider whitespace-nowrap">Nama</th>
                            <th class="px-3 py-2.5 sm:px-4 sm:py-3 lg:px-6 lg:py-3 font-bold text-gray-700 dark:text-gray-300 uppercase tracking-wider whitespace-nowrap">NISN</th>
                            <th class="px-3 py-2.5 sm:px-4 sm:py-3 lg:px-6 lg:py-3 font-bold text-gray-700 dark:text-gray-300 uppercase tracking-wider whitespace-nowrap">Kelas</th>
                            <th class="px-3 py-2.5 sm:px-4 sm:py-3 lg:px-6 lg:py-3 font-bold text-gray-700 dark:text-gray-300 uppercase tracking-wider whitespace-nowrap">Jurusan</th>
                            <th class="px-3 py-2.5 sm:px-4 sm:py-3 lg:px-6 lg:py-3 font-bold text-gray-700 dark:text-gray-300 uppercase tracking-wider whitespace-nowrap">Tahun Ajar</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 dark:divide-neutral-800">
                        @foreach ($siswas as $siswa)
                        <tr class="hover:bg-gray-50 dark:hover:bg-neutral-800/50 transition-colors duration-150">
                            <td class="px-3 py-2.5 sm:px-4 sm:py-3 lg:px-6 lg:py-4">
                                <div class="font-semibold text-gray-900 dark:text-gray-100 truncate max-w-[150px] sm:max-w-[200px]">{{ $siswa->nama_lengkap }}</div>
                                <div class="text-xs text-gray-500 dark:text-gray-400 mt-0.5 truncate max-w-[150px] sm:max-w-[200px]">{{ $siswa->email ?? '-' }}</div>
                            </td>
                            <td class="px-3 py-2.5 sm:px-4 sm:py-3 lg:px-6 lg:py-4 text-gray-600 dark:text-gray-400 font-medium whitespace-nowrap">{{ $siswa->nisn }}</td>
                            <td class="px-3 py-2.5 sm:px-4 sm:py-3 lg:px-6 lg:py-4">
                                <span class="px-2 py-1 text-xs font-semibold rounded-full bg-blue-100 text-blue-800 dark:bg-blue-900/30 dark:text-blue-300 whitespace-nowrap">
                                    {{ $siswa->kelas->nama_kelas ?? '-' }}
                                </span>
                            </td>
                            <td class="px-3 py-2.5 sm:px-4 sm:py-3 lg:px-6 lg:py-4 text-gray-600 dark:text-gray-400 truncate max-w-[120px] sm:max-w-[150px]">{{ $siswa->jurusan->nama_jurusan ?? '-' }}</td>
                            <td class="px-3 py-2.5 sm:px-4 sm:py-3 lg:px-6 lg:py-4 text-gray-600 dark:text-gray-400 whitespace-nowrap">{{ $siswa->tahunAjar->kode_tahun_ajar ?? '-' }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        @else
        <div class="p-6 sm:p-8 text-center">
            <svg class="w-12 h-12 sm:w-16 sm:h-16 mx-auto text-gray-400 dark:text-gray-600 mb-3 sm:mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <h3 class="text-base sm:text-lg font-semibold text-gray-900 dark:text-gray-100 mb-1 sm:mb-2">Tidak ada siswa ditemukan</h3>
            <p class="text-xs sm:text-sm text-gray-600 dark:text-gray-400 mb-3 sm:mb-4">Coba ubah filter pencarian Anda</p>
            <a href="{{ route('dashboard') }}" class="inline-block px-4 py-2 sm:px-5 sm:py-2.5 bg-gray-200 dark:bg-neutral-800 text-gray-900 dark:text-gray-100 hover:bg-gray-300 dark:hover:bg-neutral-700 font-semibold text-xs sm:text-sm rounded-lg transition-all duration-200">
                Reset Filter
            </a>
        </div>
        @endif
    </div>
</x-app-layout>