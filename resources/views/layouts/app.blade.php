
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Sistem Informasi Perpustakaan')</title>

    <style>
        * 
    
        {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f4f7fb;
            color: #263445;
        }

        .main-nav {
            background: #17365d;
            color: white;
            padding: 20px 35px;
            box-shadow: 0 3px 10px rgba(0,0,0,0.12);
        }

        .main-nav h2 {
            font-size: 23px;
            margin-bottom: 0;
        }

        .nav-divider {
            border: none;
            border-top: 1px solid rgba(255, 255, 255, 0.2);
            margin: 16px 0;
        }

        .nav-menu {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
        }

        .nav-menu a {
            color: white;
            text-decoration: none;
            padding: 10px 15px;
            border-radius: 6px;
            transition: 0.2s;
        }

        .nav-menu a:first-child {
            padding-left: 0;
        }

        .nav-menu a:hover {
            background: #315982;
        }

        .nav-menu form {
            margin-left: auto;
        }

        .nav-menu button {
            background: #e74c3c;
            color: white;
            border: none;
            padding: 10px 18px;
            border-radius: 6px;
            cursor: pointer;
            font-size: 14px;
        }

        .nav-menu button:hover {
            background: #c0392b;
        }

        main {
        width: calc(100% - 60px);
        max-width: 1500px;
        margin: 35px auto;
        padding: 0;
        }

        main h1 {
            font-size: 28px;
            margin-bottom: 20px;
            color: #17365d;
        }

        main h2,
        main h3 {
            margin-bottom: 15px;
        }

        main p {
            line-height: 1.6;
            margin-bottom: 15px;
        }

        main a {
            color: #2563a6;
        }

        main table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            margin-top: 15px;
        }

        main th,
        main td {
            padding: 12px;
            border: 1px solid #e1e7ef;
            text-align: left;
        }

        main th {
            background: #eaf0f7;
            color: #17365d;
        }

        main button {
            cursor: pointer;
        }

        .global-alert {
            width: calc(100% - 60px);
            max-width: 1500px;
            margin: 20px auto 0;
            padding: 14px 18px;
            border-radius: 7px;
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 14px;
            transition: opacity 0.5s ease;
        }

        .global-alert.success {
            background: #eaf7ee;
            color: #268447;
            border-left: 4px solid #268447;
        }

        .global-alert.error {
            background: #fff0ef;
            color: #d93636;
            border-left: 4px solid #EF4438;
        }

        .global-alert strong {
            font-weight: bold;
        }

        .pagination-container {
            display: flex;
            justify-content: center;
            margin-top: 25px;
            width: 100%;
        }

        .pagination-container nav {
            background: transparent;
            color: #334155;
            padding: 0;
            box-shadow: none;
            width: 100%;
            max-width: 650px;
        }

        .pagination-container nav > div {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px;
        }

        .pagination-container nav p {
            margin: 0;
            font-size: 13px;
            color: #64748b;
        }

        .pagination-container nav a,
        .pagination-container nav span {
            font-size: 14px;
        }

        .pagination-container nav a {
            text-decoration: none;
        }

        .pagination-container nav svg {
            width: 16px !important;
            height: 16px !important;
        }

        .pagination-container nav a,
        .pagination-container nav span[aria-current="page"] {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 34px;
            min-height: 34px;
            padding: 7px 11px;
            border-radius: 6px;
        }

        .pagination-container nav a:hover {
            background: #eaf0f7;
            color: #17365d;
        }

        .pagination-container nav span[aria-current="page"] {
            background: #17365d;
            color: white;
        }

        .pagination-container nav span[aria-disabled="true"] {
            color: #94a3b8;
        }

        @media (max-width: 600px) {
            .main-nav {
                padding: 18px;
            }

            .main-nav h2 {
                font-size: 21px;
            }

            .nav-divider {
                margin: 14px 0;
            }

            .nav-menu {
                align-items: stretch;
                flex-direction: column;
                gap: 5px;
            }

            .nav-menu a,
            .nav-menu a:first-child {
                padding: 10px;
            }

            .nav-menu form {
                margin-left: 0;
            }

            .nav-menu button {
                width: 100%;
            }

            main {
                margin: 25px auto;
                padding: 0 15px;
            }

            .pagination-container nav > div {
                justify-content: center;
            }

            .pagination-container nav p {
                text-align: center;
            }
        }
    </style>
</head>

<body>
    <nav class="main-nav">
        
        <h2>Sistem Informasi Perpustakaan</h2>

        <hr class="nav-divider">

        <div class="nav-menu">
            <a href="{{ route('dashboard') }}">Dashboard</a>
            <a href="{{ route('books.index') }}">Buku</a>
            <a href="{{ route('categories.index') }}">Kategori</a>
            <a href="{{ route('members.index') }}">Anggota</a>
            <a href="{{ route('borrowings.index') }}">Peminjaman</a>
            <a href="{{ route('users.index') }}">Pengguna</a>

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit">Logout</button>
            </form>
        </div>
    </nav>

    
    @if(session('success'))
        <div class="global-alert success">
            <strong>Berhasil!</strong>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    @if(session('error'))
        <div class="global-alert error">
            <strong>Gagal!</strong>
            <span>{{ session('error') }}</span>
        </div>
    @endif

    <main>
        @yield('content')
    </main>

    <script>
    document.querySelectorAll(
        '.alert, .category-alert, .member-alert, .book-alert, .borrowing-alert'
    ).forEach(alert => {
        setTimeout(() => {
            alert.style.transition = 'opacity 0.5s ease';
            alert.style.opacity = '0';

            setTimeout(() => {
                alert.remove();
            }, 500);
        }, 3000);
    });
    </script>

    <script>
        document.querySelectorAll('.global-alert').forEach(alert => {
        setTimeout(() => {
            alert.style.opacity = '0';

            setTimeout(() => {
                alert.remove();
            }, 500);

        }, 3000);
    });
    </script>

</body>
</html>
