/**
 * Netcoder Technology - Contact Page Form Controller & OTP Verification
 * Simulated OTP (no Firebase) with AUTO-VERIFY on 6-digit entry.
 * Test OTP: 123456
 */
(function () {
  "use strict";

  function ensureEmailJS() {
    if (typeof emailjs !== "undefined" && typeof emailjs.init === "function") {
      try { emailjs.init("arbtZPAg8iH0kJRCt"); } catch (e) {}
    }
  }

  let selectedService = "";
  let otpSent = false;
  let isVerifying = false;
  let resendTimerInterval = null;
  const DEMO_OTP = "123456";

  function setError(el, msg) {
    if (el) { el.innerText = msg || ""; }
  }

  window.goToSlide = function (num) {
    document.querySelectorAll(".form-slide").forEach(function(s) { s.classList.remove("active"); });
    var target = document.getElementById("slide" + num);
    if (target) target.classList.add("active");
  };

  window.validateSlide1 = function () {
    var educationType = document.getElementById("educationType");
    var typeError = document.getElementById("educationTypeError");
    var serviceError = document.getElementById("serviceError");
    setError(typeError); if (serviceError) setError(serviceError);
    var type = educationType ? educationType.value : "";
    if (!type) { setError(typeError, "Please select an option."); if (educationType) educationType.focus(); return; }
    if (type === "services" && !selectedService) { if (serviceError) setError(serviceError, "Please select a service."); return; }
    window.goToSlide(2);
  };

  window.validateSlide2 = function () {
    var nameEl  = document.getElementById("fullName");
    var phoneEl = document.getElementById("mobileNumber");
    var emailEl = document.getElementById("emailAddress");
    var nameErr  = document.getElementById("fullNameError");
    var phoneErr = document.getElementById("mobileNumberError");
    var emailErr = document.getElementById("emailAddressError");
    setError(nameErr); setError(phoneErr); setError(emailErr);
    var name  = nameEl  ? nameEl.value.trim()  : "";
    var phone = phoneEl ? phoneEl.value.trim().replace(/\D/g, "") : "";
    var email = emailEl ? emailEl.value.trim()  : "";
    if (!name) { setError(nameErr, "Please enter your full name."); if (nameEl) nameEl.focus(); return; }
    if (!/^[6-9]\d{9}$/.test(phone)) { setError(phoneErr, "Enter a valid 10-digit mobile number."); if (phoneEl) phoneEl.focus(); return; }
    if (!/^\S+@\S+\.\S+$/.test(email)) { setError(emailErr, "Enter a valid email address."); if (emailEl) emailEl.focus(); return; }
    otpSent = false; isVerifying = false;
    var otpInputs = document.querySelectorAll(".otp-input");
    otpInputs.forEach(function(inp) { inp.value = ""; inp.disabled = true; inp.classList.remove("filled","verifying","verified","otp-error"); });
    var sendBtn = document.getElementById("sendBtn");
    if (sendBtn) { sendBtn.disabled = false; sendBtn.innerHTML = sendBtn.getAttribute("data-label") || "Send OTP"; }
    setError(document.getElementById("otpError"));
    window.goToSlide(3);
  };

  window.sendOTP = function () {
    var otpErrorEl = document.getElementById("otpError");
    var sendBtn    = document.getElementById("sendBtn");
    setError(otpErrorEl);
    var phoneEl = document.getElementById("mobileNumber");
    var phone   = phoneEl ? phoneEl.value.trim().replace(/\D/g, "") : "";
    if (!/^[6-9]\d{9}$/.test(phone)) { setError(otpErrorEl, "Please go back and enter a valid 10-digit mobile number."); return; }
    if (sendBtn) { sendBtn.disabled = true; sendBtn.innerHTML = '<span class="loading"></span> Sending OTP...'; }
    setTimeout(function() {
      otpSent = true;
      var otpInputs = document.querySelectorAll(".otp-input");
      otpInputs.forEach(function(inp, idx) { inp.disabled = false; inp.value = ""; inp.classList.remove("filled","verifying","verified","otp-error"); if (idx === 0) inp.focus(); });
      if (otpErrorEl) { otpErrorEl.innerText = "OTP sent to +91 " + phone + "  (Use 123456 for testing)"; otpErrorEl.style.color = "#22c55e"; }
      if (sendBtn) { sendBtn.disabled = false; sendBtn.innerHTML = "Resend OTP"; }
      startResendTimer(30);
    }, 1200);
  };

  function checkAutoVerify() {
    if (!otpSent || isVerifying) return;
    var otpInputs = document.querySelectorAll(".otp-input");
    var allFilled = Array.prototype.every.call(otpInputs, function(inp) { return inp.value.trim().length === 1; });
    if (allFilled) { setTimeout(window.verifyOTP, 300); }
  }

  window.verifyOTP = function () {
    if (isVerifying) return;
    var otpErrorEl = document.getElementById("otpError");
    var verifyBtn  = document.getElementById("verifyBtn");
    if (otpErrorEl) { otpErrorEl.innerText = ""; otpErrorEl.style.color = "#ef4444"; }
    var otpInputs = document.querySelectorAll(".otp-input");
    var otp = "";
    otpInputs.forEach(function(i) { otp += i.value.trim(); });
    if (otp.length !== 6) { setError(otpErrorEl, "Please enter all 6 digits of the OTP."); return; }
    if (!otpSent) { setError(otpErrorEl, "Please click Send OTP first."); return; }
    isVerifying = true;
    otpInputs.forEach(function(inp) { inp.classList.add("verifying"); });
    if (verifyBtn) { verifyBtn.disabled = true; verifyBtn.innerHTML = '<span class="loading"></span> Verifying...'; }
    if (otpErrorEl) { otpErrorEl.innerText = "Auto-verifying OTP..."; otpErrorEl.style.color = "#64748b"; }
    setTimeout(function() {
      if (otp === DEMO_OTP) {
        otpInputs.forEach(function(inp) { inp.classList.remove("verifying"); inp.classList.add("verified"); });
        if (otpErrorEl) { otpErrorEl.innerText = "OTP Verified Successfully!"; otpErrorEl.style.color = "#22c55e"; }
        if (verifyBtn) { verifyBtn.disabled = false; verifyBtn.innerHTML = "Verified"; }
        sendContactEmail();
        setTimeout(function() { window.goToSlide(4); startRedirect(); }, 800);
      } else {
        isVerifying = false;
        otpInputs.forEach(function(inp) { inp.classList.remove("verifying"); inp.classList.add("otp-error"); inp.value = ""; });
        if (otpInputs[0]) otpInputs[0].focus();
        if (otpErrorEl) { otpErrorEl.innerText = "Invalid OTP. Please try again. (Use 123456)"; otpErrorEl.style.color = "#ef4444"; }
        if (verifyBtn) { verifyBtn.disabled = false; verifyBtn.innerHTML = verifyBtn.getAttribute("data-label") || "Verify OTP"; }
        setTimeout(function() { otpInputs.forEach(function(inp) { inp.classList.remove("otp-error"); }); }, 1000);
      }
    }, 800);
  };

  function sendContactEmail() {
    ensureEmailJS();
    if (typeof emailjs === "undefined") return;
    var data = {
      name:           (document.getElementById("fullName") || {}).value || "",
      phone:          (document.getElementById("mobileNumber") || {}).value || "",
      email:          (document.getElementById("emailAddress") || {}).value || "",
      address:        (document.getElementById("address") || {}).value || "",
      message:        (document.getElementById("message") || {}).value || "",
      type:           (document.getElementById("educationType") || {}).value || "",
      course:         (document.getElementById("courseSelect") || {}).value || "",
      training_type:  (document.getElementById("trainingType") || {}).value || "",
      training_tech:  (document.getElementById("trainingTech") || {}).value || "",
      online_course:  (document.getElementById("onlineCourseSelect") || {}).value || "",
      service:        selectedService || ""
    };
    emailjs.send("service_fall03r", "template_xlpq3cw", data)
      .then(function() { console.log("Contact email sent."); })
      .catch(function(err) { console.error("Email failed:", err); });
  }

  window.resendOTP = function () { otpSent = false; isVerifying = false; window.sendOTP(); };

  function startResendTimer(sec) {
    var timerWrap  = document.getElementById("timerWrap");
    var resendWrap = document.getElementById("resendWrap");
    var timerEl    = document.getElementById("timer");
    if (resendTimerInterval) clearInterval(resendTimerInterval);
    var t = sec;
    if (timerWrap)  timerWrap.style.display  = "inline";
    if (resendWrap) resendWrap.style.display  = "none";
    if (timerEl)    timerEl.textContent = t;
    resendTimerInterval = setInterval(function() {
      t--;
      if (timerEl) timerEl.textContent = t;
      if (t <= 0) {
        clearInterval(resendTimerInterval);
        if (timerWrap)  timerWrap.style.display  = "none";
        if (resendWrap) resendWrap.style.display  = "inline";
      }
    }, 1000);
  }

  function startRedirect() {
    var time = 5;
    var el = document.querySelector(".countdown");
    var t = setInterval(function() {
      time--;
      if (el) el.textContent = time;
      if (time <= 0) { clearInterval(t); window.location.replace("/"); }
    }, 1000);
  }

  window.initContactForm = function () {
    var contactForm = document.querySelector(".contact-form-container");
    if (!contactForm) return;
    ensureEmailJS();
    selectedService = ""; otpSent = false; isVerifying = false;

    var serviceBtns = contactForm.querySelectorAll(".service-btn");
    serviceBtns.forEach(function(btn) {
      btn.onclick = function() {
        serviceBtns.forEach(function(b) { b.classList.remove("selected"); });
        this.classList.add("selected");
        selectedService = this.dataset.service;
        setError(document.getElementById("serviceError"));
      };
    });

    var educationType = document.getElementById("educationType");
    if (educationType) {
      educationType.onchange = function() {
        ["regularCoursesSection","industrialSection","servicesSection","onlineCoursesSection"].forEach(function(id) {
          var el = document.getElementById(id);
          if (el) el.style.display = "none";
        });
        var map = { regular:"regularCoursesSection", industrial:"industrialSection", services:"servicesSection", online:"onlineCoursesSection" };
        var target = map[this.value];
        if (target) { var el = document.getElementById(target); if (el) el.style.display = "block"; }
      };
    }

    var mobileInput = document.getElementById("mobileNumber");
    if (mobileInput) {
      mobileInput.addEventListener("input", function() { this.value = this.value.replace(/[^0-9]/g,"").slice(0,10); });
    }

    var otpInputs = contactForm.querySelectorAll(".otp-input");
    otpInputs.forEach(function(input, index) {
      input.addEventListener("input", function() {
        this.value = this.value.replace(/[^0-9]/g,"").slice(0,1);
        if (this.value) {
          this.classList.add("filled");
          if (index < otpInputs.length - 1) otpInputs[index + 1].focus();
        } else {
          this.classList.remove("filled");
        }
        checkAutoVerify();
      });
      input.addEventListener("keydown", function(e) {
        if (e.key === "Backspace" && !this.value && index > 0) {
          otpInputs[index - 1].value = "";
          otpInputs[index - 1].classList.remove("filled");
          otpInputs[index - 1].focus();
        }
      });
      input.addEventListener("paste", function(e) {
        e.preventDefault();
        var pasted = (e.clipboardData || window.clipboardData).getData("text").replace(/[^0-9]/g,"").slice(0,6);
        pasted.split("").forEach(function(ch, i) {
          if (otpInputs[i]) { otpInputs[i].value = ch; otpInputs[i].classList.add("filled"); }
        });
        var last = Math.min(pasted.length, otpInputs.length - 1);
        otpInputs[last].focus();
        if (pasted.length === 6) setTimeout(checkAutoVerify, 100);
      });
    });
  };

  if (document.readyState === "loading") {
    document.addEventListener("DOMContentLoaded", window.initContactForm);
  } else {
    window.initContactForm();
  }
  document.addEventListener("spa:navigated", window.initContactForm);
})();
