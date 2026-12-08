
@extends('layouts.app')

@section('title', 'Tambah Anggota')

@section('content')

<style>
    .member-form-card {
        max-width: 550px;
        width: 100%;
        margin: 20px auto 0;
        background: white;
        padding: 30px;
        border-radius: 10px;
        box-shadow: 0 3px 12px rgba(0, 0, 0, 0.06);
        box-sizing: border-box;
    }

    .member-form-card h1 {
        margin: 0 0 25px;
        color: #193A60;
        font-size: 27px;
    }

    .member-form-group {
        margin-bottom: 18px;
    }

    .member-form-card label {
        display: block;
        margin-bottom: 8px;
        font-weight: bold;
        color: #193A60;
        font-size: 15px;
    }

    .member-form-card input,
    .member-form-card textarea {
        display: block;
        width: 100%;
        padding: 12px;
        border: 1px solid #d5dce5;
        border-radius: 6px;
        font-size: 15px;
        outline: none;
        box-sizing: border-box;
        font-family: Arial, Helvetica, sans-serif;
    }

    .member-form-card input:focus,
    .member-form-card textarea:focus {
        border-color: #193A60;
    }

    .member-form-card textarea {
        min-height: 110px;
        resize: vertical;
    }

    .member-form-error {
        background: #fdecea;
        color: #c62828;
        padding: 12px 15px;
        border-radius: 6px;
        margin-bottom: 20px;
    }

    .member-form-error ul {
        margin: 0;
        padding-left: 20px;
    }

    .member-form-actions {
        display: flex;
        gap: 10px;
        margin-top: 22px;
        flex-wrap: wrap;
    }

    .member-form-btn {
        display: inline-block;
        padding: 11px 17px;
        border: none;
        border-radius: 6px;
        text-decoration: none;
        font-size: 14px;
        cursor: pointer;
        font-weight: bold;
    }

    .member-form-submit {
        background: #EF4438;
        color: white;
    }

    .member-form-submit:hover {
        background: #d9362c;
    }

    .member-form-back {
        background: #e3eaf2;
        color: #193A60;
    }

    .member-form-back:hover {
        background: #d5dfeb;
    }

    @media (max-width: 600px) {
        .member-form-card {
            padding: 22px;
        }

        .member-form-card h1 {
            font-size: 23px;
        }
    }
</style>

<div class="member-form-card">

    <h1>Tambah Anggota</h1>

    @if ($errors->any())
        <div class="member-form-error">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('members.store') }}" method="POST">
        @csrf

        <div class="member-form-group">
            <label for="member_code">Kode Anggota</label>
            <input
                type="text"
                id="member_code"
                name="member_code"
                value="{{ old('member_code') }}"
                placeholder="Contoh: AGT001"
                required
            >
        </div>

        <div class="member-form-group">
            <label for="name">Nama Lengkap</label>
            <input
                type="text"
                id="name"
                name="name"
                value="{{ old('name') }}"
                placeholder="Masukkan nama lengkap"
                required
            >
        </div>

        <div class="member-form-group">
            <label for="email">Email</label>
            <input
                type="email"
                id="email"
                name="email"
                value="{{ old('email') }}"
                placeholder="Contoh: nama@gmail.com"
                required
            >
        </div>

        <div class="member-form-group">
            <label for="phone">Nomor Telepon</label>
            <input
                type="text"
                id="phone"
                name="phone"
                value="{{ old('phone') }}"
                placeholder="Masukkan nomor telepon"
                required
            >
        </div>

        <div class="member-form-group">
            <label for="address">Alamat</label>
            <textarea
                id="address"
                name="address"
                placeholder="Masukkan alamat lengkap"
                required
            >{{ old('address') }}</textarea>
        </div>

        <div class="member-form-actions">
            <button type="submit" class="member-form-btn member-form-submit">
                Simpan Anggota
            </button>

            <a href="{{ route('members.index') }}"
               class="member-form-btn member-form-back">
                Kembali
            </a>
        </div>
    </form>

</div>

@endsection