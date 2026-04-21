<h2>Data Sendal</h2>
<a href="/sendal/create">Tambah Data</a>

<table border="1">
<tr>
    <th>Nama</th>
    <th>Merk</th>
    <th>Stok</th>
    <th>Harga</th>
    <th>Aksi</th>
</tr>

@foreach($sendal as $s)
<tr>
    <td>{{ $s->nama_sendal }}</td>
    <td>{{ $s->merk }}</td>
    <td>{{ $s->stok }}</td>
    <td>{{ $s->harga }}</td>
    <td>
        <a href="/sendal/{{ $s->id }}/edit">Edit</a>
        <form action="/sendal/{{ $s->id }}" method="POST">
            @csrf
            @method('DELETE')
            <button type="submit">Hapus</button>
        </form>
    </td>
</tr>
@endforeach
</table>