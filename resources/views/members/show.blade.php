
@extends('layouts.app')

@section('title', 'Detail Anggota')

@section('content')
<style>
    .member-detail-container {
        max-width: 850px;
        margin: 0 auto;
    }

    .member-detail-container h1 {
        color: #193A60;
        margin-bottom: 20px;
    }

    .member-card {
        background: #fff;
        padding: 25px;
        border-radius: 10px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.06);
        margin-bottom: 20px;
    }

    .member-card h3 {
        color: #193A60;
        margin-top: 0;
        margin-bottom: 22px;
    }

    .member-info {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 22px;
    }

    .member-info-item p {
        margin: 0;
    }

    .info-label {
        color: #666;
        font-size: 14px;
        margin-bottom: 6px !important;
    }

    .info-value {
        color: #193A60;
        font-weight: 600;
        overflow-wrap: anywhere;
    }

    .member-code {
        display: inline-block;
        background: #e8f0f8;
        color: #193A60;
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 13px;
        font-weight: 600;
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

    .back-button:hover {
        background: #122b49;
    }

    @media (max-width: 600px) {
        .member-info {
            grid-template-columns: 1fr;
        }

        .member-card {
            padding: 18px;
        }
    }
</style>

<div class="member-detail-container">

    <h1>Detail Anggota</h1>

    <a href="{{ route('members.index') }}" class="back-button">
        Kembali ke Daftar Anggota
    </a>

    <div class="member-card">
        <h3>Informasi Anggota</h3>

        <div class="member-info">

            <div class="member-info-item">
                <p class="info-label">ID Anggota</p>
                <p class="info-value">{{ $member->id }}</p>
            </div>

            <div class="member-info-item">
                <p class="info-label">Kode Anggota</p>
                <p>
                    <span class="member-code">
                        {{ $member->member_code }}
                    </span>
                </p>
            </div>

            <div class="member-info-item">
                <p class="info-label">Nama Lengkap</p>
                <p class="info-value">{{ $member->name }}</p>
            </div>

            <div class="member-info-item">
                <p class="info-label">Email</p>
                <p class="info-value">{{ $member->email }}</p>
            </div>

            <div class="member-info-item">
                <p class="info-label">Nomor Telepon</p>
                <p class="info-value">{{ $member->phone ?? '-' }}</p>
            </div>

            <div class="member-info-item">
                <p class="info-label">Alamat</p>
                <p class="info-value">{{ $member->address ?? '-' }}</p>
            </div>

        </div>
    </div>

</div>
@endsection
