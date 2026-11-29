
<!DOCTYPE html>
<html>
<head>
    <title>Edit Kategori</title>
</head>
<body>

    <h1>EDIT KATEGORI BUKU</h1>

    @if ($errors->any())
        <div style="color:red;">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form action="{{ route('categories.update', $category->id) }}"
          method="POST">

        @csrf
        @method('PUT')

        <label>Nama Kategori</label><br>

        <input
            type="text"
            name="name"
            value="{{ old('name', $category->name) }}"
            required
        >

        <br><br>

        <button type="submit">Update Kategori</button>

    </form>

    <br>

    <a href="{{ route('categories.index') }}">
        Kembali ke Daftar Kategori
    </a>

</body>
</html>
