<?php

namespace App\Http\Controllers;

use App\Models\Jurusan;
use App\Models\Kelas;
use App\Models\Siswa;
use App\Models\TahunAjar;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $siswas = Siswa::all();
        $tahunAjarAktif = TahunAjar::latest()->first();
        $totalJurusan = Jurusan::count();
        $totalKelas = Kelas::count();
        $totalSiswa = Siswa::count();
        $kelas = Kelas::all();
        $jurusan = Jurusan::all();


        $search = $request->search;
    $kelasFilter = $request->kelas;
    $jurusanFilter = $request->jurusan;

    $siswas = Siswa::with(['kelas', 'jurusan'])
        ->when($search, function ($q) use ($search) {
            $q->where('nama_lengkap', 'like', "%$search%")
              ->orWhere('nisn', 'like', "%$search%");
        })
        ->when($kelasFilter, function ($q) use ($kelasFilter) {
            $q->where('kelas_id', $kelasFilter);
        })
        ->when($jurusanFilter, function ($q) use ($jurusanFilter) {
            $q->where('jurusan_id', $jurusanFilter);
        })
        ->take(10) // biar ga full table di dashboard
        ->get();

        return view('dashboard', compact('siswas', 'totalKelas', 'totalSiswa', 'totalJurusan', 'tahunAjarAktif', 'kelas', 'jurusan'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
