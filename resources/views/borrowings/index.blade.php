
@extends('layouts.app')

@section('title', 'Daftar Peminjaman')

@section('content')
    <h1>Daftar Peminjaman</h1>

    <a href="{{ route('borrowings.create') }}">
        Tambah Peminjaman
    </a>

    @if(session('success'))
        <p>{{ session('success') }}</p>
    @endif

    @forelse($borrowings as $borrowing)
        <hr>

        <p>ID Peminjaman: {{ $borrowing->id }}</p>
        <p>Anggota: {{ $borrowing->member->name }}</p>
        <p>Petugas: {{ $borrowing->user->name }}</p>
        <p>Tanggal Peminjaman: {{ $borrowing->borrowing_date }}</p>
        <p>Jatuh Tempo: {{ $borrowing->due_date }}</p>
        <p>Status: {{ $borrowing->status }}</p>

        <a href="{{ route('borrowings.show', $borrowing->id) }}">
            Detail Peminjaman
        </a>

    @empty
        <p>Belum ada data peminjaman.</p>
    @endforelse
@endsection
