@extends('layouts.app')

@section('title', 'Graphic Design Course in Dharamshala | Netcoder Technology')
@section('meta_description', 'Join Netcoder Technology’s Graphic Design Course in Dharamshala and learn Photoshop, Illustrator, branding, visual design, typography, and creative design skills through practical training and projects.')
@section('canonical')
    <link rel="canonical" href="https://www.netcoder.in/foundation-graphic.html/">
@endsection
@section('schema')
<script type="application/ld+json">
@verbatim
{
  "@context": "https://schema.org",
  "@type": "Course",
  "name": "Foundation Graphic Design Training Program",
  "description": "Professional Graphic Design training covering Photoshop, Illustrator, branding, typography, social media creatives, and visual communication with practical learning.",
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
     "name": "Courses",
     "item": "https://www.netcoder.in/courses/"
   },
   {
     "@type": "ListItem",
     "position": 3,
     "name": "Graphic Design Course",
     "item": "https://www.netcoder.in/foundation-graphic.html"
   }
 ]
}
@endverbatim
</script>
@endsection

@section('content')
<!-- TOOLS GRID -->
        <div class="tools-grid">

            <div class="tool-card">
                <div class="app-avatar ps-theme">Ps</div>
                <h3>Adobe Photoshop</h3>
                <p>Photo Editing & Retouching</p>
            </div>

            <div class="tool-card">
                <div class="app-avatar ai-theme">Ai</div>
                <h3>Adobe Illustrator</h3>
                <p>Vector Graphics & Logos</p>
            </div>

            <div class="tool-card">
                <div class="app-avatar id-theme">Id</div>
                <h3>Adobe InDesign</h3>
                <p>Magazine & Brochure Design</p>
            </div>

            <div class="tool-card">
                <div class="app-avatar figma-theme">
                    <i class="fa-brands fa-figma"></i>
                </div>
                <h3>Figma</h3>
                <p>UI/UX Design & Wireframes</p>
            </div>

            <div class="tool-card">
                <div class="app-avatar canva-theme">
                    <i class="fa-solid fa-palette"></i>
                </div>
                <h3>Canva Pro</h3>
                <p>Social Media Creatives</p>
            </div>

            <div class="tool-card">
                <div class="app-avatar ps-theme">Ae</div>
                <h3>After Effects</h3>
                <p>Motion Graphics & Animation</p>
            </div>

            <div class="tool-card">
                <div class="app-avatar ai-theme">Pr</div>
                <h3>Premiere Pro</h3>
                <p>Video Editing</p>
            </div>

            <div class="tool-card">
                <div class="app-avatar figma-theme">
                    <i class="fa-solid fa-font"></i>
                </div>
                <h3>Typography</h3>
                <p>Fonts & Text Styling</p>
            </div>

            <div class="tool-card">
                <div class="app-avatar canva-theme">
                    <i class="fa-solid fa-image"></i>
                </div>
                <h3>Branding</h3>
                <p>Identity Design</p>
            </div>

            <div class="tool-card">
                <div class="app-avatar id-theme">
                    <i class="fa-solid fa-print"></i>
                </div>
                <h3>Print Design</h3>
                <p>Marketing Materials</p>
            </div>

        </div>

    </div>

    <!-- industry demand -->
    <section class="industry-demand">
        <div class="container">

            <div class="industry-header">
                <span>INDUSTRY DEMAND</span>

                <h2>
                    Graphic Designers are among the most
                    in-demand creative professionals
                    in today's digital world.
                </h2>

                <p>
                    Businesses, startups, agencies, e-commerce brands, and content creators
                    rely on graphic designers for branding, marketing, social media,
                    advertising, and visual communication.
                </p>
            </div>

            <div class="stats-grid">

                <div class="stat-card">
                    <h3>35%</h3>
                    <p>Growth in digital design careers over the next few years</p>
                </div>

                <div class="stat-card">
                    <h3>50K+</h3>
                    <p>Graphic design job opportunities available across India</p>
                </div>

                <div class="stat-card">
                    <h3>₹3L-8L</h3>
                    <p>Average annual salary range for graphic designers</p>
                </div>

                <div class="stat-card">
                    <h3>9 in 10</h3>
                    <p>Businesses actively use design for branding and marketing</p>
                </div>

            </div>

            <div class="industry-footer">
                Graphic design skills are no longer optional — every modern business needs
                creative visual content to attract customers and build brand identity.
            </div>

        </div>
    </section>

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
                    <div class="logo-card"><img src="{{ asset('images/unmeteredtechnologies_logo.png') }}" alt="Unmetered Technologies"></div>

                </div>
            </div>

            <!-- ROW 2 -->

            <div class="logo-row row-2">
                <div class="logo-track">

                    <div class="logo-card"><img src="{{ asset('images/vagabond_logo.png') }}" alt="Vagabond"></div>
                    <div class="logo-card"><img src="{{ asset('images/swiftedge_solutions_logo.webp') }}" alt="Swiftedge Solutions">
                    </div>
                    <div class="logo-card"><img src="{{ asset('images/cubeinfotech_logo.png') }}" alt="Cube Infotech"></div>
                    <div class="logo-card"><img src="{{ asset('images/unmeteredtechnologies_logo.png') }}" alt="Unmetered Technologies"></div>
                    <div class="logo-card"><img src="{{ asset('images/signore_black.png') }}" alt="Signore Technologies">
                    </div>

                    <div class="logo-card"><img src="{{ asset('images/vagabond_logo.png') }}" alt="Vagabond"></div>
                    <div class="logo-card"><img src="{{ asset('images/swiftedge_solutions_logo.webp') }}" alt="Swiftedge Solutions">
                    </div>
                    <div class="logo-card"><img src="{{ asset('images/cubeinfotech_logo.png') }}" alt="Cube Infotech"></div>
                    <div class="logo-card"><img src="{{ asset('images/unmeteredtechnologies_logo.png') }}" alt="Unmetered Technologies"></div>
                    <div class="logo-card"><img src="{{ asset('images/signore_black.png') }}" alt="Signore Technologies">
                    </div>
                    <div class="logo-card"><img src="{{ asset('images/cubeinfotech_logo.png') }}" alt="Cube Infotech"></div>
                    <div class="logo-card"><img src="{{ asset('images/unmeteredtechnologies_logo.png') }}" alt="Unmetered Technologies"></div>
                    <div class="logo-card"><img src="{{ asset('images/signore_black.png') }}" alt="Signore Technologies">
                    </div>

                </div>
            </div>

        </div>

    </section>

    <!-- hiring section 2 -->
    <section class="hiring-section">

        <div class="containers">

            <div class="section-header">
                <div class="section-badge">
                    Industry Demand
                </div>

                <h2>
                    Companies with High Demand for Skilled Professionals
                </h2>

                <p>
                    These leading organizations consistently seek talented professionals with strong technical, design,
                    marketing, and business skills.
                </p>
            </div>

            <!-- ROW 1 -->

            <div class="logo-row row-1">
                <div class="logo-track">

                    <div class="logo-card"><img src="{{ asset('images/samsung_logo.png') }}" alt="Samsung"></div>
                    <div class="logo-card"><img src="{{ asset('images/google_PNG1.png') }}" alt="Google"></div>
                    <div class="logo-card"><img src="{{ asset('images/apple-logo-logo-icons-31.png') }}" alt="Apple"></div>
                    <div class="logo-card"><img src="{{ asset('images/Flipkart-logo.png') }}" alt="Flipkart"></div>
                    <div class="logo-card"><img src="{{ asset('images/amazon-logo-amazon-icon.webp') }}" alt="Amazon"></div>
                    <div class="logo-card"><img src="{{ asset('images/swiggy.webp') }}" alt="Swiggy"></div>
                    <div class="logo-card"><img src="{{ asset('images/Zomato-logo.png') }}" alt="Zomato"></div>


                    <div class="logo-card"><img src="{{ asset('images/samsung_logo.png') }}" alt="Samsung"></div>
                    <div class="logo-card"><img src="{{ asset('images/google_PNG1.png') }}" alt="Google"></div>
                    <div class="logo-card"><img src="{{ asset('images/apple-logo-logo-icons-31.png') }}" alt="Apple"></div>
                    <div class="logo-card"><img src="{{ asset('images/Flipkart-logo.png') }}" alt="Flipkart"></div>
                    <div class="logo-card"><img src="{{ asset('images/amazon-logo-amazon-icon.webp') }}" alt="Amazon"></div>

                </div>
            </div>

        </div>

    </section>
    <!-- ========== SUCCESS STORIES ========== -->
    <div class="testimonials-wrap container">
        <span class="section-eyebrow">Success Stories</span>
        <h2 class="section-title">Hear it from our students</h2>
        <div class="testimonials-grid" id="testimonialsGrid"></div>
        <div class="more-wrap">
            <a class="color-btn" href="https://www.youtube.com/@netcodertechnology/videos" target="_blank"
                rel="noopener">View more testimonials</a>
        </div>
    </div>

    <!-- popup -->
    <div class="popup-overlay" id="popupOverlay">
        <div class="popup-box" id="popupBox">
            <button class="popup-close" id="popupClose" aria-label="Close video">&times;</button>
        </div>
    </div>



    <!-- Google reviews -->
    <section class="nc-reviews">

        <div class="nc-container">

            <div class="nc-heading">

                <h2>What Our Students Say</h2>
                <p>
                    Real experiences from students who learned industry-ready skills
                    through practical training at Netcoder Technology.
                </p>
            </div>

            <div class="nc-slider-wrapper">

                <div class="nc-slider">

                    <!-- 1 -->
                    <div class="nc-card">
                        <div class="nc-user">
                            <div class="nc-avatar">M</div>
                            <div>
                                <h4>Muskan Choudhary</h4>
                                <span>Web & Graphic Designing</span>
                            </div>
                        </div>

                        <div class="nc-stars">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                        </div>

                        <p>
                            I have been studying at Netcoder Technology for the last 12 months.
                            The trainers are knowledgeable, supportive, and always ready to help.
                        </p>
                    </div>

                    <!-- 2 -->
                    <div class="nc-card">
                        <div class="nc-user">
                            <div class="nc-avatar">A</div>
                            <div>
                                <h4>Arushi Dhiman</h4>
                                <span>Graphic Designing</span>
                            </div>
                        </div>

                        <div class="nc-stars">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                        </div>

                        <p>
                            Learned Photoshop, Illustrator, branding, logo design,
                            typography and social media creatives through practical projects.
                        </p>
                    </div>

                    <!-- 3 -->
                    <div class="nc-card">
                        <div class="nc-user">
                            <div class="nc-avatar">E</div>
                            <div>
                                <h4>Elite Modeling Agency</h4>
                                <span>Digital Marketing</span>
                            </div>
                        </div>

                        <div class="nc-stars">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                        </div>

                        <p>
                            Excellent Digital Marketing course covering SEO, PPC,
                            Social Media Marketing and Google Analytics.
                        </p>
                    </div>

                    <!-- 4 -->
                    <div class="nc-card">
                        <div class="nc-user">
                            <div class="nc-avatar">K</div>
                            <div>
                                <h4>Kritika Rihalia</h4>
                                <span>Web & Graphic Designing</span>
                            </div>
                        </div>

                        <div class="nc-stars">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                        </div>

                        <p>
                            Even from a Humanities background, learning was easy because
                            of the supportive trainers and practical approach.
                        </p>
                    </div>

                    <!-- 5 -->
                    <div class="nc-card">
                        <div class="nc-user">
                            <div class="nc-avatar">A</div>
                            <div>
                                <h4>Abhishek</h4>
                                <span>Data Science</span>
                            </div>
                        </div>

                        <div class="nc-stars">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                        </div>

                        <p>
                            The Data Science program is well-structured and builds
                            strong theoretical and practical skills.
                        </p>
                    </div>

                    <!-- 6 -->
                    <div class="nc-card">
                        <div class="nc-user">
                            <div class="nc-avatar">A</div>
                            <div>
                                <h4>Amaan Sam</h4>
                                <span>Digital Marketing</span>
                            </div>
                        </div>

                        <div class="nc-stars">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                        </div>

                        <p>
                            Practical Digital Marketing training with SEO, Google Ads,
                            Social Media Marketing and real-world projects.
                        </p>
                    </div>

                </div>

            </div>

            <div class="nc-btn-wrap">
                <a href="https://www.google.com/search?sca_esv=dde3a9518543860a&rlz=1C1CHBF_enIN1134IN1135&sxsrf=APpeQnvW1gr9W_ag_pZCfy2tg59a17X6Lw:1785141581641&si=APenkKm7iecQ4G6P-TsbSMFKIQtv3EFIqRAFw-i8uEbk55Z-_yXoL3TLisELXlaWMufxL6LqPS7DWdqLHdatbinZgSlwcFK9hNfJJaDbljF0Huenx0MGgMSgWRJjaH7DyqMImn7kdB9AGWnyEFprd4hF_XS5ozWPeaWBJFcl0xRnL2T6LCFvr6Q%3D&q=Netcoder+Technology+-+Dharamshala+Reviews&sa=X"
                    target="_blank" class="color-btn">
                    View All Reviews
                </a>
            </div>

        </div>

    </section>

    <!-- FAQs -->
    <div class="accordion container">
        <div class="headings">
            <h2>Frequently Asked <span>Questions</span></h2>
            <small>Find answers about our Graphic Design training, Photoshop and Illustrator tools, practical creative
                projects, branding skills, certification, and career opportunities in visual design and digital
                media.</small>
        </div>
        <div class="accordion-item">
            <div class="accordion-header active">
                <h5>Can I Build A Creative Portfolio During This Course?</h5>
            </div>
            <div class="accordion-content show">
                <p>Yes, students work on branding projects, posters, social media creatives, logo concepts, and
                    professional design assignments to build a strong graphic design portfolio.</p>
            </div>
        </div>
        <div class="accordion-item">
            <div class="accordion-header">
                <h5>Is This Course Helpful For Social Media & Branding Design?</h5>
            </div>
            <div class="accordion-content">
                <p>Absolutely. The program includes practical training in social media creatives, branding visuals,
                    marketing graphics, and digital content design used by modern businesses and creators.</p>
            </div>
        </div>
        <div class="accordion-item">
            <div class="accordion-header">
                <h5>Will I Learn Professional Design Software From Scratch?</h5>
            </div>
            <div class="accordion-content">
                <p>Yes, the course starts from design fundamentals and gradually covers professional tools like Adobe
                    Photoshop and Illustrator with practical creative exercises.</p>
            </div>
        </div>
        <div class="accordion-item">
            <div class="accordion-header">
                <h5>Can Students From Any Stream Join This Program?</h5>
            </div>
            <div class="accordion-content">
                <p>Yes, students from any educational background can join this course if they are interested in
                    creativity, branding, visual communication, and digital design.</p>
            </div>
        </div>
        <div class="accordion-item">
            <div class="accordion-header">
                <h5>What Makes This Graphic Design Training Different In Dharamshala?</h5>
            </div>
            <div class="accordion-content">
                <p>Netcoder Technology focuses on practical learning, real-world creative projects, portfolio
                    development, and industry-focused design skills to help learners become job-ready and
                    freelance-ready.</p>
            </div>
        </div>
        <div class="accordion-item">
            <div class="accordion-header">
                <h5>Do I Need Any Prior Design Experience To Join?</h5>
            </div>
            <div class="accordion-content">
                <p>No prior experience is required. The course is designed for beginners and starts with design
                    fundamentals before moving to advanced creative techniques.</p>
            </div>
        </div>

        <div class="accordion-item">
            <div class="accordion-header">
                <h5>Which Design Software Will I Learn?</h5>
            </div>
            <div class="accordion-content">
                <p>You will learn industry-standard tools including Adobe Photoshop, Adobe Illustrator, Canva, and other
                    essential graphic design applications used by professionals.</p>
            </div>
        </div>

        <div class="accordion-item">
            <div class="accordion-header">
                <h5>Will I Receive A Certificate After Completion?</h5>
            </div>
            <div class="accordion-content">
                <p>Yes, students receive a course completion certificate from Netcoder Technology after successfully
                    completing the training program and projects.</p>
            </div>
        </div>

        <div class="accordion-item">
            <div class="accordion-header">
                <h5>Are Real Client Projects Included In The Training?</h5>
            </div>
            <div class="accordion-content">
                <p>Yes, students get opportunities to work on practical projects inspired by real business requirements,
                    helping them gain industry-relevant experience.</p>
            </div>
        </div>

        <div class="accordion-item">
            <div class="accordion-header">
                <h5>Can I Start Freelancing After Completing This Course?</h5>
            </div>
            <div class="accordion-content">
                <p>Yes, the course helps you develop portfolio projects, branding skills, and professional workflows
                    that can help you start freelance graphic design work.</p>
            </div>
        </div>

        <div class="accordion-item">
            <div class="accordion-header">
                <h5>Does The Course Cover Logo Design And Brand Identity?</h5>
            </div>
            <div class="accordion-content">
                <p>Yes, students learn logo design, color theory, typography, brand guidelines, visual identity
                    creation, and professional branding techniques.</p>
            </div>
        </div>

        <div class="accordion-item">
            <div class="accordion-header">
                <h5>Will I Learn Social Media Post And Advertisement Design?</h5>
            </div>
            <div class="accordion-content">
                <p>Yes, the curriculum includes Instagram posts, Facebook ads, YouTube thumbnails, banner designs,
                    marketing creatives, and promotional graphics.</p>
            </div>
        </div>

        <div class="accordion-item">
            <div class="accordion-header">
                <h5>Are Placement Assistance And Interview Preparation Provided?</h5>
            </div>
            <div class="accordion-content">
                <p>Yes, Netcoder Technology provides career guidance, portfolio reviews, interview preparation, resume
                    support, and placement assistance for eligible students.</p>
            </div>
        </div>

        <div class="accordion-item">
            <div class="accordion-header">
                <h5>How Long Does It Take To Complete The Graphic Design Course?</h5>
            </div>
            <div class="accordion-content">
                <p>The duration depends on the selected training program, but most students complete the course within a
                    few months while building a professional portfolio.</p>
            </div>
        </div>

        <div class="accordion-item">
            <div class="accordion-header">
                <h5>Why Choose Netcoder Technology For Graphic Design Training In Dharamshala?</h5>
            </div>
            <div class="accordion-content">
                <p>Netcoder Technology offers practical training, expert mentorship, live projects, portfolio
                    development, industry-relevant tools, certification, and career-focused learning in Dharamshala.</p>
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
                    <button class="btn2" id="eveningBtn" onclick="shiftSlot('Evening')">
                        <svg width="22" height="14" viewBox="0 0 14 14" fill="none" xmlns="http://www.w3.org/2000/svg">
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
    <!-- footer -->
@endsection
