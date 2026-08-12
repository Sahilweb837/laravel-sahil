@extends('layouts.app')

@section('title', 'On-Campus Courses in Dharamshala | Professional IT & Digital Training - Netcoder')
@section('meta_description', 'Explore 26+ career-focused On-Campus courses in Dharamshala at Netcoder Technology. Practical training in Web Development, Data Science, AI, Cyber Security, UI/UX, Graphic Design, Digital Marketing, and DevOps.')

@section('canonical')
    <link rel="canonical" href="https://www.netcoder.in/on-campus-courses/">
@endsection

@section('schema')
<script type="application/ld+json">
@verbatim
{
  "@context": "https://schema.org",
  "@type": "ItemList",
  "name": "Netcoder Technology On-Campus Courses",
  "description": "Comprehensive list of professional on-campus training programs offered by Netcoder Technology in Dharamshala, HP.",
  "url": "https://www.netcoder.in/on-campus-courses/",
  "numberOfItems": 26,
  "itemListElement": [
    { "@type": "ListItem", "position": 1, "name": "Graphic Designing", "url": "https://www.netcoder.in/foundation-graphic/" },
    { "@type": "ListItem", "position": 2, "name": "Web Designing", "url": "https://www.netcoder.in/web-designing/" },
    { "@type": "ListItem", "position": 3, "name": "UI & UX Design", "url": "https://www.netcoder.in/ui-ux/" },
    { "@type": "ListItem", "position": 4, "name": "2D/3D Animation", "url": "https://www.netcoder.in/animation/" },
    { "@type": "ListItem", "position": 5, "name": "Motion Graphics", "url": "https://www.netcoder.in/motion-graphics/" },
    { "@type": "ListItem", "position": 6, "name": "Graphics & Web Designing", "url": "https://www.netcoder.in/graphic-and-web-designing/" },
    { "@type": "ListItem", "position": 7, "name": "Digital Content Creator", "url": "https://www.netcoder.in/digital-content-creator/" },
    { "@type": "ListItem", "position": 8, "name": "Auto CAD", "url": "https://www.netcoder.in/autocad/" },
    { "@type": "ListItem", "position": 9, "name": "Web Development", "url": "https://www.netcoder.in/web-development/" },
    { "@type": "ListItem", "position": 10, "name": "Full Stack Development", "url": "https://www.netcoder.in/fullstack-web-development/" },
    { "@type": "ListItem", "position": 11, "name": "MERN Stack Development", "url": "https://www.netcoder.in/mern-stack/" },
    { "@type": "ListItem", "position": 12, "name": "MEAN Stack Development", "url": "https://www.netcoder.in/mean-stack/" },
    { "@type": "ListItem", "position": 13, "name": "PHP Training", "url": "https://www.netcoder.in/php-training/" },
    { "@type": "ListItem", "position": 14, "name": "WordPress Development", "url": "https://www.netcoder.in/wordpress/" },
    { "@type": "ListItem", "position": 15, "name": "Digital Marketing", "url": "https://www.netcoder.in/digital-marketing/" },
    { "@type": "ListItem", "position": 16, "name": "Social Media Marketing", "url": "https://www.netcoder.in/social-media-marketing/" },
    { "@type": "ListItem", "position": 17, "name": "SEO Course", "url": "https://www.netcoder.in/seo-course/" },
    { "@type": "ListItem", "position": 18, "name": "Data Science & Business Analytics", "url": "https://www.netcoder.in/business-analytics/" },
    { "@type": "ListItem", "position": 19, "name": "Data Science & Machine Learning", "url": "https://www.netcoder.in/data-science-machine-learning/" },
    { "@type": "ListItem", "position": 20, "name": "Data Analytics", "url": "https://www.netcoder.in/data-analytics/" },
    { "@type": "ListItem", "position": 21, "name": "Cyber Security Course", "url": "https://www.netcoder.in/cyber-security/" },
    { "@type": "ListItem", "position": 22, "name": "Ethical Hacking", "url": "https://www.netcoder.in/ethical-hacking/" },
    { "@type": "ListItem", "position": 23, "name": "Software Engineering With Python", "url": "https://www.netcoder.in/software-engineering/" },
    { "@type": "ListItem", "position": 24, "name": "System Design & Operating Systems", "url": "https://www.netcoder.in/system-design/" },
    { "@type": "ListItem", "position": 25, "name": "Data Structures & Algorithms", "url": "https://www.netcoder.in/data-structures/" },
    { "@type": "ListItem", "position": 26, "name": "DevOps Course", "url": "https://www.netcoder.in/devops-course/" }
  ]
}
@endverbatim
</script>
@endsection

@section('content')
<style>
    /* Netcoder 2026 Modern Aesthetic Styling */
    :root {
        --primary-orange: #ff5532;
        --primary-orange-hover: #e04423;
        --dark-navy: #0b1120;
        --card-border: #e2e8f0;
        --text-dark: #0f172a;
        --text-muted: #64748b;
        --bg-slate: #f8fafc;
    }

    .oncampus-hero {
        background: radial-gradient(circle at top right, #1e293b 0%, #0f172a 60%, #090d16 100%);
        color: #ffffff;
        padding: 75px 20px 65px;
        text-align: center;
        position: relative;
        overflow: hidden;
        border-bottom: 4px solid var(--primary-orange);
    }
    .oncampus-hero::before {
        content: '';
        position: absolute;
        top: -40%;
        left: 50%;
        transform: translateX(-50%);
        width: 600px;
        height: 600px;
        background: radial-gradient(circle, rgba(255, 85, 50, 0.15) 0%, rgba(255, 85, 50, 0) 70%);
        pointer-events: none;
    }

    .oncampus-badge {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: rgba(255, 85, 50, 0.12);
        color: #ff7657;
        padding: 8px 20px;
        border-radius: 50px;
        font-size: 0.88rem;
        font-weight: 600;
        margin-bottom: 20px;
        border: 1px solid rgba(255, 85, 50, 0.3);
        backdrop-filter: blur(8px);
        box-shadow: 0 4px 15px rgba(255, 85, 50, 0.1);
    }

    .oncampus-hero h1 {
        font-size: 2.75rem;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin-bottom: 18px;
        color: #ffffff;
        line-height: 1.2;
    }
    .oncampus-hero h1 span {
        background: linear-gradient(135deg, #ff5532 0%, #ff8c69 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }

    .oncampus-hero p {
        font-size: 1.125rem;
        max-width: 820px;
        margin: 0 auto 30px;
        color: #cbd5e1;
        line-height: 1.7;
        font-weight: 400;
    }

    /* Live Stats Ribbon */
    .hero-stats-ribbon {
        display: flex;
        justify-content: center;
        flex-wrap: wrap;
        gap: 25px;
        margin-bottom: 35px;
    }
    .stat-pill {
        display: flex;
        align-items: center;
        gap: 10px;
        background: rgba(255, 255, 255, 0.05);
        border: 1px solid rgba(255, 255, 255, 0.1);
        padding: 8px 18px;
        border-radius: 30px;
        font-size: 0.88rem;
        color: #e2e8f0;
        backdrop-filter: blur(6px);
    }
    .stat-pill i {
        color: var(--primary-orange);
    }

    /* Glass Search Filter */
    .search-filter-wrapper {
        max-width: 680px;
        margin: 0 auto;
        display: flex;
        align-items: center;
        gap: 10px;
        background: rgba(255, 255, 255, 0.98);
        padding: 6px 8px 6px 20px;
        border-radius: 50px;
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.35), 0 0 0 1px rgba(255, 255, 255, 0.2);
    }
    .search-filter-wrapper i.search-icon {
        color: #94a3b8;
        font-size: 1.1rem;
    }
    .search-filter-wrapper input {
        border: none;
        outline: none;
        padding: 10px 5px;
        font-size: 0.98rem;
        flex: 1;
        background: transparent;
        color: #0f172a;
    }
    .search-filter-wrapper button {
        background: linear-gradient(135deg, #ff5532 0%, #e04423 100%);
        color: #ffffff;
        border: none;
        padding: 12px 28px;
        border-radius: 50px;
        font-weight: 600;
        font-size: 0.92rem;
        cursor: pointer;
        transition: all 0.3s ease;
        box-shadow: 0 4px 14px rgba(255, 85, 50, 0.35);
    }
    .search-filter-wrapper button:hover {
        transform: translateY(-1px);
        box-shadow: 0 6px 18px rgba(255, 85, 50, 0.45);
    }

    /* Category Filter Pills */
    .category-tabs-container {
        padding: 30px 20px 10px;
        background: #ffffff;
        border-bottom: 1px solid #f1f5f9;
    }
    .category-tabs {
        display: flex;
        justify-content: center;
        flex-wrap: wrap;
        gap: 10px;
        max-width: 1200px;
        margin: 0 auto;
    }
    .cat-btn {
        background: #f8fafc;
        color: #475569;
        border: 1px solid #e2e8f0;
        padding: 10px 22px;
        border-radius: 30px;
        font-weight: 600;
        font-size: 0.88rem;
        cursor: pointer;
        transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }
    .cat-btn i {
        font-size: 0.9rem;
        color: #64748b;
        transition: 0.25s;
    }
    .cat-btn.active, .cat-btn:hover {
        background: var(--primary-orange);
        color: #ffffff;
        border-color: var(--primary-orange);
        box-shadow: 0 6px 20px rgba(255, 85, 50, 0.25);
    }
    .cat-btn.active i, .cat-btn:hover i {
        color: #ffffff;
    }

    /* Grid Section */
    .course-grid-section {
        padding: 45px 20px 80px;
        background: var(--bg-slate);
        min-height: 500px;
    }
    .courses-category-title {
        font-size: 1.75rem;
        font-weight: 800;
        color: #0f172a;
        margin-bottom: 25px;
        position: relative;
        padding-bottom: 12px;
        display: flex;
        align-items: center;
        gap: 12px;
    }
    .courses-category-title i {
        color: var(--primary-orange);
        font-size: 1.5rem;
    }
    .courses-category-title::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 0;
        width: 70px;
        height: 4px;
        background: linear-gradient(90deg, #ff5532 0%, #ff8c69 100%);
        border-radius: 4px;
    }

    .campus-cards-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(330px, 1fr));
        gap: 28px;
        margin-bottom: 50px;
    }

    /* 2026 Sleek Card Design */
    .campus-card {
        background: #ffffff;
        border-radius: 16px;
        padding: 26px;
        box-shadow: 0 4px 20px rgba(0,0,0,0.03), 0 1px 3px rgba(0,0,0,0.05);
        border: 1px solid #e2e8f0;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        position: relative;
        overflow: hidden;
    }
    .campus-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 4px;
        background: linear-gradient(90deg, #ff5532, #ff8c69);
        opacity: 0;
        transition: opacity 0.3s ease;
    }
    .campus-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 20px 35px rgba(0,0,0,0.08), 0 4px 10px rgba(255,85,50,0.08);
        border-color: rgba(255, 85, 50, 0.4);
    }
    .campus-card:hover::before {
        opacity: 1;
    }

    .campus-card-header {
        display: flex;
        align-items: flex-start;
        gap: 16px;
        margin-bottom: 16px;
    }
    .campus-card-icon {
        width: 52px;
        height: 52px;
        border-radius: 14px;
        background: rgba(255, 85, 50, 0.08);
        color: var(--primary-orange);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.4rem;
        flex-shrink: 0;
        border: 1px solid rgba(255, 85, 50, 0.15);
        transition: 0.3s ease;
    }
    .campus-card:hover .campus-card-icon {
        background: var(--primary-orange);
        color: #ffffff;
        box-shadow: 0 6px 16px rgba(255, 85, 50, 0.3);
    }

    .campus-card-title {
        font-size: 1.2rem;
        font-weight: 700;
        color: #0f172a;
        margin: 0 0 6px 0;
        line-height: 1.35;
    }
    .duration-badge {
        display: inline-block;
        font-size: 0.75rem;
        font-weight: 600;
        color: #0284c7;
        background: #e0f2fe;
        padding: 2px 10px;
        border-radius: 20px;
    }

    .campus-card-desc {
        color: #64748b;
        font-size: 0.9rem;
        line-height: 1.6;
        margin-bottom: 20px;
    }

    .campus-card-tags {
        display: flex;
        flex-wrap: wrap;
        gap: 6px;
        margin-bottom: 22px;
    }
    .tag-item {
        background: #f1f5f9;
        color: #334155;
        padding: 4px 10px;
        border-radius: 6px;
        font-size: 0.78rem;
        font-weight: 600;
        border: 1px solid #e2e8f0;
    }

    .campus-card-footer {
        display: flex;
        gap: 10px;
        align-items: center;
        margin-top: auto;
        padding-top: 15px;
        border-top: 1px solid #f1f5f9;
    }
    .btn-view-course {
        flex: 1;
        text-align: center;
        background: linear-gradient(135deg, #ff5532 0%, #e04423 100%);
        color: #ffffff !important;
        padding: 11px 16px;
        border-radius: 8px;
        text-decoration: none !important;
        font-weight: 600;
        font-size: 0.88rem;
        transition: all 0.3s ease;
        box-shadow: 0 4px 12px rgba(255, 85, 50, 0.2);
    }
    .btn-view-course:hover {
        background: linear-gradient(135deg, #e04423 0%, #c93618 100%);
        box-shadow: 0 6px 16px rgba(255, 85, 50, 0.35);
        transform: translateY(-1px);
    }
    .btn-demo-course {
        background: #ffffff;
        color: var(--primary-orange);
        border: 1.5px solid var(--primary-orange);
        padding: 10px 14px;
        border-radius: 8px;
        font-weight: 600;
        font-size: 0.88rem;
        cursor: pointer;
        transition: all 0.3s ease;
    }
    .btn-demo-course:hover {
        background: rgba(255, 85, 50, 0.08);
        transform: translateY(-1px);
    }

    /* Why On-Campus Section */
    .why-oncampus {
        background: #ffffff;
        padding: 70px 20px;
        border-top: 1px solid #e2e8f0;
    }
    .why-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 25px;
        margin-top: 45px;
    }
    .why-item {
        text-align: center;
        padding: 32px 24px;
        background: #f8fafc;
        border-radius: 16px;
        border: 1px solid #e2e8f0;
        transition: all 0.3s ease;
    }
    .why-item:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 30px rgba(0,0,0,0.06);
        border-color: rgba(255, 85, 50, 0.3);
    }
    .why-icon-box {
        width: 65px;
        height: 65px;
        margin: 0 auto 20px;
        border-radius: 50%;
        background: rgba(255, 85, 50, 0.1);
        color: var(--primary-orange);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.75rem;
    }
    .why-item h4 {
        font-size: 1.2rem;
        font-weight: 700;
        margin-bottom: 12px;
        color: #0f172a;
    }
    .why-item p {
        color: #64748b;
        font-size: 0.92rem;
        line-height: 1.6;
        margin: 0;
    }

    /* Responsive tweaks */
    @media (max-width: 768px) {
        .oncampus-hero {
            padding: 50px 15px 45px;
        }
        .oncampus-hero h1 {
            font-size: 2rem;
        }
        .campus-cards-grid {
            grid-template-columns: 1fr;
        }
        .hero-stats-ribbon {
            gap: 10px;
        }
    }
</style>

<!-- Hero Section -->
<section class="oncampus-hero">
    <div class="container">
        <span class="oncampus-badge">
            <i class="fa-solid fa-graduation-cap"></i> 100% Practical On-Campus Learning • Dharamshala
        </span>
        <h1>Master Industry Skills <span>On-Campus</span></h1>
        <p>Gain job-ready technical, design, multimedia, and digital marketing skills with live practical projects, expert 1-on-1 mentorship, and placement assistance at Netcoder Technology Institute.</p>
        
        <div class="hero-stats-ribbon">
            <div class="stat-pill"><i class="fa-solid fa-book-open"></i> 26+ Practical Courses</div>
            <div class="stat-pill"><i class="fa-solid fa-user-tie"></i> 1-on-1 Mentor Guidance</div>
            <div class="stat-pill"><i class="fa-solid fa-briefcase"></i> 100% Placement Support</div>
            <div class="stat-pill"><i class="fa-solid fa-desktop"></i> Modern Computer Labs</div>
        </div>

        <div class="search-filter-wrapper">
            <i class="fa-solid fa-magnifying-glass search-icon"></i>
            <input type="text" id="courseSearchInput" placeholder="Search course by title, stack, or topic (e.g. Python, Figma, React, Cyber)..." onkeyup="filterCourses()">
            <button type="button" onclick="filterCourses()"><i class="fa-solid fa-search"></i> Search</button>
        </div>
    </div>
</section>

<!-- Category Filter Pills -->
<div class="category-tabs-container">
    <div class="category-tabs">
        <button class="cat-btn active" onclick="filterCategory('all', this)"><i class="fa-solid fa-border-all"></i> All Courses (26)</button>
        <button class="cat-btn" onclick="filterCategory('design', this)"><i class="fa-solid fa-palette"></i> Design & Multimedia (8)</button>
        <button class="cat-btn" onclick="filterCategory('web', this)"><i class="fa-solid fa-code"></i> CMS & Web Tech (6)</button>
        <button class="cat-btn" onclick="filterCategory('marketing', this)"><i class="fa-solid fa-bullhorn"></i> Digital Marketing (3)</button>
        <button class="cat-btn" onclick="filterCategory('data', this)"><i class="fa-solid fa-shield-halved"></i> Data & Security (6)</button>
        <button class="cat-btn" onclick="filterCategory('cs', this)"><i class="fa-solid fa-server"></i> CS & DevOps (3)</button>
    </div>
</div>

<!-- Course List Section -->
<section class="course-grid-section">
    <div class="container">

        <!-- 1. Design & Multimedia Courses -->
        <div class="category-block" data-category="design">
            <h3 class="courses-category-title"><i class="fa-solid fa-palette"></i> Design & Multimedia Courses</h3>
            <div class="campus-cards-grid">

                <div class="campus-card" data-title="graphic designing foundation photoshop illustrator typography logo branding" data-category="design">
                    <div>
                        <div class="campus-card-header">
                            <div class="campus-card-icon"><i class="fa-solid fa-paint-brush"></i></div>
                            <div>
                                <h4 class="campus-card-title">Graphic Designing</h4>
                                <span class="duration-badge">3 Months Duration</span>
                            </div>
                        </div>
                        <p class="campus-card-desc">Master visual branding, vector graphics, typography, social banners, logo design, and photo manipulation in Photoshop & Illustrator.</p>
                        <div class="campus-card-tags">
                            <span class="tag-item">Photoshop</span>
                            <span class="tag-item">Illustrator</span>
                            <span class="tag-item">Branding</span>
                            <span class="tag-item">Print & Digital</span>
                        </div>
                    </div>
                    <div class="campus-card-footer">
                        <a href="{{ url('/foundation-graphic') }}" class="btn-view-course">View Course Details</a>
                        <button class="btn-demo-course" onclick="openBox()">Book Demo</button>
                    </div>
                </div>

                <div class="campus-card" data-title="web designing UI frontend HTML CSS responsive bootstrap flexbox grid javascript" data-category="design">
                    <div>
                        <div class="campus-card-header">
                            <div class="campus-card-icon"><i class="fa-solid fa-laptop-code"></i></div>
                            <div>
                                <h4 class="campus-card-title">Web Designing</h4>
                                <span class="duration-badge">3 Months Duration</span>
                            </div>
                        </div>
                        <p class="campus-card-desc">Build modern, responsive websites using HTML5, CSS3, Flexbox, CSS Grid, JavaScript ES6, and Bootstrap layout frameworks.</p>
                        <div class="campus-card-tags">
                            <span class="tag-item">HTML5 & CSS3</span>
                            <span class="tag-item">JavaScript</span>
                            <span class="tag-item">Bootstrap 5</span>
                            <span class="tag-item">Responsive UI</span>
                        </div>
                    </div>
                    <div class="campus-card-footer">
                        <a href="{{ url('/web-designing') }}" class="btn-view-course">View Course Details</a>
                        <button class="btn-demo-course" onclick="openBox()">Book Demo</button>
                    </div>
                </div>

                <div class="campus-card" data-title="UI UX design user experience user interface figma wireframing prototyping mobile app" data-category="design">
                    <div>
                        <div class="campus-card-header">
                            <div class="campus-card-icon"><i class="fa-solid fa-figma"></i></div>
                            <div>
                                <h4 class="campus-card-title">UI & UX Design</h4>
                                <span class="duration-badge">3 Months Duration</span>
                            </div>
                        </div>
                        <p class="campus-card-desc">User research, wireframing, interactive prototyping, design systems, usability testing, and mobile app UI creation with Figma.</p>
                        <div class="campus-card-tags">
                            <span class="tag-item">Figma</span>
                            <span class="tag-item">Wireframing</span>
                            <span class="tag-item">Prototyping</span>
                            <span class="tag-item">Design Systems</span>
                        </div>
                    </div>
                    <div class="campus-card-footer">
                        <a href="{{ url('/ui-ux') }}" class="btn-view-course">View Course Details</a>
                        <button class="btn-demo-course" onclick="openBox()">Book Demo</button>
                    </div>
                </div>

                <div class="campus-card" data-title="2D 3D animation motion graphics premiere after effects blender character rigging modeling" data-category="design">
                    <div>
                        <div class="campus-card-header">
                            <div class="campus-card-icon"><i class="fa-solid fa-film"></i></div>
                            <div>
                                <h4 class="campus-card-title">2D/3D Animation</h4>
                                <span class="duration-badge">6 Months Duration</span>
                            </div>
                        </div>
                        <p class="campus-card-desc">Comprehensive animation training covering character rigging, 3D modeling, lighting, keyframing, rendering, and video editing.</p>
                        <div class="campus-card-tags">
                            <span class="tag-item">After Effects</span>
                            <span class="tag-item">Blender</span>
                            <span class="tag-item">Character Rigging</span>
                            <span class="tag-item">3D Modeling</span>
                        </div>
                    </div>
                    <div class="campus-card-footer">
                        <a href="{{ url('/animation') }}" class="btn-view-course">View Course Details</a>
                        <button class="btn-demo-course" onclick="openBox()">Book Demo</button>
                    </div>
                </div>

                <div class="campus-card" data-title="motion graphics visual effects vfx video editing premiere pro kinetic typography" data-category="design">
                    <div>
                        <div class="campus-card-header">
                            <div class="campus-card-icon"><i class="fa-solid fa-clapperboard"></i></div>
                            <div>
                                <h4 class="campus-card-title">Motion Graphics</h4>
                                <span class="duration-badge">3 Months Duration</span>
                            </div>
                        </div>
                        <p class="campus-card-desc">Create dynamic kinetic typography, promo videos, logo animations, video intros, transitions, and visual effects (VFX).</p>
                        <div class="campus-card-tags">
                            <span class="tag-item">After Effects</span>
                            <span class="tag-item">Premiere Pro</span>
                            <span class="tag-item">VFX</span>
                            <span class="tag-item">Video Editing</span>
                        </div>
                    </div>
                    <div class="campus-card-footer">
                        <a href="{{ url('/motion-graphics') }}" class="btn-view-course">View Course Details</a>
                        <button class="btn-demo-course" onclick="openBox()">Book Demo</button>
                    </div>
                </div>

                <div class="campus-card" data-title="graphic and web designing combo layout branding website frontend" data-category="design">
                    <div>
                        <div class="campus-card-header">
                            <div class="campus-card-icon"><i class="fa-solid fa-wand-magic-sparkles"></i></div>
                            <div>
                                <h4 class="campus-card-title">Graphics & Web Designing</h4>
                                <span class="duration-badge">6 Months Duration</span>
                            </div>
                        </div>
                        <p class="campus-card-desc">Dual-specialization master program combining graphic design principles with frontend web engineering and UI layout creation.</p>
                        <div class="campus-card-tags">
                            <span class="tag-item">Photoshop</span>
                            <span class="tag-item">Illustrator</span>
                            <span class="tag-item">HTML/CSS</span>
                            <span class="tag-item">UI Design</span>
                        </div>
                    </div>
                    <div class="campus-card-footer">
                        <a href="{{ url('/graphic-and-web-designing') }}" class="btn-view-course">View Course Details</a>
                        <button class="btn-demo-course" onclick="openBox()">Book Demo</button>
                    </div>
                </div>

                <div class="campus-card" data-title="digital content creator video editing social media youtube reels shorts thumbnails podcast" data-category="design">
                    <div>
                        <div class="campus-card-header">
                            <div class="campus-card-icon"><i class="fa-solid fa-photo-film"></i></div>
                            <div>
                                <h4 class="campus-card-title">Digital Content Creator</h4>
                                <span class="duration-badge">3 Months Duration</span>
                            </div>
                        </div>
                        <p class="campus-card-desc">Learn short-form video editing, thumbnail design, script writing, YouTube channel optimization, and social media branding.</p>
                        <div class="campus-card-tags">
                            <span class="tag-item">Premiere Pro</span>
                            <span class="tag-item">Canva/Photoshop</span>
                            <span class="tag-item">YouTube SEO</span>
                            <span class="tag-item">Reels Editing</span>
                        </div>
                    </div>
                    <div class="campus-card-footer">
                        <a href="{{ url('/digital-content-creator') }}" class="btn-view-course">View Course Details</a>
                        <button class="btn-demo-course" onclick="openBox()">Book Demo</button>
                    </div>
                </div>

                <div class="campus-card" data-title="autocad 2D 3D drafting architectural mechanical interior design CAD" data-category="design">
                    <div>
                        <div class="campus-card-header">
                            <div class="campus-card-icon"><i class="fa-solid fa-compass-drafting"></i></div>
                            <div>
                                <h4 class="campus-card-title">Auto CAD (2D & 3D)</h4>
                                <span class="duration-badge">3 Months Duration</span>
                            </div>
                        </div>
                        <p class="campus-card-desc">Master 2D precision drafting, 3D modeling, architectural floor plans, elevation views, and mechanical CAD engineering drawings.</p>
                        <div class="campus-card-tags">
                            <span class="tag-item">AutoCAD 2D</span>
                            <span class="tag-item">AutoCAD 3D</span>
                            <span class="tag-item">Architectural</span>
                            <span class="tag-item">Drafting</span>
                        </div>
                    </div>
                    <div class="campus-card-footer">
                        <a href="{{ url('/autocad') }}" class="btn-view-course">View Course Details</a>
                        <button class="btn-demo-course" onclick="openBox()">Book Demo</button>
                    </div>
                </div>

            </div>
        </div>

        <!-- 2. CMS & Web Technologies Courses -->
        <div class="category-block" data-category="web">
            <h3 class="courses-category-title"><i class="fa-solid fa-code"></i> CMS & Web Technologies Courses</h3>
            <div class="campus-cards-grid">

                <div class="campus-card" data-title="web development frontend backend javascript html css database apis git" data-category="web">
                    <div>
                        <div class="campus-card-header">
                            <div class="campus-card-icon"><i class="fa-solid fa-code"></i></div>
                            <div>
                                <h4 class="campus-card-title">Web Development</h4>
                                <span class="duration-badge">4 Months Duration</span>
                            </div>
                        </div>
                        <p class="campus-card-desc">Build dynamic interactive web applications with HTML5, CSS3, JavaScript ES6+, REST APIs, Git, and SQL database integration.</p>
                        <div class="campus-card-tags">
                            <span class="tag-item">JavaScript ES6</span>
                            <span class="tag-item">REST APIs</span>
                            <span class="tag-item">Git / GitHub</span>
                            <span class="tag-item">Databases</span>
                        </div>
                    </div>
                    <div class="campus-card-footer">
                        <a href="{{ url('/web-development') }}" class="btn-view-course">View Course Details</a>
                        <button class="btn-demo-course" onclick="openBox()">Book Demo</button>
                    </div>
                </div>

                <div class="campus-card" data-title="fullstack full stack web development frontend backend react node express mongodb sql deployment" data-category="web">
                    <div>
                        <div class="campus-card-header">
                            <div class="campus-card-icon"><i class="fa-solid fa-layer-group"></i></div>
                            <div>
                                <h4 class="campus-card-title">Full Stack Development</h4>
                                <span class="duration-badge">6 Months Duration</span>
                            </div>
                        </div>
                        <p class="campus-card-desc">Complete end-to-end full stack web engineering covering frontend UI, server-side APIs, database architecture, authentication, and cloud deployment.</p>
                        <div class="campus-card-tags">
                            <span class="tag-item">Frontend & Backend</span>
                            <span class="tag-item">SQL & NoSQL</span>
                            <span class="tag-item">Auth & Security</span>
                            <span class="tag-item">Cloud Hosting</span>
                        </div>
                    </div>
                    <div class="campus-card-footer">
                        <a href="{{ url('/fullstack-web-development') }}" class="btn-view-course">View Course Details</a>
                        <button class="btn-demo-course" onclick="openBox()">Book Demo</button>
                    </div>
                </div>

                <div class="campus-card" data-title="MERN stack mongodb express react node javascript fullstack web app" data-category="web">
                    <div>
                        <div class="campus-card-header">
                            <div class="campus-card-icon"><i class="fa-brands fa-react"></i></div>
                            <div>
                                <h4 class="campus-card-title">MERN Stack Development</h4>
                                <span class="duration-badge">6 Months Duration</span>
                            </div>
                        </div>
                        <p class="campus-card-desc">Build modern single-page applications (SPAs) and SaaS platforms with MongoDB, Express.js, React.js, and Node.js.</p>
                        <div class="campus-card-tags">
                            <span class="tag-item">React.js</span>
                            <span class="tag-item">Node.js</span>
                            <span class="tag-item">Express.js</span>
                            <span class="tag-item">MongoDB</span>
                        </div>
                    </div>
                    <div class="campus-card-footer">
                        <a href="{{ url('/mern-stack') }}" class="btn-view-course">View Course Details</a>
                        <button class="btn-demo-course" onclick="openBox()">Book Demo</button>
                    </div>
                </div>

                <div class="campus-card" data-title="MEAN stack mongodb express angular node javascript fullstack enterprise" data-category="web">
                    <div>
                        <div class="campus-card-header">
                            <div class="campus-card-icon"><i class="fa-brands fa-angular"></i></div>
                            <div>
                                <h4 class="campus-card-title">MEAN Stack Development</h4>
                                <span class="duration-badge">6 Months Duration</span>
                            </div>
                        </div>
                        <p class="campus-card-desc">Enterprise full-stack training with MongoDB, Express.js, Angular TypeScript framework, and Node.js backend services.</p>
                        <div class="campus-card-tags">
                            <span class="tag-item">Angular</span>
                            <span class="tag-item">Node.js</span>
                            <span class="tag-item">TypeScript</span>
                            <span class="tag-item">MongoDB</span>
                        </div>
                    </div>
                    <div class="campus-card-footer">
                        <a href="{{ url('/mean-stack') }}" class="btn-view-course">View Course Details</a>
                        <button class="btn-demo-course" onclick="openBox()">Book Demo</button>
                    </div>
                </div>

                <div class="campus-card" data-title="PHP training mysql core php oop backend server side web development crud" data-category="web">
                    <div>
                        <div class="campus-card-header">
                            <div class="campus-card-icon"><i class="fa-brands fa-php"></i></div>
                            <div>
                                <h4 class="campus-card-title">PHP Training</h4>
                                <span class="duration-badge">3 Months Duration</span>
                            </div>
                        </div>
                        <p class="campus-card-desc">Learn core & object-oriented PHP, MySQL database design, form processing, session management, and custom CRUD web application development.</p>
                        <div class="campus-card-tags">
                            <span class="tag-item">Core & OOP PHP</span>
                            <span class="tag-item">MySQL</span>
                            <span class="tag-item">Sessions & Cookies</span>
                            <span class="tag-item">CRUD Apps</span>
                        </div>
                    </div>
                    <div class="campus-card-footer">
                        <a href="{{ url('/php-training') }}" class="btn-view-course">View Course Details</a>
                        <button class="btn-demo-course" onclick="openBox()">Book Demo</button>
                    </div>
                </div>

                <div class="campus-card" data-title="wordpress cms website development elementor woocommerce blogging ecommerce" data-category="web">
                    <div>
                        <div class="campus-card-header">
                            <div class="campus-card-icon"><i class="fa-brands fa-wordpress"></i></div>
                            <div>
                                <h4 class="campus-card-title">WordPress Course</h4>
                                <span class="duration-badge">2 Months Duration</span>
                            </div>
                        </div>
                        <p class="campus-card-desc">Build professional corporate websites, blogs, and WooCommerce e-commerce online stores without complex coding using WordPress & Elementor.</p>
                        <div class="campus-card-tags">
                            <span class="tag-item">Elementor Pro</span>
                            <span class="tag-item">WooCommerce</span>
                            <span class="tag-item">Plugin Dev</span>
                            <span class="tag-item">SEO & Security</span>
                        </div>
                    </div>
                    <div class="campus-card-footer">
                        <a href="{{ url('/wordpress') }}" class="btn-view-course">View Course Details</a>
                        <button class="btn-demo-course" onclick="openBox()">Book Demo</button>
                    </div>
                </div>

            </div>
        </div>

        <!-- 3. Digital Marketing Courses -->
        <div class="category-block" data-category="marketing">
            <h3 class="courses-category-title"><i class="fa-solid fa-bullhorn"></i> Digital Marketing Courses</h3>
            <div class="campus-cards-grid">

                <div class="campus-card" data-title="digital marketing seo sem ppc meta ads google analytics social media email lead generation" data-category="marketing">
                    <div>
                        <div class="campus-card-header">
                            <div class="campus-card-icon"><i class="fa-solid fa-bullhorn"></i></div>
                            <div>
                                <h4 class="campus-card-title">Digital Marketing</h4>
                                <span class="duration-badge">3-6 Months Duration</span>
                            </div>
                        </div>
                        <p class="campus-card-desc">Complete 360° digital marketing program: SEO, Meta Ads Manager, Google Ads PPC, Content Marketing, Lead Gen, and Google Analytics 4.</p>
                        <div class="campus-card-tags">
                            <span class="tag-item">SEO & SEM</span>
                            <span class="tag-item">Google & Meta Ads</span>
                            <span class="tag-item">GA4 Analytics</span>
                            <span class="tag-item">Lead Gen</span>
                        </div>
                    </div>
                    <div class="campus-card-footer">
                        <a href="{{ url('/digital-marketing') }}" class="btn-view-course">View Course Details</a>
                        <button class="btn-demo-course" onclick="openBox()">Book Demo</button>
                    </div>
                </div>

                <div class="campus-card" data-title="social media marketing smm instagram facebook linkedin ads branding viral content strategy" data-category="marketing">
                    <div>
                        <div class="campus-card-header">
                            <div class="campus-card-icon"><i class="fa-solid fa-hashtag"></i></div>
                            <div>
                                <h4 class="campus-card-title">Social Media Marketing</h4>
                                <span class="duration-badge">3 Months Duration</span>
                            </div>
                        </div>
                        <p class="campus-card-desc">Learn brand growth, viral content strategy, paid ad campaign optimization, and influencer marketing across Instagram, Facebook & LinkedIn.</p>
                        <div class="campus-card-tags">
                            <span class="tag-item">Instagram Ads</span>
                            <span class="tag-item">Meta Business Suite</span>
                            <span class="tag-item">SMM Strategy</span>
                            <span class="tag-item">Branding</span>
                        </div>
                    </div>
                    <div class="campus-card-footer">
                        <a href="{{ url('/social-media-marketing') }}" class="btn-view-course">View Course Details</a>
                        <button class="btn-demo-course" onclick="openBox()">Book Demo</button>
                    </div>
                </div>

                <div class="campus-card" data-title="SEO course search engine optimization onpage offpage technical seo keywords google ranking search console" data-category="marketing">
                    <div>
                        <div class="campus-card-header">
                            <div class="campus-card-icon"><i class="fa-solid fa-chart-line"></i></div>
                            <div>
                                <h4 class="campus-card-title">SEO Course</h4>
                                <span class="duration-badge">3 Months Duration</span>
                            </div>
                        </div>
                        <p class="campus-card-desc">Master On-Page, Off-Page, Technical SEO, keyword research, link building, Schema markup, and Google Search Console indexing.</p>
                        <div class="campus-card-tags">
                            <span class="tag-item">On-Page & Off-Page</span>
                            <span class="tag-item">Technical SEO</span>
                            <span class="tag-item">Search Console</span>
                            <span class="tag-item">Backlinks</span>
                        </div>
                    </div>
                    <div class="campus-card-footer">
                        <a href="{{ url('/seo-course') }}" class="btn-view-course">View Course Details</a>
                        <button class="btn-demo-course" onclick="openBox()">Book Demo</button>
                    </div>
                </div>

            </div>
        </div>

        <!-- 4. Data Science & Security Courses -->
        <div class="category-block" data-category="data">
            <h3 class="courses-category-title"><i class="fa-solid fa-shield-halved"></i> Data Science & Security Courses</h3>
            <div class="campus-cards-grid">

                <div class="campus-card" data-title="data science business analytics python pandas sql power bi visualization statistics dashboard" data-category="data">
                    <div>
                        <div class="campus-card-header">
                            <div class="campus-card-icon"><i class="fa-solid fa-chart-pie"></i></div>
                            <div>
                                <h4 class="campus-card-title">Data Science & Business Analytics</h4>
                                <span class="duration-badge">6 Months Duration</span>
                            </div>
                        </div>
                        <p class="campus-card-desc">Learn data analysis, statistical modeling, Python Pandas/NumPy, SQL database querying, and Power BI business dashboards.</p>
                        <div class="campus-card-tags">
                            <span class="tag-item">Python & Pandas</span>
                            <span class="tag-item">Power BI</span>
                            <span class="tag-item">SQL Queries</span>
                            <span class="tag-item">Statistics</span>
                        </div>
                    </div>
                    <div class="campus-card-footer">
                        <a href="{{ url('/business-analytics') }}" class="btn-view-course">View Course Details</a>
                        <button class="btn-demo-course" onclick="openBox()">Book Demo</button>
                    </div>
                </div>

                <div class="campus-card" data-title="data science machine learning AI artificial intelligence python scikit-learn deep learning neural networks" data-category="data">
                    <div>
                        <div class="campus-card-header">
                            <div class="campus-card-icon"><i class="fa-solid fa-brain"></i></div>
                            <div>
                                <h4 class="campus-card-title">Data Science & Machine Learning</h4>
                                <span class="duration-badge">6 Months Duration</span>
                            </div>
                        </div>
                        <p class="campus-card-desc">Master predictive modeling, ML algorithms, neural networks, computer vision, NLP, and AI applications in Python.</p>
                        <div class="campus-card-tags">
                            <span class="tag-item">Python AI</span>
                            <span class="tag-item">Scikit-Learn</span>
                            <span class="tag-item">Deep Learning</span>
                            <span class="tag-item">Predictive Models</span>
                        </div>
                    </div>
                    <div class="campus-card-footer">
                        <a href="{{ url('/data-science-machine-learning') }}" class="btn-view-course">View Course Details</a>
                        <button class="btn-demo-course" onclick="openBox()">Book Demo</button>
                    </div>
                </div>

                <div class="campus-card" data-title="data analytics power bi excel sql dashboard data visualization reporting business intelligence" data-category="data">
                    <div>
                        <div class="campus-card-header">
                            <div class="campus-card-icon"><i class="fa-solid fa-table-cells"></i></div>
                            <div>
                                <h4 class="campus-card-title">Data Analytics</h4>
                                <span class="duration-badge">3 Months Duration</span>
                            </div>
                        </div>
                        <p class="campus-card-desc">Clean, transform, analyze, and visualize business data using Advanced Excel, SQL queries, Power BI, and interactive dashboards.</p>
                        <div class="campus-card-tags">
                            <span class="tag-item">Advanced Excel</span>
                            <span class="tag-item">Power BI</span>
                            <span class="tag-item">SQL Queries</span>
                            <span class="tag-item">Dashboards</span>
                        </div>
                    </div>
                    <div class="campus-card-footer">
                        <a href="{{ url('/data-analytics') }}" class="btn-view-course">View Course Details</a>
                        <button class="btn-demo-course" onclick="openBox()">Book Demo</button>
                    </div>
                </div>

                <div class="campus-card" data-title="cyber security network security penetration testing ethical hacking defense firewalls wireshark" data-category="data">
                    <div>
                        <div class="campus-card-header">
                            <div class="campus-card-icon"><i class="fa-solid fa-shield-halved"></i></div>
                            <div>
                                <h4 class="campus-card-title">Complete Cyber Security Course</h4>
                                <span class="duration-badge">6 Months Duration</span>
                            </div>
                        </div>
                        <p class="campus-card-desc">Learn network defense, vulnerability assessment, threat analysis, cryptography, system hardening, firewalls, and incident response.</p>
                        <div class="campus-card-tags">
                            <span class="tag-item">Network Security</span>
                            <span class="tag-item">Cryptography</span>
                            <span class="tag-item">Wireshark</span>
                            <span class="tag-item">Firewalls</span>
                        </div>
                    </div>
                    <div class="campus-card-footer">
                        <a href="{{ url('/cyber-security') }}" class="btn-view-course">View Course Details</a>
                        <button class="btn-demo-course" onclick="openBox()">Book Demo</button>
                    </div>
                </div>

                <div class="campus-card" data-title="ethical hacking kali linux penetration testing vulnerability assessment metasploit burp suite bug bounty" data-category="data">
                    <div>
                        <div class="campus-card-header">
                            <div class="campus-card-icon"><i class="fa-solid fa-user-ninja"></i></div>
                            <div>
                                <h4 class="campus-card-title">Ethical Hacking</h4>
                                <span class="duration-badge">6 Months Duration</span>
                            </div>
                        </div>
                        <p class="campus-card-desc">Hands-on penetration testing, Kali Linux security tools, web application security testing, bug bounty hunting, and Metasploit exploitation.</p>
                        <div class="campus-card-tags">
                            <span class="tag-item">Kali Linux</span>
                            <span class="tag-item">Penetration Testing</span>
                            <span class="tag-item">Burp Suite</span>
                            <span class="tag-item">Metasploit</span>
                        </div>
                    </div>
                    <div class="campus-card-footer">
                        <a href="{{ url('/ethical-hacking') }}" class="btn-view-course">View Course Details</a>
                        <button class="btn-demo-course" onclick="openBox()">Book Demo</button>
                    </div>
                </div>

                <div class="campus-card" data-title="software engineering python django flask OOP APIs algorithms web development" data-category="data">
                    <div>
                        <div class="campus-card-header">
                            <div class="campus-card-icon"><i class="fa-brands fa-python"></i></div>
                            <div>
                                <h4 class="campus-card-title">Software Engineering With Python</h4>
                                <span class="duration-badge">6 Months Duration</span>
                            </div>
                        </div>
                        <p class="campus-card-desc">Build production-ready backend software applications, scalable REST APIs, and database architectures using Python 3 & Django framework.</p>
                        <div class="campus-card-tags">
                            <span class="tag-item">Python 3</span>
                            <span class="tag-item">Django / Flask</span>
                            <span class="tag-item">OOP & APIs</span>
                            <span class="tag-item">Software Architecture</span>
                        </div>
                    </div>
                    <div class="campus-card-footer">
                        <a href="{{ url('/software-engineering') }}" class="btn-view-course">View Course Details</a>
                        <button class="btn-demo-course" onclick="openBox()">Book Demo</button>
                    </div>
                </div>

            </div>
        </div>

        <!-- 5. Computer Science & DevOps Courses -->
        <div class="category-block" data-category="cs">
            <h3 class="courses-category-title"><i class="fa-solid fa-server"></i> Computer Science & DevOps Courses</h3>
            <div class="campus-cards-grid">

                <div class="campus-card" data-title="system design operating systems architecture scalability load balancing microservices caching distributed systems" data-category="cs">
                    <div>
                        <div class="campus-card-header">
                            <div class="campus-card-icon"><i class="fa-solid fa-network-wired"></i></div>
                            <div>
                                <h4 class="campus-card-title">System Design & Operating Systems</h4>
                                <span class="duration-badge">3 Months Duration</span>
                            </div>
                        </div>
                        <p class="campus-card-desc">Understand high-level system architecture, distributed systems, caching strategies, load balancers, database sharding, and OS internals.</p>
                        <div class="campus-card-tags">
                            <span class="tag-item">Distributed Systems</span>
                            <span class="tag-item">Microservices</span>
                            <span class="tag-item">OS Internals</span>
                            <span class="tag-item">Scalability</span>
                        </div>
                    </div>
                    <div class="campus-card-footer">
                        <a href="{{ url('/system-design') }}" class="btn-view-course">View Course Details</a>
                        <button class="btn-demo-course" onclick="openBox()">Book Demo</button>
                    </div>
                </div>

                <div class="campus-card" data-title="data structures algorithms DSA python problem solving coding interviews leetcode arrays graphs trees" data-category="cs">
                    <div>
                        <div class="campus-card-header">
                            <div class="campus-card-icon"><i class="fa-solid fa-cubes-stacked"></i></div>
                            <div>
                                <h4 class="campus-card-title">Data Structures & Algorithms In Python</h4>
                                <span class="duration-badge">4 Months Duration</span>
                            </div>
                        </div>
                        <p class="campus-card-desc">Crack tech coding interviews with deep problem solving in Arrays, Linked Lists, Trees, Graphs, Dynamic Programming & Sorting algorithms.</p>
                        <div class="campus-card-tags">
                            <span class="tag-item">Arrays & Trees</span>
                            <span class="tag-item">Dynamic Programming</span>
                            <span class="tag-item">LeetCode Practice</span>
                            <span class="tag-item">Graph Algorithms</span>
                        </div>
                    </div>
                    <div class="campus-card-footer">
                        <a href="{{ url('/data-structures') }}" class="btn-view-course">View Course Details</a>
                        <button class="btn-demo-course" onclick="openBox()">Book Demo</button>
                    </div>
                </div>

                <div class="campus-card" data-title="devops course docker kubernetes jenkins CI CD aws cloud terraform containerization automation" data-category="cs">
                    <div>
                        <div class="campus-card-header">
                            <div class="campus-card-icon"><i class="fa-solid fa-server"></i></div>
                            <div>
                                <h4 class="campus-card-title">DevOps Course</h4>
                                <span class="duration-badge">6 Months Duration</span>
                            </div>
                        </div>
                        <p class="campus-card-desc">Master continuous integration & deployment (CI/CD), Docker containerization, Kubernetes cluster orchestration, and AWS cloud management.</p>
                        <div class="campus-card-tags">
                            <span class="tag-item">Docker & K8s</span>
                            <span class="tag-item">Jenkins CI/CD</span>
                            <span class="tag-item">AWS Cloud</span>
                            <span class="tag-item">Terraform</span>
                        </div>
                    </div>
                    <div class="campus-card-footer">
                        <a href="{{ url('/devops-course') }}" class="btn-view-course">View Course Details</a>
                        <button class="btn-demo-course" onclick="openBox()">Book Demo</button>
                    </div>
                </div>

            </div>
        </div>

    </div>
</section>

<!-- Why Choose Netcoder On-Campus -->
<section class="why-oncampus">
    <div class="container text-center">
        <h2 style="font-weight: 800; font-size: 2.2rem; color: #0f172a;">Why Study On-Campus at Netcoder Dharamshala?</h2>
        <p style="max-width: 720px; margin: 12px auto 0; color: #64748b; font-size: 1.05rem;">Experience immersive classroom learning with modern high-performance computer labs, personalized 1-on-1 trainer guidance, real project builds, and placement assistance.</p>
        
        <div class="why-grid">
            <div class="why-item">
                <div class="why-icon-box"><i class="fa-solid fa-laptop-code"></i></div>
                <h4>100% Practical Labs</h4>
                <p>Learn by doing with dedicated individual workstations and real hands-on industry projects from day one.</p>
            </div>
            <div class="why-item">
                <div class="why-icon-box"><i class="fa-solid fa-chalkboard-user"></i></div>
                <h4>1-on-1 Mentorship</h4>
                <p>Get direct personalized attention and instant doubt resolution from experienced industry trainers with small batch sizes.</p>
            </div>
            <div class="why-item">
                <div class="why-icon-box"><i class="fa-solid fa-briefcase"></i></div>
                <h4>Placement Assistance</h4>
                <p>Resume building, mock technical interviews, portfolio creation, and direct internship & job placements.</p>
            </div>
            <div class="why-item">
                <div class="why-icon-box"><i class="fa-solid fa-certificate"></i></div>
                <h4>Recognized Certification</h4>
                <p>Earn industry-recognized course completion certificates to boost your resume and LinkedIn profile.</p>
            </div>
        </div>
    </div>
</section>

<script>
    function filterCourses() {
        const query = document.getElementById('courseSearchInput').value.toLowerCase().trim();
        const cards = document.querySelectorAll('.campus-card');

        cards.forEach(card => {
            const title = card.getAttribute('data-title').toLowerCase();
            const text = card.textContent.toLowerCase();
            if (query === '' || title.includes(query) || text.includes(query)) {
                card.style.display = 'flex';
            } else {
                card.style.display = 'none';
            }
        });

        // Hide category headers if all child cards are hidden
        const blocks = document.querySelectorAll('.category-block');
        blocks.forEach(block => {
            const visibleCards = block.querySelectorAll('.campus-card[style*="display: flex"], .campus-card:not([style*="display: none"])');
            if (visibleCards.length === 0 && query !== '') {
                block.style.display = 'none';
            } else {
                block.style.display = 'block';
            }
        });
    }

    function filterCategory(cat, btn) {
        document.querySelectorAll('.cat-btn').forEach(b => b.classList.remove('active'));
        btn.classList.add('active');

        // Clear search input when switching tabs
        document.getElementById('courseSearchInput').value = '';

        const blocks = document.querySelectorAll('.category-block');
        blocks.forEach(block => {
            if (cat === 'all' || block.getAttribute('data-category') === cat) {
                block.style.display = 'block';
                block.querySelectorAll('.campus-card').forEach(c => c.style.display = 'flex');
            } else {
                block.style.display = 'none';
            }
        });
    }
</script>
@endsection
