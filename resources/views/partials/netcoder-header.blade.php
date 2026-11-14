<!-- NETCODER GLOBAL INTERACTIVE HEADER WITH CLEAN SIMPLE DROPDOWNS & STUDENT LOGIN -->
<header class="nc-main-header-wrap">
    <nav class="nc-site-navbar">
        <!-- BRAND LOGO -->
        <a href="{{ url('/') }}" class="nc-header-brand" aria-label="Netcoder Technology Home">
            <img src="{{ asset('images/logo_primary_White 2 (1).png') }}"
                 alt="NetCoder Technology"
                 width="155" height="34"
                 loading="eager" decoding="async">
        </a>

        <!-- DESKTOP NAVIGATION WITH CLEAN SIMPLE DROPDOWNS -->
        <div class="nc-nav-menu">
            <!-- 1. COURSES DROPDOWN (ALL COURSES ORGANIZED SIMPLY LIKE BEFORE) -->
            <div class="nc-dropdown-item">
                <a href="{{ route('courses') }}" class="nc-nav-btn {{ request()->is('courses*') || request()->is('on-campus*') || request()->is('learning*') ? 'active' : '' }}" aria-haspopup="true">
                    <span>Courses</span>
                    <i class="fa-solid fa-chevron-down nc-drop-arrow"></i>
                </a>

                <div class="nc-simple-courses-drop" role="menu">
                    <div class="nc-courses-grid">
                        <!-- COLUMN 1: WEB & APP DEVELOPMENT -->
                        <div class="nc-course-col">
                            <span class="nc-col-tag">Web &amp; Software</span>
                            <a href="{{ url('/web-development') }}" class="nc-drop-link">Web Development</a>
                            <a href="{{ url('/fullstack-web-development') }}" class="nc-drop-link">Full Stack Development</a>
                            <a href="{{ url('/mern-stack') }}" class="nc-drop-link">MERN Stack</a>
                            <a href="{{ url('/mean-stack') }}" class="nc-drop-link">MEAN Stack</a>
                            <a href="{{ url('/php-training') }}" class="nc-drop-link">PHP &amp; Laravel Training</a>
                            <a href="{{ url('/wordpress') }}" class="nc-drop-link">WordPress Development</a>
                            <a href="{{ url('/web-app-online') }}" class="nc-drop-link nc-online-highlight">
                                <span>Full Stack Online</span>
                                <span class="nc-badge-live">Live</span>
                            </a>
                        </div>

                        <!-- COLUMN 2: DESIGN & MULTIMEDIA -->
                        <div class="nc-course-col">
                            <span class="nc-col-tag">Design &amp; Media</span>
                            <a href="{{ url('/foundation-graphic') }}" class="nc-drop-link">Graphic Designing</a>
                            <a href="{{ url('/web-designing') }}" class="nc-drop-link">Web Designing</a>
                            <a href="{{ url('/ui-ux') }}" class="nc-drop-link">UI &amp; UX Design</a>
                            <a href="{{ url('/animation') }}" class="nc-drop-link">2D / 3D Animation</a>
                            <a href="{{ url('/motion-graphics') }}" class="nc-drop-link">Motion Graphics</a>
                            <a href="{{ url('/graphic-and-web-designing') }}" class="nc-drop-link">Graphics &amp; Web Design</a>
                            <a href="{{ url('/digital-content-creator') }}" class="nc-drop-link">Digital Content Creator</a>
                            <a href="{{ url('/autocad') }}" class="nc-drop-link">AutoCAD Design</a>
                        </div>

                        <!-- COLUMN 3: DATA SCIENCE & CYBER -->
                        <div class="nc-course-col">
                            <span class="nc-col-tag">Data &amp; Security</span>
                            <a href="{{ url('/business-analytics') }}" class="nc-drop-link">Data Science &amp; Analytics</a>
                            <a href="{{ url('/data-science-machine-learning') }}" class="nc-drop-link">Data Science &amp; AI / ML</a>
                            <a href="{{ url('/data-analytics') }}" class="nc-drop-link">Data Analytics</a>
                            <a href="{{ url('/cyber-security') }}" class="nc-drop-link">Cyber Security Master</a>
                            <a href="{{ url('/ethical-hacking') }}" class="nc-drop-link">Ethical Hacking</a>
                            <a href="{{ url('/software-engineering') }}" class="nc-drop-link">Python Software Engineering</a>
                            <a href="{{ url('/data-science-online') }}" class="nc-drop-link nc-online-highlight">
                                <span>Data Science Online</span>
                                <span class="nc-badge-live">Live</span>
                            </a>
                        </div>

                        <!-- COLUMN 4: MARKETING & INDUSTRIAL TRACKS -->
                        <div class="nc-course-col">
                            <span class="nc-col-tag">Marketing &amp; Tracks</span>
                            <a href="{{ url('/digital-marketing') }}" class="nc-drop-link">Digital Marketing</a>
                            <a href="{{ url('/social-media-marketing') }}" class="nc-drop-link">Social Media Marketing</a>
                            <a href="{{ url('/seo-course') }}" class="nc-drop-link">Search Engine Optimization</a>
                            <a href="{{ url('/digital-marketing-online') }}" class="nc-drop-link nc-online-highlight">
                                <span>Digital Marketing Online</span>
                                <span class="nc-badge-live">Live</span>
                            </a>
                            <a href="{{ url('/industrial-training') }}" class="nc-drop-link nc-industrial-highlight">
                                <span>Industrial Training</span>
                                <span class="nc-badge-track">6W / 6M</span>
                            </a>
                            <a href="{{ url('/system-design') }}" class="nc-drop-link">System Design &amp; OS</a>
                            <a href="{{ url('/data-structures') }}" class="nc-drop-link">DSA in Python</a>
                        </div>
                    </div>

                    <!-- BOTTOM FAST ACTIONS BAR -->
                    <div class="nc-drop-bottom-bar">
                        <a href="{{ route('courses') }}" class="nc-bottom-action">
                            <span>Browse All 26+ Courses</span>
                            <i class="fa-solid fa-arrow-right"></i>
                        </a>
                        <a href="{{ url('/industrial-training') }}" class="nc-bottom-action">
                            <span>Industrial Training</span>
                            <i class="fa-solid fa-arrow-right"></i>
                        </a>
                        <a href="{{ route('lms.cohorts') }}" class="nc-bottom-action">
                            <i class="fa-solid fa-users" style="color:#FF5532;font-size:11px;"></i>
                            <span>Peer Cohorts</span>
                            <i class="fa-solid fa-arrow-right"></i>
                        </a>
                        <a href="{{ route('lms.section', ['section' => 'masterclasses']) }}" class="nc-bottom-action">
                            <i class="fa-solid fa-satellite-dish" style="color:#FF5532;font-size:11px;"></i>
                            <span>Live Masterclasses</span>
                            <i class="fa-solid fa-arrow-right"></i>
                        </a>
                    </div>
                </div>
            </div>

            <!-- 2. SERVICES DROPDOWN (SIMPLE & CLEAN) -->
            <div class="nc-dropdown-item">
                <a href="{{ route('services') }}" class="nc-nav-btn {{ request()->is('services*') ? 'active' : '' }}">
                    <span>Services</span>
                    <i class="fa-solid fa-chevron-down nc-drop-arrow"></i>
                </a>
                <div class="nc-simple-services-drop" role="menu">
                    <a href="{{ route('services') }}#expertise-design" class="nc-service-link">
                        <div class="nc-service-link-title">Brand &amp; UI/UX Design</div>
                        <div class="nc-service-link-sub">Visual identity, responsive design &amp; systems</div>
                    </a>
                    <a href="{{ route('services') }}#expertise-development" class="nc-service-link">
                        <div class="nc-service-link-title">Web &amp; Software Development</div>
                        <div class="nc-service-link-sub">Full stack web applications, portals &amp; APIs</div>
                    </a>
                    <a href="{{ route('services') }}#expertise-marketing" class="nc-service-link">
                        <div class="nc-service-link-title">Digital Marketing &amp; SEO</div>
                        <div class="nc-service-link-sub">Search visibility, performance marketing &amp; leads</div>
                    </a>
                    <div class="nc-service-drop-footer">
                        <a href="{{ route('services') }}" class="nc-bottom-action">
                            <span>Explore All Services</span>
                            <i class="fa-solid fa-arrow-right"></i>
                        </a>
                    </div>
                </div>
            </div>

            <!-- 3. ABOUT -->
            <a href="{{ route('about') }}" class="nc-nav-btn {{ request()->is('about*') ? 'active' : '' }}">
                <span>About</span>
            </a>

            <!-- 4. BLOG -->
            <a href="{{ url('/blog') }}" class="nc-nav-btn {{ request()->is('blog*') ? 'active' : '' }}">
                <span>Blog</span>
            </a>

            <!-- 5. CONTACT -->
            <a href="{{ route('contact') }}" class="nc-nav-btn {{ request()->is('contact*') ? 'active' : '' }}">
                <span>Contact</span>
            </a>
        </div>

        <!-- RIGHT ACTIONS: LOGIN + BOOK DEMO + MENU TOGGLE -->
        <div class="nc-header-actions">
            @if(auth()->check())
                <div class="nc-dark-user-wrap" id="ncDarkUserWrap">
                    <button type="button" class="nc-header-login-pill nc-user-trigger" id="ncDarkUserTrigger" aria-expanded="false" title="Account Menu">
                        <span class="nc-dark-user-avatar">{{ strtoupper(substr(auth()->user()->name ?? 'U', 0, 1)) }}</span>
                        <span>{{ Str::limit(auth()->user()->name ?? 'Dashboard', 10) }}</span>
                        <i class="fa-solid fa-chevron-down" style="font-size: 10px; margin-left: 2px;"></i>
                    </button>
                    <div class="nc-dark-user-dropdown" id="ncDarkUserDropdown" role="menu">
                        <div class="nc-dark-user-head">
                            <strong>{{ auth()->user()->name ?? 'Student' }}</strong>
                            <small>{{ auth()->user()->email ?? '' }}</small>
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
                        <div class="nc-dark-user-divider"></div>
                        <form action="{{ Route::has('logout') ? route('logout') : (Route::has('lms.logout') ? route('lms.logout') : url('/logout')) }}" method="POST" style="margin: 0;">
                            @csrf
                            <button type="submit" class="nc-dark-logout-btn">
                                <i class="fa-solid fa-right-from-bracket"></i> Sign Out
                            </button>
                        </form>
                    </div>
                </div>
            @else
                <a href="{{ route('login') }}" class="nc-header-login-pill" title="Student Login">
                    <i class="fa-regular fa-user"></i>
                    <span>Login</span>
                </a>
                <a href="{{ route('register') }}" class="nc-header-signup-pill" title="Student Sign Up">
                    <i class="fa-solid fa-user-plus"></i>
                    <span>Sign Up</span>
                </a>
            @endif

            <a href="javascript:void(0)" onclick="if(typeof window.openBox==='function'){window.openBox();}else if(typeof window.openAdvisorModal==='function'){window.openAdvisorModal();}else{window.location.href='{{ route('contact') }}';}" class="nc-header-cta-btn">
                <span>Book Demo</span>
                <i class="fa-solid fa-arrow-right"></i>
            </a>

            <!-- Mobile / Drawer Menu Trigger -->
            <button type="button" class="nc-header-menu-btn menu-button" id="ncMenuTrigger" aria-label="Open navigation menu" onclick="if(typeof window.openOldSidebar==='function') window.openOldSidebar();">
                <img src="{{ asset('images/menu-5-line.png') }}" alt="menu" width="22" height="22" loading="eager" decoding="async">
            </button>
        </div>
    </nav>
</header>

<style>
/* ========================================================
   NETCODER CLEAN PROFESSIONAL HEADER & SIMPLE DROPDOWNS
======================================================== */
.nc-main-header-wrap {
    position: relative;
    z-index: 999;
    width: 100%;
    padding: 16px 24px 0 24px;
}
.nc-site-navbar {
    max-width: 1220px;
    margin: 0 auto;
    display: flex;
    align-items: center;
    justify-content: space-between;
    background: rgba(18, 18, 22, 0.78);
    backdrop-filter: blur(14px);
    -webkit-backdrop-filter: blur(14px);
    border: 1px solid rgba(255, 255, 255, 0.1);
    border-radius: 20px;
    padding: 10px 18px;
    transition: border-color 0.22s ease;
}
.nc-site-navbar:hover {
    border-color: rgba(255, 85, 50, 0.32);
}
.nc-header-brand {
    display: flex;
    align-items: center;
    text-decoration: none;
    flex-shrink: 0;
}
.nc-header-brand img {
    height: 32px;
    width: auto;
    display: block;
}

/* Nav Menu */
.nc-nav-menu {
    display: flex;
    align-items: center;
    gap: 6px;
}
.nc-dropdown-item {
    position: relative;
}
.nc-nav-btn {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 8px 14px;
    color: #f1f5f9;
    text-decoration: none;
    font-family: 'Outfit', sans-serif;
    font-size: 14px;
    font-weight: 500;
    border-radius: 10px;
    transition: all 0.18s ease;
    border: 1px solid transparent;
}
.nc-drop-arrow {
    font-size: 10px;
    opacity: 0.65;
    transition: transform 0.2s ease;
}
.nc-nav-btn:hover, .nc-nav-btn.active {
    color: #FF5532;
    background: rgba(255, 85, 50, 0.08);
    border-color: rgba(255, 85, 50, 0.2);
}
.nc-dropdown-item:hover .nc-drop-arrow {
    transform: rotate(180deg);
}

/* ========================================================
   1. SIMPLE COURSES DROPDOWN (CLEAN 4-COLUMN CATEGORY LIST)
======================================================== */
.nc-simple-courses-drop {
    position: absolute;
    top: calc(100% + 10px);
    left: 50%;
    transform: translateX(-50%) translateY(8px);
    width: 860px;
    max-width: 92vw;
    background: #141418;
    border: 1px solid rgba(255, 255, 255, 0.12);
    box-shadow: 0 20px 48px rgba(0, 0, 0, 0.65), 0 0 20px rgba(255, 85, 50, 0.1);
    border-radius: 18px;
    padding: 20px 22px 14px;
    opacity: 0;
    visibility: hidden;
    pointer-events: none;
    transition: all 0.22s cubic-bezier(0.16, 1, 0.3, 1);
    z-index: 1000;
}
.nc-dropdown-item:hover .nc-simple-courses-drop,
.nc-dropdown-item:focus-within .nc-simple-courses-drop {
    opacity: 1;
    visibility: visible;
    pointer-events: auto;
    transform: translateX(-50%) translateY(0);
}
.nc-courses-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 16px;
}
.nc-course-col {
    display: flex;
    flex-direction: column;
    gap: 3px;
}
.nc-col-tag {
    font-family: 'Azeret Mono', monospace;
    font-size: 11px;
    font-weight: 700;
    color: #FF5532;
    text-transform: uppercase;
    letter-spacing: 0.05em;
    padding-bottom: 6px;
    margin-bottom: 4px;
    border-bottom: 1px solid rgba(255, 255, 255, 0.08);
}
.nc-drop-link {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 6px 8px;
    border-radius: 6px;
    font-size: 13px;
    font-weight: 500;
    color: #cbd5e1;
    text-decoration: none;
    transition: all 0.16s ease;
}
.nc-drop-link:hover {
    color: #FFFFFF;
    background: rgba(255, 85, 50, 0.12);
    padding-left: 11px;
}
.nc-drop-link.nc-online-highlight {
    color: #38bdf8;
}
.nc-drop-link.nc-industrial-highlight {
    color: #f59e0b;
}
.nc-badge-live {
    font-family: 'Azeret Mono', monospace;
    font-size: 9px;
    font-weight: 800;
    text-transform: uppercase;
    background: rgba(56, 189, 248, 0.15);
    color: #38bdf8;
    border: 1px solid rgba(56, 189, 248, 0.3);
    padding: 1px 6px;
    border-radius: 4px;
    letter-spacing: 0.02em;
}
.nc-badge-track {
    font-family: 'Azeret Mono', monospace;
    font-size: 9px;
    font-weight: 800;
    text-transform: uppercase;
    background: rgba(245, 158, 11, 0.15);
    color: #f59e0b;
    border: 1px solid rgba(245, 158, 11, 0.3);
    padding: 1px 6px;
    border-radius: 4px;
    letter-spacing: 0.02em;
}

/* Bottom Bar */
.nc-drop-bottom-bar {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    margin-top: 14px;
    padding-top: 12px;
    border-top: 1px solid rgba(255, 255, 255, 0.08);
}
.nc-bottom-action {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    font-size: 12px;
    font-weight: 600;
    color: #FF5532;
    text-decoration: none;
    transition: gap 0.16s ease;
}
.nc-bottom-action:hover {
    gap: 9px;
    color: #ff724e;
}

/* ========================================================
   2. SIMPLE SERVICES DROPDOWN
======================================================== */
.nc-simple-services-drop {
    position: absolute;
    top: calc(100% + 10px);
    left: 0;
    width: 290px;
    background: #141418;
    border: 1px solid rgba(255, 255, 255, 0.12);
    box-shadow: 0 16px 40px rgba(0, 0, 0, 0.65);
    border-radius: 16px;
    padding: 12px;
    opacity: 0;
    visibility: hidden;
    pointer-events: none;
    transition: all 0.2s ease;
    z-index: 1000;
}
.nc-dropdown-item:hover .nc-simple-services-drop,
.nc-dropdown-item:focus-within .nc-simple-services-drop {
    opacity: 1;
    visibility: visible;
    pointer-events: auto;
}
.nc-service-link {
    display: block;
    padding: 9px 12px;
    border-radius: 8px;
    text-decoration: none;
    transition: all 0.16s ease;
}
.nc-service-link-title {
    font-size: 13.5px;
    font-weight: 600;
    color: #f1f5f9;
    margin-bottom: 2px;
}
.nc-service-link-sub {
    font-size: 11px;
    color: #94a3b8;
}
.nc-service-link:hover {
    background: rgba(255, 85, 50, 0.12);
}
.nc-service-link:hover .nc-service-link-title {
    color: #FF5532;
}
.nc-service-drop-footer {
    margin-top: 6px;
    padding-top: 8px;
    border-top: 1px solid rgba(255, 255, 255, 0.08);
    padding-left: 12px;
}

/* ========================================================
   RIGHT ACTIONS (CLEAN LOGIN BUTTON - NO LMS)
======================================================== */
.nc-header-actions {
    display: flex;
    align-items: center;
    gap: 10px;
}
.nc-header-login-pill {
    background: rgba(255, 255, 255, 0.08);
    border: 1px solid rgba(255, 255, 255, 0.16);
    color: #f1f5f9;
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
.nc-header-login-pill:hover {
    background: rgba(255, 85, 50, 0.18);
    border-color: #FF5532;
    color: #FF5532;
    transform: translateY(-1px);
}
.nc-header-signup-pill {
    background: rgba(255, 85, 50, 0.15);
    border: 1px solid rgba(255, 85, 50, 0.4);
    color: #FF7043;
    padding: 7px 14px;
    border-radius: 10px;
    text-decoration: none;
    font-size: 13px;
    font-weight: 600;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    transition: all 0.2s ease;
}
.nc-header-signup-pill:hover {
    background: #FF5532;
    border-color: #FF5532;
    color: #FFFFFF;
    transform: translateY(-1px);
}
.nc-dark-user-wrap {
    position: relative;
}
.nc-user-trigger {
    cursor: pointer;
    background: rgba(255, 255, 255, 0.08);
    border: 1px solid rgba(255, 255, 255, 0.16);
    color: #f1f5f9;
}
.nc-dark-user-avatar {
    width: 22px;
    height: 22px;
    border-radius: 50%;
    background: #FF5532;
    color: #ffffff;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 11px;
    font-weight: 800;
}
.nc-dark-user-dropdown {
    position: absolute;
    top: calc(100% + 8px);
    right: 0;
    width: 220px;
    background: #18181C;
    border: 1px solid rgba(255, 255, 255, 0.14);
    box-shadow: 0 16px 40px rgba(0, 0, 0, 0.65);
    border-radius: 14px;
    padding: 8px;
    display: none;
    flex-direction: column;
    gap: 3px;
    z-index: 1000;
}
.nc-dark-user-wrap.open .nc-dark-user-dropdown {
    display: flex;
}
.nc-dark-user-head {
    padding: 8px 10px 6px;
    border-bottom: 1px solid rgba(255, 255, 255, 0.08);
    margin-bottom: 4px;
}
.nc-dark-user-head strong {
    display: block;
    font-size: 13px;
    color: #f8fafc;
}
.nc-dark-user-head small {
    display: block;
    font-size: 11px;
    color: #94a3b8;
}
.nc-dark-user-dropdown a, .nc-dark-logout-btn {
    display: flex;
    align-items: center;
    gap: 8px;
    padding: 8px 10px;
    font-size: 12.5px;
    font-weight: 500;
    color: #cbd5e1;
    text-decoration: none;
    border-radius: 6px;
    transition: all 0.16s ease;
    background: transparent;
    border: none;
    width: 100%;
    text-align: left;
    cursor: pointer;
    box-sizing: border-box;
}
.nc-dark-user-dropdown a:hover, .nc-dark-logout-btn:hover {
    color: #ffffff;
    background: rgba(255, 85, 50, 0.16);
}
.nc-dark-user-divider {
    height: 1px;
    background: rgba(255, 255, 255, 0.08);
    margin: 4px 0;
}
.nc-dark-logout-btn {
    color: #f87171;
}
.nc-header-cta-btn {
    background: linear-gradient(135deg, #FF5532 0%, #FF6F4C 100%);
    color: #FFFFFF !important;
    padding: 8px 16px;
    border-radius: 10px;
    text-decoration: none;
    font-size: 13px;
    font-weight: 600;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    box-shadow: 0 4px 14px rgba(255, 85, 50, 0.32);
    transition: all 0.2s ease;
}
.nc-header-cta-btn:hover {
    box-shadow: 0 6px 20px rgba(255, 85, 50, 0.5);
    transform: translateY(-1px);
}
.nc-header-menu-btn {
    width: 38px;
    height: 38px;
    background: rgba(255, 255, 255, 0.06);
    border: 1px solid rgba(255, 255, 255, 0.12);
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    transition: all 0.2s ease;
}
.nc-header-menu-btn:hover {
    background: #FF5532;
    border-color: #FF5532;
}

/* Mobile Responsiveness */
@media (max-width: 960px) {
    .nc-main-header-wrap {
        padding: 12px 16px 0 16px;
    }
    .nc-site-navbar {
        padding: 10px 14px;
        border-radius: 16px;
    }
    .nc-nav-menu {
        display: none;
    }
    .nc-header-brand img {
        height: 28px;
    }
    .nc-header-cta-btn {
        padding: 7px 12px;
        font-size: 12px;
    }
}
</style>
<script>
    (function () {
        const darkUserTrigger = document.getElementById('ncDarkUserTrigger');
        const darkUserWrap = document.getElementById('ncDarkUserWrap');
        if (darkUserTrigger && darkUserWrap) {
            darkUserTrigger.addEventListener('click', function (e) {
                e.stopPropagation();
                darkUserWrap.classList.toggle('open');
            });
            document.addEventListener('click', function (e) {
                if (!darkUserWrap.contains(e.target)) {
                    darkUserWrap.classList.remove('open');
                }
            });
        }

        document.addEventListener('click', function (e) {
            const trigger = e.target.closest('#ncMenuTrigger, .nc-header-menu-btn, .nc-menu-toggle-btn');
            if (trigger) {
                e.preventDefault();
                const mobileMenu = document.getElementById('mobileMenu') || document.getElementById('ncDrawer');
                const sideOverlay = document.getElementById('sideOverlay') || document.getElementById('ncDrawerOverlay');
                if (mobileMenu) mobileMenu.classList.add('active');
                if (sideOverlay) sideOverlay.classList.add('active');
            }
        });
    })();
</script>
