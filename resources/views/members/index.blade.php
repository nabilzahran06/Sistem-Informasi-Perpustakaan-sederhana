
@extends('layouts.app')

@section('title', 'Daftar Anggota')

@section('content')
<style>
    .members-container {
        max-width: 1100px;
        margin: 0 auto;
    }

    .members-container h1 {
        color: #193A60;
        margin-bottom: 8px;
    }

    .members-description {
        color: #666;
        margin-bottom: 22px;
    }

    .add-member-button {
        display: inline-block;
        background: #193A60;
        color: white;
        padding: 10px 16px;
        text-decoration: none;
        border-radius: 6px;
        margin-bottom: 20px;
        font-weight: 600;
    }

    .add-member-button:hover {
        background: #122b49;
    }

    .success-message {
        background: #e8f5e9;
        color: #2e7d32;
        padding: 12px 15px;
        border-radius: 6px;
        margin-bottom: 20px;
    }

    .table-card {
        background: white;
        padding: 20px;
        border-radius: 10px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.06);
    }

    .members-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 900px;
    }

    .members-table th {
        background: #193A60;
        color: white;
        padding: 13px;
        text-align: left;
        white-space: nowrap;
    }

    .members-table td {
        padding: 12px 13px;
        border-bottom: 1px solid #eee;
        color: #333;
    }

    .members-table tbody tr:hover {
        background: #f8fafd;
    }

    .action-button {
        display: inline-block;
        padding: 6px 10px;
        border-radius: 5px;
        text-decoration: none;
        font-size: 13px;
        margin: 2px;
    }

    .detail-button {
        background: #193A60;
        color: white;
    }

    .edit-button {
        background: #ffc107;
        color: #333;
    }

    .delete-button {
        background: #EF4438;
        color: white;
        border: none;
        padding: 7px 10px;
        border-radius: 5px;
        cursor: pointer;
        font-size: 13px;
        margin: 2px;
    }

    .empty-message {
        text-align: center;
        color: #777;
        padding: 25px;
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

    .modal-member-name {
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

<div class="members-container">

    <h1>Daftar Anggota</h1>
    <p class="members-description">
        Kelola data anggota perpustakaan.
    </p>

    <a href="{{ route('members.create') }}" class="add-member-button">
        + Tambah Anggota
    </a>

    @if(session('success'))
        <div class="success-message">
            {{ session('success') }}
        </div>
    @endif

    <div class="table-card">
        @if($members->count() > 0)
            <div style="overflow-x: auto;">
                <table class="members-table">
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Kode Anggota</th>
                            <th>Nama Lengkap</th>
                            <th>Email</th>
                            <th>Nomor Telepon</th>
                            <th>Alamat</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($members as $member)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $member->member_code }}</td>
                                <td>{{ $member->name }}</td>
                                <td>{{ $member->email }}</td>
                                <td>{{ $member->phone }}</td>
                                <td>{{ $member->address }}</td>
                                <td>
                                    <a href="{{ route('members.show', $member->id) }}"
                                       class="action-button detail-button">
                                        Detail
                                    </a>

                                    <a href="{{ route('members.edit', $member->id) }}"
                                       class="action-button edit-button">
                                        Edit
                                    </a>

                                    <form action="{{ route('members.destroy', $member->id) }}"
                                          method="POST"
                                          class="delete-form"
                                          data-name="{{ $member->name }}"
                                          style="display:inline;">
                                        @csrf
                                        @method('DELETE')

                                        <button type="button"
                                                class="delete-button"
                                                onclick="openDeleteModal(this)">
                                            Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <p class="empty-message">
                Belum ada data anggota.
            </p>
        @endif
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

        <h2>Konfirmasi Hapus Anggota</h2>

        <p>
            Apakah lo yakin ingin menghapus anggota
            <span class="modal-member-name" id="deleteMemberName"></span>?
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

        document.getElementById('deleteMemberName').textContent =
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