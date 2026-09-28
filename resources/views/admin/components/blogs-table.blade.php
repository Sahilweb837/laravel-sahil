{{-- ============================================================
     BLOGS TABLE COMPONENT
     ============================================================ --}}
<div class="blogs-table-card">
    <div class="crud-toolbar">
        <div class="crud-search-wrapper" style="position: relative; flex: 1; min-width: 200px; max-width: 340px;">
            <i class="fa-solid fa-search" style="position: absolute; left: 14px; top: 50%; transform: translateY(-50%); color: #64748b; pointer-events: none;"></i>
            <input type="text" id="blogSearch" class="crud-search" placeholder="Search blogs by title, author, tags..." onkeyup="filterBlogs()">
        </div>
        <div style="display: flex; gap: 10px; flex-wrap: wrap;">
            <select id="statusFilter" class="crud-filter-select" onchange="filterBlogs()">
                <option value="">All Status</option>
                <option value="published">Published</option>
                <option value="draft">Draft</option>
            </select>
            <select id="categoryFilter" class="crud-filter-select" onchange="filterBlogs()">
                <option value="">All Categories</option>
                @foreach($categoriesList as $cat)
                    <option value="{{ $cat->name }}">{{ $cat->name }}</option>
                @endforeach
            </select>
            <button type="button" class="tb-btn" onclick="openDeleteAllModal()"><i class="fa-solid fa-skull-crossbones"></i> Delete All</button>
            <button type="button" class="tb-btn" onclick="openBulkDeleteModal()"><i class="fa-solid fa-trash"></i> Bulk Delete</button>
        </div>
    </div>

    <div id="blogsTableBody">
        @forelse($blogs as $blog)
            @php
                $blogData = [
                    'id' => $blog->id,
                    'title' => $blog->title,
                    'slug' => $blog->slug,
                    'excerpt' => $blog->excerpt,
                    'main_content' => $blog->main_content,
                    'main_image' => $blog->main_image,
                    'author' => $blog->author,
                    'category' => $blog->category,
                    'category_id' => $blog->category_id ?? null,
                    'tags' => $blog->tags,
                    'status' => $blog->status,
                    'views' => $blog->views ?? 0,
                    'reading_time' => $blog->reading_time ?? 4,
                    'meta_title' => $blog->meta_title,
                    'meta_description' => $blog->meta_description,
                    'meta_keywords' => $blog->meta_keywords,
                    'canonical_url' => $blog->canonical_url,
                    'og_image' => $blog->og_image,
                    'date_posted' => $blog->date_posted,
                    'created_at' => $blog->created_at ? $blog->created_at->format('Y-m-d H:i:s') : '',
                    'updated_at' => $blog->updated_at ? $blog->updated_at->format('Y-m-d H:i:s') : '',
                ];
            @endphp
            <div class="blog-row-item" id="blog-row-{{ $blog->id }}" data-blog='@json($blogData)'>
                <div style="display: flex; align-items: center; gap: 12px; flex: 1; min-width: 300px;">
                    <input type="checkbox" class="blog-checkbox" value="{{ $blog->id }}" onchange="updateBulkActions()" style="width: 18px; height: 18px; accent-color: var(--primary-color); cursor: pointer;">
                    @if($blog->main_image)
                        <img src="{{ asset($blog->main_image) }}" alt="" style="width: 50px; height: 50px; object-fit: cover; border-radius: 8px; border: 1px solid var(--border-color);">
                    @else
                        <div style="width: 50px; height: 50px; border-radius: 8px; background: linear-gradient(135deg, #ea580c 0%, #f97316 100%); display: flex; align-items: center; justify-content: center; color: white; font-weight: 700; font-size: 1.2rem;">
                            <i class="fa-solid fa-file-alt"></i>
                        </div>
                    @endif
                    <div>
                        <div class="blog-row-title" style="font-weight: 600; font-size: 0.92rem; color: var(--text-main); max-width: 300px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">{{ $blog->title }}</div>
                        <div style="font-size: 0.78rem; color: var(--text-muted); display: flex; align-items: center; gap: 8px; flex-wrap: wrap;">
                            <span class="blog-row-author"><i class="fa-solid fa-user"></i> {{ $blog->author }}</span>
                            <span class="blog-row-category"><i class="fa-solid fa-folder"></i> {{ $blog->category }}</span>
                            @if($blog->tags)
                                <span><i class="fa-solid fa-tags"></i> {{ Str::limit($blog->tags, 40) }}</span>
                            @endif
                        </div>
                    </div>
                </div>
                <div style="display: flex; align-items: center; gap: 12px; flex-wrap: wrap;">
                    <span class="badge-views"><i class="fa-solid fa-eye"></i> {{ number_format($blog->views ?? 0) }}</span>
                    <span class="status-badge {{ $blog->status === 'published' ? 'status-published' : 'status-draft' }}" id="status-badge-{{ $blog->id }}">
                        <i class="fa-solid {{ $blog->status === 'published' ? 'fa-circle-check' : 'fa-pen' }}"></i> {{ ucfirst($blog->status) }}
                    </span>
                    <div style="display: flex; gap: 6px;">
                        <button type="button" class="tb-btn" onclick="openEditModal({{ $blog->id }}, this)" title="Edit"><i class="fa-solid fa-pen"></i></button>
                        <button type="button" class="tb-btn" id="btn-status-{{ $blog->id }}" onclick="toggleBlogStatus({{ $blog->id }}, '{{ $blog->status }}', this)" title="Toggle Status"><i class="fa-solid fa-{{ $blog->status === 'published' ? 'pause' : 'play' }}"></i></button>
                        <button type="button" class="tb-btn" onclick="openDeleteModal({{ $blog->id }}, {{ json_encode($blog->title) }}, this)" title="Delete" style="color: #ef4444; border-color: #fecaca;"><i class="fa-solid fa-trash"></i></button>
                    </div>
                </div>
            </div>
        @empty
            <div style="padding: 60px 20px; text-align: center; color: var(--text-muted);">
                <i class="fa-solid fa-square-rss fa-3x" style="margin-bottom: 16px; opacity: 0.3;"></i>
                <p style="font-size: 1rem;">No blog articles found</p>
                <p style="font-size: 0.85rem; margin-top: 8px;">Create your first article using the AI Studio or manual editor</p>
            </div>
        @endforelse
    </div>

    {{-- Store all blogs data for JS filtering --}}
    <script>
        window.allBlogsData = [
            @foreach($blogs as $blog)
                {
                    'id': {{ $blog->id }},
                    'title': {{ json_encode($blog->title) }},
                    'slug': {{ json_encode($blog->slug) }},
                    'excerpt': {{ json_encode($blog->excerpt) }},
                    'main_content': {{ json_encode($blog->main_content ?? '') }},
                    'main_image': {{ json_encode($blog->main_image ?? '') }},
                    'author': {{ json_encode($blog->author) }},
                    'category': {{ json_encode($blog->category) }},
                    'category_id': {{ $blog->category_id ?? 'null' }},
                    'tags': {{ json_encode($blog->tags ?? '') }},
                    'status': {{ json_encode($blog->status) }},
                    'views': {{ $blog->views ?? 0 }},
                    'reading_time': {{ $blog->reading_time ?? 4 }},
                    'meta_title': {{ json_encode($blog->meta_title ?? '') }},
                    'meta_description': {{ json_encode($blog->meta_description ?? '') }},
                    'meta_keywords': {{ json_encode($blog->meta_keywords ?? '') }},
                    'canonical_url': {{ json_encode($blog->canonical_url ?? '') }},
                    'og_image': {{ json_encode($blog->og_image ?? '') }},
                    'date_posted': {{ json_encode($blog->date_posted ?? '') }},
                    'created_at': {{ json_encode($blog->created_at ? $blog->created_at->format('Y-m-d H:i:s') : '') }},
                    'updated_at': {{ json_encode($blog->updated_at ? $blog->updated_at->format('Y-m-d H:i:s') : '') }},
                }@unless($loop->last),@endunless
            @endforeach
        ];
    </script>
</div>