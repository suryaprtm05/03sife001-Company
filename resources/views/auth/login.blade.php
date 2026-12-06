<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - GlowSkin Official</title>
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #f0f9ff 0%, #e0f2fe 50%, #bae6fd 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            color: #222222;
        }

        .login-card {
            background: #ffffff;
            width: 100%;
            max-width: 420px;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 18px 40px rgba(2, 132, 199, 0.16);
            border: 1px solid #e0f2fe;
        }

        .login-header {
            background: linear-gradient(120deg, #38bdf8 0%, #0284c7 100%);
            color: #ffffff;
            text-align: center;
            padding: 32px 24px 28px;
        }

        .login-brand {
            font-family: Georgia, 'Times New Roman', serif;
            font-size: 1.8rem;
            font-weight: 700;
            letter-spacing: -0.5px;
            margin-bottom: 6px;
        }

        .login-subtitle {
            font-size: 0.85rem;
            opacity: 0.92;
            letter-spacing: 0.5px;
        }

        .login-body {
            padding: 32px 28px;
        }

        .alert-box {
            padding: 12px 14px;
            border-radius: 10px;
            font-size: 0.88rem;
            font-weight: 600;
            margin-bottom: 20px;
        }

        .alert-error {
            background-color: #ffeef2;
            color: #0369a1;
            border: 1px solid #bae6fd;
        }

        .alert-success {
            background-color: #e8f5e9;
            color: #2e7d32;
            border: 1px solid #c8e6c9;
        }

        .form-group {
            margin-bottom: 18px;
        }

        .form-group label {
            display: block;
            font-size: 0.85rem;
            font-weight: 700;
            color: #444444;
            margin-bottom: 7px;
        }

        .form-input {
            width: 100%;
            padding: 12px 14px;
            border: 1px solid #cbd5e1;
            border-radius: 10px;
            font-size: 0.95rem;
            font-family: inherit;
            transition: border-color 0.2s ease, box-shadow 0.2s ease;
        }

        .form-input:focus {
            outline: none;
            border-color: #0284c7;
            box-shadow: 0 0 0 3px rgba(2, 132, 199, 0.14);
        }

        .btn-login {
            width: 100%;
            background: linear-gradient(120deg, #38bdf8 0%, #0284c7 100%);
            color: #ffffff;
            border: none;
            padding: 13px 20px;
            border-radius: 10px;
            font-size: 0.95rem;
            font-weight: 700;
            letter-spacing: 0.5px;
            cursor: pointer;
            margin-top: 6px;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
            box-shadow: 0 8px 20px rgba(2, 132, 199, 0.25);
        }

        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 24px rgba(2, 132, 199, 0.32);
        }

        .login-footer {
            text-align: center;
            margin-top: 22px;
            padding-top: 18px;
            border-top: 1px solid #f5f5f5;
        }

        .back-link {
            color: #0284c7;
            text-decoration: none;
            font-size: 0.88rem;
            font-weight: 700;
        }

        .back-link:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

    <div class="login-card">
        <div class="login-header">
            <div class="login-brand">GlowSkin</div>
            <div class="login-subtitle">Panel Administrator Web Profile</div>
        </div>

        <div class="login-body">
            @if ($errors->any())
                <div class="alert-box alert-error">
                    {{ $errors->first() }}
                </div>
            @endif

            @if (session('success'))
                <div class="alert-box alert-success">
                    {{ session('success') }}
                </div>
            @endif

            <form action="{{ route('login.post') }}" method="POST">
                @csrf
                <div class="form-group">
                    <label for="email">Alamat Email</label>
                    <input type="email" id="email" name="email" class="form-input" placeholder="admin@example.com" value="{{ old('email') }}" required autofocus>
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" class="form-input" placeholder="Masukkan password Anda" required>
                </div>

                <button type="submit" class="btn-login">Masuk ke Dashboard</button>
            </form>

            <div class="login-footer">
                <a href="{{ route('home') }}" class="back-link">← Kembali ke Website Utama</a>
            </div>
        </div>
    </div>

</body>
</html>