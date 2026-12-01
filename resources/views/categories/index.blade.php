
@extends('layouts.app')

@section('title', 'Daftar Kategori')

@section('content')

<style>
    .category-page {
        color: #333;
    }

    .category-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        flex-wrap: wrap;
        margin-bottom: 25px;
    }

    .category-header h1 {
        color: #193A60;
        margin: 0;
        font-size: 27px;
    }

    .category-card {
        background: white;
        padding: 25px;
        border-radius: 10px;
        box-shadow: 0 3px 12px rgba(0, 0, 0, 0.06);
    }

    .category-table-wrapper {
        overflow-x: auto;
    }

    .category-table {
        width: 100%;
        border-collapse: collapse;
    }

    .category-table th,
    .category-table td {
        padding: 14px 12px;
        text-align: left;
        border-bottom: 1px solid #e8edf3;
    }

    .category-table th {
        background: #193A60;
        color: white;
    }

    .category-table tr:hover td {
        background: #f8fafd;
    }

    .category-btn {
        display: inline-block;
        padding: 9px 14px;
        border: none;
        border-radius: 6px;
        text-decoration: none;
        font-size: 13px;
        cursor: pointer;
        font-weight: bold;
    }

    .category-btn-add,
    .category-btn-delete {
        background: #EF4438;
        color: white;
    }

    .category-btn-edit {
        background: #193A60;
        color: white;
    }

    .category-btn-back {
        background: #e3eaf2;
        color: #193A60;
    }

    .category-actions {
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .category-actions form {
        margin: 0;
    }

    .category-alert {
        padding: 12px 15px;
        border-radius: 6px;
        margin-bottom: 18px;
    }

    .category-success {
        background: #e8f7ee;
        color: #207544;
    }

    .category-error {
        background: #fdecea;
        color: #c62828;
    }

    .category-empty {
        text-align: center !important;
        padding: 30px !important;
        color: #777;
    }
</style>

<div class="category-page">

    <div class="category-header">
        <h1>Daftar Kategori Buku</h1>

        <a href="{{ route('categories.create') }}"
           class="category-btn category-btn-add">
            + Tambah Kategori
        </a>
    </div>

    @if(session('success'))
        <div class="category-alert category-success">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="category-alert category-error">
            {{ session('error') }}
        </div>
    @endif

    <div class="category-card">
        <div class="category-table-wrapper">
            <table class="category-table">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nama Kategori</th>
                        <th>Jumlah Buku</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($categories as $category)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $category->name }}</td>
                            <td>{{ $category->books_count }}</td>
                            <td>
                                <div class="category-actions">
                                    <a href="{{ route('categories.edit', $category->id) }}"
                                       class="category-btn category-btn-edit">
                                        Edit
                                    </a>

                                    <form action="{{ route('categories.destroy', $category->id) }}"
                                          method="POST"
                                          onsubmit="return confirm('Yakin ingin menghapus kategori ini?')">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="category-btn category-btn-delete">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="category-empty">
                                Belum ada kategori buku.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div style="margin-top: 20px;">
        <a href="{{ route('books.index') }}"
           class="category-btn category-btn-back">
            Kembali ke Daftar Buku
        </a>
    </div>

</div>

@endsection
