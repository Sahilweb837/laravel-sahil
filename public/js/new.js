
document.addEventListener("DOMContentLoaded", () => {

  // ================= MOBILE MENU =================
  const openMenu = document.getElementById("openMenu");
  const closeMenu = document.getElementById("closeMenu");
  const mobileMenu = document.getElementById("mobileMenu");
  const sideOverlay = document.getElementById("sideOverlay");

  function closeSidebar() {
    if (mobileMenu) mobileMenu.classList.remove("active");
    if (sideOverlay) sideOverlay.classList.remove("active");
    document.body.style.overflow = "";
  }

  if (openMenu && mobileMenu) {
    openMenu.addEventListener("click", () => {
      mobileMenu.classList.add("active");
      if (sideOverlay) sideOverlay.classList.add("active");
      document.body.style.overflow = "hidden";
    });
  }

  if (closeMenu && mobileMenu) {
    closeMenu.addEventListener("click", closeSidebar);
  }
  if (sideOverlay) {
    sideOverlay.addEventListener("click", closeSidebar);
  }

  // ================= MOBILE DROPDOWN (ACCORDION) =================
  const sideItems = document.querySelectorAll(".side-item");

  sideItems.forEach(item => {
    item.addEventListener("click", (e) => {

      // prevent closing when clicking links inside dropdown
      if (e.target.tagName === "A") return;

      // close other dropdowns
      sideItems.forEach(other => {
        if (other !== item) {
          other.classList.remove("active");
        }
      });

      // toggle current dropdown
      item.classList.toggle("active");
    });
  });

});

// ================= INITIALIZATION =================

// ================= GLOBAL =================
let selectedService = "";
let confirmationResult = null;
let isOtpVerified = false;

const otpInputs = document.querySelectorAll(".otp-input");

// ================= SLIDE CONTROL =================
window.goToSlide = function (num) {
    document.querySelectorAll(".form-slide").forEach(s => s.classList.remove("active"));
    const target = document.getElementById("slide" + num);
    if (target) target.classList.add("active");
    if (num !== 3) {
      if (typeof contactWebOtpAbortController !== "undefined" && contactWebOtpAbortController) {
        contactWebOtpAbortController.abort();
        contactWebOtpAbortController = null;
      }
    }
};

// ================= TYPE CHANGE =================
const educationType = document.getElementById("educationType");

if (educationType) {
    educationType.addEventListener("change", function () {

        ["regularCoursesSection", "industrialSection", "servicesSection", "onlineCoursesSection"]
            .forEach(id => {
                const el = document.getElementById(id);
                if (el) el.style.display = "none";
            });

        if (this.value === "regular" && document.getElementById("regularCoursesSection")) document.getElementById("regularCoursesSection").style.display = "block";
        if (this.value === "industrial" && document.getElementById("industrialSection")) document.getElementById("industrialSection").style.display = "block";
        if (this.value === "services" && document.getElementById("servicesSection")) document.getElementById("servicesSection").style.display = "block";
        if (this.value === "online" && document.getElementById("onlineCoursesSection")) document.getElementById("onlineCoursesSection").style.display = "block";
    });
}

// ================= SERVICE SELECT =================
document.querySelectorAll(".service-btn").forEach(btn => {
    btn.addEventListener("click", function () {
        document.querySelectorAll(".service-btn").forEach(b => b.classList.remove("selected"));
        this.classList.add("selected");
        selectedService = this.dataset.service;
    });
});

// ================= VALIDATE SLIDE 1 =================
window.validateSlide1 = function () {
    const eduType = document.getElementById("educationType");
    let type = eduType ? eduType.value : "";

    if (!type) {
        alert("Please select type");
        return;
    }

    if (type === "services" && !selectedService) {
        alert("Please select a service");
        return;
    }

    goToSlide(2);
};

// ================= VALIDATE SLIDE 2 =================
window.validateSlide2 = function () {

    let name = document.getElementById("fullName").value.trim();
    let phone = document.getElementById("mobileNumber").value.trim();
    let email = document.getElementById("emailAddress").value.trim();

    if (!name) return alert("Enter name");

    if (!/^[6-9]\d{9}$/.test(phone)) {
        return alert("Enter valid 10 digit number");
    }

    if (!/^\S+@\S+\.\S+$/.test(email)) {
        return alert("Enter valid email");
    }

    goToSlide(3);
};

// ================= FIREBASE =================
const firebaseConfig = {
  apiKey: "AIzaSyDhOFNMp-SpfKo28_Dse2mNpSYigxyTwxU",
  authDomain: "contactform-netcoder-website.firebaseapp.com",
  projectId: "contactform-netcoder-website",
  storageBucket: "contactform-netcoder-website.firebasestorage.app",
  messagingSenderId: "121917397761",
  appId: "1:121917397761:web:2d75b1a46fd02f4d211900",
  measurementId: "G-7HQZTWRZJ4"
};

function ensureFirebaseInitialized() {
  if (typeof firebase === "undefined") return false;
  if (!firebase.apps || !firebase.apps.length) {
    firebase.initializeApp(firebaseConfig);
  }
  return true;
}

ensureFirebaseInitialized();

// ================= AUTOMATED STATUS & WEBOTP HELPERS =================
let contactWebOtpAbortController = null;

function ensureContactStatusIndicator() {
  let indicator = document.querySelector(".otp-auto-status-indicator");
  if (!indicator) {
    indicator = document.createElement("div");
    indicator.className = "otp-auto-status-indicator";
    const errorMsgContainer = document.getElementById("otpError");
    if (errorMsgContainer) {
      errorMsgContainer.parentNode.insertBefore(indicator, errorMsgContainer);
    }
  }

  // Ensure loader overlay exists inside the contact OTP container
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

function startContactWebOTPListener() {
  if (!('OTPCredential' in window)) {
    console.log('WebOTP API not supported in this browser.');
    return;
  }
  
  if (contactWebOtpAbortController) {
    contactWebOtpAbortController.abort();
  }
  
  contactWebOtpAbortController = new AbortController();
  
  navigator.credentials.get({
    otp: { transport: ['sms'] },
    signal: contactWebOtpAbortController.signal
  }).then(otp => {
    const code = otp.code;
    if (code && code.length === 6) {
      const otpFields = document.querySelectorAll(".otp-input");
      otpFields.forEach((inp, idx) => {
        inp.value = code[idx] || "";
        inp.classList.add('filled');
      });
      const indicator = ensureContactStatusIndicator();
      indicator.className = 'otp-auto-status-indicator verifying';
      indicator.innerHTML = '<span class="otp-spinner"></span> Auto-filling from SMS...';
      window.verifyOTP();
    }
  }).catch(err => {
    console.log('Contact WebOTP closed or failed:', err);
  });
}

// ================= SEND OTP =================
window.sendOTP = function () {
  setError(otpErrorEl, "");
  ensureFirebaseInitialized();

  const raw = document.getElementById("mobileNumber").value.trim();
  const clean = raw.replace(/\D/g, "");

  if (!/^[6-9]\d{9}$/.test(clean)) {
    setError(otpErrorEl, "Enter valid 10-digit number");
    return;
  }

  const phone = "+91" + clean;

  // Prevent multiple captcha instances
  if (!window.recaptchaVerifier) {
    window.recaptchaVerifier = new firebase.auth.RecaptchaVerifier(
      "recaptcha-container",
      { size: "normal" }
    );
  }

  setLoading(sendBtn, true, "Sending OTP");

  firebase.auth().signInWithPhoneNumber(phone, window.recaptchaVerifier)
    .then(result => {
      confirmationResult = result;
      // enable OTP inputs
      const otpFields = document.querySelectorAll(".otp-input");
      otpFields.forEach((i, idx) => {
        i.disabled = false;
        i.value = "";
        if (idx === 0) i.focus();
      });

      // Show status indicator instead of verify button
      const indicator = ensureContactStatusIndicator();
      indicator.className = "otp-auto-status-indicator";
      indicator.innerHTML = 'Waiting for code entry...';

      // Start WebOTP Listener
      startContactWebOTPListener();

      setLoading(sendBtn, false, "Send OTP");
      setError(otpErrorEl, "OTP sent successfully. Enter the 6-digit code.");
      startResendTimer(30);
    })
    .catch(err => {
      console.error("OTP SEND ERROR:", err);
      setError(otpErrorEl, err.message || "Failed to send OTP");
      setLoading(sendBtn, false, "Send OTP");
      if (window.recaptchaVerifier) {
        window.recaptchaVerifier.clear();
        window.recaptchaVerifier = null;
      }
    });
};
// ================= VERIFY OTP =================
window.verifyOTP = function () {
  setError(otpErrorEl, "");

  const otpFields = document.querySelectorAll(".otp-input");
  let otp = "";
  otpFields.forEach(i => otp += i.value.trim());

  if (otp.length !== 6) {
    setError(otpErrorEl, "Enter complete 6-digit OTP");
    return;
  }

  if (!confirmationResult) {
    setError(otpErrorEl, "Send OTP first");
    return;
  }

  const indicator = ensureContactStatusIndicator();
  indicator.className = "otp-auto-status-indicator verifying";
  indicator.innerHTML = '<span class="otp-spinner"></span> Auto-verifying OTP...';
  otpFields.forEach(input => input.classList.add('verifying'));

  const container = document.querySelector(".otp-container");
  if (container) {
    container.classList.add("verifying-state");
  }

  const verifyBtn = document.getElementById("verifyBtn");
  setLoading(verifyBtn, true, "Verifying OTP");

  confirmationResult.confirm(otp)
    .then(() => {
      setLoading(verifyBtn, false, "Verify OTP");
      setError(otpErrorEl, "");

      indicator.className = "otp-auto-status-indicator verified";
      indicator.innerHTML = '<span class="otp-verified-msg">✓ OTP Verified Successfully!</span>';
      
      if (container) {
        container.classList.remove("verifying-state");
      }

      otpFields.forEach(input => {
        input.classList.remove('verifying');
        input.classList.add('verified');
      });

      if (contactWebOtpAbortController) {
        contactWebOtpAbortController.abort();
        contactWebOtpAbortController = null;
      }
      
      //  Show success slide immediately
      setTimeout(() => {
        document.querySelectorAll(".form-slide").forEach(s => s.classList.remove("active"));
        document.getElementById("slide4").classList.add("active");
      }, 1000);

      // 🧹 Clear captcha instance
      if (window.recaptchaVerifier) {
        window.recaptchaVerifier.clear();
        window.recaptchaVerifier = null;
      }

      //  Send Email in background
      const data = {
        name: document.getElementById("fullName").value,
        phone: document.getElementById("mobileNumber").value,
        email: document.getElementById("emailAddress").value,
        address: document.getElementById("address").value,
        message: document.getElementById("message").value,
        type: document.getElementById("educationType").value,
        course: document.getElementById("courseSelect")?.value || "",
        training_type: document.getElementById("trainingType")?.value || "",
        training_tech: document.getElementById("trainingTech")?.value || "",
        online_course: document.getElementById("onlineCourseSelect")?.value || "",
        service: selectedService || ""
      };

      emailjs.send("service_fall03r", "template_xlpq3cw", data)
        .then(() => console.log("Email sent"))
        .catch(err => console.error("Email failed", err));

      //  Redirect (safe)
      startRedirect();
    })
    .catch(err => {
      console.error("VERIFY ERROR:", err);
      setError(otpErrorEl, "Invalid or expired OTP. Please try again.");
      setLoading(verifyBtn, false, "Verify OTP");

      if (container) {
        container.classList.remove("verifying-state");
      }

      indicator.className = "otp-auto-status-indicator";
      indicator.innerHTML = '<span style="color:#ff5532; font-weight:600;">✗ Invalid OTP. Please try again.</span>';
      otpFields.forEach(input => input.classList.remove('verifying'));
    });
};
// ================= EMAILJS INIT =================
emailjs.init("arbtZPAg8iH0kJRCt");

// ================= OTP INPUTS SETUP =================
verifyBtn = document.getElementById("verifyBtn");
if (verifyBtn) {
  verifyBtn.style.display = "none";
}

// ================= OTP INPUT AUTO =================
otpInputs.forEach((input, index) => {
    input.addEventListener("input", function () {
        // Allow only digits
        this.value = this.value.replace(/[^0-9]/g, "");
        
        if (this.value.length === 1 && index < otpInputs.length - 1) {
            otpInputs[index + 1].focus();
        }

        // Check if all 6 digits are filled
        const allFilled = Array.from(otpInputs).every(inp => inp.value.trim().length === 1 && /^\d$/.test(inp.value.trim()));
        
        if (allFilled && confirmationResult) {
            // Auto-verify OTP when all digits are entered
            setTimeout(() => {
                window.verifyOTP();
            }, 300);
        }
    });

    input.addEventListener("keydown", function (e) {
        if (e.key === "Backspace" && !this.value && index > 0) {
            otpInputs[index - 1].focus();
        }
    });

    input.addEventListener("paste", function (e) {
        e.preventDefault();
        const pasted = (e.clipboardData || window.clipboardData).getData("text").trim();
        if (/^\d{6}$/.test(pasted)) {
            otpInputs.forEach((inp, idx) => {
                inp.value = pasted[idx];
                inp.classList.add('filled');
            });
            otpInputs[5].focus();
            if (confirmationResult) {
                setTimeout(() => {
                    window.verifyOTP();
                }, 300);
            }
        }
    });
});

// ================= END INITIALIZATION =================

function startRedirect() {
  let time = 5;
  const el = document.querySelector(".countdown");

  const t = setInterval(() => {
    time--;
    if (el) el.textContent = time;

    if (time <= 0) {
      clearInterval(t);
      // Use replace to avoid back navigation to form
      window.location.replace("index.html"); // change if needed
    }
  }, 1000);
}
// ===== Buttons & helpers =====
var sendBtn = document.getElementById("sendBtn");
var verifyBtn = document.getElementById("verifyBtn");
var otpErrorEl = document.getElementById("otpError");

function setLoading(btn, isLoading, text = "") {
  if (!btn) return;
  btn.disabled = isLoading;
  btn.innerHTML = isLoading
    ? `<span class="loading"></span> ${text || "Please wait..."}`
    : btn.getAttribute("data-label") || btn.innerText;
}

function setError(el, msg = "") {
  if (!el) return;
  el.innerText = msg;
}

let resendTimer = null;
function startResendTimer(sec = 30) {
  const timerWrap = document.getElementById("timerWrap");
  const resendWrap = document.getElementById("resendWrap");
  const timerEl = document.getElementById("timer");

  let t = sec;
  timerWrap.style.display = "inline";
  resendWrap.style.display = "none";
  timerEl.textContent = t;

  resendTimer = setInterval(() => {
    t--;
    timerEl.textContent = t;
    if (t <= 0) {
      clearInterval(resendTimer);
      timerWrap.style.display = "none";
      resendWrap.style.display = "inline";
    }
  }, 1000);
}

window.resendOTP = function () {
  if (sendBtn) sendBtn.click();
};
