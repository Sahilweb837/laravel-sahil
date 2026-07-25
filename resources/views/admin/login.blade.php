<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Netcoder Admin | Secure Gateway</title>
    <!-- Outfit Font from Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- FontAwesome for Premium Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        :root {
            --bg-color: #f8fafc;
            --card-bg: #ffffff;
            --border-color: #e2e8f0;
            --primary-color: #ff5532;
            --primary-glow: rgba(255, 85, 50, 0.12);
            --text-main: #0f172a;
            --text-muted: #64748b;
            --success: #10b981;
            --error: #ef4444;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Outfit', system-ui, -apple-system, sans-serif;
        }

        body {
            background-color: var(--bg-color);
            color: var(--text-main);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            position: relative;
        }

        /* --- Animated Backdrop Spheres --- */
        .glowing-sphere {
            position: absolute;
            border-radius: 50%;
            filter: blur(120px);
            z-index: 1;
            opacity: 0.15;
            pointer-events: none;
            animation: floatSpheres 15s ease-in-out infinite alternate;
        }

        .sphere-1 {
            width: 400px;
            height: 400px;
            background: radial-gradient(circle, var(--primary-color) 0%, rgba(255, 85, 50, 0) 70%);
            top: -100px;
            left: -100px;
        }

        .sphere-2 {
            width: 450px;
            height: 450px;
            background: radial-gradient(circle, #3b82f6 0%, rgba(59, 130, 246, 0) 70%);
            bottom: -150px;
            right: -100px;
            animation-delay: -5s;
        }

        @keyframes floatSpheres {
            0% {
                transform: translateY(0) scale(1) rotate(0deg);
            }
            100% {
                transform: translateY(50px) scale(1.1) rotate(180deg);
            }
        }

        /* --- Glassmorphic Login Container --- */
        .login-wrapper {
            position: relative;
            z-index: 10;
            width: 100%;
            max-width: 450px;
            padding: 20px;
        }

        .login-card {
            background: var(--card-bg);
            border: 1px solid var(--border-color);
            border-radius: 24px;
            padding: 3rem 2.5rem;
            box-shadow: 0 20px 45px rgba(15, 23, 42, 0.05), 
                        0 0 100px rgba(255, 85, 50, 0.02),
                        inset 0 1px 1px rgba(255, 255, 255, 0.9);
            transition: transform 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275), box-shadow 0.4s ease;
        }

        .login-card:hover {
            box-shadow: 0 30px 60px rgba(15, 23, 42, 0.08), 
                        0 0 40px rgba(255, 85, 50, 0.08);
        }

        .login-header {
            text-align: center;
            margin-bottom: 2.5rem;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .brand-logo-container {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 1.5rem;
            max-width: 220px;
            filter: drop-shadow(0 4px 10px rgba(255, 85, 50, 0.2));
            animation: pulseBrand 3s infinite ease-in-out;
        }

        .brand-logo-img {
            max-width: 100%;
            height: auto;
            object-fit: contain;
        }

        @keyframes pulseBrand {
            0%, 100% {
                transform: scale(1);
                filter: drop-shadow(0 4px 10px rgba(255, 85, 50, 0.2));
            }
            50% {
                transform: scale(1.05);
                filter: drop-shadow(0 8px 20px rgba(255, 85, 50, 0.45));
            }
        }

        .login-header h1 {
            color: var(--text-main);
            font-size: 2rem;
            font-weight: 700;
            letter-spacing: -0.5px;
            margin-bottom: 0.5rem;
        }

        .login-header p {
            color: var(--text-muted);
            font-size: 0.95rem;
        }

        /* --- Alert Message --- */
        .alert-error {
            background: rgba(239, 68, 68, 0.06);
            border: 1px solid rgba(239, 68, 68, 0.15);
            color: #ef4444;
            padding: 0.9rem 1.2rem;
            border-radius: 14px;
            margin-bottom: 1.5rem;
            font-size: 0.9rem;
            display: flex;
            align-items: center;
            gap: 10px;
            animation: shakeAlert 0.4s ease-in-out;
        }

        @keyframes shakeAlert {
            0%, 100% { transform: translateX(0); }
            25% { transform: translateX(-6px); }
            75% { transform: translateX(6px); }
        }

        /* --- Input Fields --- */
        .form-group {
            position: relative;
            margin-bottom: 1.8rem;
        }

        .form-group label {
            display: block;
            margin-bottom: 0.55rem;
            color: var(--text-muted);
            font-size: 0.88rem;
            font-weight: 500;
            letter-spacing: 0.5px;
            transition: color 0.3s ease;
        }

        .input-wrapper {
            position: relative;
            display: flex;
            align-items: center;
        }

        .input-wrapper i {
            position: absolute;
            left: 16px;
            color: var(--text-muted);
            font-size: 1.05rem;
            transition: color 0.3s ease;
        }

        .form-control {
            width: 100%;
            padding: 14px 16px 14px 46px;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            color: var(--text-main);
            font-size: 0.98rem;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            outline: none;
        }

        .form-control:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 4px var(--primary-glow);
            background: #ffffff;
        }

        .form-group:focus-within label {
            color: var(--primary-color);
        }

        .form-group:focus-within i {
            color: var(--primary-color);
        }

        /* --- Password View Toggle --- */
        .toggle-password {
            position: absolute;
            right: 16px;
            cursor: pointer;
            color: var(--text-muted);
            transition: color 0.3s ease;
        }

        .toggle-password:hover {
            color: var(--primary-color);
        }

        /* --- Action Button --- */
        .btn-submit {
            width: 100%;
            background: linear-gradient(135deg, #ff5532 0%, #ff8568 100%);
            color: white;
            border: none;
            padding: 14px;
            border-radius: 14px;
            cursor: pointer;
            font-weight: 600;
            font-size: 1.02rem;
            box-shadow: 0 8px 24px rgba(255, 85, 50, 0.25);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }

        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 30px rgba(255, 85, 50, 0.4);
            filter: brightness(1.1);
        }

        .btn-submit:active {
            transform: translateY(1px);
        }

        .footer-note {
            text-align: center;
            margin-top: 2rem;
            font-size: 0.82rem;
            color: var(--text-muted);
            letter-spacing: 0.5px;
        }

        .footer-note a {
            color: var(--primary-color);
            text-decoration: none;
            font-weight: 500;
        }

        .footer-note a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

    <!-- Background visual enhancers -->
    <div class="glowing-sphere sphere-1"></div>
    <div class="glowing-sphere sphere-2"></div>

    <div class="login-wrapper">
        <div class="login-card">
            <div class="login-header">
                <div class="brand-logo-container">
                    <img src="{{ asset('images/logo.png') }}" alt="Netcoder Technology" class="brand-logo-img">
                </div>
                <h1>Portal Authorization</h1>
                <p>Verify administrative identity to continue</p>
            </div>

            @if (session('error'))
                <div class="alert-error">
                    <i class="fa-solid fa-circle-exclamation"></i>
                    <span>{{ session('error') }}</span>
                </div>
            @endif

            <form method="POST" action="{{ url('/admin/login') }}" autocomplete="off">
                @csrf
                <div class="form-group">
                    <label for="username">USER PROFILE</label>
                    <div class="input-wrapper">
                        <i class="fa-regular fa-user"></i>
                        <input type="text" id="username" name="username" class="form-control" placeholder="Admin username" required autofocus>
                    </div>
                </div>

                <div class="form-group">
                    <label for="password">SECURITY KEY</label>
                    <div class="input-wrapper">
                        <i class="fa-solid fa-key"></i>
                        <input type="password" id="password" name="password" class="form-control" placeholder="••••••••" required>
                        <i class="fa-regular fa-eye toggle-password" id="eyeToggle" onclick="togglePasswordVisibility()"></i>
                    </div>
                </div>

                <button type="submit" class="btn-submit">
                    <span>Unlock Workspace</span>
                    <i class="fa-solid fa-arrow-right"></i>
                </button>
            </form>

            <div class="footer-note">
                Return to <a href="{{ url('/') }}">Netcoder Home</a>
            </div>
        </div>
    </div>

    <script>
        function togglePasswordVisibility() {
            const passwordInput = document.getElementById("password");
            const eyeToggle = document.getElementById("eyeToggle");
            
            if (passwordInput.type === "password") {
                passwordInput.type = "text";
                eyeToggle.classList.remove("fa-eye");
                eyeToggle.classList.add("fa-eye-slash");
            } else {
                passwordInput.type = "password";
                eyeToggle.classList.remove("fa-eye-slash");
                eyeToggle.classList.add("fa-eye");
            }
        }
    </script>
</body>
</html>
