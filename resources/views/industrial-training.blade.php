@extends('layouts.app')

@section('title', 'Industrial Training & Internship in Dharamshala | Netcoder')
@section('meta_description', 'Join Netcoder Technology’s Industrial Training & Internship program in Dharamshala for BCA, MCA, B.Tech, Polytechnic, MBA, and IT students with live projects.')

@section('canonical')
    <link rel="canonical" href="{{ url()->current() }}">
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
            <div class="section-heading" style="text-align:center; max-width:800px; margin:0 auto 40px;">
                <h2 style="font-size:clamp(1.8rem, 3.5vw, 2.5rem); font-weight:800; color:#0f172a;">
                    <span>Professional </span> Industrial Training & Internship Program
                </h2>
                <p class="intro-text mt-3" style="color:#64748b; line-height:1.7;">
                    Industrial training is an important step for students who want practical industry exposure before starting their professional careers. Netcoder Technology offers an industry-focused Industrial Training in Dharamshala specially designed for <strong>BCA, BBA, MCA, MBA, B.Tech, M.Tech, BE, and Polytechnic students</strong> looking for practical internship experience in modern IT and digital technologies.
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
                </div>

                <div class="swiper-button-prev"></div>
                <div class="swiper-button-next"></div>
            </div>
        </section>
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
