@extends('layouts.app')

@section('title', 'Industrial Training & Internship in Dharamshala | Netcoder')
@section('meta_description', 'Join Netcoder Technology’s Industrial Training & Internship program in Dharamshala for BCA, MCA, B.Tech, Polytechnic, MBA, and IT students with live projects and practical training.')

@section('canonical')
    <link rel="canonical" href="https://www.netcoder.in/Industrial-Training-&-Internship.php">
@endsection

@section('schema')
<!-- OPEN GRAPH TAGS -->
<meta property="og:title" content="Industrial Training & Internship in Dharamshala" />
<meta property="og:description" content="Professional industrial training and internship program for BCA, MCA, B.Tech, Polytechnic, and IT students with live project experience." />
<meta property="og:image" content="https://www.netcoder.in/images/logo.png" />
<meta property="og:url" content="https://www.netcoder.in/Industrial-Training-&-Internship.php" />
<meta property="og:type" content="website" />

<!-- TWITTER TAGS -->
<meta name="twitter:card" content="summary_large_image" />
<meta name="twitter:title" content="Industrial Training & Internship Program" />
<meta name="twitter:description" content="Practical industrial training with live projects and internship experience for BCA, MCA, B.Tech, and Polytechnic students." />
<meta name="twitter:image" content="https://www.netcoder.in/images/logo.png" />

<!-- COURSE SCHEMA -->
<script type="application/ld+json">
@verbatim
{
  "@context": "https://schema.org",
  "@type": "Course",
  "name": "Professional Industrial Training & Internship Program",
  "description": "Industrial training and internship program for BCA, BBA, MCA, MBA, B.Tech, M.Tech, BE, and Polytechnic students with live projects and practical learning in modern IT technologies.",
  "provider": {
    "@type": "Organization",
    "name": "Netcoder Technology",
    "sameAs": "https://www.netcoder.in/"
  }
}
@endverbatim
</script>

<!-- FAQ SCHEMA -->
<script type="application/ld+json">
@verbatim
{
  "@context": "https://schema.org",
  "@type": "FAQPage",
  "mainEntity": [
    {
      "@type": "Question",
      "name": "Which Students Can Join This Industrial Training Program?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "This program is designed for BCA, BBA, MCA, MBA, B.Tech, M.Tech, BE, and Polytechnic students who need practical industrial training and internship experience during their academic programs."
      }
    },
    {
      "@type": "Question",
      "name": "Do You Provide 4 Weeks, 6 Weeks & 6 Months Internship Programs?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Yes, Netcoder Technology provides flexible industrial training and internship durations including 4 weeks, 6 weeks, and 6 months programs according to university and college requirements."
      }
    },
    {
      "@type": "Question",
      "name": "Will Students Work On Live Industry Projects During Training?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Yes, students gain practical exposure through live projects, real-world assignments, and hands-on technical tasks related to modern IT and digital technologies."
      }
    },
    {
      "@type": "Question",
      "name": "Which Technologies & Domains Are Covered In The Internship?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "The program includes practical training in Full Stack Development, Digital Marketing, Cyber Security, Data Analytics, Graphic & Web Designing, Python technologies, UI/UX Design, and more."
      }
    },
    {
      "@type": "Question",
      "name": "Why Is Industrial Training Important For IT & Technical Students?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Industrial training helps students improve practical skills, project experience, technical confidence, and industry understanding, making them more prepared for jobs, freelancing, and future career opportunities."
      }
    }
  ]
}
@endverbatim
</script>

<!-- BREADCRUMB SCHEMA -->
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
     "name": "Industrial Training & Internship",
     "item": "https://www.netcoder.in/Industrial-Training-&-Internship.php"
   }
 ]
}
@endverbatim
</script>
@endsection

@section('head')
    <!-- Swiper CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
    <style>
        .internship-section { padding: 60px 0; }
        .card-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 24px;
            margin-top: 30px;
        }
        .intern-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 20px;
            padding: 30px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.04);
            transition: all 0.3s ease;
        }
        .intern-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 35px rgba(255, 85, 50, 0.12);
            border-color: #ff5532;
        }
        .card-top { display: flex; align-items: center; gap: 14px; margin-bottom: 16px; }
        .card-top .icon-box {
            width: 48px; height: 48px; background: rgba(255, 85, 50, 0.1); color: #ff5532;
            border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 1.2rem;
        }
        .card-top h3 { font-size: 1.25rem; font-weight: 700; color: #0f172a; margin: 0; }
        .card-desc { font-size: 0.92rem; color: #64748b; margin-bottom: 16px; line-height: 1.6; }
        .custom-list { list-style: none; padding: 0; }
        .custom-list li {
            position: relative; padding-left: 24px; font-size: 0.88rem; color: #334155; margin-bottom: 8px; font-weight: 500;
        }
        .custom-list li::before {
            content: "✓"; position: absolute; left: 0; color: #16a34a; font-weight: 800;
        }
        /* Alumni Swiper Styling */
        .placed-main { padding: 60px 0; text-align: center; }
        .placed-main .heading { font-size: clamp(1.8rem, 3.5vw, 2.4rem); font-weight: 800; color: #0f172a; margin-bottom: 8px; }
        .placed-main .heading span { color: #ff5532; }
        .mySwiper { padding: 30px 10px 60px; position: relative; }
        .mySwiper .swiper-slide {
            background: #ffffff; border: 1px solid #e2e8f0; border-radius: 20px;
            padding: 26px 18px; text-align: center; box-shadow: 0 8px 24px rgba(0,0,0,0.04);
            transition: all 0.3s ease; height: auto;
        }
        .mySwiper .swiper-slide:hover {
            transform: translateY(-5px); border-color: #ff5532; box-shadow: 0 12px 30px rgba(255,85,50,0.15);
        }
        .mySwiper .swiper-slide img {
            width: 100px; height: 100px; border-radius: 50%; object-fit: cover;
            border: 3px solid #ff5532; margin: 0 auto 14px; display: block;
        }
        .mySwiper .swiper-slide h2 { font-size: 1.1rem; font-weight: 700; color: #0f172a; margin-bottom: 4px; }
        .mySwiper .swiper-slide h3 { font-size: 0.88rem; color: #ff5532; font-weight: 600; margin-bottom: 4px; }
        .mySwiper .swiper-slide p { font-size: 0.82rem; color: #64748b; }
        .swiper-button-next, .swiper-button-prev { color: #ff5532; scale: 0.7; }
    </style>
@endsection

@section('content')
    <!-- hero section -->
    <section class="page-hero">
        <ul class="circles">
            <li></li><li></li><li></li><li></li><li></li><li></li><li></li><li></li><li></li><li></li>
        </ul>
        <div class="page-title">
            <div>Training & Internships</div>
            <p>HOME / <b> Training & Internships</b></p>
        </div>
    </section>

    <section class="internship-section container">
        <div class="wrapper">
            <div class="section-heading" style="text-align:center; max-width:850px; margin:0 auto 40px;">
                <h2 style="font-size:clamp(1.8rem, 3.5vw, 2.5rem); font-weight:800; color:#0f172a;">
                    <span>Professional </span> Industrial Training & Internship Program
                </h2>
                <p class="intro-text mt-3" style="color:#64748b; line-height:1.7;">
                    Industrial training is an important step for students who want practical industry exposure before starting their professional careers. Netcoder Technology offers an industry-focused Industrial Training in Dharamshala specially designed for <strong>BCA, BBA, MCA, MBA, B.Tech, M.Tech, BE, and Polytechnic students</strong> looking for practical internship experience in modern IT and digital technologies. Our program is highly suitable for students searching for a professional Internship Program in Dharamshala with live project exposure and real-world technical learning.<br><br>
                    We provide flexible <strong>4 Weeks, 6 Weeks & 6 Months Industrial Training </strong>in Himachal Pradesh according to university and college internship requirements. Students gain practical experience in <strong>Full Stack Web Development, Digital Marketing, Cyber Security, Data Science, AI & ML, Data Analytics, Graphic & Web Designing, UI/UX Design, Python technologies, </strong>and other modern IT domains through live projects and practical assignments.
                </p>
            </div>

            <div class="card-grid">
                <!-- Card 1 -->
                <div class="intern-card">
                    <div class="card-top">
                        <div class="icon-box"><i class="fa-solid fa-code"></i></div>
                        <h3>Paid Internship</h3>
                    </div>
                    <p class="card-desc">In a paid internship, students receive financial compensation for their contribution to real development projects.</p>
                    <ul class="custom-list">
                        <li>Work on live company projects</li>
                        <li>Performance based stipend</li>
                        <li>Industry mentorship</li>
                        <li>Certificate & experience letter</li>
                    </ul>
                </div>

                <!-- Card 2 -->
                <div class="intern-card">
                    <div class="card-top">
                        <div class="icon-box"><i class="fa-solid fa-laptop-code"></i></div>
                        <h3>Stipend Based Internship</h3>
                    </div>
                    <p class="card-desc">Students receive stipend opportunities based on performance, project contribution, and skill level.</p>
                    <ul class="custom-list">
                        <li>Live development tasks</li>
                        <li>Skill evaluation</li>
                        <li>Monthly stipend opportunities</li>
                        <li>Project experience</li>
                    </ul>
                </div>

                <!-- Card 3 -->
                <div class="intern-card">
                    <div class="card-top">
                        <div class="icon-box"><i class="fa-solid fa-graduation-cap"></i></div>
                        <h3>Free Internship</h3>
                    </div>
                    <p class="card-desc">Free internships are designed for students who want practical exposure and skill development without financial obligations.</p>
                    <ul class="custom-list">
                        <li>Learning focused internship</li>
                        <li>Real project participation</li>
                        <li>Guidance from mentors</li>
                        <li>Certificate after completion</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <div class="container break left">
        <img src="{{ asset('images/which-course.png') }}" alt="Need guidance">
        <div>
            <h2>Confused About The Right Career Path?</h2>
            <p>Get expert guidance for choosing the right IT training, internship, or digital skill program. Netcoder Technology helps students and aspiring professionals build practical skills for real industry opportunities in Dharamshala and Himachal Pradesh.</p>
            <a href="{{ url('/contact') }}" class="white-btn">Contact Us</a>
        </div>
    </div>

    <!-- Placed Alumni Swiper Slider Section -->
    <div class="container">
        <section class="placed-main">
            <h2 class="heading">Our <span>Alumni Success Stories</span></h2>
            <p style="color:#64748b; margin-bottom:20px;">Empowering our students to shape the future, one success story at a time.</p>

            <div class="swiper mySwiper">
                <div class="swiper-wrapper">
                    <div class="swiper-slide">
                        <img src="{{ asset('images/aditiya.jpg') }}" alt="Aditiya Thakur" loading="lazy" />
                        <h2>Aditiya Thakur</h2>
                        <h3>Full-Stack Developer</h3>
                        <p>Signore Technologies Pvt. Ltd.</p>
                    </div>
                    <div class="swiper-slide">
                        <img src="{{ asset('images/akshay.png') }}" alt="Akshay" loading="lazy" />
                        <h2>Akshay Bhardwaj</h2>
                        <h3>Graphic Designer</h3>
                        <p>Swiftedge Solutions Pvt.Ltd.</p>
                    </div>
                    <div class="swiper-slide">
                        <img src="{{ asset('images/sunil.png') }}" alt="Sunil" loading="lazy" />
                        <h2>Sunil</h2>
                        <h3>Graphic Designer</h3>
                        <p>Social Gtm</p>
                    </div>
                    <div class="swiper-slide">
                        <img src="{{ asset('images/sapna.jpg') }}" alt="Sapna" loading="lazy" />
                        <h2>Sapna</h2>
                        <h3>Front-End Developer</h3>
                        <p>Unmetered Technologies LLP</p>
                    </div>
                    <div class="swiper-slide">
                        <img src="{{ asset('images/Manju.jpeg') }}" alt="Manju" loading="lazy" />
                        <h2>Manju</h2>
                        <h3>Graphic Designer</h3>
                        <p>Cube Infotech</p>
                    </div>
                    <div class="swiper-slide">
                        <img src="{{ asset('images/Saurabh.jpeg') }}" alt="Saurabh" loading="lazy" />
                        <h2>Saurabh Guleria</h2>
                        <h3>UI/UX Designer</h3>
                        <p>App Mechanic</p>
                    </div>
                    <div class="swiper-slide">
                        <img src="{{ asset('images/Shivdeep.png') }}" alt="Shivdeep" loading="lazy" />
                        <h2>Shivdeep Singh</h2>
                        <h3>Sr.Port Engineer</h3>
                        <p>Smith Enterprises At JNPT</p>
                    </div>
                    <div class="swiper-slide">
                        <img src="{{ asset('images/Akhil.jpeg') }}" alt="Akhil" loading="lazy" />
                        <h2>Akhil Katoch</h2>
                        <h3>Full-Stack Developer</h3>
                        <p>RichestSoft</p>
                    </div>
                    <div class="swiper-slide">
                        <img src="{{ asset('images/abhishek.png') }}" alt="Abhishek" loading="lazy" />
                        <h2>Abhishek Bhardwaj</h2>
                        <h3>Sr. Graphic Designer</h3>
                        <p>Social Simba</p>
                    </div>
                    <div class="swiper-slide">
                        <img src="{{ asset('images/harshit.jpeg') }}" alt="Harshit" loading="lazy" />
                        <h2>Harshit Awasthi</h2>
                        <h3>UI/UX Designer</h3>
                        <p>Development Logics</p>
                    </div>
                    <div class="swiper-slide">
                        <img src="{{ asset('images/manhor.jpeg') }}" alt="Manohar" loading="lazy" />
                        <h2>Manohar Lal</h2>
                        <h3>Full-Stack Developer</h3>
                        <p>Cubix Technologies</p>
                    </div>
                    <div class="swiper-slide">
                        <img src="{{ asset('images/rohit.png') }}" alt="Rohit Jaswal" loading="lazy" />
                        <h2>Rohit Jaswal</h2>
                        <h3>UI/UX Designer</h3>
                        <p>The Vagabond</p>
                    </div>
                </div>

                <div class="swiper-button-prev"></div>
                <div class="swiper-button-next"></div>
            </div>
        </section>
    </div>

    <!-- Roadmap timeline section -->
    <section class="timeline container">
        <div class="timeline-line">
            <div class="timeline-progress"></div>
        </div>

        <div class="timeline-item">
            <div class="circle">1</div>
            <div class="timeline-card">
                <h3>Resume <span>Revamp</span></h3>
                <p>Transform your resume into a powerful marketing tool that showcases your skills and achievements.</p>
            </div>
        </div>
        <div class="timeline-item">
            <div class="circle">2</div>
            <div class="timeline-card">
                <h3>LinkedIn <span>Optimization</span></h3>
                <p>Optimize your LinkedIn profile to attract recruiters and potential employers with a strong online presence.</p>
            </div>
        </div>
        <div class="timeline-item">
            <div class="circle">3</div>
            <div class="timeline-card">
                <h3>Portfolio <span>Building</span></h3>
                <p>Create a stunning portfolio demonstrating expertise with real-world projects and measurable results.</p>
            </div>
        </div>
        <div class="timeline-item">
            <div class="circle">4</div>
            <div class="timeline-card">
                <h3>Pitch <span>Perfect</span></h3>
                <p>Develop compelling elevator pitches and learn to articulate your value proposition with confidence.</p>
            </div>
        </div>
        <div class="timeline-item">
            <div class="circle">5</div>
            <div class="timeline-card">
                <h3>Mock <span>Interviews</span></h3>
                <p>Practice with industry experts through realistic mock interviews and receive personalized feedback.</p>
            </div>
        </div>
    </section>

    <!-- FAQs -->
    <div class="accordion container">
        <div class="headings">
            <h2>Frequently Asked <span>Questions</span></h2>
            <small>Explore different internship opportunities designed to give you practical experience, industry exposure, and career growth.</small>
        </div>

        <div class="accordion-item">
            <div class="accordion-header active">
                <h5>Which Students Can Join This Industrial Training Program?</h5>
            </div>
            <div class="accordion-content show">
                <p>This program is designed for BCA, BBA, MCA, MBA, B.Tech, M.Tech, BE, and Polytechnic students who need practical industrial training and internship experience during their academic programs.</p>
            </div>
        </div>

        <div class="accordion-item">
            <div class="accordion-header">
                <h5>Do You Provide 4 Weeks, 6 Weeks & 6 Months Internship Programs?</h5>
            </div>
            <div class="accordion-content">
                <p>Yes, Netcoder Technology provides flexible industrial training and internship durations including 4 weeks, 6 weeks, and 6 months programs according to university and college requirements.</p>
            </div>
        </div>

        <div class="accordion-item">
            <div class="accordion-header">
                <h5>Will Students Work On Live Industry Projects During Training?</h5>
            </div>
            <div class="accordion-content">
                <p>Yes, students gain practical exposure through live projects, real-world assignments, and hands-on technical tasks related to modern IT and digital technologies.</p>
            </div>
        </div>

        <div class="accordion-item">
            <div class="accordion-header">
                <h5>Which Technologies & Domains Are Covered In The Internship?</h5>
            </div>
            <div class="accordion-content">
                <p>The program includes practical training in Full Stack Development, Digital Marketing, Cyber Security, Data Analytics, Graphic & Web Designing, Python technologies, UI/UX Design, and more.</p>
            </div>
        </div>

        <div class="accordion-item">
            <div class="accordion-header">
                <h5>Why Is Industrial Training Important For IT & Technical Students?</h5>
            </div>
            <div class="accordion-content">
                <p>Industrial training helps students improve practical skills, project experience, technical confidence, and industry understanding, making them more prepared for jobs, freelancing, and future career opportunities.</p>
            </div>
        </div>

        <div class="accordion-item">
            <div class="accordion-header">
                <h5>Will I receive a certificate after internship?</h5>
            </div>
            <div class="accordion-content">
                <p>Yes, upon successful completion of the industrial training/internship program, you will receive an official course completion certificate and an internship experience letter.</p>
            </div>
        </div>
    </div>

    <!-- Swiper Bundle JS -->
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            if (typeof Swiper !== "undefined") {
                new Swiper(".mySwiper", {
                    slidesPerView: 1,
                    spaceBetween: 20,
                    loop: true,
                    autoplay: {
                        delay: 3000,
                        disableOnInteraction: false,
                    },
                    navigation: {
                        nextEl: ".swiper-button-next",
                        prevEl: ".swiper-button-prev",
                    },
                    breakpoints: {
                        640: { slidesPerView: 2, spaceBetween: 20 },
                        768: { slidesPerView: 3, spaceBetween: 24 },
                        1024: { slidesPerView: 4, spaceBetween: 24 },
                    },
                });
            }
        });
    </script>
@endsection
