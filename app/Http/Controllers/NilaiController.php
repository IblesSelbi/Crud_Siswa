<?php

namespace App\Http\Controllers;

use App\Models\Siswa;
use App\Models\Guru;
use App\Models\Pelajaran;
use App\Models\Nilai;
use Illuminate\Http\Request;

class NilaiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
   public function index()
{
    $nilai = Nilai::with(['guru', 'siswa', 'pelajaran'])->get();
    // $siswa = Siswa::with('siswa')->get();
    // $pelajaran = Pelajaran::with('guru')->get();
    // $pelajaran = Pelajaran::with('pelajaran')->get();
    return view('nilai.index', compact('nilai'));
}

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $siswa = Siswa::all();
        $guru = Guru::all();
        $pelajaran = Pelajaran::all();

        return view('nilai.create', compact('siswa', 'guru', 'pelajaran'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'id_siswa' => 'required|exists:siswa,id_siswa',
            'id_guru' => 'required|exists:guru,id_guru',
            'id_pelajaran' => 'required|exists:pelajaran,id_pelajaran',
            'nilai_tugas' => 'required|string|max:255',
            'nilai_uts' => 'required|string|max:20',
            'nilai_uas' => 'required|string|max:20',
            'semester' => 'required|string|max:20',
            'tahun_ajaran' => 'required|string|max:20',
        ]);

        Nilai::create([
            'id_siswa' => $request->id_siswa,
            'id_guru' => $request->id_guru,
            'id_pelajaran' => $request->id_pelajaran,
            'nilai_tugas' => $request->nilai_tugas,
            'nilai_uts' => $request->nilai_uts,
            'nilai_uas' => $request->nilai_uas,
            'semester' => $request->semester,
            'tahun_ajaran' => $request->tahun_ajaran,
        ]);

        return redirect('nilai')->with('success', 'Nilai berhasil ditambahkan!');
    }

    /**
     * Display the specified resource.
     */
    public function show($id_nilai)
    {
        $nilai = Nilai::with(['siswa', 'guru', 'pelajaran'])->findOrFail($id_nilai);
        return view('nilai.show', compact('nilai'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id_nilai)
    {
        $nilai = Nilai::findOrFail($id_nilai);
        $siswa = Siswa::all();
        $guru = Guru::all();
        $pelajaran = Pelajaran::all();

        return view('nilai.edit', compact('nilai', 'siswa', 'guru', 'pelajaran'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id_nilai)
    {
        $request->validate([
            'id_siswa' => 'required|exists:siswa,id_siswa',
            'id_guru' => 'required|exists:guru,id_guru',
            'id_pelajaran' => 'required|exists:pelajaran,id_pelajaran',
            'nilai_tugas' => 'required|string|max:255',
            'nilai_uts' => 'required|string|max:20',
            'nilai_uas' => 'required|string|max:20',
            'semester' => 'required|string|max:20',
            'tahun_ajaran' => 'required|string|max:20',
        ]);

        $nilai = Nilai::findOrFail($id_nilai);
        $nilai->update([
            'id_siswa' => $request->id_siswa,
            'id_guru' => $request->id_guru,
            'id_pelajaran' => $request->id_pelajaran,
            'nilai_tugas' => $request->nilai_tugas,
            'nilai_uts' => $request->nilai_uts,
            'nilai_uas' => $request->nilai_uas,
            'semester' => $request->semester,
            'tahun_ajaran' => $request->tahun_ajaran,
        ]);

        return redirect('nilai')->with('success', 'Data nilai berhasil diubah');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id_nilai)
    {
        $nilai = Nilai::findOrFail($id_nilai);
        $nilai->delete();

        return redirect('nilai')->with('success', 'Nilai berhasil dihapus');
    }
}
