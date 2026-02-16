<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>cornel</title>
</head>
<body>
    <form action="simpan_buku" method="POST">
        @csrf  
        <h1>input_buku</h1>
         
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
            <input type="text" name="penerbit" id="" maxlength="100" minlength="3">
        </div>

        <div>
            <label>tahun</label>
            <input type="text" name="tahun" id="" maxlength="4" minlength="4">
        </div>

        <div>
            <label>setatus_stok</label>
            <input type="number" name="status_stok" id="">
        </div>

        <button type="submit">simpan</button>
        <button type="reset">batal</button>

    </form>
</body>
</html>