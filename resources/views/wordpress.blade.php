@extends('layouts.app')

@section('title', 'WordPress Course in Dharamshala | WordPress Training')
@section('meta_description', 'Netcoder Technology is a leading training institute.')
@section('canonical')
    <link rel="canonical" href="https://www.netcoder.in/wordpress/">
@endsection

@section('schema')
<script type="application/ld+json">
@verbatim
{
  "@context": "https://schema.org",
  "@type": "Course",
  "name": "WordPress Development Training Program",
  "description": "Professional training covering WordPress Installation, Elementor, Theme Customization, Plugin Management, Responsive Website Design, Blog Creation, SEO Basics, and Business Website Development.",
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
  "@type": "FAQPage",
  "mainEntity": [

    {
      "@type": "Question",
      "name": "Is WordPress Good For Beginners In Website Development?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Yes. WordPress is beginner-friendly and allows learners to create professional websites, blogs, and business websites without advanced coding knowledge."
      }
    },

    {
      "@type": "Question",
      "name": "Will I Learn Elementor & Theme Customization?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Absolutely. Students learn Elementor page building, theme customization, responsive layouts, plugin management, and modern website design workflows."
      }
    },

    {
      "@type": "Question",
      "name": "Can I Build Business Websites After Completing This Course?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Yes. The training helps students create portfolio websites, company websites, blogs, landing pages, and dynamic business websites using WordPress."
      }
    },

    {
      "@type": "Question",
      "name": "Is WordPress Useful For Freelancing & Online Work?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Yes. WordPress development is highly popular in freelancing, website management, blogging, and small business website creation services."
      }
    },

    {
      "@type": "Question",
      "name": "What Career Opportunities Are Available After WordPress Training?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "After completing the course, learners can explore opportunities in WordPress Development, Website Management, Freelancing, Blogging, Digital Marketing Support, and Website Design Services."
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
     "name": "WordPress Course",
     "item": "https://www.netcoder.in/wordpress.html"
   }
 ]
}
@endverbatim
</script>
@endsection


@section('content')
<div class="course-single container">
        <div>
            <img src="{{ asset('images/') }}/wordpress.png" alt="Wordpress">
        </div>
        <div>
            <h2><span>Professional WordPress Development Training</span></h2>
            <p>WordPress powers millions of modern websites and is one of the most popular platforms for website development and blogging. Netcoder Technology’s WordPress Course in Dharamshala is designed for students, freelancers, entrepreneurs, and beginners who want practical website creation skills without advanced coding.<br>

The training covers <strong>WordPress Installation, Elementor, Theme Customization, Plugin Management, Responsive Website Design, Blog Creation, SEO Basics, and Business Website Development</strong> through practical assignments and live projects. Students gain hands-on experience building professional websites using real-world WordPress workflows.
<br>
Netcoder Technology’s WordPress Training in Himachal Pradesh helps learners build practical website development skills for opportunities in freelancing, blogging, website management, digital marketing support, and online business services.
            </p>
            <a href="#"onclick="openBox()" class="color-btn">Book Demo class</a>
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
                        <h4>Introduction to WordPress</h4>
                        <small>The fundamentals of WordPress are covered in weeks one and two, along with an outline of its ecosystem and the distinctions between WordPress.com and WordPress.org. Students gain knowledge of installing and configuring WordPress websites, utilizing the WordPress Dashboard, and handling posts, pages, media, and site settings.</small>
                    </div>
                </li>
                <!--  -->
                <li>
                    <h4>2.</h4>
                    <div>
                        <h4>Content Creation and Management</h4>
                        <small>Creating and managing content is the main focus of weeks three and four. This includes organizing and writing pages and posts, applying tags and categories, and handling media files. Additionally, advanced content techniques are covered in class, including working with custom fields and metadata, building custom post types and taxonomies, and using both the Classic Editor and the Block Editor (Gutenberg).</small>
                    </div>
                </li>
                <!--  -->
                <li>
                    <h4>3.</h4>
                    <div>
                        <h4>Themes and Design</h4>
                        <small>WordPress themes are introduced in weeks five and six, along with information on how to install them and customize them using the Customizer and theme options. After that, students dive into more complex theme customization, which includes using page builders like Elementor and WPBakery, creating and editing child themes, and modifying templates and layouts.</small>
                    </div>
                </li>
                <!--  -->
                <li>
                    <h4>4.</h4>
                    <div>
                        <h4>Plugins and Functionality</h4>
                        <small>The seventh and eighth weeks are devoted to the installation, configuration, and addition of features for backups, security, and search engine optimization of essential plugins. Additionally, students study advanced plugin usage, including the fundamentals of custom plugin development, integrating third-party services and APIs, and performance-enhancing plugin optimization.</small>
                    </div>
                </li>
                <!--  -->
                <li>
                    <h4>5.</h4>
                    <div>
                        <h4>Site Management and Optimization</h4>
                        <small>Essential site management and security procedures, such as routine updates, backups, and user permissions, are covered in weeks nine and ten. Following their education in best practices for WordPress site security, students concentrate on performance optimization, increasing site speed through the use of CDNs, caching solutions, and database and image optimization.</small>
                    </div>
                </li>
                <!--  -->
                <li>
                    <h4>6.</h4>
                    <div>
                        <h4>E-Commerce and Advanced Features</h4>
                        <small>WooCommerce is introduced in weeks eleven and twelve, along with topics on product, order, and customer setup, configuration, and management. Next, students investigate more complex e-commerce functionalities, such as incorporating shipping choices, payment gateway integration, and membership and subscription extension use.</small>
                    </div>
                </li>
                <!--  -->
                <li>
                    <h4>7.</h4>
                    <div>
                        <h4>SEO and Analytics</h4>
                        <small>WordPress SEO fundamentals are covered in weeks thirteen and fourteen. These topics include on-page optimization, utilizing SEO plugins like Yoast SEO, and comprehending best practices. The next step is for students to learn how to integrate Google Analytics, monitor user behavior and site performance, and analyze data to produce informative reports.</small>
                    </div>
                </li>
                <!--  -->
                <li>
                    <h4>8.</h4>
                    <div>
                        <h4>Project and Portfolio Development</h4>
                        <small>The fifteenth and sixteenth weeks are devoted to developing a comprehensive WordPress project, which includes organizing, putting features into place, testing, and debugging. After that, they develop a website for their professional portfolio, defend and present their work, and get ready for internships and other real-world applications.</small>
                    </div>
                </li>
                <!--  -->
                <!-- <li>
                    <h4>9.</h4>
                    <div>
                        <h4>Iconography</h4>
                        <small>
                            Iconography is the study or use of symbols and icons to convey meaning, often in the context of visual communication, art, or design.
                        </small>
                    </div>
                </li> -->
                <!--  -->
                <!-- <li>
                    <h4>10.</h4>
                    <div>
                        <h4>Moodboard</h4>
                        <small>
                            A moodboard is a visual collage or collection of images, text, and other elements that represent the desired mood, style, or aesthetic for a project. 
                        </small>
                    </div>
                </li> -->
                <!--  -->
                <!-- <li>
                    <h4>11.</h4>
                    <div>
                        <h4>Designing For Mobile</h4>
                        <small>
                            Designing for mobile involves creating digital interfaces and experiences specifically tailored to smartphones and tablets. It reqUIres consideration of factors such as small screen sizes, touch-based interaction, and varied device capabilities. Mobile design focuses on optimizing user interfaces for efficient navigation, readability, and usability on mobile devices. 
                        </small>
                    </div>
                </li> -->
                <!--  -->
                <!-- <li>
                    <h4>12.</h4>
                    <div>
                        <h4>Grid System</h4>
                        <small>
                            A grid system in UI/UX design is a structured layout framework consisting of vertical and horizontal lines used to organize content and elements on a screen. It helps designers achieve consistency, balance, and alignment in their designs, making it easier for users to navigate and understand the interface.
                        </small>
                    </div>
                </li> -->
                <!--  -->
                <!-- <li>
                    <h4>13.</h4>
                    <div>
                        <h4>Starting With Design</h4>
                        <small>
                            "Starting with design" in UI/UX involves the initial stages of creating digital products or experiences, where designers begin by defining goals, understanding user needs, and conceptualizing design concepts.
                           
                        </small>
                    </div>
                </li> -->
                <!--  -->
                <!-- <li>
                    <h4>14.</h4>
                    <div>
                        <h4>Android & iOS guidelines</h4>
                        <small>
                            Android and iOS gUIdelines are sets of design principles, standards, and best practices provided by Google and Apple respectively for developers and designers creating apps for their respective platforms.
                           
                        </small>
                    </div>
                </li> -->
                <!--  -->
                <!-- <li>
                    <h4>15.</h4>
                    <div>
                        <h4>Latest Design Trends</h4>
                        <small>
                            The latest design trends in UI/UX encompass emerging approaches, styles, and techniques that shape the visual and experiential aspects of digital products. These trends often include elements such as minimalism, neumorphism, dark mode, immersive experiences, micro-interactions, and personalized user interfaces, among others.
                           
                        </small>
                    </div> -->
                </li>
                <!--  -->
                


            </ul>
                 <!-- brochure form -->
              <div class="brochure-form">
                <div class="form">
                    <h4>Eligibility</h4>
                    <p>12th , Equivalent and above</p>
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
            </div>
        </div>
    </div>
    <!--  -->
        <!-- Recomended courses  -->
    <section class="courses-moving container">
        <h2 class="recommendedcourses-heading">Recommended <span>courses</span></h2>
        <!-- TOP ROW -->
        <div class="course-track track-left">

            <div class="course-row">

                <a href="{{ url('/foundation-graphic') }}" class="color-btn">Graphic Designing</a>
                <a href="{{ url('/web-designing') }}" class="color-btn">Web Designing</a>
                <a href="{{ url('/ui-ux') }}" class="color-btn">UI & UX Design</a>
                <a href="{{ url('/animation') }}" class="color-btn">2D / 3D Animation</a>
                <a href="{{ url('/motion-graphics') }}" class="color-btn">Motion Graphics</a>
                <a href="{{ url('/graphic-and-web-designing') }}" class="color-btn">Graphics & Web Designing</a>
                <a href="{{ url('/digital-content-creator') }}" class="color-btn">Digital Content Creator</a>
                <a href="{{ url('/autocad') }}" class="color-btn">Auto CAD</a>
                <a href="{{ url('/web-development') }}" class="color-btn">Web Development</a>
                <a href="{{ url('/fullstack-web-development') }}" class="color-btn">Full Stack Development</a>
            </div>

            <div class="course-row">
                <a href="{{ url('/foundation-graphic') }}" class="color-btn">Graphic Designing</a>
                <a href="{{ url('/web-designing') }}" class="color-btn">Web Designing</a>
                <a href="{{ url('/ui-ux') }}" class="color-btn">UI & UX Design</a>
                <a href="{{ url('/animation') }}" class="color-btn">2D / 3D Animation</a>
                <a href="{{ url('/motion-graphics') }}" class="color-btn">Motion Graphics</a>
                <a href="{{ url('/graphic-and-web-designing') }}" class="color-btn">Graphics & Web Designing</a>
                <a href="{{ url('/digital-content-creator') }}" class="color-btn">Digital Content Creator</a>
                <a href="{{ url('/autocad') }}" class="color-btn">Auto CAD</a>
                <a href="{{ url('/web-development') }}" class="color-btn">Web Development</a>
                <a href="{{ url('/fullstack-web-development') }}" class="color-btn">Full Stack Development</a>
            </div>

        </div>


        <!-- CENTER ROW -->
        <div class="course-track track-right">

            <div class="course-row">
                <a href="{{ url('/mern-stack') }}" class="color-btn">MERN Stack</a>
                <a href="{{ url('/mean-stack') }}" class="color-btn">MEAN Stack</a>
                <a href="{{ url('/php-training') }}" class="color-btn">PHP Training</a>
                <a href="{{ url('/wordpress') }}" class="color-btn">WordPress</a>
                <a href="{{ url('/digital-marketing') }}" class="color-btn">Digital Marketing</a>
                <a href="{{ url('/social-media-marketing') }}" class="color-btn">Social Media Marketing</a>
                <a href="{{ url('/seo-course') }}" class="color-btn">SEO Course</a>
                <a href="{{ url('/business-analytics') }}" class="color-btn">Data Science</a>
                <a href="{{ url('/data-science-machine-learning') }}" class="color-btn">Machine Learning</a>
                <a href="{{ url('/cyber-security') }}" class="color-btn">Cyber Security</a>
            </div>

            <div class="course-row">
                <a href="{{ url('/mern-stack') }}" class="color-btn">MERN Stack</a>
                <a href="{{ url('/mean-stack') }}" class="color-btn">MEAN Stack</a>
                <a href="{{ url('/php-training') }}" class="color-btn">PHP Training</a>
                <a href="{{ url('/wordpress') }}" class="color-btn">WordPress</a>
                <a href="{{ url('/digital-marketing') }}" class="color-btn">Digital Marketing</a>
                <a href="{{ url('/social-media-marketing') }}" class="color-btn">Social Media Marketing</a>
                <a href="{{ url('/seo-course') }}" class="color-btn">SEO Course</a>
                <a href="{{ url('/business-analytics') }}" class="color-btn">Data Science</a>
                <a href="{{ url('/data-science-machine-learning') }}" class="color-btn">Machine Learning</a>
                <a href="{{ url('/cyber-security') }}" class="color-btn">Cyber Security</a>
            </div>

        </div>


        <!-- BOTTOM ROW -->
        <div class="course-track track-right">

            <div class="course-row">
                <a href="{{ url('/ethical-hacking') }}" class="color-btn">Ethical Hacking</a>
                <a href="{{ url('/software-engineering') }}" class="color-btn">Software Engineering Python</a>
                <a href="{{ url('/system-design') }}" class="color-btn"> Design & Operating Systems</a>
                <a href="{{ url('/system-design') }}" class="color-btn">Operating Systems</a>
                <a href="{{ url('/data-structures') }}" class="color-btn">Algorithm & Data Structures in Python</a>
                <a href="{{ url('/data-structures') }}" class="color-btn">Data Structures Python</a>
                 <!-- <a href="#" onclick="openBox(); return false;" class="color-btn">App Development</a> -->
            </div>

            <div class="course-row">
                <a href="{{ url('/ethical-hacking') }}" class="color-btn">Ethical Hacking</a>
                <a href="{{ url('/software-engineering') }}" class="color-btn">Software Engineering Python</a>
                <a href="{{ url('/system-design') }}" class="color-btn"> Design & Operating Systems</a>
                <a href="{{ url('/system-design') }}" class="color-btn">Operating Systems</a>
                <a href="{{ url('/data-structures') }}" class="color-btn">Algorithm & Data Structures in Python</a>
                <a href="{{ url('/data-structures') }}" class="color-btn">Data Structures Python</a>
                 <!-- <a href="#" onclick="openBox(); return false;" class="color-btn">App Development</a> -->
            </div>

        </div>
    </section>
     <!-- FAQs -->
  <div class="accordion container">
    <div class="headings">
            <h2>Frequently Asked <span>Questions</span></h2>
            <small>Find answers about WordPress development, Elementor, responsive website creation, plugins, SEO basics, practical website projects, and career opportunities after WordPress training.</small>
        </div>
    <div class="accordion-item">
      <div class="accordion-header active"><h5>Is WordPress Good For Beginners In Website Development?</h5></div>
      <div class="accordion-content show">
        <p>Yes. WordPress is beginner-friendly and allows learners to create professional websites, blogs, and business websites without advanced coding knowledge.</p>
      </div>
    </div>
    <div class="accordion-item">
      <div class="accordion-header"><h5>Will I Learn Elementor & Theme Customization?</h5></div>
      <div class="accordion-content">
        <p>Absolutely. Students learn Elementor page building, theme customization, responsive layouts, plugin management, and modern website design workflows.</p>
      </div>
    </div>
    <div class="accordion-item">
      <div class="accordion-header"><h5>Can I Build Business Websites After Completing This Course?</h5></div>
      <div class="accordion-content">
        <p>Yes. The training helps students create portfolio websites, company websites, blogs, landing pages, and dynamic business websites using WordPress.</p>
      </div>
    </div>
    <div class="accordion-item">
      <div class="accordion-header"><h5>Is WordPress Useful For Freelancing & Online Work?</h5></div>
      <div class="accordion-content">
        <p>Yes. WordPress development is highly popular in freelancing, website management, blogging, and small business website creation services.</p>
      </div>
    </div>
    <div class="accordion-item">
      <div class="accordion-header"><h5>What Career Opportunities Are Available After WordPress Training?</h5></div>
      <div class="accordion-content">
        <p>After completing the course, learners can explore opportunities in WordPress Development, Website Management, Freelancing, Blogging, Digital Marketing Support, and Website Design Services.</p>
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
                    <input type="email" name="email" id="email" placeholder="your&#64;gmail.com">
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
                <img src="{{ asset('images/') }}/otp-illustration.png" alt="OTP Security Illustration">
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
