{{-- CMS Tab --}}
<div id="cmsTabSection" class="tab-content" style="display: block;">
    @include('admin.partials.stats-cards')
    
    <div class="cms-studio-grid">
        <div style="min-width: 0;">
            @include('admin.components.blog-form')
            @include('admin.components.blogs-table')
        </div>
        
        <div style="min-width: 0;">
            @include('admin.components.live-preview')
        </div>
    </div>
    <style>
        .cms-studio-grid {
            display: grid;
            grid-template-columns: minmax(0, 1fr) 440px;
            gap: 24px;
            align-items: start;
        }
        @media (max-width: 1260px) {
            .cms-studio-grid {
                grid-template-columns: minmax(0, 1fr);
            }
        }
    </style>
</div>

{{-- Analytics Tab --}}
<div id="analyticsTabSection" class="tab-content" style="display: none;">
    @include('admin.pages.analytics')
</div>

{{-- Courses Tab --}}
<div id="courseTabSection" class="tab-content" style="display: none;">
    @include('admin.pages.courses')
</div>

{{-- Scholarship & Industrial Training Tab --}}
<div id="trainingTabSection" class="tab-content" style="display: none;">
    @include('admin.pages.training')
</div>

{{-- Database Tab --}}
<div id="dbTabSection" class="tab-content" style="display: none;">
    @include('admin.pages.database')
</div>

{{-- Backups Tab --}}
<div id="backupTabSection" class="tab-content" style="display: none;">
    @include('admin.pages.backups')
</div>

{{-- Security Tab --}}
<div id="securityTabSection" class="tab-content" style="display: none;">
    @include('admin.pages.security')
</div>

{{-- Feedback Tab --}}
<div id="feedbackTabSection" class="tab-content" style="display: none;">
    @include('admin.pages.feedback')
</div>

@push('admin.scripts')
<script>
    // Blog filtering
    function filterBlogs() {
        const search = document.getElementById('blogSearch').value.toLowerCase();
        const statusFilter = document.getElementById('statusFilter').value;
        const categoryFilter = document.getElementById('categoryFilter').value;
        const container = document.getElementById('blogsTableBody');
        
        if (!window.allBlogsData) return;
        
        const filtered = window.allBlogsData.filter(blog => {
            const matchesSearch = blog.title.toLowerCase().includes(search) ||
                                blog.author.toLowerCase().includes(search) ||
                                (blog.tags || '').toLowerCase().includes(search) ||
                                blog.category.toLowerCase().includes(search);
            const matchesStatus = !statusFilter || blog.status === statusFilter;
            const matchesCategory = !categoryFilter || blog.category === categoryFilter;
            return matchesSearch && matchesStatus && matchesCategory;
        });
        
        renderBlogs(filtered);
    }
    
    function renderBlogs(blogs) {
        const container = document.getElementById('blogsTableBody');
        if (!container) return;
        
        if (blogs.length === 0) {
            container.innerHTML = `
                <div style="padding: 60px 20px; text-align: center; color: var(--text-muted);">
                    <i class="fa-solid fa-square-rss fa-3x" style="margin-bottom: 16px; opacity: 0.3;"></i>
                    <p style="font-size: 1rem;">No blog articles found</p>
                </div>
            `;
            return;
        }
        
        container.innerHTML = blogs.map(blog => `
            <div class="blog-row-item" id="blog-row-${blog.id}" data-blog='${JSON.stringify(blog).replace(/'/g, "&apos;")}'>
                <div style="display: flex; align-items: center; gap: 12px; flex: 1; min-width: 300px;">
                    <input type="checkbox" class="blog-checkbox" value="${blog.id}" onchange="updateBulkActions()" style="width: 18px; height: 18px; accent-color: var(--primary-color); cursor: pointer;">
                    ${blog.main_image ? `<img src="${'{{ asset("") }}'}${blog.main_image}" alt="" style="width: 50px; height: 50px; object-fit: cover; border-radius: 8px; border: 1px solid var(--border-color);">` : `<div style="width: 50px; height: 50px; border-radius: 8px; background: linear-gradient(135deg, #ea580c 0%, #f97316 100%); display: flex; align-items: center; justify-content: center; color: white; font-weight: 700; font-size: 1.2rem;"><i class="fa-solid fa-file-alt"></i></div>`}
                    <div>
                        <div class="blog-row-title" style="font-weight: 600; font-size: 0.92rem; color: var(--text-main); max-width: 300px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">${blog.title}</div>
                        <div style="font-size: 0.78rem; color: var(--text-muted); display: flex; align-items: center; gap: 8px; flex-wrap: wrap;">
                            <span class="blog-row-author"><i class="fa-solid fa-user"></i> ${blog.author}</span>
                            <span class="blog-row-category"><i class="fa-solid fa-folder"></i> ${blog.category}</span>
                            ${blog.tags ? `<span><i class="fa-solid fa-tags"></i> ${blog.tags.substring(0, 40)}${blog.tags.length > 40 ? '...' : ''}</span>` : ''}
                        </div>
                    </div>
                </div>
                <div style="display: flex; align-items: center; gap: 12px; flex-wrap: wrap;">
                    <span class="badge-views"><i class="fa-solid fa-eye"></i> ${blog.views.toLocaleString()}</span>
                    <span class="status-badge ${blog.status === 'published' ? 'status-published' : 'status-draft'}" id="status-badge-${blog.id}">
                        <i class="fa-solid ${blog.status === 'published' ? 'fa-circle-check' : 'fa-pen'}"></i> ${blog.status.charAt(0).toUpperCase() + blog.status.slice(1)}
                    </span>
                    <div style="display: flex; gap: 6px;">
                        <button type="button" class="tb-btn" onclick="openEditModal(${blog.id}, this)" title="Edit"><i class="fa-solid fa-pen"></i></button>
                        <button type="button" class="tb-btn" id="btn-status-${blog.id}" onclick="toggleBlogStatus(${blog.id}, '${blog.status}', this)" title="Toggle Status"><i class="fa-solid ${blog.status === 'published' ? 'fa-pause' : 'fa-play'}"></i></button>
                        <button type="button" class="tb-btn" onclick="openDeleteModal(${blog.id}, ${JSON.stringify(blog.title)}, this)" title="Delete" style="color: #ef4444; border-color: #fecaca;"><i class="fa-solid fa-trash"></i></button>
                    </div>
                </div>
            </div>
        `).join('');
    }
    
    // Toggle blog status via AJAX with instant feedback
    async function toggleBlogStatus(blogId, currentStatus, btnElement) {
        const newStatus = currentStatus === 'published' ? 'draft' : 'published';
        
        if (btnElement) setButtonLoading(btnElement, true);
        
        try {
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content || '';
            const response = await fetch('{{ admin_url("/blog/toggle-status") }}/' + blogId, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: JSON.stringify({ status: newStatus })
            });
            
            const data = await response.json().catch(() => null);
            
            if (response.ok && data && data.success) {
                const finalStatus = data.status || newStatus;
                showToast('success', 'Status Updated', data.message || `Blog status changed to ${finalStatus}`);
                
                // Update badge in DOM
                const badgeEl = document.getElementById('status-badge-' + blogId);
                if (badgeEl) {
                    const isPub = finalStatus === 'published';
                    badgeEl.className = `status-badge ${isPub ? 'status-published' : 'status-draft'}`;
                    badgeEl.innerHTML = `<i class="fa-solid ${isPub ? 'fa-circle-check' : 'fa-pen'}"></i> ${isPub ? 'Published' : 'Draft'}`;
                }
                
                // Update toggle button
                const btnEl = btnElement || document.getElementById('btn-status-' + blogId);
                if (btnEl) {
                    const isPub = finalStatus === 'published';
                    btnEl.setAttribute('onclick', `toggleBlogStatus(${blogId}, '${finalStatus}', this)`);
                    btnEl.innerHTML = `<i class="fa-solid fa-${isPub ? 'pause' : 'play'}"></i>`;
                }

                // Update memory cache
                if (window.allBlogsData) {
                    const item = window.allBlogsData.find(b => String(b.id) === String(blogId));
                    if (item) item.status = finalStatus;
                }
            } else {
                showToast('error', 'Error', data?.message || 'Failed to update status');
            }
        } catch (error) {
            showToast('error', 'Error', 'Failed to toggle status: ' + error.message);
        } finally {
            if (btnElement) setButtonLoading(btnElement, false);
        }
    }
    
    // Refresh preview when form changes
    let previewDebounce;
    document.addEventListener('input', function(e) {
        if (e.target.matches('#blogTitle, #blogExcerpt, #blogCategory, #blogTags, #blogAuthor, #blogReadingTime, #blogDatePosted')) {
            clearTimeout(previewDebounce);
            previewDebounce = setTimeout(() => {
                if (typeof updatePreviewContent === 'function') updatePreviewContent();
            }, 1000);
        }
    });
    
    // Initialize
    document.addEventListener('DOMContentLoaded', function() {
        // Check if we're editing a blog (edit_id in URL)
        const urlParams = new URLSearchParams(window.location.search);
        const editId = urlParams.get('edit_id');
        if (editId) {
            setTimeout(() => openEditModal(parseInt(editId)), 500);
        }
    });
</script>
@endpush