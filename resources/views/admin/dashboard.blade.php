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
            --bg-color: #f1f5f9;
            --sidebar-bg: #ffffff;
            --card-bg: #ffffff;
            --border-color: #cbd5e1;
            --primary-color: #ea580c; /* richer orange */
            --primary-gradient: linear-gradient(135deg, #f97316 0%, #ea580c 100%);
            --ai-gradient: linear-gradient(135deg, #a855f7 0%, #6366f1 100%);
            --text-main: #0f172a;
            --text-muted: #475569;
            --success: #059669;
            --indigo: #4f46e5;
            --teal: #0d9488;
            --purple: #9333ea;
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
        .header-title { display: flex; align-items: center; gap: 12px; }
        .header-brand { display: flex; align-items: center; gap: 10px; }
        .header-brand h1 { font-family: 'Outfit', sans-serif; font-size: clamp(1.2rem, 2.5vw, 1.7rem); font-weight: 700; color: #0f172a; margin: 0; line-height: 1.2; }
        .header-brand p { font-size: 0.8rem; color: #64748b; margin: 2px 0 0; line-height: 1.2; }
        .header-brand img { height: 36px; width: auto; object-fit: contain; }
        .header-actions { display: flex; align-items: center; gap: 12px; flex-wrap: wrap; }

        .sidebar-toggle {
            display: none; background: #ffffff; border: 1px solid var(--border-color); color: var(--text-main);
            padding: 10px 12px; border-radius: 10px; cursor: pointer; font-size: 1.1rem;
            align-items: center; justify-content: center; transition: 0.2s ease;
        }
        .sidebar-toggle:hover { border-color: var(--primary-color); color: var(--primary-color); background: #fff8f5; }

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
        /* --- Blog Status Badges --- */
        .status-badge {
            display: inline-flex; align-items: center; gap: 5px; font-size: 0.72rem; font-weight: 700; padding: 3px 9px; border-radius: 20px; text-transform: uppercase; letter-spacing: 0.02em;
        }
        .status-published { background: #dcfce7; color: #166534; border: 1px solid #bbf7d0; }
        .status-draft { background: #fef3c7; color: #92400e; border: 1px solid #fde68a; }
        /* --- CRUD Table Toolbar --- */
        .crud-toolbar {
            display: flex; justify-content: space-between; align-items: center; padding: 16px 20px; border-bottom: 1px solid #e2e8f0; gap: 14px; flex-wrap: wrap; background: #f8fafc;
        }
        .crud-search {
            flex: 1; min-width: 200px; max-width: 340px; padding: 9px 14px 9px 36px; border: 1px solid #cbd5e1; border-radius: 10px; font-size: 0.88rem; color: #0f172a; background: #ffffff url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='%2364748b' viewBox='0 0 16 16'%3E%3Cpath d='M11.742 10.344a6.5 6.5 0 1 0-1.397 1.398h-.001c.03.04.062.078.098.115l3.85 3.85a1 1 0 0 0 1.415-1.414l-3.85-3.85a1.007 1.007 0 0 0-.115-.099zm-5.242 1.156a5.5 5.5 0 1 1 0-11 5.5 5.5 0 0 1 0 11z'/%3E%3C/svg%3E") no-repeat 11px center / 14px; outline: none; transition: border-color 0.2s;
        }
        .crud-search:focus { border-color: var(--primary-color); }
        .crud-filter-select {
            padding: 9px 12px; border: 1px solid #cbd5e1; border-radius: 10px; font-size: 0.85rem; color: #334155; background: #ffffff; outline: none; cursor: pointer;
        }
        /* --- Edit Modal Wide --- */
        .admin-modal-box-wide {
            background: #ffffff; border-radius: 22px; width: 100%; max-width: 820px; max-height: 92vh; box-shadow: 0 20px 50px rgba(0,0,0,0.2); overflow: hidden; display: flex; flex-direction: column; animation: modalPop 0.2s ease-out;
        }
        .modal-body-scroll { flex: 1; overflow-y: auto; padding: 24px; }
        .edit-form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
        @media (max-width: 640px) { .edit-form-grid { grid-template-columns: 1fr; } }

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

        @media (max-width: 1117px) {
            .sidebar {
                transform: translateX(-100%);
                transition: transform 0.3s ease;
                box-shadow: 4px 0 20px rgba(0,0,0,0.15);
            }
            .sidebar.open {
                transform: translateX(0);
            }
            .workspace { margin-left: 0; width: 100%; padding: 1.5rem; }
            .sidebar-overlay {
                display: block;
                position: fixed; inset: 0; background: rgba(15,23,42,0.5); backdrop-filter: blur(4px);
                z-index: 99; opacity: 0; visibility: hidden; transition: all 0.3s ease;
            }
            .sidebar-overlay.visible { opacity: 1; visibility: visible; }
            .sidebar-toggle { display: flex !important; }
        }
        @media (min-width: 1118px) {
            .sidebar-overlay { display: none !important; }
            .sidebar { transform: none !important; }
        }
    </style>
</head>
<body>

    <!-- Visual Glow Background Elements -->
    <div class="glowing-circle circle-1"></div>
    <div class="glowing-circle circle-2"></div>

    <!-- Sidebar Overlay (Mobile) -->
    <div class="sidebar-overlay" id="sidebarOverlay" onclick="toggleSidebar()"></div>

    <!-- Sidebar Layout -->
    <div class="sidebar" id="sidebar">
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
                <div onclick="switchTab('feedbackTab')" class="menu-link" id="btnFeedbackTab">
                    <i class="fa-solid fa-comment-dots"></i>
                    <span>Feedback Submissions</span>
                </div>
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
                <button type="button" class="sidebar-toggle" id="sidebarToggle" onclick="toggleSidebar()" aria-label="Toggle sidebar">
                    <i class="fa-solid fa-bars"></i>
                </button>
                <div class="header-brand" style="display:flex; align-items:center; gap:10px;">
                    <img src="{{ asset('images/logo.png') }}" alt="Netcoder Technology" style="height:36px; width:auto; object-fit:contain;" loading="lazy" decoding="async">
                    <div>
                        <h1 style="font-family:'Outfit',sans-serif; font-size:clamp(1.2rem,2.5vw,1.7rem); font-weight:700; color:#0f172a; margin:0; line-height:1.2;">Netcoder Admin</h1>
                        <p style="font-size:0.8rem; color:#64748b; margin:2px 0 0;">Blog CMS & AI Studio Control</p>
                    </div>
                </div>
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

                            <div style="display:grid; grid-template-columns:1fr 1fr 1fr; gap:14px;">
                                <div class="form-group">
                                    <label>Publication Status</label>
                                    <select name="status" id="blogStatusSelect" class="form-control">
                                        <option value="published" {{ (!$edit_blog || $edit_blog->status === 'published') ? 'selected' : '' }}>Published (Live)</option>
                                        <option value="draft" {{ ($edit_blog && $edit_blog->status === 'draft') ? 'selected' : '' }}>Draft (Private)</option>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label>Publish Date</label>
                                    <input type="date" name="date_posted" class="form-control" value="{{ $edit_blog ? $edit_blog->date_posted : date('Y-m-d') }}">
                                </div>
                                <div class="form-group">
                                    <label>Reading Time (Mins)</label>
                                    <input type="number" name="reading_time" class="form-control" min="1" max="60" value="{{ $edit_blog ? ($edit_blog->reading_time ?: 4) : 4 }}" placeholder="4">
                                </div>
                            </div>

                            <div class="form-group">
                                <label>Article Tags (Comma separated)</label>
                                <input type="text" name="tags" id="tags" class="form-control" value="{{ $edit_blog ? $edit_blog->tags : '' }}" placeholder="web development, php, react, career">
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

                        <div class="form-actions" style="display:flex; gap:12px; margin-top:20px; align-items:center; flex-wrap:wrap;">
                            <button type="submit" class="btn-publish" style="display:inline-flex; align-items:center; gap:8px;">
                                <i class="fa-regular fa-paper-plane"></i>
                                <span>{{ $edit_blog ? 'Save Updates' : 'Publish Article' }}</span>
                            </button>
                            @if(!$edit_blog)
                                <button type="button" onclick="submitAsDraft()" class="tb-btn" style="padding:12px 20px; font-weight:600; display:inline-flex; align-items:center; gap:8px;">
                                    <i class="fa-regular fa-bookmark"></i> Save as Draft
                                </button>
                            @else
                                <a href="{{ url('/admin/dashboard') }}" class="tb-btn" style="padding:12px 20px; text-decoration:none;">Cancel Edit</a>
                            @endif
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
            <div class="panel" style="margin-top:30px;" id="blogsManagementPanel">
                <div class="panel-header" style="flex-wrap:wrap; gap:12px;">
                    <div>
                        <h2><span>All Articles & Blog Management</span></h2>
                        <p style="font-size:0.82rem; color:#64748b; margin:2px 0 0;">Manage published articles and private drafts, edit content, change status, or delete selected posts.</p>
                    </div>
                    <div style="display:flex; gap:10px; align-items:center; flex-wrap:wrap;">
                        <span style="font-size:0.82rem; color:#64748b; background:#f1f5f9; padding:5px 12px; border-radius:20px; border:1px solid #e2e8f0; display:inline-flex; align-items:center; gap:8px;">
                            <span>Total: <strong style="color:#0f172a;">{{ count($blogs) }}</strong></span>
                            <span style="color:#cbd5e1;">|</span>
                            <span style="color:#15803d;">Published: <strong>{{ $blogs->where('status', 'published')->count() }}</strong></span>
                            <span style="color:#cbd5e1;">|</span>
                            <span style="color:#b45309;">Drafts: <strong>{{ $blogs->where('status', 'draft')->count() }}</strong></span>
                        </span>
                        @if(count($blogs) > 0)
                            <button type="button" onclick="openDeleteAllBlogsModal()" class="tb-btn" style="background:#fff1f2; color:#be123c; border-color:#fecdd3; padding:9px 14px; font-size:0.85rem; font-weight:600;" title="Wipe all blogs from database">
                                <i class="fa-solid fa-trash-can"></i> Delete All Blogs
                            </button>
                        @endif
                        <button type="button" onclick="scrollToCompose()" class="btn-publish" style="padding:9px 18px; font-size:0.85rem;">
                            <i class="fa-solid fa-plus"></i> New Blog
                        </button>
                    </div>
                </div>

                <!-- CRUD Toolbar: Search, Filters & Bulk Actions -->
                <div class="crud-toolbar" style="display:flex; gap:12px; align-items:center; justify-content:space-between; flex-wrap:wrap; padding:12px 18px; background:#f8fafc; border-bottom:1px solid #e2e8f0;">
                    <div style="display:flex; gap:10px; align-items:center; flex:1; min-width:260px; max-width:400px;">
                        <input type="text" id="blogSearchInput" class="crud-search" placeholder="Search by title, author, category..." oninput="filterBlogsTable()" style="width:100%;">
                    </div>
                    <div style="display:flex; gap:10px; align-items:center; flex-wrap:wrap;">
                        <select id="statusFilterSelect" class="crud-filter-select" onchange="filterBlogsTable()" style="padding:8px 12px; border-radius:10px; border:1px solid #cbd5e1; font-size:0.85rem; background:#fff;">
                            <option value="">All Statuses</option>
                            <option value="published">Published Only</option>
                            <option value="draft">Draft Only</option>
                        </select>
                        <select id="categoryFilterSelect" class="crud-filter-select" onchange="filterBlogsTable()" style="padding:8px 12px; border-radius:10px; border:1px solid #cbd5e1; font-size:0.85rem; background:#fff;">
                            <option value="">All Categories</option>
                            @php
                                $uniqueCategories = $blogs->pluck('category')->filter()->unique()->sort();
                            @endphp
                            @foreach($uniqueCategories as $cat)
                                <option value="{{ strtolower($cat) }}">{{ $cat }}</option>
                            @endforeach
                        </select>
                        <button type="button" onclick="clearBlogFilters()" class="tb-btn" title="Reset Filters" style="padding:8px 12px;">
                            <i class="fa-solid fa-xmark"></i> Reset
                        </button>
                        <button type="button" id="bulkDeleteBtn" onclick="openBulkDeleteModal()" class="tb-btn" style="display:none; background:#fee2e2; color:#dc2626; border-color:#fca5a5; font-weight:700; padding:8px 14px; border-radius:10px; align-items:center; gap:6px;">
                            <i class="fa-solid fa-trash-can"></i> Delete Selected (<span id="bulkDeleteCountBadge">0</span>)
                        </button>
                    </div>
                </div>

                <!-- Table Header -->
                <div style="display:flex; align-items:center; padding:12px 18px; background:#f8fafc; border-bottom:2px solid #e2e8f0; font-size:0.78rem; font-weight:700; color:#64748b; text-transform:uppercase; letter-spacing:0.04em;">
                    <div style="width:42px; display:flex; align-items:center; justify-content:center;">
                        <input type="checkbox" id="selectAllBlogsCheckbox" onchange="toggleSelectAllBlogs(this)" style="width:16px; height:16px; cursor:pointer;" title="Select All Blogs">
                    </div>
                    <div style="flex:1; min-width:240px; padding-left:8px;">Article Details</div>
                    <div style="width:130px; text-align:center;">Status</div>
                    <div style="width:100px; text-align:center;">Views</div>
                    <div style="width:210px; text-align:right;">Actions</div>
                </div>

                <div class="blogs-table-card" id="blogsTableBody">
                    @forelse ($blogs as $row)
                        <div class="blog-row-item" 
                             id="blogRow_{{ $row->id }}"
                             data-id="{{ $row->id }}"
                             data-title="{{ strtolower($row->title) }}"
                             data-author="{{ strtolower($row->author) }}"
                             data-category="{{ strtolower($row->category) }}"
                             data-status="{{ $row->status ?? 'published' }}"
                             style="display:flex; align-items:center; padding:14px 18px; border-bottom:1px solid #f1f5f9; transition:background 0.15s ease;">

                            <!-- Checkbox for Bulk Actions -->
                            <div style="width:42px; display:flex; align-items:center; justify-content:center;">
                                <input type="checkbox" class="blog-select-checkbox" value="{{ $row->id }}" data-title="{{ htmlspecialchars($row->title, ENT_QUOTES) }}" onchange="onBlogRowCheckboxChange()" style="width:16px; height:16px; cursor:pointer;">
                            </div>

                            <!-- Article Info & Thumbnail -->
                            <div style="flex:1; min-width:240px; padding-left:8px; display:flex; gap:14px; align-items:center;">
                                <div style="width:52px; height:52px; border-radius:10px; overflow:hidden; background:#f1f5f9; flex-shrink:0; border:1px solid #e2e8f0; display:flex; align-items:center; justify-content:center;">
                                    @if(!empty($row->main_image))
                                        <img src="{{ asset($row->main_image) }}" alt="" style="width:100%; height:100%; object-fit:cover;" onerror="this.onerror=null; this.src='{{ asset('images/web-dev-blog.jpg') }}';">
                                    @else
                                        <i class="fa-regular fa-image" style="color:#94a3b8; font-size:1.2rem;"></i>
                                    @endif
                                </div>
                                <div style="flex:1; min-width:0;">
                                    <h4 style="font-size:0.95rem; font-weight:700; margin:0 0 5px; color:#0f172a; line-height:1.35; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;">
                                        {{ $row->title }}
                                    </h4>
                                    <div style="display:flex; gap:12px; font-size:0.76rem; color:#64748b; flex-wrap:wrap; align-items:center;">
                                        <span><i class="fa-regular fa-user"></i> {{ $row->author ?: 'Admin' }}</span>
                                        <span style="background:#e0f2fe; color:#0369a1; padding:2px 8px; border-radius:6px; font-weight:600;"><i class="fa-regular fa-folder"></i> {{ $row->category ?: 'General' }}</span>
                                        <span><i class="fa-regular fa-calendar"></i> {{ $row->date_posted ? \Carbon\Carbon::parse($row->date_posted)->format('M d, Y') : 'Recent' }}</span>
                                        @if($row->slug)
                                            <a href="{{ url('/blog/' . $row->slug) }}" target="_blank" style="color:#6366f1; text-decoration:none; font-family:monospace; font-size:0.75rem;" title="View permalink">
                                                <i class="fa-solid fa-link"></i> /blog/{{ Str::limit($row->slug, 22) }}
                                            </a>
                                        @endif
                                    </div>
                                </div>
                            </div>

                            <!-- Status Badge (click to toggle published/draft) -->
                            <div style="width:130px; text-align:center;">
                                <button type="button" 
                                    onclick="toggleBlogStatus({{ $row->id }}, this.querySelector('.status-badge'), this.closest('.blog-row-item'))"
                                    title="Click to toggle Published / Draft"
                                    style="background:none; border:none; cursor:pointer; padding:0;">
                                    @if(($row->status ?? 'published') === 'published')
                                        <span class="status-badge status-published" style="display:inline-flex; align-items:center; gap:6px; padding:5px 12px; border-radius:20px; font-size:0.78rem; font-weight:700; background:#dcfce7; color:#15803d; border:1px solid #bbf7d0;">
                                            <i class="fa-solid fa-circle" style="font-size:6px;"></i> Published
                                        </span>
                                    @else
                                        <span class="status-badge status-draft" style="display:inline-flex; align-items:center; gap:6px; padding:5px 12px; border-radius:20px; font-size:0.78rem; font-weight:700; background:#fef3c7; color:#b45309; border:1px solid #fde68a;">
                                            <i class="fa-regular fa-clock" style="font-size:9px;"></i> Draft
                                        </span>
                                    @endif
                                </button>
                            </div>

                            <!-- Views -->
                            <div style="width:100px; text-align:center;">
                                <span class="badge-views" style="display:inline-flex; align-items:center; gap:5px; font-size:0.82rem; font-weight:600; color:#475569; background:#f1f5f9; padding:4px 10px; border-radius:8px;">
                                    <i class="fa-solid fa-eye" style="color:#64748b;"></i> {{ number_format($row->views ?? 0) }}
                                </span>
                            </div>

                            <!-- Action Buttons -->
                            <div style="width:210px; display:flex; gap:6px; align-items:center; justify-content:flex-end; flex-wrap:wrap;">
                                <a href="{{ url('/blog/' . ($row->slug ?: $row->id)) }}" target="_blank" class="tb-btn" title="View live article on netcoder.in/blog" style="padding:7px 11px; background:#f8fafc; color:#334155;">
                                    <i class="fa-solid fa-arrow-up-right-from-square"></i>
                                </a>
                                <button type="button" 
                                    data-blog-id="{{ $row->id }}"
                                    onclick="openEditModal(this.dataset.blogId)"
                                    class="tb-btn" style="background:#eff6ff; color:#2563eb; border-color:#bfdbfe; padding:7px 12px; font-weight:600;" title="Quick Edit">
                                    <i class="fa-solid fa-pen-to-square"></i> Edit
                                </button>
                                <button type="button" 
                                    data-blog-id="{{ $row->id }}"
                                    data-title="{{ htmlspecialchars($row->title, ENT_QUOTES, 'UTF-8') }}"
                                    onclick="openDeleteModal(this.dataset.blogId, this.dataset.title)"
                                    class="tb-btn" style="background:#fef2f2; color:#dc2626; border-color:#fecaca; padding:7px 11px;" title="Delete Article">
                                    <i class="fa-solid fa-trash"></i>
                                </button>
                            </div>
                        </div>
                    @empty
                        <div style="text-align:center; padding:65px 24px; background:#ffffff; border-radius:14px; border:2px dashed #e2e8f0; margin:20px;">
                            <div style="width:74px; height:74px; background:linear-gradient(135deg, #eff6ff 0%, #e0e7ff 100%); border-radius:50%; display:flex; align-items:center; justify-content:center; margin:0 auto 18px; color:var(--primary-color); font-size:2rem; box-shadow:0 8px 20px rgba(99,102,241,0.15);">
                                <i class="fa-solid fa-feather-pointed"></i>
                            </div>
                            <h3 style="color:#0f172a; font-weight:800; font-size:1.35rem; margin-bottom:10px; font-family:'Outfit', sans-serif;">
                                Your Blog Workspace is Clean & Ready!
                            </h3>
                            <p style="font-size:0.93rem; color:#64748b; max-width:540px; margin:0 auto 24px; line-height:1.65;">
                                All old demo articles have been safely cleared from the database. You have a completely clean slate to write and publish your authentic IT articles, tutorials, or generate posts using the AI Studio.
                            </p>
                            <div style="display:flex; gap:12px; justify-content:center; flex-wrap:wrap;">
                                <button type="button" onclick="scrollToCompose()" class="btn-publish" style="padding:11px 24px; font-size:0.92rem; display:inline-flex; align-items:center; gap:8px;">
                                    <i class="fa-solid fa-plus-circle"></i> Compose New Article
                                </button>
                                <button type="button" onclick="openAiModal()" class="tb-btn" style="padding:11px 22px; font-size:0.92rem; background:#faf5ff; color:#7e22ce; border-color:#d8b4fe; font-weight:700; display:inline-flex; align-items:center; gap:8px;">
                                    <i class="fa-solid fa-wand-magic-sparkles"></i> Generate with AI Studio
                                </button>
                            </div>
                        </div>
                    @endforelse
                </div>

                <!-- No Results Row -->
                <div id="noSearchResults" style="display:none; text-align:center; padding:40px 20px; color:#64748b;">
                    <i class="fa-solid fa-magnifying-glass" style="font-size:2rem; color:#cbd5e1; margin-bottom:12px; display:block;"></i>
                    <p style="font-weight:600; color:#0f172a;">No articles match your search or filter.</p>
                    <p style="font-size:0.85rem;">Try a different keyword or reset the filters.</p>
                </div>
            </div>
        </div>

        <!-- Blog Data Store for Edit Modal -->
        <script>
            window.blogDataStore = {};
            @foreach($blogs as $row)
                window.blogDataStore[{{ $row->id }}] = {
                    title: @json($row->title),
                    excerpt: @json($row->excerpt),
                    main_content: @json($row->main_content),
                    author: @json($row->author),
                    category: @json($row->category),
                    tags: @json($row->tags),
                    status: @json($row->status ?? 'published'),
                    slug: @json($row->slug),
                    date_posted: @json($row->date_posted),
                    reading_time: @json($row->reading_time),
                    meta_title: @json($row->meta_title),
                    meta_description: @json($row->meta_description),
                    meta_keywords: @json($row->meta_keywords),
                    main_image: @json($row->main_image),
                };
            @endforeach
        </script>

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

        <!-- TAB 7: Feedback Submissions Management -->
        <div id="feedbackTabSection" style="display:none;">

            <!-- Stats Row -->
            <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(200px,1fr)); gap:16px; margin-bottom:24px;">
                <div class="stat-card">
                    <div class="stat-icon" style="background:rgba(255,85,50,.1); color:var(--primary-color);">
                        <i class="fa-solid fa-comment-dots"></i>
                    </div>
                    <div class="stat-details">
                        <h3 style="font-family:'Outfit',sans-serif; font-size:2rem; font-weight:800;">{{ $totalFeedbacks }}</h3>
                        <p style="font-size:.8rem; color:#64748b; font-weight:500;">Total Submissions</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon" style="background:rgba(16,185,129,.1); color:#10b981;">
                        <i class="fa-solid fa-face-smile"></i>
                    </div>
                    <div class="stat-details">
                        <h3 style="font-family:'Outfit',sans-serif; font-size:2rem; font-weight:800;">{{ $satisfiedCount }}</h3>
                        <p style="font-size:.8rem; color:#64748b; font-weight:500;">Satisfied Responses</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon" style="background:rgba(239,68,68,.1); color:#ef4444;">
                        <i class="fa-solid fa-face-frown"></i>
                    </div>
                    <div class="stat-details">
                        <h3 style="font-family:'Outfit',sans-serif; font-size:2rem; font-weight:800;">{{ $dissatisfiedCount }}</h3>
                        <p style="font-size:.8rem; color:#64748b; font-weight:500;">Dissatisfied Responses</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon" style="background:rgba(99,102,241,.1); color:#6366f1;">
                        <i class="fa-solid fa-chart-pie"></i>
                    </div>
                    <div class="stat-details">
                        <h3 style="font-family:'Outfit',sans-serif; font-size:2rem; font-weight:800;">
                            @php
                                $satisfaction = $totalFeedbacks > 0 ? round(($satisfiedCount / $totalFeedbacks) * 100) : 0;
                            @endphp
                            {{ $satisfaction }}%
                        </h3>
                        <p style="font-size:.8rem; color:#64748b; font-weight:500;">Satisfaction Rate</p>
                    </div>
                </div>
            </div>

            <div class="panel">
                <div class="panel-header" style="flex-wrap:wrap; gap:12px;">
                    <h2><i class="fa-solid fa-table-list" style="color:var(--primary-color);"></i> <span>Seminar Feedback Records</span></h2>
                    <div style="display:flex; gap:8px; flex-wrap:wrap; align-items:center;">
                        <button type="button" onclick="openFbCreate()" class="btn-publish" style="padding:9px 18px; font-size:0.85rem; display:inline-flex; align-items:center; gap:8px;">
                            <i class="fa-solid fa-plus"></i> Add Feedback
                        </button>
                        <button type="button" onclick="openFbRestore()" class="tb-btn" style="background:#f5f3ff; border-color:#ddd6fe; color:#6d28d9; padding:9px 14px;" title="Restore all feedback from permanent archive if ever erased">
                            <i class="fa-solid fa-rotate-left"></i> Restore Data
                        </button>
                        <form method="POST" action="{{ url('/admin/feedback/backup-sync') }}" style="margin:0; display:inline;">
                            @csrf
                            <button type="submit" class="tb-btn" style="background:#f0fdf4; border-color:#bbf7d0; color:#15803d; padding:9px 14px;" title="Sync current records to permanent JSON & SQL archive">
                                <i class="fa-solid fa-cloud-arrow-down"></i> Sync Archive
                            </button>
                        </form>
                        <a href="{{ url('/feedback') }}" target="_blank" class="tb-btn" style="padding:9px 14px;">
                            <i class="fa-solid fa-arrow-up-right-from-square"></i> Public Form
                        </a>
                        <a href="{{ url('/admin/dashboard?fb_export=csv' . (request('fb_search')? '&fb_search='.urlencode(request('fb_search')):'') . (request('fb_assessment')? '&fb_assessment='.urlencode(request('fb_assessment')):'') . (request('fb_course')? '&fb_course='.urlencode(request('fb_course')):'') . (request('fb_sort')? '&fb_sort='.urlencode(request('fb_sort')):'') ) }}#feedbackTab"
                           class="tb-btn" style="background:#ecfdf5; border-color:#bbf7d0; color:#166534; padding:9px 14px;">
                            <i class="fa-solid fa-file-csv"></i> Export CSV
                        </a>
                    </div>
                </div>

                <!-- Filter Bar & Sorting (Resort All Queries) -->
                <form method="GET" action="{{ url('/admin/dashboard') }}#feedbackTab" id="fbFilterForm">
                    <div class="crud-toolbar" style="background:#f8fafc; gap:10px; flex-wrap:wrap;">
                        <input type="text" name="fb_search" class="crud-search" style="min-width:220px;"
                            value="{{ request('fb_search') }}" placeholder="Search by name, course, phone, email, suggestions…">
                        <div style="display:flex; gap:8px; flex-wrap:wrap; align-items:center;">
                            <!-- Overall Rating -->
                            <select name="fb_assessment" class="crud-filter-select">
                                <option value="">All Ratings</option>
                                @foreach(['Very Satisfied','Satisfied','Neutral','Dissatisfied','Very Dissatisfied','Excellent','Good','Average','Poor'] as $r)
                                    <option value="{{ $r }}" {{ request('fb_assessment') === $r ? 'selected' : '' }}>{{ $r }}</option>
                                @endforeach
                            </select>

                            <!-- Course Filter -->
                            <select name="fb_course" class="crud-filter-select">
                                <option value="">All Courses</option>
                                @if(isset($fbCourseList))
                                    @foreach($fbCourseList as $c)
                                        <option value="{{ $c }}" {{ request('fb_course') === $c ? 'selected' : '' }}>{{ $c }}</option>
                                    @endforeach
                                @endif
                            </select>

                            <!-- Status Filter -->
                            <select name="fb_status" class="crud-filter-select">
                                <option value="">All Status</option>
                                <option value="published" {{ request('fb_status') === 'published' ? 'selected' : '' }}>Published</option>
                                <option value="draft" {{ request('fb_status') === 'draft' ? 'selected' : '' }}>Draft</option>
                                <option value="archived" {{ request('fb_status') === 'archived' ? 'selected' : '' }}>Archived</option>
                            </select>

                            <!-- Sort Options ("resort all queries") -->
                            <select name="fb_sort" class="crud-filter-select" title="Sort order">
                                <option value="newest" {{ request('fb_sort') === 'newest' ? 'selected' : '' }}>Sort: Newest First</option>
                                <option value="oldest" {{ request('fb_sort') === 'oldest' ? 'selected' : '' }}>Sort: Oldest First</option>
                                <option value="name_asc" {{ request('fb_sort') === 'name_asc' ? 'selected' : '' }}>Sort: Name (A-Z)</option>
                                <option value="name_desc" {{ request('fb_sort') === 'name_desc' ? 'selected' : '' }}>Sort: Name (Z-A)</option>
                                <option value="rating_desc" {{ request('fb_sort') === 'rating_desc' ? 'selected' : '' }}>Sort: Highest Rating</option>
                                <option value="course_asc" {{ request('fb_sort') === 'course_asc' ? 'selected' : '' }}>Sort: Course (A-Z)</option>
                            </select>

                            <input type="date" name="fb_date_from" class="crud-filter-select" value="{{ request('fb_date_from') }}" title="Date From">
                            <input type="date" name="fb_date_to" class="crud-filter-select" value="{{ request('fb_date_to') }}" title="Date To">
                            <button type="submit" class="btn-publish" style="padding:9px 18px; font-size:0.85rem;">
                                <i class="fa-solid fa-filter"></i> Filter
                            </button>
                            @if(request()->hasAny(['fb_search','fb_assessment','fb_course','fb_sort','fb_date_from','fb_date_to']))
                            <a href="{{ url('/admin/dashboard') }}#feedbackTab" class="tb-btn" style="padding:9px 12px;" title="Reset all filters">
                                <i class="fa-solid fa-xmark"></i> Clear
                            </a>
                            @endif
                        </div>
                    </div>
                </form>

                <!-- Table Header -->
                <div style="display:flex; padding:11px 20px; background:#f8fafc; border-bottom:2px solid #e2e8f0; font-size:0.78rem; font-weight:700; color:#64748b; text-transform:uppercase; letter-spacing:0.04em; flex-wrap:wrap;">
                    <div style="width:40px;">#</div>
                    <div style="flex:1; min-width:180px;">Student</div>
                    <div style="width:130px;">Course / Sem.</div>
                    <div style="width:140px;">Overall Rating</div>
                    <div style="width:100px;">Status</div>
                    <div style="width:110px;">Heard About</div>
                    <div style="width:100px;">Submitted</div>
                    <div style="width:130px; text-align:right;">Actions</div>
                </div>

                <!-- Feedback Rows -->
                <div class="blogs-table-card">
                    @if($feedbacks && $feedbacks->count())
                        @foreach($feedbacks as $fb)
                        @php
                            $rClass = match($fb->overall_assessment) {
                                'Very Satisfied'    => 'status-published',
                                'Satisfied'         => 'status-published',
                                'Neutral'           => '',
                                'Dissatisfied'      => 'status-draft',
                                'Very Dissatisfied' => 'status-draft',
                                'Excellent'         => 'status-published',
                                'Good'              => 'status-published',
                                default             => '',
                            };
                            $rIcon = match($fb->overall_assessment) {
                                'Very Satisfied','Excellent' => 'fa-face-grin-stars',
                                'Satisfied','Good'           => 'fa-face-smile',
                                'Neutral','Average'          => 'fa-face-meh',
                                'Dissatisfied','Poor'        => 'fa-face-frown',
                                'Very Dissatisfied'          => 'fa-face-angry',
                                default                      => 'fa-circle-dot',
                            };
                            $fbCourses = is_array($fb->interested_courses) ? $fb->interested_courses : json_decode($fb->interested_courses ?? '[]', true);
                        @endphp
                        <div class="blog-row-item" style="gap:8px;">
                            <div style="width:40px; font-size:0.78rem; font-weight:700; color:#94a3b8;">{{ $fb->id }}</div>
                            <div style="flex:1; min-width:180px;">
                                <div style="font-weight:700; font-size:0.9rem; color:#0f172a;">{{ $fb->student_name }}</div>
                                <div style="font-size:0.75rem; color:#64748b;">{{ $fb->email ?? '—' }} &bull; {{ $fb->contact_number }}</div>
                            </div>
                            <div style="width:130px;">
                                <div style="font-weight:600; font-size:0.85rem;">{{ Str::limit($fb->course, 22) }}</div>
                                <div style="font-size:0.75rem; color:#64748b;">{{ $fb->semester }}</div>
                            </div>
                            <div style="width:140px;">
                                <span class="status-badge {{ $rClass }}">
                                    <i class="fa-solid {{ $rIcon }}" style="font-size:9px;"></i>
                                    {{ Str::limit($fb->overall_assessment, 18) }}
                                </span>
                            </div>
                            <div style="width:100px;">
                                @php
                                    $sClass = match($fb->status ?? 'published') {
                                        'published' => 'status-published',
                                        'draft' => 'status-draft',
                                        'archived' => 'status-draft',
                                        default => 'status-published'
                                    };
                                    $sLabel = match($fb->status ?? 'published') {
                                        'published' => 'Published',
                                        'draft' => 'Draft',
                                        'archived' => 'Archived',
                                        default => 'Published'
                                    };
                                    $sIcon = match($fb->status ?? 'published') {
                                        'published' => 'fa-circle',
                                        'draft' => 'fa-clock',
                                        'archived' => 'fa-box-archive',
                                        default => 'fa-circle'
                                    };
                                    $sIconSize = match($fb->status ?? 'published') {
                                        'published' => '6px',
                                        'draft' => '9px',
                                        'archived' => '9px',
                                        default => '6px'
                                    };
                                @endphp
                                <span class="status-badge {{ $sClass }}">
                                    @if($sIcon === 'fa-circle')
                                        <i class="fa-solid {{ $sIcon }}" style="font-size:{{ $sIconSize }};"></i>
                                    @else
                                        <i class="fa-regular {{ $sIcon }}" style="font-size:{{ $sIconSize }};"></i>
                                    @endif
                                    {{ $sLabel }}
                                </span>
                            </div>
                            <div style="width:110px; font-size:0.82rem; color:#64748b;">{{ Str::limit($fb->heard_about, 18) }}</div>
                            <div style="width:100px; font-size:0.78rem; color:#94a3b8;">
                                {{ $fb->created_at ? $fb->created_at->format('d M Y') : '—' }}
                            </div>
                            <div style="width:130px; display:flex; gap:5px; justify-content:flex-end;">
                                <button type="button"
                                    data-fb-data="{{ json_encode([
                                        'id'                 => $fb->id,
                                        'student_name'       => $fb->student_name,
                                        'contact_number'     => $fb->contact_number,
                                        'email'              => $fb->email,
                                        'course'             => $fb->course,
                                        'semester'           => $fb->semester,
                                        'heard_about'        => $fb->heard_about,
                                        'overall_assessment' => $fb->overall_assessment,
                                        'seminar_length'     => $fb->seminar_length,
                                        'recommend'          => $fb->recommend,
                                        'team_experience'    => $fb->team_experience,
                                        'session_interest'   => $fb->session_interest,
                                        'suggestions'        => $fb->suggestions,
                                        'interested_courses' => $fbCourses,
                                        'submitted_at'       => $fb->created_at ? $fb->created_at->format('d M Y, h:i A') : '—',
                                    ], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) }}"
                                    onclick="openFbDetail(JSON.parse(this.dataset.fbData))"
                                    class="tb-btn" style="padding:6px 9px; background:#eff6ff; color:#2563eb; border-color:#bfdbfe;" title="View Full Detail">
                                    <i class="fa-solid fa-eye"></i>
                                </button>
                                <button type="button"
                                    data-fb-data="{{ json_encode([
                                        'id'                 => $fb->id,
                                        'student_name'       => $fb->student_name,
                                        'contact_number'     => $fb->contact_number,
                                        'email'              => $fb->email,
                                        'course'             => $fb->course,
                                        'semester'           => $fb->semester,
                                        'heard_about'        => $fb->heard_about,
                                        'overall_assessment' => $fb->overall_assessment,
                                        'seminar_length'     => $fb->seminar_length,
                                        'recommend'          => $fb->recommend,
                                        'team_experience'    => $fb->team_experience,
                                        'session_interest'   => $fb->session_interest,
                                        'suggestions'        => $fb->suggestions,
                                        'interested_courses' => $fbCourses,
                                        'status'             => $fb->status ?? 'published',
                                    ], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) }}"
                                    onclick="openFbEdit(JSON.parse(this.dataset.fbData))"
                                    class="tb-btn" style="padding:6px 9px; background:#fffbeb; color:#d97706; border-color:#fde68a;" title="Edit Record">
                                    <i class="fa-solid fa-pen-to-square"></i>
                                </button>
                                <button type="button"
                                    data-student-name="{{ htmlspecialchars($fb->student_name, ENT_QUOTES, 'UTF-8') }}"
                                    onclick="openFbDelete({{ $fb->id }}, this.dataset.studentName)"
                                    class="tb-btn" style="padding:6px 9px; background:#fef2f2; color:#dc2626; border-color:#fecaca;" title="Delete Record">
                                    <i class="fa-solid fa-trash"></i>
                                </button>
                            </div>
                        </div>
                        @endforeach
                    @elseif($feedbacks && $feedbacks->isEmpty())
                        <div style="text-align:center; padding:60px 20px; color:#64748b;">
                            <i class="fa-solid fa-inbox" style="font-size:3rem; color:#cbd5e1; margin-bottom:16px; display:block;"></i>
                            <h4 style="color:#0f172a; font-weight:700; margin-bottom:8px;">No Feedback Records Found</h4>
                            @if(request()->hasAny(['fb_search','fb_assessment','fb_date_from','fb_date_to']))
                                <p style="font-size:0.88rem;">No matches for your current filters. <a href="{{ url('/admin/dashboard') }}#feedbackTab" style="color:var(--primary-color); font-weight:600;">Clear filters</a></p>
                            @else
                                <p style="font-size:0.88rem;">No feedback submissions yet. Share the <a href="{{ url('/feedback') }}" target="_blank" style="color:var(--primary-color); font-weight:600;">public form</a> with students.</p>
                            @endif
                        </div>
                    @else
                        <div style="text-align:center; padding:40px; color:#64748b;">
                            <i class="fa-solid fa-database" style="font-size:2rem; color:#cbd5e1; display:block; margin-bottom:12px;"></i>
                            <p>Feedback table not found. Run <code>php artisan migrate</code> to create it.</p>
                        </div>
                    @endif
                </div>

                <!-- Pagination -->
                @if($feedbacks && $feedbacks->hasPages())
                <div style="padding:16px 20px; border-top:1px solid #e2e8f0; display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:10px;">
                    <span style="font-size:0.82rem; color:#64748b;">
                        Showing {{ $feedbacks->firstItem() }}–{{ $feedbacks->lastItem() }} of {{ $feedbacks->total() }} records
                    </span>
                    <div style="display:flex; gap:4px; align-items:center;">
                        @if($feedbacks->onFirstPage())
                            <span style="padding:6px 12px; border:1px solid #e2e8f0; border-radius:8px; color:#94a3b8; font-size:0.82rem;">&laquo; Prev</span>
                        @else
                            <a href="{{ $feedbacks->previousPageUrl() }}#feedbackTab" style="padding:6px 12px; border:1px solid #e2e8f0; border-radius:8px; color:#0f172a; font-size:0.82rem; text-decoration:none; transition:.15s;">&laquo; Prev</a>
                        @endif
                        @foreach($feedbacks->getUrlRange(1, $feedbacks->lastPage()) as $page => $url)
                            @if($page == $feedbacks->currentPage())
                                <span style="padding:6px 12px; border-radius:8px; background:var(--primary-color); color:#fff; font-size:0.82rem; font-weight:700;">{{ $page }}</span>
                            @elseif(abs($page - $feedbacks->currentPage()) <= 2)
                                <a href="{{ $url }}#feedbackTab" style="padding:6px 12px; border:1px solid #e2e8f0; border-radius:8px; color:#0f172a; font-size:0.82rem; text-decoration:none;">{{ $page }}</a>
                            @endif
                        @endforeach
                        @if($feedbacks->hasMorePages())
                            <a href="{{ $feedbacks->nextPageUrl() }}#feedbackTab" style="padding:6px 12px; border:1px solid #e2e8f0; border-radius:8px; color:#0f172a; font-size:0.82rem; text-decoration:none;">Next &raquo;</a>
                        @else
                            <span style="padding:6px 12px; border:1px solid #e2e8f0; border-radius:8px; color:#94a3b8; font-size:0.82rem;">Next &raquo;</span>
                        @endif
                    </div>
                </div>
                @endif
            </div>
        </div>

    </div>

    <!-- MODAL: Feedback Detail View -->
    <div class="admin-modal-overlay" id="fbDetailModal">
        <div class="admin-modal-box" style="max-width:680px; max-height:90vh; display:flex; flex-direction:column;">
            <div class="modal-head">
                <h3 style="display:flex; align-items:center; gap:8px;">
                    <i class="fa-solid fa-comment-dots" style="color:var(--primary-color);"></i>
                    <span id="fbDetailName">Feedback Detail</span>
                </h3>
                <button type="button" onclick="closeFbDetail()" style="background:none; border:none; font-size:1.3rem; cursor:pointer; color:#64748b;">✕</button>
            </div>
            <div class="modal-body" style="padding:24px; overflow-y:auto; flex:1;">
                <div id="fbDetailGrid" style="display:grid; grid-template-columns:1fr 1fr; gap:16px;"></div>
            </div>
            <div class="modal-foot">
                <button type="button" onclick="closeFbDetail()" class="tb-btn" style="padding:11px 22px;">Close</button>
            </div>
        </div>
    </div>

    <!-- MODAL: Feedback Delete Confirm -->
    <div class="admin-modal-overlay" id="fbDeleteModal">
        <div class="admin-modal-box" style="max-width:460px;">
            <div class="modal-head" style="border-bottom:none;">
                <h3 style="display:flex; align-items:center; gap:10px; color:#dc2626;">
                    <span style="width:36px; height:36px; background:#fee2e2; border-radius:10px; display:flex; align-items:center; justify-content:center;">
                        <i class="fa-solid fa-trash" style="font-size:0.9rem;"></i>
                    </span>
                    Delete Feedback Record
                </h3>
                <button type="button" onclick="closeFbDelete()" style="background:none; border:none; font-size:1.3rem; cursor:pointer; color:#64748b;">✕</button>
            </div>
            <div class="modal-body" style="padding-top:0;">
                <p style="font-size:0.9rem; color:#475569; margin-bottom:12px;">Permanently delete this feedback submission from:</p>
                <div style="background:#fef2f2; border:1px solid #fecaca; border-radius:12px; padding:14px 18px; margin-bottom:16px;">
                    <p id="fbDeleteName" style="font-weight:700; color:#0f172a; margin:0;"></p>
                </div>
                <p style="font-size:0.82rem; color:#9a3412;"><i class="fa-solid fa-triangle-exclamation" style="color:#ea580c;"></i> This cannot be undone.</p>
            </div>
            <div class="modal-foot">
                <button type="button" onclick="closeFbDelete()" class="tb-btn" style="padding:11px 20px;">Cancel</button>
                <form id="fbDeleteForm" method="POST" action="" style="margin:0;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn-publish" style="background:linear-gradient(135deg,#dc2626,#ef4444);">
                        <i class="fa-solid fa-trash"></i> Delete
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- MODAL: Add New Feedback Record (Create) -->
    <div class="admin-modal-overlay" id="fbCreateModal">
        <div class="admin-modal-box" style="max-width:720px; max-height:92vh; display:flex; flex-direction:column;">
            <div class="modal-head">
                <h3 style="display:flex; align-items:center; gap:8px;">
                    <i class="fa-solid fa-plus-circle" style="color:var(--primary-color);"></i>
                    <span>Add New Feedback Record</span>
                </h3>
                <button type="button" onclick="closeFbCreate()" style="background:none; border:none; font-size:1.3rem; cursor:pointer; color:#64748b;">✕</button>
            </div>
            <form method="POST" action="{{ url('/admin/feedback/store') }}" style="display:flex; flex-direction:column; flex:1; overflow:hidden; margin:0;">
                @csrf
                <div class="modal-body" style="padding:24px; overflow-y:auto; flex:1;">
                    <div style="display:grid; grid-template-columns:1fr 1fr; gap:16px; margin-bottom:16px;">
                        <div>
                            <label class="label" style="font-weight:600; font-size:0.85rem; margin-bottom:6px; display:block;">Student Full Name *</label>
                            <input type="text" name="student_name" required class="input-text" placeholder="e.g. John Doe">
                        </div>
                        <div>
                            <label class="label" style="font-weight:600; font-size:0.85rem; margin-bottom:6px; display:block;">Contact Number (10 digits) *</label>
                            <input type="text" name="contact_number" required class="input-text" placeholder="e.g. 9876543210" maxlength="20">
                        </div>
                        <div>
                            <label class="label" style="font-weight:600; font-size:0.85rem; margin-bottom:6px; display:block;">Email Address (Optional)</label>
                            <input type="email" name="email" class="input-text" placeholder="e.g. student@gmail.com">
                        </div>
                        <div>
                            <label class="label" style="font-weight:600; font-size:0.85rem; margin-bottom:6px; display:block;">Course Name *</label>
                            <input type="text" name="course" required class="input-text" placeholder="e.g. Full-Stack Web Development">
                        </div>
                        <div>
                            <label class="label" style="font-weight:600; font-size:0.85rem; margin-bottom:6px; display:block;">Current Semester *</label>
                            <select name="semester" required class="input-text">
                                <option value="">Select Semester</option>
                                <option value="1st Semester">1st Semester</option>
                                <option value="2nd Semester">2nd Semester</option>
                                <option value="3rd Semester">3rd Semester</option>
                                <option value="4th Semester">4th Semester</option>
                                <option value="5th Semester">5th Semester</option>
                                <option value="6th Semester">6th Semester</option>
                                <option value="7th Semester">7th Semester</option>
                                <option value="8th Semester">8th Semester</option>
                                <option value="Graduated">Graduated / Alumni</option>
                                <option value="Other">Other</option>
                            </select>
                        </div>
                        <div>
                            <label class="label" style="font-weight:600; font-size:0.85rem; margin-bottom:6px; display:block;">How Did You Hear About Us? *</label>
                            <select name="heard_about" required class="input-text">
                                <option value="Social Media">Social Media (Instagram / Facebook)</option>
                                <option value="Word of Mouth">Word of Mouth / Friend</option>
                                <option value="College Notice">College / University Notice</option>
                                <option value="Advertisement">Online Advertisement</option>
                                <option value="Search Engine">Search Engine / Google</option>
                                <option value="Other">Other</option>
                            </select>
                        </div>
                        <div>
                            <label class="label" style="font-weight:600; font-size:0.85rem; margin-bottom:6px; display:block;">Status *</label>
                            <select name="status" required class="input-text">
                                <option value="published" selected>Published (Visible)</option>
                                <option value="draft">Draft (Hidden)</option>
                                <option value="archived">Archived</option>
                            </select>
                        </div>
                    </div>

                    <div style="background:#f8fafc; border:1px solid #e2e8f0; border-radius:12px; padding:18px; margin-bottom:18px;">
                        <h4 style="font-size:0.9rem; font-weight:700; color:#0f172a; margin-bottom:14px; display:flex; align-items:center; gap:6px;">
                            <i class="fa-solid fa-star" style="color:#f59e0b;"></i> Seminar Assessment Ratings
                        </h4>
                        <div style="display:grid; grid-template-columns:1fr 1fr; gap:14px;">
                            <div>
                                <label style="font-size:0.82rem; font-weight:600; color:#475569; display:block; margin-bottom:5px;">Overall Assessment *</label>
                                <select name="overall_assessment" required class="input-text">
                                    <option value="Very Satisfied">Very Satisfied</option>
                                    <option value="Satisfied" selected>Satisfied</option>
                                    <option value="Neutral">Neutral</option>
                                    <option value="Dissatisfied">Dissatisfied</option>
                                    <option value="Very Dissatisfied">Very Dissatisfied</option>
                                </select>
                            </div>
                            <div>
                                <label style="font-size:0.82rem; font-weight:600; color:#475569; display:block; margin-bottom:5px;">Seminar Length *</label>
                                <select name="seminar_length" required class="input-text">
                                    <option value="Very Satisfied">Very Satisfied (Just Right)</option>
                                    <option value="Satisfied" selected>Satisfied</option>
                                    <option value="Neutral">Neutral</option>
                                    <option value="Dissatisfied">Dissatisfied (Too Short/Long)</option>
                                </select>
                            </div>
                            <div>
                                <label style="font-size:0.82rem; font-weight:600; color:#475569; display:block; margin-bottom:5px;">Would Recommend? *</label>
                                <select name="recommend" required class="input-text">
                                    <option value="Very Likely" selected>Very Likely</option>
                                    <option value="Likely">Likely</option>
                                    <option value="Neutral">Neutral</option>
                                    <option value="Unlikely">Unlikely</option>
                                </select>
                            </div>
                            <div>
                                <label style="font-size:0.82rem; font-weight:600; color:#475569; display:block; margin-bottom:5px;">Team Experience *</label>
                                <select name="team_experience" required class="input-text">
                                    <option value="Excellent" selected>Excellent</option>
                                    <option value="Good">Good</option>
                                    <option value="Average">Average</option>
                                    <option value="Poor">Poor</option>
                                </select>
                            </div>
                            <div style="grid-column:1/-1;">
                                <label style="font-size:0.82rem; font-weight:600; color:#475569; display:block; margin-bottom:5px;">Session Content Interest *</label>
                                <select name="session_interest" required class="input-text">
                                    <option value="Excellent" selected>Excellent (Very Interesting)</option>
                                    <option value="Good">Good</option>
                                    <option value="Average">Average</option>
                                    <option value="Poor">Poor</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div style="margin-bottom:16px;">
                        <label class="label" style="font-weight:600; font-size:0.85rem; margin-bottom:8px; display:block;">Interested Courses</label>
                        <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(200px, 1fr)); gap:8px;">
                            @foreach([
                                'Full-Stack Development',
                                'Data Science AI & ML',
                                'Web Development',
                                'Graphic Design',
                                'Digital Marketing',
                                'Cyber Security & Ethical Hacking',
                                'UI/UX Design',
                                'Programming in Python',
                                'MERN Stack'
                            ] as $courseOpt)
                            <label style="display:flex; align-items:center; gap:8px; font-size:0.84rem; cursor:pointer; background:#f8fafc; border:1px solid #e2e8f0; border-radius:8px; padding:7px 12px;">
                                <input type="checkbox" name="interested_courses[]" value="{{ $courseOpt }}">
                                <span>{{ $courseOpt }}</span>
                            </label>
                            @endforeach
                        </div>
                    </div>

                    <div>
                        <label class="label" style="font-weight:600; font-size:0.85rem; margin-bottom:6px; display:block;">Student Suggestions / Feedback</label>
                        <textarea name="suggestions" rows="3" class="input-text" placeholder="Any suggestions or questions submitted by student..."></textarea>
                    </div>
                </div>
                <div class="modal-foot">
                    <button type="button" onclick="closeFbCreate()" class="tb-btn" style="padding:11px 20px;">Cancel</button>
                    <button type="submit" class="btn-publish" style="padding:11px 24px;">
                        <i class="fa-solid fa-save"></i> Save Feedback
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL: Edit Feedback Record (Update) -->
    <div class="admin-modal-overlay" id="fbEditModal">
        <div class="admin-modal-box" style="max-width:720px; max-height:92vh; display:flex; flex-direction:column;">
            <div class="modal-head">
                <h3 style="display:flex; align-items:center; gap:8px;">
                    <i class="fa-solid fa-pen-to-square" style="color:#d97706;"></i>
                    <span id="fbEditTitle">Edit Feedback Record</span>
                </h3>
                <button type="button" onclick="closeFbEdit()" style="background:none; border:none; font-size:1.3rem; cursor:pointer; color:#64748b;">✕</button>
            </div>
            <form id="fbEditForm" method="POST" action="" style="display:flex; flex-direction:column; flex:1; overflow:hidden; margin:0;">
                @csrf
                <div class="modal-body" style="padding:24px; overflow-y:auto; flex:1;">
                    <div style="display:grid; grid-template-columns:1fr 1fr; gap:16px; margin-bottom:16px;">
                        <div>
                            <label class="label" style="font-weight:600; font-size:0.85rem; margin-bottom:6px; display:block;">Student Full Name *</label>
                            <input type="text" id="fbEdit_student_name" name="student_name" required class="input-text">
                        </div>
                        <div>
                            <label class="label" style="font-weight:600; font-size:0.85rem; margin-bottom:6px; display:block;">Contact Number *</label>
                            <input type="text" id="fbEdit_contact_number" name="contact_number" required class="input-text" maxlength="20">
                        </div>
                        <div>
                            <label class="label" style="font-weight:600; font-size:0.85rem; margin-bottom:6px; display:block;">Email Address</label>
                            <input type="email" id="fbEdit_email" name="email" class="input-text">
                        </div>
                        <div>
                            <label class="label" style="font-weight:600; font-size:0.85rem; margin-bottom:6px; display:block;">Course Name *</label>
                            <input type="text" id="fbEdit_course" name="course" required class="input-text">
                        </div>
                        <div>
                            <label class="label" style="font-weight:600; font-size:0.85rem; margin-bottom:6px; display:block;">Current Semester *</label>
                            <input type="text" id="fbEdit_semester" name="semester" required class="input-text">
                        </div>
                        <div>
                            <label class="label" style="font-weight:600; font-size:0.85rem; margin-bottom:6px; display:block;">Heard About *</label>
                            <select id="fbEdit_heard_about" name="heard_about" required class="input-text">
                                <option value="Social Media">Social Media</option>
                                <option value="Word of Mouth">Word of Mouth</option>
                                <option value="College Notice">College Notice</option>
                                <option value="Advertisement">Advertisement</option>
                                <option value="Search Engine">Search Engine</option>
                                <option value="Other">Other</option>
                            </select>
                        </div>
                        <div>
                            <label class="label" style="font-weight:600; font-size:0.85rem; margin-bottom:6px; display:block;">Status *</label>
                            <select id="fbEdit_status" name="status" required class="input-text">
                                <option value="published">Published (Visible)</option>
                                <option value="draft">Draft (Hidden)</option>
                                <option value="archived">Archived</option>
                            </select>
                        </div>
                    </div>

                    <div style="background:#f8fafc; border:1px solid #e2e8f0; border-radius:12px; padding:18px; margin-bottom:18px;">
                        <h4 style="font-size:0.9rem; font-weight:700; color:#0f172a; margin-bottom:14px; display:flex; align-items:center; gap:6px;">
                            <i class="fa-solid fa-star" style="color:#f59e0b;"></i> Seminar Assessment Ratings
                        </h4>
                        <div style="display:grid; grid-template-columns:1fr 1fr; gap:14px;">
                            <div>
                                <label style="font-size:0.82rem; font-weight:600; color:#475569; display:block; margin-bottom:5px;">Overall Assessment *</label>
                                <select id="fbEdit_overall_assessment" name="overall_assessment" required class="input-text">
                                    <option value="Very Satisfied">Very Satisfied</option>
                                    <option value="Satisfied">Satisfied</option>
                                    <option value="Neutral">Neutral</option>
                                    <option value="Dissatisfied">Dissatisfied</option>
                                    <option value="Very Dissatisfied">Very Dissatisfied</option>
                                </select>
                            </div>
                            <div>
                                <label style="font-size:0.82rem; font-weight:600; color:#475569; display:block; margin-bottom:5px;">Seminar Length *</label>
                                <select id="fbEdit_seminar_length" name="seminar_length" required class="input-text">
                                    <option value="Very Satisfied">Very Satisfied</option>
                                    <option value="Satisfied">Satisfied</option>
                                    <option value="Neutral">Neutral</option>
                                    <option value="Dissatisfied">Dissatisfied</option>
                                </select>
                            </div>
                            <div>
                                <label style="font-size:0.82rem; font-weight:600; color:#475569; display:block; margin-bottom:5px;">Recommend *</label>
                                <select id="fbEdit_recommend" name="recommend" required class="input-text">
                                    <option value="Very Likely">Very Likely</option>
                                    <option value="Likely">Likely</option>
                                    <option value="Neutral">Neutral</option>
                                    <option value="Unlikely">Unlikely</option>
                                </select>
                            </div>
                            <div>
                                <label style="font-size:0.82rem; font-weight:600; color:#475569; display:block; margin-bottom:5px;">Team Experience *</label>
                                <select id="fbEdit_team_experience" name="team_experience" required class="input-text">
                                    <option value="Excellent">Excellent</option>
                                    <option value="Good">Good</option>
                                    <option value="Average">Average</option>
                                    <option value="Poor">Poor</option>
                                </select>
                            </div>
                            <div style="grid-column:1/-1;">
                                <label style="font-size:0.82rem; font-weight:600; color:#475569; display:block; margin-bottom:5px;">Session Interest *</label>
                                <select id="fbEdit_session_interest" name="session_interest" required class="input-text">
                                    <option value="Excellent">Excellent</option>
                                    <option value="Good">Good</option>
                                    <option value="Average">Average</option>
                                    <option value="Poor">Poor</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div style="margin-bottom:16px;">
                        <label class="label" style="font-weight:600; font-size:0.85rem; margin-bottom:8px; display:block;">Interested Courses</label>
                        <div id="fbEdit_courses_container" style="display:grid; grid-template-columns:repeat(auto-fit, minmax(200px, 1fr)); gap:8px;">
                            @foreach([
                                'Full-Stack Development',
                                'Data Science AI & ML',
                                'Web Development',
                                'Graphic Design',
                                'Digital Marketing',
                                'Cyber Security & Ethical Hacking',
                                'UI/UX Design',
                                'Programming in Python',
                                'MERN Stack'
                            ] as $courseOpt)
                            <label style="display:flex; align-items:center; gap:8px; font-size:0.84rem; cursor:pointer; background:#f8fafc; border:1px solid #e2e8f0; border-radius:8px; padding:7px 12px;">
                                <input type="checkbox" name="interested_courses[]" value="{{ $courseOpt }}" class="fbEdit_course_cb">
                                <span>{{ $courseOpt }}</span>
                            </label>
                            @endforeach
                        </div>
                    </div>

                    <div>
                        <label class="label" style="font-weight:600; font-size:0.85rem; margin-bottom:6px; display:block;">Suggestions</label>
                        <textarea id="fbEdit_suggestions" name="suggestions" rows="3" class="input-text"></textarea>
                    </div>
                </div>
                <div class="modal-foot">
                    <button type="button" onclick="closeFbEdit()" class="tb-btn" style="padding:11px 20px;">Cancel</button>
                    <button type="submit" class="btn-publish" style="background:linear-gradient(135deg,#d97706,#f59e0b); padding:11px 24px;">
                        <i class="fa-solid fa-save"></i> Update Record
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL: Restore Feedback from Permanent Archive -->
    <div class="admin-modal-overlay" id="fbRestoreModal">
        <div class="admin-modal-box" style="max-width:520px;">
            <div class="modal-head">
                <h3 style="display:flex; align-items:center; gap:10px; color:#6d28d9;">
                    <span style="width:36px; height:36px; background:#f5f3ff; border-radius:10px; display:flex; align-items:center; justify-content:center;">
                        <i class="fa-solid fa-rotate-left"></i>
                    </span>
                    Restore Feedback Archive
                </h3>
                <button type="button" onclick="closeFbRestore()" style="background:none; border:none; font-size:1.3rem; cursor:pointer; color:#64748b;">✕</button>
            </div>
            <div class="modal-body" style="padding:24px;">
                <p style="font-size:0.92rem; color:#334155; line-height:1.6; margin-bottom:14px;">
                    This will safely restore all feedback submissions from the <strong>permanent archive file</strong> (<code style="background:#f1f5f9; padding:2px 6px; border-radius:4px;">database/seeders/feedback_archive.json</code>) into your database.
                </p>
                <div style="background:#f0fdf4; border:1px solid #bbf7d0; border-radius:10px; padding:14px; margin-bottom:14px; font-size:0.84rem; color:#15803d; line-height:1.6;">
                    <i class="fa-solid fa-shield-halved" style="margin-right:6px;"></i>
                    <strong>Safe Restore:</strong> Existing records will NOT be overwritten or lost. Any missing feedback records will be recreated with their original timestamps.
                </div>
            </div>
            <div class="modal-foot">
                <button type="button" onclick="closeFbRestore()" class="tb-btn" style="padding:11px 20px;">Cancel</button>
                <form method="POST" action="{{ url('/admin/feedback/restore') }}" style="margin:0;">
                    @csrf
                    <button type="submit" class="btn-publish" style="background:linear-gradient(135deg,#7c3aed,#6d28d9); padding:11px 24px;">
                        <i class="fa-solid fa-rotate-left"></i> Restore Feedback Now
                    </button>
                </form>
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

    <!-- MODAL 5: Quick Edit Blog -->
    <div class="admin-modal-overlay" id="editBlogModal">
        <div class="admin-modal-box-wide">
            <form method="POST" id="editBlogForm" action="" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="update_mode" value="1">
                <input type="hidden" name="ai_generated_image" id="editAiImagePath" value="">
                <div class="modal-head">
                    <h3 style="display:flex; align-items:center; gap:8px;">
                        <i class="fa-solid fa-pen-to-square" style="color:#2563eb;"></i>
                        <span id="editModalTitle">Edit Article</span>
                    </h3>
                    <button type="button" onclick="closeEditModal()" style="background:none; border:none; font-size:1.3rem; cursor:pointer; color:#64748b; line-height:1;">✕</button>
                </div>
                <div class="modal-body-scroll">

                    <!-- Title & Excerpt -->
                    <div class="form-group">
                        <label for="edit_title">Article Title *</label>
                        <input type="text" name="title" id="edit_title" class="form-control" required placeholder="Article headline...">
                    </div>
                    <div class="form-group">
                        <label for="edit_excerpt">Excerpt / Summary *</label>
                        <textarea name="excerpt" id="edit_excerpt" rows="2" class="form-control" required placeholder="2-3 sentence summary..."></textarea>
                    </div>

                    <!-- Main Content -->
                    <div class="form-group">
                        <label for="edit_content">Article Body Content (HTML)</label>
                        <textarea name="content" id="edit_content" rows="8" class="form-control" style="font-family:monospace; font-size:0.87rem;" placeholder="Full article HTML body..."></textarea>
                    </div>

                    <!-- Two-column grid -->
                    <div class="edit-form-grid">
                        <div class="form-group">
                            <label for="edit_author">Author</label>
                            <input type="text" name="author" id="edit_author" class="form-control" placeholder="Author name">
                        </div>
                        <div class="form-group">
                            <label for="edit_category">Category</label>
                            <input type="text" name="category" id="edit_category" class="form-control" list="editCategoryList" placeholder="e.g. Web Development">
                            <datalist id="editCategoryList">
                                <option value="Web Development">
                                <option value="Cyber Security">
                                <option value="Data Science & AI">
                                <option value="Programming">
                                <option value="Cloud Computing">
                            </datalist>
                        </div>
                        <div class="form-group">
                            <label for="edit_slug">URL Slug</label>
                            <input type="text" name="slug" id="edit_slug" class="form-control" placeholder="custom-url-slug">
                        </div>
                        <div class="form-group">
                            <label for="edit_tags">Tags (comma separated)</label>
                            <input type="text" name="tags" id="edit_tags" class="form-control" placeholder="PHP, Laravel, Tutorial">
                        </div>
                        <div class="form-group">
                            <label for="edit_date_posted">Publish Date</label>
                            <input type="date" name="date_posted" id="edit_date_posted" class="form-control">
                        </div>
                        <div class="form-group">
                            <label for="edit_status">Status</label>
                            <select name="status" id="edit_status" class="form-control">
                                <option value="published">Published</option>
                                <option value="draft">Draft</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="edit_reading_time">Reading Time (mins)</label>
                            <input type="number" name="reading_time" id="edit_reading_time" class="form-control" min="1" max="60" placeholder="4">
                        </div>
                        <div class="form-group">
                            <label for="edit_meta_title">SEO Meta Title</label>
                            <input type="text" name="meta_title" id="edit_meta_title" class="form-control" placeholder="Under 60 chars...">
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="edit_meta_description">SEO Meta Description</label>
                        <textarea name="meta_description" id="edit_meta_description" rows="2" class="form-control" placeholder="Under 160 chars..."></textarea>
                    </div>
                    <div class="form-group">
                        <label for="edit_meta_keywords">SEO Keywords</label>
                        <input type="text" name="meta_keywords" id="edit_meta_keywords" class="form-control" placeholder="keyword1, keyword2, keyword3">
                    </div>

                    <!-- Featured Image -->
                    <div class="form-group">
                        <label for="edit_image">Replace Featured Image (optional)</label>
                        <div id="editCurrentImage" style="margin-bottom:10px; display:none;">
                            <div style="display:flex; align-items:center; gap:12px; background:#f8fafc; padding:10px; border-radius:10px; border:1px solid #e2e8f0;">
                                <img id="editCurrentImageThumb" src="" style="width:70px; height:70px; object-fit:cover; border-radius:8px;" loading="lazy">
                                <div>
                                    <p style="font-size:0.82rem; font-weight:700; color:#0f172a; margin:0 0 2px;">Current Image</p>
                                    <span id="editCurrentImagePath" style="font-size:0.75rem; color:#64748b;"></span>
                                </div>
                            </div>
                        </div>
                        <input type="file" name="image" id="edit_image" class="form-control" style="padding:9px;" accept="image/*">
                    </div>

                </div>
                <div class="modal-foot">
                    <button type="button" onclick="closeEditModal()" class="tb-btn" style="padding:11px 20px;">Cancel</button>
                    <a id="editFullEditorLink" href="#" class="tb-btn" style="padding:11px 18px; background:#f0fdf4; color:#15803d; border-color:#bbf7d0;" title="Edit with full Quill WYSIWYG & dynamic sections">
                        <i class="fa-solid fa-pen-to-square"></i> Full Studio Editor
                    </a>
                    <a id="editLiveViewLink" href="#" target="_blank" class="tb-btn" style="padding:11px 18px;">
                        <i class="fa-solid fa-arrow-up-right-from-square"></i> View Live
                    </a>
                    <button type="submit" class="btn-publish" id="editSubmitBtn">
                        <i class="fa-solid fa-floppy-disk"></i> <span>Save Changes</span>
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL 6: Delete Confirmation -->
    <div class="admin-modal-overlay" id="deleteBlogModal">
        <div class="admin-modal-box" style="max-width:480px;">
            <div class="modal-head" style="border-bottom:none; padding-bottom:10px;">
                <h3 style="display:flex; align-items:center; gap:10px; color:#dc2626;">
                    <span style="width:36px; height:36px; background:#fee2e2; border-radius:10px; display:flex; align-items:center; justify-content:center;">
                        <i class="fa-solid fa-trash" style="font-size:0.95rem;"></i>
                    </span>
                    Delete Article
                </h3>
                <button type="button" onclick="closeDeleteModal()" style="background:none; border:none; font-size:1.3rem; cursor:pointer; color:#64748b;">✕</button>
            </div>
            <div class="modal-body" style="padding-top:0;">
                <p style="font-size:0.92rem; color:#475569; margin-bottom:14px;">You are about to permanently delete:</p>
                <div style="background:#fef2f2; border:1px solid #fecaca; border-radius:12px; padding:14px 18px; margin-bottom:18px;">
                    <p id="deleteBlogTitle" style="font-weight:700; color:#0f172a; font-size:0.95rem; margin:0;"></p>
                </div>
                <div style="background:#fff7ed; border:1px solid #fed7aa; border-radius:10px; padding:12px 16px; display:flex; gap:10px; align-items:flex-start;">
                    <i class="fa-solid fa-triangle-exclamation" style="color:#ea580c; margin-top:1px;"></i>
                    <p style="font-size:0.83rem; color:#9a3412; margin:0; line-height:1.5;">This action is <strong>irreversible</strong>. All blog content, sections, and associated data will be permanently removed.</p>
                </div>
            </div>
            <div class="modal-foot">
                <button type="button" onclick="closeDeleteModal()" class="tb-btn" style="padding:11px 22px;">Cancel</button>
                <form id="deleteBlogForm" method="POST" action="" style="margin:0;">
                    @csrf
                    <button type="submit" class="btn-publish" style="background:linear-gradient(135deg,#dc2626,#ef4444);">
                        <i class="fa-solid fa-trash"></i> Yes, Delete It
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- MODAL 7: Bulk Delete Confirmation -->
    <div class="admin-modal-overlay" id="bulkDeleteModal" style="display:none;">
        <div class="admin-modal-box" style="max-width:500px;">
            <div class="modal-head" style="border-bottom:none; padding-bottom:10px;">
                <h3 style="display:flex; align-items:center; gap:10px; color:#dc2626;">
                    <span style="width:36px; height:36px; background:#fee2e2; border-radius:10px; display:flex; align-items:center; justify-content:center;">
                        <i class="fa-solid fa-trash-can" style="font-size:0.95rem;"></i>
                    </span>
                    Bulk Delete Articles
                </h3>
                <button type="button" onclick="closeBulkDeleteModal()" style="background:none; border:none; font-size:1.3rem; cursor:pointer; color:#64748b;">✕</button>
            </div>
            <div class="modal-body" style="padding-top:0;">
                <p style="font-size:0.92rem; color:#475569; margin-bottom:12px;">
                    Are you sure you want to delete <strong id="bulkDeleteCount" style="color:#dc2626;">0</strong> selected article(s)?
                </p>
                <div id="bulkDeleteList" style="max-height:160px; overflow-y:auto; background:#f8fafc; border:1px solid #e2e8f0; border-radius:10px; padding:10px 14px; margin-bottom:16px; font-size:0.83rem; color:#334155;"></div>
                <div style="background:#fff7ed; border:1px solid #fed7aa; border-radius:10px; padding:12px 16px; display:flex; gap:10px; align-items:flex-start;">
                    <i class="fa-solid fa-triangle-exclamation" style="color:#ea580c; margin-top:1px;"></i>
                    <p style="font-size:0.83rem; color:#9a3412; margin:0; line-height:1.5;">An automated backup will be created in your backup manager before deletion.</p>
                </div>
            </div>
            <div class="modal-foot">
                <button type="button" onclick="closeBulkDeleteModal()" class="tb-btn" style="padding:11px 22px;">Cancel</button>
                <form id="bulkDeleteForm" method="POST" action="{{ url('/admin/blog/bulk-delete') }}" style="margin:0;">
                    @csrf
                    <div id="bulkDeleteHiddenInputs"></div>
                    <button type="submit" class="btn-publish" style="background:linear-gradient(135deg,#dc2626,#ef4444);">
                        <i class="fa-solid fa-trash"></i> Delete Selected
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- MODAL 8: Delete All Blogs Confirmation -->
    <div class="admin-modal-overlay" id="deleteAllBlogsModal" style="display:none;">
        <div class="admin-modal-box" style="max-width:500px;">
            <div class="modal-head" style="border-bottom:none; padding-bottom:10px;">
                <h3 style="display:flex; align-items:center; gap:10px; color:#b91c1c;">
                    <span style="width:36px; height:36px; background:#fef2f2; border-radius:10px; display:flex; align-items:center; justify-content:center;">
                        <i class="fa-solid fa-triangle-exclamation" style="font-size:1rem; color:#dc2626;"></i>
                    </span>
                    Delete All Articles
                </h3>
                <button type="button" onclick="closeDeleteAllBlogsModal()" style="background:none; border:none; font-size:1.3rem; cursor:pointer; color:#64748b;">✕</button>
            </div>
            <div class="modal-body" style="padding-top:0;">
                <p style="font-size:0.92rem; color:#475569; margin-bottom:14px;">
                    This will permanently delete <strong>EVERY single blog article</strong> and associated sub-sections from your website.
                </p>
                <div style="background:#fee2e2; border:1px solid #fca5a5; border-radius:10px; padding:12px 16px; margin-bottom:14px;">
                    <p style="font-size:0.83rem; color:#991b1b; margin:0; line-height:1.5; font-weight:600;">
                        ⚠️ Warning: All {{ count($blogs) }} blog post(s) will be completely wiped from the database. A safe automated backup will be archived first.
                    </p>
                </div>
                <p style="font-size:0.82rem; color:#64748b; margin:0;">
                    Type <strong>DELETE ALL</strong> below to confirm:
                </p>
                <input type="text" id="confirmDeleteAllInput" class="form-control" placeholder="DELETE ALL" style="margin-top:6px;" oninput="checkDeleteAllConfirm()">
            </div>
            <div class="modal-foot">
                <button type="button" onclick="closeDeleteAllBlogsModal()" class="tb-btn" style="padding:11px 22px;">Cancel</button>
                <form id="deleteAllBlogsForm" method="POST" action="{{ url('/admin/blog/bulk-delete') }}" style="margin:0;">
                    @csrf
                    <input type="hidden" name="delete_all" value="1">
                    <button type="submit" id="btnConfirmDeleteAll" class="btn-publish" style="background:#94a3b8; cursor:not-allowed;" disabled>
                        <i class="fa-solid fa-trash"></i> Wipe All Blogs
                    </button>
                </form>
            </div>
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

                // Ensure Quill content is synced on form submit
                const bForm = document.getElementById('blogForm');
                if (bForm) {
                    bForm.addEventListener('submit', function() {
                        if (quill && !isSourceMode) {
                            const html = quill.root.innerHTML;
                            document.getElementById('content').value = (html === '<p><br></p>') ? '' : html;
                        }
                    });
                }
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
            const allTabs   = ['cmsTab','analyticsTab','courseTab','dbTab','backupTab','securityTab','feedbackTab'];
            const allBtns   = ['btnCmsTab','btnAnalyticsTab','btnCourseTab','btnDbTab','btnBackupTab','btnSecurityTab','btnFeedbackTab'];

            allTabs.forEach(function(t) {
                const el = document.getElementById(t + 'Section');
                if (el) el.style.display = (t === tabName) ? 'block' : 'none';
            });
            allBtns.forEach(function(b) {
                const el = document.getElementById(b);
                const tabKey = b.replace('btn','').replace('Tab','tab').toLowerCase();
                if (el) el.classList.toggle('active', b === 'btn' + tabName.charAt(0).toUpperCase() + tabName.slice(1));
            });
        }

        // ====================================================================
        // --- CRUD: Blog Management Functions ---
        // ====================================================================

        /**
         * Scroll to the compose/create form at the top of the CMS tab
         */
        function scrollToCompose() {
            switchTab('cmsTab');
            setTimeout(function() {
                const panel = document.querySelector('#cmsTabSection .panel');
                if (panel) panel.scrollIntoView({ behavior: 'smooth', block: 'start' });
                const titleInput = document.getElementById('title');
                if (titleInput) { titleInput.focus(); titleInput.scrollIntoView({ behavior: 'smooth', block: 'center' }); }
            }, 80);
        }

        /**
         * Submit compose form with status explicitly set to 'draft'
         */
        function submitAsDraft() {
            const statusSelect = document.getElementById('blogStatusSelect');
            if (statusSelect) statusSelect.value = 'draft';
            const form = document.querySelector('#cmsTabSection form');
            if (form) {
                if (form.reportValidity && !form.reportValidity()) {
                    return;
                }
                form.submit();
            }
        }

        /**
         * Open the Edit Blog Modal and populate all fields
         */
        function openEditModal(blogId) {
            console.log('Opening edit modal for blogId:', blogId);
            console.log('Available data store keys:', Object.keys(window.blogDataStore || {}));
            
            const data = window.blogDataStore[blogId];
            if (!data) {
                console.error('Blog data not found for ID:', blogId);
                alert('Error: Could not load blog data. Please refresh the page and try again.');
                return;
            }
            console.log('Blog data loaded:', data);

            const form = document.getElementById('editBlogForm');
            form.action = '/admin/blog/update/' + blogId;
            console.log('Form action set to:', form.action);

            document.getElementById('editModalTitle').textContent = 'Edit: ' + (data.title ? data.title.substring(0, 50) + (data.title.length > 50 ? '...' : '') : 'Article');
            document.getElementById('edit_title').value        = data.title || '';
            document.getElementById('edit_excerpt').value      = data.excerpt || '';
            document.getElementById('edit_content').value      = data.main_content || '';
            document.getElementById('edit_author').value       = data.author || '';
            document.getElementById('edit_category').value     = data.category || '';
            document.getElementById('edit_slug').value         = data.slug || '';
            document.getElementById('edit_tags').value         = data.tags || '';
            document.getElementById('edit_status').value       = data.status || 'published';
            document.getElementById('edit_reading_time').value = data.reading_time || 4;
            document.getElementById('edit_date_posted').value  = data.date_posted || '';
            document.getElementById('edit_meta_title').value       = data.meta_title || '';
            document.getElementById('edit_meta_description').value = data.meta_description || '';
            document.getElementById('edit_meta_keywords').value    = data.meta_keywords || '';

            // Show current image if exists
            const imgContainer = document.getElementById('editCurrentImage');
            const imgThumb = document.getElementById('editCurrentImageThumb');
            const imgPath = document.getElementById('editCurrentImagePath');
            if (data.main_image) {
                imgThumb.src = '/' + data.main_image;
                imgPath.textContent = data.main_image;
                imgContainer.style.display = 'block';
            } else {
                imgContainer.style.display = 'none';
            }

            // Set live view link & full editor link
            const slug = data.slug || blogId;
            document.getElementById('editLiveViewLink').href = '/blog/' + slug;
            const fullEditLink = document.getElementById('editFullEditorLink');
            if (fullEditLink) {
                fullEditLink.href = '/admin/dashboard?edit_id=' + blogId;
            }

            // Show the modal
            document.getElementById('editBlogModal').style.display = 'flex';
            document.getElementById('edit_title').focus();
        }

        function closeEditModal() {
            document.getElementById('editBlogModal').style.display = 'none';
        }

        /**
         * Open the Delete Confirmation Modal
         */
        function openDeleteModal(blogId, title) {
            document.getElementById('deleteBlogTitle').textContent = title;
            document.getElementById('deleteBlogForm').action = '/admin/blog/delete/' + blogId;
            document.getElementById('deleteBlogModal').style.display = 'flex';
        }

        function closeDeleteModal() {
            document.getElementById('deleteBlogModal').style.display = 'none';
        }

        /**
         * Close any modal when clicking the backdrop overlay
         */
        document.addEventListener('click', function(e) {
            if (e.target.classList.contains('admin-modal-overlay')) {
                e.target.style.display = 'none';
            }
        });

        /**
         * Close modals on Escape key
         */
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                closeEditModal();
                closeDeleteModal();
                closeBulkDeleteModal();
                closeDeleteAllBlogsModal();
                closeAiModal();
                closeKeyModal();
                closeCreateBackupModal();
                closeUploadBackupModal();
                closeSidebar();
            }
        });

        // ====================================================================
        // --- Sidebar Toggle (Mobile/Tablet) ---
        // ====================================================================
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('sidebarOverlay');
            const isOpen = sidebar.classList.toggle('open');
            overlay.classList.toggle('visible', isOpen);
            document.body.style.overflow = isOpen ? 'hidden' : '';
        }

        function closeSidebar() {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('sidebarOverlay');
            if (sidebar.classList.contains('open')) {
                sidebar.classList.remove('open');
                overlay.classList.remove('visible');
                document.body.style.overflow = '';
            }
        }

        // Close sidebar when clicking a menu link on mobile
        document.addEventListener('click', function(e) {
            if (e.target.closest('.menu-link')) {
                closeSidebar();
            }
        });

        // ====================================================================
        // --- Bulk Selection & Deletion Handlers ---
        // ====================================================================

        function toggleSelectAllBlogs(masterCheckbox) {
            const checkboxes = document.querySelectorAll('.blog-select-checkbox');
            checkboxes.forEach(cb => {
                const row = cb.closest('.blog-row-item');
                if (!row || row.style.display !== 'none') {
                    cb.checked = masterCheckbox.checked;
                    if (row) {
                        row.style.background = cb.checked ? '#f0fdf4' : '';
                    }
                }
            });
            updateBulkDeleteState();
        }

        function onBlogRowCheckboxChange() {
            const checkboxes = document.querySelectorAll('.blog-select-checkbox');
            checkboxes.forEach(cb => {
                const row = cb.closest('.blog-row-item');
                if (row) {
                    row.style.background = cb.checked ? '#f0fdf4' : '';
                }
            });
            updateBulkDeleteState();
        }

        function updateBulkDeleteState() {
            const checked = document.querySelectorAll('.blog-select-checkbox:checked');
            const visibleRows = Array.from(document.querySelectorAll('#blogsTableBody .blog-row-item')).filter(r => r.style.display !== 'none');
            const master = document.getElementById('selectAllBlogsCheckbox');
            if (master) {
                master.checked = visibleRows.length > 0 && checked.length === visibleRows.length;
                master.indeterminate = checked.length > 0 && checked.length < visibleRows.length;
            }

            const bulkBtn = document.getElementById('bulkDeleteBtn');
            const countBadge = document.getElementById('bulkDeleteCountBadge');
            if (bulkBtn) {
                if (checked.length > 0) {
                    bulkBtn.style.display = 'inline-flex';
                    if (countBadge) countBadge.textContent = checked.length;
                } else {
                    bulkBtn.style.display = 'none';
                }
            }
        }

        function openBulkDeleteModal() {
            const checked = document.querySelectorAll('.blog-select-checkbox:checked');
            if (checked.length === 0) {
                alert('Please select at least one article to delete.');
                return;
            }
            const countEl = document.getElementById('bulkDeleteCount');
            const listEl = document.getElementById('bulkDeleteList');
            const hiddenInputsContainer = document.getElementById('bulkDeleteHiddenInputs');

            countEl.textContent = checked.length;
            listEl.innerHTML = '';
            hiddenInputsContainer.innerHTML = '';

            checked.forEach(cb => {
                const title = cb.dataset.title || ('Article #' + cb.value);
                const item = document.createElement('div');
                item.style.padding = '6px 0';
                item.style.borderBottom = '1px solid #f1f5f9';
                item.style.display = 'flex';
                item.style.alignItems = 'center';
                item.style.gap = '8px';
                item.innerHTML = '<i class="fa-regular fa-file-lines" style="color:#ef4444;"></i> <span style="white-space:nowrap; overflow:hidden; text-overflow:ellipsis;">' + escapeHtml(title) + '</span>';
                listEl.appendChild(item);

                const input = document.createElement('input');
                input.type = 'hidden';
                input.name = 'blog_ids[]';
                input.value = cb.value;
                hiddenInputsContainer.appendChild(input);
            });

            document.getElementById('bulkDeleteModal').style.display = 'flex';
        }

        function closeBulkDeleteModal() {
            document.getElementById('bulkDeleteModal').style.display = 'none';
        }

        function openDeleteAllBlogsModal() {
            const modal = document.getElementById('deleteAllBlogsModal');
            if (modal) {
                const input = document.getElementById('confirmDeleteAllInput');
                if (input) input.value = '';
                const btn = document.getElementById('btnConfirmDeleteAll');
                if (btn) {
                    btn.disabled = true;
                    btn.style.background = '#94a3b8';
                    btn.style.cursor = 'not-allowed';
                }
                modal.style.display = 'flex';
            }
        }

        function closeDeleteAllBlogsModal() {
            const modal = document.getElementById('deleteAllBlogsModal');
            if (modal) modal.style.display = 'none';
        }

        function checkDeleteAllConfirm() {
            const input = document.getElementById('confirmDeleteAllInput');
            const btn = document.getElementById('btnConfirmDeleteAll');
            if (input && btn) {
                if (input.value.trim().toUpperCase() === 'DELETE ALL') {
                    btn.disabled = false;
                    btn.style.background = 'linear-gradient(135deg, #dc2626, #ef4444)';
                    btn.style.cursor = 'pointer';
                } else {
                    btn.disabled = true;
                    btn.style.background = '#94a3b8';
                    btn.style.cursor = 'not-allowed';
                }
            }
        }

        function escapeHtml(text) {
            const div = document.createElement('div');
            div.textContent = text;
            return div.innerHTML;
        }

        /**
         * Filter the blogs table by search + status + category
         */
        function filterBlogsTable() {
            const query   = (document.getElementById('blogSearchInput').value || '').toLowerCase();
            const status  = (document.getElementById('statusFilterSelect').value || '').toLowerCase();
            const category = (document.getElementById('categoryFilterSelect').value || '').toLowerCase();

            const rows = document.querySelectorAll('#blogsTableBody .blog-row-item');
            let visibleCount = 0;

            rows.forEach(function(row) {
                const title   = (row.dataset.title || '');
                const author  = (row.dataset.author || '');
                const cat     = (row.dataset.category || '');
                const rowStatus = (row.dataset.status || '');

                const matchQuery    = !query    || title.includes(query) || author.includes(query) || cat.includes(query);
                const matchStatus   = !status   || rowStatus === status;
                const matchCategory = !category || cat.includes(category);

                if (matchQuery && matchStatus && matchCategory) {
                    row.style.display = 'flex';
                    visibleCount++;
                } else {
                    row.style.display = 'none';
                }
            });

            const noResults = document.getElementById('noSearchResults');
            if (noResults) noResults.style.display = (visibleCount === 0 && rows.length > 0) ? 'block' : 'none';

            updateBulkDeleteState();
        }

        function clearBlogFilters() {
            document.getElementById('blogSearchInput').value = '';
            document.getElementById('statusFilterSelect').value = '';
            document.getElementById('categoryFilterSelect').value = '';
            filterBlogsTable();
        }

        /**
         * Toggle blog published/draft status via AJAX (no page reload)
         */
        function toggleBlogStatus(blogId, statusBadgeEl, rowEl) {
            const origHtml = statusBadgeEl.innerHTML;
            statusBadgeEl.innerHTML = '<i class="fa-solid fa-spinner fa-spin" style="font-size:10px;"></i>';

            fetch('/admin/blog/toggle-status/' + blogId, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken }
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    const isPublished = data.status === 'published';
                    statusBadgeEl.className = 'status-badge ' + (isPublished ? 'status-published' : 'status-draft');
                    statusBadgeEl.innerHTML = isPublished
                        ? '<i class="fa-solid fa-circle" style="font-size:6px;"></i> Published'
                        : '<i class="fa-regular fa-clock" style="font-size:9px;"></i> Draft';
                    if (rowEl) rowEl.dataset.status = data.status;
                } else {
                    statusBadgeEl.innerHTML = origHtml;
                    alert('Error: ' + (data.message || 'Could not toggle status.'));
                }
            })
            .catch(() => {
                statusBadgeEl.innerHTML = origHtml;
                alert('Network error while toggling status.');
            });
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
        document.addEventListener('DOMContentLoaded', function() {
            updateLivePreview();

            const hash = window.location.hash;
            const search = window.location.search;
            if (hash === '#backupTabSection' || hash === '#backupTab') {
                switchTab('backupTab');
            } else if (hash === '#analyticsTabSection' || hash === '#analyticsTab') {
                switchTab('analyticsTab');
            } else if (hash === '#courseTabSection' || hash === '#courseTab') {
                switchTab('courseTab');
            } else if (hash === '#dbTabSection' || hash === '#dbTab') {
                switchTab('dbTab');
            } else if (hash === '#feedbackTab' || hash === '#feedbackTabSection' || search.indexOf('fb_') !== -1) {
                switchTab('feedbackTab');
            }
        });
        // ====================================================================
        // --- CRUD: Feedback Management Functions ---
        // ====================================================================
        // View Detail Modal
        function openFbDetail(data) {
            document.getElementById('fbDetailName').textContent = data.student_name || 'Feedback Detail';
            const fields = [
                { label:'Student Name',       val: data.student_name },
                { label:'Contact Number',     val: data.contact_number },
                { label:'Email Address',      val: data.email || '—' },
                { label:'Course',             val: data.course },
                { label:'Semester',           val: data.semester },
                { label:'Submitted At',       val: data.submitted_at },
                { label:'Heard About',        val: data.heard_about },
                { label:'Overall Assessment', val: data.overall_assessment },
                { label:'Seminar Length',     val: data.seminar_length },
                { label:'Recommend',          val: data.recommend },
                { label:'Team Experience',    val: data.team_experience },
                { label:'Session Interest',   val: data.session_interest },
            ];
            let html = '';
            fields.forEach(function(f) {
                html += `<div><label style="font-size:.74rem;font-weight:700;color:#64748b;text-transform:uppercase;letter-spacing:.05em;display:block;margin-bottom:4px;">${f.label}</label><p style="font-size:.92rem;font-weight:500;color:#0f172a;">${f.val || '—'}</p></div>`;
            });
            html += '<hr style="grid-column:1/-1;border:none;border-top:1px solid #e2e8f0;">';
            html += '<div style="grid-column:1/-1;"><label style="font-size:.74rem;font-weight:700;color:#64748b;text-transform:uppercase;letter-spacing:.05em;display:block;margin-bottom:6px;">Interested Courses</label>';
            if (data.interested_courses && data.interested_courses.length) {
                html += '<div style="display:flex;flex-wrap:wrap;gap:6px;">';
                data.interested_courses.forEach(function(c) {
                    html += `<span style="background:rgba(255,85,50,.08);color:var(--primary-color);border:1px solid rgba(255,85,50,.2);padding:4px 12px;border-radius:20px;font-size:.8rem;font-weight:600;">${c}</span>`;
                });
                html += '</div></div>';
            } else {
                html += '<p style="color:#94a3b8;">—</p></div>';
            }
            html += `<div style="grid-column:1/-1;"><label style="font-size:.74rem;font-weight:700;color:#64748b;text-transform:uppercase;letter-spacing:.05em;display:block;margin-bottom:6px;">Suggestions</label><div style="background:#f8fafc;border:1px solid #e2e8f0;border-radius:10px;padding:14px;font-size:.88rem;line-height:1.7;color:#0f172a;">${data.suggestions || '<em style="color:#94a3b8;">No suggestions provided</em>'}</div></div>`;

            document.getElementById('fbDetailGrid').innerHTML = html;
            document.getElementById('fbDetailModal').style.display = 'flex';
        }

        function closeFbDetail() {
            document.getElementById('fbDetailModal').style.display = 'none';
        }

        // Create Modal
        function openFbCreate() {
            document.getElementById('fbCreateModal').style.display = 'flex';
        }

        function closeFbCreate() {
            document.getElementById('fbCreateModal').style.display = 'none';
        }

        // Edit Modal
        function openFbEdit(data) {
            document.getElementById('fbEditTitle').textContent = 'Edit: ' + (data.student_name || 'Feedback Record');
            document.getElementById('fbEditForm').action = '/admin/feedback/update/' + data.id;
            document.getElementById('fbEdit_student_name').value = data.student_name || '';
            document.getElementById('fbEdit_contact_number').value = data.contact_number || '';
            document.getElementById('fbEdit_email').value = data.email || '';
            document.getElementById('fbEdit_course').value = data.course || '';
            document.getElementById('fbEdit_semester').value = data.semester || '';
            document.getElementById('fbEdit_heard_about').value = data.heard_about || 'Social Media';
            document.getElementById('fbEdit_overall_assessment').value = data.overall_assessment || 'Satisfied';
            document.getElementById('fbEdit_seminar_length').value = data.seminar_length || 'Satisfied';
            document.getElementById('fbEdit_recommend').value = data.recommend || 'Very Likely';
            document.getElementById('fbEdit_team_experience').value = data.team_experience || 'Excellent';
            document.getElementById('fbEdit_session_interest').value = data.session_interest || 'Excellent';
            document.getElementById('fbEdit_status').value = data.status || 'published';
            document.getElementById('fbEdit_suggestions').value = data.suggestions || '';
            const courses = Array.isArray(data.interested_courses) ? data.interested_courses : [];
            document.querySelectorAll('.fbEdit_course_cb').forEach(function(cb) {
                cb.checked = courses.includes(cb.value);
            });

            document.getElementById('fbEditModal').style.display = 'flex';
        }

        function closeFbEdit() {
            document.getElementById('fbEditModal').style.display = 'none';
        }

        // Delete Modal
        function openFbDelete(id, name) {
            document.getElementById('fbDeleteName').textContent = name;
            document.getElementById('fbDeleteForm').action = '/admin/feedback/delete/' + id;
            document.getElementById('fbDeleteModal').style.display = 'flex';
        }

        function closeFbDelete() {
            document.getElementById('fbDeleteModal').style.display = 'none';
        }

        // Restore Modal
        function openFbRestore() {
            document.getElementById('fbRestoreModal').style.display = 'flex';
        }

        function closeFbRestore() {
            document.getElementById('fbRestoreModal').style.display = 'none';
        }

        // ====================================================================
        // --- CSRF Token Auto-Refresh (Fixes 419 Page Expired) ---
        // ====================================================================
        (function() {
            const CSRF_META_SELECTOR = 'meta[name="csrf-token"]';
            const FORMS_SELECTOR = 'form[method="POST"]:not([data-csrf-bound])';
            
            function getFreshToken() {
                const meta = document.querySelector(CSRF_META_SELECTOR);
                return meta ? meta.content : '';
            }

            function bindCsrfToForms() {
                const forms = document.querySelectorAll(FORMS_SELECTOR);
                forms.forEach(form => {
                    form.dataset.csrfBound = 'true';
                    
                    // Ensure hidden _token input exists and is fresh
                    let tokenInput = form.querySelector('input[name="_token"]');
                    if (!tokenInput) {
                        tokenInput = document.createElement('input');
                        tokenInput.type = 'hidden';
                        tokenInput.name = '_token';
                        form.prepend(tokenInput);
                    }
                    
                    // Update token before submit
                    form.addEventListener('submit', function() {
                        const freshToken = getFreshToken();
                        if (freshToken) {
                            tokenInput.value = freshToken;
                        }
                    });
                });
            }

            // Initial bind
            bindCsrfToForms();

            // Re-bind when new forms are added (e.g., modals)
            const observer = new MutationObserver(function(mutations) {
                mutations.forEach(function(mutation) {
                    mutation.addedNodes.forEach(function(node) {
                        if (node.nodeType === 1) { // Element node
                            if (node.matches && node.matches(FORMS_SELECTOR)) {
                                bindCsrfToForms();
                            }
                            const forms = node.querySelectorAll ? node.querySelectorAll(FORMS_SELECTOR) : [];
                            forms.forEach(f => bindCsrfToForms());
                        }
                    });
                });
            });
            observer.observe(document.body, { childList: true, subtree: true });

            // Periodic token refresh (every 5 minutes)
            setInterval(function() {
                const token = getFreshToken();
                if (token) {
                    document.querySelectorAll('input[name="_token"]').forEach(input => {
                        input.value = token;
                    });
                }
            }, 5 * 60 * 1000);
        })();
    </script>
</body>
</html>
