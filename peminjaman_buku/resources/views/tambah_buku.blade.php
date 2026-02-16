<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>input buku</title>
</head>
<body>
    <form action="simpan_buku">
        @csrf
        <h1>tambah buku</h1>
    <div>
        <label>judul buku</label>
        <input type="text" name="judul_buku" id="" maxlength="200" minlength="1">
    </div>

    <div>
        <label>penulis</label>
        <input type="text" name="penulis" id="" maxlength="200" minlength="3">
    </div>

    <div>
        <label>penerbit</label>
        <input type="text" name="penerbit" id="" maxlength="200" minlength="3">
    </div>

    <div>
        <label>tahun</label>
        <input type="text" name="tahun" id="" maxlength="200" minlength="4">
    </div>

    <div>
        <label>stok buku</label>
        <input type="text" name="stok_buku" id="" maxlength="200" minlength="1">
    </div>

    <div>
        <button type="submit">simpan</button>
        <button type="reset">batal</button>
    </div>
    </form>
</body>
</html>