{{--
  ═══════════════════════════════════════════════════════════════════════════════
  NETCODER SCHOLARSHIP — FIREBASE PHONE OTP MODAL  (Black & White Theme)
  Real SMS via Firebase Phone Auth · Invisible reCAPTCHA (auto-fallback)
  ═══════════════════════════════════════════════════════════════════════════════
--}}

{{-- ── Invisible reCAPTCHA anchor – must exist in DOM before modal opens ─────── --}}
<div id="scholarship-recaptcha-container" style="position:fixed;bottom:4px;left:4px;z-index:999999;"></div>

{{-- ── Modal overlay ──────────────────────────────────────────────────────────── --}}
<div id="scholarshipOtpModal" role="dialog" aria-modal="true" aria-labelledby="schOtpHeading"
     style="display:none;position:fixed;inset:0;z-index:9999999;align-items:center;justify-content:center;padding:16px;">

  {{-- Backdrop --}}
  <div onclick="window.closeScholarshipOtpModal()"
       style="position:absolute;inset:0;background:rgba(0,0,0,0.75);backdrop-filter:blur(8px);-webkit-backdrop-filter:blur(8px);"></div>

  {{-- Card --}}
  <div style="position:relative;width:100%;max-width:440px;background:#fff;border:1.5px solid #000;border-radius:24px;
              padding:34px 28px 28px;box-shadow:0 30px 70px -15px rgba(0,0,0,0.5);text-align:center;z-index:10;
              box-sizing:border-box;font-family:'Poppins',-apple-system,BlinkMacSystemFont,'Segoe UI',sans-serif;">

    {{-- Close --}}
    <button type="button" onclick="window.closeScholarshipOtpModal()" aria-label="Close"
            style="position:absolute;top:14px;right:16px;width:32px;height:32px;background:#f1f5f9;border:1px solid #e2e8f0;
                   border-radius:50%;font-size:20px;line-height:1;color:#000;cursor:pointer;display:flex;align-items:center;
                   justify-content:center;transition:all .2s;"
            onmouseover="this.style.background='#000';this.style.color='#fff';"
            onmouseout="this.style.background='#f1f5f9';this.style.color='#000';">&times;</button>

    {{-- Badge --}}
    <div style="display:inline-flex;align-items:center;gap:6px;padding:5px 14px;background:#000;color:#fff;
                font-size:11px;font-weight:600;letter-spacing:.8px;text-transform:uppercase;border-radius:9999px;margin-bottom:14px;">
      <i class="fa-solid fa-shield-halved"></i>
      <span>Candidate Phone Verification</span>
    </div>

    {{-- Heading --}}
    <h3 id="schOtpHeading"
        style="font-size:22px;font-weight:700;color:#000;letter-spacing:-.02em;margin:0 0 6px;">
      Verify Mobile Number
    </h3>
    <p style="font-size:13px;color:#4b5563;max-width:360px;margin:0 auto 20px;line-height:1.5;">
      A 6-digit OTP has been sent via SMS to
      <strong id="schOtpPhoneDisplay">+91 ----------</strong>
      <button type="button" onclick="window.editScholarshipPhone()"
              style="background:transparent;border:none;color:#000;font-weight:600;font-size:12px;
                     cursor:pointer;text-decoration:underline;margin-left:4px;">
        <i class="fa-solid fa-pen-to-square"></i> Change
      </button>
    </p>

    {{-- Status / success strip --}}
    <div id="schOtpStatus"
         style="display:none;font-size:12px;color:#374151;font-weight:500;
                background:#f8fafc;border:1px solid #e2e8f0;border-radius:10px;
                padding:9px 12px;margin-bottom:14px;text-align:left;line-height:1.5;"></div>

    {{-- Error strip --}}
    <div id="schOtpError"
         style="display:none;font-size:12px;color:#dc2626;background:#fef2f2;border:1px solid #fee2e2;
                padding:9px 12px;border-radius:10px;margin-bottom:14px;font-weight:500;text-align:left;line-height:1.5;"></div>

    {{-- 6-digit segmented input --}}
    <div id="schOtpInputsContainer"
         style="display:grid;grid-template-columns:repeat(6,1fr);gap:8px;margin-bottom:18px;">
      @for ($i = 0; $i < 6; $i++)
      <input type="text" maxlength="1" inputmode="numeric" pattern="[0-9]*"
             class="sch-otp-digit" data-index="{{ $i }}"
             {{ $i === 0 ? 'autocomplete=one-time-code' : '' }}
             style="width:100%;height:54px;border:1.5px solid #d1d5db;background:#f9fafb;border-radius:12px;
                    font-size:24px;font-weight:600;color:#000;text-align:center;font-family:'Poppins',monospace;
                    transition:all .15s;outline:none;padding:0;box-sizing:border-box;">
      @endfor
    </div>

    {{-- Verify button --}}
    <button type="button" id="schVerifyOtpBtn" onclick="window.submitScholarshipOtp()"
            style="width:100%;background:#000;color:#fff;border:none;border-radius:14px;padding:14px 20px;
                   font-size:14px;font-weight:600;cursor:pointer;transition:all .2s;display:flex;align-items:center;
                   justify-content:center;gap:8px;box-shadow:0 4px 14px rgba(0,0,0,.2);font-family:inherit;">
      <span id="schVerifyBtnSpinner" style="display:none;width:16px;height:16px;border:2px solid rgba(255,255,255,.3);
            border-top-color:#fff;border-radius:50%;animation:schSpin .7s linear infinite;flex-shrink:0;"></span>
      <span id="schVerifyBtnText">Verify &amp; Start Assessment &rarr;</span>
    </button>

    {{-- Footer / resend --}}
    <div style="margin-top:18px;font-size:12px;color:#6b7280;">
      <div id="schTimerWrap" style="display:block;">
        Resend code in <strong id="schOtpTimer" style="color:#000;">30</strong>s
      </div>
      <div id="schResendWrap" style="display:none;">
        Didn't receive the SMS?
        <a href="javascript:void(0)" onclick="window.resendScholarshipOtp()"
           style="color:#000;font-weight:700;text-decoration:underline;">Resend OTP</a>
      </div>
    </div>

  </div>{{-- /card --}}
</div>{{-- /modal --}}

<style>
  @keyframes schSpin  { to { transform: rotate(360deg); } }
  @keyframes schFadeIn{ from { opacity:0; } to { opacity:1; } }
  .sch-otp-digit:focus       { border-color:#000 !important; background:#fff !important; box-shadow:0 0 0 3px rgba(0,0,0,.12); }
  .sch-otp-digit.filled      { border-color:#000; background:#fff; }
  .sch-otp-digit.is-verified { border-color:#16a34a !important; background:#f0fdf4 !important; color:#16a34a !important; }
  .sch-otp-digit.is-error    { border-color:#dc2626 !important; background:#fef2f2 !important; }
  #scholarshipOtpModal[style*="flex"] { animation: schFadeIn .2s ease-out; }
  @media(max-width:440px){
    #scholarshipOtpModal > div:last-child { padding:26px 16px; }
    .sch-otp-digit { height:44px !important; font-size:20px !important; border-radius:8px !important; }
  }
</style>

<script>
(function () {
  'use strict';

  // ── Firebase project configs ─────────────────────────────────────────────────
  var CFG_PRIMARY = {
    apiKey:            "AIzaSyDhOFNMp-SpfKo28_Dse2mNpSYigxyTwxU",
    authDomain:        "contactform-netcoder-website.firebaseapp.com",
    projectId:         "contactform-netcoder-website",
    storageBucket:     "contactform-netcoder-website.firebasestorage.app",
    messagingSenderId: "121917397761",
    appId:             "1:121917397761:web:2d75b1a46fd02f4d211900"
  };
  var CFG_FALLBACK = {
    apiKey:            "AIzaSyBGHd5l5nLwqsK3tqZwZrfFkrsvQyxW6rk",
    authDomain:        "demoform-netcoder-website.firebaseapp.com",
    projectId:         "demoform-netcoder-website",
    storageBucket:     "demoform-netcoder-website.firebasestorage.app",
    messagingSenderId: "755574278305",
    appId:             "1:755574278305:web:d44565fdf35cc62202c8e0"
  };

  // ── Module state ─────────────────────────────────────────────────────────────
  var _primaryApp    = null;   // firebase App instance – primary
  var _fallbackApp   = null;   // firebase App instance – fallback
  var _confirmation  = null;   // ConfirmationResult from signInWithPhoneNumber
  var _recaptcha     = null;   // RecaptchaVerifier
  var _timerInterval = null;
  var _currentPhone  = '';
  var _sending       = false;

  // ── Helper: get / lazily-create a named firebase App ────────────────────────
  function _getApp(cfg, name) {
    if (typeof firebase === 'undefined') return null;
    var existing = firebase.apps && firebase.apps.find(function (a) { return a.name === name; });
    if (existing) return existing;
    try { return firebase.initializeApp(cfg, name); } catch (e) { return null; }
  }

  function _auth(useFallback) {
    if (typeof firebase === 'undefined' || !firebase.auth) return null;
    var app = useFallback
      ? (_fallbackApp  || (_fallbackApp  = _getApp(CFG_FALLBACK, 'schFallbackApp')))
      : (_primaryApp   || (_primaryApp   = _getApp(CFG_PRIMARY,  'schPrimaryApp')));
    if (!app) {
      // last-resort: use whatever app is already initialised
      app = (firebase.apps && firebase.apps.length) ? firebase.app() : null;
    }
    return app ? app.auth() : null;
  }

  // ── Build + render an invisible reCAPTCHA ────────────────────────────────────
  function _buildRecaptcha(auth) {
    return new Promise(function (resolve, reject) {
      var container = document.getElementById('scholarship-recaptcha-container');
      if (!container) { reject(new Error('reCAPTCHA container not found')); return; }

      // Destroy any stale verifier first
      if (_recaptcha) {
        try { _recaptcha.clear(); } catch (e) {}
        _recaptcha = null;
        container.innerHTML = '';
      }

      var targetApp = (auth && auth.app) ? auth.app : null;
      if (!targetApp && firebase.apps && firebase.apps.length) {
        targetApp = firebase.app(_primaryApp ? 'schPrimaryApp' : firebase.apps[0].name);
      }

      try {
        _recaptcha = new firebase.auth.RecaptchaVerifier('scholarship-recaptcha-container', {
          size: 'invisible',
          callback: function () {},
          'expired-callback': function () {
            if (_recaptcha) { try { _recaptcha.clear(); } catch (e) {} _recaptcha = null; }
            container.innerHTML = '';
          }
        }, targetApp);

        _recaptcha.render().then(function () { resolve(_recaptcha); }).catch(reject);

      } catch (e) {
        // Invisible reCAPTCHA failed → try normal (visible) as last resort
        container.innerHTML = '';
        try {
          _recaptcha = new firebase.auth.RecaptchaVerifier('scholarship-recaptcha-container', {
            size: 'normal'
          }, targetApp);
          _recaptcha.render().then(function () { resolve(_recaptcha); }).catch(reject);
        } catch (e2) { reject(e2); }
      }
    });
  }

  // ── Send OTP via Firebase Phone Auth (primary → fallback) ───────────────────
  function _sendOtp(fullPhone, useFallback) {
    var auth = _auth(useFallback);
    if (!auth) {
      return Promise.reject(new Error(
        useFallback
          ? 'Firebase Auth is not available. Ensure firebase-app.js and firebase-auth.js are loaded.'
          : 'primary_unavailable'
      ));
    }

    return _buildRecaptcha(auth).then(function (verifier) {
      return auth.signInWithPhoneNumber(fullPhone, verifier);
    }).catch(function (err) {
      // Auto-retry on fallback project once
      if (!useFallback) {
        console.warn('[SchOTP] Primary Firebase error (' + (err.code || err.message) + '). Trying fallback project…');
        // Clear the reCAPTCHA so it can be rebuilt for the fallback app
        if (_recaptcha) { try { _recaptcha.clear(); } catch (_) {} _recaptcha = null; }
        var c = document.getElementById('scholarship-recaptcha-container');
        if (c) c.innerHTML = '';
        return _sendOtp(fullPhone, true);
      }
      throw err;
    });
  }

  // ── UI helpers ────────────────────────────────────────────────────────────────
  function _status(html) {
    var el = document.getElementById('schOtpStatus');
    if (!el) return;
    el.style.display = html ? 'block' : 'none';
    el.innerHTML = html || '';
  }
  function _error(text) {
    var el = document.getElementById('schOtpError');
    if (!el) return;
    el.style.display = text ? 'block' : 'none';
    el.textContent = text || '';
  }
  function _setBtn(disabled, label) {
    var btn     = document.getElementById('schVerifyOtpBtn');
    var spinner = document.getElementById('schVerifyBtnSpinner');
    var txt     = document.getElementById('schVerifyBtnText');
    if (btn)     btn.disabled = disabled;
    if (spinner) spinner.style.display = disabled ? 'inline-block' : 'none';
    if (txt)     txt.innerHTML = label || 'Verify &amp; Start Assessment &rarr;';
  }
  function _digitInputs() {
    return Array.from(document.querySelectorAll('.sch-otp-digit'));
  }
  function _collectOtp() {
    return _digitInputs().map(function (i) { return i.value.trim(); }).join('');
  }
  function _resetDigits() {
    _digitInputs().forEach(function (i) {
      i.value = '';
      i.classList.remove('filled', 'is-verified', 'is-error');
    });
  }
  function _markDigitsError() {
    _digitInputs().forEach(function (i) { i.classList.add('is-error'); });
    setTimeout(function () {
      _digitInputs().forEach(function (i) { i.classList.remove('is-error'); });
    }, 600);
  }

  // ── Resend countdown timer ───────────────────────────────────────────────────
  function _startTimer(seconds) {
    clearInterval(_timerInterval);
    var timerEl   = document.getElementById('schOtpTimer');
    var timerWrap = document.getElementById('schTimerWrap');
    var resendWrap= document.getElementById('schResendWrap');
    var left = seconds || 30;
    if (timerWrap)  timerWrap.style.display  = 'block';
    if (resendWrap) resendWrap.style.display  = 'none';
    if (timerEl)    timerEl.textContent = left;

    _timerInterval = setInterval(function () {
      left--;
      if (timerEl) timerEl.textContent = left;
      if (left <= 0) {
        clearInterval(_timerInterval);
        if (timerWrap)  timerWrap.style.display  = 'none';
        if (resendWrap) resendWrap.style.display  = 'block';
      }
    }, 1000);
  }

  // ── WebOTP: auto-read SMS code on Android Chrome ─────────────────────────────
  function _startWebOTP() {
    if (!('OTPCredential' in window)) return;
    try {
      var ac = new AbortController();
      navigator.credentials.get({ otp: { transport: ['sms'] }, signal: ac.signal })
        .then(function (otp) {
          if (!otp || !otp.code) return;
          var digits = otp.code.slice(0, 6).split('');
          var inputs = _digitInputs();
          digits.forEach(function (d, i) {
            if (inputs[i]) { inputs[i].value = d; inputs[i].classList.add('filled'); }
          });
          if (digits.length === 6) window.submitScholarshipOtp();
        })
        .catch(function () {});
    } catch (e) {}
  }

  // ── Digit input wiring ────────────────────────────────────────────────────────
  function _wireDigitInputs() {
    var inputs = _digitInputs();
    inputs.forEach(function (inp, idx) {

      inp.oninput = function () {
        var v = this.value.replace(/[^0-9]/g, '');
        this.value = v ? v.charAt(v.length - 1) : '';
        if (this.value) {
          this.classList.add('filled');
          this.classList.remove('is-error');
          if (idx < inputs.length - 1) {
            inputs[idx + 1].focus();
          } else if (_collectOtp().length === 6) {
            window.submitScholarshipOtp();
          }
        } else {
          this.classList.remove('filled');
        }
      };

      inp.onkeydown = function (e) {
        if (e.key === 'Backspace' && !this.value && idx > 0) {
          inputs[idx - 1].value = '';
          inputs[idx - 1].classList.remove('filled');
          inputs[idx - 1].focus();
        } else if (e.key === 'ArrowLeft'  && idx > 0)                inputs[idx - 1].focus();
        else if (e.key === 'ArrowRight' && idx < inputs.length - 1) inputs[idx + 1].focus();
      };

      inp.onpaste = function (e) {
        e.preventDefault();
        var raw = (e.clipboardData || window.clipboardData).getData('text').replace(/[^0-9]/g, '');
        if (!raw) return;
        var digits = raw.slice(0, 6).split('');
        digits.forEach(function (d, i) {
          if (inputs[i]) { inputs[i].value = d; inputs[i].classList.add('filled'); }
        });
        var focusIdx = Math.min(digits.length, inputs.length - 1);
        inputs[focusIdx].focus();
        if (digits.length === 6) window.submitScholarshipOtp();
      };
    });
  }

  // ── Core: dispatch Firebase SMS ───────────────────────────────────────────────
  function _doSendSms(phone) {
    if (_sending) return;
    _sending = true;

    _error('');
    _setBtn(true, '<span style="display:inline-block;width:14px;height:14px;border:2px solid rgba(255,255,255,.3);border-top-color:#fff;border-radius:50%;animation:schSpin .7s linear infinite;vertical-align:middle;margin-right:6px;"></span>Sending SMS OTP…');
    _status('<span style="display:inline-flex;align-items:center;gap:6px;"><span style="display:inline-block;width:12px;height:12px;border:2px solid rgba(0,0,0,.2);border-top-color:#000;border-radius:50%;animation:schSpin .7s linear infinite;"></span>Sending real SMS to +91&nbsp;' + phone + '…</span>');

    var fullPhone = '+91' + phone.replace(/[^0-9]/g, '');

    _sendOtp(fullPhone, false)
      .then(function (confirmResult) {
        _confirmation = confirmResult;
        _sending = false;
        _setBtn(false, 'Verify &amp; Start Assessment &rarr;');
        _status('<span style="color:#16a34a;font-weight:600;"><i class="fa-solid fa-circle-check"></i>&nbsp;SMS sent! Enter the 6-digit code below.</span>');
        _startTimer(30);
        _startWebOTP();
        var first = document.querySelector('.sch-otp-digit[data-index="0"]');
        if (first) { first.focus(); }
      })
      .catch(function (err) {
        console.error('[SchOTP] SMS dispatch failed:', err);
        _sending = false;
        _setBtn(false, 'Verify &amp; Start Assessment &rarr;');
        _status('');

        // Clear broken reCAPTCHA so next attempt can rebuild it
        if (_recaptcha) { try { _recaptcha.clear(); } catch (_) {} _recaptcha = null; }
        var c = document.getElementById('scholarship-recaptcha-container');
        if (c) c.innerHTML = '';

        var msg = err.message || 'Failed to send SMS OTP.';
        // User-friendly mapping
        if (err.code === 'auth/invalid-phone-number')   msg = 'Invalid phone number. Please enter a valid 10-digit Indian mobile number.';
        if (err.code === 'auth/too-many-requests')      msg = 'Too many OTP requests for this number. Please wait a few minutes and try again.';
        if (err.code === 'auth/quota-exceeded')         msg = 'SMS quota exceeded. Please try again later.';
        if (err.code === 'auth/captcha-check-failed')   msg = 'reCAPTCHA verification failed. Please refresh the page and try again.';
        if (err.code === 'auth/network-request-failed') msg = 'Network error. Check your internet connection and try again.';

        _error(msg);
        // Show resend immediately on error so user can retry
        var timerWrap  = document.getElementById('schTimerWrap');
        var resendWrap = document.getElementById('schResendWrap');
        if (timerWrap)  timerWrap.style.display  = 'none';
        if (resendWrap) resendWrap.style.display  = 'block';
      });
  }

  // ════════════════════════════════════════════════════════════════════════════
  //  PUBLIC API
  // ════════════════════════════════════════════════════════════════════════════

  /** Open the OTP modal and immediately dispatch Firebase SMS */
  window.openScholarshipOtpModal = function (phone) {
    _currentPhone = (phone || '').replace(/[^0-9]/g, '');
    if (_currentPhone.length < 10) {
      alert('Invalid phone number. Please go back and enter a valid 10-digit mobile number.');
      return;
    }

    var modal   = document.getElementById('scholarshipOtpModal');
    var dispEl  = document.getElementById('schOtpPhoneDisplay');

    // Reset all state
    _confirmation = null;
    _error('');
    _status('');
    _resetDigits();
    _setBtn(false, 'Verify &amp; Start Assessment &rarr;');
    var timerWrap  = document.getElementById('schTimerWrap');
    var resendWrap = document.getElementById('schResendWrap');
    if (timerWrap)  timerWrap.style.display  = 'block';
    if (resendWrap) resendWrap.style.display  = 'none';
    clearInterval(_timerInterval);

    // Update phone display
    if (dispEl) {
      var p = _currentPhone;
      dispEl.textContent = '+91 ' + p.substring(0, 5) + ' ' + p.substring(5);
    }

    // Show modal (flex)
    if (modal) modal.style.display = 'flex';

    _wireDigitInputs();
    _doSendSms(_currentPhone);
  };

  /** Close modal */
  window.closeScholarshipOtpModal = function () {
    var modal = document.getElementById('scholarshipOtpModal');
    if (modal) modal.style.display = 'none';
    clearInterval(_timerInterval);
    _sending = false;
  };

  /** Edit phone – close modal and re-focus the phone input */
  window.editScholarshipPhone = function () {
    window.closeScholarshipOtpModal();
    // Reset verification state so button re-triggers OTP
    window.scholarshipPhoneVerified = false;
    window.scholarshipVerifiedOtp   = '';
    var inp = document.getElementById('stuPhone');
    if (inp) { inp.focus(); inp.select(); }
  };

  /** Resend OTP (clears old confirmation + reCAPTCHA) */
  window.resendScholarshipOtp = function () {
    if (!_currentPhone) return;
    _confirmation = null;
    _sending = false;
    // Destroy stale reCAPTCHA so it rebuilds cleanly
    if (_recaptcha) { try { _recaptcha.clear(); } catch (_) {} _recaptcha = null; }
    var c = document.getElementById('scholarship-recaptcha-container');
    if (c) c.innerHTML = '';
    _resetDigits();
    _doSendSms(_currentPhone);
  };

  /** Verify the entered OTP against Firebase confirmationResult */
  window.submitScholarshipOtp = function () {
    var otp = _collectOtp();

    if (otp.length !== 6) {
      _error('Please enter all 6 digits of the OTP code.');
      _markDigitsError();
      return;
    }

    if (!_confirmation) {
      _error('OTP is still being sent — please wait for the SMS to arrive, then enter the code.');
      return;
    }

    _error('');
    _setBtn(true, '<span id="schVerifyBtnSpinner" style="display:inline-block;width:14px;height:14px;border:2px solid rgba(255,255,255,.3);border-top-color:#fff;border-radius:50%;animation:schSpin .7s linear infinite;vertical-align:middle;margin-right:6px;"></span>Verifying…');
    _status('<span style="color:#374151;">Verifying authentication code…</span>');

    _confirmation.confirm(otp)
      .then(function () {
        // ── SUCCESS ──────────────────────────────────────────────────────────
        _digitInputs().forEach(function (i) { i.classList.add('is-verified'); });
        _status('<span style="color:#16a34a;font-weight:700;"><i class="fa-solid fa-circle-check"></i>&nbsp;Mobile Verified Successfully!</span>');
        _setBtn(true, 'Verified ✓');

        window.scholarshipPhoneVerified = true;
        window.scholarshipVerifiedOtp   = otp;

        setTimeout(function () {
          window.closeScholarshipOtpModal();
          if (typeof window.onScholarshipPhoneVerifiedSuccess === 'function') {
            window.onScholarshipPhoneVerifiedSuccess();
          }
        }, 600);
      })
      .catch(function (err) {
        // ── FAILURE ──────────────────────────────────────────────────────────
        console.error('[SchOTP] Confirm error:', err);
        _setBtn(false, 'Verify &amp; Start Assessment &rarr;');
        _status('');
        _markDigitsError();

        var msg = err.message || 'Incorrect OTP. Please try again.';
        if (err.code === 'auth/invalid-verification-code') msg = 'Incorrect OTP code. Please re-check the SMS and try again.';
        if (err.code === 'auth/code-expired')              msg = 'OTP has expired. Please click "Resend OTP" to get a new code.';
        if (err.code === 'auth/session-expired')           msg = 'Session expired. Please click "Resend OTP" to restart.';
        _error(msg);
      });
  };

  // ── Pre-warm Firebase + reCAPTCHA so first send is instant ──────────────────
  function _prewarm() {
    if (typeof firebase === 'undefined' || !firebase.auth) return;
    // Lazy-init the primary app early
    if (!_primaryApp) _primaryApp = _getApp(CFG_PRIMARY, 'schPrimaryApp');
    // Don't build reCAPTCHA here — it must only be built after user interaction
    // (Chrome/Firefox block invisible reCAPTCHA before a gesture)
  }
  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', function () { setTimeout(_prewarm, 800); });
  } else {
    setTimeout(_prewarm, 800);
  }

})();
</script>
