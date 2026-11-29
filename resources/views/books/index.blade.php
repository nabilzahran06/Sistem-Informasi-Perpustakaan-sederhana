<!DOCTYPE html>
<html>
<head>
    <title>Daftar Buku Perpustakaan</title>
</head>
<body>

    <h1>DAFTAR BUKU PERPUSTAKAAN</h1>

    <p>Halaman daftar buku berhasil dibuka.</p>

    @if(session('success'))
        <p>{{ session('success') }}</p>
    @endif

    <a href="{{ route('books.create') }}">Tambah Buku</a>

    <hr>

    @forelse($books as $book)

        <h3>{{ $book->title }}</h3>

        <p>ID: {{ $book->id }}</p>
        <p>Penulis: {{ $book->author }}</p>
        <p>Tahun: {{ $book->year }}</p>
        <p>Stok: {{ $book->stock }}</p>

        <p>
            Kategori:
            {{ $book->category ? $book->category->name : 'Belum ditentukan' }}
        </p>

        <a href="{{ route('books.show', $book->id) }}">
            Detail
        </a>

        |

        <a href="{{ route('books.edit', $book->id) }}">
            Edit
        </a>

        |

        <form action="{{ route('books.destroy', $book->id) }}"
              method="POST"
              style="display:inline;">

            @csrf
            @method('DELETE')

            <button type="submit"
                onclick="return confirm('Yakin ingin menghapus buku ini?')">
                Hapus
            </button>

        </form>

        <hr>

    @empty
        <p>Belum ada data buku.</p>
    @endforelse

</body>
</html>
