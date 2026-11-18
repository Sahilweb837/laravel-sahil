<!-- =====================================================================
     NETCODER SCHOLARSHIP REWARD COUPON CELEBRATION POPUP MODAL
     Matches reference layout & auto-downloads print-ready coupon PDF
===================================================================== -->
<div id="rewardCouponPopupModal" class="reward-coupon-modal-overlay" style="display: none;" role="dialog" aria-modal="true" aria-labelledby="couponModalHeading">
  <div class="reward-coupon-modal-backdrop" onclick="closeRewardCouponPopup()"></div>

  <div class="reward-coupon-modal-card animate-in fade-in zoom-in-95 duration-200">
    <!-- Close Button -->
    <button type="button" class="reward-coupon-modal-close" onclick="closeRewardCouponPopup()" aria-label="Close modal">&times;</button>

    <!-- Celebration Badge -->
    <div class="reward-coupon-modal-badge">
      <i class="fa-solid fa-gift"></i>
      <span id="popupCouponDiscountBadge">30% SCHOLARSHIP REWARD UNLOCKED</span>
    </div>

    <!-- Modal Heading -->
    <h3 id="couponModalHeading" class="reward-coupon-modal-title">
      Congratulations, <span class="coupon-student-name-val" style="color: #ff4726;">STUDENT</span>!
    </h3>
    <p class="reward-coupon-modal-subtitle">
      You've qualified for an official <strong style="color: #111827;" id="popupCouponDiscountText">30% Tuition Grant</strong> on Netcoder Technology Industrial Training. Here is your exclusive single-use reward coupon:
    </p>

    <!-- Center Card Preview (Responsive) -->
    <div class="reward-coupon-modal-ticket-wrap">
      @include('partials.scholarship-reward-coupon-card', ['cardId' => 'rewardCouponTicketPopup', 'isForPdf' => false])
    </div>

    <!-- Action Buttons -->
    <div class="reward-coupon-modal-actions">
      <button type="button" onclick="downloadRewardCouponPDF()" class="coupon-pdf-download-btn reward-coupon-btn-primary">
        <i class="fa-solid fa-file-pdf"></i>
        <span>Download Coupon (PDF)</span>
      </button>

      <button type="button" onclick="copyScholarCoupon()" class="reward-coupon-btn-secondary">
        <i class="fa-regular fa-copy copy-coupon-btn-icon"></i>
        <span class="copy-coupon-btn-text">Copy Code</span>
      </button>

      <button type="button" onclick="closeRewardCouponPopup()" class="reward-coupon-btn-ghost">
        <span>Proceed to Admissions &rarr;</span>
      </button>
    </div>

    <!-- Auto-download Notification Banner -->
    <div class="reward-coupon-modal-auto-note" id="popupAutoDownloadNotice">
      <i class="fa-solid fa-circle-down" style="color: #16a34a;"></i>
      <span>Downloading your official reward coupon PDF automatically...</span>
    </div>
  </div>
</div>



<style>
  .reward-coupon-modal-overlay {
    position: fixed;
    inset: 0;
    z-index: 999999;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 16px;
    animation: netcoderOtpFadeIn 0.25s ease-out;
  }
  .reward-coupon-modal-backdrop {
    position: absolute;
    inset: 0;
    background: rgba(15, 23, 42, 0.78);
    backdrop-filter: blur(8px);
    -webkit-backdrop-filter: blur(8px);
  }
  .reward-coupon-modal-card {
    position: relative;
    width: 100%;
    max-width: 650px;
    background: #ffffff;
    border-radius: 28px;
    padding: 32px 24px 26px 24px;
    box-shadow: 0 25px 60px -15px rgba(0, 0, 0, 0.35), 0 0 0 1px rgba(0, 0, 0, 0.08);
    text-align: center;
    z-index: 10;
    box-sizing: border-box;
  }
  .reward-coupon-modal-close {
    position: absolute;
    top: 16px;
    right: 18px;
    width: 34px;
    height: 34px;
    background: #f1f5f9;
    border: none;
    border-radius: 50%;
    font-size: 20px;
    color: #64748b;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: all 0.2s;
  }
  .reward-coupon-modal-close:hover {
    background: #e2e8f0;
    color: #0f172a;
  }
  .reward-coupon-modal-badge {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    padding: 5px 14px;
    background: linear-gradient(135deg, #ff5532 0%, #ea580c 100%);
    color: #ffffff;
    font-size: 11px;
    font-weight: 900;
    letter-spacing: 0.8px;
    text-transform: uppercase;
    border-radius: 9999px;
    box-shadow: 0 2px 8px rgba(255, 85, 50, 0.3);
    margin-bottom: 10px;
  }
  .reward-coupon-modal-title {
    font-size: 22px;
    font-weight: 950;
    color: #0f172a;
    letter-spacing: -0.02em;
    margin: 0 0 6px 0;
  }
  .reward-coupon-modal-title .coupon-student-name-val {
    font-family: 'Arial Black', Impact, 'Segoe UI Black', 'Inter', sans-serif !important;
    font-weight: 950 !important;
    text-transform: uppercase;
  }
  .coupon-student-name-val {
    font-family: 'Arial Black', Impact, 'Segoe UI Black', 'Inter', sans-serif !important;
    font-weight: 900 !important;
    -webkit-text-stroke: 0.4px currentColor;
  }
  .coupon-code-display-val {
    font-family: 'Arial Black', Impact, 'Segoe UI Black', 'Inter', sans-serif !important;
    font-weight: 900 !important;
    -webkit-text-stroke: 0.4px #ffffff;
  }
  .reward-coupon-modal-subtitle {
    font-size: 13px;
    color: #475569;
    max-width: 520px;
    margin: 0 auto 18px auto;
    line-height: 1.45;
  }
  .reward-coupon-modal-ticket-wrap {
    display: flex;
    justify-content: center;
    align-items: center;
    overflow-x: auto;
    padding: 4px 0 12px 0;
  }
  .reward-coupon-modal-actions {
    margin-top: 16px;
    padding-top: 16px;
    border-top: 1px solid #f1f5f9;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-wrap: wrap;
    gap: 10px;
  }
  .reward-coupon-btn-primary {
    padding: 12px 22px;
    background: linear-gradient(135deg, #ff4726 0%, #ea580c 100%);
    color: #ffffff;
    border: none;
    border-radius: 14px;
    font-size: 13.5px;
    font-weight: 800;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    box-shadow: 0 4px 14px rgba(255, 71, 38, 0.35);
    transition: all 0.2s ease;
  }
  .reward-coupon-btn-primary:hover {
    background: linear-gradient(135deg, #e63e1e 0%, #c2410c 100%);
    transform: translateY(-1px);
    box-shadow: 0 6px 18px rgba(255, 71, 38, 0.45);
  }
  .reward-coupon-btn-secondary {
    padding: 11px 18px;
    background: #ffffff;
    color: #ff4726;
    border: 2px solid #ffedd5;
    border-radius: 14px;
    font-size: 13.5px;
    font-weight: 800;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    gap: 7px;
    transition: all 0.2s ease;
  }
  .reward-coupon-btn-secondary:hover {
    background: #fff7ed;
    border-color: #ffc9b3;
  }
  .reward-coupon-btn-ghost {
    padding: 12px 18px;
    background: #f1f5f9;
    color: #475569;
    border: none;
    border-radius: 14px;
    font-size: 13.5px;
    font-weight: 700;
    cursor: pointer;
    transition: all 0.2s ease;
  }
  .reward-coupon-btn-ghost:hover {
    background: #e2e8f0;
    color: #0f172a;
  }
  .reward-coupon-modal-auto-note {
    margin-top: 12px;
    font-size: 11.5px;
    font-weight: 600;
    color: #64748b;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
  }
  @media (max-width: 480px) {
    .reward-coupon-modal-card {
      padding: 24px 16px 18px 16px;
      border-radius: 20px;
    }
    .reward-coupon-btn-primary, .reward-coupon-btn-secondary, .reward-coupon-btn-ghost {
      width: 100%;
      justify-content: center;
    }
  }
</style>
