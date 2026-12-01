
@extends('layouts.app')

@section('title', 'Daftar Buku')

@section('content')

<style>
    .books-container {
        width: 100%;
    }

    .books-container h1 {
        color: #193A60;
        font-size: 28px;
        margin-bottom: 8px;
    }

    .books-description {
        color: #64748b;
        margin-bottom: 25px;
    }

    .books-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        flex-wrap: wrap;
        margin-bottom: 18px;
    }

    .books-header h3 {
        color: #193A60;
        font-size: 19px;
        margin: 0;
    }

    .btn-add {
        display: inline-block;
        padding: 11px 17px;
        background: #EF4438;
        color: white;
        text-decoration: none;
        border-radius: 6px;
        font-size: 14px;
        font-weight: 600;
        transition: 0.2s;
    }

    .btn-add:hover {
        background: #d9362c;
    }

    .success-message {
        padding: 13px 16px;
        margin-bottom: 20px;
        background: #e8f5e9;
        color: #256b35;
        border: 1px solid #b8dfc0;
        border-radius: 7px;
        font-size: 14px;
    }

    .table-container {
        width: 100%;
        overflow-x: auto;
        background: white;
        border-radius: 12px;
        box-shadow: 0 3px 12px rgba(0, 0, 0, 0.05);
        padding: 20px;
    }

    .books-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 750px;
    }

    .books-table th {
        background: #193A60;
        color: white;
        padding: 15px;
        text-align: left;
        font-size: 14px;
        font-weight: 600;
        white-space: nowrap;
    }

    .books-table th:first-child {
        border-radius: 6px 0 0 0;
    }

    .books-table th:last-child {
        border-radius: 0 6px 0 0;
    }

    .books-table td {
        padding: 15px;
        border-bottom: 1px solid #e5eaf0;
        font-size: 14px;
        color: #334155;
        vertical-align: middle;
    }

    .books-table tbody tr:last-child td {
        border-bottom: 1px solid #e5eaf0;
    }

    .books-table tbody tr:hover {
        background: #f8faff;
    }

    .book-id {
        color: #64748b;
        font-weight: 600;
    }

    .book-title {
        color: #193A60;
        font-weight: 600;
    }

    .book-category {
        display: inline-block;
        padding: 6px 11px;
        border-radius: 20px;
        background: #eaf0f8;
        color: #193A60;
        font-size: 12px;
        font-weight: 600;
        white-space: nowrap;
    }

    .book-stock {
        font-weight: 600;
        color: #193A60;
    }

    .action-buttons {
        display: flex;
        gap: 7px;
        align-items: center;
        white-space: nowrap;
    }

    .btn-action {
        display: inline-block;
        padding: 8px 12px;
        border-radius: 5px;
        text-decoration: none;
        color: white;
        font-size: 13px;
        font-weight: 500;
        border: none;
        cursor: pointer;
        transition: 0.2s;
    }

    .btn-detail {
        background: #193A60;
    }

    .btn-edit {
        background: #e5a000;
    }

    .btn-delete {
        background: #EF4438;
    }

    .btn-detail:hover {
        background: #122d4b;
    }

    .btn-edit:hover {
        background: #c98c00;
    }

    .btn-delete:hover {
        background: #d9362c;
    }

    .empty-message {
        text-align: center;
        padding: 35px !important;
        color: #64748b !important;
    }

    @media (max-width: 600px) {
        .books-container h1 {
            font-size: 24px;
        }

        .table-container {
            padding: 12px;
        }

        .books-header {
            align-items: flex-start;
        }
    }
</style>

<div class="books-container">

    <h1>Daftar Buku Perpustakaan</h1>

    <p class="books-description">
        Kelola data buku yang tersedia di perpustakaan.
    </p>

    @if(session('success'))
        <div class="success-message">
            {{ session('success') }}
        </div>
    @endif

    <div class="books-header">
        <h3>Data Buku</h3>

        <a href="{{ route('books.create') }}" class="btn-add">
            + Tambah Buku
        </a>
    </div>

    <div class="table-container">

        <table class="books-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Judul Buku</th>
                    <th>Penulis</th>
                    <th>Tahun</th>
                    <th>Stok</th>
                    <th>Kategori</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse($books as $book)
                    <tr>
                        <td>
                            <span class="book-id">{{ $book->id }}</span>
                        </td>

                        <td>
                            <span class="book-title">{{ $book->title }}</span>
                        </td>

                        <td>{{ $book->author }}</td>

                        <td>{{ $book->year }}</td>

                        <td>
                            <span class="book-stock">{{ $book->stock }}</span>
                        </td>

                        <td>
                            <span class="book-category">
                                {{ $book->category ? $book->category->name : 'Belum ditentukan' }}
                            </span>
                        </td>

                        <td>
                            <div class="action-buttons">

                                <a href="{{ route('books.show', $book->id) }}"
                                   class="btn-action btn-detail">
                                    Detail
                                </a>

                                <a href="{{ route('books.edit', $book->id) }}"
                                   class="btn-action btn-edit">
                                    Edit
                                </a>

                                <form action="{{ route('books.destroy', $book->id) }}"
                                      method="POST"
                                      onsubmit="return confirm('Yakin ingin menghapus buku ini?')">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="btn-action btn-delete">
                                        Hapus
                                    </button>

                                </form>

                            </div>
                        </td>
                    </tr>

                @empty
                    <tr>
                        <td colspan="7" class="empty-message">
                            Belum ada data buku.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

    </div>

</div>

@endsection
