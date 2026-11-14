{{-- ============================================================
     COURSE CATEGORIES PAGE
     ============================================================ --}}
<div class="panel">
    <div class="panel-header">
        <h2><i class="fa-solid fa-folder-tree" style="color: var(--primary-color);"></i> Course Categories Manager</h2>
        <div style="display:flex;gap:10px;">
            <button type="button" class="btn-publish" onclick="openCategoryModal()">
                <i class="fa-solid fa-plus"></i> Add New Category
            </button>
        </div>
    </div>

    <div class="stats-grid" style="margin-bottom: 24px;">
        <div class="stat-card">
            <div class="stat-icon stat-teal"><i class="fa-solid fa-folder-open"></i></div>
            <div class="stat-details">
                <h3>{{ $courseCategories->count() }}</h3>
                <p>Total Categories</p>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon stat-orange"><i class="fa-solid fa-circle-check"></i></div>
            <div class="stat-details">
                <h3>{{ $courseCategories->where('status', 1)->count() }}</h3>
                <p>Active Categories</p>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon stat-indigo"><i class="fa-solid fa-graduation-cap"></i></div>
            <div class="stat-details">
                <h3>{{ $courses->count() }}</h3>
                <p>Total Linked Courses</p>
            </div>
        </div>
    </div>

    <div class="blogs-table-card">
        <div class="crud-toolbar">
            <div style="position: relative; flex: 1; min-width: 200px; max-width: 340px;">
                <i class="fa-solid fa-search" style="position: absolute; left: 14px; top: 50%; transform: translateY(-50%); color: #64748b; pointer-events: none;"></i>
                <input type="text" id="categorySearch" class="crud-search" placeholder="Search categories..." onkeyup="filterCategories()">
            </div>
        </div>

        <div id="categoriesTableBody">
            @forelse($courseCategories as $cat)
                <div class="blog-row-item category-row" data-name="{{ strtolower($cat->name) }}" data-slug="{{ strtolower($cat->slug) }}">
                    <div style="display: flex; align-items: center; gap: 14px; flex: 1; min-width: 280px;">
                        <div style="width: 44px; height: 44px; border-radius: 12px; background: rgba(255, 85, 50, 0.1); color: var(--primary-color); display: flex; align-items: center; justify-content: center; font-size: 1.15rem; flex-shrink: 0;">
                            <i class="fa-solid fa-folder"></i>
                        </div>
                        <div>
                            <div style="font-weight: 700; font-size: 0.95rem; color: var(--text-main);">
                                {{ $cat->name }}
                            </div>
                            <div style="font-size: 0.78rem; color: var(--text-muted); display: flex; align-items: center; gap: 8px;">
                                <span>Slug: <code>{{ $cat->slug }}</code></span>
                                <span>·</span>
                                <span><i class="fa-solid fa-book-open"></i> {{ $cat->courses_count ?? $cat->courses->count() }} {{ \Illuminate\Support\Str::plural('Course', $cat->courses_count ?? $cat->courses->count()) }}</span>
                            </div>
                            @if($cat->description)
                                <div style="font-size: 0.78rem; color: #64748b; margin-top: 2px;">{{ \Illuminate\Support\Str::limit($cat->description, 80) }}</div>
                            @endif
                        </div>
                    </div>
                    <div style="display: flex; align-items: center; gap: 12px; flex-wrap: wrap;">
                        <span class="status-badge {{ $cat->status ? 'status-published' : 'status-draft' }}">
                            {{ $cat->status ? 'ACTIVE' : 'INACTIVE' }}
                        </span>
                        <div style="display: flex; gap: 6px;">
                            <button type="button" class="tb-btn" onclick="openEditCategoryModal({{ $cat->id }})" title="Edit Category">
                                <i class="fa-solid fa-pen-to-square"></i> Edit
                            </button>
                            <form method="POST" action="{{ admin_url('category/delete/' . $cat->id) }}" onsubmit="return confirm('Delete this category? Any linked courses will be re-assigned.');" style="display:inline;">
                                @csrf
                                <button type="submit" class="tb-btn" style="color: #ef4444; border-color: #fecaca;" title="Delete">
                                    <i class="fa-solid fa-trash"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @empty
                <div style="padding: 60px 20px; text-align: center; color: var(--text-muted);">
                    <i class="fa-solid fa-folder-tree fa-3x" style="margin-bottom: 16px; opacity: 0.3;"></i>
                    <p style="font-size: 1rem;">No course categories found</p>
                    <p style="font-size: 0.85rem; margin-top: 8px;">Click "Add New Category" above to create your first category</p>
                </div>
            @endforelse
        </div>
    </div>
</div>

{{-- Category Add Modal --}}
<div class="admin-modal-overlay" id="categoryAddModal">
    <div class="admin-modal-box">
        <div class="modal-head">
            <h3><i class="fa-solid fa-folder-plus" style="color: var(--primary-color);"></i> Add Course Category</h3>
            <button class="modal-close" onclick="closeCategoryModal()"><i class="fa-solid fa-xmark"></i></button>
        </div>
        <div class="modal-body">
            <form method="POST" action="{{ admin_url('category/store') }}" id="categoryAddForm">
                @csrf
                <div class="form-group">
                    <label>Category Name <span style="color:var(--primary-color)">*</span></label>
                    <input type="text" name="name" class="form-control" required placeholder="e.g., Full Stack &amp; Cloud Development">
                </div>
                <div class="form-group">
                    <label>Description (Optional)</label>
                    <textarea name="description" class="form-control" rows="3" placeholder="Brief category description..."></textarea>
                </div>
                <div class="form-group">
                    <label style="display: flex; align-items: center; gap: 8px; cursor: pointer;">
                        <input type="checkbox" name="status" value="1" checked style="width: 18px; height: 18px; accent-color: var(--primary-color);">
                        <span>Active Category</span>
                    </label>
                </div>
                <div class="modal-foot">
                    <button type="button" class="btn-action-top" onclick="closeCategoryModal()"><i class="fa-solid fa-xmark"></i> Cancel</button>
                    <button type="submit" class="btn-publish"><i class="fa-solid fa-plus"></i> Save Category</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Category Edit Modal --}}
<div class="admin-modal-overlay" id="categoryEditModal">
    <div class="admin-modal-box">
        <div class="modal-head">
            <h3><i class="fa-solid fa-pen-to-square" style="color: var(--primary-color);"></i> Edit Course Category</h3>
            <button class="modal-close" onclick="closeEditCategoryModal()"><i class="fa-solid fa-xmark"></i></button>
        </div>
        <div class="modal-body">
            <form method="POST" action="" id="categoryEditForm">
                @csrf
                <input type="hidden" name="id" id="editCatId">
                <div class="form-group">
                    <label>Category Name <span style="color:var(--primary-color)">*</span></label>
                    <input type="text" name="name" id="editCatName" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>Description (Optional)</label>
                    <textarea name="description" id="editCatDescription" class="form-control" rows="3"></textarea>
                </div>
                <div class="form-group">
                    <label style="display: flex; align-items: center; gap: 8px; cursor: pointer;">
                        <input type="checkbox" name="status" id="editCatStatus" value="1" style="width: 18px; height: 18px; accent-color: var(--primary-color);">
                        <span>Active Category</span>
                    </label>
                </div>
                <div class="modal-foot">
                    <button type="button" class="btn-action-top" onclick="closeEditCategoryModal()"><i class="fa-solid fa-xmark"></i> Cancel</button>
                    <button type="submit" class="btn-publish"><i class="fa-solid fa-check"></i> Update Category</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    function openCategoryModal() {
        document.getElementById('categoryAddModal').style.display = 'flex';
        document.body.style.overflow = 'hidden';
    }
    function closeCategoryModal() {
        document.getElementById('categoryAddModal').style.display = 'none';
        document.body.style.overflow = '';
    }

    async function openEditCategoryModal(id) {
        try {
            const res = await fetch(`{{ admin_url('category/data') }}/${id}`);
            const json = await res.json();
            if (json.success && json.data) {
                const cat = json.data;
                document.getElementById('editCatId').value = cat.id;
                document.getElementById('editCatName').value = cat.name;
                document.getElementById('editCatDescription').value = cat.description || '';
                document.getElementById('editCatStatus').checked = (cat.status == 1);
                document.getElementById('categoryEditForm').action = `{{ admin_url('category/update') }}/${cat.id}`;
                document.getElementById('categoryEditModal').style.display = 'flex';
                document.body.style.overflow = 'hidden';
            } else {
                alert('Could not load category details');
            }
        } catch (err) {
            alert('Error loading category data: ' + err.message);
        }
    }
    function closeEditCategoryModal() {
        document.getElementById('categoryEditModal').style.display = 'none';
        document.body.style.overflow = '';
    }

    function filterCategories() {
        const query = document.getElementById('categorySearch').value.toLowerCase().trim();
        const rows = document.querySelectorAll('.category-row');
        rows.forEach(row => {
            const name = row.getAttribute('data-name') || '';
            const slug = row.getAttribute('data-slug') || '';
            if (name.includes(query) || slug.includes(query)) {
                row.style.display = 'flex';
            } else {
                row.style.display = 'none';
            }
        });
    }
</script>
