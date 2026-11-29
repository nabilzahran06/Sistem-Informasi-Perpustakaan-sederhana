
<!DOCTYPE html>
<html>
<head>
    <title>Detail Buku</title>
</head>
<body>

    <h1>DETAIL BUKU PERPUSTAKAAN</h1>

    <p>ID: {{ $book->id }}</p>

    <p>Judul Buku: {{ $book->title }}</p>

    <p>Penulis: {{ $book->author }}</p>

    <p>Tahun Terbit: {{ $book->year }}</p>

    <p>Stok: {{ $book->stock }}</p>

    <p>
        Kategori:
        {{ $book->category ? $book->category->name : 'Belum ditentukan' }}
    </p>

    <br>

    <a href="{{ route('books.index') }}">
        Kembali ke Daftar Buku
    </a>

</body>
</html>
