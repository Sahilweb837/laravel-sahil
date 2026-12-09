@php
    $authUser = null;
    if (auth()->check()) {
        $authUser = [
            'name' => auth()->user()->name,
            'email' => auth()->user()->email,
            'role' => auth()->user()->role ?? 'student',
            'phone' => auth()->user()->phone ?? '',
        ];
    } elseif (!empty($_COOKIE['lms_user'])) {
        try {
            $raw = base64_decode($_COOKIE['lms_user']);
            $decoded = json_decode($raw, true);
            if (!empty($decoded) && !empty($decoded['name'])) {
                $authUser = $decoded;
            }
        } catch (\Throwable $e) {}
    } elseif (!empty($_COOKIE['lms_auth_user'])) {
        try {
            $raw = base64_decode($_COOKIE['lms_auth_user']);
            $decoded = json_decode($raw, true);
            if (!empty($decoded) && !empty($decoded['name'])) {
                $authUser = $decoded;
            }
        } catch (\Throwable $e) {}
    }
@endphp

<!-- ========================================================
     NETCODER SPLIT-SCREEN ANIMATED MENU DRAWER
     Matching exact uploaded design (media_1793868147538_08927115.png)
     Left: White UI Navigation | Right: Solid Orange Contact Panel
     ======================================================== -->
<div class="split-drawer-overlay" id="sideOverlay" aria-hidden="true"></div>

<aside class="split-menu-drawer side-menu" id="mobileMenu" role="dialog" aria-modal="true" aria-label="Navigation Menu">
    
    <!-- ====================================================
         LEFT SIDE: CRISP WHITE NAVIGATION COLUMN (~56% WIDTH)
         ==================================================== -->
    <div class="split-left-col">
        
        <!-- BRAND LOGO -->
        <div class="split-brand-row">
            <a href="{{ url('/') }}" class="split-brand-link" title="Netcoder Technology">
                <img height="1129" width="2534" src="{{ asset('images/logo.webp') }}"
                     alt="Netcoder Technology" 
                     class="split-brand-logo" 
                     onerror="this.src='{{ asset('images/header-logo.svg') }}';">
            </a>
        </div>

        <!-- MAIN NAVIGATION LINKS (Matches Header: Scholarship, On-Campus, Online, Services, Blogs, Refer & Earn, Talk) -->
        <nav class="split-nav-links">
            
            <!-- 1. SCHOLARSHIP (DIRECT LINK) -->
            <a href="{{ route('scholarship.test') }}" class="split-nav-item {{ request()->is('scholarship*') ? 'active-link' : '' }}" style="gap: 8px;">
                <span style="color: #FF5532; font-weight: 600;">Scholarship</span>
                <span class="split-badge-num" style="background:#FF5532; color:#FFFFFF; font-size: 11px;">Up to 30% Off</span>
            </a>

            <!-- 2. ON-CAMPUS COURSES ACCORDION -->
            <div class="split-nav-dropdown" id="splitOnCampusDrop">
                <div class="split-nav-item split-dropdown-toggle" id="splitOnCampusToggle" role="button" tabindex="0">
                    <span style="display: inline-flex; align-items: center; gap: 8px;">
                        <span>On-Campus</span>
                        <span class="split-badge-num">26+ Courses</span>
                    </span>
                    <i class="fa-solid fa-chevron-down split-drop-chevron"></i>
                </div>

                <div class="split-education-card" id="splitOnCampusCard" style="display: none;">
                    <!-- Group A: Web & Software -->
                    <div class="split-edu-group">
                        <div class="split-edu-header" id="toggleWebSub" role="button" tabindex="0">
                            <strong>Web &amp; Software Development</strong>
                            <span class="split-badge-num">6 Courses</span>
                        </div>
                        <div class="split-edu-sublist open" id="webSublist">
                            <a href="{{ url('/fullstack-web-development') }}">Full Stack Development</a>
                            <a href="{{ url('/mern-stack') }}">MERN Stack</a>
                            <a href="{{ url('/mean-stack') }}">MEAN Stack</a>
                            <a href="{{ url('/php-training') }}">PHP &amp; Laravel</a>
                            <a href="{{ url('/web-development') }}">Web Development</a>
                            <a href="{{ url('/wordpress') }}">WordPress</a>
                        </div>
                    </div>

                    <!-- Group B: Data & Security -->
                    <div class="split-edu-group">
                        <div class="split-edu-header" id="toggleDataSub" role="button" tabindex="0">
                            <strong>Data Science &amp; Cyber Security</strong>
                            <span class="split-badge-num">6 Courses</span>
                        </div>
                        <div class="split-edu-sublist" id="dataSublist">
                            <a href="{{ url('/data-science-machine-learning') }}">Data Science &amp; AI / ML</a>
                            <a href="{{ url('/data-analytics') }}">Data Analytics</a>
                            <a href="{{ url('/business-analytics') }}">Business Analytics</a>
                            <a href="{{ url('/cyber-security') }}">Cyber Security Master</a>
                            <a href="{{ url('/ethical-hacking') }}">Ethical Hacking</a>
                            <a href="{{ url('/software-engineering') }}">Python Software Eng.</a>
                        </div>
                    </div>

                    <!-- Group C: Design & Multimedia -->
                    <div class="split-edu-group">
                        <div class="split-edu-header" id="toggleDesignSub" role="button" tabindex="0">
                            <strong>Design &amp; Multimedia</strong>
                            <span class="split-badge-num">6 Courses</span>
                        </div>
                        <div class="split-edu-sublist" id="designSublist">
                            <a href="{{ url('/ui-ux') }}">UI &amp; UX Design</a>
                            <a href="{{ url('/foundation-graphic') }}">Graphic Designing</a>
                            <a href="{{ url('/animation') }}">2D / 3D Animation</a>
                            <a href="{{ url('/motion-graphics') }}">Motion Graphics</a>
                            <a href="{{ url('/autocad') }}">AutoCAD Design</a>
                            <a href="{{ url('/digital-content-creator') }}">Digital Content Creator</a>
                        </div>
                    </div>

                    <!-- Group D: Industrial Training -->
                    <a href="{{ url('/industrial-training') }}" class="split-edu-link split-edu-direct">
                        <strong>Industrial Training (6W / 6M)</strong>
                        <span>Major Industrial Live Projects &amp; Placement Support</span>
                    </a>

                    <div style="padding-top: 6px;">
                        <a href="{{ route('courses') }}" style="font-size: 13px; font-weight: 700; color: #FF5532; text-decoration: none;">
                            Browse All 26+ On-Campus Courses &rarr;
                        </a>
                    </div>
                </div>
            </div>

            <!-- 3. ONLINE COURSES ACCORDION -->
            <div class="split-nav-dropdown" id="splitOnlineDrop">
                <div class="split-nav-item split-dropdown-toggle" id="splitOnlineToggle" role="button" tabindex="0">
                    <span style="display: inline-flex; align-items: center; gap: 8px;">
                        <span>Online</span>
                        <span class="split-badge-num" style="background:#EFF6FF; color:#2563EB;">Live Bootcamps</span>
                    </span>
                    <i class="fa-solid fa-chevron-down split-drop-chevron"></i>
                </div>

                <div class="split-education-card" id="splitOnlineCard" style="display: none;">
                    <a href="{{ url('/web-app-online') }}" class="split-sublink-highlight">
                        <i class="fa-solid fa-laptop-code" style="color:#2563EB; width:18px;"></i>
                        <div>
                            <strong>Full Stack &amp; App Online</strong>
                            <small style="display:block; color:#64748B; font-size:11px;">Live mentor-led classes with real-time projects</small>
                        </div>
                        <span class="split-subtag-pill live" style="margin-left:auto;">Live</span>
                    </a>
                    <a href="{{ url('/data-science-online') }}" class="split-sublink-highlight">
                        <i class="fa-solid fa-brain" style="color:#2563EB; width:18px;"></i>
                        <div>
                            <strong>Data Science &amp; AI Online</strong>
                            <small style="display:block; color:#64748B; font-size:11px;">Python, ML, Deep Learning &amp; LLMs</small>
                        </div>
                        <span class="split-subtag-pill live" style="margin-left:auto;">Live</span>
                    </a>
                    <a href="{{ url('/digital-marketing-online') }}" class="split-sublink-highlight">
                        <i class="fa-solid fa-chart-line" style="color:#2563EB; width:18px;"></i>
                        <div>
                            <strong>Digital Marketing Online</strong>
                            <small style="display:block; color:#64748B; font-size:11px;">SEO, Performance Ads &amp; Analytics</small>
                        </div>
                        <span class="split-subtag-pill live" style="margin-left:auto;">Live</span>
                    </a>
                    <a href="{{ url('/ethical-hacking-online') }}" class="split-sublink-highlight">
                        <i class="fa-solid fa-shield-halved" style="color:#2563EB; width:18px;"></i>
                        <div>
                            <strong>Ethical Hacking Online</strong>
                            <small style="display:block; color:#64748B; font-size:11px;">Network Defense &amp; Penetration Testing</small>
                        </div>
                        <span class="split-subtag-pill live" style="margin-left:auto;">Live</span>
                    </a>
                    <div style="padding-top: 6px;">
                        <a href="{{ route('online-courses') }}" style="font-size: 13px; font-weight: 700; color: #2563EB; text-decoration: none;">
                            Explore All Online Courses &rarr;
                        </a>
                    </div>
                </div>
            </div>

            <!-- 4. SERVICES ACCORDION -->
            <div class="split-nav-dropdown" id="splitServicesDrop">
                <div class="split-nav-item split-dropdown-toggle" id="splitServicesToggle" role="button" tabindex="0">
                    <span>Services</span>
                    <i class="fa-solid fa-chevron-down split-drop-chevron"></i>
                </div>
                <div class="split-services-card" id="splitServicesCard">
                    <a href="{{ route('services') }}#expertise-design" class="split-service-link">
                        <strong>Brand &amp; UI/UX Design</strong>
                        <small>Visual identity, web apps &amp; design systems</small>
                    </a>
                    <a href="{{ route('services') }}#expertise-development" class="split-service-link">
                        <strong>Web &amp; Software Development</strong>
                        <small>Custom web platforms, portals &amp; APIs</small>
                    </a>
                    <a href="{{ route('services') }}#expertise-marketing" class="split-service-link">
                        <strong>Digital Marketing &amp; SEO</strong>
                        <small>Targeted organic search, ads &amp; high ROI leads</small>
                    </a>
                    <div style="padding-top: 4px;">
                        <a href="{{ route('services') }}" style="font-size: 12.5px; font-weight: 700; color: #FF5532; text-decoration: none;">
                            Explore All IT Services &rarr;
                        </a>
                    </div>
                </div>
            </div>

            <!-- 5. BLOGS -->
            <a href="{{ url('/blog') }}" class="split-nav-item {{ request()->is('blog*') ? 'active-link' : '' }}">
                <span>Blogs</span>
            </a>


            <!-- 7. TALK TO EXPERT DIRECT ACTION (MATCHES SCREENSHOT) -->
            <div class="split-talk-card">
                <div class="split-talk-header">
                    <div class="split-talk-icon">
                        <i class="fa-solid fa-headset"></i>
                    </div>
                    <div>
                        <strong style="display:block; font-size:14px; color:#18181B;">Talk to Academic Expert</strong>
                        <small style="color:#64748B; font-size:11.5px;">Get 1-on-1 career guidance &amp; course advice</small>
                    </div>
                </div>
                <div class="split-talk-actions">
                    <a href="tel:+919816732055" class="split-talk-btn">
                        <i class="fa-solid fa-phone"></i>
                        <span>+91 9816732055</span>
                    </a>
                    <a href="javascript:void(0)" onclick="window.closeSplitMenu(); if(typeof window.openAdvisorModal==='function') window.openAdvisorModal();" class="split-talk-btn secondary">
                        <i class="fa-solid fa-calendar-check"></i>
                        <span>Book Demo</span>
                    </a>
                </div>
            </div>

            <!-- 8. HOME & WHO WE ARE SHORTCUTS -->
            <div style="display: flex; gap: 16px; margin-top: 4px; padding-top: 12px; border-top: 1px solid #F1F5F9;">
                <a href="{{ url('/') }}" style="font-size: 13px; font-weight: 700; color: #64748B; text-decoration: none;">Home</a>
                <span style="color: #CBD5E1;">&bull;</span>
                <a href="{{ url('/about') }}" style="font-size: 13px; font-weight: 700; color: #64748B; text-decoration: none;">Who We Are</a>
                <span style="color: #CBD5E1;">&bull;</span>
                <a href="{{ url('/contact') }}" style="font-size: 13px; font-weight: 700; color: #64748B; text-decoration: none;">Contact</a>
            </div>
        </nav>

        <!-- AUTH / LOGIN BOTTOM BAR -->
        <div class="split-auth-bottom">
            @if(!empty($authUser))
                <div class="split-user-pill">
                    <div class="split-user-avatar">
                        {{ strtoupper(substr($authUser['name'] ?? 'U', 0, 1)) }}
                    </div>
                    <div class="split-user-meta">
                        <span class="split-user-name">{{ $authUser['name'] ?? 'Student' }}</span>
                        <span class="split-user-role">Account Active</span>
                    </div>
                    <a href="{{ route('lms.dashboard') }}" class="split-dash-cta">
                        Dashboard
                    </a>
                    <a href="{{ route('lms.cohorts') }}" class="split-quick-cta" title="Peer Cohorts">
                        <i class="fa-solid fa-users"></i> Cohorts
                    </a>
                    <a href="{{ route('lms.section', ['section' => 'masterclasses']) }}" class="split-quick-cta" title="Live Masterclasses">
                        <i class="fa-solid fa-satellite-dish"></i> Masterclass
                    </a>
                    <a href="javascript:void(0)" class="split-signout-btn app-logout-trigger" title="Sign Out">
                        Sign Out
                    </a>
                </div>
            @else
                <div class="split-auth-guest-wrap">
                    <a href="{{ route('login') }}" class="split-login-cta">
                        <i class="fa-regular fa-user"></i>
                        <span>Login</span>
                    </a>
                    <a href="{{ route('register') }}" class="split-signup-cta">
                        <i class="fa-solid fa-user-plus"></i>
                        <span>Sign Up</span>
                    </a>
                </div>
            @endif
        </div>
    </div>

    <!-- ====================================================
         RIGHT SIDE: SOLID ORANGE CONTACT PANEL (~44% WIDTH)
         ==================================================== -->
    <div class="split-right-col">
        
        <!-- CLOSE BUTTON [X] TOP RIGHT -->
        <button type="button" class="split-close-btn" id="closeMenu" aria-label="Close Navigation Menu">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                <line x1="18" y1="6" x2="6" y2="18"></line>
                <line x1="6" y1="6" x2="18" y2="18"></line>
            </svg>
        </button>

        <!-- VERTICAL CONTACT CARDS STACK -->
        <div class="split-contact-stack">
            
            <!-- 1. OFFICE CARD -->
            <div class="split-info-card">
                <div class="split-icon-circle">
                    <i class="fa-solid fa-location-dot"></i>
                </div>
                <div class="split-info-text">
                    <h4 class="split-info-heading">Office</h4>
                    <div class="split-info-lead">Dharamshala, Himachal Pradesh</div>
                    <p class="split-info-sub">Near Govt. ITI , Above Gramin Bank Dari,<br>Dharamshala (176057)</p>
                </div>
            </div>

            <!-- 2. PHONE CARD -->
            <div class="split-info-card">
                <div class="split-icon-circle">
                    <i class="fa-solid fa-mobile-screen"></i>
                </div>
                <div class="split-info-text">
                    <h4 class="split-info-heading">Phone</h4>
                    <div class="split-info-lead">
                        <a href="tel:+919816732055" class="split-info-link">+91 9816732055</a>, 
                        <a href="tel:+917590832055" class="split-info-link">7590832055</a>
                    </div>
                    <p class="split-info-sub">Mon To Sat 10 Am To 5 Pm</p>
                </div>
            </div>

            <!-- 3. CHAT TO US CARD -->
            <div class="split-info-card">
                <div class="split-icon-circle">
                    <i class="fa-solid fa-envelope"></i>
                </div>
                <div class="split-info-text">
                    <h4 class="split-info-heading">Chat To Us</h4>
                    <div class="split-info-lead">
                        <a href="mailto:info@netcoder.in" class="split-info-link">info@netcoder.in</a>
                    </div>
                    <p class="split-info-sub">Send Us Your Query Anytime!</p>
                </div>
            </div>

        </div>

        <!-- BOTTOM SOCIAL LINKS (ROUNDED SQUARE ICONS) -->
        <div class="split-social-row">
            <a href="https://www.facebook.com/" target="_blank" rel="noopener" class="split-social-box" aria-label="Facebook">
                <i class="fa-brands fa-facebook-f"></i>
            </a>
            <a href="https://www.instagram.com/" target="_blank" rel="noopener" class="split-social-box" aria-label="Instagram">
                <i class="fa-brands fa-instagram"></i>
            </a>
            <a href="https://www.youtube.com/" target="_blank" rel="noopener" class="split-social-box" aria-label="YouTube">
                <i class="fa-brands fa-youtube"></i>
            </a>
        </div>

    </div>

</aside>

<!-- ========================================================
     SPLIT-SCREEN DRAWER STYLES & INTERACTION SCRIPT
     ======================================================== -->
<style>
/* 1. Backdrop Overlay */
.split-drawer-overlay {
    position: fixed;
    inset: 0;
    width: 100vw;
    height: 100vh;
    background: rgba(15, 23, 42, 0.55);
    backdrop-filter: blur(4px);
    -webkit-backdrop-filter: blur(4px);
    z-index: 99998;
    opacity: 0;
    visibility: hidden;
    transition: opacity 0.35s ease, visibility 0.35s ease;
}
.split-drawer-overlay.active {
    opacity: 1;
    visibility: visible;
}

/* 2. Main Full-Screen Split Drawer */
.split-menu-drawer {
    position: fixed;
    top: 0;
    right: 0;
    width: 100vw;
    height: 100vh;
    z-index: 99999;
    display: flex;
    overflow: hidden;
    transform: translateX(100%);
    visibility: hidden;
    transition: transform 0.42s cubic-bezier(0.16, 1, 0.3, 1), visibility 0.42s ease;
    box-shadow: -20px 0 60px rgba(0, 0, 0, 0.25);
    font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
}
.split-menu-drawer.active {
    transform: translateX(0);
    visibility: visible;
}

/* 3. Left Side: Clean Crisp Pure White Navigation */
.split-left-col {
    width: 55%;
    height: 100%;
    background-color: #FFFFFF;
    background: #FFFFFF;
    padding: 48px 56px 40px 64px;
    display: flex;
    flex-direction: column;
    overflow-y: auto;
    overflow-x: hidden;
    box-sizing: border-box;
}

.split-brand-row {
    margin-bottom: 34px;
}
.split-brand-logo {
    height: 44px;
    width: auto;
    max-width: 195px;
    object-fit: contain;
    display: block;
}

/* Nav Items Typography */
.split-nav-links {
    display: flex;
    flex-direction: column;
    gap: 16px;
    flex: 1;
}

.split-nav-item {
    font-size: 32px;
    font-weight: 850;
    color: #101010;
    text-decoration: none;
    letter-spacing: -0.6px;
    display: inline-flex;
    align-items: center;
    gap: 12px;
    cursor: pointer;
    transition: color 0.2s ease, transform 0.2s ease;
    width: fit-content;
}
.split-nav-item:hover {
    color: #FF5532;
    transform: translateX(4px);
}
.split-nav-item.active-link {
    color: #FF5532;
}

/* Education Highlight in Orange */
.education-toggle .education-text {
    color: #FF5532;
}
.split-dropdown-toggle {
    display: flex;
    align-items: center;
    justify-content: space-between;
    width: 100%;
    max-width: 440px;
}
.split-drop-chevron {
    font-size: 18px;
    color: #FF5532;
    transition: transform 0.3s ease;
}
.split-nav-dropdown.active .split-drop-chevron {
    transform: rotate(180deg);
}

/* Scholar Sub-Card Pill */
.split-scholar-card {
    background: #FFFFFF;
    border: 1.5px solid #FFDCD4;
    border-radius: 18px;
    padding: 14px 16px;
    margin-top: 8px;
    margin-bottom: 6px;
    max-width: 440px;
    display: flex;
    flex-direction: column;
    gap: 8px;
    box-shadow: 0 4px 20px rgba(255, 85, 50, 0.05);
}
.split-scholar-link {
    display: flex;
    align-items: flex-start;
    gap: 12px;
    padding: 8px 10px;
    border-radius: 10px;
    text-decoration: none !important;
    transition: all 0.16s ease;
}
.split-scholar-link:hover {
    background: #FFF7F5;
    transform: translateX(3px);
}
.split-scholar-link strong {
    font-size: 13.5px;
    color: #1E293B;
    font-weight: 700;
}
.split-scholar-link small {
    color: #64748B;
    font-size: 11px;
}

/* Talk to Expert Card in Sidebar */
.split-talk-card {
    background: #F8FAFC;
    border: 1px solid #E2E8F0;
    border-radius: 16px;
    padding: 16px;
    margin-top: 14px;
    margin-bottom: 6px;
    max-width: 440px;
}
.split-talk-header {
    display: flex;
    align-items: center;
    gap: 12px;
    margin-bottom: 12px;
}
.split-talk-icon {
    width: 38px;
    height: 38px;
    border-radius: 10px;
    background: #ff5532;
    color: #FFFFFF;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 16px;
    flex-shrink: 0;
}
.split-talk-actions {
    display: flex;
    gap: 8px;
}
.split-talk-btn {
    flex: 1;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    padding: 9px 12px;
    border-radius: 8px;
    font-size: 12.5px;
    font-weight: 700;
    text-decoration: none !important;
    background: #ff5532;
    color: #FFFFFF !important;
    transition: all 0.2s ease;
}
.split-talk-btn:hover {
    background: #e64522;
}
.split-talk-btn.secondary {
    background: #FFFFFF;
    color: #1E293B !important;
    border: 1px solid #CBD5E1;
}
.split-talk-btn.secondary:hover {
    background: #F1F5F9;
    border-color: #94A3B8;
}

/* Education Sub-Card Pill (Matching Exact Screenshot) */
.split-education-card {
    background: #FFFFFF;
    border: 1px solid rgba(0, 0, 0, 0.08);
    border-radius: 20px;
    padding: 18px 20px;
    margin-top: 10px;
    margin-bottom: 8px;
    max-width: 440px;
    display: flex;
    flex-direction: column;
    gap: 12px;
    box-shadow: 0 4px 24px rgba(0, 0, 0, 0.03);
    transition: all 0.3s ease;
}

.split-edu-group {
    border-bottom: 1px solid #F1F5F9;
    padding-bottom: 10px;
    margin-bottom: 6px;
}
.split-edu-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    cursor: pointer;
    padding: 6px 4px;
    border-radius: 8px;
    transition: all 0.2s ease;
}
.split-edu-header strong {
    font-size: 15px;
    font-weight: 750;
    color: #18181B;
}
.split-edu-header:hover strong {
    color: #FF5532;
}
.split-badge-num {
    background: #FFF1EE;
    color: #FF5532;
    font-size: 11px;
    font-weight: 700;
    padding: 2px 8px;
    border-radius: 20px;
}
.split-edu-sublist {
    display: none;
    padding: 10px 4px 4px;
    animation: fadeInSubgrid 0.2s ease;
}
.split-edu-sublist.open {
    display: block;
}
.split-edu-sublist a {
    display: block;
    font-size: 13.5px;
    color: #475569;
    text-decoration: none;
    padding: 4px 0;
    font-weight: 500;
    transition: all 0.15s ease;
}
.split-edu-sublist a:hover {
    color: #FF5532;
    padding-left: 4px;
}
.split-edu-direct {
    display: flex;
    flex-direction: column;
    text-decoration: none;
    padding: 6px 4px;
    transition: all 0.2s ease;
}
.split-edu-direct strong {
    font-size: 15px;
    font-weight: 750;
    color: #18181B;
}
.split-edu-direct span {
    font-size: 12px;
    color: #71717A;
    margin-top: 2px;
}
.split-edu-direct:hover strong {
    color: #FF5532;
}

/* Browse All 26+ Courses Sub-Accordion */
.split-all-courses-wrap {
    margin-top: 6px;
    padding-top: 10px;
    border-top: 1px solid #F1F5F9;
}
.split-all-courses-btn {
    width: 100%;
    display: flex;
    align-items: center;
    gap: 8px;
    background: #FFF7F5;
    border: 1px dashed rgba(255, 85, 50, 0.35);
    border-radius: 10px;
    padding: 8px 12px;
    color: #FF5532;
    font-size: 13px;
    font-weight: 700;
    cursor: pointer;
    font-family: inherit;
    transition: all 0.2s ease;
}
.split-all-courses-btn:hover {
    background: #FFEFEA;
    border-color: #FF5532;
}
.split-course-arrow {
    margin-left: auto;
    font-size: 11px;
    transition: transform 0.2s ease;
}
.split-all-courses-wrap.open .split-course-arrow {
    transform: rotate(90deg);
}

.split-courses-subgrid {
    display: none;
    grid-template-columns: 1fr;
    gap: 12px;
    padding-top: 12px;
    animation: fadeInSubgrid 0.25s ease;
}
.split-all-courses-wrap.open .split-courses-subgrid {
    display: grid;
}
.split-subgrid-col h5 {
    font-size: 12px;
    font-weight: 800;
    text-transform: uppercase;
    letter-spacing: 0.05em;
    color: #FF5532;
    margin-bottom: 6px;
}
.split-subgrid-col a {
    display: block;
    font-size: 13px;
    color: #52525B;
    text-decoration: none;
    padding: 3px 0;
    transition: color 0.15s ease;
}
.split-subgrid-col a:hover {
    color: #FF5532;
}

/* Services Dropdown Card */
.split-services-card {
    display: none;
    background: #FFFFFF;
    border: 1px solid rgba(0, 0, 0, 0.08);
    border-radius: 18px;
    padding: 16px 20px;
    margin-top: 8px;
    max-width: 380px;
    flex-direction: column;
    gap: 10px;
    box-shadow: 0 4px 24px rgba(0, 0, 0, 0.03);
}
.split-nav-dropdown.services-active .split-services-card {
    display: flex;
}
.split-service-link {
    text-decoration: none;
    padding: 6px 4px;
    border-radius: 8px;
    transition: all 0.2s ease;
}
.split-service-link strong {
    display: block;
    color: #18181B;
    font-size: 14px;
    font-weight: 700;
}
.split-service-link small {
    display: block;
    color: #71717A;
    font-size: 12px;
    margin-top: 2px;
}
.split-service-link:hover strong {
    color: #FF5532;
}

/* Left Bottom Auth Bar */
.split-auth-bottom {
    margin-top: 32px;
    padding-top: 20px;
    border-top: 1px solid #E4E4E7;
}
.split-login-cta {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background: #FF5532;
    color: #FFFFFF !important;
    font-size: 14px;
    font-weight: 700;
    padding: 11px 24px;
    border-radius: 50px;
    border: none;
    cursor: pointer;
    text-decoration: none !important;
    transition: all 0.2s ease;
    box-shadow: 0 4px 16px rgba(255, 85, 50, 0.32);
}
.split-login-cta:hover {
    background: #E04424;
    transform: translateY(-1px);
    box-shadow: 0 6px 20px rgba(255, 85, 50, 0.45);
}
.split-auth-guest-wrap {
    display: flex;
    align-items: center;
    gap: 12px;
    flex-wrap: wrap;
}
.split-signup-cta {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background: #FFFFFF;
    color: #FF5532 !important;
    font-size: 14px;
    font-weight: 700;
    padding: 10px 22px;
    border-radius: 50px;
    border: 1.5px solid #FF5532;
    cursor: pointer;
    text-decoration: none !important;
    transition: all 0.2s ease;
}
.split-signup-cta:hover {
    background: #FFF5EF;
    transform: translateY(-1px);
}

.split-user-pill {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    background: #FFFFFF;
    border: 1px solid #E2E8F0;
    border-radius: 50px;
    padding: 6px 14px 6px 6px;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
}
.split-user-avatar {
    width: 32px;
    height: 32px;
    background: #FF5532;
    color: #FFF;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 800;
    font-size: 13px;
}
.split-user-meta {
    display: flex;
    flex-direction: column;
}
.split-user-name {
    font-size: 13px;
    font-weight: 700;
    color: #18181B;
    line-height: 1.1;
}
.split-user-role {
    font-size: 11px;
    color: #10B981;
    font-weight: 600;
}
.split-dash-cta {
    background: #FF5532;
    color: #FFF !important;
    font-size: 12px;
    font-weight: 700;
    padding: 5px 12px;
    border-radius: 50px;
    text-decoration: none !important;
    margin-left: 6px;
    display: inline-flex;
    align-items: center;
    gap: 5px;
}
.split-quick-cta {
    background: #FFF7F4;
    border: 1px solid rgba(255, 85, 50, 0.3);
    color: #FF5532 !important;
    font-size: 11.5px;
    font-weight: 700;
    padding: 5px 10px;
    border-radius: 50px;
    text-decoration: none !important;
    display: inline-flex;
    align-items: center;
    gap: 4px;
    transition: all 0.2s ease;
}
.split-quick-cta:hover {
    background: #FF5532;
    color: #FFFFFF !important;
}
.split-sublink-highlight {
    display: flex !important;
    align-items: center;
    gap: 8px;
}
.split-subtag-pill {
    margin-left: auto;
    font-size: 10px;
    font-weight: 800;
    background: #FFF0EB;
    color: #FF5532;
    padding: 1px 7px;
    border-radius: 4px;
    text-transform: uppercase;
}
.split-subtag-pill.live {
    background: #FEE2E2;
    color: #DC2626;
}
.split-subtag-pill.discount {
    background: #FEFCE8;
    color: #CA8A04;
}
.split-signout-btn {
    color: #DC2626;
    font-size: 13px;
    margin-left: 4px;
    padding: 4px;
}

/* 4. Right Side: Solid Vibrant Orange Contact Column (~45% WIDTH) */
.split-right-col {
    width: 45%;
    height: 100%;
    background: #FF5532;
    padding: 48px 56px 40px 56px;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    position: relative;
    box-sizing: border-box;
}

/* Close Button [X] in Rounded Box */
.split-close-btn {
    position: absolute;
    top: 40px;
    right: 48px;
    width: 44px;
    height: 44px;
    background: rgba(255, 255, 255, 0.22);
    border: none;
    border-radius: 12px;
    color: #FFFFFF;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    transition: all 0.2s ease;
}
.split-close-btn:hover {
    background: #FFFFFF;
    color: #FF5532;
    transform: rotate(90deg);
}

/* Contact Info Cards Stack */
.split-contact-stack {
    margin-top: 80px;
    display: flex;
    flex-direction: column;
    gap: 36px;
}

.split-info-card {
    display: flex;
    align-items: flex-start;
    gap: 20px;
}
.split-icon-circle {
    width: 48px;
    height: 48px;
    min-width: 48px;
    background: #FFFFFF;
    border-radius: 50%;
    color: #FF5532;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 20px;
    box-shadow: 0 4px 14px rgba(0, 0, 0, 0.1);
}
.split-info-text {
    color: #FFFFFF;
}
.split-info-heading {
    font-size: 18px;
    font-weight: 800;
    color: #FFFFFF;
    margin: 0 0 4px 0;
    line-height: 1.2;
}
.split-info-lead {
    font-size: 15px;
    font-weight: 700;
    color: #FFFFFF;
    line-height: 1.3;
}
.split-info-link {
    color: #FFFFFF;
    text-decoration: none;
    transition: opacity 0.2s ease;
}
.split-info-link:hover {
    text-decoration: underline;
    opacity: 0.9;
}
.split-info-sub {
    font-size: 12.5px;
    color: rgba(255, 255, 255, 0.85);
    margin: 4px 0 0 0;
    line-height: 1.4;
}

/* Social Icons in Outlined Rounded Boxes */
.split-social-row {
    display: flex;
    align-items: center;
    gap: 14px;
    margin-top: 30px;
}
.split-social-box {
    width: 42px;
    height: 42px;
    border: 1.5px solid rgba(255, 255, 255, 0.65);
    border-radius: 12px;
    color: #FFFFFF;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 16px;
    text-decoration: none;
    transition: all 0.25s ease;
}
.split-social-box:hover {
    background: #FFFFFF;
    color: #FF5532;
    border-color: #FFFFFF;
    transform: translateY(-2px);
}

/* Keyframes */
@keyframes fadeInSubgrid {
    from { opacity: 0; transform: translateY(-6px); }
    to { opacity: 1; transform: translateY(0); }
}

/* Responsive Adaptations (< 960px) */
@media (max-width: 960px) {
    .split-menu-drawer {
        flex-direction: column;
        overflow-y: auto;
    }
    .split-left-col {
        width: 100%;
        height: auto;
        min-height: auto;
        padding: 32px 24px;
    }
    .split-right-col {
        width: 100%;
        height: auto;
        padding: 40px 24px;
    }
    .split-close-btn {
        top: 24px;
        right: 24px;
    }
    .split-contact-stack {
        margin-top: 20px;
        gap: 26px;
    }
    .split-nav-item {
        font-size: 26px;
    }
}
</style>

<script>
(function () {
    // 1. Universal Open / Close Split Menu Handlers
    window.openSplitMenu = function () {
        const drawer = document.getElementById('mobileMenu');
        const overlay = document.getElementById('sideOverlay');
        if (drawer) drawer.classList.add('active');
        if (overlay) overlay.classList.add('active');
        document.body.style.overflow = 'hidden';
    };

    window.closeSplitMenu = function () {
        const drawer = document.getElementById('mobileMenu');
        const overlay = document.getElementById('sideOverlay');
        if (drawer) drawer.classList.remove('active');
        if (overlay) overlay.classList.remove('active');
        document.body.style.overflow = '';
    };

    // Alias for existing codebase compatibility
    window.openOldSidebar = window.openSplitMenu;
    window.closeOldSidebar = window.closeSplitMenu;

    // Delegated click listener for open and close triggers
    document.addEventListener('click', function (e) {
        const openTrigger = e.target.closest('#openMenu, #ncMenuTrigger, .menu-toggle, .nc-header-menu-btn, .nc-menu-toggle-btn');
        const closeTrigger = e.target.closest('#closeMenu, .split-close-btn, .close-icon');
        const overlay = document.getElementById('sideOverlay');

        if (openTrigger) {
            e.preventDefault();
            window.openSplitMenu();
        } else if (closeTrigger || e.target === overlay) {
            e.preventDefault();
            window.closeSplitMenu();
        }
    });

    // Close on Escape key
    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') {
            window.closeSplitMenu();
        }
    });

    // 2. Scholarship Dropdown Toggle
    const scholarToggle = document.getElementById('splitScholarshipToggle');
    const scholarDrop = document.getElementById('splitScholarDrop');
    const scholarCard = document.getElementById('splitScholarshipCard');
    if (scholarToggle && scholarDrop && scholarCard) {
        scholarToggle.addEventListener('click', function (e) {
            e.preventDefault();
            scholarDrop.classList.toggle('active');
            scholarCard.style.display = scholarDrop.classList.contains('active') ? 'flex' : 'none';
        });
    }

    // 3. On-Campus Dropdown Toggle
    const onCampusToggle = document.getElementById('splitOnCampusToggle');
    const onCampusDrop = document.getElementById('splitOnCampusDrop');
    const onCampusCard = document.getElementById('splitOnCampusCard');
    if (onCampusToggle && onCampusDrop && onCampusCard) {
        onCampusToggle.addEventListener('click', function (e) {
            e.preventDefault();
            onCampusDrop.classList.toggle('active');
            onCampusCard.style.display = onCampusDrop.classList.contains('active') ? 'flex' : 'none';
        });
    }

    // 4. Online Dropdown Toggle
    const onlineToggle = document.getElementById('splitOnlineToggle');
    const onlineDrop = document.getElementById('splitOnlineDrop');
    const onlineCard = document.getElementById('splitOnlineCard');
    if (onlineToggle && onlineDrop && onlineCard) {
        onlineToggle.addEventListener('click', function (e) {
            e.preventDefault();
            onlineDrop.classList.toggle('active');
            onlineCard.style.display = onlineDrop.classList.contains('active') ? 'flex' : 'none';
        });
    }

    // 5. Services Dropdown Toggle
    const servToggle = document.getElementById('splitServicesToggle');
    const servDrop = document.getElementById('splitServicesDrop');
    const servCard = document.getElementById('splitServicesCard');
    if (servToggle && servDrop && servCard) {
        servToggle.addEventListener('click', function (e) {
            e.preventDefault();
            servDrop.classList.toggle('active');
            servDrop.classList.toggle('services-active');
            servCard.style.display = servDrop.classList.contains('active') ? 'flex' : 'none';
        });
    }

    // 6. Sub-groups in On-Campus (Web, Data, Design)
    const toggleWebSub = document.getElementById('toggleWebSub');
    const webSublist = document.getElementById('webSublist');
    if (toggleWebSub && webSublist) {
        toggleWebSub.addEventListener('click', function (e) {
            e.preventDefault();
            webSublist.classList.toggle('open');
        });
    }

    const toggleDataSub = document.getElementById('toggleDataSub');
    const dataSublist = document.getElementById('dataSublist');
    if (toggleDataSub && dataSublist) {
        toggleDataSub.addEventListener('click', function (e) {
            e.preventDefault();
            dataSublist.classList.toggle('open');
        });
    }

    const toggleDesignSub = document.getElementById('toggleDesignSub');
    const designSublist = document.getElementById('designSublist');
    if (toggleDesignSub && designSublist) {
        toggleDesignSub.addEventListener('click', function (e) {
            e.preventDefault();
            designSublist.classList.toggle('open');
        });
    }
})();
</script>

