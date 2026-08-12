@extends('layouts.app')

@section('title', 'Online Ethical Hacking Course in India | Netcoder Technology')
@section('meta_description', 'Join Netcoder Technology’s Online Ethical Hacking Course and learn cyber security, penetration testing, Linux, network security, vulnerability assessment, and ethical hacking through live practical training.')
@section('canonical')
    <link rel="canonical" href="https://www.netcoder.in/Ethical-hacking-online.php">
@endsection
@section('schema')
<script type="application/ld+json">
@verbatim
{
  "@context": "https://schema.org",
  "@type": "Course",
  "name": "Online Ethical Hacking & Cyber Security Training Program",
  "description": "Professional online Ethical Hacking and Cyber Security training covering penetration testing, Linux, vulnerability assessment, network security, and cyber defense with practical labs.",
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
     "name": "Online Ethical Hacking Course",
     "item": "https://www.netcoder.in/Ethical-hacking-online.php"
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
                            <img src="{{ asset('images/Cyber attack-pana.png') }}" class="main-hero-img" alt="">
                        </div>

                        <!-- FLOATING TAGS -->
                        <div class="floating-tag tag1">Kali Linux </div>
                        <div class="floating-tag tag2">Pen Testing </div>
                        <div class="floating-tag tag3">Networking </div>
                        <div class="floating-tag tag4">Google Ads </div>
                        <div class="floating-tag tag5">Exploits </div>

                    </div>
                </div>

                <!-- TEXT -->
                <div class="col">
                    <div class="hero-content-box">
                        <h5>Online Ethical Hacking </h5>
                        <h2>Mentorship Program</h2>
                        <p>Build practical cyber security and ethical hacking skills with Netcoder Technology’s Online Ethical Hacking course. Learn penetration testing, Linux, network security, cyber defense techniques, and vulnerability assessment through live online classes, practical labs, and industry-focused training from anywhere in India.</p>

                        <ul>
                            <li>
                                <img src="{{ asset('images/Group 643.svg') }}">
                                20-Week Structured Program
                            </li>
                            <li>
                                <img src="{{ asset('images/Group 643.svg') }}">
                                Hands-on Cyber Security Labs
                            </li>
                            <li>
                                <img src="{{ asset('images/Group 643.svg') }}">
                                Real-Time Hacking Simulations
                            </li>
                            <li>
                                <img src="{{ asset('images/Group 643.svg') }}">
                                Placement & Certification Support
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
            <h2><span>Ethical Hacking Course?</span></h2>

          <p>This course is ideal for students, IT professionals, and tech enthusiasts who want to build a career in
                cyber security.</p>

            <p>If you are curious about how hackers think, want to secure systems, or aim to work in ethical hacking,
                penetration testing, or security analysis, this program is for you.</p>
        </div>
    </div> -->
    <section class="internship-section container">
        <div class="wrapper">

            <!-- Heading -->
            <div class="section-heading">
                <h2>
                    Ethical Hacking:
                    <span>Highlights</span>
                </h2>
                <p>
                    Discover the key features that make this Ethical Hacking course practical,
                    interactive, and career-focused.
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
                        <h3>hands-on hacking labs</h3>

                    </div>

                    <p class="card-desc">Practice real hacking techniques in a safe environment.</p>
                    <ul class="custom-list">
                        <li>Live attack simulations</li>
                        <li>Capture The Flag (CTF) challenges</li>
                    </ul>
                </div>

                <!-- Card 2 -->
                <div class="intern-card">
                    <div class="card-top">
                        <div class="icon-box">
                            <i class="fa-solid fa-laptop-code"></i>
                        </div>
                        <h3>industry tools & techniques</h3>


                    </div>

                    <p class="card-desc">Work with tools used by security professionals.</p>
                    <ul class="custom-list">

                        <li>Kali Linux, Metasploit</li>
                        <li>Wireshark, Burp Suite</li>
                    </ul>
                </div>

                <!-- Card 3 -->
                <div class="intern-card">
                    <div class="card-top">
                        <div class="icon-box">
                            <i class="fa-solid fa-users"></i>
                        </div>
                        <h3>real-world scenarios</h3>


                    </div>

                    <p class="card-desc">Understand real cyber attack cases.</p>
                    <ul class="custom-list">

                        <li>Vulnerability assessment</li>
                        <li>Security auditing</li>
                    </ul>
                </div>

            </div>

        </div>
    </section>

    <div class="container break left">
        <img src="{{ asset('images/which-course.png') }}" alt="Need guidance">
        <div>
            <h2>Want To Become An Ethical Hacker?</h2>
            <p>Build practical cybersecurity and ethical hacking skills with Netcoder Technology’s Online Ethical Hacking Mentorship Program. Learn network security, penetration testing, Kali Linux, vulnerability assessment, and modern cyber defense techniques through live mentorship, practical assignments, and real-world security learning designed for aspiring cybersecurity professionals.</p>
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

        <!-- ITEM 1-->
        <div class="timeline-item">
            <div class="circle">1</div>
            <div class="timeline-card">
                <h3>Networking <span>Fundamentals</span></h3>
                <p>Learn how networks work, protocols, IP addressing, and security basics.</p>
            </div>
        </div>

        <!-- ITEM 2-->
        <div class="timeline-item">
            <div class="circle">2</div>
            <div class="timeline-card">
                <h3>System <span>Security</span></h3>
                <p>Understand operating systems, vulnerabilities, and system hardening.</p>
            </div>
        </div>


        <!-- ITEM 3-->
        <div class="timeline-item">
            <div class="circle">3</div>
            <div class="timeline-card">
                <h3>Ethical <span>Hacking</span></h3>
                <p>Learn penetration testing, scanning, and exploitation techniques.</p>
            </div>
        </div>

        <!-- ITEM 4-->
        <div class="timeline-item">
            <div class="circle">4</div>
            <div class="timeline-card">
                <h3>Web App <span>Security</span></h3>
                <p>Identify vulnerabilities like XSS, SQL Injection, CSRF.</p>
            </div>
        </div>

        <!-- ITEM 5-->
        <div class="timeline-item">
            <div class="circle">5</div>
            <div class="timeline-card">
                <h3>Advanced <span>Security</span></h3>
                <p>Work on real-world cyber attacks and defense strategies.</p>
            </div>
        </div>


        <!-- ITEM 6-->
        <div class="timeline-item">
            <div class="circle">6</div>
            <div class="timeline-card">
                <h3>Career <span>Preparation</span></h3>
                <p>Prepare for interviews, certifications, and job roles.</p>
            </div>
        </div>
    </section>

    <div class="container">

        <!-- Header -->
        <div class="container courseCurriculum">

            <div>
                <h2 class="dm-heading">
                    Ethical Hacking <span>Course Curriculum</span>
                </h2>

                <p class="dm-desc">
                    A complete overview of our Ethical Hacking program, covering cybersecurity fundamentals, network
                    security,
                    penetration testing, vulnerability assessment, tools, and real-world security projects.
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
                <span>Networking & Cyber Security Basics</span>
                <span class="text-muted">• 6 Live Sessions</span>
                <span class="text-muted">• 2 Projects</span>
                <span class="text-muted">• 2 Case Studies</span>
            </div>
            <p class="summary-text">
                This milestone builds a strong foundation in cyber security and networking by introducing core concepts
                such as network architecture, protocols, system security, and ethical hacking fundamentals. You will
                understand how systems communicate, how vulnerabilities arise, and how attackers think, setting the base
                for advanced penetration testing and security practices.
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
                        <h3 class="card-title">Networking Fundamentals &
                            <span class="highlight-orange">Security Basics</span>
                        </h3>

                        <ul class="course-list">
                            <li>Introduction to Cyber Security & Ethical Hacking</li>
                            <li>Types of Hackers (White Hat, Black Hat, Grey Hat)</li>
                            <li>Networking Basics (LAN, WAN, TCP/IP, OSI Model)</li>
                            <li>IP Addressing, DNS, DHCP & Ports</li>
                            <li>Common Network Attacks (MITM, DoS, Phishing)</li>
                        </ul>
                    </div>
                </div>




                <!-- WEEK 2 -->
                <div class="card-1">
                    <div class="week-card">
                        <div class="week-label">Week <span>2</span></div>
                        <h3 class="card-title">Linux &
                            <span class="highlight-orange">Hacking Environment</span>
                        </h3>
                        <ul class="course-list">
                            <li>Introduction to Linux for Hackers</li>
                            <li>Kali Linux Installation & Setup</li>
                            <li>Linux Commands & File System Navigation</li>
                            <li>Setting up Virtual Lab (VirtualBox / VMware)</li>
                            <li>Introduction to Ethical Hacking Tools</li>
                        </ul>
                    </div>
                </div>

            </div>


        </div>
    </div>


    <!-- Milestone 2 -->
    <div class="container milestone-container">
        <div class="milestone-header">
            <h2>Milestone 2 - Duration: <span class="duration-text">5 weeks</span></h2>
            <div class="feature-bar mt-3">
                <span>Ethical Hacking & Penetration Testing</span>
                <span class="text-muted">• 6 Live Sessions</span>
                <span class="text-muted">• 2 Projects</span>
            </div>
            <p class="summary-text">
                This milestone introduces core ethical hacking techniques and penetration testing methodologies. You
                will learn how attackers gather information, scan systems, and identify vulnerabilities using
                industry-standard tools and techniques.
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
                        <h3 class="card-title">Reconnaissance & <span class="highlight-orange">Footprinting</span></h3>
                        <ul class="course-list">
                            <li>Passive & active reconnaissance techniques</li>
                            <li>Information gathering using OSINT tools</li>
                            <li>Domain, DNS & IP intelligence analysis</li>
                            <li>Understanding attack surface mapping</li>
                            <li>Target profiling techniques</li>
                        </ul>
                    </div>
                </div>
                <!-- WEEK 2 -->

                <div class="card-1">
                    <div class="week-card">
                        <div class="week-label">Week <span>2</span></div>
                        <h3 class="card-title">Scanning & <span class="highlight-orange">Vulnerability Analysis</span>
                        </h3>
                        <ul class="course-list">
                            <li>Network scanning using Nmap</li>
                            <li>Identifying open ports & services</li>
                            <li>Vulnerability scanning tools</li>
                            <li>Analyzing system weaknesses</li>
                            <li>Introduction to exploitation</li>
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
                <span>Web Application Security</span>
                <span class="text-muted">• 12 Live Sessions</span>
            </div>
            <p class="summary-text">
                This milestone focuses on web application security and common vulnerabilities. You will learn how
                attackers exploit websites and how to secure applications using best security practices.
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
                        <div class="week-label">Week <span>2</span></div>
                        <h3 class="card-title">XSS, CSRF & <span class="highlight-orange">Web Attacks</span></h3>
                        <ul class="course-list">
                            <li>Cross-Site Scripting (XSS)</li>
                            <li>Cross-Site Request Forgery (CSRF)</li>
                            <li>Session hijacking basics</li>
                            <li>Client-side vulnerabilities</li>
                            <li>Secure coding practices</li>
                        </ul>
                    </div>
                </div>

                <!-- WEEK 2 -->
                <div class="card-1">
                    <div class="week-card">
                        <div class="week-label">Week <span>1</span></div>
                        <h3 class="card-title">OWASP Top 10 & <span class="highlight-orange">SQL Injection</span></h3>
                        <ul class="course-list">
                            <li>Understanding OWASP Top 10</li>
                            <li>SQL Injection attacks</li>
                            <li>Database exploitation basics</li>
                            <li>Input validation techniques</li>
                            <li>Preventing SQL vulnerabilities</li>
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
                <span>Advanced Hacking Techniques</span>
                <span class="text-muted">• 12 Live Sessions</span>
            </div>
            <p class="summary-text">
                This milestone dives into advanced ethical hacking techniques including exploitation, wireless attacks,
                and social engineering strategies used in real-world cyber attacks.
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
                        <h3 class="card-title">Exploitation & <span class="highlight-orange">Metasploit Framework</span>
                        </h3>
                        <ul class="course-list">
                            <li>Introduction to exploitation</li>
                            <li>Working with Metasploit</li>
                            <li>Payloads & reverse shells</li>
                            <li>Privilege escalation basics</li>
                            <li>Post-exploitation techniques</li>
                        </ul>
                    </div>
                </div>

                <!-- WEEK 2 -->

                <div class="card-1">
                    <div class="week-card">
                        <div class="week-label">Week <span>2</span></div>
                        <h3 class="card-title">Wireless Hacking & <span class="highlight-orange">Social
                                Engineering</span></h3>
                        <ul class="course-list">
                            <li>Wi-Fi security vulnerabilities</li>
                            <li>Password cracking techniques</li>
                            <li>Wireless attack tools</li>
                            <li>Social engineering attacks</li>
                            <li>Human psychology in hacking</li>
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
                <span>Security Analyst & Career Readiness</span>
                <span class="text-muted">• 6 Live Sessions</span>
            </div>
            <p class="summary-text">
                This final milestone prepares you for real-world cyber security roles. You will learn threat analysis,
                incident response, and build your career profile for ethical hacking jobs.
            </p>
            <button class="toggle-btn" type="button" aria-expanded="false">
                <i class="fa-solid fa-arrow-right"></i>
            </button>
        </div>>


        <div class="collapse" id="weekContent5">
            <div class="milestonecards row">

                <div class="card-1">
                    <div class="week-card">
                        <div class="week-label">Week <span>1</span></div>
                        <h3 class="card-title">Security Monitoring & <span class="highlight-orange">Incident
                                Response</span></h3>
                        <ul class="course-list">
                            <li>Threat detection basics</li>
                            <li>Incident response lifecycle</li>
                            <li>Log analysis & monitoring</li>
                            <li>SIEM introduction</li>
                            <li>Security reporting</li>
                        </ul>
                    </div>
                </div>

                <!-- WEEK 2 -->
                <div class="card-1">
                    <div class="week-card">
                        <div class="week-label">Week <span>2</span></div>
                        <h3 class="card-title">Career Preparation & <span class="highlight-orange">Certifications</span>
                        </h3>
                        <ul class="course-list">
                            <li>Resume building</li>
                            <li>Portfolio creation</li>
                            <li>Mock interviews</li>
                            <li>CEH & Security+ guidance</li>
                            <li>Cyber security career roadmap</li>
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

                    <p class="track-desc">Perfect for beginners, freelancers & business owners to grow digitally</p>


                    <p class="old-price">₹4,999 Per Month</p>

                    <h3 class="new-price">
                        ₹2,999 Per Month
                        <span class="tax">Inclusive of all taxes</span>
                    </h3>

                    <ul class="track-list">
                        <li>20 Weeks Ethical Hacking Mentorship Program</li>
                        <li>20+ Real-World Security Projects & Certification</li>
                        <li>Hands-on Practice with Kali Linux & Tools</li>
                        <li>Community Access & Expert Mentorship</li>
                        <li>Bug Bounty & Freelancing Guidance</li>
                    </ul>

                    <div class="btn-wrap">
                        <!-- <button class="color-btn">Read More</button> -->
                    </div>
                </div>

                <!-- Career Track -->
                <div class="track-card">
                    <h4 class="track-title">Career Track</h4>

                    <p class="track-desc">Job-focused program with placement support & advanced training</p>


                    <p class="old-price">₹6,999 Per Month</p>

                    <h3 class="new-price">
                        ₹3,999 Per Month
                        <span class="tax">Inclusive of all taxes</span>
                    </h3>

                    <ul class="track-list">
                        <li>20 Weeks Advanced Ethical Hacking Program</li>
                        <li>30+ Industry-Level Projects & Certification</li>
                        <li>100% Placement Assistance Program</li>
                        <li>Advanced Penetration Testing Training</li>
                        <li>Resume, LinkedIn & Interview Preparation</li>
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
            <small>Get answers about our Online Ethical Hacking Course, cybersecurity training, penetration testing,
                network security, and career opportunities in ethical hacking.</small>
        </div>

        <div class="accordion-item">
            <div class="accordion-header active">
                <h5>Who can join Online Ethical Hacking course?</h5>
            </div>
            <div class="accordion-content show">
                <p>This Online Ethical Hacking course is ideal for beginners, students, IT professionals, cybersecurity
                    enthusiasts, and anyone who wants to learn how to protect systems and networks from cyber attacks.
                </p>
            </div>
        </div>

        <div class="accordion-item">
            <div class="accordion-header">
                <h5>Do I need any experience for Ethical Hacking training?</h5>
            </div>
            <div class="accordion-content">
                <p>No prior experience is required. We start with basics like networking, Linux fundamentals, and
                    cybersecurity concepts, then move to advanced ethical hacking and penetration testing techniques.
                </p>
            </div>
        </div>

        <div class="accordion-item">
            <div class="accordion-header">
                <h5>What will I learn in Ethical Hacking course online?</h5>
            </div>
            <div class="accordion-content">
                <p>You will learn network security, penetration testing, vulnerability assessment, web application
                    security, Kali Linux tools, password cracking, and real-world cyber attack prevention techniques.
                </p>
            </div>
        </div>

        <div class="accordion-item">
            <div class="accordion-header">
                <h5>Is Ethical Hacking a good career option?</h5>
            </div>
            <div class="accordion-content">
                <p>Yes, Ethical Hacking is a high-demand career in cybersecurity. Organizations need ethical hackers to
                    secure their systems, prevent data breaches, and protect sensitive information from cyber threats.
                </p>
            </div>
        </div>

        <div class="accordion-item">
            <div class="accordion-header">
                <h5>Will I work on real projects during training?</h5>
            </div>
            <div class="accordion-content">
                <p>Yes, you will work on real-world scenarios such as penetration testing labs, vulnerability scanning,
                    network security analysis, and simulated cyber attack environments for practical experience.</p>
            </div>
        </div>

        <div class="accordion-item">
            <div class="accordion-header">
                <h5>Will I get a certificate after completion?</h5>
            </div>
            <div class="accordion-content">
                <p>Yes, you will receive an Ethical Hacking certification after completing the course, which helps in
                    job opportunities, freelancing, and building a strong cybersecurity career.</p>
            </div>
        </div>

        <div class="accordion-item">
            <div class="accordion-header">
                <h5>Do you provide internship or job assistance?</h5>
            </div>
            <div class="accordion-content">
                <p>Yes, we provide internship opportunities, resume building, interview preparation, and job assistance
                    for roles like Ethical Hacker, Security Analyst, and Penetration Tester.</p>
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
                        <svg width="19" height="19" viewBox="0 0 19 19" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path
                                d="M9.66047 13.5123C11.7878 13.5123 13.5123 11.7878 13.5123 9.66047C13.5123 7.53316 11.7878 5.80863 9.66047 5.80863C7.53315 5.80863 5.80862 7.53316 5.80862 9.66047C5.80862 11.7878 7.53315 13.5123 9.66047 13.5123Z"
                                stroke-width="1.2" stroke-miterlimit="10" />
                            <path d="M9.66043 1.3208V3.80876" stroke-width="1.2" stroke-miterlimit="10"
                                stroke-linecap="round" />
                            <path d="M9.66043 15.5122V18.0002" stroke-width="1.2" stroke-miterlimit="10"
                                stroke-linecap="round" />
                            <path d="M1.32108 9.66036H3.80885" stroke-width="1.2" stroke-miterlimit="10"
                                stroke-linecap="round" />
                            <path d="M15.512 9.66036H17.9998" stroke-width="1.2" stroke-miterlimit="10"
                                stroke-linecap="round" />
                            <path d="M3.76312 15.5573L5.52235 13.7983" stroke-width="1.2" stroke-miterlimit="10"
                                stroke-linecap="round" />
                            <path d="M13.7982 5.52266L15.5574 3.76346" stroke-width="1.2" stroke-miterlimit="10"
                                stroke-linecap="round" />
                            <path d="M15.5574 15.5573L13.7982 13.7983" stroke-width="1.2" stroke-miterlimit="10"
                                stroke-linecap="round" />
                            <path d="M5.52235 5.52266L3.76312 3.76346" stroke-width="1.2" stroke-miterlimit="10"
                                stroke-linecap="round" />
                        </svg>
                        <span> Morning</span>
                    </button>
                    <button class="btn2" id="eveningBtn" onclick="shiftSlot('Evening')">
                        <svg width="22" height="14" viewBox="0 0 14 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M18 8C18 4.13487 14.8661 1 11 1C7.13387 1 4 4.13343 4 7.99855" stroke-width="1.2"
                                stroke-miterlimit="10" />
                            <path d="M1 8H21" stroke-width="1.2" stroke-miterlimit="10" stroke-linecap="round" />
                            <path d="M4 10.5H18" stroke-width="1.2" stroke-miterlimit="10" stroke-linecap="round" />
                            <path d="M7.5 13H14.5" stroke-width="1.2" stroke-miterlimit="10" stroke-linecap="round" />
                        </svg>
                        <span> Evening</span>
                    </button>
                </div>
                <p id="slotWarning"
                    style="color: #ff5532; font-size: 13px; margin-top: 8px; display: none; text-align: center; font-weight: 600;">
                    Morning slot is not available after 12 PM for today.</p>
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
