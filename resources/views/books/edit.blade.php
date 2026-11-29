
<!DOCTYPE html>
<html>
<head>
    <title>Edit Buku</title>
</head>
<body>

    <h1>EDIT BUKU PERPUSTAKAAN</h1>

    @if ($errors->any())
        <div style="color:red;">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('books.update', $book->id) }}" method="POST">
        @csrf
        @method('PUT')

        <label>Judul Buku</label><br>
        <input
            type="text"
            name="title"
            value="{{ old('title', $book->title) }}"
            required
        >
        <br><br>

        <label>Penulis</label><br>
        <input
            type="text"
            name="author"
            value="{{ old('author', $book->author) }}"
            required
        >
        <br><br>

        <label>Tahun Terbit</label><br>
        <input
            type="number"
            name="year"
            value="{{ old('year', $book->year) }}"
            required
        >
        <br><br>

        <label>Stok Buku</label><br>
        <input
            type="number"
            name="stock"
            value="{{ old('stock', $book->stock) }}"
            min="0"
            required
        >
        <br><br>

        <label>Kategori Buku</label><br>
        <select name="category_id" required>
            <option value="">-- Pilih Kategori --</option>

            @foreach($categories as $category)
                <option
                    value="{{ $category->id }}"
                    {{ old('category_id', $book->category_id) == $category->id ? 'selected' : '' }}
                >
                    {{ $category->name }}
                </option>
            @endforeach
        </select>

        <br><br>

        <button type="submit">Update Buku</button>
    </form>

    <br>

    <a href="{{ route('books.index') }}">
        Kembali ke Daftar Buku
    </a>

</body>
</html>
