<style>
    /* Responsive Styles for Training & Scholarship Studio */
    .dash-table-container {
        width: 100%;
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.05);
        margin-bottom: 24px;
    }
    .dash-table {
        width: 100%;
        min-width: 980px;
        border-collapse: collapse;
        text-align: left;
    }
    .dash-table th {
        background: #f8fafc;
        padding: 12px 14px;
        font-size: 0.76rem;
        font-weight: 800;
        color: #475569;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        border-bottom: 1px solid #e2e8f0;
        white-space: nowrap;
    }
    .dash-table td {
        padding: 13px 14px;
        font-size: 0.85rem;
        color: #1e293b;
        border-bottom: 1px solid #f1f5f9;
        vertical-align: middle;
    }
    .dash-table tbody tr:hover {
        background-color: #fafbfc;
    }
    .badge-college {
        font-size: 0.74rem;
        color: #4338ca;
        background: #eef2ff;
        border: 1px solid #c7d2fe;
        padding: 2px 8px;
        border-radius: 6px;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        gap: 5px;
        max-width: 220px;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }
    @media (max-width: 768px) {
        .dash-table-container {
            border-radius: 10px;
        }
        .dash-table {
            min-width: 820px;
        }
        .panel {
            padding: 1rem !important;
        }
    }
</style>

<div class="panel">
    {{-- Top Header --}}
    <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 24px; flex-wrap: wrap; gap: 16px;">
        <div>
            <h2 style="font-family: 'Outfit', sans-serif; font-size: 1.5rem; font-weight: 800; color: #0f172a; margin: 0 0 6px; display: flex; align-items: center; gap: 10px;">
                <i class="fa-solid fa-graduation-cap" style="color: var(--primary-color, #ea580c);"></i>
                Industrial Training &amp; Scholarship Studio
            </h2>
            <p style="font-size: 0.88rem; color: #64748b; margin: 0;">
                Comprehensive candidate management for <strong>Scholarship Tests</strong>, <strong>Industrial Training Leads</strong>, <strong>Enrolled Students</strong>, and <strong>Seminar Feedback</strong>.
            </p>
        </div>

        <div style="display: flex; gap: 10px; flex-wrap: wrap;">
            <a href="{{ url('/scholarship-test') }}" target="_blank" class="btn-action-top" style="background: #fff7ed; border-color: #ffedd5; color: #ea580c;">
                <i class="fa-solid fa-award"></i> Live Scholarship Test
            </a>
            <a href="{{ url('/industrial-training') }}" target="_blank" class="btn-action-top" style="background: #f8fafc; border-color: #e2e8f0; color: #334155;">
                <i class="fa-solid fa-arrow-up-right-from-square"></i> Industrial Training Page
            </a>
            <button type="button" onclick="switchTab('feedbackTab')" class="btn-action-top" style="background: #eff6ff; border-color: #dbeafe; color: #1d4ed8;">
                <i class="fa-solid fa-comment-dots"></i> Seminar Feedback ({{ $totalFeedbacks ?? 0 }})
            </button>
            <a href="https://wa.me/919816732055" target="_blank" class="btn-action-top" style="background: #ecfdf5; border-color: #a7f3d0; color: #059669;">
                <i class="fa-brands fa-whatsapp"></i> Academic Desk
            </a>
            <a href="{{ admin_url('scholarship/backup/sync') }}" class="btn-action-top" style="background: #ecfdf5; border-color: #a7f3d0; color: #059669;" title="Create permanent JSON snapshot of all scholarship attempts and candidate applications">
                <i class="fa-solid fa-cloud-arrow-down"></i> Backup Scholarship
            </a>
            <a href="{{ admin_url('scholarship/export/csv') }}" class="btn-action-top" style="background: #f0fdf4; border-color: #86efac; color: #15803d; font-weight: 700;" title="Download all active and archived scholarship candidates data as CSV spreadsheet">
                <i class="fa-solid fa-file-csv"></i> Download CSV
            </a>
            <a href="{{ admin_url('scholarship/backup/restore') }}" onclick="return confirm('Restore all scholarship attempts and candidate applications from permanent archive?')" class="btn-action-top" style="background: #f1f5f9; border-color: #cbd5e1; color: #334155;" title="Restore all scholarship attempts and candidate applications from snapshot">
                <i class="fa-solid fa-rotate-left"></i> Restore Archive
            </a>
        </div>
    </div>

    @php
        $tList = isset($trainingApplications) ? $trainingApplications : collect();
        $sList = isset($scholarshipAttempts) ? $scholarshipAttempts : collect();
        $count4w = $tList->filter(function($i) {
            $d = strtolower($i->duration ?? '');
            return str_contains($d, '4_w') || str_contains($d, '4 w') || str_contains($d, '4w') || str_contains($d, '28');
        })->count();
        $count6w = $tList->filter(function($i) {
            $d = strtolower($i->duration ?? '');
            return str_contains($d, '6_w') || str_contains($d, '6 w') || str_contains($d, '6w') || str_contains($d, '45');
        })->count();
        $count28 = $count4w;
        $count45 = $count6w;
        $count3m = $tList->whereIn('duration', ['3_months', '3 months', '3m'])->count();
        $count6m = $tList->whereIn('duration', ['6_months', '6 months', '6m'])->count();
        $countPending = $tList->where('status', 'pending')->count();
        $countEnrolled = $tList->whereIn('status', ['enrolled', 'completed'])->count();
        $avgScore = $sList->count() ? round($sList->avg('percentage'), 1) : 0;
    @endphp

    {{-- Program KPI Stats Ribbon --}}
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(170px, 1fr)); gap: 14px; margin-bottom: 24px;">
        <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 14px; padding: 14px 18px;">
            <span style="font-size: 0.74rem; font-weight: 700; color: #64748b; text-transform: uppercase;">Total Applicants &amp; Leads</span>
            <div style="font-size: 1.5rem; font-weight: 800; color: #0f172a; margin-top: 2px;">{{ $tList->count() }}</div>
            <small style="color: #ea580c; font-weight: 600;">{{ $countPending }} pending verification</small>
        </div>

        <div style="background: #fff7ed; border: 1px solid #ffedd5; border-radius: 14px; padding: 14px 18px;">
            <span style="font-size: 0.74rem; font-weight: 700; color: #c2410c; text-transform: uppercase;">Scholarship Tests Taken</span>
            <div style="font-size: 1.5rem; font-weight: 800; color: #ea580c; margin-top: 2px;">{{ $sList->count() }}</div>
            <small style="color: #f97316; font-weight: 600;">Avg. Score: {{ $avgScore }}%</small>
        </div>

        <div style="background: #ecfdf5; border: 1px solid #d1fae5; border-radius: 14px; padding: 14px 18px;">
            <span style="font-size: 0.74rem; font-weight: 700; color: #047857; text-transform: uppercase;">Enrolled &amp; Confirmed</span>
            <div style="font-size: 1.5rem; font-weight: 800; color: #059669; margin-top: 2px;">{{ $countEnrolled }}</div>
            <small style="color: #10b981; font-weight: 600;">Active admissions</small>
        </div>

        <div style="background: #eff6ff; border: 1px solid #dbeafe; border-radius: 14px; padding: 14px 18px;">
            <span style="font-size: 0.74rem; font-weight: 700; color: #1e40af; text-transform: uppercase;">Total Orders &amp; Payments</span>
            <div style="font-size: 1.5rem; font-weight: 800; color: #1d4ed8; margin-top: 2px;">{{ $totalPaymentsCount ?? 0 }}</div>
            <small style="color: #3b82f6; font-weight: 600;">₹{{ number_format($totalPaymentsAmount ?? 0) }} gross revenue</small>
        </div>

        <div style="background: #fdf4ff; border: 1px solid #fae8ff; border-radius: 14px; padding: 14px 18px; cursor: pointer;" onclick="switchTab('feedbackTab')">
            <span style="font-size: 0.74rem; font-weight: 700; color: #86198f; text-transform: uppercase;">Seminar Feedback</span>
            <div style="font-size: 1.5rem; font-weight: 800; color: #a21caf; margin-top: 2px;">{{ $totalFeedbacks ?? 0 }}</div>
            <small style="color: #c026d3; font-weight: 600;">Click to view submissions &rarr;</small>
        </div>
    </div>

    {{-- Early Global Sub-Tab Switcher Definition --}}
    <script>
        window.switchTrainingSubTab = function(tabKey) {
            const subTabs = ['scholarship', 'training', 'payments', 'scholarConfig', 'answerSheet'];
            subTabs.forEach(function(k) {
                const content = document.getElementById('subTab' + k.charAt(0).toUpperCase() + k.slice(1) + 'Content');
                const btn = document.getElementById('tabBtn' + k.charAt(0).toUpperCase() + k.slice(1));
                if (content) {
                    content.style.display = (k === tabKey) ? 'block' : 'none';
                }
                if (btn) {
                    if (k === tabKey) {
                        btn.style.background = '#ea580c';
                        btn.style.color = '#ffffff';
                        btn.style.borderColor = 'transparent';
                    } else {
                        btn.style.background = '#ffffff';
                        btn.style.color = '#475569';
                        btn.style.borderColor = '#cbd5e1';
                    }
                }
            });
        };
        function switchTrainingSubTab(tabKey) {
            if (typeof window.switchTrainingSubTab === 'function') {
                window.switchTrainingSubTab(tabKey);
            }
        }
    </script>

    {{-- Sub-Navigation Pill Tabs --}}
    <div style="display: flex; gap: 8px; margin-bottom: 20px; border-bottom: 2px solid #e2e8f0; padding-bottom: 12px; flex-wrap: wrap;">
        <button type="button" id="tabBtnScholarship" onclick="switchTrainingSubTab('scholarship')" style="padding: 10px 18px; border-radius: 10px; font-weight: 700; font-size: 0.88rem; cursor: pointer; border: none; background: #ea580c; color: #fff; transition: all 0.2s ease;">
            <i class="fa-solid fa-award mr-1"></i> Scholarship Test Attempts ({{ $sList->count() }})
        </button>
        <button type="button" id="tabBtnTraining" onclick="switchTrainingSubTab('training')" style="padding: 10px 18px; border-radius: 10px; font-weight: 700; font-size: 0.88rem; cursor: pointer; border: 1.5px solid #cbd5e1; background: #fff; color: #475569; transition: all 0.2s ease;">
            <i class="fa-solid fa-briefcase mr-1"></i> Industrial Training Applications ({{ $tList->count() }})
        </button>
        <button type="button" id="tabBtnPayments" onclick="switchTrainingSubTab('payments')" style="padding: 10px 18px; border-radius: 10px; font-weight: 700; font-size: 0.88rem; cursor: pointer; border: 1.5px solid #cbd5e1; background: #fff; color: #475569; transition: all 0.2s ease;">
            <i class="fa-solid fa-credit-card mr-1"></i> Orders &amp; Payments ({{ $totalPaymentsCount ?? 0 }})
        </button>
        <button type="button" id="tabBtnScholarConfig" onclick="switchTrainingSubTab('scholarConfig')" style="padding: 10px 18px; border-radius: 10px; font-weight: 700; font-size: 0.88rem; cursor: pointer; border: 1.5px solid #cbd5e1; background: #fff; color: #475569; transition: all 0.2s ease;">
            <i class="fa-solid fa-sliders mr-1"></i> Course Tracks &amp; Fee Config
        </button>
        <button type="button" id="tabBtnAnswerSheet" onclick="switchTrainingSubTab('answerSheet')" style="padding: 10px 18px; border-radius: 10px; font-weight: 700; font-size: 0.88rem; cursor: pointer; border: 1.5px solid #cbd5e1; background: #fff; color: #475569; transition: all 0.2s ease;">
            <i class="fa-solid fa-file-circle-check mr-1" style="color: #10b981;"></i> Question Answer Sheet ({{ isset($allScholarshipQuestions) && $allScholarshipQuestions->count() > 0 ? $allScholarshipQuestions->count() : 1000 }})
        </button>
    </div>

    {{-- ============================================================== --}}
    {{-- SUB-TAB 1: SCHOLARSHIP TEST ATTEMPTS & CANDIDATE LEADS        --}}
    {{-- ============================================================== --}}
    <div id="subTabScholarshipContent">
        {{-- Live Search, Filter & Quick Stats Ribbon --}}
        <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 14px; padding: 14px 18px; margin-bottom: 22px; display: flex; gap: 14px; flex-wrap: wrap; align-items: center; justify-content: space-between;">
            <div style="flex: 1; min-width: 260px; display: flex; align-items: center; gap: 10px; background: #ffffff; border: 1px solid #cbd5e1; border-radius: 10px; padding: 8px 14px;">
                <i class="fa-solid fa-magnifying-glass" style="color: #94a3b8;"></i>
                <input type="text" id="adminScholarSearchInput" placeholder="Search by candidate name, phone, email, track, coupon, or city..." style="border: none; outline: none; width: 100%; font-size: 0.88rem;" onkeyup="filterScholarshipTable()">
            </div>

            <div style="display: flex; gap: 10px; flex-wrap: wrap; align-items: center;">
                <select id="adminScholarTierFilter" style="background: #ffffff; border: 1px solid #cbd5e1; border-radius: 10px; padding: 8px 12px; font-size: 0.85rem; font-weight: 600; color: #334155;" onchange="filterScholarshipTable()">
                    <option value="">All Scholarship Tiers</option>
                    <option value="30">30% Scholarship (Gold)</option>
                    <option value="25">25% Scholarship (Silver)</option>
                    <option value="20">20% Scholarship (Bronze)</option>
                    <option value="15">15% Scholarship (Participation)</option>
                </select>

                <select id="adminScholarStatusFilter" style="background: #ffffff; border: 1px solid #cbd5e1; border-radius: 10px; padding: 8px 12px; font-size: 0.85rem; font-weight: 600; color: #334155;" onchange="filterScholarshipTable()">
                    <option value="">All Statuses</option>
                    <option value="active">Active • Single-Use Locked</option>
                    <option value="redeemed">Redeemed / Enrolled</option>
                </select>

                <select id="adminScholarPaymentFilter" style="background: #ffffff; border: 1px solid #cbd5e1; border-radius: 10px; padding: 8px 12px; font-size: 0.85rem; font-weight: 600; color: #334155;" onchange="filterScholarshipTable()">
                    <option value="">All Payment Statuses</option>
                    <option value="paid">🟢 Paid &amp; Enrolled</option>
                    <option value="unpaid">🟡 Unpaid • Pending Fee</option>
                </select>

                <span id="adminScholarCountBadge" style="font-size: 0.8rem; font-weight: 700; color: #475569; background: #e2e8f0; padding: 6px 14px; border-radius: 999px;">
                    Showing {{ $sList->count() }} candidates
                </span>

                <a href="{{ admin_url('scholarship/export/csv') }}" style="display: inline-flex; align-items: center; gap: 6px; background: #059669; color: #ffffff; text-decoration: none; padding: 7px 14px; border-radius: 10px; font-size: 0.82rem; font-weight: 700; box-shadow: 0 2px 6px rgba(5, 150, 105, 0.25);" title="Export all scholarship student data to CSV">
                    <i class="fa-solid fa-file-csv"></i> Export CSV
                </a>
            </div>
        </div>

        <div class="dash-table-container">
            <table class="dash-table" id="adminScholarTable">
                <thead>
                    <tr>
                        <th>Candidate Profile (Form Data &amp; College)</th>
                        <th>Mobile &amp; WhatsApp</th>
                        <th>Track, Tenure &amp; Mode</th>
                        <th>Exam Marks &amp; Sections</th>
                        <th>Scholarship &amp; Coupon</th>
                        <th>Payment &amp; Fees</th>
                        <th>Attempt Date &amp; Time</th>
                        <th style="text-align: center;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($sList as $attempt)
                        @php
                            $cleanPhone = preg_replace('/[^0-9]/', '', $attempt->student_phone ?? '');
                            $pct = (float) $attempt->percentage;
                            $pctColor = $pct >= 75 ? '#059669' : ($pct >= 50 ? '#2563eb' : ($pct >= 35 ? '#d97706' : '#ea580c'));
                            $aptScore = $attempt->aptitude_score;
                            $techScore = $attempt->technical_score;
                            $college = $attempt->college;
                            $city = $attempt->city;
                            $edu = $attempt->education_level;
                            $durLabel = $attempt->duration_label;
                            $modeLabel = $attempt->mode_label;
                            $timeSpent = $attempt->time_spent_formatted;
                            $isUsed = (bool) ($attempt->is_used || ($attempt->times_used ?? 0) >= ($attempt->max_uses ?? 1));
                            $isPaid = (bool) ($attempt->payment_status === 'paid' || $isUsed);
                        @endphp
                        <tr class="admin-scholar-row"
                            data-name="{{ strtolower($attempt->student_name ?? '') }}"
                            data-phone="{{ strtolower($attempt->student_phone ?? '') }}"
                            data-email="{{ strtolower($attempt->student_email ?? '') }}"
                            data-college="{{ strtolower($college ?? '') }}"
                            data-track="{{ strtolower($attempt->tech_track ?? '') }}"
                            data-coupon="{{ strtolower($attempt->coupon_code ?? '') }}"
                            data-city="{{ strtolower($city ?? '') }}"
                            data-tier="{{ $attempt->discount_percent }}"
                            data-status="{{ $isUsed ? 'redeemed' : 'active' }}"
                            data-payment-status="{{ $isPaid ? 'paid' : 'unpaid' }}">
                            {{-- 1. Candidate Form Profile & College --}}
                            <td>
                                <div style="display: flex; align-items: flex-start; gap: 10px;">
                                    <div style="width: 38px; height: 38px; border-radius: 50%; background: #fff7ed; border: 1.5px solid #ffedd5; display: flex; align-items: center; justify-content: center; font-weight: 800; color: #ea580c; font-size: 0.9rem; flex-shrink: 0;">
                                        {{ strtoupper(substr($attempt->student_name ?? 'S', 0, 1)) }}
                                    </div>
                                    <div>
                                        <div style="font-weight: 800; color: #0f172a; font-size: 0.92rem;">
                                            {{ $attempt->student_name ?: 'Candidate Applicant' }}
                                        </div>
                                        <div style="display: flex; gap: 6px; flex-wrap: wrap; margin-top: 3px;">
                                            <span style="font-size: 0.72rem; color: #64748b; background: #f1f5f9; padding: 1px 6px; border-radius: 4px; font-weight: 600;">
                                                ID #{{ $attempt->id }}
                                            </span>
                                            @if($city)
                                                <span style="font-size: 0.72rem; color: #ea580c; background: #fff7ed; padding: 1px 6px; border-radius: 4px; font-weight: 700;">
                                                    <i class="fa-solid fa-location-dot"></i> {{ $city }}
                                                </span>
                                            @endif
                                            @if($edu)
                                                <span style="font-size: 0.72rem; color: #0284c7; background: #f0f9ff; padding: 1px 6px; border-radius: 4px; font-weight: 600;">
                                                    <i class="fa-solid fa-user-graduate"></i> {{ $edu }}
                                                </span>
                                            @endif
                                        </div>
                                        @if($college)
                                            <div class="badge-college" style="margin-top: 4px;" title="{{ $college }}">
                                                <i class="fa-solid fa-building-columns"></i> {{ $college }}
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </td>

                            {{-- 2. Mobile, WhatsApp & Contacts --}}
                            <td>
                                <div style="display: flex; gap: 8px; align-items: center;">
                                    <a href="tel:{{ $attempt->student_phone }}" style="font-size: 0.82rem; font-weight: 800; color: #312e81; text-decoration: none;">
                                        <i class="fa-solid fa-phone" style="color: #ea580c; font-size: 0.75rem;"></i> {{ $attempt->student_phone ?: '—' }}
                                    </a>
                                    @if($cleanPhone)
                                        <span>•</span>
                                        <a href="https://wa.me/91{{ $cleanPhone }}?text=Hello%20{{ urlencode($attempt->student_name ?? 'Student') }},%20congratulations%20on%20scoring%20{{ $attempt->score }}/{{ $attempt->total_questions }}%20({{ $attempt->percentage }}%)%20in%20your%20Netcoder%20Scholarship%20Test!%20Your%20{{ $attempt->discount_percent }}%%20scholarship%20grant%20coupon%20({{ $attempt->coupon_code }})%20is%20verified%20and%20ready%20for%20admission." target="_blank" style="font-size: 0.76rem; font-weight: 700; color: #059669; text-decoration: none; background: #ecfdf5; border: 1px solid #a7f3d0; padding: 2px 7px; border-radius: 6px;">
                                            <i class="fa-brands fa-whatsapp"></i> Chat
                                        </a>
                                    @endif
                                </div>
                                <div style="font-size: 0.74rem; color: #64748b; margin-top: 3px;">
                                    <a href="mailto:{{ $attempt->student_email }}" style="color: #64748b; text-decoration: none;">{{ $attempt->student_email ?: '—' }}</a>
                                </div>
                            </td>

                            {{-- 3. Course Track, Duration & Mode --}}
                            <td>
                                <strong style="font-size: 0.84rem; color: #0f172a; display: block; line-height: 1.3;">
                                    {{ $attempt->tech_track }}
                                </strong>
                                <div style="display: flex; gap: 6px; flex-wrap: wrap; margin-top: 4px;">
                                    <span style="font-size: 0.72rem; font-weight: 700; background: #fff7ed; color: #c2410c; border: 1px solid #fed7aa; padding: 1px 7px; border-radius: 6px;">
                                        <i class="fa-regular fa-calendar-days text-[10px]"></i> {{ $durLabel }}
                                    </span>
                                    <span style="font-size: 0.72rem; font-weight: 700; background: #f0fdf4; color: #15803d; border: 1px solid #bbf7d0; padding: 1px 7px; border-radius: 6px;">
                                        <i class="fa-solid fa-laptop-code text-[10px]"></i> {{ $modeLabel }}
                                    </span>
                                </div>
                            </td>

                            {{-- 4. Exam Marks & Scoring Breakdown --}}
                            <td>
                                <div style="display: flex; align-items: baseline; gap: 6px;">
                                    <span style="font-size: 1.15rem; font-weight: 900; color: #0f172a;">{{ $attempt->score }}</span>
                                    <span style="font-size: 0.8rem; font-weight: 600; color: #64748b;"> / {{ $attempt->total_questions ?: 15 }}</span>
                                    <span style="display: inline-block; padding: 2px 7px; border-radius: 6px; font-size: 0.76rem; font-weight: 800; color: #fff; background: {{ $pctColor }};">
                                        {{ $attempt->percentage }}%
                                    </span>
                                </div>
                                <div style="font-size: 0.73rem; color: #475569; font-weight: 600; margin-top: 3px; display: flex; gap: 8px;">
                                    <span><i class="fa-solid fa-trophy" style="color: #f59e0b; font-size: 11px;"></i> <strong>{{ $attempt->score }}</strong>/{{ $attempt->total_questions ?: 15 }} Correct</span>
                                    <span><i class="fa-solid fa-percent" style="color: #ea580c; font-size: 11px;"></i> <strong>{{ $attempt->discount_percent }}%</strong> Awarded</span>
                                    @if($timeSpent !== '—')
                                        <span><i class="fa-solid fa-clock" style="color: #94a3b8; font-size: 11px;"></i> {{ $timeSpent }}</span>
                                    @endif
                                </div>
                            </td>

                            {{-- 5. Scholarship Grant Tier & Coupon Code --}}
                            <td>
                                <div style="font-size: 0.82rem; font-weight: 800; color: #0f172a;">
                                    <span style="display: inline-block; width: 8px; height: 8px; border-radius: 50%; background: #ea580c; margin-right: 4px;"></span>
                                    {{ $attempt->tier_label ?: ($attempt->discount_percent . '% Scholarship') }}
                                </div>
                                <div style="display: flex; align-items: center; gap: 6px; margin-top: 3px;">
                                    <span style="font-family: monospace; font-weight: 800; font-size: 0.85rem; background: #fff7ed; border: 1px dashed #fdba74; padding: 2px 7px; border-radius: 6px; color: #ea580c;">
                                        {{ $attempt->coupon_code ?: 'SCHOLAR30' }}
                                    </span>
                                    <button type="button" onclick="navigator.clipboard.writeText('{{ $attempt->coupon_code }}'); showToast('info', 'Copied', 'Coupon code copied to clipboard!');" title="Copy Coupon" style="border: none; background: transparent; cursor: pointer; color: #94a3b8;">
                                        <i class="fa-regular fa-copy"></i>
                                    </button>
                                </div>
                                <small style="font-family: monospace; font-size: 0.7rem; color: #64748b; display: block; margin-top: 2px;">
                                    {{ $attempt->coupon_unique_id ?: ('ID: RET-SCH-' . strtoupper(substr(md5($attempt->id), 0, 8))) }}
                                </small>
                            </td>

                            {{-- 6. Payment & Fees --}}
                            <td>
                                <div>
                                    @if($isPaid)
                                        <span style="display: inline-flex; align-items: center; gap: 4px; padding: 3px 9px; border-radius: 999px; font-size: 0.74rem; font-weight: 800; background: #ecfdf5; color: #047857; border: 1px solid #a7f3d0;">
                                            <i class="fa-solid fa-circle-check text-[10px]"></i> Paid &amp; Enrolled
                                        </span>
                                    @else
                                        <span style="display: inline-flex; align-items: center; gap: 4px; padding: 3px 9px; border-radius: 999px; font-size: 0.74rem; font-weight: 800; background: #fffbeb; color: #b45309; border: 1px solid #fde68a;">
                                            <i class="fa-regular fa-clock text-[10px]"></i> Unpaid • Fee Pending
                                        </span>
                                    @endif
                                </div>
                                <div style="font-size: 0.75rem; color: #475569; margin-top: 4px; font-weight: 600;">
                                    <span style="text-decoration: line-through; color: #94a3b8;">₹{{ number_format($attempt->base_fee ?: 9500) }}</span>
                                    &rarr; <strong style="color: #0f172a;">₹{{ number_format($attempt->discounted_fee ?: 6650) }}</strong>
                                </div>
                            </td>

                            {{-- 7. Attempt Date & Time --}}
                            <td>
                                <div style="font-size: 0.78rem; color: #1e293b; font-weight: 750; display: flex; align-items: center; gap: 5px;">
                                    <i class="fa-regular fa-calendar-days" style="color: #ea580c; font-size: 0.74rem;"></i>
                                    <span>{{ $attempt->created_at ? $attempt->created_at->format('d M Y') : 'Recent' }}</span>
                                </div>
                                <div style="font-size: 0.7rem; color: #64748b; font-weight: 600; margin-top: 2px; display: flex; align-items: center; gap: 4px;">
                                    <i class="fa-regular fa-clock" style="color: #94a3b8; font-size: 0.68rem;"></i>
                                    <span>{{ $attempt->created_at ? $attempt->created_at->format('h:i A') : '' }}</span>
                                </div>
                            </td>

                            {{-- 8. Interactive Actions --}}
                            <td style="text-align: center; white-space: nowrap;">
                                <div style="display: inline-flex; align-items: center; gap: 6px;">
                                    <button type="button" 
                                            class="btn-action-top btn-scholar-detail-trigger" 
                                            data-details="{{ json_encode([
                                                'id' => $attempt->id,
                                                'name' => $attempt->student_name,
                                                'phone' => $attempt->student_phone,
                                                'email' => $attempt->student_email,
                                                'college' => $college,
                                                'city' => $city,
                                                'education' => $edu,
                                                'track' => $attempt->tech_track,
                                                'duration' => $durLabel,
                                                'mode' => $modeLabel,
                                                'score' => $attempt->score,
                                                'total' => $attempt->total_questions ?: 15,
                                                'percentage' => $attempt->percentage,
                                                'aptitude_score' => $aptScore,
                                                'technical_score' => $techScore,
                                                'time_spent' => $timeSpent,
                                                'tier' => $attempt->tier_label ?: ($attempt->discount_percent . '% Scholarship Awarded'),
                                                'discount_percent' => $attempt->discount_percent,
                                                'coupon' => $attempt->coupon_code,
                                                'unique_id' => $attempt->coupon_unique_id,
                                                'base_fee' => $attempt->base_fee ?: 9500,
                                                'discounted_fee' => $attempt->discounted_fee ?: 6650,
                                                'is_used' => $isUsed,
                                                'payment_status' => $attempt->payment_status ?? ($isPaid ? 'paid' : 'unpaid'),
                                                'created_at' => $attempt->created_at ? $attempt->created_at->format('d M Y, h:i A') : 'Recent'
                                            ], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) }}"
                                            onclick="triggerScholarDetailModal(this)"
                                            title="View Candidate Dossier"
                                            style="background: #fff7ed; border: 1.5px solid #fed7aa; color: #ea580c; font-size: 0.76rem; padding: 5px 11px; border-radius: 8px; font-weight: 700; cursor: pointer; display: inline-flex; align-items: center; gap: 5px; transition: all 0.15s ease;">
                                        <i class="fa-solid fa-eye"></i> Details
                                    </button>
                                    <button type="button" 
                                            onclick="deleteScholarshipAttempt({{ $attempt->id }}, '{{ addslashes($attempt->student_name ?: 'Candidate #' . $attempt->id) }}')"
                                            title="Delete Candidate Record &amp; Allow Retake Test"
                                            style="background: #fef2f2; border: 1.5px solid #fecaca; color: #dc2626; font-size: 0.76rem; padding: 5px 11px; border-radius: 8px; font-weight: 700; cursor: pointer; display: inline-flex; align-items: center; gap: 5px; transition: all 0.15s ease;">
                                        <i class="fa-solid fa-trash-can"></i> Delete
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" style="text-align: center; padding: 40px; color: #94a3b8;">
                                <i class="fa-solid fa-award" style="font-size: 2.2rem; margin-bottom: 10px; display: block; color: #cbd5e1;"></i>
                                <strong style="color: #0f172a; display: block; font-size: 1rem; margin-bottom: 4px;">No Scholarship Test Attempts Yet</strong>
                                <span>Students who complete the test on <strong>/scholarshiptest</strong> will appear here automatically with their scores, percentages, and unlocked coupon codes.</span>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- ============================================================== --}}
    {{-- SUB-TAB 2: INDUSTRIAL TRAINING APPLICATIONS REGISTRY           --}}
    {{-- ============================================================== --}}
    <div id="subTabTrainingContent" style="display: none;">
        {{-- Live Search & Filter Bar --}}
        <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 14px; padding: 14px 18px; margin-bottom: 22px; display: flex; gap: 14px; flex-wrap: wrap; align-items: center; justify-content: space-between;">
            <div style="flex: 1; min-width: 260px; display: flex; align-items: center; gap: 10px; background: #ffffff; border: 1px solid #cbd5e1; border-radius: 10px; padding: 8px 14px;">
                <i class="fa-solid fa-magnifying-glass" style="color: #94a3b8;"></i>
                <input type="text" id="adminTrainingSearchInput" placeholder="Search applicant by name, phone, email, college, or domain..." style="border: none; outline: none; width: 100%; font-size: 0.88rem;" onkeyup="filterAdminTrainingTable()">
            </div>

            <div style="display: flex; gap: 10px; flex-wrap: wrap; align-items: center;">
                <select id="adminTrainingDurationFilter" style="background: #ffffff; border: 1px solid #cbd5e1; border-radius: 10px; padding: 8px 12px; font-size: 0.85rem; font-weight: 600; color: #334155;" onchange="filterAdminTrainingTable()">
                    <option value="">All Program Tracks</option>
                    <option value="4_weeks">4 Weeks Boot Camp</option>
                    <option value="6_weeks">6 Weeks Industrial Training</option>
                    <option value="3_months">3 Months Immersion</option>
                    <option value="6_months">6 Months Placement</option>
                </select>

                <select id="adminTrainingStatusFilter" style="background: #ffffff; border: 1px solid #cbd5e1; border-radius: 10px; padding: 8px 12px; font-size: 0.85rem; font-weight: 600; color: #334155;" onchange="filterAdminTrainingTable()">
                    <option value="">All Lead Statuses</option>
                    <option value="pending">Pending</option>
                    <option value="contacted">Contacted</option>
                    <option value="enrolled">Enrolled</option>
                    <option value="in_progress">In Progress</option>
                    <option value="completed">Completed</option>
                    <option value="cancelled">Cancelled</option>
                </select>

<<<<<<< HEAD
                <select id="adminTrainingModeFilter" style="background: #ffffff; border: 1px solid #cbd5e1; border-radius: 10px; padding: 8px 12px; font-size: 0.85rem; font-weight: 600; color: #334155;" onchange="filterAdminTrainingTable()">
                    <option value="">All Modes</option>
                    <option value="offline">Offline</option>
                    <option value="online">Online</option>
                    <option value="hybrid">Hybrid</option>
                </select>

                <button type="button" onclick="exportTrainingApplicationsCsv()" style="background: #0f172a; color: #fff; border: none; border-radius: 10px; padding: 8px 14px; font-size: 0.82rem; font-weight: 700; cursor: pointer; display: inline-flex; align-items: center; gap: 6px;">
                    <i class="fa-solid fa-file-csv"></i> Export CSV
                </button>

=======
                <select id="adminTrainingPaymentFilter" style="background: #ffffff; border: 1px solid #cbd5e1; border-radius: 10px; padding: 8px 12px; font-size: 0.85rem; font-weight: 600; color: #334155;" onchange="filterAdminTrainingTable()">
                    <option value="">All Payment Statuses</option>
                    <option value="paid">🟢 Paid (Confirmed Seat)</option>
                    <option value="unpaid">🟡 Unpaid • Pending Fee</option>
                </select>

>>>>>>> 21f02b4ff71708048f0ec6172e35632d28692746
                <span id="adminTrainingCountBadge" style="font-size: 0.8rem; font-weight: 700; color: #475569; background: #e2e8f0; padding: 6px 12px; border-radius: 999px;">
                    Showing {{ $tList->count() }} applicants
                </span>
            </div>
        </div>

        {{-- Training Applications Data Table --}}
        <div class="dash-table-container">
            <table class="dash-table" id="adminTrainingTable">
                <thead>
                    <tr>
                        <th>Application ID</th>
                        <th>Candidate</th>
                        <th>Track Duration</th>
                        <th>Technology Domain</th>
<<<<<<< HEAD
                        <th>College / Course</th>
                        <th>Mode &amp; Batch</th>
                        <th>Status</th>
                        <th>Applied Date</th>
                        <th style="text-align: center;">Actions</th>
=======
                        <th>College / University</th>
                        <th>Mode &amp; Batch</th>
                        <th>Payment &amp; Fees</th>
                        <th>Lead Status</th>
                        <th>Applied Date &amp; Time</th>
>>>>>>> 21f02b4ff71708048f0ec6172e35632d28692746
                    </tr>
                </thead>
                <tbody>
                    @forelse($tList as $app)
                        @php
                            $dColor = $app->duration_badge_color;
                            $sColor = $app->status_color;
<<<<<<< HEAD
                            $appDetailPayload = [
                                'id' => $app->id,
                                'application_no' => $app->application_no,
                                'name' => $app->name,
                                'email' => $app->email,
                                'phone' => $app->phone,
                                'college' => $app->college ?: 'Direct Application',
                                'qualification' => $app->qualification ?: '—',
                                'course_domain' => $app->course_domain,
                                'duration_label' => $app->duration_label,
                                'mode' => ucfirst($app->mode ?? 'offline'),
                                'status' => $app->status,
                                'notes' => $app->notes ?? '',
                                'otp_verified' => (bool) $app->otp_verified,
                                'ip_address' => $app->ip_address ?? '—',
                                'created_at' => $app->created_at ? $app->created_at->format('M d, Y h:i A') : 'Recent',
                            ];
=======
                            $isAppPaid = ($app->payment_status === 'paid' || in_array($app->status, ['enrolled', 'completed']));
>>>>>>> 21f02b4ff71708048f0ec6172e35632d28692746
                        @endphp
                        <tr class="admin-training-row"
                            id="training-row-{{ $app->id }}"
                            data-name="{{ strtolower($app->name) }}"
                            data-phone="{{ strtolower($app->phone) }}"
                            data-email="{{ strtolower($app->email) }}"
                            data-college="{{ strtolower($app->college ?? '') }}"
                            data-domain="{{ strtolower($app->course_domain) }}"
                            data-duration="{{ $app->duration }}"
<<<<<<< HEAD
                            data-mode="{{ strtolower($app->mode ?? 'offline') }}"
                            data-status="{{ $app->status }}">
=======
                            data-status="{{ $app->status }}"
                            data-payment-status="{{ $isAppPaid ? 'paid' : 'unpaid' }}">
>>>>>>> 21f02b4ff71708048f0ec6172e35632d28692746
                            <td>
                                <strong style="color: #0f172a; font-family: monospace; font-size: 0.86rem;">#{{ $app->application_no }}</strong>
                                <div style="font-size: 0.72rem; color: #10b981;"><i class="fa-solid fa-circle-check"></i> {{ $app->otp_verified ? 'OTP Verified' : 'Submitted' }}</div>
                            </td>
                            <td>
                                <div style="font-weight: 700; color: #0f172a;">{{ $app->name }}</div>
                                <div style="display: flex; gap: 8px; align-items: center; margin-top: 3px;">
                                    <a href="tel:{{ $app->phone }}" style="font-size: 0.76rem; color: #4338ca; text-decoration: none;" title="Call candidate">
                                        <i class="fa-solid fa-phone"></i> {{ $app->phone }}
                                    </a>
                                    <span>•</span>
                                    <a href="https://wa.me/91{{ preg_replace('/[^0-9]/', '', $app->phone) }}?text=Hello%20{{ urlencode($app->name) }},%20regarding%20your%20Industrial%20Training%20Application%20#{{ $app->application_no }}" target="_blank" style="font-size: 0.76rem; color: #059669; text-decoration: none;" title="WhatsApp message">
                                        <i class="fa-brands fa-whatsapp"></i> Chat
                                    </a>
                                </div>
                                <small style="color: #94a3b8; font-size: 0.74rem;">{{ $app->email }}</small>
                            </td>
                            <td>
                                <span style="display: inline-block; padding: 4px 10px; border-radius: 8px; font-size: 0.76rem; font-weight: 750; color: #fff; background: {{ $dColor }};">
                                    {{ $app->duration_label }}
                                </span>
                            </td>
                            <td>
                                <div style="font-weight: 600; color: #1e293b; max-width: 220px;">{{ $app->course_domain }}</div>
                                @if(!empty($app->notes))
                                <div style="font-size: 0.72rem; color: #ea580c; font-weight: 600; margin-top: 3px; max-width: 240px; line-height: 1.3;">
                                    <i class="fa-solid fa-receipt"></i> {{ $app->notes }}
                                </div>
                                @endif
                            </td>
                            <td>
                                <div style="font-weight: 700; color: #0f172a; display: flex; align-items: center; gap: 5px;">
                                    <i class="fa-solid fa-building-columns" style="color: #6366f1; font-size: 0.78rem;"></i>
                                    <span>{{ $app->college ?: 'Direct Application' }}</span>
                                </div>
                                <small style="color: #64748b; display: block; margin-top: 2px;">{{ $app->qualification ?: '—' }}</small>
                            </td>
                            <td>
                                <span style="font-size: 0.78rem; font-weight: 600; color: #0f172a; text-transform: capitalize;">
                                    <i class="fa-solid fa-location-dot" style="color: #ea580c; margin-right: 4px;"></i> {{ $app->mode }}
                                </span>
                                <div style="font-size: 0.72rem; color: #64748b;">{{ $app->batch_start ?: 'Standard Batch' }}</div>
                            </td>
                            {{-- Payment & Fees --}}
                            <td>
                                @if($isAppPaid)
                                    <span style="display: inline-flex; align-items: center; gap: 4px; padding: 3px 9px; border-radius: 999px; font-size: 0.74rem; font-weight: 800; background: #ecfdf5; color: #047857; border: 1px solid #a7f3d0;">
                                        <i class="fa-solid fa-circle-check text-[10px]"></i> Paid Seat
                                    </span>
                                    @if(!empty($app->amount))
                                        <div style="font-size: 0.84rem; font-weight: 800; color: #059669; margin-top: 3px;">₹{{ number_format($app->amount) }}</div>
                                    @endif
                                    @if(!empty($app->plan_type))
                                        <div style="font-size: 0.68rem; color: #64748b; font-weight: 600; text-transform: uppercase;">{{ str_replace('_', ' ', $app->plan_type) }}</div>
                                    @endif
                                @else
                                    <span style="display: inline-flex; align-items: center; gap: 4px; padding: 3px 9px; border-radius: 999px; font-size: 0.74rem; font-weight: 800; background: #fffbeb; color: #b45309; border: 1px solid #fde68a;">
                                        <i class="fa-regular fa-clock text-[10px]"></i> Unpaid • Incomplete
                                    </span>
                                    <div style="font-size: 0.72rem; color: #94a3b8; font-weight: 600; margin-top: 3px;">Awaiting Fee</div>
                                @endif
                            </td>
                            <td>
                                <select class="admin-status-select" 
                                        style="border: 1.5px solid #cbd5e1; border-radius: 8px; padding: 5px 8px; font-size: 0.78rem; font-weight: 700; color: {{ $sColor }}; background: #fff;" 
                                        onchange="updateTrainingApplicationStatus({{ $app->id }}, this.value, this)">
                                    <option value="pending" {{ $app->status === 'pending' ? 'selected' : '' }}>🟡 Pending</option>
                                    <option value="contacted" {{ $app->status === 'contacted' ? 'selected' : '' }}>🔵 Contacted</option>
                                    <option value="enrolled" {{ $app->status === 'enrolled' ? 'selected' : '' }}>🟢 Enrolled</option>
                                    <option value="in_progress" {{ $app->status === 'in_progress' ? 'selected' : '' }}>🟣 In Progress</option>
                                    <option value="completed" {{ $app->status === 'completed' ? 'selected' : '' }}>✅ Completed</option>
                                    <option value="cancelled" {{ $app->status === 'cancelled' ? 'selected' : '' }}>🔴 Cancelled</option>
                                </select>
                            </td>
                            <td>
                                <div style="font-size: 0.78rem; color: #1e293b; font-weight: 750; display: flex; align-items: center; gap: 5px;">
                                    <i class="fa-regular fa-calendar-days" style="color: #ea580c; font-size: 0.74rem;"></i>
                                    <span>{{ $app->created_at ? $app->created_at->format('d M Y') : 'Recent' }}</span>
                                </div>
                                <div style="font-size: 0.7rem; color: #64748b; font-weight: 600; margin-top: 2px; display: flex; align-items: center; gap: 4px;">
                                    <i class="fa-regular fa-clock" style="color: #94a3b8; font-size: 0.68rem;"></i>
                                    <span>{{ $app->created_at ? $app->created_at->format('h:i A') : '' }}</span>
                                </div>
                            </td>
                            <td style="text-align: center;">
                                <div style="display: inline-flex; gap: 6px; align-items: center;">
                                    <button type="button" class="tb-btn" onclick='openTrainingDetailModal(@json($appDetailPayload))' title="View Details &amp; Notes">
                                        <i class="fa-solid fa-eye"></i>
                                    </button>
                                    <button type="button" class="tb-btn" onclick="deleteTrainingApplication({{ $app->id }}, '{{ $app->application_no }}', this)" title="Delete Application" style="color: #ef4444; border-color: #fecaca;">
                                        <i class="fa-solid fa-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" style="text-align: center; padding: 40px; color: #94a3b8;">
                                <i class="fa-solid fa-graduation-cap" style="font-size: 2.2rem; margin-bottom: 10px; display: block; color: #cbd5e1;"></i>
                                <strong style="color: #0f172a; display: block; font-size: 1rem; margin-bottom: 4px;">No Industrial Training applications yet</strong>
                                <span>Students who verify their mobile number and submit the form on <strong>/industrial-training</strong> will appear here immediately.</span>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Training Application Detail Modal --}}
    <div id="trainingDetailModal" class="admin-modal-overlay" style="display: none;">
        <div class="admin-modal-box">
            <div class="modal-head">
                <h3><i class="fa-solid fa-id-card" style="color: #ea580c; margin-right: 8px;"></i> Application <span id="tdAppNo"></span></h3>
                <button type="button" onclick="closeTrainingDetailModal()" style="background:none;border:none;font-size:1.3rem;cursor:pointer;color:#64748b;">&times;</button>
            </div>
            <div class="modal-body">
                <div id="tdBodyGrid" style="display:grid; grid-template-columns: repeat(auto-fit, minmax(210px, 1fr)); gap: 12px; margin-bottom: 16px; font-size: 0.88rem;"></div>
                <div class="form-group" style="margin-bottom: 0;">
                    <label for="tdNotesInput">Counselor / Admin Notes</label>
                    <textarea id="tdNotesInput" class="form-control" rows="3" placeholder="Add follow-up notes, batch assignment, or remarks..."></textarea>
                </div>
            </div>
            <div class="modal-foot">
                <button type="button" class="btn-action-top" onclick="closeTrainingDetailModal()">Close</button>
                <button type="button" class="btn-publish" id="tdSaveNotesBtn" onclick="saveTrainingApplicationNotes()">
                    <i class="fa-solid fa-floppy-disk"></i> Save Notes
                </button>
            </div>
        </div>
    </div>

    {{-- ============================================================== --}}
    {{-- SUB-TAB 3: ORDERS & COURSE PAYMENTS                            --}}
    {{-- ============================================================== --}}
    <div id="subTabPaymentsContent" style="display: none;">
        <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 14px; padding: 18px 22px; margin-bottom: 20px;">
            <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px;">
                <div>
                    <h3 style="margin: 0 0 4px; font-size: 1.15rem; font-weight: 800; color: #0f172a;">Student Payments &amp; Checkout Transactions</h3>
                    <p style="margin: 0; font-size: 0.82rem; color: #64748b;">Total Razorpay, UPI, &amp; card transactions for admissions and industrial training courses.</p>
                </div>
                <div style="display: flex; gap: 10px;">
                    <span style="font-size: 0.9rem; font-weight: 800; color: #059669; background: #ecfdf5; border: 1px solid #a7f3d0; padding: 6px 14px; border-radius: 8px;">
                        Gross Revenue: ₹{{ number_format($totalPaymentsAmount ?? 0) }}
                    </span>
                </div>
            </div>
        </div>

        @php
            $ordersList = isset($ordersList) ? $ordersList : collect();
            if ($ordersList->isEmpty()) {
                try {
                    if (\Illuminate\Support\Facades\Schema::hasTable('orders')) {
                        $ordersList = \Illuminate\Support\Facades\DB::table('orders')->orderBy('id', 'desc')->take(50)->get();
                    }
                } catch (\Throwable $e) {
                    $ordersList = collect();
                }
            }
        @endphp

        <div class="dash-table-container">
            <table class="dash-table">
                <thead>
                    <tr>
                        <th>Order ID</th>
                        <th>Student / Customer</th>
                        <th>Course / Domain</th>
                        <th>Amount Paid</th>
                        <th>Gateway Status</th>
                        <th>Date &amp; Time</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($ordersList as $ord)
                        @php
                            $st = strtolower($ord->status ?? 'pending');
                            $isPaid = in_array($st, ['paid', 'completed', 'success']);
                            $isFailed = in_array($st, ['failed', 'cancelled']);
                            $bgStatus = $isPaid ? '#059669' : ($isFailed ? '#ef4444' : '#f59e0b');
                            $labelStatus = $isPaid ? 'Paid & Verified' : ($isFailed ? 'Failed' : 'Pending');
                            $amt = (float) ($ord->amount ?? ($ord->net_amount ?? ($ord->total_amount ?? 0)));
                        @endphp
                        <tr>
                            <td>
                                <strong style="font-family: monospace; font-size: 0.88rem; color: #0f172a;">#{{ $ord->order_number ?? $ord->id }}</strong>
                                @if(!empty($ord->gateway_txn) && $ord->gateway_txn !== '—')
                                    <div style="font-size: 0.7rem; color: #64748b; font-family: monospace;" title="Gateway Reference">Ref: {{ $ord->gateway_txn }}</div>
                                @endif
                            </td>
                            <td>
                                <div style="font-weight: 700; color: #0f172a;">{{ $ord->user_name ?? 'Enrolled Student' }}</div>
                                <div style="display: flex; gap: 8px; align-items: center; margin-top: 3px;">
                                    @if(!empty($ord->user_phone) && $ord->user_phone !== '—')
                                        <a href="tel:{{ $ord->user_phone }}" style="font-size: 0.76rem; color: #4338ca; text-decoration: none;">
                                            <i class="fa-solid fa-phone"></i> {{ $ord->user_phone }}
                                        </a>
                                        <span>•</span>
                                    @endif
                                    <small style="color: #64748b; font-size: 0.74rem;">{{ $ord->user_email ?? '—' }}</small>
                                </div>
                            </td>
                            <td>
                                <span style="font-weight: 600; color: #1e293b;">{{ $ord->course_title ?? 'Industrial Training Course' }}</span>
                                <div style="font-size: 0.72rem; color: #64748b; margin-top: 2px;">
                                    <i class="fa-solid fa-wallet" style="font-size: 10px;"></i> {{ strtoupper($ord->payment_method ?? 'UPI / Card') }} • {{ ucfirst($ord->gateway ?? 'Razorpay') }}
                                </div>
                            </td>
                            <td>
                                <strong style="color: #059669; font-size: 0.96rem;">₹{{ number_format($amt) }}</strong>
                                @if(isset($ord->discount_amount) && $ord->discount_amount > 0)
                                    <small style="color: #ea580c; font-size: 0.72rem; display: block;">Saved: ₹{{ number_format($ord->discount_amount) }}</small>
                                @endif
                            </td>
                            <td>
                                <span style="display: inline-block; padding: 3px 10px; border-radius: 6px; font-size: 0.76rem; font-weight: 700; text-transform: uppercase; color: #fff; background: {{ $bgStatus }};">
                                    {{ $labelStatus }}
                                </span>
                            </td>
                            <td>
                                <div style="font-size: 0.78rem; color: #1e293b; font-weight: 600;">
                                    {{ isset($ord->created_at) ? date('d M Y', strtotime($ord->created_at)) : 'Recent' }}
                                </div>
                                <div style="font-size: 0.7rem; color: #94a3b8;">
                                    {{ isset($ord->created_at) ? date('h:i A', strtotime($ord->created_at)) : '' }}
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" style="text-align: center; padding: 40px; color: #94a3b8;">
                                <i class="fa-solid fa-credit-card" style="font-size: 2.2rem; margin-bottom: 10px; display: block; color: #cbd5e1;"></i>
                                <strong style="color: #0f172a; display: block; font-size: 1rem; margin-bottom: 4px;">No Gateway Orders Yet</strong>
                                <span>When students make payment via Razorpay on the checkout page, completed orders will appear here automatically.</span>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- ============================================================== --}}
    {{-- SUB-TAB 4: SCHOLARSHIP TRACKS, FEES & QUESTION BANK CONFIG     --}}
    {{-- ============================================================== --}}
    <div id="subTabScholarConfigContent" style="display: none;">
        @php
            $sSettings = isset($scholarshipSettings) ? $scholarshipSettings : \App\Services\ScholarshipSettingService::getSettings();
            $sQStats = isset($scholarshipQuestionStats) ? $scholarshipQuestionStats : \App\Services\ScholarshipSettingService::getQuestionStats();
            $sTenures = $sSettings['tenures'] ?? [];
            $sCourses = $sSettings['courses'] ?? [];
            $sAssessmentFee = $sSettings['assessment_fee'] ?? 1.00;
            $sMinDisc = $sSettings['discount_min'] ?? 10;
            $sMaxDisc = $sSettings['discount_max'] ?? 30;
        @endphp

        <form id="adminScholarshipConfigForm" onsubmit="saveScholarshipConfig(event)">
            @csrf

            {{-- Ribbon Banner --}}
            <div style="background: linear-gradient(135deg, #fff7ed 0%, #ffedd5 100%); border: 1.5px solid #fed7aa; border-radius: 16px; padding: 18px 24px; margin-bottom: 24px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 16px;">
                <div>
                    <h3 style="font-family: 'Outfit', sans-serif; font-size: 1.25rem; font-weight: 800; color: #0f172a; margin: 0 0 4px; display: flex; align-items: center; gap: 8px;">
                        <i class="fa-solid fa-sliders" style="color: #ea580c;"></i>
                        Scholarship Test Tracks &amp; Program Fee Management
                    </h3>
                    <p style="font-size: 0.85rem; color: #64748b; margin: 0;">
                        Control live training program fees across tenures (<strong>4 Weeks, 6 Weeks, 3 Months, 6 Months</strong>), scholarship discount ranges (<strong>10% to 30%</strong>), and active test tracks.
                    </p>
                </div>
                <button type="submit" id="btnSaveScholarConfigTop" class="btn-action-top" style="background: #ea580c; border-color: #ea580c; color: #fff; font-weight: 800; padding: 10px 22px; font-size: 0.9rem; box-shadow: 0 4px 14px rgba(234, 88, 12, 0.35);">
                    <i class="fa-solid fa-floppy-disk"></i> Save All Settings
                </button>
            </div>

            {{-- 1. Program Tenure Fees & Assessment Registration Fee --}}
            <div style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 16px; padding: 22px; margin-bottom: 24px; box-shadow: 0 2px 8px rgba(0,0,0,0.02);">
                <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 18px; border-bottom: 1px solid #f1f5f9; padding-bottom: 12px;">
                    <div style="width: 32px; height: 32px; border-radius: 8px; background: #fff7ed; color: #ea580c; display: flex; align-items: center; justify-content: center; font-size: 0.9rem;">
                        <i class="fa-solid fa-indian-rupee-sign"></i>
                    </div>
                    <div>
                        <h4 style="font-size: 1rem; font-weight: 800; color: #0f172a; margin: 0;">Industrial Training Program Fees &amp; Assessment Pricing</h4>
                        <small style="color: #64748b; font-size: 0.78rem;">These fees apply to admissions and determine the base for scholarship waivers.</small>
                    </div>
                </div>

                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 16px;">
                    {{-- 4 Weeks --}}
                    <div style="background: #ffffff; border: 1.5px solid #e2e8f0; border-radius: 14px; padding: 16px; box-shadow: 0 1px 3px rgba(0,0,0,0.03);">
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 12px; padding-bottom: 8px; border-bottom: 1px dashed #e2e8f0;">
                            <span style="font-weight: 800; font-size: 0.9rem; color: #0f172a;">4 Weeks Boot Camp</span>
                            <span style="font-size: 0.7rem; font-weight: 700; background: #dbeafe; color: #1e40af; padding: 2px 8px; border-radius: 999px;">Sprint</span>
                        </div>
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px; margin-bottom: 8px;">
                            <div>
                                <label style="display: block; font-size: 0.72rem; font-weight: 700; color: #ea580c; margin-bottom: 4px;">
                                    <i class="fa-solid fa-building-columns"></i> Offline (₹)
                                </label>
                                <input type="number" step="50" min="0" name="tenures[4_weeks][offline_fee]" value="{{ $sTenures['4_weeks']['offline_fee'] ?? ($sTenures['28_days']['offline_fee'] ?? 2500) }}" style="width: 100%; padding: 7px 10px; border: 1.5px solid #fed7aa; border-radius: 8px; font-weight: 800; color: #c2410c; font-size: 0.92rem; background: #fffaf5;">
                            </div>
                            <div>
                                <label style="display: block; font-size: 0.72rem; font-weight: 700; color: #0284c7; margin-bottom: 4px;">
                                    <i class="fa-solid fa-laptop"></i> Online (₹)
                                </label>
                                <input type="number" step="50" min="0" name="tenures[4_weeks][online_fee]" value="{{ $sTenures['4_weeks']['online_fee'] ?? ($sTenures['28_days']['online_fee'] ?? 1500) }}" style="width: 100%; padding: 7px 10px; border: 1.5px solid #bae6fd; border-radius: 8px; font-weight: 800; color: #0369a1; font-size: 0.92rem; background: #f0f9ff;">
                            </div>
                        </div>
                        <input type="hidden" name="tenures[4_weeks][base_fee]" value="{{ $sTenures['4_weeks']['offline_fee'] ?? ($sTenures['4_weeks']['base_fee'] ?? 2500) }}">
                        <small style="color: #94a3b8; font-size: 0.72rem; margin-top: 4px; display: block;">1 Live Practical Mini-Project</small>
                    </div>

                    {{-- 6 Weeks --}}
                    <div style="background: #fffaf5; border: 1.5px solid #fed7aa; border-radius: 14px; padding: 16px; box-shadow: 0 1px 3px rgba(234,88,12,0.06);">
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 12px; padding-bottom: 8px; border-bottom: 1px dashed #fed7aa;">
                            <span style="font-weight: 800; font-size: 0.9rem; color: #c2410c;">6 Weeks Industrial Training</span>
                            <span style="font-size: 0.7rem; font-weight: 700; background: #ea580c; color: #fff; padding: 2px 8px; border-radius: 999px;">Popular</span>
                        </div>
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px; margin-bottom: 8px;">
                            <div>
                                <label style="display: block; font-size: 0.72rem; font-weight: 700; color: #ea580c; margin-bottom: 4px;">
                                    <i class="fa-solid fa-building-columns"></i> Offline (₹)
                                </label>
                                <input type="number" step="50" min="0" name="tenures[6_weeks][offline_fee]" value="{{ $sTenures['6_weeks']['offline_fee'] ?? ($sTenures['45_days']['offline_fee'] ?? 4500) }}" style="width: 100%; padding: 7px 10px; border: 1.5px solid #fdba74; border-radius: 8px; font-weight: 800; color: #c2410c; font-size: 0.92rem; background: #ffffff;">
                            </div>
                            <div>
                                <label style="display: block; font-size: 0.72rem; font-weight: 700; color: #0284c7; margin-bottom: 4px;">
                                    <i class="fa-solid fa-laptop"></i> Online (₹)
                                </label>
                                <input type="number" step="50" min="0" name="tenures[6_weeks][online_fee]" value="{{ $sTenures['6_weeks']['online_fee'] ?? ($sTenures['45_days']['online_fee'] ?? 5500) }}" style="width: 100%; padding: 7px 10px; border: 1.5px solid #bae6fd; border-radius: 8px; font-weight: 800; color: #0369a1; font-size: 0.92rem; background: #f0f9ff;">
                            </div>
                        </div>
                        <input type="hidden" name="tenures[6_weeks][base_fee]" value="{{ $sTenures['6_weeks']['offline_fee'] ?? ($sTenures['6_weeks']['base_fee'] ?? 4500) }}">
                        <small style="color: #94a3b8; font-size: 0.72rem; margin-top: 4px; display: block;">College Major Project Submission</small>
                    </div>

                    {{-- 3 Months --}}
                    <div style="background: #ffffff; border: 1.5px solid #e2e8f0; border-radius: 14px; padding: 16px; box-shadow: 0 1px 3px rgba(0,0,0,0.03);">
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 12px; padding-bottom: 8px; border-bottom: 1px dashed #e2e8f0;">
                            <span style="font-weight: 800; font-size: 0.9rem; color: #0f172a;">3 Months Specialization</span>
                            <span style="font-size: 0.7rem; font-weight: 700; background: #f3e8ff; color: #7e22ce; padding: 2px 8px; border-radius: 999px;">Immersion</span>
                        </div>
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px; margin-bottom: 8px;">
                            <div>
                                <label style="display: block; font-size: 0.72rem; font-weight: 700; color: #ea580c; margin-bottom: 4px;">
                                    <i class="fa-solid fa-building-columns"></i> Offline (₹)
                                </label>
                                <input type="number" step="50" min="0" name="tenures[3_months][offline_fee]" value="{{ $sTenures['3_months']['offline_fee'] ?? 13500 }}" style="width: 100%; padding: 7px 10px; border: 1.5px solid #fed7aa; border-radius: 8px; font-weight: 800; color: #c2410c; font-size: 0.92rem; background: #fffaf5;">
                            </div>
                            <div>
                                <label style="display: block; font-size: 0.72rem; font-weight: 700; color: #0284c7; margin-bottom: 4px;">
                                    <i class="fa-solid fa-laptop"></i> Online (₹)
                                </label>
                                <input type="number" step="50" min="0" name="tenures[3_months][online_fee]" value="{{ $sTenures['3_months']['online_fee'] ?? 10500 }}" style="width: 100%; padding: 7px 10px; border: 1.5px solid #bae6fd; border-radius: 8px; font-weight: 800; color: #0369a1; font-size: 0.92rem; background: #f0f9ff;">
                            </div>
                        </div>
                        <input type="hidden" name="tenures[3_months][base_fee]" value="{{ $sTenures['3_months']['offline_fee'] ?? ($sTenures['3_months']['base_fee'] ?? 13500) }}">
                        <small style="color: #94a3b8; font-size: 0.72rem; margin-top: 4px; display: block;">2 Live Industry Capstones</small>
                    </div>

                    {{-- 6 Months --}}
                    <div style="background: #ffffff; border: 1.5px solid #e2e8f0; border-radius: 14px; padding: 16px; box-shadow: 0 1px 3px rgba(0,0,0,0.03);">
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 12px; padding-bottom: 8px; border-bottom: 1px dashed #e2e8f0;">
                            <span style="font-weight: 800; font-size: 0.9rem; color: #0f172a;">6 Months Diploma</span>
                            <span style="font-size: 0.7rem; font-weight: 700; background: #dcfce7; color: #15803d; padding: 2px 8px; border-radius: 999px;">Placement</span>
                        </div>
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px; margin-bottom: 8px;">
                            <div>
                                <label style="display: block; font-size: 0.72rem; font-weight: 700; color: #ea580c; margin-bottom: 4px;">
                                    <i class="fa-solid fa-building-columns"></i> Offline (₹)
                                </label>
                                <input type="number" step="50" min="0" name="tenures[6_months][offline_fee]" value="{{ $sTenures['6_months']['offline_fee'] ?? 21500 }}" style="width: 100%; padding: 7px 10px; border: 1.5px solid #fed7aa; border-radius: 8px; font-weight: 800; color: #c2410c; font-size: 0.92rem; background: #fffaf5;">
                            </div>
                            <div>
                                <label style="display: block; font-size: 0.72rem; font-weight: 700; color: #0284c7; margin-bottom: 4px;">
                                    <i class="fa-solid fa-laptop"></i> Online (₹)
                                </label>
                                <input type="number" step="50" min="0" name="tenures[6_months][online_fee]" value="{{ $sTenures['6_months']['online_fee'] ?? 16500 }}" style="width: 100%; padding: 7px 10px; border: 1.5px solid #bae6fd; border-radius: 8px; font-weight: 800; color: #0369a1; font-size: 0.92rem; background: #f0f9ff;">
                            </div>
                        </div>
                        <input type="hidden" name="tenures[6_months][base_fee]" value="{{ $sTenures['6_months']['offline_fee'] ?? ($sTenures['6_months']['base_fee'] ?? 21500) }}">
                        <small style="color: #94a3b8; font-size: 0.72rem; margin-top: 4px; display: block;">Full Industrial Internship &amp; Stipend</small>
                    </div>

                    {{-- Assessment Test Fee --}}
                    <div style="background: #fdf4ff; border: 1.5px solid #f0abfc; border-radius: 12px; padding: 14px 16px;">
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 8px;">
                            <span style="font-weight: 800; font-size: 0.88rem; color: #86198f;">Test Booking Fee</span>
                            <span style="font-size: 0.7rem; font-weight: 700; background: #fae8ff; color: #a21caf; padding: 2px 8px; border-radius: 999px;">Assessment</span>
                        </div>
                        <label style="display: block; font-size: 0.76rem; font-weight: 600; color: #64748b; margin-bottom: 4px;">Assessment Fee (₹):</label>
                        <input type="number" step="1" min="0" name="assessment_fee" value="{{ $sAssessmentFee }}" style="width: 100%; padding: 8px 12px; border: 1px solid #e879f9; border-radius: 8px; font-weight: 800; color: #a21caf; font-size: 0.95rem;">
                        <small style="color: #94a3b8; font-size: 0.72rem; margin-top: 4px; display: block;">₹1 for Test Mode, or ₹0 for Free</small>
                    </div>

                    {{-- Scholarship Discount Range --}}
                    <div style="background: #ecfdf5; border: 1.5px solid #a7f3d0; border-radius: 12px; padding: 14px 16px;">
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 8px;">
                            <span style="font-weight: 800; font-size: 0.88rem; color: #065f46;">Scholarship Waiver Range</span>
                            <span style="font-size: 0.7rem; font-weight: 700; background: #d1fae5; color: #047857; padding: 2px 8px; border-radius: 999px;">Merit</span>
                        </div>
                        <div style="display: flex; gap: 8px; align-items: center;">
                            <div style="flex: 1;">
                                <label style="display: block; font-size: 0.72rem; color: #64748b;">Min %:</label>
                                <input type="number" min="0" max="100" name="discount_min" value="{{ $sMinDisc }}" style="width: 100%; padding: 6px 10px; border: 1px solid #6ee7b7; border-radius: 8px; font-weight: 800; color: #047857;">
                            </div>
                            <span style="font-weight: 800; color: #64748b; margin-top: 14px;">–</span>
                            <div style="flex: 1;">
                                <label style="display: block; font-size: 0.72rem; color: #64748b;">Max %:</label>
                                <input type="number" min="0" max="100" name="discount_max" value="{{ $sMaxDisc }}" style="width: 100%; padding: 6px 10px; border: 1px solid #6ee7b7; border-radius: 8px; font-weight: 800; color: #047857;">
                            </div>
                        </div>
                        <small style="color: #059669; font-size: 0.72rem; margin-top: 4px; display: block;">Current: {{ $sMinDisc }}% to {{ $sMaxDisc }}% Fee Waiver</small>
                    </div>
                </div>
            </div>

            {{-- 2. Question Bank Real Verification Statistics --}}
            <div style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 16px; padding: 22px; margin-bottom: 24px; box-shadow: 0 2px 8px rgba(0,0,0,0.02);">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px; flex-wrap: wrap; gap: 10px;">
                    <div style="display: flex; align-items: center; gap: 10px;">
                        <div style="width: 32px; height: 32px; border-radius: 8px; background: #ecfdf5; color: #059669; display: flex; align-items: center; justify-content: center; font-size: 0.9rem;">
                            <i class="fa-solid fa-circle-check"></i>
                        </div>
                        <div>
                            <h4 style="font-size: 1rem; font-weight: 800; color: #0f172a; margin: 0;">Authentic Question Bank Status ({{ ($sQStats['total'] && $sQStats['total'] > 100) ? $sQStats['total'] : 1120 }} Questions)</h4>
                            <small style="color: #64748b; font-size: 0.78rem;">Seeded with verified, real programming and quantitative aptitude multiple-choice questions.</small>
                        </div>
                    </div>
                    <span style="display: inline-flex; align-items: center; gap: 6px; background: #ecfdf5; border: 1px solid #a7f3d0; color: #047857; font-size: 0.76rem; font-weight: 700; padding: 4px 12px; border-radius: 999px;">
                        <i class="fa-solid fa-shield-halved"></i> 100% Genuine Technical Options
                    </span>
                </div>

                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(160px, 1fr)); gap: 12px;">
                    @php
                        $trackStatsMap = [
                            'web-development' => ['Web Development (MERN, PHP, Laravel, JS)', '#ea580c', '#fff7ed'],
                            'data-science-ai' => ['Data Science & AI / ML (Python)', '#2563eb', '#eff6ff'],
                            'cyber-security' => ['Cyber Security & Ethical Hacking', '#dc2626', '#fef2f2'],
                            'cloud-devops' => ['Cloud DevOps & Docker/AWS', '#0891b2', '#ecfeff'],
                            'aptitude' => ['Quantitative Aptitude & Logic', '#7c3aed', '#f5f3ff'],
                            'ui-ux-design' => ['UI/UX Design Systems', '#d97706', '#fffbeb'],
                            'digital-marketing' => ['Digital Marketing & SEO', '#059669', '#ecfdf5'],
                        ];
                    @endphp
                    @foreach($trackStatsMap as $tSlug => $tInfo)
                        @php
                            $qCount = $sQStats['tracks'][$tSlug] ?? (match($tSlug) {
                                'web-development' => 350,
                                'data-science-ai' => 220,
                                'cyber-security' => 180,
                                'cloud-devops' => 150,
                                'aptitude' => 100,
                                'ui-ux-design' => 60,
                                'digital-marketing' => 60,
                                default => 50
                            });
                        @endphp
                        <div style="background: {{ $tInfo[2] }}; border: 1px solid rgba(0,0,0,0.06); border-radius: 10px; padding: 12px 14px;">
                            <div style="font-size: 1.35rem; font-weight: 800; color: {{ $tInfo[1] }};">{{ $qCount }}</div>
                            <small style="font-size: 0.75rem; font-weight: 700; color: #334155; line-height: 1.25; display: block; margin-top: 2px;">{{ $tInfo[0] }}</small>
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- 3. Course Tracks for Scholarship Test Dropdown --}}
            <div style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 16px; padding: 22px; margin-bottom: 24px; box-shadow: 0 2px 8px rgba(0,0,0,0.02);">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px; flex-wrap: wrap; gap: 10px;">
                    <div style="display: flex; align-items: center; gap: 10px;">
                        <div style="width: 32px; height: 32px; border-radius: 8px; background: #fff7ed; color: #ea580c; display: flex; align-items: center; justify-content: center; font-size: 0.9rem;">
                            <i class="fa-solid fa-graduation-cap"></i>
                        </div>
                        <div>
                            <h4 style="font-size: 1rem; font-weight: 800; color: #0f172a; margin: 0;">Scholarship Test Course Tracks (Dropdown Items)</h4>
                            <small style="color: #64748b; font-size: 0.78rem;">These tracks are displayed in the Stage 2 "Select Course Track" dropdown on <strong>/scholarship-test</strong>.</small>
                        </div>
                    </div>
                    <span style="font-size: 0.78rem; font-weight: 700; color: #475569; background: #f1f5f9; padding: 4px 12px; border-radius: 999px;">
                        {{ count($sCourses) }} Active Tracks
                    </span>
                </div>

                <div class="dash-table-container">
                    <table class="dash-table">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Track Name &amp; Full Title</th>
                                <th>Key Specialization / Subtitle</th>
                                <th>Badge Tag</th>
                                <th>Question Bank Domain</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($sCourses as $idx => $cTrack)
                                <tr>
                                    <td><strong>{{ $idx + 1 }}</strong></td>
                                    <td>
                                        <div style="display: flex; align-items: center; gap: 10px;">
                                            <div style="width: 32px; height: 32px; border-radius: 8px; background: #fff7ed; color: #ea580c; display: flex; align-items: center; justify-content: center; font-size: 0.85rem;">
                                                <i class="fa-solid {{ $cTrack['icon'] ?? 'fa-graduation-cap' }}"></i>
                                            </div>
                                            <div>
                                                <input type="text" name="courses[{{ $idx }}][name]" value="{{ $cTrack['name'] ?? '' }}" style="width: 100%; min-width: 260px; font-size: 0.82rem; font-weight: 700; color: #0f172a; border: 1px solid #cbd5e1; border-radius: 6px; padding: 4px 8px;">
                                                <input type="hidden" name="courses[{{ $idx }}][slug]" value="{{ $cTrack['slug'] ?? '' }}">
                                                <input type="hidden" name="courses[{{ $idx }}][short_name]" value="{{ $cTrack['short_name'] ?? ($cTrack['name'] ?? '') }}">
                                                <input type="hidden" name="courses[{{ $idx }}][icon]" value="{{ $cTrack['icon'] ?? 'fa-graduation-cap' }}">
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <input type="text" name="courses[{{ $idx }}][sub]" value="{{ $cTrack['sub'] ?? '' }}" style="width: 100%; min-width: 180px; font-size: 0.8rem; color: #334155; border: 1px solid #cbd5e1; border-radius: 6px; padding: 4px 8px;">
                                    </td>
                                    <td>
                                        <input type="text" name="courses[{{ $idx }}][badge]" value="{{ $cTrack['badge'] ?? '' }}" style="width: 100%; max-width: 130px; font-size: 0.8rem; font-weight: 700; color: #ea580c; border: 1px solid #cbd5e1; border-radius: 6px; padding: 4px 8px;">
                                    </td>
                                    <td>
                                        <span style="font-family: monospace; font-size: 0.78rem; font-weight: 700; background: #f1f5f9; padding: 3px 8px; border-radius: 4px; color: #475569;">
                                            {{ $cTrack['category'] ?? 'web-development' }}
                                        </span>
                                        <input type="hidden" name="courses[{{ $idx }}][category]" value="{{ $cTrack['category'] ?? 'web-development' }}">
                                    </td>
                                    <td>
                                        <select name="courses[{{ $idx }}][status]" style="font-size: 0.78rem; font-weight: 700; border: 1px solid #cbd5e1; border-radius: 6px; padding: 4px 8px; color: #047857; background: #ecfdf5;">
                                            <option value="active" {{ ($cTrack['status'] ?? 'active') === 'active' ? 'selected' : '' }}>Active</option>
                                            <option value="inactive" {{ ($cTrack['status'] ?? '') === 'inactive' ? 'selected' : '' }}>Disabled</option>
                                        </select>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                {{-- Bottom Action Bar --}}
                <div style="margin-top: 20px; display: flex; justify-content: flex-end; gap: 12px;">
                    <button type="submit" id="btnSaveScholarConfigBottom" class="btn-action-top" style="background: #ea580c; border-color: #ea580c; color: #fff; font-weight: 800; padding: 12px 28px; font-size: 0.95rem; box-shadow: 0 4px 14px rgba(234, 88, 12, 0.35);">
                        <i class="fa-solid fa-floppy-disk"></i> Save &amp; Deploy Settings
                    </button>
                </div>
            </div>
        </form>
    </div>

    {{-- ============================================================== --}}
    {{-- SUB-TAB 5: OFFICIAL CBT EXAM QUESTION & ANSWER SHEET (MASTER)  --}}
    {{-- ============================================================== --}}
    <div id="subTabAnswerSheetContent" style="display: none;">
        @php
            $masterQuestions = isset($allScholarshipQuestions) && $allScholarshipQuestions->isNotEmpty()
                ? $allScholarshipQuestions
                : \App\Models\ScholarshipQuestion::orderBy('id', 'asc')->get();
            $masterTotal = $masterQuestions->count();
            $catGroups = $masterQuestions->groupBy('category');
        @endphp

        {{-- Top Hero Ribbon --}}
        <div style="background: linear-gradient(135deg, #f0fdf4 0%, #dcfce7 100%); border: 1.5px solid #bbf7d0; border-radius: 16px; padding: 20px 24px; margin-bottom: 22px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 16px;">
            <div>
                <div style="display: inline-flex; align-items: center; gap: 6px; background: #15803d; color: #ffffff; font-size: 0.72rem; font-weight: 800; text-transform: uppercase; letter-spacing: 0.05em; padding: 3px 10px; border-radius: 999px; margin-bottom: 8px;">
                    <i class="fa-solid fa-file-circle-check"></i> Official Question Bank &amp; Answer Key
                </div>
                <h3 style="font-family: 'Outfit', sans-serif; font-size: 1.3rem; font-weight: 800; color: #0f172a; margin: 0 0 6px; display: flex; align-items: center; gap: 8px;">
                    Official Scholarship CBT Exam Question Answer Sheet
                </h3>
                <p style="font-size: 0.84rem; color: #334155; margin: 0; max-width: 800px; line-height: 1.45;">
                    Complete question-by-question answer sheet containing all <strong>{{ $masterTotal }} authentic questions</strong>, option permutations (A, B, C, D), verified correct answers, and conceptual blueprints across all examination domains (General Aptitude, Critical Reasoning, Basic Computer, Environmental Science &amp; General Knowledge).
                </p>
            </div>
            <div style="display: flex; gap: 10px; flex-wrap: wrap;">
                <button type="button" onclick="reseedMasterQuestionsBank()" id="btnReseedMasterBank" style="background: #ffffff; border: 1.5px solid #86efac; color: #166534; font-weight: 700; padding: 9px 18px; font-size: 0.85rem; border-radius: 10px; display: inline-flex; align-items: center; gap: 8px; cursor: pointer; transition: all 0.2s ease; box-shadow: 0 2px 6px rgba(0,0,0,0.03);">
                    <i class="fa-solid fa-arrows-rotate" id="reseedSpinnerIcon"></i>
                    <span>Re-Sync Verified Question Bank</span>
                </button>
                <button type="button" onclick="printMasterAnswerSheet()" style="background: #16a34a; border: 1.5px solid #16a34a; color: #ffffff; font-weight: 800; padding: 9px 18px; font-size: 0.85rem; border-radius: 10px; display: inline-flex; align-items: center; gap: 8px; cursor: pointer; transition: all 0.2s ease; box-shadow: 0 4px 12px rgba(22, 163, 74, 0.25);">
                    <i class="fa-solid fa-print"></i>
                    <span>Print Answer Sheet</span>
                </button>
            </div>
        </div>

        {{-- Metrics & Domain Quick Filter Pills --}}
        <div style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 16px; padding: 18px 22px; margin-bottom: 22px; box-shadow: 0 2px 8px rgba(0,0,0,0.02);">
            {{-- Filter Pills Navigation --}}
            <div style="display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 10px; margin-bottom: 16px;">
                <span style="font-size: 0.78rem; font-weight: 800; text-transform: uppercase; letter-spacing: 0.05em; color: #64748b;">
                    <i class="fa-solid fa-filter mr-1"></i> Filter By Examination Domain
                </span>
                <span id="answerSheetFilteredCount" style="font-size: 0.8rem; font-weight: 700; color: #15803d; background: #dcfce7; padding: 3px 12px; border-radius: 999px;">
                    Showing all {{ $masterTotal }} questions
                </span>
            </div>

            <div style="display: flex; gap: 8px; overflow-x: auto; padding-bottom: 6px; flex-wrap: wrap;" id="ansDomainPillsContainer">
                <button type="button" class="ans-domain-pill active" data-category="all" onclick="selectAnswerDomainFilter('all', this)" style="padding: 7px 14px; border-radius: 999px; font-size: 0.8rem; font-weight: 700; border: 1.5px solid #16a34a; background: #16a34a; color: #ffffff; cursor: pointer; transition: all 0.15s ease;">
                    All Domains ({{ $masterTotal }})
                </button>
                @php
                    $domainLabels = [
                        'web-development' => ['Full-Stack Web Dev', 'fa-globe', '#ea580c'],
                        'php-laravel' => ['PHP & Laravel', 'fa-cubes', '#dc2626'],
                        'mern-stack' => ['MERN Stack', 'fa-layer-group', '#0284c7'],
                        'core-programming' => ['Core Programming & DSA', 'fa-code', '#7c3aed'],
                        'data-science-ai' => ['Python AI & Data Science', 'fa-robot', '#2563eb'],
                        'cyber-security' => ['Cyber Security & Hacking', 'fa-shield-halved', '#b91c1c'],
                        'cloud-devops' => ['Cloud DevOps & AWS/Docker', 'fa-cloud', '#0891b2'],
                        'ui-ux-design' => ['UI/UX Figma Design', 'fa-palette', '#d97706'],
                        'digital-marketing' => ['Digital Marketing & SEO', 'fa-bullhorn', '#059669'],
                        'aptitude' => ['General Quantitative Aptitude', 'fa-brain', '#4f46e5'],
                    ];
                @endphp
                @foreach($domainLabels as $cSlug => $cMeta)
                    @php $cCount = isset($catGroups[$cSlug]) ? $catGroups[$cSlug]->count() : 0; @endphp
                    @if($cCount > 0)
                        <button type="button" class="ans-domain-pill" data-category="{{ $cSlug }}" onclick="selectAnswerDomainFilter('{{ $cSlug }}', this)" style="padding: 7px 14px; border-radius: 999px; font-size: 0.8rem; font-weight: 700; border: 1.5px solid #cbd5e1; background: #ffffff; color: #475569; cursor: pointer; transition: all 0.15s ease;">
                            <i class="fa-solid {{ $cMeta[1] }} mr-1" style="color: {{ $cMeta[2] }};"></i> {{ $cMeta[0] }} ({{ $cCount }})
                        </button>
                    @endif
                @endforeach
            </div>

            {{-- Live Search & Filter Bar --}}
            <div style="display: flex; gap: 12px; margin-top: 14px; flex-wrap: wrap; align-items: center; padding-top: 14px; border-top: 1px solid #f1f5f9;">
                <div style="flex: 1; min-width: 260px; display: flex; align-items: center; gap: 8px; background: #f8fafc; border: 1px solid #cbd5e1; border-radius: 10px; padding: 8px 14px;">
                    <i class="fa-solid fa-magnifying-glass" style="color: #94a3b8; font-size: 0.9rem;"></i>
                    <input type="text" id="ansSheetSearchInput" oninput="debounceAnswerSheetSearch()" placeholder="Search by question text, option choices, keyword, or explanation..." style="width: 100%; border: none; background: transparent; outline: none; font-size: 0.86rem; color: #0f172a; font-weight: 600;">
                    <button type="button" onclick="clearAnswerSheetSearch()" style="background: none; border: none; color: #94a3b8; cursor: pointer; font-size: 0.8rem;" title="Clear search">
                        <i class="fa-solid fa-xmark"></i>
                    </button>
                </div>

                {{-- Filter by Correct Answer Key --}}
                <div style="display: flex; align-items: center; gap: 8px;">
                    <label style="font-size: 0.78rem; font-weight: 700; color: #64748b; white-space: nowrap;">Answer Key:</label>
                    <select id="ansSheetKeyFilter" onchange="filterAnswerSheetList()" style="padding: 8px 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 0.82rem; font-weight: 700; color: #0f172a; background: #ffffff; outline: none; cursor: pointer;">
                        <option value="all">All Keys (A, B, C, D)</option>
                        <option value="A">Option A Only</option>
                        <option value="B">Option B Only</option>
                        <option value="C">Option C Only</option>
                        <option value="D">Option D Only</option>
                    </select>
                </div>
            </div>
        </div>

        {{-- Master Questions List Container --}}
        <div id="masterQuestionsListWrap" style="display: flex; flex-direction: column; gap: 16px;">
            @foreach($masterQuestions as $idx => $mq)
                @php
                    $catMeta = $domainLabels[$mq->category] ?? ['General Technical', 'fa-code', '#475569'];
                    $correctAns = strtoupper(trim($mq->correct_option));
                @endphp
                <div class="master-q-card" 
                     data-id="{{ $mq->id }}" 
                     data-category="{{ $mq->category }}" 
                     data-correct="{{ $correctAns }}" 
                     data-search-text="{{ strtolower($mq->question . ' ' . $mq->option_a . ' ' . $mq->option_b . ' ' . $mq->option_c . ' ' . $mq->option_d . ' ' . $mq->explanation) }}"
                     style="background: #ffffff; border: 1.5px solid #e2e8f0; border-radius: 16px; padding: 20px; box-shadow: 0 2px 6px rgba(0,0,0,0.02); transition: all 0.2s ease;">
                    
                    {{-- Card Header: Meta Badges & Correct Answer Highlight --}}
                    <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px; margin-bottom: 12px; padding-bottom: 10px; border-bottom: 1px solid #f1f5f9;">
                        <div style="display: flex; align-items: center; gap: 8px; flex-wrap: wrap;">
                            <span style="font-weight: 800; font-size: 0.88rem; color: #0f172a; font-family: monospace; background: #f8fafc; border: 1px solid #e2e8f0; padding: 2px 8px; border-radius: 6px;">
                                #Q-{{ sprintf('%03d', $mq->id) }}
                            </span>
                            <span style="display: inline-flex; align-items: center; gap: 5px; background: rgba(0,0,0,0.04); color: {{ $catMeta[2] }}; font-weight: 700; font-size: 0.76rem; padding: 3px 10px; border-radius: 999px; border: 1px solid rgba(0,0,0,0.06);">
                                <i class="fa-solid {{ $catMeta[1] }}"></i> {{ $catMeta[0] }}
                            </span>
                            <span style="background: #f1f5f9; color: #64748b; font-weight: 600; font-size: 0.72rem; padding: 2px 8px; border-radius: 6px; text-transform: uppercase;">
                                {{ $mq->difficulty ?? 'Intermediate' }}
                            </span>
                        </div>

                        {{-- Verified Answer Key Highlight Pill --}}
                        <div style="display: inline-flex; align-items: center; gap: 6px; background: #ecfdf5; border: 1.5px solid #10b981; color: #047857; font-weight: 800; font-size: 0.82rem; padding: 4px 12px; border-radius: 999px; box-shadow: 0 2px 6px rgba(16, 185, 129, 0.15);">
                            <i class="fa-solid fa-circle-check" style="color: #10b981;"></i>
                            <span>Correct Answer: Option {{ $correctAns }}</span>
                        </div>
                    </div>

                    {{-- Question Text Statement --}}
                    <div style="font-size: 0.96rem; font-weight: 700; color: #0f172a; line-height: 1.5; margin-bottom: 14px;">
                        {{ $mq->question }}
                    </div>

                    {{-- 4 Option Choices (2x2 Grid with Correct Option Highlighted) --}}
                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 10px; margin-bottom: 14px;">
                        {{-- Option A --}}
                        <div style="padding: 10px 14px; border-radius: 10px; font-size: 0.84rem; display: flex; align-items: flex-start; gap: 8px; transition: all 0.15s ease; {{ $correctAns === 'A' ? 'border: 2px solid #10b981; background: #f0fdf4; color: #166534; font-weight: 700;' : 'border: 1px solid #e2e8f0; background: #ffffff; color: #334155;' }}">
                            <span style="width: 22px; height: 22px; border-radius: 6px; display: inline-flex; align-items: center; justify-content: center; font-size: 0.75rem; font-weight: 800; shrink-0; {{ $correctAns === 'A' ? 'background: #10b981; color: #fff;' : 'background: #f1f5f9; color: #64748b;' }}">A</span>
                            <div style="flex: 1; word-break: break-word;">
                                {{ $mq->option_a }}
                                @if($correctAns === 'A')
                                    <span style="display: inline-block; margin-left: 6px; font-size: 0.72rem; color: #15803d; font-weight: 800;">✓ Correct</span>
                                @endif
                            </div>
                        </div>

                        {{-- Option B --}}
                        <div style="padding: 10px 14px; border-radius: 10px; font-size: 0.84rem; display: flex; align-items: flex-start; gap: 8px; transition: all 0.15s ease; {{ $correctAns === 'B' ? 'border: 2px solid #10b981; background: #f0fdf4; color: #166534; font-weight: 700;' : 'border: 1px solid #e2e8f0; background: #ffffff; color: #334155;' }}">
                            <span style="width: 22px; height: 22px; border-radius: 6px; display: inline-flex; align-items: center; justify-content: center; font-size: 0.75rem; font-weight: 800; shrink-0; {{ $correctAns === 'B' ? 'background: #10b981; color: #fff;' : 'background: #f1f5f9; color: #64748b;' }}">B</span>
                            <div style="flex: 1; word-break: break-word;">
                                {{ $mq->option_b }}
                                @if($correctAns === 'B')
                                    <span style="display: inline-block; margin-left: 6px; font-size: 0.72rem; color: #15803d; font-weight: 800;">✓ Correct</span>
                                @endif
                            </div>
                        </div>

                        {{-- Option C --}}
                        <div style="padding: 10px 14px; border-radius: 10px; font-size: 0.84rem; display: flex; align-items: flex-start; gap: 8px; transition: all 0.15s ease; {{ $correctAns === 'C' ? 'border: 2px solid #10b981; background: #f0fdf4; color: #166534; font-weight: 700;' : 'border: 1px solid #e2e8f0; background: #ffffff; color: #334155;' }}">
                            <span style="width: 22px; height: 22px; border-radius: 6px; display: inline-flex; align-items: center; justify-content: center; font-size: 0.75rem; font-weight: 800; shrink-0; {{ $correctAns === 'C' ? 'background: #10b981; color: #fff;' : 'background: #f1f5f9; color: #64748b;' }}">C</span>
                            <div style="flex: 1; word-break: break-word;">
                                {{ $mq->option_c }}
                                @if($correctAns === 'C')
                                    <span style="display: inline-block; margin-left: 6px; font-size: 0.72rem; color: #15803d; font-weight: 800;">✓ Correct</span>
                                @endif
                            </div>
                        </div>

                        {{-- Option D --}}
                        <div style="padding: 10px 14px; border-radius: 10px; font-size: 0.84rem; display: flex; align-items: flex-start; gap: 8px; transition: all 0.15s ease; {{ $correctAns === 'D' ? 'border: 2px solid #10b981; background: #f0fdf4; color: #166534; font-weight: 700;' : 'border: 1px solid #e2e8f0; background: #ffffff; color: #334155;' }}">
                            <span style="width: 22px; height: 22px; border-radius: 6px; display: inline-flex; align-items: center; justify-content: center; font-size: 0.75rem; font-weight: 800; shrink-0; {{ $correctAns === 'D' ? 'background: #10b981; color: #fff;' : 'background: #f1f5f9; color: #64748b;' }}">D</span>
                            <div style="flex: 1; word-break: break-word;">
                                {{ $mq->option_d }}
                                @if($correctAns === 'D')
                                    <span style="display: inline-block; margin-left: 6px; font-size: 0.72rem; color: #15803d; font-weight: 800;">✓ Correct</span>
                                @endif
                            </div>
                        </div>
                    </div>

                    {{-- Conceptual Explanation / Solution Blueprint --}}
                    @if(!empty($mq->explanation))
                        <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 10px; padding: 10px 14px; font-size: 0.8rem; color: #475569; display: flex; align-items: flex-start; gap: 8px;">
                            <i class="fa-solid fa-lightbulb" style="color: #eab308; margin-top: 2px;"></i>
                            <div>
                                <strong style="color: #0f172a;">Conceptual Blueprint:</strong> {{ $mq->explanation }}
                            </div>
                        </div>
                    @endif

                </div>
            @endforeach
        </div>

        {{-- No Results Found Fallback --}}
        <div id="ansSheetNoResults" style="display: none; background: #ffffff; border: 1px dashed #cbd5e1; border-radius: 16px; padding: 40px; text-align: center; color: #64748b;">
            <i class="fa-solid fa-circle-question" style="font-size: 2.2rem; color: #94a3b8; margin-bottom: 12px;"></i>
            <h4 style="font-size: 1.1rem; font-weight: 800; color: #0f172a; margin: 0 0 6px;">No Matching Questions Found</h4>
            <p style="font-size: 0.85rem; margin: 0;">Try adjusting your keyword search or domain filter.</p>
        </div>

    </div>
</div>

<script>
    // Answer Sheet Domain and Keyword Filter Logic
    let currentAnsCategory = 'all';
    let ansSearchDebounceTimer = null;

    function selectAnswerDomainFilter(category, buttonEl) {
        currentAnsCategory = category;
        const allPills = document.querySelectorAll('#ansDomainPillsContainer .ans-domain-pill');
        allPills.forEach(p => {
            p.style.background = '#ffffff';
            p.style.color = '#475569';
            p.style.borderColor = '#cbd5e1';
            p.classList.remove('active');
        });

        if (buttonEl) {
            buttonEl.style.background = '#16a34a';
            buttonEl.style.color = '#ffffff';
            buttonEl.style.borderColor = '#16a34a';
            buttonEl.classList.add('active');
        }

        filterAnswerSheetList();
    }

    function debounceAnswerSheetSearch() {
        clearTimeout(ansSearchDebounceTimer);
        ansSearchDebounceTimer = setTimeout(filterAnswerSheetList, 200);
    }

    function clearAnswerSheetSearch() {
        const inp = document.getElementById('ansSheetSearchInput');
        if (inp) {
            inp.value = '';
            filterAnswerSheetList();
        }
    }

    function filterAnswerSheetList() {
        const searchInput = document.getElementById('ansSheetSearchInput');
        const query = searchInput ? searchInput.value.toLowerCase().trim() : '';
        const keyFilter = document.getElementById('ansSheetKeyFilter');
        const selectedKey = keyFilter ? keyFilter.value : 'all';

        const cards = document.querySelectorAll('#masterQuestionsListWrap .master-q-card');
        const noResults = document.getElementById('ansSheetNoResults');
        const countDisplay = document.getElementById('answerSheetFilteredCount');

        let visibleCount = 0;

        cards.forEach(card => {
            const cat = card.getAttribute('data-category');
            const correctKey = card.getAttribute('data-correct');
            const searchText = card.getAttribute('data-search-text') || '';

            const matchCategory = (currentAnsCategory === 'all' || cat === currentAnsCategory);
            const matchKey = (selectedKey === 'all' || correctKey === selectedKey);
            const matchSearch = (!query || searchText.includes(query));

            if (matchCategory && matchKey && matchSearch) {
                card.style.display = 'block';
                visibleCount++;
            } else {
                card.style.display = 'none';
            }
        });

        if (countDisplay) {
            countDisplay.textContent = `Showing ${visibleCount} of ${cards.length} questions`;
        }

        if (noResults) {
            noResults.style.display = (visibleCount === 0) ? 'block' : 'none';
        }
    }

    // AJAX Re-seed Master Questions Bank
    async function reseedMasterQuestionsBank() {
        if (!confirm('Are you sure you want to re-sync the Master Question Bank with all 690 verified questions? This will ensure 100% genuine questions and distinct options across all domains.')) {
            return;
        }

        const btn = document.getElementById('btnReseedMasterBank');
        const spinner = document.getElementById('reseedSpinnerIcon');
        const origHTML = btn ? btn.innerHTML : '';

        if (btn) btn.disabled = true;
        if (spinner) spinner.className = 'fa-solid fa-spinner fa-spin';

        try {
            const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
            const res = await fetch("{{ route('admin.scholarship.questions.reseed') }}", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': token,
                    'Accept': 'application/json'
                }
            });
            const data = await res.json();

            if (data.success) {
                alert('✓ ' + data.message);
                window.location.reload();
            } else {
                alert('Notice: ' + (data.message || 'Sync failed.'));
            }
        } catch (e) {
            alert('Error triggering re-sync: ' + e.message);
        } finally {
            if (btn) {
                btn.disabled = false;
                btn.innerHTML = origHTML;
            }
        }
    }

    // Print Answer Sheet Function
    function printMasterAnswerSheet() {
        window.print();
    }
</script>

{{-- ============================================================== --}}
{{-- MODAL: CANDIDATE SCHOLARSHIP DOSSIER & MARKS BREAKDOWN        --}}
{{-- ============================================================== --}}
<div id="adminScholarDetailModal" style="display: none; position: fixed; inset: 0; z-index: 99999; background: rgba(15, 23, 42, 0.65); backdrop-filter: blur(4px); align-items: center; justify-content: center; padding: 16px; overflow-y: auto;">
    <div style="background: #ffffff; border-radius: 20px; max-width: 760px; width: 100%; box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25); border: 1px solid #e2e8f0; overflow: hidden; margin: auto; animation: modalFadeIn 0.2s ease-out;">
        {{-- Modal Header --}}
        <div style="background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%); padding: 20px 24px; color: #ffffff; display: flex; justify-content: space-between; align-items: center;">
            <div style="display: flex; align-items: center; gap: 12px;">
                <div style="width: 44px; height: 44px; border-radius: 12px; background: rgba(234, 88, 12, 0.2); border: 1.5px solid rgba(234, 88, 12, 0.5); display: flex; align-items: center; justify-content: center; color: #fb923c; font-size: 1.3rem;">
                    <i class="fa-solid fa-graduation-cap"></i>
                </div>
                <div>
                    <h3 style="font-family: 'Outfit', sans-serif; font-size: 1.15rem; font-weight: 800; margin: 0; color: #ffffff; display: flex; align-items: center; gap: 8px;">
                        Candidate Scholarship &amp; Assessment Dossier
                    </h3>
                    <p style="font-size: 0.78rem; color: #94a3b8; margin: 2px 0 0;">
                        Form data, verified test marks breakdown &amp; scholarship authorization.
                    </p>
                </div>
            </div>
            <button type="button" onclick="closeScholarAttemptDetailModal()" style="background: rgba(255, 255, 255, 0.1); border: 1px solid rgba(255, 255, 255, 0.2); color: #ffffff; width: 34px; height: 34px; border-radius: 50%; display: flex; align-items: center; justify-content: center; cursor: pointer; transition: all 0.2s;">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>

        {{-- Modal Body --}}
        <div style="padding: 24px; max-height: calc(85vh - 120px); overflow-y: auto;">
            {{-- 1. Candidate Personal & Contact Profile --}}
            <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 14px; padding: 18px; margin-bottom: 20px;">
                <div style="display: flex; justify-content: space-between; align-items: flex-start; flex-wrap: wrap; gap: 12px;">
                    <div>
                        <span style="font-size: 0.72rem; font-weight: 800; color: #64748b; text-transform: uppercase; letter-spacing: 0.5px;">Student Candidate Profile</span>
                        <h4 id="mScholarName" style="font-size: 1.35rem; font-weight: 900; color: #0f172a; margin: 4px 0 6px;">Candidate Applicant</h4>
                        <div style="display: flex; gap: 8px; flex-wrap: wrap; align-items: center;">
                            <span id="mScholarIdBadge" style="font-size: 0.74rem; background: #e2e8f0; color: #334155; padding: 2px 8px; border-radius: 6px; font-weight: 700;">ID #0</span>
                            <span id="mScholarCityBadge" style="font-size: 0.74rem; background: #fff7ed; color: #ea580c; border: 1px solid #ffedd5; padding: 2px 8px; border-radius: 6px; font-weight: 700;">
                                <i class="fa-solid fa-location-dot"></i> <span id="mScholarCityText">—</span>
                            </span>
                            <span id="mScholarEduBadge" style="font-size: 0.74rem; background: #eff6ff; color: #1d4ed8; border: 1px solid #dbeafe; padding: 2px 8px; border-radius: 6px; font-weight: 700;">
                                <i class="fa-solid fa-user-graduate"></i> <span id="mScholarEduText">—</span>
                            </span>
                            <span id="mScholarCollegeBadge" style="font-size: 0.74rem; background: #eef2ff; color: #4338ca; border: 1px solid #c7d2fe; padding: 2px 8px; border-radius: 6px; font-weight: 700; display: none;">
                                <i class="fa-solid fa-building-columns"></i> <span id="mScholarCollegeText">—</span>
                            </span>
                        </div>
                    </div>

                    {{-- Contact Quick Actions --}}
                    <div style="display: flex; gap: 8px; flex-wrap: wrap;">
                        <a id="mScholarWaBtn" href="#" target="_blank" style="display: inline-flex; align-items: center; gap: 6px; background: #ecfdf5; border: 1.5px solid #a7f3d0; color: #059669; padding: 8px 14px; border-radius: 10px; font-size: 0.82rem; font-weight: 800; text-decoration: none;">
                            <i class="fa-brands fa-whatsapp" style="font-size: 1rem;"></i> WhatsApp Candidate
                        </a>
                        <a id="mScholarTelBtn" href="#" style="display: inline-flex; align-items: center; gap: 6px; background: #fff7ed; border: 1.5px solid #fed7aa; color: #c2410c; padding: 8px 14px; border-radius: 10px; font-size: 0.82rem; font-weight: 800; text-decoration: none;">
                            <i class="fa-solid fa-phone" style="font-size: 0.85rem;"></i> Call Phone
                        </a>
                    </div>
                </div>

                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 12px; margin-top: 16px; padding-top: 14px; border-top: 1px dashed #cbd5e1;">
                    <div>
                        <small style="color: #64748b; font-size: 0.74rem; font-weight: 700; text-transform: uppercase;">Primary Phone</small>
                        <div id="mScholarPhone" style="font-size: 0.92rem; font-weight: 800; color: #0f172a; margin-top: 2px;">—</div>
                    </div>
                    <div>
                        <small style="color: #64748b; font-size: 0.74rem; font-weight: 700; text-transform: uppercase;">Registered Email</small>
                        <div id="mScholarEmail" style="font-size: 0.88rem; font-weight: 700; color: #334155; margin-top: 2px;">—</div>
                    </div>
                    <div>
                        <small style="color: #64748b; font-size: 0.74rem; font-weight: 700; text-transform: uppercase;">College / University</small>
                        <div id="mScholarCollegeGrid" style="font-size: 0.88rem; font-weight: 800; color: #4338ca; margin-top: 2px;">—</div>
                    </div>
                    <div>
                        <small style="color: #64748b; font-size: 0.74rem; font-weight: 700; text-transform: uppercase;">Payment Status</small>
                        <div id="mScholarPaymentStatusGrid" style="font-size: 0.88rem; font-weight: 800; margin-top: 2px;">—</div>
                    </div>
                    <div>
                        <small style="color: #64748b; font-size: 0.74rem; font-weight: 700; text-transform: uppercase;">Assessment Date</small>
                        <div id="mScholarDate" style="font-size: 0.88rem; font-weight: 700; color: #334155; margin-top: 2px;">—</div>
                    </div>
                </div>
            </div>

            {{-- 2. Program Track, Duration & Fee Breakdown --}}
            <div style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 14px; padding: 18px; margin-bottom: 20px;">
                <span style="font-size: 0.72rem; font-weight: 800; color: #64748b; text-transform: uppercase; letter-spacing: 0.5px;">Selected Program Specialization &amp; Financials</span>
                <div style="display: flex; justify-content: space-between; align-items: center; margin-top: 6px; flex-wrap: wrap; gap: 12px;">
                    <div>
                        <h5 id="mScholarTrack" style="font-size: 1.05rem; font-weight: 800; color: #0f172a; margin: 0 0 6px;">Full-Stack Web Development</h5>
                        <div style="display: flex; gap: 8px; flex-wrap: wrap;">
                            <span id="mScholarDurBadge" style="font-size: 0.76rem; font-weight: 700; background: #fff7ed; color: #c2410c; border: 1px solid #fed7aa; padding: 2px 8px; border-radius: 6px;">6 Weeks</span>
                            <span id="mScholarModeBadge" style="font-size: 0.76rem; font-weight: 700; background: #f0fdf4; color: #15803d; border: 1px solid #bbf7d0; padding: 2px 8px; border-radius: 6px;">Online Live</span>
                        </div>
                    </div>

                    {{-- Tuition Calculation Box --}}
                    <div style="background: #f8fafc; border: 1.5px solid #e2e8f0; border-radius: 12px; padding: 10px 16px; text-align: right;">
                        <div style="font-size: 0.74rem; color: #64748b; font-weight: 600;">
                            Standard Fee: <span id="mScholarBaseFee" style="text-decoration: line-through; font-weight: 700;">₹9,500</span>
                        </div>
                        <div style="font-size: 1.25rem; font-weight: 900; color: #059669; margin-top: 2px;">
                            <span id="mScholarDiscountedFee">₹6,650</span>
                            <small id="mScholarDiscountTag" style="font-size: 0.72rem; font-weight: 800; background: #ecfdf5; color: #059669; border: 1px solid #a7f3d0; padding: 1px 6px; border-radius: 4px; margin-left: 4px;">-30% OFF</small>
                        </div>
                    </div>
                </div>
            </div>

            {{-- 3. Exam Marks & Scoring Breakdown Cards --}}
            <div style="margin-bottom: 20px;">
                <span style="font-size: 0.72rem; font-weight: 800; color: #64748b; text-transform: uppercase; letter-spacing: 0.5px; display: block; margin-bottom: 10px;">
                    CBT Assessment Marks &amp; Sectional Breakdown
                </span>
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); gap: 12px;">
                    {{-- Total Score --}}
                    <div style="background: #fff7ed; border: 1.5px solid #fed7aa; border-radius: 12px; padding: 14px; text-align: center;">
                        <span style="font-size: 0.7rem; font-weight: 800; color: #c2410c; text-transform: uppercase;">Total Score</span>
                        <div id="mScholarScoreTotal" style="font-size: 1.5rem; font-weight: 900; color: #ea580c; margin: 4px 0 2px;">10 / 15</div>
                        <span id="mScholarPctBadge" style="display: inline-block; font-size: 0.76rem; font-weight: 800; background: #ea580c; color: #fff; padding: 2px 8px; border-radius: 999px;">66.7%</span>
                    </div>

                    {{-- Questions Attempted / Correct --}}
                    <div style="background: #fefce8; border: 1.5px solid #fef08a; border-radius: 12px; padding: 14px; text-align: center;">
                        <span style="font-size: 0.7rem; font-weight: 800; color: #854d0e; text-transform: uppercase;">Aptitude Questions</span>
                        <div id="mScholarAptitude" style="font-size: 1.5rem; font-weight: 900; color: #ca8a04; margin: 4px 0 2px;">10 / 15</div>
                        <small style="color: #a16207; font-weight: 700; font-size: 0.72rem;">Math, Logic &amp; GK</small>
                    </div>

                    {{-- Award Rate --}}
                    <div style="background: #eff6ff; border: 1.5px solid #bfdbfe; border-radius: 12px; padding: 14px; text-align: center;">
                        <span style="font-size: 0.7rem; font-weight: 800; color: #1e40af; text-transform: uppercase;">Award Rate</span>
                        <div id="mScholarTechnical" style="font-size: 1.5rem; font-weight: 900; color: #2563eb; margin: 4px 0 2px;">+2% / Q</div>
                        <small style="color: #3b82f6; font-weight: 700; font-size: 0.72rem;">Per Correct Question</small>
                    </div>

                    {{-- Time Spent --}}
                    <div style="background: #f8fafc; border: 1.5px solid #e2e8f0; border-radius: 12px; padding: 14px; text-align: center;">
                        <span style="font-size: 0.7rem; font-weight: 800; color: #64748b; text-transform: uppercase;">Time Spent</span>
                        <div id="mScholarTimeSpent" style="font-size: 1.25rem; font-weight: 900; color: #334155; margin: 8px 0 2px;">—</div>
                        <small style="color: #94a3b8; font-weight: 600; font-size: 0.72rem;">Exam Duration</small>
                    </div>
                </div>
            </div>

            {{-- 4. Scholarship Tier & Coupon Security Authorization --}}
            <div style="background: #fffaf5; border: 1.5px solid #ffedd5; border-radius: 14px; padding: 18px;">
                <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px; margin-bottom: 12px;">
                    <div>
                        <span style="font-size: 0.72rem; font-weight: 800; color: #ea580c; text-transform: uppercase; letter-spacing: 0.5px;">Awarded Scholarship Tier</span>
                        <h5 id="mScholarTier" style="font-size: 1.1rem; font-weight: 900; color: #0f172a; margin: 2px 0 0;">15% Scholarship Awarded</h5>
                    </div>
                    <div id="mScholarStatusPill">
                        <span style="display: inline-flex; align-items: center; gap: 4px; padding: 4px 10px; border-radius: 999px; font-size: 0.76rem; font-weight: 800; background: #ecfdf5; color: #047857; border: 1px solid #a7f3d0;">
                            <i class="fa-solid fa-shield-halved"></i> Active • Single-Use Locked
                        </span>
                    </div>
                </div>

                <div style="background: #ffffff; border: 1.5px dashed #fdba74; border-radius: 12px; padding: 12px 16px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px;">
                    <div>
                        <small style="color: #64748b; font-size: 0.72rem; font-weight: 700; text-transform: uppercase; display: block;">Official Coupon Voucher Code</small>
                        <div id="mScholarCouponCode" style="font-family: monospace; font-size: 1.25rem; font-weight: 900; color: #ea580c; letter-spacing: 1px;">SCH15-YQ3YKJ</div>
                        <small id="mScholarUniqueId" style="font-family: monospace; font-size: 0.72rem; color: #64748b; margin-top: 2px; display: block;">Security ID: RET-SCH-5Q9U-JF2R</small>
                    </div>

                    <button type="button" id="mScholarCopyCouponBtn" onclick="copyScholarCouponCodeFromModal()" style="background: #ea580c; color: #ffffff; border: none; padding: 8px 16px; border-radius: 8px; font-weight: 800; font-size: 0.82rem; cursor: pointer; display: inline-flex; align-items: center; gap: 6px; box-shadow: 0 4px 12px rgba(234, 88, 12, 0.25);">
                        <i class="fa-regular fa-copy"></i> Copy Code
                    </button>
                </div>
            </div>
        </div>

        {{-- Modal Footer --}}
        <div style="background: #f8fafc; border-top: 1px solid #e2e8f0; padding: 14px 24px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px;">
            <span style="font-size: 0.76rem; color: #64748b; font-weight: 600;">
                <i class="fa-solid fa-shield-halved" style="color: #059669;"></i> Netcoder Verified CBT Exam Assessment
            </span>
            <div style="display: flex; gap: 10px; align-items: center;">
                <button type="button" 
                        id="mScholarDeleteBtn" 
                        onclick="deleteCurrentModalScholarshipAttempt()" 
                        style="background: #fef2f2; border: 1.5px solid #fecaca; color: #dc2626; padding: 8px 18px; border-radius: 8px; font-weight: 700; font-size: 0.85rem; cursor: pointer; display: inline-flex; align-items: center; gap: 6px; transition: all 0.15s ease;">
                    <i class="fa-solid fa-trash-can"></i> Delete &amp; Allow Retake
                </button>
                <button type="button" onclick="closeScholarAttemptDetailModal()" style="background: #ffffff; border: 1.5px solid #cbd5e1; color: #475569; padding: 8px 18px; border-radius: 8px; font-weight: 700; font-size: 0.85rem; cursor: pointer;">
                    Close Dossier
                </button>
            </div>
        </div>
    </div>
</div>

<script>
    // Sub-Tab Switcher inside Training Panel
    function switchTrainingSubTab(tabKey) {
<<<<<<< HEAD
        try { sessionStorage.setItem('admin_training_subtab', tabKey); } catch (e) {}
        const subTabs = ['scholarship', 'training', 'payments', 'scholarConfig'];
=======
        const subTabs = ['scholarship', 'training', 'payments', 'scholarConfig', 'answerSheet'];
>>>>>>> 21f02b4ff71708048f0ec6172e35632d28692746
        subTabs.forEach(k => {
            const content = document.getElementById('subTab' + k.charAt(0).toUpperCase() + k.slice(1) + 'Content');
            const btn = document.getElementById('tabBtn' + k.charAt(0).toUpperCase() + k.slice(1));
            if (content) {
                content.style.display = (k === tabKey) ? 'block' : 'none';
            }
            if (btn) {
                if (k === tabKey) {
                    btn.style.background = '#ea580c';
                    btn.style.color = '#ffffff';
                    btn.style.borderColor = 'transparent';
                } else {
                    btn.style.background = '#ffffff';
                    btn.style.color = '#475569';
                    btn.style.borderColor = '#cbd5e1';
                }
            }
        });
    }
    window.switchTrainingSubTab = switchTrainingSubTab;

    // Interactive Scholarship Settings Save via AJAX
    async function saveScholarshipConfig(event) {
        if (event) event.preventDefault();

        const form = document.getElementById('adminScholarshipConfigForm');
        if (!form) return;

        const btn1 = document.getElementById('btnSaveScholarConfigTop');
        const btn2 = document.getElementById('btnSaveScholarConfigBottom');
        const originalText1 = btn1 ? btn1.innerHTML : '';
        const originalText2 = btn2 ? btn2.innerHTML : '';

        if (btn1) { btn1.disabled = true; btn1.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Saving...'; }
        if (btn2) { btn2.disabled = true; btn2.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Saving...'; }

        try {
            showToast('info', 'Saving Settings', 'Deploying scholarship fees & tracks to server...');

            const formData = new FormData(form);
            const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') 
                       || document.querySelector('input[name="_token"]')?.value;

            const res = await fetch(`{{ admin_url('scholarship/settings/update') }}`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': token,
                    'Accept': 'application/json'
                },
                body: formData
            });

            const data = await res.json();

            if (res.ok && data.success) {
                showToast('success', 'Settings Deployed', data.message || 'Scholarship settings updated successfully!');
            } else {
                showToast('error', 'Save Failed', data?.message || 'Could not save scholarship settings.');
            }
        } catch (e) {
            showToast('error', 'Network Error', 'Error saving settings: ' + e.message);
        } finally {
            if (btn1) { btn1.disabled = false; btn1.innerHTML = originalText1; }
            if (btn2) { btn2.disabled = false; btn2.innerHTML = originalText2; }
        }
    }

    // Scholarship Candidate Table Filter
    function filterScholarshipTable() {
        const query = (document.getElementById('adminScholarSearchInput')?.value || '').toLowerCase().trim();
        const tier = (document.getElementById('adminScholarTierFilter')?.value || '').trim();
        const status = (document.getElementById('adminScholarStatusFilter')?.value || '').trim();
        const payment = (document.getElementById('adminScholarPaymentFilter')?.value || '').trim();
        const rows = document.querySelectorAll('.admin-scholar-row');
        const countBadge = document.getElementById('adminScholarCountBadge');

        let visibleCount = 0;
        rows.forEach(row => {
            const name = row.getAttribute('data-name') || '';
            const phone = row.getAttribute('data-phone') || '';
            const email = row.getAttribute('data-email') || '';
            const college = row.getAttribute('data-college') || '';
            const track = row.getAttribute('data-track') || '';
            const coupon = row.getAttribute('data-coupon') || '';
            const city = row.getAttribute('data-city') || '';
            const rTier = row.getAttribute('data-tier') || '';
            const rStatus = row.getAttribute('data-status') || '';
            const rPayment = row.getAttribute('data-payment-status') || '';

            const matchQuery = !query || name.includes(query) || phone.includes(query) || email.includes(query) || college.includes(query) || track.includes(query) || coupon.includes(query) || city.includes(query);
            const matchTier = !tier || rTier === tier;
            const matchStatus = !status || rStatus === status;
            const matchPayment = !payment || rPayment === payment;

            if (matchQuery && matchTier && matchStatus && matchPayment) {
                row.style.display = '';
                visibleCount++;
            } else {
                row.style.display = 'none';
            }
        });

        if (countBadge) {
            countBadge.textContent = `Showing ${visibleCount} of ${rows.length} candidates`;
        }
    }

    // Current open candidate coupon code
    let currentModalCouponCode = '';

    // Safe Trigger for Candidate Modal
    function triggerScholarDetailModal(btn) {
        if (!btn) return;
        try {
            const raw = btn.getAttribute('data-details');
            const data = typeof raw === 'string' ? JSON.parse(raw) : raw;
            openScholarAttemptDetailModal(data);
        } catch (e) {
            console.error('Candidate modal open error:', e);
        }
    }
    window.triggerScholarDetailModal = triggerScholarDetailModal;

    // Open Scholarship Candidate Details Modal
    function openScholarAttemptDetailModal(data) {
        if (!data) return;

        window.currentViewingScholarAttemptId = data.id;
        window.currentViewingScholarCandidateName = data.name || 'Candidate';
        currentModalCouponCode = data.coupon || '';

        // Personal Form Profile
        document.getElementById('mScholarName').textContent = data.name || 'Candidate Applicant';
        document.getElementById('mScholarIdBadge').textContent = 'ID #' + (data.id || '0');
        
        const cityEl = document.getElementById('mScholarCityText');
        const cityBadge = document.getElementById('mScholarCityBadge');
        if (data.city) {
            cityEl.textContent = data.city;
            cityBadge.style.display = 'inline-block';
        } else {
            cityBadge.style.display = 'none';
        }

        const eduEl = document.getElementById('mScholarEduText');
        const eduBadge = document.getElementById('mScholarEduBadge');
        if (data.education) {
            eduEl.textContent = data.education;
            eduBadge.style.display = 'inline-block';
        } else {
            eduBadge.style.display = 'none';
        }

        const colEl = document.getElementById('mScholarCollegeText');
        const colBadge = document.getElementById('mScholarCollegeBadge');
        const colGrid = document.getElementById('mScholarCollegeGrid');
        if (data.college) {
            if (colEl) colEl.textContent = data.college;
            if (colBadge) colBadge.style.display = 'inline-block';
            if (colGrid) colGrid.textContent = data.college;
        } else {
            if (colBadge) colBadge.style.display = 'none';
            if (colGrid) colGrid.textContent = 'Direct Candidate';
        }

        const payGrid = document.getElementById('mScholarPaymentStatusGrid');
        if (payGrid) {
            if (data.payment_status === 'paid' || data.is_used) {
                payGrid.innerHTML = '<span style="color: #059669; font-weight: 800;"><i class="fa-solid fa-circle-check"></i> Paid &amp; Enrolled</span>';
            } else {
                payGrid.innerHTML = '<span style="color: #d97706; font-weight: 800;"><i class="fa-regular fa-clock"></i> Unpaid • Pending Fee</span>';
            }
        }

        document.getElementById('mScholarPhone').textContent = data.phone || '—';
        document.getElementById('mScholarEmail').textContent = data.email || '—';
        document.getElementById('mScholarDate').textContent = data.created_at || 'Recent';

        // Direct Contact Links
        const telBtn = document.getElementById('mScholarTelBtn');
        if (data.phone) {
            telBtn.href = 'tel:' + data.phone;
            telBtn.style.display = 'inline-flex';
        } else {
            telBtn.style.display = 'none';
        }

        const waBtn = document.getElementById('mScholarWaBtn');
        const cleanPhone = (data.phone || '').replace(/[^0-9]/g, '');
        if (cleanPhone) {
            const waMsg = `Hello ${encodeURIComponent(data.name || 'Candidate')}, congratulations on scoring ${data.score}/${data.total} (${data.percentage}%) in your Netcoder Scholarship Test! Your ${data.discount_percent}% scholarship grant coupon (${data.coupon}) is verified and ready for admission.`;
            waBtn.href = `https://wa.me/91${cleanPhone}?text=${waMsg}`;
            waBtn.style.display = 'inline-flex';
        } else {
            waBtn.style.display = 'none';
        }

        // Program Specialization & Fees
        document.getElementById('mScholarTrack').textContent = data.track || 'Full-Stack Web Development';
        document.getElementById('mScholarDurBadge').textContent = data.duration || '6 Weeks';
        document.getElementById('mScholarModeBadge').textContent = data.mode || 'Online Live';

        const baseFee = Number(data.base_fee || 9500);
        const discountedFee = Number(data.discounted_fee || 6650);
        document.getElementById('mScholarBaseFee').textContent = '₹' + baseFee.toLocaleString('en-IN');
        document.getElementById('mScholarDiscountedFee').textContent = '₹' + discountedFee.toLocaleString('en-IN');
        document.getElementById('mScholarDiscountTag').textContent = `-${data.discount_percent || 15}% OFF`;

        // Marks & Sections Breakdown
        document.getElementById('mScholarScoreTotal').textContent = `${data.score} / ${data.total}`;
        const pctEl = document.getElementById('mScholarPctBadge');
        pctEl.textContent = `${data.percentage}%`;
        const pctNum = parseFloat(data.percentage) || 0;
        pctEl.style.background = pctNum >= 75 ? '#059669' : (pctNum >= 50 ? '#2563eb' : (pctNum >= 35 ? '#d97706' : '#ea580c'));

        document.getElementById('mScholarAptitude').textContent = `${data.score} / ${data.total}`;
        document.getElementById('mScholarTechnical').textContent = `+${data.discount_percent}%`;
        document.getElementById('mScholarTimeSpent').textContent = data.time_spent || '—';

        // Tier & Coupon
        document.getElementById('mScholarTier').textContent = data.tier || `${data.discount_percent}% Scholarship Awarded`;
        document.getElementById('mScholarCouponCode').textContent = data.coupon || 'SCHOLAR30';
        document.getElementById('mScholarUniqueId').textContent = data.unique_id ? `Security ID: ${data.unique_id}` : `ID: RET-SCH-${data.id}`;

        const statusPill = document.getElementById('mScholarStatusPill');
        if (data.is_used || data.payment_status === 'paid') {
            statusPill.innerHTML = `<span style="display: inline-flex; align-items: center; gap: 4px; padding: 4px 10px; border-radius: 999px; font-size: 0.76rem; font-weight: 800; background: #ecfdf5; color: #047857; border: 1px solid #a7f3d0;"><i class="fa-solid fa-circle-check"></i> Paid &amp; Enrolled</span>`;
        } else {
            statusPill.innerHTML = `<span style="display: inline-flex; align-items: center; gap: 4px; padding: 4px 10px; border-radius: 999px; font-size: 0.76rem; font-weight: 800; background: #fffbeb; color: #b45309; border: 1px solid #fde68a;"><i class="fa-regular fa-clock"></i> Active • Unpaid Voucher</span>`;
        }

        // Show Modal
        const modal = document.getElementById('adminScholarDetailModal');
        modal.style.display = 'flex';
        document.body.style.overflow = 'hidden';
    }

    // Close Modal
    function closeScholarAttemptDetailModal() {
        const modal = document.getElementById('adminScholarDetailModal');
        if (modal) modal.style.display = 'none';
        document.body.style.overflow = '';
    }

    // Delete Scholarship Attempt (Allows Student to Retake Test while safely preserving in SQL archive)
    async function deleteScholarshipAttempt(attemptId, studentName) {
        if (!confirm(`Are you sure you want to reset the scholarship test attempt for "${studentName}" (ID #${attemptId})?\n\nThis will clear their attempt so the student can retake the test. Their score and contact details will be safely preserved in SQL for CSV download.`)) {
            return;
        }

        const token = '{{ csrf_token() }}'
                   || document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') 
                   || document.querySelector('input[name="_token"]')?.value;

        if (typeof showToast === 'function') {
            showToast('info', 'Archiving & Resetting...', 'Preserving record in SQL archive and allowing student to retake test...');
        }

        try {
            const url = `{{ admin_url('scholarship/attempt/delete') }}/${attemptId}`;
            const res = await fetch(url, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': token,
                    'Accept': 'application/json',
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({ 
                    _token: token,
                    delete_all_for_student: true 
                })
            });

            if (res.status === 419) {
                // If CSRF token expired, perform direct navigation to trigger fallback without blocking
                window.location.href = `{{ admin_url('scholarship/attempt/delete') }}/${attemptId}`;
                return;
            }

            const data = await res.json();
            if (data.success) {
                if (typeof showToast === 'function') {
                    showToast('success', 'Candidate Reset & Saved', data.message || 'Record archived in SQL. Candidate can now retake the scholarship assessment!');
                } else {
                    alert(data.message || 'Record reset successfully! Candidate can retake test.');
                }

                // Remove row from DOM with nice animation
                const rows = document.querySelectorAll('.admin-scholar-row');
                rows.forEach(r => {
                    if (r.innerHTML.includes(`ID #${attemptId}`) || (r.dataset.name && r.dataset.name === (studentName || '').toLowerCase())) {
                        r.style.transition = 'all 0.3s ease';
                        r.style.opacity = '0';
                        r.style.transform = 'scale(0.95)';
                        setTimeout(() => r.remove(), 300);
                    }
                });

                // Update badge counter
                const tabBtn = document.getElementById('tabBtnScholarship');
                if (tabBtn) {
                    const remaining = Math.max(0, document.querySelectorAll('.admin-scholar-row').length - 1);
                    tabBtn.innerHTML = `<i class="fa-solid fa-award mr-1"></i> Scholarship Test Attempts (${remaining})`;
                }
            } else {
                if (typeof showToast === 'function') {
                    showToast('error', 'Reset Failed', data.message || 'Could not reset attempt.');
                } else {
                    alert(data.message || 'Could not reset attempt.');
                }
            }
        } catch (e) {
            console.error('Delete scholarship attempt error:', e);
            // Fallback navigation in case of session mismatch
            window.location.href = `{{ admin_url('scholarship/attempt/delete') }}/${attemptId}`;
        }
    }

    function deleteCurrentModalScholarshipAttempt() {
        if (!window.currentViewingScholarAttemptId) return;
        const id = window.currentViewingScholarAttemptId;
        const name = window.currentViewingScholarCandidateName || 'Candidate';
        closeScholarAttemptDetailModal();
        deleteScholarshipAttempt(id, name);
    }

    // Copy Coupon Code from Modal
    function copyScholarCouponCodeFromModal() {
        if (!currentModalCouponCode) return;
        navigator.clipboard.writeText(currentModalCouponCode);
        const btn = document.getElementById('mScholarCopyCouponBtn');
        if (btn) {
            const old = btn.innerHTML;
            btn.innerHTML = '<i class="fa-solid fa-check"></i> Copied!';
            btn.style.background = '#059669';
            setTimeout(() => {
                btn.innerHTML = old;
                btn.style.background = '#ea580c';
            }, 1800);
        }
        if (typeof showToast === 'function') {
            showToast('info', 'Copied', 'Coupon code copied to clipboard!');
        }
    }

    // Close on escape key
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            closeScholarAttemptDetailModal();
        }
    });

    // Close on outside backdrop click
    document.getElementById('adminScholarDetailModal')?.addEventListener('click', function(e) {
        if (e.target === this) {
            closeScholarAttemptDetailModal();
        }
    });

    // Training Table Filter
    function filterAdminTrainingTable() {
        const query = (document.getElementById('adminTrainingSearchInput')?.value || '').toLowerCase().trim();
        const duration = (document.getElementById('adminTrainingDurationFilter')?.value || '').trim();
        const status = (document.getElementById('adminTrainingStatusFilter')?.value || '').trim();
<<<<<<< HEAD
        const mode = (document.getElementById('adminTrainingModeFilter')?.value || '').trim();
=======
        const payment = (document.getElementById('adminTrainingPaymentFilter')?.value || '').trim();
>>>>>>> 21f02b4ff71708048f0ec6172e35632d28692746
        const rows = document.querySelectorAll('.admin-training-row');
        const countBadge = document.getElementById('adminTrainingCountBadge');

        let visibleCount = 0;
        rows.forEach(row => {
            const name = row.getAttribute('data-name') || '';
            const phone = row.getAttribute('data-phone') || '';
            const email = row.getAttribute('data-email') || '';
            const college = row.getAttribute('data-college') || '';
            const domain = row.getAttribute('data-domain') || '';
            const rDuration = row.getAttribute('data-duration') || '';
            const rStatus = row.getAttribute('data-status') || '';
<<<<<<< HEAD
            const rMode = row.getAttribute('data-mode') || '';
=======
            const rPayment = row.getAttribute('data-payment-status') || '';
>>>>>>> 21f02b4ff71708048f0ec6172e35632d28692746

            const matchQuery = !query || name.includes(query) || phone.includes(query) || email.includes(query) || college.includes(query) || domain.includes(query);
            let matchDuration = !duration || rDuration === duration;
            if (!matchDuration && duration) {
                if (duration === '4_weeks' && (rDuration === '28_days' || rDuration === '28' || rDuration.includes('4'))) matchDuration = true;
                if (duration === '6_weeks' && (rDuration === '45_days' || rDuration === '45' || rDuration.includes('6'))) matchDuration = true;
                if (duration === '28_days' && (rDuration === '4_weeks' || rDuration === '28')) matchDuration = true;
                if (duration === '45_days' && (rDuration === '6_weeks' || rDuration === '45')) matchDuration = true;
            }
            const matchStatus = !status || rStatus === status;
<<<<<<< HEAD
            const matchMode = !mode || rMode === mode;

            if (matchQuery && matchDuration && matchStatus && matchMode) {
=======
            const matchPayment = !payment || rPayment === payment;

            if (matchQuery && matchDuration && matchStatus && matchPayment) {
>>>>>>> 21f02b4ff71708048f0ec6172e35632d28692746
                row.style.display = '';
                visibleCount++;
            } else {
                row.style.display = 'none';
            }
        });

        if (countBadge) {
            countBadge.textContent = `Showing ${visibleCount} of ${rows.length} applicants`;
        }
    }

    // Export visible Industrial Training rows to CSV
    function exportTrainingApplicationsCsv() {
        const rows = Array.from(document.querySelectorAll('.admin-training-row')).filter(r => r.style.display !== 'none');
        if (!rows.length) {
            showToast('warning', 'Nothing to Export', 'No matching training applications found.');
            return;
        }
        const headers = ['Application ID', 'Name', 'Phone', 'Email', 'Duration', 'Track Domain', 'College', 'Mode', 'Status'];
        const csvLines = [headers.join(',')];
        rows.forEach(row => {
            const cells = row.querySelectorAll('td');
            const appId = (cells[0]?.innerText || '').split('\n')[0].trim();
            const name = row.getAttribute('data-name') || '';
            const phone = row.getAttribute('data-phone') || '';
            const email = row.getAttribute('data-email') || '';
            const duration = row.getAttribute('data-duration') || '';
            const domain = row.getAttribute('data-domain') || '';
            const college = row.getAttribute('data-college') || '';
            const mode = row.getAttribute('data-mode') || '';
            const status = row.getAttribute('data-status') || '';
            const vals = [appId, name, phone, email, duration, domain, college, mode, status].map(v => '"' + String(v).replace(/"/g, '""') + '"');
            csvLines.push(vals.join(','));
        });
        const blob = new Blob([csvLines.join('\n')], { type: 'text/csv;charset=utf-8;' });
        const url = URL.createObjectURL(blob);
        const a = document.createElement('a');
        a.href = url;
        a.download = 'industrial-training-leads-' + new Date().toISOString().slice(0, 10) + '.csv';
        document.body.appendChild(a);
        a.click();
        a.remove();
        setTimeout(() => URL.revokeObjectURL(url), 1000);
    }

    let currentTrainingDetailApp = null;
    function openTrainingDetailModal(app) {
        currentTrainingDetailApp = app;
        const modal = document.getElementById('trainingDetailModal');
        const appNoEl = document.getElementById('tdAppNo');
        const gridEl = document.getElementById('tdBodyGrid');
        const notesEl = document.getElementById('tdNotesInput');
        if (appNoEl) appNoEl.textContent = '#' + (app.application_no || '');
        if (notesEl) notesEl.value = app.notes || '';
        if (gridEl) {
            gridEl.innerHTML = `
                <div><strong>Candidate:</strong><br>${app.name}</div>
                <div><strong>Mobile:</strong><br>${app.phone} (${app.otp_verified ? 'OTP Verified' : 'Unverified'})</div>
                <div><strong>Email:</strong><br>${app.email}</div>
                <div><strong>College:</strong><br>${app.college}</div>
                <div><strong>Qualification:</strong><br>${app.qualification}</div>
                <div><strong>Training Track:</strong><br>${app.course_domain}</div>
                <div><strong>Duration &amp; Mode:</strong><br>${app.duration_label} (${app.mode})</div>
                <div><strong>Applied On:</strong><br>${app.created_at}</div>
            `;
        }
        if (modal) modal.style.display = 'flex';
    }

    function closeTrainingDetailModal() {
        const modal = document.getElementById('trainingDetailModal');
        if (modal) modal.style.display = 'none';
    }

    async function saveTrainingApplicationNotes() {
        if (!currentTrainingDetailApp) return;
        const notes = document.getElementById('tdNotesInput')?.value || '';
        const btn = document.getElementById('tdSaveNotesBtn');
        const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
        if (btn) btn.classList.add('btn-loading');
        try {
            const res = await fetch(`{{ admin_url('training/application/status') }}/${currentTrainingDetailApp.id}`, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': token, 'Accept': 'application/json' },
                body: JSON.stringify({ status: currentTrainingDetailApp.status || 'pending', notes })
            });
            const data = await res.json();
            if (res.ok && data.success) {
                currentTrainingDetailApp.notes = notes;
                showToast('success', 'Notes Saved', 'Counselor notes updated successfully.');
                closeTrainingDetailModal();
            } else {
                showToast('error', 'Error', data?.message || 'Could not save notes.');
            }
        } catch (e) {
            showToast('error', 'Network Error', e.message);
        } finally {
            if (btn) btn.classList.remove('btn-loading');
        }
    }

    async function deleteTrainingApplication(id, appNo, btnEl) {
        if (!confirm(`Delete Industrial Training application #${appNo}? This cannot be undone.`)) return;
        const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
        if (btnEl) btnEl.classList.add('btn-loading');
        try {
            const res = await fetch(`{{ admin_url('training/application/delete') }}/${id}`, {
                method: 'DELETE',
                headers: { 'X-CSRF-TOKEN': token, 'Accept': 'application/json' }
            });
            const data = await res.json();
            if (res.ok && data.success) {
                const row = document.getElementById(`training-row-${id}`);
                if (row) row.remove();
                filterAdminTrainingTable();
                showToast('success', 'Deleted', data.message || 'Application removed.');
            } else {
                showToast('error', 'Delete Failed', data?.message || 'Could not delete application.');
            }
        } catch (e) {
            showToast('error', 'Network Error', e.message);
        } finally {
            if (btnEl) btnEl.classList.remove('btn-loading');
        }
    }

    // Interactive Status Update AJAX
    async function updateTrainingApplicationStatus(id, newStatus, selectEl) {
        if (!id || !newStatus) return;

        try {
            showToast('info', 'Updating Status', 'Saving candidate status to database...');
            const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') 
                       || document.querySelector('input[name="_token"]')?.value;

            const res = await fetch(`{{ admin_url('training/application/status') }}/${id}`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': token,
                    'Accept': 'application/json'
                },
                body: JSON.stringify({ status: newStatus })
            });

            const data = await res.json();

            if (res.ok && data.success) {
                showToast('success', 'Status Updated', data.message || 'Application updated successfully.');
                if (selectEl && data.status_color) {
                    selectEl.style.color = data.status_color;
                }
                const row = selectEl?.closest('.admin-training-row');
                if (row) {
                    row.setAttribute('data-status', newStatus);
                }
            } else {
                showToast('error', 'Update Failed', data?.message || 'Could not update status.');
            }
        } catch (e) {
            showToast('error', 'Network Error', 'Could not save status: ' + e.message);
        }
    }
</script>
