@extends('layouts.app')

@section('title', 'Graphic Design Course in Dharamshala | Netcoder Technology')
@section('meta_description', 'Join Netcoder Technology’s Graphic Design Course in Dharamshala and learn Photoshop, Illustrator, branding, visual design, typography, and creative design skills through practical training and projects.')
@section('canonical')
    <link rel="canonical" href="https://www.netcoder.in/foundation-graphic.html/">
@endsection
@section('schema')
<script type="application/ld+json">
@verbatim
{
  "@context": "https://schema.org",
  "@type": "Course",
  "name": "Foundation Graphic Design Training Program",
  "description": "Professional Graphic Design training covering Photoshop, Illustrator, branding, typography, social media creatives, and visual communication with practical learning.",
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
     "name": "Courses",
     "item": "https://www.netcoder.in/courses/"
   },
   {
     "@type": "ListItem",
     "position": 3,
     "name": "Graphic Design Course",
     "item": "https://www.netcoder.in/foundation-graphic.html"
   }
 ]
}
@endverbatim
</script>
@endsection
@section('content')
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

                    <a href="web&app-online.php">Full Stack & Apps</a>
                    <a href="digital-marketing-online.php">Digital Marketing</a>
                    <a href="data-science-online.php">Data Science</a>
                    <a href="data-analytics-online.php">Data Analytics</a>
                    <a href="Ethical-hacking-online.php">Ethical Hacking</a>
                </div>
            </div>
            <a href="Industrial-Training-&-Internship.php">Industrial Training</a>

            <a href="{{ url('/gallery') }}">Gallery</a>
            <a href="{{ url('/blog') }}">Blog</a>
            <a href="{{ url('/career') }}">Career</a>

            <a href="{{ url('/contact') }}">Contact</a>

        </div>
    </div>

    <div class="course-single container">
        <div>
            <img src="{{ asset('images/graphic-designing.png') }}" alt="Graphic Designing">
        </div>
        <div>
            <h2><span>Foundation Graphic Design Training Program</span></h2>
            <p>Graphic design has become an essential skill in today’s digital branding, advertising, and creative media
                industry. Netcoder Technology’s Foundation Graphic Design course in Dharamshala is designed to help
                students, creative learners, freelancers, and aspiring designers develop practical visual design and
                branding skills used across modern industries.<br>

                The training program covers <strong>Photoshop, Illustrator, typography, branding, logo design, social
                    media creatives, color theory, layout design, and visual communication concepts</strong> through
                practical assignments and creative projects. Students gain hands-on experience working on real-world
                design tasks and professional graphic design workflows.<br>

                With project-based learning, expert mentorship, and practical creative training, this program helps
                learners build industry-ready skills for careers in graphic design, branding, social media content
                creation, advertising, and digital media across Dharamshala, Himachal Pradesh, and beyond.
            </p>
            <a href="#" onclick="openBox()" class="color-btn">Book Demo class</a>
        </div>
    </div>
    <!-- Course Outline -->
    <div class="course-outline container">
        <div class="headings">
            <h2><span>Course outline</span></h2>
            <small>This is our course outline you can check below</small>
        </div>
        <div class="col">
            <!-- course outline main -->
            <ul>
                <li>
                    <h4>1.</h4>
                    <div>
                        <h4> Introduction to Graphic Design </h4>
                        <small>
                            Introduction to graphic design provides a basic understanding of the principles, tools, and
                            techniques used in visual communication. It covers fundamental concepts such as typography,
                            color theory, layout, and composition, serving as an entry point for individuals interested
                            in exploring the field of graphic design.</small>
                    </div>
                </li>
                <!--  -->
                <li>
                    <h4>2.</h4>
                    <div>
                        <h4>Digital Tools and Software</h4>
                        <small>
                            Digital tools and software are applications and programs used for creating, editing, and
                            managing digital content. They encompass a wide range of tools such as graphic design
                            software like Adobe Photoshop and Illustrator, video editing software like Adobe Premiere
                            Pro and Final Cut Pro, and productivity tools like Microsoft Office and Google Workspace
                        </small>
                    </div>
                </li>
                <!--  -->
                <li>
                    <h4>3.</h4>
                    <div>
                        <h4> Visual Communication and Branding </h4>
                        <small>
                            Visual communication is the use of images, graphics, and design elements to convey messages
                            and information effectively. Branding involves creating a unique identity for a product,
                            service, or organization through consistent visual elements such as logos, colors, and
                            typography, to evoke specific emotions and perceptions.</small>
                    </div>
                </li>
                <!--  -->
                <li>
                    <h4>4.</h4>
                    <div>
                        <h4>Design Projects and Portfolio Development</h4>
                        <small>
                            Design projects and portfolio development involve creating and showcasing a collection of
                            work that demonstrates a designer's skills, creativity, and expertise. This typically
                            includes a variety of design projects undertaken by the designer, presented in a visually
                            compelling manner to attract potential clients or employers.</small>
                    </div>
                </li>
                <!--  -->
                <li>
                    <h4>5.</h4>
                    <div>
                        <h4>User Experience (UX) and User Interface (UI) Design</h4>
                        <small>User Experience (UX) design focuses on creating seamless and enjoyable interactions
                            between users and products or services, ensuring they meet user needs and goals effectively.
                            User Interface (UI) design, on the other hand, deals with the visual and interactive
                            elements of a product or service, aiming to make the interface aesthetically pleasing,
                            intuitive, and easy to use. Together, UX and UI design collaborate to deliver a cohesive and
                            satisfying user experience.
                        </small>
                    </div>
                </li>
                <!--  -->
                <li>
                    <h4>6.</h4>
                    <div>
                        <h4>Motion Graphics and Animation</h4>
                        <small>Motion graphics involve the use of graphic design principles to create visually engaging
                            animations that convey information, evoke emotions, or tell stories. Animation, on the other
                            hand, is the process of bringing static images or objects to life through the illusion of
                            motion, typically through sequential drawings or digital manipulation.
                        </small>
                    </div>
                </li>
                <!--  -->
                <li>
                    <h4>7.</h4>
                    <div>
                        <h4>Digital Marketing and Social Media Design</h4>
                        <small>Digital marketing involves promoting products, services, or brands using digital channels
                            such as websites, search engines, email, and social media platforms to connect with
                            potential customers and drive engagement and sales. Social media design focuses specifically
                            on creating visually appealing and compelling content for social media platforms to attract,
                            engage, and retain followers, ultimately contributing to the overall digital marketing
                            strategy. </small>
                    </div>
                </li>
                <!--  -->
                <li>
                    <h4>8.</h4>
                    <div>
                        <h4>Specialization and Portfolio Refinement</h4>
                        <small>
                            Specialization refers to focusing expertise and skills on a specific area or niche within a
                            broader field. It involves becoming highly proficient and knowledgeable in that particular
                            aspect, allowing for deeper understanding and mastery.

                            Portfolio refinement involves continuously improving and optimizing one's collection of work
                            samples or projects to showcase skills, experience, and achievements effectively. </small>
                    </div>
                </li>
                <!--  -->
                <li>
                    <h4>9.</h4>
                    <div>
                        <h4>Industry Immersion and Final Project </h4>
                        <small>
                            Industry immersion involves deeply engaging with the workings, practices, and culture of a
                            specific industry. This typically includes gaining firsthand experience through internships,
                            job shadowing, or networking events to understand the challenges, trends, and dynamics
                            within the industry.A final project is the culmination of academic or professional studies,
                            where individuals showcase their skills, knowledge, and creativity by completing a
                            significant piece of work.
                        </small>
                    </div>
                </li>
                <!--  -->



            </ul>
            <!-- brochure form -->
            <div class="brochure-form">
                <div class="form">
                    <h4>Eligibility</h4>
                    <p>12th , equivalent and above</p>
                </div>
                <!--  -->
                <form onsubmit="sendFormData(); return false;" class="form">
                    <h4>Download Course Brochure</h4>
                    <div>
                        <div class="inputs">
                            <label for="name">
                                <svg width="16" height="16" viewBox="0 0 16 16" fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path
                                        d="M8 0C9.06087 0 10.0783 0.421427 10.8284 1.17157C11.5786 1.92172 12 2.93913 12 4C12 5.06087 11.5786 6.07828 10.8284 6.82843C10.0783 7.57857 9.06087 8 8 8C6.93913 8 5.92172 7.57857 5.17157 6.82843C4.42143 6.07828 4 5.06087 4 4C4 2.93913 4.42143 1.92172 5.17157 1.17157C5.92172 0.421427 6.93913 0 8 0ZM8 10C12.42 10 16 11.79 16 14V16H0V14C0 11.79 3.58 10 8 10Z"
                                        fill="#ff5532" />
                                    <defs>
                                        <linearGradient id="paint0_linear_219_95" x1="8" y1="0" x2="8" y2="16"
                                            gradientUnits="userSpaceOnUse">
                                            <stop stop-color="#FF8552" />
                                            <stop offset="1" stop-color="#FF4E4E" />
                                        </linearGradient>
                                    </defs>
                                </svg>

                            </label>
                            <input type="text" name="name" id="name" placeholder="enter Your name"
                                onfocus="this.placeholder = '' " onblur="this.placeholder = 'Enter Your Name'">
                        </div>
                        <!--  -->
                        <div class="inputs">
                            <label for="number"><svg width="16" height="16" viewBox="0 0 16 16" fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path
                                        d="M12.8205 15.9999C12.1233 15.9999 11.1438 15.7477 9.67704 14.9284C7.89346 13.9284 6.5139 13.0052 4.73996 11.2362C3.02961 9.52728 2.1973 8.42084 1.03242 6.30153C-0.283565 3.90864 -0.0592336 2.65434 0.191532 2.11827C0.490164 1.47754 0.930969 1.09432 1.50073 0.713963C1.82435 0.501973 2.16682 0.32025 2.52379 0.171099C2.55952 0.155742 2.59274 0.141099 2.62239 0.127884C2.79921 0.0482406 3.06712 -0.0721179 3.40648 0.056455C3.63295 0.141456 3.83513 0.315387 4.15163 0.627891C4.80069 1.2679 5.68766 2.69327 6.01486 3.39328C6.23455 3.86507 6.37994 4.1765 6.3803 4.52579C6.3803 4.93473 6.17454 5.25009 5.92485 5.59045C5.87805 5.65438 5.83161 5.71545 5.7866 5.77474C5.51476 6.13189 5.45511 6.2351 5.4944 6.41939C5.57406 6.78975 6.16811 7.89226 7.14438 8.8662C8.12065 9.84015 9.19159 10.3966 9.56345 10.4759C9.75563 10.5169 9.86101 10.4548 10.2297 10.1734C10.2825 10.133 10.3368 10.0912 10.3936 10.0494C10.7744 9.76622 11.0752 9.56586 11.4746 9.56586H11.4767C11.8243 9.56586 12.1218 9.71657 12.6148 9.96515C13.2578 10.2894 14.7263 11.1648 15.3703 11.8145C15.6836 12.1302 15.8583 12.3316 15.9437 12.5577C16.0723 12.898 15.9512 13.1648 15.8722 13.3434C15.859 13.373 15.8444 13.4055 15.829 13.4416C15.6787 13.7979 15.4958 14.1396 15.2828 14.4623C14.9031 15.0302 14.5184 15.4699 13.8761 15.7688C13.5463 15.9248 13.1854 16.0038 12.8205 15.9999Z"
                                        fill="#ff5532" />
                                    <defs>
                                        <linearGradient id="paint0_linear_219_97" x1="8" y1="0" x2="8" y2="16"
                                            gradientUnits="userSpaceOnUse">
                                            <stop stop-color="#FF8552" />
                                            <stop offset="1" stop-color="#FF4E4E" />
                                        </linearGradient>
                                    </defs>
                                </svg>
                            </label>
                            <input type="tel" name="number" id="number" placeholder="enter mobile number"
                                onfocus="this.placeholder = '' " onblur="this.placeholder = 'Enter Mobile Number'">
                        </div>
                        <!--  -->
                        <div class="inputs">
                            <label for="email"><svg width="16" height="13" viewBox="0 0 16 13" fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path
                                        d="M16 2.828V10.4C16 11.0122 15.7661 11.6012 15.3462 12.0466C14.9262 12.492 14.3519 12.7601 13.7408 12.796L13.6 12.8H2.4C1.78783 12.8 1.19879 12.5661 0.753391 12.1462C0.307994 11.7262 0.039914 11.1519 0.00400009 10.5408L0 10.4V2.828L7.556 7.8656L7.6488 7.9184C7.75816 7.97184 7.87828 7.99961 8 7.99961C8.12172 7.99961 8.24184 7.97184 8.3512 7.9184L8.444 7.8656L16 2.828Z"
                                        fill="#ff5532" />
                                    <path
                                        d="M13.6004 0C14.4644 0 15.222 0.456 15.6444 1.1416L8.00044 6.2376L0.356445 1.1416C0.557029 0.815814 0.832616 0.542721 1.16021 0.345106C1.48781 0.147491 1.85791 0.031085 2.23965 0.00559998L2.40045 0H13.6004Z"
                                        fill="#ff5532" />
                                    <defs>
                                        <linearGradient id="paint0_linear_219_99" x1="8" y1="2.828" x2="8" y2="12.8"
                                            gradientUnits="userSpaceOnUse">
                                            <stop stop-color="#FF8552" />
                                            <stop offset="1" stop-color="#FF4E4E" />
                                        </linearGradient>
                                        <linearGradient id="paint1_linear_219_99" x1="8.00045" y1="0" x2="8.00045"
                                            y2="6.2376" gradientUnits="userSpaceOnUse">
                                            <stop stop-color="#FF8552" />
                                            <stop offset="1" stop-color="#FF4E4E" />
                                        </linearGradient>
                                    </defs>
                                </svg>
                            </label>
                            <input type="email" name="email" id="email" placeholder="Enter Email Address"
                                onfocus="this.placeholder = '' " onblur="this.placeholder = 'Enter Email Address'"
                                autocapitalize="none" autocorrect="off" spellcheck="false" autocomplete="email"
                                style="text-transform: lowercase;" inputmode="email">


                        </div>
                        <button class="color-btn">Download Brochure</button>
                    </div>
                </form>

                <div class="form learn-card">
                    <h4>What You'll Learn</h4>
                    <ol>
                        <li>
                            <i class="fa-solid fa-circle-check"></i>
                            <span>Understand core design principles</span>
                        </li>
                        <li>
                            <i class="fa-solid fa-circle-check"></i>
                            <span>Work with industry-standard tools</span>
                        </li>
                        <li>
                            <i class="fa-solid fa-circle-check"></i>
                            <span>Create stunning visual designs</span>
                        </li>
                        <li>
                            <i class="fa-solid fa-circle-check"></i>
                            <span>Build a professional portfolio</span>
                        </li>
                        <li>
                            <i class="fa-solid fa-circle-check"></i>
                            <span>Prepare for real-world projects</span>
                        </li>
                    </ol>
                </div>

                <div class="form highlights-card">
                    <h4>Course Highlights</h4>
                    <div class="highlights-grid">
                        <div class="highlight-item">
                            <div class="highlight-icon-wrapper">
                                <i class="fa-solid fa-book-open"></i>
                            </div>
                            <div class="highlight-text-group">
                                <div class="highlight-number">40+</div>
                                <div class="highlight-label">Lessons</div>
                            </div>
                        </div>
                        <div class="highlight-item">
                            <div class="highlight-icon-wrapper">
                                <i class="fa-solid fa-briefcase"></i>
                            </div>
                            <div class="highlight-text-group">
                                <div class="highlight-number">10+</div>
                                <div class="highlight-label">Projects</div>
                            </div>
                        </div>
                        <div class="highlight-item">
                            <div class="highlight-icon-wrapper">
                                <i class="fa-solid fa-screwdriver-wrench"></i>
                            </div>
                            <div class="highlight-text-group">
                                <div class="highlight-number">10+</div>
                                <div class="highlight-label">Tools Covered</div>
                            </div>
                        </div>
                        <div class="highlight-item">
                            <div class="highlight-icon-wrapper">
                                <i class="fa-solid fa-award"></i>
                            </div>
                            <div class="highlight-text-group">
                                <div class="highlight-number">Certificate</div>
                                <div class="highlight-label">Included</div>
                            </div>
                        </div>
                    </div>
                </div>

                <!--  -->
            </div>
        </div>


    </div>



    <!-- tools you learn -->
    <div class="container tools-section">

        <!-- Ambient Blur Lighting -->
        <div class="orb orb-1"></div>
        <div class="orb orb-2"></div>

        <!-- SECTION HEADER -->
        <header class="tools-header">
            <span class="section-tag">TOOLS & TECHNOLOGIES</span>
            <h2>Software & Tools <span>You'll Master</span></h2>
            <p>
                Get hands-on experience with production-standard creative software through
                real-world client projects at Netcoder Technology, Dharamshala.
            </p>
        </header>

        <!-- TOOLS GRID -->
        <div class="tools-grid">

            <div class="tool-card">
                <div class="app-avatar ps-theme">Ps</div>
                <h3>Adobe Photoshop</h3>
                <p>Photo Editing & Retouching</p>
            </div>

            <div class="tool-card">
                <div class="app-avatar ai-theme">Ai</div>
                <h3>Adobe Illustrator</h3>
                <p>Vector Graphics & Logos</p>
            </div>

            <div class="tool-card">
                <div class="app-avatar id-theme">Id</div>
                <h3>Adobe InDesign</h3>
                <p>Magazine & Brochure Design</p>
            </div>

            <div class="tool-card">
                <div class="app-avatar figma-theme">
                    <i class="fa-brands fa-figma"></i>
                </div>
                <h3>Figma</h3>
                <p>UI/UX Design & Wireframes</p>
            </div>

            <div class="tool-card">
                <div class="app-avatar canva-theme">
                    <i class="fa-solid fa-palette"></i>
                </div>
                <h3>Canva Pro</h3>
                <p>Social Media Creatives</p>
            </div>

            <div class="tool-card">
                <div class="app-avatar ps-theme">Ae</div>
                <h3>After Effects</h3>
                <p>Motion Graphics & Animation</p>
            </div>

            <div class="tool-card">
                <div class="app-avatar ai-theme">Pr</div>
                <h3>Premiere Pro</h3>
                <p>Video Editing</p>
            </div>

            <div class="tool-card">
                <div class="app-avatar figma-theme">
                    <i class="fa-solid fa-font"></i>
                </div>
                <h3>Typography</h3>
                <p>Fonts & Text Styling</p>
            </div>

            <div class="tool-card">
                <div class="app-avatar canva-theme">
                    <i class="fa-solid fa-image"></i>
                </div>
                <h3>Branding</h3>
                <p>Identity Design</p>
            </div>

            <div class="tool-card">
                <div class="app-avatar id-theme">
                    <i class="fa-solid fa-print"></i>
                </div>
                <h3>Print Design</h3>
                <p>Marketing Materials</p>
            </div>

        </div>

    </div>

    <!-- industry demand -->
    <section class="industry-demand">
        <div class="container">

            <div class="industry-header">
                <span>INDUSTRY DEMAND</span>

                <h2>
                    Graphic Designers are among the most
                    in-demand creative professionals
                    in today's digital world.
                </h2>

                <p>
                    Businesses, startups, agencies, e-commerce brands, and content creators
                    rely on graphic designers for branding, marketing, social media,
                    advertising, and visual communication.
                </p>
            </div>

            <div class="stats-grid">

                <div class="stat-card">
                    <h3>35%</h3>
                    <p>Growth in digital design careers over the next few years</p>
                </div>

                <div class="stat-card">
                    <h3>50K+</h3>
                    <p>Graphic design job opportunities available across India</p>
                </div>

                <div class="stat-card">
                    <h3>₹3L-8L</h3>
                    <p>Average annual salary range for graphic designers</p>
                </div>

                <div class="stat-card">
                    <h3>9 in 10</h3>
                    <p>Businesses actively use design for branding and marketing</p>
                </div>

            </div>

            <div class="industry-footer">
                Graphic design skills are no longer optional — every modern business needs
                creative visual content to attract customers and build brand identity.
            </div>

        </div>
    </section>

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

    <!-- hiring section 2 -->
    <section class="hiring-section">

        <div class="containers">

            <div class="section-header">
                <div class="section-badge">
                    Industry Demand
                </div>

                <h2>
                    Companies with High Demand for Skilled Professionals
                </h2>

                <p>
                    These leading organizations consistently seek talented professionals with strong technical, design,
                    marketing, and business skills.
                </p>
            </div>

            <!-- ROW 1 -->

            <div class="logo-row row-1">
                <div class="logo-track">

                    <div class="logo-card"><img src="{{ asset('images/samsung_logo.png') }}" alt="Samsung"></div>
                    <div class="logo-card"><img src="{{ asset('images/google_PNG1.png') }}" alt="Google"></div>
                    <div class="logo-card"><img src="{{ asset('images/apple-logo-logo-icons-31.png') }}" alt="Apple"></div>
                    <div class="logo-card"><img src="{{ asset('images/Flipkart-logo.png') }}" alt="Flipkart"></div>
                    <div class="logo-card"><img src="{{ asset('images/amazon-logo-amazon-icon.webp') }}" alt="Amazon"></div>
                    <div class="logo-card"><img src="{{ asset('images/swiggy.webp') }}" alt="Swiggy"></div>
                    <div class="logo-card"><img src="{{ asset('images/Zomato-logo.png') }}" alt="Zomato"></div>


                    <div class="logo-card"><img src="{{ asset('images/samsung_logo.png') }}" alt="Samsung"></div>
                    <div class="logo-card"><img src="{{ asset('images/google_PNG1.png') }}" alt="Google"></div>
                    <div class="logo-card"><img src="{{ asset('images/apple-logo-logo-icons-31.png') }}" alt="Apple"></div>
                    <div class="logo-card"><img src="{{ asset('images/Flipkart-logo.png') }}" alt="Flipkart"></div>
                    <div class="logo-card"><img src="{{ asset('images/amazon-logo-amazon-icon.webp') }}" alt="Amazon"></div>

                </div>
            </div>

        </div>

    </section>
    <!-- ========== SUCCESS STORIES ========== -->
    <div class="testimonials-wrap container">
        <span class="section-eyebrow">Success Stories</span>
        <h2 class="section-title">Hear it from our students</h2>
        <div class="testimonials-grid" id="testimonialsGrid"></div>
        <div class="more-wrap">
            <a class="color-btn" href="https://www.youtube.com/@netcodertechnology/videos" target="_blank"
                rel="noopener">View more testimonials</a>
        </div>
    </div>

    <!-- popup -->
    <div class="popup-overlay" id="popupOverlay">
        <div class="popup-box" id="popupBox">
            <button class="popup-close" id="popupClose" aria-label="Close video">&times;</button>
        </div>
    </div>



    <!-- Google reviews -->
    <section class="nc-reviews">

        <div class="nc-container">

            <div class="nc-heading">

                <h2>What Our Students Say</h2>
                <p>
                    Real experiences from students who learned industry-ready skills
                    through practical training at Netcoder Technology.
                </p>
            </div>

            <div class="nc-slider-wrapper">

                <div class="nc-slider">

                    <!-- 1 -->
                    <div class="nc-card">
                        <div class="nc-user">
                            <div class="nc-avatar">M</div>
                            <div>
                                <h4>Muskan Choudhary</h4>
                                <span>Web & Graphic Designing</span>
                            </div>
                        </div>

                        <div class="nc-stars">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                        </div>

                        <p>
                            I have been studying at Netcoder Technology for the last 12 months.
                            The trainers are knowledgeable, supportive, and always ready to help.
                        </p>
                    </div>

                    <!-- 2 -->
                    <div class="nc-card">
                        <div class="nc-user">
                            <div class="nc-avatar">A</div>
                            <div>
                                <h4>Arushi Dhiman</h4>
                                <span>Graphic Designing</span>
                            </div>
                        </div>

                        <div class="nc-stars">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                        </div>

                        <p>
                            Learned Photoshop, Illustrator, branding, logo design,
                            typography and social media creatives through practical projects.
                        </p>
                    </div>

                    <!-- 3 -->
                    <div class="nc-card">
                        <div class="nc-user">
                            <div class="nc-avatar">E</div>
                            <div>
                                <h4>Elite Modeling Agency</h4>
                                <span>Digital Marketing</span>
                            </div>
                        </div>

                        <div class="nc-stars">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                        </div>

                        <p>
                            Excellent Digital Marketing course covering SEO, PPC,
                            Social Media Marketing and Google Analytics.
                        </p>
                    </div>

                    <!-- 4 -->
                    <div class="nc-card">
                        <div class="nc-user">
                            <div class="nc-avatar">K</div>
                            <div>
                                <h4>Kritika Rihalia</h4>
                                <span>Web & Graphic Designing</span>
                            </div>
                        </div>

                        <div class="nc-stars">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                        </div>

                        <p>
                            Even from a Humanities background, learning was easy because
                            of the supportive trainers and practical approach.
                        </p>
                    </div>

                    <!-- 5 -->
                    <div class="nc-card">
                        <div class="nc-user">
                            <div class="nc-avatar">A</div>
                            <div>
                                <h4>Abhishek</h4>
                                <span>Data Science</span>
                            </div>
                        </div>

                        <div class="nc-stars">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                        </div>

                        <p>
                            The Data Science program is well-structured and builds
                            strong theoretical and practical skills.
                        </p>
                    </div>

                    <!-- 6 -->
                    <div class="nc-card">
                        <div class="nc-user">
                            <div class="nc-avatar">A</div>
                            <div>
                                <h4>Amaan Sam</h4>
                                <span>Digital Marketing</span>
                            </div>
                        </div>

                        <div class="nc-stars">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                        </div>

                        <p>
                            Practical Digital Marketing training with SEO, Google Ads,
                            Social Media Marketing and real-world projects.
                        </p>
                    </div>

                </div>

            </div>

            <div class="nc-btn-wrap">
                <a href="https://www.google.com/search?sca_esv=dde3a9518543860a&rlz=1C1CHBF_enIN1134IN1135&sxsrf=APpeQnvW1gr9W_ag_pZCfy2tg59a17X6Lw:1785141581641&si=APenkKm7iecQ4G6P-TsbSMFKIQtv3EFIqRAFw-i8uEbk55Z-_yXoL3TLisELXlaWMufxL6LqPS7DWdqLHdatbinZgSlwcFK9hNfJJaDbljF0Huenx0MGgMSgWRJjaH7DyqMImn7kdB9AGWnyEFprd4hF_XS5ozWPeaWBJFcl0xRnL2T6LCFvr6Q%3D&q=Netcoder+Technology+-+Dharamshala+Reviews&sa=X"
                    target="_blank" class="color-btn">
                    View All Reviews
                </a>
            </div>

        </div>

    </section>

    <!-- FAQs -->
    <div class="accordion container">
        <div class="headings">
            <h2>Frequently Asked <span>Questions</span></h2>
            <small>Find answers about our Graphic Design training, Photoshop and Illustrator tools, practical creative
                projects, branding skills, certification, and career opportunities in visual design and digital
                media.</small>
        </div>
        <div class="accordion-item">
            <div class="accordion-header active">
                <h5>Can I Build A Creative Portfolio During This Course?</h5>
            </div>
            <div class="accordion-content show">
                <p>Yes, students work on branding projects, posters, social media creatives, logo concepts, and
                    professional design assignments to build a strong graphic design portfolio.</p>
            </div>
        </div>
        <div class="accordion-item">
            <div class="accordion-header">
                <h5>Is This Course Helpful For Social Media & Branding Design?</h5>
            </div>
            <div class="accordion-content">
                <p>Absolutely. The program includes practical training in social media creatives, branding visuals,
                    marketing graphics, and digital content design used by modern businesses and creators.</p>
            </div>
        </div>
        <div class="accordion-item">
            <div class="accordion-header">
                <h5>Will I Learn Professional Design Software From Scratch?</h5>
            </div>
            <div class="accordion-content">
                <p>Yes, the course starts from design fundamentals and gradually covers professional tools like Adobe
                    Photoshop and Illustrator with practical creative exercises.</p>
            </div>
        </div>
        <div class="accordion-item">
            <div class="accordion-header">
                <h5>Can Students From Any Stream Join This Program?</h5>
            </div>
            <div class="accordion-content">
                <p>Yes, students from any educational background can join this course if they are interested in
                    creativity, branding, visual communication, and digital design.</p>
            </div>
        </div>
        <div class="accordion-item">
            <div class="accordion-header">
                <h5>What Makes This Graphic Design Training Different In Dharamshala?</h5>
            </div>
            <div class="accordion-content">
                <p>Netcoder Technology focuses on practical learning, real-world creative projects, portfolio
                    development, and industry-focused design skills to help learners become job-ready and
                    freelance-ready.</p>
            </div>
        </div>
        <div class="accordion-item">
            <div class="accordion-header">
                <h5>Do I Need Any Prior Design Experience To Join?</h5>
            </div>
            <div class="accordion-content">
                <p>No prior experience is required. The course is designed for beginners and starts with design
                    fundamentals before moving to advanced creative techniques.</p>
            </div>
        </div>

        <div class="accordion-item">
            <div class="accordion-header">
                <h5>Which Design Software Will I Learn?</h5>
            </div>
            <div class="accordion-content">
                <p>You will learn industry-standard tools including Adobe Photoshop, Adobe Illustrator, Canva, and other
                    essential graphic design applications used by professionals.</p>
            </div>
        </div>

        <div class="accordion-item">
            <div class="accordion-header">
                <h5>Will I Receive A Certificate After Completion?</h5>
            </div>
            <div class="accordion-content">
                <p>Yes, students receive a course completion certificate from Netcoder Technology after successfully
                    completing the training program and projects.</p>
            </div>
        </div>

        <div class="accordion-item">
            <div class="accordion-header">
                <h5>Are Real Client Projects Included In The Training?</h5>
            </div>
            <div class="accordion-content">
                <p>Yes, students get opportunities to work on practical projects inspired by real business requirements,
                    helping them gain industry-relevant experience.</p>
            </div>
        </div>

        <div class="accordion-item">
            <div class="accordion-header">
                <h5>Can I Start Freelancing After Completing This Course?</h5>
            </div>
            <div class="accordion-content">
                <p>Yes, the course helps you develop portfolio projects, branding skills, and professional workflows
                    that can help you start freelance graphic design work.</p>
            </div>
        </div>

        <div class="accordion-item">
            <div class="accordion-header">
                <h5>Does The Course Cover Logo Design And Brand Identity?</h5>
            </div>
            <div class="accordion-content">
                <p>Yes, students learn logo design, color theory, typography, brand guidelines, visual identity
                    creation, and professional branding techniques.</p>
            </div>
        </div>

        <div class="accordion-item">
            <div class="accordion-header">
                <h5>Will I Learn Social Media Post And Advertisement Design?</h5>
            </div>
            <div class="accordion-content">
                <p>Yes, the curriculum includes Instagram posts, Facebook ads, YouTube thumbnails, banner designs,
                    marketing creatives, and promotional graphics.</p>
            </div>
        </div>

        <div class="accordion-item">
            <div class="accordion-header">
                <h5>Are Placement Assistance And Interview Preparation Provided?</h5>
            </div>
            <div class="accordion-content">
                <p>Yes, Netcoder Technology provides career guidance, portfolio reviews, interview preparation, resume
                    support, and placement assistance for eligible students.</p>
            </div>
        </div>

        <div class="accordion-item">
            <div class="accordion-header">
                <h5>How Long Does It Take To Complete The Graphic Design Course?</h5>
            </div>
            <div class="accordion-content">
                <p>The duration depends on the selected training program, but most students complete the course within a
                    few months while building a professional portfolio.</p>
            </div>
        </div>

        <div class="accordion-item">
            <div class="accordion-header">
                <h5>Why Choose Netcoder Technology For Graphic Design Training In Dharamshala?</h5>
            </div>
            <div class="accordion-content">
                <p>Netcoder Technology offers practical training, expert mentorship, live projects, portfolio
                    development, industry-relevant tools, certification, and career-focused learning in Dharamshala.</p>
            </div>
        </div>
    </div>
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
