@extends('layouts.app')

@section('title', 'Online Digital Marketing Training Program in India')
@section('meta_description', 'Join Netcoder Technology’s Online Digital Marketing Course and learn SEO, social media marketing, Google Ads, Meta Ads, content marketing, branding, and performance marketing through live practical training.')
@section('canonical')
    <link rel="canonical" href="https://www.netcoder.in/digital-marketing-online.php">
@endsection
@section('schema')
<script type="application/ld+json">
@verbatim
{
  "@context": "https://schema.org",
  "@type": "Course",
  "name": "Online Digital Marketing Training Program",
  "description": "Professional online Digital Marketing training covering SEO, Google Ads, Meta Ads, social media marketing, branding, analytics, and performance marketing with practical learning.",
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
     "name": "Online Digital Marketing Course",
     "item": "https://www.netcoder.in/digital-marketing-online.php"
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
                            <img src="{{ asset('images/digital-marketing.png') }}" class="main-hero-img" alt="">
                        </div>

                        <!-- FLOATING TAGS -->
                        <div class="floating-tag tag1">SEO</div>
                        <div class="floating-tag tag2">Google Ads</div>
                        <div class="floating-tag tag3">Growth</div>
                        <div class="floating-tag tag4">Analytics</div>
                        <div class="floating-tag tag5">Content</div>

                    </div>
                </div>

                <!-- TEXT -->
                <div class="col">
                    <div class="hero-content-box">
                        <h5>Online Digital Marketing</h5>
                        <h2>Mentorship Training Program</h2>
                        <p>Build practical digital marketing skills with Netcoder Technology’s Online Digital Marketing course. Learn SEO, social media marketing, Google Ads, Meta Ads, content marketing, branding, analytics, and performance marketing through live online classes, practical projects, and industry-focused mentorship from anywhere in India.
                        <ul>
                            <li>
                                <img src="{{ asset('images/Group 643.svg') }}">
                                12-Week Structured Program
                            </li>
                            <li>
                                <img src="{{ asset('images/Group 643.svg') }}">
                                Personal 1-on-1 Mentorship
                            </li>
                            <li>
                                <img src="{{ asset('images/Group 643.svg') }}">
                                Real Client Projects
                            </li>
                            <li>
                                <img src="{{ asset('images/Group 643.svg') }}">
                                Job Placement Support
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
            <h2><span>Digital Marketing Course?</span></h2>

           <p>You can join this digital marketing course online if you're ready to transform your career and achieve
                your dreams. If you're a student or fresher, you can start a high-paying career where creativity and
                technology come together.</p>
            <p>Entrepreneurs and business owners can learn how to grow their own brand, bring in more leads, and connect
                with their customers in new ways.</p>
        </div>
    </div> -->
    <section class="internship-section container">
        <div class="wrapper">

            <!-- Heading -->
            <div class="section-heading">
                <h2>
                    Digital Marketing:
                    <span>Highlights</span>
                </h2>
                <p>
                    Discover the key features that make this digital marketing course practical,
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
                        <h3>Cohort-Based Coding</h3>
                    </div>

                    <p class="card-desc">Learn with a group of motivated learners through structured live sessions and
                        guided mentorship.</p>

                    <ul class="custom-list">
                        <li>Interactive live classes with your cohort</li>
                        <li>Collaborate on assignments and discussions</li>
                    </ul>
                </div>

                <!-- Card 2 -->
                <div class="intern-card">
                    <div class="card-top">
                        <div class="icon-box">
                            <i class="fa-solid fa-laptop-code"></i>
                        </div>
                        <h3>on-the-go learning modules</h3>

                    </div>

                    <p class="card-desc">Access easy-to-understand lessons and resources anytime to learn at your own
                        pace.</p>
                    <ul class="custom-list">
                        <li>Recorded sessions & downloadable content</li>
                        <li>Learn anytime, anywhere on any device</li>
                    </ul>
                </div>

                <!-- Card 3 -->
                <div class="intern-card">
                    <div class="card-top">
                        <div class="icon-box">
                            <i class="fa-solid fa-users"></i>
                        </div>
                        <h3>peer-to-peer learning</h3>

                    </div>

                    <p class="card-desc">Grow faster by learning with others, sharing ideas, and solving problems
                        together.</p>
                    <ul class="custom-list">
                        <li>Group activities and peer feedback</li>
                        <li>Learn from different perspectives</li>
                    </ul>
                </div>

            </div>

        </div>
    </section>

    <div class="container break left">
        <img src="{{ asset('images/which-course.png') }}" alt="Need guidance">
        <div>
            <h2>Confused About How To Start In Digital Marketing?</h2>
            <p>Our Online Digital Marketing Mentorship Program is designed to guide beginners and aspiring marketers through practical SEO, content marketing, social media, and online growth strategies step by step.</p>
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
                <h3>Digital Marketing <span>Fundamentals</span></h3>
                <p>Build a strong foundation by understanding core concepts like SEO, social media, content marketing,
                    and paid ads. Learn how digital marketing works in real-world scenarios.</p>
            </div>
        </div>

        <div class="timeline-item">
            <div class="circle">2</div>
            <div class="timeline-card">
                <h3>Search Engine <span>Optimization</span></h3>
                <p>Master on-page and off-page SEO techniques. Learn keyword research, website optimization, and ranking
                    strategies to drive organic traffic to websites.</p>
            </div>
        </div>

        <div class="timeline-item">
            <div class="circle">3</div>
            <div class="timeline-card">
                <h3>Social Media <span>Marketing</span></h3>
                <p>Learn to create engaging campaigns on platforms like Instagram, Facebook, and LinkedIn. Build brand
                    awareness and generate leads through social media strategies.</p>
            </div>
        </div>

        <div class="timeline-item">
            <div class="circle">4</div>
            <div class="timeline-card">
                <h3>Paid Ads <span>& Campaigns</span></h3>
                <p>Run successful ad campaigns using Google Ads and Meta Ads. Understand targeting, budgeting, and
                    performance tracking to maximize ROI.</p>
            </div>
        </div>

        <div class="timeline-item">
            <div class="circle">5</div>
            <div class="timeline-card">
                <h3>Content <span>& Email Marketing</span></h3>
                <p>Create high-converting content and email campaigns. Learn copywriting, automation tools, and
                    strategies to nurture and convert leads.</p>
            </div>
        </div>

        <div class="timeline-item">
            <div class="circle">6</div>
            <div class="timeline-card">
                <h3>Live Projects <span>& Placement</span></h3>
                <p>Work on real-world projects, build your portfolio, and prepare for job interviews with expert
                    guidance to kickstart your digital marketing career.</p>
            </div>
        </div>
    </section>

    <div class="container">

        <!-- Header -->
        <div class="container courseCurriculum">

            <div>
                <h2 class="dm-heading">
                    Digital Marketing <span>Course Curriculum</span>
                </h2>

                <p class="dm-desc">
                    A detailed overview of our online digital marketing course, including all topics, case studies,
                    projects, and more.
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
            <div class="feature-bar mt-3">
                <span>Digital Marketing Foundations & Website Setup</span>
                <span class="text-muted">• 6 Live Sessions</span>
                <span class="text-muted">• 2 Projects</span>
                <span class="text-muted">• 2 Case Studies</span>
            </div>
            <p class="summary-text">This milestone helps you build a strong base in digital marketing by understanding
                core concepts, audience targeting, and creating your first website and landing pages.</p>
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
                        <h3 class="card-title">Digital Marketing <span class="highlight-orange">Basics</span></h3>
                        <ul class="course-list">
                            <li>Introduction to digital marketing channels</li>
                            <li>Understanding target audience & personas</li>
                            <li>Marketing funnel & customer journey</li>
                            <li>Basics of branding and positioning</li>
                            <li>Introduction to AI tools in marketing</li>
                        </ul>
                    </div>
                </div>




                <!-- WEEK 2 -->
                <div class="card-1">
                    <div class="week-card">
                        <div class="week-label">Week <span>2</span></div>
                        <h3 class="card-title">Website & Landing Page <span class="highlight-orange">Creation</span>
                        </h3>
                        <ul class="course-list">
                            <li>Website structure & essential pages</li>
                            <li>Introduction to WordPress / website builders</li>
                            <li>Domain & hosting setup basics</li>
                            <li>Designing high-converting landing pages</li>
                            <li>User experience & call-to-action strategies</li>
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
            <h2>Milestone 2 - Duration: <span class="duration-text">4 weeks</span></h2>
            <div class="feature-bar mt-3">
                <span>SEO & Organic Growth</span>
                <span class="text-muted">• 8 Live Sessions</span>
                <span class="text-muted">• 2 Projects</span>
            </div>
            <p class="summary-text">Learn how to rank websites on search engines and drive organic traffic using modern
                SEO techniques and tools.</p>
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
                        <h3 class="card-title">SEO Basics & <span class="highlight-orange">Keyword Research</span></h3>
                        <ul class="course-list">
                            <li>How search engines work</li>
                            <li>Keyword research tools & techniques</li>
                            <li>Search intent & keyword mapping</li>
                            <li>Competitor analysis basics</li>
                            <li>Content planning for SEO</li>
                        </ul>
                    </div>
                </div>
                <!-- WEEK 2 -->

                <div class="card-1">
                    <div class="week-card">
                        <div class="week-label">Week <span>2</span></div>
                        <h3 class="card-title">On-Page & Technical <span class="highlight-orange">SEO</span></h3>
                        <ul class="course-list">
                            <li>On-page optimization techniques</li>
                            <li>Meta tags & headings structure</li>
                            <li>Website speed optimization</li>
                            <li>Technical SEO fundamentals</li>
                            <li>SEO tools (Search Console, etc.)</li>
                        </ul>
                    </div>
                </div>

            </div>
        </div>
    </div>


    <!-- Milestone 3 -->
    <div class="container milestone-container">
        <div class="milestone-header">
            <h2>Milestone 3 - Duration: <span class="duration-text">3 weeks</span></h2>
            <div class="feature-bar mt-3">
                <span>Social Media & Content Marketing</span>
                <span class="text-muted">• 8 Live Sessions</span>
            </div>
            <p class="summary-text">Master social media platforms and content strategies to build brand presence and
                engagement.</p>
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
                        <h3 class="card-title">Social Media <span class="highlight-orange">Strategy</span></h3>
                        <ul class="course-list">
                            <li>Platform selection & audience targeting</li>
                            <li>Content calendar planning</li>
                            <li>Reels & short-form video strategy</li>
                            <li>Engagement & growth techniques</li>
                            <li>Brand building on social media</li>
                        </ul>
                    </div>
                </div>

                <!-- WEEK 2 -->
                <div class="card-1">
                    <div class="week-card">
                        <div class="week-label">Week <span>2</span></div>
                        <h3 class="card-title">Content & Influencer <span class="highlight-orange">Marketing</span></h3>
                        <ul class="course-list">
                            <li>Content writing & storytelling</li>
                            <li>Influencer marketing basics</li>
                            <li>Campaign planning & execution</li>
                            <li>Performance tracking</li>
                            <li>Affiliate marketing intro</li>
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
                <span>Paid Ads & Performance Marketing</span>
                <span class="text-muted">• 10 Live Sessions</span>
            </div>
            <p class="summary-text">Learn to run high-performing paid ad campaigns on Google and Meta platforms.</p>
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
                        <h3 class="card-title">Google Ads <span class="highlight-orange">Setup</span></h3>
                        <ul class="course-list">
                            <li>Google Ads account setup</li>
                            <li>Search campaign creation</li>
                            <li>Keyword targeting & bidding</li>
                            <li>Ad copywriting basics</li>
                            <li>Performance tracking</li>
                        </ul>
                    </div>
                </div>

                <!-- WEEK 2 -->

                <div class="card-1">
                    <div class="week-card">
                        <div class="week-label">Week <span>2</span></div>
                        <h3 class="card-title">Meta Ads & <span class="highlight-orange">Optimization</span></h3>
                        <ul class="course-list">
                            <li>Facebook & Instagram ads setup</li>
                            <li>Audience targeting strategies</li>
                            <li>Creative & ad formats</li>
                            <li>Pixel & tracking setup</li>
                            <li>A/B testing campaigns</li>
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
                <span>Analytics & Career Support</span>
                <span class="text-muted">• 6 Live Sessions</span>
            </div>
            <p class="summary-text">Understand analytics, track performance, and prepare for a successful digital
                marketing career.</p>
            <button class="toggle-btn" type="button" aria-expanded="false">
                <i class="fa-solid fa-arrow-right"></i>

            </button>
        </div>


        <div class="collapse" id="weekContent5">
            <div class="milestonecards row">

                <div class="card-1">
                    <div class="week-card">
                        <div class="week-label">Week <span>1</span></div>
                        <h3 class="card-title">Analytics & <span class="highlight-orange">Tracking</span></h3>
                        <ul class="course-list">
                            <li>Google Analytics basics</li>
                            <li>Tracking user behavior</li>
                            <li>Conversion tracking setup</li>
                            <li>Dashboard & reporting</li>
                            <li>Data-driven decisions</li>
                        </ul>
                    </div>
                </div>

                <!-- WEEK 2 -->
                <div class="card-1">
                    <div class="week-card">
                        <div class="week-label">Week <span>2</span></div>
                        <h3 class="card-title">Career & <span class="highlight-orange">Placement</span></h3>
                        <ul class="course-list">
                            <li>Resume & portfolio building</li>
                            <li>LinkedIn profile optimization</li>
                            <li>Mock interviews</li>
                            <li>Freelancing basics</li>
                            <li>Job assistance support</li>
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
                        <li>20 Weeks Digital Marketing Program</li>
                        <li>15+ Real-World Projects</li>
                        <li>Live Classes + Recorded Access</li>
                        <li>Tools Training (SEO, Ads, AI)</li>
                        <li>Community & Mentor Support</li>
                        <li>Certification Included</li>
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
                        <li>20 Weeks Advanced Program</li>
                        <li>25+ Industry Projects & Case Studies</li>
                        <li>Live Campaign Handling Experience</li>
                        <li>1:1 Mentorship & Doubt Support</li>
                        <li>100% Placement Assistance</li>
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
            <small>Get answers about our Online Digital Marketing Course, SEO training, Google Ads, social media
                marketing, and career opportunities in digital marketing.</small>
        </div>

        <div class="accordion-item">
            <div class="accordion-header active">
                <h5>Who can join Online Digital Marketing course?</h5>
            </div>
            <div class="accordion-content show">
                <p>This Online Digital Marketing course is perfect for beginners, students, entrepreneurs, freelancers,
                    and working professionals who want to build a career in digital marketing or grow their business
                    online.</p>
            </div>
        </div>

        <div class="accordion-item">
            <div class="accordion-header">
                <h5>Do I need any experience for Digital Marketing training?</h5>
            </div>
            <div class="accordion-content">
                <p>No prior experience is required. We start from basics like SEO, social media marketing, and website
                    fundamentals and move to advanced strategies like Google Ads and performance marketing.</p>
            </div>
        </div>

        <div class="accordion-item">
            <div class="accordion-header">
                <h5>What will I learn in Digital Marketing course online?</h5>
            </div>
            <div class="accordion-content">
                <p>You will learn SEO (Search Engine Optimization), Social Media Marketing (SMM), Google Ads (PPC),
                    Email Marketing, Content Marketing, Affiliate Marketing, and Analytics tools like Google Analytics.
                </p>
            </div>
        </div>

        <div class="accordion-item">
            <div class="accordion-header">
                <h5>Is Digital Marketing a good career option?</h5>
            </div>
            <div class="accordion-content">
                <p>Yes, Digital Marketing is one of the fastest-growing career fields. Every business needs online
                    marketing experts to promote products, increase sales, and grow brand visibility.</p>
            </div>
        </div>

        <div class="accordion-item">
            <div class="accordion-header">
                <h5>Will I work on real projects during training?</h5>
            </div>
            <div class="accordion-content">
                <p>Yes, you will work on live projects such as SEO campaigns, social media page growth, Google Ads
                    campaigns, and website marketing strategies for real experience.</p>
            </div>
        </div>

        <div class="accordion-item">
            <div class="accordion-header">
                <h5>Will I get a certificate after completion?</h5>
            </div>
            <div class="accordion-content">
                <p>Yes, you will receive a completion certificate in Digital Marketing which can help you in job
                    applications, freelancing, and internships.</p>
            </div>
        </div>

        <div class="accordion-item">
            <div class="accordion-header">
                <h5>Do you provide internship or job assistance?</h5>
            </div>
            <div class="accordion-content">
                <p>Yes, we provide internship opportunities, resume building support, interview preparation, and job
                    assistance in Digital Marketing roles.</p>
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
