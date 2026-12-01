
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
                                          style="display:inline;">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                            class="delete-button"
                                            onclick="return confirm('Yakin ingin menghapus anggota ini?')">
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
@endsection
