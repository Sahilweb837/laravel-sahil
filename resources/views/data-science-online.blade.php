@extends('layouts.app')

@section('title', 'Online Data Science, Machine Learning & AI Course  in India')
@section('meta_description', 'Join Netcoder Technology’s Online Data Science, Machine Learning & AI Course and learn Python, AI, machine learning, Power BI, SQL, and analytics through live practical training and real-world projects.')
@section('canonical')
    <link rel="canonical" href="https://www.netcoder.in/data-science-online.php/">
@endsection
@section('schema')
<script type="application/ld+json">
@verbatim
{
  "@context": "https://schema.org",
  "@type": "Course",
  "name": "Online Data Science, Machine Learning & AI Training Program",
  "description": "Professional online training covering Python, machine learning, artificial intelligence, Power BI, SQL, predictive analytics, and data visualization with practical learning.",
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
     "name": "Online Data Science & AI Course",
     "item": "https://www.netcoder.in/data-science-online.php/"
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
                            <img src="{{ asset('images/DataScience-BusinessAnalytics.png') }}" class="main-hero-img" alt="">
                        </div>

                        <!-- FLOATING TAGS -->
                        <div class="floating-tag tag1">Python</div>
                        <div class="floating-tag tag2">ML</div>
                        <div class="floating-tag tag3">AI</div>
                        <div class="floating-tag tag4">Data</div>
                        <div class="floating-tag tag5">Pandas</div>

                    </div>
                </div>

                <!-- TEXT -->
                <div class="col">
                    <div class="hero-content-box">
                        <h5>Online Data Science, Machine Learning & AI Training Program</h5>
                        <h2>Become a Data Scientist & AI Expert</h2>
                        <p>Build future-ready analytical and AI-powered skills with Netcoder Technology’s Online Data Science, Machine Learning & AI program. Learn Python, machine learning, artificial intelligence, Power BI, SQL, and predictive analytics through live online classes, practical projects, and hands-on industry-focused training from anywhere in India.</p>

                        <ul>
                            <li>
                                <img src="{{ asset('images/Group 643.svg') }}">
                                20-Week Structured Program
                            </li>
                            <li>
                                <img src="{{ asset('images/Group 643.svg') }}">
                                1-on-1 Mentorship & Doubt Support
                            </li>
                            <li>
                                <img src="{{ asset('images/Group 643.svg') }}">
                                20+ Real Industry Projects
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
            <h2><span>How Our Data Science & AI Program Works?</span></h2>
<p>You can join this Data Science & AI course if you're ready to build a future-proof career in technology.
                Whether you're a student or fresher, this program helps you enter high-paying roles by combining data,
                analytics, and intelligent systems.</p>
            <p>Professionals, entrepreneurs, and business owners can leverage data and AI to make smarter decisions,
                automate processes, and scale their business with data-driven strategies.</p>
        </div>
    </div> -->
    <section class="internship-section container">
        <div class="wrapper">

            <!-- Heading -->
            <div class="section-heading">
                <h2>
                    Data Science & AI Course:
                    <span>Highlights</span>
                </h2>
                <p>
                    Explore what makes this program industry-ready and future-focused.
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
                        <h3>cohort-based learning</h3>


                    </div>

                    <p class="card-desc">Learn with a group of like-minded learners in a structured environment where
                        collaboration and peer learning accelerate your growth.</p>
                    <ul class="custom-list">
                        <li>Work on real datasets with your cohort</li>
                        <li>Learn through discussions and teamwork</li>
                    </ul>
                </div>

                <!-- Card 2 -->
                <div class="intern-card">
                    <div class="card-top">
                        <div class="icon-box">
                            <i class="fa-solid fa-laptop-code"></i>
                        </div>
                        <h3>Hands-On Projects</h3>
                    </div>
                    <p class="card-desc">Gain practical experience by working on real-world data science and AI projects
                        that build your portfolio.</p>
                    <ul class="custom-list">
                        <li>Build machine learning models</li>
                        <li>Create AI-based applications</li>
                    </ul>
                </div>

                <!-- Card 3 -->
                <div class="intern-card">
                    <div class="card-top">
                        <div class="icon-box">
                            <i class="fa-solid fa-users"></i>
                        </div>
                        <h3>Career Support</h3>
                    </div>
                    <p class="card-desc">Get complete support to start your career in Data Science and AI with
                        confidence.</p>
                    <ul class="custom-list">
                        <li>Resume building & mock interviews</li>
                        <li>Placement support & job referrals</li>
                    </ul>
                </div>

            </div>

        </div>
    </section>

    <div class="container break left">
        <img src="{{ asset('images/which-course.png') }}" alt="Need guidance">
        <div>
            <h2>Need Guidance To Start In Data Science & AI?</h2>
            <p>Build practical skills in Data Science, Machine Learning, and Artificial Intelligence with Netcoder Technology’s Online Data Science Mentorship Program. Learn Python, data analytics, machine learning, AI concepts, dashboards, and real-world data projects through live mentorship, practical assignments, and industry-focused learning designed for aspiring data professionals.</p>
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
                <h3>Python <span>Foundation</span></h3>
                <p>Start your journey with Python programming, covering basics like variables, loops, functions, and
                    data structures. Build a strong coding foundation required for data science and AI.</p>
            </div>
        </div>

        <div class="timeline-item">
            <div class="circle">2</div>
            <div class="timeline-card">
                <h3>Data Analysis <span>& Visualization</span></h3>
                <p>Learn how to clean, process, and analyze data using Pandas and NumPy. Create insightful
                    visualizations using tools like Matplotlib and Seaborn.</p>
            </div>
        </div>

        <div class="timeline-item">
            <div class="circle">3</div>
            <div class="timeline-card">
                <h3>Statistics & <span>Math for AI</span></h3>
                <p>Understand key concepts like probability, distributions, and linear algebra that power machine
                    learning algorithms and data-driven decision making.</p>
            </div>
        </div>

        <div class="timeline-item">
            <div class="circle">4</div>
            <div class="timeline-card">
                <h3>Machine Learning <span>Models</span></h3>
                <p>Build and train models like regression, classification, and clustering using Scikit-learn. Learn
                    model evaluation and optimization techniques.</p>
            </div>
        </div>

        <div class="timeline-item">
            <div class="circle">5</div>
            <div class="timeline-card">
                <h3>Deep Learning & <span>AI Applications</span></h3>
                <p>Explore neural networks, NLP, and computer vision using TensorFlow and PyTorch. Build real-world AI
                    applications and intelligent systems.</p>
            </div>
        </div>

        <div class="timeline-item">
            <div class="circle">6</div>
            <div class="timeline-card">
                <h3>Projects & <span>Career Launch</span></h3>
                <p>Work on industry-level projects, build your portfolio, prepare for interviews, and get ready for
                    high-paying roles in Data Science & AI.</p>
            </div>
        </div>

    </section>

    <div class="container">

        <!-- Header -->
        <div class="container courseCurriculum">

            <div>
                <h2 class="dm-heading">
                    Data Science & AI <span>Course Curriculum</span>
                </h2>

                <p class="dm-desc">
                    A complete overview of our Data Science & Artificial Intelligence program, covering Python, machine
                    learning,
                    deep learning, data analysis, AI models, real-world datasets, and industry-focused projects.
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
                <span>Python, Statistics & Data Fundamentals</span>
                <span class="text-muted">• 6 Live Sessions</span>
                <span class="text-muted">• 2 Projects</span>
                <span class="text-muted">• 2 Case Studies</span>
            </div>
            <p class="summary-text">
                This milestone builds a strong foundation in Data Science and AI by introducing Python programming,
                statistics, and data handling concepts. Learners will understand how data is collected, processed,
                and analyzed to extract meaningful insights.
            </p>
            <button class="toggle-btn" type="button" aria-expanded="false">
                <i class="fa-solid fa-arrow-right"></i>
            </button>
            </button>
        </div>

        <div class="collapse" id="weekContent1">
            <div class="milestonecards row">

                <!-- WEEK 1 -->
                <div class="card-1">
                    <div class="week-card">
                        <div class="week-label">Week <span>1</span></div>
                        <h3 class="card-title">Python Programming & <span class="highlight-orange">Data Handling</span>
                        </h3>
                        <ul class="course-list">
                            <li>Introduction to Python & environment setup</li>
                            <li>Variables, data types, loops & functions</li>
                            <li>Working with files & datasets</li>
                            <li>NumPy & Pandas basics</li>
                            <li>Data cleaning & preprocessing</li>
                        </ul>
                    </div>
                </div>




                <!-- WEEK 2 -->
                <div class="card-1">
                    <div class="week-card">
                        <div class="week-label">Week <span>2</span></div>
                        <h3 class="card-title">Statistics & <span class="highlight-orange">Data Analysis</span></h3>
                        <ul class="course-list">
                            <li>Descriptive statistics (mean, median, mode)</li>
                            <li>Probability fundamentals</li>
                            <li>Data distribution & visualization</li>
                            <li>Correlation & regression basics</li>
                            <li>Exploratory Data Analysis (EDA)</li>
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
                <span>Data Analysis, Visualization & SQL</span>
                <span class="text-muted">• 10 Live Sessions</span>
                <span class="text-muted">• 2 Projects</span>
            </div>
            <p class="summary-text">
                This milestone focuses on analyzing real-world datasets using SQL, Python, and visualization tools.
                Learners will transform raw data into meaningful insights and dashboards.
            </p>
            <button class="toggle-btn" type="button">
                <i class="fa-solid fa-arrow-right"></i>
            </button>
        </div>

        <div class="collapse" id="weekContent2">
            <div class="milestonecards row">
                <!-- WEEK 1 -->
                <div class="card-1">
                    <div class="week-card">
                        <div class="week-label">Week <span>1</span></div>
                        <h3 class="card-title">SQL & <span class="highlight-orange">Database Management</span></h3>
                        <ul class="course-list">
                            <li>Introduction to databases & SQL</li>
                            <li>CRUD operations (SELECT, INSERT, UPDATE)</li>
                            <li>Joins, subqueries & aggregations</li>
                            <li>Data extraction for analysis</li>
                            <li>Working with large datasets</li>
                        </ul>
                    </div>
                </div>
                <!-- WEEK 2 -->

                <div class="card-1">
                    <div class="week-card">
                        <div class="week-label">Week <span>2</span></div>
                        <h3 class="card-title">Data Visualization & <span class="highlight-orange">Dashboarding</span>
                        </h3>
                        <ul class="course-list">
                            <li>Data visualization principles</li>
                            <li>Matplotlib & Seaborn</li>
                            <li>Power BI / Tableau basics</li>
                            <li>Interactive dashboards</li>
                            <li>Storytelling with data</li>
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
                <span>Machine Learning Fundamentals</span>
                <span class="text-muted">• 12 Live Sessions</span>
            </div>
            <p class="summary-text">
                This milestone introduces machine learning concepts including supervised and unsupervised learning.
                Learners will build models and understand how predictions and automation work.
            </p>
            <button class="toggle-btn" type="button">
                <i class="fa-solid fa-arrow-right"></i>
            </button>
        </div>

        <div class="collapse" id="weekContent3">
            <div class="milestonecards row">

                <!-- WEEK 1 -->
                <div class="card-1">
                    <div class="week-card">
                        <div class="week-label">Week <span>1</span></div>
                        <h3 class="card-title">Supervised Learning & <span class="highlight-orange">Regression</span>
                        </h3>
                        <ul class="course-list">
                            <li>Introduction to machine learning</li>
                            <li>Linear & logistic regression</li>
                            <li>Model training & evaluation</li>
                            <li>Overfitting & underfitting</li>
                            <li>Performance metrics</li>
                        </ul>
                    </div>
                </div>

                <!-- WEEK 2 -->
                <div class="card-1">
                    <div class="week-card">
                        <div class="week-label">Week <span>2</span></div>
                        <h3 class="card-title">Unsupervised Learning & <span class="highlight-orange">Clustering</span>
                        </h3>
                        <ul class="course-list">
                            <li>K-Means clustering</li>
                            <li>Dimensionality reduction</li>
                            <li>Feature engineering</li>
                            <li>Model optimization</li>
                            <li>Real-world ML applications</li>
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
                <span>Artificial Intelligence & Deep Learning</span>
                <span class="text-muted">• 12 Live Sessions</span>
            </div>
            <p class="summary-text">
                This milestone focuses on AI concepts including neural networks, deep learning, and real-world AI
                applications such as NLP and computer vision.
            </p>
            <button class="toggle-btn" type="button">
                <i class="fa-solid fa-arrow-right"></i>
            </button>
        </div>

        <div class="collapse" id="weekContent4">
            <div class="milestonecards row">

                <!-- WEEK 1 -->
                <div class="card-1">
                    <div class="week-card">
                        <div class="week-label">Week <span>1</span></div>
                        <h3 class="card-title">Deep Learning & <span class="highlight-orange">Neural Networks</span>
                        </h3>
                        <ul class="course-list">
                            <li>Introduction to neural networks</li>
                            <li>Activation functions & layers</li>
                            <li>TensorFlow / PyTorch basics</li>
                            <li>Model training & tuning</li>
                            <li>AI project implementation</li>
                        </ul>
                    </div>
                </div>

                <!-- WEEK 2 -->

                <div class="card-1">
                    <div class="week-card">
                        <div class="week-label">Week <span>2</span></div>
                        <h3 class="card-title">NLP & <span class="highlight-orange">Computer Vision</span></h3>
                        <ul class="course-list">
                            <li>Natural Language Processing basics</li>
                            <li>Text classification & sentiment analysis</li>
                            <li>Image processing fundamentals</li>
                            <li>Object detection basics</li>
                            <li>AI use cases & deployment</li>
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
                <span>Deployment, Projects & Career Readiness</span>
                <span class="text-muted">• 6 Live Sessions</span>
            </div>
            <p class="summary-text">
                This milestone focuses on deploying AI models, building portfolios, and preparing for careers in
                Data Science and AI roles.
            </p>
            <button class="toggle-btn" type="button">
                <i class="fa-solid fa-arrow-right"></i>
            </button>
        </div>


        <div class="collapse" id="weekContent5">
            <div class="milestonecards row">

                <div class="card-1">
                    <div class="week-card">
                        <div class="week-label">Week <span>1</span></div>
                        <h3 class="card-title">Model Deployment & <span class="highlight-orange">MLOps</span></h3>
                        <ul class="course-list">
                            <li>Model deployment basics</li>
                            <li>Flask / API integration</li>
                            <li>Cloud deployment (AWS basics)</li>
                            <li>Model monitoring & scaling</li>
                            <li>Real-world deployment case study</li>
                        </ul>
                    </div>
                </div>

                <!-- WEEK 2 -->
                <div class="card-1">
                    <div class="week-card">
                        <div class="week-label">Week <span>2</span></div>
                        <h3 class="card-title">Career Readiness & <span class="highlight-orange">Portfolio</span></h3>
                        <ul class="course-list">
                            <li>Resume building for Data Science roles</li>
                            <li>Portfolio projects & GitHub optimization</li>
                            <li>Mock interviews & coding rounds</li>
                            <li>LinkedIn optimization</li>
                            <li>Job assistance & networking</li>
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

                    <p class="track-desc">Upskill in Data Science, Machine Learning & AI for Career & Freelancing Growth



                    <p class="old-price">₹5,999 Per Month</p>

                    <h3 class="new-price">
                        ₹3,999 Per Month
                        <span class="tax">Inclusive of all taxes</span>
                    </h3>

                    <ul class="track-list">
                        <li>20 Weeks Data Science & AI Mentorship Program</li>
                        <li>25+ Industry Projects & Certification</li>
                        <li>Hands-on Python, SQL & Machine Learning</li>
                    </ul>

                    <div class="btn-wrap">
                        <!-- <button class="color-btn">Read More</button> -->
                    </div>
                </div>

                <!-- Career Track -->
                <div class="track-card">
                    <h4 class="track-title">Career Track</h4>

                    <p class="track-desc">Become Job-Ready Data Scientist with AI Skills & Placement Support</p>



                     <p class="old-price">₹6990 Per Month</p>

                    <h3 class="new-price">
                        ₹4,999 Per Month
                        <span class="tax">Inclusive of all taxes</span>
                    </h3>

                    <ul class="track-list">
                        <li>20 Weeks Advanced Data Science & AI Program</li>
                        <li>30+ Real-World Projects & Capstone</li>
                        <li>100 % Placement Assistance</li>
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
            <small>Find quick answers to common questions about our Data Science & AI training program, curriculum, and
                career opportunities.</small>
        </div>

        <div class="accordion-item">
            <div class="accordion-header active">
                <h5>Who can join Data Science & AI course?</h5>
            </div>
            <div class="accordion-content show">
                <p>This course is ideal for beginners, graduates, and working professionals who want to build a career
                    in Data Science, Artificial Intelligence, and Machine Learning.</p>
            </div>
        </div>

        <div class="accordion-item">
            <div class="accordion-header">
                <h5>Do I need a strong math or coding background?</h5>
            </div>
            <div class="accordion-content">
                <p>No, you don’t need advanced math or coding knowledge. We start from basics and gradually cover
                    Python, statistics, and machine learning concepts in a simple way.</p>
            </div>
        </div>

        <div class="accordion-item">
            <div class="accordion-header">
                <h5>What technologies will I learn?</h5>
            </div>
            <div class="accordion-content">
                <p>You will learn Python, NumPy, Pandas, Matplotlib, Machine Learning, Deep Learning, AI models, and
                    tools like Jupyter Notebook and Scikit-learn.</p>
            </div>
        </div>

        <div class="accordion-item">
            <div class="accordion-header">
                <h5>Will I work on real-world data projects?</h5>
            </div>
            <div class="accordion-content">
                <p>Yes, you will work on real datasets like sales prediction, fraud detection, recommendation systems,
                    and AI-based classification projects.</p>
            </div>
        </div>

        <div class="accordion-item">
            <div class="accordion-header">
                <h5>Will I get a certificate after completion?</h5>
            </div>
            <div class="accordion-content">
                <p>Yes, you will receive a recognized certificate after completing the course, which helps in job
                    applications and internships.</p>
            </div>
        </div>

        <div class="accordion-item">
            <div class="accordion-header">
                <h5>Is there internship or placement support?</h5>
            </div>
            <div class="accordion-content">
                <p>Yes, we provide internship opportunities, project-based learning, resume building, and placement
                    assistance for eligible students.</p>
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
