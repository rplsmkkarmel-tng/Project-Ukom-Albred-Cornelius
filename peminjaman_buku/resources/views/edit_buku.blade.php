@extends('layouts.app')

@section('page-title', 'Edit Data Buku')

@section('content')
<h1>Edit Data Buku</h1>
<form action="{{ url('/update_data_buku/' . $buku->id_buku) }}" method="POST">
    @csrf
    @method('PUT')

    <div>
        <label for="judul">Judul Buku</label>
        <input type="text" name="judul_buku" id="judul" value="{{ old('judul', $buku->judul_buku) }}" required>
    </div>

    <div>
        <label for="penulis">Penulis</label>
        <input type="text" name="penulis" id="penulis" value="{{ old('penulis', $buku->penulis) }}" required>
    </div>

    <div>
        <label for="penerbit">Penerbit</label>
        <input type="text" name="penerbit" id="penerbit" value="{{ old('penerbit', $buku->penerbit) }}" required>
    </div>

    <div>
        <label for="tahun">Tahun</label>
        <input type="number" name="tahun" id="tahun_terbit" value="{{ old('tahun_terbit', $buku->tahun_terbit) }}" min="1000" max="{{ date('Y') }}" required>
    </div>

    <div>
        <label for="stok">Stok Buku</label>
        <input type="number" name="setatus_stok" id="stok" value="{{ old('stok', $buku->stok) }}" min="0" required>
    </div>

    <div>
        <button type="submit">Ubah</button>
        <a href="{{ url('/data_buku') }}">Batal</a>
    </div>
</form>
@endsection