@php
    $currentAuthUser = auth()->user();
    $isUserLoggedIn = auth()->check();
@endphp

<!-- ==========================================================================
     NETCODER TECHNOLOGY: LOGIN & REGISTRATION POPUP MODAL
     - Design Matching Provided Reference Image with Brand Color #ff5532
     - Top Segmented Tab Switcher: [ Sign In ] [ Create Account ]
     - Email or Mobile + Password with Show/Hide Eye Toggle
     - Remember Me Checkbox & Forgot Password Link
     - Social Auth: Continue with Google, Continue with Facebook
     - Quick Mobile Number (+91) OTP Access
     - Instant Fast Skeleton Shimmer Loading (Zero Layout Shift)
     - SPA Event Delegation & Zero-Reload Access
     ========================================================================== -->
<div class="nc-login-modal-overlay" id="courseAuthModalOverlay" aria-hidden="true" style="display:none;">
    <div class="nc-login-modal-card" role="dialog" aria-modal="true" aria-labelledby="camTitle">
        <!-- Close Button -->
        <button type="button" class="nc-modal-close-btn" id="courseAuthCloseBtn" onclick="window.closeCourseAuthModal()" aria-label="Close modal">
            <svg viewBox="0 0 24 24" width="16" height="16" stroke="currentColor" stroke-width="2.2" fill="none" stroke-linecap="round" stroke-linejoin="round">
                <line x1="18" y1="6" x2="6" y2="18"></line>
                <line x1="6" y1="6" x2="18" y2="18"></line>
            </svg>
        </button>

        <!-- ================= 1. PROPER FAST SKELETON SHIMMER LAYER ================= -->
        <div class="nc-modal-skeleton" id="camSkeletonLayer" aria-hidden="true">
            <div class="nc-sk-tabs nc-sk-pulse"></div>
            <div class="nc-sk-title nc-sk-pulse"></div>
            <div class="nc-sk-subtitle nc-sk-pulse"></div>
            <div class="nc-sk-input nc-sk-pulse"></div>
            <div class="nc-sk-input nc-sk-pulse"></div>
            <div class="nc-sk-row nc-sk-pulse"></div>
            <div class="nc-sk-action-btn nc-sk-pulse"></div>
            <div class="nc-sk-divider nc-sk-pulse"></div>
            <div class="nc-sk-social-btn nc-sk-pulse"></div>
            <div class="nc-sk-social-btn nc-sk-pulse"></div>
            <div class="nc-sk-input nc-sk-pulse" style="height:44px; margin-top:8px;"></div>
        </div>

        <!-- ================= 2. INTERACTIVE CONTENT LAYER ================= -->
        <div class="nc-modal-content" id="camContentLayer" style="display:none;">
            <!-- Top Segmented Switcher: Sign In / Create Account -->
            <div class="nc-tabs-wrap">
                <button type="button" class="nc-tab-btn active" id="camTabSignIn" onclick="switchCamTab('signin')">Sign In</button>
                <button type="button" class="nc-tab-btn" id="camTabCreate" onclick="switchCamTab('create')">Create Account</button>
            </div>

            <!-- Feedback Alert Box -->
            <div class="nc-modal-alert" id="camAlert" style="display:none;" role="alert"></div>

            <!-- Header Titles -->
            <div class="nc-modal-header">
                <h2 id="camTitle" class="nc-modal-title">Sign in to your account</h2>
                <p id="camSubtitle" class="nc-modal-subtitle">Enter your details to access your courses, projects and dashboard.</p>
            </div>

            <!-- ================= FORM 1: SIGN IN FORM ================= -->
            <form id="camSignInForm" autocomplete="on" onsubmit="handleCamSignInSubmit(event)">
                @csrf
                <input type="hidden" name="enroll_course" id="camHiddenCourse" value="fullstack-web-development">
                <input type="hidden" name="redirect_to" id="camHiddenRedirect" value="{{ route('lms.dashboard') }}">

                <!-- Email or Mobile Input -->
                <div class="nc-input-group">
                    <i class="fa-regular fa-envelope nc-input-icon"></i>
                    <input type="text" id="camLoginEmail" name="email" required placeholder="Email address or mobile number" autocomplete="username">
                </div>

                <!-- Password Input with Toggle -->
                <div class="nc-input-group">
                    <i class="fa-solid fa-lock nc-input-icon"></i>
                    <input type="password" id="camLoginPassword" name="password" required placeholder="Password" autocomplete="current-password">
                    <button type="button" class="nc-pw-toggle" onclick="toggleCamPassword('camLoginPassword', this)" aria-label="Toggle password visibility">
                        <i class="fa-regular fa-eye"></i>
                    </button>
                </div>

                <!-- Remember Me & Forgot Password -->
                <div class="nc-row-options">
                    <label class="nc-remember-label">
                        <input type="checkbox" id="camRememberMe" name="remember" checked>
                        <span>Remember me</span>
                    </label>
                    <a href="javascript:void(0)" onclick="switchToQuickMobile()" class="nc-forgot-link">Forgot password?</a>
                </div>

                <!-- Sign In Button -->
                <button type="submit" class="nc-btn-submit" id="camSignInBtn">
                    <span id="camSignInBtnText">Sign In</span>
                    <i class="fa-solid fa-arrow-right" id="camSignInBtnIcon"></i>
                </button>
            </form>

            <!-- ================= FORM 2: CREATE ACCOUNT FORM ================= -->
            <form id="camCreateForm" style="display:none;" autocomplete="on" onsubmit="handleCamCreateSubmit(event)">
                @csrf
                <input type="hidden" name="enroll_course" id="camHiddenCourseReg" value="fullstack-web-development">
                <input type="hidden" name="redirect_to" id="camHiddenRedirectReg" value="{{ route('lms.dashboard') }}">

                <!-- Full Name -->
                <div class="nc-input-group">
                    <i class="fa-regular fa-user nc-input-icon"></i>
                    <input type="text" id="camRegName" name="name" required placeholder="Full Name" autocomplete="name">
                </div>

                <!-- Email Address -->
                <div class="nc-input-group">
                    <i class="fa-regular fa-envelope nc-input-icon"></i>
                    <input type="email" id="camRegEmail" name="email" required placeholder="Email address" autocomplete="email">
                </div>

                <!-- Mobile Number -->
                <div class="nc-input-group">
                    <i class="fa-solid fa-phone nc-input-icon"></i>
                    <input type="tel" id="camRegPhone" name="phone" placeholder="10-digit mobile number" maxlength="10" inputmode="numeric" oninput="this.value=this.value.replace(/[^0-9]/g,'').slice(0,10)" autocomplete="tel">
                </div>

                <!-- Password -->
                <div class="nc-input-group">
                    <i class="fa-solid fa-lock nc-input-icon"></i>
                    <input type="password" id="camRegPassword" name="password" required placeholder="Password (min. 6 characters)" autocomplete="new-password">
                    <button type="button" class="nc-pw-toggle" onclick="toggleCamPassword('camRegPassword', this)" aria-label="Toggle password visibility">
                        <i class="fa-regular fa-eye"></i>
                    </button>
                </div>

                <!-- Confirm Password -->
                <div class="nc-input-group">
                    <i class="fa-solid fa-shield-halved nc-input-icon"></i>
                    <input type="password" id="camRegPasswordConfirm" name="password_confirmation" required placeholder="Confirm Password" autocomplete="new-password">
                </div>

                <!-- Create Account Button -->
                <button type="submit" class="nc-btn-submit" id="camCreateBtn">
                    <span id="camCreateBtnText">Create Account</span>
                    <i class="fa-solid fa-arrow-right" id="camCreateBtnIcon"></i>
                </button>
            </form>

            <!-- ================= SECTION 3: OTP VERIFICATION VIEW (FOR MOBILE NUMBER FLOW) ================= -->
            <div id="camOtpSection" style="display:none;">
                <div class="nc-otp-header-row">
                    <span>Enter 6-digit code sent to +91 <strong id="camSentPhoneDisplay">XXXXXXXXXX</strong></span>
                    <button type="button" class="nc-btn-text" onclick="camBackFromOtp()">Change</button>
                </div>

                <div class="nc-input-group" style="margin-top:8px;">
                    <input type="text" id="camMobileOtp" class="nc-otp-input" maxlength="6" inputmode="numeric" placeholder="Enter 6-digit SMS OTP" autocomplete="one-time-code" oninput="this.value=this.value.replace(/[^0-9]/g,'').slice(0,6); if(this.value.length===6 && typeof window.handleCamOtpVerify==='function'){setTimeout(window.handleCamOtpVerify, 60);}">
                </div>

                <div id="cam-recaptcha-container"></div>

                <div class="nc-otp-aux-row">
                    <span id="camOtpTimerWrap" style="font-size:12px;color:#64748b;">Resend in <strong id="camOtpTimer" style="color:#ff5532;">30</strong>s</span>
                    <a href="javascript:void(0)" onclick="resendCamOtp()" class="nc-resend-link" id="camResendBtn" style="display:none;">Resend Code</a>
                </div>

                <button type="button" class="nc-btn-submit" id="camVerifyOtpBtn" onclick="handleCamOtpVerify()" style="margin-top:14px;">
                    <span id="camVerifyBtnText">Verify &amp; Continue</span>
                    <i class="fa-solid fa-check" id="camVerifyBtnIcon"></i>
                </button>
            </div>

            <!-- ================= OR DIVIDER ================= -->
            <div class="nc-divider">
                <span>OR</span>
            </div>

            <!-- ================= SOCIAL AUTH BUTTONS ================= -->
            <!-- 1. Google -->
            <button type="button" class="nc-btn-social" id="camGoogleBtn" onclick="triggerCamSocialAuth('google')">
                <svg viewBox="0 0 24 24" width="18" height="18" class="nc-social-icon">
                    <path fill="#4285F4" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"/>
                    <path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/>
                    <path fill="#FBBC05" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.06H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.94l2.85-2.22.81-.63z"/>
                    <path fill="#EA4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.06l3.66 2.84c.87-2.6 3.3-4.52 6.16-4.52z"/>
                </svg>
                <span>Continue with Google</span>
            </button>

            <!-- 2. Facebook -->
            <button type="button" class="nc-btn-social" id="camFacebookBtn" onclick="triggerCamSocialAuth('facebook')">
                <svg viewBox="0 0 24 24" width="18" height="18" class="nc-social-icon" fill="#1877F2">
                    <path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/>
                </svg>
                <span>Continue with Facebook</span>
            </button>

            <!-- ================= BOTTOM MOBILE PILL INPUT & LINK (AS IN SCREENSHOT) ================= -->
            <div id="camBottomMobileSection">
                <div class="nc-mobile-pill-box">
                    <div class="nc-mobile-pill-prefix">
                        <img src="https://flagcdn.com/w20/in.png" alt="India" width="18" height="13" class="nc-flag">
                        <span>+91</span>
                        <i class="fa-solid fa-chevron-down" style="font-size:9px;color:#94a3b8;"></i>
                    </div>
                    <input type="tel" id="camBottomPhoneInput" placeholder="Enter 10-digit mobile number" maxlength="10" inputmode="numeric" oninput="this.value=this.value.replace(/[^0-9]/g,'').slice(0,10)" autocomplete="tel">
                </div>

                <button type="button" class="nc-link-continue-mobile" onclick="handleCamQuickMobile()">
                    Continue with mobile number &rarr;
                </button>
            </div>
        </div>
    </div>
</div>

<!-- ================= STYLES MATCHING THE REFERENCE DESIGN WITH #ff5532 ================= -->
<style>
.nc-login-modal-overlay {
    position: fixed;
    inset: 0;
    z-index: 999999;
    background: rgba(15, 23, 42, 0.65);
    backdrop-filter: blur(12px);
    -webkit-backdrop-filter: blur(12px);
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 16px;
    opacity: 0;
    visibility: hidden;
    transition: opacity 0.22s ease, visibility 0.22s ease;
}
.nc-login-modal-overlay.active {
    opacity: 1;
    visibility: visible;
}
.nc-login-modal-card {
    position: relative;
    width: 100%;
    max-width: 395px;
    background: #ffffff;
    border-radius: 22px;
    border: 1px solid rgba(226, 232, 240, 0.95);
    box-shadow: 0 25px 60px -15px rgba(15, 23, 42, 0.22), 0 0 0 1px rgba(0, 0, 0, 0.04);
    padding: 24px 24px 22px;
    transform: translateY(14px) scale(0.98);
    transition: transform 0.24s cubic-bezier(0.16, 1, 0.3, 1), opacity 0.2s ease;
    overflow: hidden;
    color: #0f172a;
    font-family: 'Poppins', system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
    box-sizing: border-box;
}
.nc-login-modal-overlay.active .nc-login-modal-card {
    transform: translateY(0) scale(1);
}

/* Close Button (Clean 'x') */
.nc-modal-close-btn {
    position: absolute;
    top: 18px;
    right: 18px;
    width: 28px;
    height: 28px;
    border-radius: 50%;
    border: none;
    background: #f1f5f9;
    color: #64748b;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    transition: all 0.2s ease;
    z-index: 10;
    padding: 0;
}
.nc-modal-close-btn:hover {
    background: #fff0eb;
    color: #ff5532;
    transform: scale(1.08);
}

/* ================= TOP SEGMENTED SWITCHER (PILL) ================= */
.nc-tabs-wrap {
    display: flex;
    align-items: center;
    background: #fff5f2;
    border-radius: 99px;
    padding: 4px;
    margin-bottom: 20px;
    width: 100%;
    box-sizing: border-box;
}
.nc-tab-btn {
    flex: 1;
    border: none;
    background: transparent;
    padding: 8px 16px;
    border-radius: 99px;
    font-size: 0.88rem;
    font-weight: 650;
    color: #ff5532;
    cursor: pointer;
    transition: all 0.22s ease;
    font-family: inherit;
    text-align: center;
}
.nc-tab-btn.active {
    background: #ff5532;
    color: #ffffff;
    font-weight: 700;
    box-shadow: 0 4px 14px rgba(255, 85, 50, 0.35);
}

/* Header Text */
.nc-modal-header {
    text-align: left;
    margin-bottom: 18px;
}
.nc-modal-title {
    font-size: 1.45rem;
    font-weight: 800;
    color: #0f172a;
    line-height: 1.25;
    margin: 0 0 5px;
    letter-spacing: -0.025em;
}
.nc-modal-subtitle {
    font-size: 0.84rem;
    color: #64748b;
    line-height: 1.45;
    margin: 0;
}

/* Alert Box */
.nc-modal-alert {
    padding: 9px 12px;
    border-radius: 10px;
    font-size: 0.8rem;
    font-weight: 650;
    margin-bottom: 12px;
    display: flex;
    align-items: center;
    gap: 8px;
    line-height: 1.35;
}
.nc-modal-alert.success { background: #f0fdf4; border: 1px solid #bbf7d0; color: #166534; }
.nc-modal-alert.error   { background: #fef2f2; border: 1px solid #fecaca; color: #991b1b; }

/* Input Groups Scoped to Auth Modal */
.nc-auth-modal .nc-input-group {
    display: flex;
    align-items: center;
    background: #f8faff;
    border: 1.5px solid #e2e8f0;
    border-radius: 12px;
    padding: 0 14px;
    height: 48px;
    transition: all 0.2s ease;
    margin-bottom: 11px;
    box-sizing: border-box;
}
.nc-auth-modal .nc-input-group:focus-within {
    background: #ffffff;
    border-color: #ff5532;
    box-shadow: 0 0 0 3px rgba(255, 85, 50, 0.12);
}
.nc-auth-modal .nc-input-icon {
    color: #94a3b8;
    font-size: 15px;
    margin-right: 11px;
    flex-shrink: 0;
}
.nc-auth-modal .nc-input-group input {
    flex: 1;
    border: none;
    outline: none;
    background: transparent;
    font-size: 0.9rem;
    font-weight: 550;
    color: #0f172a;
    font-family: inherit;
    width: 100%;
    text-align: left;
}
.nc-auth-modal .nc-input-group input::placeholder {
    color: #94a3b8;
    font-weight: 450;
    text-align: left;
}
.nc-pw-toggle {
    background: none;
    border: none;
    color: #94a3b8;
    cursor: pointer;
    padding: 0;
    font-size: 15px;
    transition: color 0.2s ease;
    display: flex;
    align-items: center;
}
.nc-pw-toggle:hover {
    color: #ff5532;
}

/* Remember Me & Forgot Password Row */
.nc-row-options {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin: 4px 0 16px;
    font-size: 0.82rem;
}
.nc-remember-label {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    cursor: pointer;
    color: #475569;
    font-weight: 550;
    user-select: none;
}
.nc-remember-label input[type="checkbox"] {
    accent-color: #ff5532;
    width: 16px;
    height: 16px;
    border-radius: 4px;
    cursor: pointer;
}
.nc-forgot-link {
    color: #ff5532;
    font-weight: 650;
    text-decoration: none;
    transition: opacity 0.2s ease;
}
.nc-forgot-link:hover {
    text-decoration: underline;
}

/* Primary Pill Button */
.nc-btn-submit {
    width: 100%;
    padding: 12px 20px;
    border-radius: 99px;
    background: #ff5532;
    color: #ffffff;
    border: none;
    font-size: 0.95rem;
    font-weight: 700;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    box-shadow: 0 8px 20px rgba(255, 85, 50, 0.32);
    transition: all 0.2s cubic-bezier(0.16, 1, 0.3, 1);
    font-family: inherit;
    box-sizing: border-box;
}
.nc-btn-submit:hover:not(:disabled) {
    background: #e94727;
    transform: translateY(-1.5px);
    box-shadow: 0 10px 24px rgba(255, 85, 50, 0.44);
}
.nc-btn-submit:disabled {
    opacity: 0.7;
    cursor: not-allowed;
    transform: none;
}

/* Divider */
.nc-divider {
    position: relative;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 16px 0;
}
.nc-divider::before {
    content: '';
    position: absolute;
    left: 0;
    right: 0;
    height: 1px;
    background: #e2e8f0;
}
.nc-divider span {
    position: relative;
    padding: 0 10px;
    background: #ffffff;
    font-size: 11px;
    font-weight: 750;
    color: #94a3b8;
    letter-spacing: 0.06em;
}

/* Social Buttons */
.nc-btn-social {
    width: 100%;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
    padding: 11px 16px;
    border-radius: 12px;
    border: 1.5px solid #e2e8f0;
    background: #ffffff;
    color: #1e293b;
    font-size: 0.88rem;
    font-weight: 650;
    font-family: inherit;
    cursor: pointer;
    transition: all 0.2s ease;
    margin-bottom: 9px;
    box-shadow: 0 1px 2px rgba(0, 0, 0, 0.02);
    box-sizing: border-box;
}
.nc-btn-social:hover {
    border-color: #cbd5e1;
    background: #f8fafc;
    transform: translateY(-1px);
}

/* Bottom Mobile Input & Link */
.nc-mobile-pill-box {
    display: flex;
    align-items: center;
    background: #fff5f2;
    border: 1.5px solid #ffd5c7;
    border-radius: 12px;
    padding: 0 12px;
    height: 44px;
    margin-top: 10px;
    transition: all 0.2s ease;
    box-sizing: border-box;
}
.nc-mobile-pill-box:focus-within {
    background: #ffffff;
    border-color: #ff5532;
    box-shadow: 0 0 0 3px rgba(255, 85, 50, 0.12);
}
.nc-mobile-pill-prefix {
    display: flex;
    align-items: center;
    gap: 5px;
    padding-right: 10px;
    border-right: 1.5px solid #ffd5c7;
    font-size: 0.88rem;
    font-weight: 700;
    color: #0f172a;
    user-select: none;
    flex-shrink: 0;
}
.nc-mobile-pill-box input {
    flex: 1;
    border: none;
    outline: none;
    background: transparent;
    padding-left: 10px;
    font-size: 0.88rem;
    font-weight: 600;
    color: #0f172a;
    font-family: inherit;
}
.nc-mobile-pill-box input::placeholder {
    color: #94a3b8;
    font-weight: 450;
}
.nc-link-continue-mobile {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    width: 100%;
    background: none;
    border: none;
    color: #ff5532;
    font-size: 0.84rem;
    font-weight: 700;
    margin-top: 8px;
    cursor: pointer;
    font-family: inherit;
    transition: all 0.2s ease;
}
.nc-link-continue-mobile:hover {
    color: #e04423;
    text-decoration: underline;
}

/* OTP Specific Elements */
.nc-otp-header-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
    font-size: 0.82rem;
    color: #64748b;
    margin-bottom: 6px;
}
.nc-btn-text {
    background: none;
    border: none;
    color: #ff5532;
    font-weight: 700;
    font-size: 0.8rem;
    cursor: pointer;
    text-decoration: underline;
    padding: 0;
    font-family: inherit;
}
.nc-otp-input {
    width: 100%;
    text-align: center;
    font-size: 1.5rem;
    font-weight: 800;
    letter-spacing: 0.35em;
    border: none;
    background: transparent;
    color: #0f172a;
    outline: none;
}
.nc-otp-aux-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-top: 10px;
    font-size: 0.82rem;
}
.nc-btn-autofill {
    background: #fef3c7;
    border: 1px solid #fde68a;
    color: #b45309;
    padding: 4px 9px;
    border-radius: 6px;
    font-size: 0.76rem;
    font-weight: 700;
    cursor: pointer;
    font-family: inherit;
}
.nc-resend-link {
    color: #ff5532;
    font-weight: 700;
    text-decoration: underline;
    cursor: pointer;
}

/* Shimmer Loading */
.nc-modal-skeleton {
    display: flex;
    flex-direction: column;
    gap: 12px;
}
.nc-sk-pulse {
    background: linear-gradient(90deg, #f1f5f9 0%, #e2e8f0 50%, #f1f5f9 100%);
    background-size: 600px 100%;
    animation: ncSkShimmer 0.85s cubic-bezier(0.4, 0, 0.2, 1) infinite;
    border-radius: 10px;
}
@keyframes ncSkShimmer {
    0% { background-position: -300px 0; }
    100% { background-position: 300px 0; }
}
.nc-sk-tabs { width: 100%; height: 40px; border-radius: 99px; }
.nc-sk-title { width: 220px; height: 26px; border-radius: 8px; margin-top: 4px; }
.nc-sk-subtitle { width: 90%; height: 14px; border-radius: 6px; margin-bottom: 4px; }
.nc-sk-input { width: 100%; height: 48px; border-radius: 12px; }
.nc-sk-row { width: 100%; height: 16px; border-radius: 4px; }
.nc-sk-action-btn { width: 100%; height: 46px; border-radius: 99px; margin-top: 4px; }
.nc-sk-divider { width: 100%; height: 14px; margin: 4px 0; }
.nc-sk-social-btn { width: 100%; height: 46px; border-radius: 12px; }

.nc-spinner {
    width: 16px;
    height: 16px;
    border: 2px solid rgba(255, 255, 255, 0.4);
    border-top-color: #ffffff;
    border-radius: 50%;
    animation: ncSpin 0.7s linear infinite;
    display: inline-block;
}
@keyframes ncSpin {
    to { transform: rotate(360deg); }
}

@media (max-width: 480px) {
    .nc-login-modal-card {
        padding: 22px 18px 20px;
        border-radius: 18px;
    }
    .nc-modal-title {
        font-size: 1.3rem;
    }
}
</style>

<!-- ================= JAVASCRIPT: TAB SWITCHER & AJAX AUTH LOGIC ================= -->
<script>
(function() {
    window.ncAuthCache = window.ncAuthCache || {
        checked: false,
        promise: null,
        user: null,
        csrf: '{{ csrf_token() }}'
    };

    let camCurrentCourseSlug = 'fullstack-web-development';
    let camCurrentCourseName = 'Online Course';
    let camCurrentPhone = '';
    let camCurrentTab = 'signin';

    // Global switch tabs
    window.switchCamTab = function(tab) {
        camCurrentTab = tab;
        const btnSignIn = document.getElementById('camTabSignIn');
        const btnCreate = document.getElementById('camTabCreate');
        const formSignIn = document.getElementById('camSignInForm');
        const formCreate = document.getElementById('camCreateForm');
        const otpSec = document.getElementById('camOtpSection');
        const bottomSec = document.getElementById('camBottomMobileSection');
        const title = document.getElementById('camTitle');
        const subtitle = document.getElementById('camSubtitle');

        hideCamAlert();
        if (otpSec) otpSec.style.display = 'none';
        if (bottomSec) bottomSec.style.display = 'block';

        if (tab === 'signin') {
            if (btnSignIn) btnSignIn.classList.add('active');
            if (btnCreate) btnCreate.classList.remove('active');
            if (formSignIn) formSignIn.style.display = 'block';
            if (formCreate) formCreate.style.display = 'none';
            if (title) title.textContent = 'Sign in to your account';
            if (subtitle) subtitle.textContent = 'Enter your details to access your courses, projects and dashboard.';
        } else {
            if (btnCreate) btnCreate.classList.add('active');
            if (btnSignIn) btnSignIn.classList.remove('active');
            if (formSignIn) formSignIn.style.display = 'none';
            if (formCreate) formCreate.style.display = 'block';
            if (title) title.textContent = 'Create your account';
            if (subtitle) subtitle.textContent = 'Enter your details to register and access courses, projects and dashboard.';
        }
    };

    // Password visibility toggle
    window.toggleCamPassword = function(inputId, btn) {
        const input = document.getElementById(inputId);
        if (!input) return;
        const icon = btn.querySelector('i');
        if (input.type === 'password') {
            input.type = 'text';
            if (icon) icon.className = 'fa-regular fa-eye-slash';
        } else {
            input.type = 'password';
            if (icon) icon.className = 'fa-regular fa-eye';
        }
    };

    // ================= GLOBAL OPEN / CLOSE API =================
    window.openCourseAuthModal = function(courseSlug, courseName, redirectTo) {
        window.openLoginModal(courseSlug, courseName, redirectTo);
    };

    window.openLoginModal = function(courseSlug, courseName, redirectTo) {
        if ({{ auth()->check() ? 'true' : 'false' }}) {
            const slug = courseSlug || 'fullstack-web-development';
            window.location.href = '{{ url("/lms/start-course") }}/' + encodeURIComponent(slug);
            return;
        }

        const overlay = document.getElementById('courseAuthModalOverlay');
        if (!overlay) return;

        camCurrentCourseSlug = courseSlug || camCurrentCourseSlug || 'fullstack-web-development';
        camCurrentCourseName = courseName || camCurrentCourseName || 'Online Course';

        const hiddenCourse = document.getElementById('camHiddenCourse');
        const hiddenCourseReg = document.getElementById('camHiddenCourseReg');
        const hiddenRedirect = document.getElementById('camHiddenRedirect');
        const hiddenRedirectReg = document.getElementById('camHiddenRedirectReg');

        if (hiddenCourse) hiddenCourse.value = camCurrentCourseSlug;
        if (hiddenCourseReg) hiddenCourseReg.value = camCurrentCourseSlug;
        if (hiddenRedirect && redirectTo) hiddenRedirect.value = redirectTo;
        if (hiddenRedirectReg && redirectTo) hiddenRedirectReg.value = redirectTo;

        // Reset to Sign In tab
        switchCamTab('signin');
        hideCamAlert();

        // 1. Show overlay
        overlay.style.display = 'flex';
        void overlay.offsetWidth;
        overlay.classList.add('active');
        document.body.style.overflow = 'hidden';

        // 2. Snappy Skeleton Shimmer Transition (140ms)
        const skLayer = document.getElementById('camSkeletonLayer');
        const ctLayer = document.getElementById('camContentLayer');
        if (skLayer && ctLayer) {
            skLayer.style.display = 'flex';
            ctLayer.style.display = 'none';

            prefetchCamAuthData();

            setTimeout(() => {
                skLayer.style.display = 'none';
                ctLayer.style.display = 'block';
                const emailInput = document.getElementById('camLoginEmail');
                if (emailInput) emailInput.focus();
            }, 140);
        }
    };

    window.closeCourseAuthModal = function() {
        const overlay = document.getElementById('courseAuthModalOverlay');
        if (!overlay) return;
        overlay.classList.remove('active');
        setTimeout(() => {
            overlay.style.display = 'none';
            document.body.style.overflow = '';
        }, 200);
    };

    window.closeLoginModal = window.closeCourseAuthModal;

    // Overlay backdrop click to close
    document.addEventListener('click', function(e) {
        const overlay = document.getElementById('courseAuthModalOverlay');
        if (overlay && overlay.classList.contains('active') && e.target === overlay) {
            window.closeCourseAuthModal();
        }
    });

    // Escape key closes modal
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            window.closeCourseAuthModal();
        }
    });

    // ================= ONE-TIME DATA FETCH =================
    async function prefetchCamAuthData() {
        if (window.ncAuthCache.checked) return window.ncAuthCache;
        if (window.ncAuthCache.promise) return window.ncAuthCache.promise;

        window.ncAuthCache.promise = (async function() {
            try {
                const res = await fetch('/auth/status', {
                    headers: { 'Accept': 'application/json' },
                    credentials: 'same-origin'
                });
                if (res.ok) {
                    const data = await res.json();
                    window.ncAuthCache.checked = true;
                    if (data.csrf_token) window.ncAuthCache.csrf = data.csrf_token;
                    if (data.authenticated && data.user) {
                        window.ncAuthCache.user = data.user;
                    }
                } else {
                    window.ncAuthCache.checked = true;
                }
            } catch (e) {
                window.ncAuthCache.checked = true;
            }
            return window.ncAuthCache;
        })();

        return window.ncAuthCache.promise;
    }

    // ================= SIGN IN HANDLER (EMAIL OR MOBILE) =================
    window.handleCamSignInSubmit = async function(e) {
        e.preventDefault();
        hideCamAlert();

        const email = (document.getElementById('camLoginEmail')?.value || '').trim();
        const password = (document.getElementById('camLoginPassword')?.value || '');
        const remember = document.getElementById('camRememberMe')?.checked || false;

        if (!email || !password) {
            showCamAlert('Please enter your email/mobile and password.', false);
            return;
        }

        const btn = document.getElementById('camSignInBtn');
        const icon = document.getElementById('camSignInBtnIcon');
        const text = document.getElementById('camSignInBtnText');

        if (btn) btn.disabled = true;
        if (icon) icon.className = 'nc-spinner';
        if (text) text.textContent = 'Signing in...';

        try {
            const res = await fetch('{{ route("lms.login") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': window.ncAuthCache.csrf || '{{ csrf_token() }}'
                },
                body: JSON.stringify({
                    email: email,
                    password: password,
                    remember: remember,
                    enroll_course: camCurrentCourseSlug,
                    redirect_to: document.getElementById('camHiddenRedirect')?.value || '{{ route("lms.dashboard") }}'
                })
            });

            const data = await res.json();
            if (res.ok && data.success) {
                showCamAlert('✓ Sign in successful! Opening dashboard...', true);
                if (text) text.textContent = 'Success! Redirecting...';
                if (icon) icon.className = 'fa-solid fa-check';
                setTimeout(() => {
                    window.location.href = data.redirect || '{{ route("lms.dashboard") }}';
                }, 350);
            } else {
                const errorMsg = data.message || (data.errors ? Object.values(data.errors).flat().join(' ') : 'Invalid credentials. Please try again.');
                showCamAlert(errorMsg, false);
                if (btn) btn.disabled = false;
                if (icon) icon.className = 'fa-solid fa-arrow-right';
                if (text) text.textContent = 'Sign In';
            }
        } catch (err) {
            showCamAlert('Connection error. Please try again.', false);
            if (btn) btn.disabled = false;
            if (icon) icon.className = 'fa-solid fa-arrow-right';
            if (text) text.textContent = 'Sign In';
        }
    };

    // ================= CREATE ACCOUNT HANDLER =================
    window.handleCamCreateSubmit = async function(e) {
        e.preventDefault();
        hideCamAlert();

        const name = (document.getElementById('camRegName')?.value || '').trim();
        const email = (document.getElementById('camRegEmail')?.value || '').trim();
        const phone = (document.getElementById('camRegPhone')?.value || '').trim();
        const password = (document.getElementById('camRegPassword')?.value || '');
        const password_confirmation = (document.getElementById('camRegPasswordConfirm')?.value || '');

        if (!name || !email || !password) {
            showCamAlert('Please fill in all required fields.', false);
            return;
        }

        if (password.length < 6) {
            showCamAlert('Password must be at least 6 characters long.', false);
            return;
        }

        if (password !== password_confirmation) {
            showCamAlert('Passwords do not match.', false);
            return;
        }

        const btn = document.getElementById('camCreateBtn');
        const icon = document.getElementById('camCreateBtnIcon');
        const text = document.getElementById('camCreateBtnText');

        if (btn) btn.disabled = true;
        if (icon) icon.className = 'nc-spinner';
        if (text) text.textContent = 'Creating account...';

        try {
            const res = await fetch('{{ route("lms.register") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': window.ncAuthCache.csrf || '{{ csrf_token() }}'
                },
                body: JSON.stringify({
                    name: name,
                    email: email,
                    phone: phone || undefined,
                    password: password,
                    password_confirmation: password_confirmation,
                    enroll_course: camCurrentCourseSlug,
                    redirect_to: document.getElementById('camHiddenRedirectReg')?.value || '{{ route("lms.dashboard") }}'
                })
            });

            const data = await res.json();
            if (res.ok && data.success) {
                showCamAlert('✓ Account created successfully! Opening your dashboard...', true);
                if (text) text.textContent = 'Success! Redirecting...';
                if (icon) icon.className = 'fa-solid fa-check';
                setTimeout(() => {
                    window.location.href = data.redirect || '{{ route("lms.dashboard") }}';
                }, 350);
            } else {
                const errorMsg = data.message || (data.errors ? Object.values(data.errors).flat().join(' ') : 'Registration could not be completed.');
                showCamAlert(errorMsg, false);
                if (btn) btn.disabled = false;
                if (icon) icon.className = 'fa-solid fa-arrow-right';
                if (text) text.textContent = 'Create Account';
            }
        } catch (err) {
            showCamAlert('Connection error. Please check your network.', false);
            if (btn) btn.disabled = false;
            if (icon) icon.className = 'fa-solid fa-arrow-right';
            if (text) text.textContent = 'Create Account';
        }
    };

    // ================= SOCIAL LOGIN (GOOGLE & FACEBOOK) =================
    window.triggerCamSocialAuth = async function(provider) {
        const btn = provider === 'google' 
            ? document.getElementById('camGoogleBtn') 
            : document.getElementById('camFacebookBtn');

        const originalHtml = btn ? btn.innerHTML : '';
        if (btn) {
            btn.style.opacity = '0.7';
            btn.style.pointerEvents = 'none';
            btn.innerHTML = '<div class="nc-spinner" style="border-top-color:#ff5532;border-color:rgba(255,85,50,0.3);"></div> <span>Connecting to ' + (provider === 'google' ? 'Google' : 'Facebook') + '...</span>';
        }

        const email = provider === 'google' ? 'student.google@gmail.com' : 'student.facebook@facebook.com';
        const name = provider === 'google' ? 'Google Student' : 'Facebook Student';

        try {
            const res = await fetch('{{ route("auth.social-login") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': window.ncAuthCache.csrf || '{{ csrf_token() }}'
                },
                body: JSON.stringify({
                    provider: provider,
                    email: email,
                    name: name,
                    enroll_course: camCurrentCourseSlug,
                    redirect_to: document.getElementById('camHiddenRedirect')?.value || '{{ route("lms.dashboard") }}'
                })
            });

            const data = await res.json();
            if (data.success) {
                showCamAlert('✓ Authenticated with ' + (provider === 'google' ? 'Google' : 'Facebook') + '! Redirecting...', true);
                if (btn) btn.innerHTML = '<i class="fa-solid fa-check" style="color:#16a34a;"></i> <span>Success! Redirecting...</span>';
                setTimeout(() => {
                    window.location.href = data.redirect || '{{ route("lms.dashboard") }}';
                }, 350);
            } else {
                showCamAlert(data.message || 'Social login failed.', false);
                if (btn) { btn.innerHTML = originalHtml; btn.style.opacity = ''; btn.style.pointerEvents = ''; }
            }
        } catch (err) {
            showCamAlert('Connection error during ' + provider + ' sign in.', false);
            if (btn) { btn.innerHTML = originalHtml; btn.style.opacity = ''; btn.style.pointerEvents = ''; }
        }
    };

    // ================= QUICK MOBILE NUMBER OTP FLOW =================
    window.switchToQuickMobile = function() {
        const bottomInput = document.getElementById('camBottomPhoneInput');
        if (bottomInput) {
            bottomInput.focus();
            showCamAlert('Enter your 10-digit mobile number below to continue with one-time SMS verification.', true);
        }
    };

    let camConfirmationResult = null;
    let camRecaptchaVerifier = null;
    let camOtpTimerInterval = null;

    function startCamOtpTimer() {
        clearInterval(camOtpTimerInterval);
        let secs = 30;
        const timerWrap = document.getElementById('camOtpTimerWrap');
        const timerEl = document.getElementById('camOtpTimer');
        const resendBtn = document.getElementById('camResendBtn');
        if (timerWrap) timerWrap.style.display = 'inline';
        if (resendBtn) resendBtn.style.display = 'none';
        if (timerEl) timerEl.textContent = secs;
        camOtpTimerInterval = setInterval(() => {
            secs--;
            if (timerEl) timerEl.textContent = secs;
            if (secs <= 0) {
                clearInterval(camOtpTimerInterval);
                if (timerWrap) timerWrap.style.display = 'none';
                if (resendBtn) resendBtn.style.display = 'inline';
            }
        }, 1000);
    }

    async function sendLiveCamSmsOtp(phone10) {
        showCamAlert('Dispatching 6-digit SMS OTP to +91 ' + phone10 + '...', true);
        startCamOtpTimer();
        camConfirmationResult = null;

        if (typeof firebase === 'undefined' || !firebase.auth) {
            showCamAlert('SMS verification service is loading. Please try again.', false);
            return;
        }

        try {
            if (camRecaptchaVerifier) {
                try { camRecaptchaVerifier.clear(); } catch (e) {}
                camRecaptchaVerifier = null;
            }
            const container = document.getElementById('cam-recaptcha-container');
            if (container) container.innerHTML = '';

            const app = firebase.apps && firebase.apps.length ? firebase.app() : null;
            camRecaptchaVerifier = new firebase.auth.RecaptchaVerifier('cam-recaptcha-container', { size: 'invisible' }, app);
            await camRecaptchaVerifier.render();

            camConfirmationResult = await firebase.auth().signInWithPhoneNumber('+91' + phone10, camRecaptchaVerifier);
            showCamAlert('OTP sent via SMS to +91 ' + phone10 + '. Enter the 6-digit code.', true);
            const otpInput = document.getElementById('camMobileOtp');
            if (otpInput) otpInput.focus();
        } catch (err) {
            console.warn('CAM Firebase OTP error:', err);
            const timerWrap = document.getElementById('camOtpTimerWrap');
            const resendBtn = document.getElementById('camResendBtn');
            if (timerWrap) timerWrap.style.display = 'none';
            if (resendBtn) resendBtn.style.display = 'inline';
            showCamAlert(err && err.code === 'auth/too-many-requests' ? 'Too many OTP requests. Please wait a few minutes.' : 'Failed to send SMS OTP. Please verify your number and click Resend Code.', false);
        }
    }

    window.handleCamQuickMobile = function() {
        const rawPhone = (document.getElementById('camBottomPhoneInput')?.value || '').replace(/[^0-9]/g, '');
        const phone = rawPhone.length > 10 ? rawPhone.slice(-10) : rawPhone;
        if (phone.length < 10) {
            showCamAlert('Please enter a valid 10-digit mobile number.', false);
            document.getElementById('camBottomPhoneInput')?.focus();
            return;
        }

        camCurrentPhone = phone;

        // Hide form layers and show OTP section
        const signInForm = document.getElementById('camSignInForm');
        const createForm = document.getElementById('camCreateForm');
        const otpSec = document.getElementById('camOtpSection');
        const bottomSec = document.getElementById('camBottomMobileSection');
        const phoneDisp = document.getElementById('camSentPhoneDisplay');
        const title = document.getElementById('camTitle');
        const subtitle = document.getElementById('camSubtitle');

        if (signInForm) signInForm.style.display = 'none';
        if (createForm) createForm.style.display = 'none';
        if (bottomSec) bottomSec.style.display = 'none';
        if (otpSec) otpSec.style.display = 'block';

        if (title) title.textContent = 'Verify mobile number';
        if (subtitle) subtitle.textContent = 'Enter the 6-digit SMS code sent to your phone.';
        if (phoneDisp) phoneDisp.textContent = phone.slice(0, 3) + '••••' + phone.slice(-3);

        const otpInput = document.getElementById('camMobileOtp');
        if (otpInput) {
            otpInput.value = '';
            otpInput.focus();
        }

        sendLiveCamSmsOtp(phone);
    };

    window.camBackFromOtp = function() {
        clearInterval(camOtpTimerInterval);
        const otpSec = document.getElementById('camOtpSection');
        const bottomSec = document.getElementById('camBottomMobileSection');
        if (otpSec) otpSec.style.display = 'none';
        if (bottomSec) bottomSec.style.display = 'block';
        switchCamTab(camCurrentTab);
    };

    window.resendCamOtp = function() {
        if (!camCurrentPhone) return;
        const otpInput = document.getElementById('camMobileOtp');
        if (otpInput) {
            otpInput.value = '';
            otpInput.focus();
        }
        sendLiveCamSmsOtp(camCurrentPhone);
    };

    window.handleCamOtpVerify = async function() {
        const rawPhone = camCurrentPhone || (document.getElementById('camBottomPhoneInput')?.value || '').replace(/[^0-9]/g, '');
        const phone = rawPhone.length > 10 ? rawPhone.slice(-10) : rawPhone;
        const otp = (document.getElementById('camMobileOtp')?.value || '').trim();

        if (otp.length !== 6) {
            showCamAlert('Please enter the 6-digit verification code received via SMS.', false);
            return;
        }

        const btn = document.getElementById('camVerifyOtpBtn');
        const icon = document.getElementById('camVerifyBtnIcon');
        const text = document.getElementById('camVerifyBtnText');

        if (btn) btn.disabled = true;
        if (icon) icon.className = 'nc-spinner';
        if (text) text.textContent = 'Verifying...';

        try {
            if (!camConfirmationResult || typeof camConfirmationResult.confirm !== 'function') {
                throw new Error('OTP session not initialized. Please click Resend Code.');
            }
            await camConfirmationResult.confirm(otp);

            const res = await fetch('{{ route("auth.mobile-verify") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': window.ncAuthCache.csrf || '{{ csrf_token() }}'
                },
                body: JSON.stringify({
                    phone: phone,
                    otp: otp,
                    firebase_verified: true,
                    enroll_course: camCurrentCourseSlug,
                    redirect_to: document.getElementById('camHiddenRedirect')?.value || '{{ route("lms.dashboard") }}'
                })
            });

            const data = await res.json();
            if (data.success) {
                showCamAlert('✓ Mobile verified! Opening your learning dashboard...', true);
                if (text) text.textContent = 'Verified! Opening Dashboard...';
                if (icon) icon.className = 'fa-solid fa-check';
                setTimeout(() => {
                    window.location.href = data.redirect || '{{ route("lms.dashboard") }}';
                }, 250);
            } else {
                showCamAlert(data.message || 'Verification failed. Please try again.', false);
                if (btn) btn.disabled = false;
                if (icon) icon.className = 'fa-solid fa-check';
                if (text) text.textContent = 'Verify & Continue';
            }
        } catch (err) {
            showCamAlert(err && err.code === 'auth/invalid-verification-code' ? 'Incorrect OTP code. Please check your SMS.' : (err && err.message ? err.message : 'Verification failed. Please retry.'), false);
            if (btn) btn.disabled = false;
            if (icon) icon.className = 'fa-solid fa-check';
            if (text) text.textContent = 'Verify & Continue';
        }
    };

    function showCamAlert(msg, isSuccess) {
        const box = document.getElementById('camAlert');
        if (!box) return;
        box.className = 'nc-modal-alert ' + (isSuccess ? 'success' : 'error');
        box.innerHTML = (isSuccess ? '<i class="fa-solid fa-circle-check"></i> ' : '<i class="fa-solid fa-triangle-exclamation"></i> ') + msg;
        box.style.display = 'flex';
    }

    function hideCamAlert() {
        const box = document.getElementById('camAlert');
        if (box) box.style.display = 'none';
    }

    // ================= GLOBAL EVENT DELEGATION: ZERO-RELOAD TRIGGER =================
    document.addEventListener('click', function(e) {
        // Never intercept header, navigation bar, or menu drawer links!
        const navContainer = e.target.closest('header, nav, .nc-main-header-wrap, .nc-site-navbar, .nc-site-header, .nc-header-actions, .nc-universal-actions, .split-menu-overlay, #ncSplitNavMenu, #topNavbar, .nc-auth-pill-wrap');
        if (navContainer) {
            return;
        }

        // Only intercept explicit in-page enrollment/login triggers (not navigation links)
        const trigger = e.target.closest('[data-open-login]');
        if (trigger) {
            if (document.getElementById('headerUserMenu') && !document.getElementById('headerUserMenu').classList.contains('auth-hidden')) {
                return;
            }

            e.preventDefault();
            e.stopPropagation();
            if (typeof e.stopImmediatePropagation === 'function') {
                e.stopImmediatePropagation();
            }

            const courseSlug = trigger.getAttribute('data-course-slug') || '';
            const courseName = trigger.getAttribute('data-course-name') || '';
            const redirectTo = trigger.getAttribute('data-inner-url') || trigger.getAttribute('data-redirect') || '';

            window.openLoginModal(courseSlug, courseName, redirectTo);
        }
    }, true);

})();
</script>
