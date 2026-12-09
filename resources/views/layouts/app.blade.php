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
    <link rel="stylesheet" href="{{ asset('css/style.css') }}?v={{ file_exists(public_path('css/style.css')) ? filemtime(public_path('css/style.css')) : '1' }}">
    <link rel="stylesheet" href="{{ asset('css/blog.css') }}">
    <style>
        /* Keep the primary header navigation text-only; icons remain available in page content. */
        .main-header .menu-link > i,
        .main-header .side-title > i {
            display: none;
        }

        /* Mobile sidebar header with brand logo & close button */
        .side-menu-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
            padding-bottom: 16px;
            margin-bottom: 14px;
            border-bottom: 1px solid #f1f5f9;
        }
        .side-menu-logo {
            display: inline-flex;
            align-items: center;
            text-decoration: none;
        }
        .side-menu-logo img {
            height: 46px;
            width: auto;
            max-width: 160px;
            object-fit: contain;
            display: block;
        }
        .side-menu-header .close-icon {
            position: static;
            font-size: 18px;
            width: 36px;
            height: 36px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            background: #f8fafc;
            color: #475569;
            border: 1px solid #e2e8f0;
            padding: 0;
            cursor: pointer;
            transition: all 0.25s ease;
        }
        .side-menu-header .close-icon:hover {
            background: var(--first-color, #ff5532);
            color: #ffffff;
            border-color: var(--first-color, #ff5532);
            transform: rotate(90deg);
        }
        .side-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100vw;
            height: 100vh;
            background: rgba(15, 23, 42, 0.45);
            backdrop-filter: blur(2px);
            opacity: 0;
            visibility: hidden;
            transition: opacity 0.3s ease, visibility 0.3s ease;
            z-index: 998;
        }
        .side-overlay.active {
            opacity: 1;
            visibility: visible;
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
    <script defer src="https://kit.fontawesome.com/d77f9101f7.js" crossorigin="anonymous"></script>

    <!-- EmailJS -->
    <script defer type="text/javascript" src="https://cdn.jsdelivr.net/npm/@emailjs/browser@4/dist/email.min.js"></script>
    <script type="text/javascript">
        (function () {
            function initializeEmailJS() {
                if (!window.emailjs || typeof window.emailjs.init !== 'function') return;
                window.emailjs.init({ publicKey: "arbtZPAg8iH0kJRCt" });
            }
            if (document.readyState === 'loading') {
                document.addEventListener('DOMContentLoaded', initializeEmailJS, { once: true });
            } else {
                initializeEmailJS();
            }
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
        !function(f,b,e,v,n,t,s)
        {if(f.fbq)return;n=f.fbq=function(){n.callMethod?
        n.callMethod.apply(n,arguments):n.queue.push(arguments)};
        if(!f._fbq)f._fbq=n;n.push=n;n.loaded=!0;n.version='2.0';
        n.queue=[];t=b.createElement(e);t.async=!0;
        t.src=v;s=b.getElementsByTagName(e)[0];
        s.parentNode.insertBefore(t,s)}(window, document,'script',
        'https://connect.facebook.net/en_US/fbevents.js');
        fbq('init', '3468135446837756');
        fbq('track', 'PageView');
    </script>
    <noscript><img height="1" width="1" alt="" style="display:none"
        src="https://www.facebook.com/tr?id=3468135446837756&ev=PageView&noscript=1"
    /></noscript>
    <!-- End Meta Pixel Code -->
    <!-- Website tracking -->
    <script>
    window.AisensyConfig = { baseUrl: 'https://backend.aisensy.com' };
    !function(a,i,s,e){a.Aisensy=a.Aisensy||{q:[],init:function(){this.q.push(['init'].concat([].slice.call(arguments)))},track:function(){this.q.push(['track'].concat([].slice.call(arguments)))}};
    var d=i.createElement(s);d.async=1;d.src=e;var f=i.getElementsByTagName(s)[0];f.parentNode.insertBefore(d,f);
    }(window,document,'script','https://d1fviw7lxswn81.cloudfront.net/system/aisensy.min.js');
    Aisensy.init('SIG-Pfve4Ixf2Z');
    </script>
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
                    <img height="1129" width="2534" src="{{ asset('images/logo.webp') }}" alt="Netcoder Technology">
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
                                <a href="{{ url('/ethical-hacking-online') }}">Ethical Hacking</a>
                            </div>

                        </div>
                    </div>
                </div>

                <a href="{{ url('/services') }}" class="menu-link">Services</a>
                <a href="{{ url('/blog') }}" class="menu-link">Blog</a>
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

        <!-- Side Menu Header (Logo & Close) -->
        <div class="side-menu-header">
            <a href="{{ url('/') }}" class="side-menu-logo" title="Netcoder Technology">
                <img height="1129" width="2534" src="{{ asset('images/logo.webp') }}" alt="Netcoder Technology" loading="lazy" decoding="async">
            </a>
            <div class="close-icon" id="closeMenu" aria-label="Close Menu">✕</div>
        </div>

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
            <a href="{{ url('/services') }}" class="mobile-only-link">Services</a>
            <a href="{{ url('/industrial-training') }}">Industrial Training</a>

            <a href="{{ url('/gallery') }}">Gallery</a>
            <a href="{{ url('/blog') }}">Blog</a>
            <a href="{{ url('/career') }}">Career</a>

            <a href="{{ url('/contact') }}">Contact</a>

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
    <!-- Deferred loading keeps Swiper off the HTML parser's blocking path. -->
    <script defer src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

    <!-- Core Application Scripts: loaded in order before page-specific scripts -->
    <script src="{{ asset('js/DemoClass.js') }}?v={{ file_exists(public_path('js/DemoClass.js')) ? filemtime(public_path('js/DemoClass.js')) : '20260930' }}"></script>
    <script src="{{ asset('js/main.js') }}?v={{ file_exists(public_path('js/main.js')) ? filemtime(public_path('js/main.js')) : '20260930' }}"></script>
    <script src="{{ asset('js/new.js') }}?v={{ file_exists(public_path('js/new.js')) ? filemtime(public_path('js/new.js')) : '20260930' }}"></script>

    @yield('scripts')

    {{-- Shared Firebase OTP gate for public forms that do not already verify phones. --}}
    @include('partials.firebase-otp-modal')
    <script src="{{ asset('js/public-form-otp.js') }}?v={{ file_exists(public_path('js/public-form-otp.js')) ? filemtime(public_path('js/public-form-otp.js')) : '1' }}"></script>
</body>
</html>
