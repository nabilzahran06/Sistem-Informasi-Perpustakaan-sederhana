
@extends('layouts.app')

@section('title', 'Manajemen Pengguna')

@section('content')
<style>
    .users-container {
        max-width: 1000px;
        margin: 0 auto;
    }

    .users-container h1 {
        color: #193A60;
        margin-bottom: 8px;
    }

    .users-description {
        color: #666;
        margin-bottom: 22px;
    }

    .add-user-button {
        display: inline-block;
        background: #193A60;
        color: white;
        padding: 10px 16px;
        text-decoration: none;
        border-radius: 6px;
        margin-bottom: 20px;
        font-weight: 600;
    }

    .add-user-button:hover {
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

    .users-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 650px;
    }

    .users-table th {
        background: #193A60;
        color: white;
        padding: 13px;
        text-align: left;
    }

    .users-table td {
        padding: 13px;
        border-bottom: 1px solid #eee;
        color: #333;
    }

    .users-table tbody tr:hover {
        background: #f8fafd;
    }

    .role-badge {
        display: inline-block;
        background: #e8f0f8;
        color: #193A60;
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 13px;
        font-weight: 600;
    }

    .action-button {
        display: inline-block;
        padding: 7px 11px;
        border-radius: 5px;
        text-decoration: none;
        font-size: 13px;
        margin: 2px;
    }

    .edit-button {
        background: #ffc107;
        color: #333;
    }

    .delete-button {
        background: #EF4438;
        color: white;
        border: none;
        padding: 7px 11px;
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

    /* Modal Hapus Pengguna */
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
        max-width: 430px;
        padding: 30px;
        border-radius: 14px;
        text-align: center;
        box-shadow: 0 10px 35px rgba(0, 0, 0, 0.15);
        animation: modalAppear 0.2s ease;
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
        width: 55px;
        height: 55px;
        display: flex;
        justify-content: center;
        align-items: center;
        background: #fff0ef;
        color: #EF4438;
        border-radius: 50%;
        font-size: 25px;
        font-weight: bold;
    }

    .modal-content h2 {
        color: #193A60;
        font-size: 21px;
        margin: 0;
    }

    .modal-content p {
        color: #666;
        line-height: 1.6;
        margin-bottom: 25px;
    }

    .modal-content strong {
        color: #193A60;
    }

    .modal-actions {
        display: flex;
        justify-content: center;
        gap: 12px;
    }

    .cancel-button,
    .confirm-delete-button {
        padding: 11px 18px;
        border-radius: 7px;
        font-weight: 600;
        cursor: pointer;
        border: none;
        font-size: 14px;
    }

    .cancel-button {
        background: white;
        color: #193A60;
        border: 1px solid #193A60;
    }

    .confirm-delete-button {
        background: #EF4438;
        color: white;
    }

    .cancel-button:hover {
        background: #f0f3f7;
    }

    .confirm-delete-button:hover {
        background: #d9362c;
    }

    @keyframes modalAppear {
        from {
            opacity: 0;
            transform: translateY(10px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @media (max-width: 600px) {
        .table-card {
            padding: 12px;
        }

        .modal-content {
            padding: 24px 18px;
        }

        .modal-actions {
            flex-direction: column-reverse;
        }

        .cancel-button,
        .confirm-delete-button {
            width: 100%;
        }
    }
</style>

<div class="users-container">

    <h1>Manajemen Pengguna</h1>

    <p class="users-description">
        Kelola data pengguna dan hak akses sistem perpustakaan.
    </p>

    <a href="{{ route('users.create') }}" class="add-user-button">
        + Tambah User
    </a>

    <div class="table-card">

        @if($users->count() > 0)
            <div style="overflow-x: auto;">
                <table class="users-table">
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Nama</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($users as $user)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $user->name }}</td>
                                <td>{{ $user->email }}</td>
                                <td>
                                    <span class="role-badge">
                                        {{ $user->role }}
                                    </span>
                                </td>
                                <td>
                                    <a href="{{ route('users.edit', $user->id) }}"
                                       class="action-button edit-button">
                                        Edit
                                    </a>

                                    <form action="{{ route('users.destroy', $user->id) }}"
                                          method="POST"
                                          class="delete-form"
                                          data-name="{{ $user->name }}"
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
                Belum ada pengguna.
            </p>
        @endif

    </div>

</div>

<!-- Modal Konfirmasi Hapus -->
<div class="delete-modal" id="deleteModal">
    <div class="modal-content">

        <div class="modal-heading">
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
            <h2>Konfirmasi Hapus Pengguna</h2>
        </div>

        <p>
            Apakah Anda yakin ingin menghapus pengguna
            <strong id="deleteUserName"></strong>?
            Data pengguna yang dihapus tidak dapat dikembalikan.
        </p>

        <div class="modal-actions">
            <button type="button"
                class="cancel-button"
                onclick="closeDeleteModal()">
                Batal
            </button>

            <button type="button"
                class="confirm-delete-button"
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

        const userName = selectedDeleteForm.dataset.name;

        document.getElementById('deleteUserName').textContent = userName;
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

    document.getElementById('deleteModal').addEventListener('click', function(e) {
        if (e.target === this) {
            closeDeleteModal();
        }
    });

    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            closeDeleteModal();
        }
    });
</script>

@endsection
