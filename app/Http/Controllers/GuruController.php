<?php

namespace App\Http\Controllers;

use App\Models\Guru;
use Illuminate\Http\Request;

class GuruController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $guru=Guru::all();
        return View('guru.index', compact('guru'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // dd("test");
        return View('guru.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            // ='id_guru' => 'required|string|unique:guru,id_guru',
            'nama_guru' => 'required|string|max:255',
            'nip' => 'required|string|max:20',
            'email' => 'required|email|max:255',
            'no_hp' => 'required|string|max:15',
            'alamat' => 'required|string|max:255',
        
        ]);    

        Guru::create([
            //'id_guru' => $request->id_guru,
            'nama_guru' => $request->nama_guru,
            'nip' => $request->nip,
            'email' => $request->email,
            'no_hp' => $request->no_hp,
            'alamat' => $request->alamat,
        ]);

        return redirect('guru')->with('success', 'Guru berhasil ditambahkan!');

    }

    /**
     * Display the specified resource.
     */
    public function show(Guru $kategory)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id_guru)
    {
         //dd("test");
         $guru = Guru::where('id_guru', $id_guru)->first();
         return view('guru/edit', compact('guru'));
 
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, String $id_guru)
    {
        $guru = Guru::where('id_guru', $id_guru)
        ->update([
            // 'id_guru' => $request->id_guru,
            'nama_guru' => $request->nama_guru,
            'nip' => $request->nip,
            'email' => $request->email,
            'no_hp' => $request->no_hp,
            'alamat' => $request->alamat,
        ]);

        if(!$guru){
            return redirect('/');
        }

        return redirect('guru')->with('success', 'data guru berhasil diubah');

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id_guru)
    {
        $id_guru = Guru::where('id_guru', $id_guru)->delete();
        return redirect('guru')->with('success', 'Kategory berhasil dihapus..');

    }
}


