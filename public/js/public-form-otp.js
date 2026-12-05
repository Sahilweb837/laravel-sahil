(function () {
  "use strict";

  const otpModal = document.getElementById("netcoderOtpModal");
  if (!otpModal) return;

  // Keep the fixed dialog outside page wrappers that may clip or transform it.
  if (otpModal.parentElement !== document.body) {
    document.body.appendChild(otpModal);
  }

  const phoneSelector = [
    'input[type="tel"]:not([type="hidden"]):not(:disabled)',
    'input[name*="phone" i]:not([type="hidden"]):not(:disabled)',
    'input[name*="mobile" i]:not([type="hidden"]):not(:disabled)',
    'input[id*="phone" i]:not([type="hidden"]):not(:disabled)',
    'input[id*="mobile" i]:not([type="hidden"]):not(:disabled)',
    'input[name="number" i]:not([type="hidden"]):not(:disabled)',
    'input[id="number" i]:not([type="hidden"]):not(:disabled)'
  ].join(",");

  const existingOtpForms = new Set([
    "bookDemoForm",       // DemoClass.js owns this OTP flow.
    "pageRegistrationForm", // Industrial training has its own OTP modal.
    "otpForm",            // Login / registration verifies before submit.
    "camSignInForm",
    "camCreateForm",
    "campusLeadForm"      // This form opens the Book Demo flow; it does not submit a lead.
  ]);
  const verifiedPhoneByForm = new WeakMap();

  function getPhoneDigits(input) {
    return (input.value || "").replace(/\D/g, "");
  }

  function isAlreadyProtected(form) {
    if (existingOtpForms.has(form.id)) return true;
    if (form.matches(".form, [data-otp-protected]")) return true;
    if (form.querySelector(".otp-btn, .otp-btn-verify, .otp-input, .brochure-otp-input, [data-otp-protected]")) return true;
    return false;
  }

  document.addEventListener("submit", function (event) {
    const form = event.target;
    if (!(form instanceof HTMLFormElement)) return;
    if ((form.getAttribute("method") || "post").toLowerCase() === "get" || isAlreadyProtected(form)) return;

    const phoneInput = form.querySelector(phoneSelector);
    if (!phoneInput) return;

    // Do not send a phone number that differs from the one the user verified.
    const digits = getPhoneDigits(phoneInput);
    if (!digits && !phoneInput.required) return;
    const verifiedDigits = verifiedPhoneByForm.get(form);
    if (verifiedDigits && verifiedDigits === digits) return;

    event.preventDefault();
    event.stopImmediatePropagation();

    if (digits.length < 10 || digits.length > 13) {
      phoneInput.setCustomValidity("Enter a valid mobile number with 10 digits.");
      phoneInput.addEventListener("input", function clearPhoneError() {
        phoneInput.setCustomValidity("");
      }, { once: true });
      phoneInput.reportValidity();
      return;
    }
    phoneInput.setCustomValidity("");

    if (typeof window.triggerFirebasePhoneVerification !== "function") {
      window.alert("Phone verification is unavailable right now. Please refresh the page and try again.");
      return;
    }

    const normalizedPhone = digits.slice(-10);
    const submitter = event.submitter;
    const nameInput = form.querySelector('input[name="name"], input[name="full_name"], input[autocomplete="name"]');

    window.triggerFirebasePhoneVerification({
      phone: normalizedPhone,
      name: nameInput ? nameInput.value.trim() : "Student",
      onVerified: function (_code, verified) {
        if (!verified) return;

        // If the phone field changed while the modal was open, request a new OTP.
        if (getPhoneDigits(phoneInput).slice(-10) !== normalizedPhone) {
          phoneInput.setCustomValidity("The phone number changed. Submit again to verify the new number.");
          phoneInput.addEventListener("input", function clearPhoneError() {
            phoneInput.setCustomValidity("");
          }, { once: true });
          phoneInput.reportValidity();
          return;
        }

        verifiedPhoneByForm.set(form, normalizedPhone);
        if (submitter && submitter.form === form && !submitter.disabled) {
          form.requestSubmit(submitter);
        } else {
          form.requestSubmit();
        }
      }
    });
  }, true);
})();
