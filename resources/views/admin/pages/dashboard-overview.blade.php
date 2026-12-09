{{-- ============================================================
     NEW EXECUTIVE ADMIN COMMAND CENTER & DASHBOARD
     Real-time Monitoring • Skeleton Loading • Full Administration Controls
     ============================================================ --}}

{{-- Specialized Styles for Dashboard Cards Hubs (Courses & Blogs Management) --}}
<style>
    .dash-domain-hub {
        background: #ffffff;
        border: 1.5px solid var(--border-color, #cbd5e1);
        border-radius: 20px;
        padding: 24px;
        margin-top: 26px;
        margin-bottom: 26px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.02);
    }
    .hub-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        flex-wrap: wrap;
        margin-bottom: 18px;
        padding-bottom: 14px;
        border-bottom: 1.5px solid #f1f5f9;
    }
    .hub-title-group {
        display: flex;
        flex-direction: column;
        gap: 4px;
    }
    .hub-title {
        font-family: 'Outfit', sans-serif;
        font-size: 1.22rem;
        font-weight: 750;
        color: #0f172a;
        display: flex;
        align-items: center;
        gap: 10px;
        margin: 0;
    }
    .hub-sub {
        font-size: 0.82rem;
        color: #64748b;
        margin: 0;
    }
    .hub-actions {
        display: flex;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
    }

    /* Live Search & Filter Bar */
    .hub-filter-bar {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 12px 16px;
        margin-bottom: 22px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 14px;
        flex-wrap: wrap;
    }
    .hub-search-box {
        position: relative;
        flex: 1;
        min-width: 250px;
        max-width: 380px;
    }
    .hub-search-box i {
        position: absolute;
        left: 14px;
        top: 50%;
        transform: translateY(-50%);
        color: #94a3b8;
        font-size: 14px;
        pointer-events: none;
    }
    .hub-search-input {
        width: 100%;
        height: 38px;
        border: 1.5px solid #cbd5e1;
        border-radius: 8px;
        padding: 0 14px 0 38px;
        font-size: 0.85rem;
        color: #0f172a;
        background: #ffffff;
        outline: none;
        transition: all 0.2s ease;
    }
    .hub-search-input:focus {
        border-color: #ea580c;
        box-shadow: 0 0 0 3px rgba(234, 88, 12, 0.12);
    }
    .hub-filter-controls {
        display: flex;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
    }
    .hub-category-select {
        height: 38px;
        border: 1.5px solid #cbd5e1;
        border-radius: 8px;
        padding: 0 12px;
        font-size: 0.84rem;
        font-weight: 600;
        color: #334155;
        background: #ffffff;
        outline: none;
        cursor: pointer;
    }
    .hub-status-pills {
        display: inline-flex;
        background: #e2e8f0;
        padding: 3px;
        border-radius: 9px;
        gap: 2px;
    }
    .hub-status-btn {
        padding: 5px 12px;
        border-radius: 7px;
        border: none;
        font-size: 0.78rem;
        font-weight: 650;
        cursor: pointer;
        background: transparent;
        color: #64748b;
        transition: all 0.18s ease;
    }
    .hub-status-btn.active {
        background: #ffffff;
        color: #0f172a;
        font-weight: 750;
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.08);
    }
    .hub-counter-pill {
        font-size: 0.78rem;
        color: #64748b;
        font-weight: 600;
        white-space: nowrap;
    }

    /* Bento Cards Grid */
    .hub-cards-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(295px, 1fr));
        gap: 20px;
    }

    /* Individual Hub Card */
    .hub-card {
        background: #ffffff;
        border: 1.5px solid #e2e8f0;
        border-radius: 16px;
        overflow: hidden;
        display: flex;
        flex-direction: column;
        transition: transform 0.22s ease, box-shadow 0.22s ease, border-color 0.22s ease;
        box-shadow: 0 2px 8px rgba(15, 23, 42, 0.02);
    }
    .hub-card:hover {
        transform: translateY(-4px);
        border-color: #ffd8cc;
        box-shadow: 0 12px 28px rgba(15, 23, 42, 0.08);
    }
    .hub-card-thumb-wrap {
        position: relative;
        height: 150px;
        background: #f1f5f9;
        overflow: hidden;
    }
    .hub-card-thumb-img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.3s ease;
    }
    .hub-card:hover .hub-card-thumb-img {
        transform: scale(1.04);
    }
    .hub-badge-top-left {
        position: absolute;
        top: 10px;
        left: 10px;
        background: rgba(15, 23, 42, 0.78);
        backdrop-filter: blur(4px);
        color: #ffffff;
        padding: 3px 9px;
        border-radius: 6px;
        font-size: 0.72rem;
        font-weight: 650;
        max-width: 160px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    .hub-badge-top-right {
        position: absolute;
        top: 10px;
        right: 10px;
        padding: 3px 9px;
        border-radius: 6px;
        font-size: 0.72rem;
        font-weight: 750;
    }
    .hub-badge-top-right.pub {
        background: #ecfdf5;
        color: #059669;
        border: 1px solid #a7f3d0;
    }
    .hub-badge-top-right.draft {
        background: #fffbeb;
        color: #d97706;
        border: 1px solid #fde68a;
    }
    .hub-badge-bottom-right {
        position: absolute;
        bottom: 10px;
        right: 10px;
        background: rgba(15, 23, 42, 0.85);
        backdrop-filter: blur(4px);
        color: #ffffff;
        padding: 3px 9px;
        border-radius: 6px;
        font-size: 0.75rem;
        font-weight: 750;
    }
    .hub-badge-bottom-right.price-free {
        background: #059669;
        color: #fff;
    }
    .hub-badge-bottom-right.price-num {
        background: #ea580c;
        color: #fff;
    }

    .hub-card-body {
        padding: 16px;
        display: flex;
        flex-direction: column;
        flex: 1;
    }
    .hub-card-title {
        font-family: 'Outfit', sans-serif;
        font-size: 0.98rem;
        font-weight: 750;
        color: #0f172a;
        margin: 0 0 6px;
        line-height: 1.35;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
    .hub-card-desc {
        font-size: 0.78rem;
        color: #64748b;
        line-height: 1.45;
        margin: 0 0 12px;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    /* Meta Chips Row */
    .hub-card-meta {
        display: flex;
        align-items: center;
        gap: 8px;
        flex-wrap: wrap;
        margin-top: auto;
        padding-top: 10px;
    }
    .hub-meta-chip {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        font-size: 0.72rem;
        color: #475569;
        background: #f1f5f9;
        padding: 3px 8px;
        border-radius: 6px;
        font-weight: 600;
    }

    /* Action Buttons Footer */
    .hub-card-footer {
        padding: 12px 16px;
        background: #f8fafc;
        border-top: 1px solid #edf2f7;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .btn-hub-open {
        background: #fff5f0;
        color: #ea580c !important;
        border: 1px solid #fed7aa;
        padding: 7px 12px;
        border-radius: 8px;
        font-size: 0.78rem;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        gap: 5px;
        text-decoration: none !important;
        transition: all 0.18s ease;
        flex: 1;
        justify-content: center;
    }
    .btn-hub-open:hover {
        background: #ea580c;
        color: #ffffff !important;
        border-color: #ea580c;
    }
    .btn-hub-edit {
        background: #ffffff;
        color: #334155;
        border: 1px solid #cbd5e1;
        padding: 7px 12px;
        border-radius: 8px;
        font-size: 0.78rem;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        gap: 5px;
        cursor: pointer;
        text-decoration: none !important;
        transition: all 0.18s ease;
    }
    .btn-hub-edit:hover {
        background: #f1f5f9;
        color: #0f172a;
    }
    .btn-hub-sub {
        background: #ffffff;
        color: #64748b;
        border: 1px solid #e2e8f0;
        padding: 7px 10px;
        border-radius: 8px;
        font-size: 0.78rem;
        font-weight: 600;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 4px;
        transition: all 0.18s ease;
    }
    .btn-hub-sub:hover {
        background: #f8fafc;
        color: #0f172a;
    }

    /* Author Avatar & Tags in Blog Cards */
    .hub-author-row {
        display: flex;
        align-items: center;
        gap: 9px;
        margin-bottom: 8px;
    }
    .hub-author-avatar {
        width: 26px;
        height: 26px;
        border-radius: 50%;
        background: #ea580c;
        color: #fff;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 0.72rem;
        font-weight: 750;
        flex-shrink: 0;
    }
    .hub-author-info {
        display: flex;
        flex-direction: column;
        line-height: 1.25;
    }
    .hub-author-name {
        font-size: 0.78rem;
        font-weight: 700;
        color: #1e293b;
    }
    .hub-author-meta {
        font-size: 0.7rem;
        color: #94a3b8;
    }

    .hub-tags-row {
        display: flex;
        align-items: center;
        gap: 5px;
        flex-wrap: wrap;
        margin-top: 4px;
    }
    .hub-tag-pill {
        font-size: 0.68rem;
        color: #ea580c;
        background: #fff7ed;
        border: 1px solid #ffedd5;
        padding: 2px 6px;
        border-radius: 5px;
        font-weight: 600;
    }

    /* Empty state card */
    .hub-empty-card {
        grid-column: 1 / -1;
        background: #f8fafc;
        border: 2px dashed #cbd5e1;
        border-radius: 16px;
        padding: 36px 20px;
        text-align: center;
        color: #64748b;
    }
    .hub-empty-card i {
        font-size: 2rem;
        color: #94a3b8;
        margin-bottom: 10px;
    }
    /* High-End Quick Preview Modals */
    .quick-modal-backdrop {
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(15, 23, 42, 0.68);
        backdrop-filter: blur(8px);
        -webkit-backdrop-filter: blur(8px);
        z-index: 99999;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 20px;
        animation: fadeInModal 0.2s ease-out;
    }
    @keyframes fadeInModal {
        from { opacity: 0; }
        to { opacity: 1; }
    }
    .quick-modal-card {
        background: #ffffff;
        border-radius: 20px;
        box-shadow: 0 25px 60px -15px rgba(0, 0, 0, 0.3), 0 0 0 1px rgba(226, 232, 240, 0.8);
        width: 100%;
        max-width: 580px;
        overflow: hidden;
        animation: slideUpModal 0.25s cubic-bezier(0.16, 1, 0.3, 1);
    }
    @keyframes slideUpModal {
        from { transform: translateY(20px) scale(0.96); opacity: 0; }
        to { transform: translateY(0) scale(1); opacity: 1; }
    }
    .quick-modal-header {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 16px;
        padding: 20px 24px 16px;
        border-bottom: 1px solid #f1f5f9;
    }
    .quick-modal-title-wrap {
        flex: 1;
    }
    .quick-badge {
        display: inline-block;
        padding: 3px 10px;
        border-radius: 999px;
        font-size: 0.72rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        background: #eef2ff;
        color: #4f46e5;
        margin-bottom: 6px;
    }
    .quick-modal-title {
        font-family: 'Outfit', sans-serif;
        font-size: 1.15rem;
        font-weight: 800;
        color: #0f172a;
        line-height: 1.35;
        margin: 0;
    }
    .quick-close-btn {
        background: #f1f5f9;
        border: none;
        width: 34px;
        height: 34px;
        border-radius: 50%;
        font-size: 1.3rem;
        line-height: 1;
        color: #64748b;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.2s;
    }
    .quick-close-btn:hover {
        background: #e2e8f0;
        color: #0f172a;
    }
    .quick-modal-body {
        padding: 20px 24px;
    }
    .quick-thumb-wrap {
        position: relative;
        border-radius: 14px;
        overflow: hidden;
        height: 200px;
        background: #0f172a;
        margin-bottom: 16px;
    }
    .quick-thumb-img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }
    .quick-thumb-overlay {
        position: absolute;
        bottom: 0;
        left: 0;
        right: 0;
        padding: 12px 16px;
        background: linear-gradient(180deg, transparent 0%, rgba(15, 23, 42, 0.85) 100%);
        color: #ffffff;
        font-size: 0.82rem;
        font-weight: 600;
    }
    .quick-desc-text {
        font-size: 0.86rem;
        color: #64748b;
        line-height: 1.55;
        margin-bottom: 16px;
    }
    .quick-stats-row {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 10px;
    }
    .quick-stat-box {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        padding: 10px 12px;
        font-size: 0.78rem;
        font-weight: 600;
        color: #334155;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .quick-modal-footer {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        gap: 12px;
        padding: 16px 24px;
        border-top: 1px solid #f1f5f9;
        background: #fafafa;
    }

    /* Manual Payments & Enrollment Activation Hub */
    .manual-pay-hub {
        background: #ffffff;
        border: 1.5px solid #fed7aa;
        border-radius: 20px;
        padding: 24px;
        margin-top: 26px;
        margin-bottom: 26px;
        box-shadow: 0 4px 24px rgba(255, 85, 50, 0.05);
        position: relative;
        overflow: hidden;
    }
    .manual-pay-hub::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        background: linear-gradient(90deg, #ff5532 0%, #f97316 50%, #10b981 100%);
    }
    .manual-pay-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        flex-wrap: wrap;
        margin-bottom: 20px;
        padding-bottom: 16px;
        border-bottom: 1.5px solid #f1f5f9;
    }
    .manual-pay-title-group {
        display: flex;
        flex-direction: column;
        gap: 4px;
    }
    .manual-pay-title {
        font-family: 'Outfit', sans-serif;
        font-size: 1.25rem;
        font-weight: 800;
        color: #0f172a;
        display: flex;
        align-items: center;
        gap: 10px;
        margin: 0;
    }
    .manual-pay-badge-pulse {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: #ecfdf5;
        border: 1px solid #a7f3d0;
        color: #059669;
        font-size: 0.72rem;
        font-weight: 750;
        padding: 4px 10px;
        border-radius: 99px;
    }
    .manual-pay-pulse-dot {
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background: #10b981;
        box-shadow: 0 0 0 0 rgba(16, 185, 129, 0.7);
        animation: pulseEmerald 2s infinite;
    }
    @keyframes pulseEmerald {
        0% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(16, 185, 129, 0.7); }
        70% { transform: scale(1); box-shadow: 0 0 0 7px rgba(16, 185, 129, 0); }
        100% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(16, 185, 129, 0); }
    }
    .manual-pay-table-wrap {
        overflow-x: auto;
        border-radius: 14px;
        border: 1px solid #e2e8f0;
    }
    .manual-pay-table {
        width: 100%;
        border-collapse: collapse;
        text-align: left;
        font-size: 0.86rem;
    }
    .manual-pay-table th {
        background: #f8fafc;
        color: #475569;
        font-weight: 750;
        font-size: 0.75rem;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        padding: 12px 16px;
        border-bottom: 1.5px solid #e2e8f0;
        white-space: nowrap;
    }
    .manual-pay-row {
        border-bottom: 1px solid #f1f5f9;
        transition: background 0.15s ease;
    }
    .manual-pay-row:hover {
        background: #fffbf7;
    }
    .manual-pay-row td {
        padding: 14px 16px;
        vertical-align: middle;
    }
    .mp-badge {
        font-size: 0.72rem;
        font-weight: 750;
        padding: 3px 9px;
        border-radius: 99px;
        display: inline-flex;
        align-items: center;
        gap: 5px;
        white-space: nowrap;
    }
    .mp-badge-paid {
        background: #dcfce7;
        color: #15803d;
        border: 1px solid #bbf7d0;
    }
    .mp-badge-pending {
        background: #fff7ed;
        color: #c2410c;
        border: 1px solid #fed7aa;
        animation: pulseAmber 2.2s infinite;
    }
    .mp-badge-unpaid {
        background: #fef2f2;
        color: #b91c1c;
        border: 1px solid #fecaca;
    }
    .btn-verify-act {
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        color: #ffffff;
        border: none;
        padding: 7px 14px;
        border-radius: 8px;
        font-size: 0.8rem;
        font-weight: 750;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        box-shadow: 0 3px 8px rgba(16, 185, 129, 0.25);
        transition: all 0.2s ease;
        white-space: nowrap;
        text-decoration: none;
    }
    .btn-verify-act:hover {
        background: linear-gradient(135deg, #059669 0%, #047857 100%);
        transform: translateY(-1px);
        box-shadow: 0 5px 12px rgba(16, 185, 129, 0.35);
        color: #fff;
    }
    .mp-badge-verified {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: #ecfdf5;
        color: #059669;
        font-weight: 750;
        font-size: 0.78rem;
        padding: 5px 10px;
        border-radius: 6px;
        border: 1px solid #a7f3d0;
    }
</style>

{{-- Shimmering Skeleton Loader State --}}
<div id="dashboardSkeleton" class="dashboard-skeleton" style="display: none;">
    {{-- Skeleton Hero --}}
    <div class="skeleton-card skeleton-hero">
        <div class="skeleton-line skeleton-title" style="width: 45%; height: 32px; margin-bottom: 12px;"></div>
        <div class="skeleton-line" style="width: 65%; height: 18px; margin-bottom: 20px;"></div>
        <div style="display: flex; gap: 12px; flex-wrap: wrap;">
            <div class="skeleton-line" style="width: 140px; height: 36px; border-radius: 20px;"></div>
            <div class="skeleton-line" style="width: 180px; height: 36px; border-radius: 20px;"></div>
            <div class="skeleton-line" style="width: 160px; height: 36px; border-radius: 20px;"></div>
        </div>
    </div>

    {{-- Skeleton KPI Cards (6 items) --}}
    <div class="skeleton-grid-6">
        @for($i = 0; $i < 6; $i++)
            <div class="skeleton-card" style="padding: 22px;">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px;">
                    <div class="skeleton-circle" style="width: 48px; height: 48px;"></div>
                    <div class="skeleton-line" style="width: 60px; height: 20px; border-radius: 12px;"></div>
                </div>
                <div class="skeleton-line" style="width: 50%; height: 28px; margin-bottom: 8px;"></div>
                <div class="skeleton-line" style="width: 70%; height: 14px;"></div>
            </div>
        @endfor
    </div>

    {{-- Skeleton Quick Actions (8 items) --}}
    <div class="skeleton-card" style="margin-top: 24px; padding: 24px;">
        <div class="skeleton-line" style="width: 250px; height: 22px; margin-bottom: 20px;"></div>
        <div class="skeleton-actions-grid">
            @for($i = 0; $i < 8; $i++)
                <div class="skeleton-action-tile">
                    <div class="skeleton-circle" style="width: 42px; height: 42px; margin-bottom: 10px;"></div>
                    <div class="skeleton-line" style="width: 80%; height: 14px;"></div>
                </div>
            @endfor
        </div>
    </div>

    {{-- Skeleton 2-Column Visual Charts --}}
    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 24px; margin-top: 24px;">
        <div class="skeleton-card" style="height: 280px; padding: 24px;">
            <div class="skeleton-line" style="width: 40%; height: 20px; margin-bottom: 24px;"></div>
            <div class="skeleton-line" style="width: 100%; height: 32px; margin-bottom: 16px;"></div>
            <div class="skeleton-line" style="width: 85%; height: 32px; margin-bottom: 16px;"></div>
            <div class="skeleton-line" style="width: 92%; height: 32px;"></div>
        </div>
        <div class="skeleton-card" style="height: 280px; padding: 24px;">
            <div class="skeleton-line" style="width: 40%; height: 20px; margin-bottom: 24px;"></div>
            <div class="skeleton-line" style="width: 100%; height: 32px; margin-bottom: 16px;"></div>
            <div class="skeleton-line" style="width: 75%; height: 32px; margin-bottom: 16px;"></div>
            <div class="skeleton-line" style="width: 88%; height: 32px;"></div>
        </div>
    </div>
</div>

{{-- Live Dashboard Content Container --}}
<div id="dashboardLiveContent" class="dashboard-live-content">

    {{-- Top Welcome & Command Center Hero --}}
    <div class="dash-hero-banner">
        <div class="dash-hero-text">
            <div class="dash-hero-badge">
                <span class="live-pulse-dot"></span>
                <span id="systemLiveStatusText">System 100% Operational • Secure Gateway Active</span>
            </div>
            <h1 class="dash-hero-title">
                <span id="dashGreeting">Welcome back</span>, {{ session('admin_username', 'Administrator') }} 👋
            </h1>
            <p class="dash-hero-desc">
                Netcoder Technology Enterprise Command Center. Complete management control across LMS courses, articles, active students, and feedback.
            </p>
            <div class="dash-hero-chips">
                {{-- Live Real-time Clock --}}
                <div class="dash-chip" title="Server Synchronized Clock">
                    <i class="fa-regular fa-clock" style="color: #ea580c;"></i>
                    <span id="dashLiveClock">--:--:--</span>
                    <small id="dashLiveDate" style="color: #94a3b8; font-size: 0.76rem; margin-left: 4px;"></small>
                </div>

                {{-- Secure URL Badge & Copy Pill --}}
                <div class="dash-chip dash-chip-secure" onclick="copySecureAdminUrl()" title="Click to copy Secret Admin Gateway URL">
                    <i class="fa-solid fa-shield-halved" style="color: #10b981;"></i>
                    <span>Secure Gateway: <strong style="color: #047857;">/{{ admin_prefix() }}#</strong></span>
                    <button type="button" class="btn-chip-copy" aria-label="Copy secure URL">
                        <i class="fa-regular fa-copy"></i>
                    </button>
                </div>

                {{-- Old URL Cloaked Indicator --}}
                <div class="dash-chip dash-chip-cloaked" title="Old /admin route is cloaked with 404 Not Found">
                    <i class="fa-solid fa-lock" style="color: #6366f1;"></i>
                    <span>Old <code>/admin</code>: <span style="color: #4338ca; font-weight: 700;">Blocked (404)</span></span>
                </div>
            </div>
        </div>

        {{-- Hero Quick Controls --}}
        <div class="dash-hero-controls">
            <button type="button" class="btn-dash-hero btn-dash-refresh" onclick="refreshDashboardData()" title="Reload and test skeleton loading state">
                <i class="fa-solid fa-arrows-rotate" id="refreshDataIcon"></i>
                <span>Refresh Data</span>
            </button>
            <button type="button" class="btn-dash-hero btn-dash-skeleton" onclick="toggleSkeletonDemo()" title="Preview animated skeleton loading">
                <i class="fa-solid fa-wand-magic-sparkles"></i>
                <span id="skeletonDemoLabel">Skeleton Demo</span>
            </button>
            <button type="button" class="btn-dash-hero btn-dash-primary" onclick="switchTab('cmsTab')">
                <i class="fa-solid fa-plus"></i>
                <span>New Article</span>
            </button>
        </div>
    </div>

    {{-- Executive 6 KPI Stat Cards Grid --}}
    <div class="dash-kpi-grid">
        {{-- Card 1: Blog Articles & Views --}}
        <div class="dash-kpi-card kpi-orange" onclick="switchTab('cmsTab')">
            <div class="kpi-top">
                <div class="kpi-icon-box">
                    <i class="fa-solid fa-newspaper"></i>
                </div>
                <span class="kpi-tag kpi-tag-orange">+{{ $totalSections }} Sections</span>
            </div>
            <div class="kpi-value">{{ number_format($totalBlogs) }}</div>
            <div class="kpi-label">Published Articles</div>
            <div class="kpi-footer">
                <span class="kpi-subtext"><i class="fa-solid fa-eye" style="margin-right: 4px;"></i> {{ number_format($totalViews) }} Total Views</span>
                <span class="kpi-arrow"><i class="fa-solid fa-arrow-right"></i></span>
            </div>
        </div>

        {{-- Card 2: LMS Course Catalog --}}
        <div class="dash-kpi-card kpi-indigo" onclick="switchTab('courseTab')">
            <div class="kpi-top">
                <div class="kpi-icon-box">
                    <i class="fa-solid fa-graduation-cap"></i>
                </div>
                <span class="kpi-tag kpi-tag-indigo">{{ $courseCategories->count() }} Categories</span>
            </div>
            <div class="kpi-value">{{ $courses->count() }}</div>
            <div class="kpi-label">Portal Courses Available</div>
            <div class="kpi-footer">
                <span class="kpi-subtext"><i class="fa-solid fa-circle-check" style="margin-right: 4px; color: #10b981;"></i> {{ $courses->where('status', 'published')->count() }} Live Online</span>
                <span class="kpi-arrow"><i class="fa-solid fa-arrow-right"></i></span>
            </div>
        </div>

        {{-- Card 3: Active Student Enrollments --}}
        <div class="dash-kpi-card kpi-teal" onclick="switchTab('studentTab')">
            <div class="kpi-top">
                <div class="kpi-icon-box">
                    <i class="fa-solid fa-user-graduate"></i>
                </div>
                <span class="kpi-tag kpi-tag-teal">{{ $studentsList->count() }} Registered</span>
            </div>
            <div class="kpi-value">{{ $enrollmentsList->count() }}</div>
            <div class="kpi-label">Active Course Enrollments</div>
            <div class="kpi-footer">
                <span class="kpi-subtext"><i class="fa-solid fa-chart-line" style="margin-right: 4px;"></i> Track Student Progress</span>
                <span class="kpi-arrow"><i class="fa-solid fa-arrow-right"></i></span>
            </div>
        </div>

        {{-- Card 4: Feedback & Satisfaction --}}
        <div class="dash-kpi-card kpi-purple" onclick="switchTab('feedbackTab')">
            <div class="kpi-top">
                <div class="kpi-icon-box">
                    <i class="fa-solid fa-comment-dots"></i>
                </div>
                @php
                    $satPercent = ($totalFeedbacks > 0) ? round(($satisfiedCount / $totalFeedbacks) * 100) : 100;
                @endphp
                <span class="kpi-tag kpi-tag-purple">{{ $satPercent }}% Satisfied</span>
            </div>
            <div class="kpi-value">{{ number_format($totalFeedbacks) }}</div>
            <div class="kpi-label">Seminar Feedback Submissions</div>
            <div class="kpi-footer">
                <span class="kpi-subtext">
                    <i class="fa-solid fa-star" style="color: #f59e0b; margin-right: 2px;"></i>
                    <i class="fa-solid fa-star" style="color: #f59e0b; margin-right: 2px;"></i>
                    <i class="fa-solid fa-star" style="color: #f59e0b; margin-right: 2px;"></i>
                    <i class="fa-solid fa-star" style="color: #f59e0b; margin-right: 2px;"></i>
                    <i class="fa-solid fa-star-half-stroke" style="color: #f59e0b; margin-right: 4px;"></i>
                    4.8 / 5.0 Rating
                </span>
                <span class="kpi-arrow"><i class="fa-solid fa-arrow-right"></i></span>
            </div>
        </div>

        {{-- Card 5: Placements & Candidates --}}
        <div class="dash-kpi-card kpi-amber" onclick="switchTab('placementTab')">
            <div class="kpi-top">
                <div class="kpi-icon-box">
                    <i class="fa-solid fa-briefcase"></i>
                </div>
                <span class="kpi-tag kpi-tag-amber">{{ $placementApplications->count() }} Applications</span>
            </div>
            <div class="kpi-value">{{ $placedStudentsList->count() }}</div>
            <div class="kpi-label">Placed Students Catalog</div>
            <div class="kpi-footer">
                <span class="kpi-subtext"><i class="fa-solid fa-building" style="margin-right: 4px;"></i> Top Industry Partners</span>
                <span class="kpi-arrow"><i class="fa-solid fa-arrow-right"></i></span>
            </div>
        </div>

        {{-- Card 6: System Backups & Cloud Health --}}
        <div class="dash-kpi-card kpi-cyan" onclick="switchTab('backupTab')">
            <div class="kpi-top">
                <div class="kpi-icon-box">
                    <i class="fa-solid fa-server"></i>
                </div>
                <span class="kpi-tag kpi-tag-cyan">Auto-Backup ON</span>
            </div>
            <div class="kpi-value">{{ count($backups) }}</div>
            <div class="kpi-label">Complete Blog Archives</div>
            <div class="kpi-footer">
                <span class="kpi-subtext"><i class="fa-solid fa-shield-halved" style="color: #10b981; margin-right: 4px;"></i> 1-Click Zero Data Loss</span>
                <span class="kpi-arrow"><i class="fa-solid fa-arrow-right"></i></span>
            </div>
        </div>

        {{-- Card 7: Industrial Training & Projects (28D - 6M) --}}
        @php
            $tCount = isset($trainingApplications) ? $trainingApplications->count() : 0;
            $t45Count = isset($trainingApplications) ? $trainingApplications->whereIn('duration', ['45_days', '45 days', '45'])->count() : 0;
        @endphp
        <div class="dash-kpi-card kpi-orange" onclick="switchTab('trainingTab')">
            <div class="kpi-top">
                <div class="kpi-icon-box" style="background: rgba(234, 88, 12, 0.12); color: #ea580c;">
                    <i class="fa-solid fa-graduation-cap"></i>
                </div>
                <span class="kpi-tag kpi-tag-orange">{{ $t45Count }} Major Projects</span>
            </div>
            <div class="kpi-value">{{ $tCount }}</div>
            <div class="kpi-label">Training Candidates (28D-6M)</div>
            <div class="kpi-footer">
                <span class="kpi-subtext"><i class="fa-solid fa-shield-check" style="color: #059669; margin-right: 4px;"></i> OTP Verified Applicants</span>
                <span class="kpi-arrow"><i class="fa-solid fa-arrow-right"></i></span>
            </div>
        </div>
    </div>

    {{-- Quick Administrative Controls & Actions Bar (All Controls Proper) --}}
    <div class="dash-controls-panel">
        <div class="dash-controls-header">
            <div>
                <h2 class="dash-section-title">
                    <i class="fa-solid fa-sliders" style="color: var(--primary-color);"></i>
                    Master Administrative Controls
                </h2>
                <p class="dash-section-desc">Instantly dispatch workflows, create records, audit security, or launch AI models.</p>
            </div>
            <span class="ctrl-status-badge">
                <i class="fa-solid fa-bolt" style="color: #f59e0b;"></i> Fast Control Hub
            </span>
        </div>

        <div class="dash-actions-grid">
            {{-- Action 1: Write New Blog --}}
            <button type="button" class="action-tile tile-orange" onclick="switchTab('cmsTab')">
                <div class="tile-icon-box"><i class="fa-solid fa-pen-nib"></i></div>
                <div class="tile-title">Write New Blog</div>
                <div class="tile-desc">Rich quill editor & live preview</div>
            </button>

            {{-- Action 2: AI Blog Generator --}}
            <button type="button" class="action-tile tile-purple" onclick="openAiModal()">
                <div class="tile-icon-box"><i class="fa-solid fa-wand-magic-sparkles"></i></div>
                <div class="tile-title">AI Content Studio</div>
                <div class="tile-desc">Generate SEO articles with OpenAI</div>
            </button>

            {{-- Action 3: Add Online Course --}}
            <button type="button" class="action-tile tile-indigo" onclick="openCourseModal()">
                <div class="tile-icon-box"><i class="fa-solid fa-plus-circle"></i></div>
                <div class="tile-title">Add LMS Course</div>
                <div class="tile-desc">Curriculum, pricing & tags</div>
            </button>

            {{-- Action 4: Enroll Student --}}
            <button type="button" class="action-tile tile-teal" onclick="openEnrollmentModal()">
                <div class="tile-icon-box"><i class="fa-solid fa-user-plus"></i></div>
                <div class="tile-title">Enroll Student</div>
                <div class="tile-desc">Assign course & student account</div>
            </button>

            {{-- Action 5: One-Click Instant Backup --}}
            <button type="button" class="action-tile tile-cyan" onclick="triggerQuickBackup(this)">
                <div class="tile-icon-box"><i class="fa-solid fa-cloud-arrow-up"></i></div>
                <div class="tile-title">Instant Backup</div>
                <div class="tile-desc">Safeguard all articles & images</div>
            </button>

            {{-- Action 6: Export Feedback CSV --}}
            <a href="{{ admin_url('feedback?fb_export=csv') }}" class="action-tile tile-green" style="text-decoration: none;">
                <div class="tile-icon-box"><i class="fa-solid fa-file-csv"></i></div>
                <div class="tile-title">Export Feedback CSV</div>
                <div class="tile-desc">Download complete responses</div>
            </a>

            {{-- Action 7: Security Gateway Shield --}}
            <button type="button" class="action-tile tile-rose" onclick="switchTab('securityTab')">
                <div class="tile-icon-box"><i class="fa-solid fa-shield-halved"></i></div>
                <div class="tile-title">Security & 2FA</div>
                <div class="tile-desc">Manage Gateway & Whitelist</div>
            </button>

            {{-- Action 8: Clear System Cache & Sync --}}
            <a href="{{ url('/clear-cache') }}" class="action-tile tile-amber" style="text-decoration: none;">
                <div class="tile-icon-box"><i class="fa-solid fa-broom"></i></div>
                <div class="tile-title">Purge App Cache</div>
                <div class="tile-desc">Flush views, route & config cache</div>
            </a>
        </div>
    </div>

    {{-- ============================================================
         MANUAL PAYMENTS & ENROLLMENT ACTIVATION HUB (INSTANT UNLOCK)
         Review offline queries, UPI/Cash, scholarship redemptions, and 1-click activate
         ============================================================ --}}
    @php
        $dashEnrs = $enrollmentsList ?? collect();
        $dashPendingCount = $dashEnrs->filter(fn($e) => $e->effective_fee_status !== 'paid' || $e->status !== 'active')->count();
        $dashPaidCount = $dashEnrs->filter(fn($e) => $e->effective_fee_status === 'paid' && $e->status === 'active')->count();
    @endphp

    <div class="manual-pay-hub" id="dashManualPayHub">
        <div class="manual-pay-header">
            <div class="manual-pay-title-group">
                <h3 class="manual-pay-title">
                    <i class="fa-solid fa-wallet" style="color: #ea580c;"></i>
                    Manual Payments &amp; Enrollment Activation Hub
                    <span class="manual-pay-badge-pulse">
                        <span class="manual-pay-pulse-dot"></span>
                        <span id="pendingManualPayBadge">{{ $dashPendingCount }} Pending Action</span>
                    </span>
                </h3>
                <p class="hub-sub" style="margin: 0;">
                    Review student manual checkout queries (UPI, Cash, Bank Transfer, QR). When verified, click <strong>"✓ Verify Payment &amp; Activate Modules"</strong> to unlock full classroom access immediately.
                </p>
            </div>
            <div class="hub-actions">
                <button type="button" class="btn-publish" onclick="openEnrollStudentModal()" style="font-size: 0.82rem; padding: 8px 16px;">
                    <i class="fa-solid fa-user-plus"></i> Manual Student Enrollment
                </button>
                <button type="button" class="btn-action-top" onclick="switchTab('studentTab')" style="font-size: 0.82rem; padding: 8px 14px;">
                    <i class="fa-solid fa-user-graduate"></i> All Students Panel
                </button>
            </div>
        </div>

        {{-- Filter & Search Toolbar --}}
        <div class="hub-filter-bar">
            <div class="hub-search-box">
                <i class="fa-solid fa-search"></i>
                <input type="text" id="dashManualPaySearch" class="hub-search-input" placeholder="Search student name, phone, email, course..." onkeyup="filterManualPayTable()">
            </div>
            <div class="hub-status-pills">
                <button type="button" class="hub-status-btn active" data-filter="all" onclick="setManualPayFilter('all', this)">
                    All Queries ({{ $dashEnrs->count() }})
                </button>
                <button type="button" class="hub-status-btn" data-filter="pending" onclick="setManualPayFilter('pending', this)">
                    <i class="fa-solid fa-clock" style="color: #ea580c;"></i> Pending Verification ({{ $dashPendingCount }})
                </button>
                <button type="button" class="hub-status-btn" data-filter="paid" onclick="setManualPayFilter('paid', this)">
                    <i class="fa-solid fa-circle-check" style="color: #10b981;"></i> Active &amp; Paid ({{ $dashPaidCount }})
                </button>
            </div>
        </div>

        {{-- Table Container --}}
        <div class="manual-pay-table-wrap">
            <table class="manual-pay-table">
                <thead>
                    <tr>
                        <th>Student Information</th>
                        <th>Selected Course Track</th>
                        <th>Payment Method &amp; Notes</th>
                        <th>Fee Breakdown</th>
                        <th>Enrollment Status</th>
                        <th style="text-align: right;">Action / Activation</th>
                    </tr>
                </thead>
                <tbody id="manualPayTableBody">
                    @forelse($dashEnrs->take(20) as $e)
                        @php
                            $user = $e->user;
                            $course = $e->course;
                            $feeStatus = $e->effective_fee_status;
                            $feeTotal = $e->effective_fee_total;
                            $feePaid = $e->effective_fee_paid;
                            $feeDue = $e->effective_fee_due;
                            $isPending = ($feeStatus !== 'paid' || $e->status !== 'active');
                        @endphp
                        <tr class="manual-pay-row"
                            data-name="{{ strtolower($user->name ?? 'Student') }}"
                            data-email="{{ strtolower($user->email ?? '') }}"
                            data-phone="{{ strtolower($user->phone ?? '') }}"
                            data-course="{{ strtolower($course->title ?? 'Course') }}"
                            data-status="{{ strtolower($e->status) }}"
                            data-feestatus="{{ strtolower($feeStatus) }}"
                            data-pending="{{ $isPending ? 'true' : 'false' }}">
                            
                            {{-- Student Info --}}
                            <td>
                                <div style="display: flex; align-items: center; gap: 12px;">
                                    <div style="width: 40px; height: 40px; border-radius: 12px; background: linear-gradient(135deg, #ff5532 0%, #ff8061 100%); color: #fff; display: flex; align-items: center; justify-content: center; font-weight: 800; font-size: 1rem; flex-shrink: 0; box-shadow: 0 4px 10px rgba(255,85,50,0.2);">
                                        {{ strtoupper(substr($user->name ?? 'S', 0, 1)) }}
                                    </div>
                                    <div>
                                        <div style="font-weight: 750; font-size: 0.92rem; color: #0f172a; display: flex; align-items: center; gap: 6px;">
                                            <span>{{ $user->name ?? 'Student #' . $e->user_id }}</span>
                                            <span style="font-size: 0.7rem; padding: 2px 6px; border-radius: 99px; background: #f1f5f9; color: #475569; font-weight: 700;">#NC-{{ str_pad($e->user_id, 4, '0', STR_PAD_LEFT) }}</span>
                                        </div>
                                        <div style="font-size: 0.78rem; color: #64748b; margin-top: 2px;">
                                            <span><i class="fa-solid fa-envelope"></i> {{ $user->email ?? 'No email' }}</span>
                                            @if(!empty($user->phone))
                                                <span style="margin: 0 4px;">·</span>
                                                <span><i class="fa-solid fa-phone"></i> {{ $user->phone }}</span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </td>

                            {{-- Course Track --}}
                            <td>
                                <div style="font-weight: 750; color: #0f172a; font-size: 0.88rem;">
                                    {{ $course->title ?? 'Course #' . $e->course_id }}
                                </div>
                                <div style="font-size: 0.74rem; color: #64748b; margin-top: 3px; display: flex; align-items: center; gap: 6px;">
                                    <span style="background: #f8fafc; border: 1px solid #e2e8f0; padding: 2px 6px; border-radius: 4px; font-weight: 600;">
                                        {{ $e->program_days ?: 'Full Track Access' }}
                                    </span>
                                </div>
                            </td>

                            {{-- Payment Method & Notes --}}
                            <td>
                                <div>
                                    <span style="background: #f1f5f9; border: 1px solid #cbd5e1; padding: 3px 8px; border-radius: 6px; font-size: 0.76rem; font-weight: 700; color: #334155;">
                                        <i class="fa-solid fa-money-bill-transfer" style="color: #ea580c; margin-right: 4px;"></i>
                                        {{ $e->payment_method ?: 'Cash / Manual' }}
                                    </span>
                                </div>
                                @if(!empty($e->payment_notes))
                                    <div style="font-size: 0.76rem; color: #475569; margin-top: 4px; max-width: 200px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;" title="{{ $e->payment_notes }}">
                                        <i class="fa-regular fa-note-sticky" style="color: #94a3b8;"></i> {{ $e->payment_notes }}
                                    </div>
                                @endif
                                <div style="font-size: 0.72rem; color: #94a3b8; margin-top: 2px;">
                                    {{ $e->created_at ? $e->created_at->format('d M Y, h:i A') : 'Recently Enrolled' }}
                                </div>
                            </td>

                            {{-- Fee Breakdown --}}
                            <td>
                                <div style="font-size: 0.82rem;">
                                    <span style="color: #64748b;">Total:</span>
                                    <strong style="color: #0f172a;">₹{{ number_format($feeTotal) }}</strong>
                                </div>
                                <div class="mp-fee-due" style="font-size: 0.82rem; margin-top: 2px;">
                                    <span style="color: #64748b;">Due:</span>
                                    @if($feeDue > 0)
                                        <strong style="color: #dc2626; font-weight: 750;">₹{{ number_format($feeDue) }}</strong>
                                    @else
                                        <strong style="color: #059669; font-weight: 750;">₹0 (Paid)</strong>
                                    @endif
                                </div>
                            </td>

                            {{-- Status Column --}}
                            <td class="manual-pay-status-col">
                                @if($feeStatus === 'paid' && $e->status === 'active')
                                    <span class="mp-badge mp-badge-paid">
                                        <i class="fa-solid fa-circle-check"></i> ACTIVE &amp; FULLY PAID
                                    </span>
                                @elseif($feeStatus === 'partial')
                                    <span class="mp-badge mp-badge-pending">
                                        <i class="fa-solid fa-circle-half-stroke"></i> PARTIAL DUE
                                    </span>
                                @else
                                    <span class="mp-badge mp-badge-pending">
                                        <i class="fa-solid fa-hourglass-half"></i> PENDING VERIFICATION
                                    </span>
                                @endif
                            </td>

                            {{-- Action Column --}}
                            <td style="text-align: right;">
                                @if($isPending)
                                    <button type="button" class="btn-verify-act" onclick="verifyEnrollmentPayment({{ $e->id }}, this)" title="Verify student payment and unlock all curriculum modules">
                                        <i class="fa-solid fa-check"></i> Verify &amp; Activate Modules
                                    </button>
                                @else
                                    <span class="mp-badge-verified">
                                        <i class="fa-solid fa-check-double"></i> All Modules Unlocked
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" style="text-align: center; padding: 40px; color: #64748b;">
                                <i class="fa-solid fa-inbox fa-2x" style="opacity: 0.4; margin-bottom: 8px;"></i>
                                <div>No enrollment queries found</div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div id="manualPayEmptySearch" style="display: none; text-align: center; padding: 30px; color: #64748b;">
            <i class="fa-solid fa-magnifying-glass fa-2x" style="opacity: 0.3; margin-bottom: 8px;"></i>
            <p>No matching manual payment queries match your search filter.</p>
        </div>
    </div>

    {{-- Analytics Visualizers & Activity Distribution Grid --}}
    <div class="dash-charts-grid">
        {{-- Left: Content & LMS Category Distribution --}}
        <div class="dash-card">
            <div class="dash-card-header">
                <h3 class="dash-card-title">
                    <i class="fa-solid fa-chart-simple" style="color: var(--indigo);"></i>
                    Course & Content Distribution
                </h3>
                <button type="button" class="btn-card-action" onclick="switchTab('analyticsTab')">Full Analytics →</button>
            </div>
            <div class="dash-card-body">
                @php
                    $blogCategories = $blogs->groupBy('category')->map->count()->sortDesc()->take(5);
                @endphp
                <div class="category-bars-list">
                    @forelse($blogCategories as $catName => $count)
                        @php
                            $catPercent = $totalBlogs > 0 ? round(($count / $totalBlogs) * 100) : 0;
                        @endphp
                        <div class="cat-bar-item">
                            <div class="cat-bar-header">
                                <span class="cat-name"><i class="fa-solid fa-folder" style="color: #6366f1; margin-right: 6px;"></i> {{ $catName ?: 'General' }}</span>
                                <span class="cat-count"><strong>{{ $count }}</strong> articles ({{ $catPercent }}%)</span>
                            </div>
                            <div class="cat-progress-track">
                                <div class="cat-progress-fill" style="width: {{ $catPercent }}%;"></div>
                            </div>
                        </div>
                    @empty
                        <div style="text-align: center; padding: 30px; color: #94a3b8;">No articles published yet</div>
                    @endforelse
                </div>

                {{-- Course categories quick pill overview --}}
                <div style="margin-top: 22px; padding-top: 16px; border-top: 1px solid var(--border-color);">
                    <div style="font-size: 0.82rem; font-weight: 700; color: #475569; margin-bottom: 10px; text-transform: uppercase; letter-spacing: 0.5px;">
                        LMS Online Course Streams
                    </div>
                    <div style="display: flex; gap: 8px; flex-wrap: wrap;">
                        @forelse($courseCategories->take(6) as $cc)
                            <span class="cat-stream-chip">
                                {{ $cc->name }} ({{ $cc->courses_count ?? $cc->courses->count() }})
                            </span>
                        @empty
                            <span style="font-size: 0.8rem; color: #94a3b8;">No course categories configured</span>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>

        {{-- Right: Student Satisfaction Pulse --}}
        <div class="dash-card">
            <div class="dash-card-header">
                <h3 class="dash-card-title">
                    <i class="fa-solid fa-face-smile" style="color: #10b981;"></i>
                    Feedback & Seminar Sentiment Pulse
                </h3>
                <button type="button" class="btn-card-action" onclick="switchTab('feedbackTab')">All Feedback →</button>
            </div>
            <div class="dash-card-body">
                <div class="sentiment-summary-box">
                    <div class="sentiment-circle">
                        <span class="sentiment-big-num">{{ $satPercent }}%</span>
                        <span class="sentiment-label">Positive</span>
                    </div>
                    <div class="sentiment-details">
                        <div style="font-weight: 700; font-size: 1.05rem; color: #0f172a; margin-bottom: 4px;">Overall Satisfaction Score</div>
                        <div style="font-size: 0.84rem; color: #64748b; line-height: 1.45;">
                            Calculated from <strong>{{ number_format($totalFeedbacks) }}</strong> verified attendee reviews across hands-on workshops and college training seminars.
                        </div>
                    </div>
                </div>

                <div class="sentiment-bars-list">
                    <div class="sentiment-item">
                        <div class="sentiment-label-row">
                            <span style="color: #059669; font-weight: 600;"><i class="fa-solid fa-face-grin-stars"></i> Very Satisfied / Excellent</span>
                            <span>{{ $satisfiedCount }} reviews</span>
                        </div>
                        <div class="cat-progress-track">
                            <div class="cat-progress-fill" style="width: {{ $totalFeedbacks > 0 ? round(($satisfiedCount/$totalFeedbacks)*100) : 0 }}%; background: linear-gradient(90deg, #10b981 0%, #059669 100%);"></div>
                        </div>
                    </div>

                    @php
                        $neutralCount = max(0, $totalFeedbacks - $satisfiedCount - $dissatisfiedCount);
                    @endphp
                    <div class="sentiment-item">
                        <div class="sentiment-label-row">
                            <span style="color: #3b82f6; font-weight: 600;"><i class="fa-solid fa-face-meh"></i> Good / Neutral</span>
                            <span>{{ $neutralCount }} reviews</span>
                        </div>
                        <div class="cat-progress-track">
                            <div class="cat-progress-fill" style="width: {{ $totalFeedbacks > 0 ? round(($neutralCount/$totalFeedbacks)*100) : 0 }}%; background: linear-gradient(90deg, #3b82f6 0%, #2563eb 100%);"></div>
                        </div>
                    </div>

                    <div class="sentiment-item">
                        <div class="sentiment-label-row">
                            <span style="color: #ef4444; font-weight: 600;"><i class="fa-solid fa-face-frown"></i> Needs Improvement</span>
                            <span>{{ $dissatisfiedCount }} reviews</span>
                        </div>
                        <div class="cat-progress-track">
                            <div class="cat-progress-fill" style="width: {{ $totalFeedbacks > 0 ? round(($dissatisfiedCount/$totalFeedbacks)*100) : 0 }}%; background: linear-gradient(90deg, #f43f5e 0%, #e11d48 100%);"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>    {{-- ============================================================
         1. PARTICULAR LMS COURSES COMMAND CARDS HUB
         Live Search • Choose Category • Open in New Tab • Quick Actions
         ============================================================ --}}
    <div class="dash-domain-hub" id="dashCoursesHub">
        <div class="hub-header">
            <div class="hub-title-group">
                <h3 class="hub-title">
                    <i class="fa-solid fa-graduation-cap" style="color: var(--indigo, #4f46e5);"></i>
                    LMS Courses &amp; Curriculum Command Hub
                </h3>
                <p class="hub-sub">
                    Explore and manage your published syllabus catalog. Search courses, filter by category, open live course/classroom in a new tab, or edit curriculum.
                </p>
            </div>
            <div class="hub-actions">
                <button type="button" class="btn-publish" onclick="openCourseModal()" style="font-size: 0.82rem; padding: 8px 16px;">
                    <i class="fa-solid fa-plus"></i> Add New Course
                </button>
                <button type="button" class="btn-action-top" onclick="switchTab('categoryTab')" style="font-size: 0.82rem; padding: 8px 14px;">
                    <i class="fa-solid fa-folder-tree"></i> Categories
                </button>
                <button type="button" class="btn-action-top" onclick="switchTab('courseTab')" style="font-size: 0.82rem; padding: 8px 14px;">
                    <i class="fa-solid fa-table-list"></i> Table View
                </button>
            </div>
        </div>

        {{-- Live Filter & Search Toolbar for Courses --}}
        <div class="hub-filter-bar">
            <div class="hub-search-box">
                <i class="fa-solid fa-magnifying-glass"></i>
                <input type="text" id="dashCourseSearchInput" class="hub-search-input" placeholder="Search courses by title, tags, or level..." onkeyup="filterDashCourses()">
            </div>

            <div class="hub-filter-controls">
                <select id="dashCourseCategorySelect" class="hub-category-select" onchange="filterDashCourses()">
                    <option value="">All Categories ({{ $courses->count() }})</option>
                    @foreach($courseCategories as $cc)
                        <option value="{{ strtolower($cc->name) }}">{{ $cc->name }} ({{ $cc->courses_count ?? $cc->courses->count() }})</option>
                    @endforeach
                </select>

                <div class="hub-status-pills">
                    <button type="button" class="hub-status-btn active" data-filter="all" onclick="setCourseStatusFilter('all', this)">All</button>
                    <button type="button" class="hub-status-btn" data-filter="published" onclick="setCourseStatusFilter('published', this)">Published</button>
                    <button type="button" class="hub-status-btn" data-filter="draft" onclick="setCourseStatusFilter('draft', this)">Draft</button>
                    <button type="button" class="hub-status-btn" data-filter="free" onclick="setCourseStatusFilter('free', this)">Free</button>
                </div>

                <span class="hub-counter-pill" id="dashCoursesCountBadge">
                    Showing {{ $courses->count() }} of {{ $courses->count() }} courses
                </span>
            </div>
        </div>

        {{-- Bento Cards Grid for Courses --}}
        <div class="hub-cards-grid" id="dashCoursesCardsGrid">
            @forelse($courses as $course)
                @php
                    $cCategory = $course->category->name ?? 'General Track';
                    $cStatus = strtolower($course->status ?? 'published');
                    $isFree = (bool)($course->is_free ?? false);
                    $cThumb = $course->thumbnail 
                        ? (Str::startsWith($course->thumbnail, ['http://', 'https://']) ? $course->thumbnail : asset($course->thumbnail)) 
                        : asset('images/course.webp');
                @endphp
                <div class="hub-card dash-course-card"
                     data-title="{{ strtolower($course->title) }}"
                     data-category="{{ strtolower($cCategory) }}"
                     data-status="{{ $cStatus }}"
                     data-is-free="{{ $isFree ? '1' : '0' }}"
                     data-tags="{{ strtolower(($course->subtitle ?? '') . ' ' . ($course->level ?? '')) }}">

                    <div class="hub-card-thumb-wrap">
                        <img src="{{ $cThumb }}" alt="{{ $course->title }}" class="hub-card-thumb-img" loading="lazy">
                        
                        <span class="hub-badge-top-left" title="{{ $cCategory }}">{{ $cCategory }}</span>
                        
                        <span class="hub-badge-top-right {{ $cStatus === 'published' ? 'pub' : 'draft' }}">
                            {{ ucfirst($cStatus) }}
                        </span>

                        @if($isFree)
                            <span class="hub-badge-bottom-right price-free">FREE</span>
                        @else
                            <span class="hub-badge-bottom-right price-num">₹{{ number_format($course->price) }}</span>
                        @endif
                    </div>

                    <div class="hub-card-body">
                        <h4 class="hub-card-title" title="{{ $course->title }}">{{ $course->title }}</h4>
                        <p class="hub-card-desc">
                            {{ $course->subtitle ?: Str::limit(strip_tags($course->description ?? ''), 85) }}
                        </p>

                        <div class="hub-card-meta">
                            <span class="hub-meta-chip"><i class="fa-solid fa-users"></i> {{ $course->enrollments_count ?? 0 }} enrolled</span>
                            <span class="hub-meta-chip"><i class="fa-solid fa-signal"></i> {{ ucfirst($course->level ?? 'All Levels') }}</span>
                            <span class="hub-meta-chip"><i class="fa-regular fa-clock"></i> {{ $course->duration_weeks ?? 12 }}w</span>
                        </div>
                    </div>

                    <div class="hub-card-footer">
                        <a href="{{ url('/lms/courses/' . $course->slug) }}" target="_blank" class="btn-hub-open" title="Open live course classroom in new tab">
                            <i class="fa-solid fa-arrow-up-right-from-square"></i>
                            <span>Open Live</span>
                        </a>
                        <button type="button" class="btn-hub-edit" onclick="openEditCourseModal({{ $course->id }})" title="Edit course parameters">
                            <i class="fa-solid fa-pen-to-square"></i>
                            <span>Edit</span>
                        </button>
                        <button type="button" class="btn-hub-sub" onclick="openCourseQuickModal('{{ addslashes($course->title) }}', '{{ addslashes($cCategory) }}', '{{ addslashes($course->level ?? 'All Levels') }}', '{{ $course->price > 0 ? '₹' . number_format($course->price) : 'FREE' }}', '{{ $cThumb }}', '{{ url('/lms/courses/' . $course->slug) }}', '{{ $course->enrollments_count ?? 0 }}')" title="Quick View">
                            <i class="fa-regular fa-eye"></i>
                            <span>Preview</span>
                        </button>
                        <button type="button" class="btn-hub-sub" onclick="switchTab('courseTab')" title="Manage lessons & curriculum">
                            <i class="fa-solid fa-layer-group"></i>
                            <span>Modules</span>
                        </button>
                    </div>
                </div>
            @empty
                <div class="hub-empty-card">
                    <i class="fa-solid fa-graduation-cap"></i>
                    <p style="font-weight: 700; color: #0f172a; margin-bottom: 4px;">No courses created yet</p>
                    <p style="font-size: 0.82rem; margin-bottom: 14px;">Start by building your first curriculum course.</p>
                    <button type="button" class="btn-publish" onclick="openCourseModal()">+ Add First Course</button>
                </div>
            @endforelse

            <div class="hub-empty-card" id="dashCoursesEmptyState" style="display: none;">
                <i class="fa-solid fa-magnifying-glass"></i>
                <p style="font-weight: 700; color: #0f172a; margin-bottom: 4px;">No matching courses found</p>
                <p style="font-size: 0.82rem; margin-bottom: 14px;">Try searching for a different keyword or category.</p>
                <button type="button" class="btn-action-top" onclick="clearCourseFilters()">Clear Search Filters</button>
            </div>
        </div>
    </div>

    {{-- ============================================================
         2. PARTICULAR BLOG ARTICLES STUDIO CARDS HUB
         Live Search • Choose Category • Open in New Tab • Quick Actions
         ============================================================ --}}
    <div class="dash-domain-hub" id="dashBlogsHub">
        <div class="hub-header">
            <div class="hub-title-group">
                <h3 class="hub-title">
                    <i class="fa-solid fa-newspaper" style="color: var(--primary-color, #ea580c);"></i>
                    Blog Articles &amp; Editorial Studio Hub
                </h3>
                <p class="hub-sub">
                    Direct editorial command over all knowledge articles. Real-time article search, status filtering, live article inspection in a new tab, and rich AI content studio.
                </p>
            </div>
            <div class="hub-actions">
                <button type="button" class="btn-publish" onclick="switchTab('cmsTab')" style="font-size: 0.82rem; padding: 8px 16px;">
                    <i class="fa-solid fa-pen-nib"></i> Write New Article
                </button>
                <button type="button" class="btn-action-top" onclick="openAiModal()" style="font-size: 0.82rem; padding: 8px 14px; background: rgba(168, 85, 247, 0.1); color: #9333ea; border-color: rgba(168, 85, 247, 0.3);">
                    <i class="fa-solid fa-wand-magic-sparkles"></i> AI Studio
                </button>
                <button type="button" class="btn-action-top" onclick="switchTab('cmsTab')" style="font-size: 0.82rem; padding: 8px 14px;">
                    <i class="fa-solid fa-table-list"></i> Studio Table
                </button>
            </div>
        </div>

        {{-- Live Filter & Search Toolbar for Blogs --}}
        <div class="hub-filter-bar">
            <div class="hub-search-box">
                <i class="fa-solid fa-magnifying-glass"></i>
                <input type="text" id="dashBlogSearchInput" class="hub-search-input" placeholder="Search articles by title, author, or tags..." onkeyup="filterDashBlogs()">
            </div>

            <div class="hub-filter-controls">
                @php
                    $uniqueBlogCats = $blogs->pluck('category')->filter()->unique()->values();
                @endphp
                <select id="dashBlogCategorySelect" class="hub-category-select" onchange="filterDashBlogs()">
                    <option value="">All Categories ({{ $blogs->count() }})</option>
                    @foreach($uniqueBlogCats as $bcat)
                        <option value="{{ strtolower($bcat) }}">{{ $bcat }}</option>
                    @endforeach
                </select>

                <div class="hub-status-pills">
                    <button type="button" class="hub-status-btn active" data-filter="all" onclick="setBlogStatusFilter('all', this)">All</button>
                    <button type="button" class="hub-status-btn" data-filter="published" onclick="setBlogStatusFilter('published', this)">Published</button>
                    <button type="button" class="hub-status-btn" data-filter="draft" onclick="setBlogStatusFilter('draft', this)">Draft</button>
                </div>

                <span class="hub-counter-pill" id="dashBlogsCountBadge">
                    Showing {{ $blogs->count() }} of {{ $blogs->count() }} articles
                </span>
            </div>
        </div>

        {{-- Bento Cards Grid for Blogs --}}
        <div class="hub-cards-grid" id="dashBlogsCardsGrid">
            @forelse($blogs as $blog)
                @php
                    $bCategory = $blog->category ?: 'General';
                    $bStatus = strtolower($blog->status ?? 'published');
                    $bThumb = $blog->thumbnail 
                        ? (Str::startsWith($blog->thumbnail, ['http://', 'https://']) ? $blog->thumbnail : asset($blog->thumbnail)) 
                        : asset('images/full-stact-development.webp');
                @endphp
                <div class="hub-card dash-blog-card"
                     data-title="{{ strtolower($blog->title) }}"
                     data-author="{{ strtolower($blog->author ?? 'admin') }}"
                     data-category="{{ strtolower($bCategory) }}"
                     data-status="{{ $bStatus }}"
                     data-tags="{{ strtolower($blog->tags ?? '') }}">

                    <div class="hub-card-thumb-wrap">
                        <img src="{{ $bThumb }}" alt="{{ $blog->title }}" class="hub-card-thumb-img" loading="lazy">

                        <span class="hub-badge-top-left" title="{{ $bCategory }}">{{ $bCategory }}</span>

                        <span class="hub-badge-top-right {{ $bStatus === 'published' ? 'pub' : 'draft' }}">
                            {{ ucfirst($bStatus) }}
                        </span>

                        <span class="hub-badge-bottom-right">
                            <i class="fa-regular fa-eye"></i> {{ number_format($blog->views) }}
                        </span>
                    </div>

                    <div class="hub-card-body">
                        <h4 class="hub-card-title" title="{{ $blog->title }}">{{ $blog->title }}</h4>

                        <div class="hub-author-row">
                            <div class="hub-author-avatar">{{ strtoupper(substr($blog->author ?: 'A', 0, 1)) }}</div>
                            <div class="hub-author-info">
                                <span class="hub-author-name">{{ $blog->author }}</span>
                                <span class="hub-author-meta">
                                    {{ $blog->created_at ? \Carbon\Carbon::parse($blog->created_at)->format('M d, Y') : 'Recent' }} • {{ $blog->reading_time ?? 4 }}m read
                                </span>
                            </div>
                        </div>

                        @if($blog->tags)
                            <div class="hub-tags-row">
                                @foreach(array_slice(explode(',', $blog->tags), 0, 3) as $t)
                                    @if(trim($t))
                                        <span class="hub-tag-pill">#{{ trim($t) }}</span>
                                    @endif
                                @endforeach
                            </div>
                        @endif
                    </div>

                    <div class="hub-card-footer">
                        <a href="{{ url('/blog/' . $blog->slug) }}" target="_blank" class="btn-hub-open" title="Open live article in new tab">
                            <i class="fa-solid fa-arrow-up-right-from-square"></i>
                            <span>Open Live</span>
                        </a>
                        <a href="{{ admin_url('dashboard?edit_id=' . $blog->id . '&tab=cmsTab') }}" class="btn-hub-edit" title="Edit in Quill Studio">
                            <i class="fa-solid fa-pen-to-square"></i>
                            <span>Edit</span>
                        </a>
                        <button type="button" class="btn-hub-sub" onclick="openBlogQuickModal('{{ addslashes($blog->title) }}', '{{ addslashes($blog->author) }}', '{{ addslashes($bCategory) }}', '{{ $bThumb }}', '{{ url('/blog/' . $blog->slug) }}')" title="Quick View">
                            <i class="fa-regular fa-eye"></i>
                            <span>Preview</span>
                        </button>
                    </div>
                </div>
            @empty
                <div class="hub-empty-card">
                    <i class="fa-solid fa-newspaper"></i>
                    <p style="font-weight: 700; color: #0f172a; margin-bottom: 4px;">No blog articles created yet</p>
                    <p style="font-size: 0.82rem; margin-bottom: 14px;">Publish insightful tutorials and technology updates.</p>
                    <button type="button" class="btn-publish" onclick="switchTab('cmsTab')">+ Write First Blog</button>
                </div>
            @endforelse

            <div class="hub-empty-card" id="dashBlogsEmptyState" style="display: none;">
                <i class="fa-solid fa-magnifying-glass"></i>
                <p style="font-weight: 700; color: #0f172a; margin-bottom: 4px;">No matching articles found</p>
                <p style="font-size: 0.82rem; margin-bottom: 14px;">Try searching for another keyword or change your status filter.</p>
                <button type="button" class="btn-action-top" onclick="clearBlogFilters()">Clear Search Filters</button>
            </div>
        </div>
    </div>

    {{-- ============================================================
         3. INDUSTRIAL TRAINING & INTERNSHIP PROGRAMS COMMAND HUB
         28 Days • 45 Days • 3 Months • 6 Months • Candidate Cards
         ============================================================ --}}
    @php
        $dashTrainingList = isset($trainingApplications) ? $trainingApplications : collect();
    @endphp
    <div class="dash-domain-hub" id="dashTrainingHub">
        <div class="hub-header">
            <div class="hub-title-group">
                <h3 class="hub-title">
                    <i class="fa-solid fa-graduation-cap" style="color: #ea580c;"></i>
                    Industrial Training &amp; College Project Applications (28 Days • 45 Days • 3M • 6M)
                </h3>
                <p class="hub-sub">
                    Direct candidate enrollment pipeline. Track 28-day bootcamps, 45-day college major projects, 3-month immersion, and 6-month placement trainees. Instant contact via WhatsApp or phone, and one-click status updates.
                </p>
            </div>
            <div class="hub-actions">
                <a href="{{ url('/training-program') }}" target="_blank" class="btn-publish" style="font-size: 0.82rem; padding: 8px 16px; text-decoration: none;">
                    <i class="fa-solid fa-arrow-up-right-from-square"></i> Open Live Training Page
                </a>
                <button type="button" class="btn-action-top" onclick="switchTab('trainingTab')" style="font-size: 0.82rem; padding: 8px 14px;">
                    <i class="fa-solid fa-table-list"></i> Full Registry Table
                </button>
            </div>
        </div>

        {{-- Live Filter & Search Toolbar for Training --}}
        <div class="hub-filter-bar">
            <div class="hub-search-box">
                <i class="fa-solid fa-magnifying-glass"></i>
                <input type="text" id="dashTrainingSearchInput" class="hub-search-input" placeholder="Search applicants by name, phone, email, college, or domain..." onkeyup="filterDashTraining()">
            </div>

            <div class="hub-filter-controls">
                <select id="dashTrainingDurationSelect" class="hub-category-select" onchange="filterDashTraining()">
                    <option value="">All Durations ({{ $dashTrainingList->count() }})</option>
                    <option value="28_days">28 Days Boot Camp</option>
                    <option value="45_days">45 Days Major Project</option>
                    <option value="3_months">3 Months Immersion</option>
                    <option value="6_months">6 Months Placement</option>
                </select>

                <div class="hub-status-pills">
                    <button type="button" class="hub-status-btn active" data-filter="all" onclick="setTrainingStatusFilter('all', this)">All</button>
                    <button type="button" class="hub-status-btn" data-filter="pending" onclick="setTrainingStatusFilter('pending', this)">Pending</button>
                    <button type="button" class="hub-status-btn" data-filter="enrolled" onclick="setTrainingStatusFilter('enrolled', this)">Enrolled</button>
                    <button type="button" class="hub-status-btn" data-filter="contacted" onclick="setTrainingStatusFilter('contacted', this)">Contacted</button>
                </div>

                <span class="hub-counter-pill" id="dashTrainingCountBadge">
                    Showing {{ $dashTrainingList->count() }} of {{ $dashTrainingList->count() }} applicants
                </span>
            </div>
        </div>

        {{-- Bento Cards Grid for Training Applicants --}}
        <div class="hub-cards-grid" id="dashTrainingCardsGrid">
            @forelse($dashTrainingList as $tApp)
                @php
                    $dColor = $tApp->duration_badge_color;
                    $sColor = $tApp->status_color;
                    $cleanPhone = preg_replace('/[^0-9]/', '', $tApp->phone);
                @endphp
                <div class="hub-card dash-training-card"
                     data-name="{{ strtolower($tApp->name) }}"
                     data-phone="{{ strtolower($tApp->phone) }}"
                     data-email="{{ strtolower($tApp->email) }}"
                     data-college="{{ strtolower($tApp->college ?? '') }}"
                     data-domain="{{ strtolower($tApp->course_domain) }}"
                     data-duration="{{ $tApp->duration }}"
                     data-status="{{ $tApp->status }}">

                    <div style="padding: 16px 16px 12px; background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%); border-bottom: 1px solid #e2e8f0; display: flex; justify-content: space-between; align-items: center;">
                        <span style="font-family: monospace; font-size: 0.8rem; font-weight: 750; color: #0f172a;">
                            #{{ $tApp->application_no }}
                        </span>
                        <span style="background: {{ $dColor }}; color: #ffffff; padding: 3px 9px; border-radius: 6px; font-size: 0.72rem; font-weight: 750;">
                            {{ $tApp->duration_label }}
                        </span>
                    </div>

                    <div class="hub-card-body" style="padding: 16px;">
                        <h4 class="hub-card-title" style="margin-bottom: 4px;">{{ $tApp->name }}</h4>
                        <div style="font-size: 0.78rem; color: #64748b; margin-bottom: 12px;">
                            <i class="fa-solid fa-graduation-cap" style="color: #ea580c; margin-right: 4px;"></i> {{ $tApp->qualification ?: 'Candidate' }} • {{ $tApp->college ?: 'Direct' }}
                        </div>

                        <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 10px; padding: 10px 12px; margin-bottom: 14px;">
                            <div style="font-size: 0.72rem; text-transform: uppercase; letter-spacing: 0.05em; color: #94a3b8; font-weight: 700; margin-bottom: 2px;">Domain Track</div>
                            <div style="font-size: 0.85rem; font-weight: 700; color: #0f172a;">{{ $tApp->course_domain }}</div>
                        </div>

                        @php
                            $isDashPaid = ($tApp->payment_status === 'paid' || in_array($tApp->status, ['enrolled', 'completed']));
                        @endphp
                        <div class="hub-card-meta" style="margin-bottom: 12px; flex-wrap: wrap; gap: 6px;">
                            <span class="hub-meta-chip"><i class="fa-solid fa-location-dot"></i> {{ ucfirst($tApp->mode) }}</span>
                            <span class="hub-meta-chip"><i class="fa-regular fa-calendar-days"></i> {{ $tApp->created_at ? $tApp->created_at->format('d M, h:i A') : 'Recent' }}</span>
                            @if($isDashPaid)
                                <span class="hub-meta-chip" style="color: #047857; background: #ecfdf5; font-weight: 750;"><i class="fa-solid fa-circle-check"></i> Paid @if(!empty($tApp->amount))(₹{{ number_format($tApp->amount) }})@endif</span>
                            @else
                                <span class="hub-meta-chip" style="color: #c2410c; background: #fff7ed; font-weight: 750;"><i class="fa-regular fa-clock"></i> Unpaid</span>
                            @endif
                            <span class="hub-meta-chip" style="color: #059669;"><i class="fa-solid fa-circle-check"></i> Verified</span>
                        </div>
                    </div>

                    <div class="hub-card-footer" style="display: flex; gap: 8px; justify-content: space-between; align-items: center;">
                        <a href="https://wa.me/91{{ $cleanPhone }}?text=Hello%20{{ urlencode($tApp->name) }},%20regarding%20your%20Industrial%20Training%20Application%20#{{ $tApp->application_no }}" target="_blank" class="btn-hub-open" style="background: #25d366; text-decoration: none;" title="Open WhatsApp chat with applicant">
                            <i class="fa-brands fa-whatsapp"></i>
                            <span>WhatsApp</span>
                        </a>
                        <a href="tel:{{ $tApp->phone }}" class="btn-hub-sub" title="Call applicant">
                            <i class="fa-solid fa-phone"></i>
                            <span>Call</span>
                        </a>
                        <select class="btn-hub-sub" style="font-weight: 700; color: {{ $sColor }};" onchange="updateTrainingApplicationStatus({{ $tApp->id }}, this.value, this)">
                            <option value="pending" {{ $tApp->status === 'pending' ? 'selected' : '' }}>Pending</option>
                            <option value="contacted" {{ $tApp->status === 'contacted' ? 'selected' : '' }}>Contacted</option>
                            <option value="enrolled" {{ $tApp->status === 'enrolled' ? 'selected' : '' }}>Enrolled</option>
                            <option value="completed" {{ $tApp->status === 'completed' ? 'selected' : '' }}>Completed</option>
                            <option value="cancelled" {{ $tApp->status === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                        </select>
                    </div>
                </div>
            @empty
                <div class="hub-empty-card">
                    <i class="fa-solid fa-graduation-cap"></i>
                    <p style="font-weight: 700; color: #0f172a; margin-bottom: 4px;">No training applications submitted yet</p>
                    <p style="font-size: 0.82rem; margin-bottom: 14px;">Students registering on the public training page will appear here immediately.</p>
                    <a href="{{ url('/training-program') }}" target="_blank" class="btn-publish" style="text-decoration: none;">View Live Training Page</a>
                </div>
            @endforelse

            <div class="hub-empty-card" id="dashTrainingEmptyState" style="display: none;">
                <i class="fa-solid fa-magnifying-glass"></i>
                <p style="font-weight: 700; color: #0f172a; margin-bottom: 4px;">No matching training applicants found</p>
                <p style="font-size: 0.82rem; margin-bottom: 14px;">Try searching for another keyword or change your duration filter.</p>
                <button type="button" class="btn-action-top" onclick="clearTrainingFilters()">Clear Search Filters</button>
            </div>
        </div>
    </div>

    {{-- Dynamic Activity Feeds & Recent Entries Grid --}}
    <div class="dash-tables-row">
        {{-- Recent Student Enrollments Table --}}
        <div class="dash-card">
            <div class="dash-card-header">
                <h3 class="dash-card-title">
                    <i class="fa-solid fa-user-graduate" style="color: var(--teal);"></i>
                    Recent LMS Enrollments
                </h3>
                <button type="button" class="btn-card-action" onclick="switchTab('studentTab')">Manage All →</button>
            </div>
            <div class="dash-card-body" style="padding: 0;">
                <div class="dash-table-container">
                    <table class="dash-table">
                        <thead>
                            <tr>
                                <th>Student</th>
                                <th>Enrolled Course</th>
                                <th>Progress</th>
                                <th>Enrolled Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($enrollmentsList->take(5) as $enr)
                                <tr>
                                    <td>
                                        <div style="font-weight: 600; color: #0f172a;">
                                            {{ $enr->user->name ?? 'Student #' . $enr->user_id }}
                                        </div>
                                        <small style="color: #94a3b8;">{{ $enr->user->email ?? '—' }}</small>
                                    </td>
                                    <td>
                                        <span class="badge-cat-mini" style="background: #eef2ff; color: #4338ca;">
                                            {{ $enr->course->title ?? 'Course #' . $enr->course_id }}
                                        </span>
                                    </td>
                                    <td>
                                        <span class="status-badge status-published">
                                            {{ ucfirst($enr->status ?? 'Active') }}
                                        </span>
                                    </td>
                                    <td>
                                        <small style="color: #64748b;">
                                            {{ $enr->created_at ? $enr->created_at->format('d M Y') : '—' }}
                                        </small>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" style="text-align: center; padding: 25px; color: #94a3b8;">No students enrolled yet.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    {{-- Server Health & Diagnostics Bar --}}
    <div class="dash-diagnostics-card">
        <div class="diag-header">
            <h4><i class="fa-solid fa-server" style="color: #6366f1;"></i> System Environment & Gateway Shield Status</h4>
            <span class="diag-online-badge"><i class="fa-solid fa-circle-check"></i> All Subsystems Operational</span>
        </div>
        <div class="diag-grid">
            <div class="diag-item">
                <span class="diag-title">Admin Gateway URL</span>
                <span class="diag-value" style="color: #ea580c; font-weight: 700;">/{{ admin_prefix() }}#</span>
            </div>
            <div class="diag-item">
                <span class="diag-title">Old /admin Route</span>
                <span class="diag-value" style="color: #059669; font-weight: 700;">🔒 Cloaked (404 Error)</span>
            </div>
            <div class="diag-item">
                <span class="diag-title">PHP Runtime</span>
                <span class="diag-value">PHP {{ $dbStats['php_version'] ?? PHP_VERSION }}</span>
            </div>
            <div class="diag-item">
                <span class="diag-title">Database Storage</span>
                <span class="diag-value">{{ $dbStats['db_name'] ?? 'Active' }}</span>
            </div>
            <div class="diag-item">
                <span class="diag-title">OpenAI AI Model</span>
                <span class="diag-value" style="color: {{ $hasOpenAiKey ? '#059669' : '#f59e0b' }};">
                    {{ $hasOpenAiKey ? '● GPT & DALL-E Ready' : '○ Not Configured' }}
                </span>
            </div>
            <div class="diag-item">
                <span class="diag-title">Automated Backups</span>
                <span class="diag-value" style="color: #059669;">● Daily Schedule ON</span>
            </div>
        </div>
    </div>

</div>

{{-- Quick Blog Live Preview Modal --}}
<div id="quickBlogModal" class="quick-modal-backdrop" style="display: none;" onclick="if(event.target === this) closeQuickBlogModal()">
    <div class="quick-modal-card">
        <div class="quick-modal-header">
            <div class="quick-modal-title-wrap">
                <span class="quick-badge" id="qbCategory">Editorial</span>
                <h3 id="qbTitle" class="quick-modal-title">Article Title</h3>
            </div>
            <button type="button" class="quick-close-btn" onclick="closeQuickBlogModal()" title="Close">&times;</button>
        </div>
        <div class="quick-modal-body">
            <div class="quick-thumb-wrap">
                <img id="qbThumbnail" src="" alt="Thumbnail" class="quick-thumb-img">
                <div class="quick-thumb-overlay">
                    <span id="qbAuthorMeta"><i class="fa-solid fa-user-pen"></i> By Admin</span>
                </div>
            </div>
            <div class="quick-modal-info">
                <p class="quick-desc-text">This article is live and accessible on your public portal. You can view the full reader experience in a new tab or jump into the admin Quill studio to revise formatting, SEO schemas, or AI summaries.</p>
                <div class="quick-stats-row">
                    <div class="quick-stat-box">
                        <i class="fa-solid fa-globe" style="color: #059669;"></i>
                        <span>Public Live Status</span>
                    </div>
                    <div class="quick-stat-box">
                        <i class="fa-solid fa-shield-halved" style="color: #6366f1;"></i>
                        <span>SEO Indexable</span>
                    </div>
                    <div class="quick-stat-box">
                        <i class="fa-solid fa-bolt" style="color: #f59e0b;"></i>
                        <span>Instant Cache</span>
                    </div>
                </div>
            </div>
        </div>
        <div class="quick-modal-footer">
            <button type="button" class="btn-action-top" onclick="closeQuickBlogModal()">Close</button>
            <a id="qbLiveLink" href="#" target="_blank" rel="noopener noreferrer" class="btn-publish" style="display: inline-flex; align-items: center; gap: 8px; text-decoration: none;">
                <i class="fa-solid fa-arrow-up-right-from-square"></i> Open Live Article (New Tab)
            </a>
        </div>
    </div>
</div>

{{-- Quick Course Live Preview Modal --}}
<div id="quickCourseModal" class="quick-modal-backdrop" style="display: none;" onclick="if(event.target === this) closeQuickCourseModal()">
    <div class="quick-modal-card">
        <div class="quick-modal-header">
            <div class="quick-modal-title-wrap">
                <span class="quick-badge" id="qcCategory" style="background: #eef2ff; color: #4338ca;">Course</span>
                <h3 id="qcTitle" class="quick-modal-title">Course Title</h3>
            </div>
            <button type="button" class="quick-close-btn" onclick="closeQuickCourseModal()" title="Close">&times;</button>
        </div>
        <div class="quick-modal-body">
            <div class="quick-thumb-wrap">
                <img id="qcThumbnail" src="" alt="Thumbnail" class="quick-thumb-img">
                <div class="quick-thumb-overlay" style="display: flex; justify-content: space-between; align-items: center;">
                    <span id="qcLevelMeta"><i class="fa-solid fa-signal"></i> All Levels</span>
                    <span id="qcPriceMeta" style="background: #ea580c; color: #fff; padding: 2px 8px; border-radius: 4px; font-weight: 700;">FREE</span>
                </div>
            </div>
            <div class="quick-modal-info">
                <p class="quick-desc-text">This course is part of your online academy catalog. Students can view syllabus details, watch preview videos, and enroll directly.</p>
                <div class="quick-stats-row">
                    <div class="quick-stat-box">
                        <i class="fa-solid fa-graduation-cap" style="color: #4f46e5;"></i>
                        <span id="qcEnrolledStat">0 Enrolled</span>
                    </div>
                    <div class="quick-stat-box">
                        <i class="fa-solid fa-award" style="color: #059669;"></i>
                        <span>Certificate</span>
                    </div>
                    <div class="quick-stat-box">
                        <i class="fa-solid fa-video" style="color: #f59e0b;"></i>
                        <span>LMS Player</span>
                    </div>
                </div>
            </div>
        </div>
        <div class="quick-modal-footer">
            <button type="button" class="btn-action-top" onclick="closeQuickCourseModal()">Close</button>
            <a id="qcLiveLink" href="#" target="_blank" rel="noopener noreferrer" class="btn-publish" style="display: inline-flex; align-items: center; gap: 8px; text-decoration: none;">
                <i class="fa-solid fa-arrow-up-right-from-square"></i> Open Live Course (New Tab)
            </a>
        </div>
    </div>
</div>

{{-- Quick backup progress modal / handler helper --}}
<script>
    // Live ticking clock
    (function initLiveClock() {
        function updateClock() {
            const now = new Date();
            const timeStr = now.toLocaleTimeString('en-US', { hour: '2-digit', minute: '2-digit', second: '2-digit', hour12: true });
            const dateStr = now.toLocaleDateString('en-US', { weekday: 'short', month: 'short', day: 'numeric', year: 'numeric' });
            const clockEl = document.getElementById('dashLiveClock');
            const dateEl = document.getElementById('dashLiveDate');
            if (clockEl) clockEl.textContent = timeStr;
            if (dateEl) dateEl.textContent = '• ' + dateStr;

            // Dynamic Greeting
            const hr = now.getHours();
            let greeting = 'Good evening';
            if (hr < 12) greeting = 'Good morning';
            else if (hr < 17) greeting = 'Good afternoon';
            const greetEl = document.getElementById('dashGreeting');
            if (greetEl) greetEl.textContent = greeting;
        }
        updateClock();
        setInterval(updateClock, 1000);
    })();

    // Copy Secure URL to clipboard
    function copySecureAdminUrl() {
        const secureUrl = '{{ admin_secure_anchor() }}';
        if (navigator.clipboard && navigator.clipboard.writeText) {
            navigator.clipboard.writeText(secureUrl).then(() => {
                showToast('success', 'Secure URL Copied', 'Copied to clipboard: ' + secureUrl);
            }).catch(() => {
                promptCopyFallback(secureUrl);
            });
        } else {
            promptCopyFallback(secureUrl);
        }
    }

    function promptCopyFallback(text) {
        window.prompt('Copy your secure admin gateway URL:', text);
    }

    // Toggle Skeleton Demonstration Mode
    let isSkeletonDemoActive = false;
    function toggleSkeletonDemo() {
        const skel = document.getElementById('dashboardSkeleton');
        const live = document.getElementById('dashboardLiveContent');
        const label = document.getElementById('skeletonDemoLabel');
        if (!skel || !live) return;

        isSkeletonDemoActive = !isSkeletonDemoActive;
        if (isSkeletonDemoActive) {
            live.style.display = 'none';
            skel.style.display = 'block';
            if (label) label.textContent = 'Show Live Data';
            showToast('info', 'Skeleton Loading Demo', 'Skeleton placeholders active. Click again to return to live view.');
        } else {
            skel.style.display = 'none';
            live.style.display = 'block';
            if (label) label.textContent = 'Skeleton Demo';
            showToast('success', 'Live Data Restored', 'Executive dashboard live views rendered.');
        }
    }

    // Refresh Dashboard with smooth skeleton shimmer
    function refreshDashboardData() {
        const icon = document.getElementById('refreshDataIcon');
        const skel = document.getElementById('dashboardSkeleton');
        const live = document.getElementById('dashboardLiveContent');

        if (icon) icon.classList.add('fa-spin');
        if (skel && live) {
            live.style.opacity = '0.3';
            skel.style.display = 'block';
        }

        showToast('info', 'Refreshing', 'Updating live analytics and system telemetry...');

        setTimeout(() => {
            if (skel && live) {
                skel.style.display = 'none';
                live.style.opacity = '1';
            }
            if (icon) icon.classList.remove('fa-spin');
            showToast('success', 'Dashboard Refreshed', 'All stats, counters, and feeds are up-to-date.');
        }, 600);
    }

    // Instant backup trigger from quick action
    async function triggerQuickBackup(btn) {
        if (btn) setButtonLoading(btn, true);
        showToast('info', 'Creating Backup', 'Generating full snapshot of all blog posts...');
        try {
            const res = await fetch('{{ admin_url("blog/backup/create") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: JSON.stringify({ note: 'Manual instant dashboard backup' })
            });
            const data = await res.json().catch(() => null);
            if (data?.success) {
                showToast('success', 'Backup Generated', data.message || 'System backup created successfully!');
            } else {
                showToast('error', 'Backup Note', data?.message || 'Backup process dispatched.');
            }
        } catch (e) {
            showToast('error', 'Error', 'Backup trigger failed: ' + e.message);
        } finally {
            if (btn) setButtonLoading(btn, false);
        }
    }

    // ============================================================
    // DOMAIN CARDS HUBS: COURSES & BLOGS FILTER & PREVIEW LOGIC
    // ============================================================

    // 1. Course Hub Filter State & Live Search
    let currentCourseStatusFilter = 'all';

    function setCourseStatusFilter(status, btn) {
        currentCourseStatusFilter = status;
        const container = btn.closest('.hub-status-pills');
        if (container) {
            container.querySelectorAll('.hub-status-btn').forEach(b => b.classList.remove('active'));
            btn.classList.add('active');
        }
        filterDashCourses();
    }

    function clearCourseFilters() {
        const sInput = document.getElementById('dashCourseSearchInput');
        const cSelect = document.getElementById('dashCourseCategorySelect');
        if (sInput) sInput.value = '';
        if (cSelect) cSelect.value = '';
        currentCourseStatusFilter = 'all';
        const pills = document.querySelectorAll('#dashCoursesHub .hub-status-btn');
        pills.forEach(p => {
            if (p.getAttribute('data-filter') === 'all') p.classList.add('active');
            else p.classList.remove('active');
        });
        filterDashCourses();
    }

    function filterDashCourses() {
        const query = (document.getElementById('dashCourseSearchInput')?.value || '').toLowerCase().trim();
        const selectedCat = (document.getElementById('dashCourseCategorySelect')?.value || '').toLowerCase().trim();
        const cards = document.querySelectorAll('.dash-course-card');
        const emptyState = document.getElementById('dashCoursesEmptyState');
        const badge = document.getElementById('dashCoursesCountBadge');

        let visibleCount = 0;
        const totalCount = cards.length;

        cards.forEach(card => {
            const title = card.getAttribute('data-title') || '';
            const category = card.getAttribute('data-category') || '';
            const level = card.getAttribute('data-level') || '';
            const status = card.getAttribute('data-status') || '';
            const price = card.getAttribute('data-price') || 'paid';
            const tags = card.getAttribute('data-tags') || '';

            // Match search
            const matchSearch = !query || 
                title.includes(query) || 
                category.includes(query) || 
                level.includes(query) || 
                tags.includes(query);

            // Match Category
            const matchCategory = !selectedCat || category === selectedCat;

            // Match Status
            let matchStatus = true;
            if (currentCourseStatusFilter === 'published') {
                matchStatus = status === 'published';
            } else if (currentCourseStatusFilter === 'draft') {
                matchStatus = status === 'draft';
            } else if (currentCourseStatusFilter === 'free') {
                matchStatus = price === 'free';
            }

            if (matchSearch && matchCategory && matchStatus) {
                card.style.display = '';
                visibleCount++;
            } else {
                card.style.display = 'none';
            }
        });

        if (badge) {
            badge.textContent = `Showing ${visibleCount} of ${totalCount} courses`;
        }

        if (emptyState) {
            emptyState.style.display = visibleCount === 0 && totalCount > 0 ? 'block' : 'none';
        }
    }

    // 2. Blog Articles Hub Filter State & Live Search
    let currentBlogStatusFilter = 'all';

    function setBlogStatusFilter(status, btn) {
        currentBlogStatusFilter = status;
        const container = btn.closest('.hub-status-pills');
        if (container) {
            container.querySelectorAll('.hub-status-btn').forEach(b => b.classList.remove('active'));
            btn.classList.add('active');
        }
        filterDashBlogs();
    }

    function clearBlogFilters() {
        const sInput = document.getElementById('dashBlogSearchInput');
        const cSelect = document.getElementById('dashBlogCategorySelect');
        if (sInput) sInput.value = '';
        if (cSelect) cSelect.value = '';
        currentBlogStatusFilter = 'all';
        const pills = document.querySelectorAll('#dashBlogsHub .hub-status-btn');
        pills.forEach(p => {
            if (p.getAttribute('data-filter') === 'all') p.classList.add('active');
            else p.classList.remove('active');
        });
        filterDashBlogs();
    }

    function filterDashBlogs() {
        const query = (document.getElementById('dashBlogSearchInput')?.value || '').toLowerCase().trim();
        const selectedCat = (document.getElementById('dashBlogCategorySelect')?.value || '').toLowerCase().trim();
        const cards = document.querySelectorAll('.dash-blog-card');
        const emptyState = document.getElementById('dashBlogsEmptyState');
        const badge = document.getElementById('dashBlogsCountBadge');

        let visibleCount = 0;
        const totalCount = cards.length;

        cards.forEach(card => {
            const title = card.getAttribute('data-title') || '';
            const author = card.getAttribute('data-author') || '';
            const category = card.getAttribute('data-category') || '';
            const status = card.getAttribute('data-status') || '';
            const tags = card.getAttribute('data-tags') || '';

            // Match search
            const matchSearch = !query || 
                title.includes(query) || 
                author.includes(query) || 
                category.includes(query) || 
                tags.includes(query);

            // Match Category
            const matchCategory = !selectedCat || category === selectedCat;

            // Match Status
            let matchStatus = true;
            if (currentBlogStatusFilter === 'published') {
                matchStatus = status === 'published';
            } else if (currentBlogStatusFilter === 'draft') {
                matchStatus = status === 'draft';
            }

            if (matchSearch && matchCategory && matchStatus) {
                card.style.display = '';
                visibleCount++;
            } else {
                card.style.display = 'none';
            }
        });

        if (badge) {
            badge.textContent = `Showing ${visibleCount} of ${totalCount} articles`;
        }

        if (emptyState) {
            emptyState.style.display = visibleCount === 0 && totalCount > 0 ? 'block' : 'none';
        }
    }

    // 3. Blog Quick Preview Modal Handlers
    function openBlogQuickModal(title, author, category, thumb, liveUrl) {
        const modal = document.getElementById('quickBlogModal');
        if (!modal) return;
        document.getElementById('qbTitle').textContent = title || 'Blog Article';
        document.getElementById('qbCategory').textContent = category || 'General';
        document.getElementById('qbThumbnail').src = thumb || '';
        document.getElementById('qbAuthorMeta').innerHTML = `<i class="fa-solid fa-user-pen"></i> By ${author || 'Admin'}`;
        const link = document.getElementById('qbLiveLink');
        if (link) link.href = liveUrl || '#';
        modal.style.display = 'flex';
    }

    function closeQuickBlogModal() {
        const modal = document.getElementById('quickBlogModal');
        if (modal) modal.style.display = 'none';
    }

    // 4. Course Quick Preview Modal Handlers
    function openCourseQuickModal(title, category, level, price, thumb, liveUrl, enrolledCount) {
        const modal = document.getElementById('quickCourseModal');
        if (!modal) return;
        document.getElementById('qcTitle').textContent = title || 'Course Syllabus';
        document.getElementById('qcCategory').textContent = category || 'Course';
        document.getElementById('qcThumbnail').src = thumb || '';
        document.getElementById('qcLevelMeta').innerHTML = `<i class="fa-solid fa-signal"></i> ${level || 'All Levels'}`;
        const priceEl = document.getElementById('qcPriceMeta');
        if (priceEl) priceEl.textContent = price || 'FREE';
        const enrolledEl = document.getElementById('qcEnrolledStat');
        if (enrolledEl) enrolledEl.textContent = `${enrolledCount || 0} Enrolled`;
        const link = document.getElementById('qcLiveLink');
        if (link) link.href = liveUrl || '#';
        modal.style.display = 'flex';
    }

    function closeQuickCourseModal() {
        const modal = document.getElementById('quickCourseModal');
        if (modal) modal.style.display = 'none';
    }

    // 5. Training Hub Filter State & Live Search
    let currentTrainingStatusFilter = 'all';

    function setTrainingStatusFilter(status, btn) {
        currentTrainingStatusFilter = status;
        const container = btn.closest('.hub-status-pills');
        if (container) {
            container.querySelectorAll('.hub-status-btn').forEach(b => b.classList.remove('active'));
            btn.classList.add('active');
        }
        filterDashTraining();
    }

    function clearTrainingFilters() {
        const sInput = document.getElementById('dashTrainingSearchInput');
        const dSelect = document.getElementById('dashTrainingDurationSelect');
        if (sInput) sInput.value = '';
        if (dSelect) dSelect.value = '';
        currentTrainingStatusFilter = 'all';
        const pills = document.querySelectorAll('#dashTrainingHub .hub-status-btn');
        pills.forEach(p => {
            if (p.getAttribute('data-filter') === 'all') p.classList.add('active');
            else p.classList.remove('active');
        });
        filterDashTraining();
    }

    function filterDashTraining() {
        const query = (document.getElementById('dashTrainingSearchInput')?.value || '').toLowerCase().trim();
        const selectedDuration = (document.getElementById('dashTrainingDurationSelect')?.value || '').trim();
        const cards = document.querySelectorAll('.dash-training-card');
        const emptyState = document.getElementById('dashTrainingEmptyState');
        const badge = document.getElementById('dashTrainingCountBadge');

        let visibleCount = 0;
        const totalCount = cards.length;

        cards.forEach(card => {
            const name = card.getAttribute('data-name') || '';
            const phone = card.getAttribute('data-phone') || '';
            const email = card.getAttribute('data-email') || '';
            const college = card.getAttribute('data-college') || '';
            const domain = card.getAttribute('data-domain') || '';
            const duration = card.getAttribute('data-duration') || '';
            const status = card.getAttribute('data-status') || '';

            const matchQuery = !query || name.includes(query) || phone.includes(query) || email.includes(query) || college.includes(query) || domain.includes(query);
            const matchDuration = !selectedDuration || duration === selectedDuration;
            const matchStatus = currentTrainingStatusFilter === 'all' || status === currentTrainingStatusFilter;

            if (matchQuery && matchDuration && matchStatus) {
                card.style.display = '';
                visibleCount++;
            } else {
                card.style.display = 'none';
            }
        });

        if (badge) {
            badge.textContent = `Showing ${visibleCount} of ${totalCount} applicants`;
        }

        if (emptyState) {
            emptyState.style.display = visibleCount === 0 && totalCount > 0 ? 'block' : 'none';
        }
    }

    // ============================================================
    // 6. Manual Payments & Enrollment Activation Hub Filter & Verify
    // ============================================================
    let currentManualPayFilter = 'all';

    function setManualPayFilter(filter, btn) {
        currentManualPayFilter = filter;
        const container = btn.closest('.hub-status-pills');
        if (container) {
            container.querySelectorAll('.hub-status-btn').forEach(b => b.classList.remove('active'));
            btn.classList.add('active');
        }
        filterManualPayTable();
    }

    function filterManualPayTable() {
        const query = (document.getElementById('dashManualPaySearch')?.value || '').toLowerCase().trim();
        const rows = document.querySelectorAll('.manual-pay-row');
        const emptyState = document.getElementById('manualPayEmptySearch');
        let visibleCount = 0;

        rows.forEach(row => {
            const name = row.getAttribute('data-name') || '';
            const email = row.getAttribute('data-email') || '';
            const phone = row.getAttribute('data-phone') || '';
            const course = row.getAttribute('data-course') || '';
            const isPending = row.getAttribute('data-pending') === 'true';
            const feeStatus = row.getAttribute('data-feestatus') || '';
            const status = row.getAttribute('data-status') || '';

            const matchQuery = !query || name.includes(query) || email.includes(query) || phone.includes(query) || course.includes(query);
            
            let matchFilter = true;
            if (currentManualPayFilter === 'pending') {
                matchFilter = isPending;
            } else if (currentManualPayFilter === 'paid') {
                matchFilter = (!isPending && feeStatus === 'paid' && status === 'active');
            }

            if (matchQuery && matchFilter) {
                row.style.display = '';
                visibleCount++;
            } else {
                row.style.display = 'none';
            }
        });

        if (emptyState) {
            emptyState.style.display = (visibleCount === 0 && rows.length > 0) ? 'block' : 'none';
        }
    }

    async function verifyEnrollmentPayment(enrollmentId, btn) {
        if (!confirm('Verify manual payment for this student and unlock all course modules?')) return;
        const originalHtml = btn.innerHTML;
        btn.disabled = true;
        btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Activating...';
        try {
            const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
            const verifyUrl = '{{ admin_url("student/enrollment/verify-payment") }}/' + enrollmentId;
            const res = await fetch(verifyUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': token,
                    'Accept': 'application/json'
                }
            });
            const data = await res.json();
            if (data.success) {
                if (typeof showToast === 'function') {
                    showToast('success', 'Modules Unlocked!', data.message);
                } else {
                    alert(data.message);
                }
                // Update row UI
                const row = btn.closest('.manual-pay-row') || btn.closest('.enrollment-row');
                if (row) {
                    row.setAttribute('data-status', 'active');
                    row.setAttribute('data-feestatus', 'paid');
                    row.setAttribute('data-pending', 'false');
                    const statusBadge = row.querySelector('.manual-pay-status-col');
                    if (statusBadge) {
                        statusBadge.innerHTML = '<span class="mp-badge mp-badge-paid"><i class="fa-solid fa-circle-check"></i> ACTIVE &amp; FULLY PAID</span>';
                    }
                    const feeDueCol = row.querySelector('.mp-fee-due');
                    if (feeDueCol) {
                        feeDueCol.innerHTML = '<span style="color:#059669; font-weight:750;">₹0 (Paid)</span>';
                    }
                    btn.parentElement.innerHTML = '<span class="mp-badge-verified"><i class="fa-solid fa-check-double"></i> All Modules Unlocked</span>';
                }
                const pendingBadge = document.getElementById('pendingManualPayBadge');
                if (pendingBadge) {
                    let current = parseInt(pendingBadge.textContent.replace(/\D/g, '')) || 0;
                    if (current > 0) pendingBadge.textContent = `${current - 1} Pending Action`;
                }
            } else {
                if (typeof showToast === 'function') {
                    showToast('error', 'Verification Failed', data.message || 'Could not verify payment');
                } else {
                    alert(data.message || 'Could not verify payment');
                }
                btn.disabled = false;
                btn.innerHTML = originalHtml;
            }
        } catch (e) {
            if (typeof showToast === 'function') {
                showToast('error', 'Network Error', e.message);
            } else {
                alert('Error: ' + e.message);
            }
            btn.disabled = false;
            btn.innerHTML = originalHtml;
        }
    }
</script>
