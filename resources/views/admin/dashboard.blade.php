<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Netcoder Admin | Rich Blogging CMS, AI Studio & Analytics</title>
    <!-- Google Fonts Outfit & Inter -->
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Quill Visual Rich Text Editor CSS & JS -->
    <link href="https://cdn.quilljs.com/1.3.6/quill.snow.css" rel="stylesheet">
    <script src="https://cdn.quilljs.com/1.3.6/quill.min.js"></script>
    
    <style>
        /* Quill Snow Custom Enhancements */
        .ql-toolbar.ql-snow {
            background: #f8fafc;
            border: 1px solid #cbd5e1 !important;
            border-radius: 12px 12px 0 0;
            padding: 10px 12px;
        }
        .ql-container.ql-snow {
            border: 1px solid #cbd5e1 !important;
            border-top: none !important;
            border-radius: 0 0 12px 12px;
            font-family: 'Inter', system-ui, sans-serif;
            font-size: 0.95rem;
            background: #ffffff;
            min-height: 290px;
        }
        .ql-editor {
            min-height: 290px;
            line-height: 1.75;
            color: #1e293b;
        }
        .ql-editor p { margin-bottom: 14px; }
        .ql-editor h1, .ql-editor h2, .ql-editor h3 {
            font-family: 'Outfit', sans-serif;
            margin-top: 18px;
            margin-bottom: 10px;
            color: #0f172a;
        }
        .editor-top-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 8px;
            flex-wrap: wrap;
            gap: 10px;
        }
        .editor-tools-extra {
            display: flex;
            gap: 8px;
            align-items: center;
            flex-wrap: wrap;
        }
        .badge-wordcount {
            background: #fff8f5;
            border: 1px solid rgba(255, 85, 50, 0.25);
            color: #c2410c;
            font-size: 0.78rem;
            font-weight: 700;
            padding: 4px 10px;
            border-radius: 8px;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }
        :root {
            --bg-color: #f8fafc;
            --sidebar-bg: #ffffff;
            --card-bg: #ffffff;
            --border-color: #e2e8f0;
            --primary-color: #ff5532;
            --primary-gradient: linear-gradient(135deg, #ff5532 0%, #ff8568 100%);
            --ai-gradient: linear-gradient(135deg, #8b5cf6 0%, #6366f1 100%);
            --text-main: #0f172a;
            --text-muted: #64748b;
            --success: #10b981;
            --indigo: #6366f1;
            --teal: #14b8a6;
            --purple: #8b5cf6;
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
            position: absolute; border-radius: 50%; filter: blur(140px); z-index: 1; opacity: 0.12; pointer-events: none;
        }
        .circle-1 { width: 500px; height: 500px; background: var(--primary-color); top: -200px; left: 20%; }
        .circle-2 { width: 400px; height: 400px; background: var(--indigo); bottom: 10%; right: 10%; }

        /* --- Sidebar Navigation --- */
        .sidebar {
            width: 270px; background: var(--sidebar-bg); border-right: 1px solid var(--border-color);
            padding: 2.2rem 1.5rem; display: flex; flex-direction: column; position: fixed; height: 100vh; z-index: 100;
        }

        .sidebar-brand { display: flex; align-items: center; justify-content: center; margin-bottom: 2.5rem; }
        .admin-brand-logo-img { max-width: 100%; height: auto; object-fit: contain; }
        .sidebar-menu { list-style: none; display: flex; flex-direction: column; gap: 8px; }

        .menu-link {
            display: flex; align-items: center; gap: 14px; padding: 13px 16px; color: var(--text-muted);
            text-decoration: none; border-radius: 14px; font-weight: 500; font-size: 0.92rem; transition: all 0.25s ease; cursor: pointer;
        }
        .menu-link:hover { color: var(--text-main); background: rgba(255, 85, 50, 0.06); }
        .menu-link.active { background: rgba(255, 85, 50, 0.12); color: var(--primary-color); font-weight: 700; }

        .sidebar-profile {
            margin-top: auto; background: #f8fafc; border: 1px solid var(--border-color);
            padding: 14px; border-radius: 16px; display: flex; align-items: center; gap: 12px;
        }
        .profile-avatar {
            width: 38px; height: 38px; background: var(--primary-gradient); border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; font-weight: 700;
        }

        /* --- Main Workspace --- */
        .workspace {
            margin-left: 270px; flex: 1; padding: 2.5rem; position: relative; z-index: 10; width: calc(100% - 270px);
        }

        .workspace-header {
            display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem; flex-wrap: wrap; gap: 18px;
        }
        .header-title h1 { font-family: 'Outfit', sans-serif; font-size: clamp(1.5rem, 2.8vw, 2rem); font-weight: 700; color: #0f172a; }
        .header-title p { font-size: 0.9rem; color: #64748b; margin-top: 4px; }
        .header-actions { display: flex; align-items: center; gap: 12px; flex-wrap: wrap; }

        .btn-action-top {
            background: #ffffff; border: 1px solid var(--border-color); color: var(--text-main);
            padding: 10px 18px; border-radius: 12px; text-decoration: none; font-size: 0.88rem; font-weight: 600; display: inline-flex; align-items: center; gap: 8px; cursor: pointer; transition: 0.2s ease;
        }
        .btn-action-top:hover { border-color: var(--primary-color); color: var(--primary-color); }
        .btn-ai-sparkle {
            background: var(--ai-gradient); color: #ffffff; border: none; padding: 10px 18px; border-radius: 12px; font-weight: 700; font-size: 0.88rem; display: inline-flex; align-items: center; gap: 8px; cursor: pointer; box-shadow: 0 4px 15px rgba(139, 92, 246, 0.3); transition: 0.2s ease;
        }
        .btn-ai-sparkle:hover { transform: translateY(-2px); box-shadow: 0 6px 20px rgba(139, 92, 246, 0.4); }

        /* --- Dashboard Statistics Grid --- */
        .stats-grid {
            display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 18px; margin-bottom: 2rem;
        }
        .stat-card {
            background: var(--card-bg); border: 1px solid var(--border-color); padding: 20px 22px; border-radius: 18px; display: flex; align-items: center; gap: 16px; box-shadow: 0 4px 15px rgba(0,0,0,0.02);
        }
        .stat-icon {
            width: 50px; height: 50px; border-radius: 14px; display: flex; align-items: center; justify-content: center; font-size: 1.3rem; flex-shrink: 0;
        }
        .stat-orange { background: rgba(255, 85, 50, 0.1); color: var(--primary-color); }
        .stat-indigo { background: rgba(99, 102, 241, 0.1); color: var(--indigo); }
        .stat-teal { background: rgba(20, 184, 166, 0.1); color: var(--teal); }
        .stat-purple { background: rgba(139, 92, 246, 0.1); color: var(--purple); }
        .stat-details h3 { font-family: 'Outfit', sans-serif; font-size: 1.6rem; font-weight: 800; color: #0f172a; margin-bottom: 2px; }
        .stat-details p { font-size: 0.82rem; color: #64748b; font-weight: 500; }

        /* --- Split Workspace Editor & Live Preview Grid --- */
        .editor-preview-grid {
            display: grid; grid-template-columns: 1fr 1fr; gap: 24px; align-items: start;
        }
        @media (max-width: 1200px) {
            .editor-preview-grid { grid-template-columns: 1fr; }
        }

        .panel {
            background: var(--card-bg); border: 1px solid var(--border-color); border-radius: 20px; padding: 2rem; box-shadow: 0 4px 20px rgba(0,0,0,0.03); margin-bottom: 24px;
        }
        .panel-header {
            display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem; padding-bottom: 1rem; border-bottom: 1px solid var(--border-color);
        }
        .panel-header h2 { font-family: 'Outfit', sans-serif; font-size: 1.25rem; font-weight: 700; display: flex; align-items: center; gap: 10px; }

        .form-group { margin-bottom: 1.3rem; }
        .form-group label { display: block; font-size: 0.86rem; font-weight: 600; color: var(--text-main); margin-bottom: 0.45rem; }
        .form-control {
            width: 100%; padding: 12px 16px; background: #f8fafc; border: 1px solid #cbd5e1; border-radius: 10px; color: #0f172a; font-family: inherit; font-size: 0.92rem; outline: none; transition: border-color 0.2s ease;
        }
        .form-control:focus { border-color: var(--primary-color); background: #ffffff; }

        /* --- Rich Formatting Toolbar --- */
        .rich-toolbar-container {
            background: #f1f5f9; border: 1px solid #cbd5e1; border-bottom: none; border-radius: 10px 10px 0 0; padding: 8px 10px; display: flex; flex-wrap: wrap; gap: 5px; align-items: center;
        }
        .tb-btn {
            background: #ffffff; border: 1px solid #cbd5e1; padding: 6px 10px; border-radius: 6px; font-size: 0.8rem; font-weight: 600; color: #334155; cursor: pointer; transition: all 0.15s ease; display: inline-flex; align-items: center; gap: 4px;
        }
        .tb-btn:hover { background: var(--primary-color); color: #ffffff; border-color: var(--primary-color); }
        .tb-separator { width: 1px; height: 22px; background: #cbd5e1; margin: 0 4px; }
        .tb-select {
            padding: 5px 8px; border-radius: 6px; border: 1px solid #cbd5e1; font-size: 0.8rem; font-weight: 600; color: #334155; background: #ffffff; outline: none; cursor: pointer;
        }

        .btn-publish {
            background: var(--primary-gradient); color: white; border: none; padding: 13px 24px; border-radius: 12px; cursor: pointer; font-weight: 700; font-size: 0.95rem; display: inline-flex; align-items: center; gap: 8px; transition: 0.2s ease;
        }
        .btn-publish:hover { opacity: 0.92; transform: translateY(-1px); }

        /* --- Live Preview Box (Matches Frontend Layout) --- */
        .live-preview-card {
            background: #ffffff; border: 1px solid var(--border-color); border-radius: 20px; padding: 28px; box-shadow: 0 10px 30px rgba(0,0,0,0.03); max-height: 850px; overflow-y: auto; position: sticky; top: 30px;
        }
        .preview-badge-live {
            display: inline-flex; align-items: center; gap: 6px; background: #ecfdf5; color: #059669; font-size: 0.76rem; font-weight: 700; padding: 4px 10px; border-radius: 20px; margin-bottom: 15px; text-transform: uppercase;
        }
        .preview-badge-live span { width: 7px; height: 7px; border-radius: 50%; background: #10b981; display: inline-block; animation: pulseLive 1.5s infinite; }
        @keyframes pulseLive { 0% { opacity: 1; transform: scale(1); } 50% { opacity: 0.4; transform: scale(1.3); } 100% { opacity: 1; transform: scale(1); } }

        .pv-category { display: inline-block; background: rgba(255, 85, 50, 0.1); color: var(--primary-color); font-size: 0.78rem; font-weight: 700; padding: 4px 10px; border-radius: 16px; margin-bottom: 10px; text-transform: uppercase; }
        .pv-title { font-family: 'Outfit', sans-serif; font-size: 1.6rem; font-weight: 800; color: #0f172a; line-height: 1.25; margin-bottom: 12px; }
        .pv-meta { display: flex; gap: 14px; font-size: 0.82rem; color: #64748b; margin-bottom: 18px; padding-bottom: 14px; border-bottom: 1px solid #e2e8f0; }
        .pv-body { font-size: 0.96rem; line-height: 1.8; color: #334155; }
        .pv-body h1, .pv-body h2, .pv-body h3 { font-family: 'Outfit', sans-serif; color: #0f172a; margin: 20px 0 10px; font-weight: 700; }
        .pv-body h2 { font-size: 1.35rem; border-left: 3px solid var(--primary-color); padding-left: 10px; }
        .pv-body h3 { font-size: 1.15rem; }
        .pv-body ul, .pv-body ol { margin: 12px 0 16px 20px; }
        .pv-body blockquote { background: #fff7f5; border-left: 4px solid var(--primary-color); padding: 12px 18px; border-radius: 0 8px 8px 0; margin: 18px 0; font-style: italic; color: #1e293b; }
        .pv-body pre { background: #0f172a; color: #f8fafc; padding: 14px; border-radius: 10px; overflow-x: auto; margin: 16px 0; font-size: 0.85rem; }
        .pv-body code { background: #f1f5f9; color: var(--primary-color); padding: 2px 5px; border-radius: 4px; font-size: 0.88em; }
        .pv-body pre code { background: transparent; color: inherit; }
        .pv-body img { max-width: 100%; border-radius: 10px; margin: 15px 0; }

        /* --- Collapsible SEO Accordion --- */
        .seo-accordion-toggle {
            background: #f1f5f9; border: 1px solid #e2e8f0; padding: 12px 16px; border-radius: 10px; cursor: pointer; display: flex; justify-content: space-between; align-items: center; font-weight: 700; font-size: 0.88rem; color: #334155; margin-bottom: 12px;
        }
        .seo-accordion-content { display: none; padding: 14px; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 10px; margin-bottom: 16px; }

        /* --- Published Blogs Table List --- */
        .blogs-table-card {
            background: #fff; border: 1px solid var(--border-color); border-radius: 18px; overflow: hidden; box-shadow: 0 4px 15px rgba(0,0,0,0.02);
        }
        .blog-row-item {
            display: flex; justify-content: space-between; align-items: center; padding: 16px 20px; border-bottom: 1px solid #f1f5f9; gap: 14px; flex-wrap: wrap; transition: background 0.15s ease;
        }
        .blog-row-item:hover { background: #fafafa; }
        .blog-row-item:last-child { border-bottom: none; }
        .badge-views {
            background: #f1f5f9; color: #0f172a; padding: 4px 10px; border-radius: 20px; font-size: 0.78rem; font-weight: 700; display: inline-flex; align-items: center; gap: 5px; border: 1px solid #e2e8f0;
        }
        .badge-views i { color: var(--primary-color); }

        /* --- Modal Backdrop & Box --- */
        .admin-modal-overlay {
            position: fixed; inset: 0; background: rgba(15, 23, 42, 0.6); backdrop-filter: blur(4px); z-index: 1000; display: none; align-items: center; justify-content: center; padding: 20px;
        }
        .admin-modal-box {
            background: #ffffff; border-radius: 22px; width: 100%; max-width: 600px; box-shadow: 0 20px 50px rgba(0,0,0,0.2); overflow: hidden; animation: modalPop 0.2s ease-out;
        }
        @keyframes modalPop { from { transform: scale(0.95); opacity: 0; } to { transform: scale(1); opacity: 1; } }
        .modal-head {
            padding: 20px 24px; border-bottom: 1px solid #e2e8f0; display: flex; justify-content: space-between; align-items: center;
        }
        .modal-head h3 { font-family: 'Outfit', sans-serif; font-size: 1.25rem; font-weight: 700; }
        .modal-body { padding: 24px; max-height: 75vh; overflow-y: auto; }
        .modal-foot { padding: 16px 24px; border-top: 1px solid #e2e8f0; display: flex; justify-content: flex-end; gap: 10px; background: #f8fafc; }

        .spinner {
            display: inline-block; width: 16px; height: 16px; border: 2px solid rgba(255,255,255,0.3); border-radius: 50%; border-top-color: #fff; animation: spin 0.8s linear infinite;
        }
        @keyframes spin { to { transform: rotate(360deg); } }

        @media (max-width: 1024px) {
            .workspace { margin-left: 0; width: 100%; padding: 1.5rem; }
            .sidebar { display: none; }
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
            <img src="{{ asset('images/logo.png') }}" alt="Netcoder Technology" class="admin-brand-logo-img" loading="lazy" decoding="async">
        </div>

        <ul class="sidebar-menu">
            <li>
                <div onclick="switchTab('cmsTab')" class="menu-link active" id="btnCmsTab">
                    <i class="fa-solid fa-square-rss"></i>
                    <span>Rich Blog Studio & AI</span>
                </div>
            </li>
            <li>
                <div onclick="switchTab('analyticsTab')" class="menu-link" id="btnAnalyticsTab">
                    <i class="fa-solid fa-chart-line"></i>
                    <span>DB Analytics & Views</span>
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
                <div onclick="switchTab('backupTab')" class="menu-link" id="btnBackupTab">
                    <i class="fa-solid fa-clock-rotate-left"></i>
                    <span>Blog Backups & Restore</span>
                </div>
            </li>
            <li>
                <div onclick="switchTab('securityTab')" class="menu-link" id="btnSecurityTab">
                    <i class="fa-solid fa-shield-halved"></i>
                    <span>Security & 2FA</span>
                </div>
            </li>
            <li>
                <a href="{{ url('/admin/feedback') }}" class="menu-link">
                    <i class="fa-solid fa-comment-dots"></i>
                    <span>Feedback Submissions</span>
                </a>
            </li>
            <li>
                <a href="{{ url('/blog') }}" class="menu-link" target="_blank">
                    <i class="fa-solid fa-arrow-up-right-from-square"></i>
                    <span>View Live Website</span>
                </a>
            </li>
            <li>
                <a href="{{ url('/admin/logout') }}" class="menu-link" style="color:#ef4444;">
                    <i class="fa-solid fa-right-from-bracket"></i>
                    <span>Log Out</span>
                </a>
            </li>
        </ul>

        <div class="sidebar-profile">
            <div class="profile-avatar">{{ strtoupper(substr(session('admin_username', 'Admin'), 0, 1)) }}</div>
            <div class="profile-info" style="overflow:hidden;">
                <h4 style="font-size:0.85rem; font-weight:700; white-space:nowrap; text-overflow:ellipsis; overflow:hidden;">{{ session('admin_username', 'Administrator') }}</h4>
                <p style="font-size:0.75rem; color:#64748b; white-space:nowrap; text-overflow:ellipsis; overflow:hidden;">
                    {{ session('admin_email', 'Active Session') }}
                </p>
            </div>
        </div>
    </div>

    <!-- Main Workspace -->
    <div class="workspace">
        
        <!-- Top Bar -->
        <div class="workspace-header">
            <div class="header-title">
                <h1>Blog CMS & AI Studio Control</h1>
                <p>Compose rich SEO-friendly articles, generate AI content & images, and monitor real-time DB traffic.</p>
            </div>
            <div class="header-actions">
                <button type="button" onclick="openAiModal()" class="btn-ai-sparkle">
                    <i class="fa-solid fa-wand-magic-sparkles"></i>
                    <span>Write with ChatGPT</span>
                </button>
                <button type="button" onclick="openKeyModal()" class="btn-action-top">
                    <i class="fa-solid fa-key" style="color: {{ $hasOpenAiKey ? '#10b981' : '#f59e0b' }};"></i>
                    <span>{{ $hasOpenAiKey ? 'ChatGPT API Active' : 'Set ChatGPT Key' }}</span>
                </button>
                <a href="{{ url('/clear-cache') }}" class="btn-action-top">
                    <i class="fa-solid fa-broom"></i>
                    <span>Clear Cache</span>
                </a>
                <a href="{{ url('/auth/logout') }}" class="btn-action-top" style="color:#ef4444; border-color:#fee2e2; background:#fff5f5;">
                    <i class="fa-solid fa-power-off"></i>
                    <span>Exit</span>
                </a>
            </div>
        </div>

        <!-- Real-Time DB Analytics Stat Cards -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon stat-orange"><i class="fa-solid fa-newspaper"></i></div>
                <div class="stat-details">
                    <h3>{{ $totalBlogs }}</h3>
                    <p>Total Articles Published</p>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon stat-purple"><i class="fa-solid fa-eye"></i></div>
                <div class="stat-details">
                    <h3>{{ number_format($totalViews) }}</h3>
                    <p>Real-Time Total DB Views</p>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon stat-indigo"><i class="fa-solid fa-graduation-cap"></i></div>
                <div class="stat-details">
                    <h3>{{ count($courses) }}</h3>
                    <p>Portal Courses</p>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon stat-teal"><i class="fa-solid fa-users"></i></div>
                <div class="stat-details">
                    <h3>{{ $dbStats['users'] ?? 0 }}</h3>
                    <p>Registered Students</p>
                </div>
            </div>
            <div class="stat-card" onclick="switchTab('backupTab')" style="cursor:pointer;">
                <div class="stat-icon stat-indigo"><i class="fa-solid fa-clock-rotate-left"></i></div>
                <div class="stat-details">
                    <h3>{{ count($backups ?? []) }}</h3>
                    <p>SQL & JSON Backups</p>
                </div>
            </div>
            <a href="{{ url('/admin/feedback') }}" class="stat-card" style="cursor:pointer;text-decoration:none;color:inherit;">
                <div class="stat-icon stat-orange"><i class="fa-solid fa-comment-dots"></i></div>
                <div class="stat-details">
                    @php try { $feedbackCount = \App\Models\Feedback::count(); } catch(\Throwable $e) { $feedbackCount = 0; } @endphp
                    <h3>{{ $feedbackCount }}</h3>
                    <p>Feedback Submissions</p>
                </div>
            </a>
        </div>

        <!-- Alert Notifications -->
        @if (session('success'))
            <div style="background:#dcfce7; color:#166534; padding:14px 20px; border-radius:14px; margin-bottom:1.8rem; border:1px solid #bbf7d0;">
                <i class="fa-solid fa-circle-check"></i> {{ session('success') }}
            </div>
        @endif
        @if (session('error'))
            <div style="background:#fee2e2; color:#991b1b; padding:14px 20px; border-radius:14px; margin-bottom:1.8rem; border:1px solid #fecaca;">
                <i class="fa-solid fa-circle-xmark"></i> {{ session('error') }}
            </div>
        @endif

        <!-- TAB 1: Rich Blogging Studio & Side-by-Side Live Preview -->
        <div id="cmsTabSection">
            <div class="editor-preview-grid">
                
                <!-- LEFT COLUMN: Article Composer -->
                <div class="panel">
                    <div class="panel-header">
                        <h2>
                            <i class="fa-solid {{ $edit_blog ? 'fa-pen-to-square' : 'fa-feather-pointed' }}" style="color:var(--primary-color);"></i>
                            <span>{{ $edit_blog ? 'Edit Article' : 'Compose Rich Article' }}</span>
                        </h2>
                        @if($edit_blog)
                            <a href="{{ url('/admin/dashboard') }}" style="font-size:0.82rem; color:var(--primary-color); text-decoration:none; font-weight:700;">+ Compose New</a>
                        @endif
                    </div>

                    <form method="POST" action="{{ $edit_blog ? url('/admin/blog/update/' . $edit_blog->id) : url('/admin/blog/store') }}" enctype="multipart/form-data" id="blogForm">
                        @csrf
                        @if ($edit_blog)
                            <input type="hidden" name="update_mode" value="1">
                            <input type="hidden" name="blog_id" value="{{ $edit_blog->id }}">
                        @endif
                        <input type="hidden" name="ai_generated_image" id="aiGeneratedImagePath" value="">

                        <div class="form-group">
                            <label for="title">Article Title (H1 Level SEO Headline) *</label>
                            <input type="text" name="title" id="title" class="form-control" value="{{ $edit_blog ? $edit_blog->title : '' }}" required placeholder="e.g. Master Full Stack Web Development in 2026" oninput="updateLivePreview()">
                        </div>

                        <div class="form-group">
                            <label for="excerpt">Article Introductory Summary (Excerpt) *</label>
                            <textarea name="excerpt" id="excerpt" rows="2" class="form-control" required placeholder="A compelling 2-3 sentence overview that hooks readers..." oninput="updateLivePreview()">{{ $edit_blog ? $edit_blog->excerpt : '' }}</textarea>
                        </div>

                        <!-- Core Content Body with Advanced Quill WYSIWYG Editor -->
                        <div class="form-group">
                            <div class="editor-top-bar">
                                <label for="content" style="margin-bottom:0; font-weight:700; display:flex; align-items:center; gap:6px;">
                                    <i class="fa-solid fa-pen-to-square" style="color:var(--primary-color);"></i> 
                                    <span>Article Body Content (Full Text Tools) *</span>
                                </label>
                                <div class="editor-tools-extra">
                                    <span class="badge-wordcount" id="editorWordCount"><i class="fa-solid fa-pen-nib"></i> 0 words</span>
                                    <button type="button" class="tb-btn" onclick="insertCalloutBox()" title="Insert Pro Tip Box" style="padding:4px 9px; font-size:0.75rem;">
                                        <i class="fa-solid fa-lightbulb" style="color:#f59e0b;"></i> Tip Box
                                    </button>
                                    <button type="button" class="tb-btn" onclick="insertCustomTable()" title="Insert Comparison Table" style="padding:4px 9px; font-size:0.75rem;">
                                        <i class="fa-solid fa-table"></i> Table
                                    </button>
                                    <button type="button" class="tb-btn" onclick="toggleHtmlSource()" id="btnToggleHtml" style="padding:4px 9px; font-size:0.75rem;">
                                        <i class="fa-solid fa-code"></i> HTML Source
                                    </button>
                                </div>
                            </div>

                            <!-- Quill Visual Editor Container -->
                            <div id="quillEditorContainer" style="background:#ffffff; border-radius:12px;">
                                <div id="quillEditor">{!! $edit_blog ? $edit_blog->main_content : '' !!}</div>
                            </div>

                            <!-- Synchronized Form Textarea (Hidden by default, toggleable to Raw HTML) -->
                            <textarea name="content" id="content" rows="12" class="form-control" style="display:none; font-family:monospace; font-size:0.88rem; border-radius:12px; margin-top:8px;" placeholder="HTML source code..." oninput="updateFromRawHtml()">{{ $edit_blog ? $edit_blog->main_content : '' }}</textarea>
                        </div>

                        <!-- Featured Cover Image & AI DALL-E Image Button -->
                        <div class="form-group">
                            <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:0.45rem;">
                                <label style="margin-bottom:0;">Featured Cover Image (Listing & Social Cards)</label>
                                <button type="button" onclick="generateAiImagePrompt()" class="tb-btn" style="background:#f3e8ff; color:#7e22ce; border-color:#d8b4fe;" id="btnAiImage">
                                    <i class="fa-solid fa-wand-magic-sparkles"></i> <span>Generate with AI (DALL-E)</span>
                                </button>
                            </div>
                            <input type="file" name="image" id="imageInput" class="form-control" style="padding:9px;" onchange="previewUploadImage(this)">
                            <div id="aiImagePreviewContainer" style="display:none; margin-top:10px;">
                                <div style="display:flex; align-items:center; gap:12px; background:#faf5ff; padding:10px; border-radius:10px; border:1px solid #e9d5ff;">
                                    <img id="aiImageThumb" src="" style="width:65px; height:65px; object-fit:cover; border-radius:8px;" loading="lazy" decoding="async">
                                    <div>
                                        <p style="font-size:0.82rem; font-weight:700; color:#6b21a8; margin:0;">AI Image Generated & Assigned</p>
                                        <span style="font-size:0.75rem; color:#9333ea;">Will be saved on publish</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Collapsible SEO & Meta Settings -->
                        <div class="seo-accordion-toggle" onclick="toggleSeoSettings()">
                            <span><i class="fa-solid fa-magnifying-glass-chart" style="color:var(--primary-color); margin-right:8px;"></i> SEO Metadata & Categorization</span>
                            <i class="fa-solid fa-chevron-down" id="seoChevron"></i>
                        </div>

                        <div class="seo-accordion-content" id="seoSection">
                            <div style="display:grid; grid-template-columns:1fr 1fr; gap:14px;">
                                <div class="form-group">
                                    <label>Category</label>
                                    <input type="text" name="category" id="category" class="form-control" value="{{ $edit_blog ? $edit_blog->category : 'Web Development' }}" list="categoryList" placeholder="e.g. Web Development" oninput="updateLivePreview()">
                                    <datalist id="categoryList">
                                        <option value="Web Development">
                                        <option value="Cyber Security">
                                        <option value="Data Science & AI">
                                        <option value="Programming">
                                        <option value="Cloud Computing">
                                    </datalist>
                                </div>
                                <div class="form-group">
                                    <label>Author Name</label>
                                    <input type="text" name="author" id="author" class="form-control" value="{{ $edit_blog ? $edit_blog->author : 'Netcoder Team' }}" oninput="updateLivePreview()">
                                </div>
                            </div>

                            <div class="form-group">
                                <label>SEO Meta Title (Under 60 Chars)</label>
                                <input type="text" name="meta_title" id="meta_title" class="form-control" value="{{ $edit_blog ? $edit_blog->meta_title : '' }}" placeholder="SEO optimized title for Google search...">
                            </div>

                            <div class="form-group">
                                <label>SEO Meta Description (Under 160 Chars)</label>
                                <textarea name="meta_description" id="meta_description" rows="2" class="form-control" placeholder="Meta description for search engine results...">{{ $edit_blog ? $edit_blog->meta_description : '' }}</textarea>
                            </div>

                            <div style="display:grid; grid-template-columns:1fr 1fr; gap:14px;">
                                <div class="form-group">
                                    <label>SEO Keywords</label>
                                    <input type="text" name="meta_keywords" id="meta_keywords" class="form-control" value="{{ $edit_blog ? $edit_blog->meta_keywords : '' }}" placeholder="coding, web dev, laravel, dharamshala">
                                </div>
                                <div class="form-group">
                                    <label>Custom URL Slug</label>
                                    <input type="text" name="slug" id="slug" class="form-control" value="{{ $edit_blog ? $edit_blog->slug : '' }}" placeholder="custom-article-slug">
                                </div>
                            </div>
                        </div>

                        <!-- Dynamic Sub-Sections Builder -->
                        <div style="border-top:1px solid #e2e8f0; margin:20px 0; padding-top:16px;">
                            <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:12px;">
                                <h3 style="font-size:0.98rem; font-weight:700; margin:0;"><i class="fa-solid fa-layer-group" style="color:var(--primary-color);"></i> Sub-Sections (Optional Custom Blocks)</h3>
                                <button type="button" onclick="addRichSection()" class="tb-btn" style="background:#e0f2fe; color:#0369a1; border-color:#bae6fd;">
                                    <i class="fa-solid fa-plus"></i> Add Sub-Section
                                </button>
                            </div>
                            <div id="richSectionsContainer"></div>
                        </div>

                        <div class="form-actions" style="display:flex; gap:12px; margin-top:20px;">
                            <button type="submit" class="btn-publish">
                                <i class="fa-regular fa-paper-plane"></i>
                                <span>{{ $edit_blog ? 'Save Updates' : 'Publish Article' }}</span>
                            </button>
                        </div>
                    </form>
                </div>

                <!-- RIGHT COLUMN: Real-Time Live Preview Pane (Exact Live Site Layout) -->
                <div>
                    <div class="live-preview-card">
                        <div class="preview-badge-live">
                            <span></span> Real-Time Live Preview
                        </div>

                        <div id="pvCategory" class="pv-category">Technology</div>
                        <h1 id="pvTitle" class="pv-title">Article Title Preview</h1>
                        
                        <div class="pv-meta">
                            <span id="pvAuthor"><i class="fa-regular fa-user" style="color:var(--primary-color);"></i> Netcoder Team</span>
                            <span><i class="fa-regular fa-calendar-days" style="color:var(--primary-color);"></i> {{ date('M d, Y') }}</span>
                            <span id="pvReadTime"><i class="fa-regular fa-clock" style="color:var(--primary-color);"></i> 4 min read</span>
                        </div>

                        <!-- Ad Placeholder Notice in Preview -->
                        <div style="background:#f8fafc; border:1px dashed #cbd5e1; border-radius:10px; padding:8px; text-align:center; font-size:0.75rem; color:#94a3b8; margin-bottom:16px;">
                            <i class="fa-solid fa-rectangle-ad"></i> Responsive Google AdSense Display Slot
                        </div>

                        <div id="pvExcerpt" style="font-size:1.02rem; font-weight:500; color:#475569; margin-bottom:18px; line-height:1.7;">
                            Introductory excerpt paragraph preview will render here in real time as you compose...
                        </div>

                        <div id="pvBody" class="pv-body">
                            <p>Full article body content preview with rendered HTML tags (H1-H3, lists, quotes, code) will appear here instantly.</p>
                        </div>

                        <div id="pvSections" style="margin-top:20px;"></div>
                    </div>
                </div>

            </div>

            <!-- Published Rich Blogs Management Table -->
            <div class="panel" style="margin-top:30px;">
                <div class="panel-header">
                    <h2><i class="fa-solid fa-list-check" style="color:var(--primary-color);"></i> <span>Published Articles & Real-Time Traffic</span></h2>
                    <span style="font-size:0.85rem; color:#64748b;">Total: <strong>{{ count($blogs) }}</strong> posts</span>
                </div>

                <div class="blogs-table-card">
                    @foreach ($blogs as $row)
                        <div class="blog-row-item">
                            <div style="flex:1; min-width:240px;">
                                <h4 style="font-size:0.96rem; font-weight:700; margin:0 0 4px; color:#0f172a;">{{ $row->title }}</h4>
                                <div style="display:flex; gap:12px; font-size:0.78rem; color:#64748b; flex-wrap:wrap;">
                                    <span><i class="fa-regular fa-user"></i> {{ $row->author }}</span>
                                    <span><i class="fa-regular fa-folder"></i> {{ $row->category ?: 'General' }}</span>
                                    <span><i class="fa-regular fa-calendar"></i> {{ $row->date_posted ? \Carbon\Carbon::parse($row->date_posted)->format('M d, Y') : 'Recent' }}</span>
                                </div>
                            </div>

                            <!-- Real-Time DB View Count (Exclusively Visible to Admin) -->
                            <div>
                                <span class="badge-views">
                                    <i class="fa-solid fa-eye"></i> {{ number_format($row->views ?? 0) }} Views
                                </span>
                            </div>

                            <div style="display:flex; gap:8px; align-items:center;">
                                <a href="{{ url('/blog/' . ($row->slug ?: $row->id)) }}" target="_blank" class="tb-btn" title="View on Live Site">
                                    <i class="fa-solid fa-arrow-up-right-from-square"></i> Live
                                </a>
                                <a href="{{ url('/admin/dashboard?edit_id=' . $row->id) }}" class="tb-btn" style="background:#eff6ff; color:#2563eb; border-color:#bfdbfe;" title="Edit Article">
                                    <i class="fa-solid fa-pen-to-square"></i> Edit
                                </a>
                                <a href="{{ url('/admin/blog/delete/' . $row->id) }}" class="tb-btn" style="background:#fef2f2; color:#dc2626; border-color:#fecaca;" onclick="return confirm('Permanently delete this article?');" title="Delete Article">
                                    <i class="fa-solid fa-trash"></i>
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- TAB 2: DB Analytics Leaderboard & View Tracking -->
        <div id="analyticsTabSection" style="display:none;">
            <div class="panel">
                <div class="panel-header">
                    <h2><i class="fa-solid fa-chart-line" style="color:var(--primary-color);"></i> <span>Real-Time Blog Traffic Leaderboard (Admin Private)</span></h2>
                </div>

                <p style="color:#64748b; font-size:0.9rem; margin-bottom:20px;">
                    View counts are tracked in real-time in the MySQL database every time a visitor reads an article. In accordance with privacy settings, view counts are strictly hidden on public frontend pages and displayed exclusively in this Admin control center.
                </p>

                <div class="blogs-table-card">
                    @foreach($topBlogs as $index => $tb)
                    <div class="blog-row-item">
                        <div style="display:flex; align-items:center; gap:14px; flex:1;">
                            <span style="font-size:1.1rem; font-weight:800; color:var(--primary-color); width:28px;">#{{ $index + 1 }}</span>
                            <div>
                                <h4 style="font-size:0.98rem; font-weight:700; margin:0 0 2px;">{{ $tb->title }}</h4>
                                <span style="font-size:0.78rem; color:#64748b;">Slug: /blog/{{ $tb->slug ?: $tb->id }}</span>
                            </div>
                        </div>
                        <div>
                            <span class="badge-views" style="font-size:0.85rem; padding:6px 14px; background:#fef2f2; border-color:#fecaca; color:#b91c1c;">
                                <i class="fa-solid fa-fire"></i> {{ number_format($tb->views ?? 0) }} Total Views
                            </span>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- TAB 3: Online Course Portal Manager -->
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
                <div style="padding:14px; background:#fff; border:1px solid #e2e8f0; border-radius:14px; margin-bottom:12px; display:flex; justify-content:space-between; align-items:center; gap:14px; flex-wrap:wrap;">
                    <div style="display:flex; align-items:center; gap:14px;">
                        <img src="{{ asset($c->thumbnail ?: 'images/full-stact-development.png') }}" style="width:55px; height:55px; border-radius:10px; object-fit:cover;" loading="lazy" decoding="async">
                        <div>
                            <h4 style="font-size:1rem; font-weight:700; margin:0;">{{ $c->title }}</h4>
                            <span style="font-size:0.82rem; color:#16a34a; font-weight:700;">Price: ₹{{ number_format($c->sale_price ?: $c->price) }}</span>
                        </div>
                    </div>
                    <a href="{{ url('/admin/course/delete/' . $c->id) }}" class="tb-btn" style="background:#fee2e2; color:#dc2626; border-color:#fecaca;" onclick="return confirm('Remove course from portal?');"><i class="fa-solid fa-trash"></i></a>
                </div>
                @endforeach
            </div>
        </div>

        <!-- TAB 4: DB Control & Tools -->
        <div id="dbTabSection" style="display:none;">
            <div class="panel">
                <div class="panel-header">
                    <h2><i class="fa-solid fa-database"></i> <span>Database & Server Health Control</span></h2>
                </div>
                <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(200px, 1fr)); gap:16px;">
                    <div style="padding:16px; background:#f8fafc; border-radius:12px; border:1px solid #e2e8f0;">
                        <span style="font-size:0.8rem; color:#64748b;">Active Database</span>
                        <h4 style="font-size:1.1rem; font-weight:700; margin-top:4px;">{{ $dbStats['db_name'] ?? 'MySQL' }}</h4>
                    </div>
                    <div style="padding:16px; background:#f8fafc; border-radius:12px; border:1px solid #e2e8f0;">
                        <span style="font-size:0.8rem; color:#64748b;">PHP Engine Version</span>
                        <h4 style="font-size:1.1rem; font-weight:700; margin-top:4px;">PHP {{ $dbStats['php_version'] ?? PHP_VERSION }}</h4>
                    </div>
                    <div style="padding:16px; background:#f8fafc; border-radius:12px; border:1px solid #e2e8f0;">
                        <span style="font-size:0.8rem; color:#64748b;">Total DB Views Tracked</span>
                        <h4 style="font-size:1.1rem; font-weight:700; margin-top:4px; color:var(--primary-color);">{{ number_format($totalViews) }}</h4>
                    </div>
                </div>
            </div>
        </div>

        <!-- TAB 5: Blog Backups & 1-Click Restore -->
        <div id="backupTabSection" style="display:none;">
            <div class="panel">
                <div class="panel-header" style="flex-wrap:wrap; gap:14px;">
                    <h2>
                        <i class="fa-solid fa-clock-rotate-left" style="color:var(--primary-color);"></i>
                        <span>Blog Database Backups & 1-Click Restore</span>
                    </h2>
                    <div style="display:flex; gap:10px; flex-wrap:wrap;">
                        <button type="button" onclick="openCreateBackupModal()" class="btn-publish" style="padding:10px 18px; font-size:0.88rem;">
                            <i class="fa-solid fa-plus-circle"></i> <span>Create Instant Backup</span>
                        </button>
                        <button type="button" onclick="openUploadBackupModal()" class="btn-action-top">
                            <i class="fa-solid fa-cloud-arrow-up" style="color:#6366f1;"></i> <span>Upload & Restore File</span>
                        </button>
                    </div>
                </div>

                <div style="background:#eff6ff; border:1px solid #bfdbfe; border-radius:14px; padding:16px 20px; margin-bottom:24px; display:flex; align-items:flex-start; gap:14px;">
                    <i class="fa-solid fa-shield-halved" style="font-size:1.4rem; color:#2563eb; margin-top:2px;"></i>
                    <div style="font-size:0.88rem; color:#1e40af; line-height:1.6;">
                        <strong>Automated Protection Active:</strong> Backups are automatically generated whenever a blog article is <strong>published, updated, or deleted</strong>, as well as daily. Click <strong>Restore</strong> on any snapshot to restore all blogs and sections safely.
                    </div>
                </div>

                <div class="blogs-table-card">
                    <div style="padding:16px 20px; background:#f8fafc; border-bottom:1px solid #e2e8f0; display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:10px;">
                        <h4 style="font-size:0.95rem; font-weight:700; margin:0; color:#0f172a;">
                            <i class="fa-solid fa-file-lines" style="color:var(--primary-color);"></i> Available Blog Snapshots ({{ count($backups ?? []) }})
                        </h4>
                        <span style="font-size:0.8rem; color:#64748b;">Storage Path: <code>storage/app/backups/blogs/</code></span>
                    </div>

                    @if(isset($backups) && count($backups) > 0)
                        @foreach($backups as $bk)
                            <div class="blog-row-item" style="padding:18px 20px;">
                                <div style="flex:1; min-width:260px;">
                                    <div style="display:flex; align-items:center; gap:10px; margin-bottom:6px; flex-wrap:wrap;">
                                        <h4 style="font-size:0.98rem; font-weight:700; margin:0; color:#0f172a;">{{ $bk['formatted_date'] }}</h4>
                                        <span class="category-badge" style="font-size:0.72rem; padding:2px 8px; {{ str_contains($bk['trigger'], 'publish') ? 'background:#dcfce7; color:#166534; border-color:#bbf7d0;' : (str_contains($bk['trigger'], 'update') ? 'background:#fef3c7; color:#92400e; border-color:#fde68a;' : 'background:#f1f5f9; color:#475569; border-color:#cbd5e1;') }}">
                                            {{ $bk['trigger_label'] }}
                                        </span>
                                    </div>
                                    <div style="display:flex; gap:14px; font-size:0.8rem; color:#64748b; flex-wrap:wrap;">
                                        <span><i class="fa-solid fa-database"></i> <strong>{{ $bk['total_blogs'] }}</strong> Articles</span>
                                        @if($bk['total_sections'] !== 'N/A')
                                            <span><i class="fa-solid fa-layer-group"></i> <strong>{{ $bk['total_sections'] }}</strong> Sections</span>
                                        @endif
                                        <span><i class="fa-solid fa-hard-drive"></i> {{ $bk['file_size'] }}</span>
                                        <span><i class="fa-solid fa-code"></i> SQL + JSON</span>
                                    </div>
                                    @if(!empty($bk['note']))
                                        <p style="font-size:0.78rem; color:#64748b; margin:6px 0 0; font-style:italic;">
                                            Note: {{ $bk['note'] }}
                                        </p>
                                    @endif
                                </div>

                                <div style="display:flex; gap:8px; align-items:center; flex-wrap:wrap;">
                                    <!-- 1-Click Restore Action Form -->
                                    <form method="POST" action="{{ url('/admin/blog/backup/restore/' . $bk['filename']) }}" onsubmit="return confirm('RESTORE CONFIRMATION:\n\nAre you sure you want to restore blogs from snapshot ({{ $bk['formatted_date'] }})?\n\nThis will safely restore all blog articles and rich sections.');">
                                        @csrf
                                        <button type="submit" class="tb-btn" style="background:#dcfce7; color:#15803d; border-color:#bbf7d0; font-weight:700; padding:8px 14px;" title="Restore blogs from this backup">
                                            <i class="fa-solid fa-rotate-left"></i> Restore Now
                                        </button>
                                    </form>

                                    <!-- Download SQL -->
                                    <a href="{{ url('/admin/blog/backup/download/' . $bk['filename']) }}" class="tb-btn" style="background:#eff6ff; color:#2563eb; border-color:#bfdbfe; padding:8px 12px;" title="Download SQL Dump">
                                        <i class="fa-solid fa-download"></i> SQL
                                    </a>

                                    <!-- Delete Snapshot -->
                                    <a href="{{ url('/admin/blog/backup/delete/' . $bk['filename']) }}" class="tb-btn" style="background:#fef2f2; color:#dc2626; border-color:#fecaca; padding:8px 12px;" onclick="return confirm('Permanently delete this backup snapshot?');" title="Delete Backup">
                                        <i class="fa-solid fa-trash"></i>
                                    </a>
                                </div>
                            </div>
                        @endforeach
                    @else
                        <div style="text-align:center; padding:50px 20px; color:#64748b;">
                            <i class="fa-solid fa-clock-rotate-left" style="font-size:2.5rem; color:#cbd5e1; margin-bottom:14px;"></i>
                            <h4 style="color:#0f172a; font-weight:700; margin-bottom:6px;">No Backups Generated Yet</h4>
                            <p style="font-size:0.88rem; margin-bottom:20px;">Click below to create your first instant blog backup snapshot.</p>
                            <form method="POST" action="{{ url('/admin/blog/backup/create') }}">
                                @csrf
                                <input type="hidden" name="note" value="Initial Baseline Backup">
                                <button type="submit" class="btn-publish" style="padding:10px 20px;">
                                    <i class="fa-solid fa-floppy-disk"></i> Create Initial Backup Now
                                </button>
                            </form>
                        </div>
                    @endif
        <!-- TAB 6: Security & 2FA Management Section -->
        <div id="securityTabSection" style="display:none;">
            <div class="panel">
                <div class="panel-header">
                    <h2>
                        <i class="fa-solid fa-shield-halved" style="color:var(--primary-color);"></i>
                        <span>Security, 2FA & Administrative Access Control</span>
                    </h2>
                </div>

                <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(320px, 1fr)); gap:24px; align-items:start;">
                    <!-- Card 1: Firebase Google Auth Whitelist -->
                    <div style="background:#f8fafc; border:1px solid var(--border-color); border-radius:18px; padding:24px;">
                        <div style="display:flex; align-items:center; gap:14px; margin-bottom:18px;">
                            <div style="width:46px; height:46px; border-radius:14px; background:#e0f2fe; color:#0284c7; display:flex; align-items:center; justify-content:center; font-size:1.3rem;">
                                <i class="fa-brands fa-google"></i>
                            </div>
                            <div>
                                <h3 style="font-size:1.05rem; font-weight:700; color:#0f172a;">Google Account Whitelist</h3>
                                <p style="font-size:0.82rem; color:#64748b;">Configure allowed Google email address for 1-Click login</p>
                            </div>
                        </div>

                        <form method="POST" action="{{ url('/admin/security/update') }}">
                            @csrf
                            <div class="form-group">
                                <label style="font-size:0.84rem; font-weight:600;">Authorized Google Email(s)</label>
                                <input type="text" name="admin_allowed_email" class="form-control" 
                                       value="{{ \App\Http\Controllers\AdminAuthController::getSetting('admin_allowed_email', '') }}" 
                                       placeholder="e.g. sahil@gmail.com, admin@netcoder.in">
                                <span style="font-size:0.75rem; color:#64748b; margin-top:5px; display:block;">
                                    Comma-separate multiple emails. If left empty, any verified Google user can sign in on first setup.
                                </span>
                            </div>

                            <button type="submit" class="btn-publish" style="padding:11px 22px; font-size:0.9rem;">
                                <i class="fa-solid fa-floppy-disk"></i> Save Authorized Emails
                            </button>
                        </form>
                    </div>

                    <!-- Card 2: Active Access Status -->
                    <div style="background:#f8fafc; border:1px solid var(--border-color); border-radius:18px; padding:24px;">
                        <div style="display:flex; align-items:center; gap:14px; margin-bottom:18px;">
                            <div style="width:46px; height:46px; border-radius:14px; background:#dcfce7; color:#166534; display:flex; align-items:center; justify-content:center; font-size:1.3rem;">
                                <i class="fa-solid fa-lock"></i>
                            </div>
                            <div>
                                <h3 style="font-size:1.05rem; font-weight:700; color:#0f172a;">Authentication Status</h3>
                                <p style="font-size:0.82rem; color:#64748b;">Multi-layer protection overview</p>
                            </div>
                        </div>

                        <div style="display:flex; flex-direction:column; gap:12px; font-size:0.88rem;">
                            <div style="display:flex; justify-content:space-between; align-items:center; padding:12px 14px; background:#ffffff; border-radius:12px; border:1px solid var(--border-color);">
                                <span><i class="fa-solid fa-key" style="color:var(--primary-color); margin-right:8px;"></i> Master Password:</span>
                                <span style="background:#dcfce7; color:#166534; padding:4px 9px; border-radius:6px; font-weight:700; font-size:0.78rem;">Active (admin / admin123)</span>
                            </div>

                            <div style="display:flex; justify-content:space-between; align-items:center; padding:12px 14px; background:#ffffff; border-radius:12px; border:1px solid var(--border-color);">
                                <span><i class="fa-brands fa-google" style="color:#4285f4; margin-right:8px;"></i> Google 2FA:</span>
                                <span style="background:#e0f2fe; color:#0284c7; padding:4px 9px; border-radius:6px; font-weight:700; font-size:0.78rem;">Firebase Auth Active</span>
                            </div>

                            <div style="display:flex; justify-content:space-between; align-items:center; padding:12px 14px; background:#ffffff; border-radius:12px; border:1px solid var(--border-color);">
                                <span><i class="fa-solid fa-user-shield" style="color:#8b5cf6; margin-right:8px;"></i> Whitelisted Account:</span>
                                <span style="font-weight:600; color:#0f172a; font-size:0.82rem;">
                                    {{ \App\Http\Controllers\AdminAuthController::getSetting('admin_allowed_email') ?: 'Open (Initial Setup)' }}
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <!-- MODAL 1: ChatGPT AI Blog Creator -->
    <div class="admin-modal-overlay" id="aiBlogModal">
        <div class="admin-modal-box">
            <div class="modal-head">
                <h3 style="display:flex; align-items:center; gap:8px;">
                    <i class="fa-solid fa-wand-magic-sparkles" style="color:#8b5cf6;"></i>
                    <span>Generate Blog with ChatGPT AI</span>
                </h3>
                <button type="button" onclick="closeAiModal()" style="background:none; border:none; font-size:1.2rem; cursor:pointer; color:#64748b;">✕</button>
            </div>
            <div class="modal-body">
                <div class="form-group">
                    <label>Blog Topic / Prompt / Concept *</label>
                    <textarea id="aiTopicInput" rows="3" class="form-control" placeholder="e.g. Complete Roadmap to Master Python & Artificial Intelligence in 2026 for college students in Dharamshala"></textarea>
                </div>
                <div style="display:grid; grid-template-columns:1fr 1fr; gap:14px;">
                    <div class="form-group">
                        <label>Writing Style / Tone</label>
                        <select id="aiToneSelect" class="form-control">
                            <option value="Comprehensive Industrial Guide">Comprehensive Guide</option>
                            <option value="Practical Hands-on Tutorial">Step-by-step Tutorial</option>
                            <option value="Engaging and Inspiring">Engaging & Inspiring</option>
                            <option value="Technical and In-depth">Technical & In-depth</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Custom Title (Optional)</label>
                        <input type="text" id="aiCustomTitle" class="form-control" placeholder="Leave empty for AI title">
                    </div>
                </div>
                <div id="aiStatusNotice" style="display:none; padding:12px; border-radius:10px; font-size:0.85rem; margin-top:10px;"></div>
            </div>
            <div class="modal-foot">
                <button type="button" onclick="closeAiModal()" class="tb-btn" style="padding:10px 18px;">Cancel</button>
                <button type="button" onclick="triggerAiGeneration()" class="btn-ai-sparkle" id="btnRunAiGen">
                    <span id="aiGenBtnText"><i class="fa-solid fa-bolt"></i> Generate Full Article</span>
                </button>
            </div>
        </div>
    </div>

    <!-- MODAL 2: OpenAI API Key Config -->
    <div class="admin-modal-overlay" id="apiKeyModal">
        <div class="admin-modal-box">
            <div class="modal-head">
                <h3 style="display:flex; align-items:center; gap:8px;">
                    <i class="fa-solid fa-key" style="color:#f59e0b;"></i>
                    <span>Configure ChatGPT / OpenAI API Key</span>
                </h3>
                <button type="button" onclick="closeKeyModal()" style="background:none; border:none; font-size:1.2rem; cursor:pointer; color:#64748b;">✕</button>
            </div>
            <div class="modal-body">
                <p style="font-size:0.86rem; color:#64748b; margin-bottom:14px;">
                    Enter your OpenAI Secret Key (<code style="color:var(--primary-color);">sk-...</code>). Your key enables automated GPT-4o-mini article generation and DALL-E 3 image generation directly into your dashboard.
                </p>
                <div class="form-group">
                    <label>OpenAI Secret API Key</label>
                    <input type="password" id="openAiKeyInput" class="form-control" placeholder="sk-proj-...">
                </div>
                <div id="keyStatusNotice" style="display:none; padding:12px; border-radius:10px; font-size:0.85rem;"></div>
            </div>
            <div class="modal-foot">
                <button type="button" onclick="closeKeyModal()" class="tb-btn" style="padding:10px 18px;">Cancel</button>
                <button type="button" onclick="saveApiKey()" class="btn-publish" id="btnSaveKey">
                    <i class="fa-solid fa-floppy-disk"></i> <span>Save & Activate Key</span>
                </button>
            </div>
        </div>
    </div>

    <!-- MODAL 3: Create Instant Backup Snapshot -->
    <div class="admin-modal-overlay" id="createBackupModal">
        <div class="admin-modal-box">
            <form method="POST" action="{{ url('/admin/blog/backup/create') }}">
                @csrf
                <div class="modal-head">
                    <h3 style="display:flex; align-items:center; gap:8px;">
                        <i class="fa-solid fa-floppy-disk" style="color:var(--primary-color);"></i>
                        <span>Create Instant Blog Backup</span>
                    </h3>
                    <button type="button" onclick="closeCreateBackupModal()" style="background:none; border:none; font-size:1.2rem; cursor:pointer; color:#64748b;">✕</button>
                </div>
                <div class="modal-body">
                    <p style="font-size:0.86rem; color:#64748b; margin-bottom:16px;">
                        This will generate a complete SQL and JSON backup of all published articles, rich sections, categories, and tags stored safely in <code>storage/app/backups/blogs/</code>.
                    </p>
                    <div class="form-group">
                        <label>Backup Description / Note (Optional)</label>
                        <input type="text" name="note" class="form-control" placeholder="e.g. Pre-deployment backup before code update" value="Manual snapshot from Admin Panel">
                    </div>
                </div>
                <div class="modal-foot">
                    <button type="button" onclick="closeCreateBackupModal()" class="tb-btn" style="padding:10px 18px;">Cancel</button>
                    <button type="submit" class="btn-publish">
                        <i class="fa-solid fa-cloud-arrow-down"></i> <span>Generate Backup Now</span>
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL 4: Upload & Restore Backup File -->
    <div class="admin-modal-overlay" id="uploadBackupModal">
        <div class="admin-modal-box">
            <form method="POST" action="{{ url('/admin/blog/backup/upload-restore') }}" enctype="multipart/form-data" onsubmit="return confirm('RESTORE WARNING:\n\nRestoring from an uploaded file will replace the current blogs and sections with the uploaded data.\n\nContinue?');">
                @csrf
                <div class="modal-head">
                    <h3 style="display:flex; align-items:center; gap:8px;">
                        <i class="fa-solid fa-cloud-arrow-up" style="color:#6366f1;"></i>
                        <span>Upload & Restore Backup File</span>
                    </h3>
                    <button type="button" onclick="closeUploadBackupModal()" style="background:none; border:none; font-size:1.2rem; cursor:pointer; color:#64748b;">✕</button>
                </div>
                <div class="modal-body">
                    <p style="font-size:0.86rem; color:#64748b; margin-bottom:16px;">
                        Upload a previously saved <code>.sql</code> or <code>.json</code> blog backup file to restore all articles onto this server.
                    </p>
                    <div class="form-group">
                        <label>Select Backup File (.sql or .json) *</label>
                        <input type="file" name="backup_file" class="form-control" accept=".sql,.json" required style="padding:10px;">
                    </div>
                </div>
                <div class="modal-foot">
                    <button type="button" onclick="closeUploadBackupModal()" class="tb-btn" style="padding:10px 18px;">Cancel</button>
                    <button type="submit" class="btn-publish" style="background:var(--ai-gradient);">
                        <i class="fa-solid fa-rotate-left"></i> <span>Upload & Restore</span>
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

        // --- Quill Visual Rich Text Editor Setup ---
        let quill = null;
        let isSourceMode = false;

        document.addEventListener('DOMContentLoaded', function() {
            if (document.getElementById('quillEditor')) {
                quill = new Quill('#quillEditor', {
                    theme: 'snow',
                    placeholder: 'Compose your insightful article with full formatting tools (headings, images, code, quotes, tables, and links)...',
                    modules: {
                        toolbar: [
                            [{ 'header': [1, 2, 3, 4, 5, 6, false] }],
                            [{ 'font': [] }],
                            ['bold', 'italic', 'underline', 'strike'],
                            [{ 'color': [] }, { 'background': [] }],
                            [{ 'align': [] }],
                            [{ 'list': 'ordered'}, { 'list': 'bullet' }],
                            [{ 'indent': '-1'}, { 'indent': '+1' }],
                            ['blockquote', 'code-block'],
                            ['link', 'image', 'video'],
                            ['clean']
                        ]
                    }
                });

                // Sync Quill changes to hidden textarea and live preview
                quill.on('text-change', function() {
                    if (!isSourceMode) {
                        const html = quill.root.innerHTML;
                        document.getElementById('content').value = (html === '<p><br></p>') ? '' : html;
                        updateLivePreview();
                        updateWordCount();
                    }
                });

                updateLivePreview();
                updateWordCount();
            }
        });

        function updateWordCount() {
            if (!quill) return;
            const text = quill.getText().trim();
            const words = text ? text.split(/\s+/).filter(Boolean).length : 0;
            const badge = document.getElementById('editorWordCount');
            if (badge) {
                badge.innerHTML = `<i class="fa-solid fa-pen-nib"></i> ${words} words`;
            }
        }

        function toggleHtmlSource() {
            const quillBox = document.getElementById('quillEditorContainer');
            const rawBox = document.getElementById('content');
            const btn = document.getElementById('btnToggleHtml');

            if (!isSourceMode) {
                // Switch to raw HTML textarea
                rawBox.value = quill.root.innerHTML;
                quillBox.style.display = 'none';
                rawBox.style.display = 'block';
                rawBox.focus();
                btn.innerHTML = '<i class="fa-solid fa-eye"></i> Visual Editor';
                btn.style.background = 'var(--primary-color)';
                btn.style.color = '#ffffff';
                isSourceMode = true;
            } else {
                // Switch back to Quill visual editor
                quill.root.innerHTML = rawBox.value;
                rawBox.style.display = 'none';
                quillBox.style.display = 'block';
                btn.innerHTML = '<i class="fa-solid fa-code"></i> HTML Source';
                btn.style.background = '#ffffff';
                btn.style.color = '#334155';
                isSourceMode = false;
                updateLivePreview();
                updateWordCount();
            }
        }

        function updateFromRawHtml() {
            updateLivePreview();
        }

        function insertCalloutBox() {
            if (!quill) return;
            const range = quill.getSelection(true);
            const calloutHtml = `
                <div style="background:#fff8f5; border-left:4px solid #ff5532; padding:14px 18px; border-radius:0 10px 10px 0; margin:16px 0;">
                    <strong style="color:#ff5532;">💡 Pro Tip:</strong> Enter key insight or important takeaway here.
                </div><p><br></p>
            `;
            quill.clipboard.dangerouslyPasteHTML(range.index, calloutHtml);
        }

        function insertCustomTable() {
            if (!quill) return;
            const range = quill.getSelection(true);
            const tableHtml = `
                <table style="width:100%; border-collapse:collapse; margin:16px 0;">
                    <thead>
                        <tr style="background:#f1f5f9;">
                            <th style="border:1px solid #cbd5e1; padding:8px 12px; text-align:left;">Topic</th>
                            <th style="border:1px solid #cbd5e1; padding:8px 12px; text-align:left;">Details</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td style="border:1px solid #cbd5e1; padding:8px 12px;">Full Stack</td>
                            <td style="border:1px solid #cbd5e1; padding:8px 12px;">Frontend & Backend</td>
                        </tr>
                        <tr>
                            <td style="border:1px solid #cbd5e1; padding:8px 12px;">Data Science</td>
                            <td style="border:1px solid #cbd5e1; padding:8px 12px;">Python & ML Models</td>
                        </tr>
                    </tbody>
                </table><p><br></p>
            `;
            quill.clipboard.dangerouslyPasteHTML(range.index, tableHtml);
        }

        // --- Formatting Toolbar Functions ---
        function insertTag(targetId, tag) {
            const textarea = document.getElementById(targetId);
            const start = textarea.selectionStart;
            const end = textarea.selectionEnd;
            const text = textarea.value;
            const selectedText = text.substring(start, end) || 'Sample text';
            const replacement = `<${tag}>${selectedText}</${tag}>`;
            textarea.value = text.substring(0, start) + replacement + text.substring(end);
            textarea.focus();
            textarea.setSelectionRange(start + tag.length + 2, start + tag.length + 2 + selectedText.length);
            updateLivePreview();
        }

        function insertSelectedHeading(targetId, selectElem) {
            const tag = selectElem.value;
            if (tag) {
                insertTag(targetId, tag);
                selectElem.value = '';
            }
        }

        function insertList(targetId, type) {
            const textarea = document.getElementById(targetId);
            const start = textarea.selectionStart;
            const end = textarea.selectionEnd;
            const text = textarea.value;
            const selectedText = text.substring(start, end) || 'Key Point 1\nKey Point 2\nKey Point 3';
            const items = selectedText.split('\n').filter(i => i.trim() !== '').map(i => `  <li>${i.trim()}</li>`).join('\n');
            const replacement = `\n<${type}>\n${items}\n</${type}>\n`;
            textarea.value = text.substring(0, start) + replacement + text.substring(end);
            updateLivePreview();
        }

        function insertBlockquote(targetId) {
            const textarea = document.getElementById(targetId);
            const start = textarea.selectionStart;
            const end = textarea.selectionEnd;
            const text = textarea.value;
            const selectedText = text.substring(start, end) || 'Insert insightful quote or key takeaway callout here...';
            const replacement = `\n<blockquote>"${selectedText}"</blockquote>\n`;
            textarea.value = text.substring(0, start) + replacement + text.substring(end);
            updateLivePreview();
        }

        function insertCode(targetId) {
            const textarea = document.getElementById(targetId);
            const start = textarea.selectionStart;
            const end = textarea.selectionEnd;
            const text = textarea.value;
            const selectedText = text.substring(start, end) || '// Code snippet\nconst message = "Learn Code at Netcoder";';
            const replacement = `\n<pre><code>${selectedText}</code></pre>\n`;
            textarea.value = text.substring(0, start) + replacement + text.substring(end);
            updateLivePreview();
        }

        function insertLink(targetId) {
            const url = prompt('Enter destination URL (e.g. https://netcoder.in/courses):', 'https://netcoder.in');
            if (url) {
                const textarea = document.getElementById(targetId);
                const start = textarea.selectionStart;
                const end = textarea.selectionEnd;
                const text = textarea.value;
                const selectedText = text.substring(start, end) || 'Click Here';
                const replacement = `<a href="${url}" target="_blank">${selectedText}</a>`;
                textarea.value = text.substring(0, start) + replacement + text.substring(end);
                updateLivePreview();
            }
        }

        function insertTable(targetId) {
            const tableHtml = `\n<table>\n  <thead>\n    <tr><th>Topic</th><th>Details</th></tr>\n  </thead>\n  <tbody>\n    <tr><td>MERN Stack</td><td>React, Node.js, Express, MongoDB</td></tr>\n    <tr><td>Python AI</td><td>Pandas, NumPy, Machine Learning</td></tr>\n  </tbody>\n</table>\n`;
            const textarea = document.getElementById(targetId);
            const start = textarea.selectionStart;
            textarea.value = textarea.value.substring(0, start) + tableHtml + textarea.value.substring(start);
            updateLivePreview();
        }

        function insertDivider(targetId) {
            const textarea = document.getElementById(targetId);
            const start = textarea.selectionStart;
            textarea.value = textarea.value.substring(0, start) + '\n<hr style="margin:25px 0; border:none; border-top:1px solid #e2e8f0;">\n' + textarea.value.substring(start);
            updateLivePreview();
        }

        function clearFormatting(targetId) {
            const textarea = document.getElementById(targetId);
            const start = textarea.selectionStart;
            const end = textarea.selectionEnd;
            const text = textarea.value;
            const selectedText = text.substring(start, end);
            if (selectedText) {
                const stripped = selectedText.replace(/<[^>]*>/g, '');
                textarea.value = text.substring(0, start) + stripped + text.substring(end);
                updateLivePreview();
            }
        }

        // --- Real-Time Live Preview Sync ---
        function updateLivePreview() {
            const title = document.getElementById('title').value || 'Article Title Preview';
            const excerpt = document.getElementById('excerpt').value || 'Introductory excerpt paragraph preview...';
            const content = document.getElementById('content').value || '<p>Article body content preview...</p>';
            const category = document.getElementById('category').value || 'Web Development';
            const author = document.getElementById('author').value || 'Netcoder Team';

            document.getElementById('pvTitle').innerText = title;
            document.getElementById('pvCategory').innerText = category;
            document.getElementById('pvAuthor').innerHTML = `<i class="fa-regular fa-user" style="color:var(--primary-color);"></i> ${author}`;
            document.getElementById('pvExcerpt').innerText = excerpt;
            document.getElementById('pvBody').innerHTML = content;

            // Reading time calculation
            const wordCount = (excerpt + ' ' + content.replace(/<[^>]*>/g, '')).split(/\s+/).filter(Boolean).length;
            const readMinutes = Math.max(1, Math.ceil(wordCount / 180));
            document.getElementById('pvReadTime').innerHTML = `<i class="fa-regular fa-clock" style="color:var(--primary-color);"></i> ${readMinutes} min read`;

            // Sub-sections preview
            let secHtml = '';
            const secTitles = document.querySelectorAll('input[name="section_titles[]"]');
            const secContents = document.querySelectorAll('textarea[name="section_contents[]"]');
            const secTypes = document.querySelectorAll('select[name="section_heading_types[]"]');

            secTitles.forEach((tInput, idx) => {
                const tVal = tInput.value.trim();
                const cVal = secContents[idx] ? secContents[idx].value.trim() : '';
                const hType = secTypes[idx] ? secTypes[idx].value : 'h2';
                if (tVal || cVal) {
                    secHtml += `<div style="margin-top:20px;">`;
                    if (tVal) secHtml += `<${hType} style="font-family:'Outfit',sans-serif;color:#0f172a;margin-bottom:8px;">${tVal}</${hType}>`;
                    if (cVal) secHtml += `<div style="font-size:0.95rem;line-height:1.7;color:#334155;">${cVal}</div>`;
                    secHtml += `</div>`;
                }
            });
            document.getElementById('pvSections').innerHTML = secHtml;
        }

        // --- Sub-Sections Dynamic Builder ---
        let richSectionIndex = 0;
        function addRichSection() {
            const container = document.getElementById('richSectionsContainer');
            const div = document.createElement('div');
            const secId = `sec_content_${richSectionIndex}`;
            div.style.cssText = 'background:#f8fafc; border:1px solid #cbd5e1; border-radius:14px; padding:1.2rem; margin-bottom:1rem;';
            div.innerHTML = `
                <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:10px;">
                    <strong style="font-size:0.88rem; color:#0f172a;">Sub-Section #${richSectionIndex + 1}</strong>
                    <button type="button" onclick="this.parentElement.parentElement.remove(); updateLivePreview();" style="background:#fee2e2; color:#dc2626; border:none; border-radius:6px; padding:4px 8px; cursor:pointer; font-size:0.8rem;">Remove</button>
                </div>
                <div style="display:grid; grid-template-columns:140px 1fr; gap:10px; margin-bottom:10px;">
                    <select name="section_heading_types[]" class="form-control" style="padding:8px;" onchange="updateLivePreview()">
                        <option value="h2">H2 (Heading)</option>
                        <option value="h3">H3 (Subtopic)</option>
                        <option value="h1">H1 (Main)</option>
                    </select>
                    <input type="text" name="section_titles[]" class="form-control" placeholder="Section Heading Title..." oninput="updateLivePreview()">
                </div>
                <div class="form-group" style="margin-bottom:10px;">
                    <textarea name="section_contents[]" id="${secId}" rows="3" class="form-control" placeholder="Section content..." oninput="updateLivePreview()"></textarea>
                </div>
                <div style="display:grid; grid-template-columns:1fr 1fr; gap:10px;">
                    <input type="text" name="section_video_urls[]" class="form-control" placeholder="YouTube Video URL (optional)">
                    <input type="file" name="section_images[]" class="form-control" style="padding:7px;">
                </div>
            `;
            container.appendChild(div);
            richSectionIndex++;
        }

        // --- SEO Accordion Toggle ---
        function toggleSeoSettings() {
            const sec = document.getElementById('seoSection');
            const chev = document.getElementById('seoChevron');
            if (sec.style.display === 'block') {
                sec.style.display = 'none';
                chev.className = 'fa-solid fa-chevron-down';
            } else {
                sec.style.display = 'block';
                chev.className = 'fa-solid fa-chevron-up';
            }
        }

        // --- Image Preview for Uploads ---
        function previewUploadImage(input) {
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    document.getElementById('aiImageThumb').src = e.target.result;
                    document.getElementById('aiImagePreviewContainer').style.display = 'block';
                };
                reader.readAsDataURL(input.files[0]);
            }
        }

        // --- Tab Switcher ---
        function switchTab(tabName) {
            document.getElementById('cmsTabSection').style.display = (tabName === 'cmsTab') ? 'block' : 'none';
            document.getElementById('analyticsTabSection').style.display = (tabName === 'analyticsTab') ? 'block' : 'none';
            document.getElementById('courseTabSection').style.display = (tabName === 'courseTab') ? 'block' : 'none';
            document.getElementById('dbTabSection').style.display = (tabName === 'dbTab') ? 'block' : 'none';
            document.getElementById('backupTabSection').style.display = (tabName === 'backupTab') ? 'block' : 'none';
            if (document.getElementById('securityTabSection')) {
                document.getElementById('securityTabSection').style.display = (tabName === 'securityTab') ? 'block' : 'none';
            }

            document.getElementById('btnCmsTab').classList.toggle('active', tabName === 'cmsTab');
            document.getElementById('btnAnalyticsTab').classList.toggle('active', tabName === 'analyticsTab');
            document.getElementById('btnCourseTab').classList.toggle('active', tabName === 'courseTab');
            document.getElementById('btnDbTab').classList.toggle('active', tabName === 'dbTab');
            document.getElementById('btnBackupTab').classList.toggle('active', tabName === 'backupTab');
            if (document.getElementById('btnSecurityTab')) {
                document.getElementById('btnSecurityTab').classList.toggle('active', tabName === 'securityTab');
            }
        }

        // --- Modal Handlers ---
        function openAiModal() {
            document.getElementById('aiBlogModal').style.display = 'flex';
            document.getElementById('aiTopicInput').focus();
        }
        function closeAiModal() {
            document.getElementById('aiBlogModal').style.display = 'none';
        }

        function openKeyModal() {
            const savedKey = localStorage.getItem('openai_api_key') || '';
            if (savedKey) {
                document.getElementById('openAiKeyInput').value = savedKey;
            }
            document.getElementById('apiKeyModal').style.display = 'flex';
        }
        function closeKeyModal() {
            document.getElementById('apiKeyModal').style.display = 'none';
        }

        function openCreateBackupModal() {
            document.getElementById('createBackupModal').style.display = 'flex';
        }
        function closeCreateBackupModal() {
            document.getElementById('createBackupModal').style.display = 'none';
        }

        function openUploadBackupModal() {
            document.getElementById('uploadBackupModal').style.display = 'flex';
        }
        function closeUploadBackupModal() {
            document.getElementById('uploadBackupModal').style.display = 'none';
        }

        // --- Save OpenAI Key Action ---
        function saveApiKey() {
            const key = document.getElementById('openAiKeyInput').value.trim();
            const notice = document.getElementById('keyStatusNotice');
            const btn = document.getElementById('btnSaveKey');

            if (!key) {
                notice.style.display = 'block';
                notice.style.background = '#fee2e2';
                notice.style.color = '#991b1b';
                notice.innerText = 'Please enter a valid OpenAI API key.';
                return;
            }

            btn.disabled = true;
            btn.innerHTML = '<span class="spinner"></span> Saving...';

            localStorage.setItem('openai_api_key', key);

            fetch('{{ url("/admin/api/ai/save-key") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                },
                body: JSON.stringify({ api_key: key })
            })
            .then(res => res.json())
            .then(data => {
                btn.disabled = false;
                btn.innerHTML = '<i class="fa-solid fa-floppy-disk"></i> Save & Activate Key';
                notice.style.display = 'block';
                if (data.success) {
                    notice.style.background = '#dcfce7';
                    notice.style.color = '#166534';
                    notice.innerText = 'Key configured successfully!';
                    setTimeout(() => { closeKeyModal(); location.reload(); }, 1200);
                } else {
                    notice.style.background = '#fee2e2';
                    notice.style.color = '#991b1b';
                    notice.innerText = data.message || 'Error saving key';
                }
            })
            .catch(err => {
                btn.disabled = false;
                btn.innerHTML = '<i class="fa-solid fa-floppy-disk"></i> Save & Activate Key';
                notice.style.display = 'block';
                notice.style.background = '#dcfce7';
                notice.style.color = '#166534';
                notice.innerText = 'Key saved in browser storage.';
                setTimeout(() => { closeKeyModal(); }, 1200);
            });
        }

        // --- ChatGPT AI Blog Generator Action ---
        function triggerAiGeneration() {
            const topic = document.getElementById('aiTopicInput').value.trim();
            const tone = document.getElementById('aiToneSelect').value;
            const customTitle = document.getElementById('aiCustomTitle').value.trim();
            const notice = document.getElementById('aiStatusNotice');
            const btn = document.getElementById('btnRunAiGen');
            const key = localStorage.getItem('openai_api_key') || '';

            if (!topic && !customTitle) {
                notice.style.display = 'block';
                notice.style.background = '#fee2e2';
                notice.style.color = '#991b1b';
                notice.innerText = 'Please provide a topic or prompt for ChatGPT.';
                return;
            }

            btn.disabled = true;
            btn.innerHTML = '<span class="spinner"></span> Writing Article with AI...';
            notice.style.display = 'block';
            notice.style.background = '#eff6ff';
            notice.style.color = '#1e40af';
            notice.innerText = 'ChatGPT is creating your SEO-optimized blog article...';

            fetch('{{ url("/admin/api/ai/generate-blog") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                },
                body: JSON.stringify({
                    topic: topic,
                    tone: tone,
                    custom_title: customTitle,
                    api_key: key
                })
            })
            .then(res => res.json())
            .then(res => {
                btn.disabled = false;
                btn.innerHTML = '<i class="fa-solid fa-bolt"></i> Generate Full Article';

                if (res.success && res.data) {
                    const d = res.data;
                    document.getElementById('title').value = d.title || '';
                    document.getElementById('excerpt').value = d.excerpt || '';
                    document.getElementById('content').value = d.content || '';
                    if (d.category) document.getElementById('category').value = d.category;
                    if (d.slug) document.getElementById('slug').value = d.slug;
                    if (d.meta_title) document.getElementById('meta_title').value = d.meta_title;
                    if (d.meta_description) document.getElementById('meta_description').value = d.meta_description;
                    if (d.meta_keywords) document.getElementById('meta_keywords').value = d.meta_keywords;

                    notice.style.background = '#dcfce7';
                    notice.style.color = '#166534';
                    notice.innerText = '✨ Article written and loaded into editor!';
                    
                    updateLivePreview();
                    setTimeout(() => { closeAiModal(); }, 900);
                } else {
                    notice.style.background = '#fee2e2';
                    notice.style.color = '#991b1b';
                    notice.innerText = res.message || 'AI generation failed.';
                }
            })
            .catch(err => {
                btn.disabled = false;
                btn.innerHTML = '<i class="fa-solid fa-bolt"></i> Generate Full Article';
                notice.style.background = '#fee2e2';
                notice.style.color = '#991b1b';
                notice.innerText = 'Network error during AI generation.';
            });
        }

        // --- AI DALL-E Image Generation Action ---
        function generateAiImagePrompt() {
            const title = document.getElementById('title').value.trim();
            const promptVal = prompt('Enter image prompt for DALL-E:', title ? `Illustration for ${title}` : 'Modern 3D tech computer coding banner');
            
            if (promptVal) {
                const btn = document.getElementById('btnAiImage');
                const originalHtml = btn.innerHTML;
                const key = localStorage.getItem('openai_api_key') || '';

                btn.disabled = true;
                btn.innerHTML = '<span class="spinner" style="border-top-color:#7e22ce;"></span> Generating DALL-E Image...';

                fetch('{{ url("/admin/api/ai/generate-image") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken
                    },
                    body: JSON.stringify({
                        prompt: promptVal,
                        api_key: key
                    })
                })
                .then(res => res.json())
                .then(res => {
                    btn.disabled = false;
                    btn.innerHTML = originalHtml;
                    if (res.success && res.image_url) {
                        document.getElementById('aiGeneratedImagePath').value = res.image_url;
                        document.getElementById('aiImageThumb').src = res.full_url;
                        document.getElementById('aiImagePreviewContainer').style.display = 'block';
                        alert('DALL-E AI Image generated and assigned successfully!');
                    } else {
                        alert('AI Image Note: ' + (res.message || 'Please configure your OpenAI API Key first.'));
                        if (!key) openKeyModal();
                    }
                })
                .catch(err => {
                    btn.disabled = false;
                    btn.innerHTML = originalHtml;
                    alert('Network error while generating AI image.');
                });
            }
        }

        // Initial trigger on load to populate live preview and handle hash tab
        document.addEventListener("DOMContentLoaded", function() {
            updateLivePreview();

            const hash = window.location.hash;
            if (hash === '#backupTabSection' || hash === '#backupTab') {
                switchTab('backupTab');
            } else if (hash === '#analyticsTabSection' || hash === '#analyticsTab') {
                switchTab('analyticsTab');
            } else if (hash === '#courseTabSection' || hash === '#courseTab') {
                switchTab('courseTab');
            } else if (hash === '#dbTabSection' || hash === '#dbTab') {
                switchTab('dbTab');
            }
        });
    </script>
</body>
</html>
