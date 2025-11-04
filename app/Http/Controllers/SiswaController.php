<?php

namespace App\Http\Controllers;

use App\Models\Siswa;
use Illuminate\Http\Request;

class SiswaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $siswa=Siswa::all();
        return View('siswa.index', compact('siswa'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return View('siswa.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_siswa' => 'required|string|max:255',
            'nis' => 'required|string|max:20',
            'jenis_kelamin' => 'required|string|max:255',
            'kelas' => 'required|string|max:15',
        
        ]);    

        Siswa::create([
            'nama_siswa' => $request->nama_siswa,
            'nis' => $request->nis,
            'jenis_kelamin' => $request->jenis_kelamin,
            'kelas' => $request->kelas,
        ]);

        return redirect('siswa')->with('success', 'Siswa berhasil ditambahkan!');
    }

    /**
     * Display the specified resource.
     */
    public function show($id_siswa)
    {
        /**
         * Show the form for editing the specified resource.
         */
    }
    
    public function edit($id_siswa)
    {
        $siswa = Siswa::where('id_siswa', $id_siswa)->first();
         return view('siswa/edit', compact('siswa'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, String $id_siswa)
    {
         $siswa = Siswa::where('id_siswa', $id_siswa)
        ->update([
            'nama_siswa' => $request->nama_siswa,
            'nis' => $request->nis,
            'jenis_kelamin' => $request->jenis_kelamin,
            'kelas' => $request->kelas,
        ]);

        if(!$siswa){
            return redirect('/');
        }

        return redirect('siswa')->with('success', 'data siswa berhasil diubah');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id_siswa)
    {
         $id_siswa = Siswa::where('id_siswa', $id_siswa)->delete();
        return redirect('siswa')->with('success', 'siswa berhasil dihapus..');
    }
}
