<?php

namespace App\Http\Controllers;


use App\Models\Buku;
use Illuminate\Http\Request;
class BukuController extends Controller
{
    // TAMPIL DATA BUKU
    public function index()
    {
        $buku = Buku::all();
        return view('data_buku', compact('buku'));
    }

    // TAMPIL FORM INPUT DATA BUKU
    public function create()
    {
        return view('input_buku');
    }

    // SIMPAN DATA BUKU
    public function store(Request $request)
    {
        
    Buku::create([
        'judul_buku' => $request->judul_buku,
        'penulis'    => $request->penulis,
        'penerbit'   => $request->penerbit,
        'tahun'      => $request->tahun,    
        'status_stok'=> $request->status_stok
    ]);

    return redirect('/data_buku')
            ->with('success','Data berhasil disimpan');
    }

    // FORM EDIT DATA
    public function edit($id)
    {
        $buku = Buku::findOrFail($id);
        return view('edit_buku', compact('buku'));
    }

    // UPDATE DATA
    public function update(Request $request, $id)
    {
        $buku = Buku::findOrFail($id);
        $buku->update([
            'judul_buku' => $request->judul_buku,
            'penulis'     => $request->penulis,
            'penerbit'    => $request->penerbit,
            'tahun'       => $request->tahun,
            'stok_buku'   => $request->stok_buku,
            'status_stok' => $request->status_stok
        ]);

        return redirect('/lihat_buku')->with('success', 'Data berhasil diupdate');
    }

    // HAPUS DATA
    public function destroy($id)
    {
        $buku = Buku::findOrFail($id);
    $buku->delete();

    return redirect('/data_buku')
            ->with('success', 'Data berhasil dihapus');
    }
}