
@extends('layouts.app')

@section('title', 'Tambah Peminjaman')

@section('content')
    <h1>Form Peminjaman</h1>

    <a href="{{ route('borrowings.index') }}">Kembali</a>

    @if($errors->any())
        <div>
            @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form action="{{ route('borrowings.store') }}" method="POST">
        @csrf

        <label>Anggota</label>
        <select name="member_id" required>
            <option value="">Pilih Anggota</option>

            @foreach($members as $member)
                <option value="{{ $member->id }}"
                    {{ old('member_id') == $member->id ? 'selected' : '' }}>
                    {{ $member->name }}
                </option>
            @endforeach
        </select>

        <h3>Buku yang Dipinjam</h3>

        <div id="book-list">
            <div class="book-item">
                <label>Buku</label>

                <select name="books[0][book_id]" required>
                    <option value="">Pilih Buku</option>

                    @foreach($books as $book)
                        <option value="{{ $book->id }}">
                            {{ $book->title }} (Stok: {{ $book->stock }})
                        </option>
                    @endforeach
                </select>

                <label>Jumlah</label>
                <input type="number"
                    name="books[0][quantity]"
                    min="1"
                    value="1"
                    required>
            </div>
        </div>

        <button type="button" id="add-book">
            Tambah Buku
        </button>

        <br><br>

        <button type="submit">Simpan Peminjaman</button>
    </form>

    <script>
        let bookIndex = 1;

        document.getElementById('add-book').addEventListener('click', function () {
            const bookList = document.getElementById('book-list');

            const newBook = document.createElement('div');
            newBook.classList.add('book-item');

            newBook.innerHTML = `
                <hr>

                <label>Buku</label>

                <select name="books[${bookIndex}][book_id]" required>
                    <option value="">Pilih Buku</option>

                    @foreach($books as $book)
                        <option value="{{ $book->id }}">
                            {{ $book->title }} (Stok: {{ $book->stock }})
                        </option>
                    @endforeach
                </select>

                <label>Jumlah</label>

                <input type="number"
                    name="books[${bookIndex}][quantity]"
                    min="1"
                    value="1"
                    required>

                <button type="button" class="remove-book">
                    Hapus Buku
                </button>
            `;

            bookList.appendChild(newBook);
            bookIndex++;
        });

        document.getElementById('book-list').addEventListener('click', function (event) {
            if (event.target.classList.contains('remove-book')) {
                event.target.closest('.book-item').remove();
            }
        });
    </script>
@endsection
