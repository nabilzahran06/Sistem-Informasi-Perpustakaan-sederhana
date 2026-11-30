
@extends('layouts.app')

@section('title', 'Detail Anggota')

@section('content')

    <h1>Detail Anggota</h1>

    <p>ID Anggota: {{ $member->id }}</p>
    <p>Kode Anggota: {{ $member->member_code }}</p>
    <p>Nama: {{ $member->name }}</p>
    <p>Email: {{ $member->email }}</p>
    <p>Nomor Telepon: {{ $member->phone ?? '-' }}</p>
    <p>Alamat: {{ $member->address ?? '-' }}</p>

    <a href="{{ route('members.index') }}">Kembali ke Daftar Anggota</a>

@endsection
