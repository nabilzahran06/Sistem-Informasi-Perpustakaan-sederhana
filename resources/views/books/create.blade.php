
@extends('layouts.app')

@section('title', 'Tambah Buku')

@section('content')

<style>
    .form-container {
        width: 100%;
        max-width: 750px;
        margin: 0 auto;
        padding: 35px;
        background-color: #fff;
        border: 1px solid #e5e5e5;
        border-radius: 12px;
        box-shadow: 0 3px 12px rgba(0, 0, 0, 0.05);
    }

    .form-container h1 {
        color: #193A60;
        font-size: 28px;
        margin-bottom: 10px;
    }

    .description {
        color: #777;
        font-size: 14px;
        margin-bottom: 30px;
    }

    .form-group {
        margin-bottom: 20px;
    }

    .form-group label {
        display: block;
        margin-bottom: 8px;
        color: #193A60;
        font-size: 15px;
        font-weight: 600;
    }

    .form-group input,
    .form-group select {
        display: block;
        width: 100%;
        padding: 12px 14px;
        font-size: 14px;
        color: #333;
        background-color: #f8faff;
        border: 1px solid #d5dce5;
        border-radius: 7px;
        outline: none;
        transition: border-color 0.2s, box-shadow 0.2s;
    }

    .form-group input:focus,
    .form-group select:focus {
        border-color: #193A60;
        box-shadow: 0 0 0 3px rgba(25, 58, 96, 0.1);
    }

    .error-message {
        margin-top: 6px;
        color: #d9362c;
        font-size: 13px;
    }

    .form-actions {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-top: 28px;
        flex-wrap: wrap;
    }

    .btn-save,
    .btn-back {
        display: inline-block;
        padding: 12px 20px;
        border-radius: 7px;
        font-size: 14px;
        font-weight: 600;
        text-decoration: none;
        cursor: pointer;
        transition: 0.2s;
    }

    .btn-save {
        background-color: #EF4438;
        color: #fff;
        border: 1px solid #EF4438;
    }

    .btn-save:hover {
        background-color: #d9362c;
    }

    .btn-back {
        background-color: #fff;
        color: #193A60;
        border: 1px solid #193A60;
    }

    .btn-back:hover {
        background-color: #f0f4f9;
    }

    @media (max-width: 600px) {
        .form-container {
            padding: 25px 20px;
        }

        .form-container h1 {
            font-size: 24px;
        }
    }
</style>

<main class="form-container">

    <h1>Tambah Buku Perpustakaan</h1>

    <p class="description">
        Silakan isi formulir berikut untuk menambahkan buku baru.
    </p>

    <form action="{{ route('books.store') }}" method="POST">
        @csrf

        <div class="form-group">
            <label for="title">Judul Buku</label>
            <input
                type="text"
                id="title"
                name="title"
                value="{{ old('title') }}"
                placeholder="Masukkan judul buku"
                required
            >
            @error('title')
                <p class="error-message">{{ $message }}</p>
            @enderror
        </div>

        <div class="form-group">
            <label for="author">Penulis</label>
            <input
                type="text"
                id="author"
                name="author"
                value="{{ old('author') }}"
                placeholder="Masukkan nama penulis"
                required
            >
            @error('author')
                <p class="error-message">{{ $message }}</p>
            @enderror
        </div>

        <div class="form-group">
            <label for="year">Tahun Terbit</label>
            <input
                type="number"
                id="year"
                name="year"
                value="{{ old('year') }}"
                placeholder="Masukkan tahun terbit"
                required
            >
            @error('year')
                <p class="error-message">{{ $message }}</p>
            @enderror
        </div>

        <div class="form-group">
            <label for="stock">Stok Buku</label>
            <input
                type="number"
                id="stock"
                name="stock"
                value="{{ old('stock') }}"
                placeholder="Masukkan jumlah stok"
                min="0"
                required
            >
            @error('stock')
                <p class="error-message">{{ $message }}</p>
            @enderror
        </div>

        <div class="form-group">
            <label for="category_id">Kategori Buku</label>
            <select id="category_id" name="category_id" required>
                <option value="">-- Pilih Kategori --</option>

                @foreach($categories as $category)
                    <option
                        value="{{ $category->id }}"
                        {{ old('category_id') == $category->id ? 'selected' : '' }}
                    >
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>

            @error('category_id')
                <p class="error-message">{{ $message }}</p>
            @enderror
        </div>

        <div class="form-actions">
            <button type="submit" class="btn-save">
                Simpan Buku
            </button>

            <a href="{{ route('books.index') }}" class="btn-back">
                Kembali
            </a>
        </div>

    </form>

</main>

@endsection
