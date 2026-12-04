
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

    .action-buttons form {
        margin: 0;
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

    /* Modal Konfirmasi Hapus */
    .delete-modal {
        display: none;
        position: fixed;
        inset: 0;
        z-index: 9999;
        background: rgba(15, 23, 42, 0.55);
        justify-content: center;
        align-items: center;
        padding: 20px;
    }
    
    .delete-modal.show {
        display: flex;
    }

    .modal-content {
        width: 100%;
        max-width: 420px;
        background: #fff;
        border-radius: 12px;
        padding: 28px;
        box-shadow: 0 10px 35px rgba(0, 0, 0, 0.18);
        animation: modalFade 0.2s ease;
    }

    @keyframes modalFade {
        from {
            opacity: 0;
            transform: translateY(-10px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .modal-heading {
    display: flex;
    flex-direction: column;
    align-items: center;
    text-align: center;
    gap: 12px;
    margin-bottom: 15px;
    }

    .modal-icon {
    width: 52px;
    height: 52px;
    display: flex;
    justify-content: center;
    align-items: center;
    background: #fff0ef;
    color: #EF4438;
    border-radius: 50%;
    font-size: 26px;
    font-weight: bold;
    margin: 0;
    }

    .modal-content h2 {
    color: #193A60;
    font-size: 21px;
    margin: 0;
    }

    .modal-description {
        color: #64748b;
        font-size: 14px;
        line-height: 1.6;
        margin-bottom: 18px;
    }

    .book-delete-info {
        background: #f4f7fb;
        border: 1px solid #e5eaf0;
        border-radius: 8px;
        padding: 13px;
        margin-bottom: 23px;
    }

    .book-delete-info span {
        display: block;
        color: #193A60;
        font-size: 14px;
        font-weight: 600;
        overflow-wrap: anywhere;
    }

    .modal-actions {
        display: flex;
        justify-content: flex-end;
        gap: 10px;
    }

    .btn-cancel,
    .btn-confirm-delete {
        padding: 11px 16px;
        border-radius: 6px;
        font-size: 13px;
        font-weight: 600;
        cursor: pointer;
        transition: 0.2s;
    }

    .btn-cancel {
        background: #fff;
        color: #193A60;
        border: 1px solid #cbd5e1;
    }

    .btn-cancel:hover {
        background: #f1f5f9;
    }

    .btn-confirm-delete {
        background: #EF4438;
        color: #fff;
        border: 1px solid #EF4438;
    }

    .btn-confirm-delete:hover {
        background: #d9362c;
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

        .modal-content {
            padding: 23px 20px;
        }
    }

    .pagination {
    margin-top: 20px;
    display: flex;
    justify-content: center;
    }

    .search-form {
    display: flex;
    gap: 8px;
    margin-bottom: 18px;
    flex-wrap: wrap;
    }

    .search-form input {
    flex: 1;
    min-width: 200px;
    padding: 11px 14px;
    border: 1px solid #cbd5e1;
    border-radius: 6px;
    font-size: 14px;
    outline: none;
    }

    .search-form input:focus {
    border-color: #193A60;
    }

    .search-form button,
    .btn-reset {
    padding: 11px 17px;
    border: none;
    border-radius: 6px;
    font-size: 14px;
    font-weight: 600;
    cursor: pointer;
    text-decoration: none;
    }

    .search-form button {
    background: #193A60;
    color: white;
    }

    .search-form button:hover {
    background: #122d4b;
    }

    .btn-reset {
    background: #e5eaf0;
    color: #193A60;
    }


    .search-form select {
    padding: 11px 14px;
    border: 1px solid #cbd5e1;
    border-radius: 6px;
    font-size: 14px;
    color: #334155;
    background: white;
    cursor: pointer;
    min-width: 170px;
    }
</style>

<div class="books-container">

    <h1>Daftar Buku Perpustakaan</h1>

    <p class="books-description">
        Kelola data buku yang tersedia di perpustakaan.
    </p>

    <div class="books-header">
        <h3>Data Buku</h3>

        <a href="{{ route('books.create') }}" class="btn-add">
        + Tambah Buku
        </a>
    </div>

    
    <form action="{{ route('books.index') }}" method="GET" class="search-form">
        <input
            type="text"
            name="search"
            placeholder="Cari judul atau penulis buku..."
            value="{{ $search ?? '' }}"
        >

        <select name="category_id">
        <option value="">Semua Kategori</option>

        @foreach($categories as $category)
            <option value="{{ $category->id }}"
                {{ ($categoryId ?? '') == $category->id ? 'selected' : '' }}>
                {{ $category->name }}
            </option>
        @endforeach
    </select>

    <button type="submit">Cari</button>

    @if(!empty($search) || !empty($categoryId))
        <a href="{{ route('books.index') }}" class="btn-reset">Reset</a>
    @endif
</form>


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
                                      class="delete-form"
                                      data-title="{{ $book->title }}">

                                    @csrf
                                    @method('DELETE')

                                    <button type="button"
                                            class="btn-action btn-delete"
                                            onclick="openDeleteModal(this)">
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

        <div class="pagination">
            {{ $books->links() }}
        </div>

    </div>

</div>

<!-- Modal Konfirmasi Hapus -->
<div class="delete-modal" id="deleteModal">

    <div class="modal-content">

        <div class="modal-heading">
   <div class="modal-icon">
    <svg xmlns="http://www.w3.org/2000/svg"
         width="26"
         height="26"
         viewBox="0 0 24 24"
         fill="none"
         stroke="currentColor"
         stroke-width="2"
         stroke-linecap="round"
         stroke-linejoin="round">
        <path d="M3 6h18"/>
        <path d="M8 6V4h8v2"/>
        <path d="m19 6-1 14H6L5 6"/>
        <path d="M10 11v6"/>
        <path d="M14 11v6"/>
    </svg>
</div>
    <h2>Konfirmasi Hapus Buku</h2>
</div>

        <p class="modal-description">
            Apakah kamu yakin ingin menghapus buku ini?
            Data yang sudah dihapus tidak dapat dikembalikan.
        </p>

        <div class="book-delete-info">
            <span id="deleteBookTitle"></span>
        </div>

        <div class="modal-actions">
            <button type="button"
                    class="btn-cancel"
                    onclick="closeDeleteModal()">
                Batal
            </button>

            <button type="button"
                    class="btn-confirm-delete"
                    onclick="confirmDelete()">
                Ya, Hapus
            </button>
        </div>

    </div>

</div>

<script>
    let selectedDeleteForm = null;

    function openDeleteModal(button) {
        selectedDeleteForm = button.closest('.delete-form');

        const bookTitle = selectedDeleteForm.dataset.title;

        document.getElementById('deleteBookTitle').textContent = bookTitle;

        document.getElementById('deleteModal').classList.add('show');
    }

    function closeDeleteModal() {
        document.getElementById('deleteModal').classList.remove('show');
        selectedDeleteForm = null;
    }

    function confirmDelete() {
        if (selectedDeleteForm) {
            selectedDeleteForm.submit();
        }
    }

    // Menutup modal jika area luar modal diklik
    document.getElementById('deleteModal').addEventListener('click', function(event) {
        if (event.target === this) {
            closeDeleteModal();
        }
    });

    // Menutup modal menggunakan tombol Escape
    document.addEventListener('keydown', function(event) {
        if (event.key === 'Escape') {
            closeDeleteModal();
        }
    });
</script>

@endsection
