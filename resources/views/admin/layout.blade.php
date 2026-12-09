<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'Netcoder Admin | Blog CMS & AI Studio' }}</title>
    <!-- Google Fonts Outfit & Inter -->
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- Font Awesome Icons (v6.5.2 + Official Kit for 100% Reliable Icon Rendering) -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer">
    <script src="https://kit.fontawesome.com/d77f9101f7.js" crossorigin="anonymous"></script>
    
    <style>
        :root {
            --bg-color: #f1f5f9;
            --sidebar-bg: #ffffff;
            --card-bg: #ffffff;
            --border-color: #cbd5e1;
            --primary-color: #ea580c;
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

        .glowing-circle {
            position: absolute; border-radius: 50%; filter: blur(140px); z-index: 1; opacity: 0.12; pointer-events: none;
        }
        .circle-1 { width: 500px; height: 500px; background: var(--primary-color); top: -200px; left: 20%; }
        .circle-2 { width: 400px; height: 400px; background: var(--indigo); bottom: 10%; right: 10%; }

        /* Sidebar Navigation */
        .sidebar {
            width: 270px; background: var(--sidebar-bg); border-right: 1px solid var(--border-color);
            padding: 1.8rem 1.25rem; display: flex; flex-direction: column; position: fixed; height: 100vh; z-index: 100;
            transform: translateX(0); transition: transform 0.3s ease; overflow-y: auto;
        }

        .sidebar-brand { display: flex; align-items: center; justify-content: center; margin-bottom: 1.75rem; }
        .sidebar-brand-img { max-width: 155px; height: auto; object-fit: contain; }
        .sidebar-menu { list-style: none; display: flex; flex-direction: column; gap: 5px; margin-bottom: 1.5rem; }
        .sidebar-section-label {
            font-size: 0.7rem; font-weight: 800; text-transform: uppercase; letter-spacing: 0.08em;
            color: #94a3b8; padding: 12px 12px 4px; margin-top: 4px;
        }
        .sidebar-badge {
            margin-left: auto; background: #ea580c; color: #ffffff; font-size: 0.7rem; font-weight: 700;
            padding: 2px 8px; border-radius: 999px; line-height: 1.3;
        }

        .menu-link {
            display: flex; align-items: center; gap: 12px; padding: 11px 14px; color: var(--text-muted);
            text-decoration: none; border-radius: 12px; font-weight: 500; font-size: 0.89rem; transition: all 0.2s ease; cursor: pointer;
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

        /* Main Workspace */
        .workspace {
            margin-left: 270px; flex: 1; padding: 2.5rem; position: relative; z-index: 10; width: calc(100% - 270px);
        }

        .workspace-header {
            display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem; flex-wrap: wrap; gap: 18px;
        }
        .header-title { display: flex; align-items: center; gap: 12px; }
        .header-brand { display: flex; align-items: center; gap: 10px; }
        .header-brand-img { height: 36px; width: auto; object-fit: contain; }
        .header-brand h1 { font-family: 'Outfit', sans-serif; font-size: clamp(1.2rem, 2.5vw, 1.7rem); font-weight: 700; color: #0f172a; margin: 0; line-height: 1.2; }
        .header-brand p { font-size: 0.8rem; color: #64748b; margin: 2px 0 0; line-height: 1.2; }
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

        .sidebar-toggle {
            display: none; background: #ffffff; border: 1px solid var(--border-color); color: var(--text-main);
            padding: 10px 12px; border-radius: 10px; cursor: pointer; font-size: 1.1rem;
            align-items: center; justify-content: center; transition: 0.2s ease;
        }
        .sidebar-toggle:hover { border-color: var(--primary-color); color: var(--primary-color); background: #fff8f5; }

        /* Stats Grid */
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
        .stat-purple { background: rgba(139, 92, 246, 0.1); color: var(--purple); }
        .stat-indigo { background: rgba(99, 102, 241, 0.1); color: var(--indigo); }
        .stat-teal { background: rgba(20, 184, 166, 0.1); color: var(--teal); }
        .stat-details h3 { font-family: 'Outfit', sans-serif; font-size: 1.6rem; font-weight: 800; color: #0f172a; margin-bottom: 2px; }
        .stat-details p { font-size: 0.82rem; color: #64748b; font-weight: 500; }

        /* Panel */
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

        .btn-publish {
            background: var(--primary-gradient); color: white; border: none; padding: 13px 24px; border-radius: 12px; cursor: pointer; font-weight: 700; font-size: 0.95rem; display: inline-flex; align-items: center; gap: 8px; transition: 0.2s ease;
        }
        .btn-publish:hover { opacity: 0.92; transform: translateY(-1px); }

        .tb-btn {
            background: #ffffff; border: 1px solid #cbd5e1; padding: 6px 10px; border-radius: 6px; font-size: 0.8rem; font-weight: 600; color: #334155; cursor: pointer; transition: all 0.15s ease; display: inline-flex; align-items: center; gap: 4px;
        }
        .tb-btn:hover { background: var(--primary-color); color: #ffffff; border-color: var(--primary-color); }

        /* Modal */
        .admin-modal-overlay {
            position: fixed; inset: 0; background: rgba(15, 23, 42, 0.6); backdrop-filter: blur(4px); z-index: 1000; display: none; align-items: center; justify-content: center; padding: 20px;
        }
        .admin-modal-box {
            background: #ffffff; border-radius: 22px; width: 100%; max-width: 600px; box-shadow: 0 20px 50px rgba(0,0,0,0.2); overflow: hidden; animation: modalPop 0.2s ease-out;
        }
        .admin-modal-box-wide { max-width: 820px; }
        @keyframes modalPop { from { transform: scale(0.95); opacity: 0; } to { transform: scale(1); opacity: 1; } }
        .modal-head {
            padding: 20px 24px; border-bottom: 1px solid #e2e8f0; display: flex; justify-content: space-between; align-items: center;
        }
        .modal-head h3 { font-family: 'Outfit', sans-serif; font-size: 1.25rem; font-weight: 700; }
        .modal-body { padding: 24px; max-height: 75vh; overflow-y: auto; }
        .modal-body-scroll { flex: 1; overflow-y: auto; padding: 24px; }
        .modal-foot { padding: 16px 24px; border-top: 1px solid #e2e8f0; display: flex; justify-content: flex-end; gap: 10px; background: #f8fafc; }

        .spinner {
            display: inline-block; width: 16px; height: 16px; border: 2px solid rgba(255,255,255,0.3); border-radius: 50%; border-top-color: #fff; animation: spin 0.8s linear infinite;
        }
        @keyframes spin { to { transform: rotate(360deg); } }

        /* Sidebar Overlay */
        .sidebar-overlay {
            display: none; position: fixed; inset: 0; background: rgba(15,23,42,0.5); backdrop-filter: blur(4px); z-index: 99; opacity: 0; visibility: hidden; transition: all 0.3s ease;
        }
        .sidebar-overlay.visible { opacity: 1; visibility: visible; }

        /* Blogs Table */
        .blogs-table-card {
            background: #fff; border: 1px solid var(--border-color); border-radius: 18px; overflow: hidden; box-shadow: 0 4px 15px rgba(0,0,0,0.02);
        }
        .blog-row-item {
            display: flex; justify-content: space-between; align-items: center; padding: 16px 20px; border-bottom: 1px solid #f1f5f9; gap: 14px; flex-wrap: wrap; transition: background 0.15s ease;
        }
        .blog-row-item:hover { background: #fafafa; }
        .blog-row-item:last-child { border-bottom: none; }

        .status-badge {
            display: inline-flex; align-items: center; gap: 5px; font-size: 0.72rem; font-weight: 700; padding: 3px 9px; border-radius: 20px; text-transform: uppercase; letter-spacing: 0.02em;
        }
        .status-published { background: #dcfce7; color: #166534; border: 1px solid #bbf7d0; }
        .status-draft { background: #fef3c7; color: #92400e; border: 1px solid #fde68a; }

        .badge-views {
            background: #f1f5f9; color: #0f172a; padding: 4px 10px; border-radius: 20px; font-size: 0.78rem; font-weight: 700; display: inline-flex; align-items: center; gap: 5px; border: 1px solid #e2e8f0;
        }
        .badge-views i { color: var(--primary-color); }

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

        /* Loading States & Progress Indicators */
        .loading-overlay {
            position: absolute; inset: 0; background: rgba(255,255,255,0.9); display: flex; align-items: center; justify-content: center; z-index: 10; border-radius: inherit;
        }
        .loading-spinner {
            width: 40px; height: 40px; border: 3px solid var(--border-color); border-top-color: var(--primary-color); border-radius: 50%; animation: spin 0.8s linear infinite;
        }

        /* Universal High-Visibility Button Loading */
        .btn-loading {
            position: relative !important;
            color: transparent !important;
            pointer-events: none !important;
            user-select: none !important;
        }
        .btn-loading * {
            visibility: hidden !important;
            opacity: 0 !important;
        }
        .btn-loading::after {
            content: '' !important;
            position: absolute !important;
            width: 16px !important;
            height: 16px !important;
            top: 50% !important;
            left: 50% !important;
            margin: -8px 0 0 -8px !important;
            border: 2px solid rgba(255, 255, 255, 0.35) !important;
            border-top-color: #ffffff !important;
            border-radius: 50% !important;
            animation: btnSpin 0.75s linear infinite !important;
            visibility: visible !important;
            opacity: 1 !important;
            z-index: 3 !important;
            box-sizing: border-box !important;
        }

        /* Light & Table Buttons Loading Spinner (Primary Orange) */
        .tb-btn.btn-loading::after,
        .btn-action-top.btn-loading::after,
        .btn-light.btn-loading::after,
        button.tb-btn.btn-loading::after,
        a.tb-btn.btn-loading::after {
            border-color: rgba(234, 88, 12, 0.2) !important;
            border-top-color: var(--primary-color, #ea580c) !important;
        }

        /* Danger / Delete Buttons Loading Spinner (Red) */
        .btn-danger.btn-loading::after,
        .btn-publish[style*="ef4444"].btn-loading::after,
        .btn-publish[style*="dc2626"].btn-loading::after,
        .tb-btn[style*="ef4444"].btn-loading::after,
        .tb-btn[style*="dc2626"].btn-loading::after,
        button[onclick*="Delete"].tb-btn.btn-loading::after,
        button[onclick*="delete"].tb-btn.btn-loading::after {
            border-color: rgba(239, 68, 68, 0.25) !important;
            border-top-color: #ef4444 !important;
        }

        @keyframes btnSpin {
            to { transform: rotate(360deg); }
        }

        /* Top Progress Bar for Tab/Action Loading */
        .admin-tab-progress {
            position: fixed;
            top: 0;
            left: 0;
            height: 3px;
            width: 0%;
            background: linear-gradient(90deg, #ea580c 0%, #f97316 50%, #fb923c 100%);
            box-shadow: 0 0 10px rgba(234, 88, 12, 0.6);
            z-index: 99999;
            transition: width 0.25s cubic-bezier(0.4, 0, 0.2, 1), opacity 0.25s ease;
            pointer-events: none;
            opacity: 0;
        }
        .admin-tab-progress.loading {
            opacity: 1;
        }

        /* Tab Transition */
        .tab-content {
            animation: tabContentEnter 0.25s cubic-bezier(0.16, 1, 0.3, 1) forwards;
        }
        @keyframes tabContentEnter {
            from {
                opacity: 0;
                transform: translateY(6px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Table Row Action Animations */
        .blog-row-item {
            transition: all 0.35s cubic-bezier(0.16, 1, 0.3, 1);
        }
        .blog-row-item.row-deleting {
            opacity: 0 !important;
            transform: scale(0.96) translateX(-20px) !important;
            max-height: 0 !important;
            padding-top: 0 !important;
            padding-bottom: 0 !important;
            margin-top: 0 !important;
            margin-bottom: 0 !important;
            border: none !important;
            overflow: hidden !important;
        }
        .blog-row-item.row-updated {
            animation: rowUpdatedFlash 1.6s ease;
        }
        @keyframes rowUpdatedFlash {
            0% { background-color: #ecfdf5; box-shadow: 0 0 0 2px #10b981; }
            50% { background-color: #f0fdf4; box-shadow: 0 0 0 2px #34d399; }
            100% { background-color: #ffffff; box-shadow: none; }
        }

        /* Premium Toast Notifications */
        .toast-container {
            position: fixed;
            top: 24px;
            right: 24px;
            z-index: 9999;
            display: flex;
            flex-direction: column;
            gap: 12px;
            pointer-events: none;
        }
        .toast {
            pointer-events: auto;
            background: #ffffff;
            border-radius: 14px;
            padding: 14px 18px;
            box-shadow: 0 12px 35px rgba(15, 23, 42, 0.12), 0 2px 6px rgba(0, 0, 0, 0.04);
            display: flex;
            align-items: flex-start;
            gap: 12px;
            min-width: 320px;
            max-width: 440px;
            border: 1px solid #e2e8f0;
            border-left: 5px solid #6366f1;
            position: relative;
            overflow: hidden;
            animation: toastSlideIn 0.35s cubic-bezier(0.16, 1, 0.3, 1) forwards;
            transition: all 0.25s ease;
        }
        .toast:hover {
            box-shadow: 0 16px 40px rgba(15, 23, 42, 0.16);
            transform: translateY(-2px);
        }
        .toast.success { border-left-color: #10b981; }
        .toast.error { border-left-color: #ef4444; }
        .toast.warning { border-left-color: #f59e0b; }
        .toast.info { border-left-color: #3b82f6; }
        .toast-icon-box {
            width: 36px;
            height: 36px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            font-size: 1.15rem;
        }
        .toast.success .toast-icon-box { background: #ecfdf5; color: #10b981; }
        .toast.error .toast-icon-box { background: #fef2f2; color: #ef4444; }
        .toast.warning .toast-icon-box { background: #fffbeb; color: #f59e0b; }
        .toast.info .toast-icon-box { background: #eff6ff; color: #3b82f6; }
        .toast-content {
            flex: 1;
            min-width: 0;
            padding-top: 1px;
        }
        .toast-title {
            font-weight: 700;
            font-size: 0.92rem;
            color: #0f172a;
            margin-bottom: 2px;
            line-height: 1.3;
        }
        .toast-message {
            font-size: 0.82rem;
            color: #64748b;
            line-height: 1.45;
            word-break: break-word;
        }
        .toast-close {
            background: transparent;
            border: none;
            color: #94a3b8;
            cursor: pointer;
            width: 26px;
            height: 26px;
            border-radius: 6px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.85rem;
            transition: all 0.2s ease;
            flex-shrink: 0;
            margin-left: 4px;
            padding: 0;
        }
        .toast-close:hover {
            background: #f1f5f9;
            color: #334155;
        }
        .toast-progress {
            position: absolute;
            bottom: 0;
            left: 0;
            height: 3px;
            background: rgba(0, 0, 0, 0.06);
            width: 100%;
        }
        .toast-progress-bar {
            height: 100%;
            width: 100%;
            animation: toastProgress 4.5s linear forwards;
        }
        .toast.success .toast-progress-bar { background: #10b981; }
        .toast.error .toast-progress-bar { background: #ef4444; }
        .toast.warning .toast-progress-bar { background: #f59e0b; }
        .toast.info .toast-progress-bar { background: #3b82f6; }
        @keyframes toastProgress {
            from { width: 100%; }
            to { width: 0%; }
        }
        @keyframes toastSlideIn {
            from { transform: translateX(120%) scale(0.95); opacity: 0; }
            to { transform: translateX(0) scale(1); opacity: 1; }
        }
        .toast.fade-out {
            animation: toastSlideOut 0.3s cubic-bezier(0.16, 1, 0.3, 1) forwards;
        }
        @keyframes toastSlideOut {
            to { transform: translateX(120%) scale(0.9); opacity: 0; }
        }

        /* Responsive */
        @media (max-width: 1117px) {
            .sidebar { transform: translateX(-100%); box-shadow: 4px 0 20px rgba(0,0,0,0.15); }
            .sidebar.open { transform: translateX(0); }
            .workspace { margin-left: 0; width: 100%; padding: 1.5rem; }
            .sidebar-overlay { display: block; }
            .sidebar-toggle { display: flex !important; }
        }
        @media (min-width: 1118px) {
            .sidebar-overlay { display: none !important; }
            .sidebar { transform: none !important; }
        }
    </style>
    
    @stack('admin.styles')
</head>
<body>
    <div id="globalProgressBar" class="admin-tab-progress"></div>
    <div class="glowing-circle circle-1"></div>
    <div class="glowing-circle circle-2"></div>

    <div class="sidebar-overlay" id="sidebarOverlay" onclick="closeSidebar()"></div>

    <aside class="sidebar" id="sidebar">
        @include('admin.partials.sidebar')
    </aside>

    <main class="workspace" id="workspace">
        <header class="workspace-header">
            <div class="header-title">
                <button type="button" class="sidebar-toggle" id="sidebarToggle" onclick="toggleSidebar()" aria-label="Toggle sidebar">
                    <i class="fa-solid fa-bars"></i>
                </button>
                <div class="header-brand">
                    <img height="1129" width="2534" src="{{ asset('images/logo.webp') }}" alt="Netcoder Technology" class="header-brand-img" loading="lazy" decoding="async">
                    <div>
                        <h1>Netcoder Admin</h1>
                        <p>{{ $headerSubtitle ?? 'Blog CMS & AI Studio Control' }}</p>
                    </div>
                </div>
            </div>
            <div class="header-actions">
                @include('admin.partials.header-actions')
            </div>
        </header>

        <div class="toast-container" id="toastContainer"></div>

        @if(session('success'))
            <script>document.addEventListener('DOMContentLoaded', () => showToast('success', 'Success', '{{ session('success') }}')); </script>
        @endif
        @if(session('error'))
            <script>document.addEventListener('DOMContentLoaded', () => showToast('error', 'Error', '{{ session('error') }}')); </script>
        @endif

        @include('admin.components.rich-editor-studio')

        @yield('admin.content')
    </main>

    @include('admin.partials.modals')

    <script>
        // ====================================================================
        // --- Core Admin Functions ---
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

        function startPageLoading() {
            const bar = document.getElementById('globalProgressBar');
            if (!bar) return;
            bar.classList.add('loading');
            bar.style.width = '35%';
            setTimeout(() => { if (bar && bar.classList.contains('loading')) bar.style.width = '70%'; }, 100);
        }

        function stopPageLoading() {
            const bar = document.getElementById('globalProgressBar');
            if (!bar) return;
            bar.style.width = '100%';
            setTimeout(() => {
                bar.classList.remove('loading');
                bar.style.width = '0%';
            }, 250);
        }

        function switchTab(tabName, activeBtnId) {
            startPageLoading();
            const allTabs = ['cmsTab','analyticsTab','courseTab','trainingTab','dbTab','backupTab','securityTab','feedbackTab'];
            const allBtns = ['btnCmsTab','btnAnalyticsTab','btnCourseTab','btnTrainingTab','btnIndustrialTrainingTab','btnDbTab','btnBackupTab','btnSecurityTab','btnFeedbackTab'];

            allTabs.forEach(function(t) {
                const el = document.getElementById(t + 'Section');
                if (el) {
                    if (t === tabName) {
                        el.style.display = 'block';
                        el.style.animation = 'none';
                        void el.offsetHeight; // trigger reflow
                        el.style.animation = '';
                    } else {
                        el.style.display = 'none';
                    }
                }
            });

            const targetBtnId = activeBtnId || ('btn' + tabName);
            allBtns.forEach(function(b) {
                const el = document.getElementById(b);
                if (el) {
                    const isActive = b.toLowerCase() === targetBtnId.toLowerCase();
                    el.classList.toggle('active', isActive);
                }
            });

            try {
                sessionStorage.setItem('admin_active_tab', tabName);
                sessionStorage.setItem('admin_active_btn', targetBtnId);
            } catch (e) {}

            if (window.innerWidth < 1118 && typeof closeSidebar === 'function') {
                closeSidebar();
            }

            setTimeout(stopPageLoading, 200);
        }

        function openTrainingApplicationsTab() {
            switchTab('trainingTab', 'btnIndustrialTrainingTab');
            if (typeof switchTrainingSubTab === 'function') {
                switchTrainingSubTab('training');
            }
            try { sessionStorage.setItem('admin_training_subtab', 'training'); } catch (e) {}
        }

        function openScholarshipTab() {
            switchTab('trainingTab', 'btnTrainingTab');
            if (typeof switchTrainingSubTab === 'function') {
                switchTrainingSubTab('scholarship');
            }
            try { sessionStorage.setItem('admin_training_subtab', 'scholarship'); } catch (e) {}
        }

        document.addEventListener('DOMContentLoaded', function() {
            try {
                const savedTab = sessionStorage.getItem('admin_active_tab');
                const savedBtn = sessionStorage.getItem('admin_active_btn');
                const savedSub = sessionStorage.getItem('admin_training_subtab');
                if (savedTab && document.getElementById(savedTab + 'Section')) {
                    switchTab(savedTab, savedBtn);
                    if (savedTab === 'trainingTab' && savedSub && typeof switchTrainingSubTab === 'function') {
                        switchTrainingSubTab(savedSub);
                    }
                }
            } catch (e) {}
        });

        // Toast Notifications
        function showToast(type, title, message) {
            const container = document.getElementById('toastContainer') || createToastContainer();
            const toast = document.createElement('div');
            toast.className = `toast ${type || 'info'}`;
            
            let iconClass = 'fa-solid fa-circle-info';
            if (type === 'success') iconClass = 'fa-solid fa-circle-check';
            else if (type === 'error') iconClass = 'fa-solid fa-circle-exclamation';
            else if (type === 'warning') iconClass = 'fa-solid fa-triangle-exclamation';

            toast.innerHTML = `
                <div class="toast-icon-box">
                    <i class="${iconClass}"></i>
                </div>
                <div class="toast-content">
                    <div class="toast-title">${escapeHtml(title || (type === 'success' ? 'Success' : (type === 'error' ? 'Error' : 'Notice')))}</div>
                    <div class="toast-message">${escapeHtml(message || '')}</div>
                </div>
                <button type="button" class="toast-close" onclick="dismissToast(this.closest('.toast'))" aria-label="Close">
                    <i class="fa-solid fa-xmark"></i>
                </button>
                <div class="toast-progress">
                    <div class="toast-progress-bar"></div>
                </div>
            `;
            container.appendChild(toast);

            const timer = setTimeout(() => {
                dismissToast(toast);
            }, 4500);

            toast._timer = timer;
        }

        function dismissToast(toast) {
            if (!toast || toast.classList.contains('fade-out')) return;
            if (toast._timer) clearTimeout(toast._timer);
            toast.classList.add('fade-out');
            setTimeout(() => {
                toast.remove();
            }, 300);
        }

        function escapeHtml(text) {
            if (!text) return '';
            const div = document.createElement('div');
            div.textContent = text;
            return div.innerHTML;
        }

        function createToastContainer() {
            let container = document.getElementById('toastContainer');
            if (!container) {
                container = document.createElement('div');
                container.id = 'toastContainer';
                container.className = 'toast-container';
                document.body.appendChild(container);
            }
            return container;
        }

        // Loading State
        function setButtonLoading(btn, loading) {
            if (loading) {
                btn.classList.add('btn-loading');
                btn.disabled = true;
            } else {
                btn.classList.remove('btn-loading');
                btn.disabled = false;
            }
        }

        // Close sidebar when clicking menu link on mobile
        document.addEventListener('click', function(e) {
            if (e.target.closest('.menu-link')) {
                closeSidebar();
            }
        });

        // Close modals on Escape key
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                closeSidebar();
                document.querySelectorAll('.admin-modal-overlay').forEach(m => m.style.display = 'none');
                document.body.style.overflow = '';
            }
        });

        // Click overlay to close modal
        document.addEventListener('click', function(e) {
            if (e.target.classList.contains('admin-modal-overlay')) {
                e.target.style.display = 'none';
                document.body.style.overflow = '';
            }
        });

        // ====================================================================
        // --- CSRF Token Auto-Refresh ---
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
                    let tokenInput = form.querySelector('input[name="_token"]');
                    if (!tokenInput) {
                        tokenInput = document.createElement('input');
                        tokenInput.type = 'hidden';
                        tokenInput.name = '_token';
                        form.prepend(tokenInput);
                    }
                    form.addEventListener('submit', function() {
                        const freshToken = getFreshToken();
                        if (freshToken) tokenInput.value = freshToken;
                    });
                });
            }

            bindCsrfToForms();

            const observer = new MutationObserver(function(mutations) {
                mutations.forEach(function(mutation) {
                    mutation.addedNodes.forEach(function(node) {
                        if (node.nodeType === 1) {
                            if (node.matches && node.matches(FORMS_SELECTOR)) bindCsrfToForms();
                            node.querySelectorAll?.(FORMS_SELECTOR)?.forEach(f => bindCsrfToForms());
                        }
                    });
                });
            });
            observer.observe(document.body, { childList: true, subtree: true });

            setInterval(function() {
                const token = getFreshToken();
                if (token) document.querySelectorAll('input[name="_token"]').forEach(input => input.value = token);
            }, 5 * 60 * 1000);
        })();

        // ====================================================================
        // --- Modal Functions (Global) ---
        // ====================================================================

        // AI Modal
        function openAiModal() {
            document.getElementById('aiModal').style.display = 'flex';
            document.body.style.overflow = 'hidden';
        }
        function closeAiModal() {
            document.getElementById('aiModal').style.display = 'none';
            document.body.style.overflow = '';
        }

        // API Key Modal
        function openKeyModal() {
            document.getElementById('keyModal').style.display = 'flex';
            document.body.style.overflow = 'hidden';
        }
        function closeKeyModal() {
            document.getElementById('keyModal').style.display = 'none';
            document.body.style.overflow = '';
        }
        function toggleKeyVisibility() {
            const input = document.getElementById('apiKeyInput');
            const icon = document.getElementById('keyEyeIcon');
            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.replace('fa-eye', 'fa-eye-slash');
            } else {
                input.type = 'password';
                icon.classList.replace('fa-eye-slash', 'fa-eye');
            }
        }
        async function handleKeySubmit(event) {
            event.preventDefault();
            const form = event.target;
            const btn = document.getElementById('keySubmitBtn');
            const formData = new FormData(form);
            
            setButtonLoading(btn, true);
            
            try {
                const response = await fetch(form.action, {
                    method: 'POST',
                    body: formData,
                    headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content }
                });
                const data = await response.json();
                if (data.success) {
                    showToast('success', 'Key Saved', data.message);
                    closeKeyModal();
                    setTimeout(() => location.reload(), 1000);
                } else {
                    showToast('error', 'Error', data.message);
                }
            } catch (error) {
                showToast('error', 'Error', 'Failed to save key: ' + error.message);
            } finally {
                setButtonLoading(btn, false);
            }
            return false;
        }

        // AI Blog Generation
        async function handleAiSubmit(event) {
            event.preventDefault();
            const form = event.target;
            const btn = document.getElementById('aiSubmitBtn');
            const formData = new FormData(form);
            
            setButtonLoading(btn, true);
            
            try {
                const response = await fetch(form.action, {
                    method: 'POST',
                    body: formData,
                    headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content }
                });
                const data = await response.json();
                if (data.success && data.data) {
                    showToast('success', 'Blog Generated', 'AI blog generated successfully!');
                    populateBlogForm(data.data);
                    closeAiModal();
                } else {
                    showToast('error', 'Error', data.message || 'Failed to generate blog');
                }
            } catch (error) {
                showToast('error', 'Error', 'Failed to generate blog: ' + error.message);
            } finally {
                setButtonLoading(btn, false);
            }
            return false;
        }

        // Populate blog form with AI generated data
        function populateBlogForm(data) {
            const autoAccept = document.getElementById('aiAutoAccept')?.checked;
            
            // Always populate the form fields
            document.getElementById('blogTitle').value = data.title || '';
            document.getElementById('blogSlug').value = data.slug || '';
            document.getElementById('blogExcerpt').value = data.excerpt || '';
            document.getElementById('blogAuthor').value = data.author || 'Netcoder Admin';
            document.getElementById('blogCategory').value = data.category || '';
            document.getElementById('blogTags').value = data.tags || '';
            document.getElementById('blogReadingTime').value = data.reading_time || 4;
            document.getElementById('blogMetaTitle').value = data.meta_title || '';
            document.getElementById('blogMetaDesc').value = data.meta_description || '';
            document.getElementById('blogMetaKeywords').value = data.meta_keywords || '';
            const canonicalEl = document.getElementById('blogCanonicalUrl');
            if (canonicalEl) canonicalEl.value = data.canonical_url || '';
            const ogEl = document.getElementById('blogOgImage');
            if (ogEl) ogEl.value = data.og_image || '';
            document.getElementById('blogDatePosted').value = new Date().toISOString().split('T')[0];
            
            // Handle image
            if (data.featured_image) {
                document.getElementById('blogAiImage').value = data.featured_image;
                previewAiImage(document.getElementById('blogAiImage'));
            }
            
            // Handle content via Rich Editor
            const activeMainEditor = window.quill || (window.ncEditors && window.ncEditors.quillEditor);
            if (activeMainEditor && data.content) {
                activeMainEditor.clipboard.dangerouslyPasteHTML(data.content);
                document.getElementById('quillContent').value = activeMainEditor.root.innerHTML;
            }
            
            // Handle sections
            if (data.sections && Array.isArray(data.sections)) {
                document.getElementById('blogSectionsContainer').innerHTML = '';
                sectionCounter = 0;
                sectionQuills.length = 0;
                data.sections.forEach(section => {
                    addBlogSection({
                        title: section.section_title,
                        heading_type: section.section_heading_type || 'h2',
                        content: section.section_content,
                        video_url: section.section_video_url || '',
                        image: section.section_image || ''
                    });
                });
            }
            
            // Trigger preview refresh
            if (typeof syncLivePreview === 'function') {
                syncLivePreview();
            } else if (typeof updatePreviewContent === 'function') {
                updatePreviewContent();
            }
            
            // If auto-accept is checked, optionally submit the form
            if (autoAccept) {
                // Uncomment the next line if you want to auto-submit
                // document.getElementById('blogForm').dispatchEvent(new Event('submit'));
            }
            
            showToast('info', 'Form Populated', 'AI generated content has been loaded into the form. Review and publish!');
        }

        // Course Modal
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
                    headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content }
                });
                if (response.redirected) {
                    window.location.href = response.url;
                    return;
                }
                const text = await response.text();
                if (text.includes('success')) {
                    showToast('success', 'Course Added', 'Course added successfully!');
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

        // Create Backup Modal
        function openCreateBackupModal() {
            document.getElementById('createBackupModal').style.display = 'flex';
            document.body.style.overflow = 'hidden';
        }
        function closeCreateBackupModal() {
            document.getElementById('createBackupModal').style.display = 'none';
            document.body.style.overflow = '';
        }
        async function handleCreateBackupSubmit(event) {
            event.preventDefault();
            const form = event.target;
            const btn = document.getElementById('createBackupSubmitBtn');
            const formData = new FormData(form);
            
            setButtonLoading(btn, true);
            
            try {
                const response = await fetch(form.action, {
                    method: 'POST',
                    body: formData,
                    headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content }
                });
                if (response.redirected) {
                    window.location.href = response.url;
                    return;
                }
                const text = await response.text();
                if (text.includes('success')) {
                    showToast('success', 'Backup Created', 'Backup created successfully!');
                    closeCreateBackupModal();
                    setTimeout(() => location.reload(), 1000);
                } else {
                    showToast('error', 'Error', 'Failed to create backup');
                }
            } catch (error) {
                showToast('error', 'Error', 'Failed to create backup: ' + error.message);
            } finally {
                setButtonLoading(btn, false);
            }
            return false;
        }

        // Upload Backup Modal
        function openUploadBackupModal() {
            document.getElementById('uploadBackupModal').style.display = 'flex';
            document.body.style.overflow = 'hidden';
        }
        function closeUploadBackupModal() {
            document.getElementById('uploadBackupModal').style.display = 'none';
            document.body.style.overflow = '';
        }
        async function handleUploadBackupSubmit(event) {
            event.preventDefault();
            const form = event.target;
            const btn = document.getElementById('uploadBackupSubmitBtn');
            const formData = new FormData(form);
            
            setButtonLoading(btn, true);
            
            try {
                const response = await fetch(form.action, {
                    method: 'POST',
                    body: formData,
                    headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content }
                });
                if (response.redirected) {
                    window.location.href = response.url;
                    return;
                }
                const text = await response.text();
                if (text.includes('success')) {
                    showToast('success', 'Backup Restored', 'Backup uploaded and restored successfully!');
                    closeUploadBackupModal();
                    setTimeout(() => location.reload(), 1000);
                } else {
                    showToast('error', 'Error', 'Failed to restore backup');
                }
            } catch (error) {
                showToast('error', 'Error', 'Failed to restore backup: ' + error.message);
            } finally {
                setButtonLoading(btn, false);
            }
            return false;
        }

        // Backup Actions
        async function recoverAllBlogs(btnElement) {
            if (!confirm('Recover all original 6 blog articles from the master backup archive? This will safely restore all articles and sections into the SQL database.')) return;
            if (btnElement) setButtonLoading(btnElement, true);
            showToast('info', 'Recovering...', 'Restoring all blogs from master archive...');
            try {
                const response = await fetch('{{ admin_url("/blog/backup/recover-all") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]') ? document.querySelector('meta[name="csrf-token"]').content : ''
                    }
                });
                const data = await response.json().catch(() => null);
                if (data && data.success) {
                    showToast('success', 'Blogs Recovered', data.message || 'All blogs recovered successfully!');
                    setTimeout(() => location.reload(), 1200);
                } else {
                    showToast('error', 'Recovery Failed', (data && data.message) ? data.message : 'Could not recover blogs');
                }
            } catch (error) {
                showToast('error', 'Error', 'Failed to recover: ' + error.message);
            } finally {
                if (btnElement) setButtonLoading(btnElement, false);
            }
        }

        async function restoreBackup(filename, btnElement, totalBlogs) {
            let msg = 'Are you sure you want to restore this backup? This will replace current blog data.';
            if (totalBlogs === 0) {
                msg = '⚠️ ATTENTION: This backup snapshot contains 0 blogs! Restoring it will wipe the active articles. Are you sure? (If you want to recover your blogs, click "One-Click Recover All Blogs" instead.)';
            }
            if (!confirm(msg)) return;
            if (btnElement) setButtonLoading(btnElement, true);
            showToast('info', 'Restoring...', 'Please wait while we restore the backup');
            try {
                const response = await fetch('{{ admin_url("/blog/backup/restore") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]') ? document.querySelector('meta[name="csrf-token"]').content : ''
                    },
                    body: JSON.stringify({ filename: filename })
                });
                const data = await response.json().catch(() => null);
                if (data && data.success) {
                    showToast('success', 'Backup Restored', data.message || 'Backup restored successfully!');
                    setTimeout(() => location.reload(), 1200);
                } else {
                    showToast('error', 'Error', (data && data.message) ? data.message : 'Failed to restore backup');
                }
            } catch (error) {
                showToast('error', 'Error', 'Failed to restore backup: ' + error.message);
            } finally {
                if (btnElement) setButtonLoading(btnElement, false);
            }
        }
        
        function downloadBackup(filename) {
            window.location.href = '{{ admin_url("/blog/backup/download") }}?file=' + encodeURIComponent(filename);
        }
        
        async function deleteBackup(filename, btnElement) {
            if (!confirm('Are you sure you want to delete this backup?')) return;
            if (btnElement) setButtonLoading(btnElement, true);
            try {
                const response = await fetch('{{ admin_url("/blog/backup/delete") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]') ? document.querySelector('meta[name="csrf-token"]').content : ''
                    },
                    body: JSON.stringify({ filename: filename })
                });
                const data = await response.json().catch(() => null);
                if (data && data.success) {
                    showToast('success', 'Backup Deleted', data.message || 'Backup deleted successfully!');
                    setTimeout(() => location.reload(), 1000);
                } else {
                    showToast('error', 'Error', (data && data.message) ? data.message : 'Failed to delete backup');
                }
            } catch (error) {
                showToast('error', 'Error', 'Failed to delete backup: ' + error.message);
            } finally {
                if (btnElement) setButtonLoading(btnElement, false);
            }
        }

        // Feedback Detail Modal
        function openFeedbackDetail(feedbackId) {
            const feedbackData = window.feedbackJsonData?.[feedbackId];
            if (!feedbackData) {
                showToast('error', 'Error', 'Feedback data not found');
                return;
            }
            const fb = JSON.parse(feedbackData);
            const ratings = window.feedbackRatings?.[feedbackId] || {};
            const courses = window.feedbackCourses?.[feedbackId] || [];
            
            const content = document.getElementById('feedbackDetailContent');
            content.innerHTML = `
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                    <div>
                        <h4 style="font-weight: 700; margin-bottom: 12px; color: var(--text-main);">Student Information</h4>
                        <div style="background: #f8fafc; border: 1px solid var(--border-color); border-radius: 10px; padding: 16px;">
                            <div style="margin-bottom: 8px;"><strong>Name:</strong> ${fb.student_name}</div>
                            <div style="margin-bottom: 8px;"><strong>Contact:</strong> ${fb.contact_number}</div>
                            <div style="margin-bottom: 8px;"><strong>Email:</strong> ${fb.email || '—'}</div>
                            <div style="margin-bottom: 8px;"><strong>Course:</strong> ${fb.course}</div>
                            <div style="margin-bottom: 8px;"><strong>Semester:</strong> ${fb.semester}</div>
                            <div style="margin-bottom: 8px;"><strong>Heard About:</strong> ${fb.heard_about}</div>
                        </div>
                    </div>
                    <div>
                        <h4 style="font-weight: 700; margin-bottom: 12px; color: var(--text-main);">Assessment</h4>
                        <div style="background: #f8fafc; border: 1px solid var(--border-color); border-radius: 10px; padding: 16px;">
                            <div style="margin-bottom: 8px;"><strong>Overall:</strong> <span class="rating-badge ${ratings.class || 'rb-n'}"><i class="fa-solid ${ratings.icon || 'fa-circle-dot'}"></i> ${fb.overall_assessment}</span></div>
                            <div style="margin-bottom: 8px;"><strong>Seminar Length:</strong> ${fb.seminar_length}</div>
                            <div style="margin-bottom: 8px;"><strong>Would Recommend:</strong> ${fb.recommend}</div>
                            <div style="margin-bottom: 8px;"><strong>Team Experience:</strong> ${fb.team_experience}</div>
                            <div style="margin-bottom: 8px;"><strong>Session Interest:</strong> ${fb.session_interest}</div>
                            <div style="margin-bottom: 8px;"><strong>Interested Courses:</strong> ${courses.length ? courses.join(', ') : '—'}</div>
                        </div>
                    </div>
                </div>
                <div style="margin-top: 20px;">
                    <h4 style="font-weight: 700; margin-bottom: 12px; color: var(--text-main);">Suggestions</h4>
                    <div style="background: #f8fafc; border: 1px solid var(--border-color); border-radius: 10px; padding: 16px; white-space: pre-wrap;">${fb.suggestions || 'No suggestions provided'}</div>
                </div>
                <div style="margin-top: 20px; padding-top: 16px; border-top: 1px solid var(--border-color); color: var(--text-muted); font-size: 0.85rem;">
                    Submitted: ${fb.submitted_at}
                </div>
            `;
            document.getElementById('feedbackDetailModal').style.display = 'flex';
            document.body.style.overflow = 'hidden';
        }
        function closeFeedbackDetailModal() {
            document.getElementById('feedbackDetailModal').style.display = 'none';
            document.body.style.overflow = '';
        }

        // Security Modal
        function openSecurityModal() {
            document.getElementById('securityModal').style.display = 'flex';
            document.body.style.overflow = 'hidden';
        }
        function closeSecurityModal() {
            document.getElementById('securityModal').style.display = 'none';
            document.body.style.overflow = '';
        }
        async function handleSecuritySubmit(event) {
            event.preventDefault();
            const form = event.target;
            const btn = form.querySelector('button[type="submit"]') || document.getElementById('securitySubmitBtn');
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
                    return;
                }
                const data = await response.json().catch(() => null);
                if (response.ok && data && data.success) {
                    showToast('success', 'Settings Saved', data.message || 'Security settings updated successfully!');
                    closeSecurityModal();
                    setTimeout(() => location.reload(), 1000);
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

    @stack('admin.scripts')
</body>
</html>
