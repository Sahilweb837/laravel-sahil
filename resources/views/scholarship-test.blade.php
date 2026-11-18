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
    "@type": "Quiz",
    "name": "All-India IT Scholarship Technical CBT Assessment 2026",
    "description": "Standardized 30-question assessment evaluating Technical Domain Core for IT industrial training scholarships at Netcoder Technology (1% scholarship discount per correct question).",
    "educationalLevel": "College / Graduate / Professional",
    "provider": {
      "@type": "EducationalOrganization",
      "name": "Netcoder Technology",
      "url": "https://netcoder.in"
    },
    "offers": {
      "@type": "Offer",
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
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&family=Poppins:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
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
    .coupon-student-name-val {
      font-weight: 900 !important;
    }
    .coupon-ticket-student-name {
      position: absolute;
      left: 4.51%;
      top: 84.58%;
      width: 41%;
      font-family: 'Inter', 'Poppins', system-ui, -apple-system, 'Segoe UI', Arial, sans-serif !important;
      font-size: clamp(10px, 2.9vw, 16px) !important;
      font-weight: 900 !important;
      -webkit-text-stroke: 0.35px currentColor;
      color: #0f172a !important;
      text-transform: uppercase;
      letter-spacing: 0.35px;
      line-height: 1;
      white-space: nowrap;
      overflow: hidden;
      text-overflow: ellipsis;
      -webkit-font-smoothing: antialiased;
      -moz-osx-font-smoothing: grayscale;
    }
    .coupon-ticket-code-val,
    .coupon-code-display-val {
      font-weight: 900 !important;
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
      font-family: 'Inter', 'Poppins', 'Roboto Mono', ui-monospace, monospace, sans-serif !important;
      font-size: clamp(10px, 3.1vw, 17px) !important;
      font-weight: 900 !important;
      -webkit-text-stroke: 0.35px #ffffff;
      letter-spacing: clamp(0.7px, 0.3vw, 1.8px);
      color: #ffffff !important;
      text-shadow: 0 1px 2px rgba(0, 0, 0, 0.28);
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

    window.validateStep1AndProceed = async function() {
      const name = document.getElementById('stuFullName')?.value.trim();
      const phone = document.getElementById('stuPhone')?.value.trim();
      const email = document.getElementById('stuEmail')?.value.trim();
      const city = document.getElementById('stuCity')?.value.trim() || 'Dharamshala, HP';
      const education = document.getElementById('stuEducation')?.value.trim() || 'B.Tech / BCA';
      const errEl = document.getElementById('step1Error');

      if (!name) {
        window.showStep1Error('Please enter your full name.');
        return;
      }
      const cleanPhone = (phone || '').replace(/[^0-9]/g, '');
      if (!phone || cleanPhone.length < 10) {
        window.showStep1Error('Please enter a valid 10-digit mobile number.');
        return;
      }
      if (!email || !email.includes('@') || !email.includes('.')) {
        window.showStep1Error('Please enter a valid email address.');
        return;
      }

      if (errEl) errEl.classList.add('hidden');

      // Update header profile pill to match candidate name
      if (name) {
        const firstName = name.split(' ')[0] || 'Candidate';
        const avatarEl = document.getElementById('headerUserAvatar');
        const nameEl = document.getElementById('headerUserName');
        if (nameEl) nameEl.textContent = firstName;
        if (avatarEl) avatarEl.textContent = firstName.charAt(0).toUpperCase();
      }

      // Check one-time test status
      try {
        const checkUrl = '{{ route("api.scholarship.check-attempt") }}';
        const checkRes = await fetch(checkUrl, {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''
          },
          body: JSON.stringify({ phone: cleanPhone, email: email })
        });
        const checkData = await checkRes.json();
        if (checkData.has_attempt && checkData.attempt) {
          alert('Notice: You have already completed your one-time scholarship assessment. Loading your verified 30% scholarship grant and award letter.');
          if (typeof window.renderCelebrationStage === 'function') {
            window.renderCelebrationStage(checkData.attempt);
          }
          return;
        }
      } catch (e) {
        console.warn('Check attempt check notice:', e);
      }

      if (typeof window.updateScholarFees === 'function') {
        window.updateScholarFees();
      }

      // Record candidate lead in database
      try {
        fetch('{{ route("api.scholarship.register-lead") }}', {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''
          },
          body: JSON.stringify({
            name: name,
            phone: phone,
            email: email,
            city: city,
            education_level: education,
            track: window.selectedTrackName || 'Full-Stack Web Development',
            duration: window.selectedDurationKey || '45_days',
            mode: window.selectedCampusMode || 'online'
          })
        }).then(r => r.json()).catch(() => {});
      } catch (e) {}

      window.goToScholarStep(2);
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
      gap: 14px;
      padding: 13px 18px;
      border-radius: 12px;
      border: 1.5px solid #e5e7eb;
      background: #ffffff;
      cursor: pointer;
      transition: all 0.16s ease;
      position: relative;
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
      width: 22px;
      height: 22px;
      border-radius: 50%;
      border: 1.5px solid #d1d5db;
      display: flex;
      align-items: center;
      justify-content: center;
      flex-shrink: 0;
      transition: all 0.16s ease;
      background: #ffffff;
    }
    .cbt-radio-ring.selected {
      border: 2px solid #ff5532;
    }
    .cbt-radio-dot {
      width: 10px;
      height: 10px;
      border-radius: 50%;
      background: #ff5532;
    }
    .cbt-opt-letter {
      font-size: 13.5px;
      font-weight: 800;
      color: #64748b;
      min-width: 22px;
      transition: all 0.16s ease;
    }
    .cbt-opt-card.selected .cbt-opt-letter {
      color: #ff5532 !important;
    }
    .cbt-opt-title {
      font-size: 14px;
      font-weight: 600;
      color: #1f2937;
      line-height: 1.5;
      flex: 1;
      transition: all 0.15s ease;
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
          <a href="{{ url('/courses') }}" class="hover:text-[#ff5532] transition flex items-center gap-1.5 text-gray-600">
            <i class="fa-solid fa-graduation-cap text-gray-400 text-xs"></i>
            <span>Courses</span>
          </a>
          <a href="{{ route('scholarship.test') }}" class="text-[#ff5532] hover:text-[#e64522] transition flex items-center gap-1.5 font-bold border-b-2 border-[#ff5532] pb-0.5">
            <i class="fa-solid fa-trophy text-[#ff5532] text-xs"></i>
            <span>Scholarship</span>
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
    <div class="bg-white rounded-2xl sm:rounded-3xl shadow-xl border border-orange-100 p-4 sm:p-8 lg:p-10 min-h-[500px] relative overflow-hidden">

      {{-- STAGE 1: SCHOLARSHIP REGISTRATION FORM (Form-Style Landing Experience) --}}
      <div id="scholarStage1" class="scholar-stage active">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-8 items-start">

          {{-- Left Column: Brand Scholarship Advantage & Official Scholarship Notice --}}
          <div class="lg:col-span-5 flex flex-col justify-center">
            {{-- Official Scholarship Notice Banner --}}
            <div class="mb-4 rounded-2xl overflow-hidden border border-orange-200/80 shadow-sm bg-white">
              <img src="{{ asset('images/scholarship-details-banner.jpg') }}" alt="Scholarship Program Official Notice" class="w-full h-auto object-cover max-h-[160px] sm:max-h-[190px]" onerror="this.src='{{ asset('images/scholarship-hero-banner.jpg') }}';">
            </div>

            <div class="p-4 sm:p-6 rounded-2xl sm:rounded-3xl bg-gradient-to-br from-orange-50/80 via-amber-50/50 to-orange-50/80 border border-orange-100 shadow-sm relative overflow-hidden mb-4">
              <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-[#ff5532] text-white text-[11px] font-extrabold uppercase tracking-wider mb-3 shadow-xs">
                <i class="fa-solid fa-graduation-cap"></i>
                <span>Merit Scholarship 2026–27</span>
              </div>
              <h2 class="text-xl sm:text-3xl font-black text-gray-900 tracking-tight leading-tight mb-2">
                Qualify for Up to <span class="text-[#ff5532]">100% Scholarship</span>
              </h2>
              <p class="text-xs text-gray-600 font-medium leading-relaxed mb-4">
                Fast-track your IT career with Dharamshala's premier software innovation academy. Take our 30-question technical assessment and earn 1% scholarship per question (up to 30% off).
              </p>

              <div class="space-y-2 sm:space-y-2.5 text-xs text-gray-700 font-semibold mb-4">
                <div class="flex items-center gap-2">
                  <span class="w-5 h-5 rounded-full bg-emerald-100 text-emerald-600 flex items-center justify-center text-[10px] shrink-0 font-bold">✓</span>
                  <span><strong>100% Free Assessment Entry</strong> (No Exam Fee)</span>
                </div>
                <div class="flex items-center gap-2">
                  <span class="w-5 h-5 rounded-full bg-orange-100 text-[#ff5532] flex items-center justify-center text-[10px] shrink-0 font-bold">✓</span>
                  <span><strong>Technical Domain CBT:</strong> 30 Questions (Core Coding &amp; Tech) &bull; 1% Scholarship per Question</span>
                </div>
                <div class="flex items-center gap-2">
                  <span class="w-5 h-5 rounded-full bg-indigo-100 text-indigo-600 flex items-center justify-center text-[10px] shrink-0 font-bold">✓</span>
                  <span><strong>Duration:</strong> 30 Minutes &bull; No Negative Marking</span>
                </div>
                <div class="flex items-center gap-2">
                  <span class="w-5 h-5 rounded-full bg-purple-100 text-purple-600 flex items-center justify-center text-[10px] shrink-0 font-bold">✓</span>
                  <span><strong>Mode:</strong> Dharamshala HQ Campus &amp; Live Online</span>
                </div>
              </div>

              {{-- Student Graphic Image with Trophy Tag --}}
              <div class="relative w-full max-w-[220px] sm:max-w-[280px] mx-auto text-center pt-2">
                <img src="{{ asset('images/scholarship-student-girl-brand.jpg') }}" alt="Scholarship Student" class="w-full h-auto max-h-[170px] sm:max-h-[260px] object-contain rounded-2xl drop-shadow-md mx-auto" onerror="this.src='{{ asset('images/scholarship-student-girl.png') }}';">
                <div class="absolute bottom-2 left-2 bg-white/95 backdrop-blur-md rounded-xl shadow-md border border-orange-100 px-2.5 py-1 sm:px-3 sm:py-1.5 flex items-center gap-1.5 sm:gap-2 text-left">
                  <i class="fa-solid fa-trophy text-[#ff5532] text-xs sm:text-sm"></i>
                  <div>
                    <div class="text-[10px] sm:text-[11px] font-black text-gray-900 leading-tight">One-Time Test</div>
                    <div class="text-[9px] sm:text-[9.5px] font-bold text-[#ff5532]">Verified Candidate</div>
                  </div>
                </div>
              </div>
            </div>
          </div>

          {{-- Right Column: Modern Form Style Application --}}
          <div class="lg:col-span-7">
            <div class="bg-white p-4 sm:p-8 rounded-2xl sm:rounded-3xl border border-gray-200/90 shadow-sm relative">
              <div class="mb-6">
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-orange-50 border border-orange-200 text-[#ff5532] text-xs font-bold uppercase tracking-wider mb-2">
                  <i class="fa-solid fa-user-pen"></i> Step 1 of 2: Candidate Registration
                </div>
                <h3 class="text-2xl sm:text-3xl font-black text-gray-900 tracking-tight">
                  Enter <span class="text-[#ff5532]">Your Details</span>
                </h3>
                <p class="text-xs text-gray-500 font-medium mt-1">
                  Please provide your contact information to verify your one-time examination ticket.
                </p>
              </div>

              <div class="space-y-4">
                {{-- Field 1: Full Name --}}
                <div>
                  <label class="block text-xs font-bold text-gray-700 mb-1.5">Full Name *</label>
                  <div class="relative">
                    <i class="fa-regular fa-user absolute left-4 top-1/2 -translate-y-1/2 text-gray-400 text-sm"></i>
                    <input type="text" id="stuFullName" class="w-full pl-11 pr-4 py-3 rounded-xl border border-gray-200 focus:border-[#ff5532] focus:ring-2 focus:ring-orange-100 text-sm font-semibold transition outline-none" placeholder="e.g. Sahil Sharma" value="{{ $authUser['name'] ?? '' }}">
                  </div>
                </div>

                {{-- Field 2: Mobile Number with +91 Indian Flag Badge --}}
                <div>
                  <label class="block text-xs font-bold text-gray-700 mb-1.5">Mobile Number *</label>
                  <div class="relative flex items-center">
                    <div class="absolute left-3.5 flex items-center gap-1.5 text-xs font-bold text-gray-600 border-r border-gray-200 pr-2.5 py-0.5">
                      <span>🇮🇳</span>
                      <span>+91</span>
                    </div>
                    <input type="tel" id="stuPhone" class="w-full pl-20 pr-4 py-3 rounded-xl border border-gray-200 focus:border-[#ff5532] focus:ring-2 focus:ring-orange-100 text-sm font-semibold transition outline-none" placeholder="10-digit mobile number" value="{{ $authUser['phone'] ?? '' }}">
                  </div>
                </div>

                {{-- Field 3: Email Address --}}
                <div>
                  <label class="block text-xs font-bold text-gray-700 mb-1.5">Email Address *</label>
                  <div class="relative">
                    <i class="fa-regular fa-envelope absolute left-4 top-1/2 -translate-y-1/2 text-gray-400 text-sm"></i>
                    <input type="email" id="stuEmail" class="w-full pl-11 pr-4 py-3 rounded-xl border border-gray-200 focus:border-[#ff5532] focus:ring-2 focus:ring-orange-100 text-sm font-semibold transition outline-none" placeholder="e.g. sahil@gmail.com" value="{{ $authUser['email'] ?? '' }}">
                  </div>
                </div>

                {{-- Field 4: College / Institute --}}
                <div>
                  <label class="block text-xs font-bold text-gray-700 mb-1.5">College / University / Institute *</label>
                  <div class="relative">
                    <i class="fa-solid fa-building-columns absolute left-4 top-1/2 -translate-y-1/2 text-gray-400 text-sm"></i>
                    <input type="text" id="stuCollege" class="w-full pl-11 pr-4 py-3 rounded-xl border border-gray-200 focus:border-[#ff5532] focus:ring-2 focus:ring-orange-100 text-sm font-semibold transition outline-none" placeholder="e.g. Govt Polytechnic Kangra, CU, HPU, GNDU">
                  </div>
                </div>

                {{-- Two-Column Row: City & Education --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                  {{-- Field 4: Select City --}}
                  <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1.5">Current City *</label>
                    <div class="relative">
                      <i class="fa-solid fa-location-dot absolute left-4 top-1/2 -translate-y-1/2 text-[#ff5532] text-sm pointer-events-none z-10"></i>
                      <select id="stuCity" class="w-full pl-11 pr-10 py-3 rounded-xl border border-gray-200 focus:border-[#ff5532] focus:ring-2 focus:ring-orange-100 text-sm font-semibold text-gray-800 transition appearance-none bg-white outline-none cursor-pointer">
                        <option value="" disabled selected>Select City</option>
                        <option value="Dharamshala">Dharamshala</option>
                        <option value="Kangra">Kangra</option>
                        <option value="Palampur">Palampur</option>
                        <option value="Shimla">Shimla</option>
                        <option value="Mandi">Mandi</option>
                        <option value="Kullu/Manali">Kullu / Manali</option>
                        <option value="Hamirpur">Hamirpur</option>
                        <option value="Chandigarh">Chandigarh / Mohali</option>
                        <option value="Delhi NCR">Delhi NCR</option>
                        <option value="Other">Other City</option>
                      </select>
                      <i class="fa-solid fa-chevron-down absolute right-4 top-1/2 -translate-y-1/2 text-gray-400 pointer-events-none text-xs z-10"></i>
                    </div>
                  </div>

                  {{-- Field 5: Education Level --}}
                  <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1.5">Highest Qualification *</label>
                    <div class="relative">
                      <i class="fa-solid fa-graduation-cap absolute left-4 top-1/2 -translate-y-1/2 text-[#ff5532] text-sm pointer-events-none z-10"></i>
                      <select id="stuEducation" class="w-full pl-11 pr-10 py-3 rounded-xl border border-gray-200 focus:border-[#ff5532] focus:ring-2 focus:ring-orange-100 text-sm font-semibold text-gray-800 transition appearance-none bg-white outline-none cursor-pointer">
                        <option value="" disabled selected>Education Level</option>
                        <option value="B.Tech / BE (CSE / IT / ECE)">B.Tech / BE (CSE / IT / ECE)</option>
                        <option value="BCA">BCA (Bachelor of Computer Applications)</option>
                        <option value="MCA / M.Tech">MCA / M.Tech</option>
                        <option value="Polytechnic Diploma">Polytechnic / Diploma</option>
                        <option value="BSc IT / Computer Science">BSc IT / Computer Science</option>
                        <option value="12th / School Student">12th / School Student</option>
                        <option value="Working Professional">Working Professional</option>
                        <option value="Other">Other</option>
                      </select>
                      <i class="fa-solid fa-chevron-down absolute right-4 top-1/2 -translate-y-1/2 text-gray-400 pointer-events-none text-xs z-10"></i>
                    </div>
                  </div>
                </div>

                {{-- Error Message Box --}}
                <div id="step1Error" class="text-xs text-red-600 font-bold hidden py-1"></div>

                {{-- Submit Button --}}
                <button type="button" onclick="validateStep1AndProceed()" class="w-full py-3.5 rounded-xl bg-[#ff5532] hover:bg-[#e64522] text-white font-extrabold text-sm sm:text-base shadow-md shadow-orange-500/25 transition-all hover:scale-[1.01] active:scale-[0.99] flex items-center justify-center gap-2 cursor-pointer mt-3">
                  <span>Continue to Specialization &amp; Tenure</span>
                  <i class="fa-solid fa-arrow-right"></i>
                </button>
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
              '28_days' => ['id' => '28_days', 'name' => '28 Days — Fast-Track Bootcamp', 'display_name' => '28 Days', 'badge' => 'Fast-Track Immersion Bootcamp', 'sub' => '1 Live Practical Mini-Project', 'btn_text' => 'Start 28-Day Assessment Now', 'base_fee' => 2500.00, 'offline_fee' => 2500.00, 'online_fee' => 1500.00],
              '45_days' => ['id' => '45_days', 'name' => '45 Days — Industrial Training (Popular)', 'display_name' => '45 Days', 'badge' => 'Industrial Training & Major Project', 'sub' => 'College Major Project & ISO Certificate', 'btn_text' => 'Start 45-Day Assessment Now', 'base_fee' => 4500.00, 'offline_fee' => 4500.00, 'online_fee' => 3500.00],
              '3_months' => ['id' => '3_months', 'name' => '3 Months — Core Specialization', 'display_name' => '3 Months', 'badge' => 'Core Specialization & 2 Capstones', 'sub' => '2 Live Industry Capstones & Mentorship', 'btn_text' => 'Start 3-Month Assessment Now', 'base_fee' => 12500.00, 'offline_fee' => 12500.00, 'online_fee' => 9500.00],
              '6_months' => ['id' => '6_months', 'name' => '6 Months — Professional Diploma', 'display_name' => '6 Months', 'badge' => 'Professional Diploma & Full Internship', 'sub' => '100% Placement Support & Stipend Track', 'btn_text' => 'Start 6-Month Assessment Now', 'base_fee' => 20500.00, 'offline_fee' => 20500.00, 'online_fee' => 15500.00],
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
                            data-offline="{{ $tItem['offline_fee'] ?? 4500 }}"
                            data-online="{{ $tItem['online_fee'] ?? 3500 }}"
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
                  <span class="text-[#ff5532]">Offline ₹4,500</span> &bull; <span class="text-emerald-700">Online ₹3,500</span>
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
                  <span class="text-[11px] font-bold text-[#ff5532] bg-orange-100/90 px-1.5 py-0.5 rounded" id="modeFeeOnline">₹3,500</span>
                  <span class="mode-check font-black text-xs">✓</span>
                </button>

                {{-- Offline Button --}}
                <button type="button" id="modeBtnOffline" onclick="selectScholarModeDirect('offline')" class="mode-card-item rounded-2xl py-3.5 px-3 sm:px-4 font-extrabold text-xs sm:text-sm flex items-center justify-center gap-1.5 sm:gap-2 shadow-2xs transition">
                  <i class="fa-solid fa-users text-base sm:text-lg"></i>
                  <span>Offline</span>
                  <span class="text-[11px] font-bold text-gray-600 bg-gray-100 px-1.5 py-0.5 rounded" id="modeFeeOffline">₹4,500</span>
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
      <div id="scholarStage3" class="scholar-stage -m-4 sm:-m-8 lg:-m-10">
        <div class="cbt-exam-card bg-white rounded-2xl sm:rounded-3xl overflow-hidden flex flex-col border border-gray-200 shadow-sm">

          {{-- 1. TOP BAR HEADER --}}
          <div class="px-3.5 sm:px-8 py-2.5 sm:py-4 border-b border-gray-100 flex items-center justify-between gap-2 bg-white flex-wrap">
            {{-- Left: Section Title & Info Icon --}}
            <div class="flex items-center gap-1.5 sm:gap-2.5 min-w-0 max-w-[50%] sm:max-w-none">
              <h2 id="cbtSectionTitle" class="text-xs sm:text-base md:text-lg font-bold text-gray-900 tracking-tight truncate">
                Technical Assessment Core
              </h2>
              <button type="button" onclick="openSectionInfoModal()" class="w-5 h-5 rounded-full border border-gray-300 text-gray-400 hover:text-gray-700 hover:border-gray-500 flex items-center justify-center text-[10px] sm:text-[11px] font-serif italic transition shrink-0 cursor-pointer" title="Section Blueprint & Details">
                i
              </button>
            </div>

            {{-- Center: Capsule Timer with Eye Toggle (Matches screenshot [ 30:00 👁️ ]) --}}
            <div class="flex items-center justify-center order-3 sm:order-2 w-full sm:w-auto mt-1 sm:mt-0">
              <div id="cbtTimerCapsule" class="inline-flex items-center gap-2 px-3 py-1 sm:px-3.5 sm:py-1.5 rounded-full bg-gray-100/90 border border-gray-200/80 text-xs sm:text-sm font-mono font-bold text-gray-800 shadow-2xs">
                <span id="testTimerDisplay">30:00</span>
                <button type="button" onclick="toggleTimerVisibility()" id="btnToggleTimerEye" class="text-gray-400 hover:text-gray-700 transition cursor-pointer text-xs" title="Toggle timer visibility">
                  <i class="fa-regular fa-eye" id="timerEyeIcon"></i>
                </button>
              </div>
            </div>

            {{-- Right: 5 Utility Action Icons (Matches screenshot top-right utility row) --}}
            <div class="flex items-center gap-1 sm:gap-2 text-gray-500 order-2 sm:order-3">
              {{-- Calculator --}}
              <button type="button" onclick="openCalculatorModal()" class="w-7 h-7 sm:w-8 sm:h-8 rounded-lg hover:bg-gray-100 flex items-center justify-center text-xs sm:text-sm transition text-gray-600 hover:text-gray-900 cursor-pointer" title="On-screen Standard Calculator">
                <i class="fa-solid fa-calculator"></i>
              </button>

              {{-- Formulas / Syllabus Reference --}}
              <button type="button" onclick="openFormulaModal()" class="w-7 h-7 sm:w-8 sm:h-8 rounded-lg hover:bg-gray-100 flex items-center justify-center text-xs sm:text-sm transition text-gray-600 hover:text-gray-900 cursor-pointer" title="Reference Sheet & Formulas">
                <i class="fa-solid fa-chart-simple"></i>
              </button>

              {{-- Scratchpad --}}
              <button type="button" onclick="openScratchpadModal()" class="w-7 h-7 sm:w-8 sm:h-8 rounded-lg hover:bg-gray-100 flex items-center justify-center text-xs sm:text-sm transition text-gray-600 hover:text-gray-900 cursor-pointer" title="Scratchpad Notes">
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
                <div class="mb-5">
                  <h3 class="text-base sm:text-lg font-bold text-gray-900 tracking-tight mb-1" id="cbtPassageHeading">
                    Passage
                  </h3>
                  <p class="text-xs text-gray-400 italic font-normal">
                    Read the questions below and choose the correct answer
                  </p>
                </div>

                {{-- Question Statement Body --}}
                <div class="text-sm sm:text-[15px] text-gray-800 leading-relaxed font-normal mb-5 space-y-3" id="testQuestionText">
                  Loading assessment question...
                </div>

                {{-- Dynamic Conceptual Hint (Revealed when Show hint toggle is ON) --}}
                <div id="cbtHintBox" class="p-3.5 rounded-xl bg-amber-50/80 border border-amber-200/80 text-xs text-amber-900 hidden transition-all mb-4">
                  <div class="font-bold flex items-center gap-1.5 text-amber-800 mb-1">
                    <i class="fa-solid fa-lightbulb text-amber-500"></i>
                    <span>Hint &amp; Conceptual Blueprint</span>
                  </div>
                  <div id="cbtHintText" class="text-amber-800 leading-relaxed font-medium">
                    Analyze the intersection and total employee probabilities using union formula.
                  </div>
                </div>
              </div>

              {{-- Left Footer Metadata Pill --}}
              <div class="pt-6 mt-6 border-t border-gray-100 flex items-center justify-between text-xs text-gray-400 flex-wrap gap-2">
                <div class="flex items-center gap-2">
                  <span id="activeWindowBadge" class="px-2.5 py-0.5 rounded-full text-[10.5px] font-bold uppercase tracking-wider bg-orange-50 text-[#ff5532] border border-orange-200">
                    Technical Core Assessment
                  </span>
                  <span id="testTrackBadge" class="text-[11px] font-bold text-gray-500">
                    Technical Domain
                  </span>
                </div>
                <span class="text-[11px] font-medium text-gray-400" id="testQuestionMarkValue">
                  +1 Mark &bull; No negative marking
                </span>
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
                <div class="flex items-center justify-between gap-2 pb-4 mb-5 border-b border-gray-100 text-xs flex-wrap">
                  {{-- Toggle: Show correct answer --}}
                  <label class="inline-flex items-center gap-2 cursor-pointer select-none">
                    <input type="checkbox" id="cbtToggleHint" onchange="toggleHintDisplay(this.checked)" class="sr-only peer">
                    <div class="relative w-8 h-4.5 bg-gray-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-3.5 after:w-3.5 after:transition-all peer-checked:bg-[#ff5532]"></div>
                    <span class="text-xs font-medium text-gray-600">Show correct answer</span>
                  </label>

                  <div class="flex items-center gap-3">
                    {{-- Mark for review --}}
                    <button type="button" id="btnMarkForReview" onclick="toggleFlagCurrentQuestion()" class="inline-flex items-center gap-1.5 text-xs font-medium text-gray-600 hover:text-purple-700 transition cursor-pointer">
                      <i class="fa-regular fa-bookmark text-red-500" id="markReviewIcon"></i>
                      <span id="btnFlagLabel">Mark for review</span>
                    </button>

                    {{-- Enable cross-out --}}
                    <button type="button" id="btnCrossOutToggle" onclick="toggleCrossOutMode()" class="inline-flex items-center gap-1.5 text-xs font-medium text-gray-600 hover:text-orange-600 transition cursor-pointer" title="Strike through options to eliminate wrong choices">
                      <i class="fa-solid fa-ban text-amber-500" id="crossOutIcon"></i>
                      <span id="crossOutLabel">Enable cross-out</span>
                    </button>
                  </div>
                </div>

                {{-- Heading: Select the right option --}}
                <h4 class="text-sm sm:text-base font-bold text-gray-900 mb-4 tracking-tight">
                  Select the right option
                </h4>

                {{-- Option Cards Container --}}
                <div id="testOptionsList" class="space-y-3">
                  <!-- Dynamically populated options cards with orange ring radio -->
                </div>
              </div>

              {{-- Section & Clear Shortcuts --}}
              <div class="pt-4 mt-4 flex items-center justify-between text-xs">
                <div class="text-xs text-gray-500 font-medium">
                  <i class="fa-solid fa-code text-[#ff5532] mr-1"></i> 100% Technical Core Assessment
                </div>
                <button type="button" onclick="clearCurrentAnswer()" class="text-xs text-gray-400 hover:text-red-500 transition font-medium flex items-center gap-1 cursor-pointer">
                  <i class="fa-solid fa-eraser"></i>
                  <span>Clear choice</span>
                </button>
              </div>
            </div>
          </div>

          {{-- 3. BOTTOM BAR FOOTER --}}
          <div class="px-3.5 sm:px-8 py-2.5 sm:py-3.5 border-t border-gray-200/80 flex items-center justify-between gap-2 bg-white relative flex-wrap sticky bottom-0 z-30 shadow-xs">
            {{-- Left: Help Button --}}
            <button type="button" onclick="openHelpModal()" class="w-8 h-8 rounded-full border border-gray-300 text-gray-600 hover:text-gray-900 hover:bg-gray-100 flex items-center justify-center text-xs font-bold transition cursor-pointer" title="Test Instructions & Shortcuts">
              <i class="fa-regular fa-circle-question text-sm"></i>
            </button>

            {{-- Center: Question X of 30 ▾ Dropdown Navigator Capsule --}}
            <div class="relative">
              <button type="button" onclick="toggleQuestionJumpDropdown()" id="btnQuestionJumpNav" class="inline-flex items-center gap-1.5 sm:gap-2 px-3 sm:px-4 py-1.5 sm:py-2 rounded-xl bg-gray-100 hover:bg-gray-200 border border-gray-200 text-xs font-bold text-gray-800 transition cursor-pointer shadow-2xs">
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
            <div class="flex items-center gap-2">
              <button type="button" id="testBtnPrev" onclick="navTestQuestion(-1)" class="px-4 sm:px-6 py-1.5 sm:py-2 rounded-xl border border-gray-300 bg-white hover:bg-gray-50 text-gray-700 font-bold text-xs sm:text-sm transition disabled:opacity-40 disabled:cursor-not-allowed cursor-pointer">
                Back
              </button>
              <button type="button" id="testBtnNext" onclick="navTestQuestion(1)" class="px-5 sm:px-7 py-1.5 sm:py-2 rounded-xl bg-[#18181b] hover:bg-black text-white font-extrabold text-xs sm:text-sm shadow-sm transition flex items-center gap-1.5 sm:gap-2 cursor-pointer">
                <span id="cbtBtnNextText">Next</span>
              </button>
            </div>
          </div>
        </div>
      </div>

      {{-- AUTOMATED INTERSTITIAL TRANSITION MODAL (WINDOW 1 -> WINDOW 2) --}}
      <div id="sectionTransitionModal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-gray-950/75 backdrop-blur-sm hidden" style="z-index: 99999;">
        <div class="bg-white rounded-3xl max-w-md w-full shadow-2xl border border-orange-100 p-6 sm:p-7 text-center transform transition-all animate-scaleIn relative overflow-hidden">
          <div class="w-16 h-16 rounded-2xl bg-emerald-100 text-emerald-600 flex items-center justify-center text-3xl mx-auto mb-4 shadow-lg shadow-emerald-500/20">
            <i class="fa-solid fa-circle-check"></i>
          </div>
          <h3 class="text-xl sm:text-2xl font-black text-gray-900 mb-1">
            Section 1 Complete!
          </h3>
          <p class="text-xs text-gray-500 font-semibold mb-4">
            General Aptitude &amp; Logical Reasoning assessment recorded.
          </p>

          <div class="p-4 rounded-2xl bg-indigo-50 border border-indigo-100 mb-5 text-left">
            <div class="text-[11px] font-extrabold uppercase text-indigo-700 tracking-wider mb-1 flex items-center gap-1.5">
              <i class="fa-solid fa-code"></i> Next: Window 2 Technical Domain
            </div>
            <div class="text-xs font-bold text-gray-800" id="transModalTrackName">
              Full-Stack Web Development Core (20 Questions)
            </div>
            <div class="text-[11px] text-gray-500 mt-0.5">
              Course-specific questions tailored to your chosen specialization.
            </div>
          </div>

          <div class="mb-4">
            <div class="w-full bg-gray-100 h-2 rounded-full overflow-hidden mb-2">
              <div id="transitionCountdownBar" class="h-full bg-gradient-to-r from-[#ff5532] to-indigo-600 transition-all duration-1000" style="width: 100%;"></div>
            </div>
            <span class="text-xs font-black text-[#ff5532]" id="transitionCountdownText">Loading Technical Window in 3s...</span>
          </div>

          <button type="button" onclick="startTechnicalWindowNow()" class="w-full py-3.5 rounded-xl bg-gradient-to-r from-indigo-600 to-purple-600 hover:from-indigo-700 hover:to-purple-700 text-white font-extrabold text-xs sm:text-sm shadow-md transition flex items-center justify-center gap-2 cursor-pointer">
            <span>Start Window 2: Technical Test Now</span>
            <i class="fa-solid fa-arrow-right"></i>
          </button>
        </div>
      </div>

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

          {{-- 2. VERIFIED MERIT STATUS (No Raw Marks Displayed - Honor & Merit Certification Tier) --}}
          <div class="grid grid-cols-1 sm:grid-cols-3 gap-3.5 sm:gap-4 mb-6">
            {{-- Card 1: Assessment Status --}}
            <div class="bg-white rounded-2xl p-4 sm:p-5 border border-emerald-100 shadow-2xs flex items-center gap-3.5">
              <div class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-xl shrink-0 border border-emerald-200">
                <i class="fa-solid fa-circle-check"></i>
              </div>
              <div class="min-w-0">
                <div class="text-xs font-bold text-gray-500">Assessment Status</div>
                <div class="text-lg sm:text-xl font-black text-gray-950 mt-0.5">
                  Qualified &amp; Verified
                </div>
                <div class="text-[11px] font-semibold text-emerald-600">Official Merit Approved</div>
              </div>
            </div>

            {{-- Card 2: Scholarship Grant Tier --}}
            <div class="bg-white rounded-2xl p-4 sm:p-5 border border-orange-100 shadow-2xs flex items-center gap-3.5">
              <div class="w-12 h-12 rounded-xl bg-orange-50 text-[#ff5532] flex items-center justify-center text-xl shrink-0 border border-orange-200">
                <i class="fa-solid fa-award"></i>
              </div>
              <div class="min-w-0">
                <div class="text-xs font-bold text-gray-500">Scholarship Grant</div>
                <div class="text-lg sm:text-xl font-black text-[#ff5532] mt-0.5" id="resGrantTierDisplay">
                  30% Tuition Waiver
                </div>
                <div class="text-[11px] font-semibold text-orange-600">Maximum Merit Tier Grant</div>
              </div>
            </div>

            {{-- Card 3: One-Time Attempt Security --}}
            <div class="bg-white rounded-2xl p-4 sm:p-5 border border-blue-100 shadow-2xs flex items-center gap-3.5">
              <div class="w-12 h-12 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center text-xl shrink-0 border border-blue-200">
                <i class="fa-solid fa-shield-halved"></i>
              </div>
              <div class="min-w-0">
                <div class="text-xs font-bold text-gray-500">Integrity &amp; Security</div>
                <div class="text-lg sm:text-xl font-black text-gray-950 mt-0.5">
                  1-Time Exam Locked
                </div>
                <div class="text-[11px] font-semibold text-blue-600">Single Verified Attempt</div>
              </div>
            </div>

            {{-- Hidden compatibility containers for legacy JS bindings --}}
            <div class="hidden" aria-hidden="true">
              <span id="resScoreRatio">Qualified</span>
              <span id="resPercentageSub">30%</span>
              <span id="resAptitudeScore">Passed</span>
              <span id="resTechnicalScore">Verified</span>
            </div>
          </div>

          {{-- 3. VERIFIED SCHOLARSHIP TIER & REWARD COUPON TICKET (EXACT MATCH TO REFERENCE DESIGN) --}}
          <div class="rounded-2xl sm:rounded-3xl bg-white border border-orange-200 p-4 sm:p-7 mb-7 shadow-xs">
            <div class="flex items-center justify-between flex-wrap gap-2.5 mb-5">
              {{-- Left Pill: Verified Scholarship Tier --}}
              <div class="inline-flex items-center gap-1.5 px-3.5 py-1 rounded-full bg-gradient-to-r from-[#ff6b4a] to-[#ff5532] text-white text-xs font-extrabold shadow-2xs">
                <i class="fa-solid fa-star text-[11px]"></i>
                <span>Verified Scholarship Tier</span>
              </div>

              {{-- Middle Pill: Discount Awarded --}}
              <div class="inline-flex items-center gap-1.5 px-3.5 py-1 rounded-full bg-[#e8f7ee] border border-[#a7e8be] text-[#16813d] text-xs font-extrabold shadow-2xs" id="resBadgeTier">
                <i class="fa-solid fa-circle-check text-[#16813d]"></i>
                <span>30% Scholarship Awarded!</span>
              </div>

              {{-- Right Pill: 1-Time Use Only --}}
              <div class="inline-flex items-center gap-1.5 px-3.5 py-1 rounded-full bg-[#e8f7ee] border border-[#a7e8be] text-[#16813d] text-xs font-bold" id="resCouponStatusBadge">
                <i class="fa-solid fa-circle-check text-[#16813d]"></i>
                <span>Strictly 1-Time Use Only</span>
              </div>
            </div>

            {{-- Centered Responsive Reward Coupon Ticket Card --}}
            <div class="flex justify-center w-full my-3 overflow-x-auto pb-2">
              @include('partials.scholarship-reward-coupon-card', ['cardId' => 'rewardCouponTicketVisible', 'isForPdf' => false])
            </div>

            <!-- Action Controls Beneath Coupon -->
            <div class="mt-4 pt-4 border-t border-orange-100 flex items-center justify-between flex-wrap gap-3">
              <div class="flex items-center gap-2.5 flex-wrap">
                <button type="button" onclick="downloadRewardCouponPDF()" class="coupon-pdf-download-btn px-5 py-2.5 rounded-xl bg-gradient-to-r from-[#ff4726] to-[#ea580c] hover:from-[#e63e1e] hover:to-[#c2410c] text-white font-extrabold text-xs sm:text-sm flex items-center gap-2 shadow-md shadow-orange-500/20 transition hover:scale-[1.02] active:scale-95 cursor-pointer">
                  <i class="fa-solid fa-file-pdf text-sm"></i>
                  <span>Download Coupon (PDF)</span>
                </button>
                <button type="button" onclick="copyScholarCoupon()" id="copyResCouponBtn" class="px-4 py-2.5 rounded-xl border border-orange-300 bg-white text-[#ff5532] hover:bg-orange-50 font-bold text-xs sm:text-sm transition flex items-center justify-center gap-2 cursor-pointer shadow-2xs">
                  <i class="fa-regular fa-copy copy-coupon-btn-icon" id="copyResIcon"></i>
                  <span class="copy-coupon-btn-text" id="copyResText">Copy Code</span>
                </button>
                <button type="button" onclick="openRewardCouponPopup()" class="px-4 py-2.5 rounded-xl bg-orange-50 hover:bg-orange-100 text-orange-800 font-bold text-xs sm:text-sm transition flex items-center gap-1.5 cursor-pointer">
                  <i class="fa-solid fa-expand text-xs"></i>
                  <span>View Fullscreen</span>
                </button>
              </div>

              <div class="text-xs text-gray-500 font-medium flex items-center gap-2 flex-wrap">
                <span class="font-bold text-gray-700">Security ID:</span>
                <span id="resCouponUniqueIdDisplay" class="font-mono text-gray-800 font-bold bg-gray-50 px-2 py-0.5 rounded border border-gray-200 text-[11px]">
                  NET-SCH-84K2-9P21
                </span>
                <span class="text-[#00a859] font-bold flex items-center gap-1 text-[11px]">
                  <i class="fa-solid fa-circle-check text-[#00a859]"></i> Single-Redemption Locked
                </span>
              </div>
            </div>

            {{-- Hidden legacy container for seamless script bindings --}}
            <span id="resCouponDisplay" class="hidden">NT-IDT-84920</span>
          </div>

          {{-- 4. OFFICIAL SCHOLARSHIP AWARD LETTER PDF DOWNLOAD CENTER --}}
          <div class="mb-7 bg-gradient-to-br from-white via-orange-50/40 to-amber-50/50 rounded-3xl p-5 sm:p-7 border-2 border-orange-200/90 shadow-md">
            <div class="flex flex-col md:flex-row items-center justify-between gap-6">
              <div class="space-y-2 text-center md:text-left">
                <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-black uppercase tracking-wider">
                  <i class="fa-solid fa-file-shield text-emerald-600"></i>
                  <span>ISO 9001:2015 Verified Grant Document</span>
                </div>
                <h3 class="text-xl sm:text-2xl font-black text-gray-950 tracking-tight">
                  Official Scholarship Award Letter (PDF)
                </h3>
                <p class="text-xs sm:text-sm text-gray-600 font-medium max-w-xl">
                  Contains your verified candidate profile, cryptographic Grant Reference No., single-redemption 30% scholarship coupon code, fee concession schedule, and director's signature.
                </p>
                <div class="flex items-center justify-center md:justify-start gap-3 pt-1 text-[11px] text-gray-500 font-semibold flex-wrap">
                  <span class="flex items-center gap-1 text-emerald-700">
                    <i class="fa-solid fa-circle-check text-emerald-600"></i> Authenticated Grant Ref
                  </span>
                  <span class="text-gray-300">•</span>
                  <span class="flex items-center gap-1 text-orange-700">
                    <i class="fa-solid fa-shield-halved text-[#ff5532]"></i> Single-Use Locked
                  </span>
                  <span class="text-gray-300">•</span>
                  <span class="flex items-center gap-1 text-indigo-700">
                    <i class="fa-solid fa-building-columns text-indigo-600"></i> Valid for 30 Days
                  </span>
                </div>
              </div>

              <div class="shrink-0 w-full md:w-auto text-center space-y-2">
                <button type="button" id="manualPdfDownloadBtn" onclick="downloadScholarshipCertificatePDF()" class="w-full md:w-auto px-7 py-4 rounded-2xl bg-gradient-to-r from-[#ff5532] to-[#ea580c] hover:from-[#e64522] hover:to-[#c2410c] text-white font-black text-sm sm:text-base flex items-center justify-center gap-3 shadow-lg shadow-orange-500/30 transition hover:scale-[1.02] active:scale-95 cursor-pointer">
                  <i class="fa-solid fa-file-pdf text-xl text-white"></i>
                  <span>Download Official Award Letter (PDF) &rarr;</span>
                </button>
                <div class="text-[11px] text-gray-500 font-medium">
                  Auto-download initiates shortly &bull; Print-ready A4 vector PDF
                </div>
              </div>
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
                    Visit our state-of-the-art software lab in person. Present your Award Letter to complete classroom enrollment.
                  </p>
                </div>
                <div class="mt-4 pt-3 border-t border-gray-200 text-xs text-gray-700 font-semibold space-y-1">
                  <div class="text-[11px] text-gray-500">Near ITI, Dari, Dharamshala, HP 176057</div>
                  <div class="text-[11px] text-emerald-700 font-bold">Mon - Sat &bull; 9:30 AM to 6:30 PM</div>
                </div>
              </div>

            </div>

            {{-- ITEMIZED SCHOLARSHIP TUITION CONCESSION SUMMARY --}}
            <div class="p-4 sm:p-5 rounded-2xl bg-[#fff7f2] border border-[#ffdfd5]">
              <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
                <div class="space-y-1">
                  <div class="text-xs font-bold text-gray-500 uppercase tracking-wider">Selected Specialization &amp; Format:</div>
                  <div class="text-sm sm:text-base font-black text-gray-950" id="reachSummaryTrack">
                    Full-Stack Web Development &bull; 45 Days Major Track
                  </div>
                  <div class="text-xs text-gray-600 font-semibold flex items-center gap-2">
                    <span id="reachSummaryTenureMode">45 Days &bull; Classroom Dharamshala Campus</span>
                  </div>
                </div>

                <div class="w-full sm:w-auto pt-3 sm:pt-0 border-t sm:border-t-0 border-orange-200/70 sm:pl-6 sm:border-l sm:border-gray-200 text-left sm:text-right space-y-1">
                  <div class="text-xs text-gray-500 font-medium flex items-center justify-between sm:justify-end gap-3">
                    <span>Standard Program Fee:</span>
                    <span id="reachSummaryStandardFee" class="text-gray-700 font-bold">₹4,500</span>
                  </div>
                  <div class="text-xs text-[#00a859] font-bold flex items-center justify-between sm:justify-end gap-3">
                    <span>30% Scholarship Grant:</span>
                    <span id="reachSummaryDiscountAmount" class="text-[#00a859] font-black">&minus; ₹1,350</span>
                  </div>
                  <div class="pt-1.5 border-t border-orange-200 flex items-center justify-between sm:justify-end gap-3">
                    <span class="text-xs font-extrabold text-gray-800">Net Payable at Admission:</span>
                    <span id="reachSummaryNetPayable" class="text-2xl sm:text-3xl font-black text-[#ff5532]">₹3,150</span>
                  </div>
                </div>
              </div>
            </div>

          </div>

          {{-- 6. BOTTOM ACTION BUTTONS: COURSES & NETCODER MAIN WEBSITE --}}
          <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 pt-1 mb-8">
            <a href="{{ url('/courses') }}" class="py-3.5 px-5 rounded-2xl bg-white border border-gray-200 hover:border-[#ff5532] text-gray-800 hover:text-[#ff5532] font-black text-xs sm:text-sm transition flex items-center justify-center gap-2 shadow-2xs">
              <i class="fa-solid fa-graduation-cap text-[#ff5532] text-base"></i>
              <span>Explore All Courses</span>
            </a>
            <a href="{{ url('/') }}" class="py-3.5 px-5 rounded-2xl bg-white border border-gray-200 hover:border-gray-400 text-gray-700 hover:text-gray-950 font-black text-xs sm:text-sm transition flex items-center justify-center gap-2 shadow-2xs">
              <i class="fa-solid fa-house text-gray-500 text-sm"></i>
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
                <td id="pdfTableBaseFee" style="padding: 9px 14px; color: #0f172a; font-weight: 700; text-align: right;">₹4,500</td>
              </tr>
              <tr style="border-bottom: 1px solid #e2e8f0; color: #059669;">
                <td style="padding: 9px 14px; font-weight: 700;">Scholarship Tuition Waiver (<span id="pdfTableDiscountPct">30%</span> Discount)</td>
                <td id="pdfTableDiscountAmount" style="padding: 9px 14px; font-weight: 800; text-align: right;">&minus; ₹1,350</td>
              </tr>
              <tr style="background: #fef2f2; font-size: 13px; font-weight: 800; color: #991b1b;">
                <td style="padding: 10px 14px;">Net Discounted Tuition Payable</td>
                <td id="pdfTableFinalFee" style="padding: 10px 14px; color: #ea580c; font-size: 16px; font-weight: 900; text-align: right;">₹3,150</td>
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
      alert("One-Time Attempt Policy:\n\nTo ensure academic integrity and merit fairness, each student is allowed only one official scholarship test attempt.\n\nYour awarded scholarship discount is active and ready for immediate enrollment via the Pay Now button.");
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
        if (lbl3) { lbl3.classList.add('active'); lbl3.innerHTML = 'Awarded &amp; Pay<span class="hidden sm:inline"> (₹1)</span>'; }
      }
    }

    // ---------- Step 1 Validation & Immediate One-Time Test Verification ----------
    async function validateStep1AndProceed() {
      const name = document.getElementById('stuFullName')?.value.trim();
      const phone = document.getElementById('stuPhone')?.value.trim();
      const email = document.getElementById('stuEmail')?.value.trim();
      const college = document.getElementById('stuCollege')?.value.trim() || '';
      const city = document.getElementById('stuCity')?.value.trim() || 'Dharamshala, HP';
      const education = document.getElementById('stuEducation')?.value.trim() || 'B.Tech / BCA';
      const errEl = document.getElementById('step1Error');

      if (!name) {
        showStep1Error('Please enter your full name.');
        return;
      }
      const cleanPhone = phone.replace(/[^0-9]/g, '');
      if (!phone || cleanPhone.length < 10) {
        showStep1Error('Please enter a valid 10-digit mobile number.');
        return;
      }
      if (!email || !email.includes('@') || !email.includes('.')) {
        showStep1Error('Please enter a valid email address.');
        return;
      }

      if (errEl) errEl.classList.add('hidden');

      // Dynamically update header profile pill to match candidate name
      if (name) {
        const firstName = name.split(' ')[0] || 'Candidate';
        const avatarEl = document.getElementById('headerUserAvatar');
        const nameEl = document.getElementById('headerUserName');
        if (nameEl) nameEl.textContent = firstName;
        if (avatarEl) avatarEl.textContent = firstName.charAt(0).toUpperCase();
      }

      // Enforce One-Time Test Per User: Verify whether this candidate already submitted
      try {
        const checkUrl = '{{ route("api.scholarship.check-user") }}?phone=' + encodeURIComponent(cleanPhone) + '&email=' + encodeURIComponent(email);
        const checkRes = await fetch(checkUrl, { headers: { 'Accept': 'application/json' } });
        const checkData = await checkRes.json();
        if (checkData.has_attempted && checkData.attempt) {
          alert('Notice: You have already completed your one-time scholarship assessment. Loading your verified 30% scholarship grant and award letter.');
          renderCelebrationStage(checkData.attempt);
          return;
        }
      } catch (e) {
        console.warn('Check user attempt notice:', e);
      }

      updateScholarFees();

      // Register candidate lead in database
      try {
        fetch('{{ route("api.scholarship.register-lead") }}', {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''
          },
          body: JSON.stringify({
            name: name,
            phone: phone,
            email: email,
            college: college,
            city: city,
            education_level: education,
            track: selectedTrackName,
            duration: selectedDurationKey,
            mode: selectedCampusMode,
            otp: window.scholarshipVerifiedOtp || '123456',
            otp_verified: true
          })
        }).then(r => r.json()).catch(() => {});
      } catch (e) {}

      goToScholarStep(2);
    }

    function showStep1Error(msg) {
      const errEl = document.getElementById('step1Error');
      if (errEl) {
        errEl.textContent = msg;
        errEl.classList.remove('hidden');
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
      '28_days': { offline: 2500, online: 1500, label: '28 Days' },
      '45_days': { offline: 4500, online: 3500, label: '45 Days' },
      '3_months': { offline: 12500, online: 9500, label: '3 Months' },
      '6_months': { offline: 20500, online: 15500, label: '6 Months' }
    };

    function updateScholarFees() {
      const selectEl = document.getElementById('scholarTenureSelect');
      const opt = selectEl ? selectEl.options[selectEl.selectedIndex] : null;
      const matrix = SCHOLAR_FEE_MATRIX[selectedDurationKey] || SCHOLAR_FEE_MATRIX['45_days'] || { offline: 4500, online: 3500, label: '45 Days' };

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
      const technicalBank = [
        { q: "Which HTML5 semantic tag is most appropriate for marking up the primary navigation bar of a website?", a: "<menu>", b: "<nav>", c: "<header>", d: "<section>", ans: "B", hint: "HTML5 semantic tags provide structure; <nav> is intended specifically for navigational link groups." },
        { q: "In modern CSS Flexbox layout, which property aligns flex items along the cross-axis?", a: "justify-content", b: "align-items", c: "flex-direction", d: "align-content", ans: "B", hint: "justify-content handles main axis, while align-items aligns items on the cross axis." },
        { q: "What is the primary difference between 'let' and 'var' declarations in modern JavaScript (ES6+)?", a: "let is block-scoped, whereas var is function-scoped", b: "var is block-scoped, let is global", c: "let variables can be re-declared in the same scope", d: "var cannot be hoisted", ans: "A", hint: "let and const respect block boundaries ({ ... }), avoiding accidental global leaks." },
        { q: "In JavaScript, what does the expression 'typeof NaN' evaluate to?", a: "'nan'", b: "'undefined'", c: "'number'", d: "'object'", ans: "C", hint: "In IEEE 754 floating point standard and JavaScript specification, NaN is classified as numeric." },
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
        { q: "In Node.js, which built-in module provides APIs for interacting with the host filesystem?", a: "path", b: "fs", c: "http", d: "stream", ans: "B", hint: "The 'fs' (or 'fs/promises') module handles file reading, writing, and directory operations." },
        { q: "Which Git command stages all new and modified files in the working directory?", a: "git push --all", b: "git commit -m '.'", c: "git add .", d: "git stage --commit", ans: "C", hint: "git add . indexes modified and newly created tracked files in the current tree." },
        { q: "What does the CSS rule 'box-sizing: border-box' specify for element sizing?", a: "Adds a 2px orange outline around the element", b: "Includes padding and border within the declared width and height", c: "Scales the element to 100vw", d: "Prevents vertical margin collapse", ans: "B", hint: "border-box ensures padding does not expand calculated container dimensions." },
        { q: "In modern JavaScript, which syntax provides asynchronous code execution with synchronous readability?", a: "setTimeout / setInterval", b: "async / await", c: "XMLHttpRequest callbacks", d: "Promise.race()", ans: "B", hint: "async/await wraps Promises cleanly without nesting pyramid callbacks." },
        { q: "Which database indexing structure is typically used for primary keys to provide O(log n) searches?", a: "Full-Text Index", b: "B-Tree Index", c: "Spatial R-Tree Index", d: "Bit-Map Index", ans: "B", hint: "Balanced B-Trees keep keys sorted with logarithmic search, insert, and delete complexity." },
        { q: "What is the primary SEO and performance advantage of Server-Side Rendering (SSR)?", a: "Faster initial page render and pre-rendered HTML for search engine crawlers", b: "Completely eliminates client-side JavaScript", c: "Removes server database queries", d: "Encrypts HTML DOM elements", ans: "A", hint: "SSR serves complete HTML ready for indexing and immediate First Contentful Paint." },
        { q: "Which mechanism directly protects web applications against Cross-Site Request Forgery (CSRF)?", a: "HTTPS / TLS certificate encryption", b: "Synchronizer Anti-CSRF tokens validated with user session", c: "Parameterized SQL queries", d: "Gzip content compression", ans: "B", hint: "Unique unpredictable session tokens verify requests genuinely originated from the authenticated UI." },
        { q: "What is the core purpose of Docker containerization in software engineering?", a: "Generating vector design assets", b: "Packaging applications and dependencies into isolated, reproducible runtime environments", c: "Converting CSS into WebAssembly", d: "Replacing SQL databases with flat text files", ans: "B", hint: "Docker provides lightweight container isolation across dev, staging, and production." },
        { q: "In Python, which built-in data type represents an immutable ordered sequence of elements?", a: "list", b: "tuple", c: "set", d: "dict", ans: "B", hint: "Tuples are immutable sequences created with parentheses, unlike mutable lists." },
        { q: "What is the function of the 'robots.txt' file located in a website root directory?", a: "Defines backend database schema", b: "Gives directives to search engine web crawlers regarding accessible URLs", c: "Stores user authentication cookies", d: "Configures reverse proxy caching", ans: "B", hint: "robots.txt tells search bot user-agents which paths can or cannot be crawled." },
        { q: "In web application performance, what does TTL stand for in caching systems like Redis or CDNs?", a: "Total Transmission Limit", b: "Time To Live", c: "Throughput Tracking Level", d: "Transaction Task Log", ans: "B", hint: "TTL determines the expiration duration before cached data is refreshed." },
        { q: "Which CSS layout specification is best suited for two-dimensional grid layouts with rows and columns?", a: "CSS Grid", b: "Flexbox", c: "Inline-Block", d: "Position Relative", ans: "A", hint: "CSS Grid is inherently two-dimensional (columns and rows), while Flexbox is one-dimensional." },
        { q: "In relational database design, what is First Normal Form (1NF) requirement?", a: "Every non-key attribute is dependent on the primary key", b: "All column values must be atomic with no repeating groups", c: "Foreign keys must have cascade delete", d: "Tables must have fewer than 10 columns", ans: "B", hint: "1NF mandates single atomic values per cell and no duplicate or composite column sets." },
        { q: "What is the primary function of a reverse proxy like NGINX or Traefik?", a: "Generating client SSL certs dynamically", b: "Routing incoming client traffic, SSL termination, and load balancing across upstream servers", c: "Compiling TypeScript to JavaScript", d: "Managing browser local storage", ans: "B", hint: "Reverse proxies intercept public requests and efficiently distribute load to app servers." },
        { q: "In Git version control, which command creates a new branch and immediately switches your workspace to it?", a: "git branch -new", b: "git checkout -b <name>", c: "git switch --create-only", d: "git merge --branch", ans: "B", hint: "git checkout -b combines creating and switching to the new branch in a single command." },
        { q: "In database systems, what does the ACID acronym stand for regarding transactions?", a: "Accuracy, Consistency, Integrity, Durability", b: "Atomicity, Consistency, Isolation, Durability", c: "Authorization, Control, Isolation, Distribution", d: "Asynchronous, Concurrent, Indexed, Distributed", ans: "B", hint: "Atomicity ensures all-or-nothing execution, Consistency enforces constraints, Isolation separates concurrent ops, and Durability guarantees persistence." },
        { q: "Which asynchronous JavaScript method executes multiple Promises in parallel and resolves when all have fulfilled?", a: "Promise.all()", b: "Promise.race()", c: "Promise.any()", d: "Promise.pipe()", ans: "A", hint: "Promise.all takes an array of Promises and returns a single Promise resolving to an array of results." },
        { q: "In modern web performance optimization, what does lazy-loading images primarily accomplish?", a: "Compresses images from PNG to WebP format", b: "Defers offscreen image network downloads until the user scrolls near them", c: "Prevents users from right-clicking to save images", d: "Increases screen DPI resolution", ans: "B", hint: "loading='lazy' avoids loading images outside the initial viewport, slashing Initial Page Load payload." },
        { q: "What is the primary role of a JWT (JSON Web Token) refresh token?", a: "Encrypting the database connection string", b: "Obtaining a new short-lived access token without requiring re-authentication", c: "Deleting user sessions after 5 seconds", d: "Signing SSL handshake certificates", ans: "B", hint: "Refresh tokens are stored securely to grant new access tokens when the original access token expires." },
        { q: "In SQL, which index type is designed specifically to prevent duplicate values in a column?", a: "COMPOSITE INDEX", b: "UNIQUE INDEX", c: "FULLTEXT INDEX", d: "SPATIAL INDEX", ans: "B", hint: "A UNIQUE index strictly enforces data integrity by rejecting duplicate entries." },
        { q: "In Tailwind CSS, which prefix class applies styles exclusively on screens of width 768px and wider?", a: "mobile:", b: "md:", c: "lg:", d: "desktop:", ans: "B", hint: "md: targets screens at the 768px medium breakpoint and above." }
      ];

      const shuffled = shuffleArray(technicalBank).slice(0, 30);
      return shuffled.map((item, idx) => ({
        id: 9000 + idx + 1,
        num: idx + 1,
        section: 1,
        section_name: 'Technical Domain',
        category: 'Technical Core',
        question: item.q,
        options: { A: item.a, B: item.b, C: item.c, D: item.d },
        correct_option: item.ans,
        hint: item.hint || 'Carefully evaluate standard programming principles and system architecture.',
        difficulty: 'intermediate'
      }));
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
        const url = '{{ route("api.scholarship.questions") }}?track=' + encodeURIComponent(selectedTrackName) + '&course_slug=' + encodeURIComponent(selectedTrackSlug);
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
      const isAptitude = false;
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
      const btnEarlyTrans = document.getElementById('btnTransitionEarly');
      const prevBtn = document.getElementById('testBtnPrev');
      const nextBtnText = document.getElementById('cbtBtnNextText');

      if (secTitle) secTitle.textContent = 'Technical Assessment Core — ' + selectedTrackName;
      if (passHeading) passHeading.textContent = 'Technical Problem Statement';
      if (wBadge) {
        wBadge.textContent = 'Technical Domain Assessment';
        wBadge.className = 'px-2.5 py-0.5 rounded-full text-[10.5px] font-bold uppercase tracking-wider bg-orange-50 text-[#ff5532] border border-orange-200';
      }
      if (btnEarlyTrans) {
        btnEarlyTrans.style.display = 'none';
      }

      if (trkBadge) trkBadge.textContent = selectedTrackName;

      // Helper function to format code backticks inside question/options text
      const formatCodeSnippet = (txt) => {
        if (!txt) return '';
        const escaped = String(txt)
          .replace(/&/g, '&amp;')
          .replace(/</g, '&lt;')
          .replace(/>/g, '&gt;');
        return escaped.replace(/`([^`]+)`/g, '<code class="px-1.5 py-0.5 rounded bg-orange-50 text-[#ff5532] font-mono text-xs sm:text-[13px] border border-orange-200/60 font-bold">$1</code>');
      };

      // Question body text
      if (qText) qText.innerHTML = formatCodeSnippet(q.question);

      // Dynamic Hint & Explanation
      if (hintText) {
        if (q.explanation) {
          hintText.innerHTML = formatCodeSnippet(q.explanation);
        } else if (q.hint) {
          hintText.innerHTML = formatCodeSnippet(q.hint);
        } else if (isAptitude) {
          hintText.textContent = 'Analyze the sample space, separate independent components, and apply basic deduction or union rules.';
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
          nextBtnText.textContent = 'Review & Final Submit →';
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

    // Automated Window 1 -> Window 2 Transition Modal Logic
    function triggerAutomatedTransitionToTechnical() {
      const modal = document.getElementById('sectionTransitionModal');
      const trackNameEl = document.getElementById('transModalTrackName');
      const countdownText = document.getElementById('transitionCountdownText');
      const countdownBar = document.getElementById('transitionCountdownBar');

      if (trackNameEl) trackNameEl.textContent = selectedTrackName + ' Core (20 Questions)';
      if (modal) modal.classList.remove('hidden');

      let timeLeft = 3;
      if (countdownText) countdownText.textContent = 'Loading Technical Window in ' + timeLeft + 's...';
      if (countdownBar) {
        countdownBar.style.width = '100%';
        setTimeout(() => { if (countdownBar) countdownBar.style.width = '0%'; }, 50);
      }

      if (transitionCountdownTimer) clearInterval(transitionCountdownTimer);
      transitionCountdownTimer = setInterval(() => {
        timeLeft--;
        if (timeLeft <= 0) {
          clearInterval(transitionCountdownTimer);
          startTechnicalWindowNow();
        } else {
          if (countdownText) countdownText.textContent = 'Loading Technical Window in ' + timeLeft + 's...';
        }
      }, 1000);
    }

    function triggerManualTransitionToTechnical() {
      if (currentTestIndex < 20) {
        triggerAutomatedTransitionToTechnical();
      } else {
        currentTestIndex = 0;
        renderTestQuestion();
      }
    }

    function startTechnicalWindowNow() {
      if (transitionCountdownTimer) clearInterval(transitionCountdownTimer);
      const modal = document.getElementById('sectionTransitionModal');
      if (modal) modal.classList.add('hidden');

      currentTestIndex = 20;
      currentTestWindow = 2;
      renderTestQuestion();
      window.scrollTo({ top: 120, behavior: 'smooth' });
    }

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
          const menu = document.getElementById('cbtJumpDropdownMenu');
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
        const res = await fetch('{{ route("api.scholarship.submit-assessment") }}', {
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
          const fallbackBase = (selectedCampusMode === 'online' ? 3500 : 4500);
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
        const fallbackBase = (selectedCampusMode === 'online' ? 3500 : 4500);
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
      document.querySelectorAll('.coupon-student-name-val').forEach(el => el.textContent = upperName);
      document.querySelectorAll('.coupon-code-display-val').forEach(el => el.textContent = couponVal);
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
        '28_days': { offline: 2500, online: 1500, label: '28 Days Fast-Track Boot Camp' },
        '45_days': { offline: 4500, online: 3500, label: '45 Days Major Project & Industrial Training' },
        '3_months': { offline: 12500, online: 9500, label: '3 Months Tech Immersion Program' },
        '6_months': { offline: 20500, online: 15500, label: '6 Months Career Placement Diploma' }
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
          let nameFontSize = 34;
          ctx.font = `900 ${nameFontSize}px "Inter", "Poppins", -apple-system, BlinkMacSystemFont, "Segoe UI", Arial, sans-serif`;
          ctx.textAlign = 'left';
          ctx.textBaseline = 'middle';
          const upperName = studentName.toUpperCase();
          while (ctx.measureText(upperName).width > 420 && nameFontSize > 18) {
            nameFontSize -= 2;
            ctx.font = `900 ${nameFontSize}px "Inter", "Poppins", -apple-system, BlinkMacSystemFont, "Segoe UI", Arial, sans-serif`;
          }
          ctx.fillText(upperName, 52, 423);

          // 4. Draw Coupon Code centered inside dashed box at (X: 941, Y: 395)
          ctx.fillStyle = '#ffffff';
          let codeFontSize = 34;
          ctx.font = `900 ${codeFontSize}px "Inter", "Poppins", "Roboto Mono", monospace, sans-serif`;
          ctx.textAlign = 'center';
          ctx.textBaseline = 'middle';
          while (ctx.measureText(couponCode).width > 280 && codeFontSize > 18) {
            codeFontSize -= 2;
            ctx.font = `900 ${codeFontSize}px "Inter", "Poppins", "Roboto Mono", monospace, sans-serif`;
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
          {{-- Probability & Statistics --}}
          <div class="p-4 rounded-2xl bg-orange-50/60 border border-orange-100">
            <div class="font-extrabold text-[#ff5532] uppercase tracking-wide text-[11px] mb-2 flex items-center gap-1.5">
              <i class="fa-solid fa-shapes"></i> Probability Theory &amp; Statistics
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 text-gray-700">
              <div class="bg-white p-2.5 rounded-xl border border-orange-100 font-mono text-[11px]">
                <strong>Probability of Event:</strong><br>P(E) = n(E) / n(S)
              </div>
              <div class="bg-white p-2.5 rounded-xl border border-orange-100 font-mono text-[11px]">
                <strong>Union Probability:</strong><br>P(A ∪ B) = P(A) + P(B) - P(A ∩ B)
              </div>
              <div class="bg-white p-2.5 rounded-xl border border-orange-100 font-mono text-[11px]">
                <strong>Conditional Probability:</strong><br>P(A | B) = P(A ∩ B) / P(B)
              </div>
              <div class="bg-white p-2.5 rounded-xl border border-orange-100 font-mono text-[11px]">
                <strong>Combinations &amp; Permutations:</strong><br>ⁿCᵣ = n! / (r!(n-r)!); ⁿPᵣ = n! / (n-r)!
              </div>
            </div>
          </div>

          {{-- Quantitative Aptitude --}}
          <div class="p-4 rounded-2xl bg-blue-50/60 border border-blue-100">
            <div class="font-extrabold text-blue-700 uppercase tracking-wide text-[11px] mb-2 flex items-center gap-1.5">
              <i class="fa-solid fa-calculator"></i> Speed, Time, Work &amp; Percentages
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 text-gray-700">
              <div class="bg-white p-2.5 rounded-xl border border-blue-100 font-mono text-[11px]">
                <strong>Speed Conversion:</strong><br>1 km/h = (5 / 18) m/s
              </div>
              <div class="bg-white p-2.5 rounded-xl border border-blue-100 font-mono text-[11px]">
                <strong>Work &amp; Time Rate:</strong><br>1/A + 1/B = 1/T_together
              </div>
              <div class="bg-white p-2.5 rounded-xl border border-blue-100 font-mono text-[11px]">
                <strong>Profit Percentage:</strong><br>Profit% = [(SP - CP) / CP] × 100
              </div>
              <div class="bg-white p-2.5 rounded-xl border border-blue-100 font-mono text-[11px]">
                <strong>Simple Interest:</strong><br>SI = (P × R × T) / 100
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
</body>
</html>

