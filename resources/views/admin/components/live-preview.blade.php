{{-- ============================================================
     LIVE PREVIEW COMPONENT
     ============================================================ --}}
<div class="panel" style="position: relative;">
    <div class="panel-header">
        <h2><i class="fa-solid fa-eye" style="color: var(--primary-color);"></i> Live Preview</h2>
        <div style="display: flex; gap: 8px;">
            <button type="button" class="tb-btn" onclick="togglePreviewMode('desktop')" id="previewDesktopBtn" title="Desktop View"><i class="fa-solid fa-desktop"></i></button>
            <button type="button" class="tb-btn" onclick="togglePreviewMode('tablet')" id="previewTabletBtn" title="Tablet View"><i class="fa-solid fa-tablet"></i></button>
            <button type="button" class="tb-btn" onclick="togglePreviewMode('mobile')" id="previewMobileBtn" title="Mobile View"><i class="fa-solid fa-mobile"></i></button>
            <button type="button" class="tb-btn" onclick="refreshPreview()"><i class="fa-solid fa-rotate"></i> Refresh</button>
        </div>
    </div>
    
    <div id="previewContainer" style="background: white; border: 1px solid var(--border-color); border-radius: 12px; overflow: hidden; min-height: 500px; position: relative;">
        <iframe id="previewFrame" src="{{ url('/blog/preview') }}" style="width: 100%; height: 500px; border: none; background: white;" sandbox="allow-scripts allow-same-origin allow-forms"></iframe>
    </div>
    
    <div class="loading-overlay" id="previewLoading" style="display: none;">
        <div class="loading-spinner"></div>
    </div>
</div>

<script>
    let currentPreviewMode = 'desktop';
    
    function togglePreviewMode(mode) {
        currentPreviewMode = mode;
        const container = document.getElementById('previewContainer');
        const frame = document.getElementById('previewFrame');
        
        // Update button states
        ['desktop', 'tablet', 'mobile'].forEach(m => {
            document.getElementById('preview' + m.charAt(0).toUpperCase() + m.slice(1) + 'Btn').classList.toggle('active', m === mode);
        });
        
        // Apply responsive styles
        container.style.maxWidth = '100%';
        if (mode === 'tablet') {
            container.style.maxWidth = '768px';
            container.style.margin = '0 auto';
        } else if (mode === 'mobile') {
            container.style.maxWidth = '375px';
            container.style.margin = '0 auto';
        }
    }
    
    function refreshPreview() {
        const frame = document.getElementById('previewFrame');
        const loading = document.getElementById('previewLoading');
        
        loading.style.display = 'flex';
        frame.style.opacity = '0.5';
        
        // Send current form data to preview
        updatePreviewContent();
        
        frame.onload = function() {
            loading.style.display = 'none';
            frame.style.opacity = '1';
        };
    }
    
    function updatePreviewContent() {
        const formData = new FormData();
        formData.append('title', document.getElementById('blogTitle')?.value || document.getElementById('editTitle')?.value || '');
        formData.append('excerpt', document.getElementById('blogExcerpt')?.value || document.getElementById('editExcerpt')?.value || '');
        formData.append('content', document.getElementById('quillContent')?.value || document.getElementById('editQuillContent')?.value || '');
        formData.append('main_image', document.getElementById('blogImage')?.files[0] || document.getElementById('editImage')?.files[0] || '');
        formData.append('ai_generated_image', document.getElementById('blogAiImage')?.value || document.getElementById('editAiImage')?.value || '');
        formData.append('author', document.getElementById('blogAuthor')?.value || document.getElementById('editAuthor')?.value || 'Netcoder Admin');
        formData.append('category', document.getElementById('blogCategory')?.value || document.getElementById('editCategory')?.value || '');
        formData.append('tags', document.getElementById('blogTags')?.value || document.getElementById('editTags')?.value || '');
        formData.append('reading_time', document.getElementById('blogReadingTime')?.value || document.getElementById('editReadingTime')?.value || '4');
        formData.append('date_posted', document.getElementById('blogDatePosted')?.value || document.getElementById('editDatePosted')?.value || '');
        formData.append('_token', document.querySelector('meta[name="csrf-token"]').content);
        
        fetch('{{ url("/admin/blog/preview") }}', {
            method: 'POST',
            body: formData
        })
        .then(response => response.text())
        .then(html => {
            const frame = document.getElementById('previewFrame');
            frame.srcdoc = html;
        })
        .catch(err => {
            console.error('Preview error:', err);
            document.getElementById('previewLoading').style.display = 'none';
        });
    }
    
    // Auto-refresh preview when form changes
    document.addEventListener('input', function(e) {
        if (e.target.matches('#blogTitle, #blogExcerpt, #blogCategory, #blogTags, #blogAuthor, #blogReadingTime, #blogDatePosted, #editTitle, #editExcerpt, #editCategory, #editTags, #editAuthor, #editReadingTime, #editDatePosted')) {
            clearTimeout(window.previewDebounce);
            window.previewDebounce = setTimeout(refreshPreview, 1000);
        }
    });
    
    // Also refresh when Quill content changes
    document.addEventListener('DOMContentLoaded', function() {
        if (typeof Quill !== 'undefined') {
            // Will be set up when quill initializes
        }
    });
</script>