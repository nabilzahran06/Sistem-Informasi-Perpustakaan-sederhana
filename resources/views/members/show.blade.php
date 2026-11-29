
@extends('layouts.app')

@section('title', 'Detail Anggota')

@section('content')
    <h1>Detail Anggota</h1>

    <p>ID Anggota: {{ $member->id }}</p>

    <a href="{{ route('members.index') }}">Kembali ke Daftar Anggota</a>
@endsection
