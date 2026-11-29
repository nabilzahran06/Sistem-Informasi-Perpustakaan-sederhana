
@extends('layouts.app')

@section('title', 'Daftar Anggota')

@section('content')
    <h1>Daftar Anggota</h1>

    <a href="{{ route('members.create') }}">Tambah Anggota</a>

    @if(session('success'))
        <p>{{ session('success') }}</p>
    @endif

    @forelse($members as $member)
        <p>ID Anggota: {{ $member->id }}</p>

        <a href="{{ route('members.show', $member->id) }}">
            Detail
        </a>

        |

        <a href="{{ route('members.edit', $member->id) }}">
            Edit
        </a>

        |

        <form action="{{ route('members.destroy', $member->id) }}" method="POST" style="display: inline;">
            @csrf
            @method('DELETE')

            <button type="submit" onclick="return confirm('Yakin ingin menghapus anggota ini?')">
                Hapus
            </button>
        </form>

        <hr>
    @empty
        <p>Belum ada data anggota.</p>
    @endforelse
@endsection
