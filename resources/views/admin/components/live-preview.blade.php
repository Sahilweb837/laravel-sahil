{{-- ============================================================
     REAL LIVE PREVIEW COMPONENT
     Interactive multi-device preview with real-time sync & full-screen view
     ============================================================ --}}
<div class="panel live-preview-panel" style="position: sticky; top: 90px;">
    <div class="panel-header" style="flex-wrap: wrap; gap: 10px; padding-bottom: 12px; border-bottom: 1px solid var(--border-color);">
        <div style="display: flex; align-items: center; gap: 8px;">
            <div style="width: 28px; height: 28px; border-radius: 6px; background: rgba(234, 88, 12, 0.12); color: var(--primary-color); display: flex; align-items: center; justify-content: center;">
                <i class="fa-solid fa-eye"></i>
            </div>
            <h2 style="font-size: 1rem; margin: 0; font-family: 'Outfit', sans-serif; font-weight: 700;">Live Preview</h2>
            <span id="previewSyncBadge" style="font-size: 0.72rem; font-weight: 700; background: #dcfce7; color: #15803d; padding: 2px 8px; border-radius: 20px; display: inline-flex; align-items: center; gap: 4px;">
                <i class="fa-solid fa-bolt" style="font-size: 0.65rem;"></i> Live
            </span>
        </div>

        <div style="display: flex; align-items: center; gap: 6px; flex-wrap: wrap;">
            {{-- Device Switcher --}}
            <div class="device-switcher-pill" style="display: inline-flex; background: #f1f5f9; padding: 3px; border-radius: 8px; border: 1px solid var(--border-color);">
                <button type="button" class="preview-device-btn active" onclick="setPreviewDevice('desktop')" id="previewDesktopBtn" title="Desktop View (100%)">
                    <i class="fa-solid fa-desktop"></i>
                </button>
                <button type="button" class="preview-device-btn" onclick="setPreviewDevice('tablet')" id="previewTabletBtn" title="Tablet View (768px)">
                    <i class="fa-solid fa-tablet-screen-button"></i>
                </button>
                <button type="button" class="preview-device-btn" onclick="setPreviewDevice('mobile')" id="previewMobileBtn" title="Mobile View (375px)">
                    <i class="fa-solid fa-mobile-screen-button"></i>
                </button>
            </div>

            {{-- Actions --}}
            <button type="button" class="tb-btn" onclick="syncLivePreview()" id="previewRefreshBtn" title="Force Sync Preview" style="padding: 5px 9px;">
                <i class="fa-solid fa-rotate" id="refreshIcon"></i>
            </button>
            <button type="button" class="tb-btn" onclick="openFullscreenPreview()" title="Open Fullscreen Preview" style="padding: 5px 9px;">
                <i class="fa-solid fa-expand"></i>
            </button>
            <button type="button" class="tb-btn" onclick="openPreviewInNewTab()" title="Open in New Tab" style="padding: 5px 9px;">
                <i class="fa-solid fa-arrow-up-right-from-square"></i>
            </button>
        </div>
    </div>

    {{-- Simulated Browser / Device Shell --}}
    <div id="previewDeviceFrameWrapper" class="preview-device-wrapper desktop-mode" style="margin-top: 14px; transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);">
        
        {{-- Browser Top Bar --}}
        <div class="preview-browser-bar" id="previewBrowserBar">
            <div class="browser-dots">
                <span style="background: #ef4444;"></span>
                <span style="background: #f59e0b;"></span>
                <span style="background: #10b981;"></span>
            </div>
            <div class="browser-address">
                <i class="fa-solid fa-lock" style="font-size: 0.7rem; color: #10b981;"></i>
                <span id="previewAddressUrl">https://www.netcoder.in/blog/preview</span>
            </div>
            <div class="browser-viewport-badge" id="previewResolutionBadge">
                100% Fluid
            </div>
        </div>

        {{-- Mobile Notch / Speaker (Visible only in mobile mode) --}}
        <div class="device-mobile-notch" id="deviceMobileNotch" style="display: none;">
            <div class="notch-speaker"></div>
            <div class="notch-camera"></div>
        </div>

        {{-- Iframe Container --}}
        <div id="previewFrameContainer" style="position: relative; background: #ffffff; min-height: 600px; height: 680px; overflow: hidden;">
            <iframe id="previewFrame" 
                    src="{{ url('/blog/preview') }}" 
                    style="width: 100%; height: 100%; border: none; background: #ffffff; display: block;" 
                    sandbox="allow-scripts allow-same-origin allow-forms allow-popups">
            </iframe>

            {{-- Loading Spinner Overlay --}}
            <div class="preview-loading-overlay" id="previewLoadingOverlay" style="display: none;">
                <div class="preview-spinner"></div>
                <span style="font-size: 0.85rem; font-weight: 600; color: #475569; margin-top: 10px;">Syncing preview...</span>
            </div>
        </div>

        {{-- Mobile Home Indicator Bar --}}
        <div class="device-home-bar" id="deviceHomeBar" style="display: none;">
            <div class="home-indicator"></div>
        </div>
    </div>
</div>

{{-- ============================================================
     FULLSCREEN PREVIEW MODAL
     ============================================================ --}}
<div class="admin-modal-overlay" id="fullscreenPreviewModal" style="display: none; z-index: 999999; padding: 10px;">
    <div style="background: #0f172a; width: 100%; height: 100%; max-width: 100%; border-radius: 14px; display: flex; flex-direction: column; overflow: hidden; box-shadow: 0 25px 60px rgba(0,0,0,0.5);">
        
        {{-- Fullscreen Modal Header --}}
        <div style="padding: 12px 20px; background: #1e293b; display: flex; align-items: center; justify-content: space-between; border-bottom: 1px solid #334155;">
            <div style="display: flex; align-items: center; gap: 12px;">
                <span style="color: #ff5532; font-weight: 800; font-family: 'Outfit', sans-serif; font-size: 1.1rem; display: flex; align-items: center; gap: 8px;">
                    <i class="fa-solid fa-eye"></i> Fullscreen Live Preview
                </span>
                <span style="color: #94a3b8; font-size: 0.85rem;">Interactive view of your article layout</span>
            </div>

            <div style="display: flex; align-items: center; gap: 10px;">
                <div class="device-switcher-pill" style="display: inline-flex; background: #0f172a; padding: 4px; border-radius: 8px; border: 1px solid #334155;">
                    <button type="button" class="preview-device-btn fs-btn active" onclick="setFsPreviewDevice('desktop')" id="fsDesktopBtn">
                        <i class="fa-solid fa-desktop"></i> Desktop
                    </button>
                    <button type="button" class="preview-device-btn fs-btn" onclick="setFsPreviewDevice('tablet')" id="fsTabletBtn">
                        <i class="fa-solid fa-tablet-screen-button"></i> Tablet
                    </button>
                    <button type="button" class="preview-device-btn fs-btn" onclick="setFsPreviewDevice('mobile')" id="fsMobileBtn">
                        <i class="fa-solid fa-mobile-screen-button"></i> Mobile
                    </button>
                </div>

                <button type="button" class="tb-btn" onclick="syncLivePreview()" style="background: #334155; color: #fff; border-color: #475569;">
                    <i class="fa-solid fa-rotate"></i> Sync
                </button>
                <button type="button" class="tb-btn" onclick="closeFullscreenPreview()" style="background: #ef4444; color: #fff; border-color: #ef4444; font-weight: 700; padding: 6px 14px;">
                    <i class="fa-solid fa-xmark"></i> Close
                </button>
            </div>
        </div>

        {{-- Fullscreen Iframe Wrapper --}}
        <div style="flex: 1; overflow: auto; background: #0f172a; display: flex; justify-content: center; align-items: flex-start; padding: 20px 0;">
            <div id="fsDeviceWrapper" style="width: 100%; height: 100%; transition: all 0.3s ease;">
                <iframe id="fsPreviewFrame" style="width: 100%; height: 100%; border: none; background: #ffffff; border-radius: 8px;" sandbox="allow-scripts allow-same-origin allow-forms allow-popups"></iframe>
            </div>
        </div>
    </div>
</div>

<style>
    /* Live Preview Styles */
    .preview-device-btn {
        background: transparent;
        border: none;
        padding: 5px 10px;
        border-radius: 6px;
        font-size: 0.85rem;
        color: #64748b;
        cursor: pointer;
        transition: all 0.2s ease;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }
    .preview-device-btn:hover {
        color: var(--primary-color);
        background: rgba(234, 88, 12, 0.08);
    }
    .preview-device-btn.active {
        background: #ffffff;
        color: var(--primary-color);
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.08);
        font-weight: 700;
    }
    .fs-btn {
        color: #94a3b8;
    }
    .fs-btn.active {
        background: #ff5532;
        color: #ffffff;
    }

    /* Device Frame Wrappers */
    .preview-device-wrapper {
        background: #ffffff;
        border: 1px solid var(--border-color);
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 8px 30px rgba(15, 23, 42, 0.06);
    }
    .preview-browser-bar {
        background: #f8fafc;
        border-bottom: 1px solid var(--border-color);
        padding: 8px 12px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
    }
    .browser-dots {
        display: flex;
        gap: 5px;
    }
    .browser-dots span {
        width: 9px;
        height: 9px;
        border-radius: 50%;
        display: inline-block;
    }
    .browser-address {
        flex: 1;
        max-width: 320px;
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 3px 12px;
        font-size: 0.74rem;
        color: #475569;
        display: flex;
        align-items: center;
        gap: 6px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    .browser-viewport-badge {
        font-size: 0.7rem;
        color: #94a3b8;
        font-weight: 600;
    }

    /* Tablet Chassis Mode */
    .preview-device-wrapper.tablet-mode {
        max-width: 480px;
        margin: 0 auto;
        border-radius: 20px;
        border: 4px solid #1e293b;
        box-shadow: 0 15px 40px rgba(0,0,0,0.18);
    }

    /* Mobile Chassis Mode */
    .preview-device-wrapper.mobile-mode {
        max-width: 375px;
        margin: 0 auto;
        border-radius: 32px;
        border: 6px solid #0f172a;
        box-shadow: 0 20px 50px rgba(0,0,0,0.22);
    }
    .device-mobile-notch {
        background: #0f172a;
        height: 20px;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
    }
    .notch-speaker {
        width: 36px;
        height: 4px;
        border-radius: 3px;
        background: #334155;
    }
    .notch-camera {
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background: #1e293b;
    }
    .device-home-bar {
        background: #0f172a;
        padding: 6px 0;
        display: flex;
        justify-content: center;
    }
    .home-indicator {
        width: 80px;
        height: 4px;
        border-radius: 3px;
        background: #475569;
    }

    /* Loading Overlay */
    .preview-loading-overlay {
        position: absolute;
        inset: 0;
        background: rgba(255, 255, 255, 0.85);
        backdrop-filter: blur(3px);
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        z-index: 10;
        transition: opacity 0.2s ease;
    }
    .preview-spinner {
        width: 34px;
        height: 34px;
        border: 3px solid rgba(234, 88, 12, 0.15);
        border-top-color: var(--primary-color);
        border-radius: 50%;
        animation: spinPreview 0.8s linear infinite;
    }
    @keyframes spinPreview {
        to { transform: rotate(360deg); }
    }
</style>

<script>
    let currentPreviewDevice = 'desktop';
    let previewDebounceTimer = null;
    let localPreviewImageData = null;
    let isLiveSyncActive = true;

    // Device Switching
    function setPreviewDevice(device) {
        currentPreviewDevice = device;
        const wrapper = document.getElementById('previewDeviceFrameWrapper');
        const badge = document.getElementById('previewResolutionBadge');
        const notch = document.getElementById('deviceMobileNotch');
        const homeBar = document.getElementById('deviceHomeBar');
        
        ['desktop', 'tablet', 'mobile'].forEach(d => {
            const btn = document.getElementById('preview' + d.charAt(0).toUpperCase() + d.slice(1) + 'Btn');
            if (btn) btn.classList.toggle('active', d === device);
        });

        wrapper.classList.remove('desktop-mode', 'tablet-mode', 'mobile-mode');
        wrapper.classList.add(device + '-mode');

        if (device === 'desktop') {
            badge.textContent = '100% Fluid';
            notch.style.display = 'none';
            homeBar.style.display = 'none';
        } else if (device === 'tablet') {
            badge.textContent = 'Tablet (768px)';
            notch.style.display = 'none';
            homeBar.style.display = 'none';
        } else if (device === 'mobile') {
            badge.textContent = 'Mobile (375px)';
            notch.style.display = 'flex';
            homeBar.style.display = 'flex';
        }
    }

    // Fullscreen Modal Controls
    function openFullscreenPreview() {
        const modal = document.getElementById('fullscreenPreviewModal');
        modal.style.display = 'flex';
        document.body.style.overflow = 'hidden';
        setFsPreviewDevice('desktop');
        
        // Sync content into FS frame
        const frame = document.getElementById('previewFrame');
        const fsFrame = document.getElementById('fsPreviewFrame');
        if (frame.srcdoc) {
            fsFrame.srcdoc = frame.srcdoc;
        } else {
            syncLivePreview();
        }
    }

    function closeFullscreenPreview() {
        document.getElementById('fullscreenPreviewModal').style.display = 'none';
        document.body.style.overflow = '';
    }

    function setFsPreviewDevice(device) {
        const wrapper = document.getElementById('fsDeviceWrapper');
        ['desktop', 'tablet', 'mobile'].forEach(d => {
            const btn = document.getElementById('fs' + d.charAt(0).toUpperCase() + d.slice(1) + 'Btn');
            if (btn) btn.classList.toggle('active', d === device);
        });

        if (device === 'desktop') {
            wrapper.style.maxWidth = '100%';
        } else if (device === 'tablet') {
            wrapper.style.maxWidth = '768px';
        } else if (device === 'mobile') {
            wrapper.style.maxWidth = '375px';
        }
    }

    function openPreviewInNewTab() {
        window.open('{{ admin_url('/blog/preview') }}', '_blank');
    }

    // Main Live Preview Synchronization
    function syncLivePreview() {
        if (!isLiveSyncActive) return;

        const loading = document.getElementById('previewLoadingOverlay');
        const refreshIcon = document.getElementById('refreshIcon');
        if (loading) loading.style.display = 'flex';
        if (refreshIcon) refreshIcon.classList.add('fa-spin');

        // Determine if editing or creating
        const isEditing = document.getElementById('editBlogModal')?.classList.contains('active') || 
                          (document.getElementById('editTitle')?.value && document.getElementById('editTitle').value.trim() !== '');

        const title = (isEditing ? document.getElementById('editTitle')?.value : document.getElementById('blogTitle')?.value) || 'Untitled Post';
        const slug = (isEditing ? document.getElementById('editSlug')?.value : document.getElementById('blogSlug')?.value) || '';
        const excerpt = (isEditing ? document.getElementById('editExcerpt')?.value : document.getElementById('blogExcerpt')?.value) || '';
        const author = (isEditing ? document.getElementById('editAuthor')?.value : document.getElementById('blogAuthor')?.value) || 'Netcoder Admin';
        const category = (isEditing ? document.getElementById('editCategory')?.value : document.getElementById('blogCategory')?.value) || 'General';
        const tags = (isEditing ? document.getElementById('editTags')?.value : document.getElementById('blogTags')?.value) || '';
        const readingTime = (isEditing ? document.getElementById('editReadingTime')?.value : document.getElementById('blogReadingTime')?.value) || '4';
        const datePosted = (isEditing ? document.getElementById('editDatePosted')?.value : document.getElementById('blogDatePosted')?.value) || '';
        const aiImage = (isEditing ? document.getElementById('editAiImage')?.value : document.getElementById('blogAiImage')?.value) || '';
        const existingImage = isEditing ? document.getElementById('editExistingImage')?.value : '';

        // Content from Quill or text
        let content = '';
        if (isEditing && window.editQuill) {
            content = window.editQuill.root.innerHTML;
        } else if (window.quill) {
            content = window.quill.root.innerHTML;
        } else {
            content = document.getElementById('quillContent')?.value || '';
        }

        // Sub-sections
        const sections = [];
        const container = isEditing ? document.getElementById('editBlogSectionsContainer') : document.getElementById('blogSectionsContainer');
        if (container) {
            const blocks = container.querySelectorAll('.section-card, .section-block-item, .content-block-item, .blog-section-block');
            blocks.forEach((blk) => {
                const sTitle = blk.querySelector('input[name*="section_title"]')?.value || '';
                const sEditorHtml = blk.querySelector('.section-quill-editor')?._editor?.root?.innerHTML || '';
                const sContent = sEditorHtml || blk.querySelector('textarea[name*="section_content"], input[name*="section_content"]')?.value || '';
                if (sTitle || sContent) {
                    sections.push({ title: sTitle, content: sContent });
                }
            });
        }

        // Update simulated browser address bar
        const addressEl = document.getElementById('previewAddressUrl');
        if (addressEl) {
            const cleanSlug = slug || title.toLowerCase().replace(/[^a-z0-9]+/g, '-').replace(/(^-|-$)/g, '');
            addressEl.textContent = 'https://www.netcoder.in/blog/' + (cleanSlug || 'preview');
        }

        // Prepare FormData
        const formData = new FormData();
        formData.append('title', title);
        formData.append('slug', slug);
        formData.append('excerpt', excerpt);
        formData.append('content', content);
        formData.append('author', author);
        formData.append('category', category);
        formData.append('tags', tags);
        formData.append('reading_time', readingTime);
        formData.append('date_posted', datePosted);
        formData.append('ai_generated_image', aiImage);
        formData.append('existing_image', existingImage);
        if (localPreviewImageData) {
            formData.append('preview_image_base64', localPreviewImageData);
        }
        formData.append('sections', JSON.stringify(sections));

        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content || '';
        formData.append('_token', csrfToken);

        fetch('{{ admin_url('/blog/preview') }}', {
            method: 'POST',
            body: formData,
            headers: {
                'X-CSRF-TOKEN': csrfToken,
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(response => {
            if (!response.ok) throw new Error('HTTP ' + response.status);
            return response.text();
        })
        .then(html => {
            const frame = document.getElementById('previewFrame');
            if (frame) frame.srcdoc = html;

            const fsFrame = document.getElementById('fsPreviewFrame');
            if (fsFrame) fsFrame.srcdoc = html;
        })
        .catch(err => {
            console.warn('Live preview sync error:', err);
        })
        .finally(() => {
            if (loading) loading.style.display = 'none';
            if (refreshIcon) refreshIcon.classList.remove('fa-spin');
        });
    }

    // Debounced automatic preview listener
    function triggerDebouncedPreview() {
        clearTimeout(previewDebounceTimer);
        previewDebounceTimer = setTimeout(syncLivePreview, 400);
    }

    // Capture uploaded image locally as Base64 for instant preview
    document.addEventListener('change', function(e) {
        if (e.target.matches('#blogImage, #editImage')) {
            const file = e.target.files && e.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(evt) {
                    localPreviewImageData = evt.target.result;
                    syncLivePreview();
                };
                reader.readAsDataURL(file);
            }
        }
    });

    // Auto-listen to all text input events across both forms
    document.addEventListener('input', function(e) {
        if (e.target.matches('#blogTitle, #blogSlug, #blogExcerpt, #blogCategory, #blogTags, #blogAuthor, #blogReadingTime, #blogDatePosted, #blogAiImage, #editTitle, #editSlug, #editExcerpt, #editCategory, #editTags, #editAuthor, #editReadingTime, #editDatePosted, #editAiImage')) {
            triggerDebouncedPreview();
        }
    });

    // Initialize on page load
    document.addEventListener('DOMContentLoaded', function() {
        setTimeout(syncLivePreview, 600);

        // Hook into Quill when ready
        const checkQuill = setInterval(function() {
            if (window.quill) {
                window.quill.on('text-change', triggerDebouncedPreview);
                clearInterval(checkQuill);
            }
        }, 300);
    });
</script>