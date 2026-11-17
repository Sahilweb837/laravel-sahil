@php
    $cardId = $cardId ?? 'rewardCouponCard';
    $isForPdf = !empty($isForPdf);
@endphp
<div class="netcoder-reward-coupon-card-wrap {{ $isForPdf ? 'is-for-pdf' : '' }}" id="{{ $cardId }}">
  <div class="coupon-ticket-stage">
    {{-- Dynamic Student Name --}}
    <div class="coupon-ticket-student-name coupon-student-name-val">NITIN KAPOOR</div>

    {{-- Dynamic Coupon Code inside Dashed Box --}}
    <div class="coupon-ticket-code-val coupon-code-display-val">NT-IDT-84920</div>
  </div>
</div>
