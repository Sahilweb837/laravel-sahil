@extends('layouts.app')

@section('title', 'Best IT Training Institute in Dharamshala | Netcoder Technology')
@section('canonical')
    <link rel="canonical" href="https://www.netcoder.in/">
@endsection
@section('schema')
<script type="application/ld+json">
@verbatim
{
  "@context": "https://schema.org",
  "@type": "FAQPage",
  "mainEntity": [
      "@type": "Question",
      "name": "What Makes Netcoder Different?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Netcoder Technology focuses on practical learning, industry-oriented training, and real-world project experience. Our programs are designed to help students and professionals build job-ready skills that match current digital industry requirements."
      }
    },
    {
      "@type": "Question",
      "name": "Does Netcoder Provide Placement Support?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Yes, we provide career guidance, portfolio development support, interview preparation, and placement assistance to help learners explore better opportunities in the IT and digital industry."
      }
    },
    {
      "@type": "Question",
      "name": "Which Programs Does Netcoder Offer?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "We offer training in Data Science & AI, Data Analytics, Cyber Security, Full Stack Development, Digital Marketing, UI/UX Design, Graphic Design, Animation, Multimedia, and Content Creation."
      }
    },
    {
      "@type": "Question",
      "name": "Does Netcoder Offer Business Services?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Yes, apart from training, we provide professional IT and digital solutions including website development, branding, UI/UX design, social media management, content creation, and digital marketing services for startups and businesses."
      }
    },
    {
      "@type": "Question",
      "name": "Who Can Join Netcoder’s Programs?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Our programs are suitable for students, graduates, working professionals, freelancers, entrepreneurs, and anyone looking to build technical, creative, or digital skills for career growth or business development."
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
  "@type": "FAQPage",
  "mainEntity": [
    {
      "@type": "Question",
      "name": "Who can join Netcoder’s training programs?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Our training programs are open to fresh graduates, college students, and working professionals who want to start or advance their career in IT, design, and digital domains. We welcome learners from all backgrounds and skill levels."
      }
    },
    {
      "@type": "Question",
      "name": "Do I need prior experience to join?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "No prior experience is required. Our courses are designed for both beginners and advanced learners. We start from the basics and gradually move to advanced concepts, ensuring every student can keep up comfortably."
      }
    },
    {
      "@type": "Question",
      "name": "Will I get a certificate after completing training?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Yes, upon successful completion of the training, students receive an industry-recognized certificate from Netcoder Technology. This certificate validates your skills and boosts your career opportunities."
      }
    },
    {
      "@type": "Question",
      "name": "Does Netcoder offer internships?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Yes, we offer internship opportunities with real-world projects to help students gain practical industry exposure. Internships provide hands-on experience that strengthens your portfolio and makes you job-ready."
      }
    },
    {
      "@type": "Question",
      "name": "Does Netcoder provide workshops or seminars?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "We regularly conduct workshops, seminars, and masterclasses on trending technologies, career guidance, and industry practices. These sessions are led by industry experts to give students insights beyond the classroom."
      }
    }
  ]
}
@endverbatim
</script>
@endsection
@section('content')
<section id="hero" aria-label="Netcoder career programs">
        <div class="container hero-grid">
            <div class="hero-copy">
                <span class="eyebrow"> Career-focused learning</span>
                <h1>Turn Your Potential Into a <em><span id="heroCareerWord">Digital Career</span></em></h1>
                <p class="sub">Learn from industry mentors through practical training, live projects, internships,
                    portfolio building, and placement preparation at Netcoder Technology.</p>
                <div class="hero-ctas">
                    <a href="#" class="btn btn-primary" onclick="openBox(); return false;">Book Demo class <i class="fa-solid fa-arrow-right"></i></a>
                    <a href="https://wa.me/917590832055?text=Hi%20Netcoder%2C%20I%20want%20to%20book%20free%20career%20counselling"
                        target="_blank" rel="noopener" class="btn btn-ghost">Free Career Counselling</a>
                </div>
                <div class="avatar-proof">
                    <div class="avatar-stack">
                        <img src="{{ asset('images/abhishek.png') }}" alt="Netcoder student" loading="lazy">
                        <img src="{{ asset('images/aditiya.jpg') }}" alt="Netcoder student" loading="lazy">
                        <img src="{{ asset('images/akshay.png') }}" alt="Netcoder student" loading="lazy">
                        <img src="{{ asset('images/harshit.jpeg') }}" alt="Netcoder student" loading="lazy">
                    </div>
                    <div class="ap-text">
                        <b>500+ learners trained</b>
                        <span><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i> Practical, mentor-led learning</span>
                    </div>
                </div>
                <div class="trust-row">
                    <div class="trust-item"><i class="fa-solid fa-diagram-project"></i> Live client projects</div>
                    <div class="trust-item"><i class="fa-solid fa-chalkboard-user"></i> Expert mentors</div>
                    <div class="trust-item"><i class="fa-solid fa-briefcase"></i> Internship support</div>
                </div>
            </div>

            <div class="hero-visual">
                <div class="browser-mock">
                    <div class="browser-topbar">
                        <span class="dot"></span><span class="dot"></span><span class="dot"></span>
                        <div class="browser-url" id="heroPortfolioUrl"><i class="fa-solid fa-lock"></i> netcoder.in/programs/full-stack</div>
                    </div>
                    <div class="hero-slider" aria-live="polite">
                        <article class="hero-slide is-active" data-url="netcoder.in/programs/full-stack" data-headline="Digital Career">
                            <div class="hero-slide-image"><img src="{{ asset('images/full-stact-development.png') }}" alt="Full Stack Development training" loading="lazy"></div>
                            <div class="hero-slide-content"><span class="slide-kicker">Web Technologies</span><h2>Full Stack Web Development</h2><p>Build responsive products with front-end, back-end, databases, and deployment skills.</p><div class="slide-meta"><span><i class="fa-solid fa-code"></i> MERN & PHP</span><span><i class="fa-solid fa-laptop-code"></i> Live projects</span></div></div>
                        </article>
                        <article class="hero-slide" data-url="netcoder.in/programs/data-science-ai" data-headline="Data Scientist">
                            <div class="hero-slide-image"><img src="{{ asset('images/DataScience-BusinessAnalytics.png') }}" alt="Data Science and AI training" loading="lazy"></div>
                            <div class="hero-slide-content"><span class="slide-kicker">Future-ready skills</span><h2>Data Science &amp; AI</h2><p>Turn real datasets into confident decisions with Python, analytics, machine learning, and AI.</p><div class="slide-meta"><span><i class="fa-solid fa-chart-line"></i> Portfolio-ready</span><span><i class="fa-solid fa-user-tie"></i> Mentor guidance</span></div></div>
                        </article>
                        <article class="hero-slide" data-url="netcoder.in/programs/digital-design" data-headline="Digital Designer">
                            <div class="hero-slide-image"><img src="{{ asset('images/creative-design-solutions.png') }}" alt="Digital design training" loading="lazy"></div>
                            <div class="hero-slide-content"><span class="slide-kicker">Design &amp; multimedia</span><h2>Design, UI/UX &amp; Digital Media</h2><p>Shape ideas into polished visual work across branding, interfaces, motion, and content.</p><div class="slide-meta"><span><i class="fa-solid fa-pen-nib"></i> Creative tools</span><span><i class="fa-solid fa-briefcase"></i> Career support</span></div></div>
                        </article>
                    </div>
                    <div class="hero-slider-dots" aria-label="Choose a career program">
                        <button class="hero-dot is-active" type="button" aria-label="Show Full Stack Web Development" aria-pressed="true"></button>
                        <button class="hero-dot" type="button" aria-label="Show Data Science and AI" aria-pressed="false"></button>
                        <button class="hero-dot" type="button" aria-label="Show Design, UI/UX and Digital Media" aria-pressed="false"></button>
                    </div>
                </div>
                <div class="float-chip chip-offer"><div class="ico"><i class="fa-solid fa-certificate"></i></div><div class="txt"><b>Industry-ready</b><span>Projects that prove your skills</span></div></div>
                <div class="float-chip chip-mentor"><div class="ico"><i class="fa-solid fa-people-group"></i></div><div class="txt"><b>1:1 mentorship</b><span>Guidance when you need it</span></div></div>
                <div class="float-chip chip-progress"><div class="ico"><i class="fa-solid fa-chart-line"></i></div><div class="txt"><b>Career support</b><span>Portfolio to interview prep</span></div></div>
            </div>
        </div>
    </section>

    <!-- trust bar -->
    <section id="trustbar" aria-label="Netcoder outcomes">
        <div class="container trust-grid">
            <div class="trust-stat"><div class="num" data-count="500" data-suffix="+">0</div><div class="lbl">Students trained</div></div>
            <div class="trust-stat"><div class="num" data-count="50" data-suffix="+">0</div><div class="lbl">Projects delivered</div></div>
            <div class="trust-stat"><div class="num" data-count="120" data-suffix="+">0</div><div class="lbl">Internship placements</div></div>
            <div class="trust-stat"><div class="num" data-count="10" data-suffix="+">0</div><div class="lbl">Industry mentors</div></div>
            <div class="trust-stat"><div class="num" data-count="300" data-suffix="+">0</div><div class="lbl">Portfolios built</div></div>
            <div class="trust-stat"><div class="num" data-count="100" data-suffix="%">0</div><div class="lbl">Placement support</div></div>
        </div>
    </section>

    <!-- banner ends -->
    <!-- <div class="container multi-hp">
        <div>
            <img src="{{ asset('images/Multimedia.png') }}" alt>
        </div>
        <div>
            <h1><span>Netcoder Technology</span> - An EdTech Company Empowering Future Digital Careers</h1>
            <p>Netcoder Technology is a fast-growing EdTech company in Dharamshala, Himachal Pradesh, focused on delivering innovative, industry-oriented learning experiences for students, graduates, and professionals. We specialize in professional IT and multimedia education designed to bridge the gap between academic learning and real-world industry demands.<br> <br>

                Our training ecosystem offers a wide range of future-ready programs, including Data Science, Machine Learning & AI, Data Analytics, Cyber Security, MERN & MEAN Stack Development, Digital Marketing, Graphic Design, UI/UX Design, Animation, Multimedia, and Content Creation. Through hands-on projects, practical assignments, and expert mentorship, we help learners develop technical expertise and creative problem-solving skills for modern careers.<br> <br>

                As an EdTech-driven learning platform, Netcoder Technology combines technology, creativity, and innovation to provide engaging and career-focused education. Along with professional training, we support learners with internship opportunities, portfolio development, career guidance, and placement assistance—helping them confidently step into the digital workforce of tomorrow.</p>
        </div>
       
    </div> -->
    <!--  -->


  
    <!-- Hiring Partners -->
    <section class="hiring-section">

        <div class="containers">

            <div class="section-header">
                <div class="section-badge">
                    Student Placements
                </div>

                <h2>
                    Where Our Students Are Placed
                </h2>

                <p>
                    Our students have successfully launched their careers with growing technology companies, digital
                    agencies, and innovative startups across different industries.
                </p>
            </div>

            <!-- ROW 1 -->

            <div class="logo-row row-1">
                <div class="logo-track">

                    <div class="logo-card"><img src="{{ asset('images/app_mechanic_logo.png') }}" alt="App Mechanic"></div>
                    <div class="logo-card"><img src="{{ asset('images/social_gtm.avif') }}" alt="Social GTM"></div>
                    <div class="logo-card"><img src="{{ asset('images/cubix_technology_logo.png') }}" alt="Cubix Technology"></div>
                    <div class="logo-card"><img src="{{ asset('images/Development_logics_logo.png') }}" alt="Development Logics"></div>
                    <div class="logo-card"><img src="{{ asset('images/richest_soft_logo.svg') }}" alt="Richest Soft"></div>
                    <div class="logo-card"><img src="{{ asset('images/social_Simba.png') }}" alt="Social Simba"></div>
                    <div class="logo-card"><img src="{{ asset('images/revcatylist_logo.png') }}" alt="Social Simba"></div>

                    <div class="logo-card"><img src="{{ asset('images/app_mechanic_logo.png') }}" alt="App Mechanic"></div>
                    <div class="logo-card"><img src="{{ asset('images/social_gtm.avif') }}" alt="Social GTM"></div>
                    <div class="logo-card"><img src="{{ asset('images/cubix_technology_logo.png') }}" alt="Cubix Technology"></div>
                    <div class="logo-card"><img src="{{ asset('images/Development_logics_logo.png') }}" alt="Development Logics"></div>
                    <div class="logo-card"><img src="{{ asset('images/richest_soft_logo.svg') }}" alt="Richest Soft"></div>

                    <div class="logo-card"><img src="{{ asset('images/swiftedge_solutions_logo.webp') }}" alt="Swiftedge Solutions">
                    </div>
                    <div class="logo-card"><img src="{{ asset('images/cubeinfotech_logo.png') }}" alt="Cube Infotech"></div>
                    <div class="logo-card"><img src="{{ asset('images/unmeteredtechnologies_logo.png') }}" alt="Unmetered Technologies"></div>

                </div>
            </div>

            <!-- ROW 2 -->

            <div class="logo-row row-2">
                <div class="logo-track">

                    <div class="logo-card"><img src="{{ asset('images/vagabond_logo.png') }}" alt="Vagabond"></div>
                    <div class="logo-card"><img src="{{ asset('images/swiftedge_solutions_logo.webp') }}" alt="Swiftedge Solutions">
                    </div>
                    <div class="logo-card"><img src="{{ asset('images/cubeinfotech_logo.png') }}" alt="Cube Infotech"></div>
                    <div class="logo-card"><img src="{{ asset('images/unmeteredtechnologies_logo.png') }}" alt="Unmetered Technologies"></div>
                    <div class="logo-card"><img src="{{ asset('images/signore_black.png') }}" alt="Signore Technologies">
                    </div>

                    <div class="logo-card"><img src="{{ asset('images/vagabond_logo.png') }}" alt="Vagabond"></div>
                    <div class="logo-card"><img src="{{ asset('images/swiftedge_solutions_logo.webp') }}" alt="Swiftedge Solutions">
                    </div>
                    <div class="logo-card"><img src="{{ asset('images/cubeinfotech_logo.png') }}" alt="Cube Infotech"></div>
                    <div class="logo-card"><img src="{{ asset('images/unmeteredtechnologies_logo.png') }}" alt="Unmetered Technologies"></div>
                    <div class="logo-card"><img src="{{ asset('images/signore_black.png') }}" alt="Signore Technologies">
                    </div>
                    <div class="logo-card"><img src="{{ asset('images/cubeinfotech_logo.png') }}" alt="Cube Infotech"></div>
                    <div class="logo-card"><img src="{{ asset('images/unmeteredtechnologies_logo.png') }}" alt="Unmetered Technologies"></div>
                    <div class="logo-card"><img src="{{ asset('images/signore_black.png') }}" alt="Signore Technologies">
                    </div>

                </div>
            </div>

        </div>

    </section>
    <!--  -->
    <!-- success stories -->
    <div class="testimonials-wrap container">
        <span class="section-eyebrow">Success Stories</span>
        <h2 class="section-title">Hear it from our students</h2>
        <div class="testimonials-grid" id="testimonialsGrid"></div>
        <div class="more-wrap">
            <a class="color-btn" href="https://www.youtube.com/@netcodertechnology/videos" target="_blank"
                rel="noopener">View more testimonials</a>
        </div>
    </div>

    <div class="container break" id="career-guidance-cta">
        <img src="{{ asset('images/query.png') }}" alt="Have any query">
        <div>
            <h2> Need Guidance for the Right Career Path?</h2>
            <p>Netcoder Technology helps students and professionals explore future-ready learning opportunities with expert guidance, practical training, and career-focused support. Connect with our team to learn about admissions, training programs, internships, and placement assistance designed for today’s digital industry.</p>
            <a href="{{ url('/contact') }}" class="white-btn">Contact Us</a>
        </div>
    </div>
    <!--  -->

    <!-- online couses -->
    <!-- <div class="mentorship-section container">



        <div class="mentorship-header mt-5 mb-4">
            <h2>Online <span>Mentorship Program</span></h2>

            <p class="mt-2">
                Learn industry-ready skills with expert mentorship, live projects, and structured learning paths
                designed for your career growth.
            </p>
        </div>

        <div class="mentorship-grid d-flex flex-wrap justify-content-center gap-3">

            <a href="{{ url('/web-app-online') }}">
                <button class="btn color-btn px-5 py-3">Full Stack & Mobile Apps</button>
            </a>

            <a href="{{ url('/digital-marketing-online') }}">
                <button class="btn color-btn px-5 py-3">Digital Marketing Online</button>
            </a>

            <a href="{{ url('/data-science-online') }}">
                <button class="btn color-btn px-5 py-3">Data Science & AI</button>
            </a>

            <a href="{{ url('/data-analytics-online') }}">
                <button class="btn color-btn px-5 py-3">Data Analytics</button>
            </a>

            <a href="{{ url('/ethical-hacking-online') }}">
                <button class="btn color-btn px-5 py-3">Ethical Hacking</button>
            </a>

        </div>

    </div> -->


    <!-- online courses -->
    <div class="mentorship-section container">

        <div class="mentorship-header mt-5 mb-4">
            <h2>Online <span>Mentorship Program</span></h2>
            <p class="mt-2">
                Learn job-oriented digital skills through our online mentorship programs featuring expert guidance, live projects, practical assignments, <br> and flexible learning for students and professionals across India.
            </p>
        </div>

        <div class="mentorship-grid">

            <a href="{{ url('/web-app-online') }}" class="course-btn">
                Full Stack & Mobile Apps
            </a>

            <a href="{{ url('/digital-marketing-online') }}" class="course-btn">
                Digital Marketing Online
            </a>

            <a href="{{ url('/data-science-online') }}" class="course-btn">
                Data Science & AI
            </a>

            <a href="{{ url('/data-analytics-online') }}" class="course-btn">
                Data Analytics
            </a>

            <a href="{{ url('/ethical-hacking-online') }}" class="course-btn">
                Ethical Hacking
            </a>

        </div>
    </div>
    <!-- popular courses -->

    <div class="headings container" id="popular-programs-heading">
        <h2><span>Explore Our </span> Career-Focused IT Programs</h2>
        <small>Netcoder Technology offers career-focused training programs in Dharamshala designed for students, graduates, and professionals looking to build future-ready digital skills. Explore industry-oriented learning in Full Stack Web Development, Data Science & AI, Data Analytics, Cyber Security, Digital Marketing, Graphic Design, UI/UX Design, Animation, and Content Creation with practical training and real-world projects.</small>
    </div>
    <div class="main-card container" id="popular-programs">
        <div class="wrapper">
            <div class="navigations">
                <svg id="left" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1"
                        d="M5 12h14M5 12l4-4m-4 4 4 4" />
                </svg>

                <!--  -->
                <svg id="right" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1"
                        d="M19 12H5m14 0-4 4m4-4-4-4" />
                </svg>

            </div>
            <ul class="carousel">
                <li class="card active">

                    <h4> <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path
                                d="M10 7L3 7M21 7L14 7M14 7.25195C17.4505 8.14004 20 11.2722 20 14.9999M4 14.9999C4 11.2722 6.54955 8.14004 10 7.25195M3.6 19H4.4C4.96005 19 5.24008 19 5.45399 18.891C5.64215 18.7951 5.79513 18.6422 5.89101 18.454C6 18.2401 6 17.9601 6 17.4V16.6C6 16.0399 6 15.7599 5.89101 15.546C5.79513 15.3578 5.64215 15.2049 5.45399 15.109C5.24008 15 4.96005 15 4.4 15H3.6C3.03995 15 2.75992 15 2.54601 15.109C2.35785 15.2049 2.20487 15.3578 2.10899 15.546C2 15.7599 2 16.0399 2 16.6V17.4C2 17.9601 2 18.2401 2.10899 18.454C2.20487 18.6422 2.35785 18.7951 2.54601 18.891C2.75992 19 3.03995 19 3.6 19ZM11.6 9H12.4C12.9601 9 13.2401 9 13.454 8.89101C13.6422 8.79513 13.7951 8.64215 13.891 8.45399C14 8.24008 14 7.96005 14 7.4V6.6C14 6.03995 14 5.75992 13.891 5.54601C13.7951 5.35785 13.6422 5.20487 13.454 5.10899C13.2401 5 12.9601 5 12.4 5H11.6C11.0399 5 10.7599 5 10.546 5.10899C10.3578 5.20487 10.2049 5.35785 10.109 5.54601C10 5.75992 10 6.03995 10 6.6V7.4C10 7.96005 10 8.24008 10.109 8.45399C10.2049 8.64215 10.3578 8.79513 10.546 8.89101C10.7599 9 11.0399 9 11.6 9ZM19.6 19H20.4C20.9601 19 21.2401 19 21.454 18.891C21.6422 18.7951 21.7951 18.6422 21.891 18.454C22 18.2401 22 17.9601 22 17.4V16.6C22 16.0399 22 15.7599 21.891 15.546C21.7951 15.3578 21.6422 15.2049 21.454 15.109C21.2401 15 20.9601 15 20.4 15H19.6C19.0399 15 18.7599 15 18.546 15.109C18.3578 15.2049 18.2049 15.3578 18.109 15.546C18 15.7599 18 16.0399 18 16.6V17.4C18 17.9601 18 18.2401 18.109 18.454C18.2049 18.6422 18.3578 18.7951 18.546 18.891C18.7599 19 19.0399 19 19.6 19ZM22 7C22 7.55228 21.5523 8 21 8C20.4477 8 20 7.55228 20 7C20 6.44772 20.4477 6 21 6C21.5523 6 22 6.44772 22 7ZM4 7C4 7.55228 3.55228 8 3 8C2.44772 8 2 7.55228 2 7C2 6.44772 2.44772 6 3 6C3.55228 6 4 6.44772 4 7Z"
                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                        </svg><a href="{{ url('/graphic-and-web-designing') }}">Graphic
                            and Web Designing</a></h4>
                    <p>Our one-year diploma in web design, UX, and visual
                        communication teaches industry-standard tools
                        for graphics, responsive sites, and user-friendly
                        interfaces. Build a professional portfolio and
                        gain real-world experience to excel in web and
                        graphic design.</p>
                </li>
                <li class="card">
                    <h4><svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path
                                d="M14 17L17 14L14 11M10 7L7 10L10 13M7.8 21H16.2C17.8802 21 18.7202 21 19.362 20.673C19.9265 20.3854 20.3854 19.9265 20.673 19.362C21 18.7202 21 17.8802 21 16.2V7.8C21 6.11984 21 5.27976 20.673 4.63803C20.3854 4.07354 19.9265 3.6146 19.362 3.32698C18.7202 3 17.8802 3 16.2 3H7.8C6.11984 3 5.27976 3 4.63803 3.32698C4.07354 3.6146 3.6146 4.07354 3.32698 4.63803C3 5.27976 3 6.11984 3 7.8V16.2C3 17.8802 3 18.7202 3.32698 19.362C3.6146 19.9265 4.07354 20.3854 4.63803 20.673C5.27976 21 6.11984 21 7.8 21Z"
                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                        </svg><a href="{{ url('/fullstack-web-development') }}">Full
                            Stack Web Development</a></h4>
                    <p>This full-stack web development course covers
                        front-end and back-end components for modern web
                        apps. Students learn essential programming
                        languages, frameworks, and tools to create dynamic,
                        interactive websites through a comprehensive
                        introduction.</p>
                </li>
                <li class="card">
                    <h4><svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path
                                d="M17.2 14C17.477 14 17.6155 14 17.7278 14.0615C17.8204 14.1122 17.9065 14.2075 17.9478 14.3047C17.9978 14.4225 17.9852 14.5479 17.96 14.7987C17.8296 16.0987 17.3822 17.3514 16.6518 18.4445C15.7727 19.7601 14.5233 20.7855 13.0615 21.391C11.5997 21.9965 9.99113 22.155 8.43928 21.8463C6.88743 21.5376 5.46197 20.7757 4.34315 19.6568C3.22433 18.538 2.4624 17.1126 2.15372 15.5607C1.84504 14.0089 2.00347 12.4003 2.60897 10.9385C3.21447 9.47671 4.23985 8.22728 5.55544 7.34823C6.64856 6.61783 7.90125 6.17039 9.20131 6.03995C9.45207 6.01479 9.57745 6.00221 9.69528 6.0522C9.79249 6.09344 9.88776 6.17964 9.9385 6.27224C10 6.38449 10 6.52299 10 6.79999V13.2C10 13.48 10 13.62 10.0545 13.727C10.1024 13.8211 10.1789 13.8976 10.273 13.9455C10.38 14 10.52 14 10.8 14H17.2Z"
                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                            <path
                                d="M14 2.79999C14 2.52298 14 2.38448 14.0615 2.27223C14.1122 2.17963 14.2075 2.09344 14.3047 2.0522C14.4225 2.0022 14.5479 2.01478 14.7987 2.03993C16.6271 2.22333 18.346 3.03229 19.6569 4.34313C20.9677 5.65398 21.7767 7.37289 21.9601 9.20129C21.9852 9.45206 21.9978 9.57744 21.9478 9.69527C21.9066 9.79248 21.8204 9.88774 21.7278 9.93848C21.6155 9.99998 21.477 9.99999 21.2 9.99999L14.8 9.99999C14.52 9.99999 14.38 9.99999 14.273 9.94549C14.1789 9.89755 14.1024 9.82106 14.0545 9.72698C14 9.62003 14 9.48001 14 9.19999V2.79999Z"
                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                        </svg><a href="{{ url('/digital-marketing') }}">digital
                            marketing</a></h4>
                    <p>Ferret out into the fundamentals of digital
                        marketing. Our Digital Marketing course provides a
                        holistic view of online marketing strategies,
                        covering topics such as content marketing, email
                        marketing, and analytics. Learn how to create
                        effective campaigns and optimize your digital
                        presence.</p>
                </li>
                <li class="card">
                    <h4><svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path
                                d="M8.10008 21.221C6.71021 19.2375 5.89258 16.8243 5.89258 14.2187C5.89258 10.8443 8.6265 8.10938 11.9989 8.10938C15.3712 8.10938 18.1051 10.8443 18.1051 14.2187"
                                stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                            <path
                                d="M8.10008 21.221C6.71021 19.2375 5.89258 16.8243 5.89258 14.2187C5.89258 10.8443 8.6265 8.10938 11.9989 8.10938C15.3712 8.10938 18.1051 10.8443 18.1051 14.2187"
                                stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                            <path
                                d="M18.4359 20.3118C18.3259 20.3179 18.218 20.3281 18.107 20.3281C14.7347 20.3281 12.0007 17.5931 12.0007 14.2188"
                                stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                            <path
                                d="M18.4361 20.3118C18.3262 20.3179 18.2182 20.3281 18.1073 20.3281C14.7349 20.3281 12.001 17.5931 12.001 14.2188"
                                stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                            <path
                                d="M13.2694 21.9999C10.675 20.382 8.94705 17.5024 8.94705 14.2187C8.94705 12.5315 10.3145 11.164 12.0007 11.164C13.6869 11.164 15.0543 12.5315 15.0543 14.2187C15.0543 15.9059 16.4218 17.2733 18.108 17.2733C19.7942 17.2733 21.1616 15.9059 21.1616 14.2187C21.1616 9.1571 17.0602 5.05469 12.0017 5.05469C6.94319 5.05469 2.8418 9.1571 2.8418 14.2187C2.8418 15.3469 2.96806 16.4455 3.20021 17.5045"
                                stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                            <path
                                d="M13.2694 21.9999C10.675 20.382 8.94705 17.5024 8.94705 14.2187C8.94705 12.5315 10.3145 11.164 12.0007 11.164C13.6869 11.164 15.0543 12.5315 15.0543 14.2187C15.0543 15.9059 16.4218 17.2733 18.108 17.2733C19.7942 17.2733 21.1616 15.9059 21.1616 14.2187C21.1616 9.1571 17.0602 5.05469 12.0017 5.05469C6.94319 5.05469 2.8418 9.1571 2.8418 14.2187C2.8418 15.3469 2.96806 16.4455 3.20021 17.5045"
                                stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                            <path
                                d="M20.5257 5.86313C18.4435 3.4978 15.399 2 12.0002 2C8.60136 2 5.55687 3.4978 3.47461 5.86313"
                                stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                            <path
                                d="M20.5257 5.86313C18.4435 3.4978 15.399 2 12.0002 2C8.60136 2 5.55687 3.4978 3.47461 5.86313"
                                stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                        </svg><a href="{{ url('/ethical-hacking') }}">ethical
                            hacking</a></h4>
                    <p>Join the ranks of ethical hackers with our
                        specialized course. Understand the methodologies of
                        ethical hacking, penetration testing, and
                        vulnerability assessment. Develop the skills needed
                        to
                        identify and rectify potential security
                        vulnerabilities, ensuring the robustness of digital
                        systems.</p>
                </li>
                <li class="card">
                    <h4><svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path
                                d="M21.2 22C21.48 22 21.62 22 21.727 21.9455C21.8211 21.8976 21.8976 21.8211 21.9455 21.727C22 21.62 22 21.48 22 21.2V10.8C22 10.52 22 10.38 21.9455 10.273C21.8976 10.1789 21.8211 10.1024 21.727 10.0545C21.62 10 21.48 10 21.2 10L18.8 10C18.52 10 18.38 10 18.273 10.0545C18.1789 10.1024 18.1024 10.1789 18.0545 10.273C18 10.38 18 10.52 18 10.8V13.2C18 13.48 18 13.62 17.9455 13.727C17.8976 13.8211 17.8211 13.8976 17.727 13.9455C17.62 14 17.48 14 17.2 14H14.8C14.52 14 14.38 14 14.273 14.0545C14.1789 14.1024 14.1024 14.1789 14.0545 14.273C14 14.38 14 14.52 14 14.8V17.2C14 17.48 14 17.62 13.9455 17.727C13.8976 17.8211 13.8211 17.8976 13.727 17.9455C13.62 18 13.48 18 13.2 18H10.8C10.52 18 10.38 18 10.273 18.0545C10.1789 18.1024 10.1024 18.1789 10.0545 18.273C10 18.38 10 18.52 10 18.8V21.2C10 21.48 10 21.62 10.0545 21.727C10.1024 21.8211 10.1789 21.8976 10.273 21.9455C10.38 22 10.52 22 10.8 22L21.2 22Z"
                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                            <path
                                d="M10 6.8C10 6.51997 10 6.37996 10.0545 6.273C10.1024 6.17892 10.1789 6.10243 10.273 6.0545C10.38 6 10.52 6 10.8 6H13.2C13.48 6 13.62 6 13.727 6.0545C13.8211 6.10243 13.8976 6.17892 13.9455 6.273C14 6.37996 14 6.51997 14 6.8V9.2C14 9.48003 14 9.62004 13.9455 9.727C13.8976 9.82108 13.8211 9.89757 13.727 9.9455C13.62 10 13.48 10 13.2 10H10.8C10.52 10 10.38 10 10.273 9.9455C10.1789 9.89757 10.1024 9.82108 10.0545 9.727C10 9.62004 10 9.48003 10 9.2V6.8Z"
                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                            <path
                                d="M3 12.8C3 12.52 3 12.38 3.0545 12.273C3.10243 12.1789 3.17892 12.1024 3.273 12.0545C3.37996 12 3.51997 12 3.8 12H6.2C6.48003 12 6.62004 12 6.727 12.0545C6.82108 12.1024 6.89757 12.1789 6.9455 12.273C7 12.38 7 12.52 7 12.8V15.2C7 15.48 7 15.62 6.9455 15.727C6.89757 15.8211 6.82108 15.8976 6.727 15.9455C6.62004 16 6.48003 16 6.2 16H3.8C3.51997 16 3.37996 16 3.273 15.9455C3.17892 15.8976 3.10243 15.8211 3.0545 15.727C3 15.62 3 15.48 3 15.2V12.8Z"
                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                            <path
                                d="M2 2.8C2 2.51997 2 2.37996 2.0545 2.273C2.10243 2.17892 2.17892 2.10243 2.273 2.0545C2.37996 2 2.51997 2 2.8 2H5.2C5.48003 2 5.62004 2 5.727 2.0545C5.82108 2.10243 5.89757 2.17892 5.9455 2.273C6 2.37996 6 2.51997 6 2.8V5.2C6 5.48003 6 5.62004 5.9455 5.727C5.89757 5.82108 5.82108 5.89757 5.727 5.9455C5.62004 6 5.48003 6 5.2 6H2.8C2.51997 6 2.37996 6 2.273 5.9455C2.17892 5.89757 2.10243 5.82108 2.0545 5.727C2 5.62004 2 5.48003 2 5.2V2.8Z"
                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                        </svg><a href="{{ url('/data-science-machine-learning') }}">Data
                            Science</a></h4>
                    <p>Initiate a pilgrimage into the world of data with our
                        Data Science course. Learn the intricacies
                        of data analysis, visualization, and interpretation.
                        Acquire proficiency in programming
                        languages like Python and R, and discover the art of
                        transforming raw data into meaningful
                        insights.</p>
                </li>
                <li class="card">
                    <h4><svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path
                                d="M7 9.50006L2 12.0001L11.6422 16.8212C11.7734 16.8868 11.839 16.9196 11.9078 16.9325C11.9687 16.9439 12.0313 16.9439 12.0922 16.9325C12.161 16.9196 12.2266 16.8868 12.3578 16.8212L22 12.0001L17 9.50006M7 14.5001L2 17.0001L11.6422 21.8212C11.7734 21.8868 11.839 21.9196 11.9078 21.9325C11.9687 21.9439 12.0313 21.9439 12.0922 21.9325C12.161 21.9196 12.2266 21.8868 12.3578 21.8212L22 17.0001L17 14.5001M2 7.00006L11.6422 2.17895C11.7734 2.11336 11.839 2.08056 11.9078 2.06766C11.9687 2.05622 12.0313 2.05622 12.0922 2.06766C12.161 2.08056 12.2266 2.11336 12.3578 2.17895L22 7.00006L12.3578 11.8212C12.2266 11.8868 12.161 11.9196 12.0922 11.9325C12.0313 11.9439 11.9687 11.9439 11.9078 11.9325C11.839 11.9196 11.7734 11.8868 11.6422 11.8212L2 7.00006Z"
                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                        </svg><a href="{{ url('/animation') }}">2D & 3D Animation</a></h4>
                    <p>Enter the enchanting world of animation. Whether
                        you're interested in 2D or 3D animation, our
                        course provides a comprehensive understanding of
                        animation techniques, storytelling, and
                        industry-standard software.</p>
                </li>
                <li class="card">
                    <h4><svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path
                                d="M2 5.2C2 4.07989 2 3.51984 2.21799 3.09202C2.40973 2.71569 2.71569 2.40973 3.09202 2.21799C3.51984 2 4.0799 2 5.2 2H12.8C13.9201 2 14.4802 2 14.908 2.21799C15.2843 2.40973 15.5903 2.71569 15.782 3.09202C16 3.51984 16 4.0799 16 5.2V12.8C16 13.9201 16 14.4802 15.782 14.908C15.5903 15.2843 15.2843 15.5903 14.908 15.782C14.4802 16 13.9201 16 12.8 16H5.2C4.07989 16 3.51984 16 3.09202 15.782C2.71569 15.5903 2.40973 15.2843 2.21799 14.908C2 14.4802 2 13.9201 2 12.8V5.2Z"
                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                            <path
                                d="M8 11.2C8 10.0799 8 9.51984 8.21799 9.09202C8.40973 8.71569 8.71569 8.40973 9.09202 8.21799C9.51984 8 10.0799 8 11.2 8H18.8C19.9201 8 20.4802 8 20.908 8.21799C21.2843 8.40973 21.5903 8.71569 21.782 9.09202C22 9.51984 22 10.0799 22 11.2V18.8C22 19.9201 22 20.4802 21.782 20.908C21.5903 21.2843 21.2843 21.5903 20.908 21.782C20.4802 22 19.9201 22 18.8 22H11.2C10.0799 22 9.51984 22 9.09202 21.782C8.71569 21.5903 8.40973 21.2843 8.21799 20.908C8 20.4802 8 19.9201 8 18.8V11.2Z"
                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                        </svg><a href="{{ url('/autocad') }}">Auto CAD</a></h4>
                    <p>AutoCAD is a computer-aided design software program
                        used by professionals in fields such as
                        architecture, interior design, civil engineering,
                        mechanics and electronics. Aspiring drafters
                        can complete a certificate program in AutoCAD
                        drafting or enroll in an associate's degree in
                        drafting and design technology.</p>
                </li>
                <li class="card">
                    <h4><svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path
                                d="M7 2V6M7 16V20M17 4V8M17 18V22M2 6H12M2 16H12M12 8H22M12 18H22M12 20V3.6C12 3.03995 12 2.75992 11.891 2.54601C11.7951 2.35785 11.6422 2.20487 11.454 2.10899C11.2401 2 10.9601 2 10.4 2H6.8C5.11984 2 4.27976 2 3.63803 2.32698C3.07354 2.6146 2.6146 3.07354 2.32698 3.63803C2 4.27976 2 5.11984 2 6.8V15.2C2 16.8802 2 17.7202 2.32698 18.362C2.6146 18.9265 3.07354 19.3854 3.63803 19.673C4.27976 20 5.11984 20 6.8 20H12ZM12 4H17.2C18.8802 4 19.7202 4 20.362 4.32698C20.9265 4.6146 21.3854 5.07354 21.673 5.63803C22 6.27976 22 7.11984 22 8.8V17.2C22 18.8802 22 19.7202 21.673 20.362C21.3854 20.9265 20.9265 21.3854 20.362 21.673C19.7202 22 18.8802 22 17.2 22H13.6C13.0399 22 12.7599 22 12.546 21.891C12.3578 21.7951 12.2049 21.6422 12.109 21.454C12 21.2401 12 20.9601 12 20.4V4Z"
                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                        </svg><a href="{{ url('/digital-content-creator') }}">Digital
                            Content Creator</a></h4>
                    <p>Liberate your creativity in the post-production
                        realm. The Video Editing course teaches you the
                        art of storytelling through video. Master
                        industry-standard editing tools and techniques to
                        transform raw footage into polished, professional
                        videos.</p>
                </li>
            </ul>
        </div>
    </div>
    <!-- popular courses end-->

    <!-- who can join  -->

    <div class="join container" id="who-can-join">
        <div class="headings container">
            <h2><span>Who can join</span> our courses?</h2>
            <small>Our programs are open to students, graduates, working professionals, and entrepreneurs. Whether
                you’re just starting your journey in technology or aiming to upgrade your skills, we provide a
                supportive learning path for every level.</small>
        </div>
        <div class="join-col">
            <div>
                <p>Students</p>
            </div>
            <!--  -->
            <div>
                <p>Working Professionals</p>
            </div>
            <!--  -->
            <div>
                <p>Job Seekers</p>
            </div>
            <!--  -->
            <div>
                <p>Content Creator</p>
            </div>
            <!--  -->
        </div>
    </div>
    <!--  -->
    <!--  join end  -->
    <!--  -->
    <div class="container break left" id="career-direction-cta">
        <img src="{{ asset('images/which-course.png') }}" alt="Need guidance for course or services">
        <div>
            <h2>Confused About the Right Career Direction?</h2>
            <p>
                Whether you want to start a career in technology, upgrade your digital skills, or explore professional IT training in Dharamshala, Netcoder Technology is here to guide you. Our team helps students and professionals choose the right learning path based on career goals, industry trends, and future opportunities.

            </p>
            <a href="{{ url('/contact') }}" class="white-btn">Talk to an Expert</a>
        </div>
    </div>
    <!--  -->
    <!-- service section -->
    <!-- Services Section -->
    <section class="nc-services-section">
        <div class="container">
            <div class="nc-services-heading">
                <h2><span>Professional IT & Digital Services</span> in Dharamshala</h2>
                <p>Beyond training, Netcoder Technology also works as a creative IT and digital solutions company in Dharamshala, helping startups, businesses, and brands build a strong online presence. From website development and UI/UX design to branding, social media management, content creation, and digital marketing services, we provide modern digital solutions tailored for business growth and online visibility.</p>
            </div>

            <div class="nc-services-grid">

                <!-- Service 1 -->
                <a href="{{ url('/services') }}" class="nc-service-card">
                    <div class="nc-service-icon">
                        <i class="fa-solid fa-code"></i>
                    </div>
                    <h4>Development</h4>
                    <p>We build dynamic, user-friendly websites with full-stack expertise, ensuring performance,
                        scalability, and seamless user experience.</p>
                    <span class="nc-service-link">Explore Service →</span>
                </a>

                <!-- Service 2 -->
                <a href="{{ url('/services') }}" class="nc-service-card">
                    <div class="nc-service-icon">
                        <i class="fa-solid fa-palette"></i>
                    </div>
                    <h4>Creative Deign Solutions</h4>
                    <p>Creative design solutions including branding, UI/UX, and graphic design to build a strong and
                        consistent brand identity.</p>
                    <span class="nc-service-link">Explore Service →</span>
                </a>

                <!-- Service 3 -->
                <a href="{{ url('/services') }}" class="nc-service-card">
                    <div class="nc-service-icon">
                        <i class="fa-solid fa-bullhorn"></i>
                    </div>
                    <h4>Digital Engagement Solutions</h4>
                    <p>Digital engagement solutions that strengthen your brand through social media management, content
                        creation, and strategic digital marketing.</p>
                    <span class="nc-service-link">Explore Service →</span>
                </a>



            </div>

            <div class="nc-services-btn">
                <a href="{{ url('/services') }}" class="color-btn">View All Services</a>
            </div>
        </div>
    </section>
    <!-- end -->
    <!-- why choose us -->
    <div class="headings container" id="why-netcoder-heading">
        <h2>Why Choose<br><span>Netcoder Technology for Training & Digital Solutions?</span></h2>
        <small>At Netcoder Technology, we combine professional education with real-world innovation to help students, professionals, and businesses grow in today’s digital landscape. As a leading EdTech and IT solutions company in Dharamshala, Himachal Pradesh, we focus on practical learning, industry relevance, and technology-driven growth that creates real career and business impact.</small>
    </div>
    <div class="why-us container">
        <div>
            <div class="why-us-text">
                <svg viewBox="0 0 24 25" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path
                        d="M12 2.01672C6.486 2.01672 2 6.50272 2 12.0167C2 17.5307 6.486 22.0167 12 22.0167C17.514 22.0167 22 17.5307 22 12.0167C22 6.50272 17.514 2.01672 12 2.01672ZM10.001 16.4297L6.99545 13.4307C6.6047 13.0407 6.60391 12.4079 6.99369 12.017C7.38371 11.6259 8.01701 11.6252 8.40793 12.0154L9.999 13.6037L14.586 9.01672C14.9765 8.62626 15.6095 8.62626 16 9.01672C16.3905 9.40719 16.3905 10.0403 16 10.4307L10.001 16.4297Z"
                        fill="#ff5532" />
                    <defs>
                        <lineargradient id="paint0_linear_303_27" x1="12" y1="2.01672" x2="12" y2="22.0167"
                            gradientUnits="userSpaceOnUse">
                            <stop stop-color="#FB8454" />
                            <stop offset="1" stop-color="#FF4E4E" />
                        </lineargradient>
                    </defs>
                </svg>
                <div>
                    <h4>
                        Expert-Led Learning & Consultation
                    </h4>
                    <p> Learn from experienced mentors, developers, designers, and digital strategists who bring practical industry knowledge, real project exposure, and modern workflows into every training program and service.</p>
                </div>
            </div>
            <!--  -->
            <div class="why-us-text">
                <svg viewBox="0 0 24 25" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path
                        d="M12 2.01672C6.486 2.01672 2 6.50272 2 12.0167C2 17.5307 6.486 22.0167 12 22.0167C17.514 22.0167 22 17.5307 22 12.0167C22 6.50272 17.514 2.01672 12 2.01672ZM10.001 16.4297L6.99545 13.4307C6.6047 13.0407 6.60391 12.4079 6.99369 12.017C7.38371 11.6259 8.01701 11.6252 8.40793 12.0154L9.999 13.6037L14.586 9.01672C14.9765 8.62626 15.6095 8.62626 16 9.01672C16.3905 9.40719 16.3905 10.0403 16 10.4307L10.001 16.4297Z"
                        fill="#ff5532" />
                    <defs>
                        <lineargradient id="paint0_linear_303_27" x1="12" y1="2.01672" x2="12" y2="22.0167"
                            gradientUnits="userSpaceOnUse">
                            <stop stop-color="#FB8454" />
                            <stop offset="1" stop-color="#FF4E4E" />
                        </lineargradient>
                    </defs>
                </svg>
                <div>
                    <h4>
                        Hands-On Training with Real Projects
                    </h4>
                    <p>Our learning approach goes beyond theory. Students work on live projects, portfolio-building assignments, and collaborative tasks that build confidence and prepare them for real-world opportunities.</p>
                </div>
            </div>
            <!--  -->
            <div class="why-us-text">
                <svg viewBox="0 0 24 25" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path
                        d="M12 2.01672C6.486 2.01672 2 6.50272 2 12.0167C2 17.5307 6.486 22.0167 12 22.0167C17.514 22.0167 22 17.5307 22 12.0167C22 6.50272 17.514 2.01672 12 2.01672ZM10.001 16.4297L6.99545 13.4307C6.6047 13.0407 6.60391 12.4079 6.99369 12.017C7.38371 11.6259 8.01701 11.6252 8.40793 12.0154L9.999 13.6037L14.586 9.01672C14.9765 8.62626 15.6095 8.62626 16 9.01672C16.3905 9.40719 16.3905 10.0403 16 10.4307L10.001 16.4297Z"
                        fill="#ff5532" />
                    <defs>
                        <lineargradient id="paint0_linear_303_27" x1="12" y1="2.01672" x2="12" y2="22.0167"
                            gradientUnits="userSpaceOnUse">
                            <stop stop-color="#FB8454" />
                            <stop offset="1" stop-color="#FF4E4E" />
                        </lineargradient>
                    </defs>
                </svg>
                <div>
                    <h4>
                        Industry-Oriented Skill Development
                    </h4>
                    <p>From Data Science & AI to Cyber Security, Full Stack Development, Digital Marketing, UI/UX Design, Animation, and Multimedia — our programs are aligned with current industry trends and evolving digital technologies.</p>
                </div>
            </div>
            <!--  -->
            <div class="why-us-text">
                <svg viewBox="0 0 24 25" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path
                        d="M12 2.01672C6.486 2.01672 2 6.50272 2 12.0167C2 17.5307 6.486 22.0167 12 22.0167C17.514 22.0167 22 17.5307 22 12.0167C22 6.50272 17.514 2.01672 12 2.01672ZM10.001 16.4297L6.99545 13.4307C6.6047 13.0407 6.60391 12.4079 6.99369 12.017C7.38371 11.6259 8.01701 11.6252 8.40793 12.0154L9.999 13.6037L14.586 9.01672C14.9765 8.62626 15.6095 8.62626 16 9.01672C16.3905 9.40719 16.3905 10.0403 16 10.4307L10.001 16.4297Z"
                        fill="#ff5532" />
                    <defs>
                        <lineargradient id="paint0_linear_303_27" x1="12" y1="2.01672" x2="12" y2="22.0167"
                            gradientUnits="userSpaceOnUse">
                            <stop stop-color="#FB8454" />
                            <stop offset="1" stop-color="#FF4E4E" />
                        </lineargradient>
                    </defs>
                </svg>
                <div>
                    <h4>
                        Flexible Learning & Professional Support
                    </h4>
                    <p>Whether you are starting your career, upgrading your expertise, or building a business online, our flexible training programs and digital services are designed to support your goals effectively.</p>
                </div>
            </div>
            <!--  -->
            <div class="why-us-text">
                <svg viewBox="0 0 24 25" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path
                        d="M12 2.01672C6.486 2.01672 2 6.50272 2 12.0167C2 17.5307 6.486 22.0167 12 22.0167C17.514 22.0167 22 17.5307 22 12.0167C22 6.50272 17.514 2.01672 12 2.01672ZM10.001 16.4297L6.99545 13.4307C6.6047 13.0407 6.60391 12.4079 6.99369 12.017C7.38371 11.6259 8.01701 11.6252 8.40793 12.0154L9.999 13.6037L14.586 9.01672C14.9765 8.62626 15.6095 8.62626 16 9.01672C16.3905 9.40719 16.3905 10.0403 16 10.4307L10.001 16.4297Z"
                        fill="#ff5532" />
                    <defs>
                        <lineargradient id="paint0_linear_303_27" x1="12" y1="2.01672" x2="12" y2="22.0167"
                            gradientUnits="userSpaceOnUse">
                            <stop stop-color="#FB8454" />
                            <stop offset="1" stop-color="#FF4E4E" />
                        </lineargradient>
                    </defs>
                </svg>
                <div>
                    <h4>
                        Career Growth & Digital Transformation
                    </h4>
                    <p>We help learners and businesses move forward with confidence through internship opportunities, portfolio development, placement guidance, website solutions, branding, and digital growth strategies tailored for long-term success.</p>
                </div>
            </div>
            <!--  -->
        </div>
        <!--  -->
        <div>
            <img src="{{ asset('images/why-us.png') }}" alt="Why Choose Us">
        </div>
    </div>
    <!-- why choose us end -->
    <!-- internship experience -->
    <section class="nc-internship-section" id="nc-internship">
        <div class="container">
            <div class="nc-section-heading">
                <div>
                    <span class="nc-eyebrow">Applied experience</span>
                    <h2>Learn Today. <strong>Work Ready Tomorrow.</strong></h2>
                </div>
                <p>Build the habits, confidence, and practical experience employers look for before your first full-time role.</p>
            </div>

            <div class="nc-internship-grid">
                <article class="nc-internship-card">
                    <i class="fa-solid fa-building-columns" aria-hidden="true"></i>
                    <div><h3>Real Company Projects</h3><p>Work on practical briefs that reflect the goals and constraints of real businesses.</p></div>
                </article>
                <article class="nc-internship-card">
                    <i class="fa-solid fa-people-group" aria-hidden="true"></i>
                    <div><h3>Team Collaboration</h3><p>Learn to share ownership, communicate clearly, and deliver work with a team.</p></div>
                </article>
                <article class="nc-internship-card">
                    <i class="fa-solid fa-headset" aria-hidden="true"></i>
                    <div><h3>Client Communication</h3><p>Practice presenting your work, receiving feedback, and improving your solutions.</p></div>
                </article>
                <article class="nc-internship-card">
                    <i class="fa-solid fa-arrows-spin" aria-hidden="true"></i>
                    <div><h3>Agile Workflow</h3><p>Experience sprints, stand-ups, task boards, and deadlines used by digital teams.</p></div>
                </article>
                <article class="nc-internship-card">
                    <i class="fa-solid fa-industry" aria-hidden="true"></i>
                    <div><h3>Industry Exposure</h3><p>Leave with meaningful project experience you can explain in interviews and your portfolio.</p></div>
                </article>
                <article class="nc-internship-card">
                    <i class="fa-solid fa-certificate" aria-hidden="true"></i>
                    <div><h3>Internship Certificate</h3><p>Receive documentation of the skills and project work you completed with Netcoder.</p></div>
                </article>
            </div>
        </div>
    </section>

 

    <!-- career roadmap -->
    <section class="timeline nc-home-roadmap" id="nc-roadmap">
        <h2 class="nc-roadmap-title"><span>Netcoder Career Roadmap</span></h2>
        <p class="nc-roadmap-intro">A practical path from choosing the right program to building skills, projects, and confidence for the digital industry.</p>
        <div class="timeline-line"><div class="timeline-progress"></div></div>

        <div class="timeline-item"><div class="circle">1</div><div class="timeline-card"><h3>Discover Your <span>Career Track</span></h3><p>Explore Full Stack Development, Data Science and AI, Cyber Security, Digital Marketing, UI/UX, and creative programs with guidance from our counsellors.</p></div></div>
        <div class="timeline-item"><div class="circle">2</div><div class="timeline-card"><h3>Build Your <span>Foundation</span></h3><p>Learn the core tools, concepts, and workflows needed for your chosen path through structured classes and mentor-led practice.</p></div></div>
        <div class="timeline-item"><div class="circle">3</div><div class="timeline-card"><h3>Practice with <span>Live Projects</span></h3><p>Apply your learning to practical assignments and real-world projects that turn concepts into work you can confidently explain.</p></div></div>
        <div class="timeline-item"><div class="circle">4</div><div class="timeline-card"><h3>Grow through <span>Internship Experience</span></h3><p>Collaborate with teams, follow professional workflows, communicate your ideas, and build verifiable industry exposure.</p></div></div>
        <div class="timeline-item"><div class="circle">5</div><div class="timeline-card"><h3>Shape Your <span>Portfolio</span></h3><p>Present your strongest projects with a polished portfolio, resume, GitHub profile, or creative showcase built around your goals.</p></div></div>
        <div class="timeline-item"><div class="circle">6</div><div class="timeline-card"><h3>Prepare for Your <span>Career Launch</span></h3><p>Get interview preparation, communication guidance, career counselling, and placement support as you take your next step.</p></div></div>
    </section>

    <!-- FAQs -->
    <div class="accordion container">
        <div class="headings">
            <h2>Frequently Asked <span>Questions</span></h2>
            <small>Find answers to common questions about Netcoder Technology, our professional IT training programs, digital learning approach, placement support, and career-focused opportunities in today’s technology-driven industry.</small>
        </div>
        <div class="accordion-item">
            <div class="accordion-header active">
                <h5>What Makes Netcoder Different?</h5>
            </div>
            <div class="accordion-content show">
                <p>Netcoder Technology focuses on practical learning, industry-oriented training, and real-world project experience. Our programs are designed to help students and professionals build job-ready skills that match current digital industry requirements..</p>
            </div>
        </div>
        <div class="accordion-item">
            <div class="accordion-header">
                <h5>Does Netcoder Provide Placement Support?</h5>
            </div>
            <div class="accordion-content">
                <p>Yes, we provide career guidance, portfolio development support, interview preparation, and placement assistance to help learners explore better opportunities in the IT and digital industry.</p>
            </div>
        </div>
        <div class="accordion-item">
            <div class="accordion-header">
                <h5>Which Programs Does Netcoder Offer?</h5>
            </div>
            <div class="accordion-content">
                <p>We offer training in Data Science & AI, Data Analytics, Cyber Security, Full Stack Development, Python, Digital Marketing, UI/UX Design, Graphic Design, Animation, AutoCAD, and Content Creation.</p>
            </div>
        </div>
        <div class="accordion-item">
            <div class="accordion-header">
                <h5>Does Netcoder Offer Business Services?</h5>
            </div>
            <div class="accordion-content">
                <p>Yes, apart from training, we provide professional IT and digital solutions including website development, branding, UI/UX design, social media management, content creation, and digital marketing services for startups and businesses.</p>
            </div>
        </div>
        <div class="accordion-item">
            <div class="accordion-header">
                <h5>Who Can Join Netcoder’s Programs?</h5>
            </div>
            <div class="accordion-content">
                <p>Our programs are suitable for students, graduates, working professionals, freelancers, entrepreneurs, and anyone looking to build technical, creative, or digital skills for career growth or business development.</p>
            </div>
        </div>
    </div>
    <!-- Blogs -->
    <div class="blogs container">
        <div class="headings container">
            <h2>Latest <span>Blogs</span></h2>
            <small>Visit our blog to discover comprehensive information,
                practical advice, and the latest trends with
                our interesting information, stay informed and
                inspired.</small>
        </div>
        <div class="blog-col">
                <div class="blog-card">
                    <img src="{{ asset('images/typography-blog.png') }}" alt>
                    <a href="typography-blog.php">
                        <h5>How can typography be used effectively in branding and social media graphics?</h5>
                    </a>
                    <div>
                        <small>#Graphic Designing</small> <small>#Web Designing</small> <small>#UX & UI Designing</small>
                    </div>
                </div>
                <!--  -->
                <div class="blog-card">
                    <img src="{{ asset('images/trends.png') }}" alt>
                    <a href="graphics-trend-blog.php">
                        <h5>Top Graphic Design Trends to Watch in 2025</h5>
                    </a>
                    <div>
                        <small>#Graphic Designing</small> <small>#2025 trending</small> <small>#UX & UI Designing</small>
                    </div>
                </div>
                <!--  -->
                <div class="blog-card">
                    <img src="{{ asset('images/web-blog.png') }}" alt>
                    <a href="web-dev-blog.php">
                        <h5>How is Artificial Intelligence (AI) shaping the future of web development?</h5>
                    </a>
                    <div>
                        <small>#Web Development</small> <small>#Web Designing</small> <small>#AI</small>
                    </div>
                </div>
        </div>
        <div class="button">
            <a href="{{ url('/blog') }}" class="color-btn">Read All Blogs</a>
        </div>
    </div>
    <!-- Blogs end  -->



    <!-- <PopUp Form  -->

    <div class="book-demo">
        <span class="close-btn" onclick="closeForm()">×</span>
        <h2><span>Book Your Demo class</span></h2>
        <form action onsubmit="return false;">
            <div class="main-inputs">
                <div>
                    <label for="name">Name</label>
                    <input type="text" name="name" id="name" placeholder="Your Name">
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
                <label>Select Slot</label>
                <div class="book-demo-slot-btn">
                    <button type="button" class="btn1" id="morningBtn" onclick="shiftSlot('Morning')">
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
                    <button type="button" class="btn2" id="eveningBtn" onclick="shiftSlot('Evening')">
                        <svg width="22" height="14" viewBox="0 0 22 14" fill="none" xmlns="http://www.w3.org/2000/svg">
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
                <button type="button" class="color-btn" onclick="verify()">Sumbit Your
                    Details</button>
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


    <!-- ====== SUCCESS MODAL (ANIMATED CARD) ====== -->
    <style>
        @keyframes successFadeIn {
            from {
                opacity: 0
            }

            to {
                opacity: 1
            }
        }

        @keyframes successCardPop {
            0% {
                opacity: 0;
                transform: scale(.7) translateY(40px)
            }

            60% {
                transform: scale(1.03) translateY(-5px)
            }

            100% {
                opacity: 1;
                transform: scale(1) translateY(0)
            }
        }

        @keyframes checkBounce {
            0% {
                transform: scale(0);
                opacity: 0
            }

            50% {
                transform: scale(1.3)
            }

            70% {
                transform: scale(.9)
            }

            100% {
                transform: scale(1);
                opacity: 1
            }
        }

        @keyframes checkRing {
            0% {
                box-shadow: 0 0 0 0 rgba(76, 175, 80, .5)
            }

            70% {
                box-shadow: 0 0 0 20px rgba(76, 175, 80, 0)
            }

            100% {
                box-shadow: 0 0 0 0 rgba(76, 175, 80, 0)
            }
        }

        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(20px)
            }

            to {
                opacity: 1;
                transform: translateY(0)
            }
        }

        @keyframes shimmer {
            0% {
                background-position: -200% 0
            }

            100% {
                background-position: 200% 0
            }
        }

        @keyframes confettiFall {
            0% {
                transform: translateY(-10px) rotate(0);
                opacity: 1
            }

            100% {
                transform: translateY(350px) rotate(720deg);
                opacity: 0
            }
        }

        .success-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, .55);
            backdrop-filter: blur(6px);
            z-index: 99999;
            align-items: center;
            justify-content: center;
            animation: successFadeIn .3s ease
        }

        .success-card {
            background: #fff;
            border-radius: 20px;
            padding: 40px 35px 35px;
            max-width: 440px;
            width: 90%;
            text-align: center;
            position: relative;
            overflow: hidden;
            animation: successCardPop .6s cubic-bezier(.34, 1.56, .64, 1) forwards;
            box-shadow: 0 25px 80px rgba(0, 0, 0, .25)
        }

        .success-card .accent-bar {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 5px;
            background: linear-gradient(90deg, #FF5532, #ff7a5c, #4CAF50, #66BB6A);
            background-size: 200% 100%;
            animation: shimmer 3s linear infinite
        }

        .success-card .check-circle {
            width: 90px;
            height: 90px;
            border-radius: 50%;
            background: linear-gradient(135deg, #4CAF50, #66BB6A);
            margin: 0 auto 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            animation: checkBounce .7s .3s cubic-bezier(.34, 1.56, .64, 1) both, checkRing 1.5s .8s ease both
        }

        .success-card .check-circle span {
            font-size: 44px;
            color: #fff;
            text-shadow: 0 2px 8px rgba(0, 0, 0, .15)
        }

        .success-card h3 {
            font-size: 24px;
            font-weight: 700;
            color: #1a1a1a;
            margin: 0 0 6px;
            animation: slideUp .5s .5s ease both
        }

        .success-card .user-greeting {
            font-size: 15px;
            color: #666;
            line-height: 1.7;
            margin: 8px 0 0;
            animation: slideUp .5s .6s ease both
        }

        .success-card .user-greeting strong {
            color: #FF5532;
            font-size: 17px
        }

        .success-card .info-card {
            background: linear-gradient(135deg, #f8f9fa, #fff);
            border-radius: 14px;
            padding: 18px 20px;
            margin: 22px 0;
            border: 1px solid #eee;
            text-align: left;
            animation: slideUp .5s .7s ease both
        }

        .success-card .info-row {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 6px 0
        }

        .success-card .info-row:not(:last-child) {
            border-bottom: 1px solid #f0f0f0;
            padding-bottom: 10px;
            margin-bottom: 4px
        }

        .success-card .info-icon {
            width: 36px;
            height: 36px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            flex-shrink: 0
        }

        .success-card .info-label {
            font-size: 11px;
            color: #999;
            text-transform: uppercase;
            letter-spacing: .5px
        }

        .success-card .info-value {
            font-size: 14px;
            font-weight: 600;
            color: #333
        }

        .success-card .team-note {
            font-size: 12px;
            color: #bbb;
            margin-bottom: 20px;
            animation: slideUp .5s .8s ease both
        }

        .success-card .ok-btn {
            display: inline-block;
            padding: 13px 55px;
            border-radius: 10px;
            font-size: 15px;
            font-weight: 700;
            background: linear-gradient(135deg, #FF5532, #ff7a5c);
            border: none;
            color: #fff;
            cursor: pointer;
            box-shadow: 0 6px 20px rgba(255, 85, 50, .35);
            transition: transform .2s, box-shadow .2s;
            animation: slideUp .5s .9s ease both;
            letter-spacing: .5px
        }

        .success-card .ok-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 28px rgba(255, 85, 50, .45)
        }

        .success-card .close-x {
            position: absolute;
            top: 14px;
            right: 18px;
            font-size: 22px;
            font-weight: bold;
            cursor: pointer;
            color: #ccc;
            transition: color .2s;
            z-index: 2
        }

        .success-card .close-x:hover {
            color: #FF5532
        }

        .confetti {
            position: absolute;
            width: 8px;
            height: 8px;
            top: -10px;
            border-radius: 2px;
            animation: confettiFall 2.5s ease-in forwards
        }
    </style>

    <div class="success-overlay" id="successModal">
        <div class="success-card">
            <div class="accent-bar"></div>
            <span class="close-x" id="closeSuccessBtn">&times;</span>
            <div id="confettiContainer"></div>
            <div class="check-circle"><span>&#10004;</span></div>
            <h3>Booking Confirmed!</h3>
            <p class="user-greeting">Thank you <strong id="successUserName"></strong>!<br>Your information was
                successfully received by <strong>Netcoder Technology</strong>.</p>
            <div class="info-card">
                <div class="info-row">
                    <div class="info-icon" style="background:#fff3e0;"><i class="fa-regular fa-clock" style="color: #ff9800;"></i></div>
                    <div>
                        <div class="info-label">Slot</div>
                        <div class="info-value" id="successSlotText"></div>
                    </div>
                </div>
                <div class="info-row">
                    <div class="info-icon" style="background:#e8f5e9;"><i class="fa-regular fa-calendar-check" style="color: #4CAF50;"></i></div>
                    <div>
                        <div class="info-label">Date</div>
                        <div class="info-value" id="successDateText"></div>
                    </div>
                </div>
                <div class="info-row">
                    <div class="info-icon" style="background:#e3f2fd;"><i class="fa-solid fa-phone-volume" style="color: #2196F3;"></i></div>
                    <div>
                        <div class="info-label">What's Next</div>
                        <div class="info-value" style="font-weight:500;color:#666;">Our team will call you shortly</div>
                    </div>
                </div>
            </div>
            <p class="team-note">You will receive a confirmation on your email &amp; phone.</p>
            <button class="ok-btn" id="successOkBtn">Got It!</button>
        </div>
    </div>


    <!-- <PopUp Form Endded  -->
@endsection

@section('scripts')
<script>
    document.addEventListener("DOMContentLoaded", () => {
        const body = document.body;
        const trustbar = document.getElementById("trustbar");
        const flow = [
            document.getElementById("popular-programs-heading"),
            document.getElementById("popular-programs"),
            document.getElementById("who-can-join"),
            document.querySelector(".mentorship-section"),
            document.getElementById("why-netcoder-heading"),
            document.querySelector(".why-us"),
            document.getElementById("nc-internship"),
            document.getElementById("nc-roadmap"),
            document.querySelector(".hiring-section"),
            document.querySelector(".testimonials-wrap"),
            document.getElementById("career-guidance-cta"),
            document.querySelector(".nc-services-section"),
            document.getElementById("career-direction-cta"),
            document.querySelector(".accordion"),
            document.querySelector(".blogs")
        ];

        if (!trustbar || flow.some(section => !section)) return;

        let insertionPoint = trustbar;
        flow.forEach(section => {
            body.insertBefore(section, insertionPoint.nextElementSibling);
            insertionPoint = section;
        });
    });
</script>
@endsection
