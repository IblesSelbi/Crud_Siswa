<?php

namespace App\Http\Controllers;

use App\Models\Guru;
use App\Models\Pelajaran;
use Illuminate\Http\Request;

class PelajaranController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $pelajaran = Pelajaran::all(); // Ambil semua data pelajaran
        $pelajaran = Pelajaran::with('guru')->get(); // Ambil semua data pelajaran
        return view('pelajaran.index', compact('pelajaran'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $guru = Guru::all();
        return view('pelajaran/create', compact('guru'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_pelajaran' => 'required|string|max:255',
            'kode_pelajaran' => 'required|string|max:255',
        ]);

        Pelajaran::create([
            'nama_pelajaran' => $request->nama_pelajaran,
            'kode_pelajaran' => $request->kode_pelajaran,
            'id_guru' => $request->id_guru,
        ]);
        return redirect('pelajaran')->with('success', 'pelajaran Berhasil Ditambah..');

    }

    /**
     * Display the specified resource.
     */
    public function show(Pelajaran $pelajaran)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id_pelajaran)
    {
        $guru = Guru::all();

        $pelajaran = Pelajaran::where('id_pelajaran', $id_pelajaran)->first();

        return view('pelajaran/edit', compact('pelajaran', 'guru'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id_pelajaran)
    {
        $pelajaran = Pelajaran::where('id_pelajaran', $id_pelajaran)->first();

        if (!$pelajaran) {
            return redirect('pelajaran')->with('success', 'pelajaran Gagal Diubah..');
        }


        $request->validate([
            'nama_pelajaran' => 'required|string|max:255',
            'kode_pelajaran' => 'required|string|max:255',
        ]);

        $pelajaran->update([
            'nama_pelajaran' => $request->nama_pelajaran,
            'kode_pelajaran' => $request->kode_pelajaran,
            'id_guru' => $request->id_guru,

        ]);

        return redirect('pelajaran')->with('success', 'Data pelajaran Berhasil Diubah..');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id_pelajaran)
    {
        $id_pelajaran = Pelajaran::where('id_pelajaran', $id_pelajaran)->delete();
        return redirect('pelajaran')->with('success', 'pelajaran berhasil dihapus..');
    }
}