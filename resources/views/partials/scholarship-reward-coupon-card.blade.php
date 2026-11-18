@php
    $cardId = $cardId ?? 'rewardCouponCard';
    $isForPdf = !empty($isForPdf);
@endphp
<div class="netcoder-reward-coupon-card-wrap {{ $isForPdf ? 'is-for-pdf' : '' }}" id="{{ $cardId }}">
  <div class="coupon-ticket-stage">
    {{-- Dynamic Student Name --}}
    <div class="coupon-ticket-student-name coupon-student-name-val" style="font-family: 'Arial Black', Impact, 'Segoe UI Black', 'Inter', sans-serif !important; font-weight: 900 !important; -webkit-text-stroke: 0.5px currentColor;">
      <strong style="font-weight: 900 !important;">NITIN KAPOOR</strong>
    </div>

    {{-- Dynamic Discount Percentage inside Gift Box (e.g. 25% OFF, 30% OFF) --}}
    <div class="coupon-ticket-discount-val coupon-discount-display-val">
      <span class="disc-num">30%</span>
      <span class="disc-label">OFF</span>
    </div>

    {{-- Dynamic Coupon Code inside Dashed Box --}}
    <div class="coupon-ticket-code-val coupon-code-display-val" style="font-family: 'Arial Black', Impact, 'Segoe UI Black', 'Inter', 'Roboto Mono', sans-serif !important; font-weight: 900 !important; -webkit-text-stroke: 0.5px #ffffff;">
      <strong style="font-weight: 900 !important;">NT-IDT-84920</strong>
    </div>
  </div>
</div>

@once
<style>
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
    font-weight: 900 !important;
  }
  .coupon-ticket-student-name {
    position: absolute;
    left: 4.51%;
    top: 84.58%;
    width: 41%;
    font-family: 'Arial Black', Impact, 'Segoe UI Black', 'Inter', -apple-system, sans-serif !important;
    font-size: clamp(10.5px, 3.1vw, 17px) !important;
    font-weight: 900 !important;
    -webkit-text-stroke: 0.55px currentColor;
    color: #0f172a !important;
    text-transform: uppercase;
    letter-spacing: 0.4px;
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
    font-family: 'Arial Black', Impact, 'Segoe UI Black', 'Inter', 'Roboto Mono', sans-serif !important;
    font-size: clamp(10.5px, 3.2vw, 18px) !important;
    font-weight: 900 !important;
    -webkit-text-stroke: 0.55px #ffffff;
    letter-spacing: clamp(0.8px, 0.3vw, 1.8px);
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
@endonce
