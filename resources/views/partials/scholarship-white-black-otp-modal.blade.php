{{--
  ═══════════════════════════════════════════════════════════════════════════════
  NETCODER SCHOLARSHIP — FIREBASE PHONE OTP MODAL  (Black & White Theme)
  Real SMS via Firebase Phone Auth · Invisible reCAPTCHA (auto-fallback)
  ═══════════════════════════════════════════════════════════════════════════════
--}}

{{-- reCAPTCHA anchor – must exist in DOM at all times --}}
<div id="scholarship-recaptcha-container"
     style="position:fixed;bottom:4px;left:4px;z-index:999999;"></div>

{{-- ══ Modal overlay ══════════════════════════════════════════════════════════ --}}
<div id="scholarshipOtpModal" role="dialog" aria-modal="true"
     aria-labelledby="schOtpHeading"
     style="display:none;position:fixed;inset:0;z-index:9999999;
            align-items:center;justify-content:center;padding:16px;">

  {{-- Backdrop --}}
  <div onclick="window.closeScholarshipOtpModal()"
       style="position:absolute;inset:0;background:rgba(0,0,0,0.78);
              backdrop-filter:blur(8px);-webkit-backdrop-filter:blur(8px);"></div>

  {{-- Card --}}
  <div style="position:relative;width:100%;max-width:430px;background:#fff;
              border:2px solid #000;border-radius:24px;padding:30px 26px 24px;
              box-shadow:0 32px 72px -12px rgba(0,0,0,0.55);text-align:center;
              z-index:10;box-sizing:border-box;
              font-family:'Poppins',-apple-system,BlinkMacSystemFont,'Segoe UI',sans-serif;">

    {{-- Close ✕ --}}
    <button type="button" onclick="window.closeScholarshipOtpModal()" aria-label="Close"
            class="sch-close-btn">&times;</button>

    {{-- Top badge --}}
    <div class="sch-badge">
      <i class="fa-solid fa-shield-halved"></i>
      <span>Candidate Phone Verification</span>
    </div>

    {{-- ── PHASE 1: Sending overlay (shown while SMS is dispatching) ── --}}
    <div id="schSendingPhase" style="padding:10px 0 6px;">
      <div style="width:52px;height:52px;border-radius:50%;background:#000;
                  display:flex;align-items:center;justify-content:center;margin:0 auto 16px;">
        <span class="sch-spin-white"></span>
      </div>
      <h3 style="font-size:19px;font-weight:700;color:#000;margin:0 0 8px;">Sending OTP…</h3>
      <p id="schSendingMsg"
         style="font-size:13px;color:#4b5563;margin:0;line-height:1.5;">
        Dispatching SMS to <strong id="schPhoneInSending">+91 ——</strong>
      </p>
      <p style="font-size:11px;color:#9ca3af;margin:10px 0 0;">
        This usually takes 3–8 seconds · Do not close this window
      </p>
    </div>

    {{-- ── PHASE 2: OTP entry (shown after SMS sent) ── --}}
    <div id="schEntryPhase" style="display:none;">

      <h3 id="schOtpHeading"
          style="font-size:20px;font-weight:700;color:#000;letter-spacing:-.02em;margin:0 0 6px;">
        Verify Mobile Number
      </h3>
      <p style="font-size:13px;color:#4b5563;max-width:340px;margin:0 auto 18px;line-height:1.5;">
        6-digit OTP sent to <strong id="schOtpPhoneDisplay">+91 ——</strong>
        <button type="button" onclick="window.editScholarshipPhone()" class="sch-edit-btn">
          <i class="fa-solid fa-pen-to-square"></i> Change
        </button>
      </p>

      {{-- Status strip (green success / info) --}}
      <div id="schOtpStatus" style="display:none;" class="sch-status-strip"></div>

      {{-- Error strip --}}
      <div id="schOtpError" style="display:none;" class="sch-error-strip"></div>

      {{-- 6 segmented digit boxes --}}
      <div id="schOtpInputsContainer" class="sch-digit-grid">
        @for ($i = 0; $i < 6; $i++)
        <input type="text" maxlength="1" inputmode="numeric" pattern="[0-9]*"
               class="sch-otp-digit" data-index="{{ $i }}"
               {{ $i === 0 ? 'autocomplete=one-time-code' : '' }}>
        @endfor
      </div>

      {{-- Verify button --}}
      <button type="button" id="schVerifyOtpBtn"
              onclick="window.submitScholarshipOtp()" class="sch-verify-btn">
        <span id="schVerifyBtnSpinner" class="sch-spin-white" style="display:none;"></span>
        <span id="schVerifyBtnText">Verify &amp; Start Assessment &rarr;</span>
      </button>

      {{-- Footer: timer / resend --}}
      <div style="margin-top:16px;font-size:12px;color:#6b7280;">
        {{-- Timer row – hidden by default; shown AFTER SMS sent --}}
        <div id="schTimerWrap" style="display:none;">
          Resend code in <strong id="schOtpTimer" style="color:#000;">30</strong>s
        </div>
        {{-- Resend row – hidden by default --}}
        <div id="schResendWrap" style="display:none;">
          Didn't receive it?&nbsp;
          <a href="javascript:void(0)" onclick="window.resendScholarshipOtp()"
             class="sch-resend-link">Resend OTP</a>
        </div>
      </div>

    </div>{{-- /schEntryPhase --}}

    {{-- ── PHASE 3: Verified success (brief flash) ── --}}
    <div id="schVerifiedPhase" style="display:none;padding:10px 0 6px;">
      <div style="width:56px;height:56px;border-radius:50%;background:#16a34a;
                  display:flex;align-items:center;justify-content:center;margin:0 auto 16px;">
        <i class="fa-solid fa-check" style="color:#fff;font-size:22px;"></i>
      </div>
      <h3 style="font-size:20px;font-weight:700;color:#16a34a;margin:0 0 6px;">Verified!</h3>
      <p style="font-size:13px;color:#4b5563;margin:0;">
        Mobile number confirmed. Proceeding to assessment…
      </p>
    </div>

  </div>{{-- /card --}}
</div>{{-- /modal --}}

{{-- ══ Styles ══════════════════════════════════════════════════════════════════ --}}
<style>
  /* Spinner – white variant (on dark bg) */
  .sch-spin-white {
    display: inline-block;
    width: 22px; height: 22px;
    border: 3px solid rgba(255,255,255,0.25);
    border-top-color: #ffffff;
    border-radius: 50%;
    animation: schSpin .7s linear infinite;
    flex-shrink: 0;
  }
  /* Spinner – dark variant (on white bg) */
  .sch-spin-dark {
    display: inline-block;
    width: 14px; height: 14px;
    border: 2px solid rgba(0,0,0,0.15);
    border-top-color: #000;
    border-radius: 50%;
    animation: schSpin .7s linear infinite;
    flex-shrink: 0;
  }
  @keyframes schSpin  { to { transform: rotate(360deg); } }
  @keyframes schFadeIn{ from { opacity:0; transform:scale(.97); } to { opacity:1; transform:scale(1); } }

  #scholarshipOtpModal[style*="flex"] > div:last-child { animation: schFadeIn .22s ease-out; }

  .sch-close-btn {
    position:absolute;top:12px;right:14px;width:30px;height:30px;
    background:#f1f5f9;border:1px solid #e2e8f0;border-radius:50%;
    font-size:20px;line-height:1;color:#000;cursor:pointer;
    display:flex;align-items:center;justify-content:center;transition:all .2s;
  }
  .sch-close-btn:hover { background:#000; color:#fff; border-color:#000; }

  .sch-badge {
    display:inline-flex;align-items:center;gap:6px;
    padding:5px 14px;background:#000;color:#fff;
    font-size:11px;font-weight:600;letter-spacing:.8px;text-transform:uppercase;
    border-radius:9999px;margin-bottom:16px;
  }

  .sch-edit-btn {
    background:transparent;border:none;color:#000;font-weight:600;
    font-size:12px;cursor:pointer;text-decoration:underline;margin-left:4px;
  }

  .sch-status-strip {
    font-size:12px;color:#374151;font-weight:500;
    background:#f0fdf4;border:1px solid #bbf7d0;border-radius:10px;
    padding:9px 12px;margin-bottom:14px;text-align:left;line-height:1.5;
  }
  .sch-error-strip {
    font-size:12px;color:#dc2626;background:#fef2f2;border:1px solid #fee2e2;
    padding:9px 12px;border-radius:10px;margin-bottom:14px;
    font-weight:500;text-align:left;line-height:1.5;
  }

  .sch-digit-grid {
    display:grid;grid-template-columns:repeat(6,1fr);gap:8px;margin-bottom:16px;
  }
  .sch-otp-digit {
    width:100%;height:52px;
    border:1.5px solid #d1d5db;background:#f9fafb;border-radius:12px;
    font-size:24px;font-weight:600;color:#000;text-align:center;
    font-family:'Poppins',monospace;transition:all .15s;outline:none;
    padding:0;box-sizing:border-box;
  }
  .sch-otp-digit:focus       { border-color:#000; background:#fff; box-shadow:0 0 0 3px rgba(0,0,0,.1); }
  .sch-otp-digit.filled      { border-color:#000; background:#fff; }
  .sch-otp-digit.is-verified { border-color:#16a34a !important; background:#f0fdf4 !important; color:#16a34a !important; }
  .sch-otp-digit.is-error    { border-color:#dc2626 !important; background:#fef2f2 !important;
                                animation: schShake .35s ease; }
  @keyframes schShake {
    0%,100%{transform:translateX(0)} 20%{transform:translateX(-4px)} 60%{transform:translateX(4px)}
  }

  .sch-verify-btn {
    width:100%;background:#000;color:#fff;border:none;border-radius:14px;
    padding:14px 20px;font-size:14px;font-weight:600;cursor:pointer;
    transition:background .2s, transform .15s;
    display:flex;align-items:center;justify-content:center;gap:8px;
    box-shadow:0 4px 16px rgba(0,0,0,.22);font-family:inherit;
  }
  .sch-verify-btn:hover:not(:disabled) { background:#1a1a1a; transform:translateY(-1px); }
  .sch-verify-btn:disabled { opacity:.65; cursor:not-allowed; transform:none; }

  .sch-resend-link { color:#000;font-weight:700;text-decoration:underline;cursor:pointer; }

  @media(max-width:440px){
    #scholarshipOtpModal > div > div { padding:22px 14px 18px !important; }
    .sch-otp-digit { height:44px !important; font-size:20px !important; border-radius:8px !important; }
  }
</style>

{{-- ══ Script ═══════════════════════════════════════════════════════════════════ --}}
<script>
(function () {
  'use strict';

  /* ── Firebase configs ──────────────────────────────────────────────────────── */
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

  /* ── State ─────────────────────────────────────────────────────────────────── */
  var _primaryApp   = null;
  var _fallbackApp  = null;
  var _confirmation = null;   // Firebase ConfirmationResult
  var _recaptcha    = null;   // RecaptchaVerifier instance
  var _timerID      = null;
  var _currentPhone = '';
  var _sending      = false;

  /* ── Firebase helpers ──────────────────────────────────────────────────────── */
  function _getApp(cfg, name) {
    if (typeof firebase === 'undefined') return null;
    var ex = firebase.apps && firebase.apps.find(function(a){ return a.name === name; });
    if (ex) return ex;
    try { return firebase.initializeApp(cfg, name); } catch(e){ return null; }
  }

  function _auth(fallback) {
    if (typeof firebase === 'undefined' || !firebase.auth) return null;
    var app = fallback
      ? (_fallbackApp || (_fallbackApp = _getApp(CFG_FALLBACK, 'schFallbackApp')))
      : (_primaryApp  || (_primaryApp  = _getApp(CFG_PRIMARY,  'schPrimaryApp')));
    if (!app && firebase.apps && firebase.apps.length) app = firebase.app();
    return app ? app.auth() : null;
  }

  /* ── Build invisible reCAPTCHA (destroy-and-rebuild on every use) ──────────── */
  function _buildRecaptcha(auth) {
    return new Promise(function(resolve, reject) {
      var container = document.getElementById('scholarship-recaptcha-container');
      if (!container) { reject(new Error('reCAPTCHA container missing')); return; }

      if (_recaptcha) { try { _recaptcha.clear(); } catch(_){} _recaptcha = null; }
      container.innerHTML = '';

      var app = (auth && auth.app) ? auth.app : null;
      if (!app && firebase.apps && firebase.apps.length) app = firebase.app();

      function tryNormal() {
        container.innerHTML = '';
        try {
          _recaptcha = new firebase.auth.RecaptchaVerifier(
            'scholarship-recaptcha-container', { size: 'normal' }, app);
          _recaptcha.render().then(function(){ resolve(_recaptcha); }).catch(reject);
        } catch(e2) { reject(e2); }
      }

      try {
        _recaptcha = new firebase.auth.RecaptchaVerifier('scholarship-recaptcha-container', {
          size: 'invisible',
          callback: function(){},
          'expired-callback': function(){
            if (_recaptcha){ try{_recaptcha.clear();}catch(_){} _recaptcha = null; }
            container.innerHTML = '';
          }
        }, app);
        _recaptcha.render().then(function(){ resolve(_recaptcha); }).catch(function(e){
          console.warn('[SchOTP] Invisible reCAPTCHA render failed, trying normal:', e);
          tryNormal();
        });
      } catch(e) {
        console.warn('[SchOTP] Invisible reCAPTCHA init failed, trying normal:', e);
        tryNormal();
      }
    });
  }

  /* ── Core Firebase SMS dispatch (primary → fallback auto-retry) ────────────── */
  function _sendOtp(fullPhone, isFallback) {
    var auth = _auth(isFallback);
    if (!auth) {
      var msg = isFallback
        ? 'Firebase Auth is unavailable. Make sure firebase-app.js and firebase-auth.js are loaded.'
        : null;
      if (!msg) return _sendOtp(fullPhone, true);  // try fallback immediately
      return Promise.reject(new Error(msg));
    }

    return _buildRecaptcha(auth)
      .then(function(verifier) { return auth.signInWithPhoneNumber(fullPhone, verifier); })
      .catch(function(err) {
        if (!isFallback) {
          console.warn('[SchOTP] Primary project failed (' + (err.code||err.message) + '). Retrying with fallback…');
          if (_recaptcha){ try{_recaptcha.clear();}catch(_){} _recaptcha = null; }
          var c = document.getElementById('scholarship-recaptcha-container');
          if (c) c.innerHTML = '';
          return _sendOtp(fullPhone, true);
        }
        throw err;
      });
  }

  /* ── Phase switching ────────────────────────────────────────────────────────── */
  function _showPhase(name) {
    ['schSendingPhase','schEntryPhase','schVerifiedPhase'].forEach(function(id){
      var el = document.getElementById(id);
      if (el) el.style.display = (id === name) ? '' : 'none';
    });
  }

  /* ── UI helpers ─────────────────────────────────────────────────────────────── */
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
  function _setBtn(disabled, labelHTML) {
    var btn     = document.getElementById('schVerifyOtpBtn');
    var spinner = document.getElementById('schVerifyBtnSpinner');
    var txt     = document.getElementById('schVerifyBtnText');
    if (btn)     btn.disabled = disabled;
    if (spinner) spinner.style.display = disabled ? 'inline-block' : 'none';
    if (txt)     txt.innerHTML = labelHTML !== undefined ? labelHTML : 'Verify &amp; Start Assessment &rarr;';
  }
  function _digits() { return Array.from(document.querySelectorAll('.sch-otp-digit')); }
  function _collectOtp() { return _digits().map(function(i){ return i.value.trim(); }).join(''); }
  function _resetDigits() {
    _digits().forEach(function(i){ i.value=''; i.classList.remove('filled','is-verified','is-error'); });
  }
  function _shakeDigits() {
    _digits().forEach(function(i){ i.classList.add('is-error'); });
    setTimeout(function(){ _digits().forEach(function(i){ i.classList.remove('is-error'); }); }, 500);
  }
  function _setInputsDisabled(val) {
    _digits().forEach(function(i){ i.disabled = val; i.style.opacity = val ? '.45' : '1'; });
  }

  /* ── Timer ──────────────────────────────────────────────────────────────────── */
  function _startTimer(secs) {
    clearInterval(_timerID);
    var timerEl    = document.getElementById('schOtpTimer');
    var timerWrap  = document.getElementById('schTimerWrap');
    var resendWrap = document.getElementById('schResendWrap');
    var left = secs || 30;

    if (timerWrap)  timerWrap.style.display  = 'block';
    if (resendWrap) resendWrap.style.display  = 'none';
    if (timerEl)    timerEl.textContent = left;

    _timerID = setInterval(function() {
      left--;
      if (timerEl) timerEl.textContent = left;
      if (left <= 0) {
        clearInterval(_timerID);
        if (timerWrap)  timerWrap.style.display  = 'none';
        if (resendWrap) resendWrap.style.display  = 'block';
      }
    }, 1000);
  }

  /* ── WebOTP – auto-fill SMS code on Android Chrome ──────────────────────────── */
  function _startWebOTP() {
    if (!('OTPCredential' in window)) return;
    try {
      var ac = new AbortController();
      navigator.credentials.get({ otp: { transport: ['sms'] }, signal: ac.signal })
        .then(function(otp) {
          if (!otp || !otp.code) return;
          var digs = otp.code.slice(0,6).split('');
          var inputs = _digits();
          digs.forEach(function(d,i){ if(inputs[i]){ inputs[i].value=d; inputs[i].classList.add('filled'); } });
          if (digs.length === 6) window.submitScholarshipOtp();
        }).catch(function(){});
    } catch(e){}
  }

  /* ── Wire digit input behaviours ─────────────────────────────────────────────── */
  function _wireDigits() {
    var inputs = _digits();
    inputs.forEach(function(inp, idx) {
      inp.oninput = function() {
        var v = this.value.replace(/[^0-9]/g,'');
        this.value = v ? v.charAt(v.length-1) : '';
        if (this.value) {
          this.classList.add('filled'); this.classList.remove('is-error');
          if (idx < inputs.length-1) inputs[idx+1].focus();
          else if (_collectOtp().length === 6) window.submitScholarshipOtp();
        } else { this.classList.remove('filled'); }
      };
      inp.onkeydown = function(e) {
        if (e.key==='Backspace' && !this.value && idx>0) {
          inputs[idx-1].value=''; inputs[idx-1].classList.remove('filled'); inputs[idx-1].focus();
        } else if (e.key==='ArrowLeft'  && idx>0)             inputs[idx-1].focus();
        else if (e.key==='ArrowRight' && idx<inputs.length-1) inputs[idx+1].focus();
      };
      inp.onpaste = function(e) {
        e.preventDefault();
        var raw = (e.clipboardData||window.clipboardData).getData('text').replace(/[^0-9]/g,'');
        if (!raw) return;
        var digs = raw.slice(0,6).split('');
        digs.forEach(function(d,i){ if(inputs[i]){ inputs[i].value=d; inputs[i].classList.add('filled'); } });
        inputs[Math.min(digs.length, inputs.length-1)].focus();
        if (digs.length===6) window.submitScholarshipOtp();
      };
    });
  }

  /* ── Core: dispatch SMS, then flip to entry phase ──────────────────────────── */
  function _doSendSms(phone) {
    if (_sending) return;
    _sending = true;

    var fullPhone = '+91' + phone.replace(/[^0-9]/g,'');

    _sendOtp(fullPhone, false)
      .then(function(confirmResult) {
        _confirmation = confirmResult;
        _sending = false;

        // ── Switch to entry phase ──
        _showPhase('schEntryPhase');
        _status('<span style="color:#16a34a;font-weight:600;display:inline-flex;align-items:center;gap:6px;">'
               +'<i class="fa-solid fa-circle-check"></i>'
               +'<span>OTP sent! Check your SMS and enter the 6-digit code.</span></span>');
        _error('');
        _setBtn(false);
        _setInputsDisabled(false);
        _startTimer(30);
        _startWebOTP();

        var first = document.querySelector('.sch-otp-digit[data-index="0"]');
        if (first) first.focus();
      })
      .catch(function(err) {
        console.error('[SchOTP] SMS send failed:', err);
        _sending = false;

        // Destroy stale reCAPTCHA
        if (_recaptcha){ try{_recaptcha.clear();}catch(_){} _recaptcha = null; }
        var c = document.getElementById('scholarship-recaptcha-container');
        if (c) c.innerHTML = '';

        // User-friendly error messages
        var msg = err.message || 'Failed to send OTP. Please try again.';
        if (err.code==='auth/invalid-phone-number')   msg='Invalid phone number. Please go back and enter a valid 10-digit mobile number.';
        if (err.code==='auth/too-many-requests')      msg='Too many OTP requests for this number. Please wait a few minutes and try again.';
        if (err.code==='auth/quota-exceeded')         msg='Daily SMS quota exceeded. Please try again tomorrow.';
        if (err.code==='auth/captcha-check-failed')   msg='reCAPTCHA check failed. Please refresh the page and try again.';
        if (err.code==='auth/network-request-failed') msg='Network error. Please check your connection and try again.';
        if (err.code==='auth/app-not-authorized')     msg='This domain is not authorised in Firebase. Add it in Firebase Console → Authentication → Settings → Authorized domains.';

        // Show error inside entry phase (flip to it so user sees the message)
        _showPhase('schEntryPhase');
        _error(msg);
        _status('');
        _setBtn(false);
        _setInputsDisabled(false);

        // Show Resend immediately so user can retry
        var timerWrap  = document.getElementById('schTimerWrap');
        var resendWrap = document.getElementById('schResendWrap');
        if (timerWrap)  timerWrap.style.display = 'none';
        if (resendWrap) resendWrap.style.display = 'block';
      });
  }

  /* ══════════════════════════════════════════════════════════════════════════════
     PUBLIC API
   ══════════════════════════════════════════════════════════════════════════════ */

  /** Open modal + dispatch Firebase SMS immediately */
  window.openScholarshipOtpModal = function(phone) {
    _currentPhone = (phone||'').replace(/[^0-9]/g,'');
    if (_currentPhone.length < 10) {
      alert('Please enter a valid 10-digit mobile number first.');
      return;
    }

    var modal = document.getElementById('scholarshipOtpModal');

    // ── Full reset ──
    _confirmation = null;
    _sending      = false;
    clearInterval(_timerID);
    _resetDigits();
    _error('');
    _status('');
    _setBtn(false);
    _setInputsDisabled(true);  // disabled until SMS confirmed

    var timerWrap  = document.getElementById('schTimerWrap');
    var resendWrap = document.getElementById('schResendWrap');
    if (timerWrap)  timerWrap.style.display  = 'none';   // ← hidden until SMS sent
    if (resendWrap) resendWrap.style.display  = 'none';

    // Set phone in both phases
    var formatted = '+91 ' + _currentPhone.substring(0,5) + ' ' + _currentPhone.substring(5);
    var d1 = document.getElementById('schPhoneInSending');
    var d2 = document.getElementById('schOtpPhoneDisplay');
    if (d1) d1.textContent = formatted;
    if (d2) d2.textContent = formatted;

    // Show sending phase first
    _showPhase('schSendingPhase');

    // Show modal
    if (modal) modal.style.display = 'flex';

    _wireDigits();
    _doSendSms(_currentPhone);
  };

  /** Close modal */
  window.closeScholarshipOtpModal = function() {
    var modal = document.getElementById('scholarshipOtpModal');
    if (modal) modal.style.display = 'none';
    clearInterval(_timerID);
    _sending = false;
  };

  /** Edit phone – close and re-focus phone input */
  window.editScholarshipPhone = function() {
    window.closeScholarshipOtpModal();
    window.scholarshipPhoneVerified = false;
    window.scholarshipVerifiedOtp   = '';
    var inp = document.getElementById('stuPhone');
    if (inp) { inp.focus(); inp.select(); }
  };

  /** Resend – destroy stale state and re-send */
  window.resendScholarshipOtp = function() {
    if (!_currentPhone) return;
    _confirmation = null;
    _sending      = false;
    if (_recaptcha){ try{_recaptcha.clear();}catch(_){} _recaptcha = null; }
    var c = document.getElementById('scholarship-recaptcha-container');
    if (c) c.innerHTML = '';
    _resetDigits();
    _error('');
    _status('');
    _setInputsDisabled(true);
    // Go back to sending phase while re-dispatching
    _showPhase('schSendingPhase');
    var d1 = document.getElementById('schPhoneInSending');
    if (d1) d1.textContent = '+91 ' + _currentPhone.substring(0,5) + ' ' + _currentPhone.substring(5);
    _doSendSms(_currentPhone);
  };

  /** Verify entered OTP */
  window.submitScholarshipOtp = function() {
    var otp = _collectOtp();

    if (otp.length !== 6) {
      _error('Please enter all 6 digits of the OTP code.');
      _shakeDigits();
      return;
    }
    if (!_confirmation) {
      _error('OTP is still being delivered — please wait a moment, then enter the code.');
      return;
    }

    _error('');
    _status('');
    _setBtn(true, 'Verifying…');  // spinner shown via CSS on disabled
    _setInputsDisabled(true);

    _confirmation.confirm(otp)
      .then(function() {
        /* ── SUCCESS ─────────────────────────────────────────────────────── */
        window.scholarshipPhoneVerified = true;
        window.scholarshipVerifiedOtp   = otp;

        // Show green verified phase
        _showPhase('schVerifiedPhase');

        setTimeout(function() {
          window.closeScholarshipOtpModal();
          if (typeof window.onScholarshipPhoneVerifiedSuccess === 'function') {
            window.onScholarshipPhoneVerifiedSuccess();
          }
        }, 800);
      })
      .catch(function(err) {
        /* ── FAILURE ─────────────────────────────────────────────────────── */
        console.error('[SchOTP] confirm() failed:', err);
        _setBtn(false);
        _setInputsDisabled(false);
        _shakeDigits();

        var msg = err.message || 'Incorrect OTP. Please try again.';
        if (err.code==='auth/invalid-verification-code') msg='Incorrect code. Please re-check the SMS and enter the 6-digit code.';
        if (err.code==='auth/code-expired')              msg='OTP has expired. Please click "Resend OTP" to get a fresh code.';
        if (err.code==='auth/session-expired')           msg='Verification session expired. Please click "Resend OTP".';
        _error(msg);
      });
  };

  /* ── Pre-warm: lazily init primary Firebase app as early as possible ────────── */
  function _prewarm() {
    if (typeof firebase === 'undefined' || !firebase.auth) return;
    if (!_primaryApp) _primaryApp = _getApp(CFG_PRIMARY, 'schPrimaryApp');
  }
  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', function(){ setTimeout(_prewarm, 600); });
  } else {
    setTimeout(_prewarm, 600);
  }

})();
</script>
