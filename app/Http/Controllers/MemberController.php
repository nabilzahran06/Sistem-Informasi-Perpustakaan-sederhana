<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Member;

class MemberController
{
    // Menampilkan daftar anggota
    public function index()
    {
        $members = Member::all();

        return view('members.index', compact('members'));
    }

    // Menampilkan detail anggota
    public function show(int $id)
    {
        $member = Member::findOrFail($id);

        return view('members.show', compact('member'));
    }

    // Menampilkan form tambah anggota
    public function create()
    {
        return view('members.create');
    }

    // Menyimpan anggota baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'member_code' => 'required|string|max:255|unique:members,member_code',
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:members,email',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string',
        ]);

        // Menyamakan member_number dengan member_code
        $validated['member_number'] = $validated['member_code'];

        Member::create($validated);

        return redirect()->route('members.index')
            ->with('success', 'Anggota berhasil ditambahkan.');
    }

    // Menampilkan form edit anggota
    public function edit(int $id)
    {
        $member = Member::findOrFail($id);

        return view('members.edit', compact('member'));
    }

    // Memperbarui data anggota
    public function update(Request $request, int $id)
    {
        $member = Member::findOrFail($id);

        $validated = $request->validate([
            'member_code' => 'required|string|max:255|unique:members,member_code,' . $member->id,
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:members,email,' . $member->id,
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string',
        ]);

        // Menyamakan member_number dengan member_code
        $validated['member_number'] = $validated['member_code'];

        $member->update($validated);

        return redirect()->route('members.index')
            ->with('success', 'Anggota berhasil diperbarui.');
    }

    // Menghapus anggota
    public function destroy(int $id)
    {
        $member = Member::findOrFail($id);

        $member->delete();

        return redirect()->route('members.index')
            ->with('success', 'Anggota berhasil dihapus.');
    }
}
