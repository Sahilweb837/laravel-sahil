{{-- ============================================================
     ACTIVE STUDENTS & COURSE ENROLLMENTS MANAGER WITH FEES
     ============================================================ --}}
<div class="panel">
    <div class="panel-header">
        <h2><i class="fa-solid fa-user-graduate" style="color: var(--primary-color);"></i> Active Students &amp; Course Enrollments</h2>
        <div style="display:flex;gap:10px;flex-wrap:wrap;">
            <button type="button" class="btn-publish" onclick="openEnrollStudentModal()">
                <i class="fa-solid fa-user-plus"></i> Enroll Student with Custom Fees
            </button>
        </div>
    </div>

    @php
        $totalCollectedFees = $enrollmentsList->sum(fn($e) => $e->effective_fee_paid);
        $totalDueFees = $enrollmentsList->sum(fn($e) => $e->effective_fee_due);
        $totalCourseValue = $enrollmentsList->sum(fn($e) => $e->effective_fee_total);
    @endphp

    <div class="stats-grid" style="margin-bottom: 24px;">
        <div class="stat-card">
            <div class="stat-icon stat-purple"><i class="fa-solid fa-users"></i></div>
            <div class="stat-details">
                <h3>{{ $studentsList->count() }}</h3>
                <p>Registered Students</p>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon stat-orange"><i class="fa-solid fa-book-bookmark"></i></div>
            <div class="stat-details">
                <h3>{{ $enrollmentsList->where('status', 'active')->count() }}</h3>
                <p>Active Enrollments</p>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon stat-teal"><i class="fa-solid fa-indian-rupee-sign"></i></div>
            <div class="stat-details">
                <h3 style="color:#059669;">₹{{ number_format($totalCollectedFees) }}</h3>
                <p>Fees Collected</p>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon stat-indigo" style="background:rgba(239,68,68,0.1);color:#ef4444;"><i class="fa-solid fa-clock-rotate-left"></i></div>
            <div class="stat-details">
                <h3 style="color:#dc2626;">₹{{ number_format($totalDueFees) }}</h3>
                <p>Pending / Due Balance</p>
            </div>
        </div>
    </div>

    <div class="blogs-table-card">
        <div class="crud-toolbar">
            <div style="position: relative; flex: 1; min-width: 220px; max-width: 340px;">
                <i class="fa-solid fa-search" style="position: absolute; left: 14px; top: 50%; transform: translateY(-50%); color: #64748b; pointer-events: none;"></i>
                <input type="text" id="studentSearch" class="crud-search" placeholder="Search student, course or fee..." onkeyup="filterEnrollments()">
            </div>
            <div style="display:flex;gap:8px;align-items:center;flex-wrap:wrap;">
                <select id="enrollmentStatusFilter" class="crud-filter-select" onchange="filterEnrollments()">
                    <option value="">All Access Statuses</option>
                    <option value="active">Active Only</option>
                    <option value="completed">Completed Only</option>
                </select>
                <select id="feeStatusFilter" class="crud-filter-select" onchange="filterEnrollments()">
                    <option value="">All Fee Statuses</option>
                    <option value="paid">Fully Paid</option>
                    <option value="partial">Partial / Balance Due</option>
                    <option value="due">Full Due / Unpaid</option>
                </select>
            </div>
        </div>

        <div id="enrollmentsTableBody">
            @forelse($enrollmentsList as $enr)
                @php
                    $user = $enr->user;
                    $course = $enr->course;
                    $feeStatus = $enr->effective_fee_status;
                    $feeTotal = $enr->effective_fee_total;
                    $feePaid = $enr->effective_fee_paid;
                    $feeDue = $enr->effective_fee_due;
                @endphp
                <div class="blog-row-item enrollment-row"
                     data-name="{{ strtolower($user->name ?? 'Student #' . $enr->user_id) }}"
                     data-email="{{ strtolower($user->email ?? '') }}"
                     data-course="{{ strtolower($course->title ?? 'Course #' . $enr->course_id) }}"
                     data-status="{{ strtolower($enr->status) }}"
                     data-feestatus="{{ strtolower($feeStatus) }}"
                     style="padding: 18px 20px; gap: 16px;">
                    
                    {{-- Student & Course Info --}}
                    <div style="display: flex; align-items: flex-start; gap: 14px; flex: 1.2; min-width: 280px;">
                        <div style="width: 48px; height: 48px; border-radius: 14px; background: linear-gradient(135deg, #ff5532 0%, #ff8061 100%); color: white; display: flex; align-items: center; justify-content: center; font-weight: 800; font-size: 1.15rem; flex-shrink: 0; box-shadow: 0 4px 12px rgba(255,85,50,0.25);">
                            {{ strtoupper(substr($user->name ?? 'S', 0, 1)) }}
                        </div>
                        <div>
                            <div style="font-weight: 750; font-size: 0.98rem; color: var(--text-main); display: flex; align-items: center; gap: 8px; flex-wrap:wrap;">
                                <span>{{ $user->name ?? 'Unknown Student' }}</span>
                                <span style="font-size: 0.72rem; padding: 2px 8px; border-radius: 99px; background: #f1f5f9; color: #475569; font-weight: 700;">#NC-{{ str_pad($enr->user_id, 4, '0', STR_PAD_LEFT) }}</span>
                            </div>
                            <div style="font-size: 0.8rem; color: var(--text-muted); display: flex; align-items: center; gap: 8px; margin-top: 3px; flex-wrap: wrap;">
                                <span><i class="fa-solid fa-envelope"></i> {{ $user->email ?? 'No email' }}</span>
                                @if(!empty($user->phone))
                                    <span>·</span>
                                    <span><i class="fa-solid fa-phone"></i> {{ $user->phone }}</span>
                                @endif
                            </div>
                            <div style="font-size: 0.86rem; color: var(--text-main); font-weight: 700; margin-top: 6px; display: flex; align-items: center; gap: 6px; flex-wrap:wrap;">
                                <i class="fa-solid fa-graduation-cap" style="color:var(--primary-color);"></i>
                                <span>{{ $course->title ?? 'Course #' . $enr->course_id }}</span>
                                <span style="font-size:0.75rem;font-weight:600;color:#64748b;background:#f8fafc;padding:2px 6px;border-radius:4px;border:1px solid #e2e8f0;">
                                    {{ $enr->program_days ?: 'Regular Standard Track' }}
                                </span>
                            </div>
                        </div>
                    </div>

                    {{-- Fees Status & Breakdown --}}
                    <div style="min-width: 220px; padding: 10px 14px; background: #f8fafc; border-radius: 10px; border: 1px solid #e2e8f0;">
                        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom: 4px;">
                            <span style="font-size: 0.72rem; text-transform:uppercase; font-weight: 800; color:#64748b;">Fee Status</span>
                            @if($feeStatus === 'paid')
                                <span style="font-size:0.72rem; font-weight:800; background:#dcfce7; color:#15803d; border:1px solid #bbf7d0; padding:2px 8px; border-radius:99px;">
                                    <i class="fa-solid fa-circle-check"></i> FULLY PAID
                                </span>
                            @elseif($feeStatus === 'partial')
                                <span style="font-size:0.72rem; font-weight:800; background:#fff7ed; color:#c2410c; border:1px solid #fed7aa; padding:2px 8px; border-radius:99px;">
                                    <i class="fa-solid fa-circle-exclamation"></i> PARTIAL DUE
                                </span>
                            @else
                                <span style="font-size:0.72rem; font-weight:800; background:#fef2f2; color:#b91c1c; border:1px solid #fecaca; padding:2px 8px; border-radius:99px;">
                                    <i class="fa-solid fa-triangle-exclamation"></i> PAYMENT DUE
                                </span>
                            @endif
                        </div>

                        <div style="display:flex; justify-content:space-between; font-size:0.8rem; margin-top:4px;">
                            <span style="color:#64748b;">Total Fee:</span>
                            <strong style="color:#0f172a;">₹{{ number_format($feeTotal) }}</strong>
                        </div>
                        <div style="display:flex; justify-content:space-between; font-size:0.8rem; margin-top:2px;">
                            <span style="color:#64748b;">Amount Paid:</span>
                            <strong style="color:#059669;">₹{{ number_format($feePaid) }}</strong>
                        </div>
                        <div style="display:flex; justify-content:space-between; font-size:0.82rem; margin-top:2px; border-top:1px dashed #cbd5e1; padding-top:4px;">
                            <span style="color:{{ $feeDue > 0 ? '#dc2626' : '#64748b' }}; font-weight:700;">Remaining Due:</span>
                            <strong style="color:{{ $feeDue > 0 ? '#dc2626' : '#059669' }};">₹{{ number_format($feeDue) }}</strong>
                        </div>

                        <div style="margin-top: 6px; font-size:0.72rem; color:#475569; display:flex; gap:6px; flex-wrap:wrap; align-items:center;">
                            <span style="background:#fff; border:1px solid #cbd5e1; padding:2px 6px; border-radius:4px;">
                                <i class="fa-solid fa-wallet"></i> {{ $enr->payment_method ?: 'Cash' }}
                            </span>
                            @if(!empty($enr->due_date))
                                <span style="color:#c2410c; font-weight:700;">
                                    <i class="fa-regular fa-calendar"></i> Due: {{ \Carbon\Carbon::parse($enr->due_date)->format('M d, Y') }}
                                </span>
                            @endif
                            @if(!empty($enr->payment_notes))
                                <span title="{{ $enr->payment_notes }}" style="color:#64748b; cursor:help;">
                                    <i class="fa-regular fa-comment-dots"></i> Note
                                </span>
                            @endif
                        </div>
                    </div>

                    {{-- Enrolled Date & Status --}}
                    <div style="text-align: right; min-width: 140px;">
                        <div style="font-size: 0.74rem; color: var(--text-muted); font-weight: 600;">Enrolled Date</div>
                        <div style="font-size: 0.84rem; font-weight: 750; color: #0f172a;">
                            {{ $enr->enrolled_at ? \Illuminate\Support\Carbon::parse($enr->enrolled_at)->format('M d, Y') : 'N/A' }}
                        </div>
                        <div style="margin-top: 6px;">
                            <span class="status-badge {{ $enr->status === 'active' ? 'status-published' : ($enr->status === 'completed' ? 'status-draft' : '') }}" style="{{ $enr->status === 'completed' ? 'background:#eff6ff;color:#1d4ed8;border-color:#bfdbfe;' : '' }}">
                                {{ strtoupper($enr->status) }}
                            </span>
                        </div>
                    </div>

                    {{-- Action Buttons --}}
                    <div style="display: flex; gap: 6px; align-items:center; flex-wrap:wrap;">
                        {{-- Verify Manual Payment & Activate Modules Trigger --}}
                        @if($feeStatus !== 'paid' || $enr->status !== 'active')
                            <button type="button" class="tb-btn" onclick="verifyEnrollmentPayment({{ $enr->id }}, this)" title="Verify Payment & Unlock All Modules" style="background: linear-gradient(135deg, #10b981 0%, #059669 100%); color: #ffffff; border: none; font-weight: 700; padding: 6px 12px; border-radius: 8px; box-shadow: 0 2px 6px rgba(16,185,129,0.25);">
                                <i class="fa-solid fa-circle-check"></i> Verify &amp; Unlock
                            </button>
                        @endif

                        {{-- Edit / Update Fees Modal Trigger --}}
                        <button type="button" class="tb-btn" onclick="openEditEnrollmentModal({{ $enr->id }})" title="Update Fees &amp; Installments" style="color:#b45309; border-color:#fde68a; background:#fefce8;">
                            <i class="fa-solid fa-indian-rupee-sign"></i> Edit Fees
                        </button>

                        {{-- Status Toggle Form --}}
                        @if($enr->status === 'active')
                            <form method="POST" action="{{ admin_url('student/enrollment/update/' . $enr->id) }}" style="display:inline;">
                                @csrf
                                <input type="hidden" name="status" value="completed">
                                <button type="submit" class="tb-btn" title="Mark as Completed" style="color:#059669; border-color:#a7f3d0;">
                                    <i class="fa-solid fa-check"></i> Complete
                                </button>
                            </form>
                        @else
                            <form method="POST" action="{{ admin_url('student/enrollment/update/' . $enr->id) }}" style="display:inline;">
                                @csrf
                                <input type="hidden" name="status" value="active">
                                <button type="submit" class="tb-btn" title="Reactivate Enrollment" style="color:#2563eb; border-color:#bfdbfe;">
                                    <i class="fa-solid fa-rotate-left"></i> Activate
                                </button>
                            </form>
                        @endif

                        {{-- Delete / Revoke Form --}}
                        <form method="POST" action="{{ admin_url('student/enrollment/delete/' . $enr->id) }}" onsubmit="return confirm('Revoke this course enrollment for student? Progress will be cleared.');" style="display:inline;">
                            @csrf
                            <button type="submit" class="tb-btn" style="color: #ef4444; border-color: #fecaca;" title="Revoke Enrollment">
                                <i class="fa-solid fa-trash"></i>
                            </button>
                        </form>
                    </div>
                </div>
            @empty
                <div style="padding: 60px 20px; text-align: center; color: var(--text-muted);">
                    <i class="fa-solid fa-user-graduate fa-3x" style="margin-bottom: 16px; opacity: 0.3;"></i>
                    <p style="font-size: 1rem;">No active student enrollments found</p>
                    <p style="font-size: 0.85rem; margin-top: 8px;">Click "Enroll Student with Custom Fees" above to assign any course to a student with customized fees</p>
                </div>
            @endforelse
        </div>
    </div>
</div>

{{-- 1. ENROLL STUDENT MODAL --}}
<div class="admin-modal-overlay" id="enrollStudentModal">
    <div class="admin-modal-box admin-modal-box-wide">
        <div class="modal-head">
            <h3><i class="fa-solid fa-user-plus" style="color: var(--primary-color);"></i> Enroll Student with Custom Fees</h3>
            <button class="modal-close" onclick="closeEnrollStudentModal()"><i class="fa-solid fa-xmark"></i></button>
        </div>
        <div class="modal-body">
            <form method="POST" action="{{ admin_url('student/enroll') }}" id="enrollStudentForm">
                @csrf
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 18px;">
                    <div>
                        <div class="form-group">
                            <label>Select Student <span style="color:var(--primary-color)">*</span></label>
                            <select name="user_id" class="form-control" required>
                                <option value="">-- Choose Student Account --</option>
                                @foreach($studentsList as $st)
                                    <option value="{{ $st->id }}">{{ $st->name }} ({{ $st->email ?: ($st->phone ?: 'ID #' . $st->id) }})</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group">
                            <label>Select Course <span style="color:var(--primary-color)">*</span></label>
                            <select name="course_id" id="enrollCourseSelect" class="form-control" onchange="onCourseSelected(this)" required>
                                <option value="">-- Choose Course --</option>
                                @foreach($courses as $c)
                                    @php
                                        $cPrice = (float) ($c->sale_price ?: $c->price ?: 0);
                                    @endphp
                                    <option value="{{ $c->id }}" data-price="{{ $cPrice }}">{{ $c->title }} ({{ $c->category->name ?? 'Course' }}) — ₹{{ number_format($cPrice) }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group">
                            <label>Training Track / Duration Option</label>
                            <select name="program_days_preset" id="programDaysPreset" class="form-control" onchange="onPresetDurationChange(this)">
                                <option value="Regular Standard Track" selected>Regular Standard Track</option>
                                <option value="6-Month Industrial Training &amp; Internship (180 Days)">6-Month Industrial Training &amp; Internship (180 Days)</option>
                                <option value="1-Year Placement Guarantee Master Track (365 Days)">1-Year Placement Guarantee Master Track (365 Days)</option>
                                <option value="3-Month Bootcamp">3-Month Professional Bootcamp (90 Days)</option>
                                <option value="45-Day Summer/Winter">45-Day Fast-Track Internship (45 Days)</option>
                                <option value="28-Day Skill Sprint">28-Day Foundation Sprint (28 Days)</option>
                                <option value="custom">Custom Duration / Specialized Batch...</option>
                            </select>
                            <input type="text" name="program_days" id="enrollProgramDays" class="form-control" value="Regular Standard Track" placeholder="Or enter custom duration text" style="margin-top:6px;">
                        </div>

                        <div class="form-group">
                            <label>Initial Access Status</label>
                            <select name="status" class="form-control">
                                <option value="active" selected>Active (Immediate Access to LMS)</option>
                                <option value="completed">Completed (Mark as Finished with 100% Progress)</option>
                            </select>
                        </div>
                    </div>

                    {{-- Fees & Payment Details Card --}}
                    <div style="background:#f8fafc; border:1px solid #e2e8f0; border-radius:12px; padding:16px;">
                        <h4 style="margin:0 0 12px; font-size:0.95rem; color:#0f172a; display:flex; align-items:center; gap:8px;">
                            <i class="fa-solid fa-indian-rupee-sign" style="color:var(--primary-color);"></i> Fees &amp; Payment Breakdown
                        </h4>

                        <div class="form-group">
                            <label>Total Course Fee (₹) <span style="color:var(--primary-color)">*</span></label>
                            <input type="number" name="fee_total" id="enrollFeeTotal" class="form-control" required min="0" step="1" value="0" oninput="calculateEnrollDue()" placeholder="e.g. 15000">
                        </div>

                        <div style="display:grid; grid-template-columns: 1fr 1fr; gap:12px;">
                            <div class="form-group">
                                <label>Paid Amount (₹)</label>
                                <input type="number" name="fee_paid" id="enrollFeePaid" class="form-control" min="0" step="1" value="0" oninput="calculateEnrollDue()" placeholder="e.g. 5000">
                            </div>

                            <div class="form-group">
                                <label>Balance Due (₹)</label>
                                <input type="number" name="fee_due" id="enrollFeeDue" class="form-control" min="0" step="1" value="0" readonly style="background:#fff; font-weight:800; color:#dc2626;">
                            </div>
                        </div>

                        <div style="display:grid; grid-template-columns: 1fr 1fr; gap:12px;">
                            <div class="form-group">
                                <label>Fee Status</label>
                                <select name="fee_status" id="enrollFeeStatus" class="form-control">
                                    <option value="paid">Fully Paid (No Dues)</option>
                                    <option value="partial">Partial Payment (Due Balance)</option>
                                    <option value="due">Unpaid / Full Due</option>
                                </select>
                            </div>

                            <div class="form-group">
                                <label>Payment Method</label>
                                <select name="payment_method" class="form-control">
                                    <option value="UPI / Online" selected>UPI / Online (GPay / PhonePe / Paytm)</option>
                                    <option value="Cash">Cash (Desk / Center Deposit)</option>
                                    <option value="Bank Transfer">Bank Transfer / NEFT / IMPS</option>
                                    <option value="Credit / Debit Card">Credit / Debit Card</option>
                                    <option value="Cheque">Cheque / Demand Draft</option>
                                </select>
                            </div>
                        </div>

                        <div class="form-group">
                            <label>Installment Due Date (if balance pending)</label>
                            <input type="date" name="due_date" class="form-control">
                        </div>

                        <div class="form-group" style="margin-bottom:0;">
                            <label>Payment Notes / Receipt Ref</label>
                            <input type="text" name="payment_notes" class="form-control" placeholder="e.g., Cash receipt #1049, balance to be cleared in 15 days">
                        </div>
                    </div>
                </div>

                <div class="modal-foot" style="margin-top:20px;">
                    <button type="button" class="btn-action-top" onclick="closeEnrollStudentModal()"><i class="fa-solid fa-xmark"></i> Cancel</button>
                    <button type="submit" class="btn-publish"><i class="fa-solid fa-check"></i> Save &amp; Activate Enrollment</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- 2. EDIT ENROLLMENT & FEES MODAL --}}
<div class="admin-modal-overlay" id="editEnrollmentModal">
    <div class="admin-modal-box admin-modal-box-wide">
        <div class="modal-head">
            <h3><i class="fa-solid fa-file-invoice-dollar" style="color: var(--primary-color);"></i> Update Student Fees &amp; Enrollment</h3>
            <button class="modal-close" onclick="closeEditEnrollmentModal()"><i class="fa-solid fa-xmark"></i></button>
        </div>
        <div class="modal-body">
            <form method="POST" id="editEnrollmentForm" action="">
                @csrf
                <input type="hidden" name="id" id="editEnrId">

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 18px;">
                    <div>
                        <div class="form-group">
                            <label>Student</label>
                            <input type="text" id="editEnrStudentName" class="form-control" readonly style="background:#f1f5f9; font-weight:700;">
                        </div>

                        <div class="form-group">
                            <label>Course</label>
                            <input type="text" id="editEnrCourseTitle" class="form-control" readonly style="background:#f1f5f9; font-weight:700;">
                        </div>

                        <div class="form-group">
                            <label>Training Duration / Track</label>
                            <input type="text" name="program_days" id="editEnrProgramDays" class="form-control" placeholder="e.g. 6-Month Industrial Training">
                        </div>

                        <div class="form-group">
                            <label>Enrollment Access Status</label>
                            <select name="status" id="editEnrStatus" class="form-control">
                                <option value="active">Active (Full Course Access)</option>
                                <option value="completed">Completed (Finished 100%)</option>
                            </select>
                        </div>
                    </div>

                    {{-- Fees Edit Box --}}
                    <div style="background:#f8fafc; border:1px solid #e2e8f0; border-radius:12px; padding:16px;">
                        <h4 style="margin:0 0 12px; font-size:0.95rem; color:#0f172a; display:flex; align-items:center; gap:8px;">
                            <i class="fa-solid fa-indian-rupee-sign" style="color:var(--primary-color);"></i> Modify Fee Installments
                        </h4>

                        <div class="form-group">
                            <label>Total Course Fee (₹)</label>
                            <input type="number" name="fee_total" id="editEnrFeeTotal" class="form-control" required min="0" step="1" oninput="calculateEditDue()">
                        </div>

                        <div style="display:grid; grid-template-columns: 1fr 1fr; gap:12px;">
                            <div class="form-group">
                                <label>Paid Amount (₹)</label>
                                <input type="number" name="fee_paid" id="editEnrFeePaid" class="form-control" min="0" step="1" oninput="calculateEditDue()">
                            </div>

                            <div class="form-group">
                                <label>Balance Due (₹)</label>
                                <input type="number" name="fee_due" id="editEnrFeeDue" class="form-control" min="0" step="1" readonly style="background:#fff; font-weight:800; color:#dc2626;">
                            </div>
                        </div>

                        <div style="display:grid; grid-template-columns: 1fr 1fr; gap:12px;">
                            <div class="form-group">
                                <label>Fee Status</label>
                                <select name="fee_status" id="editEnrFeeStatus" class="form-control">
                                    <option value="paid">Fully Paid (No Dues)</option>
                                    <option value="partial">Partial Payment (Due Balance)</option>
                                    <option value="due">Unpaid / Full Due</option>
                                </select>
                            </div>

                            <div class="form-group">
                                <label>Payment Method</label>
                                <select name="payment_method" id="editEnrPaymentMethod" class="form-control">
                                    <option value="UPI / Online">UPI / Online (GPay / PhonePe / Paytm)</option>
                                    <option value="Cash">Cash (Desk / Center Deposit)</option>
                                    <option value="Bank Transfer">Bank Transfer / NEFT / IMPS</option>
                                    <option value="Credit / Debit Card">Credit / Debit Card</option>
                                    <option value="Cheque">Cheque / Demand Draft</option>
                                </select>
                            </div>
                        </div>

                        <div class="form-group">
                            <label>Installment Due Date</label>
                            <input type="date" name="due_date" id="editEnrDueDate" class="form-control">
                        </div>

                        <div class="form-group" style="margin-bottom:0;">
                            <label>Payment Notes / Transaction Ref</label>
                            <input type="text" name="payment_notes" id="editEnrPaymentNotes" class="form-control">
                        </div>
                    </div>
                </div>

                <div class="modal-foot" style="margin-top:20px;">
                    <button type="button" class="btn-action-top" onclick="closeEditEnrollmentModal()"><i class="fa-solid fa-xmark"></i> Cancel</button>
                    <button type="submit" class="btn-publish"><i class="fa-solid fa-floppy-disk"></i> Save &amp; Update Fees</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    function openEnrollStudentModal() {
        document.getElementById('enrollStudentModal').style.display = 'flex';
        document.body.style.overflow = 'hidden';
    }
    function closeEnrollStudentModal() {
        document.getElementById('enrollStudentModal').style.display = 'none';
        document.body.style.overflow = '';
    }

    function onCourseSelected(selectEl) {
        const selectedOpt = selectEl.options[selectEl.selectedIndex];
        if (selectedOpt && selectedOpt.dataset.price) {
            const price = parseFloat(selectedOpt.dataset.price) || 0;
            const feeTotalInput = document.getElementById('enrollFeeTotal');
            if (feeTotalInput) {
                feeTotalInput.value = price;
                calculateEnrollDue();
            }
        }
    }

    function onPresetDurationChange(selectEl) {
        const val = selectEl.value;
        const targetInput = document.getElementById('enrollProgramDays');
        if (val === 'custom') {
            targetInput.value = '';
            targetInput.focus();
        } else {
            targetInput.value = val;
        }
    }

    function calculateEnrollDue() {
        const total = parseFloat(document.getElementById('enrollFeeTotal').value) || 0;
        const paid = parseFloat(document.getElementById('enrollFeePaid').value) || 0;
        const due = Math.max(0, total - paid);
        document.getElementById('enrollFeeDue').value = due;

        const statusSelect = document.getElementById('enrollFeeStatus');
        if (due <= 0 && total > 0) {
            statusSelect.value = 'paid';
        } else if (paid > 0 && due > 0) {
            statusSelect.value = 'partial';
        } else if (total === 0) {
            statusSelect.value = 'paid';
        } else {
            statusSelect.value = 'due';
        }
    }

    async function openEditEnrollmentModal(id) {
        try {
            const res = await fetch(`{{ admin_url('student/enrollment/data') }}/${id}`);
            const json = await res.json();
            if (json.success && json.data) {
                const enr = json.data;
                document.getElementById('editEnrId').value = enr.id;
                document.getElementById('editEnrStudentName').value = `${enr.student_name} (${enr.student_email || 'No email'})`;
                document.getElementById('editEnrCourseTitle').value = enr.course_title;
                document.getElementById('editEnrProgramDays').value = enr.program_days || 'Regular Standard Track';
                document.getElementById('editEnrStatus').value = enr.status || 'active';

                document.getElementById('editEnrFeeTotal').value = enr.fee_total;
                document.getElementById('editEnrFeePaid').value = enr.fee_paid;
                document.getElementById('editEnrFeeDue').value = enr.fee_due;
                document.getElementById('editEnrFeeStatus').value = enr.fee_status || 'paid';
                document.getElementById('editEnrPaymentMethod').value = enr.payment_method || 'Cash';
                document.getElementById('editEnrDueDate').value = enr.due_date || '';
                document.getElementById('editEnrPaymentNotes').value = enr.payment_notes || '';

                document.getElementById('editEnrollmentForm').action = `{{ admin_url('student/enrollment/update') }}/${enr.id}`;
                document.getElementById('editEnrollmentModal').style.display = 'flex';
                document.body.style.overflow = 'hidden';
            } else {
                alert('Could not load enrollment details.');
            }
        } catch (err) {
            alert('Error loading enrollment: ' + err.message);
        }
    }

    function closeEditEnrollmentModal() {
        document.getElementById('editEnrollmentModal').style.display = 'none';
        document.body.style.overflow = '';
    }

    function calculateEditDue() {
        const total = parseFloat(document.getElementById('editEnrFeeTotal').value) || 0;
        const paid = parseFloat(document.getElementById('editEnrFeePaid').value) || 0;
        const due = Math.max(0, total - paid);
        document.getElementById('editEnrFeeDue').value = due;

        const statusSelect = document.getElementById('editEnrFeeStatus');
        if (due <= 0 && total > 0) {
            statusSelect.value = 'paid';
        } else if (paid > 0 && due > 0) {
            statusSelect.value = 'partial';
        } else if (total === 0) {
            statusSelect.value = 'paid';
        } else {
            statusSelect.value = 'due';
        }
    }

    function filterEnrollments() {
        const query = document.getElementById('studentSearch').value.toLowerCase().trim();
        const statusFilter = document.getElementById('enrollmentStatusFilter').value.toLowerCase().trim();
        const feeFilter = document.getElementById('feeStatusFilter').value.toLowerCase().trim();
        const rows = document.querySelectorAll('.enrollment-row');

        rows.forEach(row => {
            const name = row.getAttribute('data-name') || '';
            const email = row.getAttribute('data-email') || '';
            const course = row.getAttribute('data-course') || '';
            const status = row.getAttribute('data-status') || '';
            const feeStatus = row.getAttribute('data-feestatus') || '';

            const matchesQuery = name.includes(query) || email.includes(query) || course.includes(query);
            const matchesStatus = !statusFilter || status === statusFilter;
            const matchesFee = !feeFilter || feeStatus === feeFilter;

            if (matchesQuery && matchesStatus && matchesFee) {
                row.style.display = 'flex';
            } else {
                row.style.display = 'none';
            }
        });
    }

    if (typeof window.verifyEnrollmentPayment !== 'function') {
        window.verifyEnrollmentPayment = async function(enrollmentId, btn) {
            if (!confirm('Verify manual payment for this student and unlock all course modules?')) return;
            const originalHtml = btn.innerHTML;
            btn.disabled = true;
            btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Activating...';
            try {
                const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
                const verifyUrl = '{{ admin_url("student/enrollment/verify-payment") }}/' + enrollmentId;
                const res = await fetch(verifyUrl, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': token,
                        'Accept': 'application/json'
                    }
                });
                const data = await res.json();
                if (data.success) {
                    if (typeof showToast === 'function') {
                        showToast('success', 'Modules Unlocked!', data.message);
                    } else {
                        alert(data.message);
                    }
                    setTimeout(() => window.location.reload(), 900);
                } else {
                    if (typeof showToast === 'function') {
                        showToast('error', 'Verification Failed', data.message || 'Could not verify payment');
                    } else {
                        alert(data.message || 'Could not verify payment');
                    }
                    btn.disabled = false;
                    btn.innerHTML = originalHtml;
                }
            } catch (e) {
                if (typeof showToast === 'function') {
                    showToast('error', 'Network Error', e.message);
                } else {
                    alert('Error: ' + e.message);
                }
                btn.disabled = false;
                btn.innerHTML = originalHtml;
            }
        };
    }
</script>
