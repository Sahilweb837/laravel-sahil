@extends('layouts.app')

@section('title', 'Online Data Analytics Course | Power BI & SQL Training')
@section('meta_description', 'Join Netcoder Technology’s Online Data Analytics Course and learn Power BI, SQL, Excel, dashboard creation, reporting, and data visualization through live online training and practical projects.')
@section('canonical')
    <link rel="canonical" href="https://www.netcoder.data-analytics-online.php">
@endsection
@section('schema')
<script type="application/ld+json">
@verbatim
{
  "@context": "https://schema.org",
  "@type": "Course",
  "name": "Online Data Analytics Training Program",
  "description": "Professional online Data Analytics training covering Power BI, SQL, Excel, dashboard creation, reporting, and data visualization with practical learning.",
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
     "name": "Online Data Analytics Course",
     "item": "https://www.netcoder.in/data-analytics-online.php/"
   }
 ]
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
      "name": "How Are Online Data Analytics Classes Conducted?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Our online classes are conducted through live interactive sessions with expert mentors, practical demonstrations, assignments, and real-time doubt support to ensure an effective learning experience."
      }
    },

    {
      "@type": "Question",
      "name": "Is This Online Course Beginner Friendly?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Yes, this training program is designed for beginners, students, graduates, and working professionals who want to build practical skills in analytics, reporting, and data visualization."
      }
    },

    {
      "@type": "Question",
      "name": "Which Analytics Tools Will I Learn?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "The course covers Excel, Power BI, SQL, dashboard creation, reporting tools, and data visualization techniques used in modern analytics and business environments."
      }
    },

    {
      "@type": "Question",
      "name": "Are Live Projects Included In Training?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Yes, students work on practical assignments, case studies, dashboards, and real-world analytics projects to gain hands-on industry experience."
      }
    },

    {
      "@type": "Question",
      "name": "Can I Access Recorded Sessions Later?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Yes, recorded sessions and learning resources are provided so students can revise concepts and continue learning at their own pace."
      }
    },

    {
      "@type": "Question",
      "name": "What Career Roles Can I Apply For?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "After completing the program, learners can explore opportunities such as Data Analyst, Business Analyst, Reporting Analyst, Dashboard Developer, and Analytics Associate."
      }
    },

    {
      "@type": "Question",
      "name": "Do You Provide Certification & Career Support?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Yes, Netcoder Technology provides certification, project guidance, portfolio support, interview preparation, and career assistance for learners."
      }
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
                            <img src="{{ asset('images/Data analysis-pana.png') }}" class="main-hero-img" alt="">
                        </div>

                        <!-- FLOATING TAGS -->
                        <div class="floating-tag tag1">Excel</div>
                        <div class="floating-tag tag2">SQL</div>
                        <div class="floating-tag tag3">Power BI</div>
                        <div class="floating-tag tag4">Python</div>
                        <div class="floating-tag tag5">Tableau</div>

                    </div>
                </div>

                <!-- TEXT -->
                <div class="col">
                    <div class="hero-content-box">
                        <h5>Online Data Analytics </h5>
                        <h2>Mentorship Training Program</h2>

                        <p>
                            Build practical analytics and reporting skills through Netcoder Technology’s online Data Analytics training program. Learn Power BI, SQL, Excel, dashboard creation, reporting, and data visualization with live mentorship, practical assignments, and real-world projects from anywhere in India.
                        </p>

                        <ul>
                            <li>
                                <img src="{{ asset('images/Group 643.svg') }}">
                                16-Week Structured Program
                            </li>
                            <li>
                                <img src="{{ asset('images/Group 643.svg') }}">
                                1-on-1 Mentorship Support
                            </li>
                            <li>
                                <img src="{{ asset('images/Group 643.svg') }}">
                                Real-World Data Projects
                            </li>
                            <li>
                                <img src="{{ asset('images/Group 643.svg') }}">
                                Placement Assistance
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
            <h2><span>Data Analytics Course?</span></h2>

            <p>You can join this data analytics course online if you want to build a strong career in data-driven fields. If you're a student or fresher, this course helps you enter high-demand roles by learning practical skills and tools.</p>

            <p>Working professionals, business owners, and aspiring analysts can use data to make smarter decisions, uncover insights, and grow their career or business with confidence.</p>
        </div>
    </div> -->

    <section class="internship-section container">
        <div class="wrapper">

            <!-- Heading -->
            <div class="section-heading">
                <h2>
                    Data Analytics Course:
                    <span>Highlights</span>
                </h2>
                <p>
                    Explore what this online data analytics course is powered with.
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
            <h2>Need Guidance To Start In Data Analytics?</h2>
            <p>Learn practical data analysis and business intelligence skills with Netcoder Technology’s Online Data Analytics Mentorship Program. Get live guidance in Excel, SQL, Power BI, dashboards, reporting, and data visualization through practical assignments and real-world analytics projects designed for beginners and aspiring data professionals.</p>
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
                <h3>Data <span>Fundamentals</span></h3>
                <p>Understand the basics of data analytics, data types, and how data is used in real-world business
                    decisions.</p>
            </div>
        </div>

        <div class="timeline-item">
            <div class="circle">2</div>
            <div class="timeline-card">
                <h3>Excel <span>& Data Handling</span></h3>
                <p>Learn Excel for data cleaning, analysis, and visualization using formulas, pivot tables, and
                    charts.
                </p>
            </div>
        </div>

        <div class="timeline-item">
            <div class="circle">3</div>
            <div class="timeline-card">
                <h3>SQL <span>for Data Analysis</span></h3>
                <p>Master SQL to extract, filter, and analyze data from databases using real-world queries.</p>
            </div>
        </div>

        <div class="timeline-item">
            <div class="circle">4</div>
            <div class="timeline-card">
                <h3>Python <span>Analytics</span></h3>
                <p>Use Python libraries to analyze data, perform calculations, and automate data tasks efficiently.
                </p>
            </div>
        </div>

        <div class="timeline-item">
            <div class="circle">5</div>
            <div class="timeline-card">
                <h3>Data <span>Visualization</span></h3>
                <p>Create dashboards and reports using tools like Power BI and Tableau to present insights clearly.
                </p>
            </div>
        </div>

        <div class="timeline-item">
            <div class="circle">6</div>
            <div class="timeline-card">
                <h3>Projects <span>& Placement</span></h3>
                <p>Work on real-world projects, build your portfolio, and prepare for interviews to start your data
                    analytics career.</p>
            </div>
        </div>

    </section>

    <div class="container">

        <!-- Header -->
        <div class="container courseCurriculum">

            <div>
                <h2 class="dm-heading">
                    Data Analytics <span>Course Curriculum</span>
                </h2>

                <p class="dm-desc">
                    A complete overview of our Data Analytics program, covering data visualization, Excel, SQL,
                    Power
                    BI, Python,
                    statistical analysis, dashboards, and real-world business insights projects.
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
            <div class="feature-bar">
                <span>Data Analytics Fundamentals & Tools</span>
                <span class="text-muted">• 6 Live Sessions</span>
                <span class="text-muted">• 2 Projects</span>
                <span class="text-muted">• 2 Case Studies</span>
            </div>
            <p class="summary-text">This milestone builds a strong foundation in data analytics by covering basic
                concepts, data handling, and introduction to essential tools.</p>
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
                        <h3 class="card-title">Data Analytics <span class="highlight-orange">Foundation</span></h3>
                        <ul class="course-list">
                            <li>Introduction to data analytics & lifecycle</li>
                            <li>Types of data & data sources</li>
                            <li>Basic statistics for data analysis</li>
                            <li>Data cleaning & preprocessing basics</li>
                            <li>Understanding business problems using data</li>
                        </ul>
                    </div>
                </div>
                <!-- WEEK 2 -->
                <div class="card-1">
                    <div class="week-card">
                        <div class="week-label">Week <span>2</span></div>
                        <h3 class="card-title">Excel & Data <span class="highlight-orange">Analysis</span></h3>
                        <ul class="course-list">
                            <li>Excel basics & formulas</li>
                            <li>Data cleaning & formatting</li>
                            <li>Pivot tables & charts</li>
                            <li>Data visualization in Excel</li>
                            <li>Real-world data analysis tasks</li>
                        </ul>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <!-- Milestone 2 -->
    <div class="container milestone-container">
        <div class="milestone-header">
            <h2>Milestone 2 - Duration: <span class="duration-text">4 weeks</span></h2>
            <div class="feature-bar mt-3">
                <span>SQL & Database Management</span>
                <span class="text-muted">• 8 Live Sessions</span>
                <span class="text-muted">• 2 Projects</span>
            </div>
            <p class="summary-text">Learn how to work with databases using SQL. Extract, filter, and analyze
                structured
                data to generate meaningful insights.</p>
            <button class="toggle-btn" type="button" aria-expanded="false">
                <i class="fa-solid fa-arrow-right"></i>
            </button>
        </div>

        <div class="collapse" id="weekContent2">
            <div class=" milestonecards row">

                <!-- WEEK 1 -->
                <div class="card-1">
                    <div class="week-card">
                        <div class="week-label">Week <span>1</span></div>
                        <h3 class="card-title">SQL Basics & <span class="highlight-orange">Queries</span></h3>
                        <ul class="course-list">
                            <li>Introduction to databases</li>
                            <li>Basic SQL queries (SELECT, WHERE)</li>
                            <li>Filtering and sorting data</li>
                            <li>Aggregate functions</li>
                            <li>Working with real datasets</li>
                        </ul>
                    </div>
                </div>

                <!-- WEEK 2 -->
                <div class="card-1">
                    <div class="week-card">
                        <div class="week-label">Week <span>2</span></div>
                        <h3 class="card-title">Advanced SQL & <span class="highlight-orange">Joins</span></h3>
                        <ul class="course-list">
                            <li>Joins (INNER, LEFT, RIGHT)</li>
                            <li>Subqueries & nested queries</li>
                            <li>Data grouping & aggregation</li>
                            <li>Database design basics</li>
                            <li>Real-world query practice</li>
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
                <span>Python for Data Analysis</span>
                <span class="text-muted">• 10 Live Sessions</span>
            </div>
            <p class="summary-text">Use Python to clean, process, and analyze data. Learn powerful libraries for
                efficient data handling.</p>
            <button class="toggle-btn" type="button" aria-expanded="false">
                <i class="fa-solid fa-arrow-right"></i>
            </button>
        </div>

        <div class="collapse" id="weekContent3">
            <div class=" milestonecards row">

                <!-- WEEK 1 -->
                <div class="card-1">
                    <div class="week-card">
                        <div class="week-label">Week <span>1</span></div>
                        <h3 class="card-title">Python Basics & <span class="highlight-orange">Data Handling</span>
                        </h3>
                        <ul class="course-list">
                            <li>Python fundamentals</li>
                            <li>Working with datasets</li>
                            <li>Data cleaning using pandas</li>
                            <li>Handling missing data</li>
                            <li>Basic data analysis</li>
                        </ul>
                    </div>
                </div>

                <!-- WEEK 2 -->
                <div class="card-1">
                    <div class="week-card">
                        <div class="week-label">Week <span>2</span></div>
                        <h3 class="card-title">Data Analysis & <span class="highlight-orange">Visualization</span>
                        </h3>
                        <ul class="course-list">
                            <li>Data visualization libraries</li>
                            <li>Charts and graphs</li>
                            <li>Exploratory data analysis</li>
                            <li>Insights generation</li>
                            <li>Mini projects</li>
                        </ul>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <!-- Milestone 4 -->
    <div class="container milestone-container">
        <div class="milestone-header">
            <h2>Milestone 4 - Duration: <span class="duration-text">3 weeks</span></h2>
            <div class="feature-bar mt-3">
                <span>Power BI & Data Visualization</span>
                <span class="text-muted">• 8 Live Sessions</span>
            </div>
            <p class="summary-text">Create powerful dashboards and visualize data insights using industry tools like
                Power BI.</p>
            <button class="toggle-btn" type="button" aria-expanded="false">
                <i class="fa-solid fa-arrow-right"></i>

            </button>
        </div>

        <div class="collapse" id="weekContent4">
            <div class=" milestonecards row">

                <!-- WEEK 1 -->
                <div class="card-1">
                    <div class="week-card">
                        <div class="week-label">Week <span>1</span></div>
                        <h3 class="card-title">Power BI <span class="highlight-orange">Basics</span></h3>
                        <ul class="course-list">
                            <li>Power BI interface & setup</li>
                            <li>Data import & transformation</li>
                            <li>Basic dashboard creation</li>
                            <li>Charts & visuals</li>
                            <li>Publishing reports</li>
                        </ul>
                    </div>
                </div>

                <!-- WEEK 2 -->

                <div class="card-1">
                    <div class="week-card">
                        <div class="week-label">Week <span>2</span></div>
                        <h3 class="card-title">Advanced Dashboards & <span class="highlight-orange">Insights</span></h3>
                        <ul class="course-list">
                            <li>Advanced visualizations</li>
                            <li>DAX basics</li>
                            <li>Interactive dashboards</li>
                            <li>Business insights reporting</li>
                            <li>Case study dashboards</li>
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
                <span>Projects & Career Preparation</span>
                <span class="text-muted">• 6 Live Sessions</span>
            </div>
            <p class="summary-text">Build your portfolio with real projects and prepare for job interviews in data
                analytics.</p>
            <button class="toggle-btn" type="button" aria-expanded="false">
                <i class="fa-solid fa-arrow-right"></i>
            </button>
        </div>

        <div class="collapse" id="weekContent5">
            <div class="milestonecards row">

                <div class="card-1">
                    <div class="week-card">
                        <div class="week-label">Week <span>1</span></div>
                        <h3 class="card-title">Final Projects & <span class="highlight-orange">Portfolio</span></h3>
                        <ul class="course-list">
                            <li>End-to-end data project</li>
                            <li>Dashboard creation</li>
                            <li>Case study documentation</li>
                            <li>Portfolio building</li>
                            <li>Project presentation</li>
                        </ul>
                    </div>
                </div>

                <!-- WEEK 2 -->
                <div class="card-1">
                    <div class="week-card">
                        <div class="week-label">Week <span>2</span></div>
                        <h3 class="card-title">Career Support & <span class="highlight-orange">Placement</span></h3>
                        <ul class="course-list">
                            <li>Resume & LinkedIn optimization</li>
                            <li>Mock interviews</li>
                            <li>Interview preparation</li>
                            <li>Job assistance</li>
                            <li>Career guidance</li>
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

                    <p class="track-desc">Perfect for beginners to build strong foundations in data analytics</p>


                    <p class="old-price">₹5,999 Per Month</p>

                    <h3 class="new-price">
                        ₹3,999 Per Month
                        <span class="tax">Inclusive of all taxes</span>
                    </h3>

                    <ul class="track-list">
                        <li>16 Weeks Data Analytics Program</li>
                        <li>10+ Real-World Data Projects</li>
                        <li>Live Classes + Recorded Access</li>
                        <li>Excel, SQL & Python Training</li>
                        <li>Mentor & Community Support</li>
                        <li>Certification Included</li>
                    </ul>

                    <div class="btn-wrap">
                        <!-- <button class="color-btn">Read More</button> -->
                    </div>
                </div>

                <!-- Career Track -->
                <div class="track-card">
                    <h4 class="track-title">Career Track</h4>

                    <p class="track-desc">Advanced job-focused program with placement support</p>


                    <p class="old-price">₹6990 Per Month</p>

                    <h3 class="new-price">
                        ₹4,999 Per Month
                        <span class="tax">Inclusive of all taxes</span>
                    </h3>

                    <ul class="track-list">
                        <li>16 Weeks Advanced Program</li>
                        <li>20+ Industry Projects & Case Studies</li>
                        <li>Hands-on Dashboard & Analytics Tools</li>
                        <li>1:1 Mentorship & Doubt Support</li>
                        <li>Placement Assistance</li>
                        <li>Interview Preparation & Portfolio</li>  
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
                            <td><strong>₹3999 Per Month</strong></td>
                            <td><strong>₹4999 Per Month</strong></td>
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
            <small>Find answers about our online Data Analytics training, live classes, Power BI and SQL tools, practical projects, certification, and flexible learning experience.</small>
        </div>

        <div class="accordion-item">
            <div class="accordion-header active">
                <h5>How Are Online Data Analytics Classes Conducted?</h5>
            </div>
            <div class="accordion-content show">
                <p>Our online classes are conducted through live interactive sessions with expert mentors, practical demonstrations, assignments, and real-time doubt support to ensure an effective learning experience.</p>
            </div>
        </div>

        <div class="accordion-item">
            <div class="accordion-header">
                <h5>Is This Online Course Beginner Friendly?</h5>
            </div>
            <div class="accordion-content">
                <p>Yes, this training program is designed for beginners, students, graduates, and working professionals who want to build practical skills in analytics, reporting, and data visualization.</p>
            </div>
        </div>

        <div class="accordion-item">
            <div class="accordion-header">
                <h5>Which Analytics Tools Will I Learn?</h5>
            </div>
            <div class="accordion-content">
                <p>The course covers Excel, Power BI, SQL, dashboard creation, reporting tools, and data visualization techniques used in modern analytics and business environments.</p>
            </div>
        </div>

        <div class="accordion-item">
            <div class="accordion-header">
                <h5>Are Live Projects Included In Training?</h5>
            </div>
            <div class="accordion-content">
                <p>Yes, students work on practical assignments, case studies, dashboards, and real-world analytics projects to gain hands-on industry experience.</p>
            </div>
        </div>

        <div class="accordion-item">
            <div class="accordion-header">
                <h5>Can I Access Recorded Sessions Later?</h5>
            </div>
            <div class="accordion-content">
                <p>Yes, recorded sessions and learning resources are provided so students can revise concepts and continue learning at their own pace.</p>
            </div>
        </div>

        <div class="accordion-item">
            <div class="accordion-header">
                <h5>What Career Roles Can I Apply For?</h5>
            </div>
            <div class="accordion-content">
                <p>After completing the program, learners can explore opportunities such as Data Analyst, Business Analyst, Reporting Analyst, Dashboard Developer, and Analytics Associate.</p>
            </div>
        </div>

        <div class="accordion-item">
            <div class="accordion-header">
                <h5>Do You Provide Certification & Career Support?</h5>
            </div>
            <div class="accordion-content">
                <p>Yes, Netcoder Technology provides certification, project guidance, portfolio support, interview preparation, and career assistance for learners.</p>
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
     <!-- <PopUp Form  -->
        <div class="book-demo">
            <span class="close-btn" onclick="closeForm()">×</span>
            <h2><span>Book Your Demo class</span></h2>
            <form action="" onsubmit="return false;">
                <div class="main-inputs">
                    <div>
                        <label for="name">Name</label>
                        <input type="text" name="name" id="name" placeholder="Your Number">
                    </div>
                    <!--  -->
                    <div>
                        <label for="course">Select Course</label>
                        <select name="course" id="course" class="demo-courses">
                           
                        </select>
                    </div>
                    <!--  -->
                    <div>
                        <label for="date">Select Date</label>
                        <input type="date" name="date" id="date">
                    </div>
                    <!--  -->
                    <div>
                        <label for="number">Phone Number</label>
                        <input type="text" name="number" id="number" placeholder="77788-89999">
                    </div>
                    <!--  -->
                    <div>
                        <label for="email">Email</label>
                        <input type="email" name="email" id="email" placeholder="your@gmail.com">
                    </div>
                    <!--  -->
                    <div>
                        <label for="address">Address</label>
                        <input type="text" name="address" id="address" placeholder="Your full address">
                    </div>
                    <!--  -->
                </div>
                <!--  -->
                <div class="book-demo-slot">
                    <label for="slot">Select Slot</label>
                    <div class="book-demo-slot-btn">
                        <button class="btn1" id="morningBtn" onclick="shiftSlot('Morning')">
                            <svg width="19" height="19" viewBox="0 0 19 19" fill="none"
                                xmlns="http://www.w3.org/2000/svg">
                                <path
                                    d="M9.66047 13.5123C11.7878 13.5123 13.5123 11.7878 13.5123 9.66047C13.5123 7.53316 11.7878 5.80863 9.66047 5.80863C7.53315 5.80863 5.80862 7.53316 5.80862 9.66047C5.80862 11.7878 7.53315 13.5123 9.66047 13.5123Z"
                                     stroke-width="1.2" stroke-miterlimit="10" />
                                <path d="M9.66043 1.3208V3.80876"  stroke-width="1.2" stroke-miterlimit="10"
                                    stroke-linecap="round" />
                                <path d="M9.66043 15.5122V18.0002"  stroke-width="1.2"
                                    stroke-miterlimit="10" stroke-linecap="round" />
                                <path d="M1.32108 9.66036H3.80885"  stroke-width="1.2"
                                    stroke-miterlimit="10" stroke-linecap="round" />
                                <path d="M15.512 9.66036H17.9998"  stroke-width="1.2" stroke-miterlimit="10"
                                    stroke-linecap="round" />
                                <path d="M3.76312 15.5573L5.52235 13.7983"  stroke-width="1.2"
                                    stroke-miterlimit="10" stroke-linecap="round" />
                                <path d="M13.7982 5.52266L15.5574 3.76346"  stroke-width="1.2"
                                    stroke-miterlimit="10" stroke-linecap="round" />
                                <path d="M15.5574 15.5573L13.7982 13.7983"  stroke-width="1.2"
                                    stroke-miterlimit="10" stroke-linecap="round" />
                                <path d="M5.52235 5.52266L3.76312 3.76346"  stroke-width="1.2"
                                    stroke-miterlimit="10" stroke-linecap="round" />
                            </svg>
                           <span> Morning</span>
                        </button>
                        <button class="btn2" id="eveningBtn" onclick="shiftSlot('Evening')">
                            <svg width="22" height="14" viewBox="0 0 14 14" fill="none"
                                xmlns="http://www.w3.org/2000/svg">
                                <path d="M18 8C18 4.13487 14.8661 1 11 1C7.13387 1 4 4.13343 4 7.99855" 
                                    stroke-width="1.2" stroke-miterlimit="10" />
                                <path d="M1 8H21"  stroke-width="1.2" stroke-miterlimit="10"
                                    stroke-linecap="round" />
                                <path d="M4 10.5H18"  stroke-width="1.2" stroke-miterlimit="10"
                                    stroke-linecap="round" />
                                <path d="M7.5 13H14.5"  stroke-width="1.2" stroke-miterlimit="10"
                                    stroke-linecap="round" />
                            </svg>
                           <span> Evening</span>
                        </button>
                    </div>
                    <p id="slotWarning" style="color: #ff5532; font-size: 13px; margin-top: 8px; display: none; text-align: center; font-weight: 600;">Morning slot is not available after 12 PM for today.</p>
                </div>
                <!--  -->
          <p class="verify_war" id="verify_war"></p>

                <div class="book-demo-submit">
                    <button class="color-btn" onclick="verify()">Sumbit Your Details</button>
                </div>
            </form>
    
        </div>
        <div class="background" id="otpModal">
        <div class="otp split-layout">
            <button class="close-btn" id="closeOtpBtn">&times;</button>
            <div class="otp-left">
                <img src="{{ asset('images/otp-illustration.png') }}" alt="OTP Security Illustration">
            </div>
            <div class="otp-right">
                <form action onsubmit="return false;">
                    <h3>Verify Mobile Number</h3>
                    <div class="otpNumber">
                        <input type="number">
                        <input type="number" disabled>
                        <input type="number" disabled>
                        <input type="number" disabled>
                        <input type="number" disabled>
                        <input type="number" disabled>
                    </div>
                    <div class="error-msg">
                        <span class="error-msg-span"></span>
                    </div>
                    <p class="otpPara">Verify Captcha To Get OTP</p>
                    <div id="recaptcha-container"></div>
                    <button class="otp-btn-verify">Verify OTP & Book Demo</button>
                </form>
            </div>
        </div>
    </div>
              <!-- <PopUp Form Endded  -->
@endsection
