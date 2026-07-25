<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Netcoder Admin | CMS Control Center</title>
    <!-- Google Fonts Outfit & Inter -->
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- TinyMCE Rich Text Editor -->
    <script src="https://cdn.tiny.cloud/1/no-api-key/tinymce/6/tinymce.min.js" referrerpolicy="origin"></script>
    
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

        .menu-link:hover i {
            transform: translateX(3px);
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
        }

        /* --- Workspace Top Bar --- */
        .workspace-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 3rem;
        }

        .header-title h1 {
            font-family: 'Outfit', sans-serif;
            font-size: 2.2rem;
            font-weight: 700;
            letter-spacing: -0.5px;
            margin-bottom: 0.35rem;
        }

        .header-title p {
            color: var(--text-muted);
            font-size: 0.95rem;
        }

        .header-actions {
            display: flex;
            align-items: center;
            gap: 16px;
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
            box-shadow: 0 8px 20px rgba(239, 68, 68, 0.25);
            transform: translateY(-2px);
        }

        /* --- Dashboard Stats Panel --- */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
            gap: 1.8rem;
            margin-bottom: 3.5rem;
        }

        .stat-card {
            background: var(--card-bg);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid var(--border-color);
            border-radius: 20px;
            padding: 1.8rem;
            display: flex;
            align-items: center;
            gap: 20px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .stat-card:hover {
            transform: translateY(-5px);
            border-color: rgba(255, 255, 255, 0.15);
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.25);
        }

        .stat-icon {
            width: 56px;
            height: 56px;
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
        }

        .stat-orange {
            background: rgba(255, 102, 0, 0.1);
            color: var(--primary-color);
            border: 1px solid rgba(255, 102, 0, 0.15);
        }

        .stat-indigo {
            background: rgba(99, 102, 241, 0.1);
            color: var(--indigo);
            border: 1px solid rgba(99, 102, 241, 0.15);
        }

        .stat-teal {
            background: rgba(20, 184, 166, 0.1);
            color: var(--teal);
            border: 1px solid rgba(20, 184, 166, 0.15);
        }

        .stat-profile {
            background: rgba(168, 85, 247, 0.1);
            color: #a855f7;
            border: 1px solid rgba(168, 85, 247, 0.15);
        }

        .stat-details h3 {
            font-family: 'Outfit', sans-serif;
            font-size: 1.8rem;
            font-weight: 700;
            color: var(--text-main);
            line-height: 1.2;
            margin-bottom: 2px;
        }

        .stat-details p {
            font-size: 0.82rem;
            color: var(--text-muted);
            font-weight: 500;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        /* --- Unified Content Manager Workspace --- */
        .workspace-grid {
            display: grid;
            grid-template-columns: 1.4fr 1fr;
            gap: 2.5rem;
            align-items: start;
        }

        @media (max-width: 1200px) {
            .workspace-grid {
                grid-template-columns: 1fr;
            }
        }

        /* --- Panel Elements --- */
        .panel {
            background: var(--card-bg);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid var(--border-color);
            border-radius: 24px;
            padding: 2.2rem;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.15);
        }

        .panel-header {
            margin-bottom: 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .panel-header h2 {
            font-family: 'Outfit', sans-serif;
            font-size: 1.5rem;
            font-weight: 700;
            letter-spacing: -0.5px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .panel-header h2 i {
            color: var(--primary-color);
        }

        /* --- Custom Interactive Tabs --- */
        .tab-menu {
            display: flex;
            gap: 8px;
            background: rgba(15, 23, 42, 0.6);
            padding: 6px;
            border-radius: 14px;
            border: 1px solid var(--border-color);
            margin-bottom: 2.5rem;
        }

        .tab-btn {
            flex: 1;
            padding: 12px;
            border: none;
            background: transparent;
            color: var(--text-muted);
            font-size: 0.92rem;
            font-weight: 600;
            cursor: pointer;
            border-radius: 10px;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .tab-btn:hover {
            color: var(--text-main);
        }

        .tab-btn.active {
            background: var(--card-bg);
            color: var(--primary-color);
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
            border: 1px solid rgba(255,255,255,0.02);
        }

        /* --- Beautiful Custom Form --- */
        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1.5rem;
            margin-bottom: 1.5rem;
        }

        @media (max-width: 768px) {
            .form-row {
                grid-template-columns: 1fr;
            }
        }

        .form-group {
            margin-bottom: 1.5rem;
            position: relative;
        }

        .form-group label {
            display: block;
            margin-bottom: 0.6rem;
            color: var(--text-muted);
            font-size: 0.85rem;
            font-weight: 600;
            letter-spacing: 0.5px;
            text-transform: uppercase;
        }

        .form-control {
            width: 100%;
            padding: 14px 16px;
            background: rgba(15, 23, 42, 0.6);
            border: 1px solid var(--border-color);
            border-radius: 12px;
            color: var(--text-main);
            font-size: 0.96rem;
            outline: none;
            transition: all 0.3s ease;
            font-family: inherit;
        }

        .form-control:focus {
            border-color: var(--primary-color);
            background: rgba(15, 23, 42, 0.8);
            box-shadow: 0 0 0 3px var(--primary-glow);
        }

        textarea.form-control {
            resize: vertical;
        }

        /* --- Image Upload Preview Block --- */
        .image-upload-wrapper {
            border: 2px dashed rgba(255, 102, 0, 0.2);
            background: rgba(255, 102, 0, 0.02);
            padding: 20px;
            border-radius: 16px;
            text-align: center;
            position: relative;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-bottom: 1.8rem;
        }

        .image-upload-wrapper:hover {
            border-color: var(--primary-color);
            background: rgba(255, 102, 0, 0.04);
        }

        .upload-placeholder i {
            font-size: 2.2rem;
            color: var(--primary-color);
            margin-bottom: 10px;
            opacity: 0.8;
        }

        .upload-placeholder p {
            font-size: 0.88rem;
            color: var(--text-muted);
            margin-bottom: 6px;
        }

        .upload-placeholder span {
            font-size: 0.75rem;
            color: rgba(255, 255, 255, 0.3);
        }

        .image-preview-container {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 10px;
        }

        .image-preview-thumbnail {
            max-height: 140px;
            max-width: 100%;
            border-radius: 8px;
            border: 1px solid var(--border-color);
            box-shadow: 0 8px 20px rgba(0,0,0,0.2);
        }

        .btn-remove-preview {
            background: rgba(239, 68, 68, 0.15);
            border: 1px solid rgba(239, 68, 68, 0.2);
            color: #f87171;
            padding: 6px 12px;
            border-radius: 8px;
            font-size: 0.78rem;
            cursor: pointer;
            font-weight: 600;
            transition: all 0.2s ease;
        }

        .btn-remove-preview:hover {
            background: var(--error);
            color: white;
            border-color: var(--error);
        }

        .image-file-input {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            opacity: 0;
            cursor: pointer;
        }

        /* --- Sections Builder (Images & Text Blocks) --- */
        .section-header-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin: 2rem 0 1rem 0;
            padding-bottom: 10px;
            border-bottom: 1px solid var(--border-color);
        }

        .section-header-row h3 {
            font-family: 'Outfit', sans-serif;
            font-size: 1.15rem;
            font-weight: 700;
        }

        .section-card {
            background: rgba(15, 23, 42, 0.4);
            border: 1px solid var(--border-color);
            border-radius: 16px;
            padding: 1.5rem;
            margin-bottom: 1.5rem;
            position: relative;
            animation: slideIn 0.3s ease;
        }

        @keyframes slideIn {
            from { opacity: 0; transform: translateY(15px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .btn-remove-section {
            position: absolute;
            top: 15px;
            right: 15px;
            width: 32px;
            height: 32px;
            background: rgba(239, 68, 68, 0.1);
            border: 1px solid rgba(239, 68, 68, 0.15);
            color: #f87171;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            font-size: 0.85rem;
            transition: all 0.2s ease;
        }

        .btn-remove-section:hover {
            background: var(--error);
            color: white;
            border-color: var(--error);
            transform: scale(1.1);
        }

        .btn-add-section {
            width: 100%;
            background: rgba(255, 255, 255, 0.03);
            border: 1px dashed rgba(255, 85, 50, 0.3);
            color: var(--primary-color);
            padding: 14px;
            border-radius: 12px;
            cursor: pointer;
            font-weight: 600;
            font-size: 0.92rem;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            transition: all 0.3s ease;
            margin-bottom: 2rem;
        }

        .btn-add-section:hover {
            background: rgba(255, 85, 50, 0.04);
            border-color: var(--primary-color);
        }

        /* --- Form Actions --- */
        .form-actions {
            display: flex;
            gap: 12px;
            margin-top: 2rem;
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
            filter: brightness(1.1);
        }

        .btn-cancel {
            flex: 1;
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid var(--border-color);
            color: var(--text-muted);
            padding: 15px;
            border-radius: 12px;
            text-align: center;
            text-decoration: none;
            font-weight: 600;
            font-size: 0.98rem;
            transition: all 0.3s ease;
        }

        .btn-cancel:hover {
            background: rgba(255, 255, 255, 0.1);
            color: var(--text-main);
        }

        /* --- Alert Messages --- */
        .alert {
            padding: 12px 18px;
            border-radius: 14px;
            margin-bottom: 2rem;
            font-size: 0.92rem;
            display: flex;
            align-items: center;
            gap: 12px;
            animation: slideIn 0.3s ease;
        }

        .alert-success {
            background: rgba(16, 185, 129, 0.12);
            border: 1px solid rgba(16, 185, 129, 0.25);
            color: #a7f3d0;
        }

        .alert-error {
            background: rgba(239, 68, 68, 0.12);
            border: 1px solid rgba(239, 68, 68, 0.25);
            color: #fca5a5;
        }

        /* --- Blog List Panel --- */
        .search-wrapper {
            position: relative;
            margin-bottom: 2rem;
        }

        .search-wrapper i {
            position: absolute;
            left: 16px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--text-muted);
            font-size: 1.05rem;
        }

        .search-control {
            width: 100%;
            padding: 14px 16px 14px 48px;
            background: rgba(15, 23, 42, 0.5);
            border: 1px solid var(--border-color);
            border-radius: 14px;
            color: var(--text-main);
            outline: none;
            font-size: 0.92rem;
            transition: all 0.3s ease;
        }

        .search-control:focus {
            border-color: var(--primary-color);
            background: rgba(15, 23, 42, 0.7);
            box-shadow: 0 0 0 3px var(--primary-glow);
        }

        .blogs-list {
            display: flex;
            flex-direction: column;
            gap: 14px;
            max-height: 700px;
            overflow-y: auto;
            padding-right: 6px;
        }

        .blogs-list::-webkit-scrollbar {
            width: 6px;
        }

        .blogs-list::-webkit-scrollbar-thumb {
            background: var(--border-color);
            border-radius: 20px;
        }

        .blog-item {
            background: rgba(15, 23, 42, 0.3);
            border: 1px solid var(--border-color);
            border-radius: 16px;
            padding: 16px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            transition: all 0.3s ease;
        }

        .blog-item:hover {
            background: rgba(15, 23, 42, 0.5);
            border-color: rgba(255, 85, 50, 0.15);
            transform: translateX(3px);
        }

        .blog-meta-info h4 {
            font-size: 0.98rem;
            font-weight: 600;
            color: var(--text-main);
            margin-bottom: 4px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            max-width: 320px;
        }

        .blog-meta-info p {
            font-size: 0.8rem;
            color: var(--text-muted);
            display: flex;
            gap: 12px;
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

        .btn-edit {
            background: rgba(59, 130, 246, 0.1);
            border: 1px solid rgba(59, 130, 246, 0.15);
            color: #93c5fd;
        }

        .btn-edit:hover {
            background: #3b82f6;
            color: white;
            border-color: #3b82f6;
            box-shadow: 0 4px 12px rgba(59, 130, 246, 0.25);
        }

        .btn-delete {
            background: rgba(239, 68, 68, 0.1);
            border: 1px solid rgba(239, 68, 68, 0.15);
            color: #fca5a5;
        }

        .btn-delete:hover {
            background: var(--error);
            color: white;
            border-color: var(--error);
            box-shadow: 0 4px 12px rgba(239, 68, 68, 0.25);
        }

        /* --- Existing Sections Display --- */
        .existing-sections-list {
            margin: 1.5rem 0;
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .existing-section-item {
            background: rgba(15, 23, 42, 0.5);
            border: 1px solid var(--border-color);
            padding: 12px 16px;
            border-radius: 12px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .existing-section-item div {
            flex: 1;
            margin-right: 15px;
        }

        .existing-section-item strong {
            font-size: 0.88rem;
            color: var(--text-main);
            display: block;
            margin-bottom: 2px;
        }

        .existing-section-item small {
            font-size: 0.78rem;
            color: var(--text-muted);
        }

        .existing-section-item a {
            color: #f87171;
            text-decoration: none;
            font-size: 0.8rem;
            font-weight: 600;
            padding: 6px 12px;
            border-radius: 6px;
            background: rgba(239, 68, 68, 0.1);
            border: 1px solid rgba(239, 68, 68, 0.15);
            transition: all 0.2s ease;
        }

        .existing-section-item a:hover {
            background: var(--error);
            color: white;
            border-color: var(--error);
        }

        /* --- Light Mode Premium Overrides --- */
        .sidebar {
            background: #ffffff !important;
            border-right: 1px solid #e2e8f0 !important;
        }
        .form-control, .search-control, .form-select {
            background: #f8fafc !important;
            border: 1px solid #cbd5e1 !important;
            color: #0f172a !important;
        }
        .form-control:focus, .search-control:focus, .form-select:focus {
            background: #ffffff !important;
            border-color: #ff5532 !important;
        }
        .panel {
            background: #ffffff !important;
            border: 1px solid #e2e8f0 !important;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.04) !important;
        }
        .stat-card {
            background: #ffffff !important;
            border: 1px solid #e2e8f0 !important;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.04) !important;
        }
        .section-box {
            background: #f8fafc !important;
            border: 1px solid #e2e8f0 !important;
        }
        .blog-item {
            background: #f8fafc !important;
            border: 1px solid #e2e8f0 !important;
        }
        .blog-item:hover {
            background: #ffffff !important;
            border-color: #ff5532 !important;
            box-shadow: 0 8px 24px rgba(255, 85, 50, 0.06) !important;
        }
        .panel-header {
            border-bottom: 1px solid #e2e8f0 !important;
        }
        .btn-action {
            background: #f1f5f9 !important;
            color: #475569 !important;
            border: 1px solid #e2e8f0 !important;
        }
        .btn-action:hover {
            background: #ff5532 !important;
            color: #ffffff !important;
            border-color: #ff5532 !important;
        }
        .stat-icon {
            background: rgba(255, 85, 50, 0.08) !important;
            color: #ff5532 !important;
        }
        .glowing-circle {
            opacity: 0.06 !important;
        }
        .nav-logo span {
            color: #0f172a !important;
        }
        .nav-menu a {
            color: #475569 !important;
        }
        .nav-menu a.active, .nav-menu a:hover {
            background: rgba(255, 85, 50, 0.08) !important;
            color: #ff5532 !important;
        }
        .admin-profile {
            border-top: 1px solid #e2e8f0 !important;
        }
        .profile-info h5 {
            color: #0f172a !important;
        }
        .profile-info p {
            color: #64748b !important;
        }
        .logout-btn {
            color: #64748b !important;
        }
        .logout-btn:hover {
            color: #ef4444 !important;
            background: rgba(239, 68, 68, 0.08) !important;
        }
        .tinymce-container {
            border: 1px solid #cbd5e1 !important;
            border-radius: 12px;
            overflow: hidden;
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
                <img src="{{ asset('images/logo.png') }}" alt="Netcoder Technology" class="admin-brand-logo-img">
            </div>
        </div>

        <ul class="sidebar-menu">
            <li>
                <a href="{{ url('/admin/dashboard') }}" class="menu-link active">
                    <i class="fa-solid fa-cubes"></i>
                    <span>Control Dashboard</span>
                </a>
            </li>
            <li>
                <a href="{{ url('/blog') }}" class="menu-link" target="_blank">
                    <i class="fa-solid fa-square-rss"></i>
                    <span>View Frontend Blog</span>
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
                <h1>CMS Workspace</h1>
                <p>Add, edit, or remove technology blogs in real-time</p>
            </div>
            <div class="header-actions">
                <a href="{{ url('/blog') }}" class="btn-live-site" target="_blank">
                    <i class="fa-solid fa-arrow-up-right-from-square"></i>
                    <span>Preview Site</span>
                </a>
                <a href="{{ url('/admin/logout') }}" class="btn-logout">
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
                    <i class="fa-solid fa-folder-tree"></i>
                </div>
                <div class="stat-details">
                    <h3>{{ $totalSections }}</h3>
                    <p>Total Sections</p>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon stat-teal">
                    <i class="fa-solid fa-tags"></i>
                </div>
                <div class="stat-details">
                    <h3>{{ $totalTags }}</h3>
                    <p>Active Tags</p>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon stat-profile">
                    <i class="fa-solid fa-users"></i>
                </div>
                <div class="stat-details">
                    <h3>{{ $uniqueAuthors }}</h3>
                    <p>Team Writers</p>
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

        <!-- Content Grid Layout -->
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
                        <textarea name="excerpt" id="excerpt" rows="2" class="form-control" placeholder="Summarize the article briefly to attract readers in search listings..." required>{{ $edit_blog ? $edit_blog->excerpt : '' }}</textarea>
                    </div>

                    <div class="form-group">
                        <label for="content">Core Body Content *</label>
                        <textarea name="content" id="content" rows="6" class="form-control" placeholder="Write the main introduction or content block here...">{{ $edit_blog ? $edit_blog->main_content : '' }}</textarea>
                    </div>

                    <div class="form-group">
                        <label>Main Featured Cover Image</label>
                        <div class="image-upload-wrapper">
                            
                            <!-- If no image or edit has no image -->
                            <div class="upload-placeholder" id="uploadPlaceholder" style="{{ ($edit_blog && !empty($edit_blog->main_image)) ? 'display:none;' : '' }}">
                                <i class="fa-regular fa-image"></i>
                                <p>Click to select or Drag Cover Image</p>
                                <span>Support formats: PNG, JPG, JPEG, WEBP</span>
                            </div>

                            <!-- Image Preview Area -->
                            <div class="image-preview-container" id="imagePreviewContainer" style="{{ ($edit_blog && !empty($edit_blog->main_image)) ? 'display:flex;' : 'display:none;' }}">
                                <img src="{{ ($edit_blog && !empty($edit_blog->main_image)) ? asset($edit_blog->main_image) : '' }}" id="imagePreview" class="image-preview-thumbnail">
                                <button type="button" class="btn-remove-preview" onclick="removeImagePreview()">Change Cover Image</button>
                            </div>

                            <input type="file" name="image" id="imageInput" class="image-file-input" onchange="previewMainImage(event)">
                        </div>
                    </div>

                    <!-- Dynamic Sub-sections list (If editing) -->
                    @if ($edit_blog && $edit_blog->sections->isNotEmpty())
                        <div class="section-header-row">
                            <h3>Existing Sub-sections</h3>
                        </div>
                        <div class="existing-sections-list">
                            @foreach ($edit_blog->sections as $es)
                                <div class="existing-section-item">
                                    <div>
                                        <strong>{{ $es->section_title ?: 'Untitled Section' }}</strong>
                                        <small>{{ Str::limit(strip_tags($es->section_content), 80) }}</small>
                                    </div>
                                    <a href="{{ url('/admin/blog/section/delete/' . $es->id) }}" onclick="return confirm('Do you wish to delete this dynamic section permanent? This action is instant.')">Delete Section</a>
                                </div>
                            @endforeach
                        </div>
                    @endif

                    <!-- Dynamic Sections Builder -->
                    <div class="section-header-row">
                        <h3>Dynamic Section Elements</h3>
                        <span style="font-size:0.75rem; color:var(--text-muted);">Add text + image blocks sequentially</span>
                    </div>

                    <div id="dynamic-sections-container"></div>

                    <button type="button" class="btn-add-section" onclick="addNewSectionField()">
                        <i class="fa-solid fa-folder-plus"></i>
                        <span>Add Section (Text & Image)</span>
                    </button>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="category">Category</label>
                            <input type="text" name="category" id="category" class="form-control" value="{{ $edit_blog ? $edit_blog->category : 'Uncategorized' }}" placeholder="e.g., Technology">
                        </div>
                        <div class="form-group">
                            <label for="status">Publication Status</label>
                            <select name="status" id="status" class="form-control" style="appearance: none; padding-right: 30px;">
                                <option value="published" {{ ($edit_blog && $edit_blog->status == 'published') ? 'selected' : '' }}>Published</option>
                                <option value="draft" {{ ($edit_blog && $edit_blog->status == 'draft') ? 'selected' : '' }}>Draft</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="author">Author Profile Name</label>
                            <input type="text" name="author" id="author" class="form-control" value="{{ $edit_blog ? $edit_blog->author : 'Admin' }}">
                        </div>
                        <div class="form-group">
                            <label for="tags">Meta Tags (Comma separated)</label>
                            <input type="text" name="tags" id="tags" class="form-control" value="{{ $edit_blog ? $edit_blog->tags : '' }}" placeholder="e.g., Python, DevOps, Coding">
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

            <!-- Right Panel: Blog Listing & Instant Filters -->
            <div class="panel">
                <div class="panel-header">
                    <h2>
                        <i class="fa-solid fa-list-check"></i>
                        <span>Interactive Publications</span>
                    </h2>
                </div>

                <div class="search-wrapper">
                    <i class="fa-solid fa-magnifying-glass"></i>
                    <input type="text" id="blogSearchInput" class="search-control" placeholder="Type to search articles dynamically..." onkeyup="filterBlogsList()">
                </div>

                <div class="blogs-list" id="blogsList">
                    @if ($blogs->isNotEmpty())
                        @foreach ($blogs as $row)
                            <div class="blog-item" data-title="{{ strtolower($row->title) }}" data-author="{{ strtolower($row->author) }}">
                                <div style="display: flex; align-items: center; gap: 14px; flex: 1; min-width: 0;">
                                    @if (!empty($row->main_image) && file_exists(public_path($row->main_image)))
                                        <img src="{{ asset($row->main_image) }}" alt="thumbnail" style="width: 50px; height: 50px; border-radius: 10px; object-fit: cover; border: 1px solid var(--border-color); flex-shrink: 0;">
                                    @else
                                        <div style="width: 50px; height: 50px; border-radius: 10px; background: rgba(255, 85, 50, 0.08); display: flex; align-items: center; justify-content: center; border: 1px solid var(--border-color); flex-shrink: 0; color: var(--primary-color);">
                                            <i class="fa-regular fa-image" style="font-size: 1.2rem;"></i>
                                        </div>
                                    @endif
                                    <div class="blog-meta-info" style="min-width: 0; flex: 1;">
                                        <h4>{{ $row->title }}</h4>
                                        <p>
                                            <span><i class="fa-regular fa-user"></i> {{ $row->author }}</span>
                                            <span><i class="fa-regular fa-calendar"></i> {{ date('M d, Y', strtotime($row->date_posted)) }}</span>
                                        </p>
                                    </div>
                                </div>
                                <div class="blog-actions">
                                    <a href="{{ url('/blog/' . ($row->slug ?: $row->id)) }}" target="_blank" class="btn-action" title="View Article" style="background: rgba(255, 102, 0, 0.1); color: #ff6600;">
                                        <i class="fa-solid fa-arrow-up-right-from-square"></i>
                                    </a>
                                    <a href="{{ url('/admin/dashboard?edit_id=' . $row->id) }}" class="btn-action btn-edit" title="Edit Article">
                                        <i class="fa-solid fa-pen-to-square"></i>
                                    </a>
                                    <a href="{{ url('/admin/blog/delete/' . $row->id) }}" class="btn-action btn-delete" title="Delete Article" onclick="return confirm('Are you sure you want to permanently delete this blog post? It cannot be undone.');">
                                        <i class="fa-solid fa-trash-can"></i>
                                    </a>
                                </div>
                            </div>
                        @endforeach
                    @else
                        <div style="text-align:center; padding: 2rem; color: var(--text-muted);" id="noBlogsMsg">
                            <i class="fa-regular fa-newspaper" style="font-size:2.2rem; margin-bottom:10px; opacity:0.6;"></i>
                            <p>No blog publications exist in the database.</p>
                        </div>
                    @endif
                    
                    <div style="text-align:center; padding: 2rem; color: var(--text-muted); display:none;" id="searchNoMatchMsg">
                        <i class="fa-solid fa-magnifying-glass-minus" style="font-size:2.2rem; margin-bottom:10px; opacity:0.6;"></i>
                        <p>No articles match your search parameters.</p>
                    </div>
                </div>
            </div>

        </div>

    </div>

    <!-- Embedded Scripts for Instant Real-Time Interactions -->
    <script>
        // Initialize TinyMCE Rich Text Editor
        tinymce.init({
            selector: '#content',
            height: 400,
            menubar: false,
            plugins: [
                'advlist', 'autolink', 'lists', 'link', 'image', 'charmap', 'preview',
                'anchor', 'searchreplace', 'visualblocks', 'code', 'fullscreen',
                'insertdatetime', 'media', 'table', 'code', 'wordcount'
            ],
            toolbar: 'undo redo | blocks | ' +
                'bold italic backcolor | alignleft aligncenter ' +
                'alignright alignjustify | bullist numlist outdent indent | ' +
                'removeformat | link image | code',
            content_style: 'body { font-family:Inter,system-ui,sans-serif; font-size:16px; background-color:#ffffff; color:#0f172a; }',
            skin: 'oxide',
            content_css: 'default'
        });

        // Live Cover Image File Preview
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

        // Remove / Change Cover Image Preview
        function removeImagePreview() {
            const input = document.getElementById('imageInput');
            const previewContainer = document.getElementById('imagePreviewContainer');
            const placeholder = document.getElementById('uploadPlaceholder');
            
            // Reset input file element
            input.value = '';
            previewContainer.style.display = 'none';
            placeholder.style.display = 'block';
        }

        // Add Dynamic Sub-Section Input Fields sequentially
        let sectionCounter = 0;
        function addNewSectionField() {
            const container = document.getElementById('dynamic-sections-container');
            const sectionDiv = document.createElement('div');
            sectionDiv.className = 'section-card';
            sectionDiv.id = `section-card-${sectionCounter}`;
            
            sectionDiv.innerHTML = `
                <button type="button" class="btn-remove-section" onclick="removeSectionField(${sectionCounter})" title="Remove section block">
                    <i class="fa-solid fa-xmark"></i>
                </button>
                <div class="form-group">
                    <label>Sub-section Title</label>
                    <input type="text" name="section_title[]" class="form-control" placeholder="e.g., Understanding Big-O Complexity">
                </div>
                <div class="form-group">
                    <label>Sub-section Content</label>
                    <textarea name="section_content[]" rows="4" class="form-control" placeholder="Elaborate on this specific section here..."></textarea>
                </div>
                <div class="form-group">
                    <label>Sub-section Visual Image</label>
                    <input type="file" name="section_image[]" class="form-control" style="padding:10px;">
                </div>
            `;
            
            container.appendChild(sectionDiv);
            sectionCounter++;
        }

        // Remove Dynamic Sub-Section Card smoothly
        function removeSectionField(id) {
            const target = document.getElementById(`section-card-${id}`);
            if (target) {
                target.style.animation = 'slideIn 0.2s reverse forwards';
                setTimeout(() => {
                    target.remove();
                }, 200);
            }
        }

        // Instant Client-Side Blog Search Filter
        function filterBlogsList() {
            const searchQuery = document.getElementById('blogSearchInput').value.toLowerCase().trim();
            const blogItems = document.getElementsByClassName('blog-item');
            const searchNoMatchMsg = document.getElementById('searchNoMatchMsg');
            const coreEmptyMsg = document.getElementById('noBlogsMsg');
            
            let visibleCount = 0;
            
            for (let i = 0; i < blogItems.length; i++) {
                const title = blogItems[i].getAttribute('data-title');
                const author = blogItems[i].getAttribute('data-author');
                
                if (title.includes(searchQuery) || author.includes(searchQuery)) {
                    blogItems[i].style.display = 'flex';
                    visibleCount++;
                } else {
                    blogItems[i].style.display = 'none';
                }
            }

            // Display messages appropriately based on match count
            if (blogItems.length > 0) {
                if (visibleCount === 0) {
                    searchNoMatchMsg.style.display = 'block';
                } else {
                    searchNoMatchMsg.style.display = 'none';
                }
            }
        }
    </script>
</body>
</html>
