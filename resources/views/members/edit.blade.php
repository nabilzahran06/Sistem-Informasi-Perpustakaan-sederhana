
@extends('layouts.app')

@section('title', 'Edit Anggota')

@section('content')
<style>
    .member-form-container {
        max-width: 750px;
        margin: 0 auto;
    }

    .member-form-container h1 {
        color: #193A60;
        margin-bottom: 20px;
    }

    .form-card {
        background: #fff;
        padding: 25px;
        border-radius: 10px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.06);
    }

    .form-group {
        margin-bottom: 18px;
    }

    .form-group label {
        display: block;
        color: #333;
        font-weight: 600;
        margin-bottom: 8px;
    }

    .form-group input,
    .form-group textarea {
        width: 100%;
        padding: 11px 12px;
        border: 1px solid #ccc;
        border-radius: 6px;
        font-size: 14px;
        box-sizing: border-box;
        font-family: inherit;
    }

    .form-group textarea {
        min-height: 100px;
        resize: vertical;
    }

    .form-group input:focus,
    .form-group textarea:focus {
        outline: none;
        border-color: #193A60;
    }

    .error-message {
        color: #dc3545;
        font-size: 13px;
        margin-top: 6px;
    }

    .form-actions {
        display: flex;
        gap: 10px;
        margin-top: 25px;
        flex-wrap: wrap;
    }

    .submit-button {
        background: #EF4438;
        color: white;
        border: none;
        padding: 11px 18px;
        border-radius: 6px;
        cursor: pointer;
        font-size: 14px;
        font-weight: 600;
    }

    .submit-button:hover {
        background: #d9362c;
    }

    .back-button {
        display: inline-block;
        background: #193A60;
        color: white;
        padding: 11px 18px;
        border-radius: 6px;
        text-decoration: none;
        font-size: 14px;
    }

    .back-button:hover {
        background: #122b49;
    }

    @media (max-width: 600px) {
        .form-card {
            padding: 18px;
        }
    }
</style>

<div class="member-form-container">

    <h1>Edit Anggota</h1>

    <div class="form-card">

        <form action="{{ route('members.update', $member->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label>Kode Anggota</label>
                <input type="text"
                    name="member_code"
                    value="{{ old('member_code', $member->member_code) }}">

                @error('member_code')
                    <p class="error-message">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-group">
                <label>Nama Lengkap</label>
                <input type="text"
                    name="name"
                    value="{{ old('name', $member->name) }}">

                @error('name')
                    <p class="error-message">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-group">
                <label>Email</label>
                <input type="email"
                    name="email"
                    value="{{ old('email', $member->email) }}">

                @error('email')
                    <p class="error-message">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-group">
                <label>Nomor Telepon</label>
                <input type="text"
                    name="phone"
                    value="{{ old('phone', $member->phone) }}">

                @error('phone')
                    <p class="error-message">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-group">
                <label>Alamat</label>
                <textarea name="address">{{ old('address', $member->address) }}</textarea>

                @error('address')
                    <p class="error-message">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-actions">
                <button type="submit" class="submit-button">
                    Simpan Perubahan
                </button>

                <a href="{{ route('members.index') }}" class="back-button">
                    Kembali
                </a>
            </div>

        </form>

    </div>

</div>
@endsection
