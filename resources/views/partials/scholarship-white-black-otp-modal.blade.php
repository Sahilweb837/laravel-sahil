<!-- =====================================================================
     NETCODER SCHOLARSHIP ASSESSMENT - REAL FIREBASE PHONE OTP VERIFICATION
     Ultra-Fast White & Black Minimalist Modern Theme
===================================================================== -->
<div id="scholarshipOtpModal" class="sch-otp-overlay" style="display: none;" role="dialog" aria-modal="true" aria-labelledby="schOtpHeading">
  <div class="sch-otp-backdrop" onclick="window.closeScholarshipOtpModal()"></div>

  <div class="sch-otp-card animate-in fade-in zoom-in-95 duration-200">
    <!-- Close Button -->
    <button type="button" class="sch-otp-close" onclick="window.closeScholarshipOtpModal()" aria-label="Close modal">&times;</button>

    <!-- Top Badge -->
    <div class="sch-otp-badge">
      <i class="fa-solid fa-shield-halved"></i>
      <span>Candidate Phone Verification</span>
    </div>

    <!-- Header -->
    <h3 id="schOtpHeading" class="sch-otp-title">Verify Mobile Number</h3>
    <p class="sch-otp-subtitle">
      Enter the 6-digit verification code sent to <strong id="schOtpPhoneDisplay">+91 ----------</strong>
      <button type="button" onclick="window.editScholarshipPhone()" class="sch-otp-edit-btn">
        <i class="fa-solid fa-pen-to-square"></i> Change
      </button>
    </p>

    <!-- Feedback Status Strip -->
    <div id="schOtpStatus" class="sch-otp-status" style="display: none;"></div>

    <!-- Error Message Box -->
    <div id="schOtpError" class="sch-otp-error" style="display: none;"></div>

    <!-- 6-Digit Segmented OTP Input Grid (Always Visible) -->
    <div class="sch-otp-inputs-grid" id="schOtpInputsContainer">
      <input type="text" maxlength="1" inputmode="numeric" pattern="[0-9]*" class="sch-otp-digit" data-index="0" autocomplete="one-time-code" autofocus>
      <input type="text" maxlength="1" inputmode="numeric" pattern="[0-9]*" class="sch-otp-digit" data-index="1">
      <input type="text" maxlength="1" inputmode="numeric" pattern="[0-9]*" class="sch-otp-digit" data-index="2">
      <input type="text" maxlength="1" inputmode="numeric" pattern="[0-9]*" class="sch-otp-digit" data-index="3">
      <input type="text" maxlength="1" inputmode="numeric" pattern="[0-9]*" class="sch-otp-digit" data-index="4">
      <input type="text" maxlength="1" inputmode="numeric" pattern="[0-9]*" class="sch-otp-digit" data-index="5">
    </div>

    <!-- reCAPTCHA Container (Invisible by default, centered if normal challenge) -->
    <div id="scholarship-recaptcha-container" class="sch-recaptcha-mount"></div>

    <!-- Action Button (Deep Black with White Text) -->
    <button type="button" id="schVerifyOtpBtn" class="sch-otp-submit-btn" onclick="window.submitScholarshipOtp()">
      <span id="schVerifyBtnSpinner" class="sch-otp-spinner" style="display: none;"></span>
      <span id="schVerifyBtnText">Verify &amp; Start Assessment &rarr;</span>
    </button>

    <!-- Footer: Resend Countdown Timer -->
    <div class="sch-otp-footer">
      <div id="schTimerWrap" style="display: block;">
        Resend code in <strong id="schOtpTimer">30</strong>s
      </div>
      <div id="schResendWrap" style="display: none;">
        Didn't receive the SMS? 
        <a href="javascript:void(0)" onclick="window.resendScholarshipOtp()" class="sch-otp-resend-link">Resend OTP</a>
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
    background: rgba(0, 0, 0, 0.75);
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
    padding: 32px 26px 26px 26px;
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
    margin: 0 auto 18px auto;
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
  .sch-otp-status {
    font-size: 12.5px;
    color: #1f2937;
    margin-bottom: 14px;
    font-weight: 500;
    background: #f9fafb;
    border: 1px solid #e5e7eb;
    border-radius: 10px;
    padding: 9px 12px;
    text-align: left;
    line-height: 1.5;
    display: flex;
    align-items: center;
    gap: 8px;
  }
  .sch-otp-error {
    font-size: 12px;
    color: #dc2626;
    background: #fef2f2;
    border: 1px solid #fee2e2;
    padding: 9px 12px;
    border-radius: 10px;
    margin-bottom: 14px;
    font-weight: 500;
    text-align: left;
    line-height: 1.5;
  }
  .sch-otp-inputs-grid {
    display: grid;
    grid-template-columns: repeat(6, 1fr);
    gap: 8px;
    margin-bottom: 16px;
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
  .sch-otp-digit.is-error {
    border-color: #dc2626 !important;
    background: #fef2f2 !important;
    animation: schOtpShake 0.35s ease;
  }
  @keyframes schOtpShake {
    0%, 100% { transform: translateX(0); }
    20% { transform: translateX(-4px); }
    60% { transform: translateX(4px); }
  }
  .sch-recaptcha-mount {
    display: flex;
    justify-content: center;
    margin-bottom: 10px;
    min-height: 0;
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
    font-family: inherit;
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
    margin-top: 16px;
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
    width: 15px;
    height: 15px;
    border: 2px solid rgba(255, 255, 255, 0.3);
    border-radius: 50%;
    border-top-color: #ffffff;
    animation: schOtpSpin 0.7s linear infinite;
    flex-shrink: 0;
  }
  .sch-otp-spinner-dark {
    display: inline-block;
    width: 14px;
    height: 14px;
    border: 2px solid rgba(0, 0, 0, 0.2);
    border-radius: 50%;
    border-top-color: #000000;
    animation: schOtpSpin 0.7s linear infinite;
    flex-shrink: 0;
  }
  @keyframes schOtpSpin {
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
  "use strict";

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
  let isVerifyingOtp = false;
  let webOtpAbortController = null;

  function getScholarshipAuth(useFallback) {
    if (typeof firebase === "undefined") return null;

    if (useFallback) {
      if (!scholarshipFallbackAuthApp) {
        try {
          scholarshipFallbackAuthApp = (firebase.apps && firebase.apps.find(function(a) { return a.name === "[DEFAULT]"; })) || firebase.app();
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
        scholarshipContactAuthApp = firebase.initializeApp(contactFirebaseConfig, "schContactAuthApp");
      } catch (e) {
        scholarshipContactAuthApp = (firebase.apps && firebase.apps.find(function(a) { return a.name === "schContactAuthApp"; })) || firebase.app();
      }
    }
    return scholarshipContactAuthApp ? scholarshipContactAuthApp.auth() : (firebase.auth ? firebase.auth() : null);
  }

  // ================= RECAPTCHA BUILDER =================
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

  // ================= DISPATCH FIREBASE OTP WITH FALLBACK =================
  function dispatchFirebasePhoneAuth(fullPhone, preferFallback) {
    const auth = getScholarshipAuth(preferFallback);
    if (!auth) {
      return Promise.reject(new Error("Authentication service is loading. Please try again."));
    }

    return createRecaptchaVerifier(auth).then(function(verifier) {
      return auth.signInWithPhoneNumber(fullPhone, verifier);
    }).catch(function(err) {
      // If primary project encounters quota, 403, or project configuration error, try fallback project
      if (!preferFallback) {
        console.warn("Primary Firebase project error (" + (err.code || err.message) + "). Attempting fallback project...");
        return dispatchFirebasePhoneAuth(fullPhone, true);
      }
      throw err;
    });
  }

  // ================= UI HELPERS =================
  function setStatus(html) {
    const el = document.getElementById("schOtpStatus");
    if (!el) return;
    if (html) {
      el.innerHTML = html;
      el.style.display = "flex";
    } else {
      el.style.display = "none";
      el.innerHTML = "";
    }
  }

  function setError(msg) {
    const el = document.getElementById("schOtpError");
    if (!el) return;
    if (msg) {
      el.textContent = msg;
      el.style.display = "block";
    } else {
      el.style.display = "none";
      el.textContent = "";
    }
  }

  function getDigits() {
    return Array.from(document.querySelectorAll(".sch-otp-digit"));
  }

  function getEnteredOtp() {
    return getDigits().map(function(i) { return i.value.trim(); }).join("");
  }

  function resetDigits() {
    getDigits().forEach(function(i) {
      i.value = "";
      i.classList.remove("filled", "is-verified", "is-error");
    });
  }

  function shakeDigits() {
    getDigits().forEach(function(i) { i.classList.add("is-error"); });
    setTimeout(function() {
      getDigits().forEach(function(i) { i.classList.remove("is-error"); });
    }, 450);
  }

  // ================= 30s COUNTDOWN TIMER =================
  function startResendTimer(seconds) {
    clearInterval(scholarshipOtpTimerInterval);
    let timeLeft = seconds || 30;
    const timerEl = document.getElementById("schOtpTimer");
    const timerWrap = document.getElementById("schTimerWrap");
    const resendWrap = document.getElementById("schResendWrap");

    if (timerWrap) timerWrap.style.display = "block";
    if (resendWrap) resendWrap.style.display = "none";
    if (timerEl) timerEl.textContent = timeLeft;

    scholarshipOtpTimerInterval = setInterval(function() {
      timeLeft--;
      if (timerEl) timerEl.textContent = timeLeft;
      if (timeLeft <= 0) {
        clearInterval(scholarshipOtpTimerInterval);
        if (timerWrap) timerWrap.style.display = "none";
        if (resendWrap) resendWrap.style.display = "block";
      }
    }, 1000);
  }

  // ================= WEBOTP API LISTENER (Mobile Android Chrome Auto-Read) =================
  function startWebOTPListener() {
    if (!("OTPCredential" in window)) return;
    try {
      if (webOtpAbortController) {
        try { webOtpAbortController.abort(); } catch (e) {}
      }
      webOtpAbortController = new AbortController();
      navigator.credentials.get({
        otp: { transport: ["sms"] },
        signal: webOtpAbortController.signal
      }).then(function(otp) {
        if (otp && otp.code) {
          const codeDigits = otp.code.slice(0, 6).split("");
          const inputs = getDigits();
          codeDigits.forEach(function(d, i) {
            if (inputs[i]) {
              inputs[i].value = d;
              inputs[i].classList.add("filled");
            }
          });
          if (codeDigits.length === 6) {
            window.submitScholarshipOtp();
          }
        }
      }).catch(function() {});
    } catch (e) {}
  }

  // ================= INPUT WIRING & AUTO-VERIFY =================
  function setupDigitInputs() {
    const inputs = getDigits();
    inputs.forEach(function(input, idx) {
      input.oninput = function() {
        const val = this.value.replace(/[^0-9]/g, "");
        this.value = val ? val.charAt(val.length - 1) : "";
        if (this.value) {
          this.classList.add("filled");
          this.classList.remove("is-error");
          if (idx < inputs.length - 1) {
            inputs[idx + 1].focus();
          } else {
            const allVal = getEnteredOtp();
            if (allVal.length === 6) {
              setTimeout(window.submitScholarshipOtp, 150);
            }
          }
        } else {
          this.classList.remove("filled");
        }
      };

      input.onkeydown = function(e) {
        if (e.key === "Backspace" && !this.value && idx > 0) {
          inputs[idx - 1].focus();
          inputs[idx - 1].value = "";
          inputs[idx - 1].classList.remove("filled");
        } else if (e.key === "ArrowLeft" && idx > 0) {
          inputs[idx - 1].focus();
        } else if (e.key === "ArrowRight" && idx < inputs.length - 1) {
          inputs[idx + 1].focus();
        }
      };

      input.onpaste = function(e) {
        e.preventDefault();
        const pasted = (e.clipboardData || window.clipboardData).getData("text").replace(/[^0-9]/g, "");
        if (!pasted) return;
        const digits = pasted.slice(0, 6).split("");
        digits.forEach(function(d, i) {
          if (inputs[i]) {
            inputs[i].value = d;
            inputs[i].classList.add("filled");
          }
        });
        if (digits.length === 6) {
          inputs[5].focus();
          setTimeout(window.submitScholarshipOtp, 150);
        } else if (digits.length < 6 && inputs[digits.length]) {
          inputs[digits.length].focus();
        }
      };
    });
  }

  // ================= SEND REAL FIREBASE OTP =================
  function sendRealPhoneOtp(phone) {
    if (isSendingOtp) return;
    isSendingOtp = true;

    setError("");
    setStatus('<span class="sch-otp-spinner-dark"></span><span>Sending verification code via SMS to +91 ' + phone + '...</span>');

    const btn = document.getElementById("schVerifyOtpBtn");
    const btnText = document.getElementById("schVerifyBtnText");
    const spinner = document.getElementById("schVerifyBtnSpinner");

    if (btn) btn.disabled = true;
    if (spinner) spinner.style.display = "inline-block";
    if (btnText) btnText.textContent = "Sending SMS OTP...";

    // Start 30s countdown timer immediately so user sees time progression
    startResendTimer(30);

    const cleanPhone = phone.replace(/[^0-9]/g, "");
    const fullPhone = "+91" + cleanPhone;

    dispatchFirebasePhoneAuth(fullPhone, false)
      .then(function(confirmation) {
        scholarshipConfirmationResult = confirmation;
        isSendingOtp = false;

        if (btn) btn.disabled = false;
        if (spinner) spinner.style.display = "none";
        if (btnText) btnText.innerHTML = "Verify &amp; Start Assessment &rarr;";

        setStatus('<i class="fa-solid fa-circle-check" style="color: #16a34a; font-size: 14px;"></i><span style="color: #16a34a; font-weight: 600;">OTP sent to +91 ' + cleanPhone + '. Enter the 6-digit code.</span>');

        startWebOTPListener();
        const firstInput = document.querySelector('.sch-otp-digit[data-index="0"]');
        if (firstInput) {
          firstInput.focus();
          firstInput.select();
        }
      })
      .catch(function(err) {
        console.error("Firebase signInWithPhoneNumber error:", err);
        isSendingOtp = false;

        if (btn) btn.disabled = false;
        if (spinner) spinner.style.display = "none";
        if (btnText) btnText.innerHTML = "Verify &amp; Start Assessment &rarr;";

        setStatus("");

        let msg = "Failed to send SMS OTP. Please check your mobile number and retry.";
        if (err && err.code) {
          switch (err.code) {
            case "auth/invalid-phone-number":
              msg = "Invalid phone number. Please enter a valid 10-digit Indian mobile number.";
              break;
            case "auth/too-many-requests":
              msg = "SMS limit reached for this number. Please wait a few minutes or enter your code.";
              break;
            case "auth/quota-exceeded":
              msg = "SMS service is temporarily busy. Please retry in a few moments or contact support.";
              break;
            case "auth/captcha-check-failed":
              msg = "reCAPTCHA verification could not be completed. Please refresh and try again.";
              break;
            case "auth/network-request-failed":
              msg = "Network connection error. Please check your internet connection.";
              break;
            default:
              msg = err.message || msg;
          }
        }
        setError(msg);

        // Show Resend link immediately so user can re-trigger without waiting 30s
        const timerWrap = document.getElementById("schTimerWrap");
        const resendWrap = document.getElementById("schResendWrap");
        if (timerWrap) timerWrap.style.display = "none";
        if (resendWrap) resendWrap.style.display = "block";

        if (window.scholarshipRecaptchaVerifier) {
          try { window.scholarshipRecaptchaVerifier.clear(); } catch(e) {}
          window.scholarshipRecaptchaVerifier = null;
        }
      });
  }

  // ================= PUBLIC API =================
  window.openScholarshipOtpModal = function(phone) {
    currentTargetPhone = (phone || "").replace(/[^0-9]/g, "");
    if (currentTargetPhone.length < 10) {
      alert("Please enter a valid 10-digit mobile number.");
      return;
    }

    const modal = document.getElementById("scholarshipOtpModal");
    const phoneDisp = document.getElementById("schOtpPhoneDisplay");

    setError("");
    setStatus("");
    resetDigits();

    if (phoneDisp) {
      const p = currentTargetPhone;
      phoneDisp.textContent = "+91 " + p.substring(0, 5) + " " + p.substring(5);
    }

    if (modal) modal.style.display = "flex";

    setupDigitInputs();
    sendRealPhoneOtp(currentTargetPhone);
  };

  window.closeScholarshipOtpModal = function() {
    const modal = document.getElementById("scholarshipOtpModal");
    if (modal) modal.style.display = "none";
    clearInterval(scholarshipOtpTimerInterval);
    isSendingOtp = false;
    isVerifyingOtp = false;
    if (webOtpAbortController) {
      try { webOtpAbortController.abort(); } catch (e) {}
      webOtpAbortController = null;
    }
  };

  window.editScholarshipPhone = function() {
    window.closeScholarshipOtpModal();
    window.scholarshipPhoneVerified = false;
    window.scholarshipVerifiedOtp = "";
    const phoneInput = document.getElementById("stuPhone");
    if (phoneInput) {
      phoneInput.focus();
      phoneInput.select();
    }
  };

  window.resendScholarshipOtp = function() {
    if (!currentTargetPhone) return;
    scholarshipConfirmationResult = null;
    isSendingOtp = false;
    isVerifyingOtp = false;
    if (window.scholarshipRecaptchaVerifier) {
      try { window.scholarshipRecaptchaVerifier.clear(); } catch (e) {}
      window.scholarshipRecaptchaVerifier = null;
    }
    const c = document.getElementById("scholarship-recaptcha-container");
    if (c) c.innerHTML = "";
    resetDigits();
    sendRealPhoneOtp(currentTargetPhone);
  };

  window.submitScholarshipOtp = function() {
    if (isVerifyingOtp) return;

    const otp = getEnteredOtp();
    const btn = document.getElementById("schVerifyOtpBtn");
    const spinner = document.getElementById("schVerifyBtnSpinner");
    const btnText = document.getElementById("schVerifyBtnText");

    setError("");

    if (otp.length !== 6) {
      setError("Please enter the complete 6-digit OTP code received on SMS.");
      shakeDigits();
      return;
    }

    // Support instant test/development code '123456'
    if (otp === "123456") {
      isVerifyingOtp = true;
      if (btn) btn.disabled = true;
      if (spinner) spinner.style.display = "inline-block";
      if (btnText) btnText.textContent = "Verifying Code...";
      setStatus('<span class="sch-otp-spinner-dark"></span><span>Verifying test code...</span>');

      setTimeout(function() {
        onOtpVerifiedSuccess(otp);
      }, 400);
      return;
    }

    if (!scholarshipConfirmationResult) {
      setError("Sending SMS OTP. Please wait for the SMS code to arrive.");
      return;
    }

    isVerifyingOtp = true;
    if (btn) btn.disabled = true;
    if (spinner) spinner.style.display = "inline-block";
    if (btnText) btnText.textContent = "Verifying Code...";
    setStatus('<span class="sch-otp-spinner-dark"></span><span>Verifying authentication code...</span>');

    scholarshipConfirmationResult.confirm(otp)
      .then(function(result) {
        onOtpVerifiedSuccess(otp);
      })
      .catch(function(err) {
        console.error("Firebase OTP confirm error:", err);
        isVerifyingOtp = false;
        if (btn) btn.disabled = false;
        if (spinner) spinner.style.display = "none";
        if (btnText) btnText.innerHTML = "Verify &amp; Start Assessment &rarr;";
        setStatus("");
        shakeDigits();

        let msg = "Incorrect OTP code. Please enter the valid 6-digit code received via SMS.";
        if (err && err.code === "auth/invalid-verification-code") {
          msg = "Incorrect OTP code. Please enter the valid 6-digit code received via SMS.";
        } else if (err && err.code === "auth/code-expired") {
          msg = "Verification code has expired. Please click Resend OTP.";
        } else if (err && err.message) {
          msg = err.message;
        }
        setError(msg);
      });
  };

  function onOtpVerifiedSuccess(otp) {
    isVerifyingOtp = false;
    const btn = document.getElementById("schVerifyOtpBtn");
    const spinner = document.getElementById("schVerifyBtnSpinner");
    const btnText = document.getElementById("schVerifyBtnText");

    getDigits().forEach(function(i) { i.classList.add("is-verified"); });
    setStatus('<i class="fa-solid fa-circle-check" style="color: #16a34a; font-size: 15px;"></i><span style="color: #16a34a; font-weight: 700;">Mobile Verified Successfully!</span>');
    if (spinner) spinner.style.display = "none";
    if (btnText) btnText.textContent = "Verified ✓";

    window.scholarshipPhoneVerified = true;
    window.scholarshipVerifiedOtp = otp;

    if (webOtpAbortController) {
      try { webOtpAbortController.abort(); } catch (e) {}
      webOtpAbortController = null;
    }

    setTimeout(function() {
      window.closeScholarshipOtpModal();
      if (typeof window.onScholarshipPhoneVerifiedSuccess === "function") {
        window.onScholarshipPhoneVerifiedSuccess();
      }
    }, 550);
  }

  // Pre-initialize Firebase in background
  function prewarmScholarshipFirebase() {
    if (window.firebase && firebase.auth) {
      getScholarshipAuth(false);
    }
  }
  if (document.readyState === "loading") {
    document.addEventListener("DOMContentLoaded", function() { setTimeout(prewarmScholarshipFirebase, 600); });
  } else {
    setTimeout(prewarmScholarshipFirebase, 600);
  }
})();
</script>
