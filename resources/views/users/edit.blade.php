
@extends('layouts.app')

@section('title', 'Edit Pengguna')

@section('content')
<style>
    .user-form-container {
        max-width: 700px;
        margin: 0 auto;
    }

    .user-form-container h1 {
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
    .form-group select {
        width: 100%;
        padding: 11px 12px;
        border: 1px solid #ccc;
        border-radius: 6px;
        font-size: 14px;
        box-sizing: border-box;
        background: white;
    }

    .form-group input:focus,
    .form-group select:focus {
        outline: none;
        border-color: #193A60;
    }

    .form-hint {
        color: #777;
        font-size: 13px;
        margin-top: 6px;
    }

    .error-container {
        background: #fdecec;
        color: #c62828;
        padding: 12px 16px;
        border-radius: 6px;
        margin-bottom: 20px;
    }

    .error-container ul {
        margin: 0;
        padding-left: 20px;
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

<div class="user-form-container">

    <h1>Edit User</h1>

    <div class="form-card">

        @if($errors->any())
            <div class="error-container">
                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('users.update', $user->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label>Nama</label>
                <input type="text"
                    name="name"
                    value="{{ old('name', $user->name) }}">
            </div>

            <div class="form-group">
                <label>Email</label>
                <input type="email"
                    name="email"
                    value="{{ old('email', $user->email) }}">
            </div>

            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password">

                <p class="form-hint">
                    Kosongkan jika tidak ingin mengubah password.
                </p>
            </div>

            <div class="form-group">
                <label>Role</label>

                <select name="role">
                    <option value="admin"
                        {{ old('role', $user->role) == 'admin' ? 'selected' : '' }}>
                        Admin
                    </option>

                    <option value="petugas"
                        {{ old('role', $user->role) == 'petugas' ? 'selected' : '' }}>
                        Petugas
                    </option>
                </select>
            </div>

            <div class="form-actions">
                <button type="submit" class="submit-button">
                    Simpan Perubahan
                </button>

                <a href="{{ route('users.index') }}" class="back-button">
                    Kembali
                </a>
            </div>

        </form>

    </div>

</div>
@endsection
