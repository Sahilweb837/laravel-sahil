<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Netcoder Admin | Database & CMS Control Center</title>
    <!-- Google Fonts Outfit & Inter -->
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        :root {
            --bg-color: #f8fafc;
            --sidebar-bg: #ffffff;
            --card-bg: #ffffff;
            --border-color: #e2e8f0;
            --primary-color: #ff5532;
            --primary-gradient: linear-gradient(135deg, #ff5532 0%, #ff8568 100%);
            --primary-glow: rgba(255, 85, 50, 0.12);
            --text-main: #0f172a;
            --text-muted: #64748b;
            --success: #10b981;
            --error: #ef4444;
            --indigo: #6366f1;
            --teal: #14b8a6;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background-color: var(--bg-color);
            color: var(--text-main);
            font-family: 'Inter', system-ui, sans-serif;
            min-height: 100vh;
            display: flex;
            overflow-x: hidden;
        }

        /* --- Glowing Backdrop Visuals --- */
        .glowing-circle {
            position: absolute;
            border-radius: 50%;
            filter: blur(140px);
            z-index: 1;
            opacity: 0.15;
            pointer-events: none;
        }
        .circle-1 {
            width: 500px;
            height: 500px;
            background: var(--primary-color);
            top: -200px;
            left: 20%;
        }
        .circle-2 {
            width: 400px;
            height: 400px;
            background: var(--indigo);
            bottom: 10%;
            right: 10%;
        }

        /* --- Sidebar Navigation --- */
        .sidebar {
            width: 280px;
            background: var(--sidebar-bg);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border-right: 1px solid var(--border-color);
            padding: 2.5rem 1.8rem;
            display: flex;
            flex-direction: column;
            position: fixed;
            height: 100vh;
            z-index: 100;
        }

        .sidebar-brand {
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 3.5rem;
            padding: 0 10px;
        }

        .admin-brand-logo-container {
            max-width: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            filter: drop-shadow(0 4px 8px rgba(255, 85, 50, 0.15));
        }

        .admin-brand-logo-img {
            max-width: 100%;
            height: auto;
            object-fit: contain;
        }

        .sidebar-menu {
            list-style: none;
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .menu-link {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 14px 18px;
            color: var(--text-muted);
            text-decoration: none;
            border-radius: 14px;
            font-weight: 500;
            font-size: 0.95rem;
            transition: all 0.3s ease;
            border: 1px solid transparent;
            cursor: pointer;
        }

        .menu-link i {
            font-size: 1.1rem;
            transition: transform 0.3s ease;
        }

        .menu-link:hover {
            color: var(--text-main);
            background: rgba(255, 255, 255, 0.04);
            border-color: rgba(255, 255, 255, 0.02);
        }

        .menu-link.active {
            background: rgba(255, 85, 50, 0.15);
            border-color: rgba(255, 85, 50, 0.2);
            color: var(--primary-color);
        }

        .sidebar-profile {
            margin-top: auto;
            background: rgba(255, 255, 255, 0.03);
            border: 1px solid var(--border-color);
            padding: 16px;
            border-radius: 18px;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .profile-avatar {
            width: 40px;
            height: 40px;
            background: var(--primary-gradient);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 700;
            font-size: 1.05rem;
        }

        .profile-info h4 {
            font-size: 0.88rem;
            font-weight: 600;
            color: var(--text-main);
        }

        .profile-info p {
            font-size: 0.75rem;
            color: var(--text-muted);
        }

        /* --- Main Workspace --- */
        .workspace {
            margin-left: 280px;
            flex: 1;
            padding: 3rem;
            position: relative;
            z-index: 10;
            max-width: 1600px;
            width: calc(100% - 280px);
        }

        /* --- Workspace Top Bar --- */
        .workspace-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 3rem;
            flex-wrap: wrap;
            gap: 20px;
        }

        .header-title h1 {
            font-family: 'Outfit', sans-serif;
            font-size: clamp(1.6rem, 3vw, 2.2rem);
            font-weight: 700;
            letter-spacing: -0.5px;
            margin-bottom: 0.35rem;
        }

        .header-title p {
            color: var(--text-muted);
            font-size: clamp(0.85rem, 1.5vw, 0.95rem);
        }

        .header-actions {
            display: flex;
            align-items: center;
            gap: 16px;
            flex-wrap: wrap;
        }

        .btn-live-site {
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid var(--border-color);
            color: var(--text-main);
            padding: 12px 20px;
            border-radius: 14px;
            text-decoration: none;
            font-size: 0.92rem;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: all 0.3s ease;
        }

        .btn-live-site:hover {
            background: rgba(255, 255, 255, 0.1);
            border-color: rgba(255, 255, 255, 0.15);
            transform: translateY(-2px);
        }

        .btn-logout {
            background: rgba(239, 68, 68, 0.1);
            border: 1px solid rgba(239, 68, 68, 0.15);
            color: #fca5a5;
            padding: 12px 20px;
            border-radius: 14px;
            text-decoration: none;
            font-size: 0.92rem;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: all 0.3s ease;
        }

        .btn-logout:hover {
            background: var(--error);
            color: white;
            border-color: var(--error);
            transform: translateY(-2px);
        }

        /* --- Dashboard Statistics Grid --- */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 20px;
            margin-bottom: 2.5rem;
        }

        .stat-card {
            background: var(--card-bg);
            border: 1px solid var(--border-color);
            padding: 24px;
            border-radius: 20px;
            display: flex;
            align-items: center;
            gap: 18px;
            transition: all 0.3s ease;
        }

        .stat-card:hover {
            transform: translateY(-3px);
            border-color: rgba(255, 85, 50, 0.2);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
        }

        .stat-icon {
            width: 54px;
            height: 54px;
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.4rem;
            flex-shrink: 0;
        }

        .stat-orange { background: rgba(255, 85, 50, 0.1); color: var(--primary-color); }
        .stat-indigo { background: rgba(99, 102, 241, 0.1); color: var(--indigo); }
        .stat-teal { background: rgba(20, 184, 166, 0.1); color: var(--teal); }
        .stat-profile { background: rgba(16, 185, 129, 0.1); color: var(--success); }

        .stat-details h3 {
            font-family: 'Outfit', sans-serif;
            font-size: clamp(1.4rem, 2.5vw, 1.8rem);
            font-weight: 700;
            line-height: 1.1;
        }

        .stat-details p {
            color: var(--text-muted);
            font-size: clamp(0.78rem, 1vw, 0.85rem);
            margin-top: 4px;
        }

        /* --- Lower View & Image/Text Responsive Adjustments --- */
        .workspace-grid {
            display: grid;
            grid-template-columns: 1.4fr 1fr;
            gap: 30px;
        }

        @media (max-width: 1024px) {
            .workspace { margin-left: 0; width: 100%; padding: 1.5rem; }
            .sidebar { display: none; }
            .workspace-grid { grid-template-columns: 1fr; }
        }

        .panel {
            background: var(--card-bg);
            border: 1px solid var(--border-color);
            border-radius: 24px;
            padding: 2.2rem;
            box-shadow: 0 4px 20px rgba(0,0,0,0.03);
            margin-bottom: 30px;
        }

        .panel-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
            padding-bottom: 1rem;
            border-bottom: 1px solid var(--border-color);
        }

        .panel-header h2 {
            font-family: 'Outfit', sans-serif;
            font-size: clamp(1.1rem, 2vw, 1.35rem);
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .panel-header h2 i {
            color: var(--primary-color);
        }

        /* Form elements */
        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-group label {
            display: block;
            font-size: clamp(0.78rem, 1vw, 0.88rem);
            font-weight: 600;
            color: var(--text-main);
            margin-bottom: 0.5rem;
        }

        .form-control, .search-control, .form-select {
            width: 100%;
            padding: 14px 18px;
            background: #f8fafc;
            border: 1px solid #cbd5e1;
            border-radius: 12px;
            color: #0f172a;
            font-family: inherit;
            font-size: clamp(0.85rem, 1.2vw, 0.95rem);
            transition: all 0.3s ease;
            outline: none;
        }

        .form-control:focus, .search-control:focus, .form-select:focus {
            background: #ffffff;
            border-color: var(--primary-color);
            box-shadow: 0 0 0 4px var(--primary-glow);
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        @media (max-width: 640px) {
            .form-row { grid-template-columns: 1fr; }
        }

        .image-upload-wrapper {
            position: relative;
            border: 2px dashed #cbd5e1;
            border-radius: 14px;
            padding: 2rem;
            text-align: center;
            transition: all 0.3s ease;
            background: #f8fafc;
            cursor: pointer;
        }

        .image-upload-wrapper:hover {
            border-color: var(--primary-color);
            background: rgba(255, 85, 50, 0.02);
        }

        .upload-placeholder i {
            font-size: 2.2rem;
            color: var(--primary-color);
            margin-bottom: 10px;
            opacity: 0.8;
        }

        .image-preview-thumbnail {
            max-height: 140px;
            max-width: 100%;
            object-fit: cover;
            border-radius: 8px;
            border: 1px solid var(--border-color);
            box-shadow: 0 8px 20px rgba(0,0,0,0.1);
        }

        .btn-publish {
            flex: 1.5;
            background: var(--primary-gradient);
            color: white;
            border: none;
            padding: 15px;
            border-radius: 12px;
            cursor: pointer;
            font-weight: 600;
            font-size: 0.98rem;
            box-shadow: 0 6px 20px rgba(255, 85, 50, 0.25);
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .btn-publish:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(255, 85, 50, 0.35);
        }

        .blogs-list {
            display: flex;
            flex-direction: column;
            gap: 14px;
            max-height: 700px;
            overflow-y: auto;
            padding-right: 6px;
        }

        .blog-item {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            padding: 16px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            transition: all 0.3s ease;
        }

        .blog-item:hover {
            background: #ffffff;
            border-color: var(--primary-color);
            box-shadow: 0 8px 24px rgba(255, 85, 50, 0.06);
            transform: translateX(3px);
        }

        .blog-meta-info h4 {
            font-size: clamp(0.85rem, 1.2vw, 0.98rem);
            font-weight: 600;
            color: var(--text-main);
            margin-bottom: 4px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            max-width: 280px;
        }

        .blog-actions {
            display: flex;
            gap: 8px;
        }

        .btn-action {
            width: 38px;
            height: 38px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
            font-size: 0.92rem;
            cursor: pointer;
            transition: all 0.2s ease;
            border: none;
        }

        .alert {
            padding: 14px 20px;
            border-radius: 14px;
            margin-bottom: 2rem;
            font-size: 0.92rem;
            display: flex;
            align-items: center;
            gap: 12px;
        }
        .alert-success { background: #dcfce7; color: #166534; border: 1px solid #bbf7d0; }
        .alert-error { background: #fee2e2; color: #991b1b; border: 1px solid #fecaca; }

        /* DB Control Table List */
        .db-stat-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }
        .db-stat-table th, .db-stat-table td {
            padding: 12px 16px;
            text-align: left;
            border-bottom: 1px solid var(--border-color);
            font-size: clamp(0.8rem, 1.1vw, 0.9rem);
        }
        .db-stat-table th {
            background: #f1f5f9;
            font-weight: 700;
            color: #334155;
        }
        .badge-count {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 20px;
            background: rgba(255, 85, 50, 0.1);
            color: var(--primary-color);
            font-weight: 700;
            font-size: 0.82rem;
        }
    </style>
</head>
<body>

    <!-- Visual Glow Background Elements -->
    <div class="glowing-circle circle-1"></div>
    <div class="glowing-circle circle-2"></div>

    <!-- Sidebar Layout -->
    <div class="sidebar">
        <div class="sidebar-brand">
            <div class="admin-brand-logo-container">
                <img src="{{ asset('images/logo.png') }}" alt="Netcoder Technology" class="admin-brand-logo-img" loading="lazy">
            </div>
        </div>

        <ul class="sidebar-menu">
            <li>
                <div onclick="switchTab('cmsTab')" class="menu-link active" id="btnCmsTab">
                    <i class="fa-solid fa-square-rss"></i>
                    <span>CMS & Blog Manager</span>
                </div>
            </li>
            <li>
                <div onclick="switchTab('dbTab')" class="menu-link" id="btnDbTab">
                    <i class="fa-solid fa-database"></i>
                    <span>DB Control & Tools</span>
                </div>
            </li>
            <li>
                <a href="{{ url('/blog') }}" class="menu-link" target="_blank">
                    <i class="fa-solid fa-arrow-up-right-from-square"></i>
                    <span>View Live Website</span>
                </a>
            </li>
        </ul>

        <div class="sidebar-profile">
            <div class="profile-avatar">A</div>
            <div class="profile-info">
                <h4>System Administrator</h4>
                <p>Status: Authenticated</p>
            </div>
        </div>
    </div>

    <!-- Main Workspace -->
    <div class="workspace">
        
        <!-- Top Bar -->
        <div class="workspace-header">
            <div class="header-title">
                <h1>Admin Control Center</h1>
                <p>Manage Database Tables, Platform Statistics & Published Articles</p>
            </div>
            <div class="header-actions">
                <a href="{{ url('/clear-cache') }}" class="btn-live-site" style="background:#e0f2fe; color:#0369a1; border-color:#bae6fd;">
                    <i class="fa-solid fa-broom"></i>
                    <span>Clear Cache</span>
                </a>
                <a href="{{ url('/blog') }}" class="btn-live-site" target="_blank">
                    <i class="fa-solid fa-eye"></i>
                    <span>Preview Site</span>
                </a>
                <a href="{{ url('/auth/logout') }}" class="btn-logout">
                    <i class="fa-solid fa-power-off"></i>
                    <span>Exit Portal</span>
                </a>
            </div>
        </div>

        <!-- Dashboard Statistics Panel -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon stat-orange">
                    <i class="fa-solid fa-newspaper"></i>
                </div>
                <div class="stat-details">
                    <h3>{{ $totalBlogs }}</h3>
                    <p>Articles Published</p>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon stat-indigo">
                    <i class="fa-solid fa-users"></i>
                </div>
                <div class="stat-details">
                    <h3>{{ $dbStats['users'] ?? 0 }}</h3>
                    <p>Platform Users</p>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon stat-teal">
                    <i class="fa-solid fa-graduation-cap"></i>
                </div>
                <div class="stat-details">
                    <h3>{{ $dbStats['courses'] ?? 0 }}</h3>
                    <p>Bootcamp Courses</p>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon stat-profile">
                    <i class="fa-solid fa-certificate"></i>
                </div>
                <div class="stat-details">
                    <h3>{{ $dbStats['enrollments'] ?? 0 }}</h3>
                    <p>Active Enrollments</p>
                </div>
            </div>
        </div>

        <!-- Alert Notifications -->
        @if (session('success'))
            <div class="alert alert-success">
                <i class="fa-solid fa-circle-check"></i>
                <span>{{ session('success') }}</span>
            </div>
        @endif
        @if (session('error'))
            <div class="alert alert-error">
                <i class="fa-solid fa-circle-xmark"></i>
                <span>{{ session('error') }}</span>
            </div>
        @endif

        <!-- TAB 1: CMS Article Manager -->
        <div id="cmsTabSection">
            <div class="workspace-grid">
                <!-- Left Panel: Create or Edit Form -->
                <div class="panel">
                    <div class="panel-header">
                        <h2>
                            <i class="fa-solid {{ $edit_blog ? 'fa-pen-to-square' : 'fa-circle-plus' }}"></i>
                            <span>{{ $edit_blog ? 'Edit Blog Workspace' : 'Compose New Article' }}</span>
                        </h2>
                    </div>

                    <form method="POST" action="{{ $edit_blog ? url('/admin/blog/update/' . $edit_blog->id) : url('/admin/blog/store') }}" enctype="multipart/form-data">
                        @csrf
                        @if ($edit_blog)
                            <input type="hidden" name="update_mode" value="1">
                            <input type="hidden" name="blog_id" value="{{ $edit_blog->id }}">
                            <input type="hidden" name="current_image_path" value="{{ $edit_blog->main_image }}">
                        @endif

                        <div class="form-group">
                            <label for="title">Blog Post Title *</label>
                            <input type="text" name="title" id="title" class="form-control" value="{{ $edit_blog ? $edit_blog->title : '' }}" required placeholder="e.g., Master Algorithm Design with Python">
                        </div>

                        <div class="form-group">
                            <label for="excerpt">Excerpt / Short Description *</label>
                            <textarea name="excerpt" id="excerpt" rows="2" class="form-control" placeholder="Summarize the article briefly..." required>{{ $edit_blog ? $edit_blog->excerpt : '' }}</textarea>
                        </div>

                        <div class="form-group">
                            <label for="content">Core Body Content *</label>
                            <textarea name="content" id="content" rows="6" class="form-control" placeholder="Write the main article content here...">{{ $edit_blog ? $edit_blog->main_content : '' }}</textarea>
                        </div>

                        <div class="form-group">
                            <label>Featured Cover Image (Lazy Loaded)</label>
                            <div class="image-upload-wrapper">
                                <div class="upload-placeholder" id="uploadPlaceholder" style="{{ ($edit_blog && !empty($edit_blog->main_image)) ? 'display:none;' : '' }}">
                                    <i class="fa-regular fa-image"></i>
                                    <p>Click to select Cover Image</p>
                                </div>
                                <div class="image-preview-container" id="imagePreviewContainer" style="{{ ($edit_blog && !empty($edit_blog->main_image)) ? 'display:flex;' : 'display:none;' }}">
                                    <img src="{{ ($edit_blog && !empty($edit_blog->main_image)) ? asset($edit_blog->main_image) : '' }}" id="imagePreview" class="image-preview-thumbnail" loading="lazy">
                                    <button type="button" class="btn-remove-preview" onclick="removeImagePreview()" style="margin-top:8px;">Change Cover Image</button>
                                </div>
                                <input type="file" name="image" id="imageInput" class="image-file-input" onchange="previewMainImage(event)">
                            </div>
                        </div>

                        <div class="form-actions">
                            <button type="submit" class="btn-publish">
                                <i class="fa-regular fa-paper-plane"></i>
                                <span>{{ $edit_blog ? 'Apply Updates' : 'Publish Blog Post' }}</span>
                            </button>
                            @if ($edit_blog)
                                <a href="{{ url('/admin/dashboard') }}" class="btn-cancel">Discard Changes</a>
                            @endif
                        </div>
                    </form>
                </div>

                <!-- Right Panel: Blog Listing -->
                <div class="panel">
                    <div class="panel-header">
                        <h2><i class="fa-solid fa-list-check"></i> <span>Publications</span></h2>
                    </div>

                    <div class="search-wrapper" style="margin-bottom:16px;">
                        <input type="text" id="blogSearchInput" class="search-control" placeholder="Search articles dynamically..." onkeyup="filterBlogsList()">
                    </div>

                    <div class="blogs-list" id="blogsList">
                        @if ($blogs->isNotEmpty())
                            @foreach ($blogs as $row)
                                <div class="blog-item" data-title="{{ strtolower($row->title) }}" data-author="{{ strtolower($row->author) }}">
                                    <div style="display: flex; align-items: center; gap: 14px; flex: 1; min-width: 0;">
                                        @if (!empty($row->main_image) && file_exists(public_path($row->main_image)))
                                            <img src="{{ asset($row->main_image) }}" alt="thumbnail" loading="lazy" style="width: 50px; height: 50px; border-radius: 10px; object-fit: cover; border: 1px solid var(--border-color); flex-shrink: 0;">
                                        @else
                                            <div style="width: 50px; height: 50px; border-radius: 10px; background: rgba(255, 85, 50, 0.08); display: flex; align-items: center; justify-content: center; border: 1px solid var(--border-color); flex-shrink: 0; color: var(--primary-color);">
                                                <i class="fa-regular fa-image" style="font-size: 1.2rem;"></i>
                                            </div>
                                        @endif
                                        <div class="blog-meta-info" style="min-width: 0; flex: 1;">
                                            <h4>{{ $row->title }}</h4>
                                            <p style="font-size:0.8rem; color:var(--text-muted);">
                                                <span><i class="fa-regular fa-user"></i> {{ $row->author }}</span>
                                            </p>
                                        </div>
                                    </div>
                                    <div class="blog-actions">
                                        <a href="{{ url('/admin/dashboard?edit_id=' . $row->id) }}" class="btn-action btn-edit" title="Edit Article">
                                            <i class="fa-solid fa-pen-to-square"></i>
                                        </a>
                                        <a href="{{ url('/admin/blog/delete/' . $row->id) }}" class="btn-action btn-delete" title="Delete Article" onclick="return confirm('Permanently delete article?');">
                                            <i class="fa-solid fa-trash-can"></i>
                                        </a>
                                    </div>
                                </div>
                            @endforeach
                        @else
                            <div style="text-align:center; padding: 2rem; color: var(--text-muted);">
                                <i class="fa-regular fa-newspaper" style="font-size:2.2rem; margin-bottom:10px;"></i>
                                <p>No blog publications exist.</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- TAB 2: Database Control & Tools -->
        <div id="dbTabSection" style="display:none;">
            <div class="panel">
                <div class="panel-header">
                    <h2><i class="fa-solid fa-database"></i> <span>Database & LMS Control Statistics</span></h2>
                    <a href="{{ url('/clear-cache') }}" class="btn-publish" style="padding:8px 16px; font-size:0.85rem; text-decoration:none;"><i class="fa-solid fa-arrows-rotate"></i> Clear DB Cache</a>
                </div>

                <div style="display:grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap:20px; margin-bottom:25px;">
                    <div style="background:#f8fafc; padding:20px; border-radius:16px; border:1px solid #e2e8f0;">
                        <h4 style="color:#0f172a; font-size:1rem; margin-bottom:8px;"><i class="fa-solid fa-server" style="color:var(--primary-color);"></i> Database Environment</h4>
                        <p style="font-size:0.88rem; color:#64748b; margin:4px 0;">Database: <strong>{{ $dbStats['db_name'] ?? 'MySQL' }}</strong></p>
                        <p style="font-size:0.88rem; color:#64748b; margin:4px 0;">PHP Runtime: <strong>v{{ $dbStats['php_version'] ?? PHP_VERSION }}</strong></p>
                        <p style="font-size:0.88rem; color:#16a34a; font-weight:700; margin-top:8px;">● Connection Active</p>
                    </div>

                    <div style="background:#f8fafc; padding:20px; border-radius:16px; border:1px solid #e2e8f0;">
                        <h4 style="color:#0f172a; font-size:1rem; margin-bottom:8px;"><i class="fa-solid fa-folder-open" style="color:var(--indigo);"></i> Database Dump SQL Files</h4>
                        <p style="font-size:0.82rem; color:#64748b;">Located in <code>laravel-sahil/newdatabase/</code></p>
                        <ul style="font-size:0.85rem; color:#334155; margin-top:8px; padding-left:18px;">
                            <li><code>schema.sql</code> (22 Tables Schema)</li>
                            <li><code>seed_demo_data.sql</code> (Demo Users & Courses)</li>
                        </ul>
                    </div>
                </div>

                <h3 style="font-size:1.1rem; font-weight:700; margin-bottom:12px;">Live Table Row Counts</h3>
                <table class="db-stat-table">
                    <thead>
                        <tr>
                            <th>Table Name</th>
                            <th>Purpose / Module</th>
                            <th>Total Records</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td><code>users</code></td>
                            <td>Platform Users (Student, Instructor, Admin)</td>
                            <td><span class="badge-count">{{ $dbStats['users'] ?? 0 }}</span></td>
                            <td><span style="color:#16a34a; font-weight:700;">Healthy</span></td>
                        </tr>
                        <tr>
                            <td><code>courses</code></td>
                            <td>On-Campus & Online Bootcamp Courses</td>
                            <td><span class="badge-count">{{ $dbStats['courses'] ?? 0 }}</span></td>
                            <td><span style="color:#16a34a; font-weight:700;">Healthy</span></td>
                        </tr>
                        <tr>
                            <td><code>enrollments</code></td>
                            <td>Student Course Enrollments</td>
                            <td><span class="badge-count">{{ $dbStats['enrollments'] ?? 0 }}</span></td>
                            <td><span style="color:#16a34a; font-weight:700;">Healthy</span></td>
                        </tr>
                        <tr>
                            <td><code>quizzes</code></td>
                            <td>Assessment Quizzes & Questions</td>
                            <td><span class="badge-count">{{ $dbStats['quizzes'] ?? 0 }}</span></td>
                            <td><span style="color:#16a34a; font-weight:700;">Healthy</span></td>
                        </tr>
                        <tr>
                            <td><code>orders</code></td>
                            <td>Course Orders & Commerce</td>
                            <td><span class="badge-count">{{ $dbStats['orders'] ?? 0 }}</span></td>
                            <td><span style="color:#16a34a; font-weight:700;">Healthy</span></td>
                        </tr>
                        <tr>
                            <td><code>payments</code></td>
                            <td>Payment Gateway Records</td>
                            <td><span class="badge-count">{{ $dbStats['payments'] ?? 0 }}</span></td>
                            <td><span style="color:#16a34a; font-weight:700;">Healthy</span></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

    </div>

    <script>
        // Lazy loading observer for dynamically inserted items
        document.addEventListener("DOMContentLoaded", function() {
            if ("intersectionObserver" in window) {
                let lazyImages = document.querySelectorAll("img[loading='lazy']");
                let imageObserver = new IntersectionObserver(function(entries, observer) {
                    entries.forEach(function(entry) {
                        if (entry.isIntersecting) {
                            let image = entry.target;
                            image.style.opacity = "1";
                            imageObserver.unobserve(image);
                        }
                    });
                });
                lazyImages.forEach(function(image) {
                    imageObserver.observe(image);
                });
            }
        });

        // Tab Switching function
        function switchTab(tabName) {
            const cmsSec = document.getElementById('cmsTabSection');
            const dbSec = document.getElementById('dbTabSection');
            const btnCms = document.getElementById('btnCmsTab');
            const btnDb = document.getElementById('btnDbTab');

            if (tabName === 'dbTab') {
                cmsSec.style.display = 'none';
                dbSec.style.display = 'block';
                btnCms.classList.remove('active');
                btnDb.classList.add('active');
            } else {
                cmsSec.style.display = 'block';
                dbSec.style.display = 'none';
                btnDb.classList.remove('active');
                btnCms.classList.add('active');
            }
        }

        // Image Preview Handler
        function previewMainImage(event) {
            const input = event.target;
            const previewContainer = document.getElementById('imagePreviewContainer');
            const previewImage = document.getElementById('imagePreview');
            const placeholder = document.getElementById('uploadPlaceholder');

            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    previewImage.src = e.target.result;
                    placeholder.style.display = 'none';
                    previewContainer.style.display = 'flex';
                }
                reader.readAsDataURL(input.files[0]);
            }
        }

        function removeImagePreview() {
            const input = document.getElementById('imageInput');
            const previewContainer = document.getElementById('imagePreviewContainer');
            const placeholder = document.getElementById('uploadPlaceholder');
            input.value = '';
            previewContainer.style.display = 'none';
            placeholder.style.display = 'block';
        }

        function filterBlogsList() {
            const searchQuery = document.getElementById('blogSearchInput').value.toLowerCase().trim();
            const blogItems = document.getElementsByClassName('blog-item');
            
            for (let i = 0; i < blogItems.length; i++) {
                const title = blogItems[i].getAttribute('data-title');
                const author = blogItems[i].getAttribute('data-author');
                
                if (title.includes(searchQuery) || author.includes(searchQuery)) {
                    blogItems[i].style.display = 'flex';
                } else {
                    blogItems[i].style.display = 'none';
                }
            }
        }
    </script>
</body>
</html>
