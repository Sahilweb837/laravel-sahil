{{-- ============================================================
     SECURITY PAGE
     ============================================================ --}}
<div class="panel">
    <div class="panel-header">
        <h2><i class="fa-solid fa-shield-halved" style="color: var(--primary-color);"></i> Security & 2FA</h2>
    </div>
    
    <div class="stats-grid" style="margin-bottom: 24px;">
        <div class="stat-card">
            <div class="stat-icon stat-indigo"><i class="fa-solid fa-user-shield"></i></div>
            <div class="stat-details">
                <h3>{{ session('admin_auth_method') === 'google_firebase' ? 'Firebase' : 'Credentials' }}</h3>
                <p>Auth Method</p>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon stat-orange"><i class="fa-solid fa-key"></i></div>
            <div class="stat-details">
                <h3>{{ $hasOpenAiKey ? 'Configured' : 'Not Set' }}</h3>
                <p>OpenAI API Key</p>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon stat-teal"><i class="fa-solid fa-envelope"></i></div>
            <div class="stat-details">
                <h3>{{ session('admin_email') ? 'Set' : 'Not Set' }}</h3>
                <p>Admin Email</p>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon stat-purple"><i class="fa-solid fa-clock"></i></div>
            <div class="stat-details">
                <h3>5 min</h3>
                <p>CSRF Refresh</p>
            </div>
        </div>
    </div>
    
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(400px, 1fr)); gap: 24px;">
        {{-- Admin Access Control --}}
        <div class="panel">
            <div class="panel-header">
                <h2><i class="fa-solid fa-user-lock" style="color: var(--indigo);"></i> Admin Access Control &amp; Auth</h2>
            </div>
            
            @php
                $hasCustomCreds = \App\Http\Controllers\AdminAuthController::hasCustomCredentials();
                $configuredAdminUser = \App\Http\Controllers\AdminAuthController::getSetting('admin_username', admin_prefix());
            @endphp

            <div style="background: {{ $hasCustomCreds ? '#ecfdf5' : '#fff7ed' }}; border: 1px solid {{ $hasCustomCreds ? '#bbf7d0' : '#fed7aa' }}; border-radius: 12px; padding: 16px 20px; margin-bottom: 20px;">
                <h4 style="font-size: 0.95rem; font-weight: 700; color: {{ $hasCustomCreds ? '#065f46' : '#c2410c' }}; margin-bottom: 10px;">
                    <i class="fa-solid fa-shield-halved"></i> {{ $hasCustomCreds ? 'Hardened Admin Auth Active' : 'Security Recommendation' }}
                </h4>
                <ul style="font-size: 0.85rem; color: #475569; line-height: 1.75; padding-left: 20px; margin: 0;">
                    <li>Brute-force rate limiting (5 attempts / 2 min cooldown) active</li>
                    <li>Failed logins never reveal valid usernames, IDs, or passwords</li>
                    <li>Only verified admin accounts and configured credentials can sign in</li>
                    <li>{{ $hasCustomCreds ? 'Custom bcrypt hashed admin password is active.' : 'Set a strong custom admin password below to lock down bootstrap access.' }}</li>
                </ul>
            </div>

            {{-- Admin Credentials Manager --}}
            <form method="POST" action="{{ admin_url('/security/credentials') }}" id="credentialsForm" onsubmit="return handleCredentialsSubmit(event)" style="margin-bottom: 24px; padding-bottom: 20px; border-bottom: 1px solid var(--border-color);">
                @csrf
                <h4 style="font-size: 0.92rem; font-weight: 700; color: var(--text-main); margin-bottom: 12px;">
                    <i class="fa-solid fa-key" style="color: var(--primary-color);"></i> Update Admin Username &amp; Password
                </h4>
                <div class="form-group">
                    <label>Admin Username <span style="color:var(--primary-color)">*</span></label>
                    <input type="text" name="admin_username" class="form-control" value="{{ $configuredAdminUser }}" required minlength="3" maxlength="100" autocomplete="off">
                </div>
                <div class="form-group">
                    <label>Current Password <span style="color:var(--primary-color)">*</span></label>
                    <input type="password" name="current_password" class="form-control" placeholder="Enter your current admin password" required autocomplete="current-password">
                </div>
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px;">
                    <div class="form-group" style="margin-bottom: 0;">
                        <label>New Password <span style="color:var(--primary-color)">*</span></label>
                        <input type="password" name="new_password" class="form-control" placeholder="Min. 8 characters" required minlength="8" autocomplete="new-password">
                    </div>
                    <div class="form-group" style="margin-bottom: 0;">
                        <label>Confirm New Password <span style="color:var(--primary-color)">*</span></label>
                        <input type="password" name="new_password_confirmation" class="form-control" placeholder="Re-enter new password" required minlength="8" autocomplete="new-password">
                    </div>
                </div>
                <div style="margin-top: 14px; display: flex; justify-content: flex-end;">
                    <button type="submit" class="btn-publish" id="credentialsSubmitBtn"><i class="fa-solid fa-lock"></i> Update Credentials</button>
                </div>
            </form>
            
            <form method="POST" action="{{ admin_url('/security/update') }}" id="securityForm" onsubmit="return handleSecuritySubmit(event)">
                @csrf
                <div class="form-group">
                    <label>Allowed Admin Email(s) <span style="color:var(--primary-color)">*</span></label>
                    <input type="text" name="admin_allowed_email" class="form-control" value="{{ \App\Http\Controllers\AdminAuthController::getSetting('admin_allowed_email', '') }}" placeholder="admin@example.com (comma-separated for multiple)">
                    <small style="color: var(--text-muted);">Comma-separated whitelist of Google accounts explicitly permitted for verified Firebase login.</small>
                </div>
                
                <div class="form-group" style="margin-top: 20px;">
                    <label>Current Session</label>
                    <div style="background: #f8fafc; border: 1px solid var(--border-color); border-radius: 10px; padding: 16px;">
                        <div style="display: flex; align-items: center; gap: 12px;">
                            <div class="profile-avatar" style="width: 44px; height: 44px; font-size: 1.2rem;">{{ strtoupper(substr(session('admin_username', 'A'), 0, 1)) }}</div>
                            <div>
                                <div style="font-weight: 700; font-size: 1rem;">{{ session('admin_username', 'Administrator') }}</div>
                                <div style="font-size: 0.85rem; color: var(--text-muted);">{{ session('admin_email') ?: 'Session IP: ' . (session('admin_login_ip') ?? request()->ip()) }}</div>
                                <div style="font-size: 0.75rem; color: var(--text-muted); margin-top: 4px;">
                                    <span class="status-badge {{ session('admin_auth_method') === 'google_firebase' ? 'status-published' : 'status-draft' }}">
                                        {{ session('admin_auth_method') === 'google_firebase' ? 'Firebase Google Auth' : 'Hashed Credentials' }}
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="modal-foot" style="margin-top: 20px; padding-top: 16px; border-top: 1px solid var(--border-color);">
                    <button type="submit" class="btn-publish" id="securitySubmitBtn"><i class="fa-solid fa-save"></i> Save Allowed Emails</button>
                </div>
            </form>
        </div>
        
        {{-- Session & CSRF --}}
        <div class="panel">
            <div class="panel-header">
                <h2><i class="fa-solid fa-shield" style="color: var(--teal);"></i> Session & CSRF Protection</h2>
            </div>
            
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-bottom: 20px;">
                <div style="background: #ecfdf5; border: 1px solid #bbf7d0; border-radius: 12px; padding: 20px;">
                    <h4 style="font-size: 0.9rem; font-weight: 700; color: #065f46; margin-bottom: 8px;"><i class="fa-solid fa-circle-check"></i> CSRF Auto-Refresh Active</h4>
                    <ul style="font-size: 0.8rem; color: #059669; line-height: 1.8; padding-left: 20px;">
                        <li>Tokens refreshed every 5 minutes</li>
                        <li>Pre-submit token binding</li>
                        <li>MutationObserver for dynamic forms</li>
                        <li>Prevents 419 Page Expired errors</li>
                    </ul>
                </div>
                <div style="background: #eff6ff; border: 1px solid #bfdbfe; border-radius: 12px; padding: 20px;">
                    <h4 style="font-size: 0.9rem; font-weight: 700; color: #1e40af; margin-bottom: 8px;"><i class="fa-solid fa-database"></i> Session Driver: Database</h4>
                    <ul style="font-size: 0.8rem; color: #1e40af; line-height: 1.8; padding-left: 20px;">
                        <li>Sessions stored in database</li>
                        <li>Survives server restarts</li>
                        <li>Concurrent session support</li>
                        <li>Configurable lifetime</li>
                    </ul>
                </div>
            </div>
            
            <h4 style="font-size: 0.9rem; font-weight: 700; margin-bottom: 12px; color: var(--text-main);">Security Headers Active</h4>
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 12px;">
                @foreach([
                    'X-Frame-Options' => 'SAMEORIGIN',
                    'X-Content-Type-Options' => 'nosniff',
                    'X-XSS-Protection' => '1; mode=block',
                    'Referrer-Policy' => 'strict-origin-when-cross-origin',
                    'Content-Security-Policy' => 'Configured',
                    'Permissions-Policy' => 'Restricted'
                ] as $header => $value)
                    <div style="background: #f8fafc; border: 1px solid var(--border-color); border-radius: 8px; padding: 12px 16px; display: flex; justify-content: space-between;">
                        <span style="font-family: monospace; font-size: 0.8rem; color: var(--text-muted);">{{ $header }}</span>
                        <span style="font-weight: 600; color: #059669; font-size: 0.8rem;">{{ $value }}</span>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
    
    {{-- API Keys Status --}}
    <div class="panel" style="margin-top: 24px;">
        <div class="panel-header">
            <h2><i class="fa-solid fa-key" style="color: var(--purple);"></i> API Keys Status</h2>
        </div>
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 16px;">
            <div style="background: {{ $hasOpenAiKey ? '#ecfdf5' : '#fef2f2' }}; border: 1px solid {{ $hasOpenAiKey ? '#bbf7d0' : '#fecaca' }}; border-radius: 12px; padding: 20px; display: flex; align-items: center; gap: 16px;">
                <div style="width: 48px; height: 48px; border-radius: 12px; background: {{ $hasOpenAiKey ? 'linear-gradient(135deg, #10b981 0%, #059669 100%)' : 'linear-gradient(135deg, #ef4444 0%, #dc2626 100%)' }}; display: flex; align-items: center; justify-content: center; color: white; font-size: 1.5rem;">
                    <i class="fa-solid fa-robot"></i>
                </div>
                <div>
                    <div style="font-weight: 700; color: var(--text-main);">OpenAI API Key</div>
                    <div style="font-size: 0.85rem; color: {{ $hasOpenAiKey ? '#059669' : '#dc2626' }}; margin-top: 2px;">
                        {{ $hasOpenAiKey ? 'Configured & Active' : 'Not Configured' }}
                    </div>
                    <div style="font-size: 0.75rem; color: var(--text-muted); margin-top: 4px;">Used for AI blog generation & DALL-E images</div>
                </div>
                <div style="margin-left: auto;">
                    <button type="button" class="btn-action-top" onclick="openKeyModal()" style="padding: 8px 16px; font-size: 0.85rem;">
                        {{ $hasOpenAiKey ? 'Update Key' : 'Set Key' }}
                    </button>
                </div>
            </div>
            
            <div style="background: #f8fafc; border: 1px solid var(--border-color); border-radius: 12px; padding: 20px; display: flex; align-items: center; gap: 16px;">
                <div style="width: 48px; height: 48px; border-radius: 12px; background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 100%); display: flex; align-items: center; justify-content: center; color: white; font-size: 1.5rem;">
                    <i class="fa-solid fa-image"></i>
                </div>
                <div>
                    <div style="font-weight: 700; color: var(--text-main);">DALL-E Image Generation</div>
                    <div style="font-size: 0.85rem; color: var(--text-muted); margin-top: 2px;">{{ $hasOpenAiKey ? 'Available (requires OpenAI key)' : 'Requires OpenAI API Key' }}</div>
                    <div style="font-size: 0.75rem; color: var(--text-muted); margin-top: 4px;">Generates blog featured images via AI</div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    async function parseJsonOrTextResponse(response) {
        const contentType = response.headers.get('content-type') || '';
        if (contentType.includes('application/json')) {
            return await response.json().catch(() => null);
        }
        const text = await response.text();
        return { success: text.includes('success'), message: null };
    }

    async function handleCredentialsSubmit(event) {
        event.preventDefault();
        const form = event.target;
        const btn = document.getElementById('credentialsSubmitBtn');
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

            if (response.redirected) {
                window.location.href = response.url;
                return false;
            }

            const data = await parseJsonOrTextResponse(response);
            if (response.ok && data && data.success) {
                showToast('success', 'Credentials Updated', data.message || 'Admin username and password updated cleanly!');
                form.querySelectorAll('input[type="password"]').forEach(el => { el.value = ''; });
            } else {
                let errMsg = (data && data.message) ? data.message : 'Failed to update credentials.';
                if (data && data.errors) {
                    const firstErr = Object.values(data.errors).flat()[0];
                    if (firstErr) errMsg = firstErr;
                }
                showToast('error', 'Verification Error', errMsg);
            }
        } catch (error) {
            showToast('error', 'Error', 'Failed to update credentials: ' + error.message);
        } finally {
            if (btn) setButtonLoading(btn, false);
        }

        return false;
    }

    async function handleSecuritySubmit(event) {
        event.preventDefault();
        const form = event.target;
        const btn = document.getElementById('securitySubmitBtn');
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
            
            if (response.redirected) {
                window.location.href = response.url;
                return false;
            }
            
            const data = await parseJsonOrTextResponse(response);
            if (response.ok && data && data.success) {
                showToast('success', 'Settings Saved', data.message || 'Admin security settings updated successfully!');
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