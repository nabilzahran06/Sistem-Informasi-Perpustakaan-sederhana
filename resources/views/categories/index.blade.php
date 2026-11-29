
<!DOCTYPE html>
<html>
<head>
    <title>Daftar Kategori</title>
</head>
<body>

    <h1>DAFTAR KATEGORI BUKU</h1>

    @if(session('success'))
        <p style="color:green;">{{ session('success') }}</p>
    @endif

    @if(session('error'))
        <p style="color:red;">{{ session('error') }}</p>
    @endif

    <a href="{{ route('categories.create') }}">Tambah Kategori</a>

    <hr>

    @forelse($categories as $category)

        <h3>{{ $category->name }}</h3>

        <p>Jumlah Buku: {{ $category->books_count }}</p>

        <a href="{{ route('categories.edit', $category->id) }}">
            Edit
        </a>

        |

        <form action="{{ route('categories.destroy', $category->id) }}"
              method="POST"
              style="display:inline;">

            @csrf
            @method('DELETE')

            <button type="submit"
                onclick="return confirm('Yakin ingin menghapus kategori ini?')">
                Hapus
            </button>

        </form>

        <hr>

    @empty
        <p>Belum ada kategori buku.</p>
    @endforelse

    <br>

    <a href="{{ route('books.index') }}">Kembali ke Daftar Buku</a>

</body>
</html>
