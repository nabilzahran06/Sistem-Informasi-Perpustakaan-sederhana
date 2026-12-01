
@extends('layouts.app')

@section('title', 'Detail Peminjaman')

@section('content')
<style>
    .borrowing-detail-container {
        max-width: 900px;
        margin: 0 auto;
    }

    .borrowing-detail-container h1 {
        color: #193A60;
        margin-bottom: 20px;
    }

    .detail-card {
        background: #fff;
        padding: 25px;
        border-radius: 10px;
        margin-bottom: 25px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.06);
    }

    .detail-card h3 {
        color: #193A60;
        margin-top: 0;
        margin-bottom: 20px;
    }

    .detail-info {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 18px;
    }

    .detail-item p {
        margin: 0;
    }

    .detail-label {
        color: #666;
        font-size: 14px;
        margin-bottom: 6px !important;
    }

    .detail-value {
        color: #193A60;
        font-weight: 600;
    }

    .borrowing-table {
        width: 100%;
        border-collapse: collapse;
    }

    .borrowing-table th {
        background: #193A60;
        color: white;
        padding: 13px;
        text-align: left;
    }

    .borrowing-table td {
        padding: 13px;
        border-bottom: 1px solid #eee;
    }

    .status-badge {
        display: inline-block;
        background: #e8f0f8;
        color: #193A60;
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 13px;
        font-weight: 600;
    }

    .success-message {
        background: #e8f5e9;
        color: #2e7d32;
        padding: 12px 15px;
        border-radius: 6px;
        margin-bottom: 20px;
    }

    .back-button {
        display: inline-block;
        background: #193A60;
        color: white;
        padding: 10px 16px;
        border-radius: 6px;
        text-decoration: none;
        margin-bottom: 20px;
    }

    .return-button {
        background: #EF4438;
        color: white;
        border: none;
        padding: 11px 18px;
        border-radius: 6px;
        cursor: pointer;
        font-size: 14px;
        font-weight: 600;
    }

    .return-button:hover {
        background: #d9362c;
    }

    .return-section {
        text-align: right;
        margin-top: 20px;
    }

    @media (max-width: 600px) {
        .detail-info {
            grid-template-columns: 1fr;
        }

        .detail-card {
            padding: 18px;
        }
    }
</style>

<div class="borrowing-detail-container">

    <h1>Detail Peminjaman</h1>

    <a href="{{ route('borrowings.index') }}" class="back-button">
        Kembali
    </a>

    @if(session('success'))
        <div class="success-message">
            {{ session('success') }}
        </div>
    @endif

    <div class="detail-card">
        <h3>Informasi Peminjaman</h3>

        <div class="detail-info">
            <div class="detail-item">
                <p class="detail-label">ID Peminjaman</p>
                <p class="detail-value">{{ $borrowing->id }}</p>
            </div>

            <div class="detail-item">
                <p class="detail-label">Anggota</p>
                <p class="detail-value">{{ $borrowing->member->name }}</p>
            </div>

            <div class="detail-item">
                <p class="detail-label">Petugas</p>
                <p class="detail-value">{{ $borrowing->user->name }}</p>
            </div>

            <div class="detail-item">
                <p class="detail-label">Tanggal Peminjaman</p>
                <p class="detail-value">{{ $borrowing->borrowing_date }}</p>
            </div>

            <div class="detail-item">
                <p class="detail-label">Jatuh Tempo</p>
                <p class="detail-value">{{ $borrowing->due_date }}</p>
            </div>

            <div class="detail-item">
                <p class="detail-label">Tanggal Pengembalian</p>
                <p class="detail-value">
                    {{ $borrowing->return_date ?? 'Belum dikembalikan' }}
                </p>
            </div>

            <div class="detail-item">
                <p class="detail-label">Status</p>
                <p>
                    <span class="status-badge">
                        {{ $borrowing->status }}
                    </span>
                </p>
            </div>
        </div>
    </div>

    <div class="detail-card">
        <h3>Daftar Buku</h3>

        <div style="overflow-x: auto;">
            <table class="borrowing-table">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Judul Buku</th>
                        <th>Jumlah</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($borrowing->borrowingDetails as $detail)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $detail->book->title }}</td>
                            <td>{{ $detail->quantity }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" style="text-align: center;">
                                Belum ada buku dalam peminjaman ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($borrowing->status === 'borrowed')
            <div class="return-section">
                <form action="{{ route('borrowings.return', $borrowing->id) }}"
                      method="POST">
                    @csrf

                    <button type="submit"
                        class="return-button"
                        onclick="return confirm('Yakin ingin mengembalikan semua buku?')">
                        Kembalikan Buku
                    </button>
                </form>
            </div>
        @endif
    </div>

</div>
@endsection
