@extends('layouts.app')

@section('title', 'Online Full Stack & Native App Development Course in India')
@section('meta_description', 'Join Netcoder Technology’s Online Full Stack & Native App Development course and learn web development, mobile app development, frontend & backend technologies, APIs, databases, and native app development through live online training.')
@section('canonical')
    <link rel="canonical" href="https://www.netcoder.in/web&app-online.php/">
@endsection
@section('schema')
<script type="application/ld+json">
@verbatim
{
  "@context": "https://schema.org",
  "@type": "Course",
  "name": "Full Stack & Native App Development Online Course",
  "description": "Professional online training covering frontend development, backend development, APIs, database management, responsive web development, JavaScript technologies, and native mobile app development.",
  "provider": {
    "@type": "Organization",
    "name": "Netcoder Technology",
    "sameAs": "https://www.netcoder.in/"
  }
}
@endverbatim
</script>
<script type="application/ld+json">
@verbatim
{
  "@context": "https://schema.org",
  "@type": "FAQPage",
  "mainEntity": [

    {
      "@type": "Question",
      "name": "Who can join Full Stack & App Development course?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "This program is ideal for beginners, college students, and working professionals who want to build websites, web apps, and mobile applications from scratch."
      }
    },

    {
      "@type": "Question",
      "name": "Do I need coding experience before joining?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "No prior experience is required. We start from basics like HTML, CSS, and JavaScript, then gradually move to advanced frameworks and backend development."
      }
    },

    {
      "@type": "Question",
      "name": "What technologies will I learn?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "You will learn frontend technologies like HTML, CSS, JavaScript, and React, backend development using Node.js and Express, databases like MongoDB/MySQL, and mobile app development basics."
      }
    },

    {
      "@type": "Question",
      "name": "Will I build real projects during the course?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Yes, students work on real-world projects like portfolio websites, e-commerce applications, CRUD systems, and full-stack web applications for practical experience."
      }
    },

    {
      "@type": "Question",
      "name": "Will I get a certificate and placement support?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Yes, students receive a completion certificate along with guidance for internships, resume building, and placement opportunities."
      }
    },

    {
      "@type": "Question",
      "name": "Do you provide live projects or internships?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Yes, selected students get internship opportunities and work on live projects to gain practical industry experience in full stack and app development."
      }
    }

  ]
}
@endverbatim
</script>
<script type="application/ld+json">
@verbatim
{
 "@context": "https://schema.org",
 "@type": "BreadcrumbList",
 "itemListElement": [
   {
     "@type": "ListItem",
     "position": 1,
     "name": "Home",
     "item": "https://www.netcoder.in/"
   },
   {
     "@type": "ListItem",
     "position": 2,
     "name": "Online Courses",
     "item": "https://www.netcoder.in/online-courses/"
   },
   {
     "@type": "ListItem",
     "position": 3,
     "name": "Full Stack & Native App Development Online Course",
     "item": "https://www.netcoder.in/web&app-online.php"
   }
 ]
}
@endverbatim
</script>
@endsection

@section('content')
<!-- side menu -->
    <div class="side-menu" id="mobileMenu">

        <div class="close-icon" id="closeMenu">✕</div>

        <div class="side-links">

            <a href="{{ url('/') }}">Home</a>
            <a href="{{ url('/about') }}">About</a>

            <div class="side-item course-campus">
                <div class="menu-link">
                    <i class="fa-solid fa-building-columns"></i>
                    On-Campus Courses <span class="icon-arrow"></span>
                </div>

                <!-- side dropdom my all courses are not visible  -->
                <div class="side-dropdown">

                    <!-- COL 1 -->
                    <div class="side-col">
                        <h4>Design & Multimedia</h4>
                        <a href="{{ url('/foundation-graphic') }}">Graphic Designing</a>
                        <a href="{{ url('/web-designing') }}">Web Designing</a>
                        <a href="{{ url('/ui-ux') }}">UI & UX Design</a>
                        <a href="{{ url('/animation') }}">2D/3D Animation</a>
                        <a href="{{ url('/motion-graphics') }}">Motion Graphics</a>
                        <a href="{{ url('/graphic-and-web-designing') }}">Graphics & Web Designing</a>
                        <a href="{{ url('/digital-content-creator') }}">Digital Content Creator</a>
                        <a href="{{ url('/autocad') }}">Auto Cad</a>
                    </div>

                    <!-- COL 2 -->
                    <div class="mega-col">
                        <h4>CMS & Web Tech</h4>
                        <a href="{{ url('/web-development') }}">Web Development</a>
                        <a href="{{ url('/fullstack-web-development') }}">Full Stack Development</a>
                        <a href="{{ url('/mern-stack') }}">MERN Stack</a>
                        <a href="{{ url('/mean-stack') }}">MEAN Stack</a>
                        <a href="{{ url('/php-training') }}">PHP Training</a>
                        <a href="{{ url('/wordpress') }}">WordPress</a>
                    </div>

                    <!-- COL 3 -->
                    <div class="mega-col">
                        <h4>Professional Courses</h4>
                        <a href="{{ url('/business-analytics') }}">Data Science & Business Analytics</a>
                        <a href="{{ url('/data-science-machine-learning') }}">Data Science & Machine Learning</a>
                        <a href="{{ url('/data-analytics') }}">Data Analytics</a>

                        <a href="{{ url('/cyber-security') }}">Complete Cyber Security Course</a>
                        <a href="{{ url('/ethical-hacking') }}">Ethical Hacking</a>
                        <a href="{{ url('/software-engineering') }}">Software Engineering With Python</a>
                    </div>

                    <!-- COL 4 -->
                    <div class="mega-col">
                        <h4 class="bottomh4">Additional Courses</h4>
                        <a href="{{ url('/system-design') }}">System Design & Operating Systems</a>
                        <a href="{{ url('/data-structures') }}">Algorithm & Data Structures In Python</a>
                        <a href="{{ url('/devops-course') }}">DevOps Course</a>


                        <h4 class="mt">Digital Marketing</h4>
                        <a href="{{ url('/digital-marketing') }}">Digital Marketing</a>
                        <a href="{{ url('/social-media-marketing') }}">Social Media Marketing</a>
                        <a href="{{ url('/seo-course') }}">SEO Course</a>
                    </div>

                </div>
            </div>
            <!-- ONLINE -->
            <div class="side-item course-online">
                <div class="side-title"><i class="fa-solid fa-laptop"></i>
                    Online Courses<span class="icon-arrow"></span></div>
                <div class="side-dropdown">

                    <a href="{{ url('/web-app-online') }}">Full Stack & Apps</a>
                    <a href="{{ url('/digital-marketing-online') }}">Digital Marketing</a>
                    <a href="{{ url('/data-science-online') }}">Data Science</a>
                    <a href="{{ url('/data-analytics-online') }}">Data Analytics</a>
                    <a href="{{ url('/ethical-hacking-online') }}">Ethical Hacking</a>
                </div>
            </div>
            <a href="{{ url('/industrial-training') }}">Industrial Training</a>

            <a href="{{ url('/gallery') }}">Gallery</a>
            <a href="{{ url('/blog') }}">Blog</a>
            <a href="{{ url('/career') }}">Career</a>

            <a href="{{ url('/contact') }}">Contact</a>

        </div>
    </div>



    <!-- HERO -->
    <section class="hero-section-custom">
        <div class="container">
            <div class="row">
                <!-- IMAGE -->
                <div class="col hero-image-box-wrapper">
                    <div class="hero-image-box">

                        <div class="image-holder">
                            <img src="{{ asset('images/full-stact-development.png') }}" class="main-hero-img" alt="">
                        </div>

                        <!-- FLOATING TAGS -->
                        <div class="floating-tag tag1">HTML</div>
                        <div class="floating-tag tag2">CSS</div>
                        <div class="floating-tag tag3">React</div>
                        <div class="floating-tag tag4">JavaScript</div>
                        <div class="floating-tag tag5">MongoDB</div>

                    </div>
                </div>

                <!-- TEXT -->
                <div class="col">
                    <div class="hero-content-box">
                        <h5>Full Stack & Native App Development Online</h5>
                        <h2>Mentorship Program</h2>

                        <p>
                            Modern businesses rely on websites and mobile apps, making Full Stack & Native App Development one of today’s most valuable tech skills. Netcoder Technology’s Online Full Stack & Native App Development Course helps students and aspiring developers learn practical web and mobile app development through flexible online training.
<br>
The course covers <strong>Frontend Development, Backend Development, APIs, Databases, Responsive Websites, Mobile App Development, and Full Stack Workflows </strong>through live online classes and practical projects. Students gain hands-on experience building modern web and mobile applications using industry-focused development practices.
                        </p>

                        <ul>
                            <li>
                                <img src="{{ asset('images/Group 643.svg') }}">
                                20-Week Structured Developer Program
                            </li>
                            <li>
                                <img src="{{ asset('images/Group 643.svg') }}">
                                Build Real Websites & APIs
                            </li>
                            <li>
                                <img src="{{ asset('images/Group 643.svg') }}">
                                Mobile App Development Training
                            </li>
                            <li>
                                <img src="{{ asset('images/Group 643.svg') }}">
                                Internship & Placement Support
                            </li>
                        </ul>

                        <div class="btn-group">
                             <a href="{{ url('/contact') }}"><button class="color-btn">Get Started</button></a>
                            <button class="color-btn outline" onclick="callAdvisor()">
                                Talk to Advisor
                            </button>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- who should join -->
    <!-- <div class="container about about-2 section-height">
        <div><img src="{{ asset('images/mission.png') }}" alt></div>
        <div>
            <h3>Who Should Join Our </h3>
            <h2><span>Full Stack & App Development Course?</span></h2>

            <p>This course is perfect for students, freshers, and working professionals who want to build a career in
                software development.</p>

            <p>If you're interested in creating websites, web apps, or mobile applications, this program will help you
                gain practical coding skills and industry experience.</p>
            HOW COURSE WORKS
        </div>
    </div> -->
<section class="internship-section container">
    <div class="wrapper">

        <!-- Heading -->
        <div class="section-heading">
            <h2>
                Full Stack & App Development:
                <span>Highlights</span>
            </h2>
            <p>
                Explore what this Full Stack & Mobile App Development program is powered with.
            </p>
        </div>

        <!-- Cards -->
        <div class="card-grid">

            <!-- Card 1 -->
            <div class="intern-card">
                <div class="card-top">
                    <div class="icon-box">
                        <i class="fa-solid fa-code"></i>
                    </div>
                    <h3>Cohort-Based Coding</h3>
                </div>

                <p class="card-desc">
                    Learn development in a collaborative cohort where you build, debug, and grow together.
                </p>

                <ul class="custom-list">
                    <li>Work on real-world coding projects with peers</li>
                    <li>Learn faster through collaboration and teamwork</li>
                </ul>
            </div>

            <!-- Card 2 -->
            <div class="intern-card">
                <div class="card-top">
                    <div class="icon-box">
                        <i class="fa-solid fa-laptop-code"></i>
                    </div>
                    <h3>Hands-on Project Building</h3>
                </div>

                <p class="card-desc">
                    Build real websites, APIs, and mobile apps using modern technologies.
                </p>

                <ul class="custom-list">
                    <li>Create full stack applications from scratch</li>
                    <li>Deploy live projects and build your portfolio</li>
                </ul>
            </div>

            <!-- Card 3 -->
            <div class="intern-card">
                <div class="card-top">
                    <div class="icon-box">
                        <i class="fa-solid fa-users"></i>
                    </div>
                    <h3>Developer Community & Support</h3>
                </div>

                <p class="card-desc">
                    Be part of a strong developer ecosystem with continuous support and guidance.
                </p>

                <ul class="custom-list">
                    <li>Get mentorship, doubt solving & code reviews</li>
                    <li>Connect with developers, alumni & hiring partners</li>
                </ul>
            </div>

        </div>

    </div>
</section>

    <div class="container break left">
        <img src="{{ asset('images/which-course.png') }}" alt="Need guidance">
        <div>
            <h2>Ready To Build Real Web & Mobile Applications?</h2>
            <p>Join Netcoder Technology’s Online Full Stack & Native App Development program and learn how modern websites and mobile apps are designed, developed, and deployed using practical coding, live projects, and industry-focused online training.</p>
            <a href="{{ url('/contact') }}" class="white-btn">Contact Us</a>
        </div>
    </div>

<!-- Not Sure -->
    <!-- <div class="container break mt-3">
        <img src="{{ asset('images/query.png') }}" alt="Have any query">
        <div>
            <h2>How Our Full Stack Course Works?</h2>
            <p>Learn step-by-step from basics to advanced development with hands-on projects, live sessions, and
                mentorship support. Get guidance from industry experts and build real applications.</p>
            <a href="{{ url('/contact') }}" class="white-btn">Contact Us</a>
        </div>
    </div> -->


    <!-- roadmap  -->
    <section class="timeline container">
        <h1 class="mb-5"><span>Training Roadmap</span></h1>

        <div class="timeline-line">
            <div class="timeline-progress"></div>
        </div>

        <!-- ITEM -->
        <div class="timeline-item">
            <div class="circle">1</div>
            <div class="timeline-card">
                <h3>Programming <span>Fundamentals</span></h3>
                <p>Build a strong foundation in programming with HTML, CSS, JavaScript, and logic building. Understand
                    core concepts like variables, loops, functions, and problem-solving.</p>
            </div>
        </div>

        <div class="timeline-item">
            <div class="circle">2</div>
            <div class="timeline-card">
                <h3>Frontend <span>Development</span></h3>
                <p>Learn to create modern, responsive user interfaces using HTML, CSS, Bootstrap, and advanced
                    JavaScript. Build interactive and visually appealing web applications.</p>
            </div>
        </div>

        <div class="timeline-item">
            <div class="circle">3</div>
            <div class="timeline-card">
                <h3>Backend <span>Development</span></h3>
                <p>Master server-side development using Node.js, Express, and APIs. Learn how to handle authentication,
                    routing, and server logic for dynamic applications.</p>
            </div>
        </div>

        <div class="timeline-item">
            <div class="circle">4</div>
            <div class="timeline-card">
                <h3>Database <span>Management</span></h3>
                <p>Understand databases like MongoDB and SQL. Learn how to store, manage, and retrieve data efficiently
                    for real-world applications.</p>
            </div>
        </div>

        <div class="timeline-item">
            <div class="circle">5</div>
            <div class="timeline-card">
                <h3>App Development <span>& Deployment</span></h3>
                <p>Build full-stack web apps and mobile apps. Learn deployment using platforms like GitHub, Netlify, and
                    cloud services to make your projects live.</p>
            </div>
        </div>

        <div class="timeline-item">
            <div class="circle">6</div>
            <div class="timeline-card">
                <h3>Portfolio & <span>Career Launch</span></h3>
                <p>Create a professional portfolio with real-world projects, prepare for interviews, and get ready for
                    job opportunities or freelance work in development.</p>
            </div>
        </div>

    </section>

    <div class="container">

        <!-- Header -->
        <div class="container courseCurriculum">

            <div>
                <h2 class="dm-heading">
                    Full Stack & App Development <span>Course Curriculum</span>
                </h2>

                <p class="dm-desc">
                    A complete overview of our Full Stack Web & Mobile App Development program, covering frontend,
                    backend,
                    databases, APIs, deployment, real-world projects, and hands-on app building experience.
                </p>
            </div>

            <!-- <button class="color-btn mt-3 mt-md-0">
                Download Curriculum
            </button> -->

        </div>

        <!-- Info Box -->
        <div class="dm-box">

            <div class="row align-items-center text-center text-md-start">

                <div class="col-md-2 mb-3 mb-md-0">
                    <ul class="dm-list">
                        <li>Duration</li>
                        <li>20 Weeks</li>
                    </ul>
                </div>

                <div class="col-md-2 mb-3 mb-md-0">
                    <ul class="dm-list">
                        <li>Mode</li>
                        <li>Online</li>
                    </ul>
                </div>

                <div class="col-md-2 mb-3 mb-md-0">
                    <ul class="dm-list">
                        <li>Live Sessions</li>
                        <li>120+ hrs</li>
                    </ul>
                </div>

                <div class="col-md-2 mb-3 mb-md-0">
                    <ul class="dm-list">
                        <li>Projects</li>
                        <li>21+</li>
                    </ul>
                </div>

                <!-- Divider -->
                <div class="col-md-1 d-none d-md-flex justify-content-center">
                    <div class="dm-line"></div>
                </div>

                <!-- Highlight -->
                <div class="col-md-3 text-center text-md-start">
                    <span class="dm-highlight">• Placement Support</span>
                </div>

            </div>

        </div>

    </div>

    <!-- Milestone 1 -->
    <div class="container milestone-container">


        <div class="milestone-header">
            <h2>Milestone 1 - Duration: <span class="duration-text">2 weeks</span></h2>

            <!-- i want equal width of both cards -->
            <div class="feature-bar mt-3">
                <span>Programming Fundamentals & Web Basics</span>
                <span class="text-muted">• 6 Live Sessions</span>
                <span class="text-muted">• 2 Projects</span>
                <span class="text-muted">• 2 Case Studies</span>
            </div>
            <p class="summary-text">
                This milestone builds a strong foundation in full stack development by covering programming basics,
                web structure, and core development concepts. You will learn how websites work, write your first
                code, and understand the logic behind modern applications.
            </p>
            <button class="toggle-btn" type="button" aria-expanded="false">
                <i class="fa-solid fa-arrow-right"></i>
            </button>
        </div>

        <div class="collapse" id="weekContent1">
            <div class="milestonecards row">

                <!-- WEEK 1 -->
                <div class="card-1">
                    <div class="week-card">
                        <div class="week-label">Week <span>1</span></div>
                        <h3 class="card-title">Programming Basics & <span class="highlight-orange">Web
                                Fundamentals</span></h3>
                        <ul class="course-list">
                            <li>Introduction to programming & logic building</li>
                            <li>HTML structure, tags & semantic elements</li>
                            <li>CSS basics, layouts & responsive design</li>
                            <li>Introduction to JavaScript & variables</li>
                            <li>Understanding how websites work (client-server)</li>
                        </ul>
                    </div>
                </div>


            

                <!-- WEEK 2 -->
                <div class="card-1">
                    <div class="week-card">
                        <div class="week-label">Week <span>2</span></div>
                        <h3 class="card-title">JavaScript & <span class="highlight-orange">Frontend Interaction</span>
                        </h3>
                        <ul class="course-list">
                            <li>JavaScript functions, loops & conditions</li>
                            <li>DOM manipulation & events</li>
                            <li>Building interactive UI components</li>
                            <li>Form validation & user input handling</li>
                            <li>Mini project: interactive webpage</li>
                        </ul>
                    </div>
                </div>

            </div>

            <!-- PROJECT SECTION -->
          
        </div>
    </div>

    <!-- Milestone 2 -->
    <div class="container milestone-container">
        <div class="milestone-header">
            <h2>Milestone 2 - Duration: <span class="duration-text">5 weeks</span></h2>
            <div class="feature-bar mt-3">
                <span>Frontend Development & Advanced JavaScript</span>
                <span class="text-muted">• 12 Live Sessions</span>
                <span class="text-muted">• 2 Projects</span>
            </div>
            <p class="summary-text">
                This milestone focuses on building modern and dynamic user interfaces using advanced JavaScript
                and frontend frameworks. You will learn to create responsive, interactive, and real-world web
                applications.
            </p>
            <button class="toggle-btn" type="button" aria-expanded="false">
                                <i class="fa-solid fa-arrow-right"></i>

            </button>
        </div>

        <div class="collapse" id="weekContent2">
            <div class="milestonecards row">
                <!-- WEEK 1 -->
                <div class="card-1">
                    <div class="week-card">
                        <div class="week-label">Week <span>1</span></div>
                        <h3 class="card-title">Advanced JavaScript & <span class="highlight-orange">ES6+</span></h3>
                        <ul class="course-list">
                            <li>Closures, promises & async/await</li>
                            <li>Event loop & API handling</li>
                            <li>Working with JSON & APIs</li>
                            <li>Error handling & debugging</li>
                            <li>Modern JavaScript concepts (ES6+)</li>
                        </ul>
                    </div>
                </div>
                <!-- WEEK 2 -->

                <div class="card-1">
                    <div class="week-card">
                        <div class="week-label">Week <span>2</span></div>
                        <h3 class="card-title">React JS & <span class="highlight-orange">Frontend Framework</span></h3>
                        <ul class="course-list">
                            <li>Introduction to React & components</li>
                            <li>State, props & hooks</li>
                            <li>Routing & SPA development</li>
                            <li>Building reusable UI components</li>
                            <li>Mini React project</li>
                        </ul>
                    </div>
                </div>

            </div>
        </div>
    </div>
    <!-- Milestone 3 -->
    <div class="container milestone-container">
        <div class="milestone-header">
            <h2>Milestone 3 - Duration: <span class="duration-text">4 weeks</span></h2>
            <div class="feature-bar mt-3">
                <span>Backend Development & APIs</span>
                <span class="text-muted">• 12 Live Sessions</span>
            </div>
            <p class="summary-text">
                This milestone covers server-side development, APIs, and backend logic. You will learn how to
                build scalable applications and connect frontend with backend systems.
            </p>
            <button class="toggle-btn" type="button" aria-expanded="false">
                              <i class="fa-solid fa-arrow-right"></i>

            </button>
        </div>

        <div class="collapse" id="weekContent3">
            <div class="milestonecards row">

                <!-- WEEK 1 -->
                <div class="card-1">
                    <div class="week-card">
                        <div class="week-label">Week <span>1</span></div>
                        <h3 class="card-title">Node.js & <span class="highlight-orange">Server Development</span></h3>
                        <ul class="course-list">
                            <li>Node.js fundamentals & modules</li>
                            <li>Express.js framework basics</li>
                            <li>Routing & middleware</li>
                            <li>REST API development</li>
                            <li>Authentication basics</li>
                        </ul>
                    </div>
                </div>

                <!-- WEEK 2 -->
                <div class="card-1">
                    <div class="week-card">
                        <div class="week-label">Week <span>2</span></div>
                        <h3 class="card-title">API Integration & <span class="highlight-orange">Security</span></h3>
                        <ul class="course-list">
                            <li>Connecting frontend with backend APIs</li>
                            <li>JWT authentication & sessions</li>
                            <li>Data validation & error handling</li>
                            <li>Security best practices</li>
                            <li>Building a full backend project</li>
                        </ul>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <!-- Milestone 4 -->
    <div class="container milestone-container">
        <div class="milestone-header">
            <h2>Milestone 4 - Duration: <span class="duration-text">4 weeks</span></h2>
            <div class="feature-bar mt-3">
                <span>Database & Full Stack Integration</span>
                <span class="text-muted">• 12 Live Sessions</span>
            </div>
            <p class="summary-text">
                This milestone focuses on databases and integrating full-stack applications. You will learn how to
                store, manage, and retrieve data efficiently while building complete applications.
            </p>
            <button class="toggle-btn" type="button" aria-expanded="false">
                                <i class="fa-solid fa-arrow-right"></i>

            </button>
        </div>

        <div class="collapse" id="weekContent4">
            <div class="milestonecards row">

                <!-- WEEK 1 -->
                <div class="card-1">
                    <div class="week-card">
                        <div class="week-label">Week <span>1</span></div>
                        <h3 class="card-title">Database & <span class="highlight-orange">MongoDB</span></h3>
                        <ul class="course-list">
                            <li>Introduction to databases (SQL vs NoSQL)</li>
                            <li>MongoDB & collections</li>
                            <li>CRUD operations</li>
                            <li>Schema design & relationships</li>
                            <li>Database integration with backend</li>
                        </ul>
                    </div>
                </div>

                <!-- WEEK 2 -->

                <div class="card-1">
                    <div class="week-card">
                        <div class="week-label">Week <span>2</span></div>
                        <h3 class="card-title">Full Stack <span class="highlight-orange">Project</span></h3>
                        <ul class="course-list">
                            <li>Connecting frontend + backend + database</li>
                            <li>User authentication system</li>
                            <li>Building real-world application</li>
                            <li>Testing & debugging</li>
                            <li>Final project development</li>
                        </ul>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <!-- Milestone 5 -->
    <div class="container milestone-container">
        <div class="milestone-header">
            <h2>Milestone 5 - Duration: <span class="duration-text">2 weeks</span></h2>
            <div class="feature-bar mt-3">
                <span>Deployment, Portfolio & Career Readiness</span>
                <span class="text-muted">• 6 Live Sessions</span>
            </div>
            <p class="summary-text">
                This milestone focuses on deploying applications, building a strong portfolio, and preparing for
                developer careers with real-world interview practice.
            </p>
            <button class="toggle-btn" type="button" aria-expanded="false">
                             <i class="fa-solid fa-arrow-right"></i>
            </button>
        </div>

        <div class="collapse" id="weekContent5">
            <div class="milestonecards row">

                <div class="card-1">
                    <div class="week-card">
                        <div class="week-label">Week <span>1</span></div>
                        <h3 class="card-title">Deployment & <span class="highlight-orange">Cloud</span></h3>
                        <ul class="course-list">
                            <li>Git & GitHub workflow</li>
                            <li>Hosting with Netlify & Vercel</li>
                            <li>Backend deployment (Render / AWS basics)</li>
                            <li>Domain & production setup</li>
                            <li>Performance optimization</li>
                        </ul>
                    </div>
                </div>

                <!-- WEEK 2 -->
                <div class="card-1">
                    <div class="week-card">
                        <div class="week-label">Week <span>2</span></div>
                        <h3 class="card-title">Career Prep & <span class="highlight-orange">Portfolio</span></h3>
                        <ul class="course-list">
                            <li>Developer resume & GitHub optimization</li>
                            <li>Portfolio website finalization</li>
                            <li>Mock interviews & DSA basics</li>
                            <li>Freelancing & job strategies</li>
                            <li>Placement & career guidance</li>
                        </ul>
                    </div>
                </div>

            </div>
        </div>
    </div>
 <!-- Fees Structure -->
<section class="growth-track">
    <div class="container-custom">

        <h2 class="section-title">
            Choose Your <span>Learning Track</span>
        </h2>

        <div class="track-wrapper">

            <!-- Growth Track -->
            <div class="track-card">
                <h4 class="track-title">Growth Track</h4>

                <p class="track-desc">
                    Upskill in Full Stack & App Development for Freelancing, Startups & Career Growth
                </p>

                <p class="old-price">₹4,999 Per Month</p>

                <h3 class="new-price">
                    ₹2,999 Per Month
                    <span class="tax">Inclusive of all taxes</span>
                </h3>

                <ul class="track-list">
                    <li>20 Weeks Full Stack & App Development Program</li>
                    <li>20+ Real-World Projects (Web + Mobile Apps)</li>
                    <li>Community Access & Mentor Support</li>
                </ul>

                <div class="btn-wrap">
                    <!-- <button class="color-btn">Read More</button> -->
                </div>
            </div>

            <!-- Career Track -->
            <div class="track-card">
                <h4 class="track-title">Career Track</h4>

                <p class="track-desc">
                    Become Job-Ready Full Stack Developer with Placement Support
                </p>

                <p class="old-price">₹6,999 Per Month</p>

                <h3 class="new-price">
                    ₹3,999 Per Month
                    <span class="tax">Inclusive of all taxes</span>
                </h3>

                <ul class="track-list">
                    <li>20 Weeks Advanced Full Stack & App Development</li>
                    <li>25+ Industry-Level Projects & Certification</li>
                    <li>100% Placement Assistance & Career Support</li>
                </ul>

                <div class="btn-wrap">
                    <!-- <button class="color-btn">Read More</button> -->
                </div>
            </div>

        </div>

    </div>
</section>



    <!-- Table -->
    <div class="container my-5">
        <h2 class="text-center fw-bold mb-4">Choose Your <span>Learning Track</span></h2>
        <div class="online-page-table">
            <div class="table-responsive">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Program Features</th>
                            <th>Growth Track</th>
                            <th>Career Track</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>Primary Goal</td>
                            <td>Upskill for Career, Freelancing, Business & Marketing Growth</td>
                            <td>Land a Full-Time Digital Marketing Job</td>
                        </tr>
                        <tr>
                            <td>Ideal For</td>
                            <td>Students, Business Owners, Freelancers & Professionals</td>
                            <td>Students, Job Seekers & Career Switchers</td>
                        </tr>
                        <tr>
                            <td>Placement Support</td>
                            <td>Guidance & Mentorship Support</td>
                            <td>Dedicated Placement Team</td>
                        </tr>
                        <tr>
                            <td>Job Guarantee</td>
                            <td>Not Included</td>
                            <td>Included</td>
                        </tr>
                        <tr>
                            <td>Program Duration</td>
                            <td><strong>20 Weeks</strong></td>
                            <td><strong>20 Weeks</strong></td>
                        </tr>
                        <tr>
                            <td>Hours of Learning</td>
                            <td><strong>120+ Hours</strong></td>
                            <td><strong>150+ Hours</strong></td>
                        </tr>
                        <tr>
                            <td>1:1 Mock Interviews</td>
                            <td>1 Mock Interviews</td>
                            <td>2 Mock Interviews</td>
                        </tr>
                        <tr>
                            <td>LOR from Company</td>
                            <td>Not Applicable</td>
                            <td><strong>Available</strong></td>
                        </tr>
                        <tr>
                            <td>Learner Success Team</td>
                            <td><strong>Included</strong></td>
                            <td><strong>Included</strong></td>
                        </tr>
                        <tr>
                            <td>Certification</td>
                            <td><strong>Included</strong></td>
                            <td><strong>Included</strong></td>
                        </tr>
                        <tr>
                            <td>Program Fee</td>
                            <td><strong>₹2,999 Per Month</strong></td>
                            <td><strong>₹3,999 Per Month</strong></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>


    <!-- FAQs -->
    <div class="accordion container">
        <div class="headings">
            <h2>Frequently Asked <span>Questions</span></h2>
            <small>Find quick answers to the most common questions about our Full Stack & App Development training
                program, curriculum, and career support.</small>
        </div>

        <div class="accordion-item">
            <div class="accordion-header active">
                <h5>Who can join Full Stack & App Development course?</h5>
            </div>
            <div class="accordion-content show">
                <p>This program is ideal for beginners, college students, and working professionals who want to build
                    websites, web apps, and mobile applications from scratch.</p>
            </div>
        </div>

        <div class="accordion-item">
            <div class="accordion-header">
                <h5>Do I need coding experience before joining?</h5>
            </div>
            <div class="accordion-content">
                <p>No prior experience is required. We start from basics like HTML, CSS, and JavaScript, then gradually
                    move to advanced frameworks and backend development.</p>
            </div>
        </div>

        <div class="accordion-item">
            <div class="accordion-header">
                <h5>What technologies will I learn?</h5>
            </div>
            <div class="accordion-content">
                <p>You will learn frontend (HTML, CSS, JavaScript, React), backend (Node.js, Express), databases
                    (MongoDB/MySQL), and mobile app development basics.</p>
            </div>
        </div>

        <div class="accordion-item">
            <div class="accordion-header">
                <h5>Will I build real projects during the course?</h5>
            </div>
            <div class="accordion-content">
                <p>Yes, you will work on real-world projects like portfolio websites, e-commerce apps, CRUD systems, and
                    full-stack applications for hands-on experience.</p>
            </div>
        </div>

        <div class="accordion-item">
            <div class="accordion-header">
                <h5>Will I get a certificate and placement support?</h5>
            </div>
            <div class="accordion-content">
                <p>Yes, you will receive a completion certificate and get guidance for internships, resume building, and
                    job placement opportunities.</p>
            </div>
        </div>

        <div class="accordion-item">
            <div class="accordion-header">
                <h5>Do you provide live projects or internships?</h5>
            </div>
            <div class="accordion-content">
                <p>Yes, selected students get internship opportunities and work on live projects to gain real industry
                    experience in full stack and app development.</p>
            </div>
        </div>
    </div>

    
    <!-- Blogs -->
    <div class="blogs container">
        <div class="headings container">
            <h2>Latest <span>Blogs</span></h2><small>Visit our blog to discover comprehensive information</small>
        </div>
                <div class="blog-col">
            <?php if (!empty($blogs)): ?>
                <?php foreach ($blogs as $blog): ?>
                <div class="blog-card">
                    <a href="blog-details.php?slug=<?php echo htmlspecialchars($blog['slug']); ?>">
                        <?php if (!empty($blog['main_image'])): ?>
                            <img src="<?php echo htmlspecialchars($blog['main_image']); ?>" alt="<?php echo htmlspecialchars($blog['title']); ?>">
                        <?php else: ?>
                            <div style="height:220px; background:#f0f0f0; display:flex; align-items:center; justify-content:center; color:#999;">
                                <img src="{{ asset('images/default-blog.jpg') }}" alt="Default Blog" style="object-fit:cover; height:100%;">
                            </div>
                        <?php endif; ?>
                    </a>
                    
                    <a href="blog-details.php?slug=<?php echo htmlspecialchars($blog['slug']); ?>">
                        <h5><?php echo htmlspecialchars($blog['title']); ?></h5>
                    </a>
                    <div>
                        <?php if (!empty($blog['tags'])): ?>
                            <?php 
                            $tags = explode(',', $blog['tags']);
                            foreach ($tags as $tag): 
                                $trimmedTag = trim($tag);
                                if ($trimmedTag !== ''):
                            ?>
                                <small>#<?php echo htmlspecialchars($trimmedTag); ?></small>
                            <?php 
                                endif;
                            endforeach;
                            ?>
                        <?php else: ?>
                            <small>#Uncategorized</small>
                        <?php endif; ?>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p>No blogs found.</p>
            <?php endif; ?>
        </div>
        <div class="button"><a href="{{ url('/blog') }}" class="color-btn">Read All Blogs</a></div>
    </div>

    <!-- footer -->
     <!-- footer -->
@endsection
