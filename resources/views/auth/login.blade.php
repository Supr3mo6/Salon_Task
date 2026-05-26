<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Salon Manager — Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; }
        body {
            font-family: 'Inter', 'Segoe UI', sans-serif;
            min-height: 100vh;
            margin: 0;
            display: flex;
            background: #f5f6fa;
        }

        /* Left panel */
        .login-left {
            width: 45%;
            background: #1a1a2e;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 3rem;
            position: relative;
            overflow: hidden;
        }
        .login-left::before {
            content: '';
            position: absolute;
            width: 400px; height: 400px;
            background: radial-gradient(circle, rgba(233,30,140,.25) 0%, transparent 70%);
            top: -80px; right: -80px;
            border-radius: 50%;
        }
        .login-left::after {
            content: '';
            position: absolute;
            width: 300px; height: 300px;
            background: radial-gradient(circle, rgba(233,30,140,.15) 0%, transparent 70%);
            bottom: -60px; left: -60px;
            border-radius: 50%;
        }
        .login-left .logo-wrap {
            width: 70px; height: 70px;
            background: #e91e8c;
            border-radius: 18px;
            display: flex; align-items: center; justify-content: center;
            font-size: 2rem; color: #fff;
            margin-bottom: 1.5rem;
            position: relative; z-index: 1;
            box-shadow: 0 8px 24px rgba(233,30,140,.4);
        }
        .login-left h1 {
            color: #fff;
            font-size: 1.8rem;
            font-weight: 700;
            text-align: center;
            position: relative; z-index: 1;
            margin-bottom: .5rem;
        }
        .login-left p {
            color: rgba(255,255,255,.45);
            font-size: .9rem;
            text-align: center;
            position: relative; z-index: 1;
        }
        .feature-list {
            list-style: none;
            padding: 0; margin: 2rem 0 0;
            position: relative; z-index: 1;
        }
        .feature-list li {
            color: rgba(255,255,255,.6);
            font-size: .85rem;
            padding: .4rem 0;
            display: flex; align-items: center; gap: .6rem;
        }
        .feature-list li i {
            color: #e91e8c;
            font-size: .9rem;
        }

        /* Right panel */
        .login-right {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem;
        }
        .login-box {
            width: 100%;
            max-width: 400px;
        }
        .login-box h2 {
            font-size: 1.5rem;
            font-weight: 700;
            color: #1e293b;
            margin-bottom: .3rem;
        }
        .login-box .subtitle {
            color: #94a3b8;
            font-size: .875rem;
            margin-bottom: 2rem;
        }
        .form-label {
            font-size: .82rem;
            font-weight: 600;
            color: #475569;
        }
        .form-control {
            border-radius: 10px;
            border: 1.5px solid #e2e8f0;
            padding: .65rem 1rem;
            font-size: .875rem;
            transition: border-color .2s, box-shadow .2s;
        }
        .form-control:focus {
            border-color: #e91e8c;
            box-shadow: 0 0 0 3px rgba(233,30,140,.1);
        }
        .input-group-text {
            border-radius: 10px 0 0 10px;
            border: 1.5px solid #e2e8f0;
            border-right: none;
            background: #f8fafc;
            color: #94a3b8;
        }
        .input-group .form-control {
            border-radius: 0 10px 10px 0;
            border-left: none;
        }
        .input-group:focus-within .input-group-text {
            border-color: #e91e8c;
        }
        .btn-login {
            background: #e91e8c;
            border: none;
            color: #fff;
            border-radius: 10px;
            padding: .7rem;
            font-size: .9rem;
            font-weight: 600;
            width: 100%;
            transition: background .2s, transform .1s, box-shadow .2s;
            box-shadow: 0 4px 14px rgba(233,30,140,.3);
        }
        .btn-login:hover {
            background: #c2185b;
            transform: translateY(-1px);
            box-shadow: 0 6px 18px rgba(233,30,140,.4);
            color: #fff;
        }
        .divider {
            text-align: center;
            color: #cbd5e1;
            font-size: .78rem;
            margin: 1.5rem 0;
            position: relative;
        }
        .divider::before, .divider::after {
            content: '';
            position: absolute;
            top: 50%; width: 42%;
            height: 1px; background: #e2e8f0;
        }
        .divider::before { left: 0; }
        .divider::after { right: 0; }

        @media (max-width: 768px) {
            .login-left { display: none; }
        }
    </style>
</head>
<body>

    {{-- Left decorative panel --}}
    <div class="login-left">
        <div class="logo-wrap"><i class="bi bi-scissors"></i></div>
        <h1>Salon Manager</h1>
        <p>Your all-in-one salon management solution</p>
        <ul class="feature-list">
            <li><i class="bi bi-check-circle-fill"></i> Manage services & pricing</li>
            <li><i class="bi bi-check-circle-fill"></i> Book & track appointments</li>
            <li><i class="bi bi-check-circle-fill"></i> Process & record payments</li>
            <li><i class="bi bi-check-circle-fill"></i> Dashboard overview</li>
        </ul>
    </div>

    {{-- Right login form --}}
    <div class="login-right">
        <div class="login-box">
            <h2>Welcome back</h2>
            <p class="subtitle">Sign in to your admin account</p>

            <form method="POST" action="{{ route('login') }}">
                @csrf
                <div class="mb-3">
                    <label for="email" class="form-label">Email Address</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                        <input type="email" id="email" name="email"
                               class="form-control @error('email') is-invalid @enderror"
                               value="{{ old('email') }}" placeholder="admin@salon.com" required autofocus>
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label">Password</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-lock"></i></span>
                        <input type="password" id="password" name="password"
                               class="form-control @error('password') is-invalid @enderror"
                               placeholder="••••••••" required>
                        @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div class="form-check mb-0">
                        <input type="checkbox" class="form-check-input" id="remember" name="remember">
                        <label class="form-check-label" for="remember" style="font-size:.82rem;color:#64748b;">Remember me</label>
                    </div>
                </div>

                <button type="submit" class="btn-login">
                    <i class="bi bi-box-arrow-in-right me-2"></i>Sign In
                </button>
            </form>

            <div class="divider mt-4">Salon Management System</div>
            <p class="text-center text-muted" style="font-size:.78rem;">
                &copy; {{ date('Y') }} Salon Manager. All rights reserved.
            </p>
        </div>
    </div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
