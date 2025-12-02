<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\KelasDetail;
use App\Models\Kelas;
use App\Models\TahunAjar;
use App\Models\Siswa;
use Illuminate\Support\Facades\DB;

class KelasDetailController extends Controller
{
    // Detail Siswa + data kelas
    public function showSiswa($id)
    {
        $siswa = Siswa::with('jurusan', 'tahunAjar')->findOrFail($id);
        $kelasSekarang = $siswa->kelas; // relasi kelas aktif
        $kelas = Kelas::where('jurusan_id', $siswa->jurusan_id)
                      ->where('level_kelas', '>', $kelasSekarang->level_kelas)
                      ->orderBy('level_kelas','asc')
                      ->get();

        return view('siswa.detail', compact('siswa','kelasSekarang','kelas'));
    }

    // Naik Kelas
    public function naikKelas(Request $request, $siswaId)
    {
        $request->validate([
            'kelas_baru' => 'required|exists:kelas,id'
        ]);

        DB::transaction(function() use ($siswaId, $request) {
            $siswa = Siswa::findOrFail($siswaId);
            $kelasBaru = Kelas::findOrFail($request->kelas_baru);

            // Ambil tahun ajar berikutnya
            $tahunAjarBerikutnya = TahunAjar::where('id', '>', $siswa->tahun_ajar_id)
                                            ->orderBy('id','asc')
                                            ->first();

            if (!$tahunAjarBerikutnya) {
                throw new \Exception("Tidak ada tahun ajar berikutnya.");
            }

            // Set semua riwayat kelas sebelumnya menjadi nonaktif
            KelasDetail::where('siswa_id', $siswa->id)
                        ->where('status','aktif')
                        ->update(['status'=>'nonaktif']);

            // Tambahkan kelas baru sebagai aktif
            KelasDetail::create([
                'siswa_id' => $siswa->id,
                'kelas_id' => $kelasBaru->id,
                'tahun_ajar_id' => $tahunAjarBerikutnya->id,
                'status' => 'aktif',
            ]);

            // Update data siswa sekarang
            $siswa->kelas_id = $kelasBaru->id;
            $siswa->tahun_ajar_id = $tahunAjarBerikutnya->id;
            $siswa->save();
        });

        return redirect()->route('siswa.index')->with('success','Siswa berhasil naik kelas.');
    }
}
