{{-- =========================================================================
     NETCODER SCHOLARSHIP PROMO POPUP MODAL
     Faithful replica of Coursera Plus Scholarship Offer (media_1794566539822_709b4bbe.png)
     THEME: Strictly styled with Netcoder :root design tokens from style.css:
       --first-color: #ff5532 (Netcoder Signature Coral / Red-Orange)
       --second-color: #575757 (Slate / Muted Gray)
       --text-color: #111 (Charcoal Primary Text)
       --body-color: #fff (Pure White Card Canvas)
       --shadow: rgba(0, 0, 0, 0.1) 0px 10px 50px
       --normal-font-size: .938rem
       --small-font-size: .813rem
       --smaller-font-size: .75rem
     NO CARD BORDER - CLEAN, PREMIUM, BORDERLESS DESIGN
     OFFER: Save 10% up to 30% while paying course fees by taking scholarship test
     ========================================================================= --}}

<!-- MODAL OVERLAY -->
<div id="scholarshipPromoModalOverlay" class="nc-promo-overlay" aria-hidden="true" role="dialog" aria-modal="true" style="display: none;">
  <div class="nc-promo-backdrop" onclick="closeScholarshipPromoModal()"></div>
  
  <div class="nc-promo-card">
    <!-- Close Button (X) -->
    <button type="button" class="nc-promo-close-btn" onclick="closeScholarshipPromoModal()" aria-label="Close Scholarship Offer">
      <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
        <line x1="18" y1="6" x2="6" y2="18"></line>
        <line x1="6" y1="6" x2="18" y2="18"></line>
      </svg>
    </button>

    <!-- Top Visual Row: Netcoder Brand + PLUS Tag & Floating Perforated Receipt -->
    <div class="nc-promo-top-stage">
      <!-- Netcoder Brand + PLUS Badge (Matches "coursera PLUS") -->
      <div class="nc-promo-brand">
        <a href="{{ url('/') }}" class="nc-promo-logo-link" title="Netcoder Technology">
          <img height="1129" width="2534" src="{{ asset('images/logo.webp') }}"
               alt="Netcoder Technology" 
               class="nc-promo-logo" 
               onerror="this.src='{{ asset('images/header-logo.svg') }}';">
        </a>
        <span class="nc-promo-plus-tag">PLUS</span>
      </div>

      <!-- FLOATING SLANTED RECEIPT TICKET (Exact visual structure from reference) -->
      <div class="nc-promo-ticket-container">
        <div class="nc-paper-ticket">
          <!-- Pinned Edge Stickers -->
          <div class="nc-sticker-pin nc-sticker-growth">GROWTH</div>
          <div class="nc-sticker-pin nc-sticker-skills">SKILLS</div>
          <div class="nc-sticker-pin nc-sticker-possibility">POSSIBILITY</div>
          <div class="nc-sticker-pin nc-sticker-ahead">GETTING AHEAD</div>

          <!-- Ticket Header -->
          <div class="nc-ticket-header">
            <span class="nc-ticket-brand">netcoder <strong>PLUS</strong></span>
          </div>

          <!-- Ticket Dotted Line Items -->
          <div class="nc-ticket-checklist">
            <div class="nc-ticket-row">
              <span class="nc-ticket-row-title">26+ CAREER TRACKS</span>
              <span class="nc-ticket-dots"></span>
              <span class="nc-ticket-icon">&#9998;</span>
            </div>
            <div class="nc-ticket-row">
              <span class="nc-ticket-row-title">10% TO 30% FEE WAIVER</span>
              <span class="nc-ticket-dots"></span>
              <span class="nc-ticket-icon">&#9201;</span>
            </div>
            <div class="nc-ticket-row">
              <span class="nc-ticket-row-title">ONLINE SCHOLARSHIP TEST</span>
              <span class="nc-ticket-dots"></span>
              <span class="nc-ticket-icon">&#128188;</span>
            </div>
          </div>

          <!-- Partner Tech Circles -->
          <div class="nc-ticket-partner-circles">
            <!-- Google -->
            <div class="nc-partner-dot" title="Google Partner Ecosystem">
              <svg viewBox="0 0 24 24" width="13" height="13">
                <path fill="#4285F4" d="M23.745 12.27c0-.7-.06-1.4-.19-2.07H12v4.51h6.6c-.29 1.52-1.14 2.82-2.4 3.68v3.05h3.88c2.27-2.09 3.665-5.17 3.665-9.17z"/>
                <path fill="#34A853" d="M12 24c3.24 0 5.95-1.08 7.93-2.91l-3.88-3.05c-1.08.72-2.45 1.16-4.05 1.16-3.12 0-5.77-2.1-6.72-4.93H1.24v3.15C3.26 21.36 7.33 24 12 24z"/>
                <path fill="#FBBC05" d="M5.28 14.27c-.25-.72-.38-1.49-.38-2.27s.13-1.55.38-2.27V6.58H1.24C.45 8.15 0 9.92 0 12s.45 3.85 1.24 5.42l4.04-3.15z"/>
                <path fill="#EA4335" d="M12 4.75c1.77 0 3.35.61 4.6 1.8l3.42-3.42C17.95 1.19 15.24 0 12 0 7.33 0 3.26 2.64 1.24 6.58l4.04 3.15c.95-2.83 3.6-4.98 6.72-4.98z"/>
              </svg>
            </div>
            <!-- Adobe -->
            <div class="nc-partner-dot" title="Adobe Creative Tech">
              <span style="color: #ff0000; font-weight: 900; font-size: 11px; line-height: 1;">A</span>
            </div>
            <!-- IBM -->
            <div class="nc-partner-dot" title="IBM Skills">
              <span style="color: #054ada; font-weight: 900; font-size: 8px; letter-spacing: -0.5px;">IBM</span>
            </div>
            <!-- Microsoft -->
            <div class="nc-partner-dot" title="Microsoft Technologies">
              <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1px; width: 11px; height: 11px;">
                <div style="background: #f25022;"></div>
                <div style="background: #7fba00;"></div>
                <div style="background: #00a4ef;"></div>
                <div style="background: #ffb900;"></div>
              </div>
            </div>
          </div>

          <!-- Barcode Graphic with Code -->
          <div class="nc-ticket-barcode-wrap">
            <div class="nc-barcode-strip"></div>
            <span class="nc-barcode-id">NET-SCH-2026-PLUS</span>
          </div>
        </div>

        <!-- 20-POINT SCALLOPED STARBURST STAMP (Strictly in Netcoder --first-color) -->
        <div class="nc-starburst-seal">
          <svg class="nc-starburst-shape" viewBox="0 0 100 100">
            <!-- 20-Point Starburst / Scalloped Seal Polygon -->
            <polygon points="
              50.0,0.0 57.7,6.7 65.5,3.4 71.7,11.5 80.0,10.0 84.4,19.3 92.4,19.6 94.6,29.6 100.0,31.7 99.7,42.0 102.0,45.0 99.7,58.0 100.0,68.3 94.6,70.4 92.4,80.4 84.4,80.7 80.0,90.0 71.7,88.5 65.5,96.6 57.7,93.3 50.0,100.0 42.3,93.3 34.5,96.6 28.3,88.5 20.0,90.0 15.6,80.7 7.6,80.4 5.4,70.4 0.0,68.3 0.3,58.0 -2.0,45.0 0.3,42.0 0.0,31.7 5.4,29.6 7.6,19.6 15.6,19.3 20.0,10.0 28.3,11.5 34.5,3.4 42.3,6.7" 
              class="nc-starburst-poly" />
          </svg>
          <div class="nc-starburst-content">
            <span class="nc-starburst-strike">REGULAR FEE</span>
            <div class="nc-starburst-rate">
              10% - 30%<small>OFF</small>
            </div>
            <span class="nc-starburst-eff">SCHOLARSHIP GRANT</span>
          </div>
        </div>
      </div>
    </div>

    <!-- MAIN BODY COPY (Styled with Netcoder --text-color & --second-color) -->
    <div class="nc-promo-copy">
      <h2 class="nc-promo-heading">
        Save <span class="nc-highlight-price">10% up to 30%</span> while paying course fees
      </h2>
      <p class="nc-promo-subtext">
        Take our quick online scholarship test before enrolling! Qualify with your merit score and unlock an instant <strong>10% to 30% fee discount</strong> on Industrial Training &amp; IT Career Bootcamps.
      </p>

      <!-- Primary Action CTA Button (Styled with Netcoder --first-color) -->
      <a href="{{ route('scholarship.test') }}" class="nc-promo-save-btn" onclick="handleScholarshipModalSubmit()">
        <span>Take Scholarship Test &bull; Save 10% - 30%</span>
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
          <line x1="5" y1="12" x2="19" y2="12"></line>
          <polyline points="12 5 19 12 12 19"></polyline>
        </svg>
      </a>

      <!-- Quick Trust Assurance -->
      <div class="nc-promo-trust">
        <i class="fa-solid fa-shield-halved nc-trust-icon"></i>
        <span>Free online test &bull; Instant 10% - 30% scholarship coupon &bull; Applied directly at course fee payment</span>
      </div>
    </div>
  </div>
</div>

<!-- FLOATING TRIGGER PILL (Bottom Right Corner - Strictly in Netcoder --first-color) -->
<button type="button" id="ncFloatingScholarshipPill" class="nc-floating-pill" onclick="openScholarshipPromoModal()" aria-label="Open Scholarship Offer">
  <span class="nc-floating-icon">&#127891;</span>
  <span class="nc-floating-label">Scholarship Test</span>
  <span class="nc-floating-tag">10% - 30% OFF</span>
</button>

<!-- =========================================================================
     CSS STYLES FOR POPUP (STRICTLY WIRED TO :root CSS TOKENS FROM style.css)
     ========================================================================= -->
<style>
/* Enforce Theme Design Tokens */
:root {
  --header-height: 3.5rem;
  --first-color: #ff5532;
  --second-color: #575757;
  --text-color: #111;
  --body-color: #fff;
  --shadow: rgba(0, 0, 0, 0.1) 0px 10px 50px;
  --normal-font-size: .938rem;
  --small-font-size: .813rem;
  --smaller-font-size: .75rem;
  --z-tooltip: 10;
  --z-fixed: 100;
}

@media screen and (min-width: 1024px) {
  :root {
    --normal-font-size: 1rem;
    --small-font-size: .875rem;
    --smaller-font-size: .813rem;
  }
}

/* Modal Overlay Wrapper */
.nc-promo-overlay {
  position: fixed;
  inset: 0;
  width: 100vw;
  height: 100vh;
  z-index: 999999;
  display: flex;
  align-items: center;
  justify-content: center;
  padding: 18px;
  box-sizing: border-box;
}

/* Dimmed Dark Backdrop with Blur */
.nc-promo-backdrop {
  position: absolute;
  inset: 0;
  background: rgba(17, 17, 17, 0.72);
  backdrop-filter: blur(8px);
  -webkit-backdrop-filter: blur(8px);
  animation: ncBackdropIn 0.25s ease-out forwards;
}
@keyframes ncBackdropIn {
  from { opacity: 0; }
  to { opacity: 1; }
}

/* Netcoder Modal Card with --body-color: #fff and --shadow (NO BORDERS - Completely Clean) */
.nc-promo-card {
  position: relative;
  z-index: 10;
  width: 100%;
  max-width: 550px;
  background: var(--body-color, #fff);
  color: var(--text-color, #111);
  border-radius: 24px;
  padding: 34px 36px 32px;
  box-shadow: 0 25px 70px -10px rgba(0, 0, 0, 0.25), 0 10px 30px -5px rgba(0, 0, 0, 0.12);
  border: none !important;
  outline: none !important;
  font-family: 'Poppins', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
  overflow: visible;
  box-sizing: border-box;
  animation: ncCardPop 0.3s cubic-bezier(0.16, 1, 0.3, 1) forwards;
}
@keyframes ncCardPop {
  from {
    opacity: 0;
    transform: scale(0.93) translateY(20px);
  }
  to {
    opacity: 1;
    transform: scale(1) translateY(0);
  }
}

/* Close (X) Button Top-Right */
.nc-promo-close-btn {
  position: absolute;
  top: 16px;
  right: 16px;
  width: 34px;
  height: 34px;
  border: none;
  background: rgba(0, 0, 0, 0.05);
  color: var(--second-color, #575757);
  cursor: pointer;
  display: flex;
  align-items: center;
  justify-content: center;
  border-radius: 50%;
  transition: all 0.2s ease;
  z-index: 30;
}
.nc-promo-close-btn:hover {
  background: rgba(255, 85, 50, 0.12);
  color: var(--first-color, #ff5532);
  transform: rotate(90deg);
}

/* Top Stage with Brand & Floating Ticket */
.nc-promo-top-stage {
  display: flex;
  justify-content: space-between;
  align-items: flex-start;
  position: relative;
  min-height: 155px;
  margin-bottom: 22px;
}

/* Brand Box (Netcoder + PLUS Tag) */
.nc-promo-brand {
  display: inline-flex;
  align-items: center;
  gap: 10px;
  padding-top: 6px;
}
.nc-promo-logo-link {
  display: inline-flex;
  align-items: center;
  text-decoration: none;
}
.nc-promo-logo {
  height: 38px;
  width: auto;
  max-width: 175px;
  object-fit: contain;
  display: block;
}
.nc-promo-plus-tag {
  font-size: var(--smaller-font-size, .75rem);
  font-weight: 800;
  letter-spacing: 0.06em;
  color: var(--body-color, #fff);
  background: var(--first-color, #ff5532);
  padding: 3px 9px;
  border-radius: 6px;
  text-transform: uppercase;
  box-shadow: 0 4px 10px rgba(255, 85, 50, 0.3);
}

/* Floating Slanted Receipt Ticket */
.nc-promo-ticket-container {
  position: absolute;
  top: -10px;
  right: 14px;
  z-index: 5;
  animation: ncReceiptDrift 4s ease-in-out infinite;
}
@keyframes ncReceiptDrift {
  0%, 100% { transform: translateY(0) rotate(8deg); }
  50% { transform: translateY(-7px) rotate(9.5deg); }
}

.nc-paper-ticket {
  position: relative;
  width: 170px;
  background: #ffffff;
  color: var(--text-color, #111);
  border-radius: 12px;
  padding: 12px 14px 10px;
  box-shadow: 0 16px 36px rgba(0, 0, 0, 0.12);
  border: 1.5px solid #eef2f6;
  border-bottom: 3px dashed #cbd5e1;
}

/* Ticket Pinned Stickers */
.nc-sticker-pin {
  position: absolute;
  font-size: 7.5px;
  font-weight: 900;
  letter-spacing: 0.03em;
  padding: 2px 6px;
  border-radius: 3px;
  box-shadow: 0 3px 8px rgba(0, 0, 0, 0.18);
  text-transform: uppercase;
  z-index: 12;
  white-space: nowrap;
}
.nc-sticker-growth {
  top: -6px;
  left: -12px;
  background: #f59e0b;
  color: #fff;
  transform: rotate(-12deg);
}
.nc-sticker-skills {
  top: 26px;
  left: -16px;
  background: var(--first-color, #ff5532);
  color: #fff;
  transform: rotate(-8deg);
}
.nc-sticker-possibility {
  bottom: 28px;
  left: -16px;
  background: #ea580c;
  color: #fff;
  transform: rotate(-14deg);
}
.nc-sticker-ahead {
  top: 48px;
  right: -14px;
  background: var(--second-color, #575757);
  color: #fff;
  transform: rotate(10deg);
}

/* Ticket Inside Elements */
.nc-ticket-header {
  text-align: left;
  padding-bottom: 5px;
  border-bottom: 1px dashed #cbd5e1;
  margin-bottom: 7px;
}
.nc-ticket-brand {
  font-size: 10px;
  font-weight: 800;
  color: var(--text-color, #111);
  letter-spacing: 0.02em;
}
.nc-ticket-brand strong {
  background: var(--first-color, #ff5532);
  color: #fff;
  padding: 1px 4px;
  border-radius: 3px;
  font-size: 8px;
  margin-left: 2px;
}

.nc-ticket-checklist {
  display: flex;
  flex-direction: column;
  gap: 4px;
  margin-bottom: 6px;
}
.nc-ticket-row {
  display: flex;
  align-items: center;
  font-size: 7.5px;
  font-weight: 700;
  color: var(--second-color, #575757);
  line-height: 1.2;
}
.nc-ticket-row-title {
  white-space: nowrap;
}
.nc-ticket-dots {
  flex: 1;
  border-bottom: 1px dotted #94a3b8;
  margin: 0 4px;
  height: 4px;
}
.nc-ticket-icon {
  font-size: 8.5px;
  color: var(--first-color, #ff5532);
}

/* Partner Logos Row */
.nc-ticket-partner-circles {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 5px 2px;
  margin-bottom: 5px;
  border-top: 1px dashed #e2e8f0;
  border-bottom: 1px dashed #e2e8f0;
}
.nc-partner-dot {
  width: 20px;
  height: 20px;
  border-radius: 50%;
  background: #f8fafc;
  border: 1px solid #e2e8f0;
  display: flex;
  align-items: center;
  justify-content: center;
}

/* Ticket Barcode Graphic */
.nc-ticket-barcode-wrap {
  display: flex;
  flex-direction: column;
  align-items: center;
  gap: 2px;
}
.nc-barcode-strip {
  width: 100%;
  height: 16px;
  background: repeating-linear-gradient(
    90deg,
    #111 0px,
    #111 2px,
    transparent 2px,
    transparent 4px,
    #111 4px,
    #111 6px,
    transparent 6px,
    transparent 7px,
    #111 7px,
    #111 10px,
    transparent 10px,
    transparent 12px
  );
  border-radius: 1px;
}
.nc-barcode-id {
  font-size: 7px;
  font-family: monospace;
  font-weight: 700;
  color: var(--second-color, #575757);
  letter-spacing: 0.08em;
}

/* 20-Point Scalloped Starburst Badge in --first-color: #ff5532 */
.nc-starburst-seal {
  position: absolute;
  top: -24px;
  right: -24px;
  width: 96px;
  height: 96px;
  z-index: 20;
  display: flex;
  align-items: center;
  justify-content: center;
  transform: rotate(-6deg);
  animation: ncSealPulse 3s ease-in-out infinite alternate;
}
@keyframes ncSealPulse {
  from { transform: rotate(-6deg) scale(1); }
  to { transform: rotate(-3deg) scale(1.06); }
}

.nc-starburst-shape {
  position: absolute;
  inset: 0;
  width: 100%;
  height: 100%;
  filter: drop-shadow(0 6px 16px rgba(255, 85, 50, 0.45));
}
.nc-starburst-poly {
  fill: var(--first-color, #ff5532);
  stroke: #e04423;
  stroke-width: 1.5;
}
.nc-starburst-content {
  position: relative;
  z-index: 2;
  text-align: center;
  color: #ffffff;
  padding: 4px;
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
}
.nc-starburst-strike {
  font-size: 7.5px;
  font-weight: 700;
  text-decoration: line-through;
  opacity: 0.9;
  line-height: 1.1;
  letter-spacing: 0.04em;
}
.nc-starburst-rate {
  font-size: 13px;
  font-weight: 900;
  line-height: 1.1;
  letter-spacing: -0.3px;
  white-space: nowrap;
}
.nc-starburst-rate small {
  font-size: 8.5px;
  font-weight: 800;
  margin-left: 2px;
}
.nc-starburst-eff {
  font-size: 6.5px;
  font-weight: 800;
  background: #ffffff;
  color: var(--first-color, #ff5532);
  padding: 1px 4px;
  border-radius: 3px;
  margin-top: 2px;
  white-space: nowrap;
  letter-spacing: 0.02em;
}

/* Main Text Copy */
.nc-promo-copy {
  margin-top: 6px;
}
.nc-promo-heading {
  font-size: 26px;
  font-weight: 850;
  line-height: 1.25;
  color: var(--text-color, #111);
  margin: 0 0 12px 0;
  letter-spacing: -0.5px;
}
.nc-highlight-price {
  color: var(--first-color, #ff5532);
}
.nc-promo-subtext {
  font-size: var(--normal-font-size, .938rem);
  line-height: 1.6;
  color: var(--second-color, #575757);
  margin: 0 0 22px 0;
  max-width: 480px;
}

/* Primary CTA Button (in --first-color: #ff5532) */
.nc-promo-save-btn {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  gap: 8px;
  background: var(--first-color, #ff5532);
  color: var(--body-color, #fff) !important;
  font-size: var(--normal-font-size, .938rem);
  font-weight: 700;
  padding: 14px 34px;
  border-radius: 10px;
  text-decoration: none !important;
  box-shadow: 0 8px 24px rgba(255, 85, 50, 0.35);
  transition: all 0.22s ease;
  cursor: pointer;
  letter-spacing: 0.01em;
}
.nc-promo-save-btn:hover {
  background: #e64522;
  color: var(--body-color, #fff) !important;
  transform: translateY(-2px);
  box-shadow: 0 12px 30px rgba(255, 85, 50, 0.5);
}

/* Trust Footnote */
.nc-promo-trust {
  display: flex;
  align-items: center;
  gap: 6px;
  margin-top: 14px;
  font-size: var(--smaller-font-size, .75rem);
  color: var(--second-color, #575757);
}
.nc-trust-icon {
  color: var(--first-color, #ff5532);
  font-size: 12px;
}

/* Bottom Right Floating Pill (Strictly in --first-color: #ff5532) */
.nc-floating-pill {
  position: fixed;
  bottom: 24px;
  right: 24px;
  z-index: 99998;
  display: inline-flex;
  align-items: center;
  gap: 8px;
  padding: 10px 16px 10px 12px;
  background: var(--first-color, #ff5532);
  color: var(--body-color, #fff);
  border: 2px solid var(--body-color, #fff);
  border-radius: 50px;
  box-shadow: 0 10px 25px rgba(255, 85, 50, 0.45);
  cursor: pointer;
  font-family: inherit;
  font-size: var(--small-font-size, .813rem);
  font-weight: 700;
  transition: all 0.22s ease;
  animation: ncFloatPulse 3.2s infinite;
}
@keyframes ncFloatPulse {
  0%, 100% { box-shadow: 0 10px 25px rgba(255, 85, 50, 0.45); }
  50% { box-shadow: 0 12px 32px rgba(255, 85, 50, 0.7), 0 0 0 4px rgba(255, 85, 50, 0.25); }
}
.nc-floating-pill:hover {
  transform: translateY(-3px) scale(1.02);
  background: #e64522;
}
.nc-floating-icon {
  font-size: 16px;
}
.nc-floating-label {
  letter-spacing: -0.2px;
}
.nc-floating-tag {
  background: #ffffff;
  color: var(--first-color, #ff5532);
  font-size: 10px;
  font-weight: 800;
  padding: 2px 7px;
  border-radius: 20px;
}

/* Responsive adjustments */
@media (max-width: 600px) {
  .nc-promo-card {
    padding: 24px 20px 22px;
    border-radius: 16px;
  }
  .nc-promo-top-stage {
    min-height: auto;
    flex-direction: column;
    gap: 16px;
    margin-bottom: 16px;
  }
  .nc-promo-ticket-container {
    position: relative;
    top: 0;
    right: 0;
    margin: 10px auto 16px auto;
    animation: none;
    transform: rotate(2deg);
  }
  .nc-paper-ticket {
    width: 190px;
  }
  .nc-promo-heading {
    font-size: 21px;
    margin-bottom: 10px;
  }
  .nc-promo-subtext {
    font-size: var(--small-font-size, .813rem);
    margin-bottom: 18px;
  }
  .nc-promo-save-btn {
    width: 100%;
    font-size: var(--normal-font-size, .938rem);
    padding: 13px 20px;
    box-sizing: border-box;
  }
  .nc-floating-pill {
    bottom: 16px;
    right: 16px;
    padding: 8px 12px;
    font-size: var(--small-font-size, .813rem);
  }
}
</style>

<!-- =========================================================================
     JAVASCRIPT CONTROLLER
     ========================================================================= -->
<script>
(function () {
  const STORAGE_KEY = 'nc_scholarship_promo_dismissed_v4';
  const MODAL_ID = 'scholarshipPromoModalOverlay';

  window.openScholarshipPromoModal = function () {
    const modal = document.getElementById(MODAL_ID);
    if (!modal) return;
    modal.style.display = 'flex';
    document.body.style.overflow = 'hidden';
  };

  window.closeScholarshipPromoModal = function () {
    const modal = document.getElementById(MODAL_ID);
    if (!modal) return;
    modal.style.display = 'none';
    document.body.style.overflow = '';
    try {
      sessionStorage.setItem(STORAGE_KEY, Date.now().toString());
    } catch (e) {}
  };

  window.handleScholarshipModalSubmit = function () {
    try {
      sessionStorage.setItem(STORAGE_KEY, Date.now().toString());
    } catch (e) {}
  };

  // Close on Escape Key
  document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape') {
      window.closeScholarshipPromoModal();
    }
  });

  // Automatically trigger modal after 4 seconds on initial session visit
  function initAutoPromo() {
    try {
      const dismissed = sessionStorage.getItem(STORAGE_KEY);
      if (!dismissed) {
        setTimeout(function () {
          if (!sessionStorage.getItem(STORAGE_KEY)) {
            window.openScholarshipPromoModal();
          }
        }, 4000);
      }
    } catch (e) {}
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initAutoPromo);
  } else {
    initAutoPromo();
  }
})();
</script>
