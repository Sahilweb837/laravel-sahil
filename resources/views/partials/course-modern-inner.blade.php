@php
    $cTitle = $courseTitle ?? 'Full Stack Web Development';
    $cSubtitle = $courseSubtitle ?? 'Learn to build modern, responsive and dynamic web applications using the latest technologies. Become a job-ready full stack developer with hands-on projects and real-world skills.';
    $cLevel = $courseLevel ?? 'Beginner to Advanced';
    $cDurationHours = $durationHours ?? '120+ hours';
    $cProjectsCount = $projectsCount ?? '10+ Real Projects';
    $cRating = $rating ?? '4.8';
    $cLearners = $learnersCount ?? '2,450+ learners';
    $cPrice = $price ?? '7,999';
    $cOriginalPrice = $originalPrice ?? '12,999';
    $cDiscount = $discountPercent ?? '38% OFF';
    $cHeroImg = $heroImage ?? asset('images/courses/course_hero_dev_desk.jpg');
    $cVideoPreviewImg = $videoPreviewImage ?? asset('images/courses/course_video_preview.jpg');
    $cInstructorName = $instructorName ?? 'Rahul Sharma';
    $cInstructorRole = $instructorRole ?? 'Full Stack Developer & Instructor';
    $cInstructorBio = $instructorBio ?? '8+ years of experience in web development. Specializes in MERN stack, Laravel and modern JavaScript frameworks.';
    $cInstructorAvatar = $instructorAvatar ?? asset('images/courses/instructor_rahul.jpg');
    $cEnrollUrl = $enrollUrl ?? url('/lms/courses/fullstack-web-development');

    $cFeatures = $featuresList ?? [
        ['icon' => 'fa-solid fa-laptop-code', 'title' => 'Build 10+ Real Projects', 'desc' => 'Work on e-commerce, blog, portfolio and more.'],
        ['icon' => 'fa-solid fa-chalkboard-user', 'title' => 'Expert Mentors', 'desc' => 'Learn from industry professionals.'],
        ['icon' => 'fa-solid fa-briefcase', 'title' => 'Job Assistance', 'desc' => 'Get resume tips and interview guidance.'],
        ['icon' => 'fa-solid fa-infinity', 'title' => 'Lifetime Access', 'desc' => 'Revisit anytime, anywhere.'],
    ];

    $cLearnPoints = $learnChecklist ?? [
        'HTML5, CSS3, JavaScript (ES6+)',
        'MongoDB & Mongoose',
        'React.js with modern hooks',
        'REST APIs & Authentication',
        'Node.js & Express.js',
        'Deployment (Vercel / Render / AWS)'
    ];

    $cSyllabus = $syllabusModules ?? [
        [
            'num' => 1,
            'title' => 'Frontend Development',
            'meta' => '25 Lessons • 12 hours',
            'lessons' => [
                'HTML5 Semantic Structure & Modern Standards',
                'CSS3 Flexbox, Grid Layouts & Keyframe Animations',
                'Modern JavaScript ES6+, DOM Manipulation & Events',
                'Responsive Design, Media Queries & Mobile First',
            ]
        ],
        [
            'num' => 2,
            'title' => 'Backend Development',
            'meta' => '20 Lessons • 10 hours',
            'lessons' => [
                'Node.js Architecture & Asynchronous Event Loop',
                'Express.js Framework, Routing & Controllers',
                'RESTful API Principles & Request Validation',
                'Authentication with JWT Tokens & Cookies',
            ]
        ],
        [
            'num' => 3,
            'title' => 'Database & APIs',
            'meta' => '15 Lessons • 8 hours',
            'lessons' => [
                'MongoDB Cloud Cluster & Connection Security',
                'Mongoose Schema Models & Relationships',
                'CRUD Operations & Complex Aggregation Pipelines',
                'API Error Handling, Rate Limiting & Helmet Security',
            ]
        ],
        [
            'num' => 4,
            'title' => 'Full Stack Project',
            'meta' => '10 Lessons • 10 hours',
            'lessons' => [
                'Full Stack E-Commerce & SaaS Architecture Planning',
                'React Redux State Flow with Backend API Sync',
                'Payment Gateway Integration (Razorpay / Stripe)',
                'End-to-End Bug Fixing & Production Hardening',
            ]
        ],
        [
            'num' => 5,
            'title' => 'Deployment & DevOps',
            'meta' => '8 Lessons • 6 hours',
            'lessons' => [
                'Git Version Control & GitHub Pull Request Workflow',
                'CI/CD Pipelines with GitHub Actions',
                'Vercel, Render & VPS Cloud Deployment',
                'Custom Domain Linking, Free SSL & Performance Tuning',
            ]
        ],
    ];

    $cRelated = $relatedCourses ?? [
        ['title' => 'JavaScript Mastery', 'url' => url('/web-development'), 'rating' => '4.7', 'count' => '1.2k', 'bg' => '#f59e0b', 'icon' => 'JS'],
        ['title' => 'React.JS Complete Guide', 'url' => url('/mern-stack'), 'rating' => '4.8', 'count' => '980', 'bg' => '#0284c7', 'icon' => '⚛'],
        ['title' => 'Node.js & Express', 'url' => url('/fullstack-web-development'), 'rating' => '4.6', 'count' => '760', 'bg' => '#16a34a', 'icon' => '⬢'],
        ['title' => 'Laravel for Beginners', 'url' => url('/php-training'), 'rating' => '4.7', 'count' => '840', 'bg' => '#ef4444', 'icon' => '◈'],
    ];
@endphp

<style>
    /* ── BASE & TYPOGRAPHY ────────────────────────────────────────── */
    .nc-course-wrapper, .nc-course-wrapper * {
        box-sizing: border-box;
    }
    .nc-course-wrapper {
        font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif !important;
        background: #f8fafc;
        min-height: 100vh;
        padding-bottom: 60px;
        color: #1e293b;
        width: 100%;
        overflow-x: hidden;
    }

    .nc-course-container {
        max-width: 1380px;
        margin: 0 auto;
        padding: clamp(14px, 2.5vw, 28px);
        width: 100%;
    }

    /* ── BREADCRUMB ─────────────────────────────────────────────── */
    .nc-breadcrumb-bar {
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 13px;
        font-weight: 500;
        color: #64748b;
        margin-bottom: 20px;
        flex-wrap: wrap;
    }
    .nc-breadcrumb-bar a {
        color: #64748b;
        text-decoration: none;
        transition: color 0.15s ease;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }
    .nc-breadcrumb-bar a:hover {
        color: #ff5532;
    }
    .nc-breadcrumb-bar .sep {
        font-size: 11px;
        color: #94a3b8;
    }
    .nc-breadcrumb-bar .current {
        color: #0f172a;
        font-weight: 750;
    }

    /* ── HERO BANNER ─────────────────────────────────────────────── */
    .nc-hero-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 24px;
        padding: clamp(20px, 3.5vw, 36px);
        margin-bottom: 28px;
        display: grid;
        grid-template-columns: 1.35fr 1fr;
        gap: clamp(20px, 3vw, 36px);
        align-items: center;
        box-shadow: 0 4px 20px -2px rgba(15, 23, 42, 0.04);
        position: relative;
        overflow: hidden;
    }

    .nc-hero-left {
        display: flex;
        flex-direction: column;
        gap: 16px;
    }

    .nc-badges-row {
        display: flex;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
    }

    .nc-pill-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        font-size: 12px;
        font-weight: 750;
        padding: 6px 14px;
        border-radius: 50px;
        line-height: 1;
    }
    .nc-pill-badge.popular {
        background: #fff1ee;
        color: #ff5532;
        border: 1px solid #ffd8cc;
    }
    .nc-pill-badge.level {
        background: #f1f5f9;
        color: #334155;
        border: 1px solid #e2e8f0;
    }

    .nc-hero-title {
        font-size: clamp(24px, 3.2vw, 36px);
        font-weight: 850;
        color: #0f172a;
        margin: 0;
        line-height: 1.25;
        letter-spacing: -0.03em;
    }

    .nc-hero-desc {
        font-size: clamp(13.5px, 1.4vw, 15px);
        line-height: 1.65;
        color: #475569;
        margin: 0;
        max-width: 660px;
    }

    /* 4 Feature Circles Row */
    .nc-hero-metrics-row {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 12px;
        padding-top: 6px;
    }

    .nc-metric-item {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .nc-metric-icon {
        width: 38px;
        height: 38px;
        border-radius: 50%;
        background: #fff1ee;
        color: #ff5532;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 15px;
        flex-shrink: 0;
        border: 1px solid #ffd8cc;
        box-shadow: 0 2px 6px rgba(255, 85, 50, 0.12);
    }

    .nc-metric-text {
        display: flex;
        flex-direction: column;
    }
    .nc-metric-title {
        font-size: 12.5px;
        font-weight: 800;
        color: #0f172a;
        line-height: 1.2;
    }
    .nc-metric-sub {
        font-size: 11px;
        color: #64748b;
        font-weight: 500;
        line-height: 1.2;
        margin-top: 2px;
    }

    /* Review Stars */
    .nc-hero-rating-row {
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 13.5px;
        color: #0f172a;
        font-weight: 700;
        padding-top: 4px;
        flex-wrap: wrap;
    }
    .nc-stars-group {
        color: #f59e0b;
        display: inline-flex;
        gap: 3px;
        font-size: 14px;
    }
    .nc-rating-count {
        color: #64748b;
        font-weight: 500;
    }

    /* Hero Right Showcase Visual Card */
    .nc-hero-visual-card {
        position: relative;
        border-radius: 20px;
        overflow: hidden;
        background: #0f172a;
        box-shadow: 0 16px 36px -10px rgba(15, 23, 42, 0.4);
        border: 1px solid rgba(255, 255, 255, 0.1);
        min-height: 240px;
        max-height: 330px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .nc-hero-img-main {
        width: 100%;
        height: 100%;
        max-height: 330px;
        object-fit: cover;
        display: block;
        transition: transform 0.4s ease;
    }
    .nc-hero-visual-card:hover .nc-hero-img-main {
        transform: scale(1.03);
    }

    /* Floating Luminous Badges (Responsive Overlay) */
    .nc-floating-badge {
        position: absolute;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 5px 11px;
        border-radius: 10px;
        font-size: 11.5px;
        font-weight: 800;
        color: #ffffff;
        backdrop-filter: blur(10px);
        -webkit-backdrop-filter: blur(10px);
        background: rgba(15, 23, 42, 0.78);
        border: 1.5px solid rgba(255, 255, 255, 0.22);
        box-shadow: 0 8px 24px rgba(0, 0, 0, 0.4);
        z-index: 2;
        transition: transform 0.25s ease;
        pointer-events: none;
    }

    .nc-badge-node {
        top: 14px;
        left: 20%;
        border-color: #68a063;
        box-shadow: 0 0 16px rgba(104, 160, 99, 0.45);
    }
    .nc-badge-react {
        top: 20px;
        left: 6%;
        border-color: #61dafb;
        box-shadow: 0 0 16px rgba(97, 218, 251, 0.45);
    }
    .nc-badge-html {
        top: 16px;
        right: 10%;
        border-color: #e34f26;
        box-shadow: 0 0 16px rgba(227, 79, 38, 0.45);
    }
    .nc-badge-css {
        top: 48%;
        right: 5%;
        border-color: #1572b6;
        box-shadow: 0 0 16px rgba(21, 114, 182, 0.45);
    }
    .nc-badge-js {
        bottom: 20px;
        left: 8%;
        border-color: #f7df1e;
        box-shadow: 0 0 16px rgba(247, 223, 30, 0.45);
    }
    .nc-badge-real-projects {
        bottom: 16px;
        right: 10%;
        background: linear-gradient(135deg, rgba(255,85,50,0.95), rgba(234,88,12,0.95));
        border-color: #ff8c73;
        font-size: 11px;
        padding: 5px 12px;
        box-shadow: 0 6px 20px rgba(255,85,50,0.5);
    }

    /* ── TABS NAVIGATION BAR ─────────────────────────────────────── */
    .nc-tabs-nav-bar {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 0 20px;
        margin-bottom: 24px;
        display: flex;
        align-items: center;
        gap: clamp(16px, 2.5vw, 32px);
        overflow-x: auto;
        scrollbar-width: none;
        -webkit-overflow-scrolling: touch;
        box-shadow: 0 2px 8px rgba(15, 23, 42, 0.03);
    }
    .nc-tabs-nav-bar::-webkit-scrollbar {
        display: none;
    }

    .nc-tab-btn {
        background: transparent;
        border: none;
        padding: 16px 4px;
        font-size: 14px;
        font-weight: 750;
        color: #64748b;
        cursor: pointer;
        position: relative;
        transition: color 0.15s ease;
        white-space: nowrap;
        font-family: inherit;
    }
    .nc-tab-btn:hover {
        color: #0f172a;
    }
    .nc-tab-btn.active {
        color: #ff5532;
    }
    .nc-tab-btn.active::after {
        content: '';
        position: absolute;
        bottom: -1px;
        left: 0;
        right: 0;
        height: 3px;
        background: #ff5532;
        border-radius: 3px 3px 0 0;
    }

    /* ── MAIN CONTENT 3-COLUMN GRID ────────────────────────────── */
    .nc-main-grid {
        display: grid;
        grid-template-columns: 1.15fr 1fr 340px;
        gap: 24px;
        align-items: start;
    }

    /* Common Card Styling */
    .nc-panel-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: clamp(18px, 2.5vw, 24px);
        box-shadow: 0 4px 14px rgba(15, 23, 42, 0.03);
        margin-bottom: 24px;
    }

    .nc-section-title {
        font-size: 18px;
        font-weight: 850;
        color: #0f172a;
        margin: 0 0 16px;
        display: flex;
        align-items: center;
        gap: 10px;
        letter-spacing: -0.02em;
    }
    .nc-section-title.accent-bar {
        border-left: 4px solid #ff5532;
        padding-left: 12px;
    }

    /* 2x2 Feature Highlights */
    .nc-features-grid-2x2 {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 14px;
        margin-top: 18px;
        margin-bottom: 24px;
    }

    .nc-feature-box {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 16px;
        display: flex;
        flex-direction: column;
        gap: 6px;
        transition: border-color 0.2s, transform 0.2s;
    }
    .nc-feature-box:hover {
        border-color: #ffd8cc;
        transform: translateY(-2px);
    }
    .nc-feature-box-icon {
        width: 32px;
        height: 32px;
        border-radius: 8px;
        background: #fff1ee;
        color: #ff5532;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 14px;
        margin-bottom: 2px;
    }
    .nc-feature-box h4 {
        font-size: 13.5px;
        font-weight: 800;
        color: #0f172a;
        margin: 0;
    }
    .nc-feature-box p {
        font-size: 12px;
        color: #64748b;
        margin: 0;
        line-height: 1.45;
    }

    /* What You'll Learn 2-Col Checklist */
    .nc-learn-checklist {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 12px 18px;
        margin-top: 14px;
        margin-bottom: 24px;
    }
    .nc-checklist-item {
        display: flex;
        align-items: flex-start;
        gap: 10px;
        font-size: 13px;
        font-weight: 600;
        color: #1e293b;
        line-height: 1.4;
    }
    .nc-check-circle {
        width: 18px;
        height: 18px;
        border-radius: 50%;
        background: #fff1ee;
        color: #ff5532;
        font-size: 11px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        margin-top: 2px;
        border: 1px solid #ffd8cc;
    }

    /* Instructor Profile Card */
    .nc-instructor-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 18px;
        display: flex;
        align-items: center;
        gap: 16px;
        box-shadow: 0 2px 10px rgba(15, 23, 42, 0.04);
    }
    .nc-instructor-avatar {
        width: 58px;
        height: 58px;
        border-radius: 50%;
        object-fit: cover;
        border: 2px solid #ff5532;
        box-shadow: 0 4px 12px rgba(255, 85, 50, 0.25);
        flex-shrink: 0;
    }
    .nc-instructor-info {
        flex: 1;
        min-width: 0;
    }
    .nc-instructor-name {
        font-size: 15px;
        font-weight: 850;
        color: #0f172a;
        margin: 0 0 2px;
    }
    .nc-instructor-role {
        font-size: 12px;
        color: #64748b;
        font-weight: 600;
        margin: 0 0 6px;
    }
    .nc-instructor-rating {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        font-size: 12px;
        font-weight: 750;
        color: #f59e0b;
    }
    .nc-instructor-bio {
        font-size: 11.5px;
        color: #64748b;
        line-height: 1.45;
        margin: 6px 0 0;
        border-top: 1px solid #f1f5f9;
        padding-top: 6px;
    }

    /* ── MIDDLE COLUMN: SYLLABUS & TECHNOLOGIES ──────────────────── */
    .nc-syllabus-list {
        display: flex;
        flex-direction: column;
        gap: 10px;
        margin-bottom: 24px;
    }

    .nc-syllabus-accordion {
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        overflow: hidden;
        background: #ffffff;
        transition: border-color 0.15s ease;
    }
    .nc-syllabus-accordion:hover {
        border-color: #cbd5e1;
    }

    .nc-syllabus-header {
        padding: 14px 16px;
        background: #f8fafc;
        display: flex;
        align-items: center;
        justify-content: space-between;
        cursor: pointer;
        user-select: none;
        gap: 12px;
        transition: background 0.15s ease;
    }
    .nc-syllabus-header:hover {
        background: #f1f5f9;
    }

    .nc-syllabus-header-left {
        display: flex;
        align-items: center;
        gap: 12px;
        min-width: 0;
    }

    .nc-num-circle {
        width: 28px;
        height: 28px;
        border-radius: 50%;
        background: #fff1ee;
        color: #ff5532;
        font-size: 12px;
        font-weight: 850;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        border: 1px solid #ffd8cc;
    }

    .nc-syllabus-title-text {
        font-size: 13.5px;
        font-weight: 800;
        color: #0f172a;
        line-height: 1.3;
    }
    .nc-syllabus-meta-text {
        font-size: 11.5px;
        color: #64748b;
        margin-top: 2px;
    }

    .nc-syllabus-toggle-icon {
        font-size: 12px;
        color: #94a3b8;
        transition: transform 0.2s ease;
        flex-shrink: 0;
    }
    .nc-syllabus-accordion.open .nc-syllabus-toggle-icon {
        transform: rotate(180deg);
        color: #ff5532;
    }

    .nc-syllabus-body {
        padding: 8px 16px 14px;
        display: none;
        border-top: 1px solid #f1f5f9;
        background: #ffffff;
    }
    .nc-syllabus-accordion.open .nc-syllabus-body {
        display: block;
    }

    .nc-lesson-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 8px 0;
        border-bottom: 1px solid #f8fafc;
        font-size: 12.5px;
        color: #334155;
        gap: 10px;
    }
    .nc-lesson-row:last-child {
        border-bottom: none;
    }
    .nc-lesson-left {
        display: flex;
        align-items: center;
        gap: 8px;
        min-width: 0;
    }
    .nc-lesson-left i {
        color: #ff5532;
        font-size: 11px;
        flex-shrink: 0;
    }
    .nc-lesson-left span {
        white-space: normal;
        word-break: break-word;
    }

    /* Technologies Covered Badges */
    .nc-tech-stack-row {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(130px, 1fr));
        gap: 12px;
        margin-top: 14px;
    }

    .nc-tech-badge-card {
        background: #ffffff;
        border: 1.5px solid #edf2f7;
        border-radius: 14px;
        padding: 12px 10px;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        text-align: center;
        gap: 6px;
        box-shadow: 0 2px 8px rgba(15, 23, 42, 0.03);
        transition: all 0.22s cubic-bezier(0.16, 1, 0.3, 1);
        position: relative;
    }
    .nc-tech-badge-card:hover {
        transform: translateY(-3px);
        border-color: #ff5532;
        box-shadow: 0 10px 22px -4px rgba(255, 85, 50, 0.16);
    }
    .nc-tech-icon-box {
        width: 44px;
        height: 44px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        border: 1px solid rgba(0,0,0,0.04);
        padding: 6px;
        transition: transform 0.2s ease;
    }
    .nc-tech-badge-card:hover .nc-tech-icon-box {
        transform: scale(1.08);
    }
    .nc-tech-img {
        width: 30px;
        height: 30px;
        object-fit: contain;
        display: block;
    }
    .nc-tech-title {
        font-size: 12.5px;
        font-weight: 800;
        color: #0f172a;
        line-height: 1.25;
        margin-top: 2px;
    }
    .nc-tech-role-pill {
        font-size: 10px;
        font-weight: 750;
        padding: 2px 7px;
        border-radius: 6px;
        letter-spacing: -0.1px;
    }

    /* ── RIGHT COLUMN: PRICING & ENROLLMENT (STICKY) ─────────────── */
    .nc-sticky-sidebar {
        position: sticky;
        top: 88px;
        z-index: 10;
    }

    .nc-pricing-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 22px;
        box-shadow: 0 10px 30px -5px rgba(15, 23, 42, 0.08);
        position: relative;
    }

    .nc-best-value-badge {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        font-size: 11px;
        font-weight: 850;
        color: #b45309;
        background: #fef3c7;
        padding: 4px 10px;
        border-radius: 6px;
        margin-bottom: 12px;
        letter-spacing: 0.02em;
    }

    /* Video Preview Box */
    .nc-preview-video-box {
        position: relative;
        border-radius: 14px;
        overflow: hidden;
        cursor: pointer;
        margin-bottom: 18px;
        box-shadow: 0 6px 18px rgba(15, 23, 42, 0.12);
        background: #0f172a;
    }
    .nc-preview-video-box img {
        width: 100%;
        height: 160px;
        object-fit: cover;
        display: block;
        transition: transform 0.3s ease;
    }
    .nc-preview-video-box:hover img {
        transform: scale(1.04);
    }

    .nc-play-overlay-btn {
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        background: rgba(15, 23, 42, 0.88);
        backdrop-filter: blur(4px);
        -webkit-backdrop-filter: blur(4px);
        color: #ffffff;
        padding: 8px 16px;
        border-radius: 50px;
        font-size: 12px;
        font-weight: 800;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        border: 1px solid rgba(255, 255, 255, 0.25);
        box-shadow: 0 4px 16px rgba(0, 0, 0, 0.4);
        transition: all 0.2s ease;
        white-space: nowrap;
    }
    .nc-preview-video-box:hover .nc-play-overlay-btn {
        background: #ff5532;
        border-color: #ff8c73;
        transform: translate(-50%, -50%) scale(1.05);
    }

    /* Price Section */
    .nc-price-row {
        display: flex;
        align-items: baseline;
        gap: 10px;
        margin-bottom: 16px;
        flex-wrap: wrap;
    }
    .nc-price-current {
        font-size: 28px;
        font-weight: 900;
        color: #0f172a;
        letter-spacing: -0.03em;
    }
    .nc-price-cut {
        font-size: 15px;
        color: #94a3b8;
        text-decoration: line-through;
        font-weight: 500;
    }
    .nc-discount-pill {
        font-size: 11px;
        font-weight: 800;
        color: #ef4444;
        background: #fee2e2;
        padding: 3px 8px;
        border-radius: 6px;
    }

    /* Action Buttons */
    .nc-btn-enroll {
        width: 100%;
        min-height: 46px;
        padding: 13px;
        background: linear-gradient(135deg, #ff5532 0%, #ea580c 100%);
        color: #ffffff !important;
        border: none;
        border-radius: 12px;
        font-size: 15px;
        font-weight: 850;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        box-shadow: 0 4px 16px rgba(255, 85, 50, 0.35);
        transition: all 0.2s ease;
        margin-bottom: 10px;
        text-decoration: none;
    }
    .nc-btn-enroll:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 24px rgba(255, 85, 50, 0.45);
        color: #ffffff !important;
    }

    .nc-btn-wishlist {
        width: 100%;
        min-height: 42px;
        padding: 10px;
        background: #ffffff;
        color: #475569;
        border: 1.5px solid #e2e8f0;
        border-radius: 12px;
        font-size: 13px;
        font-weight: 750;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        transition: all 0.2s ease;
        margin-bottom: 18px;
        text-decoration: none;
    }
    .nc-btn-wishlist:hover {
        border-color: #cbd5e1;
        background: #f8fafc;
        color: #0f172a;
    }
    .nc-btn-wishlist.active {
        color: #ef4444;
        border-color: #fca5a5;
        background: #fef2f2;
    }

    /* Course Meta List */
    .nc-course-specs-list {
        border-top: 1px solid #f1f5f9;
        padding-top: 14px;
        display: flex;
        flex-direction: column;
        gap: 10px;
    }
    .nc-spec-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        font-size: 12.5px;
    }
    .nc-spec-label {
        color: #64748b;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .nc-spec-label i {
        font-size: 13px;
        color: #94a3b8;
        width: 16px;
        text-align: center;
    }
    .nc-spec-val {
        font-weight: 700;
        color: #0f172a;
    }

    /* ── BOTTOM SECTION: RELATED COURSES ─────────────────────────── */
    .nc-related-section {
        margin-top: 36px;
        padding-top: 24px;
        border-top: 1px solid #e2e8f0;
    }

    .nc-related-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 18px;
        flex-wrap: wrap;
        gap: 10px;
    }
    .nc-related-head h3 {
        font-size: 18px;
        font-weight: 850;
        color: #0f172a;
        margin: 0;
    }
    .nc-related-head a {
        font-size: 13px;
        font-weight: 750;
        color: #ff5532;
        text-decoration: none;
    }
    .nc-related-head a:hover {
        text-decoration: underline;
    }

    .nc-related-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 16px;
    }

    .nc-related-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 12px;
        display: flex;
        align-items: center;
        gap: 12px;
        text-decoration: none;
        transition: transform 0.2s ease, border-color 0.2s ease, box-shadow 0.2s ease;
    }
    .nc-related-card:hover {
        transform: translateY(-2px);
        border-color: #ff5532;
        box-shadow: 0 8px 20px rgba(15, 23, 42, 0.06);
    }
    .nc-related-thumb {
        width: 52px;
        height: 52px;
        border-radius: 10px;
        object-fit: cover;
        background: #0f172a;
        flex-shrink: 0;
    }
    .nc-related-info {
        min-width: 0;
        flex: 1;
    }
    .nc-related-title {
        font-size: 13px;
        font-weight: 800;
        color: #0f172a;
        margin: 0 0 3px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    .nc-related-rating {
        font-size: 11.5px;
        color: #f59e0b;
        font-weight: 700;
        display: flex;
        align-items: center;
        gap: 4px;
    }
    .nc-related-rating span {
        color: #94a3b8;
        font-weight: 500;
    }

    /* ── VIDEO MODAL ─────────────────────────────────────────────── */
    .nc-video-modal-backdrop {
        position: fixed;
        inset: 0;
        background: rgba(15, 23, 42, 0.85);
        backdrop-filter: blur(6px);
        -webkit-backdrop-filter: blur(6px);
        z-index: 99999;
        display: none;
        align-items: center;
        justify-content: center;
        padding: 16px;
    }
    .nc-video-modal-backdrop.active {
        display: flex;
    }
    .nc-video-modal-box {
        background: #0f172a;
        border-radius: 20px;
        overflow: hidden;
        width: 100%;
        max-width: 820px;
        border: 1px solid rgba(255, 255, 255, 0.15);
        box-shadow: 0 24px 60px rgba(0, 0, 0, 0.6);
        position: relative;
    }
    .nc-video-modal-header {
        padding: 14px 20px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        background: rgba(255, 255, 255, 0.05);
        border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        color: #ffffff;
    }
    .nc-video-modal-header h4 {
        margin: 0;
        font-size: 14px;
        font-weight: 800;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    .nc-close-video-btn {
        background: transparent;
        border: none;
        color: #94a3b8;
        font-size: 22px;
        cursor: pointer;
        padding: 4px;
        line-height: 1;
    }
    .nc-close-video-btn:hover {
        color: #ffffff;
    }

    /* ── ADVANCED RESPONSIVENESS (MOBILE, TABLET, DESKTOP) ────────── */
    @media (max-width: 1199px) {
        .nc-hero-card {
            grid-template-columns: 1fr;
            padding: 28px;
        }
        .nc-hero-visual-card {
            max-height: 280px;
        }
        .nc-main-grid {
            grid-template-columns: 1fr 1fr;
        }
        .nc-sticky-sidebar {
            grid-column: span 2;
            position: static;
        }
        .nc-related-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media (max-width: 880px) {
        .nc-hero-metrics-row {
            grid-template-columns: repeat(2, 1fr);
            gap: 14px;
        }
        .nc-main-grid {
            grid-template-columns: 1fr;
        }
        .nc-sticky-sidebar {
            grid-column: span 1;
        }
    }

    @media (max-width: 640px) {
        .nc-course-container {
            padding: 12px;
        }
        .nc-hero-card {
            padding: 18px 16px;
            border-radius: 18px;
        }
        .nc-hero-title {
            font-size: 24px;
        }
        .nc-hero-desc {
            font-size: 13px;
        }
        .nc-hero-metrics-row {
            grid-template-columns: 1fr 1fr;
            gap: 10px;
        }
        .nc-metric-icon {
            width: 32px;
            height: 32px;
            font-size: 13px;
        }
        .nc-metric-title {
            font-size: 11.5px;
        }
        .nc-metric-sub {
            font-size: 10px;
        }
        /* Mobile Hero Visual Card - Badge Auto-fit */
        .nc-hero-visual-card {
            min-height: 200px;
            max-height: 240px;
        }
        .nc-floating-badge {
            font-size: 10px;
            padding: 3px 8px;
            border-radius: 8px;
        }
        .nc-floating-badge i {
            font-size: 11px !important;
        }
        .nc-badge-node { top: 10px; left: 22%; }
        .nc-badge-react { top: 12px; left: 4%; }
        .nc-badge-html { top: 10px; right: 6%; }
        .nc-badge-css { top: 46%; right: 4%; }
        .nc-badge-js { bottom: 12px; left: 4%; }
        .nc-badge-real-projects { bottom: 10px; right: 4%; font-size: 10px; }

        .nc-features-grid-2x2, .nc-learn-checklist {
            grid-template-columns: 1fr;
            gap: 10px;
        }
        .nc-instructor-card {
            flex-direction: column;
            text-align: center;
        }
        .nc-instructor-avatar {
            margin: 0 auto;
        }
        .nc-tech-stack-row {
            justify-content: center;
        }
        .nc-related-grid {
            grid-template-columns: 1fr;
        }
        .nc-price-current {
            font-size: 24px;
        }
    }
</style>

<div class="nc-course-wrapper">
    <div class="nc-course-container">

        {{-- BREADCRUMB --}}
        <div class="nc-breadcrumb-bar">
            <a href="{{ url('/') }}"><i class="fa-solid fa-house" style="font-size:12px;"></i> Home</a>
            <span class="sep">></span>
            <a href="{{ url('/on-campus-courses') }}">Courses</a>
            <span class="sep">></span>
            <span class="current">{{ $cTitle }}</span>
        </div>

        {{-- HERO SECTION --}}
        <section class="nc-hero-card">
            <div class="nc-hero-left">
                <div class="nc-badges-row">
                    <span class="nc-pill-badge popular">
                        <i class="fa-solid fa-fire"></i> Popular
                    </span>
                    <span class="nc-pill-badge level">
                        <i class="fa-solid fa-signal"></i> {{ $cLevel }}
                    </span>
                </div>

                <h1 class="nc-hero-title">{{ $cTitle }}</h1>
                <p class="nc-hero-desc">{{ $cSubtitle }}</p>

                {{-- 4 Metric Circles --}}
                <div class="nc-hero-metrics-row">
                    <div class="nc-metric-item">
                        <div class="nc-metric-icon"><i class="fa-solid fa-play"></i></div>
                        <div class="nc-metric-text">
                            <span class="nc-metric-title">Video Lectures</span>
                            <span class="nc-metric-sub">({{ $cDurationHours }})</span>
                        </div>
                    </div>

                    <div class="nc-metric-item">
                        <div class="nc-metric-icon"><i class="fa-solid fa-laptop-code"></i></div>
                        <div class="nc-metric-text">
                            <span class="nc-metric-title">Projects</span>
                            <span class="nc-metric-sub">({{ $cProjectsCount }})</span>
                        </div>
                    </div>

                    <div class="nc-metric-item">
                        <div class="nc-metric-icon"><i class="fa-solid fa-award"></i></div>
                        <div class="nc-metric-text">
                            <span class="nc-metric-title">Certificate</span>
                            <span class="nc-metric-sub">(Completion)</span>
                        </div>
                    </div>

                    <div class="nc-metric-item">
                        <div class="nc-metric-icon"><i class="fa-regular fa-clock"></i></div>
                        <div class="nc-metric-text">
                            <span class="nc-metric-title">Lifetime Access</span>
                            <span class="nc-metric-sub">(Study at your pace)</span>
                        </div>
                    </div>
                </div>

                {{-- Rating Stars & Learners --}}
                <div class="nc-hero-rating-row">
                    <div class="nc-stars-group">
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                    </div>
                    <span>{{ $cRating }}</span>
                    <span class="nc-rating-count">({{ $cLearners }})</span>
                </div>
            </div>

            {{-- Hero Visual Card with High-Tech Workspace Photo & Floating Badges --}}
            <div class="nc-hero-visual-card">
                <img src="{{ $cHeroImg }}" alt="{{ $cTitle }}" class="nc-hero-img-main" loading="lazy">

                {{-- Luminous Floating Badges --}}
                <div class="nc-floating-badge nc-badge-node">
                    <i class="fa-brands fa-node-js" style="color:#68a063;"></i> Node.js
                </div>
                <div class="nc-floating-badge nc-badge-react">
                    <i class="fa-brands fa-react" style="color:#61dafb;"></i> React
                </div>
                <div class="nc-floating-badge nc-badge-html">
                    <i class="fa-brands fa-html5" style="color:#e34f26;"></i> HTML5
                </div>
                <div class="nc-floating-badge nc-badge-css">
                    <i class="fa-brands fa-css3-alt" style="color:#1572b6;"></i> CSS3
                </div>
                <div class="nc-floating-badge nc-badge-js">
                    <i class="fa-brands fa-js" style="color:#f7df1e;"></i> JS
                </div>
                <div class="nc-floating-badge nc-badge-real-projects">
                    <i class="fa-solid fa-wand-magic-sparkles"></i> Build Real Projects
                </div>
            </div>
        </section>

        {{-- TABS NAV BAR --}}
        <nav class="nc-tabs-nav-bar" id="courseTabsBar">
            <button type="button" class="nc-tab-btn active" data-tab-target="#tabOverview">Overview</button>
            <button type="button" class="nc-tab-btn" data-tab-target="#tabCurriculum">Curriculum</button>
            <button type="button" class="nc-tab-btn" data-tab-target="#tabInstructors">Instructors</button>
            <button type="button" class="nc-tab-btn" data-tab-target="#tabReviews">Reviews</button>
            <button type="button" class="nc-tab-btn" data-tab-target="#tabFaq">FAQ</button>
        </nav>

        {{-- MAIN 3-COLUMN GRID --}}
        <div class="nc-main-grid">

            {{-- COLUMN 1: ABOUT, HIGHLIGHTS, WHAT YOU'LL LEARN, INSTRUCTOR --}}
            <div class="nc-col-left">

                <div class="nc-panel-card" id="tabOverview">
                    <h2 class="nc-section-title accent-bar">About This Course</h2>
                    <p style="font-size:13.5px;color:#475569;line-height:1.65;margin:0 0 16px;">
                        {{ $aboutText ?? 'The Full Stack Web Development course is designed to take you from beginner to job-ready developer. You\'ll learn both frontend and backend technologies, work on real-world projects, and build a portfolio that helps you get hired or start your own freelance journey.' }}
                    </p>

                    {{-- 2x2 Feature Highlights --}}
                    <div class="nc-features-grid-2x2">
                        @foreach ($cFeatures as $f)
                            <div class="nc-feature-box">
                                <div class="nc-feature-box-icon"><i class="{{ $f['icon'] }}"></i></div>
                                <h4>{{ $f['title'] }}</h4>
                                <p>{{ $f['desc'] }}</p>
                            </div>
                        @endforeach
                    </div>

                    {{-- What You'll Learn --}}
                    <h2 class="nc-section-title accent-bar" style="margin-top:24px;">What You'll Learn</h2>
                    <div class="nc-learn-checklist">
                        @foreach ($cLearnPoints as $lp)
                            <div class="nc-checklist-item">
                                <span class="nc-check-circle"><i class="fa-solid fa-check"></i></span>
                                <span>{{ $lp }}</span>
                            </div>
                        @endforeach
                    </div>

                    {{-- Lead Instructor Card --}}
                    <div class="nc-instructor-card" id="tabInstructors" style="margin-top:24px;">
                        <img src="{{ $cInstructorAvatar }}" alt="{{ $cInstructorName }}" class="nc-instructor-avatar">
                        <div class="nc-instructor-info">
                            <h3 class="nc-instructor-name">{{ $cInstructorName }}</h3>
                            <div class="nc-instructor-role">{{ $cInstructorRole }}</div>
                            <div class="nc-instructor-rating">
                                <i class="fa-solid fa-star"></i> 4.9 <span style="color:#64748b;font-weight:500;">(800+ students)</span>
                            </div>
                            <p class="nc-instructor-bio">{{ $cInstructorBio }}</p>
                        </div>
                    </div>
                </div>

                {{-- Reviews Section (Tab Target) --}}
                <div class="nc-panel-card" id="tabReviews" style="display:none;">
                    <h2 class="nc-section-title accent-bar">Student Reviews & Ratings</h2>
                    <div style="display:flex;align-items:center;gap:18px;margin-bottom:18px;">
                        <div style="font-size:36px;font-weight:900;color:#0f172a;">4.8</div>
                        <div>
                            <div class="nc-stars-group" style="font-size:16px;">
                                <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i>
                            </div>
                            <div style="font-size:12px;color:#64748b;margin-top:2px;">Course Rating based on {{ $cLearners }}</div>
                        </div>
                    </div>
                    <div style="display:flex;flex-direction:column;gap:12px;">
                        <div style="background:#f8fafc;border:1px solid #e2e8f0;border-radius:12px;padding:12px 16px;">
                            <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:4px;">
                                <strong style="font-size:13px;color:#0f172a;">Aman Verma (MCA)</strong>
                                <span style="font-size:11px;color:#94a3b8;">2 days ago</span>
                            </div>
                            <div style="color:#f59e0b;font-size:11px;margin-bottom:4px;"><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i></div>
                            <p style="font-size:12px;color:#475569;margin:0;">The live project sessions made all the difference! Cleared full stack interviews with confidence.</p>
                        </div>
                        <div style="background:#f8fafc;border:1px solid #e2e8f0;border-radius:12px;padding:12px 16px;">
                            <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:4px;">
                                <strong style="font-size:13px;color:#0f172a;">Pooja Sharma (B.Tech)</strong>
                                <span style="font-size:11px;color:#94a3b8;">1 week ago</span>
                            </div>
                            <div style="color:#f59e0b;font-size:11px;margin-bottom:4px;"><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i></div>
                            <p style="font-size:12px;color:#475569;margin:0;">Hands-on practicals and 1-on-1 code reviews helped me build my portfolio from scratch.</p>
                        </div>
                    </div>
                </div>

                {{-- FAQ Section (Tab Target) --}}
                <div class="nc-panel-card" id="tabFaq" style="display:none;">
                    <h2 class="nc-section-title accent-bar">Frequently Asked Questions</h2>
                    <div style="display:flex;flex-direction:column;gap:10px;">
                        <details style="border:1px solid #e2e8f0;border-radius:10px;padding:12px;background:#f8fafc;" open>
                            <summary style="font-size:13px;font-weight:750;cursor:pointer;color:#0f172a;">Do I get a verified certificate?</summary>
                            <p style="font-size:12px;color:#64748b;margin:8px 0 0;">Yes, upon completing 100% of coursework and the capstone project, an official certificate with credential ID is issued.</p>
                        </details>
                        <details style="border:1px solid #e2e8f0;border-radius:10px;padding:12px;background:#f8fafc;">
                            <summary style="font-size:13px;font-weight:750;cursor:pointer;color:#0f172a;">Can beginners join this course?</summary>
                            <p style="font-size:12px;color:#64748b;margin:8px 0 0;">Yes! The curriculum starts from basic fundamentals and progresses step-by-step to advanced architecture.</p>
                        </details>
                        <details style="border:1px solid #e2e8f0;border-radius:10px;padding:12px;background:#f8fafc;">
                            <summary style="font-size:13px;font-weight:750;cursor:pointer;color:#0f172a;">Is placement assistance provided?</summary>
                            <p style="font-size:12px;color:#64748b;margin:8px 0 0;">Yes! We provide complete placement support, resume reviews, mock interviews, and direct referrals to hiring partners.</p>
                        </details>
                    </div>
                </div>

            </div>

            {{-- COLUMN 2: SYLLABUS & TECHNOLOGIES --}}
            <div class="nc-col-middle" id="tabCurriculum">

                <div class="nc-panel-card">
                    <h2 class="nc-section-title">
                        <i class="fa-solid fa-book-open" style="color:#ff5532;font-size:16px;"></i> Course Syllabus
                    </h2>

                    <div class="nc-syllabus-list">
                        @foreach ($cSyllabus as $s)
                            <div class="nc-syllabus-accordion {{ $loop->first ? 'open' : '' }}">
                                <div class="nc-syllabus-header" onclick="toggleSyllabus(this)">
                                    <div class="nc-syllabus-header-left">
                                        <div class="nc-num-circle">{{ $s['num'] }}</div>
                                        <div>
                                            <div class="nc-syllabus-title-text">{{ $s['title'] }}</div>
                                            <div class="nc-syllabus-meta-text">{{ $s['meta'] }}</div>
                                        </div>
                                    </div>
                                    <i class="fa-solid fa-chevron-down nc-syllabus-toggle-icon"></i>
                                </div>
                                <div class="nc-syllabus-body">
                                    @foreach ($s['lessons'] as $lesson)
                                        <div class="nc-lesson-row">
                                            <div class="nc-lesson-left">
                                                <i class="fa-regular fa-circle-play"></i>
                                                <span>{{ $lesson }}</span>
                                            </div>
                                            <span style="font-size:11px;color:#94a3b8;font-weight:600;">Preview</span>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endforeach
                    </div>

                    @php
                        $titleLow = strtolower($cTitle . ' ' . $cSubtitle);
                        if (str_contains($titleLow, 'data') || str_contains($titleLow, 'ai') || str_contains($titleLow, 'machine') || str_contains($titleLow, 'science')) {
                            $innerTechs = [
                                ['name' => 'Python 3', 'file' => 'python.svg', 'category' => 'Core Programming', 'accent' => '#3776AB', 'bg' => 'rgba(55,118,171,0.08)'],
                                ['name' => 'PyTorch', 'file' => 'pytorch.svg', 'category' => 'Deep Learning', 'accent' => '#EE4C2C', 'bg' => 'rgba(238,76,44,0.08)'],
                                ['name' => 'TensorFlow', 'file' => 'tensorflow.svg', 'category' => 'Neural Networks', 'accent' => '#FF6F00', 'bg' => 'rgba(255,111,0,0.08)'],
                                ['name' => 'Pandas', 'file' => 'pandas.svg', 'category' => 'Data Wrangling', 'accent' => '#150458', 'bg' => 'rgba(21,4,88,0.08)'],
                                ['name' => 'NumPy', 'file' => 'numpy.svg', 'category' => 'Matrix Computing', 'accent' => '#4D77CF', 'bg' => 'rgba(77,119,207,0.08)'],
                                ['name' => 'Scikit-Learn', 'file' => 'scikitlearn.svg', 'category' => 'ML Algorithms', 'accent' => '#F7931E', 'bg' => 'rgba(247,147,30,0.08)'],
                                ['name' => 'Jupyter', 'file' => 'jupyter.svg', 'category' => 'Notebook Labs', 'accent' => '#F37626', 'bg' => 'rgba(243,118,38,0.08)'],
                                ['name' => 'OpenCV', 'file' => 'opencv.svg', 'category' => 'Computer Vision', 'accent' => '#00A651', 'bg' => 'rgba(0,166,81,0.08)'],
                            ];
                        } elseif (str_contains($titleLow, 'design') || str_contains($titleLow, 'ui') || str_contains($titleLow, 'ux')) {
                            $innerTechs = [
                                ['name' => 'Figma', 'file' => 'figma.svg', 'category' => 'UI & Prototyping', 'accent' => '#F24E1E', 'bg' => 'rgba(242,78,30,0.08)'],
                                ['name' => 'FigJam', 'file' => 'figjam.svg', 'category' => 'User Flows', 'accent' => '#A259FF', 'bg' => 'rgba(162,89,255,0.08)'],
                                ['name' => 'Adobe XD', 'file' => 'adobexd.svg', 'category' => 'Wireframing', 'accent' => '#FF61F6', 'bg' => 'rgba(255,97,246,0.08)'],
                                ['name' => 'Miro', 'file' => 'miro.svg', 'category' => 'Sprint Mapping', 'accent' => '#D97706', 'bg' => 'rgba(255,208,47,0.12)'],
                                ['name' => 'Design Systems', 'file' => 'designsystems.svg', 'category' => 'UI Tokens', 'accent' => '#6366F1', 'bg' => 'rgba(99,102,241,0.08)'],
                                ['name' => 'Notion', 'file' => 'notion.svg', 'category' => 'UX Docs', 'accent' => '#181818', 'bg' => 'rgba(0,0,0,0.06)'],
                                ['name' => 'Photoshop', 'file' => 'photoshop.svg', 'category' => 'Visual Asset Prep', 'accent' => '#31A8FF', 'bg' => 'rgba(49,168,255,0.08)'],
                                ['name' => 'Illustrator', 'file' => 'illustrator.svg', 'category' => 'Vector Graphics', 'accent' => '#FF9A00', 'bg' => 'rgba(255,154,0,0.08)'],
                            ];
                        } elseif (str_contains($titleLow, 'cyber') || str_contains($titleLow, 'security') || str_contains($titleLow, 'hack')) {
                            $innerTechs = [
                                ['name' => 'Kali Linux', 'file' => 'kalilinux.svg', 'category' => 'Penetration Testing OS', 'accent' => '#557C94', 'bg' => 'rgba(85,124,148,0.08)'],
                                ['name' => 'Wireshark', 'file' => 'wireshark.svg', 'category' => 'Packet Sniffing', 'accent' => '#1679A7', 'bg' => 'rgba(22,121,167,0.08)'],
                                ['name' => 'Burp Suite', 'file' => 'burpsuite.svg', 'category' => 'Web App Security', 'accent' => '#FF6633', 'bg' => 'rgba(255,102,51,0.08)'],
                                ['name' => 'Nmap', 'file' => 'nmap.svg', 'category' => 'Network Port Scanning', 'accent' => '#10B981', 'bg' => 'rgba(16,185,129,0.08)'],
                                ['name' => 'Metasploit', 'file' => 'metasploit.svg', 'category' => 'Exploit Framework', 'accent' => '#2478BA', 'bg' => 'rgba(36,120,186,0.08)'],
                                ['name' => 'OWASP Top 10', 'file' => 'owasp.svg', 'category' => 'Vulnerability Defense', 'accent' => '#0284C7', 'bg' => 'rgba(2,132,199,0.08)'],
                                ['name' => 'Cryptography', 'file' => 'cryptography.svg', 'category' => 'Encryption & Ciphers', 'accent' => '#8B5CF6', 'bg' => 'rgba(139,92,246,0.08)'],
                                ['name' => 'Ethical Labs', 'file' => 'ethicalhacking.svg', 'category' => 'Hands-on Red Teaming', 'accent' => '#EF4444', 'bg' => 'rgba(239,68,68,0.08)'],
                            ];
                        } elseif (str_contains($titleLow, 'cloud') || str_contains($titleLow, 'devops')) {
                            $innerTechs = [
                                ['name' => 'AWS Cloud', 'file' => 'aws.svg', 'category' => 'Cloud Platform', 'accent' => '#FF9900', 'bg' => 'rgba(255,153,0,0.08)'],
                                ['name' => 'Docker', 'file' => 'docker.svg', 'category' => 'Containers & Images', 'accent' => '#2496ED', 'bg' => 'rgba(36,150,237,0.08)'],
                                ['name' => 'Kubernetes', 'file' => 'kubernetes.svg', 'category' => 'Cluster Orchestration', 'accent' => '#326CE5', 'bg' => 'rgba(50,108,229,0.08)'],
                                ['name' => 'Terraform', 'file' => 'terraform.svg', 'category' => 'Infrastructure as Code', 'accent' => '#7B42BC', 'bg' => 'rgba(123,66,188,0.08)'],
                                ['name' => 'GitHub Actions', 'file' => 'githubactions.svg', 'category' => 'Automated CI/CD', 'accent' => '#2088FF', 'bg' => 'rgba(32,136,255,0.08)'],
                                ['name' => 'Linux / Bash', 'file' => 'linux.svg', 'category' => 'Server Administration', 'accent' => '#181818', 'bg' => 'rgba(0,0,0,0.06)'],
                                ['name' => 'Nginx', 'file' => 'nginx.svg', 'category' => 'Reverse Proxy & Gateway', 'accent' => '#009639', 'bg' => 'rgba(0,150,57,0.08)'],
                                ['name' => 'Prometheus', 'file' => 'prometheus.svg', 'category' => 'Metrics Observability', 'accent' => '#E6522C', 'bg' => 'rgba(230,82,44,0.08)'],
                            ];
                        } elseif (str_contains($titleLow, 'marketing') || str_contains($titleLow, 'digital')) {
                            $innerTechs = [
                                ['name' => 'Google Ads', 'file' => 'googleads.svg', 'category' => 'Search & PPC Campaigns', 'accent' => '#4285F4', 'bg' => 'rgba(66,133,244,0.08)'],
                                ['name' => 'Meta Ads', 'file' => 'metaads.svg', 'category' => 'FB & IG Performance', 'accent' => '#0081FB', 'bg' => 'rgba(0,129,251,0.08)'],
                                ['name' => 'Google Analytics 4', 'file' => 'ga4.svg', 'category' => 'Conversion Attribution', 'accent' => '#F9AB00', 'bg' => 'rgba(249,171,0,0.08)'],
                                ['name' => 'Semrush', 'file' => 'semrush.svg', 'category' => 'Competitor & Keyword SEO', 'accent' => '#FF642D', 'bg' => 'rgba(255,100,45,0.08)'],
                                ['name' => 'Search Console', 'file' => 'searchconsole.svg', 'category' => 'SERP Optimization', 'accent' => '#00897B', 'bg' => 'rgba(0,137,123,0.08)'],
                                ['name' => 'HubSpot', 'file' => 'hubspot.svg', 'category' => 'Inbound Funnel & CRM', 'accent' => '#FF7A59', 'bg' => 'rgba(255,122,89,0.08)'],
                                ['name' => 'Mailchimp', 'file' => 'mailchimp.svg', 'category' => 'Email Automation', 'accent' => '#D97706', 'bg' => 'rgba(255,224,27,0.12)'],
                                ['name' => 'Canva Pro', 'file' => 'canva.svg', 'category' => 'High-CTR Ad Creatives', 'accent' => '#00C4CC', 'bg' => 'rgba(0,196,204,0.08)'],
                            ];
                        } else {
                            $innerTechs = [
                                ['name' => 'React 19', 'file' => 'react.svg', 'category' => 'Frontend UI Library', 'accent' => '#61DAFB', 'bg' => 'rgba(97,218,251,0.08)'],
                                ['name' => 'Next.js', 'file' => 'nextjs.svg', 'category' => 'Full Stack SSR & App Router', 'accent' => '#000000', 'bg' => 'rgba(0,0,0,0.06)'],
                                ['name' => 'TypeScript', 'file' => 'typescript.svg', 'category' => 'Type-Safe Architecture', 'accent' => '#3178C6', 'bg' => 'rgba(49,120,198,0.08)'],
                                ['name' => 'Node.js', 'file' => 'nodejs.svg', 'category' => 'Backend Runtime Environment', 'accent' => '#339933', 'bg' => 'rgba(51,153,51,0.08)'],
                                ['name' => 'Express.js', 'file' => 'express.svg', 'category' => 'REST APIs & Middleware', 'accent' => '#181818', 'bg' => 'rgba(24,24,24,0.06)'],
                                ['name' => 'MongoDB', 'file' => 'mongodb.svg', 'category' => 'NoSQL Document Store', 'accent' => '#47A248', 'bg' => 'rgba(71,162,72,0.08)'],
                                ['name' => 'PostgreSQL', 'file' => 'postgresql.svg', 'category' => 'Relational Database SQL', 'accent' => '#336791', 'bg' => 'rgba(51,103,145,0.08)'],
                                ['name' => 'Tailwind CSS', 'file' => 'tailwind.svg', 'category' => 'Modern Utility-First UI', 'accent' => '#38BDF8', 'bg' => 'rgba(56,189,248,0.08)'],
                            ];
                        }
                    @endphp

                    {{-- Technologies Covered with Actual Images --}}
                    <div style="margin-top: 32px; padding-top: 24px; border-top: 1px solid #f1f5f9;">
                        <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 16px; flex-wrap: wrap; gap: 8px;">
                            <div>
                                <h2 class="nc-section-title" style="margin: 0; font-size: 19px;">Technologies &amp; Tools Covered</h2>
                                <p style="font-size: 13px; color: #64748b; margin: 4px 0 0;">Hands-on training with industry-standard frameworks, libraries and production tools.</p>
                            </div>
                            <span style="font-size: 11px; font-weight: 800; color: #ff5532; background: #fff1ee; padding: 4px 10px; border-radius: 20px; border: 1px solid rgba(255,85,50,0.2);">
                                {{ count($innerTechs) }} Tools Included
                            </span>
                        </div>

                        <div class="nc-tech-stack-row">
                            @foreach ($innerTechs as $tool)
                                <div class="nc-tech-badge-card" title="{{ $tool['name'] }} &bull; {{ $tool['category'] }}">
                                    <div class="nc-tech-icon-box" style="background: {{ $tool['bg'] }}; border-color: {{ $tool['accent'] }}33;">
                                        <img src="{{ asset('images/tech/' . $tool['file']) }}" alt="{{ $tool['name'] }}" class="nc-tech-img" loading="lazy">
                                    </div>
                                    <span class="nc-tech-title">{{ $tool['name'] }}</span>
                                    <span class="nc-tech-role-pill" style="color: {{ $tool['accent'] }}; background: {{ $tool['bg'] }};">
                                        {{ $tool['category'] }}
                                    </span>
                                </div>
                            @endforeach
                        </div>
                    </div>

                </div>

            </div>

            {{-- COLUMN 3: STICKY PRICING & ENROLLMENT CARD --}}
            <div class="nc-sticky-sidebar">
                <div class="nc-pricing-card">

                    <span class="nc-best-value-badge">
                        <i class="fa-solid fa-crown"></i> Best Value
                    </span>

                    {{-- Video Preview Thumbnail with Play Button --}}
                    <div class="nc-preview-video-box" onclick="openPreviewModal()">
                        <img src="{{ $cVideoPreviewImg }}" alt="Course Video Preview" loading="lazy">
                        <div class="nc-play-overlay-btn">
                            <i class="fa-solid fa-play"></i> Preview Course
                        </div>
                    </div>

                    {{-- Price Display --}}
                    <div class="nc-price-row">
                        <div class="nc-price-current">₹{{ $cPrice }}</div>
                        <div class="nc-price-cut">₹{{ $cOriginalPrice }}</div>
                        <span class="nc-discount-pill">{{ $cDiscount }}</span>
                    </div>

                    {{-- Enroll Now Button --}}
                    <a href="{{ $cEnrollUrl }}" class="nc-btn-enroll">
                        <i class="fa-solid fa-cart-shopping"></i> Enroll Now
                    </a>

                    {{-- Demo / Inquiry Button --}}
                    <a href="javascript:void(0)" onclick="if(typeof openBox==='function') openBox(); else alert('Please contact our academic advisors at +91-9816732055');" class="nc-btn-wishlist" style="margin-bottom:8px;font-weight:750;color:#ff5532;border-color:#ffd8cc;background:#fff5f2;">
                        <i class="fa-solid fa-calendar-check"></i> Book Free Demo Class
                    </a>

                    {{-- Wishlist Button --}}
                    <button type="button" class="nc-btn-wishlist" id="btnWishlist" onclick="toggleWishlist(this)">
                        <i class="fa-regular fa-heart"></i> Add to Wishlist
                    </button>

                    {{-- Course Specs List --}}
                    <div class="nc-course-specs-list">
                        <div class="nc-spec-row">
                            <span class="nc-spec-label"><i class="fa-regular fa-clock"></i> Course Duration</span>
                            <span class="nc-spec-val">{{ $cDurationHours }}</span>
                        </div>

                        <div class="nc-spec-row">
                            <span class="nc-spec-label"><i class="fa-solid fa-globe"></i> Language</span>
                            <span class="nc-spec-val">Hindi / English</span>
                        </div>

                        <div class="nc-spec-row">
                            <span class="nc-spec-label"><i class="fa-solid fa-signal"></i> Level</span>
                            <span class="nc-spec-val">{{ $cLevel }}</span>
                        </div>

                        <div class="nc-spec-row">
                            <span class="nc-spec-label"><i class="fa-solid fa-house"></i> Access</span>
                            <span class="nc-spec-val">Lifetime</span>
                        </div>
                    </div>

                </div>
            </div>

        </div>

        {{-- RELATED COURSES --}}
        <section class="nc-related-section">
            <div class="nc-related-head">
                <h3>Related Courses</h3>
                <a href="{{ url('/on-campus-courses') }}">View All →</a>
            </div>

            <div class="nc-related-grid">
                @foreach ($cRelated as $item)
                    <a href="{{ $item['url'] }}" class="nc-related-card">
                        <div class="nc-related-thumb" style="background:{{ $item['bg'] }};display:flex;align-items:center;justify-content:center;color:#ffffff;font-size:20px;font-weight:900;">
                            {{ $item['icon'] }}
                        </div>
                        <div class="nc-related-info">
                            <h4 class="nc-related-title">{{ $item['title'] }}</h4>
                            <div class="nc-related-rating">
                                <i class="fa-solid fa-star"></i> {{ $item['rating'] }} <span>({{ $item['count'] }})</span>
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>
        </section>

    </div>
</div>

{{-- VIDEO PREVIEW MODAL --}}
<div class="nc-video-modal-backdrop" id="videoPreviewModal" onclick="closePreviewModal(event)">
    <div class="nc-video-modal-box" onclick="event.stopPropagation()">
        <div class="nc-video-modal-header">
            <h4><i class="fa-solid fa-play" style="color:#ff5532;margin-right:8px;"></i> Course Preview: {{ $cTitle }}</h4>
            <button type="button" class="nc-close-video-btn" onclick="closePreviewModal()">&times;</button>
        </div>
        <div style="position:relative;padding-bottom:56.25%;height:0;background:#000;">
            <iframe id="previewVideoIframe" style="position:absolute;top:0;left:0;width:100%;height:100%;border:0;" src="https://www.youtube.com/embed/dQw4w9WgXcQ?autoplay=0" title="Course Preview Video" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
        </div>
        <div style="padding:14px 20px;background:#0f172a;display:flex;align-items:center;justify-content:space-between;border-top:1px solid rgba(255,255,255,0.1);flex-wrap:wrap;gap:10px;">
            <div style="font-size:12.5px;color:#94a3b8;">
                Includes {{ $cDurationHours }} video, {{ $cProjectsCount }}, and full code repository downloads.
            </div>
            <a href="{{ $cEnrollUrl }}" style="padding:8px 18px;font-size:13px;border-radius:6px;background:linear-gradient(135deg, #ff5532, #ea580c);color:#fff;font-weight:750;text-decoration:none;">
                Enroll Now →
            </a>
        </div>
    </div>
</div>

<script>
    // Tab Switching
    document.querySelectorAll('.nc-tab-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            document.querySelectorAll('.nc-tab-btn').forEach(b => b.classList.remove('active'));
            this.classList.add('active');
            const target = this.getAttribute('data-tab-target');

            if (target === '#tabOverview') {
                const el = document.getElementById('tabOverview');
                if (el) { el.style.display = 'block'; el.scrollIntoView({ behavior: 'smooth', block: 'start' }); }
                const rev = document.getElementById('tabReviews'); if (rev) rev.style.display = 'none';
                const faq = document.getElementById('tabFaq'); if (faq) faq.style.display = 'none';
            } else if (target === '#tabCurriculum') {
                const el = document.getElementById('tabCurriculum');
                if (el) el.scrollIntoView({ behavior: 'smooth', block: 'start' });
            } else if (target === '#tabInstructors') {
                const el = document.getElementById('tabOverview');
                if (el) el.style.display = 'block';
                const inst = document.getElementById('tabInstructors');
                if (inst) inst.scrollIntoView({ behavior: 'smooth', block: 'center' });
            } else if (target === '#tabReviews') {
                const el = document.getElementById('tabOverview'); if (el) el.style.display = 'none';
                const rev = document.getElementById('tabReviews');
                if (rev) { rev.style.display = 'block'; rev.scrollIntoView({ behavior: 'smooth', block: 'start' }); }
                const faq = document.getElementById('tabFaq'); if (faq) faq.style.display = 'none';
            } else if (target === '#tabFaq') {
                const el = document.getElementById('tabOverview'); if (el) el.style.display = 'none';
                const rev = document.getElementById('tabReviews'); if (rev) rev.style.display = 'none';
                const faq = document.getElementById('tabFaq');
                if (faq) { faq.style.display = 'block'; faq.scrollIntoView({ behavior: 'smooth', block: 'start' }); }
            }
        });
    });

    // Syllabus Accordion Toggle
    function toggleSyllabus(header) {
        const accordion = header.closest('.nc-syllabus-accordion');
        if (accordion) accordion.classList.toggle('open');
    }

    // Wishlist Toggle
    function toggleWishlist(btn) {
        btn.classList.toggle('active');
        if (btn.classList.contains('active')) {
            btn.innerHTML = '<i class="fa-solid fa-heart" style="color:#ef4444;"></i> Added to Wishlist';
            alert('Course added to your wishlist!');
        } else {
            btn.innerHTML = '<i class="fa-regular fa-heart"></i> Add to Wishlist';
        }
    }

    // Video Preview Modal
    function openPreviewModal() {
        const modal = document.getElementById('videoPreviewModal');
        if (modal) modal.classList.add('active');
    }
    function closePreviewModal(e) {
        const modal = document.getElementById('videoPreviewModal');
        if (!modal) return;
        if (!e || e.target.id === 'videoPreviewModal' || e.target.classList.contains('nc-close-video-btn')) {
            modal.classList.remove('active');
            const iframe = document.getElementById('previewVideoIframe');
            if (iframe) iframe.src = iframe.src;
        }
    }
</script>
