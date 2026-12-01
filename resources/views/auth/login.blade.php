<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — Quick Mart POS</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Inter', sans-serif; background: #0f172a; min-height: 100vh; display: flex; align-items: center; justify-content: center; }
        .login-card { background: #1e293b; border: 1px solid #334155; border-radius: 16px; padding: 40px; width: 380px; box-shadow: 0 25px 50px rgba(0,0,0,0.5); }
        .logo { text-align: center; margin-bottom: 28px; }
        .logo-icon { font-size: 48px; }
        .logo h1 { font-size: 22px; font-weight: 700; color: #f59e0b; margin-top: 6px; }
        .logo p { font-size: 13px; color: #64748b; margin-top: 2px; }
        .form-group { margin-bottom: 16px; }
        label { display: block; font-size: 13px; font-weight: 500; color: #94a3b8; margin-bottom: 6px; }
        input { width: 100%; padding: 11px 14px; background: #0f172a; border: 1px solid #334155; border-radius: 8px; color: #f1f5f9; font-family: inherit; font-size: 14px; outline: none; transition: border-color 0.15s; }
        input:focus { border-color: #f59e0b; }
        .btn-login { width: 100%; padding: 13px; background: #f59e0b; border: none; border-radius: 10px; color: #1a1a2e; font-family: inherit; font-size: 15px; font-weight: 700; cursor: pointer; margin-top: 8px; transition: background 0.15s; }
        .btn-login:hover { background: #d97706; }
        .error-msg { background: rgba(239,68,68,0.1); border: 1px solid rgba(239,68,68,0.3); color: #f87171; padding: 10px 14px; border-radius: 8px; font-size: 13px; margin-bottom: 16px; }
        .demo-box { margin-top: 20px; padding: 14px; background: #0f172a; border-radius: 8px; border: 1px dashed #334155; }
        .demo-box p { font-size: 11px; color: #64748b; margin-bottom: 6px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px; }
        .demo-box div { font-size: 12px; color: #94a3b8; margin-bottom: 3px; }
        .remember { display: flex; align-items: center; gap: 8px; margin-bottom: 4px; }
        .remember input { width: auto; }
        .remember label { margin: 0; font-size: 13px; }
    </style>
</head>
<body>
    <div class="login-card">
        <div class="logo">
            <div class="logo-icon">🏪</div>
            <h1>Quick Mart POS</h1>
            <p>Point of Sale System</p>
        </div>

        @if($errors->any())
            <div class="error-msg">{{ $errors->first() }}</div>
        @endif

        @if(session('success'))
            <div style="background:rgba(34,197,94,0.1);border:1px solid rgba(34,197,94,0.3);color:#22c55e;padding:10px 14px;border-radius:8px;font-size:13px;margin-bottom:16px;">
                {{ session('success') }}
            </div>
        @endif

        <form method="POST" action="{{ route('login.post') }}">
            @csrf
            <div class="form-group">
                <label>Email Address</label>
                <input type="email" name="email" value="{{ old('email') }}" placeholder="Enter your email" required>
            </div>
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" placeholder="Enter your password" required>
            </div>
            <div class="remember">
                <input type="checkbox" id="remember" name="remember">
                <label for="remember" style="color:#94a3b8;">Remember me</label>
            </div>
            <button type="submit" class="btn-login">Sign In →</button>
        </form>

       
    </div>
</body>
</html>
