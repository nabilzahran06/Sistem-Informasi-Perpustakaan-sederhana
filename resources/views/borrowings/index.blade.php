
@extends('layouts.app')

@section('title', 'Daftar Peminjaman')

@section('content')

<style>
    .borrowings-container {
        width: 100%;
    }

    .borrowings-container h1 {
        color: #193A60;
        font-size: 30px;
        margin-bottom: 10px;
    }

    .borrowings-description {
        color: #555;
        margin-bottom: 25px;
    }

    .borrowings-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        flex-wrap: wrap;
        margin-bottom: 20px;
    }

    .borrowings-header h3 {
        color: #193A60;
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

    .borrowings-table {
        width: 100%;
        min-width: 850px;
        border-collapse: collapse;
    }

    .borrowings-table th {
        background-color: #193A60;
        color: white;
        padding: 15px;
        text-align: left;
        font-size: 14px;
    }

    .borrowings-table td {
        padding: 15px;
        border-bottom: 1px solid #eee;
        font-size: 14px;
        color: #333;
    }

    .borrowings-table tbody tr:hover {
        background-color: #f8faff;
    }

    .borrowings-table tbody tr:last-child td {
        border-bottom: none;
    }

    .status-badge {
        display: inline-block;
        padding: 6px 11px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
        background-color: #eaf0f8;
        color: #193A60;
    }

    .btn-detail {
        display: inline-block;
        padding: 7px 12px;
        background-color: #193A60;
        color: white;
        text-decoration: none;
        border-radius: 5px;
        font-size: 13px;
    }

    .btn-detail:hover {
        background-color: #122d4b;
    }

    .empty-message {
        text-align: center;
        padding: 30px;
        color: #777;
    }

    @media (max-width: 600px) {
        .borrowings-container h1 {
            font-size: 24px;
        }
    }
</style>

<div class="borrowings-container">

    <h1>Daftar Peminjaman</h1>

    <p class="borrowings-description">
        Kelola dan pantau data peminjaman buku perpustakaan.
    </p>

    @if(session('success'))
        <div class="success-message">
            {{ session('success') }}
        </div>
    @endif

    <div class="borrowings-header">
        <h3>Data Peminjaman</h3>

        <a href="{{ route('borrowings.create') }}" class="btn-add">
            + Tambah Peminjaman
        </a>
    </div>

    <div class="table-container">
        <table class="borrowings-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Anggota</th>
                    <th>Petugas</th>
                    <th>Tanggal Peminjaman</th>
                    <th>Jatuh Tempo</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse($borrowings as $borrowing)
                    <tr>
                        <td>{{ $borrowing->id }}</td>

                        <td>{{ $borrowing->member->name }}</td>

                        <td>{{ $borrowing->user->name }}</td>

                        <td>{{ $borrowing->borrowing_date }}</td>

                        <td>{{ $borrowing->due_date }}</td>

                        <td>
                            <span class="status-badge">
                                {{ $borrowing->status }}
                            </span>
                        </td>

                        <td>
                            <a href="{{ route('borrowings.show', $borrowing->id) }}"
                               class="btn-detail">
                                Detail
                            </a>
                        </td>
                    </tr>

                @empty
                    <tr>
                        <td colspan="7" class="empty-message">
                            Belum ada data peminjaman.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>

@endsection