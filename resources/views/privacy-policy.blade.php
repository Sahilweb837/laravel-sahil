@extends('layouts.app')

@section('title', 'Privacy Policy | Netcoder Technology - Your Data Protection Matters')
@section('meta_description', 'Read the Privacy Policy of Netcoder Technology to understand how we protect your personal information and data. Learn about our data collection practices, user rights, and commitment to information security.')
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


    <!-- hero section -->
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
            <div>Privacy Policy</div>
            <p>HOME / <b>Privacy Policy</b></p>
        </div>
        
    </section>
   
    <div class="container policy">
        <div class="main">
            <p>At Netcoder Technology, we are committed to protecting the privacy and security of our users' personal
                information. This Privacy Policy outlines how we collect, use, disclose, and protect the information
                provided through our website, including students' details.</p>
            <!--  -->
            <ul>
                <li>
                    <h4>1. Information Collection:</h4>
                </li>
                <li><b>1.1. Personal Information:</b> We may collect personal information from users when they register
                    on our website, subscribe to our newsletter, fill out a form, or interact with our services. This
                    information may include but is not limited to names, email addresses, contact numbers, and
                    demographic information.</li>
                <li>
                    <b>1.2. Usage Information:</b> We automatically collect certain information about users'
                    interactions
                    with our website, such as IP addresses, browser types, operating systems, and referring URLs.
                    This information helps us analyze trends, administer the site, and track users' movements.
                </li>
            </ul>

            <!--  -->
            <ul>
                <li>
                    <h4>2. Use of Information:</h4>
                </li>
                <li><b>2.1.</b> We use the information collected to provide and improve our services, personalize user
                    experience, administer accounts, process transactions, and communicate with users about their
                    accounts and our services.</li>
                <li>
                    <b>2.2.</b> We may also use the information to send periodic emails regarding news, updates,
                    promotions, or other relevant information. Users may choose to opt out of receiving these
                    communications at any time.
                </li>
            </ul>
            <!--  -->
            <ul>
                <li>
                    <h4>3. Information Sharing:</h4>
                </li>
                <li><b>3.1.</b> We do not sell, trade, or rent users' personal information to third parties without
                    their consent. However, we may share aggregated demographic information not linked to any personal
                    identification information regarding visitors and users with our business partners, trusted
                    affiliates, and advertisers for the purposes mentioned above.</li>
                <li>
                    <b>3.2.</b> We may disclose personal information when required by law or in response to lawful
                    requests by public authorities, such as to comply with a subpoena or similar legal process..
                </li>
            </ul>
            <!--  -->
            <ul>
                <li>
                    <h4>4. Data Security:</h4>
                </li>
                <li><b>4.1.</b> We implement appropriate data collection, storage, processing practices, and security
                    measures to protect against unauthorized access, alteration, disclosure, or destruction of users'
                    personal information and data stored on our site.</li>
                <li>
                    <b>4.2.</b> Despite our efforts to protect users' personal information, please note that no method
                    of transmission over the internet or electronic storage is 100% secure. Therefore, while we strive
                    to use commercially acceptable means to protect users' personal information, we cannot guarantee its
                    absolute security.
                </li>
            </ul>
            <!--  -->
            <ul>
                <li>
                    <h4>5. Children's Privacy:</h4>
                </li>
                <li><b>5.1.</b> Our website and services are not directed to individuals under 13. We do not knowingly
                    collect personal information from children under 13. If you are a parent or guardian and believe
                    your child has provided us with personal information, please contact us, and we will remove that
                    information from our systems..</li>
            </ul>
            <!--  -->
            <ul>
                <li>
                    <h4>6. Changes to this Privacy Policy:</h4>
                </li>
                <li><b>6.1.</b> Netcoder Technology can update this privacy policy at any time. When we do, we will
                    revise the updated date at the bottom of this page. We encourage users to frequently check this page
                    for any changes to stay informed about how we are helping to protect the personal information we
                    collect. You acknowledge and agree that it is your responsibility to review this privacy policy
                    periodically and become aware of modifications.</li>
            </ul>
            <!--  -->
            <ul>
                <li>
                    <h4>7. Acceptance of Terms: </h4>
                </li>
                <li><b>7.1.</b> By using this website, you signify your acceptance of this policy. If you do not agree to this policy, please do not use our website. Your continued use of the website following the posting of changes to this policy will be deemed your acceptance of those changes.</li>
            </ul>
        </div>
    </div>
    <!-- footer -->
@endsection
