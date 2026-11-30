
@extends('layouts.app')

@section('title', 'Edit User')

@section('content')
    <h1>Edit User</h1>

    <a href="{{ route('users.index') }}">Kembali</a>
    

    @if($errors->any())
        <ul>
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form action="{{ route('users.update', $user->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div>
            <label>Nama</label>
            <input type="text" name="name"
                value="{{ old('name', $user->name) }}">
        </div>

        <div>
            <label>Email</label>
            <input type="email" name="email"
                value="{{ old('email', $user->email) }}">
        </div>

        <div>
            <label>Password (Kosongkan jika tidak diubah)</label>
            <input type="password" name="password">
        </div>

        <div>
            <label>Role</label>
            <select name="role">
                <option value="admin" {{ old('role', $user->role) == 'admin' ? 'selected' : '' }}>
                    Admin
                </option>
                <option value="petugas" {{ old('role', $user->role) == 'petugas' ? 'selected' : '' }}>
                    Petugas
                </option>
            </select>
        </div>

        <button type="submit">Simpan Perubahan</button>
    </form>
@endsection
