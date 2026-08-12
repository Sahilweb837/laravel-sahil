<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Netcoder Admin | Rich Blogging & Course Portal Control Center</title>
    <!-- Google Fonts Outfit & Inter -->
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- CKEditor 5 CDN for Rich Text WYSIWYG Formatting -->
    <script src="https://cdn.ckeditor.com/ckeditor5/39.0.1/classic/ckeditor.js"></script>
    
    <style>
        :root {
            --bg-color: #f8fafc;
            --sidebar-bg: #ffffff;
            --card-bg: #ffffff;
            --border-color: #e2e8f0;
            --primary-color: #ff5532;
            --primary-gradient: linear-gradient(135deg, #ff5532 0%, #ff8568 100%);
            --text-main: #0f172a;
            --text-muted: #64748b;
            --success: #10b981;
            --indigo: #6366f1;
            --teal: #14b8a6;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }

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
            position: absolute; border-radius: 50%; filter: blur(140px); z-index: 1; opacity: 0.15; pointer-events: none;
        }
        .circle-1 { width: 500px; height: 500px; background: var(--primary-color); top: -200px; left: 20%; }
        .circle-2 { width: 400px; height: 400px; background: var(--indigo); bottom: 10%; right: 10%; }

        /* --- Sidebar Navigation --- */
        .sidebar {
            width: 280px; background: var(--sidebar-bg); border-right: 1px solid var(--border-color);
            padding: 2.5rem 1.8rem; display: flex; flex-direction: column; position: fixed; height: 100vh; z-index: 100;
        }

        .sidebar-brand { display: flex; align-items: center; justify-content: center; margin-bottom: 3rem; }
        .admin-brand-logo-img { max-width: 100%; height: auto; object-fit: contain; }
        .sidebar-menu { list-style: none; display: flex; flex-direction: column; gap: 8px; }

        .menu-link {
            display: flex; align-items: center; gap: 14px; padding: 14px 18px; color: var(--text-muted);
            text-decoration: none; border-radius: 14px; font-weight: 500; font-size: 0.95rem; transition: all 0.3s ease; cursor: pointer;
        }
        .menu-link:hover { color: var(--text-main); background: rgba(255, 85, 50, 0.05); }
        .menu-link.active { background: rgba(255, 85, 50, 0.15); color: var(--primary-color); font-weight:700; }

        .sidebar-profile {
            margin-top: auto; background: rgba(255, 255, 255, 0.03); border: 1px solid var(--border-color);
            padding: 16px; border-radius: 18px; display: flex; align-items: center; gap: 12px;
        }

        .profile-avatar {
            width: 40px; height: 40px; background: var(--primary-gradient); border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; font-weight: 700;
        }

        /* --- Main Workspace --- */
        .workspace {
            margin-left: 280px; flex: 1; padding: 3rem; position: relative; z-index: 10; max-width: 1600px; width: calc(100% - 280px);
        }

        .workspace-header {
            display: flex; justify-content: space-between; align-items: center; margin-bottom: 3rem; flex-wrap: wrap; gap: 20px;
        }

        .header-title h1 { font-family: 'Outfit', sans-serif; font-size: clamp(1.6rem, 3vw, 2.2rem); font-weight: 700; }
        .header-actions { display: flex; align-items: center; gap: 16px; flex-wrap: wrap; }

        .btn-live-site {
            background: rgba(255, 255, 255, 0.05); border: 1px solid var(--border-color); color: var(--text-main);
            padding: 12px 20px; border-radius: 14px; text-decoration: none; font-size: 0.92rem; font-weight: 600; display: inline-flex; align-items: center; gap: 8px;
        }

        .btn-logout {
            background: rgba(239, 68, 68, 0.1); border: 1px solid rgba(239, 68, 68, 0.15); color: #fca5a5;
            padding: 12px 20px; border-radius: 14px; text-decoration: none; font-size: 0.92rem; font-weight: 600; display: inline-flex; align-items: center; gap: 8px;
        }

        .stats-grid {
            display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 20px; margin-bottom: 2.5rem;
        }

        .stat-card {
            background: var(--card-bg); border: 1px solid var(--border-color); padding: 24px; border-radius: 20px; display: flex; align-items: center; gap: 18px;
        }
        .stat-icon {
            width: 54px; height: 54px; border-radius: 16px; display: flex; align-items: center; justify-content: center; font-size: 1.4rem; flex-shrink: 0;
        }
        .stat-orange { background: rgba(255, 85, 50, 0.1); color: var(--primary-color); }
        .stat-indigo { background: rgba(99, 102, 241, 0.1); color: var(--indigo); }
        .stat-teal { background: rgba(20, 184, 166, 0.1); color: var(--teal); }
        .stat-profile { background: rgba(16, 185, 129, 0.1); color: var(--success); }

        .workspace-grid { display: grid; grid-template-columns: 1.4fr 1fr; gap: 30px; }
        @media (max-width: 1024px) {
            .workspace { margin-left: 0; width: 100%; padding: 1.5rem; }
            .sidebar { display: none; }
            .workspace-grid { grid-template-columns: 1fr; }
        }

        .panel {
            background: var(--card-bg); border: 1px solid var(--border-color); border-radius: 24px; padding: 2.2rem; box-shadow: 0 4px 20px rgba(0,0,0,0.03); margin-bottom: 30px;
        }

        .panel-header {
            display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem; padding-bottom: 1rem; border-bottom: 1px solid var(--border-color);
        }
        .panel-header h2 { font-family: 'Outfit', sans-serif; font-size: 1.3rem; font-weight: 700; display: flex; align-items: center; gap: 10px; }

        .form-group { margin-bottom: 1.5rem; }
        .form-group label { display: block; font-size: 0.88rem; font-weight: 600; color: var(--text-main); margin-bottom: 0.5rem; }

        .form-control {
            width: 100%; padding: 14px 18px; background: #f8fafc; border: 1px solid #cbd5e1; border-radius: 12px; color: #0f172a; font-family: inherit; font-size: 0.95rem; outline: none;
        }

        .btn-publish {
            background: var(--primary-gradient); color: white; border: none; padding: 14px 24px; border-radius: 12px; cursor: pointer; font-weight: 700; font-size: 0.98rem; display: flex; align-items: center; gap: 8px;
        }

        .section-card-rich {
            background: #f8fafc; border: 1px solid #cbd5e1; border-radius: 16px; padding: 1.5rem; margin-bottom: 1.2rem; position: relative;
        }

        /* --- Quick Formatting Toolbar --- */
        .toolbar-box {
            display: flex; flex-wrap: wrap; gap: 6px; background: #e2e8f0; padding: 8px; border-radius: 10px 10px 0 0; border: 1px solid #cbd5e1; border-bottom: none;
        }
        .toolbar-btn {
            background: #ffffff; border: 1px solid #cbd5e1; padding: 6px 10px; border-radius: 6px; font-size: 0.82rem; font-weight: 700; color: #334155; cursor: pointer; transition: 0.2s ease;
        }
        .toolbar-btn:hover { background: #ff5532; color: #ffffff; border-color: #ff5532; }

        .ck-editor__editable_inline { min-height: 220px; border-radius: 0 0 12px 12px !important; }

        .course-card-admin {
            padding: 16px; background: #fff; border: 1px solid #e2e8f0; border-radius: 14px; margin-bottom: 14px; display: flex; justify-content: space-between; align-items: center; gap: 15px; flex-wrap: wrap;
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
            <img src="{{ asset('images/logo.png') }}" alt="Netcoder Technology" class="admin-brand-logo-img" loading="lazy">
        </div>

        <ul class="sidebar-menu">
            <li>
                <div onclick="switchTab('cmsTab')" class="menu-link active" id="btnCmsTab">
                    <i class="fa-solid fa-square-rss"></i>
                    <span>Rich Blog Editor</span>
                </div>
            </li>
            <li>
                <div onclick="switchTab('courseTab')" class="menu-link" id="btnCourseTab">
                    <i class="fa-solid fa-graduation-cap"></i>
                    <span>Course Portal Manager</span>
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
                <h1>Admin Online Portal Control</h1>
                <p>Compose Rich Articles with Formatting Tools (H1-H3, Bold, Italic, Lists, Images, Videos)</p>
            </div>
            <div class="header-actions">
                <a href="{{ url('/clear-cache') }}" class="btn-live-site" style="background:#e0f2fe; color:#0369a1; border-color:#bae6fd;">
                    <i class="fa-solid fa-broom"></i>
                    <span>Clear Cache</span>
                </a>
                <a href="{{ url('/student/dashboard') }}" class="btn-live-site" target="_blank">
                    <i class="fa-solid fa-user-graduate"></i>
                    <span>Student Portal</span>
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
                <div class="stat-icon stat-orange"><i class="fa-solid fa-newspaper"></i></div>
                <div class="stat-details">
                    <h3>{{ $totalBlogs }}</h3>
                    <p>Rich Articles Published</p>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon stat-indigo"><i class="fa-solid fa-graduation-cap"></i></div>
                <div class="stat-details">
                    <h3>{{ count($courses) }}</h3>
                    <p>Platform Courses</p>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon stat-teal"><i class="fa-solid fa-users"></i></div>
                <div class="stat-details">
                    <h3>{{ $dbStats['users'] ?? 0 }}</h3>
                    <p>Registered Users</p>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon stat-profile"><i class="fa-solid fa-certificate"></i></div>
                <div class="stat-details">
                    <h3>{{ $dbStats['enrollments'] ?? 0 }}</h3>
                    <p>Active Enrollments</p>
                </div>
            </div>
        </div>

        <!-- Alert Notifications -->
        @if (session('success'))
            <div style="background:#dcfce7; color:#166534; padding:14px 20px; border-radius:14px; margin-bottom:2rem; border:1px solid #bbf7d0;">
                <i class="fa-solid fa-circle-check"></i> {{ session('success') }}
            </div>
        @endif
        @if (session('error'))
            <div style="background:#fee2e2; color:#991b1b; padding:14px 20px; border-radius:14px; margin-bottom:2rem; border:1px solid #fecaca;">
                <i class="fa-solid fa-circle-xmark"></i> {{ session('error') }}
            </div>
        @endif

        <!-- TAB 1: Rich Blogging System -->
        <div id="cmsTabSection">
            <div class="workspace-grid">
                <!-- Left Panel: Create or Edit Rich Article -->
                <div class="panel">
                    <div class="panel-header">
                        <h2>
                            <i class="fa-solid {{ $edit_blog ? 'fa-pen-to-square' : 'fa-wand-magic-sparkles' }}"></i>
                            <span>{{ $edit_blog ? 'Edit Rich Blog' : 'Compose Article with Rich Formatting Tools' }}</span>
                        </h2>
                    </div>

                    <form method="POST" action="{{ $edit_blog ? url('/admin/blog/update/' . $edit_blog->id) : url('/admin/blog/store') }}" enctype="multipart/form-data">
                        @csrf
                        @if ($edit_blog)
                            <input type="hidden" name="update_mode" value="1">
                            <input type="hidden" name="blog_id" value="{{ $edit_blog->id }}">
                        @endif

                        <div class="form-group">
                            <label for="title">Article Title (H1 Level Header) *</label>
                            <input type="text" name="title" id="title" class="form-control" value="{{ $edit_blog ? $edit_blog->title : '' }}" required placeholder="e.g., Master Full Stack Development in 2026">
                        </div>

                        <div class="form-group">
                            <label for="excerpt">Article Short Summary (Paragraph Intro) *</label>
                            <textarea name="excerpt" id="excerpt" rows="2" class="form-control" required placeholder="Write a compelling introductory paragraph...">{{ $edit_blog ? $edit_blog->excerpt : '' }}</textarea>
                        </div>

                        <!-- Core Content Body Paragraphs with Interactive Toolbar & WYSIWYG Editor -->
                        <div class="form-group">
                            <label for="content">Core Content Body Paragraphs (Rich Formatting Toolbar Enabled) *</label>
                            
                            <div class="toolbar-box">
                                <button type="button" class="toolbar-btn" onclick="insertTag('content', 'b')" title="Bold"><b>B</b></button>
                                <button type="button" class="toolbar-btn" onclick="insertTag('content', 'i')" title="Italic"><i>I</i></button>
                                <button type="button" class="toolbar-btn" onclick="insertTag('content', 'u')" title="Underline"><u>U</u></button>
                                <button type="button" class="toolbar-btn" onclick="insertHeading('content', 'h1')">H1</button>
                                <button type="button" class="toolbar-btn" onclick="insertHeading('content', 'h2')">H2</button>
                                <button type="button" class="toolbar-btn" onclick="insertHeading('content', 'h3')">H3</button>
                                <button type="button" class="toolbar-btn" onclick="insertTag('content', 'p')">P</button>
                                <button type="button" class="toolbar-btn" onclick="insertList('content', 'ul')"><i class="fa-solid fa-list-ul"></i> Bullet List</button>
                                <button type="button" class="toolbar-btn" onclick="insertList('content', 'ol')"><i class="fa-solid fa-list-ol"></i> Numbered List</button>
                                <button type="button" class="toolbar-btn" onclick="insertBlockquote('content')"><i class="fa-solid fa-quote-right"></i> Quote</button>
                                <button type="button" class="toolbar-btn" onclick="insertCode('content')"><i class="fa-solid fa-code"></i> Code</button>
                                <button type="button" class="toolbar-btn" onclick="insertLink('content')"><i class="fa-solid fa-link"></i> Link</button>
                            </div>

                            <textarea name="content" id="content" rows="6" class="form-control" style="border-radius:0 0 12px 12px;" placeholder="Type body text or use formatting toolbar buttons above...">{{ $edit_blog ? $edit_blog->main_content : '' }}</textarea>
                        </div>

                        <div class="form-group">
                            <label>Featured Cover Image (Auto Lazy Loaded)</label>
                            <input type="file" name="image" class="form-control" style="padding:10px;">
                        </div>

                        <!-- Rich Dynamic Sections Builder (H1, H2, H3, Paragraphs, Images, Video URLs) -->
                        <div style="border-top:1px solid #cbd5e1; margin:20px 0; padding-top:15px;">
                            <h3 style="font-size:1.05rem; font-weight:700; margin-bottom:10px;"><i class="fa-solid fa-layer-group" style="color:var(--primary-color);"></i> Rich Sub-sections (Headings, Images & Video Embeds)</h3>
                            <div id="richSectionsContainer"></div>
                            
                            <button type="button" onclick="addRichSection()" class="btn-publish" style="background:#0284c7; margin-bottom:20px; padding:10px 18px; font-size:0.88rem;">
                                <i class="fa-solid fa-plus"></i> Add Sub-Section (H1-H3, Image, Video URL)
                            </button>
                        </div>

                        <div class="form-actions" style="display:flex; gap:12px;">
                            <button type="submit" class="btn-publish">
                                <i class="fa-regular fa-paper-plane"></i>
                                <span>{{ $edit_blog ? 'Apply Updates' : 'Publish Article' }}</span>
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Right Panel: Published Blog List -->
                <div class="panel">
                    <div class="panel-header">
                        <h2><i class="fa-solid fa-list-check"></i> <span>Published Rich Blogs</span></h2>
                    </div>
                    <div class="blogs-list">
                        @foreach ($blogs as $row)
                            <div class="blog-item" style="display:flex; justify-content:space-between; align-items:center; padding:14px; background:#f8fafc; border:1px solid #e2e8f0; border-radius:14px; margin-bottom:10px;">
                                <div>
                                    <h4 style="font-size:0.95rem; font-weight:700; margin:0;">{{ $row->title }}</h4>
                                    <span style="font-size:0.78rem; color:#64748b;">Author: {{ $row->author }}</span>
                                </div>
                                <div>
                                    <a href="{{ url('/admin/blog/delete/' . $row->id) }}" class="btn-action" style="background:#fee2e2; color:#dc2626; padding:6px 12px; border-radius:8px; text-decoration:none;" onclick="return confirm('Delete article?');"><i class="fa-solid fa-trash"></i></a>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        <!-- TAB 2: Online Portal Course Manager -->
        <div id="courseTabSection" style="display:none;">
            <div class="panel">
                <div class="panel-header">
                    <h2><i class="fa-solid fa-graduation-cap"></i> <span>Online Portal Course Manager</span></h2>
                </div>

                <form method="POST" action="{{ url('/admin/course/store') }}" enctype="multipart/form-data">
                    @csrf
                    <div style="display:grid; grid-template-columns:1fr 1fr; gap:20px;">
                        <div class="form-group">
                            <label>Course Title *</label>
                            <input type="text" name="title" class="form-control" required placeholder="e.g. Master MERN Stack Development">
                        </div>
                        <div class="form-group">
                            <label>Normal Price (₹) *</label>
                            <input type="number" name="price" class="form-control" required placeholder="4999">
                        </div>
                        <div class="form-group">
                            <label>Sale Price (₹) (Optional Discount)</label>
                            <input type="number" name="sale_price" class="form-control" placeholder="2999">
                        </div>
                        <div class="form-group">
                            <label>Course Level</label>
                            <select name="level" class="form-control">
                                <option value="all_levels">All Levels</option>
                                <option value="beginner">Beginner</option>
                                <option value="intermediate">Intermediate</option>
                                <option value="advanced">Advanced</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Preview Video URL (YouTube / MP4)</label>
                            <input type="text" name="preview_video_url" class="form-control" placeholder="https://www.youtube.com/embed/pxlXyaw5Hag">
                        </div>
                        <div class="form-group">
                            <label>Course Thumbnail Image</label>
                            <input type="file" name="thumbnail" class="form-control" style="padding:10px;">
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Course Description & Syllabus Overview *</label>
                        <textarea name="description" rows="4" class="form-control" required placeholder="Describe course modules, key learning outcomes, and student requirements..."></textarea>
                    </div>

                    <button type="submit" class="btn-publish">
                        <i class="fa-solid fa-plus-circle"></i> Add Course to Student Portal
                    </button>
                </form>

                <h3 style="font-size:1.1rem; font-weight:700; margin:30px 0 15px;">Active Platform Courses</h3>
                @foreach($courses as $c)
                <div class="course-card-admin">
                    <div style="display:flex; align-items:center; gap:14px;">
                        <img src="{{ asset($c->thumbnail ?: 'images/full-stact-development.png') }}" style="width:60px; height:60px; border-radius:10px; object-fit:cover;" loading="lazy">
                        <div>
                            <h4 style="font-size:1.05rem; font-weight:700; margin:0;">{{ $c->title }}</h4>
                            <span style="font-size:0.82rem; color:#16a34a; font-weight:700;">Price: ₹{{ number_format($c->sale_price ?: $c->price) }}</span>
                        </div>
                    </div>
                    <a href="{{ url('/admin/course/delete/' . $c->id) }}" class="btn-action" style="background:#fee2e2; color:#dc2626; padding:6px 12px; border-radius:8px; text-decoration:none;" onclick="return confirm('Remove course from portal?');"><i class="fa-solid fa-trash"></i></a>
                </div>
                @endforeach
            </div>
        </div>

        <!-- TAB 3: DB Control & Tools -->
        <div id="dbTabSection" style="display:none;">
            <div class="panel">
                <div class="panel-header">
                    <h2><i class="fa-solid fa-database"></i> <span>Database Control Statistics</span></h2>
                </div>
                <p>Database: <strong>{{ $dbStats['db_name'] ?? 'MySQL' }}</strong> | PHP: <strong>v{{ $dbStats['php_version'] ?? PHP_VERSION }}</strong></p>
            </div>
        </div>

    </div>

    <script>
        // Formatting Toolbar Helper Functions
        function insertTag(targetId, tag) {
            const textarea = document.getElementById(targetId);
            const start = textarea.selectionStart;
            const end = textarea.selectionEnd;
            const text = textarea.value;
            const selectedText = text.substring(start, end) || 'Sample text';
            const replacement = `<${tag}>${selectedText}</${tag}>`;
            textarea.value = text.substring(0, start) + replacement + text.substring(end);
        }

        function insertHeading(targetId, level) {
            insertTag(targetId, level);
        }

        function insertList(targetId, type) {
            const textarea = document.getElementById(targetId);
            const start = textarea.selectionStart;
            const end = textarea.selectionEnd;
            const text = textarea.value;
            const selectedText = text.substring(start, end) || 'Item 1\nItem 2';
            const items = selectedText.split('\n').map(i => `  <li>${i.trim()}</li>`).join('\n');
            const replacement = `<${type}>\n${items}\n</${type}>`;
            textarea.value = text.substring(0, start) + replacement + text.substring(end);
        }

        function insertBlockquote(targetId) {
            insertTag(targetId, 'blockquote');
        }

        function insertCode(targetId) {
            const textarea = document.getElementById(targetId);
            const start = textarea.selectionStart;
            const end = textarea.selectionEnd;
            const text = textarea.value;
            const selectedText = text.substring(start, end) || 'console.log("Hello Netcoder!");';
            const replacement = `<pre><code>${selectedText}</code></pre>`;
            textarea.value = text.substring(0, start) + replacement + text.substring(end);
        }

        function insertLink(targetId) {
            const url = prompt('Enter URL link:', 'https://netcoder.in');
            if (url) {
                const textarea = document.getElementById(targetId);
                const start = textarea.selectionStart;
                const end = textarea.selectionEnd;
                const text = textarea.value;
                const selectedText = text.substring(start, end) || 'Click Here';
                const replacement = `<a href="${url}" target="_blank">${selectedText}</a>`;
                textarea.value = text.substring(0, start) + replacement + text.substring(end);
            }
        }

        let richSectionIndex = 0;
        function addRichSection() {
            const container = document.getElementById('richSectionsContainer');
            const div = document.createElement('div');
            const secId = `sec_content_${richSectionIndex}`;
            div.className = 'section-card-rich';
            div.innerHTML = `
                <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:10px;">
                    <strong style="font-size:0.9rem; color:#0f172a;">Sub-Section #${richSectionIndex + 1}</strong>
                    <button type="button" onclick="this.parentElement.parentElement.remove()" style="background:#fee2e2; color:#dc2626; border:none; border-radius:6px; padding:4px 8px; cursor:pointer;">Remove</button>
                </div>
                <div class="form-group">
                    <label>Heading Type</label>
                    <select name="section_heading_types[]" class="form-control">
                        <option value="h2">H2 Heading (Section Title)</option>
                        <option value="h1">H1 Heading (Main Title)</option>
                        <option value="h3">H3 Heading (Sub Topic)</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Section Heading Text</label>
                    <input type="text" name="section_titles[]" class="form-control" placeholder="Enter section heading title...">
                </div>
                <div class="form-group">
                    <label>Section Paragraph Body (Toolbar Enabled)</label>
                    <div class="toolbar-box">
                        <button type="button" class="toolbar-btn" onclick="insertTag('${secId}', 'b')"><b>B</b></button>
                        <button type="button" class="toolbar-btn" onclick="insertTag('${secId}', 'i')"><i>I</i></button>
                        <button type="button" class="toolbar-btn" onclick="insertTag('${secId}', 'u')"><u>U</u></button>
                        <button type="button" class="toolbar-btn" onclick="insertHeading('${secId}', 'h2')">H2</button>
                        <button type="button" class="toolbar-btn" onclick="insertTag('${secId}', 'p')">P</button>
                        <button type="button" class="toolbar-btn" onclick="insertList('${secId}', 'ul')"><i class="fa-solid fa-list-ul"></i> List</button>
                        <button type="button" class="toolbar-btn" onclick="insertCode('${secId}')"><i class="fa-solid fa-code"></i> Code</button>
                    </div>
                    <textarea name="section_contents[]" id="${secId}" rows="3" class="form-control" style="border-radius:0 0 12px 12px;" placeholder="Enter detailed paragraph content..."></textarea>
                </div>
                <div class="form-group">
                    <label>Video Embed URL (YouTube Video Link)</label>
                    <input type="text" name="section_video_urls[]" class="form-control" placeholder="e.g. https://www.youtube.com/embed/pxlXyaw5Hag">
                </div>
                <div class="form-group">
                    <label>Section Image (Lazy Loaded)</label>
                    <input type="file" name="section_images[]" class="form-control" style="padding:10px;">
                </div>
            `;
            container.appendChild(div);
            richSectionIndex++;
        }

        function switchTab(tabName) {
            document.getElementById('cmsTabSection').style.display = (tabName === 'cmsTab') ? 'block' : 'none';
            document.getElementById('courseTabSection').style.display = (tabName === 'courseTab') ? 'block' : 'none';
            document.getElementById('dbTabSection').style.display = (tabName === 'dbTab') ? 'block' : 'none';

            document.getElementById('btnCmsTab').classList.toggle('active', tabName === 'cmsTab');
            document.getElementById('btnCourseTab').classList.toggle('active', tabName === 'courseTab');
            document.getElementById('btnDbTab').classList.toggle('active', tabName === 'dbTab');
        }

        // Initialize CKEditor on load for core body
        document.addEventListener("DOMContentLoaded", function() {
            if (typeof ClassicEditor !== 'undefined') {
                ClassicEditor
                    .create(document.querySelector('#content'))
                    .catch(error => { console.log('CKEditor note:', error); });
            }
        });
    </script>
</body>
</html>
