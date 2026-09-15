/**
 * Netcoder Technology - Contact Page Form Controller & OTP Verification
 * Robust against full reloads and SPA transitions.
 */

(function () {
  "use strict";

  // ================= FIREBASE CONFIG & SAFE GETTER =================
  const contactFirebaseConfig = {
    apiKey: "AIzaSyDhOFNMp-SpfKo28_Dse2mNpSYigxyTwxU",
    authDomain: "contactform-netcoder-website.firebaseapp.com",
    projectId: "contactform-netcoder-website",
    storageBucket: "contactform-netcoder-website.firebasestorage.app",
    messagingSenderId: "121917397761",
    appId: "1:121917397761:web:2d75b1a46fd02f4d211900",
    measurementId: "G-7HQZTWRZJ4"
  };

  function getContactAuth() {
    if (typeof firebase === "undefined") return null;
    let app;
    try {
      if (Array.isArray(firebase.apps)) {
        app = firebase.apps.find(a => a.name === "contactApp");
        if (!app) {
          app = firebase.initializeApp(contactFirebaseConfig, "contactApp");
        }
      } else {
        app = firebase.app();
      }
    } catch (e) {
      app = (firebase.apps && firebase.apps.length > 0) ? firebase.apps[0] : null;
    }
    return app ? app.auth() : (firebase.auth ? firebase.auth() : null);
  }

  // ================= EMAILJS INIT =================
  function ensureEmailJS() {
    if (typeof emailjs !== "undefined" && typeof emailjs.init === "function") {
      try {
        emailjs.init("arbtZPAg8iH0kJRCt");
      } catch (e) {}
    }
  }

  // State variables
  let selectedService = "";
  let confirmationResult = null;
  let contactWebOtpAbortController = null;
  let resendTimer = null;

  // Helper: Set loading on button
  function setLoading(btn, isLoading, text = "") {
    if (!btn) return;
    btn.disabled = isLoading;
    btn.innerHTML = isLoading
      ? `<span class="loading"></span> ${text || "Please wait..."}`
      : btn.getAttribute("data-label") || btn.innerText;
  }

  // Helper: Set error message
  function setError(el, msg = "") {
    if (!el) return;
    el.innerText = msg;
  }

  // ================= SLIDE NAVIGATION =================
  window.goToSlide = function (num) {
    document.querySelectorAll(".form-slide").forEach(s => s.classList.remove("active"));
    const target = document.getElementById("slide" + num);
    if (target) target.classList.add("active");
    if (num !== 3 && contactWebOtpAbortController) {
      contactWebOtpAbortController.abort();
      contactWebOtpAbortController = null;
    }
  };

  // ================= VALIDATE SLIDE 1 =================
  window.validateSlide1 = function () {
    const educationType = document.getElementById("educationType");
    const typeError = document.getElementById("educationTypeError");
    const serviceError = document.getElementById("serviceError");

    setError(typeError, "");
    if (serviceError) setError(serviceError, "");

    const type = educationType ? educationType.value : "";
    if (!type) {
      setError(typeError, "Please select an option.");
      if (educationType) educationType.focus();
      return;
    }

    if (type === "services" && !selectedService) {
      if (serviceError) setError(serviceError, "Please select a service.");
      return;
    }

    window.goToSlide(2);
  };

  // ================= VALIDATE SLIDE 2 =================
  window.validateSlide2 = function () {
    const nameEl = document.getElementById("fullName");
    const phoneEl = document.getElementById("mobileNumber");
    const emailEl = document.getElementById("emailAddress");

    const nameErr = document.getElementById("fullNameError");
    const phoneErr = document.getElementById("mobileNumberError");
    const emailErr = document.getElementById("emailAddressError");

    setError(nameErr, "");
    setError(phoneErr, "");
    setError(emailErr, "");

    const name = nameEl ? nameEl.value.trim() : "";
    const phone = phoneEl ? phoneEl.value.trim().replace(/\D/g, "") : "";
    const email = emailEl ? emailEl.value.trim() : "";

    if (!name) {
      setError(nameErr, "Please enter your full name.");
      if (nameEl) nameEl.focus();
      return;
    }

    if (!/^[6-9]\d{9}$/.test(phone)) {
      setError(phoneErr, "Enter a valid 10-digit mobile number.");
      if (phoneEl) phoneEl.focus();
      return;
    }

    if (!/^\S+@\S+\.\S+$/.test(email)) {
      setError(emailErr, "Enter a valid email address.");
      if (emailEl) emailEl.focus();
      return;
    }

    window.goToSlide(3);
  };

  // Status Indicator helper
  function ensureContactStatusIndicator() {
    let indicator = document.querySelector(".otp-auto-status-indicator");
    if (!indicator) {
      indicator = document.createElement("div");
      indicator.className = "otp-auto-status-indicator";
      const errorMsgContainer = document.getElementById("otpError");
      if (errorMsgContainer && errorMsgContainer.parentNode) {
        errorMsgContainer.parentNode.insertBefore(indicator, errorMsgContainer);
      }
    }

    let overlay = document.querySelector(".otp-verify-overlay");
    if (!overlay) {
      overlay = document.createElement("div");
      overlay.className = "otp-verify-overlay";
      overlay.innerHTML = `
        <div class="loader-spinner"></div>
        <p>Verifying Code...</p>
      `;
      const container = document.querySelector(".otp-container");
      if (container) {
        container.appendChild(overlay);
      }
    }

    return indicator;
  }

  // WebOTP Listener
  function startContactWebOTPListener() {
    if (!("OTPCredential" in window)) return;

    if (contactWebOtpAbortController) {
      contactWebOtpAbortController.abort();
    }
    contactWebOtpAbortController = new AbortController();

    navigator.credentials
      .get({
        otp: { transport: ["sms"] },
        signal: contactWebOtpAbortController.signal
      })
      .then(otp => {
        const code = otp ? otp.code : null;
        if (code && code.length === 6) {
          const otpFields = document.querySelectorAll(".otp-input");
          otpFields.forEach((inp, idx) => {
            inp.value = code[idx] || "";
            inp.classList.add("filled");
          });
          const indicator = ensureContactStatusIndicator();
          indicator.className = "otp-auto-status-indicator verifying";
          indicator.innerHTML = '<span class="otp-spinner"></span> Auto-filling from SMS...';
          window.verifyOTP();
        }
      })
      .catch(err => {
        console.log("Contact WebOTP aborted/idle:", err);
      });
  }

  // Resend Timer
  function startResendTimer(sec = 30) {
    const timerWrap = document.getElementById("timerWrap");
    const resendWrap = document.getElementById("resendWrap");
    const timerEl = document.getElementById("timer");

    if (resendTimer) clearInterval(resendTimer);

    let t = sec;
    if (timerWrap) timerWrap.style.display = "inline";
    if (resendWrap) resendWrap.style.display = "none";
    if (timerEl) timerEl.textContent = t;

    resendTimer = setInterval(() => {
      t--;
      if (timerEl) timerEl.textContent = t;
      if (t <= 0) {
        clearInterval(resendTimer);
        if (timerWrap) timerWrap.style.display = "none";
        if (resendWrap) resendWrap.style.display = "inline";
      }
    }, 1000);
  }

  // ================= SEND OTP =================
  window.sendOTP = function () {
    const otpErrorEl = document.getElementById("otpError");
    const sendBtn = document.getElementById("sendBtn");
    setError(otpErrorEl, "");

    const phoneInput = document.getElementById("mobileNumber");
    const raw = phoneInput ? phoneInput.value.trim() : "";
    const clean = raw.replace(/\D/g, "");

    if (!/^[6-9]\d{9}$/.test(clean)) {
      setError(otpErrorEl, "Enter valid 10-digit mobile number in slide 2");
      return;
    }

    const phone = "+91" + clean;
    const auth = getContactAuth();
    if (!auth) {
      setError(otpErrorEl, "Authentication service is loading. Please try again in a moment.");
      return;
    }

    if (!window.recaptchaVerifier) {
      try {
        window.recaptchaVerifier = new firebase.auth.RecaptchaVerifier(
          "recaptcha-container",
          { size: "invisible" },
          auth.app
        );
      } catch (e) {
        console.warn("Invisible reCAPTCHA fallback:", e);
        window.recaptchaVerifier = new firebase.auth.RecaptchaVerifier(
          "recaptcha-container",
          { size: "normal" }
        );
      }
    }

    setLoading(sendBtn, true, "Sending OTP");

    auth
      .signInWithPhoneNumber(phone, window.recaptchaVerifier)
      .then(result => {
        confirmationResult = result;
        const otpFields = document.querySelectorAll(".otp-input");
        otpFields.forEach((i, idx) => {
          i.disabled = false;
          i.value = "";
          if (idx === 0) i.focus();
        });

        const indicator = ensureContactStatusIndicator();
        indicator.className = "otp-auto-status-indicator";
        indicator.innerHTML = "Waiting for code entry...";

        startContactWebOTPListener();

        setLoading(sendBtn, false, "Resend OTP");
        setError(otpErrorEl, "OTP sent successfully! Enter the 6-digit code.");
        startResendTimer(30);
      })
      .catch(err => {
        console.error("OTP SEND ERROR:", err);
        setError(otpErrorEl, err.message || "Failed to send OTP. Please check the number.");
        setLoading(sendBtn, false, "Send OTP");
        if (window.recaptchaVerifier) {
          try { window.recaptchaVerifier.clear(); } catch(e) {}
          window.recaptchaVerifier = null;
        }
      });
  };

  // ================= VERIFY OTP =================
  window.verifyOTP = function () {
    const otpErrorEl = document.getElementById("otpError");
    const verifyBtn = document.getElementById("verifyBtn");
    setError(otpErrorEl, "");

    const otpFields = document.querySelectorAll(".otp-input");
    let otp = "";
    otpFields.forEach(i => (otp += i.value.trim()));

    if (otp.length !== 6) {
      setError(otpErrorEl, "Please enter all 6 digits of the OTP");
      return;
    }

    if (!confirmationResult) {
      setError(otpErrorEl, "Please click Send OTP first");
      return;
    }

    const indicator = ensureContactStatusIndicator();
    indicator.className = "otp-auto-status-indicator verifying";
    indicator.innerHTML = '<span class="otp-spinner"></span> Auto-verifying OTP...';
    otpFields.forEach(input => input.classList.add("verifying"));

    const container = document.querySelector(".otp-container");
    if (container) container.classList.add("verifying-state");

    setLoading(verifyBtn, true, "Verifying OTP");

    confirmationResult
      .confirm(otp)
      .then(() => {
        setLoading(verifyBtn, false, "Verify OTP");
        setError(otpErrorEl, "");

        indicator.className = "otp-auto-status-indicator verified";
        indicator.innerHTML = '<span class="otp-verified-msg">✓ OTP Verified Successfully!</span>';

        if (container) container.classList.remove("verifying-state");

        otpFields.forEach(input => {
          input.classList.remove("verifying");
          input.classList.add("verified");
        });

        if (contactWebOtpAbortController) {
          contactWebOtpAbortController.abort();
          contactWebOtpAbortController = null;
        }

        // Show success slide
        setTimeout(() => {
          document.querySelectorAll(".form-slide").forEach(s => s.classList.remove("active"));
          const s4 = document.getElementById("slide4");
          if (s4) s4.classList.add("active");
        }, 800);

        // Clear captcha
        if (window.recaptchaVerifier) {
          try { window.recaptchaVerifier.clear(); } catch (e) {}
          window.recaptchaVerifier = null;
        }

        // Send Email via EmailJS in background
        const data = {
          name: document.getElementById("fullName")?.value || "",
          phone: document.getElementById("mobileNumber")?.value || "",
          email: document.getElementById("emailAddress")?.value || "",
          address: document.getElementById("address")?.value || "",
          message: document.getElementById("message")?.value || "",
          type: document.getElementById("educationType")?.value || "",
          course: document.getElementById("courseSelect")?.value || "",
          training_type: document.getElementById("trainingType")?.value || "",
          training_tech: document.getElementById("trainingTech")?.value || "",
          online_course: document.getElementById("onlineCourseSelect")?.value || "",
          service: selectedService || ""
        };

        if (typeof emailjs !== "undefined") {
          emailjs
            .send("service_fall03r", "template_xlpq3cw", data)
            .then(() => console.log("Contact email sent successfully"))
            .catch(err => console.error("Email send failed:", err));
        }

        // Start countdown redirect
        startRedirect();
      })
      .catch(err => {
        console.error("VERIFY ERROR:", err);
        setError(otpErrorEl, "Invalid or expired OTP. Please try again.");
        setLoading(verifyBtn, false, "Verify OTP");

        if (container) container.classList.remove("verifying-state");

        indicator.className = "otp-auto-status-indicator";
        indicator.innerHTML = '<span style="color:#ff5532; font-weight:600;">✗ Invalid OTP. Please try again.</span>';
        otpFields.forEach(input => input.classList.remove("verifying"));
      });
  };

  // Redirect after success: redirect to '/' cleanly
  function startRedirect() {
    let time = 5;
    const el = document.querySelector(".countdown");
    const t = setInterval(() => {
      time--;
      if (el) el.textContent = time;
      if (time <= 0) {
        clearInterval(t);
        window.location.replace("/");
      }
    }, 1000);
  }

  window.resendOTP = function () {
    const sendBtn = document.getElementById("sendBtn");
    if (sendBtn) sendBtn.click();
  };

  // ================= MAIN CONTACT FORM INITIALIZER =================
  window.initContactForm = function () {
    const contactForm = document.querySelector(".contact-form-container");
    if (!contactForm) return;

    ensureEmailJS();

    // Reset state
    confirmationResult = null;
    selectedService = "";

    // Service Select buttons
    const serviceBtns = contactForm.querySelectorAll(".service-btn");
    serviceBtns.forEach(btn => {
      btn.onclick = function () {
        serviceBtns.forEach(b => b.classList.remove("selected"));
        this.classList.add("selected");
        selectedService = this.dataset.service;
        const serviceError = document.getElementById("serviceError");
        if (serviceError) setError(serviceError, "");
      };
    });

    // Education Type switcher
    const educationType = document.getElementById("educationType");
    if (educationType) {
      educationType.onchange = function () {
        ["regularCoursesSection", "industrialSection", "servicesSection", "onlineCoursesSection"].forEach(id => {
          const el = document.getElementById(id);
          if (el) el.style.display = "none";
        });

        if (this.value === "regular") {
          const reg = document.getElementById("regularCoursesSection");
          if (reg) reg.style.display = "block";
        } else if (this.value === "industrial") {
          const ind = document.getElementById("industrialSection");
          if (ind) ind.style.display = "block";
        } else if (this.value === "services") {
          const srv = document.getElementById("servicesSection");
          if (srv) srv.style.display = "block";
        } else if (this.value === "online") {
          const onl = document.getElementById("onlineCoursesSection");
          if (onl) onl.style.display = "block";
        }
      };
    }

    // OTP Inputs setup
    const otpInputs = contactForm.querySelectorAll(".otp-input");
    otpInputs.forEach((input, index) => {
      input.oninput = function () {
        this.value = this.value.replace(/[^0-9]/g, "");
        if (this.value.length === 1 && index < otpInputs.length - 1) {
          otpInputs[index + 1].focus();
        }
        const allFilled = Array.from(otpInputs).every(inp => inp.value.trim().length === 1);
        if (allFilled && confirmationResult) {
          setTimeout(() => {
            window.verifyOTP();
          }, 250);
        }
      };

      input.onkeydown = function (e) {
        if (e.key === "Backspace" && !this.value && index > 0) {
          otpInputs[index - 1].focus();
        }
      };

      input.onpaste = function (e) {
        e.preventDefault();
        const pasted = (e.clipboardData || window.clipboardData).getData("text").trim();
        if (/^\d{6}$/.test(pasted)) {
          otpInputs.forEach((inp, idx) => {
            inp.value = pasted[idx] || "";
            inp.classList.add("filled");
          });
          if (otpInputs[5]) otpInputs[5].focus();
          if (confirmationResult) {
            setTimeout(() => {
              window.verifyOTP();
            }, 250);
          }
        }
      };
    });
  };

  // Safe bootstrap on direct load, reload, and SPA navigation
  if (document.readyState === "loading") {
    document.addEventListener("DOMContentLoaded", window.initContactForm);
  } else {
    window.initContactForm();
  }
  document.addEventListener("spa:navigated", window.initContactForm);

})();
