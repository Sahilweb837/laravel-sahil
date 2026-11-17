@php
    $cardId = $cardId ?? 'rewardCouponCard';
    $isForPdf = !empty($isForPdf);
@endphp
<div class="netcoder-reward-coupon-card {{ $isForPdf ? 'is-for-pdf' : '' }}" id="{{ $cardId }}" style="{{ $isForPdf ? 'width: 576px !important; min-width: 576px !important; max-width: 576px !important; height: 240px !important; min-height: 240px !important; max-height: 240px !important; transform: none !important; box-shadow: none !important; margin: 0 !important;' : '' }}">
  <!-- Left Section (~63%) -->
  <div class="coupon-left">
    <!-- Festive Burst SVGs in Background -->
    <svg class="coupon-burst-top" viewBox="0 0 100 100" fill="none" xmlns="http://www.w3.org/2000/svg">
      <line x1="50" y1="50" x2="50" y2="10" stroke="#ff4726" stroke-width="2.5" stroke-linecap="round"/>
      <line x1="50" y1="50" x2="80" y2="20" stroke="#ff4726" stroke-width="2.5" stroke-linecap="round"/>
      <line x1="50" y1="50" x2="90" y2="50" stroke="#ff4726" stroke-width="2.5" stroke-linecap="round"/>
      <line x1="50" y1="50" x2="80" y2="80" stroke="#ff4726" stroke-width="2.5" stroke-linecap="round"/>
      <line x1="50" y1="50" x2="50" y2="90" stroke="#ff4726" stroke-width="2.5" stroke-linecap="round"/>
      <line x1="50" y1="50" x2="20" y2="80" stroke="#ff4726" stroke-width="2.5" stroke-linecap="round"/>
      <line x1="50" y1="50" x2="10" y2="50" stroke="#ff4726" stroke-width="2.5" stroke-linecap="round"/>
      <line x1="50" y1="50" x2="20" y2="20" stroke="#ff4726" stroke-width="2.5" stroke-linecap="round"/>
      <circle cx="50" cy="50" r="5" fill="#ff4726"/>
      <circle cx="85" cy="15" r="2.5" fill="#ff7a5c"/>
      <circle cx="15" cy="85" r="2.5" fill="#ff7a5c"/>
      <circle cx="95" cy="45" r="2" fill="#ff4726"/>
    </svg>

    <svg class="coupon-burst-bottom" viewBox="0 0 100 100" fill="none" xmlns="http://www.w3.org/2000/svg">
      <line x1="50" y1="50" x2="50" y2="15" stroke="#ff4726" stroke-width="2" stroke-linecap="round"/>
      <line x1="50" y1="50" x2="75" y2="25" stroke="#ff4726" stroke-width="2" stroke-linecap="round"/>
      <line x1="50" y1="50" x2="85" y2="50" stroke="#ff4726" stroke-width="2" stroke-linecap="round"/>
      <line x1="50" y1="50" x2="75" y2="75" stroke="#ff4726" stroke-width="2" stroke-linecap="round"/>
      <line x1="50" y1="50" x2="50" y2="85" stroke="#ff4726" stroke-width="2" stroke-linecap="round"/>
      <line x1="50" y1="50" x2="25" y2="75" stroke="#ff4726" stroke-width="2" stroke-linecap="round"/>
      <circle cx="50" cy="50" r="4" fill="#ff4726"/>
      <circle cx="80" cy="20" r="2" fill="#ff4726"/>
      <circle cx="20" cy="80" r="2" fill="#ff4726"/>
    </svg>

    <!-- 3D Gift Box Illustration SVG (Dark Charcoal Box with Red Ribbon & Floating Bubbles) -->
    <svg class="coupon-gift-illustration" viewBox="0 0 120 120" fill="none" xmlns="http://www.w3.org/2000/svg">
      <circle cx="30" cy="25" r="7" fill="#ff4726" />
      <circle cx="85" cy="20" r="4" fill="#ff4726" />
      <circle cx="100" cy="45" r="5" fill="#ff4726" />
      <circle cx="22" cy="75" r="5.5" fill="#ff4726" />
      <!-- Main Big Gift Box -->
      <g transform="translate(42, 40)">
        <rect x="5" y="24" width="48" height="42" rx="4" fill="#2d3748" />
        <rect x="23" y="24" width="12" height="42" fill="#ff4726" />
        <rect x="1" y="14" width="56" height="12" rx="3" fill="#1a202c" />
        <rect x="21" y="14" width="16" height="12" fill="#ff4726" />
        <path d="M22 14 C12 2, 2 8, 20 14 Z" fill="#ff4726" />
        <path d="M36 14 C46 2, 56 8, 38 14 Z" fill="#ff4726" />
        <circle cx="29" cy="13" r="4" fill="#e53e1e" />
      </g>
      <!-- Small Side Gift Box -->
      <g transform="translate(10, 60)">
        <rect x="4" y="15" width="26" height="24" rx="2" fill="#374151" />
        <rect x="14" y="15" width="6" height="24" fill="#ff4726" />
        <rect x="2" y="9" width="30" height="7" rx="2" fill="#1f2937" />
        <rect x="13" y="9" width="8" height="7" fill="#ff4726" />
        <path d="M13 9 C8 1, 2 5, 12 9 Z" fill="#ff4726" />
        <path d="M21 9 C26 1, 32 5, 22 9 Z" fill="#ff4726" />
      </g>
    </svg>

    <!-- Brand Logo Header -->
    <div class="coupon-logo-wrap">
      <img src="{{ asset('images/logo.png') }}" alt="Netcoder" style="height: 28px; width: auto; object-fit: contain;" onerror="this.style.display='none'">
      <div>
        <div class="coupon-logo-brand">netc<span class="dot-o">&#9679;</span>der</div>
        <div class="coupon-logo-sub">TECHNOLOGY</div>
      </div>
    </div>

    <!-- Main Content -->
    <div class="coupon-body">
      <div class="coupon-category-badge">Netcoder Technology Scholarship Test 2026-27</div>
      <h2 class="coupon-main-heading">
        REWARD<br>COUPON<span class="accent-dot">&#8226;</span>
      </h2>
      <p class="coupon-subtext">Student internship/training reward coupon</p>
      <p class="coupon-validity">Valid Until December 2026</p>
      <p class="coupon-website">www.netcoder.in</p>
    </div>

    <!-- Dynamic Student Name -->
    <div class="coupon-student-footer">
      <div class="coupon-student-label">Student Name</div>
      <div class="coupon-student-name coupon-student-name-val">NITIN KAPOOR</div>
    </div>
  </div>

  <!-- Right Section (~37%) -->
  <div class="coupon-right">
    <!-- Scalloped ticket cut-out perforation holes -->
    <div class="coupon-scallop-edge">
      <div class="coupon-scallop-hole"></div>
      <div class="coupon-scallop-hole"></div>
      <div class="coupon-scallop-hole"></div>
      <div class="coupon-scallop-hole"></div>
      <div class="coupon-scallop-hole"></div>
      <div class="coupon-scallop-hole"></div>
      <div class="coupon-scallop-hole"></div>
      <div class="coupon-scallop-hole"></div>
      <div class="coupon-scallop-hole"></div>
      <div class="coupon-scallop-hole"></div>
      <div class="coupon-scallop-hole"></div>
    </div>

    <!-- Stylized Gift Outline Icon -->
    <svg width="42" height="42" viewBox="0 0 24 24" fill="none" stroke="rgba(255,255,255,0.92)" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" xmlns="http://www.w3.org/2000/svg">
      <polyline points="20 12 20 22 4 22 4 12"></polyline>
      <rect x="2" y="7" width="20" height="5" rx="1.5"></rect>
      <line x1="12" y1="22" x2="12" y2="7"></line>
      <path d="M12 7H7.5a2.5 2.5 0 0 1 0-5C11 2 12 7 12 7z"></path>
      <path d="M12 7h4.5a2.5 2.5 0 0 0 0-5C13 2 12 7 12 7z"></path>
    </svg>

    <!-- 30% OFF -->
    <div class="coupon-off-wrap">
      <div class="coupon-off-percent">30%</div>
      <div class="coupon-off-label">OFF</div>
    </div>

    <!-- Dashed Code Box -->
    <div class="coupon-code-prompt">Your Coupon Code here</div>
    <div class="coupon-code-box">
      <div class="coupon-code-val coupon-code-display-val">NT-IDT-84920</div>
    </div>
  </div>
</div>
