
@extends('layouts.app')

@section('title', 'Edit Anggota')

@section('content')
    <h1>Edit Anggota</h1>

    <form action="{{ route('members.update', $member->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div>
            <label>Kode Anggota</label>
            <input type="text" name="member_code"
                value="{{ old('member_code', $member->member_code) }}">
            @error('member_code')
                <p>{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label>Nama Lengkap</label>
            <input type="text" name="name"
                value="{{ old('name', $member->name) }}">
            @error('name')
                <p>{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label>Email</label>
            <input type="email" name="email"
                value="{{ old('email', $member->email) }}">
            @error('email')
                <p>{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label>Nomor Telepon</label>
            <input type="text" name="phone"
                value="{{ old('phone', $member->phone) }}">
            @error('phone')
                <p>{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label>Alamat</label>
            <textarea name="address">{{ old('address', $member->address) }}</textarea>
            @error('address')
                <p>{{ $message }}</p>
            @enderror
        </div>

        <button type="submit">Simpan Perubahan</button>
    </form>

    <a href="{{ route('members.index') }}">Kembali</a>
@endsection
