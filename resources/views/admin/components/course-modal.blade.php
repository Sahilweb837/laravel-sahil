{{-- ============================================================
     COURSE MODAL COMPONENT (included in modals.blade.php)
     ============================================================ --}}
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

<script>
    function openCourseModal() {
        document.getElementById('courseModal').style.display = 'flex';
        document.body.style.overflow = 'hidden';
    }
    
    function closeCourseModal() {
        document.getElementById('courseModal').style.display = 'none';
        document.body.style.overflow = '';
    }
    
    async function handleCourseSubmit(event) {
        event.preventDefault();
        const form = event.target;
        const btn = document.getElementById('courseSubmitBtn');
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
            
            // Handle redirect response
            if (response.redirected) {
                window.location.href = response.url;
                return;
            }
            
            const text = await response.text();
            if (text.includes('success')) {
                showToast('success', 'Course Added', 'New course added to Online Student Portal successfully!');
                closeCourseModal();
                setTimeout(() => location.reload(), 1000);
            } else {
                showToast('error', 'Error', 'Failed to add course');
            }
        } catch (error) {
            showToast('error', 'Error', 'Failed to add course: ' + error.message);
        } finally {
            setButtonLoading(btn, false);
        }
        
        return false;
    }
    
    function previewImage(input, previewId) {
        const preview = document.getElementById(previewId);
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                preview.innerHTML = '<img src="' + e.target.result + '" alt="Selected image preview" style="max-width: 200px; max-height: 150px; border-radius: 8px; border: 1px solid var(--border-color);">';
            };
            reader.readAsDataURL(input.files[0]);
        } else {
            preview.innerHTML = '';
        }
    }
</script>