{{-- ============================================================
     AI MODAL COMPONENT (included in modals.blade.php)
     This is a reference for the AI modal structure
     ============================================================ --}}
<div class="admin-modal-overlay" id="aiModal">
    <div class="admin-modal-box admin-modal-box-wide">
        <div class="modal-head">
            <h3><i class="fa-solid fa-wand-magic-sparkles" style="color: #a855f7;"></i> Write with ChatGPT</h3>
            <button class="modal-close" onclick="closeAiModal()"><i class="fa-solid fa-xmark"></i></button>
        </div>
        <div class="modal-body">
            <form method="POST" action="{{ url('/admin/api/ai/generate-blog') }}" id="aiBlogForm" onsubmit="return handleAiSubmit(event)">
                @csrf
                <div class="form-group">
                    <label>Blog Topic / Title <span style="color:var(--primary-color)">*</span></label>
                    <input type="text" name="topic" class="form-control" placeholder="e.g. Building Modern Web Apps with Laravel 11" required>
                </div>
                <div class="form-group">
                    <label>Custom Title (Optional)</label>
                    <input type="text" name="custom_title" class="form-control" placeholder="Leave empty for AI to generate SEO title">
                </div>
                <div class="form-group">
                    <label>Tone & Style</label>
                    <select name="tone" class="form-control">
                        <option value="Informative and Professional">Informative and Professional</option>
                        <option value="Conversational and Friendly">Conversational and Friendly</option>
                        <option value="Technical and Deep-Dive">Technical and Deep-Dive</option>
                        <option value="Beginner Tutorial">Beginner Tutorial</option>
                        <option value="Case Study & Analysis">Case Study & Analysis</option>
                        <option value="Opinion & Thought Leadership">Opinion & Thought Leadership</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>OpenAI API Key (Optional - uses saved key if blank)</label>
                    <input type="password" name="api_key" class="form-control" placeholder="sk-..." autocomplete="off">
                </div>
                <div class="modal-foot">
                    <button type="button" class="btn-action-top" onclick="closeAiModal()"><i class="fa-solid fa-xmark"></i> Cancel</button>
                    <button type="submit" class="btn-publish" id="aiSubmitBtn"><i class="fa-solid fa-wand-magic-sparkles"></i> Generate Blog</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    function openAiModal() {
        document.getElementById('aiModal').style.display = 'flex';
        document.body.style.overflow = 'hidden';
    }
    
    function closeAiModal() {
        document.getElementById('aiModal').style.display = 'none';
        document.body.style.overflow = '';
    }
    
    async function handleAiSubmit(event) {
        event.preventDefault();
        const form = event.target;
        const btn = document.getElementById('aiSubmitBtn');
        const formData = new FormData(form);
        
        setButtonLoading(btn, true);
        
        try {
            const response = await fetch(form.action, {
                method: 'POST',
                body: formData,
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                }
            });
            
            const data = await response.json();
            
            if (data.success) {
                showToast('success', 'AI Generation Complete', data.source === 'openai_api' ? 'Generated with GPT-4o-mini' : 'Generated with Smart Template');
                
                // Populate form with generated content
                if (data.data) {
                    populateBlogForm(data.data);
                }
                
                closeAiModal();
            } else {
                showToast('error', 'Generation Failed', data.message);
            }
        } catch (error) {
            showToast('error', 'Error', 'Failed to generate blog: ' + error.message);
        } finally {
            setButtonLoading(btn, false);
        }
        
        return false;
    }
    
    function populateBlogForm(data) {
        document.getElementById('blogTitle').value = data.title || '';
        document.getElementById('blogSlug').value = data.slug || '';
        document.getElementById('blogSlug').dataset.auto = 'false';
        document.getElementById('blogExcerpt').value = data.excerpt || '';
        document.getElementById('blogCategory').value = data.category || '';
        document.getElementById('blogTags').value = data.tags || '';
        document.getElementById('blogReadingTime').value = data.reading_time || 4;
        document.getElementById('blogMetaTitle').value = data.meta_title || '';
        document.getElementById('blogMetaDesc').value = data.meta_description || '';
        document.getElementById('blogMetaKeywords').value = data.meta_keywords || '';
        
        if (data.content && quill) {
            quill.clipboard.dangerouslyPasteHTML(data.content);
        }
        
        if (data.meta_title) document.getElementById('blogMetaTitle').value = data.meta_title;
        if (data.meta_description) document.getElementById('blogMetaDesc').value = data.meta_description;
        if (data.meta_keywords) document.getElementById('blogMetaKeywords').value = data.meta_keywords;
    }
</script>