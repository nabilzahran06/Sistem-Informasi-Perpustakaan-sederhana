
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Buku</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
            background-color: #f4f7fb;
            color: #333;
            min-height: 100vh;
            padding: 40px 20px;
        }

        .container {
            width: 100%;
            max-width: 750px;
            margin: 0 auto;
        }

        .breadcrumb {
            font-size: 14px;
            color: #777;
            margin-bottom: 24px;
        }

        .breadcrumb a {
            color: #193A60;
            text-decoration: none;
        }

        .breadcrumb a:hover {
            text-decoration: underline;
        }

        .page-header {
            margin-bottom: 25px;
        }

        .page-header h1 {
            font-size: 28px;
            color: #193A60;
            margin-bottom: 8px;
        }

        .page-header p {
            color: #64748b;
            font-size: 14px;
            line-height: 1.6;
        }

        .card {
            background-color: #fff;
            border: 1px solid #e5e5e5;
            border-radius: 12px;
            padding: 32px;
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.05);
        }

        .card-header {
            padding-bottom: 22px;
            margin-bottom: 22px;
            border-bottom: 1px solid #e2e8f0;
        }

        .card-header h2 {
            font-size: 20px;
            color: #193A60;
            margin-bottom: 8px;
        }

        .book-id {
            display: inline-block;
            padding: 6px 10px;
            background-color: #eaf0f8;
            color: #193A60;
            border-radius: 6px;
            font-size: 12px;
            font-weight: 600;
        }

        .detail-list {
            display: flex;
            flex-direction: column;
            gap: 0;
        }

        .detail-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            padding: 17px 0;
            border-bottom: 1px solid #eee;
        }

        .detail-item:last-child {
            border-bottom: none;
        }

        .detail-label {
            font-size: 14px;
            font-weight: 600;
            color: #193A60;
        }

        .detail-value {
            font-size: 14px;
            color: #444;
            text-align: right;
        }

        .category-badge {
            display: inline-block;
            padding: 6px 12px;
            background-color: #eaf0f8;
            color: #193A60;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }

        .card-actions {
            display: flex;
            justify-content: flex-end;
            margin-top: 25px;
            padding-top: 22px;
            border-top: 1px solid #e2e8f0;
        }

        .btn-back {
            display: inline-block;
            padding: 12px 20px;
            background-color: #193A60;
            color: white;
            border-radius: 7px;
            font-size: 14px;
            font-weight: 600;
            text-decoration: none;
            transition: background-color 0.2s;
        }

        .btn-back:hover {
            background-color: #122d4b;
        }

        @media (max-width: 480px) {
            body {
                padding: 25px 14px;
            }

            .card {
                padding: 22px 18px;
            }

            .page-header h1 {
                font-size: 24px;
            }

            .detail-item {
                align-items: flex-start;
                flex-direction: column;
                gap: 7px;
            }

            .detail-value {
                text-align: left;
            }
        }
    </style>
</head>

<body>

<div class="container">

    

    <div class="page-header">
        <h1>Detail Buku</h1>
        <p>Informasi lengkap mengenai buku yang tersimpan dalam sistem perpustakaan.</p>
    </div>

    <div class="card">

        <div class="card-header">
            <h2>{{ $book->title }}</h2>

        </div>

        <div class="detail-list">

            <div class="detail-item">
                <span class="detail-label">Judul Buku</span>
                <span class="detail-value">{{ $book->title }}</span>
            </div>

            <div class="detail-item">
                <span class="detail-label">Penulis</span>
                <span class="detail-value">{{ $book->author }}</span>
            </div>

            <div class="detail-item">
                <span class="detail-label">Tahun Terbit</span>
                <span class="detail-value">{{ $book->year }}</span>
            </div>

            <div class="detail-item">
                <span class="detail-label">Stok Buku</span>
                <span class="detail-value">{{ $book->stock }}</span>
            </div>

            <div class="detail-item">
                <span class="detail-label">Kategori</span>
                <span class="detail-value">
                    @if($book->category)
                        <span class="category-badge">
                            {{ $book->category->name }}
                        </span>
                    @else
                        Belum ditentukan
                    @endif
                </span>
            </div>

        </div>

        <div class="card-actions">
            <a href="{{ route('books.index') }}" class="btn-back">
                Kembali ke Daftar Buku
            </a>
        </div>

    </div>

</div>

</body>
</html>
