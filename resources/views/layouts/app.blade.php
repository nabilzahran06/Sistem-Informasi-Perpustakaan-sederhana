
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Sistem Informasi Perpustakaan')</title>
</head>
<body>

    <nav>
        <h2>Sistem Informasi Perpustakaan</h2>

        <div>
            <a href="{{ route('dashboard') }}">Dashboard</a>
            <a href="{{ route('books.index') }}">Books</a>
            <a href="{{ route('categories.index') }}">Categories</a>
            <a href="{{ route('members.index') }}">Members</a>
            <a href="{{ route('borrowings.index') }}">Peminjaman</a>
            <a href="{{ route('users.index') }}">Pengguna</a>

            <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit">Logout</button>
        </form>


        </div>

        
    </nav>

    <main>
        @yield('content')
    </main>

</body>
</html>
