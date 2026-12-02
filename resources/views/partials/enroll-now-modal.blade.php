<div class="enroll-modal-overlay" id="enrollModalOverlay" aria-hidden="true" style="display:none;">
    <div class="enroll-modal-card" role="dialog" aria-modal="true" aria-labelledby="enrollModalTitle">
        <button type="button" class="enroll-modal-close" id="enrollModalClose" aria-label="Close Enrollment Modal">✕</button>

        <div class="enroll-modal-header">
            <div class="enroll-badge-pill">
                <i class="fa-solid fa-bolt"></i>
                <span>Direct Syllabus Enrollment</span>
            </div>
            <h2 id="enrollModalTitle">Enroll in Course</h2>
            <p>Submit your details to activate your syllabus track. Confirmation and batch schedule will be sent directly to your email.</p>
        </div>

        {{-- Selected Course Banner --}}
        <div class="enroll-course-banner" id="enrollCourseBanner">
            <div class="enroll-banner-icon">
                <i class="fa-solid fa-graduation-cap"></i>
            </div>
            <div class="enroll-banner-info">
                <span class="enroll-banner-eyebrow">Selected Course Curriculum</span>
                <h4 id="enrollBannerCourseName">Full Stack Web Development with AI (MERN Stack)</h4>
            </div>
        </div>

        {{-- Enrollment Form --}}
        <form class="enroll-inquiry-form" id="enrollInquiryForm" action="{{ route('api.lms.enroll-inquiry') }}" method="POST">
            @csrf
            <input type="hidden" name="course" id="enrollFormCourse" value="Full Stack Web Development with AI (MERN Stack)">
            <input type="hidden" name="course_slug" id="enrollFormCourseSlug" value="full-stack-dev-with-ai">

            <div class="enroll-form-grid">
                <div class="enroll-input-field">
                    <label for="enrollName">Full Name *</label>
                    <div class="enroll-input-wrap">
                        <i class="fa-solid fa-user"></i>
                        <input type="text" id="enrollName" name="name" required placeholder="e.g. Sahil Sharma" value="{{ auth()->check() ? auth()->user()->name : '' }}">
                    </div>
                </div>

                <div class="enroll-input-field">
                    <label for="enrollEmail">Email Address (Details sent here) *</label>
                    <div class="enroll-input-wrap">
                        <i class="fa-solid fa-envelope"></i>
                        <input type="email" id="enrollEmail" name="email" required placeholder="name@example.com" value="{{ auth()->check() ? auth()->user()->email : '' }}">
                    </div>
                </div>
            </div>

            <div class="enroll-form-grid">
                <div class="enroll-input-field">
                    <label for="enrollPhone">Phone / WhatsApp Number *</label>
                    <div class="enroll-input-wrap">
                        <i class="fa-solid fa-phone"></i>
                        <input type="tel" id="enrollPhone" name="phone" required placeholder="e.g. +91 98765 43210" value="{{ auth()->check() ? (auth()->user()->phone ?? '') : '' }}">
                    </div>
                </div>

                <div class="enroll-input-field">
                    <label for="enrollTrack">Program Duration Track *</label>
                    <div class="enroll-input-wrap">
                        <i class="fa-solid fa-clock"></i>
                        <select id="enrollTrack" name="track">
                            <option value="28-Day Fast Track" selected>28-Day Fast Track (Starts ₹2,500)</option>
                            <option value="45-Day Applied Track">45-Day Applied Project Track (Starts ₹4,500)</option>
                            <option value="3-Month Pro Track">3-Month Professional Track (Starts ₹10,500)</option>
                            <option value="6-Month Placement Track">6-Month Career Placement Diploma (Starts ₹16,500)</option>
                        </select>
                    </div>
                </div>
            </div>

            <div class="enroll-input-field" style="margin-bottom:16px;">
                <label for="enrollMessage">Career Goals or Questions (Optional)</label>
                <textarea id="enrollMessage" name="message" rows="2" placeholder="Tell us about your learning goals or when you'd like to begin..."></textarea>
            </div>

            <div class="enroll-form-feedback" id="enrollFormFeedback" style="display:none;"></div>

            <button type="submit" class="enroll-submit-btn" id="enrollSubmitBtn">
                <i class="fa-solid fa-paper-plane"></i>
                <span>Complete Enrollment &amp; Send Details</span>
            </button>
        </form>

        <div class="enroll-modal-footer">
            <span><i class="fa-solid fa-shield-halved"></i> 100% Free Consultation · Tamper-proof Certificate · Confidential</span>
        </div>
    </div>
</div>

<style>
/* ── Enroll Now Modal Styles ── */
.enroll-modal-overlay {
    position: fixed;
    inset: 0;
    z-index: 100000;
    background: rgba(9, 14, 26, 0.75);
    backdrop-filter: blur(8px);
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 20px 16px;
    animation: enrollFadeIn 0.22s ease-out;
}

@keyframes enrollFadeIn {
    from { opacity: 0; }
    to { opacity: 1; }
}

.enroll-modal-card {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 20px;
    width: 100%;
    max-width: 560px;
    max-height: 92vh;
    overflow-y: auto;
    padding: 28px clamp(20px, 4vw, 32px);
    box-shadow: 0 24px 64px -12px rgba(15, 23, 42, 0.35);
    position: relative;
    animation: enrollSlideUp 0.25s cubic-bezier(0.16, 1, 0.3, 1);
    font-family: 'Poppins', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif !important;
}

@keyframes enrollSlideUp {
    from { opacity: 0; transform: translateY(22px) scale(0.97); }
    to { opacity: 1; transform: translateY(0) scale(1); }
}

.enroll-modal-close {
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
    display: grid;
    place-items: center;
    cursor: pointer;
    transition: all 0.18s ease;
}
.enroll-modal-close:hover {
    background: #fee2e2;
    color: #dc2626;
    border-color: #fca5a5;
}

.enroll-modal-header {
    margin-bottom: 18px;
}
.enroll-badge-pill {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 4px 12px;
    border-radius: 6px !important;
    background: #fff0eb;
    color: #ff5532;
    font-size: 11.5px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.04em;
    margin-bottom: 8px;
    border: 1px solid #ffd8cc;
}
.enroll-modal-header h2 {
    font-size: 22px;
    font-weight: 750;
    color: #0f172a;
    margin: 0 0 6px;
    letter-spacing: -0.02em;
}
.enroll-modal-header p {
    font-size: 13px;
    color: #64748b;
    margin: 0;
    line-height: 1.5;
}

/* Selected Course Banner */
.enroll-course-banner {
    display: flex;
    align-items: center;
    gap: 12px;
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    border-left: 4px solid #ff5532;
    border-radius: 10px;
    padding: 12px 14px;
    margin-bottom: 18px;
}
.enroll-banner-icon {
    width: 36px;
    height: 36px;
    border-radius: 8px;
    background: #fff0eb;
    color: #ff5532;
    display: grid;
    place-items: center;
    font-size: 16px;
    flex-shrink: 0;
}
.enroll-banner-eyebrow {
    font-size: 10.5px;
    font-weight: 700;
    color: #94a3b8;
    text-transform: uppercase;
    display: block;
    margin-bottom: 2px;
}
#enrollBannerCourseName {
    font-size: 13.5px;
    font-weight: 700;
    color: #0f172a;
    margin: 0;
    line-height: 1.35;
}

/* Form Styles */
.enroll-form-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 12px;
    margin-bottom: 12px;
}
.enroll-input-field {
    display: flex;
    flex-direction: column;
    gap: 5px;
}
.enroll-input-field label {
    font-size: 12px;
    font-weight: 650;
    color: #334155;
}
.enroll-input-wrap {
    position: relative;
    display: flex;
    align-items: center;
}
.enroll-input-wrap i {
    position: absolute;
    left: 12px;
    font-size: 13px;
    color: #94a3b8;
    pointer-events: none;
}
.enroll-input-field input,
.enroll-input-field select,
.enroll-input-field textarea {
    width: 100%;
    padding: 9px 12px 9px 34px;
    border: 1.5px solid #cbd5e1;
    border-radius: 6px !important;
    font-size: 13px;
    font-family: inherit;
    color: #0f172a;
    background: #ffffff;
    transition: all 0.18s ease;
    box-sizing: border-box;
}
.enroll-input-field select {
    padding-left: 34px;
    cursor: pointer;
}
.enroll-input-field textarea {
    padding: 10px 12px;
    resize: vertical;
    min-height: 54px;
}
.enroll-input-field input:focus,
.enroll-input-field select:focus,
.enroll-input-field textarea:focus {
    outline: none;
    border-color: #ff5532;
    box-shadow: 0 0 0 3px rgba(255, 85, 50, 0.12);
}

.enroll-submit-btn {
    width: 100%;
    padding: 12px 18px;
    border: none;
    border-radius: 6px !important;
    background: #ff5532;
    color: #ffffff;
    font-size: 13.5px;
    font-weight: 700;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    transition: all 0.2s ease;
    box-shadow: 0 4px 14px rgba(255, 85, 50, 0.3);
}
.enroll-submit-btn:hover {
    background: #e04423;
    transform: translateY(-1px);
    box-shadow: 0 6px 18px rgba(255, 85, 50, 0.38);
}
.enroll-submit-btn:disabled {
    opacity: 0.7;
    cursor: not-allowed;
    transform: none;
}

.enroll-form-feedback {
    padding: 12px 14px;
    border-radius: 6px;
    font-size: 12.5px;
    margin-bottom: 12px;
    line-height: 1.5;
}
.enroll-form-feedback.success {
    background: #ecfdf5;
    border: 1px solid #a7f3d0;
    color: #065f46;
}
.enroll-form-feedback.error {
    background: #fef2f2;
    border: 1px solid #fecaca;
    color: #991b1b;
}

.enroll-modal-footer {
    margin-top: 14px;
    text-align: center;
    font-size: 11.5px;
    color: #94a3b8;
}

@media (max-width: 580px) {
    .enroll-form-grid {
        grid-template-columns: 1fr;
        gap: 10px;
    }
    .enroll-modal-card {
        padding: 22px 16px;
    }
}
</style>

<script>
(function() {
    const overlay = document.getElementById('enrollModalOverlay');
    const closeBtn = document.getElementById('enrollModalClose');
    const form = document.getElementById('enrollInquiryForm');
    const courseBannerText = document.getElementById('enrollBannerCourseName');
    const courseHiddenInput = document.getElementById('enrollFormCourse');
    const slugHiddenInput = document.getElementById('enrollFormCourseSlug');
    const trackSelect = document.getElementById('enrollTrack');
    const feedbackEl = document.getElementById('enrollFormFeedback');
    const submitBtn = document.getElementById('enrollSubmitBtn');

    window.openEnrollModal = function(courseTitle, courseSlug, trackSlug) {
        if (!overlay) return;
        const title = courseTitle || 'Full Stack Web Development with AI (MERN Stack)';
        const slug = courseSlug || 'full-stack-dev-with-ai';

        if (courseBannerText) courseBannerText.textContent = title;
        if (courseHiddenInput) courseHiddenInput.value = title;
        if (slugHiddenInput) slugHiddenInput.value = slug;

        if (trackSelect && trackSlug) {
            const cleanTrack = trackSlug.toLowerCase();
            if (cleanTrack.includes('45')) trackSelect.value = '45-Day Applied Track';
            else if (cleanTrack.includes('3-month') || cleanTrack.includes('90')) trackSelect.value = '3-Month Pro Track';
            else if (cleanTrack.includes('6-month') || cleanTrack.includes('180') || cleanTrack.includes('placement')) trackSelect.value = '6-Month Placement Track';
            else trackSelect.value = '28-Day Fast Track';
        }

        if (feedbackEl) {
            feedbackEl.style.display = 'none';
            feedbackEl.innerHTML = '';
        }
        overlay.style.display = 'flex';
        overlay.setAttribute('aria-hidden', 'false');
        document.body.style.overflow = 'hidden';

        const nameInput = document.getElementById('enrollName');
        if (nameInput) setTimeout(() => nameInput.focus(), 100);
    };

    window.closeEnrollModal = function() {
        if (!overlay) return;
        overlay.style.display = 'none';
        overlay.setAttribute('aria-hidden', 'true');
        document.body.style.overflow = '';
    };

    if (closeBtn) closeBtn.addEventListener('click', window.closeEnrollModal);

    if (overlay) {
        overlay.addEventListener('click', function(e) {
            if (e.target === overlay) window.closeEnrollModal();
        });
    }

    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape' && overlay && overlay.style.display !== 'none') {
            window.closeEnrollModal();
        }
    });

    // Delegate click on any button with data-enroll-trigger
    document.addEventListener('click', function(e) {
        const trigger = e.target.closest('[data-enroll-trigger]');
        if (trigger) {
            e.preventDefault();
            const courseTitle = trigger.getAttribute('data-course') || '';
            const courseSlug = trigger.getAttribute('data-slug') || '';
            const trackSlug = trigger.getAttribute('data-track') || '';
            window.openEnrollModal(courseTitle, courseSlug, trackSlug);
        }
    });

    // Handle AJAX Form Submission
    if (form) {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            if (submitBtn) {
                submitBtn.disabled = true;
                submitBtn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Processing & Sending Email...';
            }
            if (feedbackEl) feedbackEl.style.display = 'none';

            const formData = new FormData(form);
            fetch(form.action, {
                method: 'POST',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || formData.get('_token') || ''
                },
                body: formData
            })
            .then(res => res.json())
            .then(data => {
                if (submitBtn) {
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = '<i class="fa-solid fa-paper-plane"></i> Complete Enrollment &amp; Send Details';
                }
                if (data.success) {
                    if (feedbackEl) {
                        feedbackEl.className = 'enroll-form-feedback success';
                        feedbackEl.innerHTML = `
                            <strong>✓ Enrollment Received & Email Sent!</strong><br>
                            ${data.message || 'Details have been dispatched to your email.'}<br>
                            <div style="margin-top:10px; display:flex; gap:8px; flex-wrap:wrap;">
                                <a href="${data.whatsapp_url}" target="_blank" rel="noopener noreferrer" style="display:inline-flex; align-items:center; gap:6px; background:#25D366; color:#ffffff; font-weight:700; padding:6px 12px; border-radius:6px; text-decoration:none; font-size:12px;">
                                    <i class="fa-brands fa-whatsapp"></i> Chat on WhatsApp Now
                                </a>
                                <a href="${data.redirect_url || '/lms/dashboard'}" style="display:inline-flex; align-items:center; gap:6px; background:#ff5532; color:#ffffff; font-weight:700; padding:6px 12px; border-radius:6px; text-decoration:none; font-size:12px;">
                                    Go to Dashboard →
                                </a>
                            </div>
                        `;
                        feedbackEl.style.display = 'block';
                    }
                    form.reset();
                } else {
                    if (feedbackEl) {
                        feedbackEl.className = 'enroll-form-feedback error';
                        feedbackEl.textContent = data.message || 'Please check your inputs and try again.';
                        feedbackEl.style.display = 'block';
                    }
                }
            })
            .catch(err => {
                if (submitBtn) {
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = '<i class="fa-solid fa-paper-plane"></i> Complete Enrollment &amp; Send Details';
                }
                if (feedbackEl) {
                    feedbackEl.className = 'enroll-form-feedback error';
                    feedbackEl.textContent = 'Network or server error. Please call +91 9816732055 directly or reach out on WhatsApp.';
                    feedbackEl.style.display = 'block';
                }
            });
        });
    }
})();
</script>
