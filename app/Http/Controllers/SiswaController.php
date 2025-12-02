<?php

namespace App\Http\Controllers;

use App\Models\Siswa;
use App\Models\Kelas;
use App\Models\KelasDetail;
use App\Models\Jurusan;
use App\Models\TahunAjar;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class SiswaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $siswas = Siswa::latest()->get();
        $kelas = Kelas::all();
        $jurusan = Jurusan::all();

            $search = $request->search;
            $filterKelas = $request->kelas;
            $filterJurusan = $request->jurusan;

            $siswas = Siswa::query()
                ->when($search, function ($q) use ($search) {
                    $q->where('nama_lengkap', 'like', "%$search%")
                    ->orWhere('nisn', 'like', "%$search%");
                })
                ->when($filterKelas, function ($q) use ($filterKelas) {
                    $q->where('kelas_id', $filterKelas);
                })
                ->when($filterJurusan, function ($q) use ($filterJurusan) {
                    $q->whereHas('jurusan', function($qr) use ($filterJurusan) {
                        $qr->where('id', $filterJurusan);
                    });
                })
                ->latest()
                ->paginate(10);

            $kelas = Kelas::all();
            $jurusan = Jurusan::all();


        return view('siswa.index', compact('siswas', 'kelas', 'jurusan'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $kelas = Kelas::all();
        $jurusan = Jurusan::all();
        $tahunAjar = TahunAjar::all();

        return view('siswa.create', compact('kelas', 'jurusan', 'tahunAjar'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
{
    $request->validate([
        'nama_lengkap' => 'required',
        'nisn' => 'required|unique:siswas',
        'kelas_id' => 'required',
        'jurusan_id' => 'required',
        'tahun_ajar_id' => 'required',
        'tanggal_lahir' => 'required|date',
        'jenis_kelamin' => 'required',
        'alamat' => 'required',
    ]);

    DB::transaction(function() use ($request) {

        // 1. Buat siswa baru dan simpen ke variabel $siswa
        $siswa = Siswa::create([
            'nama_lengkap' => $request->nama_lengkap,
            'nisn' => $request->nisn,
            'kelas_id' => $request->kelas_id,
            'jurusan_id' => $request->jurusan_id,
            'tahun_ajar_id' => $request->tahun_ajar_id,
            'tanggal_lahir' => $request->tanggal_lahir,
            'jenis_kelamin' => $request->jenis_kelamin,
            'alamat' => $request->alamat,
            'status' => 'aktif',
        ]);

        // 2. Buat riwayat kelas pertama untuk siswa ini
        KelasDetail::create([
            'siswa_id' => $siswa->id,
            'kelas_id' => $siswa->kelas_id,
            'tahun_ajar_id' => $siswa->tahun_ajar_id,
            'status' => 'aktif',
        ]);

    });

    return redirect()->route('siswa.index')->with('success', 'Siswa berhasil ditambahkan dan riwayat kelas dibuat!');
}


    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $siswa = Siswa::with(['kelas', 'jurusan', 'tahunAjar'])->findOrFail($id);

        $kelas = Kelas::orderBy('level_kelas')->get();

        $kelasSekarang = $siswa->kelas;

        return view('siswa.show', compact('siswa', 'kelas', 'kelasSekarang'));
    }



    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $siswa = Siswa::findOrFail($id);
        $kelas = Kelas::all();
        $jurusan = Jurusan::all();
        $tahunAjar = TahunAjar::all();

        return view('siswa.edit', compact('siswa', 'kelas', 'jurusan', 'tahunAjar'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'nama_lengkap' => 'required',
            'nisn' => 'required',
            'kelas_id' => 'required',
            'jurusan_id' => 'required',
        ]);

        $siswa = Siswa::findOrFail($id);
        $siswa->update($request->all());

        return redirect()->route('siswa.index')->with('success', 'Siswa berhasil diupdate!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $siswa = Siswa::findOrFail($id);
        $siswa->delete();

        return redirect()->route('siswa.index')->with('success', 'Siswa berhasil dihapus!');
    }


}
