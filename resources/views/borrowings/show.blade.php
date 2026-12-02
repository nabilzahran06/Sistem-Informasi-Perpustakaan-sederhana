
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
        background: #218653;
        color: white;
        border: none;
        padding: 11px 18px;
        border-radius: 6px;
        cursor: pointer;
        font-size: 14px;
        font-weight: 600;
    }

    .return-button:hover {
        background: #176b40;
    }

    .return-section {
        text-align: right;
        margin-top: 20px;
    }

    /* Modal Pengembalian */
    .return-modal {
        display: none;
        position: fixed;
        inset: 0;
        background: rgba(0, 0, 0, 0.45);
        z-index: 9999;
        justify-content: center;
        align-items: center;
        padding: 20px;
    }

    .return-modal-content {
        background: white;
        width: 100%;
        max-width: 430px;
        padding: 30px;
        border-radius: 14px;
        text-align: center;
        box-shadow: 0 10px 35px rgba(0, 0, 0, 0.15);
        animation: modalAppear 0.2s ease;
    }

    .return-modal-heading {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 12px;
        margin-bottom: 15px;
    }

    .return-modal-icon {
        width: 55px;
        height: 55px;
        border-radius: 50%;
        background: #e8f5ee;
        color: #218653;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 28px;
        font-weight: bold;
    }

    .return-modal-content h2 {
        color: #193A60;
        font-size: 21px;
        margin: 0;
    }

    .return-modal-content p {
        color: #666;
        line-height: 1.6;
        margin-bottom: 25px;
    }

    .return-modal-actions {
        display: flex;
        justify-content: center;
        gap: 12px;
    }

    .return-cancel,
    .return-confirm {
        padding: 11px 18px;
        border-radius: 7px;
        font-weight: 600;
        cursor: pointer;
        border: none;
        font-size: 14px;
    }

    .return-cancel {
        background: white;
        color: #193A60;
        border: 1px solid #193A60;
    }

    .return-confirm {
        background: #218653;
        color: white;
    }

    .return-cancel:hover {
        background: #f0f3f7;
    }

    .return-confirm:hover {
        background: #176b40;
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
        .detail-info {
            grid-template-columns: 1fr;
        }

        .detail-card {
            padding: 18px;
        }

        .return-modal-content {
            padding: 24px 18px;
        }

        .return-modal-actions {
            flex-direction: column-reverse;
        }

        .return-cancel,
        .return-confirm {
            width: 100%;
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
                      method="POST"
                      id="returnForm">
                    @csrf

                    <button type="button"
                        class="return-button"
                        onclick="openReturnModal()">
                        Kembalikan Buku
                    </button>
                </form>
            </div>
        @endif
    </div>

</div>

<!-- Modal Konfirmasi Pengembalian -->
<div class="return-modal" id="returnModal">
    <div class="return-modal-content">

        <div class="return-modal-heading">
            <div class="return-modal-icon">
                ✓
            </div>

            <h2>Konfirmasi Pengembalian Buku</h2>
        </div>

        <p>
            Apakah Anda yakin ingin mengembalikan semua buku
            dalam transaksi peminjaman ini?
        </p>

        <div class="return-modal-actions">
            <button type="button"
                class="return-cancel"
                onclick="closeReturnModal()">
                Batal
            </button>

            <button type="button"
                class="return-confirm"
                onclick="confirmReturn()">
                Ya, Kembalikan
            </button>
        </div>

    </div>
</div>

<script>
    function openReturnModal() {
        document.getElementById('returnModal').style.display = 'flex';
    }

    function closeReturnModal() {
        document.getElementById('returnModal').style.display = 'none';
    }

    function confirmReturn() {
        document.getElementById('returnForm').submit();
    }

    document.getElementById('returnModal').addEventListener('click', function(e) {
        if (e.target === this) {
            closeReturnModal();
        }
    });

    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            closeReturnModal();
        }
    });
</script>

@endsection
