{{-- ============================================================
     FEEDBACK MODALS COMPONENT (included in modals.blade.php)
     ============================================================ --}}

{{-- FEEDBACK DETAIL MODAL --}}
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
    function openFeedbackDetail(data) {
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