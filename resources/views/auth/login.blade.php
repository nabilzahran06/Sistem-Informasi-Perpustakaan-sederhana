
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Perpustakaan</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
            background-color: #f4f7fb;
            color: #193A60;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }

        .login-card {
            width: 100%;
            max-width: 500px;
            padding: 44px;
            background-color: #fff;
            border: 1px solid #e5e5e5;
            border-radius: 16px;
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.07);
        }

        .login-card h1 {
            text-align: center;
            font-size: 28px;
            color: #193A60;
            margin-bottom: 12px;
            font-weight: 700;
        }

        .subtitle {
            text-align: center;
            font-size: 16px;
            color: #777;
            margin-bottom: 34px;
        }

        .form-group {
            margin-bottom: 22px;
        }

        label {
            display: block;
            margin-bottom: 10px;
            font-size: 16px;
            font-weight: 600;
            color: #193A60;
        }

        input {
            display: block;
            width: 100%;
            padding: 15px 16px;
            font-size: 16px;
            color: #222;
            background-color: #f8faff;
            border: 1px solid #d5dce5;
            border-radius: 9px;
            outline: none;
            transition: border-color 0.2s, box-shadow 0.2s;
        }

        input::placeholder {
            color: #aaa;
        }

        input:focus {
            border-color: #193A60;
            box-shadow: 0 0 0 3px rgba(25, 58, 96, 0.1);
        }

        .error-box {
            padding: 12px 14px;
            margin-bottom: 20px;
            border: 1px solid #e8baba;
            border-radius: 7px;
            background-color: #fff5f5;
            color: #a52a2a;
            font-size: 13px;
            line-height: 1.5;
        }

        .btn-login {
            display: block;
            width: 100%;
            padding: 15px;
            margin-top: 24px;
            background-color: #EF4438;
            color: #fff;
            border: 1px solid #EF4438;
            border-radius: 9px;
            font-size: 17px;
            font-weight: 600;
            cursor: pointer;
            transition: background-color 0.2s;
        }

        .btn-login:hover {
            background-color: #d9362c;
            border-color: #d9362c;
        }

        .footer {
            text-align: center;
            margin-top: 32px;
            font-size: 14px;
            color: #888;
        }

        @media (max-width: 480px) {
            .login-card {
                padding: 30px 24px;
            }

            .login-card h1 {
                font-size: 24px;
            }
        }
    </style>
</head>

<body>
    <main class="login-card">
        <h1>Sistem Informasi Perpustakaan</h1>
        <p class="subtitle">Silakan masuk ke akun Anda</p>

        @if ($errors->any())
            <div class="error-box">
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <form action="{{ route('login.submit') }}" method="POST">
            @csrf

            <div class="form-group">
                <label for="email">Email</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    value="{{ old('email') }}"
                    placeholder="Masukkan email"
                    autocomplete="email"
                    required
                    autofocus
                >
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="Masukkan password"
                    autocomplete="current-password"
                    required
                >
            </div>

            <button type="submit" class="btn-login">
                Login
            </button>
        </form>

        <p class="footer">
            Sistem Informasi Perpustakaan
        </p>
    </main>
</body>
</html>
