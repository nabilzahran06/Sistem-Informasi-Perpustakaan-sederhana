
@extends('layouts.app')

@section('title', 'Detail Peminjaman')

@section('content')
    <h1>Detail Peminjaman</h1>

    <a href="{{ route('borrowings.index') }}">Kembali</a>

    @if(session('success'))
        <p>{{ session('success') }}</p>
    @endif

    <h3>Informasi Peminjaman</h3>

    <p>ID Peminjaman: {{ $borrowing->id }}</p>
    <p>Anggota: {{ $borrowing->member->name }}</p>
    <p>Petugas: {{ $borrowing->user->name }}</p>
    <p>Tanggal Peminjaman: {{ $borrowing->borrowing_date }}</p>
    <p>Jatuh Tempo: {{ $borrowing->due_date }}</p>
    <p>Tanggal Pengembalian:
        {{ $borrowing->return_date ?? 'Belum dikembalikan' }}
    </p>
    <p>Status: {{ $borrowing->status }}</p>

    <h3>Daftar Buku</h3>

    @foreach($borrowing->borrowingDetails as $detail)
        <p>Judul Buku: {{ $detail->book->title }}</p>
        <p>Jumlah: {{ $detail->quantity }}</p>
        <hr>
    @endforeach

    @if($borrowing->status === 'borrowed')
        <form action="{{ route('borrowings.return', $borrowing->id) }}"
              method="POST">
            @csrf

            <button type="submit"
                onclick="return confirm('Yakin ingin mengembalikan semua buku?')">
                Kembalikan Buku
            </button>
        </form>
    @endif
@endsection
