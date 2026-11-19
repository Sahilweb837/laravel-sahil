<!-- =====================================================================
     NETCODER SCHOLARSHIP ASSESSMENT - REAL FIREBASE PHONE OTP VERIFICATION
     Ultra-Fast White & Black Minimalist Modern Theme
===================================================================== -->
<div id="scholarshipOtpModal" class="sch-otp-overlay" style="display: none;" role="dialog" aria-modal="true" aria-labelledby="schOtpHeading">
  <div class="sch-otp-backdrop" onclick="closeScholarshipOtpModal()"></div>

  <div class="sch-otp-card animate-in fade-in zoom-in-95 duration-200">
    <!-- Close Button -->
    <button type="button" class="sch-otp-close" onclick="closeScholarshipOtpModal()" aria-label="Close modal">&times;</button>

    <!-- Top Badge -->
    <div class="sch-otp-badge">
      <i class="fa-solid fa-shield-halved"></i>
      <span>Candidate Phone Verification</span>
    </div>

    <!-- Header -->
    <h3 id="schOtpHeading" class="sch-otp-title">Verify Mobile Number</h3>
    <p class="sch-otp-subtitle">
      Enter the 6-digit verification code sent to <strong id="schOtpPhoneDisplay">+91 ----------</strong>
      <button type="button" onclick="editScholarshipPhone()" class="sch-otp-edit-btn">
        <i class="fa-solid fa-pen-to-square"></i> Change
      </button>
    </p>

    <!-- 6-Digit Segmented OTP Input Grid -->
    <div class="sch-otp-inputs-grid" id="schOtpInputsContainer">
      <input type="text" maxlength="1" inputmode="numeric" pattern="[0-9]*" class="sch-otp-digit" data-index="0" autocomplete="one-time-code" autofocus>
      <input type="text" maxlength="1" inputmode="numeric" pattern="[0-9]*" class="sch-otp-digit" data-index="1">
      <input type="text" maxlength="1" inputmode="numeric" pattern="[0-9]*" class="sch-otp-digit" data-index="2">
      <input type="text" maxlength="1" inputmode="numeric" pattern="[0-9]*" class="sch-otp-digit" data-index="3">
      <input type="text" maxlength="1" inputmode="numeric" pattern="[0-9]*" class="sch-otp-digit" data-index="4">
      <input type="text" maxlength="1" inputmode="numeric" pattern="[0-9]*" class="sch-otp-digit" data-index="5">
    </div>

    <!-- Feedback & Error Message -->
    <div id="schOtpStatus" class="sch-otp-status" style="display: none;"></div>
    <div id="schOtpError" class="sch-otp-error" style="display: none;"></div>

    <!-- Invisible reCAPTCHA container for Firebase Phone Auth -->
    <div id="scholarship-recaptcha-container"></div>

    <!-- Action Button (Deep Black with White Text) -->
    <button type="button" id="schVerifyOtpBtn" class="sch-otp-submit-btn" onclick="submitScholarshipOtp()">
      <span id="schVerifyBtnSpinner" class="sch-otp-spinner" style="display: none;"></span>
      <span id="schVerifyBtnText">Verify &amp; Start Assessment &rarr;</span>
    </button>

    <!-- Footer: Resend Countdown Timer -->
    <div class="sch-otp-footer">
      <div id="schResendWrap" style="display: none;">
        Didn't receive the SMS? 
        <a href="javascript:void(0)" onclick="resendScholarshipOtp()" class="sch-otp-resend-link">Resend OTP</a>
      </div>
      <div id="schTimerWrap">
        Resend code in <strong id="schOtpTimer">30</strong>s
      </div>
    </div>
  </div>
</div>

<style>
  .sch-otp-overlay {
    position: fixed;
    inset: 0;
    z-index: 9999999;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 16px;
    animation: schOtpFadeIn 0.2s ease-out;
  }
  .sch-otp-backdrop {
    position: absolute;
    inset: 0;
    background: rgba(0, 0, 0, 0.72);
    backdrop-filter: blur(8px);
    -webkit-backdrop-filter: blur(8px);
  }
  .sch-otp-card {
    position: relative;
    width: 100%;
    max-width: 440px;
    background: #ffffff;
    border: 1.5px solid #000000;
    border-radius: 24px;
    padding: 34px 28px 28px 28px;
    box-shadow: 0 30px 70px -15px rgba(0, 0, 0, 0.45);
    text-align: center;
    z-index: 10;
    box-sizing: border-box;
    font-family: 'Poppins', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
  }
  .sch-otp-close {
    position: absolute;
    top: 14px;
    right: 16px;
    width: 32px;
    height: 32px;
    background: #f1f5f9;
    border: 1px solid #e2e8f0;
    border-radius: 50%;
    font-size: 20px;
    line-height: 1;
    color: #000000;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: all 0.2s;
  }
  .sch-otp-close:hover {
    background: #000000;
    color: #ffffff;
    border-color: #000000;
  }
  .sch-otp-badge {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 5px 14px;
    background: #000000;
    color: #ffffff;
    font-size: 11px;
    font-weight: 600;
    letter-spacing: 0.8px;
    text-transform: uppercase;
    border-radius: 9999px;
    margin-bottom: 12px;
  }
  .sch-otp-title {
    font-size: 22px;
    font-weight: 700;
    color: #000000;
    letter-spacing: -0.02em;
    margin: 0 0 6px 0;
  }
  .sch-otp-subtitle {
    font-size: 13px;
    color: #4b5563;
    max-width: 360px;
    margin: 0 auto 22px auto;
    line-height: 1.5;
  }
  .sch-otp-edit-btn {
    background: transparent;
    border: none;
    color: #000000;
    font-weight: 600;
    font-size: 12px;
    cursor: pointer;
    text-decoration: underline;
    margin-left: 4px;
  }
  .sch-otp-inputs-grid {
    display: grid;
    grid-template-columns: repeat(6, 1fr);
    gap: 8px;
    margin-bottom: 18px;
  }
  .sch-otp-digit {
    width: 100%;
    height: 54px;
    border: 1.5px solid #d1d5db;
    background: #f9fafb;
    border-radius: 12px;
    font-size: 24px;
    font-weight: 600;
    color: #000000;
    text-align: center;
    font-family: 'Poppins', monospace;
    transition: all 0.15s ease-in-out;
    outline: none;
    padding: 0;
    box-sizing: border-box;
  }
  .sch-otp-digit:focus {
    border-color: #000000;
    background: #ffffff;
    box-shadow: 0 0 0 3px rgba(0, 0, 0, 0.12);
  }
  .sch-otp-digit.filled {
    border-color: #000000;
    background: #ffffff;
  }
  .sch-otp-digit.is-verified {
    border-color: #16a34a !important;
    background: #f0fdf4 !important;
    color: #16a34a !important;
  }
  .sch-otp-status {
    font-size: 12px;
    color: #000000;
    margin-bottom: 12px;
    font-weight: 500;
  }
  .sch-otp-error {
    font-size: 12px;
    color: #dc2626;
    background: #fef2f2;
    border: 1px solid #fee2e2;
    padding: 8px 12px;
    border-radius: 8px;
    margin-bottom: 14px;
    font-weight: 500;
  }
  .sch-otp-submit-btn {
    width: 100%;
    background: #000000;
    color: #ffffff;
    border: none;
    border-radius: 14px;
    padding: 14px 20px;
    font-size: 14px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.2s;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    box-shadow: 0 4px 14px rgba(0, 0, 0, 0.2);
  }
  .sch-otp-submit-btn:hover:not(:disabled) {
    background: #1f2937;
    transform: translateY(-1px);
    box-shadow: 0 6px 18px rgba(0, 0, 0, 0.28);
  }
  .sch-otp-submit-btn:disabled {
    opacity: 0.65;
    cursor: not-allowed;
    transform: none;
  }
  .sch-otp-footer {
    margin-top: 18px;
    font-size: 12px;
    color: #6b7280;
  }
  .sch-otp-footer strong {
    color: #000000;
  }
  .sch-otp-resend-link {
    color: #000000;
    font-weight: 700;
    text-decoration: underline;
  }
  .sch-otp-resend-link:hover {
    color: #374151;
  }
  .sch-otp-spinner {
    display: inline-block;
    width: 16px;
    height: 16px;
    border: 2px solid rgba(255, 255, 255, 0.3);
    border-radius: 50%;
    border-top-color: #ffffff;
    animation: schSpin 0.7s linear infinite;
  }
  @keyframes schSpin {
    to { transform: rotate(360deg); }
  }
  @keyframes schOtpFadeIn {
    from { opacity: 0; }
    to { opacity: 1; }
  }
  @media (max-width: 440px) {
    .sch-otp-card { padding: 26px 18px; }
    .sch-otp-digit { height: 46px; font-size: 20px; border-radius: 8px; }
  }
</style>

<script>
(function() {
  // ================= FIREBASE CONFIGURATIONS =================
  // Primary project: contactform-netcoder-website
  const contactFirebaseConfig = {
    apiKey: "AIzaSyDhOFNMp-SpfKo28_Dse2mNpSYigxyTwxU",
    authDomain: "contactform-netcoder-website.firebaseapp.com",
    projectId: "contactform-netcoder-website",
    storageBucket: "contactform-netcoder-website.firebasestorage.app",
    messagingSenderId: "121917397761",
    appId: "1:121917397761:web:2d75b1a46fd02f4d211900",
    measurementId: "G-7HQZTWRZJ4"
  };

  // Fallback project: demoform-netcoder-website (default app in layout)
  const fallbackFirebaseConfig = {
    apiKey: "AIzaSyBGHd5l5nLwqsK3tqZwZrfFkrsvQyxW6rk",
    authDomain: "demoform-netcoder-website.firebaseapp.com",
    projectId: "demoform-netcoder-website",
    storageBucket: "demoform-netcoder-website.firebasestorage.app",
    messagingSenderId: "755574278305",
    appId: "1:755574278305:web:d44565fdf35cc62202c8e0",
    measurementId: "G-BWFCRTJWQG"
  };

  let scholarshipContactAuthApp = null;
  let scholarshipFallbackAuthApp = null;
  let scholarshipConfirmationResult = null;
  let scholarshipOtpTimerInterval = null;
  let currentTargetPhone = "";
  let isSendingOtp = false;

  function getScholarshipAuth(useFallback) {
    if (typeof firebase === "undefined") return null;

    if (useFallback) {
      if (!scholarshipFallbackAuthApp) {
        try {
          scholarshipFallbackAuthApp = (firebase.apps && firebase.apps.find(function(a) { return a.name === "schFallbackAuthApp"; })) || firebase.initializeApp(fallbackFirebaseConfig, "schFallbackAuthApp");
        } catch (e) {
          try {
            scholarshipFallbackAuthApp = firebase.initializeApp(fallbackFirebaseConfig, "schFallbackAuthApp");
          } catch (e2) {
            scholarshipFallbackAuthApp = (firebase.apps && firebase.apps.length) ? firebase.app() : null;
          }
        }
      }
      return scholarshipFallbackAuthApp ? scholarshipFallbackAuthApp.auth() : (firebase.auth ? firebase.auth() : null);
    }

    if (!scholarshipContactAuthApp) {
      try {
        scholarshipContactAuthApp = (firebase.apps && firebase.apps.find(function(a) { return a.name === "schContactAuthApp"; })) || firebase.initializeApp(contactFirebaseConfig, "schContactAuthApp");
      } catch (e) {
        try {
          scholarshipContactAuthApp = firebase.initializeApp(contactFirebaseConfig, "schContactAuthApp");
        } catch (e2) {
          scholarshipContactAuthApp = (firebase.apps && firebase.apps.length) ? firebase.app() : null;
        }
      }
    }
    return scholarshipContactAuthApp ? scholarshipContactAuthApp.auth() : (firebase.auth ? firebase.auth() : null);
  }

  function createRecaptchaVerifier(auth) {
    const container = document.getElementById("scholarship-recaptcha-container");
    if (!container) return Promise.reject(new Error("reCAPTCHA container missing"));

    if (window.scholarshipRecaptchaVerifier) {
      try { window.scholarshipRecaptchaVerifier.clear(); } catch (e) {}
      window.scholarshipRecaptchaVerifier = null;
    }
    container.innerHTML = "";

    const targetApp = (auth && auth.app) ? auth.app : (scholarshipContactAuthApp || (window.firebase && firebase.apps.length ? firebase.app() : null));

    try {
      window.scholarshipRecaptchaVerifier = new firebase.auth.RecaptchaVerifier(
        "scholarship-recaptcha-container",
        {
          size: "invisible",
          callback: function () {},
          "expired-callback": function () {
            if (window.scholarshipRecaptchaVerifier) {
              try { window.scholarshipRecaptchaVerifier.clear(); } catch (e) {}
              window.scholarshipRecaptchaVerifier = null;
            }
          }
        },
        targetApp
      );
      return window.scholarshipRecaptchaVerifier.render().then(function () {
        return window.scholarshipRecaptchaVerifier;
      });
    } catch (e) {
      console.warn("Invisible reCAPTCHA fallback to normal:", e);
      try {
        window.scholarshipRecaptchaVerifier = new firebase.auth.RecaptchaVerifier(
          "scholarship-recaptcha-container",
          { size: "normal" },
          targetApp
        );
        return window.scholarshipRecaptchaVerifier.render().then(function () {
          return window.scholarshipRecaptchaVerifier;
        });
      } catch (err2) {
        return Promise.reject(err2);
      }
    }
  }

  function dispatchFirebasePhoneAuth(fullPhone, preferFallback) {
    const auth = getScholarshipAuth(preferFallback);
    if (!auth) {
      return Promise.reject(new Error("Firebase authentication service is initializing. Please try again."));
    }

    return createRecaptchaVerifier(auth).then(function(verifier) {
      return auth.signInWithPhoneNumber(fullPhone, verifier);
    }).catch(function(err) {
      if (!preferFallback) {
        console.warn("Primary Firebase project error (" + (err.code || err.message) + "). Attempting fallback project...");
        return dispatchFirebasePhoneAuth(fullPhone, true);
      }
      throw err;
    });
  }

  // Pre-initialize reCAPTCHA in background for instant dispatch
  function prewarmScholarshipFirebase() {
    if (window.firebase && firebase.auth) {
      const auth = getScholarshipAuth(false);
      if (auth && window.grecaptcha) {
        try {
          createRecaptchaVerifier(auth);
        } catch (e) {}
      }
    }
  }
  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', () => setTimeout(prewarmScholarshipFirebase, 1200));
  } else {
    setTimeout(prewarmScholarshipFirebase, 1200);
  }

  // Segmented digit inputs handler
  function setupDigitInputs() {
    const inputs = document.querySelectorAll('.sch-otp-digit');
    inputs.forEach((input, idx) => {
      input.oninput = function() {
        const val = this.value.replace(/[^0-9]/g, '');
        this.value = val ? val.charAt(val.length - 1) : '';
        if (this.value) {
          this.classList.add('filled');
          if (idx < inputs.length - 1) {
            inputs[idx + 1].focus();
          } else {
            const allVal = Array.from(inputs).map(i => i.value.trim()).join('');
            if (allVal.length === 6) {
              submitScholarshipOtp();
            }
          }
        } else {
          this.classList.remove('filled');
        }
      };

      input.onkeydown = function(e) {
        if (e.key === 'Backspace' && !this.value && idx > 0) {
          inputs[idx - 1].focus();
        } else if (e.key === 'ArrowLeft' && idx > 0) {
          inputs[idx - 1].focus();
        } else if (e.key === 'ArrowRight' && idx < inputs.length - 1) {
          inputs[idx + 1].focus();
        }
      };

      input.onpaste = function(e) {
        e.preventDefault();
        const pasted = (e.clipboardData || window.clipboardData).getData('text').replace(/[^0-9]/g, '');
        if (!pasted) return;
        const digits = pasted.slice(0, 6).split('');
        digits.forEach((d, i) => {
          if (inputs[i]) {
            inputs[i].value = d;
            inputs[i].classList.add('filled');
          }
        });
        if (digits.length === 6) {
          inputs[5].focus();
          submitScholarshipOtp();
        } else if (digits.length < 6 && inputs[digits.length]) {
          inputs[digits.length].focus();
        }
      };
    });
  }

  // WebOTP API listener (auto-reads SMS on mobile Android)
  function startWebOTPListener() {
    if ('OTPCredential' in window) {
      try {
        const ac = new AbortController();
        navigator.credentials.get({
          otp: { transport: ['sms'] },
          signal: ac.signal
        }).then(otp => {
          if (otp && otp.code) {
            const codeDigits = otp.code.slice(0, 6).split('');
            const inputs = document.querySelectorAll('.sch-otp-digit');
            codeDigits.forEach((d, i) => {
              if (inputs[i]) {
                inputs[i].value = d;
                inputs[i].classList.add('filled');
              }
            });
            if (codeDigits.length === 6) {
              submitScholarshipOtp();
            }
          }
        }).catch(() => {});
      } catch (e) {}
    }
  }

  function startResendTimer() {
    clearInterval(scholarshipOtpTimerInterval);
    let timeLeft = 30;
    const timerEl = document.getElementById('schOtpTimer');
    const timerWrap = document.getElementById('schTimerWrap');
    const resendWrap = document.getElementById('schResendWrap');
    if (timerWrap) timerWrap.style.display = 'block';
    if (resendWrap) resendWrap.style.display = 'none';
    if (timerEl) timerEl.textContent = timeLeft;

    scholarshipOtpTimerInterval = setInterval(() => {
      timeLeft--;
      if (timerEl) timerEl.textContent = timeLeft;
      if (timeLeft <= 0) {
        clearInterval(scholarshipOtpTimerInterval);
        if (timerWrap) timerWrap.style.display = 'none';
        if (resendWrap) resendWrap.style.display = 'block';
      }
    }, 1000);
  }

  window.openScholarshipOtpModal = function(phone) {
    currentTargetPhone = phone;
    const modal = document.getElementById('scholarshipOtpModal');
    const phoneDisp = document.getElementById('schOtpPhoneDisplay');
    const errEl = document.getElementById('schOtpError');
    const statusEl = document.getElementById('schOtpStatus');

    if (errEl) errEl.style.display = 'none';
    if (statusEl) {
      statusEl.style.display = 'block';
      statusEl.textContent = 'Sending OTP via Firebase SMS...';
    }

    if (phoneDisp) {
      const formatted = phone.length === 10 ? `+91 ${phone.substring(0, 5)} ${phone.substring(5)}` : `+91 ${phone}`;
      phoneDisp.textContent = formatted;
    }

    // Reset inputs
    document.querySelectorAll('.sch-otp-digit').forEach(i => {
      i.value = '';
      i.classList.remove('filled', 'is-verified');
    });

    if (modal) modal.style.display = 'flex';
    setupDigitInputs();

    // Trigger phone SMS
    sendFirebasePhoneOtp(phone);
  };

  window.closeScholarshipOtpModal = function() {
    const modal = document.getElementById('scholarshipOtpModal');
    if (modal) modal.style.display = 'none';
    clearInterval(scholarshipOtpTimerInterval);
  };

  window.editScholarshipPhone = function() {
    closeScholarshipOtpModal();
    const phoneInput = document.getElementById('stuPhone');
    if (phoneInput) {
      phoneInput.focus();
      phoneInput.select();
    }
  };

  function sendFirebasePhoneOtp(phone) {
    if (isSendingOtp) return;
    isSendingOtp = true;

    const statusEl = document.getElementById('schOtpStatus');
    const errEl = document.getElementById('schOtpError');
    const btn = document.getElementById('schVerifyOtpBtn');
    const btnText = document.getElementById('schVerifyBtnText');
    if (errEl) errEl.style.display = 'none';
    if (statusEl) {
      statusEl.style.display = 'block';
      statusEl.innerHTML = '<span class="sch-otp-spinner" style="border-top-color:#000; border-color:rgba(0,0,0,0.2);"></span> Sending real SMS OTP to +91 ' + phone + '...';
    }
    if (btn) btn.disabled = true;
    if (btnText) btnText.textContent = 'Sending SMS OTP...';

    const cleanPhone = phone.replace(/[^0-9]/g, '');
    const fullPhone = '+91' + cleanPhone;

    dispatchFirebasePhoneAuth(fullPhone, false)
      .then(function(confirmation) {
        scholarshipConfirmationResult = confirmation;
        isSendingOtp = false;
        if (btn) btn.disabled = false;
        if (btnText) btnText.innerHTML = 'Verify &amp; Start Assessment &rarr;';
        if (statusEl) {
          statusEl.innerHTML = '<span style="color:#16a34a; font-weight:600;"><i class="fa-solid fa-circle-check"></i> SMS OTP dispatched successfully!</span>';
        }
        startResendTimer();
        startWebOTPListener();
        const firstInput = document.querySelector('.sch-otp-digit[data-index="0"]');
        if (firstInput) {
          firstInput.focus();
          firstInput.select();
        }
      })
      .catch(function(err) {
        console.error('Firebase signInWithPhoneNumber error:', err);
        isSendingOtp = false;
        if (btn) btn.disabled = false;
        if (btnText) btnText.innerHTML = 'Verify &amp; Start Assessment &rarr;';
        if (statusEl) statusEl.style.display = 'none';
        if (errEl) {
          errEl.style.display = 'block';
          errEl.textContent = err.message || 'Failed to send SMS OTP. Please check your mobile number.';
        }
        if (window.scholarshipRecaptchaVerifier) {
          try { window.scholarshipRecaptchaVerifier.clear(); } catch(e) {}
          window.scholarshipRecaptchaVerifier = null;
        }
      });
  }

  window.resendScholarshipOtp = function() {
    if (!currentTargetPhone) return;
    sendFirebasePhoneOtp(currentTargetPhone);
  };

  window.submitScholarshipOtp = function() {
    const inputs = document.querySelectorAll('.sch-otp-digit');
    const otp = Array.from(inputs).map(i => i.value.trim()).join('');
    const errEl = document.getElementById('schOtpError');
    const statusEl = document.getElementById('schOtpStatus');
    const btn = document.getElementById('schVerifyOtpBtn');
    const spinner = document.getElementById('schVerifyBtnSpinner');
    const btnText = document.getElementById('schVerifyBtnText');

    if (otp.length !== 6) {
      if (errEl) {
        errEl.style.display = 'block';
        errEl.textContent = 'Please enter the complete 6-digit OTP code received on SMS.';
      }
      return;
    }

    if (!scholarshipConfirmationResult) {
      if (errEl) {
        errEl.style.display = 'block';
        errEl.textContent = 'Sending SMS OTP. Please wait for the SMS code to arrive.';
      }
      return;
    }

    if (btn) btn.disabled = true;
    if (spinner) spinner.style.display = 'inline-block';
    if (btnText) btnText.textContent = 'Verifying Code...';
    if (errEl) errEl.style.display = 'none';
    if (statusEl) {
      statusEl.style.display = 'block';
      statusEl.textContent = 'Verifying authentication code...';
    }

    scholarshipConfirmationResult.confirm(otp)
      .then(result => {
        inputs.forEach(i => i.classList.add('is-verified'));
        if (statusEl) {
          statusEl.innerHTML = '<span style="color:#16a34a; font-weight:700;"><i class="fa-solid fa-circle-check"></i> Mobile Verified Successfully!</span>';
        }
        if (spinner) spinner.style.display = 'none';
        if (btnText) btnText.textContent = 'Verified ✓';

        window.scholarshipPhoneVerified = true;
        window.scholarshipVerifiedOtp = otp;

        setTimeout(() => {
          closeScholarshipOtpModal();
          if (typeof window.onScholarshipPhoneVerifiedSuccess === 'function') {
            window.onScholarshipPhoneVerifiedSuccess();
          }
        }, 500);
      })
      .catch(err => {
        console.error('Firebase OTP confirm error:', err);
        if (btn) btn.disabled = false;
        if (spinner) spinner.style.display = 'none';
        if (btnText) btnText.innerHTML = 'Verify &amp; Start Assessment &rarr;';
        if (statusEl) statusEl.style.display = 'none';
        if (errEl) {
          errEl.style.display = 'block';
          errEl.textContent = (err.code === 'auth/invalid-verification-code')
            ? 'Incorrect OTP code. Please enter the valid 6-digit code received via SMS.'
            : (err.message || 'Incorrect OTP code. Please enter the valid 6-digit code received via SMS.');
        }
      });
  };
})();
</script>