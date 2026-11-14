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
  <meta property="og:description" content="Qualify for up to 30% merit scholarship on 28-day, 45-day, 3-month & 6-month industrial training. Dual 40-question aptitude & technical CBT assessment.">
  <meta property="og:url" content="https://netcoder.in/scholarship-test">
  <meta property="og:image" content="{{ asset('images/logo.png') }}">
  <meta property="og:locale" content="en_IN">

  <!-- Twitter Card -->
  <meta name="twitter:card" content="summary_large_image">
  <meta name="twitter:title" content="All-India IT Scholarship Test 2026 | Netcoder Technology">
  <meta name="twitter:description" content="Take the 40-question dual CBT assessment and earn up to 30% off on premium industrial training tracks in India.">
  <meta name="twitter:image" content="{{ asset('images/logo.png') }}">

  <!-- JSON-LD Structured Data for Scholarship Examination -->
  <script type="application/ld+json">
  {
    "@@context": "https://schema.org",
    "@type": "Quiz",
    "name": "All-India IT Scholarship Dual CBT Assessment 2026",
    "description": "Standardized 40-question dual-window assessment evaluating General Aptitude (20 Qs) and Technical Domain Core (20 Qs) for IT industrial training scholarships at Netcoder Technology.",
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

  <link rel="shortcut icon" href="{{ asset('images/net-coder-logo icon.png') }}" onerror="this.href='{{ asset('Pre-Registration/net-coder-logo-icon.png') }}';" type="image/x-icon">
  <meta name="csrf-token" content="{{ csrf_token() }}">

  {{-- Tailwind CSS & Google Fonts --}}
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&family=Poppins:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
  <script src="https://checkout.razorpay.com/v1/checkout.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/emailjs-com@3/dist/email.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>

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
      <div class="flex items-center gap-3">
        <a href="{{ url('/') }}" class="inline-flex items-center gap-3 group">
          <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-[#ff6b4a] to-[#ff5532] text-white flex items-center justify-center text-xl shadow-sm shadow-orange-500/30 group-hover:scale-105 transition">
            <i class="fa-solid fa-graduation-cap"></i>
          </div>
          <div>
            <span class="font-black text-xl sm:text-2xl tracking-tight text-gray-950 font-outfit block leading-none">netcoder</span>
            <span class="text-[9px] font-extrabold tracking-widest text-gray-500 uppercase block mt-0.5">TECHNOLOGY</span>
          </div>
        </a>
      </div>

      {{-- Right Navigation & Profile (Exact 1:1 match to Reference Screenshot) --}}
      <div class="flex items-center gap-4 sm:gap-7">
        <nav class="hidden md:flex items-center gap-5 sm:gap-7 text-xs sm:text-sm font-bold text-gray-700">
          <a href="{{ url('/') }}" class="hover:text-[#ff5532] transition flex items-center gap-1.5 text-gray-600">
            <i class="fa-solid fa-house text-gray-400 text-xs"></i>
            <span>Home</span>
          </a>
          <a href="{{ route('lms.dashboard') }}" class="hover:text-[#ff5532] transition flex items-center gap-1.5 text-gray-600">
            <i class="fa-solid fa-chart-column text-gray-400 text-xs"></i>
            <span>Dashboard</span>
          </a>
          <a href="{{ route('scholarship.test') }}" class="text-[#ff5532] hover:text-[#e64522] transition flex items-center gap-1.5 font-bold border-b-2 border-[#ff5532] pb-0.5">
            <i class="fa-solid fa-trophy text-[#ff5532] text-xs"></i>
            <span>Scholarship</span>
          </a>
        </nav>

        {{-- User Profile Pill (Matches reference screenshot [Avatar] abhinav / Sahil v) --}}
        <div class="flex items-center gap-2">
          <div class="flex items-center gap-2 bg-[#fdf2eb] border border-orange-200/80 px-3 py-1.5 rounded-full shadow-2xs cursor-pointer hover:border-[#ff5532] transition" id="headerUserPill">
            <div class="w-7 h-7 rounded-full bg-gradient-to-br from-[#ff6b4a] to-[#ff5532] text-white flex items-center justify-center text-xs font-black shrink-0" id="headerUserAvatar">
              {{ strtoupper(substr($authUser['name'] ?? 'abhinav', 0, 1)) }}
            </div>
            <span class="text-xs sm:text-sm font-bold text-gray-800" id="headerUserName">{{ explode(' ', $authUser['name'] ?? 'abhinav')[0] }}</span>
            <i class="fa-solid fa-chevron-down text-[10px] text-gray-500"></i>
          </div>
        </div>
      </div>

    </div>
  </header>

  {{-- MAIN CONTAINER --}}
  <main class="flex-1 max-w-7xl w-full mx-auto px-3 sm:px-6 lg:px-8 py-4 sm:py-8 lg:py-10">

    {{-- Universal Top Stepper Bar (Step 1: Details -> Step 2: Specialization & Tenure -> Step 3: CBT Assessment) --}}
    <div id="topStepperContainer" class="bg-white rounded-2xl shadow-sm border border-orange-100 p-2.5 sm:p-4 mb-4 sm:mb-6">
      <div class="max-w-xl mx-auto flex items-center justify-between gap-1.5 sm:gap-4">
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

        <!-- Step 3: 40-Q Assessment -->
        <div class="flex items-center gap-1.5 sm:gap-2.5 shrink-0" id="stepIndicator3">
          <div class="stepper-circle !w-6 !h-6 sm:!w-8 sm:!h-8 text-[11px] sm:text-xs" id="stepCircle3">
            <span id="stepIcon3">3</span>
          </div>
          <span class="stepper-label text-[11px] sm:text-sm font-bold" id="stepLabel3">
            40-Q <span class="hidden sm:inline">Assessment</span><span class="sm:hidden">Test</span>
          </span>
        </div>
      </div>
    </div>

    {{-- Main Studio Card --}}
    <div class="bg-white rounded-2xl sm:rounded-3xl shadow-xl border border-orange-100 p-4 sm:p-8 lg:p-10 min-h-[500px] relative overflow-hidden">

      {{-- STAGE 1: SCHOLARSHIP REGISTRATION FORM (Form-Style Landing Experience) --}}
      <div id="scholarStage1" class="scholar-stage active">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-8 items-start">

          {{-- Left Column: Brand Scholarship Advantage & Student Graphic --}}
          <div class="lg:col-span-5 flex flex-col justify-center">
            <div class="p-4 sm:p-6 rounded-2xl sm:rounded-3xl bg-gradient-to-br from-orange-50/80 via-amber-50/50 to-orange-50/80 border border-orange-100 shadow-sm relative overflow-hidden mb-4">
              <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-[#ff5532] text-white text-[11px] font-extrabold uppercase tracking-wider mb-3 shadow-xs">
                <i class="fa-solid fa-graduation-cap"></i>
                <span>Merit Scholarship 2026–27</span>
              </div>
              <h2 class="text-xl sm:text-3xl font-black text-gray-900 tracking-tight leading-tight mb-2">
                Qualify for Up to <span class="text-[#ff5532]">100% Scholarship</span>
              </h2>
              <p class="text-xs text-gray-600 font-medium leading-relaxed mb-4">
                Fast-track your IT career with Dharamshala's premier software innovation academy. Take our 40-question dual-window assessment.
              </p>

              <div class="space-y-2 sm:space-y-2.5 text-xs text-gray-700 font-semibold mb-4">
                <div class="flex items-center gap-2">
                  <span class="w-5 h-5 rounded-full bg-emerald-100 text-emerald-600 flex items-center justify-center text-[10px] shrink-0 font-bold">✓</span>
                  <span><strong>₹1 Verification Fee</strong> (Testing Mode Active)</span>
                  <span><strong>100% Free Assessment Entry</strong> (No Exam Fee)</span>
                </div>
                <div class="flex items-center gap-2">
                  <span class="w-5 h-5 rounded-full bg-orange-100 text-[#ff5532] flex items-center justify-center text-[10px] shrink-0 font-bold">✓</span>
                  <span><strong>Dual-Window Test:</strong> 20 Aptitude + 20 Technical Core</span>
                </div>
                <div class="flex items-center gap-2">
                  <span class="w-5 h-5 rounded-full bg-indigo-100 text-indigo-600 flex items-center justify-center text-[10px] shrink-0 font-bold">✓</span>
                  <span><strong>Duration:</strong> 40 Minutes &bull; No Negative Marking</span>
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

                {{-- Two-Column Row: City & Education --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                  {{-- Field 4: Select City --}}
                  <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1.5">Current City *</label>
                    <div class="relative">
                      <i class="fa-solid fa-location-dot absolute left-4 top-1/2 -translate-y-1/2 text-gray-400 text-sm"></i>
                      <select id="stuCity" class="w-full pl-11 pr-10 py-3 rounded-xl border border-gray-200 focus:border-[#ff5532] focus:ring-2 focus:ring-orange-100 text-xs sm:text-sm font-semibold text-gray-700 transition appearance-none bg-white outline-none cursor-pointer">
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
                      <i class="fa-solid fa-chevron-down absolute right-4 top-1/2 -translate-y-1/2 text-gray-400 pointer-events-none text-xs"></i>
                    </div>
                  </div>

                  {{-- Field 5: Education Level --}}
                  <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1.5">Highest Qualification *</label>
                    <div class="relative">
                      <i class="fa-solid fa-graduation-cap absolute left-4 top-1/2 -translate-y-1/2 text-gray-400 text-sm"></i>
                      <select id="stuEducation" class="w-full pl-11 pr-10 py-3 rounded-xl border border-gray-200 focus:border-[#ff5532] focus:ring-2 focus:ring-orange-100 text-xs sm:text-sm font-semibold text-gray-700 transition appearance-none bg-white outline-none cursor-pointer">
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
                      <i class="fa-solid fa-chevron-down absolute right-4 top-1/2 -translate-y-1/2 text-gray-400 pointer-events-none text-xs"></i>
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
              '28_days' => ['id' => '28_days', 'name' => '28 Days — Fast-Track Bootcamp', 'display_name' => '28 Days', 'badge' => 'Fast-Track Immersion Bootcamp', 'sub' => 'Fast-Track Immersion Bootcamp', 'btn_text' => 'Start 28-Day Assessment Now', 'base_fee' => 6500.00],
              '45_days' => ['id' => '45_days', 'name' => '45 Days — Industrial Training (Popular)', 'display_name' => '45 Days', 'badge' => 'Industrial Training & Major Project', 'sub' => 'Industrial Training & Major Project', 'btn_text' => 'Start 45-Day Assessment Now', 'base_fee' => 9500.00],
              '3_months' => ['id' => '3_months', 'name' => '3 Months — Core Specialization', 'display_name' => '3 Months', 'badge' => 'Core Specialization & 2 Capstones', 'sub' => 'Core Specialization & 2 Capstones', 'btn_text' => 'Start 3-Month Assessment Now', 'base_fee' => 16500.00],
              '6_months' => ['id' => '6_months', 'name' => '6 Months — Professional Diploma', 'display_name' => '6 Months', 'badge' => 'Professional Diploma & Full Internship', 'sub' => 'Professional Diploma & Full Internship', 'btn_text' => 'Start 6-Month Assessment Now', 'base_fee' => 28500.00],
              '28_days' => ['id' => '28_days', 'name' => '28 Days — Fast-Track Bootcamp', 'display_name' => '28 Days', 'badge' => 'Fast-Track Immersion Bootcamp', 'sub' => 'Fast-Track Immersion Bootcamp', 'btn_text' => 'Start 28-Day Assessment Now', 'base_fee' => 2500.00, 'offline_fee' => 2500.00, 'online_fee' => 1500.00],
              '45_days' => ['id' => '45_days', 'name' => '45 Days — Industrial Training (Popular)', 'display_name' => '45 Days', 'badge' => 'Industrial Training & Major Project', 'sub' => 'Industrial Training & Major Project', 'btn_text' => 'Start 45-Day Assessment Now', 'base_fee' => 4500.00, 'offline_fee' => 4500.00, 'online_fee' => 3500.00],
              '3_months' => ['id' => '3_months', 'name' => '3 Months — Core Specialization', 'display_name' => '3 Months', 'badge' => 'Core Specialization & 2 Capstones', 'sub' => 'Core Specialization & 2 Capstones', 'btn_text' => 'Start 3-Month Assessment Now', 'base_fee' => 12500.00, 'offline_fee' => 12500.00, 'online_fee' => 9500.00],
              '6_months' => ['id' => '6_months', 'name' => '6 Months — Professional Diploma', 'display_name' => '6 Months', 'badge' => 'Professional Diploma & Full Internship', 'sub' => 'Professional Diploma & Full Internship', 'btn_text' => 'Start 6-Month Assessment Now', 'base_fee' => 20500.00, 'offline_fee' => 20500.00, 'online_fee' => 15500.00],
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
              <div class="relative group">
                <div class="rounded-2xl border-2 border-orange-200/90 hover:border-[#ff5532] bg-white p-3.5 sm:p-4 flex items-center justify-between shadow-2xs transition cursor-pointer">
                  <div class="flex items-center gap-3 min-w-0 pr-2 flex-1">
                    <i class="fa-solid fa-graduation-cap text-[#ff5532] text-2xl sm:text-3xl shrink-0" id="selectedTrackIcon"></i>
                    <div class="min-w-0 flex-1">
                      <select id="scholarTrackSelect" onchange="onTrackDropdownChange(this)" class="w-full bg-transparent font-extrabold text-xs sm:text-sm text-gray-900 border-none outline-none focus:ring-0 cursor-pointer appearance-none truncate pr-4">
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
                  </div>
                  <i class="fa-solid fa-chevron-down text-gray-400 group-hover:text-gray-700 text-xs shrink-0 pointer-events-none"></i>
                </div>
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

            {{-- COLUMN 2: 2 Training Tenure (Order: 28 Days, 45 Days, 3 Months, 6 Months) --}}
            <div>
              <div class="flex items-center gap-2 mb-2.5">
                <span class="w-6 h-6 rounded-full bg-[#ff5532] text-white font-black text-xs flex items-center justify-center shrink-0 shadow-2xs">2</span>
                <span class="font-extrabold text-sm sm:text-[15px] text-gray-900">Training Tenure</span>
              </div>
              <div class="relative group">
                <div class="rounded-2xl border-2 border-gray-200 hover:border-[#ff5532] bg-white p-3.5 sm:p-4 flex items-center justify-between shadow-2xs transition cursor-pointer">
                  <div class="flex items-center gap-3 min-w-0 pr-2 flex-1">
                    <i class="fa-regular fa-calendar-days text-[#ff5532] text-2xl sm:text-3xl shrink-0"></i>
                    <div class="min-w-0 flex-1">
                      <select id="scholarTenureSelect" onchange="onTenureDropdownChange(this)" class="w-full bg-transparent font-extrabold text-xs sm:text-sm text-gray-900 border-none outline-none focus:ring-0 cursor-pointer appearance-none truncate pr-4">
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
                  </div>
                  <i class="fa-solid fa-chevron-down text-gray-400 group-hover:text-gray-700 text-xs shrink-0 pointer-events-none"></i>
                </div>
              </div>
              <div class="mt-2.5 flex items-center gap-2">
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

            {{-- COLUMN 3: 3 Learning Mode (Online Active with Checkmark | Offline) --}}
            <div>
              <div class="flex items-center gap-2 mb-2.5">
                <span class="w-6 h-6 rounded-full bg-[#ff5532] text-white font-black text-xs flex items-center justify-center shrink-0 shadow-2xs">3</span>
                <span class="font-extrabold text-sm sm:text-[15px] text-gray-900">Learning Mode</span>
              </div>
              <div class="grid grid-cols-2 gap-3">
                {{-- Online Button (Active by default matching Mockup) --}}
                <button type="button" id="modeBtnOnline" onclick="selectScholarModeDirect('online')" class="mode-card-item active rounded-2xl py-3.5 px-4 font-extrabold text-xs sm:text-sm flex items-center justify-center gap-2 shadow-xs">
                <button type="button" id="modeBtnOnline" onclick="selectScholarModeDirect('online')" class="mode-card-item active rounded-2xl py-3.5 px-3 sm:px-4 font-extrabold text-xs sm:text-sm flex items-center justify-center gap-1.5 sm:gap-2 shadow-xs">
                  <i class="fa-solid fa-laptop text-base sm:text-lg"></i>
                  <span>Online</span>
                  <span class="text-[11px] font-bold text-[#ff5532] bg-orange-100/90 px-1.5 py-0.5 rounded" id="modeFeeOnline">₹3,500</span>
                  <span class="mode-check font-black text-xs">✓</span>
                </button>

                {{-- Offline Button --}}
                <button type="button" id="modeBtnOffline" onclick="selectScholarModeDirect('offline')" class="mode-card-item rounded-2xl py-3.5 px-4 font-extrabold text-xs sm:text-sm flex items-center justify-center gap-2 shadow-2xs">
                <button type="button" id="modeBtnOffline" onclick="selectScholarModeDirect('offline')" class="mode-card-item rounded-2xl py-3.5 px-3 sm:px-4 font-extrabold text-xs sm:text-sm flex items-center justify-center gap-1.5 sm:gap-2 shadow-2xs">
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
          <div class="p-4 sm:p-5 rounded-2xl bg-[#fff4ed] border border-[#ffdfd4] flex flex-col md:flex-row items-center justify-between gap-4 shadow-xs mb-7">
            {{-- Left: Lightning Badge + Selected Track + Tenure + Mode --}}
            <div class="flex items-center gap-4 sm:gap-6 flex-wrap w-full md:w-auto">
              <div class="w-12 h-12 rounded-full bg-[#ff5532] text-white flex items-center justify-center text-xl shrink-0 shadow-sm shadow-orange-500/25">
                <i class="fa-solid fa-bolt"></i>
              </div>

              {{-- Track --}}
              <div class="min-w-0">
                <div class="text-[11px] font-bold text-gray-900 uppercase tracking-wide">Selected Track:</div>
                <div class="font-extrabold text-xs sm:text-sm text-gray-900 mt-0.5 truncate" id="summarySelectedTrack">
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

            {{-- Right: Total Payable: ₹1 (Test) --}}
            {{-- Right: Standard Program Fee --}}
            <div class="bg-[#ffeadf] rounded-2xl px-6 py-2.5 sm:py-3 text-center border border-[#ffd2c0] shrink-0 w-full md:w-auto shadow-2xs">
              <div class="text-xs font-semibold text-gray-600">Total Payable:</div>
              <div class="text-xl sm:text-2xl font-black text-[#ff5532]" id="scholarBaseFeeDisplay">₹{{ $currentAssessmentFee }} (Test)</div>
              <div class="text-xs font-semibold text-gray-600">Standard Program Fee:</div>
              <div class="text-xl sm:text-2xl font-black text-[#ff5532]" id="scholarBaseFeeDisplay">₹3,500</div>
            </div>
          </div>

          {{-- Bottom Action Row (Exact Match to Reference Mockup) --}}
          <div class="flex flex-col-reverse sm:flex-row items-stretch sm:items-center justify-between gap-3 pt-2">
            <button type="button" onclick="goToScholarStep(1)" class="px-7 py-3 rounded-full border-2 border-[#ff5532] text-[#ff5532] bg-white hover:bg-orange-50 font-bold text-xs sm:text-sm transition shadow-2xs flex items-center justify-center gap-2 cursor-pointer">
              <i class="fa-solid fa-arrow-left text-xs"></i>
              <span>Back to Candidate Details</span>
            </button>
            <button type="button" id="startTestBtn" onclick="initiateScholarshipTest()" class="px-8 sm:px-10 py-3.5 rounded-full bg-[#ff5532] hover:bg-[#e64522] text-white font-black text-sm sm:text-base shadow-lg shadow-orange-500/30 transition-all hover:scale-[1.02] active:scale-95 flex items-center justify-center gap-2.5 cursor-pointer">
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
                Probability theory and statistics
              </h2>
              <button type="button" onclick="openSectionInfoModal()" class="w-5 h-5 rounded-full border border-gray-300 text-gray-400 hover:text-gray-700 hover:border-gray-500 flex items-center justify-center text-[10px] sm:text-[11px] font-serif italic transition shrink-0 cursor-pointer" title="Section Blueprint & Details">
                i
              </button>
            </div>

            {{-- Center: Capsule Timer with Eye Toggle (Matches screenshot [ 00:39 👁️ ]) --}}
            <div class="flex items-center justify-center order-3 sm:order-2 w-full sm:w-auto mt-1 sm:mt-0">
              <div id="cbtTimerCapsule" class="inline-flex items-center gap-2 px-3 py-1 sm:px-3.5 sm:py-1.5 rounded-full bg-gray-100/90 border border-gray-200/80 text-xs sm:text-sm font-mono font-bold text-gray-800 shadow-2xs">
                <span id="testTimerDisplay">40:00</span>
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
                    Window 1: General Aptitude
                  </span>
                  <span id="testTrackBadge" class="text-[11px] font-bold text-gray-500">
                    Full-Stack Track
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
                <button type="button" id="btnTransitionEarly" onclick="triggerManualTransitionToTechnical()" class="text-xs text-indigo-600 hover:text-indigo-800 font-bold flex items-center gap-1.5 transition cursor-pointer">
                  <i class="fa-solid fa-forward-step"></i>
                  <span>Jump to Window 2 (Technical)</span>
                </button>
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

            {{-- Center: Question X of 40 ▾ Dropdown Navigator Capsule --}}
            <div class="relative">
              <button type="button" onclick="toggleQuestionJumpDropdown()" id="btnQuestionJumpNav" class="inline-flex items-center gap-1.5 sm:gap-2 px-3 sm:px-4 py-1.5 sm:py-2 rounded-xl bg-gray-100 hover:bg-gray-200 border border-gray-200 text-xs font-bold text-gray-800 transition cursor-pointer shadow-2xs">
                <span id="cbtFooterQuestionTracker">Question 1 of 40</span>
                <i class="fa-solid fa-chevron-up text-[10px] text-gray-500 transition-transform duration-200" id="jumpNavChevron"></i>
              </button>

              {{-- Dropdown Question Palette Flyout (Appears directly above button) --}}
              <div id="cbtJumpDropdownMenu" class="absolute bottom-full left-1/2 -translate-x-1/2 mb-2 w-[calc(100vw-32px)] max-w-sm sm:max-w-md bg-white rounded-2xl shadow-2xl border border-gray-200 p-3 sm:p-4 z-40 hidden transition-all">
                <div class="flex items-center justify-between pb-2 mb-3 border-b border-gray-100 text-xs">
                  <span class="font-extrabold text-gray-800">Question Palette</span>
                  <div class="flex items-center gap-2 text-[10px] font-bold">
                    <span class="inline-flex items-center gap-1"><span class="w-2 h-2 rounded bg-emerald-500"></span> Done</span>
                    <span class="inline-flex items-center gap-1"><span class="w-2 h-2 rounded bg-purple-500"></span> Review</span>
                    <span class="inline-flex items-center gap-1"><span class="w-2 h-2 rounded bg-[#ff5532]"></span> Current</span>
                  </div>
                </div>

                {{-- Window 1 Grid --}}
                <div class="mb-3">
                  <div class="text-[10px] font-extrabold uppercase text-[#ff5532] tracking-wider mb-1.5 flex items-center justify-between">
                    <span>Window 1: General Aptitude (1-20)</span>
                    <span id="sec1AnsweredCount" class="font-bold">0/20</span>
                  </div>
                  <div id="paletteGridSec1" class="grid grid-cols-10 gap-1"></div>
                </div>

                {{-- Window 2 Grid --}}
                <div>
                  <div class="text-[10px] font-extrabold uppercase text-indigo-600 tracking-wider mb-1.5 flex items-center justify-between">
                    <span>Window 2: Technical Core (21-40)</span>
                    <span id="sec2AnsweredCount" class="font-bold">0/20</span>
                  </div>
                  <div id="paletteGridSec2" class="grid grid-cols-10 gap-1"></div>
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
      <div id="scholarStage4" class="scholar-stage">
        <div class="max-w-4xl mx-auto">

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
              <div class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-bold mb-3 shadow-2xs">
                <i class="fa-solid fa-circle-check text-emerald-600"></i>
                <span>Assessment Completed</span>
              </div>
              
              <h2 class="text-2xl sm:text-3xl lg:text-4xl font-black text-gray-950 tracking-tight leading-tight">
                Thanks for Taking the Test, <br class="hidden sm:inline"><span class="text-[#ff5532]" id="resStudentNameDisplay">abhinav!</span>
              </h2>

              <p class="text-xs sm:text-sm text-gray-600 font-medium mt-3 leading-relaxed max-w-xl">
                Our academic counseling &amp; admissions team will reach out to you shortly on your registered phone/WhatsApp (<strong id="resReachPhone" class="text-gray-900">+91 7845120369</strong>) &amp; email (<strong id="resReachEmail" class="text-gray-900">student@netcoder.in</strong>) to confirm your classroom batch allocation, project orientation &amp; official scholarship grant.
              </p>
            </div>
          </div>

          {{-- 2. THREE VERIFIED ASSESSMENT & MERIT STATUS CARDS (NO MARKS DISPLAYED) --}}
          <div class="grid grid-cols-1 sm:grid-cols-3 gap-3.5 sm:gap-4 mb-6">
            {{-- Assessment Status --}}
            <div class="bg-white rounded-2xl p-4 sm:p-5 border border-emerald-100 shadow-2xs flex items-center gap-3.5">
              <div class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-xl shrink-0 border border-emerald-200/60">
                <i class="fa-solid fa-circle-check"></i>
              </div>
              <div class="min-w-0">
                <div class="text-xs font-bold text-gray-500">Assessment Status</div>
                <div class="mt-0.5">
                  <span class="text-base sm:text-lg font-black text-emerald-700">Verified &amp; Submitted</span>
                </div>
                <div class="text-[11px] font-semibold text-gray-400">1-Time Evaluation Complete</div>
              </div>
            </div>

            {{-- Merit Recognition / Scholarship Tier --}}
            <div class="bg-white rounded-2xl p-4 sm:p-5 border border-orange-100 shadow-2xs flex items-center gap-3.5">
              <div class="w-12 h-12 rounded-xl bg-orange-50 text-[#ff5532] flex items-center justify-center text-xl shrink-0 border border-orange-200/60">
                <i class="fa-solid fa-award"></i>
              </div>
              <div class="min-w-0">
                <div class="text-xs font-bold text-gray-500">Merit Performance</div>
                <div class="mt-0.5">
                  <span id="resAwardTierTitle" class="text-base sm:text-lg font-black text-gray-950">Distinction Gold Award</span>
                </div>
                <div class="text-[11px] font-bold text-[#ff5532]" id="resAwardDiscountSub">Up to 30% Scholarship Awarded</div>
              </div>
            </div>

            {{-- Security & Single Redemption --}}
            <div class="bg-white rounded-2xl p-4 sm:p-5 border border-blue-100 shadow-2xs flex items-center gap-3.5">
              <div class="w-12 h-12 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center text-xl shrink-0 border border-blue-200/60">
                <i class="fa-solid fa-shield-halved"></i>
              </div>
              <div class="min-w-0">
                <div class="text-xs font-bold text-gray-500">Redemption Policy</div>
                <div class="mt-0.5">
                  <span class="text-base sm:text-lg font-black text-gray-950">Strictly 1-Time Use</span>
                </div>
                <div class="text-[11px] font-bold text-emerald-600">Single Candidate Locked</div>
              </div>
            </div>
          </div>

          {{-- 3. VERIFIED SCHOLARSHIP TIER & COUPON CONTAINER --}}
          <div class="rounded-2xl sm:rounded-3xl bg-white border border-orange-200 p-4 sm:p-6 mb-7 shadow-xs">
            <div class="flex items-center justify-between flex-wrap gap-2.5 mb-3.5">
              {{-- Left Pill: Verified Scholarship Tier --}}
              <div class="inline-flex items-center gap-1.5 px-3.5 py-1 rounded-full bg-gradient-to-r from-[#ff6b4a] to-[#ff5532] text-white text-xs font-extrabold shadow-2xs">
                <i class="fa-solid fa-star text-[11px]"></i>
                <span>Verified Scholarship Tier</span>
              </div>

              {{-- Middle Pill: Discount Awarded --}}
              <div class="inline-flex items-center gap-1.5 px-3.5 py-1 rounded-full bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-extrabold shadow-2xs" id="resBadgeTier">
                <i class="fa-solid fa-circle-check text-emerald-600"></i>
                <span>30% Scholarship Awarded!</span>
              </div>

              {{-- Right Pill: 1-Time Use Only --}}
              <div class="inline-flex items-center gap-1.5 px-3.5 py-1 rounded-full bg-emerald-50 border border-emerald-200 text-emerald-700 text-xs font-bold" id="resCouponStatusBadge">
                <i class="fa-solid fa-circle-check text-emerald-600"></i>
                <span>Strictly 1-Time Use Only</span>
              </div>
            </div>

            {{-- Coupon Box Inner --}}
            <div class="flex items-center justify-between gap-4 bg-[#fffaf6] p-4 sm:p-5 rounded-2xl border border-orange-200/80 flex-wrap sm:flex-nowrap">
              <div class="min-w-0">
                <span id="resCouponDisplay" class="font-mono text-2xl sm:text-3xl md:text-4xl font-black text-[#ff5532] tracking-wider block">
                  SCH30-OFFICIAL
                </span>
                <div class="text-xs text-gray-500 font-medium mt-1.5 flex items-center gap-3 flex-wrap">
                  <span class="font-bold text-gray-700">Security ID:</span>
                  <span id="resCouponUniqueIdDisplay" class="font-mono text-gray-800 font-bold bg-white px-2.5 py-0.5 rounded border border-gray-200 text-[11px]">
                    NET-SCH-5Q9U-JF2R
                  </span>
                  <span class="text-emerald-600 font-bold flex items-center gap-1 text-[11px]">
                    <i class="fa-solid fa-circle-check text-emerald-600"></i> Single-Redemption Locked
                  </span>
                </div>
              </div>

              <div class="flex items-center gap-2 flex-wrap">
                <button type="button" onclick="copyScholarCoupon()" id="copyResCouponBtn" class="px-4 py-2.5 rounded-xl border border-orange-300 bg-white text-[#ff5532] hover:bg-[#ff5532] hover:text-white font-bold text-xs sm:text-sm transition flex items-center gap-2 cursor-pointer shadow-2xs shrink-0">
                  <i class="fa-regular fa-copy" id="copyResIcon"></i>
                  <span id="copyResText">Copy Code</span>
                </button>
                <button type="button" onclick="downloadScholarshipCertificatePDF()" class="px-4 py-2.5 rounded-xl bg-gradient-to-r from-orange-500 to-[#ff5532] hover:from-orange-600 hover:to-[#e64522] text-white font-bold text-xs sm:text-sm transition flex items-center gap-2 cursor-pointer shadow-2xs shrink-0">
                  <i class="fa-solid fa-download"></i>
                  <span>Download Award Letter (PDF)</span>
                </button>
              </div>
            </div>

            {{-- Auto PDF notification pill --}}
            <div class="mt-3.5 pt-3 border-t border-orange-100 flex items-center justify-between text-xs text-gray-500 font-medium flex-wrap gap-2">
              <div class="flex items-center gap-2">
                <i class="fa-solid fa-file-pdf text-red-500 text-sm"></i>
                <span>Your official verified scholarship award letter PDF will download automatically.</span>
              </div>
              <a href="javascript:void(0)" onclick="downloadScholarshipCertificatePDF()" class="text-[#ff5532] hover:underline font-bold text-xs inline-flex items-center gap-1">
                Click here if download didn't start &rarr;
              </a>
            </div>
          </div>

          {{-- 4. TWO CLEAN PAYMENT OPTIONS: (A) PAY REGISTRATION FEES  (B) PAY FULL FEES --}}
          <div class="mb-7">
            <div class="flex items-center justify-between mb-3.5 flex-wrap gap-2">
              <div>
                <h3 class="text-base sm:text-lg font-black text-gray-950 flex items-center gap-2">
                  <i class="fa-solid fa-credit-card text-[#ff5532]"></i>
                  <span>Select Payment Option</span>
                </h3>
                <p class="text-xs text-gray-500 font-medium">Choose between reserving your seat with a token deposit or paying the full discounted tuition.</p>
              </div>
              <span class="text-xs font-bold text-emerald-700 bg-emerald-50 border border-emerald-200 px-3 py-1 rounded-full">
                <i class="fa-solid fa-shield-halved text-emerald-600 mr-1"></i> Scholarship Guarantee
              </span>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

              {{-- OPTION 1: PAY REGISTRATION / SEAT BOOKING FEE (Active by Default) --}}
              <div id="paymentCardReg" onclick="selectScholarPaymentOption('registration')" class="payment-plan-card active rounded-2xl p-4 sm:p-5 border-2 border-[#ff5532] bg-[#fff9f6] transition cursor-pointer relative shadow-xs">
                <div class="flex items-start justify-between gap-3 mb-2.5">
                  <div>
                    <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full bg-orange-100 text-[#ff5532] font-black text-[10.5px] uppercase tracking-wider mb-1.5">
                      <i class="fa-solid fa-ticket"></i> Seat Reservation
                    </span>
                    <h4 class="font-extrabold text-sm sm:text-base text-gray-950">Pay Registration Advance</h4>
                    <p class="text-xs text-gray-500 font-medium mt-0.5">Token deposit to confirm seat &amp; lock scholarship discount.</p>
                  </div>
                  {{-- Custom Radio Ring --}}
                  <div class="plan-radio-circle w-6 h-6 rounded-full border-2 border-[#ff5532] bg-[#ff5532] text-white flex items-center justify-center text-xs shrink-0 shadow-2xs">
                    <i class="fa-solid fa-check text-[10px]"></i>
                  </div>
                </div>

                <div class="pt-2 border-t border-orange-200/60 flex items-baseline justify-between mt-2">
                  <div class="text-xs font-bold text-gray-600">Payable Now:</div>
                  <div class="text-2xl sm:text-3xl font-black text-[#ff5532]" id="planRegFeeAmount">₹500</div>
                </div>

                <div class="mt-2 text-[11px] text-gray-500 font-semibold flex items-center gap-1.5">
                  <i class="fa-solid fa-clock-rotate-left text-orange-500"></i>
                  <span>Remaining balance payable upon batch orientation</span>
                </div>
              </div>

              {{-- OPTION 2: PAY FULL COURSE FEES (1-Time Discounted Admission) --}}
              <div id="paymentCardFull" onclick="selectScholarPaymentOption('full')" class="payment-plan-card rounded-2xl p-4 sm:p-5 border-2 border-gray-200 bg-white hover:border-orange-200 transition cursor-pointer relative shadow-2xs">
                <div class="flex items-start justify-between gap-3 mb-2.5">
                  <div>
                    <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full bg-emerald-100 text-emerald-800 font-black text-[10.5px] uppercase tracking-wider mb-1.5">
                      <i class="fa-solid fa-bolt"></i> Best Value &bull; Full Fee
                    </span>
                    <h4 class="font-extrabold text-sm sm:text-base text-gray-950">Pay Discounted Tuition Fee</h4>
                    <p class="text-xs text-gray-500 font-medium mt-0.5">Complete program tuition with full scholarship discount applied.</p>
                  </div>
                  {{-- Custom Radio Ring --}}
                  <div class="plan-radio-circle w-6 h-6 rounded-full border-2 border-gray-300 bg-white text-white flex items-center justify-center text-xs shrink-0">
                    <i class="fa-solid fa-check text-[10px] hidden"></i>
                  </div>
                </div>

                <div class="pt-2 border-t border-gray-100 flex items-baseline justify-between mt-2">
                  <div class="text-xs font-bold text-gray-600">
                    Full Discounted Fee: 
                    <span id="planFullOriginalStrikethrough" class="line-through text-gray-400 font-semibold ml-1">₹4,500</span>
                  </div>
                  <div class="text-2xl sm:text-3xl font-black text-gray-900" id="planFullFeeAmount">₹3,150</div>
                </div>

                <div class="mt-2 text-[11px] text-emerald-700 font-semibold flex items-center gap-1.5">
                  <i class="fa-solid fa-circle-check text-emerald-600"></i>
                  <span id="planFullSavingsNote">Scholarship discount applied &bull; Immediate full access</span>
                </div>
              </div>

            </div>
          </div>

          {{-- 5. FINAL PRICING BREAKDOWN CONTAINER --}}
          <div class="p-4 sm:p-5 rounded-2xl bg-[#fff5f0] border border-[#ffdfd4] mb-5 shadow-xs">
            <div class="flex flex-col md:flex-row items-center justify-between gap-4">
              <div class="space-y-1.5 w-full md:w-auto text-left">
                <div class="flex items-center gap-2 text-xs text-gray-600 font-semibold">
                  <i class="fa-regular fa-calendar-days text-[#ff5532]"></i>
                  <span>Standard Program Fee:</span>
                  <strong class="text-gray-900" id="resStandardFeeDisplay">₹4,500</strong>
                </div>
                <div class="flex items-center gap-2 text-xs text-emerald-700 font-bold">
                  <i class="fa-solid fa-award text-emerald-600"></i>
                  <span>Scholarship Grant:</span>
                  <span id="resDiscountSavedDisplay" class="bg-emerald-100/70 text-emerald-800 px-2 py-0.5 rounded text-[11px]">30% Scholarship Applied</span>
                </div>
                <div class="flex items-center gap-2 text-xs text-gray-700 font-semibold">
                  <i class="fa-solid fa-tag text-[#ff5532]"></i>
                  <span>Selected Payment Mode:</span>
                  <strong class="text-gray-950 font-extrabold" id="resSelectedModeLabel">Seat Registration Advance</strong>
                </div>
              </div>

              {{-- Final Payable Highlight --}}
              <div class="bg-white/80 rounded-2xl px-6 py-3 border border-orange-200/80 text-center md:text-right shrink-0 w-full md:w-auto shadow-2xs">
                <div class="text-xs font-bold text-gray-600 uppercase tracking-wide">Final Payable Amount:</div>
                <div class="text-3xl sm:text-4xl font-black text-[#ff5532] mt-0.5" id="resFinalAmountDisplay">₹500</div>
              </div>
            </div>
          </div>

          {{-- 6. ACTION BUTTONS: PAY NOW (WITH DYNAMIC AMOUNT) & ITEMISED INVOICE --}}
          <div class="space-y-3 mb-6">
            <button type="button" id="resPayNowRazorpayBtn" onclick="handleScholarshipDirectRazorpay(event)" class="w-full py-4 rounded-full bg-gradient-to-r from-[#ff5532] to-[#ea580c] hover:from-[#e64522] hover:to-[#c2410c] text-white font-black text-base sm:text-lg flex items-center justify-center gap-2.5 shadow-lg shadow-orange-500/30 transition hover:scale-[1.01] active:scale-95 cursor-pointer">
              <i class="fa-solid fa-lock text-sm"></i>
              <span id="resPayNowBtnText">Pay Registration Advance (₹500) &amp; Secure Your Seat &rarr;</span>
            </button>

            <div class="text-center">
              <a id="resDetailedCheckoutLink" href="#" class="text-xs text-gray-500 hover:text-[#ff5532] font-semibold transition inline-flex items-center gap-1.5 py-1">
                <i class="fa-solid fa-circle-info text-xs text-gray-400"></i>
                <span>Or review complete itemized invoice &amp; select custom payment method &rarr;</span>
              </a>
            </div>
          </div>

          {{-- 7. ADMISSIONS DESK / WHATSAPP HELPLINE CARD (Exact match to reference mockup) --}}
          <div class="p-4 sm:p-5 rounded-2xl bg-[#fff7f2] border border-orange-200/90 flex items-center justify-between flex-wrap gap-4 mb-4 shadow-2xs">
            <div class="flex items-center gap-3.5">
              <div class="w-11 h-11 rounded-full bg-[#ff5532] text-white flex items-center justify-center text-lg shrink-0 shadow-sm shadow-orange-500/25">
                <i class="fa-solid fa-headset"></i>
              </div>
              <div class="text-left">
                <div class="text-xs sm:text-sm font-black text-gray-950">Our Admissions Team Will Reach You</div>
                <div class="text-[11px] sm:text-xs text-gray-500 font-semibold">Need immediate confirmation? Connect directly:</div>
              </div>
            </div>

            <div class="flex items-center gap-2.5 flex-wrap">
              <a href="tel:+919816732055" class="px-4 py-2 rounded-full bg-white border border-gray-200 text-gray-800 hover:text-[#ff5532] hover:border-[#ff5532] font-bold text-xs transition flex items-center gap-2 shadow-2xs">
                <i class="fa-solid fa-phone text-xs text-[#ff5532]"></i>
                <span>+91 98167 32055</span>
              </a>
              <a href="https://wa.me/919816732055?text=Hello%20Netcoder%2C%20I%20just%20completed%20the%20Scholarship%20Test%20and%20want%20to%20confirm%20my%20batch%20and%20enrollment." target="_blank" rel="noopener" class="px-4 py-2 rounded-full bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs transition flex items-center gap-2 shadow-sm">
                <i class="fa-brands fa-whatsapp text-sm"></i>
                <span>WhatsApp Us</span>
              </a>
            </div>
          </div>

          {{-- 8. BOTTOM TWO ACTION PILLS (Exact match to reference mockup) --}}
          <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 pt-2">
            <a id="resLmsDashboardBtn" href="{{ route('lms.dashboard') }}" class="py-3 px-5 rounded-full bg-white border border-gray-200 hover:border-[#ff5532] text-gray-800 hover:text-[#ff5532] font-bold text-xs sm:text-sm transition flex items-center justify-center gap-2 shadow-2xs">
              <i class="fa-solid fa-table-cells-large text-gray-400"></i>
              <span>Open Student Dashboard</span>
            </a>
            <button type="button" onclick="handleOneTimeAttemptNotice()" class="py-3 px-5 rounded-full bg-white border border-gray-200 hover:border-gray-400 text-gray-700 hover:text-gray-950 font-bold text-xs sm:text-sm transition flex items-center justify-center gap-2 shadow-2xs">
              <i class="fa-solid fa-shield-halved text-gray-400"></i>
              <span>Retake Assessment Policy</span>
            </button>
          </div>

        </div>
      </div>

    </div>

    {{-- HIDDEN PRINTABLE SCHOLARSHIP AWARD CERTIFICATE & COUPON DOCUMENT --}}
    <div id="scholarshipAwardCertificateDoc" style="display: none; width: 794px; min-height: 1080px; margin: 0 auto; padding: 36px 40px; background: #ffffff; color: #0f172a; font-family: 'Inter', Arial, sans-serif; box-sizing: border-box;">
      {{-- Decorative Outer Border --}}
      <div style="border: 2px solid #ea580c; border-radius: 16px; padding: 32px 36px; background: #ffffff; position: relative;">
        
        {{-- Header --}}
        <div style="display: flex; justify-content: space-between; align-items: center; border-bottom: 2px solid #fed7aa; padding-bottom: 18px; margin-bottom: 22px;">
          <div>
            <img src="{{ asset('Pre-Registration/logo.png') }}" alt="Netcoder Technology" style="height: 44px; width: auto;" onerror="this.src='{{ asset('images/logo.png') }}';">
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
        <img src="{{ asset('images/logo.png') }}" alt="Netcoder" class="h-8 w-auto brightness-200" onerror="this.src='{{ asset('Pre-Registration/logo.png') }}';">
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
    let currentTestWindow = 1; // Window 1 = Aptitude (0-19), Window 2 = Technical (20-39)
    let testAnswers = {};
    let flaggedQuestions = new Set();
    let testTimerInterval = null;
    let testTimeRemaining = 2400; // 40 minutes (20 Aptitude + 20 Technical)
    let testSubmitted = false;
    let transitionCountdownTimer = null;
    let isTimerVisible = true;
    let isCrossOutActive = false;
    let crossedOutOptions = {}; // { [qId]: Set(['A', 'B']) }
    let showHintActive = false;
    let cbtScratchpadNotes = '';
    let cbtCalcCurrentInput = '';

    document.addEventListener('DOMContentLoaded', () => {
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
        if (lbl3) lbl3.innerHTML = '40-Q <span class="hidden sm:inline">Assessment</span><span class="sm:hidden">Test</span>';
      } else if (stepIndex === 2) {
        if (c1) c1.classList.add('completed');
        if (ic1) ic1.innerHTML = '<i class="fa-solid fa-check text-xs"></i>';
        if (lbl1) { lbl1.classList.add('completed'); lbl1.innerHTML = '<span class="hidden sm:inline">Your </span>Details'; }
        if (l1) l1.classList.add('completed');

        if (c2) c2.classList.add('active');
        if (ic2) ic2.innerHTML = '2';
        if (lbl2) { lbl2.classList.add('active'); lbl2.innerHTML = '<span class="hidden sm:inline">Specialization &amp; </span>Tenure'; }

        if (ic3) ic3.innerHTML = '3';
        if (lbl3) lbl3.innerHTML = '40-Q <span class="hidden sm:inline">Assessment</span><span class="sm:hidden">Test</span>';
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
        if (lbl3) { lbl3.classList.add('active'); lbl3.innerHTML = '40-Q <span class="hidden sm:inline">Assessment</span><span class="sm:hidden">Test</span>'; }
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
          alert('Notice: You have already completed your one-time scholarship assessment. Showing your earned scholarship result and payment options.');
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
            city: city,
            education_level: education,
            track: selectedTrackName,
            duration: selectedDurationKey,
            mode: selectedCampusMode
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
      const isTestPrice = true;
      if (isTestPrice) {
        const baseEl = document.getElementById('scholarBaseFeeDisplay');
        const discEl = document.getElementById('scholarDiscountedPreview');
        if (baseEl) baseEl.textContent = '₹1 (Test)';
        if (discEl) discEl.textContent = '₹1';
        window.latestDiscountedFee = 1;
        return;
      }
      let baseFee = 4500;
      const selectEl = document.getElementById('scholarTenureSelect');
      const opt = selectEl ? selectEl.options[selectEl.selectedIndex] : null;
      const matrix = SCHOLAR_FEE_MATRIX[selectedDurationKey] || SCHOLAR_FEE_MATRIX['45_days'];

      const offlineFee = opt && opt.getAttribute('data-offline') ? parseInt(opt.getAttribute('data-offline'), 10) : matrix.offline;
      const onlineFee = opt && opt.getAttribute('data-online') ? parseInt(opt.getAttribute('data-online'), 10) : matrix.online;
      const isOnline = selectedCampusMode === 'online';
      const baseFee = isOnline ? onlineFee : offlineFee;

      if (selectedDurationKey === '28_days') {
        baseFee = isOnline ? 1500 : 2500;
      } else if (selectedDurationKey === '45_days') {
        baseFee = isOnline ? 3500 : 4500;
      } else if (selectedDurationKey === '3_months') {
        baseFee = isOnline ? 10500 : 12500;
      } else if (selectedDurationKey === '6_months') {
        baseFee = isOnline ? 12000 : 25000;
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

      // Update summary card display in Stage 2
      const baseEl = document.getElementById('scholarBaseFeeDisplay');
      const discEl = document.getElementById('scholarDiscountedPreview');
      if (baseEl) {
        baseEl.textContent = '₹' + baseFee.toLocaleString('en-IN');
      }

      if (baseEl) baseEl.textContent = '₹' + baseFee.toLocaleString('en-IN');
      if (discEl) discEl.textContent = '₹' + discountedFee.toLocaleString('en-IN');
      window.currentCalculatedBaseFee = baseFee;
    }

    // Client-side fallback questions bank with fresh randomization per candidate
    function getClientFallbackQuestions(track) {
      const rawAptitudeBank = [
        {
          q: "The company has 100 employees, 60 of whom are engaged in programming, 30 in design, and 10 in management. 70% of the programmers know Python, 40% of the designers know Figma, and 50% of the managers work with Jira. If you randomly select one employee, what is the probability that he or she knows Python, Figma, or Jira?",
          a: "0.52 — Calculated by summing probabilities across all three professions.",
          b: "0.45 — Derived from the proportion of skilled employees in total.",
          c: "0.48 — Summing relevant employee fractions based on skill distribution.",
          d: "0.50 — Computed considering independent probabilities within the employee pool.",
          ans: "B",
          hint: "Calculate skilled employees: 60*70% = 42 (Python), 30*40% = 12 (Figma), 10*50% = 5 (Jira). Total knowing tool = 42 + 12 + 5 = 59. Proportion of skilled employees in total."
        },
        { q: "If a train 150m long passes an electric pole in 9 seconds, what is its speed in km/h?", a: "50 km/h", b: "60 km/h", c: "75 km/h", d: "80 km/h", ans: "B" },
        { q: "A can complete a project in 12 days and B can do it in 24 days. Working together, in how many days can they complete the project?", a: "6 days", b: "8 days", c: "10 days", d: "16 days", ans: "B" },
        { q: "Find the next missing number in the series: 4, 9, 19, 39, 79, ?", a: "119", b: "139", c: "159", d: "169", ans: "C" },
        { q: "The cost price of 20 articles is equal to the selling price of 16 articles. What is the profit percentage?", a: "20%", b: "25%", c: "30%", d: "33.33%", ans: "B" },
        { q: "If in a certain code 'CLOUD' is written as 'DMPVE', how is 'SIGHT' written in that code?", a: "TJHIU", b: "THHIU", c: "TIHIU", d: "TJIKU", ans: "A" },
        { q: "Pointing to a photograph, Rohit said, 'She is the daughter of my grandfather\'s only son.' How is Rohit related to the girl?", a: "Uncle", b: "Brother", c: "Father", d: "Cousin", ans: "B" },
        { q: "What is the simple interest on ₹12,000 for 3 years at 10% per annum?", a: "₹2,400", b: "₹3,200", c: "₹3,600", d: "₹4,000", ans: "C" },
        { q: "A sum invested at compound interest doubles itself in 4 years. In how many years will it become 8 times itself at the same rate?", a: "8 years", b: "12 years", c: "16 years", d: "20 years", ans: "B" },
        { q: "Choose the odd one out from the following numbers: 27, 64, 125, 144, 216", a: "27", b: "64", c: "125", d: "144", ans: "D" },
        { q: "A pipe can fill a tank in 6 hours and an outlet pipe can empty it in 8 hours. If both open together, in how many hours will the tank fill?", a: "12 hours", b: "18 hours", c: "24 hours", d: "30 hours", ans: "C" },
        { q: "If 5 workers build 5 tables in 5 days, how many days will 10 workers take to build 10 tables?", a: "2 days", b: "5 days", c: "10 days", d: "20 days", ans: "B" },
        { q: "A vendor buys lemons at 6 for ₹10 and sells them at 4 for ₹10. What is his percentage profit?", a: "25%", b: "40%", c: "50%", d: "60%", ans: "C" },
        { q: "Find the next alphabet pair in the series: AZ, CX, EV, GT, ?", a: "IR", b: "HS", c: "JQ", d: "KP", ans: "A" },
        { q: "The ratio of present ages of P and Q is 3:4. Four years ago, the ratio was 5:7. What is P\'s present age?", a: "18 years", b: "24 years", c: "30 years", d: "36 years", ans: "B" },
        { q: "Select the word that is most nearly synonym to METICULOUS:", a: "Careless", b: "Painstaking & Precise", c: "Sluggish", d: "Aggressive", ans: "B" },
        { q: "A car travels the first 120 km at 60 km/h and the next 120 km at 40 km/h. What is the average speed for the whole journey?", a: "48 km/h", b: "50 km/h", c: "52 km/h", d: "55 km/h", ans: "A" },
        { q: "If in an alphanumeric code 'CAT' = 24 and 'DOG' = 26, what is the value of 'RAT'?", a: "36", b: "39", c: "42", d: "45", ans: "B" },
        { q: "In a row of 35 students, Rohan is 12th from the left. What is his position from the right end?", a: "22nd", b: "23rd", c: "24th", d: "25th", ans: "C" },
        { q: "Two numbers are in the ratio 7:11. If their HCF is 8, what is their Least Common Multiple (LCM)?", a: "516", b: "616", c: "716", d: "816", ans: "B" },
        { q: "If North becomes North-East in a compass rotation, what will West become under the same transformation?", a: "North-West", b: "South-West", c: "South", d: "East", ans: "A" },
        { q: "Select the word that is most nearly opposite in meaning to 'BENEVOLENT':", a: "Generous", b: "Malevolent", c: "Altruistic", d: "Humble", ans: "B" },
        { q: "A retailer marks goods 40% above cost price and offers a 20% discount. What is his net profit percentage?", a: "10%", b: "12%", c: "15%", d: "20%", ans: "B" }
      ];

      const rawTechnicalBank = [
        { q: "Which HTML5 tag is most appropriate for marking up primary site navigation?", a: "<menu>", b: "<nav>", c: "<header>", d: "<section>", ans: "B" },
        { q: "In CSS Flexbox, which property aligns flex items along the cross-axis?", a: "justify-content", b: "align-items", c: "flex-direction", d: "align-content", ans: "B" },
        { q: "What is the primary difference between 'let' and 'var' in modern JavaScript?", a: "let is block-scoped, var is function-scoped", b: "var is block-scoped, let is global", c: "let variables can be re-declared in the same scope", d: "var cannot be hoisted", ans: "A" },
        { q: "In JavaScript, what does 'typeof NaN' evaluate to?", a: "'nan'", b: "'undefined'", c: "'number'", d: "'object'", ans: "C" },
        { q: "What is the primary role of the Virtual DOM in modern UI libraries like React?", a: "To directly manipulate hardware GPU buffers", b: "To minimize costly real DOM mutations via in-memory diffing", c: "To replace CSS with JavaScript objects", d: "To store session cookies", ans: "B" },
        { q: "Which React hook is used to handle side-effects like fetching data or subscriptions?", a: "useState", b: "useMemo", c: "useEffect", d: "useCallback", ans: "C" },
        { q: "Which HTTP status code signifies that a resource was created successfully on the server?", a: "200 OK", b: "201 Created", c: "204 No Content", d: "301 Moved Permanently", ans: "B" },
        { q: "In RESTful API design, which HTTP method should be idempotent and used to replace an entire resource?", a: "POST", b: "PUT", c: "PATCH", d: "DELETE", ans: "B" },
        { q: "In PHP Laravel, which Artisan command executes pending database migrations?", a: "php artisan db:sync", b: "php artisan schema:run", c: "php artisan migrate", d: "php artisan table:create", ans: "C" },
        { q: "What is the primary function of Eloquent ORM in Laravel?", a: "Compiling JavaScript assets", b: "Mapping database tables to Active Record PHP classes", c: "Managing real-time WebSockets", d: "Configuring Apache SSL certificates", ans: "B" },
        { q: "Which SQL clause filters records resulting from an aggregate function like COUNT() or AVG()?", a: "WHERE", b: "ORDER BY", c: "HAVING", d: "GROUP BY", ans: "C" },
        { q: "Which SQL JOIN returns all rows from the left table and matched rows from the right table?", a: "INNER JOIN", b: "LEFT OUTER JOIN", c: "CROSS JOIN", d: "FULL OUTER JOIN", ans: "B" },
        { q: "What does CORS stand for in web application security?", a: "Cross-Origin Resource Sharing", b: "Central Online Routing System", c: "Cryptographic Open Real-time Security", d: "Client-Oriented Remote Sockets", ans: "A" },
        { q: "What are the three parts of a JSON Web Token (JWT) separated by dots?", a: "User, Role, Permission", b: "Header, Payload, Signature", c: "Algorithm, Cipher, Hash", d: "Issuer, Subject, Audience", ans: "B" },
        { q: "In Node.js, which built-in module interacts with the server file system?", a: "path", b: "fs", c: "http", d: "stream", ans: "B" },
        { q: "Which Git command stages all modified and created files in the current directory?", a: "git push --all", b: "git commit -m '.'", c: "git add .", d: "git stage --commit", ans: "C" },
        { q: "What does CSS 'box-sizing: border-box' achieve?", a: "Adds a neon border to elements", b: "Includes padding and border within the declared width and height", c: "Expands width to viewport width", d: "Prevents margin collapse", ans: "B" },
        { q: "In asynchronous JavaScript, which construct writes async code with synchronous syntax?", a: "setTimeout / setInterval", b: "async / await", c: "XMLHttpRequest", d: "Callbacks chaining", ans: "B" },
        { q: "Which relational database index type is typically created on primary keys for O(log n) lookups?", a: "Full-Text Index", b: "B-Tree Index", c: "Spatial R-Tree Index", d: "Bit-Map Index", ans: "B" },
        { q: "What is the main benefit of Server-Side Rendering (SSR) over client-only Single Page Apps?", a: "Faster initial paint and superior search engine indexing (SEO)", b: "Zero JavaScript on the client", c: "Zero server load during traffic spikes", d: "Encrypts HTML source code", ans: "A" },
        { q: "In web security, what measure directly protects against Cross-Site Request Forgery (CSRF)?", a: "HTTPS encryption", b: "Synchronizer Anti-CSRF tokens verified on server", c: "SQL Prepared Statements", d: "Gzip compression", ans: "B" },
        { q: "What is the primary purpose of Docker in modern software engineering?", a: "Designing vector graphics", b: "Packaging apps with their dependencies into isolated portable containers", c: "Auto-generating responsive CSS", d: "Replacing SQL databases with files", ans: "B" }
      ];

      const aptitudeShuffled = shuffleArray(rawAptitudeBank).slice(0, 20);
      const technicalShuffled = shuffleArray(rawTechnicalBank).slice(0, 20);
      const combined = [];

      // Section 1: Aptitude (Questions 1 to 20)
      aptitudeShuffled.forEach((item, idx) => {
        combined.push({
          id: 8000 + idx + 1,
          num: idx + 1,
          section: 1,
          section_name: 'General Aptitude & Logic',
          category: 'aptitude',
          question: item.q,
          options: { A: item.a, B: item.b, C: item.c, D: item.d },
          correct_option: item.ans,
          difficulty: 'intermediate'
        });
      });

      // Section 2: Technical Domain Core (Questions 21 to 40)
      technicalShuffled.forEach((item, idx) => {
        combined.push({
          id: 9000 + idx + 1,
          num: 20 + idx + 1,
          section: 2,
          section_name: 'Technical Domain Core',
          category: 'technical-assessment',
          question: item.q,
          options: { A: item.a, B: item.b, C: item.c, D: item.d },
          correct_option: item.ans,
          difficulty: 'intermediate'
        });
      });

      return combined;
    }

    // ---------- Stage 3: Initiate Dual-Window 40-Question CBT Assessment ----------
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
      currentTestWindow = 1; // Start in Window 1: General Aptitude
      testAnswers = {};
      flaggedQuestions.clear();
      testSubmitted = false;
      testTimeRemaining = 2400; // 40:00 (40 minutes)

      const badge = document.getElementById('testTrackBadge');
      if (badge) badge.textContent = selectedTrackName;

      buildMiniPaletteGrid();
      renderTestQuestion();
      startTestTimer();

      goToScholarStep(3);
    }

    // Timer logic: 40 Minutes (2400 Seconds) with Eye Visibility Toggle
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
          alert('Time is up! Submitting your 40-question assessment automatically.');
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
      const isAptitude = (currentTestIndex < 20);
      currentTestWindow = isAptitude ? 1 : 2;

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

      if (isAptitude) {
        if (secTitle) secTitle.textContent = 'Probability theory and statistics';
        if (passHeading) passHeading.textContent = 'Passage';
        if (wBadge) {
          wBadge.textContent = 'Window 1: General Aptitude';
          wBadge.className = 'px-2.5 py-0.5 rounded-full text-[10.5px] font-bold uppercase tracking-wider bg-orange-50 text-[#ff5532] border border-orange-200';
        }
        if (btnEarlyTrans) {
          btnEarlyTrans.style.display = 'inline-flex';
          btnEarlyTrans.innerHTML = '<i class="fa-solid fa-forward-step mr-1"></i> Jump to Window 2 (Technical)';
          btnEarlyTrans.onclick = triggerManualTransitionToTechnical;
        }
      } else {
        if (secTitle) secTitle.textContent = 'Technical Domain Core — ' + selectedTrackName;
        if (passHeading) passHeading.textContent = 'Technical Problem Statement';
        if (wBadge) {
          wBadge.textContent = 'Window 2: Technical Domain';
          wBadge.className = 'px-2.5 py-0.5 rounded-full text-[10.5px] font-bold uppercase tracking-wider bg-indigo-50 text-indigo-700 border border-indigo-200';
        }
        if (btnEarlyTrans) {
          btnEarlyTrans.style.display = 'inline-flex';
          btnEarlyTrans.innerHTML = '<i class="fa-solid fa-arrow-left mr-1"></i> Review Window 1 (Aptitude)';
          btnEarlyTrans.onclick = () => { currentTestIndex = 0; renderTestQuestion(); };
        }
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
        if (currentTestIndex === 19) {
          nextBtnText.textContent = 'Complete Aptitude & Proceed →';
        } else if (currentTestIndex === total - 1) {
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
        if (currentTestIndex === 19) {
          // Finished Window 1 (Aptitude) -> Automated transition to Technical Window!
          triggerAutomatedTransitionToTechnical();
          return;
        }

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

    // Build Dual Section Palette Grids (Window 1: 1-20 | Window 2: 21-40)
    function buildMiniPaletteGrid() {
      const grid1 = document.getElementById('paletteGridSec1');
      const grid2 = document.getElementById('paletteGridSec2');
      if (grid1) grid1.innerHTML = '';
      if (grid2) grid2.innerHTML = '';

      scholarQuestions.forEach((q, idx) => {
        const bubble = document.createElement('button');
        bubble.type = 'button';
        bubble.className = 'scholar-bubble';
        bubble.id = 'pBubble_' + idx;
        bubble.textContent = idx + 1;
        bubble.title = (idx < 20 ? 'Window 1 (Aptitude) ' : 'Window 2 (Technical) ') + 'Question ' + (idx + 1);
        bubble.onclick = () => {
          currentTestIndex = idx;
          renderTestQuestion();
          const menu = document.getElementById('cbtJumpDropdownMenu');
          if (menu) menu.classList.add('hidden');
          const chevron = document.getElementById('jumpNavChevron');
          if (chevron) chevron.classList.remove('rotate-180');
        };

        if (idx < 20) {
          if (grid1) grid1.appendChild(bubble);
        } else {
          if (grid2) grid2.appendChild(bubble);
        }
      });
    }

    // Update palette bubbles and sync Section Counters
    function updatePaletteBubbles() {
      let sec1Count = 0;
      let sec2Count = 0;

      scholarQuestions.forEach((q, idx) => {
        const bubble = document.getElementById('pBubble_' + idx);
        const isAnswered = Boolean(testAnswers[q.id]);
        const isFlagged = flaggedQuestions.has(idx);
        const isCurrent = (idx === currentTestIndex);

        if (idx < 20 && isAnswered) sec1Count++;
        if (idx >= 20 && isAnswered) sec2Count++;

        if (bubble) {
          bubble.className = 'scholar-bubble';
          if (isCurrent) bubble.classList.add('active');
          if (isAnswered) bubble.classList.add('answered');
          if (isFlagged) bubble.classList.add('flagged');
        }
      });

      const s1El = document.getElementById('sec1AnsweredCount');
      const s2El = document.getElementById('sec2AnsweredCount');
      const totalAttempted = sec1Count + sec2Count;
      const total = scholarQuestions.length || 40;

      if (s1El) s1El.textContent = sec1Count + '/20';
      if (s2El) s2El.textContent = sec2Count + '/20';

      const palSummary = document.getElementById('paletteAttemptSummary');
      if (palSummary) palSummary.textContent = totalAttempted + '/' + total;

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
      let sec2Count = 0;
      const total = scholarQuestions.length || 40;

      scholarQuestions.forEach((q, idx) => {
        if (testAnswers[q.id]) {
          if (idx < 20) sec1Count++;
          else sec2Count++;
        }
      });

      const totalAttempted = sec1Count + sec2Count;
      const unanswered = total - totalAttempted;
      const flaggedCount = flaggedQuestions.size;

      const mSec1 = document.getElementById('modalSec1Attempted');
      const mSec2 = document.getElementById('modalSec2Attempted');
      const mTotal = document.getElementById('modalTotalAttempted');
      const mUnanswered = document.getElementById('modalUnansweredCount');
      const mFlagged = document.getElementById('modalFlaggedCount');
      const mSec1Bar = document.getElementById('modalSec1Bar');
      const mSec2Bar = document.getElementById('modalSec2Bar');

      if (mSec1) mSec1.textContent = sec1Count;
      if (mSec2) mSec2.textContent = sec2Count;
      if (mTotal) mTotal.textContent = totalAttempted;
      if (mUnanswered) mUnanswered.textContent = unanswered;
      if (mFlagged) mFlagged.textContent = flaggedCount;

      if (mSec1Bar) mSec1Bar.style.width = Math.round((sec1Count / 20) * 100) + '%';
      if (mSec2Bar) mSec2Bar.style.width = Math.round((sec2Count / 20) * 100) + '%';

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
          // Fallback calculation display for 40 questions
          renderCelebrationStage({
            discount_percent: 30,
            coupon_code: 'SCHOLAR30',
            score: 34,
            aptitude_score: 17,
            technical_score: 17,
            total_questions: 40,
            percentage: 85.0,
            base_fee: 4500,
            discount_amount: 1350,
            discounted_fee: 3150,
            checkout_url: '/lms/checkout/' + selectedTrackSlug + '?coupon=SCHOLAR30&tenure=' + selectedDurationKey + '&mode=' + selectedCampusMode,
            dashboard_url: '{{ route("lms.dashboard") }}',
          });
        }
      } catch (e) {
        console.error(e);
        renderCelebrationStage({
          discount_percent: 30,
          coupon_code: 'SCHOLAR30',
          score: 34,
          aptitude_score: 17,
          technical_score: 17,
          total_questions: 40,
          percentage: 85.0,
          base_fee: 4500,
          discount_amount: 1350,
          discounted_fee: 3150,
          base_fee: (selectedCampusMode === 'online' ? 3500 : 4500),
          discount_amount: (selectedCampusMode === 'online' ? 1050 : 1350),
          discounted_fee: (selectedCampusMode === 'online' ? 2450 : 3150),
          checkout_url: '/lms/checkout/' + selectedTrackSlug + '?coupon=SCHOLAR30&tenure=' + selectedDurationKey + '&mode=' + selectedCampusMode,
          dashboard_url: '{{ route("lms.dashboard") }}',
        });
      }
    }

    // Dual Payment Option Management (Pay Registration Fee vs Pay Full Course Fee)
    let selectedScholarPaymentPlan = 'registration';
    let selectedScholarPaymentPlan = 'full';

    function selectScholarPaymentOption(plan) {
      selectedScholarPaymentPlan = plan || 'registration';
      selectedScholarPaymentPlan = plan || 'full';
      const regCard = document.getElementById('paymentCardReg');
      const fullCard = document.getElementById('paymentCardFull');
      const regRadio = regCard ? regCard.querySelector('.plan-radio-circle') : null;
      const fullRadio = fullCard ? fullCard.querySelector('.plan-radio-circle') : null;

      const modeLabel = document.getElementById('resSelectedModeLabel');
      const stdFeeDisp = document.getElementById('resStandardFeeDisplay');
      const savedDisp = document.getElementById('resDiscountSavedDisplay');
      const finalDisp = document.getElementById('resFinalAmountDisplay');
      const btnTextEl = document.getElementById('resPayNowBtnText');

      const pricing = window.scholarshipPricingData || {
        isTestPrice: true,
        isTestPrice: false,
        regFee: 500,
        regPayable: 1,
        baseFee: 9500,
        discountPercent: 15,
        discountAmount: 1425,
        fullDiscountedFee: 8075,
        fullPayable: 1,
        couponCode: 'SCH15-YQ3YKJ'
        regPayable: 500,
        baseFee: 3500,
        discountPercent: 30,
        discountAmount: 1050,
        fullDiscountedFee: 2450,
        fullPayable: 2450,
        couponCode: 'SCH30-OFFICIAL'
      };

      if (selectedScholarPaymentPlan === 'registration') {
        // Active Registration Card
        if (regCard) {
          regCard.classList.add('active', 'border-[#ff5532]', 'bg-[#fff9f6]');
          regCard.classList.remove('border-gray-200', 'bg-white');
        }
        if (regRadio) {
          regRadio.className = 'plan-radio-circle w-6 h-6 rounded-full border-2 border-[#ff5532] bg-[#ff5532] text-white flex items-center justify-center text-xs shrink-0 shadow-2xs';
          regRadio.innerHTML = '<i class="fa-solid fa-check text-[10px]"></i>';
        }

        // Inactive Full Card
        if (fullCard) {
          fullCard.classList.remove('active', 'border-[#ff5532]', 'bg-[#fff9f6]');
          fullCard.classList.add('border-gray-200', 'bg-white');
        }
        if (fullRadio) {
          fullRadio.className = 'plan-radio-circle w-6 h-6 rounded-full border-2 border-gray-300 bg-white text-transparent flex items-center justify-center text-xs shrink-0';
          fullRadio.innerHTML = '<i class="fa-solid fa-check text-[10px] hidden"></i>';
        }

        // Summary Container Updates
        if (modeLabel) modeLabel.textContent = 'Seat Registration Fee (Token Reservation)';
        if (stdFeeDisp) stdFeeDisp.textContent = pricing.isTestPrice ? '₹1 (Test Mode)' : ('₹' + pricing.regFee.toLocaleString('en-IN'));
        if (modeLabel) modeLabel.textContent = 'Seat Registration Advance (Token Reservation)';
        if (stdFeeDisp) stdFeeDisp.textContent = '₹' + pricing.regFee.toLocaleString('en-IN');
        if (savedDisp) {
          savedDisp.className = 'bg-orange-100/80 text-[#ff5532] px-2 py-0.5 rounded text-[11px] font-bold inline-flex items-center gap-1';
          savedDisp.innerHTML = '<i class="fa-solid fa-lock text-[10px]"></i> Token Advance Locked';
        }

        const payable = pricing.regPayable;
        window.latestDiscountedFee = payable;
        if (finalDisp) finalDisp.textContent = '₹' + payable.toLocaleString('en-IN');
        if (btnTextEl) btnTextEl.innerHTML = 'Pay Registration Fee (₹' + payable.toLocaleString('en-IN') + ') &amp; Secure Your Seat &rarr;';
        if (btnTextEl) btnTextEl.innerHTML = 'Pay Registration Advance (₹' + payable.toLocaleString('en-IN') + ') &amp; Secure Your Seat &rarr;';

      } else {
        // Active Full Course Card
        if (fullCard) {
          fullCard.classList.add('active', 'border-[#ff5532]', 'bg-[#fff9f6]');
          fullCard.classList.remove('border-gray-200', 'bg-white');
        }
        if (fullRadio) {
          fullRadio.className = 'plan-radio-circle w-6 h-6 rounded-full border-2 border-[#ff5532] bg-[#ff5532] text-white flex items-center justify-center text-xs shrink-0 shadow-2xs';
          fullRadio.innerHTML = '<i class="fa-solid fa-check text-[10px]"></i>';
        }

        // Inactive Registration Card
        if (regCard) {
          regCard.classList.remove('active', 'border-[#ff5532]', 'bg-[#fff9f6]');
          regCard.classList.add('border-gray-200', 'bg-white');
        }
        if (regRadio) {
          regRadio.className = 'plan-radio-circle w-6 h-6 rounded-full border-2 border-gray-300 bg-white text-transparent flex items-center justify-center text-xs shrink-0';
          regRadio.innerHTML = '<i class="fa-solid fa-check text-[10px] hidden"></i>';
        }

        // Summary Container Updates
        if (modeLabel) modeLabel.textContent = 'Full Program Fee (Scholarship Discounted)';
        if (stdFeeDisp) stdFeeDisp.textContent = pricing.isTestPrice ? '₹1 (Test Mode)' : ('₹' + pricing.baseFee.toLocaleString('en-IN'));
        if (stdFeeDisp) stdFeeDisp.textContent = '₹' + pricing.baseFee.toLocaleString('en-IN');
        if (savedDisp) {
          savedDisp.className = 'bg-emerald-100/80 text-emerald-800 px-2 py-0.5 rounded text-[11px] font-bold inline-flex items-center gap-1';
          savedDisp.innerHTML = '<i class="fa-solid fa-award text-[10px]"></i> ' + (pricing.isTestPrice ? 'Test Mode (₹1)' : ('\u2212 ₹' + pricing.discountAmount.toLocaleString('en-IN') + ' (' + pricing.discountPercent + '% Scholarship)'));
          savedDisp.innerHTML = '<i class="fa-solid fa-award text-[10px]"></i> ' + ('\u2212 ₹' + pricing.discountAmount.toLocaleString('en-IN') + ' (' + pricing.discountPercent + '% Scholarship)');
        }

        const payable = pricing.fullPayable;
        window.latestDiscountedFee = payable;
        if (finalDisp) finalDisp.textContent = '₹' + payable.toLocaleString('en-IN');
        if (btnTextEl) btnTextEl.innerHTML = 'Pay Full Program Fee (₹' + payable.toLocaleString('en-IN') + ') &amp; Confirm Admission &rarr;';
        if (btnTextEl) btnTextEl.innerHTML = 'Pay Discounted Tuition Fee (₹' + payable.toLocaleString('en-IN') + ') &amp; Confirm Admission &rarr;';
      }

      // Update detailed invoice url params
      const detailedLink = document.getElementById('resDetailedCheckoutLink');
      if (detailedLink) {
        let targetUrl = '/lms/checkout/' + selectedTrackSlug + '?coupon=' + encodeURIComponent(pricing.couponCode || 'SCH15-YQ3YKJ');
        targetUrl += '&plan=' + encodeURIComponent(selectedScholarPaymentPlan);
        targetUrl += '&tenure=' + encodeURIComponent(selectedDurationKey);
        targetUrl += '&mode=' + encodeURIComponent(selectedCampusMode);
        const studentName = document.getElementById('stuFullName')?.value.trim() || '';
        const studentEmail = document.getElementById('stuEmail')?.value.trim() || '';
        const studentPhone = document.getElementById('stuPhone')?.value.trim() || '';
        if (studentName) targetUrl += '&name=' + encodeURIComponent(studentName);
        if (studentEmail) targetUrl += '&email=' + encodeURIComponent(studentEmail);
        if (studentPhone) targetUrl += '&phone=' + encodeURIComponent(studentPhone);
        detailedLink.href = targetUrl;
      }
    }

    // Render Stage 4 "Thanks for Taking the Test! Our Team Will Reach Out & Pay Now"
    function renderCelebrationStage(data) {
      data = data || {};
      const name = document.getElementById('stuFullName')?.value.trim() || data.student_name || 'abhinav';
      const phone = document.getElementById('stuPhone')?.value.trim() || data.student_phone || '7845120369';
      const email = document.getElementById('stuEmail')?.value.trim() || data.student_email || 'sahitetest@gmail.com';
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

      const totalQ = data.total_questions || 28;
      const finalScore = data.score !== undefined ? data.score : 11;
      const aptScore = data.aptitude_score !== undefined ? data.aptitude_score : 8;
      const techScore = data.technical_score !== undefined ? data.technical_score : 3;
      const pct = data.percentage !== undefined ? data.percentage : (Math.round((finalScore / totalQ) * 10000) / 100);

      const scoreRatio = document.getElementById('resScoreRatio');
      if (scoreRatio) scoreRatio.textContent = finalScore + ' / ' + totalQ;

      const pctSub = document.getElementById('resPercentageSub');
      if (pctSub) pctSub.textContent = '(' + pct + ' %)';

      const aptDisp = document.getElementById('resAptitudeScore');
      if (aptDisp) aptDisp.textContent = aptScore + ' / ' + (data.section_1_total || 20);

      const techDisp = document.getElementById('resTechnicalScore');
      if (techDisp) techDisp.textContent = techScore + ' / ' + (data.section_2_total || 20);

      const tierBadge = document.getElementById('resBadgeTier');
      if (tierBadge) tierBadge.innerHTML = '<i class="fa-solid fa-circle-check text-emerald-600"></i><span>' + (data.discount_percent || 15) + '% Scholarship Awarded!</span>';

      const couponDisp = document.getElementById('resCouponDisplay');
      if (couponDisp) couponDisp.textContent = data.coupon_code || 'SCH15-YQ3YKJ';

      const uniqueDisp = document.getElementById('resCouponUniqueIdDisplay');
      if (uniqueDisp) {
        uniqueDisp.textContent = data.coupon_unique_id || 'RET-SCH-5Q9U-JF2R';
      }

      const statusBadge = document.getElementById('resCouponStatusBadge');
      const payBtn = document.getElementById('resPayNowRazorpayBtn');

      if (data.is_used) {
        if (statusBadge) {
          statusBadge.className = 'inline-flex items-center gap-1.5 px-3.5 py-1 rounded-full text-xs font-bold text-red-700 bg-red-50 border border-red-200';
          statusBadge.innerHTML = '<i class="fa-solid fa-lock text-red-600"></i><span>Redeemed &bull; One-Time Use Complete</span>';
        }
        if (payBtn) {
          payBtn.disabled = false;
          payBtn.className = 'w-full py-4 rounded-xl bg-gray-900 hover:bg-black text-white font-black text-base flex items-center justify-center gap-2 cursor-pointer shadow-md transition';
          payBtn.innerHTML = '<i class="fa-solid fa-circle-check text-emerald-400"></i> <span>Coupon Redeemed &bull; Open Student Dashboard &rarr;</span>';
          payBtn.onclick = (e) => {
            if (e) e.preventDefault();
            window.location.href = data.dashboard_url || '{{ route("lms.dashboard") }}';
          };
        }
      } else {
        if (statusBadge) {
          statusBadge.className = 'inline-flex items-center gap-1.5 px-3.5 py-1 rounded-full bg-emerald-50 border border-emerald-200 text-emerald-700 text-xs font-bold';
          statusBadge.innerHTML = '<i class="fa-solid fa-circle-check text-emerald-600"></i><span>Strictly 1-Time Use Only</span>';
        }
      }

      // Calculate dual option fees (Registration vs Full Course)
      const isTestPrice = {{ config('services.lms.test_price_mode', env('LMS_TEST_PRICE_MODE', true)) ? 'true' : 'false' }};
      let baseFee = 9500;
      // Calculate dynamic scholarship fees based on user-selected tenure & mode
      const isTestPrice = false;
      let baseFee = 3500;
      if (data.base_fee && Number(data.base_fee) > 1) {
        baseFee = Number(data.base_fee);
      } else {
        if (selectedDurationKey === '28_days') baseFee = 6500;
        else if (selectedDurationKey === '45_days') baseFee = 9500;
        else if (selectedDurationKey === '3_months') baseFee = 16500;
        else if (selectedDurationKey === '6_months') baseFee = 28500;
        const tenureConfig = SCHOLAR_FEE_MATRIX[selectedDurationKey] || SCHOLAR_FEE_MATRIX['45_days'];
        baseFee = (selectedCampusMode === 'online') ? tenureConfig.online : tenureConfig.offline;
      }

      const discountPct = Number(data.discount_percent || 15);
      const discountAmount = Math.round((baseFee * discountPct) / 100);
      const fullDiscountedFee = baseFee - discountAmount;
      const discountPct = Number(data.discount_percent || 30);
      const discountAmount = data.discount_amount !== undefined ? Number(data.discount_amount) : Math.round((baseFee * discountPct) / 100);
      const fullDiscountedFee = data.discounted_fee !== undefined ? Number(data.discounted_fee) : Math.max(0, baseFee - discountAmount);
      const regFee = 500;

      window.scholarshipPricingData = {
        isTestPrice: isTestPrice,
        isTestPrice: false,
        regFee: regFee,
        regPayable: isTestPrice ? 1 : regFee,
        regPayable: regFee,
        baseFee: baseFee,
        discountPercent: discountPct,
        discountAmount: discountAmount,
        fullDiscountedFee: fullDiscountedFee,
        fullPayable: isTestPrice ? 1 : fullDiscountedFee,
        couponCode: data.coupon_code || 'SCH15-YQ3YKJ'
        fullPayable: fullDiscountedFee,
        couponCode: data.coupon_code || 'SCH30-OFFICIAL'
      };

      // Populate card prices
      const regAmtEl = document.getElementById('planRegFeeAmount');
      if (regAmtEl) regAmtEl.textContent = isTestPrice ? '₹1 (Test Mode)' : ('₹' + regFee.toLocaleString('en-IN'));
      if (regAmtEl) regAmtEl.textContent = '₹' + regFee.toLocaleString('en-IN');

      const fullStrikethrough = document.getElementById('planFullOriginalStrikethrough');
      if (fullStrikethrough) fullStrikethrough.textContent = '₹' + baseFee.toLocaleString('en-IN');

      const fullAmtEl = document.getElementById('planFullFeeAmount');
      if (fullAmtEl) fullAmtEl.textContent = isTestPrice ? '₹1 (Test Mode)' : ('₹' + fullDiscountedFee.toLocaleString('en-IN'));
      if (fullAmtEl) fullAmtEl.textContent = '₹' + fullDiscountedFee.toLocaleString('en-IN');

      const savingsNote = document.getElementById('planFullSavingsNote');
      if (savingsNote) {
        savingsNote.textContent = 'Save ' + discountPct + '% upfront • Immediate full classroom access';
      }

      // Activate selected payment option (defaults to registration)
      selectScholarPaymentOption(selectedScholarPaymentPlan || 'registration');
      // Activate selected payment option (defaults to full program fee)
      selectScholarPaymentOption(selectedScholarPaymentPlan || 'full');

      const dashBtn = document.getElementById('resLmsDashboardBtn');
      if (dashBtn && data.dashboard_url) {
        dashBtn.href = data.dashboard_url;
      }

      goToScholarStep(4);
    }

    // Copy Coupon Code
    function copyScholarCoupon() {
      const codeEl = document.getElementById('resCouponDisplay');
      const code = codeEl ? codeEl.textContent.trim() : 'SCHOLAR30';

      navigator.clipboard.writeText(code).then(() => {
        const text = document.getElementById('copyResText');
        const icon = document.getElementById('copyResIcon');
        if (text) text.textContent = 'Copied!';
        if (icon) icon.className = 'fa-solid fa-check';
        setTimeout(() => {
          if (text) text.textContent = 'Copy Code';
          if (icon) icon.className = 'fa-regular fa-copy';
        }, 3000);
      }).catch(() => {
        const temp = document.createElement('textarea');
        temp.value = code;
        document.body.appendChild(temp);
        temp.select();
        document.execCommand('copy');
        document.body.removeChild(temp);
        const text = document.getElementById('copyResText');
        if (text) text.textContent = 'Copied!';
      });
    }

    // Payment Overlay UI Helpers
    function showPaymentOverlay(title, subtext, pct, isSuccess = false) {
      const overlay = document.getElementById('fastSkeletonOverlay');
      if (!overlay) return;

      const titleEl = document.getElementById('skeletonOverlayTitle');
      const subEl = document.getElementById('skeletonOverlaySub');
      const barEl = document.getElementById('overlayProgressBar');
      const pctEl = document.getElementById('overlayPercentText');
      const iconEl = document.getElementById('overlayIcon');
      const iconBox = document.getElementById('overlayIconBox');
      const spinner = document.getElementById('overlaySpinnerRing');

      if (titleEl && title) titleEl.textContent = title;
      if (subEl && subtext) subEl.textContent = subtext;
      if (barEl && pct !== undefined) barEl.style.width = pct + '%';
      if (pctEl && pct !== undefined) pctEl.textContent = pct + '%';

      if (isSuccess) {
        if (iconEl) iconEl.className = 'fa-solid fa-circle-check text-3xl text-green-600';
        if (iconBox) {
          iconBox.className = 'w-16 h-16 rounded-2xl bg-green-50 border border-green-200 text-green-600 flex items-center justify-center mx-auto mb-4 relative';
        }
        if (spinner) spinner.style.display = 'none';
      } else {
        if (iconEl) iconEl.className = 'fa-solid fa-shield-halved text-2xl text-[#ff5532]';
        if (iconBox) {
          iconBox.className = 'w-16 h-16 rounded-2xl bg-orange-50 border border-orange-200 text-[#ff5532] flex items-center justify-center mx-auto mb-4 relative';
        }
        if (spinner) spinner.style.display = 'block';
      }

      overlay.classList.remove('hidden');
      overlay.classList.add('flex');
    }

    function hidePaymentOverlay() {
      const overlay = document.getElementById('fastSkeletonOverlay');
      if (overlay) {
        overlay.classList.remove('flex');
        overlay.classList.add('hidden');
      }
    }

    // 1-Click Direct Instant Payment on Scholarship Test Page
    async function handleScholarshipDirectRazorpay(e) {
      if (e) e.preventDefault();

      const payBtn = document.getElementById('resPayNowRazorpayBtn');
      const originalHTML = payBtn ? payBtn.innerHTML : '';

      const nameVal = (document.getElementById('stuFullName')?.value || '').trim() || 'Candidate Student';
      const emailVal = (document.getElementById('stuEmail')?.value || '').trim() || 'student@netcoder.in';
      const phoneVal = (document.getElementById('stuPhone')?.value || '').replace(/[^0-9]/g, '') || '9816732055';
      const couponVal = (document.getElementById('resCouponDisplay')?.textContent || '').trim() || 'SCHOLAR30';

      showPaymentOverlay('Initializing Secure Checkout...', 'Connecting to secure payment gateway for ' + selectedTrackName + '...', 35);

      if (payBtn) {
        payBtn.disabled = true;
        payBtn.classList.add('opacity-75');
        payBtn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> <span>Processing Payment...</span>';
      }

      try {
        const payload = {
          course_slug: selectedTrackSlug,
          tech_track: selectedTrackName,
          name: nameVal,
          full_name: nameVal,
          email: emailVal,
          phone: phoneVal,
          coupon_code: couponVal,
          payment_method: 'upi',
          country: 'India',
          tenure: selectedDurationKey,
          mode: selectedCampusMode,
          payment_plan: selectedScholarPaymentPlan,
          amount: window.latestDiscountedFee || 1
          amount: window.latestDiscountedFee || (selectedScholarPaymentPlan === 'registration' ? 500 : (window.scholarshipPricingData?.fullPayable || 2450))
        };

        const res = await fetch('{{ route("api.checkout.process") }}', {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''
          },
          body: JSON.stringify(payload)
        });

        const data = await res.json();
        if (!res.ok || !data.success) {
          hidePaymentOverlay();
          if (payBtn) {
            payBtn.disabled = false;
            payBtn.classList.remove('opacity-75');
            payBtn.innerHTML = originalHTML;
          }
          alert(data.message || 'Could not initiate payment order. Redirecting to invoice checkout...');
          const detailedLink = document.getElementById('resDetailedCheckoutLink');
          if (detailedLink?.href) window.location.href = detailedLink.href;
          return;
        }

        const order = data.order;

        // If mock / test mode or payment script failed to load
        if (order.is_mock || typeof Razorpay === 'undefined') {
          showPaymentOverlay('Activating Classroom Access...', 'Verifying scholarship discount credentials...', 80);
          const mockPaymentId = 'pay_test_' + Math.random().toString(36).substring(2, 12);
          const verifyRes = await fetch('{{ route("api.checkout.verify") }}', {
            method: 'POST',
            headers: {
              'Content-Type': 'application/json',
              'Accept': 'application/json',
              'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''
            },
            body: JSON.stringify({
              razorpay_payment_id: mockPaymentId,
              razorpay_order_id: order.gatewayOrderId,
              razorpay_signature: 'mock_verified_signature'
            })
          });
          const verified = await verifyRes.json();
          showPaymentOverlay('Payment Successful!', 'Enrollment confirmed! Opening student dashboard...', 100, true);
          setTimeout(() => {
            window.location.assign(verified.redirect || '{{ route("lms.dashboard") }}');
          }, 700);
          return;
        }

        // Live Gateway popup: Hide overlay so modal is fully interactive
        hidePaymentOverlay();

        const keyToUse = (order && order.gatewayKey && order.gatewayKey !== 'rzp_test_placeholder')
          ? order.gatewayKey
          : RAZORPAY_KEY_ID;

        const options = {
          key: keyToUse,
          amount: order.amount,
          currency: order.currency || 'INR',
          name: 'Netcoder Technology',
          description: ((selectedScholarPaymentPlan === 'registration' ? 'Seat Reservation Fee - ' : 'Full Scholarship Admission - ') + (order.courseTitle || selectedTrackName)),
          image: '{{ asset("Pre-Registration/logo.png") }}',
          prefill: {
            name: nameVal,
            email: emailVal,
            contact: phoneVal
          },
          notes: {
            track: selectedTrackName,
            course_slug: selectedTrackSlug,
            duration: selectedDurationKey,
            payment_plan: selectedScholarPaymentPlan,
            order_number: order.orderId || ''
          },
          theme: { color: '#FB8454' },
          modal: {
            ondismiss: function() {
              hidePaymentOverlay();
              if (payBtn) {
                payBtn.disabled = false;
                payBtn.classList.remove('opacity-75');
                payBtn.innerHTML = originalHTML;
              }
            }
          },
          handler: async function(paymentResponse) {
            showPaymentOverlay('Verifying Payment...', 'Confirming transaction & activating classroom access...', 90);
            try {
              // Send EmailJS confirmation in background
              sendScholarshipEmailNotification({
                name: nameVal,
                email: emailVal,
                phone: phoneVal,
                track: selectedTrackName,
                duration: selectedDurationKey,
                amount: (order.amount || 0) / 100,
                payment_id: paymentResponse.razorpay_payment_id,
                city: document.getElementById('stuCity')?.value || ''
              });

              const verifyRes = await fetch('{{ route("api.checkout.verify") }}', {
                method: 'POST',
                headers: {
                  'Content-Type': 'application/json',
                  'Accept': 'application/json',
                  'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''
                },
                body: JSON.stringify({
                  razorpay_payment_id: paymentResponse.razorpay_payment_id,
                  razorpay_order_id: paymentResponse.razorpay_order_id || '',
                  razorpay_signature: paymentResponse.razorpay_signature || '',
                  order_number: order.orderId
                })
              });
              const verified = await verifyRes.json();
              if (!verifyRes.ok || !verified.success) {
                hidePaymentOverlay();
                alert(verified.message || 'Payment verification failed.');
                if (payBtn) {
                  payBtn.disabled = false;
                  payBtn.classList.remove('opacity-75');
                  payBtn.innerHTML = originalHTML;
                }
                return;
              }
              hidePaymentOverlay();
              const receiptData = verified.receipt || {
                slip_number: 'NC-SLIP-' + Date.now().toString().slice(-8),
                order_number: order.orderId,
                payment_id: paymentResponse.razorpay_payment_id,
                amount: '₹' + Number(order.amount ? order.amount / 100 : 1.00).toFixed(2),
                student_name: document.getElementById('stuFullName')?.value || nameVal || 'Student Candidate',
                student_email: document.getElementById('stuEmail')?.value || emailVal || '',
                student_phone: document.getElementById('stuPhone')?.value || phoneVal || '',
                payment_method: 'Razorpay UPI / Online Gateway',
                course_title: order.courseTitle || selectedTrackName || 'Industrial Technology Track',
                date: new Date().toLocaleString('en-IN', { timeZone: 'Asia/Kolkata', dateStyle: 'medium', timeStyle: 'short' })
              };

              if (typeof openPaymentSlipModal === 'function') {
                openPaymentSlipModal(receiptData, verified.redirect || '{{ route("lms.dashboard") }}');
              } else {
                window.location.assign(verified.redirect || '{{ route("lms.dashboard") }}');
              }
            } catch (err) {
              hidePaymentOverlay();
              alert('Payment confirmation error: ' + (err.message || 'Please contact support.'));
              if (payBtn) {
                payBtn.disabled = false;
                payBtn.classList.remove('opacity-75');
                payBtn.innerHTML = originalHTML;
              }
            }
          }
        };

        if (order.gatewayOrderId && order.gatewayOrderId.startsWith('order_') && !order.gatewayOrderId.startsWith('order_test_')) {
          options.order_id = order.gatewayOrderId;
        }

        const rzp = new Razorpay(options);

        rzp.on('payment.failed', function(resp) {
          hidePaymentOverlay();
          alert('Payment was not completed: ' + (resp.error?.description || 'Declined'));
          if (payBtn) {
            payBtn.disabled = false;
            payBtn.classList.remove('opacity-75');
            payBtn.innerHTML = originalHTML;
          }
        });

        rzp.open();

      } catch (err) {
        hidePaymentOverlay();
        if (payBtn) {
          payBtn.disabled = false;
          payBtn.classList.remove('opacity-75');
          payBtn.innerHTML = originalHTML;
        }
        console.error('Payment process notice:', err);
        const detailedLink = document.getElementById('resDetailedCheckoutLink');
        if (detailedLink?.href) window.location.href = detailedLink.href;
      }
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
            <p class="text-xs text-gray-500 font-semibold mt-0.5">Summary of attempted questions across both sections</p>
          </div>
        </div>
        <button type="button" onclick="closeSubmitReviewModal()" class="w-8 h-8 rounded-full bg-gray-100 text-gray-400 hover:text-gray-700 hover:bg-gray-200 flex items-center justify-center text-sm transition cursor-pointer">
          <i class="fa-solid fa-xmark"></i>
        </button>
      </div>

      <div class="p-6 space-y-4">
        {{-- Section 1 Breakdown Card --}}
        <div class="p-3.5 rounded-2xl bg-orange-50/70 border border-orange-100">
          <div class="flex items-center justify-between text-xs mb-1.5">
            <span class="font-extrabold text-[#ff5532] flex items-center gap-1.5">
              <i class="fa-solid fa-brain"></i> Section 1: General Aptitude &amp; Logic
            </span>
            <span class="font-black text-gray-900"><span id="modalSec1Attempted">0</span> / 20 Attempted</span>
          </div>
          <div class="w-full h-2 bg-orange-200/50 rounded-full overflow-hidden">
            <div id="modalSec1Bar" class="h-full bg-[#ff5532] rounded-full transition-all duration-300" style="width: 0%;"></div>
          </div>
        </div>

        {{-- Section 2 Breakdown Card --}}
        <div class="p-3.5 rounded-2xl bg-indigo-50/70 border border-indigo-100">
          <div class="flex items-center justify-between text-xs mb-1.5">
            <span class="font-extrabold text-indigo-700 flex items-center gap-1.5">
              <i class="fa-solid fa-code"></i> Section 2: Technical Domain Core
            </span>
            <span class="font-black text-gray-900"><span id="modalSec2Attempted">0</span> / 20 Attempted</span>
          </div>
          <div class="w-full h-2 bg-indigo-200/50 rounded-full overflow-hidden">
            <div id="modalSec2Bar" class="h-full bg-indigo-600 rounded-full transition-all duration-300" style="width: 0%;"></div>
          </div>
        </div>

        {{-- 3-Box Stat Summary --}}
        <div class="grid grid-cols-3 gap-2 text-center">
          <div class="p-3 rounded-xl bg-gray-50 border border-gray-100">
            <div class="text-[10px] uppercase font-bold text-gray-500">Total Answered</div>
            <div class="text-lg font-black text-emerald-600 mt-0.5"><span id="modalTotalAttempted">0</span><span class="text-xs text-gray-400 font-semibold">/40</span></div>
          </div>
          <div class="p-3 rounded-xl bg-gray-50 border border-gray-100">
            <div class="text-[10px] uppercase font-bold text-gray-500">Unanswered</div>
            <div class="text-lg font-black text-red-500 mt-0.5" id="modalUnansweredCount">40</div>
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
            <strong class="text-[#ff5532] font-black block mb-0.5">Dual-Window Structure:</strong>
            Section 1: 20 Questions (General Aptitude, Quantitative, Logical Reasoning)<br>
            Section 2: 20 Questions (Chosen Technical Domain Core)
          </div>
          <div class="p-3 rounded-xl bg-gray-50 border border-gray-200">
            <strong class="text-gray-900 font-bold block mb-0.5">Scoring &amp; Marking Scheme:</strong>
            &bull; +1 Mark per correct answer<br>
            &bull; 0 Marks for unattempted questions<br>
            &bull; No negative marking
          </div>
          <div class="p-3 rounded-xl bg-emerald-50 border border-emerald-100 text-emerald-800">
            <strong class="font-bold block mb-0.5">Duration &amp; Policy:</strong>
            40 Minutes total test time. One single validated attempt per candidate.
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

  @include('partials.payment-receipt-slip-modal')
</body>
</html>

