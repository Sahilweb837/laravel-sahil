<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Netcoder Admin | Initial Security Setup</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Outfit', system-ui, -apple-system, sans-serif; }
        body { background: #f8fafc; color: #0f172a; min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 24px; }
        .setup-card { width: 100%; max-width: 480px; background: #fff; border: 1px solid #e2e8f0; border-radius: 22px; padding: 2.2rem; box-shadow: 0 20px 45px rgba(15, 23, 42, 0.06); }
        .setup-header { text-align: center; margin-bottom: 1.5rem; }
        .setup-header img { max-width: 170px; margin-bottom: 0.9rem; }
        .setup-header h1 { font-size: 1.55rem; font-weight: 700; margin-bottom: 0.3rem; }
        .setup-header p { font-size: 0.9rem; color: #64748b; }
        .alert-error { background: rgba(239, 68, 68, 0.08); border: 1px solid rgba(239, 68, 68, 0.25); color: #dc2626; padding: 0.85rem 1rem; border-radius: 12px; font-size: 0.88rem; margin-bottom: 1.2rem; }
        .form-group { margin-bottom: 1.1rem; }
        label { display: block; font-size: 0.8rem; font-weight: 600; color: #475569; margin-bottom: 0.4rem; letter-spacing: 0.4px; }
        .form-control { width: 100%; padding: 12px 14px; border-radius: 12px; border: 1px solid #cbd5e1; background: #f8fafc; font-size: 0.95rem; outline: none; }
        .form-control:focus { border-color: #ff5532; background: #fff; box-shadow: 0 0 0 3px rgba(255, 85, 50, 0.12); }
        .btn-submit { width: 100%; margin-top: 0.5rem; padding: 13px; border: none; border-radius: 12px; cursor: pointer; font-weight: 600; font-size: 0.98rem; color: #fff; background: linear-gradient(135deg, #ff5532 0%, #ff8568 100%); box-shadow: 0 6px 20px rgba(255, 85, 50, 0.25); }
    </style>
</head>
<body>
    <div class="setup-card">
        <div class="setup-header">
            <img height="1129" width="2534" src="{{ asset('images/logo.webp') }}" alt="Netcoder Technology" loading="lazy" decoding="async">
            <h1>Create Admin Account</h1>
            <p>One-time secure administrator credential setup</p>
        </div>

        @if (session('error'))
            <div class="alert-error" role="alert"><i class="fa-solid fa-circle-exclamation"></i> {{ session('error') }}</div>
        @elseif ($errors->any())
            <div class="alert-error" role="alert"><i class="fa-solid fa-circle-exclamation"></i> {{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ admin_url('/setup') }}" autocomplete="off">
            @csrf
            <div class="form-group">
                <label for="admin_username">CUSTOM ADMIN USERNAME *</label>
                <input type="text" id="admin_username" name="admin_username" class="form-control" value="{{ old('admin_username') }}" placeholder="Choose a unique username (not admin)" required minlength="3" maxlength="100" autocomplete="username">
            </div>
            <div class="form-group">
                <label for="admin_allowed_email">ALLOWED GOOGLE ADMIN EMAIL (OPTIONAL)</label>
                <input type="text" id="admin_allowed_email" name="admin_allowed_email" class="form-control" value="{{ old('admin_allowed_email') }}" placeholder="you@yourdomain.com">
            </div>
            <div class="form-group">
                <label for="password">STRONG PASSWORD *</label>
                <input type="password" id="password" name="password" class="form-control" placeholder="Min. 8 chars with letters & numbers" required minlength="8" autocomplete="new-password">
            </div>
            <div class="form-group">
                <label for="password_confirmation">CONFIRM PASSWORD *</label>
                <input type="password" id="password_confirmation" name="password_confirmation" class="form-control" placeholder="Re-enter password" required minlength="8" autocomplete="new-password">
            </div>
            <button type="submit" class="btn-submit"><i class="fa-solid fa-shield-halved"></i> Create Credentials &amp; Continue</button>
        </form>
    </div>
</body>
</html>
