@extends('layouts.app')

@section('title', 'Student Registration & OTP Login - Netcoder Technology')

@section('content')
<style>
    .auth-container {
        max-width: 900px;
        margin: 60px auto;
        background: #ffffff;
        border-radius: 24px;
        box-shadow: 0 20px 60px rgba(15, 23, 42, 0.12);
        border: 1px solid #e2e8f0;
        overflow: hidden;
        display: flex;
        flex-wrap: wrap;
    }
    .auth-left {
        flex: 1;
        min-width: 300px;
        background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
        color: #ffffff;
        padding: 50px 40px;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }
    .auth-right {
        flex: 1.2;
        min-width: 320px;
        padding: 40px;
    }
    .auth-title { font-size:1.8rem; font-weight:800; color:#0f172a; margin-bottom:6px; }
    .auth-subtitle { color:#64748b; font-size:0.92rem; margin-bottom:24px; }
    .input-field {
        width:100%; padding:12px 16px; border-radius:12px;
        border:2px solid #e2e8f0; font-size:0.95rem; outline:none;
        transition:all 0.25s ease; margin-bottom:4px;
    }
    .input-field:focus { border-color:#ff5532; box-shadow:0 0 0 4px rgba(255,85,50,0.15); }
    .field-error { color:#ef4444; font-size:0.8rem; margin:0 0 10px 4px; display:block; min-height:18px; }
    .btn-auth {
        width:100%; padding:14px;
        background:linear-gradient(135deg, #ff5532 0%, #e04423 100%);
        color:#fff; border:none; border-radius:12px; font-weight:700; font-size:1rem;
        cursor:pointer; transition:all 0.3s ease;
        box-shadow:0 8px 20px rgba(255,85,50,0.3);
        display:flex; align-items:center; justify-content:center; gap:8px;
    }
    .btn-auth:hover:not(:disabled) { transform:translateY(-2px); box-shadow:0 12px 25px rgba(255,85,50,0.4); }
    .btn-auth:disabled { opacity:0.7; cursor:not-allowed; transform:none; }
    .otp-boxes-wrap { display:flex; gap:10px; justify-content:center; margin:18px 0 10px; }
    .otp-box {
        width:50px; height:58px; border:2px solid #e2e8f0; border-radius:12px;
        font-size:1.5rem; font-weight:700; text-align:center; outline:none;
        color:#0f172a; transition:all 0.2s ease; background:#f8fafc;
    }
    .otp-box:focus { border-color:#ff5532; background:#fff; box-shadow:0 0 0 4px rgba(255,85,50,0.15); }
    .otp-box.otp-filled { border-color:#22c55e; background:#f0fdf4; color:#16a34a; }
    .otp-box.otp-error { border-color:#ef4444; background:#fef2f2; animation:shake 0.3s ease; }
    @keyframes shake {
        0%,100% { transform:translateX(0); }
        20%,60%  { transform:translateX(-4px); }
        40%,80%  { transform:translateX(4px); }
    }
    .otp-auto-info {
        background:#f0fdf4; border:1px solid #bbf7d0; border-radius:10px;
        padding:10px 14px; font-size:0.82rem; color:#15803d; text-align:center;
        margin-bottom:14px; display:flex; align-items:center; justify-content:center; gap:6px;
    }
    .otp-footer-row { display:flex; justify-content:space-between; align-items:center; margin-top:14px; font-size:0.85rem; color:#64748b; }
    #resendBtn { background:none; border:none; color:#ff5532; font-weight:700; font-size:0.85rem; cursor:pointer; padding:0; text-decoration:underline; }
    #resendBtn:disabled { color:#94a3b8; cursor:default; text-decoration:none; }
    .spinner { width:18px; height:18px; border:3px solid rgba(255,255,255,0.4); border-top-color:#fff; border-radius:50%; animation:spin 0.7s linear infinite; display:inline-block; vertical-align:middle; }
    @keyframes spin { to { transform:rotate(360deg); } }
    .step-indicator { display:flex; align-items:center; gap:8px; margin-bottom:22px; }
    .step-dot { width:28px; height:28px; border-radius:50%; display:flex; align-items:center; justify-content:center; font-size:0.75rem; font-weight:700; flex-shrink:0; }
    .step-dot.active  { background:#ff5532; color:#fff; }
    .step-dot.done    { background:#22c55e; color:#fff; }
    .step-dot.pending { background:#e2e8f0; color:#94a3b8; }
    .step-line { flex:1; height:2px; background:#e2e8f0; border-radius:2px; transition:background 0.4s; }
    .step-line.done { background:#22c55e; }
    .dummy-box { margin-top:25px; padding-top:20px; border-top:1px dashed #e2e8f0; }
    .btn-dummy { display:inline-block; padding:8px 16px; border-radius:30px; font-size:0.82rem; font-weight:700; text-decoration:none !important; margin:4px; transition:0.2s ease; }
    .btn-dummy-student    { background:#e0f2fe; color:#0284c7; }
    .btn-dummy-instructor { background:#fef3c7; color:#d97706; }
    .btn-dummy-admin      { background:#fee2e2; color:#dc2626; }
    @media (max-width:600px) {
        .auth-left { padding:30px 24px; }
        .auth-right { padding:28px 20px; }
        .otp-box { width:40px; height:48px; font-size:1.2rem; }
    }
</style>

<div class="container">
    <div class="auth-container">

        <div class="auth-left">
            <div>
                <span style="background:rgba(255,85,50,0.2);color:#ff8a68;padding:6px 14px;border-radius:20px;font-size:12px;font-weight:700;text-transform:uppercase;">Online Student Portal</span>
                <h2 style="font-size:2rem;font-weight:800;margin-top:16px;line-height:1.2;">Welcome to Netcoder Online Portal</h2>
                <p style="color:#cbd5e1;margin-top:14px;line-height:1.6;font-size:0.92rem;">Register with your Name, Mobile, Email, and Password to access all online courses, live classes, certificates, and student dashboard.</p>
            </div>
            <div style="margin-top:30px;">
                <div style="display:flex;align-items:center;gap:10px;margin-bottom:12px;color:#94a3b8;font-size:0.85rem;"><i class="fa-solid fa-circle-check" style="color:#22c55e;"></i> Access 50+ IT Courses</div>
                <div style="display:flex;align-items:center;gap:10px;margin-bottom:12px;color:#94a3b8;font-size:0.85rem;"><i class="fa-solid fa-circle-check" style="color:#22c55e;"></i> Track Your Progress</div>
                <div style="display:flex;align-items:center;gap:10px;color:#94a3b8;font-size:0.85rem;"><i class="fa-solid fa-shield-halved" style="color:#ff5532;"></i> OTP Auto-Verified &amp; Secure</div>
            </div>
        </div>

        <div class="auth-right">
            <div class="step-indicator">
                <div class="step-dot active" id="stepDot1">1</div>
                <div class="step-line" id="stepLine1"></div>
                <div class="step-dot pending" id="stepDot2">2</div>
            </div>

            <h1 class="auth-title" id="formTitle">Register &amp; Login</h1>
            <p class="auth-subtitle" id="formSubtitle">Enter your details to get started</p>

            <form id="otpForm" autocomplete="off">
                @csrf

                <div id="phoneSection">
                    <label style="display:block;font-size:11px;font-weight:700;color:#334155;margin-bottom:4px;">FULL NAME *</label>
                    <input type="text" id="userName" class="input-field" placeholder="Enter Full Name (e.g. Sahil Sandhu)" autocomplete="name">
                    <span class="field-error" id="err_name"></span>

                    <label style="display:block;font-size:11px;font-weight:700;color:#334155;margin-bottom:4px;">EMAIL ADDRESS *</label>
                    <input type="email" id="userEmail" class="input-field" placeholder="Enter Email (e.g. sahil@gmail.com)" autocomplete="email">
                    <span class="field-error" id="err_email"></span>

                    <label style="display:block;font-size:11px;font-weight:700;color:#334155;margin-bottom:4px;">MOBILE NUMBER *</label>
                    <input type="tel" id="userPhone" class="input-field" placeholder="Enter 10-digit Mobile (e.g. 9876543210)" maxlength="10" inputmode="numeric" autocomplete="tel" oninput="this.value=this.value.replace(/[^0-9]/g,'').slice(0,10)">
                    <span class="field-error" id="err_phone"></span>

                    <label style="display:block;font-size:11px;font-weight:700;color:#334155;margin-bottom:4px;">PASSWORD *</label>
                    <input type="password" id="userPassword" class="input-field" placeholder="Create Password (min 6 chars)" autocomplete="new-password">
                    <span class="field-error" id="err_password"></span>

                    <button type="button" id="sendOtpBtn" onclick="sendOtpStep()" class="btn-auth" style="margin-top:8px;">
                        Send OTP &amp; Proceed <i class="fa-solid fa-arrow-right"></i>
                    </button>
                </div>

                <div id="otpSection" style="display:none;">
                    <div class="otp-auto-info">
                        <i class="fa-solid fa-bolt"></i>
                        OTP auto-verifies when you enter all 6 digits — no button click needed!
                    </div>
                    <label style="display:block;font-size:11px;font-weight:700;color:#334155;margin-bottom:2px;text-align:center;">ENTER 6-DIGIT OTP</label>
                    <p id="otpSentMsg" style="text-align:center;font-size:0.84rem;color:#64748b;margin-bottom:4px;"></p>

                    <div class="otp-boxes-wrap">
                        <input type="text" class="otp-box" id="otp1" maxlength="1" inputmode="numeric" autocomplete="one-time-code">
                        <input type="text" class="otp-box" id="otp2" maxlength="1" inputmode="numeric">
                        <input type="text" class="otp-box" id="otp3" maxlength="1" inputmode="numeric">
                        <input type="text" class="otp-box" id="otp4" maxlength="1" inputmode="numeric">
                        <input type="text" class="otp-box" id="otp5" maxlength="1" inputmode="numeric">
                        <input type="text" class="otp-box" id="otp6" maxlength="1" inputmode="numeric">
                    </div>

                    <p id="verifyingMsg" style="display:none;text-align:center;font-size:0.88rem;color:#64748b;margin:0 0 10px;">
                        <span class="spinner" style="border-color:rgba(100,116,139,0.3);border-top-color:#64748b;margin-right:6px;"></span>
                        Auto-verifying OTP...
                    </p>
                    <span class="field-error" id="err_otp" style="text-align:center;display:block;"></span>

                    <div class="otp-footer-row">
                        <span id="countdownText">Resend OTP in <b id="countdownNum">30</b>s</span>
                        <button type="button" id="resendBtn" disabled onclick="resendOtp()">Resend OTP</button>
                    </div>

                    <button type="button" id="verifyBtn" onclick="verifyOtpStep()" class="btn-auth" style="margin-top:16px;">
                        <i class="fa-solid fa-check"></i> Verify &amp; Open Dashboard
                    </button>
                    <button type="button" onclick="goBackToStep1()" style="width:100%;margin-top:10px;background:none;border:none;color:#64748b;font-size:0.85rem;cursor:pointer;text-decoration:underline;">
                        &larr; Change mobile number
                    </button>
                </div>
            </form>

            <div class="dummy-box">
                <span style="font-size:11px;font-weight:700;color:#64748b;text-transform:uppercase;display:block;margin-bottom:8px;">⚡ Instant 1-Click Fast Logins</span>
                <a href="{{ url('/auth/dummy-login?role=student') }}" class="btn-dummy btn-dummy-student"><i class="fa-solid fa-user-graduate"></i> Student Login</a>
                <a href="{{ url('/auth/dummy-login?role=instructor') }}" class="btn-dummy btn-dummy-instructor"><i class="fa-solid fa-user-tie"></i> Instructor Login</a>
                <a href="{{ url('/auth/dummy-login?role=admin') }}" class="btn-dummy btn-dummy-admin"><i class="fa-solid fa-user-gear"></i> Admin Login</a>
            </div>
        </div>

    </div>
</div>

<script>
const otpIds = ['otp1','otp2','otp3','otp4','otp5','otp6'];
let isVerifying = false;
let countdownTimer = null;

function sendOtpStep() {
    let valid = true;
    const name     = document.getElementById('userName').value.trim();
    const email    = document.getElementById('userEmail').value.trim();
    const phone    = document.getElementById('userPhone').value.trim();
    const password = document.getElementById('userPassword').value.trim();

    ['err_name','err_email','err_phone','err_password'].forEach(id => document.getElementById(id).textContent = '');

    if (!name || name.length < 2) { document.getElementById('err_name').textContent = 'Please enter your full name (min 2 characters).'; valid = false; }
    if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) { document.getElementById('err_email').textContent = 'Please enter a valid email address.'; valid = false; }
    if (!/^[0-9]{10}$/.test(phone)) { document.getElementById('err_phone').textContent = 'Please enter a valid 10-digit mobile number.'; valid = false; }
    if (password.length < 6) { document.getElementById('err_password').textContent = 'Password must be at least 6 characters.'; valid = false; }
    if (!valid) return;

    const btn = document.getElementById('sendOtpBtn');
    btn.disabled = true;
    btn.innerHTML = '<div class="spinner"></div> Sending OTP...';

    setTimeout(() => {
        document.getElementById('phoneSection').style.display = 'none';
        document.getElementById('otpSection').style.display   = 'block';
        document.getElementById('otpSentMsg').textContent     = '📱 OTP sent to +91 ' + phone + '  (Use 123456 for testing)';
        document.getElementById('stepDot1').className  = 'step-dot done';
        document.getElementById('stepDot1').innerHTML  = '<i class="fa-solid fa-check" style="font-size:11px;"></i>';
        document.getElementById('stepLine1').className = 'step-line done';
        document.getElementById('stepDot2').className  = 'step-dot active';
        document.getElementById('formTitle').textContent    = 'Verify OTP';
        document.getElementById('formSubtitle').textContent = 'Enter the 6-digit code sent to your mobile';
        document.getElementById('otp1').focus();
        startCountdown();
        btn.disabled = false;
        btn.innerHTML = 'Send OTP &amp; Proceed <i class="fa-solid fa-arrow-right"></i>';
    }, 1100);
}

otpIds.forEach((id, idx) => {
    const el = document.getElementById(id);
    el.addEventListener('input', function () {
        this.value = this.value.replace(/[^0-9]/g, '').slice(0,1);
        if (this.value) {
            this.classList.add('otp-filled');
            this.classList.remove('otp-error');
            if (idx < otpIds.length - 1) document.getElementById(otpIds[idx+1]).focus();
        } else {
            this.classList.remove('otp-filled');
        }
        const full = otpIds.map(i => document.getElementById(i).value).join('');
        if (full.length === 6) setTimeout(verifyOtpStep, 350);
    });
    el.addEventListener('keydown', function (e) {
        if (e.key === 'Backspace' && !this.value && idx > 0) {
            const prev = document.getElementById(otpIds[idx-1]);
            prev.value = ''; prev.classList.remove('otp-filled'); prev.focus();
        }
    });
    el.addEventListener('paste', function (e) {
        e.preventDefault();
        const digits = (e.clipboardData || window.clipboardData).getData('text').replace(/[^0-9]/g,'').slice(0,6);
        digits.split('').forEach((ch, i) => {
            if (otpIds[i]) { const b = document.getElementById(otpIds[i]); b.value = ch; b.classList.add('otp-filled'); }
        });
        document.getElementById(otpIds[Math.min(digits.length, 5)]).focus();
        if (digits.length === 6) setTimeout(verifyOtpStep, 350);
    });
});

function verifyOtpStep() {
    if (isVerifying) return;
    const otp = otpIds.map(i => document.getElementById(i).value).join('');
    document.getElementById('err_otp').textContent = '';
    if (otp.length < 6) { document.getElementById('err_otp').textContent = 'Please enter all 6 digits of the OTP.'; return; }

    const name = document.getElementById('userName').value.trim();
    const email = document.getElementById('userEmail').value.trim();
    const phone = document.getElementById('userPhone').value.trim();
    const password = document.getElementById('userPassword').value.trim();
    const token = '{{ csrf_token() }}';

    isVerifying = true;
    document.getElementById('verifyingMsg').style.display = 'block';
    document.getElementById('verifyBtn').disabled = true;
    document.getElementById('verifyBtn').innerHTML = '<div class="spinner"></div> Verifying...';

    fetch('{{ url("/auth/verify-otp") }}', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': token },
        body: JSON.stringify({ name, email, phone, password, otp })
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            document.getElementById('verifyingMsg').innerHTML = '<i class="fa-solid fa-circle-check" style="color:#22c55e;margin-right:6px;"></i> OTP Verified! Redirecting...';
            otpIds.forEach(i => document.getElementById(i).classList.add('otp-filled'));
            setTimeout(() => { window.location.href = data.redirect; }, 700);
        } else {
            isVerifying = false;
            document.getElementById('verifyingMsg').style.display = 'none';
            document.getElementById('err_otp').textContent = data.message || 'OTP verification failed. Try again.';
            otpIds.forEach(i => { document.getElementById(i).classList.add('otp-error'); document.getElementById(i).classList.remove('otp-filled'); });
            document.getElementById('verifyBtn').disabled = false;
            document.getElementById('verifyBtn').innerHTML = '<i class="fa-solid fa-check"></i> Verify &amp; Open Dashboard';
            setTimeout(() => {
                otpIds.forEach(i => { document.getElementById(i).value=''; document.getElementById(i).classList.remove('otp-error','otp-filled'); });
                document.getElementById('otp1').focus();
            }, 1600);
        }
    })
    .catch(() => {
        isVerifying = false;
        document.getElementById('verifyingMsg').style.display = 'none';
        document.getElementById('verifyBtn').disabled = false;
        document.getElementById('verifyBtn').innerHTML = '<i class="fa-solid fa-check"></i> Verify &amp; Open Dashboard';
        window.location.href = '{{ url("/auth/dummy-login?role=student") }}';
    });
}

function goBackToStep1() {
    document.getElementById('otpSection').style.display  = 'none';
    document.getElementById('phoneSection').style.display = 'block';
    document.getElementById('stepDot1').className  = 'step-dot active';
    document.getElementById('stepDot1').textContent = '1';
    document.getElementById('stepLine1').className  = 'step-line';
    document.getElementById('stepDot2').className   = 'step-dot pending';
    document.getElementById('formTitle').textContent    = 'Register & Login';
    document.getElementById('formSubtitle').textContent = 'Enter your details to get started';
    otpIds.forEach(i => { document.getElementById(i).value=''; document.getElementById(i).classList.remove('otp-filled','otp-error'); });
    isVerifying = false;
    clearInterval(countdownTimer);
}

function startCountdown() {
    clearInterval(countdownTimer);
    let secs = 30;
    const numEl = document.getElementById('countdownNum');
    const textEl = document.getElementById('countdownText');
    const resendEl = document.getElementById('resendBtn');
    resendEl.disabled = true;
    textEl.style.display = 'inline';
    numEl.textContent = secs;
    countdownTimer = setInterval(() => {
        secs--;
        numEl.textContent = secs;
        if (secs <= 0) { clearInterval(countdownTimer); textEl.style.display='none'; resendEl.disabled=false; }
    }, 1000);
}

function resendOtp() {
    const phone = document.getElementById('userPhone').value.trim();
    document.getElementById('otpSentMsg').textContent = '📱 New OTP sent to +91 ' + phone + '  (Use 123456 for testing)';
    otpIds.forEach(i => { document.getElementById(i).value=''; document.getElementById(i).classList.remove('otp-filled','otp-error'); });
    document.getElementById('otp1').focus();
    document.getElementById('err_otp').textContent = '';
    document.getElementById('verifyingMsg').style.display = 'none';
    document.getElementById('verifyBtn').disabled = false;
    document.getElementById('verifyBtn').innerHTML = '<i class="fa-solid fa-check"></i> Verify &amp; Open Dashboard';
    document.getElementById('countdownText').style.display = 'inline';
    isVerifying = false;
    startCountdown();
}
</script>
@endsection
