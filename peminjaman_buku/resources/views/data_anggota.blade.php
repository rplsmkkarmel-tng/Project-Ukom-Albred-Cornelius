@extends('layouts.app')
    @section('page-title', "Data Anggota")
    @section('content')
    <br>
    <a href="/tambah_anggota">tambah data</a>
    <table border="1" cellpadding="8" cellspacing="8">
        <tr>
            <td>id</td>
            <td>nama</td>
            <td>email</td>
            <td>alamat</td>
            <td>no_telp</td>
            <td>status_aktif</td>
            <td colspan="2">aksi</td>
            <td></td>
        </tr>

        @foreach ($anggota as $item )
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $item->nama }}</td>
            <td>{{ $item->email }}</td>
            <td>{{ $item->alamat }}</td>
            <td>{{ $item->no_telp}}</td>
            <td>{{ $item->status_aktif }}</td>
            <td>
            <form action="/hapus_anggota/ {{ $item->id_anggota }}" method="POST">
                @csrf
                @method('DELETE')
                <button onclick="return confirm('yakin ingin di ahpus?')">HAPUS</button>
            </form>
        </td>
        <td><a href="/edit_data_anggota/{{ $item->id_anggota }}">UBAH</a></td>
        </tr>
        @endforeach

    </table>

@endsection
