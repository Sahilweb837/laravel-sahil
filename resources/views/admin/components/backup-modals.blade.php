{{-- ============================================================
     BACKUP MODALS COMPONENT (included in modals.blade.php)
     ============================================================ --}}

{{-- CREATE BACKUP MODAL --}}
<div class="admin-modal-overlay" id="createBackupModal">
    <div class="admin-modal-box">
        <div class="modal-head">
            <h3><i class="fa-solid fa-database" style="color: var(--primary-color);"></i> Create Manual Backup</h3>
            <button class="modal-close" onclick="closeCreateBackupModal()"><i class="fa-solid fa-xmark"></i></button>
        </div>
        <div class="modal-body">
            <form method="POST" action="{{ url('/admin/blog/backup/create') }}" id="createBackupForm" onsubmit="return handleCreateBackupSubmit(event)">
                @csrf
                <div class="form-group">
                    <label>Backup Note (Optional)</label>
                    <textarea name="note" class="form-control" rows="3" placeholder="e.g., Pre-migration snapshot, Before major update..."></textarea>
                </div>
                <div class="modal-foot">
                    <button type="button" class="btn-action-top" onclick="closeCreateBackupModal()"><i class="fa-solid fa-xmark"></i> Cancel</button>
                    <button type="submit" class="btn-publish" id="createBackupSubmitBtn"><i class="fa-solid fa-save"></i> Create Backup</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- UPLOAD & RESTORE BACKUP MODAL --}}
<div class="admin-modal-overlay" id="uploadBackupModal">
    <div class="admin-modal-box">
        <div class="modal-head">
            <h3><i class="fa-solid fa-upload" style="color: var(--primary-color);"></i> Upload & Restore Backup</h3>
            <button class="modal-close" onclick="closeUploadBackupModal()"><i class="fa-solid fa-xmark"></i></button>
        </div>
        <div class="modal-body">
            <form method="POST" action="{{ url('/admin/blog/backup/upload-restore') }}" id="uploadBackupForm" enctype="multipart/form-data" onsubmit="return handleUploadBackupSubmit(event)">
                @csrf
                <div class="form-group">
                    <label>Backup File <span style="color:var(--primary-color)">*</span></label>
                    <input type="file" name="backup_file" class="form-control" accept=".sql,.json" required>
                    <small style="color: var(--text-muted);">Supports .sql or .json backup files (max 50MB)</small>
                </div>
                <div class="modal-foot">
                    <button type="button" class="btn-action-top" onclick="closeUploadBackupModal()"><i class="fa-solid fa-xmark"></i> Cancel</button>
                    <button type="submit" class="btn-publish" id="uploadBackupSubmitBtn"><i class="fa-solid fa-upload"></i> Upload & Restore</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    function openCreateBackupModal() {
        document.getElementById('createBackupModal').style.display = 'flex';
        document.body.style.overflow = 'hidden';
    }
    
    function closeCreateBackupModal() {
        document.getElementById('createBackupModal').style.display = 'none';
        document.body.style.overflow = '';
    }
    
    function openUploadBackupModal() {
        document.getElementById('uploadBackupModal').style.display = 'flex';
        document.body.style.overflow = 'hidden';
    }
    
    function closeUploadBackupModal() {
        document.getElementById('uploadBackupModal').style.display = 'none';
        document.body.style.overflow = '';
    }
    
    async function handleCreateBackupSubmit(event) {
        event.preventDefault();
        const form = event.target;
        const btn = document.getElementById('createBackupSubmitBtn');
        const formData = new FormData(form);
        
        setButtonLoading(btn, true);
        
        try {
            const response = await fetch(form.action, {
                method: 'POST',
                body: formData,
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                }
            });
            
            const data = await response.json().catch(() => null);
            
            if (data && data.success) {
                showToast('success', 'Backup Created', data.message || 'Backup snapshot created successfully!');
                closeCreateBackupModal();
                setTimeout(() => location.reload(), 1200);
            } else {
                showToast('error', 'Backup Failed', (data && data.message) ? data.message : 'Failed to create backup');
            }
        } catch (error) {
            showToast('error', 'Error', 'Failed to create backup: ' + error.message);
        } finally {
            setButtonLoading(btn, false);
        }
        
        return false;
    }
    
    async function handleUploadBackupSubmit(event) {
        event.preventDefault();
        const form = event.target;
        const btn = document.getElementById('uploadBackupSubmitBtn');
        const formData = new FormData(form);
        
        setButtonLoading(btn, true);
        
        try {
            const response = await fetch(form.action, {
                method: 'POST',
                body: formData,
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                }
            });
            
            const data = await response.json().catch(() => null);
            
            if (data && data.success) {
                showToast('success', 'Restore Complete', data.message || 'Backup uploaded & restored successfully!');
                closeUploadBackupModal();
                setTimeout(() => location.reload(), 1200);
            } else {
                showToast('error', 'Restore Failed', (data && data.message) ? data.message : 'Restore from uploaded file failed');
            }
        } catch (error) {
            showToast('error', 'Error', 'Failed to restore backup: ' + error.message);
        } finally {
            setButtonLoading(btn, false);
        }
        
        return false;
    }
    
    // Backup action functions
    async function restoreBackup(filename, btnElement) {
        if (!confirm('Are you sure you want to restore from this backup? Current blog data will be replaced.')) return;
        
        if (btnElement) setButtonLoading(btnElement, true);
        showToast('info', 'Restoring...', 'Please wait while we restore the backup');
        
        try {
            const response = await fetch('/admin/blog/backup/restore', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]') ? document.querySelector('meta[name="csrf-token"]').content : ''
                },
                body: JSON.stringify({ filename: filename })
            });
            
            const data = await response.json().catch(() => null);
            
            if (data && data.success) {
                showToast('success', 'Restore Complete', data.message || 'Backup restored successfully!');
                setTimeout(() => location.reload(), 1200);
            } else {
                showToast('error', 'Restore Failed', (data && data.message) ? data.message : 'Failed to restore backup');
            }
        } catch (error) {
            showToast('error', 'Error', 'Failed to restore: ' + error.message);
        } finally {
            if (btnElement) setButtonLoading(btnElement, false);
        }
    }
    
    function downloadBackup(filename) {
        window.location.href = '/admin/blog/backup/download?file=' + encodeURIComponent(filename);
    }
    
    async function deleteBackup(filename, btnElement) {
        if (!confirm('Are you sure you want to delete this backup file? This cannot be undone.')) return;
        
        if (btnElement) setButtonLoading(btnElement, true);
        try {
            const response = await fetch('/admin/blog/backup/delete', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]') ? document.querySelector('meta[name="csrf-token"]').content : ''
                },
                body: JSON.stringify({ filename: filename })
            });
            
            const data = await response.json().catch(() => null);
            
            if (data && data.success) {
                showToast('success', 'Backup Deleted', data.message || 'Backup file removed successfully');
                setTimeout(() => location.reload(), 1000);
            } else {
                showToast('error', 'Delete Failed', (data && data.message) ? data.message : 'Could not delete backup');
            }
        } catch (error) {
            showToast('error', 'Error', 'Failed to delete: ' + error.message);
        } finally {
            if (btnElement) setButtonLoading(btnElement, false);
        }
    }
</script>