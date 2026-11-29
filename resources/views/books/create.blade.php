
<!DOCTYPE html>
<html>
<head>
    <title>Tambah Buku</title>
</head>
<body>

    <h1>Tambah Buku Perpustakaan</h1>

    <form action="{{ route('books.store') }}" method="POST">
        @csrf

        <label>Judul Buku</label><br>
        <input type="text" name="title" required>
        <br><br>

        <label>Penulis</label><br>
        <input type="text" name="author" required>
        <br><br>

        <label>Tahun Terbit</label><br>
        <input type="number" name="year" required>
        <br><br>

        <label>Stok Buku</label><br>
        <input type="number" name="stock" required>
        <br><br>

        <button type="submit">Simpan Buku</button>
    </form>

    <br>
    <a href="{{ route('books.index') }}">Kembali ke Daftar Buku</a>

</body>
</html>
