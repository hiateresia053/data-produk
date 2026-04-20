<h1>Edit Produk</h1>

<form action="{{ route('products.update', $product->id) }}" method="POST">
    @csrf
    @method('PUT')

    <label>Nama Produk</label><br>
    <input type="text" name="name" value="{{ $product->name }}"><br><br>

    <label>Harga</label><br>
    <input type="number" name="price" value="{{ $product->price }}"><br><br>

    <label>Stok</label><br>
    <input type="number" name="stok" value="{{ $product->stok }}"><br><br>

    <button type="submit">Update</button>
</form>