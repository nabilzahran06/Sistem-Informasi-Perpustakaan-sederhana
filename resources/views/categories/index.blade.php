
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

    .category-error {
        background: #fdecea;
        color: #c62828;
    }

    .category-empty {
        text-align: center !important;
        padding: 30px !important;
        color: #777;
    }

    /* Modal konfirmasi hapus */
    .delete-modal {
        display: none;
        position: fixed;
        inset: 0;
        background: rgba(0, 0, 0, 0.45);
        z-index: 9999;
        justify-content: center;
        align-items: center;
        padding: 20px;
    }

    .modal-content {
        background: white;
        width: 100%;
        max-width: 420px;
        padding: 30px;
        border-radius: 12px;
        text-align: center;
        box-shadow: 0 10px 35px rgba(0, 0, 0, 0.2);
        animation: modalFadeIn 0.2s ease;
    }

    @keyframes modalFadeIn {
        from {
            opacity: 0;
            transform: translateY(-10px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .modal-icon {
        width: 58px;
        height: 58px;
        margin: 0 auto 18px;
        border-radius: 50%;
        background: #fff0ef;
        color: #EF4438;
        display: flex;
        justify-content: center;
        align-items: center;
    }

    .modal-content h2 {
        color: #193A60;
        font-size: 21px;
        margin-bottom: 12px;
    }

    .modal-content p {
        color: #666;
        font-size: 14px;
        line-height: 1.6;
        margin-bottom: 25px;
    }

    .modal-category-name {
        color: #193A60;
        font-weight: bold;
    }

    .modal-actions {
        display: flex;
        justify-content: center;
        gap: 10px;
    }

    .modal-btn {
        padding: 10px 18px;
        border: none;
        border-radius: 6px;
        font-size: 13px;
        font-weight: bold;
        cursor: pointer;
    }

    .modal-btn-cancel {
        background: #e3eaf2;
        color: #193A60;
    }

    .modal-btn-delete {
        background: #EF4438;
        color: white;
    }

    @media (max-width: 480px) {
        .modal-content {
            padding: 25px 20px;
        }

        .modal-actions {
            flex-direction: column;
        }

        .modal-btn {
            width: 100%;
        }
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
                                          class="delete-form"
                                          data-name="{{ $category->name }}">
                                        @csrf
                                        @method('DELETE')

                                        <button type="button"
                                                class="category-btn category-btn-delete"
                                                onclick="openDeleteModal(this)">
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

<!-- Modal Konfirmasi Hapus -->
<div class="delete-modal" id="deleteModal">
    <div class="modal-content">

        <div class="modal-icon">
            <svg xmlns="http://www.w3.org/2000/svg"
                 width="26" height="26" viewBox="0 0 24 24"
                 fill="none" stroke="currentColor" stroke-width="2"
                 stroke-linecap="round" stroke-linejoin="round">
                <path d="M3 6h18"/>
                <path d="M8 6V4h8v2"/>
                <path d="m19 6-1 14H6L5 6"/>
                <path d="M10 11v6"/>
                <path d="M14 11v6"/>
            </svg>
        </div>

        <h2>Konfirmasi Hapus Kategori</h2>

        <p>
            Apakah lo yakin ingin menghapus kategori
            <span class="modal-category-name" id="deleteCategoryName"></span>?
            <br>
            Data yang sudah dihapus tidak dapat dikembalikan.
        </p>

        <div class="modal-actions">
            <button type="button"
                    class="modal-btn modal-btn-cancel"
                    onclick="closeDeleteModal()">
                Batal
            </button>

            <button type="button"
                    class="modal-btn modal-btn-delete"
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

        document.getElementById('deleteCategoryName').textContent =
            selectedDeleteForm.dataset.name;

        document.getElementById('deleteModal').style.display = 'flex';
    }

    function closeDeleteModal() {
        document.getElementById('deleteModal').style.display = 'none';
        selectedDeleteForm = null;
    }

    function confirmDelete() {
        if (selectedDeleteForm) {
            selectedDeleteForm.submit();
        }
    }

    // Tutup modal jika area luar modal diklik
    document.getElementById('deleteModal').addEventListener('click', function(event) {
        if (event.target === this) {
            closeDeleteModal();
        }
    });

    // Tutup modal dengan tombol Escape
    document.addEventListener('keydown', function(event) {
        if (event.key === 'Escape') {
            closeDeleteModal();
        }
    });
</script>
@endsection