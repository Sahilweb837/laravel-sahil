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

    // ===== FIREBASE CONFIGURATION =====
    var firebaseConfig = {
      apiKey: "AIzaSyBGHd5l5nLwqsK3tqZwZrfFkrsvQyxW6rk",
      authDomain: "demoform-netcoder-website.firebaseapp.com",
      projectId: "demoform-netcoder-website",
      storageBucket: "demoform-netcoder-website.firebasestorage.app",
      messagingSenderId: "755574278305",
      appId: "1:755574278305:web:d44565fdf35cc62202c8e0",
      measurementId: "G-BWFCRTJWQG"
    };

    function initFirebase() {
      if (window.firebase && !window.firebase.apps.length) {
        try {
          window.firebase.initializeApp(firebaseConfig);
        } catch (e) {
          console.error('Firebase init error:', e);
        }
      }
    }

    // ===== MODAL & FORM STATE =====
    var pendingSubmission = null;
    var confirmationResult = null;
    var isAutoVerifying = false;
    var countdownInterval = null;
    var webOtpAbortController = null;
    var otpBoxIds = ['botp1', 'botp2', 'botp3', 'botp4', 'botp5', 'botp6'];

    var bootcampOtpModal      = document.getElementById('bootcampOtpModal');
    var bootcampSuccessModal  = document.getElementById('bootcampSuccessModal');
    var bootcampOtpClose      = document.getElementById('bootcampOtpClose');
    var bootcampSuccessClose  = document.getElementById('bootcampSuccessClose');
    var bootcampSuccessOkBtn  = document.getElementById('bootcampSuccessOkBtn');
    var bootcampChangeNumBtn  = document.getElementById('bootcampChangeNumBtn');
    var bootcampResendOtpBtn  = document.getElementById('bootcampResendOtpBtn');
    var bootcampVerifyOtpBtn  = document.getElementById('bootcampVerifyOtpBtn');
    var bootcampOtpStatus     = document.getElementById('bootcampOtpStatus');

    function openOtpModal(phone) {
      if (!bootcampOtpModal) return;
      var phoneDisplay = document.getElementById('bootcampOtpPhoneText');
      if (phoneDisplay) phoneDisplay.textContent = '+91 ' + phone;
      bootcampOtpModal.style.display = 'flex';
      document.body.style.overflow = 'hidden';
      resetOtpBoxes();
    }

    function closeOtpModal() {
      if (!bootcampOtpModal) return;
      bootcampOtpModal.style.display = 'none';
      document.body.style.overflow = '';
      if (webOtpAbortController) {
        try { webOtpAbortController.abort(); } catch (e) {}
        webOtpAbortController = null;
      }
      clearInterval(countdownInterval);
    }

    function openSuccessModal(payload) {
      closeOtpModal();
      if (!bootcampSuccessModal) return;
      var nameEl = document.getElementById('successLeadName');
      var progEl = document.getElementById('successLeadProgram');
      var phoneEl = document.getElementById('successLeadPhone');
      if (nameEl) nameEl.textContent = payload.name || 'Student';
      if (progEl) progEl.textContent = payload.program || 'Frontend Development';
      if (phoneEl) phoneEl.textContent = '+91 ' + (payload.phone || '');
      bootcampSuccessModal.style.display = 'flex';
      document.body.style.overflow = 'hidden';
      triggerConfetti();
    }

    function closeSuccessModal() {
      if (!bootcampSuccessModal) return;
      bootcampSuccessModal.style.display = 'none';
      document.body.style.overflow = '';
    }

    function showOtpStatus(msg, statusType) {
      if (!bootcampOtpStatus) return;
      bootcampOtpStatus.innerHTML = msg;
      bootcampOtpStatus.className = 'bootcamp-otp-status' + (statusType ? ' ' + statusType : '');
    }

    function resetOtpBoxes() {
      otpBoxIds.forEach(function(id) {
        var el = document.getElementById(id);
        if (el) {
          el.value = '';
          el.classList.remove('filled', 'verified', 'otp-error');
        }
      });
      isAutoVerifying = false;
      showOtpStatus('', '');
      if (bootcampVerifyOtpBtn) bootcampVerifyOtpBtn.disabled = false;
    }

    function focusFirstOtpInput() {
      setTimeout(function() {
        var first = document.getElementById('botp1');
        if (first) first.focus();
      }, 150);
    }

    function getEnteredOtp() {
      return otpBoxIds.map(function(id) {
        var el = document.getElementById(id);
        return el ? el.value.trim() : '';
      }).join('');
    }

    function startCountdown(seconds) {
      clearInterval(countdownInterval);
      var count = seconds;
      var timerText = document.getElementById('bootcampTimerText');
      var timerCount = document.getElementById('bootcampTimerCount');
      if (bootcampResendOtpBtn) bootcampResendOtpBtn.disabled = true;
      if (timerText) timerText.style.display = 'inline';
      if (timerCount) timerCount.textContent = count;

      countdownInterval = setInterval(function() {
        count--;
        if (timerCount) timerCount.textContent = count;
        if (count <= 0) {
          clearInterval(countdownInterval);
          if (timerText) timerText.style.display = 'none';
          if (bootcampResendOtpBtn) bootcampResendOtpBtn.disabled = false;
        }
      }, 1000);
    }

    function triggerConfetti() {
      var container = document.getElementById('bootcampConfetti');
      if (!container) return;
      container.innerHTML = '';
      var colors = ['#ff5532', '#ff8a68', '#18b47b', '#22c55e', '#ffb648', '#3b82f6', '#9333ea'];
      for (var i = 0; i < 35; i++) {
        var piece = document.createElement('div');
        piece.className = 'bootcamp-confetti-piece';
        piece.style.left = (Math.random() * 100) + '%';
        piece.style.background = colors[Math.floor(Math.random() * colors.length)];
        piece.style.animationDelay = (Math.random() * 1.2) + 's';
        piece.style.animationDuration = (1.8 + Math.random() * 2) + 's';
        var size = (6 + Math.random() * 6) + 'px';
        piece.style.width = size;
        piece.style.height = size;
        container.appendChild(piece);
      }
    }

    // ===== FORM VALIDATION =====
    function validateBootcampForm(prefix) {
      var nameEl    = document.getElementById(prefix + 'Name');
      var phoneEl   = document.getElementById(prefix + 'Phone');
      var emailEl   = document.getElementById(prefix + 'Email');
      var cityEl    = document.getElementById(prefix + 'City');
      var programEl = document.getElementById(prefix + 'Program');

      var errName    = document.getElementById('err_' + prefix + 'Name');
      var errPhone   = document.getElementById('err_' + prefix + 'Phone');
      var errEmail   = document.getElementById('err_' + prefix + 'Email');
      var errCity    = document.getElementById('err_' + prefix + 'City');
      var errProgram = document.getElementById('err_' + prefix + 'Program');

      var isValid = true;
      var firstInvalidEl = null;

      function setErr(el, errSpan, msg) {
        isValid = false;
        if (errSpan) {
          errSpan.textContent = msg;
          errSpan.classList.add('show');
        }
        if (el && el.parentElement) {
          el.parentElement.classList.add('has-error');
          el.parentElement.classList.remove('is-valid');
        }
        if (!firstInvalidEl) firstInvalidEl = el;
      }

      function clearErr(el, errSpan) {
        if (errSpan) {
          errSpan.textContent = '';
          errSpan.classList.remove('show');
        }
        if (el && el.parentElement) {
          el.parentElement.classList.remove('has-error');
          el.parentElement.classList.add('is-valid');
        }
      }

      // Name validation: min 3 chars, alphabets & spaces
      var nameVal = (nameEl ? nameEl.value : '').trim();
      if (!nameVal || nameVal.length < 3 || !/^[a-zA-Z\s'.]+$/.test(nameVal)) {
        setErr(nameEl, errName, 'Please enter a valid full name (minimum 3 characters, alphabets only).');
      } else {
        clearErr(nameEl, errName);
      }

      // Phone validation: 10 digits starting 6, 7, 8, 9
      var phoneRaw = (phoneEl ? phoneEl.value : '').replace(/\D/g, '');
      if (!phoneRaw || !/^[6-9]\d{9}$/.test(phoneRaw)) {
        setErr(phoneEl, errPhone, 'Please enter a valid 10-digit mobile number starting with 6, 7, 8, or 9.');
      } else {
        clearErr(phoneEl, errPhone);
      }

      // Email validation
      var emailVal = (emailEl ? emailEl.value : '').trim();
      if (!emailVal || !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(emailVal)) {
        setErr(emailEl, errEmail, 'Please enter a valid email address (e.g. name@example.com).');
      } else {
        clearErr(emailEl, errEmail);
      }

      // City validation
      var cityVal = (cityEl ? cityEl.value : '').trim();
      if (!cityVal || cityVal.length < 2) {
        setErr(cityEl, errCity, 'Please enter your current city.');
      } else {
        clearErr(cityEl, errCity);
      }

      // Program validation
      var progVal = (programEl ? programEl.value : '').trim();
      if (!progVal) {
        setErr(programEl, errProgram, 'Please select your interested track/program.');
      } else {
        clearErr(programEl, errProgram);
      }

      if (!isValid && firstInvalidEl) {
        firstInvalidEl.focus();
      }

      return isValid ? {
        name: nameVal,
        phone: phoneRaw,
        email: emailVal,
        city: cityVal,
        program: progVal
      } : null;
    }

    // Live error clearing as user types
    ['contact', 'apply'].forEach(function(prefix) {
      ['Name', 'Phone', 'Email', 'City', 'Program'].forEach(function(field) {
        var el = document.getElementById(prefix + field);
        var errSpan = document.getElementById('err_' + prefix + field);
        if (el) {
          el.addEventListener('input', function() {
            if (errSpan) { errSpan.textContent = ''; errSpan.classList.remove('show'); }
            if (el.parentElement) el.parentElement.classList.remove('has-error');
          });
          el.addEventListener('change', function() {
            if (errSpan) { errSpan.textContent = ''; errSpan.classList.remove('show'); }
            if (el.parentElement) el.parentElement.classList.remove('has-error');
          });
        }
      });
    });

    // ===== WEB-OTP SMS AUTO-FILL (MOBILE BROWSERS) =====
    function startWebOtpListener() {
      if (!('OTPCredential' in window)) return;
      if (webOtpAbortController) {
        try { webOtpAbortController.abort(); } catch (e) {}
      }
      webOtpAbortController = new AbortController();

      navigator.credentials.get({
        otp: { transport: ['sms'] },
        signal: webOtpAbortController.signal
      }).then(function(otp) {
        if (otp && otp.code && otp.code.length === 6) {
          var digits = otp.code.split('');
          otpBoxIds.forEach(function(id, idx) {
            var input = document.getElementById(id);
            if (input) {
              input.value = digits[idx] || '';
              input.classList.add('filled');
            }
          });
          showOtpStatus('<i class="fa-solid fa-spinner fa-spin"></i> Auto-filling code from SMS...', 'loading');
          verifyOtpCode();
        }
      }).catch(function() {
        // Ignored if cancelled
      });
    }

    // ===== FIREBASE OTP SEND =====
    function sendFirebaseOtp(phone) {
      initFirebase();
      if (!window.firebase || !window.firebase.auth) {
        showOtpStatus('Firebase service unavailable. Please check your connection.', 'error');
        return;
      }

      showOtpStatus('<i class="fa-solid fa-spinner fa-spin"></i> Sending OTP SMS to +91 ' + phone + '...', 'loading');
      startCountdown(30);

      if (window.recaptchaVerifier) {
        try { window.recaptchaVerifier.clear(); } catch(e) {}
        window.recaptchaVerifier = null;
      }

      try {
        window.recaptchaVerifier = new window.firebase.auth.RecaptchaVerifier('recaptcha-container', {
          size: 'invisible',
          callback: function() {},
          'expired-callback': function() {
            showOtpStatus('Security check expired. Please click Resend OTP.', 'error');
          }
        });

        window.recaptchaVerifier.render().then(function() {
          return window.firebase.auth().signInWithPhoneNumber('+91' + phone, window.recaptchaVerifier);
        }).then(function(res) {
          confirmationResult = res;
          showOtpStatus('✓ OTP sent successfully! Enter the 6-digit code.', 'success');
          focusFirstOtpInput();
          startWebOtpListener();
        }).catch(function(err) {
          console.error('Firebase signInWithPhoneNumber error:', err);
          var msg = err.message || 'Failed to send OTP.';
          if (err.code === 'auth/invalid-phone-number') msg = 'Invalid mobile number format.';
          if (err.code === 'auth/too-many-requests') msg = 'Too many requests. Please wait a moment and try again.';
          if (err.code === 'auth/quota-exceeded') msg = 'Daily SMS limit reached. Contact +91 7590832055 directly.';
          showOtpStatus(msg, 'error');
          if (window.recaptchaVerifier) {
            try { window.recaptchaVerifier.clear(); } catch(e) {}
            window.recaptchaVerifier = null;
          }
        });
      } catch(err) {
        console.error('Recaptcha init error:', err);
        showOtpStatus('Unable to initialize SMS verification. Please try again.', 'error');
      }
    }

    // ===== OTP BOX INPUT EVENTS =====
    otpBoxIds.forEach(function(id, index) {
      var el = document.getElementById(id);
      if (!el) return;

      el.addEventListener('input', function() {
        this.value = this.value.replace(/[^0-9]/g, '').slice(-1);
        if (this.value) {
          this.classList.add('filled');
          this.classList.remove('otp-error');
          if (index < otpBoxIds.length - 1) {
            var next = document.getElementById(otpBoxIds[index + 1]);
            if (next) next.focus();
          }
        } else {
          this.classList.remove('filled');
        }

        var code = getEnteredOtp();
        if (code.length === 6) {
          setTimeout(verifyOtpCode, 250);
        }
      });

      el.addEventListener('keydown', function(e) {
        if (e.key === 'Backspace' && !this.value && index > 0) {
          var prev = document.getElementById(otpBoxIds[index - 1]);
          if (prev) {
            prev.value = '';
            prev.classList.remove('filled', 'verified', 'otp-error');
            prev.focus();
          }
        }
      });

      el.addEventListener('paste', function(e) {
        e.preventDefault();
        var pasted = (e.clipboardData || window.clipboardData).getData('text').replace(/\D/g, '').slice(0, 6);
        if (pasted.length > 0) {
          pasted.split('').forEach(function(ch, idx) {
            var target = document.getElementById(otpBoxIds[idx]);
            if (target) {
              target.value = ch;
              target.classList.add('filled');
            }
          });
          var nextIdx = Math.min(pasted.length, 5);
          var targetFocus = document.getElementById(otpBoxIds[nextIdx]);
          if (targetFocus) targetFocus.focus();

          if (pasted.length === 6) {
            setTimeout(verifyOtpCode, 250);
          }
        }
      });
    });

    // ===== VERIFY OTP CODE =====
    function verifyOtpCode() {
      if (isAutoVerifying) return;
      var otp = getEnteredOtp();
      if (otp.length !== 6) {
        showOtpStatus('Please enter all 6 digits of the OTP.', 'error');
        return;
      }

      if (!confirmationResult) {
        showOtpStatus('OTP session not found. Please click Resend OTP.', 'error');
        return;
      }

      isAutoVerifying = true;
      showOtpStatus('<i class="fa-solid fa-spinner fa-spin"></i> Verifying OTP code...', 'loading');
      if (bootcampVerifyOtpBtn) bootcampVerifyOtpBtn.disabled = true;

      confirmationResult.confirm(otp)
        .then(function() {
          showOtpStatus('✓ OTP Verified Successfully!', 'success');
          otpBoxIds.forEach(function(id) {
            var box = document.getElementById(id);
            if (box) box.classList.add('verified');
          });

          // Send submission data after verified OTP
          sendFinalSubmission(pendingSubmission);

          setTimeout(function() {
            openSuccessModal(pendingSubmission);
            isAutoVerifying = false;
            if (bootcampVerifyOtpBtn) bootcampVerifyOtpBtn.disabled = false;
          }, 850);
        })
        .catch(function(error) {
          console.error('Firebase OTP confirmation error:', error);
          isAutoVerifying = false;
          if (bootcampVerifyOtpBtn) bootcampVerifyOtpBtn.disabled = false;

          showOtpStatus('Invalid OTP code. Please check and try again.', 'error');
          otpBoxIds.forEach(function(id) {
            var box = document.getElementById(id);
            if (box) {
              box.classList.add('otp-error');
              box.classList.remove('filled');
            }
          });

          setTimeout(function() {
            otpBoxIds.forEach(function(id) {
              var box = document.getElementById(id);
              if (box) {
                box.value = '';
                box.classList.remove('otp-error');
              }
            });
            focusFirstOtpInput();
          }, 1200);
        });
    }

    // ===== FINAL SUBMISSION SEND (EMAILJS) =====
    function sendFinalSubmission(payload) {
      if (!payload) return;

      var templateParams = {
        full_name: payload.name,
        name: payload.name,
        phone: payload.phone,
        number: payload.phone,
        email: payload.email,
        city: payload.city,
        address: payload.city,
        program: payload.program,
        course: payload.program,
        form_type: payload.formType,
        date: new Date().toLocaleDateString('en-IN', { day: 'numeric', month: 'short', year: 'numeric' }),
        time: new Date().toLocaleTimeString('en-IN', { hour: '2-digit', minute: '2-digit' })
      };

      if (emailJSReady && window.emailjs) {
        emailjs.send(EMAILJS_SERVICE_ID, EMAILJS_TEMPLATE_ID, templateParams)
          .then(function() {
            console.log('Bootcamp submission successfully sent via EmailJS.');
          })
          .catch(function(err) {
            console.error('EmailJS send error:', err);
          });
      }

      // Reset form fields and validation classes
      if (payload.formElement) {
        payload.formElement.reset();
        payload.formElement.querySelectorAll('.field').forEach(function(f) {
          f.classList.remove('is-valid', 'has-error');
        });
      }
    }

    // ===== BUTTON EVENT LISTENERS =====
    if (bootcampVerifyOtpBtn) {
      bootcampVerifyOtpBtn.addEventListener('click', function(e) {
        e.preventDefault();
        verifyOtpCode();
      });
    }

    if (bootcampResendOtpBtn) {
      bootcampResendOtpBtn.addEventListener('click', function(e) {
        e.preventDefault();
        if (pendingSubmission && pendingSubmission.phone) {
          resetOtpBoxes();
          sendFirebaseOtp(pendingSubmission.phone);
        }
      });
    }

    if (bootcampChangeNumBtn) {
      bootcampChangeNumBtn.addEventListener('click', function(e) {
        e.preventDefault();
        closeOtpModal();
        if (pendingSubmission && pendingSubmission.formElement) {
          if (pendingSubmission.formElement.id === 'applyForm') {
            openApplyPopup();
            var applyPhoneEl = document.getElementById('applyPhone');
            if (applyPhoneEl) applyPhoneEl.focus();
          } else {
            var contactPhoneEl = document.getElementById('contactPhone');
            if (contactPhoneEl) {
              contactPhoneEl.scrollIntoView({ behavior: 'smooth', block: 'center' });
              contactPhoneEl.focus();
            }
          }
        }
      });
    }

    if (bootcampOtpClose) bootcampOtpClose.addEventListener('click', closeOtpModal);
    if (bootcampOtpModal) {
      bootcampOtpModal.addEventListener('click', function(e) {
        if (e.target === bootcampOtpModal) closeOtpModal();
      });
    }

    if (bootcampSuccessClose) bootcampSuccessClose.addEventListener('click', closeSuccessModal);
    if (bootcampSuccessOkBtn) bootcampSuccessOkBtn.addEventListener('click', closeSuccessModal);
    if (bootcampSuccessModal) {
      bootcampSuccessModal.addEventListener('click', function(e) {
        if (e.target === bootcampSuccessModal) closeSuccessModal();
      });
    }

    document.addEventListener('keydown', function(e) {
      if (e.key === 'Escape') {
        closeOtpModal();
        closeSuccessModal();
      }
    });

    // ===== LEAD FORM SUBMISSION =====
    var contactForm = document.getElementById('contact');
    if (contactForm) {
      contactForm.addEventListener('submit', function(e) {
        e.preventDefault();
        var validData = validateBootcampForm('contact');
        if (!validData) return;

        pendingSubmission = {
          name: validData.name,
          phone: validData.phone,
          email: validData.email,
          city: validData.city,
          program: validData.program,
          formType: 'Career Roadmap Request',
          formElement: contactForm
        };

        openOtpModal(validData.phone);
        sendFirebaseOtp(validData.phone);
      });
    }

    // ===== APPLY FORM SUBMISSION =====
    var applyForm = document.getElementById('applyForm');
    if (applyForm) {
      applyForm.addEventListener('submit', function(e) {
        e.preventDefault();
        var validData = validateBootcampForm('apply');
        if (!validData) return;

        pendingSubmission = {
          name: validData.name,
          phone: validData.phone,
          email: validData.email,
          city: validData.city,
          program: validData.program,
          formType: 'Apply Now Request',
          formElement: applyForm
        };

        closeApplyPopup();
        openOtpModal(validData.phone);
        sendFirebaseOtp(validData.phone);
      });
    }
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', init);
  } else {
    init();
  }
})();