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
  <title>Industrial Internship & Training Program 2026 | Netcoder Technology Dharamshala</title>
  <link rel="shortcut icon" href="{{ asset('images/net-coder-logo icon.png') }}" type="image/x-icon">
  <meta name="description" content="Join Netcoder Technology's Industrial Internship & Training Program in Dharamshala. 28-180 days hands-on training in Web Development, Python AI, Ethical Hacking & more.">
  <meta name="csrf-token" content="{{ csrf_token() }}">

  {{-- Tailwind CSS & Inter Font --}}
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />

  <script src="https://checkout.razorpay.com/v1/checkout.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

  <style>
    :root {
      --brand: #FB8454;
      --brand-dark: #E8652E;
      --brand-light: #FFF1EB;
      --ink: #111827;
      --muted: #6B7280;
      --line: #E5E7EB;
      --bg: #F9FAFB;
    }

    * { box-sizing: border-box; }
    body {
      font-family: 'Inter', system-ui, sans-serif;
      background: var(--bg);
      color: var(--ink);
      -webkit-font-smoothing: antialiased;
      margin: 0;
      padding: 0;
    }

    /* ==========================================================
       STANDARD MAIN SITE HEADER STYLES (MATCHES APP.BLADE.PHP)
       ========================================================== */
    .auth-hidden {
        display: none !important;
    }
    .main-header {
        background-color: #FFFFFF !important;
        width: 100%;
        height: 80px;
        display: flex;
        align-items: center;
        border-bottom: 1px solid #E4E4E7;
        box-shadow: 0 2px 14px rgba(0, 0, 0, 0.04);
        position: sticky;
        top: 0;
        z-index: 1000;
    }
    .header-container {
        width: 100%;
        max-width: 1400px;
        margin: 0 auto;
        padding: 0 28px;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    .brand-logo {
        text-decoration: none;
        display: inline-flex;
        align-items: center;
    }
    .brand-logo-img {
        height: 42px;
        width: auto;
        max-width: 195px;
        object-fit: contain;
        display: block;
    }
    .header-right-actions {
        display: inline-flex;
        align-items: center;
        gap: 12px;
    }
    .header-simple-login-btn {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 8px 20px;
        background: #FF5532;
        color: #ffffff !important;
        font-size: 14px;
        font-weight: 600;
        border-radius: 50px;
        border: none;
        cursor: pointer;
        text-decoration: none !important;
        transition: all 0.25s ease;
        box-shadow: 0 4px 14px rgba(255, 85, 50, 0.35);
        line-height: 1.2;
    }
    .header-simple-login-btn:hover {
        background: #e04424;
        transform: translateY(-1px);
        box-shadow: 0 6px 18px rgba(255, 85, 50, 0.45);
        color: #ffffff !important;
    }
    .header-phone-link {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        font-size: 14px;
        font-weight: 600;
        color: #4B5563;
        text-decoration: none;
        margin-right: 6px;
        transition: color 0.2s ease;
    }
    .header-phone-link:hover {
        color: #FF5532;
    }
    .menu-toggle {
        width: 44px;
        height: 44px;
        background-color: #F8FAFC;
        border: 1px solid #E2E8F0;
        border-radius: 10px;
        color: #18181B;
        display: flex;
        justify-content: center;
        align-items: center;
        cursor: pointer;
        transition: all 0.2s ease;
    }
    .menu-toggle:hover {
        background-color: #F1F5F9;
        border-color: #CBD5E1;
        color: #FF5532;
    }
    @media (max-width: 640px) {
        .header-container { padding: 0 16px; }
        .brand-logo-img { height: 34px; max-width: 150px; }
        .header-phone-link { display: none; }
        .header-simple-login-btn { padding: 6px 14px; font-size: 13px; }
        .menu-toggle { width: 40px; height: 40px; }
    }

    /* ---------- DYNAMIC TECH GRID & HERO EFFECTS ---------- */
    .tech-grid {
        background-image: 
            linear-gradient(rgba(251, 132, 84, 0.08) 1px, transparent 1px),
            linear-gradient(90deg, rgba(251, 132, 84, 0.08) 1px, transparent 1px),
            linear-gradient(rgba(251, 106, 84, 0.04) 1px, transparent 1px),
            linear-gradient(90deg, rgba(251, 106, 84, 0.04) 1px, transparent 1px);
        background-size: 80px 80px, 80px 80px, 40px 40px, 40px 40px;
        animation: grid-move 35s linear infinite;
    }
    @keyframes grid-move {
        0% { background-position: 0 0, 0 0, 0 0, 0 0; }
        100% { background-position: 80px 80px, 80px 80px, 40px 40px, 40px 40px; }
    }

    .gradient-text {
        background: linear-gradient(135deg, #FB8454 0%, #FF5532 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    .floating { animation: float 6s ease-in-out infinite; }
    @keyframes float { 
        0%, 100% { transform: translateY(0px); } 
        50% { transform: translateY(-16px); } 
    }

    .pulse-glow { animation: pulse-glow 2.5s infinite; }
    @keyframes pulse-glow {
        0%, 100% { box-shadow: 0 8px 24px rgba(251, 132, 84, 0.28); }
        50% { box-shadow: 0 14px 34px rgba(251, 132, 84, 0.48); }
    }

    /* ---------- FLAT BUTTONS ---------- */
    .btn-brand {
      background: linear-gradient(135deg, #FB8454 0%, #FF5532 100%);
      color: #fff !important;
      border-radius: 12px;
      padding: 0.9rem 1.6rem;
      font-weight: 700;
      font-size: 0.95rem;
      border: none;
      cursor: pointer;
      text-decoration: none !important;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      gap: 8px;
      transition: all .2s ease;
      box-shadow: 0 4px 14px rgba(251, 132, 84, 0.3);
    }
    .btn-brand:hover {
      background: linear-gradient(135deg, #E8652E 0%, #E04422 100%);
      transform: translateY(-2px);
      box-shadow: 0 8px 20px rgba(232, 101, 46, 0.4);
    }
    .btn-brand:disabled { opacity: .6; cursor: not-allowed; transform: none; }

    .btn-ghost {
      background: #fff;
      color: var(--ink) !important;
      border: 1.5px solid var(--line);
      border-radius: 12px;
      padding: 0.9rem 1.6rem;
      font-weight: 600;
      font-size: 0.95rem;
      cursor: pointer;
      text-decoration: none !important;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      gap: 8px;
      transition: all .2s ease;
    }
    .btn-ghost:hover {
      border-color: var(--brand);
      color: var(--brand) !important;
      transform: translateY(-2px);
      box-shadow: 0 4px 12px rgba(0,0,0,0.05);
    }

    /* ---------- CARDS ---------- */
    .card {
      background: #fff;
      border: 1px solid var(--line);
      border-radius: 18px;
      transition: border-color .2s ease, box-shadow .2s ease, transform .2s ease;
    }
    .card-hover:hover {
      border-color: var(--brand);
      box-shadow: 0 10px 28px rgba(0,0,0,0.06);
      transform: translateY(-4px);
    }

    .glass-card {
      background: rgba(255, 255, 255, 0.96);
      backdrop-filter: blur(10px);
      border: 1px solid rgba(251, 132, 84, 0.16);
      border-radius: 18px;
      transition: all 0.25s ease;
    }
    .glass-card:hover {
      transform: translateY(-4px);
      box-shadow: 0 14px 30px rgba(251, 132, 84, 0.15);
      border-color: rgba(251, 132, 84, 0.35);
    }

    /* ---------- ICON TILE ---------- */
    .icon-tile {
      width: 52px;
      height: 52px;
      border-radius: 14px;
      background: var(--brand-light);
      color: var(--brand);
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 1.35rem;
      flex-shrink: 0;
    }
    .icon-tile-lg {
      width: 62px;
      height: 62px;
      border-radius: 16px;
      font-size: 1.55rem;
    }
    .icon-tile-solid {
      background: linear-gradient(135deg, #FB8454 0%, #FF5532 100%);
      color: #fff;
    }

    /* ---------- FORM INPUTS ---------- */
    .input {
      width: 100%;
      padding: 0.85rem 1rem;
      border: 1.5px solid var(--line);
      border-radius: 12px;
      background: #fff;
      font-size: 0.95rem;
      color: var(--ink);
      transition: border-color .2s ease, box-shadow .2s ease;
    }
    .input::placeholder { color: #9CA3AF; }
    .input:focus {
      outline: none;
      border-color: var(--brand);
      box-shadow: 0 0 0 3px rgba(251,132,84,0.12);
    }

    /* ---------- PRICING TOGGLE PILL ---------- */
    .mode-toggle-wrap {
      display: inline-flex;
      background: #F1F5F9;
      padding: 5px;
      border-radius: 999px;
      border: 1px solid #E2E8F0;
    }
    .mode-btn {
      padding: 8px 24px;
      border-radius: 999px;
      font-size: 13.5px;
      font-weight: 700;
      color: #475569;
      cursor: pointer;
      transition: all 0.2s ease;
      border: none;
      background: transparent;
      display: inline-flex;
      align-items: center;
      gap: 7px;
    }
    .mode-btn.active {
      background: #ffffff;
      color: #FF5532;
      box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
    }

    /* ---------- SKELETON LOADING ---------- */
    .skeleton {
      background: linear-gradient(90deg, #F3F4F6 25%, #E5E7EB 37%, #F3F4F6 63%);
      background-size: 400% 100%;
      animation: shimmer 1.4s ease-in-out infinite;
      border-radius: 8px;
    }
    @keyframes shimmer {
      0% { background-position: 100% 50%; }
      100% { background-position: 0 50%; }
    }
    .skeleton-text { height: 1rem; margin-bottom: 0.5rem; }
    .content-loading { visibility: hidden; opacity: 0; }
    .content-ready { visibility: visible; opacity: 1; transition: opacity .4s ease; }

    /* ---------- HIGHLIGHT CARD ---------- */
    .card-highlight {
      border: 2px solid var(--brand) !important;
      position: relative;
    }
    .badge-popular {
      position: absolute;
      top: -12px;
      left: 50%;
      transform: translateX(-50%);
      background: linear-gradient(135deg, #FB8454 0%, #FF5532 100%);
      color: #fff;
      font-size: 0.7rem;
      font-weight: 800;
      padding: 0.35rem 0.9rem;
      border-radius: 999px;
      letter-spacing: 0.05em;
      text-transform: uppercase;
      white-space: nowrap;
      box-shadow: 0 4px 10px rgba(251, 132, 84, 0.3);
    }

    /* ---------- STEPPER ---------- */
    .step-dot {
      width: 8px; height: 8px; border-radius: 50%;
      background: var(--line); transition: all .2s;
    }
    .step-dot.active { background: var(--brand); width: 24px; border-radius: 999px; }
    .step-dot.completed { background: #10B981; width: 8px; border-radius: 50%; }

    /* ---------- PAYMENT CARDS ---------- */
    .pay-option {
      border: 1.5px solid var(--line);
      border-radius: 14px;
      padding: 1.25rem;
      cursor: pointer;
      transition: all .2s ease;
      background: #fff;
    }
    .pay-option:hover { border-color: #D1D5DB; }
    input:checked ~ .pay-option-body .pay-option,
    input:checked + .pay-option { border-color: var(--brand); background: var(--brand-light); }

    .method-btn {
      border: 1.5px solid var(--line);
      border-radius: 12px;
      padding: 0.9rem 0.5rem;
      text-align: center;
      cursor: pointer;
      transition: all .2s ease;
      background: #fff;
      font-size: 0.8rem;
      font-weight: 600;
      color: var(--muted);
    }
    .method-btn:hover { border-color: #D1D5DB; }

    .alert-success {
      background: #ECFDF5;
      border: 1px solid #A7F3D0;
      color: #065F46;
      border-radius: 12px;
      padding: 1rem 1.25rem;
      display: none;
    }
    .alert-success.show { display: block; }
    .alert-error {
      background: #FEF2F2;
      border: 1px solid #FECACA;
      color: #991B1B;
      border-radius: 12px;
      padding: 1rem 1.25rem;
      margin-top: 1rem;
    }

    .section { padding: 5rem 0; }
    @media (max-width: 768px) { .section { padding: 3rem 0; } }

    /* Swiper custom styling */
    .alumni-swiper {
      padding: 15px 5px 45px !important;
    }
    .swiper-pagination-bullet-active {
      background: #FF5532 !important;
      width: 22px !important;
      border-radius: 999px !important;
    }
  </style>
</head>
<body>

{{-- Skeleton Preloader (zero-lag smooth transition) --}}
@includeIf('partials.skeleton-preloader')

{{-- ================= UNIFIED SITE HEADER (MATCHES APP.BLADE.PHP) ================= --}}
<header class="main-header">
    <div class="header-container">
        
        <!-- LOGO SECTION -->
        <a href="{{ url('/') }}" class="brand-logo" title="Netcoder Technology">
            <img src="{{ asset('images/logo.png') }}" alt="Netcoder Technology" class="brand-logo-img" onerror="this.src='{{ asset('images/header-logo.svg') }}';">
        </a>

        <!-- RIGHT ACTIONS: PHONE + LOGIN / DASHBOARD BUTTON + HAMBURGER -->
        <div class="header-right-actions">
            <a href="tel:+919816732055" class="header-phone-link">
                <i class="fa-solid fa-phone" style="color: #FF5532;"></i>
                <span>+91 98167 32055</span>
            </a>

            {{-- If student is logged in, show Dashboard button; otherwise show Login button --}}
            <a href="{{ route('lms.dashboard') }}" class="header-simple-login-btn {{ empty($authUser) ? 'auth-hidden' : '' }}" id="headerUserMenu" title="Go to LMS Dashboard">
                <i class="fa-solid fa-table-cells-large"></i>
                <span>Dashboard</span>
            </a>
            <a href="{{ url('/login') }}" class="header-simple-login-btn {{ !empty($authUser) ? 'auth-hidden' : '' }}" id="headerLoginBtn" title="Student Login">
                <i class="fa-solid fa-user-lock"></i>
                <span>Login</span>
            </a>

            <!-- HAMBURGER MENU BUTTON (OPENS SPLIT DRAWER) -->
            <button class="menu-toggle" id="openMenu" aria-label="Open Navigation Menu">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="3" y1="12" x2="21" y2="12"></line>
                    <line x1="3" y1="6" x2="21" y2="6"></line>
                </svg>
            </button>
        </div>

    </div>
</header>

{{-- Animated Split-Screen Menu Drawer --}}
@includeIf('partials.split-menu-drawer')

{{-- ================= HERO SECTION ================= --}}
<section class="pt-16 pb-20 bg-gradient-to-br from-gray-950 via-gray-900 to-gray-950 text-white relative overflow-hidden tech-grid border-b border-gray-800">
  
  {{-- Floating background elements --}}
  <div class="absolute inset-0 overflow-hidden pointer-events-none">
    <div class="absolute top-16 left-8 w-16 h-16 rounded-full floating hidden lg:flex items-center justify-center" style="background: linear-gradient(135deg, #FB8454, #FF5532); box-shadow: 0 10px 30px rgba(251, 132, 84, 0.35);">
      <i class="fas fa-laptop-code text-2xl text-white"></i>
    </div>
    <div class="absolute top-36 right-12 w-14 h-14 rounded-full floating hidden lg:flex items-center justify-center" style="animation-delay: 2s; background: linear-gradient(135deg, #FF5532, #F4511E); box-shadow: 0 10px 30px rgba(255, 85, 50, 0.35);">
      <i class="fas fa-certificate text-xl text-white"></i>
    </div>
    <div class="absolute bottom-14 left-1/4 w-20 h-20 rounded-full floating hidden lg:flex items-center justify-center" style="animation-delay: 4s; background: linear-gradient(135deg, #FB8454, #FF7043); box-shadow: 0 10px 30px rgba(251, 132, 84, 0.35);">
      <i class="fas fa-rocket text-2xl text-white"></i>
    </div>
  </div>

  <div class="max-w-7xl mx-auto px-4 lg:px-8 relative z-10">
    <div class="grid lg:grid-cols-12 gap-12 items-center">
      
      {{-- Left: copy (7 cols) --}}
      <div class="lg:col-span-7">
        
        {{-- Offer Badge --}}
        <div class="inline-flex items-center gap-2 bg-[#FFF1EB]/10 text-[#FB8454] border border-[#FB8454]/30 px-4 py-1.5 rounded-full text-xs font-bold tracking-wide mb-6 backdrop-blur-md">
          <i class="fas fa-bolt text-xs text-[#FB8454]"></i>
          <span>LIMITED TIME &bull; 10% PRE-REGISTRATION DISCOUNT</span>
        </div>

        <h1 class="text-4xl md:text-5xl lg:text-6xl font-black leading-[1.1] tracking-tight mb-5">
          Kickstart your
          <span class="gradient-text">Tech Career</span>
          with Real Industry Training
        </h1>

        <p class="text-lg md:text-xl text-gray-300 max-w-2xl mb-8 leading-relaxed font-normal">
          Hands-on industrial training, verified live projects &amp; ISO certification in <strong class="text-white font-bold">28 Days / 45 Days / 3 Months / 6 Months</strong>. Tailored for Polytechnic, BCA, MCA &amp; B.Tech students.
        </p>

        <div class="flex flex-wrap gap-4 mb-10">
          @if ($authUser)
            <a href="{{ route('lms.dashboard') }}#industrial-training-track" class="btn-brand text-base px-7 py-4 pulse-glow">
              <i class="fas fa-table-cells-large"></i>
              <span>Go to Your LMS Dashboard &bull; Enroll Now</span>
            </a>
          @else
            <button onclick="scrollToRegistration()" class="btn-brand text-base px-7 py-4 pulse-glow">
              <i class="fas fa-rocket"></i>
              <span>Pre-Register &amp; Save 10%</span>
            </button>
            <a href="{{ url('/login') }}" class="btn-ghost text-base px-6 py-4">
              <i class="fas fa-user-lock"></i>
              <span>Student Login</span>
            </a>
          @endif
          <button onclick="scrollToPricing()" class="btn-ghost text-base px-6 py-4">
            <i class="fas fa-tag"></i>
            <span>View Fees &amp; Plans</span>
          </button>
        </div>

        {{-- Stats Grid --}}
        <div class="grid grid-cols-3 gap-6 max-w-lg border-t border-gray-800 pt-6">
          @foreach([['500+','Students trained'],['10+','Live tech courses'],['4.9/5','Google student rating']] as $s)
            <div>
              <div class="text-2xl lg:text-3xl font-extrabold text-white">{{ $s[0] }}</div>
              <div class="text-xs text-gray-400 mt-1 font-medium">{{ $s[1] }}</div>
            </div>
          @endforeach
        </div>
      </div>

      {{-- Right: Visual High-Impact Card (5 cols) --}}
      <div class="lg:col-span-5 relative">
        <div class="bg-gray-900/90 rounded-3xl p-8 border border-gray-800 shadow-2xl backdrop-blur-xl">
          <div class="flex items-center justify-between mb-8 pb-5 border-b border-gray-800">
            <div class="flex items-center gap-3.5">
              <div class="icon-tile-solid icon-tile">
                <i class="fas fa-graduation-cap"></i>
              </div>
              <div>
                <div class="text-xs text-[#FB8454] font-bold uppercase tracking-wider">Industrial Track 2026</div>
                <div class="font-extrabold text-lg text-white">Full-Stack &amp; AI Training</div>
              </div>
            </div>
            <span class="text-xs font-bold bg-green-500/20 text-green-400 px-3 py-1 rounded-full border border-green-500/30">
              <i class="fa-solid fa-circle text-[8px] mr-1"></i> Admissions Open
            </span>
          </div>

          <div class="space-y-3.5 mb-8">
            @foreach([
              'Industry-recognized verifiable certificate',
              'Official industrial training & internship letter',
              'Multiple real-world production projects',
              '1-on-1 mentorship by senior engineers',
              'Fast-track 28/45 Days or Deep 3/6 Months immersion'
            ] as $feat)
              <div class="flex items-center gap-3 text-sm">
                <i class="fas fa-circle-check text-[#FB8454] text-base flex-shrink-0"></i>
                <span class="text-gray-200">{{ $feat }}</span>
              </div>
            @endforeach
          </div>

          <div class="border-t border-gray-800 pt-6 flex items-center justify-between">
            <div>
              <div class="text-xs text-gray-400">Starting fee (Online/Offline)</div>
              <div class="text-3xl font-black text-white">₹1,500 <span class="text-xs font-normal text-gray-400">/ ₹2,500</span></div>
            </div>
            <div class="text-right">
              <span class="text-xs font-semibold text-gray-400 block line-through">₹3,000</span>
              <span class="text-sm font-bold text-green-400">Save 10% Online</span>
            </div>
          </div>
        </div>

        {{-- Floating badge --}}
        <div class="absolute -bottom-5 -right-4 bg-gradient-to-r from-[#FB8454] to-[#FF5532] text-white px-5 py-3 rounded-2xl shadow-xl hidden sm:block">
          <div class="text-xs opacity-90 font-medium">Limited batch size</div>
          <div class="text-lg font-black">Max 20 Students / Batch</div>
        </div>
      </div>

    </div>
  </div>
</section>

{{-- ================= WHAT'S INCLUDED ================= --}}
<section id="included" class="section bg-white border-b border-gray-100">
  <div class="max-w-7xl mx-auto px-4 lg:px-8">

    <div class="text-center mb-14">
      <div class="inline-flex items-center gap-2 bg-gray-100 text-gray-700 px-4 py-1.5 rounded-full text-xs font-bold tracking-wide mb-4">
        <i class="fas fa-box-open text-[#FB8454]"></i> WHAT'S INCLUDED
      </div>
      <h2 class="text-3xl md:text-4xl font-extrabold text-gray-900 mb-3">
        Everything you need in one program
      </h2>
      <p class="text-lg text-gray-500 max-w-2xl mx-auto">
        No hidden fees or theoretical fluff. Every training track comes fully equipped to give you hireable hands-on skills.
      </p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
      @php
        $includes = [
          ['fa-certificate', 'Industry-Recognized Certificate', 'An ISO and industry-recognized completion certificate that validates your practical engineering competence on your resume.'],
          ['fa-briefcase', 'Official Internship Letter', 'Official verified internship credential letter valid for university semester requirements, academic submissions, and jobs.'],
          ['fa-diagram-project', 'Live Production Projects', 'Build and deploy actual live software architectures, APIs, and client-ready web portals to your GitHub repository.'],
          ['fa-user-graduate', '1-on-1 Senior Mentorship', 'Learn directly from experienced tech leads with real industry background and personalized code reviews.'],
          ['fa-laptop-code', '100% Practical Immersion', 'No outdated PPT lectures. Real coding environments, modern frameworks, Git workflows, and deployment tools from day one.'],
          ['fa-bullseye', 'Placement & Interview Prep', 'Technical interview questions, resume review, LinkedIn profile optimization, and job referral assistance.'],
          ['fa-folder-open', 'Live Portfolio Development', 'Graduates leave with a working live portfolio showcasing interactive projects to present directly to recruiters.'],
          ['fa-users', 'Small Focused Batches', 'Strict cap of 20 students per batch ensures individual instructor attention, daily standups, and doubt clearance.'],
          ['fa-clock', 'Flexible Schedule & Mode', 'Convenient morning, afternoon and evening options with both Dharamshala in-person and live interactive online formats.'],
        ];
      @endphp

      @foreach($includes as $inc)
        <div class="card card-hover p-7">
          <div class="icon-tile icon-tile-lg mb-5">
            <i class="fas {{ $inc[0] }}"></i>
          </div>
          <h3 class="text-lg font-bold text-gray-900 mb-2">{{ $inc[1] }}</h3>
          <p class="text-sm text-gray-500 leading-relaxed">{{ $inc[2] }}</p>
        </div>
      @endforeach
    </div>

    {{-- Early registration incentive --}}
    <div class="mt-12 max-w-4xl mx-auto">
      <div class="bg-gradient-to-r from-gray-900 via-gray-800 to-gray-900 rounded-2xl p-6 flex flex-col md:flex-row items-center justify-between gap-4 border border-gray-800">
        <div class="flex items-center gap-4">
          <div class="icon-tile-solid icon-tile">
            <i class="fas fa-gift"></i>
          </div>
          <div>
            <div class="font-bold text-white text-base">Bonus for Early Pre-Registrations</div>
            <div class="text-sm text-gray-400">Free LMS access + code templates + recorded backup lectures + lifetime community doubt support</div>
          </div>
        </div>
        <button onclick="scrollToRegistration()" class="btn-brand text-sm whitespace-nowrap">
          Grab Early Bird Offer
        </button>
      </div>
    </div>

  </div>
</section>

{{-- ================= COURSES & SPECIALIZATIONS ================= --}}
<section id="courses" class="section bg-[#F9FAFB] border-b border-gray-100">
  <div class="max-w-7xl mx-auto px-4 lg:px-8">

    <div class="text-center mb-14">
      <div class="inline-flex items-center gap-2 bg-gray-100 text-gray-700 px-4 py-1.5 rounded-full text-xs font-bold tracking-wide mb-4">
        <i class="fas fa-book text-[#FB8454]"></i> TECH TRACKS
      </div>
      <h2 class="text-3xl md:text-4xl font-extrabold text-gray-900 mb-3">
        Choose Your Tech Specialization
      </h2>
      <p class="text-lg text-gray-500 max-w-2xl mx-auto">
        Every specialization is available across 28 Days, 45 Days, 3 Months, and 6 Months durations.
      </p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
      @php
        $techTracks = [
          ['fa-code', 'Full-Stack Web Development', 'HTML5, CSS3, Tailwind, JavaScript, React, Node.js, Express & MongoDB / SQL web apps.', 'fullstack'],
          ['fa-robot', 'Python with AI & Data Science', 'Core & Advanced Python, NumPy, Pandas, Scikit-learn, Machine Learning algorithms & AI models.', 'python-ai'],
          ['fa-shield-halved', 'Ethical Hacking & Cyber Security', 'Network security, penetration testing, Kali Linux, vulnerability assessments & counter-measures.', 'cyber-security'],
          ['fa-cubes', 'PHP & Laravel Development', 'Modern object-oriented PHP, Laravel MVC framework, Blade, Eloquent ORM, REST APIs & MySQL.', 'php-laravel'],
          ['fa-palette', 'UI/UX Design & Figma', 'Design systems, wireframing, prototyping, user research, mobile app UI & interactive Figma components.', 'ui-ux'],
          ['fa-bullhorn', 'Digital Marketing & Growth', 'SEO, Google Ads, Meta Ads, Social Media Marketing, Analytics & conversion rate optimization.', 'digital-marketing'],
          ['fa-layer-group', 'MERN Stack Engineering', 'MongoDB, Express.js, React.js, Node.js full stack architecture with JWT auth & cloud deployment.', 'mern-stack'],
          ['fa-drafting-compass', 'AutoCAD & Technical Design', '2D drafting, 3D modeling, architectural layouts, civil/mechanical engineering blueprints.', 'autocad'],
          ['fa-cloud', 'DevOps & Cloud Computing', 'Linux, Docker containers, Kubernetes, CI/CD pipelines, AWS fundamentals & server configuration.', 'devops'],
        ];
      @endphp

      @foreach($techTracks as $track)
        <div class="card card-hover p-6 cursor-pointer flex flex-col justify-between" onclick="selectCourseTrack('{{ $track[1] }}')">
          <div>
            <div class="flex items-center gap-4 mb-3">
              <div class="icon-tile">
                <i class="fas {{ $track[0] }}"></i>
              </div>
              <h3 class="font-bold text-gray-900 text-lg">{{ $track[1] }}</h3>
            </div>
            <p class="text-sm text-gray-500 leading-relaxed mb-4">{{ $track[2] }}</p>
          </div>
          <div class="pt-3 border-t border-gray-100 flex items-center justify-between text-xs font-semibold text-[#FB8454]">
            <span>Available in all 4 tenures</span>
            <span class="inline-flex items-center gap-1">Select Track &rarr;</span>
          </div>
        </div>
      @endforeach
    </div>

  </div>
</section>

{{-- ================= PLACED STUDENTS & ALUMNI SLIDER ================= --}}
<section class="section bg-white border-b border-gray-100">
  <div class="max-w-7xl mx-auto px-4 lg:px-8">
    <div class="text-center mb-12">
      <div class="inline-flex items-center gap-2 bg-gray-100 text-gray-700 px-4 py-1.5 rounded-full text-xs font-bold tracking-wide mb-4">
        <i class="fas fa-trophy text-[#FB8454]"></i> ALUMNI SUCCESS
      </div>
      <h2 class="text-3xl md:text-4xl font-extrabold text-gray-900 mb-3">
        Where Our Students Get Placed
      </h2>
      <p class="text-lg text-gray-500 max-w-2xl mx-auto">
        Hundreds of students from Polytechnic, BCA, MCA and B.Tech colleges have transformed their skills and secured great tech roles.
      </p>
    </div>

    <!-- Swiper Container for Placed Alumni -->
    <div class="swiper alumni-swiper">
      <div class="swiper-wrapper">
        @php
          $alumniList = [
            ['name' => 'Aditiya Thakur', 'role' => 'Full-Stack Developer', 'company' => 'Signore Technologies', 'image' => asset('images/aditiya.jpg'), 'pkg' => '₹4.5 LPA'],
            ['name' => 'Akshay Bhardwaj', 'role' => 'Graphic Designer', 'company' => 'Swiftedge Solutions', 'image' => asset('images/akshay.png'), 'pkg' => '₹3.8 LPA'],
            ['name' => 'Sapna', 'role' => 'Front-End Developer', 'company' => 'Unmetered Tech', 'image' => asset('images/sapna.jpg'), 'pkg' => '₹4.2 LPA'],
            ['name' => 'Sunil', 'role' => 'Graphic Designer', 'company' => 'Social GTM', 'image' => asset('images/sunil.png'), 'pkg' => '₹3.6 LPA'],
            ['name' => 'Manju', 'role' => 'Graphic Designer', 'company' => 'Cube Infotech', 'image' => asset('images/Manju.jpeg'), 'pkg' => '₹3.9 LPA'],
            ['name' => 'Saurabh Guleria', 'role' => 'UI/UX Designer', 'company' => 'App Mechanic', 'image' => asset('images/Saurabh.jpeg'), 'pkg' => '₹4.8 LPA'],
            ['name' => 'Shivdeep Singh', 'role' => 'Sr. Port Engineer', 'company' => 'Smith Enterprises', 'image' => asset('images/Shivdeep.png'), 'pkg' => '₹5.5 LPA'],
          ];
        @endphp

        @foreach($alumniList as $alumni)
          <div class="swiper-slide">
            <div class="card p-5 text-center card-hover h-full flex flex-col items-center">
              <div class="w-24 h-24 rounded-full overflow-hidden mb-4 border-2 border-[#FB8454]/30 shadow-md">
                <img src="{{ $alumni['image'] }}" alt="{{ $alumni['name'] }}" class="w-full h-full object-cover" onerror="this.src='{{ asset('images/net-coder-logo icon.png') }}';">
              </div>
              <h4 class="font-extrabold text-gray-900 text-base mb-1">{{ $alumni['name'] }}</h4>
              <p class="text-xs font-semibold text-[#FB8454] mb-1">{{ $alumni['role'] }}</p>
              <p class="text-xs text-gray-500 mb-3">{{ $alumni['company'] }}</p>
              <span class="inline-block bg-green-50 text-green-700 border border-green-200 text-xs font-bold px-2.5 py-1 rounded-full mt-auto">
                <i class="fa-solid fa-briefcase text-[10px] mr-1"></i> Placed {{ $alumni['pkg'] }}
              </span>
            </div>
          </div>
        @endforeach
      </div>
      <div class="swiper-pagination"></div>
    </div>
  </div>
</section>

{{-- ================= TRAINING DURATION & FEES (EXACT UPDATED PRICES) ================= --}}
<section id="pricing" class="section bg-[#F9FAFB] border-b border-gray-100">
  <div class="max-w-7xl mx-auto px-4 lg:px-8">

    <div class="text-center mb-10">
      <div class="inline-flex items-center gap-2 bg-gray-100 text-gray-700 px-4 py-1.5 rounded-full text-xs font-bold tracking-wide mb-4">
        <i class="fas fa-tag text-[#FB8454]"></i> TRANSPARENT PRICING
      </div>
      <h2 class="text-3xl md:text-4xl font-extrabold text-gray-900 mb-3">
        Training Duration &amp; Official Fees
      </h2>
      <p class="text-lg text-gray-500 max-w-2xl mx-auto mb-6">
        Choose in-person training at our Dharamshala campus or join live interactive classes online.
      </p>

      {{-- Mode Switcher Toggle --}}
      <div class="mode-toggle-wrap">
        <button type="button" class="mode-btn active" id="btnModeOffline" onclick="switchMode('offline')">
          <i class="fa-solid fa-building-columns"></i>
          <span>Offline (Dharamshala Campus)</span>
        </button>
        <button type="button" class="mode-btn" id="btnModeOnline" onclick="switchMode('online')">
          <i class="fa-solid fa-globe"></i>
          <span>Live Online Track</span>
        </button>
      </div>
    </div>

    {{-- Plans Grid --}}
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">

      {{-- 1. 28 Days Sprint --}}
      <div class="card p-7 flex flex-col relative">
        <div class="mb-5">
          <div class="text-xs font-bold text-blue-600 uppercase tracking-wide mb-1">Sprint Program</div>
          <h3 class="text-2xl font-black text-gray-900">28 Days</h3>
          <p class="text-sm text-gray-500">Core Foundations &amp; Mini Project</p>
        </div>

        <div class="mb-6 pb-6 border-b border-gray-100">
          <div class="flex items-baseline gap-1">
            <span class="text-3xl font-black text-gray-900 plan-price" data-offline="2500" data-online="1500">₹2,500</span>
          </div>
          <div class="text-xs text-green-600 font-semibold mt-1.5">
            <i class="fa-solid fa-check-circle mr-1"></i> Save 10% with pre-registration
          </div>
        </div>

        <ul class="space-y-3 mb-7 flex-1 text-sm text-gray-600">
          <li class="flex items-start gap-2.5">
            <i class="fas fa-check text-green-500 text-xs mt-1 flex-shrink-0"></i>
            <span>Core Programming Principles</span>
          </li>
          <li class="flex items-start gap-2.5">
            <i class="fas fa-check text-green-500 text-xs mt-1 flex-shrink-0"></i>
            <span>Git &amp; GitHub Version Control</span>
          </li>
          <li class="flex items-start gap-2.5">
            <i class="fas fa-check text-green-500 text-xs mt-1 flex-shrink-0"></i>
            <span>1 Live Practical Mini-Project</span>
          </li>
          <li class="flex items-start gap-2.5">
            <i class="fas fa-check text-green-500 text-xs mt-1 flex-shrink-0"></i>
            <span>Verified Certificate &amp; Letter</span>
          </li>
        </ul>

        <button onclick="handlePlanSelection('28_days', '28 Days')" class="btn-ghost w-full text-sm">
          Select 28 Days
        </button>
      </div>

      {{-- 2. 45 Days Major Track (POPULAR) --}}
      <div class="card card-highlight p-7 flex flex-col relative bg-white shadow-lg">
        <div class="badge-popular">MOST POPULAR TRACK</div>

        <div class="mb-5">
          <div class="text-xs font-bold text-[#FF5532] uppercase tracking-wide mb-1">Full Major Project</div>
          <h3 class="text-2xl font-black text-gray-900">45 Days</h3>
          <p class="text-sm text-gray-500">Comprehensive Practical Training</p>
        </div>

        <div class="mb-6 pb-6 border-b border-gray-100">
          <div class="flex items-baseline gap-1">
            <span class="text-3xl font-black text-[#FF5532] plan-price" data-offline="4500" data-online="3500">₹4,500</span>
          </div>
          <div class="text-xs text-green-600 font-semibold mt-1.5">
            <i class="fa-solid fa-check-circle mr-1"></i> Full Semester Credit Approved
          </div>
        </div>

        <ul class="space-y-3 mb-7 flex-1 text-sm text-gray-600">
          <li class="flex items-start gap-2.5">
            <i class="fas fa-check text-green-500 text-xs mt-1 flex-shrink-0"></i>
            <span>Complete Architecture &amp; Database Design</span>
          </li>
          <li class="flex items-start gap-2.5">
            <i class="fas fa-check text-green-500 text-xs mt-1 flex-shrink-0"></i>
            <span>2&ndash;3 Live Production Projects</span>
          </li>
          <li class="flex items-start gap-2.5">
            <i class="fas fa-check text-green-500 text-xs mt-1 flex-shrink-0"></i>
            <span>Official Industrial Training Letter</span>
          </li>
          <li class="flex items-start gap-2.5">
            <i class="fas fa-check text-green-500 text-xs mt-1 flex-shrink-0"></i>
            <span>College Synopsis &amp; Project Report Help</span>
          </li>
        </ul>

        <button onclick="handlePlanSelection('45_days', '45 Days')" class="btn-brand w-full text-sm">
          Select 45 Days Plan
        </button>
      </div>

      {{-- 3. 3 Months Tech Immersion --}}
      <div class="card p-7 flex flex-col relative">
        <div class="mb-5">
          <div class="text-xs font-bold text-purple-600 uppercase tracking-wide mb-1">Professional Level</div>
          <h3 class="text-2xl font-black text-gray-900">3 Months</h3>
          <p class="text-sm text-gray-500">Deep-Dive Engineering Track</p>
        </div>

        <div class="mb-6 pb-6 border-b border-gray-100">
          <div class="flex items-baseline gap-1">
            <span class="text-3xl font-black text-gray-900 plan-price" data-offline="12500" data-online="10500">₹12,500</span>
            <span class="text-3xl font-black text-gray-900 plan-price" data-offline="12500" data-online="9500">₹12,500</span>
          </div>
          <div class="text-xs text-green-600 font-semibold mt-1.5">
            <i class="fa-solid fa-check-circle mr-1"></i> Advanced Mastery &amp; Mentorship
          </div>
        </div>

        <ul class="space-y-3 mb-7 flex-1 text-sm text-gray-600">
          <li class="flex items-start gap-2.5">
            <i class="fas fa-check text-green-500 text-xs mt-1 flex-shrink-0"></i>
            <span>4&ndash;5 Live Practical Deployments</span>
          </li>
          <li class="flex items-start gap-2.5">
            <i class="fas fa-check text-green-500 text-xs mt-1 flex-shrink-0"></i>
            <span>REST API &amp; Cloud Deployment Skills</span>
          </li>
          <li class="flex items-start gap-2.5">
            <i class="fas fa-check text-green-500 text-xs mt-1 flex-shrink-0"></i>
            <span>1-on-1 Code Reviews with Senior Lead</span>
          </li>
          <li class="flex items-start gap-2.5">
            <i class="fas fa-check text-green-500 text-xs mt-1 flex-shrink-0"></i>
            <span>Placement Interview Preparation</span>
          </li>
        </ul>

        <button onclick="handlePlanSelection('3_months', '3 Months')" class="btn-ghost w-full text-sm">
          Select 3 Months
        </button>
      </div>

      {{-- 4. 6 Months Career Placement --}}
      <div class="card p-7 flex flex-col relative">
        <div class="mb-5">
          <div class="text-xs font-bold text-amber-600 uppercase tracking-wide mb-1">Career Diploma</div>
          <h3 class="text-2xl font-black text-gray-900">6 Months</h3>
          <p class="text-sm text-gray-500">Job-Ready Full Stack Mastery</p>
        </div>

        <div class="mb-6 pb-6 border-b border-gray-100">
          <div class="flex items-baseline gap-1">
            <span class="text-3xl font-black text-gray-900 plan-price" data-offline="25000" data-online="12000">₹25,000</span>
            <span class="text-3xl font-black text-gray-900 plan-price" data-offline="20500" data-online="15500">₹20,500</span>
          </div>
          <div class="text-xs text-green-600 font-semibold mt-1.5">
            <i class="fa-solid fa-check-circle mr-1"></i> Guaranteed Placement Support
          </div>
        </div>

        <ul class="space-y-3 mb-7 flex-1 text-sm text-gray-600">
          <li class="flex items-start gap-2.5">
            <i class="fas fa-check text-green-500 text-xs mt-1 flex-shrink-0"></i>
            <span>6+ Real Production Applications</span>
          </li>
          <li class="flex items-start gap-2.5">
            <i class="fas fa-check text-green-500 text-xs mt-1 flex-shrink-0"></i>
            <span>System Design, DevOps &amp; Cloud CI/CD</span>
          </li>
          <li class="flex items-start gap-2.5">
            <i class="fas fa-check text-green-500 text-xs mt-1 flex-shrink-0"></i>
            <span>Dedicated Placement &amp; Referrals</span>
          </li>
          <li class="flex items-start gap-2.5">
            <i class="fas fa-check text-green-500 text-xs mt-1 flex-shrink-0"></i>
            <span>Professional Career Diploma Certificate</span>
          </li>
        </ul>

        <button onclick="handlePlanSelection('6_months', '6 Months')" class="btn-ghost w-full text-sm">
          Select 6 Months
        </button>
      </div>

    </div>

    {{-- Common features reminder --}}
    <div class="mt-10 max-w-4xl mx-auto">
      <div class="bg-white border border-gray-200 rounded-2xl p-6 shadow-sm">
        <div class="text-sm font-bold text-gray-800 mb-4 text-center">Every Enrollment Includes Standard Benefits</div>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 text-sm text-gray-600">
          @foreach([
            ['fa-certificate','ISO Certificate'],
            ['fa-briefcase','Internship Letter'],
            ['fa-diagram-project','Live GitHub Projects'],
            ['fa-user-graduate','Mentor Support'],
          ] as $f)
            <div class="flex items-center justify-center gap-2">
              <i class="fas {{ $f[0] }} text-[#FB8454]"></i>
              <span class="font-medium">{{ $f[1] }}</span>
            </div>
          @endforeach
        </div>
      </div>
    </div>

  </div>
</section>

{{-- ================= PRE-REGISTRATION / ENROLLMENT FORM ================= --}}
<section id="registration" class="section bg-white">
  <div class="max-w-7xl mx-auto px-4 lg:px-8">

    <div class="text-center mb-12">
      <div class="inline-flex items-center gap-2 bg-[#FFF1EB] text-[#E8652E] px-4 py-1.5 rounded-full text-xs font-bold tracking-wide mb-4">
        <i class="fas fa-bolt text-xs"></i> FAST APPLICATION
      </div>
      <h2 class="text-3xl md:text-4xl font-extrabold text-gray-900 mb-3">
        Apply for Your Industrial Track
      </h2>
      <p class="text-lg text-gray-500 max-w-xl mx-auto">
        Reserve your seat in the upcoming batch with ₹500 or enroll in full to unlock instant LMS access.
      </p>
    </div>

    <div class="grid lg:grid-cols-5 gap-10 items-start max-w-6xl mx-auto">

      {{-- LEFT: Form (3 cols) --}}
      <div class="lg:col-span-3">
        <div class="card p-8 shadow-sm">

          <div class="flex items-center gap-2 mb-6">
            <span class="step-dot active" id="dotStep1"></span>
            <span class="step-dot" id="dotStep2"></span>
            <span class="text-xs text-gray-500 ml-2 font-semibold" id="stepLabel">Step 1 of 2 &bull; Candidate &amp; Course Details</span>
          </div>

          <form id="registrationForm" class="space-y-5" method="POST" action="{{ route('internship.register') }}">
            @csrf

            <!-- STEP 1: Basic Details First -->
            <div id="formStep1" class="space-y-5">
              <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div>
                  <label class="block text-sm font-semibold text-gray-700 mb-1.5">Full Name <span class="text-red-500">*</span></label>
                  <input type="text" id="candName" name="name" required class="input" placeholder="e.g. Rahul Sharma" value="{{ $authUser['name'] ?? '' }}">
                  <p class="text-xs text-red-500 mt-1 hidden" id="errName">Please enter candidate full name.</p>
                </div>
                <div>
                  <label class="block text-sm font-semibold text-gray-700 mb-1.5">WhatsApp / Phone Number <span class="text-red-500">*</span></label>
                  <input type="tel" id="candPhone" name="phone" required class="input" placeholder="+91 98167 32055" value="{{ $authUser['phone'] ?? '' }}">
                  <p class="text-xs text-red-500 mt-1 hidden" id="errPhone">Please enter a valid 10-digit WhatsApp number.</p>
                </div>
              </div>

              <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div>
                  <label class="block text-sm font-semibold text-gray-700 mb-1.5">Email Address <span class="text-red-500">*</span></label>
                  <input type="email" id="candEmail" name="email" required class="input" placeholder="you@example.com" value="{{ $authUser['email'] ?? '' }}">
                  <p class="text-xs text-red-500 mt-1 hidden" id="errEmail">Please enter a valid email address.</p>
                </div>
                <div>
                  <label class="block text-sm font-semibold text-gray-700 mb-1.5">Training Mode <span class="text-red-500">*</span></label>
                  <select name="mode" id="formModeSelect" required class="input">
                    <option value="offline" selected>Offline (Dharamshala Campus)</option>
                    <option value="online">Live Interactive Online</option>
                  </select>
                </div>
              </div>

              <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div>
                  <label class="block text-sm font-semibold text-gray-700 mb-1.5">Tech Specialization Track <span class="text-red-500">*</span></label>
                  <select name="track" id="preferredTrackSelect" required class="input">
                    <option value="Full-Stack Web Development" selected>Full-Stack Web Development</option>
                    <option value="Python with AI & Data Science">Python with AI &amp; Data Science</option>
                    <option value="Ethical Hacking & Cyber Security">Ethical Hacking &amp; Cyber Security</option>
                    <option value="PHP & Laravel Development">PHP &amp; Laravel Development</option>
                    <option value="UI/UX Design & Figma">UI/UX Design &amp; Figma</option>
                    <option value="Digital Marketing & Growth">Digital Marketing &amp; Growth</option>
                    <option value="MERN Stack Engineering">MERN Stack Engineering</option>
                    <option value="AutoCAD & Technical Design">AutoCAD &amp; Technical Design</option>
                  </select>
                </div>
                <div>
                  <label class="block text-sm font-semibold text-gray-700 mb-1.5">Duration <span class="text-red-500">*</span></label>
                  <select name="tenure" id="durationSelect" required class="input">
                    <option value="28_days" data-price-offline="2500" data-price-online="1500">28 Days Sprint &bull; Offline ₹2,500 / Online ₹1,500</option>
                    <option value="45_days" data-price-offline="4500" data-price-online="3500" selected>45 Days Major Track &bull; Offline ₹4,500 / Online ₹3,500</option>
                    <option value="3_months" data-price-offline="12500" data-price-online="9500">3 Months Immersion &bull; Offline ₹12,500 / Online ₹9,500</option>
                    <option value="6_months" data-price-offline="20500" data-price-online="15500">6 Months Placement &bull; Offline ₹20,500 / Online ₹15,500</option>
                  </select>
                </div>
              </div>

              {{-- Proceed CTA --}}
              <div class="pt-2">
                <button type="button" id="btnContinueToPayment" onclick="validateStep1AndProceed()" class="btn-brand w-full flex items-center justify-center gap-2 text-base py-4 font-bold shadow-md hover:shadow-lg transition">
                  <span>Continue to Payment Options</span>
                  <i class="fas fa-arrow-right"></i>
                </button>
              </div>

              <div class="flex flex-wrap items-center justify-center gap-4 text-xs text-gray-500 pt-1">
                <span class="flex items-center gap-1.5"><i class="fas fa-lock text-green-600"></i> 100% Secure Checkout</span>
                <span class="flex items-center gap-1.5"><i class="fas fa-bolt text-[#FB8454]"></i> Instant Seat Lock</span>
                <span class="flex items-center gap-1.5"><i class="fas fa-shield-halved text-blue-600"></i> Direct LMS Access</span>
              </div>
            </div>

            <!-- STEP 2: Payment Options (Revealed after basic details are grabbed) -->
            <div id="formStep2" class="space-y-5" style="display:none;">

              {{-- Candidate Details Recap Bar --}}
              <div class="bg-gradient-to-r from-orange-50 via-amber-50 to-orange-50 border border-orange-200/90 rounded-2xl p-4 flex items-center justify-between text-xs">
                <div class="space-y-1">
                  <div class="font-bold text-gray-900 flex items-center gap-2 flex-wrap">
                    <span id="recapCandidateName" class="text-sm font-extrabold text-gray-900">Rahul Sharma</span>
                    <span class="text-gray-300">&bull;</span>
                    <span class="text-gray-600 font-semibold" id="recapCandidatePhone">+91 98167 32055</span>
                  </div>
                  <div class="text-gray-600 flex items-center gap-1.5 flex-wrap">
                    <span class="inline-flex items-center px-2 py-0.5 rounded-full bg-white border border-orange-200 text-[#FB8454] font-bold" id="recapCandidateTrack">Full-Stack Web Development</span>
                    <span class="text-gray-300">&bull;</span>
                    <span class="font-medium text-gray-700" id="recapCandidateMode">Offline Campus</span>
                    <span class="text-gray-300">&bull;</span>
                    <span class="font-medium text-gray-700" id="recapCandidateDuration">45 Days</span>
                  </div>
                </div>
                <button type="button" onclick="goToStep1()" class="text-xs font-bold text-[#FB8454] hover:text-[#e06b3a] bg-white px-3 py-1.5 rounded-xl border border-orange-200 shadow-xs hover:shadow transition flex items-center gap-1.5 flex-shrink-0">
                  <i class="fas fa-pen-to-square"></i>
                  <span>Edit</span>
                </button>
              </div>

              {{-- Payment Plans --}}
              <div class="border-t border-gray-200 pt-3">
                <h4 class="text-sm font-bold text-gray-900 mb-3 flex items-center gap-2">
                  <i class="fas fa-credit-card text-[#FB8454]"></i>
                  Choose Your Admission Payment Option
                </h4>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-3 mb-4">
                  <label class="relative cursor-pointer block">
                    <input type="radio" name="payment_type" value="registration" class="peer sr-only" checked>
                    <div class="pay-option peer-checked:border-[#FB8454] peer-checked:bg-[#FFF1EB] transition">
                      <div class="flex items-center justify-between mb-1.5">
                        <span class="font-bold text-gray-900 text-sm">Lock Batch Seat</span>
                        <span class="text-xl font-black text-[#FB8454]">₹500</span>
                      </div>
                      <p class="text-xs text-gray-500 leading-relaxed">Pay ₹500 advance deposit now to lock your seat, remaining balance payable on batch start.</p>
                      <div class="text-xs text-green-700 font-bold mt-2.5 flex items-center gap-1">
                        <i class="fas fa-check-circle text-green-600"></i> Guaranteed Batch Slot
                      </div>
                    </div>
                  </label>

                  <label class="relative cursor-pointer block">
                    <input type="radio" name="payment_type" value="full" class="peer sr-only">
                    <div class="pay-option peer-checked:border-[#FB8454] peer-checked:bg-[#FFF1EB] transition">
                      <div class="flex items-center justify-between mb-1.5">
                        <span class="font-bold text-gray-900 text-sm">Full Tuition Payment</span>
                        <span class="text-xl font-black text-green-600" id="fullPaymentAmount">₹4,050</span>
                      </div>
                      <p class="text-xs text-gray-500 leading-relaxed">Includes instant 10% pre-registration discount. Unlocks complete LMS access &amp; projects.</p>
                      <div class="text-xs text-green-700 font-bold mt-2.5 flex items-center gap-1">
                        <i class="fas fa-tag text-green-600"></i> Extra 10% Saved
                      </div>
                    </div>
                  </label>
                </div>

                {{-- Summary box --}}
                <div class="bg-gray-50 rounded-2xl p-4.5 mb-4 border border-gray-100 space-y-2">
                  <div class="flex justify-between text-sm">
                    <span class="text-gray-500">Base Program Fee</span>
                    <span class="font-semibold text-gray-900" id="courseFee">₹4,500</span>
                  </div>
                  <div class="flex justify-between text-sm text-green-600" id="discountRow">
                    <span>Pre-Registration Discount (10%)</span>
                    <span class="font-semibold" id="discountAmount">&minus; ₹450</span>
                  </div>
                  <div class="border-t border-gray-200 pt-2 flex justify-between items-center">
                    <span class="text-sm font-bold text-gray-900">Total Payable Now</span>
                    <span class="text-2xl font-black text-[#FF5532]" id="totalPayable">₹500</span>
                  </div>
                </div>
              </div>

              <label class="flex items-start gap-3 text-xs text-gray-600 cursor-pointer pt-1">
                <input type="checkbox" required checked class="mt-0.5 w-4 h-4 rounded border-gray-300 text-[#FB8454] focus:ring-[#FB8454]">
                <span>I confirm my application details and agree to receive LMS credentials, official receipt slip and orientation schedule.</span>
              </label>

              <button type="submit" id="submitButton" class="btn-brand w-full flex items-center justify-center gap-2 text-base py-4 font-bold shadow-md hover:shadow-lg transition">
                <i class="fas fa-shield-halved"></i>
                <span id="submitBtnText">Pay ₹500 Deposit via Razorpay</span>
              </button>

              <button type="button" onclick="goToStep1()" class="w-full text-center text-xs text-gray-500 hover:text-gray-800 transition py-1.5 flex items-center justify-center gap-1.5 font-semibold">
                <i class="fas fa-arrow-left"></i>
                <span>Change Candidate Name, Phone or Specialization Track</span>
              </button>

              <div class="alert-success" id="successMessage" style="display:none;"></div>

              <p class="text-xs text-gray-400 text-center flex items-center justify-center gap-1.5 pt-1">
                <i class="fas fa-shield-halved text-[#FB8454]"></i>
                <span>Official Netcoder Receipt Slip generated instantly upon payment.</span>
              </p>
            </div>
          </form>
        </div>
      </div>

      {{-- RIGHT: Fast Next Steps & Advisor (2 cols) --}}
      <div class="lg:col-span-2 space-y-4">

        <div class="card p-6">
          <div class="flex items-center gap-3 mb-4">
            <div class="icon-tile">
              <i class="fas fa-list-check"></i>
            </div>
            <div>
              <div class="font-bold text-gray-900">What Happens Next?</div>
              <div class="text-xs text-gray-500">Simple 3-step admission</div>
            </div>
          </div>
          <ol class="space-y-3.5 text-sm text-gray-600">
            <li class="flex items-start gap-3">
              <span class="w-6 h-6 rounded-full bg-[#FFF1EB] text-[#FB8454] text-xs font-bold flex items-center justify-center flex-shrink-0">1</span>
              <span><strong>Instant Dashboard Access:</strong> Submit details to unlock your LMS profile and select direct pay or scholarship test.</span>
            </li>
            <li class="flex items-start gap-3">
              <span class="w-6 h-6 rounded-full bg-[#FFF1EB] text-[#FB8454] text-xs font-bold flex items-center justify-center flex-shrink-0">2</span>
              <span><strong>Upto 30% Scholarship:</strong> Take our 25-question assessment test to unlock flat 25% or 30% tuition discount.</span>
            </li>
            <li class="flex items-start gap-3">
              <span class="w-6 h-6 rounded-full bg-[#FFF1EB] text-[#FB8454] text-xs font-bold flex items-center justify-center flex-shrink-0">3</span>
              <span><strong>Batch Onboarding:</strong> Receive student ID, curriculum repository, and mentor schedule.</span>
            </li>
          </ol>
        </div>

        <div class="card p-6 bg-gray-900 border-gray-900 text-white">
          <div class="flex items-center gap-3 mb-3">
            <div class="icon-tile-solid icon-tile">
              <i class="fas fa-headset"></i>
            </div>
            <div>
              <div class="font-bold text-white">Need Guidance?</div>
              <div class="text-xs text-gray-400">Speak directly to an instructor</div>
            </div>
          </div>
          <p class="text-xs text-gray-300 leading-relaxed mb-4">
            Not sure whether to pick 45 Days or 3 Months? Our senior faculty helps you choose the track matching your college guidelines.
          </p>
          <a href="https://wa.me/919816732055" target="_blank"
             class="flex items-center justify-center gap-2 bg-white text-gray-900 font-bold py-2.5 rounded-xl text-sm hover:bg-gray-100 transition shadow-sm">
            <i class="fab fa-whatsapp text-green-600 text-base"></i>
            <span>Chat on WhatsApp: +91 98167 32055</span>
          </a>
        </div>

      </div>

    </div>
  </div>
</section>

{{-- ================= FOOTER ================= --}}
<footer class="bg-gray-950 text-white py-12 border-t border-gray-800">
  <div class="max-w-7xl mx-auto px-4 lg:px-8">
    <div class="grid md:grid-cols-4 gap-8">
      <div class="md:col-span-2">
        <a href="{{ url('/') }}" class="inline-block mb-4">
          <img src="{{ asset('images/logo.png') }}" alt="Netcoder Technology" class="h-10 w-auto">
        </a>
        <p class="text-sm text-gray-400 leading-relaxed max-w-sm mb-4">
          Netcoder Technology Dharamshala is a premier IT training and software engineering hub delivering hands-on industrial internship programs for engineering &amp; computer science students.
        </p>
        <div class="text-xs text-gray-500">
          &copy; {{ date('Y') }} Netcoder Technology. All rights reserved.
        </div>
      </div>

      <div>
        <div class="text-sm font-bold mb-3 text-white uppercase tracking-wider">Quick Links</div>
        <ul class="space-y-2 text-sm text-gray-400">
          <li><a href="{{ url('/') }}" class="hover:text-white transition">Home</a></li>
          <li><a href="{{ route('courses') }}" class="hover:text-white transition">All Courses</a></li>
          <li><a href="{{ route('industrial.training') }}" class="hover:text-white transition">Industrial Training</a></li>
          <li><a href="{{ route('lms.dashboard') }}" class="hover:text-white transition">Student LMS Dashboard</a></li>
          <li><a href="{{ url('/login') }}" class="hover:text-white transition">Student Login</a></li>
        </ul>
      </div>

      <div>
        <div class="text-sm font-bold mb-3 text-white uppercase tracking-wider">Campus Contact</div>
        <ul class="space-y-2.5 text-sm text-gray-400">
          <li class="flex items-start gap-2.5"><i class="fas fa-location-dot text-[#FB8454] mt-1"></i> <span>Near ITI, Dari, Dharamshala, HP 176057</span></li>
          <li class="flex items-center gap-2.5"><i class="fas fa-phone text-[#FB8454]"></i> <a href="tel:+919816732055" class="hover:text-white">+91 98167 32055</a></li>
          <li class="flex items-center gap-2.5"><i class="fas fa-envelope text-[#FB8454]"></i> <a href="mailto:info@netcoder.in" class="hover:text-white">info@netcoder.in</a></li>
        </ul>
      </div>
    </div>
  </div>
</footer>

{{-- ================= CLIENT JAVASCRIPT ================= --}}
<script>
  // Check if student is already authenticated
  const isAuthUser = {{ !empty($authUser) ? 'true' : 'false' }};
  let currentMode = 'offline';

  // Initialize Swiper for placed students
  document.addEventListener('DOMContentLoaded', () => {
    if (typeof Swiper !== 'undefined') {
      new Swiper('.alumni-swiper', {
        slidesPerView: 1,
        spaceBetween: 20,
        autoplay: {
          delay: 3500,
          disableOnInteraction: false,
        },
        pagination: {
          el: '.swiper-pagination',
          clickable: true,
        },
        breakpoints: {
          640: { slidesPerView: 2, spaceBetween: 20 },
          768: { slidesPerView: 3, spaceBetween: 24 },
          1024: { slidesPerView: 4, spaceBetween: 24 },
        }
      });
    }

    // Preselect based on URL parameters if present
    const urlParams = new URLSearchParams(window.location.search);
    if (urlParams.get('mode')) {
      switchMode(urlParams.get('mode'));
    }
    if (urlParams.get('track')) {
      const trackSel = document.getElementById('preferredTrackSelect');
      if (trackSel) trackSel.value = urlParams.get('track');
    }
    if (urlParams.get('program') || urlParams.get('tenure')) {
      const durSel = document.getElementById('durationSelect');
      if (durSel) durSel.value = urlParams.get('program') || urlParams.get('tenure');
    }

    updatePaymentSummary();
  });

  // ---------- Mode Switcher (Offline vs Online) ----------
  function switchMode(mode) {
    currentMode = mode;
    document.getElementById('btnModeOffline').classList.toggle('active', mode === 'offline');
    document.getElementById('btnModeOnline').classList.toggle('active', mode === 'online');

    // Update pricing cards on the page
    document.querySelectorAll('.plan-price').forEach(el => {
      const price = mode === 'offline' ? el.getAttribute('data-offline') : el.getAttribute('data-online');
      el.textContent = '₹' + parseInt(price).toLocaleString('en-IN');
    });

    const formModeSelect = document.getElementById('formModeSelect');
    if (formModeSelect) {
      formModeSelect.value = mode;
    }

    // Preselect based on URL parameters if present
    const urlParams = new URLSearchParams(window.location.search);
    if (urlParams.get('mode')) {
      switchMode(urlParams.get('mode'));
    }
    if (urlParams.get('track')) {
      const trackSel = document.getElementById('preferredTrackSelect');
      if (trackSel) trackSel.value = urlParams.get('track');
    }
    if (urlParams.get('program') || urlParams.get('tenure')) {
      const durSel = document.getElementById('durationSelect');
      if (durSel) durSel.value = urlParams.get('program') || urlParams.get('tenure');
    }

    updatePaymentSummary();
  }

  // ---------- Smooth Scroll Helpers ----------
  function scrollToRegistration() {
    const el = document.getElementById('registration');
    if (el) el.scrollIntoView({ behavior: 'smooth' });
  }

  function scrollToPricing() {
    const el = document.getElementById('pricing');
    if (el) el.scrollIntoView({ behavior: 'smooth' });
  }

  // ---------- Smart Plan Selection & Direct Dashboard Redirect ----------
  function handlePlanSelection(durationKey, durationName) {
    // If student is logged in, jump directly to LMS dashboard with track selected!
    if (isAuthUser) {
      const preferredTrack = document.getElementById('preferredTrackSelect')?.value || 'Full-Stack Web Development';
      window.location.href = "{{ route('lms.dashboard') }}?program=" + encodeURIComponent(durationKey) + "&mode=" + encodeURIComponent(currentMode) + "&track=" + encodeURIComponent(preferredTrack) + "#industrial-training-track";
      return;
    }

    // If guest, populate registration form and scroll smoothly
    const sel = document.getElementById('durationSelect');
    if (sel) {
      sel.value = durationKey;
    }
    const formMode = document.getElementById('formModeSelect');
    if (formMode) {
      formMode.value = currentMode;
    }
    // Preselect based on URL parameters if present
    const urlParams = new URLSearchParams(window.location.search);
    if (urlParams.get('mode')) {
      switchMode(urlParams.get('mode'));
    }
    if (urlParams.get('track')) {
      const trackSel = document.getElementById('preferredTrackSelect');
      if (trackSel) trackSel.value = urlParams.get('track');
    }
    if (urlParams.get('program') || urlParams.get('tenure')) {
      const durSel = document.getElementById('durationSelect');
      if (durSel) durSel.value = urlParams.get('program') || urlParams.get('tenure');
    }

    updatePaymentSummary();
    scrollToRegistration();
  }

  function selectCourseTrack(trackName) {
    const trackSel = document.getElementById('preferredTrackSelect');
    if (trackSel) {
      trackSel.value = trackName;
    }
    if (isAuthUser) {
      const dur = document.getElementById('durationSelect')?.value || '45_days';
      window.location.href = "{{ route('lms.dashboard') }}?program=" + encodeURIComponent(dur) + "&track=" + encodeURIComponent(trackName) + "&mode=" + encodeURIComponent(currentMode) + "#industrial-training-track";
      return;
    }
    scrollToRegistration();
  }

  // ---------- 2-Step Form Progression & Validation ----------
  function validateStep1AndProceed() {
    const nameInput = document.getElementById('candName');
    const phoneInput = document.getElementById('candPhone');
    const emailInput = document.getElementById('candEmail');

    const errName = document.getElementById('errName');
    const errPhone = document.getElementById('errPhone');
    const errEmail = document.getElementById('errEmail');

    if (errName) errName.classList.add('hidden');
    if (errPhone) errPhone.classList.add('hidden');
    if (errEmail) errEmail.classList.add('hidden');
    if (nameInput) nameInput.classList.remove('border-red-500', 'ring-1', 'ring-red-500');
    if (phoneInput) phoneInput.classList.remove('border-red-500', 'ring-1', 'ring-red-500');
    if (emailInput) emailInput.classList.remove('border-red-500', 'ring-1', 'ring-red-500');

    const nameVal = nameInput ? nameInput.value.trim() : '';
    const phoneVal = phoneInput ? phoneInput.value.trim() : '';
    const emailVal = emailInput ? emailInput.value.trim() : '';

    if (!nameVal || nameVal.length < 2) {
      if (errName) errName.classList.remove('hidden');
      if (nameInput) {
        nameInput.classList.add('border-red-500', 'ring-1', 'ring-red-500');
        nameInput.focus();
      }
      return;
    }

    const cleanPhone = phoneVal.replace(/[^0-9]/g, '');
    if (!phoneVal || cleanPhone.length < 10) {
      if (errPhone) errPhone.classList.remove('hidden');
      if (phoneInput) {
        phoneInput.classList.add('border-red-500', 'ring-1', 'ring-red-500');
        phoneInput.focus();
      }
      return;
    }

    if (!emailVal || !emailVal.includes('@') || !emailVal.includes('.')) {
      if (errEmail) errEmail.classList.remove('hidden');
      if (emailInput) {
        emailInput.classList.add('border-red-500', 'ring-1', 'ring-red-500');
        emailInput.focus();
      }
      return;
    }

    // Populate Recap Box in Step 2
    const trackVal = document.getElementById('preferredTrackSelect')?.value || 'Full-Stack Web Development';
    const modeVal = document.getElementById('formModeSelect')?.value || 'offline';
    const durSelect = document.getElementById('durationSelect');
    const durText = durSelect ? (durSelect.options[durSelect.selectedIndex]?.text.split('•')[0].trim() || '45 Days') : '45 Days';

    const recapName = document.getElementById('recapCandidateName');
    const recapPhone = document.getElementById('recapCandidatePhone');
    const recapTrack = document.getElementById('recapCandidateTrack');
    const recapMode = document.getElementById('recapCandidateMode');
    const recapDuration = document.getElementById('recapCandidateDuration');

    if (recapName) recapName.textContent = nameVal;
    if (recapPhone) recapPhone.textContent = phoneVal;
    if (recapTrack) recapTrack.textContent = trackVal;
    if (recapMode) recapMode.textContent = modeVal === 'offline' ? 'Offline Campus' : 'Online Live';
    if (recapDuration) recapDuration.textContent = durText;

    // Switch step views
    const step1El = document.getElementById('formStep1');
    const step2El = document.getElementById('formStep2');
    const dot1 = document.getElementById('dotStep1');
    const dot2 = document.getElementById('dotStep2');
    const stepLabel = document.getElementById('stepLabel');

    if (step1El) step1El.style.display = 'none';
    if (step2El) step2El.style.display = 'block';

    if (dot1) {
      dot1.classList.remove('active');
      dot1.classList.add('completed');
    }
    if (dot2) {
      dot2.classList.add('active');
    }
    if (stepLabel) {
      stepLabel.innerHTML = 'Step 2 of 2 &bull; Choose Payment Plan &amp; Lock Seat';
    }

    // Preselect based on URL parameters if present
    const urlParams = new URLSearchParams(window.location.search);
    if (urlParams.get('mode')) {
      switchMode(urlParams.get('mode'));
    }
    if (urlParams.get('track')) {
      const trackSel = document.getElementById('preferredTrackSelect');
      if (trackSel) trackSel.value = urlParams.get('track');
    }
    if (urlParams.get('program') || urlParams.get('tenure')) {
      const durSel = document.getElementById('durationSelect');
      if (durSel) durSel.value = urlParams.get('program') || urlParams.get('tenure');
    }

    updatePaymentSummary();

    const regSec = document.getElementById('registration');
    if (regSec) regSec.scrollIntoView({ behavior: 'smooth', block: 'start' });
  }

  function goToStep1() {
    const step1El = document.getElementById('formStep1');
    const step2El = document.getElementById('formStep2');
    const dot1 = document.getElementById('dotStep1');
    const dot2 = document.getElementById('dotStep2');
    const stepLabel = document.getElementById('stepLabel');

    if (step2El) step2El.style.display = 'none';
    if (step1El) step1El.style.display = 'block';

    if (dot1) {
      dot1.classList.add('active');
      dot1.classList.remove('completed');
    }
    if (dot2) {
      dot2.classList.remove('active');
    }
    if (stepLabel) {
      stepLabel.innerHTML = 'Step 1 of 2 &bull; Candidate &amp; Course Details';
    }

    const regSec = document.getElementById('registration');
    if (regSec) regSec.scrollIntoView({ behavior: 'smooth', block: 'start' });
  }

  // ---------- Payment Summary Live Calculation ----------
  const durationSelect = document.getElementById('durationSelect');
  const formModeSelect = document.getElementById('formModeSelect');

  if (durationSelect) {
    durationSelect.addEventListener('change', updatePaymentSummary);
  }
  if (formModeSelect) {
    formModeSelect.addEventListener('change', function () {
      switchMode(this.value);
    });
  }

  document.querySelectorAll('input[name="payment_type"]').forEach(r =>
    r.addEventListener('change', updatePaymentSummary)
  );

  function updatePaymentSummary() {
    if (!durationSelect) return;
    const opt = durationSelect.options[durationSelect.selectedIndex];
    if (!opt) return;

    const baseFee = currentMode === 'offline'
      ? parseInt(opt.getAttribute('data-price-offline') || 4500)
      : parseInt(opt.getAttribute('data-price-online') || 3500);

    const type = document.querySelector('input[name="payment_type"]:checked')?.value || 'registration';
    const discount = Math.round(baseFee * 0.10);
    const discountedFee = baseFee - discount;

    const courseFeeEl = document.getElementById('courseFee');
    const discountEl = document.getElementById('discountAmount');
    const discountRow = document.getElementById('discountRow');
    const fullPaymentAmountEl = document.getElementById('fullPaymentAmount');
    const totalPayableEl = document.getElementById('totalPayable');
    const submitBtn = document.getElementById('submitButton');
    const submitBtnText = document.getElementById('submitBtnText');

    if (courseFeeEl) courseFeeEl.textContent = '₹' + baseFee.toLocaleString('en-IN');
    if (discountEl) discountEl.innerHTML = '&minus; ₹' + discount.toLocaleString('en-IN');
    if (fullPaymentAmountEl) fullPaymentAmountEl.textContent = '₹' + discountedFee.toLocaleString('en-IN');

    const amountNow = type === 'registration' ? 500 : discountedFee;
    if (totalPayableEl) totalPayableEl.textContent = '₹' + amountNow.toLocaleString('en-IN');

    if (discountRow) {
      discountRow.style.opacity = type === 'registration' ? '0.45' : '1';
    }

    if (submitBtnText) {
      submitBtnText.textContent = type === 'registration'
        ? 'Pay ₹500 Deposit via Razorpay'
        : `Pay ₹${discountedFee.toLocaleString('en-IN')} (10% OFF) via Razorpay`;
    }
  }

  // ---------- Form Submission with Automatic Session Login & LMS Redirect ----------
  const regForm = document.getElementById('registrationForm');
  if (regForm) {
    regForm.addEventListener('submit', async function (e) {
      e.preventDefault();

      const submitButton = document.getElementById('submitButton');
      const originalHTML = submitButton.innerHTML;
      submitButton.disabled = true;
      submitButton.innerHTML = '<i class="fas fa-spinner fa-spin"></i><span>Saving Application & Connecting Gateway...</span>';

      try {
        const formData = new FormData(this);
        const payload = Object.fromEntries(formData.entries());
        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

        // 1. Register student lead & session login
        const regRes = await fetch('{{ route("internship.register") }}', {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': csrfToken,
            'Accept': 'application/json',
          },
          body: JSON.stringify(payload),
        });

        const regData = await regRes.json();
        if (!regData.success) {
          showError(regData.message || 'Registration could not be completed. Please check your details.');
          submitButton.disabled = false;
          submitButton.innerHTML = originalHTML;
          return;
        }

        // 2. Calculate fee for chosen duration & payment type
        const payType = payload.payment_type || 'registration';
        const tenure = payload.tenure || '45_days';
        const mode = payload.mode || 'offline';
        const trackName = payload.track || 'Full-Stack Web Development';
        const trackSlugMap = {
          'Full-Stack Web Development': 'full-stack-web-development',
          'Python with AI & Data Science': 'data-science-machine-learning',
          'Ethical Hacking & Cyber Security': 'cyber-security-ethical-hacking',
          'PHP & Laravel Development': 'full-stack-web-development',
          'UI/UX Design & Figma': 'ui-ux-design-masterclass',
          'Digital Marketing & Growth': 'digital-marketing-growth',
          'MERN Stack Engineering': 'full-stack-web-development',
          'AutoCAD & Technical Design': 'autocad-2d-3d'
        };
        const trackSlug = trackSlugMap[trackName] || 'full-stack-web-development';

        const durSelect = document.getElementById('durationSelect');
        const opt = durSelect ? durSelect.options[durSelect.selectedIndex] : null;
        let baseFee = 4500;
        if (opt) {
          baseFee = mode === 'offline'
            ? parseInt(opt.getAttribute('data-price-offline') || '4500', 10)
            : parseInt(opt.getAttribute('data-price-online') || '3500', 10);
        }
        const discount = Math.round(baseFee * 0.10);
        const discountedFee = baseFee - discount;
        const finalAmount = payType === 'registration' ? 500 : discountedFee;

        // 3. Initiate payment order via API
        submitButton.innerHTML = '<i class="fas fa-spinner fa-spin"></i><span>Opening Razorpay Secure Gateway...</span>';

        const checkoutRes = await fetch('{{ route("api.checkout.process") }}', {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': csrfToken,
            'Accept': 'application/json',
          },
          body: JSON.stringify({
            course_slug: trackSlug,
            tech_track: trackName,
            name: payload.name,
            full_name: payload.name,
            email: payload.email,
            phone: payload.phone,
            payment_method: 'upi',
            country: 'India',
            tenure: tenure,
            mode: mode,
            payment_plan: payType,
            amount: finalAmount
          })
        });

        const checkoutData = await checkoutRes.json();

        // 4. Trigger Razorpay Modal
        if (typeof Razorpay !== 'undefined' && checkoutData.success && checkoutData.order) {
          const order = checkoutData.order;
          const options = {
            key: order.gatewayKey || 'rzp_live_RemqBc7DHJSmfa',
            amount: order.amount,
            currency: 'INR',
            name: 'Netcoder Technology',
            description: `${trackName} - ${payType === 'registration' ? 'Seat Reservation Deposit' : 'Full Program Fee (10% OFF)'}`,
            image: "{{ asset('images/logo.png') }}",
            prefill: {
              name: payload.name,
              email: payload.email,
              contact: payload.phone
            },
            theme: { color: '#FB8454' },
            handler: async function(paymentResponse) {
              submitButton.innerHTML = '<i class="fas fa-spinner fa-spin"></i><span>Confirming Enrollment & Unlocking Dashboard...</span>';
              try {
                const verifyRes = await fetch('{{ route("api.checkout.verify") }}', {
                  method: 'POST',
                  headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                  },
                  body: JSON.stringify({
                    razorpay_payment_id: paymentResponse.razorpay_payment_id,
                    razorpay_order_id: paymentResponse.razorpay_order_id || '',
                    razorpay_signature: paymentResponse.razorpay_signature || '',
                    order_number: order.orderId
                  })
                });
                const verified = await verifyRes.json();
                if (verified.success && verified.receipt && typeof openPaymentSlipModal === 'function') {
                  openPaymentSlipModal(verified.receipt, verified.redirect || "{{ route('lms.dashboard') }}");
                } else {
                  window.location.href = verified.redirect || "{{ route('lms.dashboard') }}";
                }
              } catch (err) {
                window.location.href = "{{ route('lms.dashboard') }}";
              }
            },
            modal: {
              ondismiss: function() {
                submitButton.disabled = false;
                submitButton.innerHTML = originalHTML;
              }
            }
          };

          if (order.gatewayOrderId && order.gatewayOrderId.startsWith('order_') && !order.gatewayOrderId.startsWith('order_test_')) {
            options.order_id = order.gatewayOrderId;
          }

          try {
            const rzp = new Razorpay(options);
            rzp.on('payment.failed', function(resp) {
              alert('Payment was not completed: ' + (resp.error?.description || 'Cancelled'));
              submitButton.disabled = false;
              submitButton.innerHTML = originalHTML;
            });
            rzp.open();
            return;
          } catch (rzpErr) {
            console.warn('Razorpay open notice:', rzpErr);
          }
        }

        // Fallback: If Razorpay checkout is closed or completed offline
        const successMessage = document.getElementById('successMessage');
        if (successMessage) {
          successMessage.innerHTML = `
            <div class="flex items-start gap-3">
              <i class="fas fa-circle-check text-2xl text-green-600 mt-0.5"></i>
              <div>
                <div class="font-bold">Registration Confirmed! Opening your LMS Student Dashboard...</div>
                <div class="text-xs mt-0.5">Your seat reservation is recorded. Unlocking your student courses...</div>
              </div>
            </div>`;
          successMessage.classList.add('show');
        }

        setTimeout(() => {
          window.location.href = regData.redirect || "{{ route('lms.dashboard') }}";
        }, 500);

      } catch (err) {
        console.error(err);
        showError('Network error. Please call +91 98167 32055 or try again.');
        submitButton.disabled = false;
        submitButton.innerHTML = originalHTML;
      }
    });
  }

  function showError(msg) {
    const existing = document.querySelector('.alert-error');
    if (existing) existing.remove();

    const div = document.createElement('div');
    div.className = 'alert-error';
    div.innerHTML = '<strong>Error:</strong> ' + msg;
    const form = document.getElementById('registrationForm');
    if (form) form.appendChild(div);
    setTimeout(() => div.remove(), 6000);
  }
</script>

  @includeIf('partials.payment-receipt-slip-modal')
</body>
</html>
