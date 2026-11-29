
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
        <input type="text" name="title"
               value="{{ old('title') }}" required>
        @error('title')
            <p style="color:red;">{{ $message }}</p>
        @enderror
        <br>

        <label>Penulis</label><br>
        <input type="text" name="author"
               value="{{ old('author') }}" required>
        @error('author')
            <p style="color:red;">{{ $message }}</p>
        @enderror
        <br>

        <label>Tahun Terbit</label><br>
        <input type="number" name="year"
               value="{{ old('year') }}" required>
        @error('year')
            <p style="color:red;">{{ $message }}</p>
        @enderror
        <br>

        <label>Stok Buku</label><br>
        <input type="number" name="stock"
               value="{{ old('stock') }}" min="0" required>
        @error('stock')
            <p style="color:red;">{{ $message }}</p>
        @enderror
        <br>

        <label>Kategori Buku</label><br>
        <select name="category_id" required>
            <option value="">-- Pilih Kategori --</option>

            @foreach($categories as $category)
                <option value="{{ $category->id }}"
                    {{ old('category_id') == $category->id ? 'selected' : '' }}>
                    {{ $category->name }}
                </option>
            @endforeach
        </select>
        @error('category_id')
            <p style="color:red;">{{ $message }}</p>
        @enderror

        <br><br>

        <button type="submit">Simpan Buku</button>
    </form>

    <br>

    <a href="{{ route('books.index') }}">
        Kembali ke Daftar Buku
    </a>

</body>
</html>
