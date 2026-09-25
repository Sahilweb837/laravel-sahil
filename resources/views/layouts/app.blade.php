<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <!-- Mobile Specific Meta -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Author Meta -->
    <meta name="Netcoder Technology" content="Netcoder">
    <!-- Meta Description -->
    <meta name="description" content="@yield('meta_description', 'Netcoder Technology is a leading EdTech and IT services company in Dharamshala offering training in Data Science, AI, Cyber Security, Full Stack Development, Digital Marketing, UI/UX, Animation, and AutoCAD with practical learning and placement support.')">
    <title>@yield('title', 'Best IT Training Institute in Dharamshala | Netcoder Technology')</title>

    <!-- canonical tag -->
    @yield('canonical')
    @yield('head')

    <!-- favicon -->
    <link rel="shortcut icon" href="{{ asset('images/net-coder-logo icon.png') }}">

    <!-- Organization schema markup -->
    <script type="application/ld+json">
@verbatim
{
      "@@context": "https://schema.org",
      "@type": "Organization",
      "name": "Netcoder Technology",
      "url": "https://www.netcoder.in/",
      "logo": "https://www.netcoder.in/images/logo.png",
      "description": "Netcoder Technology is an EdTech and IT services company in Dharamshala, Himachal Pradesh, offering professional training in Data Science, AI, Cyber Security, Full Stack Development, Digital Marketing, UI/UX Design, Animation, AutoCAD, and other industry-focused programs.",
      "foundingDate": "2016",
      "founder": {
        "@type": "Person",
        "name": "Nitin Kapoor"
      },
      "address": {
        "@type": "PostalAddress",
        "streetAddress": "1st Floor, above Gramin Bank, near Govt. ITI, Dari",
        "addressLocality": "Dharamshala",
        "addressRegion": "Himachal Pradesh",
        "postalCode": "176057",
        "addressCountry": "IN"
      },
      "contactPoint": {
        "@type": "ContactPoint",
        "telephone": "+91-9816732055",
        "contactType": "customer support",
        "areaServed": "IN",
        "availableLanguage": ["English", "Hindi"]
      },
      "sameAs": [
        "https://www.facebook.com/",
        "https://www.instagram.com/",
        "https://www.linkedin.com/"
      ]
    }
@endverbatim
</script>

    <!-- Local Business schema markup -->
    <script type="application/ld+json">
@verbatim
{
      "@@context": "https://schema.org",
      "@type": "LocalBusiness",
      "name": "Netcoder Technology",
      "image": "https://www.netcoder.in/images/logo.png",
      "url": "https://www.netcoder.in/",
      "telephone": "+91-9816732055",
      "description": "Netcoder Technology is an EdTech and IT services company in Dharamshala, Himachal Pradesh, offering professional training programs and digital solutions in Data Science, AI, Cyber Security, Full Stack Development, Digital Marketing, UI/UX Design, Animation, Multimedia, and Content Creation.",
      "address": {
        "@type": "PostalAddress",
        "streetAddress": "1st Floor, above Gramin Bank, near Govt. ITI, Dari",
        "addressLocality": "Dharamshala",
        "addressRegion": "Himachal Pradesh",
        "postalCode": "176057",
        "addressCountry": "IN"
      },
      "geo": {
        "@type": "GeoCoordinates",
        "latitude": "32.2190",
        "longitude": "76.3234"
      },
      "openingHoursSpecification": {
        "@type": "OpeningHoursSpecification",
        "dayOfWeek": [
          "Monday",
          "Tuesday",
          "Wednesday",
          "Thursday",
          "Friday",
          "Saturday"
        ],
        "opens": "09:00",
        "closes": "18:00"
      },
      "sameAs": [
        "https://www.facebook.com/",
        "https://www.instagram.com/",
        "https://www.linkedin.com/"
      ],
      "priceRange": "₹₹"
    }
@endverbatim
</script>

    <!-- Page Specific Schema Markup -->
    @yield('schema')

    <!-- css -->
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('css/blog.css') }}">
    <style>
        /* Keep the primary header navigation text-only; icons remain available in page content. */
        .main-header .menu-link > i,
        .main-header .side-title > i {
            display: none;
        }
    </style>
    <link rel="stylesheet" href="{{ asset('css/form.css') }}">
    <link rel="stylesheet" href="{{ asset('css/spa-skeleton.css') }}">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.3/css/bootstrap-grid.min.css"
        integrity="sha512-i1b/nzkVo97VN5WbEtaPebBG8REvjWeqNclJ6AItj7msdVcaveKrlIIByDpvjk5nwHjXkIqGZscVxOrTb9tsMA=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <script defer src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.3/js/bootstrap.min.js"
        integrity="sha512-ykZ1QQr0Jy/4ZkvKuqWn4iF3lqPZyij9iRv6sGqLRdTPkY69YX6+7wvVGmsdBbiIfN/8OdsI7HABjvEok6ZopQ=="
        crossorigin="anonymous" referrerpolicy="no-referrer"></script>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"
        integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    @yield('styles')

    <!-- font awesome kit -->
    <script src="https://kit.fontawesome.com/d77f9101f7.js" crossorigin="anonymous"></script>

    <!-- EmailJS -->
    <script type="text/javascript" src="https://cdn.jsdelivr.net/npm/@emailjs/browser@4/dist/email.min.js"></script>
    <script type="text/javascript">
        (function () {
            emailjs.init({
                publicKey: "arbtZPAg8iH0kJRCt",
            });
        })();
    </script>

    <!-- Open Graph Meta Tags -->
    <meta property="og:title" content="@yield('og_title', 'Netcoder Technology | IT Training & Digital Services in Dharamshala')" />
    <meta property="og:description" content="@yield('og_description', 'Professional IT training and digital solutions in Dharamshala. Learn Data Science, AI, Cyber Security, Full Stack Development, Digital Marketing, UI/UX, Animation & more.')" />
    <meta property="og:image" content="@yield('og_image', 'https://www.netcoder.in/images/logo.png')" />
    <meta property="og:url" content="@yield('og_url', 'https://www.netcoder.in/')" />
    <meta property="og:type" content="website" />

    <meta name="twitter:card" content="summary_large_image" />
    <meta name="twitter:title" content="@yield('twitter_title', 'Netcoder Technology | IT Training in Dharamshala')" />
    <meta name="twitter:description" content="@yield('twitter_description', 'Career-focused IT and multimedia training programs with practical learning and placement support.')" />
    <meta name="twitter:image" content="@yield('twitter_image', 'https://www.netcoder.in/images/logo.png')" />

    <!-- Global site tag (gtag.js) - Google Analytics -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=G-WDK7VQMHJH"></script>
    <script>
        window.dataLayer = window.dataLayer || [];
        function gtag() { dataLayer.push(arguments); }
        gtag('js', new Date());

        gtag('config', 'G-WDK7VQMHJH');
    </script>
    
    <!-- Google Tag Manager -->
    <script>(function (w, d, s, l, i) {
            w[l] = w[l] || []; w[l].push({
                'gtm.start':
                    new Date().getTime(), event: 'gtm.js'
            }); var f = d.getElementsByTagName(s)[0],
                j = d.createElement(s), dl = l != 'dataLayer' ? '&l=' + l : ''; j.async = true; j.src =
                    'https://www.googletagmanager.com/gtm.js?id=' + i + dl; f.parentNode.insertBefore(j, f);
        })(window, document, 'script', 'dataLayer', 'GTM-NH7LGTL');</script>
    <!-- End Google Tag Manager -->

    <!-- Meta Pixel Code -->
    <script>
        !function (f, b, e, v, n, t, s) {
            if (f.fbq) return; n = f.fbq = function () {
                n.callMethod ?
                    n.callMethod.apply(n, arguments) : n.queue.push(arguments)
            };
            if (!f._fbq) f._fbq = n; n.push = n; n.loaded = !0; n.version = '2.0';
            n.queue = []; t = b.createElement(e); t.async = !0;
            t.src = v; s = b.getElementsByTagName(e)[0];
            s.parentNode.insertBefore(t, s)
        }(window, document, 'script',
            'https://connect.facebook.net/en_US/fbevents.js');
        fbq('init', '1269010997308189');
        fbq('track', 'PageView');
    </script>
    <noscript><img height="1" width="1" style="display:none"
            src="https://www.facebook.com/tr?id=1269010997308189&ev=PageView&noscript=1"></noscript> 
    <!-- End Meta Pixel Code -->
</head>
<body class="{{ request()->is('/') ? 'index-page' : '' }} @yield('body_class')">
    <!-- Top Orange SPA Progress Bar -->
    <div id="spa-progress-bar" class="spa-progress-bar"></div>
    @include('partials.skeleton-preloader')
    <!-- Messenger Chat plugin Code -->
    <div id="fb-root"></div>
    <!-- Google Tag Manager (noscript) -->
    <noscript><iframe src="https://www.googletagmanager.com/ns.php?id=GTM-NH7LGTL" height="0" width="0"
            style="display:none;visibility:hidden"></iframe></noscript>
    <!-- End Google Tag Manager (noscript) -->

    <header class="main-header">
        <nav class="main-nav">

            <!-- LOGO -->
            <div class="brand-logo">
                <a href="{{ url('/') }}">
                    <img src="{{ asset('images/logo.png') }}">
                </a>
            </div>

            <!-- MENU -->
            <div class="menu-wrapper">

                <!-- ON CAMPUS -->
                <div class="menu-item">
                    <div class="menu-link">
                        <i class="fa-solid fa-building-columns"></i>
                        On-Campus Courses <span class="icon-arrow"></span>
                    </div>

                    <div class="mega-box">
                        <div class="mega-grid">

                            <!-- COL 1 -->
                            <div class="mega-col">
                                <h4>Design & Multimedia Courses</h4>
                                <a href="{{ url('/foundation-graphic') }}">Graphic Designing</a>
                                <a href="{{ url('/web-designing') }}">Web Designing</a>
                                <a href="{{ url('/ui-ux') }}">UI & UX Design</a>
                                <a href="{{ url('/animation') }}">2D/3D Animation</a>
                                <a href="{{ url('/motion-graphics') }}">Motion Graphics</a>
                                <a href="{{ url('/graphic-and-web-designing') }}">Graphics & Web Designing</a>
                                <a href="{{ url('/digital-content-creator') }}">Digital Content Creator</a>
                                <a href="{{ url('/autocad') }}">Auto CAD</a>
                            </div>

                            <!-- COL 2 -->
                            <div class="mega-col">
                                <h4>CMS & Web Technologies Courses</h4>
                                <a href="{{ url('/web-development') }}">Web Development</a>
                                <a href="{{ url('/fullstack-web-development') }}">Full Stack Development</a>
                                <a href="{{ url('/mern-stack') }}">MERN Stack</a>
                                <a href="{{ url('/mean-stack') }}">MEAN Stack</a>
                                <a href="{{ url('/php-training') }}">PHP Training</a>
                                <a href="{{ url('/wordpress') }}">WordPress</a>

                                <h4>Digital Marketing Courses</h4>
                                <a href="{{ url('/digital-marketing') }}">Digital Marketing</a>
                                <a href="{{ url('/social-media-marketing') }}">Social Media Marketing</a>
                                <a href="{{ url('/seo-course') }}">SEO Course</a>
                            </div>

                            <!-- COL 3 -->
                            <div class="mega-col">
                                <h4>Professional Training Courses</h4>
                                <a href="{{ url('/business-analytics') }}">Data Science & Business Analytics</a>
                                <a href="{{ url('/data-science-machine-learning') }}">Data Science & Machine Learning</a>
                                <a href="{{ url('/data-analytics') }}">Data Analytics</a>
                                <a href="{{ url('/cyber-security') }}">Complete Cyber Security Course</a>
                                <a href="{{ url('/ethical-hacking') }}">Ethical Hacking</a>
                                <a href="{{ url('/software-engineering') }}">Software Engineering With Python</a>

                                <h4>Additional Courses</h4>
                                <a href="{{ url('/system-design') }}">System Design & Operating Systems</a>
                                <a href="{{ url('/data-structures') }}">Algorithm & Data Structures In Python</a>
                                <a href="{{ url('/devops-course') }}">DevOps Course</a>

                            </div>



                        </div>
                    </div>
                </div>

                <!-- ONLINE -->
                <div class="menu-item">
                    <div class="menu-link">
                        <i class="fa-solid fa-laptop"></i>
                        Online Courses<span class="icon-arrow"></span>
                    </div>

                    <div class="mega-box small">
                        <h4 class="underlineheading">Online Professional Courses</h4>

                        <div class="mega-grid small-grid">

                            <div class="mega-col">
                                <a href="{{ url('/web-app-online') }}">Full Stack & Apps</a>
                                <a href="{{ url('/digital-marketing-online') }}">Digital Marketing</a>
                                <a href="{{ url('/data-science-online') }}">Data Science</a>
                            </div>

                            <div class="mega-col">
                                <a href="{{ url('/data-analytics-online') }}">Data Analytics</a>
                                <a href="{{ url('/Ethical-hacking-online') }}">Ethical Hacking</a>
                            </div>

                        </div>
                    </div>
                </div>

                <a href="{{ url('/services') }}" class="menu-link">Services</a>
            </div>

            <!-- RIGHT -->
            <div class="right-menu">
                <div class="menu-toggle" id="openMenu">
                    <span></span><span></span><span></span>
                </div>
                <a href="{{ url('/contact') }}" class="color-btn">Contact</a>
            </div>

        </nav>
    </header>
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
                    <a href="{{ url('/Ethical-hacking-online') }}">Ethical Hacking</a>
                </div>
            </div>
            <a href="{{ url('/services') }}">Services</a>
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
                    <a href="{{ url('/Ethical-hacking-online') }}">Ethical Hacking</a>
                </div>
            </div>
            <a href="{{ url('/gallery') }}">Gallery</a>
            <a href="{{ url('/blog') }}">Blogs</a>
            <a href="{{ url('/career') }}">Carrer</a>

            <a href="{{ url('/contact') }}">Contact</a>

        </div>
    </div>

    <!-- career hero -->
    <section id="hero" aria-label="Netcoder career programs">
        <div class="container hero-grid">
            <div class="hero-copy">
                <span class="eyebrow"> Career-focused learning</span>
                <h1>Turn Your Potential Into a <em><span id="heroCareerWord">Digital Career</span></em></h1>
                <p class="sub">Learn from industry mentors through practical training, live projects, internships,
                    portfolio building, and placement preparation at Netcoder Technology.</p>
                <div class="hero-ctas">
                    <a href="#" class="btn btn-primary" onclick="openBox(); return false;">Book Demo class <i
                            class="fa-solid fa-arrow-right"></i></a>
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
                        <span><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i
                                class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i
                                class="fa-solid fa-star"></i> Practical, mentor-led learning</span>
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
                        <div class="browser-url" id="heroPortfolioUrl"><i class="fa-solid fa-lock"></i>
                            netcoder.in/programs/full-stack</div>
                    </div>
                    <div class="hero-slider" aria-live="polite">
                        <article class="hero-slide is-active" data-url="netcoder.in/programs/full-stack"
                            data-headline="Digital Career">
                            <div class="hero-slide-image"><img src="{{ asset('images/full-stact-development.png') }}"
                                    alt="Full Stack Development training" loading="lazy"></div>
                            <div class="hero-slide-content"><span class="slide-kicker">Web Technologies</span>
                                <h2>Full Stack Web Development</h2>
                                <p>Build responsive products with front-end, back-end, databases, and deployment skills.
                                </p>
                                <div class="slide-meta"><span><i class="fa-solid fa-code"></i> MERN & PHP</span><span><i
                                            class="fa-solid fa-laptop-code"></i> Live projects</span></div>
                            </div>
                        </article>
                        <article class="hero-slide" data-url="netcoder.in/programs/data-science-ai"
                            data-headline="Data Scientist">
                            <div class="hero-slide-image"><img src="{{ asset('images/DataScience-BusinessAnalytics.png') }}"
                                    alt="Data Science and AI training" loading="lazy"></div>
                            <div class="hero-slide-content"><span class="slide-kicker">Future-ready skills</span>
                                <h2>Data Science &amp; AI</h2>
                                <p>Turn real datasets into confident decisions with Python, analytics, machine learning,
                                    and AI.</p>
                                <div class="slide-meta"><span><i class="fa-solid fa-chart-line"></i>
                                        Portfolio-ready</span><span><i class="fa-solid fa-user-tie"></i> Mentor
                                        guidance</span></div>
                            </div>
                        </article>
                        <article class="hero-slide" data-url="netcoder.in/programs/digital-design"
                            data-headline="Digital Designer">
                            <div class="hero-slide-image"><img src="{{ asset('images/creative-design-solutions.png') }}"
                                    alt="Digital design training" loading="lazy"></div>
                            <div class="hero-slide-content"><span class="slide-kicker">Design &amp; multimedia</span>
                                <h2>Design, UI/UX &amp; Digital Media</h2>
                                <p>Shape ideas into polished visual work across branding, interfaces, motion, and
                                    content.</p>
                                <div class="slide-meta"><span><i class="fa-solid fa-pen-nib"></i> Creative
                                        tools</span><span><i class="fa-solid fa-briefcase"></i> Career support</span>
                                </div>
                            </div>
                        </article>
                    </div>
                    <div class="hero-slider-dots" aria-label="Choose a career program">
                        <button class="hero-dot is-active" type="button" aria-label="Show Full Stack Web Development"
                            aria-pressed="true"></button>
                        <button class="hero-dot" type="button" aria-label="Show Data Science and AI"
                            aria-pressed="false"></button>
                        <button class="hero-dot" type="button" aria-label="Show Design, UI/UX and Digital Media"
                            aria-pressed="false"></button>
                    </div>
                </div>
                <div class="float-chip chip-offer">
                    <div class="ico"><i class="fa-solid fa-certificate"></i></div>
                    <div class="txt"><b>Industry-ready</b><span>Projects that prove your skills</span></div>
                </div>
                <div class="float-chip chip-mentor">
                    <div class="ico"><i class="fa-solid fa-people-group"></i></div>
                    <div class="txt"><b>1:1 mentorship</b><span>Guidance when you need it</span></div>
                </div>
                <div class="float-chip chip-progress">
                    <div class="ico"><i class="fa-solid fa-chart-line"></i></div>
                    <div class="txt"><b>Career support</b><span>Portfolio to interview prep</span></div>
                </div>
            </div>
        </div>
    </section>

    <!-- trust bar -->
    <section id="trustbar" aria-label="Netcoder outcomes">
        <div class="container trust-grid">
            <div class="trust-stat">
                <div class="num" data-count="500" data-suffix="+">0</div>
                <div class="lbl">Students trained</div>
            </div>
            <div class="trust-stat">
                <div class="num" data-count="50" data-suffix="+">0</div>
                <div class="lbl">Projects delivered</div>
            </div>
            <div class="trust-stat">
                <div class="num" data-count="120" data-suffix="+">0</div>
                <div class="lbl">Internship placements</div>
            </div>
            <div class="trust-stat">
                <div class="num" data-count="10" data-suffix="+">0</div>
                <div class="lbl">Industry mentors</div>
            </div>
            <div class="trust-stat">
                <div class="num" data-count="300" data-suffix="+">0</div>
                <div class="lbl">Portfolios built</div>
            </div>
            <div class="trust-stat">
                <div class="num" data-count="100" data-suffix="%">0</div>
                <div class="lbl">Placement support</div>
            </div>
        </div>
    </section>

    <!-- banner ends -->
    <div class="container multi-hp">
        <div>
            <img src="{{ asset('images/Multimedia.png') }}" alt>
        </div>
        <div>
            <h1><span>Netcoder Technology</span> - An EdTech Company Empowering Future Digital Careers</h1>
            <p>Netcoder Technology is a fast-growing EdTech company in Dharamshala, Himachal Pradesh, focused on
                delivering innovative, industry-oriented learning experiences for students, graduates, and
                professionals. We specialize in professional IT and multimedia education designed to bridge the gap
                between academic learning and real-world industry demands.<br> <br>

                Our training ecosystem offers a wide range of future-ready programs, including Data Science, Machine
                Learning & AI, Data Analytics, Cyber Security, MERN & MEAN Stack Development, Digital Marketing, Graphic
                Design, UI/UX Design, Animation, Multimedia, and Content Creation. Through hands-on projects, practical
                assignments, and expert mentorship, we help learners develop technical expertise and creative
                problem-solving skills for modern careers.<br> <br>

                As an EdTech-driven learning platform, Netcoder Technology combines technology, creativity, and
                innovation to provide engaging and career-focused education. Along with professional training, we
                support learners with internship opportunities, portfolio development, career guidance, and placement
                assistance—helping them confidently step into the digital workforce of tomorrow.</p>
        </div>

    </div>
    <!--  -->
  <!-- who can join  -->

    <div class="join container" id="who-can-join">
        <div class="headings container">
            <h2><span>Who can join</span> our courses and Training programs? </h2>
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

    <!-- popular courses -->

    <div class="headings container" id="popular-programs-heading">
        <h2><span>Explore Our </span> Career-Focused IT Programs</h2>
        <small>Netcoder Technology offers career-focused training programs in Dharamshala designed for students,
            graduates, and professionals looking to build future-ready digital skills. Explore industry-oriented
            learning in Full Stack Web Development, Data Science & AI, Data Analytics, Cyber Security, Digital
            Marketing, Graphic Design, UI/UX Design, Animation, and Content Creation with practical training and
            real-world projects.</small>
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
 <!-- online courses -->
    <section class="mentorship-section container" aria-labelledby="online-mentorship-title">
        <div class="online-mentorship-banner">
            <div class="online-mentorship-content">
                <div class="mentorship-header">
                    <span class="mentorship-label">Mentorship Program</span>
                    <h2 id="online-mentorship-title">Online <span>Mentorship Program</span></h2>
                    <p>
                        Learn job-oriented digital skills through our online mentorship programs featuring expert
                        guidance,
                        live projects, practical assignments, and flexible learning for students and professionals
                        across India.
                    </p>
                </div>

                <div class="online-mentorship-actions">
                    <a href="{{ url('/contact') }}" class="color-btn ">
                        Start Your Journey <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
                    </a>
                    <div class="mentorship-benefits" aria-label="Program benefits">
                        <div class="mentorship-benefit">
                            <i class="fa-solid fa-user-group" aria-hidden="true"></i>
                            <span><strong>Expert Mentors</strong><small>Industry professionals</small></span>
                        </div>
                        <div class="mentorship-benefit">
                            <i class="fa-solid fa-laptop" aria-hidden="true"></i>
                            <span><strong>Live Projects</strong><small>Build real experience</small></span>
                        </div>
                        <div class="mentorship-benefit">
                            <i class="fa-regular fa-clock" aria-hidden="true"></i>
                            <span><strong>Flexible Learning</strong><small>Learn at your pace</small></span>
                        </div>
                    </div>
                </div>

                <div class="mentorship-grid" aria-label="Online courses">
                    <a href="{{ url('/web-app-online') }}" class="course-btn">Full Stack &amp; Mobile Apps</a>
                    <a href="{{ url('/digital-marketing-online') }}" class="course-btn">Digital Marketing Online</a>
                    <a href="{{ url('/data-science-online') }}" class="course-btn">Data Science &amp; AI</a>
                    <a href="{{ url('/data-analytics-online') }}" class="course-btn">Data Analytics</a>
                    <a href="{{ url('/Ethical-hacking-online') }}" class="course-btn">Ethical Hacking</a>
                </div>
            </div>

            <div class="online-mentorship-art">
                <img src="{{ asset('images/Uploading-amico.png') }}" alt="Learner studying through an online course">
            </div>
        </div>
    </section>

  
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
                    <div class="logo-card"><img src="{{ asset('images/unmeteredtechnologies_logo.png') }}"
                            alt="Unmetered Technologies"></div>

                </div>
            </div>

            <!-- ROW 2 -->

            <div class="logo-row row-2">
                <div class="logo-track">

                    <div class="logo-card"><img src="{{ asset('images/vagabond_logo.png') }}" alt="Vagabond"></div>
                    <div class="logo-card"><img src="{{ asset('images/swiftedge_solutions_logo.webp') }}" alt="Swiftedge Solutions">
                    </div>
                    <div class="logo-card"><img src="{{ asset('images/cubeinfotech_logo.png') }}" alt="Cube Infotech"></div>
                    <div class="logo-card"><img src="{{ asset('images/unmeteredtechnologies_logo.png') }}"
                            alt="Unmetered Technologies"></div>
                    <div class="logo-card"><img src="{{ asset('images/signore_black.png') }}" alt="Signore Technologies">
                    </div>

                    <div class="logo-card"><img src="{{ asset('images/vagabond_logo.png') }}" alt="Vagabond"></div>
                    <div class="logo-card"><img src="{{ asset('images/swiftedge_solutions_logo.webp') }}" alt="Swiftedge Solutions">
                    </div>
                    <div class="logo-card"><img src="{{ asset('images/cubeinfotech_logo.png') }}" alt="Cube Infotech"></div>
                    <div class="logo-card"><img src="{{ asset('images/unmeteredtechnologies_logo.png') }}"
                            alt="Unmetered Technologies"></div>
                    <div class="logo-card"><img src="{{ asset('images/signore_black.png') }}" alt="Signore Technologies">
                    </div>
                    <div class="logo-card"><img src="{{ asset('images/cubeinfotech_logo.png') }}" alt="Cube Infotech"></div>
                    <div class="logo-card"><img src="{{ asset('images/unmeteredtechnologies_logo.png') }}"
                            alt="Unmetered Technologies"></div>
                    <div class="logo-card"><img src="{{ asset('images/signore_black.png') }}" alt="Signore Technologies">
                    </div>

                </div>
            </div>

        </div>

    </section>
    <!--  -->

     <!-- career roadmap -->
    <section class="timeline nc-home-roadmap" id="nc-roadmap">
        <h2 class="nc-roadmap-title"><span>Netcoder Career Roadmap</span></h2>
        <p class="nc-roadmap-intro">A practical path from choosing the right program to building skills, projects, and
            confidence for the digital industry.</p>
        <div class="timeline-line">
            <div class="timeline-progress"></div>
        </div>

        <div class="timeline-item">
            <div class="circle">1</div>
            <div class="timeline-card">
                <h3>Discover Your <span>Career Track</span></h3>
                <p>Explore Full Stack Development, Data Science and AI, Cyber Security, Digital Marketing, UI/UX, and
                    creative programs with guidance from our counsellors.</p>
            </div>
        </div>
        <div class="timeline-item">
            <div class="circle">2</div>
            <div class="timeline-card">
                <h3>Build Your <span>Foundation</span></h3>
                <p>Learn the core tools, concepts, and workflows needed for your chosen path through structured classes
                    and mentor-led practice.</p>
            </div>
        </div>
        <div class="timeline-item">
            <div class="circle">3</div>
            <div class="timeline-card">
                <h3>Practice with <span>Live Projects</span></h3>
                <p>Apply your learning to practical assignments and real-world projects that turn concepts into work you
                    can confidently explain.</p>
            </div>
        </div>
        <div class="timeline-item">
            <div class="circle">4</div>
            <div class="timeline-card">
                <h3>Grow through <span>Internship Experience</span></h3>
                <p>Collaborate with teams, follow professional workflows, communicate your ideas, and build verifiable
                    industry exposure.</p>
            </div>
        </div>
        <div class="timeline-item">
            <div class="circle">5</div>
            <div class="timeline-card">
                <h3>Shape Your <span>Portfolio</span></h3>
                <p>Present your strongest projects with a polished portfolio, resume, GitHub profile, or creative
                    showcase built around your goals.</p>
            </div>
        </div>
        <div class="timeline-item">
            <div class="circle">6</div>
            <div class="timeline-card">
                <h3>Prepare for Your <span>Career Launch</span></h3>
                <p>Get interview preparation, communication guidance, career counselling, and placement support as you
                    take your next step.</p>
            </div>
        </div>
    </section>

        <!-- internship experience -->
    <section class="nc-internship-section" id="nc-internship">
        <div class="container">
            <div class="nc-section-heading">
                <div>
                    <span class="nc-eyebrow">Applied experience</span>
                    <h2>Learn Today. <strong>Work Ready Tomorrow.</strong></h2>
                </div>
                <p>Build the habits, confidence, and practical experience employers look for before your first full-time
                    role.</p>
            </div>

            <div class="nc-internship-grid">
                <article class="nc-internship-card">
                    <i class="fa-solid fa-building-columns" aria-hidden="true"></i>
                    <div>
                        <h3>Real Company Projects</h3>
                        <p>Work on practical briefs that reflect the goals and constraints of real businesses.</p>
                    </div>
                </article>
                <article class="nc-internship-card">
                    <i class="fa-solid fa-people-group" aria-hidden="true"></i>
                    <div>
                        <h3>Team Collaboration</h3>
                        <p>Learn to share ownership, communicate clearly, and deliver work with a team.</p>
                    </div>
                </article>
                <article class="nc-internship-card">
                    <i class="fa-solid fa-headset" aria-hidden="true"></i>
                    <div>
                        <h3>Client Communication</h3>
                        <p>Practice presenting your work, receiving feedback, and improving your solutions.</p>
                    </div>
                </article>
                <article class="nc-internship-card">
                    <i class="fa-solid fa-arrows-spin" aria-hidden="true"></i>
                    <div>
                        <h3>Agile Workflow</h3>
                        <p>Experience sprints, stand-ups, task boards, and deadlines used by digital teams.</p>
                    </div>
                </article>
                <article class="nc-internship-card">
                    <i class="fa-solid fa-industry" aria-hidden="true"></i>
                    <div>
                        <h3>Industry Exposure</h3>
                        <p>Leave with meaningful project experience you can explain in interviews and your portfolio.
                        </p>
                    </div>
                </article>
                <article class="nc-internship-card">
                    <i class="fa-solid fa-certificate" aria-hidden="true"></i>
                    <div>
                        <h3>Internship Certificate</h3>
                        <p>Receive documentation of the skills and project work you completed with Netcoder.</p>
                    </div>
                </article>
            </div>
        </div>
    </section>

    <div class="container break" id="career-guidance-cta">
        <img src="{{ asset('images/query.png') }}" alt="Have any query">
        <div>
            <h2> Need Guidance for the Right Career Path?</h2>
            <p>Netcoder Technology helps students and professionals explore future-ready learning opportunities with
                expert guidance, practical training, and career-focused support. Connect with our team to learn about
                admissions, training programs, internships, and placement assistance designed for today’s digital
                industry.</p>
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

            <a href="{{ url('/Ethical-hacking-online') }}">
                <button class="btn color-btn px-5 py-3">Ethical Hacking</button>
            </a>

        </div>

    </div> -->


   
  
    <!--  join end  -->
    <!--  -->
    <!-- <div class="container break left" id="career-direction-cta">
        <img src="{{ asset('images/which-course.png') }}" alt="Need guidance for course or services">
        <div>
            <h2>Confused About the Right Career Direction?</h2>
            <p>
                Whether you want to start a career in technology, upgrade your digital skills, or explore professional IT training in Dharamshala, Netcoder Technology is here to guide you. Our team helps students and professionals choose the right learning path based on career goals, industry trends, and future opportunities.

            </p>
            <a href="{{ url('/contact') }}" class="white-btn">Talk to an Expert</a>
        </div>
    </div> -->
    <!--  -->
    <!-- service section -->
    <!-- Services Section -->
    <section class="nc-services-section">
        <div class="container">
            <div class="nc-services-heading">
                <h2><span>Professional IT & Digital Services</span> in Dharamshala</h2>
                <p>Beyond training, Netcoder Technology also works as a creative IT and digital solutions company in
                    Dharamshala, helping startups, businesses, and brands build a strong online presence. From website
                    development and UI/UX design to branding, social media management, content creation, and digital
                    marketing services, we provide modern digital solutions tailored for business growth and online
                    visibility.</p>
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
    <section class="nc-why-hub container" id="why-netcoder-heading">
        <div class="nc-why-hub-header">

            <h2>Why Choose Netcoder Technology?</h2>
            <p>At Netcoder Technology, we combine professional education with real-world innovation to help students,
                professionals, and businesses grow in today’s digital landscape. As a leading EdTech and IT solutions
                company in Dharamshala, Himachal Pradesh, we deliver practical learning and technology-driven growth
                that creates real career and business impact.</p>
            <div class="nc-why-hub-toggle" role="tablist" aria-label="Choose a Netcoder Technology focus area">
                <button class="nc-why-hub-toggle-btn is-active" type="button" role="tab" aria-selected="true"
                    aria-controls="nc-training-view" data-target="nc-training-view"><i
                        class="fa-solid fa-graduation-cap" aria-hidden="true"></i> Training & EdTech</button>
                <button class="nc-why-hub-toggle-btn" type="button" role="tab" aria-selected="false"
                    aria-controls="nc-services-view" data-target="nc-services-view"><i class="fa-solid fa-laptop-code"
                        aria-hidden="true"></i> IT & Digital Services</button>
            </div>
        </div>

        <div class="nc-why-hub-panel is-active" id="nc-training-view" role="tabpanel">
            <div class="nc-why-hub-panel-intro"><span>For Students & Professionals</span>
                <h3>Career-Oriented Skill Mastery</h3>
            </div>
            <div class="nc-why-hub-grid">
                <article class="nc-why-hub-card">
                    <div class="nc-why-hub-icon"><i class="fa-solid fa-chalkboard-user" aria-hidden="true"></i></div>
                    <h4>Expert Mentor-Led Learning</h4>
                    <p>Learn directly from industry developers, designers, and AI specialists with real project
                        exposure, modern workflows, and mentorship tailored to your pace.</p>
                    <ul>
                        <li><i class="fa-solid fa-circle-check" aria-hidden="true"></i> Live Developer Mentorship</li>
                        <li><i class="fa-solid fa-circle-check" aria-hidden="true"></i> Modern Tech Workflows</li>
                    </ul>
                </article>
                <article class="nc-why-hub-card is-highlight">
                    <div class="nc-why-hub-icon"><i class="fa-solid fa-code-branch" aria-hidden="true"></i></div>
                    <h4>Live Project Experience</h4>
                    <p>Go beyond theory with portfolio-ready applications, collaborative tasks, and practical challenges
                        that build confidence for real opportunities.</p>
                    <ul>
                        <li><i class="fa-solid fa-circle-check" aria-hidden="true"></i> Portfolio-Building Assignments
                        </li>
                        <li><i class="fa-solid fa-circle-check" aria-hidden="true"></i> Internship Opportunities</li>
                    </ul>
                </article>
                <article class="nc-why-hub-card">
                    <div class="nc-why-hub-icon"><i class="fa-solid fa-layer-group" aria-hidden="true"></i></div>
                    <h4>Next-Gen Domains</h4>
                    <p>Build relevant skills across Full Stack Development, Data Science & AI, Cyber Security, UI/UX
                        Design, Animation, and Digital Marketing.</p>
                    <ul>
                        <li><i class="fa-solid fa-circle-check" aria-hidden="true"></i> Placement Guidance & Resume Prep
                        </li>
                        <li><i class="fa-solid fa-circle-check" aria-hidden="true"></i> Flexible Schedule & Support</li>
                    </ul>
                </article>
            </div>
        </div>

        <div class="nc-why-hub-panel" id="nc-services-view" role="tabpanel" hidden>
            <div class="nc-why-hub-panel-intro"><span class="is-service">For Businesses & Startups</span>
                <h3>Scalable Digital Transformation</h3>
            </div>
            <div class="nc-why-hub-grid">
                <article class="nc-why-hub-card">
                    <div class="nc-why-hub-icon"><i class="fa-solid fa-chart-line" aria-hidden="true"></i></div>
                    <h4>Strategic Digital Growth</h4>
                    <p>Empower your brand through digital strategy, modern web architecture, robust branding, and
                        campaigns designed for measurable growth.</p>
                    <ul>
                        <li><i class="fa-solid fa-circle-check" aria-hidden="true"></i> Custom Website Solutions</li>
                        <li><i class="fa-solid fa-circle-check" aria-hidden="true"></i> Brand Identity Design</li>
                    </ul>
                </article>
                <article class="nc-why-hub-card is-highlight">
                    <div class="nc-why-hub-icon"><i class="fa-solid fa-cubes-stacked" aria-hidden="true"></i></div>
                    <h4>Enterprise-Grade Technology</h4>
                    <p>We craft scalable web apps, software systems, and mobile interfaces focused on security, speed,
                        and seamless user experience.</p>
                    <ul>
                        <li><i class="fa-solid fa-circle-check" aria-hidden="true"></i> High-Performance Web Apps</li>
                        <li><i class="fa-solid fa-circle-check" aria-hidden="true"></i> Modern UI/UX Architecture</li>
                    </ul>
                </article>
                <article class="nc-why-hub-card">
                    <div class="nc-why-hub-icon"><i class="fa-solid fa-handshake-angle" aria-hidden="true"></i></div>
                    <h4>End-to-End Business Support</h4>
                    <p>From launching a brand to upgrading legacy systems, get continuous technology consultation,
                        optimization, and growth support.</p>
                    <ul>
                        <li><i class="fa-solid fa-circle-check" aria-hidden="true"></i> Long-Term Tech Partnership</li>
                        <li><i class="fa-solid fa-circle-check" aria-hidden="true"></i> Dedicated IT Support</li>
                    </ul>
                </article>
            </div>
        </div>
    </section>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const hub = document.querySelector('.nc-why-hub');
            if (!hub) return;
            const buttons = hub.querySelectorAll('.nc-why-hub-toggle-btn');
            const panels = hub.querySelectorAll('.nc-why-hub-panel');
            buttons.forEach(function (button) {
                button.addEventListener('click', function () {
                    const target = button.dataset.target;
                    buttons.forEach(function (entry) {
                        const active = entry === button;
                        entry.classList.toggle('is-active', active);
                        entry.setAttribute('aria-selected', active ? 'true' : 'false');
                    });
                    panels.forEach(function (panel) {
                        const active = panel.id === target;
                        panel.classList.toggle('is-active', active);
                        panel.hidden = !active;
                    });
                });
            });
        });
    </script>
    <!-- why choose us end -->



   

    <!-- FAQs -->
    <div class="accordion container">
        <div class="headings">
            <h2>Frequently Asked <span>Questions</span></h2>
            <small>
                Find answers to common questions about Netcoder Technology, our professional IT training programs,
                digital learning approach, placement support, and career-focused opportunities in today’s
                technology-driven industry.
            </small>
        </div>

        <div class="accordion-item">
            <div class="accordion-header active">
                <h5>What Makes Netcoder Different?</h5>
            </div>
            <div class="accordion-content show">
                <p>
                    Netcoder Technology focuses on practical learning, industry-oriented training, and real-world
                    project experience. Our programs are designed to help students and professionals build job-ready
                    skills that match current digital industry requirements.
                </p>
            </div>
        </div>

        <div class="accordion-item">
            <div class="accordion-header">
                <h5>Does Netcoder Provide Placement Support?</h5>
            </div>
            <div class="accordion-content">
                <p>
                    Yes, we provide career guidance, portfolio development support, interview preparation, and
                    placement assistance to help learners explore better opportunities in the IT and digital industry.
                </p>
            </div>
        </div>

        <div class="accordion-item">
            <div class="accordion-header">
                <h5>Which Programs Does Netcoder Offer?</h5>
            </div>
            <div class="accordion-content">
                <p>
                    We offer training in Data Science & AI, Data Analytics, Cyber Security, Full Stack Development,
                    Python, Digital Marketing, UI/UX Design, Graphic Design, Animation, AutoCAD, and Content Creation.
                </p>
            </div>
        </div>

        <div class="accordion-item">
            <div class="accordion-header">
                <h5>Does Netcoder Offer Business Services?</h5>
            </div>
            <div class="accordion-content">
                <p>
                    Yes, apart from training, we provide professional IT and digital solutions including website
                    development, branding, UI/UX design, social media management, content creation, and digital
                    marketing services for startups and businesses.
                </p>
            </div>
        </div>

        <div class="accordion-item">
            <div class="accordion-header">
                <h5>Who Can Join Netcoder’s Programs?</h5>
            </div>
            <div class="accordion-content">
                <p>
                    Our programs are suitable for students, graduates, working professionals, freelancers,
                    entrepreneurs, and anyone looking to build technical, creative, or digital skills for career
                    growth or business development.
                </p>
            </div>
        </div>

        <!-- New FAQ 1 -->
        <div class="accordion-item">
            <div class="accordion-header">
                <h5>Do I Need Prior Technical Knowledge to Join?</h5>
            </div>
            <div class="accordion-content">
                <p>
                    No. Many of our beginner-level programs are designed for students and freshers with no prior
                    technical background. Our trainers guide learners from fundamentals to advanced concepts through
                    structured learning paths.
                </p>
            </div>
        </div>

        <!-- New FAQ 2 -->
        <div class="accordion-item">
            <div class="accordion-header">
                <h5>Are Classes Available Online and Offline?</h5>
            </div>
            <div class="accordion-content">
                <p>
                    Yes, Netcoder Technology offers both online and classroom-based training programs, allowing
                    learners to choose the mode that best fits their schedule, location, and learning preferences.
                </p>
            </div>
        </div>

        <!-- New FAQ 3 -->
        <div class="accordion-item">
            <div class="accordion-header">
                <h5>Will I Work on Live Projects During Training?</h5>
            </div>
            <div class="accordion-content">
                <p>
                    Absolutely. We emphasize hands-on learning through live projects, practical assignments,
                    case studies, and portfolio-building activities that help learners gain real industry exposure.
                </p>
            </div>
        </div>

        <!-- New FAQ 4 -->
        <div class="accordion-item">
            <div class="accordion-header">
                <h5>Do You Provide Certificates After Course Completion?</h5>
            </div>
            <div class="accordion-content">
                <p>
                    Yes, learners receive a course completion certificate after successfully finishing their training,
                    projects, and assessments, helping strengthen their professional profile and career opportunities.
                </p>
            </div>
        </div>

        <!-- New FAQ 5 -->
        <div class="accordion-item">
            <div class="accordion-header">
                <h5>How Can I Enroll in a Course at Netcoder?</h5>
            </div>
            <div class="accordion-content">
                <p>
                    You can enroll by contacting our team through the website, visiting our training center, or
                    submitting an inquiry form. Our counselors will help you choose the right program based on your
                    career goals and interests.
                </p>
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
                <a href="{{ url('/typography-blog') }}">
                    <h5>How can typography be used effectively in branding and social media graphics?</h5>
                </a>
                <div>
                    <small>#Graphic Designing</small> <small>#Web Designing</small> <small>#UX & UI Designing</small>
                </div>
            </div>
            <!--  -->
            <div class="blog-card">
                <img src="{{ asset('images/trends.png') }}" alt>
                <a href="{{ url('/graphics-trend-blog') }}">
                    <h5>Top Graphic Design Trends to Watch in 2025</h5>
                </a>
                <div>
                    <small>#Graphic Designing</small> <small>#2025 trending</small> <small>#UX & UI Designing</small>
                </div>
            </div>
            <!--  -->
            <div class="blog-card">
                <img src="{{ asset('images/web-blog.png') }}" alt>
                <a href="{{ url('/web-dev-blog') }}">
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
                    <div class="info-icon" style="background:#fff3e0;"><i class="fa-regular fa-clock"
                            style="color: #ff9800;"></i></div>
                    <div>
                        <div class="info-label">Slot</div>
                        <div class="info-value" id="successSlotText"></div>
                    </div>
                </div>
                <div class="info-row">
                    <div class="info-icon" style="background:#e8f5e9;"><i class="fa-regular fa-calendar-check"
                            style="color: #4CAF50;"></i></div>
                    <div>
                        <div class="info-label">Date</div>
                        <div class="info-value" id="successDateText"></div>
                    </div>
                </div>
                <div class="info-row">
                    <div class="info-icon" style="background:#e3f2fd;"><i class="fa-solid fa-phone-volume"
                            style="color: #2196F3;"></i></div>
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
    <!-- side menu overlay backdrop -->
    <div class="side-overlay" id="sideOverlay" aria-hidden="true"></div>

    <!-- MAIN CONTENT (SPA CONTAINER) -->
    <main id="spa-container" class="spa-page-container">
        @yield('content')
    </main>

    <!-- footer -->
    <footer>
        <div class="container">
            <div class="newsletter">
                <h2><span>Keep Up With Our Latest Updates</span></h2>
                <p>Stay connected with our latest news and updates. Be the first to know about new courses, exclusive offers, and exciting announcements by subscribing to our newsletter.</p>
                <form action="#">
                    <input type="email" name="newsletter" id="newsletter" placeholder="Email Address">
                    <input type="submit" value="Subscribe">
                </form>
            </div>
            
            <!-- footer quick links -->
            <div class="foot-links">
                <ul>
                    <li><h5>Quick Links</h5></li>
                    <li><a href="{{ url('/') }}">Home</a></li>
                    <li><a href="{{ url('/gallery') }}">Gallery</a></li>
                    <li><a href="{{ url('/career') }}">Career</a></li>
                    <li><a href="{{ url('/privacy-policy') }}">Privacy & Policy</a></li>
                </ul>
                <ul>
                    <li><h5>Top Courses</h5></li>
                    <li><a href="{{ url('/fullstack-web-development') }}">Full Stack Development</a></li>
                    <li><a href="{{ url('/graphic-and-web-designing') }}">Graphics & Web Designing</a></li>
                    <li><a href="{{ url('/mern-stack') }}">MERN Stack</a></li>
                    <li><a href="{{ url('/mean-stack') }}">MEAN Stack</a></li>
                    <li><a href="{{ url('/software-engineering') }}">Python Course</a></li>
                </ul>
                <ul>
                    <li><h5>Features</h5></li>
                    <li><a href="{{ url('/foundation-graphic') }}">Graphic Designing</a></li>
                    <li><a href="{{ url('/animation') }}">Animation</a></li>
                    <li><a href="{{ url('/ui-ux') }}">UI & UX Design</a></li>
                    <li><a href="{{ url('/digital-marketing') }}">Digital Marketing</a></li>
                    <li><a href="{{ url('/digital-content-creator') }}">Content Creation</a></li>
                </ul>
                <ul>
                    <li><h5>Professional Training</h5></li>
                    <li><a href="{{ url('/data-science-machine-learning') }}">Data Science & Machine Learning</a></li>
                    <li><a href="{{ url('/business-analytics') }}">Data Science & Business Analytics</a></li>
                    <li><a href="{{ url('/system-design') }}">System Design & Operating System</a></li>
                    <li><a href="{{ url('/cyber-security') }}">Cyber Security</a></li>
                    <li><a href="{{ url('/ethical-hacking') }}">Ethical Hacking</a></li>
                </ul>
            </div>
        </div>
        <div class="copyright">
            <div class="container">
                <p>Copyright &copy;2026 All rights reserved by &hearts; <a href="{{ url('/') }}">Netcoder Technology</a></p>
                <div class="social-icons">
                    <a href="https://www.facebook.com/netcodertechnology/" target="_blank">
                        <svg width="20" height="20" viewBox="0 0 64 64" xmlns="http://www.w3.org/2000/svg">
                            <path d="M36.2008 63.8002H28.4008C26.4008 63.8002 24.8008 62.1002 24.8008 60.0002V36.2002H18.4008C16.4008 36.2002 14.8008 34.5002 14.8008 32.4002V25.5002C14.8008 23.4002 16.4008 21.7002 18.4008 21.7002H24.6008V15.4002C24.6008 6.30019 30.0008 0.200195 38.0008 0.200195H44.0008C46.0008 0.200195 47.6008 1.9002 47.6008 4.0002V12.1002C47.6008 14.2002 46.0008 15.9002 44.0008 15.9002H39.9008C39.8008 15.9002 39.8008 15.9002 39.7008 15.9002C39.7008 16.0002 39.7008 16.1002 39.7008 16.2002V21.6002H45.4008C46.6008 21.7002 47.6008 22.2002 48.3008 23.0002C49.0008 23.9002 49.3008 25.1002 49.1008 26.2002L47.9008 33.0002C47.7008 34.8002 46.2008 36.1002 44.3008 36.1002H39.7008V60.0002C39.7008 62.0002 38.1008 63.8002 36.2008 63.8002ZM26.5008 32.7002C27.5008 32.7002 28.3008 33.5002 28.3008 34.5002V60.0002C28.3008 60.2002 28.4008 60.3002 28.4008 60.3002H36.2008C36.2008 60.3002 36.3008 60.2002 36.3008 60.0002V34.3002C36.3008 33.3002 37.1008 32.5002 38.1008 32.5002H44.4008C44.4008 32.5002 44.5008 32.5002 44.5008 32.4002V32.3002L45.7008 25.6002C45.7008 25.4002 45.7008 25.3002 45.6008 25.2002C45.6008 25.2002 45.5008 25.1002 45.4008 25.1002H38.0008C37.0008 25.1002 36.2008 24.3002 36.2008 23.3002V16.2002C36.2008 14.4002 36.5008 12.4002 39.9008 12.4002H44.0008C44.0008 12.4002 44.1008 12.3002 44.1008 12.1002V4.1002C44.1008 3.9002 44.0008 3.8002 44.0008 3.8002H38.1008C32.1008 3.8002 28.2008 8.4002 28.2008 15.5002V23.6002C28.2008 24.6002 27.4008 25.4002 26.4008 25.4002H18.4008C18.4008 25.4002 18.3008 25.5002 18.3008 25.7002V32.6002C18.3008 32.8002 18.4008 32.9002 18.4008 32.9002L26.5008 32.7002Z" fill="#ff5532" />
                        </svg>
                    </a>
                    <a href="https://www.instagram.com/netcodertechnology/" target="_blank">
                        <svg width="20" height="20" viewBox="0 0 64 64" xmlns="http://www.w3.org/2000/svg">
                            <path d="M32.0016 17.5996C24.1016 17.5996 17.6016 23.9996 17.6016 31.9996C17.6016 39.8996 24.0016 46.3996 32.0016 46.3996C39.9016 46.3996 46.3016 39.9996 46.3016 31.9996C46.3016 24.0996 39.9016 17.5996 32.0016 17.5996ZM32.0016 41.8996C26.6016 41.8996 22.1016 37.4996 22.1016 31.9996C22.1016 26.5996 26.5016 22.0996 32.0016 22.0996C37.4016 22.0996 41.8016 26.4996 41.8016 31.9996C41.8016 37.3996 37.4016 41.8996 32.0016 41.8996Z" fill="#ff5532" />
                            <path d="M47 11.5996C45 11.5996 43.5 13.1996 43.5 15.0996C43.5 16.9996 45.1 18.5996 47 18.5996C48.9 18.5996 50.5 16.9996 50.5 15.0996C50.5 13.1996 49 11.5996 47 11.5996Z" fill="#ff5532" />
                            <path d="M46.9008 1.7998H17.1008C8.60078 1.7998 1.80078 8.5998 1.80078 17.0998V46.9998C1.80078 55.3998 8.70078 62.2998 17.1008 62.2998H47.0008C55.4008 62.2998 62.3008 55.3998 62.3008 46.9998V17.0998C62.3008 8.5998 55.4008 1.7998 46.9008 1.7998ZM57.8008 46.8998C57.8008 52.8998 53.0008 57.6998 47.0008 57.6998H17.1008C11.1008 57.6998 6.30078 52.8998 6.30078 46.8998V17.0998C6.30078 11.0998 11.2008 6.2998 17.1008 6.2998H46.9008C52.9008 6.2998 57.7008 11.1998 57.7008 17.0998V46.8998H57.8008Z" fill="#ff5532" />
                        </svg>
                    </a>
                    <a href="https://www.youtube.com/@netcodertechnology" target="_blank">
                        <svg width="22" height="16" viewBox="0 0 22 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M1 8.14286C1 6.73619 1.06762 5.40952 1.15619 4.29714C1.28952 2.61714 2.62095 1.32571 4.3019 1.20857C5.91714 1.09524 8.12381 1 11 1C13.8762 1 16.0829 1.09524 17.6981 1.20857C19.379 1.32571 20.7105 2.6181 20.8438 4.29714C20.9324 5.41048 21 6.73524 21 8.14286C21 9.6 20.9276 10.9705 20.8343 12.1076C20.7772 12.8843 20.4401 13.6139 19.8854 14.1606C19.3308 14.7074 18.5965 15.0341 17.819 15.08C16.1876 15.1914 13.9048 15.2857 11 15.2857C8.09524 15.2857 5.81238 15.1914 4.18095 15.08C3.40351 15.0341 2.66919 14.7074 2.11457 14.1606C1.55994 13.6139 1.22276 12.8843 1.16571 12.1076C1.05716 10.7888 1.00188 9.46614 1 8.14286Z" stroke="#ff5532" stroke-linejoin="round" />
                            <path d="M9.0957 10.9994V5.28516L14.3338 8.1423L9.0957 10.9994Z" stroke="#ff5532" stroke-linejoin="round" />
                        </svg>
                    </a>
                </div>
            </div>
        </div>
    </footer>

    @include('partials.demo-modal')

    <!-- Firebase & Custom scripts -->
    <!-- Firebase SDKs: sync to guarantee ready before inline init below -->
    <script src="https://www.gstatic.com/firebasejs/8.10.1/firebase-app.js"></script>
    <script src="https://www.gstatic.com/firebasejs/8.10.1/firebase-auth.js"></script>
    <script src="https://www.gstatic.com/firebasejs/8.10.1/firebase-firestore.js"></script>
    <script>
        // Initialize Firebase — runs immediately after SDK load, before any deferred scripts
        if (typeof firebase !== 'undefined' && !firebase.apps.length) {
            firebase.initializeApp({
                apiKey: "AIzaSyBGHd5l5nLwqsK3tqZwZrfFkrsvQyxW6rk",
                authDomain: "demoform-netcoder-website.firebaseapp.com",
                projectId: "demoform-netcoder-website",
                storageBucket: "demoform-netcoder-website.firebasestorage.app",
                messagingSenderId: "755574278305",
                appId: "1:755574278305:web:d44565fdf35cc62202c8e0",
                measurementId: "G-BWFCRTJWQG"
            });
        }
    </script>
    <!-- Swiper: sync so it's ready when deferred scripts initialize swipers -->
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

    <!-- Core Application Scripts: loaded in order before page-specific scripts -->
    <script src="{{ asset('js/DemoClass.js') }}"></script>
    <script src="{{ asset('js/main.js') }}"></script>
    <script src="{{ asset('js/new.js') }}"></script>

    @yield('scripts')
</body>
</html>
