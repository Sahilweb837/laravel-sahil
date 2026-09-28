{{-- ============================================================
     COURSES PAGE
     ============================================================ --}}
<div class="panel">
    <div class="panel-header">
        <h2><i class="fa-solid fa-graduation-cap" style="color: var(--primary-color);"></i> Course Portal Manager</h2>
        <button type="button" class="btn-publish" onclick="openCourseModal()"><i class="fa-solid fa-plus"></i> Add New Course</button>
    </div>
    
    <div class="stats-grid" style="margin-bottom: 24px;">
        <div class="stat-card">
            <div class="stat-icon stat-indigo"><i class="fa-solid fa-graduation-cap"></i></div>
            <div class="stat-details">
                <h3>{{ $courses->count() }}</h3>
                <p>Total Courses</p>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon stat-orange"><i class="fa-solid fa-tag"></i></div>
            <div class="stat-details">
                <h3>{{ $courses->where('is_free', 1)->count() }}</h3>
                <p>Free Courses</p>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon stat-purple"><i class="fa-solid fa-indian-rupee-sign"></i></div>
            <div class="stat-details">
                <h3>{{ $courses->sum('price') }}</h3>
                <p>Total Value (INR)</p>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon stat-teal"><i class="fa-solid fa-folder"></i></div>
            <div class="stat-details">
                <h3>{{ $courseCategories->count() }}</h3>
                <p>Categories</p>
            </div>
        </div>
    </div>
    
    <div class="blogs-table-card">
        <div class="crud-toolbar">
            <div style="position: relative; flex: 1; min-width: 200px; max-width: 340px;">
                <i class="fa-solid fa-search" style="position: absolute; left: 14px; top: 50%; transform: translateY(-50%); color: #64748b; pointer-events: none;"></i>
                <input type="text" id="courseSearch" class="crud-search" placeholder="Search courses..." onkeyup="filterCourses()">
            </div>
        </div>
        
        <div id="coursesTableBody">
            @forelse($courses as $course)
                <div class="blog-row-item" data-course='@json($course)'>
                    <div style="display: flex; align-items: center; gap: 12px; flex: 1; min-width: 300px;">
                        @if($course->thumbnail)
                            <img src="{{ asset($course->thumbnail) }}" alt="" style="width: 50px; height: 50px; object-fit: cover; border-radius: 8px; border: 1px solid var(--border-color);">
                        @else
                            <div style="width: 50px; height: 50px; border-radius: 8px; background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 100%); display: flex; align-items: center; justify-content: center; color: white; font-weight: 700; font-size: 1.2rem;">
                                <i class="fa-solid fa-graduation-cap"></i>
                            </div>
                        @endif
                        <div>
                            <div style="font-weight: 600; font-size: 0.92rem; color: var(--text-main); max-width: 300px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">{{ $course->title }}</div>
                            <div style="font-size: 0.78rem; color: var(--text-muted); display: flex; align-items: center; gap: 8px; flex-wrap: wrap;">
                                <span><i class="fa-solid fa-folder"></i> {{ $course->category->name ?? 'Uncategorized' }}</span>
                                <span><i class="fa-solid fa-clock"></i> {{ $course->duration_weeks }} weeks</span>
                                <span><i class="fa-solid fa-signal"></i> {{ ucfirst($course->level) }}</span>
                            </div>
                        </div>
                    </div>
                    <div style="display: flex; align-items: center; gap: 12px; flex-wrap: wrap;">
                        <span style="font-weight: 700; color: var(--primary-color); font-size: 1rem;">
                            {{ $course->is_free ? 'FREE' : '₹' . number_format($course->sale_price ?? $course->price) }}
                            @if($course->sale_price && $course->sale_price < $course->price)
                                <span style="font-size: 0.75rem; color: var(--text-muted); text-decoration: line-through; margin-left: 6px;">₹{{ number_format($course->price) }}</span>
                            @endif
                        </span>
                        <span class="status-badge {{ $course->status === 'published' ? 'status-published' : 'status-draft' }}">
                            {{ ucfirst($course->status) }}
                        </span>
                        <div style="display: flex; gap: 6px;">
                            <a href="{{ url('/student/course/' . $course->id . '/learn') }}" target="_blank" class="tb-btn" title="Preview"><i class="fa-solid fa-eye"></i></a>
                            <form method="GET" action="{{ url('/admin/course/delete/' . $course->id) }}" onsubmit="return confirm('Delete this course permanently?');" style="display:inline;">
                                <button type="submit" class="tb-btn" style="color: #ef4444; border-color: #fecaca;" title="Delete"><i class="fa-solid fa-trash"></i></button>
                            </form>
                        </div>
                    </div>
                </div>
            @empty
                <div style="padding: 60px 20px; text-align: center; color: var(--text-muted);">
                    <i class="fa-solid fa-graduation-cap fa-3x" style="margin-bottom: 16px; opacity: 0.3;"></i>
                    <p style="font-size: 1rem;">No courses yet</p>
                    <p style="font-size: 0.85rem; margin-top: 8px;">Click "Add New Course" to create your first course</p>
                </div>
            @endforelse
        </div>
    </div>
</div>

<script>
    function filterCourses() {
        const search = document.getElementById('courseSearch').value.toLowerCase();
        const rows = document.querySelectorAll('#coursesTableBody .blog-row-item');
        
        rows.forEach(row => {
            const title = row.querySelector('div[style*="font-weight: 600"]')?.textContent?.toLowerCase() || '';
            const category = row.querySelector('div[style*="font-size: 0.78rem"]')?.textContent?.toLowerCase() || '';
            const matches = title.includes(search) || category.includes(search);
            row.style.display = matches ? 'flex' : 'none';
        });
    }
</script>