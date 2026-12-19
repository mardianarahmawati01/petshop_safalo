<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Login - Safalo Pet Shop</title>

    <style>

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: linear-gradient(
                135deg,
                #243b53,
                #102a43
            );

            min-height: 100vh;

            display: flex;
            justify-content: center;
            align-items: center;

            padding: 20px;
        }

        .login-container {
            background: white;

            width: 100%;
            max-width: 420px;

            padding: 40px;

            border-radius: 15px;

            box-shadow:
                0 10px 30px rgba(0,0,0,0.2);
        }

        .logo {
            text-align: center;
            margin-bottom: 30px;
        }

        .logo h1 {
            color: #f5a623;
            font-size: 34px;
            margin-bottom: 10px;
        }

        .logo p {
            color: #666;
            font-size: 14px;
        }

        .login-title {
            text-align: center;
            margin-bottom: 30px;
        }

        .login-title h2 {
            color: #243b53;
            margin-bottom: 10px;
        }

        .login-title p {
            color: #777;
            font-size: 14px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
            color: #333;
        }

        input {
            width: 100%;
            padding: 13px;

            border: 1px solid #ddd;
            border-radius: 8px;

            font-size: 14px;
        }

        input:focus {
            outline: none;
            border-color: #f5a623;
        }

        .btn-login {
            width: 100%;
            padding: 14px;

            background: #f5a623;
            color: white;

            border: none;
            border-radius: 8px;

            font-size: 16px;
            font-weight: bold;

            cursor: pointer;
            transition: 0.3s;
        }

        .btn-login:hover {
            background: #e69515;
        }

        .error {
            background: #ffe5e5;
            color: #c62828;

            padding: 12px;
            margin-bottom: 20px;

            border-radius: 8px;
            font-size: 14px;
        }

        .footer {
            text-align: center;
            margin-top: 25px;

            color: #999;
            font-size: 12px;
        }

    </style>

</head>

<body>

    <div class="login-container">

        <div class="logo">

            <h1>SAFALO</h1>

            <p>Pet Shop Management System</p>

        </div>

        <div class="login-title">

            <h2>Selamat Datang!</h2>

            <p>
                Silakan login untuk mengakses dashboard
            </p>

        </div>

        @if ($errors->any())

            <div class="error">

                {{ $errors->first() }}

            </div>

        @endif

        <form action="{{ route('login.process') }}"
              method="POST">

            @csrf

            <div class="form-group">

                <label for="email">Email</label>

                <input
                    type="email"
                    id="email"
                    name="email"
                    placeholder="Masukkan email"
                    value="{{ old('email') }}"
                    autocomplete="email"
                    required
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

            <button
                type="submit"
                class="btn-login">

                LOGIN

            </button>

        </form>

        <div class="footer">

            © Safalo Pet Shop

            <br>

            Sistem Informasi Manajemen

        </div>

    </div>

</body>

</html>