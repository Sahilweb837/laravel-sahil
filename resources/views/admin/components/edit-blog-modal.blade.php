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
                <h4 style="font-family: 'Outfit', sans-serif; font-size: 1rem; font-weight: 700; margin-bottom: 10px;">Rich Article &amp; Table Editor</h4>
                <div class="editor-top-bar" style="background: #f8fafc; border: 1.5px solid #cbd5e1; border-bottom: none; border-radius: 10px 10px 0 0; padding: 8px 12px; display: flex; align-items: center; gap: 6px; flex-wrap: wrap;">
                    <span style="font-size: 0.74rem; font-weight: 700; color: #64748b; margin-right: 4px; text-transform: uppercase;">Quick Blocks:</span>
                    <button type="button" class="tb-btn" onclick="openNcTableModal('editQuillEditor')" title="Manual & Dummy Table Creator" style="font-size: 0.78rem; padding: 5px 10px; background: #fff7ed; border-color: #fdba74; color: #c2410c; font-weight: 700;">
                        <i class="fa-solid fa-table"></i> Manual / Dummy Table
                    </button>
                    <button type="button" class="tb-btn" onclick="insertQuillSnippet('takeaways', 'editQuillEditor')" style="font-size: 0.78rem; padding: 4px 8px;">
                        <i class="fa-solid fa-thumbtack" style="color: #3b82f6;"></i> Takeaways
                    </button>
                    <button type="button" class="tb-btn" onclick="insertQuillSnippet('tip', 'editQuillEditor')" style="font-size: 0.78rem; padding: 4px 8px;">
                        <i class="fa-solid fa-lightbulb" style="color: #10b981;"></i> Pro Tip
                    </button>
                    <button type="button" class="tb-btn" onclick="insertQuillSnippet('note', 'editQuillEditor')" style="font-size: 0.78rem; padding: 4px 8px;">
                        <i class="fa-solid fa-triangle-exclamation" style="color: #f59e0b;"></i> Warning
                    </button>
                    <button type="button" class="tb-btn" onclick="insertQuillSnippet('cta', 'editQuillEditor')" style="font-size: 0.78rem; padding: 4px 8px;">
                        <i class="fa-solid fa-bullhorn" style="color: #ff5532;"></i> Course CTA
                    </button>
                    <button type="button" class="tb-btn" onclick="insertQuillSnippet('code', 'editQuillEditor')" style="font-size: 0.78rem; padding: 4px 8px;">
                        <i class="fa-solid fa-code" style="color: #0f172a;"></i> Code
                    </button>
                </div>
                <div class="form-group" style="margin-bottom: 0;">
                    <div id="editQuillEditor" style="height: 320px;"></div>
                    <input type="hidden" name="content" id="editQuillContent">
                </div>
                
                <hr style="margin: 20px 0; border-color: var(--border-color);">
                
                {{-- Dynamic Sections Builder --}}
                <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 16px; flex-wrap: wrap; gap: 10px;">
                    <h4 style="font-family: 'Outfit', sans-serif; font-size: 1rem; font-weight: 700; margin: 0; display: flex; align-items: center; gap: 10px;">
                        <i class="fa-solid fa-layer-group" style="color: var(--purple);"></i> Multi-Part Sections (Optional)
                    </h4>
                    <div style="display: flex; gap: 8px; flex-wrap: wrap;">
                        <button type="button" class="btn-action-top" style="padding: 6px 12px; font-size: 0.8rem; background: #fff7ed; border-color: #fdba74; color: #c2410c;" onclick="addEditDataGridSection()"><i class="fa-solid fa-table"></i> Add Data Grid Section</button>
                        <button type="button" class="btn-action-top" style="padding: 6px 12px; font-size: 0.8rem;" onclick="addEditBlogSection()"><i class="fa-solid fa-plus"></i> Add Section</button>
                    </div>
                </div>
                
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

    function escapeEditAttr(str) {
        return String(str ?? '')
            .replace(/&/g, '&amp;')
            .replace(/"/g, '&quot;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;');
    }

    function initEditQuill() {
        if (typeof NetcoderRichEditor !== 'undefined' && !editQuill) {
            editQuill = new NetcoderRichEditor('#editQuillEditor', {
                key: 'editQuillEditor',
                placeholder: 'Edit your blog content here... Click any table cell directly to type or use Manual / Dummy Table.'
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
            imgPreview.innerHTML = '<img src="' + fullImgUrl + '" alt="Blog image preview" style="max-width: 200px; max-height: 150px; border-radius: 8px; border: 1px solid var(--border-color); object-fit: cover;">';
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
        document.getElementById('editBlogForm').action = '{{ admin_url('/blog/update') }}/' + blogData.id;

        const editModalEl = document.getElementById('editBlogModal');
        editModalEl.classList.add('active');
        editModalEl.style.display = 'flex';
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
            const res = await fetch('{{ admin_url('/blog/data') }}/' + blogId, {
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
        const editModalEl = document.getElementById('editBlogModal');
        editModalEl.classList.remove('active');
        editModalEl.style.display = 'none';
        document.body.style.overflow = '';
    }
    
    async function handleEditSubmit(event) {
        event.preventDefault();
        const form = event.target;
        const btn = document.getElementById('editSubmitBtn');
        const blogId = document.getElementById('editBlogId')?.value;

        // Sync main editor content
        if (editQuill) {
            document.getElementById('editQuillContent').value = editQuill.root.innerHTML;
        }

        // Sync all dynamic sections reliably in DOM order before creating FormData
        document.querySelectorAll('#editBlogSectionsContainer .section-card').forEach(card => {
            const editorHost = card.querySelector('.section-quill-editor');
            const hiddenInput = card.querySelector('.section-content-input');
            if (editorHost && editorHost._editor && hiddenInput) {
                hiddenInput.value = editorHost._editor.root.innerHTML;
            }
        });

        const formData = new FormData(form);
        
        setButtonLoading(btn, true);
        
        try {
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content 
                || form.querySelector('input[name="_token"]')?.value || '';
            const targetUrl = '{{ admin_url('/blog/update') }}/' + blogId;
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
        if (typeof NetcoderRichEditor === 'undefined') return null;
        const ed = new NetcoderRichEditor(`#${editorId}`, {
            key: editorId,
            compact: true,
            placeholder: 'Edit section content (supports headings, lists, and editable tables)...'
        });
        const host = document.getElementById(editorId);
        if (host) host._editor = ed;
        ed.on('text-change', function() {
            const hiddenInput = document.getElementById(hiddenInputId);
            if (hiddenInput) hiddenInput.value = ed.root.innerHTML;
        });
        return ed;
    }
    
    function addEditBlogSection(sectionData = null) {
        const container = document.getElementById('editBlogSectionsContainer');
        const index = editSectionCounter++;
        const sectionId = `editBlogSection_${index}`;
        
        const rawTitle = (sectionData?.title || '').replace(/<\/?h[1-6][^>]*>/gi, '');
        const headingType = sectionData?.heading_type || 'h2';
        const content = sectionData?.content || '';
        const videoUrl = sectionData?.video_url || '';
        const image = sectionData?.image || '';
        
        const sectionHtml = `
            <div id="${sectionId}" class="section-card" style="background: #f8fafc; border: 1px solid var(--border-color); border-radius: 12px; padding: 16px; position: relative;">
                <div class="section-header" style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 12px; gap: 12px; flex-wrap: wrap;">
                    <div style="display: flex; align-items: center; gap: 12px; flex-wrap: wrap; flex: 1;">
                        <span class="section-number" style="background: var(--primary-gradient); color: white; width: 28px; height: 28px; border-radius: 6px; display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: 0.8rem;">${index + 1}</span>
                        <input type="text" name="section_titles[]" class="form-control" style="flex: 1; min-width: 200px; max-width: 400px;" placeholder="Section Title" value="${escapeEditAttr(rawTitle)}" required>
                        <select name="section_heading_types[]" class="form-control" style="width: auto; min-width: 100px;">
                            <option value="h2" ${headingType === 'h2' ? 'selected' : ''}>H2</option>
                            <option value="h3" ${headingType === 'h3' ? 'selected' : ''}>H3</option>
                            <option value="h4" ${headingType === 'h4' ? 'selected' : ''}>H4</option>
                        </select>
                    </div>
                    <div style="display: flex; gap: 6px;">
                        <button type="button" class="tb-btn" onclick="moveEditSectionUp(this)" title="Move Up"><i class="fa-solid fa-arrow-up"></i></button>
                        <button type="button" class="tb-btn" onclick="moveEditSectionDown(this)" title="Move Down"><i class="fa-solid fa-arrow-down"></i></button>
                        <button type="button" class="tb-btn" onclick="removeEditBlogSection(this)" title="Remove" style="color: #ef4444; border-color: #fecaca;"><i class="fa-solid fa-trash"></i></button>
                    </div>
                </div>
                
                <div class="form-group" style="margin-bottom: 12px;">
                    <div style="display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 8px; margin-bottom: 6px;">
                        <label style="margin: 0;">Section Body Content</label>
                        <div style="display: flex; gap: 5px; flex-wrap: wrap;">
                            <button type="button" class="tb-btn" onclick="openNcTableModal('editSectionEditor_${index}')" style="font-size: 0.75rem; padding: 3px 9px; background: #fff7ed; border-color: #fdba74; color: #c2410c; font-weight: 700;">
                                <i class="fa-solid fa-table"></i> Manual / Dummy Data Grid Table
                            </button>
                            <button type="button" class="tb-btn" onclick="insertQuillSnippet('takeaways', 'editSectionEditor_${index}')" style="font-size: 0.74rem; padding: 3px 8px;">
                                <i class="fa-solid fa-thumbtack" style="color: #3b82f6;"></i> Takeaways
                            </button>
                            <button type="button" class="tb-btn" onclick="insertQuillSnippet('tip', 'editSectionEditor_${index}')" style="font-size: 0.74rem; padding: 3px 8px;">
                                <i class="fa-solid fa-lightbulb" style="color: #10b981;"></i> Pro Tip
                            </button>
                            <button type="button" class="tb-btn" onclick="insertQuillSnippet('code', 'editSectionEditor_${index}')" style="font-size: 0.74rem; padding: 3px 8px;">
                                <i class="fa-solid fa-code" style="color: #0f172a;"></i> Code
                            </button>
                        </div>
                    </div>
                    <div id="editSectionEditor_${index}" class="section-quill-editor" style="height: 250px;"></div>
                    <input type="hidden" name="section_contents[]" class="section-content-input" id="edit_section_content_${index}">
                    <input type="hidden" name="existing_section_images[]" value="${escapeEditAttr(image)}">
                </div>
                
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px;">
                    <div class="form-group" style="margin-bottom: 0;">
                        <label>Video URL (YouTube embed)</label>
                        <input type="text" name="section_video_urls[]" class="form-control" placeholder="https://www.youtube.com/embed/..." value="${escapeEditAttr(videoUrl)}">
                    </div>
                    <div class="form-group" style="margin-bottom: 0;">
                        <label>Image ${image ? '<span style="color:#059669; font-weight:600;">(Current preserved unless replaced)</span>' : ''}</label>
                        <input type="file" name="section_images[]" class="form-control" accept="image/*" onchange="previewImage(this, 'editSectionImagePreview_${index}')">
                        <div id="editSectionImagePreview_${index}" style="margin-top: 8px;"></div>
                    </div>
                </div>
            </div>
        `;
        
        container.insertAdjacentHTML('beforeend', sectionHtml);
        
        const ed = createEditSectionQuill(`editSectionEditor_${index}`, `edit_section_content_${index}`);
        editSectionQuills[index] = ed;
        if (ed && content) {
            ed.clipboard.dangerouslyPasteHTML(content);
            const inp = document.getElementById(`edit_section_content_${index}`);
            if (inp) inp.value = ed.root.innerHTML;
        }
        
        updateEditSectionNumbers();
        return `editSectionEditor_${index}`;
    }

    function addEditDataGridSection() {
        const editorKey = addEditBlogSection({
            title: 'Structured Comparison & Data Grid',
            heading_type: 'h2',
            content: ''
        });
        if (editorKey && typeof openNcTableModal === 'function') {
            openNcTableModal(editorKey);
        }
    }
    
    function removeEditBlogSection(target) {
        const section = typeof target === 'number'
            ? document.getElementById(`editBlogSection_${target}`)
            : target?.closest('.section-card');
        if (section) section.remove();
        updateEditSectionNumbers();
    }
    
    function moveEditSectionUp(target) {
        const section = typeof target === 'number'
            ? document.getElementById(`editBlogSection_${target}`)
            : target?.closest('.section-card');
        const prev = section?.previousElementSibling;
        if (prev && prev.classList.contains('section-card')) {
            section.parentNode.insertBefore(section, prev);
            updateEditSectionNumbers();
        }
    }
    
    function moveEditSectionDown(target) {
        const section = typeof target === 'number'
            ? document.getElementById(`editBlogSection_${target}`)
            : target?.closest('.section-card');
        const next = section?.nextElementSibling;
        if (next && next.classList.contains('section-card')) {
            section.parentNode.insertBefore(next, section);
            updateEditSectionNumbers();
        }
    }
    
    function updateEditSectionNumbers() {
        const sections = document.querySelectorAll('#editBlogSectionsContainer .section-card');
        sections.forEach((section, i) => {
            const numberEl = section.querySelector('.section-number');
            if (numberEl) numberEl.textContent = i + 1;
        });
    }
    
    // Load existing sections when opening edit modal
    function loadEditBlogSections(blogId) {
        // Fetch sections from server
        fetch('{{ admin_url('/blog/sections') }}/' + blogId)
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