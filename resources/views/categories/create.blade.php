
<!DOCTYPE html>
<html>
<head>
    <title>Tambah Kategori</title>
</head>
<body>

    <h1>TAMBAH KATEGORI BUKU</h1>

    @if ($errors->any())
        <div style="color:red;">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('categories.store') }}" method="POST">
        @csrf

        <label>Nama Kategori</label><br>

        <input
            type="text"
            name="name"
            value="{{ old('name') }}"
            placeholder="Masukkan nama kategori"
            required
        >

        <br><br>

        <button type="submit">Simpan Kategori</button>
    </form>

    <br>

    <a href="{{ route('categories.index') }}">
        Kembali ke Daftar Kategori
    </a>

</body>
</html>
