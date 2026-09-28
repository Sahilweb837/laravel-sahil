{{-- ============================================================
     EDIT BLOG MODAL COMPONENT (included in modals.blade.php)
     ============================================================ --}}
<div class="admin-modal-overlay" id="editBlogModal">
    <div class="admin-modal-box admin-modal-box-wide">
        <div class="modal-head">
            <h3><i class="fa-solid fa-pen-to-square" style="color: var(--primary-color);"></i> Edit Blog Article</h3>
            <button class="modal-close" onclick="closeEditModal()"><i class="fa-solid fa-xmark"></i></button>
        </div>
        <div class="modal-body">
            <form method="POST" id="editBlogForm" enctype="multipart/form-data" onsubmit="return handleEditSubmit(event)">
                @csrf
                <input type="hidden" name="blog_id" id="editBlogId">
                <input type="hidden" name="existing_image" id="editExistingImage">
                <input type="hidden" name="_method" value="PUT">
                
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                    <div>
                        <div class="form-group">
                            <label>Title <span style="color:var(--primary-color)">*</span></label>
                            <input type="text" name="title" id="editTitle" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label>Slug</label>
                            <input type="text" name="slug" id="editSlug" class="form-control" placeholder="auto-generated from title">
                        </div>
                        <div class="form-group">
                            <label>Excerpt <span style="color:var(--primary-color)">*</span></label>
                            <textarea name="excerpt" id="editExcerpt" class="form-control" rows="3" required></textarea>
                        </div>
                        <div class="form-group">
                            <label>Author</label>
                            <input type="text" name="author" id="editAuthor" class="form-control" value="Netcoder Admin">
                        </div>
                        <div class="form-group">
                            <label>Category</label>
                            <input type="text" name="category" id="editCategory" class="form-control" list="categoryList" placeholder="Select or type category">
                            <datalist id="categoryList">
                                @foreach($categoriesList as $cat)
                                    <option value="{{ $cat->name }}">{{ $cat->name }}</option>
                                @endforeach
                            </datalist>
                        </div>
                        <div class="form-group">
                            <label>Tags (comma separated)</label>
                            <input type="text" name="tags" id="editTags" class="form-control" placeholder="laravel, php, web development, tutorial">
                        </div>
                        <div class="form-group">
                            <label>Featured Image</label>
                            <input type="file" name="image" id="editImage" class="form-control" accept="image/*" onchange="previewImage(this, 'editImagePreview')">
                            <div id="editImagePreview" style="margin-top: 10px;"></div>
                        </div>
                        <div class="form-group">
                            <label>AI Generated Image URL (Optional)</label>
                            <input type="text" name="ai_generated_image" id="editAiImage" class="form-control" placeholder="https://..." onchange="previewAiImage(this)">
                            <div id="editAiImagePreview" style="margin-top: 10px;"></div>
                        </div>
                    </div>
                    <div>
                        <div class="form-group">
                            <label>Status</label>
                            <select name="status" id="editStatus" class="form-control">
                                <option value="published">Published</option>
                                <option value="draft">Draft</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Date Posted</label>
                            <input type="date" name="date_posted" id="editDatePosted" class="form-control">
                        </div>
                        <div class="form-group">
                            <label>Reading Time (minutes)</label>
                            <input type="number" name="reading_time" id="editReadingTime" class="form-control" min="1" max="60" value="4">
                        </div>
                        <div class="form-group">
                            <label>SEO Meta Title</label>
                            <input type="text" name="meta_title" id="editMetaTitle" class="form-control">
                        </div>
                        <div class="form-group">
                            <label>SEO Meta Description</label>
                            <textarea name="meta_description" id="editMetaDesc" class="form-control" rows="2"></textarea>
                        </div>
                        <div class="form-group">
                            <label>SEO Meta Keywords</label>
                            <input type="text" name="meta_keywords" id="editMetaKeywords" class="form-control">
                        </div>
                        <div class="form-group">
                            <label>Canonical URL</label>
                            <input type="text" name="canonical_url" id="editCanonicalUrl" class="form-control" placeholder="https://example.com/blog/...">
                        </div>
                        <div class="form-group">
                            <label>Open Graph Image</label>
                            <input type="text" name="og_image" id="editOgImage" class="form-control" placeholder="https://...">
                        </div>
                    </div>
                </div>
                
                <hr style="margin: 20px 0; border-color: var(--border-color);">
                <h4 style="font-family: 'Outfit', sans-serif; font-size: 1rem; font-weight: 700; margin-bottom: 16px;">Rich Content (Quill Editor)</h4>
                <div class="form-group" style="margin-bottom: 0;">
                    <div id="editQuillEditor" style="height: 300px;"></div>
                    <input type="hidden" name="content" id="editQuillContent">
                </div>
                
                <hr style="margin: 20px 0; border-color: var(--border-color);">
                
                {{-- Dynamic Sections Builder --}}
                <h4 style="font-family: 'Outfit', sans-serif; font-size: 1rem; font-weight: 700; margin-bottom: 16px; display: flex; align-items: center; gap: 10px;">
                    <i class="fa-solid fa-layer-group" style="color: var(--purple);"></i> Blog Sections (Optional)
                    <button type="button" class="btn-action-top ms-auto" style="padding: 6px 12px; font-size: 0.8rem;" onclick="addEditBlogSection()"><i class="fa-solid fa-plus"></i> Add Section</button>
                </h4>
                
                <div id="editBlogSectionsContainer" style="display: flex; flex-direction: column; gap: 16px;">
                    {{-- Sections will be added dynamically --}}
                </div>
                
                <div class="modal-foot">
                    <button type="button" class="btn-action-top" onclick="syncLivePreview(); openFullscreenPreview();"><i class="fa-solid fa-eye"></i> Live Preview</button>
                    <button type="button" class="btn-action-top" onclick="closeEditModal()"><i class="fa-solid fa-xmark"></i> Cancel</button>
                    <button type="submit" class="btn-publish" id="editSubmitBtn"><i class="fa-solid fa-save"></i> Update Article</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    let editQuill = null;
    
    function initEditQuill() {
        if (typeof Quill !== 'undefined' && !editQuill) {
            editQuill = new Quill('#editQuillEditor', {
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
                placeholder: 'Edit your blog content here...'
            });
            
            window.editQuill = editQuill;
            
            editQuill.on('text-change', function() {
                document.getElementById('editQuillContent').value = editQuill.root.innerHTML;
                if (typeof triggerDebouncedPreview === 'function') {
                    triggerDebouncedPreview();
                }
            });
        }
    }
    
    function populateEditModal(blogData) {
        document.getElementById('editBlogId').value = blogData.id;
        document.getElementById('editTitle').value = blogData.title || '';
        document.getElementById('editSlug').value = blogData.slug || '';
        document.getElementById('editExcerpt').value = blogData.excerpt || '';
        document.getElementById('editAuthor').value = blogData.author || '';
        document.getElementById('editCategory').value = blogData.category || '';
        document.getElementById('editTags').value = blogData.tags || '';
        document.getElementById('editStatus').value = blogData.status || 'published';
        document.getElementById('editDatePosted').value = blogData.date_posted ? String(blogData.date_posted).split(' ')[0] : '';
        document.getElementById('editReadingTime').value = blogData.reading_time || 4;
        document.getElementById('editMetaTitle').value = blogData.meta_title || '';
        document.getElementById('editMetaDesc').value = blogData.meta_description || '';
        document.getElementById('editMetaKeywords').value = blogData.meta_keywords || '';
        document.getElementById('editCanonicalUrl').value = blogData.canonical_url || '';
        document.getElementById('editOgImage').value = blogData.og_image || '';
        document.getElementById('editExistingImage').value = blogData.main_image || '';
        
        // Set image previews
        const imgPreview = document.getElementById('editImagePreview');
        const aiPreview = document.getElementById('editAiImagePreview');
        
        if (blogData.main_image) {
            const assetBase = '{{ asset("") }}';
            const fullImgUrl = blogData.main_image.startsWith('http') ? blogData.main_image : assetBase + blogData.main_image;
            imgPreview.innerHTML = '<img src="' + fullImgUrl + '" style="max-width: 200px; max-height: 150px; border-radius: 8px; border: 1px solid var(--border-color); object-fit: cover;">';
        } else {
            imgPreview.innerHTML = '';
        }
        if (aiPreview) aiPreview.innerHTML = '';
        
        // Set Quill content
        initEditQuill();
        if (editQuill) {
            editQuill.clipboard.dangerouslyPasteHTML(blogData.main_content || '');
            document.getElementById('editQuillContent').value = blogData.main_content || '';
        }
        
        // Update form action
        document.getElementById('editBlogForm').action = '/admin/blog/update/' + blogData.id;
        
        document.getElementById('editBlogModal').style.display = 'flex';
        document.body.style.overflow = 'hidden';
        
        // Load existing sections
        if (blogData.sections && blogData.sections.length > 0) {
            const container = document.getElementById('editBlogSectionsContainer');
            container.innerHTML = '';
            editSectionCounter = 0;
            editSectionQuills.length = 0;
            blogData.sections.forEach(sec => {
                addEditBlogSection({
                    title: sec.section_title || sec.title || '',
                    heading_type: sec.section_heading_type || sec.heading_type || 'h2',
                    content: sec.section_content || sec.content || '',
                    video_url: sec.section_video_url || sec.video_url || '',
                    image: sec.section_image || sec.image || ''
                });
            });
        } else {
            setTimeout(() => loadEditBlogSections(blogData.id), 50);
        }
    }

    async function openEditModal(blogId, btnElement) {
        if (btnElement) setButtonLoading(btnElement, true);
        
        try {
            initEditQuill();
            
            // 1. Try finding in memory cache
            let blogData = window.allBlogsData?.find(b => String(b.id) === String(blogId));
            
            if (blogData) {
                populateEditModal(blogData);
                return;
            }
            
            // 2. Fallback: fetch from API
            showToast('info', 'Loading Article', 'Fetching blog data for edit...');
            const res = await fetch('/admin/blog/data/' + blogId, {
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                }
            });
            const data = await res.json();
            if (data.success && data.blog) {
                if (!window.allBlogsData) window.allBlogsData = [];
                window.allBlogsData.push(data.blog);
                populateEditModal(data.blog);
                return;
            }

            showToast('error', 'Error', 'Blog data not found for article #' + blogId);
        } catch (err) {
            console.error('Error fetching blog data:', err);
            showToast('error', 'Error', 'Failed to load blog: ' + err.message);
        } finally {
            if (btnElement) setButtonLoading(btnElement, false);
        }
    }
    
    function closeEditModal() {
        document.getElementById('editBlogModal').style.display = 'none';
        document.body.style.overflow = '';
    }
    
    async function handleEditSubmit(event) {
        event.preventDefault();
        const form = event.target;
        const btn = document.getElementById('editSubmitBtn');
        const formData = new FormData(form);
        const blogId = document.getElementById('editBlogId')?.value;
        
        // Update main quill content
        if (editQuill) {
            const mainHtml = editQuill.root.innerHTML;
            formData.set('content', mainHtml);
            document.getElementById('editQuillContent').value = mainHtml;
        }
        
        // Update all section quill contents
        document.querySelectorAll('#editBlogSectionsContainer .section-quill-editor').forEach((editor, index) => {
            if (editor._quill) {
                const hiddenInput = document.getElementById(`edit_section_content_${index}`);
                if (hiddenInput) {
                    hiddenInput.value = editor._quill.root.innerHTML;
                }
            }
        });
        
        setButtonLoading(btn, true);
        
        try {
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content 
                || form.querySelector('input[name="_token"]')?.value || '';
            const targetUrl = '/admin/blog/update/' + blogId;
            const response = await fetch(targetUrl, {
                method: 'POST',
                body: formData,
                headers: {
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                }
            });
            
            const data = await response.json().catch(() => null);

            if (response.ok && data && data.success) {
                showToast('success', 'Article Updated', data.message || 'Blog article updated successfully!');
                closeEditModal();

                // Live DOM and in-memory update
                const updatedObj = data.blog || {
                    id: blogId,
                    title: formData.get('title'),
                    author: formData.get('author'),
                    category: formData.get('category'),
                    status: formData.get('status'),
                    tags: formData.get('tags')
                };
                updateTableRowAfterEdit(blogId, updatedObj);

                // Reload after delay only if new image file was uploaded
                if (form.querySelector('input[name="image"]')?.files?.length > 0) {
                    setTimeout(() => location.reload(), 1200);
                }
            } else if (response.redirected) {
                window.location.href = response.url;
            } else {
                const errMsg = data?.message || data?.error || 'Failed to update blog article';
                showToast('error', 'Update Failed', errMsg);
            }
        } catch (error) {
            showToast('error', 'Error', 'Failed to update blog: ' + error.message);
        } finally {
            setButtonLoading(btn, false);
        }
        
        return false;
    }

    function updateTableRowAfterEdit(blogId, updatedData) {
        const row = document.getElementById('blog-row-' + blogId);
        
        // Update cache
        if (window.allBlogsData) {
            const idx = window.allBlogsData.findIndex(b => String(b.id) === String(blogId));
            if (idx !== -1) {
                window.allBlogsData[idx] = { ...window.allBlogsData[idx], ...updatedData };
            }
        }

        if (!row) return;

        // Title
        const titleEl = row.querySelector('.blog-row-title');
        if (titleEl && updatedData.title) titleEl.textContent = updatedData.title;

        // Author
        const authorEl = row.querySelector('.blog-row-author');
        if (authorEl && updatedData.author) authorEl.innerHTML = `<i class="fa-solid fa-user"></i> ${escapeHtml(updatedData.author)}`;

        // Category
        const catEl = row.querySelector('.blog-row-category');
        if (catEl && updatedData.category) catEl.innerHTML = `<i class="fa-solid fa-folder"></i> ${escapeHtml(updatedData.category)}`;

        // Status badge
        const badgeEl = document.getElementById('status-badge-' + blogId);
        if (badgeEl && updatedData.status) {
            const isPub = updatedData.status === 'published';
            badgeEl.className = `status-badge ${isPub ? 'status-published' : 'status-draft'}`;
            badgeEl.innerHTML = `<i class="fa-solid ${isPub ? 'fa-circle-check' : 'fa-pen'}"></i> ${isPub ? 'Published' : 'Draft'}`;
        }

        // Status button
        const statusBtn = document.getElementById('btn-status-' + blogId);
        if (statusBtn && updatedData.status) {
            const isPub = updatedData.status === 'published';
            statusBtn.setAttribute('onclick', `toggleBlogStatus(${blogId}, '${updatedData.status}', this)`);
            statusBtn.innerHTML = `<i class="fa-solid fa-${isPub ? 'pause' : 'play'}"></i>`;
        }

        // Highlight updated row
        row.classList.remove('row-updated');
        void row.offsetWidth; // trigger reflow
        row.classList.add('row-updated');
    }
    
    // ============================================
    // Dynamic Sections Manager for Edit Modal
    // ============================================
    let editSectionCounter = 0;
    const editSectionQuills = [];
    
    function createEditSectionQuill(editorId, hiddenInputId) {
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
            placeholder: 'Edit section content...'
        });
        quill.on('text-change', function() {
            const hiddenInput = document.getElementById(hiddenInputId);
            if (hiddenInput) hiddenInput.value = quill.root.innerHTML;
        });
        return quill;
    }
    
    function addEditBlogSection(sectionData = null) {
        const container = document.getElementById('editBlogSectionsContainer');
        const index = editSectionCounter++;
        const sectionId = `editBlogSection_${index}`;
        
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
                        <button type="button" class="tb-btn" onclick="moveEditSectionUp(${index})" title="Move Up"><i class="fa-solid fa-arrow-up"></i></button>
                        <button type="button" class="tb-btn" onclick="moveEditSectionDown(${index})" title="Move Down"><i class="fa-solid fa-arrow-down"></i></button>
                        <button type="button" class="tb-btn" onclick="removeEditBlogSection(${index})" title="Remove" style="color: #ef4444; border-color: #fecaca;"><i class="fa-solid fa-trash"></i></button>
                    </div>
                </div>
                
                <div class="form-group" style="margin-bottom: 12px;">
                    <label>Rich Content</label>
                    <div id="editSectionEditor_${index}" class="section-quill-editor" style="height: 250px;"></div>
                    <input type="hidden" name="section_contents[]" id="edit_section_content_${index}" value="${content}">
                </div>
                
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px;">
                    <div class="form-group" style="margin-bottom: 0;">
                        <label>Video URL (YouTube embed)</label>
                        <input type="text" name="section_video_urls[]" class="form-control" placeholder="https://www.youtube.com/embed/..." value="${videoUrl}">
                    </div>
                    <div class="form-group" style="margin-bottom: 0;">
                        <label>Image</label>
                        <input type="file" name="section_images[]" class="form-control" accept="image/*" onchange="previewImage(this, 'editSectionImagePreview_${index}')">
                        <div id="editSectionImagePreview_${index}" style="margin-top: 8px;"></div>
                    </div>
                </div>
            </div>
        `;
        
        container.insertAdjacentHTML('beforeend', sectionHtml);
        
        // Initialize Quill for this section
        setTimeout(() => {
            const quill = createEditSectionQuill(`editSectionEditor_${index}`, `edit_section_content_${index}`);
            editSectionQuills[index] = quill;
            if (quill && content) {
                quill.clipboard.dangerouslyPasteHTML(content);
            }
        }, 50);
        
        updateEditSectionNumbers();
    }
    
    function removeEditBlogSection(index) {
        const section = document.getElementById(`editBlogSection_${index}`);
        if (section) section.remove();
        editSectionQuills[index] = null;
        updateEditSectionNumbers();
    }
    
    function moveEditSectionUp(index) {
        const section = document.getElementById(`editBlogSection_${index}`);
        const prev = section?.previousElementSibling;
        if (prev && prev.classList.contains('section-card')) {
            section.parentNode.insertBefore(section, prev);
            [editSectionQuills[index], editSectionQuills[index - 1]] = [editSectionQuills[index - 1], editSectionQuills[index]];
            updateEditSectionNumbers();
        }
    }
    
    function moveEditSectionDown(index) {
        const section = document.getElementById(`editBlogSection_${index}`);
        const next = section?.nextElementSibling;
        if (next && next.classList.contains('section-card')) {
            section.parentNode.insertBefore(next, section);
            [editSectionQuills[index], editSectionQuills[index + 1]] = [editSectionQuills[index + 1], editSectionQuills[index]];
            updateEditSectionNumbers();
        }
    }
    
    function updateEditSectionNumbers() {
        const sections = document.querySelectorAll('#editBlogSectionsContainer .section-card');
        sections.forEach((section, i) => {
            const numberEl = section.querySelector('.section-number');
            if (numberEl) numberEl.textContent = i + 1;
            section.id = `editBlogSection_${i}`;
        });
    }
    
    // Load existing sections when opening edit modal
    function loadEditBlogSections(blogId) {
        // Fetch sections from server
        fetch('/admin/blog/sections/' + blogId)
            .then(response => response.json())
            .then(data => {
                if (data.success && data.sections) {
                    // Clear existing
                    document.getElementById('editBlogSectionsContainer').innerHTML = '';
                    editSectionCounter = 0;
                    editSectionQuills.length = 0;
                    
                    // Add each section
                    data.sections.forEach(section => {
                        addEditBlogSection({
                            title: section.section_title,
                            heading_type: section.section_heading_type || 'h2',
                            content: section.section_content,
                            video_url: section.section_video_url || '',
                            image: section.section_image || ''
                        });
                    });
                }
            })
            .catch(err => console.error('Failed to load sections:', err));
    }
    
    // Initialize on DOM ready
    document.addEventListener('DOMContentLoaded', function() {
        initEditQuill();
    });
</script>