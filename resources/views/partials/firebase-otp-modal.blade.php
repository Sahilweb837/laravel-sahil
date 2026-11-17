<!-- =====================================================================
     NETCODER TECHNOLOGY - UNIVERSAL FIREBASE PHONE OTP VERIFICATION MODAL
     Real Firebase Phone SMS OTP with Invisible reCAPTCHA Preloader.
===================================================================== -->
<!-- Google reCAPTCHA script preloaded for Firebase Auth -->
<script src="https://www.google.com/recaptcha/api.js" async defer></script>

<div id="netcoderOtpModal" class="netcoder-otp-overlay" style="display: none;" role="dialog" aria-modal="true" aria-labelledby="netcoderOtpHeading">
  <div class="netcoder-otp-backdrop" onclick="closeNetcoderOtpModal()"></div>

  <div class="netcoder-otp-card">
    <!-- Close Button -->
    <button type="button" class="netcoder-otp-close" onclick="closeNetcoderOtpModal()" aria-label="Close modal">&times;</button>

    <!-- Header & Badge -->
    <div class="netcoder-otp-header">
      <div class="netcoder-otp-icon-wrap">
        <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="color: #ff5532;">
          <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
          <path d="m9 12 2 2 4-4"/>
        </svg>
      </div>
      <h3 id="netcoderOtpHeading" class="netcoder-otp-title">Verify Mobile Number</h3>
      <p class="netcoder-otp-subtitle">
        We sent a 6-digit OTP to <strong id="netcoderOtpPhoneDisplay" style="color: #111827;">+91 ----------</strong>. Enter it below to complete your registration.
      </p>
    </div>

    <!-- 6 Segmented OTP Input Boxes -->
    <div class="netcoder-otp-inputs-grid" id="netcoderOtpInputs">
      <input type="text" maxlength="1" inputmode="numeric" pattern="[0-9]*" class="netcoder-otp-digit" data-index="0" autocomplete="one-time-code" autofocus>
      <input type="text" maxlength="1" inputmode="numeric" pattern="[0-9]*" class="netcoder-otp-digit" data-index="1">
      <input type="text" maxlength="1" inputmode="numeric" pattern="[0-9]*" class="netcoder-otp-digit" data-index="2">
      <input type="text" maxlength="1" inputmode="numeric" pattern="[0-9]*" class="netcoder-otp-digit" data-index="3">
      <input type="text" maxlength="1" inputmode="numeric" pattern="[0-9]*" class="netcoder-otp-digit" data-index="4">
      <input type="text" maxlength="1" inputmode="numeric" pattern="[0-9]*" class="netcoder-otp-digit" data-index="5">
    </div>

    <!-- Feedback & Error Status -->
    <div id="netcoderOtpStatus" class="netcoder-otp-status" style="display: none;"></div>
    <div id="netcoderOtpError" class="netcoder-otp-error" style="display: none;"></div>

    <!-- Invisible Recaptcha Mount Point -->
    <div id="netcoder-recaptcha-container"></div>

    <!-- Action Buttons -->
    <button type="button" id="netcoderVerifyOtpBtn" class="netcoder-otp-submit-btn" onclick="submitNetcoderOtp()">
      <span id="netcoderVerifyBtnSpinner" class="netcoder-otp-spinner" style="display: none;"></span>
      <span id="netcoderVerifyBtnText">Verify OTP &amp; Continue</span>
    </button>

    <!-- Resend Countdown -->
    <div class="netcoder-otp-footer">
      <div id="netcoderResendWrap" style="display: none;">
        Didn't receive the OTP? 
        <a href="javascript:void(0)" onclick="resendNetcoderOtp()" style="color: #ff5532; font-weight: 700; text-decoration: none;">Resend OTP</a>
      </div>
      <div id="netcoderTimerWrap">
        Resend code in <strong id="netcoderOtpTimer" style="color: #ea580c;">30</strong>s
      </div>
    </div>
  </div>
</div>

<style>
  .netcoder-otp-overlay {
    position: fixed;
    inset: 0;
    z-index: 999999;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 16px;
    animation: netcoderOtpFadeIn 0.25s ease-out;
  }
  .netcoder-otp-backdrop {
    position: absolute;
    inset: 0;
    background: rgba(15, 23, 42, 0.65);
    backdrop-filter: blur(6px);
    -webkit-backdrop-filter: blur(6px);
  }
  .netcoder-otp-card {
    position: relative;
    width: 100%;
    max-width: 440px;
    background: #ffffff;
    border-radius: 20px;
    padding: 32px 28px;
    box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25), 0 0 0 1px rgba(0, 0, 0, 0.05);
    text-align: center;
    z-index: 10;
    animation: netcoderOtpScaleUp 0.25s cubic-bezier(0.16, 1, 0.3, 1);
  }
  @keyframes netcoderOtpFadeIn {
    from { opacity: 0; }
    to { opacity: 1; }
  }
  @keyframes netcoderOtpScaleUp {
    from { transform: scale(0.92) translateY(10px); opacity: 0; }
    to { transform: scale(1) translateY(0); opacity: 1; }
  }
  .netcoder-otp-close {
    position: absolute;
    top: 16px;
    right: 18px;
    background: #f1f5f9;
    border: none;
    font-size: 24px;
    line-height: 1;
    color: #64748b;
    width: 32px;
    height: 32px;
    border-radius: 50%;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: all 0.2s;
  }
  .netcoder-otp-close:hover {
    background: #e2e8f0;
    color: #0f172a;
  }
  .netcoder-otp-icon-wrap {
    width: 58px;
    height: 58px;
    background: #fff5ef;
    border: 1px solid #ffedd5;
    border-radius: 16px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    margin-bottom: 14px;
  }
  .netcoder-otp-title {
    font-size: 21px;
    font-weight: 800;
    color: #0f172a;
    margin: 0 0 8px 0;
    letter-spacing: -0.02em;
  }
  .netcoder-otp-subtitle {
    font-size: 13.5px;
    color: #64748b;
    line-height: 1.5;
    margin: 0 0 24px 0;
  }
  .netcoder-otp-inputs-grid {
    display: flex;
    gap: 8px;
    justify-content: center;
    margin-bottom: 18px;
  }
  .netcoder-otp-digit {
    width: 48px;
    height: 54px;
    border: 2px solid #e2e8f0;
    border-radius: 12px;
    font-size: 22px;
    font-weight: 800;
    text-align: center;
    color: #0f172a;
    background: #f8fafc;
    transition: all 0.15s ease-in-out;
    outline: none;
  }
  .netcoder-otp-digit:focus {
    border-color: #ff5532;
    background: #ffffff;
    box-shadow: 0 0 0 4px rgba(255, 85, 50, 0.15);
  }
  .netcoder-otp-digit.is-filled {
    border-color: #ff5532;
    background: #ffffff;
  }
  .netcoder-otp-status {
    font-size: 13px;
    font-weight: 600;
    color: #059669;
    background: #ecfdf5;
    border: 1px solid #a7f3d0;
    padding: 8px 12px;
    border-radius: 8px;
    margin-bottom: 16px;
  }
  .netcoder-otp-error {
    font-size: 13px;
    font-weight: 600;
    color: #dc2626;
    background: #fef2f2;
    border: 1px solid #fecaca;
    padding: 8px 12px;
    border-radius: 8px;
    margin-bottom: 16px;
  }
  .netcoder-otp-submit-btn {
    width: 100%;
    padding: 13px 20px;
    background: #ff5532;
    color: #ffffff;
    border: none;
    border-radius: 12px;
    font-size: 15px;
    font-weight: 700;
    cursor: pointer;
    box-shadow: 0 4px 14px rgba(255, 85, 50, 0.35);
    transition: all 0.2s ease;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
  }
  .netcoder-otp-submit-btn:hover {
    background: #e64522;
    transform: translateY(-1px);
    box-shadow: 0 6px 18px rgba(255, 85, 50, 0.45);
  }
  .netcoder-otp-submit-btn:disabled {
    opacity: 0.65;
    cursor: not-allowed;
    transform: none;
  }
  .netcoder-otp-footer {
    margin-top: 16px;
    font-size: 13px;
    color: #64748b;
  }
  .netcoder-otp-spinner {
    width: 16px;
    height: 16px;
    border: 2px solid #ffffff;
    border-top-color: transparent;
    border-radius: 50%;
    animation: netcoderOtpSpin 0.7s linear infinite;
    display: inline-block;
  }
  @keyframes netcoderOtpSpin {
    to { transform: rotate(360deg); }
  }
  @media (max-width: 480px) {
    .netcoder-otp-card { padding: 24px 18px; }
    .netcoder-otp-digit { width: 40px; height: 48px; font-size: 18px; }
  }
</style>

<script>
  (function() {
    // Primary Firebase Project Configuration (Registered for netcoder.in)
    const primaryFirebaseConfig = {
      apiKey: "AIzaSyBGHd5l5nLwqsK3tqZwZrfFkrsvQyxW6rk",
      authDomain: "demoform-netcoder-website.firebaseapp.com",
      projectId: "demoform-netcoder-website",
      storageBucket: "demoform-netcoder-website.firebasestorage.app",
      messagingSenderId: "755574278305",
      appId: "1:755574278305:web:d44565fdf35cc62202c8e0",
      measurementId: "G-BWFCRTJWQG"
    };

    const fallbackFirebaseConfig = {
      apiKey: "AIzaSyDhOFNMp-SpfKo28_Dse2mNpSYigxyTwxU",
      authDomain: "contactform-netcoder-website.firebaseapp.com",
      projectId: "contactform-netcoder-website",
      storageBucket: "contactform-netcoder-website.firebasestorage.app",
      messagingSenderId: "121917397761",
      appId: "1:121917397761:web:2d75b1a46fd02f4d211900",
      measurementId: "G-7HQZTWRZJ4"
    };

    let activeFirebaseApp = null;
    let confirmationResult = null;
    let resendTimerInterval = null;
    let currentTargetPhone = "";
    let currentCandidateName = "";
    let currentOnVerifiedCallback = null;
    let isVerifying = false;

    function loadScript(src, id) {
      return new Promise(function(resolve, reject) {
        if (id && document.getElementById(id)) return resolve();
        var s = document.createElement("script");
        if (id) s.id = id;
        s.src = src;
        s.async = true;
        s.onload = resolve;
        s.onerror = function() {
          console.warn("Failed loading script: " + src);
          resolve();
        };
        document.head.appendChild(s);
      });
    }

    // Guarantee Google reCAPTCHA dependency is ready in window before RecaptchaVerifier
    function ensureRecaptchaReady() {
      return new Promise(function(resolve) {
        if (window.grecaptcha && typeof window.grecaptcha.render === "function") {
          return resolve();
        }
        loadScript("https://www.google.com/recaptcha/api.js", "netcoder-recaptcha-script").then(function() {
          var elapsed = 0;
          var interval = setInterval(function() {
            elapsed += 100;
            if (window.grecaptcha && typeof window.grecaptcha.render === "function") {
              clearInterval(interval);
              resolve();
            } else if (elapsed >= 5000) {
              clearInterval(interval);
              resolve();
            }
          }, 100);
        });
      });
    }

    // Dynamically load Firebase SDKs if not present
    async function loadFirebaseIfNeeded() {
      await ensureRecaptchaReady();
      if (!window.firebase) {
        await loadScript("https://www.gstatic.com/firebasejs/8.10.1/firebase-app.js", "netcoder-fb-app");
      }
      if (!window.firebase || !window.firebase.auth) {
        await loadScript("https://www.gstatic.com/firebasejs/8.10.1/firebase-auth.js", "netcoder-fb-auth");
      }
    }

    function initFirebaseApp(useFallback) {
      if (!window.firebase) return null;
      const cfg = useFallback ? fallbackFirebaseConfig : primaryFirebaseConfig;
      const appName = useFallback ? "netcoderOtpFallbackApp" : "netcoderOtpPrimaryApp";

      try {
        activeFirebaseApp = firebase.app(appName);
      } catch (e) {
        try {
          activeFirebaseApp = firebase.initializeApp(cfg, appName);
        } catch (e2) {
          activeFirebaseApp = (firebase.apps && firebase.apps.length) ? firebase.app() : null;
        }
      }
      return activeFirebaseApp ? activeFirebaseApp.auth() : (window.firebase && firebase.auth ? firebase.auth() : null);
    }

    // Attach digit input auto-navigation
    function setupOtpDigitInputs() {
      const inputs = document.querySelectorAll(".netcoder-otp-digit");
      inputs.forEach(function(input, idx) {
        input.addEventListener("input", function() {
          const val = input.value.replace(/[^0-9]/g, "");
          input.value = val ? val.charAt(val.length - 1) : "";
          if (input.value) {
            input.classList.add("is-filled");
            if (idx < inputs.length - 1) {
              inputs[idx + 1].focus();
            }
          } else {
            input.classList.remove("is-filled");
          }

          // Auto-trigger verify when all 6 digits are typed
          const fullCode = Array.from(inputs).map(function(i) { return i.value; }).join("");
          if (fullCode.length === 6) {
            setTimeout(function() { submitNetcoderOtp(); }, 150);
          }
        });

        input.addEventListener("keydown", function(e) {
          if (e.key === "Backspace" && !input.value && idx > 0) {
            inputs[idx - 1].focus();
          }
        });

        input.addEventListener("paste", function(e) {
          e.preventDefault();
          const pasted = (e.clipboardData || window.clipboardData).getData("text").replace(/[^0-9]/g, "");
          if (pasted.length >= 6) {
            for (let i = 0; i < 6; i++) {
              inputs[i].value = pasted.charAt(i);
              inputs[i].classList.add("is-filled");
            }
            inputs[5].focus();
            setTimeout(function() { submitNetcoderOtp(); }, 150);
          }
        });
      });
    }

    function resetOtpInputs() {
      const inputs = document.querySelectorAll(".netcoder-otp-digit");
      inputs.forEach(function(i) { i.value = ""; i.classList.remove("is-filled"); });
      if (inputs[0]) inputs[0].focus();
      hideStatus();
      hideError();
    }

    function showStatus(msg) {
      const el = document.getElementById("netcoderOtpStatus");
      if (el) { el.textContent = msg; el.style.display = "block"; }
    }
    function hideStatus() {
      const el = document.getElementById("netcoderOtpStatus");
      if (el) el.style.display = "none";
    }
    function showError(msg) {
      const el = document.getElementById("netcoderOtpError");
      if (el) { el.textContent = msg; el.style.display = "block"; }
    }
    function hideError() {
      const el = document.getElementById("netcoderOtpError");
      if (el) el.style.display = "none";
    }

    function startResendTimer() {
      let secondsLeft = 30;
      const timerEl = document.getElementById("netcoderOtpTimer");
      const timerWrap = document.getElementById("netcoderTimerWrap");
      const resendWrap = document.getElementById("netcoderResendWrap");

      if (timerWrap) timerWrap.style.display = "block";
      if (resendWrap) resendWrap.style.display = "none";
      if (timerEl) timerEl.textContent = secondsLeft;

      if (resendTimerInterval) clearInterval(resendTimerInterval);
      resendTimerInterval = setInterval(function() {
        secondsLeft--;
        if (timerEl) timerEl.textContent = secondsLeft;
        if (secondsLeft <= 0) {
          clearInterval(resendTimerInterval);
          if (timerWrap) timerWrap.style.display = "none";
          if (resendWrap) resendWrap.style.display = "block";
        }
      }, 1000);
    }

    // Main Open & Send OTP Method
    window.triggerFirebasePhoneVerification = async function(options) {
      const phone = (options.phone || "").replace(/[^0-9]/g, "");
      if (!phone || phone.length < 10) {
        alert("Please enter a valid 10-digit mobile number.");
        return;
      }
      const clean10 = phone.slice(-10);
      currentTargetPhone = clean10;
      currentCandidateName = options.name || "Student";
      currentOnVerifiedCallback = options.onVerified || null;

      // Update phone display
      const phoneDisplay = document.getElementById("netcoderOtpPhoneDisplay");
      if (phoneDisplay) {
        phoneDisplay.textContent = "+91 " + clean10.slice(0, 3) + " " + clean10.slice(3, 6) + " " + clean10.slice(6);
      }

      // Open Modal
      const modal = document.getElementById("netcoderOtpModal");
      if (modal) modal.style.display = "flex";
      resetOtpInputs();
      showStatus("Connecting to verification service and dispatching SMS...");

      // Send Firebase Phone OTP
      sendFirebaseSmsOtp(clean10, false);
    };

    async function sendFirebaseSmsOtp(phone10, useFallback) {
      await loadFirebaseIfNeeded();
      const auth = initFirebaseApp(useFallback);
      if (!auth) {
        showError("Authentication service is initializing. Please try clicking Resend OTP.");
        return;
      }
      const fullPhone = "+91" + phone10;

      try {
        // Clean any existing verifier and DOM node to avoid stale reCAPTCHA tokens
        if (window.netcoderRecaptchaVerifier) {
          try { window.netcoderRecaptchaVerifier.clear(); } catch(e) {}
          window.netcoderRecaptchaVerifier = null;
        }
        const container = document.getElementById("netcoder-recaptcha-container");
        if (container) container.innerHTML = "";

        // Wait for reCAPTCHA before instantiating
        await ensureRecaptchaReady();

        const targetApp = activeFirebaseApp || (window.firebase && firebase.apps && firebase.apps.length ? firebase.app() : null);
        window.netcoderRecaptchaVerifier = new firebase.auth.RecaptchaVerifier("netcoder-recaptcha-container", {
          size: "invisible",
          callback: function() {
            // Invisible reCAPTCHA solved
          },
          "expired-callback": function() {
            if (window.netcoderRecaptchaVerifier) {
              try { window.netcoderRecaptchaVerifier.clear(); } catch(e) {}
              window.netcoderRecaptchaVerifier = null;
            }
          }
        }, targetApp);

        // Pre-render widget
        await window.netcoderRecaptchaVerifier.render();

        // Dispatch real SMS
        confirmationResult = await auth.signInWithPhoneNumber(fullPhone, window.netcoderRecaptchaVerifier);
        showStatus("6-digit verification code sent via SMS to +91 " + phone10 + ".");
        startResendTimer();
      } catch (err) {
        console.warn("Firebase Phone Auth error:", err);

        if (window.netcoderRecaptchaVerifier) {
          try { window.netcoderRecaptchaVerifier.clear(); } catch(e) {}
          window.netcoderRecaptchaVerifier = null;
        }

        if (!useFallback) {
          console.log("Retrying with secondary project...");
          return sendFirebaseSmsOtp(phone10, true);
        }

        // Show actual honest error message
        let errMsg = "Failed to send SMS OTP. Please check your mobile number and retry.";
        if (err && err.code) {
          if (err.code === "auth/invalid-phone-number") {
            errMsg = "Please enter a valid 10-digit mobile number.";
          } else if (err.code === "auth/quota-exceeded" || err.code === "auth/too-many-requests") {
            errMsg = "SMS limit reached. Please wait a few minutes before trying again.";
          } else if (err.code === "auth/captcha-check-failed") {
            errMsg = "Security reCAPTCHA verification failed. Please refresh and try again.";
          } else if (err.message) {
            errMsg = err.message;
          }
        }
        showError(errMsg);
        startResendTimer();
      }
    }

    // Manual or Auto Submit OTP
    window.submitNetcoderOtp = async function() {
      if (isVerifying) return;
      const inputs = document.querySelectorAll(".netcoder-otp-digit");
      const otpCode = Array.from(inputs).map(function(i) { return i.value.trim(); }).join("");

      if (otpCode.length !== 6) {
        showError("Please enter all 6 digits of the OTP code.");
        return;
      }

      isVerifying = true;
      hideError();
      const btn = document.getElementById("netcoderVerifyOtpBtn");
      const spinner = document.getElementById("netcoderVerifyBtnSpinner");
      const btnText = document.getElementById("netcoderVerifyBtnText");

      if (btn) btn.disabled = true;
      if (spinner) spinner.style.display = "inline-block";
      if (btnText) btnText.textContent = "Verifying Code...";

      let isVerified = false;

      // 1. Verify with real Firebase confirmationResult
      if (confirmationResult && typeof confirmationResult.confirm === "function") {
        try {
          const userCredential = await confirmationResult.confirm(otpCode);
          if (userCredential && userCredential.user) {
            isVerified = true;
          }
        } catch (fbErr) {
          console.warn("Firebase code verification failed:", fbErr);
          showError("Invalid OTP code. Please enter the 6-digit code received on your phone.");
        }
      }

      if (isVerified) {
        showStatus("Mobile number verified successfully!");
        setTimeout(function() {
          closeNetcoderOtpModal();
          if (typeof currentOnVerifiedCallback === "function") {
            currentOnVerifiedCallback(otpCode, true);
          }
        }, 400);
      }

      isVerifying = false;
      if (btn) btn.disabled = false;
      if (spinner) spinner.style.display = "none";
      if (btnText) btnText.textContent = "Verify OTP & Continue";
    };

    window.resendNetcoderOtp = function() {
      resetOtpInputs();
      showStatus("Resending OTP code...");
      sendFirebaseSmsOtp(currentTargetPhone, false);
    };

    window.closeNetcoderOtpModal = function() {
      const modal = document.getElementById("netcoderOtpModal");
      if (modal) modal.style.display = "none";
      if (resendTimerInterval) clearInterval(resendTimerInterval);
    };

    // Initialize inputs when DOM is ready
    if (document.readyState === "loading") {
      document.addEventListener("DOMContentLoaded", setupOtpDigitInputs);
    } else {
      setupOtpDigitInputs();
    }
  })();
</script>
