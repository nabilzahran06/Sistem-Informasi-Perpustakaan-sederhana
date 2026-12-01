
@extends('layouts.app')

@section('title', 'Tambah Peminjaman')

@section('content')
<style>
    .borrowing-form-container {
        max-width: 850px;
        margin: 0 auto;
    }

    .borrowing-form-container h1 {
        color: #193A60;
        margin-bottom: 20px;
    }

    .form-card {
        background: #fff;
        padding: 25px;
        border-radius: 10px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.06);
        margin-bottom: 20px;
    }

    .form-card h3 {
        color: #193A60;
        margin-top: 0;
        margin-bottom: 20px;
    }

    .form-group {
        margin-bottom: 18px;
    }

    .form-group label,
    .book-item label {
        display: block;
        color: #333;
        font-weight: 600;
        margin-bottom: 8px;
    }

    .form-group select,
    .book-item select,
    .book-item input {
        width: 100%;
        padding: 11px 12px;
        border: 1px solid #ccc;
        border-radius: 6px;
        font-size: 14px;
        box-sizing: border-box;
        background: white;
    }

    .form-group select:focus,
    .book-item select:focus,
    .book-item input:focus {
        outline: none;
        border-color: #193A60;
    }

    .book-item {
        background: #f8fafd;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        padding: 18px;
        margin-bottom: 15px;
    }

    .book-item hr {
        display: none;
    }

    .book-item .form-group {
        margin-bottom: 15px;
    }

    .back-button {
        display: inline-block;
        background: #193A60;
        color: white;
        padding: 10px 16px;
        border-radius: 6px;
        text-decoration: none;
        margin-bottom: 20px;
    }

    .add-book-button {
        background: #193A60;
        color: white;
        border: none;
        padding: 10px 15px;
        border-radius: 6px;
        cursor: pointer;
        font-weight: 600;
    }

    .remove-book-button {
        background: #fff;
        color: #EF4438;
        border: 1px solid #EF4438;
        padding: 8px 12px;
        border-radius: 6px;
        cursor: pointer;
        margin-top: 12px;
    }

    .submit-button {
        background: #EF4438;
        color: white;
        border: none;
        padding: 12px 20px;
        border-radius: 6px;
        cursor: pointer;
        font-size: 15px;
        font-weight: 600;
        width: 100%;
    }

    .submit-button:hover {
        background: #d9362c;
    }

    .error-message {
        background: #fdecec;
        color: #c62828;
        padding: 12px 16px;
        border-radius: 6px;
        margin-bottom: 20px;
    }

    .error-message p {
        margin: 5px 0;
    }

    @media (max-width: 600px) {
        .form-card {
            padding: 18px;
        }
    }
</style>

<div class="borrowing-form-container">

    <h1>Form Peminjaman</h1>

    <a href="{{ route('borrowings.index') }}" class="back-button">
        Kembali
    </a>

    @if($errors->any())
        <div class="error-message">
            @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form action="{{ route('borrowings.store') }}" method="POST">
        @csrf

        <div class="form-card">
            <h3>Informasi Peminjaman</h3>

            <div class="form-group">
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
            </div>
        </div>

        <div class="form-card">
            <h3>Buku yang Dipinjam</h3>

            <div id="book-list">
                <div class="book-item">
                    <div class="form-group">
                        <label>Buku</label>

                        <select name="books[0][book_id]" required>
                            <option value="">Pilih Buku</option>

                            @foreach($books as $book)
                                <option value="{{ $book->id }}">
                                    {{ $book->title }} (Stok: {{ $book->stock }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Jumlah</label>

                        <input type="number"
                            name="books[0][quantity]"
                            min="1"
                            value="1"
                            required>
                    </div>
                </div>
            </div>

            <button type="button" id="add-book" class="add-book-button">
                + Tambah Buku
            </button>
        </div>

        <button type="submit" class="submit-button">
            Simpan Peminjaman
        </button>
    </form>

</div>

<script>
    let bookIndex = 1;

    document.getElementById('add-book').addEventListener('click', function () {
        const bookList = document.getElementById('book-list');

        const newBook = document.createElement('div');
        newBook.classList.add('book-item');

        newBook.innerHTML = `
            <div class="form-group">
                <label>Buku</label>

                <select name="books[${bookIndex}][book_id]" required>
                    <option value="">Pilih Buku</option>

                    @foreach($books as $book)
                        <option value="{{ $book->id }}">
                            {{ $book->title }} (Stok: {{ $book->stock }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label>Jumlah</label>

                <input type="number"
                    name="books[${bookIndex}][quantity]"
                    min="1"
                    value="1"
                    required>
            </div>

            <button type="button" class="remove-book-button">
                Hapus Buku
            </button>
        `;

        bookList.appendChild(newBook);
        bookIndex++;
    });

    document.getElementById('book-list').addEventListener('click', function (event) {
        if (event.target.classList.contains('remove-book-button')) {
            event.target.closest('.book-item').remove();
        }
    });
</script>
@endsection
