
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
</style>

<div class="users-container">

    <h1>Manajemen Pengguna</h1>

    <p class="users-description">
        Kelola data pengguna dan hak akses sistem perpustakaan.
    </p>

    <a href="{{ route('users.create') }}" class="add-user-button">
        + Tambah User
    </a>

    @if(session('success'))
        <div class="success-message">
            {{ session('success') }}
        </div>
    @endif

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
                                          style="display:inline;">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                            class="delete-button"
                                            onclick="return confirm('Yakin ingin menghapus user ini?')">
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
@endsection
