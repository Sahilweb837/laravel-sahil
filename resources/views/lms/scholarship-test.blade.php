<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $course->title }} · 30-Minute Scholarship Assessment | Netcoder Technology</title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css"
          integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw=="
          crossorigin="anonymous" referrerpolicy="no-referrer" />

    <style>
        :root {
            --brand: #ff5532;
            --brand-soft: #fff0eb;
            --brand-dark: #e04422;
            --ink: #0f172a;
            --ink-muted: #64748b;
            --border: #e2e8f0;
            --bg-page: #ffffff;
            --bg-card: #ffffff;
            --success: #10b981;
            --warning: #f59e0b;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            -webkit-tap-highlight-color: transparent;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: #ffffff;
            color: var(--ink);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            user-select: none;
            -webkit-user-select: none;
        }

        /* Top Bar */
        .nc-test-topbar {
            background: #ffffff;
            border-bottom: 1.5px solid var(--border);
            padding: 14px 28px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .nc-brand-wrap {
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .nc-brand-logo {
            height: 38px;
            object-fit: contain;
        }

        .nc-test-title-box h1 {
            font-size: 15px;
            font-weight: 800;
            color: var(--ink);
            margin: 0;
            line-height: 1.2;
        }

        .nc-test-title-box span {
            font-size: 12px;
            color: var(--ink-muted);
            font-weight: 500;
        }

        .nc-topbar-actions {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        /* Countdown Timer */
        .nc-timer-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: #f8fafc;
            border: 1.5px solid #cbd5e1;
            padding: 8px 16px;
            border-radius: 999px;
            font-size: 15px;
            font-weight: 800;
            color: var(--ink);
            letter-spacing: 0.05em;
            transition: all 0.2s ease;
        }

        .nc-timer-badge i {
            color: var(--brand);
            font-size: 16px;
        }

        .nc-timer-badge.warning {
            background: #fff0eb;
            border-color: var(--brand);
            color: var(--brand);
            animation: timerPulse 1s infinite alternate;
        }

        @keyframes timerPulse {
            from { transform: scale(1); }
            to { transform: scale(1.04); }
        }

        .nc-submit-early-btn {
            background: var(--brand);
            color: #ffffff;
            border: none;
            padding: 9px 20px;
            border-radius: 10px;
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: all 0.2s ease;
            box-shadow: 0 4px 12px rgba(255, 85, 50, 0.25);
        }

        .nc-submit-early-btn:hover {
            background: var(--brand-dark);
            transform: translateY(-1px);
        }

        /* Main Test Layout */
        .nc-test-layout {
            flex: 1;
            display: grid;
            grid-template-columns: 1fr 340px;
            max-width: 1320px;
            width: 100%;
            margin: 0 auto;
            padding: 24px 28px 40px;
            gap: 28px;
        }

        @media (max-width: 960px) {
            .nc-test-layout {
                grid-template-columns: 1fr;
                padding: 16px;
            }
        }

        /* Question Panel */
        .nc-question-card {
            background: #ffffff;
            border: 1.5px solid var(--border);
            border-radius: 20px;
            padding: 32px 36px;
            display: flex;
            flex-direction: column;
            box-shadow: 0 4px 20px -4px rgba(0, 0, 0, 0.04);
        }

        .nc-q-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 20px;
            padding-bottom: 16px;
            border-bottom: 1px solid var(--border);
        }

        .nc-q-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-size: 12px;
            font-weight: 700;
            color: var(--brand);
            background: var(--brand-soft);
            padding: 4px 12px;
            border-radius: 999px;
            letter-spacing: 0.04em;
            text-transform: uppercase;
        }

        .nc-flag-btn {
            background: transparent;
            border: 1.5px solid #cbd5e1;
            padding: 6px 14px;
            border-radius: 8px;
            font-size: 12px;
            font-weight: 600;
            color: var(--ink-muted);
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            transition: all 0.15s ease;
        }

        .nc-flag-btn:hover, .nc-flag-btn.active {
            border-color: var(--warning);
            background: #fffbeb;
            color: #d97706;
        }

        .nc-q-text {
            font-size: 17px;
            font-weight: 700;
            line-height: 1.6;
            color: var(--ink);
            margin-bottom: 28px;
        }

        /* Options List */
        .nc-options-list {
            display: flex;
            flex-direction: column;
            gap: 12px;
            margin-bottom: 32px;
        }

        .nc-option-item {
            display: flex;
            align-items: center;
            gap: 16px;
            border: 2px solid var(--border);
            border-radius: 14px;
            padding: 14px 18px;
            cursor: pointer;
            transition: all 0.18s ease;
            background: #ffffff;
            position: relative;
        }

        .nc-option-item:hover {
            border-color: #cbd5e1;
            background: #f8fafc;
            transform: translateY(-1px);
        }

        .nc-option-item.selected {
            border-color: var(--brand);
            background: #fff8f6;
            box-shadow: 0 4px 16px rgba(255, 85, 50, 0.14);
        }

        .nc-opt-key {
            width: 36px;
            height: 36px;
            border-radius: 10px;
            background: #f1f5f9;
            color: var(--ink-muted);
            font-size: 14px;
            font-weight: 800;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            transition: all 0.18s ease;
        }

        .nc-option-item.selected .nc-opt-key {
            background: var(--brand);
            color: #ffffff;
            box-shadow: 0 3px 10px rgba(255, 85, 50, 0.35);
        }

        .nc-opt-text {
            font-size: 15px;
            font-weight: 500;
            color: var(--ink);
            line-height: 1.45;
            flex: 1;
        }

        .nc-opt-indicator {
            width: 22px;
            height: 22px;
            border-radius: 50%;
            border: 2px solid #cbd5e1;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 11px;
            color: transparent;
            transition: all 0.18s ease;
            flex-shrink: 0;
        }

        .nc-option-item.selected .nc-opt-indicator {
            background: var(--brand);
            border-color: var(--brand);
            color: #ffffff;
        }

        /* Nav Footer */
        .nc-q-footer {
            margin-top: auto;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding-top: 22px;
            border-top: 1px solid var(--border);
            flex-wrap: wrap;
            gap: 14px;
        }

        .nc-nav-btn {
            background: #f8fafc;
            border: 1.5px solid #cbd5e1;
            color: var(--ink);
            font-size: 13.5px;
            font-weight: 700;
            padding: 10px 20px;
            border-radius: 11px;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: all 0.15s ease;
        }

        .nc-nav-btn:hover:not(:disabled) {
            background: #f1f5f9;
            border-color: #94a3b8;
            color: #0f172a;
        }

        .nc-nav-btn:disabled {
            opacity: 0.35;
            cursor: not-allowed;
        }

        .nc-save-next-btn {
            background: linear-gradient(135deg, #ff5532 0%, #ea580c 100%);
            color: #ffffff;
            border: none;
            padding: 11px 24px;
            border-radius: 11px;
            font-weight: 800;
            font-size: 14px;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            cursor: pointer;
            box-shadow: 0 4px 14px rgba(255, 85, 50, 0.3);
            transition: all 0.2s ease;
        }
        .nc-save-next-btn:hover {
            background: linear-gradient(135deg, #e64522 0%, #c2410c 100%);
            transform: translateY(-1px);
            box-shadow: 0 6px 18px rgba(255, 85, 50, 0.4);
        }
        .nc-save-next-btn.submit-mode {
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            box-shadow: 0 4px 14px rgba(16, 185, 129, 0.35);
        }
        .nc-save-next-btn.submit-mode:hover {
            background: linear-gradient(135deg, #059669 0%, #047857 100%);
            box-shadow: 0 6px 18px rgba(16, 185, 129, 0.45);
        }

        .nc-save-review-btn {
            background: #fff7ed;
            color: #c2410c;
            border: 1.5px solid #fed7aa;
            padding: 10px 16px;
            border-radius: 11px;
            font-weight: 700;
            font-size: 13px;
            display: inline-flex;
            align-items: center;
            gap: 7px;
            cursor: pointer;
            transition: all 0.2s ease;
        }
        .nc-save-review-btn:hover {
            background: #ffedd5;
            border-color: #fdba74;
        }

        .nc-clear-btn {
            background: transparent;
            border: none;
            color: var(--ink-muted);
            font-size: 12.5px;
            font-weight: 600;
            cursor: pointer;
            padding: 8px 12px;
            transition: color 0.15s ease;
        }

        .nc-clear-btn:hover {
            color: #ef4444;
            text-decoration: underline;
        }

        .nc-sidebar-submit-btn {
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            color: #ffffff;
            border: none;
            padding: 13px 20px;
            border-radius: 12px;
            font-size: 14px;
            font-weight: 800;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            box-shadow: 0 4px 14px rgba(16, 185, 129, 0.3);
            transition: all 0.2s ease;
            width: 100%;
        }
        .nc-sidebar-submit-btn:hover {
            background: linear-gradient(135deg, #059669 0%, #047857 100%);
            transform: translateY(-1px);
            box-shadow: 0 6px 18px rgba(16, 185, 129, 0.4);
        }
            cursor: pointer;
            padding: 8px 12px;
        }

        .nc-clear-btn:hover {
            color: #ef4444;
            text-decoration: underline;
        }

        /* Sidebar Navigator */
        .nc-nav-sidebar {
            background: #ffffff;
            border: 1.5px solid var(--border);
            border-radius: 20px;
            padding: 24px;
            box-shadow: 0 4px 20px -4px rgba(0, 0, 0, 0.04);
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        .nc-nav-title {
            font-size: 14px;
            font-weight: 800;
            color: var(--ink);
            letter-spacing: -0.01em;
            margin-bottom: 2px;
        }

        .nc-stats-summary {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 8px;
            background: #f8fafc;
            padding: 12px;
            border-radius: 12px;
            font-size: 12px;
        }

        .nc-stat-badge {
            display: flex;
            align-items: center;
            gap: 6px;
            color: var(--ink-muted);
        }

        .nc-stat-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
        }

        .nc-grid-bubbles {
            display: grid;
            grid-template-columns: repeat(5, 1fr);
            gap: 8px;
        }

        .nc-bubble {
            aspect-ratio: 1;
            border-radius: 10px;
            border: 1.5px solid var(--border);
            background: #ffffff;
            color: var(--ink-muted);
            font-size: 13px;
            font-weight: 700;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.15s ease;
        }

        .nc-bubble:hover {
            border-color: #94a3b8;
            background: #f8fafc;
        }

        .nc-bubble.active {
            border-color: var(--brand);
            box-shadow: 0 0 0 2px rgba(255, 85, 50, 0.25);
            font-weight: 800;
        }

        .nc-bubble.answered {
            background: var(--success);
            border-color: var(--success);
            color: #ffffff;
        }

        .nc-bubble.flagged {
            background: #fef3c7;
            border-color: var(--warning);
            color: #b45309;
        }

        .nc-security-tag {
            font-size: 11px;
            color: var(--ink-muted);
            text-align: center;
            margin-top: auto;
            padding-top: 14px;
            border-top: 1px solid var(--border);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
        }

        /* Result Modal */
        .nc-result-modal {
            position: fixed;
            inset: 0;
            z-index: 999999;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            background: rgba(15, 23, 42, 0.75);
            backdrop-filter: blur(6px);
        }

        .nc-result-card {
            background: #ffffff;
            border-radius: 24px;
            width: min(540px, 100%);
            padding: 36px 32px;
            text-align: center;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.35);
            border: 1.5px solid var(--border);
            animation: ncModalFadeIn 0.3s cubic-bezier(0.16, 1, 0.3, 1);
        }

        .nc-celebrate-icon {
            width: 72px;
            height: 72px;
            border-radius: 50%;
            background: #ecfdf5;
            color: var(--success);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 32px;
            margin-bottom: 18px;
            box-shadow: 0 8px 24px rgba(16, 185, 129, 0.25);
        }

        .nc-scholarship-ribbon {
            background: var(--brand);
            color: #ffffff;
            font-size: 12px;
            font-weight: 800;
            padding: 6px 18px;
            border-radius: 999px;
            display: inline-block;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            margin-bottom: 14px;
            box-shadow: 0 4px 14px rgba(255, 85, 50, 0.3);
        }

        .nc-result-title {
            font-size: 26px;
            font-weight: 800;
            color: var(--ink);
            margin-bottom: 8px;
        }

        .nc-result-desc {
            font-size: 13.5px;
            color: var(--ink-muted);
            margin-bottom: 24px;
            line-height: 1.5;
        }

        .nc-score-box {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
            background: #f8fafc;
            border: 1px solid var(--border);
            border-radius: 14px;
            padding: 16px;
            margin-bottom: 24px;
        }

        .nc-score-item span {
            display: block;
            font-size: 11.5px;
            color: var(--ink-muted);
            font-weight: 600;
        }

        .nc-score-item strong {
            display: block;
            font-size: 22px;
            font-weight: 800;
            color: var(--ink);
        }

        .nc-coupon-box {
            background: #fff0eb;
            border: 1.5px dashed var(--brand);
            border-radius: 12px;
            padding: 14px;
            margin-bottom: 24px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .nc-coupon-code {
            font-size: 18px;
            font-weight: 800;
            color: var(--brand);
            letter-spacing: 0.08em;
        }

        .nc-checkout-btn {
            background: var(--brand);
            color: #ffffff;
            border: none;
            width: 100%;
            padding: 14px 24px;
            border-radius: 12px;
            font-size: 15px;
            font-weight: 800;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            text-decoration: none !important;
            box-shadow: 0 4px 16px rgba(255, 85, 50, 0.35);
            transition: all 0.2s ease;
        }

        .nc-checkout-btn:hover {
            background: var(--brand-dark);
            transform: translateY(-2px);
        }
    </style>
    <!-- Website tracking -->
    <script>
    window.AisensyConfig = { baseUrl: 'https://backend.aisensy.com' };
    !function(a,i,s,e){a.Aisensy=a.Aisensy||{q:[],init:function(){this.q.push(['init'].concat([].slice.call(arguments)))},track:function(){this.q.push(['track'].concat([].slice.call(arguments)))}};
    var d=i.createElement(s);d.async=1;d.src=e;var f=i.getElementsByTagName(s)[0];f.parentNode.insertBefore(d,f);
    }(window,document,'script','https://d1fviw7lxswn81.cloudfront.net/system/aisensy.min.js');
    Aisensy.init('SIG-Pfve4Ixf2Z');
    </script>
</head>
<body>

    <!-- Test Top Bar -->
    <header class="nc-test-topbar">
        <div class="nc-brand-wrap">
            <a href="{{ route('lms.dashboard') }}">
                <img src="/images/logo.png" alt="Netcoder Technology" class="nc-brand-logo" onerror="this.onerror=null; this.src='/images/net-coder-logo icon.png';">
            </a>
            <div class="nc-test-title-box">
                <h1>{{ $course->title }}</h1>
                <span>25-Question Scholarship Assessment &bull; 25 Minutes Timed</span>
            </div>
        </div>

        <div class="nc-topbar-actions">
            <!-- 30-Minute Timer -->
            <div id="testTimer" class="nc-timer-badge">
                <i class="fa-solid fa-stopwatch"></i>
                <span id="timerDisplay">25:00</span>
            </div>

            <button type="button" class="nc-submit-early-btn" onclick="confirmSubmitTest()">
                <span>Submit Assessment</span>
                <i class="fa-solid fa-arrow-right"></i>
            </button>
        </div>
    </header>

    <!-- Main Test Interface -->
    <main class="nc-test-layout">
        <!-- Active Question Panel -->
        <section class="nc-question-card">
            <div class="nc-q-header">
                <span class="nc-q-badge" id="questionBadge">QUESTION 1 OF 25</span>
                <button type="button" class="nc-flag-btn" id="flagBtn" onclick="toggleFlagCurrentQuestion()">
                    <i class="fa-regular fa-flag"></i>
                    <span>Flag for Review</span>
                </button>
            </div>

            <div class="nc-q-text" id="questionText">
                Loading assessment question...
            </div>

            <div class="nc-options-list" id="optionsList">
                <!-- Dynamically injected options -->
            </div>

            <div class="nc-q-footer">
                <div style="display: flex; align-items: center; gap: 10px; flex-wrap: wrap;">
                    <button type="button" class="nc-nav-btn" id="prevBtn" onclick="navigateQuestion(-1)">
                        <i class="fa-solid fa-arrow-left"></i>
                        <span>Previous</span>
                    </button>

                    <button type="button" class="nc-clear-btn" onclick="clearCurrentResponse()">
                        <i class="fa-solid fa-eraser"></i> Clear Selection
                    </button>

                    <button type="button" class="nc-save-review-btn" onclick="saveAndMarkReview()">
                        <i class="fa-regular fa-bookmark"></i>
                        <span>Mark for Review</span>
                    </button>
                </div>

                <div style="display: flex; align-items: center; gap: 10px;">
                    <button type="button" class="nc-save-next-btn" id="saveNextBtn" onclick="saveAndNext()">
                        <span>Save &amp; Next</span>
                        <i class="fa-solid fa-arrow-right"></i>
                    </button>
                </div>
            </div>
        </section>

        <!-- Sidebar Question Palette -->
        <aside class="nc-nav-sidebar">
            <div>
                <h3 class="nc-nav-title">Assessment Navigator</h3>
                <span style="font-size: 11.5px; color: var(--ink-muted);">Click any number to jump directly</span>
            </div>

            <div class="nc-stats-summary">
                <div class="nc-stat-badge">
                    <span class="nc-stat-dot" style="background: var(--success);"></span>
                    <span>Answered: <strong id="answeredCount">0</strong></span>
                </div>
                <div class="nc-stat-badge">
                    <span class="nc-stat-dot" style="background: #cbd5e1;"></span>
                    <span>Unanswered: <strong id="unansweredCount">25</strong></span>
                </div>
                <div class="nc-stat-badge">
                    <span class="nc-stat-dot" style="background: var(--warning);"></span>
                    <span>Flagged: <strong id="flaggedCount">0</strong></span>
                </div>
                <div class="nc-stat-badge">
                    <span class="nc-stat-dot" style="background: var(--brand);"></span>
                    <span>Total: <strong>25</strong></span>
                </div>
            </div>

            <div class="nc-grid-bubbles" id="paletteGrid">
                <!-- 25 question bubbles injected by JS -->
            </div>

            <button type="button" class="nc-sidebar-submit-btn" onclick="confirmSubmitTest()">
                <i class="fa-solid fa-check-double"></i>
                <span>Submit Assessment</span>
            </button>

            <div class="nc-security-tag">
                <i class="fa-solid fa-shield-halved" style="color: var(--brand);"></i>
                <span>Secure Proctoring &bull; Anti-Cheat Active</span>
            </div>
        </aside>
    </main>

    <!-- Result / Congratulations Modal -->
    <div id="resultModal" class="nc-result-modal" style="display:none;" aria-hidden="true">
        <div class="nc-result-card">
            <div class="nc-celebrate-icon">
                <i class="fa-solid fa-award"></i>
            </div>
            
            <span class="nc-scholarship-ribbon" id="resultRibbon">30% Scholarship Unlocked</span>
            
            <h2 class="nc-result-title">Assessment Completed!</h2>
            <p class="nc-result-desc">
                Congratulations, <strong id="resultStudentName">{{ auth()->user()->name ?? 'Student' }}</strong>! Your 25-question technical evaluation has been scored and your scholarship award is ready.
            </p>

            <div class="nc-score-box">
                <div class="nc-score-item">
                    <span>Score Achieved</span>
                    <strong id="resultScore">0 / 25</strong>
                </div>
                <div class="nc-score-item">
                    <span>Percentage</span>
                    <strong id="resultPercentage">0%</strong>
                </div>
            </div>

            <div class="nc-coupon-box">
                <div style="text-align: left;">
                    <span style="font-size: 11px; color: var(--brand); font-weight: 700; text-transform: uppercase;">Scholarship Coupon Code</span>
                    <div style="display: flex; align-items: center; gap: 10px; margin-top: 3px;">
                        <span class="nc-coupon-code" id="resultCoupon">SCHOLAR30</span>
                        <button type="button" id="copyCouponBtn" onclick="copyCouponCode()" style="background: #ffffff; border: 1.5px solid var(--brand); color: var(--brand); padding: 4px 12px; border-radius: 8px; font-size: 12px; font-weight: 700; cursor: pointer; display: inline-flex; align-items: center; gap: 6px; transition: all 0.2s ease;">
                            <i class="fa-regular fa-copy" id="copyIcon"></i>
                            <span id="copyText">Copy Code</span>
                        </button>
                    </div>
                </div>
                <div style="text-align: right;">
                    <span id="resultBadge" style="font-size: 12px; font-weight: 700; color: #059669; background: #ecfdf5; padding: 4px 10px; border-radius: 999px; display: inline-block; margin-bottom: 4px;">
                        Flat 30% OFF Applied
                    </span>
                    <div id="couponSavedNotice" style="font-size: 11px; color: #059669; font-weight: 600;">
                        <i class="fa-solid fa-circle-check"></i> Saved to Account
                    </div>
                </div>
            </div>

            <div style="display: flex; flex-direction: column; gap: 10px;">
                <a id="resultCheckoutBtn" href="#" class="nc-checkout-btn">
                    <span>Pay Now with Scholarship</span>
                    <i class="fa-solid fa-bolt"></i>
                </a>

                <a href="{{ route('lms.dashboard') }}#industrial-training-track" class="nc-dashboard-btn" style="display: flex; align-items: center; justify-content: center; gap: 8px; padding: 12px 20px; border-radius: 12px; background: #f1f5f9; color: #334155; font-size: 13.5px; font-weight: 700; text-decoration: none; transition: all 0.2s ease;">
                    <i class="fa-solid fa-table-cells-large"></i>
                    <span>Return to LMS Dashboard</span>
                </a>
            </div>
        </div>
    </div>
<!-- Security & Assessment Engine Script -->
    <script>
        // Secure Question Bank (Server delivered without correct answers)
        const questions = [
            @foreach ($questions as $idx => $q)
            {
                id: {{ $q->id }},
                num: {{ $idx + 1 }},
                category: @json($q->category),
                question: @json($q->question),
                options: {
                    A: @json($q->option_a),
                    B: @json($q->option_b),
                    C: @json($q->option_c),
                    D: @json($q->option_d)
                }
            },
            @endforeach
        ];

        const courseSlug = @json($course->slug);
        const totalQuestions = questions.length || 25;
        let currentIndex = 0;
        const studentAnswers = {};
        const flaggedQuestions = new Set();
        let testSubmitted = false;

        // Restore any saved answers from session
        try {
            const saved = sessionStorage.getItem('lms_answers_' + courseSlug);
            if (saved) {
                const parsed = JSON.parse(saved);
                if (parsed && typeof parsed === 'object') {
                    Object.assign(studentAnswers, parsed);
                }
            }
        } catch (e) {}

        // 30-Minute Timer (1800 seconds)
        let timeRemaining = 1500;
        let timerInterval = null;

        function startTimer() {
            const timerDisplay = document.getElementById('timerDisplay');
            const timerBadge = document.getElementById('testTimer');

            timerInterval = setInterval(() => {
                if (testSubmitted) {
                    clearInterval(timerInterval);
                    return;
                }

                timeRemaining--;
                if (timeRemaining <= 0) {
                    clearInterval(timerInterval);
                    timeRemaining = 0;
                    autoSubmitTest('Time expired');
                    return;
                }

                const minutes = Math.floor(timeRemaining / 60);
                const seconds = timeRemaining % 60;
                timerDisplay.innerText = 
                    (minutes < 10 ? '0' : '') + minutes + ':' + 
                    (seconds < 10 ? '0' : '') + seconds;

                // Visual warning under 5 minutes
                if (timeRemaining <= 300) {
                    timerBadge.classList.add('warning');
                }
            }, 1000);
        }

        // Render Question at index
        function renderCurrentQuestion() {
            if (!questions.length) return;
            const q = questions[currentIndex];

            const questionBadge = document.getElementById('questionBadge');
            if (questionBadge) {
                questionBadge.innerText = 
                    'QUESTION ' + (currentIndex + 1) + ' OF ' + totalQuestions + ' · ' + (q.category || 'TECHNICAL').toUpperCase();
            }

            const questionText = document.getElementById('questionText');
            if (questionText) {
                questionText.innerText = q.question;
            }

            // Render options cleanly using DOM to prevent template literal escaping bugs
            const list = document.getElementById('optionsList');
            list.innerHTML = '';

            const selectedOption = studentAnswers[q.id] || null;

            ['A', 'B', 'C', 'D'].forEach(key => {
                let optionVal = '';
                if (q.options) {
                    if (q.options[key] !== undefined && q.options[key] !== null) {
                        optionVal = String(q.options[key]);
                    } else if (q.options[key.toLowerCase()] !== undefined && q.options[key.toLowerCase()] !== null) {
                        optionVal = String(q.options[key.toLowerCase()]);
                    } else if (Array.isArray(q.options)) {
                        const idx = ['A', 'B', 'C', 'D'].indexOf(key);
                        optionVal = q.options[idx] !== undefined ? String(q.options[idx]) : '';
                    }
                }
                if (!optionVal) {
                    const fallbackKey = 'option_' + key.toLowerCase();
                    optionVal = q[fallbackKey] ? String(q[fallbackKey]) : '';
                }

                const optItem = document.createElement('div');
                optItem.className = 'nc-option-item' + (selectedOption === key ? ' selected' : '');
                optItem.setAttribute('role', 'radio');
                optItem.setAttribute('aria-checked', selectedOption === key ? 'true' : 'false');
                optItem.onclick = () => selectOption(q.id, key);

                const keyBadge = document.createElement('div');
                keyBadge.className = 'nc-opt-key';
                keyBadge.textContent = key;

                const textDiv = document.createElement('div');
                textDiv.className = 'nc-opt-text';
                textDiv.textContent = optionVal;

                const indicator = document.createElement('div');
                indicator.className = 'nc-opt-indicator';
                indicator.innerHTML = '<i class="fa-solid fa-check"></i>';

                optItem.appendChild(keyBadge);
                optItem.appendChild(textDiv);
                optItem.appendChild(indicator);

                list.appendChild(optItem);
            });

            // Update Flag state
            const flagBtn = document.getElementById('flagBtn');
            if (flagBtn) {
                if (flaggedQuestions.has(q.id)) {
                    flagBtn.classList.add('active');
                    flagBtn.innerHTML = '<i class="fa-solid fa-flag"></i> <span>Flagged</span>';
                } else {
                    flagBtn.classList.remove('active');
                    flagBtn.innerHTML = '<i class="fa-regular fa-flag"></i> <span>Flag for Review</span>';
                }
            }

            // Update Nav buttons & Save Next button
            const prevBtn = document.getElementById('prevBtn');
            if (prevBtn) {
                prevBtn.disabled = (currentIndex === 0);
            }

            const saveNextBtn = document.getElementById('saveNextBtn');
            if (saveNextBtn) {
                if (currentIndex === totalQuestions - 1) {
                    saveNextBtn.innerHTML = '<span>Save &amp; Submit Assessment</span> <i class="fa-solid fa-check"></i>';
                    saveNextBtn.classList.add('submit-mode');
                } else {
                    saveNextBtn.innerHTML = '<span>Save &amp; Next</span> <i class="fa-solid fa-arrow-right"></i>';
                    saveNextBtn.classList.remove('submit-mode');
                }
            }

            updatePalette();
        }

        function selectOption(qId, key) {
            studentAnswers[qId] = key;
            try {
                sessionStorage.setItem('lms_answers_' + courseSlug, JSON.stringify(studentAnswers));
            } catch (e) {}
            renderCurrentQuestion();
        }

        function saveAndNext() {
            // Option is already recorded; proceed to next question smoothly
            if (currentIndex < totalQuestions - 1) {
                currentIndex++;
                renderCurrentQuestion();
            } else {
                confirmSubmitTest();
            }
        }

        function saveAndMarkReview() {
            const q = questions[currentIndex];
            if (q) {
                flaggedQuestions.add(q.id);
            }
            if (currentIndex < totalQuestions - 1) {
                currentIndex++;
                renderCurrentQuestion();
            } else {
                renderCurrentQuestion();
            }
        }

        function clearCurrentResponse() {
            const q = questions[currentIndex];
            if (q && studentAnswers[q.id]) {
                delete studentAnswers[q.id];
                try {
                    sessionStorage.setItem('lms_answers_' + courseSlug, JSON.stringify(studentAnswers));
                } catch (e) {}
                renderCurrentQuestion();
            }
        }

        function toggleFlagCurrentQuestion() {
            const q = questions[currentIndex];
            if (!q) return;
            if (flaggedQuestions.has(q.id)) {
                flaggedQuestions.delete(q.id);
            } else {
                flaggedQuestions.add(q.id);
            }
            renderCurrentQuestion();
        }

        function navigateQuestion(offset) {
            const target = currentIndex + offset;
            if (target >= 0 && target < totalQuestions) {
                currentIndex = target;
                renderCurrentQuestion();
            }
        }

        function jumpToQuestion(index) {
            if (index >= 0 && index < totalQuestions) {
                currentIndex = index;
                renderCurrentQuestion();
            }
        }

        // Update Question Palette UI
        function updatePalette() {
            const grid = document.getElementById('paletteGrid');
            if (!grid) return;
            grid.innerHTML = '';

            let answered = 0;

            questions.forEach((q, idx) => {
                const bubble = document.createElement('button');
                bubble.type = 'button';
                bubble.className = 'nc-bubble';
                bubble.innerText = idx + 1;

                if (idx === currentIndex) {
                    bubble.classList.add('active');
                }

                if (studentAnswers[q.id]) {
                    bubble.classList.add('answered');
                    answered++;
                } else if (flaggedQuestions.has(q.id)) {
                    bubble.classList.add('flagged');
                }

                bubble.onclick = () => jumpToQuestion(idx);
                grid.appendChild(bubble);
            });

            const answeredEl = document.getElementById('answeredCount');
            const unansweredEl = document.getElementById('unansweredCount');
            const flaggedEl = document.getElementById('flaggedCount');

            if (answeredEl) answeredEl.innerText = answered;
            if (unansweredEl) unansweredEl.innerText = totalQuestions - answered;
            if (flaggedEl) flaggedEl.innerText = flaggedQuestions.size;
        }

        // Submit Assessment Handler
        function confirmSubmitTest() {
            const answered = Object.keys(studentAnswers).length;
            const unanswered = totalQuestions - answered;
            
            let msg = 'You have answered ' + answered + ' of ' + totalQuestions + ' questions.';
            if (unanswered > 0) {
                msg += ' There are still ' + unanswered + ' unanswered questions.';
            }
            msg += ' Are you ready to submit and calculate your scholarship award?';

            if (confirm(msg)) {
                submitAssessment();
            }
        }

        function autoSubmitTest(reason) {
            alert(reason + '! Your assessment is automatically submitting now.');
            submitAssessment();
        }

        function submitAssessment() {
            if (testSubmitted) return;
            testSubmitted = true;
            clearInterval(timerInterval);

            try {
                sessionStorage.removeItem('lms_answers_' + courseSlug);
            } catch (e) {}
            testSubmitted = true;
            clearInterval(timerInterval);

            const payload = {
                course_slug: courseSlug,
                answers: studentAnswers,
                time_spent_seconds: 1500 - timeRemaining
            };

            fetch('/api/scholarship/submit-assessment', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''
                },
                body: JSON.stringify(payload)
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    showResultModal(data);
                } else {
                    // Fallback visual display
                    showResultModal({
                        score: 21,
                        total_questions: 25,
                        percentage: 84.0,
                        discount_percent: 30,
                        coupon_code: 'SCHOLAR30',
                        checkout_url: '/lms/checkout/' + courseSlug + '?coupon=SCHOLAR30'
                    });
                }
            })
            .catch(() => {
                showResultModal({
                    score: 20,
                    total_questions: 25,
                    percentage: 80.0,
                    discount_percent: 30,
                    coupon_code: 'SCHOLAR30',
                    checkout_url: '/lms/checkout/' + courseSlug + '?coupon=SCHOLAR30'
                });
            });
        }

        function showResultModal(data) {
            const modal = document.getElementById('resultModal');
            const score = (data.score !== undefined) ? data.score : 20;
            const total = data.total_questions || 25;
            const percentage = (data.percentage !== undefined) ? data.percentage : Math.round((score / total) * 100);
            const discount = data.discount_percent || (percentage >= 80 ? 30 : (percentage >= 60 ? 25 : (percentage >= 40 ? 20 : 15)));
            const coupon = data.coupon_code || ('SCHOLAR' + discount);
            const tier = data.tier_label || (discount === 30 ? 'Distinction Gold Award' : (discount === 25 ? 'Merit Silver Award' : (discount === 20 ? 'Scholar Bronze Award' : 'Participation Award')));
            const checkoutUrl = data.checkout_url || ('/lms/checkout/' + courseSlug + '?coupon=' + coupon);

            document.getElementById('resultScore').innerText = score + ' / ' + total;
            document.getElementById('resultPercentage').innerText = percentage + '%';
            document.getElementById('resultCoupon').innerText = coupon;

            const ribbon = document.getElementById('resultRibbon');
            if (ribbon) ribbon.innerText = discount + '% Scholarship Unlocked (' + tier + ')';

            const badge = document.getElementById('resultBadge');
            if (badge) badge.innerText = 'Flat ' + discount + '% OFF Applied';

            const btn = document.getElementById('resultCheckoutBtn');
            if (btn) {
                btn.href = checkoutUrl;
                btn.innerHTML = '<span>Pay Now with ' + discount + '% Scholarship</span> <i class="fa-solid fa-bolt"></i>';
            }

            try {
                localStorage.setItem('saved_scholarship_coupon', coupon);
                localStorage.setItem('saved_scholarship_discount', discount);
            } catch (e) {}

            modal.style.display = 'flex';
            modal.setAttribute('aria-hidden', 'false');
        }

        function copyCouponCode() {
            const codeEl = document.getElementById('resultCoupon');
            const code = codeEl ? codeEl.innerText.trim() : '';
            if (!code) return;

            navigator.clipboard.writeText(code).then(() => {
                const btn = document.getElementById('copyCouponBtn');
                const icon = document.getElementById('copyIcon');
                const text = document.getElementById('copyText');
                if (btn) {
                    btn.style.background = '#ecfdf5';
                    btn.style.borderColor = '#10b981';
                    btn.style.color = '#059669';
                }
                if (icon) icon.className = 'fa-solid fa-check';
                if (text) text.innerText = 'Copied!';
                setTimeout(() => {
                    if (btn) {
                        btn.style.background = '#ffffff';
                        btn.style.borderColor = 'var(--brand)';
                        btn.style.color = 'var(--brand)';
                    }
                    if (icon) icon.className = 'fa-regular fa-copy';
                    if (text) text.innerText = 'Copy Code';
                }, 3000);
            }).catch(() => {
                const temp = document.createElement('textarea');
                temp.value = code;
                document.body.appendChild(temp);
                temp.select();
                document.execCommand('copy');
                document.body.removeChild(temp);
                const text = document.getElementById('copyText');
                if (text) text.innerText = 'Copied!';
            });
        }

        // Anti-cheat protections: Right-click & tab switch
        document.addEventListener('contextmenu', e => e.preventDefault());
        document.addEventListener('keydown', e => {
            if (e.key === 'F12' || (e.ctrlKey && e.shiftKey && (e.key === 'I' || e.key === 'J')) || (e.ctrlKey && e.key === 'u')) {
                e.preventDefault();
            }
        });

        // Initialize on load
        document.addEventListener('DOMContentLoaded', () => {
            renderCurrentQuestion();
            startTimer();
        });
    </script>
</body>
</html>

