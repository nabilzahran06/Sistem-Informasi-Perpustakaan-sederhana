
@extends('layouts.app')

@section('title', 'Tambah Kategori')

@section('content')

<style>
    .category-form-card {
        max-width: 550px;
        width: 100%;
        margin: 20px auto 0;
        background: white;
        padding: 30px;
        border-radius: 10px;
        box-shadow: 0 3px 12px rgba(0, 0, 0, 0.06);
        box-sizing: border-box;
    }

    .category-form-card h1 {
        margin: 0 0 25px;
        color: #193A60;
        font-size: 27px;
    }

    .category-form-card label {
        display: block;
        margin-bottom: 8px;
        font-weight: bold;
        color: #193A60;
        font-size: 16px;
    }

    .category-form-card input {
        width: 100%;
        padding: 12px;
        border: 1px solid #d5dce5;
        border-radius: 6px;
        font-size: 15px;
        outline: none;
        box-sizing: border-box;
    }

    .category-form-card input:focus {
        border-color: #193A60;
    }

    .category-form-error {
        background: #fdecea;
        color: #c62828;
        padding: 12px 15px;
        border-radius: 6px;
        margin-bottom: 20px;
    }

    .category-form-error ul {
        margin: 0;
        padding-left: 20px;
    }

    .category-form-actions {
        display: flex;
        gap: 10px;
        margin-top: 22px;
        flex-wrap: wrap;
    }

    .category-form-btn {
        display: inline-block;
        padding: 11px 17px;
        border: none;
        border-radius: 6px;
        text-decoration: none;
        font-size: 14px;
        cursor: pointer;
        font-weight: bold;
    }

    .category-form-submit {
        background: #EF4438;
        color: white;
    }

    .category-form-submit:hover {
        background: #d9362c;
    }

    .category-form-back {
        background: #e3eaf2;
        color: #193A60;
    }

    .category-form-back:hover {
        background: #d5dfeb;
    }

    @media (max-width: 600px) {
        .category-form-card {
            padding: 22px;
        }

        .category-form-card h1 {
            font-size: 23px;
        }
    }
</style>

<div class="category-form-card">

    <h1>Tambah Kategori Buku</h1>

    @if ($errors->any())
        <div class="category-form-error">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('categories.store') }}" method="POST">
        @csrf

        <label for="name">Nama Kategori</label>

        <input
            type="text"
            id="name"
            name="name"
            value="{{ old('name') }}"
            placeholder="Masukkan nama kategori"
            required
        >

        <div class="category-form-actions">
            <button type="submit" class="category-form-btn category-form-submit">
                Simpan Kategori
            </button>

            <a href="{{ route('categories.index') }}"
               class="category-form-btn category-form-back">
                Kembali
            </a>
        </div>
    </form>

</div>

@endsection
