/* ================= NETCODER BOOK DEMO & OTP CONTROLLER ================= */
(function () {
  "use strict";

  const DEMO_EMAILJS_PUBLIC_KEY = "arbtZPAg8iH0kJRCt";
  const DEMO_EMAILJS_SERVICE_ID = "service_fall03r";
  const DEMO_EMAILJS_TEMPLATE_ID = "template_lvuwe08";
  const DEMO_EMAILJS_FALLBACK_TEMPLATE_ID = "template_xlpq3cw";
  let demoPageScrollY = 0;

  const FALLBACK_COURSES = [
    { label: "Graphic Designing", path: "/foundation-graphic" },
    { label: "Web Designing", path: "/web-designing" },
    { label: "UI & UX Design", path: "/ui-ux" },
    { label: "2D/3D Animation", path: "/animation" },
    { label: "Motion Graphics", path: "/motion-graphics" },
    { label: "Graphics & Web Designing", path: "/graphic-and-web-designing" },
    { label: "Digital Content Creator", path: "/digital-content-creator" },
    { label: "Auto CAD", path: "/autocad" },
    { label: "Web Development", path: "/web-development" },
    { label: "Full Stack Development", path: "/fullstack-web-development" },
    { label: "MERN Stack", path: "/mern-stack" },
    { label: "MEAN Stack", path: "/mean-stack" },
    { label: "PHP Training", path: "/php-training" },
    { label: "WordPress", path: "/wordpress" },
    { label: "Digital Marketing", path: "/digital-marketing" },
    { label: "Social Media Marketing", path: "/social-media-marketing" },
    { label: "SEO Course", path: "/seo-course" },
    { label: "Data Science & Business Analytics", path: "/business-analytics" },
    { label: "Data Science & Machine Learning", path: "/data-science-machine-learning" },
    { label: "Data Analytics", path: "/data-analytics" },
    { label: "Complete Cyber Security Course", path: "/cyber-security" },
    { label: "Ethical Hacking", path: "/ethical-hacking" },
    { label: "Software Engineering With Python", path: "/software-engineering" },
    { label: "System Design & Operating Systems", path: "/system-design" },
    { label: "Algorithm & Data Structures In Python", path: "/data-structures" },
    { label: "DevOps Course", path: "/devops-course" },
    { label: "Full Stack & Apps (Online)", path: "/web-app-online" },
    { label: "Digital Marketing (Online)", path: "/digital-marketing-online" },
    { label: "Data Science (Online)", path: "/data-science-online" },
    { label: "Data Analytics (Online)", path: "/data-analytics-online" },
    { label: "Ethical Hacking (Online)", path: "/ethical-hacking-online" }
  ];

  window.loadFirebaseSDKs = function () {
    if (window.firebase && window.firebase.auth) return Promise.resolve();
    if (window.firebaseLoadingPromise) return window.firebaseLoadingPromise;

    window.firebaseLoadingPromise = new Promise((resolve, reject) => {
      function loadScript(src) {
        return new Promise((res, rej) => {
          const s = document.createElement("script");
          s.src = src;
          s.onload = res;
          s.onerror = rej;
          document.body.appendChild(s);
        });
      }

      const scripts = [
        "https://www.gstatic.com/firebasejs/8.10.1/firebase-app.js",
        "https://www.gstatic.com/firebasejs/8.10.1/firebase-auth.js",
        "https://www.gstatic.com/firebasejs/8.10.1/firebase-firestore.js"
      ];

      scripts.reduce((promise, src) => promise.then(() => loadScript(src)), Promise.resolve())
        .then(() => resolve())
        .catch(err => reject(err));
    });

    return window.firebaseLoadingPromise;
  };

  function getDemoModal() {
    return document.getElementById("bookDemoModal") || document.querySelector(".book-demo");
  }

  function getOtpModal() {
    return document.getElementById("otpModal") || document.querySelector(".background");
  }

  function getDemoField(selector) {
    const modal = getDemoModal();
    return modal ? modal.querySelector(selector) : null;
  }

  function getVerifyWarEl() {
    const modal = getDemoModal();
    return modal ? modal.querySelector("#verify_war, .verify_war") : document.querySelector(".verify_war");
  }

  function parseLocalDate(dateStr) {
    if (!dateStr || !/^\d{4}-\d{2}-\d{2}$/.test(dateStr)) return null;
    const parts = dateStr.split("-").map(Number);
    const d = new Date(parts[0], parts[1] - 1, parts[2]);
    return Number.isNaN(d.getTime()) ? null : d;
  }

  function formatDateLocal(date) {
    const yyyy = date.getFullYear();
    const mm = String(date.getMonth() + 1).padStart(2, "0");
    const dd = String(date.getDate()).padStart(2, "0");
    return `${yyyy}-${mm}-${dd}`;
  }

  function getNextMondayLocal(date) {
    const result = new Date(date);
    result.setDate(result.getDate() + 1);
    return result;
  }

  function formatReadableDate(dateStr) {
    const parsed = parseLocalDate(dateStr) || new Date();
    return parsed.toLocaleDateString("en-IN", {
      weekday: "long",
      year: "numeric",
      month: "long",
      day: "numeric"
    });
  }

  function normalizePhone(raw) {
    let digits = String(raw || "").replace(/\D/g, "");
    if (digits.length === 12 && digits.startsWith("91")) {
      digits = digits.slice(2);
    } else if (digits.length === 11 && digits.startsWith("0")) {
      digits = digits.slice(1);
    }
    return digits;
  }

  function getMinAvailableDateStr() {
    const today = new Date();
    if (today.getDay() === 0) {
      const tomorrow = new Date(today);
      tomorrow.setDate(today.getDate() + 1);
      return formatDateLocal(tomorrow);
    }
    return formatDateLocal(today);
  }

  function ensureDemoDateValue() {
    const dateEl = getDemoField('#demo_date, input[name="date"], #date');
    if (!dateEl) return;

    const minStr = getMinAvailableDateStr();
    dateEl.setAttribute("min", minStr);

    const parsed = parseLocalDate(dateEl.value);
    const todayMidnight = new Date();
    todayMidnight.setHours(0, 0, 0, 0);

    if (!parsed || parsed.getDay() === 0 || parsed < todayMidnight) {
      dateEl.value = minStr;
    }
  }

  function collectCoursesCatalog() {
    const links = document.querySelectorAll(".mega-box .mega-col a");
    const seen = new Set();
    const list = [];

    links.forEach(a => {
      const label = (a.textContent || "").trim();
      if (!label) return;
      const key = label.toLowerCase();
      if (seen.has(key)) return;
      seen.add(key);
      let path = "";
      try {
        if (a.href) {
          path = new URL(a.href, window.location.origin).pathname.replace(/\/+$/, "");
        } else if (typeof a.getAttribute === "function") {
          path = typeof a.getAttribute === "function" ? (a.getAttribute("href") || "").trim() : "";
        }
      } catch (e) {
        path = typeof a.getAttribute === "function" ? (a.getAttribute("href") || "").trim() : "";
      }
      list.push({ label, path });
    });

    FALLBACK_COURSES.forEach(item => {
      const key = item.label.toLowerCase();
      if (!seen.has(key)) {
        seen.add(key);
        list.push(item);
      }
    });

    if (!seen.has("general / career counselling")) {
      list.push({ label: "General / Career Counselling", path: "" });
    }

    return list;
  }

  function matchCourseCandidate(candidate, catalog) {
    const lower = String(candidate || "").trim().toLowerCase();
    if (!lower) return "";

    const exact = catalog.find(c => c.label.toLowerCase() === lower);
    if (exact) return exact.label;

    const partial = catalog.find(c =>
      c.label.toLowerCase().includes(lower) || lower.includes(c.label.toLowerCase())
    );
    if (partial) return partial.label;

    const tokens = lower.replace(/[^a-z0-9\s]/g, " ").split(/\s+/).filter(w => w.length > 2);
    if (tokens.length) {
      let best = null;
      let bestScore = 0;
      catalog.forEach(c => {
        const target = c.label.toLowerCase();
        const score = tokens.reduce((acc, t) => acc + (target.includes(t) ? 1 : 0), 0);
        if (score > bestScore) {
          bestScore = score;
          best = c;
        }
      });
      if (best && bestScore >= 1) return best.label;
    }

    return "";
  }

  function resolvePreferredCourseName(explicitCourse, catalog) {
    const explicitTrimmed = explicitCourse && String(explicitCourse).trim() ? String(explicitCourse).trim() : "";
    if (explicitTrimmed) {
      return matchCourseCandidate(explicitTrimmed, catalog) || explicitTrimmed;
    }

    const currentPath = window.location.pathname.replace(/\/+$/, "").toLowerCase();
    if (currentPath && currentPath !== "/") {
      const byPath = catalog.find(c => c.path && c.path.toLowerCase() === currentPath);
      if (byPath) return byPath.label;
    }

    if (currentPath && !["", "/", "/on-campus-courses", "/contact", "/services", "/about", "/blog"].includes(currentPath)) {
      const heading = document.querySelector("h1, .course-heading, .banner h1")?.textContent?.trim();
      if (heading) {
        return matchCourseCandidate(heading, catalog) || "";
      }
    }

    return "";
  }

  function populateCourses(explicitCourse) {
    const selectDom = getDemoField('#demo_course, .demo-courses, select[name="course"], #course');
    if (!selectDom) return;

    const catalog = collectCoursesCatalog();
    const existingVal = selectDom.value ? selectDom.value.trim() : "";

    selectDom.innerHTML = '<option value="">Select Course</option>';
    catalog.forEach(item => {
      const option = document.createElement("option");
      option.value = item.label;
      option.textContent = item.label;
      selectDom.appendChild(option);
    });

    const targetLabel = explicitCourse
      ? (resolvePreferredCourseName(explicitCourse, catalog) || explicitCourse)
      : (existingVal || resolvePreferredCourseName("", catalog));

    if (targetLabel) {
      const hasOption = Array.from(selectDom.options).some(opt => opt.value === targetLabel);
      if (!hasOption) {
        const extra = document.createElement("option");
        extra.value = targetLabel;
        extra.textContent = targetLabel;
        selectDom.appendChild(extra);
      }
      selectDom.value = targetLabel;
    }
  }

  window.openBox = function (triggerOrPrefill) {
    const modal = getDemoModal();
    if (!modal) return;

    // Keep the fixed overlay outside page sections that may create stacking contexts.
    if (modal.parentElement !== document.body) {
      document.body.appendChild(modal);
    }

    let prefill = {};
    if (triggerOrPrefill && typeof triggerOrPrefill === "object" && !(triggerOrPrefill instanceof Element)) {
      prefill = triggerOrPrefill;
    } else {
      const srcEl = (triggerOrPrefill instanceof Element)
        ? triggerOrPrefill
        : (window.event && (window.event.currentTarget || window.event.target));
      if (srcEl && typeof srcEl.closest === "function") {
        const card = srcEl.closest(".campus-card");
        const cardTitle = card?.querySelector(".campus-card-title")?.textContent?.trim();
        if (cardTitle) prefill.course = cardTitle;
      }
    }

    populateCourses(prefill.course || "");

    const nameEl = getDemoField('#demo_name, input[name="name"], #name');
    const numberEl = getDemoField('#demo_number, input[name="number"], #number, input[name="phone"]');
    const emailEl = getDemoField('#demo_email, input[name="email"], #email');
    const verifyWar = getVerifyWarEl();

    if (prefill.name && nameEl) nameEl.value = String(prefill.name).trim();
    if ((prefill.phone || prefill.number) && numberEl) {
      numberEl.value = normalizePhone(prefill.phone || prefill.number) || String(prefill.phone || prefill.number).trim();
    }
    if (prefill.email && emailEl) emailEl.value = String(prefill.email).trim();
    if (verifyWar) verifyWar.innerHTML = "";

    ensureDemoDateValue();
    if (typeof window.validateSlotTime === "function") {
      window.validateSlotTime();
    }

    const otpBox = getOtpModal();
    if (otpBox) otpBox.style.display = "none";

    if (modal.style.display !== "flex") {
      demoPageScrollY = window.scrollY || window.pageYOffset;
      document.body.style.position = "fixed";
      document.body.style.top = `-${demoPageScrollY}px`;
      document.body.style.left = "0";
      document.body.style.right = "0";
      document.body.style.width = "100%";
    }
    modal.style.display = "flex";
    window.loadFirebaseSDKs().catch(err => console.error("Firebase load failed:", err));
  };

  window.closeForm = function () {
    const modal = getDemoModal();
    if (modal && modal.style.display !== "none") {
      modal.style.display = "none";
      document.body.style.position = "";
      document.body.style.top = "";
      document.body.style.left = "";
      document.body.style.right = "";
      document.body.style.width = "";
      window.scrollTo(0, demoPageScrollY);
    }
  };

  // Safe selector execution on load
  const initialBg = getOtpModal();
  if (initialBg) {
    initialBg.style.display = "none";
  }

  function readyDemo(fn) {
    if (document.readyState !== "loading") {
      fn();
    } else {
      document.addEventListener("DOMContentLoaded", fn, { once: true });
    }
  }

  readyDemo(function () {
    const modal = getDemoModal();
    const otpBox = getOtpModal();

    /* ================== DYNAMICALLY INJECT SUCCESS MODAL IF MISSING ================== */
    if (!document.getElementById("successModal") && modal) {
      const modalHTML = `
<style>
@keyframes successFadeIn { from{opacity:0} to{opacity:1} }
@keyframes successCardPop { 0%{opacity:0;transform:scale(.7) translateY(40px)} 60%{transform:scale(1.03) translateY(-5px)} 100%{opacity:1;transform:scale(1) translateY(0)} }
@keyframes checkBounce { 0%{transform:scale(0);opacity:0} 50%{transform:scale(1.3)} 70%{transform:scale(.9)} 100%{transform:scale(1);opacity:1} }
@keyframes checkRing { 0%{box-shadow:0 0 0 0 rgba(76,175,80,.5)} 70%{box-shadow:0 0 0 20px rgba(76,175,80,0)} 100%{box-shadow:0 0 0 0 rgba(76,175,80,0)} }
@keyframes slideUp { from{opacity:0;transform:translateY(20px)} to{opacity:1;transform:translateY(0)} }
@keyframes shimmer { 0%{background-position:-200% 0} 100%{background-position:200% 0} }
@keyframes confettiFall { 0%{transform:translateY(-10px) rotate(0);opacity:1} 100%{transform:translateY(350px) rotate(720deg);opacity:0} }
.success-overlay{display:none;position:fixed;top:0;left:0;right:0;bottom:0;background:rgba(0,0,0,.55);backdrop-filter:blur(6px);z-index:99999;align-items:center;justify-content:center;animation:successFadeIn .3s ease}
.success-card{background:#fff;border-radius:20px;padding:40px 35px 35px;max-width:440px;width:90%;text-align:center;position:relative;overflow:hidden;animation:successCardPop .6s cubic-bezier(.34,1.56,.64,1) forwards;box-shadow:0 25px 80px rgba(0,0,0,.25)}
.success-card .accent-bar{position:absolute;top:0;left:0;right:0;height:5px;background:linear-gradient(90deg,#FF5532,#ff7a5c,#4CAF50,#66BB6A);background-size:200% 100%;animation:shimmer 3s linear infinite}
.success-card .check-circle{width:90px;height:90px;border-radius:50%;background:linear-gradient(135deg,#4CAF50,#66BB6A);margin:0 auto 18px;display:flex;align-items:center;justify-content:center;animation:checkBounce .7s .3s cubic-bezier(.34,1.56,.64,1) both,checkRing 1.5s .8s ease both}
.success-card .check-circle span{font-size:44px;color:#fff;text-shadow:0 2px 8px rgba(0,0,0,.15)}
.success-card h3{font-size:24px;font-weight:700;color:#1a1a1a;margin:0 0 6px;animation:slideUp .5s .5s ease both}
.success-card .user-greeting{font-size:15px;color:#666;line-height:1.7;margin:8px 0 0;animation:slideUp .5s .6s ease both}
.success-card .user-greeting strong{color:#FF5532;font-size:17px}
.success-card .info-card{background:linear-gradient(135deg,#f8f9fa,#fff);border-radius:14px;padding:18px 20px;margin:22px 0;border:1px solid #eee;text-align:left;animation:slideUp .5s .7s ease both}
.success-card .info-row{display:flex;align-items:center;gap:10px;padding:6px 0}
.success-card .info-row:not(:last-child){border-bottom:1px solid #f0f0f0;padding-bottom:10px;margin-bottom:4px}
.success-card .info-icon{width:36px;height:36px;border-radius:10px;display:flex;align-items:center;justify-content:center;font-size:18px;flex-shrink:0}
.success-card .info-label{font-size:11px;color:#999;text-transform:uppercase;letter-spacing:.5px}
.success-card .info-value{font-size:14px;font-weight:600;color:#333}
.success-card .team-note{font-size:12px;color:#bbb;margin-bottom:20px;animation:slideUp .5s .8s ease both}
.success-card .ok-btn{display:inline-block;padding:13px 55px;border-radius:10px;font-size:15px;font-weight:700;background:linear-gradient(135deg,#FF5532,#ff7a5c);border:none;color:#fff;cursor:pointer;box-shadow:0 6px 20px rgba(255,85,50,.35);transition:transform .2s,box-shadow .2s;animation:slideUp .5s .9s ease both;letter-spacing:.5px}
.success-card .ok-btn:hover{transform:translateY(-2px);box-shadow:0 8px 28px rgba(255,85,50,.45)}
.success-card .close-x{position:absolute;top:14px;right:18px;font-size:22px;font-weight:bold;cursor:pointer;color:#ccc;transition:color .2s;z-index:2}
.success-card .close-x:hover{color:#FF5532}
.confetti{position:absolute;width:8px;height:8px;top:-10px;border-radius:2px;animation:confettiFall 2.5s ease-in forwards}
</style>

<div class="success-overlay" id="successModal">
    <div class="success-card">
        <div class="accent-bar"></div>
        <span class="close-x" id="closeSuccessBtn">&times;</span>
        <div id="confettiContainer"></div>
        <div class="check-circle"><span>&#10004;</span></div>
        <h3>Booking Confirmed!</h3>
        <p class="user-greeting">Thank you <strong id="successUserName"></strong>!<br>Your information was successfully received by <strong>Netcoder Technology</strong>.</p>
        <div class="info-card">
            <div class="info-row">
                <div class="info-icon" style="background:#fff3e0;"><i class="fa-regular fa-clock" style="color: #ff9800;"></i></div>
                <div><div class="info-label">Slot</div><div class="info-value" id="successSlotText"></div></div>
            </div>
            <div class="info-row">
                <div class="info-icon" style="background:#e8f5e9;"><i class="fa-regular fa-calendar-check" style="color: #4CAF50;"></i></div>
                <div><div class="info-label">Date</div><div class="info-value" id="successDateText"></div></div>
            </div>
            <div class="info-row">
                <div class="info-icon" style="background:#e3f2fd;"><i class="fa-solid fa-phone-volume" style="color: #2196F3;"></i></div>
                <div><div class="info-label">What's Next</div><div class="info-value" style="font-weight:500;color:#666;">Our team will call you shortly</div></div>
            </div>
        </div>
        <p class="team-note">Please keep your phone nearby.</p>
        <button class="ok-btn" id="successOkBtn">Awesome!</button>
    </div>
</div>`;
      document.body.insertAdjacentHTML("beforeend", modalHTML);
    }

    const otpbutton = otpBox ? otpBox.querySelector(".otp-btn-verify") : document.querySelector(".otp-btn-verify");
    const inputs = otpBox ? otpBox.querySelectorAll(".otpNumber input") : document.querySelectorAll(".otpNumber input");
    const errorMsgBody = otpBox ? otpBox.querySelector(".error-msg-span") : document.querySelector(".error-msg-span");
    const otpPara = otpBox ? otpBox.querySelector(".otpPara") : document.querySelector(".otpPara");
    const closeOtpBtn = document.getElementById("closeOtpBtn");
    const resendOtpBtn = document.getElementById("demoResendOtpBtn");

    function lockDemoPageForOtpRetry() {
      if (document.body.style.position === "fixed") return;
      demoPageScrollY = window.scrollY || window.pageYOffset;
      document.body.style.position = "fixed";
      document.body.style.top = `-${demoPageScrollY}px`;
      document.body.style.left = "0";
      document.body.style.right = "0";
      document.body.style.width = "100%";
    }

    function unlockDemoPageAfterOtpRetry() {
      if (!usingSharedDemoOtp || document.body.style.position !== "fixed") return;
      document.body.style.position = "";
      document.body.style.top = "";
      document.body.style.left = "";
      document.body.style.right = "";
      document.body.style.width = "";
      window.scrollTo(0, demoPageScrollY);
    }

    let coderesult = null;
    let userInputOtp = "";
    let slot = "Morning";
    let pendingBookingSnapshot = null;
    let otpConfirmedForCurrentBooking = false;
    let isSubmittingBooking = false;
    let isAutoVerifying = false;
    let usingSharedDemoOtp = false;
    let webOtpAbortController = null;

    const disabledMorningStyles = {
      opacity: "0.4",
      cursor: "not-allowed",
      background: "#ccc",
      color: "#999",
      border: "1px solid #ccc"
    };

    function clearDemoRecaptcha() {
      if (window.demoRecaptchaVerifier) {
        try { window.demoRecaptchaVerifier.clear(); } catch (e) { }
        window.demoRecaptchaVerifier = null;
      }
      const container = document.getElementById("recaptcha-container");
      if (container) container.innerHTML = "";
    }

    if (closeOtpBtn) {
      closeOtpBtn.addEventListener("click", () => {
        if (otpBox) otpBox.style.display = "none";
        unlockDemoPageAfterOtpRetry();
        isAutoVerifying = false;
        otpConfirmedForCurrentBooking = false;
        isSubmittingBooking = false;
        if (webOtpAbortController) {
          try { webOtpAbortController.abort(); } catch (e) { }
          webOtpAbortController = null;
        }
        clearDemoRecaptcha();
      });
    }

    if (resendOtpBtn) {
      resendOtpBtn.addEventListener("click", () => {
        coderesult = null;
        otpConfirmedForCurrentBooking = false;
        isAutoVerifying = false;
        inputs.forEach(inp => {
          inp.value = "";
          inp.classList.remove("filled", "verified", "verifying");
        });
        if (otpbutton) {
          otpbutton.textContent = "Verify OTP & Book Demo";
          otpbutton.classList.remove("active");
        }
        sendOTP();
      });
    }

    function getSlotButtons() {
      const m = getDemoModal();
      const slotContainer = m ? m.querySelector(".book-demo-slot-btn") : document.querySelector(".book-demo-slot-btn");
      return {
        morningBtn: slotContainer?.querySelector("#morningBtn, .btn1, button:first-of-type") || document.getElementById("morningBtn"),
        eveningBtn: slotContainer?.querySelector("#eveningBtn, .btn2, button:last-of-type") || document.getElementById("eveningBtn")
      };
    }

    function styleSlotWarning(slotWarning) {
      slotWarning.style.color = "#ff5532";
      slotWarning.style.fontSize = "13px";
      slotWarning.style.lineHeight = "1.4";
      slotWarning.style.margin = "8px 0 0";
      slotWarning.style.padding = "0";
      slotWarning.style.textAlign = "center";
      slotWarning.style.fontWeight = "600";
      slotWarning.style.width = "100%";
      slotWarning.style.clear = "both";
    }

    function showSlotWarning(slotWarning) {
      if (!slotWarning) return;
      styleSlotWarning(slotWarning);
      slotWarning.style.setProperty("display", "block", "important");
      slotWarning.hidden = false;
    }

    function hideSlotWarning(slotWarning) {
      if (!slotWarning) return;
      slotWarning.style.setProperty("display", "none", "important");
      slotWarning.hidden = true;
    }

    function ensureSlotWarning() {
      const m = getDemoModal();
      let slotWarning = m ? m.querySelector("#slotWarning") : document.getElementById("slotWarning");
      if (slotWarning) {
        styleSlotWarning(slotWarning);
        return slotWarning;
      }

      const slotContainer = m ? m.querySelector(".book-demo-slot") : document.querySelector(".book-demo-slot");
      const slotButtons = m ? m.querySelector(".book-demo-slot-btn") : document.querySelector(".book-demo-slot-btn");
      if (!slotContainer) return null;

      slotWarning = document.createElement("p");
      slotWarning.id = "slotWarning";
      slotWarning.innerText = "Morning slot is not available after 12 PM for today.";
      styleSlotWarning(slotWarning);
      hideSlotWarning(slotWarning);

      if (slotButtons) {
        slotButtons.insertAdjacentElement("afterend", slotWarning);
      } else {
        slotContainer.appendChild(slotWarning);
      }

      return slotWarning;
    }

    function updateSlotIconColor(button, color) {
      if (!button) return;
      button.querySelectorAll("svg, svg path").forEach(el => {
        el.style.stroke = color;
        el.style.color = color;
      });
    }

    function applyDisabledMorningStyle(morningBtn) {
      if (!morningBtn || !morningBtn.disabled) return;
      Object.assign(morningBtn.style, disabledMorningStyles);
      morningBtn.classList.remove("active");
      morningBtn.setAttribute("aria-pressed", "false");
      updateSlotIconColor(morningBtn, "#999");
    }

    function setSlotButtonState(button, isActive) {
      if (!button) return;
      button.classList.toggle("active", isActive);
      button.setAttribute("aria-pressed", isActive ? "true" : "false");
      button.style.background = isActive ? "#FF5532" : "transparent";
      button.style.color = isActive ? "white" : "black";
      button.style.border = isActive ? "1px solid #FF5532" : "1px solid #ddd";
      updateSlotIconColor(button, isActive ? "white" : "black");
    }

    window.shiftSlot = function (selectedSlot) {
      const { morningBtn, eveningBtn } = getSlotButtons();

      if (selectedSlot === "Morning" && morningBtn && morningBtn.disabled) {
        return;
      }

      slot = selectedSlot;
      if (morningBtn && eveningBtn) {
        if (selectedSlot === "Morning") {
          setSlotButtonState(morningBtn, true);
          setSlotButtonState(eveningBtn, false);
        } else {
          setSlotButtonState(eveningBtn, true);
          if (morningBtn.disabled) {
            applyDisabledMorningStyle(morningBtn);
          } else {
            setSlotButtonState(morningBtn, false);
          }
        }
      }
    };

    // Ensure all slot buttons have type="button"
    document.querySelectorAll(".book-demo-slot-btn button").forEach(btn => {
      if (!btn.getAttribute("type")) {
        btn.setAttribute("type", "button");
      }
    });

    // Initialize styling on load
    shiftSlot("Morning");

    /* ================== SCOPED SUNDAY BLOCKING FOR BOOK DEMO DATE ================== */
    ensureSlotWarning();

    window.validateSlotTime = function () {
      const mainDateInput = getDemoField('#demo_date, input[name="date"], #date');
      if (!mainDateInput) return;

      const todayStr = formatDateLocal(new Date());
      const selectedDate = mainDateInput.value || todayStr;
      const currentHour = new Date().getHours();
      const { morningBtn } = getSlotButtons();
      const slotWarning = ensureSlotWarning();

      if (selectedDate === todayStr && currentHour >= 12) {
        if (morningBtn) {
          morningBtn.disabled = true;
          applyDisabledMorningStyle(morningBtn);
        }
        showSlotWarning(slotWarning);
        slot = "Evening";
        shiftSlot("Evening");
      } else {
        if (morningBtn) {
          morningBtn.disabled = false;
          morningBtn.style.opacity = "1";
          morningBtn.style.cursor = "pointer";
        }
        hideSlotWarning(slotWarning);
        shiftSlot(slot);
      }
    };

    const demoDateInputs = modal ? modal.querySelectorAll('input[type="date"]') : [];
    demoDateInputs.forEach(input => {
      ensureDemoDateValue();
      input.addEventListener("change", function () {
        if (!this.value) return;
        const selected = parseLocalDate(this.value);
        if (selected && selected.getDay() === 0) {
          alert("Sundays are closed. Please select another date.");
          this.value = formatDateLocal(getNextMondayLocal(selected));
        }
        window.validateSlotTime();
      });
    });

    window.validateSlotTime();
    populateCourses("");

    // Also update course list & default course whenever SPA navigation changes pages
    document.addEventListener("spa:navigated", function () {
      populateCourses("");
    });

    /* ================== AUTO-VERIFY HELPERS & WEBOTP ================== */
    function ensureStatusIndicator() {
      const modalContainer = otpBox ? otpBox.querySelector(".otp.split-layout") : document.querySelector(".otp.split-layout");
      let indicator = otpBox ? otpBox.querySelector(".otp-auto-status-indicator") : document.querySelector(".otp-auto-status-indicator");
      if (!indicator) {
        indicator = document.createElement("div");
        indicator.className = "otp-auto-status-indicator";
        const form = otpBox ? otpBox.querySelector(".otp-right form") : document.querySelector("#otpModal form, .otp-right form");
        if (form) {
          const errorMsgContainer = form.querySelector(".error-msg");
          if (errorMsgContainer) {
            errorMsgContainer.parentNode.insertBefore(indicator, errorMsgContainer);
          } else {
            form.appendChild(indicator);
          }
        }
      }

      let overlay = otpBox ? otpBox.querySelector(".otp-verify-overlay") : document.querySelector(".otp-verify-overlay");
      if (!overlay) {
        overlay = document.createElement("div");
        overlay.className = "otp-verify-overlay";
        overlay.innerHTML = `
          <div class="loader-spinner"></div>
          <p>Verifying Code...</p>
        `;
        const rightPanel = (modalContainer || document).querySelector(".otp-right");
        if (rightPanel) rightPanel.appendChild(overlay);
      }

      return indicator;
    }

    function setOtpLoadingState(isLoading, message) {
      const indicator = ensureStatusIndicator();
      const modalContainer = otpBox ? otpBox.querySelector(".otp.split-layout") : document.querySelector(".otp.split-layout");

      if (isLoading) {
        indicator.className = "otp-auto-status-indicator verifying";
        indicator.innerHTML = '<span class="otp-spinner"></span> ' + (message || "Please wait...");
        if (modalContainer && message && message.toLowerCase().includes("verify")) {
          modalContainer.classList.add("verifying-state");
        }
      } else {
        indicator.className = "otp-auto-status-indicator";
        indicator.innerHTML = "Waiting for code entry...";
        if (modalContainer) {
          modalContainer.classList.remove("verifying-state");
        }
      }

      if (otpPara) {
        if (isLoading) {
          otpPara.innerHTML = '<span class="otp-spinner"></span> ' + message;
          otpPara.classList.add("otp-loading");
        } else {
          otpPara.classList.remove("otp-loading");
        }
      }
      if (otpbutton) otpbutton.disabled = isLoading;
      if (resendOtpBtn) resendOtpBtn.disabled = isLoading;
    }

    function showOtpVerifiedState() {
      inputs.forEach(input => input.classList.add("verified"));
      const indicator = ensureStatusIndicator();
      indicator.className = "otp-auto-status-indicator verified";
      indicator.innerHTML = '<span class="otp-verified-msg">✓ OTP Verified! Confirming your booking...</span>';

      const modalContainer = otpBox ? otpBox.querySelector(".otp.split-layout") : document.querySelector(".otp.split-layout");
      if (modalContainer) modalContainer.classList.remove("verifying-state");

      if (errorMsgBody) {
        errorMsgBody.innerHTML = '<span class="otp-verified-msg">✓ Verified Successfully</span>';
      }
      if (otpPara) {
        otpPara.innerHTML = '<span class="otp-verified-msg">✓ OTP Verified — Sending confirmation...</span>';
        otpPara.classList.remove("otp-loading");
      }
    }

    function resetOtpVerifiedState() {
      inputs.forEach(input => {
        input.classList.remove("verified", "verifying", "filled");
      });
      isAutoVerifying = false;
      const modalContainer = otpBox ? otpBox.querySelector(".otp.split-layout") : document.querySelector(".otp.split-layout");
      if (modalContainer) modalContainer.classList.remove("verifying-state");
    }

    function startWebOTPListener() {
      if (!("OTPCredential" in window)) return;
      if (webOtpAbortController) {
        try { webOtpAbortController.abort(); } catch (e) { }
      }
      webOtpAbortController = new AbortController();

      navigator.credentials.get({
        otp: { transport: ["sms"] },
        signal: webOtpAbortController.signal
      }).then(otp => {
        const code = otp ? otp.code : "";
        if (code && code.length === 6) {
          inputs.forEach((inp, idx) => {
            inp.value = code[idx] || "";
            inp.classList.add("filled");
          });
          const indicator = ensureStatusIndicator();
          indicator.className = "otp-auto-status-indicator verifying";
          indicator.innerHTML = '<span class="otp-spinner"></span> Auto-filling from SMS...';
          autoVerifyOtp();
        }
      }).catch(() => { });
    }

    function handleOtpSuccessTransition() {
      otpConfirmedForCurrentBooking = true;
      showOtpVerifiedState();
      if (webOtpAbortController) {
        try { webOtpAbortController.abort(); } catch (e) { }
        webOtpAbortController = null;
      }
      clearDemoRecaptcha();

      setTimeout(() => {
        submitForm();
      }, 400);
    }

    function autoVerifyOtp() {
      if (isAutoVerifying || otpConfirmedForCurrentBooking) return;
      if (!coderesult) return;

      userInputOtp = [...inputs].map(i => i.value.trim()).join("");
      if (userInputOtp.length !== 6) return;

      isAutoVerifying = true;
      inputs.forEach(input => input.classList.add("verifying"));
      setOtpLoadingState(true, "Auto-verifying OTP...");

      coderesult.confirm(userInputOtp)
        .then(() => {
          isAutoVerifying = false;
          handleOtpSuccessTransition();
        })
        .catch(() => {
          isAutoVerifying = false;
          setOtpLoadingState(false);
          inputs.forEach(input => input.classList.remove("verifying"));
          const indicator = ensureStatusIndicator();
          indicator.className = "otp-auto-status-indicator";
          indicator.innerHTML = '<span style="color:#ff5532; font-weight:600;">✗ Invalid OTP. Please try again.</span>';
          if (errorMsgBody) errorMsgBody.innerHTML = "Invalid OTP. Please try again.";
          if (otpPara) otpPara.innerHTML = "Incorrect OTP. Try again.";
        });
    }

    /* ================== HIGH-RELIABILITY OTP INPUT HANDLING ================== */
    if (inputs.length > 0) {
      inputs.forEach(input => {
        input.removeAttribute("disabled");
        input.setAttribute("type", "text");
        input.setAttribute("inputmode", "numeric");
        input.setAttribute("pattern", "[0-9]*");
        input.setAttribute("maxlength", "1");
      });

      inputs.forEach((input, index) => {
        input.addEventListener("keydown", e => {
          if (e.key === "Backspace") {
            e.preventDefault();
            input.value = "";
            input.classList.remove("verified", "verifying", "filled");
            const prev = inputs[index - 1];
            if (prev) prev.focus();
            if (otpbutton) otpbutton.classList.remove("active");
          }
        });

        input.addEventListener("input", () => {
          const digits = input.value.replace(/\D/g, "");
          input.value = digits ? digits.slice(-1) : "";
          if (!/^\d$/.test(input.value)) {
            input.value = "";
            return;
          }
          input.classList.add("filled");
          const next = inputs[index + 1];
          if (next) next.focus();

          const allFilled = [...inputs].every(i => /^\d$/.test(i.value));
          if (allFilled) {
            if (otpbutton) otpbutton.classList.add("active");
            setTimeout(() => autoVerifyOtp(), 250);
          } else if (otpbutton) {
            otpbutton.classList.remove("active");
          }
        });

        input.addEventListener("paste", e => {
          e.preventDefault();
          const pasted = (e.clipboardData || window.clipboardData).getData("text").replace(/\D/g, "").slice(0, 6);
          if (/^\d{6}$/.test(pasted)) {
            inputs.forEach((inp, idx) => {
              inp.value = pasted[idx];
              inp.classList.add("filled");
            });
            inputs[5].focus();
            if (otpbutton) otpbutton.classList.add("active");
            setTimeout(() => autoVerifyOtp(), 250);
          }
        });

        input.addEventListener("focus", () => input.select());
      });
    }

    /* ================== FORM READING & VALIDATION ================== */
    function readDemoFormValues() {
      const nameEl = getDemoField('#demo_name, input[name="name"], #name');
      const emailEl = getDemoField('#demo_email, input[name="email"], #email');
      const numberEl = getDemoField('#demo_number, input[name="number"], #number, input[name="phone"]');
      const courseEl = getDemoField('#demo_course, .demo-courses, select[name="course"], #course');
      const dateEl = getDemoField('#demo_date, input[name="date"], #date');
      const addressEl = getDemoField('#demo_address, input[name="address"], #address');

      const name = nameEl ? nameEl.value.trim() : "";
      const email = emailEl ? emailEl.value.trim() : "";
      const rawPhone = numberEl ? numberEl.value.trim() : "";
      const phone = normalizePhone(rawPhone);
      const course = courseEl ? courseEl.value.trim() : "";
      const rawDate = dateEl ? dateEl.value.trim() : "";
      const address = addressEl ? addressEl.value.trim() : "";

      return {
        name,
        email,
        phone,
        rawPhone,
        course,
        rawDate,
        formattedDate: formatReadableDate(rawDate || getMinAvailableDateStr()),
        address,
        slot,
        els: { nameEl, emailEl, numberEl, courseEl, dateEl, addressEl }
      };
    }

    function validateForm() {
      const verifyWar = getVerifyWarEl();
      if (verifyWar) verifyWar.innerHTML = "";

      const values = readDemoFormValues();
      const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/;
      const phoneRegex = /^[6-9]\d{9}$/;
      const nameRegex = /^[a-zA-Z][a-zA-Z\s.'-]{1,}$/;

      if (!nameRegex.test(values.name)) {
        if (verifyWar) verifyWar.innerHTML = "Please enter a valid full name (at least 2 letters).";
        values.els.nameEl?.focus();
        return false;
      }

      if (!values.course) {
        if (verifyWar) verifyWar.innerHTML = "Please select a course for your demo class.";
        values.els.courseEl?.focus();
        return false;
      }

      const parsedDate = parseLocalDate(values.rawDate);
      const todayMidnight = new Date();
      todayMidnight.setHours(0, 0, 0, 0);
      if (!parsedDate || parsedDate.getDay() === 0 || parsedDate < todayMidnight) {
        if (verifyWar) verifyWar.innerHTML = "Please select a valid demo date (Monday to Saturday).";
        values.els.dateEl?.focus();
        return false;
      }

      if (!phoneRegex.test(values.phone)) {
        if (verifyWar) verifyWar.innerHTML = "Please enter a valid 10-digit mobile number.";
        values.els.numberEl?.focus();
        return false;
      }

      if (values.els.numberEl) {
        values.els.numberEl.value = values.phone;
      }

      if (!emailRegex.test(values.email)) {
        if (verifyWar) verifyWar.innerHTML = "Please enter a valid email address.";
        values.els.emailEl?.focus();
        return false;
      }

      return true;
    }

    window.verify = function (e) {
      if (e && typeof e.preventDefault === "function") e.preventDefault();
      if (window.event && typeof window.event.preventDefault === "function") {
        window.event.preventDefault();
      }
      if (validateForm()) {
        verifyOtp();
      }
    };

    /* ================== FIREBASE INIT ================== */
    function initFirebase() {
      if (!window.firebase) {
        console.error("Firebase not loaded yet.");
        return;
      }
      const firebaseConfig = {
        apiKey: "AIzaSyBGHd5l5nLwqsK3tqZwZrfFkrsvQyxW6rk",
        authDomain: "demoform-netcoder-website.firebaseapp.com",
        projectId: "demoform-netcoder-website",
        storageBucket: "demoform-netcoder-website.firebasestorage.app",
        messagingSenderId: "755574278305",
        appId: "1:755574278305:web:d44565fdf35cc62202c8e0",
        measurementId: "G-BWFCRTJWQG"
      };

      if (!window.firebase.apps || !window.firebase.apps.length) {
        window.firebase.initializeApp(firebaseConfig);
      }
    }

    /* ================== OTP SEND ================== */
    function sendOTP() {
      const values = pendingBookingSnapshot || readDemoFormValues();
      const phone = values.phone;

      if (!/^[6-9]\d{9}$/.test(phone)) {
        if (errorMsgBody) errorMsgBody.innerHTML = "Enter a valid 10-digit mobile number.";
        return;
      }

      setOtpLoadingState(true, "Sending OTP to +91" + phone + "...");
      if (errorMsgBody) errorMsgBody.innerHTML = "";

      window.loadFirebaseSDKs().then(() => {
        initFirebase();
        clearDemoRecaptcha();

        window.demoRecaptchaVerifier = new window.firebase.auth.RecaptchaVerifier(
          "recaptcha-container",
          { size: "invisible" }
        );

        return window.demoRecaptchaVerifier.render().then(() => {
          return window.firebase.auth().signInWithPhoneNumber("+91" + phone, window.demoRecaptchaVerifier);
        });
      }).then(res => {
        coderesult = res;
        setOtpLoadingState(false);
        if (otpPara) {
          otpPara.innerHTML = '<span class="otp-sent-badge">✓ OTP Sent</span> Enter 6-digit code sent to +91' + phone;
        }
        startWebOTPListener();
        if (inputs.length > 0) {
          setTimeout(() => inputs[0].focus(), 100);
        }
      }).catch(err => {
        console.error("Demo OTP send error:", err);
        setOtpLoadingState(false);
        if (errorMsgBody) {
          errorMsgBody.innerHTML = err.message || "Failed to send OTP. Please click Resend OTP.";
        }
        if (otpPara) {
          otpPara.innerHTML = "Verification failed. Please try again.";
        }
        clearDemoRecaptcha();
      });
    }

    /* ================== VERIFY BUTTON (opens OTP popup) ================== */
    function verifyOtp() {
      const verifyWar = getVerifyWarEl();
      if (verifyWar) verifyWar.innerHTML = "";

      pendingBookingSnapshot = readDemoFormValues();
      otpConfirmedForCurrentBooking = false;
      isSubmittingBooking = false;
      coderesult = null;

      inputs.forEach(input => {
        input.value = "";
        input.classList.remove("filled", "verified", "verifying");
      });
      if (otpbutton) {
        otpbutton.classList.remove("active");
        otpbutton.disabled = false;
        otpbutton.textContent = "Verify OTP & Book Demo";
      }
      if (errorMsgBody) errorMsgBody.innerHTML = "";
      isAutoVerifying = false;

      const demoModal = getDemoModal();

      // Use the shared Netcoder OTP popup on the homepage as well, so it gets
      // the same responsive layout and scroll handling as the other forms.
      if (typeof window.triggerFirebasePhoneVerification === "function") {
        usingSharedDemoOtp = true;
        if (typeof window.closeForm === "function") {
          window.closeForm();
        } else if (demoModal) {
          demoModal.style.display = "none";
        }

        window.triggerFirebasePhoneVerification({
          phone: pendingBookingSnapshot ? pendingBookingSnapshot.phone : "",
          name: pendingBookingSnapshot ? pendingBookingSnapshot.name : "Student",
          onVerified: function () {
            submitForm();
          }
        });
        return;
      }

      usingSharedDemoOtp = false;
      if (demoModal) demoModal.style.display = "none";
      if (otpBox) otpBox.style.display = "flex";

      if (inputs.length > 0) {
        setTimeout(() => inputs[0].focus(), 100);
      }

      sendOTP();
    }

    /* ================== OTP VERIFY (manual button click — fallback & email retry) ================== */
    if (otpbutton) {
      otpbutton.addEventListener("click", e => {
        e.preventDefault();
        if (isAutoVerifying || isSubmittingBooking) return;

        // If OTP was already confirmed but EmailJS previously failed, allow instant retry without re-doing SMS OTP
        if (otpConfirmedForCurrentBooking) {
          submitForm();
          return;
        }

        if (!coderesult) {
          if (errorMsgBody) errorMsgBody.innerHTML = "Please wait for OTP to arrive or click Resend OTP.";
          return;
        }

        userInputOtp = [...inputs].map(i => i.value.trim()).join("");
        if (userInputOtp.length !== 6) {
          if (errorMsgBody) errorMsgBody.innerHTML = "Enter 6-digit OTP";
          return;
        }

        setOtpLoadingState(true, "Verifying OTP...");

        coderesult.confirm(userInputOtp)
          .then(() => {
            handleOtpSuccessTransition();
          })
          .catch(() => {
            setOtpLoadingState(false);
            if (errorMsgBody) errorMsgBody.innerHTML = "Invalid OTP. Please check and try again.";
            if (otpPara) otpPara.innerHTML = "Incorrect OTP. Try again.";
          });
      });
    }

    /* ================== FINAL EMAILJS DISPATCH & CONFIRMATION ================== */
    function buildEmailPayload(booking) {
      const slotLabel = booking.slot === "Morning" ? "Morning Slot (Before 12 PM)" : "Evening Slot";
      const safeAddress = booking.address || "Not Provided";
      const safeCourse = booking.course || "General / Career Counselling";
      const safeDate = booking.formattedDate || formatReadableDate(booking.rawDate);

      return {
        // Name aliases
        name: booking.name,
        from_name: booking.name,
        user_name: booking.name,
        full_name: booking.name,
        fullName: booking.name,
        student_name: booking.name,
        to_name: booking.name,

        // Email aliases (prevents blank Email field / Reply-To regardless of EmailJS template tags)
        email: booking.email,
        user_email: booking.email,
        from_email: booking.email,
        reply_to: booking.email,
        student_email: booking.email,
        email_address: booking.email,
        emailAddress: booking.email,

        // Phone aliases (form input name is "number")
        phone: booking.phone,
        number: booking.phone,
        mobile: booking.phone,
        mobile_number: booking.phone,
        phone_number: booking.phone,
        student_phone: booking.phone,
        contact: booking.phone,

        // Demo details (date reflects actual selected date, NOT today's system date!)
        course: safeCourse,
        course_name: safeCourse,
        preferred_course: safeCourse,
        selected_course: safeCourse,
        date: safeDate,
        demo_date: safeDate,
        preferred_date: safeDate,
        selected_date: booking.rawDate || safeDate,
        raw_date: booking.rawDate || "",
        slot: slotLabel,
        demo_slot: slotLabel,
        time_slot: slotLabel,
        selected_slot: booking.slot,
        address: safeAddress,
        location: safeAddress,

        // Generic fields for shared contact / fallback EmailJS templates
        type: "Book Demo Class",
        subject: "Book Demo Request - " + safeCourse,
        page: window.location.href,
        message: [
          "Book Demo Class Request",
          "Name: " + booking.name,
          "Email: " + booking.email,
          "Phone: " + booking.phone,
          "Course: " + safeCourse,
          "Preferred Date: " + safeDate,
          "Slot: " + slotLabel,
          "Address: " + safeAddress,
          "Page: " + window.location.href
        ].join("\n")
      };
    }

    function sendDemoEmail(emailParams) {
      if (typeof window.emailjs === "undefined" || typeof window.emailjs.send !== "function") {
        return Promise.reject(new Error("Email service SDK is unavailable."));
      }

      return window.emailjs
        .send(DEMO_EMAILJS_SERVICE_ID, DEMO_EMAILJS_TEMPLATE_ID, emailParams, {
          publicKey: DEMO_EMAILJS_PUBLIC_KEY
        })
        .catch(primaryErr => {
          console.warn("Primary Book Demo template failed, attempting fallback template:", primaryErr);
          return window.emailjs.send(
            DEMO_EMAILJS_SERVICE_ID,
            DEMO_EMAILJS_FALLBACK_TEMPLATE_ID,
            emailParams,
            { publicKey: DEMO_EMAILJS_PUBLIC_KEY }
          );
        });
    }

    function submitForm() {
      if (isSubmittingBooking) return;

      const liveValues = readDemoFormValues();
      const snapshot = pendingBookingSnapshot || liveValues;
      const booking = {
        name: (liveValues.name || snapshot.name || "").trim(),
        email: (liveValues.email || snapshot.email || "").trim(),
        phone: liveValues.phone || snapshot.phone || "",
        course: (liveValues.course || snapshot.course || "").trim(),
        rawDate: liveValues.rawDate || snapshot.rawDate || getMinAvailableDateStr(),
        formattedDate: formatReadableDate(liveValues.rawDate || snapshot.rawDate || getMinAvailableDateStr()),
        address: (liveValues.address || snapshot.address || "").trim(),
        slot: liveValues.slot || snapshot.slot || slot
      };

      if (!booking.email || !booking.name || !booking.phone) {
        if (errorMsgBody) {
          errorMsgBody.innerHTML = "Missing required booking fields (name, email, or mobile). Please re-open the form.";
        }
        return;
      }

      isSubmittingBooking = true;
      setOtpLoadingState(true, "Sending your demo booking email...");

      const emailParams = buildEmailPayload(booking);

      sendDemoEmail(emailParams)
        .then(function (response) {
          isSubmittingBooking = false;
          setOtpLoadingState(false);

          if (otpBox) otpBox.style.display = "none";
          resetOtpVerifiedState();
          pendingBookingSnapshot = null;
          otpConfirmedForCurrentBooking = false;

          showSuccessBookingModal(booking);
          console.log("Demo booking email sent:", response?.status, response?.text);
        })
        .catch(function (error) {
          isSubmittingBooking = false;
          setOtpLoadingState(false);
          console.error("Demo EmailJS error:", error);

          if (usingSharedDemoOtp && otpBox) {
            lockDemoPageForOtpRetry();
            otpBox.style.display = "flex";
          }

          const indicator = ensureStatusIndicator();
          indicator.className = "otp-auto-status-indicator";
          indicator.innerHTML = '<span style="color:#e11d48; font-weight:600;">✓ Phone verified, but email delivery failed. Please click Retry.</span>';
          if (errorMsgBody) {
            errorMsgBody.innerHTML = "Could not send booking email right now. Click Retry below or call +91-9816732055.";
          }
          if (otpPara) {
            otpPara.innerHTML = "Email delivery issue — tap Retry Submit.";
          }
          if (otpbutton) {
            otpbutton.textContent = "Retry Booking Submission";
            otpbutton.classList.add("active");
            otpbutton.disabled = false;
          }
        });
    }

    function resetDemoFormFields() {
      const formEl = document.getElementById("bookDemoForm") || getDemoModal()?.querySelector("form");
      if (formEl && typeof formEl.reset === "function") {
        formEl.reset();
      }
      populateCourses("");
      ensureDemoDateValue();
      window.validateSlotTime();
      const verifyWar = getVerifyWarEl();
      if (verifyWar) verifyWar.innerHTML = "";
    }

    function showSuccessBookingModal(booking) {
      const successModal = document.getElementById("successModal");
      const successSlotText = document.getElementById("successSlotText");
      const successDateText = document.getElementById("successDateText");
      const successUserName = document.getElementById("successUserName");
      const closeSuccessBtn = document.getElementById("closeSuccessBtn");
      const successOkBtn = document.getElementById("successOkBtn");
      const confettiContainer = document.getElementById("confettiContainer");

      if (successUserName) {
        successUserName.innerText = booking.name || "Student";
      }

      if (successSlotText) {
        successSlotText.innerText = booking.slot === "Morning"
          ? "Morning Slot (Before 12 PM)"
          : "Evening Slot";
      }

      if (successDateText) {
        successDateText.innerText = booking.formattedDate;
      }

      if (confettiContainer) {
        confettiContainer.innerHTML = "";
        const colors = ["#FF5532", "#4CAF50", "#FFD700", "#2196F3", "#FF9800", "#9C27B0", "#00BCD4"];
        for (let i = 0; i < 30; i++) {
          const piece = document.createElement("div");
          piece.className = "confetti";
          piece.style.left = Math.random() * 100 + "%";
          piece.style.background = colors[Math.floor(Math.random() * colors.length)];
          piece.style.animationDelay = (Math.random() * 1.5) + "s";
          piece.style.animationDuration = (2 + Math.random() * 2) + "s";
          piece.style.width = (5 + Math.random() * 6) + "px";
          piece.style.height = (5 + Math.random() * 6) + "px";
          confettiContainer.appendChild(piece);
        }
      }

      if (successModal) {
        successModal.style.display = "flex";
      }

      function closeSuccessModal() {
        if (successModal) {
          successModal.style.display = "none";
        }
        resetDemoFormFields();
      }

      if (closeSuccessBtn) closeSuccessBtn.onclick = closeSuccessModal;
      if (successOkBtn) successOkBtn.onclick = closeSuccessModal;
    }
  });
})();
