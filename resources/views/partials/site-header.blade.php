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
     NETCODER UNIFIED SITE HEADER (CLEAN LIGHT THEME WITH SIMPLE DROPDOWNS)
     Consistent across all pages (Courses, On-Campus, About, etc.)
     ======================================================== -->
<header class="nc-universal-header">
    <nav class="nc-universal-navbar" aria-label="Main Navigation">
        <!-- BRAND LOGO -->
        <a href="{{ url('/') }}" class="nc-universal-brand" title="Netcoder Technology">
            <img src="{{ asset('images/logo.webp') }}"
                 alt="Netcoder Technology"
                 width="155" height="34"
                 loading="eager" decoding="async"
                 onerror="this.src='{{ asset('images/header-logo.svg') }}';">
        </a>

        <!-- DESKTOP NAVIGATION WITH SIMPLE CLEAN DROPDOWNS -->
        <div class="nc-universal-menu">
            <!-- 1. COURSES DROPDOWN (ALL COURSES ORGANIZED SIMPLY LIKE BEFORE) -->
            <div class="nc-drop-parent">
                <a href="{{ route('courses') }}" class="nc-nav-item {{ request()->is('courses*') || request()->is('on-campus*') || request()->is('learning*') ? 'active' : '' }}" aria-haspopup="true">
                    <span>Courses</span>
                    <span class="nc-chevron"></span>
                </a>

                <div class="nc-light-courses-dropdown" role="menu">
                    <div class="nc-courses-grid-light">
                        <!-- COLUMN 1: WEB & SOFTWARE -->
                        <div class="nc-grid-col-light">
                            <span class="nc-col-tag-light">Web &amp; Software</span>
                            <a href="{{ url('/web-development') }}" class="nc-course-link-light">Web Development</a>
                            <a href="{{ url('/fullstack-web-development') }}" class="nc-course-link-light">Full Stack Development</a>
                            <a href="{{ url('/mern-stack') }}" class="nc-course-link-light">MERN Stack</a>
                            <a href="{{ url('/mean-stack') }}" class="nc-course-link-light">MEAN Stack</a>
                            <a href="{{ url('/php-training') }}" class="nc-course-link-light">PHP &amp; Laravel Training</a>
                            <a href="{{ url('/wordpress') }}" class="nc-course-link-light">WordPress Development</a>
                            <a href="{{ url('/web-app-online') }}" class="nc-course-link-light online">
                                <span>Full Stack Online</span>
                                <span class="nc-live-pill">Live</span>
                            </a>
                        </div>

                        <!-- COLUMN 2: DESIGN & MEDIA -->
                        <div class="nc-grid-col-light">
                            <span class="nc-col-tag-light">Design &amp; Media</span>
                            <a href="{{ url('/foundation-graphic') }}" class="nc-course-link-light">Graphic Designing</a>
                            <a href="{{ url('/web-designing') }}" class="nc-course-link-light">Web Designing</a>
                            <a href="{{ url('/ui-ux') }}" class="nc-course-link-light">UI &amp; UX Design</a>
                            <a href="{{ url('/animation') }}" class="nc-course-link-light">2D / 3D Animation</a>
                            <a href="{{ url('/motion-graphics') }}" class="nc-course-link-light">Motion Graphics</a>
                            <a href="{{ url('/graphic-and-web-designing') }}" class="nc-course-link-light">Graphics &amp; Web Design</a>
                            <a href="{{ url('/digital-content-creator') }}" class="nc-course-link-light">Digital Content Creator</a>
                            <a href="{{ url('/autocad') }}" class="nc-course-link-light">AutoCAD Design</a>
                        </div>

                        <!-- COLUMN 3: DATA SCIENCE & SECURITY -->
                        <div class="nc-grid-col-light">
                            <span class="nc-col-tag-light">Data &amp; Security</span>
                            <a href="{{ url('/business-analytics') }}" class="nc-course-link-light">Data Science &amp; Analytics</a>
                            <a href="{{ url('/data-science-machine-learning') }}" class="nc-course-link-light">Data Science &amp; AI / ML</a>
                            <a href="{{ url('/data-analytics') }}" class="nc-course-link-light">Data Analytics</a>
                            <a href="{{ url('/cyber-security') }}" class="nc-course-link-light">Cyber Security Master</a>
                            <a href="{{ url('/ethical-hacking') }}" class="nc-course-link-light">Ethical Hacking</a>
                            <a href="{{ url('/software-engineering') }}" class="nc-course-link-light">Python Software Engineering</a>
                            <a href="{{ url('/data-science-online') }}" class="nc-course-link-light online">
                                <span>Data Science Online</span>
                                <span class="nc-live-pill">Live</span>
                            </a>
                        </div>

                        <!-- COLUMN 4: MARKETING & TRACKS -->
                        <div class="nc-grid-col-light">
                            <span class="nc-col-tag-light">Marketing &amp; Tracks</span>
                            <a href="{{ url('/digital-marketing') }}" class="nc-course-link-light">Digital Marketing</a>
                            <a href="{{ url('/social-media-marketing') }}" class="nc-course-link-light">Social Media Marketing</a>
                            <a href="{{ url('/seo-course') }}" class="nc-course-link-light">Search Engine Optimization</a>
                            <a href="{{ url('/digital-marketing-online') }}" class="nc-course-link-light online">
                                <span>Digital Marketing Online</span>
                                <span class="nc-live-pill">Live</span>
                            </a>
                            <a href="{{ url('/industrial-training') }}" class="nc-course-link-light track">
                                <span>Industrial Training</span>
                                <span class="nc-track-pill">6W / 6M</span>
                            </a>
                            <a href="{{ url('/system-design') }}" class="nc-course-link-light">System Design &amp; OS</a>
                            <a href="{{ url('/data-structures') }}" class="nc-course-link-light">DSA in Python</a>
                        </div>
                    </div>

                    <!-- BOTTOM FAST ACTIONS -->
                    <div class="nc-drop-footer-light">
                        <a href="{{ route('courses') }}" class="nc-action-link-light">
                            <span>Browse All 26+ Courses</span>
                            <span>&rarr;</span>
                        </a>
                        <a href="{{ url('/industrial-training') }}" class="nc-action-link-light">
                            <span>Industrial Training</span>
                            <span>&rarr;</span>
                        </a>
                        <a href="{{ route('lms.cohorts') }}" class="nc-action-link-light">
                            <i class="fa-solid fa-users" style="color:#FF5532;font-size:11px;"></i>
                            <span>Peer Cohorts</span>
                            <span>&rarr;</span>
                        </a>
                        <a href="{{ route('lms.section', ['section' => 'masterclasses']) }}" class="nc-action-link-light">
                            <i class="fa-solid fa-satellite-dish" style="color:#FF5532;font-size:11px;"></i>
                            <span>Live Masterclasses</span>
                            <span>&rarr;</span>
                        </a>
                    </div>
                </div>
            </div>

            <!-- 2. SERVICES DROPDOWN -->
            <div class="nc-drop-parent">
                <a href="{{ route('services') }}" class="nc-nav-item {{ request()->is('services*') ? 'active' : '' }}">
                    <span>Services</span>
                    <span class="nc-chevron"></span>
                </a>
                <div class="nc-light-services-dropdown" role="menu">
                    <a href="{{ route('services') }}#expertise-design" class="nc-service-item-light">
                        <strong>Brand &amp; UI/UX Design</strong>
                        <small>Visual identity, web design &amp; design systems</small>
                    </a>
                    <a href="{{ route('services') }}#expertise-development" class="nc-service-item-light">
                        <strong>Web &amp; Software Development</strong>
                        <small>Custom web applications, dashboards &amp; APIs</small>
                    </a>
                    <a href="{{ route('services') }}#expertise-marketing" class="nc-service-item-light">
                        <strong>Digital Marketing &amp; SEO</strong>
                        <small>Search visibility, performance ads &amp; leads</small>
                    </a>
                    <div class="nc-service-footer-light">
                        <a href="{{ route('services') }}" class="nc-action-link-light">
                            <span>Explore All Services</span>
                            <span>&rarr;</span>
                        </a>
                    </div>
                </div>
            </div>

            <!-- 3. ABOUT -->
            <a href="{{ route('about') }}" class="nc-nav-item {{ request()->is('about*') ? 'active' : '' }}">
                <span>About</span>
            </a>

            <!-- 4. BLOG -->
            <a href="{{ url('/blog') }}" class="nc-nav-item {{ request()->is('blog*') ? 'active' : '' }}">
                <span>Blog</span>
            </a>

            <!-- 5. CONTACT -->
            <a href="{{ route('contact') }}" class="nc-nav-item {{ request()->is('contact*') ? 'active' : '' }}">
                <span>Contact</span>
            </a>
        </div>

        <!-- RIGHT ACTIONS: LOGIN + BOOK DEMO + SIDEBAR TRIGGER -->
        <div class="nc-universal-actions">
            <!-- 1. Student Login & Sign Up / User Pill -->
            <div class="nc-auth-pill-wrap" id="headerAuthContainer">
                <a href="{{ route('login') }}" class="nc-login-pill {{ $authUser ? 'auth-hidden' : '' }}" id="headerLoginBtn" title="Student Login">
                    <i class="fa-regular fa-user"></i>
                    <span>Login</span>
                </a>
                <a href="{{ route('register') }}" class="nc-signup-pill {{ $authUser ? 'auth-hidden' : '' }}" id="headerRegisterBtn" title="Student Registration">
                    <i class="fa-solid fa-user-plus"></i>
                    <span>Sign Up</span>
                </a>

                <div class="nc-user-pill {{ $authUser ? '' : 'auth-hidden' }}" id="headerUserMenu">
                    <button type="button" class="nc-user-btn" id="headerUserBtn" aria-expanded="false" aria-haspopup="true">
                        <span class="nc-user-avatar" id="headerUserInitial">
                            {{ $authUser ? strtoupper(substr($authUser['name'], 0, 1)) : 'U' }}
                        </span>
                        <span class="nc-user-name" id="headerUserName">
                            {{ $authUser ? Str::limit($authUser['name'], 12) : 'Student' }}
                        </span>
                        <span class="nc-chevron"></span>
                    </button>

                    <div class="nc-user-dropdown-menu" id="headerUserDropdown" role="menu">
                        <div class="nc-user-dropdown-header">
                            <strong id="dropdownUserName">{{ $authUser ? $authUser['name'] : 'Student' }}</strong>
                            <span id="dropdownUserEmail">{{ $authUser ? ($authUser['email'] ?? '') : '' }}</span>
                        </div>
                        <a href="{{ route('lms.dashboard') }}">
                            <i class="fa-solid fa-gauge-high"></i> Dashboard
                        </a>
                        <a href="{{ route('lms.courses') }}">
                            <i class="fa-solid fa-book-open"></i> My Courses
                        </a>
                        <a href="{{ route('lms.cohorts') }}">
                            <i class="fa-solid fa-users"></i> My Cohorts
                        </a>
                        <a href="{{ route('lms.section', ['section' => 'masterclasses']) }}">
                            <i class="fa-solid fa-satellite-dish"></i> Live Masterclasses
                        </a>
                        <a href="{{ route('lms.profile') }}">
                            <i class="fa-solid fa-user-graduate"></i> My Profile
                        </a>
                        <div class="nc-user-dropdown-divider"></div>
                        <a href="javascript:void(0)" class="text-danger app-logout-trigger" id="headerLogoutLink">
                            <i class="fa-solid fa-right-from-bracket"></i> Sign Out
                        </a>
                    </div>
                </div>
            </div>

            <!-- 2. Book Demo Button -->
            <a href="javascript:void(0)" onclick="if(typeof window.openBox==='function'){window.openBox();}else if(typeof window.openAdvisorModal==='function'){window.openAdvisorModal();}else{window.location.href='{{ route('contact') }}';}" class="nc-demo-btn">
                <span>Book Demo</span>
                <span>&rarr;</span>
            </a>

            <!-- 3. Hamburger Sidebar Menu Trigger -->
            <button type="button" class="nc-menu-hamburger-btn menu-button" id="ncMenuTrigger" aria-label="Open navigation menu" onclick="if(typeof window.openOldSidebar==='function') window.openOldSidebar();">
                <span class="nc-hamb-bar"></span>
                <span class="nc-hamb-bar"></span>
                <span class="nc-hamb-bar"></span>
            </button>
        </div>
    </nav>
</header>

<style>
/* ========================================================
   UNIVERSAL LIGHT HEADER STYLES (MATCHES CLEAN PEACH/WHITE THEME)
======================================================== */
.nc-universal-header {
    position: relative;
    z-index: 999;
    width: 100%;
    padding: 16px 24px 0 24px;
    font-family: 'Outfit', sans-serif;
}
.nc-universal-navbar {
    max-width: 1240px;
    margin: 0 auto;
    display: flex;
    align-items: center;
    justify-content: space-between;
    background: rgba(255, 255, 255, 0.88);
    backdrop-filter: blur(14px);
    -webkit-backdrop-filter: blur(14px);
    border: 1px solid rgba(0, 0, 0, 0.08);
    border-radius: 20px;
    padding: 10px 18px;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.03);
    transition: all 0.22s ease;
}
.nc-universal-navbar:hover {
    border-color: rgba(255, 85, 50, 0.3);
    box-shadow: 0 6px 24px rgba(255, 85, 50, 0.08);
}
.nc-universal-brand {
    display: flex;
    align-items: center;
    text-decoration: none;
    flex-shrink: 0;
}
.nc-universal-brand img {
    height: 32px;
    width: auto;
    display: block;
}

/* Nav Menu */
.nc-universal-menu {
    display: flex;
    align-items: center;
    gap: 6px;
}
.nc-drop-parent {
    position: relative;
}
.nc-nav-item {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 8px 14px;
    color: #27272A;
    text-decoration: none;
    font-size: 14px;
    font-weight: 600;
    border-radius: 10px;
    transition: all 0.18s ease;
    border: 1px solid transparent;
}
.nc-chevron {
    display: inline-block;
    width: 6px;
    height: 6px;
    border-right: 2px solid #71717A;
    border-bottom: 2px solid #71717A;
    transform: rotate(45deg);
    margin-top: -3px;
    transition: transform 0.2s ease, border-color 0.2s ease;
}
.nc-nav-item:hover, .nc-nav-item.active {
    color: #FF5532;
    background: #FFF7F4;
    border-color: rgba(255, 85, 50, 0.2);
}
.nc-drop-parent:hover .nc-chevron {
    transform: rotate(-135deg);
    border-color: #FF5532;
}

/* ========================================================
   1. SIMPLE COURSES DROPDOWN (LIGHT THEME)
======================================================== */
.nc-light-courses-dropdown {
    position: absolute;
    top: calc(100% + 10px);
    left: 50%;
    transform: translateX(-50%) translateY(8px);
    width: 860px;
    max-width: 92vw;
    background: #FFFFFF;
    border: 1px solid rgba(0, 0, 0, 0.08);
    box-shadow: 0 18px 44px rgba(0, 0, 0, 0.08), 0 0 16px rgba(255, 85, 50, 0.06);
    border-radius: 20px;
    padding: 20px 22px 14px;
    opacity: 0;
    visibility: hidden;
    pointer-events: none;
    transition: all 0.22s cubic-bezier(0.16, 1, 0.3, 1);
    z-index: 1000;
}
.nc-drop-parent:hover .nc-light-courses-dropdown,
.nc-drop-parent:focus-within .nc-light-courses-dropdown {
    opacity: 1;
    visibility: visible;
    pointer-events: auto;
    transform: translateX(-50%) translateY(0);
}
.nc-courses-grid-light {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 16px;
}
.nc-grid-col-light {
    display: flex;
    flex-direction: column;
    gap: 3px;
}
.nc-col-tag-light {
    font-family: 'Azeret Mono', monospace;
    font-size: 11px;
    font-weight: 700;
    color: #FF5532;
    text-transform: uppercase;
    letter-spacing: 0.05em;
    padding-bottom: 6px;
    margin-bottom: 4px;
    border-bottom: 1px solid rgba(0, 0, 0, 0.06);
}
.nc-course-link-light {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 6px 8px;
    border-radius: 6px;
    font-size: 13px;
    font-weight: 500;
    color: #3F3F46;
    text-decoration: none;
    transition: all 0.16s ease;
}
.nc-course-link-light:hover {
    color: #FF5532;
    background: #FFF7F4;
    padding-left: 11px;
}
.nc-course-link-light.online {
    color: #0284c7;
}
.nc-course-link-light.track {
    color: #d97706;
}
.nc-live-pill {
    font-family: 'Azeret Mono', monospace;
    font-size: 9px;
    font-weight: 800;
    text-transform: uppercase;
    background: rgba(2, 132, 199, 0.1);
    color: #0284c7;
    border: 1px solid rgba(2, 132, 199, 0.25);
    padding: 1px 6px;
    border-radius: 4px;
}
.nc-track-pill {
    font-family: 'Azeret Mono', monospace;
    font-size: 9px;
    font-weight: 800;
    text-transform: uppercase;
    background: rgba(217, 119, 6, 0.1);
    color: #d97706;
    border: 1px solid rgba(217, 119, 6, 0.25);
    padding: 1px 6px;
    border-radius: 4px;
}
.nc-drop-footer-light {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    margin-top: 14px;
    padding-top: 12px;
    border-top: 1px solid rgba(0, 0, 0, 0.06);
}
.nc-action-link-light {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    font-size: 12px;
    font-weight: 700;
    color: #FF5532;
    text-decoration: none;
    transition: gap 0.16s ease;
}
.nc-action-link-light:hover {
    gap: 9px;
    color: #e64522;
}

/* ========================================================
   2. SIMPLE SERVICES DROPDOWN (LIGHT THEME)
======================================================== */
.nc-light-services-dropdown {
    position: absolute;
    top: calc(100% + 10px);
    left: 0;
    width: 290px;
    background: #FFFFFF;
    border: 1px solid rgba(0, 0, 0, 0.08);
    box-shadow: 0 16px 36px rgba(0, 0, 0, 0.08);
    border-radius: 18px;
    padding: 12px;
    opacity: 0;
    visibility: hidden;
    pointer-events: none;
    transition: all 0.2s ease;
    z-index: 1000;
}
.nc-drop-parent:hover .nc-light-services-dropdown,
.nc-drop-parent:focus-within .nc-light-services-dropdown {
    opacity: 1;
    visibility: visible;
    pointer-events: auto;
}
.nc-service-item-light {
    display: block;
    padding: 9px 12px;
    border-radius: 8px;
    text-decoration: none;
    transition: all 0.16s ease;
}
.nc-service-item-light strong {
    display: block;
    font-size: 13.5px;
    font-weight: 700;
    color: #18181B;
    margin-bottom: 2px;
}
.nc-service-item-light small {
    display: block;
    font-size: 11.5px;
    color: #71717A;
}
.nc-service-item-light:hover {
    background: #FFF7F4;
}
.nc-service-item-light:hover strong {
    color: #FF5532;
}
.nc-service-footer-light {
    margin-top: 6px;
    padding-top: 8px;
    border-top: 1px solid rgba(0, 0, 0, 0.06);
    padding-left: 12px;
}

/* ========================================================
   RIGHT ACTIONS (LOGIN + DEMO + HAMBURGER)
======================================================== */
.nc-universal-actions {
    display: flex;
    align-items: center;
    gap: 10px;
}
.nc-login-pill {
    background: #FFFFFF;
    border: 1px solid rgba(0, 0, 0, 0.1);
    color: #18181B;
    padding: 7px 15px;
    border-radius: 10px;
    text-decoration: none;
    font-size: 13px;
    font-weight: 600;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    transition: all 0.2s ease;
}
.nc-login-pill:hover {
    background: #FFF7F4;
    border-color: #FF5532;
    color: #FF5532;
    transform: translateY(-1px);
}
.nc-signup-pill {
    background: #FF5532;
    border: 1px solid #FF5532;
    color: #FFFFFF !important;
    padding: 7px 15px;
    border-radius: 10px;
    text-decoration: none;
    font-size: 13px;
    font-weight: 600;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    box-shadow: 0 2px 8px rgba(255, 85, 50, 0.25);
    transition: all 0.2s ease;
}
.nc-signup-pill:hover {
    background: #E64522;
    border-color: #E64522;
    color: #FFFFFF !important;
    transform: translateY(-1px);
    box-shadow: 0 4px 12px rgba(255, 85, 50, 0.35);
}
.nc-signup-pill.auth-hidden {
    display: none !important;
}
.nc-user-pill {
    position: relative;
}
.nc-user-btn {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 4px 10px 4px 4px;
    background: #FFFFFF;
    border: 1px solid rgba(0, 0, 0, 0.1);
    border-radius: 100px;
    cursor: pointer;
    font-family: inherit;
    transition: all 0.18s ease;
}
.nc-user-btn:hover {
    border-color: #FF5532;
}
.nc-user-avatar {
    width: 28px;
    height: 28px;
    border-radius: 50%;
    background: linear-gradient(135deg, #FF5532 0%, #FF7856 100%);
    color: #FFFFFF;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 700;
    font-size: 12px;
}
.nc-user-name {
    font-size: 13px;
    font-weight: 600;
    color: #18181B;
}
.nc-user-dropdown-menu {
    position: absolute;
    top: calc(100% + 8px);
    right: 0;
    width: 215px;
    background: #FFFFFF;
    border: 1px solid rgba(0, 0, 0, 0.08);
    border-radius: 14px;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
    padding: 8px;
    display: none;
    flex-direction: column;
    gap: 4px;
    z-index: 1000;
}
.nc-user-dropdown-divider {
    height: 1px;
    background: rgba(0, 0, 0, 0.06);
    margin: 4px 0;
}
.nc-user-pill.open .nc-user-dropdown-menu {
    display: flex;
}
.nc-user-dropdown-header {
    padding: 8px 10px 6px;
    border-bottom: 1px solid rgba(0, 0, 0, 0.06);
    margin-bottom: 4px;
}
.nc-user-dropdown-header strong {
    display: block;
    font-size: 13px;
    color: #18181B;
}
.nc-user-dropdown-header span {
    display: block;
    font-size: 11px;
    color: #71717A;
}
.nc-user-dropdown-menu a {
    display: flex;
    align-items: center;
    gap: 8px;
    padding: 8px 10px;
    font-size: 12.5px;
    font-weight: 500;
    color: #3F3F46;
    text-decoration: none;
    border-radius: 6px;
    transition: all 0.16s ease;
}
.nc-user-dropdown-menu a:hover {
    color: #FF5532;
    background: #FFF7F4;
}
.nc-user-dropdown-menu a.text-danger {
    color: #EF4444;
}

/* Demo Button */
.nc-demo-btn {
    background: linear-gradient(135deg, #FF5532 0%, #FF6F4C 100%);
    color: #FFFFFF !important;
    padding: 8px 16px;
    border-radius: 10px;
    text-decoration: none;
    font-size: 13px;
    font-weight: 700;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    box-shadow: 0 4px 14px rgba(255, 85, 50, 0.28);
    transition: all 0.2s ease;
}
.nc-demo-btn:hover {
    box-shadow: 0 6px 20px rgba(255, 85, 50, 0.42);
    transform: translateY(-1px);
}

/* Hamburger button */
.nc-menu-hamburger-btn {
    display: inline-flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
    gap: 4px;
    width: 38px;
    height: 38px;
    background: #FFFFFF;
    border: 1px solid rgba(0, 0, 0, 0.1);
    border-radius: 10px;
    cursor: pointer;
    transition: all 0.2s ease;
    padding: 0;
}
.nc-menu-hamburger-btn:hover {
    background: #FF5532;
    border-color: #FF5532;
}
.nc-hamb-bar {
    display: block;
    width: 18px;
    height: 2px;
    background-color: #3F3F46;
    border-radius: 2px;
    transition: background-color 0.2s ease;
}
.nc-menu-hamburger-btn:hover .nc-hamb-bar {
    background-color: #FFFFFF;
}

.auth-hidden {
    display: none !important;
}

/* Mobile Responsiveness */
@media (max-width: 960px) {
    .nc-universal-header {
        padding: 12px 16px 0 16px;
    }
    .nc-universal-navbar {
        padding: 10px 14px;
        border-radius: 16px;
    }
    .nc-universal-menu {
        display: none;
    }
    .nc-universal-brand img {
        height: 28px;
    }
    .nc-demo-btn {
        padding: 7px 12px;
        font-size: 12px;
    }
}
</style>

<script>
(() => {
    // User dropdown toggle
    const userBtn = document.getElementById('headerUserBtn');
    const userMenu = document.getElementById('headerUserMenu');
    if (userBtn && userMenu) {
        userBtn.addEventListener('click', function(e) {
            e.stopPropagation();
            userMenu.classList.toggle('open');
        });
        document.addEventListener('click', function(e) {
            if (!userMenu.contains(e.target)) {
                userMenu.classList.remove('open');
            }
        });
    }

    // Direct logout
    const logoutLink = document.getElementById('headerLogoutLink');
    if (logoutLink) {
        logoutLink.addEventListener('click', function(e) {
            e.preventDefault();
            document.cookie = 'lms_user=; path=/; max-age=0; SameSite=Lax';
            document.cookie = 'lms_auth_user=; path=/; max-age=0; SameSite=Lax';
            window.location.href = '{{ url("/auth/logout") }}';
        });
    }
})();
</script>

