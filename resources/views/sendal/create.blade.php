<h2>Tambah Sendal</h2>

<form action="/sendal" method="POST">
@csrf
<input type="text" name="nama_sendal" placeholder="Nama"><br>
<input type="text" name="merk" placeholder="Merk"><br>
<input type="number" name="stok" placeholder="Stok"><br>
<input type="number" name="harga" placeholder="Harga"><br>
<button type="submit">Simpan</button>
</form>