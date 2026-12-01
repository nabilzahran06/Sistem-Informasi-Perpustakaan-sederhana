
@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')

<style>
    .dashboard-header {
        margin-bottom: 25px;
    }

    .dashboard-header h1 {
        color: #193A60;
        font-size: 28px;
        margin-bottom: 8px;
    }

    .dashboard-header p {
        color: #526174;
        font-size: 15px;
        margin: 0;
    }

    .dashboard-stats {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 20px;
    }

    .dashboard-card {
        background: white;
        padding: 24px;
        border-radius: 12px;
        box-shadow: 0 3px 12px rgba(0, 0, 0, 0.06);
        border: 1px solid #edf0f5;
    }

    .dashboard-card-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        margin-bottom: 20px;
    }

    .dashboard-card h3 {
        color: #526174;
        font-size: 15px;
        font-weight: 600;
        margin: 0;
    }

    .dashboard-icon {
        width: 42px;
        height: 42px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 9px;
        background: #eaf0f7;
        color: #193A60;
        font-size: 21px;
        flex-shrink: 0;
    }

    .dashboard-card p {
        color: #193A60;
        font-size: 32px;
        font-weight: bold;
        margin: 0;
    }

    @media (max-width: 900px) {
        .dashboard-stats {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 500px) {
        .dashboard-stats {
            grid-template-columns: 1fr;
        }

        .dashboard-card {
            padding: 20px;
        }
    }
</style>

<div class="dashboard-header">
    <h1>Dashboard</h1>
    <p>Selamat datang di Sistem Informasi Perpustakaan.</p>
</div>

<div class="dashboard-stats">

    <div class="dashboard-card">
        <div class="dashboard-card-top">
            <h3>Jumlah Judul Buku</h3>
            <div class="dashboard-icon">📚</div>
        </div>
        <p>{{ $totalBooks }}</p>
    </div>

    <div class="dashboard-card">
        <div class="dashboard-card-top">
            <h3>Jumlah Stok Buku</h3>
            <div class="dashboard-icon">📖</div>
        </div>
        <p>{{ $totalStock }}</p>
    </div>

    <div class="dashboard-card">
        <div class="dashboard-card-top">
            <h3>Jumlah Member</h3>
            <div class="dashboard-icon">👥</div>
        </div>
        <p>{{ $totalMembers }}</p>
    </div>

    <div class="dashboard-card">
        <div class="dashboard-card-top">
            <h3>Sedang Dipinjam</h3>
            <div class="dashboard-icon">📋</div>
        </div>
        <p>{{ $totalBorrowed }}</p>
    </div>

</div>

@endsection
