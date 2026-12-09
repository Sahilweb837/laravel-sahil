{{-- Netcoder Technology - Official Payment Receipt Slip & Thanks Modal --}}
<style>
  #paymentSlipModalOverlay {
    position: fixed;
    inset: 0;
    z-index: 999999;
    background: rgba(15, 23, 42, 0.78);
    backdrop-filter: blur(6px);
    display: none;
    align-items: center;
    justify-content: center;
    padding: 16px;
    overflow-y: auto;
  }
  #paymentSlipModalOverlay.active {
    display: flex;
  }
  .payment-slip-dialog {
    background: #ffffff;
    width: 100%;
    max-width: 680px;
    border-radius: 20px;
    box-shadow: 0 25px 60px -15px rgba(0, 0, 0, 0.35);
    overflow: hidden;
    position: relative;
    animation: slipModalPop 0.3s cubic-bezier(0.16, 1, 0.3, 1);
    margin: auto;
  }
  @keyframes slipModalPop {
    from { opacity: 0; transform: scale(0.92) translateY(20px); }
    to { opacity: 1; transform: scale(1) translateY(0); }
  }
  .slip-top-banner {
    background: linear-gradient(135deg, #10b981 0%, #059669 100%);
    color: #ffffff;
    padding: 24px 28px;
    text-align: center;
    position: relative;
  }
  .slip-close-btn {
    position: absolute;
    top: 14px;
    right: 16px;
    background: rgba(255, 255, 255, 0.22);
    border: none;
    color: #ffffff;
    width: 32px;
    height: 32px;
    border-radius: 50%;
    font-size: 16px;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: background 0.15s ease;
  }
  .slip-close-btn:hover {
    background: rgba(255, 255, 255, 0.35);
  }
  .slip-check-orb {
    width: 58px;
    height: 58px;
    background: #ffffff;
    color: #059669;
    border-radius: 50%;
    margin: 0 auto 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 28px;
    box-shadow: 0 8px 20px rgba(0,0,0,0.15);
  }
  .slip-top-banner h2 {
    font-size: 22px;
    font-weight: 800;
    margin: 0 0 4px;
    letter-spacing: -0.01em;
  }
  .slip-top-banner p {
    font-size: 13px;
    color: #e6fbf2;
    margin: 0;
  }
  .slip-body {
    padding: 24px 28px;
    max-height: 75vh;
    overflow-y: auto;
    background: #f8fafc;
  }
  .slip-card-render {
    background: #ffffff;
    border: 2px dashed #cbd5e1;
    border-radius: 14px;
    padding: 22px 24px;
    box-shadow: 0 4px 14px rgba(15, 23, 42, 0.04);
    position: relative;
  }
  .slip-brand-row {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding-bottom: 14px;
    border-bottom: 1.5px solid #e2e8f0;
    gap: 12px;
  }
  .slip-brand-row img {
    height: 34px;
    object-fit: contain;
  }
  .slip-brand-info {
    text-align: right;
    font-size: 11px;
    color: #64748b;
    line-height: 1.35;
  }
  .slip-doc-title {
    text-align: center;
    margin: 14px 0 16px;
  }
  .slip-doc-title h3 {
    font-size: 13px;
    font-weight: 800;
    text-transform: uppercase;
    letter-spacing: 0.08em;
    color: #0f172a;
    margin: 0 0 2px;
  }
  .slip-doc-title span {
    font-size: 10.5px;
    font-weight: 700;
    color: #ff5532;
    background: #fff3f0;
    padding: 2px 10px;
    border-radius: 99px;
    display: inline-block;
  }
  .slip-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 12px;
    margin-bottom: 16px;
    font-size: 12px;
  }
  .slip-field {
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    border-radius: 8px;
    padding: 8px 12px;
  }
  .slip-field label {
    display: block;
    font-size: 10px;
    font-weight: 700;
    text-transform: uppercase;
    color: #64748b;
    margin-bottom: 2px;
    letter-spacing: 0.03em;
  }
  .slip-field strong {
    color: #0f172a;
    font-size: 12.5px;
    word-break: break-all;
  }
  .slip-table-box {
    border: 1px solid #e2e8f0;
    border-radius: 10px;
    overflow: hidden;
    margin-bottom: 16px;
  }
  .slip-table-box table {
    width: 100%;
    border-collapse: collapse;
    font-size: 12px;
  }
  .slip-table-box th {
    background: #f1f5f9;
    padding: 8px 12px;
    text-align: left;
    font-size: 10.5px;
    font-weight: 800;
    color: #475569;
    text-transform: uppercase;
  }
  .slip-table-box td {
    padding: 10px 12px;
    border-top: 1px solid #f1f5f9;
    color: #1e293b;
  }
  .slip-total-row {
    background: #ecfdf5;
    font-weight: 800;
    color: #065f46 !important;
  }
  .slip-badge-verified {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    padding: 3px 10px;
    background: #ecfdf5;
    color: #059669;
    border: 1px solid #a7f3d0;
    border-radius: 99px;
    font-size: 11px;
    font-weight: 800;
  }
  .slip-notice {
    font-size: 10.5px;
    color: #64748b;
    line-height: 1.45;
    text-align: center;
    margin-top: 12px;
    border-top: 1px dashed #e2e8f0;
    padding-top: 10px;
  }
  .slip-footer-actions {
    display: flex;
    align-items: center;
    justify-content: flex-end;
    gap: 12px;
    padding: 16px 28px;
    background: #ffffff;
    border-top: 1px solid #e2e8f0;
  }
  .btn-slip {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 10px 20px;
    border-radius: 10px;
    font-size: 13px;
    font-weight: 800;
    cursor: pointer;
    transition: all 0.16s ease;
    border: none;
    text-decoration: none;
  }
  .btn-slip.print {
    background: #f1f5f9;
    color: #1e293b;
    border: 1.5px solid #cbd5e1;
  }
  .btn-slip.print:hover {
    background: #e2e8f0;
    border-color: #94a3b8;
  }
  .btn-slip.primary {
    background: linear-gradient(135deg, #ff5532 0%, #ff7354 100%);
    color: #ffffff;
    box-shadow: 0 4px 12px rgba(255, 85, 50, 0.3);
  }
  .btn-slip.primary:hover {
    transform: translateY(-1px);
    box-shadow: 0 6px 18px rgba(255, 85, 50, 0.4);
  }
  @media print {
    body * {
      visibility: hidden;
    }
    #paymentSlipModalOverlay, #paymentSlipModalOverlay * {
      visibility: visible;
    }
    #paymentSlipModalOverlay {
      position: absolute;
      left: 0;
      top: 0;
      width: 100%;
      height: auto;
      background: #ffffff;
      padding: 0;
      display: block !important;
    }
    .payment-slip-dialog {
      box-shadow: none;
      border: none;
      max-width: 100%;
      margin: 0;
    }
    .slip-top-banner, .slip-footer-actions, .slip-close-btn {
      display: none !important;
    }
    .slip-body {
      padding: 0;
      background: #ffffff;
      max-height: none;
      overflow: visible;
    }
    .slip-card-render {
      border: 1.5px solid #000;
      box-shadow: none;
      padding: 24px;
    }
  }
  @media (max-width: 600px) {
    .slip-grid {
      grid-template-columns: 1fr;
    }
    .slip-footer-actions {
      flex-direction: column;
    }
    .slip-footer-actions .btn-slip {
      width: 100%;
      justify-content: center;
    }
  }
</style>

<div id="paymentSlipModalOverlay" role="dialog" aria-modal="true" aria-labelledby="slipModalTitle">
  <div class="payment-slip-dialog">
    <div class="slip-top-banner">
      <button type="button" class="slip-close-btn" onclick="closePaymentSlipModal()" title="Close receipt">✕</button>
      <div class="slip-check-orb">✓</div>
      <h2 id="slipModalTitle">Thanks for Your Payment! 🎉</h2>
      <p>Your enrollment has been successfully confirmed. Your official receipt slip is ready below.</p>
    </div>

    <div class="slip-body">
      <div class="slip-card-render" id="printableSlipArea">
        {{-- Brand Header --}}
        <div class="slip-brand-row">
          <img height="1129" width="2534" src="{{ asset('images/logo.webp') }}" alt="Netcoder Technology" onerror="this.src='{{ asset('images/header-logo.svg') }}';">
          <div class="slip-brand-info">
            <strong style="color:#0f172a; font-size:12px; display:block;">Netcoder Technology Pvt. Ltd.</strong>
            <span>IT Training &amp; Software Development Hub</span><br>
            <span>Dharamshala / Kangra, HP · +91 98167 32055</span>
          </div>
        </div>

        {{-- Document Title --}}
        <div class="slip-doc-title">
          <h3>Official Fee Receipt &amp; Admission Slip</h3>
          <span id="slipStatusBadge">PAID &amp; VERIFIED</span>
        </div>

        {{-- Metadata Grid --}}
        <div class="slip-grid">
          <div class="slip-field">
            <label>Slip Number</label>
            <strong id="slipNumberVal">NC-SLIP-{{ date('Ymd') }}-001</strong>
          </div>
          <div class="slip-field">
            <label>Payment / Txn ID</label>
            <strong id="slipPaymentIdVal">pay_test_000000</strong>
          </div>
          <div class="slip-field">
            <label>Order Reference</label>
            <strong id="slipOrderNumberVal">NC-ORD-000000</strong>
          </div>
          <div class="slip-field">
            <label>Date &amp; Time (IST)</label>
            <strong id="slipDateVal">{{ now()->timezone('Asia/Kolkata')->format('d M Y, h:i A') }}</strong>
          </div>
        </div>

        {{-- Student Details Grid --}}
        <div class="slip-grid">
          <div class="slip-field">
            <label>Student Name</label>
            <strong id="slipStudentNameVal">Student Candidate</strong>
          </div>
          <div class="slip-field">
            <label>Student Email</label>
            <strong id="slipStudentEmailVal">student@netcoder.in</strong>
          </div>
          <div class="slip-field">
            <label>Contact Number</label>
            <strong id="slipStudentPhoneVal">+91 98167 32055</strong>
          </div>
          <div class="slip-field">
            <label>Payment Method</label>
            <strong id="slipPaymentMethodVal">Razorpay Gateway / UPI</strong>
          </div>
        </div>

        {{-- Items Table --}}
        <div class="slip-table-box">
          <table>
            <thead>
              <tr>
                <th>Description / Enrolled Curriculum</th>
                <th style="text-align: right;">Amount</th>
              </tr>
            </thead>
            <tbody>
              <tr>
                <td>
                  <strong id="slipCourseTitleVal">Full Stack Technology Training</strong><br>
                  <small style="color: #64748b;">Complete classroom curriculum, mentor guidance &amp; lifetime LMS access</small>
                </td>
                <td style="text-align: right; font-weight:700;" id="slipCourseFeeVal">₹1.00</td>
              </tr>
              <tr class="slip-total-row">
                <td><strong>Total Paid (Inclusive of all taxes)</strong></td>
                <td style="text-align: right; font-size:14px;"><strong id="slipTotalAmountVal">₹1.00</strong></td>
              </tr>
            </tbody>
          </table>
        </div>

        {{-- Verification Stamp & Notice --}}
        <div style="display: flex; align-items: center; justify-content: space-between; gap: 12px; margin-top: 14px; flex-wrap: wrap;">
          <div class="slip-badge-verified">
            <i class="fa-solid fa-circle-check"></i>
            <span>Digitally Verified by Netcoder Technology</span>
          </div>
          <div style="font-size: 11px; color: #64748b; font-weight: 600;">
            Auth Status: <span style="color:#059669; font-weight: 800;">ACTIVE STUDENT</span>
          </div>
        </div>

        <div class="slip-notice">
          This is an official computer-generated transaction receipt and enrollment slip from Netcoder Technology. No physical signature is required. Classroom LMS modules and coding tracks are unlocked instantly on your dashboard.
        </div>
      </div>
    </div>

    {{-- Footer Actions (Excluded from Print) --}}
    <div class="slip-footer-actions">
      <button type="button" class="btn-slip print" onclick="printPaymentSlip()">
        <i class="fa-solid fa-print"></i>
        <span>Print Receipt Slip</span>
      </button>
      <a href="{{ route('lms.dashboard') }}" id="slipDashboardBtn" class="btn-slip primary">
        <span>Go to LMS Dashboard</span>
        <i class="fa-solid fa-arrow-right"></i>
      </a>
    </div>
  </div>
</div>

<script>
  window.openPaymentSlipModal = function(receiptData, redirectUrl) {
    if (!receiptData) return;
    const overlay = document.getElementById('paymentSlipModalOverlay');
    if (!overlay) return;

    if (receiptData.slip_number) document.getElementById('slipNumberVal').textContent = receiptData.slip_number;
    if (receiptData.payment_id) document.getElementById('slipPaymentIdVal').textContent = receiptData.payment_id;
    if (receiptData.order_number) document.getElementById('slipOrderNumberVal').textContent = receiptData.order_number;
    if (receiptData.date) document.getElementById('slipDateVal').textContent = receiptData.date;
    if (receiptData.student_name) document.getElementById('slipStudentNameVal').textContent = receiptData.student_name;
    if (receiptData.student_email) document.getElementById('slipStudentEmailVal').textContent = receiptData.student_email;
    if (receiptData.student_phone) document.getElementById('slipStudentPhoneVal').textContent = receiptData.student_phone;
    if (receiptData.payment_method) document.getElementById('slipPaymentMethodVal').textContent = receiptData.payment_method;
    if (receiptData.course_title) document.getElementById('slipCourseTitleVal').textContent = receiptData.course_title;
    if (receiptData.amount) {
      document.getElementById('slipCourseFeeVal').textContent = receiptData.amount;
      document.getElementById('slipTotalAmountVal').textContent = receiptData.amount;
    }
    if (redirectUrl) {
      const dashBtn = document.getElementById('slipDashboardBtn');
      if (dashBtn) dashBtn.href = redirectUrl;
    }

    overlay.classList.add('active');
  };

  window.closePaymentSlipModal = function() {
    const overlay = document.getElementById('paymentSlipModalOverlay');
    if (overlay) overlay.classList.remove('active');
  };

  window.printPaymentSlip = function() {
    window.print();
  };
</script>

