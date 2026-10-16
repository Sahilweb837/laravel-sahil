<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Frontend Developer Bootcamp | Netcoder Technology</title>
  <meta name="description"
    content="Become a job-ready front-end developer in 6 months with HTML, CSS, JavaScript, React, real projects, mentorship and placement support." />
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link
    href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,500&display=swap"
    rel="stylesheet" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />
  <link rel="stylesheet" href="{{ asset('css/blog.css') }}" />
  <link rel="stylesheet" href="{{ asset('css/bootcamp.css') }}?v={{ file_exists(public_path('css/bootcamp.css')) ? filemtime(public_path('css/bootcamp.css')) : '20261015' }}" />
</head>

<body>

  <!-- ===== NAVIGATION ===== -->
  <nav id="nav">
    <div class="nav-inner">
      <a href="#hero" class="logo"><img src="{{ asset('bootcampimages') }}/logo.png" alt="Netcoder Technology"></a>
      <div class="nav-cta">
        <a href="{{ url('/contact') }}" class="btn btn-primary btn-sm">Contact Us <i
            class="fa-solid fa-arrow-right"></i></a>
      </div>
    </div>
  </nav>

  <!-- ===== HERO ===== -->
<section id="hero">
    <div class="container hero-grid">
      <div class="hero-copy">
         <span class="eyebrow"><i class="fa-solid fa-bolt icon-small"></i> 6-Month Career Accelerator</span>
        <h1>Launch Your Tech Career in Just <em>6 Months</em></h1>
        <p class="sub">Master industry-demand skills through practical training, live client projects, expert
          mentorship, internship opportunities, career guidance, and placement preparation.</p>
        <div class="hero-ctas">
          <a href="#" class="btn btn-primary" id="applyNowBtn">Apply Now <i class="fa-solid fa-arrow-right"></i></a>
          <a href="https://wa.me/917590832055?text=Hi%20Netcoder%2C%20I%20want%20to%20book%20free%20career%20counselling"
            target="_blank" rel="noopener" class="btn btn-ghost">Book Free Career Counselling</a>
        </div>
        <div class="avatar-proof">
          <div class="avatar-stack">
            <img src="{{ asset('bootcampimages') }}/abhishek.png" alt="Student" loading="lazy" />
            <img src="{{ asset('bootcampimages') }}/sapna.jpg" alt="Student" loading="lazy" />
            <img src="{{ asset('bootcampimages') }}/shivdeep.png" alt="Student" loading="lazy" />
            <img src="{{ asset('bootcampimages') }}/muskan.png" alt="Student" loading="lazy" />
          </div>
          <div class="ap-text">
            <b>500+ students trained</b>
            <span><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i
                class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i> 4.9/5 average rating</span>
          </div>
        </div>
         <div class="trust-row">
          <div class="trust-item"><i class="fa-solid fa-diagram-project"></i> 50+ Live Projects</div>
          <div class="trust-item"><i class="fa-solid fa-chalkboard-user"></i> Industry Mentors</div>
          <div class="trust-item"><i class="fa-solid fa-briefcase"></i> Internship Support</div>
        </div>         


      </div>

      <div class="hero-visual">
        <div class="browser-mock">
          <div class="browser-topbar">
            <span class="dot"></span><span class="dot"></span><span class="dot"></span>
            <div class="browser-url" id="heroPortfolioUrl"><i class="fa-solid fa-lock"></i> netcoder.in/portfolio/aditya</div>
          </div>

          <div class="hero-slider" aria-live="polite">
            <div class="hero-slide is-active" data-name="Aditya Thakur" data-url="netcoder.in/portfolio/aditya">
              <div class="browser-body">
                <div class="bb-profile">
                  <img src="{{ asset('bootcampimages') }}/aditya.jpg" alt="Aditya Thakur portfolio" loading="lazy" />
                  <div>
                    <h5>Aditya  THAKUR</h5>
                    <p>Full Stack Developer - Batch of 2026</p>
                  </div>
                  <span class="bb-badge"><i class="fa-solid fa-check"></i> Hired</span>
                </div>
                <div class="bb-skills">
                  <div class="bb-skill-row"><span>React</span>
                    <div class="bb-bar"><i style="--w:92%"></i></div><span class="bb-label">92%</span>
                  </div>
                  <div class="bb-skill-row"><span>JavaScript</span>
                    <div class="bb-bar"><i style="--w:88%"></i></div><span class="bb-label">88%</span>
                  </div>
                  <div class="bb-skill-row"><span>Responsive UI</span>
                    <div class="bb-bar"><i style="--w:80%"></i></div><span class="bb-label">80%</span>
                  </div>
                </div>
                <div class="bb-projects">
                  <img src="https://images.unsplash.com/photo-1556742049-0cfed4f6a45d?auto=format&amp;fit=crop&amp;w=300&amp;h=180&amp;q=80" alt="Aditya's React storefront project" loading="lazy" />
                  <img src="https://images.unsplash.com/photo-1558655146-d09347e92766?auto=format&amp;fit=crop&amp;w=300&amp;h=180&amp;q=80" alt="Aditya's responsive landing page" loading="lazy" />
                  <img src="https://images.unsplash.com/photo-1467232004584-a241de8bcf5d?auto=format&amp;fit=crop&amp;w=300&amp;h=180&amp;q=80" alt="Aditya's developer portfolio" loading="lazy" />
                </div>
              </div>
            </div>

            <div class="hero-slide" data-name="Sapna" data-url="netcoder.in/portfolio/sapna">
              <div class="browser-body">
                <div class="bb-profile">
                  <img src="{{ asset('bootcampimages') }}/sapna.jpg" alt="Sapna portfolio" loading="lazy" />
                  <div>
                    <h5>Sapna</h5>
                    <p>Frontend Developer - Batch of 2026</p>
                  </div>
                  <span class="bb-badge"><i class="fa-solid fa-check"></i> Hired</span>
                </div>
                <div class="bb-skills">
                  <div class="bb-skill-row"><span>HTML</span>
                    <div class="bb-bar"><i style="--w:90%"></i></div><span class="bb-label">90%</span>
                  </div>
                  <div class="bb-skill-row"><span>JavaScript</span>
                    <div class="bb-bar"><i style="--w:85%"></i></div><span class="bb-label">85%</span>
                  </div>
                  <div class="bb-skill-row"><span>Design Systems</span>
                    <div class="bb-bar"><i style="--w:87%"></i></div><span class="bb-label">87%</span>
                  </div>
                </div>
                <div class="bb-projects">
                  <img src="https://images.unsplash.com/photo-1551288049-bebda4e38f71?auto=format&amp;fit=crop&amp;w=300&amp;h=180&amp;q=80" alt="Sapna's analytics dashboard project" loading="lazy" />
                  <img src="https://images.unsplash.com/photo-1516321318423-f06f85e504b3?auto=format&amp;fit=crop&amp;w=300&amp;h=180&amp;q=80" alt="Sapna's collaborative web app" loading="lazy" />
                  <img src="https://images.unsplash.com/photo-1507238691740-187a5b1d37b8?auto=format&amp;fit=crop&amp;w=300&amp;h=180&amp;q=80" alt="Sapna's product interface project" loading="lazy" />
                </div>
              </div>
            </div>

            <div class="hero-slide" data-name="Shivdeep singh" data-url="netcoder.in/portfolio/shivdeep">
              <div class="browser-body">
                <div class="bb-profile">
                  <img src="{{ asset('bootcampimages') }}/Shivdeep.png" alt="Shivdeep singh portfolio" loading="lazy" />
                  <div>
                    <h5>Shivdeep singh</h5>
                    <p>Full Stack Developer - Batch of 2026</p>
                  </div>
                  <span class="bb-badge"><i class="fa-solid fa-check"></i> Hired</span>
                </div>
                <div class="bb-skills">
                  <div class="bb-skill-row"><span>HTML &amp; CSS</span>
                    <div class="bb-bar"><i style="--w:94%"></i></div><span class="bb-label">94%</span>
                  </div>
                  <div class="bb-skill-row"><span>Technical Support</span>
                    <div class="bb-bar"><i style="--w:89%"></i></div><span class="bb-label">89%</span>
                  </div>
                  <div class="bb-skill-row"><span>Issue Resolution</span>
                    <div class="bb-bar"><i style="--w:86%"></i></div><span class="bb-label">86%</span>
                  </div>
                </div>
                <div class="bb-projects">
                  <img src="https://images.unsplash.com/photo-1558494949-ef010cbdcc31?auto=format&amp;fit=crop&amp;w=300&amp;h=180&amp;q=80" alt="Shivdeep's infrastructure monitoring project" loading="lazy" />
                  <img src="https://images.unsplash.com/photo-1556761175-b413da4baf72?auto=format&amp;fit=crop&amp;w=300&amp;h=180&amp;q=80" alt="Shivdeep's service operations workspace" loading="lazy" />
                  <img src="https://images.unsplash.com/photo-1451187580459-43490279c0fa?auto=format&amp;fit=crop&amp;w=300&amp;h=180&amp;q=80" alt="Shivdeep's technical support dashboard" loading="lazy" />
                </div>
              </div>
            </div>
          </div>

          <div class="hero-slider-dots" aria-label="Student Profile Slider">
            <button class="hero-dot is-active" type="button" aria-label="Show Aditya Thakur profile"></button>
            <button class="hero-dot" type="button" aria-label="Show Sapna profile"></button>
            <button class="hero-dot" type="button" aria-label="Show Shivdeep Singh profile"></button>
          </div>
        </div>
        <div class="float-chip chip-offer">
          <div class="ico"><i class="fa-solid fa-file-signature"></i></div>
          <div class="txt"><b>Offer Received</b><span>₹6.2 LPA - Frontend Dev</span></div>
        </div>
        <div class="float-chip chip-mentor">
          <img class="ico" src="https://i.pravatar.cc/80?img=14" alt="Mentor" loading="lazy" />
          <div class="txt"><b>1:1 Mentorship</b><span>Live doubt-clearing</span></div>
        </div>
        <div class="float-chip chip-progress">
          <div class="ico"><i class="fa-solid fa-chart-line"></i></div>
          <div class="txt"><b>Career Readiness</b><span>92% portfolio complete</span></div>
        </div>
      </div>
    </div>
  </section>

  <!-- ===== TRUST BAR ===== -->
  <section id="trustbar">
    <div class="container trust-grid">
      <div class="trust-stat">
        <div class="num" data-count="500" data-suffix="+">0</div>
        <div class="lbl">Students Trained</div>
      </div>
      <div class="trust-stat">
        <div class="num" data-count="50" data-suffix="+">0</div>
        <div class="lbl">Projects Delivered</div>
      </div>
      <div class="trust-stat">
        <div class="num" data-count="120" data-suffix="+">0</div>
        <div class="lbl">Internship Placements</div>
      </div>
      <div class="trust-stat">
        <div class="num" data-count="10" data-suffix="+">0</div>
        <div class="lbl">Industry Mentors</div>
      </div>
      <div class="trust-stat">
        <div class="num" data-count="300" data-suffix="+">0</div>
        <div class="lbl">Portfolios Built</div>
      </div>
      <div class="trust-stat">
        <div class="num" data-count="100" data-suffix="%">0</div>
        <div class="lbl">Placement Support Rate</div>
      </div>
    </div>
  </section>

  <!-- ===== WHO CAN JOIN ===== -->
  <section class="section" id="who">
    <div class="container">
      <div class="section-head reveal">
        <div><span class="eyebrow">eligibility</span>
          <h2 class="section-title">Who Can <b>Join</b> the Bootcamp</h2>
        </div>
        <p class="section-sub">No matter where you're starting from, there's a track built for your background and your
          goals.</p>
      </div>
      <div class="who-grid stagger">
        <div class="who-card card reveal" style="--i:0">
          <div class="ic"><i class="fa-solid fa-graduation-cap"></i></div>
          <h4>Students</h4>
          <p>Build job-ready skills alongside your degree.</p>
        </div>
        <div class="who-card card reveal" style="--i:1">
          <div class="ic"><i class="fa-solid fa-user-tie"></i></div>
          <h4>Fresh Graduates</h4>
          <p>Turn your degree into a portfolio recruiters notice.</p>
        </div>
        <div class="who-card card reveal" style="--i:2">
          <div class="ic"><i class="fa-solid fa-users"></i></div>
          <h4>Job Seekers &amp; Career Switchers</h4>
          <p>Stand out with real projects and a mentored path into tech.</p>
        </div>
      </div>
    </div>
  </section>



  <!-- ===== PROGRAMS ===== -->
  <section class="section" id="programs">
    <div class="container">
      <div class="section-head reveal">
        <div><span class="eyebrow">choose your track</span>
          <h2 class="section-title">Bootcamp <b>Programs</b></h2>
        </div>
        <p class="section-sub">Twelve specialised tracks, one shared foundation: live projects, mentorship, and
          placement support.</p>
      </div>
      <div class="programs-grid stagger" id="programsGrid"></div>
    </div>
  </section>


  <!-- ===== WHY NETCODER ===== -->
  <section class="section" id="why">
    <div class="container">
      <div class="section-head reveal">
        <div><span class="eyebrow">the difference</span>
          <h2 class="section-title">Why Students Choose <b>Netcoder</b></h2>
        </div>
      </div>
      <div class="benefits-grid stagger">
        <div class="benefit-card card reveal" style="--i:0">
          <div class="ic"><i class="fa-solid fa-display"></i></div>
          <h4>Live Practical Training</h4>
        </div>
        <div class="benefit-card card reveal" style="--i:1">
          <div class="ic"><i class="fa-solid fa-user-graduate"></i></div>
          <h4>Industry Mentors</h4>
        </div>
        <div class="benefit-card card reveal" style="--i:2">
          <div class="ic"><i class="fa-solid fa-handshake"></i></div>
          <h4>Real Client Projects</h4>
        </div>
        <div class="benefit-card card reveal" style="--i:3">
          <div class="ic"><i class="fa-solid fa-building"></i></div>
          <h4>Internship Opportunities</h4>
        </div>
        <div class="benefit-card card reveal" style="--i:4">
          <div class="ic"><i class="fa-solid fa-folder-open"></i></div>
          <h4>Portfolio Development</h4>
        </div>
        <div class="benefit-card card reveal" style="--i:0">
          <div class="ic"><i class="fa-solid fa-file-lines"></i></div>
          <h4>Resume Building</h4>
        </div>
        <div class="benefit-card card reveal" style="--i:1">
          <div class="ic"><i class="fa-solid fa-comments"></i></div>
          <h4>Mock Interviews</h4>
        </div>
        <div class="benefit-card card reveal" style="--i:2">
          <div class="ic"><i class="fa-solid fa-compass"></i></div>
          <h4>Career Guidance</h4>
        </div>
        <div class="benefit-card card reveal" style="--i:3">
          <div class="ic"><i class="fa-solid fa-people-arrows"></i></div>
          <h4>Freelancing Support</h4>
        </div>
        <div class="benefit-card card reveal" style="--i:4">
          <div class="ic"><i class="fa-brands fa-linkedin"></i></div>
          <h4>LinkedIn Optimization</h4>
        </div>
      </div>
    </div>
  </section>


 <!-- ===== CAREER ACCELERATOR JOURNEY ===== -->
<section class="section" id="journey">
  <div class="container">

    <div class="section-head reveal">
      <div>
        <span class="eyebrow">Career Roadmap</span>
        <h2 class="section-title">
          Your 6-Month Career <b>Transformation Journey</b>
        </h2>
      </div>

      <p class="section-sub">
        Go from beginner to industry-ready professional through structured learning,
        real-world projects, resume building, interview preparation, internship experience,
        and placement support.
      </p>
    </div>

    <div class="timeline" id="timeline">
      <div class="timeline-fill" id="timelineFill"></div>

      <div class="tl-item">
        <div class="tl-dot">01</div>
        <span class="m">Month 01</span>
        <h4>Career Foundation & Professional Growth</h4>
        <p>
          Start your journey with career planning, industry orientation, communication
          skills, Git & GitHub, LinkedIn profile setup, and professional mindset development.
          Build a strong foundation for long-term success in the tech industry.
        </p>
      </div>

      <div class="tl-item">
        <div class="tl-dot">02</div>
        <span class="m">Month 02</span>
        <h4>Skill Development & Portfolio Projects</h4>
        <p>
          Learn industry-relevant technologies and begin creating practical projects.
          Understand modern development workflows, responsive design principles,
          and collaborative project practices used in real companies.
        </p>
      </div>

      <div class="tl-item">
        <div class="tl-dot">03</div>
        <span class="m">Month 03</span>
        <h4>Advanced Development & Real-World Applications</h4>
        <p>
          Build complete applications using modern tools and frameworks.
          Work with databases, APIs, authentication systems, deployment platforms,
          and real-world business requirements to strengthen your technical expertise.
        </p>
      </div>

      <div class="tl-item">
        <div class="tl-dot">04</div>
        <span class="m">Month 04</span>
        <h4>Resume Building & Interview Preparation</h4>
        <p>
          Create an ATS-friendly resume, optimize your LinkedIn profile,
          build a professional portfolio website, and prepare for HR and technical interviews
          through expert-led mock interview sessions.
        </p>
      </div>

      <div class="tl-item">
        <div class="tl-dot">05</div>
        <span class="m">Month 05</span>
        <h4>Live Projects & Internship Experience</h4>
        <p>
          Work on industry-level projects, collaborate with mentors,
          gain hands-on internship experience, understand professional workflows,
          and build confidence by solving real business challenges.
        </p>
      </div>

      <div class="tl-item">
        <div class="tl-dot">06</div>
        <span class="m">Month 06</span>
        <h4>Placement Support & Career Launch</h4>
        <p>
          Participate in placement-focused training, advanced mock interviews,
          aptitude preparation, company-specific interview rounds, and career guidance.
          Graduate with a strong portfolio, internship experience, and job-ready skills.
        </p>
      </div>

    </div>

  </div>
</section>

  <!-- ===== TOOLS ===== -->
  <section class="section" id="tools">
    <div class="container">
      <div class="section-head reveal section-head--compact">
        <div><span class="eyebrow">the stack</span>
          <h2 class="section-title">Tools &amp; <b>Technologies</b> You'll Master</h2>
        </div>
      </div>
    </div>
    <div class="marquee-wrap">
      <div class="marquee-track" id="toolsTrack"></div>
    </div>
  </section>

  <!-- ===== PROJECTS ===== -->
  <section class="section" id="projects">
    <div class="container">
      <div class="section-head reveal">
        <div><span class="eyebrow">build real things</span>
          <h2 class="section-title">Real Projects You'll <b>Build</b></h2>
        </div>
        <p class="section-sub">Every build solves a believable product problem. Ship polished, responsive work that
          proves you can think in components, work with APIs, and care about the details recruiters notice.</p>
      </div>
      <div class="projects-grid stagger" id="projectsGrid"></div>
    </div>
  </section>

  <!-- ===== INTERNSHIP ===== -->
  <section class="section" id="internship">
    <div class="container">
      <div class="section-head reveal">
        <div><span class="eyebrow">applied experience</span>
          <h2 class="section-title">Internship <b>Experience</b></h2>
        </div>
        <p class="section-sub">Work like you already have the job, before you get it.</p>
      </div>
      <div class="intern-grid stagger">
        <div class="intern-card card reveal" style="--i:0"><i class="fa-solid fa-building-columns"></i>
          <div>
            <h4>Real Company Projects</h4>
            <p>Contribute to live briefs from partner businesses.</p>
          </div>
        </div>
        <div class="intern-card card reveal" style="--i:1"><i class="fa-solid fa-people-group"></i>
          <div>
            <h4>Team Collaboration</h4>
            <p>Work in pods with shared ownership and deadlines.</p>
          </div>
        </div>
        <div class="intern-card card reveal" style="--i:2"><i class="fa-solid fa-headset"></i>
          <div>
            <h4>Client Communication</h4>
            <p>Practice presenting work and handling feedback.</p>
          </div>
        </div>
        <div class="intern-card card reveal" style="--i:0"><i class="fa-solid fa-arrows-spin"></i>
          <div>
            <h4>Agile Workflow</h4>
            <p>Sprints, stand-ups, and ticketed tasks - the real way work runs.</p>
          </div>
        </div>
        <div class="intern-card card reveal" style="--i:1"><i class="fa-solid fa-industry"></i>
          <div>
            <h4>Industry Experience</h4>
            <p>Leave with genuine, verifiable project experience.</p>
          </div>
        </div>
        <div class="intern-card card reveal" style="--i:2"><i class="fa-solid fa-certificate"></i>
          <div>
            <h4>Internship Certificate</h4>
            <p>A certificate that documents exactly what you shipped.</p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ===== MENTORS ===== -->
  <section class="section" id="mentors">
    <div class="container">
      <div class="section-head reveal">
        <div><span class="eyebrow">learn from the field</span>
          <h2 class="section-title">Meet Your <b>Mentors</b></h2>
        </div>
      </div>
      <div class="mentors-grid stagger" id="mentorsGrid"></div>
    </div>
  </section>

  <!-- ===== SUCCESS STORIES ===== -->
  <div class="testimonials-wrap container">
    <span class="section-eyebrow">Success Stories</span>
    <h2 class="section-title">Hear it from our students</h2>
    <div class="testimonials-grid" id="testimonialsGrid"></div>
    <div class="more-wrap">
      <a class="color-btn" href="https://www.youtube.com/@netcodertechnology/videos" target="_blank" rel="noopener">View
        more testimonials</a>
    </div>
  </div>

  <!-- Video Popup -->
  <div class="popup-overlay" id="popupOverlay">
    <div class="popup-box" id="popupBox">
      <button class="popup-close" id="popupClose" aria-label="Close video">&times;</button>
    </div>
  </div>

  <!-- ===== PLACEMENT SUPPORT ===== -->
  <section class="section" id="support">
    <div class="container">
      <div class="section-head reveal">
        <div><span class="eyebrow">beyond the classroom</span>
          <h2 class="section-title">Placement &amp; Career <b>Support</b></h2>
        </div>
      </div>
      <div class="support-grid stagger">
        <div class="support-card reveal" style="--i:0"><i class="fa-solid fa-file-lines"></i>
          <h4>Resume Optimization</h4>
        </div>
        <div class="support-card reveal" style="--i:1"><i class="fa-brands fa-linkedin"></i>
          <h4>LinkedIn Profile Building</h4>
        </div>
        <div class="support-card reveal" style="--i:2"><i class="fa-solid fa-comments"></i>
          <h4>Mock Interviews</h4>
        </div>
        <div class="support-card reveal" style="--i:3"><i class="fa-solid fa-microphone"></i>
          <h4>Communication Skills</h4>
        </div>
        <div class="support-card reveal" style="--i:0"><i class="fa-solid fa-star"></i>
          <h4>Personal Branding</h4>
        </div>
        <div class="support-card reveal" style="--i:1"><i class="fa-solid fa-briefcase"></i>
          <h4>Internship Assistance</h4>
        </div>
        <div class="support-card reveal" style="--i:2"><i class="fa-solid fa-handshake-angle"></i>
          <h4>Placement Support</h4>
        </div>
        <div class="support-card reveal" style="--i:3"><i class="fa-solid fa-compass"></i>
          <h4>Career Mentorship</h4>
        </div>
      </div>
    </div>
  </section>

  <!-- ===== CERTIFICATIONS ===== -->
  <section class="section" id="certifications">
    <div class="container">
      <div class="section-head reveal">
        <div><span class="eyebrow">proof of work</span>
          <h2 class="section-title">Certifications You'll <b>Earn</b></h2>
        </div>
      </div>
      <div class="cert-grid stagger">
        <div class="cert-card card reveal" style="--i:0">
            <div class="cert-face cert-face--training">
              <img src="{{ asset('bootcampimages/traning.png') }}" alt="Training certificate example" loading="lazy" />
            </div>
          <div class="cert-info">
            <h4>Training Certificate</h4>
            <p>Issued on completion of your core 6-month curriculum.</p>
          </div>
        </div>
        <div class="cert-card card reveal" style="--i:1">
            <div class="cert-face cert-face--internship">
              <img src="{{ asset('bootcampimages/internship.png') }}" alt="Internship certificate example" loading="lazy" />
            </div>
          <div class="cert-info">
            <h4>Internship Certificate</h4>
            <p>Documents your real project work and internship hours.</p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Hiring Partners -->
  <section class="hiring-section">

    <div class="container">

      <div class="section-header">
        <span class="section-badge">Student Placements</span>

        <h2>
          Where Our Students Are Placed
        </h2>

        <p>
          Our students are building careers with technology companies, digital agencies, and ambitious startups
          across a range of industries.
        </p>
      </div>

      <div class="placement-note" aria-label="Placement partners">
        <i class="fa-solid fa-arrow-trend-up"></i>
        <span>From first opportunity to long-term growth</span>
      </div>

      <!-- ROW 1 -->

      <div class="logo-row row-1">
        <div class="logo-track">

          <div class="logo-card"><img src="{{ asset('bootcampimages') }}/app_mechanic_logo.png" alt="App Mechanic"></div>
          <div class="logo-card"><img src="{{ asset('bootcampimages') }}/social_gtm.avif" alt="Social GTM"></div>
          <div class="logo-card"><img src="{{ asset('bootcampimages') }}/cubix_technology_logo.png" alt="Cubix Technology"></div>
          <div class="logo-card"><img src="{{ asset('bootcampimages') }}/Development_logics_logo.png" alt="Development Logics"></div>
          <div class="logo-card"><img src="{{ asset('bootcampimages') }}/richest_soft_logo.svg" alt="Richest Soft"></div>
          <div class="logo-card"><img src="{{ asset('bootcampimages') }}/social_Simba.png" alt="Social Simba"></div>

          <div class="logo-card"><img src="{{ asset('bootcampimages') }}/app_mechanic_logo.png" alt="App Mechanic"></div>
          <div class="logo-card"><img src="{{ asset('bootcampimages') }}/social_gtm.avif" alt="Social GTM"></div>
          <div class="logo-card"><img src="{{ asset('bootcampimages') }}/cubix_technology_logo.png" alt="Cubix Technology"></div>
          <div class="logo-card"><img src="{{ asset('bootcampimages') }}/Development_logics_logo.png" alt="Development Logics"></div>
          <div class="logo-card"><img src="{{ asset('bootcampimages') }}/richest_soft_logo.svg" alt="Richest Soft"></div>

          <div class="logo-card"><img src="{{ asset('bootcampimages') }}/swiftedge_solutions_logo.webp" alt="Swiftedge Solutions">
          </div>
          <div class="logo-card"><img src="{{ asset('bootcampimages') }}/cubeinfotech_logo.png" alt="Cube Infotech"></div>
          <div class="logo-card"><img src="{{ asset('bootcampimages') }}/unmeteredtechnologies_logo.png" alt="Unmetered Technologies"></div>
          <div class="logo-card"><img src="{{ asset('bootcampimages') }}/cubix_technology_logo.png" alt="Cubix Technology"></div>
          <div class="logo-card"><img src="{{ asset('bootcampimages') }}/Development_logics_logo.png" alt="Development Logics"></div>
          <div class="logo-card"><img src="{{ asset('bootcampimages') }}/richest_soft_logo.svg" alt="Richest Soft"></div>
          <div class="logo-card"><img src="{{ asset('bootcampimages') }}/social_Simba.png" alt="Social Simba"></div>

        </div>
      </div>

      <!-- ROW 2 -->

      <div class="logo-row row-2">
        <div class="logo-track">

          <div class="logo-card"><img src="{{ asset('bootcampimages') }}/vagabond_logo.png" alt="Vagabond"></div>
          <div class="logo-card"><img src="{{ asset('bootcampimages') }}/swiftedge_solutions_logo.webp" alt="Swiftedge Solutions">
          </div>
          <div class="logo-card"><img src="{{ asset('bootcampimages') }}/cubeinfotech_logo.png" alt="Cube Infotech"></div>
          <div class="logo-card"><img src="{{ asset('bootcampimages') }}/unmeteredtechnologies_logo.png" alt="Unmetered Technologies"></div>
          <div class="logo-card"><img src="{{ asset('bootcampimages') }}/signore_black.png" alt="Signore Technologies">
          </div>

          
          <div class="logo-card"><img src="{{ asset('bootcampimages') }}/app_mechanic_logo.png" alt="App Mechanic"></div>
          <div class="logo-card"><img src="{{ asset('bootcampimages') }}/social_gtm.avif" alt="Social GTM"></div>
          <div class="logo-card"><img src="{{ asset('bootcampimages') }}/cubix_technology_logo.png" alt="Cubix Technology"></div>
          <div class="logo-card"><img src="{{ asset('bootcampimages') }}/Development_logics_logo.png" alt="Development Logics"></div>
          <div class="logo-card"><img src="{{ asset('bootcampimages') }}/richest_soft_logo.svg" alt="Richest Soft"></div>

          <div class="logo-card"><img src="{{ asset('bootcampimages') }}/vagabond_logo.png" alt="Vagabond"></div>
          <div class="logo-card"><img src="{{ asset('bootcampimages') }}/swiftedge_solutions_logo.webp" alt="Swiftedge Solutions">
          </div>
          <div class="logo-card"><img src="{{ asset('bootcampimages') }}/cubeinfotech_logo.png" alt="Cube Infotech"></div>
          <div class="logo-card"><img src="{{ asset('bootcampimages') }}/unmeteredtechnologies_logo.png" alt="Unmetered Technologies"></div>
          <div class="logo-card"><img src="{{ asset('bootcampimages') }}/signore_black.png" alt="Signore Technologies">
          </div>
          <div class="logo-card"><img src="{{ asset('bootcampimages') }}/cubeinfotech_logo.png" alt="Cube Infotech"></div>
          <div class="logo-card"><img src="{{ asset('bootcampimages') }}/unmeteredtechnologies_logo.png" alt="Unmetered Technologies"></div>
          <div class="logo-card"><img src="{{ asset('bootcampimages') }}/signore_black.png" alt="Signore Technologies">
          </div>

        </div>
      </div>

    </div>

  </section>

  <!-- ===== GOOGLE REVIEWS ===== -->
  <section class="section" id="testimonials">
    <div class="container">
      <div class="section-head reveal section-head--compact">
        <div><span class="eyebrow">in their words</span>
          <h2 class="section-title">Student <b>Testimonials</b></h2>
        </div>
        <a href="https://www.google.com/search?q=netcoder&rlz=1C1CHBF_enIN1134IN1135&oq=netcoder&gs_lcrp=EgZjaHJvbWUyBggAEEUYOTIGCAEQRRg8MhAIAhAuGK8BGMcBGIAEGI4FMgYIAxBFGDwyBggEEEUYPDIGCAUQRRg8MgYIBhBFGDwyBggHEEUYQdIBCDE4MDRqMGo0qAIAsAIB&sourceid=chrome&source=chrome.ob&ie=UTF-8#lrd=0x391b5103c6cf2421:0x13d20e093af94db9,1,,,"
          target="_blank" rel="noopener" class="btn-text"><i class="fa-brands fa-google google-icon"></i> See all
          reviews on Google <i class="fa-solid fa-arrow-up-right-from-square small-icon"></i></a>
      </div>
      <div class="testimonials-slider-wrap">
        <div class="testimonials-slider-track" id="testimonialsSliderTrack"></div>
      </div>
      <div class="testimonials-nav">
        <button id="testPrev" aria-label="Previous"><i class="fa-solid fa-arrow-left"></i></button>
        <button id="testNext" aria-label="Next"><i class="fa-solid fa-arrow-right"></i></button>
      </div>
    </div>
  </section>

  <!-- ===== COMPARISON ===== -->
  <section class="section" id="compare">
    <div class="container">
      <div class="section-head reveal">
        <div><span class="eyebrow">the honest comparison</span>
          <h2 class="section-title">Why <b>Netcoder?</b></h2>
        </div>
      </div>
      <div class="compare-wrap reveal">
        <table class="compare-table">
          <thead>
            <tr>
              <th>Feature</th>
              <th class="col-net">Netcoder</th>
              <th>Traditional Institutes</th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <td>Live Projects</td>
              <td class="col-net yes"><i class="fa-solid fa-check"></i></td>
              <td class="no"><i class="fa-solid fa-xmark"></i></td>
            </tr>
            <tr>
              <td>Internship Support</td>
              <td class="col-net yes"><i class="fa-solid fa-check"></i></td>
              <td class="no"><i class="fa-solid fa-xmark"></i></td>
            </tr>
            <tr>
              <td>Portfolio Development</td>
              <td class="col-net yes"><i class="fa-solid fa-check"></i></td>
              <td class="no"><i class="fa-solid fa-xmark"></i></td>
            </tr>
            <tr>
              <td>Career Guidance</td>
              <td class="col-net yes"><i class="fa-solid fa-check"></i></td>
              <td class="no"><i class="fa-solid fa-xmark"></i></td>
            </tr>
            <tr>
              <td>Industry Mentors</td>
              <td class="col-net yes"><i class="fa-solid fa-check"></i></td>
              <td class="no"><i class="fa-solid fa-xmark"></i></td>
            </tr>
            <tr>
              <td>AI Tools Training</td>
              <td class="col-net yes"><i class="fa-solid fa-check"></i></td>
              <td class="no"><i class="fa-solid fa-xmark"></i></td>
            </tr>
            <tr>
              <td>Placement Support</td>
              <td class="col-net yes"><i class="fa-solid fa-check"></i></td>
              <td class="no"><i class="fa-solid fa-xmark"></i></td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
  </section>

  <!-- ===== FAQ ===== -->
  <section class="section" id="faq">
    <div class="container">
      <div class="section-head reveal section-head--centered">
        <span class="eyebrow">good questions</span>
        <h2 class="section-title">Frequently Asked <b>Questions</b></h2>
      </div>
      <div class="faq-list reveal" id="faqList"></div>
    </div>
  </section>

 

  <!-- ===== LEAD FORM ===== -->
   <!-- ===== LEAD FORM ===== -->
  <section class="section" id="leadform">
    <div class="container lead-grid">
      <div class="reveal">
        <span class="eyebrow">next step</span>
        <h2 class="section-title">Get Your Free, Personalised <b>Career Roadmap</b></h2>
        <p class="section-sub">Tell us a little about you - we'll map the right track, timeline, and outcome for your
          goals.</p>
        <ul class="lead-points">
          <li><i class="fa-solid fa-circle-check"></i> A 15-minute call with a career counsellor</li>
          <li><i class="fa-solid fa-circle-check"></i> A custom track and month-by-month plan</li>
          <li><i class="fa-solid fa-circle-check"></i> No obligation - completely free</li>
        </ul>
      </div>      <form class="lead-card reveal" id="contact" novalidate autocomplete="on">
        @csrf
        <input type="hidden" name="form_type" value="Career Roadmap Request" />
        <h3>Get Free Career Roadmap</h3>
        <p class="sub2">We'll reach out within 24 hours.</p>

        <div class="field" id="field_contactName">
          <label for="contactName">Full Name *</label>
          <input id="contactName" name="full_name" type="text" placeholder="e.g. Sahil Sandhu" required autocomplete="name" />
          <span class="field-error" id="err_contactName"></span>
        </div>

        <div class="field" id="field_contactPhone">
          <label for="contactPhone">Phone Number *</label>
          <input id="contactPhone" name="phone" type="tel" placeholder="10-digit Mobile (e.g. 9876543210)" maxlength="10" inputmode="numeric" required autocomplete="tel" oninput="this.value=this.value.replace(/[^0-9]/g,'').slice(0,10)" />
          <span class="field-error" id="err_contactPhone"></span>
        </div>

        <div class="field" id="field_contactEmail">
          <label for="contactEmail">Email Address *</label>
          <input id="contactEmail" name="email" type="email" placeholder="e.g. you@example.com" required autocomplete="email" />
          <span class="field-error" id="err_contactEmail"></span>
        </div>

        <div class="field" id="field_contactCity">
          <label for="contactCity">City *</label>
          <input id="contactCity" name="city" type="text" placeholder="e.g. Dharamshala, Kangra, Chandigarh" required autocomplete="address-level2" />
          <span class="field-error" id="err_contactCity"></span>
        </div>

        <div class="field" id="field_contactProgram">
          <label for="contactProgram">Interested Program *</label>
          <select id="contactProgram" name="program" required>
            <option value="">Select a program</option>
            <option value="Full Stack Web Development">Full Stack Web Development (6 Months)</option>
            <option value="Frontend Development">Frontend Development (6 Months)</option>
            <option value="Backend Development">Backend Development (6 Months)</option>
            <option value="UI/UX Design">UI/UX Design (4 Months)</option>
            <option value="Python Development">Python Development (6 Months)</option>
            <option value="Artificial Intelligence">Artificial Intelligence (6 Months)</option>
            <option value="Machine Learning">Machine Learning (6 Months)</option>
            <option value="Data Science">Data Science (6 Months)</option>
            <option value="Data Analytics">Data Analytics (6 Months)</option>
            <option value="Digital Marketing">Digital Marketing (6 Months)</option>
            <option value="Video Editing & Motion Graphics">Video Editing &amp; Motion Graphics (6 Months)</option>
            <option value="Gen AI & Creative Tools">Gen AI &amp; Creative Tools</option>
            <option value="Other">Other</option>
          </select>
          <span class="field-error" id="err_contactProgram"></span>
        </div>

        <button type="submit" class="btn btn-primary btn-block" id="contactSubmitBtn">
          Get Free Career Roadmap <i class="fa-solid fa-arrow-right"></i>
        </button>
        <p class="lead-note">By submitting, you agree to be contacted by Netcoder Technology.</p>
      </form>m>
    </div>
  </section>

  @include('partials.latest-blogs')

  <!-- ===== FINAL CTA ===== -->
  <section class="section" id="finalcta">
    <div class="container">
      <span class="eyebrow on-dark">your move</span>
      <h2>Your Front-End Career Starts With What You Build.</h2>
      <p class="sub">Join the 6-month Frontend Developer Bootcamp and leave with polished interfaces, real project
        experience, a portfolio recruiters can explore, and the confidence to ship your next idea.</p>
      <div class="finalcta-ctas">
        <a href="#" class="btn btn-primary" id="applyNowBtn2">Apply Now <i class="fa-solid fa-arrow-right"></i></a>
        <a href="https://wa.me/917590832055?text=Hi%20Netcoder%2C%20I%20want%20to%20book%20free%20frontend%20developer%20career%20counselling" target="_blank" rel="noopener" class="btn btn-ghost on-dark">Book Free Career Counselling</a>
      </div>
      <div class="finalcta-badges">
        <div><i class="fa-solid fa-shield-halved"></i> Mentorship-backed curriculum</div>
        <div><i class="fa-solid fa-user-group"></i> 500+ students trained</div>
        <div><i class="fa-solid fa-star"></i> 4.9/5 average rating</div>
      </div>
    </div>
  </section>

  <!-- ===== FOOTER ===== -->
  <footer>
    <div class="container">
      <div class="foot-grid">
        <div class="foot-about">
          <p>Netcoder Technology runs a 6-month career accelerator bootcamp helping students, graduates, and career
            switchers build real skills, real projects, and real careers in tech.</p>
          <div class="foot-social">
            <a href="https://www.linkedin.com/school/netcodertechnology/" aria-label="LinkedIn"><i
                class="fa-brands fa-linkedin-in"></i></a>
            <a href="https://www.instagram.com/netcodertechnology/" aria-label="Instagram"><i
                class="fa-brands fa-instagram"></i></a>
            <a href="https://www.facebook.com/netcodertechnology/" aria-label="YouTube"><i
                class="fa-brands fa-facebook-f"></i></a>
          </div>
        </div>
        <div>
          <h5>Courses</h5>
          <ul>
            <li><a href="#programs">Full Stack Development</a></li>
            <li><a href="#programs">UI/UX Design</a></li>
            <li><a href="#programs">Python Development</a></li>
            <li><a href="#programs">Data Science</a></li>
            <li><a href="#programs">Artificial Intelligence</a></li>
          </ul>
        </div>
        <div>
          <h5>Quick Links</h5>
          <ul>
            <li><a href="#journey">Curriculum</a></li>
            <li><a href="#projects">Projects</a></li>
            <li><a href="#testimonials">Testimonials</a></li>
            <li><a href="#faq">FAQ</a></li>
          </ul>
        </div>
        <div>
          <h5>Contact</h5>
          <ul class="foot-contact">
            <li><i class="fa-solid fa-location-dot"></i>Dharamshala Branch Office <br />1st Floor, above Gramin Bank,
              near Govt. ITI, Dari<br />Dharamshala (176057)</li>
            <li><i class="fa-solid fa-phone"></i> +91 7590832055</li>
            <li><i class="fa-solid fa-envelope"></i> info@netcoder.in</li>
            <li><i class="fa-solid fa-globe"></i> www.netcoder.in</li>
          </ul>
        </div>
      </div>
      <div class="foot-bottom">
        <span>© <span id="year"></span> Netcoder Technology. All rights reserved.</span>
        <span>Designed for the next generation of builders.</span>
      </div>
    </div>
  </footer>

  <!-- ===== BACK TO TOP ===== -->
  <button id="toTop" aria-label="Back to top"><i class="fa-solid fa-arrow-up"></i></button>

  <!-- ===== APPLY POPUP ===== -->
  <div class="popup-form-overlay" id="applyPopup">
    <div class="popup-form-box">
      <button class="popup-form-close" id="applyPopupClose">&times;</button>
      <h3>Apply Now</h3>
      <p class="sub">Fill in your details and we'll get back to you within 24 hours.</p>
      <form id="applyForm" novalidate autocomplete="on">
        @csrf
        <input type="hidden" name="form_type" value="Apply Now Request" />

        <div class="field" id="field_applyName">
          <label for="applyName">Full Name *</label>
          <input type="text" name="full_name" placeholder="e.g. Sahil Sandhu" required id="applyName" autocomplete="name" />
          <span class="field-error" id="err_applyName"></span>
        </div>

        <div class="field" id="field_applyPhone">
          <label for="applyPhone">Phone Number *</label>
          <input type="tel" name="phone" placeholder="10-digit Mobile (e.g. 9876543210)" maxlength="10" inputmode="numeric" required id="applyPhone" autocomplete="tel" oninput="this.value=this.value.replace(/[^0-9]/g,'').slice(0,10)" />
          <span class="field-error" id="err_applyPhone"></span>
        </div>

        <div class="field" id="field_applyEmail">
          <label for="applyEmail">Email Address *</label>
          <input type="email" name="email" placeholder="e.g. you@example.com" required id="applyEmail" autocomplete="email" />
          <span class="field-error" id="err_applyEmail"></span>
        </div>

        <div class="field" id="field_applyCity">
          <label for="applyCity">City *</label>
          <input type="text" name="city" placeholder="e.g. Dharamshala, Kangra, Chandigarh" required id="applyCity" autocomplete="address-level2" />
          <span class="field-error" id="err_applyCity"></span>
        </div>

        <div class="field" id="field_applyProgram">
          <label for="applyProgram">Interested Program *</label>
          <select required name="program" id="applyProgram">
            <option value="">Select a program</option>
            <option value="Full Stack Web Development">Full Stack Web Development (6 Months)</option>
            <option value="Frontend Development">Frontend Development (6 Months)</option>
            <option value="Backend Development">Backend Development (6 Months)</option>
            <option value="UI/UX Design">UI/UX Design (4 Months)</option>
            <option value="Python Development">Python Development (6 Months)</option>
            <option value="Artificial Intelligence">Artificial Intelligence (6 Months)</option>
            <option value="Machine Learning">Machine Learning (6 Months)</option>
            <option value="Data Science">Data Science (6 Months)</option>
            <option value="Data Analytics">Data Analytics (6 Months)</option>
            <option value="Digital Marketing">Digital Marketing (6 Months)</option>
            <option value="Video Editing & Motion Graphics">Video Editing &amp; Motion Graphics (6 Months)</option>
            <option value="Gen AI & Creative Tools">Gen AI &amp; Creative Tools</option>
            <option value="Other">Other</option>
          </select>
          <span class="field-error" id="err_applyProgram"></span>
        </div>

        <button type="submit" class="btn btn-primary" id="applySubmit">
          Submit Application <i class="fa-solid fa-arrow-right"></i>
        </button>
        <p class="lead-note">We'll reach out to you shortly. Your data is safe with us.</p>
      </form>
    </div>
  </div>

  <!-- ===== INVISIBLE RECAPTCHA CONTAINER FOR FIREBASE ===== -->
  <div id="recaptcha-container"></div>

  <!-- ===== FIREBASE OTP VERIFICATION POPUP MODAL ===== -->
  <div class="bootcamp-modal-overlay" id="bootcampOtpModal" style="display:none;" aria-hidden="true" role="dialog" aria-labelledby="bootcampOtpTitle">
    <div class="bootcamp-modal-card bootcamp-otp-card">
      <button type="button" class="bootcamp-modal-close" id="bootcampOtpClose" aria-label="Close OTP verification">&times;</button>
      
      <div class="bootcamp-otp-header">
        <div class="bootcamp-badge-icon">
          <i class="fa-solid fa-shield-halved"></i>
        </div>
        <h3 id="bootcampOtpTitle">Verify Mobile Number</h3>
        <p class="bootcamp-otp-sub">
          We have sent a 6-digit verification code to <strong id="bootcampOtpPhoneText">+91 0000000000</strong>
        </p>
        <button type="button" class="bootcamp-change-num-btn" id="bootcampChangeNumBtn">
          <i class="fa-solid fa-pen-to-square"></i> Change Mobile Number
        </button>
      </div>

      <div class="bootcamp-otp-boxes-wrap" id="bootcampOtpInputsWrap">
        <input type="text" class="bootcamp-otp-input" id="botp1" maxlength="1" inputmode="numeric" pattern="[0-9]*" autocomplete="one-time-code" aria-label="Digit 1" />
        <input type="text" class="bootcamp-otp-input" id="botp2" maxlength="1" inputmode="numeric" pattern="[0-9]*" aria-label="Digit 2" />
        <input type="text" class="bootcamp-otp-input" id="botp3" maxlength="1" inputmode="numeric" pattern="[0-9]*" aria-label="Digit 3" />
        <input type="text" class="bootcamp-otp-input" id="botp4" maxlength="1" inputmode="numeric" pattern="[0-9]*" aria-label="Digit 4" />
        <input type="text" class="bootcamp-otp-input" id="botp5" maxlength="1" inputmode="numeric" pattern="[0-9]*" aria-label="Digit 5" />
        <input type="text" class="bootcamp-otp-input" id="botp6" maxlength="1" inputmode="numeric" pattern="[0-9]*" aria-label="Digit 6" />
      </div>

      <div class="bootcamp-otp-status" id="bootcampOtpStatus" aria-live="polite"></div>

      <div class="bootcamp-otp-timer-row">
        <span id="bootcampTimerText">Resend OTP in <b id="bootcampTimerCount">30</b>s</span>
        <button type="button" id="bootcampResendOtpBtn" class="bootcamp-resend-btn" disabled>Resend OTP</button>
      </div>

      <button type="button" class="btn btn-primary btn-block" id="bootcampVerifyOtpBtn">
        <span>Verify &amp; Confirm Submission</span> <i class="fa-solid fa-check"></i>
      </button>

      <p class="bootcamp-security-note">
        <i class="fa-solid fa-lock"></i> Secured with Google Firebase OTP Authentication
      </p>
    </div>
  </div>

  <!-- ===== SUBMISSION SUCCESS CONFIRMATION MODAL ===== -->
  <div class="bootcamp-modal-overlay" id="bootcampSuccessModal" style="display:none;" aria-hidden="true" role="dialog" aria-labelledby="bootcampSuccessTitle">
    <div class="bootcamp-modal-card bootcamp-success-card">
      <button type="button" class="bootcamp-modal-close" id="bootcampSuccessClose" aria-label="Close confirmation">&times;</button>
      
      <div class="bootcamp-confetti-container" id="bootcampConfetti"></div>

      <div class="bootcamp-success-badge">
        <div class="bootcamp-success-badge-pulse"></div>
        <i class="fa-solid fa-check"></i>
      </div>

      <span class="bootcamp-success-tag">Request Received</span>
      <h3 class="bootcamp-success-title" id="bootcampSuccessTitle">Application Submitted!</h3>
      <p class="bootcamp-success-msg">
        Thank you, <strong id="successLeadName">Student</strong>! Your details have been successfully received by <strong>Netcoder Technology (netcoder.in)</strong>.
      </p>

      <div class="bootcamp-summary-card">
        <div class="summary-item">
          <div class="summary-icon"><i class="fa-solid fa-graduation-cap"></i></div>
          <div>
            <span class="summary-label">Program Track</span>
            <h5 id="successLeadProgram">Full Stack Web Development</h5>
          </div>
        </div>
        <div class="summary-item">
          <div class="summary-icon"><i class="fa-solid fa-phone"></i></div>
          <div>
            <span class="summary-label">Registered Mobile</span>
            <h5 id="successLeadPhone">+91 00000 00000</h5>
          </div>
        </div>
        <div class="summary-item highlight">
          <div class="summary-icon"><i class="fa-solid fa-headset"></i></div>
          <div>
            <span class="summary-label">What's Next</span>
            <p>Our expert career counselling team will reach out to you shortly from <strong>netcoder.in</strong> via Call or WhatsApp within 24 hours.</p>
          </div>
        </div>
      </div>

      <button type="button" class="btn btn-primary btn-block" id="bootcampSuccessOkBtn">
        Awesome, Thank You! <i class="fa-solid fa-check"></i>
      </button>

      <div class="bootcamp-success-footer">
        <span>Need urgent help? Call/WhatsApp: <a href="https://wa.me/917590832055?text=Hi%20Netcoder%2C%20I%20have%20submitted%20my%20bootcamp%20application" target="_blank" rel="noopener">+91 7590832055</a></span>
      </div>
    </div>
  </div>

  <!-- ============================================================ -->
  <!-- ===== JAVASCRIPT & FIREBASE SDKS ===== -->
  <!-- ============================================================ -->
  <script src="https://cdn.jsdelivr.net/npm/@emailjs/browser@4/dist/email.min.js"></script>
  <script src="https://www.gstatic.com/firebasejs/8.10.1/firebase-app.js"></script>
  <script src="https://www.gstatic.com/firebasejs/8.10.1/firebase-auth.js"></script>
  <script>window.BOOTCAMP_IMAGES_PATH = "{{ asset('bootcampimages') }}";</script>
  <script src="{{ asset('js/bootcamp.js') }}?v={{ file_exists(public_path('js/bootcamp.js')) ? filemtime(public_path('js/bootcamp.js')) : '20261015' }}"></script>
</body>

</html>