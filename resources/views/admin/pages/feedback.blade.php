{{-- ============================================================
     FEEDBACK PAGE
     ============================================================ --}}
<div class="panel">
    <div class="panel-header">
        <h2><i class="fa-solid fa-comment-dots" style="color: var(--primary-color);"></i> Feedback Submissions</h2>
        <div style="display: flex; gap: 10px;">
            <a href="{{ url('/feedback') }}" target="_blank" class="btn-action-top"><i class="fa-solid fa-arrow-up-right-from-square"></i> View Public Form</a>
            <a href="{{ url('/admin/feedback?export=csv') }}" class="btn-action-top" style="background: #ecfdf5; border-color: #bbf7d0; color: #065f46;"><i class="fa-solid fa-file-csv"></i> Export CSV</a>
        </div>
    </div>
    
    <div class="stats-grid" style="margin-bottom: 24px;">
        <div class="stat-card">
            <div class="stat-icon stat-orange"><i class="fa-solid fa-comment-dots"></i></div>
            <div class="stat-details">
                <h3>{{ $totalFeedbacks }}</h3>
                <p>Total Submissions</p>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon stat-green"><i class="fa-solid fa-face-smile"></i></div>
            <div class="stat-details">
                <h3>{{ $satisfiedCount }}</h3>
                <p>Satisfied Responses</p>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon stat-red"><i class="fa-solid fa-face-frown"></i></div>
            <div class="stat-details">
                <h3>{{ $dissatisfiedCount }}</h3>
                <p>Dissatisfied Responses</p>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon stat-indigo"><i class="fa-solid fa-filter"></i></div>
            <div class="stat-details">
                <h3>{{ $fbCourseList->count() }}</h3>
                <p>Unique Courses</p>
            </div>
        </div>
    </div>
    
    {{-- Filter Bar --}}
    <form method="GET" action="{{ url('/admin/feedback') }}" id="feedbackFilterForm">
        <div style="background: #f8fafc; border: 1px solid var(--border-color); border-radius: 16px; padding: 20px; margin-bottom: 24px; display: flex; flex-wrap: wrap; gap: 16px; align-items: flex-end;">
            <div style="flex: 1; min-width: 200px;">
                <label style="font-size: 0.8rem; font-weight: 600; color: var(--text-muted); margin-bottom: 6px; display: block;">Search</label>
                <input type="text" name="search" class="form-control" value="{{ request('search') }}" placeholder="Name, course, contact, email...">
            </div>
            <div style="min-width: 160px;">
                <label style="font-size: 0.8rem; font-weight: 600; color: var(--text-muted); margin-bottom: 6px; display: block;">Assessment</label>
                <select name="assessment" class="form-control">
                    <option value="">All Ratings</option>
                    @foreach(['Very Satisfied','Satisfied','Neutral','Dissatisfied','Very Dissatisfied','Excellent','Good','Average','Poor'] as $r)
                        <option value="{{ $r }}" {{ request('assessment') === $r ? 'selected' : '' }}>{{ $r }}</option>
                    @endforeach
                </select>
            </div>
            <div style="min-width: 140px;">
                <label style="font-size: 0.8rem; font-weight: 600; color: var(--text-muted); margin-bottom: 6px; display: block;">Course</label>
                <select name="course" class="form-control">
                    <option value="">All Courses</option>
                    @foreach($fbCourseList as $course)
                        <option value="{{ $course }}" {{ request('course') === $course ? 'selected' : '' }}>{{ $course }}</option>
                    @endforeach
                </select>
            </div>
            <div style="min-width: 140px;">
                <label style="font-size: 0.8rem; font-weight: 600; color: var(--text-muted); margin-bottom: 6px; display: block;">Status</label>
                <select name="status" class="form-control">
                    <option value="">All Status</option>
                    <option value="published" {{ request('status') === 'published' ? 'selected' : '' }}>Published</option>
                    <option value="draft" {{ request('status') === 'draft' ? 'selected' : '' }}>Draft</option>
                    <option value="archived" {{ request('status') === 'archived' ? 'selected' : '' }}>Archived</option>
                </select>
            </div>
            <div style="min-width: 140px;">
                <label style="font-size: 0.8rem; font-weight: 600; color: var(--text-muted); margin-bottom: 6px; display: block;">Date From</label>
                <input type="date" name="date_from" class="form-control" value="{{ request('date_from') }}">
            </div>
            <div style="min-width: 140px;">
                <label style="font-size: 0.8rem; font-weight: 600; color: var(--text-muted); margin-bottom: 6px; display: block;">Date To</label>
                <input type="date" name="date_to" class="form-control" value="{{ request('date_to') }}">
            </div>
            <div style="display: flex; gap: 8px;">
                <button type="submit" class="btn-publish" style="padding: 12px 20px;"><i class="fa-solid fa-filter"></i> Filter</button>
                @if(request()->hasAny(['search','assessment','course','status','date_from','date_to']))
                    <a href="{{ url('/admin/feedback') }}" class="btn-action-top" style="padding: 10px 18px;"><i class="fa-solid fa-xmark"></i> Clear</a>
                @endif
            </div>
        </div>
    </form>
    
    {{-- Feedback Table --}}
    <div class="blogs-table-card">
        <div class="crud-toolbar" style="padding: 16px 20px;">
            <h3 style="font-family: 'Outfit', sans-serif; font-size: 1.1rem; font-weight: 700; display: flex; align-items: center; gap: 10px;">
                <i class="fa-solid fa-table-list" style="color: var(--primary-color);"></i>
                Feedback Records
                <span class="badge-total">{{ $feedbacks ? $feedbacks->total() : 0 }} records</span>
            </h3>
            <span style="font-size: 0.85rem; color: var(--text-muted);">Page {{ $feedbacks ? $feedbacks->currentPage() : 1 }} of {{ $feedbacks ? $feedbacks->lastPage() : 1 }}</span>
        </div>
        
        <div style="overflow-x: auto;">
            <table style="width: 100%; border-collapse: collapse;">
                <thead>
                    <tr style="background: #f8fafc;">
                        <th style="padding: 12px 16px; font-size: 0.75rem; font-weight: 700; color: var(--text-muted); text-transform: uppercase; letter-spacing: 0.05em; text-align: left; white-space: nowrap;">#</th>
                        <th style="padding: 12px 16px; font-size: 0.75rem; font-weight: 700; color: var(--text-muted); text-transform: uppercase; letter-spacing: 0.05em; text-align: left; white-space: nowrap;">Student</th>
                        <th style="padding: 12px 16px; font-size: 0.75rem; font-weight: 700; color: var(--text-muted); text-transform: uppercase; letter-spacing: 0.05em; text-align: left; white-space: nowrap;">Contact</th>
                        <th style="padding: 12px 16px; font-size: 0.75rem; font-weight: 700; color: var(--text-muted); text-transform: uppercase; letter-spacing: 0.05em; text-align: left; white-space: nowrap;">Course / Sem.</th>
                        <th style="padding: 12px 16px; font-size: 0.75rem; font-weight: 700; color: var(--text-muted); text-transform: uppercase; letter-spacing: 0.05em; text-align: left; white-space: nowrap;">Overall Rating</th>
                        <th style="padding: 12px 16px; font-size: 0.75rem; font-weight: 700; color: var(--text-muted); text-transform: uppercase; letter-spacing: 0.05em; text-align: left; white-space: nowrap;">Heard About</th>
                        <th style="padding: 12px 16px; font-size: 0.75rem; font-weight: 700; color: var(--text-muted); text-transform: uppercase; letter-spacing: 0.05em; text-align: left; white-space: nowrap;">Interested Courses</th>
                        <th style="padding: 12px 16px; font-size: 0.75rem; font-weight: 700; color: var(--text-muted); text-transform: uppercase; letter-spacing: 0.05em; text-align: left; white-space: nowrap;">Submitted</th>
                        <th style="padding: 12px 16px; font-size: 0.75rem; font-weight: 700; color: var(--text-muted); text-transform: uppercase; letter-spacing: 0.05em; text-align: left; white-space: nowrap;">Actions</th>
                    </tr>
                </thead>
<tbody>
                    @forelse($feedbacks as $fb)
                        <tr style="border-bottom: 1px solid #f1f5f9; transition: background 0.15s;">
                            <td style="padding: 14px 16px; font-weight: 700; color: var(--text-muted); font-size: 0.8rem;">{{ $fb->id }}</td>
                            <td style="padding: 14px 16px;">
                                <div style="font-weight: 700; font-size: 0.9rem;">{{ $fb->student_name }}</div>
                                <div style="font-size: 0.76rem; color: var(--text-muted);"><i class="fa-regular fa-envelope" style="font-size: 0.7rem;"></i> {{ $fb->email ?? '—' }}</div>
                            </td>
                            <td style="padding: 14px 16px;">{{ $fb->contact_number }}</td>
                            <td style="padding: 14px 16px;">
                                <div style="font-weight: 600; font-size: 0.88rem;">{{ $fb->course }}</div>
                                <div style="font-size: 0.76rem; color: var(--text-muted);">{{ $fb->semester }}</div>
                            </td>
                            <td style="padding: 14px 16px;">
                                <span class="rating-badge {{ $fb->rating_class ?? 'rb-n' }}" style="display: inline-flex; align-items: center; gap: 5px; padding: 4px 12px; border-radius: 20px; font-size: 0.75rem; font-weight: 700; white-space: nowrap;">
                                    <i class="fa-solid {{ $fb->rating_icon ?? 'fa-circle-dot' }}"></i> {{ $fb->overall_assessment }}
                                </span>
                            </td>
                            <td style="padding: 14px 16px; font-size: 0.85rem;">{{ $fb->heard_about }}</td>
                            <td style="padding: 14px 16px;">
                                @if($fb->has_interested_courses)
                                    @php $coursesArray = is_array($fb->interested_courses_array) ? $fb->interested_courses_array : $fb->interested_courses_array->toArray(); @endphp
                                    <div style="display: flex; flex-wrap: wrap; gap: 4px; max-width: 220px;">
                                        @foreach(array_slice($coursesArray, 0, 3) as $c)
                                            <span style="background: rgba(255,85,50,.08); color: var(--primary-color); border: 1px solid rgba(255,85,50,.15); padding: 2px 8px; border-radius: 10px; font-size: 0.7rem; font-weight: 600; white-space: nowrap;">{{ $c }}</span>
                                        @endforeach
                                        @if(count($coursesArray) > 3)
                                            <span style="background: #f1f5f9; color: var(--text-muted); padding: 2px 8px; border-radius: 10px; font-size: 0.7rem; font-weight: 600; white-space: nowrap;">+{{ count($courses) - 3 }}</span>
                                        @endif
                                    </div>
                                @else
                                    <span style="color: var(--text-muted); font-size: 0.8rem;">—</span>
                                @endif
                            </td>
                            <td style="padding: 14px 16px; font-size: 0.8rem; color: var(--text-muted); white-space: nowrap;">
                                @if($fb->created_at)
                                    {{ $fb->created_at->format('d M Y') }}<br>
                                    <span style="font-size: 0.72rem;">{{ $fb->created_at->format('h:i A') }}</span>
                                @else
                                    —
                                @endif
                            </td>
                            <td style="padding: 14px 16px;">
                                <div style="display: flex; gap: 6px; flex-wrap: nowrap;">
                                    <button type="button" class="tb-btn" style="background: #eff6ff; color: #2563eb; border-color: #bfdbfe;" data-feedback='{{ $feedbackJsonData[$fb->id] ?? "" }}' onclick="openFeedbackDetail({{ $fb->id }}, JSON.parse(this.dataset.feedback))">
                                        <i class="fa-solid fa-eye"></i> View
                                    </button>
                                    <form method="POST" action="{{ url('/admin/feedback/delete/' . $fb->id) }}" onsubmit="return confirm('Delete this feedback record permanently?');" style="display:inline;">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="tb-btn" style="background: #fef2f2; color: #dc2626; border-color: #fecaca;">
                                            <i class="fa-solid fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" style="padding: 48px 20px; text-align: center; color: var(--text-muted);">
                                <i class="fa-solid fa-inbox fa-2x" style="display: block; margin-bottom: 12px;"></i>
                                No feedback records found.
                                @if(request()->hasAny(['search','assessment','course','status','date_from','date_to']))
                                    <br><a href="{{ url('/admin/feedback') }}" style="color: var(--primary-color); font-weight: 600;">Clear filters</a>
                                @endif
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        {{-- Pagination --}}
        @if($feedbacks && $feedbacks->hasPages())
        <div style="padding: 16px 24px; border-top: 1px solid var(--border-color); display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 12px;">
            <span style="font-size: 0.85rem; color: var(--text-muted);">
                Showing {{ $feedbacks->firstItem() }}–{{ $feedbacks->lastItem() }} of {{ $feedbacks->total() }}
            </span>
            <div style="display: flex; gap: 4px;">
                {{ $feedbacks->links('vendor.pagination.simple') }}
            </div>
        </div>
        @endif
    </div>
</div>

{{-- Feedback Detail Modal --}}
<div class="admin-modal-overlay" id="feedbackDetailModal">
    <div class="admin-modal-box admin-modal-box-wide">
        <div class="modal-head">
            <h3><i class="fa-solid fa-comment-dots" style="color: var(--primary-color);"></i> Feedback Detail</h3>
            <button class="modal-close" onclick="closeFeedbackDetailModal()"><i class="fa-solid fa-xmark"></i></button>
        </div>
        <div class="modal-body" id="feedbackDetailContent">
            <!-- Filled by JS -->
        </div>
    </div>
</div>

<script>
    function openFeedbackDetail(id, data) {
        const fields = [
            { label: 'Student Name', key: 'student_name' },
            { label: 'Contact Number', key: 'contact_number' },
            { label: 'Email Address', key: 'email' },
            { label: 'Course', key: 'course' },
            { label: 'Semester', key: 'semester' },
            { label: 'Submitted At', key: 'submitted_at' },
            { label: 'Heard About', key: 'heard_about' },
            { label: 'Overall Assessment', key: 'overall_assessment' },
            { label: 'Seminar Length', key: 'seminar_length' },
            { label: 'Recommend', key: 'recommend' },
            { label: 'Team Experience', key: 'team_experience' },
            { label: 'Session Interest', key: 'session_interest' },
        ];
        
        let html = '<div class="detail-grid" style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">';
        fields.forEach(f => {
            html += `<div class="detail-item"><label style="font-size:0.76rem; font-weight:700; color:var(--text-muted); text-transform:uppercase; letter-spacing:0.05em; display:block; margin-bottom:4px;">${f.label}</label><p style="font-size:0.93rem; color:var(--text-main); font-weight:500;">${data[f.key] || '—'}</p></div>`;
        });
        
        // Interested courses
        html += '<hr class="detail-divider" style="grid-column:1/-1; border:none; border-top:1px solid var(--border-color); margin:4px 0;">';
        html += '<div class="detail-item" style="grid-column:1/-1"><label style="font-size:0.76rem; font-weight:700; color:var(--text-muted); text-transform:uppercase; letter-spacing:0.05em; display:block; margin-bottom:4px;">Interested Courses</label>';
        if (data.interested_courses && data.interested_courses.length) {
            html += '<div style="display:flex;flex-wrap:wrap;gap:6px;margin-top:4px;">';
            data.interested_courses.forEach(c => {
                html += `<span style="background:rgba(255,85,50,.08);color:#ff5532;border:1px solid rgba(255,85,50,.2);padding:4px 12px;border-radius:20px;font-size:.8rem;font-weight:600;">${c}</span>`;
            });
            html += '</div></div>';
        } else {
            html += '<p>—</p></div>';
        }
        
        // Suggestions
        html += '<div class="detail-item" style="grid-column:1/-1"><label style="font-size:0.76rem; font-weight:700; color:var(--text-muted); text-transform:uppercase; letter-spacing:0.05em; display:block; margin-bottom:4px;">Suggestions</label>';
        html += `<div style="background:var(--bg); border:1px solid var(--border-color); border-radius:10px; padding:14px; font-size:.88rem; line-height:1.7; color:var(--text-main); margin-top:4px;">${data.suggestions || '<em style="color:#94a3b8;">No suggestions provided</em>'}</div></div>`;
        
        html += '</div>';
        
        document.getElementById('feedbackDetailContent').innerHTML = html;
        document.getElementById('feedbackDetailModal').style.display = 'flex';
        document.body.style.overflow = 'hidden';
    }
    
    function closeFeedbackDetailModal() {
        document.getElementById('feedbackDetailModal').style.display = 'none';
        document.body.style.overflow = '';
    }
    
    // Close on overlay click
    document.getElementById('feedbackDetailModal')?.addEventListener('click', function(e) {
        if (e.target === this) closeFeedbackDetailModal();
    });
</script>