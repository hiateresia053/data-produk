
<h1>Tambah Produk</h1>

<form action="{{ route('products.store') }}" method="POST">
    @csrf
    <input type="text" name="name" placeholder="Nama Produk"><br><br>
    <input type="number" name="price" placeholder="Harga"><br><br>
    <textarea name="stok" placeholder="Masukkan stok"></textarea><br><br>

    <button type="submit">Simpan</button>
</form>