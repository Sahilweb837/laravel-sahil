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
            overflow-x: hidden;
            position: relative;
            padding: 20px 0;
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
            max-width: 460px;
            padding: 20px;
        }

        .login-card {
            background: var(--card-bg);
            border: 1px solid var(--border-color);
            border-radius: 24px;
            padding: 2.5rem 2.2rem;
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
            margin-bottom: 1.8rem;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .brand-logo-container {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 1.2rem;
            max-width: 200px;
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
                transform: scale(1.04);
                filter: drop-shadow(0 8px 20px rgba(255, 85, 50, 0.4));
            }
        }

        .login-header h1 {
            color: var(--text-main);
            font-size: 1.75rem;
            font-weight: 700;
            letter-spacing: -0.5px;
            margin-bottom: 0.35rem;
        }

        .login-header p {
            color: var(--text-muted);
            font-size: 0.9rem;
        }

        /* --- Alert Message --- */
        .alert-error {
            background: rgba(239, 68, 68, 0.06);
            border: 1px solid rgba(239, 68, 68, 0.2);
            color: #ef4444;
            padding: 0.85rem 1.1rem;
            border-radius: 14px;
            margin-bottom: 1.4rem;
            font-size: 0.88rem;
            display: flex;
            align-items: center;
            gap: 10px;
            animation: shakeAlert 0.4s ease-in-out;
        }

        .alert-success {
            background: rgba(16, 185, 129, 0.08);
            border: 1px solid rgba(16, 185, 129, 0.2);
            color: #10b981;
            padding: 0.85rem 1.1rem;
            border-radius: 14px;
            margin-bottom: 1.4rem;
            font-size: 0.88rem;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        @keyframes shakeAlert {
            0%, 100% { transform: translateX(0); }
            25% { transform: translateX(-6px); }
            75% { transform: translateX(6px); }
        }

        /* --- Google Sign-in Button --- */
        .btn-google {
            width: 100%;
            background: #ffffff;
            color: #1e293b;
            border: 1.5px solid #cbd5e1;
            padding: 13px 18px;
            border-radius: 14px;
            cursor: pointer;
            font-weight: 600;
            font-size: 0.96rem;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            transition: all 0.25s ease;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.04);
            margin-bottom: 1.4rem;
        }

        .btn-google:hover {
            border-color: #94a3b8;
            background: #f8fafc;
            transform: translateY(-1px);
            box-shadow: 0 4px 14px rgba(0, 0, 0, 0.08);
        }

        .btn-google:disabled {
            opacity: 0.7;
            cursor: not-allowed;
            transform: none;
        }

        .google-icon {
            width: 20px;
            height: 20px;
            flex-shrink: 0;
        }

        /* --- Divider --- */
        .auth-divider {
            display: flex;
            align-items: center;
            margin: 1.3rem 0;
            text-align: center;
            color: var(--text-muted);
            font-size: 0.76rem;
            font-weight: 600;
            letter-spacing: 0.8px;
        }

        .auth-divider::before,
        .auth-divider::after {
            content: '';
            flex: 1;
            border-bottom: 1px solid #e2e8f0;
        }

        .auth-divider span {
            padding: 0 12px;
        }

        /* --- Input Fields --- */
        .form-group {
            position: relative;
            margin-bottom: 1.4rem;
        }

        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            color: var(--text-muted);
            font-size: 0.82rem;
            font-weight: 600;
            letter-spacing: 0.5px;
            transition: color 0.3s ease;
        }

        .input-wrapper {
            position: relative;
            display: flex;
            align-items: center;
        }

        .input-wrapper i.input-icon {
            position: absolute;
            left: 16px;
            color: var(--text-muted);
            font-size: 1rem;
            transition: color 0.3s ease;
        }

        .form-control {
            width: 100%;
            padding: 13px 16px 13px 44px;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            color: var(--text-main);
            font-size: 0.95rem;
            transition: all 0.25s ease;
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

        .form-group:focus-within i.input-icon {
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
            padding: 13px;
            border-radius: 14px;
            cursor: pointer;
            font-weight: 600;
            font-size: 0.98rem;
            box-shadow: 0 6px 20px rgba(255, 85, 50, 0.25);
            transition: all 0.25s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }

        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(255, 85, 50, 0.38);
            filter: brightness(1.05);
        }

        .btn-submit:active {
            transform: translateY(1px);
        }

        .credentials-pill {
            background: #fff8f5;
            border: 1px dashed rgba(255, 85, 50, 0.3);
            color: #c2410c;
            padding: 8px 12px;
            border-radius: 10px;
            font-size: 0.78rem;
            text-align: center;
            margin-top: 1rem;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
        }

        .footer-note {
            text-align: center;
            margin-top: 1.5rem;
            font-size: 0.82rem;
            color: var(--text-muted);
            letter-spacing: 0.4px;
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
                    <img src="{{ asset('images/logo.png') }}" alt="Netcoder Technology" class="brand-logo-img" loading="lazy" decoding="async">
                </div>
                <h1>Portal Authorization</h1>
                <p>Secure administrative access gateway</p>
            </div>

            <div id="authAlert" class="alert-error" style="display: none;"></div>

            @if (session('error'))
                <div class="alert-error">
                    <i class="fa-solid fa-circle-exclamation"></i>
                    <span>{{ session('error') }}</span>
                </div>
            @endif

            @if (session('success'))
                <div class="alert-success">
                    <i class="fa-solid fa-circle-check"></i>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            <!-- 1. Firebase Google One-Click Authentication Button -->
            <button type="button" class="btn-google" id="btnGoogleLogin" onclick="signInWithGoogle()">
                <svg class="google-icon" viewBox="0 0 18 18">
                    <path fill="#4285F4" d="M17.64 9.2c0-.637-.057-1.251-.164-1.84H9v3.481h4.844c-.209 1.125-.843 2.078-1.796 2.717v2.258h2.908c1.702-1.567 2.684-3.874 2.684-6.616z"/>
                    <path fill="#34A853" d="M9 18c2.43 0 4.467-.806 5.956-2.184l-2.908-2.258c-.806.54-1.837.86-3.048.86-2.344 0-4.328-1.584-5.036-3.711H.957v2.332A8.997 8.997 0 0 0 9 18z"/>
                    <path fill="#FBBC05" d="M3.964 10.707c-.18-.54-.282-1.117-.282-1.707 0-.59.102-1.167.282-1.707V4.961H.957A8.996 8.996 0 0 0 0 9c0 1.452.348 2.827.957 4.039l3.007-2.332z"/>
                    <path fill="#EA4335" d="M9 3.58c1.321 0 2.508.454 3.44 1.345l2.582-2.58C13.463.891 11.426 0 9 0A8.997 8.997 0 0 0 .957 4.961L3.964 7.293C4.672 5.166 6.656 3.58 9 3.58z"/>
                </svg>
                <span id="googleBtnText">Continue with Google (Secure 2FA)</span>
            </button>

            <!-- Divider -->
            <div class="auth-divider">
                <span>OR SIGN IN WITH CREDENTIALS</span>
            </div>

            <!-- 2. Standard Username & Password Form -->
            <form method="POST" action="{{ url('/admin/login') }}" autocomplete="off">
                @csrf
                <div class="form-group">
                    <label for="username">USER PROFILE</label>
                    <div class="input-wrapper">
                        <i class="fa-regular fa-user input-icon"></i>
                        <input type="text" id="username" name="username" class="form-control" placeholder="Admin username" value="admin" required autofocus>
                    </div>
                </div>

                <div class="form-group">
                    <label for="password">SECURITY KEY</label>
                    <div class="input-wrapper">
                        <i class="fa-solid fa-key input-icon"></i>
                        <input type="password" id="password" name="password" class="form-control" placeholder="••••••••" value="admin123" required>
                        <i class="fa-regular fa-eye toggle-password" id="eyeToggle" onclick="togglePasswordVisibility()"></i>
                    </div>
                </div>

                <button type="submit" class="btn-submit">
                    <span>Unlock Workspace</span>
                    <i class="fa-solid fa-arrow-right"></i>
                </button>
            </form>

            <div class="credentials-pill">
                <i class="fa-solid fa-shield-halved"></i>
                <span>Default Credentials: <b>admin</b> / <b>admin123</b></span>
            </div>

            <div class="footer-note">
                Return to <a href="{{ url('/') }}">Netcoder Home</a>
            </div>
        </div>
    </div>

    <!-- Firebase SDK Scripts -->
    <script src="https://www.gstatic.com/firebasejs/8.10.1/firebase-app.js"></script>
    <script src="https://www.gstatic.com/firebasejs/8.10.1/firebase-auth.js"></script>
    <script>
        // Initialize Firebase once
        if (typeof firebase !== 'undefined' && !firebase.apps.length) {
            firebase.initializeApp({
                apiKey: "AIzaSyDGkRvVSuIZiqvqSwFhAg0bHpsPCEzXIpk",
                authDomain: "contactform-netcoder-website.firebaseapp.com",
                projectId: "contactform-netcoder-website",
                storageBucket: "contactform-netcoder-website.appspot.com",
                messagingSenderId: "757573073513",
                appId: "1:757573073513:web:b19b7d6d64ae32ea0c2891"
            });
        }

        // Toggle password visibility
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

        // Google Sign-In Handler
        async function signInWithGoogle() {
            const btn = document.getElementById("btnGoogleLogin");
            const text = document.getElementById("googleBtnText");
            const alertBox = document.getElementById("authAlert");

            if (alertBox) alertBox.style.display = "none";

            try {
                btn.disabled = true;
                text.textContent = "Connecting to Google...";

                const provider = new firebase.auth.GoogleAuthProvider();
                provider.setCustomParameters({ prompt: 'select_account' });
                const result = await firebase.auth().signInWithPopup(provider);
                const user = result.user;
                const idToken = await user.getIdToken();

                text.textContent = "Verifying Admin Permission...";

                const response = await fetch("{{ url('/admin/login-firebase') }}", {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/json",
                        "Accept": "application/json",
                        "X-CSRF-TOKEN": "{{ csrf_token() }}"
                    },
                    body: JSON.stringify({
                        email: user.email,
                        name: user.displayName,
                        id_token: idToken
                    })
                });

                const data = await response.json();

                if (data.success) {
                    text.textContent = "Authorized! Launching Dashboard...";
                    window.location.href = data.redirect;
                } else {
                    showAuthError(data.message || "Unauthorized Google account.");
                    btn.disabled = false;
                    text.textContent = "Continue with Google (Secure 2FA)";
                }
            } catch (err) {
                console.error("Google Auth error:", err);
                btn.disabled = false;
                text.textContent = "Continue with Google (Secure 2FA)";
                if (err.code !== "auth/popup-closed-by-user") {
                    showAuthError(err.message || "Google sign-in could not be completed.");
                }
            }
        }

        function showAuthError(msg) {
            const alertBox = document.getElementById("authAlert");
            if (alertBox) {
                alertBox.style.display = "flex";
                alertBox.innerHTML = '<i class="fa-solid fa-circle-exclamation"></i><span>' + msg + '</span>';
            }
        }
    </script>
</body>
</html>
