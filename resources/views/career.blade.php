@extends('layouts.app')

@section('title', 'Careers at Netcoder Technology | Job Opportunities in
        Dharamshala')
@section('meta_description', 'Discover Netcoder Technology, a premier IT training institute in Dharamshala. Learn about our mission to empower students with essential tech skills, expert instruction, and real-world experience for a successful career in IT.')
@section('canonical')
    <link rel="canonical" href="https://www.netcoder.in/career/">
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

    <!-- Banner Section start -->
    <section class="page-hero">
        <ul class="circles">
            <li></li>
            <li></li>
            <li></li>
            <li></li>
            <li></li>
            <li></li>
            <li></li>
            <li></li>
            <li></li>
            <li></li>
        </ul>
        <!--  -->
        <div class="page-title">
            <div>CAREER</div>
            <p>HOME / <b>CAREER</b></p>
        </div>
    </section>
    <!-- banner section end -->
    <!-- creative future -->
    <div class="container about">
        <div class="creative-future">
            <h2>We Make <span>Students Creative Future</span></h2>
            <p>Encourage students to work on real-world projects from the
                beginning. This could include designing logos,
                websites, branding materials, etc. Practical experience is
                invaluable in learning design.</p>
            <div>
                <div>
                    <h6>
                        <svg viewBox="0 0 24 25" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path
                                d="M12 2.01672C6.486 2.01672 2 6.50272 2 12.0167C2 17.5307 6.486 22.0167 12 22.0167C17.514 22.0167 22 17.5307 22 12.0167C22 6.50272 17.514 2.01672 12 2.01672ZM10.001 16.4297L6.99545 13.4307C6.6047 13.0407 6.60391 12.4079 6.99369 12.017C7.38371 11.6259 8.01701 11.6252 8.40793 12.0154L9.999 13.6037L14.586 9.01672C14.9765 8.62626 15.6095 8.62626 16 9.01672C16.3905 9.40719 16.3905 10.0403 16 10.4307L10.001 16.4297Z"
                                fill="#ff5532" ; />
                            <defs>
                                <lineargradient id="paint0_linear_303_27" x1="12" y1="2.01672" x2="12" y2="22.0167"
                                    gradientUnits="userSpaceOnUse">
                                    <stop stop-color="#FB8454" />
                                    <stop offset="1" stop-color="#FF4E4E" />
                                </lineargradient>
                            </defs>
                        </svg>
                        Project-Based Learning
                    </h6>
                    <h6>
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
                        Soft Skills Development
                    </h6>
                </div>
                <!--  -->
                <div>
                    <h6>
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
                        Community Engagement
                    </h6>
                    <h6>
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
                        Internships
                    </h6>
                </div>
                <!--  -->
            </div>
        </div>
        <!--  -->
        <div>
            <img src="{{ asset('images/future.png') }}" alt>
        </div>
    </div>
    <!-- creative future end -->
    <!-- our placement -->

    <!-- <div class="join container">
    <div class="headings container">
        <h2><span>Our Placed Students</span></h2>
        <small>Lorem ipsum dolor sit amet consectetur, adipisicing elit. Ad, dicta? Animi error eius eligendi sit id quod veniam, aliquid molestiae.</small>
    </div>
    
</div> -->
    <!--placed student start  -->
    <!-- Swiper -->
    <div class="container">
        <section class="placed-main">
            <h2 class="heading">Our <span>Alumni</span></h2>
            <p>Empowering our alumni to shape the future, one success story at a time.</p>

            <div class="swiper mySwiper">
                <div class="swiper-wrapper">
                    <!-- All Alumni Cards -->
                    <div class="swiper-slide">
                        <img src="{{ asset('images/aditiya.jpg') }}" alt="aditiya" />
                        <h2>Aditiya Thakur</h2>
                        <h3>Full-Stack Developer</h3>
                        <p>Signore Technologies Pvt. Ltd.</p>
                    </div>
                    <div class="swiper-slide">
                        <img src="{{ asset('images/akshay.png') }}" alt="Akshay" />
                        <h2>Akshay Bhardwaj</h2>
                        <h3>Graphic Designer</h3>
                        <p>Swiftedge Solutions Pvt.Ltd.</p>
                    </div>
                    <div class="swiper-slide">
                        <img src="{{ asset('images/sunil.png') }}" alt="sunil" />
                        <h2>Sunil</h2>
                        <h3>Graphic Designer</h3>
                        <p>Social Gtm</p>
                    </div>
                    <div class="swiper-slide">
                        <img src="{{ asset('images/sapna.jpg') }}" alt="Sapna" />
                        <h2>Sapna</h2>
                        <h3>Front-End Developer</h3>
                        <p>Unmetered Technologies LLP</p>
                    </div>
                    <div class="swiper-slide">
                        <img src="{{ asset('images/Manju.jpeg') }}" alt="manju" />
                        <h2>Manju</h2>
                        <h3>Graphic Designer</h3>
                        <p>Cube Infotech</p>
                    </div>
                    <div class="swiper-slide">
                        <img src="{{ asset('images/Saurabh.jpeg') }}" alt="Saurabh" />
                        <h2>Saurabh Guleria</h2>
                        <h3>UI/UX Designer</h3>
                        <p>App Mechanic</p>
                    </div>
                    <div class="swiper-slide">
                        <img src="{{ asset('images/Shivdeep.png') }}" alt="Shivdeep" />
                        <h2>Shivdeep Singh</h2>
                        <h3>Sr.Port Engineer</h3>
                        <p>Smith Enterprises At JNPT</p>
                    </div>
                    <div class="swiper-slide">
                        <img src="{{ asset('images/Akhil.jpeg') }}" alt="Akhil" />
                        <h2>Akhil Katoch</h2>
                        <h3>Full-Stack Developer</h3>
                        <p>RichestSoft</p>
                    </div>
                    <div class="swiper-slide">
                        <img src="{{ asset('images/abhishek.png') }}" alt="abhishek" />
                        <h2>Abhishek Bhardwaj</h2>
                        <h3>Sr. Graphic Designer</h3>
                        <p>Social Simba</p>
                    </div>
                    <div class="swiper-slide">
                        <img src="{{ asset('images/harshit.jpeg') }}" alt="Harshit" />
                        <h2>Harshit Awasthi</h2>
                        <h3>UI/UX Designer</h3>
                        <p>Development Logics</p>
                    </div>
                    <div class="swiper-slide">
                        <img src="{{ asset('images/manhor.jpeg') }}" alt="Manohar" />
                        <h2>Manohar Lal</h2>
                        <h3>Full-Stack Developer</h3>
                        <p>Cubix Technologies</p>
                    </div>
                    <div class="swiper-slide">
                        <img src="{{ asset('images/rohit.png') }}" alt="Rohit Jaswal" />
                        <h2>Rohit Jaswal</h2>
                        <h3>UI/UX Designer</h3>
                        <p>The Vagabond</p>
                    </div>
                </div>

                <!-- Navigation buttons -->
                <div class="swiper-button-prev"></div>
                <div class="swiper-button-next"></div>
            </div>
        </section>
    </div>

    <!-- placed student end -->

    <!-- Optimhire start-->

    <div class="optimhire container">
        <h2><span>Start your career With NetCoder Technology</span></h2>
        <p>If you are motivated and drifven to succeed, we invite you to
            apply today!</p>
        <iframe
            src="https://optimhire.com/d/Search-job-iframe?ref_code=netcoder-technology&skill=&positions=&dark_color=fb8454&light_color=62abb3"
            width="100%" height="800"></iframe>
    </div>

    <!-- Optimhire end -->

    <!-- footer -->
@endsection
