<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login - Inventory System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        html, body { height: 100%; }
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .login-container { width: 100%; max-width: 900px; padding: 20px; }
        .login-card {
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            overflow: hidden;
        }
        .login-grid { display: grid; grid-template-columns: 1fr 1fr; }
        .login-left {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 60px 40px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
        }
        .login-left h1 {
            font-size: 40px;
            font-weight: 700;
            margin-bottom: 20px;
        }
        .login-left p {
            font-size: 16px;
            opacity: 0.9;
            line-height: 1.6;
        }
        .login-icon { font-size: 80px; margin-bottom: 30px; }
        .login-right { padding: 60px 50px; }
        .login-right h2 {
            color: #333;
            font-weight: 700;
            margin-bottom: 10px;
        }
        .login-right .subtitle {
            color: #999;
            margin-bottom: 30px;
            font-size: 14px;
        }
        .form-group { margin-bottom: 20px; }
        .form-group label {
            font-weight: 600;
            color: #333;
            margin-bottom: 8px;
            display: block;
        }
        .form-group input {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            font-size: 14px;
            transition: border-color 0.3s;
        }
        .form-group input:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102,126,234,0.1);
        }
        .btn-login {
            width: 100%;
            padding: 12px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            font-size: 16px;
            cursor: pointer;
            transition: transform 0.2s, box-shadow 0.2s;
            margin-top: 10px;
        }
        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(102,126,234,0.3);
        }
        .remember-forgot {
            display: flex;
            justify-content: flex-start;
            align-items: center;
            font-size: 13px;
            margin-bottom: 20px;
        }
        .remember-forgot label { margin: 0; }
        .role-hint {
            background: #f5f5f5;
            padding: 12px;
            border-radius: 8px;
            margin-top: 20px;
            font-size: 12px;
            color: #666;
        }
        .role-hint strong { color: #333; }
        .error-alert {
            background: #fee;
            border: 1px solid #fcc;
            color: #c33;
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 14px;
        }
        .form-check-input { width: auto; }
        @media(max-width: 768px) {
            .login-grid { grid-template-columns: 1fr; }
            .login-left { padding: 40px 30px; }
            .login-right { padding: 40px 30px; }
            .login-left h1 { font-size: 28px; }
            .login-icon { font-size: 60px; }
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="login-card">
            <div class="login-grid">
                <!-- Left Side -->
                <div class="login-left">
                    <div class="login-icon"><i class="bi bi-box2-heart"></i></div>
                    <h1>Inventory System</h1>
                    <p>Kelola stok barang dengan mudah dan efisien. Akses cepat untuk admin dan gudang.</p>
                </div>

                <!-- Right Side -->
                <div class="login-right">
                    <h2>Masuk Akun</h2>
                    <p class="subtitle">Silakan masuk dengan email dan password Anda</p>

                    @if ($errors->any())
                        <div class="error-alert">
                            <strong><i class="bi bi-exclamation-circle"></i> Login Gagal</strong><br>
                            {{ $errors->first() }}
                        </div>
                    @endif

                    <form method="POST" action="{{ route('login') }}">
                        @csrf

                        <div class="form-group">
                            <label for="email">Email</label>
                            <input 
                                type="email" 
                                id="email" 
                                name="email" 
                                value="{{ old('email') }}"
                                placeholder="contoh@localhost"
                                autofocus
                                required>
                        </div>

                        <div class="form-group">
                            <label for="password">Password</label>
                            <input 
                                type="password" 
                                id="password" 
                                name="password" 
                                placeholder="Masukkan password"
                                required>
                        </div>

                        <div class="remember-forgot">
                            <label style="display: flex; align-items: center; gap: 8px; cursor: pointer;">
                                <input type="checkbox" name="remember" class="form-check-input">
                                Ingat saya
                            </label>
                        </div>

                        <button type="submit" class="btn-login">
                            <i class="bi bi-box-arrow-in-right"></i> Masuk
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
