<?php

namespace App\Http\Controllers;
use App\Models\anggota;
use Illuminate\Http\Request;

class anggotaController extends Controller
{
    //Tampilkan semua data
    public function index()
    {
        $anggota = Anggota::all();
        return view('data_anggota', compact('anggota'));
    }

    
    // Form tambah data
    public function create()
    {
        return view('input_anggota');
    }

    // Simpan data
    public function store(Request $request)
    {
        Anggota::create($request->all());
        return redirect('/lihat_anggota');
    }

    
    // Hapus data
    public function show(string $id)
    {
        $anggota = Anggota::findOrFail('id_anggota');
        $anggota->delete();
        return redirect('/lihat_anggota');
    }

    // Form edit
    public function edit(string $id)
    {
        $anggota = Anggota::findOrFail('id_anggota');
        return view('edit_anggota', compact('anggota'));
    }

    
 // Update data
    public function update(Request $request, string $id)
    {
        $anggota = Anggota::findOrFail('id_anggota');
        $anggota->update($request->all());
        return redirect('/lihat_anggota');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
