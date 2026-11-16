<div class="sidebar-brand">
    <img src="{{ asset('images/logo.png') }}" alt="Netcoder Technology" class="sidebar-brand-img" loading="lazy" decoding="async">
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
        <div onclick="switchTab('trainingTab')" class="menu-link" id="btnTrainingTab">
            <i class="fa-solid fa-award"></i>
            <span>Scholarship &amp; Training</span>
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
        <a href="{{ admin_url('/logout') }}" class="menu-link" style="color:#ef4444;">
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