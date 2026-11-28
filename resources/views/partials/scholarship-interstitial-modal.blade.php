{{-- ============================================================
     NETCODER SCHOLARSHIP INTERSTITIAL & INTERMEDIATE ASSESSMENT MODAL
     Advantage: 30% Course Fee Discount • 25 Intermediate-Level Questions • Talk to Academic Advisor
     ============================================================ --}}
<div class="scholar-modal-overlay" id="scholarshipModalOverlay" aria-hidden="true" style="display:none;">
    <div class="scholar-modal-card" role="dialog" aria-modal="true" aria-labelledby="scholarModalTitle">
        <button type="button" class="scholar-modal-close" onclick="closeScholarshipModal()" aria-label="Close modal">✕</button>

        {{-- ================= STEP 1: INTERSTITIAL DECISION ================= --}}
        <div id="scholarStepDecision" class="scholar-step-block">
            <div class="scholar-hero-pill">
                <i class="fa-solid fa-graduation-cap"></i>
                <span>Merit Scholarship Opportunity</span>
            </div>

            <h2 id="scholarModalTitle" class="scholar-modal-heading">
                Take the Scholarship Test &amp; Get <span class="scholar-highlight">30% Discount</span>
            </h2>

            {{-- Advantage Banner with 30% discount callout --}}
            <div class="scholar-advantage-card">
                <div class="advantage-badge">
                    <span class="disc-num">30%</span>
                    <span class="disc-lbl">SCHOLARSHIP</span>
                </div>
                <div class="advantage-copy">
                    <h4>Direct Course Fee Discount Advantage</h4>
                    <p>
                        Qualify for an instant <strong>30% Academic Scholarship</strong> on your selected course!
                        Take our <strong>25-question intermediate assessment</strong> tailored to your syllabus (25 Minutes duration). Upon completion, unlock promo code <strong>SCHOLAR30</strong> and connect with an academic advisor.
                    </p>
                </div>
            </div>

            {{-- Selected Course Tag --}}
            <div class="scholar-course-pill">
                <span class="pill-dot"></span>
                <span>Selected Track: <strong id="scholarSelectedCourseTitle">Professional Technology Track</strong></span>
            </div>

            {{-- Decision Action Buttons --}}
            <div class="scholar-decision-actions">
                <button type="button" class="btn-scholar-primary" onclick="startScholarshipAssessment()">
                    <i class="fa-solid fa-bolt"></i>
                    <span>Take 25-Question Scholarship Test (25 Mins · 30% OFF)</span>
                </button>
                <button type="button" class="btn-scholar-secondary" onclick="skipToDirectCheckout()">
                    <span>Skip &amp; Proceed to Regular Checkout →</span>
                </button>
            </div>

            <div class="scholar-guarantee-note">
                <i class="fa-solid fa-shield-halved"></i>
                <span>Free Assessment · 25 Intermediate Questions · Instant 30% Scholarship Coupon &amp; Advisor Guidance</span>
            </div>
        </div>

        {{-- ================= STEP 2: INTERACTIVE ASSESSMENT ================= --}}
        <div id="scholarStepQuiz" class="scholar-step-block" style="display:none;">
            <div class="quiz-top-bar">
                <div class="quiz-progress-meta">
                    <span class="quiz-badge-track" id="quizTrackBadge">Full-Stack Track</span>
                    <span class="quiz-step-counter" id="quizStepCounter">Question 1 of 25</span>
                </div>
                <div class="quiz-timer-box" id="quizTimerBox">
                    <i class="fa-regular fa-clock"></i>
                    <span id="quizTimerText">25:00</span>
                </div>
            </div>

            {{-- Progress Line --}}
            <div class="quiz-progress-track">
                <div class="quiz-progress-fill" id="quizProgressFill" style="width: 4%;"></div>
            </div>

            {{-- Student Quick Info (Pre-filled from auth if available) --}}
            <div class="quiz-student-strip">
                <input type="text" id="quizStudentName" placeholder="Your Full Name" value="{{ auth()->check() ? auth()->user()->name : '' }}" class="quiz-input-compact">
                <input type="tel" id="quizStudentPhone" placeholder="WhatsApp / Phone Number" value="{{ auth()->check() ? (auth()->user()->phone ?? '') : '' }}" class="quiz-input-compact">
            </div>

            {{-- Question Card --}}
            <div class="quiz-question-box">
                <h3 class="quiz-question-text" id="quizQuestionText">Loading question...</h3>
                <div class="quiz-options-list" id="quizOptionsList">
                    {{-- Dynamically populated options --}}
                </div>
            </div>

            {{-- Quiz Navigation --}}
            <div class="quiz-nav-row">
                <button type="button" class="quiz-btn-nav" id="quizBtnPrev" onclick="quizPrevQuestion()" disabled>
                    ← Previous
                </button>
                <div style="flex:1;"></div>
                <button type="button" class="quiz-btn-nav primary" id="quizBtnNext" onclick="quizNextQuestion()">
                    <span>Next Question →</span>
                </button>
                <button type="button" class="quiz-btn-submit" id="quizBtnSubmit" onclick="quizSubmitTest()" style="display:none;">
                    <i class="fa-solid fa-trophy"></i>
                    <span>Submit &amp; Claim 30% Scholarship</span>
                </button>
            </div>
        </div>

        {{-- ================= STEP 3: RESULTS & ADVISOR CONNECT ================= --}}
        <div id="scholarStepResults" class="scholar-step-block" style="display:none;">
            {{-- Results Display --}}
            <div id="scholarResultsPassed" style="display:none; text-align:center;">
                <div class="scholar-celebrate-icon">
                    <i class="fa-solid fa-trophy"></i>
                </div>

                <div class="scholar-merit-badge">
                    <i class="fa-solid fa-award"></i>
                    <span id="resultTierLabel">Silver 30% Scholarship Merit</span>
                </div>

                <h3 class="scholar-result-title">
                    Congratulations! <span id="resultStudentName">Scholar</span>
                </h3>

                <p class="scholar-result-desc">
                    You completed the 25-question intermediate test with score <strong id="resultScoreText">18 / 25 (72%)</strong>!
                    You have unlocked an exclusive <strong>30% Academic Scholarship Discount</strong>.
                </p>

                {{-- Golden Coupon Box with Price Drop Effect --}}
                <div class="scholar-coupon-launch-card" style="background:linear-gradient(135deg, #fffbeb 0%, #fef3c7 100%); border:2px dashed #f59e0b; border-radius:16px; padding:18px 20px; box-shadow:0 8px 24px rgba(245,158,11,0.18); position:relative; overflow:hidden;">
                    <div class="coupon-top-meta" style="display:flex; align-items:center; justify-content:space-between; gap:10px; margin-bottom:10px; flex-wrap:wrap;">
                        <span style="display:inline-flex; align-items:center; gap:6px; font-weight:850; font-size:12.5px; color:#b45309; letter-spacing:0.04em;">
                            <i class="fa-solid fa-bolt" style="color:#d97706; font-size:15px;"></i>
                            ⚡ YOUR ACTIVE 30% SCHOLARSHIP COUPON CODE
                        </span>
                        <span class="coupon-validity-tag" style="background:#fef3c7; color:#92400e; font-size:11px; font-weight:750; padding:3px 10px; border-radius:99px; border:1px solid #fde68a;">● One-Time Unique Code · Valid for 48 Hours</span>
                    </div>

                    <div class="coupon-code-row" style="display:flex; align-items:center; justify-content:space-between; background:#ffffff; border:1.5px solid #fcd34d; border-radius:12px; padding:8px 14px; gap:12px;">
                        <span class="coupon-code-display" id="resultCouponCode" style="font-family:'Courier New', monospace; font-size:20px; font-weight:900; color:#b45309; letter-spacing:0.08em;">SCHOLAR30</span>
                        <button type="button" class="btn-copy-coupon" onclick="copyScholarshipCoupon()" id="btnCopyCoupon" style="background:linear-gradient(135deg, #f59e0b 0%, #d97706 100%); color:#ffffff; border:none; border-radius:8px; padding:8px 16px; font-size:13px; font-weight:800; cursor:pointer; display:inline-flex; align-items:center; gap:6px; box-shadow:0 3px 10px rgba(217,119,6,0.3); transition:all 0.2s;">
                            <i class="fa-regular fa-copy"></i>
                            <span id="copyCouponText">Copy Code</span>
                        </button>
                    </div>

                    <div class="price-drop-indicator" style="display:flex; align-items:center; gap:8px; margin-top:12px; font-size:12.5px; color:#92400e; font-weight:700;">
                        <i class="fa-solid fa-arrow-trend-down" style="color:#16a34a; font-size:14px;"></i>
                        <span>Course fee will drop automatically by <strong>30%</strong> at checkout!</span>
                    </div>
                </div>

                {{-- Two Primary Actions: Proceed to Checkout & Talk to Academic Advisor --}}
                <div style="margin-top:22px; display:flex; flex-direction:column; gap:10px;">
                    <a href="#" id="resultCheckoutBtn" class="btn-scholar-purchase" style="width:100%; justify-content:center; padding:14px 22px; font-size:15px; font-weight:850; border-radius:12px; background:linear-gradient(135deg, #ff5532 0%, #e04423 100%); color:#ffffff; text-decoration:none; display:inline-flex; align-items:center; gap:10px; box-shadow:0 8px 24px rgba(255,85,50,0.38); transition:all 0.2s;">
                        <i class="fa-solid fa-bolt" style="color:#fef08a;"></i>
                        <span>⚡ Claim 30% Scholarship & Enroll Now (30% Fee Deducted) →</span>
                    </a>

                    <a href="#" id="resultAdvisorBtn" target="_blank" class="btn-scholar-advisor" style="width:100%; justify-content:center; padding:13px 20px; font-size:14px; font-weight:750; border-radius:12px; background:#25D366; color:#ffffff; text-decoration:none; display:inline-flex; align-items:center; gap:8px; box-shadow:0 4px 14px rgba(37,211,102,0.28); transition:transform 0.18s ease;">
                        <i class="fa-brands fa-whatsapp" style="font-size:19px;"></i>
                        <span>Talk to Academic Advisor (Direct Guidance &amp; Syllabus Orientation)</span>
                    </a>
                </div>
            </div>

            {{-- Retry Screen --}}
            <div id="scholarResultsRetry" style="display:none; text-align:center;">
                <div class="scholar-celebrate-icon" style="background:linear-gradient(135deg, #10b981 0%, #059669 100%);">
                    <i class="fa-solid fa-award"></i>
                </div>

                <h3 class="scholar-result-title">Great Effort!</h3>
                <p class="scholar-result-desc">
                    You completed the 25-question assessment with score <strong id="retryScoreText">12 / 25 (48%)</strong>. As part of Netcoder's student enablement grant, we are still awarding you the <strong>Active 30% Scholarship Discount</strong>!
                </p>

                <div class="scholar-coupon-launch-card" style="background:linear-gradient(135deg, #fffbeb 0%, #fef3c7 100%); border:2px dashed #f59e0b; border-radius:16px; padding:18px 20px; box-shadow:0 8px 24px rgba(245,158,11,0.18); position:relative; overflow:hidden;">
                    <div class="coupon-top-meta" style="display:flex; align-items:center; justify-content:space-between; gap:10px; margin-bottom:10px; flex-wrap:wrap;">
                        <span style="display:inline-flex; align-items:center; gap:6px; font-weight:850; font-size:12.5px; color:#b45309; letter-spacing:0.04em;">
                            <i class="fa-solid fa-bolt" style="color:#d97706; font-size:15px;"></i>
                            ⚡ YOUR ACTIVE 30% SCHOLARSHIP COUPON CODE
                        </span>
                        <span class="coupon-validity-tag" style="background:#fef3c7; color:#92400e; font-size:11px; font-weight:750; padding:3px 10px; border-radius:99px; border:1px solid #fde68a;">● Valid for Next 48 Hours</span>
                    </div>
                    <div class="coupon-code-row" style="display:flex; align-items:center; justify-content:space-between; background:#ffffff; border:1.5px solid #fcd34d; border-radius:12px; padding:8px 14px; gap:12px;">
                        <span class="coupon-code-display" id="retryCouponCode" style="font-family:'Courier New', monospace; font-size:20px; font-weight:900; color:#b45309; letter-spacing:0.08em;">SCHOLAR30</span>
                        <button type="button" class="btn-copy-coupon" onclick="copyScholarshipCoupon()" id="btnCopyRetryCoupon" style="background:linear-gradient(135deg, #f59e0b 0%, #d97706 100%); color:#ffffff; border:none; border-radius:8px; padding:8px 16px; font-size:13px; font-weight:800; cursor:pointer; display:inline-flex; align-items:center; gap:6px;">
                            <i class="fa-regular fa-copy"></i>
                            <span>Copy Code</span>
                        </button>
                    </div>
                </div>

                <div style="margin-top:22px; display:flex; flex-direction:column; gap:10px;">
                    <a href="#" id="retryCheckoutBtn" class="btn-scholar-purchase" style="width:100%; justify-content:center; padding:14px 22px; font-size:15px; font-weight:850; border-radius:12px; background:linear-gradient(135deg, #ff5532 0%, #e04423 100%); color:#ffffff; text-decoration:none; display:inline-flex; align-items:center; gap:10px; box-shadow:0 8px 24px rgba(255,85,50,0.38);">
                        <i class="fa-solid fa-bolt" style="color:#fef08a;"></i>
                        <span>⚡ Proceed to Checkout with 30% Off →</span>
                    </a>
                    <a href="#" id="retryAdvisorBtn" target="_blank" class="btn-scholar-advisor" style="width:100%; justify-content:center; padding:13px 20px; font-size:14px; font-weight:750; border-radius:12px; background:#25D366; color:#ffffff; text-decoration:none; display:inline-flex; align-items:center; gap:8px; box-shadow:0 4px 14px rgba(37,211,102,0.28);">
                        <i class="fa-brands fa-whatsapp" style="font-size:19px;"></i>
                        <span>Talk to Academic Advisor</span>
                    </a>
                </div>
            </div>
        </div>

    </div>
</div>

{{-- Modal Styles with Shining Cards & #ff5532 Palette --}}
<style>
.scholar-modal-overlay {
    position: fixed;
    inset: 0;
    z-index: 999999;
    background: rgba(15, 23, 42, 0.78);
    backdrop-filter: blur(8px);
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 16px;
    animation: scholarFadeIn 0.25s ease-out;
}
@keyframes scholarFadeIn {
    from { opacity: 0; }
    to { opacity: 1; }
}

.scholar-modal-card {
    background: #ffffff;
    border: 1.5px solid rgba(255, 85, 50, 0.22);
    border-radius: 24px;
    width: 100%;
    max-width: 660px;
    max-height: 92vh;
    overflow-y: auto;
    box-shadow: 0 25px 60px -15px rgba(255, 85, 50, 0.2), 0 20px 40px -20px rgba(15, 23, 42, 0.25);
    position: relative;
    padding: 34px 30px;
    animation: scholarPop 0.25s cubic-bezier(0.16, 1, 0.3, 1);
    font-family: 'Poppins', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
    box-sizing: border-box;
}
@keyframes scholarPop {
    from { transform: scale(0.94) translateY(12px); opacity: 0; }
    to { transform: scale(1) translateY(0); opacity: 1; }
}

.scholar-modal-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 4px;
    background: linear-gradient(90deg, #ff5532 0%, #ff8c42 50%, #ff5532 100%);
    background-size: 200% 100%;
    animation: scholarBarShine 3s infinite linear;
}
@keyframes scholarBarShine {
    0% { background-position: -200% 0; }
    100% { background-position: 200% 0; }
}

.scholar-modal-close {
    position: absolute;
    top: 18px;
    right: 18px;
    width: 34px;
    height: 34px;
    border-radius: 50%;
    border: 1px solid #e2e8f0;
    background: #f8fafc;
    color: #64748b;
    font-size: 15px;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    transition: all 0.2s;
    z-index: 10;
}
.scholar-modal-close:hover {
    background: #fee2e2;
    color: #ef4444;
    border-color: #fca5a5;
    transform: rotate(90deg);
}

.scholar-hero-pill {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    padding: 6px 14px;
    border-radius: 999px;
    background: #fff5f0;
    border: 1px solid #fed7aa;
    color: #ff5532;
    font-size: 12px;
    font-weight: 750;
    text-transform: uppercase;
    letter-spacing: 0.05em;
    margin-bottom: 14px;
}
.scholar-modal-heading {
    font-size: 24px;
    font-weight: 850;
    color: #0f172a;
    line-height: 1.25;
    margin: 0 0 16px;
    letter-spacing: -0.02em;
}
.scholar-highlight {
    background: linear-gradient(135deg, #ff5532 0%, #ff8c42 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
}

.scholar-advantage-card {
    background: linear-gradient(135deg, #fff7ed 0%, #fffbf5 100%);
    border: 1.5px solid #fed7aa;
    border-radius: 16px;
    padding: 16px 20px;
    display: flex;
    align-items: center;
    gap: 18px;
    margin-bottom: 18px;
    box-shadow: 0 4px 14px rgba(255, 85, 50, 0.08);
}
.advantage-badge {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    background: #ff5532;
    color: #ffffff;
    padding: 10px 14px;
    border-radius: 12px;
    box-shadow: 0 4px 12px rgba(255, 85, 50, 0.35);
    flex-shrink: 0;
}
.advantage-badge .disc-num {
    font-size: 22px;
    font-weight: 900;
    line-height: 1;
}
.advantage-badge .disc-lbl {
    font-size: 9.5px;
    font-weight: 800;
    letter-spacing: 0.04em;
    margin-top: 2px;
}
.advantage-copy h4 {
    font-size: 15px;
    font-weight: 800;
    color: #0f172a;
    margin: 0 0 4px;
}
.advantage-copy p {
    font-size: 12.5px;
    color: #475569;
    line-height: 1.45;
    margin: 0;
}

.scholar-course-pill {
    display: flex;
    align-items: center;
    gap: 8px;
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    padding: 9px 14px;
    border-radius: 10px;
    font-size: 13px;
    color: #475569;
    margin-bottom: 22px;
}
.scholar-course-pill .pill-dot {
    width: 8px;
    height: 8px;
    border-radius: 50%;
    background: #ff5532;
}

.scholar-decision-actions {
    display: flex;
    flex-direction: column;
    gap: 10px;
    margin-bottom: 16px;
}
.btn-scholar-primary {
    background: linear-gradient(135deg, #ff5532 0%, #e03e1b 100%);
    color: #ffffff;
    border: none;
    border-radius: 12px;
    padding: 14px 22px;
    font-size: 14.5px;
    font-weight: 800;
    cursor: pointer;
    font-family: inherit;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 9px;
    box-shadow: 0 6px 20px rgba(255, 85, 50, 0.35);
    transition: all 0.2s;
}
.btn-scholar-primary:hover {
    transform: translateY(-1px);
    box-shadow: 0 8px 24px rgba(255, 85, 50, 0.45);
}
.btn-scholar-secondary {
    background: #ffffff;
    color: #64748b;
    border: 1.5px solid #e2e8f0;
    border-radius: 12px;
    padding: 12px 20px;
    font-size: 13.5px;
    font-weight: 700;
    cursor: pointer;
    font-family: inherit;
    transition: all 0.2s;
}
.btn-scholar-secondary:hover {
    background: #f8fafc;
    color: #0f172a;
    border-color: #cbd5e1;
}
.scholar-guarantee-note {
    text-align: center;
    font-size: 11.5px;
    color: #94a3b8;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
}

/* Quiz UI */
.quiz-top-bar {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 12px;
}
.quiz-progress-meta {
    display: flex;
    align-items: center;
    gap: 8px;
}
.quiz-badge-track {
    background: #fff5f0;
    color: #ff5532;
    padding: 4px 10px;
    border-radius: 6px;
    font-size: 11.5px;
    font-weight: 750;
}
.quiz-step-counter {
    font-size: 13px;
    color: #475569;
    font-weight: 700;
}
.quiz-timer-box {
    display: flex;
    align-items: center;
    gap: 6px;
    background: #fef2f2;
    color: #ef4444;
    padding: 4px 10px;
    border-radius: 8px;
    font-size: 12.5px;
    font-weight: 800;
}
.quiz-progress-track {
    width: 100%;
    height: 6px;
    background: #f1f5f9;
    border-radius: 99px;
    overflow: hidden;
    margin-bottom: 18px;
}
.quiz-progress-fill {
    height: 100%;
    background: linear-gradient(90deg, #ff5532 0%, #ff8c42 100%);
    border-radius: 99px;
    transition: width 0.3s ease;
}
.quiz-student-strip {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 10px;
    margin-bottom: 16px;
}
.quiz-input-compact {
    width: 100%;
    height: 38px;
    padding: 0 12px;
    border: 1px solid #e2e8f0;
    background: #f8fafc;
    border-radius: 8px;
    font-size: 12px;
    font-family: inherit;
    outline: none;
    box-sizing: border-box;
}
.quiz-input-compact:focus {
    border-color: #ff5532;
    background: #ffffff;
}
.quiz-question-box {
    background: #ffffff;
    border: 1.5px solid #edf2f7;
    border-radius: 16px;
    padding: 20px;
    margin-bottom: 18px;
    box-shadow: 0 4px 14px rgba(15, 23, 42, 0.03);
    text-align: left !important;
}
.quiz-question-text {
    font-size: 15px;
    font-weight: 750;
    color: #0f172a;
    line-height: 1.45;
    margin: 0 0 16px;
    text-align: left !important;
}
.quiz-options-list {
    display: flex;
    flex-direction: column;
    gap: 10px;
    text-align: left !important;
}
.quiz-option-card {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 11px 14px;
    border: 1.5px solid #e2e8f0;
    border-radius: 12px;
    background: #f8fafc;
    cursor: pointer;
    transition: all 0.2s ease;
    user-select: none;
    text-align: left !important;
}
.quiz-option-card:hover {
    background: #fff8f6;
    border-color: rgba(255, 85, 50, 0.4);
}
.quiz-option-card.selected {
    background: #fff0eb;
    border-color: #ff5532;
    box-shadow: 0 0 0 2px rgba(255, 85, 50, 0.15);
}
.quiz-option-bullet {
    width: 22px;
    height: 22px;
    border-radius: 50%;
    border: 2px solid #cbd5e1;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 11px;
    font-weight: 800;
    color: #64748b;
    flex-shrink: 0;
    transition: all 0.2s;
}
.quiz-option-card.selected .quiz-option-bullet {
    border-color: #ff5532;
    background: #ff5532;
    color: #ffffff;
}
.quiz-option-label {
    font-size: 13.5px;
    color: #334155;
    font-weight: 600;
    line-height: 1.4;
    text-align: left !important;
}
.quiz-nav-row {
    display: flex;
    align-items: center;
    gap: 10px;
}
.quiz-btn-nav {
    padding: 9px 16px;
    border-radius: 10px;
    font-size: 13px;
    font-weight: 700;
    cursor: pointer;
    font-family: inherit;
    border: 1px solid #cbd5e1;
    background: #ffffff;
    color: #475569;
    transition: all 0.2s;
}
.quiz-btn-nav:hover:not(:disabled) {
    background: #f1f5f9;
}
.quiz-btn-nav:disabled {
    opacity: 0.5;
    cursor: not-allowed;
}
.quiz-btn-nav.primary {
    background: #ff5532;
    color: #ffffff;
    border-color: #ff5532;
}
.quiz-btn-nav.primary:hover {
    background: #e03e1b;
}
.quiz-btn-submit {
    background: linear-gradient(135deg, #10b981 0%, #059669 100%);
    color: #ffffff;
    border: none;
    border-radius: 10px;
    padding: 10px 18px;
    font-size: 13.5px;
    font-weight: 800;
    cursor: pointer;
    font-family: inherit;
    display: inline-flex;
    align-items: center;
    gap: 7px;
    box-shadow: 0 4px 14px rgba(16, 185, 129, 0.35);
    transition: all 0.2s;
}
.quiz-btn-submit:hover {
    transform: translateY(-1px);
    box-shadow: 0 6px 18px rgba(16, 185, 129, 0.45);
}

/* Results Step Styles */
.scholar-celebrate-icon {
    width: 68px;
    height: 68px;
    border-radius: 50%;
    background: linear-gradient(135deg, #fbbf24 0%, #f59e0b 100%);
    color: #ffffff;
    font-size: 28px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 14px;
    box-shadow: 0 8px 24px rgba(245, 158, 11, 0.35);
}
.scholar-merit-badge {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    background: #ecfdf5;
    color: #065f46;
    border: 1px solid #a7f3d0;
    padding: 4px 12px;
    border-radius: 999px;
    font-size: 11.5px;
    font-weight: 800;
    text-transform: uppercase;
    letter-spacing: 0.04em;
    margin-bottom: 10px;
}
.scholar-result-title {
    font-size: 22px;
    font-weight: 850;
    color: #0f172a;
    margin: 0 0 6px;
}
.scholar-result-desc {
    font-size: 13px;
    color: #475569;
    line-height: 1.5;
    margin: 0 0 18px;
}
.scholar-coupon-launch-card {
    background: linear-gradient(135deg, #fffbeb 0%, #fff7ed 100%);
    border: 2px dashed #f59e0b;
    border-radius: 16px;
    padding: 16px 20px;
    margin-bottom: 10px;
}
.coupon-top-meta {
    display: flex;
    align-items: center;
    justify-content: space-between;
    font-size: 11px;
    font-weight: 800;
    color: #92400e;
    letter-spacing: 0.04em;
    margin-bottom: 8px;
}
.coupon-validity-tag {
    color: #16a34a;
}
.coupon-code-row {
    display: flex;
    align-items: center;
    justify-content: space-between;
    background: #ffffff;
    border: 1.5px solid #fde68a;
    border-radius: 10px;
    padding: 8px 14px;
    margin-bottom: 8px;
}
.coupon-code-display {
    font-size: 22px;
    font-weight: 900;
    letter-spacing: 0.08em;
    color: #b45309;
    font-family: monospace;
}
.btn-copy-coupon {
    background: #ff5532;
    color: #ffffff;
    border: none;
    border-radius: 6px;
    padding: 6px 12px;
    font-size: 11.5px;
    font-weight: 750;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    gap: 5px;
    transition: all 0.2s;
}
.btn-copy-coupon:hover {
    background: #e03e1b;
}
.price-drop-indicator {
    font-size: 12px;
    color: #059669;
    font-weight: 700;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
}
</style>

<script>
(function() {
    let currentCourseSlug = 'full-stack-dev-with-ai';
    let currentCourseTitle = 'Full-Stack Web & Next.js Professional Track';
    let currentDirectUrl = '/lms/checkout/full-stack-dev-with-ai';
    let currentCourseId = null;

    let currentQuestions = [];
    let currentQuestionIndex = 0;
    let selectedAnswers = [];
    let timerSeconds = 1500; // 25 minutes for 25 questions
    let timerInterval = null;
    let generatedCoupon = 'SCHOLAR30';

    // 25 Intermediate-level questions per track
    const QUESTION_BANKS = {
    "web": [
        {
            "q": "In modern React, what is the primary benefit of the Reconciliation algorithm (Virtual DOM diffing)?",
            "options": [
                "It rewrites raw CSS styles on every frame",
                "It computes minimal DOM tree mutations, avoiding expensive full page re-renders",
                "It compiles JSX directly into machine code",
                "It automatically creates SQL tables in the browser"
            ],
            "correct": 1
        },
        {
            "q": "In Next.js 15 App Router, what happens by default when a component is defined without 'use client'?",
            "options": [
                "It executes exclusively as a React Server Component (RSC), delivering zero client-side JS bundle",
                "It triggers a hydration mismatch error",
                "It renders as a client-side single page app component",
                "It disables server caching"
            ],
            "correct": 0
        },
        {
            "q": "What is the key advantage of indexing a PostgreSQL or MySQL column (e.g. B-Tree index)?",
            "options": [
                "It encrypts passwords automatically",
                "It changes lookup complexity from full table scan O(N) to logarithmic O(log N)",
                "It prevents database backups from running",
                "It eliminates the need for foreign keys"
            ],
            "correct": 1
        },
        {
            "q": "In JavaScript, what is the execution order of synchronous code, Microtasks (Promises), and Macrotasks (setTimeout)?",
            "options": [
                "setTimeout -> Promises -> Synchronous code",
                "Synchronous code -> Microtasks (Promises) -> Macrotasks (setTimeout)",
                "Microtasks -> Macrotasks -> Synchronous code",
                "All execute concurrently on separate CPU cores"
            ],
            "correct": 1
        },
        {
            "q": "When securing a modern web application against XSS (Cross-Site Scripting), which practice is critical?",
            "options": [
                "Disabling HTTPS encryption",
                "Storing JWT tokens in localStorage without sanitizing user input",
                "Using HttpOnly Secure SameSite cookies and context-aware HTML entity escaping",
                "Allowing arbitrary inline script evaluation"
            ],
            "correct": 2
        },
        {
            "q": "What is the main architectural difference between CSS Flexbox and CSS Grid?",
            "options": [
                "Flexbox is designed for 1-dimensional layouts (row or column), while Grid is designed for 2-dimensional layouts (rows and columns simultaneously)",
                "Grid only works on mobile devices",
                "Flexbox requires JavaScript to calculate pixel widths",
                "Grid does not support gap properties"
            ],
            "correct": 0
        },
        {
            "q": "In JavaScript, how does a closure function retain access to variables?",
            "options": [
                "By cloning all variables to global window object",
                "By retaining a reference to its outer (lexical) scope environment even after the outer function has returned",
                "By saving state into the browser's IndexedDB storage",
                "Through asynchronous worker threads"
            ],
            "correct": 1
        },
        {
            "q": "According to REST architectural standards, which of the following HTTP methods is NOT idempotent?",
            "options": [
                "GET",
                "PUT",
                "DELETE",
                "POST"
            ],
            "correct": 3
        },
        {
            "q": "In relational databases, which ACID transaction isolation level prevents 'Dirty Reads' but may still permit 'Non-Repeatable Reads'?",
            "options": [
                "Read Uncommitted",
                "Read Committed",
                "Serializable",
                "Repeatable Read"
            ],
            "correct": 1
        },
        {
            "q": "In React, when does the cleanup function returned inside a useEffect hook execute?",
            "options": [
                "Before the component unmounts and before re-running the effect on dependency change",
                "Only once when the page reloads",
                "Synchronously before the initial render",
                "Inside the browser background web worker"
            ],
            "correct": 0
        },
        {
            "q": "In JSON Web Token (JWT) architecture, what is the purpose of the third segment (Signature)?",
            "options": [
                "To encrypt the payload so client cannot read it",
                "To verify the authenticity of the token and ensure it has not been tampered with in transit",
                "To compress the payload size",
                "To store database user passwords"
            ],
            "correct": 1
        },
        {
            "q": "What triggers a browser to send a Cross-Origin Resource Sharing (CORS) preflight OPTIONS request?",
            "options": [
                "Any HTTP GET request",
                "Requests with custom headers (e.g. Authorization) or non-standard Content-Types (e.g. application/json)",
                "Requests sent via HTTPS only",
                "Requests made inside an iframe"
            ],
            "correct": 1
        },
        {
            "q": "In Git version control, what distinguishes 'git rebase' from 'git merge'?",
            "options": [
                "Merge rewrites project history; Rebase preserves history verbatim",
                "Rebase reapplies commits on top of another base tip, creating a linear project history",
                "Merge deletes the remote repository",
                "Rebase can only be used on GitHub Enterprise"
            ],
            "correct": 1
        },
        {
            "q": "In TypeScript, what does the utility type Partial<T> achieve?",
            "options": [
                "It makes all properties of type T optional",
                "It makes all properties of type T readonly",
                "It extracts only string keys from type T",
                "It excludes null and undefined from type T"
            ],
            "correct": 0
        },
        {
            "q": "In Node.js, how does the event loop handle asynchronous I/O operations without blocking the main JavaScript thread?",
            "options": [
                "By offloading intensive I/O to libuv thread pool and operating system asynchronous mechanisms",
                "By spawning a new V8 process for every incoming request",
                "By converting code into PHP bytecode",
                "By executing all file reads synchronously"
            ],
            "correct": 0
        },
        {
            "q": "In high-throughput systems, what is the 'Cache-Aside' (Lazy Loading) pattern with Redis?",
            "options": [
                "Application first checks cache; if miss, reads database, writes into cache, and returns data",
                "Database automatically updates Redis via hardware triggers",
                "Redis intercepts all client DNS requests",
                "Cache data is permanently stored on optical disk"
            ],
            "correct": 0
        },
        {
            "q": "In CSS specificity calculation, which selector rule takes highest precedence (excluding !important)?",
            "options": [
                "Inline style attribute on the HTML element",
                "ID selector (#main-card)",
                "Class selector (.btn-primary)",
                "Universal selector (*)"
            ],
            "correct": 0
        },
        {
            "q": "What is the primary network advantage of WebSockets over traditional HTTP Short Polling?",
            "options": [
                "Full-duplex bi-directional communication over a single persistent TCP socket with minimal header overhead",
                "WebSockets can only transmit plain text strings",
                "WebSockets do not require an IP address",
                "WebSockets bypass browser security completely"
            ],
            "correct": 0
        },
        {
            "q": "In SQL, what is the difference between an INNER JOIN and a LEFT OUTER JOIN?",
            "options": [
                "INNER JOIN returns only matching rows from both tables; LEFT JOIN returns all rows from left table plus matching rows from right table",
                "LEFT JOIN removes all duplicate primary keys",
                "INNER JOIN requires NoSQL databases",
                "LEFT JOIN deletes unmatched rows from storage"
            ],
            "correct": 0
        },
        {
            "q": "Why would you use React's useCallback hook?",
            "options": [
                "To cache a calculated numeric value between renders",
                "To memoize a callback function instance between renders, preventing unnecessary child re-renders",
                "To fetch data immediately from a remote GraphQL endpoint",
                "To register a service worker"
            ],
            "correct": 1
        },
        {
            "q": "What major optimization does HTTP/2 introduce compared to HTTP/1.1?",
            "options": [
                "Multiplexing multiple requests and responses concurrently over a single TCP connection",
                "Removal of all SSL certificates",
                "Replacing HTML with binary JSON",
                "Disabling browser caching entirely"
            ],
            "correct": 0
        },
        {
            "q": "How does a Docker container differ fundamentally from a traditional Virtual Machine (VM)?",
            "options": [
                "Containers share the host OS kernel and isolate at process level, while VMs run full guest operating systems on a hypervisor",
                "Containers require hypervisor hardware virtualization",
                "VMs have smaller image footprints than containers",
                "Docker only runs on Windows 98"
            ],
            "correct": 0
        },
        {
            "q": "How does the SameSite=Strict cookie attribute safeguard against Cross-Site Request Forgery (CSRF)?",
            "options": [
                "The browser never sends the cookie in cross-site requests, preventing third-party malicious sites from forging authenticated actions",
                "It encrypts the database user table",
                "It blocks search engines from crawling the site",
                "It turns off cookie expiration"
            ],
            "correct": 0
        },
        {
            "q": "In Google Core Web Vitals, what does Cumulative Layout Shift (CLS) measure?",
            "options": [
                "Visual stability and unexpected layout shifts of visible elements during page load",
                "Network download speed of video files",
                "Server time to generate the first byte of HTML",
                "The time taken to execute third-party JavaScript"
            ],
            "correct": 0
        },
        {
            "q": "In scalable microservice architecture, why are message queues (like RabbitMQ or Kafka) utilized?",
            "options": [
                "To decouple services asynchronously and smooth out traffic spikes through resilient message brokering",
                "To replace relational databases completely",
                "To compile TypeScript to C++",
                "To prevent API rate limiting on the client side"
            ],
            "correct": 0
        }
    ],
    "data": [
        {
            "q": "In SQL, what is the primary purpose of a Window Function (e.g. ROW_NUMBER() OVER(PARTITION BY...))?",
            "options": [
                "To drop duplicate tables automatically",
                "To compute aggregations across rows while retaining individual row-level identity",
                "To create a foreign key constraint",
                "To convert tabular data into audio"
            ],
            "correct": 1
        },
        {
            "q": "When dealing with skewed data distributions in Pandas, which metric is most resilient to extreme outliers?",
            "options": [
                "Arithmetic Mean",
                "Median (50th percentile)",
                "Standard Deviation",
                "Variance"
            ],
            "correct": 1
        },
        {
            "q": "In Machine Learning classification, what does high Recall indicate?",
            "options": [
                "The model minimizes false negatives (catches almost all positive cases)",
                "The model has zero false positives",
                "The model is overfitting to test labels",
                "The model only works on small datasets"
            ],
            "correct": 0
        },
        {
            "q": "What technique is most commonly used to prevent overfitting in decision tree models?",
            "options": [
                "Pruning and limiting maximum tree depth (max_depth)",
                "Removing all training validation splits",
                "Increasing the learning rate to 100",
                "Duplicating rows infinitely"
            ],
            "correct": 0
        },
        {
            "q": "In Power BI or Tableau, what is the key difference between a Calculated Column and a Measure?",
            "options": [
                "Measures are evaluated dynamically in filter context; Calculated Columns are computed row-by-row into memory",
                "Calculated columns only work on text fields",
                "Measures can only be created with Python",
                "There is no difference"
            ],
            "correct": 0
        },
        {
            "q": "What distinguishes Supervised Learning from Unsupervised Learning?",
            "options": [
                "Supervised learning trains models on labeled ground-truth targets, while unsupervised learning discovers inherent patterns in unlabeled data",
                "Supervised learning does not use algorithms",
                "Unsupervised learning requires continuous human supervision",
                "Supervised learning only processes audio files"
            ],
            "correct": 0
        },
        {
            "q": "In Python, how does a generator function using 'yield' optimize memory usage?",
            "options": [
                "It generates items lazily on demand rather than storing the entire dataset in RAM simultaneously",
                "It saves all data into temporary text files",
                "It compresses data using gzip automatically",
                "It converts variables to 8-bit integers"
            ],
            "correct": 0
        },
        {
            "q": "In an evaluation confusion matrix, how is the F1-Score mathematically calculated?",
            "options": [
                "Harmonic mean of Precision and Recall: 2 * (Precision * Recall) / (Precision + Recall)",
                "Arithmetic mean of True Positives and False Negatives",
                "Accuracy divided by total sample count",
                "Sum of True Positives and True Negatives"
            ],
            "correct": 0
        },
        {
            "q": "Why are vectorized operations in NumPy significantly faster than native Python for-loops?",
            "options": [
                "NumPy executes computations via pre-compiled C code using contiguous memory buffers and SIMD CPU vectorization",
                "NumPy runs computations on remote cloud servers",
                "NumPy skips mathematical verification",
                "Python for-loops are limited to 10 iterations per second"
            ],
            "correct": 0
        },
        {
            "q": "According to the Empirical Rule for a Gaussian (Normal) Distribution, approximately what percentage of data falls within 2 standard deviations (μ ± 2σ)?",
            "options": [
                "68%",
                "95%",
                "99.7%",
                "50%"
            ],
            "correct": 1
        },
        {
            "q": "What is the mathematical goal of Standardization (Z-score scaling) of features?",
            "options": [
                "Rescaling features so they have a mean of 0 and a standard deviation of 1",
                "Compressing values strictly into a [0, 1] range",
                "Removing missing values from rows",
                "Converting continuous values into categorical labels"
            ],
            "correct": 0
        },
        {
            "q": "What is the primary benefit of K-Fold Cross Validation over a single train-test split?",
            "options": [
                "It provides a more reliable estimate of model generalizability across multiple folds, mitigating sampling bias",
                "It speeds up model training by 10x",
                "It eliminates the need for test datasets",
                "It removes hyperparameter tuning"
            ],
            "correct": 0
        },
        {
            "q": "How does Random Forest reduce model variance compared to an individual Decision Tree?",
            "options": [
                "By aggregating predictions from an ensemble of diverse trees trained on bootstrap samples and random feature subsets (Bagging)",
                "By running on GPU clusters only",
                "By turning decision trees into linear regression",
                "By pruning every leaf node"
            ],
            "correct": 0
        },
        {
            "q": "In Gradient Descent optimization, what happens if the learning rate (alpha) is set excessively high?",
            "options": [
                "The algorithm may overshoot the local/global minimum and diverge rather than converging",
                "Training converges in exactly 1 epoch",
                "The loss function drops to zero immediately",
                "Parameters remain completely unchanged"
            ],
            "correct": 0
        },
        {
            "q": "In SQL query execution, how does HAVING differ from WHERE?",
            "options": [
                "WHERE filters rows before aggregation; HAVING filters aggregated groups after GROUP BY",
                "HAVING is only used for sorting results",
                "WHERE only works on numeric columns",
                "HAVING cannot be used with COUNT() or SUM()"
            ],
            "correct": 0
        },
        {
            "q": "What is the core objective of Principal Component Analysis (PCA)?",
            "options": [
                "Dimensionality reduction while capturing maximum variance along orthogonal principal axes",
                "Clustering data points into k groups",
                "Encrypting tabular data",
                "Imputing missing values with medians"
            ],
            "correct": 0
        },
        {
            "q": "In Logistic Regression, what is the output of the Sigmoid function σ(z)?",
            "options": [
                "A probability value between 0 and 1 representing the likelihood of class membership",
                "A continuous unbounded real number from -∞ to +∞",
                "A discrete integer between 1 and 100",
                "A binary string"
            ],
            "correct": 0
        },
        {
            "q": "When preparing nominal categorical variables for linear models, why is One-Hot Encoding preferred over Label Encoding?",
            "options": [
                "It avoids falsely implying an ordinal or numerical ranking relationship between distinct categories",
                "It reduces the number of columns in the dataset",
                "It speeds up database indexing",
                "It converts text into UTF-32"
            ],
            "correct": 0
        },
        {
            "q": "In Time Series analysis, what does Stationarity mean?",
            "options": [
                "Statistical properties such as mean, variance, and autocorrelation remain constant over time",
                "The series has constant upward exponential growth",
                "The series contains zero noise",
                "The series data is collected at a fixed physical location"
            ],
            "correct": 0
        },
        {
            "q": "During deep learning training, what is the clearest symptom of overfitting?",
            "options": [
                "Training loss continues to decrease while Validation loss begins to increase",
                "Both training and validation loss decrease steadily",
                "The GPU runs at 100% capacity",
                "The batch size changes dynamically"
            ],
            "correct": 0
        },
        {
            "q": "In A/B hypothesis testing, what does a p-value less than alpha (p < 0.05) indicate?",
            "options": [
                "Statistically significant evidence to reject the Null Hypothesis in favor of the Alternative Hypothesis",
                "The experiment is flawed and must be restarted",
                "Both variants performed identically",
                "5% of the data was corrupted"
            ],
            "correct": 0
        },
        {
            "q": "When handling Missing Completely at Random (MCAR) data, which technique imputes values based on similar neighboring records?",
            "options": [
                "K-Nearest Neighbors (KNN) Imputation",
                "Mean imputation across all columns",
                "Dropping all columns with more than 1% nulls",
                "Filling with zeros"
            ],
            "correct": 0
        },
        {
            "q": "In Convolutional Neural Networks (CNNs), what is the function of a Pooling layer (e.g. Max Pooling)?",
            "options": [
                "Downsampling spatial feature dimensions to reduce parameter count and achieve translation invariance",
                "Normalizing pixel brightness",
                "Generating synthetic image noise",
                "Connecting directly to softmax output"
            ],
            "correct": 0
        },
        {
            "q": "In Transformer neural network architecture (like GPT or BERT), what does the Self-Attention mechanism compute?",
            "options": [
                "Dynamic contextual relationships and weighted importance between all tokens in a sequence simultaneously",
                "Fixed recurrent states from left to right sequentially",
                "Word character count frequencies",
                "Hardware clock cycles"
            ],
            "correct": 0
        },
        {
            "q": "In Business Analytics, what is the primary insight provided by a Cohort Retention Analysis?",
            "options": [
                "Tracking how engagement, retention, and churn evolve over time for groups of users who joined in the same time period",
                "Measuring overall website traffic today",
                "Calculating annual depreciation of server hardware",
                "Estimating marketing ad spend"
            ],
            "correct": 0
        }
    ],
    "security": [
        {
            "q": "Which technique is the most effective defense against SQL Injection vulnerabilities?",
            "options": [
                "Client-side input length checking only",
                "Parameterized queries / Prepared Statements with ORM binding",
                "Replacing spaces with underscores",
                "Using HTTP GET instead of POST"
            ],
            "correct": 1
        },
        {
            "q": "In modern cryptography, why is salting passwords before hashing (e.g. bcrypt/Argon2) critical?",
            "options": [
                "It defeats precomputed Rainbow Table attacks and ensures identical passwords have distinct hashes",
                "It makes hashes shorter in character count",
                "It allows passwords to be decrypted back into plain text",
                "It speeds up hash computation"
            ],
            "correct": 0
        },
        {
            "q": "What is the primary role of a Content Security Policy (CSP) HTTP header?",
            "options": [
                "To control which sources and scripts can execute in the browser, preventing XSS and injection",
                "To compress images before download",
                "To speed up SQL queries",
                "To bypass CORS restrictions"
            ],
            "correct": 0
        },
        {
            "q": "What is the core principle of a Zero Trust Architecture in enterprise networks?",
            "options": [
                "Never trust, always verify every request regardless of origin or perimeter",
                "Trust all internal corporate WiFi traffic",
                "Disable two-factor authentication for administrators",
                "Use one shared password across services"
            ],
            "correct": 0
        },
        {
            "q": "In network security, what does a SYN flood attack attempt to exhaust on the target server?",
            "options": [
                "Disk storage space",
                "The TCP connection backlog queue (state table)",
                "The domain name registration",
                "The server's physical power supply"
            ],
            "correct": 1
        },
        {
            "q": "In the OSI 7-Layer model, at which layer do IP routing and packet fragmentation occur?",
            "options": [
                "Layer 2 - Data Link Layer",
                "Layer 3 - Network Layer",
                "Layer 4 - Transport Layer",
                "Layer 7 - Application Layer"
            ],
            "correct": 1
        },
        {
            "q": "What is the fundamental difference between Symmetric and Asymmetric encryption?",
            "options": [
                "Symmetric uses the same secret key for encryption and decryption; Asymmetric uses a public/private key pair",
                "Asymmetric encryption cannot encrypt files over 1KB",
                "Symmetric encryption does not require keys",
                "Asymmetric encryption is obsolete"
            ],
            "correct": 0
        },
        {
            "q": "In Public Key Infrastructure (PKI), what verifies that an SSL/TLS certificate was not revoked by the Certificate Authority (CA)?",
            "options": [
                "Online Certificate Status Protocol (OCSP) and Certificate Revocation Lists (CRL)",
                "Domain WHOIS record",
                "Client browser history",
                "DNS MX records"
            ],
            "correct": 0
        },
        {
            "q": "In Cross-Site Request Forgery (CSRF), how does an attacker exploit a victim's session?",
            "options": [
                "By tricking the victim's authenticated browser into executing unwanted state-changing actions on a trusted site",
                "By guessing the victim's master database password",
                "By stealing the victim's physical laptop",
                "By listening on unencrypted Bluetooth signals"
            ],
            "correct": 0
        },
        {
            "q": "In Linux file permissions, what access does octal mode 755 represent?",
            "options": [
                "Owner: Read/Write/Execute (rwx); Group & Others: Read/Execute (r-x)",
                "Everyone has full Write permissions",
                "Only root can access the file",
                "Owner: Read only; Others: Execute"
            ],
            "correct": 0
        },
        {
            "q": "What is the stealth advantage of an Nmap TCP SYN scan (-sS) over a full TCP Connect scan (-sT)?",
            "options": [
                "It sends a SYN packet and resets (RST) upon receiving SYN/ACK, never completing the full 3-way handshake and rarely logging as an application connection",
                "It bypasses all physical fiber optic cables",
                "It turns off the target router",
                "It operates exclusively on UDP"
            ],
            "correct": 0
        },
        {
            "q": "In Linux privilege escalation, what dangerous capability does an improperly configured SUID bit on a binary grant?",
            "options": [
                "It allows unprivileged users to execute the program with the permissions of the file owner (often root)",
                "It deletes the user account immediately",
                "It exposes the kernel source code online",
                "It opens port 80 to the public"
            ],
            "correct": 0
        },
        {
            "q": "What is the primary mechanism of an ARP Spoofing attack on a Local Area Network?",
            "options": [
                "Broadcasting falsified ARP messages to associate the attacker's MAC address with the default gateway's IP address (Man-in-the-Middle)",
                "Cracking the WPA2 handshake password",
                "Flooding DNS root servers",
                "Overwriting BIOS firmware"
            ],
            "correct": 0
        },
        {
            "q": "According to ethical hacking methodology, what is the correct chronological sequence of penetration testing phases?",
            "options": [
                "Reconnaissance -> Scanning & Enumeration -> Exploitation -> Post-Exploitation -> Reporting",
                "Exploitation -> Reconnaissance -> Reporting -> Scanning",
                "Reporting -> Exploitation -> Scanning -> Reconnaissance",
                "Scanning -> Reporting -> Exploitation -> Reconnaissance"
            ],
            "correct": 0
        },
        {
            "q": "How does DNSSEC (Domain Name System Security Extensions) protect users from DNS Cache Poisoning?",
            "options": [
                "By cryptographically signing DNS records using public-key cryptography to verify data origin and integrity",
                "By blocking all .com domains",
                "By routing DNS queries through satellite networks",
                "By replacing DNS with plain IP addresses"
            ],
            "correct": 0
        },
        {
            "q": "What distinguishes a Reverse Shell from a Bind Shell in penetration testing?",
            "options": [
                "A reverse shell instructs the compromised target to initiate the connection back out to the attacker's listener, bypassing inbound firewall rules",
                "A reverse shell requires administrative privileges on the router",
                "A bind shell connects to an external cloud database",
                "They are completely identical"
            ],
            "correct": 0
        },
        {
            "q": "What is the primary role of a Web Application Firewall (WAF)?",
            "options": [
                "Inspecting Layer 7 HTTP/HTTPS traffic to filter out known web application attack payloads like SQLi, XSS, and LFI",
                "Encrypting hard drives on web servers",
                "Managing DNS load balancing",
                "Compiling PHP into assembly code"
            ],
            "correct": 0
        },
        {
            "q": "In C/C++ development, which function is notoriously unsafe because it copies memory buffers without bounds checking?",
            "options": [
                "strcpy()",
                "strncpy()",
                "snprintf()",
                "malloc()"
            ],
            "correct": 0
        },
        {
            "q": "In enterprise identity management, what makes FIDO2 / WebAuthn hardware security keys immune to conventional phishing attacks?",
            "options": [
                "The browser cryptographically binds the public key credential to the specific origin URL, refusing to sign authentication challenges on spoofed phishing domains",
                "They transmit passwords via Bluetooth",
                "They require continuous GPS tracking",
                "They store passwords on the client's desktop"
            ],
            "correct": 0
        },
        {
            "q": "In NIST Cybersecurity Incident Response guidelines, which phase immediately follows Incident Detection & Analysis?",
            "options": [
                "Containment, Eradication, and Recovery",
                "Post-Incident Activity",
                "Preparation",
                "Public Press Release"
            ],
            "correct": 0
        },
        {
            "q": "What is the 3-2-1 backup strategy recommended to survive enterprise ransomware attacks?",
            "options": [
                "3 copies of data, on 2 different media types, with 1 copy stored securely offsite/air-gapped and immutable",
                "3 passwords, 2 administrators, 1 cloud provider",
                "3 servers, 2 routers, 1 firewall",
                "Backup every 3 hours, for 2 days, on 1 USB drive"
            ],
            "correct": 0
        },
        {
            "q": "Why are MD5 and SHA-1 no longer considered cryptographically secure for digital signatures?",
            "options": [
                "Practical collision vulnerabilities have been proven where distinct inputs produce identical hash outputs",
                "They are limited to 8-bit processors",
                "They can be converted back to clear text without keys",
                "They were banned by the W3C"
            ],
            "correct": 0
        },
        {
            "q": "What is the central function of a SIEM (Security Information and Event Management) platform?",
            "options": [
                "Aggregating, normalizing, and correlating security logs across diverse infrastructure to detect threats in real-time",
                "Backing up user email attachments",
                "Running automated vulnerability scans on web apps",
                "Managing SSL certificate renewals"
            ],
            "correct": 0
        },
        {
            "q": "In cloud security, what is a common high-risk target in a Server-Side Request Forgery (SSRF) attack on AWS or GCP?",
            "options": [
                "The internal cloud Instance Metadata Service (e.g. http://169.254.169.254) to extract temporary IAM role credentials",
                "The client's local Chrome bookmarks",
                "The router's power supply",
                "The cloud provider's stock ticker"
            ],
            "correct": 0
        },
        {
            "q": "How does a Time-based One-Time Password (TOTP) algorithm (like Google Authenticator) generate 6-digit codes?",
            "options": [
                "By computing an HMAC hash using a shared secret key and the current Unix time interval (typically 30 seconds)",
                "By requesting a random number from an SMS gateway every second",
                "By scanning the user's fingerprint",
                "By hashing the user's email address"
            ],
            "correct": 0
        }
    ],
    "marketing": [
        {
            "q": "In Google SEO, what does a canonical tag (`rel=\"canonical\"`) instruct search crawlers to do?",
            "options": [
                "Identify the master URL when duplicate or parameterized pages exist, consolidating ranking signals",
                "Block the page from being crawled",
                "Automatically translate content to English",
                "Double the page loading speed"
            ],
            "correct": 0
        },
        {
            "q": "Which Core Web Vital measures visual stability by tracking unexpected layout shifts during load?",
            "options": [
                "Largest Contentful Paint (LCP)",
                "Cumulative Layout Shift (CLS)",
                "First Input Delay (FID / INP)",
                "Time to First Byte (TTFB)"
            ],
            "correct": 1
        },
        {
            "q": "In performance advertising (Google Ads / Meta Ads), what is the formula for ROAS?",
            "options": [
                "(Total Revenue Generated from Ads) ÷ (Total Ad Spend)",
                "Ad Spend × Total Clicks",
                "Impressions ÷ Click Through Rate",
                "CPC ÷ Conversion Rate"
            ],
            "correct": 0
        },
        {
            "q": "What is the primary objective of a lookalike audience in Meta Advertising?",
            "options": [
                "Target people who share similar demographics and behavioral traits with existing high-value customers",
                "Target your direct competitors' employees",
                "Spam random users on Instagram",
                "Re-target only users who abandoned checkout"
            ],
            "correct": 0
        },
        {
            "q": "In email marketing deliverability, what do SPF, DKIM, and DMARC records establish?",
            "options": [
                "Cryptographic domain authentication to prevent email spoofing and ensure inbox placement",
                "Automated email design formatting",
                "Higher open rates on holidays",
                "Removal of spam complaints"
            ],
            "correct": 0
        },
        {
            "q": "In Google Ads, what three key factors determine the Quality Score of a keyword?",
            "options": [
                "Expected Click-Through Rate (CTR), Ad Relevance, and Landing Page Experience",
                "Account budget, company age, and logo color",
                "Credit card limit, country code, and bidding frequency",
                "Number of impressions, total keywords in ad group, and page word count"
            ],
            "correct": 0
        },
        {
            "q": "What are the four primary types of Search Intent recognized in modern Search Engine Optimization?",
            "options": [
                "Informational, Navigational, Commercial, and Transactional",
                "Positive, Neutral, Negative, and Viral",
                "Text, Image, Video, and Voice",
                "Short, Medium, Long, and Micro"
            ],
            "correct": 0
        },
        {
            "q": "In Conversion Rate Optimization (CRO), what determines whether an A/B test variant winner is legitimate?",
            "options": [
                "Statistical significance (typically 95%+ confidence level) with sufficient sample size and test duration",
                "Whether the CEO prefers the new design",
                "Running the test for exactly 24 hours",
                "Whichever variant was launched on a Friday"
            ],
            "correct": 0
        },
        {
            "q": "How is Click-Through Rate (CTR) calculated in digital advertising?",
            "options": [
                "(Total Clicks ÷ Total Impressions) × 100",
                "(Total Impressions ÷ Total Clicks) × 100",
                "Total Conversions ÷ Ad Spend",
                "Total Cost Per Click × Total Visits"
            ],
            "correct": 0
        },
        {
            "q": "In SaaS and performance marketing economics, what is widely considered a healthy LTV:CAC ratio?",
            "options": [
                "3:1 (Customer Lifetime Value is 3x Customer Acquisition Cost)",
                "1:5 (CAC is 5x LTV)",
                "0.5:1",
                "100:1"
            ],
            "correct": 0
        },
        {
            "q": "In modern privacy-first digital marketing (post-iOS 14.5 and third-party cookie deprecation), what strategy has become most essential?",
            "options": [
                "Building robust First-Party Data assets (email lists, SMS, zero-party survey data) and Server-Side Conversion APIs (CAPI)",
                "Buying random scraping lists from forums",
                "Stopping all online advertising",
                "Using browser fingerprinting illegally"
            ],
            "correct": 0
        },
        {
            "q": "What is the critical distinction between a robots.txt 'Disallow' directive and a 'noindex' meta tag?",
            "options": [
                "Disallow blocks crawlers from accessing the URL; noindex instructs search engines not to display the URL in search results",
                "Disallow deletes the page permanently from the server",
                "Noindex speeds up the website load time",
                "There is no difference"
            ],
            "correct": 0
        },
        {
            "q": "What is the primary benefit of embedding Schema.org JSON-LD structured data on an institute or course page?",
            "options": [
                "Enabling Google to understand entity details and render Rich Snippets (Course ratings, pricing, FAQ accordions) in search results",
                "Increasing Google AdSense revenue automatically",
                "Encrypting page content from scrapers",
                "Bypassing Google ranking algorithms"
            ],
            "correct": 0
        },
        {
            "q": "In Meta Pixel and Conversion API event tracking, what is the standard recommended ecommerce funnel sequence?",
            "options": [
                "ViewContent -> AddToCart -> InitiateCheckout -> Purchase",
                "Purchase -> ViewContent -> AddToCart",
                "InitiateCheckout -> ViewContent -> Purchase",
                "AddToCart -> Purchase -> ViewContent"
            ],
            "correct": 0
        },
        {
            "q": "What is the best practice for maintaining email marketing list hygiene and protecting sender domain reputation?",
            "options": [
                "Regularly scrubbing hard bounces, removing inactive subscribers after 90 days, and using double opt-in verification",
                "Sending emails to purchased bulk marketing databases",
                "Sending the exact same blast 5 times a day",
                "Hiding the unsubscribe link"
            ],
            "correct": 0
        },
        {
            "q": "In programmatic advertising, what is the role of a Demand-Side Platform (DSP)?",
            "options": [
                "Allowing advertisers and media agencies to buy digital ad inventory across multiple ad exchanges via automated real-time bidding",
                "Allowing website publishers to sell their own ad space",
                "Hosting website video files",
                "Managing corporate social media pages"
            ],
            "correct": 0
        },
        {
            "q": "In Google's Search Quality Rater Guidelines, what does E-E-A-T stand for?",
            "options": [
                "Experience, Expertise, Authoritativeness, and Trustworthiness",
                "Engagement, Efficiency, Accuracy, and Testing",
                "Enterprise, Email, Advertising, and Technology",
                "Errors, Exceptions, Alerts, and Tokens"
            ],
            "correct": 0
        },
        {
            "q": "What is the key commercial advantage of targeting 'Long-Tail Keywords' over broad head terms?",
            "options": [
                "Higher conversion intent and lower competition, leading to more qualified leads at lower acquisition cost",
                "They always have over 1 million searches per day",
                "They are free on Google Ads",
                "They can only be targeted with video ads"
            ],
            "correct": 0
        },
        {
            "q": "How does Google Analytics 4 (GA4) measure user interactions fundamentally differently from Universal Analytics (UA)?",
            "options": [
                "GA4 uses a flexible, event-based data model for all user actions instead of session/pageview-based hits",
                "GA4 only tracks mobile app downloads",
                "GA4 does not record user sessions",
                "GA4 requires manual SQL queries to see pageviews"
            ],
            "correct": 0
        },
        {
            "q": "On social media algorithms (Instagram, LinkedIn, YouTube), which interaction signals weigh most heavily for viral algorithmic distribution?",
            "options": [
                "Saves, direct shares, high watch-time/completion rate, and meaningful comments",
                "Quick passive likes",
                "Account creation date",
                "The number of emojis in the caption"
            ],
            "correct": 0
        },
        {
            "q": "In landing page optimization, what is 'Above the Fold' content?",
            "options": [
                "The initial portion of the webpage visible immediately upon loading without the user having to scroll down",
                "The footer copyright notice",
                "The website sitemap file",
                "The terms and conditions page"
            ],
            "correct": 0
        },
        {
            "q": "How is an influencer's Engagement Rate on an Instagram post standardly calculated?",
            "options": [
                "((Total Likes + Total Comments + Total Shares + Total Saves) ÷ Total Followers) × 100",
                "Total Impressions ÷ Total Ad Spend",
                "Follower count divided by following count",
                "Total Profile Views × 100"
            ],
            "correct": 0
        },
        {
            "q": "What does Google's 'Mobile-First Indexing' mean for webmasters and marketers?",
            "options": [
                "Google predominantly uses the mobile version of the content for indexing and ranking all web pages",
                "Websites only need to work on smartphones, not desktops",
                "Desktop websites are completely removed from Google search",
                "Search ads only show on 5G connections"
            ],
            "correct": 0
        },
        {
            "q": "In e-commerce retargeting, what are Dynamic Product Ads (DPA)?",
            "options": [
                "Ads that automatically showcase the exact products or related items that users previously viewed or added to cart on the website",
                "Static billboard advertisements",
                "Text-only classified listings in local newspapers",
                "Random product discount popups"
            ],
            "correct": 0
        },
        {
            "q": "What is the key advantage of a 'Data-Driven Attribution' model over a traditional 'Last-Click Attribution' model?",
            "options": [
                "It uses machine learning to assign fractional conversion credit across every touchpoint in the customer journey based on true incrementality",
                "It gives 100% credit to the very first click only",
                "It disables Google Ads tracking",
                "It requires zero tracking cookies"
            ],
            "correct": 0
        }
    ],
    "uiux": [
    {
        "q": "In Figma, what is the primary benefit of using 'Auto Layout' (Shift + A) for responsive UI design?",
        "options": [
            "It allows frames and components to grow or shrink dynamically based on their nested content and screen dimensions",
            "It automatically compresses bitmap images for web export",
            "It generates JavaScript React components directly in the browser",
            "It converts vector paths into pixel layers"
        ],
        "correct": 0
    },
    {
        "q": "According to WCAG 2.1 AA accessibility guidelines, what is the minimum required contrast ratio for standard body text against its background?",
        "options": [
            "2.5:1",
            "3.0:1",
            "4.5:1",
            "7.0:1"
        ],
        "correct": 2
    },
    {
        "q": "What does 'Hick's Law' state regarding interaction design and decision-making?",
        "options": [
            "The time it takes to make a decision increases logarithmically with the number and complexity of choices",
            "Users spend most of their time on other sites, so they expect your site to behave similarly",
            "Targets located at the corners of a screen are the fastest to acquire",
            "Working memory can hold at most 7 \u00b1 2 distinct chunks of information"
        ],
        "correct": 0
    },
    {
        "q": "What is the fundamental difference between a Low-Fidelity Wireframe and a High-Fidelity Prototype?",
        "options": [
            "Wireframes focus on structure, layout, and content hierarchy without styling; prototypes include realistic visual design, animations, and interactive flows",
            "Wireframes are coded in HTML, while prototypes are drawn on paper",
            "Wireframes contain micro-animations, while prototypes are static",
            "Prototypes are created only for mobile applications"
        ],
        "correct": 0
    },
    {
        "q": "In Figma Design Systems, what is the primary role of 'Component Variants'?",
        "options": [
            "They let designers organize related states of a component (e.g. Primary/Secondary, Hover/Pressed, Small/Large) into a single master component set with configurable properties",
            "They convert vector icons to raster JPG files",
            "They encrypt design files against unauthorized downloads",
            "They automatically generate SQL database schemas"
        ],
        "correct": 0
    },
    {
        "q": "According to Jakob Nielsen's 10 Usability Heuristics, which heuristic emphasizes showing loading skeletons, upload percentages, or status badges?",
        "options": [
            "Aesthetic and minimalist design",
            "Visibility of system status",
            "Match between system and the real world",
            "Recognition rather than recall"
        ],
        "correct": 1
    },
    {
        "q": "What is 'Fitts's Law' and how does it influence primary CTA button design?",
        "options": [
            "Large, easily reachable buttons reduce target acquisition time, making primary actions faster and easier to click",
            "Small buttons save screen space and increase conversion rates",
            "Text buttons should always have italic typography",
            "Buttons must always be centered at the bottom of every viewport"
        ],
        "correct": 0
    },
    {
        "q": "In typographic hierarchy, why are relative units (e.g., rem / em) preferred over fixed pixels (px) for responsive web interfaces?",
        "options": [
            "They respect the user's browser font-size preferences and scale harmoniously for accessibility",
            "They make text render as 3D vector geometry",
            "They eliminate the need for CSS line-height",
            "They prevent text from wrapping on mobile viewports"
        ],
        "correct": 0
    },
    {
        "q": "What is the primary objective of conducting an 'Open Card Sorting' research session?",
        "options": [
            "To evaluate server response latencies under load",
            "To understand how users naturally categorize and label information to inform Information Architecture (IA)",
            "To test color blindness contrast on interactive buttons",
            "To calculate Net Promoter Score (NPS)"
        ],
        "correct": 1
    },
    {
        "q": "In the Atomic Design methodology by Brad Frost, what constitutes an 'Organism'?",
        "options": [
            "Basic HTML elements like a single button or input atom",
            "A collection of molecules joined together to form a distinct, complex UI section (e.g. a Navigation Bar or Course Card)",
            "The full finalized page loaded in a web browser",
            "Design system color hex tokens"
        ],
        "correct": 1
    },
    {
        "q": "What is the primary purpose of a 'User Persona' in UX research?",
        "options": [
            "A fictional archetype representing a key customer segment based on real behavioral research, goals, and pain points",
            "A legal non-disclosure agreement signed by beta testers",
            "A list of software bugs reported during QA testing",
            "An employee job description for a UI designer"
        ],
        "correct": 0
    },
    {
        "q": "In visual design, which Gestalt principle describes why items placed close together are perceived as belonging to a unified group?",
        "options": [
            "Law of Proximity",
            "Law of Closure",
            "Law of Continuity",
            "Law of Symmetry"
        ],
        "correct": 0
    },
    {
        "q": "In modern UX design, what is an 'Affordance'?",
        "options": [
            "Visual and physical cues that indicate how an interface element can be interacted with (e.g. a 3D elevation or shadow indicating clickability)",
            "The monetary budget allocated for design software subscriptions",
            "The screen brightness of an OLED mobile display",
            "The download size of vector assets"
        ],
        "correct": 0
    },
    {
        "q": "When designing for Dark Mode, why do design systems recommend against using pure #000000 as the background color?",
        "options": [
            "Deep charcoal/dark grays (#121212) reduce eye strain, prevent OLED pixel smearing, and allow depth/elevation layers with shadows to remain visible",
            "Pure black causes monitors to overheat",
            "Pure black violates CSS3 specifications",
            "Figma does not support hex code #000000"
        ],
        "correct": 0
    },
    {
        "q": "What is the primary purpose of an 'Empathy Map' in human-centered design?",
        "options": [
            "To synthesize user research into four quadrants: what users Say, Think, Do, and Feel",
            "To track geographic GPS locations of application users",
            "To map server network latency across different regions",
            "To create a vector wireframe for a checkout funnel"
        ],
        "correct": 0
    },
    {
        "q": "In Figma prototyping, what does the 'Smart Animate' transition feature do?",
        "options": [
            "It automatically interpolates matching layers between two frames based on layer names, creating smooth transitions for position, size, and rotation",
            "It generates AI video from static text prompts",
            "It converts Figma files directly into production Flutter code",
            "It compresses prototype assets into GIF format"
        ],
        "correct": 0
    },
    {
        "q": "What is 'Progressive Disclosure' in UI/UX architecture?",
        "options": [
            "Showing only essential information upfront and revealing advanced details only when the user requests them, reducing cognitive overload",
            "Downloading the entire website database before rendering any HTML",
            "Displaying legal terms and conditions on every screen",
            "Enforcing multi-factor authentication on every user click"
        ],
        "correct": 0
    },
    {
        "q": "In User Testing, what is the 'Think-Aloud Protocol'?",
        "options": [
            "Asking participants to verbalize their thoughts, expectations, and frustrations continuously while performing tasks",
            "Having developers explain code comments out loud in standup meetings",
            "Using speech recognition to navigate UI menus without clicking",
            "Recording background ambient noise in a testing lab"
        ],
        "correct": 0
    },
    {
        "q": "When designing mobile form inputs, which UX pattern provides the highest completion rate?",
        "options": [
            "A single-column layout with clear top-aligned labels, proper mobile keyboard types (numeric for phone/OTP), and inline validation error messages",
            "Splitting a single form into 15 multiple columns on a smartphone screen",
            "Hiding all field labels and relying only on placeholder text that disappears when typing",
            "Disabling the submit button without explaining missing requirements"
        ],
        "correct": 0
    },
    {
        "q": "What is the benchmark score for the System Usability Scale (SUS)?",
        "options": [
            "A 10-item questionnaire where a score above 68 is considered above average usability",
            "A Google PageSpeed metric measuring server response time",
            "A Figma plugin that checks missing font glyphs",
            "The number of hours spent creating design wireframes"
        ],
        "correct": 0
    },
    {
        "q": "What is an 'Empty State' (Zero State) and what should it accomplish in a product?",
        "options": [
            "A screen with no content (e.g. empty cart or fresh inbox) that provides helpful guidance, friendly copy, and a clear call-to-action to get started",
            "A blank white screen indicating an unhandled 500 server crash",
            "A placeholder box reserved exclusively for banner advertisements",
            "A design canvas with zero layers in Figma"
        ],
        "correct": 0
    },
    {
        "q": "In accessibility (A11y), why is it critical not to rely solely on color to convey information (e.g. red for errors, green for success)?",
        "options": [
            "Color-blind and visually impaired users may not perceive the difference, so icons, text labels, and ARIA roles must accompany color states",
            "Monochrome monitors cannot display colored CSS borders",
            "Color properties significantly increase CSS file download size",
            "Search engine crawlers penalize websites that use colored badges"
        ],
        "correct": 0
    },
    {
        "q": "What is a 'Design Token' in modern product design systems?",
        "options": [
            "The single source of truth for design decisions (colors, spacing, typography scales, border radiuses) stored as agnostic key-value pairs shared between design and code",
            "A cryptocurrency used to buy Figma templates",
            "A security session cookie used to authenticate designers into cloud storage",
            "A physical token given to design hackathon winners"
        ],
        "correct": 0
    },
    {
        "q": "What is the fundamental difference between Qualitative and Quantitative UX research?",
        "options": [
            "Qualitative research answers 'Why and How' through interviews and observations; Quantitative research answers 'How many and How much' through analytics and metrics",
            "Qualitative research uses spreadsheets; Quantitative research uses pen and paper",
            "Qualitative research is only done after product launch; Quantitative research is done before wireframing",
            "There is no difference; they are interchangeable terms"
        ],
        "correct": 0
    },
    {
        "q": "In interaction design, what is 'Micro-interaction Feedback'?",
        "options": [
            "Subtle visual, auditory, or haptic responses (e.g. button state transition, toggle click, confetti on completion) confirming the system received user input",
            "Weekly emails sent to users summarizing account activity",
            "A 30-minute user survey popup during checkout",
            "A browser crash reporting dialog"
        ],
        "correct": 0
    }
],
    "cloud": [
    {
        "q": "In AWS Amazon EC2, what is the primary difference between an Instance Store volume and an EBS (Elastic Block Store) volume?",
        "options": [
            "Instance store data is ephemeral and lost when the instance is stopped or terminated, while EBS provides persistent block storage across reboots and stops",
            "EBS storage is stored exclusively in RAM, while Instance Store is on magnetic tape",
            "Instance Store volumes can be detached and attached to multiple EC2 instances simultaneously, while EBS cannot",
            "EBS cannot be encrypted with AWS KMS"
        ],
        "correct": 0
    },
    {
        "q": "In Amazon VPC networking, what is required for an EC2 instance in a private subnet to initiate outbound internet connections (e.g. for OS patches) without accepting inbound traffic?",
        "options": [
            "A NAT Gateway or NAT Instance located in a public subnet with a default route in the private route table pointing to it",
            "An Internet Gateway attached directly to the private subnet route table",
            "Opening all inbound ports in the Security Group to 0.0.0.0/0",
            "A direct VPC peering connection to another AWS account"
        ],
        "correct": 0
    },
    {
        "q": "In Docker, what is the operational difference between the CMD and ENTRYPOINT instructions in a Dockerfile?",
        "options": [
            "ENTRYPOINT sets the default executable container process, while CMD provides default arguments that can be overridden at runtime via docker run",
            "CMD runs during docker build time, while ENTRYPOINT runs during docker push",
            "ENTRYPOINT is only supported on Windows containers",
            "CMD cannot accept command line flags"
        ],
        "correct": 0
    },
    {
        "q": "Why are 'Multi-Stage Docker Builds' recommended for production container deployments?",
        "options": [
            "They allow compiling source code in a heavy build stage with full toolchains, then copying only compiled binaries/assets into a minimal runtime base image, dramatically reducing image size and attack surface",
            "They enable running Docker containers on multiple host operating systems at the same time",
            "They bypass container image vulnerability scanning",
            "They eliminate the requirement for Docker daemon on the host"
        ],
        "correct": 0
    },
    {
        "q": "In Kubernetes architecture, what is the responsibility of the kubelet agent?",
        "options": [
            "An agent that runs on each worker node, ensuring containers described in PodSpecs are running and healthy",
            "The distributed key-value store holding cluster configuration state",
            "The control plane component that assigns unscheduled pods to specific nodes",
            "The ingress controller that routes external HTTPS traffic"
        ],
        "correct": 0
    },
    {
        "q": "In Kubernetes, which Service type provisions an external cloud provider load balancer (e.g. AWS NLB/ALB) with a dedicated public IP?",
        "options": [
            "ClusterIP",
            "NodePort",
            "LoadBalancer",
            "ExternalName"
        ],
        "correct": 2
    },
    {
        "q": "In CI/CD pipelines, what distinguishes Continuous Delivery from Continuous Deployment?",
        "options": [
            "In Continuous Delivery, artifacts are automatically built and tested but require manual approval before production deployment; in Continuous Deployment, changes passing all tests are deployed to production automatically without manual intervention",
            "Continuous Delivery is used for frontend apps, Continuous Deployment is used for databases",
            "Continuous Deployment does not run automated unit tests",
            "Continuous Delivery requires Docker, while Continuous Deployment requires virtual machines"
        ],
        "correct": 0
    },
    {
        "q": "In Terraform (Infrastructure as Code), what is the function of the terraform.tfstate state file?",
        "options": [
            "It maps your configuration declarations to real-world provisioned resources, tracking metadata and resource attributes for change planning",
            "It stores cleartext passwords and SSH private keys for server login",
            "It compiles HCL code into Linux binary executables",
            "It is a temporary cache file that should be committed to public GitHub repositories"
        ],
        "correct": 0
    },
    {
        "q": "What is the fundamental difference between AWS Security Groups and Network Access Control Lists (NACLs)?",
        "options": [
            "Security Groups are stateful and operate at the virtual network interface (ENI) level; NACLs are stateless and operate at the subnet boundary level",
            "Security Groups operate on subnets, NACLs operate on individual Docker containers",
            "NACLs only support allow rules, Security Groups support both allow and deny rules",
            "Security Groups require internet gateways to function"
        ],
        "correct": 0
    },
    {
        "q": "In Kubernetes, what does a HorizontalPodAutoscaler (HPA) do?",
        "options": [
            "Automatically scales the number of Pod replicas in a Deployment based on observed CPU utilization, memory, or custom metrics",
            "Increases the CPU and RAM limits of a single running node without rebooting",
            "Migrates Kubernetes clusters between different cloud providers",
            "Defragmentates etcd storage databases every hour"
        ],
        "correct": 0
    },
    {
        "q": "In AWS IAM, what is the best practice for granting permissions to an EC2 instance to access an Amazon S3 bucket?",
        "options": [
            "Assigning an IAM Role with a least-privilege policy to the EC2 instance profile, avoiding hardcoded static access keys",
            "Hardcoding AWS Access Key ID and Secret Access Key into the application source code",
            "Making the S3 bucket public with read and write permissions to everyone",
            "Sharing root account credentials in an environment variable file"
        ],
        "correct": 0
    },
    {
        "q": "In Linux server administration, what does the command 'chmod 755 script.sh' accomplish?",
        "options": [
            "Grants read, write, and execute permissions to the file owner; and read and execute permissions to group and others",
            "Deletes the script file permanently from the filesystem",
            "Changes the file owner to user ID 755",
            "Encrypts the script using SHA-256"
        ],
        "correct": 0
    },
    {
        "q": "What is the primary operational advantage of a 'Blue-Green Deployment' strategy?",
        "options": [
            "Zero downtime deployments and near-instant rollback capability by routing traffic from an active environment (Blue) to a newly verified identical environment (Green)",
            "It cuts cloud infrastructure costs by 50% permanently",
            "It automatically converts monolith code into microservices",
            "It disables automated monitoring alerts during deployment"
        ],
        "correct": 0
    },
    {
        "q": "In cloud observability, what are the 'Three Pillars of Observability'?",
        "options": [
            "Metrics, Logs, and Distributed Traces",
            "HTML, CSS, and JavaScript",
            "CPU, RAM, and Hard Drive",
            "Ping, Traceroute, and Nmap"
        ],
        "correct": 0
    },
    {
        "q": "In Prometheus and Grafana monitoring stacks, what is the role of a 'Prometheus Exporter' (e.g. node_exporter)?",
        "options": [
            "A lightweight agent that collects host/application metrics and exposes them over an HTTP /metrics endpoint in Prometheus scrape format",
            "A tool that exports Grafana dashboards into PDF reports",
            "A compiler that generates Prometheus query language (PromQL) code",
            "A firewall that blocks unauthorized network connections"
        ],
        "correct": 0
    },
    {
        "q": "What is the difference between Layer 4 (Transport) and Layer 7 (Application) Load Balancers?",
        "options": [
            "Layer 4 load balancers route traffic based on IP protocol and ports (TCP/UDP) without inspecting payload; Layer 7 load balancers inspect HTTP/HTTPS headers, paths, cookies, and hostnames to make intelligent routing decisions",
            "Layer 4 is for cloud environments, Layer 7 is only for on-premises servers",
            "Layer 7 load balancers cannot terminate SSL/TLS certificates",
            "Layer 4 load balancers support path-based /api routing"
        ],
        "correct": 0
    },
    {
        "q": "In AWS S3, what does '11 9's of Durability' (99.999999999%) signify?",
        "options": [
            "If you store 10,000,000 objects in S3, on average you would expect to lose an average of one object every 10,000 years",
            "The S3 service will have zero seconds of network downtime over 99 years",
            "Objects are guaranteed to download in under 9 milliseconds",
            "Data is replicated across 99 distinct geographical continents"
        ],
        "correct": 0
    },
    {
        "q": "In GitHub Actions CI/CD workflows, how should sensitive production credentials (e.g. AWS keys, API tokens) be handled?",
        "options": [
            "Stored as Encrypted GitHub Secrets and referenced securely in workflow steps via \${secrets.MY_SECRET}, masked in log output",
            "Committed directly in the workflow YAML file inside the .github/workflows folder",
            "Printed into build logs using echo for debugging",
            "Uploaded as a public repository artifact"
        ],
        "correct": 0
    },
    {
        "q": "In Kubernetes, what is the purpose of a ConfigMap versus a Secret?",
        "options": [
            "ConfigMaps decouple non-confidential configuration key-values from container images, while Secrets are designed for sensitive data like passwords and certificates with base64/encryption-at-rest support",
            "ConfigMaps can only store JSON files, while Secrets can only store XML files",
            "ConfigMaps require restart of the entire cluster when modified, Secrets do not",
            "Secrets are stored in plain text in public git repos"
        ],
        "correct": 0
    },
    {
        "q": "In Disaster Recovery (DR) architectures, what do RTO (Recovery Time Objective) and RPO (Recovery Point Objective) measure?",
        "options": [
            "RTO measures the maximum acceptable time to restore services after an outage; RPO measures the maximum acceptable data loss measured in time",
            "RTO measures network latency; RPO measures server memory utilization",
            "RTO measures software release frequency; RPO measures code coverage percentage",
            "RTO is for frontend applications; RPO is for mobile applications"
        ],
        "correct": 0
    },
    {
        "q": "In AWS Cloud, what is an 'Availability Zone' (AZ)?",
        "options": [
            "One or more discrete data centers with redundant power, networking, and connectivity in an AWS Region, physically separated from other AZs",
            "A global content delivery edge location like CloudFront",
            "A virtual machine running in local developer workstations",
            "A single server rack inside a third-party co-location center"
        ],
        "correct": 0
    },
    {
        "q": "What does the term 'Infrastructure Drift' mean in DevOps and Terraform?",
        "options": [
            "The divergence between the actual state of cloud infrastructure in reality and the configuration defined in IaC code (due to manual changes or unmanaged modifications)",
            "The gradual movement of cloud data centers across tectonic plates",
            "The decay of hard drives in cloud server storage over time",
            "The transition from IPv4 to IPv6 network addresses"
        ],
        "correct": 0
    },
    {
        "q": "In microservices architecture, what is a 'Circuit Breaker' pattern?",
        "options": [
            "A design pattern that prevents an application from repeatedly trying to execute an operation that's likely to fail, failing fast and allowing failing downstream services time to recover",
            "A physical electrical switch installed in a server rack",
            "A firewall rule that bans IP addresses making excessive requests",
            "A database index that speeds up SQL select queries"
        ],
        "correct": 0
    },
    {
        "q": "In serverless computing (e.g., AWS Lambda), what causes a 'Cold Start'?",
        "options": [
            "The initialization latency when a function is invoked for the first time or after a period of inactivity, requiring the cloud provider to spin up a new microVM execution environment and load runtime dependencies",
            "Running Lambda functions in cold geographical regions like northern Europe",
            "Executing code that was written in compiled languages like C++",
            "Hardware CPU throttling due to fan failures"
        ],
        "correct": 0
    },
    {
        "q": "What is the 'Principle of Least Privilege' (PoLP) in Cloud Security?",
        "options": [
            "Users, programs, and processes should be granted only the minimum permissions and privileges necessary to perform their specific intended tasks and no more",
            "All engineers should be given Administrator access to avoid permission tickets",
            "Granting root access to test environments so tests run faster",
            "Disabling password expiration policies across company accounts"
        ],
        "correct": 0
    }
]
};

    function resolveTrackBank(slug) {
        slug = (slug || '').toLowerCase();
        if (slug.includes('data') || slug.includes('analytics') || slug.includes('science') || slug.includes('python') || slug.includes('ai') || slug.includes('machine')) return 'data';
        if (slug.includes('ui') || slug.includes('ux') || slug.includes('design') || slug.includes('figma')) return 'uiux';
        if (slug.includes('cloud') || slug.includes('devops') || slug.includes('aws') || slug.includes('docker') || slug.includes('kubernetes')) return 'cloud';
        if (slug.includes('cyber') || slug.includes('security') || slug.includes('hack') || slug.includes('network')) return 'security';
        if (slug.includes('market') || slug.includes('seo') || slug.includes('digital') || slug.includes('growth')) return 'marketing';
        return 'web'; // Default Web & Full Stack Track
    }

    // Public opener
    window.openScholarshipModal = function(courseSlug, courseTitle, checkoutUrl, courseId) {
        currentCourseSlug = courseSlug || 'full-stack-dev-with-ai';
        currentCourseTitle = courseTitle || 'Professional Technology Track';
        currentDirectUrl = checkoutUrl || `/lms/checkout/${currentCourseSlug}`;
        currentCourseId = courseId || null;

        const titleEl = document.getElementById('scholarSelectedCourseTitle');
        if (titleEl) titleEl.textContent = currentCourseTitle;

        // Reset views
        document.getElementById('scholarStepDecision').style.display = 'block';
        document.getElementById('scholarStepQuiz').style.display = 'none';
        document.getElementById('scholarStepResults').style.display = 'none';

        const overlay = document.getElementById('scholarshipModalOverlay');
        if (overlay) {
            overlay.style.display = 'flex';
            overlay.setAttribute('aria-hidden', 'false');
            document.body.style.overflow = 'hidden';
        }
    };

    window.openScholarshipModalForCourse = window.openScholarshipModal;

    window.closeScholarshipModal = function() {
        const overlay = document.getElementById('scholarshipModalOverlay');
        if (overlay) {
            overlay.style.display = 'none';
            overlay.setAttribute('aria-hidden', 'true');
            document.body.style.overflow = '';
        }
        if (timerInterval) clearInterval(timerInterval);
    };

    window.skipToDirectCheckout = function() {
        window.closeScholarshipModal();
        window.location.href = currentDirectUrl;
    };

    window.startScholarshipAssessment = function() {
        const trackKey = resolveTrackBank(currentCourseSlug);
        currentQuestions = QUESTION_BANKS[trackKey] || QUESTION_BANKS['web'];
        currentQuestionIndex = 0;
        selectedAnswers = new Array(currentQuestions.length).fill(null);

        const trackBadge = document.getElementById('quizTrackBadge');
        if (trackBadge) {
            const trackLabels = {
                'web': 'Web & Full Stack Track (25 Questions · 25 Mins)',
                'data': 'Python, AI & Data Track (25 Questions · 25 Mins)',
                'uiux': 'UI/UX Design Masterclass Track (25 Questions · 25 Mins)',
                'security': 'Cyber Security Track (25 Questions · 25 Mins)',
                'cloud': 'Cloud Computing & DevOps Track (25 Questions · 25 Mins)',
                'marketing': 'Digital Marketing Track (25 Questions · 25 Mins)'
            };
            trackBadge.textContent = trackLabels[trackKey] || 'Technology Track (25 Questions)';
        }

        document.getElementById('scholarStepDecision').style.display = 'none';
        document.getElementById('scholarStepQuiz').style.display = 'block';
        document.getElementById('scholarStepResults').style.display = 'none';

        renderCurrentQuestion();
        startQuizTimer();
    };

    function startQuizTimer() {
        if (timerInterval) clearInterval(timerInterval);
        timerSeconds = 1500; // 25:00
        const timerText = document.getElementById('quizTimerText');

        timerInterval = setInterval(() => {
            timerSeconds--;
            if (timerSeconds < 0) {
                clearInterval(timerInterval);
                window.quizSubmitTest();
                return;
            }
            const mins = Math.floor(timerSeconds / 60);
            const secs = timerSeconds % 60;
            if (timerText) {
                timerText.textContent = `${mins.toString().padStart(2, '0')}:${secs.toString().padStart(2, '0')}`;
            }
        }, 1000);
    }

    function renderCurrentQuestion() {
        const q = currentQuestions[currentQuestionIndex];
        if (!q) return;

        const total = currentQuestions.length;
        const stepCounter = document.getElementById('quizStepCounter');
        if (stepCounter) stepCounter.textContent = `Question ${currentQuestionIndex + 1} of ${total}`;

        const progressFill = document.getElementById('quizProgressFill');
        if (progressFill) {
            const pct = Math.round(((currentQuestionIndex + 1) / total) * 100);
            progressFill.style.width = `${pct}%`;
        }

        const qText = document.getElementById('quizQuestionText');
        if (qText) qText.textContent = `${currentQuestionIndex + 1}. ${q.q}`;

        const list = document.getElementById('quizOptionsList');
        if (list) {
            list.innerHTML = '';
            const letters = ['A', 'B', 'C', 'D'];
            q.options.forEach((opt, idx) => {
                const isSelected = selectedAnswers[currentQuestionIndex] === idx;
                const optCard = document.createElement('div');
                optCard.className = 'quiz-option-card' + (isSelected ? ' selected' : '');

                const bullet = document.createElement('div');
                bullet.className = 'quiz-option-bullet';
                bullet.textContent = letters[idx];

                const label = document.createElement('div');
                label.className = 'quiz-option-label';
                label.textContent = opt;

                optCard.appendChild(bullet);
                optCard.appendChild(label);

                optCard.onclick = () => {
                    selectedAnswers[currentQuestionIndex] = idx;
                    renderCurrentQuestion();
                };
                list.appendChild(optCard);
            });
        }

        const btnPrev = document.getElementById('quizBtnPrev');
        const btnNext = document.getElementById('quizBtnNext');
        const btnSubmit = document.getElementById('quizBtnSubmit');

        if (btnPrev) btnPrev.disabled = currentQuestionIndex === 0;

        if (currentQuestionIndex === total - 1) {
            if (btnNext) btnNext.style.display = 'none';
            if (btnSubmit) btnSubmit.style.display = 'inline-flex';
        } else {
            if (btnNext) btnNext.style.display = 'inline-flex';
            if (btnSubmit) btnSubmit.style.display = 'none';
        }
    }

    window.quizPrevQuestion = function() {
        if (currentQuestionIndex > 0) {
            currentQuestionIndex--;
            renderCurrentQuestion();
        }
    };

    window.quizNextQuestion = function() {
        if (currentQuestionIndex < currentQuestions.length - 1) {
            currentQuestionIndex++;
            renderCurrentQuestion();
        }
    };

    window.quizSubmitTest = async function() {
        if (timerInterval) clearInterval(timerInterval);

        let score = 0;
        currentQuestions.forEach((q, idx) => {
            if (selectedAnswers[idx] === q.correct) {
                score++;
            }
        });

        const total = currentQuestions.length;
        const percentage = Math.round((score / total) * 100);

        const studentName = document.getElementById('quizStudentName')?.value || 'Student Applicant';
        const studentPhone = document.getElementById('quizStudentPhone')?.value || '';

        // Guaranteed dynamic one-time 30% scholarship discount code according to ID
        const resolvedCid = currentCourseId || (currentCourseSlug.match(/\d+/) ? currentCourseSlug.match(/\d+/)[0] : '1');
        const randToken = Math.random().toString(36).substring(2, 6).toUpperCase();
        let coupon = `SCHOLAR30-CRS${resolvedCid}-${randToken}`;
        let discount = 30;
        let tier = 'Active 30% Scholarship Award';
        let redirectUrl = `/lms/checkout/${currentCourseSlug}?coupon=${coupon}`;

        try {
            const res = await fetch('/api/scholarship/submit-test', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || ''
                },
                body: JSON.stringify({
                    course_slug: currentCourseSlug,
                    course_id: currentCourseId,
                    student_name: studentName,
                    student_phone: studentPhone,
                    tech_track: resolveTrackBank(currentCourseSlug),
                    score: score,
                    total_questions: total,
                    answers_summary: JSON.stringify(selectedAnswers)
                })
            });
            const data = await res.json();
            if (data.success) {
                coupon = data.coupon_code || coupon;
                discount = data.discount_percent || 30;
                tier = data.tier_label || 'Active 30% Scholarship Award';
                redirectUrl = data.redirect_url || `/lms/checkout/${currentCourseSlug}?coupon=${coupon}`;
            }
        } catch (e) {
            redirectUrl = `/lms/checkout/${currentCourseSlug}?coupon=${coupon}`;
        }

        generatedCoupon = coupon;

        document.getElementById('scholarStepQuiz').style.display = 'none';
        document.getElementById('scholarStepResults').style.display = 'block';

        // Pre-fill advisor WhatsApp message
        const waAdvisorText = encodeURIComponent(
            `Hello Netcoder Academic Advisor,\nI just completed the Scholarship Assessment for "${currentCourseTitle}".\n` +
            `Score: ${score}/25 (${percentage}%)\n` +
            `Scholarship Code: ${coupon} (30% Discount)\n` +
            `Student Name: ${studentName}\n` +
            `Please guide me on batch schedule, curriculum orientation, and admission enrollment.`
        );
        const waAdvisorUrl = `https://wa.me/917590832055?text=${waAdvisorText}`;

        document.getElementById('scholarResultsPassed').style.display = 'block';
        document.getElementById('scholarResultsRetry').style.display = 'none';

        document.getElementById('resultStudentName').textContent = studentName;
        document.getElementById('resultTierLabel').textContent = tier;
        document.getElementById('resultScoreText').textContent = `${score} / ${total} (${percentage}%)`;
        document.getElementById('resultCouponCode').textContent = coupon;
        if (document.getElementById('retryCouponCode')) {
            document.getElementById('retryCouponCode').textContent = coupon;
        }

        const buyBtn = document.getElementById('resultCheckoutBtn');
        if (buyBtn) {
            buyBtn.href = redirectUrl;
            buyBtn.innerHTML = `<i class="fa-solid fa-bolt" style="color:#fef08a;"></i> Claim 30% Scholarship & Enroll Now (30% Fee Deducted) →`;
        }

        const advBtn = document.getElementById('resultAdvisorBtn');
        if (advBtn) {
            advBtn.href = waAdvisorUrl;
            advBtn.onclick = function() {
                if (typeof window.openAdvisorModal === 'function') {
                    // Also trigger in-page advisor form if desired
                }
            };
        }

        const retryBuyBtn = document.getElementById('retryCheckoutBtn');
        if (retryBuyBtn) retryBuyBtn.href = redirectUrl;

        const retryAdvBtn = document.getElementById('retryAdvisorBtn');
        if (retryAdvBtn) retryAdvBtn.href = waAdvisorUrl;
    };

    window.copyScholarshipCoupon = function() {
        navigator.clipboard.writeText(generatedCoupon).then(() => {
            const btnText = document.getElementById('copyCouponText');
            if (btnText) {
                btnText.textContent = 'Copied!';
                setTimeout(() => { btnText.textContent = 'Copy Code'; }, 2000);
            }
        });
    };

    window.restartScholarshipTest = function() {
        window.startScholarshipAssessment();
    };

    // Close on overlay click
    document.addEventListener('click', function(e) {
        const overlay = document.getElementById('scholarshipModalOverlay');
        if (overlay && e.target === overlay) {
            window.closeScholarshipModal();
        }
    });

    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            window.closeScholarshipModal();
        }
    });

    // Intercept [data-enroll-trigger] or [data-scholarship-trigger] across pages
    document.addEventListener('click', function(e) {
        const trigger = e.target.closest('[data-enroll-trigger], [data-scholarship-trigger], .btn-enroll-scholarship');
        if (trigger) {
            e.preventDefault();
            const courseTitle = trigger.getAttribute('data-course') || 'Professional IT Course';
            const courseSlug = trigger.getAttribute('data-slug') || 'full-stack-dev-with-ai';
            const courseId = trigger.getAttribute('data-course-id') || null;
            const checkoutUrl = trigger.getAttribute('data-checkout-url') || `/lms/checkout/${courseSlug}`;
            window.openScholarshipModal(courseSlug, courseTitle, checkoutUrl, courseId);
        }
    });
})();
</script>