{{-- ============================================================
     SHARED MODALS - All modals used across admin panel
     ============================================================ --}}

{{-- 1. AI GENERATION MODAL --}}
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
                <div class="form-group" style="display: flex; align-items: center; gap: 10px;">
                    <input type="checkbox" name="auto_accept" id="aiAutoAccept" style="width: 18px; height: 18px; accent-color: var(--primary-color);">
                    <label for="aiAutoAccept" style="font-size: 0.85rem; color: var(--text-muted); cursor: pointer; margin: 0;">
                        <i class="fa-solid fa-magic"></i> Auto-populate form after generation
                    </label>
                </div>
                <div class="modal-foot">
                    <button type="button" class="btn-action-top" onclick="closeAiModal()"><i class="fa-solid fa-xmark"></i> Cancel</button>
                    <button type="submit" class="btn-publish" id="aiSubmitBtn"><i class="fa-solid fa-wand-magic-sparkles"></i> Generate Blog</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- 2. API KEY MODAL --}}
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
            </form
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

@include('admin.components.edit-blog-modal')
@include('admin.components.delete-blog-modal')

{{-- 3. BULK DELETE MODAL --}}
<div class="admin-modal-overlay" id="bulkDeleteModal">
    <div class="admin-modal-box">
        <div class="modal-head">
            <h3><i class="fa-solid fa-trash" style="color: #ef4444;"></i> Bulk Delete Blogs</h3>
            <button class="modal-close" onclick="closeBulkDeleteModal()"><i class="fa-solid fa-xmark"></i></button>
        </div>
        <div class="modal-body">
            <p style="margin-bottom: 16px; color: var(--text-muted);">You have selected <strong id="bulkCount">0</strong> blog(s) for deletion.</p>
            <form method="POST" action="{{ url('/admin/blog/bulk-delete') }}" id="bulkDeleteForm" onsubmit="return handleBulkDeleteSubmit(event)">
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

{{-- 4. DELETE ALL MODAL --}}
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
            <form method="POST" action="{{ url('/admin/blog/bulk-delete') }}" id="deleteAllForm" onsubmit="return handleDeleteAllSubmit(event)">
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

{{-- 5. BACKUP MODALS --}}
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

{{-- 6. COURSE MODAL --}}
<div class="admin-modal-overlay" id="courseModal">
    <div class="admin-modal-box admin-modal-box-wide">
        <div class="modal-head">
            <h3><i class="fa-solid fa-graduation-cap" style="color: var(--primary-color);"></i> Add New Course</h3>
            <button class="modal-close" onclick="closeCourseModal()"><i class="fa-solid fa-xmark"></i></button>
        </div>
        <div class="modal-body">
            <form method="POST" action="{{ url('/admin/course/store') }}" id="courseForm" enctype="multipart/form-data" onsubmit="return handleCourseSubmit(event)">
                @csrf
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                    <div>
                        <div class="form-group">
                            <label>Course Title <span style="color:var(--primary-color)">*</span></label>
                            <input type="text" name="title" class="form-control" required placeholder="e.g., Full Stack Web Development">
                        </div>
                        <div class="form-group">
                            <label>Subtitle</label>
                            <input type="text" name="subtitle" class="form-control" placeholder="Short description">
                        </div>
                        <div class="form-group">
                            <label>Category</label>
                            <select name="category_id" class="form-control">
                                @foreach($courseCategories as $cat)
                                    <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Level</label>
                            <select name="level" class="form-control">
                                <option value="beginner">Beginner</option>
                                <option value="intermediate">Intermediate</option>
                                <option value="advanced">Advanced</option>
                                <option value="all_levels" selected>All Levels</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Duration (weeks)</label>
                            <input type="number" name="duration_weeks" class="form-control" value="12" min="1">
                        </div>
                    </div>
                    <div>
                        <div class="form-group">
                            <label>Price (INR) <span style="color:var(--primary-color)">*</span></label>
                            <input type="number" name="price" class="form-control" required min="0" step="1">
                        </div>
                        <div class="form-group">
                            <label>Sale Price (INR) - Optional</label>
                            <input type="number" name="sale_price" class="form-control" min="0" step="1" placeholder="Leave empty for no discount">
                        </div>
                        <div class="form-group">
                            <label>Thumbnail</label>
                            <input type="file" name="thumbnail" class="form-control" accept="image/*" onchange="previewImage(this, 'courseThumbPreview')">
                            <div id="courseThumbPreview" style="margin-top: 10px;"></div>
                        </div>
                        <div class="form-group">
                            <label>Preview Video URL (YouTube embed)</label>
                            <input type="text" name="preview_video_url" class="form-control" placeholder="https://www.youtube.com/embed/..." value="https://www.youtube.com/embed/pxlXyaw5Hag">
                        </div>
                        <div class="form-group">
                            <label style="display: flex; align-items: center; gap: 8px; cursor: pointer;">
                                <input type="checkbox" name="is_free" style="width: 18px; height: 18px; accent-color: var(--primary-color);">
                                <span>Free Course</span>
                            </label>
                        </div>
                    </div>
                </div>
                <div class="form-group">
                    <label>Description <span style="color:var(--primary-color)">*</span></label>
                    <textarea name="description" class="form-control" rows="5" required placeholder="Course description..."></textarea>
                </div>
                <div class="modal-foot">
                    <button type="button" class="btn-action-top" onclick="closeCourseModal()"><i class="fa-solid fa-xmark"></i> Cancel</button>
                    <button type="submit" class="btn-publish" id="courseSubmitBtn"><i class="fa-solid fa-plus"></i> Add Course</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- 7. FEEDBACK MODALS --}}
<div class="admin-modal-overlay" id="feedbackDetailModal">
    <div class="admin-modal-box admin-modal-box-wide">
        <div class="modal-head">
            <h3><i class="fa-solid fa-comment-dots" style="color: var(--primary-color);"></i> Feedback Detail</h3>
            <button class="modal-close" onclick="closeFeedbackDetailModal()"><i class="fa-solid fa-xmark"></i></button>
        </div>
        <div class="modal-body" id="feedbackDetailContent">
            <!-- Filled by JS -->
        </div>
    </div>
</div>

{{-- 8. SECURITY MODAL --}}
<div class="admin-modal-overlay" id="securityModal">
    <div class="admin-modal-box">
        <div class="modal-head">
            <h3><i class="fa-solid fa-shield-halved" style="color: var(--primary-color);"></i> Security Settings</h3>
            <button class="modal-close" onclick="closeSecurityModal()"><i class="fa-solid fa-xmark"></i></button>
        </div>
        <div class="modal-body">
            <form method="POST" action="{{ url('/admin/security/update') }}" id="securityForm" onsubmit="return handleSecuritySubmit(event)">
                @csrf
                <div class="form-group">
                    <label>Allowed Admin Email(s) <span style="color:var(--primary-color)">*</span></label>
                    <input type="email" name="admin_allowed_email" class="form-control" value="{{ \App\Http\Controllers\AdminAuthController::getSetting('admin_allowed_email', '') }}" placeholder="admin@example.com (comma-separated for multiple)">
                    <small style="color: var(--text-muted);">Comma-separated list of Google accounts allowed for Firebase login. First login auto-sets this.</small>
                </div>
                <div class="modal-foot">
                    <button type="button" class="btn-action-top" onclick="closeSecurityModal()"><i class="fa-solid fa-xmark"></i> Cancel</button>
                    <button type="submit" class="btn-publish" id="securitySubmitBtn"><i class="fa-solid fa-save"></i> Save Settings</button>
                </div>
            </form>
        </div>
    </div>
</div>