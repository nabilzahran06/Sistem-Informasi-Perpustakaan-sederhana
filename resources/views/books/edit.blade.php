
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Buku | Perpustakaan</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f4f6fb;
            color: #1e293b;
            min-height: 100vh;
            padding: 40px 20px;
        }

        .container {
            max-width: 850px;
            margin: auto;
        }

        .breadcrumb {
            font-size: 14px;
            color: #64748b;
            margin-bottom: 24px;
        }

        .breadcrumb a {
            color: #2563eb;
            text-decoration: none;
        }

        .page-header {
            margin-bottom: 28px;
        }

        .page-header h1 {
            font-size: 28px;
            margin-bottom: 8px;
            color: #0f172a;
        }

        .page-header p {
            color: #64748b;
            font-size: 14px;
            line-height: 1.6;
        }

        .card {
            background: white;
            border-radius: 14px;
            padding: 32px;
            box-shadow: 0 4px 20px rgba(15, 23, 42, 0.05);
            border: 1px solid #e2e8f0;
        }

        .card-header {
            padding-bottom: 22px;
            border-bottom: 1px solid #e2e8f0;
            margin-bottom: 25px;
        }

        .card-header h2 {
            font-size: 19px;
            margin-bottom: 6px;
        }

        .card-header p {
            color: #64748b;
            font-size: 13px;
        }

        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 22px;
        }

        .form-group {
            display: flex;
            flex-direction: column;
            gap: 9px;
        }

        .full-width {
            grid-column: 1 / -1;
        }

        label {
            font-size: 14px;
            font-weight: 600;
            color: #334155;
        }

        input, select {
            width: 100%;
            padding: 13px 14px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            font-size: 14px;
            outline: none;
            transition: 0.2s;
            color: #1e293b;
            background: white;
        }

        input:focus, select:focus {
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
        }

        input::placeholder {
            color: #94a3b8;
        }

        .error {
            font-size: 12px;
            color: #dc2626;
        }

        .alert {
            background: #fef2f2;
            border: 1px solid #fecaca;
            color: #b91c1c;
            padding: 14px;
            border-radius: 8px;
            margin-bottom: 22px;
            font-size: 13px;
        }

        .form-actions {
            display: flex;
            justify-content: flex-end;
            gap: 12px;
            margin-top: 30px;
            padding-top: 22px;
            border-top: 1px solid #e2e8f0;
        }

        .btn {
            padding: 12px 20px;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 600;
            text-decoration: none;
            border: none;
            cursor: pointer;
            transition: 0.2s;
        }

        .btn-cancel {
            background: #f1f5f9;
            color: #475569;
        }

        .btn-cancel:hover {
            background: #e2e8f0;
        }

        .btn-submit {
            background: #2563eb;
            color: white;
        }

        .btn-submit:hover {
            background: #1d4ed8;
        }

        .book-id {
            display: inline-block;
            background: #eff6ff;
            color: #2563eb;
            padding: 6px 10px;
            border-radius: 6px;
            font-size: 12px;
            font-weight: 600;
            margin-top: 12px;
        }

        @media (max-width: 600px) {
            body {
                padding: 25px 14px;
            }

            .card {
                padding: 22px 18px;
            }

            .form-grid {
                grid-template-columns: 1fr;
            }

            .full-width {
                grid-column: auto;
            }

            .page-header h1 {
                font-size: 23px;
            }

            .form-actions {
                flex-direction: column-reverse;
            }

            .btn {
                text-align: center;
                width: 100%;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <div class="breadcrumb">
        <a href="{{ route('books.index') }}">Daftar Buku</a>
        / Edit Buku
    </div>

    <div class="page-header">
        <h1>Edit Data Buku</h1>
        <p>
            Perbarui informasi buku yang tersimpan
            dalam sistem perpustakaan.
        </p>

        <span class="book-id">
            ID Buku: #{{ $book->id }}
        </span>
    </div>

    <div class="card">

        <div class="card-header">
            <h2>Informasi Buku</h2>
            <p>Silakan perbarui informasi pada formulir berikut.</p>
        </div>

        @if ($errors->any())
            <div class="alert">
                <strong>Terjadi kesalahan!</strong>
                <ul style="margin: 8px 0 0 18px;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('books.update', $book->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-grid">

                <div class="form-group full-width">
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
                        <span class="error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group full-width">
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
                        <span class="error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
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
                        <span class="error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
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
                        <span class="error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group full-width">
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
                        <span class="error">{{ $message }}</span>
                    @enderror
                </div>

            </div>

            <div class="form-actions">
                <a href="{{ route('books.index') }}" class="btn btn-cancel">
                    Batal
                </a>

                <button type="submit" class="btn btn-submit">
                    Simpan Perubahan
                </button>
            </div>

        </form>

    </div>

</div>

</body>
</html>
