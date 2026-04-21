<h2>Edit Sendal</h2>

<form action="/sendal/{{ $sendal->id }}" method="POST">
@csrf
@method('PUT')

<input type="text" name="nama_sendal" value="{{ $sendal->nama_sendal }}"><br>
<input type="text" name="merk" value="{{ $sendal->merk }}"><br>
<input type="number" name="stok" value="{{ $sendal->stok }}"><br>
<input type="number" name="harga" value="{{ $sendal->harga }}"><br>

<button type="submit">Update</button>
</form>