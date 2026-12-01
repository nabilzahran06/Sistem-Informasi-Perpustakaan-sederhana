
@extends('layouts.app')

@section('title', 'Daftar Buku')

@section('content')

<style>
    .books-container {
        width: 100%;
    }

    .books-container h1 {
        color: #193A60;
        font-size: 30px;
        margin-bottom: 10px;
    }

    .books-description {
        margin-bottom: 25px;
        color: #555;
    }

    .books-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        margin-bottom: 20px;
        flex-wrap: wrap;
    }

    .btn-add {
        display: inline-block;
        padding: 11px 18px;
        background-color: #193A60;
        color: white;
        text-decoration: none;
        border-radius: 7px;
        font-weight: 600;
    }

    .btn-add:hover {
        background-color: #122d4b;
    }

    .success-message {
        padding: 12px 15px;
        margin-bottom: 20px;
        background-color: #e8f5e9;
        color: #256b35;
        border: 1px solid #b8dfc0;
        border-radius: 7px;
    }

    .table-container {
        width: 100%;
        overflow-x: auto;
        background-color: white;
        border-radius: 10px;
        box-shadow: 0 3px 12px rgba(0, 0, 0, 0.05);
    }

    .books-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 750px;
    }

    .books-table th {
        background-color: #193A60;
        color: white;
        padding: 15px;
        text-align: left;
        font-size: 14px;
    }

    .books-table td {
        padding: 15px;
        border-bottom: 1px solid #eee;
        font-size: 14px;
        color: #333;
    }

    .books-table tbody tr:hover {
        background-color: #f8faff;
    }

    .books-table tbody tr:last-child td {
        border-bottom: none;
    }

    .action-buttons {
        display: flex;
        gap: 7px;
        align-items: center;
    }

    .btn-action {
        display: inline-block;
        padding: 7px 11px;
        border-radius: 5px;
        text-decoration: none;
        color: white;
        font-size: 13px;
        border: none;
        cursor: pointer;
    }

    .btn-detail {
        background-color: #193A60;
    }

    .btn-edit {
        background-color: #e5a000;
    }

    .btn-delete {
        background-color: #EF4438;
    }

    .btn-detail:hover {
        background-color: #122d4b;
    }

    .btn-edit:hover {
        background-color: #c98c00;
    }

    .btn-delete:hover {
        background-color: #d9362c;
    }

    .empty-message {
        text-align: center;
        padding: 30px;
        color: #777;
    }

    @media (max-width: 600px) {
        .books-container h1 {
            font-size: 24px;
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
                        <td>{{ $book->id }}</td>

                        <td>
                            <strong>{{ $book->title }}</strong>
                        </td>

                        <td>{{ $book->author }}</td>

                        <td>{{ $book->year }}</td>

                        <td>{{ $book->stock }}</td>

                        <td>
                            {{ $book->category ? $book->category->name : 'Belum ditentukan' }}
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

                                    <button type="submit"
                                            class="btn-action btn-delete">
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
