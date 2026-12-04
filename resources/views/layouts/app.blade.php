
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Sistem Informasi Perpustakaan')</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f4f7fb;
            color: #263445;
        }

        nav {
            background: #17365d;
            color: white;
            padding: 20px 35px;
            box-shadow: 0 3px 10px rgba(0,0,0,0.12);
        }

        nav h2 {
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
            max-width: 1200px;
            margin: 35px auto;
            padding: 0 25px;
        }

        main h1 {
            font-size: 28px;
            margin-bottom: 20px;
            color: #17365d;
        }

        main h2, main h3 {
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

        main th, main td {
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

        /* Toast Notification */
        .toast-container {
            position: fixed;
            top: 5px;
            right: 25px;
            z-index: 10000;
            display: flex;
            flex-direction: column;
            gap: 10px;
            width: 320px;
            max-width: calc(100% - 30px);
        }

        .toast {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 16px;
            background: white;
            border-radius: 9px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.13);
            animation: toastSlide 0.3s ease;
            border-left: 4px solid #268447;
        }

        .toast.success {
            border-left-color: #268447;
        }

        .toast.error {
            border-left-color: #EF4438;
        }

        .toast-icon {
            width: 30px;
            height: 30px;
            min-width: 30px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            background: #e8f5e9;
            color: #268447;
            font-size: 17px;
            font-weight: bold;
        }

        .toast.error .toast-icon {
            background: #fff0ef;
            color: #EF4438;
        }

        .toast-content {
            flex: 1;
        }

        .toast-content strong {
            display: block;
            color: #193A60;
            font-size: 14px;
            margin-bottom: 4px;
        }

        .toast-content p {
            color: #64748b;
            font-size: 13px;
            line-height: 1.4;
            margin: 0;
        }

        .toast-close {
            background: none;
            border: none;
            color: #94a3b8;
            font-size: 20px;
            cursor: pointer;
            padding: 0 3px;
        }

        .toast-close:hover {
            color: #334155;
        }

        .toast.hide {
            animation: toastFade 0.3s ease forwards;
        }

        @keyframes toastSlide {
            from {
                opacity: 0;
                transform: translateX(25px);
            }

            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        @keyframes toastFade {
            to {
                opacity: 0;
                transform: translateX(25px);
            }
        }

        @media (max-width: 600px) {
            nav {
                padding: 18px;
            }

            nav h2 {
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

            .toast-container {
                top: 15px;
                right: 15px;
                width: auto;
            }
        }
    </style>
</head>

<body>

    <nav>
        <h2>Sistem Informasi Perpustakaan</h2>

        <hr class="nav-divider">

        <div class="nav-menu">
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

    {{-- Toast Notification --}}
    <div class="toast-container">

        @if(session('success'))
            <div class="toast success">
                <div class="toast-icon">✓</div>

                <div class="toast-content">
                    <strong>Berhasil!</strong>
                    <p>{{ session('success') }}</p>
                </div>

                <button type="button" class="toast-close"
                        onclick="closeToast(this)">
                    &times;
                </button>
            </div>
        @endif

        @if(session('error'))
            <div class="toast error">
                <div class="toast-icon">!</div>

                <div class="toast-content">
                    <strong>Gagal!</strong>
                    <p>{{ session('error') }}</p>
                </div>

                <button type="button" class="toast-close"
                        onclick="closeToast(this)">
                    &times;
                </button>
            </div>
        @endif

    </div>

    <main>
        @yield('content')
    </main>

    <script>
        function closeToast(button) {
            const toast = button.closest('.toast');
            toast.classList.add('hide');

            setTimeout(() => {
                toast.remove();
            }, 300);
        }

        document.querySelectorAll('.toast').forEach(toast => {
            setTimeout(() => {
                if (toast.isConnected) {
                    toast.classList.add('hide');

                    setTimeout(() => {
                        toast.remove();
                    }, 300);
                }
            }, 3500);
        });
    </script>

</body>
</html>
