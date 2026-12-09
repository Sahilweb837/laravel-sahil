<!-- =====================================================================
     NETCODER TECHNOLOGY - UNIVERSAL FIREBASE PHONE OTP VERIFICATION MODAL
     Real Firebase Phone SMS OTP with Invisible reCAPTCHA Preloader.
===================================================================== -->
<div id="netcoderOtpModal" class="netcoder-otp-overlay" style="display: none;" role="dialog" aria-modal="true" aria-labelledby="netcoderOtpHeading">
  <div class="netcoder-otp-backdrop" onclick="closeNetcoderOtpModal()"></div>

  <section class="netcoder-otp-card" aria-labelledby="netcoderOtpHeading">
    <div class="netcoder-otp-visual-panel">
      <img height="850" width="640" src="{{ asset('images/netcoder-otp-visual.webp') }}" alt="Student listening to music" loading="lazy" decoding="async">
      <div class="netcoder-otp-visual-shade"></div>
      <div class="netcoder-otp-visual-copy">
        <p>YOUR NEXT CHAPTER STARTS HERE</p>
        <h2>Skills that move<br>your future forward.</h2>
        <span>Learn. Build. Grow.</span>
      </div>
    </div>

    <div class="netcoder-otp-form-panel">
      <button type="button" class="netcoder-otp-close" onclick="closeNetcoderOtpModal()" aria-label="Close verification dialog">&times;</button>
      <div class="netcoder-otp-form-content">
        <p class="netcoder-otp-label"><span aria-hidden="true">&#10003;</span> SECURE VERIFICATION</p>
        <h1 id="netcoderOtpHeading">Verify your number</h1>
        <p class="netcoder-otp-description">Enter the 6-digit code sent by SMS to <strong id="netcoderOtpPhoneDisplay">+91 ----------</strong>.</p>

        <label class="netcoder-otp-code-label" for="netcoderOtpDigit1">Verification code</label>
        <div class="netcoder-otp-inputs-grid" id="netcoderOtpInputs" aria-label="6-digit verification code">
          <input id="netcoderOtpDigit1" type="text" maxlength="1" inputmode="numeric" pattern="[0-9]*" aria-label="Digit 1" class="netcoder-otp-digit" data-index="0" autocomplete="one-time-code" autofocus>
          <input type="text" maxlength="1" inputmode="numeric" pattern="[0-9]*" aria-label="Digit 2" class="netcoder-otp-digit" data-index="1">
          <input type="text" maxlength="1" inputmode="numeric" pattern="[0-9]*" aria-label="Digit 3" class="netcoder-otp-digit" data-index="2">
          <input type="text" maxlength="1" inputmode="numeric" pattern="[0-9]*" aria-label="Digit 4" class="netcoder-otp-digit" data-index="3">
          <input type="text" maxlength="1" inputmode="numeric" pattern="[0-9]*" aria-label="Digit 5" class="netcoder-otp-digit" data-index="4">
          <input type="text" maxlength="1" inputmode="numeric" pattern="[0-9]*" aria-label="Digit 6" class="netcoder-otp-digit" data-index="5">
        </div>

        <div id="netcoderOtpStatus" class="netcoder-otp-status" style="display: none;" aria-live="polite"></div>
        <div id="netcoderOtpError" class="netcoder-otp-error" style="display: none;" role="alert"></div>
        <div id="netcoder-recaptcha-container"></div>

        <button type="button" id="netcoderVerifyOtpBtn" class="netcoder-otp-submit-btn" onclick="submitNetcoderOtp()">
          <span id="netcoderVerifyBtnSpinner" class="netcoder-otp-spinner" style="display: none;"></span>
          <span id="netcoderVerifyBtnText">Verify phone number</span>
          <span aria-hidden="true">&#8594;</span>
        </button>

        <div class="netcoder-otp-footer">
          <div id="netcoderResendWrap" style="display: none;">
            Didn't get a text? <button type="button" onclick="resendNetcoderOtp()">Resend code</button>
          </div>
          <div id="netcoderTimerWrap">Resend code in <strong id="netcoderOtpTimer">30</strong>s</div>
        </div>
        <p class="netcoder-otp-privacy">Your number is only used to secure your registration.</p>
      </div>
    </div>
  </section>
</div>

<style>
  @import url('https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&display=swap');

  .netcoder-otp-overlay {
    position: fixed;
    inset: 0;
    z-index: 999999;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 20px;
    overflow-y: auto;
    background: rgba(20, 29, 43, 0.42);
    -webkit-backdrop-filter: blur(5px);
    backdrop-filter: blur(5px);
    animation: netcoderOtpFadeIn 0.25s ease-out;
  }
  .netcoder-otp-backdrop {
    position: absolute;
    inset: 0;
    background: transparent;
  }
  .netcoder-otp-card {
    position: relative;
    display: grid;
    grid-template-columns: 40% 60%;
    width: min(860px, calc(100vw - 40px));
    min-height: 490px;
    max-height: calc(100dvh - 40px);
    overflow: hidden;
    background: #ffffff;
    border: 1px solid #e7ebf1;
    border-radius: 18px;
    box-shadow: 0 24px 75px rgba(24, 37, 58, 0.22);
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
  .netcoder-otp-visual-panel {
    position: relative;
    min-height: 490px;
    overflow: hidden;
    background: #192536;
  }
  .netcoder-otp-visual-panel > img {
    position: absolute;
    inset: 0;
    width: 100%;
    height: 100%;
    object-fit: cover;
    object-position: center;
    filter: saturate(0.88);
  }
  .netcoder-otp-visual-shade {
    position: absolute;
    inset: 0;
    background: linear-gradient(180deg, rgba(16, 27, 43, 0.12), rgba(16, 27, 43, 0.12) 35%, rgba(16, 27, 43, 0.88));
  }
  .netcoder-otp-visual-copy {
    position: absolute;
    left: 30px;
    right: 24px;
    bottom: 34px;
    color: #fff;
  }
  .netcoder-otp-visual-copy p {
    margin: 0 0 13px;
    color: #ffd1c7;
    font-size: 10px;
    font-weight: 800;
    letter-spacing: 0.14em;
  }
  .netcoder-otp-visual-copy h2 {
    margin: 0 0 15px;
    color: #fff;
    font-size: 26px;
    line-height: 1.24;
    letter-spacing: -0.6px;
  }
  .netcoder-otp-visual-copy span {
    color: rgba(255, 255, 255, 0.82);
    font-size: 12px;
  }
  .netcoder-otp-form-panel {
    position: relative;
    display: flex;
    align-items: center;
    justify-content: center;
    min-width: 0;
    padding: 48px 42px;
    background: #fff;
    font-family: 'DM Sans', Arial, sans-serif;
    color: #172033;
  }
  .netcoder-otp-form-content {
    width: 100%;
    max-width: 405px;
  }
  .netcoder-otp-close {
    position: absolute;
    top: 20px;
    right: 20px;
    display: grid;
    place-items: center;
    width: 34px;
    height: 34px;
    padding: 0;
    border: 1px solid #e2e7ee;
    border-radius: 9px;
    background: #fff;
    color: #718096;
    font: 22px/1 Arial, sans-serif;
    cursor: pointer;
    transition: background 0.15s, border-color 0.15s;
  }
  .netcoder-otp-close:hover {
    background: #f6f8fb;
    border-color: #cdd5e0;
  }
  .netcoder-otp-label {
    display: flex;
    align-items: center;
    gap: 8px;
    margin: 0 0 15px;
    color: #e84c37;
    font-size: 10px;
    font-weight: 800;
    letter-spacing: 0.11em;
  }
  .netcoder-otp-label span {
    display: grid;
    place-items: center;
    width: 20px;
    height: 20px;
    border-radius: 50%;
    background: #fff0ed;
    color: #eb513d;
    font-size: 12px;
    letter-spacing: 0;
  }
  .netcoder-otp-form-content h1 {
    margin: 0 0 10px;
    color: #172033;
    font-size: 27px;
    font-weight: 700;
    line-height: 1.2;
    letter-spacing: -0.8px;
  }
  .netcoder-otp-description {
    margin: 0 0 26px;
    color: #697589;
    font-size: 14px;
    line-height: 1.65;
  }
  .netcoder-otp-description strong {
    color: #273248;
    font-weight: 700;
  }
  .netcoder-otp-code-label {
    display: block;
    margin-bottom: 10px;
    color: #344055;
    font-size: 12px;
    font-weight: 700;
  }
  .netcoder-otp-inputs-grid {
    display: flex;
    justify-content: center;
    gap: 9px;
    margin-bottom: 12px;
  }
  .netcoder-otp-digit {
    width: calc((100% - 45px) / 6);
    min-width: 0;
    height: 52px;
    padding: 0;
    border: 1px solid #d6deea;
    border-radius: 9px;
    outline: none;
    background: #fff;
    color: #172033;
    text-align: center;
    font: 600 20px 'DM Sans', Arial, sans-serif;
    transition: border-color 0.16s, box-shadow 0.16s, background 0.16s;
  }
  .netcoder-otp-digit:focus {
    border-color: #f45a43;
    box-shadow: 0 0 0 3px rgba(244, 90, 67, 0.12);
  }
  .netcoder-otp-digit.is-filled {
    border-color: #f45a43;
    background: #fffaf9;
  }
  .netcoder-otp-status,
  .netcoder-otp-error {
    padding: 8px 10px;
    margin: 8px 0 12px;
    border-radius: 8px;
    font-size: 11px;
    line-height: 1.5;
  }
  .netcoder-otp-status {
    border: 1px solid #a7f3d0;
    background: #ecfdf5;
    color: #087c57;
  }
  .netcoder-otp-error {
    border: 1px solid #fecaca;
    background: #fef2f2;
    color: #c93434;
  }
  .netcoder-otp-submit-btn {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
    width: 100%;
    min-height: 49px;
    padding: 12px 18px;
    border: 0;
    border-radius: 9px;
    background: #f45138;
    color: #fff;
    font: 700 13px 'DM Sans', Arial, sans-serif;
    cursor: pointer;
    transition: background 0.16s, transform 0.16s;
  }
  .netcoder-otp-submit-btn:hover { background: #df432e; }
  .netcoder-otp-submit-btn:active { transform: translateY(1px); }
  .netcoder-otp-submit-btn:disabled {
    opacity: 0.65;
    cursor: not-allowed;
    transform: none;
  }
  .netcoder-otp-spinner {
    width: 16px;
    height: 16px;
    border: 2px solid #fff;
    border-top-color: transparent;
    border-radius: 50%;
    animation: netcoderOtpSpin 0.7s linear infinite;
  }
  @keyframes netcoderOtpSpin { to { transform: rotate(360deg); } }
  .netcoder-otp-footer {
    display: flex;
    justify-content: center;
    margin-top: 17px;
    padding-top: 15px;
    border-top: 1px solid #edf0f4;
    color: #7a8597;
    font-size: 12px;
  }
  .netcoder-otp-footer button {
    padding: 0;
    border: 0;
    background: transparent;
    color: #ed513b;
    font: 700 12px 'DM Sans', Arial, sans-serif;
    cursor: pointer;
  }
  .netcoder-otp-footer button:hover { text-decoration: underline; }
  .netcoder-otp-footer strong { color: #ea580c; }
  .netcoder-otp-privacy {
    margin: 19px 0 0;
    color: #a1a9b5;
    text-align: center;
    font-size: 10px;
  }
  .netcoder-otp-privacy::before {
    content: '\25c7';
    margin-right: 6px;
    color: #98a2b1;
  }
  @media (max-width: 680px) {
    .netcoder-otp-overlay { padding: 14px; }
    .netcoder-otp-card {
      grid-template-columns: minmax(0, 1fr);
      width: min(440px, calc(100vw - 28px));
      min-height: 0;
      max-height: calc(100dvh - 28px);
      overflow-y: auto;
      border-radius: 16px;
    }
    .netcoder-otp-visual-panel {
      min-height: 142px;
      height: 142px;
    }
    .netcoder-otp-visual-panel > img { object-position: center 42%; }
    .netcoder-otp-visual-shade {
      background: linear-gradient(90deg, rgba(16, 27, 43, 0.73), rgba(16, 27, 43, 0.2)), linear-gradient(0deg, rgba(16, 27, 43, 0.38), transparent);
    }
    .netcoder-otp-visual-copy {
      left: 20px;
      right: 20px;
      bottom: 17px;
    }
    .netcoder-otp-visual-copy p { margin-bottom: 5px; font-size: 9px; }
    .netcoder-otp-visual-copy h2 { margin-bottom: 0; font-size: 19px; line-height: 1.1; }
    .netcoder-otp-visual-copy span { display: none; }
    .netcoder-otp-form-panel { padding: 28px 22px 22px; }
    .netcoder-otp-close { top: 14px; right: 14px; width: 30px; height: 30px; }
    .netcoder-otp-label { margin-bottom: 10px; }
    .netcoder-otp-form-content h1 { font-size: 24px; }
    .netcoder-otp-description { margin-bottom: 21px; }
    .netcoder-otp-inputs-grid { gap: 7px; }
    .netcoder-otp-digit { width: calc((100% - 35px) / 6); height: 48px; }
    .netcoder-otp-privacy { margin-top: 16px; }
  }
  @media (max-width: 360px) {
    .netcoder-otp-inputs-grid { gap: 5px; }
    .netcoder-otp-digit { width: calc((100% - 25px) / 6); height: 43px; font-size: 18px; }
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
    let otpBodyLock = null;

    function lockOtpPageScroll() {
      if (otpBodyLock) return;
      const body = document.body;
      otpBodyLock = {
        scrollY: window.scrollY || window.pageYOffset,
        position: body.style.position,
        top: body.style.top,
        left: body.style.left,
        right: body.style.right,
        width: body.style.width
      };
      body.style.position = "fixed";
      body.style.top = `-${otpBodyLock.scrollY}px`;
      body.style.left = "0";
      body.style.right = "0";
      body.style.width = "100%";
    }

    function unlockOtpPageScroll() {
      if (!otpBodyLock) return;
      const body = document.body;
      const saved = otpBodyLock;
      otpBodyLock = null;
      body.style.position = saved.position;
      body.style.top = saved.top;
      body.style.left = saved.left;
      body.style.right = saved.right;
      body.style.width = saved.width;
      window.scrollTo(0, saved.scrollY);
    }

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
      if (modal) {
        lockOtpPageScroll();
        modal.style.display = "flex";
      }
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

      let userCredential = null;

      // 1. Verify with real Firebase confirmationResult
      if (confirmationResult && typeof confirmationResult.confirm === "function") {
        try {
          userCredential = await confirmationResult.confirm(otpCode);
        } catch (fbErr) {
          console.warn("Firebase code verification failed:", fbErr);
          showError("Invalid OTP code. Please enter the 6-digit code received on your phone.");
        }
      }

      if (userCredential && userCredential.user) {
        showStatus("Mobile number verified successfully!");
        setTimeout(function() {
          closeNetcoderOtpModal();
          if (typeof currentOnVerifiedCallback === "function") {
            currentOnVerifiedCallback(otpCode, true, userCredential);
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
      unlockOtpPageScroll();
    };

    document.addEventListener("keydown", function(event) {
      const modal = document.getElementById("netcoderOtpModal");
      if (event.key === "Escape" && modal && modal.style.display !== "none") {
        window.closeNetcoderOtpModal();
      }
    });

    // Initialize inputs when DOM is ready
    if (document.readyState === "loading") {
      document.addEventListener("DOMContentLoaded", setupOtpDigitInputs);
    } else {
      setupOtpDigitInputs();
    }
  })();
</script>
