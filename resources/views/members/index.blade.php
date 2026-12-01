
@extends('layouts.app')

@section('title', 'Daftar Anggota')

@section('content')
    <h1>Daftar Anggota</h1>

    <a href="{{ route('members.create') }}"
       style="display:inline-block; background:#17365d; color:white; padding:10px 16px; text-decoration:none; border-radius:6px; margin-bottom:20px;">
        + Tambah Anggota
    </a>

    @if(session('success'))
        <p style="background:#d1fae5; color:#065f46; padding:12px; border-radius:6px;">
            {{ session('success') }}
        </p>
    @endif

    @if($members->count() > 0)
        <div style="overflow-x:auto;">
            <table>
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Kode Anggota</th>
                        <th>Nama Lengkap</th>
                        <th>Email</th>
                        <th>Nomor Telepon</th>
                        <th>Alamat</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($members as $member)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $member->member_code }}</td>
                            <td>{{ $member->name }}</td>
                            <td>{{ $member->email }}</td>
                            <td>{{ $member->phone }}</td>
                            <td>{{ $member->address }}</td>
                            <td>
                                <a href="{{ route('members.show', $member->id) }}">Detail</a>
                                |
                                <a href="{{ route('members.edit', $member->id) }}">Edit</a>
                                |
                                <form action="{{ route('members.destroy', $member->id) }}"
                                      method="POST"
                                      style="display:inline;">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                        onclick="return confirm('Yakin ingin menghapus anggota ini?')"
                                        style="background:#dc3545; color:white; border:none; padding:6px 10px; border-radius:4px;">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @else
        <p>Belum ada data anggota.</p>
    @endif
@endsection
