
@extends('layouts.app')

@section('title', 'Edit Buku')

@section('content')

<style>
    .book-form-card {
        max-width: 750px;
        width: 100%;
        margin: 20px auto 0;
        background: white;
        padding: 30px;
        border-radius: 12px;
        box-shadow: 0 3px 12px rgba(0, 0, 0, 0.06);
        box-sizing: border-box;
    }

    .book-form-header {
        padding-bottom: 22px;
        border-bottom: 1px solid #e2e8f0;
        margin-bottom: 25px;
    }

    .book-form-header h1 {
        color: #193A60;
        font-size: 26px;
        margin: 0 0 8px;
    }

    .book-form-header p {
        color: #64748b;
        font-size: 14px;
        margin: 0;
    }

    .book-id {
        display: inline-block;
        background: #eaf0f7;
        color: #193A60;
        padding: 6px 11px;
        border-radius: 6px;
        font-size: 12px;
        font-weight: 600;
        margin-top: 12px;
    }

    .book-form-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 22px;
    }

    .book-form-group {
        display: flex;
        flex-direction: column;
        gap: 8px;
    }

    .book-form-full {
        grid-column: 1 / -1;
    }

    .book-form-group label {
        font-size: 14px;
        font-weight: 600;
        color: #193A60;
    }

    .book-form-group input,
    .book-form-group select {
        width: 100%;
        padding: 12px 14px;
        border: 1px solid #d5dce5;
        border-radius: 7px;
        font-size: 14px;
        color: #333;
        background: #fff;
        outline: none;
        box-sizing: border-box;
        transition: 0.2s;
    }

    .book-form-group input:focus,
    .book-form-group select:focus {
        border-color: #193A60;
        box-shadow: 0 0 0 3px rgba(25, 58, 96, 0.1);
    }

    .book-form-group input::placeholder {
        color: #94a3b8;
    }

    .book-form-error {
        color: #dc2626;
        font-size: 12px;
    }

    .book-form-alert {
        background: #fdecea;
        border: 1px solid #f5c6c6;
        color: #c62828;
        padding: 13px 16px;
        border-radius: 7px;
        margin-bottom: 22px;
        font-size: 14px;
    }

    .book-form-alert ul {
        margin: 8px 0 0 18px;
    }

    .book-form-actions {
        display: flex;
        justify-content: flex-end;
        gap: 10px;
        margin-top: 28px;
        padding-top: 22px;
        border-top: 1px solid #e2e8f0;
        flex-wrap: wrap;
    }

    .book-form-btn {
        display: inline-block;
        padding: 11px 18px;
        border: none;
        border-radius: 6px;
        text-decoration: none;
        font-size: 14px;
        font-weight: 600;
        cursor: pointer;
        transition: 0.2s;
    }

    .book-form-submit {
        background: #EF4438;
        color: white;
    }

    .book-form-submit:hover {
        background: #d9362c;
    }

    .book-form-cancel {
        background: #e3eaf2;
        color: #193A60;
    }

    .book-form-cancel:hover {
        background: #d5dfeb;
    }

    @media (max-width: 600px) {
        .book-form-card {
            padding: 22px 18px;
        }

        .book-form-header h1 {
            font-size: 23px;
        }

        .book-form-grid {
            grid-template-columns: 1fr;
            gap: 18px;
        }

        .book-form-full {
            grid-column: auto;
        }

        .book-form-actions {
            flex-direction: column-reverse;
        }

        .book-form-btn {
            width: 100%;
            text-align: center;
        }
    }
</style>

<div class="book-form-card">

    <div class="book-form-header">
        <h1>Edit Data Buku</h1>
        <p>Silakan perbarui informasi buku melalui formulir berikut.</p>

        <span class="book-id">
            ID Buku: {{ $book->id }}
        </span>
    </div>

    @if ($errors->any())
        <div class="book-form-alert">
            <strong>Terjadi kesalahan!</strong>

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

        <div class="book-form-grid">

            <div class="book-form-group book-form-full">
                <label for="title">Judul Buku</label>

                <input
                    type="text"
                    id="title"
                    name="title"
                    value="{{ old('title', $book->title) }}"
                    placeholder="Masukkan judul buku"
                    required
                >

                @error('title')
                    <span class="book-form-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="book-form-group book-form-full">
                <label for="author">Penulis</label>

                <input
                    type="text"
                    id="author"
                    name="author"
                    value="{{ old('author', $book->author) }}"
                    placeholder="Masukkan nama penulis"
                    required
                >

                @error('author')
                    <span class="book-form-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="book-form-group">
                <label for="year">Tahun Terbit</label>

                <input
                    type="number"
                    id="year"
                    name="year"
                    value="{{ old('year', $book->year) }}"
                    min="1000"
                    max="9999"
                    placeholder="Contoh: 2024"
                    required
                >

                @error('year')
                    <span class="book-form-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="book-form-group">
                <label for="stock">Stok Buku</label>

                <input
                    type="number"
                    id="stock"
                    name="stock"
                    value="{{ old('stock', $book->stock) }}"
                    min="0"
                    placeholder="Masukkan jumlah stok"
                    required
                >

                @error('stock')
                    <span class="book-form-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="book-form-group book-form-full">
                <label for="category_id">Kategori Buku</label>

                <select name="category_id" id="category_id" required>
                    <option value="">-- Pilih Kategori --</option>

                    @foreach ($categories as $category)
                        <option
                            value="{{ $category->id }}"
                            {{ old('category_id', $book->category_id) == $category->id ? 'selected' : '' }}
                        >
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>

                @error('category_id')
                    <span class="book-form-error">{{ $message }}</span>
                @enderror
            </div>

        </div>

        <div class="book-form-actions">

            <a href="{{ route('books.index') }}"
               class="book-form-btn book-form-cancel">
                Batal
            </a>

            <button type="submit"
                    class="book-form-btn book-form-submit">
                Simpan Perubahan
            </button>

        </div>

    </form>

</div>

@endsection
