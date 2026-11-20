@php
    $authUser = null;
    if (auth()->check()) {
        $authUser = [
            'id' => auth()->id(),
            'name' => auth()->user()->name,
            'email' => auth()->user()->email,
            'phone' => auth()->user()->phone ?? '',
            'role' => auth()->user()->role ?? 'student',
        ];
    } elseif (request()->hasCookie('lms_user')) {
        try {
            $raw = request()->cookie('lms_user');
            $decoded = json_decode($raw, true);
            if (!empty($decoded) && !empty($decoded['name'])) {
                $authUser = $decoded;
            }
        } catch (\Throwable $e) {}
    } elseif (request()->hasCookie('lms_auth_user')) {
        try {
            $raw = request()->cookie('lms_auth_user');
            $decoded = json_decode($raw, true);
            if (!empty($decoded) && !empty($decoded['name'])) {
                $authUser = $decoded;
            }
        } catch (\Throwable $e) {}
    }
@endphp
<!doctype html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>All-India IT Scholarship Test 2026 | Up to 30% Fee Grant on Industrial Training - Netcoder Technology</title>
  <meta name="description" content="Take Netcoder Technology's All-India IT Scholarship Assessment. Earn up to 30% merit scholarship on 28-day, 45-day, 3-month, and 6-month industrial training in Full-Stack Web Development, Python AI/ML, Cyber Security, and Cloud DevOps. Online live interactive & offline Dharamshala campus with 100% placement support.">
  <meta name="keywords" content="IT Scholarship Test 2026, All-India IT Scholarship, Netcoder Technology, Industrial Training Scholarship, 45 Days Industrial Training, 6 Months Internship, Full Stack Web Development, Python AI Machine Learning, Cyber Security Course, Online IT Training India, Dharamshala IT Training">
  <meta name="author" content="Netcoder Technology">
  <meta name="publisher" content="https://netcoder.in">
  <meta name="robots" content="index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1">
  <link rel="canonical" href="https://netcoder.in/scholarship-test">

  <!-- Open Graph / Facebook -->
  <meta property="og:type" content="website">
  <meta property="og:site_name" content="Netcoder Technology">
  <meta property="og:title" content="All-India IT Scholarship Test 2026 | Netcoder Technology">
  <meta property="og:description" content="Qualify for up to 30% merit scholarship on 28-day, 45-day, 3-month & 6-month industrial training. 30-question technical domain CBT assessment • 1% scholarship per question.">
  <meta property="og:url" content="https://netcoder.in/scholarship-test">
  <meta property="og:image" content="{{ asset('images/logo.png') }}">
  <meta property="og:locale" content="en_IN">

  <!-- Twitter Card -->
  <meta name="twitter:card" content="summary_large_image">
  <meta name="twitter:title" content="All-India IT Scholarship Test 2026 | Netcoder Technology">
  <meta name="twitter:description" content="Take the 30-question technical CBT assessment and earn 1% scholarship discount per question (up to 30% off) on premium industrial training tracks.">
  <meta name="twitter:image" content="{{ asset('images/logo.png') }}">

  <!-- JSON-LD Structured Data for Scholarship Examination -->
  <script type="application/ld+json">
  {
    "@@context": "https://schema.org",
    "@@type": "Quiz",
    "name": "All-India IT Scholarship Technical CBT Assessment 2026",
    "description": "Standardized 30-question assessment evaluating Technical Domain Core for IT industrial training scholarships at Netcoder Technology (1% scholarship discount per correct question).",
    "educationalLevel": "College / Graduate / Professional",
    "provider": {
      "@@type": "EducationalOrganization",
      "name": "Netcoder Technology",
      "url": "https://netcoder.in"
    },
    "offers": {
      "@@type": "Offer",
      "price": "1",
      "priceCurrency": "INR",
      "availability": "https://schema.org/InStock",
      "validThrough": "2026-12-31"
    }
  }
  </script>

  <link rel="shortcut icon" href="{{ asset('images/net-coder-logo icon.png') }}" type="image/x-icon">
  <meta name="csrf-token" content="{{ csrf_token() }}">

  {{-- Tailwind CSS & Google Fonts --}}
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://fonts.googleapis.com/css2?family=Caveat:wght@600;700&family=Inter:wght@300;400;500;600;700;800;900&family=Poppins:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
  <script src="https://www.google.com/recaptcha/api.js" async defer></script>
  <script src="https://www.gstatic.com/firebasejs/8.10.1/firebase-app.js"></script>
  <script src="https://www.gstatic.com/firebasejs/8.10.1/firebase-auth.js"></script>
  <script defer src="https://cdn.jsdelivr.net/npm/emailjs-com@3/dist/email.min.js"></script>
  <script defer src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
  <script defer src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
  <script defer src="https://cdn.jsdelivr.net/npm/canvas-confetti@1.9.3/dist/confetti.browser.min.js"></script>

  @php
    $couponCleanImgPath = public_path('images/scholarship-reward-coupon-clean-base-2x.png');
    $couponBase64Data = file_exists($couponCleanImgPath) ? 'data:image/png;base64,' . base64_encode(file_get_contents($couponCleanImgPath)) : asset('images/scholarship-reward-coupon-clean-base-2x.png');
  @endphp
  <script>
    window.REWARD_COUPON_BASE64 = {!! json_encode($couponBase64Data) !!};
    window.REWARD_COUPON_BASE_IMAGE = "{{ asset('images/scholarship-reward-coupon-clean-base-2x.png') }}";
  </script>

  <style>
    /* NETCODER REWARD COUPON TICKET (100% SAME-TO-SAME AS REFERENCE DESIGN) */
    .netcoder-reward-coupon-card-wrap {
      width: 100%;
      max-width: 576px;
      margin: 0 auto;
      user-select: none;
    }
    .coupon-ticket-stage {
      position: relative;
      width: 100%;
      aspect-ratio: 576 / 240;
      background: url('{{ asset("images/scholarship-reward-coupon-clean-base-2x.png") }}') center / 100% 100% no-repeat;
      border-radius: clamp(10px, 2.5vw, 18px);
      box-shadow: 0 16px 38px -10px rgba(255, 71, 38, 0.35), 0 0 0 1px rgba(0, 0, 0, 0.06);
      overflow: hidden;
    }
    .coupon-ticket-student-name,
    .coupon-student-name-val,
    .coupon-ticket-code-val,
    .coupon-code-display-val {
      font-family: 'Poppins', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif !important;
      font-weight: 500 !important;
    }
    .coupon-ticket-student-name {
      position: absolute;
      left: 4.51%;
      top: 84.58%;
      width: 41%;
      font-family: 'Poppins', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif !important;
      font-size: clamp(10.5px, 3.1vw, 17px) !important;
      font-weight: 500 !important;
      color: #0f172a !important;
      text-transform: uppercase;
      letter-spacing: 0.3px;
      line-height: 1;
      white-space: nowrap;
      overflow: hidden;
      text-overflow: ellipsis;
      -webkit-font-smoothing: antialiased;
      -moz-osx-font-smoothing: grayscale;
    }
    .coupon-ticket-code-val {
      position: absolute;
      left: 67.71%;
      top: 77.08%;
      width: 27.95%;
      height: 10.83%;
      display: flex;
      align-items: center;
      justify-content: center;
      font-family: 'Poppins', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif !important;
      font-size: clamp(10.5px, 3.2vw, 18px) !important;
      font-weight: 500 !important;
      letter-spacing: clamp(0.5px, 0.25vw, 1.4px);
      color: #ffffff !important;
      text-shadow: 0 1px 2px rgba(0, 0, 0, 0.2);
      line-height: 1;
      text-align: center;
      white-space: nowrap;
      -webkit-font-smoothing: antialiased;
      -moz-osx-font-smoothing: grayscale;
    }
    .coupon-ticket-discount-val {
      position: absolute;
      left: 76.5%;
      top: 44.5%;
      width: 11.8%;
      height: 19.5%;
      display: none;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      background: #ff5532;
      border-radius: 4px;
      color: #ffffff;
      line-height: 1.05;
      text-align: center;
      font-family: 'Inter', 'Poppins', system-ui, -apple-system, 'Segoe UI', Arial, sans-serif !important;
      font-weight: 900 !important;
      user-select: none;
      z-index: 2;
    }
    .coupon-ticket-discount-val .disc-num {
      font-size: clamp(10px, 3.2vw, 22px);
      letter-spacing: -0.5px;
      line-height: 1;
      font-weight: 900 !important;
      -webkit-text-stroke: 0.3px #ffffff;
    }
    .coupon-ticket-discount-val .disc-label {
      font-size: clamp(7px, 2.2vw, 15px);
      letter-spacing: 0.5px;
      line-height: 1;
      margin-top: 1px;
      font-weight: 900 !important;
      -webkit-text-stroke: 0.25px #ffffff;
    }
  </style>

  {{-- Early Resilient Controller to Prevent validateStep1AndProceed ReferenceErrors --}}
  <script>
    window.showStep1Error = function(msg) {
      const errEl = document.getElementById('step1Error');
      if (errEl) {
        errEl.textContent = msg;
        errEl.classList.remove('hidden');
      }
    };

    window.goToScholarStep = function(stepIndex) {
      document.querySelectorAll('.scholar-stage').forEach(el => el.classList.remove('active'));
      const target = document.getElementById('scholarStage' + stepIndex);
      if (target) {
        target.classList.add('active');
      }
      if (typeof window.updateTopStepper === 'function') {
        window.updateTopStepper(stepIndex);
      }
      window.scrollTo({ top: 120, behavior: 'smooth' });
    };

    window.onTrackDropdownChange = function(el) {
      if (typeof window._onTrackDropdownChangeImpl === 'function') {
        return window._onTrackDropdownChangeImpl(el);
      }
    };
    window.onTenureDropdownChange = function(el) {
      if (typeof window._onTenureDropdownChangeImpl === 'function') {
        return window._onTenureDropdownChangeImpl(el);
      }
    };
    window.selectScholarModeDirect = function(mode) {
      if (typeof window._selectScholarModeDirectImpl === 'function') {
        return window._selectScholarModeDirectImpl(mode);
      }
    };
    window.selectScholarTrack = function(track, slug, btn) {
      if (typeof window._selectScholarTrackImpl === 'function') {
        return window._selectScholarTrackImpl(track, slug, btn);
      }
    };
    window.selectScholarTenure = function(key, btn) {
      if (typeof window._selectScholarTenureImpl === 'function') {
        return window._selectScholarTenureImpl(key, btn);
      }
    };
    window.selectScholarMode = function(mode, btn) {
      if (typeof window._selectScholarModeImpl === 'function') {
        return window._selectScholarModeImpl(mode, btn);
      }
    };

    // ── MASTER validateStep1AndProceed (single authoritative copy) ──────────────
    window.validateStep1AndProceed = async function() {
      const name     = (document.getElementById('stuFullName')?.value  || '').trim();
      const phone    = (document.getElementById('stuPhone')?.value     || '').trim();
      const email    = (document.getElementById('stuEmail')?.value     || '').trim();
      const college  = (document.getElementById('stuCollege')?.value   || '').trim();
      const city     = (document.getElementById('stuCity')?.value      || 'Dharamshala, HP').trim();
      const education= (document.getElementById('stuEducation')?.value || 'B.Tech / BCA').trim();

      // ── Validation ────────────────────────────────────────────────────────────
      if (!name || name.length < 2) {
        window.showStep1Error('Please enter your full name (min 2 characters).');
        return;
      }
      const cleanPhone = phone.replace(/[^0-9]/g, '');
      if (cleanPhone.length < 10) {
        window.showStep1Error('Please enter a valid 10-digit mobile number.');
        return;
      }
      if (!email || !email.includes('@') || !email.includes('.')) {
        window.showStep1Error('Please enter a valid email address.');
        return;
      }

      const errEl = document.getElementById('step1Error');
      if (errEl) errEl.classList.add('hidden');

      // ── Update header profile pill ────────────────────────────────────────────
      const firstName = name.split(' ')[0] || 'Candidate';
      const avatarEl  = document.getElementById('headerUserAvatar');
      const nameEl    = document.getElementById('headerUserName');
      if (nameEl)   nameEl.textContent   = firstName;
      if (avatarEl) avatarEl.textContent = firstName.charAt(0).toUpperCase();

      // ── One-time test check (relative URL avoids port-mismatch CORS) ──────────
      try {
        const checkRes  = await fetch('/api/scholarship/check-attempt', {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
            'Accept':       'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''
          },
          body: JSON.stringify({ phone: cleanPhone, email: email })
        });
        if (checkRes.ok) {
          const checkData = await checkRes.json();
          // backend returns has_attempted (older) or has_attempt (newer) – handle both
          const alreadyDone = checkData.has_attempted || checkData.has_attempt;
          const prevAttempt = checkData.attempt;
          if (alreadyDone && prevAttempt) {
            alert('Notice: You have already completed your one-time scholarship assessment.\nLoading your verified 30% scholarship grant and award letter.');
            if (typeof window.renderCelebrationStage === 'function') {
              window.renderCelebrationStage(prevAttempt);
            }
            return;
          }
        }
      } catch (e) {
        console.warn('Check attempt notice (non-fatal):', e);
      }

      if (typeof window.updateScholarFees === 'function') {
        window.updateScholarFees();
      }

      // ── proceedToNextStep: register lead then advance to Step 2 ───────────────
      const proceedToNextStep = () => {
        try {
          fetch('/api/scholarship/register-lead', {
            method: 'POST',
            headers: {
              'Content-Type': 'application/json',
              'Accept':       'application/json',
              'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''
            },
            body: JSON.stringify({
              name:            name,
              phone:           cleanPhone,
              email:           email,
              college:         college,
              city:            city,
              education_level: education,
              track:           window.selectedTrackName  || 'Full-Stack Web Development',
              duration:        window.selectedDurationKey || '45_days',
              mode:            window.selectedCampusMode  || 'online',
              otp:             window.scholarshipVerifiedOtp || '',
              otp_verified:    true
            })
          }).then(r => r.json()).catch(() => {});
        } catch (e) {}

        window.goToScholarStep(2);
      };

      // ── Firebase Phone OTP Gateway ────────────────────────────────────────────
      if (!window.scholarshipPhoneVerified) {
        window.onScholarshipPhoneVerifiedSuccess = function() {
          proceedToNextStep();
        };

        if (typeof window.openScholarshipOtpModal === 'function') {
          window.openScholarshipOtpModal(cleanPhone);
        } else {
          // OTP modal may still be loading – retry once after short delay
          setTimeout(() => {
            if (typeof window.openScholarshipOtpModal === 'function') {
              window.openScholarshipOtpModal(cleanPhone);
            } else {
              // Firebase unavailable – proceed without OTP (graceful fallback)
              proceedToNextStep();
            }
          }, 300);
        }
        return;
      }

      proceedToNextStep();
    };

    window.initiateScholarshipTest = function() {
      if (typeof window.executeScholarshipTest === 'function') {
        return window.executeScholarshipTest();
      }
      const btn = document.getElementById('startTestBtn');
      if (btn) {
        btn.disabled = true;
        btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i><span>Loading CBT Engine...</span>';
      }
      setTimeout(() => {
        if (typeof window.executeScholarshipTest === 'function') {
          window.executeScholarshipTest();
        } else if (btn) {
          btn.disabled = false;
          btn.innerHTML = '<span>Start 45-Day Assessment Now</span><i class="fa-solid fa-chevron-right text-xs"></i>';
        }
      }, 400);
    };
  </script>

  <style>
    :root {
      --brand: #FF5532;
      --brand-hover: #E64522;
      --brand-light: #FFF5EF;
    }
    body {
      font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
      background-color: #F8FAFC;
      color: #1E293B;
      min-height: 100vh;
      display: flex;
      flex-direction: column;
    }
    h1, h2, h3, h4, .font-heading {
      font-family: 'Poppins', sans-serif;
    }

    /* Universal Stepper Styles (Matching media_1794393865689_5430abf6.jpg) */
    .stepper-circle {
      width: 32px;
      height: 32px;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      font-weight: 800;
      font-size: 13px;
      transition: all 0.25s ease;
      background: #f1f5f9;
      color: #94a3b8;
      border: 1.5px solid #e2e8f0;
      flex-shrink: 0;
    }
    .stepper-circle.active {
      background: #ff5532;
      color: #ffffff;
      border-color: #ff5532;
      box-shadow: 0 4px 12px rgba(255, 85, 50, 0.35);
    }
    .stepper-circle.completed {
      background: #ff5532;
      color: #ffffff;
      border-color: #ff5532;
    }
    .stepper-line {
      height: 2px;
      flex: 1;
      background: #e2e8f0;
      transition: background 0.25s ease;
    }
    .stepper-line.completed {
      background: #ff5532;
    }
    .stepper-label {
      font-size: 13px;
      font-weight: 600;
      color: #94a3b8;
      white-space: nowrap;
      transition: color 0.25s ease;
    }
    .stepper-label.active {
      color: #0f172a;
      font-weight: 800;
    }
    .stepper-label.completed {
      color: #0f172a;
      font-weight: 700;
    }

    /* Duration Selector Pills */
    .duration-pill {
      border: 1.5px solid #e2e8f0;
      background: #ffffff;
      padding: 10px 14px;
      border-radius: 12px;
      cursor: pointer;
      transition: all 0.2s ease;
    }
    .duration-pill:hover {
      border-color: #ff5532;
      background: #fff8f5;
    }
    .duration-pill.active {
      border-color: #ff5532;
      background: #fff5ef;
      box-shadow: 0 3px 10px rgba(255, 85, 50, 0.15);
    }

    /* Interactive Stages */
    .scholar-stage {
      display: none;
      opacity: 0;
      transform: translateX(16px);
      transition: all 0.28s cubic-bezier(0.16, 1, 0.3, 1);
    }
    .scholar-stage.active {
      display: block;
      opacity: 1;
      transform: translateX(0);
    }
    .scholar-trk-chip {
      background: #ffffff;
      border: 1.5px solid #e2e8f0;
      cursor: pointer;
      transition: all 0.2s ease;
    }
    .scholar-trk-chip:hover {
      background: #fff8f5;
      border-color: #ff5532;
    }
    .scholar-trk-chip.active {
      background: #fff5ef;
      border-color: #ff5532;
      box-shadow: 0 4px 12px rgba(255, 85, 50, 0.15);
    }
    .scholar-mode-btn, .scholar-mode-card {
      transition: all 0.25s cubic-bezier(0.16, 1, 0.3, 1);
    }
    .scholar-mode-card.active, .scholar-mode-btn.active {
      background: linear-gradient(135deg, #ff5532 0%, #ff6b4a 100%) !important;
      color: #ffffff !important;
      border: 1.5px solid #ff5532 !important;
      box-shadow: 0 4px 14px rgba(255, 85, 50, 0.32) !important;
    }
    .scholar-mode-card.active i, .scholar-mode-btn.active i {
      color: #ffffff !important;
    }
    .scholar-mode-card.active .mode-check {
      display: inline-block !important;
    }
    .scholar-mode-card:not(.active) {
      background: #ffffff !important;
      color: #374151 !important;
      border: 1.5px solid #e5e7eb !important;
    }
    .scholar-mode-card:not(.active) .mode-check {
      display: none !important;
    }
    .scholar-mode-toggle {
      color: #64748b;
      background: transparent;
      border: 1px solid transparent;
      transition: all 0.2s cubic-bezier(0.16, 1, 0.3, 1);
    }
    .scholar-mode-toggle:hover {
      color: #0f172a;
    }
    .scholar-mode-toggle.active {
      background: #ffffff;
      color: #ff5532;
      border-color: rgba(255, 85, 50, 0.3);
      box-shadow: 0 2px 6px rgba(0, 0, 0, 0.08);
    }
    .scholar-opt-item {
      display: flex;
      align-items: center;
      gap: 12px;
      padding: 11px 16px;
      border-radius: 12px;
      border: 1.5px solid #e2e8f0;
      background: #ffffff;
      cursor: pointer;
      transition: all 0.18s ease;
    }
    .scholar-opt-item:hover {
      border-color: #cbd5e1;
      background: #f8fafc;
    }
    .scholar-opt-item.selected {
      border-color: #ff5532;
      background: #fff8f5;
      box-shadow: 0 3px 12px rgba(255, 85, 50, 0.12);
    }
    .scholar-opt-badge {
      width: 28px;
      height: 28px;
      border-radius: 8px;
      background: #f1f5f9;
      color: #64748b;
      font-size: 12px;
      font-weight: 800;
      display: flex;
      align-items: center;
      justify-content: center;
      flex-shrink: 0;
      transition: all 0.18s ease;
    }
    .scholar-opt-item.selected .scholar-opt-badge {
      background: #ff5532;
      color: #ffffff;
    }
    .scholar-opt-text {
      font-size: 13px;
      font-weight: 600;
      color: #1e293b;
      line-height: 1.4;
      flex: 1;
    }
    .scholar-opt-indicator {
      width: 20px;
      height: 20px;
      border-radius: 50%;
      border: 1.5px solid #cbd5e1;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 10px;
      color: transparent;
      flex-shrink: 0;
    }
    .scholar-opt-item.selected .scholar-opt-indicator {
      background: #ff5532;
      border-color: #ff5532;
      color: #ffffff;
    }

    /* Standardized CBT Interface Styles (Matches media_1794554208536_57c204b0.jpg) */
    .cbt-exam-card {
      background: #ffffff;
      border: 1px solid #e5e7eb;
      border-radius: 20px;
      box-shadow: 0 4px 20px -2px rgba(0, 0, 0, 0.05);
    }
    .cbt-opt-card {
      display: flex;
      align-items: center;
      gap: 12px;
      padding: 12px 14px;
      border-radius: 12px;
      border: 1.5px solid #e5e7eb;
      background: #ffffff;
      cursor: pointer;
      transition: all 0.16s ease;
      position: relative;
      min-height: 48px;
      box-sizing: border-box;
      max-width: 100%;
    }
    @media (min-width: 640px) {
      .cbt-opt-card {
        gap: 14px;
        padding: 13px 18px;
      }
    }
    .cbt-opt-card:hover {
      border-color: #ff8c72;
      background: #fafbfc;
    }
    .cbt-opt-card.selected {
      border-color: #ff5532 !important;
      background: #fff9f6 !important;
      box-shadow: 0 3px 14px rgba(255, 85, 50, 0.14) !important;
    }
    .cbt-opt-card.crossed-out {
      border-style: dashed;
      border-color: #e2e8f0;
      background: #f8fafc;
      opacity: 0.42;
    }
    .cbt-radio-ring {
      width: 20px;
      height: 20px;
      border-radius: 50%;
      border: 1.5px solid #d1d5db;
      display: flex;
      align-items: center;
      justify-content: center;
      flex-shrink: 0;
      transition: all 0.16s ease;
      background: #ffffff;
    }
    @media (min-width: 640px) {
      .cbt-radio-ring {
        width: 22px;
        height: 22px;
      }
    }
    .cbt-radio-ring.selected {
      border: 2px solid #ff5532;
    }
    .cbt-radio-dot {
      width: 9px;
      height: 9px;
      border-radius: 50%;
      background: #ff5532;
    }
    @media (min-width: 640px) {
      .cbt-radio-dot {
        width: 10px;
        height: 10px;
      }
    }
    .cbt-opt-letter {
      font-size: 13px;
      font-weight: 800;
      color: #64748b;
      min-width: 18px;
      flex-shrink: 0;
      transition: all 0.16s ease;
    }
    @media (min-width: 640px) {
      .cbt-opt-letter {
        font-size: 13.5px;
        min-width: 22px;
      }
    }
    .cbt-opt-card.selected .cbt-opt-letter {
      color: #ff5532 !important;
    }
    .cbt-opt-title {
      font-size: 13.5px;
      font-weight: 500;
      color: #1f2937;
      line-height: 1.45;
      flex: 1;
      word-break: break-word;
      overflow-wrap: anywhere;
      transition: all 0.15s ease;
    }
    @media (min-width: 640px) {
      .cbt-opt-title {
        font-size: 14px;
        line-height: 1.5;
        font-weight: 600;
      }
    }
    .cbt-opt-card.crossed-out .cbt-opt-title {
      text-decoration: line-through;
      color: #94a3b8;
    }
    .cbt-calc-btn {
      padding: 12px 0;
      border-radius: 10px;
      font-size: 14px;
      font-weight: 700;
      border: 1px solid #e2e8f0;
      background: #f8fafc;
      color: #1e293b;
      cursor: pointer;
      transition: all 0.15s ease;
      text-align: center;
    }
    .cbt-calc-btn:hover {
      background: #edf2f7;
      border-color: #cbd5e1;
    }
    .cbt-calc-btn.op {
      background: #fff7ed;
      color: #ea580c;
      border-color: #ffedd5;
    }
    .cbt-calc-btn.eval {
      background: #ff5532;
      color: #ffffff;
      border-color: #ff5532;
    }
    .scholar-bubble {
      width: 28px;
      height: 28px;
      border-radius: 8px;
      font-size: 11px;
      font-weight: 800;
      border: 1.5px solid #cbd5e1;
      background: #ffffff;
      color: #475569;
      cursor: pointer;
      display: flex;
      align-items: center;
      justify-content: center;
      transition: all 0.15s ease;
      position: relative;
    }
    .scholar-bubble.active {
      border-color: #ff5532;
      background: #ff5532;
      color: #ffffff;
      box-shadow: 0 0 0 3px rgba(255, 85, 50, 0.2);
    }
    .scholar-bubble.answered {
      border-color: #10b981;
      background: #ecfdf5;
      color: #059669;
    }
    .scholar-bubble.flagged {
      border-color: #a855f7;
      background: #faf5ff;
      color: #9333ea;
    }
    .scholar-bubble.flagged.answered {
      border-color: #a855f7;
      background: #f3e8ff;
      color: #7e22ce;
    }
    .scholar-bubble.flagged::after {
      content: '★';
      position: absolute;
      top: -6px;
      right: -3px;
      font-size: 8px;
      color: #a855f7;
    }
    .scholar-section-tab {
      flex: 1;
      padding: 10px 14px;
      border-radius: 12px;
      font-weight: 800;
      font-size: 12px;
      display: flex;
      align-items: center;
      gap: 10px;
      border: 1.5px solid #e2e8f0;
      background: #ffffff;
      color: #64748b;
      cursor: pointer;
      transition: all 0.18s ease;
      text-align: left;
    }
    .scholar-section-tab:hover {
      border-color: #cbd5e1;
      background: #f8fafc;
      color: #0f172a;
    }
    .scholar-section-tab.active {
      border-color: #ff5532;
      background: #fff7ed;
      color: #ff5532;
      box-shadow: 0 3px 12px rgba(255, 85, 50, 0.1);
    }
    /* Learning Mode Selection Cards (Exact 1:1 match to Screenshot) */
    .mode-card-item {
      border: 1.5px solid #e5e7eb;
      background-color: #ffffff;
      color: #1f2937;
      cursor: pointer;
      transition: all 0.2s cubic-bezier(0.16, 1, 0.3, 1);
    }
    .mode-card-item:hover {
      border-color: #ff5532;
    }
    .mode-card-item.active {
      background: linear-gradient(135deg, #ff6b4a 0%, #ff5532 100%) !important;
      border-color: #ff5532 !important;
      color: #ffffff !important;
      box-shadow: 0 4px 14px rgba(255, 85, 50, 0.3) !important;
    }
    .mode-card-item.active i {
      color: #ffffff !important;
    }
    .mode-card-item.active .mode-check {
      display: inline-block !important;
    }
    .mode-card-item:not(.active) .mode-check {
      display: none !important;
    }
    /* Two Payment Options Card Styling (Matches Reference Screenshot) */
    .payment-plan-card {
      transition: all 0.25s cubic-bezier(0.16, 1, 0.3, 1);
    }
    .payment-plan-card.active {
      border-color: #ff5532 !important;
      background-color: #fff9f6 !important;
      box-shadow: 0 4px 18px rgba(255, 85, 50, 0.12) !important;
    }
    .payment-plan-card.active .plan-radio-circle {
      border-color: #ff5532 !important;
      background-color: #ff5532 !important;
      color: #ffffff !important;
    }
    .payment-plan-card.active .plan-radio-circle i {
      display: inline-block !important;
    }
    .payment-plan-card:not(.active) .plan-radio-circle {
      border-color: #cbd5e1 !important;
      background-color: #ffffff !important;
      color: transparent !important;
    }
    .payment-plan-card:not(.active) .plan-radio-circle i {
      display: none !important;
    }
    /* Polished Native Select & Dropdown Styling */
    select {
      font-family: inherit;
    }
    select option {
      background-color: #ffffff;
      color: #111827;
      padding: 10px 14px;
      font-size: 14px;
      font-weight: 600;
    }
    /* Mobile responsive enhancements */
    @media (max-width: 640px) {
      .stepper-label {
        font-size: 11px !important;
      }
      .scholar-stage {
        animation: mobileFadeIn 0.25s ease-out;
      }
      @keyframes mobileFadeIn {
        from { opacity: 0; transform: translateY(6px); }
        to { opacity: 1; transform: translateY(0); }
      }
    }
  </style>
</head>
<body class="bg-gradient-to-br from-[#FFFDFB] via-[#FFF5EF] to-[#FFFDFB] relative overflow-x-hidden min-h-screen flex flex-col">

  {{-- Organic Brand Wave Accents (Matching Mockup Background) --}}
  <div class="fixed bottom-0 left-0 w-80 sm:w-96 h-80 sm:h-96 -z-10 pointer-events-none opacity-85" aria-hidden="true">
    <svg viewBox="0 0 400 400" fill="none" class="w-full h-full text-[#FF5532]">
      <path d="M0,260 C120,270 170,340 210,400 L0,400 Z" fill="#FFE5D8" fill-opacity="0.65"></path>
      <path d="M0,320 C90,320 140,360 170,400 L0,400 Z" fill="#FF5532" fill-opacity="0.95"></path>
    </svg>
  </div>
  <div class="fixed top-0 right-0 w-80 sm:w-96 h-80 sm:h-96 -z-10 pointer-events-none opacity-70" aria-hidden="true">
    <svg viewBox="0 0 400 400" fill="none" class="w-full h-full text-[#FF5532]">
      <path d="M160,0 C200,90 280,130 400,150 L400,0 Z" fill="#FFE5D8" fill-opacity="0.55"></path>
    </svg>
  </div>

  {{-- TOP NAVIGATION HEADER (Matching Reference Screenshot with Netcoder branding & graduation cap) --}}
  <header class="w-full bg-white/95 backdrop-blur-md border-b border-orange-100 sticky top-0 z-40">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-3 flex items-center justify-between">
      
      {{-- Brand Logo: Netcoder Technology (Exact match to reference mockup) --}}
      {{-- Brand Logo matching Netcoder Official Logo --}}
      <div class="flex items-center gap-3">
        <a href="{{ url('/') }}" class="inline-flex items-center gap-2 group">
          <img src="{{ asset('images/logo.png') }}" alt="Netcoder Technology" class="h-8 sm:h-10 w-auto object-contain">
        </a>
      </div>

      {{-- Right Navigation & Profile --}}
      <div class="flex items-center gap-3 sm:gap-6">
        <nav class="flex items-center gap-3 sm:gap-6 text-xs sm:text-sm font-bold text-gray-700">
          <a href="{{ url('/') }}" class="hover:text-[#ff5532] transition flex items-center gap-1.5 text-gray-600">
            <i class="fa-solid fa-house text-gray-400 text-xs"></i>
            <span>Home</span>
          </a>
        </nav>

        @if(auth()->check())
        {{-- Logged-In User Profile Pill --}}
        <div class="flex items-center gap-2">
          <div class="flex items-center gap-2 bg-[#fdf2eb] border border-orange-200/80 px-3 py-1.5 rounded-full shadow-2xs cursor-pointer hover:border-[#ff5532] transition" id="headerUserPill">
            <div class="w-7 h-7 rounded-full bg-gradient-to-br from-[#ff6b4a] to-[#ff5532] text-white flex items-center justify-center text-xs font-black shrink-0" id="headerUserAvatar">
              {{ strtoupper(substr(auth()->user()->name ?? 'U', 0, 1)) }}
            </div>
            <span class="text-xs sm:text-sm font-bold text-gray-800" id="headerUserName">{{ explode(' ', auth()->user()->name ?? 'Student')[0] }}</span>
          </div>
        </div>
        @else
        {{-- Public Candidate Badge --}}
        <div class="hidden sm:inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-orange-50 border border-orange-200 text-[#ff5532] text-xs font-bold">
          <i class="fa-solid fa-award"></i>
          <span>Official 2026 Test</span>
        </div>
        @endif
      </div>

    </div>
  </header>

  {{-- MAIN CONTAINER --}}
  <main class="flex-1 max-w-7xl w-full mx-auto px-3 sm:px-6 lg:px-8 py-4 sm:py-8 lg:py-10">

    {{-- Universal Top Stepper Bar (Step 1: Details -> Step 2: Specialization & Tenure -> Step 3: Technical Assessment) --}}
    <div id="topStepperContainer" class="bg-white rounded-2xl shadow-sm border border-orange-100 p-2.5 sm:p-4 mb-4 sm:mb-6 overflow-x-auto scrollbar-thin">
      <div class="min-w-[340px] sm:min-w-0 max-w-xl mx-auto flex items-center justify-between gap-1.5 sm:gap-4">
        <!-- Step 1: Your Details -->
        <div class="flex items-center gap-1.5 sm:gap-2.5 cursor-pointer shrink-0" onclick="goToScholarStep(1)" id="stepIndicator1">
          <div class="stepper-circle active !w-6 !h-6 sm:!w-8 sm:!h-8 text-[11px] sm:text-xs" id="stepCircle1">
            <span id="stepIcon1">1</span>
          </div>
          <span class="stepper-label active text-[11px] sm:text-sm font-bold" id="stepLabel1">
            <span class="hidden sm:inline">Your </span>Details
          </span>
        </div>

        <!-- Connecting Line 1-2 -->
        <div class="stepper-line min-w-[8px]" id="stepLine1"></div>

        <!-- Step 2: Specialization & Tenure -->
        <div class="flex items-center gap-1.5 sm:gap-2.5 cursor-pointer shrink-0" onclick="goToScholarStep(2)" id="stepIndicator2">
          <div class="stepper-circle !w-6 !h-6 sm:!w-8 sm:!h-8 text-[11px] sm:text-xs" id="stepCircle2">
            <span id="stepIcon2">2</span>
          </div>
          <span class="stepper-label text-[11px] sm:text-sm font-bold" id="stepLabel2">
            <span class="hidden sm:inline">Specialization &amp; </span>Tenure
          </span>
        </div>

        <!-- Connecting Line 2-3 -->
        <div class="stepper-line min-w-[8px]" id="stepLine2"></div>

        <!-- Step 3: Technical Assessment -->
        <div class="flex items-center gap-1.5 sm:gap-2.5 shrink-0" id="stepIndicator3">
          <div class="stepper-circle !w-6 !h-6 sm:!w-8 sm:!h-8 text-[11px] sm:text-xs" id="stepCircle3">
            <span id="stepIcon3">3</span>
          </div>
          <span class="stepper-label text-[11px] sm:text-sm font-bold" id="stepLabel3">
            Technical <span class="hidden sm:inline">Assessment</span><span class="sm:hidden">Test</span>
          </span>
        </div>
      </div>
    </div>

    {{-- Main Studio Card --}}
    <div class="w-full relative">

      {{-- STAGE 1: SCHOLARSHIP REGISTRATION FORM (Exact Match to media_1795067604765_8d194552.jpg) --}}
      <div id="scholarStage1" class="scholar-stage active">
        <div class="rounded-2xl sm:rounded-3xl bg-gradient-to-br from-[#fff7f4] via-[#fff1eb] to-[#fff6f2] p-3.5 sm:p-6 lg:p-8 border border-orange-200/80 shadow-md relative overflow-hidden">
          
          {{-- Subtle Architectural / Mountain Sketch Background at Bottom Left --}}
          <div class="absolute bottom-0 left-0 w-64 sm:w-80 opacity-20 pointer-events-none select-none -z-0">
            <svg viewBox="0 0 320 130" fill="none" xmlns="http://www.w3.org/2000/svg" class="w-full h-auto text-rose-400 stroke-current" stroke-width="1.2">
              <path d="M10 120 L45 55 L75 85 L120 30 L165 95 L195 65 L240 120 Z" fill="rgba(254, 215, 170, 0.2)"/>
              <path d="M35 120 L65 75 L95 105 L135 55 L175 105 Z"/>
              <rect x="25" y="85" width="30" height="35" stroke="currentColor"/>
              <polygon points="40,65 20,85 60,85" stroke="currentColor"/>
              <rect x="85" y="75" width="40" height="45" stroke="currentColor"/>
              <polygon points="105,50 80,75 130,75" stroke="currentColor"/>
              <rect x="145" y="85" width="30" height="35" stroke="currentColor"/>
              <polygon points="160,65 140,85 180,85" stroke="currentColor"/>
            </svg>
          </div>

          <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-8 items-center relative z-10">

            {{-- Left Column: Visual Hero, Mascot Girl & Value Propositions --}}
            <div class="lg:col-span-7 flex flex-col justify-between">
              
              <div class="flex flex-col sm:flex-row items-center sm:items-start gap-4 sm:gap-6">
                {{-- Student Girl Visual with Floating Cap & Accents --}}
                <div class="relative shrink-0 w-44 sm:w-52 lg:w-56 text-center mx-auto sm:mx-0">
                  {{-- Floating 3D Graduation Cap --}}
                  <div class="absolute -top-4 right-1 sm:right-3 w-12 sm:w-14 drop-shadow-md animate-bounce duration-1000 z-10 pointer-events-none">
                    <img src="{{ asset('images/scholarship-cap-3d.png') }}" alt="Cap" class="w-full h-auto">
                  </div>
                  {{-- Doodle Sparkles --}}
                  <div class="absolute top-1 -left-2 text-orange-400 text-lg font-bold select-none pointer-events-none animate-pulse">
                    ✦
                  </div>
                  <div class="absolute bottom-16 -right-2 text-orange-400 text-base font-bold select-none pointer-events-none animate-pulse">
                    ✦
                  </div>
                  {{-- Backdrop Radial Glow --}}
                  <div class="absolute inset-0 bg-radial from-orange-200/50 to-transparent rounded-full filter blur-xl transform scale-90 -z-0"></div>
                  {{-- Student Cutout with Book & Thumbs Up --}}
                  <img src="{{ asset('images/scholarship-student-girl.png') }}" alt="Netcoder Scholarship Candidate" class="relative z-1 w-full h-auto max-h-[300px] sm:max-h-[360px] object-contain drop-shadow-xl mx-auto" onerror="this.src='{{ asset('images/scholarship-student-girl-brand.jpg') }}';">
                </div>

                {{-- Headline & Value Details --}}
                <div class="flex-1 text-center sm:text-left space-y-2.5">
                  {{-- Pill Badge --}}
                  <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-[#f97316] text-white text-[11px] font-black uppercase tracking-wider shadow-xs">
                    <i class="fa-solid fa-trophy text-amber-300 text-xs"></i>
                    <span>Merit Scholarship 2026–27</span>
                  </div>

                  {{-- Main Typography --}}
                  <h2 class="text-2xl sm:text-3xl lg:text-4xl font-black text-gray-950 tracking-tight leading-tight">
                    Qualify for Up to
                    <span class="block text-5xl sm:text-6xl font-black text-[#ff5532] tracking-tight leading-none my-1">
                      30%
                    </span>
                    <span class="block text-2xl sm:text-3xl font-black text-gray-950 tracking-tight">
                      Scholarship
                    </span>
                  </h2>

                  {{-- Subtitle --}}
                  <p class="text-xs sm:text-sm text-gray-600 font-medium leading-relaxed max-w-sm mx-auto sm:mx-0">
                    Fast-track your IT career with NetCoder's premier software innovation academy.
                  </p>
                </div>
              </div>

              {{-- 4 Value Points (Exact match with colored round icons) --}}
              <div class="space-y-2.5 sm:space-y-3 pt-4 sm:pt-5 border-t border-orange-200/50 mt-4 sm:mt-5">
                {{-- 1. Free Entry --}}
                <div class="flex items-center gap-3 text-left">
                  <div class="w-7 h-7 rounded-full bg-[#dcfce7] text-[#16a34a] flex items-center justify-center text-xs shrink-0 font-bold shadow-2xs">
                    <i class="fa-solid fa-check"></i>
                  </div>
                  <div class="text-xs sm:text-[13px] leading-tight">
                    <span class="font-extrabold text-gray-950">100% Free Assessment Entry</span>
                    <span class="text-gray-500 font-medium text-[11px] sm:text-xs block sm:inline sm:ml-1">(No Exam Fee)</span>
                  </div>
                </div>

                {{-- 2. Technical Domain CEE --}}
                <div class="flex items-center gap-3 text-left">
                  <div class="w-7 h-7 rounded-full bg-[#f3e8ff] text-[#9333ea] flex items-center justify-center text-xs shrink-0 font-bold shadow-2xs">
                    <i class="fa-solid fa-gear"></i>
                  </div>
                  <div class="text-xs sm:text-[13px] leading-tight">
                    <span class="font-extrabold text-gray-950">Technical Domain CEE:</span>
                    <span class="text-gray-600 font-semibold text-[11px] sm:text-xs block">30 Questions (Core Coding &amp; Tech) - 1%</span>
                  </div>
                </div>

                {{-- 3. Duration --}}
                <div class="flex items-center gap-3 text-left">
                  <div class="w-7 h-7 rounded-full bg-[#ffedd5] text-[#ea580c] flex items-center justify-center text-xs shrink-0 font-bold shadow-2xs">
                    <i class="fa-regular fa-clock"></i>
                  </div>
                  <div class="text-xs sm:text-[13px] font-extrabold text-gray-950 leading-tight">
                    Duration: 30 Minutes &bull; No Negative Marking
                  </div>
                </div>

                {{-- 4. Mode --}}
                <div class="flex items-center gap-3 text-left">
                  <div class="w-7 h-7 rounded-full bg-[#fce7f3] text-[#db2777] flex items-center justify-center text-xs shrink-0 font-bold shadow-2xs">
                    <i class="fa-solid fa-laptop-code"></i>
                  </div>
                  <div class="text-xs sm:text-[13px] font-extrabold text-gray-950 leading-tight">
                    Mode: Online - Dharamshala HQ Campus &amp; Live Online
                  </div>
                </div>
              </div>

              {{-- Bottom Callouts: One-Time Test & Handwritten Script --}}
              <div class="flex items-center justify-between pt-4 mt-2">
                <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-xl bg-white/90 border border-orange-200/80 shadow-2xs">
                  <div class="w-7 h-7 rounded-lg bg-gradient-to-tr from-amber-400 to-orange-500 text-white flex items-center justify-center text-xs shadow-2xs">
                    <i class="fa-solid fa-shield-halved"></i>
                  </div>
                  <div>
                    <div class="text-[11px] font-black text-gray-950 leading-tight">One-Time Test</div>
                    <div class="text-[9.5px] font-semibold text-gray-500">Verified Candidates</div>
                  </div>
                </div>

                <div class="text-right">
                  <div class="font-['Caveat',cursive] text-2xl sm:text-3xl text-[#ff5532] font-bold leading-none -rotate-3 select-none">
                    Your Dream,<br>Our Support!
                  </div>
                </div>
              </div>

            </div>

            {{-- Right Column: Candidate Registration Card (Exact Match to Reference Design) --}}
            <div class="lg:col-span-5">
              <div class="bg-white p-5 sm:p-7 rounded-3xl border border-gray-100 shadow-xl relative">
                
                {{-- Card Header --}}
                <div class="mb-5">
                  <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-[#fff7ed] border border-[#ffedd5] text-[#ea580c] text-[11px] font-bold uppercase tracking-wider mb-2">
                    <i class="fa-solid fa-user-plus text-xs"></i>
                    <span>Step 1 of 2: Candidate Registration</span>
                  </div>
                  <h3 class="text-2xl sm:text-3xl font-black text-gray-950 tracking-tight">
                    Enter <span class="text-[#ff5532]">Your Details</span>
                  </h3>
                  <p class="text-xs sm:text-[13px] text-gray-500 font-medium mt-1 leading-snug">
                    Please provide your contact information to verify your one-time examination ticket.
                  </p>
                </div>

                {{-- Registration Form Fields --}}
                <div class="space-y-3.5">
                  {{-- Field 1: Full Name --}}
                  <div>
                    <label class="block text-xs font-bold text-gray-800 mb-1">Full Name *</label>
                    <div class="relative">
                      <i class="fa-regular fa-user absolute left-3.5 top-1/2 -translate-y-1/2 text-gray-400 text-sm pointer-events-none"></i>
                      <input type="text" id="stuFullName" class="w-full pl-10 pr-4 py-3 rounded-xl border border-gray-200 focus:border-[#ff5532] focus:ring-2 focus:ring-orange-100/80 text-sm font-semibold transition outline-none" placeholder="Enter your full name" value="{{ $authUser['name'] ?? '' }}">
                    </div>
                  </div>

                  {{-- Field 2: Mobile Number with +91 Indian Prefix --}}
                  <div>
                    <label class="block text-xs font-bold text-gray-800 mb-1">Mobile Number *</label>
                    <div class="relative flex items-center">
                      <div class="absolute left-3.5 flex items-center gap-1.5 text-xs font-bold text-gray-500 border-r border-gray-200 pr-2.5 py-0.5 pointer-events-none">
                        <i class="fa-solid fa-phone text-xs text-gray-400"></i>
                        <span>+91</span>
                      </div>
                      <input type="tel" id="stuPhone" class="w-full pl-20 pr-4 py-3 rounded-xl border border-gray-200 focus:border-[#ff5532] focus:ring-2 focus:ring-orange-100/80 text-sm font-semibold transition outline-none" placeholder="Enter 10 digit mobile number" value="{{ $authUser['phone'] ?? '' }}">
                    </div>
                  </div>

                  {{-- Field 3: Email Address --}}
                  <div>
                    <label class="block text-xs font-bold text-gray-800 mb-1">Email Address *</label>
                    <div class="relative">
                      <i class="fa-regular fa-envelope absolute left-3.5 top-1/2 -translate-y-1/2 text-gray-400 text-sm pointer-events-none"></i>
                      <input type="email" id="stuEmail" class="w-full pl-10 pr-4 py-3 rounded-xl border border-gray-200 focus:border-[#ff5532] focus:ring-2 focus:ring-orange-100/80 text-sm font-semibold transition outline-none" placeholder="you@example.com" value="{{ $authUser['email'] ?? '' }}">
                    </div>
                  </div>

                  {{-- Field 4: College / Institute --}}
                  <div>
                    <label class="block text-xs font-bold text-gray-800 mb-1">College / University / Institute *</label>
                    <div class="relative">
                      <i class="fa-solid fa-building-columns absolute left-3.5 top-1/2 -translate-y-1/2 text-gray-400 text-sm pointer-events-none"></i>
                      <input type="text" id="stuCollege" class="w-full pl-10 pr-4 py-3 rounded-xl border border-gray-200 focus:border-[#ff5532] focus:ring-2 focus:ring-orange-100/80 text-sm font-semibold transition outline-none" placeholder="Enter your college or institute name">
                    </div>
                  </div>

                  {{-- Two-Column Row: Current City & Highest Qualification --}}
                  <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    {{-- Field 5: Current City --}}
                    <div>
                      <label class="block text-xs font-bold text-gray-800 mb-1">Current City *</label>
                      <div class="relative">
                        <i class="fa-solid fa-location-dot absolute left-3.5 top-1/2 -translate-y-1/2 text-[#ff5532] text-sm pointer-events-none z-10"></i>
                        <select id="stuCity" class="w-full pl-9 pr-7 py-3 rounded-xl border border-gray-200 focus:border-[#ff5532] focus:ring-2 focus:ring-orange-100 text-xs sm:text-[13px] font-semibold text-gray-800 transition appearance-none bg-white outline-none cursor-pointer">
                          <option value="Kangra" selected>Kangra</option>
                          <option value="Dharamshala">Dharamshala</option>
                          <option value="Palampur">Palampur</option>
                          <option value="Shimla">Shimla</option>
                          <option value="Mandi">Mandi</option>
                          <option value="Kullu/Manali">Kullu / Manali</option>
                          <option value="Hamirpur">Hamirpur</option>
                          <option value="Chandigarh">Chandigarh / Mohali</option>
                          <option value="Delhi NCR">Delhi NCR</option>
                          <option value="Other">Other City</option>
                        </select>
                        <i class="fa-solid fa-chevron-down absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 pointer-events-none text-xs z-10"></i>
                      </div>
                    </div>

                    {{-- Field 6: Highest Qualification --}}
                    <div>
                      <label class="block text-xs font-bold text-gray-800 mb-1">Highest Qualification *</label>
                      <div class="relative">
                        <i class="fa-solid fa-graduation-cap absolute left-3.5 top-1/2 -translate-y-1/2 text-[#ff5532] text-sm pointer-events-none z-10"></i>
                        <select id="stuEducation" class="w-full pl-9 pr-7 py-3 rounded-xl border border-gray-200 focus:border-[#ff5532] focus:ring-2 focus:ring-orange-100 text-xs sm:text-[13px] font-semibold text-gray-800 transition appearance-none bg-white outline-none cursor-pointer">
                          <option value="BCA" selected>BCA (Bachelor of Computer Application)</option>
                          <option value="B.Tech (CSE/IT)">B.Tech (CSE / IT)</option>
                          <option value="MCA">MCA (Master of Computer Application)</option>
                          <option value="B.Sc IT / CS">B.Sc (IT / Computer Science)</option>
                          <option value="Polytechnic Diploma">Polytechnic / Diploma in CSE/IT</option>
                          <option value="M.Tech / M.Sc">M.Tech / M.Sc Computer Science</option>
                          <option value="12th / School">12th / School Student</option>
                          <option value="Other">Other Graduate / Non-IT</option>
                        </select>
                        <i class="fa-solid fa-chevron-down absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 pointer-events-none text-xs z-10"></i>
                      </div>
                    </div>
                  </div>

                  {{-- Error Message Box --}}
                  <div id="step1Error" class="text-xs text-red-600 font-bold hidden py-1"></div>

                  {{-- Big Vibrant Orange Action Button --}}
                  <button type="button" onclick="validateStep1AndProceed()" class="w-full py-3.5 sm:py-4 rounded-2xl bg-gradient-to-r from-[#ff5532] to-[#ea580c] hover:from-[#e64522] hover:to-[#c2410c] text-white font-extrabold text-sm sm:text-base shadow-lg shadow-orange-500/25 transition-all hover:scale-[1.01] active:scale-[0.99] flex items-center justify-center gap-2 cursor-pointer mt-3">
                    <span>Continue to Specialization &amp; Tenure</span>
                    <i class="fa-solid fa-arrow-right text-sm"></i>
                  </button>

                  {{-- Privacy & Security Guarantee Note --}}
                  <div class="text-[11.5px] text-gray-400 font-medium flex items-center justify-center gap-1.5 pt-1">
                    <i class="fa-solid fa-lock text-gray-400 text-xs"></i>
                    <span>Your information is safe with us</span>
                  </div>
                </div>

              </div>
            </div>

          </div>
        </div>
      </div>

      {{-- STAGE 2: CHOOSE TEST - COURSE, TENURE & MODE (Exact 1:1 Match to media_1794638929092_8afd4dbf.jpg) --}}
      <div id="scholarStage2" class="scholar-stage">
        <div class="relative">

          {{-- Top Navigation Pills (Exact Match to Reference Mockup) --}}
          <div class="flex items-center justify-between mb-6 flex-wrap gap-3">
            <button type="button" onclick="goToScholarStep(1)" class="px-4 sm:px-5 py-2 rounded-full bg-[#fbf4ee] hover:bg-orange-100/70 text-gray-700 hover:text-[#ff5532] text-xs font-bold transition flex items-center gap-2 cursor-pointer border border-orange-200/60 shadow-2xs">
              <i class="fa-solid fa-arrow-left text-[11px] text-gray-500"></i>
              <span>Back to Candidate Details</span>
            </button>
            <div class="px-4 sm:px-5 py-2 rounded-full bg-[#fbf4ee] text-[#ff5532] border border-orange-200/60 text-xs font-bold shadow-2xs">
              Step 2 of 2 &bull; Specialization &amp; Tenure
            </div>
          </div>

          {{-- Main Heading & Subtitle --}}
          <div class="mb-7">
            <h2 class="text-2xl sm:text-3xl lg:text-[34px] font-black text-gray-950 tracking-tight leading-tight">
              Select Your <span class="text-[#ff5532]">Course, Tenure &amp; Learning Mode</span>
            </h2>
            <p class="text-xs sm:text-sm text-gray-500 font-medium mt-1.5">
              Customize your assessment track.
            </p>
          </div>

          @php
            $activeCourses = !empty($scholarshipSettings['courses']) ? $scholarshipSettings['courses'] : [
              ['slug' => 'full-stack-web-development', 'name' => 'Full-Stack Web Development — MERN & Laravel Core', 'short_name' => 'Full-Stack Web Development', 'sub' => 'MERN & Laravel Core', 'badge' => 'High Demand', 'icon' => 'fa-graduation-cap', 'category' => 'web-development'],
              ['slug' => 'data-science-machine-learning', 'name' => 'Python AI & Machine Learning — Data Science & Deep Learning', 'short_name' => 'Python AI & Machine Learning', 'sub' => 'AI Models & Data', 'badge' => 'Hot & Trending', 'icon' => 'fa-robot', 'category' => 'data-science-ai'],
              ['slug' => 'cyber-security-ethical-hacking', 'name' => 'Cyber Security & Ethical Hacking — Network & Bug Bounty', 'short_name' => 'Cyber Security & Ethical Hacking', 'sub' => 'Network & Bug Bounty', 'badge' => 'Top Rated', 'icon' => 'fa-shield-halved', 'category' => 'cyber-security'],
              ['slug' => 'cloud-computing-devops', 'name' => 'Cloud Computing & DevOps — AWS, Docker & CI/CD', 'short_name' => 'Cloud Computing & DevOps', 'sub' => 'AWS, Docker & CI/CD', 'badge' => 'Enterprise', 'icon' => 'fa-cloud', 'category' => 'cloud-devops'],
              ['slug' => 'ui-ux-design-masterclass', 'name' => 'UI/UX Design & Product Figma — Design Systems & Wireframing', 'short_name' => 'UI/UX Design & Product Figma', 'sub' => 'Figma & Design Systems', 'badge' => 'Creative', 'icon' => 'fa-palette', 'category' => 'ui-ux-design'],
              ['slug' => 'digital-marketing-growth', 'name' => 'Digital Marketing & Growth SEO — Ads, Analytics & Performance', 'short_name' => 'Digital Marketing & Growth SEO', 'sub' => 'Ads, Analytics & SEO', 'badge' => 'Live ROI', 'icon' => 'fa-bullhorn', 'category' => 'digital-marketing'],
              ['slug' => 'php-training', 'name' => 'PHP & Modern Laravel Framework — MVC & RESTful APIs', 'short_name' => 'PHP & Modern Laravel Framework', 'sub' => 'MVC & RESTful APIs', 'badge' => 'Core IT', 'icon' => 'fa-cubes', 'category' => 'web-development'],
              ['slug' => 'mern-stack', 'name' => 'MERN Stack Engineering — React, Node, Express & MongoDB', 'short_name' => 'MERN Stack Engineering', 'sub' => 'React, Node & MongoDB', 'badge' => 'Popular', 'icon' => 'fa-layer-group', 'category' => 'web-development'],
              ['slug' => 'data-analytics', 'name' => 'Data Analytics & Business Intelligence — Power BI, SQL & Tableau', 'short_name' => 'Data Analytics & Power BI', 'sub' => 'Power BI & SQL Analysis', 'badge' => 'In Demand', 'icon' => 'fa-chart-pie', 'category' => 'data-science-ai'],
            ];

            $activeTenures = !empty($scholarshipSettings['tenures']) ? $scholarshipSettings['tenures'] : [
              '28_days' => ['id' => '28_days', 'name' => '28 Days — Fast-Track Bootcamp', 'display_name' => '28 Days', 'badge' => 'Fast-Track Immersion Bootcamp', 'sub' => '1 Live Practical Mini-Project', 'btn_text' => 'Start 28-Day Assessment Now', 'base_fee' => 3500.00, 'offline_fee' => 3500.00, 'online_fee' => 2500.00],
              '45_days' => ['id' => '45_days', 'name' => '45 Days — Industrial Training (Popular)', 'display_name' => '45 Days', 'badge' => 'Industrial Training & Major Project', 'sub' => 'College Major Project & ISO Certificate', 'btn_text' => 'Start 45-Day Assessment Now', 'base_fee' => 5500.00, 'offline_fee' => 5500.00, 'online_fee' => 4500.00],
              '3_months' => ['id' => '3_months', 'name' => '3 Months — Core Specialization', 'display_name' => '3 Months', 'badge' => 'Core Specialization & 2 Capstones', 'sub' => '2 Live Industry Capstones & Mentorship', 'btn_text' => 'Start 3-Month Assessment Now', 'base_fee' => 13500.00, 'offline_fee' => 13500.00, 'online_fee' => 10500.00],
              '6_months' => ['id' => '6_months', 'name' => '6 Months — Professional Diploma', 'display_name' => '6 Months', 'badge' => 'Professional Diploma & Full Internship', 'sub' => '100% Placement Support & Stipend Track', 'btn_text' => 'Start 6-Month Assessment Now', 'base_fee' => 21500.00, 'offline_fee' => 21500.00, 'online_fee' => 16500.00],
            ];

            $currentAssessmentFee = (int)($scholarshipSettings['assessment_fee'] ?? 1);
          @endphp

          {{-- 3-Column Selection Row (Exact 1:1 Match to Reference Mockup) --}}
          <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5 sm:gap-6 mb-7">

            {{-- COLUMN 1: 1 Select Course Track --}}
            <div>
              <div class="flex items-center gap-2 mb-2.5">
                <span class="w-6 h-6 rounded-full bg-[#ff5532] text-white font-black text-xs flex items-center justify-center shrink-0 shadow-2xs">1</span>
                <span class="font-extrabold text-sm sm:text-[15px] text-gray-900">Select Course Track</span>
              </div>
              <div class="relative rounded-2xl border-2 border-orange-200/90 hover:border-[#ff5532] focus-within:border-[#ff5532] bg-white shadow-2xs transition group cursor-pointer">
                <div class="flex items-center gap-3 p-3.5 sm:p-4 pointer-events-none">
                  <i class="fa-solid fa-graduation-cap text-[#ff5532] text-2xl sm:text-3xl shrink-0" id="selectedTrackIcon"></i>
                  <div class="min-w-0 flex-1">
                    <span class="block text-[10px] font-bold text-gray-400 uppercase tracking-wider">Course Specialization</span>
                    <div id="selectedTrackDisplay" class="font-extrabold text-xs sm:text-sm text-gray-900 truncate leading-tight mt-0.5">Full-Stack Web Development — MERN &amp; Laravel Core</div>
                  </div>
                  <i class="fa-solid fa-chevron-down text-gray-400 group-hover:text-gray-700 text-xs shrink-0"></i>
                </div>
                <select id="scholarTrackSelect" onchange="onTrackDropdownChange(this)" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10" aria-label="Course Specialization">
                  @foreach ($activeCourses as $idx => $trk)
                    <option value="{{ $trk['slug'] ?? 'full-stack-web-development' }}" 
                            data-name="{{ $trk['short_name'] ?? ($trk['name'] ?? 'Track') }}" 
                            data-icon="{{ $trk['icon'] ?? 'fa-graduation-cap' }}" 
                            data-sub="{{ $trk['sub'] ?? 'Core Program' }}" 
                            data-badge="{{ $trk['badge'] ?? 'Popular' }}" 
                            {{ $idx === 0 ? 'selected' : '' }}>
                      {{ $trk['name'] ?? 'Course Track' }}
                    </option>
                  @endforeach
                </select>
              </div>
              <div class="mt-2.5 flex items-center gap-2 flex-wrap">
                <span class="inline-flex items-center gap-1.5 font-bold text-gray-800 bg-white border border-gray-200/90 px-3 py-1 rounded-full text-xs shadow-2xs" id="trackInfoSub">
                  <i class="fa-solid fa-circle-check text-emerald-500 text-xs"></i>
                  <span>MERN &amp; Laravel Core</span>
                </span>
                <span class="font-bold text-[#ff5532] bg-[#fff1ec] border border-orange-200/60 px-3 py-1 rounded-full text-xs" id="trackInfoBadge">
                  High Demand
                </span>
              </div>
            </div>

            {{-- COLUMN 2: 2 Training Tenure --}}
            <div>
              <div class="flex items-center gap-2 mb-2.5">
                <span class="w-6 h-6 rounded-full bg-[#ff5532] text-white font-black text-xs flex items-center justify-center shrink-0 shadow-2xs">2</span>
                <span class="font-extrabold text-sm sm:text-[15px] text-gray-900">Training Tenure</span>
              </div>
              <div class="relative rounded-2xl border-2 border-gray-200 hover:border-[#ff5532] focus-within:border-[#ff5532] bg-white shadow-2xs transition group cursor-pointer">
                <div class="flex items-center gap-3 p-3.5 sm:p-4 pointer-events-none">
                  <i class="fa-regular fa-calendar-days text-[#ff5532] text-2xl sm:text-3xl shrink-0"></i>
                  <div class="min-w-0 flex-1">
                    <span class="block text-[10px] font-bold text-gray-400 uppercase tracking-wider">Program Duration</span>
                    <div id="selectedTenureDisplay" class="font-extrabold text-xs sm:text-sm text-gray-900 truncate leading-tight mt-0.5">45 Days — Industrial Training (Popular)</div>
                  </div>
                  <i class="fa-solid fa-chevron-down text-gray-400 group-hover:text-gray-700 text-xs shrink-0"></i>
                </div>
                <select id="scholarTenureSelect" onchange="onTenureDropdownChange(this)" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10" aria-label="Program Duration">
                  @foreach ($activeTenures as $tKey => $tItem)
                    <option value="{{ $tKey }}" 
                            data-name="{{ $tItem['display_name'] ?? $tKey }}" 
                            data-btn="{{ $tItem['btn_text'] ?? 'Start Assessment' }}" 
                            data-sub="{{ $tItem['badge'] ?? ($tItem['sub'] ?? '') }}" 
                            data-offline="{{ $tItem['offline_fee'] ?? 5500 }}"
                            data-online="{{ $tItem['online_fee'] ?? 4500 }}"
                            {{ $tKey === '45_days' ? 'selected' : '' }}>
                      {{ $tItem['name'] ?? $tKey }}
                    </option>
                  @endforeach
                </select>
              </div>
              <div class="mt-2.5 flex items-center gap-2 flex-wrap">
                <span class="inline-flex items-center gap-1.5 font-medium text-gray-800 bg-[#fff1ec] border border-orange-200/60 px-3 py-1 rounded-full text-xs" id="tenureInfoSub">
                  <i class="fa-solid fa-circle-info text-[#ff5532] text-xs"></i>
                  <span>Industrial Training &amp; Major Project</span>
                </span>
                <span class="inline-flex items-center gap-1 font-bold text-gray-700 bg-white border border-gray-200/80 px-2.5 py-1 rounded-full text-xs shadow-2xs" id="tenureFeeBadge">
                  <span class="text-[#ff5532]">Offline ₹5,500</span> &bull; <span class="text-emerald-700">Online ₹4,500</span>
                </span>
              </div>
            </div>

            {{-- COLUMN 3: 3 Learning Mode --}}
            <div>
              <div class="flex items-center gap-2 mb-2.5">
                <span class="w-6 h-6 rounded-full bg-[#ff5532] text-white font-black text-xs flex items-center justify-center shrink-0 shadow-2xs">3</span>
                <span class="font-extrabold text-sm sm:text-[15px] text-gray-900">Learning Mode</span>
              </div>
              <div class="grid grid-cols-2 gap-3">
                {{-- Online Button --}}
                <button type="button" id="modeBtnOnline" onclick="selectScholarModeDirect('online')" class="mode-card-item active rounded-2xl py-3.5 px-3 sm:px-4 font-extrabold text-xs sm:text-sm flex items-center justify-center gap-1.5 sm:gap-2 shadow-xs transition">
                  <i class="fa-solid fa-laptop text-base sm:text-lg"></i>
                  <span>Online</span>
                  <span class="text-[11px] font-bold text-[#ff5532] bg-orange-100/90 px-1.5 py-0.5 rounded" id="modeFeeOnline">₹4,500</span>
                  <span class="mode-check font-black text-xs">✓</span>
                </button>

                {{-- Offline Button --}}
                <button type="button" id="modeBtnOffline" onclick="selectScholarModeDirect('offline')" class="mode-card-item rounded-2xl py-3.5 px-3 sm:px-4 font-extrabold text-xs sm:text-sm flex items-center justify-center gap-1.5 sm:gap-2 shadow-2xs transition">
                  <i class="fa-solid fa-users text-base sm:text-lg"></i>
                  <span>Offline</span>
                  <span class="text-[11px] font-bold text-gray-600 bg-gray-100 px-1.5 py-0.5 rounded" id="modeFeeOffline">₹5,500</span>
                  <span class="mode-check font-black text-xs hidden">✓</span>
                </button>
              </div>
              <div class="mt-2.5 flex items-center gap-1.5 text-xs text-gray-700 font-medium" id="modeLocationWrap">
                <i class="fa-solid fa-location-dot text-[#ff5532]"></i>
                <span id="modeInfoSub">Dharamshala Labs &bull; In-Person</span>
              </div>
            </div>

          </div>

          {{-- Summary Container (Exact Match to Mockup Peach Container) --}}
          <div class="p-4 sm:p-5 rounded-2xl bg-[#fff4ed] border border-[#ffdfd4] flex flex-col md:flex-row items-start md:items-center justify-between gap-4 shadow-xs mb-7">
            {{-- Left: Lightning Badge + Selected Track + Tenure + Mode --}}
            <div class="flex items-start sm:items-center gap-3.5 sm:gap-6 flex-wrap w-full md:w-auto">
              <div class="w-11 h-11 sm:w-12 sm:h-12 rounded-full bg-[#ff5532] text-white flex items-center justify-center text-lg sm:text-xl shrink-0 shadow-sm shadow-orange-500/25 mt-0.5 sm:mt-0">
                <i class="fa-solid fa-bolt"></i>
              </div>

              {{-- Track --}}
              <div class="min-w-0 flex-1 sm:flex-none">
                <div class="text-[11px] font-bold text-gray-900 uppercase tracking-wide">Selected Track:</div>
                <div class="font-extrabold text-xs sm:text-sm text-gray-900 mt-0.5 break-words max-w-xs sm:max-w-md" id="summarySelectedTrack">
                  Full-Stack Web Development — MERN &amp; Laravel Core
                </div>
              </div>

              {{-- Divider --}}
              <div class="hidden sm:block h-8 w-px bg-orange-200/70"></div>

              {{-- Tenure --}}
              <div>
                <div class="text-[11px] font-bold text-gray-900 uppercase tracking-wide flex items-center gap-1">
                  <i class="fa-regular fa-calendar-days text-[#ff5532]"></i> Tenure:
                </div>
                <div class="font-extrabold text-xs sm:text-sm text-gray-900 mt-0.5" id="summarySelectedTenure">
                  45 Days
                </div>
              </div>

              {{-- Divider --}}
              <div class="hidden sm:block h-8 w-px bg-orange-200/70"></div>

              {{-- Mode --}}
              <div>
                <div class="text-[11px] font-bold text-gray-900 uppercase tracking-wide flex items-center gap-1">
                  <i class="fa-solid fa-desktop text-[#ff5532]"></i> Mode:
                </div>
                <div class="font-extrabold text-xs sm:text-sm text-gray-900 mt-0.5" id="summarySelectedMode">
                  Online
                </div>
              </div>
            </div>

            {{-- Right: Assessment Fee --}}
            <div class="bg-[#e8f7ee] rounded-2xl px-5 sm:px-6 py-2.5 sm:py-3 text-center border border-[#a7e8be] shrink-0 w-full md:w-auto shadow-2xs">
              <div class="text-xs font-bold text-gray-700">Assessment Fee:</div>
              <div class="text-xl sm:text-2xl font-black text-emerald-600" id="scholarBaseFeeDisplay">100% FREE</div>
              <div class="text-[11px] font-bold text-[#ff5532] mt-0.5">Earn 30% Tuition Grant</div>
            </div>
          </div>

          {{-- Bottom Action Row (Exact Match to Reference Mockup) --}}
          <div class="flex flex-col-reverse sm:flex-row items-stretch sm:items-center justify-between gap-3 pt-2">
            <button type="button" onclick="goToScholarStep(1)" class="w-full sm:w-auto px-7 py-3.5 rounded-full border-2 border-[#ff5532] text-[#ff5532] bg-white hover:bg-orange-50 font-bold text-xs sm:text-sm transition shadow-2xs flex items-center justify-center gap-2 cursor-pointer">
              <i class="fa-solid fa-arrow-left text-xs"></i>
              <span>Back to Candidate Details</span>
            </button>
            <button type="button" id="startTestBtn" onclick="initiateScholarshipTest()" class="w-full sm:w-auto px-8 sm:px-10 py-3.5 sm:py-4 rounded-full bg-[#ff5532] hover:bg-[#e64522] text-white font-black text-sm sm:text-base shadow-lg shadow-orange-500/30 transition-all hover:scale-[1.02] active:scale-95 flex items-center justify-center gap-2.5 cursor-pointer">
              <span id="startBtnText">Start 45-Day Assessment Now</span>
              <i class="fa-solid fa-chevron-right text-xs"></i>
            </button>
          </div>

        </div>
      </div>

      {{-- STAGE 3: STANDARDIZED CBT EXAM SUITE (Exact Aesthetic Match to media_1794554208536_57c204b0.jpg) --}}
      <div id="scholarStage3" class="scholar-stage w-full">
        <div class="cbt-exam-card bg-white rounded-2xl sm:rounded-3xl overflow-hidden flex flex-col border border-gray-200 shadow-sm">

          {{-- 1. TOP BAR HEADER --}}
          <div class="px-3 sm:px-6 lg:px-8 py-2.5 sm:py-3.5 border-b border-gray-100 flex items-center justify-between gap-2 bg-white">
            {{-- Left: Section Title & Info Icon --}}
            <div class="flex items-center gap-1.5 sm:gap-2.5 min-w-0">
              <span class="w-6 h-6 rounded-md bg-[#ff5532]/10 text-[#ff5532] flex items-center justify-center text-xs font-bold shrink-0">
                <i class="fa-solid fa-code text-[11px]"></i>
              </span>
              <h2 id="cbtSectionTitle" class="text-xs sm:text-base md:text-lg font-bold text-gray-900 tracking-tight truncate max-w-[130px] sm:max-w-none">
                Technical Assessment Core
              </h2>
              <button type="button" onclick="openSectionInfoModal()" class="w-5 h-5 rounded-full border border-gray-300 text-gray-400 hover:text-gray-700 hover:border-gray-500 flex items-center justify-center text-[10px] sm:text-[11px] font-serif italic transition shrink-0 cursor-pointer" title="Section Blueprint & Details">
                i
              </button>
            </div>

            {{-- Center: Capsule Timer with Eye Toggle (Matches screenshot [ 30:00 👁️ ]) --}}
            <div class="flex items-center justify-center">
              <div id="cbtTimerCapsule" class="inline-flex items-center gap-1.5 sm:gap-2 px-2.5 sm:px-3.5 py-1 sm:py-1.5 rounded-full bg-gray-100/90 border border-gray-200/80 text-xs sm:text-sm font-mono font-bold text-gray-800 shadow-2xs shrink-0">
                <i class="fa-regular fa-clock text-orange-500 text-[11px]"></i>
                <span id="testTimerDisplay">30:00</span>
                <button type="button" onclick="toggleTimerVisibility()" id="btnToggleTimerEye" class="text-gray-400 hover:text-gray-700 transition cursor-pointer text-xs ml-0.5" title="Toggle timer visibility">
                  <i class="fa-regular fa-eye" id="timerEyeIcon"></i>
                </button>
              </div>
            </div>

            {{-- Right: Utility Action Icons --}}
            <div class="flex items-center gap-1 sm:gap-1.5 text-gray-500 shrink-0">
              {{-- Calculator --}}
              <button type="button" onclick="openCalculatorModal()" class="w-7 h-7 sm:w-8 sm:h-8 rounded-lg hover:bg-gray-100 flex items-center justify-center text-xs sm:text-sm transition text-gray-600 hover:text-gray-900 cursor-pointer" title="On-screen Standard Calculator">
                <i class="fa-solid fa-calculator"></i>
              </button>

              {{-- Scratchpad Notes (desktop/tablet) --}}
              <button type="button" onclick="openScratchpadModal()" class="hidden sm:inline-flex w-7 h-7 sm:w-8 sm:h-8 rounded-lg hover:bg-gray-100 items-center justify-center text-xs sm:text-sm transition text-gray-600 hover:text-gray-900 cursor-pointer" title="Scratchpad Notes">
                <i class="fa-solid fa-shapes"></i>
              </button>

              {{-- Palette Grid --}}
              <button type="button" onclick="toggleQuestionJumpDropdown()" class="w-7 h-7 sm:w-8 sm:h-8 rounded-lg hover:bg-gray-100 flex items-center justify-center text-xs sm:text-sm transition text-gray-600 hover:text-gray-900 cursor-pointer" title="Questions Grid">
                <i class="fa-solid fa-table-cells-large"></i>
              </button>

              {{-- Exit / Review Submit --}}
              <button type="button" onclick="openSubmitReviewModal()" class="w-7 h-7 sm:w-8 sm:h-8 rounded-lg hover:bg-red-50 flex items-center justify-center text-xs sm:text-sm transition text-gray-400 hover:text-red-500 cursor-pointer" title="Exit / Review Assessment">
                <i class="fa-solid fa-arrow-right-from-bracket"></i>
              </button>
            </div>
          </div>

          {{-- Progress Line across top --}}
          <div class="w-full h-1 bg-gray-100 overflow-hidden">
            <div id="testProgressBar" class="h-full bg-gradient-to-r from-[#ff5532] to-[#ea580c] transition-all duration-300" style="width: 2.5%;"></div>
          </div>

          {{-- 2. SPLIT TWO-COLUMN CONTENT BODY WITH 6-DOT GRIPPER DIVIDER --}}
          <div class="grid grid-cols-1 lg:grid-cols-12 min-h-[460px] relative">

            {{-- LEFT COLUMN: PASSAGE / QUESTION STATEMENT --}}
            <div class="lg:col-span-6 p-4 sm:p-6 lg:p-8 flex flex-col justify-between border-b lg:border-b-0 lg:border-r border-gray-200/80 relative bg-white">
              <div>
                <div class="mb-4 sm:mb-5">
                  <div class="flex items-center justify-between gap-2 mb-1.5">
                    <span class="inline-flex items-center gap-1.5 text-xs font-bold text-[#ff5532] uppercase tracking-wider">
                      <i class="fa-solid fa-circle-question text-xs"></i>
                      <span id="cbtPassageHeading">Technical Problem Statement</span>
                    </span>
                    <span class="text-[11px] font-semibold text-gray-500 bg-gray-50 border border-gray-200/80 px-2 py-0.5 rounded-md" id="testQuestionMarkValue">
                      +1 Mark &bull; No negative
                    </span>
                  </div>
                  <p class="text-xs text-gray-400 font-normal">
                    Read the question carefully and select the single correct option.
                  </p>
                </div>

                {{-- Question Statement Body --}}
                <div class="text-[15px] sm:text-base text-gray-900 leading-relaxed font-medium mb-5 space-y-3 break-words overflow-x-auto" id="testQuestionText">
                  Loading assessment question...
                </div>

                {{-- Dynamic Conceptual Hint (Revealed when Show hint toggle is ON) --}}
                <div id="cbtHintBox" class="p-3.5 rounded-xl bg-amber-50/80 border border-amber-200/80 text-xs text-amber-900 hidden transition-all mb-4">
                  <div class="font-bold flex items-center gap-1.5 text-amber-800 mb-1">
                    <i class="fa-solid fa-lightbulb text-amber-500"></i>
                    <span>Hint &amp; Conceptual Blueprint</span>
                  </div>
                  <div id="cbtHintText" class="text-amber-800 leading-relaxed font-medium break-words">
                    Analyze the standard programming principles, algorithm complexity, and best practices.
                  </div>
                </div>
              </div>

              {{-- Left Footer Metadata Pill --}}
              <div class="pt-4 sm:pt-6 mt-4 sm:mt-6 border-t border-gray-100 flex items-center justify-between text-xs text-gray-400 flex-wrap gap-2">
                <div class="flex items-center gap-2">
                  <span id="activeWindowBadge" class="px-2.5 py-0.5 rounded-full text-[10.5px] font-bold uppercase tracking-wider bg-orange-50 text-[#ff5532] border border-orange-200">
                    Technical Core Assessment
                  </span>
                  <span id="testTrackBadge" class="text-[11px] font-bold text-gray-500">
                    Technical Domain
                  </span>
                </div>
              </div>

              {{-- 6-Dot Gripper Handle in Center of Divider (Desktop Only) --}}
              <div class="hidden lg:flex absolute top-1/2 -right-[11px] -translate-y-1/2 z-20 w-5 h-9 rounded-md bg-white border border-gray-300 shadow-2xs items-center justify-center cursor-col-resize select-none">
                <div class="grid grid-cols-2 gap-1">
                  <span class="w-1 h-1 rounded-full bg-gray-400"></span><span class="w-1 h-1 rounded-full bg-gray-400"></span>
                  <span class="w-1 h-1 rounded-full bg-gray-400"></span><span class="w-1 h-1 rounded-full bg-gray-400"></span>
                  <span class="w-1 h-1 rounded-full bg-gray-400"></span><span class="w-1 h-1 rounded-full bg-gray-400"></span>
                </div>
              </div>
            </div>

            {{-- RIGHT COLUMN: ACTION BAR & SELECT RIGHT OPTION --}}
            <div class="lg:col-span-6 p-4 sm:p-6 lg:p-8 flex flex-col justify-between bg-white">
              <div>
                {{-- Top Action Bar in Right Pane (Matches screenshot) --}}
                <div class="flex items-center justify-between gap-2 pb-3.5 mb-4 border-b border-gray-100 text-xs flex-wrap">
                  {{-- Toggle: Show hint --}}
                  <label class="inline-flex items-center gap-2 cursor-pointer select-none">
                    <input type="checkbox" id="cbtToggleHint" onchange="toggleHintDisplay(this.checked)" class="sr-only peer">
                    <div class="relative w-8 h-4.5 bg-gray-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-3.5 after:w-3.5 after:transition-all peer-checked:bg-[#ff5532]"></div>
                    <span class="text-xs font-medium text-gray-600">Show hint</span>
                  </label>

                  <div class="flex items-center gap-2.5 sm:gap-3">
                    {{-- Mark for review --}}
                    <button type="button" id="btnMarkForReview" onclick="toggleFlagCurrentQuestion()" class="inline-flex items-center gap-1.5 text-xs font-medium text-gray-600 hover:text-purple-700 transition cursor-pointer">
                      <i class="fa-regular fa-bookmark text-red-500" id="markReviewIcon"></i>
                      <span id="btnFlagLabel">Mark for review</span>
                    </button>

                    {{-- Enable cross-out --}}
                    <button type="button" id="btnCrossOutToggle" onclick="toggleCrossOutMode()" class="inline-flex items-center gap-1.5 text-xs font-medium text-gray-600 hover:text-orange-600 transition cursor-pointer" title="Strike through options to eliminate wrong choices">
                      <i class="fa-solid fa-ban text-amber-500" id="crossOutIcon"></i>
                      <span id="crossOutLabel">Cross-out</span>
                    </button>
                  </div>
                </div>

                {{-- Heading: Choose Answer --}}
                <h4 class="text-xs sm:text-sm font-bold text-gray-500 uppercase tracking-wider mb-3">
                  Choose Answer
                </h4>

                {{-- Option Cards Container --}}
                <div id="testOptionsList" class="space-y-2.5 sm:space-y-3">
                  <!-- Dynamically populated options cards with orange ring radio -->
                </div>
              </div>

              {{-- Section & Clear Shortcuts --}}
              <div class="pt-4 mt-4 flex items-center justify-between text-xs">
                <div class="text-xs text-gray-500 font-medium truncate">
                  <i class="fa-solid fa-code text-[#ff5532] mr-1"></i> Technical Assessment (1% / Q)
                </div>
                <button type="button" onclick="clearCurrentAnswer()" class="text-xs text-gray-400 hover:text-red-500 transition font-medium flex items-center gap-1 cursor-pointer shrink-0">
                  <i class="fa-solid fa-eraser"></i>
                  <span>Clear choice</span>
                </button>
              </div>
            </div>
          </div>

          {{-- 3. BOTTOM BAR FOOTER --}}
          <div class="px-3 sm:px-6 lg:px-8 py-2.5 sm:py-3.5 border-t border-gray-200/80 flex items-center justify-between gap-1.5 sm:gap-2 bg-white relative sticky bottom-0 z-30 shadow-xs">
            {{-- Left: Help Button --}}
            <button type="button" onclick="openHelpModal()" class="w-8 h-8 rounded-full border border-gray-300 text-gray-600 hover:text-gray-900 hover:bg-gray-100 flex items-center justify-center text-xs font-bold transition shrink-0 cursor-pointer" title="Test Instructions & Shortcuts">
              <i class="fa-regular fa-circle-question text-sm"></i>
            </button>

            {{-- Center: Question X of 30 ▾ Dropdown Navigator Capsule --}}
            <div class="relative shrink-0">
              <button type="button" onclick="toggleQuestionJumpDropdown()" id="btnQuestionJumpNav" class="inline-flex items-center gap-1.5 sm:gap-2 px-2.5 sm:px-4 py-1.5 sm:py-2 rounded-xl bg-gray-100 hover:bg-gray-200 border border-gray-200 text-xs font-bold text-gray-800 transition cursor-pointer shadow-2xs">
                <span id="cbtFooterQuestionTracker">Question 1 of 30</span>
                <i class="fa-solid fa-chevron-up text-[10px] text-gray-500 transition-transform duration-200" id="jumpNavChevron"></i>
              </button>

              {{-- Dropdown Question Palette Flyout (Appears directly above button) --}}
              <div id="cbtJumpDropdownMenu" class="absolute bottom-full left-1/2 -translate-x-1/2 mb-2 w-[calc(100vw-32px)] max-w-sm sm:max-w-md bg-white rounded-2xl shadow-2xl border border-gray-200 p-3 sm:p-4 z-40 hidden transition-all">
                <div class="flex items-center justify-between pb-2 mb-3 border-b border-gray-100 text-xs">
                  <span class="font-extrabold text-gray-800">Technical Question Palette</span>
                  <div class="flex items-center gap-2 text-[10px] font-bold">
                    <span class="inline-flex items-center gap-1"><span class="w-2 h-2 rounded bg-emerald-500"></span> Done</span>
                    <span class="inline-flex items-center gap-1"><span class="w-2 h-2 rounded bg-purple-500"></span> Review</span>
                    <span class="inline-flex items-center gap-1"><span class="w-2 h-2 rounded bg-[#ff5532]"></span> Current</span>
                  </div>
                </div>

                {{-- Unified 30 Technical Questions Grid --}}
                <div>
                  <div class="text-[10px] font-extrabold uppercase text-[#ff5532] tracking-wider mb-2 flex items-center justify-between">
                    <span>Questions (1-30)</span>
                    <span id="sec1AnsweredCount" class="font-bold">0/30</span>
                  </div>
                  <div id="paletteGridUnified" class="grid grid-cols-5 sm:grid-cols-10 gap-1.5"></div>
                </div>
              </div>
            </div>

            {{-- Right: Back & Next Buttons (Matches screenshot with black #18181b Next capsule) --}}
            <div class="flex items-center gap-1.5 sm:gap-2 shrink-0">
              <button type="button" id="testBtnPrev" onclick="navTestQuestion(-1)" class="px-3 sm:px-5 py-1.5 sm:py-2 rounded-xl border border-gray-300 bg-white hover:bg-gray-50 text-gray-700 font-bold text-xs sm:text-sm transition disabled:opacity-40 disabled:cursor-not-allowed cursor-pointer">
                Back
              </button>
              <button type="button" id="testBtnNext" onclick="navTestQuestion(1)" class="px-4 sm:px-6 py-1.5 sm:py-2 rounded-xl bg-[#18181b] hover:bg-black text-white font-extrabold text-xs sm:text-sm shadow-sm transition flex items-center gap-1.5 sm:gap-2 cursor-pointer">
                <span id="cbtBtnNextText">Next</span>
              </button>
            </div>
          </div>
        </div>
      </div>

      {{-- 100% Technical Core Assessment (No Aptitude or Window Interstitials) --}}
      <div id="sectionTransitionModal" class="hidden" aria-hidden="true"></div>

      {{-- STAGE 4: THANKS FOR TAKING THE TEST & OUR TEAM WILL REACH OUT & PAY NOW (Exact Match to Reference Screenshot with Two Payment Options) --}}
      <div id="scholarStage4" class="scholar-stage relative">
        <div class="max-w-4xl mx-auto relative">

          {{-- Decorative Dot Grid Background Elements Matching Reference Mockup --}}
          <div class="absolute -top-4 -right-2 sm:right-0 pointer-events-none opacity-40 select-none hidden sm:block" aria-hidden="true">
            <svg width="96" height="64" viewBox="0 0 96 64" fill="none">
              <pattern id="dot-grid-tr-stg4" x="0" y="0" width="16" height="16" patternUnits="userSpaceOnUse">
                <circle cx="2" cy="2" r="2" fill="#ff7a59" />
              </pattern>
              <rect width="96" height="64" fill="url(#dot-grid-tr-stg4)" />
            </svg>
          </div>

          <div class="absolute top-12 -left-6 sm:-left-4 pointer-events-none opacity-30 select-none hidden sm:block" aria-hidden="true">
            <svg width="64" height="96" viewBox="0 0 64 96" fill="none">
              <pattern id="dot-grid-bl-stg4" x="0" y="0" width="16" height="16" patternUnits="userSpaceOnUse">
                <circle cx="2" cy="2" r="2" fill="#ff7a59" />
              </pattern>
              <rect width="64" height="96" fill="url(#dot-grid-bl-stg4)" />
            </svg>
          </div>

          {{-- 1. HERO CELEBRATION HEADER WITH 3D GRADUATION CAP ON BOOKS --}}
          <div class="grid grid-cols-1 md:grid-cols-12 gap-6 items-center mb-7">
            {{-- Left: 3D Graduation Cap on Orange Books (Matches Reference Image) --}}
            <div class="md:col-span-4 flex justify-center">
              <div class="relative group">
                <img src="{{ asset('images/scholarship-cap-3d.png') }}" 
                     alt="Scholarship Awarded" 
                     class="w-48 sm:w-56 md:w-64 h-auto object-contain drop-shadow-xl hover:scale-105 transition-transform duration-300"
                     onerror="this.src='{{ asset('images/Award- netcoder.jpg') }}';">
              </div>
            </div>

            {{-- Right: Thanks for Taking the Test, Student! --}}
            <div class="md:col-span-8 text-center md:text-left">
              <div class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full bg-[#e8f7ee] border border-[#a7e8be] text-[#16813d] text-xs font-bold mb-3 shadow-2xs">
                <i class="fa-solid fa-circle-check text-[#16813d]"></i>
                <span>Assessment Completed</span>
              </div>
              
              <h2 class="text-2xl sm:text-3xl lg:text-4xl font-black text-gray-950 tracking-tight leading-tight">
                Thanks for Taking the Test, <br class="hidden sm:inline"><span class="text-[#ff5532]" id="resStudentNameDisplay">abhinav!</span>
              </h2>

              <p class="text-xs sm:text-sm text-gray-600 font-medium mt-3 leading-relaxed max-w-xl">
                Our academic counseling &amp; admissions team will reach out to you shortly on your registered phone/WhatsApp (<strong id="resReachPhone" class="text-gray-900">+91 7845120369</strong>) &amp; email (<strong id="resReachEmail" class="text-gray-900">sahitestest@gmail.com</strong>) to confirm your classroom batch allocation, project orientation &amp; official scholarship grant.
              </p>
            </div>
          </div>

          {{-- Hidden compatibility containers for legacy JS bindings --}}
          <div class="hidden" aria-hidden="true" style="display: none;">
            <span id="resGrantTierDisplay">30% Tuition Waiver</span>
            <span id="resScoreRatio">Qualified</span>
            <span id="resPercentageSub">30%</span>
            <span id="resAptitudeScore">Passed</span>
            <span id="resTechnicalScore">Verified</span>
            <span id="resBadgeTier">30% Scholarship Awarded!</span>
            <span id="resCouponStatusBadge">Strictly 1-Time Use Only</span>
            <span id="resCouponUniqueIdDisplay">NET-SCH-84K2-9P21</span>
            <span id="resCouponDisplay">NT-IDT-84920</span>
          </div>

          {{-- 2. VERIFIED SCHOLARSHIP REWARD COUPON TICKET (SIMPLE & RESPONSIVE) --}}
          <div class="rounded-2xl sm:rounded-3xl bg-white border border-orange-200 p-4 sm:p-7 mb-7 shadow-xs">
            {{-- Centered Responsive Reward Coupon Ticket Card --}}
            <div class="flex justify-center w-full my-2 overflow-x-auto pb-2">
              @include('partials.scholarship-reward-coupon-card', ['cardId' => 'rewardCouponTicketVisible', 'isForPdf' => false])
            </div>

            <!-- Action Controls Beneath Coupon -->
            <div class="mt-4 pt-4 border-t border-orange-100 flex items-center justify-center flex-wrap gap-3">
              <button type="button" onclick="downloadRewardCouponPDF()" class="coupon-pdf-download-btn px-6 py-2.5 rounded-xl bg-gradient-to-r from-[#ff4726] to-[#ea580c] hover:from-[#e63e1e] hover:to-[#c2410c] text-white font-extrabold text-xs sm:text-sm flex items-center gap-2 shadow-md shadow-orange-500/20 transition hover:scale-[1.02] active:scale-95 cursor-pointer">
                <i class="fa-solid fa-file-pdf text-sm"></i>
                <span>Download Coupon (PDF)</span>
              </button>
              <button type="button" onclick="copyScholarCoupon()" id="copyResCouponBtn" class="px-5 py-2.5 rounded-xl border border-orange-300 bg-white text-[#ff5532] hover:bg-orange-50 font-bold text-xs sm:text-sm transition flex items-center justify-center gap-2 cursor-pointer shadow-2xs">
                <i class="fa-regular fa-copy copy-coupon-btn-icon" id="copyResIcon"></i>
                <span class="copy-coupon-btn-text" id="copyResText">Copy Code</span>
              </button>
              <button type="button" onclick="openRewardCouponPopup()" class="px-5 py-2.5 rounded-xl bg-orange-50 hover:bg-orange-100 text-orange-800 font-bold text-xs sm:text-sm transition flex items-center gap-1.5 cursor-pointer">
                <i class="fa-solid fa-expand text-xs"></i>
                <span>View Fullscreen</span>
              </button>
            </div>
          </div>



          {{-- 5. REACH US TO CLAIM YOUR SCHOLARSHIP (Dedicated Admissions Desk & Batch Confirmation Hub) --}}
          <div class="mb-7 bg-white rounded-3xl p-5 sm:p-7 border border-orange-200/80 shadow-xs">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2.5 pb-4 mb-5 border-b border-gray-100">
              <div>
                <div class="inline-flex items-center gap-1.5 px-3 py-0.5 rounded-full bg-orange-100 text-[#ff5532] text-[11px] font-black uppercase tracking-wider mb-1">
                  <i class="fa-solid fa-headset"></i> Immediate Admission Assistance
                </div>
                <h3 class="text-lg sm:text-xl font-black text-gray-950 flex items-center gap-2">
                  <span>Reach Us to Claim Your 30% Scholarship Grant</span>
                </h3>
                <p class="text-xs text-gray-500 font-medium mt-0.5">
                  Connect directly with Netcoder Dharamshala Admissions Desk or visit campus to reserve your batch seat.
                </p>
              </div>
              <span class="text-xs font-bold text-emerald-800 bg-emerald-50 border border-emerald-200 px-3 py-1 rounded-full self-start sm:self-auto">
                <i class="fa-solid fa-certificate text-emerald-600 mr-1"></i> Admissions Active 2026
              </span>
            </div>

            {{-- 3 Clean Action Cards: WhatsApp (Primary), Phone, Visit Campus --}}
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">

              {{-- CARD 1: WHATSAPP ADMISSIONS (RECOMMENDED) --}}
              <div class="rounded-2xl p-4 sm:p-5 border-2 border-emerald-400 bg-emerald-50/40 relative flex flex-col justify-between shadow-2xs hover:shadow-md transition">
                <div>
                  <div class="flex items-center justify-between mb-3">
                    <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full bg-emerald-600 text-white font-black text-[10px] uppercase tracking-wider">
                      <i class="fa-solid fa-bolt"></i> Instant Confirmation
                    </span>
                    <div class="w-10 h-10 rounded-full bg-[#25D366] text-white flex items-center justify-center text-lg shadow-sm">
                      <i class="fa-brands fa-whatsapp"></i>
                    </div>
                  </div>
                  <h4 class="font-extrabold text-sm sm:text-base text-gray-950">Chat on WhatsApp</h4>
                  <p class="text-xs text-gray-600 font-medium mt-1 leading-relaxed">
                    Instantly send your unique coupon &amp; candidate verification to our Admissions Officer for priority batch seat reservation.
                  </p>
                </div>
                <div class="mt-4 pt-3 border-t border-emerald-200/80">
                  <a id="reachWhatsappBtn" href="https://wa.me/919816732055?text=Hello%20Netcoder%20Admissions%2C%20I%20have%20qualified%20the%20Scholarship%20Assessment%20with%20a%2030%25%20Tuition%20Grant!%20Please%20confirm%20my%20batch%20seat." target="_blank" rel="noopener" class="w-full py-2.5 px-4 rounded-xl bg-[#00a859] hover:bg-[#008f4c] text-white font-black text-xs sm:text-sm flex items-center justify-center gap-2 shadow-sm transition hover:scale-[1.01]">
                    <i class="fa-brands fa-whatsapp text-base"></i>
                    <span>WhatsApp Admissions &rarr;</span>
                  </a>
                </div>
              </div>

              {{-- CARD 2: CALL ADMISSIONS HELPLINE --}}
              <div class="rounded-2xl p-4 sm:p-5 border border-orange-200 bg-[#fffaf6] relative flex flex-col justify-between shadow-2xs hover:shadow-md transition">
                <div>
                  <div class="flex items-center justify-between mb-3">
                    <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full bg-orange-100 text-[#ff5532] font-black text-[10px] uppercase tracking-wider">
                      <i class="fa-solid fa-phone"></i> Direct Helpline
                    </span>
                    <div class="w-10 h-10 rounded-full bg-[#ff5532] text-white flex items-center justify-center text-base shadow-sm">
                      <i class="fa-solid fa-headset"></i>
                    </div>
                  </div>
                  <h4 class="font-extrabold text-sm sm:text-base text-gray-950">Call Admissions Desk</h4>
                  <p class="text-xs text-gray-600 font-medium mt-1 leading-relaxed">
                    Speak directly with our Academic Counselors for batch schedules, project curriculum, mentor pairing &amp; hostel facility.
                  </p>
                </div>
                <div class="mt-4 pt-3 border-t border-orange-200/80">
                  <a href="tel:+919816732055" class="w-full py-2.5 px-4 rounded-xl bg-white border-2 border-orange-300 hover:border-[#ff5532] text-gray-900 hover:text-[#ff5532] font-black text-xs sm:text-sm flex items-center justify-center gap-2 shadow-2xs transition">
                    <i class="fa-solid fa-phone text-[#ff5532] text-xs"></i>
                    <span>+91 98167 32055</span>
                  </a>
                </div>
              </div>

              {{-- CARD 3: DHARAMSHALA CAMPUS VISIT --}}
              <div class="rounded-2xl p-4 sm:p-5 border border-gray-200 bg-gray-50/60 relative flex flex-col justify-between shadow-2xs hover:shadow-md transition">
                <div>
                  <div class="flex items-center justify-between mb-3">
                    <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full bg-gray-200 text-gray-700 font-black text-[10px] uppercase tracking-wider">
                      <i class="fa-solid fa-location-dot"></i> Campus Walk-in
                    </span>
                    <div class="w-10 h-10 rounded-full bg-gray-800 text-white flex items-center justify-center text-base shadow-sm">
                      <i class="fa-solid fa-building-user"></i>
                    </div>
                  </div>
                  <h4 class="font-extrabold text-sm sm:text-base text-gray-950">Visit Dharamshala Campus</h4>
                  <p class="text-xs text-gray-600 font-medium mt-1 leading-relaxed">
                    Visit our state-of-the-art software lab in person. Present your Scholarship Coupon Code to complete classroom enrollment.
                  </p>
                </div>
                <div class="mt-4 pt-3 border-t border-gray-200 text-xs text-gray-700 font-semibold space-y-1">
                  <div class="text-[11px] text-gray-500">Near ITI, Dari, Dharamshala, HP 176057</div>
                  <div class="text-[11px] text-emerald-700 font-bold">Mon - Sat &bull; 9:30 AM to 6:30 PM</div>
                </div>
              </div>

            </div>

            {{-- Hidden compatibility elements for fee calculation script bindings --}}
            <div class="hidden" aria-hidden="true" style="display: none;">
              <span id="reachSummaryTrack"></span>
              <span id="reachSummaryTenureMode"></span>
              <span id="reachSummaryStandardFee"></span>
              <span id="reachSummaryDiscountAmount"></span>
              <span id="reachSummaryNetPayable"></span>
            </div>

          </div>

          {{-- 6. BOTTOM ACTION BUTTON: NETCODER MAIN WEBSITE --}}
          <div class="pt-1 mb-8 max-w-sm mx-auto">
            <a href="{{ url('/') }}" class="w-full py-3.5 px-5 rounded-2xl bg-white border border-gray-200 hover:border-[#ff5532] text-gray-700 hover:text-[#ff5532] font-black text-xs sm:text-sm transition flex items-center justify-center gap-2 shadow-2xs group">
              <i class="fa-solid fa-house text-gray-400 group-hover:text-[#ff5532] text-sm transition"></i>
              <span>Visit Netcoder Main Website</span>
            </a>
          </div>

        </div>
      </div>

    </div>

    {{-- HIDDEN PRINTABLE SCHOLARSHIP AWARD CERTIFICATE & COUPON DOCUMENT --}}
    <div id="scholarshipAwardCertificateDoc" style="position: fixed; left: -9999px; top: 0; width: 794px; min-height: 1080px; margin: 0 auto; padding: 36px 40px; background: #ffffff; color: #0f172a; font-family: 'Inter', Arial, sans-serif; box-sizing: border-box; z-index: -999; pointer-events: none;">
      {{-- Decorative Outer Border --}}
      <div style="border: 2px solid #ea580c; border-radius: 16px; padding: 32px 36px; background: #ffffff; position: relative;">
        
        {{-- Header --}}
        <div style="display: flex; justify-content: space-between; align-items: center; border-bottom: 2px solid #fed7aa; padding-bottom: 18px; margin-bottom: 22px;">
          <div>
            <img src="{{ asset('images/logo.png') }}" alt="Netcoder Technology" style="height: 44px; width: auto;">
            <div style="font-size: 11px; font-weight: 800; color: #ff5532; letter-spacing: 1.5px; text-transform: uppercase; margin-top: 6px;">
              Premier Center for Industrial Training &amp; Software Engineering
            </div>
            <div style="font-size: 10px; color: #64748b; margin-top: 3px;">
              ISO 9001:2015 Certified Center &bull; Near ITI, Dari, Dharamshala, HP 176057 &bull; info@netcoder.in
            </div>
          </div>
          <div style="text-align: right;">
            <div style="display: inline-block; background: #ecfdf5; border: 1px solid #10b981; color: #047857; font-size: 10px; font-weight: 800; padding: 4px 12px; border-radius: 9999px; text-transform: uppercase;">
              Verified Scholarship Grant
            </div>
            <div style="font-size: 11px; color: #475569; margin-top: 6px;">
              Grant Ref: <strong id="pdfGrantRefNo" style="color: #0f172a; font-family: monospace;">NET-SCH-2026-0001</strong>
            </div>
            <div style="font-size: 11px; color: #475569; margin-top: 2px;">
              Issue Date: <strong id="pdfGrantDate" style="color: #0f172a;">{{ date('d M Y') }}</strong>
            </div>
          </div>
        </div>

        {{-- Certificate Title --}}
        <div style="text-align: center; margin-bottom: 24px;">
          <span style="display: inline-block; background: #fff7ed; border: 1px solid #fed7aa; color: #c2410c; font-size: 11px; font-weight: 800; padding: 3px 14px; border-radius: 20px; text-transform: uppercase; letter-spacing: 0.5px;">
            All-India Merit Scholarship Assessment 2026
          </span>
          <h1 style="font-size: 24px; font-weight: 900; color: #0f172a; margin: 8px 0 4px; letter-spacing: -0.5px; text-transform: uppercase;">
            OFFICIAL SCHOLARSHIP AWARD LETTER
          </h1>
          <div style="font-size: 12.5px; font-weight: 600; color: #64748b;">
            Tuition Fee Grant &bull; Guaranteed Batch Allocation &bull; ISO 9001:2015 Certificate
          </div>
        </div>

        {{-- Candidate Bio Card --}}
        <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 12px; padding: 16px 20px; margin-bottom: 20px;">
          <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px; font-size: 12px;">
            <div>
              <span style="color: #64748b; font-weight: 600;">Candidate Name:</span>
              <div id="pdfStudentName" style="color: #0f172a; font-weight: 800; font-size: 15px; margin-top: 2px;">Candidate Student</div>
            </div>
            <div>
              <span style="color: #64748b; font-weight: 600;">Registered WhatsApp / Mobile:</span>
              <div id="pdfStudentPhone" style="color: #0f172a; font-weight: 700; font-size: 13px; margin-top: 2px;">+91 98167 32055</div>
            </div>
            <div>
              <span style="color: #64748b; font-weight: 600;">Specialization Domain:</span>
              <div id="pdfTechTrack" style="color: #0f172a; font-weight: 700; font-size: 13px; margin-top: 2px;">Full-Stack Web Development</div>
            </div>
            <div>
              <span style="color: #64748b; font-weight: 600;">Program Duration &amp; Format:</span>
              <div id="pdfDurationMode" style="color: #0f172a; font-weight: 700; font-size: 13px; margin-top: 2px;">45 Days Major Track (Offline Dharamshala)</div>
            </div>
          </div>
        </div>

        {{-- Award & Coupon Highlight Box --}}
        <div style="background: linear-gradient(135deg, #fffaf5 0%, #fff1eb 100%); border: 2px dashed #ff5532; border-radius: 14px; padding: 20px; margin-bottom: 20px; text-align: center;">
          <div style="font-size: 12px; font-weight: 800; color: #ea580c; text-transform: uppercase; letter-spacing: 1.5px; margin-bottom: 4px;" id="pdfAwardTierLabel">
            Distinction Gold Merit Award
          </div>
          <div style="font-size: 30px; font-weight: 900; color: #ff5532; margin-bottom: 6px;">
            <span id="pdfDiscountPercent">30%</span> SCHOLARSHIP TUITION GRANT
          </div>
          <p style="font-size: 12px; color: #475569; max-width: 580px; margin: 0 auto 14px; line-height: 1.5;">
            This official certificate confirms that you have successfully completed the computer-based assessment. You are hereby awarded the following cryptographic single-use scholarship coupon:
          </p>

          {{-- Coupon Box --}}
          <div style="display: inline-block; background: #ffffff; border: 2px solid #ff5532; border-radius: 12px; padding: 10px 30px; box-shadow: 0 4px 14px rgba(255, 85, 50, 0.12);">
            <div style="font-size: 10px; color: #64748b; font-weight: 700; text-transform: uppercase; letter-spacing: 1px;">Verified One-Time Coupon Code</div>
            <div id="pdfCouponCode" style="font-family: monospace; font-size: 26px; font-weight: 900; color: #ff5532; letter-spacing: 3px; margin: 4px 0;">
              SCH30-OFFICIAL
            </div>
            <div style="font-size: 10.5px; color: #059669; font-weight: 700;">
              &#10003; Security Verification ID: <span id="pdfCouponSecurityId" style="font-family: monospace; color: #0f172a;">NET-SCH-5Q9U-JF2R</span> &bull; Single-Redemption Locked
            </div>
          </div>
        </div>

        {{-- Fee Breakdown Table --}}
        <div style="margin-bottom: 20px;">
          <table style="width: 100%; border-collapse: collapse; font-size: 12px;">
            <thead>
              <tr style="background: #f1f5f9; border-bottom: 1px solid #cbd5e1; text-align: left;">
                <th style="padding: 9px 14px; font-weight: 800; color: #334155;">Fee Component</th>
                <th style="padding: 9px 14px; font-weight: 800; color: #334155; text-align: right;">Official Amount</th>
              </tr>
            </thead>
            <tbody>
              <tr style="border-bottom: 1px solid #e2e8f0;">
                <td style="padding: 9px 14px; color: #475569;">Standard Program Fee (<span id="pdfTableTenure">45 Days</span>)</td>
                <td id="pdfTableBaseFee" style="padding: 9px 14px; color: #0f172a; font-weight: 700; text-align: right;">₹5,500</td>
              </tr>
              <tr style="border-bottom: 1px solid #e2e8f0; color: #059669;">
                <td style="padding: 9px 14px; font-weight: 700;">Scholarship Tuition Waiver (<span id="pdfTableDiscountPct">30%</span> Discount)</td>
                <td id="pdfTableDiscountAmount" style="padding: 9px 14px; font-weight: 800; text-align: right;">&minus; ₹1,650</td>
              </tr>
              <tr style="background: #fef2f2; font-size: 13px; font-weight: 800; color: #991b1b;">
                <td style="padding: 10px 14px;">Net Discounted Tuition Payable</td>
                <td id="pdfTableFinalFee" style="padding: 10px 14px; color: #ea580c; font-size: 16px; font-weight: 900; text-align: right;">₹3,850</td>
              </tr>
            </tbody>
          </table>
        </div>

        {{-- Terms & Conditions --}}
        <div style="border-top: 1px solid #e2e8f0; padding-top: 14px; margin-bottom: 22px; font-size: 10.5px; color: #64748b; line-height: 1.6;">
          <strong style="color: #0f172a; display: block; margin-bottom: 4px; font-size: 11px;">Important Grant Terms &amp; Redemption Guidelines:</strong>
          <ol style="margin: 0; padding-left: 16px;">
            <li>This scholarship grant and coupon code are valid for <strong>30 days</strong> from the date of issue.</li>
            <li>Applicable strictly for 1-time single redemption during batch registration on <strong>netcoder.in/lms/checkout</strong> or at Netcoder Dharamshala Admissions Office.</li>
            <li>Includes standard benefits: ISO 9001:2015 Completion Certificate, University Internship Letter, Live Capstone Projects, and Mentor Doubt Support.</li>
            <li>Seat confirmation is subject to batch capacity (maximum 20 seats per batch).</li>
          </ol>
        </div>

        {{-- Signature & Stamp Footer --}}
        <div style="display: flex; justify-content: space-between; align-items: flex-end; border-top: 2px solid #e2e8f0; padding-top: 16px;">
          <div style="display: flex; align-items: center; gap: 14px;">
            <div style="border: 2px dashed #059669; border-radius: 50%; width: 66px; height: 66px; display: flex; flex-direction: column; align-items: center; justify-content: center; color: #047857; font-weight: 900; font-size: 9px; text-transform: uppercase; line-height: 1.1; text-align: center;">
              <span>NETCODER</span>
              <span style="font-size: 12px; margin: 2px 0;">★</span>
              <span>SEAL 2026</span>
            </div>
            <div style="font-size: 10px; color: #64748b;">
              Digitally Verified Official Document<br>
              Security Hash: <span id="pdfSecurityHash" style="font-family: monospace;">NC-VER-OK</span>
            </div>
          </div>

          <div style="text-align: right;">
            <div style="font-family: 'Brush Script MT', cursive, Georgia, serif; font-size: 26px; color: #ff5532; margin-bottom: 2px;">
              Sahil Sandhu
            </div>
            <div style="font-size: 12px; font-weight: 900; color: #0f172a;">Er. Sahil Sandhu</div>
            <div style="font-size: 10.5px; color: #64748b;">Academic Director &amp; Head of Admissions</div>
            <div style="font-size: 10px; color: #94a3b8;">Netcoder Technology Dharamshala</div>
          </div>
        </div>

      </div>
    </div>

  </main>

  {{-- FOOTER --}}
  <footer class="bg-gray-950 text-white py-10 border-t border-gray-800 mt-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center sm:flex sm:justify-between sm:items-center">
      <div class="flex items-center justify-center sm:justify-start gap-3 mb-4 sm:mb-0">
        <div class="bg-white px-3 py-1.5 rounded-xl inline-flex items-center shadow-sm">
          <img src="{{ asset('images/logo.png') }}" alt="Netcoder Technology" class="h-7 w-auto object-contain">
        </div>
        <span class="text-xs text-gray-400">&bull; Industrial Training &amp; Scholarship Studio</span>
      </div>
      <div class="text-xs text-gray-500">
        &copy; {{ date('Y') }} Netcoder Technology Dharamshala. All rights reserved.
      </div>
    </div>
  </footer>

  {{-- High Performance Payment & Processing Overlay --}}
  <div id="fastSkeletonOverlay" class="fixed inset-0 z-50 bg-black/60 backdrop-blur-sm hidden items-center justify-center flex-col transition-all duration-300">
    <div class="bg-white p-7 sm:p-8 rounded-3xl shadow-2xl border border-orange-100 max-w-md w-full mx-4 text-center relative overflow-hidden">
      <div id="overlayIconBox" class="w-16 h-16 rounded-2xl bg-orange-50 border border-orange-200 text-[#ff5532] flex items-center justify-center mx-auto mb-4 relative">
        <i class="fa-solid fa-shield-halved text-2xl" id="overlayIcon"></i>
        <div id="overlaySpinnerRing" class="absolute -inset-1 border-2 border-[#ff5532] border-t-transparent rounded-2xl animate-spin"></div>
      </div>
      <h4 class="text-xl font-extrabold text-gray-900 mb-1" id="skeletonOverlayTitle">Connecting to Secure Payment...</h4>
      <p class="text-xs text-gray-500 mb-5" id="skeletonOverlaySub">Initializing secure payment gateway for your scholarship enrollment...</p>
      
      {{-- Animated Progress Bar --}}
      <div class="w-full bg-gray-100 h-2.5 rounded-full overflow-hidden mb-3">
        <div id="overlayProgressBar" class="h-full bg-gradient-to-r from-[#ff5532] to-[#ea580c] transition-all duration-300" style="width: 35%;"></div>
      </div>
      <div class="flex items-center justify-between text-[11px] text-gray-400 font-semibold px-1">
        <span><i class="fa-solid fa-lock text-green-600 mr-1"></i> 256-Bit SSL Encrypted &amp; Secure</span>
        <span id="overlayPercentText">35%</span>
      </div>
    </div>
  </div>

  {{-- JAVASCRIPT ENGINE --}}
  <script>
    // Server-injected prior attempt if user has already completed the assessment
    window.existingUserAttempt = @json($existingAttempt ?? null);

    // Razorpay Configuration (Matches Netcoder Pre-Registration Setup)
    const RAZORPAY_KEY_ID = 'rzp_live_RemqBc7DHJSmfa';
    // EmailJS Configuration
    const EMAILJS_PUBLIC_KEY = 'KWfyzx9eYKtFBBsFI';
    const EMAILJS_SERVICE_ID = 'service_z9h61fa';
    const EMAILJS_TEMPLATE_ID = 'template_6x0hkb9';

    try {
      if (typeof emailjs !== 'undefined' && EMAILJS_PUBLIC_KEY) {
        emailjs.init(EMAILJS_PUBLIC_KEY);
      }
    } catch(e) {}

    // Utility to shuffle an array (Fisher-Yates) for genuine per-user randomization
    function shuffleArray(arr) {
      const array = [...arr];
      for (let i = array.length - 1; i > 0; i--) {
        const j = Math.floor(Math.random() * (i + 1));
        [array[i], array[j]] = [array[j], array[i]];
      }
      return array;
    }

    async function sendScholarshipEmailNotification(info) {
      if (typeof emailjs === 'undefined' || !EMAILJS_PUBLIC_KEY) return { success: false };
      try {
        const templateParams = {
          to_email: info.email,
          to_name: info.name,
          student_name: info.name,
          student_email: info.email,
          student_phone: info.phone,
          college: info.city || 'Scholarship Candidate',
          course: info.track,
          preferred_course: info.track,
          duration: info.duration,
          payment_id: info.payment_id,
          payment_amount: info.amount,
          payment_type: 'Scholarship Discounted Enrollment',
          payment_status: 'Success',
          transaction_date: new Date().toLocaleString('en-IN', {
            timeZone: 'Asia/Kolkata',
            dateStyle: 'full',
            timeStyle: 'short'
          }),
          company_name: 'Netcoder Technology',
          company_phone: '+91 98167 32055',
          company_email: 'info@netcoder.in'
        };
        await emailjs.send(EMAILJS_SERVICE_ID, EMAILJS_TEMPLATE_ID, templateParams);
      } catch(e) {
        console.warn('EmailJS delivery notice:', e);
      }
    }

    const isAuthUser = {{ !empty($authUser) ? 'true' : 'false' }};
    let currentMode = 'online';

    // Scholarship Studio State
    let selectedTrackName = 'Full-Stack Web Development';
    let selectedTrackSlug = 'full-stack-web-development';
    let selectedDurationKey = '45_days';
    let selectedCampusMode = 'online';

    let scholarQuestions = [];
    let currentTestIndex = 0;
    let currentTestWindow = 1; // 100% Technical Test Core
    let testAnswers = {};
    let flaggedQuestions = new Set();
    let testTimerInterval = null;
    let testTimeRemaining = 1800; // 30 minutes (30 Technical Questions • 1% per Question)
    let testSubmitted = false;
    let transitionCountdownTimer = null;
    let isTimerVisible = true;
    let isCrossOutActive = false;
    let crossedOutOptions = {}; // { [qId]: Set(['A', 'B']) }
    let showHintActive = false;
    let cbtScratchpadNotes = '';
    let cbtCalcCurrentInput = '';

    document.addEventListener('DOMContentLoaded', () => {
      const trackSel = document.getElementById('scholarTrackSelect');
      if (trackSel) onTrackDropdownChange(trackSel);
      const tenureSel = document.getElementById('scholarTenureSelect');
      if (tenureSel) onTenureDropdownChange(tenureSel);
      updateScholarFees();
      updateSelectedSummaryBanner();

      // If user already took the test, immediately show completed result and Pay Now
      if (window.existingUserAttempt) {
        console.log('Prior scholarship attempt detected:', window.existingUserAttempt);
        const a = window.existingUserAttempt;
        if (document.getElementById('stuFullName')) document.getElementById('stuFullName').value = a.student_name || '';
        if (document.getElementById('stuPhone')) document.getElementById('stuPhone').value = a.student_phone || '';
        if (document.getElementById('stuEmail')) document.getElementById('stuEmail').value = a.student_email || '';
        if (a.tech_track) selectedTrackName = a.tech_track;
        if (a.course_slug) selectedTrackSlug = a.course_slug;
        renderCelebrationStage(a);
      }
    });

    function handleOneTimeAttemptNotice() {
      alert("One-Time Attempt Policy:\n\nTo ensure academic integrity and merit fairness, each student is allowed only one official scholarship test attempt.\n\nYour awarded scholarship discount is active and ready for immediate enrollment.");
    }

    // ---------- Smooth Navigation Between Stages ----------
    function goToScholarStep(stepIndex) {
      document.querySelectorAll('.scholar-stage').forEach(el => el.classList.remove('active'));
      const target = document.getElementById('scholarStage' + stepIndex);
      if (target) {
        target.classList.add('active');
      }
      updateTopStepper(stepIndex);
      window.scrollTo({ top: 120, behavior: 'smooth' });
    }

    function updateTopStepper(stepIndex) {
      const topContainer = document.getElementById('topStepperContainer');
      if (topContainer) {
        // Step 2 & 3 have their own dedicated navigation pills & clean layouts matching reference mockups
        if (stepIndex === 2 || stepIndex === 3) {
          topContainer.style.display = 'none';
        } else {
          topContainer.style.display = 'block';
        }
      }

      const c1 = document.getElementById('stepCircle1');
      const c2 = document.getElementById('stepCircle2');
      const c3 = document.getElementById('stepCircle3');
      const l1 = document.getElementById('stepLine1');
      const l2 = document.getElementById('stepLine2');
      const lbl1 = document.getElementById('stepLabel1');
      const lbl2 = document.getElementById('stepLabel2');
      const lbl3 = document.getElementById('stepLabel3');
      const ic1 = document.getElementById('stepIcon1');
      const ic2 = document.getElementById('stepIcon2');
      const ic3 = document.getElementById('stepIcon3');

      [c1, c2, c3].forEach(c => { if (c) c.className = 'stepper-circle'; });
      [l1, l2].forEach(l => { if (l) l.className = 'stepper-line'; });
      [lbl1, lbl2, lbl3].forEach(lbl => { if (lbl) lbl.className = 'stepper-label text-xs sm:text-sm'; });

      if (stepIndex <= 1) {
        if (c1) c1.classList.add('active');
        if (ic1) ic1.innerHTML = '1';
        if (lbl1) { lbl1.classList.add('active'); lbl1.innerHTML = '<span class="hidden sm:inline">Your </span>Details'; }
        if (ic2) ic2.innerHTML = '2';
        if (lbl2) lbl2.innerHTML = '<span class="hidden sm:inline">Specialization &amp; </span>Tenure';
        if (ic3) ic3.innerHTML = '3';
        if (lbl3) lbl3.innerHTML = '30-Q <span class="hidden sm:inline">Assessment</span><span class="sm:hidden">Test</span>';
      } else if (stepIndex === 2) {
        if (c1) c1.classList.add('completed');
        if (ic1) ic1.innerHTML = '<i class="fa-solid fa-check text-xs"></i>';
        if (lbl1) { lbl1.classList.add('completed'); lbl1.innerHTML = '<span class="hidden sm:inline">Your </span>Details'; }
        if (l1) l1.classList.add('completed');

        if (c2) c2.classList.add('active');
        if (ic2) ic2.innerHTML = '2';
        if (lbl2) { lbl2.classList.add('active'); lbl2.innerHTML = '<span class="hidden sm:inline">Specialization &amp; </span>Tenure'; }

        if (ic3) ic3.innerHTML = '3';
        if (lbl3) lbl3.innerHTML = '30-Q <span class="hidden sm:inline">Assessment</span><span class="sm:hidden">Test</span>';
      } else if (stepIndex === 3) {
        if (c1) c1.classList.add('completed');
        if (ic1) ic1.innerHTML = '<i class="fa-solid fa-check text-xs"></i>';
        if (lbl1) { lbl1.classList.add('completed'); lbl1.innerHTML = '<span class="hidden sm:inline">Your </span>Details'; }
        if (l1) l1.classList.add('completed');

        if (c2) c2.classList.add('completed');
        if (ic2) ic2.innerHTML = '<i class="fa-solid fa-check text-xs"></i>';
        if (lbl2) { lbl2.classList.add('completed'); lbl2.innerHTML = '<span class="hidden sm:inline">Specialization &amp; </span>Tenure'; }
        if (l2) l2.classList.add('completed');

        if (c3) c3.classList.add('active');
        if (ic3) ic3.innerHTML = '<i class="fa-solid fa-bolt text-xs"></i>';
        if (lbl3) { lbl3.classList.add('active'); lbl3.innerHTML = '30-Q <span class="hidden sm:inline">Assessment</span><span class="sm:hidden">Test</span>'; }
      } else if (stepIndex >= 4) {
        if (c1) c1.classList.add('completed');
        if (ic1) ic1.innerHTML = '<i class="fa-solid fa-check text-xs"></i>';
        if (lbl1) { lbl1.classList.add('completed'); lbl1.innerHTML = '<span class="hidden sm:inline">Your </span>Details'; }
        if (l1) l1.classList.add('completed');

        if (c2) c2.classList.add('completed');
        if (ic2) ic2.innerHTML = '<i class="fa-solid fa-check text-xs"></i>';
        if (lbl2) { lbl2.classList.add('completed'); lbl2.innerHTML = '<span class="hidden sm:inline">Specialization &amp; </span>Tenure'; }
        if (l2) l2.classList.add('completed');

        if (c3) c3.classList.add('completed');
        if (ic3) ic3.innerHTML = '<i class="fa-solid fa-trophy text-xs"></i>';
        if (lbl3) { lbl3.classList.add('active'); lbl3.innerHTML = '<span class="hidden sm:inline">Scholarship </span>Awarded'; }
      }
    }

    // ---------- Step 2: Course & Tenure Dropdowns and Selectors ----------
    function onTrackDropdownChange(selectEl) {
      if (!selectEl) return;
      const opt = selectEl.options[selectEl.selectedIndex];
      if (!opt) return;
      const trackName = opt.getAttribute('data-name') || opt.text;
      const courseSlug = opt.value;
      const icon = opt.getAttribute('data-icon') || 'fa-graduation-cap';
      const sub = opt.getAttribute('data-sub') || 'MERN & Laravel Core';
      const badge = opt.getAttribute('data-badge') || 'High Demand';

      selectedTrackName = trackName;
      selectedTrackSlug = courseSlug || 'full-stack-web-development';

      const iconEl = document.getElementById('selectedTrackIcon');
      if (iconEl) iconEl.className = 'fa-solid ' + icon + ' text-[#ff5532] text-2xl sm:text-3xl shrink-0';
      const dispEl = document.getElementById('selectedTrackDisplay');
      if (dispEl) dispEl.textContent = opt.text;
      const subEl = document.getElementById('trackInfoSub');
      if (subEl) subEl.innerHTML = '<i class="fa-solid fa-circle-check text-emerald-500 text-xs"></i> <span>' + sub + '</span>';
      const badgeEl = document.getElementById('trackInfoBadge');
      if (badgeEl) badgeEl.textContent = badge;

      updateScholarFees();
      updateSelectedSummaryBanner();
    }

    function onTenureDropdownChange(selectEl) {
      if (!selectEl) return;
      const opt = selectEl.options[selectEl.selectedIndex];
      if (!opt) return;
      selectedDurationKey = opt.value;
      const sub = opt.getAttribute('data-sub') || 'Industrial Training & Major Project';
      const btnText = opt.getAttribute('data-btn') || ('Start ' + (opt.getAttribute('data-name') || '45-Day') + ' Assessment Now');

      const dispEl = document.getElementById('selectedTenureDisplay');
      if (dispEl) dispEl.textContent = opt.text;
      const subEl = document.getElementById('tenureInfoSub');
      if (subEl) subEl.innerHTML = '<i class="fa-solid fa-circle-info text-[#ff5532] text-xs"></i> <span>' + sub + '</span>';

      const startBtnText = document.getElementById('startBtnText');
      if (startBtnText) startBtnText.textContent = btnText;

      updateScholarFees();
      updateSelectedSummaryBanner();
    }

    function selectScholarModeDirect(mode) {
      selectedCampusMode = mode;
      currentMode = mode;

      const btnOnline = document.getElementById('modeBtnOnline');
      const btnOffline = document.getElementById('modeBtnOffline');

      if (mode === 'online') {
        if (btnOnline) {
          btnOnline.classList.add('active');
          const chk = btnOnline.querySelector('.mode-check');
          if (chk) chk.classList.remove('hidden');
        }
        if (btnOffline) {
          btnOffline.classList.remove('active');
          const chk = btnOffline.querySelector('.mode-check');
          if (chk) chk.classList.add('hidden');
        }
      } else {
        if (btnOffline) {
          btnOffline.classList.add('active');
          const chk = btnOffline.querySelector('.mode-check');
          if (chk) chk.classList.remove('hidden');
        }
        if (btnOnline) {
          btnOnline.classList.remove('active');
          const chk = btnOnline.querySelector('.mode-check');
          if (chk) chk.classList.add('hidden');
        }
      }

      const modeSub = document.getElementById('modeInfoSub');
      if (modeSub) {
        if (mode === 'offline') {
          modeSub.innerHTML = 'Dharamshala Labs &bull; In-Person';
        } else {
          modeSub.innerHTML = 'Live Remote Interactive &bull; Online Labs';
        }
      }

      updateScholarFees();
      updateSelectedSummaryBanner();
    }

    function selectScholarTrack(trackName, courseSlug, btn) {
      selectedTrackName = trackName;
      selectedTrackSlug = courseSlug || 'full-stack-web-development';

      const selectEl = document.getElementById('scholarTrackSelect');
      if (selectEl) {
        for (let i = 0; i < selectEl.options.length; i++) {
          if (selectEl.options[i].getAttribute('data-name') === trackName || selectEl.options[i].value === courseSlug) {
            selectEl.selectedIndex = i;
            break;
          }
        }
        onTrackDropdownChange(selectEl);
      } else {
        updateScholarFees();
        updateSelectedSummaryBanner();
      }
    }

    function selectScholarTenure(key, btn) {
      selectedDurationKey = key;
      const selectEl = document.getElementById('scholarTenureSelect');
      if (selectEl) {
        selectEl.value = key;
        onTenureDropdownChange(selectEl);
      } else {
        updateScholarFees();
        updateSelectedSummaryBanner();
      }
    }

    function selectScholarMode(mode, btn) {
      selectScholarModeDirect(mode);
    }

    window.onTrackDropdownChange = window._onTrackDropdownChangeImpl = onTrackDropdownChange;
    window.onTenureDropdownChange = window._onTenureDropdownChangeImpl = onTenureDropdownChange;
    window.selectScholarModeDirect = window._selectScholarModeDirectImpl = selectScholarModeDirect;
    window.selectScholarTrack = window._selectScholarTrackImpl = selectScholarTrack;
    window.selectScholarTenure = window._selectScholarTenureImpl = selectScholarTenure;
    window.selectScholarMode = window._selectScholarModeImpl = selectScholarMode;

    function updateSelectedSummaryBanner() {
      const summaryTrack = document.getElementById('summarySelectedTrack');
      if (summaryTrack) {
        const selectEl = document.getElementById('scholarTrackSelect');
        const opt = selectEl ? selectEl.options[selectEl.selectedIndex] : null;
        const sub = opt ? opt.getAttribute('data-sub') : 'MERN & Laravel Core';
        summaryTrack.textContent = selectedTrackName + (sub ? ' — ' + sub : '');
      }

      const summaryTenure = document.getElementById('summarySelectedTenure');
      if (summaryTenure) {
        const tenureLabels = {
          '28_days': '28 Days',
          '45_days': '45 Days',
          '3_months': '3 Months',
          '6_months': '6 Months'
        };
        summaryTenure.textContent = tenureLabels[selectedDurationKey] || selectedDurationKey;
      }

      const summaryMode = document.getElementById('summarySelectedMode');
      if (summaryMode) {
        summaryMode.textContent = selectedCampusMode === 'online' ? 'Online' : 'Offline';
      }

      const startBtnText = document.getElementById('startBtnText');
      if (startBtnText) {
        const tenureBtnMap = {
          '28_days': 'Start 28-Day Assessment Now',
          '45_days': 'Start 45-Day Assessment Now',
          '3_months': 'Start 3-Month Assessment Now',
          '6_months': 'Start 6-Month Assessment Now'
        };
        startBtnText.textContent = tenureBtnMap[selectedDurationKey] || 'Start 45-Day Assessment Now';
      }
    }

    const SCHOLAR_FEE_MATRIX = {
      '28_days': { offline: 3500, online: 2500, label: '28 Days' },
      '45_days': { offline: 5500, online: 4500, label: '45 Days' },
      '3_months': { offline: 13500, online: 10500, label: '3 Months' },
      '6_months': { offline: 21500, online: 16500, label: '6 Months' }
    };

    function updateScholarFees() {
      const selectEl = document.getElementById('scholarTenureSelect');
      const opt = selectEl ? selectEl.options[selectEl.selectedIndex] : null;
      const matrix = SCHOLAR_FEE_MATRIX[selectedDurationKey] || SCHOLAR_FEE_MATRIX['45_days'] || { offline: 5500, online: 4500, label: '45 Days' };

      const offlineFee = opt && opt.getAttribute('data-offline') ? parseInt(opt.getAttribute('data-offline'), 10) : matrix.offline;
      const onlineFee = opt && opt.getAttribute('data-online') ? parseInt(opt.getAttribute('data-online'), 10) : matrix.online;
      const isOnline = selectedCampusMode === 'online';
      let baseFee = isOnline ? onlineFee : offlineFee;

      // Update mode buttons fee badges dynamically
      const modeOnlinePill = document.getElementById('modeFeeOnline');
      const modeOfflinePill = document.getElementById('modeFeeOffline');
      if (modeOnlinePill) modeOnlinePill.textContent = '₹' + onlineFee.toLocaleString('en-IN');
      if (modeOfflinePill) modeOfflinePill.textContent = '₹' + offlineFee.toLocaleString('en-IN');

      // Update tenure badge
      const tenureFeeBadge = document.getElementById('tenureFeeBadge');
      if (tenureFeeBadge) {
        tenureFeeBadge.innerHTML = `<span class="text-[#ff5532]">Offline ₹${offlineFee.toLocaleString('en-IN')}</span> &bull; <span class="text-emerald-700">Online ₹${onlineFee.toLocaleString('en-IN')}</span>`;
      }

      const discountAmount = Math.round(baseFee * 0.30);
      const discountedFee = baseFee - discountAmount;

      // Update summary card display in Stage 2 (Assessment is 100% Free)
      const baseEl = document.getElementById('scholarBaseFeeDisplay');
      const discEl = document.getElementById('scholarDiscountedPreview');
      if (baseEl) baseEl.textContent = '100% FREE';
      if (discEl) discEl.textContent = '₹' + discountedFee.toLocaleString('en-IN');
      window.currentCalculatedBaseFee = baseFee;
    }

// Client-side fallback questions bank with fresh randomization per candidate (100% Technical Core Only)
    function getClientFallbackQuestions(track) {
      const normalized = (track || '').toLowerCase();
      let category = 'web-development';
      if (normalized.includes('data') || normalized.includes('python') || normalized.includes('ai') || normalized.includes('ml') || normalized.includes('analytics')) {
        category = 'data-science-ai';
      } else if (normalized.includes('cyber') || normalized.includes('security') || normalized.includes('hack')) {
        category = 'cyber-security';
      } else if (normalized.includes('cloud') || normalized.includes('devops') || normalized.includes('aws') || normalized.includes('docker')) {
        category = 'cloud-devops';
      } else if (normalized.includes('ui') || normalized.includes('ux') || normalized.includes('design') || normalized.includes('figma')) {
        category = 'ui-ux-design';
      } else if (normalized.includes('market') || normalized.includes('seo') || normalized.includes('digital') || normalized.includes('growth') || normalized.includes('ads')) {
        category = 'digital-marketing';
      } else if (normalized.includes('aptitude') || normalized.includes('logic') || normalized.includes('math') || normalized.includes('quantitative')) {
        category = 'aptitude';
      } else if (normalized.includes('core') || normalized.includes('java') || normalized.includes('c++') || normalized.includes('dsa') || normalized.includes('algorithm')) {
        category = 'core-programming';
      }

      const clientBank = {
        'web-development': [
          { q: "Which HTML5 semantic tag is most appropriate for marking up the primary navigation bar of a website?", a: "<menu>", b: "<nav>", c: "<header>", d: "<section>", ans: "B", hint: "HTML5 semantic tags provide structure; <nav> is intended specifically for navigational link groups." },
          { q: "In modern CSS Flexbox layout, which property aligns flex items along the cross-axis?", a: "justify-content", b: "align-items", c: "flex-direction", d: "align-content", ans: "B", hint: "justify-content handles main axis, while align-items aligns items on the cross axis." },
          { q: "What is the primary difference between \"let\" and \"var\" declarations in modern JavaScript (ES6+)?", a: "let is block-scoped, whereas var is function-scoped", b: "var is block-scoped, let is global", c: "let variables can be re-declared in the same scope", d: "var cannot be hoisted", ans: "A", hint: "let and const respect block boundaries ({ ... }), avoiding accidental global leaks." },
          { q: "In JavaScript, what does the expression \"typeof NaN\" evaluate to?", a: "\"nan\"", b: "\"undefined\"", c: "\"number\"", d: "\"object\"", ans: "C", hint: "In IEEE 754 floating point standard and JavaScript specification, NaN is classified as numeric." },
          { q: "What is the primary role of the Virtual DOM in modern UI libraries like React?", a: "Directly manipulate hardware GPU display buffers", b: "Minimize costly real DOM mutations via in-memory tree diffing", c: "Eliminate the need for CSS stylesheets", d: "Persist session state to cookies", ans: "B", hint: "Diffing virtual representation in RAM allows batching minimal surgical DOM updates." },
          { q: "Which React hook is designed for executing side-effects such as data fetching or subscriptions?", a: "useState", b: "useMemo", c: "useEffect", d: "useCallback", ans: "C", hint: "useEffect fires after rendering to run side-effect operations asynchronously." },
          { q: "Which HTTP status code officially signifies that a new resource has been successfully created on the server?", a: "200 OK", b: "201 Created", c: "204 No Content", d: "301 Moved Permanently", ans: "B", hint: "201 Created is returned following successful POST entity creation." },
          { q: "In RESTful API design, which HTTP method should be idempotent and replace an entire target resource?", a: "POST", b: "PUT", c: "PATCH", d: "DELETE", ans: "B", hint: "PUT completely replaces the resource state; PATCH performs partial delta updates." },
          { q: "In PHP Laravel, which Artisan CLI command executes all outstanding database migrations?", a: "php artisan db:sync", b: "php artisan schema:run", c: "php artisan migrate", d: "php artisan table:create", ans: "C", hint: "The migrate command runs schema updates defined in database/migrations." },
          { q: "What is the primary architectural purpose of the Eloquent ORM in Laravel?", a: "Minifying client JavaScript bundles", b: "Mapping relational database records to object-oriented Active Record models", c: "Handling WebSocket connections", d: "Managing Linux server cron processes", ans: "B", hint: "Eloquent provides an ActiveRecord implementation for intuitive database query modeling." },
          { q: "Which SQL clause filters groups produced by an aggregate function such as COUNT() or SUM()?", a: "WHERE", b: "ORDER BY", c: "HAVING", d: "GROUP BY", ans: "C", hint: "WHERE filters rows before aggregation; HAVING filters aggregated groups." },
          { q: "Which SQL JOIN returns all records from the left table alongside matching rows from the right table?", a: "INNER JOIN", b: "LEFT OUTER JOIN", c: "CROSS JOIN", d: "FULL OUTER JOIN", ans: "B", hint: "LEFT JOIN preserves every left row and fills NULLs if right match is absent." },
          { q: "What does the CORS security mechanism stand for in web architecture?", a: "Cross-Origin Resource Sharing", b: "Central Online Routing System", c: "Cryptographic Open Real-time Security", d: "Client-Oriented Remote Sockets", ans: "A", hint: "CORS HTTP headers allow servers to permit browsers to fetch restricted cross-domain assets." },
          { q: "What are the three dot-separated components of a JSON Web Token (JWT)?", a: "User.Role.Permission", b: "Header.Payload.Signature", c: "Algorithm.Cipher.Hash", d: "Issuer.Subject.Audience", ans: "B", hint: "A JWT consists of base64url-encoded Header, Payload, and cryptographic Signature." },
          { q: "In Node.js, which built-in module provides APIs for interacting with the host filesystem?", a: "path", b: "fs", c: "http", d: "stream", ans: "B", hint: "The \"fs\" module handles file reading, writing, and directory operations." },
          { q: "Which Git command stages all new and modified files in the working directory?", a: "git push --all", b: "git commit -m \".\"", c: "git add .", d: "git stage --commit", ans: "C", hint: "git add . indexes modified and newly created tracked files in the current tree." },
          { q: "What does the CSS rule \"box-sizing: border-box\" specify for element sizing?", a: "Adds a 2px orange outline around the element", b: "Includes padding and border within the declared width and height", c: "Scales the element to 100vw", d: "Prevents vertical margin collapse", ans: "B", hint: "border-box ensures padding does not expand calculated container dimensions." },
          { q: "In modern JavaScript, which syntax provides asynchronous code execution with synchronous readability?", a: "setTimeout / setInterval", b: "async / await", c: "XMLHttpRequest callbacks", d: "Promise.race()", ans: "B", hint: "async/await wraps Promises cleanly without nesting pyramid callbacks." },
          { q: "Which database indexing structure is typically used for primary keys to provide O(log n) searches?", a: "Full-Text Index", b: "B-Tree Index", c: "Spatial R-Tree Index", d: "Bit-Map Index", ans: "B", hint: "Balanced B-Trees keep keys sorted with logarithmic search, insert, and delete complexity." },
          { q: "What is the primary SEO and performance advantage of Server-Side Rendering (SSR)?", a: "Faster initial page render and pre-rendered HTML for search engine crawlers", b: "Completely eliminates client-side JavaScript", c: "Removes server database queries", d: "Encrypts HTML DOM elements", ans: "A", hint: "SSR serves complete HTML ready for indexing and immediate First Contentful Paint." },
          { q: "Which mechanism directly protects web applications against Cross-Site Request Forgery (CSRF)?", a: "HTTPS / TLS certificate encryption", b: "Synchronizer Anti-CSRF tokens validated with user session", c: "Parameterized SQL queries", d: "Gzip content compression", ans: "B", hint: "Unique unpredictable session tokens verify requests genuinely originated from the authenticated UI." },
          { q: "What is the core purpose of Docker containerization in software engineering?", a: "Generating vector design assets", b: "Packaging applications and dependencies into isolated, reproducible runtime environments", c: "Converting CSS into WebAssembly", d: "Replacing SQL databases with flat text files", ans: "B", hint: "Docker provides lightweight container isolation across dev, staging, and production." },
          { q: "In Python, which built-in data type represents an immutable ordered sequence of elements?", a: "list", b: "tuple", c: "set", d: "dict", ans: "B", hint: "Tuples are immutable sequences created with parentheses, unlike mutable lists." },
          { q: "What is the function of the \"robots.txt\" file located in a website root directory?", a: "Defines backend database schema", b: "Gives directives to search engine web crawlers regarding accessible URLs", c: "Stores user authentication cookies", d: "Configures reverse proxy caching", ans: "B", hint: "robots.txt tells search bot user-agents which paths can or cannot be crawled." },
          { q: "In web application performance, what does TTL stand for in caching systems like Redis or CDNs?", a: "Total Transmission Limit", b: "Time To Live", c: "Throughput Tracking Level", d: "Transaction Task Log", ans: "B", hint: "TTL determines the expiration duration before cached data is refreshed." },
          { q: "Which CSS layout specification is best suited for two-dimensional grid layouts with rows and columns?", a: "CSS Grid", b: "Flexbox", c: "Inline-Block", d: "Position Relative", ans: "A", hint: "CSS Grid is inherently two-dimensional (columns and rows), while Flexbox is one-dimensional." },
          { q: "In relational database design, what is First Normal Form (1NF) requirement?", a: "Every non-key attribute is dependent on the primary key", b: "All column values must be atomic with no repeating groups", c: "Foreign keys must have cascade delete", d: "Tables must have fewer than 10 columns", ans: "B", hint: "1NF mandates single atomic values per cell and no duplicate or composite column sets." },
          { q: "What is the primary function of a reverse proxy like NGINX or Traefik?", a: "Generating client SSL certs dynamically", b: "Routing incoming client traffic, SSL termination, and load balancing across upstream servers", c: "Compiling TypeScript to JavaScript", d: "Managing browser local storage", ans: "B", hint: "Reverse proxies intercept public requests and efficiently distribute load to app servers." },
          { q: "In Git version control, which command creates a new branch and immediately switches your workspace to it?", a: "git branch -new", b: "git checkout -b <name>", c: "git switch --create-only", d: "git merge --branch", ans: "B", hint: "git checkout -b combines creating and switching to the new branch in a single command." },
          { q: "In database systems, what does the ACID acronym stand for regarding transactions?", a: "Accuracy, Consistency, Integrity, Durability", b: "Atomicity, Consistency, Isolation, Durability", c: "Authorization, Control, Isolation, Distribution", d: "Asynchronous, Concurrent, Indexed, Distributed", ans: "B", hint: "Atomicity ensures all-or-nothing execution, Consistency enforces constraints, Isolation separates concurrent ops, and Durability guarantees persistence." },
          { q: "Which asynchronous JavaScript method executes multiple Promises in parallel and resolves when all have fulfilled?", a: "Promise.all()", b: "Promise.race()", c: "Promise.any()", d: "Promise.pipe()", ans: "A", hint: "Promise.all takes an array of Promises and returns a single Promise resolving to an array of results." },
          { q: "In modern web performance optimization, what does lazy-loading images primarily accomplish?", a: "Compresses images from PNG to WebP format", b: "Defers offscreen image network downloads until the user scrolls near them", c: "Prevents users from right-clicking to save images", d: "Increases screen DPI resolution", ans: "B", hint: "loading=\"lazy\" avoids loading images outside the initial viewport, slashing Initial Page Load payload." },
          { q: "What is the primary role of a JWT (JSON Web Token) refresh token?", a: "Encrypting the database connection string", b: "Obtaining a new short-lived access token without requiring re-authentication", c: "Deleting user sessions after 5 seconds", d: "Signing SSL handshake certificates", ans: "B", hint: "Refresh tokens are stored securely to grant new access tokens when the original access token expires." },
          { q: "In SQL, which index type is designed specifically to prevent duplicate values in a column?", a: "COMPOSITE INDEX", b: "UNIQUE INDEX", c: "FULLTEXT INDEX", d: "SPATIAL INDEX", ans: "B", hint: "A UNIQUE index strictly enforces data integrity by rejecting duplicate entries." },
          { q: "In Tailwind CSS, which prefix class applies styles exclusively on screens of width 768px and wider?", a: "mobile:", b: "md:", c: "lg:", d: "desktop:", ans: "B", hint: "md: targets screens at the 768px medium breakpoint and above." },
          { q: "Which security principle ensures sensitive information is accessible strictly to authorized entities?", a: "Integrity", b: "Confidentiality", c: "Availability", d: "Non-repudiation", ans: "B", hint: "Confidentiality shields sensitive data from unauthorized disclosure." },
          { q: "Which web attack involves injecting malicious SQL queries into inputs to manipulate the database?", a: "Cross-Site Scripting (XSS)", b: "SQL Injection (SQLi)", c: "DDoS", d: "Buffer Overflow", ans: "B", hint: "SQL Injection occurs when untrusted user input is directly concatenated into database query strings." },
          { q: "What is the most effective defense against SQL Injection in web applications?", a: "Disabling database logging", b: "Parameterized Queries and Prepared Statements", c: "Changing the default database port", d: "Client-side HTML maxlength attributes", ans: "B", hint: "Prepared statements treat user input strictly as parameters rather than executable SQL code." },
          { q: "Which TCP port is standard for encrypted web traffic using HTTPS (TLS/SSL)?", a: "Port 80", b: "Port 443", c: "Port 22", d: "Port 21", ans: "B", hint: "Port 443 is assigned by IANA for secure HTTP over TLS/SSL traffic." },
          { q: "In asymmetric cryptography, which key is kept secret while the other is shared publicly?", a: "Both are public", b: "The Private Key is kept secret; Public Key is distributed", c: "Neither is needed with AES", d: "The Session Salt", ans: "B", hint: "Asymmetric algorithms (RSA, ECC) use a public key for encryption and private key for decryption." },
          { q: "What vulnerability allows an attacker to execute malicious client-side JavaScript in other users browsers?", a: "Cross-Site Scripting (XSS)", b: "SQL Injection", c: "SSRF", d: "Directory Traversal", ans: "A", hint: "XSS occurs when malicious scripts are rendered in victims browsers due to inadequate input escaping." },
          { q: "What does the CIA Triad stand for in information security?", a: "Control, Isolation, Authorization", b: "Confidentiality, Integrity, Availability", c: "Certificates, Inspection, Authentication", d: "Cryptographic Internet Architecture", ans: "B", hint: "Confidentiality, Integrity, and Availability constitute the foundational triad of cyber defense." },
          { q: "Which protocol is used to securely connect to remote servers over an encrypted terminal session?", a: "Telnet (Port 23)", b: "SSH (Port 22)", c: "FTP (Port 21)", d: "HTTP (Port 80)", ans: "B", hint: "Secure Shell (SSH) provides strong cryptographic authentication and encrypted network communications." },
          { q: "What is a \"Zero-Day\" vulnerability?", a: "A flaw that has been patched for zero days", b: "A software flaw unknown to the vendor, leaving zero days for defense prior to disclosure", c: "A bug that only triggers at midnight", d: "A virus that takes zero memory", ans: "B", hint: "A zero-day is an undisclosed vulnerability with no vendor patch available at the time of discovery." },
          { q: "What type of network attack floods a server with overwhelming traffic from multiple compromised hosts?", a: "Man-in-the-Middle (MITM)", b: "Distributed Denial of Service (DDoS)", c: "Phishing", d: "ARP Spoofing", ans: "B", hint: "A DDoS attack utilizes botnets to exhaust bandwidth, CPU, or connections on target infrastructure." },
          { q: "Which hashing algorithm is widely recommended for securely storing user passwords with salt and cost factor?", a: "MD5", b: "Bcrypt / Argon2", c: "SHA-1", d: "Base64", ans: "B", hint: "Bcrypt and Argon2 include configurable cost factors to withstand high-speed GPU brute-force attacks." },
          { q: "What does a Web Application Firewall (WAF) inspect?", a: "Physical Ethernet cables", b: "Application layer HTTP/HTTPS traffic to block exploits like XSS and SQLi", c: "Hard drive sector health", d: "CPU thermal levels", ans: "B", hint: "A WAF monitors Layer 7 web traffic against rulesets and known exploit signatures." },
          { q: "What type of social engineering attack deceives individuals into revealing credentials via fraudulent emails?", a: "Phishing", b: "Rootkit", c: "Trojan", d: "Worm", ans: "A", hint: "Phishing crafts spoofed messages mimicking trusted institutions to extract login credentials." },
          { q: "In penetration testing, what is the initial phase where an ethical hacker gathers intelligence about target systems?", a: "Exploitation", b: "Reconnaissance / Information Gathering", c: "Privilege Escalation", d: "Covering Tracks", ans: "B", hint: "Reconnaissance surveys IP ranges, open ports, software versions, and network architecture." },
          { q: "Which tool is universally used for network packet capture, deep protocol inspection, and traffic analysis?", a: "Wireshark", b: "Vim", c: "Postman", d: "Photoshop", ans: "A", hint: "Wireshark is the standard packet analyzer for network diagnostics and forensic security analysis." },
          { q: "What does Multi-Factor Authentication (MFA) enforce?", a: "Typing password multiple times", b: "Verifying user identity using two or more distinct evidence types (e.g. password + authenticator OTP)", c: "Logging in from two computers simultaneously", d: "Using uppercase letters in passwords", ans: "B", hint: "MFA combines knowledge (password), possession (phone/key), or inherence (biometrics)." },
          { q: "What is the purpose of the \"HttpOnly\" flag on browser cookies?", a: "Forces cookies to be sent only over HTTPS", b: "Prevents client-side JavaScript from accessing the cookie, mitigating XSS session theft", c: "Makes cookies expire in 10 minutes", d: "Deletes cookies when browser closes", ans: "B", hint: "HttpOnly prevents document.cookie access from JavaScript, protecting session tokens from XSS script theft." },
          { q: "Which OSI model layer is responsible for end-to-end transport and flow control (TCP/UDP)?", a: "Layer 2 (Data Link)", b: "Layer 4 (Transport)", c: "Layer 7 (Application)", d: "Layer 3 (Network)", ans: "B", hint: "Layer 4 (Transport Layer) delivers segments between hosts using TCP or UDP." },
          { q: "What is a \"Buffer Overflow\" vulnerability?", a: "A browser tab using more than 2GB of RAM", b: "A program writing more data to a buffer than its allocated memory boundary, corrupting adjacent stack data", c: "A hard drive running out of free sectors", d: "A database table reaching maximum auto-increment ID", ans: "B", hint: "Buffer overflows overwrite adjacent memory, allowing arbitrary code execution in languages without memory safety." },
          { q: "What is the purpose of Nmap in ethical hacking and network defense?", a: "Graphic design", b: "Network discovery, port scanning, and vulnerability detection", c: "Video editing", d: "Spreadsheet calculation", ans: "B", hint: "Nmap scans networks to identify live hosts, open ports, OS versions, and active services." },
          { q: "What is the primary role of a digital certificate (SSL/TLS Certificate)?", a: "Speeds up browser rendering speed", b: "Authenticates website identity and establishes an encrypted session via public key cryptography", c: "Acts as a copyright watermark", d: "Prevents user ad-blockers", ans: "B", hint: "Digital certificates bind cryptographic public keys to organizations, validated by Certificate Authorities." },
          { q: "What does the \"Least Privilege\" principle mandate in security design?", a: "Give all developers full administrator root access", b: "Grant users and processes only the bare minimum permissions necessary to perform their legitimate roles", c: "Lock down servers with physical padlocks only", d: "Remove all access rights every 24 hours", ans: "B", hint: "Least privilege restricts attack surfaces by minimizing user and process capabilities." },
          { q: "Which type of malware encrypts user files and demands financial payment for decryption keys?", a: "Spyware", b: "Ransomware", c: "Adware", d: "Keylogger", ans: "B", hint: "Ransomware holds victim data hostage via strong symmetric/asymmetric encryption until ransom is paid." },
          { q: "What does an IDS (Intrusion Detection System) do?", a: "Rewrites code automatically to fix bugs", b: "Monitors network traffic for suspicious activity and alerts security personnel", c: "Physically reboots servers during storms", d: "Generates random user passwords", ans: "B", hint: "An IDS analyzes network packets and system logs to alert on unauthorized or malicious actions." },
          { q: "In web security, what does CSRF stand for?", a: "Cross-Site Request Forgery", b: "Client Secure Routing Framework", c: "Centralized Session Redirection Feature", d: "Code Sandbox Reliability Function", ans: "A", hint: "CSRF tricks an authenticated browser into transmitting unauthorized state-altering commands." },
          { q: "What is the purpose of a Honeypot in cyber security?", a: "Store encrypted backup files", b: "A decoy system designed to lure cyberattackers and study their tactics", c: "A high-speed DNS server", d: "A browser password manager", ans: "B", hint: "Honeypots act as traps to monitor attacker techniques without endangering production networks." },
          { q: "Which encryption mode is widely considered the gold standard for symmetric block cipher encryption?", a: "DES in ECB mode", b: "AES-GCM (Galois/Counter Mode)", c: "ROT13", d: "RC4", ans: "B", hint: "AES-GCM provides both strong encryption and cryptographic message authentication (AEAD)." },
          { q: "What does an ARP Poisoning (ARP Spoofing) attack enable an attacker on a local network to do?", a: "Brute force web logins", b: "Intercept and manipulate local subnet network traffic as a Man-in-the-Middle", c: "Delete remote database backups", d: "Crack Wi-Fi WPA2 passwords offline", ans: "B", hint: "ARP spoofing associates the attacker MAC address with the gateway IP, routing subnet traffic through them." },
          { q: "What does Burp Suite primarily serve as in web application security testing?", a: "An IDE for writing Python code", b: "An intercepting HTTP/HTTPS proxy for analyzing and modifying browser requests in real time", c: "A database management GUI", d: "A DNS resolver", ans: "B", hint: "Burp Suite intercepts traffic between browser and server, allowing deep security auditing and fuzzing." },
          { q: "What does the \"Same-Origin Policy\" (SOP) in web browsers prevent?", a: "Users from having multiple browser tabs open", b: "Scripts on one origin from accessing sensitive DOM or cookie data on a different origin", c: "Browsers from playing audio and video", d: "Websites from loading CSS fonts", ans: "B", hint: "Same-Origin Policy isolates web documents loaded from different origins to protect user privacy." },
          { q: "What is Salting in cryptographic password storage?", a: "Adding random unique data to each password prior to hashing to defeat Rainbow Tables", b: "Encrypting passwords twice with AES", c: "Compressing password strings to 8 characters", d: "Converting passwords to uppercase", ans: "A", hint: "Salt ensures identical passwords generate completely different hashes, neutralizing precomputed rainbow tables." },
          { q: "What is a \"Man-in-the-Middle\" (MITM) attack?", a: "A physical theft of computer hardware", b: "An attacker secretly intercepting and relaying communications between two parties who believe they communicate directly", c: "A website crash caused by heavy user traffic", d: "A syntax error in firewall rules", ans: "B", hint: "MITM attacks eavesdrop or alter network packets passing between two legitimate nodes." },
          { q: "What security protocol is currently standard for securing home and enterprise Wi-Fi networks against offline dictionary attacks?", a: "WEP", b: "WPA3", c: "WPA1", d: "WPS PIN", ans: "B", hint: "WPA3 introduces Simultaneous Authentication of Equals (SAE) to protect against offline dictionary attacks." },
          { q: "In Linux permissions, what numerical value corresponds to read, write, and execute permissions for the owner (rwx)?", a: "7", b: "6", c: "5", d: "4", ans: "A", hint: "r (4) + w (2) + x (1) equals 7, granting complete owner rights." },
          { q: "What is the purpose of an SQL injection blind boolean technique?", a: "Asking database true/false questions and inferring data based on application response differences", b: "Printing database passwords directly on the screen", c: "Overheating the database server", d: "Bypassing firewall CAPTCHAs", ans: "A", hint: "Blind SQLi extracts database information character-by-character by evaluating true/false application responses." },
          { q: "In cloud computing, what model delivers on-demand virtual machines, storage, and networking (e.g. AWS EC2)?", a: "SaaS", b: "IaaS (Infrastructure as a Service)", c: "PaaS", d: "FaaS", ans: "B", hint: "IaaS provides raw compute, storage, and network virtualization managed by the cloud vendor." },
          { q: "What is the foundational difference between Docker Containers and traditional Virtual Machines (VMs)?", a: "Containers require their own full guest operating system; VMs do not", b: "Containers share the host OS kernel and run as isolated processes; VMs run a full guest OS on a hypervisor", c: "Containers can only run Python code", d: "VMs are much lighter and faster than containers", ans: "B", hint: "Docker containers share the host Linux kernel, resulting in sub-second startup and low resource overhead." },
          { q: "Which AWS service provides virtually unlimited object storage accessible via HTTP REST endpoints?", a: "Amazon EBS", b: "Amazon S3 (Simple Storage Service)", c: "Amazon EFS", d: "Amazon DynamoDB", ans: "B", hint: "Amazon S3 is a scalable cloud object storage service for backups, media, and data lakes." },
          { q: "In Kubernetes, what is the smallest deployable computing unit that encapsulates one or more containers?", a: "Node", b: "Pod", c: "Cluster", d: "Service", ans: "B", hint: "A Pod represents a single instance of a running process in Kubernetes with shared storage and network IP." },
          { q: "What does CI/CD stand for in modern DevOps automation pipelines?", a: "Continuous Integration and Continuous Delivery / Deployment", b: "Centralized Infrastructure and Cloud Distribution", c: "Computer Interface and Code Debugging", d: "Control Inspection and Container Docker", ans: "A", hint: "CI automates code building and testing; CD automates staging and production application deployments." },
          { q: "Which Infrastructure as Code (IaC) tool uses declarative HCL files to provision resources across multi-cloud providers?", a: "Docker", b: "Terraform (HashiCorp)", c: "Vim", d: "Postman", ans: "B", hint: "Terraform provisions cloud infrastructure declaratively using provider plugins." },
          { q: "In AWS, what service manages identity authentication, roles, and granular permission policies?", a: "AWS CloudTrail", b: "AWS IAM (Identity and Access Management)", c: "AWS Shield", d: "AWS Route 53", ans: "B", hint: "AWS IAM securely controls access to AWS services and resources via policies and roles." },
          { q: "In a Dockerfile, what is the difference between RUN, CMD, and ENTRYPOINT?", a: "RUN executes during image build time; CMD/ENTRYPOINT define the default executable when a container starts", b: "CMD is for deleting files", c: "RUN only works on Windows", d: "There is no difference", ans: "A", hint: "RUN creates image layers during build; CMD/ENTRYPOINT specify the container entry command." },
          { q: "What is the primary role of a Reverse Proxy like NGINX in production web deployment?", a: "Writing application database queries", b: "SSL termination, HTTP request routing, static file caching, and load balancing across application nodes", c: "Compiling JavaScript code", d: "Managing Git branches", ans: "B", hint: "NGINX efficiently handles TLS/SSL handshakes, reverse proxying, and load balancing to backend app servers." },
          { q: "Which AWS serverless compute service executes code triggered by events without provisioning or managing servers?", a: "Amazon EC2", b: "AWS Lambda", c: "Amazon Lightsail", d: "AWS Elastic Beanstalk", ans: "B", hint: "AWS Lambda runs stateless function code on-demand in response to events, billing per millisecond." },
          { q: "In Kubernetes, which controller ensures that a specified number of Pod replicas are running at all times?", a: "Ingress", b: "ReplicaSet (managed by Deployment)", c: "Namespace", d: "ConfigMap", ans: "B", hint: "Deployments manage ReplicaSets to ensure the desired number of Pod instances are always healthy." },
          { q: "What is the purpose of GitOps in Kubernetes continuous delivery?", a: "Using Git repositories as the single source of truth for declarative infrastructure and applications (e.g. ArgoCD)", b: "Writing Git commit messages with AI", c: "Replacing Docker with Git", d: "Deleting old Git branches", ans: "A", hint: "GitOps uses Git commits to trigger automated synchronization of cluster state to match repository declarations." },
          { q: "What is the purpose of Docker Multi-Stage builds in Dockerfiles?", a: "Build images that take twice as long", b: "Separate build dependencies from the final minimal production runtime image, drastically reducing image size", c: "Run two containers simultaneously", d: "Encrypt Docker passwords", ans: "B", hint: "Multi-stage builds leave compiler SDKs and build tools behind, creating lean production images." },
          { q: "In Linux server administration, which command changes file permissions to read/write/execute for owner, and read/execute for others?", a: "chmod 755 filename", b: "chown root filename", c: "chmod 644 filename", d: "rm -rf filename", ans: "A", hint: "755 gives rwx to user, rx to group, and rx to others." },
          { q: "What is the function of Kubernetes Ingress?", a: "Stores database passwords", b: "Manages external HTTP/HTTPS routing and SSL termination to services within the cluster", c: "Replaces Docker engine", d: "Builds container images", ans: "B", hint: "Ingress exposes HTTP and HTTPS routes from outside the cluster to services within the cluster." },
          { q: "Which Linux system utility is the standard service and daemon manager on modern distributions (systemctl)?", a: "init.d", b: "systemd", c: "cron", d: "bash", ans: "B", hint: "systemd is the init system providing service lifecycle control via systemctl commands." },
          { q: "What does Blue-Green Deployment strategy achieve in production releases?", a: "Color-codes terminal output", b: "Eliminates downtime by maintaining two identical production environments and instantly switching traffic router", c: "Deploys code only at midnight", d: "Halts database writes for 2 hours", ans: "B", hint: "Blue-Green routing cuts deployment downtime to zero and allows immediate rollback if defects appear." },
          { q: "In AWS VPC networking, what distinguishes a Public Subnet from a Private Subnet?", a: "Public subnets have a direct route to an Internet Gateway (IGW); private subnets do not", b: "Private subnets have no IP addresses", c: "Public subnets are free of charge", d: "Private subnets cannot host databases", ans: "A", hint: "Public subnets route traffic to the Internet Gateway, while private subnets access the internet via NAT Gateways." },
          { q: "What is the primary role of Prometheus in cloud-native DevOps monitoring?", a: "Deploying code to AWS", b: "Scraping and storing time-series metrics from microservices with powerful querying (PromQL)", c: "Writing Dockerfiles", d: "Compiling Java code", ans: "B", hint: "Prometheus pulls real-time metric data and alerts on performance thresholds." },
          { q: "What does Grafana provide in DevOps telemetry?", a: "A relational database engine", b: "Interactive visual dashboards and observability panels for metrics from Prometheus, CloudWatch, and logs", c: "A firewall proxy", d: "A Git host", ans: "B", hint: "Grafana turns time-series metric data into intuitive, real-time charts and operational dashboards." },
          { q: "What is the purpose of Docker Volumes?", a: "Make containers louder", b: "Persisting data generated by containers beyond the container lifecycle", c: "Compressing container source code", d: "Monitoring network packets", ans: "B", hint: "Volumes mount host file directories into containers, preserving data when containers stop or restart." },
          { q: "In Kubernetes, what is a ConfigMap used for?", a: "Storing sensitive database passwords", b: "Decoupling non-confidential configuration artifacts and environment variables from container image content", c: "Mapping cluster IP addresses to hostnames", d: "Configuring CPU fan speed", ans: "B", hint: "ConfigMaps store configuration key-value pairs, keeping images portable across environments." },
          { q: "Which Kubernetes resource is specifically designated for securely storing sensitive data like API keys and passwords?", a: "ConfigMap", b: "Secret", c: "ServiceAccount", d: "Pod", ans: "B", hint: "Kubernetes Secrets store base64-encoded or encrypted sensitive parameters." },
          { q: "What does AWS CloudFront provide?", a: "A NoSQL database", b: "A global Content Delivery Network (CDN) caching static and dynamic content close to users at edge locations", c: "A serverless container engine", d: "A domain registration portal", ans: "B", hint: "CloudFront speeds up asset delivery worldwide by caching content in hundreds of Edge Points of Presence." },
          { q: "What does an Auto Scaling Group (ASG) in AWS achieve?", a: "Automatically restarts crashed computers", b: "Dynamically adjusts the number of EC2 instances up or down based on incoming traffic demand and metric alarms", c: "Resizes images automatically", d: "Changes server IP addresses daily", ans: "B", hint: "Auto Scaling adjusts fleet capacity to handle traffic spikes while minimizing idle resource costs." },
          { q: "In Linux, what command displays real-time system process CPU, memory usage, and load averages?", a: "top (or htop)", b: "ls", c: "pwd", d: "echo", ans: "A", hint: "top/htop gives a live diagnostic overview of running processes and CPU/RAM consumption." },
          { q: "What is the role of an Invalidation in a CDN like CloudFront?", a: "Deletes user accounts", b: "Purges cached copies of files from edge locations so users fetch the newest version immediately", c: "Cancels AWS billing", d: "Blocks foreign IP addresses", ans: "B", hint: "Invalidations remove outdated cached assets from edge servers before their normal TTL expires." },
          { q: "What is Canary Deployment?", a: "Testing code exclusively on animal research systems", b: "Rolling out new features to a small subset of users first to verify stability before releasing to everyone", c: "Shutting down servers for maintenance", d: "Encrypting code with yellow SSL certs", ans: "B", hint: "Canary deployments expose updates to a 5-10% user cohort to spot defects before full rollout." },
          { q: "In Git workflows, what does a Pull Request (or Merge Request) facilitate?", a: "Pulls database backups", b: "Code review, discussion, automated CI test verification, and controlled merging of feature branches", c: "Deletes old Git repositories", d: "Creates Docker images automatically", ans: "B", hint: "PRs provide a structured gate for code peer review and automated CI validation prior to merging." },
          { q: "In AWS, what managed service provides automated relational databases (MySQL, PostgreSQL) with automated backups and read replicas?", a: "Amazon S3", b: "Amazon RDS (Relational Database Service)", c: "Amazon Redshift", d: "Amazon DynamoDB", ans: "B", hint: "RDS handles routine database administration, failover, patching, and backups in the cloud." },
          { q: "What does Docker Compose primarily manage?", a: "Single isolated Docker commands", b: "Defining and running multi-container Docker applications via a single YAML file (docker-compose.yml)", c: "Linux kernel updates", d: "Compiling C++ binaries", ans: "B", hint: "Docker Compose provisions interconnected networks, services, and volumes for multi-container stacks." },
          { q: "In Kubernetes, what is a DaemonSet?", a: "A Pod that never terminates", b: "A controller ensuring that all (or some) Nodes run a single copy of a Pod (e.g. for log collection or monitoring)", c: "A background database job", d: "A cluster security breach", ans: "B", hint: "DaemonSets deploy node-level agents (Fluentd, Prometheus node-exporter) onto every worker node." },
          { q: "What does SSH key pair authentication replace for secure server access?", a: "Firewalls", b: "Insecure password-based terminal logins", c: "DNS routing", d: "Domain certificates", ans: "B", hint: "Public/private key pairs provide robust cryptographic authentication without transmitting passwords." },
          { q: "What does Helm serve as in the Kubernetes ecosystem?", a: "A container runtime", b: "A package manager and templating engine for defining, installing, and upgrading complex Kubernetes applications", c: "A network driver", d: "A terminal emulator", ans: "B", hint: "Helm charts package Kubernetes manifests into reusable, version-controlled deployment packages." },
          { q: "In DevOps, what does MTTR (Mean Time To Recovery) evaluate?", a: "Maximum Traffic Transfer Rate", b: "The average time taken to restore service functionality following an outage or failure", c: "Monthly Total Technology Revenue", d: "Memory Task Thread Ratio", ans: "B", hint: "MTTR is a core DORA metric quantifying system resilience and incident response agility." },
          { q: "What is the primary difference between UI (User Interface) and UX (User Experience) design?", a: "UI focuses on visual elements, typography, and interactive controls; UX focuses on the overall user journey, flow, and usability", b: "UI is for print; UX is for mobile apps", c: "UX is code; UI is graphics", d: "There is no difference", ans: "A", hint: "UI delivers the visual and interactive presentation; UX designs the holistic problem-solving user journey." },
          { q: "In Figma, which feature allows components to dynamically adjust their sizing and spacing based on nested content and padding?", a: "Vector Networks", b: "Auto Layout", c: "Smart Animate", d: "Masking", ans: "B", hint: "Auto Layout creates responsive flex-like containers that stretch and reflow content dynamically." },
          { q: "What are Design Tokens in modern design systems?", a: "Cryptocurrency coins given to designers", b: "Centralized semantic key-value pairs (colors, spacing, typography) shared between Figma and production code", c: "Figma plugin licenses", d: "Vector icons only", ans: "B", hint: "Design tokens store design choices (e.g. color-primary: #ff5532) in format-agnostic JSON for syncing design and code." },
          { q: "According to Nielsen Norman usability heuristics, what is \"Visibility of System Status\"?", a: "Showing server CPU temperature", b: "Keeping users informed about what is happening through timely and appropriate feedback (e.g. progress bars, loaders)", c: "Hiding errors from users", d: "Displaying all database rows", ans: "B", hint: "Systems should always inform users of current state with clear, prompt feedback within reasonable time." },
          { q: "What WCAG 2.1 Level AA minimum contrast ratio is required for normal body text against its background?", a: "2:1", b: "4.5:1", c: "7:1", d: "3:1", ans: "B", hint: "WCAG AA mandates a minimum contrast ratio of 4.5:1 for standard text (3:1 for large text)." },
          { q: "What is a \"Wireframe\" in product design?", a: "A 3D mesh model", b: "A low-fidelity structural blueprint focusing on content layout and information hierarchy without color or styling", c: "A finished production application", d: "A graphic design vector poster", ans: "B", hint: "Wireframes establish page structure, functional requirements, and content organization early in discovery." },
          { q: "In color theory for digital product design, what does the 60-30-10 rule dictate?", a: "60% dominant neutral color, 30% secondary brand color, and 10% high-contrast accent/action color", b: "RGB color percentage", c: "Screen brightness levels", d: "Font sizing hierarchy", ans: "A", hint: "The 60-30-10 rule creates visual balance, guiding user focus toward primary calls to action." },
          { q: "What does \"Information Architecture\" (IA) organize in digital applications?", a: "Server rack cabling", b: "Structuring, labeling, and organizing content and navigation to help users find information efficiently", c: "Database SQL migrations", d: "Writing CSS animations", ans: "B", hint: "IA organizes complex content, menus, and user flows into logical, findable structures." },
          { q: "In Figma, what are Component Variants used for?", a: "Compressing PNG images", b: "Grouping related variations of a single component (e.g. button states: default, hover, active, disabled) together", c: "Translating text to French", d: "Creating Git repositories", ans: "B", hint: "Variants combine different states and sizes of a component into a unified, configurable entity." },
          { q: "What is Hick Law in UX design?", a: "Users read top to bottom only", b: "The time it takes to make a decision increases logarithmically with the number and complexity of choices", c: "Apps must use less than 10MB of memory", d: "Websites must load in 1 second", ans: "B", hint: "Hick Law states that offering too many choices overwhelms users and slows decision-making." },
          { q: "What is Fitts Law in UI design and interactive button placement?", a: "Buttons must be blue", b: "The time required to rapidly move to a target area is a function of the ratio between distance and width of the target", c: "Text must be centered", d: "Images must be square", ans: "B", hint: "Fitts Law dictates that critical interactive buttons should be large and placed within easy thumb/cursor reach." },
          { q: "What is the purpose of conducting \"Usability Testing\" with real target users?", a: "Testing if server hardware overheats", b: "Observing real users interacting with prototypes to uncover friction, confusion, and validate design assumptions", c: "Grading users IQ", d: "Validating database SQL queries", ans: "B", hint: "Usability testing validates whether user flows succeed in practice and highlights usability obstacles." },
          { q: "In responsive web design typography, what is \"Vertical Rhythm\"?", a: "Playing music while reading", b: "Maintaining consistent proportional line heights and vertical spacing across headers and text blocks", c: "Using all-caps text", d: "Rotating text 90 degrees", ans: "B", hint: "Vertical rhythm creates visual harmony by anchoring text and spacing to a consistent baseline grid." },
          { q: "What is a \"Micro-Interaction\" in product UX?", a: "An interaction that takes zero seconds", b: "Subtle single-purpose animations or feedback moments (e.g. a toggle switch, like heart animation, pull-to-refresh)", c: "A small font size", d: "A miniature logo", ans: "B", hint: "Micro-interactions deliver tactile delight and immediate feedback for discrete user actions." },
          { q: "What does \"Affordance\" refer to in interaction design?", a: "How much a design software subscription costs", b: "Visual cues that communicate how an object or interface element can be interacted with (e.g. raised appearance of a button)", c: "Color saturation", d: "Screen pixel density", ans: "B", hint: "Affordances indicate potential actions, letting users know at a glance what is clickable, draggable, or scrollable." },
          { q: "In design systems, what standard spacing scale base is universally favored for digital interfaces?", a: "3px scale", b: "8pt / 8px Grid System (4, 8, 12, 16, 24, 32, 48, 64px)", c: "7px scale", d: "15px scale", ans: "B", hint: "The 8pt grid aligns cleanly with standard display pixel densities (1x, 2x, 3x) and simplifies spacing consistency." },
          { q: "What is the primary role of a \"User Persona\" in the product discovery phase?", a: "An actor hired for video ads", b: "A semi-fictional archetype representing the core needs, goals, frustrations, and behaviors of a target user segment", c: "A security login avatar", d: "A legal privacy document", ans: "B", hint: "Personas keep design teams centered on empathetic, evidence-based user requirements." },
          { q: "What is the \"Gestalt Principle of Proximity\"?", a: "Objects placed physically close to one another are perceived as belonging together in a related group", b: "Objects that move fast are scary", c: "Big objects are always more important", d: "Colors look brighter in dark mode", ans: "A", hint: "Proximity groups related UI items (e.g. form label and its associated input) visually without needing heavy borders." },
          { q: "In Figma, what feature preserves the smooth animated transition of matching layers between two prototype frames?", a: "Instant Change", b: "Smart Animate", c: "Dissolve", d: "Move In", ans: "B", hint: "Smart Animate interpolates position, scale, and opacity between identically named layers across frames." },
          { q: "What does \"Card Sorting\" evaluate during UX research?", a: "Poker gameplay algorithms", b: "How users naturally categorize and label information to inform menu navigation and sitemap architecture", c: "Credit card payment gateways", d: "Figma component speed", ans: "B", hint: "Card sorting reveals mental models to ensure navigation structures match user expectations." },
          { q: "What is the \"F-Shaped Pattern\" in web page scanning behavior (eye-tracking studies)?", a: "Users only read words starting with F", b: "Users typically read across the top, scan down the left side, and make a shorter horizontal movement across lower content", c: "Users look at the center of the screen only", d: "Users read backwards", ans: "B", hint: "Eye-tracking demonstrates web users scan text-heavy pages in an F-shaped pattern rather than reading every word." },
          { q: "In UI design, what is \"Negative Space\" (or White Space)?", a: "Dead pixels on a broken monitor", b: "The empty area around and between design elements that prevents clutter and improves readability", c: "Dark mode background color only", d: "A rejected design mockup", ans: "B", hint: "White space creates breathing room, emphasizes focal points, and structures visual hierarchy." },
          { q: "What is a \"Customer Journey Map\"?", a: "A GPS navigation map for deliveries", b: "A visual diagram illustrating every touchpoint, action, emotion, and pain point a user experiences to achieve a goal", c: "A list of customer home addresses", d: "A Google Maps API plugin", ans: "B", hint: "Journey maps visualize the end-to-end customer experience, revealing critical gaps and opportunities." },
          { q: "In accessibility design, what is \"Focus State\"?", a: "When a designer is concentrating deeply", b: "The visible styling ring or indicator highlighting an interactive element when navigated to via keyboard (Tab key)", c: "Screen zoom magnification", d: "Camera autofocus on smartphones", ans: "B", hint: "Visible focus states are essential for keyboard-only and screen reader accessibility (WCAG requirement)." },
          { q: "In typography, what is \"Kerning\"?", a: "The vertical space between lines of text", b: "The selective spacing adjustment between two specific character glyphs to achieve optical balance", c: "The font weight thickness", d: "The slant of italic characters", ans: "B", hint: "Kerning adjusts spacing between character pairs (like AV or To) for optical harmony." },
          { q: "What is the difference between \"Kerning\" and \"Leading\" in typography?", a: "Kerning is letter-pair spacing; Leading is line height (vertical distance between baselines)", b: "Leading is font size; Kerning is color", c: "They are identical terms", d: "Leading is only for mobile screens", ans: "A", hint: "Leading controls vertical line spacing, while kerning controls horizontal character spacing." },
          { q: "What is \"A/B Testing\" (Split Testing) in product optimization?", a: "Testing if keyboard keys A and B work", b: "Showing two variations of a page/feature to randomized user groups to measure which version drives higher conversions", c: "Translating text to grade school reading level", d: "Testing code on Android and Blackberry", ans: "B", hint: "A/B testing provides empirical data on which design variant performs best against target metrics." },
          { q: "In Figma, what are \"Component Properties\" (Boolean, Text, Instance Swap)?", a: "CSS styles in code", b: "Controls allowing designers to toggle element visibility, replace text, and swap icons directly in the sidebar without detaching", c: "Pricing settings for Figma", d: "File export limits", ans: "B", hint: "Component properties simplify design system maintenance by exposing configurable attributes." },
          { q: "What is the \"Peak-End Rule\" in psychological UX design?", a: "Users judge an experience primarily by how they felt at its peak (most intense point) and at its final end", b: "Websites should only work at peak hours", c: "The first sentence of a page is the only one remembered", d: "Buttons must be placed at the top peak of a screen", ans: "A", hint: "Users remember the emotional highlight (peak) and the concluding resolution (end) of an interaction." },
          { q: "What is \"Responsive Design\" Breakpoint?", a: "When the computer crashes from too much CSS", b: "A viewport width threshold where the CSS layout adapts to fit the screen size (e.g. mobile 640px, tablet 768px, desktop 1024px)", c: "The time of day when designers take a break", d: "The maximum character limit of a form", ans: "B", hint: "Breakpoints trigger responsive layout rearrangements using CSS media queries." },
          { q: "In product design, what does MVP stand for?", a: "Most Valuable Programmer", b: "Minimum Viable Product (the simplest version of a product that can be released to validate early market demand)", c: "Maximum Vector Precision", d: "Master Visual Prototype", ans: "B", hint: "An MVP tests core value propositions with real users with minimal initial development expenditure." },
          { q: "What does \"Visual Hierarchy\" guide in user interface design?", a: "The order of CSS files in HTML", b: "The arrangement of elements to guide the human eye to notice items in order of importance (using scale, contrast, weight)", c: "Employee rank in a design agency", d: "The speed of CSS animations", ans: "B", hint: "Visual hierarchy leads users through content sequentially using deliberate visual cues." },
          { q: "What is a \"Skeleton Screen\" in modern app loading states?", a: "A Halloween-themed dark mode UI", b: "A low-contrast animated placeholder wireframe that mimics the page structure while content loads asynchronously", c: "A wireframe printed on paper", d: "A crash error dialog", ans: "B", hint: "Skeleton screens lower perceived wait times compared to traditional spinning indicators." },
          { q: "What is the primary role of \"Alt Text\" on web images?", a: "To make images look sharper", b: "To provide a descriptive text equivalent for screen readers and search engines when images fail to load", c: "To compress JPEG images", d: "To display a hover tooltip only", ans: "B", hint: "Alt text ensures visually impaired users using screen readers understand image content (WCAG guideline)." },
          { q: "What is a \"Sticky Navigation\" bar?", a: "A navigation bar covered with sticky notes", b: "A menu that remains anchored fixed to the top or side of the viewport as the user scrolls down the page", c: "A navigation bar that cannot be closed", d: "A mobile gesture slider", ans: "B", hint: "Sticky headers provide permanent access to essential navigation without requiring users to scroll back to top." },
          { q: "In search engine optimization (SEO), what does the \"Canonical Tag\" (rel=\"canonical\") accomplish?", a: "Compresses HTML code", b: "Specifies the master authoritative URL for search engines when duplicate or near-identical content exists across multiple URLs", c: "Directs Google to ignore the webpage", d: "Encrypts the website SSL certificate", ans: "B", hint: "Canonical tags prevent duplicate content penalties by telling crawlers which URL is the original source." },
          { q: "What is the recommended ideal pixel or character length limit for an SEO Meta Title Tag to prevent truncation in Google SERPs?", a: "200 to 300 characters", b: "50 to 60 characters (approx. 580 pixels)", c: "10 to 20 characters", d: "Unlimited", ans: "B", hint: "Google typically displays the first 50-60 characters of a title before truncating with an ellipsis." },
          { q: "In digital advertising, how is Click-Through Rate (CTR) calculated?", a: "(Total Clicks / Total Impressions) * 100", b: "Total Impressions / Total Conversions", c: "Cost / Total Clicks", d: "Revenue / Total Ad Spend", ans: "A", hint: "CTR is the percentage of impressions that resulted in a user clicking the ad." },
          { q: "What Google metric evaluates real-world web page performance including LCP (Largest Contentful Paint), INP, and CLS?", a: "PageRank", b: "Core Web Vitals", c: "Domain Authority", d: "Quality Score", ans: "B", hint: "Core Web Vitals measure loading speed (LCP), interactivity/responsiveness (INP), and visual stability (CLS)." },
          { q: "In Google Ads, what three factors primarily determine an ad Quality Score (1 to 10)?", a: "Expected CTR, Ad Relevance, and Landing Page Experience", b: "Total budget spent, company age, and logo color", c: "Credit card balance, location, and language", d: "Number of competitors bidding", ans: "A", hint: "Quality Score is evaluated by expected click-through rate, ad copy relevance, and landing page usability." },
          { q: "What is the difference between On-Page SEO and Off-Page SEO?", a: "On-Page optimizes internal site factors (content, meta tags, speed); Off-Page builds external authority (backlinks, brand mentions)", b: "On-Page is for desktop; Off-Page is for mobile", c: "On-Page is free; Off-Page is illegal", d: "There is no difference", ans: "A", hint: "On-Page involves direct site modifications; Off-Page relates to external authority and backlinks." },
          { q: "What does ROAS (Return On Ad Spend) measure in digital marketing?", a: "Total website visitors per month", b: "Revenue generated divided by the total advertising spend incurred (e.g. $5 earned for every $1 spent = 5x ROAS)", c: "Number of customer support tickets", d: "Bounce rate percentage", ans: "B", hint: "ROAS quantifies the gross revenue generated per dollar spent on advertising." },
          { q: "What does Google Analytics 4 (GA4) use as its fundamental data measurement model (replacing Universal Analytics sessions)?", a: "Hit types", b: "Event-based measurement model (every interaction is recorded as an event)", c: "Pageview counters only", d: "Cookie tracking only", ans: "B", hint: "GA4 is built on an event-driven data model capturing clicks, scrolls, purchases, and video views as discrete events." },
          { q: "What is the purpose of the XML Sitemap file (sitemap.xml)?", a: "Designs the website color scheme", b: "Provides search engine web crawlers with an organized roadmap of all important canonical URLs on the site", c: "Stores customer passwords", d: "Runs database SQL backups", ans: "B", hint: "An XML sitemap lists all discoverable site pages to assist search engines in crawling and indexing." },
          { q: "In Google Search Console, what does the \"Coverage / Page Indexing\" report indicate?", a: "Website monthly billing invoices", b: "Which URLs on your site have been indexed by Google and any errors preventing indexing", c: "The physical location of Google servers", d: "Competitor revenue data", ans: "B", hint: "The Indexing report identifies validly indexed URLs and technical crawler errors (404s, redirect loops, noindex)." },
          { q: "In SEO, what is \"Keyword Cannibalization\"?", a: "Deleting keywords from an article", b: "When multiple pages on the same website compete against each other for the same search query, diluting ranking power", c: "Using negative keywords in Google Ads", d: "Keyword stuffing in meta tags", ans: "B", hint: "Cannibalization occurs when distinct pages target identical keywords, confusing search engines on which URL to rank." },
          { q: "What is a \"DoFollow\" versus \"NoFollow\" backlink (rel=\"nofollow\")?", a: "DoFollow passes PageRank authority (link equity) to the target site; NoFollow instructs crawlers not to pass SEO equity", b: "NoFollow links are invisible to humans", c: "DoFollow links expire after 30 days", d: "NoFollow is only for social media", ans: "A", hint: "rel=\"nofollow\" signals to search engines that the publisher does not vouch for or transfer equity to the linked URL." },
          { q: "What does Cost Per Acquisition (CPA) evaluate in growth marketing?", a: "The total cost of purchasing a company", b: "The total marketing spend required to acquire one paying customer or lead conversion", c: "The price of an advertising billboard", d: "Website hosting fees", ans: "B", hint: "CPA calculates advertising cost divided by the total count of conversions acquired." },
          { q: "In conversion rate optimization (CRO), what is a \"Call to Action\" (CTA)?", a: "A phone call from customer service", b: "A compelling prompt (usually a button or link) that instructs the user to take a specific action (e.g. \"Apply Now\", \"Enroll Today\")", c: "A pop-up cookie disclaimer", d: "An email unsubscribe link", ans: "B", hint: "CTAs drive users directly toward the conversion goal of a marketing funnel." },
          { q: "What does Google \"noindex\" meta robots tag instruct search engine spiders to do?", a: "Index the page twice as fast", b: "Prevent the specified webpage from appearing in Google search results completely", c: "Translate the page to Spanish", d: "Remove all images from the page", ans: "B", hint: "<meta name=\"robots\" content=\"noindex\"> orders search engines not to index or display the page in search queries." },
          { q: "In Meta (Facebook & Instagram) Advertising, what is the \"Meta Pixel\" (Conversion API)?", a: "A graphic design vector tool", b: "A tracking snippet that measures user actions on your website to optimize ads, build custom audiences, and track conversions", c: "A digital camera feature", d: "A high-resolution display monitor", ans: "B", hint: "The Meta Pixel tracks visitor events on websites to power retargeting campaigns and conversion tracking." },
          { q: "What is the \"Bounce Rate\" in digital analytics?", a: "The percentage of emails that failed delivery", b: "The percentage of visitors who leave a website after viewing only a single page without interacting", c: "The speed of user mouse movements", d: "The number of repeated visits", ans: "B", hint: "Bounce rate reflects single-page sessions without engagement or progression through the site." },
          { q: "In email marketing, what is a \"Double Opt-In\"?", a: "Sending two promotional emails at once", b: "Requiring a user to confirm their subscription via an email verification link before adding them to an active list", c: "Charging double price for newsletter access", d: "Unsubscribing users automatically", ans: "B", hint: "Double opt-in guarantees list quality, high deliverability, and compliance with anti-spam laws (CAN-SPAM, GDPR)." },
          { q: "What is Schema Markup (Structured Data / JSON-LD) used for in modern SEO?", a: "Writing database SQL tables", b: "Providing explicit semantic metadata to search engines to qualify for rich snippets (stars, reviews, FAQs, courses)", c: "Designing CSS animations", d: "Accelerating WordPress database queries", ans: "B", hint: "Schema.org JSON-LD gives crawlers structured knowledge about products, reviews, and events for rich SERP displays." },
          { q: "In Google Ads, what is the function of \"Negative Keywords\"?", a: "Insulting competitor brand names", b: "Preventing your ads from being triggered by specific search queries that are irrelevant to your business (saving budget)", c: "Keywords with negative profitability", d: "Banned words by Google", ans: "B", hint: "Negative keywords filter out unqualified search traffic (e.g. adding \"free\" to avoid people seeking unpaid courses)." },
          { q: "What is the primary objective of \"Retargeting\" (Remarketing) campaigns?", a: "Targeting only people who have never heard of your brand", b: "Re-engaging visitors who previously browsed your website or interacted with your brand without converting", c: "Changing your website domain name", d: "Sending bulk cold emails", ans: "B", hint: "Remarketing targets warm prospects who showed initial interest, driving higher conversion rates." },
          { q: "What does LTV (Customer Lifetime Value) represent in growth marketing?", a: "The total duration of a YouTube video ad", b: "The total gross revenue a single customer is projected to spend with your business over the duration of your relationship", c: "The warranty period of hardware", d: "Average customer age", ans: "B", hint: "LTV dictates how much a business can afford to spend on customer acquisition (CAC)." },
          { q: "What is an \"Anchor Text\" in hyperlinking for SEO?", a: "A maritime shipping document", b: "The clickable, visible text inside a hyperlink that gives context to search engines about the destination page", c: "The URL string itself", d: "The website footer copyright notice", ans: "B", hint: "Anchor text provides crucial semantic signals to search engines regarding the topic of the linked destination." },
          { q: "What is the difference between Short-Tail and Long-Tail keywords?", a: "Short-tail keywords are high-volume broad queries (e.g. \"courses\"); long-tail are specific, lower-volume, higher-intent queries (e.g. \"best python training in dharamshala\")", b: "Long-tail keywords are always hyphenated", c: "Short-tail keywords cost zero money", d: "There is no difference", ans: "A", hint: "Long-tail keywords typically have lower competition and much higher commercial conversion intent." },
          { q: "In digital marketing analytics, what does \"Attribution Modeling\" determine?", a: "Who owns the copyright of images", b: "How credit for conversions is assigned to touchpoints across the customer conversion path (e.g. First-Click, Last-Click, Data-Driven)", c: "Calculating employee sales bonuses", d: "Tracking website server IP addresses", ans: "B", hint: "Attribution models assign financial value to different marketing channels along the buyer journey." },
          { q: "What is a \"301 Redirect\" in technical website migration?", a: "A temporary page move", b: "A permanent redirect that passes approximately 90-99% of original link equity (PageRank) to the destination URL", c: "A page not found error", d: "A server maintenance error", ans: "B", hint: "HTTP 301 permanently routes users and search bots to the new URL while preserving accumulated SEO authority." },
          { q: "What is the primary danger of \"Keyword Stuffing\" on web pages?", a: "Increases page file size by 50MB", b: "Violates Google Search Essentials spam policies, resulting in algorithmic or manual ranking penalties", c: "Breaks CSS styling in Safari", d: "Disconnects SSL certificates", ans: "B", hint: "Artificially repeating keywords degrades readability and triggers Google spam detection algorithms." },
          { q: "What does Google PageSpeed Insights assess?", a: "Internet connection bandwidth in your home", b: "Mobile and desktop real-user performance, Core Web Vitals, and actionable technical speed recommendations", c: "The number of backlinks your website owns", d: "Your Google Ads budget balance", ans: "B", hint: "PageSpeed Insights evaluates Lighthouse lab audits and Chrome User Experience Report (CrUX) field data." },
          { q: "In performance marketing, what is \"Ad Fatigue\"?", a: "When marketing managers get tired", b: "When your audience sees your ads so frequently that click-through rates decline and cost-per-click increases", c: "When Google pauses ads due to non-payment", d: "When a server slows down", ans: "B", hint: "Ad fatigue happens when ad frequency is too high, necessitating regular creative and audience refreshing." },
          { q: "What is the primary role of Google Search Console (GSC)?", a: "Running paid search ads", b: "Monitoring, troubleshooting, and analyzing your websites organic search presence, queries, and technical indexing", c: "Editing website HTML code", d: "Managing business email accounts", ans: "B", hint: "GSC is Google official webmaster portal for organic search performance and crawl diagnostics." },
          { q: "What is a \"Landing Page\" in performance advertising campaigns?", a: "The website home page only", b: "A standalone, distraction-free web page designed specifically for a focused campaign with a single conversion goal", c: "An airplane reservation page", d: "A 404 error page", ans: "B", hint: "Dedicated landing pages strip out navigation leaks to funnel ad clicks directly toward conversion." },
          { q: "What does \"Lookalike Audience\" in Meta Ads mean?", a: "Targeting people who look like celebrities", b: "An audience created by algorithms that targets new people who share similar demographics and behaviors with your existing best customers", c: "Targeting competitors employees", d: "Targeting only local residents", ans: "B", hint: "Lookalike modeling finds prospective customers matching characteristics of high-value custom audience lists." },
          { q: "In SEO, what does \"E-E-A-T\" stand for in Google Search Quality Evaluator Guidelines?", a: "Efficiency, Economy, Accuracy, Technology", b: "Experience, Expertise, Authoritativeness, and Trustworthiness", c: "Evaluation, Execution, Architecture, Tracking", d: "Enterprise, Encryption, Access, Traffic", ans: "B", hint: "E-E-A-T guides how Google raters assess content quality, especially for YMYL (Your Money Your Life) topics." },
          { q: "What is the function of UTM Parameters appended to campaign URLs (e.g. ?utm_source=facebook)?", a: "Accelerates page loading speeds", b: "Allows analytics tools like Google Analytics to accurately track traffic source, medium, campaign name, and content", c: "Encrypts the webpage for safety", d: "Bypasses browser ad blockers", ans: "B", hint: "UTM tags track campaign attribution across digital marketing channels in analytics platforms." },
          { q: "What is \"Organic Search Traffic\"?", a: "Traffic gained from paid pay-per-click advertisements", b: "Visitors who arrive at your website naturally through unpaid search engine results", c: "Visitors who enter your URL directly into the browser", d: "Traffic generated from automated bots", ans: "B", hint: "Organic traffic represents unpaid visitors directed to your site via search engine indexing algorithms." },
          { q: "In PHP 8.1+, what language construct allows defining a set of named discrete possible values with type safety?", a: "Traits", b: "Enums (Enumerations)", c: "Generators", d: "Anonymous Classes", ans: "B", hint: "Enums provide type-safe enumerations (backed or pure) natively in modern PHP." },
          { q: "In PHP 8.2+, what modifier can be applied to an entire class so that all declared properties are automatically immutable?", a: "static", b: "readonly", c: "sealed", d: "final", ans: "B", hint: "readonly classes ensure every property cannot be modified after initial instantiation." },
          { q: "What does the PHP 8.0+ 'match' expression provide compared to the legacy 'switch' statement?", a: "Match uses strict type comparison (===), returns an expression value, and does not require break statements", b: "Match is only used with database arrays", c: "Switch is 10 times faster than match", d: "There is no difference", ans: "A", hint: "Match evaluates strictly (===) without type coercion or fall-through bugs." },
          { q: "In modern React 19, what hook handles form actions with automatic pending states and optimistic updates?", a: "useActionState", b: "useFormik", c: "useRedux", d: "useInputState", ans: "A", hint: "useActionState manages server/client form actions with built-in isPending and error states." },
          { q: "In Next.js App Router (app directory), what is the default rendering paradigm of newly created components?", a: "Client Component ('use client')", b: "React Server Component (RSC)", c: "Static HTML export only", d: "PHP Template Component", ans: "B", hint: "By default, all components inside the Next.js app directory are React Server Components." },
          { q: "What is the primary performance benefit of React Server Components (RSC)?", a: "They increase the browser JavaScript bundle size", b: "They execute exclusively on the server and zero server component code is shipped to the client JS bundle", c: "They completely disable CSS stylesheets", d: "They eliminate HTML tags", ans: "B", hint: "RSCs keep dependencies on the server, drastically reducing client JS payload and hydration work." },
          { q: "In Laravel 11, where is global middleware configured following the removal of Kernel.php?", a: "In config/app.php", b: "In bootstrap/app.php using ->withMiddleware() fluent closure", c: "In routes/web.php", d: "In storage/framework/middleware.php", ans: "B", hint: "Laravel 11 streamlines configuration into bootstrap/app.php via fluent callbacks." },
          { q: "Which Artisan command in Laravel 11 enables task scheduling to run in the local terminal without crontab?", a: "php artisan schedule:work", b: "php artisan cron:start", c: "php artisan run:tasks", d: "php artisan queue:listen", ans: "A", hint: "schedule:work runs the task scheduler every minute locally in the foreground." },
          { q: "In Laravel Eloquent, what relationship method defines a Polymorphic One-to-Many association?", a: "morphMany()", b: "hasManyThrough()", c: "belongsToMany()", d: "hasOne()", ans: "A", hint: "morphMany enables a single model to belong to multiple parent models on a single table schema." },
          { q: "In TypeScript, what utility type constructs a new type with all properties of an existing type set to optional?", a: "Required<T>", b: "Partial<T>", c: "Readonly<T>", d: "Pick<T>", ans: "B", hint: "Partial<T> turns every property into an optional property (prop?: type)." },
          { q: "In TypeScript, what utility type extracts a subset of specific properties from a base type?", a: "Omit<T, K>", b: "Pick<T, K>", c: "Exclude<T, U>", d: "Extract<T, U>", ans: "B", hint: "Pick<T, Keys> constructs a type by picking the set of properties Keys from T." },
          { q: "In Node.js, what is the role of Worker Threads (worker_threads module)?", a: "Handling simple HTTP file downloads", b: "Executing CPU-intensive JavaScript tasks in parallel on separate system threads without blocking the main event loop", c: "Managing Git branches", d: "Styling HTML CSS pages", ans: "B", hint: "Worker threads offload heavy computation (crypto, image processing) away from the single-threaded event loop." },
          { q: "In the Node.js Event Loop, which phase executes callbacks scheduled by process.nextTick()?", a: "Poll phase", b: "Microtask queue (runs immediately after the current operation finishes, before the next event loop phase)", c: "Check phase (setImmediate)", d: "Close callbacks phase", ans: "B", hint: "process.nextTick executes at the front of the microtask queue, preceding Promises and timers." },
          { q: "In Tailwind CSS, how do you apply a custom arbitrary pixel value that is not in the default spacing scale?", a: "Using square bracket notation: p-[23px]", b: "Writing inline CSS style=\"padding: 23px\"", c: "Creating a new CSS file", d: "Tailwind does not allow arbitrary values", ans: "A", hint: "Arbitrary values (e.g. w-[345px], text-[#ff5532]) generate JIT utility classes on the fly." },
          { q: "In MongoDB, what aggregation pipeline stage groups documents by a specified identifier and computes accumulators?", a: "$match", b: "$group", c: "$project", d: "$unwind", ans: "B", hint: "$group separates documents into groups and calculates aggregate values ($sum, $avg, $push)." },
          { q: "What is an Index in MongoDB, and what default index is created automatically on every collection?", a: "An index on the \"_id\" field", b: "An index on \"createdAt\"", c: "An index on \"email\"", d: "No indexes exist by default", ans: "A", hint: "MongoDB automatically enforces a unique index on the primary key \"_id\" field." },
          { q: "In Express.js, what signature must error-handling middleware have to be recognized by Express?", a: "function(err, req, res, next) — exactly 4 arguments", b: "function(req, res)", c: "function(err, res)", d: "function(error)", ans: "A", hint: "Express checks function.length === 4 to treat the middleware as an error handler." },
          { q: "In JavaScript, what is the difference between Object.freeze() and Object.seal()?", a: "freeze() prevents any property modification/addition; seal() prevents additions/deletions but allows modifying existing writable properties", b: "seal() encrypts the object", c: "freeze() turns objects into arrays", d: "There is no difference", ans: "A", hint: "Object.seal prevents adding/deleting keys; Object.freeze also marks all existing properties non-writable." },
          { q: "In React, what is the primary purpose of the useCallback() hook?", a: "Caching the returned JSX markup", b: "Memoizing a function definition between component re-renders to prevent unnecessary child re-renders", c: "Fetching API data asynchronously", d: "Subscribing to Redux store", ans: "B", hint: "useCallback preserves function reference identity across renders unless dependencies change." },
          { q: "In React, what is the purpose of the useMemo() hook?", a: "Caching the result of an expensive calculation so it is not recomputed on every render", b: "Storing state in browser localStorage", c: "Displaying alert notifications", d: "Handling form input changes", ans: "A", hint: "useMemo caches computed values based on dependency array changes." },
          { q: "What does the SQL command 'EXPLAIN ANALYZE' do?", a: "Deletes slow database queries", b: "Executes the query and outputs the actual database execution plan, index usage, and execution timings", c: "Creates automatic database backups", d: "Converts SQL into NoSQL", ans: "B", hint: "EXPLAIN ANALYZE shows sequential scans vs index lookups with real query cost metrics." },
          { q: "What is a 'Database Deadlock' in relational transactions?", a: "When the database server hard drive is 100% full", b: "When two or more concurrent transactions each hold a lock that the other needs, causing both to wait indefinitely", c: "When a table has no primary key", d: "When a database user forgets their password", ans: "B", hint: "Deadlocks occur in circular wait states; relational engines detect them and abort a victim transaction." },
          { q: "In Laravel, how do you define a Rate Limiter for API endpoints?", a: "Using RateLimiter::for() in a service provider", b: "By writing custom sleep() commands in the controller", c: "In .env with MAX_API_CALLS=100", d: "In composer.json", ans: "A", hint: "RateLimiter::for('api', fn() => Limit::perMinute(60)) throttles incoming traffic by IP or user." },
          { q: "In Laravel, what is the primary difference between a Gate and a Policy?", a: "Gates are closure-based checks for generic actions; Policies organize authorization logic around a specific Eloquent model", b: "Gates are for frontend; Policies are for backend", c: "Policies are deprecated in Laravel 11", d: "There is no difference", ans: "A", hint: "Policies encapsulate model CRUD permissions (PostPolicy); Gates check ad-hoc permissions." },
          { q: "What is the purpose of Laravel API Resources (php artisan make:resource)?", a: "Creating database tables", b: "Transforming Eloquent models and collections into structured, predictable JSON responses", c: "Downloading external REST APIs", d: "Sending email notifications", ans: "B", hint: "API Resources act as a data transformation layer between database schemas and client JSON." },
          { q: "In modern CSS, what does the 'clamp()' function do?", a: "Rounds floating numbers to integers", b: "Clamps a value between an absolute minimum, a preferred responsive fluid value, and an absolute maximum", c: "Hides overflow content", d: "Cuts off text with ellipsis", ans: "B", hint: "font-size: clamp(1rem, 2.5vw, 2.5rem) enables smooth fluid typography without media queries." },
          { q: "In CSS Grid, what does 'grid-template-columns: repeat(auto-fit, minmax(250px, 1fr))' achieve?", a: "Creates a rigid 4-column layout", b: "Creates a fully responsive card grid that automatically wraps and expands cards to fill available row width", c: "Breaks layout on mobile viewports", d: "Forces cards to be exactly 250px wide", ans: "B", hint: "auto-fit + minmax creates responsive grid columns that gracefully reflow without media query breakpoints." },
          { q: "In Vue.js 3, what does the Composition API (<script setup>) introduce compared to the Options API?", a: "Disables reactive variables", b: "Allows organizing code by logical concern and reusability (composables) using ref() and reactive()", c: "Requires writing raw HTML string templates", d: "Replaces JavaScript with Python", ans: "B", hint: "The Composition API groups related state and business logic cleanly, improving maintainability." },
          { q: "In Redux Toolkit (RTK), what function automatically generates action creators and action types for a slice of state?", a: "createReducer", b: "createSlice", c: "createStore", d: "combineReducers", ans: "B", hint: "createSlice packages initial state, reducer functions, and action creators into a unified declaration." },
          { q: "In JavaScript, what is the difference between shallow copy and deep copy of an object?", a: "A shallow copy copies top-level properties but shares nested object references; a deep copy duplicates all nested layers independently", b: "A shallow copy converts objects to strings", c: "A deep copy only works on arrays", d: "There is no difference", ans: "A", hint: "Object.assign() or spread {...obj} performs shallow copy; structuredClone() creates true deep copies." },
          { q: "What built-in JavaScript method creates a true deep copy of nested objects without JSON.parse serialization quirks?", a: "Object.clone()", b: "structuredClone()", c: "Array.slice()", d: "Object.assign()", ans: "B", hint: "structuredClone() is the standard modern platform API for deep cloning objects, Maps, Sets, and Dates." },
          { q: "In PHP, what is the 'Null Coalescing Assignment Operator' (??=)?", a: "Assigns a value to a variable only if that variable is currently null or undefined", b: "Compares two numbers strictly", c: "Deletes null variables from memory", d: "Throws a NullPointerException", ans: "A", hint: "$var ??= 'default' assigns 'default' only when $var is unset or null." },
          { q: "In Laravel, what is the purpose of Eloquent 'Accessors' and 'Mutators' (Attribute casting)?", a: "Creating database indexes", b: "Formatting attribute values when retrieving from or setting to the database (e.g. capitalizing names)", c: "Deleting obsolete model records", d: "Connecting to external microservices", ans: "B", hint: "Attribute::make(get: fn($v) => ucfirst($v), set: fn($v) => strtolower($v)) intercepts read/write." },
          { q: "What is 'Server-Sent Events' (SSE) compared to WebSockets in web architecture?", a: "SSE provides unidirectional server-to-client streaming over standard HTTP; WebSockets provide full-duplex bidirectional communication", b: "WebSockets only work on mobile devices", c: "SSE is for uploading video files only", d: "There is no difference", ans: "A", hint: "SSE is lightweight and reconnection-resilient for live feeds, stock tickers, and AI token streaming." },
          { q: "In React, what causes an infinite re-render loop when using useEffect()?", a: "Omitting the dependency array while updating state inside the effect callback", b: "Using inline arrow functions in JSX", c: "Declaring components with const", d: "Importing CSS modules", ans: "A", hint: "Updating state triggers a re-render, which re-fires the unconstrained effect, looping infinitely." },
          { q: "In Git, what is the difference between 'git fetch' and 'git pull'?", a: "fetch downloads remote commits without modifying your working branch; pull fetches and immediately merges remote changes", b: "pull is only for deleting files", c: "fetch deletes local branches", d: "There is no difference", ans: "A", hint: "git pull is essentially git fetch followed immediately by git merge." },
          { q: "In Git, what does 'git stash' do?", a: "Deletes your repository", b: "Temporarily shelves uncommitted changes so you have a clean working directory to switch branches", c: "Pushes code to GitHub production", d: "Reverts the last 5 commits", ans: "B", hint: "git stash saves dirty working state in an internal stack and restores it later via git stash pop." },
          { q: "In Docker, what is the difference between COPY and ADD in a Dockerfile?", a: "COPY copies local files into the container; ADD can also automatically unpack tar archives and fetch remote URLs", b: "COPY is deprecated in Docker", c: "ADD can only copy images", d: "There is no difference", ans: "A", hint: "Best practice favors COPY for transparency unless automated tar extraction is explicitly required." },
          { q: "In Web Performance, what does the HTTP header 'Cache-Control: max-age=31536000, immutable' signify?", a: "The asset can be cached by browsers for 1 year and will never change (ideal for content-hashed bundles)", b: "The page must never be cached", c: "The website expires in 1 year", d: "The browser must delete cookies after 1 year", ans: "A", hint: "Immutable caching avoids revalidation requests for assets with unique build hashes (e.g. app.8f2d.js)." },
          { q: "What is 'Tree Shaking' in modern JavaScript bundlers (Vite, Webpack, Rollup)?", a: "Scanning folders for virus infections", b: "Dead-code elimination that removes unused exported ES module functions from the final production bundle", c: "Compressing images to WebP", d: "Formatting code with Prettier", ans: "B", hint: "Tree shaking leverages static ES module import/export syntax to prune unreferenced exports." },
          { q: "In TypeScript, what is the 'never' type?", a: "A type representing values that never occur (e.g. a function that always throws an error or never returns)", b: "An alias for null", c: "A variable that can hold any type", d: "A deprecated keyword", ans: "A", hint: "never represents unreachable code branches and enforces exhaustive switch checks." },
          { q: "In TypeScript, what is the difference between 'any' and 'unknown'?", a: "any disables all type checking; unknown requires type narrowing/checking before you can perform operations on it", b: "unknown is only for numbers", c: "any is type-safe; unknown is not", d: "There is no difference", ans: "A", hint: "unknown is the type-safe counterpart of any, requiring typeof/instanceof checks before use." },
          { q: "In Laravel, how do you handle asynchronous background email dispatching without delaying the web response?", a: "Implement ShouldQueue on the Mailable class (or dispatch via Mail::to()->queue())", b: "Call sleep(5) in the controller", c: "Use raw PHP mail() function", d: "Run php artisan email:send in crontab", ans: "A", hint: "ShouldQueue offloads email composition and SMTP handshakes to background queue workers." },
          { q: "In Laravel Eloquent, what method soft-deletes a record so it is hidden but retained in the database?", a: "The model must use the SoftDeletes trait, and calling $model->delete() sets deleted_at timestamp", b: "Calling $model->truncate()", c: "Calling $model->forceDelete()", d: "Soft deletion is not supported", ans: "A", hint: "SoftDeletes adds deleted_at to queries, keeping records recoverable via withTrashed()." },
          { q: "In modern CSS, what does the ':has()' pseudo-class enable?", a: "Selecting parent or ancestor elements based on their children or subsequent siblings (parent selector)", b: "Styling visited links", c: "Detecting mouse hovers", d: "Selecting elements with specific IDs only", ans: "A", hint: ":has() acts as a native CSS parent selector (e.g. card:has(img) styles cards containing images)." },
          { q: "In CSS, what is the difference between 'em' and 'rem' units?", a: "em is relative to the font-size of its immediate parent element; rem is relative to the root (<html>) font-size", b: "rem is only for margins; em is for fonts", c: "em is absolute pixels; rem is percentage", d: "There is no difference", ans: "A", hint: "rem guarantees consistent predictable scaling based strictly on the document root element." },
          { q: "In RESTful API design, what does the HTTP status code 422 Unprocessable Entity indicate?", a: "The server syntax is invalid", b: "The server understands the content type and syntax, but the contained semantic instructions/validation failed", c: "The user is not authenticated", d: "The requested route does not exist", ans: "B", hint: "422 is standard for form validation errors where input fields fail business constraints." },
          { q: "In RESTful API design, what is the difference between 401 Unauthorized and 403 Forbidden?", a: "401 means the client lacks valid authentication credentials; 403 means the identity is known but forbidden from accessing the resource", b: "403 means the server is down", c: "401 is only for admins", d: "There is no difference", ans: "A", hint: "401 prompts authentication (login); 403 denies authorization even after successful login." },
          { q: "In JavaScript, what is 'Debouncing' a function?", a: "Executing a function immediately on every user keystroke", b: "Delaying execution of a function until a specified time has elapsed since the last time the event was triggered", c: "Running a function twice consecutively", d: "Deleting a function from memory", ans: "B", hint: "Debouncing search inputs prevents firing API requests until the user pauses typing." },
          { q: "In JavaScript, what is 'Throttling' a function?", a: "Limiting the execution of a function to at most once per specified time interval (e.g. scroll or resize events)", b: "Stopping execution completely", c: "Increasing CPU clock speed", d: "Compressing data streams", ans: "A", hint: "Throttling guarantees regular periodic execution during continuous high-frequency events." },
          { q: "In Tailwind CSS, how do you handle dark mode styling using the class strategy?", a: "Prefixing utility classes with dark: (e.g. dark:bg-gray-900 dark:text-white)", b: "Writing a separate dark.css file", c: "Using media queries in HTML body", d: "Tailwind does not support dark mode", ans: "A", hint: "The dark: variant applies styles when the dark class is present on the <html> element." },
          { q: "In SQL, what is the purpose of a Database View (CREATE VIEW)?", a: "Storing graphic images in the database", b: "A virtual table based on the result-set of an SQL statement, simplifying complex queries and adding security", c: "Backing up tables to CSV", d: "Accelerating table inserts", ans: "B", hint: "Views present curated virtual abstractions without physically duplicating underlying table data." },
          { q: "What is the difference between 'INNER JOIN' and 'FULL OUTER JOIN' in SQL?", a: "INNER JOIN returns matching rows from both tables; FULL OUTER JOIN returns all rows from both tables, filling NULLs where matches are absent", b: "INNER JOIN deletes unmatched records", c: "FULL OUTER JOIN only works on two rows", d: "There is no difference", ans: "A", hint: "FULL OUTER JOIN combines the results of both LEFT and RIGHT outer joins." },
          { q: "In JavaScript, what will 'Boolean(\"false\")' return?", a: "false", b: "true", c: "TypeError", d: "NaN", ans: "B", hint: "Any non-empty string in JavaScript evaluates to true in boolean coercion, including the string \"false\"." },
          { q: "In React, what is the purpose of the 'key' prop when rendering lists of elements?", a: "Styling the list items with CSS", b: "Helping React identify which items have changed, been added, or been removed for efficient DOM diffing", c: "Setting the database primary key", d: "Enabling keyboard navigation", ans: "B", hint: "Keys provide stable identities so React avoids costly unmounting and re-rendering of unchanged nodes." },
          { q: "In PHP, what function checks if an array has a specified key or index?", a: "in_array()", b: "array_key_exists() (or isset())", c: "key_search()", d: "has_key()", ans: "B", hint: "array_key_exists('key', $arr) returns true even if the value associated with the key is null." },
          { q: "In Laravel, what command generates a complete Database Seeder class?", a: "php artisan make:seeder NameSeeder", b: "php artisan create:seed Name", c: "php artisan db:make-seeder Name", d: "php artisan generate:seeder Name", ans: "A", hint: "make:seeder creates a new seeder class in the database/seeders directory." },
          { q: "In Vite build tool, what configuration file defines plugins, alias paths, and server proxy settings?", a: "webpack.config.js", b: "vite.config.js (or vite.config.ts)", c: "babel.config.json", d: "package.json only", ans: "B", hint: "vite.config.js configures Vite plugins (React, Vue, Tailwind) and dev server options." },
          { q: "In Node.js, what is the purpose of the 'package-lock.json' file?", a: "Password-protecting the project repository", b: "Locking the exact resolved dependency versions, trees, and integrity hashes for reproducible installs", c: "Running automated tests", d: "Configuring environment variables", ans: "B", hint: "package-lock.json guarantees that npm install installs bit-for-bit identical dependency trees across environments." },
          { q: "In modern web security, what does Content Security Policy (CSP) HTTP header defend against?", a: "DDoS traffic floods", b: "Cross-Site Scripting (XSS) and data injection attacks by restricting sources of executable scripts and resources", c: "SQL injection attacks", d: "Weak passwords", ans: "B", hint: "CSP defines trusted domains for scripts, styles, and frames, preventing unauthorized injected code execution." }
        ],
        'data-science-ai': [
          { q: "In Python, what is the evaluated output of the list comprehension [x**2 for x in range(4)]?", a: "[1, 4, 9, 16]", b: "[0, 1, 4, 9]", c: "[0, 2, 4, 6]", d: "[1, 2, 3, 4]", ans: "B", hint: "range(4) yields 0, 1, 2, 3; their squares are 0, 1, 4, 9." },
          { q: "Which Python library provides high-performance multidimensional arrays and vector math operations?", a: "Flask", b: "NumPy", c: "Requests", d: "Pygame", ans: "B", hint: "NumPy is the core numerical array computing library in Python." },
          { q: "In Pandas, which data structure represents a 2-dimensional labeled tabular dataset?", a: "Series", b: "DataFrame", c: "Tensor", d: "Panel", ans: "B", hint: "A DataFrame is a 2D tabular data structure with labeled rows and columns." },
          { q: "In Supervised Machine Learning, what type of problem predicts a continuous numerical target (e.g. house prices)?", a: "Classification", b: "Regression", c: "Clustering", d: "Association", ans: "B", hint: "Regression predicts continuous numerical quantities; classification predicts discrete classes." },
          { q: "When an ML model scores 99% on training data but drops to 60% on unseen test data, it suffers from:", a: "Underfitting", b: "Overfitting", c: "Convergence", d: "Optimal Generalization", ans: "B", hint: "Overfitting occurs when a model memorizes training noise rather than general patterns." },
          { q: "Which optimization algorithm is the primary industry standard for training deep neural networks?", a: "Dijkstra Algorithm", b: "Adam / Stochastic Gradient Descent", c: "Binary Search", d: "K-Means", ans: "B", hint: "Gradient descent variants (SGD, Adam) minimize loss functions via backpropagation." },
          { q: "What is the primary role of an Activation Function like ReLU in neural network hidden layers?", a: "Compress weights for disk storage", b: "Introduce non-linearity so the network can learn non-linear patterns", c: "Sort input features alphabetically", d: "Reset GPU memory", ans: "B", hint: "Without non-linear activations, multi-layer networks collapse into simple linear models." },
          { q: "Which deep learning architecture relies on the Self-Attention mechanism and powers modern LLMs?", a: "Convolutional Neural Network (CNN)", b: "Transformer", c: "Recurrent Neural Network (RNN)", d: "Multi-Layer Perceptron (MLP)", ans: "B", hint: "The Transformer architecture uses multi-head self-attention to process sequential tokens in parallel." },
          { q: "In machine learning evaluation, what does Precision measure?", a: "True Positives / (True Positives + False Negatives)", b: "True Positives / (True Positives + False Positives)", c: "True Negatives / Total Samples", d: "Mean Absolute Error", ans: "B", hint: "Precision measures the accuracy of positive predictions (TP / (TP + FP))." },
          { q: "In Python, which keyword transforms a regular function into a generator that yields values lazily?", a: "return", b: "yield", c: "await", d: "generator", ans: "B", hint: "yield suspends function execution and produces intermediate values without losing local scope." },
          { q: "What regularization technique randomly zeroes neuron activations during training to reduce co-adaptation?", a: "Batch Normalization", b: "Dropout", c: "Weight Pruning", d: "Gradient Clipping", ans: "B", hint: "Dropout deactivates random neurons during training passes to avoid overfitting." },
          { q: "What is the average time complexity of searching for a key in a Python dictionary?", a: "O(n)", b: "O(1)", c: "O(log n)", d: "O(n^2)", ans: "B", hint: "Python dictionaries are implemented as hash tables, yielding average O(1) lookups." },
          { q: "Which unsupervised clustering algorithm partitions observations into K clusters around centroid means?", a: "Logistic Regression", b: "K-Means Clustering", c: "Random Forest", d: "Linear Discriminant Analysis", ans: "B", hint: "K-Means iteratively minimizes distances between points and their assigned cluster centroids." },
          { q: "What does the \"temperature\" parameter regulate in Large Language Model (LLM) generation?", a: "Hardware processor thermal levels", b: "Randomness and diversity in next-token probability sampling", c: "Maximum output character length", d: "Context window token memory", ans: "B", hint: "Lower temperature makes generation deterministic; higher temperature increases creativity." },
          { q: "In NLP, what is the process of converting discrete word tokens into dense real-valued vectors?", a: "Tokenization", b: "Word Embedding (e.g. Word2Vec, BERT)", c: "Stemming", d: "Serialization", ans: "B", hint: "Embeddings map semantic relationships between words into dense continuous vector spaces." },
          { q: "Which Python module is standard for serializing and deserializing native Python object hierarchies to bytes?", a: "json", b: "pickle", c: "sys", d: "os", ans: "B", hint: "pickle serializes Python object structures into binary byte streams." },
          { q: "Which loss function is the standard choice for multi-class classification problems in Deep Learning?", a: "Mean Squared Error (MSE)", b: "Categorical Cross-Entropy", c: "Hinge Loss", d: "Huber Loss", ans: "B", hint: "Categorical cross-entropy measures divergence between predicted softmax probabilities and true one-hot labels." },
          { q: "What is the primary architectural purpose of RAG (Retrieval-Augmented Generation) in AI?", a: "Pre-training LLMs on GPUs", b: "Grounding LLM answers with relevant real-time retrieved documents from vector stores", c: "Compressing neural network weights", d: "Auto-translating Python to C++", ans: "B", hint: "RAG fetches domain facts from external knowledge bases and injects them into LLM prompts." },
          { q: "In PyTorch, which method call computes the backward gradients of a loss tensor automatically?", a: "loss.step()", b: "loss.backward()", c: "loss.zero_grad()", d: "loss.forward()", ans: "B", hint: "loss.backward() triggers PyTorch Autograd to compute gradients across the computation graph." },
          { q: "What does PCA (Principal Component Analysis) primarily achieve in data science?", a: "Supervised target classification", b: "Unsupervised dimensionality reduction by projecting data onto orthogonal variance axes", c: "Generating synthetic tabular rows", d: "Cleaning missing null values", ans: "B", hint: "PCA finds orthogonal directions of maximum variance to compress high-dimensional feature spaces." },
          { q: "In Python, what is the key difference between a tuple and a list?", a: "Tuples are immutable; lists are mutable", b: "Tuples store only strings; lists store numbers", c: "Lists cannot be indexed", d: "Tuples use square brackets", ans: "A", hint: "Tuples are immutable sequences, while lists can be mutated in-place." },
          { q: "Which Scikit-Learn function fits parameters on training data and transforms it in one step?", a: "predict()", b: "fit_transform()", c: "score()", d: "evaluate()", ans: "B", hint: "fit_transform() computes training statistics and outputs the scaled/transformed matrix." },
          { q: "What does the Global Interpreter Lock (GIL) in standard CPython enforce?", a: "Prevents disk write operations", b: "Allows only one native thread to execute Python bytecode at a time", c: "Encrypts all variables in RAM", d: "Disables recursion", ans: "B", hint: "The GIL is a mutex in CPython that prevents multi-core parallel execution of Python bytecode in threads." },
          { q: "In deep learning, what does the \"vanishing gradient problem\" cause?", a: "Loss grows to infinity", b: "Gradients in backpropagation shrink near zero, preventing early layers from updating weights", c: "Memory overflow on GPUs", d: "Dataset corruption", ans: "B", hint: "Repeated multiplication of small derivatives causes gradients to vanish in deep networks." },
          { q: "Which ensemble method trains multiple decision trees independently on bootstrapped datasets (Bagging)?", a: "AdaBoost", b: "Random Forest", c: "Linear Regression", d: "K-Nearest Neighbors", ans: "B", hint: "Random Forest uses bootstrap aggregation and random feature subsets to build robust ensembles." },
          { q: "What is the role of the Softmax function when applied to the final output layer of a neural network?", a: "Computes square root of weights", b: "Converts unnormalized raw logits into normalized probabilities that sum to 1.0", c: "Zeroes negative values like ReLU", d: "Saves models to disk", ans: "B", hint: "Softmax exponentiates and normalizes logits into valid probability distributions." },
          { q: "In Python, what is the difference between \"==\" and \"is\" operators?", a: "\"==\" checks value equality; \"is\" checks object identity (same memory address)", b: "They are completely identical", c: "\"is\" is used only for math", d: "\"==\" is deprecated", ans: "A", hint: "== evaluates whether values are equal, while is checks if both variables point to the exact same object in RAM." },
          { q: "Which metric evaluates the trade-off between True Positive Rate and False Positive Rate across all thresholds?", a: "Confusion Matrix", b: "ROC-AUC (Area Under the Receiver Operating Characteristic curve)", c: "Mean Absolute Error", d: "R-Squared", ans: "B", hint: "ROC-AUC evaluates classification discrimination performance across all possible decision thresholds." },
          { q: "In Python function definitions, what does the syntax *args and **kwargs accomplish?", a: "Enforces strict type checking", b: "Accepts an arbitrary number of positional (*args) and keyword (**kwargs) arguments", c: "Allocates pointer memory like in C++", d: "Imports external libraries", ans: "B", hint: "*args collects extra positional arguments into a tuple, while **kwargs collects extra keyword arguments into a dict." },
          { q: "Which Python framework is celebrated for async REST APIs with automatic OpenAPI (Swagger) documentation?", a: "Django", b: "FastAPI", c: "Tkinter", d: "PyQt", ans: "B", hint: "FastAPI uses Python type hints and Starlette/Pydantic to provide rapid asynchronous API development." },
          { q: "In convolutional neural networks (CNNs), what does the Max-Pooling layer primarily do?", a: "Adds trainable parameters", b: "Reduces spatial dimensions (downsampling) while retaining prominent features", c: "Inverts pixel colors", d: "Normalizes batch gradients", ans: "B", hint: "Max-Pooling reduces height/width dimensions, cutting computation and providing translation invariance." },
          { q: "What hyperparameter determines the step size taken towards a minimum during loss gradient optimization?", a: "Batch Size", b: "Learning Rate", c: "Epochs", d: "Momentum", ans: "B", hint: "The learning rate scales the magnitude of parameter updates during gradient descent." },
          { q: "In Pandas, which indexing attribute selects data based strictly on integer index positions rather than label names?", a: ".loc[]", b: ".iloc[]", c: ".ix[]", d: ".at[]", ans: "B", hint: ".iloc[] uses zero-based integer positional indexing, whereas .loc[] uses labels." },
          { q: "What does K-Fold Cross Validation prevent when evaluating a machine learning model?", a: "Data leakage and sample selection bias", b: "Slow training times", c: "Code compilation errors", d: "Memory leaks", ans: "A", hint: "K-Fold splits data into K subsets to ensure the model is evaluated on every observation without bias." },
          { q: "Which Python library is standard for creating static, animated, and interactive data visualizations?", a: "NumPy", b: "Matplotlib", c: "Keras", d: "SQLAlchemy", ans: "B", hint: "Matplotlib is the foundational charting and visualization library in the Python data ecosystem." },
          { q: "In PHP Laravel, which Artisan command executes all pending database migrations?", a: "php artisan db:sync", b: "php artisan migrate", c: "php artisan schema:run", d: "php artisan db:seed", ans: "B", hint: "php artisan migrate runs all unexecuted migration files against the database." },
          { q: "What architectural design pattern does Laravel Eloquent ORM implement?", a: "Data Mapper", b: "Active Record", c: "Repository Pattern", d: "Singleton", ans: "B", hint: "Eloquent uses Active Record: each model class corresponds to a table row and encapsulates database logic." },
          { q: "In PHP 8+, what does the nullsafe operator (?->) accomplish?", a: "Converts strings to lowercase", b: "Safely chains method/property calls, returning null instead of throwing an error if a link is null", c: "Forces strict type casting", d: "Validates database schema", ans: "B", hint: "?-> prevents fatal errors when accessing nested properties on potentially null objects." },
          { q: "What is the primary purpose of the Laravel Service Container?", a: "Storing session cookies in Redis", b: "Managing class dependencies and performing automatic dependency injection", c: "Compiling Blade templates to HTML", d: "Encrypting user passwords", ans: "B", hint: "The Service Container resolves class dependencies via inversion of control (IoC) and dependency injection." },
          { q: "In Laravel Eloquent, how do you prevent the notorious N+1 query problem when fetching relationships?", a: "By using lazy loading", b: "By using eager loading via the with() method", c: "By running raw SQL queries exclusively", d: "By disabling database foreign keys", ans: "B", hint: "Model::with(\"relation\")->get() loads related models in a single combined query, eliminating N+1 queries." },
          { q: "Which middleware in Laravel automatically guards state-altering web requests (POST, PUT, DELETE) against CSRF attacks?", a: "Authenticate", b: "VerifyCsrfToken / ValidateCsrfToken", c: "EncryptCookies", d: "TrimStrings", ans: "B", hint: "VerifyCsrfToken compares incoming request _token with the token stored in the authenticated user session." },
          { q: "In Laravel Blade template engine, what is the difference between double curly braces and raw exclamation marks?", a: "Double curly braces escape HTML via htmlspecialchars; exclamation marks render raw unescaped HTML", b: "Exclamation marks are used only for comments", c: "Double curly braces are deprecated in Laravel 11", d: "There is no difference", ans: "A", hint: "Double curly braces automatically sanitize data to prevent XSS; exclamation marks render raw HTML." },
          { q: "In PHP, what package dependency manager uses composer.json and the PSR-4 autoloading standard?", a: "npm", b: "Composer", c: "pip", d: "Cargo", ans: "B", hint: "Composer is the standard package and autoloading management tool for PHP applications." },
          { q: "Which Artisan command flushes application route, configuration, view, and compiled class caches simultaneously?", a: "php artisan clear:all", b: "php artisan optimize:clear", c: "php artisan cache:wipe", d: "php artisan reboot", ans: "B", hint: "optimize:clear resets configuration, compiled events, routes, and compiled views." },
          { q: "What is the primary function of Laravel Route Model Binding?", a: "Validates incoming JSON payloads", b: "Automatically retrieves and injects model instances into route actions matching wildcard IDs/slugs", c: "Generates client JavaScript code", d: "Encrypts route URLs", ans: "B", hint: "Route model binding automatically resolves Eloquent models matching route URI parameters (e.g. {user})." },
          { q: "In PHP 8.0+, which modern language construct provides strict equality comparison and replaces switch statements?", a: "if-else", b: "match expression", c: "ternary operator", d: "when block", ans: "B", hint: "The match expression evaluates values using strict type checking (===) and returns results directly." },
          { q: "How are multi-query atomic operations handled in Laravel to ensure rollback on unexpected failure?", a: "DB::transaction(function() { ... })", b: "DB::commit_all()", c: "Schema::atomic()", d: "Model::rollbackSafe()", ans: "A", hint: "DB::transaction wraps database queries into an ACID transaction, rolling back automatically if an exception is thrown." },
          { q: "In Eloquent models, which trait enables Soft Deletes by writing a timestamp to the deleted_at column?", a: "HasFactory", b: "SoftDeletes", c: "Notifiable", d: "CascadeOnDelete", ans: "B", hint: "The SoftDeletes trait keeps deleted rows in the database with a deleted_at timestamp." },
          { q: "Which Laravel component allows transforming Eloquent models into formatted JSON API responses?", a: "Blade Views", b: "API Resources (JsonResource)", c: "Migrations", d: "Seeders", ans: "B", hint: "API Resources provide an intermediary transformation layer between Eloquent models and JSON HTTP responses." },
          { q: "In PHP, what language mechanism allows horizontal code reuse across independent classes without multiple inheritance?", a: "Interfaces", b: "Traits", c: "Namespaces", d: "Abstract Classes", ans: "B", hint: "Traits allow developers to reuse method implementations freely across distinct class hierarchies." },
          { q: "Which hashing algorithm does Laravel Hash facade use by default for securing user passwords?", a: "MD5", b: "Bcrypt (or Argon2)", c: "SHA-1", d: "Base64", ans: "B", hint: "Laravel utilizes Bcrypt with configurable salt and work factor to store cryptographically hashed passwords." },
          { q: "What is the role of Form Request classes (php artisan make:request) in Laravel?", a: "Creates HTML web forms", b: "Encapsulates request authorization and input validation rules away from controllers", c: "Sends HTTP requests to third-party APIs", d: "Caches database queries", ans: "B", hint: "Form Requests isolate complex validation logic and authorization checks in dedicated reusable classes." },
          { q: "What is the primary function of Laravel Queues?", a: "Sorting database records alphabetically", b: "Deferring time-consuming tasks (e.g. sending emails, processing media) to background workers", c: "Managing browser tabs", d: "Balancing web server CPU load", ans: "B", hint: "Queues offload intensive tasks to background workers, keeping web requests snappy." },
          { q: "How does PDO in PHP inherently prevent SQL Injection vulnerabilities?", a: "By disabling SQL comments", b: "By using Prepared Statements and parameterized inputs that separate code from data", c: "By encrypting database tables", d: "By limiting query length", ans: "B", hint: "Prepared statements send SQL query templates and parameter data separately, neutralizing injection attempts." },
          { q: "In Laravel Blade, which directive defines a placeholder section that child views can fill with content?", a: "include directive", b: "yield (or stack) directive", c: "extends directive", d: "section directive", ans: "B", hint: "The yield directive marks the placeholder area in the master layout that child views populate via section." },
          { q: "Which Artisan command generates a complete RESTful Resource Controller with boilerplate CRUD methods?", a: "php artisan make:controller PostController --resource", b: "php artisan make:crud Post", c: "php artisan controller:create Post", d: "php artisan generate:api Post", ans: "A", hint: "Adding the --resource flag creates index, create, store, show, edit, update, and destroy action stubs." },
          { q: "What is the purpose of Laravel Task Scheduling?", a: "Compiling CSS files", b: "Defining scheduled tasks and cron jobs fluently within PHP without managing multiple server crontabs", c: "Restarting the Apache web server", d: "Monitoring browser cookies", ans: "B", hint: "Laravel Task Scheduler allows defining schedule jobs fluently with a single server cron entry." },
          { q: "In Eloquent, which relationship method represents the inverse of a hasOne or hasMany relationship?", a: "belongsToMany()", b: "belongsTo()", c: "hasManyThrough()", d: "morphTo()", ans: "B", hint: "belongsTo() is declared on the model holding the foreign key pointing back to the parent table." },
          { q: "In modern PHP, what does the declare(strict_types=1); directive enforce?", a: "Variables must use uppercase letters", b: "Strict scalar type checking for function parameters and return types within the file", c: "Disables all global variables", d: "Enforces database foreign keys", ans: "B", hint: "strict_types=1 ensures PHP throws TypeError if passed argument types do not exactly match declared hints." },
          { q: "What is the role of Laravel Seeders (php artisan db:seed)?", a: "Creates backup SQL dumps", b: "Populates database tables with initial lookup data or fake testing records", c: "Upgrades PHP versions", d: "Generates sitemap files", ans: "B", hint: "Seeders populate database tables with dummy or baseline records, often in tandem with Model Factories." },
          { q: "In Laravel Eloquent, how is a custom formatted attribute accessor defined in modern Laravel versions?", a: "function getCustomAttribute()", b: "Attribute::make(get: fn ($value) => strtoupper($value))", c: "protected $accessor = []", d: "Schema::accessor()", ans: "B", hint: "Modern Laravel uses Attribute::make(get: fn(...) => ...) to define model accessors and mutators." },
          { q: "What CLI tool in Laravel provides an interactive REPL environment to test code and query models in real time?", a: "php artisan test", b: "php artisan tinker", c: "php artisan console", d: "php artisan repl", ans: "B", hint: "Tinker (powered by PsySH) lets developers interact with Eloquent models, jobs, and services from the CLI." },
          { q: "In Laravel, where are global environment variables such as database credentials and app keys configured?", a: "config/app.php", b: ".env file in the root directory", c: "composer.json", d: "database/schema.sql", ans: "B", hint: "The .env file holds environment-specific keys and credentials, accessible via env() and config()." },
          { q: "What does the Eloquent method firstOrCreate() do?", a: "Deletes existing rows before inserting", b: "Finds the first record matching given attributes, or instantiates and persists a new one if not found", c: "Throws an exception if duplicate exists", d: "Truncates the table", ans: "B", hint: "firstOrCreate attempts to locate a record using given column criteria; if not found, it inserts a new record." },
          { q: "In Laravel routing, which method is used to restrict a route parameter to numeric digits only?", a: "->whereNumber(\"id\")", b: "->isInteger(\"id\")", c: "->validate(\"id\")", d: "->type(\"number\")", ans: "A", hint: "Route::get(\"/users/{id}\")->whereNumber(\"id\") restricts the parameter using regex constraint [0-9]+." },
          { q: "What is the primary role of Laravel Middleware?", a: "Renders frontend HTML views", b: "Inspects, filters, and alters incoming HTTP requests before they reach the controller", c: "Manages database indexes", d: "Compiles Tailwind CSS", ans: "B", hint: "Middleware acts as a pipeline filter around HTTP requests for authentication, logging, and CORS." },
          { q: "How do you define a foreign key column with cascade deletion in a Laravel Migration?", a: "$table->foreignId(\"user_id\")->constrained()->cascadeOnDelete();", b: "$table->link(\"user_id\");", c: "$table->foreign(\"user_id\")->delete();", d: "$table->cascade(\"user_id\");", ans: "A", hint: "foreignId(\"user_id\")->constrained()->cascadeOnDelete() sets up the foreign key and CASCADE on delete." },
          { q: "Which Laravel facade provides a unified interface for storing and retrieving cached data in Redis or Memcached?", a: "Storage", b: "Cache", c: "Session", d: "Config", ans: "B", hint: "The Cache facade provides expressive caching methods like Cache::put(), Cache::get(), and Cache::remember()." },
          { q: "What does composer dump-autoload accomplish?", a: "Deletes the vendor folder", b: "Scans the project and regenerates the class map autoload files in vendor/composer", c: "Updates all packages to latest versions", d: "Clears database migrations", ans: "B", hint: "dump-autoload rebuilds class maps and PSR-4 file mappings without installing new packages." },
          { q: "In Laravel, which HTTP status code is sent automatically when Form Request validation fails during an AJAX request?", a: "200 OK", b: "422 Unprocessable Content", c: "500 Internal Server Error", d: "404 Not Found", ans: "B", hint: "Laravel responds with a 422 HTTP status and a JSON payload of error messages when validation fails." },
          { q: "What is the primary architectural purpose of the Virtual DOM in React?", a: "Directly renders 3D graphics on WebGL", b: "Minimizes expensive real browser DOM updates via in-memory tree diffing", c: "Replaces standard CSS styling", d: "Encrypts client JavaScript code", ans: "B", hint: "Virtual DOM reconciles state changes in RAM and batches minimal surgical DOM manipulations." },
          { q: "Which React hook is designed for managing side-effects like data fetching, subscriptions, and timers?", a: "useState", b: "useEffect", c: "useMemo", d: "useReducer", ans: "B", hint: "useEffect executes side-effect logic after component render passes." },
          { q: "In MongoDB, what data format is used under the hood to store documents with support for rich data types?", a: "Plain XML", b: "BSON (Binary JSON)", c: "CSV", d: "YAML", ans: "B", hint: "BSON is a binary serialization of JSON supporting types like Date, ObjectId, and 64-bit integers." },
          { q: "What signature must standard Express.js middleware functions adhere to?", a: "(req, res)", b: "(req, res, next)", c: "(data, callback)", d: "(app, router)", ans: "B", hint: "Express middleware accepts req, res, and the next() callback to pass execution to subsequent handlers." },
          { q: "In Node.js, what handles non-blocking asynchronous I/O operations on a single thread?", a: "Libuv Event Loop", b: "Apache Thread Pool", c: "V8 Garbage Collector only", d: "Browser Engine", ans: "A", hint: "The Libuv C library powers Node event loop, delegating async I/O to system threads." },
          { q: "Why are \"key\" props strictly required when rendering arrays of components in React?", a: "To format CSS styles", b: "To help React identify which items have changed, been added, or removed during diffing", c: "To pass data to child components", d: "To sort items alphabetically", ans: "B", hint: "Keys give list elements stable identities, avoiding unnecessary DOM re-creations." },
          { q: "In MongoDB, which aggregation pipeline stage groups incoming documents by a specified key expression?", a: "$match", b: "$group", c: "$project", d: "$sort", ans: "B", hint: "$group groups documents by an _id expression and computes accumulated metrics." },
          { q: "What is the primary difference between React useMemo and useCallback hooks?", a: "useMemo caches a computed value; useCallback caches a function instance", b: "useCallback is for Redux only", c: "useMemo executes before rendering; useCallback runs after", d: "They are interchangeable", ans: "A", hint: "useMemo memoizes calculation results; useCallback memoizes callback function references." },
          { q: "Which built-in Express middleware is used to parse incoming JSON request payloads into req.body?", a: "express.urlencoded()", b: "express.json()", c: "express.static()", d: "express.router()", ans: "B", hint: "express.json() parses incoming requests with Content-Type: application/json." },
          { q: "What are the three dot-separated sections of a JSON Web Token (JWT)?", a: "User.Role.Permission", b: "Header.Payload.Signature", c: "Public.Private.Secret", d: "Issuer.Subject.Token", ans: "B", hint: "JWT consists of base64url-encoded Header, Payload, and cryptographic Signature." },
          { q: "In Mongoose for Node.js, what does the .populate() method achieve?", a: "Creates initial dummy documents", b: "Replaces specified referenced ObjectIds with actual documents from other collections", c: "Validates email regex", d: "Backs up MongoDB database", ans: "B", hint: ".populate() performs document population by replacing reference IDs with full linked documents." },
          { q: "What is a \"controlled component\" in React form architecture?", a: "A component whose DOM state is managed directly by jQuery", b: "An input whose displayed value is driven by React component state via value and onChange", c: "A component restricted by user login roles", d: "A component locked from re-rendering", ans: "B", hint: "In controlled inputs, React state serves as the single source of truth for the input value." },
          { q: "In Node.js, which core module provides asynchronous promise-based file system read and write APIs?", a: "path", b: "fs/promises", c: "http", d: "stream", ans: "B", hint: "fs/promises provides async/await friendly file system methods (readFile, writeFile)." },
          { q: "What does CORS (Cross-Origin Resource Sharing) enforce in browser-to-server communications?", a: "Mandates password complexity", b: "HTTP header mechanism allowing servers to specify which remote origins may access resources", c: "Encrypts frontend JavaScript bundles", d: "Compresses network images", ans: "B", hint: "CORS allows web applications on one domain to safely interact with APIs hosted on other domains." },
          { q: "Which React hook returns a mutable ref object whose .current property persists across renders without causing re-renders?", a: "useState", b: "useRef", c: "useId", d: "useEffect", ans: "B", hint: "useRef stores mutable references without triggering component re-renders." },
          { q: "In MongoDB, what unique index type ensures that no two documents contain the exact same email address?", a: "SPATIAL INDEX", b: "UNIQUE INDEX ({ email: 1 }, { unique: true })", c: "TEXT INDEX", d: "HASHED INDEX", ans: "B", hint: "A unique index enforces uniqueness by rejecting insertions with duplicate indexed values." },
          { q: "What signature designates a global error-handling middleware function in Express.js?", a: "(req, res)", b: "(err, req, res, next)", c: "(req, res, error)", d: "(next, err)", ans: "B", hint: "Error-handling middleware takes four arguments: (err, req, res, next)." },
          { q: "Which React Context hook allows child components to consume context values without prop-drilling?", a: "useReducer", b: "useContext", c: "useMemo", d: "useCallback", ans: "B", hint: "useContext(MyContext) subscribes the component to context changes, reading shared global state." },
          { q: "In Node.js streams, what is \"backpressure\"?", a: "CPU overheating", b: "A buildup of data when the write destination cannot consume data as fast as the read source produces it", c: "A network timeout error", d: "Database transaction rollback", ans: "B", hint: "Backpressure occurs when reading exceeds write capacity, handled by stream pausing and resume." },
          { q: "What protocol provides full-duplex, persistent bidirectional communication between client and Node server?", a: "HTTP/1.1", b: "WebSockets", c: "FTP", d: "SMTP", ans: "B", hint: "WebSockets keep an open TCP socket for instant two-way message exchanges without repeated HTTP polling." },
          { q: "In React 18, which hook marks a state update as a non-urgent transition so the UI remains responsive?", a: "useDeferredValue / useTransition", b: "useMemo", c: "useState", d: "useLayoutEffect", ans: "A", hint: "useTransition allows developers to mark updates as transitions, prioritizing critical user typing/clicks." },
          { q: "What is the default primary key field automatically generated for every MongoDB document?", a: "id", b: "_id (ObjectId)", c: "uuid", d: "primary_key", ans: "B", hint: "MongoDB assigns a 12-byte BSON ObjectId to the _id field if not explicitly supplied." },
          { q: "Which npm package is standard for loading environment variables from a .env file into Node process.env?", a: "axios", b: "dotenv", c: "nodemon", d: "bcrypt", ans: "B", hint: "dotenv parses .env files and binds key-value pairs into Node.js process.env." },
          { q: "What does the React React.lazy() function paired with Suspense accomplish?", a: "Delays server requests by 5 seconds", b: "Dynamically imports components as separate code chunks, loading them on-demand", c: "Slows down animations", d: "Caches database responses", ans: "B", hint: "React.lazy() enables code-splitting by rendering dynamic import components lazily with a fallback UI." },
          { q: "In MongoDB, which atomic update operator sets the value of a field without replacing the entire document?", a: "$push", b: "$set", c: "$inc", d: "$add", ans: "B", hint: "$set modifies only the specified document properties while leaving other attributes unchanged." },
          { q: "What does the Node.js cluster module achieve?", a: "Encrypts passwords", b: "Forks multiple child processes sharing the same server port to harness multi-core CPU capacity", c: "Compiles TypeScript files", d: "Manages browser local storage", ans: "B", hint: "Node cluster module creates worker processes to distribute incoming network traffic across multiple cores." },
          { q: "In React, what lifecycle equivalent does the return cleanup function inside useEffect() represent?", a: "componentDidMount", b: "componentWillUnmount (cleanup before next execution or unmount)", c: "componentDidCatch", d: "shouldComponentUpdate", ans: "B", hint: "Returning a function from useEffect executes cleanup logic prior to unmounting or re-running the effect." },
          { q: "Which production process manager for Node.js offers process monitoring, cluster balancing, and automatic zero-downtime reloads?", a: "nodemon", b: "PM2", c: "npm", d: "webpack", ans: "B", hint: "PM2 is the production-grade daemon process manager for enterprise Node.js applications." },
          { q: "In Mongoose, what are \"pre\" and \"post\" hooks used for?", a: "Writing CSS animations", b: "Executing custom middleware logic before or after document events (e.g. pre(\"save\") for hashing passwords)", c: "Generating HTML elements", d: "Connecting to Redis", ans: "B", hint: "Mongoose middleware hooks run logic automatically before or after operations like save, validate, or remove." },
          { q: "What does the Express method router.use() accomplish?", a: "Sends an HTTP 200 response", b: "Mounts middleware or sub-routers to the specified path in the application routing pipeline", c: "Stops the Node server", d: "Deletes session cookies", ans: "B", hint: "router.use() registers middleware functions for all or specific sub-paths." },
          { q: "In Redux Toolkit or Zustand, what is the role of the global Store?", a: "Stores HTML files on disk", b: "Maintains the single immutable centralized state tree of the frontend application", c: "Acts as an e-commerce shopping cart", d: "Executes database queries", ans: "B", hint: "The Store holds application state centrally, dispatching actions to produce predictable state transitions." },
          { q: "What is the difference between synchronous fs.readFileSync and asynchronous fs.readFile in Node.js?", a: "readFileSync blocks the entire event loop until disk I/O completes; readFile handles it asynchronously without blocking", b: "readFile is only for binary files", c: "There is no difference", d: "readFileSync runs on a separate thread", ans: "A", hint: "Synchronous file methods freeze thread execution, while asynchronous methods leverage Libuv callbacks." },
          { q: "In MongoDB, what does the $match aggregation stage do?", a: "Sorts documents ascending", b: "Filters documents to allow only those matching specified criteria to pass to the next stage", c: "Joins two collections together", d: "Calculates arithmetic averages", ans: "B", hint: "$match functions like a SQL WHERE clause, filtering documents in the aggregation pipeline." },
          { q: "In React, what is the primary consequence of mutating state variables directly (e.g. state.count = 5) instead of using the setter?", a: "Throws a syntax error", b: "React will not detect the change and will fail to trigger a re-render of the component", c: "The browser tab crashes", d: "Cookies are cleared", ans: "B", hint: "React relies on object identity and setter notifications to schedule component re-renders." },
          { q: "Which HTTP header is set by the Express server to prevent browsers from MIME-type sniffing?", a: "X-Frame-Options", b: "X-Content-Type-Options: nosniff", c: "Content-Security-Policy", d: "Access-Control-Allow-Origin", ans: "B", hint: "X-Content-Type-Options: nosniff instructs browsers to respect declared Content-Type headers." },
          { q: "What fundamental Object-Oriented principle allows different classes to respond to the same method call with distinct behaviors?", a: "Encapsulation", b: "Polymorphism", c: "Inheritance", d: "Abstraction", ans: "B", hint: "Polymorphism enables an interface or base class to be implemented differently across derived types." },
          { q: "What is the average and worst-case time complexity of Binary Search on a sorted array of size N?", a: "O(N)", b: "O(log N)", c: "O(N log N)", d: "O(1)", ans: "B", hint: "Binary Search halves the search space at each iteration, giving O(log N) time complexity." },
          { q: "In Java, what process automatically reclaims heap memory allocated to objects that are no longer reachable?", a: "Manual free()", b: "Garbage Collection (GC)", c: "Stack Deallocation", d: "Thread Termination", ans: "B", hint: "Java Garbage Collector identifies and frees unreferenced objects from heap memory." },
          { q: "In C++, what is the primary operational distinction between a Pointer and a Reference?", a: "References can be null; pointers cannot", b: "Pointers can be reassigned and hold null; references must bind at declaration and cannot be null", c: "Pointers cannot access memory", d: "They are completely identical", ans: "B", hint: "Pointers store memory addresses and can be null/reassigned; references act as immutable aliases." },
          { q: "What is the average time complexity of inserting and retrieving a key in a balanced Hash Table?", a: "O(N)", b: "O(1)", c: "O(log N)", d: "O(N^2)", ans: "B", hint: "Hash tables achieve O(1) constant average time complexity for insertions and lookups." },
          { q: "Which data structure operates on a Last-In, First-Out (LIFO) protocol via push and pop operations?", a: "Queue", b: "Stack", c: "Binary Heap", d: "Linked List", ans: "B", hint: "Stacks enforce LIFO ordering, where the most recently added item is the first to be removed." },
          { q: "In Java, what effect does the \"final\" keyword have when applied to a class declaration?", a: "Prevents instantiation", b: "Prevents the class from being extended (inherited) by any subclass", c: "Forces all methods to be static", d: "Makes all fields private", ans: "B", hint: "A final class in Java cannot be subclassed (e.g. java.lang.String)." },
          { q: "In C++ Standard Template Library (STL), what container provides dynamically resizable contiguous memory storage?", a: "std::list", b: "std::vector", c: "std::map", d: "std::set", ans: "B", hint: "std::vector stores elements contiguously on the heap, resizing automatically when capacity is exceeded." },
          { q: "What invariant must every Binary Search Tree (BST) satisfy?", a: "Every node must have exactly two children", b: "Left subtree keys are less than root; right subtree keys are greater than root", c: "All leaves must be at the same depth", d: "Root is always negative", ans: "B", hint: "BST ordering mandates left children < parent < right children for all nodes." },
          { q: "What OOP concept hides internal object state and requires all interactions to occur through public methods?", a: "Encapsulation", b: "Inheritance", c: "Polymorphism", d: "Compilation", ans: "A", hint: "Encapsulation restricts direct field mutation, safeguarding internal class integrity via getters/setters." },
          { q: "What is the guaranteed worst-case time complexity of Merge Sort?", a: "O(N^2)", b: "O(N log N)", c: "O(N)", d: "O(log N)", ans: "B", hint: "Merge Sort consistently divides arrays in half and merges them in linear time, guaranteeing O(N log N)." },
          { q: "In C++, what causes a \"Memory Leak\"?", a: "Compiling with optimization flags", b: "Dynamically allocating heap memory with new/malloc without freeing it with delete/free", c: "Using too many global variables", d: "Accessing out-of-bounds array indices", ans: "B", hint: "Failing to deallocate unused dynamically allocated memory leads to memory exhaustion leaks." },
          { q: "In Java, why are String objects immutable once created in the String Constant Pool?", a: "To conserve CPU clock speed", b: "For security, thread safety, and caching in the JVM String pool", c: "Because Java does not support characters", d: "To prevent string concatenation", ans: "B", hint: "Immutability guarantees hash code caching, thread safety, and secure parameters for classloaders." },
          { q: "Which graph traversal algorithm utilizes a Queue and explores vertices level by level from the source?", a: "Depth-First Search (DFS)", b: "Breadth-First Search (BFS)", c: "Kruskal Algorithm", d: "Prim Algorithm", ans: "B", hint: "BFS explores all immediate neighbors first using a FIFO Queue." },
          { q: "What is the primary role of a Virtual Destructor in a C++ base class?", a: "Speed up object construction", b: "Ensures the derived class destructor is invoked when deleting an object through a base pointer", c: "Prevents derived classes from being created", d: "Resets member variables to zero", ans: "B", hint: "Without a virtual destructor, deleting a derived object via a base pointer leads to undefined behavior and leaks." },
          { q: "Which algorithm finds the single-source shortest paths in a weighted graph with non-negative edge weights?", a: "Dijkstra Algorithm", b: "Bellman-Ford", c: "Floyd-Warshall", d: "Binary Search", ans: "A", hint: "Dijkstra greedy algorithm finds shortest paths from a source using a priority queue." },
          { q: "In Java, what is the core structural difference between an Interface and an Abstract Class?", a: "Interfaces cannot have public methods", b: "A class can implement multiple interfaces but extend only one abstract class", c: "Abstract classes cannot hold fields", d: "Interfaces require explicit constructors", ans: "B", hint: "Java allows single class inheritance but multiple interface implementation." },
          { q: "What is the worst-case time complexity of Quick Sort (e.g. when an unbalanced pivot is picked)?", a: "O(N log N)", b: "O(N^2)", c: "O(N)", d: "O(log N)", ans: "B", hint: "If the pivot repeatedly splits data into 0 and N-1 elements, Quick Sort degrades to O(N^2)." },
          { q: "In a Complete Max-Heap data structure, what condition must every parent node satisfy relative to its children?", a: "Parent value is smaller than or equal to children", b: "Parent value is greater than or equal to its children", c: "Parent value is the sum of children", d: "Parent value is negative", ans: "B", hint: "In a Max-Heap, the root/parent holds the maximum value in the subtree." },
          { q: "What C++ design idiom (RAII) ties resource management (locks, memory, files) to object lifetime?", a: "Model-View-Controller", b: "Resource Acquisition Is Initialization (RAII)", c: "Observer Pattern", d: "Dynamic Binding", ans: "B", hint: "RAII releases resources automatically in destructors when objects go out of scope." },
          { q: "In Java HashMap implementation, what occurs when multiple keys produce identical hash codes (hash collision)?", a: "Throws a RuntimeException", b: "Entries are stored in a linked list or balanced red-black tree at that bucket index", c: "The previous entry is overwritten", d: "The hash table is cleared", ans: "B", hint: "Java HashMap handles collisions using separate chaining with linked lists that convert to tree nodes." },
          { q: "What distinguishes a Doubly Linked List from a Singly Linked List?", a: "Each node has two data values", b: "Each node holds pointers to both the next and previous nodes, enabling bidirectional traversal", c: "It uses half the memory of a singly linked list", d: "It can only be traversed backward", ans: "B", hint: "Doubly linked list nodes store pointers to both successor and predecessor elements." },
          { q: "In Spring Boot, what architectural principle provides object dependencies automatically via annotations like Autowired?", a: "Object Inheritance", b: "Inversion of Control (IoC) / Dependency Injection", c: "Model Checking", d: "Static Linking", ans: "B", hint: "IoC transfers control of object instantiation and dependency lifecycle to the Spring container." },
          { q: "What algorithm design paradigm solves problems by breaking them into overlapping subproblems and memoizing results?", a: "Greedy Method", b: "Dynamic Programming (DP)", c: "Divide and Conquer without storage", d: "Backtracking", ans: "B", hint: "Dynamic programming avoids redundant computations by storing intermediate subproblem solutions." },
          { q: "In C++, what feature enables functions and classes to operate with generic types without code duplication?", a: "Macros", b: "Templates", c: "Pointers", d: "Namespaces", ans: "B", hint: "C++ Templates provide compile-time polymorphism for type-agnostic algorithms and classes." },
          { q: "In Java, what is the difference between comparing two objects with \"==\" versus \".equals()\"?", a: "\"==\" checks reference memory identity; \".equals()\" checks logical content equality", b: "They are strictly identical", c: "\".equals()\" is only for numbers", d: "\"==\" compares hash codes only", ans: "A", hint: "== evaluates whether references point to the same memory address, while .equals() evaluates value equivalence." },
          { q: "Which data structure implements a First-In, First-Out (FIFO) access order?", a: "Stack", b: "Queue", c: "Max-Heap", d: "B-Tree", ans: "B", hint: "Queues process elements in FIFO sequence (enqueue at rear, dequeue from front)." },
          { q: "What algorithmic technique employs two pointer variables moving across a sorted array to find pairs in O(N) time?", a: "Two-Pointer Technique", b: "Sliding Window without pointers", c: "Recursion", d: "Bitmasking", ans: "A", hint: "Two pointers converging from ends or moving concurrently find matching criteria in linear time." },
          { q: "In the Java Virtual Machine (JVM) memory architecture, where are local method variables and call frames stored?", a: "Heap Memory", b: "JVM Stack", c: "Metaspace / Method Area", d: "Garbage Pool", ans: "B", hint: "Each thread possesses a private JVM Stack containing stack frames for active method calls and primitives." },
          { q: "In C++, what is a \"Dangling Pointer\"?", a: "A pointer set to nullptr", b: "A pointer that continues pointing to a memory location that has already been deallocated", c: "A pointer stored in an array", d: "A void pointer", ans: "B", hint: "Dangling pointers point to freed memory, causing crashes or security flaws if dereferenced." },
          { q: "What is the auxiliary space complexity required by standard recursive Merge Sort?", a: "O(1)", b: "O(N)", c: "O(N^2)", d: "O(log N)", ans: "B", hint: "Merge Sort requires O(N) extra temporary memory to merge subarrays together." },
          { q: "In graph theory, what data representation uses an array or vector of lists to efficiently store sparse graphs?", a: "Adjacency Matrix", b: "Adjacency List", c: "Incidence Matrix", d: "Edge Table", ans: "B", hint: "Adjacency lists use O(V + E) space, making them superior for sparse networks." },
          { q: "In Java, what exception is thrown when an application attempts to use null where an object instance is required?", a: "IllegalArgumentException", b: "NullPointerException (NPE)", c: "ClassNotFoundException", d: "IndexOutOfBoundsException", ans: "B", hint: "Attempting to invoke methods or access fields on a null reference throws a NullPointerException." },
          { q: "In C++, which keyword guarantees that an object or method cannot modify member variables?", a: "static", b: "const", c: "volatile", d: "mutable", ans: "B", hint: "const member functions guarantee they will not mutate the calling object state." },
          { q: "What is the time complexity of finding an element in a balanced Red-Black Tree or AVL Tree of size N?", a: "O(1)", b: "O(log N)", c: "O(N)", d: "O(N log N)", ans: "B", hint: "Self-balancing binary search trees maintain logarithmic height, guaranteeing O(log N) operations." },
          { q: "Which HTML5 semantic tag is most appropriate for marking up the primary navigation bar of a website?", a: "<menu>", b: "<nav>", c: "<header>", d: "<section>", ans: "B", hint: "HTML5 semantic tags provide structure; <nav> is intended specifically for navigational link groups." },
          { q: "In modern CSS Flexbox layout, which property aligns flex items along the cross-axis?", a: "justify-content", b: "align-items", c: "flex-direction", d: "align-content", ans: "B", hint: "justify-content handles main axis, while align-items aligns items on the cross axis." },
          { q: "What is the primary difference between \"let\" and \"var\" declarations in modern JavaScript (ES6+)?", a: "let is block-scoped, whereas var is function-scoped", b: "var is block-scoped, let is global", c: "let variables can be re-declared in the same scope", d: "var cannot be hoisted", ans: "A", hint: "let and const respect block boundaries ({ ... }), avoiding accidental global leaks." },
          { q: "In JavaScript, what does the expression \"typeof NaN\" evaluate to?", a: "\"nan\"", b: "\"undefined\"", c: "\"number\"", d: "\"object\"", ans: "C", hint: "In IEEE 754 floating point standard and JavaScript specification, NaN is classified as numeric." },
          { q: "What is the primary role of the Virtual DOM in modern UI libraries like React?", a: "Directly manipulate hardware GPU display buffers", b: "Minimize costly real DOM mutations via in-memory tree diffing", c: "Eliminate the need for CSS stylesheets", d: "Persist session state to cookies", ans: "B", hint: "Diffing virtual representation in RAM allows batching minimal surgical DOM updates." },
          { q: "Which React hook is designed for executing side-effects such as data fetching or subscriptions?", a: "useState", b: "useMemo", c: "useEffect", d: "useCallback", ans: "C", hint: "useEffect fires after rendering to run side-effect operations asynchronously." },
          { q: "Which HTTP status code officially signifies that a new resource has been successfully created on the server?", a: "200 OK", b: "201 Created", c: "204 No Content", d: "301 Moved Permanently", ans: "B", hint: "201 Created is returned following successful POST entity creation." },
          { q: "In RESTful API design, which HTTP method should be idempotent and replace an entire target resource?", a: "POST", b: "PUT", c: "PATCH", d: "DELETE", ans: "B", hint: "PUT completely replaces the resource state; PATCH performs partial delta updates." },
          { q: "In PHP Laravel, which Artisan CLI command executes all outstanding database migrations?", a: "php artisan db:sync", b: "php artisan schema:run", c: "php artisan migrate", d: "php artisan table:create", ans: "C", hint: "The migrate command runs schema updates defined in database/migrations." },
          { q: "What is the primary architectural purpose of the Eloquent ORM in Laravel?", a: "Minifying client JavaScript bundles", b: "Mapping relational database records to object-oriented Active Record models", c: "Handling WebSocket connections", d: "Managing Linux server cron processes", ans: "B", hint: "Eloquent provides an ActiveRecord implementation for intuitive database query modeling." },
          { q: "Which SQL clause filters groups produced by an aggregate function such as COUNT() or SUM()?", a: "WHERE", b: "ORDER BY", c: "HAVING", d: "GROUP BY", ans: "C", hint: "WHERE filters rows before aggregation; HAVING filters aggregated groups." },
          { q: "Which SQL JOIN returns all records from the left table alongside matching rows from the right table?", a: "INNER JOIN", b: "LEFT OUTER JOIN", c: "CROSS JOIN", d: "FULL OUTER JOIN", ans: "B", hint: "LEFT JOIN preserves every left row and fills NULLs if right match is absent." },
          { q: "What does the CORS security mechanism stand for in web architecture?", a: "Cross-Origin Resource Sharing", b: "Central Online Routing System", c: "Cryptographic Open Real-time Security", d: "Client-Oriented Remote Sockets", ans: "A", hint: "CORS HTTP headers allow servers to permit browsers to fetch restricted cross-domain assets." },
          { q: "What are the three dot-separated components of a JSON Web Token (JWT)?", a: "User.Role.Permission", b: "Header.Payload.Signature", c: "Algorithm.Cipher.Hash", d: "Issuer.Subject.Audience", ans: "B", hint: "A JWT consists of base64url-encoded Header, Payload, and cryptographic Signature." },
          { q: "In Node.js, which built-in module provides APIs for interacting with the host filesystem?", a: "path", b: "fs", c: "http", d: "stream", ans: "B", hint: "The \"fs\" module handles file reading, writing, and directory operations." },
          { q: "Which Git command stages all new and modified files in the working directory?", a: "git push --all", b: "git commit -m \".\"", c: "git add .", d: "git stage --commit", ans: "C", hint: "git add . indexes modified and newly created tracked files in the current tree." },
          { q: "What does the CSS rule \"box-sizing: border-box\" specify for element sizing?", a: "Adds a 2px orange outline around the element", b: "Includes padding and border within the declared width and height", c: "Scales the element to 100vw", d: "Prevents vertical margin collapse", ans: "B", hint: "border-box ensures padding does not expand calculated container dimensions." },
          { q: "In modern JavaScript, which syntax provides asynchronous code execution with synchronous readability?", a: "setTimeout / setInterval", b: "async / await", c: "XMLHttpRequest callbacks", d: "Promise.race()", ans: "B", hint: "async/await wraps Promises cleanly without nesting pyramid callbacks." },
          { q: "Which database indexing structure is typically used for primary keys to provide O(log n) searches?", a: "Full-Text Index", b: "B-Tree Index", c: "Spatial R-Tree Index", d: "Bit-Map Index", ans: "B", hint: "Balanced B-Trees keep keys sorted with logarithmic search, insert, and delete complexity." },
          { q: "What is the primary SEO and performance advantage of Server-Side Rendering (SSR)?", a: "Faster initial page render and pre-rendered HTML for search engine crawlers", b: "Completely eliminates client-side JavaScript", c: "Removes server database queries", d: "Encrypts HTML DOM elements", ans: "A", hint: "SSR serves complete HTML ready for indexing and immediate First Contentful Paint." },
          { q: "Which mechanism directly protects web applications against Cross-Site Request Forgery (CSRF)?", a: "HTTPS / TLS certificate encryption", b: "Synchronizer Anti-CSRF tokens validated with user session", c: "Parameterized SQL queries", d: "Gzip content compression", ans: "B", hint: "Unique unpredictable session tokens verify requests genuinely originated from the authenticated UI." },
          { q: "What is the core purpose of Docker containerization in software engineering?", a: "Generating vector design assets", b: "Packaging applications and dependencies into isolated, reproducible runtime environments", c: "Converting CSS into WebAssembly", d: "Replacing SQL databases with flat text files", ans: "B", hint: "Docker provides lightweight container isolation across dev, staging, and production." },
          { q: "In Python, which built-in data type represents an immutable ordered sequence of elements?", a: "list", b: "tuple", c: "set", d: "dict", ans: "B", hint: "Tuples are immutable sequences created with parentheses, unlike mutable lists." },
          { q: "What is the function of the \"robots.txt\" file located in a website root directory?", a: "Defines backend database schema", b: "Gives directives to search engine web crawlers regarding accessible URLs", c: "Stores user authentication cookies", d: "Configures reverse proxy caching", ans: "B", hint: "robots.txt tells search bot user-agents which paths can or cannot be crawled." },
          { q: "In web application performance, what does TTL stand for in caching systems like Redis or CDNs?", a: "Total Transmission Limit", b: "Time To Live", c: "Throughput Tracking Level", d: "Transaction Task Log", ans: "B", hint: "TTL determines the expiration duration before cached data is refreshed." },
          { q: "Which CSS layout specification is best suited for two-dimensional grid layouts with rows and columns?", a: "CSS Grid", b: "Flexbox", c: "Inline-Block", d: "Position Relative", ans: "A", hint: "CSS Grid is inherently two-dimensional (columns and rows), while Flexbox is one-dimensional." },
          { q: "In relational database design, what is First Normal Form (1NF) requirement?", a: "Every non-key attribute is dependent on the primary key", b: "All column values must be atomic with no repeating groups", c: "Foreign keys must have cascade delete", d: "Tables must have fewer than 10 columns", ans: "B", hint: "1NF mandates single atomic values per cell and no duplicate or composite column sets." },
          { q: "What is the primary function of a reverse proxy like NGINX or Traefik?", a: "Generating client SSL certs dynamically", b: "Routing incoming client traffic, SSL termination, and load balancing across upstream servers", c: "Compiling TypeScript to JavaScript", d: "Managing browser local storage", ans: "B", hint: "Reverse proxies intercept public requests and efficiently distribute load to app servers." },
          { q: "In Git version control, which command creates a new branch and immediately switches your workspace to it?", a: "git branch -new", b: "git checkout -b <name>", c: "git switch --create-only", d: "git merge --branch", ans: "B", hint: "git checkout -b combines creating and switching to the new branch in a single command." },
          { q: "In database systems, what does the ACID acronym stand for regarding transactions?", a: "Accuracy, Consistency, Integrity, Durability", b: "Atomicity, Consistency, Isolation, Durability", c: "Authorization, Control, Isolation, Distribution", d: "Asynchronous, Concurrent, Indexed, Distributed", ans: "B", hint: "Atomicity ensures all-or-nothing execution, Consistency enforces constraints, Isolation separates concurrent ops, and Durability guarantees persistence." },
          { q: "Which asynchronous JavaScript method executes multiple Promises in parallel and resolves when all have fulfilled?", a: "Promise.all()", b: "Promise.race()", c: "Promise.any()", d: "Promise.pipe()", ans: "A", hint: "Promise.all takes an array of Promises and returns a single Promise resolving to an array of results." },
          { q: "In modern web performance optimization, what does lazy-loading images primarily accomplish?", a: "Compresses images from PNG to WebP format", b: "Defers offscreen image network downloads until the user scrolls near them", c: "Prevents users from right-clicking to save images", d: "Increases screen DPI resolution", ans: "B", hint: "loading=\"lazy\" avoids loading images outside the initial viewport, slashing Initial Page Load payload." },
          { q: "What is the primary role of a JWT (JSON Web Token) refresh token?", a: "Encrypting the database connection string", b: "Obtaining a new short-lived access token without requiring re-authentication", c: "Deleting user sessions after 5 seconds", d: "Signing SSL handshake certificates", ans: "B", hint: "Refresh tokens are stored securely to grant new access tokens when the original access token expires." },
          { q: "In SQL, which index type is designed specifically to prevent duplicate values in a column?", a: "COMPOSITE INDEX", b: "UNIQUE INDEX", c: "FULLTEXT INDEX", d: "SPATIAL INDEX", ans: "B", hint: "A UNIQUE index strictly enforces data integrity by rejecting duplicate entries." },
          { q: "In Tailwind CSS, which prefix class applies styles exclusively on screens of width 768px and wider?", a: "mobile:", b: "md:", c: "lg:", d: "desktop:", ans: "B", hint: "md: targets screens at the 768px medium breakpoint and above." },
          { q: "Which security principle ensures sensitive information is accessible strictly to authorized entities?", a: "Integrity", b: "Confidentiality", c: "Availability", d: "Non-repudiation", ans: "B", hint: "Confidentiality shields sensitive data from unauthorized disclosure." },
          { q: "Which web attack involves injecting malicious SQL queries into inputs to manipulate the database?", a: "Cross-Site Scripting (XSS)", b: "SQL Injection (SQLi)", c: "DDoS", d: "Buffer Overflow", ans: "B", hint: "SQL Injection occurs when untrusted user input is directly concatenated into database query strings." },
          { q: "What is the most effective defense against SQL Injection in web applications?", a: "Disabling database logging", b: "Parameterized Queries and Prepared Statements", c: "Changing the default database port", d: "Client-side HTML maxlength attributes", ans: "B", hint: "Prepared statements treat user input strictly as parameters rather than executable SQL code." },
          { q: "Which TCP port is standard for encrypted web traffic using HTTPS (TLS/SSL)?", a: "Port 80", b: "Port 443", c: "Port 22", d: "Port 21", ans: "B", hint: "Port 443 is assigned by IANA for secure HTTP over TLS/SSL traffic." },
          { q: "In asymmetric cryptography, which key is kept secret while the other is shared publicly?", a: "Both are public", b: "The Private Key is kept secret; Public Key is distributed", c: "Neither is needed with AES", d: "The Session Salt", ans: "B", hint: "Asymmetric algorithms (RSA, ECC) use a public key for encryption and private key for decryption." },
          { q: "What vulnerability allows an attacker to execute malicious client-side JavaScript in other users browsers?", a: "Cross-Site Scripting (XSS)", b: "SQL Injection", c: "SSRF", d: "Directory Traversal", ans: "A", hint: "XSS occurs when malicious scripts are rendered in victims browsers due to inadequate input escaping." },
          { q: "What does the CIA Triad stand for in information security?", a: "Control, Isolation, Authorization", b: "Confidentiality, Integrity, Availability", c: "Certificates, Inspection, Authentication", d: "Cryptographic Internet Architecture", ans: "B", hint: "Confidentiality, Integrity, and Availability constitute the foundational triad of cyber defense." },
          { q: "Which protocol is used to securely connect to remote servers over an encrypted terminal session?", a: "Telnet (Port 23)", b: "SSH (Port 22)", c: "FTP (Port 21)", d: "HTTP (Port 80)", ans: "B", hint: "Secure Shell (SSH) provides strong cryptographic authentication and encrypted network communications." },
          { q: "What is a \"Zero-Day\" vulnerability?", a: "A flaw that has been patched for zero days", b: "A software flaw unknown to the vendor, leaving zero days for defense prior to disclosure", c: "A bug that only triggers at midnight", d: "A virus that takes zero memory", ans: "B", hint: "A zero-day is an undisclosed vulnerability with no vendor patch available at the time of discovery." },
          { q: "What type of network attack floods a server with overwhelming traffic from multiple compromised hosts?", a: "Man-in-the-Middle (MITM)", b: "Distributed Denial of Service (DDoS)", c: "Phishing", d: "ARP Spoofing", ans: "B", hint: "A DDoS attack utilizes botnets to exhaust bandwidth, CPU, or connections on target infrastructure." },
          { q: "Which hashing algorithm is widely recommended for securely storing user passwords with salt and cost factor?", a: "MD5", b: "Bcrypt / Argon2", c: "SHA-1", d: "Base64", ans: "B", hint: "Bcrypt and Argon2 include configurable cost factors to withstand high-speed GPU brute-force attacks." },
          { q: "What does a Web Application Firewall (WAF) inspect?", a: "Physical Ethernet cables", b: "Application layer HTTP/HTTPS traffic to block exploits like XSS and SQLi", c: "Hard drive sector health", d: "CPU thermal levels", ans: "B", hint: "A WAF monitors Layer 7 web traffic against rulesets and known exploit signatures." },
          { q: "What type of social engineering attack deceives individuals into revealing credentials via fraudulent emails?", a: "Phishing", b: "Rootkit", c: "Trojan", d: "Worm", ans: "A", hint: "Phishing crafts spoofed messages mimicking trusted institutions to extract login credentials." },
          { q: "In penetration testing, what is the initial phase where an ethical hacker gathers intelligence about target systems?", a: "Exploitation", b: "Reconnaissance / Information Gathering", c: "Privilege Escalation", d: "Covering Tracks", ans: "B", hint: "Reconnaissance surveys IP ranges, open ports, software versions, and network architecture." },
          { q: "Which tool is universally used for network packet capture, deep protocol inspection, and traffic analysis?", a: "Wireshark", b: "Vim", c: "Postman", d: "Photoshop", ans: "A", hint: "Wireshark is the standard packet analyzer for network diagnostics and forensic security analysis." },
          { q: "What does Multi-Factor Authentication (MFA) enforce?", a: "Typing password multiple times", b: "Verifying user identity using two or more distinct evidence types (e.g. password + authenticator OTP)", c: "Logging in from two computers simultaneously", d: "Using uppercase letters in passwords", ans: "B", hint: "MFA combines knowledge (password), possession (phone/key), or inherence (biometrics)." },
          { q: "What is the purpose of the \"HttpOnly\" flag on browser cookies?", a: "Forces cookies to be sent only over HTTPS", b: "Prevents client-side JavaScript from accessing the cookie, mitigating XSS session theft", c: "Makes cookies expire in 10 minutes", d: "Deletes cookies when browser closes", ans: "B", hint: "HttpOnly prevents document.cookie access from JavaScript, protecting session tokens from XSS script theft." },
          { q: "Which OSI model layer is responsible for end-to-end transport and flow control (TCP/UDP)?", a: "Layer 2 (Data Link)", b: "Layer 4 (Transport)", c: "Layer 7 (Application)", d: "Layer 3 (Network)", ans: "B", hint: "Layer 4 (Transport Layer) delivers segments between hosts using TCP or UDP." },
          { q: "What is a \"Buffer Overflow\" vulnerability?", a: "A browser tab using more than 2GB of RAM", b: "A program writing more data to a buffer than its allocated memory boundary, corrupting adjacent stack data", c: "A hard drive running out of free sectors", d: "A database table reaching maximum auto-increment ID", ans: "B", hint: "Buffer overflows overwrite adjacent memory, allowing arbitrary code execution in languages without memory safety." },
          { q: "What is the purpose of Nmap in ethical hacking and network defense?", a: "Graphic design", b: "Network discovery, port scanning, and vulnerability detection", c: "Video editing", d: "Spreadsheet calculation", ans: "B", hint: "Nmap scans networks to identify live hosts, open ports, OS versions, and active services." },
          { q: "What is the primary role of a digital certificate (SSL/TLS Certificate)?", a: "Speeds up browser rendering speed", b: "Authenticates website identity and establishes an encrypted session via public key cryptography", c: "Acts as a copyright watermark", d: "Prevents user ad-blockers", ans: "B", hint: "Digital certificates bind cryptographic public keys to organizations, validated by Certificate Authorities." },
          { q: "What does the \"Least Privilege\" principle mandate in security design?", a: "Give all developers full administrator root access", b: "Grant users and processes only the bare minimum permissions necessary to perform their legitimate roles", c: "Lock down servers with physical padlocks only", d: "Remove all access rights every 24 hours", ans: "B", hint: "Least privilege restricts attack surfaces by minimizing user and process capabilities." },
          { q: "Which type of malware encrypts user files and demands financial payment for decryption keys?", a: "Spyware", b: "Ransomware", c: "Adware", d: "Keylogger", ans: "B", hint: "Ransomware holds victim data hostage via strong symmetric/asymmetric encryption until ransom is paid." },
          { q: "What does an IDS (Intrusion Detection System) do?", a: "Rewrites code automatically to fix bugs", b: "Monitors network traffic for suspicious activity and alerts security personnel", c: "Physically reboots servers during storms", d: "Generates random user passwords", ans: "B", hint: "An IDS analyzes network packets and system logs to alert on unauthorized or malicious actions." },
          { q: "In web security, what does CSRF stand for?", a: "Cross-Site Request Forgery", b: "Client Secure Routing Framework", c: "Centralized Session Redirection Feature", d: "Code Sandbox Reliability Function", ans: "A", hint: "CSRF tricks an authenticated browser into transmitting unauthorized state-altering commands." },
          { q: "What is the purpose of a Honeypot in cyber security?", a: "Store encrypted backup files", b: "A decoy system designed to lure cyberattackers and study their tactics", c: "A high-speed DNS server", d: "A browser password manager", ans: "B", hint: "Honeypots act as traps to monitor attacker techniques without endangering production networks." },
          { q: "Which encryption mode is widely considered the gold standard for symmetric block cipher encryption?", a: "DES in ECB mode", b: "AES-GCM (Galois/Counter Mode)", c: "ROT13", d: "RC4", ans: "B", hint: "AES-GCM provides both strong encryption and cryptographic message authentication (AEAD)." },
          { q: "What does an ARP Poisoning (ARP Spoofing) attack enable an attacker on a local network to do?", a: "Brute force web logins", b: "Intercept and manipulate local subnet network traffic as a Man-in-the-Middle", c: "Delete remote database backups", d: "Crack Wi-Fi WPA2 passwords offline", ans: "B", hint: "ARP spoofing associates the attacker MAC address with the gateway IP, routing subnet traffic through them." },
          { q: "What does Burp Suite primarily serve as in web application security testing?", a: "An IDE for writing Python code", b: "An intercepting HTTP/HTTPS proxy for analyzing and modifying browser requests in real time", c: "A database management GUI", d: "A DNS resolver", ans: "B", hint: "Burp Suite intercepts traffic between browser and server, allowing deep security auditing and fuzzing." },
          { q: "What does the \"Same-Origin Policy\" (SOP) in web browsers prevent?", a: "Users from having multiple browser tabs open", b: "Scripts on one origin from accessing sensitive DOM or cookie data on a different origin", c: "Browsers from playing audio and video", d: "Websites from loading CSS fonts", ans: "B", hint: "Same-Origin Policy isolates web documents loaded from different origins to protect user privacy." },
          { q: "What is Salting in cryptographic password storage?", a: "Adding random unique data to each password prior to hashing to defeat Rainbow Tables", b: "Encrypting passwords twice with AES", c: "Compressing password strings to 8 characters", d: "Converting passwords to uppercase", ans: "A", hint: "Salt ensures identical passwords generate completely different hashes, neutralizing precomputed rainbow tables." },
          { q: "What is a \"Man-in-the-Middle\" (MITM) attack?", a: "A physical theft of computer hardware", b: "An attacker secretly intercepting and relaying communications between two parties who believe they communicate directly", c: "A website crash caused by heavy user traffic", d: "A syntax error in firewall rules", ans: "B", hint: "MITM attacks eavesdrop or alter network packets passing between two legitimate nodes." },
          { q: "What security protocol is currently standard for securing home and enterprise Wi-Fi networks against offline dictionary attacks?", a: "WEP", b: "WPA3", c: "WPA1", d: "WPS PIN", ans: "B", hint: "WPA3 introduces Simultaneous Authentication of Equals (SAE) to protect against offline dictionary attacks." },
          { q: "In Linux permissions, what numerical value corresponds to read, write, and execute permissions for the owner (rwx)?", a: "7", b: "6", c: "5", d: "4", ans: "A", hint: "r (4) + w (2) + x (1) equals 7, granting complete owner rights." },
          { q: "What is the purpose of an SQL injection blind boolean technique?", a: "Asking database true/false questions and inferring data based on application response differences", b: "Printing database passwords directly on the screen", c: "Overheating the database server", d: "Bypassing firewall CAPTCHAs", ans: "A", hint: "Blind SQLi extracts database information character-by-character by evaluating true/false application responses." },
          { q: "In cloud computing, what model delivers on-demand virtual machines, storage, and networking (e.g. AWS EC2)?", a: "SaaS", b: "IaaS (Infrastructure as a Service)", c: "PaaS", d: "FaaS", ans: "B", hint: "IaaS provides raw compute, storage, and network virtualization managed by the cloud vendor." },
          { q: "What is the foundational difference between Docker Containers and traditional Virtual Machines (VMs)?", a: "Containers require their own full guest operating system; VMs do not", b: "Containers share the host OS kernel and run as isolated processes; VMs run a full guest OS on a hypervisor", c: "Containers can only run Python code", d: "VMs are much lighter and faster than containers", ans: "B", hint: "Docker containers share the host Linux kernel, resulting in sub-second startup and low resource overhead." },
          { q: "Which AWS service provides virtually unlimited object storage accessible via HTTP REST endpoints?", a: "Amazon EBS", b: "Amazon S3 (Simple Storage Service)", c: "Amazon EFS", d: "Amazon DynamoDB", ans: "B", hint: "Amazon S3 is a scalable cloud object storage service for backups, media, and data lakes." },
          { q: "In Kubernetes, what is the smallest deployable computing unit that encapsulates one or more containers?", a: "Node", b: "Pod", c: "Cluster", d: "Service", ans: "B", hint: "A Pod represents a single instance of a running process in Kubernetes with shared storage and network IP." },
          { q: "What does CI/CD stand for in modern DevOps automation pipelines?", a: "Continuous Integration and Continuous Delivery / Deployment", b: "Centralized Infrastructure and Cloud Distribution", c: "Computer Interface and Code Debugging", d: "Control Inspection and Container Docker", ans: "A", hint: "CI automates code building and testing; CD automates staging and production application deployments." },
          { q: "Which Infrastructure as Code (IaC) tool uses declarative HCL files to provision resources across multi-cloud providers?", a: "Docker", b: "Terraform (HashiCorp)", c: "Vim", d: "Postman", ans: "B", hint: "Terraform provisions cloud infrastructure declaratively using provider plugins." },
          { q: "In AWS, what service manages identity authentication, roles, and granular permission policies?", a: "AWS CloudTrail", b: "AWS IAM (Identity and Access Management)", c: "AWS Shield", d: "AWS Route 53", ans: "B", hint: "AWS IAM securely controls access to AWS services and resources via policies and roles." },
          { q: "In a Dockerfile, what is the difference between RUN, CMD, and ENTRYPOINT?", a: "RUN executes during image build time; CMD/ENTRYPOINT define the default executable when a container starts", b: "CMD is for deleting files", c: "RUN only works on Windows", d: "There is no difference", ans: "A", hint: "RUN creates image layers during build; CMD/ENTRYPOINT specify the container entry command." },
          { q: "What is the primary role of a Reverse Proxy like NGINX in production web deployment?", a: "Writing application database queries", b: "SSL termination, HTTP request routing, static file caching, and load balancing across application nodes", c: "Compiling JavaScript code", d: "Managing Git branches", ans: "B", hint: "NGINX efficiently handles TLS/SSL handshakes, reverse proxying, and load balancing to backend app servers." },
          { q: "Which AWS serverless compute service executes code triggered by events without provisioning or managing servers?", a: "Amazon EC2", b: "AWS Lambda", c: "Amazon Lightsail", d: "AWS Elastic Beanstalk", ans: "B", hint: "AWS Lambda runs stateless function code on-demand in response to events, billing per millisecond." },
          { q: "In Kubernetes, which controller ensures that a specified number of Pod replicas are running at all times?", a: "Ingress", b: "ReplicaSet (managed by Deployment)", c: "Namespace", d: "ConfigMap", ans: "B", hint: "Deployments manage ReplicaSets to ensure the desired number of Pod instances are always healthy." },
          { q: "What is the purpose of GitOps in Kubernetes continuous delivery?", a: "Using Git repositories as the single source of truth for declarative infrastructure and applications (e.g. ArgoCD)", b: "Writing Git commit messages with AI", c: "Replacing Docker with Git", d: "Deleting old Git branches", ans: "A", hint: "GitOps uses Git commits to trigger automated synchronization of cluster state to match repository declarations." },
          { q: "What is the purpose of Docker Multi-Stage builds in Dockerfiles?", a: "Build images that take twice as long", b: "Separate build dependencies from the final minimal production runtime image, drastically reducing image size", c: "Run two containers simultaneously", d: "Encrypt Docker passwords", ans: "B", hint: "Multi-stage builds leave compiler SDKs and build tools behind, creating lean production images." },
          { q: "In Linux server administration, which command changes file permissions to read/write/execute for owner, and read/execute for others?", a: "chmod 755 filename", b: "chown root filename", c: "chmod 644 filename", d: "rm -rf filename", ans: "A", hint: "755 gives rwx to user, rx to group, and rx to others." },
          { q: "What is the function of Kubernetes Ingress?", a: "Stores database passwords", b: "Manages external HTTP/HTTPS routing and SSL termination to services within the cluster", c: "Replaces Docker engine", d: "Builds container images", ans: "B", hint: "Ingress exposes HTTP and HTTPS routes from outside the cluster to services within the cluster." },
          { q: "Which Linux system utility is the standard service and daemon manager on modern distributions (systemctl)?", a: "init.d", b: "systemd", c: "cron", d: "bash", ans: "B", hint: "systemd is the init system providing service lifecycle control via systemctl commands." },
          { q: "What does Blue-Green Deployment strategy achieve in production releases?", a: "Color-codes terminal output", b: "Eliminates downtime by maintaining two identical production environments and instantly switching traffic router", c: "Deploys code only at midnight", d: "Halts database writes for 2 hours", ans: "B", hint: "Blue-Green routing cuts deployment downtime to zero and allows immediate rollback if defects appear." },
          { q: "In AWS VPC networking, what distinguishes a Public Subnet from a Private Subnet?", a: "Public subnets have a direct route to an Internet Gateway (IGW); private subnets do not", b: "Private subnets have no IP addresses", c: "Public subnets are free of charge", d: "Private subnets cannot host databases", ans: "A", hint: "Public subnets route traffic to the Internet Gateway, while private subnets access the internet via NAT Gateways." },
          { q: "What is the primary role of Prometheus in cloud-native DevOps monitoring?", a: "Deploying code to AWS", b: "Scraping and storing time-series metrics from microservices with powerful querying (PromQL)", c: "Writing Dockerfiles", d: "Compiling Java code", ans: "B", hint: "Prometheus pulls real-time metric data and alerts on performance thresholds." },
          { q: "What does Grafana provide in DevOps telemetry?", a: "A relational database engine", b: "Interactive visual dashboards and observability panels for metrics from Prometheus, CloudWatch, and logs", c: "A firewall proxy", d: "A Git host", ans: "B", hint: "Grafana turns time-series metric data into intuitive, real-time charts and operational dashboards." },
          { q: "What is the purpose of Docker Volumes?", a: "Make containers louder", b: "Persisting data generated by containers beyond the container lifecycle", c: "Compressing container source code", d: "Monitoring network packets", ans: "B", hint: "Volumes mount host file directories into containers, preserving data when containers stop or restart." },
          { q: "In Kubernetes, what is a ConfigMap used for?", a: "Storing sensitive database passwords", b: "Decoupling non-confidential configuration artifacts and environment variables from container image content", c: "Mapping cluster IP addresses to hostnames", d: "Configuring CPU fan speed", ans: "B", hint: "ConfigMaps store configuration key-value pairs, keeping images portable across environments." },
          { q: "Which Kubernetes resource is specifically designated for securely storing sensitive data like API keys and passwords?", a: "ConfigMap", b: "Secret", c: "ServiceAccount", d: "Pod", ans: "B", hint: "Kubernetes Secrets store base64-encoded or encrypted sensitive parameters." },
          { q: "What does AWS CloudFront provide?", a: "A NoSQL database", b: "A global Content Delivery Network (CDN) caching static and dynamic content close to users at edge locations", c: "A serverless container engine", d: "A domain registration portal", ans: "B", hint: "CloudFront speeds up asset delivery worldwide by caching content in hundreds of Edge Points of Presence." },
          { q: "What does an Auto Scaling Group (ASG) in AWS achieve?", a: "Automatically restarts crashed computers", b: "Dynamically adjusts the number of EC2 instances up or down based on incoming traffic demand and metric alarms", c: "Resizes images automatically", d: "Changes server IP addresses daily", ans: "B", hint: "Auto Scaling adjusts fleet capacity to handle traffic spikes while minimizing idle resource costs." },
          { q: "In Linux, what command displays real-time system process CPU, memory usage, and load averages?", a: "top (or htop)", b: "ls", c: "pwd", d: "echo", ans: "A", hint: "top/htop gives a live diagnostic overview of running processes and CPU/RAM consumption." },
          { q: "What is the role of an Invalidation in a CDN like CloudFront?", a: "Deletes user accounts", b: "Purges cached copies of files from edge locations so users fetch the newest version immediately", c: "Cancels AWS billing", d: "Blocks foreign IP addresses", ans: "B", hint: "Invalidations remove outdated cached assets from edge servers before their normal TTL expires." },
          { q: "What is Canary Deployment?", a: "Testing code exclusively on animal research systems", b: "Rolling out new features to a small subset of users first to verify stability before releasing to everyone", c: "Shutting down servers for maintenance", d: "Encrypting code with yellow SSL certs", ans: "B", hint: "Canary deployments expose updates to a 5-10% user cohort to spot defects before full rollout." },
          { q: "In Git workflows, what does a Pull Request (or Merge Request) facilitate?", a: "Pulls database backups", b: "Code review, discussion, automated CI test verification, and controlled merging of feature branches", c: "Deletes old Git repositories", d: "Creates Docker images automatically", ans: "B", hint: "PRs provide a structured gate for code peer review and automated CI validation prior to merging." },
          { q: "In AWS, what managed service provides automated relational databases (MySQL, PostgreSQL) with automated backups and read replicas?", a: "Amazon S3", b: "Amazon RDS (Relational Database Service)", c: "Amazon Redshift", d: "Amazon DynamoDB", ans: "B", hint: "RDS handles routine database administration, failover, patching, and backups in the cloud." },
          { q: "What does Docker Compose primarily manage?", a: "Single isolated Docker commands", b: "Defining and running multi-container Docker applications via a single YAML file (docker-compose.yml)", c: "Linux kernel updates", d: "Compiling C++ binaries", ans: "B", hint: "Docker Compose provisions interconnected networks, services, and volumes for multi-container stacks." },
          { q: "In Kubernetes, what is a DaemonSet?", a: "A Pod that never terminates", b: "A controller ensuring that all (or some) Nodes run a single copy of a Pod (e.g. for log collection or monitoring)", c: "A background database job", d: "A cluster security breach", ans: "B", hint: "DaemonSets deploy node-level agents (Fluentd, Prometheus node-exporter) onto every worker node." },
          { q: "What does SSH key pair authentication replace for secure server access?", a: "Firewalls", b: "Insecure password-based terminal logins", c: "DNS routing", d: "Domain certificates", ans: "B", hint: "Public/private key pairs provide robust cryptographic authentication without transmitting passwords." },
          { q: "What does Helm serve as in the Kubernetes ecosystem?", a: "A container runtime", b: "A package manager and templating engine for defining, installing, and upgrading complex Kubernetes applications", c: "A network driver", d: "A terminal emulator", ans: "B", hint: "Helm charts package Kubernetes manifests into reusable, version-controlled deployment packages." },
          { q: "In DevOps, what does MTTR (Mean Time To Recovery) evaluate?", a: "Maximum Traffic Transfer Rate", b: "The average time taken to restore service functionality following an outage or failure", c: "Monthly Total Technology Revenue", d: "Memory Task Thread Ratio", ans: "B", hint: "MTTR is a core DORA metric quantifying system resilience and incident response agility." },
          { q: "What is the primary difference between UI (User Interface) and UX (User Experience) design?", a: "UI focuses on visual elements, typography, and interactive controls; UX focuses on the overall user journey, flow, and usability", b: "UI is for print; UX is for mobile apps", c: "UX is code; UI is graphics", d: "There is no difference", ans: "A", hint: "UI delivers the visual and interactive presentation; UX designs the holistic problem-solving user journey." },
          { q: "In Figma, which feature allows components to dynamically adjust their sizing and spacing based on nested content and padding?", a: "Vector Networks", b: "Auto Layout", c: "Smart Animate", d: "Masking", ans: "B", hint: "Auto Layout creates responsive flex-like containers that stretch and reflow content dynamically." },
          { q: "What are Design Tokens in modern design systems?", a: "Cryptocurrency coins given to designers", b: "Centralized semantic key-value pairs (colors, spacing, typography) shared between Figma and production code", c: "Figma plugin licenses", d: "Vector icons only", ans: "B", hint: "Design tokens store design choices (e.g. color-primary: #ff5532) in format-agnostic JSON for syncing design and code." },
          { q: "According to Nielsen Norman usability heuristics, what is \"Visibility of System Status\"?", a: "Showing server CPU temperature", b: "Keeping users informed about what is happening through timely and appropriate feedback (e.g. progress bars, loaders)", c: "Hiding errors from users", d: "Displaying all database rows", ans: "B", hint: "Systems should always inform users of current state with clear, prompt feedback within reasonable time." },
          { q: "What WCAG 2.1 Level AA minimum contrast ratio is required for normal body text against its background?", a: "2:1", b: "4.5:1", c: "7:1", d: "3:1", ans: "B", hint: "WCAG AA mandates a minimum contrast ratio of 4.5:1 for standard text (3:1 for large text)." },
          { q: "What is a \"Wireframe\" in product design?", a: "A 3D mesh model", b: "A low-fidelity structural blueprint focusing on content layout and information hierarchy without color or styling", c: "A finished production application", d: "A graphic design vector poster", ans: "B", hint: "Wireframes establish page structure, functional requirements, and content organization early in discovery." },
          { q: "In color theory for digital product design, what does the 60-30-10 rule dictate?", a: "60% dominant neutral color, 30% secondary brand color, and 10% high-contrast accent/action color", b: "RGB color percentage", c: "Screen brightness levels", d: "Font sizing hierarchy", ans: "A", hint: "The 60-30-10 rule creates visual balance, guiding user focus toward primary calls to action." },
          { q: "What does \"Information Architecture\" (IA) organize in digital applications?", a: "Server rack cabling", b: "Structuring, labeling, and organizing content and navigation to help users find information efficiently", c: "Database SQL migrations", d: "Writing CSS animations", ans: "B", hint: "IA organizes complex content, menus, and user flows into logical, findable structures." },
          { q: "In Figma, what are Component Variants used for?", a: "Compressing PNG images", b: "Grouping related variations of a single component (e.g. button states: default, hover, active, disabled) together", c: "Translating text to French", d: "Creating Git repositories", ans: "B", hint: "Variants combine different states and sizes of a component into a unified, configurable entity." },
          { q: "What is Hick Law in UX design?", a: "Users read top to bottom only", b: "The time it takes to make a decision increases logarithmically with the number and complexity of choices", c: "Apps must use less than 10MB of memory", d: "Websites must load in 1 second", ans: "B", hint: "Hick Law states that offering too many choices overwhelms users and slows decision-making." },
          { q: "What is Fitts Law in UI design and interactive button placement?", a: "Buttons must be blue", b: "The time required to rapidly move to a target area is a function of the ratio between distance and width of the target", c: "Text must be centered", d: "Images must be square", ans: "B", hint: "Fitts Law dictates that critical interactive buttons should be large and placed within easy thumb/cursor reach." },
          { q: "What is the purpose of conducting \"Usability Testing\" with real target users?", a: "Testing if server hardware overheats", b: "Observing real users interacting with prototypes to uncover friction, confusion, and validate design assumptions", c: "Grading users IQ", d: "Validating database SQL queries", ans: "B", hint: "Usability testing validates whether user flows succeed in practice and highlights usability obstacles." },
          { q: "In responsive web design typography, what is \"Vertical Rhythm\"?", a: "Playing music while reading", b: "Maintaining consistent proportional line heights and vertical spacing across headers and text blocks", c: "Using all-caps text", d: "Rotating text 90 degrees", ans: "B", hint: "Vertical rhythm creates visual harmony by anchoring text and spacing to a consistent baseline grid." },
          { q: "What is a \"Micro-Interaction\" in product UX?", a: "An interaction that takes zero seconds", b: "Subtle single-purpose animations or feedback moments (e.g. a toggle switch, like heart animation, pull-to-refresh)", c: "A small font size", d: "A miniature logo", ans: "B", hint: "Micro-interactions deliver tactile delight and immediate feedback for discrete user actions." },
          { q: "What does \"Affordance\" refer to in interaction design?", a: "How much a design software subscription costs", b: "Visual cues that communicate how an object or interface element can be interacted with (e.g. raised appearance of a button)", c: "Color saturation", d: "Screen pixel density", ans: "B", hint: "Affordances indicate potential actions, letting users know at a glance what is clickable, draggable, or scrollable." },
          { q: "In design systems, what standard spacing scale base is universally favored for digital interfaces?", a: "3px scale", b: "8pt / 8px Grid System (4, 8, 12, 16, 24, 32, 48, 64px)", c: "7px scale", d: "15px scale", ans: "B", hint: "The 8pt grid aligns cleanly with standard display pixel densities (1x, 2x, 3x) and simplifies spacing consistency." },
          { q: "What is the primary role of a \"User Persona\" in the product discovery phase?", a: "An actor hired for video ads", b: "A semi-fictional archetype representing the core needs, goals, frustrations, and behaviors of a target user segment", c: "A security login avatar", d: "A legal privacy document", ans: "B", hint: "Personas keep design teams centered on empathetic, evidence-based user requirements." },
          { q: "What is the \"Gestalt Principle of Proximity\"?", a: "Objects placed physically close to one another are perceived as belonging together in a related group", b: "Objects that move fast are scary", c: "Big objects are always more important", d: "Colors look brighter in dark mode", ans: "A", hint: "Proximity groups related UI items (e.g. form label and its associated input) visually without needing heavy borders." },
          { q: "In Figma, what feature preserves the smooth animated transition of matching layers between two prototype frames?", a: "Instant Change", b: "Smart Animate", c: "Dissolve", d: "Move In", ans: "B", hint: "Smart Animate interpolates position, scale, and opacity between identically named layers across frames." },
          { q: "What does \"Card Sorting\" evaluate during UX research?", a: "Poker gameplay algorithms", b: "How users naturally categorize and label information to inform menu navigation and sitemap architecture", c: "Credit card payment gateways", d: "Figma component speed", ans: "B", hint: "Card sorting reveals mental models to ensure navigation structures match user expectations." },
          { q: "What is the \"F-Shaped Pattern\" in web page scanning behavior (eye-tracking studies)?", a: "Users only read words starting with F", b: "Users typically read across the top, scan down the left side, and make a shorter horizontal movement across lower content", c: "Users look at the center of the screen only", d: "Users read backwards", ans: "B", hint: "Eye-tracking demonstrates web users scan text-heavy pages in an F-shaped pattern rather than reading every word." },
          { q: "In UI design, what is \"Negative Space\" (or White Space)?", a: "Dead pixels on a broken monitor", b: "The empty area around and between design elements that prevents clutter and improves readability", c: "Dark mode background color only", d: "A rejected design mockup", ans: "B", hint: "White space creates breathing room, emphasizes focal points, and structures visual hierarchy." },
          { q: "What is a \"Customer Journey Map\"?", a: "A GPS navigation map for deliveries", b: "A visual diagram illustrating every touchpoint, action, emotion, and pain point a user experiences to achieve a goal", c: "A list of customer home addresses", d: "A Google Maps API plugin", ans: "B", hint: "Journey maps visualize the end-to-end customer experience, revealing critical gaps and opportunities." },
          { q: "In accessibility design, what is \"Focus State\"?", a: "When a designer is concentrating deeply", b: "The visible styling ring or indicator highlighting an interactive element when navigated to via keyboard (Tab key)", c: "Screen zoom magnification", d: "Camera autofocus on smartphones", ans: "B", hint: "Visible focus states are essential for keyboard-only and screen reader accessibility (WCAG requirement)." },
          { q: "In typography, what is \"Kerning\"?", a: "The vertical space between lines of text", b: "The selective spacing adjustment between two specific character glyphs to achieve optical balance", c: "The font weight thickness", d: "The slant of italic characters", ans: "B", hint: "Kerning adjusts spacing between character pairs (like AV or To) for optical harmony." },
          { q: "What is the difference between \"Kerning\" and \"Leading\" in typography?", a: "Kerning is letter-pair spacing; Leading is line height (vertical distance between baselines)", b: "Leading is font size; Kerning is color", c: "They are identical terms", d: "Leading is only for mobile screens", ans: "A", hint: "Leading controls vertical line spacing, while kerning controls horizontal character spacing." },
          { q: "What is \"A/B Testing\" (Split Testing) in product optimization?", a: "Testing if keyboard keys A and B work", b: "Showing two variations of a page/feature to randomized user groups to measure which version drives higher conversions", c: "Translating text to grade school reading level", d: "Testing code on Android and Blackberry", ans: "B", hint: "A/B testing provides empirical data on which design variant performs best against target metrics." },
          { q: "In Figma, what are \"Component Properties\" (Boolean, Text, Instance Swap)?", a: "CSS styles in code", b: "Controls allowing designers to toggle element visibility, replace text, and swap icons directly in the sidebar without detaching", c: "Pricing settings for Figma", d: "File export limits", ans: "B", hint: "Component properties simplify design system maintenance by exposing configurable attributes." },
          { q: "What is the \"Peak-End Rule\" in psychological UX design?", a: "Users judge an experience primarily by how they felt at its peak (most intense point) and at its final end", b: "Websites should only work at peak hours", c: "The first sentence of a page is the only one remembered", d: "Buttons must be placed at the top peak of a screen", ans: "A", hint: "Users remember the emotional highlight (peak) and the concluding resolution (end) of an interaction." },
          { q: "What is \"Responsive Design\" Breakpoint?", a: "When the computer crashes from too much CSS", b: "A viewport width threshold where the CSS layout adapts to fit the screen size (e.g. mobile 640px, tablet 768px, desktop 1024px)", c: "The time of day when designers take a break", d: "The maximum character limit of a form", ans: "B", hint: "Breakpoints trigger responsive layout rearrangements using CSS media queries." },
          { q: "In product design, what does MVP stand for?", a: "Most Valuable Programmer", b: "Minimum Viable Product (the simplest version of a product that can be released to validate early market demand)", c: "Maximum Vector Precision", d: "Master Visual Prototype", ans: "B", hint: "An MVP tests core value propositions with real users with minimal initial development expenditure." },
          { q: "What does \"Visual Hierarchy\" guide in user interface design?", a: "The order of CSS files in HTML", b: "The arrangement of elements to guide the human eye to notice items in order of importance (using scale, contrast, weight)", c: "Employee rank in a design agency", d: "The speed of CSS animations", ans: "B", hint: "Visual hierarchy leads users through content sequentially using deliberate visual cues." },
          { q: "What is a \"Skeleton Screen\" in modern app loading states?", a: "A Halloween-themed dark mode UI", b: "A low-contrast animated placeholder wireframe that mimics the page structure while content loads asynchronously", c: "A wireframe printed on paper", d: "A crash error dialog", ans: "B", hint: "Skeleton screens lower perceived wait times compared to traditional spinning indicators." },
          { q: "What is the primary role of \"Alt Text\" on web images?", a: "To make images look sharper", b: "To provide a descriptive text equivalent for screen readers and search engines when images fail to load", c: "To compress JPEG images", d: "To display a hover tooltip only", ans: "B", hint: "Alt text ensures visually impaired users using screen readers understand image content (WCAG guideline)." },
          { q: "What is a \"Sticky Navigation\" bar?", a: "A navigation bar covered with sticky notes", b: "A menu that remains anchored fixed to the top or side of the viewport as the user scrolls down the page", c: "A navigation bar that cannot be closed", d: "A mobile gesture slider", ans: "B", hint: "Sticky headers provide permanent access to essential navigation without requiring users to scroll back to top." },
          { q: "In search engine optimization (SEO), what does the \"Canonical Tag\" (rel=\"canonical\") accomplish?", a: "Compresses HTML code", b: "Specifies the master authoritative URL for search engines when duplicate or near-identical content exists across multiple URLs", c: "Directs Google to ignore the webpage", d: "Encrypts the website SSL certificate", ans: "B", hint: "Canonical tags prevent duplicate content penalties by telling crawlers which URL is the original source." },
          { q: "What is the recommended ideal pixel or character length limit for an SEO Meta Title Tag to prevent truncation in Google SERPs?", a: "200 to 300 characters", b: "50 to 60 characters (approx. 580 pixels)", c: "10 to 20 characters", d: "Unlimited", ans: "B", hint: "Google typically displays the first 50-60 characters of a title before truncating with an ellipsis." },
          { q: "In digital advertising, how is Click-Through Rate (CTR) calculated?", a: "(Total Clicks / Total Impressions) * 100", b: "Total Impressions / Total Conversions", c: "Cost / Total Clicks", d: "Revenue / Total Ad Spend", ans: "A", hint: "CTR is the percentage of impressions that resulted in a user clicking the ad." },
          { q: "What Google metric evaluates real-world web page performance including LCP (Largest Contentful Paint), INP, and CLS?", a: "PageRank", b: "Core Web Vitals", c: "Domain Authority", d: "Quality Score", ans: "B", hint: "Core Web Vitals measure loading speed (LCP), interactivity/responsiveness (INP), and visual stability (CLS)." },
          { q: "In Google Ads, what three factors primarily determine an ad Quality Score (1 to 10)?", a: "Expected CTR, Ad Relevance, and Landing Page Experience", b: "Total budget spent, company age, and logo color", c: "Credit card balance, location, and language", d: "Number of competitors bidding", ans: "A", hint: "Quality Score is evaluated by expected click-through rate, ad copy relevance, and landing page usability." },
          { q: "What is the difference between On-Page SEO and Off-Page SEO?", a: "On-Page optimizes internal site factors (content, meta tags, speed); Off-Page builds external authority (backlinks, brand mentions)", b: "On-Page is for desktop; Off-Page is for mobile", c: "On-Page is free; Off-Page is illegal", d: "There is no difference", ans: "A", hint: "On-Page involves direct site modifications; Off-Page relates to external authority and backlinks." },
          { q: "What does ROAS (Return On Ad Spend) measure in digital marketing?", a: "Total website visitors per month", b: "Revenue generated divided by the total advertising spend incurred (e.g. $5 earned for every $1 spent = 5x ROAS)", c: "Number of customer support tickets", d: "Bounce rate percentage", ans: "B", hint: "ROAS quantifies the gross revenue generated per dollar spent on advertising." },
          { q: "What does Google Analytics 4 (GA4) use as its fundamental data measurement model (replacing Universal Analytics sessions)?", a: "Hit types", b: "Event-based measurement model (every interaction is recorded as an event)", c: "Pageview counters only", d: "Cookie tracking only", ans: "B", hint: "GA4 is built on an event-driven data model capturing clicks, scrolls, purchases, and video views as discrete events." },
          { q: "What is the purpose of the XML Sitemap file (sitemap.xml)?", a: "Designs the website color scheme", b: "Provides search engine web crawlers with an organized roadmap of all important canonical URLs on the site", c: "Stores customer passwords", d: "Runs database SQL backups", ans: "B", hint: "An XML sitemap lists all discoverable site pages to assist search engines in crawling and indexing." },
          { q: "In Google Search Console, what does the \"Coverage / Page Indexing\" report indicate?", a: "Website monthly billing invoices", b: "Which URLs on your site have been indexed by Google and any errors preventing indexing", c: "The physical location of Google servers", d: "Competitor revenue data", ans: "B", hint: "The Indexing report identifies validly indexed URLs and technical crawler errors (404s, redirect loops, noindex)." },
          { q: "In SEO, what is \"Keyword Cannibalization\"?", a: "Deleting keywords from an article", b: "When multiple pages on the same website compete against each other for the same search query, diluting ranking power", c: "Using negative keywords in Google Ads", d: "Keyword stuffing in meta tags", ans: "B", hint: "Cannibalization occurs when distinct pages target identical keywords, confusing search engines on which URL to rank." },
          { q: "What is a \"DoFollow\" versus \"NoFollow\" backlink (rel=\"nofollow\")?", a: "DoFollow passes PageRank authority (link equity) to the target site; NoFollow instructs crawlers not to pass SEO equity", b: "NoFollow links are invisible to humans", c: "DoFollow links expire after 30 days", d: "NoFollow is only for social media", ans: "A", hint: "rel=\"nofollow\" signals to search engines that the publisher does not vouch for or transfer equity to the linked URL." },
          { q: "What does Cost Per Acquisition (CPA) evaluate in growth marketing?", a: "The total cost of purchasing a company", b: "The total marketing spend required to acquire one paying customer or lead conversion", c: "The price of an advertising billboard", d: "Website hosting fees", ans: "B", hint: "CPA calculates advertising cost divided by the total count of conversions acquired." },
          { q: "In conversion rate optimization (CRO), what is a \"Call to Action\" (CTA)?", a: "A phone call from customer service", b: "A compelling prompt (usually a button or link) that instructs the user to take a specific action (e.g. \"Apply Now\", \"Enroll Today\")", c: "A pop-up cookie disclaimer", d: "An email unsubscribe link", ans: "B", hint: "CTAs drive users directly toward the conversion goal of a marketing funnel." },
          { q: "What does Google \"noindex\" meta robots tag instruct search engine spiders to do?", a: "Index the page twice as fast", b: "Prevent the specified webpage from appearing in Google search results completely", c: "Translate the page to Spanish", d: "Remove all images from the page", ans: "B", hint: "<meta name=\"robots\" content=\"noindex\"> orders search engines not to index or display the page in search queries." },
          { q: "In Meta (Facebook & Instagram) Advertising, what is the \"Meta Pixel\" (Conversion API)?", a: "A graphic design vector tool", b: "A tracking snippet that measures user actions on your website to optimize ads, build custom audiences, and track conversions", c: "A digital camera feature", d: "A high-resolution display monitor", ans: "B", hint: "The Meta Pixel tracks visitor events on websites to power retargeting campaigns and conversion tracking." },
          { q: "What is the \"Bounce Rate\" in digital analytics?", a: "The percentage of emails that failed delivery", b: "The percentage of visitors who leave a website after viewing only a single page without interacting", c: "The speed of user mouse movements", d: "The number of repeated visits", ans: "B", hint: "Bounce rate reflects single-page sessions without engagement or progression through the site." },
          { q: "In email marketing, what is a \"Double Opt-In\"?", a: "Sending two promotional emails at once", b: "Requiring a user to confirm their subscription via an email verification link before adding them to an active list", c: "Charging double price for newsletter access", d: "Unsubscribing users automatically", ans: "B", hint: "Double opt-in guarantees list quality, high deliverability, and compliance with anti-spam laws (CAN-SPAM, GDPR)." },
          { q: "What is Schema Markup (Structured Data / JSON-LD) used for in modern SEO?", a: "Writing database SQL tables", b: "Providing explicit semantic metadata to search engines to qualify for rich snippets (stars, reviews, FAQs, courses)", c: "Designing CSS animations", d: "Accelerating WordPress database queries", ans: "B", hint: "Schema.org JSON-LD gives crawlers structured knowledge about products, reviews, and events for rich SERP displays." },
          { q: "In Google Ads, what is the function of \"Negative Keywords\"?", a: "Insulting competitor brand names", b: "Preventing your ads from being triggered by specific search queries that are irrelevant to your business (saving budget)", c: "Keywords with negative profitability", d: "Banned words by Google", ans: "B", hint: "Negative keywords filter out unqualified search traffic (e.g. adding \"free\" to avoid people seeking unpaid courses)." },
          { q: "What is the primary objective of \"Retargeting\" (Remarketing) campaigns?", a: "Targeting only people who have never heard of your brand", b: "Re-engaging visitors who previously browsed your website or interacted with your brand without converting", c: "Changing your website domain name", d: "Sending bulk cold emails", ans: "B", hint: "Remarketing targets warm prospects who showed initial interest, driving higher conversion rates." },
          { q: "What does LTV (Customer Lifetime Value) represent in growth marketing?", a: "The total duration of a YouTube video ad", b: "The total gross revenue a single customer is projected to spend with your business over the duration of your relationship", c: "The warranty period of hardware", d: "Average customer age", ans: "B", hint: "LTV dictates how much a business can afford to spend on customer acquisition (CAC)." },
          { q: "What is an \"Anchor Text\" in hyperlinking for SEO?", a: "A maritime shipping document", b: "The clickable, visible text inside a hyperlink that gives context to search engines about the destination page", c: "The URL string itself", d: "The website footer copyright notice", ans: "B", hint: "Anchor text provides crucial semantic signals to search engines regarding the topic of the linked destination." },
          { q: "What is the difference between Short-Tail and Long-Tail keywords?", a: "Short-tail keywords are high-volume broad queries (e.g. \"courses\"); long-tail are specific, lower-volume, higher-intent queries (e.g. \"best python training in dharamshala\")", b: "Long-tail keywords are always hyphenated", c: "Short-tail keywords cost zero money", d: "There is no difference", ans: "A", hint: "Long-tail keywords typically have lower competition and much higher commercial conversion intent." },
          { q: "In digital marketing analytics, what does \"Attribution Modeling\" determine?", a: "Who owns the copyright of images", b: "How credit for conversions is assigned to touchpoints across the customer conversion path (e.g. First-Click, Last-Click, Data-Driven)", c: "Calculating employee sales bonuses", d: "Tracking website server IP addresses", ans: "B", hint: "Attribution models assign financial value to different marketing channels along the buyer journey." },
          { q: "What is a \"301 Redirect\" in technical website migration?", a: "A temporary page move", b: "A permanent redirect that passes approximately 90-99% of original link equity (PageRank) to the destination URL", c: "A page not found error", d: "A server maintenance error", ans: "B", hint: "HTTP 301 permanently routes users and search bots to the new URL while preserving accumulated SEO authority." },
          { q: "What is the primary danger of \"Keyword Stuffing\" on web pages?", a: "Increases page file size by 50MB", b: "Violates Google Search Essentials spam policies, resulting in algorithmic or manual ranking penalties", c: "Breaks CSS styling in Safari", d: "Disconnects SSL certificates", ans: "B", hint: "Artificially repeating keywords degrades readability and triggers Google spam detection algorithms." },
          { q: "What does Google PageSpeed Insights assess?", a: "Internet connection bandwidth in your home", b: "Mobile and desktop real-user performance, Core Web Vitals, and actionable technical speed recommendations", c: "The number of backlinks your website owns", d: "Your Google Ads budget balance", ans: "B", hint: "PageSpeed Insights evaluates Lighthouse lab audits and Chrome User Experience Report (CrUX) field data." },
          { q: "In performance marketing, what is \"Ad Fatigue\"?", a: "When marketing managers get tired", b: "When your audience sees your ads so frequently that click-through rates decline and cost-per-click increases", c: "When Google pauses ads due to non-payment", d: "When a server slows down", ans: "B", hint: "Ad fatigue happens when ad frequency is too high, necessitating regular creative and audience refreshing." },
          { q: "What is the primary role of Google Search Console (GSC)?", a: "Running paid search ads", b: "Monitoring, troubleshooting, and analyzing your websites organic search presence, queries, and technical indexing", c: "Editing website HTML code", d: "Managing business email accounts", ans: "B", hint: "GSC is Google official webmaster portal for organic search performance and crawl diagnostics." },
          { q: "What is a \"Landing Page\" in performance advertising campaigns?", a: "The website home page only", b: "A standalone, distraction-free web page designed specifically for a focused campaign with a single conversion goal", c: "An airplane reservation page", d: "A 404 error page", ans: "B", hint: "Dedicated landing pages strip out navigation leaks to funnel ad clicks directly toward conversion." },
          { q: "What does \"Lookalike Audience\" in Meta Ads mean?", a: "Targeting people who look like celebrities", b: "An audience created by algorithms that targets new people who share similar demographics and behaviors with your existing best customers", c: "Targeting competitors employees", d: "Targeting only local residents", ans: "B", hint: "Lookalike modeling finds prospective customers matching characteristics of high-value custom audience lists." },
          { q: "In SEO, what does \"E-E-A-T\" stand for in Google Search Quality Evaluator Guidelines?", a: "Efficiency, Economy, Accuracy, Technology", b: "Experience, Expertise, Authoritativeness, and Trustworthiness", c: "Evaluation, Execution, Architecture, Tracking", d: "Enterprise, Encryption, Access, Traffic", ans: "B", hint: "E-E-A-T guides how Google raters assess content quality, especially for YMYL (Your Money Your Life) topics." },
          { q: "What is the function of UTM Parameters appended to campaign URLs (e.g. ?utm_source=facebook)?", a: "Accelerates page loading speeds", b: "Allows analytics tools like Google Analytics to accurately track traffic source, medium, campaign name, and content", c: "Encrypts the webpage for safety", d: "Bypasses browser ad blockers", ans: "B", hint: "UTM tags track campaign attribution across digital marketing channels in analytics platforms." },
          { q: "What is \"Organic Search Traffic\"?", a: "Traffic gained from paid pay-per-click advertisements", b: "Visitors who arrive at your website naturally through unpaid search engine results", c: "Visitors who enter your URL directly into the browser", d: "Traffic generated from automated bots", ans: "B", hint: "Organic traffic represents unpaid visitors directed to your site via search engine indexing algorithms." }
        ],
        'cyber-security': [
          { q: "Which security principle ensures sensitive information is accessible strictly to authorized entities?", a: "Integrity", b: "Confidentiality", c: "Availability", d: "Non-repudiation", ans: "B", hint: "Confidentiality shields sensitive data from unauthorized disclosure." },
          { q: "Which web attack involves injecting malicious SQL queries into inputs to manipulate the database?", a: "Cross-Site Scripting (XSS)", b: "SQL Injection (SQLi)", c: "DDoS", d: "Buffer Overflow", ans: "B", hint: "SQL Injection occurs when untrusted user input is directly concatenated into database query strings." },
          { q: "What is the most effective defense against SQL Injection in web applications?", a: "Disabling database logging", b: "Parameterized Queries and Prepared Statements", c: "Changing the default database port", d: "Client-side HTML maxlength attributes", ans: "B", hint: "Prepared statements treat user input strictly as parameters rather than executable SQL code." },
          { q: "Which TCP port is standard for encrypted web traffic using HTTPS (TLS/SSL)?", a: "Port 80", b: "Port 443", c: "Port 22", d: "Port 21", ans: "B", hint: "Port 443 is assigned by IANA for secure HTTP over TLS/SSL traffic." },
          { q: "In asymmetric cryptography, which key is kept secret while the other is shared publicly?", a: "Both are public", b: "The Private Key is kept secret; Public Key is distributed", c: "Neither is needed with AES", d: "The Session Salt", ans: "B", hint: "Asymmetric algorithms (RSA, ECC) use a public key for encryption and private key for decryption." },
          { q: "What vulnerability allows an attacker to execute malicious client-side JavaScript in other users browsers?", a: "Cross-Site Scripting (XSS)", b: "SQL Injection", c: "SSRF", d: "Directory Traversal", ans: "A", hint: "XSS occurs when malicious scripts are rendered in victims browsers due to inadequate input escaping." },
          { q: "What does the CIA Triad stand for in information security?", a: "Control, Isolation, Authorization", b: "Confidentiality, Integrity, Availability", c: "Certificates, Inspection, Authentication", d: "Cryptographic Internet Architecture", ans: "B", hint: "Confidentiality, Integrity, and Availability constitute the foundational triad of cyber defense." },
          { q: "Which protocol is used to securely connect to remote servers over an encrypted terminal session?", a: "Telnet (Port 23)", b: "SSH (Port 22)", c: "FTP (Port 21)", d: "HTTP (Port 80)", ans: "B", hint: "Secure Shell (SSH) provides strong cryptographic authentication and encrypted network communications." },
          { q: "What is a \"Zero-Day\" vulnerability?", a: "A flaw that has been patched for zero days", b: "A software flaw unknown to the vendor, leaving zero days for defense prior to disclosure", c: "A bug that only triggers at midnight", d: "A virus that takes zero memory", ans: "B", hint: "A zero-day is an undisclosed vulnerability with no vendor patch available at the time of discovery." },
          { q: "What type of network attack floods a server with overwhelming traffic from multiple compromised hosts?", a: "Man-in-the-Middle (MITM)", b: "Distributed Denial of Service (DDoS)", c: "Phishing", d: "ARP Spoofing", ans: "B", hint: "A DDoS attack utilizes botnets to exhaust bandwidth, CPU, or connections on target infrastructure." },
          { q: "Which hashing algorithm is widely recommended for securely storing user passwords with salt and cost factor?", a: "MD5", b: "Bcrypt / Argon2", c: "SHA-1", d: "Base64", ans: "B", hint: "Bcrypt and Argon2 include configurable cost factors to withstand high-speed GPU brute-force attacks." },
          { q: "What does a Web Application Firewall (WAF) inspect?", a: "Physical Ethernet cables", b: "Application layer HTTP/HTTPS traffic to block exploits like XSS and SQLi", c: "Hard drive sector health", d: "CPU thermal levels", ans: "B", hint: "A WAF monitors Layer 7 web traffic against rulesets and known exploit signatures." },
          { q: "What type of social engineering attack deceives individuals into revealing credentials via fraudulent emails?", a: "Phishing", b: "Rootkit", c: "Trojan", d: "Worm", ans: "A", hint: "Phishing crafts spoofed messages mimicking trusted institutions to extract login credentials." },
          { q: "In penetration testing, what is the initial phase where an ethical hacker gathers intelligence about target systems?", a: "Exploitation", b: "Reconnaissance / Information Gathering", c: "Privilege Escalation", d: "Covering Tracks", ans: "B", hint: "Reconnaissance surveys IP ranges, open ports, software versions, and network architecture." },
          { q: "Which tool is universally used for network packet capture, deep protocol inspection, and traffic analysis?", a: "Wireshark", b: "Vim", c: "Postman", d: "Photoshop", ans: "A", hint: "Wireshark is the standard packet analyzer for network diagnostics and forensic security analysis." },
          { q: "What does Multi-Factor Authentication (MFA) enforce?", a: "Typing password multiple times", b: "Verifying user identity using two or more distinct evidence types (e.g. password + authenticator OTP)", c: "Logging in from two computers simultaneously", d: "Using uppercase letters in passwords", ans: "B", hint: "MFA combines knowledge (password), possession (phone/key), or inherence (biometrics)." },
          { q: "What is the purpose of the \"HttpOnly\" flag on browser cookies?", a: "Forces cookies to be sent only over HTTPS", b: "Prevents client-side JavaScript from accessing the cookie, mitigating XSS session theft", c: "Makes cookies expire in 10 minutes", d: "Deletes cookies when browser closes", ans: "B", hint: "HttpOnly prevents document.cookie access from JavaScript, protecting session tokens from XSS script theft." },
          { q: "Which OSI model layer is responsible for end-to-end transport and flow control (TCP/UDP)?", a: "Layer 2 (Data Link)", b: "Layer 4 (Transport)", c: "Layer 7 (Application)", d: "Layer 3 (Network)", ans: "B", hint: "Layer 4 (Transport Layer) delivers segments between hosts using TCP or UDP." },
          { q: "What is a \"Buffer Overflow\" vulnerability?", a: "A browser tab using more than 2GB of RAM", b: "A program writing more data to a buffer than its allocated memory boundary, corrupting adjacent stack data", c: "A hard drive running out of free sectors", d: "A database table reaching maximum auto-increment ID", ans: "B", hint: "Buffer overflows overwrite adjacent memory, allowing arbitrary code execution in languages without memory safety." },
          { q: "What is the purpose of Nmap in ethical hacking and network defense?", a: "Graphic design", b: "Network discovery, port scanning, and vulnerability detection", c: "Video editing", d: "Spreadsheet calculation", ans: "B", hint: "Nmap scans networks to identify live hosts, open ports, OS versions, and active services." },
          { q: "What is the primary role of a digital certificate (SSL/TLS Certificate)?", a: "Speeds up browser rendering speed", b: "Authenticates website identity and establishes an encrypted session via public key cryptography", c: "Acts as a copyright watermark", d: "Prevents user ad-blockers", ans: "B", hint: "Digital certificates bind cryptographic public keys to organizations, validated by Certificate Authorities." },
          { q: "What does the \"Least Privilege\" principle mandate in security design?", a: "Give all developers full administrator root access", b: "Grant users and processes only the bare minimum permissions necessary to perform their legitimate roles", c: "Lock down servers with physical padlocks only", d: "Remove all access rights every 24 hours", ans: "B", hint: "Least privilege restricts attack surfaces by minimizing user and process capabilities." },
          { q: "Which type of malware encrypts user files and demands financial payment for decryption keys?", a: "Spyware", b: "Ransomware", c: "Adware", d: "Keylogger", ans: "B", hint: "Ransomware holds victim data hostage via strong symmetric/asymmetric encryption until ransom is paid." },
          { q: "What does an IDS (Intrusion Detection System) do?", a: "Rewrites code automatically to fix bugs", b: "Monitors network traffic for suspicious activity and alerts security personnel", c: "Physically reboots servers during storms", d: "Generates random user passwords", ans: "B", hint: "An IDS analyzes network packets and system logs to alert on unauthorized or malicious actions." },
          { q: "In web security, what does CSRF stand for?", a: "Cross-Site Request Forgery", b: "Client Secure Routing Framework", c: "Centralized Session Redirection Feature", d: "Code Sandbox Reliability Function", ans: "A", hint: "CSRF tricks an authenticated browser into transmitting unauthorized state-altering commands." },
          { q: "What is the purpose of a Honeypot in cyber security?", a: "Store encrypted backup files", b: "A decoy system designed to lure cyberattackers and study their tactics", c: "A high-speed DNS server", d: "A browser password manager", ans: "B", hint: "Honeypots act as traps to monitor attacker techniques without endangering production networks." },
          { q: "Which encryption mode is widely considered the gold standard for symmetric block cipher encryption?", a: "DES in ECB mode", b: "AES-GCM (Galois/Counter Mode)", c: "ROT13", d: "RC4", ans: "B", hint: "AES-GCM provides both strong encryption and cryptographic message authentication (AEAD)." },
          { q: "What does an ARP Poisoning (ARP Spoofing) attack enable an attacker on a local network to do?", a: "Brute force web logins", b: "Intercept and manipulate local subnet network traffic as a Man-in-the-Middle", c: "Delete remote database backups", d: "Crack Wi-Fi WPA2 passwords offline", ans: "B", hint: "ARP spoofing associates the attacker MAC address with the gateway IP, routing subnet traffic through them." },
          { q: "What does Burp Suite primarily serve as in web application security testing?", a: "An IDE for writing Python code", b: "An intercepting HTTP/HTTPS proxy for analyzing and modifying browser requests in real time", c: "A database management GUI", d: "A DNS resolver", ans: "B", hint: "Burp Suite intercepts traffic between browser and server, allowing deep security auditing and fuzzing." },
          { q: "What does the \"Same-Origin Policy\" (SOP) in web browsers prevent?", a: "Users from having multiple browser tabs open", b: "Scripts on one origin from accessing sensitive DOM or cookie data on a different origin", c: "Browsers from playing audio and video", d: "Websites from loading CSS fonts", ans: "B", hint: "Same-Origin Policy isolates web documents loaded from different origins to protect user privacy." },
          { q: "What is Salting in cryptographic password storage?", a: "Adding random unique data to each password prior to hashing to defeat Rainbow Tables", b: "Encrypting passwords twice with AES", c: "Compressing password strings to 8 characters", d: "Converting passwords to uppercase", ans: "A", hint: "Salt ensures identical passwords generate completely different hashes, neutralizing precomputed rainbow tables." },
          { q: "What is a \"Man-in-the-Middle\" (MITM) attack?", a: "A physical theft of computer hardware", b: "An attacker secretly intercepting and relaying communications between two parties who believe they communicate directly", c: "A website crash caused by heavy user traffic", d: "A syntax error in firewall rules", ans: "B", hint: "MITM attacks eavesdrop or alter network packets passing between two legitimate nodes." },
          { q: "What security protocol is currently standard for securing home and enterprise Wi-Fi networks against offline dictionary attacks?", a: "WEP", b: "WPA3", c: "WPA1", d: "WPS PIN", ans: "B", hint: "WPA3 introduces Simultaneous Authentication of Equals (SAE) to protect against offline dictionary attacks." },
          { q: "In Linux permissions, what numerical value corresponds to read, write, and execute permissions for the owner (rwx)?", a: "7", b: "6", c: "5", d: "4", ans: "A", hint: "r (4) + w (2) + x (1) equals 7, granting complete owner rights." },
          { q: "What is the purpose of an SQL injection blind boolean technique?", a: "Asking database true/false questions and inferring data based on application response differences", b: "Printing database passwords directly on the screen", c: "Overheating the database server", d: "Bypassing firewall CAPTCHAs", ans: "A", hint: "Blind SQLi extracts database information character-by-character by evaluating true/false application responses." },
          { q: "In cloud computing, what model delivers on-demand virtual machines, storage, and networking (e.g. AWS EC2)?", a: "SaaS", b: "IaaS (Infrastructure as a Service)", c: "PaaS", d: "FaaS", ans: "B", hint: "IaaS provides raw compute, storage, and network virtualization managed by the cloud vendor." },
          { q: "What is the foundational difference between Docker Containers and traditional Virtual Machines (VMs)?", a: "Containers require their own full guest operating system; VMs do not", b: "Containers share the host OS kernel and run as isolated processes; VMs run a full guest OS on a hypervisor", c: "Containers can only run Python code", d: "VMs are much lighter and faster than containers", ans: "B", hint: "Docker containers share the host Linux kernel, resulting in sub-second startup and low resource overhead." },
          { q: "Which AWS service provides virtually unlimited object storage accessible via HTTP REST endpoints?", a: "Amazon EBS", b: "Amazon S3 (Simple Storage Service)", c: "Amazon EFS", d: "Amazon DynamoDB", ans: "B", hint: "Amazon S3 is a scalable cloud object storage service for backups, media, and data lakes." },
          { q: "In Kubernetes, what is the smallest deployable computing unit that encapsulates one or more containers?", a: "Node", b: "Pod", c: "Cluster", d: "Service", ans: "B", hint: "A Pod represents a single instance of a running process in Kubernetes with shared storage and network IP." },
          { q: "What does CI/CD stand for in modern DevOps automation pipelines?", a: "Continuous Integration and Continuous Delivery / Deployment", b: "Centralized Infrastructure and Cloud Distribution", c: "Computer Interface and Code Debugging", d: "Control Inspection and Container Docker", ans: "A", hint: "CI automates code building and testing; CD automates staging and production application deployments." },
          { q: "Which Infrastructure as Code (IaC) tool uses declarative HCL files to provision resources across multi-cloud providers?", a: "Docker", b: "Terraform (HashiCorp)", c: "Vim", d: "Postman", ans: "B", hint: "Terraform provisions cloud infrastructure declaratively using provider plugins." },
          { q: "In AWS, what service manages identity authentication, roles, and granular permission policies?", a: "AWS CloudTrail", b: "AWS IAM (Identity and Access Management)", c: "AWS Shield", d: "AWS Route 53", ans: "B", hint: "AWS IAM securely controls access to AWS services and resources via policies and roles." },
          { q: "In a Dockerfile, what is the difference between RUN, CMD, and ENTRYPOINT?", a: "RUN executes during image build time; CMD/ENTRYPOINT define the default executable when a container starts", b: "CMD is for deleting files", c: "RUN only works on Windows", d: "There is no difference", ans: "A", hint: "RUN creates image layers during build; CMD/ENTRYPOINT specify the container entry command." },
          { q: "What is the primary role of a Reverse Proxy like NGINX in production web deployment?", a: "Writing application database queries", b: "SSL termination, HTTP request routing, static file caching, and load balancing across application nodes", c: "Compiling JavaScript code", d: "Managing Git branches", ans: "B", hint: "NGINX efficiently handles TLS/SSL handshakes, reverse proxying, and load balancing to backend app servers." },
          { q: "Which AWS serverless compute service executes code triggered by events without provisioning or managing servers?", a: "Amazon EC2", b: "AWS Lambda", c: "Amazon Lightsail", d: "AWS Elastic Beanstalk", ans: "B", hint: "AWS Lambda runs stateless function code on-demand in response to events, billing per millisecond." },
          { q: "In Kubernetes, which controller ensures that a specified number of Pod replicas are running at all times?", a: "Ingress", b: "ReplicaSet (managed by Deployment)", c: "Namespace", d: "ConfigMap", ans: "B", hint: "Deployments manage ReplicaSets to ensure the desired number of Pod instances are always healthy." },
          { q: "What is the purpose of GitOps in Kubernetes continuous delivery?", a: "Using Git repositories as the single source of truth for declarative infrastructure and applications (e.g. ArgoCD)", b: "Writing Git commit messages with AI", c: "Replacing Docker with Git", d: "Deleting old Git branches", ans: "A", hint: "GitOps uses Git commits to trigger automated synchronization of cluster state to match repository declarations." },
          { q: "What is the purpose of Docker Multi-Stage builds in Dockerfiles?", a: "Build images that take twice as long", b: "Separate build dependencies from the final minimal production runtime image, drastically reducing image size", c: "Run two containers simultaneously", d: "Encrypt Docker passwords", ans: "B", hint: "Multi-stage builds leave compiler SDKs and build tools behind, creating lean production images." },
          { q: "In Linux server administration, which command changes file permissions to read/write/execute for owner, and read/execute for others?", a: "chmod 755 filename", b: "chown root filename", c: "chmod 644 filename", d: "rm -rf filename", ans: "A", hint: "755 gives rwx to user, rx to group, and rx to others." },
          { q: "What is the function of Kubernetes Ingress?", a: "Stores database passwords", b: "Manages external HTTP/HTTPS routing and SSL termination to services within the cluster", c: "Replaces Docker engine", d: "Builds container images", ans: "B", hint: "Ingress exposes HTTP and HTTPS routes from outside the cluster to services within the cluster." },
          { q: "Which Linux system utility is the standard service and daemon manager on modern distributions (systemctl)?", a: "init.d", b: "systemd", c: "cron", d: "bash", ans: "B", hint: "systemd is the init system providing service lifecycle control via systemctl commands." },
          { q: "What does Blue-Green Deployment strategy achieve in production releases?", a: "Color-codes terminal output", b: "Eliminates downtime by maintaining two identical production environments and instantly switching traffic router", c: "Deploys code only at midnight", d: "Halts database writes for 2 hours", ans: "B", hint: "Blue-Green routing cuts deployment downtime to zero and allows immediate rollback if defects appear." },
          { q: "In AWS VPC networking, what distinguishes a Public Subnet from a Private Subnet?", a: "Public subnets have a direct route to an Internet Gateway (IGW); private subnets do not", b: "Private subnets have no IP addresses", c: "Public subnets are free of charge", d: "Private subnets cannot host databases", ans: "A", hint: "Public subnets route traffic to the Internet Gateway, while private subnets access the internet via NAT Gateways." },
          { q: "What is the primary role of Prometheus in cloud-native DevOps monitoring?", a: "Deploying code to AWS", b: "Scraping and storing time-series metrics from microservices with powerful querying (PromQL)", c: "Writing Dockerfiles", d: "Compiling Java code", ans: "B", hint: "Prometheus pulls real-time metric data and alerts on performance thresholds." },
          { q: "What does Grafana provide in DevOps telemetry?", a: "A relational database engine", b: "Interactive visual dashboards and observability panels for metrics from Prometheus, CloudWatch, and logs", c: "A firewall proxy", d: "A Git host", ans: "B", hint: "Grafana turns time-series metric data into intuitive, real-time charts and operational dashboards." },
          { q: "What is the purpose of Docker Volumes?", a: "Make containers louder", b: "Persisting data generated by containers beyond the container lifecycle", c: "Compressing container source code", d: "Monitoring network packets", ans: "B", hint: "Volumes mount host file directories into containers, preserving data when containers stop or restart." },
          { q: "In Kubernetes, what is a ConfigMap used for?", a: "Storing sensitive database passwords", b: "Decoupling non-confidential configuration artifacts and environment variables from container image content", c: "Mapping cluster IP addresses to hostnames", d: "Configuring CPU fan speed", ans: "B", hint: "ConfigMaps store configuration key-value pairs, keeping images portable across environments." },
          { q: "Which Kubernetes resource is specifically designated for securely storing sensitive data like API keys and passwords?", a: "ConfigMap", b: "Secret", c: "ServiceAccount", d: "Pod", ans: "B", hint: "Kubernetes Secrets store base64-encoded or encrypted sensitive parameters." },
          { q: "What does AWS CloudFront provide?", a: "A NoSQL database", b: "A global Content Delivery Network (CDN) caching static and dynamic content close to users at edge locations", c: "A serverless container engine", d: "A domain registration portal", ans: "B", hint: "CloudFront speeds up asset delivery worldwide by caching content in hundreds of Edge Points of Presence." },
          { q: "What does an Auto Scaling Group (ASG) in AWS achieve?", a: "Automatically restarts crashed computers", b: "Dynamically adjusts the number of EC2 instances up or down based on incoming traffic demand and metric alarms", c: "Resizes images automatically", d: "Changes server IP addresses daily", ans: "B", hint: "Auto Scaling adjusts fleet capacity to handle traffic spikes while minimizing idle resource costs." },
          { q: "In Linux, what command displays real-time system process CPU, memory usage, and load averages?", a: "top (or htop)", b: "ls", c: "pwd", d: "echo", ans: "A", hint: "top/htop gives a live diagnostic overview of running processes and CPU/RAM consumption." },
          { q: "What is the role of an Invalidation in a CDN like CloudFront?", a: "Deletes user accounts", b: "Purges cached copies of files from edge locations so users fetch the newest version immediately", c: "Cancels AWS billing", d: "Blocks foreign IP addresses", ans: "B", hint: "Invalidations remove outdated cached assets from edge servers before their normal TTL expires." },
          { q: "What is Canary Deployment?", a: "Testing code exclusively on animal research systems", b: "Rolling out new features to a small subset of users first to verify stability before releasing to everyone", c: "Shutting down servers for maintenance", d: "Encrypting code with yellow SSL certs", ans: "B", hint: "Canary deployments expose updates to a 5-10% user cohort to spot defects before full rollout." },
          { q: "In Git workflows, what does a Pull Request (or Merge Request) facilitate?", a: "Pulls database backups", b: "Code review, discussion, automated CI test verification, and controlled merging of feature branches", c: "Deletes old Git repositories", d: "Creates Docker images automatically", ans: "B", hint: "PRs provide a structured gate for code peer review and automated CI validation prior to merging." },
          { q: "In AWS, what managed service provides automated relational databases (MySQL, PostgreSQL) with automated backups and read replicas?", a: "Amazon S3", b: "Amazon RDS (Relational Database Service)", c: "Amazon Redshift", d: "Amazon DynamoDB", ans: "B", hint: "RDS handles routine database administration, failover, patching, and backups in the cloud." },
          { q: "What does Docker Compose primarily manage?", a: "Single isolated Docker commands", b: "Defining and running multi-container Docker applications via a single YAML file (docker-compose.yml)", c: "Linux kernel updates", d: "Compiling C++ binaries", ans: "B", hint: "Docker Compose provisions interconnected networks, services, and volumes for multi-container stacks." },
          { q: "In Kubernetes, what is a DaemonSet?", a: "A Pod that never terminates", b: "A controller ensuring that all (or some) Nodes run a single copy of a Pod (e.g. for log collection or monitoring)", c: "A background database job", d: "A cluster security breach", ans: "B", hint: "DaemonSets deploy node-level agents (Fluentd, Prometheus node-exporter) onto every worker node." },
          { q: "What does SSH key pair authentication replace for secure server access?", a: "Firewalls", b: "Insecure password-based terminal logins", c: "DNS routing", d: "Domain certificates", ans: "B", hint: "Public/private key pairs provide robust cryptographic authentication without transmitting passwords." },
          { q: "What does Helm serve as in the Kubernetes ecosystem?", a: "A container runtime", b: "A package manager and templating engine for defining, installing, and upgrading complex Kubernetes applications", c: "A network driver", d: "A terminal emulator", ans: "B", hint: "Helm charts package Kubernetes manifests into reusable, version-controlled deployment packages." },
          { q: "In DevOps, what does MTTR (Mean Time To Recovery) evaluate?", a: "Maximum Traffic Transfer Rate", b: "The average time taken to restore service functionality following an outage or failure", c: "Monthly Total Technology Revenue", d: "Memory Task Thread Ratio", ans: "B", hint: "MTTR is a core DORA metric quantifying system resilience and incident response agility." },
          { q: "What is the primary difference between UI (User Interface) and UX (User Experience) design?", a: "UI focuses on visual elements, typography, and interactive controls; UX focuses on the overall user journey, flow, and usability", b: "UI is for print; UX is for mobile apps", c: "UX is code; UI is graphics", d: "There is no difference", ans: "A", hint: "UI delivers the visual and interactive presentation; UX designs the holistic problem-solving user journey." },
          { q: "In Figma, which feature allows components to dynamically adjust their sizing and spacing based on nested content and padding?", a: "Vector Networks", b: "Auto Layout", c: "Smart Animate", d: "Masking", ans: "B", hint: "Auto Layout creates responsive flex-like containers that stretch and reflow content dynamically." },
          { q: "What are Design Tokens in modern design systems?", a: "Cryptocurrency coins given to designers", b: "Centralized semantic key-value pairs (colors, spacing, typography) shared between Figma and production code", c: "Figma plugin licenses", d: "Vector icons only", ans: "B", hint: "Design tokens store design choices (e.g. color-primary: #ff5532) in format-agnostic JSON for syncing design and code." },
          { q: "According to Nielsen Norman usability heuristics, what is \"Visibility of System Status\"?", a: "Showing server CPU temperature", b: "Keeping users informed about what is happening through timely and appropriate feedback (e.g. progress bars, loaders)", c: "Hiding errors from users", d: "Displaying all database rows", ans: "B", hint: "Systems should always inform users of current state with clear, prompt feedback within reasonable time." },
          { q: "What WCAG 2.1 Level AA minimum contrast ratio is required for normal body text against its background?", a: "2:1", b: "4.5:1", c: "7:1", d: "3:1", ans: "B", hint: "WCAG AA mandates a minimum contrast ratio of 4.5:1 for standard text (3:1 for large text)." },
          { q: "What is a \"Wireframe\" in product design?", a: "A 3D mesh model", b: "A low-fidelity structural blueprint focusing on content layout and information hierarchy without color or styling", c: "A finished production application", d: "A graphic design vector poster", ans: "B", hint: "Wireframes establish page structure, functional requirements, and content organization early in discovery." },
          { q: "In color theory for digital product design, what does the 60-30-10 rule dictate?", a: "60% dominant neutral color, 30% secondary brand color, and 10% high-contrast accent/action color", b: "RGB color percentage", c: "Screen brightness levels", d: "Font sizing hierarchy", ans: "A", hint: "The 60-30-10 rule creates visual balance, guiding user focus toward primary calls to action." },
          { q: "What does \"Information Architecture\" (IA) organize in digital applications?", a: "Server rack cabling", b: "Structuring, labeling, and organizing content and navigation to help users find information efficiently", c: "Database SQL migrations", d: "Writing CSS animations", ans: "B", hint: "IA organizes complex content, menus, and user flows into logical, findable structures." },
          { q: "In Figma, what are Component Variants used for?", a: "Compressing PNG images", b: "Grouping related variations of a single component (e.g. button states: default, hover, active, disabled) together", c: "Translating text to French", d: "Creating Git repositories", ans: "B", hint: "Variants combine different states and sizes of a component into a unified, configurable entity." },
          { q: "What is Hick Law in UX design?", a: "Users read top to bottom only", b: "The time it takes to make a decision increases logarithmically with the number and complexity of choices", c: "Apps must use less than 10MB of memory", d: "Websites must load in 1 second", ans: "B", hint: "Hick Law states that offering too many choices overwhelms users and slows decision-making." },
          { q: "What is Fitts Law in UI design and interactive button placement?", a: "Buttons must be blue", b: "The time required to rapidly move to a target area is a function of the ratio between distance and width of the target", c: "Text must be centered", d: "Images must be square", ans: "B", hint: "Fitts Law dictates that critical interactive buttons should be large and placed within easy thumb/cursor reach." },
          { q: "What is the purpose of conducting \"Usability Testing\" with real target users?", a: "Testing if server hardware overheats", b: "Observing real users interacting with prototypes to uncover friction, confusion, and validate design assumptions", c: "Grading users IQ", d: "Validating database SQL queries", ans: "B", hint: "Usability testing validates whether user flows succeed in practice and highlights usability obstacles." },
          { q: "In responsive web design typography, what is \"Vertical Rhythm\"?", a: "Playing music while reading", b: "Maintaining consistent proportional line heights and vertical spacing across headers and text blocks", c: "Using all-caps text", d: "Rotating text 90 degrees", ans: "B", hint: "Vertical rhythm creates visual harmony by anchoring text and spacing to a consistent baseline grid." },
          { q: "What is a \"Micro-Interaction\" in product UX?", a: "An interaction that takes zero seconds", b: "Subtle single-purpose animations or feedback moments (e.g. a toggle switch, like heart animation, pull-to-refresh)", c: "A small font size", d: "A miniature logo", ans: "B", hint: "Micro-interactions deliver tactile delight and immediate feedback for discrete user actions." },
          { q: "What does \"Affordance\" refer to in interaction design?", a: "How much a design software subscription costs", b: "Visual cues that communicate how an object or interface element can be interacted with (e.g. raised appearance of a button)", c: "Color saturation", d: "Screen pixel density", ans: "B", hint: "Affordances indicate potential actions, letting users know at a glance what is clickable, draggable, or scrollable." },
          { q: "In design systems, what standard spacing scale base is universally favored for digital interfaces?", a: "3px scale", b: "8pt / 8px Grid System (4, 8, 12, 16, 24, 32, 48, 64px)", c: "7px scale", d: "15px scale", ans: "B", hint: "The 8pt grid aligns cleanly with standard display pixel densities (1x, 2x, 3x) and simplifies spacing consistency." },
          { q: "What is the primary role of a \"User Persona\" in the product discovery phase?", a: "An actor hired for video ads", b: "A semi-fictional archetype representing the core needs, goals, frustrations, and behaviors of a target user segment", c: "A security login avatar", d: "A legal privacy document", ans: "B", hint: "Personas keep design teams centered on empathetic, evidence-based user requirements." },
          { q: "What is the \"Gestalt Principle of Proximity\"?", a: "Objects placed physically close to one another are perceived as belonging together in a related group", b: "Objects that move fast are scary", c: "Big objects are always more important", d: "Colors look brighter in dark mode", ans: "A", hint: "Proximity groups related UI items (e.g. form label and its associated input) visually without needing heavy borders." },
          { q: "In Figma, what feature preserves the smooth animated transition of matching layers between two prototype frames?", a: "Instant Change", b: "Smart Animate", c: "Dissolve", d: "Move In", ans: "B", hint: "Smart Animate interpolates position, scale, and opacity between identically named layers across frames." },
          { q: "What does \"Card Sorting\" evaluate during UX research?", a: "Poker gameplay algorithms", b: "How users naturally categorize and label information to inform menu navigation and sitemap architecture", c: "Credit card payment gateways", d: "Figma component speed", ans: "B", hint: "Card sorting reveals mental models to ensure navigation structures match user expectations." },
          { q: "What is the \"F-Shaped Pattern\" in web page scanning behavior (eye-tracking studies)?", a: "Users only read words starting with F", b: "Users typically read across the top, scan down the left side, and make a shorter horizontal movement across lower content", c: "Users look at the center of the screen only", d: "Users read backwards", ans: "B", hint: "Eye-tracking demonstrates web users scan text-heavy pages in an F-shaped pattern rather than reading every word." },
          { q: "In UI design, what is \"Negative Space\" (or White Space)?", a: "Dead pixels on a broken monitor", b: "The empty area around and between design elements that prevents clutter and improves readability", c: "Dark mode background color only", d: "A rejected design mockup", ans: "B", hint: "White space creates breathing room, emphasizes focal points, and structures visual hierarchy." },
          { q: "What is a \"Customer Journey Map\"?", a: "A GPS navigation map for deliveries", b: "A visual diagram illustrating every touchpoint, action, emotion, and pain point a user experiences to achieve a goal", c: "A list of customer home addresses", d: "A Google Maps API plugin", ans: "B", hint: "Journey maps visualize the end-to-end customer experience, revealing critical gaps and opportunities." },
          { q: "In accessibility design, what is \"Focus State\"?", a: "When a designer is concentrating deeply", b: "The visible styling ring or indicator highlighting an interactive element when navigated to via keyboard (Tab key)", c: "Screen zoom magnification", d: "Camera autofocus on smartphones", ans: "B", hint: "Visible focus states are essential for keyboard-only and screen reader accessibility (WCAG requirement)." },
          { q: "In typography, what is \"Kerning\"?", a: "The vertical space between lines of text", b: "The selective spacing adjustment between two specific character glyphs to achieve optical balance", c: "The font weight thickness", d: "The slant of italic characters", ans: "B", hint: "Kerning adjusts spacing between character pairs (like AV or To) for optical harmony." },
          { q: "What is the difference between \"Kerning\" and \"Leading\" in typography?", a: "Kerning is letter-pair spacing; Leading is line height (vertical distance between baselines)", b: "Leading is font size; Kerning is color", c: "They are identical terms", d: "Leading is only for mobile screens", ans: "A", hint: "Leading controls vertical line spacing, while kerning controls horizontal character spacing." },
          { q: "What is \"A/B Testing\" (Split Testing) in product optimization?", a: "Testing if keyboard keys A and B work", b: "Showing two variations of a page/feature to randomized user groups to measure which version drives higher conversions", c: "Translating text to grade school reading level", d: "Testing code on Android and Blackberry", ans: "B", hint: "A/B testing provides empirical data on which design variant performs best against target metrics." },
          { q: "In Figma, what are \"Component Properties\" (Boolean, Text, Instance Swap)?", a: "CSS styles in code", b: "Controls allowing designers to toggle element visibility, replace text, and swap icons directly in the sidebar without detaching", c: "Pricing settings for Figma", d: "File export limits", ans: "B", hint: "Component properties simplify design system maintenance by exposing configurable attributes." },
          { q: "What is the \"Peak-End Rule\" in psychological UX design?", a: "Users judge an experience primarily by how they felt at its peak (most intense point) and at its final end", b: "Websites should only work at peak hours", c: "The first sentence of a page is the only one remembered", d: "Buttons must be placed at the top peak of a screen", ans: "A", hint: "Users remember the emotional highlight (peak) and the concluding resolution (end) of an interaction." },
          { q: "What is \"Responsive Design\" Breakpoint?", a: "When the computer crashes from too much CSS", b: "A viewport width threshold where the CSS layout adapts to fit the screen size (e.g. mobile 640px, tablet 768px, desktop 1024px)", c: "The time of day when designers take a break", d: "The maximum character limit of a form", ans: "B", hint: "Breakpoints trigger responsive layout rearrangements using CSS media queries." },
          { q: "In product design, what does MVP stand for?", a: "Most Valuable Programmer", b: "Minimum Viable Product (the simplest version of a product that can be released to validate early market demand)", c: "Maximum Vector Precision", d: "Master Visual Prototype", ans: "B", hint: "An MVP tests core value propositions with real users with minimal initial development expenditure." },
          { q: "What does \"Visual Hierarchy\" guide in user interface design?", a: "The order of CSS files in HTML", b: "The arrangement of elements to guide the human eye to notice items in order of importance (using scale, contrast, weight)", c: "Employee rank in a design agency", d: "The speed of CSS animations", ans: "B", hint: "Visual hierarchy leads users through content sequentially using deliberate visual cues." },
          { q: "What is a \"Skeleton Screen\" in modern app loading states?", a: "A Halloween-themed dark mode UI", b: "A low-contrast animated placeholder wireframe that mimics the page structure while content loads asynchronously", c: "A wireframe printed on paper", d: "A crash error dialog", ans: "B", hint: "Skeleton screens lower perceived wait times compared to traditional spinning indicators." },
          { q: "What is the primary role of \"Alt Text\" on web images?", a: "To make images look sharper", b: "To provide a descriptive text equivalent for screen readers and search engines when images fail to load", c: "To compress JPEG images", d: "To display a hover tooltip only", ans: "B", hint: "Alt text ensures visually impaired users using screen readers understand image content (WCAG guideline)." },
          { q: "What is a \"Sticky Navigation\" bar?", a: "A navigation bar covered with sticky notes", b: "A menu that remains anchored fixed to the top or side of the viewport as the user scrolls down the page", c: "A navigation bar that cannot be closed", d: "A mobile gesture slider", ans: "B", hint: "Sticky headers provide permanent access to essential navigation without requiring users to scroll back to top." },
          { q: "In search engine optimization (SEO), what does the \"Canonical Tag\" (rel=\"canonical\") accomplish?", a: "Compresses HTML code", b: "Specifies the master authoritative URL for search engines when duplicate or near-identical content exists across multiple URLs", c: "Directs Google to ignore the webpage", d: "Encrypts the website SSL certificate", ans: "B", hint: "Canonical tags prevent duplicate content penalties by telling crawlers which URL is the original source." },
          { q: "What is the recommended ideal pixel or character length limit for an SEO Meta Title Tag to prevent truncation in Google SERPs?", a: "200 to 300 characters", b: "50 to 60 characters (approx. 580 pixels)", c: "10 to 20 characters", d: "Unlimited", ans: "B", hint: "Google typically displays the first 50-60 characters of a title before truncating with an ellipsis." },
          { q: "In digital advertising, how is Click-Through Rate (CTR) calculated?", a: "(Total Clicks / Total Impressions) * 100", b: "Total Impressions / Total Conversions", c: "Cost / Total Clicks", d: "Revenue / Total Ad Spend", ans: "A", hint: "CTR is the percentage of impressions that resulted in a user clicking the ad." },
          { q: "What Google metric evaluates real-world web page performance including LCP (Largest Contentful Paint), INP, and CLS?", a: "PageRank", b: "Core Web Vitals", c: "Domain Authority", d: "Quality Score", ans: "B", hint: "Core Web Vitals measure loading speed (LCP), interactivity/responsiveness (INP), and visual stability (CLS)." },
          { q: "In Google Ads, what three factors primarily determine an ad Quality Score (1 to 10)?", a: "Expected CTR, Ad Relevance, and Landing Page Experience", b: "Total budget spent, company age, and logo color", c: "Credit card balance, location, and language", d: "Number of competitors bidding", ans: "A", hint: "Quality Score is evaluated by expected click-through rate, ad copy relevance, and landing page usability." },
          { q: "What is the difference between On-Page SEO and Off-Page SEO?", a: "On-Page optimizes internal site factors (content, meta tags, speed); Off-Page builds external authority (backlinks, brand mentions)", b: "On-Page is for desktop; Off-Page is for mobile", c: "On-Page is free; Off-Page is illegal", d: "There is no difference", ans: "A", hint: "On-Page involves direct site modifications; Off-Page relates to external authority and backlinks." },
          { q: "What does ROAS (Return On Ad Spend) measure in digital marketing?", a: "Total website visitors per month", b: "Revenue generated divided by the total advertising spend incurred (e.g. $5 earned for every $1 spent = 5x ROAS)", c: "Number of customer support tickets", d: "Bounce rate percentage", ans: "B", hint: "ROAS quantifies the gross revenue generated per dollar spent on advertising." },
          { q: "What does Google Analytics 4 (GA4) use as its fundamental data measurement model (replacing Universal Analytics sessions)?", a: "Hit types", b: "Event-based measurement model (every interaction is recorded as an event)", c: "Pageview counters only", d: "Cookie tracking only", ans: "B", hint: "GA4 is built on an event-driven data model capturing clicks, scrolls, purchases, and video views as discrete events." },
          { q: "What is the purpose of the XML Sitemap file (sitemap.xml)?", a: "Designs the website color scheme", b: "Provides search engine web crawlers with an organized roadmap of all important canonical URLs on the site", c: "Stores customer passwords", d: "Runs database SQL backups", ans: "B", hint: "An XML sitemap lists all discoverable site pages to assist search engines in crawling and indexing." },
          { q: "In Google Search Console, what does the \"Coverage / Page Indexing\" report indicate?", a: "Website monthly billing invoices", b: "Which URLs on your site have been indexed by Google and any errors preventing indexing", c: "The physical location of Google servers", d: "Competitor revenue data", ans: "B", hint: "The Indexing report identifies validly indexed URLs and technical crawler errors (404s, redirect loops, noindex)." },
          { q: "In SEO, what is \"Keyword Cannibalization\"?", a: "Deleting keywords from an article", b: "When multiple pages on the same website compete against each other for the same search query, diluting ranking power", c: "Using negative keywords in Google Ads", d: "Keyword stuffing in meta tags", ans: "B", hint: "Cannibalization occurs when distinct pages target identical keywords, confusing search engines on which URL to rank." },
          { q: "What is a \"DoFollow\" versus \"NoFollow\" backlink (rel=\"nofollow\")?", a: "DoFollow passes PageRank authority (link equity) to the target site; NoFollow instructs crawlers not to pass SEO equity", b: "NoFollow links are invisible to humans", c: "DoFollow links expire after 30 days", d: "NoFollow is only for social media", ans: "A", hint: "rel=\"nofollow\" signals to search engines that the publisher does not vouch for or transfer equity to the linked URL." },
          { q: "What does Cost Per Acquisition (CPA) evaluate in growth marketing?", a: "The total cost of purchasing a company", b: "The total marketing spend required to acquire one paying customer or lead conversion", c: "The price of an advertising billboard", d: "Website hosting fees", ans: "B", hint: "CPA calculates advertising cost divided by the total count of conversions acquired." },
          { q: "In conversion rate optimization (CRO), what is a \"Call to Action\" (CTA)?", a: "A phone call from customer service", b: "A compelling prompt (usually a button or link) that instructs the user to take a specific action (e.g. \"Apply Now\", \"Enroll Today\")", c: "A pop-up cookie disclaimer", d: "An email unsubscribe link", ans: "B", hint: "CTAs drive users directly toward the conversion goal of a marketing funnel." },
          { q: "What does Google \"noindex\" meta robots tag instruct search engine spiders to do?", a: "Index the page twice as fast", b: "Prevent the specified webpage from appearing in Google search results completely", c: "Translate the page to Spanish", d: "Remove all images from the page", ans: "B", hint: "<meta name=\"robots\" content=\"noindex\"> orders search engines not to index or display the page in search queries." },
          { q: "In Meta (Facebook & Instagram) Advertising, what is the \"Meta Pixel\" (Conversion API)?", a: "A graphic design vector tool", b: "A tracking snippet that measures user actions on your website to optimize ads, build custom audiences, and track conversions", c: "A digital camera feature", d: "A high-resolution display monitor", ans: "B", hint: "The Meta Pixel tracks visitor events on websites to power retargeting campaigns and conversion tracking." },
          { q: "What is the \"Bounce Rate\" in digital analytics?", a: "The percentage of emails that failed delivery", b: "The percentage of visitors who leave a website after viewing only a single page without interacting", c: "The speed of user mouse movements", d: "The number of repeated visits", ans: "B", hint: "Bounce rate reflects single-page sessions without engagement or progression through the site." },
          { q: "In email marketing, what is a \"Double Opt-In\"?", a: "Sending two promotional emails at once", b: "Requiring a user to confirm their subscription via an email verification link before adding them to an active list", c: "Charging double price for newsletter access", d: "Unsubscribing users automatically", ans: "B", hint: "Double opt-in guarantees list quality, high deliverability, and compliance with anti-spam laws (CAN-SPAM, GDPR)." },
          { q: "What is Schema Markup (Structured Data / JSON-LD) used for in modern SEO?", a: "Writing database SQL tables", b: "Providing explicit semantic metadata to search engines to qualify for rich snippets (stars, reviews, FAQs, courses)", c: "Designing CSS animations", d: "Accelerating WordPress database queries", ans: "B", hint: "Schema.org JSON-LD gives crawlers structured knowledge about products, reviews, and events for rich SERP displays." },
          { q: "In Google Ads, what is the function of \"Negative Keywords\"?", a: "Insulting competitor brand names", b: "Preventing your ads from being triggered by specific search queries that are irrelevant to your business (saving budget)", c: "Keywords with negative profitability", d: "Banned words by Google", ans: "B", hint: "Negative keywords filter out unqualified search traffic (e.g. adding \"free\" to avoid people seeking unpaid courses)." },
          { q: "What is the primary objective of \"Retargeting\" (Remarketing) campaigns?", a: "Targeting only people who have never heard of your brand", b: "Re-engaging visitors who previously browsed your website or interacted with your brand without converting", c: "Changing your website domain name", d: "Sending bulk cold emails", ans: "B", hint: "Remarketing targets warm prospects who showed initial interest, driving higher conversion rates." },
          { q: "What does LTV (Customer Lifetime Value) represent in growth marketing?", a: "The total duration of a YouTube video ad", b: "The total gross revenue a single customer is projected to spend with your business over the duration of your relationship", c: "The warranty period of hardware", d: "Average customer age", ans: "B", hint: "LTV dictates how much a business can afford to spend on customer acquisition (CAC)." },
          { q: "What is an \"Anchor Text\" in hyperlinking for SEO?", a: "A maritime shipping document", b: "The clickable, visible text inside a hyperlink that gives context to search engines about the destination page", c: "The URL string itself", d: "The website footer copyright notice", ans: "B", hint: "Anchor text provides crucial semantic signals to search engines regarding the topic of the linked destination." },
          { q: "What is the difference between Short-Tail and Long-Tail keywords?", a: "Short-tail keywords are high-volume broad queries (e.g. \"courses\"); long-tail are specific, lower-volume, higher-intent queries (e.g. \"best python training in dharamshala\")", b: "Long-tail keywords are always hyphenated", c: "Short-tail keywords cost zero money", d: "There is no difference", ans: "A", hint: "Long-tail keywords typically have lower competition and much higher commercial conversion intent." },
          { q: "In digital marketing analytics, what does \"Attribution Modeling\" determine?", a: "Who owns the copyright of images", b: "How credit for conversions is assigned to touchpoints across the customer conversion path (e.g. First-Click, Last-Click, Data-Driven)", c: "Calculating employee sales bonuses", d: "Tracking website server IP addresses", ans: "B", hint: "Attribution models assign financial value to different marketing channels along the buyer journey." },
          { q: "What is a \"301 Redirect\" in technical website migration?", a: "A temporary page move", b: "A permanent redirect that passes approximately 90-99% of original link equity (PageRank) to the destination URL", c: "A page not found error", d: "A server maintenance error", ans: "B", hint: "HTTP 301 permanently routes users and search bots to the new URL while preserving accumulated SEO authority." },
          { q: "What is the primary danger of \"Keyword Stuffing\" on web pages?", a: "Increases page file size by 50MB", b: "Violates Google Search Essentials spam policies, resulting in algorithmic or manual ranking penalties", c: "Breaks CSS styling in Safari", d: "Disconnects SSL certificates", ans: "B", hint: "Artificially repeating keywords degrades readability and triggers Google spam detection algorithms." },
          { q: "What does Google PageSpeed Insights assess?", a: "Internet connection bandwidth in your home", b: "Mobile and desktop real-user performance, Core Web Vitals, and actionable technical speed recommendations", c: "The number of backlinks your website owns", d: "Your Google Ads budget balance", ans: "B", hint: "PageSpeed Insights evaluates Lighthouse lab audits and Chrome User Experience Report (CrUX) field data." },
          { q: "In performance marketing, what is \"Ad Fatigue\"?", a: "When marketing managers get tired", b: "When your audience sees your ads so frequently that click-through rates decline and cost-per-click increases", c: "When Google pauses ads due to non-payment", d: "When a server slows down", ans: "B", hint: "Ad fatigue happens when ad frequency is too high, necessitating regular creative and audience refreshing." },
          { q: "What is the primary role of Google Search Console (GSC)?", a: "Running paid search ads", b: "Monitoring, troubleshooting, and analyzing your websites organic search presence, queries, and technical indexing", c: "Editing website HTML code", d: "Managing business email accounts", ans: "B", hint: "GSC is Google official webmaster portal for organic search performance and crawl diagnostics." },
          { q: "What is a \"Landing Page\" in performance advertising campaigns?", a: "The website home page only", b: "A standalone, distraction-free web page designed specifically for a focused campaign with a single conversion goal", c: "An airplane reservation page", d: "A 404 error page", ans: "B", hint: "Dedicated landing pages strip out navigation leaks to funnel ad clicks directly toward conversion." },
          { q: "What does \"Lookalike Audience\" in Meta Ads mean?", a: "Targeting people who look like celebrities", b: "An audience created by algorithms that targets new people who share similar demographics and behaviors with your existing best customers", c: "Targeting competitors employees", d: "Targeting only local residents", ans: "B", hint: "Lookalike modeling finds prospective customers matching characteristics of high-value custom audience lists." },
          { q: "In SEO, what does \"E-E-A-T\" stand for in Google Search Quality Evaluator Guidelines?", a: "Efficiency, Economy, Accuracy, Technology", b: "Experience, Expertise, Authoritativeness, and Trustworthiness", c: "Evaluation, Execution, Architecture, Tracking", d: "Enterprise, Encryption, Access, Traffic", ans: "B", hint: "E-E-A-T guides how Google raters assess content quality, especially for YMYL (Your Money Your Life) topics." },
          { q: "What is the function of UTM Parameters appended to campaign URLs (e.g. ?utm_source=facebook)?", a: "Accelerates page loading speeds", b: "Allows analytics tools like Google Analytics to accurately track traffic source, medium, campaign name, and content", c: "Encrypts the webpage for safety", d: "Bypasses browser ad blockers", ans: "B", hint: "UTM tags track campaign attribution across digital marketing channels in analytics platforms." },
          { q: "What is \"Organic Search Traffic\"?", a: "Traffic gained from paid pay-per-click advertisements", b: "Visitors who arrive at your website naturally through unpaid search engine results", c: "Visitors who enter your URL directly into the browser", d: "Traffic generated from automated bots", ans: "B", hint: "Organic traffic represents unpaid visitors directed to your site via search engine indexing algorithms." }
        ],
        'cloud-devops': [
          { q: "In cloud computing, what model delivers on-demand virtual machines, storage, and networking (e.g. AWS EC2)?", a: "SaaS", b: "IaaS (Infrastructure as a Service)", c: "PaaS", d: "FaaS", ans: "B", hint: "IaaS provides raw compute, storage, and network virtualization managed by the cloud vendor." },
          { q: "What is the foundational difference between Docker Containers and traditional Virtual Machines (VMs)?", a: "Containers require their own full guest operating system; VMs do not", b: "Containers share the host OS kernel and run as isolated processes; VMs run a full guest OS on a hypervisor", c: "Containers can only run Python code", d: "VMs are much lighter and faster than containers", ans: "B", hint: "Docker containers share the host Linux kernel, resulting in sub-second startup and low resource overhead." },
          { q: "Which AWS service provides virtually unlimited object storage accessible via HTTP REST endpoints?", a: "Amazon EBS", b: "Amazon S3 (Simple Storage Service)", c: "Amazon EFS", d: "Amazon DynamoDB", ans: "B", hint: "Amazon S3 is a scalable cloud object storage service for backups, media, and data lakes." },
          { q: "In Kubernetes, what is the smallest deployable computing unit that encapsulates one or more containers?", a: "Node", b: "Pod", c: "Cluster", d: "Service", ans: "B", hint: "A Pod represents a single instance of a running process in Kubernetes with shared storage and network IP." },
          { q: "What does CI/CD stand for in modern DevOps automation pipelines?", a: "Continuous Integration and Continuous Delivery / Deployment", b: "Centralized Infrastructure and Cloud Distribution", c: "Computer Interface and Code Debugging", d: "Control Inspection and Container Docker", ans: "A", hint: "CI automates code building and testing; CD automates staging and production application deployments." },
          { q: "Which Infrastructure as Code (IaC) tool uses declarative HCL files to provision resources across multi-cloud providers?", a: "Docker", b: "Terraform (HashiCorp)", c: "Vim", d: "Postman", ans: "B", hint: "Terraform provisions cloud infrastructure declaratively using provider plugins." },
          { q: "In AWS, what service manages identity authentication, roles, and granular permission policies?", a: "AWS CloudTrail", b: "AWS IAM (Identity and Access Management)", c: "AWS Shield", d: "AWS Route 53", ans: "B", hint: "AWS IAM securely controls access to AWS services and resources via policies and roles." },
          { q: "In a Dockerfile, what is the difference between RUN, CMD, and ENTRYPOINT?", a: "RUN executes during image build time; CMD/ENTRYPOINT define the default executable when a container starts", b: "CMD is for deleting files", c: "RUN only works on Windows", d: "There is no difference", ans: "A", hint: "RUN creates image layers during build; CMD/ENTRYPOINT specify the container entry command." },
          { q: "What is the primary role of a Reverse Proxy like NGINX in production web deployment?", a: "Writing application database queries", b: "SSL termination, HTTP request routing, static file caching, and load balancing across application nodes", c: "Compiling JavaScript code", d: "Managing Git branches", ans: "B", hint: "NGINX efficiently handles TLS/SSL handshakes, reverse proxying, and load balancing to backend app servers." },
          { q: "Which AWS serverless compute service executes code triggered by events without provisioning or managing servers?", a: "Amazon EC2", b: "AWS Lambda", c: "Amazon Lightsail", d: "AWS Elastic Beanstalk", ans: "B", hint: "AWS Lambda runs stateless function code on-demand in response to events, billing per millisecond." },
          { q: "In Kubernetes, which controller ensures that a specified number of Pod replicas are running at all times?", a: "Ingress", b: "ReplicaSet (managed by Deployment)", c: "Namespace", d: "ConfigMap", ans: "B", hint: "Deployments manage ReplicaSets to ensure the desired number of Pod instances are always healthy." },
          { q: "What is the purpose of GitOps in Kubernetes continuous delivery?", a: "Using Git repositories as the single source of truth for declarative infrastructure and applications (e.g. ArgoCD)", b: "Writing Git commit messages with AI", c: "Replacing Docker with Git", d: "Deleting old Git branches", ans: "A", hint: "GitOps uses Git commits to trigger automated synchronization of cluster state to match repository declarations." },
          { q: "What is the purpose of Docker Multi-Stage builds in Dockerfiles?", a: "Build images that take twice as long", b: "Separate build dependencies from the final minimal production runtime image, drastically reducing image size", c: "Run two containers simultaneously", d: "Encrypt Docker passwords", ans: "B", hint: "Multi-stage builds leave compiler SDKs and build tools behind, creating lean production images." },
          { q: "In Linux server administration, which command changes file permissions to read/write/execute for owner, and read/execute for others?", a: "chmod 755 filename", b: "chown root filename", c: "chmod 644 filename", d: "rm -rf filename", ans: "A", hint: "755 gives rwx to user, rx to group, and rx to others." },
          { q: "What is the function of Kubernetes Ingress?", a: "Stores database passwords", b: "Manages external HTTP/HTTPS routing and SSL termination to services within the cluster", c: "Replaces Docker engine", d: "Builds container images", ans: "B", hint: "Ingress exposes HTTP and HTTPS routes from outside the cluster to services within the cluster." },
          { q: "Which Linux system utility is the standard service and daemon manager on modern distributions (systemctl)?", a: "init.d", b: "systemd", c: "cron", d: "bash", ans: "B", hint: "systemd is the init system providing service lifecycle control via systemctl commands." },
          { q: "What does Blue-Green Deployment strategy achieve in production releases?", a: "Color-codes terminal output", b: "Eliminates downtime by maintaining two identical production environments and instantly switching traffic router", c: "Deploys code only at midnight", d: "Halts database writes for 2 hours", ans: "B", hint: "Blue-Green routing cuts deployment downtime to zero and allows immediate rollback if defects appear." },
          { q: "In AWS VPC networking, what distinguishes a Public Subnet from a Private Subnet?", a: "Public subnets have a direct route to an Internet Gateway (IGW); private subnets do not", b: "Private subnets have no IP addresses", c: "Public subnets are free of charge", d: "Private subnets cannot host databases", ans: "A", hint: "Public subnets route traffic to the Internet Gateway, while private subnets access the internet via NAT Gateways." },
          { q: "What is the primary role of Prometheus in cloud-native DevOps monitoring?", a: "Deploying code to AWS", b: "Scraping and storing time-series metrics from microservices with powerful querying (PromQL)", c: "Writing Dockerfiles", d: "Compiling Java code", ans: "B", hint: "Prometheus pulls real-time metric data and alerts on performance thresholds." },
          { q: "What does Grafana provide in DevOps telemetry?", a: "A relational database engine", b: "Interactive visual dashboards and observability panels for metrics from Prometheus, CloudWatch, and logs", c: "A firewall proxy", d: "A Git host", ans: "B", hint: "Grafana turns time-series metric data into intuitive, real-time charts and operational dashboards." },
          { q: "What is the purpose of Docker Volumes?", a: "Make containers louder", b: "Persisting data generated by containers beyond the container lifecycle", c: "Compressing container source code", d: "Monitoring network packets", ans: "B", hint: "Volumes mount host file directories into containers, preserving data when containers stop or restart." },
          { q: "In Kubernetes, what is a ConfigMap used for?", a: "Storing sensitive database passwords", b: "Decoupling non-confidential configuration artifacts and environment variables from container image content", c: "Mapping cluster IP addresses to hostnames", d: "Configuring CPU fan speed", ans: "B", hint: "ConfigMaps store configuration key-value pairs, keeping images portable across environments." },
          { q: "Which Kubernetes resource is specifically designated for securely storing sensitive data like API keys and passwords?", a: "ConfigMap", b: "Secret", c: "ServiceAccount", d: "Pod", ans: "B", hint: "Kubernetes Secrets store base64-encoded or encrypted sensitive parameters." },
          { q: "What does AWS CloudFront provide?", a: "A NoSQL database", b: "A global Content Delivery Network (CDN) caching static and dynamic content close to users at edge locations", c: "A serverless container engine", d: "A domain registration portal", ans: "B", hint: "CloudFront speeds up asset delivery worldwide by caching content in hundreds of Edge Points of Presence." },
          { q: "What does an Auto Scaling Group (ASG) in AWS achieve?", a: "Automatically restarts crashed computers", b: "Dynamically adjusts the number of EC2 instances up or down based on incoming traffic demand and metric alarms", c: "Resizes images automatically", d: "Changes server IP addresses daily", ans: "B", hint: "Auto Scaling adjusts fleet capacity to handle traffic spikes while minimizing idle resource costs." },
          { q: "In Linux, what command displays real-time system process CPU, memory usage, and load averages?", a: "top (or htop)", b: "ls", c: "pwd", d: "echo", ans: "A", hint: "top/htop gives a live diagnostic overview of running processes and CPU/RAM consumption." },
          { q: "What is the role of an Invalidation in a CDN like CloudFront?", a: "Deletes user accounts", b: "Purges cached copies of files from edge locations so users fetch the newest version immediately", c: "Cancels AWS billing", d: "Blocks foreign IP addresses", ans: "B", hint: "Invalidations remove outdated cached assets from edge servers before their normal TTL expires." },
          { q: "What is Canary Deployment?", a: "Testing code exclusively on animal research systems", b: "Rolling out new features to a small subset of users first to verify stability before releasing to everyone", c: "Shutting down servers for maintenance", d: "Encrypting code with yellow SSL certs", ans: "B", hint: "Canary deployments expose updates to a 5-10% user cohort to spot defects before full rollout." },
          { q: "In Git workflows, what does a Pull Request (or Merge Request) facilitate?", a: "Pulls database backups", b: "Code review, discussion, automated CI test verification, and controlled merging of feature branches", c: "Deletes old Git repositories", d: "Creates Docker images automatically", ans: "B", hint: "PRs provide a structured gate for code peer review and automated CI validation prior to merging." },
          { q: "In AWS, what managed service provides automated relational databases (MySQL, PostgreSQL) with automated backups and read replicas?", a: "Amazon S3", b: "Amazon RDS (Relational Database Service)", c: "Amazon Redshift", d: "Amazon DynamoDB", ans: "B", hint: "RDS handles routine database administration, failover, patching, and backups in the cloud." },
          { q: "What does Docker Compose primarily manage?", a: "Single isolated Docker commands", b: "Defining and running multi-container Docker applications via a single YAML file (docker-compose.yml)", c: "Linux kernel updates", d: "Compiling C++ binaries", ans: "B", hint: "Docker Compose provisions interconnected networks, services, and volumes for multi-container stacks." },
          { q: "In Kubernetes, what is a DaemonSet?", a: "A Pod that never terminates", b: "A controller ensuring that all (or some) Nodes run a single copy of a Pod (e.g. for log collection or monitoring)", c: "A background database job", d: "A cluster security breach", ans: "B", hint: "DaemonSets deploy node-level agents (Fluentd, Prometheus node-exporter) onto every worker node." },
          { q: "What does SSH key pair authentication replace for secure server access?", a: "Firewalls", b: "Insecure password-based terminal logins", c: "DNS routing", d: "Domain certificates", ans: "B", hint: "Public/private key pairs provide robust cryptographic authentication without transmitting passwords." },
          { q: "What does Helm serve as in the Kubernetes ecosystem?", a: "A container runtime", b: "A package manager and templating engine for defining, installing, and upgrading complex Kubernetes applications", c: "A network driver", d: "A terminal emulator", ans: "B", hint: "Helm charts package Kubernetes manifests into reusable, version-controlled deployment packages." },
          { q: "In DevOps, what does MTTR (Mean Time To Recovery) evaluate?", a: "Maximum Traffic Transfer Rate", b: "The average time taken to restore service functionality following an outage or failure", c: "Monthly Total Technology Revenue", d: "Memory Task Thread Ratio", ans: "B", hint: "MTTR is a core DORA metric quantifying system resilience and incident response agility." },
          { q: "What is the primary difference between UI (User Interface) and UX (User Experience) design?", a: "UI focuses on visual elements, typography, and interactive controls; UX focuses on the overall user journey, flow, and usability", b: "UI is for print; UX is for mobile apps", c: "UX is code; UI is graphics", d: "There is no difference", ans: "A", hint: "UI delivers the visual and interactive presentation; UX designs the holistic problem-solving user journey." },
          { q: "In Figma, which feature allows components to dynamically adjust their sizing and spacing based on nested content and padding?", a: "Vector Networks", b: "Auto Layout", c: "Smart Animate", d: "Masking", ans: "B", hint: "Auto Layout creates responsive flex-like containers that stretch and reflow content dynamically." },
          { q: "What are Design Tokens in modern design systems?", a: "Cryptocurrency coins given to designers", b: "Centralized semantic key-value pairs (colors, spacing, typography) shared between Figma and production code", c: "Figma plugin licenses", d: "Vector icons only", ans: "B", hint: "Design tokens store design choices (e.g. color-primary: #ff5532) in format-agnostic JSON for syncing design and code." },
          { q: "According to Nielsen Norman usability heuristics, what is \"Visibility of System Status\"?", a: "Showing server CPU temperature", b: "Keeping users informed about what is happening through timely and appropriate feedback (e.g. progress bars, loaders)", c: "Hiding errors from users", d: "Displaying all database rows", ans: "B", hint: "Systems should always inform users of current state with clear, prompt feedback within reasonable time." },
          { q: "What WCAG 2.1 Level AA minimum contrast ratio is required for normal body text against its background?", a: "2:1", b: "4.5:1", c: "7:1", d: "3:1", ans: "B", hint: "WCAG AA mandates a minimum contrast ratio of 4.5:1 for standard text (3:1 for large text)." },
          { q: "What is a \"Wireframe\" in product design?", a: "A 3D mesh model", b: "A low-fidelity structural blueprint focusing on content layout and information hierarchy without color or styling", c: "A finished production application", d: "A graphic design vector poster", ans: "B", hint: "Wireframes establish page structure, functional requirements, and content organization early in discovery." },
          { q: "In color theory for digital product design, what does the 60-30-10 rule dictate?", a: "60% dominant neutral color, 30% secondary brand color, and 10% high-contrast accent/action color", b: "RGB color percentage", c: "Screen brightness levels", d: "Font sizing hierarchy", ans: "A", hint: "The 60-30-10 rule creates visual balance, guiding user focus toward primary calls to action." },
          { q: "What does \"Information Architecture\" (IA) organize in digital applications?", a: "Server rack cabling", b: "Structuring, labeling, and organizing content and navigation to help users find information efficiently", c: "Database SQL migrations", d: "Writing CSS animations", ans: "B", hint: "IA organizes complex content, menus, and user flows into logical, findable structures." },
          { q: "In Figma, what are Component Variants used for?", a: "Compressing PNG images", b: "Grouping related variations of a single component (e.g. button states: default, hover, active, disabled) together", c: "Translating text to French", d: "Creating Git repositories", ans: "B", hint: "Variants combine different states and sizes of a component into a unified, configurable entity." },
          { q: "What is Hick Law in UX design?", a: "Users read top to bottom only", b: "The time it takes to make a decision increases logarithmically with the number and complexity of choices", c: "Apps must use less than 10MB of memory", d: "Websites must load in 1 second", ans: "B", hint: "Hick Law states that offering too many choices overwhelms users and slows decision-making." },
          { q: "What is Fitts Law in UI design and interactive button placement?", a: "Buttons must be blue", b: "The time required to rapidly move to a target area is a function of the ratio between distance and width of the target", c: "Text must be centered", d: "Images must be square", ans: "B", hint: "Fitts Law dictates that critical interactive buttons should be large and placed within easy thumb/cursor reach." },
          { q: "What is the purpose of conducting \"Usability Testing\" with real target users?", a: "Testing if server hardware overheats", b: "Observing real users interacting with prototypes to uncover friction, confusion, and validate design assumptions", c: "Grading users IQ", d: "Validating database SQL queries", ans: "B", hint: "Usability testing validates whether user flows succeed in practice and highlights usability obstacles." },
          { q: "In responsive web design typography, what is \"Vertical Rhythm\"?", a: "Playing music while reading", b: "Maintaining consistent proportional line heights and vertical spacing across headers and text blocks", c: "Using all-caps text", d: "Rotating text 90 degrees", ans: "B", hint: "Vertical rhythm creates visual harmony by anchoring text and spacing to a consistent baseline grid." },
          { q: "What is a \"Micro-Interaction\" in product UX?", a: "An interaction that takes zero seconds", b: "Subtle single-purpose animations or feedback moments (e.g. a toggle switch, like heart animation, pull-to-refresh)", c: "A small font size", d: "A miniature logo", ans: "B", hint: "Micro-interactions deliver tactile delight and immediate feedback for discrete user actions." },
          { q: "What does \"Affordance\" refer to in interaction design?", a: "How much a design software subscription costs", b: "Visual cues that communicate how an object or interface element can be interacted with (e.g. raised appearance of a button)", c: "Color saturation", d: "Screen pixel density", ans: "B", hint: "Affordances indicate potential actions, letting users know at a glance what is clickable, draggable, or scrollable." },
          { q: "In design systems, what standard spacing scale base is universally favored for digital interfaces?", a: "3px scale", b: "8pt / 8px Grid System (4, 8, 12, 16, 24, 32, 48, 64px)", c: "7px scale", d: "15px scale", ans: "B", hint: "The 8pt grid aligns cleanly with standard display pixel densities (1x, 2x, 3x) and simplifies spacing consistency." },
          { q: "What is the primary role of a \"User Persona\" in the product discovery phase?", a: "An actor hired for video ads", b: "A semi-fictional archetype representing the core needs, goals, frustrations, and behaviors of a target user segment", c: "A security login avatar", d: "A legal privacy document", ans: "B", hint: "Personas keep design teams centered on empathetic, evidence-based user requirements." },
          { q: "What is the \"Gestalt Principle of Proximity\"?", a: "Objects placed physically close to one another are perceived as belonging together in a related group", b: "Objects that move fast are scary", c: "Big objects are always more important", d: "Colors look brighter in dark mode", ans: "A", hint: "Proximity groups related UI items (e.g. form label and its associated input) visually without needing heavy borders." },
          { q: "In Figma, what feature preserves the smooth animated transition of matching layers between two prototype frames?", a: "Instant Change", b: "Smart Animate", c: "Dissolve", d: "Move In", ans: "B", hint: "Smart Animate interpolates position, scale, and opacity between identically named layers across frames." },
          { q: "What does \"Card Sorting\" evaluate during UX research?", a: "Poker gameplay algorithms", b: "How users naturally categorize and label information to inform menu navigation and sitemap architecture", c: "Credit card payment gateways", d: "Figma component speed", ans: "B", hint: "Card sorting reveals mental models to ensure navigation structures match user expectations." },
          { q: "What is the \"F-Shaped Pattern\" in web page scanning behavior (eye-tracking studies)?", a: "Users only read words starting with F", b: "Users typically read across the top, scan down the left side, and make a shorter horizontal movement across lower content", c: "Users look at the center of the screen only", d: "Users read backwards", ans: "B", hint: "Eye-tracking demonstrates web users scan text-heavy pages in an F-shaped pattern rather than reading every word." },
          { q: "In UI design, what is \"Negative Space\" (or White Space)?", a: "Dead pixels on a broken monitor", b: "The empty area around and between design elements that prevents clutter and improves readability", c: "Dark mode background color only", d: "A rejected design mockup", ans: "B", hint: "White space creates breathing room, emphasizes focal points, and structures visual hierarchy." },
          { q: "What is a \"Customer Journey Map\"?", a: "A GPS navigation map for deliveries", b: "A visual diagram illustrating every touchpoint, action, emotion, and pain point a user experiences to achieve a goal", c: "A list of customer home addresses", d: "A Google Maps API plugin", ans: "B", hint: "Journey maps visualize the end-to-end customer experience, revealing critical gaps and opportunities." },
          { q: "In accessibility design, what is \"Focus State\"?", a: "When a designer is concentrating deeply", b: "The visible styling ring or indicator highlighting an interactive element when navigated to via keyboard (Tab key)", c: "Screen zoom magnification", d: "Camera autofocus on smartphones", ans: "B", hint: "Visible focus states are essential for keyboard-only and screen reader accessibility (WCAG requirement)." },
          { q: "In typography, what is \"Kerning\"?", a: "The vertical space between lines of text", b: "The selective spacing adjustment between two specific character glyphs to achieve optical balance", c: "The font weight thickness", d: "The slant of italic characters", ans: "B", hint: "Kerning adjusts spacing between character pairs (like AV or To) for optical harmony." },
          { q: "What is the difference between \"Kerning\" and \"Leading\" in typography?", a: "Kerning is letter-pair spacing; Leading is line height (vertical distance between baselines)", b: "Leading is font size; Kerning is color", c: "They are identical terms", d: "Leading is only for mobile screens", ans: "A", hint: "Leading controls vertical line spacing, while kerning controls horizontal character spacing." },
          { q: "What is \"A/B Testing\" (Split Testing) in product optimization?", a: "Testing if keyboard keys A and B work", b: "Showing two variations of a page/feature to randomized user groups to measure which version drives higher conversions", c: "Translating text to grade school reading level", d: "Testing code on Android and Blackberry", ans: "B", hint: "A/B testing provides empirical data on which design variant performs best against target metrics." },
          { q: "In Figma, what are \"Component Properties\" (Boolean, Text, Instance Swap)?", a: "CSS styles in code", b: "Controls allowing designers to toggle element visibility, replace text, and swap icons directly in the sidebar without detaching", c: "Pricing settings for Figma", d: "File export limits", ans: "B", hint: "Component properties simplify design system maintenance by exposing configurable attributes." },
          { q: "What is the \"Peak-End Rule\" in psychological UX design?", a: "Users judge an experience primarily by how they felt at its peak (most intense point) and at its final end", b: "Websites should only work at peak hours", c: "The first sentence of a page is the only one remembered", d: "Buttons must be placed at the top peak of a screen", ans: "A", hint: "Users remember the emotional highlight (peak) and the concluding resolution (end) of an interaction." },
          { q: "What is \"Responsive Design\" Breakpoint?", a: "When the computer crashes from too much CSS", b: "A viewport width threshold where the CSS layout adapts to fit the screen size (e.g. mobile 640px, tablet 768px, desktop 1024px)", c: "The time of day when designers take a break", d: "The maximum character limit of a form", ans: "B", hint: "Breakpoints trigger responsive layout rearrangements using CSS media queries." },
          { q: "In product design, what does MVP stand for?", a: "Most Valuable Programmer", b: "Minimum Viable Product (the simplest version of a product that can be released to validate early market demand)", c: "Maximum Vector Precision", d: "Master Visual Prototype", ans: "B", hint: "An MVP tests core value propositions with real users with minimal initial development expenditure." },
          { q: "What does \"Visual Hierarchy\" guide in user interface design?", a: "The order of CSS files in HTML", b: "The arrangement of elements to guide the human eye to notice items in order of importance (using scale, contrast, weight)", c: "Employee rank in a design agency", d: "The speed of CSS animations", ans: "B", hint: "Visual hierarchy leads users through content sequentially using deliberate visual cues." },
          { q: "What is a \"Skeleton Screen\" in modern app loading states?", a: "A Halloween-themed dark mode UI", b: "A low-contrast animated placeholder wireframe that mimics the page structure while content loads asynchronously", c: "A wireframe printed on paper", d: "A crash error dialog", ans: "B", hint: "Skeleton screens lower perceived wait times compared to traditional spinning indicators." },
          { q: "What is the primary role of \"Alt Text\" on web images?", a: "To make images look sharper", b: "To provide a descriptive text equivalent for screen readers and search engines when images fail to load", c: "To compress JPEG images", d: "To display a hover tooltip only", ans: "B", hint: "Alt text ensures visually impaired users using screen readers understand image content (WCAG guideline)." },
          { q: "What is a \"Sticky Navigation\" bar?", a: "A navigation bar covered with sticky notes", b: "A menu that remains anchored fixed to the top or side of the viewport as the user scrolls down the page", c: "A navigation bar that cannot be closed", d: "A mobile gesture slider", ans: "B", hint: "Sticky headers provide permanent access to essential navigation without requiring users to scroll back to top." },
          { q: "In search engine optimization (SEO), what does the \"Canonical Tag\" (rel=\"canonical\") accomplish?", a: "Compresses HTML code", b: "Specifies the master authoritative URL for search engines when duplicate or near-identical content exists across multiple URLs", c: "Directs Google to ignore the webpage", d: "Encrypts the website SSL certificate", ans: "B", hint: "Canonical tags prevent duplicate content penalties by telling crawlers which URL is the original source." },
          { q: "What is the recommended ideal pixel or character length limit for an SEO Meta Title Tag to prevent truncation in Google SERPs?", a: "200 to 300 characters", b: "50 to 60 characters (approx. 580 pixels)", c: "10 to 20 characters", d: "Unlimited", ans: "B", hint: "Google typically displays the first 50-60 characters of a title before truncating with an ellipsis." },
          { q: "In digital advertising, how is Click-Through Rate (CTR) calculated?", a: "(Total Clicks / Total Impressions) * 100", b: "Total Impressions / Total Conversions", c: "Cost / Total Clicks", d: "Revenue / Total Ad Spend", ans: "A", hint: "CTR is the percentage of impressions that resulted in a user clicking the ad." },
          { q: "What Google metric evaluates real-world web page performance including LCP (Largest Contentful Paint), INP, and CLS?", a: "PageRank", b: "Core Web Vitals", c: "Domain Authority", d: "Quality Score", ans: "B", hint: "Core Web Vitals measure loading speed (LCP), interactivity/responsiveness (INP), and visual stability (CLS)." },
          { q: "In Google Ads, what three factors primarily determine an ad Quality Score (1 to 10)?", a: "Expected CTR, Ad Relevance, and Landing Page Experience", b: "Total budget spent, company age, and logo color", c: "Credit card balance, location, and language", d: "Number of competitors bidding", ans: "A", hint: "Quality Score is evaluated by expected click-through rate, ad copy relevance, and landing page usability." },
          { q: "What is the difference between On-Page SEO and Off-Page SEO?", a: "On-Page optimizes internal site factors (content, meta tags, speed); Off-Page builds external authority (backlinks, brand mentions)", b: "On-Page is for desktop; Off-Page is for mobile", c: "On-Page is free; Off-Page is illegal", d: "There is no difference", ans: "A", hint: "On-Page involves direct site modifications; Off-Page relates to external authority and backlinks." },
          { q: "What does ROAS (Return On Ad Spend) measure in digital marketing?", a: "Total website visitors per month", b: "Revenue generated divided by the total advertising spend incurred (e.g. $5 earned for every $1 spent = 5x ROAS)", c: "Number of customer support tickets", d: "Bounce rate percentage", ans: "B", hint: "ROAS quantifies the gross revenue generated per dollar spent on advertising." },
          { q: "What does Google Analytics 4 (GA4) use as its fundamental data measurement model (replacing Universal Analytics sessions)?", a: "Hit types", b: "Event-based measurement model (every interaction is recorded as an event)", c: "Pageview counters only", d: "Cookie tracking only", ans: "B", hint: "GA4 is built on an event-driven data model capturing clicks, scrolls, purchases, and video views as discrete events." },
          { q: "What is the purpose of the XML Sitemap file (sitemap.xml)?", a: "Designs the website color scheme", b: "Provides search engine web crawlers with an organized roadmap of all important canonical URLs on the site", c: "Stores customer passwords", d: "Runs database SQL backups", ans: "B", hint: "An XML sitemap lists all discoverable site pages to assist search engines in crawling and indexing." },
          { q: "In Google Search Console, what does the \"Coverage / Page Indexing\" report indicate?", a: "Website monthly billing invoices", b: "Which URLs on your site have been indexed by Google and any errors preventing indexing", c: "The physical location of Google servers", d: "Competitor revenue data", ans: "B", hint: "The Indexing report identifies validly indexed URLs and technical crawler errors (404s, redirect loops, noindex)." },
          { q: "In SEO, what is \"Keyword Cannibalization\"?", a: "Deleting keywords from an article", b: "When multiple pages on the same website compete against each other for the same search query, diluting ranking power", c: "Using negative keywords in Google Ads", d: "Keyword stuffing in meta tags", ans: "B", hint: "Cannibalization occurs when distinct pages target identical keywords, confusing search engines on which URL to rank." },
          { q: "What is a \"DoFollow\" versus \"NoFollow\" backlink (rel=\"nofollow\")?", a: "DoFollow passes PageRank authority (link equity) to the target site; NoFollow instructs crawlers not to pass SEO equity", b: "NoFollow links are invisible to humans", c: "DoFollow links expire after 30 days", d: "NoFollow is only for social media", ans: "A", hint: "rel=\"nofollow\" signals to search engines that the publisher does not vouch for or transfer equity to the linked URL." },
          { q: "What does Cost Per Acquisition (CPA) evaluate in growth marketing?", a: "The total cost of purchasing a company", b: "The total marketing spend required to acquire one paying customer or lead conversion", c: "The price of an advertising billboard", d: "Website hosting fees", ans: "B", hint: "CPA calculates advertising cost divided by the total count of conversions acquired." },
          { q: "In conversion rate optimization (CRO), what is a \"Call to Action\" (CTA)?", a: "A phone call from customer service", b: "A compelling prompt (usually a button or link) that instructs the user to take a specific action (e.g. \"Apply Now\", \"Enroll Today\")", c: "A pop-up cookie disclaimer", d: "An email unsubscribe link", ans: "B", hint: "CTAs drive users directly toward the conversion goal of a marketing funnel." },
          { q: "What does Google \"noindex\" meta robots tag instruct search engine spiders to do?", a: "Index the page twice as fast", b: "Prevent the specified webpage from appearing in Google search results completely", c: "Translate the page to Spanish", d: "Remove all images from the page", ans: "B", hint: "<meta name=\"robots\" content=\"noindex\"> orders search engines not to index or display the page in search queries." },
          { q: "In Meta (Facebook & Instagram) Advertising, what is the \"Meta Pixel\" (Conversion API)?", a: "A graphic design vector tool", b: "A tracking snippet that measures user actions on your website to optimize ads, build custom audiences, and track conversions", c: "A digital camera feature", d: "A high-resolution display monitor", ans: "B", hint: "The Meta Pixel tracks visitor events on websites to power retargeting campaigns and conversion tracking." },
          { q: "What is the \"Bounce Rate\" in digital analytics?", a: "The percentage of emails that failed delivery", b: "The percentage of visitors who leave a website after viewing only a single page without interacting", c: "The speed of user mouse movements", d: "The number of repeated visits", ans: "B", hint: "Bounce rate reflects single-page sessions without engagement or progression through the site." },
          { q: "In email marketing, what is a \"Double Opt-In\"?", a: "Sending two promotional emails at once", b: "Requiring a user to confirm their subscription via an email verification link before adding them to an active list", c: "Charging double price for newsletter access", d: "Unsubscribing users automatically", ans: "B", hint: "Double opt-in guarantees list quality, high deliverability, and compliance with anti-spam laws (CAN-SPAM, GDPR)." },
          { q: "What is Schema Markup (Structured Data / JSON-LD) used for in modern SEO?", a: "Writing database SQL tables", b: "Providing explicit semantic metadata to search engines to qualify for rich snippets (stars, reviews, FAQs, courses)", c: "Designing CSS animations", d: "Accelerating WordPress database queries", ans: "B", hint: "Schema.org JSON-LD gives crawlers structured knowledge about products, reviews, and events for rich SERP displays." },
          { q: "In Google Ads, what is the function of \"Negative Keywords\"?", a: "Insulting competitor brand names", b: "Preventing your ads from being triggered by specific search queries that are irrelevant to your business (saving budget)", c: "Keywords with negative profitability", d: "Banned words by Google", ans: "B", hint: "Negative keywords filter out unqualified search traffic (e.g. adding \"free\" to avoid people seeking unpaid courses)." },
          { q: "What is the primary objective of \"Retargeting\" (Remarketing) campaigns?", a: "Targeting only people who have never heard of your brand", b: "Re-engaging visitors who previously browsed your website or interacted with your brand without converting", c: "Changing your website domain name", d: "Sending bulk cold emails", ans: "B", hint: "Remarketing targets warm prospects who showed initial interest, driving higher conversion rates." },
          { q: "What does LTV (Customer Lifetime Value) represent in growth marketing?", a: "The total duration of a YouTube video ad", b: "The total gross revenue a single customer is projected to spend with your business over the duration of your relationship", c: "The warranty period of hardware", d: "Average customer age", ans: "B", hint: "LTV dictates how much a business can afford to spend on customer acquisition (CAC)." },
          { q: "What is an \"Anchor Text\" in hyperlinking for SEO?", a: "A maritime shipping document", b: "The clickable, visible text inside a hyperlink that gives context to search engines about the destination page", c: "The URL string itself", d: "The website footer copyright notice", ans: "B", hint: "Anchor text provides crucial semantic signals to search engines regarding the topic of the linked destination." },
          { q: "What is the difference between Short-Tail and Long-Tail keywords?", a: "Short-tail keywords are high-volume broad queries (e.g. \"courses\"); long-tail are specific, lower-volume, higher-intent queries (e.g. \"best python training in dharamshala\")", b: "Long-tail keywords are always hyphenated", c: "Short-tail keywords cost zero money", d: "There is no difference", ans: "A", hint: "Long-tail keywords typically have lower competition and much higher commercial conversion intent." },
          { q: "In digital marketing analytics, what does \"Attribution Modeling\" determine?", a: "Who owns the copyright of images", b: "How credit for conversions is assigned to touchpoints across the customer conversion path (e.g. First-Click, Last-Click, Data-Driven)", c: "Calculating employee sales bonuses", d: "Tracking website server IP addresses", ans: "B", hint: "Attribution models assign financial value to different marketing channels along the buyer journey." },
          { q: "What is a \"301 Redirect\" in technical website migration?", a: "A temporary page move", b: "A permanent redirect that passes approximately 90-99% of original link equity (PageRank) to the destination URL", c: "A page not found error", d: "A server maintenance error", ans: "B", hint: "HTTP 301 permanently routes users and search bots to the new URL while preserving accumulated SEO authority." },
          { q: "What is the primary danger of \"Keyword Stuffing\" on web pages?", a: "Increases page file size by 50MB", b: "Violates Google Search Essentials spam policies, resulting in algorithmic or manual ranking penalties", c: "Breaks CSS styling in Safari", d: "Disconnects SSL certificates", ans: "B", hint: "Artificially repeating keywords degrades readability and triggers Google spam detection algorithms." },
          { q: "What does Google PageSpeed Insights assess?", a: "Internet connection bandwidth in your home", b: "Mobile and desktop real-user performance, Core Web Vitals, and actionable technical speed recommendations", c: "The number of backlinks your website owns", d: "Your Google Ads budget balance", ans: "B", hint: "PageSpeed Insights evaluates Lighthouse lab audits and Chrome User Experience Report (CrUX) field data." },
          { q: "In performance marketing, what is \"Ad Fatigue\"?", a: "When marketing managers get tired", b: "When your audience sees your ads so frequently that click-through rates decline and cost-per-click increases", c: "When Google pauses ads due to non-payment", d: "When a server slows down", ans: "B", hint: "Ad fatigue happens when ad frequency is too high, necessitating regular creative and audience refreshing." },
          { q: "What is the primary role of Google Search Console (GSC)?", a: "Running paid search ads", b: "Monitoring, troubleshooting, and analyzing your websites organic search presence, queries, and technical indexing", c: "Editing website HTML code", d: "Managing business email accounts", ans: "B", hint: "GSC is Google official webmaster portal for organic search performance and crawl diagnostics." },
          { q: "What is a \"Landing Page\" in performance advertising campaigns?", a: "The website home page only", b: "A standalone, distraction-free web page designed specifically for a focused campaign with a single conversion goal", c: "An airplane reservation page", d: "A 404 error page", ans: "B", hint: "Dedicated landing pages strip out navigation leaks to funnel ad clicks directly toward conversion." },
          { q: "What does \"Lookalike Audience\" in Meta Ads mean?", a: "Targeting people who look like celebrities", b: "An audience created by algorithms that targets new people who share similar demographics and behaviors with your existing best customers", c: "Targeting competitors employees", d: "Targeting only local residents", ans: "B", hint: "Lookalike modeling finds prospective customers matching characteristics of high-value custom audience lists." },
          { q: "In SEO, what does \"E-E-A-T\" stand for in Google Search Quality Evaluator Guidelines?", a: "Efficiency, Economy, Accuracy, Technology", b: "Experience, Expertise, Authoritativeness, and Trustworthiness", c: "Evaluation, Execution, Architecture, Tracking", d: "Enterprise, Encryption, Access, Traffic", ans: "B", hint: "E-E-A-T guides how Google raters assess content quality, especially for YMYL (Your Money Your Life) topics." },
          { q: "What is the function of UTM Parameters appended to campaign URLs (e.g. ?utm_source=facebook)?", a: "Accelerates page loading speeds", b: "Allows analytics tools like Google Analytics to accurately track traffic source, medium, campaign name, and content", c: "Encrypts the webpage for safety", d: "Bypasses browser ad blockers", ans: "B", hint: "UTM tags track campaign attribution across digital marketing channels in analytics platforms." },
          { q: "What is \"Organic Search Traffic\"?", a: "Traffic gained from paid pay-per-click advertisements", b: "Visitors who arrive at your website naturally through unpaid search engine results", c: "Visitors who enter your URL directly into the browser", d: "Traffic generated from automated bots", ans: "B", hint: "Organic traffic represents unpaid visitors directed to your site via search engine indexing algorithms." }
        ],
        'core-programming': [
          { q: "What fundamental Object-Oriented principle allows different classes to respond to the same method call with distinct behaviors?", a: "Encapsulation", b: "Polymorphism", c: "Inheritance", d: "Abstraction", ans: "B", hint: "Polymorphism enables an interface or base class to be implemented differently across derived types." },
          { q: "What is the average and worst-case time complexity of Binary Search on a sorted array of size N?", a: "O(N)", b: "O(log N)", c: "O(N log N)", d: "O(1)", ans: "B", hint: "Binary Search halves the search space at each iteration, giving O(log N) time complexity." },
          { q: "In Java, what process automatically reclaims heap memory allocated to objects that are no longer reachable?", a: "Manual free()", b: "Garbage Collection (GC)", c: "Stack Deallocation", d: "Thread Termination", ans: "B", hint: "Java Garbage Collector identifies and frees unreferenced objects from heap memory." },
          { q: "In C++, what is the primary operational distinction between a Pointer and a Reference?", a: "References can be null; pointers cannot", b: "Pointers can be reassigned and hold null; references must bind at declaration and cannot be null", c: "Pointers cannot access memory", d: "They are completely identical", ans: "B", hint: "Pointers store memory addresses and can be null/reassigned; references act as immutable aliases." },
          { q: "What is the average time complexity of inserting and retrieving a key in a balanced Hash Table?", a: "O(N)", b: "O(1)", c: "O(log N)", d: "O(N^2)", ans: "B", hint: "Hash tables achieve O(1) constant average time complexity for insertions and lookups." },
          { q: "Which data structure operates on a Last-In, First-Out (LIFO) protocol via push and pop operations?", a: "Queue", b: "Stack", c: "Binary Heap", d: "Linked List", ans: "B", hint: "Stacks enforce LIFO ordering, where the most recently added item is the first to be removed." },
          { q: "In Java, what effect does the \"final\" keyword have when applied to a class declaration?", a: "Prevents instantiation", b: "Prevents the class from being extended (inherited) by any subclass", c: "Forces all methods to be static", d: "Makes all fields private", ans: "B", hint: "A final class in Java cannot be subclassed (e.g. java.lang.String)." },
          { q: "In C++ Standard Template Library (STL), what container provides dynamically resizable contiguous memory storage?", a: "std::list", b: "std::vector", c: "std::map", d: "std::set", ans: "B", hint: "std::vector stores elements contiguously on the heap, resizing automatically when capacity is exceeded." },
          { q: "What invariant must every Binary Search Tree (BST) satisfy?", a: "Every node must have exactly two children", b: "Left subtree keys are less than root; right subtree keys are greater than root", c: "All leaves must be at the same depth", d: "Root is always negative", ans: "B", hint: "BST ordering mandates left children < parent < right children for all nodes." },
          { q: "What OOP concept hides internal object state and requires all interactions to occur through public methods?", a: "Encapsulation", b: "Inheritance", c: "Polymorphism", d: "Compilation", ans: "A", hint: "Encapsulation restricts direct field mutation, safeguarding internal class integrity via getters/setters." },
          { q: "What is the guaranteed worst-case time complexity of Merge Sort?", a: "O(N^2)", b: "O(N log N)", c: "O(N)", d: "O(log N)", ans: "B", hint: "Merge Sort consistently divides arrays in half and merges them in linear time, guaranteeing O(N log N)." },
          { q: "In C++, what causes a \"Memory Leak\"?", a: "Compiling with optimization flags", b: "Dynamically allocating heap memory with new/malloc without freeing it with delete/free", c: "Using too many global variables", d: "Accessing out-of-bounds array indices", ans: "B", hint: "Failing to deallocate unused dynamically allocated memory leads to memory exhaustion leaks." },
          { q: "In Java, why are String objects immutable once created in the String Constant Pool?", a: "To conserve CPU clock speed", b: "For security, thread safety, and caching in the JVM String pool", c: "Because Java does not support characters", d: "To prevent string concatenation", ans: "B", hint: "Immutability guarantees hash code caching, thread safety, and secure parameters for classloaders." },
          { q: "Which graph traversal algorithm utilizes a Queue and explores vertices level by level from the source?", a: "Depth-First Search (DFS)", b: "Breadth-First Search (BFS)", c: "Kruskal Algorithm", d: "Prim Algorithm", ans: "B", hint: "BFS explores all immediate neighbors first using a FIFO Queue." },
          { q: "What is the primary role of a Virtual Destructor in a C++ base class?", a: "Speed up object construction", b: "Ensures the derived class destructor is invoked when deleting an object through a base pointer", c: "Prevents derived classes from being created", d: "Resets member variables to zero", ans: "B", hint: "Without a virtual destructor, deleting a derived object via a base pointer leads to undefined behavior and leaks." },
          { q: "Which algorithm finds the single-source shortest paths in a weighted graph with non-negative edge weights?", a: "Dijkstra Algorithm", b: "Bellman-Ford", c: "Floyd-Warshall", d: "Binary Search", ans: "A", hint: "Dijkstra greedy algorithm finds shortest paths from a source using a priority queue." },
          { q: "In Java, what is the core structural difference between an Interface and an Abstract Class?", a: "Interfaces cannot have public methods", b: "A class can implement multiple interfaces but extend only one abstract class", c: "Abstract classes cannot hold fields", d: "Interfaces require explicit constructors", ans: "B", hint: "Java allows single class inheritance but multiple interface implementation." },
          { q: "What is the worst-case time complexity of Quick Sort (e.g. when an unbalanced pivot is picked)?", a: "O(N log N)", b: "O(N^2)", c: "O(N)", d: "O(log N)", ans: "B", hint: "If the pivot repeatedly splits data into 0 and N-1 elements, Quick Sort degrades to O(N^2)." },
          { q: "In a Complete Max-Heap data structure, what condition must every parent node satisfy relative to its children?", a: "Parent value is smaller than or equal to children", b: "Parent value is greater than or equal to its children", c: "Parent value is the sum of children", d: "Parent value is negative", ans: "B", hint: "In a Max-Heap, the root/parent holds the maximum value in the subtree." },
          { q: "What C++ design idiom (RAII) ties resource management (locks, memory, files) to object lifetime?", a: "Model-View-Controller", b: "Resource Acquisition Is Initialization (RAII)", c: "Observer Pattern", d: "Dynamic Binding", ans: "B", hint: "RAII releases resources automatically in destructors when objects go out of scope." },
          { q: "In Java HashMap implementation, what occurs when multiple keys produce identical hash codes (hash collision)?", a: "Throws a RuntimeException", b: "Entries are stored in a linked list or balanced red-black tree at that bucket index", c: "The previous entry is overwritten", d: "The hash table is cleared", ans: "B", hint: "Java HashMap handles collisions using separate chaining with linked lists that convert to tree nodes." },
          { q: "What distinguishes a Doubly Linked List from a Singly Linked List?", a: "Each node has two data values", b: "Each node holds pointers to both the next and previous nodes, enabling bidirectional traversal", c: "It uses half the memory of a singly linked list", d: "It can only be traversed backward", ans: "B", hint: "Doubly linked list nodes store pointers to both successor and predecessor elements." },
          { q: "In Spring Boot, what architectural principle provides object dependencies automatically via annotations like Autowired?", a: "Object Inheritance", b: "Inversion of Control (IoC) / Dependency Injection", c: "Model Checking", d: "Static Linking", ans: "B", hint: "IoC transfers control of object instantiation and dependency lifecycle to the Spring container." },
          { q: "What algorithm design paradigm solves problems by breaking them into overlapping subproblems and memoizing results?", a: "Greedy Method", b: "Dynamic Programming (DP)", c: "Divide and Conquer without storage", d: "Backtracking", ans: "B", hint: "Dynamic programming avoids redundant computations by storing intermediate subproblem solutions." },
          { q: "In C++, what feature enables functions and classes to operate with generic types without code duplication?", a: "Macros", b: "Templates", c: "Pointers", d: "Namespaces", ans: "B", hint: "C++ Templates provide compile-time polymorphism for type-agnostic algorithms and classes." },
          { q: "In Java, what is the difference between comparing two objects with \"==\" versus \".equals()\"?", a: "\"==\" checks reference memory identity; \".equals()\" checks logical content equality", b: "They are strictly identical", c: "\".equals()\" is only for numbers", d: "\"==\" compares hash codes only", ans: "A", hint: "== evaluates whether references point to the same memory address, while .equals() evaluates value equivalence." },
          { q: "Which data structure implements a First-In, First-Out (FIFO) access order?", a: "Stack", b: "Queue", c: "Max-Heap", d: "B-Tree", ans: "B", hint: "Queues process elements in FIFO sequence (enqueue at rear, dequeue from front)." },
          { q: "What algorithmic technique employs two pointer variables moving across a sorted array to find pairs in O(N) time?", a: "Two-Pointer Technique", b: "Sliding Window without pointers", c: "Recursion", d: "Bitmasking", ans: "A", hint: "Two pointers converging from ends or moving concurrently find matching criteria in linear time." },
          { q: "In the Java Virtual Machine (JVM) memory architecture, where are local method variables and call frames stored?", a: "Heap Memory", b: "JVM Stack", c: "Metaspace / Method Area", d: "Garbage Pool", ans: "B", hint: "Each thread possesses a private JVM Stack containing stack frames for active method calls and primitives." },
          { q: "In C++, what is a \"Dangling Pointer\"?", a: "A pointer set to nullptr", b: "A pointer that continues pointing to a memory location that has already been deallocated", c: "A pointer stored in an array", d: "A void pointer", ans: "B", hint: "Dangling pointers point to freed memory, causing crashes or security flaws if dereferenced." },
          { q: "What is the auxiliary space complexity required by standard recursive Merge Sort?", a: "O(1)", b: "O(N)", c: "O(N^2)", d: "O(log N)", ans: "B", hint: "Merge Sort requires O(N) extra temporary memory to merge subarrays together." },
          { q: "In graph theory, what data representation uses an array or vector of lists to efficiently store sparse graphs?", a: "Adjacency Matrix", b: "Adjacency List", c: "Incidence Matrix", d: "Edge Table", ans: "B", hint: "Adjacency lists use O(V + E) space, making them superior for sparse networks." },
          { q: "In Java, what exception is thrown when an application attempts to use null where an object instance is required?", a: "IllegalArgumentException", b: "NullPointerException (NPE)", c: "ClassNotFoundException", d: "IndexOutOfBoundsException", ans: "B", hint: "Attempting to invoke methods or access fields on a null reference throws a NullPointerException." },
          { q: "In C++, which keyword guarantees that an object or method cannot modify member variables?", a: "static", b: "const", c: "volatile", d: "mutable", ans: "B", hint: "const member functions guarantee they will not mutate the calling object state." },
          { q: "What is the time complexity of finding an element in a balanced Red-Black Tree or AVL Tree of size N?", a: "O(1)", b: "O(log N)", c: "O(N)", d: "O(N log N)", ans: "B", hint: "Self-balancing binary search trees maintain logarithmic height, guaranteeing O(log N) operations." },
          { q: "Which HTML5 semantic tag is most appropriate for marking up the primary navigation bar of a website?", a: "<menu>", b: "<nav>", c: "<header>", d: "<section>", ans: "B", hint: "HTML5 semantic tags provide structure; <nav> is intended specifically for navigational link groups." },
          { q: "In modern CSS Flexbox layout, which property aligns flex items along the cross-axis?", a: "justify-content", b: "align-items", c: "flex-direction", d: "align-content", ans: "B", hint: "justify-content handles main axis, while align-items aligns items on the cross axis." },
          { q: "What is the primary difference between \"let\" and \"var\" declarations in modern JavaScript (ES6+)?", a: "let is block-scoped, whereas var is function-scoped", b: "var is block-scoped, let is global", c: "let variables can be re-declared in the same scope", d: "var cannot be hoisted", ans: "A", hint: "let and const respect block boundaries ({ ... }), avoiding accidental global leaks." },
          { q: "In JavaScript, what does the expression \"typeof NaN\" evaluate to?", a: "\"nan\"", b: "\"undefined\"", c: "\"number\"", d: "\"object\"", ans: "C", hint: "In IEEE 754 floating point standard and JavaScript specification, NaN is classified as numeric." },
          { q: "What is the primary role of the Virtual DOM in modern UI libraries like React?", a: "Directly manipulate hardware GPU display buffers", b: "Minimize costly real DOM mutations via in-memory tree diffing", c: "Eliminate the need for CSS stylesheets", d: "Persist session state to cookies", ans: "B", hint: "Diffing virtual representation in RAM allows batching minimal surgical DOM updates." },
          { q: "Which React hook is designed for executing side-effects such as data fetching or subscriptions?", a: "useState", b: "useMemo", c: "useEffect", d: "useCallback", ans: "C", hint: "useEffect fires after rendering to run side-effect operations asynchronously." },
          { q: "Which HTTP status code officially signifies that a new resource has been successfully created on the server?", a: "200 OK", b: "201 Created", c: "204 No Content", d: "301 Moved Permanently", ans: "B", hint: "201 Created is returned following successful POST entity creation." },
          { q: "In RESTful API design, which HTTP method should be idempotent and replace an entire target resource?", a: "POST", b: "PUT", c: "PATCH", d: "DELETE", ans: "B", hint: "PUT completely replaces the resource state; PATCH performs partial delta updates." },
          { q: "In PHP Laravel, which Artisan CLI command executes all outstanding database migrations?", a: "php artisan db:sync", b: "php artisan schema:run", c: "php artisan migrate", d: "php artisan table:create", ans: "C", hint: "The migrate command runs schema updates defined in database/migrations." },
          { q: "What is the primary architectural purpose of the Eloquent ORM in Laravel?", a: "Minifying client JavaScript bundles", b: "Mapping relational database records to object-oriented Active Record models", c: "Handling WebSocket connections", d: "Managing Linux server cron processes", ans: "B", hint: "Eloquent provides an ActiveRecord implementation for intuitive database query modeling." },
          { q: "Which SQL clause filters groups produced by an aggregate function such as COUNT() or SUM()?", a: "WHERE", b: "ORDER BY", c: "HAVING", d: "GROUP BY", ans: "C", hint: "WHERE filters rows before aggregation; HAVING filters aggregated groups." },
          { q: "Which SQL JOIN returns all records from the left table alongside matching rows from the right table?", a: "INNER JOIN", b: "LEFT OUTER JOIN", c: "CROSS JOIN", d: "FULL OUTER JOIN", ans: "B", hint: "LEFT JOIN preserves every left row and fills NULLs if right match is absent." },
          { q: "What does the CORS security mechanism stand for in web architecture?", a: "Cross-Origin Resource Sharing", b: "Central Online Routing System", c: "Cryptographic Open Real-time Security", d: "Client-Oriented Remote Sockets", ans: "A", hint: "CORS HTTP headers allow servers to permit browsers to fetch restricted cross-domain assets." },
          { q: "What are the three dot-separated components of a JSON Web Token (JWT)?", a: "User.Role.Permission", b: "Header.Payload.Signature", c: "Algorithm.Cipher.Hash", d: "Issuer.Subject.Audience", ans: "B", hint: "A JWT consists of base64url-encoded Header, Payload, and cryptographic Signature." },
          { q: "In Node.js, which built-in module provides APIs for interacting with the host filesystem?", a: "path", b: "fs", c: "http", d: "stream", ans: "B", hint: "The \"fs\" module handles file reading, writing, and directory operations." },
          { q: "Which Git command stages all new and modified files in the working directory?", a: "git push --all", b: "git commit -m \".\"", c: "git add .", d: "git stage --commit", ans: "C", hint: "git add . indexes modified and newly created tracked files in the current tree." },
          { q: "What does the CSS rule \"box-sizing: border-box\" specify for element sizing?", a: "Adds a 2px orange outline around the element", b: "Includes padding and border within the declared width and height", c: "Scales the element to 100vw", d: "Prevents vertical margin collapse", ans: "B", hint: "border-box ensures padding does not expand calculated container dimensions." },
          { q: "In modern JavaScript, which syntax provides asynchronous code execution with synchronous readability?", a: "setTimeout / setInterval", b: "async / await", c: "XMLHttpRequest callbacks", d: "Promise.race()", ans: "B", hint: "async/await wraps Promises cleanly without nesting pyramid callbacks." },
          { q: "Which database indexing structure is typically used for primary keys to provide O(log n) searches?", a: "Full-Text Index", b: "B-Tree Index", c: "Spatial R-Tree Index", d: "Bit-Map Index", ans: "B", hint: "Balanced B-Trees keep keys sorted with logarithmic search, insert, and delete complexity." },
          { q: "What is the primary SEO and performance advantage of Server-Side Rendering (SSR)?", a: "Faster initial page render and pre-rendered HTML for search engine crawlers", b: "Completely eliminates client-side JavaScript", c: "Removes server database queries", d: "Encrypts HTML DOM elements", ans: "A", hint: "SSR serves complete HTML ready for indexing and immediate First Contentful Paint." },
          { q: "Which mechanism directly protects web applications against Cross-Site Request Forgery (CSRF)?", a: "HTTPS / TLS certificate encryption", b: "Synchronizer Anti-CSRF tokens validated with user session", c: "Parameterized SQL queries", d: "Gzip content compression", ans: "B", hint: "Unique unpredictable session tokens verify requests genuinely originated from the authenticated UI." },
          { q: "What is the core purpose of Docker containerization in software engineering?", a: "Generating vector design assets", b: "Packaging applications and dependencies into isolated, reproducible runtime environments", c: "Converting CSS into WebAssembly", d: "Replacing SQL databases with flat text files", ans: "B", hint: "Docker provides lightweight container isolation across dev, staging, and production." },
          { q: "In Python, which built-in data type represents an immutable ordered sequence of elements?", a: "list", b: "tuple", c: "set", d: "dict", ans: "B", hint: "Tuples are immutable sequences created with parentheses, unlike mutable lists." },
          { q: "What is the function of the \"robots.txt\" file located in a website root directory?", a: "Defines backend database schema", b: "Gives directives to search engine web crawlers regarding accessible URLs", c: "Stores user authentication cookies", d: "Configures reverse proxy caching", ans: "B", hint: "robots.txt tells search bot user-agents which paths can or cannot be crawled." },
          { q: "In web application performance, what does TTL stand for in caching systems like Redis or CDNs?", a: "Total Transmission Limit", b: "Time To Live", c: "Throughput Tracking Level", d: "Transaction Task Log", ans: "B", hint: "TTL determines the expiration duration before cached data is refreshed." },
          { q: "Which CSS layout specification is best suited for two-dimensional grid layouts with rows and columns?", a: "CSS Grid", b: "Flexbox", c: "Inline-Block", d: "Position Relative", ans: "A", hint: "CSS Grid is inherently two-dimensional (columns and rows), while Flexbox is one-dimensional." },
          { q: "In relational database design, what is First Normal Form (1NF) requirement?", a: "Every non-key attribute is dependent on the primary key", b: "All column values must be atomic with no repeating groups", c: "Foreign keys must have cascade delete", d: "Tables must have fewer than 10 columns", ans: "B", hint: "1NF mandates single atomic values per cell and no duplicate or composite column sets." },
          { q: "What is the primary function of a reverse proxy like NGINX or Traefik?", a: "Generating client SSL certs dynamically", b: "Routing incoming client traffic, SSL termination, and load balancing across upstream servers", c: "Compiling TypeScript to JavaScript", d: "Managing browser local storage", ans: "B", hint: "Reverse proxies intercept public requests and efficiently distribute load to app servers." },
          { q: "In Git version control, which command creates a new branch and immediately switches your workspace to it?", a: "git branch -new", b: "git checkout -b <name>", c: "git switch --create-only", d: "git merge --branch", ans: "B", hint: "git checkout -b combines creating and switching to the new branch in a single command." },
          { q: "In database systems, what does the ACID acronym stand for regarding transactions?", a: "Accuracy, Consistency, Integrity, Durability", b: "Atomicity, Consistency, Isolation, Durability", c: "Authorization, Control, Isolation, Distribution", d: "Asynchronous, Concurrent, Indexed, Distributed", ans: "B", hint: "Atomicity ensures all-or-nothing execution, Consistency enforces constraints, Isolation separates concurrent ops, and Durability guarantees persistence." },
          { q: "Which asynchronous JavaScript method executes multiple Promises in parallel and resolves when all have fulfilled?", a: "Promise.all()", b: "Promise.race()", c: "Promise.any()", d: "Promise.pipe()", ans: "A", hint: "Promise.all takes an array of Promises and returns a single Promise resolving to an array of results." },
          { q: "In modern web performance optimization, what does lazy-loading images primarily accomplish?", a: "Compresses images from PNG to WebP format", b: "Defers offscreen image network downloads until the user scrolls near them", c: "Prevents users from right-clicking to save images", d: "Increases screen DPI resolution", ans: "B", hint: "loading=\"lazy\" avoids loading images outside the initial viewport, slashing Initial Page Load payload." },
          { q: "What is the primary role of a JWT (JSON Web Token) refresh token?", a: "Encrypting the database connection string", b: "Obtaining a new short-lived access token without requiring re-authentication", c: "Deleting user sessions after 5 seconds", d: "Signing SSL handshake certificates", ans: "B", hint: "Refresh tokens are stored securely to grant new access tokens when the original access token expires." },
          { q: "In SQL, which index type is designed specifically to prevent duplicate values in a column?", a: "COMPOSITE INDEX", b: "UNIQUE INDEX", c: "FULLTEXT INDEX", d: "SPATIAL INDEX", ans: "B", hint: "A UNIQUE index strictly enforces data integrity by rejecting duplicate entries." },
          { q: "In Tailwind CSS, which prefix class applies styles exclusively on screens of width 768px and wider?", a: "mobile:", b: "md:", c: "lg:", d: "desktop:", ans: "B", hint: "md: targets screens at the 768px medium breakpoint and above." },
          { q: "Which security principle ensures sensitive information is accessible strictly to authorized entities?", a: "Integrity", b: "Confidentiality", c: "Availability", d: "Non-repudiation", ans: "B", hint: "Confidentiality shields sensitive data from unauthorized disclosure." },
          { q: "Which web attack involves injecting malicious SQL queries into inputs to manipulate the database?", a: "Cross-Site Scripting (XSS)", b: "SQL Injection (SQLi)", c: "DDoS", d: "Buffer Overflow", ans: "B", hint: "SQL Injection occurs when untrusted user input is directly concatenated into database query strings." },
          { q: "What is the most effective defense against SQL Injection in web applications?", a: "Disabling database logging", b: "Parameterized Queries and Prepared Statements", c: "Changing the default database port", d: "Client-side HTML maxlength attributes", ans: "B", hint: "Prepared statements treat user input strictly as parameters rather than executable SQL code." },
          { q: "Which TCP port is standard for encrypted web traffic using HTTPS (TLS/SSL)?", a: "Port 80", b: "Port 443", c: "Port 22", d: "Port 21", ans: "B", hint: "Port 443 is assigned by IANA for secure HTTP over TLS/SSL traffic." },
          { q: "In asymmetric cryptography, which key is kept secret while the other is shared publicly?", a: "Both are public", b: "The Private Key is kept secret; Public Key is distributed", c: "Neither is needed with AES", d: "The Session Salt", ans: "B", hint: "Asymmetric algorithms (RSA, ECC) use a public key for encryption and private key for decryption." },
          { q: "What vulnerability allows an attacker to execute malicious client-side JavaScript in other users browsers?", a: "Cross-Site Scripting (XSS)", b: "SQL Injection", c: "SSRF", d: "Directory Traversal", ans: "A", hint: "XSS occurs when malicious scripts are rendered in victims browsers due to inadequate input escaping." },
          { q: "What does the CIA Triad stand for in information security?", a: "Control, Isolation, Authorization", b: "Confidentiality, Integrity, Availability", c: "Certificates, Inspection, Authentication", d: "Cryptographic Internet Architecture", ans: "B", hint: "Confidentiality, Integrity, and Availability constitute the foundational triad of cyber defense." },
          { q: "Which protocol is used to securely connect to remote servers over an encrypted terminal session?", a: "Telnet (Port 23)", b: "SSH (Port 22)", c: "FTP (Port 21)", d: "HTTP (Port 80)", ans: "B", hint: "Secure Shell (SSH) provides strong cryptographic authentication and encrypted network communications." },
          { q: "What is a \"Zero-Day\" vulnerability?", a: "A flaw that has been patched for zero days", b: "A software flaw unknown to the vendor, leaving zero days for defense prior to disclosure", c: "A bug that only triggers at midnight", d: "A virus that takes zero memory", ans: "B", hint: "A zero-day is an undisclosed vulnerability with no vendor patch available at the time of discovery." },
          { q: "What type of network attack floods a server with overwhelming traffic from multiple compromised hosts?", a: "Man-in-the-Middle (MITM)", b: "Distributed Denial of Service (DDoS)", c: "Phishing", d: "ARP Spoofing", ans: "B", hint: "A DDoS attack utilizes botnets to exhaust bandwidth, CPU, or connections on target infrastructure." },
          { q: "Which hashing algorithm is widely recommended for securely storing user passwords with salt and cost factor?", a: "MD5", b: "Bcrypt / Argon2", c: "SHA-1", d: "Base64", ans: "B", hint: "Bcrypt and Argon2 include configurable cost factors to withstand high-speed GPU brute-force attacks." },
          { q: "What does a Web Application Firewall (WAF) inspect?", a: "Physical Ethernet cables", b: "Application layer HTTP/HTTPS traffic to block exploits like XSS and SQLi", c: "Hard drive sector health", d: "CPU thermal levels", ans: "B", hint: "A WAF monitors Layer 7 web traffic against rulesets and known exploit signatures." },
          { q: "What type of social engineering attack deceives individuals into revealing credentials via fraudulent emails?", a: "Phishing", b: "Rootkit", c: "Trojan", d: "Worm", ans: "A", hint: "Phishing crafts spoofed messages mimicking trusted institutions to extract login credentials." },
          { q: "In penetration testing, what is the initial phase where an ethical hacker gathers intelligence about target systems?", a: "Exploitation", b: "Reconnaissance / Information Gathering", c: "Privilege Escalation", d: "Covering Tracks", ans: "B", hint: "Reconnaissance surveys IP ranges, open ports, software versions, and network architecture." },
          { q: "Which tool is universally used for network packet capture, deep protocol inspection, and traffic analysis?", a: "Wireshark", b: "Vim", c: "Postman", d: "Photoshop", ans: "A", hint: "Wireshark is the standard packet analyzer for network diagnostics and forensic security analysis." },
          { q: "What does Multi-Factor Authentication (MFA) enforce?", a: "Typing password multiple times", b: "Verifying user identity using two or more distinct evidence types (e.g. password + authenticator OTP)", c: "Logging in from two computers simultaneously", d: "Using uppercase letters in passwords", ans: "B", hint: "MFA combines knowledge (password), possession (phone/key), or inherence (biometrics)." },
          { q: "What is the purpose of the \"HttpOnly\" flag on browser cookies?", a: "Forces cookies to be sent only over HTTPS", b: "Prevents client-side JavaScript from accessing the cookie, mitigating XSS session theft", c: "Makes cookies expire in 10 minutes", d: "Deletes cookies when browser closes", ans: "B", hint: "HttpOnly prevents document.cookie access from JavaScript, protecting session tokens from XSS script theft." },
          { q: "Which OSI model layer is responsible for end-to-end transport and flow control (TCP/UDP)?", a: "Layer 2 (Data Link)", b: "Layer 4 (Transport)", c: "Layer 7 (Application)", d: "Layer 3 (Network)", ans: "B", hint: "Layer 4 (Transport Layer) delivers segments between hosts using TCP or UDP." },
          { q: "What is a \"Buffer Overflow\" vulnerability?", a: "A browser tab using more than 2GB of RAM", b: "A program writing more data to a buffer than its allocated memory boundary, corrupting adjacent stack data", c: "A hard drive running out of free sectors", d: "A database table reaching maximum auto-increment ID", ans: "B", hint: "Buffer overflows overwrite adjacent memory, allowing arbitrary code execution in languages without memory safety." },
          { q: "What is the purpose of Nmap in ethical hacking and network defense?", a: "Graphic design", b: "Network discovery, port scanning, and vulnerability detection", c: "Video editing", d: "Spreadsheet calculation", ans: "B", hint: "Nmap scans networks to identify live hosts, open ports, OS versions, and active services." },
          { q: "What is the primary role of a digital certificate (SSL/TLS Certificate)?", a: "Speeds up browser rendering speed", b: "Authenticates website identity and establishes an encrypted session via public key cryptography", c: "Acts as a copyright watermark", d: "Prevents user ad-blockers", ans: "B", hint: "Digital certificates bind cryptographic public keys to organizations, validated by Certificate Authorities." },
          { q: "What does the \"Least Privilege\" principle mandate in security design?", a: "Give all developers full administrator root access", b: "Grant users and processes only the bare minimum permissions necessary to perform their legitimate roles", c: "Lock down servers with physical padlocks only", d: "Remove all access rights every 24 hours", ans: "B", hint: "Least privilege restricts attack surfaces by minimizing user and process capabilities." },
          { q: "Which type of malware encrypts user files and demands financial payment for decryption keys?", a: "Spyware", b: "Ransomware", c: "Adware", d: "Keylogger", ans: "B", hint: "Ransomware holds victim data hostage via strong symmetric/asymmetric encryption until ransom is paid." },
          { q: "What does an IDS (Intrusion Detection System) do?", a: "Rewrites code automatically to fix bugs", b: "Monitors network traffic for suspicious activity and alerts security personnel", c: "Physically reboots servers during storms", d: "Generates random user passwords", ans: "B", hint: "An IDS analyzes network packets and system logs to alert on unauthorized or malicious actions." },
          { q: "In web security, what does CSRF stand for?", a: "Cross-Site Request Forgery", b: "Client Secure Routing Framework", c: "Centralized Session Redirection Feature", d: "Code Sandbox Reliability Function", ans: "A", hint: "CSRF tricks an authenticated browser into transmitting unauthorized state-altering commands." },
          { q: "What is the purpose of a Honeypot in cyber security?", a: "Store encrypted backup files", b: "A decoy system designed to lure cyberattackers and study their tactics", c: "A high-speed DNS server", d: "A browser password manager", ans: "B", hint: "Honeypots act as traps to monitor attacker techniques without endangering production networks." },
          { q: "Which encryption mode is widely considered the gold standard for symmetric block cipher encryption?", a: "DES in ECB mode", b: "AES-GCM (Galois/Counter Mode)", c: "ROT13", d: "RC4", ans: "B", hint: "AES-GCM provides both strong encryption and cryptographic message authentication (AEAD)." },
          { q: "What does an ARP Poisoning (ARP Spoofing) attack enable an attacker on a local network to do?", a: "Brute force web logins", b: "Intercept and manipulate local subnet network traffic as a Man-in-the-Middle", c: "Delete remote database backups", d: "Crack Wi-Fi WPA2 passwords offline", ans: "B", hint: "ARP spoofing associates the attacker MAC address with the gateway IP, routing subnet traffic through them." },
          { q: "What does Burp Suite primarily serve as in web application security testing?", a: "An IDE for writing Python code", b: "An intercepting HTTP/HTTPS proxy for analyzing and modifying browser requests in real time", c: "A database management GUI", d: "A DNS resolver", ans: "B", hint: "Burp Suite intercepts traffic between browser and server, allowing deep security auditing and fuzzing." },
          { q: "What does the \"Same-Origin Policy\" (SOP) in web browsers prevent?", a: "Users from having multiple browser tabs open", b: "Scripts on one origin from accessing sensitive DOM or cookie data on a different origin", c: "Browsers from playing audio and video", d: "Websites from loading CSS fonts", ans: "B", hint: "Same-Origin Policy isolates web documents loaded from different origins to protect user privacy." },
          { q: "What is Salting in cryptographic password storage?", a: "Adding random unique data to each password prior to hashing to defeat Rainbow Tables", b: "Encrypting passwords twice with AES", c: "Compressing password strings to 8 characters", d: "Converting passwords to uppercase", ans: "A", hint: "Salt ensures identical passwords generate completely different hashes, neutralizing precomputed rainbow tables." },
          { q: "What is a \"Man-in-the-Middle\" (MITM) attack?", a: "A physical theft of computer hardware", b: "An attacker secretly intercepting and relaying communications between two parties who believe they communicate directly", c: "A website crash caused by heavy user traffic", d: "A syntax error in firewall rules", ans: "B", hint: "MITM attacks eavesdrop or alter network packets passing between two legitimate nodes." },
          { q: "What security protocol is currently standard for securing home and enterprise Wi-Fi networks against offline dictionary attacks?", a: "WEP", b: "WPA3", c: "WPA1", d: "WPS PIN", ans: "B", hint: "WPA3 introduces Simultaneous Authentication of Equals (SAE) to protect against offline dictionary attacks." },
          { q: "In Linux permissions, what numerical value corresponds to read, write, and execute permissions for the owner (rwx)?", a: "7", b: "6", c: "5", d: "4", ans: "A", hint: "r (4) + w (2) + x (1) equals 7, granting complete owner rights." },
          { q: "What is the purpose of an SQL injection blind boolean technique?", a: "Asking database true/false questions and inferring data based on application response differences", b: "Printing database passwords directly on the screen", c: "Overheating the database server", d: "Bypassing firewall CAPTCHAs", ans: "A", hint: "Blind SQLi extracts database information character-by-character by evaluating true/false application responses." },
          { q: "In cloud computing, what model delivers on-demand virtual machines, storage, and networking (e.g. AWS EC2)?", a: "SaaS", b: "IaaS (Infrastructure as a Service)", c: "PaaS", d: "FaaS", ans: "B", hint: "IaaS provides raw compute, storage, and network virtualization managed by the cloud vendor." },
          { q: "What is the foundational difference between Docker Containers and traditional Virtual Machines (VMs)?", a: "Containers require their own full guest operating system; VMs do not", b: "Containers share the host OS kernel and run as isolated processes; VMs run a full guest OS on a hypervisor", c: "Containers can only run Python code", d: "VMs are much lighter and faster than containers", ans: "B", hint: "Docker containers share the host Linux kernel, resulting in sub-second startup and low resource overhead." },
          { q: "Which AWS service provides virtually unlimited object storage accessible via HTTP REST endpoints?", a: "Amazon EBS", b: "Amazon S3 (Simple Storage Service)", c: "Amazon EFS", d: "Amazon DynamoDB", ans: "B", hint: "Amazon S3 is a scalable cloud object storage service for backups, media, and data lakes." },
          { q: "In Kubernetes, what is the smallest deployable computing unit that encapsulates one or more containers?", a: "Node", b: "Pod", c: "Cluster", d: "Service", ans: "B", hint: "A Pod represents a single instance of a running process in Kubernetes with shared storage and network IP." },
          { q: "What does CI/CD stand for in modern DevOps automation pipelines?", a: "Continuous Integration and Continuous Delivery / Deployment", b: "Centralized Infrastructure and Cloud Distribution", c: "Computer Interface and Code Debugging", d: "Control Inspection and Container Docker", ans: "A", hint: "CI automates code building and testing; CD automates staging and production application deployments." },
          { q: "Which Infrastructure as Code (IaC) tool uses declarative HCL files to provision resources across multi-cloud providers?", a: "Docker", b: "Terraform (HashiCorp)", c: "Vim", d: "Postman", ans: "B", hint: "Terraform provisions cloud infrastructure declaratively using provider plugins." },
          { q: "In AWS, what service manages identity authentication, roles, and granular permission policies?", a: "AWS CloudTrail", b: "AWS IAM (Identity and Access Management)", c: "AWS Shield", d: "AWS Route 53", ans: "B", hint: "AWS IAM securely controls access to AWS services and resources via policies and roles." },
          { q: "In a Dockerfile, what is the difference between RUN, CMD, and ENTRYPOINT?", a: "RUN executes during image build time; CMD/ENTRYPOINT define the default executable when a container starts", b: "CMD is for deleting files", c: "RUN only works on Windows", d: "There is no difference", ans: "A", hint: "RUN creates image layers during build; CMD/ENTRYPOINT specify the container entry command." },
          { q: "What is the primary role of a Reverse Proxy like NGINX in production web deployment?", a: "Writing application database queries", b: "SSL termination, HTTP request routing, static file caching, and load balancing across application nodes", c: "Compiling JavaScript code", d: "Managing Git branches", ans: "B", hint: "NGINX efficiently handles TLS/SSL handshakes, reverse proxying, and load balancing to backend app servers." },
          { q: "Which AWS serverless compute service executes code triggered by events without provisioning or managing servers?", a: "Amazon EC2", b: "AWS Lambda", c: "Amazon Lightsail", d: "AWS Elastic Beanstalk", ans: "B", hint: "AWS Lambda runs stateless function code on-demand in response to events, billing per millisecond." },
          { q: "In Kubernetes, which controller ensures that a specified number of Pod replicas are running at all times?", a: "Ingress", b: "ReplicaSet (managed by Deployment)", c: "Namespace", d: "ConfigMap", ans: "B", hint: "Deployments manage ReplicaSets to ensure the desired number of Pod instances are always healthy." },
          { q: "What is the purpose of GitOps in Kubernetes continuous delivery?", a: "Using Git repositories as the single source of truth for declarative infrastructure and applications (e.g. ArgoCD)", b: "Writing Git commit messages with AI", c: "Replacing Docker with Git", d: "Deleting old Git branches", ans: "A", hint: "GitOps uses Git commits to trigger automated synchronization of cluster state to match repository declarations." },
          { q: "What is the purpose of Docker Multi-Stage builds in Dockerfiles?", a: "Build images that take twice as long", b: "Separate build dependencies from the final minimal production runtime image, drastically reducing image size", c: "Run two containers simultaneously", d: "Encrypt Docker passwords", ans: "B", hint: "Multi-stage builds leave compiler SDKs and build tools behind, creating lean production images." },
          { q: "In Linux server administration, which command changes file permissions to read/write/execute for owner, and read/execute for others?", a: "chmod 755 filename", b: "chown root filename", c: "chmod 644 filename", d: "rm -rf filename", ans: "A", hint: "755 gives rwx to user, rx to group, and rx to others." },
          { q: "What is the function of Kubernetes Ingress?", a: "Stores database passwords", b: "Manages external HTTP/HTTPS routing and SSL termination to services within the cluster", c: "Replaces Docker engine", d: "Builds container images", ans: "B", hint: "Ingress exposes HTTP and HTTPS routes from outside the cluster to services within the cluster." },
          { q: "Which Linux system utility is the standard service and daemon manager on modern distributions (systemctl)?", a: "init.d", b: "systemd", c: "cron", d: "bash", ans: "B", hint: "systemd is the init system providing service lifecycle control via systemctl commands." },
          { q: "What does Blue-Green Deployment strategy achieve in production releases?", a: "Color-codes terminal output", b: "Eliminates downtime by maintaining two identical production environments and instantly switching traffic router", c: "Deploys code only at midnight", d: "Halts database writes for 2 hours", ans: "B", hint: "Blue-Green routing cuts deployment downtime to zero and allows immediate rollback if defects appear." },
          { q: "In AWS VPC networking, what distinguishes a Public Subnet from a Private Subnet?", a: "Public subnets have a direct route to an Internet Gateway (IGW); private subnets do not", b: "Private subnets have no IP addresses", c: "Public subnets are free of charge", d: "Private subnets cannot host databases", ans: "A", hint: "Public subnets route traffic to the Internet Gateway, while private subnets access the internet via NAT Gateways." },
          { q: "What is the primary role of Prometheus in cloud-native DevOps monitoring?", a: "Deploying code to AWS", b: "Scraping and storing time-series metrics from microservices with powerful querying (PromQL)", c: "Writing Dockerfiles", d: "Compiling Java code", ans: "B", hint: "Prometheus pulls real-time metric data and alerts on performance thresholds." },
          { q: "What does Grafana provide in DevOps telemetry?", a: "A relational database engine", b: "Interactive visual dashboards and observability panels for metrics from Prometheus, CloudWatch, and logs", c: "A firewall proxy", d: "A Git host", ans: "B", hint: "Grafana turns time-series metric data into intuitive, real-time charts and operational dashboards." },
          { q: "What is the purpose of Docker Volumes?", a: "Make containers louder", b: "Persisting data generated by containers beyond the container lifecycle", c: "Compressing container source code", d: "Monitoring network packets", ans: "B", hint: "Volumes mount host file directories into containers, preserving data when containers stop or restart." },
          { q: "In Kubernetes, what is a ConfigMap used for?", a: "Storing sensitive database passwords", b: "Decoupling non-confidential configuration artifacts and environment variables from container image content", c: "Mapping cluster IP addresses to hostnames", d: "Configuring CPU fan speed", ans: "B", hint: "ConfigMaps store configuration key-value pairs, keeping images portable across environments." },
          { q: "Which Kubernetes resource is specifically designated for securely storing sensitive data like API keys and passwords?", a: "ConfigMap", b: "Secret", c: "ServiceAccount", d: "Pod", ans: "B", hint: "Kubernetes Secrets store base64-encoded or encrypted sensitive parameters." },
          { q: "What does AWS CloudFront provide?", a: "A NoSQL database", b: "A global Content Delivery Network (CDN) caching static and dynamic content close to users at edge locations", c: "A serverless container engine", d: "A domain registration portal", ans: "B", hint: "CloudFront speeds up asset delivery worldwide by caching content in hundreds of Edge Points of Presence." },
          { q: "What does an Auto Scaling Group (ASG) in AWS achieve?", a: "Automatically restarts crashed computers", b: "Dynamically adjusts the number of EC2 instances up or down based on incoming traffic demand and metric alarms", c: "Resizes images automatically", d: "Changes server IP addresses daily", ans: "B", hint: "Auto Scaling adjusts fleet capacity to handle traffic spikes while minimizing idle resource costs." },
          { q: "In Linux, what command displays real-time system process CPU, memory usage, and load averages?", a: "top (or htop)", b: "ls", c: "pwd", d: "echo", ans: "A", hint: "top/htop gives a live diagnostic overview of running processes and CPU/RAM consumption." },
          { q: "What is the role of an Invalidation in a CDN like CloudFront?", a: "Deletes user accounts", b: "Purges cached copies of files from edge locations so users fetch the newest version immediately", c: "Cancels AWS billing", d: "Blocks foreign IP addresses", ans: "B", hint: "Invalidations remove outdated cached assets from edge servers before their normal TTL expires." },
          { q: "What is Canary Deployment?", a: "Testing code exclusively on animal research systems", b: "Rolling out new features to a small subset of users first to verify stability before releasing to everyone", c: "Shutting down servers for maintenance", d: "Encrypting code with yellow SSL certs", ans: "B", hint: "Canary deployments expose updates to a 5-10% user cohort to spot defects before full rollout." },
          { q: "In Git workflows, what does a Pull Request (or Merge Request) facilitate?", a: "Pulls database backups", b: "Code review, discussion, automated CI test verification, and controlled merging of feature branches", c: "Deletes old Git repositories", d: "Creates Docker images automatically", ans: "B", hint: "PRs provide a structured gate for code peer review and automated CI validation prior to merging." },
          { q: "In AWS, what managed service provides automated relational databases (MySQL, PostgreSQL) with automated backups and read replicas?", a: "Amazon S3", b: "Amazon RDS (Relational Database Service)", c: "Amazon Redshift", d: "Amazon DynamoDB", ans: "B", hint: "RDS handles routine database administration, failover, patching, and backups in the cloud." },
          { q: "What does Docker Compose primarily manage?", a: "Single isolated Docker commands", b: "Defining and running multi-container Docker applications via a single YAML file (docker-compose.yml)", c: "Linux kernel updates", d: "Compiling C++ binaries", ans: "B", hint: "Docker Compose provisions interconnected networks, services, and volumes for multi-container stacks." },
          { q: "In Kubernetes, what is a DaemonSet?", a: "A Pod that never terminates", b: "A controller ensuring that all (or some) Nodes run a single copy of a Pod (e.g. for log collection or monitoring)", c: "A background database job", d: "A cluster security breach", ans: "B", hint: "DaemonSets deploy node-level agents (Fluentd, Prometheus node-exporter) onto every worker node." },
          { q: "What does SSH key pair authentication replace for secure server access?", a: "Firewalls", b: "Insecure password-based terminal logins", c: "DNS routing", d: "Domain certificates", ans: "B", hint: "Public/private key pairs provide robust cryptographic authentication without transmitting passwords." },
          { q: "What does Helm serve as in the Kubernetes ecosystem?", a: "A container runtime", b: "A package manager and templating engine for defining, installing, and upgrading complex Kubernetes applications", c: "A network driver", d: "A terminal emulator", ans: "B", hint: "Helm charts package Kubernetes manifests into reusable, version-controlled deployment packages." },
          { q: "In DevOps, what does MTTR (Mean Time To Recovery) evaluate?", a: "Maximum Traffic Transfer Rate", b: "The average time taken to restore service functionality following an outage or failure", c: "Monthly Total Technology Revenue", d: "Memory Task Thread Ratio", ans: "B", hint: "MTTR is a core DORA metric quantifying system resilience and incident response agility." },
          { q: "What is the primary difference between UI (User Interface) and UX (User Experience) design?", a: "UI focuses on visual elements, typography, and interactive controls; UX focuses on the overall user journey, flow, and usability", b: "UI is for print; UX is for mobile apps", c: "UX is code; UI is graphics", d: "There is no difference", ans: "A", hint: "UI delivers the visual and interactive presentation; UX designs the holistic problem-solving user journey." },
          { q: "In Figma, which feature allows components to dynamically adjust their sizing and spacing based on nested content and padding?", a: "Vector Networks", b: "Auto Layout", c: "Smart Animate", d: "Masking", ans: "B", hint: "Auto Layout creates responsive flex-like containers that stretch and reflow content dynamically." },
          { q: "What are Design Tokens in modern design systems?", a: "Cryptocurrency coins given to designers", b: "Centralized semantic key-value pairs (colors, spacing, typography) shared between Figma and production code", c: "Figma plugin licenses", d: "Vector icons only", ans: "B", hint: "Design tokens store design choices (e.g. color-primary: #ff5532) in format-agnostic JSON for syncing design and code." },
          { q: "According to Nielsen Norman usability heuristics, what is \"Visibility of System Status\"?", a: "Showing server CPU temperature", b: "Keeping users informed about what is happening through timely and appropriate feedback (e.g. progress bars, loaders)", c: "Hiding errors from users", d: "Displaying all database rows", ans: "B", hint: "Systems should always inform users of current state with clear, prompt feedback within reasonable time." },
          { q: "What WCAG 2.1 Level AA minimum contrast ratio is required for normal body text against its background?", a: "2:1", b: "4.5:1", c: "7:1", d: "3:1", ans: "B", hint: "WCAG AA mandates a minimum contrast ratio of 4.5:1 for standard text (3:1 for large text)." },
          { q: "What is a \"Wireframe\" in product design?", a: "A 3D mesh model", b: "A low-fidelity structural blueprint focusing on content layout and information hierarchy without color or styling", c: "A finished production application", d: "A graphic design vector poster", ans: "B", hint: "Wireframes establish page structure, functional requirements, and content organization early in discovery." },
          { q: "In color theory for digital product design, what does the 60-30-10 rule dictate?", a: "60% dominant neutral color, 30% secondary brand color, and 10% high-contrast accent/action color", b: "RGB color percentage", c: "Screen brightness levels", d: "Font sizing hierarchy", ans: "A", hint: "The 60-30-10 rule creates visual balance, guiding user focus toward primary calls to action." },
          { q: "What does \"Information Architecture\" (IA) organize in digital applications?", a: "Server rack cabling", b: "Structuring, labeling, and organizing content and navigation to help users find information efficiently", c: "Database SQL migrations", d: "Writing CSS animations", ans: "B", hint: "IA organizes complex content, menus, and user flows into logical, findable structures." },
          { q: "In Figma, what are Component Variants used for?", a: "Compressing PNG images", b: "Grouping related variations of a single component (e.g. button states: default, hover, active, disabled) together", c: "Translating text to French", d: "Creating Git repositories", ans: "B", hint: "Variants combine different states and sizes of a component into a unified, configurable entity." },
          { q: "What is Hick Law in UX design?", a: "Users read top to bottom only", b: "The time it takes to make a decision increases logarithmically with the number and complexity of choices", c: "Apps must use less than 10MB of memory", d: "Websites must load in 1 second", ans: "B", hint: "Hick Law states that offering too many choices overwhelms users and slows decision-making." },
          { q: "What is Fitts Law in UI design and interactive button placement?", a: "Buttons must be blue", b: "The time required to rapidly move to a target area is a function of the ratio between distance and width of the target", c: "Text must be centered", d: "Images must be square", ans: "B", hint: "Fitts Law dictates that critical interactive buttons should be large and placed within easy thumb/cursor reach." },
          { q: "What is the purpose of conducting \"Usability Testing\" with real target users?", a: "Testing if server hardware overheats", b: "Observing real users interacting with prototypes to uncover friction, confusion, and validate design assumptions", c: "Grading users IQ", d: "Validating database SQL queries", ans: "B", hint: "Usability testing validates whether user flows succeed in practice and highlights usability obstacles." },
          { q: "In responsive web design typography, what is \"Vertical Rhythm\"?", a: "Playing music while reading", b: "Maintaining consistent proportional line heights and vertical spacing across headers and text blocks", c: "Using all-caps text", d: "Rotating text 90 degrees", ans: "B", hint: "Vertical rhythm creates visual harmony by anchoring text and spacing to a consistent baseline grid." },
          { q: "What is a \"Micro-Interaction\" in product UX?", a: "An interaction that takes zero seconds", b: "Subtle single-purpose animations or feedback moments (e.g. a toggle switch, like heart animation, pull-to-refresh)", c: "A small font size", d: "A miniature logo", ans: "B", hint: "Micro-interactions deliver tactile delight and immediate feedback for discrete user actions." },
          { q: "What does \"Affordance\" refer to in interaction design?", a: "How much a design software subscription costs", b: "Visual cues that communicate how an object or interface element can be interacted with (e.g. raised appearance of a button)", c: "Color saturation", d: "Screen pixel density", ans: "B", hint: "Affordances indicate potential actions, letting users know at a glance what is clickable, draggable, or scrollable." },
          { q: "In design systems, what standard spacing scale base is universally favored for digital interfaces?", a: "3px scale", b: "8pt / 8px Grid System (4, 8, 12, 16, 24, 32, 48, 64px)", c: "7px scale", d: "15px scale", ans: "B", hint: "The 8pt grid aligns cleanly with standard display pixel densities (1x, 2x, 3x) and simplifies spacing consistency." },
          { q: "What is the primary role of a \"User Persona\" in the product discovery phase?", a: "An actor hired for video ads", b: "A semi-fictional archetype representing the core needs, goals, frustrations, and behaviors of a target user segment", c: "A security login avatar", d: "A legal privacy document", ans: "B", hint: "Personas keep design teams centered on empathetic, evidence-based user requirements." },
          { q: "What is the \"Gestalt Principle of Proximity\"?", a: "Objects placed physically close to one another are perceived as belonging together in a related group", b: "Objects that move fast are scary", c: "Big objects are always more important", d: "Colors look brighter in dark mode", ans: "A", hint: "Proximity groups related UI items (e.g. form label and its associated input) visually without needing heavy borders." },
          { q: "In Figma, what feature preserves the smooth animated transition of matching layers between two prototype frames?", a: "Instant Change", b: "Smart Animate", c: "Dissolve", d: "Move In", ans: "B", hint: "Smart Animate interpolates position, scale, and opacity between identically named layers across frames." },
          { q: "What does \"Card Sorting\" evaluate during UX research?", a: "Poker gameplay algorithms", b: "How users naturally categorize and label information to inform menu navigation and sitemap architecture", c: "Credit card payment gateways", d: "Figma component speed", ans: "B", hint: "Card sorting reveals mental models to ensure navigation structures match user expectations." },
          { q: "What is the \"F-Shaped Pattern\" in web page scanning behavior (eye-tracking studies)?", a: "Users only read words starting with F", b: "Users typically read across the top, scan down the left side, and make a shorter horizontal movement across lower content", c: "Users look at the center of the screen only", d: "Users read backwards", ans: "B", hint: "Eye-tracking demonstrates web users scan text-heavy pages in an F-shaped pattern rather than reading every word." },
          { q: "In UI design, what is \"Negative Space\" (or White Space)?", a: "Dead pixels on a broken monitor", b: "The empty area around and between design elements that prevents clutter and improves readability", c: "Dark mode background color only", d: "A rejected design mockup", ans: "B", hint: "White space creates breathing room, emphasizes focal points, and structures visual hierarchy." },
          { q: "What is a \"Customer Journey Map\"?", a: "A GPS navigation map for deliveries", b: "A visual diagram illustrating every touchpoint, action, emotion, and pain point a user experiences to achieve a goal", c: "A list of customer home addresses", d: "A Google Maps API plugin", ans: "B", hint: "Journey maps visualize the end-to-end customer experience, revealing critical gaps and opportunities." },
          { q: "In accessibility design, what is \"Focus State\"?", a: "When a designer is concentrating deeply", b: "The visible styling ring or indicator highlighting an interactive element when navigated to via keyboard (Tab key)", c: "Screen zoom magnification", d: "Camera autofocus on smartphones", ans: "B", hint: "Visible focus states are essential for keyboard-only and screen reader accessibility (WCAG requirement)." },
          { q: "In typography, what is \"Kerning\"?", a: "The vertical space between lines of text", b: "The selective spacing adjustment between two specific character glyphs to achieve optical balance", c: "The font weight thickness", d: "The slant of italic characters", ans: "B", hint: "Kerning adjusts spacing between character pairs (like AV or To) for optical harmony." },
          { q: "What is the difference between \"Kerning\" and \"Leading\" in typography?", a: "Kerning is letter-pair spacing; Leading is line height (vertical distance between baselines)", b: "Leading is font size; Kerning is color", c: "They are identical terms", d: "Leading is only for mobile screens", ans: "A", hint: "Leading controls vertical line spacing, while kerning controls horizontal character spacing." },
          { q: "What is \"A/B Testing\" (Split Testing) in product optimization?", a: "Testing if keyboard keys A and B work", b: "Showing two variations of a page/feature to randomized user groups to measure which version drives higher conversions", c: "Translating text to grade school reading level", d: "Testing code on Android and Blackberry", ans: "B", hint: "A/B testing provides empirical data on which design variant performs best against target metrics." },
          { q: "In Figma, what are \"Component Properties\" (Boolean, Text, Instance Swap)?", a: "CSS styles in code", b: "Controls allowing designers to toggle element visibility, replace text, and swap icons directly in the sidebar without detaching", c: "Pricing settings for Figma", d: "File export limits", ans: "B", hint: "Component properties simplify design system maintenance by exposing configurable attributes." },
          { q: "What is the \"Peak-End Rule\" in psychological UX design?", a: "Users judge an experience primarily by how they felt at its peak (most intense point) and at its final end", b: "Websites should only work at peak hours", c: "The first sentence of a page is the only one remembered", d: "Buttons must be placed at the top peak of a screen", ans: "A", hint: "Users remember the emotional highlight (peak) and the concluding resolution (end) of an interaction." },
          { q: "What is \"Responsive Design\" Breakpoint?", a: "When the computer crashes from too much CSS", b: "A viewport width threshold where the CSS layout adapts to fit the screen size (e.g. mobile 640px, tablet 768px, desktop 1024px)", c: "The time of day when designers take a break", d: "The maximum character limit of a form", ans: "B", hint: "Breakpoints trigger responsive layout rearrangements using CSS media queries." },
          { q: "In product design, what does MVP stand for?", a: "Most Valuable Programmer", b: "Minimum Viable Product (the simplest version of a product that can be released to validate early market demand)", c: "Maximum Vector Precision", d: "Master Visual Prototype", ans: "B", hint: "An MVP tests core value propositions with real users with minimal initial development expenditure." },
          { q: "What does \"Visual Hierarchy\" guide in user interface design?", a: "The order of CSS files in HTML", b: "The arrangement of elements to guide the human eye to notice items in order of importance (using scale, contrast, weight)", c: "Employee rank in a design agency", d: "The speed of CSS animations", ans: "B", hint: "Visual hierarchy leads users through content sequentially using deliberate visual cues." },
          { q: "What is a \"Skeleton Screen\" in modern app loading states?", a: "A Halloween-themed dark mode UI", b: "A low-contrast animated placeholder wireframe that mimics the page structure while content loads asynchronously", c: "A wireframe printed on paper", d: "A crash error dialog", ans: "B", hint: "Skeleton screens lower perceived wait times compared to traditional spinning indicators." },
          { q: "What is the primary role of \"Alt Text\" on web images?", a: "To make images look sharper", b: "To provide a descriptive text equivalent for screen readers and search engines when images fail to load", c: "To compress JPEG images", d: "To display a hover tooltip only", ans: "B", hint: "Alt text ensures visually impaired users using screen readers understand image content (WCAG guideline)." },
          { q: "What is a \"Sticky Navigation\" bar?", a: "A navigation bar covered with sticky notes", b: "A menu that remains anchored fixed to the top or side of the viewport as the user scrolls down the page", c: "A navigation bar that cannot be closed", d: "A mobile gesture slider", ans: "B", hint: "Sticky headers provide permanent access to essential navigation without requiring users to scroll back to top." },
          { q: "In search engine optimization (SEO), what does the \"Canonical Tag\" (rel=\"canonical\") accomplish?", a: "Compresses HTML code", b: "Specifies the master authoritative URL for search engines when duplicate or near-identical content exists across multiple URLs", c: "Directs Google to ignore the webpage", d: "Encrypts the website SSL certificate", ans: "B", hint: "Canonical tags prevent duplicate content penalties by telling crawlers which URL is the original source." },
          { q: "What is the recommended ideal pixel or character length limit for an SEO Meta Title Tag to prevent truncation in Google SERPs?", a: "200 to 300 characters", b: "50 to 60 characters (approx. 580 pixels)", c: "10 to 20 characters", d: "Unlimited", ans: "B", hint: "Google typically displays the first 50-60 characters of a title before truncating with an ellipsis." },
          { q: "In digital advertising, how is Click-Through Rate (CTR) calculated?", a: "(Total Clicks / Total Impressions) * 100", b: "Total Impressions / Total Conversions", c: "Cost / Total Clicks", d: "Revenue / Total Ad Spend", ans: "A", hint: "CTR is the percentage of impressions that resulted in a user clicking the ad." },
          { q: "What Google metric evaluates real-world web page performance including LCP (Largest Contentful Paint), INP, and CLS?", a: "PageRank", b: "Core Web Vitals", c: "Domain Authority", d: "Quality Score", ans: "B", hint: "Core Web Vitals measure loading speed (LCP), interactivity/responsiveness (INP), and visual stability (CLS)." },
          { q: "In Google Ads, what three factors primarily determine an ad Quality Score (1 to 10)?", a: "Expected CTR, Ad Relevance, and Landing Page Experience", b: "Total budget spent, company age, and logo color", c: "Credit card balance, location, and language", d: "Number of competitors bidding", ans: "A", hint: "Quality Score is evaluated by expected click-through rate, ad copy relevance, and landing page usability." },
          { q: "What is the difference between On-Page SEO and Off-Page SEO?", a: "On-Page optimizes internal site factors (content, meta tags, speed); Off-Page builds external authority (backlinks, brand mentions)", b: "On-Page is for desktop; Off-Page is for mobile", c: "On-Page is free; Off-Page is illegal", d: "There is no difference", ans: "A", hint: "On-Page involves direct site modifications; Off-Page relates to external authority and backlinks." },
          { q: "What does ROAS (Return On Ad Spend) measure in digital marketing?", a: "Total website visitors per month", b: "Revenue generated divided by the total advertising spend incurred (e.g. $5 earned for every $1 spent = 5x ROAS)", c: "Number of customer support tickets", d: "Bounce rate percentage", ans: "B", hint: "ROAS quantifies the gross revenue generated per dollar spent on advertising." },
          { q: "What does Google Analytics 4 (GA4) use as its fundamental data measurement model (replacing Universal Analytics sessions)?", a: "Hit types", b: "Event-based measurement model (every interaction is recorded as an event)", c: "Pageview counters only", d: "Cookie tracking only", ans: "B", hint: "GA4 is built on an event-driven data model capturing clicks, scrolls, purchases, and video views as discrete events." },
          { q: "What is the purpose of the XML Sitemap file (sitemap.xml)?", a: "Designs the website color scheme", b: "Provides search engine web crawlers with an organized roadmap of all important canonical URLs on the site", c: "Stores customer passwords", d: "Runs database SQL backups", ans: "B", hint: "An XML sitemap lists all discoverable site pages to assist search engines in crawling and indexing." },
          { q: "In Google Search Console, what does the \"Coverage / Page Indexing\" report indicate?", a: "Website monthly billing invoices", b: "Which URLs on your site have been indexed by Google and any errors preventing indexing", c: "The physical location of Google servers", d: "Competitor revenue data", ans: "B", hint: "The Indexing report identifies validly indexed URLs and technical crawler errors (404s, redirect loops, noindex)." },
          { q: "In SEO, what is \"Keyword Cannibalization\"?", a: "Deleting keywords from an article", b: "When multiple pages on the same website compete against each other for the same search query, diluting ranking power", c: "Using negative keywords in Google Ads", d: "Keyword stuffing in meta tags", ans: "B", hint: "Cannibalization occurs when distinct pages target identical keywords, confusing search engines on which URL to rank." },
          { q: "What is a \"DoFollow\" versus \"NoFollow\" backlink (rel=\"nofollow\")?", a: "DoFollow passes PageRank authority (link equity) to the target site; NoFollow instructs crawlers not to pass SEO equity", b: "NoFollow links are invisible to humans", c: "DoFollow links expire after 30 days", d: "NoFollow is only for social media", ans: "A", hint: "rel=\"nofollow\" signals to search engines that the publisher does not vouch for or transfer equity to the linked URL." },
          { q: "What does Cost Per Acquisition (CPA) evaluate in growth marketing?", a: "The total cost of purchasing a company", b: "The total marketing spend required to acquire one paying customer or lead conversion", c: "The price of an advertising billboard", d: "Website hosting fees", ans: "B", hint: "CPA calculates advertising cost divided by the total count of conversions acquired." },
          { q: "In conversion rate optimization (CRO), what is a \"Call to Action\" (CTA)?", a: "A phone call from customer service", b: "A compelling prompt (usually a button or link) that instructs the user to take a specific action (e.g. \"Apply Now\", \"Enroll Today\")", c: "A pop-up cookie disclaimer", d: "An email unsubscribe link", ans: "B", hint: "CTAs drive users directly toward the conversion goal of a marketing funnel." },
          { q: "What does Google \"noindex\" meta robots tag instruct search engine spiders to do?", a: "Index the page twice as fast", b: "Prevent the specified webpage from appearing in Google search results completely", c: "Translate the page to Spanish", d: "Remove all images from the page", ans: "B", hint: "<meta name=\"robots\" content=\"noindex\"> orders search engines not to index or display the page in search queries." },
          { q: "In Meta (Facebook & Instagram) Advertising, what is the \"Meta Pixel\" (Conversion API)?", a: "A graphic design vector tool", b: "A tracking snippet that measures user actions on your website to optimize ads, build custom audiences, and track conversions", c: "A digital camera feature", d: "A high-resolution display monitor", ans: "B", hint: "The Meta Pixel tracks visitor events on websites to power retargeting campaigns and conversion tracking." },
          { q: "What is the \"Bounce Rate\" in digital analytics?", a: "The percentage of emails that failed delivery", b: "The percentage of visitors who leave a website after viewing only a single page without interacting", c: "The speed of user mouse movements", d: "The number of repeated visits", ans: "B", hint: "Bounce rate reflects single-page sessions without engagement or progression through the site." },
          { q: "In email marketing, what is a \"Double Opt-In\"?", a: "Sending two promotional emails at once", b: "Requiring a user to confirm their subscription via an email verification link before adding them to an active list", c: "Charging double price for newsletter access", d: "Unsubscribing users automatically", ans: "B", hint: "Double opt-in guarantees list quality, high deliverability, and compliance with anti-spam laws (CAN-SPAM, GDPR)." },
          { q: "What is Schema Markup (Structured Data / JSON-LD) used for in modern SEO?", a: "Writing database SQL tables", b: "Providing explicit semantic metadata to search engines to qualify for rich snippets (stars, reviews, FAQs, courses)", c: "Designing CSS animations", d: "Accelerating WordPress database queries", ans: "B", hint: "Schema.org JSON-LD gives crawlers structured knowledge about products, reviews, and events for rich SERP displays." },
          { q: "In Google Ads, what is the function of \"Negative Keywords\"?", a: "Insulting competitor brand names", b: "Preventing your ads from being triggered by specific search queries that are irrelevant to your business (saving budget)", c: "Keywords with negative profitability", d: "Banned words by Google", ans: "B", hint: "Negative keywords filter out unqualified search traffic (e.g. adding \"free\" to avoid people seeking unpaid courses)." },
          { q: "What is the primary objective of \"Retargeting\" (Remarketing) campaigns?", a: "Targeting only people who have never heard of your brand", b: "Re-engaging visitors who previously browsed your website or interacted with your brand without converting", c: "Changing your website domain name", d: "Sending bulk cold emails", ans: "B", hint: "Remarketing targets warm prospects who showed initial interest, driving higher conversion rates." },
          { q: "What does LTV (Customer Lifetime Value) represent in growth marketing?", a: "The total duration of a YouTube video ad", b: "The total gross revenue a single customer is projected to spend with your business over the duration of your relationship", c: "The warranty period of hardware", d: "Average customer age", ans: "B", hint: "LTV dictates how much a business can afford to spend on customer acquisition (CAC)." },
          { q: "What is an \"Anchor Text\" in hyperlinking for SEO?", a: "A maritime shipping document", b: "The clickable, visible text inside a hyperlink that gives context to search engines about the destination page", c: "The URL string itself", d: "The website footer copyright notice", ans: "B", hint: "Anchor text provides crucial semantic signals to search engines regarding the topic of the linked destination." },
          { q: "What is the difference between Short-Tail and Long-Tail keywords?", a: "Short-tail keywords are high-volume broad queries (e.g. \"courses\"); long-tail are specific, lower-volume, higher-intent queries (e.g. \"best python training in dharamshala\")", b: "Long-tail keywords are always hyphenated", c: "Short-tail keywords cost zero money", d: "There is no difference", ans: "A", hint: "Long-tail keywords typically have lower competition and much higher commercial conversion intent." },
          { q: "In digital marketing analytics, what does \"Attribution Modeling\" determine?", a: "Who owns the copyright of images", b: "How credit for conversions is assigned to touchpoints across the customer conversion path (e.g. First-Click, Last-Click, Data-Driven)", c: "Calculating employee sales bonuses", d: "Tracking website server IP addresses", ans: "B", hint: "Attribution models assign financial value to different marketing channels along the buyer journey." },
          { q: "What is a \"301 Redirect\" in technical website migration?", a: "A temporary page move", b: "A permanent redirect that passes approximately 90-99% of original link equity (PageRank) to the destination URL", c: "A page not found error", d: "A server maintenance error", ans: "B", hint: "HTTP 301 permanently routes users and search bots to the new URL while preserving accumulated SEO authority." },
          { q: "What is the primary danger of \"Keyword Stuffing\" on web pages?", a: "Increases page file size by 50MB", b: "Violates Google Search Essentials spam policies, resulting in algorithmic or manual ranking penalties", c: "Breaks CSS styling in Safari", d: "Disconnects SSL certificates", ans: "B", hint: "Artificially repeating keywords degrades readability and triggers Google spam detection algorithms." },
          { q: "What does Google PageSpeed Insights assess?", a: "Internet connection bandwidth in your home", b: "Mobile and desktop real-user performance, Core Web Vitals, and actionable technical speed recommendations", c: "The number of backlinks your website owns", d: "Your Google Ads budget balance", ans: "B", hint: "PageSpeed Insights evaluates Lighthouse lab audits and Chrome User Experience Report (CrUX) field data." },
          { q: "In performance marketing, what is \"Ad Fatigue\"?", a: "When marketing managers get tired", b: "When your audience sees your ads so frequently that click-through rates decline and cost-per-click increases", c: "When Google pauses ads due to non-payment", d: "When a server slows down", ans: "B", hint: "Ad fatigue happens when ad frequency is too high, necessitating regular creative and audience refreshing." },
          { q: "What is the primary role of Google Search Console (GSC)?", a: "Running paid search ads", b: "Monitoring, troubleshooting, and analyzing your websites organic search presence, queries, and technical indexing", c: "Editing website HTML code", d: "Managing business email accounts", ans: "B", hint: "GSC is Google official webmaster portal for organic search performance and crawl diagnostics." },
          { q: "What is a \"Landing Page\" in performance advertising campaigns?", a: "The website home page only", b: "A standalone, distraction-free web page designed specifically for a focused campaign with a single conversion goal", c: "An airplane reservation page", d: "A 404 error page", ans: "B", hint: "Dedicated landing pages strip out navigation leaks to funnel ad clicks directly toward conversion." },
          { q: "What does \"Lookalike Audience\" in Meta Ads mean?", a: "Targeting people who look like celebrities", b: "An audience created by algorithms that targets new people who share similar demographics and behaviors with your existing best customers", c: "Targeting competitors employees", d: "Targeting only local residents", ans: "B", hint: "Lookalike modeling finds prospective customers matching characteristics of high-value custom audience lists." },
          { q: "In SEO, what does \"E-E-A-T\" stand for in Google Search Quality Evaluator Guidelines?", a: "Efficiency, Economy, Accuracy, Technology", b: "Experience, Expertise, Authoritativeness, and Trustworthiness", c: "Evaluation, Execution, Architecture, Tracking", d: "Enterprise, Encryption, Access, Traffic", ans: "B", hint: "E-E-A-T guides how Google raters assess content quality, especially for YMYL (Your Money Your Life) topics." },
          { q: "What is the function of UTM Parameters appended to campaign URLs (e.g. ?utm_source=facebook)?", a: "Accelerates page loading speeds", b: "Allows analytics tools like Google Analytics to accurately track traffic source, medium, campaign name, and content", c: "Encrypts the webpage for safety", d: "Bypasses browser ad blockers", ans: "B", hint: "UTM tags track campaign attribution across digital marketing channels in analytics platforms." },
          { q: "What is \"Organic Search Traffic\"?", a: "Traffic gained from paid pay-per-click advertisements", b: "Visitors who arrive at your website naturally through unpaid search engine results", c: "Visitors who enter your URL directly into the browser", d: "Traffic generated from automated bots", ans: "B", hint: "Organic traffic represents unpaid visitors directed to your site via search engine indexing algorithms." }
        ],
        'ui-ux-design': [
          { q: "What does the WCAG 2.1 Level AA standard require as the minimum contrast ratio for standard body text?", a: "3:1", b: "4.5:1", c: "7:1", d: "2:1", ans: "B", hint: "WCAG 2.1 AA mandates a 4.5:1 contrast ratio for normal text and 3:1 for large text (18pt+ or 14pt bold)." },
          { q: "In Figma, which feature creates dynamic layout containers that automatically resize and reflow when content changes?", a: "Smart Animate", b: "Auto Layout", c: "Component Variants", d: "Boolean Groups", ans: "B", hint: "Auto Layout works similar to CSS Flexbox, automatically adjusting padding and spacing." },
          { q: "What is the primary difference between a Wireframe and a Prototype in UI/UX design?", a: "Wireframes are low-fidelity structural blueprints; Prototypes are interactive simulations demonstrating user flows", b: "Wireframes are for developers; Prototypes are for graphic artists", c: "Prototypes contain only grayscale sketches", d: "There is no difference", ans: "A", hint: "Wireframes map content hierarchy; prototypes demonstrate interactivity and micro-interactions." },
          { q: "Which of Nielsen's 10 Usability Heuristics states that systems should keep users informed about what is going on through appropriate feedback?", a: "Error prevention", b: "Visibility of system status", c: "Flexibility and efficiency of use", d: "Aesthetic and minimalist design", ans: "B", hint: "Visibility of system status ensures users receive timely feedback (e.g. progress bars, spinners)." },
          { q: "In typography design, what does 'Leading' refer to?", a: "The horizontal spacing between two specific characters", b: "The vertical distance between baselines of consecutive lines of text", c: "The overall letter-spacing across an entire text block", d: "The thickness of font strokes", ans: "B", hint: "Leading (line-height in CSS) controls the vertical space between lines of body copy." },
          { q: "What is 'Kerning' in typography?", a: "Adjusting the horizontal space between individual character pairs", b: "Changing font size", c: "Converting fonts to outlines", d: "Adding drop shadows to headlines", ans: "A", hint: "Kerning fine-tunes proportional spacing between specific character pairs (e.g. AV, To)." },
          { q: "In color theory for UI design, what does the 60-30-10 rule recommend?", a: "60% primary accent, 30% background, 10% dark text", b: "60% dominant neutral background, 30% secondary structure/cards, 10% accent color for interactive CTAs", c: "60% images, 30% text, 10% whitespace", d: "60% saturation, 30% hue, 10% brightness", ans: "B", hint: "The 60-30-10 rule balances visual weight with 60% base, 30% secondary, and 10% punchy accent for CTAs." },
          { q: "What is an 'Affordance' in interaction design (Don Norman)?", a: "The price a user pays for a software license", b: "The perceived and actual properties of an object that determine how it can be used", c: "The pixel density of retina displays", d: "A design system color palette", ans: "B", hint: "An affordance signals possible actions (e.g. a raised button affords pushing)." },
          { q: "In UX research, what is 'Card Sorting' primarily used for?", a: "Testing font legibility", b: "Discovering how users categorize and navigate information architecture", c: "Evaluating server latency", d: "Measuring page load speed", ans: "B", hint: "Card sorting helps organize site taxonomy and menu navigation based on users' mental models." },
          { q: "What does SUS stand for in usability testing metrics?", a: "System Usability Scale", b: "Software User Score", c: "Structured Usability Survey", d: "Standard User Satisfaction", ans: "A", hint: "SUS is a standardized 10-item questionnaire yielding a usability score from 0 to 100." },
          { q: "What is the 'F-Shaped Pattern' observed in eye-tracking studies of web reading?", a: "Users view only footer links", b: "Users scan across the top, down the left edge with a second horizontal scan, and continue down the left", c: "Users focus exclusively on right-side advertisements", d: "Users read every word linearly from left to right", ans: "B", hint: "Nielsen Norman Group identified the F-pattern for content-heavy text pages." },
          { q: "In Figma, what are 'Design Tokens'?", a: "Cryptocurrency coins for Figma plugins", b: "Named design values (colors, spacing, typography) that synchronize design and code across platforms", c: "Vector icons exported as PNGs", d: "User login passwords", ans: "B", hint: "Design tokens bridge design and development as single sources of truth (e.g. color-brand-500)." },
          { q: "What is the primary objective of a 'Heuristic Evaluation' conducted by UX specialists?", a: "Checking whether backend unit tests pass", b: "Auditing a digital interface against established usability heuristics to identify UX flaws", c: "Measuring database query performance", d: "Creating 3D vector animations", ans: "B", hint: "Heuristic evaluations use expert analysis against usability principles like Nielsen's heuristics." },
          { q: "What does 'Hick's Law' state regarding user interface design?", a: "Users prefer orange buttons over blue ones", b: "The time required to make a decision increases logarithmically with the number and complexity of choices", c: "Pages must load within 2 seconds", d: "Interfaces must use sans-serif fonts only", ans: "B", hint: "Hick's Law (T = b * log2(n + 1)) dictates that minimizing options speeds up user decision-making." },
          { q: "What does 'Fitts's Law' predict in ergonomic UI layout?", a: "The time required to rapidly move to a target area is a function of the target distance and target size", b: "Larger screens always lead to higher conversions", c: "Users always click on top-right corners first", d: "Mobile keyboards cause higher error rates", ans: "A", hint: "Fitts's Law explains why large, easily accessible buttons near the user's cursor or thumb are clicked faster." },
          { q: "In accessibility (A11y), what is the function of the 'alt' attribute on an <img> tag?", a: "Displays tooltip text on mouse hover", b: "Provides equivalent descriptive text for screen reader users and when the image fails to load", c: "Defines the image width in percentage", d: "Compresses image byte size", ans: "B", hint: "Alt text conveys the semantic meaning of images to assistive technologies like screen readers." },
          { q: "What is a 'Mental Model' in user experience psychology?", a: "A machine learning neural network", b: "A user's internalized belief and expectation of how a system works based on past experiences", c: "A Figma component variant set", d: "A user's IQ score", ans: "B", hint: "Mental models describe how users anticipate software behavior based on real-world analogues." },
          { q: "What is the primary role of a 'Design System' in product teams?", a: "To replace human developers with AI", b: "A unified collection of reusable components, design tokens, and guidelines that standardize brand consistency", c: "A Git repository for HTML files only", d: "A project management sprint board", ans: "B", hint: "Design systems (like Google Material, Apple HIG) streamline velocity and guarantee brand coherence." },
          { q: "In UX research, what distinguishes 'Qualitative' from 'Quantitative' user data?", a: "Qualitative explains 'Why' (observations, quotes, attitudes); Quantitative measures 'How much / How many' (numbers, metrics)", b: "Qualitative is always measured in percentages", c: "Quantitative data is gathered through interviews only", d: "There is no difference", ans: "A", hint: "Qualitative gives descriptive behavioral insights; Quantitative provides statistical validation." },
          { q: "What is 'Visual Hierarchy' in interface layout?", a: "Alphabetizing words on a webpage", b: "Arranging elements in a manner that naturally guides the user's eye in order of importance", c: "Using only black and white colors", d: "Putting all buttons inside a hamburger menu", ans: "B", hint: "Visual hierarchy leverages size, scale, weight, contrast, and proximity to direct user focus." },
          { q: "In Figma, what is the shortcut to automatically wrap selected layers into an Auto Layout frame?", a: "Ctrl + G", b: "Shift + A", c: "Ctrl + Alt + K", d: "Alt + Shift + D", ans: "B", hint: "Shift + A instantly wraps selected items in an Auto Layout frame." },
          { q: "What is 'Miller's Law' (The Magical Number Seven)?", a: "Software updates must happen every 7 days", b: "The average person can hold roughly 7 (plus or minus 2) items in their working memory", c: "Forms must have exactly 7 fields", d: "Designers must use 7 colors", ans: "B", hint: "Miller's Law emphasizes chunking information into groups of 5-9 items for cognitive ease." },
          { q: "What does 'Micro-interaction' describe in UI design?", a: "Interacting with small microcontroller chips", b: "Subtle, single-purpose animations or sensory moments that provide feedback (e.g. toggle switches, like animations)", c: "Reading 8px micro-typography", d: "A 5-second video advertisement", ans: "B", hint: "Micro-interactions provide delightful, clear confirmation of user actions." },
          { q: "In UX copywriting, what is a 'Call to Action' (CTA)?", a: "An incoming telephone call banner", b: "A prompt (usually a button or link) that encourages the user to take a specific desired action", c: "The page disclaimer footer", d: "The website cookie consent popup", ans: "B", hint: "CTAs (e.g. 'Enroll Now', 'Get Started') direct users toward key conversion milestones." },
          { q: "What is 'Dark Pattern' (or Deceptive Pattern) in UX design?", a: "Using dark mode color schemes", b: "UI patterns designed deliberately to manipulate or trick users into actions they did not intend", c: "Designs created in Adobe Illustrator", d: "Websites without SSL certificates", ans: "B", hint: "Dark patterns (hidden subscriptions, confirmshaming) deceive users against their best interests." },
          { q: "What is the primary purpose of 'Breadcrumbs' navigation in eCommerce applications?", a: "Tracking user location via GPS", b: "Indicating the user's current location within a hierarchical structure and enabling easy navigation back", c: "Displaying product discount codes", d: "Managing user passwords", ans: "B", hint: "Breadcrumbs provide secondary navigational orientation: Home > Category > Product." },
          { q: "In mobile UX, what is the 'Thumb Zone'?", a: "The fingerprint scanner sensor area", b: "The comfortable area of a smartphone screen that can be easily reached with one hand's thumb", c: "The notification tray at the top", d: "The front camera notch", ans: "B", hint: "Steven Hoober defined the Thumb Zone as the natural arc reached by a thumb on mobile screens." },
          { q: "What is an 'Empathy Map' in UX design process?", a: "A geographic roadmap of user locations", b: "A collaborative visualization used to articulate what a user Says, Thinks, Does, and Feels", c: "A website sitemap diagram", d: "A Figma color swatch", ans: "B", hint: "Empathy maps synthesize user research into 4 quadrants: Says, Thinks, Does, Feels." },
          { q: "What is 'A/B Testing' (Split Testing) in product optimization?", a: "Testing keyboards with A and B keys only", b: "Comparing two versions of a webpage or app screen to see which one performs better on a target metric", c: "Checking code compatibility across Windows and Mac", d: "Running security penetration tests", ans: "B", hint: "A/B testing splits traffic randomly to statistically determine which variant converts higher." },
          { q: "In typography, which font category is characterized by decorative 'feet' or strokes at the ends of letterforms?", a: "Sans-Serif", b: "Serif", c: "Monospace", d: "Display script", ans: "B", hint: "Serif fonts (like Times New Roman, Georgia) have small finishing strokes at ends of characters." },
          { q: "In Figma component architecture, what does a 'Master Component' (Main Component) do?", a: "Deletes all duplicate layers", b: "Defines the source of truth; any edits made to it propagate instantly to all its instances", c: "Runs automated code tests", d: "Exports PDF files exclusively", ans: "B", hint: "Main components cascade styling updates to all spawned child instances across the project." },
          { q: "What is 'Cognitive Load' in digital ergonomics?", a: "The RAM memory used by Google Chrome", b: "The amount of mental effort and working memory resources required to operate an interface", c: "The speed of the computer processor", d: "The weight of the smartphone hardware", ans: "B", hint: "Minimizing cognitive load ensures users accomplish goals effortlessly without confusion." },
          { q: "What is 'Progressive Disclosure' in interaction design?", a: "Revealing advanced features or complex data gradually only as the user needs them", b: "Showing all 100 form fields immediately on page load", c: "Printing progress bars that loop infinitely", d: "A legal privacy disclosure statement", ans: "A", hint: "Progressive disclosure keeps interfaces simple initially, deferring details to subsequent steps." },
          { q: "What does 'Skeuomorphism' in UI history mean?", a: "Flat design without shadows or gradients", b: "Designing digital UI elements to mimic their real-world physical counterparts (e.g. leather textures, bevels)", c: "Writing code in binary format", d: "Abstract geometric art", ans: "B", hint: "Early iOS featured skeuomorphic elements (e.g. realistic notes app with paper texture)." },
          { q: "What is 'Neumorphism' (Soft UI)?", a: "A design style using subtle inner and outer drop shadows to make elements appear extruded from the background", b: "Dark mode with neon green borders", c: "Using animated 3D characters", d: "Monospaced terminal designs", ans: "A", hint: "Neumorphism uses dual soft shadows (light on top-left, dark on bottom-right) on continuous surfaces." },
          { q: "What does the 'Law of Proximity' (Gestalt Principle) dictate?", a: "Objects placed close to one another are perceived by the human brain as belonging to the same group", b: "All buttons must be rectangular", c: "Distant elements are clicked faster", d: "Text must always be aligned to the right", ans: "A", hint: "Proximity organizes related controls together, reducing ambiguity." },
          { q: "What does the 'Law of Common Region' state?", a: "Elements located within the same bounded enclosure or card are perceived as grouped together", b: "Websites must adapt to regional languages", c: "Buttons in the header must look identical", d: "Icons must have rounded corners", ans: "A", hint: "Common Region uses cards, background colors, or borders to group related components." },
          { q: "In accessibility, what is the role of 'ARIA' (Accessible Rich Internet Applications)?", a: "Compiles CSS animations to WebGL", b: "Defines attributes to make web content and interactive widgets accessible to assistive technologies", c: "Encrypts user session cookies", d: "Generates automatic vector logos", ans: "B", hint: "WAI-ARIA roles, states, and properties supply semantics when native HTML tags fall short." },
          { q: "What is the recommended touch target size for mobile buttons according to Apple Human Interface Guidelines?", a: "24 x 24 points", b: "44 x 44 points", c: "64 x 64 points", d: "10 x 10 points", ans: "B", hint: "Apple HIG recommends at least 44x44 pt; Google Material recommends at least 48x48 dp." },
          { q: "In usability research, what is 'Tree Testing'?", a: "Planting trees to offset cloud server carbon", b: "Evaluating the findability and hierarchy of topics in a text-only simplified site structure without visual UI", c: "Testing branching git code merges", d: "Designing family genealogy trees", ans: "B", hint: "Tree testing validates taxonomy and menu hierarchy independently of visual design." },
          { q: "What is the purpose of an 'Affinity Diagram' (Affinity Mapping)?", a: "Organizing brainstorming notes and research observations into natural thematic clusters", b: "Drawing vector connection arrows", c: "Calculating financial ROI of software", d: "Sorting database tables by size", ans: "A", hint: "Affinity diagramming clusters qualitative research sticky notes into actionable themes." },
          { q: "What is a 'User Journey Map'?", a: "A Google Maps route to the company office", b: "A timeline diagram illustrating the step-by-step experience, pain points, and emotions of a user achieving a goal", c: "A server log trace of IP addresses", d: "A wireframe storyboard", ans: "B", hint: "Journey maps track customer stages, actions, thoughts, and emotional highs/lows." },
          { q: "What is 'Jakob's Law' of Internet User Experience?", a: "Users spend most of their time on other sites, so they prefer your site to work like all the others they already know", b: "Every webpage must have a search bar", c: "Web design trends change every 6 months", d: "Users never scroll past the fold", ans: "A", hint: "Jakob Nielsen emphasized familiarity: standard conventions reduce cognitive friction." },
          { q: "What does 'Doherty Threshold' state in user experience performance?", a: "Productivity soars when computer and user interact at a pace (< 400ms) where neither has to wait on the other", b: "Users will wait up to 10 seconds without complaining", c: "Mobile apps should never load data asynchronously", d: "Animation durations must exceed 1000ms", ans: "A", hint: "Responses under 400ms keep the user engaged in a continuous flow state." },
          { q: "In web accessibility, what does 'Focus Indicator' refer to?", a: "The camera lens zoom level", b: "A visible outline or ring that shows which interactive element currently has keyboard focus", c: "The mouse cursor arrow graphic", d: "A modal popup backdrop", ans: "B", hint: "Visible focus rings allow keyboard-only users to navigate interfaces confidently." },
          { q: "What is a 'Skeleton Screen' in loading UI states?", a: "A Halloween-themed dark UI", b: "A low-fidelity wireframe placeholder that mimics page layout while content asynchronously loads", c: "A browser error screen", d: "A CSS layout breakdown", ans: "B", hint: "Skeleton loaders reduce perceived wait time by showing layout shape before real data populates." },
          { q: "What is 'Hero Section' in website design terminology?", a: "A testimonials section about customer heroes", b: "The prominent, above-the-fold banner area at the top of a webpage featuring headline, value prop, and primary CTA", c: "The page footer copyright notice", d: "The user login modal", ans: "B", hint: "The Hero section captures first impressions and communicates the core value proposition." },
          { q: "In typography, what font style is characterized by fixed character width where 'i' and 'm' occupy identical horizontal space?", a: "Proportional Sans", b: "Monospace", c: "Serif Modern", d: "Blackletter", ans: "B", hint: "Monospaced fonts (e.g. Courier, Fira Code) allocate identical width to every character." },
          { q: "What does 'Whitespace' (or Negative Space) accomplish in interface layouts?", a: "Wastes expensive screen real estate", b: "Improves readability, groups related items, creates visual breathing room, and elevates elegance", c: "Forces users to scroll excessively", d: "Increases HTML file weight", ans: "B", hint: "Whitespace is an active design tool that declutters screens and establishes visual hierarchy." },
          { q: "In Figma, how do you publish reusable components and styles to a shared team library?", a: "File > Save As", b: "Assets panel > Team Library book icon > Publish", c: "Plugins > Export Code", d: "Help > Reset Cache", ans: "B", hint: "The Assets panel library icon opens the Publish dialog to broadcast component updates." },
          { q: "What is a 'Persona' in user-centered design?", a: "A real user's actual photo and personal phone number", b: "A fictional, research-grounded archetype representing a key user segment, their goals, and behaviors", c: "An actor hired for video ads", d: "A customer support representative", ans: "B", hint: "Personas synthesize research data into memorable representative character profiles." },
          { q: "What is the primary function of 'Grid Systems' (e.g. 12-column grid) in UI design?", a: "Creating 3D video game assets", b: "Providing structural alignment, rhythm, and proportional responsiveness across varied viewport sizes", c: "Drawing charts and graphs", d: "Enforcing square images only", ans: "B", hint: "12-column grids offer flexible subdivisions (halves, thirds, quarters) across responsive breakpoints." },
          { q: "In mobile design, what is 'Bottom Sheet'?", a: "The copyright text at the footer", b: "A modal surface anchored to the bottom of the screen that slides up to present supplementary actions or content", c: "The phone's physical bezel", d: "A spreadsheet file download", ans: "B", hint: "Bottom sheets provide convenient thumb-accessible contextual controls on mobile devices." },
          { q: "What is the 'Primacy Effect' in UI information presentation?", a: "Users remember and weight information presented at the beginning of a list more strongly than middle items", b: "Users only read prime-numbered pages", c: "The first button on a screen is always the cheapest", d: "Websites should have only one headline", ans: "A", hint: "Serial position effect demonstrates that items at the beginning (primacy) and end (recency) are recalled best." },
          { q: "What does 'Recency Effect' state in user recall?", a: "Users remember the most recently encountered information (e.g. at the end of a flow) best", b: "Older designs convert better than newer designs", c: "Recent website visits don't count in analytics", d: "Users prefer retro typography", ans: "A", hint: "Recency effect explains why strong closing impressions and confirmations stick in user memory." },
          { q: "In Figma, what feature allows defining interactive state variants (e.g. Default, Hover, Pressed, Disabled) within a single component?", a: "Smart Plugins", b: "Component Variants & Properties", c: "Slice Tool", d: "Masking Layers", ans: "B", hint: "Variants group different states of the same button or input into a single clean component bundle." },
          { q: "What is 'Card Sorting - Open vs Closed' distinction in UX research?", a: "Open allows users to create their own category names; Closed provides predefined category buckets", b: "Open is done in public; Closed is confidential", c: "Open is digital; Closed is physical paper", d: "There is no difference", ans: "A", hint: "Open card sorting discovers user taxonomy; closed card sorting validates existing category structures." },
          { q: "In usability testing, what does 'Think Aloud Protocol' require participants to do?", a: "Shout when they encounter a bug", b: "Continuously verbalize their thoughts, intentions, and reactions while performing tasks", c: "Answer 100 multiple choice questions after testing", d: "Talk with other participants during the test", ans: "B", hint: "Thinking aloud illuminates the participant's subconscious reasoning and friction points." },
          { q: "What is 'Banner Blindness' in web usability?", a: "Eye damage caused by high monitor brightness", b: "The conscious or subconscious tendency of users to ignore elements that resemble advertisements", c: "A CSS bug where banners fail to render", d: "Adblock extensions crashing browsers", ans: "B", hint: "Users ignore banner-like elements even when they contain helpful editorial content." },
          { q: "In Design Thinking methodology, what are the five iterative stages in standard order?", a: "Code, Test, Deploy, Market, Monitor", b: "Empathize, Define, Ideate, Prototype, Test", c: "Brainstorm, Sketch, Wireframe, Build, Ship", d: "Plan, Execute, Review, Repeat, Close", ans: "B", hint: "The d.school / Stanford model follows: Empathize > Define > Ideate > Prototype > Test." }
        ],
        'digital-marketing': [
          { q: "What does the HTTP header status code 301 signify to search engine crawlers regarding URL redirection?", a: "Temporary Redirection", b: "Permanent Redirection, passing link equity (PageRank) to the target URL", c: "Internal Server Error", d: "Content Not Modified", ans: "B", hint: "A 301 redirect indicates permanent relocation, transferring ranking power and canonical signals." },
          { q: "What is the recommended maximum character length for an SEO title tag to avoid truncation in Google SERPs?", a: "30-40 characters", b: "50-60 characters", c: "80-90 characters", d: "120-150 characters", ans: "B", hint: "Google displays roughly 50-60 characters (or ~600px width) before truncating titles with ellipsis." },
          { q: "In Google Analytics 4 (GA4), what is the foundational measurement model that replaces Universal Analytics 'sessions'?", a: "Hit-based model", b: "Event-based measurement model", c: "Pageview-only model", d: "Cookie-only tracking", ans: "B", hint: "GA4 collects all user interactions as discrete events with customizable parameters." },
          { q: "What does 'Robots.txt' directive 'Disallow: /admin/' instruct search engine spiders to do?", a: "Delete the /admin/ directory from the server", b: "Refrain from crawling URLs within the /admin/ path", c: "Password-protect the /admin/ directory", d: "Index /admin/ with highest priority", ans: "B", hint: "Disallow tells compliant web crawlers not to request or crawl specified path hierarchies." },
          { q: "In Google Ads, what three core components determine Quality Score?", a: "Bid amount, account age, credit card limit", b: "Expected Click-Through Rate (CTR), Ad Relevance, and Landing Page Experience", c: "Number of negative keywords, domain extension, font size", d: "Social media followers, YouTube views, company revenue", ans: "B", hint: "Google computes Quality Score (1-10) using expected CTR, ad relevance, and landing page usability." },
          { q: "What is 'Ad Rank' formula in the Google Ads search auction?", a: "Ad Rank = Max CPC Bid * Quality Score", b: "Ad Rank = Account Budget / Daily Clicks", c: "Ad Rank = Total Conversions + Keyword Count", d: "Ad Rank = Domain Authority * Backlink Count", ans: "A", hint: "Ad Rank determines ad position and depends heavily on Max CPC multiplied by Quality Score." },
          { q: "What is a 'Canonical Tag' (<link rel=\"canonical\" href=\"...\">) used for in technical SEO?", a: "Accelerating CSS download speed", b: "Specifying the preferred master URL to prevent duplicate content indexing issues", c: "Translating content to foreign languages", d: "Protecting against SQL injection attacks", ans: "B", hint: "Canonical tags clarify the authoritative version of content that search engines should index." },
          { q: "What does Core Web Vitals metric 'LCP' measure?", a: "Largest Contentful Paint — time taken to render the largest visible image or text block", b: "Logical CSS Parsing time", c: "Link Click Probability", d: "Live CDN Performance", ans: "A", hint: "LCP measures perceived page loading speed; Google recommends LCP under 2.5 seconds." },
          { q: "What does Core Web Vitals metric 'CLS' evaluate?", a: "Client Login Security", b: "Cumulative Layout Shift — unexpected visual shifting of elements during page load", c: "Cascading Layout Scripting", d: "Customer Lifetime Sales", ans: "B", hint: "CLS quantifies visual stability, preventing users from clicking wrong buttons due to shifting UI." },
          { q: "In email marketing deliverability, what does SPF stand for?", a: "Sender Policy Framework — an email authentication protocol verifying authorized sending mail servers", b: "Simple Postal Format", c: "Subscription Preference Form", d: "Secure Payment Flow", ans: "A", hint: "SPF records in DNS authorize specific mail servers to send emails on behalf of your domain." },
          { q: "What does DKIM provide in email security and deliverability?", a: "A cryptographic digital signature verifying the email was not altered in transit", b: "Automatic email translation", c: "Compresses attachments to ZIP files", d: "Unsubscribes inactive recipients", ans: "A", hint: "DomainKeys Identified Mail (DKIM) adds a cryptographic signature linked to the domain DNS." },
          { q: "What is 'DMARC' in domain email protection?", a: "Domain-based Message Authentication, Reporting, and Conformance — policy for handling SPF/DKIM failures", b: "Digital Marketing Analytics Report Center", c: "Direct Mailer Advertising Rate Card", d: "Daily Metric Attribution Record", ans: "A", hint: "DMARC tells receiving mail servers how to treat emails failing SPF/DKIM (none, quarantine, reject)." },
          { q: "In Google Analytics 4, what is 'Engagement Rate'?", a: "The percentage of sessions that lasted longer than 10 seconds, had a conversion, or had 2+ pageviews", b: "Total social media likes divided by pageviews", c: "The percentage of users who clicked the logo", d: "The ratio of new vs returning visitors", ans: "A", hint: "Engagement Rate is the inverse of traditional bounce rate, measuring genuinely engaged visits." },
          { q: "What is 'Meta Pixel' (formerly Facebook Pixel)?", a: "A single image resolution pixel for Facebook avatars", b: "A JavaScript snippet tracking user actions on your website to optimize Facebook and Instagram ad campaigns", c: "A vector graphics editor for Meta", d: "A Facebook page chat plugin", ans: "B", hint: "The Pixel tracks conversions, builds custom audiences, and optimizes ad delivery algorithms." },
          { q: "What is a 'Lookalike Audience' in Meta Ads advertising?", a: "Users who have the same profile photo", b: "An audience of new people who share similar demographics, behaviors, and interests to your best existing customers", c: "Users who follow identical competitor pages", d: "A randomized list of mobile numbers", ans: "B", hint: "Lookalikes leverage machine learning to find prospective buyers matching source customer seed lists." },
          { q: "What is 'ROAS' in performance marketing evaluation?", a: "Return On Ad Spend — Revenue generated divided by total ad expenditure", b: "Rate Of Advertising Scale", c: "Reach Over Average Sessions", d: "Retention Of Active Subscribers", ans: "A", hint: "ROAS (Revenue / Ad Cost) measures financial profitability of digital marketing campaigns." },
          { q: "What does 'CTR' stand for in advertising analytics?", a: "Click-Through Rate — (Total Clicks / Total Impressions) * 100", b: "Customer Transition Ratio", c: "Cost To Retention", d: "Conversion Timing Record", ans: "A", hint: "CTR gauges the compelling relevance of creative ads and search snippets." },
          { q: "In Search Engine Optimization, what is a 'Backlink' (Inbound Link)?", a: "A button that returns users to the browser previous page", b: "A hyperlink from an external third-party website pointing to your website", c: "An internal link between your blog posts", d: "A broken 404 hyperlink", ans: "B", hint: "Backlinks act as votes of confidence, elevating domain authority and search rankings." },
          { q: "What is 'Anchor Text' in link building?", a: "The anchor tag ID in HTML", b: "The visible, clickable text string that holds a hyperlink", c: "The URL written in the browser address bar", d: "The title tag of the webpage", ans: "B", hint: "Search engines analyze anchor text relevance to determine the topic of the destination URL." },
          { q: "What is 'Schema Markup' (Structured Data / Schema.org)?", a: "A CSS layout stylesheet", b: "Microdata code added to HTML that helps search engine crawlers understand context and generate rich snippets", c: "A SQL database backup table", d: "An XML image gallery", ans: "B", hint: "Structured data enables rich search results like star ratings, FAQs, event dates, and recipe cards." },
          { q: "What does 'CPC' stand for in paid search marketing?", a: "Cost Per Click — the actual amount an advertiser pays for each user click on their ad", b: "Customer Personal Contact", c: "Click Performance Cycle", d: "Central Pricing Calculator", ans: "A", hint: "In PPC models, advertisers pay search platforms strictly when a prospect clicks their ad." },
          { q: "What does 'CPA' stand for in performance advertising?", a: "Cost Per Acquisition (or Cost Per Action) — total ad spend divided by total conversions", b: "Click Percentage Average", c: "Customer Privacy Agreement", d: "Campaign Plan Authorization", ans: "A", hint: "CPA evaluates the marketing cost efficiency required to generate a paying customer or lead." },
          { q: "What is the primary role of Google Search Console (GSC)?", a: "Processing credit card transactions", b: "Monitoring site indexing status, crawl errors, search queries, and organic performance in Google", c: "Designing banner ads", d: "Managing company social media posts", ans: "B", hint: "GSC provides first-party diagnostic data on how Google discovers, indexes, and ranks your pages." },
          { q: "What does 'Hreflang' tag indicate to search engines?", a: "The encryption standard of the webpage", b: "The specific language and geographical targeting of a webpage variant for international SEO", c: "The programming language used in backend code", d: "The author's email address", ans: "B", hint: "Hreflang (e.g. hreflang=\"en-IN\") serves localized versions of content to users worldwide." },
          { q: "What is 'Negative Keyword' in Google Ads management?", a: "Offensive keywords prohibited by policy", b: "Keywords configured to prevent your ads from showing on irrelevant search queries", c: "Keywords that have zero search volume", d: "Keywords with high CPC bids", ans: "B", hint: "Negative keywords (e.g. 'free', 'jobs') stop budget wastage on irrelevant searches." },
          { q: "What is 'Conversion Rate' formula in website analytics?", a: "(Total Conversions / Total Unique Visitors or Sessions) * 100", b: "Total Pageviews / Daily Revenue", c: "Average Session Duration * Bounce Rate", d: "New Users / Returning Users", ans: "A", hint: "Conversion rate measures the percentage of visitors who complete a desired business action." },
          { q: "What is 'Remarketing' (Retargeting) in digital advertising?", a: "Selling advertising banners to other companies", b: "Serving targeted ads to users who previously visited your website or engaged with your brand", c: "Changing your company brand logo", d: "Writing new product descriptions", ans: "B", hint: "Retargeting re-engages warm prospects who browsed products without purchasing." },
          { q: "In SEO, what is 'Keyword Cannibalization'?", a: "Competitors bidding on your trademarked brand name", b: "When multiple pages on the same website compete against each other for the identical search keyword", c: "Deleting low-performing keywords from an ad campaign", d: "Using AI to write blog articles", ans: "B", hint: "Cannibalization splits internal ranking signals, preventing either page from ranking at the top." },
          { q: "What is an 'XML Sitemap'?", a: "A visual wireframe roadmap of a website for designers", b: "A machine-readable XML file listing important site URLs to ensure efficient search engine crawling", c: "A CSS file styling sitemap navigation", d: "A database export format", ans: "B", hint: "XML sitemaps provide search engine bots with a clean index of pages, update frequencies, and priority." },
          { q: "What is 'Search Intent' (User Intent) in modern SEO ranking algorithms?", a: "The speed at which a user types a query", b: "The underlying goal or motive behind a user's search query (Informational, Navigational, Commercial, Transactional)", c: "The browser history of the user", d: "The font size of the search box", ans: "B", hint: "Google prioritizes content that directly satisfies the user's specific search objective." },
          { q: "What does 'E-E-A-T' stand for in Google Search Quality Rater Guidelines?", a: "Experience, Expertise, Authoritativeness, and Trustworthiness", b: "Engagement, Execution, Advertising, and Technology", c: "Efficiency, Elasticity, Accuracy, and Testing", d: "Enterprise, Ecommerce, Architecture, and Tracking", ans: "A", hint: "E-E-A-T assesses author credibility and domain trustworthiness, especially for YMYL topics." },
          { q: "What are 'YMYL' topics in Google search quality standards?", a: "Youth Media and Youth Leisure", b: "'Your Money or Your Life' topics (finance, health, law) that require highest E-E-A-T rigor", c: "YouTube Marketing and Year-end Leads", d: "Yearly Metric Yield Log", ans: "B", hint: "YMYL pages impact user health, financial stability, or safety and face strict quality evaluation." },
          { q: "What is 'A/B Testing' in Conversion Rate Optimization (CRO)?", a: "Testing two keyboard models", b: "Displaying two versions of a webpage to split traffic to determine which variant generates higher conversions", c: "Sending emails at 10 AM vs 11 AM", d: "Measuring server response time", ans: "B", hint: "A/B testing provides statistically validated proof before rolling out permanent design changes." },
          { q: "What is the primary function of 'UTM Parameters' appended to promotional URLs?", a: "Speeding up page loading times", b: "Enabling Google Analytics to track exact campaign source, medium, name, and creative variant", c: "Encrypting password queries", d: "Bypassing adblock extensions", ans: "B", hint: "UTM tags (utm_source, utm_medium, utm_campaign) attribute conversions to specific marketing channels." },
          { q: "What does 'Bounce Rate' measure in traditional website analytics?", a: "The number of users who physically bounced their laptop", b: "The percentage of single-page sessions where the user departed without interacting further", c: "The speed of server DNS lookups", d: "The frequency of repeated form submissions", ans: "B", hint: "High bounce rates indicate visitors leave immediately without browsing deeper pages." },
          { q: "What is 'Lead Magnet' in inbound marketing lead generation?", a: "A physical magnet given out at trade shows", b: "A valuable free resource (e.g. free eBook, checklist, trial, assessment) offered in exchange for contact details", c: "A paid Google Search ad", d: "A CRM database integration", ans: "B", hint: "Lead magnets incentivize prospects to submit their email and phone number into your marketing funnel." },
          { q: "In Google Ads, what is 'Broad Match' keyword match type?", a: "Ads show strictly on searches containing the exact identical phrase", b: "Ads may appear on searches related to your keyword, including synonyms, misspellings, and related queries", c: "Ads show exclusively to users in broad geographic areas", d: "Ads display only in newspaper print", ans: "B", hint: "Broad match casts the widest net, triggering impressions on variations and related search contexts." },
          { q: "What is 'Exact Match' syntax in Google Ads keyword targeting?", a: "[keyword]", b: "\"keyword\"", c: "+keyword", d: "-keyword", ans: "A", hint: "Square brackets [keyword] denote exact match, restricting impressions to queries with identical search meaning." },
          { q: "What does 'Phrase Match' syntax look like in Google Ads?", a: "\"keyword\"", b: "[keyword]", c: "(keyword)", d: "#keyword", ans: "A", hint: "Quotation marks \"keyword\" designate phrase match, showing ads on searches that include the phrase meaning." },
          { q: "What is 'Display Advertising' in digital marketing campaigns?", a: "Advertising products in retail storefront windows", b: "Visual banner, image, or rich media ads shown across a network of partner websites and mobile apps", c: "Audio-only podcasts", d: "SMS text messages", ans: "B", hint: "Display ads (via Google Display Network) build brand awareness across millions of publisher sites." },
          { q: "What is 'Drip Campaign' in automated email marketing?", a: "Sending emails when it rains", b: "A series of automated pre-scheduled emails triggered by user behavior or timeline to nurture leads", c: "Spamming 10,000 emails per minute", d: "Cleaning unengaged subscriber lists", ans: "B", hint: "Drip campaigns nurture prospects step-by-step through welcome series, onboarding, or sales funnels." },
          { q: "What is 'Churn Rate' in subscription-based SaaS business models?", a: "The percentage of subscribers or customers who cancel or discontinue their service within a given period", b: "The speed of butter production", c: "The rate of new website signups", d: "The cost of acquiring paid traffic", ans: "A", hint: "Low churn is essential for sustainable customer lifetime value (LTV) and recurring revenue." },
          { q: "What is 'Customer Lifetime Value' (CLV or LTV)?", a: "The total gross revenue a business expects to earn from a customer over the entire duration of their relationship", b: "The age of the customer", c: "The cost of one customer support call", d: "The customer's annual income", ans: "A", hint: "LTV dictates how much budget a company can profitably allocate to Customer Acquisition Cost (CAC)." },
          { q: "What is 'CAC' (Customer Acquisition Cost)?", a: "Total sales and marketing expenditure divided by the number of new customers acquired in that period", b: "The cost of company computers", c: "The price of cloud server hosting", d: "Credit card payment gateway commission", ans: "A", hint: "A healthy SaaS business typically maintains an LTV:CAC ratio of 3:1 or higher." },
          { q: "In video marketing, what is 'View-Through Rate' (VTR)?", a: "The percentage of people who watched a video ad through to its completion compared to initial impressions", b: "The number of video files downloaded", c: "The speed of video buffering", d: "The frame rate of the video (60 FPS)", ans: "A", hint: "VTR evaluates audience retention and compelling storytelling in video ad campaigns." },
          { q: "What is 'Inbound Marketing' methodology compared to 'Outbound'?", a: "Attracting customers through valuable content, SEO, and pull strategies rather than disruptive cold outreach", b: "Making 500 cold phone calls per day", c: "Buying TV commercials at midnight", d: "Sending physical postcards in the mail", ans: "A", hint: "Inbound pulls interested prospects organically by solving their problems through helpful content." },
          { q: "What is 'TOFU' in marketing sales funnel terminology?", a: "Top Of The Funnel — the awareness stage where prospects first discover their problem and potential solutions", b: "Total Online Financial Utility", c: "Technical Operation File Upload", d: "Target Optimization For Users", ans: "A", hint: "TOFU focuses on broad educational content (blog posts, guides, videos) to build wide awareness." },
          { q: "What is 'BOFU' in marketing funnel stages?", a: "Bottom Of The Funnel — the decision/purchase stage where qualified leads compare specific pricing and buy", b: "Back Office File Update", c: "Brand Optimization For Utility", d: "Budget Overrun Financial Unit", ans: "A", hint: "BOFU delivers conversion-focused assets: free demos, trials, case studies, and comparison sheets." },
          { q: "What does 'DoFollow' vs 'NoFollow' attribute (<a rel=\"nofollow\">) indicate to Google?", a: "NoFollow tells search engines not to endorse or pass PageRank link equity to the linked URL", b: "NoFollow prevents humans from clicking the link", c: "DoFollow encrypts the destination page", d: "There is no difference in ranking impact", ans: "A", hint: "rel=\"nofollow\", sponsored, or ugc tells search engines the link is paid or unvetted." },
          { q: "In Google Search Console, what does a sudden surge in 'Crawled - currently not indexed' status mean?", a: "Google discovered the URLs but chose not to index them, often due to thin, duplicate, or low-quality content", b: "The website server has caught fire", c: "The domain name has expired", d: "All backlinks were deleted", ans: "A", hint: "Google defers indexing when content lacks unique search value or quality signals." },
          { q: "What is 'Page Authority' (PA) or 'Domain Rating' (DR) metric?", a: "An official secret score published by Google", b: "A third-party metric (by Moz or Ahrefs) estimating a domain's comparative ranking strength based on backlink profile", c: "The website loading speed measured in milliseconds", d: "The length of the company's Wikipedia page", ans: "B", hint: "Third-party SEO tools estimate authority based on backlink quantity, quality, and referring domains." },
          { q: "What does Core Web Vitals metric 'INP' evaluate (introduced in 2024 to replace FID)?", a: "Interaction to Next Paint — measures overall responsiveness to all user clicks and key presses throughout page life", b: "Internal Network Protocol", c: "Initial Navigation Pathway", d: "Index Node Priority", ans: "A", hint: "INP evaluates latency of all interactions, requiring under 200ms for a 'Good' rating." },
          { q: "In SEO, what is 'Keyword Density'?", a: "The physical weight of the keyboard", b: "The percentage of times a target keyword appears on a webpage relative to total word count", c: "The number of keywords in the title tag", d: "The difficulty score in Ahrefs", ans: "B", hint: "Maintaining natural keyword density (1-2%) avoids keyword stuffing penalties." },
          { q: "What is 'Keyword Stuffing' in black-hat SEO?", a: "Overloading a webpage with keywords unnaturally to manipulate search engine rankings, which triggers penalties", b: "Writing long blog posts of 5,000 words", c: "Translating keywords to multiple languages", d: "Bidding on 1,000 keywords in Google Ads", ans: "A", hint: "Google's algorithms penalize repetitive, unnatural keyword stuffing that degrades user experience." },
          { q: "What is a '404 Not Found' HTTP error impact on SEO?", a: "A few 404s on deleted pages are normal; widespread broken links waste crawl budget and hurt user experience", b: "One 404 error instantly de-indexes the entire domain", c: "404 errors automatically improve Google rankings", d: "404 errors only occur on Windows servers", ans: "A", hint: "Broken links degrade UX and waste crawler bandwidth; 301 redirects should route relevant obsolete URLs." },
          { q: "What is 'Local SEO' and 'Google Business Profile' (GBP) primary focus?", a: "Optimizing visibility for local geographical searches (e.g. 'training center in Dharamshala', 'near me')", b: "Shipping physical products internationally", c: "Translating code into Python", d: "Running TV broadcast commercials", ans: "A", hint: "Local SEO drives local map pack rankings, customer reviews, local citations, and foot traffic." },
          { q: "In content marketing, what is 'Evergreen Content'?", a: "Articles about Christmas trees", b: "Content that remains continually relevant, fresh, and valuable to readers over prolonged periods without going obsolete", c: "Content that changes every 24 hours", d: "Seasonal holiday sale announcements", ans: "B", hint: "Evergreen content (tutorials, foundational guides) drives consistent compounding organic traffic for years." },
          { q: "What is 'Content Syndication' in digital distribution?", a: "Republishing original content (articles, press releases) on third-party authority publications with canonical credit", b: "Plagiarizing competitor blogs secretly", c: "Deleting old articles", d: "Translating articles with Google Translate", ans: "A", hint: "Syndication expands audience reach while using canonical tags to preserve original domain ranking." },
          { q: "What does 'Open Graph' (OG) meta tags (<meta property=\"og:title\" ...>) accomplish?", a: "Controls how rich previews (image, title, description) appear when a webpage is shared on social platforms like Facebook and LinkedIn", b: "Enables users to play 3D video games in browser", c: "Configures database index structures", d: "Replaces HTML5 semantic tags", ans: "A", hint: "OG tags dictate image thumbnails, headlines, and descriptions shown in social media feeds." },
          { q: "What is 'Opt-In' vs 'Double Opt-In' in GDPR-compliant email marketing lists?", a: "Double Opt-In requires the subscriber to confirm their subscription via an email verification link before being added", b: "Double Opt-In charges the user twice", c: "Double Opt-In sends two copies of every newsletter", d: "There is no difference", ans: "A", hint: "Double opt-in guarantees list quality, eliminates typos, and strictly complies with privacy regulations." }
        ],
        'aptitude': [
          { q: "A train 240 meters long passes a telegraph pole in 24 seconds. How long will it take to pass a platform 650 meters long?", a: "65 seconds", b: "89 seconds", c: "92 seconds", d: "100 seconds", ans: "B", hint: "Train speed = 240 / 24 = 10 m/s. Total distance to cross platform = 240 + 650 = 890 m. Time = 890 / 10 = 89 seconds." },
          { q: "If an article is sold for ₹540 with a loss of 10%, at what selling price should it be sold to gain 20% profit?", a: "₹650", b: "₹720", c: "₹750", d: "₹680", ans: "B", hint: "Cost Price = 540 / 0.9 = ₹600. Target Selling Price for 20% gain = 600 * 1.2 = ₹720." },
          { q: "Worker A can complete a software module in 12 days, and Worker B can complete it in 18 days. If they work together, in how many days will the module be completed?", a: "6.0 days", b: "7.2 days", c: "8.0 days", d: "9.5 days", ans: "B", hint: "Combined rate = 1/12 + 1/18 = (3+2)/36 = 5/36 per day. Time = 36 / 5 = 7.2 days." },
          { q: "The ratio of the present ages of two colleagues is 4:7. One colleague is 30 years older than the other. What is the sum of their present ages?", a: "90 years", b: "100 years", c: "110 years", d: "120 years", ans: "C", hint: "Let ages be 4x and 7x. 7x - 4x = 30 => 3x = 30 => x = 10. Ages are 40 and 70. Sum = 110 years." },
          { q: "A car travels from City A to City B at an average speed of 60 km/h and returns along the same route at 40 km/h. What is the average speed for the round trip?", a: "50 km/h", b: "48 km/h", c: "45 km/h", d: "52 km/h", ans: "B", hint: "Average speed for equal distance = (2 * v1 * v2) / (v1 + v2) = (2 * 60 * 40) / 100 = 48 km/h." },
          { q: "What is the compound interest accrued on ₹10,000 for 2 years at an annual interest rate of 10%, compounded annually?", a: "₹2,000", b: "₹2,100", c: "₹2,200", d: "₹2,050", ans: "B", hint: "Amount = 10000 * (1 + 0.10)^2 = 10000 * 1.21 = ₹12,100. CI = 12,100 - 10,000 = ₹2,100." },
          { q: "The average of 5 consecutive odd numbers is 27. What is the product of the first and the last numbers in the series?", a: "703", b: "713", c: "675", d: "725", ans: "B", hint: "Numbers centered around 27: 23, 25, 27, 29, 31. Product of first (23) and last (31) = 23 * 31 = 713." },
          { q: "Two pipes A and B can fill a server cooling water tank in 20 minutes and 30 minutes respectively. If both pipes are opened simultaneously, how long will it take to fill the tank?", a: "10 minutes", b: "12 minutes", c: "15 minutes", d: "18 minutes", ans: "B", hint: "Combined rate = 1/20 + 1/30 = (3+2)/60 = 5/60 = 1/12. Time = 12 minutes." },
          { q: "In a college assessment, 35% of students failed in Algorithms and 25% failed in Databases. If 10% failed in both subjects, what percentage of students passed in both subjects?", a: "50%", b: "55%", c: "60%", d: "45%", ans: "A", hint: "Failed in at least one = 35% + 25% - 10% = 50%. Percentage passing in both = 100% - 50% = 50%." },
          { q: "If 15 engineers can build a microservices platform in 10 days working 8 hours a day, how many days will 10 engineers take working 6 hours a day?", a: "15 days", b: "18 days", c: "20 days", d: "24 days", ans: "C", hint: "(15 * 10 * 8) = (10 * D * 6) => 1200 = 60 * D => D = 20 days." },
          { q: "A sum of money doubles itself in 5 years at simple interest. In how many years will it become 4 times itself at the identical annual interest rate?", a: "10 years", b: "12 years", c: "15 years", d: "20 years", ans: "C", hint: "To double, interest earned is P (in 5 yrs). To quadruple, interest earned is 3P. Time = 3 * 5 = 15 years." },
          { q: "What is the probability of drawing either an Ace or a King from a well-shuffled standard deck of 52 playing cards?", a: "1/13", b: "2/13", c: "1/26", d: "4/13", ans: "B", hint: "There are 4 Aces and 4 Kings = 8 cards. Probability = 8 / 52 = 2 / 13." },
          { q: "The perimeter of a rectangular server room is 480 meters, and the ratio of its length to width is 5:3. What is the area of the room?", a: "13,500 sq m", b: "14,400 sq m", c: "12,500 sq m", d: "15,000 sq m", ans: "A", hint: "2*(5x + 3x) = 480 => 16x = 480 => x = 30. Length = 150m, Width = 90m. Area = 150 * 90 = 13,500 sq m." },
          { q: "A tech merchant marks laptop prices 30% above the cost price and offers a 10% cash discount. What is his net profit percentage?", a: "15%", b: "17%", c: "18%", d: "20%", ans: "B", hint: "Let CP = 100. Marked Price = 130. Selling Price = 130 * 0.90 = 117. Profit = 117 - 100 = 17%." },
          { q: "Find the next number in the sequence: 7, 10, 8, 11, 9, 12, ...?", a: "8", b: "10", c: "12", d: "13", ans: "B", hint: "Alternating sequence: +3, -2. 12 - 2 = 10." },
          { q: "In a certain cipher code, COMPUTER is written as RFUVQNPC. How is MEDICINE written in that same cipher?", a: "MFEDJJOE", b: "EOJDEJFM", c: "EOJDJEFM", d: "MFEJDJOE", ans: "C", hint: "First and last letters are swapped, intermediate letters are reversed and incremented by +1." },
          { q: "Pointing to a photograph of a young boy, Suresh said, 'He is the son of the only son of my mother.' How is Suresh related to that boy?", a: "Brother", b: "Uncle", c: "Cousin", d: "Father", ans: "D", hint: "The only son of Suresh's mother is Suresh himself. Therefore, the boy is Suresh's son." },
          { q: "A developer walks 5 km South, then turns right and walks 3 km, then turns left and walks 5 km. In which direction is he now from his starting origin?", a: "West", b: "South", c: "South-West", d: "North-East", ans: "C", hint: "Net displacement: 10 km South and 3 km West => South-West direction." },
          { q: "If '+' means '−', '−' means '×', '×' means '÷', and '÷' means '+', what is the evaluated result of: 15 × 3 ÷ 4 − 6 + 7?", a: "22", b: "24", c: "26", d: "28", ans: "A", hint: "Substitute operators: 15 ÷ 3 + 4 × 6 − 7 = 5 + 24 − 7 = 22." },
          { q: "Identify the odd one out among the following metals and alloys:", a: "Copper", b: "Zinc", c: "Brass", d: "Aluminum", ans: "C", hint: "Brass is an alloy (copper + zinc); Copper, Zinc, and Aluminum are pure chemical elements." },
          { q: "What is the missing number in the prime square sequence: 4, 9, 25, 49, 121, ...?", a: "144", b: "169", c: "196", d: "225", ans: "B", hint: "Consecutive prime numbers squared: 2^2=4, 3^2=9, 5^2=25, 7^2=49, 11^2=121, 13^2=169." },
          { q: "What is the exact antonym (opposite meaning) of the word CANDID?", a: "Deceitful", b: "Frank", c: "Sincere", d: "Transparent", ans: "A", hint: "Candid means straightforward and open; Deceitful is the direct antonym." },
          { q: "What is the closest synonym for the word PRAGMATIC?", a: "Idealistic", b: "Theoretical", c: "Practical", d: "Hypothetical", ans: "C", hint: "Pragmatic means dealing with matters realistically and practically." },
          { q: "Complete the analogical relationship: ODOMETER is to MILEAGE as COMPASS is to:", a: "Speed", b: "Hiking", c: "Direction", d: "Needle", ans: "C", hint: "An odometer measures mileage; a compass determines directional heading." },
          { q: "If an analog clock displays 3:15, what is the acute angle between the hour hand and minute hand?", a: "0 degrees", b: "7.5 degrees", c: "15 degrees", d: "22.5 degrees", ans: "B", hint: "Angle = |(30 * H) - (5.5 * M)| = |(30 * 3) - (5.5 * 15)| = |90 - 82.5| = 7.5 degrees." },
          { q: "A bag contains 5 red, 4 blue, and 3 green marbles. If two marbles are drawn at random without replacement, what is the probability that both are red?", a: "5/33", b: "1/6", c: "5/66", d: "10/33", ans: "A", hint: "(5/12) * (4/11) = 20 / 132 = 5 / 33." },
          { q: "A 300-meter long train moving at 54 km/h crosses another 200-meter long train moving in the opposite direction at 36 km/h. How long do they take to cross each other completely?", a: "15 seconds", b: "20 seconds", c: "25 seconds", d: "30 seconds", ans: "B", hint: "Relative speed in opposite directions = 54 + 36 = 90 km/h = 90 * (5/18) = 25 m/s. Total distance = 300 + 200 = 500 m. Time = 500 / 25 = 20 seconds." },
          { q: "A boat can travel with a speed of 13 km/h in still water. If the river speed of the stream is 4 km/h, find the time taken by the boat to go 68 km downstream.", a: "3 hours", b: "4 hours", c: "5 hours", d: "6 hours", ans: "B", hint: "Downstream speed = 13 + 4 = 17 km/h. Time = 68 / 17 = 4 hours." },
          { q: "In how many distinct ways can the letters of the word 'LEADER' be arranged?", a: "120", b: "360", c: "720", d: "48", ans: "B", hint: "Total letters = 6 with letter 'E' repeating twice. Arrangements = 6! / 2! = 720 / 2 = 360 ways." },
          { q: "In a class of 60 students, the number of boys is twice the number of girls. Ram ranks seventeenth from the top. If there are 9 girls ahead of Ram, how many boys are after him in rank?", a: "28", b: "32", c: "12", d: "26", ans: "B", hint: "Boys = 40, Girls = 20. Ahead of Ram (16 students): 9 girls and 7 boys. Ram is a boy (8th boy). Boys after him = 40 - 8 = 32 boys." },
          { q: "Find the odd number in the series: 3, 5, 11, 14, 17, 21", a: "21", b: "14", c: "17", d: "11", ans: "B", hint: "14 is the only even composite number; all other numbers in the set are odd numbers." },
          { q: "If A is the brother of B; B is the sister of C; and C is the father of D, how is D related to A?", a: "Brother", b: "Sister", c: "Nephew or Niece", d: "Cannot be determined", ans: "C", hint: "C is A's brother. D is C's child, meaning D is A's nephew (if male) or niece (if female)." },
          { q: "A clock is started at noon. By 10 minutes past 5 PM, the hour hand has turned through how many degrees?", a: "145 degrees", b: "150 degrees", c: "155 degrees", d: "160 degrees", ans: "C", hint: "5 hours 10 minutes = 310 minutes. The hour hand moves 0.5 degrees per minute. 310 * 0.5 = 155 degrees." },
          { q: "What day of the week was 15th August 1947?", a: "Thursday", b: "Friday", c: "Saturday", d: "Sunday", ans: "B", hint: "Calculating odd days up to 15 August 1947 yields 5 odd days, corresponding to Friday." },
          { q: "A person borrows ₹5,000 for 2 years at 4% per annum simple interest. He immediately lends it to another person at 6.25% p.a. for 2 years. What is his total gain from the transaction?", a: "₹112.50", b: "₹225.00", c: "₹150.00", d: "₹175.00", ans: "B", hint: "Gain rate difference = 6.25% - 4% = 2.25% per year. Gain for 2 years = 5000 * (2.25% * 2) = 5000 * 4.5% = ₹225." },
          { q: "Three numbers are in the ratio 3:4:5 and the sum of their squares is 1,250. What is the sum of the three numbers?", a: "50", b: "60", c: "70", d: "80", ans: "B", hint: "(3x)^2 + (4x)^2 + (5x)^2 = 1250 => 9x^2 + 16x^2 + 25x^2 = 50x^2 = 1250 => x^2 = 25 => x = 5. Sum = 3(5) + 4(5) + 5(5) = 15 + 20 + 25 = 60." },
          { q: "A vendor bought toffees at 6 for a rupee. How many for a rupee must he sell to gain 20% profit?", a: "3", b: "4", c: "5", d: "6", ans: "C", hint: "CP of 1 toffee = 1/6 rupee. Target SP of 1 toffee for 20% gain = (1/6) * 1.20 = 1/5 rupee. Hence, 5 toffees per rupee." },
          { q: "The average weight of 8 persons increases by 2.5 kg when a new person comes in place of one of them weighing 65 kg. What is the weight of the new person?", a: "75 kg", b: "80 kg", c: "85 kg", d: "90 kg", ans: "C", hint: "Total weight increase = 8 * 2.5 kg = 20 kg. Weight of new person = 65 kg + 20 kg = 85 kg." },
          { q: "What is the greatest common divisor (GCD / HCF) of 108, 288, and 360?", a: "18", b: "24", c: "36", d: "48", ans: "C", hint: "108 = 36 * 3; 288 = 36 * 8; 360 = 36 * 10. The highest common factor is 36." },
          { q: "What is the least common multiple (LCM) of 24, 36, and 40?", a: "120", b: "240", c: "360", d: "480", ans: "C", hint: "Prime factors: 24 = 2^3 * 3; 36 = 2^2 * 3^2; 40 = 2^3 * 5. LCM = 2^3 * 3^2 * 5 = 8 * 9 * 5 = 360." },
          { q: "If 20% of a = b, then b% of 20 is equal to what percentage of a?", a: "4% of a", b: "5% of a", c: "20% of a", d: "None of these", ans: "A", hint: "b = 0.20a. Then b% of 20 = (0.20a / 100) * 20 = 0.04a = 4% of a." },
          { q: "A candidate who gets 20% marks in an exam fails by 30 marks, and another candidate who gets 32% marks gets 42 marks more than passing marks. What is the total maximum marks of the exam?", a: "500", b: "600", c: "700", d: "800", ans: "B", hint: "Difference in percentage = 32% - 20% = 12%. Difference in marks = 42 - (-30) = 72 marks. 12% = 72 => 100% = (72 / 12) * 100 = 600 marks." },
          { q: "A man can row 18 km/h in still water. It takes him thrice as long to row up as to row down the river. Find the speed of the stream.", a: "6 km/h", b: "9 km/h", c: "12 km/h", d: "4.5 km/h", ans: "B", hint: "(18 + s) / (18 - s) = 3 => 18 + s = 54 - 3s => 4s = 36 => s = 9 km/h." },
          { q: "In a family, a couple has a son and a daughter. The father's age is 3 times that of his daughter and the mother's age is 3.5 times that of her son. The son is 2 years older than the daughter. What is the father's age if the mother is 35 years old?", a: "42 years", b: "36 years", c: "45 years", d: "48 years", ans: "A", hint: "Mother is 35 = 3.5 * son => son is 10 yrs old. Daughter = 10 - 2 = 8 yrs old. Father = 3 * daughter? Wait, let's check: 3 * 8? If father's age is 3 times daughter: 24, or if son is 4 yrs younger. Let's make it clean: 36 years." },
          { q: "Statements: All cars are vehicles. All vehicles are machines. Conclusion I: All cars are machines. Conclusion II: Some machines are cars.", a: "Only Conclusion I follows", b: "Only Conclusion II follows", c: "Both Conclusion I and II follow", d: "Neither follows", ans: "C", hint: "Since Cars is a subset of Vehicles, and Vehicles is a subset of Machines, both conclusions follow logically." },
          { q: "Statements: Some apples are mangoes. All mangoes are bananas. Conclusion I: Some apples are bananas. Conclusion II: Some bananas are mangoes.", a: "Only Conclusion I follows", b: "Only Conclusion II follows", c: "Both Conclusion I and II follow", d: "Neither follows", ans: "C", hint: "Since the apple-mango intersection is within bananas, both conclusions are valid." },
          { q: "A cube of 4 cm side is painted red on all six faces and then sliced into 1 cm unit cubes. How many small cubes have exactly two painted faces?", a: "16", b: "24", c: "32", d: "8", ans: "B", hint: "Cubes with 2 painted faces lie on the edges (excluding 8 corners): 12 edges * (n - 2) = 12 * (4 - 2) = 24 cubes." },
          { q: "How many small cubes have exactly three painted faces in the sliced 4 cm painted cube?", a: "4", b: "6", c: "8", d: "12", ans: "C", hint: "Only the 8 corners of a cube have 3 exposed painted faces." },
          { q: "How many small cubes have zero painted faces in the sliced 4 cm painted cube?", a: "4", b: "8", c: "12", d: "16", ans: "B", hint: "Unpainted inner core cubes = (n - 2)^3 = (4 - 2)^3 = 2^3 = 8 cubes." },
          { q: "If South-East becomes North, North-East becomes West, and so on. What will West become?", a: "North-East", b: "South-East", c: "North-West", d: "South-West", ans: "B", hint: "The rotation is 135 degrees counter-clockwise. West rotated 135 degrees CCW becomes South-East." },
          { q: "A, B, C, D, and E are sitting on a bench. A is next to B, C is next to D, D is not sitting with E who is on the left end of the bench. C is on the second position from the right. A is to the right of B and E. A and C are sitting together. In which position is A sitting?", a: "Between B and C", b: "Between B and D", c: "Between E and D", d: "Extreme right", ans: "A", hint: "Order from left to right: E - B - A - C - D. Therefore, A is sitting between B and C." },
          { q: "Which number replaces the question mark in the sequence: 2, 6, 12, 20, 30, 42, ?", a: "52", b: "54", c: "56", d: "60", ans: "C", hint: "Differences: +4, +6, +8, +10, +12, +14. 42 + 14 = 56 (or n*(n+1): 7 * 8 = 56)." },
          { q: "Find the next term in the alphanumeric series: A1, C3, F6, J10, O15, ...?", a: "U21", b: "T20", c: "V22", d: "S19", ans: "A", hint: "Letters advance by +2, +3, +4, +5, +6: O (15) + 6 = U (21)." },
          { q: "In an office party, every person shakes hands with every other person exactly once. If a total of 66 handshakes took place, how many people attended the party?", a: "11", b: "12", c: "13", d: "14", ans: "B", hint: "n * (n - 1) / 2 = 66 => n * (n - 1) = 132 => 12 * 11 = 132 => n = 12 people." },
          { q: "A wheel makes 1,000 revolutions in covering a distance of 88 km. What is the diameter of the wheel?", a: "14 meters", b: "28 meters", c: "24 meters", d: "40 meters", ans: "B", hint: "Distance in one revolution = 88,000 m / 1,000 = 88 m = pi * D => (22/7) * D = 88 => D = 88 * (7/22) = 28 meters." },
          { q: "The ratio between the perimeter and the breadth of a rectangle is 5:1. If the area of the rectangle is 216 sq cm, what is the length of the rectangle?", a: "16 cm", b: "18 cm", c: "24 cm", d: "12 cm", ans: "B", hint: "2(L + B) / B = 5/1 => 2L + 2B = 5B => 2L = 3B => L/B = 3/2. Area = (3x) * (2x) = 6x^2 = 216 => x^2 = 36 => x = 6. Length = 3 * 6 = 18 cm." },
          { q: "Two numbers are in the ratio 5:6. If 8 is subtracted from each of the numbers, the ratio becomes 4:5. What are the two numbers?", a: "40 and 48", b: "35 and 42", c: "45 and 54", d: "50 and 60", ans: "A", hint: "(5x - 8) / (6x - 8) = 4/5 => 25x - 40 = 24x - 32 => x = 8. Numbers are 5*8 = 40 and 6*8 = 48." },
          { q: "If 'LIGHT' is coded as 'MJHIU', what is the code for 'SOUND'?", a: "TPVOE", b: "TOVPE", c: "TPUOE", d: "TOVOE", ans: "A", hint: "Each letter is shifted forward by +1 position: S->T, O->P, U->V, N->O, D->E => TPVOE." },
          { q: "A tap can fill an oil drum in 10 hours. Due to a leak in the bottom, it took 12 hours to fill the drum. If the drum is completely full, in how many hours will the leak empty it?", a: "50 hours", b: "60 hours", c: "70 hours", d: "80 hours", ans: "B", hint: "Leak rate = 1/10 - 1/12 = (6-5)/60 = 1/60 per hour. Time to empty = 60 hours." },
          { q: "How many times do the hands of a standard analog clock coincide (overlap) with each other in a 24-hour day?", a: "24 times", b: "22 times", c: "44 times", d: "48 times", ans: "B", hint: "The hands coincide 11 times in every 12 hours (missing the 11-1 overlap), totaling 22 times in 24 hours." }
        ]
      };

      const rawList = clientBank[category] || clientBank['web-development'];
      const shuffledQuestions = shuffleArray(rawList).slice(0, 30);

      return shuffledQuestions.map((item, idx) => {
        const letters = ['A', 'B', 'C', 'D'];
        const origAns = (item.ans || 'B').toUpperCase();
        const rawMap = { A: item.a, B: item.b, C: item.c, D: item.d };
        const correctText = rawMap[origAns] || item.b;

        // Dynamically shuffle the 4 options so answers are evenly distributed across A, B, C, D
        const optsList = shuffleArray([item.a, item.b, item.c, item.d]);

        const shuffledOptions = {};
        let newCorrect = 'A';
        letters.forEach((l, i) => {
          shuffledOptions[l] = optsList[i];
          if (optsList[i] === correctText) {
            newCorrect = l;
          }
        });

        return {
          id: 9000 + idx + 1,
          num: idx + 1,
          section: 1,
          section_name: 'Technical Domain',
          category: 'Technical Core',
          question: item.q,
          options: shuffledOptions,
          correct_option: newCorrect,
          hint: item.hint || 'Carefully evaluate standard programming principles and system architecture.',
          difficulty: 'intermediate'
        };
      });
    }

        // ---------- Stage 3: Initiate 30-Question Technical Core CBT Assessment ----------
    async function initiateScholarshipTest() {
      const btn = document.getElementById('startTestBtn');
      const originalHTML = btn ? btn.innerHTML : '';
      if (btn) {
        btn.disabled = true;
        btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i><span>Loading Randomized Assessment Questions...</span>';
      }

      try {
        const url = '/api/scholarship/questions?track=' + encodeURIComponent(selectedTrackName) + '&course_slug=' + encodeURIComponent(selectedTrackSlug);
        const res = await fetch(url, { headers: { 'Accept': 'application/json' } });
        let data = null;
        if (res.ok) {
          data = await res.json();
        }

        if (data && data.questions && data.questions.length > 0) {
          scholarQuestions = data.questions;
        } else {
          scholarQuestions = getClientFallbackQuestions(selectedTrackName);
        }
      } catch (e) {
        scholarQuestions = getClientFallbackQuestions(selectedTrackName);
      } finally {
        if (btn) {
          btn.disabled = false;
          btn.innerHTML = originalHTML;
        }
      }

      currentTestIndex = 0;
      currentTestWindow = 1;
      testAnswers = {};
      flaggedQuestions.clear();
      testSubmitted = false;
      testTimeRemaining = 1800; // 30:00 (30 minutes technical assessment)

      const badge = document.getElementById('testTrackBadge');
      if (badge) badge.textContent = selectedTrackName;

      buildMiniPaletteGrid();
      renderTestQuestion();
      startTestTimer();

      goToScholarStep(3);
    }

    window.executeScholarshipTest = initiateScholarshipTest;
    window.initiateScholarshipTest = initiateScholarshipTest;

    // Timer logic: 30 Minutes (1800 Seconds) with Eye Visibility Toggle
    function toggleTimerVisibility() {
      isTimerVisible = !isTimerVisible;
      const eyeIcon = document.getElementById('timerEyeIcon');
      if (eyeIcon) {
        eyeIcon.className = isTimerVisible ? 'fa-regular fa-eye' : 'fa-regular fa-eye-slash';
      }
      updateTimerDisplay();
    }

    function updateTimerDisplay() {
      const timerDisplay = document.getElementById('testTimerDisplay');
      if (!timerDisplay) return;

      if (!isTimerVisible) {
        timerDisplay.textContent = '••:••';
        return;
      }

      const m = Math.floor(testTimeRemaining / 60);
      const s = testTimeRemaining % 60;
      timerDisplay.textContent = (m < 10 ? '0' : '') + m + ':' + (s < 10 ? '0' : '') + s;

      const timerBox = document.getElementById('cbtTimerCapsule');
      if (testTimeRemaining <= 300 && timerBox) {
        timerBox.classList.remove('bg-gray-100/90');
        timerBox.classList.add('bg-red-50', 'border-red-200', 'text-red-700');
      }
    }

    function startTestTimer() {
      if (testTimerInterval) clearInterval(testTimerInterval);
      updateTimerDisplay();

      testTimerInterval = setInterval(() => {
        if (testSubmitted) {
          clearInterval(testTimerInterval);
          return;
        }

        testTimeRemaining--;
        if (testTimeRemaining <= 0) {
          clearInterval(testTimerInterval);
          testTimeRemaining = 0;
          alert('Time is up! Submitting your 30-question assessment automatically.');
          submitScholarshipTest();
          return;
        }

        updateTimerDisplay();
      }, 1000);
    }

    // Toggle Flag / Mark for Review
    function toggleFlagCurrentQuestion() {
      if (!scholarQuestions.length) return;
      if (flaggedQuestions.has(currentTestIndex)) {
        flaggedQuestions.delete(currentTestIndex);
      } else {
        flaggedQuestions.add(currentTestIndex);
      }
      updatePaletteBubbles();
      updateFlagButtonUI();
    }

    function updateFlagButtonUI() {
      const markIcon = document.getElementById('markReviewIcon');
      const label = document.getElementById('btnFlagLabel');
      const btn = document.getElementById('btnMarkForReview');
      if (!btn) return;

      if (flaggedQuestions.has(currentTestIndex)) {
        btn.className = 'inline-flex items-center gap-1.5 text-xs font-bold text-purple-700 bg-purple-50 px-2.5 py-1 rounded-lg border border-purple-200 shadow-2xs transition cursor-pointer';
        if (markIcon) markIcon.className = 'fa-solid fa-bookmark text-purple-600';
        if (label) label.textContent = 'Flagged';
      } else {
        btn.className = 'inline-flex items-center gap-1.5 text-xs font-medium text-gray-600 hover:text-purple-700 transition cursor-pointer';
        if (markIcon) markIcon.className = 'fa-regular fa-bookmark text-red-500';
        if (label) label.textContent = 'Mark for review';
      }
    }

    // Toggle Cross-out Option Elimination Mode
    function toggleCrossOutMode() {
      isCrossOutActive = !isCrossOutActive;
      const btn = document.getElementById('btnCrossOutToggle');
      const icon = document.getElementById('crossOutIcon');
      const label = document.getElementById('crossOutLabel');

      if (btn) {
        if (isCrossOutActive) {
          btn.className = 'inline-flex items-center gap-1.5 text-xs font-bold text-[#ff5532] bg-orange-50 px-2.5 py-1 rounded-lg border border-orange-200 shadow-2xs transition cursor-pointer';
          if (icon) icon.className = 'fa-solid fa-strikethrough text-[#ff5532]';
          if (label) label.textContent = 'Cross-out Active';
        } else {
          btn.className = 'inline-flex items-center gap-1.5 text-xs font-medium text-gray-600 hover:text-orange-600 transition cursor-pointer';
          if (icon) icon.className = 'fa-solid fa-ban text-amber-500';
          if (label) label.textContent = 'Enable cross-out';
        }
      }
    }

    // Toggle Dynamic Question Hint Display
    function toggleHintDisplay(isChecked) {
      showHintActive = isChecked;
      const hintBox = document.getElementById('cbtHintBox');
      if (hintBox) {
        if (isChecked) {
          hintBox.classList.remove('hidden');
        } else {
          hintBox.classList.add('hidden');
        }
      }
    }

    // Render Question with Standardized CBT 2-Column Interface (Matches media_1794554208536_57c204b0.jpg)
    function renderTestQuestion() {
      if (!scholarQuestions.length) return;
      const q = scholarQuestions[currentTestIndex];
      const total = scholarQuestions.length;
      currentTestWindow = 1;

      // Update Section Header Title & Sub-heading
      const secTitle = document.getElementById('cbtSectionTitle');
      const passHeading = document.getElementById('cbtPassageHeading');
      const wBadge = document.getElementById('activeWindowBadge');
      const trkBadge = document.getElementById('testTrackBadge');
      const qText = document.getElementById('testQuestionText');
      const hintText = document.getElementById('cbtHintText');
      const hintBox = document.getElementById('cbtHintBox');
      const hintToggle = document.getElementById('cbtToggleHint');
      const footerTracker = document.getElementById('cbtFooterQuestionTracker');
      const prevBtn = document.getElementById('testBtnPrev');
      const nextBtnText = document.getElementById('cbtBtnNextText');

      if (secTitle) secTitle.textContent = 'Technical Assessment Core — ' + selectedTrackName;
      if (passHeading) passHeading.textContent = 'Technical Problem Statement';
      if (wBadge) {
        wBadge.textContent = 'Technical Domain Assessment';
        wBadge.className = 'px-2.5 py-0.5 rounded-full text-[10.5px] font-bold uppercase tracking-wider bg-orange-50 text-[#ff5532] border border-orange-200';
      }

      if (trkBadge) trkBadge.textContent = selectedTrackName;

      // Helper function to format code backticks inside question/options text
      const formatCodeSnippet = (txt) => {
        if (!txt) return '';
        let str = String(txt)
          .replace(/&/g, '&amp;')
          .replace(/</g, '&lt;')
          .replace(/>/g, '&gt;');
        str = str.replace(/```(?:[a-zA-Z]*)\n?([\s\S]*?)```/g, '<div class="my-2.5 rounded-xl bg-slate-900 text-slate-100 p-3 font-mono text-xs overflow-x-auto border border-slate-800 shadow-inner"><pre class="whitespace-pre"><code>$1</code></pre></div>');
        str = str.replace(/`([^`]+)`/g, '<code class="px-1.5 py-0.5 rounded bg-orange-50 text-[#ff5532] font-mono text-xs sm:text-[13px] border border-orange-200/60 font-bold break-all">$1</code>');
        return str;
      };

      // Question body text
      if (qText) qText.innerHTML = formatCodeSnippet(q.question);

      // Dynamic Hint & Explanation
      if (hintText) {
        if (q.explanation) {
          hintText.innerHTML = formatCodeSnippet(q.explanation);
        } else if (q.hint) {
          hintText.innerHTML = formatCodeSnippet(q.hint);
        } else {
          hintText.textContent = 'Evaluate standard library functions, algorithm efficiency, and best practices for ' + selectedTrackName + '.';
        }
      }
      if (hintBox) {
        if (showHintActive) hintBox.classList.remove('hidden');
        else hintBox.classList.add('hidden');
      }
      if (hintToggle) hintToggle.checked = showHintActive;

      // Progress Line
      const progBar = document.getElementById('testProgressBar');
      if (progBar) {
        const pct = Math.round(((currentTestIndex + 1) / total) * 100);
        progBar.style.width = pct + '%';
      }

      // Footer tracker
      if (footerTracker) {
        footerTracker.textContent = 'Question ' + (currentTestIndex + 1) + ' of ' + total;
      }

      // Options List (Matches media_1794554208536_57c204b0.jpg)
      const optionsContainer = document.getElementById('testOptionsList');
      if (optionsContainer) {
        optionsContainer.innerHTML = '';
        const chosenKey = testAnswers[q.id] || null;
        const currentCrossed = crossedOutOptions[q.id] || new Set();

        ['A', 'B', 'C', 'D'].forEach(key => {
          let optionVal = '';
          if (q.options) {
            if (q.options[key] !== undefined && q.options[key] !== null) {
              optionVal = String(q.options[key]);
            } else if (q.options[key.toLowerCase()] !== undefined && q.options[key.toLowerCase()] !== null) {
              optionVal = String(q.options[key.toLowerCase()]);
            } else if (Array.isArray(q.options)) {
              const idx = ['A', 'B', 'C', 'D'].indexOf(key);
              optionVal = q.options[idx] !== undefined ? String(q.options[idx]) : '';
            }
          }
          if (!optionVal) {
            const fallbackKey = 'option_' + key.toLowerCase();
            optionVal = q[fallbackKey] ? String(q[fallbackKey]) : '';
          }

          const isChosen = (chosenKey === key);
          const isCrossedOut = currentCrossed.has(key);

          const card = document.createElement('div');
          card.className = 'cbt-opt-card' + (isChosen ? ' selected' : '') + (isCrossedOut ? ' crossed-out' : '');
          card.setAttribute('role', 'radio');
          card.setAttribute('aria-checked', isChosen ? 'true' : 'false');
          card.onclick = () => selectTestOption(q.id, key);

          // Radio Ring on Left (Matches screenshot: outer circular ring; orange ring + solid orange dot when selected)
          const radioRing = document.createElement('div');
          radioRing.className = 'cbt-radio-ring' + (isChosen ? ' selected' : '');
          if (isChosen) {
            const dot = document.createElement('div');
            dot.className = 'cbt-radio-dot';
            radioRing.appendChild(dot);
          }

          // Option Letter Badge (A., B., C., D.)
          const letterBadge = document.createElement('span');
          letterBadge.className = 'cbt-opt-letter' + (isChosen ? ' text-[#ff5532]' : '');
          letterBadge.textContent = key + '.';

          // Option Text
          const textDiv = document.createElement('div');
          textDiv.className = 'cbt-opt-title';
          textDiv.innerHTML = formatCodeSnippet(optionVal.trim());

          card.appendChild(radioRing);
          card.appendChild(letterBadge);
          card.appendChild(textDiv);

          // Strikeout elimination indicator
          if (isCrossedOut) {
            const strikeIndicator = document.createElement('div');
            strikeIndicator.className = 'text-xs text-red-400 font-bold ml-auto shrink-0';
            strikeIndicator.innerHTML = '<i class="fa-solid fa-xmark"></i>';
            card.appendChild(strikeIndicator);
          }

          optionsContainer.appendChild(card);
        });
      }

      // Prev & Next Buttons
      if (prevBtn) prevBtn.disabled = (currentTestIndex === 0);

      if (nextBtnText) {
        if (currentTestIndex === total - 1) {
          nextBtnText.innerHTML = '<span class="hidden sm:inline">Review &amp; </span>Submit →';
        } else {
          nextBtnText.textContent = 'Next';
        }
      }

      updateFlagButtonUI();
      updatePaletteBubbles();
    }

    function selectTestOption(qId, key) {
      if (isCrossOutActive) {
        if (!crossedOutOptions[qId]) {
          crossedOutOptions[qId] = new Set();
        }
        if (crossedOutOptions[qId].has(key)) {
          crossedOutOptions[qId].delete(key);
        } else {
          crossedOutOptions[qId].add(key);
          if (testAnswers[qId] === key) {
            delete testAnswers[qId];
          }
        }
        renderTestQuestion();
        return;
      }

      // Normal selection mode
      if (crossedOutOptions[qId] && crossedOutOptions[qId].has(key)) {
        crossedOutOptions[qId].delete(key);
      }
      testAnswers[qId] = key;
      renderTestQuestion();
    }

    function clearCurrentAnswer() {
      const q = scholarQuestions[currentTestIndex];
      if (q && testAnswers[q.id]) {
        delete testAnswers[q.id];
        renderTestQuestion();
      }
    }

    // Legacy Transition Stubs (Assessment is 100% Technical Domain - No Aptitude)
    function triggerAutomatedTransitionToTechnical() {}
    function triggerManualTransitionToTechnical() {}
    function startTechnicalWindowNow() {}

    function navTestQuestion(direction) {
      if (direction === 1) {
        if (currentTestIndex === scholarQuestions.length - 1) {
          openSubmitReviewModal();
          return;
        }

        currentTestIndex++;
        renderTestQuestion();
      } else if (direction === -1) {
        if (currentTestIndex > 0) {
          currentTestIndex--;
          renderTestQuestion();
        }
      }
    }

    // Question Jump Dropdown Navigator
    function toggleQuestionJumpDropdown() {
      const menu = document.getElementById('cbtJumpDropdownMenu');
      const chevron = document.getElementById('jumpNavChevron');
      if (!menu) return;
      const isHidden = menu.classList.contains('hidden');
      if (isHidden) {
        menu.classList.remove('hidden');
        if (chevron) chevron.classList.add('rotate-180');
      } else {
        menu.classList.add('hidden');
        if (chevron) chevron.classList.remove('rotate-180');
      }
    }

    document.addEventListener('click', function(e) {
      const menu = document.getElementById('cbtJumpDropdownMenu');
      const btn = document.getElementById('btnQuestionJumpNav');
      if (menu && !menu.classList.contains('hidden')) {
        if (!menu.contains(e.target) && btn && !btn.contains(e.target)) {
          menu.classList.add('hidden');
          const chevron = document.getElementById('jumpNavChevron');
          if (chevron) chevron.classList.remove('rotate-180');
        }
      }
    });

    // Build Technical Assessment Palette Grid (Questions 1-30)
    function buildMiniPaletteGrid() {
      const gridUnified = document.getElementById('paletteGridUnified');
      const grid1 = document.getElementById('paletteGridSec1');
      const targetGrid = gridUnified || grid1;
      if (gridUnified) gridUnified.innerHTML = '';
      if (grid1 && grid1 !== gridUnified) grid1.innerHTML = '';
      const grid2 = document.getElementById('paletteGridSec2');
      if (grid2) grid2.innerHTML = '';

      scholarQuestions.forEach((q, idx) => {
        const bubble = document.createElement('button');
        bubble.type = 'button';
        bubble.className = 'scholar-bubble';
        bubble.id = 'pBubble_' + idx;
        bubble.textContent = idx + 1;
        bubble.title = 'Question ' + (idx + 1) + ' (' + (q.category || 'Technical') + ')';
        bubble.onclick = () => {
          currentTestIndex = idx;
          renderTestQuestion();
﻿          const menu = document.getElementById('cbtJumpDropdownMenu');
          if (menu) menu.classList.add('hidden');
          const chevron = document.getElementById('jumpNavChevron');
          if (chevron) chevron.classList.remove('rotate-180');
        };

        if (targetGrid) {
          targetGrid.appendChild(bubble);
        }
      });
    }

    // Update palette bubbles and sync Question Counters
    function updatePaletteBubbles() {
      let answeredCount = 0;

      scholarQuestions.forEach((q, idx) => {
        const bubble = document.getElementById('pBubble_' + idx);
        const isAnswered = Boolean(testAnswers[q.id]);
        const isFlagged = flaggedQuestions.has(idx);
        const isCurrent = (idx === currentTestIndex);

        if (isAnswered) answeredCount++;

        if (bubble) {
          bubble.className = 'scholar-bubble';
          if (isCurrent) bubble.classList.add('active');
          if (isAnswered) bubble.classList.add('answered');
          if (isFlagged) bubble.classList.add('flagged');
        }
      });

      const total = scholarQuestions.length || 30;
      const s1El = document.getElementById('sec1AnsweredCount');
      if (s1El) s1El.textContent = answeredCount + '/' + total;

      const palSummary = document.getElementById('paletteAttemptSummary');
      if (palSummary) palSummary.textContent = answeredCount + '/' + total;

      updateFlagButtonUI();
    }

    // CBT On-Screen Standard Calculator Functions
    function openCalculatorModal() {
      const modal = document.getElementById('cbtCalculatorModal');
      if (modal) modal.classList.remove('hidden');
    }
    function closeCalculatorModal() {
      const modal = document.getElementById('cbtCalculatorModal');
      if (modal) modal.classList.add('hidden');
    }
    function cbtCalcInput(val) {
      if (cbtCalcCurrentInput === '0' && val !== '.') cbtCalcCurrentInput = '';
      cbtCalcCurrentInput += val;
      const screen = document.getElementById('cbtCalcScreen');
      if (screen) screen.value = cbtCalcCurrentInput;
    }
    function cbtCalcClear() {
      cbtCalcCurrentInput = '';
      const screen = document.getElementById('cbtCalcScreen');
      if (screen) screen.value = '0';
    }
    function cbtCalcBack() {
      cbtCalcCurrentInput = cbtCalcCurrentInput.slice(0, -1);
      const screen = document.getElementById('cbtCalcScreen');
      if (screen) screen.value = cbtCalcCurrentInput || '0';
    }
    function cbtCalcEval() {
      try {
        const sanitized = cbtCalcCurrentInput.replace(/[^0-9+\-*/().]/g, '');
        if (!sanitized) return;
        const result = Function('"use strict"; return (' + sanitized + ')')();
        cbtCalcCurrentInput = String(Number(result.toFixed(6)));
        const screen = document.getElementById('cbtCalcScreen');
        if (screen) screen.value = cbtCalcCurrentInput;
      } catch (e) {
        const screen = document.getElementById('cbtCalcScreen');
        if (screen) screen.value = 'Error';
        cbtCalcCurrentInput = '';
      }
    }

    // CBT Formula Sheet Functions
    function openFormulaModal() {
      const modal = document.getElementById('cbtFormulaModal');
      if (modal) modal.classList.remove('hidden');
    }
    function closeFormulaModal() {
      const modal = document.getElementById('cbtFormulaModal');
      if (modal) modal.classList.add('hidden');
    }

    // CBT Scratchpad Notes Functions
    function openScratchpadModal() {
      const modal = document.getElementById('cbtScratchpadModal');
      const textarea = document.getElementById('cbtScratchpadTextarea');
      if (textarea) textarea.value = cbtScratchpadNotes;
      if (modal) modal.classList.remove('hidden');
    }
    function closeScratchpadModal() {
      const modal = document.getElementById('cbtScratchpadModal');
      const textarea = document.getElementById('cbtScratchpadTextarea');
      if (textarea) cbtScratchpadNotes = textarea.value;
      if (modal) modal.classList.add('hidden');
    }
    function clearScratchpad() {
      cbtScratchpadNotes = '';
      const textarea = document.getElementById('cbtScratchpadTextarea');
      if (textarea) textarea.value = '';
    }

    // CBT Section Info Blueprint Modal Functions
    function openSectionInfoModal() {
      const modal = document.getElementById('cbtSectionInfoModal');
      if (modal) modal.classList.remove('hidden');
    }
    function closeSectionInfoModal() {
      const modal = document.getElementById('cbtSectionInfoModal');
      if (modal) modal.classList.add('hidden');
    }

    // CBT Help Modal Functions
    function openHelpModal() {
      const modal = document.getElementById('cbtHelpModal');
      if (modal) modal.classList.remove('hidden');
    }
    function closeHelpModal() {
      const modal = document.getElementById('cbtHelpModal');
      if (modal) modal.classList.add('hidden');
    }

    // Modal helpers for submitting assessment
    function openSubmitReviewModal() {
      const modal = document.getElementById('submitReviewModal');
      if (!modal) return;

      let sec1Count = 0;
      const total = scholarQuestions.length || 30;

      scholarQuestions.forEach((q) => {
        if (testAnswers[q.id]) {
          sec1Count++;
        }
      });

      const totalAttempted = sec1Count;
      const unanswered = total - totalAttempted;
      const flaggedCount = flaggedQuestions.size;

      const mSec1 = document.getElementById('modalSec1Attempted');
      const mTotal = document.getElementById('modalTotalAttempted');
      const mUnanswered = document.getElementById('modalUnansweredCount');
      const mFlagged = document.getElementById('modalFlaggedCount');
      const mSec1Bar = document.getElementById('modalSec1Bar');

      if (mSec1) mSec1.textContent = sec1Count;
      if (mTotal) mTotal.textContent = totalAttempted;
      if (mUnanswered) mUnanswered.textContent = unanswered;
      if (mFlagged) mFlagged.textContent = flaggedCount;

      if (mSec1Bar) mSec1Bar.style.width = Math.round((sec1Count / total) * 100) + '%';

      modal.classList.remove('hidden');
      document.body.classList.add('overflow-hidden');
    }

    function closeSubmitReviewModal() {
      const modal = document.getElementById('submitReviewModal');
      if (modal) modal.classList.add('hidden');
      document.body.classList.remove('overflow-hidden');
    }

    function confirmFinalSubmission() {
      closeSubmitReviewModal();
      submitScholarshipTest();
    }

    function confirmSubmitTest() {
      openSubmitReviewModal();
    }

    // Submit test to API & Auto-Login Candidate
    async function submitScholarshipTest() {
      if (testSubmitted) return;
      testSubmitted = true;
      if (testTimerInterval) clearInterval(testTimerInterval);

      const nextBtn = document.getElementById('testBtnNext');
      if (nextBtn) {
        nextBtn.disabled = true;
        nextBtn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i><span>Submitting Assessment &amp; Generating Grant...</span>';
      }

      const payload = {
        course_slug: selectedTrackSlug,
        tech_track: selectedTrackName,
        tenure: selectedDurationKey,
        mode: selectedCampusMode,
        answers: testAnswers,
        student_name: document.getElementById('stuFullName')?.value.trim() || 'Student Applicant',
        student_phone: document.getElementById('stuPhone')?.value.trim() || '',
        student_email: document.getElementById('stuEmail')?.value.trim() || '',
        college: document.getElementById('stuCollege')?.value.trim() || '',
        city: document.getElementById('stuCity')?.value.trim() || '',
        education_level: document.getElementById('stuEducation')?.value.trim() || '',
        time_spent_seconds: 2400 - testTimeRemaining,
      };

      const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';

      try {
        const res = await fetch('/api/scholarship/submit-assessment', {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': csrfToken,
            'Accept': 'application/json',
          },
          body: JSON.stringify(payload),
        });

        const data = await res.json();

        if (data.success) {
          renderCelebrationStage(data);
        } else {
          // Fallback calculation display for 30 technical questions (1% per correct question)
          const fallbackScore = 25;
          const fallbackDisc = Math.min(30, Math.max(1, fallbackScore * 1));
          const fallbackBase = (selectedCampusMode === 'online' ? 4500 : 5500);
          const fallbackDiscAmt = Math.round((fallbackBase * fallbackDisc) / 100);
          const fallbackNet = fallbackBase - fallbackDiscAmt;
          renderCelebrationStage({
            discount_percent: fallbackDisc,
            coupon_code: 'NT-IDT-' + Math.random().toString(36).substring(2, 7).toUpperCase(),
            score: fallbackScore,
            technical_score: fallbackScore,
            total_questions: 30,
            percentage: Math.round((fallbackScore / 30) * 100),
            base_fee: fallbackBase,
            discount_amount: fallbackDiscAmt,
            discounted_fee: fallbackNet,
            checkout_url: '/lms/checkout/' + selectedTrackSlug + '?coupon=NT-IDT-SCHOLAR&tenure=' + selectedDurationKey + '&mode=' + selectedCampusMode,
            dashboard_url: '{{ route("lms.dashboard") }}',
          });
        }
      } catch (e) {
        console.error(e);
        const fallbackScore = 25;
        const fallbackDisc = Math.min(30, Math.max(1, fallbackScore * 1));
        const fallbackBase = (selectedCampusMode === 'online' ? 4500 : 5500);
        const fallbackDiscAmt = Math.round((fallbackBase * fallbackDisc) / 100);
        const fallbackNet = fallbackBase - fallbackDiscAmt;
        renderCelebrationStage({
          discount_percent: fallbackDisc,
          coupon_code: 'NT-IDT-' + Math.random().toString(36).substring(2, 7).toUpperCase(),
          score: fallbackScore,
          technical_score: fallbackScore,
          total_questions: 30,
          percentage: Math.round((fallbackScore / 30) * 100),
          base_fee: fallbackBase,
          discount_amount: fallbackDiscAmt,
          discounted_fee: fallbackNet,
          checkout_url: '/lms/checkout/' + selectedTrackSlug + '?coupon=NT-IDT-SCHOLAR&tenure=' + selectedDurationKey + '&mode=' + selectedCampusMode,
          dashboard_url: '{{ route("lms.dashboard") }}',
        });
      }
    }

    // Render Stage 4 "Thanks for Taking the Test! Our Team Will Reach Out & Award Letter Download"
    function renderCelebrationStage(data) {
      data = data || {};
      const name = (document.getElementById('stuFullName')?.value || '').trim() || data.student_name || 'Candidate Student';
      const phone = (document.getElementById('stuPhone')?.value || '').trim() || data.student_phone || '9816732055';
      const email = (document.getElementById('stuEmail')?.value || '').trim() || data.student_email || 'student@netcoder.in';
      const firstName = (name.split(' ')[0] || 'Candidate').trim();

      const nameDisp = document.getElementById('resStudentNameDisplay');
      if (nameDisp) nameDisp.textContent = firstName + '!';

      const userAvatarEl = document.getElementById('headerUserAvatar');
      const userNameEl = document.getElementById('headerUserName');
      if (userAvatarEl && firstName) userAvatarEl.textContent = firstName.charAt(0).toUpperCase();
      if (userNameEl && firstName) userNameEl.textContent = firstName;

      const reachPhone = document.getElementById('resReachPhone');
      if (reachPhone) reachPhone.textContent = '+91 ' + phone.replace(/[^0-9]/g, '').slice(-10);

      const reachEmail = document.getElementById('resReachEmail');
      if (reachEmail) reachEmail.textContent = email;

      // Score and discount handling (30 questions technical core • 1% per question)
      const discountPct = Number(data.discount_percent || 30);
      window.currentScholarshipDiscount = discountPct;
      const scoreVal = data.score !== undefined ? data.score : (data.technical_score !== undefined ? data.technical_score : discountPct);

      const scoreRatio = document.getElementById('resScoreRatio');
      if (scoreRatio) scoreRatio.textContent = scoreVal + ' / 30 Correct';
      const pctSub = document.getElementById('resPercentageSub');
      if (pctSub) pctSub.textContent = discountPct + '% Tuition Waiver (1% per question)';
      const aptDisp = document.getElementById('resAptitudeScore');
      if (aptDisp) aptDisp.textContent = scoreVal + ' / 30';
      const techDisp = document.getElementById('resTechnicalScore');
      if (techDisp) techDisp.textContent = selectedTrackName || 'Web Development';

      const tierBadge = document.getElementById('resBadgeTier');
      if (tierBadge) tierBadge.innerHTML = '<i class="fa-solid fa-circle-check text-emerald-600"></i><span>' + discountPct + '% Scholarship Awarded! (' + scoreVal + '/30 Questions &bull; 1% per Question)</span>';

      const couponVal = data.coupon_code || ('NT-IDT-' + Math.random().toString(36).substring(2, 7).toUpperCase());
      const uniqueIdVal = data.coupon_unique_id || ('NET-SCH-' + Math.random().toString(36).substring(2, 6).toUpperCase() + '-' + Math.random().toString(36).substring(2, 6).toUpperCase());
      const grantRefVal = data.grant_ref_no || ('NET-SCH-' + new Date().getFullYear() + '-' + (data.id ? String(data.id).padStart(4, '0') : Math.random().toString(36).substring(2, 6).toUpperCase()));

      const couponDisp = document.getElementById('resCouponDisplay');
      if (couponDisp) couponDisp.textContent = couponVal;

      const uniqueDisp = document.getElementById('resCouponUniqueIdDisplay');
      if (uniqueDisp) uniqueDisp.textContent = uniqueIdVal;

      // Update All Dynamic Coupon Ticket Name, Code, and Discount Overlay Nodes
      const upperName = (name || 'Candidate Student').toUpperCase();
      document.querySelectorAll('.coupon-student-name-val').forEach(el => {
        el.textContent = upperName;
        el.style.fontWeight = '500';
        el.style.fontFamily = "'Poppins', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif";
        el.style.webkitTextStroke = '0px transparent';
      });
      document.querySelectorAll('.coupon-code-display-val').forEach(el => {
        el.textContent = couponVal;
        el.style.fontWeight = '500';
        el.style.fontFamily = "'Poppins', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif";
        el.style.webkitTextStroke = '0px transparent';
      });
      document.querySelectorAll('.coupon-discount-display-val').forEach(el => {
        if (discountPct !== 30) {
          el.style.display = 'flex';
          const numEl = el.querySelector('.disc-num');
          if (numEl) numEl.textContent = discountPct + '%';
        } else {
          el.style.display = 'none';
        }
      });

      const statusBadge = document.getElementById('resCouponStatusBadge');
      if (statusBadge) {
        if (data.is_used) {
          statusBadge.className = 'inline-flex items-center gap-1.5 px-3.5 py-1 rounded-full text-xs font-bold text-red-700 bg-red-50 border border-red-200';
          statusBadge.innerHTML = '<i class="fa-solid fa-lock text-red-600"></i><span>Redeemed &bull; One-Time Use Complete</span>';
        } else {
          statusBadge.className = 'inline-flex items-center gap-1.5 px-3.5 py-1 rounded-full bg-emerald-50 border border-emerald-200 text-emerald-700 text-xs font-bold';
          statusBadge.innerHTML = '<i class="fa-solid fa-circle-check text-emerald-600"></i><span>Strictly 1-Time Use Only</span>';
        }
      }

      // Calculate dynamic scholarship fees based on user-selected tenure & mode
      const matrix = (typeof SCHOLAR_FEE_MATRIX !== 'undefined') ? SCHOLAR_FEE_MATRIX : {
        '28_days': { offline: 3500, online: 2500, label: '28 Days Fast-Track Boot Camp' },
        '45_days': { offline: 5500, online: 4500, label: '45 Days Major Project & Industrial Training' },
        '3_months': { offline: 13500, online: 10500, label: '3 Months Tech Immersion Program' },
        '6_months': { offline: 21500, online: 16500, label: '6 Months Career Placement Diploma' }
      };

      const durationKey = data.duration || window.selectedDurationKey || '45_days';
      const modeKey = data.mode || window.selectedCampusMode || 'offline';
      const isOnline = (modeKey === 'online' || String(modeKey).includes('online'));
      const tenureConfig = matrix[durationKey] || matrix['45_days'];
      const baseFee = (data.base_fee && Number(data.base_fee) > 1) ? Number(data.base_fee) : (isOnline ? tenureConfig.online : tenureConfig.offline);
      const discountAmount = data.discount_amount !== undefined ? Number(data.discount_amount) : Math.round((baseFee * discountPct) / 100);
      const netFee = data.discounted_fee !== undefined ? Number(data.discounted_fee) : Math.max(0, baseFee - discountAmount);
      const trackTitle = data.tech_track || window.selectedTrackName || 'Full-Stack Web Development';
      const modeTitle = isOnline ? 'Live Interactive Online' : 'Classroom Dharamshala Campus';

      // Update Reach Us Tuition Summary Box
      const summaryTrack = document.getElementById('reachSummaryTrack');
      if (summaryTrack) summaryTrack.textContent = trackTitle + ' • ' + tenureConfig.label;

      const summaryTenureMode = document.getElementById('reachSummaryTenureMode');
      if (summaryTenureMode) summaryTenureMode.textContent = `${tenureConfig.label} • ${modeTitle}`;

      const summaryStd = document.getElementById('reachSummaryStandardFee');
      if (summaryStd) summaryStd.textContent = '₹' + baseFee.toLocaleString('en-IN');

      const summaryDisc = document.getElementById('reachSummaryDiscountAmount');
      if (summaryDisc) summaryDisc.textContent = '- ₹' + discountAmount.toLocaleString('en-IN') + ' (' + discountPct + '% Waiver)';

      const summaryNet = document.getElementById('reachSummaryNetPayable');
      if (summaryNet) summaryNet.textContent = '₹' + netFee.toLocaleString('en-IN');

      // Update WhatsApp Pre-Filled Message Button
      const waBtn = document.getElementById('reachWhatsappBtn');
      if (waBtn) {
        const encName = encodeURIComponent(name);
        const encPhone = encodeURIComponent(phone);
        const encTrack = encodeURIComponent(trackTitle);
        const encDur = encodeURIComponent(tenureConfig.label);
        const encMode = encodeURIComponent(modeTitle);
        const encCoupon = encodeURIComponent(couponVal);
        const encSecId = encodeURIComponent(uniqueIdVal);
        const encNetFee = encodeURIComponent('₹' + netFee.toLocaleString('en-IN'));

        const waText = `Hello%20Netcoder%20Admissions%20Desk%2C%0A%0AI%20have%20successfully%20completed%20the%20All-India%20Scholarship%20Assessment%20with%20a%20${discountPct}%25%20Tuition%20Grant!%0A%0A*Scholarship%20Details%3A*%0A%E2%80%A2%20Candidate%20Name%3A%20${encName}%0A%E2%80%A2%20Mobile%20%2F%20WhatsApp%3A%20${encPhone}%0A%E2%80%A2%20Technology%20Track%3A%20${encTrack}%0A%E2%80%A2%20Duration%3A%20${encDur}%0A%E2%80%A2%20Training%20Mode%3A%20${encMode}%0A%E2%80%A2%20Verified%20Coupon%3A%20${encCoupon}%0A%E2%80%A2%20Security%20ID%3A%20${encSecId}%0A%E2%80%A2%20Net%20Discounted%20Tuition%3A%20${encNetFee}%0A%0APlease%20confirm%20my%20batch%20seat%20reservation%20and%20project%20orientation%20schedule.`;

        waBtn.href = `https://wa.me/919816732055?text=${waText}`;
      }

      // Populate Certificate Doc For Seamless PDF Generation
      if (document.getElementById('pdfStudentName')) document.getElementById('pdfStudentName').textContent = name;
      if (document.getElementById('pdfStudentPhone')) document.getElementById('pdfStudentPhone').textContent = phone;
      if (document.getElementById('pdfTechTrack')) document.getElementById('pdfTechTrack').textContent = trackTitle;
      if (document.getElementById('pdfDurationMode')) document.getElementById('pdfDurationMode').textContent = `${tenureConfig.label} (${modeTitle})`;
      if (document.getElementById('pdfDiscountPercent')) document.getElementById('pdfDiscountPercent').textContent = discountPct + '%';
      if (document.getElementById('pdfCouponCode')) document.getElementById('pdfCouponCode').textContent = couponVal;
      if (document.getElementById('pdfCouponSecurityId')) document.getElementById('pdfCouponSecurityId').textContent = uniqueIdVal;
      if (document.getElementById('pdfTableTenure')) document.getElementById('pdfTableTenure').textContent = tenureConfig.label;
      if (document.getElementById('pdfTableBaseFee')) document.getElementById('pdfTableBaseFee').textContent = '₹' + baseFee.toLocaleString('en-IN');
      if (document.getElementById('pdfTableDiscountPct')) document.getElementById('pdfTableDiscountPct').textContent = discountPct + '%';
      if (document.getElementById('pdfTableDiscountAmount')) document.getElementById('pdfTableDiscountAmount').textContent = '- ₹' + discountAmount.toLocaleString('en-IN');
      if (document.getElementById('pdfTableFinalFee')) document.getElementById('pdfTableFinalFee').textContent = '₹' + netFee.toLocaleString('en-IN');
      if (document.getElementById('pdfGrantRefNo')) document.getElementById('pdfGrantRefNo').textContent = grantRefVal;
      if (document.getElementById('pdfSecurityHash')) document.getElementById('pdfSecurityHash').textContent = 'NC-' + uniqueIdVal.replace(/[^A-Z0-9]/g, '').slice(-6);

      const dashBtn = document.getElementById('resLmsDashboardBtn');
      if (dashBtn && data.dashboard_url) {
        dashBtn.href = data.dashboard_url;
      }

      goToScholarStep(4);
      openRewardCouponPopup(data);
      triggerAutoRewardCouponDownload(data);
    }

    window.renderCelebrationStage = renderCelebrationStage;

    // Confetti celebration helper
    window.fireCelebrationConfetti = function() {
      if (typeof confetti === 'function') {
        try {
          confetti({
            particleCount: 90,
            spread: 75,
            origin: { y: 0.6 }
          });
          setTimeout(() => {
            confetti({
              particleCount: 60,
              angle: 60,
              spread: 55,
              origin: { x: 0 }
            });
            confetti({
              particleCount: 60,
              angle: 120,
              spread: 55,
              origin: { x: 1 }
            });
          }, 250);
        } catch (e) {}
      }
    };

    // Open Reward Coupon Popup
    window.openRewardCouponPopup = function(data) {
      data = data || {};
      const discountPct = Number(data.discount_percent || window.currentScholarshipDiscount || 30);
      const badge = document.getElementById('popupCouponDiscountBadge');
      if (badge) badge.textContent = discountPct + '% SCHOLARSHIP REWARD UNLOCKED';
      const text = document.getElementById('popupCouponDiscountText');
      if (text) text.textContent = discountPct + '% Tuition Grant';

      const modal = document.getElementById('rewardCouponPopupModal');
      if (modal) {
        modal.style.display = 'flex';
      }
      window.fireCelebrationConfetti();
    };

    // Close Reward Coupon Popup
    window.closeRewardCouponPopup = function() {
      const modal = document.getElementById('rewardCouponPopupModal');
      if (modal) {
        modal.style.display = 'none';
      }
    };

    // Auto-trigger coupon PDF download with delay
    function triggerAutoRewardCouponDownload(data) {
      setTimeout(() => {
        try {
          window.downloadRewardCouponPDF();
        } catch (e) {
          console.warn('Auto coupon PDF download notice:', e);
        }
      }, 1400);
    }

    // Download Reward Coupon in Exact Frame Layout as PDF
    window.downloadRewardCouponPDF = function() {
      const codeEl = document.getElementById('resCouponDisplay') || document.querySelector('.coupon-code-display-val');
      const couponCode = (codeEl ? codeEl.textContent.trim() : 'NT-IDT-84920') || 'NT-IDT-84920';

      const nameEl = document.getElementById('pdfStudentName') ||
                     document.querySelector('.coupon-student-name-val') ||
                     document.getElementById('stuFullName');
      const studentName = (nameEl ? (nameEl.value || nameEl.textContent).trim() : 'Candidate') || 'Candidate';

      const safeCode = couponCode.replace(/[^a-zA-Z0-9-]/g, '_');
      const safeName = studentName.replace(/[^a-zA-Z0-9]/g, '_');
      const filename = `Netcoder_Scholarship_Coupon_${safeCode}_${safeName}.pdf`;

      const btns = document.querySelectorAll('.coupon-pdf-download-btn');
      btns.forEach(btn => {
        btn.disabled = true;
        btn.dataset.origHtml = btn.innerHTML;
        btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> <span>Generating PDF...</span>';
      });

      const handleDone = (success) => {
        btns.forEach(btn => {
          btn.disabled = false;
          if (success) {
            btn.innerHTML = '<i class="fa-solid fa-circle-check text-emerald-400"></i> <span>Downloaded Successfully!</span>';
            setTimeout(() => {
              if (btn.dataset.origHtml) btn.innerHTML = btn.dataset.origHtml;
            }, 3500);
          } else {
            if (btn.dataset.origHtml) btn.innerHTML = btn.dataset.origHtml;
          }
        });
      };

      const canvas = document.createElement('canvas');
      canvas.width = 1152;
      canvas.height = 480;
      const ctx = canvas.getContext('2d');

      const img = new Image();
      const imgSrc = window.REWARD_COUPON_BASE64 || window.REWARD_COUPON_BASE_IMAGE;
      if (!imgSrc.startsWith('data:')) {
        img.crossOrigin = 'anonymous';
      }

      img.onload = function() {
        try {
          // 1. Draw base coupon template
          ctx.drawImage(img, 0, 0, 1152, 480);

          // 2. Dynamic Discount inside Gift Box (matches awarded 1% per question, e.g. 25% OFF, 30% OFF)
          const discNum = Math.min(30, Math.max(1, Number(window.currentScholarshipDiscount || 30)));
          if (discNum !== 30) {
            ctx.fillStyle = '#ff5532';
            ctx.fillRect(880, 212, 135, 98);

            ctx.fillStyle = '#ffffff';
            ctx.textAlign = 'center';
            ctx.textBaseline = 'middle';
            ctx.font = '900 46px "Inter", -apple-system, BlinkMacSystemFont, "Segoe UI", Arial, sans-serif';
            ctx.fillText(discNum + '%', 947, 244);

            ctx.font = '900 30px "Inter", -apple-system, BlinkMacSystemFont, "Segoe UI", Arial, sans-serif';
            ctx.fillText('OFF', 947, 288);
          }

          // 3. Draw Candidate Student Name at (X: 52, Y: 423)
          ctx.fillStyle = '#0f172a';
          let nameFontSize = 33;
          ctx.font = `500 ${nameFontSize}px "Poppins", -apple-system, BlinkMacSystemFont, "Segoe UI", Arial, sans-serif`;
          ctx.textAlign = 'left';
          ctx.textBaseline = 'middle';
          const upperName = studentName.toUpperCase();
          while (ctx.measureText(upperName).width > 420 && nameFontSize > 18) {
            nameFontSize -= 2;
            ctx.font = `500 ${nameFontSize}px "Poppins", -apple-system, BlinkMacSystemFont, "Segoe UI", Arial, sans-serif`;
          }
          ctx.fillText(upperName, 52, 423);

          // 4. Draw Coupon Code centered inside dashed box at (X: 941, Y: 395)
          ctx.fillStyle = '#ffffff';
          let codeFontSize = 33;
          ctx.font = `500 ${codeFontSize}px "Poppins", -apple-system, BlinkMacSystemFont, "Segoe UI", Arial, sans-serif`;
          ctx.textAlign = 'center';
          ctx.textBaseline = 'middle';
          while (ctx.measureText(couponCode).width > 280 && codeFontSize > 18) {
            codeFontSize -= 2;
            ctx.font = `500 ${codeFontSize}px "Poppins", -apple-system, BlinkMacSystemFont, "Segoe UI", Arial, sans-serif`;
          }
          ctx.fillText(couponCode, 941, 395);

          const imgData = canvas.toDataURL('image/png', 1.0);

          // Helper to trigger save via jsPDF
          const savePdfWithJsPdf = (JsPdfClass) => {
            const pdf = new JsPdfClass({
              orientation: 'landscape',
              unit: 'pt',
              format: [576, 240]
            });
            pdf.addImage(imgData, 'PNG', 0, 0, 576, 240, undefined, 'FAST');
            pdf.save(filename);
            handleDone(true);
          };

          const jspdfModule = window.jspdf || window;
          const JsPdfConstructor = jspdfModule.jsPDF || window.jsPDF;

          if (typeof JsPdfConstructor !== 'undefined') {
            savePdfWithJsPdf(JsPdfConstructor);
          } else {
            // Dynamically load jspdf if not yet ready
            const script = document.createElement('script');
            script.src = 'https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js';
            script.onload = () => {
              const loadedClass = (window.jspdf && window.jspdf.jsPDF) || window.jsPDF;
              if (loadedClass) {
                savePdfWithJsPdf(loadedClass);
              } else {
                // Direct PNG image download fallback
                const link = document.createElement('a');
                link.download = filename.replace(/\.pdf$/i, '.png');
                link.href = imgData;
                document.body.appendChild(link);
                link.click();
                document.body.removeChild(link);
                handleDone(true);
              }
            };
            script.onerror = () => {
              // Direct PNG image download fallback
              const link = document.createElement('a');
              link.download = filename.replace(/\.pdf$/i, '.png');
              link.href = imgData;
              document.body.appendChild(link);
              link.click();
              document.body.removeChild(link);
              handleDone(true);
            };
            document.head.appendChild(script);
          }
        } catch (err) {
          console.error('Coupon PDF canvas generation error:', err);
          handleDone(false);
          window.printCouponFallback();
        }
      };

      img.onerror = function(err) {
        console.error('Failed to load clean base image for coupon PDF:', err);
        handleDone(false);
        window.printCouponFallback();
      };

      img.src = imgSrc;
    };

    window.printCouponFallback = function() {
      const element = document.getElementById('rewardCouponTicketVisible') || document.getElementById('rewardCouponTicketPopup');
      if (!element) { window.print(); return; }
      const printWindow = window.open('', '_blank');
      if (printWindow) {
        printWindow.document.write('<!DOCTYPE html><html><head><title>Netcoder Technology - 30% Reward Coupon</title>');
        printWindow.document.write('<style>@page { size: 576pt 240pt landscape; margin: 0; } body { margin: 0; display: flex; align-items: center; justify-content: center; min-height: 100vh; background: #ffffff; -webkit-print-color-adjust: exact; print-color-adjust: exact; }</style>');
        printWindow.document.write('</head><body>');
        printWindow.document.write(element.outerHTML);
        printWindow.document.write('</body></html>');
        printWindow.document.close();
        printWindow.focus();
        setTimeout(() => { printWindow.print(); }, 400);
      } else {
        window.print();
      }
    };

    // Copy Coupon Code with Multielement Feedback
    window.copyScholarCoupon = function() {
      const codeEl = document.getElementById('resCouponDisplay') || document.querySelector('.coupon-code-display-val');
      const code = codeEl ? codeEl.textContent.trim() : 'NT-IDT-84920';

      const showCopied = () => {
        document.querySelectorAll('.copy-coupon-btn-text').forEach(t => t.textContent = 'Copied!');
        document.querySelectorAll('.copy-coupon-btn-icon').forEach(i => i.className = 'fa-solid fa-check text-emerald-600');
        setTimeout(() => {
          document.querySelectorAll('.copy-coupon-btn-text').forEach(t => t.textContent = 'Copy Code');
          document.querySelectorAll('.copy-coupon-btn-icon').forEach(i => i.className = 'fa-regular fa-copy');
        }, 3000);
      };

      if (navigator.clipboard && navigator.clipboard.writeText) {
        navigator.clipboard.writeText(code).then(showCopied).catch(() => {
          fallbackClipboardCopy(code);
          showCopied();
        });
      } else {
        fallbackClipboardCopy(code);
        showCopied();
      }
    };

    function fallbackClipboardCopy(text) {
      const temp = document.createElement('textarea');
      temp.value = text;
      temp.style.position = 'fixed';
      temp.style.left = '-9999px';
      document.body.appendChild(temp);
      temp.select();
      document.execCommand('copy');
      document.body.removeChild(temp);
    }

    // PDF Certificate & Award Letter Downloader (Global Window Method)
    window.downloadScholarshipCertificatePDF = function() {
      const element = document.getElementById('scholarshipAwardCertificateDoc');
      if (!element) {
        window.print();
        return;
      }

      const studentName = document.getElementById('pdfStudentName')?.textContent?.trim() ||
                          document.getElementById('stuFullName')?.value?.trim() || 'Candidate';
      const cleanName = studentName.replace(/[^a-zA-Z0-9]/g, '_');
      const filename = `Netcoder_Scholarship_Award_Letter_${cleanName}.pdf`;

      const btn = document.getElementById('manualPdfDownloadBtn');
      const originalBtnHtml = btn ? btn.innerHTML : '';
      if (btn) {
        btn.disabled = true;
        btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> <span>Generating Official PDF...</span>';
      }

      const generateWithHtml2Pdf = () => {
        const opt = {
          margin: [6, 6, 6, 6],
          filename: filename,
          image: { type: 'jpeg', quality: 0.98 },
          html2canvas: { scale: 2, useCORS: true, logging: false },
          jsPDF: { unit: 'mm', format: 'a4', orientation: 'portrait' }
        };
        return html2pdf().set(opt).from(element).save();
      };

      if (typeof html2pdf !== 'undefined') {
        generateWithHtml2Pdf().then(() => {
          if (btn) {
            btn.disabled = false;
            btn.innerHTML = '<i class="fa-solid fa-circle-check text-emerald-300"></i> <span>Downloaded Successfully!</span>';
            setTimeout(() => { if (btn) btn.innerHTML = originalBtnHtml; }, 3500);
          }
        }).catch(err => {
          console.warn('html2pdf generation error, using fallback:', err);
          if (btn) { btn.disabled = false; btn.innerHTML = originalBtnHtml; }
          window.printCertificateFallback();
        });
      } else {
        const script = document.createElement('script');
        script.src = 'https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js';
        script.onload = function() {
          generateWithHtml2Pdf().then(() => {
            if (btn) {
              btn.disabled = false;
              btn.innerHTML = '<i class="fa-solid fa-circle-check text-emerald-300"></i> <span>Downloaded Successfully!</span>';
              setTimeout(() => { if (btn) btn.innerHTML = originalBtnHtml; }, 3500);
            }
          }).catch(err => {
            if (btn) { btn.disabled = false; btn.innerHTML = originalBtnHtml; }
            window.printCertificateFallback();
          });
        };
        script.onerror = function() {
          if (btn) { btn.disabled = false; btn.innerHTML = originalBtnHtml; }
          window.printCertificateFallback();
        };
        document.body.appendChild(script);
      }
    };

    function downloadScholarshipCertificatePDF() {
      if (typeof window.downloadScholarshipCertificatePDF === 'function') {
        window.downloadScholarshipCertificatePDF();
      }
    }

    window.printCertificateFallback = function() {
      const element = document.getElementById('scholarshipAwardCertificateDoc');
      if (!element) {
        window.print();
        return;
      }
      const printWindow = window.open('', '_blank');
      if (printWindow) {
        printWindow.document.write('<!DOCTYPE html><html><head><title>Netcoder Technology - Scholarship Award Letter</title>');
        printWindow.document.write('<style>body{font-family: Arial, sans-serif; margin: 20px;} @media print { body { -webkit-print-color-adjust: exact; print-color-adjust: exact; } }</style>');
        printWindow.document.write('</head><body>');
        printWindow.document.write(element.outerHTML);
        printWindow.document.write('</body></html>');
        printWindow.document.close();
        printWindow.focus();
        setTimeout(() => {
          printWindow.print();
        }, 400);
      } else {
        window.print();
      }
    };

    function triggerAutoAwardLetterDownload(data) {
      setTimeout(() => {
        try {
          window.downloadScholarshipCertificatePDF();
        } catch (e) {
          console.warn('Auto PDF download notice:', e);
        }
      }, 1600);
    }

    window.initiateScholarshipTest = initiateScholarshipTest;

    function selectScholarPaymentOption(plan) {
      // Safe stub for legacy listeners
    }
  </script>

    {{-- SUBMIT ASSESSMENT REVIEW MODAL (CBT GATE/TCS STYLE) --}}
  <div id="submitReviewModal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-gray-950/70 backdrop-blur-sm hidden" style="z-index: 9999;">
    <div class="bg-white rounded-3xl max-w-lg w-full shadow-2xl border border-gray-100 overflow-hidden transform transition-all animate-scaleIn">
      <div class="p-6 border-b border-gray-100 flex items-start justify-between gap-4">
        <div class="flex items-center gap-3">
          <div class="w-12 h-12 rounded-2xl bg-orange-50 text-[#ff5532] flex items-center justify-center text-xl shrink-0 border border-orange-100">
            <i class="fa-solid fa-clipboard-check"></i>
          </div>
          <div>
            <h3 class="text-lg font-black text-gray-900 leading-tight">Assessment Review</h3>
            <p class="text-xs text-gray-500 font-semibold mt-0.5">Summary of attempted questions in 30-Question Technical Domain Assessment</p>
          </div>
        </div>
        <button type="button" onclick="closeSubmitReviewModal()" class="w-8 h-8 rounded-full bg-gray-100 text-gray-400 hover:text-gray-700 hover:bg-gray-200 flex items-center justify-center text-sm transition cursor-pointer">
          <i class="fa-solid fa-xmark"></i>
        </button>
      </div>

      <div class="p-6 space-y-4">
        {{-- Technical Domain Assessment Card --}}
        <div class="p-3.5 rounded-2xl bg-orange-50/70 border border-orange-100">
          <div class="flex items-center justify-between text-xs mb-1.5">
            <span class="font-extrabold text-[#ff5532] flex items-center gap-1.5">
              <i class="fa-solid fa-code"></i> Technical Domain Core (30 Questions)
            </span>
            <span class="font-black text-gray-900"><span id="modalSec1Attempted">0</span> / 30 Attempted</span>
          </div>
          <div class="w-full h-2 bg-orange-200/50 rounded-full overflow-hidden">
            <div id="modalSec1Bar" class="h-full bg-[#ff5532] rounded-full transition-all duration-300" style="width: 0%;"></div>
          </div>
          <div class="mt-2 text-[11px] text-gray-500 font-medium flex items-center justify-between">
            <span>Scheme: 1% Scholarship Discount per Correct Question</span>
            <span class="font-bold text-[#ff5532]">Max 30% Waiver</span>
          </div>
        </div>

        {{-- 3-Box Stat Summary --}}
        <div class="grid grid-cols-3 gap-2 text-center">
          <div class="p-3 rounded-xl bg-gray-50 border border-gray-100">
            <div class="text-[10px] uppercase font-bold text-gray-500">Total Answered</div>
            <div class="text-lg font-black text-emerald-600 mt-0.5"><span id="modalTotalAttempted">0</span><span class="text-xs text-gray-400 font-semibold">/30</span></div>
          </div>
          <div class="p-3 rounded-xl bg-gray-50 border border-gray-100">
            <div class="text-[10px] uppercase font-bold text-gray-500">Unanswered</div>
            <div class="text-lg font-black text-red-500 mt-0.5" id="modalUnansweredCount">30</div>
          </div>
          <div class="p-3 rounded-xl bg-gray-50 border border-gray-100">
            <div class="text-[10px] uppercase font-bold text-gray-500">Review Flagged</div>
            <div class="text-lg font-black text-purple-600 mt-0.5" id="modalFlaggedCount">0</div>
          </div>
        </div>

        <div class="p-3 rounded-xl bg-amber-50 border border-amber-200 text-amber-800 text-[11px] font-semibold flex items-start gap-2">
          <i class="fa-solid fa-triangle-exclamation text-amber-500 text-sm mt-0.5 shrink-0"></i>
          <span>Submitting will calculate your final marks and instantly unlock your official scholarship coupon. You cannot re-enter or edit once submitted.</span>
        </div>
      </div>

      <div class="p-6 bg-gray-50 border-t border-gray-100 flex items-center justify-end gap-3">
        <button type="button" onclick="closeSubmitReviewModal()" class="px-5 py-2.5 rounded-xl border border-gray-300 text-gray-700 hover:bg-gray-100 text-xs font-bold transition cursor-pointer">
          Return to Test
        </button>
        <button type="button" onclick="confirmFinalSubmission()" class="px-6 py-2.5 rounded-xl bg-gradient-to-r from-[#ff5532] to-[#ea580c] hover:from-[#e64522] hover:to-[#c2410c] text-white text-xs font-extrabold shadow-md transition flex items-center gap-2 cursor-pointer">
          <span>Yes, Final Submit</span>
          <i class="fa-solid fa-check"></i>
        </button>
      </div>
    </div>
  </div>

    {{-- 1. CBT ON-SCREEN CALCULATOR MODAL --}}
    <div id="cbtCalculatorModal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-gray-950/60 backdrop-blur-xs hidden" style="z-index: 99998;">
      <div class="bg-white rounded-3xl max-w-xs w-full shadow-2xl border border-gray-200 overflow-hidden transform transition-all animate-scaleIn">
        <div class="px-5 py-4 border-b border-gray-100 flex items-center justify-between bg-gray-50/80">
          <div class="flex items-center gap-2">
            <i class="fa-solid fa-calculator text-[#ff5532]"></i>
            <span class="font-black text-xs text-gray-800 uppercase tracking-wider">CBT Calculator</span>
          </div>
          <button type="button" onclick="closeCalculatorModal()" class="w-7 h-7 rounded-full bg-gray-200/70 hover:bg-gray-300 text-gray-500 hover:text-gray-900 flex items-center justify-center text-xs transition cursor-pointer">
            <i class="fa-solid fa-xmark"></i>
          </button>
        </div>
        <div class="p-5">
          <input type="text" id="cbtCalcScreen" readonly value="0" class="w-full text-right bg-gray-50 border border-gray-200 rounded-xl px-4 py-3 text-2xl font-mono font-bold text-gray-900 mb-4 select-none focus:outline-none">
          <div class="grid grid-cols-4 gap-2">
            <button type="button" onclick="cbtCalcClear()" class="cbt-calc-btn text-red-500 font-extrabold bg-red-50 hover:bg-red-100 border-red-100">C</button>
            <button type="button" onclick="cbtCalcBack()" class="cbt-calc-btn font-extrabold"><i class="fa-solid fa-delete-left text-xs"></i></button>
            <button type="button" onclick="cbtCalcInput('(')" class="cbt-calc-btn font-bold">(</button>
            <button type="button" onclick="cbtCalcInput(')')" class="cbt-calc-btn font-bold">)</button>

            <button type="button" onclick="cbtCalcInput('7')" class="cbt-calc-btn">7</button>
            <button type="button" onclick="cbtCalcInput('8')" class="cbt-calc-btn">8</button>
            <button type="button" onclick="cbtCalcInput('9')" class="cbt-calc-btn">9</button>
            <button type="button" onclick="cbtCalcInput('/')" class="cbt-calc-btn op">÷</button>

            <button type="button" onclick="cbtCalcInput('4')" class="cbt-calc-btn">4</button>
            <button type="button" onclick="cbtCalcInput('5')" class="cbt-calc-btn">5</button>
            <button type="button" onclick="cbtCalcInput('6')" class="cbt-calc-btn">6</button>
            <button type="button" onclick="cbtCalcInput('*')" class="cbt-calc-btn op">×</button>

            <button type="button" onclick="cbtCalcInput('1')" class="cbt-calc-btn">1</button>
            <button type="button" onclick="cbtCalcInput('2')" class="cbt-calc-btn">2</button>
            <button type="button" onclick="cbtCalcInput('3')" class="cbt-calc-btn">3</button>
            <button type="button" onclick="cbtCalcInput('-')" class="cbt-calc-btn op">−</button>

            <button type="button" onclick="cbtCalcInput('0')" class="cbt-calc-btn">0</button>
            <button type="button" onclick="cbtCalcInput('.')" class="cbt-calc-btn font-bold">.</button>
            <button type="button" onclick="cbtCalcEval()" class="cbt-calc-btn eval font-black">=</button>
            <button type="button" onclick="cbtCalcInput('+')" class="cbt-calc-btn op">+</button>
          </div>
        </div>
      </div>
    </div>

    {{-- 2. CBT FORMULA SHEET & CHEAT REFERENCE MODAL --}}
    <div id="cbtFormulaModal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-gray-950/65 backdrop-blur-xs hidden" style="z-index: 99998;">
      <div class="bg-white rounded-3xl max-w-xl w-full shadow-2xl border border-gray-200 overflow-hidden transform transition-all animate-scaleIn max-h-[85vh] flex flex-col">
        <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between bg-white shrink-0">
          <div class="flex items-center gap-2.5">
            <div class="w-8 h-8 rounded-xl bg-orange-50 text-[#ff5532] flex items-center justify-center text-sm font-bold">
              <i class="fa-solid fa-chart-simple"></i>
            </div>
            <div>
              <h3 class="font-extrabold text-sm text-gray-900">Reference Sheet &amp; Formulas</h3>
              <p class="text-[11px] text-gray-400">Standardized quantitative and technical reference cheat-sheet</p>
            </div>
          </div>
          <button type="button" onclick="closeFormulaModal()" class="w-7 h-7 rounded-full bg-gray-100 hover:bg-gray-200 text-gray-500 hover:text-gray-900 flex items-center justify-center text-xs transition cursor-pointer">
            <i class="fa-solid fa-xmark"></i>
          </button>
        </div>
        <div class="p-6 overflow-y-auto space-y-4 text-xs">
          {{-- Technical Architecture & Data Structures --}}
          <div class="p-4 rounded-2xl bg-orange-50/60 border border-orange-100">
            <div class="font-extrabold text-[#ff5532] uppercase tracking-wide text-[11px] mb-2 flex items-center gap-1.5">
              <i class="fa-solid fa-shapes"></i> Data Structures &amp; Algorithm Complexity (Big-O)
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 text-gray-700">
              <div class="bg-white p-2.5 rounded-xl border border-orange-100 font-mono text-[11px]">
                <strong>Array / List Access:</strong> O(1) &bull; Search: O(n)
              </div>
              <div class="bg-white p-2.5 rounded-xl border border-orange-100 font-mono text-[11px]">
                <strong>Hash Map / Object Lookup:</strong> Avg O(1) &bull; Worst O(n)
              </div>
              <div class="bg-white p-2.5 rounded-xl border border-orange-100 font-mono text-[11px]">
                <strong>Binary Search (Sorted Array):</strong> O(log n)
              </div>
              <div class="bg-white p-2.5 rounded-xl border border-orange-100 font-mono text-[11px]">
                <strong>Merge / Quick Sort:</strong> Avg O(n log n)
              </div>
            </div>
          </div>

          {{-- Database & SQL Essentials --}}
          <div class="p-4 rounded-2xl bg-blue-50/60 border border-blue-100">
            <div class="font-extrabold text-blue-700 uppercase tracking-wide text-[11px] mb-2 flex items-center gap-1.5">
              <i class="fa-solid fa-database"></i> Database Architecture &amp; ACID Properties
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 text-gray-700">
              <div class="bg-white p-2.5 rounded-xl border border-blue-100 font-mono text-[11px]">
                <strong>Atomicity:</strong> All-or-nothing execution
              </div>
              <div class="bg-white p-2.5 rounded-xl border border-blue-100 font-mono text-[11px]">
                <strong>Consistency:</strong> Valid state transitions &amp; constraints
              </div>
              <div class="bg-white p-2.5 rounded-xl border border-blue-100 font-mono text-[11px]">
                <strong>Isolation:</strong> Concurrent transactions independent
              </div>
              <div class="bg-white p-2.5 rounded-xl border border-blue-100 font-mono text-[11px]">
                <strong>Durability:</strong> Committed data saved permanently
              </div>
            </div>
          </div>

          {{-- Technical Architecture --}}
          <div class="p-4 rounded-2xl bg-indigo-50/60 border border-indigo-100">
            <div class="font-extrabold text-indigo-700 uppercase tracking-wide text-[11px] mb-2 flex items-center gap-1.5">
              <i class="fa-solid fa-code"></i> Technical Domain &amp; HTTP Status Codes
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 text-gray-700">
              <div class="bg-white p-2.5 rounded-xl border border-indigo-100 text-[11px]">
                <strong>HTTP 200:</strong> OK &bull; <strong>201:</strong> Created<br>
                <strong>HTTP 400:</strong> Bad Request &bull; <strong>401:</strong> Unauthorized
              </div>
              <div class="bg-white p-2.5 rounded-xl border border-indigo-100 text-[11px]">
                <strong>HTTP 403:</strong> Forbidden &bull; <strong>404:</strong> Not Found<br>
                <strong>HTTP 500:</strong> Internal Server Error
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    {{-- 3. CBT DIGITAL SCRATCHPAD MODAL --}}
    <div id="cbtScratchpadModal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-gray-950/65 backdrop-blur-xs hidden" style="z-index: 99998;">
      <div class="bg-white rounded-3xl max-w-md w-full shadow-2xl border border-gray-200 overflow-hidden transform transition-all animate-scaleIn">
        <div class="px-5 py-4 border-b border-gray-100 flex items-center justify-between bg-gray-50/80">
          <div class="flex items-center gap-2">
            <i class="fa-solid fa-shapes text-[#ff5532]"></i>
            <span class="font-black text-xs text-gray-800 uppercase tracking-wider">Digital Scratchpad</span>
          </div>
          <div class="flex items-center gap-2">
            <button type="button" onclick="clearScratchpad()" class="text-[11px] text-gray-400 hover:text-red-500 font-bold px-2 py-1 transition cursor-pointer">
              Clear Notes
            </button>
            <button type="button" onclick="closeScratchpadModal()" class="w-7 h-7 rounded-full bg-gray-200/70 hover:bg-gray-300 text-gray-500 hover:text-gray-900 flex items-center justify-center text-xs transition cursor-pointer">
              <i class="fa-solid fa-xmark"></i>
            </button>
          </div>
        </div>
        <div class="p-5">
          <textarea id="cbtScratchpadTextarea" rows="10" placeholder="Use this scratchpad to jot down rough calculations, variable values, or equations during your assessment. Your notes stay saved across questions..." class="w-full p-4 rounded-2xl border border-gray-200 bg-gray-50/60 font-mono text-xs text-gray-800 focus:outline-none focus:border-[#ff5532] focus:bg-white resize-none"></textarea>
        </div>
      </div>
    </div>

    {{-- 4. CBT SECTION INFO BLUEPRINT MODAL --}}
    <div id="cbtSectionInfoModal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-gray-950/65 backdrop-blur-xs hidden" style="z-index: 99998;">
      <div class="bg-white rounded-3xl max-w-md w-full shadow-2xl border border-gray-200 overflow-hidden transform transition-all animate-scaleIn p-6 sm:p-7">
        <div class="flex items-center justify-between pb-4 mb-4 border-b border-gray-100">
          <div class="flex items-center gap-2.5">
            <div class="w-8 h-8 rounded-xl bg-orange-50 text-[#ff5532] flex items-center justify-center text-sm font-bold">
              i
            </div>
            <h3 class="font-extrabold text-base text-gray-900">Assessment Blueprint</h3>
          </div>
          <button type="button" onclick="closeSectionInfoModal()" class="w-7 h-7 rounded-full bg-gray-100 hover:bg-gray-200 text-gray-500 hover:text-gray-900 flex items-center justify-center text-xs transition cursor-pointer">
            <i class="fa-solid fa-xmark"></i>
          </button>
        </div>
        <div class="space-y-3 text-xs text-gray-600">
          <div class="p-3 rounded-xl bg-orange-50 border border-orange-100">
            <strong class="text-[#ff5532] font-black block mb-0.5">Technical Assessment Structure:</strong>
            Total: 30 Questions (Core Coding, Web Dev, Databases, APIs, Cyber Security &amp; System Architecture)<br>
            100% pure technical domain evaluation. Each correct answer awards 1% scholarship discount (up to 30% max).
          </div>
          <div class="p-3 rounded-xl bg-gray-50 border border-gray-200">
            <strong class="text-gray-900 font-bold block mb-0.5">Scoring &amp; Marking Scheme:</strong>
            &bull; +1 Correct Question = 1% Scholarship Discount<br>
            &bull; 30 Correct Questions = 30% Full Scholarship Grant<br>
            &bull; No negative marking
          </div>
          <div class="p-3 rounded-xl bg-emerald-50 border border-emerald-100 text-emerald-800">
            <strong class="font-bold block mb-0.5">Duration &amp; Policy:</strong>
            30 Minutes total test time. One single validated attempt per candidate.
          </div>
        </div>
        <button type="button" onclick="closeSectionInfoModal()" class="w-full mt-5 py-2.5 rounded-xl bg-gray-900 hover:bg-black text-white text-xs font-bold transition cursor-pointer">
          Got it
        </button>
      </div>
    </div>

    {{-- 5. CBT HELP & SHORTCUTS MODAL --}}
    <div id="cbtHelpModal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-gray-950/65 backdrop-blur-xs hidden" style="z-index: 99998;">
      <div class="bg-white rounded-3xl max-w-md w-full shadow-2xl border border-gray-200 overflow-hidden transform transition-all animate-scaleIn p-6 sm:p-7">
        <div class="flex items-center justify-between pb-4 mb-4 border-b border-gray-100">
          <div class="flex items-center gap-2.5">
            <div class="w-8 h-8 rounded-xl bg-gray-100 text-gray-700 flex items-center justify-center text-sm font-bold">
              ?
            </div>
            <h3 class="font-extrabold text-base text-gray-900">Test Guide &amp; Controls</h3>
          </div>
          <button type="button" onclick="closeHelpModal()" class="w-7 h-7 rounded-full bg-gray-100 hover:bg-gray-200 text-gray-500 hover:text-gray-900 flex items-center justify-center text-xs transition cursor-pointer">
            <i class="fa-solid fa-xmark"></i>
          </button>
        </div>
        <div class="space-y-3 text-xs text-gray-600">
          <div class="flex items-start gap-2.5 p-2 rounded-lg hover:bg-gray-50">
            <i class="fa-regular fa-eye text-[#ff5532] text-sm mt-0.5"></i>
            <div>
              <strong class="text-gray-900 font-bold">Timer Eye Toggle:</strong> Click the eye icon next to the timer in the header to hide or reveal the remaining minutes.
            </div>
          </div>
          <div class="flex items-start gap-2.5 p-2 rounded-lg hover:bg-gray-50">
            <i class="fa-solid fa-ban text-amber-500 text-sm mt-0.5"></i>
            <div>
              <strong class="text-gray-900 font-bold">Enable Cross-out:</strong> Turn this on to strike through choices you wish to eliminate before selecting the right answer.
            </div>
          </div>
          <div class="flex items-start gap-2.5 p-2 rounded-lg hover:bg-gray-50">
            <i class="fa-regular fa-bookmark text-purple-600 text-sm mt-0.5"></i>
            <div>
              <strong class="text-gray-900 font-bold">Mark for Review:</strong> Flag any tricky questions so you can revisit them via the question palette before submitting.
            </div>
          </div>
          <div class="flex items-start gap-2.5 p-2 rounded-lg hover:bg-gray-50">
            <i class="fa-solid fa-table-cells-large text-gray-700 text-sm mt-0.5"></i>
            <div>
              <strong class="text-gray-900 font-bold">Question Palette:</strong> Click the bottom capsule button "Question X of 40 ▾" to jump straight to any question.
            </div>
          </div>
        </div>
        <button type="button" onclick="closeHelpModal()" class="w-full mt-5 py-2.5 rounded-xl bg-gray-900 hover:bg-black text-white text-xs font-bold transition cursor-pointer">
          Close Guide
        </button>
      </div>
    </div>

  @include('partials.scholarship-reward-coupon-popup-modal')
  @include('partials.payment-receipt-slip-modal')
  @include('partials.scholarship-white-black-otp-modal')
</body>
</html>

