{{-- ============================================================
     SECURITY MODAL COMPONENT (included in modals.blade.php)
     ============================================================ --}}
<div class="admin-modal-overlay" id="securityModal">
    <div class="admin-modal-box">
        <div class="modal-head">
            <h3><i class="fa-solid fa-shield-halved" style="color: var(--primary-color);"></i> Security Settings</h3>
            <button class="modal-close" onclick="closeSecurityModal()"><i class="fa-solid fa-xmark"></i></button>
        </div>
        <div class="modal-body">
            <form method="POST" action="{{ admin_url('/security/update') }}" id="securityModalForm" onsubmit="return handleSecuritySubmit(event)">
                @csrf
                <div class="form-group">
                    <label>Allowed Admin Email(s) <span style="color:var(--primary-color)">*</span></label>
                    <input type="text" name="admin_allowed_email" class="form-control" value="{{ \App\Http\Controllers\AdminAuthController::getSetting('admin_allowed_email', '') }}" placeholder="admin@example.com (comma-separated for multiple)">
                    <small style="color: var(--text-muted);">Comma-separated list of authorized administrator emails.</small>
                </div>
                <div class="modal-foot">
                    <button type="button" class="btn-action-top" onclick="closeSecurityModal()"><i class="fa-solid fa-xmark"></i> Cancel</button>
                    <button type="submit" class="btn-publish" id="securityModalSubmitBtn"><i class="fa-solid fa-save"></i> Save Settings</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    function openSecurityModal() {
        document.getElementById('securityModal').style.display = 'flex';
        document.body.style.overflow = 'hidden';
    }
    
    function closeSecurityModal() {
        document.getElementById('securityModal').style.display = 'none';
        document.body.style.overflow = '';
    }
    
    async function handleSecuritySubmit(event) {
        event.preventDefault();
        const form = event.target;
        const btn = form.querySelector('button[type="submit"]') || document.getElementById('securitySubmitBtn');
        const formData = new FormData(form);
        
        if (btn) setButtonLoading(btn, true);
        
        try {
            const response = await fetch(form.action, {
                method: 'POST',
                body: formData,
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                }
            });
            
            const data = await response.json().catch(() => null);
            if (response.ok && data && data.success) {
                showToast('success', 'Settings Saved', data.message || 'Admin security settings updated successfully!');
                closeSecurityModal();
            } else {
                showToast('error', 'Error', (data && data.message) || 'Failed to update settings');
            }
        } catch (error) {
            showToast('error', 'Error', 'Failed to update settings: ' + error.message);
        } finally {
            if (btn) setButtonLoading(btn, false);
        }
        
        return false;
    }
</script>