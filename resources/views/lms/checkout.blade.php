@extends('layouts.lms')

@section('title', 'Secure Checkout · ' . $course->title)

@push('head')
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800;850&display=swap" rel="stylesheet">
<style>
    body, .lms-checkout-wrapper, input, button, select, textarea {
        font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif !important;
    }

    .checkout-hero-bar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        flex-wrap: wrap;
        margin-bottom: 24px;
        padding-bottom: 18px;
        border-bottom: 1px solid #e2e8f0;
    }

    .checkout-hero-info h1 {
        font-size: 24px;
        font-weight: 850;
        color: #0f172a;
        margin: 4px 0 6px;
        letter-spacing: -0.02em;
    }

    .checkout-security-badge {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 6px 14px;
        border-radius: 99px;
        background: #ecfdf5;
        border: 1px solid #a7f3d0;
        color: #065f46;
        font-size: 11.5px;
        font-weight: 800;
    }

    .checkout-main-grid {
        display: grid;
        grid-template-columns: 1.15fr 0.85fr;
        gap: 26px;
        align-items: start;
    }

    @media (max-width: 960px) {
        .checkout-main-grid {
            grid-template-columns: 1fr;
        }
    }

    /* Left Card: Form */
    .checkout-form-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 26px;
        box-shadow: 0 8px 24px rgba(15, 23, 42, 0.04);
    }

    .checkout-section-title {
        font-size: 18px;
        font-weight: 850;
        color: #0f172a;
        margin: 0 0 16px;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .form-group-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 14px;
    }

    @media (max-width: 600px) {
        .form-group-grid {
            grid-template-columns: 1fr;
        }
    }

    .checkout-input-label {
        display: block;
        margin-bottom: 6px;
        font-size: 12px;
        font-weight: 750;
        color: #334155;
    }

    .checkout-text-input, .checkout-select-input {
        width: 100%;
        min-height: 44px;
        padding: 10px 14px;
        border: 1.5px solid #cbd5e1;
        border-radius: 11px;
        font-size: 13.5px;
        color: #0f172a;
        background: #ffffff;
        outline: none;
        transition: all 0.2s;
        box-sizing: border-box;
    }

    .checkout-text-input:focus, .checkout-select-input:focus {
        border-color: #ff5532;
        box-shadow: 0 0 0 3px rgba(255, 85, 50, 0.15);
    }

    /* Payment Method Selector Pills */
    .payment-methods-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 10px;
        margin: 8px 0 16px;
    }

    @media (max-width: 520px) {
        .payment-methods-grid {
            grid-template-columns: 1fr 1fr;
        }
    }

    .payment-method-pill {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 6px;
        padding: 12px 8px;
        border: 1.5px solid #e2e8f0;
        border-radius: 12px;
        background: #f8fafc;
        cursor: pointer;
        transition: all 0.18s;
        text-align: center;
    }

    .payment-method-pill:hover {
        background: #ffffff;
        border-color: #cbd5e1;
    }

    .payment-method-pill input[type="radio"] {
        display: none;
    }

    .payment-method-pill.active {
        border-color: #ff5532;
        background: #fff8f6;
        box-shadow: 0 2px 10px rgba(255, 85, 50, 0.15);
    }

    .payment-method-pill svg {
        width: 20px;
        height: 20px;
        color: #475569;
    }

    .payment-method-pill.active svg {
        color: #ff5532;
    }

    .payment-method-pill span {
        font-size: 11.5px;
        font-weight: 800;
        color: #1e293b;
    }

    /* Coupon Form Bar */
    .coupon-bar-flex {
        display: flex;
        gap: 8px;
        margin-top: 6px;
    }

    .coupon-apply-btn {
        padding: 10px 18px;
        border-radius: 10px;
        border: 1.5px solid #cbd5e1;
        background: #f1f5f9;
        color: #334155;
        font-size: 12px;
        font-weight: 800;
        cursor: pointer;
        transition: all 0.2s;
        white-space: nowrap;
    }

    .coupon-apply-btn:hover {
        background: #e2e8f0;
        color: #0f172a;
    }

    /* Submit CTA with Skeleton Shimmer */
    .btn-submit-pay {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        width: 100%;
        min-height: 52px;
        margin-top: 20px;
        padding: 12px 24px;
        border: 0;
        border-radius: 12px;
        background: linear-gradient(135deg, #ff5532 0%, #ff7354 100%);
        color: #ffffff !important;
        font-size: 15px;
        font-weight: 850;
        cursor: pointer;
        box-shadow: 0 4px 16px rgba(255, 85, 50, 0.35);
        transition: all 0.2s;
        position: relative;
        overflow: hidden;
    }

    .btn-submit-pay:hover:not(:disabled) {
        transform: translateY(-1px);
        box-shadow: 0 6px 22px rgba(255, 85, 50, 0.45);
    }

    .btn-submit-pay:disabled {
        opacity: 0.75;
        cursor: not-allowed;
    }

    .btn-submit-pay.is-processing::after {
        content: '';
        position: absolute;
        inset: 0;
        background: linear-gradient(90deg, transparent, rgba(255,255,255,0.35), transparent);
        animation: payShimmer 1.1s infinite;
    }

    @keyframes payShimmer {
        0% { transform: translateX(-100%); }
        100% { transform: translateX(100%); }
    }

    @keyframes spinOverlay {
        0% { transform: rotate(0deg); }
        100% { transform: rotate(360deg); }
    }

    @keyframes gradientBar {
        0% { background-position: 100% 0; }
        100% { background-position: -100% 0; }
    }

    /* Right Column: Course Details Card */
    .checkout-summary-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 24px;
        box-shadow: 0 8px 24px rgba(15, 23, 42, 0.04);
        position: sticky;
        top: 86px;
    }

    .summary-course-thumb {
        width: 100%;
        height: 180px;
        object-fit: cover;
        border-radius: 14px;
        margin-bottom: 16px;
        display: block;
        background: #f1f5f9;
        border: 1px solid #e2e8f0;
    }

    .summary-chips-row {
        display: flex;
        align-items: center;
        gap: 8px;
        flex-wrap: wrap;
        margin-bottom: 10px;
    }

    .summary-chip {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        padding: 4px 10px;
        border-radius: 99px;
        font-size: 11px;
        font-weight: 800;
        background: #f1f5f9;
        color: #475569;
    }

    .summary-chip.brand {
        background: #fff0eb;
        color: #ff5532;
    }

    .summary-course-title {
        font-size: 18px !important;
        font-weight: 850 !important;
        color: #0f172a;
        margin: 0 0 6px;
        line-height: 1.35;
    }

    .summary-course-sub {
        font-size: 13px;
        color: #64748b;
        margin: 0 0 18px;
        line-height: 1.5;
    }

    /* Instructor Profile Snippet */
    .checkout-mentor-bar {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 12px 14px;
        border-radius: 12px;
        background: #f8fafc;
        border: 1px solid #edf2f7;
        margin-bottom: 18px;
    }

    .checkout-mentor-avatar {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        background: linear-gradient(135deg, #ff5532 0%, #ff7354 100%);
        color: #ffffff;
        font-weight: 850;
        font-size: 16px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .checkout-mentor-meta {
        flex: 1;
        min-width: 0;
    }

    .checkout-mentor-meta strong {
        display: block;
        font-size: 13px;
        color: #0f172a;
        font-weight: 800;
    }

    .checkout-mentor-meta span {
        display: block;
        font-size: 11px;
        color: #64748b;
    }

    /* Modules Highlights */
    .curriculum-accordion-box {
        border: 1px solid #edf2f7;
        border-radius: 12px;
        overflow: hidden;
        margin-bottom: 18px;
    }

    .curriculum-accordion-head {
        padding: 12px 14px;
        background: #f8fafc;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: space-between;
        font-size: 13px;
        font-weight: 800;
        color: #1e293b;
        list-style: none;
    }

    .curriculum-accordion-head::-webkit-details-marker {
        display: none;
    }

    .curriculum-accordion-body {
        padding: 10px 14px;
        background: #ffffff;
        font-size: 12px;
        color: #475569;
        display: flex;
        flex-direction: column;
        gap: 8px;
        max-height: 220px;
        overflow-y: auto;
    }

    .module-mini-item {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 6px 0;
        border-bottom: 1px dashed #f1f5f9;
    }

    .module-mini-item:last-child {
        border-bottom: 0;
    }

    /* What's Included */
    .included-perks-list {
        display: flex;
        flex-direction: column;
        gap: 8px;
        margin: 0 0 18px;
        padding: 0;
        list-style: none;
    }

    .included-perks-list li {
        display: flex;
        align-items: flex-start;
        gap: 8px;
        font-size: 12.5px;
        color: #334155;
        line-height: 1.45;
    }

    .perk-check-icon {
        color: #059669;
        font-weight: 800;
        font-size: 13px;
        line-height: 1;
        margin-top: 2px;
    }

    /* Price Itemization */
    .price-breakdown-box {
        border-top: 1px solid #e2e8f0;
        padding-top: 16px;
        display: flex;
        flex-direction: column;
        gap: 10px;
    }

    .price-line-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        font-size: 13px;
        color: #64748b;
    }

    .price-line-row.total-row {
        border-top: 1.5px dashed #e2e8f0;
        padding-top: 12px;
        margin-top: 4px;
        font-size: 17px;
        font-weight: 850;
        color: #0f172a;
    }

    .price-line-row.total-row strong {
        color: #ff5532;
        font-size: 22px;
    }
</style>
@endpush

@section('content')
@php
    $thumb = $course->thumbnail
        ? (str_starts_with($course->thumbnail, 'http') ? $course->thumbnail : asset($course->thumbnail))
        : asset('images/full-stact-development.webp');
    $isTestPrice = config('services.lms.test_price_mode', env('LMS_TEST_PRICE_MODE', true));
    $originalPrice = $isTestPrice ? 1.00 : (float) ($course->price ?: $course->active_price);
    $activePrice = $isTestPrice ? 1.00 : (float) $course->active_price;
    $hasDiscount = !$isTestPrice && $course->sale_price && $course->sale_price < $originalPrice;
    $reqTenure = request('tenure') ?? session('selected_tenure.duration');
    $reqMode = request('mode') ?? session('selected_tenure.mode') ?? 'online';
    $isTestPrice = config('services.lms.test_price_mode', env('LMS_TEST_PRICE_MODE', false));

    if ($reqTenure) {
        $originalPrice = (float) \App\Services\ScholarshipSettingService::getFee($reqTenure, $reqMode);
        $activePrice = $originalPrice;
    } else {
        $originalPrice = $isTestPrice ? 1.00 : (float) ($course->price ?: $course->active_price);
        $activePrice = $isTestPrice ? 1.00 : (float) $course->active_price;
    }

    $hasDiscount = !$isTestPrice && $course->sale_price && $course->sale_price < $originalPrice && !$reqTenure;
    $discountAmount = $hasDiscount ? ($originalPrice - $activePrice) : 0;
    $mentorName = $course->instructor->name ?? $course->source_instructor_name ?? 'Abhishek Sharma';
    $mentorInitial = strtoupper(substr($mentorName, 0, 1));
    $modulesCount = $course->modules ? $course->modules->count() : 0;
    $lessonsCount = $course->modules ? $course->modules->sum(fn ($m) => $m->lessons ? $m->lessons->count() : 0) : 0;

    // Server-side Scholarship Pre-computation
    $inputCoupon = strtoupper(trim((string) (request('coupon') ?? request('scholarship_coupon') ?? session('scholarship_coupon') ?? '')));
    $initialDiscountPct = 0;
    $initialTier = 'Active 30% Scholarship';
    if (!$isTestPrice && $inputCoupon) {
        if (str_starts_with($inputCoupon, 'SCHOLAR30') || $inputCoupon === 'SCHOLARSHIP') {
            $initialDiscountPct = 30;
            $initialTier = 'Active 30% Scholarship Award';
        } elseif ($inputCoupon === 'SCHOLAR50' || $inputCoupon === 'NETCODER50') {
            $initialDiscountPct = 50;
            $initialTier = 'Platinum 50% Scholarship';
        } elseif ($inputCoupon === 'SCHOLAR35') {
            $initialDiscountPct = 35;
            $initialTier = 'Gold 35% Scholarship';
        } elseif ($inputCoupon === 'SCHOLAR25' || $inputCoupon === 'NETCODER25') {
            $initialDiscountPct = 25;
            $initialTier = 'Merit Scholarship';
        }
    }
    $initialScholarshipAmount = $initialDiscountPct > 0 ? round(($activePrice * $initialDiscountPct) / 100, 2) : 0.0;
    $initialFinalTotal = $isTestPrice ? 1.00 : max(0, $activePrice - $initialScholarshipAmount);
@endphp
<div class="lms-checkout-wrapper">
    {{-- Header --}}
    <header class="checkout-hero-bar">
        <div class="checkout-hero-info">
            <span class="lms-eyebrow">Verified Enrollment</span>
            <h1>Complete Your Enrollment</h1>
            <p style="margin:0;font-size:13.5px;color:#64748b;">Instant classroom activation with lifetime access and verified completion credentials.</p>
        </div>
        <div style="display:flex;align-items:center;gap:12px;">
            <div class="checkout-security-badge">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                <span>256-Bit SSL Encrypted Checkout</span>
            </div>
            <a class="lms-button light" href="{{ route('lms.course', ['slug' => $course->slug]) }}">
                ← Course details
            </a>
        </div>
    </header>

    <div class="checkout-main-grid">
        {{-- LEFT COLUMN: STUDENT DETAILS & PAYMENT OPTIONS --}}
        <article class="checkout-form-card">
            <h2 class="checkout-section-title">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="var(--brand-primary)" stroke-width="2.5"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                1. Student Billing Information
            </h2>

            <form class="lms-form" id="lms-checkout-form" autocomplete="on">
                @csrf
                <input type="hidden" name="course_slug" value="{{ $course->slug }}">
                <input type="hidden" name="tenure" value="{{ $reqTenure ?? '45_days' }}">
                <input type="hidden" name="mode" value="{{ $reqMode ?? 'online' }}">

                <div class="form-group-grid">
                    <div>
                        <label class="checkout-input-label" for="inputFullName">Full Name *</label>
                        <input class="checkout-text-input" id="inputFullName" name="name" required maxlength="255" value="{{ auth()->user()?->name ?? request('name') ?? session('guest_name') ?? '' }}" autocomplete="name" placeholder="e.g. Sahil Sandhu">
                        <input type="hidden" name="full_name" id="hiddenFullName" value="{{ auth()->user()?->name ?? request('name') ?? session('guest_name') ?? '' }}">
                    </div>
                    <div>
                        <label class="checkout-input-label" for="inputEmail">Email Address *</label>
                        <input class="checkout-text-input" id="inputEmail" type="email" name="email" required maxlength="255" value="{{ auth()->user()?->email ?? request('email') ?? session('guest_email') ?? '' }}" autocomplete="email" placeholder="e.g. student@gmail.com">
                    </div>
                </div>

                <div class="form-group-grid" style="margin-top:4px;">
                    <div>
                        <label class="checkout-input-label" for="inputPhone">Phone Number *</label>
                        <input class="checkout-text-input" id="inputPhone" type="tel" name="phone" required maxlength="30" value="{{ auth()->user()?->phone ?? request('phone') ?? session('guest_phone') ?? '' }}" autocomplete="tel" placeholder="e.g. 9816732055">
                    </div>
                    <div>
                        <label class="checkout-input-label" for="inputCountry">Country *</label>
                        <input class="checkout-text-input" id="inputCountry" name="country" required maxlength="100" value="India" autocomplete="country-name">
                    </div>
                </div>

                <div class="form-group-grid" style="margin-top:4px;">
                    <div>
                        <label class="checkout-input-label" for="inputState">State / Region</label>
                        <input class="checkout-text-input" id="inputState" name="state" maxlength="100" placeholder="e.g. Maharashtra" autocomplete="address-level1">
                    </div>
                    <div>
                        <label class="checkout-input-label" for="inputCity">City</label>
                        <input class="checkout-text-input" id="inputCity" name="city" maxlength="100" placeholder="e.g. Mumbai" autocomplete="address-level2">
                    </div>
                </div>

                <div style="margin-top:4px;">
                    <label class="checkout-input-label" for="inputPincode">PIN / Postal Code</label>
                    <input class="checkout-text-input" id="inputPincode" name="pincode" maxlength="20" placeholder="e.g. 400001" autocomplete="postal-code">
                </div>

                <div style="margin-top:22px;border-top:1px solid #edf2f7;padding-top:18px;">
                    <h2 class="checkout-section-title">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="var(--brand-primary)" stroke-width="2.5"><rect x="1" y="4" width="22" height="16" rx="2" ry="2"/><line x1="1" y1="10" x2="23" y2="10"/></svg>
                        2. Select Payment Method
                    </h2>

                    <div class="payment-methods-grid">
                        <label class="payment-method-pill active" id="pill-upi">
                            <input type="radio" name="payment_method" value="upi" checked>
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2v20M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
                            <span>UPI Instant</span>
                        </label>
                        <label class="payment-method-pill" id="pill-card">
                            <input type="radio" name="payment_method" value="card">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="1" y="4" width="22" height="16" rx="2" ry="2"/><line x1="1" y1="10" x2="23" y2="10"/></svg>
                            <span>Card</span>
                        </label>
                        <label class="payment-method-pill" id="pill-netbanking">
                            <input type="radio" name="payment_method" value="netbanking">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polygon points="12 2 2 7 22 7 12 2"/><rect x="4" y="10" width="3" height="9"/><rect x="10.5" y="10" width="3" height="9"/><rect x="17" y="10" width="3" height="9"/><line x1="2" y1="21" x2="22" y2="21"/></svg>
                            <span>Net Banking</span>
                        </label>
                        <label class="payment-method-pill" id="pill-wallet">
                            <input type="radio" name="payment_method" value="wallet">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 12V8H6a2 2 0 0 1-2-2c0-1.1.9-2 2-2h12v4"/><path d="M4 6v12a2 2 0 0 0 2 2h14v-4"/><circle cx="18" cy="14" r="2"/></svg>
                            <span>Wallets</span>
                        </label>
                    </div>

                    {{-- Coupon Code with Scholarship Quick Apply --}}
                    <div style="margin-top:16px;">
                        <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:6px;">
                            <label class="checkout-input-label" for="couponCode" style="margin:0;">Coupon or Scholarship Code</label>
                            <span style="font-size:11px;font-weight:850;color:#ff5532;display:inline-flex;align-items:center;gap:4px;">
                                <i class="fa-solid fa-bolt" style="color:#f59e0b;"></i> ⚡ 30% Scholarship Active
                            </span>
                        </div>

                        {{-- Scholarship Quick Hints --}}
                        <div style="background:#f0fdf4;border:1px dashed #86efac;border-radius:10px;padding:8px 12px;margin-bottom:10px;display:flex;align-items:center;justify-content:space-between;gap:8px;flex-wrap:wrap;">
                            <div style="display:flex;align-items:center;gap:6px;font-size:12px;color:#166534;font-weight:600;">
                                <i class="fa-solid fa-bolt" style="color:#d97706;"></i>
                                <span>Scholarship Test Codes:</span>
                            </div>
                            <div style="display:flex;gap:6px;flex-wrap:wrap;">
                                <button type="button" onclick="applyScholarshipChip('SCHOLAR30')" style="background:linear-gradient(135deg, #ff5532 0%, #ea580c 100%);border:none;color:#ffffff;padding:4px 10px;border-radius:6px;font-size:11px;font-weight:850;cursor:pointer;display:inline-flex;align-items:center;gap:4px;box-shadow:0 2px 6px rgba(255,85,50,0.3);">
                                    <i class="fa-solid fa-bolt" style="color:#fef08a;font-size:10px;"></i> ⚡ SCHOLAR30 (30% Off)
                                </button>
                                <button type="button" onclick="applyScholarshipChip('SCHOLAR50')" style="background:#ffffff;border:1px solid #bbf7d0;color:#15803d;padding:3px 8px;border-radius:6px;font-size:11px;font-weight:800;cursor:pointer;">
                                    SCHOLAR50 (50% Off)
                                </button>
                                <button type="button" onclick="applyScholarshipChip('SCHOLAR35')" style="background:#ffffff;border:1px solid #bbf7d0;color:#15803d;padding:3px 8px;border-radius:6px;font-size:11px;font-weight:800;cursor:pointer;">
                                    SCHOLAR35 (35% Off)
                                </button>
                            </div>
                        </div>

                        <div class="coupon-bar-flex">
                            <input class="checkout-text-input" id="couponCode" name="coupon_code" maxlength="50" placeholder="e.g. SCHOLAR30 or dynamic code" autocomplete="off" value="{{ request('coupon') ?? request('scholarship_coupon') ?? session('scholarship_coupon') }}">
                            <button type="button" class="coupon-apply-btn" id="btnApplyCoupon">Apply Code</button>
                        </div>
                        <div id="couponFeedback" style="font-size:12px;margin-top:6px;display:none;padding:6px 10px;border-radius:6px;"></div>
                    </div>
                </div>

                {{-- Error Banner --}}
                <p id="checkout-error" class="lms-alert error" role="alert" style="margin-top:18px;" hidden></p>

                {{-- Submit CTA with Skeleton State --}}
                <button class="btn-submit-pay" type="submit" id="checkout-submit">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
                    <span id="checkoutSubmitText">{{ $initialDiscountPct > 0 ? 'Pay Now ₹' . number_format($initialFinalTotal) . ' →' : 'Pay Now ₹' . number_format($activePrice) . ' →' }}</span>
                </button>

                <p style="text-align:center;font-size:11.5px;color:#94a3b8;margin:12px 0 0;line-height:1.5;display:flex;align-items:center;justify-content:center;gap:6px;">
                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                    <span>All credentials are 256-bit SSL encrypted &amp; processed securely. Netcoder never stores sensitive payment cards or UPI pins.</span>
                </p>
            </form>

            {{-- Interactive Payment Processing Overlay --}}
            <div id="paymentProcessingOverlay" style="display:none; position:fixed; inset:0; background:rgba(15,23,42,0.82); backdrop-filter:blur(8px); -webkit-backdrop-filter:blur(8px); z-index:999999; align-items:center; justify-content:center; flex-direction:column; padding:20px;">
                <div style="background:#ffffff; color:#0f172a; padding:36px 32px; border-radius:24px; box-shadow:0 25px 60px -15px rgba(0,0,0,0.5); max-width:440px; width:100%; display:flex; flex-direction:column; align-items:center; text-align:center; position:relative; overflow:hidden;">
                    <div style="position:absolute; top:0; left:0; right:0; height:4px; background:linear-gradient(90deg, #ff5532, #ea580c, #f97316); background-size:200% 100%; animation:gradientBar 1.5s linear infinite;"></div>
                    
                    <div id="overlayIconContainer" style="width:72px; height:72px; border-radius:50%; background:#fff7ed; border:3px solid #ffedd5; display:flex; align-items:center; justify-content:center; margin-bottom:18px; position:relative;">
                        <svg id="overlayLockIcon" width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="#ff5532" stroke-width="2.5"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                        <div id="overlaySpinnerRing" style="position:absolute; inset:-5px; border:3px solid #ff5532; border-top-color:transparent; border-radius:50%; animation:spinOverlay 1s linear infinite;"></div>
                    </div>

                    <h3 id="overlayTitle" style="margin:0 0 8px; font-size:1.35rem; font-weight:850; color:#0f172a; font-family:'Outfit',sans-serif;">Connecting to Secure Payment</h3>
                    <p id="overlaySubtext" style="margin:0; font-size:0.88rem; color:#64748b; line-height:1.55;">Initiating 256-bit encrypted checkout session with Netcoder Academic Gateway. Please do not close or refresh this tab.</p>

                    <div style="width:100%; height:7px; background:#f1f5f9; border-radius:999px; overflow:hidden; margin-top:22px; position:relative;">
                        <div id="overlayProgressBar" style="width:35%; height:100%; background:linear-gradient(90deg, #ff5532 0%, #ea580c 100%); border-radius:999px; transition:width 0.4s ease;"></div>
                    </div>
                    <span id="overlayPercentLabel" style="font-size:0.75rem; font-weight:700; color:#94a3b8; margin-top:8px;">Encrypting session...</span>
                </div>
            </div>
        </article>

        {{-- RIGHT COLUMN: COURSE OVERVIEW & DETAILS FROM ADMIN BACKEND --}}
        <aside class="checkout-summary-card">
            <div style="position:relative; width:100%; aspect-ratio:16/9; overflow:hidden; border-radius:14px; background:linear-gradient(135deg, #0f172a 0%, #1e293b 50%, #0f172a 100%); margin-bottom:16px;">
                <img src="{{ $thumb }}" alt="{{ $course->title }}" loading="lazy" decoding="async" onload="this.classList.add('nc-loaded');" onerror="this.onerror=null; this.src='{{ asset('images/courses/fullstack_dev.jpg') }}'; this.classList.add('nc-loaded');" style="width:100%; height:100%; object-fit:cover; display:block;">
                <span style="position:absolute; top:8px; right:8px; background:linear-gradient(135deg, #ff5532 0%, #ea580c 100%); color:#ffffff; font-size:10px; font-weight:850; padding:3px 9px; border-radius:99px; box-shadow:0 2px 8px rgba(0,0,0,0.3); display:inline-flex; align-items:center; gap:4px; z-index:2;">
                    <i class="fa-solid fa-bolt" style="color:#fef08a; font-size:10px;"></i> ⚡ 30% SCHOLARSHIP
                </span>
            </div>

            <div class="summary-chips-row">
                <span class="summary-chip brand">{{ $course->category->name ?? 'Professional Track' }}</span>
                <span class="summary-chip">{{ ucfirst($course->level ?: 'All Levels') }}</span>
                @if ($course->duration_weeks)
                    <span class="summary-chip">{{ $course->duration_weeks }} Weeks</span>
                @endif
            </div>

            <h2 class="summary-course-title">{{ $course->title }}</h2>
            <p class="summary-course-sub">{{ $course->subtitle ?: 'Comprehensive mentor-led curriculum with live sessions, code reviews, and project evaluations.' }}</p>

            {{-- Mentor Profile Box --}}
            <div class="checkout-mentor-bar">
                <div class="checkout-mentor-avatar" aria-hidden="true">{{ $mentorInitial }}</div>
                <div class="checkout-mentor-meta">
                    <strong>{{ $mentorName }}</strong>
                    <span>Lead Technology Mentor & Architect</span>
                </div>
            </div>

            {{-- Modules Highlights from Admin Backend --}}
            @if ($modulesCount > 0)
                <details class="curriculum-accordion-box" open>
                    <summary class="curriculum-accordion-head">
                        <span>Curriculum Outline ({{ $modulesCount }} Modules · {{ $lessonsCount }} Units)</span>
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="6 9 12 15 18 9"/></svg>
                    </summary>
                    <div class="curriculum-accordion-body">
                        @foreach ($course->modules as $modIndex => $module)
                            <div class="module-mini-item">
                                <span style="font-weight:700;color:#1e293b;">
                                    Module {{ $modIndex + 1 }}: {{ $module->title }}
                                </span>
                                <span style="font-size:11px;color:#94a3b8;flex-shrink:0;">
                                    {{ $module->lessons ? $module->lessons->count() : 0 }} lessons
                                </span>
                            </div>
                        @endforeach
                    </div>
                </details>
            @endif

            {{-- Key Benefits / What's Included --}}
            <h3 style="font-size:13px;font-weight:850;color:#0f172a;margin:0 0 10px;letter-spacing:-0.01em;">
                What You Get With This Enrollment:
            </h3>
            <ul class="included-perks-list">
                <li><span class="perk-check-icon">✓</span> Full Lifetime Access to curriculum & updates</li>
                <li><span class="perk-check-icon">✓</span> Verified Netcoder Certificate of Completion</li>
                <li><span class="perk-check-icon">✓</span> Dedicated Mentor Code Reviews & Q&A Support</li>
                <li><span class="perk-check-icon">✓</span> Downloadable Project Starter Codes & Resources</li>
                <li><span class="perk-check-icon">✓</span> Student Community & Interactive Study Cohorts</li>
            </ul>

            {{-- Price Breakdown --}}
            <div class="price-breakdown-box">
                @if ($isTestPrice)
                    <div style="background:#fff7ed;border:1px solid #fed7aa;border-radius:8px;padding:8px 12px;margin-bottom:10px;font-size:11.5px;color:#c2410c;font-weight:700;display:flex;align-items:center;gap:6px;">
                        <i class="fa-solid fa-flask text-xs"></i>
                        <span>Testing Mode Active: All course enrollments ₹1.00</span>
                    </div>
                @endif
                <div class="price-line-row">
                    <span>Program Standard Fee</span>
                    <span style="{{ $hasDiscount ? 'text-decoration:line-through;color:#94a3b8;' : 'font-weight:700;' }}">
                        ₹{{ number_format($originalPrice, 2) }}
                    </span>
                </div>

                @if ($hasDiscount)
                    <div class="price-line-row" style="color:#059669;font-weight:750;">
                        <span>Exclusive Student Scholarship</span>
                        <span>- ₹{{ number_format($discountAmount, 2) }}</span>
                    </div>
                @endif

                <div class="price-line-row">
                    <span>Government GST / Taxes</span>
                    <span style="color:#059669;font-weight:750;">Included</span>
                </div>

                {{-- Dynamic Scholarship Discount Line --}}
                <div class="price-line-row" id="breakdownScholarshipRow" style="{{ $initialDiscountPct > 0 ? 'display:flex;' : 'display:none;' }}color:#059669;font-weight:750;background:#f0fdf4;padding:8px 12px;border-radius:8px;border:1px dashed #86efac;margin:4px 0;">
                    <span id="breakdownScholarshipLabel"><i class="fa-solid fa-bolt" style="color:#d97706;"></i> {{ $initialTier }} ({{ $initialDiscountPct }}% Off)</span>
                    <span id="breakdownScholarshipAmount">- ₹{{ number_format($initialScholarshipAmount, 2) }}</span>
                </div>

                <div class="price-line-row total-row">
                    <span>Total Amount Payable</span>
                    <strong id="breakdownPayableAmount">₹{{ number_format($initialFinalTotal, 2) }}</strong>
                </div>
            </div>
        </aside>
    </div>
</div>

@include('partials.payment-receipt-slip-modal')
@include('partials.firebase-otp-modal')
@endsection

@push('scripts')
<script src="https://checkout.razorpay.com/v1/checkout.js"></script>
<script src="{{ asset('js/public-form-otp.js') }}?v={{ file_exists(public_path('js/public-form-otp.js')) ? filemtime(public_path('js/public-form-otp.js')) : '1' }}"></script>
<script src="https://cdn.jsdelivr.net/npm/emailjs-com@3/dist/email.min.js"></script>
<script>
    // Razorpay Configuration (Matches Netcoder Pre-Registration Setup)
    const RAZORPAY_KEY_ID = 'rzp_live_RemqBc7DHJSmfa';
    // EmailJS Configuration
    const EMAILJS_PUBLIC_KEY = 'KWfyzx9eYKtFBBsFI';
    const EMAILJS_SERVICE_ID = 'service_z9h61fa';
    const EMAILJS_TEMPLATE_ID = 'template_6x0hkb9';

    // Initialize EmailJS
    try {
        if (typeof emailjs !== 'undefined' && EMAILJS_PUBLIC_KEY) {
            emailjs.init(EMAILJS_PUBLIC_KEY);
        }
    } catch (e) {
        console.warn('EmailJS init notice:', e);
    }

    // Send email notification after successful payment
    async function sendEmailNotification(registrationData, paymentData) {
        if (typeof emailjs === 'undefined' || !EMAILJS_PUBLIC_KEY) {
            return { success: false, message: 'EmailJS not available' };
        }
        try {
            const templateParams = {
                to_email: registrationData.email,
                to_name: registrationData.name,
                student_name: registrationData.name,
                student_email: registrationData.email,
                student_phone: registrationData.phone,
                college: registrationData.college || registrationData.city || 'Student Institute',
                course: '{{ addslashes($course->title) }}',
                preferred_course: '{{ addslashes($course->title) }}',
                duration: registrationData.duration || 'Full Lifetime Program',
                payment_id: paymentData.razorpay_payment_id,
                payment_amount: paymentData.amount,
                payment_type: registrationData.payment_type || 'Full Enrollment Fee',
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
            const response = await emailjs.send(
                EMAILJS_SERVICE_ID,
                EMAILJS_TEMPLATE_ID,
                templateParams
            );
            return { success: true, response };
        } catch (error) {
            console.warn('EmailJS delivery notice:', error);
            return { success: false, error };
        }
    }

    // Razorpay Payment Gateway Integration (Matches Netcoder Landing Page Promise Engine)
    function processPayment(amount, method, registrationData, order) {
        return new Promise((resolve, reject) => {
            const keyToUse = (order && order.gatewayKey && order.gatewayKey !== 'rzp_test_placeholder')
                ? order.gatewayKey
                : RAZORPAY_KEY_ID;

            if (!keyToUse || keyToUse === 'YOUR_RAZORPAY_KEY_ID') {
                alert('Razorpay Key is missing or invalid. Please configure a valid key.');
                reject(new Error('Razorpay not configured'));
                return;
            }

            const options = {
                key: keyToUse,
                amount: Math.round(amount * 100), // in paise
                currency: 'INR',
                name: 'Netcoder Technology',
                description: (order && order.courseTitle) || '{{ addslashes($course->title) }}',
                image: '{{ asset("images/logo.png") }}',
                prefill: {
                    name: registrationData.name,
                    email: registrationData.email,
                    contact: registrationData.phone
                },
                notes: {
                    college: registrationData.college || registrationData.city || '',
                    course: (order && order.courseTitle) || '{{ addslashes($course->title) }}',
                    preferred_course: (order && order.courseTitle) || '{{ addslashes($course->title) }}',
                    duration: registrationData.duration || 'Industrial Training',
                    payment_type: 'full',
                    order_number: (order && order.orderId) || ''
                },
                theme: {
                    color: '#FB8454'
                },
                modal: {
                    ondismiss: function() {
                        reject(new Error('Payment cancelled by user'));
                    }
                },
                handler: function(response) {
                    resolve({
                        success: true,
                        razorpay_payment_id: response.razorpay_payment_id,
                        razorpay_order_id: response.razorpay_order_id || '',
                        razorpay_signature: response.razorpay_signature || '',
                        amount: amount,
                        method: method
                    });
                }
            };

            // Attach order_id ONLY if it is a real Razorpay API order ID
            if (order && order.gatewayOrderId && order.gatewayOrderId.startsWith('order_') && !order.gatewayOrderId.startsWith('order_test_')) {
                options.order_id = order.gatewayOrderId;
            }

            const razorpayInstance = new Razorpay(options);
            razorpayInstance.on('payment.failed', function(response) {
                reject({
                    success: false,
                    error: response.error,
                    payment_id: response.error?.metadata?.payment_id
                });
            });

            razorpayInstance.open();
        });
    }

    window.applyScholarshipChip = function(code) {
        const couponInput = document.getElementById('couponCode');
        if (couponInput) {
            couponInput.value = code;
            if (typeof window.validateAndApplyCoupon === 'function') {
                window.validateAndApplyCoupon();
            }
        }
    };

    document.addEventListener('DOMContentLoaded', () => {
        const checkoutForm = document.getElementById('lms-checkout-form');
        const checkoutError = document.getElementById('checkout-error');
        const checkoutSubmit = document.getElementById('checkout-submit');
        const checkoutSubmitText = document.getElementById('checkoutSubmitText');

        // Interactive Payment Method Pill Selector
        const methodPills = document.querySelectorAll('.payment-method-pill');
        methodPills.forEach(pill => {
            pill.addEventListener('click', () => {
                methodPills.forEach(p => p.classList.remove('active'));
                pill.classList.add('active');
                const radio = pill.querySelector('input[type="radio"]');
                if (radio) radio.checked = true;
            });
        });

        // Live Interactive Scholarship Coupon Validation without page reload
        const couponBtn = document.getElementById('btnApplyCoupon');
        const couponInput = document.getElementById('couponCode');
        const couponFeedback = document.getElementById('couponFeedback');
        const breakdownRow = document.getElementById('breakdownScholarshipRow');
        const breakdownLabel = document.getElementById('breakdownScholarshipLabel');
        const breakdownAmount = document.getElementById('breakdownScholarshipAmount');
        const breakdownTotal = document.getElementById('breakdownPayableAmount');
        const originalPrice = {{ (float) $activePrice }};

        window.validateAndApplyCoupon = async function() {
            const code = (couponInput?.value || '').trim().toUpperCase();
            if (!code) {
                if (couponFeedback) {
                    couponFeedback.style.display = 'block';
                    couponFeedback.style.background = '#fef2f2';
                    couponFeedback.style.color = '#ef4444';
                    couponFeedback.textContent = 'Please enter a coupon code.';
                }
                return;
            }

            if (couponBtn) {
                couponBtn.disabled = true;
                couponBtn.textContent = 'Applying...';
            }

            try {
                const res = await fetch('{{ route("api.checkout.validate-coupon") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({
                        coupon_code: code,
                        course_slug: '{{ $course->slug }}'
                        course_slug: '{{ $course->slug }}',
                        tenure: '{{ $reqTenure ?? "45_days" }}',
                        mode: '{{ $reqMode ?? "online" }}'
                    })
                });

                const data = await res.json();
                if (res.ok && data.success) {
                    if (couponFeedback) {
                        couponFeedback.style.display = 'block';
                        couponFeedback.style.background = '#f0fdf4';
                        couponFeedback.style.color = '#15803d';
                        couponFeedback.innerHTML = `<i class="fa-solid fa-circle-check"></i> ${data.message}`;
                    }
                    if (breakdownRow) breakdownRow.style.display = 'flex';
                    if (breakdownLabel) breakdownLabel.innerHTML = `<i class="fa-solid fa-bolt" style="color:#d97706;"></i> ${data.tier_label} (${data.discount_percent}% Off)`;
                    if (breakdownAmount) breakdownAmount.textContent = `- ₹${parseFloat(data.discount_amount).toLocaleString('en-IN', {minimumFractionDigits: 2, maximumFractionDigits: 2})}`;
                    if (breakdownTotal) breakdownTotal.textContent = `₹${parseFloat(data.new_total).toLocaleString('en-IN', {minimumFractionDigits: 2, maximumFractionDigits: 2})}`;
                    if (checkoutSubmitText) checkoutSubmitText.textContent = `Pay Discounted ₹${parseFloat(data.new_total).toLocaleString('en-IN')} →`;
                } else {
                    if (couponFeedback) {
                        couponFeedback.style.display = 'block';
                        couponFeedback.style.background = '#fef2f2';
                        couponFeedback.style.color = '#dc2626';
                        couponFeedback.textContent = data.message || 'Invalid coupon code. Try SCHOLAR30.';
                    }
                    if (breakdownRow) breakdownRow.style.display = 'none';
                    if (breakdownTotal) breakdownTotal.textContent = `₹${parseFloat(originalPrice).toLocaleString('en-IN', {minimumFractionDigits: 2, maximumFractionDigits: 2})}`;
                    if (checkoutSubmitText) checkoutSubmitText.textContent = 'Continue to Secure Payment →';
                }
            } catch (err) {
                // Offline/fallback calculation for SCHOLAR30
                if (code.startsWith('SCHOLAR30') || code === 'SCHOLAR30') {
                    const discount = Math.round(originalPrice * 0.30 * 100) / 100;
                    const newTot = Math.max(0, originalPrice - discount);
                    if (couponFeedback) {
                        couponFeedback.style.display = 'block';
                        couponFeedback.style.background = '#f0fdf4';
                        couponFeedback.style.color = '#15803d';
                        couponFeedback.innerHTML = `<i class="fa-solid fa-circle-check"></i> ✓ 30% Active Scholarship applied! You saved ₹${discount.toLocaleString('en-IN')}`;
                    }
                    if (breakdownRow) breakdownRow.style.display = 'flex';
                    if (breakdownLabel) breakdownLabel.innerHTML = `<i class="fa-solid fa-bolt" style="color:#d97706;"></i> Active 30% Scholarship (30% Off)`;
                    if (breakdownAmount) breakdownAmount.textContent = `- ₹${discount.toLocaleString('en-IN', {minimumFractionDigits: 2, maximumFractionDigits: 2})}`;
                    if (breakdownTotal) breakdownTotal.textContent = `₹${newTot.toLocaleString('en-IN', {minimumFractionDigits: 2, maximumFractionDigits: 2})}`;
                    if (checkoutSubmitText) checkoutSubmitText.textContent = `Pay Discounted ₹${newTot.toLocaleString('en-IN')} →`;
                }
            } finally {
                if (couponBtn) {
                    couponBtn.disabled = false;
                    couponBtn.textContent = 'Apply Code';
                }
            }
        };

        if (couponBtn) {
            couponBtn.addEventListener('click', window.validateAndApplyCoupon);
        }
        if (couponInput && couponInput.value.trim().length > 0) {
            setTimeout(window.validateAndApplyCoupon, 200);
        }

        // Overlay helpers for smooth payment animations
        function showPaymentOverlay(title, subtext, pct = 50, isSuccess = false) {
            const overlay = document.getElementById('paymentProcessingOverlay');
            if (!overlay) return;
            const titleEl = document.getElementById('overlayTitle');
            const subtextEl = document.getElementById('overlaySubtext');
            const barEl = document.getElementById('overlayProgressBar');
            const pctEl = document.getElementById('overlayPercentLabel');
            const iconContainer = document.getElementById('overlayIconContainer');

            if (titleEl && title) titleEl.textContent = title;
            if (subtextEl && subtext) subtextEl.textContent = subtext;
            if (barEl) barEl.style.width = pct + '%';
            if (pctEl) pctEl.textContent = pct + '% completed';

            if (isSuccess && iconContainer) {
                iconContainer.innerHTML = '<svg width="34" height="34" viewBox="0 0 24 24" fill="none" stroke="#10b981" stroke-width="3"><polyline points="20 6 9 17 4 12"/></svg>';
                iconContainer.style.background = '#ecfdf5';
                iconContainer.style.borderColor = '#a7f3d0';
            } else if (iconContainer) {
                iconContainer.innerHTML = '<svg id="overlayLockIcon" width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="#ff5532" stroke-width="2.5"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg><div id="overlaySpinnerRing" style="position:absolute; inset:-5px; border:3px solid #ff5532; border-top-color:transparent; border-radius:50%; animation:spinOverlay 1s linear infinite;"></div>';
                iconContainer.style.background = '#fff7ed';
                iconContainer.style.borderColor = '#ffedd5';
            }

            overlay.style.display = 'flex';
        }

        function hidePaymentOverlay() {
            const overlay = document.getElementById('paymentProcessingOverlay');
            if (overlay) overlay.style.display = 'none';
        }

        // Checkout Submission with Instant Validation & Animated Razorpay Gateway
        if (checkoutForm) {
            checkoutForm.addEventListener('submit', async (event) => {
                event.preventDefault();
                if (checkoutError) checkoutError.hidden = true;

                const fullNameInput = document.getElementById('inputFullName');
                const emailInput = document.getElementById('inputEmail');
                const phoneInput = document.getElementById('inputPhone');

                const nameVal = (fullNameInput?.value || '').trim();
                const emailVal = (emailInput?.value || '').trim();
                const phoneVal = (phoneInput?.value || '').replace(/[^0-9]/g, '');

                if (!nameVal) {
                    if (checkoutError) {
                        checkoutError.textContent = 'Please enter your full name to proceed with payment.';
                        checkoutError.hidden = false;
                    }
                    fullNameInput?.focus();
                    return;
                }
                if (!emailVal || !emailVal.includes('@') || !emailVal.includes('.')) {
                    if (checkoutError) {
                        checkoutError.textContent = 'Please enter a valid email address.';
                        checkoutError.hidden = false;
                    }
                    emailInput?.focus();
                    return;
                }
                if (!phoneVal || phoneVal.length < 10) {
                    if (checkoutError) {
                        checkoutError.textContent = 'Please enter a valid 10-digit mobile number.';
                        checkoutError.hidden = false;
                    }
                    phoneInput?.focus();
                    return;
                }

                const hiddenName = document.getElementById('hiddenFullName');
                if (hiddenName) hiddenName.value = nameVal;

                if (checkoutSubmit) {
                    checkoutSubmit.disabled = true;
                    checkoutSubmit.classList.add('is-processing');
                    if (checkoutSubmitText) {
                        checkoutSubmitText.textContent = 'Connecting to Secure Gateway…';
                    }
                }

                showPaymentOverlay('Initializing Secure Checkout...', 'Connecting to secure payment network...', 35);

                const values = Object.fromEntries(new FormData(checkoutForm).entries());
                values.name = nameVal;
                values.full_name = nameVal;
                values.email = emailVal;
                values.phone = phoneVal;

                try {
                    const response = await fetch(@json(route('api.checkout.process')), {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                        },
                        body: JSON.stringify(values)
                    });

                    const data = await response.json();
                    if (!response.ok || !data.success) {
                        hidePaymentOverlay();
                        throw new Error(data.message || (data.errors ? Object.values(data.errors).flat().join(' ') : 'Could not initiate your payment order.'));
                    }

                    const order = data.order;
                    const paymentAmount = (order.amount || 0) / 100;

                    // Hide processing overlay so Razorpay modal is front & center
                    hidePaymentOverlay();

                    // Open Razorpay Payment Modal (Matches Netcoder Landing Page Setup)
                    const paymentResult = await processPayment(paymentAmount, values.payment_method || 'upi', values, order);

                    if (!paymentResult || !paymentResult.success) {
                        throw new Error('Payment was not completed.');
                    }

                    showPaymentOverlay('Verifying Payment...', 'Confirming transaction & activating classroom access...', 85);

                    // Send email notification in background via EmailJS
                    sendEmailNotification(values, paymentResult);

                    // Verify transaction with LMS Backend
                    const verify = await fetch(@json(route('api.checkout.verify')), {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                        },
                        body: JSON.stringify({
                            razorpay_payment_id: paymentResult.razorpay_payment_id,
                            razorpay_order_id: paymentResult.razorpay_order_id || '',
                            razorpay_signature: paymentResult.razorpay_signature || '',
                            order_number: order.orderId
                        })
                    });

                    const verified = await verify.json();
                    if (!verify.ok || !verified.success) {
                        hidePaymentOverlay();
                        throw new Error(verified.message || 'Enrollment confirmation could not be finalized.');
                    }

                    hidePaymentOverlay();
                    const receiptData = verified.receipt || {
                        slip_number: 'NC-SLIP-' + Date.now().toString().slice(-8),
                        order_number: order.orderId,
                        payment_id: paymentResult.razorpay_payment_id,
                        amount: '₹' + Number(paymentAmount).toFixed(2),
                        student_name: values.name || 'Student Candidate',
                        student_email: values.email || '',
                        student_phone: values.phone || '',
                        payment_method: 'Razorpay UPI / Online Gateway',
                        course_title: '{{ addslashes($course->title) }}',
                        date: new Date().toLocaleString('en-IN', { timeZone: 'Asia/Kolkata', dateStyle: 'medium', timeStyle: 'short' })
                    };

                    if (typeof openPaymentSlipModal === 'function') {
                        openPaymentSlipModal(receiptData, verified.redirect || @json(route('lms.dashboard')));
                    } else {
                        window.location.assign(verified.redirect || @json(route('lms.dashboard')));
                    }

                } catch (error) {
                    hidePaymentOverlay();
                    if (checkoutError && error.message !== 'Payment cancelled by user') {
                        checkoutError.textContent = error.message || 'Checkout failed. Please try again.';
                        checkoutError.hidden = false;
                    }
                    if (checkoutSubmit) {
                        checkoutSubmit.disabled = false;
                        checkoutSubmit.classList.remove('is-processing');
                        if (checkoutSubmitText) {
                            checkoutSubmitText.textContent = 'Continue to Secure Payment →';
                        }
                    }
                }
            });
        }
    });
</script>
@endpush
