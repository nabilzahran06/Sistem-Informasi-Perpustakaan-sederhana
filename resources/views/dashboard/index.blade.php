
@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')

    <h1>Dashboard</h1>

    <p>Selamat datang di Sistem Informasi Perpustakaan.</p>

    <div>
        <h3>Jumlah Judul Buku</h3>
        <p>{{ $totalBooks }}</p>
    </div>

    <div>
        <h3>Jumlah Stok Buku</h3>
        <p>{{ $totalStock }}</p>
    </div>

    <div>
        <h3>Jumlah Member</h3>
        <p>{{ $totalMembers }}</p>
    </div>

    <div>
        <h3>Sedang Dipinjam</h3>
        <p>{{ $totalBorrowed }}</p>
    </div>

@endsection
