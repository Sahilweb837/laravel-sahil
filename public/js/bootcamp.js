(function() {
  'use strict';

  // ===== HELPER =====
  function qs(selector) { return document.querySelector(selector); }
  function qsa(selector) { return document.querySelectorAll(selector); }

  // ===== EMAILJS CONFIGURATION =====
  var EMAILJS_SERVICE_ID = 'service_4pkjbeq';
  var EMAILJS_TEMPLATE_ID = 'template_8mawlzs';
  var EMAILJS_PUBLIC_KEY = 'sWqsm6_Y7qYXpXXRm';

  var emailJSReady = false;

  if (window.emailjs) {
    emailjs.init({ publicKey: EMAILJS_PUBLIC_KEY });
    emailJSReady = true;
  } else {
    console.error('EmailJS SDK not loaded. Check the EmailJS script URL.');
  }

  // ===== FORM STATUS MESSAGE =====
  function showFormMessage(form, message, success) {
    var status = form.querySelector('.emailjs-status');
    if (!status) {
      status = document.createElement('p');
      status.className = 'emailjs-status';
      status.setAttribute('role', 'status');
      status.setAttribute('aria-live', 'polite');
      status.style.cssText = 'margin-top:12px;font-size:14px;font-weight:600;';
      form.appendChild(status);
    }
    status.textContent = message;
    status.style.color = success ? '#16803c' : '#d93025';
  }

  // ===== SEND EMAIL =====
  function sendEmail(form, button, successText) {
    if (!emailJSReady || !window.emailjs) {
      showFormMessage(form, 'Email service is unavailable. Please try again later.', false);
      return;
    }

    if (!form.reportValidity()) return;

    button.disabled = true;
    button.dataset.original = button.dataset.original || button.innerHTML;
    var original = button.dataset.original;
    button.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Sending...';

    emailjs.sendForm(EMAILJS_SERVICE_ID, EMAILJS_TEMPLATE_ID, form)
      .then(function() {
        showFormMessage(form, '✓ ' + successText, true);
        button.innerHTML = '<i class="fa-solid fa-check"></i> ' + successText;
        form.reset();
        setTimeout(function() {
          button.innerHTML = original;
          button.disabled = false;
        }, 2500);
      }, function(error) {
        console.error('EmailJS error:', error);
        showFormMessage(form, 'Unable to send your request. Please check your connection and try again.', false);
        button.innerHTML = original;
        button.disabled = false;
      });
  }

  // ===== INIT =====
  function init() {

    // ===== YEAR =====
    var yearEl = document.getElementById('year');
    if (yearEl) yearEl.textContent = new Date().getFullYear();

    // ===== NAV =====
    var nav = document.getElementById('nav');
    var toTopBtn = document.getElementById('toTop');
    window.addEventListener('scroll', function() {
      var scrolled = window.scrollY > 40;
      nav.classList.toggle('scrolled', scrolled);
      toTopBtn.classList.toggle('show', window.scrollY > 700);
    }, { passive: true });
    toTopBtn.addEventListener('click', function() {
      window.scrollTo({ top: 0, behavior: 'smooth' });
    });

    // ===== HERO SKILL BARS =====
    window.addEventListener('load', function() {
      setTimeout(function() {
        qsa('.bb-bar i').forEach(function(bar) {
          var w = bar.style.getPropertyValue('--w');
          bar.style.width = w;
        });
      }, 400);
    });

    // ===== HERO SLIDER =====
    var heroSlides = qsa('.hero-slide');
    var heroDots = qsa('.hero-dot');
    var heroPortfolioUrl = document.getElementById('heroPortfolioUrl');
    var heroCurrentIndex = 0;

    function updateHeroSlide(index) {
      if (!heroSlides.length) return;
      heroCurrentIndex = (index + heroSlides.length) % heroSlides.length;
      heroSlides.forEach(function(slide, i) {
        slide.classList.toggle('is-active', i === heroCurrentIndex);
      });
      heroDots.forEach(function(dot, i) {
        dot.classList.toggle('is-active', i === heroCurrentIndex);
        dot.setAttribute('aria-pressed', i === heroCurrentIndex ? 'true' : 'false');
      });
      var activeSlide = heroSlides[heroCurrentIndex];
      if (heroPortfolioUrl && activeSlide) {
        heroPortfolioUrl.innerHTML = '<i class="fa-solid fa-lock"></i> ' + (activeSlide.dataset.url || 'netcoder.in/portfolio/aditya');
      }
    }

    heroDots.forEach(function(dot, index) {
      dot.addEventListener('click', function() {
        updateHeroSlide(index);
      });
    });

    if (heroSlides.length > 1) {
      setInterval(function() {
        updateHeroSlide(heroCurrentIndex + 1);
      }, 3200);
    }

    // ===== SCROLL REVEAL =====
    var revealEls = qsa('.reveal');
    var revealObserver = new IntersectionObserver(function(entries) {
      entries.forEach(function(entry) {
        if (entry.isIntersecting) {
          entry.target.classList.add('in');
          revealObserver.unobserve(entry.target);
        }
      });
    }, { threshold: 0.15 });
    revealEls.forEach(function(el) { revealObserver.observe(el); });

    // ===== COUNTERS =====
    var counters = qsa('.trust-stat .num');
    var counterObserver = new IntersectionObserver(function(entries) {
      entries.forEach(function(entry) {
        if (!entry.isIntersecting) return;
        var el = entry.target;
        var target = parseInt(el.dataset.count, 10);
        var suffix = el.dataset.suffix || '';
        var current = 0;
        var duration = 1400;
        var startTime = performance.now();
        function updateCounter(now) {
          var progress = Math.min(1, (now - startTime) / duration);
          var eased = 1 - Math.pow(1 - progress, 3);
          current = Math.round(target * eased);
          el.textContent = current + suffix;
          if (progress < 1) requestAnimationFrame(updateCounter);
        }
        requestAnimationFrame(updateCounter);
        counterObserver.unobserve(el);
      });
    }, { threshold: 0.4 });
    counters.forEach(function(c) { counterObserver.observe(c); });

    // ===== TIMELINE =====
    var timelineFill = document.getElementById('timelineFill');
    var tlItems = qsa('.tl-item');
    var tlObserver = new IntersectionObserver(function(entries) {
      entries.forEach(function(entry) {
        if (entry.isIntersecting) entry.target.classList.add('in');
      });
    }, { threshold: 0.4 });
    tlItems.forEach(function(item) { tlObserver.observe(item); });

    function updateTimelineFill() {
      if (!timelineFill) return;
      var timelineEl = document.getElementById('timeline');
      if (!timelineEl) return;
      var rect = timelineEl.getBoundingClientRect();
      var vh = window.innerHeight;
      var total = rect.height;
      var progress = (vh * 0.75 - rect.top) / total;
      progress = Math.max(0, Math.min(1, progress));
      timelineFill.style.height = (progress * 100) + '%';
    }
    window.addEventListener('scroll', updateTimelineFill, { passive: true });
    window.addEventListener('resize', updateTimelineFill);
    updateTimelineFill();

    // ===== DATA: PROGRAMS =====
    var programsData = [
      { icon: 'fa-code', name: 'Full Stack Web Development', outcome: 'Full Stack Developer', duration: '6 Months',
        skills: ['HTML/CSS', 'JavaScript', 'React', 'Node.js'], salary: '₹3.5 - 7 LPA' },
      { icon: 'fa-window-maximize', name: 'Frontend Development', outcome: 'Frontend Developer', duration: '6 Months',
        skills: ['HTML/CSS', 'JS', 'React', 'Tailwind'], salary: '₹3 - 6 LPA' },
      { icon: 'fa-server', name: 'Backend Development', outcome: 'Backend Developer', duration: '6 Months',
        skills: ['Node.js', 'PHP', 'REST APIs', 'SQL'], salary: '₹3.5 - 6.5 LPA' },
      { icon: 'fa-pen-nib', name: 'UI/UX Design', outcome: 'UI/UX Designer', duration: '4 Months',
        skills: ['Wireframing', 'Prototyping', 'User Research'], salary: '₹3 - 6 LPA' },
      { icon: 'fa-python', name: 'Python Development', outcome: 'Python Developer', duration: '6 Months',
        skills: ['Python', 'OOP', 'APIs', 'Automation'], salary: '₹3.5 - 6.5 LPA' },
      { icon: 'fa-brain', name: 'Artificial Intelligence', outcome: 'AI Engineer', duration: '6 Months',
        skills: ['Python', 'Neural Nets', 'LLMs'], salary: '₹5 - 10 LPA' },
      { icon: 'fa-robot', name: 'Machine Learning', outcome: 'ML Engineer', duration: '6 Months',
        skills: ['Python', 'ML Models', 'Statistics'], salary: '₹5 - 9 LPA' },
      { icon: 'fa-chart-line', name: 'Data Science', outcome: 'Data Scientist', duration: '6 Months',
        skills: ['Python', 'Statistics', 'ML', 'Viz'], salary: '₹4.5 - 9 LPA' },
      { icon: 'fa-chart-simple', name: 'Data Analytics', outcome: 'Data Analyst', duration: '6 Months',
        skills: ['Excel', 'SQL', 'Power BI', 'Viz'], salary: '₹3 - 6 LPA' },
      { icon: 'fa-bullhorn', name: 'Digital Marketing', outcome: 'Digital Marketer', duration: '6 Months',
        skills: ['SEO', 'Ads', 'Analytics', 'Content'], salary: '₹2.5 - 5.5 LPA' },
      { icon: 'fa-film', name: 'Video Editing & Motion Graphics', outcome: 'Video Editor / Motion Designer',
        duration: '6 Months', skills: ['Premiere Pro', 'After Effects', 'Cinema 4D'], salary: '₹2.5 - 5 LPA' },
      { icon: 'fa-robot', name: 'Gen AI & Creative Tools', outcome: 'AI Creative Specialist', duration: '6 Months',
        skills: ['ChatGPT', 'Midjourney', 'Runway ML', 'AI Workflows'], salary: '₹3 - 6 LPA' }
    ];

    var programsGrid = document.getElementById('programsGrid');
    if (programsGrid) {
      programsData.forEach(function(p, i) {
        var iconClass = p.icon;
        if (p.icon === 'fa-python') iconClass = 'fa-brands fa-python';
        else if (p.icon === 'fa-film') iconClass = 'fa-solid fa-film';
        else if (p.icon === 'fa-robot' && p.name.indexOf('Gen AI') !== -1) iconClass = 'fa-solid fa-robot';
        else if (p.icon === 'fa-brain') iconClass = 'fa-solid fa-brain';
        else if (p.icon === 'fa-chart-line') iconClass = 'fa-solid fa-chart-line';
        else if (p.icon === 'fa-chart-simple') iconClass = 'fa-solid fa-chart-simple';
        else if (p.icon === 'fa-bullhorn') iconClass = 'fa-solid fa-bullhorn';
        else iconClass = 'fa-solid ' + p.icon;

        var skillsHtml = p.skills.map(function(s) { return '<span>' + s + '</span>'; }).join('');
        var html = '<div class="prog-card card reveal" style="--i:' + (i % 3) + '">' +
          '<div class="prog-top"><div class="prog-ico"><i class="' + iconClass + '"></i></div><span class="prog-duration">' + p.duration + '</span></div>' +
          '<h4>' + p.name + '</h4><div class="outcome">' + p.outcome + '</div>' +
          '<div class="prog-skills">' + skillsHtml + '</div>' +
          '<div class="prog-foot"><div class="prog-salary">' + p.salary + '<span>Expected Salary</span></div><a href="#leadform" class="btn-text">Learn more <i class="fa-solid fa-arrow-right"></i></a></div>' +
          '</div>';
        programsGrid.insertAdjacentHTML('beforeend', html);
      });
      qsa('#programsGrid .reveal').forEach(function(el) { revealObserver.observe(el); });
    }

    // ===== DATA: PROJECTS =====
    var projectsData = [
      { icon: 'fa-cart-shopping', seed: 'ecommerce', name: 'E-Commerce Website', tech: 'React - Node.js - MongoDB',
        out: 'Full storefront with cart, checkout, and admin panel.' },
      { icon: 'fa-utensils', seed: 'restaurant', name: 'Restaurant Management System', tech: 'PHP - MySQL - JavaScript',
        out: 'Order tracking, table management, and billing.' },
      { icon: 'fa-users-gear', seed: 'crm', name: 'CRM Software', tech: 'React - Node.js - SQL',
        out: 'Lead pipelines, contact tracking, and reporting.' },
      { icon: 'fa-school', seed: 'student-mgmt', name: 'Student Management System', tech: 'Python - MySQL',
        out: 'Attendance, grading, and student records.' },
      { icon: 'fa-comment-dots', seed: 'ai-chatbot', name: 'AI Chatbot', tech: 'Python - NLP - APIs',
        out: 'Conversational assistant trained on custom data.' },
      { icon: 'fa-id-card', seed: 'portfolio', name: 'Portfolio Website', tech: 'HTML - CSS - JavaScript',
        out: 'Personal site to showcase your projects.' },
      { icon: 'fa-chart-pie', seed: 'analytics', name: 'Data Analytics Dashboard', tech: 'Power BI - Python',
        out: 'Interactive dashboards from real datasets.' },
      { icon: 'fa-boxes-stacked', seed: 'inventory', name: 'Inventory Management System', tech: 'React - Node.js - MySQL',
        out: 'Stock tracking with low-stock alerts.' },
      { icon: 'fa-calendar-check', seed: 'events', name: 'Event Management System', tech: 'PHP - MySQL',
        out: 'Event creation, RSVPs, and scheduling.' },
      { icon: 'fa-swatchbook', seed: 'uxcase', name: 'UI/UX Case Studies', tech: 'Figma - Adobe XD',
        out: 'End-to-end design case studies for your portfolio.' }
    ];
    var projectsGrid = document.getElementById('projectsGrid');
    if (projectsGrid) {
      projectsData.forEach(function(p, i) {
        var html = '<div class="proj-card card reveal" style="--i:' + (i % 3) + '">' +
          '<div class="proj-thumb"><img src="https://picsum.photos/seed/netcoder-' + p.seed + '/500/340" alt="' + p.name + '" loading="lazy" /><div class="badge-ico"><i class="fa-solid ' + p.icon + '"></i></div></div>' +
          '<div class="proj-body"><h4>' + p.name + '</h4><div class="tech">' + p.tech + '</div><p>' + p.out + '</p></div>' +
          '</div>';
        projectsGrid.insertAdjacentHTML('beforeend', html);
      });
      qsa('#projectsGrid .reveal').forEach(function(el) { revealObserver.observe(el); });
    }

    // ===== TOOLS =====
    var toolsData = [
      ['fa-brands fa-html5', 'HTML5'], ['fa-brands fa-css3-alt', 'CSS3'], ['fa-brands fa-js', 'JavaScript'],
      ['fa-brands fa-bootstrap', 'Bootstrap'], ['fa-solid fa-wind', 'Tailwind CSS'], ['fa-brands fa-react', 'React'],
      ['fa-brands fa-node', 'Node.js'], ['fa-brands fa-php', 'PHP'], ['fa-brands fa-python', 'Python'],
      ['fa-solid fa-database', 'MySQL'], ['fa-solid fa-leaf', 'MongoDB'], ['fa-brands fa-git-alt', 'Git'],
      ['fa-brands fa-github', 'GitHub'], ['fa-brands fa-figma', 'Figma'], ['fa-solid fa-vector-square', 'Adobe XD'],
      ['fa-solid fa-paintbrush', 'Canva'], ['fa-solid fa-chart-column', 'Power BI'],
      ['fa-solid fa-network-wired', 'TensorFlow'], ['fa-solid fa-comments', 'ChatGPT'],
      ['fa-solid fa-wand-magic-sparkles', 'AI Tools'], ['fa-solid fa-film', 'Premiere Pro'],
      ['fa-solid fa-clapperboard', 'After Effects']
    ];
    var toolsTrack = document.getElementById('toolsTrack');
    if (toolsTrack) {
      var allTools = toolsData.concat(toolsData);
      allTools.forEach(function(tool) {
        toolsTrack.insertAdjacentHTML('beforeend',
          '<div class="tool-chip"><i class="' + tool[0] + '"></i>' + tool[1] + '</div>'
        );
      });
    }

    // ===== MENTORS =====
    var mentorsData = [
      { name: 'Nitin Kapoor', role: 'Managing Director', exp: 'Leadership & Creative Tech Mentor',
        photo: '', tags: ['Leadership', 'Frontend Careers', 'Portfolio Reviews'],
        color: 'linear-gradient(135deg,#ff5532,#e2431f)' },
      { name: 'Samar Kapoor', role: 'UI/UX & Video Editing', exp: 'Design & Media Trainer',
        photo: '', tags: ['UI/UX', 'Video Editing'], color: 'linear-gradient(135deg,#4b6bff,#3a4fd8)' },
      { name: 'Aman Dogra', role: 'AutoCAD Mentor', exp: 'CAD & Drafting Trainer',
        photo: '', tags: ['AutoCAD', '2D/3D Drafting'],
        color: 'linear-gradient(135deg,#18b47b,#0f9d67)' },
      { name: 'Prayerna Awasthi', role: 'Communication & Interview Prep', exp: 'Soft Skills & Interview Coach',
        photo: '', tags: ['Communication', 'Interview Prep', 'Personality Dev'],
        color: 'linear-gradient(135deg,#e2431f,#ff8a68)' },
      { name: 'Sanjeev Kapoor', role: 'Full Stack Development', exp: 'Full Stack Trainer',
        photo: '', tags: ['React', 'Node.js', 'MongoDB'], color: 'linear-gradient(135deg,#ffb648,#e2431f)' },
      { name: 'Vivek Rathord', role: 'Full Stack Development', exp: 'Full Stack Trainer',
        photo: '', tags: ['React', 'Node.js', 'MongoDB'], color: 'linear-gradient(135deg,#ffb648,#e2431f)' },
      { name: 'Sahil Sandhu', role: 'Full Stack Development', exp: 'Full Stack & Cloud Trainer',
        photo: '', tags: ['React', 'Python', 'AWS'], color: 'linear-gradient(135deg,#8b5cf6,#5b3fd8)' },
      { name: 'Anuj Thakur', role: 'Motion Graphics & Graphic Designing', exp: 'Motion Design Trainer',
        photo: '', tags: ['After Effects', 'Premiere Pro'],
        color: 'linear-gradient(135deg,#4b6bff,#18b47b)' }
    ];
    var mentorsGrid = document.getElementById('mentorsGrid');
    if (mentorsGrid) {
      mentorsData.forEach(function(m, i) {
        var initials = m.name.split(' ').map(function(w) { return w[0]; }).join('').slice(0, 2);
        var tagsHtml = m.tags.map(function(t) { return '<span>' + t + '</span>'; }).join('');
        var avatarHtml = '<div class="mentor-avatar" style="background:' + (m.photo ? 'transparent' : m.color) + '">' +
          (m.photo ? '<img src="' + m.photo + '" alt="' + m.name + '" />' : initials) +
          '</div>';
        var html = '<div class="mentor-card reveal" style="--i:' + i + '">' +
          avatarHtml +
          '<h4>' + m.name + '</h4><div class="role">' + m.role + '</div><div class="exp">' + m.exp + '</div>' +
          '<div class="mentor-tags">' + tagsHtml + '</div>' +
          '<a href="#" class="mentor-li" aria-label="LinkedIn"><i class="fa-brands fa-linkedin-in"></i></a>' +
          '</div>';
        mentorsGrid.insertAdjacentHTML('beforeend', html);
      });
      qsa('#mentorsGrid .reveal').forEach(function(el) { revealObserver.observe(el); });
    }

    // ===== VIDEO TESTIMONIALS =====
    var videoData = [
      { name: 'Pallvi Sharma', videoId: 'pxlXyaw5Hag' },
      { name: 'Shivani', videoId: '9xIhO56gEsY' }
    ];
    var testimonialsGrid = document.getElementById('testimonialsGrid');
    if (testimonialsGrid) {
      var playIcon = '<svg viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>';
      videoData.forEach(function(t) {
        var card = document.createElement('div');
        card.className = 'video-card';
        card.innerHTML =
          '<img src="https://img.youtube.com/vi/' + t.videoId + '/hqdefault.jpg" alt="' + t.name + ' testimonial video thumbnail" />' +
          '<div class="watch-row"><div class="play-badge">' + playIcon + '</div><span class="watch-label">Watch video</span></div>' +
          '<div class="card-footer"><p class="person-name">' + t.name + '</p></div>';
        card.addEventListener('click', function() { openVideoPopup(t.videoId, t.name); });
        testimonialsGrid.appendChild(card);
      });
    }

    // ===== VIDEO POPUP =====
    var popupOverlay = document.getElementById('popupOverlay');
    var popupBox = document.getElementById('popupBox');
    var popupClose = document.getElementById('popupClose');
    function openVideoPopup(videoId, name) {
      if (!popupOverlay || !popupBox) return;
      var iframe = document.createElement('iframe');
      iframe.src = 'https://www.youtube.com/embed/' + videoId + '?autoplay=1&rel=0&playsinline=1';
      iframe.title = name + ' testimonial video';
      iframe.referrerPolicy = 'strict-origin-when-cross-origin';
      iframe.allow = 'accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture';
      iframe.allowFullscreen = true;
      var existingIframes = popupBox.querySelectorAll('iframe, .popup-msg');
      existingIframes.forEach(function(el) { el.remove(); });
      popupBox.appendChild(iframe);
      popupOverlay.classList.add('open');
    }
    function closeVideoPopup() {
      if (!popupOverlay || !popupBox) return;
      popupOverlay.classList.remove('open');
      var existingContent = popupBox.querySelectorAll('iframe, .popup-msg');
      existingContent.forEach(function(el) { el.remove(); });
    }
    if (popupClose) popupClose.addEventListener('click', closeVideoPopup);
    if (popupOverlay) popupOverlay.addEventListener('click', function(e) { if (e.target === popupOverlay) closeVideoPopup(); });
    document.addEventListener('keydown', function(e) { if (e.key === 'Escape') closeVideoPopup(); });

    // ===== GOOGLE REVIEWS =====
    var GOOGLE_REVIEWS_URL =
      'https://www.google.com/search?q=netcoder&rlz=1C1CHBF_enIN1134IN1135&oq=netcoder&gs_lcrp=EgZjaHJvbWUyBggAEEUYOTIGCAEQRRg8MhAIAhAuGK8BGMcBGIAEGI4FMgYIAxBFGDwyBggEEEUYPDIGCAUQRRg8MgYIBhBFGDwyBggHEEUYQdIBCDE4MDRqMGo0qAIAsAIB&sourceid=chrome&source=chrome.ob&ie=UTF-8#lrd=0x391b5103c6cf2421:0x13d20e093af94db9,1,,,';
    var reviewsData = [
      { name: 'Muskan Choudhary', photo: './bootcampimages/muskan.png', prog: 'Web Designing & Graphic Designing', time: '2 months ago', rating: 5,
        text: 'I have been studying at Netcoder Technology for the last 12 months, and my experience has been excellent. The trainers are knowledgeable, supportive, and always ready to help. I learned Web Designing and Graphic Designing with practical training and real projects.',
        color: 'linear-gradient(135deg,#ff5532,#e2431f)' },
      { name: 'Arushi Dhiman', prog: 'Graphic Designing', time: '2 months ago', rating: 5,
        text: 'I completed a 6-month Graphic Designing course from Netcoder Technology. During the course, I learned industry-standard design tools such as Adobe Photoshop and Adobe Illustrator, along with branding, typography, logo design, and social media creatives.',
        color: 'linear-gradient(135deg,#4b6bff,#3a4fd8)' },
      { name: 'Elite Modeling agency', prog: 'Digital Marketing', time: '5 months ago', rating: 5,
        text: 'Had a great experience learning at Netcoder Technology, Dharamshala. The Digital Marketing Course is well-structured and covers important modules like SEO, PPC, Social Media Marketing, Content Marketing, and Google Analytics. The trainers were practical and supportive throughout the learning journey.',
        color: 'linear-gradient(135deg,#18b47b,#0f9d67)' },
      { name: 'Kritika Rihalia', photo: './bootcampimages/kritika.png', prog: 'Web & Graphic Designing', time: '2 months ago', rating: 5,
        text: 'I have been studying here for the past 11 months and have had a great experience. I am doing the Web and Graphic Designing course, and despite coming from a Humanities background, I found it easy to learn because of the supportive and structured teaching environment.',
        color: 'linear-gradient(135deg,#ffb648,#e2431f)' },
      { name: 'Abhishek', photo: './bootcampimages/abhishek.png', prog: 'Data Science', time: '6 months ago', rating: 5,
        text: 'I am currently pursuing the Data Science program at this institute, and my experience has been truly excellent. The course is well-structured and designed to build both strong theoretical foundations and practical, industry-ready skills.',
        color: 'linear-gradient(135deg,#8b5cf6,#5b3fd8)' }
    ];

    var sliderTrack = document.getElementById('testimonialsSliderTrack');
    var slides = [];
    if (sliderTrack) {
      reviewsData.forEach(function(t) {
        var initials = t.name.split(' ').map(function(w) { return w[0]; }).join('').slice(0, 2).toUpperCase();
        var starsHtml = '';
        for (var i = 0; i < t.rating; i++) starsHtml += '<i class="fa-solid fa-star"></i>';
        for (var j = t.rating; j < 5; j++) starsHtml += '<i class="fa-regular fa-star"></i>';
        var slide = document.createElement('div');
        slide.className = 'testimonial-slide';
        var avatarHtml = t.photo
          ? '<img class="review-photo" src="' + t.photo + '" alt="' + t.name + '" />'
          : '<div class="avatar" style="background:' + t.color + '">' + initials + '</div>';
        slide.innerHTML =
          '<div class="stars"><span>' + starsHtml + '</span><i class="fa-brands fa-google g-badge" title="Google Review"></i></div>' +
          '<div class="text">"' + t.text + '"</div>' +
          '<div class="author">' + avatarHtml + '<div class="info"><b>' + t.name + '</b><span>' + t.prog + ' · ' + t.time + '</span></div></div>' +
          '<a class="readmore" href="' + GOOGLE_REVIEWS_URL +
          '" target="_blank" rel="noopener">Read full review on Google <i class="fa-solid fa-arrow-up-right-from-square" style="font-size:10px;"></i></a>';
        sliderTrack.appendChild(slide);
      });
      slides = sliderTrack.querySelectorAll('.testimonial-slide');
    }

    // ===== SLIDER LOGIC (Auto-play, infinite) =====
    var slideIndex = 0;
    var prevBtn = document.getElementById('testPrev');
    var nextBtn = document.getElementById('testNext');
    var autoSlideInterval;

    function getVisibleSlides() {
      if (window.innerWidth <= 640) return 1;
      if (window.innerWidth <= 980) return 2;
      return 3;
    }

    function getSlideWidth() {
      if (slides.length === 0) return 0;
      var gap = 24;
      return slides[0].getBoundingClientRect().width + gap;
    }

    function updateSlider() {
      if (!sliderTrack || slides.length === 0) return;
      var visible = getVisibleSlides();
      var maxIndex = Math.max(0, slides.length - visible);
      if (slideIndex > maxIndex) slideIndex = 0;
      if (slideIndex < 0) slideIndex = maxIndex;
      var slideWidth = getSlideWidth();
      sliderTrack.style.transform = 'translateX(-' + (slideIndex * slideWidth) + 'px)';
    }

    function nextSlide() {
      var visible = getVisibleSlides();
      var maxIndex = Math.max(0, slides.length - visible);
      if (slideIndex < maxIndex) { slideIndex++; } else { slideIndex = 0; }
      updateSlider();
    }

    function prevSlide() {
      var visible = getVisibleSlides();
      var maxIndex = Math.max(0, slides.length - visible);
      if (slideIndex > 0) { slideIndex--; } else { slideIndex = maxIndex; }
      updateSlider();
    }

    function startAutoSlide() {
      stopAutoSlide();
      autoSlideInterval = setInterval(nextSlide, 5000);
    }

    function stopAutoSlide() {
      if (autoSlideInterval) { clearInterval(autoSlideInterval); autoSlideInterval = null; }
    }

    if (nextBtn) nextBtn.addEventListener('click', function() { nextSlide(); startAutoSlide(); });
    if (prevBtn) prevBtn.addEventListener('click', function() { prevSlide(); startAutoSlide(); });

    window.addEventListener('resize', function() {
      slideIndex = 0;
      updateSlider();
      startAutoSlide();
    });

    var sliderWrap = document.querySelector('.testimonials-slider-wrap');
    if (sliderWrap) {
      sliderWrap.addEventListener('mouseenter', stopAutoSlide);
      sliderWrap.addEventListener('mouseleave', startAutoSlide);
    }

    setTimeout(function() {
      updateSlider();
      startAutoSlide();
    }, 300);

    // ===== FAQ =====
    var faqsData = [
      { q: 'Is this bootcamp beginner-friendly?', a: 'Yes. We start from the absolute basics and build up, so no prior coding experience is required to join.' },
      { q: 'Will I receive a certificate?', a: 'You will receive a Training Certificate and an Internship Certificate.' },
      { q: 'Are internships included?', a: 'Yes - every track includes a structured internship component with real company-style projects.' },
      { q: 'Will I work on live projects?', a: 'Absolutely. Every month includes hands-on builds, and you will ship a capstone project by month six.' },
      { q: 'Do you provide placement support?', a: 'Yes, including resume building, LinkedIn optimization, mock interviews, and placement assistance.' },
      { q: 'What if I have no coding experience?', a: 'That is the majority of our students. Month one is dedicated entirely to foundations.' },
      { q: 'Are classes online or offline?', a: 'We offer both online live sessions and offline batches depending on your location - ask your counsellor.' },
      { q: 'How do I enroll?', a: 'Fill out the "Get Free Career Roadmap" form on this page, or click Apply Now to start your application.' }
    ];
    var faqList = document.getElementById('faqList');
    if (faqList) {
      faqsData.forEach(function(f) {
        var html = '<div class="faq-item"><button class="faq-q"><span>' + f.q + '</span><i class="fa-solid fa-plus"></i></button><div class="faq-a"><p>' + f.a + '</p></div></div>';
        faqList.insertAdjacentHTML('beforeend', html);
      });
      qsa('.faq-q').forEach(function(btn) {
        btn.addEventListener('click', function() {
          var item = btn.parentElement;
          var answer = item.querySelector('.faq-a');
          var isOpen = item.classList.contains('open');
          qsa('.faq-item.open').forEach(function(openItem) {
            openItem.classList.remove('open');
            openItem.querySelector('.faq-a').style.maxHeight = null;
          });
          if (!isOpen) {
            item.classList.add('open');
            answer.style.maxHeight = answer.scrollHeight + 'px';
          }
        });
      });
    }

    // ===== APPLY POPUP =====
    var applyPopup = document.getElementById('applyPopup');
    var applyPopupClose = document.getElementById('applyPopupClose');
    var applyBtns = qsa('#applyNowBtn, #applyNowBtn2');

    function openApplyPopup() {
      if (applyPopup) applyPopup.classList.add('open');
      document.body.style.overflow = 'hidden';
    }
    function closeApplyPopup() {
      if (applyPopup) applyPopup.classList.remove('open');
      document.body.style.overflow = '';
    }

    applyBtns.forEach(function(btn) {
      btn.addEventListener('click', function(e) {
        e.preventDefault();
        openApplyPopup();
      });
    });

    if (applyPopupClose) applyPopupClose.addEventListener('click', closeApplyPopup);
    if (applyPopup) applyPopup.addEventListener('click', function(e) { if (e.target === applyPopup) closeApplyPopup(); });
    document.addEventListener('keydown', function(e) { if (e.key === 'Escape') closeApplyPopup(); });

    // ===== LEAD FORM =====
    var contactForm = document.getElementById('contact');
    if (contactForm) {
      contactForm.addEventListener('submit', function(e) {
        e.preventDefault();
        var form = this;
        var button = form.querySelector('button[type="submit"]');
        sendEmail(form, button, 'Message Sent! Our team will contact you soon.');
      });
    }

    // ===== APPLY FORM =====
    var applyForm = document.getElementById('applyForm');
    if (applyForm) {
      applyForm.addEventListener('submit', function(e) {
        e.preventDefault();
        var form = this;
        var button = document.getElementById('applySubmit');
        sendEmail(form, button, 'Message Sent! Our team will contact you soon.');
        closeApplyPopup();
      });
    }
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', init);
  } else {
    init();
  }
})();