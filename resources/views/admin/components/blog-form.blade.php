{{-- ============================================================
     BLOG FORM COMPONENT - Create/Edit Blog
     ============================================================ --}}
<div class="panel">
    <div class="panel-header">
        <h2><i class="fa-solid fa-plus" style="color: var(--primary-color);"></i> Create New Blog Article</h2>
    </div>
    
    <form method="POST" action="{{ url('/admin/blog/store') }}" id="blogForm" enctype="multipart/form-data" onsubmit="return handleBlogSubmit(event)">
        @csrf
        
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
            {{-- Left Column --}}
            <div>
                <div class="form-group">
                    <label>Title <span style="color:var(--primary-color)">*</span></label>
                    <input type="text" name="title" id="blogTitle" class="form-control" required placeholder="Enter blog title..." oninput="autoGenerateSlug()">
                </div>
                
                <div class="form-group">
                    <label>Slug</label>
                    <input type="text" name="slug" id="blogSlug" class="form-control" placeholder="auto-generated from title">
                </div>
                
                <div class="form-group">
                    <label>Excerpt <span style="color:var(--primary-color)">*</span></label>
                    <textarea name="excerpt" id="blogExcerpt" class="form-control" rows="3" required placeholder="Brief summary for listings and SEO..."></textarea>
                </div>
                
                <div class="form-group">
                    <label>Author</label>
                    <input type="text" name="author" id="blogAuthor" class="form-control" value="Netcoder Admin">
                </div>
                
                <div class="form-group">
                    <label>Category</label>
                    <input type="text" name="category" id="blogCategory" class="form-control" list="categoryList" placeholder="Select or type category">
                    <datalist id="categoryList">
                        @foreach($categoriesList as $cat)
                            <option value="{{ $cat->name }}">{{ $cat->name }}</option>
                        @endforeach
                    </datalist>
                </div>
                
                <div class="form-group">
                    <label>Tags (comma separated)</label>
                    <input type="text" name="tags" id="blogTags" class="form-control" placeholder="laravel, php, web development, tutorial">
                </div>
                
                <div class="form-group">
                    <label>Featured Image</label>
                    <input type="file" name="image" id="blogImage" class="form-control" accept="image/*" onchange="previewImage(this, 'blogImagePreview')">
                    <div id="blogImagePreview" style="margin-top: 10px;"></div>
                </div>
                
                <div class="form-group">
                    <label>AI Generated Image URL (Optional)</label>
                    <input type="text" name="ai_generated_image" id="blogAiImage" class="form-control" placeholder="https://..." onchange="previewAiImage(this)">
                    <div id="blogAiImagePreview" style="margin-top: 10px;"></div>
                </div>
            </div>
            
            {{-- Right Column --}}
            <div>
                <div class="form-group">
                    <label>Status</label>
                    <select name="status" id="blogStatus" class="form-control">
                        <option value="published">Published</option>
                        <option value="draft">Draft</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label>Date Posted</label>
                    <input type="date" name="date_posted" id="blogDatePosted" class="form-control" value="{{ now()->format('Y-m-d') }}">
                </div>
                
                <div class="form-group">
                    <label>Reading Time (minutes)</label>
                    <input type="number" name="reading_time" id="blogReadingTime" class="form-control" min="1" max="60" value="4">
                </div>
                
                <div class="form-group">
                    <label>SEO Meta Title</label>
                    <input type="text" name="meta_title" id="blogMetaTitle" class="form-control" placeholder="Auto-filled from title if empty">
                </div>
                
                <div class="form-group">
                    <label>SEO Meta Description</label>
                    <textarea name="meta_description" id="blogMetaDesc" class="form-control" rows="2" placeholder="Auto-filled from excerpt if empty"></textarea>
                </div>
                
                <div class="form-group">
                    <label>SEO Meta Keywords</label>
                    <input type="text" name="meta_keywords" id="blogMetaKeywords" class="form-control" placeholder="keyword1, keyword2, keyword3">
                </div>
                
                <div class="form-group">
                    <label>Canonical URL</label>
                    <input type="text" name="canonical_url" id="blogCanonicalUrl" class="form-control" placeholder="https://example.com/blog/...">
                </div>
                
                <div class="form-group">
                    <label>Open Graph Image</label>
                    <input type="text" name="og_image" id="blogOgImage" class="form-control" placeholder="https://... (for social sharing)">
                </div>
            </div>
        </div>
        
        <hr style="margin: 20px 0; border-color: var(--border-color);">
        
        {{-- Quill Editor for Main Content --}}
        <h4 style="font-family: 'Outfit', sans-serif; font-size: 1rem; font-weight: 700; margin-bottom: 16px; display: flex; align-items: center; gap: 10px;">
            <i class="fa-solid fa-pen-nib" style="color: var(--primary-color);"></i> Rich Content Editor
        </h4>
        
        <div class="editor-top-bar">
            <div class="editor-tools-extra">
                <button type="button" class="tb-btn" onclick="insertQuillTemplate('heading')"><i class="fa-solid fa-heading"></i> Heading</button>
                <button type="button" class="tb-btn" onclick="insertQuillTemplate('code')"><i class="fa-solid fa-code"></i> Code Block</button>
                <button type="button" class="tb-btn" onclick="insertQuillTemplate('quote')"><i class="fa-solid fa-quote-left"></i> Quote</button>
                <button type="button" class="tb-btn" onclick="insertQuillTemplate('divider')"><i class="fa-solid fa-minus"></i> Divider</button>
                <span class="badge-wordcount"><i class="fa-solid fa-font"></i> <span id="wordCount">0</span> words</span>
            </div>
        </div>
        
        <div class="form-group" style="margin-bottom: 0;">
            <div id="quillEditor" style="height: 400px;"></div>
            <input type="hidden" name="content" id="quillContent">
        </div>
        
        <hr style="margin: 20px 0; border-color: var(--border-color);">
        
        {{-- Dynamic Sections Builder --}}
        <h4 style="font-family: 'Outfit', sans-serif; font-size: 1rem; font-weight: 700; margin-bottom: 16px; display: flex; align-items: center; gap: 10px;">
            <i class="fa-solid fa-layer-group" style="color: var(--purple);"></i> Blog Sections (Optional)
            <button type="button" class="btn-action-top ms-auto" style="padding: 6px 12px; font-size: 0.8rem;" onclick="addBlogSection()"><i class="fa-solid fa-plus"></i> Add Section</button>
        </h4>
        
        <div id="blogSectionsContainer" style="display: flex; flex-direction: column; gap: 16px;">
            {{-- Sections will be added dynamically --}}
        </div>
        
        <div class="modal-foot" style="margin-top: 20px; padding: 16px 0; border-top: 1px solid var(--border-color); background: transparent;">
            <button type="button" class="btn-action-top" onclick="resetBlogForm()"><i class="fa-solid fa-rotate-left"></i> Reset Form</button>
            <button type="button" class="btn-action-top" onclick="openAiModal()"><i class="fa-solid fa-wand-magic-sparkles"></i> Write with AI</button>
            <button type="submit" class="btn-publish" id="blogSubmitBtn"><i class="fa-solid fa-paper-plane"></i> Publish Article</button>
        </div>
    </form>
</div>

<script>
    // Initialize Quill Editor
    let quill = null;
    
    function initQuill() {
        if (typeof Quill !== 'undefined' && !quill) {
            quill = new Quill('#quillEditor', {
                theme: 'snow',
                modules: {
                    toolbar: [
                        [{ 'header': [1, 2, 3, 4, 5, 6, false] }],
                        ['bold', 'italic', 'underline', 'strike'],
                        [{ 'color': [] }, { 'background': [] }],
                        [{ 'list': 'ordered'}, { 'list': 'bullet' }],
                        ['link', 'image', 'video'],
                        ['blockquote', 'code-block'],
                        ['clean']
                    ]
                },
                placeholder: 'Write your blog content here...'
            });
            
            quill.on('text-change', function() {
                document.getElementById('quillContent').value = quill.root.innerHTML;
                updateWordCount();
            });
        }
    }
    
    function updateWordCount() {
        if (quill) {
            const text = quill.getText().trim();
            const words = text ? text.split(/\s+/).length : 0;
            document.getElementById('wordCount').textContent = words;
        }
    }
    
    function insertQuillTemplate(type) {
        if (!quill) return;
        const range = quill.getSelection(true);
        const index = range ? range.index : quill.getLength();
        
        switch(type) {
            case 'heading':
                quill.insertText(index, '\n\n## New Heading\n\n', { 'header': 2 });
                break;
            case 'code':
                quill.insertText(index, '\n\n```\nYour code here\n```\n\n', { 'code-block': true });
                break;
            case 'quote':
                quill.insertText(index, '\n\n> Your quote here\n\n', { 'blockquote': true });
                break;
            case 'divider':
                quill.insertEmbed(index, 'divider', true, 'user');
                break;
        }
    }
    
    function autoGenerateSlug() {
        const title = document.getElementById('blogTitle').value;
        const slug = document.getElementById('blogSlug');
        if (!slug.value || slug.dataset.auto === 'true') {
            slug.value = title.toLowerCase()
                .replace(/[^a-z0-9]+/g, '-')
                .replace(/(^-|-$)/g, '');
            slug.dataset.auto = 'true';
        }
    }
    
    function previewImage(input, previewId) {
        const preview = document.getElementById(previewId);
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                preview.innerHTML = '<img src="' + e.target.result + '" style="max-width: 200px; max-height: 150px; border-radius: 8px; border: 1px solid var(--border-color);">';
            };
            reader.readAsDataURL(input.files[0]);
        } else {
            preview.innerHTML = '';
        }
    }
    
    function previewAiImage(input) {
        const preview = document.getElementById('blogAiImagePreview');
        if (input.value) {
            preview.innerHTML = '<img src="' + input.value + '" style="max-width: 200px; max-height: 150px; border-radius: 8px; border: 1px solid var(--border-color);" onerror="this.style.display=\'none\'">';
        } else {
            preview.innerHTML = '';
        }
    }
    
    function resetBlogForm() {
        document.getElementById('blogForm').reset();
        document.getElementById('blogSlug').value = '';
        document.getElementById('blogSlug').dataset.auto = 'true';
        document.getElementById('blogDatePosted').value = '{{ now()->format('Y-m-d') }}';
        document.getElementById('blogReadingTime').value = '4';
        document.getElementById('blogImagePreview').innerHTML = '';
        document.getElementById('blogAiImagePreview').innerHTML = '';
        if (quill) {
            quill.setContents([]);
            updateWordCount();
        }
    }
    
    function handleBlogSubmit(event) {
        const form = event.target;
        const btn = document.getElementById('blogSubmitBtn');
        
        // Update main quill content
        if (quill) {
            document.getElementById('quillContent').value = quill.root.innerHTML;
        }
        
        // Update all section quill contents
        document.querySelectorAll('#blogSectionsContainer .section-quill-editor').forEach((editor, index) => {
            if (editor._quill) {
                editor._quill.root.innerHTML = editor._quill.root.innerHTML; // force update
                const hiddenInput = document.getElementById(`section_content_${index}`);
                if (hiddenInput) hiddenInput.value = editor._quill.root.innerHTML;
            }
        });
        
        setButtonLoading(btn, true);
        return true; // Allow form submission
    }
    
    // ============================================
    // Dynamic Sections Manager
    // ============================================
    let sectionCounter = 0;
    const sectionQuills = [];
    
    function createSectionQuill(editorId, hiddenInputId) {
        if (typeof Quill === 'undefined') return null;
        const quill = new Quill(`#${editorId}`, {
            theme: 'snow',
            modules: {
                toolbar: [
                    [{ 'header': [2, 3, 4, false] }],
                    ['bold', 'italic', 'underline', 'strike'],
                    [{ 'list': 'ordered'}, { 'list': 'bullet' }],
                    ['link', 'image', 'video'],
                    ['blockquote', 'code-block'],
                    ['clean']
                ]
            },
            placeholder: 'Write section content...'
        });
        quill.on('text-change', function() {
            const hiddenInput = document.getElementById(hiddenInputId);
            if (hiddenInput) hiddenInput.value = quill.root.innerHTML;
        });
        return quill;
    }
    
    function addBlogSection(sectionData = null) {
        const container = document.getElementById('blogSectionsContainer');
        const index = sectionCounter++;
        const sectionId = `blogSection_${index}`;
        
        const title = sectionData?.title || '';
        const headingType = sectionData?.heading_type || 'h2';
        const content = sectionData?.content || '';
        const videoUrl = sectionData?.video_url || '';
        const image = sectionData?.image || '';
        
        const sectionHtml = `
            <div id="${sectionId}" class="section-card" style="background: #f8fafc; border: 1px solid var(--border-color); border-radius: 12px; padding: 16px; position: relative;">
                <div class="section-header" style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 12px; gap: 12px; flex-wrap: wrap;">
                    <div style="display: flex; align-items: center; gap: 12px; flex-wrap: wrap;">
                        <span class="section-number" style="background: var(--primary-gradient); color: white; width: 28px; height: 28px; border-radius: 6px; display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: 0.8rem;">${index + 1}</span>
                        <input type="text" name="section_titles[]" class="form-control" style="flex: 1; min-width: 200px; max-width: 400px;" placeholder="Section Title" value="${title}" required>
                        <select name="section_heading_types[]" class="form-control" style="width: auto; min-width: 100px;">
                            <option value="h2" ${headingType === 'h2' ? 'selected' : ''}>H2</option>
                            <option value="h3" ${headingType === 'h3' ? 'selected' : ''}>H3</option>
                            <option value="h4" ${headingType === 'h4' ? 'selected' : ''}>H4</option>
                        </select>
                    </div>
                    <div style="display: flex; gap: 6px;">
                        <button type="button" class="tb-btn" onclick="moveSectionUp(${index})" title="Move Up"><i class="fa-solid fa-arrow-up"></i></button>
                        <button type="button" class="tb-btn" onclick="moveSectionDown(${index})" title="Move Down"><i class="fa-solid fa-arrow-down"></i></button>
                        <button type="button" class="tb-btn" onclick="removeBlogSection(${index})" title="Remove" style="color: #ef4444; border-color: #fecaca;"><i class="fa-solid fa-trash"></i></button>
                    </div>
                </div>
                
                <div class="form-group" style="margin-bottom: 12px;">
                    <label>Rich Content</label>
                    <div id="sectionEditor_${index}" class="section-quill-editor" style="height: 250px;"></div>
                    <input type="hidden" name="section_contents[]" id="section_content_${index}" value="${content}">
                </div>
                
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px;">
                    <div class="form-group" style="margin-bottom: 0;">
                        <label>Video URL (YouTube embed)</label>
                        <input type="text" name="section_video_urls[]" class="form-control" placeholder="https://www.youtube.com/embed/..." value="${videoUrl}">
                    </div>
                    <div class="form-group" style="margin-bottom: 0;">
                        <label>Image</label>
                        <input type="file" name="section_images[]" class="form-control" accept="image/*" onchange="previewImage(this, 'sectionImagePreview_${index}')">
                        <div id="sectionImagePreview_${index}" style="margin-top: 8px;"></div>
                    </div>
                </div>
            </div>
        `;
        
        container.insertAdjacentHTML('beforeend', sectionHtml);
        
        // Initialize Quill for this section
        setTimeout(() => {
            const quill = createSectionQuill(`sectionEditor_${index}`, `section_content_${index}`);
            sectionQuills[index] = quill;
            if (quill && content) {
                quill.clipboard.dangerouslyPasteHTML(content);
            }
        }, 50);
        
        updateSectionNumbers();
    }
    
    function removeBlogSection(index) {
        const section = document.getElementById(`blogSection_${index}`);
        if (section) section.remove();
        sectionQuills[index] = null;
        updateSectionNumbers();
    }
    
    function moveSectionUp(index) {
        const section = document.getElementById(`blogSection_${index}`);
        const prev = section?.previousElementSibling;
        if (prev && prev.classList.contains('section-card')) {
            section.parentNode.insertBefore(section, prev);
            // Swap quills
            [sectionQuills[index], sectionQuills[index - 1]] = [sectionQuills[index - 1], sectionQuills[index]];
            updateSectionNumbers();
        }
    }
    
    function moveSectionDown(index) {
        const section = document.getElementById(`blogSection_${index}`);
        const next = section?.nextElementSibling;
        if (next && next.classList.contains('section-card')) {
            section.parentNode.insertBefore(next, section);
            // Swap quills
            [sectionQuills[index], sectionQuills[index + 1]] = [sectionQuills[index + 1], sectionQuills[index]];
            updateSectionNumbers();
        }
    }
    
    function updateSectionNumbers() {
        const sections = document.querySelectorAll('#blogSectionsContainer .section-card');
        sections.forEach((section, i) => {
            const numberEl = section.querySelector('.section-number');
            if (numberEl) numberEl.textContent = i + 1;
            // Update data attributes if needed
            section.id = `blogSection_${i}`;
        });
    }
    
    function resetBlogForm() {
        document.getElementById('blogForm').reset();
        document.getElementById('blogSlug').value = '';
        document.getElementById('blogSlug').dataset.auto = 'true';
        document.getElementById('blogDatePosted').value = '{{ now()->format('Y-m-d') }}';
        document.getElementById('blogReadingTime').value = '4';
        document.getElementById('blogImagePreview').innerHTML = '';
        document.getElementById('blogAiImagePreview').innerHTML = '';
        document.getElementById('blogSectionsContainer').innerHTML = '';
        sectionCounter = 0;
        sectionQuills.length = 0;
        if (quill) {
            quill.setContents([]);
            updateWordCount();
        }
    }
    
    // Initialize on DOM ready
    document.addEventListener('DOMContentLoaded', function() {
        initQuill();
        document.getElementById('blogSlug').dataset.auto = 'true';
    });
</script>