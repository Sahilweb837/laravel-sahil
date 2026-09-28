{{-- ============================================================
     KEY MODAL COMPONENT (included in modals.blade.php)
     ============================================================ --}}
<div class="admin-modal-overlay" id="keyModal">
    <div class="admin-modal-box">
        <div class="modal-head">
            <h3><i class="fa-solid fa-key" style="color: var(--primary-color);"></i> Configure ChatGPT API Key</h3>
            <button class="modal-close" onclick="closeKeyModal()"><i class="fa-solid fa-xmark"></i></button>
        </div>
        <div class="modal-body">
            <div style="background: #fff8f5; border: 1px solid #ffedd5; border-radius: 12px; padding: 16px; margin-bottom: 20px;">
                <h4 style="font-size: 0.9rem; font-weight: 700; margin-bottom: 8px; color: #c2410c;"><i class="fa-solid fa-circle-info"></i> How it works</h4>
                <ul style="font-size: 0.85rem; color: #64748b; line-height: 1.8; padding-left: 20px;">
                    <li>Enter your OpenAI API key (starts with <code>sk-</code>)</li>
                    <li>Key is stored securely in <code>storage/app/admin_settings.json</code></li>
                    <li>Used for AI blog generation & DALL-E image creation</li>
                    <li>Uses GPT-4o-mini for cost-effective high-quality content</li>
                </ul>
            </div>
            <form method="POST" action="{{ url('/admin/api/ai/save-key') }}" id="keyForm" onsubmit="return handleKeySubmit(event)">
                @csrf
                <div class="form-group">
                    <label>OpenAI API Key <span style="color:var(--primary-color)">*</span></label>
                    <div style="position: relative;">
                        <input type="password" name="api_key" id="apiKeyInput" class="form-control" placeholder="sk-proj-..." required autocomplete="off">
                        <button type="button" class="toggle-password" onclick="toggleKeyVisibility()" style="position: absolute; right: 16px; top: 38px; background: none; border: none; color: var(--text-muted); cursor: pointer;">
                            <i class="fa-regular fa-eye" id="keyEyeIcon"></i>
                        </button>
                    </div>
                </div>
                <div class="modal-foot">
                    <button type="button" class="btn-action-top" onclick="closeKeyModal()"><i class="fa-solid fa-xmark"></i> Cancel</button>
                    <button type="submit" class="btn-publish" id="keySubmitBtn"><i class="fa-solid fa-save"></i> Save Key</button>
                </div>
            </form>
            {{-- Show current status --}}
            @if($hasOpenAiKey)
            <div style="margin-top: 16px; padding: 12px; background: #ecfdf5; border: 1px solid #bbf7d0; border-radius: 10px; display: flex; align-items: center; gap: 10px;">
                <i class="fa-solid fa-circle-check" style="color: #10b981; font-size: 1.2rem;"></i>
                <div>
                    <div style="font-weight: 600; color: #065f46;">API Key Configured</div>
                    <div style="font-size: 0.8rem; color: #059669;">AI generation is ready to use</div>
                </div>
            </div>
            @endif
        </div>
    </div>
</div>

<script>
    function openKeyModal() {
        document.getElementById('keyModal').style.display = 'flex';
        document.body.style.overflow = 'hidden';
    }
    
    function closeKeyModal() {
        document.getElementById('keyModal').style.display = 'none';
        document.body.style.overflow = '';
    }
    
    function toggleKeyVisibility() {
        const input = document.getElementById('apiKeyInput');
        const icon = document.getElementById('keyEyeIcon');
        if (input.type === 'password') {
            input.type = 'text';
            icon.classList.remove('fa-eye');
            icon.classList.add('fa-eye-slash');
        } else {
            input.type = 'password';
            icon.classList.remove('fa-eye-slash');
            icon.classList.add('fa-eye');
        }
    }
    
    async function handleKeySubmit(event) {
        event.preventDefault();
        const form = event.target;
        const btn = document.getElementById('keySubmitBtn');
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
                showToast('success', 'API Key Saved', 'ChatGPT API key configured successfully!');
                closeKeyModal();
                // Update header action button
                setTimeout(() => location.reload(), 1000);
            } else {
                showToast('error', 'Save Failed', data.message);
            }
        } catch (error) {
            showToast('error', 'Error', 'Failed to save key: ' + error.message);
        } finally {
            setButtonLoading(btn, false);
        }
        
        return false;
    }
</script>