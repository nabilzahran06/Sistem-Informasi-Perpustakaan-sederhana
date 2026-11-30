
@extends('layouts.app')

@section('title', 'Manajemen Pengguna')

@section('content')
    <h1>Manajemen Pengguna</h1>

    <a href="{{ route('users.create') }}">Tambah User</a>
    

    @if(session('success'))
        <p>{{ session('success') }}</p>
    @endif

    @forelse($users as $user)
        <div>
            <p>ID: {{ $user->id }}</p>
            <p>Nama: {{ $user->name }}</p>
            <p>Email: {{ $user->email }}</p>
            <p>Role: {{ $user->role }}</p>
             <a href="{{ route('users.edit', $user->id) }}">Edit</a>

             <form action="{{ route('users.destroy', $user->id) }}" method="POST">
    @csrf
    @method('DELETE')

    <button type="submit"
        onclick="return confirm('Yakin ingin menghapus user ini?')">
        Hapus
    </button>
</form>
            <hr>


        </div>

        
    @empty
        <p>Belum ada pengguna.</p>
    @endforelse
@endsection
