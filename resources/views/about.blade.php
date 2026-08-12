@extends('layouts.app')

@section('title', 'About Netcoder Technology | IT Training Institute in Dharamshala')
@section('meta_description', 'Learn about Netcoder Technology, a career-focused EdTech and IT training institute in Dharamshala offering professional programs, online mentorship, and digital services across India.')
@section('canonical')
    <link rel="canonical" href="https://www.netcoder.in/about/">
@endsection
@section('schema')
<script type="application/ld+json">
@verbatim
{
  "@context": "https://schema.org",
  "@type": "Organization",
  "name": "Netcoder Technology",
  "url": "https://www.netcoder.in/",
  "logo": "https://www.netcoder.in/images/logo.png",
  "description": "Netcoder Technology is a career-focused EdTech and IT training company in Dharamshala offering professional learning programs and digital services.",
  "founder": {
    "@type": "Person",
    "name": "Nitin Kapoor"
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
     "name": "About",
     "item": "https://www.netcoder.in/about/"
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
     "name": "When Was Netcoder Founded?",
     "acceptedAnswer": {
       "@type": "Answer",
       "text": "Netcoder Technology was established in 2016 with the vision of creating practical, industry-focused learning opportunities for students and professionals."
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
      "name": "Who started Netcoder Technology?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Netcoder Technology was founded by Nitin Kapoor with the aim of creating a platform where students can learn practical IT skills and prepare for future careers in the digital industry."
      }
    },
    {
      "@type": "Question",
      "name": "What values does Netcoder focus on?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "We believe in innovation, creativity, and hands-on learning. Our focus is on providing students with skills that are practical, relevant, and aligned with industry requirements."
      }
    },
    {
      "@type": "Question",
      "name": "How does Netcoder support its students beyond training?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Apart from classroom learning, we guide students through career counseling, workshops, and professional grooming sessions to build confidence and prepare them for interviews."
      }
    },
    {
      "@type": "Question",
      "name": "What kind of learning environment does Netcoder provide?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "We offer a supportive and interactive environment where students can learn at their own pace, engage in discussions, and work on live projects that simulate real-world challenges."
      }
    },
    {
      "@type": "Question",
      "name": "What is Netcoder’s long-term vision?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Our vision is to become a leading hub for IT education in Himachal Pradesh by producing skilled professionals who can contribute to technology-driven growth in India and abroad."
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
    <!-- MOBILE -->
    <div class="side-menu" id="mobileMenu">

        <div class="close-icon" id="closeMenu">✕</div>

        <div class="side-links">

            <a href="{{ url('/') }}">Home</a>
            <a href="{{ url('/about') }}">About</a>


            <div class="side-item phoneview">
                <div class="side-title">On-Campus Courses <span>▼</span></div>
                <div class="side-dropdown">
                    <a href="{{ url('/fullstack-web-development') }}">Full Stack & web</a>
                    <a href="{{ url('/autocad') }}">Auto Cad</a>
                    <a href="{{ url('/software-engineering') }}">Software Engineering</a>
                    <a href="{{ url('/graphic-and-web-designing') }}">Graphics & 3D Animation</a>
                    <a href="{{ url('/software-engineering') }}">Software Engineering with Python</a>
                    <a href="{{ url('/digital-marketing') }}">Digital Marketing</a>
                    <a href="{{ url('/ethical-hacking') }}">Ethical Hacking</a>
                    <a href="{{ url('/seo-course') }}">SEO Course</a>
                    <a href="{{ url('/ui-ux') }}">UI/UX Design</a>
                </div>
            </div>

            <div class="side-item phoneview">
                <div class="side-title">Online Courses <span>▼</span></div>
                <div class="side-dropdown">
                    <a href="{{ url('/web-app-online') }}">Full Stack & Mobile Apps</a>
                    <a href="{{ url('/digital-marketing-online') }}">Digital Marketing</a>
                    <a href="{{ url('/data-science-online') }}">Data Science & AI</a>
                    <a href="{{ url('/data-analytics-online') }}">Data Analytics</a>
                    <a href="{{ url('/ethical-hacking-online') }}">Ethical Hacking</a>
                </div>
            </div>
            <a href="{{ url('/gallery') }}">Gallery</a>
            <a href="{{ url('/blog') }}">Blogs</a>
            <a href="{{ url('/career') }}">Carrer</a>

            <a href="{{ url('/contact') }}">Contact</a>

        </div>
    </div>


  <!-- MOBILE -->
  <div class="side-menu" id="mobileMenu">

    <div class="close-icon" id="closeMenu">✕</div>

    <div class="side-links">

      <a href="{{ url('/') }}">Home</a>

      <div class="side-item">
        <div class="side-title">On-Campus Courses <span>▼</span></div>
        <div class="side-dropdown">
          <a href="{{ url('/fullstack-web-development') }}">Full Stack & web</a>
          <a href="{{ url('/autocad') }}">Auto Cad</a>
          <a href="{{ url('/software-engineering') }}">Software Engineering</a>
          <a href="{{ url('/graphic-and-web-designing') }}">Graphics & 3D Animation</a>
          <a href="{{ url('/software-engineering') }}">Software Engineering with Python</a>
          <a href="{{ url('/digital-marketing') }}">Digital Marketing</a>
          <a href="{{ url('/ethical-hacking') }}">Ethical Hacking</a>
          <a href="{{ url('/seo-course') }}">SEO Course</a>
          <a href="{{ url('/ui-ux') }}">UI/UX Design</a>
        </div>
      </div>

      <div class="side-item">
        <div class="side-title">Online Courses <span>▼</span></div>
        <div class="side-dropdown">
          <a href="{{ url('/web-app-online') }}">Full Stack & Mobile Apps</a>
          <a href="{{ url('/digital-marketing-online') }}">Digital Marketing</a>
          <a href="{{ url('/data-science-online') }}">Data Science & AI</a>
          <a href="{{ url('/data-analytics-online') }}">Data Analytics</a>
          <a href="{{ url('/ethical-hacking-online') }}">Ethical Hacking</a>
        </div>
      </div>

      <a href="{{ url('/services') }}">Services</a>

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
      <div>ABOUT</div>
      <p>HOME / <b>ABOUT</b></p>
    </div>
  </section>
  <!--  -->
  <div class="container about">
    <div>
      <h1><span>Netcoder Technology</span> Empowering Future Digital Careers with Industry-Focused Learning</h1>
      <p>Netcoder Technology is a career-focused EdTech company and training institute in Dharamshala, Himachal Pradesh, founded in 2016 by Nitin Kapoor. We provide <strong>industry-oriented training programs</strong> designed to help students and professionals build practical, future-ready digital skills for today’s technology-driven world. Our training areas include <strong>Data Science & AI, Full Stack Web Development, Cyber Security, Digital Marketing, Graphic Design, UI/UX Design, Auto CAD, Animation, and Content Creation.</strong><br><br>

        Along with classroom learning, Netcoder Technology also offers <strong>online IT training programs across India</strong> through flexible mentorship-based learning. Our online programs cover <strong>Full Stack Web Development, Data Analytics, Data Science, Digital Marketing,</strong> and Ethical Hacking with practical assignments, live sessions, and project-based training designed for career growth and professional development.<br><br>

        Beyond training, we also provide professional IT and digital services for businesses and startups, including website development, UI/UX design, branding, social media management, content creation, and digital marketing solutions. With a strong focus on practical learning, innovation, internships, and placement support, Netcoder Technology continues to empower learners and businesses in the evolving digital industry.
      </p>
    </div>
    <!--  -->
    <div>
      <img src="{{ asset('images/about.png') }}" alt>
    </div>
  </div>
  <!--  -->
  <div class="container about about-2">
    <div>
      <img src="{{ asset('images/mission.png') }}" alt>
    </div>
    <!--  -->
    <div>
      <h2>Our <span>mission</span></h2>
      <p>Our mission is to empower students, professionals, and aspiring creators with practical digital skills, industry-focused learning, and real-world experience that prepares them for the future of technology and innovation. Through <strong>professional IT training, online mentorship, and creative digital solutions, </strong>Netcoder Technology aims to bridge the gap betwee</p>
    </div>
    <!--  -->
  </div>
  <!--  -->
  <div class="container about">
    <div class="creative-future">
      <h2>Building Future <span>Ready Skills Through Practical Learning</span></h2>
      <p>At Netcoder Technology, we focus on hands-on learning that prepares students for real industry challenges. From live projects and collaborative assignments to internships and creative problem-solving, our approach helps learners develop technical expertise, professional confidence, and career-ready digital skills for the modern technology industry.</p>
      <div>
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
            Skill Development & Mentorship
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
           Internship Opportunities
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
  <!-- FAQs -->
  <div class="accordion container">
    <div class="headings">
      <h2>Frequently Asked <span>Questions</span></h2>
      <small>Find quick answers about Netcoder Technology, our learning approach, online programs, digital services, and how we help learners build future-ready careers in the technology industry.</small>
    </div>
    <div class="accordion-item">
      <div class="accordion-header active">
        <h5>When Was Netcoder Founded?</h5>
      </div>
      <div class="accordion-content show">
        <p>Netcoder Technology was established in 2016 with the vision of creating practical, industry-focused learning opportunities for students and professionals in the digital and technology sector. </p>
      </div>
    </div>
    <div class="accordion-item">
      <div class="accordion-header">
        <h5>What Is Netcoder’s Learning Approach?</h5>
      </div>
      <div class="accordion-content">
        <p>Our learning approach focuses on practical training, live projects, mentorship, collaborative learning, and real-world problem-solving to help learners gain hands-on experience and industry confidence.</p>
      </div>
    </div>
    <div class="accordion-item">
      <div class="accordion-header">
        <h5>Does Netcoder Offer Online Programs Across India?</h5>
      </div>
      <div class="accordion-content">
        <p>Yes, we provide online mentorship-based learning programs across India in areas such as Full Stack Development, Data Analytics, Data Science, Digital Marketing, and Ethical Hacking.</p>
      </div>
    </div>
    <div class="accordion-item">
      <div class="accordion-header">
        <h5>What Services Does Netcoder Provide?</h5>
      </div>
      <div class="accordion-content">
        <p>Apart from training, we also offer website development, UI/UX design, branding, graphic design, social media management, content creation, and digital marketing services for businesses and startups.</p>
      </div>
    </div>
    <div class="accordion-item">
      <div class="accordion-header">
        <h5>What Is Netcoder’s Mission?</h5>
      </div>
      <div class="accordion-content">
        <p>Our mission is to bridge the gap between education and industry by providing future-focused digital learning, practical exposure, and career-oriented opportunities for aspiring professionals.</p>
      </div>
    </div>
  </div>
  <!-- footer -->
@endsection
