<!-- @extends('layouts.app') -->

@section('title', 'Industrial Training & Internship in Dharamshala | Netcoder Technology')
@section('meta_description', 'Join Netcoder Technology’s Industrial Training & Internship program in Dharamshala for BCA, MCA, B.Tech, Polytechnic, MBA, and IT students with live projects and practical training.')
@section('canonical')
    <link rel="canonical" href="https://www.netcoder.in/industrial-training">
@endsection

@section('head')
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://checkout.razorpay.com/v1/checkout.js"></script>
<script>
  // Global Admission & Dual Payment Helper System (Available before DOM renders)
  window.trackPricing = {
    "4_weeks": { label: "4 Weeks Bootcamp", online: 1500, offline: 2500, reg: 500 },
    "28_days": { label: "4 Weeks Bootcamp", online: 1500, offline: 2500, reg: 500 },
    "6_weeks": { label: "6 Weeks Industrial Training", online: 5500, offline: 4500, reg: 500 },
    "45_days": { label: "6 Weeks Industrial Training", online: 5500, offline: 4500, reg: 500 },
    "3_months": { label: "3 Months Specialization", online: 10500, offline: 13500, reg: 1000 },
    "6_months": { label: "6 Months Professional Diploma", online: 16500, offline: 21500, reg: 1000 }
  };

  /* ================================================================
     PAGE PRE-REGISTRATION & DUAL PAYMENT SYSTEM (EARLY GLOBAL REGISTRATION)
     ================================================================ */
  window.currentRegMode = 'offline';
  window.currentRegPaymentType = 'registration';
  window.currentRegPaymentMethod = 'upi';

  window.REG_FEE_MATRIX = {
    'offline': {
      '4-weeks': { label: '4 Weeks Bootcamp', fee: 2500, reg: 500 },
      '28-days': { label: '4 Weeks Bootcamp', fee: 2500, reg: 500 },
      '6-weeks': { label: '6 Weeks Industrial Training', fee: 4500, reg: 500 },
      '45-days': { label: '6 Weeks Industrial Training', fee: 4500, reg: 500 },
      '3-months': { label: '3 Months Specialization', fee: 13500, reg: 500 },
      '6-months': { label: '6 Months Professional Diploma', fee: 21500, reg: 500 }
    },
    'online': {
      '4-weeks': { label: '4 Weeks Bootcamp', fee: 1500, reg: 500 },
      '28-days': { label: '4 Weeks Bootcamp', fee: 1500, reg: 500 },
      '6-weeks': { label: '6 Weeks Industrial Training', fee: 5500, reg: 500 },
      '45-days': { label: '6 Weeks Industrial Training', fee: 5500, reg: 500 },
      '3-months': { label: '3 Months Specialization', fee: 10500, reg: 500 },
      '6-months': { label: '6 Months Professional Diploma', fee: 16500, reg: 500 }
    }
  };

  window.normalizeDurationKey = function(k) {
    if (!k) return '';
    var s = String(k).toLowerCase().replace(/_/g, '-').trim();
    if (s.includes('4-w') || s.includes('4w') || s.includes('28')) return '4-weeks';
    if (s.includes('6-w') || s.includes('6w') || s.includes('45')) return '6-weeks';
    if (s.includes('3') || s.includes('90')) return '3-months';
    if (s.includes('6') || s.includes('180')) return '6-months';
    return s;
  };

  window.setRegMode = function(mode) {
    window.currentRegMode = (mode === 'online') ? 'online' : 'offline';
    var hiddenInp = document.getElementById('regModeInput');
    if (hiddenInp) hiddenInp.value = window.currentRegMode;

    var cardOff = document.getElementById('regModeCardOffline');
    var cardOn = document.getElementById('regModeCardOnline');
    if (cardOff) cardOff.classList.toggle('is-active', window.currentRegMode === 'offline');
    if (cardOn) cardOn.classList.toggle('is-active', window.currentRegMode === 'online');

    var durSelect = document.getElementById('regDurationSelect');
    if (durSelect) {
      var curNorm = window.normalizeDurationKey(durSelect.value || '');
      var m = window.REG_FEE_MATRIX[window.currentRegMode];
      durSelect.innerHTML = `
        <option value="" ${!curNorm ? 'selected' : ''}>-- Select Training Duration (Optional) --</option>
        <option value="4-weeks" data-price="${m['4-weeks'].fee}" ${curNorm === '4-weeks' ? 'selected' : ''}>4 Weeks - ₹${m['4-weeks'].fee.toLocaleString('en-IN')}</option>
        <option value="6-weeks" data-price="${m['6-weeks'].fee}" ${curNorm === '6-weeks' ? 'selected' : ''}>6 Weeks - ₹${m['6-weeks'].fee.toLocaleString('en-IN')}</option>
        <option value="3-months" data-price="${m['3-months'].fee}" ${curNorm === '3-months' ? 'selected' : ''}>3 Months - ₹${m['3-months'].fee.toLocaleString('en-IN')}</option>
        <option value="6-months" data-price="${m['6-months'].fee}" ${curNorm === '6-months' ? 'selected' : ''}>6 Months - ₹${m['6-months'].fee.toLocaleString('en-IN')}</option>
      `;
      if (curNorm) {
        durSelect.value = curNorm;
      }
    }

    if (typeof window.updateRegPaymentSummary === 'function') {
      window.updateRegPaymentSummary();
    }
  };
  function setRegMode(mode) { window.setRegMode(mode); }

  window.setRegPaymentType = function(type) {
    window.currentRegPaymentType = (type === 'full') ? 'full' : 'registration';
    var cardReg = document.getElementById('regCardOptionReg');
    var cardFull = document.getElementById('regCardOptionFull');
    var radioReg = document.getElementById('payTypeReg');
    var radioFull = document.getElementById('payTypeFull');

    if (window.currentRegPaymentType === 'full') {
      if (cardReg) cardReg.classList.remove('is-active-reg');
      if (cardFull) cardFull.classList.add('is-active-full');
      if (radioFull) radioFull.checked = true;
      if (radioReg) radioReg.checked = false;
    } else {
      if (cardReg) cardReg.classList.add('is-active-reg');
      if (cardFull) cardFull.classList.remove('is-active-full');
      if (radioReg) radioReg.checked = true;
      if (radioFull) radioFull.checked = false;
    }

    if (typeof window.updateRegPaymentSummary === 'function') {
      window.updateRegPaymentSummary();
    }
  };
  function setRegPaymentType(type) { window.setRegPaymentType(type); }

  window.setRegPaymentMethod = function(method) {
    window.currentRegPaymentMethod = method;
    var methods = ['upi', 'card', 'netbanking', 'wallet'];
    var map = {
      'upi': 'regMethodUPI',
      'card': 'regMethodCard',
      'netbanking': 'regMethodNetBanking',
      'wallet': 'regMethodWallet'
    };
    methods.forEach(function(m) {
      var el = document.getElementById(map[m]);
      if (el) {
        if (m === method) {
          el.classList.add('is-active');
          var radio = el.querySelector('input[type="radio"]');
          if (radio) radio.checked = true;
        } else {
          el.classList.remove('is-active');
        }
      }
    });
  };
  function setRegPaymentMethod(method) { window.setRegPaymentMethod(method); }

  window.updateRegPaymentSummary = function() {
    var durSelect = document.getElementById('regDurationSelect');
    var paymentSection = document.getElementById('regPaymentSection');
    var durationPrompt = document.getElementById('regDurationPrompt');
    var submitBtnText = document.getElementById('regSubmitBtnText');
    var rawVal = durSelect ? (durSelect.value || '').trim() : '';
    var durKey = window.normalizeDurationKey(rawVal);

    // If NO duration selected yet: keep fees and payment section hidden, show helper prompt
    if (!durKey) {
      if (paymentSection) paymentSection.style.display = 'none';
      if (durationPrompt) durationPrompt.style.display = 'flex';
      if (submitBtnText) submitBtnText.textContent = 'Submit Pre-Registration';
      return;
    }

    // When duration IS selected: dynamically reveal payment section and hide helper prompt
    if (paymentSection) {
      paymentSection.style.display = 'block';
    }
    if (durationPrompt) {
      durationPrompt.style.display = 'none';
    }

    var matrix = window.REG_FEE_MATRIX[window.currentRegMode] || window.REG_FEE_MATRIX['offline'];
    var cfg = matrix[durKey] || matrix['6-weeks'] || matrix['45-days'];

    var studentCountInput = document.getElementById('regStudentCount');
    var studentCount = Math.max(1, parseInt(studentCountInput ? studentCountInput.value : '1', 10) || 1);
    var perStudentPrice = cfg.fee;
    var perStudentDiscount = Math.round(perStudentPrice * 0.10);
    var basePrice = perStudentPrice * studentCount;
    var discount = perStudentDiscount * studentCount;
    var discountedFull = (perStudentPrice - perStudentDiscount) * studentCount;
    var regFee = (cfg.reg || 500) * studentCount;

    var fullFeeDisplay = document.getElementById('regFullFeeDisplay');
    if (fullFeeDisplay) fullFeeDisplay.textContent = '₹' + discountedFull.toLocaleString('en-IN');

    var regFeeCardPrice = document.getElementById('regCardPriceReg');
    if (regFeeCardPrice) regFeeCardPrice.textContent = '₹' + regFee.toLocaleString('en-IN');

    var discountTag = document.getElementById('regDiscountTag');
    if (discountTag) discountTag.textContent = 'Get 10% instant discount (Save ₹' + discount.toLocaleString('en-IN') + ')';

    var modeSummaryEl = document.getElementById('regSummaryMode');
    if (modeSummaryEl) modeSummaryEl.textContent = (window.currentRegMode === 'online') ? 'Live Online' : 'Offline Dharamshala';

    var studentCountSummaryEl = document.getElementById('regSummaryStudentCount');
    if (studentCountSummaryEl) studentCountSummaryEl.textContent = String(studentCount);

    var courseFeeEl = document.getElementById('regSummaryCourseFee');
    if (courseFeeEl) courseFeeEl.textContent = '₹' + basePrice.toLocaleString('en-IN');

    var discountEl = document.getElementById('regSummaryDiscount');
    if (discountEl) discountEl.textContent = '- ₹' + discount.toLocaleString('en-IN');

    var payAmountEl = document.getElementById('regSummaryPayAmount');
    var totalPayableEl = document.getElementById('regSummaryTotalPayable');

    if (window.currentRegPaymentType === 'full') {
      if (payAmountEl) payAmountEl.textContent = '₹' + discountedFull.toLocaleString('en-IN');
      if (totalPayableEl) totalPayableEl.textContent = '₹' + discountedFull.toLocaleString('en-IN');
      if (submitBtnText) submitBtnText.textContent = 'Pay Full Course Fee ₹' + discountedFull.toLocaleString('en-IN') + ' (10% Discount Applied)';
    } else {
      if (payAmountEl) payAmountEl.textContent = '₹' + regFee.toLocaleString('en-IN');
      if (totalPayableEl) totalPayableEl.textContent = '₹' + regFee.toLocaleString('en-IN');
      if (submitBtnText) submitBtnText.textContent = 'Pay Registration Fee ₹' + regFee.toLocaleString('en-IN');
    }
  };
  function updateRegPaymentSummary() { window.updateRegPaymentSummary(); }

  window.currentEnrollMode = 'online';
  window.currentEnrollTenure = '45_days';

  window.setEnrollMode = function(mode) {
    window.currentEnrollMode = mode;
    var formMode = document.getElementById('formTrackMode');
    if (formMode) formMode.value = mode;
    var onBtn = document.getElementById('efModeOnline');
    var offBtn = document.getElementById('efModeOffline');
    if (onBtn) onBtn.classList.toggle('is-active', mode === 'online');
    if (offBtn) offBtn.classList.toggle('is-active', mode === 'offline');
    if (typeof window.updateEnrollmentPricing === 'function') {
      window.updateEnrollmentPricing();
    }
  };

  window.setEnrollTenure = function(tenure) {
    window.currentEnrollTenure = tenure;
    var formDur = document.getElementById('formTrackDuration');
    if (formDur) formDur.value = tenure;
    if (typeof window.updateEnrollmentPricing === 'function') {
      window.updateEnrollmentPricing();
    }
  };

  window.updateEnrollmentPricing = function() {
    var p = window.trackPricing[window.currentEnrollTenure] || window.trackPricing["45_days"];
    var fullBaseFee = window.currentEnrollMode === 'online' ? p.online : p.offline;
    var discount = Math.round(fullBaseFee * 0.10);
    var fullFee = fullBaseFee - discount;
    var regFee = p.reg;

    var fullDisp = document.getElementById('efFullPriceDisplay');
    var fullBtn = document.getElementById('fullBtnAmtText');
    var regDisp = document.getElementById('efRegPriceDisplay');
    var regBtn = document.getElementById('regBtnAmtText');
    var discDisp = document.getElementById('efDiscountDisplay');
    var baseDisp = document.getElementById('efBasePriceDisplay');

    if (baseDisp) baseDisp.textContent = '₹' + fullBaseFee.toLocaleString('en-IN');
    if (discDisp) discDisp.textContent = '- ₹' + discount.toLocaleString('en-IN');
    if (fullDisp) fullDisp.textContent = '₹' + fullFee.toLocaleString('en-IN');
    if (fullBtn) fullBtn.textContent = '₹' + fullFee.toLocaleString('en-IN') + ' (10% OFF)';
    if (regDisp) regDisp.textContent = '₹' + regFee.toLocaleString('en-IN');
    if (regBtn) regBtn.textContent = '₹' + regFee.toLocaleString('en-IN');

    var trackName = document.getElementById('formTrackTitle') ? document.getElementById('formTrackTitle').value : 'Industrial Training';
    var wa = document.getElementById('efWhatsappLink');
    if (wa) {
      var msg = encodeURIComponent('Hello Netcoder, I am inquiring about ' + trackName + ' (' + p.label + ', ' + window.currentEnrollMode.toUpperCase() + '). Please guide me regarding admission & seat confirmation.');
      wa.href = 'https://wa.me/917590832055?text=' + msg;
    }
  };

  window.validateEfStep1AndProceed = function() {
    var name = document.getElementById('efApplicantName') ? document.getElementById('efApplicantName').value.trim() : '';
    var phone = document.getElementById('efApplicantPhone') ? document.getElementById('efApplicantPhone').value.trim() : '';
    var email = document.getElementById('efApplicantEmail') ? document.getElementById('efApplicantEmail').value.trim() : '';

    if (!name || name.length < 2) {
      if (typeof Swal !== 'undefined') {
        Swal.fire({
          icon: 'warning',
          title: 'Full Name Required',
          text: 'Please enter candidate full name to proceed.',
          confirmButtonColor: '#ff5532'
        });
      } else {
        alert('Please enter your full name.');
      }
      document.getElementById('efApplicantName')?.focus();
      return;
    }

    var cleanPhone = phone.replace(/[^0-9]/g, '');
    if (!phone || cleanPhone.length < 10) {
      if (typeof Swal !== 'undefined') {
        Swal.fire({
          icon: 'warning',
          title: 'Valid WhatsApp Number Required',
          text: 'Please enter a valid 10-digit mobile number.',
          confirmButtonColor: '#ff5532'
        });
      } else {
        alert('Please enter a valid 10-digit phone number.');
      }
      document.getElementById('efApplicantPhone')?.focus();
      return;
    }

    if (!email || !email.includes('@') || !email.includes('.')) {
      if (typeof Swal !== 'undefined') {
        Swal.fire({
          icon: 'warning',
          title: 'Valid Email Required',
          text: 'Please enter a valid email address for batch confirmation and course materials.',
          confirmButtonColor: '#ff5532'
        });
      } else {
        alert('Please enter a valid email address.');
      }
      document.getElementById('efApplicantEmail')?.focus();
      return;
    }

    // Populate Recap Box
    var track = document.getElementById('formTrackTitle')?.value || 'Industrial Training';
    var p = window.trackPricing[window.currentEnrollTenure] || window.trackPricing["45_days"];
    var recapName = document.getElementById('efRecapName');
    var recapPhone = document.getElementById('efRecapPhone');
    var recapTrack = document.getElementById('efRecapTrack');
    var recapMode = document.getElementById('efRecapMode');

    if (recapName) recapName.textContent = name;
    if (recapPhone) recapPhone.textContent = phone;
    if (recapTrack) recapTrack.textContent = track + ' (' + p.label + ')';
    if (recapMode) recapMode.textContent = (window.currentEnrollMode === 'online' ? 'Live Online' : 'Classroom Campus');

    // Show step 2
    var step1 = document.getElementById('efStep1');
    var step2 = document.getElementById('efStep2');
    if (step1) step1.style.display = 'none';
    if (step2) step2.style.display = 'block';

    var pill = document.getElementById('efStepPill');
    if (pill) pill.innerHTML = '<i class="fa-solid fa-credit-card"></i> Step 2 of 2: Payment Options';
    var title = document.getElementById('efCardTitle');
    if (title) title.textContent = 'Choose Payment Plan';
    var sub = document.getElementById('efCardSub');
    if (sub) sub.textContent = 'Lock seat with deposit or pay full tuition with 10% instant discount.';

    window.updateEnrollmentPricing();
  };

  window.goBackToEfStep1 = function() {
    var step1 = document.getElementById('efStep1');
    var step2 = document.getElementById('efStep2');
    if (step2) step2.style.display = 'none';
    if (step1) step1.style.display = 'block';

    var pill = document.getElementById('efStepPill');
    if (pill) pill.innerHTML = '<i class="fa-solid fa-graduation-cap"></i> Step 1 of 2: Candidate Details';
    var title = document.getElementById('efCardTitle');
    if (title) title.textContent = 'Reserve Your Batch Seat';
    var sub = document.getElementById('efCardSub');
    if (sub) sub.textContent = 'Enter your basic contact details to unlock payment & admission confirmation.';
  };
</script>
<style>

    /* ================================================================
       STRICT HORIZONTAL OVERFLOW & SCROLLBAR GUARD
       ================================================================ */
    html,
    body {
      overflow-x: hidden !important;
      max-width: 100vw !important;
      width: 100% !important;
      position: relative;
      box-sizing: border-box;
    }

    *, *::before, *::after {
      box-sizing: border-box;
    }

    #hero,
    .ncx-marquee-section,
    #training-tracks,
    .ncx-proof,
    .nc-services-section,
    .tm-fees,
    #registration,
    .timeline,
    .hiring-section,
    .itraining-alumni,
    .faq,
    #itFaqSection,
    #cta {
      max-width: 100% !important;
      overflow-x: clip !important;
    }

    /* ================================================================
       PRE-REGISTRATION & PAYMENT FORM STYLING
       ================================================================ */
    .it-reg-section {
      scroll-margin-top: 80px;
      font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
    }
    .reg-mode-selector {
      display: grid;
      grid-template-columns: repeat(2, minmax(0, 1fr));
      gap: 12px;
      margin-bottom: 2px;
    }
    .reg-mode-card {
      border: 2px solid #e2e8f0;
      background: #ffffff;
      border-radius: 14px;
      padding: 13px 14px;
      cursor: pointer;
      text-align: center;
      transition: all 0.2s ease;
      display: flex;
      flex-direction: column;
      gap: 3px;
      user-select: none;
    }
    .reg-mode-card:hover {
      border-color: #fdba74;
    }
    .reg-mode-card.is-active {
      border-color: #ff5532;
      background: #fff7ed;
      box-shadow: 0 4px 14px rgba(255, 85, 50, 0.12);
    }
    .reg-mode-title {
      font-size: 14px;
      font-weight: 700;
      color: #1f2937;
    }
    .reg-mode-card.is-active .reg-mode-title {
      color: #ea580c;
    }
    .reg-mode-sub {
      font-size: 11.5px;
      color: #6b7280;
      font-weight: 500;
    }
    .reg-form-input {
      width: 100%;
      padding: 11px 14px;
      font-size: 14px;
      font-weight: 400;
      color: #1f2937;
      background: #ffffff;
      border: 1.5px solid #fed7aa;
      border-radius: 12px;
      transition: all 0.2s ease;
      box-sizing: border-box;
      outline: none;
      font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
    }
    .reg-form-input:focus {
      border-color: #fb8454;
      box-shadow: 0 0 0 3px rgba(251, 132, 84, 0.18);
    }
    .reg-form-input::placeholder {
      color: #9ca3af;
      font-weight: 400;
    }
    .reg-payment-section {
      background: #fffaf5;
      border: 1.5px solid #fed7aa;
      border-radius: 16px;
      padding: 22px;
      margin-top: 6px;
      animation: regFadeIn 0.35s ease-out forwards;
    }
    @keyframes regFadeIn {
      from {
        opacity: 0;
        transform: translateY(-8px);
      }
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }
    .reg-duration-prompt {
      transition: all 0.25s ease;
    }
    .reg-payment-title {
      font-size: 16px;
      font-weight: 600;
      color: #1f2937;
      margin: 0 0 14px 0;
      display: flex;
      align-items: center;
      gap: 8px;
    }
    .reg-type-card {
      border: 2px solid #e5e7eb;
      background: #ffffff;
      border-radius: 14px;
      padding: 14px;
      cursor: pointer;
      transition: all 0.2s ease;
      position: relative;
    }
    .reg-type-card:hover {
      border-color: #fdba74;
      transform: translateY(-1px);
    }
    .reg-type-card.is-active-reg {
      border-color: #ea580c !important;
      background: #fff7ed !important;
      box-shadow: 0 4px 14px rgba(234, 88, 12, 0.14);
    }
    .reg-type-card.is-active-full {
      border-color: #10b981 !important;
      background: #f0fdf4 !important;
      box-shadow: 0 4px 14px rgba(16, 185, 129, 0.14);
    }
    .reg-type-title {
      font-size: 14px;
      font-weight: 600;
      color: #1f2937;
    }
    .reg-type-price-reg {
      font-size: 22px;
      font-weight: 700;
      color: #ea580c;
    }
    .reg-type-price-full {
      font-size: 22px;
      font-weight: 700;
      color: #10b981;
    }
    .reg-type-sub {
      font-size: 12px;
      color: #6b7280;
      margin: 4px 0 6px 0;
      font-weight: 400;
      line-height: 1.4;
    }
    .reg-type-tag {
      font-size: 11px;
      color: #16a34a;
      font-weight: 500;
    }
    .reg-summary-box {
      background: #ffffff;
      border: 1px solid #e5e7eb;
      border-radius: 12px;
      padding: 14px 16px;
      font-size: 13.5px;
      margin-top: 4px;
    }
    .reg-summary-row {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 6px;
      color: #4b5563;
      font-weight: 400;
    }
    .reg-summary-val {
      font-weight: 600;
      color: #1f2937;
    }
    .reg-summary-total-row {
      display: flex;
      justify-content: space-between;
      align-items: center;
      border-top: 1px solid #f3f4f6;
      padding-top: 10px;
      margin-top: 8px;
    }
    .reg-summary-total-label {
      font-size: 15px;
      font-weight: 600;
      color: #111827;
    }
    .reg-summary-total-price {
      font-size: 24px;
      font-weight: 800;
      color: #ea580c;
    }
    .reg-method-card {
      border: 1.5px solid #e5e7eb;
      background: #ffffff;
      border-radius: 12px;
      padding: 12px 8px;
      text-align: center;
      cursor: pointer;
      transition: all 0.2s ease;
      user-select: none;
    }
    .reg-method-card:hover {
      border-color: #fdba74;
    }
    .reg-method-card.is-active {
      border-color: #ea580c;
      background: #fff7ed;
    }
    .reg-method-label {
      font-size: 13px;
      font-weight: 700;
      color: #374151;
    }
    .reg-method-card.is-active .reg-method-label {
      color: #ea580c;
    }
    .reg-submit-btn {
      width: 100%;
      background: linear-gradient(135deg, #ff5532 0%, #ea580c 100%);
      color: #ffffff;
      border: none;
      border-radius: 14px;
      padding: 15px 20px;
      font-size: 16px;
      font-weight: 600;
      cursor: pointer;
      box-shadow: 0 10px 25px rgba(234, 88, 12, 0.28);
      transition: all 0.2s ease;
      font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 10px;
    }
    .reg-submit-btn:hover {
      transform: translateY(-2px);
      box-shadow: 0 14px 30px rgba(234, 88, 12, 0.38);
    }

    /* ================================================================
       HERO SECTION — COMPLETE STYLING MATCHING ITRANING.HTML & STYLE.CSS
       ================================================================ */
    :root {
      --hero-ink: #17171b;
      --hero-muted: #71717a;
      --hero-line: #e4e4e7;
      --hero-paper: #fafafa;
      --hero-shadow: 0 20px 45px rgba(23, 23, 27, .07);
      --first-color: #ff5532;
    }

    #hero {
      position: relative;
      overflow: hidden;
      padding: 130px 0 92px;
      background: radial-gradient(800px 500px at 90% 0%, rgba(255, 85, 50, .13), transparent 65%),
                  radial-gradient(650px 450px at -8% 50%, rgba(255, 188, 46, .12), transparent 65%),
                  var(--hero-paper);
    }

    #hero::before {
      content: "";
      position: absolute;
      inset: 0;
      background-image: linear-gradient(rgba(255, 85, 50, .08) 1px, transparent 1px),
                        linear-gradient(90deg, rgba(255, 85, 50, .08) 1px, transparent 1px);
      background-size: 38px 38px;
      pointer-events: none;
    }

    .hero-grid {
      position: relative;
      z-index: 1;
      display: grid;
      grid-template-columns: minmax(0, 1.15fr) minmax(420px, 1fr);
      gap: clamp(35px, 5vw, 75px);
      align-items: center;
      max-width: 1200px;
      margin: 0 auto;
      padding: 0 24px;
    }

    .eyebrow,
    .slide-kicker {
      color: var(--first-color);
      font-size: 12px;
      font-weight: 700;
      letter-spacing: .08em;
      text-transform: uppercase;
    }

    .eyebrow {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      padding: 8px 14px;
      border: 1px solid rgba(255, 85, 50, .22);
      border-radius: 100px;
      background: rgba(255, 255, 255, .75);
    }

    .hero-copy h1 {
      max-width: 650px;
      margin-top: 22px;
      color: var(--hero-ink);
      font-size: clamp(30px, 3.4vw, 48px);
      line-height: 1.06;
      letter-spacing: -.04em;
      font-weight: 800;
    }

    .hero-copy h1 em {
      color: var(--first-color);
      font-style: normal;
    }

    .hero-copy .sub {
      max-width: 570px;
      margin-top: 20px;
      color: var(--hero-muted);
      font-size: 15px;
      line-height: 1.75;
    }

    .hero-ctas {
      display: flex;
      flex-wrap: wrap;
      gap: 12px;
      margin-top: 30px;
    }

    .hero-ctas .btn {
      display: inline-flex;
      align-items: center;
      gap: 10px;
      padding: 13px 22px;
      border-radius: 10px;
      text-decoration: none;
      font-size: 14px;
      font-weight: 700;
      transition: all 0.25s ease;
    }

    .hero-ctas .btn-primary {
      background: var(--first-color);
      color: #fff;
      box-shadow: 0 4px 15px rgba(255, 85, 50, 0.35);
    }

    .hero-ctas .btn-primary:hover {
      background: #e64522;
      transform: translateY(-2px);
    }

    .hero-ctas .btn-ghost {
      border: 1px solid var(--hero-line);
      background: #fff;
      color: var(--hero-ink);
    }

    .hero-ctas .btn-ghost:hover {
      border-color: #cbd5e1;
      background: #f8fafc;
      transform: translateY(-2px);
    }

    .avatar-proof {
      display: flex;
      align-items: center;
      gap: 14px;
      margin-top: 28px;
    }

    .avatar-stack {
      display: flex;
    }

    .avatar-stack img {
      width: 38px;
      height: 38px;
      margin-left: -11px;
      border: 2px solid #fff;
      border-radius: 50%;
      object-fit: cover;
    }

    .avatar-stack img:first-child {
      margin-left: 0;
    }

    .ap-text b {
      display: block;
      color: var(--hero-ink);
      font-size: 13px;
    }

    .ap-text span {
      display: flex;
      align-items: center;
      gap: 4px;
      color: var(--hero-muted);
      font-size: 11px;
    }

    .ap-text span i {
      color: #e9a91a;
      font-size: 10px;
    }

    .trust-row {
      display: flex;
      flex-wrap: wrap;
      gap: 20px;
      margin-top: 32px;
      padding-top: 22px;
      border-top: 1px solid var(--hero-line);
    }

    .trust-item {
      display: flex;
      align-items: center;
      gap: 7px;
      color: var(--hero-muted);
      font-size: 13px;
      font-weight: 500;
    }

    .trust-item span {
      font-weight: 800;
      color: var(--hero-ink);
    }

    .trust-item i {
      color: var(--first-color);
    }

    .hero-visual {
      position: relative;
      min-height: 480px;
    }

    .browser-mock {
      position: relative;
      z-index: 2;
      overflow: hidden;
      border: 1px solid var(--hero-line);
      border-radius: 18px;
      background: #fff;
      box-shadow: var(--hero-shadow);
    }

    .browser-topbar {
      display: flex;
      align-items: center;
      gap: 8px;
      padding: 13px 17px;
      border-bottom: 1px solid var(--hero-line);
      background: #f7f5f3;
    }

    .browser-topbar .dot {
      width: 9px;
      height: 9px;
      border-radius: 50%;
    }

    .browser-topbar .dot:nth-child(1) { background: #ff5f57; }
    .browser-topbar .dot:nth-child(2) { background: #febc2e; }
    .browser-topbar .dot:nth-child(3) { background: #28c840; }

    .browser-url {
      flex: 1;
      margin-left: 5px;
      padding: 7px 12px;
      border: 1px solid var(--hero-line);
      border-radius: 100px;
      background: #fff;
      color: var(--hero-muted);
      font-size: 11px;
    }

    .browser-url i {
      margin-right: 5px;
      color: #18b47b;
      font-size: 9px;
    }

    .hero-slider {
      position: relative;
      min-height: 400px;
      overflow: hidden;
      background: linear-gradient(135deg, #fff9f6, #fff);
    }

    .hero-slide {
      position: absolute;
      inset: 0;
      display: grid;
      grid-template-rows: 190px 1fr;
      opacity: 0;
      visibility: hidden;
      transform: translateX(32px);
      transition: opacity .55s ease, transform .65s ease, visibility 0s linear .65s;
    }

    .hero-slide.is-active {
      opacity: 1;
      visibility: visible;
      transform: translateX(0);
      transition: opacity .55s ease, transform .65s ease, visibility 0s linear 0s;
    }

    .hero-slide-image {
      display: grid;
      overflow: hidden;
      padding: 0;
      background: linear-gradient(135deg, #f1e8e2, #fffaf7);
      place-items: center;
    }

    .hero-slide-image img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      object-position: center;
    }

    .hero-slide-content {
      padding: 22px 26px 36px;
    }

    .hero-slide-content h2 {
      margin: 7px 0 8px;
      color: var(--hero-ink);
      font-size: clamp(22px, 2.4vw, 28px);
      line-height: 1.15;
      font-weight: 800;
    }

    .hero-slide-content p {
      max-width: 500px;
      color: var(--hero-muted);
      font-size: 13px;
      line-height: 1.65;
    }

    .slide-meta {
      display: flex;
      flex-wrap: wrap;
      gap: 14px;
      margin-top: 14px;
      color: var(--hero-ink);
      font-size: 11px;
      font-weight: 600;
    }

    .slide-meta i {
      margin-right: 4px;
      color: var(--first-color);
    }

    .hero-slider-dots {
      position: absolute;
      bottom: 14px;
      left: 50%;
      z-index: 3;
      display: flex;
      gap: 8px;
      transform: translateX(-50%);
    }

    .hero-dot {
      width: 10px;
      height: 10px;
      padding: 0;
      border: 0;
      border-radius: 50%;
      background: rgba(23, 23, 27, .2);
      cursor: pointer;
      transition: all 0.25s ease;
    }

    .hero-dot.is-active {
      background: var(--first-color);
      transform: scale(1.25);
    }

    .float-chip {
      position: absolute;
      z-index: 3;
      display: flex;
      align-items: center;
      gap: 10px;
      padding: 12px 14px;
      border: 1px solid rgba(255, 255, 255, .8);
      border-radius: 14px;
      background: rgba(255, 255, 255, .92);
      box-shadow: 0 14px 35px rgba(55, 35, 25, .12);
      backdrop-filter: blur(12px);
      animation: indexFloat 6s ease-in-out infinite;
    }

    .float-chip .ico {
      display: grid;
      width: 35px;
      height: 35px;
      flex: none;
      place-items: center;
      border-radius: 10px;
      background: var(--first-color);
      color: #fff;
    }

    .float-chip .txt b {
      display: block;
      color: var(--hero-ink);
      font-size: 12px;
      font-weight: 700;
    }

    .float-chip .txt span {
      color: var(--hero-muted);
      font-size: 11px;
      font-weight: 600;
    }

    .chip-offer {
      top: 3%;
      right: -8%;
    }

    .chip-mentor {
      bottom: -4%;
      left: -8%;
      animation-delay: 1.2s;
    }

    .chip-progress {
      right: 5%;
      bottom: -4%;
      animation-delay: .6s;
    }

    @keyframes indexFloat {
      0%, 100% { transform: translateY(0); }
      50% { transform: translateY(-10px); }
    }

    @media (max-width: 991px) {
      .hero-grid {
        grid-template-columns: 1fr;
        gap: 40px;
        padding: 0 16px;
      }
      .hero-visual {
        max-width: 100%;
        margin: 0 auto;
      }
      .chip-offer { right: 8px; top: 0; }
      .chip-mentor { left: 8px; bottom: 0; }
      .chip-progress { right: 8px; }
    }

    @media (max-width: 520px) {
      .float-chip {
        display: none !important;
      }
      .hero-grid {
        padding: 0 14px !important;
      }
      .reg-mode-selector {
        grid-template-columns: 1fr !important;
      }
    }

    html,
    body,
    button,
    input,
    select,
    textarea {
      font-family: "Poppins", sans-serif;
    }

    .popup-msg {
      font-family: "Poppins", sans-serif;
    }

    #training-tracks,
    #trackModal {
      --orange: #ff5532;
      --orange-soft: #fff0eb;
      --muted: #777873;
      --line: #e8e7e2;
      --paper: #fafaf8;
      --white: #fff;
    }

    #training-tracks.section {
      padding: 68px 24px 76px;
           color:black;
    }

    #training-tracks button,
    #training-tracks input,
    #trackModal button {
      font: inherit;
    }

    #training-tracks button,
    #training-tracks a,
    #trackModal button,
    #trackModal a {
      -webkit-tap-highlight-color: transparent;
    }

    #training-tracks *,
    #training-tracks *::before,
    #training-tracks *::after,
    #trackModal *,
    #trackModal *::before,
    #trackModal *::after {
      box-sizing: border-box;
    }

    #training-tracks .container {
      width: min(1120px, 100%);
      max-width: none;
      margin: 0 auto;
      padding: 0;
    }

    #training-tracks .eyebrow {
      display: flex;
      align-items: center;
      gap: 9px;
      margin-bottom: 18px;
      padding: 0;
      border: 0;
      border-radius: 0;
      background: none;
      color: var(--orange);
      font-size: 11px;
      font-weight: 700;
      letter-spacing: .17em;
      text-transform: uppercase;
    }

    #training-tracks .intro {
      display: flex;
      justify-content: space-between;
      align-items: end;
      gap: 34px;
    }

    #training-tracks .intro h2 {
      margin: 0;
           color:black;
      letter-spacing: -.055em;
      text-transform: none;
    }

    #training-tracks .intro h2 span {
      background: none;
      color: var(--orange);
    }

    #training-tracks .intro-copy {
      max-width: 350px;
      margin: 0 0 3px;
      font-size: 14px;
      font-weight: 400;
      line-height: 1.75;
    }

    #training-tracks .controls {
      display: flex;
      justify-content: space-between;
      align-items: center;
      flex-wrap: wrap;
      gap: 16px;
      margin-top: 30px;
      padding: 18px 0;
      border-top: 1px solid var(--line);
      border-bottom: 1px solid var(--line);
    }

    #training-tracks .filters {
      display: flex;
      flex-wrap: wrap;
      gap: 7px;
    }

    #training-tracks .filter {
      padding: 9px 14px;
      border: 1px solid transparent;
      border-radius: 6px;
      background: transparent;
      font-size: 12px;
      font-weight: 600;
      cursor: pointer;
      transition: .2s ease;
    }

    #training-tracks .filter:hover {
      border-color: #f3c0b4;
      color: var(--orange);
    }

    #training-tracks .filter.active {
      background: var(--orange);
      color: #ffffff;
    }

    #training-tracks .search {
      display: flex;
      align-items: center;
      gap: 9px;
      width: min(270px, 100%);
      padding: 10px 12px;
      border: 1px solid var(--line);
      border-radius: 11px;
      background: #ffffff;
    }

    #training-tracks .search svg {
      width: 16px;
      height: 16px;
      flex: 0 0 auto;
      color: var(--muted);
    }

    #training-tracks .search input {
      width: 100%;
      min-width: 0;
      border: 0;
      outline: 0;
      font-size: 12px;
      background: transparent;
    }

    #training-tracks .search:focus-within {
      border-color: var(--orange);
      box-shadow: 0 0 0 3px rgba(255, 85, 50, .09);
    }

    #training-tracks .result-line {
      display: flex;
      justify-content: space-between;
      gap: 16px;
      margin: 20px 0 12px;
      color: var(--muted);
      font-size: 12px;
    }

    #training-tracks .result-line strong {
      color:black;
    }

    #training-tracks .grid {
      display: grid;
      grid-template-columns: repeat(3, minmax(0, 1fr));
      gap: 20px;
    }

    #training-tracks .card {
      display: flex;
      flex-direction: column;
      min-width: 0;
      min-height: 350px;
      padding: 22px;
      border: 1px solid #ecebe6;
      border-radius: 15px;
      background: var(--white);
      box-shadow: 0 10px 30px rgba(0, 0, 0, .05);
      transition: transform .22s ease, border-color .22s ease, box-shadow .22s ease;
    }

    #training-tracks .card:hover {
      transform: translateY(-4px);
      border-color: var(--orange);
      box-shadow: 0 18px 38px rgba(32, 32, 31, .09);
    }

    #training-tracks .card:focus-visible {
      outline: 3px solid rgba(255, 85, 50, .24);
      outline-offset: 3px;
    }

    #training-tracks .card-top {
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 12px;
      margin: 0;
    }

    #training-tracks .number {
      display: inline-flex;
      align-items: center;
      min-height: 30px;
      padding: 6px 10px;
      border: 1px solid rgba(255, 85, 50, .18);
      border-radius: 999px;
      background: var(--orange-soft);
      color: var(--orange);
      font: 700 11px "Poppins", sans-serif;
      letter-spacing: .08em;
      transition: color .22s ease, background .22s ease, border-color .22s ease;
    }

    #training-tracks .icon {
      display: grid;
      place-items: center;
      flex: 0 0 42px;
      width: 42px;
      height: 42px;
      border: 1px solid rgba(255, 85, 50, .18);
      border-radius: 13px;
      background: var(--orange-soft);
      color: var(--orange);
      box-shadow: 0 5px 12px rgba(255, 85, 50, .08);
      transition: color .22s ease, background .22s ease, border-color .22s ease, box-shadow .22s ease, transform .22s ease;
    }

    #training-tracks .card:hover .number,
    #training-tracks .card:focus-within .number,
    #training-tracks .card:hover .icon,
    #training-tracks .card:focus-within .icon {
      border-color: var(--orange);
      background: var(--orange);
      color: #fff;
    }

    #training-tracks .card:hover .icon,
    #training-tracks .card:focus-within .icon {
      box-shadow: 0 8px 18px rgba(255, 85, 50, .25);
      transform: translateY(-2px) rotate(3deg);
    }

    #training-tracks .icon svg {
      width: 20px;
      height: 20px;
      fill: none;
      stroke: currentColor;
      stroke-width: 1.8;
      stroke-linecap: round;
      stroke-linejoin: round;
    }

    #training-tracks .card h2 {
      min-height: 52px;
      margin: 15px 0 7px;
      color: #171717;
      font: 600 19px/1.35 "Poppins", sans-serif;
      letter-spacing: -.025em;
      text-transform: none;
    }

    #training-tracks .chips,
    #trackModal .chips {
      display: flex;
      flex-wrap: wrap;
      gap: 6px;
    }

    #training-tracks .chip,
    #trackModal .chip {
      padding: 6px 9px;
      border-radius: 7px;
      background: #f5f5f2;
      color: #656660;
      font-size: 10px;
      font-weight: 600;
    }

    #training-tracks .card > .chips {
      margin-top: 12px;
    }

    #training-tracks .card-bottom {
      display: flex;
      justify-content: space-between;
      align-items: center;
      gap: 10px;
      margin-top: auto;
      padding-top: 16px;
      border-top: 1px solid #efeee9;
    }

    #training-tracks .eligibility,
    #trackModal .eligibility {
      display: flex;
      flex-wrap: wrap;
      gap: 5px;
    }

    #training-tracks .eligibility .chip,
    #trackModal .eligibility .chip {
      border: 1px solid var(--line);
      background: #ffffff;
      font-size: 9px;
      font-weight: 500;
    }

    #training-tracks .details-btn {
      display: inline-flex;
      align-items: center;
      gap: 5px;
      flex: 0 0 auto;
      padding: 8px 10px;
      border: 1px solid rgba(255, 85, 50, .16);
      border-radius: 9px;
      background: #fff5f1;
      color: var(--orange);
      font-size: 11px;
      font-weight: 700;
      white-space: nowrap;
      cursor: pointer;
      transition: color .2s ease, background .2s ease, border-color .2s ease;
    }

    #training-tracks .details-btn:hover,
    #training-tracks .details-btn:focus-visible {
      border-color: var(--orange);
      background: var(--orange);
      color: #fff;
      outline: none;
    }

    #training-tracks .details-btn svg {
      width: 14px;
      height: 14px;
      transition: transform .2s ease;
    }

    #training-tracks .details-btn:hover svg {
      transform: translate(2px, -2px);
    }

    #training-tracks .details-btn svg {
      transition: transform .2s ease;
    }

    #training-tracks .empty {
      display: none;
      padding: 48px 16px;
      color: var(--muted);
      font-size: 13px;
      text-align: center;
    }

    #training-tracks .empty.show {
      display: block;
    }

    #training-tracks .cta {
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 20px;
      margin-top: 26px;
      padding: 22px 24px;
      border-radius: 15px;
      background: #20201f;
      color: #ffffff;
    }

    #training-tracks .cta h3 {
      margin: 0;
      color: #ffffff;
      font: 700 16px "Poppins", sans-serif;
      text-transform: none;
    }

    #training-tracks .cta p {
      margin: 6px 0 0;
      color: #c5c5c0;
      font-size: 12px;
      font-weight: 400;
    }

    #training-tracks .cta a {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      padding: 11px 15px;
      border-radius: 9px;
      background: var(--orange);
      color: #ffffff;
      font-size: 12px;
      font-weight: 700;
      text-decoration: none;
      white-space: nowrap;
      transition: background .2s ease;
    }

    #training-tracks .cta a:hover {
      background: #e94727;
    }

    #trackModal {
      position: fixed;
      inset: 0;
      z-index: 100000;
      display: grid;
      place-items: center;
      padding: 18px;
      background: rgba(20, 20, 20, .48);
           color:black;
      font-family: "Poppins", sans-serif;
      opacity: 0;
      pointer-events: none;
      transition: opacity .2s ease;
    }

    #trackModal.open {
      opacity: 1;
      pointer-events: auto;
    }

    #trackModal .modal-box {
      width: min(880px, 96vw);
      max-height: 92vh;
      overflow-y: auto;
      padding: 24px 28px;
      border-radius: 20px;
      background: #ffffff;
      box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
      transform: translateY(8px);
      transition: transform .2s ease;
    }

    #trackModal.open .modal-box {
      transform: translateY(0);
    }

    .modal-split-grid {
      display: grid;
       gap: 24px;
      margin-top: 18px;
    }

    @media (max-width: 820px) {
      .modal-split-grid {
        grid-template-columns: 1fr;
        gap: 20px;
      }
      #trackModal .modal-box {
        padding: 20px 18px;
      }
    }

    .enroll-form-card {
      background: #fafaf8;
      border: 1.5px solid #fed7aa;
      border-radius: 16px;
      padding: 18px 20px;
      box-shadow: 0 4px 15px rgba(255, 85, 50, 0.05);
    }

    .ef-header h4 {
      font-size: 16px;
      font-weight: 800;
      color: #0f172a;
      margin: 6px 0 2px;
    }

    .ef-header p {
      font-size: 11.5px;
      color: #64748b;
      margin: 0 0 12px;
      line-height: 1.45;
    }

    .ef-pill {
      display: inline-flex;
      align-items: center;
      gap: 5px;
      background: #fff7ed;
      color: #ea580c;
      border: 1px solid #ffedd5;
      padding: 2px 9px;
      border-radius: 999px;
      font-size: 10.5px;
      font-weight: 700;
      text-transform: uppercase;
    }

    .ef-group {
      margin-bottom: 11px;
    }

    .ef-group label {
      display: block;
      font-size: 11px;
      font-weight: 700;
      color: #334155;
      margin-bottom: 4px;
      text-transform: uppercase;
      letter-spacing: 0.04em;
    }

    .ef-input-wrap {
      position: relative;
      display: flex;
      align-items: center;
    }

    .ef-input-wrap i {
      position: absolute;
      left: 12px;
      color: #94a3b8;
      font-size: 12px;
    }

    .ef-input-wrap input {
      width: 100%;
      padding: 8px 12px 8px 34px;
      border: 1.5px solid #cbd5e1;
      border-radius: 9px;
      background: #ffffff;
      font-size: 12.5px;
      font-family: inherit;
      color: #0f172a;
      outline: none;
      transition: border-color 0.2s;
    }

    .ef-input-wrap input:focus {
      border-color: #ff5532;
    }

    .ef-row-split {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 10px;
    }

    .ef-mode-toggle {
      display: flex;
      gap: 3px;
      background: #e2e8f0;
      padding: 3px;
      border-radius: 9px;
    }

    .ef-mode-btn {
      flex: 1;
      padding: 6px 4px;
      border: none;
      border-radius: 7px;
      font-size: 11.5px;
      font-weight: 700;
      cursor: pointer;
      background: transparent;
      color: #64748b;
      transition: all 0.2s;
    }

    .ef-mode-btn.is-active {
      background: #ff5532;
      color: #ffffff;
      box-shadow: 0 2px 6px rgba(255, 85, 50, 0.3);
    }

    .ef-select {
      width: 100%;
      padding: 7px 10px;
      border: 1.5px solid #cbd5e1;
      border-radius: 9px;
      background: #ffffff;
      font-size: 11.5px;
      font-weight: 600;
      color: #0f172a;
      outline: none;
    }

    .ef-pricing-box {
      background: #ffffff;
      border: 1.5px dashed #fdba74;
      border-radius: 10px;
      padding: 10px 14px;
      margin: 12px 0;
    }

    .ef-price-row {
      display: flex;
      justify-content: space-between;
      align-items: center;
      font-size: 11.5px;
      color: #475569;
      margin-bottom: 4px;
    }

    .ef-price-row:last-child {
      margin-bottom: 0;
      padding-top: 4px;
      border-top: 1px solid #f1f5f9;
    }

    .ef-reg-price {
      color: #059669;
      font-weight: 800;
      font-size: 13.5px;
    }

    .ef-full-price {
      color: #ff5532;
      font-weight: 900;
      font-size: 14.5px;
    }

    .ef-actions {
      display: flex;
      flex-direction: column;
      gap: 8px;
      margin-top: 6px;
    }

    .ef-btn {
      width: 100%;
      padding: 10px 12px;
      border: none;
      border-radius: 10px;
      font-size: 12.5px;
      font-weight: 800;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      gap: 7px;
      cursor: pointer;
      text-decoration: none;
      transition: all 0.2s ease;
    }

    .ef-btn-reg {
      background: linear-gradient(135deg, #059669 0%, #047857 100%);
      color: #ffffff;
      box-shadow: 0 3px 10px rgba(5, 150, 105, 0.25);
    }

    .ef-btn-reg:hover {
      background: linear-gradient(135deg, #047857 0%, #065f46 100%);
      transform: translateY(-1px);
    }

    .ef-btn-full {
      background: linear-gradient(135deg, #ff5532 0%, #ea580c 100%);
      color: #ffffff;
      box-shadow: 0 3px 10px rgba(255, 85, 50, 0.3);
    }

    .ef-btn-full:hover {
      background: linear-gradient(135deg, #e64522 0%, #c2410c 100%);
      transform: translateY(-1px);
    }

    .ef-btn-wa {
      background: #ecfdf5;
      color: #059669;
      border: 1px solid #a7f3d0;
      font-size: 11.5px;
      font-weight: 700;
    }

    .ef-btn-wa:hover {
      background: #d1fae5;
    }

    #trackModal .modal-head {
      display: flex;
      justify-content: space-between;
      gap: 20px;
      align-items: start;
    }

    #trackModal .modal-label {
      color: var(--orange);
      font-size: 10px;
      font-weight: 700;
      letter-spacing: .13em;
      text-transform: uppercase;
    }

    #trackModal .modal-box h2 {
      margin: 8px 0 6px;
           color:black;
      font: 700 23px/1.25 "Poppins", sans-serif;
      letter-spacing: -.04em;
      text-transform: none;
    }

    #trackModal .modal-category {
      color: var(--muted);
      font-size: 12px;
      font-weight: 400;
    }

    #trackModal .close {
      flex: 0 0 auto;
      width: 34px;
      height: 34px;
      border: 1px solid var(--line);
      border-radius: 50%;
      background: #ffffff;
      color: var(--muted);
      font-size: 20px;
      line-height: 1;
      cursor: pointer;
    }

    #trackModal .close:hover {
      border-color: var(--orange);
      color: var(--orange);
    }

    #trackModal .modal-block {
      margin-top: 23px;
    }

    #trackModal .modal-block h3 {
      margin: 0 0 9px;
      color: var(--muted);
      font-size: 10px;
      letter-spacing: .1em;
      text-transform: uppercase;
    }

    #trackModal .project {
      padding: 15px;
      border: 1px solid #f4d4cb;
      border-radius: 12px;
      background: #fff6f2;
      color: #5f5b58;
      font-size: 13px;
      line-height: 1.7;
    }

    #trackModal .modal-actions {
      display: flex;
      justify-content: end;
      gap: 9px;
      margin-top: 24px;
      padding-top: 17px;
      border-top: 1px solid var(--line);
    }

    #trackModal .modal-actions button,
    #trackModal .modal-actions a {
      padding: 10px 13px;
      border: 1px solid var(--line);
      border-radius: 9px;
      background: #ffffff;
           color:black;
      font-size: 12px;
      font-weight: 700;
      text-decoration: none;
      cursor: pointer;
    }

    #trackModal .modal-actions a {
      border-color: var(--orange);
      background: var(--orange);
      color: #ffffff;
    }

    @media (max-width: 900px) {
      #training-tracks .grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
      #training-tracks .intro { align-items: start; flex-direction: column; gap: 15px; }
      #training-tracks .intro-copy { max-width: 520px; }
    }

    @media (max-width: 560px) {
      #training-tracks.section { padding: 44px 16px 52px; }
      #training-tracks .intro h2 { font-size: 31px; }
      #training-tracks .controls { align-items: stretch; }
      #training-tracks .filters { gap: 4px; }
      #training-tracks .filter { padding: 8px 10px; font-size: 11px; }
      #training-tracks .search { width: 100%; }
      #training-tracks .grid { grid-template-columns: 1fr; }
      #training-tracks .card { min-height: 0; padding: 19px; }
      #training-tracks .card h2 { min-height: 0; font-size: 16px; }
      #training-tracks .cta { align-items: start; flex-direction: column; padding: 20px; }
      #trackModal .modal-box { padding: 22px; }
      #trackModal .modal-box h2 { font-size: 21px; }
    }

    @media (prefers-reduced-motion: reduce) {
      #training-tracks *,
      #training-tracks *::before,
      #training-tracks *::after,
      #trackModal *,
      #trackModal *::before,
      #trackModal *::after {
        transition-duration: .01ms !important;
      }
    }
    #training-tracks .duration-filters {
      flex: 1 1 auto;
      gap: 9px;
    }

    #training-tracks .duration-filters .filter {
      min-width: 108px;
      padding: 11px 18px;
      border: 1px solid var(--line);
      background: #fff;
    }

    #training-tracks .duration-filters .filter.active {
      border-color: var(--orange);
      background: var(--orange);
      color: #fff;
      box-shadow: 0 7px 18px rgba(255, 85, 50, .18);
    }

    #training-tracks .duration-summary {
      color: var(--muted);
    }

    #training-tracks .card-duration {
      display: inline-flex;
      align-items: center;
      margin-top: 13px;
      padding: 5px 9px;
      border-radius: 999px;
      background: #fff2ed;
      color: #bf3a1d;
      font-size: 10px;
      font-weight: 700;
    }

    #training-tracks .card-summary {
      min-height: 48px;
      margin: 10px 0 0;
      color: #666760;
      font-size: 12px;
      line-height: 1.65;
    }

    #trackModal .course-overview {
      color: #5f5b58;
      font-size: 13px;
      line-height: 1.75;
    }

    #trackModal .modal-roadmap {
      display: grid;
      gap: 8px;
      margin: 0;
      padding: 0;
      list-style: none;
    }

    #trackModal .modal-roadmap li {
      position: relative;
      padding: 10px 12px 10px 34px;
      border: 1px solid #efeee9;
      border-radius: 10px;
      color: #5f5b58;
      font-size: 12px;
      line-height: 1.55;
    }

    #trackModal .modal-roadmap li::before {
      content: "";
      position: absolute;
      top: 16px;
      left: 13px;
      width: 8px;
      height: 8px;
      border-radius: 50%;
      background: var(--orange);
    }

    @media (max-width: 560px) {
      #training-tracks .duration-filters { display: grid; grid-template-columns: repeat(3, 1fr); }
      #training-tracks .duration-filters .filter { min-width: 0; padding: 10px 7px; }
      #training-tracks .card-summary { min-height: 0; }
    }
  

    .tm-fees {
      padding: clamp(56px, 7vw, 88px) 24px;
      background: linear-gradient(180deg, #f8f8f5 0%, #fff 100%);
      color: var(--text-color);
    }

    .tm-fees-wrap {
      width: min(1180px, 100%);
      margin: 0 auto;
    }

    .tm-fees-head {
      display: grid;
      grid-template-columns: minmax(0, 1.1fr) minmax(300px, .9fr);
      align-items: end;
      gap: clamp(24px, 5vw, 64px);
      margin-bottom: 38px;
    }

    .tm-fees-eyebrow {
      display: flex;
      align-items: center;
      gap: 9px;
      margin-bottom: 14px;
      color: var(--first-color);
      font-size: 11px;
      font-weight: 700;
      letter-spacing: .17em;
      text-transform: uppercase;
    }


    .tm-fees-title {
      margin: 0;
      max-width: 650px;
      color: var(--text-color);
      font-weight: 700;
      line-height: 1.08;
      letter-spacing: -.045em;
      text-transform: none;
    }

    .tm-fees-title span {
      background: none;
      color: var(--first-color);
    }

    .tm-fees-head-right {
      display: flex;
      flex-direction: column;
      align-items: flex-start;
      gap: 20px;
    }

    .tm-fees-sub {
      max-width: 440px;
      margin: 0;
      font-size: 14px;
      font-weight: 400;
      line-height: 1.7;
      color: var(--second-color);
    }

    .tm-fees-durations {
      display: flex;
      flex-wrap: wrap;
      gap: 5px;
      padding: 5px;
      border: 1px solid #e6e6e1;
      border-radius: 12px;
      background: #fff;
      box-shadow: 0 8px 24px rgba(17, 17, 17, .04);
    }

    .tm-duration {
      min-height: 40px;
      padding: 9px 16px;
      border: 0;
      border-radius: 9px;
      background: transparent;
      color: var(--second-color);
      font-size: 12px;
      font-weight: 600;
      cursor: pointer;
      transition: .2s ease;
    }

    .tm-duration:hover {
      background: #fff0eb;
      color: var(--first-color);
    }

    .tm-duration.is-active {
      background: var(--first-color);
      color: #fff;
    }

    .tm-duration.is-active:hover {
      background: #e94727;
      color: #fff;
    }

    .tm-fees-grid {
      display: grid;
      grid-template-columns: repeat(3, minmax(0, 1fr));
      gap: 18px;
    }

    .tm-fee-card {
      display: flex;
      flex-direction: column;
      min-height: 290px;
      padding: 26px;
      border: 1px solid #e6e6e1;
      border-radius: 18px;
      background: #fff;
      box-shadow: 0 12px 32px rgba(17, 17, 17, .045);
      transition: transform .22s ease, box-shadow .22s ease, border-color .22s ease;
    }

    .tm-fee-card:hover {
      transform: translateY(-5px);
      border-color: rgba(255, 85, 50, .45);
      box-shadow: 0 20px 42px rgba(17, 17, 17, .09);
    }

    .tm-fee-card--featured {
      border-color: var(--first-color);
      box-shadow: 0 14px 36px rgba(255, 85, 50, .1);
    }

    .tm-fee-badge {
      align-self: flex-start;
      margin-bottom: 20px;
      padding: 7px 11px;
      border-radius: 999px;
      background: #fff0eb;
      color: var(--first-color);
      font-size: 10px;
      font-weight: 700;
      letter-spacing: .1em;
      text-transform: uppercase;
    }

    .tm-fee-mode {
      color: var(--second-color);
      font-size: 12px;
      font-weight: 600;
      letter-spacing: .07em;
      text-transform: uppercase;
    }

    .tm-fee-price {
      margin: 11px 0 0;
      color: var(--text-color);
      font-size: clamp(30px, 3vw, 38px);
      font-weight: 800;
      line-height: 1.1;
      letter-spacing: -.045em;
      text-transform: none;
    }

    .tm-fee-price--ask {
      color: var(--first-color);
      font-size: clamp(20px, 2.1vw, 24px);
    }

    .tm-fee-note {
      min-height: 42px;
      margin: 12px 0 24px;
      color: var(--second-color);
      font-size: 12px;
      font-weight: 400;
      line-height: 1.7;
    }

    .tm-fee-save {
      color: var(--first-color);
      font-weight: 600;
    }

    .tm-fee-cta {
      margin-top: auto;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      gap: 7px;
      width: 100%;
      min-height: 46px;
      padding: 10px 18px;
      border-radius: 10px;
      background: var(--first-color);
      background-clip: border-box;
      color: #fff;
      box-shadow: none;
      font-family: "Poppins", sans-serif;
      font-size: 12px;
      font-weight: 700;
      transform: none;
      transition: background .2s ease, transform .2s ease;
    }

    .tm-fee-cta:hover,
    .tm-fee-cta:focus-visible {
      background: #e94727;
      background-clip: border-box;
      color: #fff;
      transform: translateY(-1px);
    }

    .tm-fee-cta:focus-visible,
    .tm-duration:focus-visible {
      outline: 3px solid rgba(255, 85, 50, .28);
      outline-offset: 2px;
    }

    .tm-fees-table-card {
      margin-top: 28px;
      padding: 24px;
      border: 1px solid #e8e7e2;
      border-radius: 18px;
      background: #fff;
      box-shadow: 0 12px 32px rgba(17, 17, 17, .035);
    }

    .tm-fees-table-title {
      margin: 0 0 16px;
      color: var(--second-color);
      font-size: 11px;
      font-weight: 700;
      letter-spacing: .12em;
      text-transform: uppercase;
    }

    .tm-fees-table-scroll {
      overflow-x: auto;
    }

    .tm-fees-table {
      width: 100%;
      min-width: 440px;
      border-collapse: collapse;
    }

    .tm-fees-table th,
    .tm-fees-table td {
      padding: 13px 14px;
      text-align: left;
      font-size: 12px;
    }

    .tm-fees-table thead th {
      border-bottom: 1px solid #e8e7e2;
      color: var(--second-color);
      font-size: 10px;
      font-weight: 700;
      letter-spacing: .1em;
      text-transform: uppercase;
    }

    .tm-fees-table tbody tr {
      border-bottom: 1px solid #f1f0ec;
      cursor: pointer;
      transition: background 0.15s ease;
    }

    .tm-fees-table tbody tr:hover {
      background: #fafaf9;
    }

    .tm-fees-table tbody tr:last-child {
      border-bottom: 0;
    }

    .tm-fees-table tbody tr.is-active {
      background: #fff6f2;
    }

    .tm-fees-table tbody td:first-child {
      color: var(--text-color);
      font-weight: 600;
    }

    .tm-fees-table .tm-ask {
      color: var(--first-color);
      font-weight: 600;
    }

    .tm-fees-foot {
      margin: 14px 0 0;
      color: var(--second-color);
      font-size: 11px;
      font-weight: 400;
      line-height: 1.65;
    }

    @media (max-width: 900px) {
      .tm-fees-head { grid-template-columns: 1fr; gap: 24px; }
      .tm-fees-head-right { gap: 15px; }
      .tm-fees-sub { max-width: 600px; }
      .tm-fees-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    }

    @media (max-width: 620px) {
      .tm-fees { padding: 48px 16px 56px; }
      .tm-fees-head { margin-bottom: 26px; }
      .tm-fees-grid { grid-template-columns: 1fr; }
      .tm-fee-card { min-height: 0; padding: 22px; }
      .tm-fee-note { min-height: 0; }
      .tm-fees-durations { width: 100%; }
      .tm-duration { flex: 1; padding-inline: 10px; }
      .tm-fees-table-card { margin-top: 20px; padding: 18px; }
    }

    @media (prefers-reduced-motion: reduce) {
      .tm-fees *,
      .tm-fees *::before,
      .tm-fees *::after {
        transition-duration: .01ms !important;
      }
    }
  

    .ncx-marquee-section {
      --ncx-accent: #ff5532;
      --ncx-bg: #080808;
      --ncx-text: #ffffff;
      width: 100%;
      overflow: hidden;
      position: relative;
      background: var(--ncx-bg);
      padding: 23px 0;
      border-top: 1px solid rgba(255, 85, 50, 0.3);
      border-bottom: 1px solid rgba(255, 85, 50, 0.3);
    }

    /* Moving track (two identical groups for a seamless loop) */
    .ncx-marquee-track {
      display: flex;
      width: max-content;
      animation: ncx-marquee-scroll 32s linear infinite;
      will-change: transform;
    }

    /* Pause the loop while hovered */
    .ncx-marquee-section:hover .ncx-marquee-track {
      animation-play-state: paused;
    }

    /* Each repeated content group */
    .ncx-marquee-content {
      display: flex;
      align-items: center;
      flex-shrink: 0;
      gap: 27px;
      padding-right: 27px;
    }

    /* Main text */
    .ncx-marquee-solid,
    .ncx-marquee-outline {
      flex-shrink: 0;
      white-space: nowrap;
      font-family: inherit;
      /* Poppins, inherited from body */
      font-size: clamp(30px, 4vw, 40px);
      font-weight: 800;
      line-height: 1.15;
      letter-spacing: -1.8px;
    }

    /* Solid white typography */
    .ncx-marquee-solid {
      color: var(--ncx-text);
      transition: color 0.3s ease;
    }

    /* Transparent fill with an italic Poppins outline for contrast */
    .ncx-marquee-outline {
      color: transparent;
      -webkit-text-stroke: 1.2px rgba(255, 255, 255, 0.75);
      font-style: italic;
      transition: -webkit-text-stroke-color 0.3s ease;
    }

    /* Orange diamond separators */
    .ncx-marquee-dot {
      display: inline-block;
      width: 10px;
      height: 10px;
      flex-shrink: 0;
      background: var(--ncx-accent);
      transform: rotate(45deg);
      transition: transform 0.3s ease;
    }

    /* Hover details */
    .ncx-marquee-section:hover .ncx-marquee-dot {
      transform: rotate(45deg) scale(1.2);
    }

    .ncx-marquee-section:hover .ncx-marquee-solid {
      color: var(--ncx-accent);
    }

    /* Right-to-left movement */
    @keyframes ncx-marquee-scroll {
      from {
        transform: translateX(0);
      }

      to {
        transform: translateX(-50%);
      }
    }

    /* Accessibility */
    @media (prefers-reduced-motion: reduce) {
      .ncx-marquee-track {
        animation: none;
      }
    }

    /* Responsive design */
    @media (max-width: 768px) {
      .ncx-marquee-section {
        padding: 18px 0;
      }

      .ncx-marquee-content {
        gap: 19px;
        padding-right: 19px;
      }

      .ncx-marquee-solid,
      .ncx-marquee-outline {
        font-size: 34px;
        letter-spacing: -1px;
      }

      .ncx-marquee-dot {
        width: 7px;
        height: 7px;
      }
    }

    @media (max-width: 480px) {

      .ncx-marquee-solid,
      .ncx-marquee-outline {
        font-size: 28px;
      }
    }
  

    .ncx-proof {
      --ncx-orange: #ff5532;
      --ncx-paper: #fafaf8;
      --ncx-card: #ffffff;
      --ncx-ink: #111111;
      --ncx-ink-soft: #575757;
      --ncx-line: rgba(17, 17, 17, .12);
      --ncx-line-strong: rgba(17, 17, 17, .28);
      --ncx-sans: "Poppins", sans-serif;
      --ncx-ease: cubic-bezier(.22, .61, .36, 1);

      position: relative;
      padding: clamp(44px, 5vw, 64px) clamp(16px, 4vw, 48px) clamp(40px, 4.5vw, 56px);
      background: var(--ncx-paper);
      color: var(--ncx-ink);
      font-family: var(--ncx-sans);
      overflow: hidden;
      -webkit-font-smoothing: antialiased;
    }

    /* subtle halftone corner */
    .ncx-proof::before {
      content: "";
      position: absolute;
      top: -140px;
      right: -140px;
      width: 520px;
      height: 520px;
      background-image: radial-gradient(var(--ncx-line-strong) 1.1px, transparent 1.2px);
      background-size: 15px 15px;
      opacity: .5;
      pointer-events: none;
      -webkit-mask-image: radial-gradient(circle at 70% 30%, #000, transparent 72%);
      mask-image: radial-gradient(circle at 70% 30%, #000, transparent 72%);
    }

    .ncx-proof-inner {
      max-width: 1220px;
      margin: 0 auto;
      position: relative;
    }

    /* hidden radios that drive the CSS-only tabs */
    .ncx-proof-input {
      position: absolute;
      opacity: 0;
      width: 1px;
      height: 1px;
      pointer-events: none;
    }

    /* ---------- head ---------- */
    .ncx-proof-eyebrow {
      display: inline-flex;
      align-items: center;
      gap: 11px;
      margin-bottom: 12px;
      font-size: 10px;
      font-weight: 600;
      letter-spacing: .22em;
      text-transform: uppercase;
     
    }

    .ncx-proof-eyebrow::before {
      content: "";
      width: 30px;
      height: 1px;
      background: var(--ncx-orange);
    }

    .ncx-proof-eyebrow b {
      font-family: var(--ncx-sans);
      font-weight: 500;
      letter-spacing: .04em;
      color: var(--ncx-ink-soft);
      font-size: 11px;
    }

    .ncx-proof-head h2 {
      line-height: 1.02;
      letter-spacing: -.035em;

    }

    .ncx-proof-head h2 em {
      font-family: var(--ncx-sans);
      font-style: italic;
      font-weight: 400;
      letter-spacing: -.02em;
      color: var(--ncx-orange);
    }

    .ncx-strike {
      position: relative;
      white-space: nowrap;
    }

    .ncx-strike::after {
      content: "";
      position: absolute;
      left: -.02em;
      right: -.02em;
      top: 52%;
      height: .075em;
      background: var(--ncx-orange);
      transform: scaleX(0);
      transform-origin: left;
      animation: ncx-strike-in 1.1s var(--ncx-ease) .9s forwards;
    }

    @keyframes ncx-strike-in {
      to {
        transform: scaleX(1);
      }
    }

    .ncx-proof-dek {
      margin-top: 14px;
      max-width: 60ch;
      color: var(--ncx-ink-soft);
      font-size: clamp(13px, 1.1vw, 15px);
      line-height: 1.6;
    }

    .ncx-proof-dek strong {
      color: var(--ncx-ink);
      font-weight: 600;
    }

    /* ---------- board / tabs / stage ---------- */
    .ncx-proof-board {
      margin-top: clamp(38px, 5vw, 60px);
      display: grid;
      grid-template-columns: minmax(240px, .82fr) 1.18fr;
      gap: clamp(18px, 2.4vw, 32px);
      align-items: start;
    }

    @media (max-width: 940px) {
      .ncx-proof-board {
        grid-template-columns: 1fr;
        gap: 22px;
      }
    }

    .ncx-proof-tabs {
      list-style: none;
      display: flex;
      flex-direction: column;
      border-top: 1px solid var(--ncx-line);
    }

    .ncx-proof-tab {
      display: grid;
      grid-template-columns: auto 1fr auto;
      align-items: center;
      gap: 12px;
      padding: 13px 6px 13px 2px;
      border-bottom: 1px solid var(--ncx-line);
      cursor: pointer;
      position: relative;
      transition: padding .4s var(--ncx-ease);
    }

    .ncx-proof-tab::after {
      /* accent fill bar */
      content: "";
      position: absolute;
      left: -2px;
      bottom: -1px;
      height: 2px;
      width: 0;
      background: var(--ncx-orange);
      transition: width .5s var(--ncx-ease);
    }

    .ncx-proof-num {
      font-family: var(--ncx-sans);
      font-size: 10.5px;
      color: var(--ncx-ink-soft);
      letter-spacing: .06em;
      transition: color .4s;
    }

    .ncx-proof-stack {
      display: block;
    }

    .ncx-proof-txt {
      display: block;
      font-size: 14px;
      font-weight: 600;
      letter-spacing: -.012em;
      line-height: 1.3;
    }

    .ncx-proof-hint {
      display: block;
      font-size: 11.5px;
      color: var(--ncx-ink-soft);
      line-height: 1.45;
      margin-top: 4px;
      font-weight: 400;
      max-height: 0;
      overflow: hidden;
      opacity: 0;
      transition: .5s var(--ncx-ease);
    }

    .ncx-proof-arrow {
      font-size: 13px;
      color: var(--ncx-line-strong);
      transition: .4s var(--ncx-ease);
    }

    .ncx-proof-tab:hover {
      padding-left: 10px;
    }

    .ncx-proof-tab:hover .ncx-proof-arrow {
      color: var(--ncx-orange);
    }

    .ncx-proof-stage {
      position: relative;
      min-height: clamp(300px, 34vw, 380px);
      border: 1px solid var(--ncx-line-strong);
      border-radius: 22px;
      background: var(--ncx-card);
      box-shadow: 0 32px 70px -46px rgba(17, 17, 17, .42);
      overflow: hidden;
    }

    .ncx-proof-pane {
      position: absolute;
      inset: 0;
      padding: clamp(16px, 2vw, 24px);
      opacity: 0;
      transform: translateY(16px) scale(.985);
      transition: opacity .5s var(--ncx-ease), transform .6s var(--ncx-ease);
      pointer-events: none;
      display: flex;
      flex-direction: column;
    }

    .ncx-proof-pane--dark {
      background: var(--ncx-ink);
      color: #fff;
      border-radius: 22px;
    }

    .ncx-proof-pane-head {
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 10px;
      margin-bottom: 12px;
    }

    .ncx-proof-kicker {
      font-family: var(--ncx-sans);
      font-size: 9.5px;
      letter-spacing: .12em;
      text-transform: uppercase;
      color: var(--ncx-ink-soft);
    }

    .ncx-proof-pane--dark .ncx-proof-kicker {
      color: rgba(255, 255, 255, .55);
    }

    .ncx-proof-chip {
      font-size: 9.5px;
      font-weight: 600;
      letter-spacing: .1em;
      text-transform: uppercase;
      padding: 5px 10px;
      border-radius: 999px;
      border: 1px solid var(--ncx-line-strong);
    }

    .ncx-proof-chip--on {
      background: var(--ncx-orange);
      border-color: var(--ncx-orange);
      color: #fff;
    }

    .ncx-proof-pane h3 {
      font-size: clamp(1.1rem, 1.9vw, 1.4rem);
      letter-spacing: -.03em;
      line-height: 1.12;
      font-weight: 700;
    }

    .ncx-proof-body {
      font-size: 12.5px;
      line-height: 1.55;
      color: var(--ncx-ink-soft);
      margin-top: 7px;
      max-width: 48ch;
    }

    .ncx-proof-pane--dark .ncx-proof-body {
      color: rgba(255, 255, 255, .62);
    }

    .ncx-proof-art {
      position: relative;
      margin-top: auto;
      padding-top: 14px;
    }

    .ncx-proof-art img {
      display: block;
      width: 100%;
      height: clamp(104px, 13vw, 138px);
      object-fit: cover;
      border-radius: 14px;
      border: 1px solid var(--ncx-line);
      background: var(--ncx-paper);
    }

    .ncx-proof-pane--dark .ncx-proof-art img {
      border-color: rgba(255, 255, 255, .16);
    }

    .ncx-proof-art-tag {
      position: absolute;
      left: 12px;
      bottom: 12px;
      font-family: var(--ncx-sans);
      font-size: 9px;
      letter-spacing: .06em;
      text-transform: uppercase;
      color: #fff;
      background: rgba(17, 17, 17, .62);
      padding: 4px 9px;
      border-radius: 999px;
    }

    /* ---------- checked states (CSS-only tabs) ---------- */
    #oc1:checked~.ncx-proof-inner .ncx-proof-pane--1,
    #oc2:checked~.ncx-proof-inner .ncx-proof-pane--2,
    #oc3:checked~.ncx-proof-inner .ncx-proof-pane--3,
    #oc4:checked~.ncx-proof-inner .ncx-proof-pane--4,
    #oc5:checked~.ncx-proof-inner .ncx-proof-pane--5 {
      opacity: 1;
      transform: none;
      pointer-events: auto;
    }

    #oc1:checked~.ncx-proof-inner .ncx-proof-tab[for="oc1"],
    #oc2:checked~.ncx-proof-inner .ncx-proof-tab[for="oc2"],
    #oc3:checked~.ncx-proof-inner .ncx-proof-tab[for="oc3"],
    #oc4:checked~.ncx-proof-inner .ncx-proof-tab[for="oc4"],
    #oc5:checked~.ncx-proof-inner .ncx-proof-tab[for="oc5"] {
      padding-left: 12px;
    }

    #oc1:checked~.ncx-proof-inner .ncx-proof-tab[for="oc1"]::after,
    #oc2:checked~.ncx-proof-inner .ncx-proof-tab[for="oc2"]::after,
    #oc3:checked~.ncx-proof-inner .ncx-proof-tab[for="oc3"]::after,
    #oc4:checked~.ncx-proof-inner .ncx-proof-tab[for="oc4"]::after,
    #oc5:checked~.ncx-proof-inner .ncx-proof-tab[for="oc5"]::after {
      width: calc(100% + 2px);
    }

    #oc1:checked~.ncx-proof-inner .ncx-proof-tab[for="oc1"] .ncx-proof-hint,
    #oc2:checked~.ncx-proof-inner .ncx-proof-tab[for="oc2"] .ncx-proof-hint,
    #oc3:checked~.ncx-proof-inner .ncx-proof-tab[for="oc3"] .ncx-proof-hint,
    #oc4:checked~.ncx-proof-inner .ncx-proof-tab[for="oc4"] .ncx-proof-hint,
    #oc5:checked~.ncx-proof-inner .ncx-proof-tab[for="oc5"] .ncx-proof-hint {
      max-height: 60px;
      opacity: 1;
      margin-top: 6px;
    }

    #oc1:checked~.ncx-proof-inner .ncx-proof-tab[for="oc1"] .ncx-proof-num,
    #oc2:checked~.ncx-proof-inner .ncx-proof-tab[for="oc2"] .ncx-proof-num,
    #oc3:checked~.ncx-proof-inner .ncx-proof-tab[for="oc3"] .ncx-proof-num,
    #oc4:checked~.ncx-proof-inner .ncx-proof-tab[for="oc4"] .ncx-proof-num,
    #oc5:checked~.ncx-proof-inner .ncx-proof-tab[for="oc5"] .ncx-proof-num {
      color: var(--ncx-orange);
    }

    #oc1:checked~.ncx-proof-inner .ncx-proof-tab[for="oc1"] .ncx-proof-arrow,
    #oc2:checked~.ncx-proof-inner .ncx-proof-tab[for="oc2"] .ncx-proof-arrow,
    #oc3:checked~.ncx-proof-inner .ncx-proof-tab[for="oc3"] .ncx-proof-arrow,
    #oc4:checked~.ncx-proof-inner .ncx-proof-tab[for="oc4"] .ncx-proof-arrow,
    #oc5:checked~.ncx-proof-inner .ncx-proof-tab[for="oc5"] .ncx-proof-arrow {
      color: var(--ncx-orange);
      transform: translateX(4px);
    }

    /* focus ring when a hidden radio receives keyboard focus */
    .ncx-proof-input:focus-visible~.ncx-proof-inner .ncx-proof-tabs {
      outline: 2px solid var(--ncx-orange);
      outline-offset: 6px;
      border-radius: 6px;
    }

    /* ---------- foot slabs ---------- */
    .ncx-proof-slabs {
      margin-top: clamp(26px, 3vw, 40px);
      display: grid;
      grid-template-columns: 1.15fr .85fr;
      gap: 16px;
    }

    @media (max-width: 940px) {
      .ncx-proof-slabs {
        grid-template-columns: 1fr;
      }
    }

    .ncx-proof-slab {
      border-radius: 18px;
      padding: clamp(18px, 2.2vw, 26px);
      display: flex;
      flex-direction: column;
      justify-content: space-between;
      gap: 16px;
      min-height: 150px;
    }

    .ncx-proof-slab--a {
      background: var(--ncx-orange);
      color: #fff;
      position: relative;
      overflow: hidden;
    }

    .ncx-proof-slab--a::after {
      content: "";
      position: absolute;
      right: -70px;
      bottom: -90px;
      width: 260px;
      height: 260px;
      border-radius: 50%;
      border: 34px solid rgba(255, 255, 255, .16);
    }

    .ncx-proof-slab--b {
      background: var(--ncx-ink);
      color: var(--ncx-paper);
    }

    .ncx-proof-slab h4 {
      font-size: clamp(1.05rem, 1.7vw, 1.3rem);
      letter-spacing: -.028em;
      line-height: 1.18;
      font-weight: 700;
      max-width: 22ch;
    }

    .ncx-proof-slab p {
      font-size: 12px;
      line-height: 1.55;
      opacity: .86;
      max-width: 42ch;
      margin-top: 6px;
    }

    .ncx-proof-slab a {
      align-self: flex-start;
      display: inline-flex;
      align-items: center;
      gap: 9px;
      background:white;
      color: black;
      text-decoration: none;
      font-size: 12px;
      font-weight: 600;
      padding: 10px 18px;
      border-radius: 6px;
      transition: transform .4s var(--ncx-ease);
      position: relative;
      z-index: 1;
    }

    .ncx-proof-slab--b a {
      background: var(--ncx-paper);
      color: var(--ncx-ink);
    }

    .ncx-proof-slab a:hover {
      transform: translateX(6px);
    }

    .ncx-proof-slab a span {
      transition: .4s var(--ncx-ease);
    }

    .ncx-proof-slab a:hover span {
      transform: translateX(3px);
    }

    .ncx-proof-kv {
      display: flex;
      gap: 28px;
      flex-wrap: wrap;
    }

    .ncx-proof-kv div b {
      display: block;
      font-family: var(--ncx-sans);
      font-size: clamp(1.4rem, 2.6vw, 1.95rem);
      line-height: 1;
      letter-spacing: -.03em;
    }

    .ncx-proof-kv div span {
      font-size: 10px;
      letter-spacing: .06em;
      opacity: .7;
      display: block;
      margin-top: 5px;
    }

    /* ---------- reduced motion ---------- */
    @media (prefers-reduced-motion: reduce) {

      .ncx-proof *,
      .ncx-proof *::before,
      .ncx-proof *::after {
        animation: none !important;
        transition: none !important;
      }

      /* keep the heading strike visible without the animation */
      .ncx-strike::after {
        transform: scaleX(1) !important;
      }
    }
  

    .itraining-alumni {
      --alumni-accent: #ff5532;
      padding: clamp(52px, 7vw, 84px) 20px;
      overflow: hidden;
      background: #f7f7f5;
      color: #20201e;
      font-family: "Poppins", sans-serif;
    }

    .itraining-alumni-inner {
      width: min(1160px, 100%);
      margin: 0 auto;
    }

    .itraining-alumni-heading {
      display: flex;
      align-items: end;
      justify-content: space-between;
      gap: 28px;
      margin-bottom: 28px;
    }

    .itraining-alumni-kicker {
      display: inline-flex;
      margin-bottom: 9px;
      color: var(--alumni-accent);
      font-size: 12px;
      font-weight: 700;
      letter-spacing: .12em;
      text-transform: uppercase;
    }

    .itraining-alumni-heading h2 {
      margin: 0;
      color: #20201e;
      letter-spacing: -.04em;
      line-height: 1.12;
    }

    .itraining-alumni-heading h2 span { color: var(--alumni-accent); }

    .itraining-alumni-heading p {
      max-width: 370px;
      margin: 0;
      color: #666760;
      font-size: 14px;
      line-height: 1.7;
    }

    .alumni-carousel {
      position: relative;
    }

    .alumni-carousel-controls {
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 14px;
      margin-top: 16px;
    }

    .alumni-carousel-button {
      display: inline-grid;
      width: 42px;
      height: 42px;
      padding: 0;
      place-items: center;
      border: 1px solid #e1e1dc;
      border-radius: 50%;
      background: #fff;
      color: #20201e;
      cursor: pointer;
      transition: border-color .2s ease, background .2s ease, color .2s ease;
    }

    .alumni-carousel-button:hover:not(:disabled) {
      border-color: var(--alumni-accent);
      background: var(--alumni-accent);
      color: #fff;
    }

    .alumni-carousel-button:focus-visible {
      outline: 3px solid rgba(255, 85, 50, .32);
      outline-offset: 3px;
    }

    .alumni-carousel-button:disabled {
      color: #b7b7b1;
      cursor: default;
    }

    .alumni-carousel-track {
      display: grid;
      grid-auto-columns: calc((100% - 60px) / 4);
      grid-auto-flow: column;
      gap: 20px;
      overflow-x: auto;
      padding: 2px 2px 16px;
      scroll-behavior: smooth;
      scroll-snap-type: x mandatory;
      scrollbar-width: none;
      -webkit-overflow-scrolling: touch;
    }

    .alumni-carousel-track::-webkit-scrollbar { display: none; }

    .alumni-card {
      display: flex;
      flex-direction: column;
      align-items: center;
      min-height: 300px;
      padding: 24px 18px 20px;
      border: 1px solid #e9e9e4;
      border-radius: 16px;
      background: #fff;
      box-shadow: 0 8px 26px rgba(30, 30, 25, .045);
      scroll-snap-align: start;
      text-align: center;
      transition: border-color .2s ease, box-shadow .2s ease, transform .2s ease;
    }

    .alumni-card:hover {
      transform: translateY(-3px);
      border-color: #f4b4a5;
      box-shadow: 0 14px 32px rgba(30, 30, 25, .09);
    }

    .alumni-photo {
      width: 104px;
      height: 104px;
      flex: 0 0 104px;
      margin: 0 auto 17px;
      padding: 3px;
      border: 2px solid #ffe2d9;
      border-radius: 50%;
      background: #fff8f5;
    }

    .alumni-photo img {
      display: block;
      width: 100%;
      height: 100%;
      border-radius: 50%;
      object-fit: cover;
      background: #f0f0ec;
    }

    .alumni-card h3 {
      display: flex;
      align-items: center;
      justify-content: center;
      min-height: 46px;
      margin: 0;
      color: #20201e;
      font-size: 15px;
      font-weight: 700;
      line-height: 1.4;
    }

    .alumni-role {
      max-width: 100%;
      margin: 7px 0 0;
      padding: 6px 10px;
      border-radius: 999px;
      background: #fff3ef;
      color: #d84a2c;
      font-size: 12px;
      font-weight: 600;
      line-height: 1.55;
    }

    .alumni-company {
      display: flex;
      align-items: center;
      justify-content: center;
      min-height: 42px;
      margin: auto 0 0;
      padding-top: 10px;
      color: #74756f;
      font-size: 11px;
      line-height: 1.5;
    }

    @media (max-width: 900px) {
      .alumni-carousel-track { grid-auto-columns: calc((100% - 40px) / 3); }
    }

    @media (max-width: 650px) {
      .itraining-alumni { padding-inline: 16px; }
      .itraining-alumni-heading { align-items: start; flex-direction: column; gap: 12px; margin-bottom: 22px; }
      .itraining-alumni-heading p { max-width: 54ch; }
      .alumni-carousel-controls { margin-top: 14px; }
      .alumni-carousel-track { grid-auto-columns: 100%; gap: 14px; }
      .alumni-card { min-height: 286px; padding: 22px 16px 18px; }
      .alumni-photo { width: 98px; height: 98px; flex-basis: 98px; }
    }

    @media (prefers-reduced-motion: reduce) {
      .alumni-carousel-track { scroll-behavior: auto; }
      .alumni-card, .alumni-carousel-button { transition-duration: .01ms !important; }
    }
  
</style>
@endsection

@section('schema')
@verbatim
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "FAQPage",
  "mainEntity": [
    {
      "@type": "Question",
      "name": "Who can join Netcoder’s training programs?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Our training programs are open to fresh graduates, college students, and working professionals who want to start or advance their career in IT, design, and digital domains. We welcome learners from all backgrounds and skill levels."
      }
    },
    {
      "@type": "Question",
      "name": "Do I need prior experience to join?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "No prior experience is required. Our courses are designed for both beginners and advanced learners. We start from the basics and gradually move to advanced concepts, ensuring every student can keep up comfortably."
      }
    },
    {
      "@type": "Question",
      "name": "Will I get a certificate after completing training?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Yes, upon successful completion of the training, students receive an industry-recognized certificate from Netcoder Technology. This certificate validates your skills and boosts your career opportunities."
      }
    },
    {
      "@type": "Question",
      "name": "Does Netcoder offer internships?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Yes, we offer internship opportunities with real-world projects to help students gain practical industry exposure. Internships provide hands-on experience that strengthens your portfolio and makes you job-ready."
      }
    },
    {
      "@type": "Question",
      "name": "Does Netcoder provide workshops or seminars?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "We regularly conduct workshops, seminars, and masterclasses on trending technologies, career guidance, and industry practices. These sessions are led by industry experts to give students insights beyond the classroom."
      }
    }
  ]
}
</script>
@endverbatim
@endsection

@section('content')
@php
  $isScholarshipDone = session('scholarship_completed') || request('scholarship_completed');
@endphp

<div id="scholarshipCelebrationBanner" class="{{ $isScholarshipDone ? '' : 'hidden' }}" style="{{ $isScholarshipDone ? '' : 'display: none;' }} background: linear-gradient(135deg, #065f46 0%, #059669 50%, #10b981 100%); color: #ffffff; padding: 16px 20px; box-shadow: 0 4px 20px -2px rgba(16, 185, 129, 0.35); border-bottom: 2px solid #047857;">
  <div style="max-width: 1200px; margin: 0 auto; display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 14px;">
    <div style="display: flex; align-items: center; gap: 14px;">
      <div style="width: 44px; height: 44px; border-radius: 12px; background: rgba(255, 255, 255, 0.2); display: flex; align-items: center; justify-content: center; font-size: 22px; flex-shrink: 0;">
        🎓
      </div>
      <div>
        <div style="font-size: 15px; font-weight: 800; letter-spacing: -0.01em; color: #ffffff;">
          Scholarship Test Submitted Successfully!
        </div>
        <div style="font-size: 13px; font-weight: 500; color: #ecfdf5; margin-top: 2px;">
          Thank you for taking the scholarship assessment! Your verified merit scholarship coupon has been recorded. Complete your seat reservation below.
        </div>
      </div>
    </div>
    <div style="display: flex; align-items: center; gap: 10px;">
      <a href="#registration" onclick="if(typeof window.scrollToRegistration==='function'){window.scrollToRegistration();}else{document.getElementById('registration')?.scrollIntoView({behavior:'smooth'});}return false;" style="background: #ffffff; color: #047857; padding: 9px 20px; border-radius: 10px; font-weight: 800; font-size: 13px; text-decoration: none; box-shadow: 0 2px 8px rgba(0,0,0,0.1); display: inline-flex; align-items: center; gap: 6px;">
        <span>Claim Scholarship Seat</span>
        <i class="fa-solid fa-arrow-down" style="font-size: 11px;"></i>
      </a>
    </div>
  </div>
</div>

<section id="hero" aria-label="Netcoder career programs">
    <div class="container hero-grid">

      <!-- =====================================
         LEFT COLUMN: HERO CONTENT
    ====================================== -->
      <div class="hero-copy">

        <span class="eyebrow">
          <i class="fa-solid fa-bolt icon-small" aria-hidden="true"></i>
          Industrial Training 2026–27 / B.Tech · BCA · Polytechnic
        </span>

        <!-- Main hero heading -->
        <h1>
          Switch your
          degree to
          <em>Industry Mode.</em>
        </h1>

        <!-- Hero description -->
        <p class="sub">
          28-day, 45-day, 3-month and 6-month industrial training at Netcoder
          Technology, Dharamshala. Build real-world projects, learn in
          mentor-led labs and earn a certificate for your training.
          Choose offline, online or hybrid learning.
        </p>

        <!-- Primary and secondary calls to action -->
        <div class="hero-ctas">

          <a href="#registration" onclick="if(typeof scrollToRegistration==='function'){scrollToRegistration();return false;}" class="btn btn-primary">
            <i class="fa-solid fa-rocket" aria-hidden="true"></i>
            Start Your Journey
            <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
          </a>

          <a href="https://wa.me/917590832055?text=Hi%20Netcoder%2C%20I%20want%20to%20book%20free%20career%20counselling"
            target="_blank" rel="noopener noreferrer" class="btn btn-ghost">
            <i class="fa-brands fa-whatsapp" aria-hidden="true"></i>
            Free Career Counselling
          </a>

        </div>

        <!-- Student avatars and social proof -->
        <div class="avatar-proof">

          <div class="avatar-stack">
            <img src="{{ asset('images/abhishek.png') }}" alt="Netcoder student" loading="lazy">
            <img src="{{ asset('images/aditiya.jpg') }}" alt="Netcoder student" loading="lazy">
            <img src="{{ asset('images/akshay.png') }}" alt="Netcoder student" loading="lazy">
            <img src="{{ asset('images/harshit.jpeg') }}" alt="Netcoder student" loading="lazy">
          </div>

          <div class="ap-text">
            <b>500+ learners trained</b>

            <span>
              <i class="fa-solid fa-star" aria-hidden="true"></i>
              <i class="fa-solid fa-star" aria-hidden="true"></i>
              <i class="fa-solid fa-star" aria-hidden="true"></i>
              <i class="fa-solid fa-star" aria-hidden="true"></i>
              <i class="fa-solid fa-star" aria-hidden="true"></i>
              Practical, mentor-led learning
            </span>
          </div>

        </div>

        <!-- Training statistics and benefits -->
        <div class="trust-row">

          <div class="trust-item">
            <i class="fa-solid fa-user-graduate" aria-hidden="true"></i>
            <span>500+</span>
            Learners trained
          </div>

          <div class="trust-item">
            <i class="fa-solid fa-handshake-angle" aria-hidden="true"></i>
            <span>120+</span>
            Internship placements
          </div>

          <div class="trust-item">
            <i class="fa-solid fa-laptop-file" aria-hidden="true"></i>
            <span>3</span>
            Training modes
          </div>

        </div>

      </div>
      <!-- END HERO COPY -->


      <!-- =====================================
         RIGHT COLUMN: TRAINING MODE SLIDER
    ====================================== -->
      <div class="hero-visual">

        <!-- Browser-style slider container -->
        <div class="browser-mock">

          <!-- Browser top bar and simulated URL -->
          <div class="browser-topbar">

            <span class="dot"></span>
            <span class="dot"></span>
            <span class="dot"></span>

            <div class="browser-url" id="heroPortfolioUrl">
              <i class="fa-solid fa-lock" aria-hidden="true"></i>
              netcoder.in/training/offline
            </div>

          </div>

          <!-- Training mode slides -->
          <div class="hero-slider" aria-live="polite">

            <!-- ---------------------------------
               SLIDE 1: OFFLINE TRAINING
          ---------------------------------- -->
            <article class="hero-slide is-active" data-url="netcoder.in/training/offline">

              <!-- Classroom image -->
              <div class="hero-slide-image">
                <img src="https://images.unsplash.com/photo-1523240795612-9a054b0db644?auto=format&fit=crop&w=1200&q=85"
                  alt="Students collaborating in a classroom environment" loading="eager" fetchpriority="high">
              </div>

              <!-- Offline training information -->
              <div class="hero-slide-content">

                <span class="slide-kicker">
                  <i class="fa-solid fa-location-dot" aria-hidden="true"></i>
                  Dharamshala campus
                </span>

                <h2>Offline Training</h2>

                <p>
                  Learn directly on campus with hands-on classroom and
                  lab sessions, daily mentor guidance, team projects
                  and opportunities to connect with fellow learners.
                </p>

                <!-- Offline training features -->
                <div class="slide-meta">

                  <span>
                    <i class="fa-solid fa-chalkboard-user" aria-hidden="true"></i>
                    Classroom + lab
                  </span>

                  <span>
                    <i class="fa-solid fa-people-group" aria-hidden="true"></i>
                    Team projects
                  </span>

                </div>

              </div>
            </article>


            <!-- ---------------------------------
               SLIDE 2: ONLINE TRAINING
          ---------------------------------- -->
            <article class="hero-slide" data-url="netcoder.in/training/online">

              <!-- Online learning image -->
              <div class="hero-slide-image">
                <img src="https://images.unsplash.com/photo-1516321318423-f06f85e504b3?auto=format&fit=crop&w=1200&q=85"
                  alt="Learner using digital technology for online education" loading="lazy">
              </div>

              <!-- Online training information -->
              <div class="hero-slide-content">

                <span class="slide-kicker">
                  <i class="fa-solid fa-globe" aria-hidden="true"></i>
                  Live from anywhere
                </span>

                <h2>Online Training</h2>

                <p>
                  Learn from home through live instructor-led classes,
                  recorded sessions, dedicated doubt-solving support
                  and practical learning with the same certificate.
                </p>

                <!-- Online training features -->
                <div class="slide-meta">

                  <span>
                    <i class="fa-solid fa-video" aria-hidden="true"></i>
                    Live classes
                  </span>

                  <span>
                    <i class="fa-solid fa-laptop" aria-hidden="true"></i>
                    Learn remotely
                  </span>

                </div>

              </div>
            </article>


            <!-- ---------------------------------
               SLIDE 3: HYBRID TRAINING
          ---------------------------------- -->
            <article class="hero-slide" data-url="netcoder.in/training/hybrid">

              <!-- Collaborative learning image -->
              <div class="hero-slide-image">
                <img src="https://images.unsplash.com/photo-1521737711867-e3b97375f902?auto=format&fit=crop&w=1200&q=85"
                  alt="Team collaborating in a modern workspace" loading="lazy">
              </div>

              <!-- Hybrid training information -->
              <div class="hero-slide-content">

                <span class="slide-kicker">
                  <i class="fa-solid fa-arrows-left-right-to-line" aria-hidden="true"></i>
                  Flexible learning
                </span>

                <h2>Hybrid Training</h2>

                <p>
                  Combine the convenience of online classes with
                  campus lab visits, practical reviews and mentor
                  check-ins. Learn flexibly around your college schedule.
                </p>

                <!-- Hybrid training features -->
                <div class="slide-meta">

                  <span>
                    <i class="fa-solid fa-house-laptop" aria-hidden="true"></i>
                    Flexible schedule
                  </span>

                  <span>
                    <i class="fa-solid fa-user-check" aria-hidden="true"></i>
                    Mentor check-ins
                  </span>

                </div>

              </div>
            </article>

          </div>
          <!-- END HERO SLIDER -->


          <!-- Slider navigation dots -->
          <div class="hero-slider-dots" aria-label="Choose a training mode">

            <button class="hero-dot is-active" type="button" aria-label="Show Offline Training"
              aria-pressed="true"></button>

            <button class="hero-dot" type="button" aria-label="Show Online Training" aria-pressed="false"></button>

            <button class="hero-dot" type="button" aria-label="Show Hybrid Training" aria-pressed="false"></button>

          </div>

        </div>
        <!-- END BROWSER MOCK -->


        <!-- =====================================
           FLOATING BENEFIT CARD 1
      ====================================== -->
        <div class="float-chip chip-offer">

          <div class="ico">
            <i class="fa-solid fa-award" aria-hidden="true"></i>
          </div>

          <div class="txt">
            <b>Online from

            </b>
            <span>₹2,500</span>
          </div>

        </div>


        <!-- =====================================
           FLOATING BENEFIT CARD 2
      ====================================== -->
        <div class="float-chip chip-mentor">

          <div class="ico">
            <i class="fa-solid fa-user-tie" aria-hidden="true"></i>
          </div>

          <div class="txt">
            <b>Certificate + Project

            </b>
            <span>College-ready report</span>
          </div>

        </div>


        <!-- =====================================
           FLOATING BENEFIT CARD 3
      ====================================== -->
        <div class="float-chip chip-progress">

          <div class="ico">
            <i class="fa-solid fa-chart-line" aria-hidden="true"></i>
          </div>

          <div class="txt">
            <b>Career support</b>
            <span>Portfolio to interview prep</span>
          </div>

        </div>

      </div>
      <!-- END HERO VISUAL -->

    </div>
  </section>
  <!-- END CAREER HERO SECTION -->


  <!-- =========================================
     NETCODER MOVING MARQUEE (just below the hero)
  ========================================= -->
  <section class="ncx-marquee-section" aria-hidden="true">
    <div class="ncx-marquee-track">

      <div class="ncx-marquee-content">
        <span class="ncx-marquee-solid">6 Months</span>
        <span class="ncx-marquee-dot"></span>
        <span class="ncx-marquee-outline">Online</span>
        <span class="ncx-marquee-dot"></span>
        <span class="ncx-marquee-solid">Offline</span>
        <span class="ncx-marquee-dot"></span>
        <span class="ncx-marquee-outline">Hybrid</span>
        <span class="ncx-marquee-dot"></span>
        <span class="ncx-marquee-solid">Live Projects</span>
        <span class="ncx-marquee-dot"></span>
        <span class="ncx-marquee-outline">Certificate</span>
        <span class="ncx-marquee-dot"></span>
        <span class="ncx-marquee-solid">Mentor-led Labs</span>
        <span class="ncx-marquee-dot"></span>
      </div>

      <!-- Duplicate group for a seamless loop -->
      <div class="ncx-marquee-content">
        <span class="ncx-marquee-solid">6 Months</span>
        <span class="ncx-marquee-dot"></span>
        <span class="ncx-marquee-outline">Online</span>
        <span class="ncx-marquee-dot"></span>
        <span class="ncx-marquee-solid">Offline</span>
        <span class="ncx-marquee-dot"></span>
        <span class="ncx-marquee-outline">Hybrid</span>
        <span class="ncx-marquee-dot"></span>
        <span class="ncx-marquee-solid">Live Projects</span>
        <span class="ncx-marquee-dot"></span>
        <span class="ncx-marquee-outline">Certificate</span>
        <span class="ncx-marquee-dot"></span>
        <span class="ncx-marquee-solid">Mentor-led Labs</span>
        <span class="ncx-marquee-dot"></span>
      </div>

    </div>
  </section>
  <!-- END NETCODER MOVING MARQUEE -->


  <!-- =========================================
     "WHAT YOU WALK AWAY WITH" — PROOF SECTION
     Netcoder theme · CSS-only tabs · real imagery
  ========================================= -->
  <section class="ncx-proof" aria-labelledby="ncxProofTitle">
    <!-- Hidden radios drive the CSS-only tabs (must stay siblings of .ncx-proof-inner) -->
    <input class="ncx-proof-input" type="radio" name="ncxOutcome" id="oc1" checked>
    <input class="ncx-proof-input" type="radio" name="ncxOutcome" id="oc2">
    <input class="ncx-proof-input" type="radio" name="ncxOutcome" id="oc3">
    <input class="ncx-proof-input" type="radio" name="ncxOutcome" id="oc4">
    <input class="ncx-proof-input" type="radio" name="ncxOutcome" id="oc5">

    <div class="ncx-proof-inner">

      <header class="ncx-proof-head">
        <h2 id="ncxProofTitle">You don't leave with a <span class="ncx-strike">certificate</span>.<br>
          You leave with <em>proof.</em>
        </h2>
        <p class="ncx-proof-dek">
          Five things recruiters actually check. Our industrial training is built backwards
          from them — <strong>real briefs, real reviews, real commits</strong> — and the
          certificate is the last item on the list, not the first.
        </p>
      </header>

      <div class="ncx-proof-board">

        <!-- TAB LIST -->
        <ul class="ncx-proof-tabs" role="tablist" aria-label="What you walk away with">
          <li>
            <label class="ncx-proof-tab" for="oc1" id="ncxTab1" role="tab" aria-controls="ncxPanel1" aria-selected="true">
              <span class="ncx-proof-num">01</span>
              <span class="ncx-proof-stack">
                <span class="ncx-proof-txt">Live projects, built in teams</span>
                <span class="ncx-proof-hint">Sprints, stand-ups and code reviews on real client briefs.</span>
              </span>
           <i class="fa-solid fa-arrow-right ncx-proof-arrow" aria-hidden="true"></i>
            </label>
          </li>
          <li>
            <label class="ncx-proof-tab" for="oc2" id="ncxTab2" role="tab" aria-controls="ncxPanel2" aria-selected="false">
              <span class="ncx-proof-num">02</span>
              <span class="ncx-proof-stack">
                <span class="ncx-proof-txt">1:1 industry mentors</span>
                <span class="ncx-proof-hint">Working engineers who read your code line by line.</span>
              </span>
           <i class="fa-solid fa-arrow-right ncx-proof-arrow" aria-hidden="true"></i>
            </label>
          </li>
          <li>
            <label class="ncx-proof-tab" for="oc3" id="ncxTab3" role="tab" aria-controls="ncxPanel3" aria-selected="false">
              <span class="ncx-proof-num">03</span>
              <span class="ncx-proof-stack">
                <span class="ncx-proof-txt">A GitHub you can send</span>
                <span class="ncx-proof-hint">Every project pushed, documented and pinned to your profile.</span>
              </span>
             <i class="fa-solid fa-arrow-right ncx-proof-arrow" aria-hidden="true"></i>
            </label>
          </li>
          <li>
            <label class="ncx-proof-tab" for="oc4" id="ncxTab4" role="tab" aria-controls="ncxPanel4" aria-selected="false">
              <span class="ncx-proof-num">04</span>
              <span class="ncx-proof-stack">
                <span class="ncx-proof-txt">College-ready report</span>
                <span class="ncx-proof-hint">Format, abstract and presentation support for submission.</span>
              </span>
              <i class="fa-solid fa-arrow-right ncx-proof-arrow" aria-hidden="true"></i>
            </label>
          </li>
          <li>
            <label class="ncx-proof-tab" for="oc5" id="ncxTab5" role="tab" aria-controls="ncxPanel5" aria-selected="false">
              <span class="ncx-proof-num">05</span>
              <span class="ncx-proof-stack">
                <span class="ncx-proof-txt">Resume &amp; interview prep</span>
                <span class="ncx-proof-hint">Mock rounds, resume teardown, referral window.</span>
              </span>
              <i class="fa-solid fa-arrow-right ncx-proof-arrow" aria-hidden="true"></i>
            </label>
          </li>
        </ul>

        <!-- STAGE -->
        <div class="ncx-proof-stage">

          <!-- 01 · Live projects -->
          <figure class="ncx-proof-pane ncx-proof-pane--1" id="ncxPanel1" role="tabpanel" aria-labelledby="ncxTab1">
            <div class="ncx-proof-pane-head">
              <span class="ncx-proof-kicker">Week 3 · Sprint board</span>
              <span class="ncx-proof-chip ncx-proof-chip--on">Team of 4</span>
            </div>
            <h3>You ship in a team, not a tutorial.</h3>
            <p class="ncx-proof-body">Daily stand-ups, a shared board and a mentor playing the client.
              When the brief changes mid-sprint — it always does — you learn to handle it the way a
              real team does.</p>
            <div class="ncx-proof-art">
              <img src="https://images.unsplash.com/photo-1522071820081-009f0129c71c?auto=format&fit=crop&w=1000&q=80"
                alt="Team of trainees collaborating on a live project sprint" loading="lazy">
              <span class="ncx-proof-art-tag">Sprint board · 4 contributors</span>
            </div>
          </figure>

          <!-- 02 · 1:1 mentors -->
          <figure class="ncx-proof-pane ncx-proof-pane--2" id="ncxPanel2" role="tabpanel" aria-labelledby="ncxTab2" aria-hidden="true">
            <div class="ncx-proof-pane-head">
              <span class="ncx-proof-kicker">Pull request #42 · review</span>
              <span class="ncx-proof-chip">1:1 mentor</span>
            </div>
            <h3>Someone senior reads your code.</h3>
            <p class="ncx-proof-body">Not a bot, not a generic comment. A working engineer flags the
              leak, the naming and the missing loading state — the exact things an interview panel would.</p>
            <div class="ncx-proof-art">
              <img src="https://images.unsplash.com/photo-1523240795612-9a054b0db644?auto=format&fit=crop&w=1000&q=80"
                alt="Mentor reviewing a student's project in the training lab" loading="lazy">
              <span class="ncx-proof-art-tag">PR #42 · mentor review</span>
            </div>
          </figure>

          <!-- 03 · GitHub (dark) -->
          <figure class="ncx-proof-pane ncx-proof-pane--3 ncx-proof-pane--dark" id="ncxPanel3" role="tabpanel" aria-labelledby="ncxTab3" aria-hidden="true">
            <div class="ncx-proof-pane-head">
              <span class="ncx-proof-kicker">yourname / inventory-dashboard</span>
              <span class="ncx-proof-chip ncx-proof-chip--on">Public</span>
            </div>
            <h3>A profile that looks employed.</h3>
            <p class="ncx-proof-body">Three to four shipped repos, real commit history and written
              READMEs. Recruiters open this tab before they read your resume — so it has to say something.</p>
            <div class="ncx-proof-art">
              <img src="https://images.unsplash.com/photo-1555066931-4365d14bab8c?auto=format&fit=crop&w=1000&q=80"
                alt="Screen showing project source code" loading="lazy">
              <span class="ncx-proof-art-tag">Public repo · 128 commits</span>
            </div>
          </figure>

          <!-- 04 · College report -->
          <figure class="ncx-proof-pane ncx-proof-pane--4" id="ncxPanel4" role="tabpanel" aria-labelledby="ncxTab4" aria-hidden="true">
            <div class="ncx-proof-pane-head">
              <span class="ncx-proof-kicker">Industrial training file</span>
              <span class="ncx-proof-chip">For submission</span>
            </div>
            <h3>The paperwork your college demands.</h3>
            <p class="ncx-proof-body">Abstract, system design, snapshots and results — laid out in your
              university's format, plus a deck for the review day.</p>
            <div class="ncx-proof-art">
              <img src="https://images.unsplash.com/photo-1516321318423-f06f85e504b3?auto=format&fit=crop&w=1000&q=80"
                alt="Student preparing the industrial training project report" loading="lazy">
              <span class="ncx-proof-art-tag">Approved file · college-ready</span>
            </div>
          </figure>

          <!-- 05 · Career prep -->
          <figure class="ncx-proof-pane ncx-proof-pane--5" id="ncxPanel5" role="tabpanel" aria-labelledby="ncxTab5" aria-hidden="true">
            <div class="ncx-proof-pane-head">
              <span class="ncx-proof-kicker">Career desk · final week</span>
              <span class="ncx-proof-chip ncx-proof-chip--on">Referrals</span>
            </div>
            <h3>Then we put you in the room.</h3>
            <p class="ncx-proof-body">Resume teardown, two mock interviews recorded and reviewed, and your
              profile sent to hiring partners from earlier batches.</p>
            <div class="ncx-proof-art">
              <img src="https://images.unsplash.com/photo-1521737711867-e3b97375f902?auto=format&fit=crop&w=1000&q=80"
                alt="Interview preparation session with the career desk" loading="lazy">
              <span class="ncx-proof-art-tag">Offer letter · rolling 2026</span>
            </div>
          </figure>

        </div>
      </div>
      

      <!-- FOOT SLABS -->
      <div class="ncx-proof-slabs">
        <div class="ncx-proof-slab ncx-proof-slab--a">
          <div>
            <h4>And yes — the certificate arrives too.</h4>
            <p>Issued by Netcoder Technology on completion of your training and project, with a
              verifiable certificate ID, so no one has to take your word for it.</p>
          </div>
        </div>
        <div class="ncx-proof-slab ncx-proof-slab--b">
          <div class="ncx-proof-kv">
            <div><b>8–12</b><span>weeks, part-time<br>around college</span></div>
            <div><b>3+</b><span>shipped repos<br>by the end</span></div>
          </div>
          <a href="#registration" onclick="if(typeof window.scrollToRegistration==='function'){window.scrollToRegistration();}else{document.getElementById('registration')?.scrollIntoView({behavior:'smooth'});}return false;">Pre-Register Now <span aria-hidden="true">↓</span></a>
        </div>
      </div>

    </div>
  </section>
  <!-- END PROOF SECTION -->


  <!-- 4 streams -->
    <section class="nc-services-section">
        <div class="container">
            <div class="nc-services-heading">
                <h2><span>Built for the three streams <br> that need it most.</h2>
                <p>Every B.Tech, BCA and Polytechnic programme asks for industrial training. Most students end up with a certificate and no skills. We flip that: you leave with a project you can demo, explain and put on your resume.</p>
            </div>

         
<div class="nc-services-grid">

    <!-- Card 1: B.Tech Students -->
    <a href="{{ url('/services') }}" class="nc-service-card">
        <div class="nc-service-icon">
            <i class="fa-solid fa-graduation-cap" aria-hidden="true"></i>
        </div>

        <h4>01 — B.Tech</h4>

        <p>
            <strong>CSE · IT · ECE · EE · ME · Civil</strong><br>
            Mandatory 4–6 week or semester-long industrial training
            with a project report your university accepts.
        </p>

    </a>


    <!-- Card 2: BCA / MCA Students -->
    <a href="{{ url('/services') }}" class="nc-service-card">
        <div class="nc-service-icon">
            <i class="fa-solid fa-laptop-code" aria-hidden="true"></i>
        </div>

        <h4>02 — BCA / MCA</h4>

        <p>
            <strong>Computer Applications</strong><br>
            Build real-world applications and interactive dashboards
            instead of practical-file programs. Graduate with a
            portfolio that showcases your skills.
        </p>

    </a>


    <!-- Card 3: Polytechnic Students -->
    <a href="{{ url('/services') }}" class="nc-service-card">
        <div class="nc-service-icon">
            <i class="fa-solid fa-screwdriver-wrench" aria-hidden="true"></i>
        </div>

        <h4>03 — Polytechnic</h4>

        <p>
            <strong>Diploma · All branches</strong><br>
            Gain hands-on industrial exposure through practical
            training, from programming and web development to
            AutoCAD design and technical projects.
        </p>

    </a>


    <!-- Card 4: Freshers and Job Seekers -->
    <a href="{{ url('/services') }}" class="nc-service-card">
        <div class="nc-service-icon">
            <i class="fa-solid fa-briefcase" aria-hidden="true"></i>
        </div>

        <h4>04 — Freshers</h4>

        <p>
            <strong>Graduates &amp; job seekers</strong><br>
            Bridge the gap between your degree and your first job
            with live project experience, practical skills and
            portfolio-ready work.
        </p>

    </a>

</div>

    </section>

    

    
  <main class="section" id="training-tracks">
    <div class="container">
      <div class="eyebrow">Training tracks</div>
      <div class="intro">
        <h2>13 practical tracks.<br><span>One real project each.</span></h2>
        <p class="intro-copy">Explore practical learning paths, learn industry-relevant tools, and build a project that helps you take the next step in your career.</p>
      </div>

      <div class="controls">
        <div class="filters duration-filters" id="durationTabs" role="group" aria-label="Choose a training duration">
          <button class="filter active" type="button" data-duration="28" aria-pressed="true">4 Weeks</button>
          <button class="filter" type="button" data-duration="45" aria-pressed="false">6 Weeks</button>
          <button class="filter" type="button" data-duration="90" aria-pressed="false">3 Months</button>
        </div>
        <label class="search">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><circle cx="11" cy="11" r="7"></circle><path d="m16 16 4 4"></path></svg>
          <input id="searchInput" type="search" placeholder="Search tracks or tech..." aria-label="Search tracks or technologies">
        </label>
      </div>

      <div class="result-line"><span class="duration-summary" id="durationSummary">Focused training with a hands-on project</span><span><strong id="resultCount">11</strong> courses</span></div>
      <div class="grid" id="tracksGrid"></div>
      <div class="empty" id="emptyState">No tracks found. Try another keyword or category.</div>

      <div class="cta">
        <div><h3>Not sure where to start?</h3><p>Find a learning path that matches your interests and goals.</p></div>
        <a href="#registration" onclick="if(typeof window.scrollToRegistration==='function'){window.scrollToRegistration();}else{document.getElementById('registration')?.scrollIntoView({behavior:'smooth'});}return false;">Talk to our team / Pre-Register <span aria-hidden="true">↓</span></a>
      </div>
    </div>
  </main>

  <div class="modal" id="trackModal" role="dialog" aria-modal="true" aria-labelledby="modalTitle">
    <div class="modal-box modal-box-wide">
      <div class="modal-head">
        <div>
          <div class="modal-label" id="modalId">TRACK 01</div>
          <h2 id="modalTitle">Web Design &amp; UI Development</h2>
          <div class="modal-category" id="modalCategory">6 Weeks &bull; Design &amp; Frontend</div>
        </div>
        <button class="close" id="closeModal" aria-label="Close details">&times;</button>
      </div>

      <!-- 2-Column Responsive Layout -->
      <div class="modal-split-grid">

        <!-- Column 1: Course Roadmap & Syllabus Preview -->
        <div class="modal-col-left">
          <div class="modal-block" style="margin-top: 0;">
            <h3>Program overview</h3>
            <div class="course-overview" id="modalOverview"></div>
          </div>
          <div class="modal-block">
            <h3>Course roadmap</h3>
            <ul class="modal-roadmap" id="modalRoadmap"></ul>
          </div>
          <div class="modal-block">
            <h3>Technologies &amp; tools</h3>
            <div class="chips" id="modalTech"></div>
          </div>
          <div class="modal-block">
            <h3>Eligible academic streams</h3>
            <div class="eligibility" id="modalEligibility"></div>
          </div>
          <div class="modal-block">
            <h3>Real-world project</h3>
            <div class="project" id="modalProject"></div>
          </div>
        </div>

   
      </div>

      <div class="modal-actions" style="margin-top: 18px;">
        <button id="closeModalBtn" type="button">Back to tracks</button>
        <a id="enrollLink" href="#registration" onclick="if(typeof closeModal==='function') closeModal(); if(typeof window.scrollToRegistration==='function'){window.scrollToRegistration();}else{document.getElementById('registration')?.scrollIntoView({behavior:'smooth'});}return false;">Pre-Register for this Track ↓</a>
      </div>
    </div>
  </div>

  <section class="tm-fees" id="training-modes">
    <div class="tm-fees-wrap">

      <div class="tm-fees-head">
        <div>
          <div class="tm-fees-eyebrow">Fee structure</div>
          <h2 class="tm-fees-title">Transparent fees. <span>No surprises.</span></h2>
        </div>
        <div class="tm-fees-head-right">
          <p class="tm-fees-sub">Choose a duration and compare classroom, live online, and hybrid training options.</p>
          <div class="tm-fees-durations" id="tmDurationTabs" role="group" aria-label="Choose training duration">
            <button class="tm-duration" type="button" data-duration="28" aria-pressed="false">4 weeks</button>
            <button class="tm-duration" type="button" data-duration="45" aria-pressed="false">6 weeks</button>
            <button class="tm-duration" type="button" data-duration="90" aria-pressed="false">3 months</button>
            <button class="tm-duration is-active" type="button" data-duration="180" aria-pressed="true">6 months</button>
          </div>
        </div>
      </div>

      <div class="tm-fees-grid">

        <article class="tm-fee-card tm-fee-card--featured" data-tm-card="offline">
          <span class="tm-fee-badge">On campus</span>
          <div class="tm-fee-mode" data-tm-mode>Offline · 6 months</div>
          <p class="tm-fee-price" data-tm-price>&#8377;21,500</p>
          <p class="tm-fee-note" data-tm-note>Classroom + lab at our Dharamshala campus.</p>
          <a class="color-btn tm-fee-cta" data-tm-cta href="#registration" onclick="if(typeof selectPlan==='function'){selectPlan('6 months', '₹21,500', 'offline');return false;}">Book this seat <span aria-hidden="true">&#8594;</span></a>
        </article>

        <article class="tm-fee-card" data-tm-card="online">
          <span class="tm-fee-badge">Live online</span>
          <div class="tm-fee-mode" data-tm-mode>Online · 6 months</div>
          <p class="tm-fee-price" data-tm-price>&#8377;16,500</p>
          <p class="tm-fee-note" data-tm-note>Live classes · <span class="tm-fee-save">save &#8377;5,000</span> vs offline.</p>
          <a class="color-btn tm-fee-cta" data-tm-cta href="#registration" onclick="if(typeof selectPlan==='function'){selectPlan('6 months', '₹16,500', 'online');return false;}">Book this seat <span aria-hidden="true">&#8594;</span></a>
        </article>

        <article class="tm-fee-card" data-tm-card="hybrid">
          <span class="tm-fee-badge">Flexible</span>
          <div class="tm-fee-mode" data-tm-mode>Hybrid · 6 months</div>
          <p class="tm-fee-price tm-fee-price--ask" data-tm-price>Ask a counsellor</p>
          <p class="tm-fee-note" data-tm-note>Get the fee on WhatsApp in 2 minutes.</p>
          <a class="color-btn tm-fee-cta" href="https://wa.me/917590832055?text=Hi%20Netcoder%2C%20I%20want%20the%20hybrid%20training%20fee" target="_blank" rel="noopener noreferrer"><i class="fa-brands fa-whatsapp" aria-hidden="true"></i> Book this seat</a>
        </article>

      </div>

      <div class="tm-fees-table-card">
        <h3 class="tm-fees-table-title">All fees at a glance</h3>
        <div class="tm-fees-table-scroll">
          <table class="tm-fees-table">
            <thead>
              <tr><th scope="col">Duration</th><th scope="col">Offline</th><th scope="col">Online</th><th scope="col">Hybrid</th></tr>
            </thead>
            <tbody>
              <tr data-tm-row="28"><td>4 weeks</td><td>&#8377;2,500</td><td>&#8377;1,500</td><td class="tm-ask">Ask counsellor</td></tr>
              <tr data-tm-row="45"><td>6 weeks</td><td>&#8377;4,500</td><td>&#8377;5,500</td><td class="tm-ask">Ask counsellor</td></tr>
              <tr data-tm-row="90"><td>3 months</td><td>&#8377;13,500</td><td>&#8377;10,500</td><td class="tm-ask">Ask counsellor</td></tr>
              <tr data-tm-row="180" class="is-active"><td>6 months</td><td>&#8377;21,500</td><td>&#8377;16,500</td><td class="tm-ask">Ask counsellor</td></tr>
            </tbody>
          </table>
        </div>
        <p class="tm-fees-foot">Hybrid fee depends on the modules you pick — talk to our team for an exact quote. Online classes include the same certificate and project review.</p>
      </div>

    </div>
  </section>

  <!-- ================= PRE-REGISTRATION & PAYMENT FORM ================= -->
  <section id="registration" class="it-reg-section" style="padding: 70px 20px; background: #f8fafc; font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;">
    <div style="max-width: 720px; margin: 0 auto;">
      <div style="text-align: center; margin-bottom: 28px;">
        <h2 style="font-size: clamp(26px, 4vw, 36px); font-weight: 800; color: #1e293b; margin: 0 0 10px 0; letter-spacing: -0.02em;">
          Pre-Register Now &amp; <span style="background: linear-gradient(135deg, #ff5532, #ea580c); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">Save 10%</span>
        </h2>
        <p style="font-size: 15px; color: #64748b; margin: 0; font-weight: 500;">
          Join hundreds of students who have transformed their careers with Netcoder Technology.
        </p>
      </div>

      <div style="background: #ffffff; border-radius: 20px; box-shadow: 0 20px 45px rgba(15, 23, 42, 0.08); border: 1.5px solid rgba(251, 132, 84, 0.2); padding: clamp(22px, 4vw, 36px);">
        <div style="text-align: center; margin-bottom: 22px;">
          <span style="display: inline-flex; align-items: center; gap: 6px; background: #ecfdf5; color: #065f46; border: 1px solid #a7f3d0; padding: 6px 16px; border-radius: 999px; font-size: 12.5px; font-weight: 600;">
            Official Batch Pre-Registration &bull; Offline Campus &amp; Live Interactive Online
          </span>
        </div>

        <form id="pageRegistrationForm" class="it-reg-form" style="display: flex; flex-direction: column; gap: 18px;">
          <input type="hidden" name="_token" value="{{ csrf_token() }}">
          <input type="hidden" name="training_mode" id="regModeInput" value="offline">

          <!-- Select Training Mode -->
          <div>
            <label style="display: block; font-size: 13.5px; font-weight: 600; color: #374151; margin-bottom: 8px;">
              Select Training Mode <span style="color: #ea580c;">*</span>
            </label>
            <div class="reg-mode-selector">
              <div class="reg-mode-card is-active" id="regModeCardOffline" onclick="setRegMode('offline')">
                <span class="reg-mode-title">Offline (Dharamshala Campus)</span>
               </div>
              <div class="reg-mode-card" id="regModeCardOnline" onclick="setRegMode('online')">
                <span class="reg-mode-title">Live Interactive Online</span>
               </div>
            </div>
          </div>

          <!-- Row 1: Full Name & WhatsApp Number -->
          <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 18px;">
            <div>
              <label for="regFullName" style="display: block; font-size: 13.5px; font-weight: 500; color: #374151; margin-bottom: 6px;">
                Full Name <span style="color: #ea580c;">*</span>
              </label>
              <input type="text" id="regFullName" name="name" required class="reg-form-input" placeholder="Enter your full name">
            </div>
            <div>
              <label for="regPhone" style="display: block; font-size: 13.5px; font-weight: 500; color: #374151; margin-bottom: 6px;">
                WhatsApp Number <span style="color: #ea580c;">*</span>
              </label>
              <input type="tel" id="regPhone" name="phone" required class="reg-form-input" placeholder="+91 98167 32055" pattern="[0-9+\s\-]{10,15}">
            </div>
          </div>

          <!-- Row 2: Email Address -->
          <div>
            <label for="regEmail" style="display: block; font-size: 13.5px; font-weight: 500; color: #374151; margin-bottom: 6px;">
              Email Address <span style="color: #ea580c;">*</span>
            </label>
            <input type="email" id="regEmail" name="email" required class="reg-form-input" placeholder="your.email@example.com">
          </div>

          <!-- Row 3: College/Institute & Academic Course -->
          <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 18px;">
            <div>
              <label for="regCollege" style="display: block; font-size: 13.5px; font-weight: 500; color: #374151; margin-bottom: 6px;">
                College/Institute <span style="color: #ea580c;">*</span>
              </label>
              <input type="text" id="regCollege" name="college" required class="reg-form-input" placeholder="Your college name">
            </div>
            <div>
              <label for="regAcademicCourse" style="display: block; font-size: 13.5px; font-weight: 500; color: #374151; margin-bottom: 6px;">
                Course <span style="color: #ea580c;">*</span>
              </label>
              <select id="regAcademicCourse" name="course" required class="reg-form-input" style="cursor: pointer;">
                <option value="">Select your course</option>
                <option value="polytechnic-cse">Polytechnic - CSE</option>
                <option value="polytechnic-electronics">Polytechnic - Electronics</option>
                <option value="polytechnic-civil">Polytechnic - Civil</option>
                <option value="polytechnic-mechanical">Polytechnic - Mechanical</option>
                <option value="polytechnic-architectural">Polytechnic - Architectural</option>
                <option value="polytechnic-mechatronics">Polytechnic - Mechatronics</option>
                <option value="bca">BCA</option>
                <option value="mca">MCA</option>
                <option value="btech">B.Tech</option>
                <option value="other">Other</option>
              </select>
            </div>
          </div>

          <!-- Row 4: Preferred Course & Training Duration -->
          <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 18px;">
            <div>
              <label for="regPreferredCourse" style="display: block; font-size: 13.5px; font-weight: 500; color: #374151; margin-bottom: 6px;">
                Preferred Course <span style="color: #ea580c;">*</span>
              </label>
              <select id="regPreferredCourse" name="preferred_course" required class="reg-form-input" style="cursor: pointer;">
                <option value="">Select training course</option>
                <option value="web-development" selected>Web Development</option>
                <option value="ethical-hacking">Ethical Hacking</option>
                <option value="python-ai">Python with AI</option>
                <option value="web-design">Web Design</option>
                <option value="ui-ux">UI/UX Design</option>
                <option value="iot">IoT Development</option>
                <option value="data-analytics">Data Analytics</option>
                <option value="graphic-design">Graphic Design</option>
                <option value="digital-marketing">Digital Marketing</option>
                <option value="autocad">AutoCAD</option>
                <option value="embedded-systems">Embedded Systems</option>
              </select>
            </div>
            <div>
              <label for="regDurationSelect" style="display: block; font-size: 13.5px; font-weight: 500; color: #374151; margin-bottom: 6px;">
                Training Duration <span style="font-size: 11.5px; font-weight: 500; color: #64748b;">(Select to view fees &amp; book seat)</span> <span style="color: #ea580c;">*</span>
              </label>
              <select id="regDurationSelect" name="duration" class="reg-form-input" style="cursor: pointer;" onchange="updateRegPaymentSummary()" oninput="updateRegPaymentSummary()">
                <option value="" selected>-- Select Training Duration (Optional) --</option>
                <option value="4-weeks" data-price="2500">4 Weeks - ₹2,500</option>
                <option value="6-weeks" data-price="4500">6 Weeks - ₹4,500</option>
                <option value="3-months" data-price="13500">3 Months - ₹13,500</option>
                <option value="6-months" data-price="21500">6 Months - ₹21,500</option>
              </select>
            </div>
            <div>
              <label for="regStudentCount" style="display: block; font-size: 13.5px; font-weight: 500; color: #374151; margin-bottom: 6px;">
                Number of Students <span style="color: #ea580c;">*</span>
              </label>
              <input type="number" id="regStudentCount" name="student_count" class="reg-form-input" value="1" min="1" max="50" step="1" inputmode="numeric" required oninput="updateRegPaymentSummary()" aria-describedby="regStudentCountHint">
              <small id="regStudentCountHint" style="display: block; margin-top: 5px; color: #64748b; font-size: 11.5px;">Choose 1–50 students; payable totals update automatically.</small>
            </div>
          </div>

          <!-- Helper Prompt when Duration is not selected -->
          <!-- <div id="regDurationPrompt" class="reg-duration-prompt" style="padding: 14px 18px; background: #fffaf5; border: 1.5px dashed #fed7aa; border-radius: 14px; display: flex; align-items: center; gap: 12px; color: #9a3412; font-size: 13.5px; margin-top: 4px;">
            <span style="font-size: 20px; line-height: 1;">⚡</span>
            <div>
              <div style="font-weight: 600; color: #7c2d12;">Pre-Register Free or Choose Duration for Live Fees</div>
             </div>
          </div> -->

          <!-- Payment Options Box (dynamically displayed when duration is selected) -->
          <div id="regPaymentSection" class="reg-payment-section" style="display: none;">
            <h4 class="reg-payment-title">
              <span>Payment Options</span>
            </h4>

            <div style="display: flex; flex-direction: column; gap: 14px;">
              <!-- Payment Type Selection -->
              <div>
                <label style="display: block; font-size: 13.5px; font-weight: 500; color: #374151; margin-bottom: 10px;">
                  Choose Payment Type <span style="color: #ea580c;">*</span>
                </label>
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 14px;">
                  <!-- Option 1: Registration Fee -->
                  <div class="reg-type-card is-active-reg" id="regCardOptionReg" onclick="setRegPaymentType('registration')">
                    <input type="radio" name="payment_type" id="payTypeReg" value="registration" checked style="position: absolute; opacity: 0; pointer-events: none;">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 4px;">
                      <span class="reg-type-title">Registration Fee</span>
                      <span class="reg-type-price-reg" id="regCardPriceReg">₹500</span>
                    </div>
                    <p class="reg-type-sub">Pay registration fee now to lock your seat, remaining on joining</p>
                    <div class="reg-type-tag">Recommended for pre-registration</div>
                  </div>

                  <!-- Option 2: Full Payment -->
                  <div class="reg-type-card" id="regCardOptionFull" onclick="setRegPaymentType('full')">
                    <input type="radio" name="payment_type" id="payTypeFull" value="full" style="position: absolute; opacity: 0; pointer-events: none;">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 4px;">
                      <span class="reg-type-title">Full Payment</span>
                      <span class="reg-type-price-full" id="regFullFeeDisplay">₹4,050</span>
                    </div>
                    <p class="reg-type-sub">Pay complete course fee now</p>
                    <div class="reg-type-tag" id="regDiscountTag">Get 10% instant discount</div>
                  </div>
                </div>
              </div>

              <!-- Payment Summary Box -->
              <div class="reg-summary-box">
                <div class="reg-summary-row">
                  <span>Selected Mode:</span>
                  <span class="reg-summary-val" id="regSummaryMode">Offline Dharamshala</span>
                </div>
                <div class="reg-summary-row">
                  <span>Number of Students:</span>
                  <span class="reg-summary-val" id="regSummaryStudentCount">1</span>
                </div>
                <div class="reg-summary-row">
                  <span>Course Fee:</span>
                  <span class="reg-summary-val" id="regSummaryCourseFee">₹4,500</span>
                </div>
                <div class="reg-summary-row" style="color: #16a34a;">
                  <span>Discount (10%):</span>
                  <span class="reg-summary-val" id="regSummaryDiscount" style="color: #16a34a;">- ₹450</span>
                </div>
                <div class="reg-summary-row">
                  <span>Amount to Pay:</span>
                  <span class="reg-summary-val" id="regSummaryPayAmount">₹500</span>
                </div>
                <div class="reg-summary-total-row">
                  <span class="reg-summary-total-label">Total Payable:</span>
                  <span class="reg-summary-total-price" id="regSummaryTotalPayable">₹500</span>
                </div>
              </div>

              <!-- Payment Gateway / Method Selection -->
              <div>
                <label style="display: block; font-size: 13.5px; font-weight: 500; color: #374151; margin-bottom: 8px;">
                  Select Payment Method <span style="color: #ea580c;">*</span>
                </label>
                <div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 10px;">
                  <div class="reg-method-card is-active" id="regMethodUPI" onclick="setRegPaymentMethod('upi')">
                    <input type="radio" name="payment_method" value="upi" checked style="position: absolute; opacity: 0; pointer-events: none;">
                    <div class="reg-method-label">UPI</div>
                  </div>
                  <div class="reg-method-card" id="regMethodCard" onclick="setRegPaymentMethod('card')">
                    <input type="radio" name="payment_method" value="card" style="position: absolute; opacity: 0; pointer-events: none;">
                    <div class="reg-method-label">Card</div>
                  </div>
                  <div class="reg-method-card" id="regMethodNetBanking" onclick="setRegPaymentMethod('netbanking')">
                    <input type="radio" name="payment_method" value="netbanking" style="position: absolute; opacity: 0; pointer-events: none;">
                    <div class="reg-method-label">Net Banking</div>
                  </div>
                  <div class="reg-method-card" id="regMethodWallet" onclick="setRegPaymentMethod('wallet')">
                    <input type="radio" name="payment_method" value="wallet" style="position: absolute; opacity: 0; pointer-events: none;">
                    <div class="reg-method-label">Wallet</div>
                  </div>
                </div>
              </div>

              <!-- Security Badge -->
              <div style="display: flex; justify-content: center; align-items: center; gap: 8px; font-size: 12px; color: #64748b; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; padding: 9px; margin-top: 4px;">
                <span>Secure Payment Gateway &bull; SSL Encrypted &bull; Official GST Invoice</span>
              </div>
            </div>
          </div>

          <!-- Message (Optional) -->
          <div>
            <label for="regMessage" style="display: block; font-size: 13.5px; font-weight: 500; color: #374151; margin-bottom: 6px;">
              Message (Optional)
            </label>
            <textarea id="regMessage" name="message" class="reg-form-input" style="height: 84px; resize: vertical;" placeholder="Any specific questions or batch preference..."></textarea>
          </div>

          <!-- WhatsApp & Email updates consent -->
          <div style="display: flex; align-items: flex-start; gap: 10px; font-size: 13px; color: #4b5563;">
            <input type="checkbox" id="regAgreeUpdates" required checked style="margin-top: 3px; accent-color: #ea580c; width: 16px; height: 16px; cursor: pointer;">
            <label for="regAgreeUpdates" style="cursor: pointer; line-height: 1.45; font-weight: 400;">
              I agree to receive updates about the training program via WhatsApp and email
            </label>
          </div>

          <!-- Submit Button -->
          <button type="submit" id="regSubmitBtn" class="reg-submit-btn">
            <span id="regSubmitBtnText">Submit Pre-Registration</span>
          </button>

          <!-- Success / Status Alert Box -->
          <div id="regSuccessAlert" style="display: none; background: #f0fdf4; border: 1.5px solid #86efac; border-radius: 14px; padding: 16px; color: #166534; font-size: 13.5px; line-height: 1.5;">
            <div style="display: flex; gap: 12px; align-items: flex-start;">
              <div id="regSuccessContent">
                <div style="font-weight: 700; font-size: 15px; margin-bottom: 4px;">Registration Successful!</div>
                <div>Your training seat enquiry has been confirmed.</div>
              </div>
            </div>
          </div>

          <div style="text-align: center; font-size: 12px; color: #9ca3af; display: flex; align-items: center; justify-content: center; gap: 6px; margin-top: -6px;">
            <span>100% secure registration. We respect your privacy.</span>
          </div>
        </form>
      </div>
    </div>
  </section>

<!-- Training Roadmap -->
<section class="timeline container">

    <h1 class="mb-5">
        <span>Training Roadmap</span>
    </h1>

    <div class="timeline-line">
        <div class="timeline-progress"></div>
    </div>

    <!-- ITEM 1 -->
    <div class="timeline-item">
        <div class="circle">1</div>
        <div class="timeline-card">
            <h3>Pick <span>Your Track</span></h3>
            <p>
                Book a free counselling call to find the right training
                track based on your academic branch, interests, and career goals.
            </p>
        </div>
    </div>

    <!-- ITEM 2 -->
    <div class="timeline-item">
        <div class="circle">2</div>
        <div class="timeline-card">
            <h3>Foundation <span>Sprint</span></h3>
            <p>
                Build a strong foundation with core tools and concepts
                through structured, mentor-led training sessions.
            </p>
        </div>
    </div>

    <!-- ITEM 3 -->
    <div class="timeline-item">
        <div class="circle">3</div>
        <div class="timeline-card">
            <h3>Build in <span>the Lab</span></h3>
            <p>
                Strengthen your technical skills through daily assignments
                that turn concepts into practical, working code.
            </p>
        </div>
    </div>

    <!-- ITEM 4 -->
    <div class="timeline-item">
        <div class="circle">4</div>
        <div class="timeline-card">
            <h3>Live <span>Project</span></h3>
            <p>
                Develop and deliver a real-world project as part of a team,
                following industry-standard development workflows.
            </p>
        </div>
    </div>

    <!-- ITEM 5 -->
    <div class="timeline-item">
        <div class="circle">5</div>
        <div class="timeline-card">
            <h3>Report <span>&amp; Review</span></h3>
            <p>
                Prepare your project report and presentation with proper
                documentation to meet your college training requirements.
            </p>
        </div>
    </div>

    <!-- ITEM 6 -->
    <div class="timeline-item">
        <div class="circle">6</div>
        <div class="timeline-card">
            <h3>Certify <span>&amp; Launch</span></h3>
            <p>
                Earn your training certificate, build your project portfolio,
                and prepare for interviews with confidence.
            </p>
        </div>
    </div>

</section>

    <!-- Hiring Partners -->
    <section class="hiring-section">

        <div class="containers">

            <div class="section-header">
                <div class="section-badge">
                    Companies 
                </div>

                <h2>
                    Where Our Students Are Placed
                </h2>

                <p>
                    Our students have successfully launched their careers with growing technology companies, digital
                    agencies, and innovative startups across different industries.
                </p>
            </div>

            <!-- ROW 1 -->

            <div class="logo-row row-1">
                <div class="logo-track">

                    <div class="logo-card"><img src="{{ asset('images/app_mechanic_logo.png') }}" alt="App Mechanic"></div>
                    <div class="logo-card"><img src="{{ asset('images/social_gtm.avif') }}" alt="Social GTM"></div>
                    <div class="logo-card"><img src="{{ asset('images/cubix_technology_logo.png') }}" alt="Cubix Technology"></div>
                    <div class="logo-card"><img src="{{ asset('images/Development_logics_logo.png') }}" alt="Development Logics"></div>
                    <div class="logo-card"><img src="{{ asset('images/richest_soft_logo.svg') }}" alt="Richest Soft"></div>
                    <div class="logo-card"><img src="{{ asset('images/social_Simba.png') }}" alt="Social Simba"></div>
                    <div class="logo-card"><img src="{{ asset('images/revcatylist_logo.png') }}" alt="Social Simba"></div>

                    <div class="logo-card"><img src="{{ asset('images/app_mechanic_logo.png') }}" alt="App Mechanic"></div>
                    <div class="logo-card"><img src="{{ asset('images/social_gtm.avif') }}" alt="Social GTM"></div>
                    <div class="logo-card"><img src="{{ asset('images/cubix_technology_logo.png') }}" alt="Cubix Technology"></div>
                    <div class="logo-card"><img src="{{ asset('images/Development_logics_logo.png') }}" alt="Development Logics"></div>
                    <div class="logo-card"><img src="{{ asset('images/richest_soft_logo.svg') }}" alt="Richest Soft"></div>

                    <div class="logo-card"><img src="{{ asset('images/swiftedge_solutions_logo.webp') }}" alt="Swiftedge Solutions">
                    </div>
                    <div class="logo-card"><img src="{{ asset('images/cubeinfotech_logo.png') }}" alt="Cube Infotech"></div>
                    <div class="logo-card"><img src="{{ asset('images/unmeteredtechnologies_logo.png') }}"
                            alt="Unmetered Technologies"></div>

                </div>
            </div>

            <!-- ROW 2 -->

            <div class="logo-row row-2">
                <div class="logo-track">

                    <div class="logo-card"><img src="{{ asset('images/vagabond_logo.png') }}" alt="Vagabond"></div>
                    <div class="logo-card"><img src="{{ asset('images/swiftedge_solutions_logo.webp') }}" alt="Swiftedge Solutions">
                    </div>
                    <div class="logo-card"><img src="{{ asset('images/cubeinfotech_logo.png') }}" alt="Cube Infotech"></div>
                    <div class="logo-card"><img src="{{ asset('images/unmeteredtechnologies_logo.png') }}"
                            alt="Unmetered Technologies"></div>
                    <div class="logo-card"><img src="{{ asset('images/signore_black.png') }}" alt="Signore Technologies">
                    </div>

                    <div class="logo-card"><img src="{{ asset('images/vagabond_logo.png') }}" alt="Vagabond"></div>
                    <div class="logo-card"><img src="{{ asset('images/swiftedge_solutions_logo.webp') }}" alt="Swiftedge Solutions">
                    </div>
                    <div class="logo-card"><img src="{{ asset('images/cubeinfotech_logo.png') }}" alt="Cube Infotech"></div>
                    <div class="logo-card"><img src="{{ asset('images/unmeteredtechnologies_logo.png') }}"
                            alt="Unmetered Technologies"></div>
                    <div class="logo-card"><img src="{{ asset('images/signore_black.png') }}" alt="Signore Technologies">
                    </div>
                    <div class="logo-card"><img src="{{ asset('images/cubeinfotech_logo.png') }}" alt="Cube Infotech"></div>
                    <div class="logo-card"><img src="{{ asset('images/unmeteredtechnologies_logo.png') }}"
                            alt="Unmetered Technologies"></div>
                    <div class="logo-card"><img src="{{ asset('images/signore_black.png') }}" alt="Signore Technologies">
                    </div>

                </div>
            </div>

        </div>

    </section>
    <!--  -->
<section class="itraining-alumni" aria-labelledby="itraining-alumni-title">
  <div class="itraining-alumni-inner">
    <div class="itraining-alumni-heading">
      <div>
        <span class="itraining-alumni-kicker">Student success stories</span>
        <h2 id="itraining-alumni-title">Our <span>Alumni</span></h2>
      </div>
      <p>Meet the people turning practical training into real careers.</p>
    </div>

    <div class="alumni-carousel" role="region" aria-roledescription="carousel" aria-label="Netcoder alumni">
      <div class="alumni-carousel-track" tabindex="0" aria-label="Alumni stories. Scroll horizontally to explore all alumni.">
        <article class="alumni-card">
          <div class="alumni-photo"><img src="{{ asset('images/aditiya.jpg') }}" alt="Aditiya Thakur" loading="lazy"></div>
          <h3>Aditiya Thakur</h3><p class="alumni-role">Full-Stack Developer</p><p class="alumni-company">Signore Technologies Pvt. Ltd.</p>
        </article>
        <article class="alumni-card">
          <div class="alumni-photo"><img src="{{ asset('images/akshay.png') }}" alt="Akshay Bhardwaj" loading="lazy"></div>
          <h3>Akshay Bhardwaj</h3><p class="alumni-role">Graphic Designer</p><p class="alumni-company">Swiftedge Solutions Pvt. Ltd.</p>
        </article>
        <article class="alumni-card">
          <div class="alumni-photo"><img src="{{ asset('images/sunil.png') }}" alt="Sunil" loading="lazy"></div>
          <h3>Sunil</h3><p class="alumni-role">Graphic Designer</p><p class="alumni-company">Social GTM</p>
        </article>
        <article class="alumni-card">
          <div class="alumni-photo"><img src="{{ asset('images/sapna.jpg') }}" alt="Sapna" loading="lazy"></div>
          <h3>Sapna</h3><p class="alumni-role">Front-End Developer</p><p class="alumni-company">Unmetered Technologies LLP</p>
        </article>
        <article class="alumni-card">
          <div class="alumni-photo"><img src="{{ asset('images/Manju.jpeg') }}" alt="Manju" loading="lazy"></div>
          <h3>Manju</h3><p class="alumni-role">Graphic Designer</p><p class="alumni-company">Cube Infotech</p>
        </article>
        <article class="alumni-card">
          <div class="alumni-photo"><img src="{{ asset('images/Saurabh.jpeg') }}" alt="Saurabh Guleria" loading="lazy"></div>
          <h3>Saurabh Guleria</h3><p class="alumni-role">UI/UX Designer</p><p class="alumni-company">App Mechanic</p>
        </article>
        <article class="alumni-card">
          <div class="alumni-photo"><img src="{{ asset('images/Shivdeep.png') }}" alt="Shivdeep Singh" loading="lazy"></div>
          <h3>Shivdeep Singh</h3><p class="alumni-role">Sr. Port Engineer</p><p class="alumni-company">Smith Enterprises at JNPT</p>
        </article>
        <article class="alumni-card">
          <div class="alumni-photo"><img src="{{ asset('images/Akhil.jpeg') }}" alt="Akhil Katoch" loading="lazy"></div>
          <h3>Akhil Katoch</h3><p class="alumni-role">Full-Stack Developer</p><p class="alumni-company">RichestSoft</p>
        </article>
        <article class="alumni-card">
          <div class="alumni-photo"><img src="{{ asset('images/abhishek.png') }}" alt="Abhishek Bhardwaj" loading="lazy"></div>
          <h3>Abhishek Bhardwaj</h3><p class="alumni-role">Sr. Graphic Designer</p><p class="alumni-company">Social Simba</p>
        </article>
        <article class="alumni-card">
          <div class="alumni-photo"><img src="{{ asset('images/harshit.jpeg') }}" alt="Harshit Awasthi" loading="lazy"></div>
          <h3>Harshit Awasthi</h3><p class="alumni-role">UI/UX Designer</p><p class="alumni-company">Development Logics</p>
        </article>
        <article class="alumni-card">
          <div class="alumni-photo"><img src="{{ asset('images/manhor.jpeg') }}" alt="Manohar Lal" loading="lazy"></div>
          <h3>Manohar Lal</h3><p class="alumni-role">Full-Stack Developer</p><p class="alumni-company">Cubix Technologies</p>
        </article>
        <article class="alumni-card">
          <div class="alumni-photo"><img src="{{ asset('images/rohit.png') }}" alt="Rohit Jaswal" loading="lazy"></div>
          <h3>Rohit Jaswal</h3><p class="alumni-role">UI/UX Designer</p><p class="alumni-company">The Vagabond</p>
        </article>
      </div>
      <div class="alumni-carousel-controls">
        <button class="alumni-carousel-button alumni-previous" type="button" aria-label="Show previous alumnus" disabled>
          <svg aria-hidden="true" width="18" height="18" viewBox="0 0 24 24" fill="none"><path d="M15 18 9 12l6-6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
        </button>
        <button class="alumni-carousel-button alumni-next" type="button" aria-label="Show next alumnus">
          <svg aria-hidden="true" width="18" height="18" viewBox="0 0 24 24" fill="none"><path d="m9 18 6-6-6-6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
        </button>
      </div>
    </div>
  </div>
</section>

<!-- FAQs -->
<div class="accordion container">
    <div class="headings">
            <h2>Frequently Asked <span>Questions</span></h2>

        <small>Explore different internship opportunities designed to give you practical experience, industry exposure, and career growth.</small>
    </div>

    <div class="accordion-item">
        <div class="accordion-header active">
            <h5>Which Students Can Join This Industrial Training Program?</h5>
        </div>
        <div class="accordion-content show">
            <p>This program is designed for BCA, BBA, MCA, MBA, B.Tech, M.Tech, BE, and Polytechnic students who need practical industrial training and internship experience during their academic programs.</p>
        </div>
    </div>

    <div class="accordion-item">
        <div class="accordion-header">
            <h5>Do You Provide 4 Weeks, 6 Weeks & 6 Months Internship Programs?</h5>
        </div>
        <div class="accordion-content">
            <p>Yes, Netcoder Technology provides flexible industrial training and internship durations including 4 weeks, 6 weeks, and 6 months programs according to university and college requirements.</p>
        </div>
    </div>

    <div class="accordion-item">
        <div class="accordion-header">
            <h5>Will Students Work On Live Industry Projects During Training?</h5>
        </div>
        <div class="accordion-content">
            <p>Yes, students gain practical exposure through live projects, real-world assignments, and hands-on technical tasks related to modern IT and digital technologies.</p>
        </div>
    </div>

    <div class="accordion-item">
        <div class="accordion-header">
            <h5>Which Technologies & Domains Are Covered In The Internship?</h5>
        </div>
        <div class="accordion-content">
            <p>The program includes practical training in Full Stack Development, Digital Marketing, Cyber Security, Data Analytics, Graphic & Web Designing, Python technologies, UI/UX Design, and more.</p>
        </div>
    </div>

    <div class="accordion-item">
        <div class="accordion-header">
            <h5>Why Is Industrial Training Important For IT & Technical Students?</h5>
        </div>
        <div class="accordion-content">
            <p>Industrial training helps students improve practical skills, project experience, technical confidence, and industry understanding, making them more prepared for jobs, freelancing, and future career opportunities.</p>
        </div>
    </div>

    <div class="accordion-item">
        <div class="accordion-header">
            <h5>Will I receive a certificate after internship?</h5>
        </div>
        <div class="accordion-content">
            <p>Yes, upon successful completion of the internship, you will receive an industry-recognized certificate along with project experience to showcase in your portfolio.</p>
        </div>
    </div>
</div>
    



    <!-- footer -->
     <!-- footer -->
    
@endsection

@section('scripts')
<script>
  (function () {
    const tracks = [
      { id:"01", title:"Web Design", category:"Design & Marketing", tech:["HTML","CSS","Responsive design"], eligibility:["B.Tech","BCA","Polytechnic"], summary:"Design attractive, mobile-friendly websites and turn layouts into polished pages.", modules:["Web layout, color, typography and visual hierarchy","HTML page structure and semantic content","CSS styling, responsive layouts and reusable components","Accessibility, browser checks and page refinement","Portfolio website, handoff notes and presentation"], project:"Design and build a responsive business website with a clear page structure and polished visual system." },
      { id:"02", title:"Web Development", category:"Development", tech:["JavaScript","Frontend","Backend basics"], eligibility:["B.Tech","BCA","Polytechnic"], summary:"Learn how websites work, add interactive features and build a working web application.", modules:["Web fundamentals, HTML, CSS and JavaScript","Interactive interfaces, forms and browser events","APIs, data handling and application structure","Validation, debugging and deployment workflow","Full project build, testing and portfolio presentation"], project:"Build a working web application with interactive forms, reusable pages and a connected data flow." },
      { id:"03", title:"SEO", category:"Design & Marketing", tech:["On-page SEO","Keyword research","Search Console"], eligibility:["BCA","Polytechnic","All streams"], summary:"Improve search visibility through research, on-page optimization and measurement.", modules:["Search intent, keyword research and competitor review","Technical and on-page SEO foundations","Content briefs, metadata and internal linking","Search Console, rankings and reporting","SEO audit, content plan and improvement presentation"], project:"Audit a sample business website and create an actionable keyword and on-page optimization plan." },
      { id:"04", title:"SEM & Google Ads", category:"Design & Marketing", tech:["Google Ads","Campaigns","Analytics"], eligibility:["BCA","Polytechnic","All streams"], summary:"Plan paid search campaigns, choose audiences and learn to read performance data.", modules:["Campaign goals, account structure and keyword planning","Ad groups, creative writing and landing-page match","Budget, bids, targeting and conversion tracking","Optimization, reporting and campaign experiments","Search campaign plan with measurable performance goals"], project:"Create a search advertising campaign plan with keywords, ad copy, budget and tracking strategy." },
      { id:"05", title:"Social Media Marketing", category:"Design & Marketing", tech:["SMM","Instagram","Facebook","Content strategy"], eligibility:["BCA","Polytechnic","All streams"], summary:"Build a consistent social presence with content planning and practical analytics.", modules:["Platform strategy, audience research and brand voice","Content pillars, calendars and creative formats","Community management, reach and engagement","Paid promotion and campaign measurement","Social media calendar and a campaign performance report"], project:"Create a one-month social campaign with a content calendar, sample posts and success metrics." },
      { id:"06", title:"UI/UX Design", category:"Design & Marketing", tech:["Figma","Wireframes","Prototyping"], eligibility:["B.Tech","BCA","Polytechnic"], summary:"Understand user needs and turn them into clear interface designs and prototypes.", modules:["User research, personas and problem framing","Information architecture and user flows","Wireframes, layout and interface patterns","Visual systems, prototypes and usability checks","UX case study and clickable product prototype"], project:"Design a mobile-friendly product flow and present the research, wireframes and interactive prototype." },
      { id:"07", title:"Data Analytics", category:"Data & Security", tech:["Excel","SQL","Power BI"], eligibility:["B.Tech","BCA","Polytechnic"], summary:"Clean, explore and present data using spreadsheets, SQL and interactive dashboards.", modules:["Data types, spreadsheet formulas and data cleanup","SQL queries, filtering and data relationships","Exploratory analysis and useful business metrics","Power BI models, charts and dashboard design","Interactive dashboard with findings and recommendations"], project:"Analyze a practical business dataset and deliver a clean, interactive dashboard with insights." },
      { id:"08", title:"Python with AI", category:"Development", tech:["Python","AI tools","Automation"], eligibility:["B.Tech","BCA","Polytechnic"], summary:"Learn Python fundamentals and use AI concepts to create useful small applications.", modules:["Python syntax, data types and problem solving","Functions, collections, files and reusable code","Working with APIs, libraries and structured data","AI concepts, model use and responsible prompting","Python application that automates a practical task"], project:"Build a Python tool that uses an AI capability or API to solve a practical workflow problem." },
      { id:"09", title:"Ethical Hacking", category:"Data & Security", tech:["Networking","Linux","Web security"], eligibility:["B.Tech","BCA"], summary:"Explore security testing in a controlled lab and learn responsible reporting practices.", modules:["Networking, Linux and security fundamentals","Reconnaissance and asset mapping in a lab","Common web vulnerabilities and safe testing","Risk prioritization, evidence and remediation","Documented vulnerability assessment in a sandbox"], project:"Complete a permission-based vulnerability assessment in a training lab and prepare a remediation report." },
      { id:"10", title:"Graphic Design", category:"Design & Marketing", tech:["Photoshop","Illustrator","Visual design"], eligibility:["BCA","Polytechnic","All streams"], summary:"Build visual communication skills and create consistent digital and print assets.", modules:["Composition, color, type and visual hierarchy","Raster and vector design tool foundations","Brand identity, image editing and layout","Social, print and presentation asset formats","Mini brand kit and a portfolio-ready design set"], project:"Create a mini brand identity with a logo direction, social graphics and a print-ready asset." },
      { id:"11", title:"AutoCAD", category:"Design & Marketing", tech:["2D drafting","3D modelling","Technical drawing"], eligibility:["B.Tech","Polytechnic"], summary:"Practice accurate technical drafting and build confidence with 2D and 3D workflows.", modules:["Workspace, units, coordinates and drawing setup","Precision tools, layers and 2D drafting","Dimensions, annotations and reusable blocks","3D modelling and drawing views","Annotated drawing set and a basic 3D model"], project:"Produce a dimensioned technical drawing set and a basic 3D model from a design brief." },
      { id:"12", title:"Data Science", category:"Data & Security", tech:["Python","Pandas","Machine learning"], eligibility:["B.Tech","BCA"], summary:"A three-month path through data preparation, statistics and applied machine learning.", longOnly:true, modules:["Python for data science, notebooks and data handling","Pandas cleanup, exploration and visualization","Statistics, feature design and model evaluation","Supervised learning and responsible model use","End-to-end predictive project, report and presentation"], project:"Build and explain a predictive model from a practical dataset, including evaluation and limitations." },
      { id:"13", title:"Digital Marketing — Complete Course", category:"Design & Marketing", tech:["SEO","SEM","SMM","Analytics"], eligibility:["BCA","Polytechnic","All streams"], summary:"A complete three-month digital marketing path from strategy through campaigns and reporting.", longOnly:true, modules:["Audience research, brand strategy and campaign planning","SEO: keywords, content, on-page and technical foundations","SEM: Google Ads, targeting, budgets and conversion tracking","SMM: content calendars, community and paid social","Analytics, optimization and integrated campaign portfolio"], project:"Plan and report an integrated campaign covering search, paid ads, social content and analytics." }
    ];

    const icons = [
      '<path d="m8 7-5 5 5 5M16 7l5 5-5 5M14 4l-4 16"/>',
      '<path d="M8 8 4 12l4 4M16 8l4 4-4 4M14 5l-4 14"/>',
      '<path d="M4 19V5M4 19h17M8 15l4-4 3 2 5-7"/>',
      '<rect x="4" y="4" width="16" height="16" rx="2"/><path d="M8 16v-4M12 16V8M16 16v-6"/>',
      '<path d="M12 3 20 6v5c0 5-3.4 8.2-8 10-4.6-1.8-8-5-8-10V6l8-3Z"/><rect x="9" y="10" width="6" height="5" rx="1"/>',
      '<path d="m14 5 5 5M4 20l4.5-1 11-11a2.1 2.1 0 0 0-3-3l-11 11L4 20Z"/>',
      '<path d="m3 11 17-6-4 14-4-5-5 4v-6l-4-1Z"/>',
      '<path d="M4 19 12 4l8 15M7 14h10M9 10h6"/>',
      '<path d="M4 5h16v14H4zM8 9h8M8 13h8M8 17h4"/>',
      '<circle cx="12" cy="12" r="8"/><path d="m9 12 2 2 4-5"/>',
      '<path d="M4 19V5h16v14zM8 9h8M8 13h5"/>',
      '<path d="M5 20 19 6M7 6h12v12"/>'
    ];

    const section = document.getElementById("training-tracks");
    const grid = document.getElementById("tracksGrid");
    const searchInput = document.getElementById("searchInput");
    const durationButtons = [...section.querySelectorAll("[data-duration]")];
    const modal = document.getElementById("trackModal");
    const modalBox = modal.querySelector(".modal-box");
    const durationLabels = { "28": "4 Weeks", "45": "6 Weeks", "90": "3 Months", "180": "6 Months" };
    let duration = "28";
    let query = "";
    let lastFocus = null;

    function makeChip(text, eligibility = false) {
      const span = document.createElement("span");
      span.className = "chip";
      span.textContent = text;
      if (eligibility) {
        span.style.background = "#fff";
        span.style.border = "1px solid var(--line)";
      }
      return span;
    }

    function render() {
      const filtered = tracks.filter(track => {
        const available = !track.longOnly || duration === "90";
        const searchable = [track.title, track.category, track.summary, ...track.tech, ...track.eligibility, ...track.modules].join(" ").toLowerCase();
        return available && searchable.includes(query.toLowerCase());
      });
      const durationLabel = durationLabels[duration];
      grid.replaceChildren();
      filtered.forEach((track) => {
        const originalIndex = Number(track.id) - 1;
        const card = document.createElement("article");
        card.className = "card";
        card.tabIndex = 0;
        card.setAttribute("role", "button");
        card.setAttribute("aria-label", `View details for ${track.title}`);

        const top = document.createElement("div");
        top.className = "card-top";
        const number = document.createElement("span");
        number.className = "number";
        number.textContent = `TRACK ${track.id}`;
        const icon = document.createElement("span");
        icon.className = "icon";
        icon.innerHTML = `<svg viewBox="0 0 24 24" aria-hidden="true">${icons[originalIndex]}</svg>`;
        top.append(number, icon);

        const title = document.createElement("h2");
        title.textContent = track.title;
        const summary = document.createElement("p");
        summary.className = "card-summary";
        summary.textContent = track.summary;
        const durationBadge = document.createElement("span");
        durationBadge.className = "card-duration";
        durationBadge.textContent = durationLabel + " · practical track";
        const tech = document.createElement("div");
        tech.className = "chips";
        track.tech.forEach(item => tech.append(makeChip(item)));

        const bottom = document.createElement("div");
        bottom.className = "card-bottom";
        const eligibility = document.createElement("div");
        eligibility.className = "eligibility";
        track.eligibility.forEach(item => eligibility.append(makeChip(item, true)));
        const details = document.createElement("button");
        details.className = "details-btn";
        details.type = "button";
        details.innerHTML = 'Enquire Now <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7 17 17 7M7 7h10v10"/></svg>';
        details.addEventListener("click", e => { 
          e.stopPropagation(); 
          if (typeof window.selectTrackAndScroll === "function") {
            window.selectTrackAndScroll(track.title, duration);
          } else {
            openModal(track);
          }
        });
        bottom.append(eligibility, details);
        card.append(top, title, summary, durationBadge, tech, bottom);
        card.addEventListener("click", () => openModal(track));
        card.addEventListener("keydown", e => {
          if (e.key === "Enter" || e.key === " ") { e.preventDefault(); openModal(track); }
        });
        grid.append(card);
      });
      document.getElementById("resultCount").textContent = filtered.length;
      document.getElementById("durationSummary").textContent = duration === "28"
        ? "Build core skills and complete a guided hands-on project"
        : duration === "45"
          ? "Go deeper with extra practice, tools and a more complete project"
          : "Follow an extended course roadmap and build a portfolio-ready project";
      document.getElementById("emptyState").classList.toggle("show", filtered.length === 0);
    }

    durationButtons.forEach(button => button.addEventListener("click", () => {
      duration = button.dataset.duration;
      durationButtons.forEach(btn => {
        const active = btn === button;
        btn.classList.toggle("active", active);
        btn.setAttribute("aria-pressed", String(active));
      });
      render();
    }));
    searchInput.addEventListener("input", () => { query = searchInput.value.trim(); render(); });

    function openModal(track) {
      lastFocus = document.activeElement;
      const durationLabel = durationLabels[duration];
      const moduleCount = duration === "28" ? 3 : duration === "45" ? 4 : track.modules.length;
      const roadmap = track.modules.slice(0, moduleCount);
      document.getElementById("modalId").textContent = `TRACK ${track.id}`;
      document.getElementById("modalTitle").textContent = track.title;
      document.getElementById("modalCategory").textContent = `${durationLabel} · ${track.category}`;
      document.getElementById("modalOverview").textContent = `${track.summary} The ${durationLabel} plan includes ${moduleCount} focused roadmap stages, mentor-guided practice and a project you can present.`;
      document.getElementById("modalProject").textContent = duration === "28"
        ? `${track.project} Finish with a guided first version and a short walkthrough.`
        : duration === "45"
          ? `${track.project} Extend it with extra practice, refinement and a project review.`
          : `${track.project} Complete the extended build with documentation, testing and a portfolio presentation.`;
      const roadmapList = document.getElementById("modalRoadmap");
      roadmapList.replaceChildren(...roadmap.map((item, index) => {
        const li = document.createElement("li");
        li.textContent = `Stage ${index + 1}: ${item}`;
        return li;
      }));
      const tech = document.getElementById("modalTech");
      const eligibility = document.getElementById("modalEligibility");
      tech.replaceChildren(...track.tech.map(t => makeChip(t)));
      eligibility.replaceChildren(...track.eligibility.map(t => makeChip(t, true)));
      
      // Sync Form with Selected Track
      const formTrackTitle = document.getElementById("formTrackTitle");
      if (formTrackTitle) formTrackTitle.value = track.title;
      
      const tenureMap = { "28": "28_days", "45": "45_days", "90": "3_months", "180": "6_months" };
      const currentTenureKey = tenureMap[duration] || "45_days";
      const efTenureSelect = document.getElementById("efTenureSelect");
      if (efTenureSelect) efTenureSelect.value = currentTenureKey;
      if (typeof window.setEnrollTenure === "function") {
        window.setEnrollTenure(currentTenureKey);
      }

      const enrollLink = document.getElementById("enrollLink");
      if (enrollLink) {
        enrollLink.textContent = "Pre-Register for this Track ↓";
        enrollLink.onclick = function(e) {
          e.preventDefault();
          closeModal();
          if (typeof window.selectTrackAndScroll === "function") {
            window.selectTrackAndScroll(track.title, duration);
          }
        };
      }

      modal.classList.add("open");
      document.body.style.overflow = "hidden";
      document.getElementById("closeModal").focus();
    }
    function closeModal() {
      modal.classList.remove("open");
      document.body.style.overflow = "";
      if (lastFocus && lastFocus.focus) lastFocus.focus();
    }
    document.getElementById("closeModal").addEventListener("click", closeModal);
    document.getElementById("closeModalBtn").addEventListener("click", closeModal);
    modal.addEventListener("click", e => { if (e.target === modal) closeModal(); });
    document.addEventListener("keydown", e => { if (e.key === "Escape" && modal.classList.contains("open")) closeModal(); });
    modal.addEventListener("keydown", e => {
      if (e.key !== "Tab") return;
      const items = [...modalBox.querySelectorAll('button, a[href], input')].filter(el => !el.disabled);
      if (!items.length) return;
      const first = items[0];
      const last = items[items.length - 1];
      if (e.shiftKey && document.activeElement === first) { e.preventDefault(); last.focus(); }
      else if (!e.shiftKey && document.activeElement === last) { e.preventDefault(); first.focus(); }
    });
    render();
  })();
</script>

<script>
  /* ================================================================
     PAGE PRE-REGISTRATION & RAZORPAY PAYMENT GATEWAY INTEGRATION
     ================================================================ */
  // Use early global implementations from <head>
  var setRegMode = window.setRegMode;
  var setRegPaymentType = window.setRegPaymentType;
  var setRegPaymentMethod = window.setRegPaymentMethod;
  var updateRegPaymentSummary = window.updateRegPaymentSummary;

  function scrollToRegistration() {
    const target = document.getElementById('registration');
    if (target) {
      target.scrollIntoView({ behavior: 'smooth', block: 'start' });
      const nameInp = document.getElementById('regFullName');
      if (nameInp) {
        setTimeout(() => nameInp.focus(), 600);
      }
    }
  }
  window.scrollToRegistration = scrollToRegistration;

  function selectPlan(duration, price, mode) {
    if (mode && typeof setRegMode === 'function') {
      setRegMode(mode);
    }
    const durSelect = document.getElementById('regDurationSelect');
    if (durSelect) {
      const d = String(duration || '').toLowerCase();
      if (d.includes('4-w') || d.includes('4w') || d.includes('28')) durSelect.value = '4-weeks';
      else if (d.includes('6-w') || d.includes('6w') || d.includes('45')) durSelect.value = '6-weeks';
      else if (d.includes('3') || d.includes('90')) durSelect.value = '3-months';
      else if (d.includes('6') || d.includes('180')) durSelect.value = '6-months';
    }
    updateRegPaymentSummary();
    scrollToRegistration();
  }
  window.selectPlan = selectPlan;

  function selectTrackAndScroll(trackTitle, durationKey) {
    const t = String(trackTitle || '').toLowerCase();
    const pref = document.getElementById('regPreferredCourse');
    if (pref) {
      if (t.includes('web design')) pref.value = 'web-design';
      else if (t.includes('web dev') || t.includes('full stack') || t.includes('mern') || t.includes('php') || t.includes('02')) pref.value = 'web-development';
      else if (t.includes('hack') || t.includes('cyber') || t.includes('security')) pref.value = 'ethical-hacking';
      else if (t.includes('python') || t.includes('ai') || t.includes('machine') || t.includes('data science')) pref.value = 'python-ai';
      else if (t.includes('ui') || t.includes('ux') || t.includes('figma')) pref.value = 'ui-ux';
      else if (t.includes('data') || t.includes('analytics') || t.includes('power bi')) pref.value = 'data-analytics';
      else if (t.includes('graphic') || t.includes('photoshop')) pref.value = 'graphic-design';
      else if (t.includes('marketing') || t.includes('seo') || t.includes('sem') || t.includes('social media')) pref.value = 'digital-marketing';
      else if (t.includes('autocad') || t.includes('cad')) pref.value = 'autocad';
      else if (t.includes('iot')) pref.value = 'iot';
      else if (t.includes('embedded')) pref.value = 'embedded-systems';
    }

    if (durationKey) {
      const dur = document.getElementById('regDurationSelect');
      if (dur) {
        const d = String(durationKey).toLowerCase();
        if (d === '28' || d.includes('4-w') || d.includes('4w') || d.includes('28')) dur.value = '4-weeks';
        else if (d === '45' || d.includes('6-w') || d.includes('6w') || d.includes('45')) dur.value = '6-weeks';
        else if (d === '90' || d.includes('3') || d.includes('90')) dur.value = '3-months';
        else if (d === '180' || d.includes('6') || d.includes('180')) dur.value = '6-months';
      }
    }

    updateRegPaymentSummary();
    scrollToRegistration();
  }
  window.selectTrackAndScroll = selectTrackAndScroll;

  document.addEventListener('DOMContentLoaded', function() {
    const durSelectEl = document.getElementById('regDurationSelect');
    if (durSelectEl) {
      durSelectEl.addEventListener('change', window.updateRegPaymentSummary);
    }
    window.updateRegPaymentSummary();

    const regForm = document.getElementById('pageRegistrationForm');
    if (regForm) {
      regForm.addEventListener('submit', async function(e) {
        e.preventDefault();

        const btn = document.getElementById('regSubmitBtn');
        const btnText = document.getElementById('regSubmitBtnText');
        const originalText = btnText ? btnText.innerHTML : 'Submit';

        const name = (document.getElementById('regFullName')?.value || '').trim();
        const phone = (document.getElementById('regPhone')?.value || '').replace(/[^0-9]/g, '');
        const email = (document.getElementById('regEmail')?.value || '').trim();
        const college = (document.getElementById('regCollege')?.value || '').trim();
        const course = (document.getElementById('regAcademicCourse')?.value || '').trim();
        const preferredCourse = (document.getElementById('regPreferredCourse')?.value || '').trim();
        const duration = (document.getElementById('regDurationSelect')?.value || '').trim();
        const studentCount = Number(document.getElementById('regStudentCount')?.value || 1);
        const message = (document.getElementById('regMessage')?.value || '').trim();
        const paymentType = window.currentRegPaymentType || 'registration';
        const paymentMethod = window.currentRegPaymentMethod || 'upi';
        const applicationNotes = [message, `Students requested: ${studentCount}`].filter(Boolean).join(' | ');

        if (!Number.isInteger(studentCount) || studentCount < 1 || studentCount > 50) {
          alert('Please choose a whole number from 1 to 50 students.');
          document.getElementById('regStudentCount')?.focus();
          return;
        }

        if (!name) {
          alert('Please enter your full name.');
          document.getElementById('regFullName')?.focus();
          return;
        }
        if (!phone || phone.length < 10) {
          alert('Please enter a valid 10-digit WhatsApp number.');
          document.getElementById('regPhone')?.focus();
          return;
        }
        if (!email || !email.includes('@')) {
          alert('Please enter a valid email address.');
          document.getElementById('regEmail')?.focus();
          return;
        }

        // Trigger Mobile OTP Verification Popup if not verified yet
        if (!window.isIndustrialTrainingPhoneVerified || window.isIndustrialTrainingPhoneVerified !== phone) {
          if (typeof window.triggerFirebasePhoneVerification === 'function') {
            window.triggerFirebasePhoneVerification({
              phone: phone,
              name: name,
              onVerified: function(otpCode) {
                window.isIndustrialTrainingPhoneVerified = phone;
                window.industrialTrainingVerifiedOtp = otpCode;
                regForm.dispatchEvent(new Event('submit'));
              }
            });
            return;
          }
        }

        const mode = window.currentRegMode || 'offline';
        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') ||
                          document.querySelector('input[name="_token"]')?.value || '';

        // If duration is NOT selected, handle as simple pre-registration enquiry without payment
        if (!duration) {
          if (btn) {
            btn.disabled = true;
            btn.style.opacity = '0.75';
          }
          if (btnText) {
            btnText.innerHTML = 'Submitting Pre-Registration...';
          }

          try {
            await fetch('{{ url("/training-program/apply") }}', {
              method: 'POST',
              headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken,
                'Accept': 'application/json'
              },
              body: JSON.stringify({
                name: name,
                phone: phone,
                email: email,
                college: college,
                course: course,
                qualification: course,
                preferred_course: preferredCourse,
                course_domain: preferredCourse,
                duration: '45_days',
                student_count: studentCount,
                training_mode: mode,
                mode: mode,
                payment_type: 'pre_registration',
                amount: 0,
                otp: window.industrialTrainingVerifiedOtp || '',
                otp_verified: Boolean(window.industrialTrainingVerifiedOtp),
                notes: [applicationNotes, 'Simple Pre-Registration without upfront payment'].filter(Boolean).join(' | ')
              })
            });
          } catch (err) {
            console.warn('Pre-registration notice:', err);
          }

          const waUrl = `https://wa.me/919816732055?text=Hello%20Netcoder%2C%20I%20have%20submitted%20my%20Pre-Registration%20for%20${encodeURIComponent(preferredCourse || 'Industrial Training')}.%0AName%3A%20${encodeURIComponent(name)}%0APhone%3A%20${phone}%0AEmail%3A%20${encodeURIComponent(email)}%0ACollege%3A%20${encodeURIComponent(college)}.%20Please%20guide%20me%20on%20upcoming%20batch%20details.`;

          const successAlert = document.getElementById('regSuccessAlert');
          const successContent = document.getElementById('regSuccessContent');
          if (successAlert && successContent) {
            successContent.innerHTML = `
              <div style="font-weight: 800; font-size: 16px; color: #166534; margin-bottom: 6px;">
                Pre-Registration Successfully Recorded!
              </div>
              <p style="margin: 0 0 10px 0; color: #15803d; font-size: 14px;">
                Thank you <strong>${name}</strong>! Your application for <strong>${preferredCourse || 'Industrial Training'}</strong> has been saved in our system.
              </p>
              <div style="background: #ffffff; border: 1px solid #bbf7d0; border-radius: 10px; padding: 12px 14px; margin-bottom: 12px;">
                <div style="font-size: 12.5px; color: #374151;">
                  Our Senior Academic Counsellor will reach out via WhatsApp & phone to help you pick the best duration (4 Weeks / 6 Weeks / 3 or 6 Months), share the syllabus, and finalize batch timings.
                </div>
              </div>
              <a href="${waUrl}" target="_blank" rel="noopener noreferrer" style="display: inline-flex; align-items: center; gap: 8px; background: #22c55e; color: #ffffff; padding: 9px 18px; border-radius: 8px; font-weight: 700; font-size: 13.5px; text-decoration: none; box-shadow: 0 2px 8px rgba(34, 197, 94, 0.3);">
                <i class="fa-brands fa-whatsapp" style="font-size: 16px;"></i> Chat with Counsellor on WhatsApp
              </a>
            `;
            successAlert.style.display = 'block';
            successAlert.scrollIntoView({ behavior: 'smooth', block: 'center' });
          }

          if (btn) {
            btn.disabled = false;
            btn.style.opacity = '1';
          }
          if (btnText) {
            btnText.innerHTML = 'Pre-Registration Submitted &bull; Connect on WhatsApp';
          }
          return;
        }
        const normDur = (typeof window.normalizeDurationKey === 'function') ? window.normalizeDurationKey(duration) : duration;
        const matrix = window.REG_FEE_MATRIX[mode] || window.REG_FEE_MATRIX['offline'];
        const cfg = matrix[normDur] || matrix['6-weeks'] || matrix['45-days'];
        const perStudentFee = cfg.fee;
        const perStudentDiscount = Math.round(perStudentFee * 0.10);
        const baseFee = perStudentFee * studentCount;
        const discount = perStudentDiscount * studentCount;
        const discountedFee = (perStudentFee - perStudentDiscount) * studentCount;
        const payAmount = paymentType === 'registration'
          ? (cfg.reg || 500) * studentCount
          : discountedFee;
        const planLabel = paymentType === 'registration' ? 'Registration Fee' : 'Full Payment (10% Discount)';

        // Set loading state
        if (btn) {
          btn.disabled = true;
          btn.style.opacity = '0.75';
        }
        if (btnText) {
          btnText.innerHTML = 'Submitting & Opening Payment...';
        }

        // 1. Submit lead to database
        try {
          await fetch('{{ url("/training-program/apply") }}', {
            method: 'POST',
            headers: {
              'Content-Type': 'application/json',
              'X-CSRF-TOKEN': csrfToken,
              'Accept': 'application/json'
            },
            body: JSON.stringify({
              name: name,
              phone: phone,
              email: email,
              college: college,
              course: course,
              qualification: course,
              preferred_course: preferredCourse,
              course_domain: preferredCourse,
              duration: duration,
              student_count: studentCount,
              training_mode: mode,
              mode: mode,
              payment_type: paymentType,
              amount: payAmount,
              otp: window.industrialTrainingVerifiedOtp || '',
              otp_verified: Boolean(window.industrialTrainingVerifiedOtp),
              notes: applicationNotes
            })
          });
        } catch (applyErr) {
          console.warn('Application registration notice:', applyErr);
        }

        const slugMap = {
          'web-development': 'full-stack-web-development',
          'web-design': 'full-stack-web-development',
          'python-ai': 'data-science-machine-learning',
          'ethical-hacking': 'cyber-security-ethical-hacking',
          'ui-ux': 'ui-ux-design-masterclass',
          'data-analytics': 'data-science-machine-learning',
          'graphic-design': 'ui-ux-design-masterclass',
          'digital-marketing': 'digital-marketing-growth',
          'autocad': 'autocad-2d-3d',
          'iot': 'full-stack-web-development',
          'embedded-systems': 'full-stack-web-development'
        };
        const matchedSlug = slugMap[preferredCourse] || 'full-stack-web-development';
        const waUrl = `https://wa.me/919816732055?text=Hello%20Netcoder%2C%20I%20have%20submitted%20my%20Pre-Registration%20for%20${encodeURIComponent(preferredCourse)}%20(${encodeURIComponent(duration)}).%0AName%3A%20${encodeURIComponent(name)}%0APhone%3A%20${phone}%0AEmail%3A%20${encodeURIComponent(email)}%0APlan%3A%20${encodeURIComponent(planLabel)}%20(%E2%82%B9${payAmount}).%20Please%20confirm%20my%20seat.`;

        // 2. Initiate checkout via /api/checkout/process
        try {
          const checkoutRes = await fetch('{{ route("api.checkout.process") }}', {
            method: 'POST',
            headers: {
              'Content-Type': 'application/json',
              'X-CSRF-TOKEN': csrfToken,
              'Accept': 'application/json'
            },
            body: JSON.stringify({
              course_slug: matchedSlug,
              tech_track: preferredCourse,
              name: name,
              full_name: name,
              email: email,
              phone: phone,
              payment_method: paymentMethod,
              country: 'India',
              tenure: duration,
              mode: mode,
              payment_plan: paymentType,
              amount: payAmount
            })
          });
          const checkoutData = await checkoutRes.json();

          if (typeof Razorpay !== 'undefined' && checkoutData.success && checkoutData.order) {
            const order = checkoutData.order;
            const options = {
              key: order.gatewayKey || "{{ config('services.razorpay.key', 'rzp_live_RemqBc7DHJSmfa') }}",
              amount: order.amount,
              currency: 'INR',
              name: 'Netcoder Technology',
              description: `Pre-Registration: ${preferredCourse} (${duration})`,
              image: "{{ asset('images/logo.png') }}",
              prefill: {
                name: name,
                email: email,
                contact: phone
              },
              theme: { color: '#ff5532' },
              modal: {
                ondismiss: function() {
                  resetButton();
                  showRegSuccessOrAlert(name, preferredCourse, duration, payAmount, planLabel, waUrl);
                }
              },
              handler: async function(paymentResponse) {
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
                  resetButton();

                  if (verified.success && verified.receipt && typeof openPaymentSlipModal === 'function') {
                    openPaymentSlipModal(verified.receipt, verified.redirect || "{{ route('lms.dashboard') }}");
                  } else {
                    showRegPaymentSuccess(name, paymentResponse.razorpay_payment_id, payAmount, paymentMethod);
                  }
                } catch (err) {
                  resetButton();
                  showRegPaymentSuccess(name, paymentResponse.razorpay_payment_id, payAmount, paymentMethod);
                }
              }
            };

            if (order.gatewayOrderId && order.gatewayOrderId.startsWith('order_') && !order.gatewayOrderId.startsWith('order_test_')) {
              options.order_id = order.gatewayOrderId;
            }

            const rzp = new Razorpay(options);
            rzp.on('payment.failed', function(resp) {
              resetButton();
              showRegSuccessOrAlert(name, preferredCourse, duration, payAmount, planLabel, waUrl);
            });
            rzp.open();
            return;
          }
        } catch (err) {
          console.warn('Checkout error:', err);
        }

        resetButton();
        showRegSuccessOrAlert(name, preferredCourse, duration, payAmount, planLabel, waUrl);

        function resetButton() {
          if (btn) {
            btn.disabled = false;
            btn.style.opacity = '1';
          }
          if (btnText) {
            btnText.innerHTML = originalText;
          }
        }
      });
    }
  });

  function showRegPaymentSuccess(name, paymentId, amount, method) {
    const alertBox = document.getElementById('regSuccessAlert');
    const alertContent = document.getElementById('regSuccessContent');
    if (alertBox && alertContent) {
      alertContent.innerHTML = `
        <div style="font-weight: 700; font-size: 15px; margin-bottom: 4px;">Payment &amp; Pre-Registration Successful! 🎉</div>
        <div>Thank you <strong>${name}</strong>! Your seat has been confirmed.</div>
        <div style="margin-top: 8px; font-size: 12.5px; opacity: 0.95;">
          <div><strong>Payment ID:</strong> ${paymentId}</div>
          <div><strong>Amount Paid:</strong> ₹${amount.toLocaleString('en-IN')} via ${method.toUpperCase()}</div>
        </div>
        <div style="margin-top: 6px; font-size: 12px; color: #15803d;">Our team will contact you within 24 hours with batch details.</div>
      `;
      alertBox.style.display = 'block';
      alertBox.scrollIntoView({ behavior: 'smooth', block: 'center' });
    }
    if (typeof Swal !== 'undefined') {
      Swal.fire({
        icon: 'success',
        title: '<span style="font-family: Inter, sans-serif; font-size: 22px; font-weight: 800; color: #0f172a;">Payment Successful! 🎉</span>',
        html: `
          <div style="font-size: 13.5px; color: #475569; line-height: 1.6; margin-top: 6px; text-align: left;">
            <p style="margin-bottom: 8px;">
              Congratulations <strong style="color: #059669;">${name}</strong>! Your payment of <strong style="color: #0f172a;">₹${amount.toLocaleString('en-IN')}</strong> is confirmed.
            </p>
            <div style="background: #f0fdf4; border: 1.5px solid #bbf7d0; border-radius: 12px; padding: 12px 14px; margin: 12px 0;">
              <div style="font-size: 11px; font-weight: 800; color: #15803d; text-transform: uppercase;">Payment Reference</div>
              <div style="font-size: 13px; font-weight: 700; color: #0f172a; margin-top: 2px;">ID: ${paymentId}</div>
              <div style="font-size: 12px; color: #166534; margin-top: 4px;">Official Seat Reserved &bull; Batch Allocation In Progress</div>
            </div>
            <p style="font-size: 12px; color: #64748b; margin: 0;">Our academic desk has sent your confirmation details to your registered phone &amp; email.</p>
          </div>
        `,
        confirmButtonColor: '#ff5532',
        confirmButtonText: 'Great, Thank You!'
      });
    }
  }

  function showRegSuccessOrAlert(name, track, duration, amount, planLabel, waUrl) {
    if (typeof Swal !== 'undefined') {
      Swal.fire({
        title: `<span style="font-family: Inter, sans-serif; font-size: 20px; font-weight: 800; color: #0f172a;">Application Recorded &bull; <span style="color: #ea580c;">Payment Incomplete</span></span>`,
        html: `
          <div style="font-size: 13.5px; color: #475569; line-height: 1.6; margin-top: 6px; text-align: left;">
            <p style="margin-bottom: 8px;">
              Thank you <strong style="color: #ea580c;">${name}</strong>! Your seat application for <strong>${track}</strong> (${duration}) is recorded in our system.
            </p>
            <div style="background: #fff7ed; border: 1.5px solid #fed7aa; border-radius: 12px; padding: 12px 14px; margin: 12px 0;">
              <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 4px;">
                <span style="font-size: 11px; font-weight: 700; color: #c2410c; text-transform: uppercase;">Selected Plan</span>
                <span style="font-size: 15px; font-weight: 800; color: #ea580c;">₹${amount.toLocaleString('en-IN')}</span>
              </div>
              <div style="font-size: 12.5px; color: #334155; font-weight: 500;">${planLabel}</div>
              <div style="margin-top: 6px; display: inline-flex; align-items: center; gap: 5px; background: #fee2e2; color: #991b1b; padding: 3px 8px; border-radius: 6px; font-size: 11px; font-weight: 700;">
                <i class="fa-solid fa-triangle-exclamation"></i> Online Payment Not Completed
              </div>
              <div style="font-size: 11.5px; color: #64748b; margin-top: 6px;">
                Our Senior Counsellor will reach out to you within 24 hours to confirm your seat, assist with payment options, and finalize your batch.
              </div>
            </div>
            <p style="font-size: 12px; color: #059669; font-weight: 600; margin: 0;">
              <i class="fa-solid fa-circle-check"></i> Instant WhatsApp verification link is ready. Connect now for immediate assistance!
            </p>
          </div>
        `,
        showCancelButton: true,
        confirmButtonText: '<i class="fa-brands fa-whatsapp"></i> Chat on WhatsApp Now',
        cancelButtonText: 'Done',
        confirmButtonColor: '#25D366',
        cancelButtonColor: '#94a3b8'
      }).then((result) => {
        if (result.isConfirmed) {
          window.open(waUrl, '_blank');
        }
      });
    } else {
      alert(`Thank you ${name}! Your pre-registration for ${track} (${duration}) has been recorded. Online payment was incomplete — our counsellor will contact you.`);
      window.open(waUrl, '_blank');
    }
  }
</script>

<script>
  // Course Tracks Direct Admission & Dual Payment System
  const trackPricing = {
    "4_weeks": { label: "4 Weeks Bootcamp", online: 1500, offline: 2500, reg: 500 },
    "6_weeks": { label: "6 Weeks Industrial Training", online: 5500, offline: 4500, reg: 500 },
    "3_months": { label: "3 Months Specialization", online: 10500, offline: 13500, reg: 1000 },
    "6_months": { label: "6 Months Professional Diploma", online: 16500, offline: 21500, reg: 1000 },
    "28_days": { label: "4 Weeks Bootcamp", online: 1500, offline: 2500, reg: 500 },
    "45_days": { label: "6 Weeks Industrial Training", online: 5500, offline: 4500, reg: 500 }
  };

  let currentEnrollMode = 'online';
  window.submitEnrollmentPayment = async function(planType) {
    const name = (document.getElementById('efApplicantName')?.value || '').trim();
    const phone = (document.getElementById('efApplicantPhone')?.value || '').replace(/[^0-9]/g, '');
    const email = (document.getElementById('efApplicantEmail')?.value || '').trim();
    const college = (document.getElementById('efApplicantCollege')?.value || '').trim();
    const track = document.getElementById('formTrackTitle')?.value || 'Industrial Training';
    const p = window.trackPricing[window.currentEnrollTenure] || window.trackPricing["6_weeks"] || window.trackPricing["45_days"];
    
    const fullBase = window.currentEnrollMode === 'online' ? p.online : p.offline;
    const discount = Math.round(fullBase * 0.10);
    const discountedFullFee = fullBase - discount;
    const amount = planType === 'registration' ? p.reg : discountedFullFee;
    const planLabel = planType === 'registration' ? 'Registration Advance Fee' : 'Full Course Tuition Fee (10% OFF)';

    if (!name) {
      if (typeof Swal !== 'undefined') {
        Swal.fire({
          icon: 'warning',
          title: 'Full Name Required',
          text: 'Please enter your candidate name to proceed with enrollment.',
          confirmButtonColor: '#ff5532'
        });
      } else {
        alert('Please enter your full name.');
      }
      document.getElementById('efApplicantName')?.focus();
      return;
    }
    if (!phone || phone.length < 10) {
      if (typeof Swal !== 'undefined') {
        Swal.fire({
          icon: 'warning',
          title: 'Valid Phone Required',
          text: 'Please enter a valid 10-digit WhatsApp/mobile number so our admissions desk can reach you.',
          confirmButtonColor: '#ff5532'
        });
      } else {
        alert('Please enter a valid 10-digit mobile number.');
      }
      document.getElementById('efApplicantPhone')?.focus();
      return;
    }
    if (!email || !email.includes('@')) {
      if (typeof Swal !== 'undefined') {
        Swal.fire({
          icon: 'warning',
          title: 'Valid Email Required',
          text: 'Please enter a valid email address for batch confirmation and course materials.',
          confirmButtonColor: '#ff5532'
        });
      } else {
        alert('Please enter a valid email address.');
      }
      document.getElementById('efApplicantEmail')?.focus();
      return;
    }

    const trackSlugMap = {
      'Full-Stack Web Development': 'full-stack-web-development',
      'Python with AI & Data Science': 'data-science-machine-learning',
      'Ethical Hacking & Cyber Security': 'cyber-security-ethical-hacking',
      'PHP & Laravel Development': 'full-stack-web-development',
      'UI/UX Design & Figma': 'ui-ux-design-masterclass',
      'Digital Marketing & Growth': 'digital-marketing-growth',
      'MERN Stack Engineering': 'full-stack-web-development',
      'AutoCAD & Technical Design': 'autocad-2d-3d',
      'Web Design & UI Development': 'full-stack-web-development'
    };
    let matchedSlug = 'full-stack-web-development';
    for (const [k, v] of Object.entries(trackSlugMap)) {
      if (track.toLowerCase().includes(k.toLowerCase()) || k.toLowerCase().includes(track.toLowerCase())) {
        matchedSlug = v;
        break;
      }
    }

    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';

    // 1. Save lead in backend database
    try {
      fetch('{{ url("/training-program/apply") }}', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'X-CSRF-TOKEN': csrfToken
        },
        body: JSON.stringify({
          name: name,
          phone: phone,
          email: email,
          college: college,
          course_domain: track,
          duration: window.currentEnrollTenure,
          training_mode: window.currentEnrollMode,
          plan_type: planType,
          amount: amount
        })
      });
    } catch (e) {}

    const waUrl = `https://wa.me/917590832055?text=Hello%20Netcoder%2C%20I%20have%20submitted%20my%20seat%20booking%20for%20${encodeURIComponent(track)}%20(${p.label}%2C%20${window.currentEnrollMode.toUpperCase()}).%0AName%3A%20${encodeURIComponent(name)}%0APhone%3A%20${phone}%0AEmail%3A%20${encodeURIComponent(email)}%0APlan%3A%20${encodeURIComponent(planLabel)}%20(%E2%82%B9${amount}).%20Please%20confirm%20my%20admission.`;

    // 2. Initiate order via /api/checkout/process
    try {
      const checkoutRes = await fetch('{{ route("api.checkout.process") }}', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'X-CSRF-TOKEN': csrfToken,
          'Accept': 'application/json'
        },
        body: JSON.stringify({
          course_slug: matchedSlug,
          tech_track: track,
          name: name,
          full_name: name,
          email: email,
          phone: phone,
          payment_method: 'upi',
          country: 'India',
          tenure: window.currentEnrollTenure,
          mode: window.currentEnrollMode,
          payment_plan: planType,
          amount: amount
        })
      });
      const checkoutData = await checkoutRes.json();

      if (typeof Razorpay !== 'undefined' && checkoutData.success && checkoutData.order) {
        const order = checkoutData.order;
        const options = {
          key: order.gatewayKey || "{{ config('services.razorpay.key', 'rzp_live_RemqBc7DHJSmfa') }}",
          amount: order.amount,
          currency: "INR",
          name: "Netcoder Technology",
          description: `${track} - ${planLabel} (${p.label})`,
          image: "{{ asset('images/logo.png') }}",
          prefill: {
            name: name,
            email: email,
            contact: phone
          },
          theme: { color: "#ff5532" },
          handler: async function(paymentResponse) {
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
              const modal = document.getElementById('trackModal');
              if (modal) modal.classList.remove('open');
              document.body.style.overflow = '';

              if (verified.success && verified.receipt && typeof openPaymentSlipModal === 'function') {
                openPaymentSlipModal(verified.receipt, verified.redirect || "{{ route('lms.dashboard') }}");
              } else {
                window.location.href = "{{ route('lms.dashboard') }}";
              }
            } catch (err) {
              window.location.href = "{{ route('lms.dashboard') }}";
            }
          }
        };

        if (order.gatewayOrderId && order.gatewayOrderId.startsWith('order_') && !order.gatewayOrderId.startsWith('order_test_')) {
          options.order_id = order.gatewayOrderId;
        }

        const rzp = new Razorpay(options);
        rzp.on('payment.failed', function(resp) {
          showEnquiryPhotoAlert(name, track, p, amount, planLabel, waUrl);
        });
        rzp.open();
        return;
      }
    } catch (apiErr) {
      console.warn('Checkout error:', apiErr);
    }

    // Direct Fallback Alert & WhatsApp Connection
    showEnquiryPhotoAlert(name, track, p, amount, planLabel, waUrl);
  };

  function showEnquiryPhotoAlert(name, track, p, amount, planLabel, waUrl) {
    if (typeof Swal !== 'undefined') {
      Swal.fire({
        title: `<span style="font-family: Outfit, sans-serif; font-size: 21px; font-weight: 800; color: #0f172a;">Application Received &bull; <span style="color: #ea580c;">Payment Incomplete</span></span>`,
        html: `
          <div style="font-size: 13.5px; color: #475569; line-height: 1.6; margin-top: 6px;">
            <p style="margin-bottom: 8px;">
              Thank you <strong style="color: #ea580c;">${name}</strong>! Your seat registration for <strong>${track}</strong> (<em>${p.label} &bull; ${window.currentEnrollMode.toUpperCase()}</em>) has been recorded in our database.
            </p>
            <div style="background: #fff7ed; border: 1.5px solid #fed7aa; border-radius: 12px; padding: 12px 16px; margin: 14px 0; text-align: left;">
              <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 4px;">
                <span style="font-size: 11px; font-weight: 800; color: #c2410c; text-transform: uppercase; letter-spacing: 0.05em;">Selected Option</span>
                <span style="font-size: 15px; font-weight: 900; color: #ea580c;">₹${amount.toLocaleString('en-IN')}</span>
              </div>
              <div style="font-size: 12.5px; color: #334155; font-weight: 600;">${planLabel}</div>
              <div style="margin-top: 6px; display: inline-flex; align-items: center; gap: 5px; background: #fee2e2; color: #991b1b; padding: 3px 8px; border-radius: 6px; font-size: 11px; font-weight: 700;">
                <i class="fa-solid fa-triangle-exclamation"></i> Online Payment Not Completed
              </div>
              <div style="font-size: 11.5px; color: #64748b; margin-top: 6px;">Our Senior Academic Counsellor will reach out within 24 hours to confirm your seat, assist with payment, and schedule your batch orientation.</div>
            </div>
            <p style="font-size: 12px; color: #059669; font-weight: 700; margin: 0;">
              <i class="fa-solid fa-circle-check"></i> Instant WhatsApp link is ready. Connect now for immediate assistance!
            </p>
          </div>
        `,
        imageUrl: "{{ asset('images/scholarship-student-girl-brand.jpg') }}",
        imageWidth: 260,
        imageHeight: 180,
        imageAlt: "Netcoder Technology Academic Desk",
        showCancelButton: true,
        confirmButtonText: '<i class="fa-brands fa-whatsapp"></i> Chat on WhatsApp Now',
        cancelButtonText: 'Done',
        confirmButtonColor: '#25D366',
        cancelButtonColor: '#94a3b8'
      }).then((result) => {
        const modal = document.getElementById('trackModal');
        if (modal) modal.classList.remove('open');
        document.body.style.overflow = '';
        if (result.isConfirmed) {
          window.open(waUrl, '_blank');
        }
      });
    } else {
      alert(`Thank you ${name}! Your registration for ${track} (${p.label}) has been recorded. Redirecting to WhatsApp for instant verification.`);
      window.open(waUrl, '_blank');
      const modal = document.getElementById('trackModal');
      if (modal) modal.classList.remove('open');
      document.body.style.overflow = '';
    }
  }

  // Hero Visual Interactive Browser Slider
  (function () {
    const heroVisual = document.querySelector(".hero-visual");
    if (!heroVisual) return;

    const slides = heroVisual.querySelectorAll(".hero-slide");
    const dots = heroVisual.querySelectorAll(".hero-dot");
    const urlDisplay = document.getElementById("heroPortfolioUrl");
    if (!slides.length) return;

    let current = 0;
    let timer = null;

    function showSlide(idx) {
      current = (idx + slides.length) % slides.length;
      slides.forEach((s, i) => s.classList.toggle("is-active", i === current));
      dots.forEach((d, i) => {
        d.classList.toggle("is-active", i === current);
        d.setAttribute("aria-pressed", String(i === current));
      });
      if (urlDisplay && slides[current]) {
        urlDisplay.innerHTML = '<i class="fa-solid fa-lock" aria-hidden="true"></i> ' + (slides[current].dataset.url || 'netcoder.in/training');
      }
    }

    dots.forEach((dot, idx) => {
      dot.addEventListener("click", () => {
        showSlide(idx);
        restartTimer();
      });
    });

    function startTimer() {
      timer = setInterval(() => showSlide(current + 1), 5000);
    }
    function restartTimer() {
      clearInterval(timer);
      startTimer();
    }

    heroVisual.addEventListener("mouseenter", () => clearInterval(timer));
    heroVisual.addEventListener("mouseleave", () => startTimer());

    startTimer();
  })();
</script>

<script>
  (function () {
    const root = document.getElementById("training-modes");
    if (!root) return;

    const fees = {
      "28":  { label: "4 weeks",  offline: "₹2,500",  online: "₹1,500",  save: "₹1,000" },
      "45":  { label: "6 weeks",  offline: "₹4,500",  online: "₹5,500",  save: "" },
      "90":  { label: "3 months", offline: "₹13,500", online: "₹10,500", save: "₹3,000" },
      "180": { label: "6 months", offline: "₹21,500", online: "₹16,500", save: "₹5,000" }
    };

    const tabs = [...root.querySelectorAll(".tm-duration")];
    const rows = [...root.querySelectorAll("[data-tm-row]")];
    const cards = [...root.querySelectorAll("[data-tm-card]")];

    function setDuration(key) {
      const fee = fees[key];
      if (!fee) return;

      tabs.forEach(tab => {
        const active = tab.dataset.duration === key;
        tab.classList.toggle("is-active", active);
        tab.setAttribute("aria-pressed", String(active));
      });

      rows.forEach(row => row.classList.toggle("is-active", row.dataset.tmRow === key));

      cards.forEach(card => {
        const kind = card.dataset.tmCard;
        const mode = card.querySelector("[data-tm-mode]");
        const price = card.querySelector("[data-tm-price]");
        const note = card.querySelector("[data-tm-note]");
        const cta = card.querySelector("[data-tm-cta]");
        if (kind === "hybrid") {
          mode.textContent = "Hybrid · " + fee.label;
          price.textContent = "Ask a counsellor";
          note.textContent = "Get the fee on WhatsApp in 2 minutes.";
          if (cta) {
            cta.href = "#registration";
            cta.onclick = function(e) {
              e.preventDefault();
              if (typeof window.scrollToRegistration === "function") window.scrollToRegistration();
            };
          }
        } else if (kind === "offline") {
          mode.textContent = "Offline · " + fee.label;
          price.textContent = fee.offline;
          note.textContent = "Classroom + lab at our Dharamshala campus.";
          if (cta) {
            cta.href = "#registration";
            cta.onclick = function(e) {
              e.preventDefault();
              if (typeof window.selectPlan === "function") window.selectPlan(fee.label, fee.offline, 'offline');
            };
          }
        } else {
          mode.textContent = "Online · " + fee.label;
          price.textContent = fee.online;
          note.innerHTML = fee.save
            ? 'Live classes · <span class="tm-fee-save">save ' + fee.save + '</span> vs offline.'
            : "Live classes with the same project work.";
          if (cta) {
            cta.href = "#registration";
            cta.onclick = function(e) {
              e.preventDefault();
              if (typeof window.selectPlan === "function") window.selectPlan(fee.label, fee.online, 'online');
            };
          }
        }
      });
    }

    tabs.forEach(tab => tab.addEventListener("click", () => setDuration(tab.dataset.duration)));
    rows.forEach(row => row.addEventListener("click", () => {
      const d = row.dataset.tmRow;
      if (d) setDuration(d);
    }));
    setDuration("180");
  })();
</script>

<script>
  /* =========================================================
     PROOF TABS — keep ARIA state in sync with the radio group.
     The visible tab/panel switching is handled purely in CSS
     via :checked, so this script only improves accessibility.
     ========================================================= */
  (function () {
    var proof = document.querySelector(".ncx-proof");
    if (!proof) return;

    var radios = Array.prototype.slice.call(proof.querySelectorAll('input[name="ncxOutcome"]'));
    var tabs = Array.prototype.slice.call(proof.querySelectorAll(".ncx-proof-tab"));
    var panes = Array.prototype.slice.call(proof.querySelectorAll(".ncx-proof-pane"));
    if (!radios.length) return;

    function sync() {
      radios.forEach(function (radio, index) {
        var active = radio.checked;
        if (tabs[index]) tabs[index].setAttribute("aria-selected", String(active));
        if (panes[index]) panes[index].setAttribute("aria-hidden", String(!active));
      });
    }

    radios.forEach(function (radio) { radio.addEventListener("change", sync); });
    sync(); // set the correct initial ARIA state
  })();
</script>

<script>
  (function () {
    var carousel = document.querySelector(".alumni-carousel");
    if (!carousel) return;

    var track = carousel.querySelector(".alumni-carousel-track");
    var cards = Array.prototype.slice.call(track.querySelectorAll(".alumni-card"));
    var previous = carousel.querySelector(".alumni-previous");
    var next = carousel.querySelector(".alumni-next");
    if (!cards.length || !previous || !next) return;

    function updateControls() {
      previous.disabled = track.scrollLeft <= 1;
      next.disabled = track.scrollLeft + track.clientWidth >= track.scrollWidth - 1;
    }

    function scrollOneCard(direction) {
      var card = cards[0];
      var styles = window.getComputedStyle(track);
      var gap = parseFloat(styles.columnGap) || 0;
      var distance = card.getBoundingClientRect().width + gap;
      var reduceMotion = window.matchMedia("(prefers-reduced-motion: reduce)").matches;
      track.scrollBy({ left: direction * distance, behavior: reduceMotion ? "auto" : "smooth" });
    }

    previous.addEventListener("click", function () { scrollOneCard(-1); });
    next.addEventListener("click", function () { scrollOneCard(1); });
    track.addEventListener("scroll", updateControls, { passive: true });
    window.addEventListener("resize", updateControls);
    updateControls();
  })();
</script>

<script>
  // Scholarship Completed Auto-Sync & Form Pre-Fill
  document.addEventListener('DOMContentLoaded', function() {
    try {
      var isSubmitted = localStorage.getItem('scholarship_test_submitted') === 'true';
      var isUrlFlag = window.location.search.indexOf('scholarship_completed') !== -1;
      var banner = document.getElementById('scholarshipCelebrationBanner');

      if (banner && (isSubmitted || isUrlFlag)) {
        banner.classList.remove('hidden');
        banner.style.display = 'block';
      }

      var rawAttempt = localStorage.getItem('scholarship_attempt_data');
      if (rawAttempt) {
        var attempt = JSON.parse(rawAttempt);
        if (attempt) {
          var nameInput = document.getElementById('regFullName');
          if (nameInput && !nameInput.value && attempt.student_name) {
            nameInput.value = attempt.student_name;
          }
          var phoneInput = document.getElementById('regPhone');
          if (phoneInput && !phoneInput.value && attempt.student_phone) {
            phoneInput.value = attempt.student_phone;
          }
          var emailInput = document.getElementById('regEmail');
          if (emailInput && !emailInput.value && attempt.student_email) {
            emailInput.value = attempt.student_email;
          }
          var collegeInput = document.getElementById('regCollege');
          if (collegeInput && !collegeInput.value && attempt.college) {
            collegeInput.value = attempt.college;
          }
          if (attempt.mode && typeof window.setRegMode === 'function') {
            window.setRegMode(String(attempt.mode).toLowerCase().indexOf('online') !== -1 ? 'online' : 'offline');
          }
          if (attempt.duration && document.getElementById('regDurationSelect')) {
            var durKey = (typeof window.normalizeDurationKey === 'function') ? window.normalizeDurationKey(attempt.duration) : attempt.duration;
            if (durKey) {
              document.getElementById('regDurationSelect').value = durKey;
              if (typeof window.updateRegPaymentSummary === 'function') {
                window.updateRegPaymentSummary();
              }
            }
          }
        }
      }
    } catch (e) {
      console.warn('Scholarship sync notice:', e);
    }
  });
</script>

  @include('partials.firebase-otp-modal')
  @includeIf('partials.payment-receipt-slip-modal')
@endsection
