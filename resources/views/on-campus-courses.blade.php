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
    .oncampus-hero {
        background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
        color: #ffffff;
        padding: 60px 20px;
        text-align: center;
        border-bottom: 4px solid var(--first-color, #ff5532);
    }
    .oncampus-hero h1 {
        font-size: 2.5rem;
        font-weight: 700;
        margin-bottom: 15px;
        color: #ffffff;
    }
    .oncampus-hero p {
        font-size: 1.1rem;
        max-width: 800px;
        margin: 0 auto 25px;
        color: #cbd5e1;
        line-height: 1.6;
    }
    .oncampus-badge {
        display: inline-block;
        background: rgba(255, 85, 50, 0.15);
        color: var(--first-color, #ff5532);
        padding: 6px 16px;
        border-radius: 50px;
        font-size: 0.9rem;
        font-weight: 600;
        margin-bottom: 15px;
        border: 1px solid rgba(255, 85, 50, 0.3);
    }

    .search-filter-wrapper {
        max-width: 700px;
        margin: 0 auto;
        display: flex;
        gap: 10px;
        background: #ffffff;
        padding: 8px;
        border-radius: 50px;
        box-shadow: 0 10px 25px rgba(0,0,0,0.15);
    }
    .search-filter-wrapper input {
        border: none;
        outline: none;
        padding: 12px 20px;
        font-size: 1rem;
        flex: 1;
        border-radius: 50px;
    }
    .search-filter-wrapper button {
        background: var(--first-color, #ff5532);
        color: #fff;
        border: none;
        padding: 12px 28px;
        border-radius: 50px;
        font-weight: 600;
        cursor: pointer;
        transition: 0.3s;
    }
    .search-filter-wrapper button:hover {
        background: #e04423;
    }

    .category-tabs {
        display: flex;
        justify-content: center;
        flex-wrap: wrap;
        gap: 10px;
        margin: 30px 0 20px;
    }
    .cat-btn {
        background: #f1f5f9;
        color: #334155;
        border: 1px solid #cbd5e1;
        padding: 10px 20px;
        border-radius: 30px;
        font-weight: 500;
        font-size: 0.9rem;
        cursor: pointer;
        transition: all 0.3s ease;
    }
    .cat-btn.active, .cat-btn:hover {
        background: var(--first-color, #ff5532);
        color: #ffffff;
        border-color: var(--first-color, #ff5532);
        box-shadow: 0 4px 12px rgba(255, 85, 50, 0.25);
    }

    .course-grid-section {
        padding: 40px 20px 70px;
        background: #f8fafc;
    }
    .courses-category-title {
        font-size: 1.8rem;
        font-weight: 700;
        color: #0f172a;
        margin-bottom: 25px;
        position: relative;
        padding-bottom: 10px;
    }
    .courses-category-title::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 0;
        width: 60px;
        height: 4px;
        background: var(--first-color, #ff5532);
        border-radius: 2px;
    }

    .campus-cards-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
        gap: 25px;
        margin-bottom: 45px;
    }

    .campus-card {
        background: #ffffff;
        border-radius: 12px;
        padding: 25px;
        box-shadow: 0 5px 20px rgba(0,0,0,0.05);
        border: 1px solid #e2e8f0;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    .campus-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 30px rgba(0,0,0,0.1);
        border-color: var(--first-color, #ff5532);
    }

    .campus-card-header {
        display: flex;
        align-items: center;
        gap: 15px;
        margin-bottom: 15px;
    }
    .campus-card-icon {
        width: 50px;
        height: 50px;
        border-radius: 10px;
        background: rgba(255, 85, 50, 0.1);
        color: var(--first-color, #ff5532);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
        flex-shrink: 0;
    }
    .campus-card-title {
        font-size: 1.25rem;
        font-weight: 700;
        color: #1e293b;
        margin: 0;
        line-height: 1.3;
    }
    .campus-card-desc {
        color: #64748b;
        font-size: 0.9rem;
        line-height: 1.5;
        margin-bottom: 18px;
    }

    .campus-card-tags {
        display: flex;
        flex-wrap: wrap;
        gap: 6px;
        margin-bottom: 20px;
    }
    .tag-item {
        background: #f1f5f9;
        color: #475569;
        padding: 4px 10px;
        border-radius: 4px;
        font-size: 0.78rem;
        font-weight: 500;
    }

    .campus-card-footer {
        display: flex;
        gap: 10px;
        align-items: center;
        margin-top: auto;
    }
    .btn-view-course {
        flex: 1;
        text-align: center;
        background: var(--first-color, #ff5532);
        color: #ffffff;
        padding: 10px;
        border-radius: 6px;
        text-decoration: none;
        font-weight: 600;
        font-size: 0.88rem;
        transition: 0.3s;
    }
    .btn-view-course:hover {
        background: #e04423;
        color: #ffffff;
    }
    .btn-demo-course {
        background: transparent;
        color: var(--first-color, #ff5532);
        border: 1px solid var(--first-color, #ff5532);
        padding: 9px 12px;
        border-radius: 6px;
        font-weight: 600;
        font-size: 0.88rem;
        cursor: pointer;
        transition: 0.3s;
    }
    .btn-demo-course:hover {
        background: rgba(255, 85, 50, 0.1);
    }

    .why-oncampus {
        background: #ffffff;
        padding: 60px 20px;
    }
    .why-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
        gap: 30px;
        margin-top: 40px;
    }
    .why-item {
        text-align: center;
        padding: 25px;
        background: #f8fafc;
        border-radius: 12px;
        border: 1px solid #e2e8f0;
    }
    .why-item i {
        font-size: 2.5rem;
        color: var(--first-color, #ff5532);
        margin-bottom: 15px;
    }
    .why-item h4 {
        font-size: 1.15rem;
        font-weight: 600;
        margin-bottom: 10px;
        color: #1e293b;
    }
    .why-item p {
        color: #64748b;
        font-size: 0.9rem;
    }
</style>

<!-- Hero Section -->
<section class="oncampus-hero">
    <div class="container">
        <span class="oncampus-badge"><i class="fa-solid fa-graduation-cap"></i> 100% Practical On-Campus Learning</span>
        <h1>On-Campus Courses in Dharamshala</h1>
        <p>Gain job-ready technical, design, multimedia, and digital marketing skills with live practical projects, expert 1-on-1 mentorship, and placement assistance at Netcoder Technology Institute.</p>
        
        <div class="search-filter-wrapper">
            <input type="text" id="courseSearchInput" placeholder="Search course by name, topic, or technology (e.g. Python, UI/UX, MERN)..." onkeyup="filterCourses()">
            <button type="button" onclick="filterCourses()"><i class="fa-solid fa-magnifying-glass"></i> Search</button>
        </div>
    </div>
</section>

<!-- Category Filter Pills -->
<div class="container">
    <div class="category-tabs">
        <button class="cat-btn active" onclick="filterCategory('all', this)">All Courses (26)</button>
        <button class="cat-btn" onclick="filterCategory('design', this)">Design & Multimedia (8)</button>
        <button class="cat-btn" onclick="filterCategory('web', this)">CMS & Web Technologies (6)</button>
        <button class="cat-btn" onclick="filterCategory('marketing', this)">Digital Marketing (3)</button>
        <button class="cat-btn" onclick="filterCategory('data', this)">Data Science & Security (6)</button>
        <button class="cat-btn" onclick="filterCategory('cs', this)">Computer Science & DevOps (3)</button>
    </div>
</div>

<!-- Course List Section -->
<section class="course-grid-section">
    <div class="container">

        <!-- 1. Design & Multimedia Courses -->
        <div class="category-block" data-category="design">
            <h3 class="courses-category-title">Design & Multimedia Courses</h3>
            <div class="campus-cards-grid">

                <div class="campus-card" data-title="graphic designing foundation" data-category="design">
                    <div>
                        <div class="campus-card-header">
                            <div class="campus-card-icon"><i class="fa-solid fa-palette"></i></div>
                            <h4 class="campus-card-title">Graphic Designing</h4>
                        </div>
                        <p class="campus-card-desc">Master visual branding, vector graphics, typography, banner design, and photo editing using Photoshop & Illustrator.</p>
                        <div class="campus-card-tags">
                            <span class="tag-item">Photoshop</span>
                            <span class="tag-item">Illustrator</span>
                            <span class="tag-item">Branding</span>
                            <span class="tag-item">3 Months</span>
                        </div>
                    </div>
                    <div class="campus-card-footer">
                        <a href="{{ url('/foundation-graphic') }}" class="btn-view-course">View Course</a>
                        <button class="btn-demo-course" onclick="openBox()">Book Demo</button>
                    </div>
                </div>

                <div class="campus-card" data-title="web designing UI frontend HTML CSS responsive" data-category="design">
                    <div>
                        <div class="campus-card-header">
                            <div class="campus-card-icon"><i class="fa-solid fa-laptop-code"></i></div>
                            <h4 class="campus-card-title">Web Designing</h4>
                        </div>
                        <p class="campus-card-desc">Learn responsive web design, layout structure, HTML5, CSS3, Flexbox, Grid, JavaScript basics, and UI styling.</p>
                        <div class="campus-card-tags">
                            <span class="tag-item">HTML5 & CSS3</span>
                            <span class="tag-item">JavaScript</span>
                            <span class="tag-item">Flexbox/Grid</span>
                            <span class="tag-item">3 Months</span>
                        </div>
                    </div>
                    <div class="campus-card-footer">
                        <a href="{{ url('/web-designing') }}" class="btn-view-course">View Course</a>
                        <button class="btn-demo-course" onclick="openBox()">Book Demo</button>
                    </div>
                </div>

                <div class="campus-card" data-title="UI UX design user experience user interface figma wireframing prototyping" data-category="design">
                    <div>
                        <div class="campus-card-header">
                            <div class="campus-card-icon"><i class="fa-solid fa-figma"></i></div>
                            <h4 class="campus-card-title">UI & UX Design</h4>
                        </div>
                        <p class="campus-card-desc">User research, wireframing, interactive prototyping, design systems, and mobile app UI creation with Figma.</p>
                        <div class="campus-card-tags">
                            <span class="tag-item">Figma</span>
                            <span class="tag-item">Wireframing</span>
                            <span class="tag-item">Prototyping</span>
                            <span class="tag-item">3 Months</span>
                        </div>
                    </div>
                    <div class="campus-card-footer">
                        <a href="{{ url('/ui-ux') }}" class="btn-view-course">View Course</a>
                        <button class="btn-demo-course" onclick="openBox()">Book Demo</button>
                    </div>
                </div>

                <div class="campus-card" data-title="2D 3D animation motion graphics premiere after effects blender" data-category="design">
                    <div>
                        <div class="campus-card-header">
                            <div class="campus-card-icon"><i class="fa-solid fa-film"></i></div>
                            <h4 class="campus-card-title">2D/3D Animation</h4>
                        </div>
                        <p class="campus-card-desc">Comprehensive animation training covering character rigging, 3D modeling, lighting, keyframing, and video editing.</p>
                        <div class="campus-card-tags">
                            <span class="tag-item">After Effects</span>
                            <span class="tag-item">Blender</span>
                            <span class="tag-item">Character Rigging</span>
                            <span class="tag-item">6 Months</span>
                        </div>
                    </div>
                    <div class="campus-card-footer">
                        <a href="{{ url('/animation') }}" class="btn-view-course">View Course</a>
                        <button class="btn-demo-course" onclick="openBox()">Book Demo</button>
                    </div>
                </div>

                <div class="campus-card" data-title="motion graphics visual effects vfx video editing after effects" data-category="design">
                    <div>
                        <div class="campus-card-header">
                            <div class="campus-card-icon"><i class="fa-solid fa-clapperboard"></i></div>
                            <h4 class="campus-card-title">Motion Graphics</h4>
                        </div>
                        <p class="campus-card-desc">Create captivating kinetic typography, logo intros, promo videos, dynamic transitions, and visual effects.</p>
                        <div class="campus-card-tags">
                            <span class="tag-item">After Effects</span>
                            <span class="tag-item">Premiere Pro</span>
                            <span class="tag-item">VFX</span>
                            <span class="tag-item">3 Months</span>
                        </div>
                    </div>
                    <div class="campus-card-footer">
                        <a href="{{ url('/motion-graphics') }}" class="btn-view-course">View Course</a>
                        <button class="btn-demo-course" onclick="openBox()">Book Demo</button>
                    </div>
                </div>

                <div class="campus-card" data-title="graphic and web designing combo layout branding website" data-category="design">
                    <div>
                        <div class="campus-card-header">
                            <div class="campus-card-icon"><i class="fa-solid fa-wand-magic-sparkles"></i></div>
                            <h4 class="campus-card-title">Graphics & Web Designing</h4>
                        </div>
                        <p class="campus-card-desc">Dual-specialization program combining graphic design principles with modern frontend web design techniques.</p>
                        <div class="campus-card-tags">
                            <span class="tag-item">Photoshop</span>
                            <span class="tag-item">Illustrator</span>
                            <span class="tag-item">HTML/CSS</span>
                            <span class="tag-item">6 Months</span>
                        </div>
                    </div>
                    <div class="campus-card-footer">
                        <a href="{{ url('/graphic-and-web-designing') }}" class="btn-view-course">View Course</a>
                        <button class="btn-demo-course" onclick="openBox()">Book Demo</button>
                    </div>
                </div>

                <div class="campus-card" data-title="digital content creator video editing social media youtube reels thumbnails" data-category="design">
                    <div>
                        <div class="campus-card-header">
                            <div class="campus-card-icon"><i class="fa-solid fa-photo-film"></i></div>
                            <h4 class="campus-card-title">Digital Content Creator</h4>
                        </div>
                        <p class="campus-card-desc">Learn video editing, thumbnail creation, copywriting, YouTube SEO, podcast editing, and social media branding.</p>
                        <div class="campus-card-tags">
                            <span class="tag-item">Premiere Pro</span>
                            <span class="tag-item">Canva/Photoshop</span>
                            <span class="tag-item">YouTube SEO</span>
                            <span class="tag-item">3 Months</span>
                        </div>
                    </div>
                    <div class="campus-card-footer">
                        <a href="{{ url('/digital-content-creator') }}" class="btn-view-course">View Course</a>
                        <button class="btn-demo-course" onclick="openBox()">Book Demo</button>
                    </div>
                </div>

                <div class="campus-card" data-title="autocad 2D 3D drafting architectural mechanical design CAD" data-category="design">
                    <div>
                        <div class="campus-card-header">
                            <div class="campus-card-icon"><i class="fa-solid fa-compass-drafting"></i></div>
                            <h4 class="campus-card-title">Auto CAD (2D & 3D)</h4>
                        </div>
                        <p class="campus-card-desc">Master 2D drafting, 3D modeling, floor plans, elevation views, mechanical & architectural CAD drawings.</p>
                        <div class="campus-card-tags">
                            <span class="tag-item">AutoCAD 2D</span>
                            <span class="tag-item">AutoCAD 3D</span>
                            <span class="tag-item">Drafting</span>
                            <span class="tag-item">3 Months</span>
                        </div>
                    </div>
                    <div class="campus-card-footer">
                        <a href="{{ url('/autocad') }}" class="btn-view-course">View Course</a>
                        <button class="btn-demo-course" onclick="openBox()">Book Demo</button>
                    </div>
                </div>

            </div>
        </div>

        <!-- 2. CMS & Web Technologies Courses -->
        <div class="category-block" data-category="web">
            <h3 class="courses-category-title">CMS & Web Technologies Courses</h3>
            <div class="campus-cards-grid">

                <div class="campus-card" data-title="web development frontend backend javascript html css database" data-category="web">
                    <div>
                        <div class="campus-card-header">
                            <div class="campus-card-icon"><i class="fa-solid fa-code"></i></div>
                            <h4 class="campus-card-title">Web Development</h4>
                        </div>
                        <p class="campus-card-desc">Build dynamic websites and web apps with HTML5, CSS3, JavaScript ES6, Git, APIs, and backend integration.</p>
                        <div class="campus-card-tags">
                            <span class="tag-item">JavaScript</span>
                            <span class="tag-item">Git/GitHub</span>
                            <span class="tag-item">REST APIs</span>
                            <span class="tag-item">4 Months</span>
                        </div>
                    </div>
                    <div class="campus-card-footer">
                        <a href="{{ url('/web-development') }}" class="btn-view-course">View Course</a>
                        <button class="btn-demo-course" onclick="openBox()">Book Demo</button>
                    </div>
                </div>

                <div class="campus-card" data-title="fullstack full stack web development frontend backend react node express mongodb" data-category="web">
                    <div>
                        <div class="campus-card-header">
                            <div class="campus-card-icon"><i class="fa-solid fa-layer-group"></i></div>
                            <h4 class="campus-card-title">Full Stack Development</h4>
                        </div>
                        <p class="campus-card-desc">End-to-end full stack web engineering covering frontend UI, server side APIs, databases, authentication, and deployment.</p>
                        <div class="campus-card-tags">
                            <span class="tag-item">Frontend & Backend</span>
                            <span class="tag-item">SQL / NoSQL</span>
                            <span class="tag-item">Deployment</span>
                            <span class="tag-item">6 Months</span>
                        </div>
                    </div>
                    <div class="campus-card-footer">
                        <a href="{{ url('/fullstack-web-development') }}" class="btn-view-course">View Course</a>
                        <button class="btn-demo-course" onclick="openBox()">Book Demo</button>
                    </div>
                </div>

                <div class="campus-card" data-title="MERN stack mongodb express react node javascript fullstack" data-category="web">
                    <div>
                        <div class="campus-card-header">
                            <div class="campus-card-icon"><i class="fa-brands fa-react"></i></div>
                            <h4 class="campus-card-title">MERN Stack Development</h4>
                        </div>
                        <p class="campus-card-desc">Build modern single-page applications (SPAs) with MongoDB, Express.js, React.js, and Node.js.</p>
                        <div class="campus-card-tags">
                            <span class="tag-item">React.js</span>
                            <span class="tag-item">Node.js</span>
                            <span class="tag-item">MongoDB</span>
                            <span class="tag-item">6 Months</span>
                        </div>
                    </div>
                    <div class="campus-card-footer">
                        <a href="{{ url('/mern-stack') }}" class="btn-view-course">View Course</a>
                        <button class="btn-demo-course" onclick="openBox()">Book Demo</button>
                    </div>
                </div>

                <div class="campus-card" data-title="MEAN stack mongodb express angular node javascript fullstack" data-category="web">
                    <div>
                        <div class="campus-card-header">
                            <div class="campus-card-icon"><i class="fa-brands fa-angular"></i></div>
                            <h4 class="campus-card-title">MEAN Stack Development</h4>
                        </div>
                        <p class="campus-card-desc">Enterprise full-stack training with MongoDB, Express.js, Angular, and Node.js for scalable web applications.</p>
                        <div class="campus-card-tags">
                            <span class="tag-item">Angular</span>
                            <span class="tag-item">Node.js</span>
                            <span class="tag-item">MongoDB</span>
                            <span class="tag-item">6 Months</span>
                        </div>
                    </div>
                    <div class="campus-card-footer">
                        <a href="{{ url('/mean-stack') }}" class="btn-view-course">View Course</a>
                        <button class="btn-demo-course" onclick="openBox()">Book Demo</button>
                    </div>
                </div>

                <div class="campus-card" data-title="PHP training mysql backend server side web development" data-category="web">
                    <div>
                        <div class="campus-card-header">
                            <div class="campus-card-icon"><i class="fa-brands fa-php"></i></div>
                            <h4 class="campus-card-title">PHP Training</h4>
                        </div>
                        <p class="campus-card-desc">Learn core & advanced PHP, OOP concepts, MySQL database architecture, form handling, sessions, and CRUD operations.</p>
                        <div class="campus-card-tags">
                            <span class="tag-item">Core PHP</span>
                            <span class="tag-item">MySQL</span>
                            <span class="tag-item">OOP</span>
                            <span class="tag-item">3 Months</span>
                        </div>
                    </div>
                    <div class="campus-card-footer">
                        <a href="{{ url('/php-training') }}" class="btn-view-course">View Course</a>
                        <button class="btn-demo-course" onclick="openBox()">Book Demo</button>
                    </div>
                </div>

                <div class="campus-card" data-title="wordpress cms website development elementor woocommerce blogging" data-category="web">
                    <div>
                        <div class="campus-card-header">
                            <div class="campus-card-icon"><i class="fa-brands fa-wordpress"></i></div>
                            <h4 class="campus-card-title">WordPress Course</h4>
                        </div>
                        <p class="campus-card-desc">Create custom business websites, blogs, and WooCommerce e-commerce stores without coding using WordPress & Elementor.</p>
                        <div class="campus-card-tags">
                            <span class="tag-item">Elementor</span>
                            <span class="tag-item">WooCommerce</span>
                            <span class="tag-item">SEO & Security</span>
                            <span class="tag-item">2 Months</span>
                        </div>
                    </div>
                    <div class="campus-card-footer">
                        <a href="{{ url('/wordpress') }}" class="btn-view-course">View Course</a>
                        <button class="btn-demo-course" onclick="openBox()">Book Demo</button>
                    </div>
                </div>

            </div>
        </div>

        <!-- 3. Digital Marketing Courses -->
        <div class="category-block" data-category="marketing">
            <h3 class="courses-category-title">Digital Marketing Courses</h3>
            <div class="campus-cards-grid">

                <div class="campus-card" data-title="digital marketing seo sem ppc meta ads google analytics social media" data-category="marketing">
                    <div>
                        <div class="campus-card-header">
                            <div class="campus-card-icon"><i class="fa-solid fa-bullhorn"></i></div>
                            <h4 class="campus-card-title">Digital Marketing</h4>
                        </div>
                        <p class="campus-card-desc">Complete 360° digital marketing training: SEO, Meta Ads, Google Ads, Content Strategy, Email Marketing & Analytics.</p>
                        <div class="campus-card-tags">
                            <span class="tag-item">SEO & SEM</span>
                            <span class="tag-item">Google & Meta Ads</span>
                            <span class="tag-item">Analytics</span>
                            <span class="tag-item">3-6 Months</span>
                        </div>
                    </div>
                    <div class="campus-card-footer">
                        <a href="{{ url('/digital-marketing') }}" class="btn-view-course">View Course</a>
                        <button class="btn-demo-course" onclick="openBox()">Book Demo</button>
                    </div>
                </div>

                <div class="campus-card" data-title="social media marketing smm instagram facebook linkedin ads branding" data-category="marketing">
                    <div>
                        <div class="campus-card-header">
                            <div class="campus-card-icon"><i class="fa-solid fa-hashtag"></i></div>
                            <h4 class="campus-card-title">Social Media Marketing</h4>
                        </div>
                        <p class="campus-card-desc">Learn brand growth, viral content strategy, paid campaign optimization, and influencer marketing across Instagram, Facebook & LinkedIn.</p>
                        <div class="campus-card-tags">
                            <span class="tag-item">Instagram Marketing</span>
                            <span class="tag-item">Meta Ads Manager</span>
                            <span class="tag-item">SMM Strategy</span>
                            <span class="tag-item">3 Months</span>
                        </div>
                    </div>
                    <div class="campus-card-footer">
                        <a href="{{ url('/social-media-marketing') }}" class="btn-view-course">View Course</a>
                        <button class="btn-demo-course" onclick="openBox()">Book Demo</button>
                    </div>
                </div>

                <div class="campus-card" data-title="SEO course search engine optimization onpage offpage technical seo keywords google ranking" data-category="marketing">
                    <div>
                        <div class="campus-card-header">
                            <div class="campus-card-icon"><i class="fa-solid fa-chart-line"></i></div>
                            <h4 class="campus-card-title">SEO Course</h4>
                        </div>
                        <p class="campus-card-desc">Master On-Page, Off-Page, Technical SEO, keyword research, link building, and Google Search Console optimization.</p>
                        <div class="campus-card-tags">
                            <span class="tag-item">On-Page / Off-Page</span>
                            <span class="tag-item">Technical SEO</span>
                            <span class="tag-item">Google Console</span>
                            <span class="tag-item">3 Months</span>
                        </div>
                    </div>
                    <div class="campus-card-footer">
                        <a href="{{ url('/seo-course') }}" class="btn-view-course">View Course</a>
                        <button class="btn-demo-course" onclick="openBox()">Book Demo</button>
                    </div>
                </div>

            </div>
        </div>

        <!-- 4. Data Science & Security Courses -->
        <div class="category-block" data-category="data">
            <h3 class="courses-category-title">Data Science & Security Courses</h3>
            <div class="campus-cards-grid">

                <div class="campus-card" data-title="data science business analytics python pandas sql power bi visualization" data-category="data">
                    <div>
                        <div class="campus-card-header">
                            <div class="campus-card-icon"><i class="fa-solid fa-chart-pie"></i></div>
                            <h4 class="campus-card-title">Data Science & Business Analytics</h4>
                        </div>
                        <p class="campus-card-desc">Learn data analysis, statistical modeling, Python, SQL, Power BI dashboards, and business insights generation.</p>
                        <div class="campus-card-tags">
                            <span class="tag-item">Python & Pandas</span>
                            <span class="tag-item">Power BI</span>
                            <span class="tag-item">SQL</span>
                            <span class="tag-item">6 Months</span>
                        </div>
                    </div>
                    <div class="campus-card-footer">
                        <a href="{{ url('/business-analytics') }}" class="btn-view-course">View Course</a>
                        <button class="btn-demo-course" onclick="openBox()">Book Demo</button>
                    </div>
                </div>

                <div class="campus-card" data-title="data science machine learning AI artificial intelligence python scikit-learn deep learning" data-category="data">
                    <div>
                        <div class="campus-card-header">
                            <div class="campus-card-icon"><i class="fa-solid fa-brain"></i></div>
                            <h4 class="campus-card-title">Data Science & Machine Learning</h4>
                        </div>
                        <p class="campus-card-desc">Master predictive modeling, ML algorithms, neural networks, computer vision, NLP, and AI applications in Python.</p>
                        <div class="campus-card-tags">
                            <span class="tag-item">Python AI</span>
                            <span class="tag-item">Scikit-Learn</span>
                            <span class="tag-item">Deep Learning</span>
                            <span class="tag-item">6 Months</span>
                        </div>
                    </div>
                    <div class="campus-card-footer">
                        <a href="{{ url('/data-science-machine-learning') }}" class="btn-view-course">View Course</a>
                        <button class="btn-demo-course" onclick="openBox()">Book Demo</button>
                    </div>
                </div>

                <div class="campus-card" data-title="data analytics power bi excel sql dashboard data visualization" data-category="data">
                    <div>
                        <div class="campus-card-header">
                            <div class="campus-card-icon"><i class="fa-solid fa-table-cells"></i></div>
                            <h4 class="campus-card-title">Data Analytics</h4>
                        </div>
                        <p class="campus-card-desc">Clean, transform, analyze, and visualize data using Advanced Excel, SQL queries, Power BI, and interactive dashboards.</p>
                        <div class="campus-card-tags">
                            <span class="tag-item">Advanced Excel</span>
                            <span class="tag-item">Power BI</span>
                            <span class="tag-item">SQL Queries</span>
                            <span class="tag-item">3 Months</span>
                        </div>
                    </div>
                    <div class="campus-card-footer">
                        <a href="{{ url('/data-analytics') }}" class="btn-view-course">View Course</a>
                        <button class="btn-demo-course" onclick="openBox()">Book Demo</button>
                    </div>
                </div>

                <div class="campus-card" data-title="cyber security network security penetration testing ethical hacking defense" data-category="data">
                    <div>
                        <div class="campus-card-header">
                            <div class="campus-card-icon"><i class="fa-solid fa-shield-halved"></i></div>
                            <h4 class="campus-card-title">Complete Cyber Security Course</h4>
                        </div>
                        <p class="campus-card-desc">Learn network security, threat analysis, cryptography, system hardening, firewalls, and incident response.</p>
                        <div class="campus-card-tags">
                            <span class="tag-item">Network Defense</span>
                            <span class="tag-item">Cryptography</span>
                            <span class="tag-item">Wireshark</span>
                            <span class="tag-item">6 Months</span>
                        </div>
                    </div>
                    <div class="campus-card-footer">
                        <a href="{{ url('/cyber-security') }}" class="btn-view-course">View Course</a>
                        <button class="btn-demo-course" onclick="openBox()">Book Demo</button>
                    </div>
                </div>

                <div class="campus-card" data-title="ethical hacking kali linux penetration testing vulnerability assessment Metasploit" data-category="data">
                    <div>
                        <div class="campus-card-header">
                            <div class="campus-card-icon"><i class="fa-solid fa-user-ninja"></i></div>
                            <h4 class="campus-card-title">Ethical Hacking</h4>
                        </div>
                        <p class="campus-card-desc">Hands-on penetration testing, Kali Linux tools, web application security, bug bounty, and Metasploit exploitation.</p>
                        <div class="campus-card-tags">
                            <span class="tag-item">Kali Linux</span>
                            <span class="tag-item">Penetration Testing</span>
                            <span class="tag-item">Burp Suite</span>
                            <span class="tag-item">6 Months</span>
                        </div>
                    </div>
                    <div class="campus-card-footer">
                        <a href="{{ url('/ethical-hacking') }}" class="btn-view-course">View Course</a>
                        <button class="btn-demo-course" onclick="openBox()">Book Demo</button>
                    </div>
                </div>

                <div class="campus-card" data-title="software engineering python django flask OOP APIs algorithms" data-category="data">
                    <div>
                        <div class="campus-card-header">
                            <div class="campus-card-icon"><i class="fa-brands fa-python"></i></div>
                            <h4 class="campus-card-title">Software Engineering With Python</h4>
                        </div>
                        <p class="campus-card-desc">Build production-ready backend software applications, REST APIs, and database architectures using Python & Django.</p>
                        <div class="campus-card-tags">
                            <span class="tag-item">Python 3</span>
                            <span class="tag-item">Django / Flask</span>
                            <span class="tag-item">OOP & APIs</span>
                            <span class="tag-item">6 Months</span>
                        </div>
                    </div>
                    <div class="campus-card-footer">
                        <a href="{{ url('/software-engineering') }}" class="btn-view-course">View Course</a>
                        <button class="btn-demo-course" onclick="openBox()">Book Demo</button>
                    </div>
                </div>

            </div>
        </div>

        <!-- 5. Computer Science & DevOps Courses -->
        <div class="category-block" data-category="cs">
            <h3 class="courses-category-title">Computer Science & DevOps Courses</h3>
            <div class="campus-cards-grid">

                <div class="campus-card" data-title="system design operating systems architecture scalability load balancing microservices" data-category="cs">
                    <div>
                        <div class="campus-card-header">
                            <div class="campus-card-icon"><i class="fa-solid fa-network-wired"></i></div>
                            <h4 class="campus-card-title">System Design & Operating Systems</h4>
                        </div>
                        <p class="campus-card-desc">Understand high-level system architecture, distributed systems, caching, load balancers, database sharding, and OS internals.</p>
                        <div class="campus-card-tags">
                            <span class="tag-item">Distributed Systems</span>
                            <span class="tag-item">Microservices</span>
                            <span class="tag-item">OS Internals</span>
                            <span class="tag-item">3 Months</span>
                        </div>
                    </div>
                    <div class="campus-card-footer">
                        <a href="{{ url('/system-design') }}" class="btn-view-course">View Course</a>
                        <button class="btn-demo-course" onclick="openBox()">Book Demo</button>
                    </div>
                </div>

                <div class="campus-card" data-title="data structures algorithms DSA python problem solving coding interviews" data-category="cs">
                    <div>
                        <div class="campus-card-header">
                            <div class="campus-card-icon"><i class="fa-solid fa-cubes-stacked"></i></div>
                            <h4 class="campus-card-title">Data Structures & Algorithms In Python</h4>
                        </div>
                        <p class="campus-card-desc">Crack coding interviews with deep problem solving in Arrays, Linked Lists, Trees, Graphs, Dynamic Programming & Sorting.</p>
                        <div class="campus-card-tags">
                            <span class="tag-item">Arrays & Trees</span>
                            <span class="tag-item">Dynamic Programming</span>
                            <span class="tag-item">LeetCode Practice</span>
                            <span class="tag-item">4 Months</span>
                        </div>
                    </div>
                    <div class="campus-card-footer">
                        <a href="{{ url('/data-structures') }}" class="btn-view-course">View Course</a>
                        <button class="btn-demo-course" onclick="openBox()">Book Demo</button>
                    </div>
                </div>

                <div class="campus-card" data-title="devops course docker kubernetes jenkins CI CD aws cloud terraform" data-category="cs">
                    <div>
                        <div class="campus-card-header">
                            <div class="campus-card-icon"><i class="fa-solid fa-server"></i></div>
                            <h4 class="campus-card-title">DevOps Course</h4>
                        </div>
                        <p class="campus-card-desc">Master continuous integration & deployment (CI/CD), Docker containerization, Kubernetes orchestration, and AWS cloud management.</p>
                        <div class="campus-card-tags">
                            <span class="tag-item">Docker & K8s</span>
                            <span class="tag-item">Jenkins CI/CD</span>
                            <span class="tag-item">AWS Cloud</span>
                            <span class="tag-item">6 Months</span>
                        </div>
                    </div>
                    <div class="campus-card-footer">
                        <a href="{{ url('/devops-course') }}" class="btn-view-course">View Course</a>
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
        <h2 style="font-weight: 700; font-size: 2rem; color: #0f172a;">Why Study On-Campus at Netcoder Dharamshala?</h2>
        <p style="max-width: 700px; margin: 10px auto; color: #64748b;">Experience classroom learning with modern computer labs, personalized trainer guidance, real project builds, and placement assistance.</p>
        
        <div class="why-grid">
            <div class="why-item">
                <i class="fa-solid fa-laptop-code"></i>
                <h4>100% Practical Labs</h4>
                <p>Learn by doing with individual workstation access and real hands-on projects from day one.</p>
            </div>
            <div class="why-item">
                <i class="fa-solid fa-chalkboard-user"></i>
                <h4>1-on-1 Mentorship</h4>
                <p>Get personalized attention from experienced industry trainers with small batch sizes.</p>
            </div>
            <div class="why-item">
                <i class="fa-solid fa-briefcase"></i>
                <h4>Placement Support</h4>
                <p>Resume building, mock technical interviews, portfolio creation, and direct internship opportunities.</p>
            </div>
            <div class="why-item">
                <i class="fa-solid fa-certificate"></i>
                <h4>Recognized Certification</h4>
                <p>Earn industry-recognized course completion certificates to showcase on LinkedIn & resume.</p>
            </div>
        </div>
    </div>
</section>

<script>
    function filterCourses() {
        const query = document.getElementById('courseSearchInput').value.toLowerCase();
        const cards = document.querySelectorAll('.campus-card');

        cards.forEach(card => {
            const title = card.getAttribute('data-title').toLowerCase();
            const text = card.textContent.toLowerCase();
            if (title.includes(query) || text.includes(query)) {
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
