{{-- ============================================================
     DELETE BLOG MODAL COMPONENT (included in modals.blade.php)
     ============================================================ --}}
<div class="admin-modal-overlay" id="deleteModal">
    <div class="admin-modal-box">
        <div class="modal-head">
            <h3><i class="fa-solid fa-triangle-exclamation" style="color: #ef4444;"></i> Confirm Deletion</h3>
            <button class="modal-close" onclick="closeDeleteModal()"><i class="fa-solid fa-xmark"></i></button>
        </div>
        <div class="modal-body">
            <p style="margin-bottom: 16px;">Are you sure you want to delete this blog article? This action cannot be undone.</p>
            <div id="deleteBlogInfo" style="background: #f8fafc; border: 1px solid var(--border-color); border-radius: 10px; padding: 16px; margin-bottom: 16px;">
                <div style="font-weight: 700; font-size: 1rem; color: var(--text-main);" id="deleteBlogTitle"></div>
                <div style="font-size: 0.85rem; color: var(--text-muted); margin-top: 4px;" id="deleteBlogMeta"></div>
            </div>
            <form method="POST" id="deleteForm" onsubmit="return handleDeleteSubmit(event)">
                @csrf
                <input type="hidden" name="blog_id" id="deleteBlogId">
                <input type="hidden" name="_method" value="DELETE">
                <div class="modal-foot">
                    <button type="button" class="btn-action-top" onclick="closeDeleteModal()"><i class="fa-solid fa-xmark"></i> Cancel</button>
                    <button type="submit" class="btn-publish" style="background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);" id="deleteSubmitBtn"><i class="fa-solid fa-trash"></i> Delete Permanently</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- BULK DELETE MODAL --}}
<div class="admin-modal-overlay" id="bulkDeleteModal">
    <div class="admin-modal-box">
        <div class="modal-head">
            <h3><i class="fa-solid fa-trash" style="color: #ef4444;"></i> Bulk Delete Blogs</h3>
            <button class="modal-close" onclick="closeBulkDeleteModal()"><i class="fa-solid fa-xmark"></i></button>
        </div>
        <div class="modal-body">
            <p style="margin-bottom: 16px; color: var(--text-muted);">You have selected <strong id="bulkCount">0</strong> blog(s) for deletion.</p>
            <form method="POST" action="/admin/blog/bulk-delete" id="bulkDeleteForm" onsubmit="return handleBulkDeleteSubmit(event)">
                @csrf
                <input type="hidden" name="blog_ids" id="bulkDeleteIds">
                <div class="modal-foot">
                    <button type="button" class="btn-action-top" onclick="closeBulkDeleteModal()"><i class="fa-solid fa-xmark"></i> Cancel</button>
                    <button type="submit" class="btn-publish" style="background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);"><i class="fa-solid fa-trash"></i> Delete Selected</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- DELETE ALL MODAL --}}
<div class="admin-modal-overlay" id="deleteAllModal">
    <div class="admin-modal-box">
        <div class="modal-head">
            <h3><i class="fa-solid fa-skull-crossbones" style="color: #ef4444;"></i> Delete ALL Blogs</h3>
            <button class="modal-close" onclick="closeDeleteAllModal()"><i class="fa-solid fa-xmark"></i></button>
        </div>
        <div class="modal-body">
            <div style="background: #fef2f2; border: 2px solid #fecaca; border-radius: 12px; padding: 20px; margin-bottom: 20px;">
                <h4 style="color: #991b1b; font-size: 1rem; margin-bottom: 10px;"><i class="fa-solid fa-triangle-exclamation"></i> DANGER ZONE</h4>
                <p style="color: #7f1d1d; line-height: 1.6;">This will <strong>permanently delete ALL blog articles</strong>, their sections, and associated data. This action is <strong>irreversible</strong>.</p>
                <p style="color: #7f1d1d; margin-top: 10px;">Total blogs to be deleted: <strong id="totalBlogsCount">{{ $blogs->count() }}</strong></p>
            </div>
            <form method="POST" action="/admin/blog/bulk-delete" id="deleteAllForm" onsubmit="return handleDeleteAllSubmit(event)">
                @csrf
                <input type="hidden" name="delete_all" value="1">
                <div style="margin-bottom: 16px;">
                    <label style="display: flex; align-items: center; gap: 10px; cursor: pointer;">
                        <input type="checkbox" name="confirm_delete_all" id="confirmDeleteAll" required style="width: 18px; height: 18px; accent-color: #ef4444;">
                        <span style="font-weight: 600; color: var(--text-main);">I understand this will permanently delete ALL blogs and cannot be undone</span>
                    </label>
                </div>
                <div class="modal-foot">
                    <button type="button" class="btn-action-top" onclick="closeDeleteAllModal()"><i class="fa-solid fa-xmark"></i> Cancel</button>
                    <button type="submit" class="btn-publish" style="background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);" disabled id="deleteAllSubmitBtn"><i class="fa-solid fa-skull-crossbones"></i> DELETE ALL BLOGS</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    function removeTableRowSmoothly(blogId) {
        if (window.allBlogsData) {
            window.allBlogsData = window.allBlogsData.filter(b => String(b.id) !== String(blogId));
        }
        const row = document.getElementById('blog-row-' + blogId);
        if (row) {
            row.classList.add('row-deleting');
            setTimeout(() => {
                row.remove();
                const container = document.getElementById('blogsTableBody');
                const remaining = container?.querySelectorAll('.blog-row-item');
                if (container && (!remaining || remaining.length === 0)) {
                    container.innerHTML = `
                        <div style="padding: 60px 20px; text-align: center; color: var(--text-muted);">
                            <i class="fa-solid fa-square-rss fa-3x" style="margin-bottom: 16px; opacity: 0.3;"></i>
                            <p style="font-size: 1rem;">No blog articles found</p>
                            <p style="font-size: 0.85rem; margin-top: 8px;">Create your first article using the AI Studio or manual editor</p>
                        </div>
                    `;
                }
            }, 360);
        }
    }

    function openDeleteModal(blogId, title, btnElement) {
        const blogData = window.allBlogsData?.find(b => String(b.id) === String(blogId));
        document.getElementById('deleteBlogId').value = blogId;
        document.getElementById('deleteBlogTitle').textContent = title || blogData?.title || 'This article';
        document.getElementById('deleteBlogMeta').textContent = blogData 
            ? `Status: ${blogData.status} | Category: ${blogData.category} | Views: ${blogData.views}` 
            : '';
        document.getElementById('deleteForm').action = '/admin/blog/delete/' + blogId;
        document.getElementById('deleteModal').style.display = 'flex';
        document.body.style.overflow = 'hidden';
    }
    
    function closeDeleteModal() {
        document.getElementById('deleteModal').style.display = 'none';
        document.body.style.overflow = '';
    }
    
    async function handleDeleteSubmit(event) {
        event.preventDefault();
        const form = event.target;
        const btn = document.getElementById('deleteSubmitBtn');
        const formData = new FormData(form);
        const blogId = document.getElementById('deleteBlogId')?.value;
        
        setButtonLoading(btn, true);
        
        try {
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content 
                || form.querySelector('input[name="_token"]')?.value || '';
            const targetUrl = '/admin/blog/delete/' + blogId;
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
                showToast('success', 'Article Deleted', data.message || 'Blog article deleted successfully!');
                closeDeleteModal();
                if (blogId) {
                    removeTableRowSmoothly(blogId);
                }
            } else if (response.redirected) {
                window.location.href = response.url;
            } else {
                const errMsg = data?.message || data?.error || 'Failed to delete blog article';
                showToast('error', 'Delete Failed', errMsg);
            }
        } catch (error) {
            console.error('Delete error, falling back to form submit:', error);
            showToast('info', 'Processing...', 'Completing deletion via standard submit...');
            form.submit();
        } finally {
            setButtonLoading(btn, false);
        }
        
        return false;
    }
    
    function updateBulkActions() {
        const checkboxes = document.querySelectorAll('.blog-checkbox:checked');
        const count = checkboxes.length;
        const countEl = document.getElementById('bulkCount');
        if (countEl) countEl.textContent = count;
    }
    
    function openBulkDeleteModal() {
        const checkboxes = document.querySelectorAll('.blog-checkbox:checked');
        if (checkboxes.length === 0) {
            showToast('warning', 'No Selection', 'Please select at least one blog to delete');
            return;
        }
        const ids = Array.from(checkboxes).map(cb => cb.value).join(',');
        document.getElementById('bulkDeleteIds').value = ids;
        document.getElementById('bulkCount').textContent = checkboxes.length;
        document.getElementById('bulkDeleteModal').style.display = 'flex';
        document.body.style.overflow = 'hidden';
    }
    
    function closeBulkDeleteModal() {
        document.getElementById('bulkDeleteModal').style.display = 'none';
        document.body.style.overflow = '';
    }
    
    async function handleBulkDeleteSubmit(event) {
        event.preventDefault();
        const form = event.target;
        const btn = form.querySelector('button[type="submit"]');
        const formData = new FormData(form);
        const idsStr = document.getElementById('bulkDeleteIds')?.value || '';
        const ids = idsStr.split(',').map(s => s.trim()).filter(Boolean);
        
        setButtonLoading(btn, true);
        
        try {
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content 
                || form.querySelector('input[name="_token"]')?.value || '';
            const targetUrl = '/admin/blog/bulk-delete';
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
                showToast('success', 'Bulk Delete Completed', data.message || 'Selected blogs deleted successfully!');
                closeBulkDeleteModal();
                ids.forEach(id => removeTableRowSmoothly(id));
            } else if (response.redirected) {
                window.location.href = response.url;
            } else {
                const errMsg = data?.message || data?.error || 'Failed to delete selected blogs';
                showToast('error', 'Bulk Delete Failed', errMsg);
            }
        } catch (error) {
            showToast('error', 'Error', 'Failed to delete: ' + error.message);
        } finally {
            setButtonLoading(btn, false);
        }
        
        return false;
    }
    
    function openDeleteAllModal() {
        document.getElementById('deleteAllModal').style.display = 'flex';
        document.body.style.overflow = 'hidden';
    }
    
    function closeDeleteAllModal() {
        document.getElementById('deleteAllModal').style.display = 'none';
        document.body.style.overflow = '';
    }
    
    document.getElementById('confirmDeleteAll')?.addEventListener('change', function() {
        document.getElementById('deleteAllSubmitBtn').disabled = !this.checked;
    });
    
    async function handleDeleteAllSubmit(event) {
        event.preventDefault();
        const form = event.target;
        const btn = document.getElementById('deleteAllSubmitBtn');
        const formData = new FormData(form);
        
        setButtonLoading(btn, true);
        
        try {
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content 
                || form.querySelector('input[name="_token"]')?.value || '';
            const targetUrl = '/admin/blog/bulk-delete';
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
                showToast('success', 'All Blogs Wiped', data.message || 'All blog articles have been permanently deleted.');
                closeDeleteAllModal();
                window.allBlogsData = [];
                const container = document.getElementById('blogsTableBody');
                if (container) {
                    container.innerHTML = `
                        <div style="padding: 60px 20px; text-align: center; color: var(--text-muted);">
                            <i class="fa-solid fa-square-rss fa-3x" style="margin-bottom: 16px; opacity: 0.3;"></i>
                            <p style="font-size: 1rem;">No blog articles found</p>
                            <p style="font-size: 0.85rem; margin-top: 8px;">Create your first article using the AI Studio or manual editor</p>
                        </div>
                    `;
                }
            } else if (response.redirected) {
                window.location.href = response.url;
            } else {
                const errMsg = data?.message || data?.error || 'Failed to delete all blogs';
                showToast('error', 'Delete Failed', errMsg);
            }
        } catch (error) {
            showToast('error', 'Error', 'Failed to delete: ' + error.message);
        } finally {
            setButtonLoading(btn, false);
        }
        
        return false;
    }
</script>