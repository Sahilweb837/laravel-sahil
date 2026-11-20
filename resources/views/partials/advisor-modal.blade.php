<div class="advisor-modal-overlay" id="advisorModalOverlay" aria-hidden="true" style="display:none;">
    <div class="advisor-modal-card" role="dialog" aria-modal="true" aria-labelledby="advisorModalTitle">
        <button type="button" class="advisor-modal-close" id="advisorModalClose" aria-label="Close Advisor Modal">✕</button>

        <div class="advisor-modal-header">
            <div class="advisor-badge-pill">
                <i class="fa-solid fa-headset"></i>
                <span>Academic Career Consultation</span>
            </div>
            <h2 id="advisorModalTitle">Talk to an Academic Advisor</h2>
            <p>Get personalized guidance on choosing the right track (28 Days, 45 Days, 3-4 Months, or Placement Guarantee), batch timings, and fee plans.</p>
        </div>

        {{-- Direct Contact Fast Row --}}
        <div class="advisor-quick-row">
            <a href="tel:+919816732055" class="advisor-quick-btn phone">
                <i class="fa-solid fa-phone-volume"></i>
                <div>
                    <span class="btn-sub">Call Directly</span>
                    <strong>+91 9816732055</strong>
                </div>
            </a>
            <a href="https://wa.me/917590832055?text={{ urlencode('Hi Netcoder Advisor, I need guidance regarding courses and 28-day / 3-month program options.') }}" id="advisorWaDirectLink" target="_blank" rel="noopener noreferrer" class="advisor-quick-btn whatsapp">
                <i class="fa-brands fa-whatsapp"></i>
                <div>
                    <span class="btn-sub">Instant Chat</span>
                    <strong>WhatsApp Advisor</strong>
                </div>
            </a>
        </div>

        <div class="advisor-divider-line">
            <span>OR REQUEST AN INSTANT CALLBACK</span>
        </div>

        {{-- Callback Request Form --}}
        <form class="advisor-inquiry-form" id="advisorCallbackForm" action="{{ route('api.advisor.inquiry') }}" method="POST">
            @csrf
            <input type="hidden" name="course" id="advisorFormCourse" value="{{ isset($course) ? $course->title : 'Full Stack Web Development' }}">

            <div class="advisor-form-grid">
                <div class="advisor-input-field">
                    <label for="advName">Full Name *</label>
                    <input type="text" id="advName" name="name" required placeholder="e.g. Sahil Sharma" value="{{ auth()->check() ? auth()->user()->name : '' }}">
                </div>

                <div class="advisor-input-field">
                    <label for="advPhone">Phone / WhatsApp Number *</label>
                    <input type="tel" id="advPhone" name="phone" required placeholder="e.g. +91 98765 43210" value="{{ auth()->check() ? (auth()->user()->phone ?? '') : '' }}">
                </div>
            </div>

            <div class="advisor-form-grid">
                <div class="advisor-input-field">
                    <label for="advTrack">Preferred Program Track</label>
                    <select id="advTrack" name="track">
                        <option value="28-day" selected>28-Day Fast-Track Bootcamp (Starts ₹2,500)</option>
                        <option value="45-day">45-Day Applied Project Track (Starts ₹4,500)</option>
                        <option value="3-month">3-Month Professional Track (Starts ₹10,500)</option>
                        <option value="6-month">6-Month Career Placement Diploma (Starts ₹16,500)</option>
                    </select>
                </div>

                <div class="advisor-input-field">
                    <label for="advTiming">Preferred Call Time</label>
                    <select id="advTiming" name="timing">
                        <option value="Immediately (Within 15 mins)">Immediately (Within 15 mins)</option>
                        <option value="Morning (10:00 AM - 1:00 PM)">Morning (10:00 AM - 1:00 PM)</option>
                        <option value="Afternoon (1:00 PM - 5:00 PM)">Afternoon (1:00 PM - 5:00 PM)</option>
                        <option value="Evening (5:00 PM - 8:00 PM)">Evening (5:00 PM - 8:00 PM)</option>
                    </select>
                </div>
            </div>

            <div class="advisor-input-field" style="margin-bottom:14px;">
                <label for="advMessage">Any questions or career goals? (Optional)</label>
                <textarea id="advMessage" name="message" rows="2" placeholder="e.g. I want to build projects and transition to a developer role within 28-90 days..."></textarea>
            </div>

            <div class="advisor-form-feedback" id="advisorFormFeedback" style="display:none;"></div>

            <button type="submit" class="advisor-submit-btn" id="advisorSubmitBtn">
                <i class="fa-solid fa-paper-plane"></i>
                <span>Request Free Callback Now</span>
            </button>
        </form>

        <div class="advisor-modal-footer">
            <span><i class="fa-solid fa-shield-halved"></i> 100% Free Consultation · No Obligations · Confidential</span>
        </div>
    </div>
</div>

<style>
/* Advisor Modal Styles */
.advisor-modal-overlay {
    position: fixed;
    inset: 0;
    z-index: 99999;
    background: rgba(9, 14, 26, 0.72);
    backdrop-filter: blur(8px);
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 20px 16px;
    animation: advFadeIn 0.2s ease-out;
}

@keyframes advFadeIn {
    from { opacity: 0; }
    to { opacity: 1; }
}

.advisor-modal-card {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 22px;
    width: 100%;
    max-width: 580px;
    max-height: 92vh;
    overflow-y: auto;
    padding: 28px clamp(20px, 4vw, 32px);
    box-shadow: 0 24px 64px -12px rgba(15, 23, 42, 0.35);
    position: relative;
    animation: advSlideUp 0.25s cubic-bezier(0.16, 1, 0.3, 1);
}

@keyframes advSlideUp {
    from { opacity: 0; transform: translateY(20px) scale(0.97); }
    to { opacity: 1; transform: translateY(0) scale(1); }
}

.advisor-modal-close {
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
.advisor-modal-close:hover {
    background: #fee2e2;
    color: #ef4444;
    border-color: #fca5a5;
}

.advisor-modal-header {
    margin-bottom: 20px;
}
.advisor-badge-pill {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 4px 10px;
    border-radius: 99px;
    background: #fff0eb;
    color: #ff5532;
    font-size: 11px;
    font-weight: 850;
    text-transform: uppercase;
    letter-spacing: 0.04em;
    margin-bottom: 8px;
}
.advisor-modal-header h2 {
    margin: 0 0 6px;
    font-size: 22px;
    font-weight: 850;
    color: #0f172a;
    letter-spacing: -0.03em;
}
.advisor-modal-header p {
    margin: 0;
    font-size: 13px;
    color: #64748b;
    line-height: 1.55;
}

.advisor-quick-row {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 12px;
    margin-bottom: 18px;
}
.advisor-quick-btn {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 12px 14px;
    border-radius: 14px;
    text-decoration: none;
    border: 1px solid #e2e8f0;
    transition: all 0.2s ease;
}
.advisor-quick-btn.phone {
    background: #f8fafc;
    border-color: #cbd5e1;
    color: #0f172a;
}
.advisor-quick-btn.phone:hover {
    background: #f1f5f9;
    border-color: #94a3b8;
    transform: translateY(-2px);
}
.advisor-quick-btn.phone i {
    font-size: 18px;
    color: #2563eb;
}
.advisor-quick-btn.whatsapp {
    background: #f0fdf4;
    border-color: #bbf7d0;
    color: #166534;
}
.advisor-quick-btn.whatsapp:hover {
    background: #dcfce7;
    border-color: #86efac;
    transform: translateY(-2px);
}
.advisor-quick-btn.whatsapp i {
    font-size: 22px;
    color: #16a34a;
}
.advisor-quick-btn .btn-sub {
    display: block;
    font-size: 10px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.05em;
    color: #64748b;
}
.advisor-quick-btn strong {
    font-size: 13px;
    font-weight: 850;
}

.advisor-divider-line {
    display: flex;
    align-items: center;
    text-align: center;
    margin: 16px 0 18px;
    color: #94a3b8;
    font-size: 10px;
    font-weight: 850;
    letter-spacing: 0.08em;
}
.advisor-divider-line::before, .advisor-divider-line::after {
    content: '';
    flex: 1;
    border-bottom: 1px solid #e2e8f0;
}
.advisor-divider-line span {
    padding: 0 10px;
}

.advisor-form-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 12px;
}
@media (max-width: 520px) {
    .advisor-quick-row, .advisor-form-grid {
        grid-template-columns: 1fr;
    }
}

.advisor-input-field {
    display: flex;
    flex-direction: column;
    gap: 5px;
    margin-bottom: 12px;
}
.advisor-input-field label {
    font-size: 11px;
    font-weight: 800;
    color: #334155;
    text-transform: uppercase;
    letter-spacing: 0.04em;
}
.advisor-input-field input, .advisor-input-field select, .advisor-input-field textarea {
    padding: 10px 12px;
    border-radius: 10px;
    border: 1px solid #cbd5e1;
    background: #ffffff;
    font-size: 13px;
    color: #0f172a;
    outline: none;
    font-family: inherit;
    transition: all 0.18s ease;
}
.advisor-input-field input:focus, .advisor-input-field select:focus, .advisor-input-field textarea:focus {
    border-color: #ff5532;
    box-shadow: 0 0 0 3px rgba(255, 85, 50, 0.12);
}

.advisor-submit-btn {
    width: 100%;
    padding: 13px 20px;
    border-radius: 12px;
    border: none;
    background: linear-gradient(135deg, #ff5532 0%, #e04423 100%);
    color: #ffffff;
    font-size: 13.5px;
    font-weight: 850;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    box-shadow: 0 8px 20px rgba(255, 85, 50, 0.28);
    transition: all 0.2s ease;
}
.advisor-submit-btn:hover {
    filter: brightness(1.05);
    transform: translateY(-1px);
}
.advisor-submit-btn:disabled {
    opacity: 0.6;
    cursor: not-allowed;
}

.advisor-form-feedback {
    padding: 10px 14px;
    border-radius: 10px;
    font-size: 12px;
    font-weight: 750;
    margin-bottom: 12px;
}
.advisor-form-feedback.success {
    background: #ecfdf5;
    border: 1px solid #a7f3d0;
    color: #065f46;
}
.advisor-form-feedback.error {
    background: #fef2f2;
    border: 1px solid #fecaca;
    color: #991b1b;
}

.advisor-modal-footer {
    margin-top: 16px;
    text-align: center;
    font-size: 11px;
    color: #94a3b8;
    font-weight: 650;
}
</style>

<script>
(() => {
    const overlay = document.getElementById('advisorModalOverlay');
    const closeBtn = document.getElementById('advisorModalClose');
    const form = document.getElementById('advisorCallbackForm');
    const feedbackEl = document.getElementById('advisorFormFeedback');
    const submitBtn = document.getElementById('advisorSubmitBtn');
    const courseInput = document.getElementById('advisorFormCourse');
    const trackSelect = document.getElementById('advTrack');
    const waDirectLink = document.getElementById('advisorWaDirectLink');

    window.openAdvisorModal = function(courseTitle, track) {
        if (!overlay) return;
        if (courseTitle && courseInput) {
            courseInput.value = courseTitle;
            const titleEl = document.getElementById('advisorModalTitle');
            if (titleEl) titleEl.textContent = 'Talk to Advisor: ' + courseTitle;
        }
        if (track && trackSelect) {
            for (let i = 0; i < trackSelect.options.length; i++) {
                if (trackSelect.options[i].value.toLowerCase().includes(track.toLowerCase())) {
                    trackSelect.selectedIndex = i;
                    break;
                }
            }
        }
        if (waDirectLink && courseTitle) {
            waDirectLink.href = 'https://wa.me/917590832055?text=' + encodeURIComponent('Hi Netcoder Advisor, I am interested in ' + courseTitle + '. Please guide me regarding tracks and fee structure.');
        }

        if (feedbackEl) feedbackEl.style.display = 'none';
        overlay.style.display = 'flex';
        document.body.style.overflow = 'hidden';
    };

    window.closeAdvisorModal = function() {
        if (!overlay) return;
        overlay.style.display = 'none';
        document.body.style.overflow = '';
    };

    if (closeBtn) {
        closeBtn.addEventListener('click', window.closeAdvisorModal);
    }

    if (overlay) {
        overlay.addEventListener('click', function(e) {
            if (e.target === overlay) window.closeAdvisorModal();
        });
    }

    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape' && overlay && overlay.style.display !== 'none') {
            window.closeAdvisorModal();
        }
    });

    // Event delegation for advisor triggers
    document.addEventListener('click', function(e) {
        const trigger = e.target.closest('[data-open-advisor], [data-advisor-trigger], .nc-open-advisor-btn');
        if (trigger) {
            e.preventDefault();
            const course = trigger.getAttribute('data-course') || '';
            const track = trigger.getAttribute('data-track') || '';
            window.openAdvisorModal(course, track);
        }
    });

    // Form submission
    if (form) {
        form.addEventListener('submit', async function(e) {
            e.preventDefault();
            if (feedbackEl) feedbackEl.style.display = 'none';

            if (submitBtn) {
                submitBtn.disabled = true;
                submitBtn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> <span>Sending Request...</span>';
            }

            const formData = new FormData(form);
            const dataObj = {};
            formData.forEach((val, key) => { dataObj[key] = val; });

            try {
                const res = await fetch(form.action, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || formData.get('_token') || ''
                    },
                    body: JSON.stringify(dataObj)
                });

                const data = await res.json();
                if (submitBtn) {
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = '<i class="fa-solid fa-paper-plane"></i> <span>Request Free Callback Now</span>';
                }

                if (res.ok && data.success) {
                    if (feedbackEl) {
                        feedbackEl.className = 'advisor-form-feedback success';
                        feedbackEl.innerHTML = `
                            <strong>✓ Callback Request Received!</strong><br>
                            ${data.message || 'An Academic Advisor will contact you within the specified time.'}<br>
                            <div style="margin-top:10px;">
                                <a href="${data.whatsapp_url || 'https://wa.me/917590832055'}" target="_blank" rel="noopener noreferrer" style="display:inline-flex; align-items:center; gap:6px; background:#25D366; color:#ffffff; font-weight:700; padding:6px 12px; border-radius:6px; text-decoration:none; font-size:12px;">
                                    <i class="fa-brands fa-whatsapp"></i> Chat on WhatsApp Now
                                </a>
                            </div>
                        `;
                        feedbackEl.style.display = 'block';
                    }
                    form.reset();
                } else {
                    if (feedbackEl) {
                        feedbackEl.className = 'advisor-form-feedback error';
                        feedbackEl.textContent = data.message || 'Please check your inputs and try again.';
                        feedbackEl.style.display = 'block';
                    }
                }
            } catch (err) {
                if (submitBtn) {
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = '<i class="fa-solid fa-paper-plane"></i> <span>Request Free Callback Now</span>';
                }
                if (feedbackEl) {
                    feedbackEl.className = 'advisor-form-feedback error';
                    feedbackEl.textContent = 'Network or server issue. Please call +91 9816732055 directly.';
                    feedbackEl.style.display = 'block';
                }
            }
        });
    }
})();
</script>
