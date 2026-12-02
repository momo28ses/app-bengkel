<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — MotoCare Pro</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; }
        body {
            font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif;
            margin: 0;
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            padding: 20px;
            color: #0f172a;
        }
        .login-card {
            background: #ffffff;
            padding: 36px 32px;
            border-radius: 16px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.35);
            border-top: 4px solid #ea580c;
            width: 100%;
            max-width: 400px;
        }
        .brand-header {
            text-align: center;
            margin-bottom: 24px;
        }
        .brand-icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: #ea580c;
            color: #fff;
            width: 46px;
            height: 46px;
            border-radius: 12px;
            font-size: 22px;
            margin-bottom: 10px;
        }
        .brand-header h1 {
            font-size: 21px;
            font-weight: 700;
            margin: 0;
            color: #0f172a;
        }
        .brand-header p {
            font-size: 13.5px;
            color: #64748b;
            margin: 4px 0 0;
        }
        label {
            display: block;
            margin-top: 14px;
            font-weight: 600;
            font-size: 13.5px;
            color: #334155;
        }
        input[type="email"], input[type="password"] {
            width: 100%;
            padding: 10px 12px;
            margin-top: 6px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            font-family: inherit;
            font-size: 14px;
        }
        input:focus {
            outline: none;
            border-color: #ea580c;
            box-shadow: 0 0 0 3px rgba(234, 88, 12, 0.15);
        }
        .error {
            color: #dc2626;
            font-size: 12.5px;
            font-weight: 500;
            margin-top: 5px;
        }
        .alert-success {
            background: #ecfdf5;
            color: #065f46;
            border-left: 4px solid #10b981;
            padding: 10px 12px;
            border-radius: 8px;
            margin-bottom: 16px;
            font-size: 13.5px;
        }
        .checkbox-row {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-top: 14px;
        }
        .checkbox-row label {
            margin: 0;
            font-weight: 500;
            color: #475569;
            cursor: pointer;
        }
        .btn-login {
            margin-top: 22px;
            width: 100%;
            padding: 11px;
            background: #ea580c;
            color: #ffffff;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-family: inherit;
            font-size: 14.5px;
            font-weight: 600;
            transition: background 0.18s ease;
        }
        .btn-login:hover {
            background: #c2410c;
        }
    </style>
</head>
<body>
    <div class="login-card">
        <div class="brand-header">
            <div class="brand-icon">⚙️</div>
            <h1>MotoCare Pro</h1>
            <p>Masuk ke Sistem Manajemen Bengkel</p>
        </div>

        @if (session('success'))
            <div class="alert-success">✓ {{ session('success') }}</div>
        @endif

        <form action="{{ route('login') }}" method="POST">
            @csrf

            <label for="email">Email Pegawai</label>
            <input type="email" name="email" id="email" placeholder="admin@bengkel.id" value="{{ old('email') }}" autofocus>
            @error('email')
                <div class="error">{{ $message }}</div>
            @enderror

            <label for="password">Password</label>
            <input type="password" name="password" id="password" placeholder="••••••••">
            @error('password')
                <div class="error">{{ $message }}</div>
            @enderror

            <div class="checkbox-row">
                <input type="checkbox" name="remember" id="remember">
                <label for="remember">Ingat sesi login saya</label>
            </div>

            <button type="submit" class="btn-login">Masuk ke Aplikasi</button>
        </form>
    </div>
</body>
</html>