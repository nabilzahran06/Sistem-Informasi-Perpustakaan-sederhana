
@extends('layouts.app')

@section('title', 'Daftar Peminjaman')

@section('content')

<style>
    .borrowings-container {
        width: 100%;
    }

    .borrowings-container h1 {
        color: #193A60;
        font-size: 28px;
        margin-bottom: 8px;
    }

    .borrowings-description {
        color: #64748b;
        margin-bottom: 25px;
    }

    .borrowings-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        flex-wrap: wrap;
        margin-bottom: 18px;
    }

    .borrowings-header h3 {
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

    /* Kotak putih seperti halaman Daftar Buku */
    .table-container {
        width: 100%;
        overflow-x: auto;
        background: white;
        border-radius: 12px;
        box-shadow: 0 3px 12px rgba(0, 0, 0, 0.05);
        padding: 20px;
    }

    .borrowings-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 850px;
    }

    .borrowings-table th {
        background: #193A60;
        color: white;
        padding: 15px;
        text-align: left;
        font-size: 14px;
        font-weight: 600;
        white-space: nowrap;
    }

    .borrowings-table th:first-child {
        border-radius: 6px 0 0 0;
    }

    .borrowings-table th:last-child {
        border-radius: 0 6px 0 0;
    }

    .borrowings-table td {
        padding: 15px;
        border-bottom: 1px solid #e5eaf0;
        font-size: 14px;
        color: #334155;
        vertical-align: middle;
    }

    .borrowings-table tbody tr:last-child td {
        border-bottom: 1px solid #e5eaf0;
    }

    .borrowings-table tbody tr:hover {
        background: #f8faff;
    }

    .borrowing-id {
        color: #64748b;
        font-weight: 600;
    }

    .member-name {
        color: #193A60;
        font-weight: 600;
    }

    .status-badge {
        display: inline-block;
        padding: 6px 11px;
        border-radius: 20px;
        background: #eaf0f8;
        color: #193A60;
        font-size: 12px;
        font-weight: 600;
        white-space: nowrap;
    }

    .btn-detail {
        display: inline-block;
        padding: 8px 12px;
        border-radius: 5px;
        text-decoration: none;
        color: white;
        font-size: 13px;
        font-weight: 500;
        background: #193A60;
        transition: 0.2s;
    }

    .btn-detail:hover {
        background: #122d4b;
    }

    .empty-message {
        text-align: center;
        padding: 35px !important;
        color: #64748b !important;
    }

    @media (max-width: 600px) {
        .borrowings-container h1 {
            font-size: 24px;
        }

        .table-container {
            padding: 12px;
        }

        .borrowings-header {
            align-items: flex-start;
        }
    }
</style>

<div class="borrowings-container">

    <h1>Daftar Peminjaman</h1>

    <p class="borrowings-description">
        Kelola dan pantau data peminjaman buku perpustakaan.
    </p>

    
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
                        <td>
                            <span class="borrowing-id">
                                {{ $borrowing->id }}
                            </span>
                        </td>

                        <td>
                            <span class="member-name">
                                {{ $borrowing->member->name }}
                            </span>
                        </td>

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
