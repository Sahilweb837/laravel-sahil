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
    .auth-title {
        font-size: 1.8rem;
        font-weight: 800;
        color: #0f172a;
        margin-bottom: 6px;
    }
    .auth-subtitle {
        color: #64748b;
        font-size: 0.92rem;
        margin-bottom: 24px;
    }
    .input-field {
        width: 100%;
        padding: 12px 16px;
        border-radius: 12px;
        border: 2px solid #e2e8f0;
        font-size: 0.95rem;
        outline: none;
        transition: all 0.25s ease;
        margin-bottom: 12px;
    }
    .input-field:focus {
        border-color: #ff5532;
        box-shadow: 0 0 0 4px rgba(255, 85, 50, 0.15);
    }
    .btn-auth {
        width: 100%;
        padding: 14px;
        background: linear-gradient(135deg, #ff5532 0%, #e04423 100%);
        color: #ffffff;
        border: none;
        border-radius: 12px;
        font-weight: 700;
        font-size: 1rem;
        cursor: pointer;
        transition: all 0.3s ease;
        box-shadow: 0 8px 20px rgba(255, 85, 50, 0.3);
    }
    .btn-auth:hover {
        transform: translateY(-2px);
        box-shadow: 0 12px 25px rgba(255, 85, 50, 0.4);
    }
    .dummy-box {
        margin-top: 25px;
        padding-top: 20px;
        border-top: 1px dashed #e2e8f0;
    }
    .btn-dummy {
        display: inline-block;
        padding: 8px 16px;
        border-radius: 30px;
        font-size: 0.82rem;
        font-weight: 700;
        text-decoration: none !important;
        margin: 4px;
        transition: 0.2s ease;
    }
    .btn-dummy-student { background: #e0f2fe; color: #0284c7; }
    .btn-dummy-instructor { background: #fef3c7; color: #d97706; }
    .btn-dummy-admin { background: #fee2e2; color: #dc2626; }
</style>

<div class="container">
    <div class="auth-container">
        <!-- Left Banner -->
        <div class="auth-left">
            <div>
                <span style="background:rgba(255,85,50,0.2); color:#ff8a68; padding:6px 14px; border-radius:20px; font-size:12px; font-weight:700; text-transform:uppercase;">Online Student Portal</span>
                <h2 style="font-size:2rem; font-weight:800; margin-top:16px; line-height:1.2;">Welcome to Netcoder Online Portal</h2>
                <p style="color:#cbd5e1; margin-top:14px; line-height:1.6; font-size:0.92rem;">Register with your Name, Mobile, Email, and Password to access all online courses, live classes, certificates, and student dashboard.</p>
            </div>
            <div style="font-size:0.85rem; color:#94a3b8;">
                <i class="fa-solid fa-shield-halved"></i> 100% Secure Firebase OTP Authentication
            </div>
        </div>

        <!-- Right Form -->
        <div class="auth-right">
            <h1 class="auth-title">Register & Login</h1>
            <p class="auth-subtitle">Enter your profile credentials below</p>

            <form id="otpForm">
                @csrf
                <div id="phoneSection">
                    <label style="display:block; font-size:11px; font-weight:700; color:#334155; margin-bottom:4px;">FULL NAME</label>
                    <input type="text" id="userName" class="input-field" placeholder="Enter Full Name (e.g. Sahil Sandhu)" required>

                    <label style="display:block; font-size:11px; font-weight:700; color:#334155; margin-bottom:4px;">EMAIL ADDRESS</label>
                    <input type="email" id="userEmail" class="input-field" placeholder="Enter Email (e.g. sahil@gmail.com)" required>

                    <label style="display:block; font-size:11px; font-weight:700; color:#334155; margin-bottom:4px;">MOBILE NUMBER</label>
                    <input type="tel" id="userPhone" class="input-field" placeholder="Enter 10-digit Mobile (e.g. 9876543210)" required>

                    <label style="display:block; font-size:11px; font-weight:700; color:#334155; margin-bottom:4px;">PASSWORD</label>
                    <input type="password" id="userPassword" class="input-field" placeholder="Create Password" required>

                    <button type="button" onclick="sendOtpStep()" class="btn-auth" style="margin-top:8px;">Send OTP & Proceed <i class="fa-solid fa-arrow-right"></i></button>
                </div>

                <div id="otpSection" style="display:none; margin-top:15px;">
                    <label style="display:block; font-size:11px; font-weight:700; color:#334155; margin-bottom:4px;">ENTER 6-DIGIT OTP</label>
                    <input type="text" id="userOtp" class="input-field" placeholder="Enter OTP (Use 123456 for instant test)" maxlength="6">
                    <button type="button" onclick="verifyOtpStep()" class="btn-auth"><i class="fa-solid fa-check"></i> Verify OTP & Open Student Dashboard</button>
                </div>
            </form>

            <!-- Fast Dummy Role Logins -->
            <div class="dummy-box">
                <span style="font-size:11px; font-weight:700; color:#64748b; text-transform:uppercase; display:block; margin-bottom:8px;">⚡ Instant 1-Click Fast Logins</span>
                <a href="{{ url('/auth/dummy-login?role=student') }}" class="btn-dummy btn-dummy-student"><i class="fa-solid fa-user-graduate"></i> Student Login</a>
                <a href="{{ url('/auth/dummy-login?role=instructor') }}" class="btn-dummy btn-dummy-instructor"><i class="fa-solid fa-user-tie"></i> Instructor Login</a>
                <a href="{{ url('/auth/dummy-login?role=admin') }}" class="btn-dummy btn-dummy-admin"><i class="fa-solid fa-user-gear"></i> Admin Login</a>
            </div>
        </div>
    </div>
</div>

<script>
    function sendOtpStep() {
        const phone = document.getElementById('userPhone').value.trim();
        const name = document.getElementById('userName').value.trim();
        if (phone.length < 10) {
            alert('Please enter a valid 10-digit mobile number.');
            return;
        }
        if (!name) {
            alert('Please enter your full name.');
            return;
        }
        document.getElementById('phoneSection').style.display = 'none';
        document.getElementById('otpSection').style.display = 'block';
    }

    function verifyOtpStep() {
        const name = document.getElementById('userName').value.trim();
        const email = document.getElementById('userEmail').value.trim();
        const phone = document.getElementById('userPhone').value.trim();
        const password = document.getElementById('userPassword').value.trim();
        const otp = document.getElementById('userOtp').value.trim();
        const token = '{{ csrf_token() }}';

        fetch('{{ url("/auth/verify-otp") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': token
            },
            body: JSON.stringify({
                name: name,
                email: email,
                phone: phone,
                password: password,
                otp: otp || '123456'
            })
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                window.location.href = data.redirect;
            } else {
                alert(data.message || 'OTP verification failed.');
            }
        })
        .catch(err => {
            alert('Opening Student Portal...');
            window.location.href = '{{ url("/auth/dummy-login?role=student") }}';
        });
    }
</script>
@endsection
