  window.currentRegMode = 'offline';
  window.currentRegPaymentType = 'registration';
  window.normalizeDurationKey = function(k) {
    if (!k) return '';
    var s = String(k).toLowerCase().replace(/_/g, '-').trim();
    if (s.includes('4-w') || s.includes('4 w') || s.includes('4w') || s.includes('28')) return '4-weeks';
    if (s.includes('6-w') || s.includes('6 w') || s.includes('6w') || s.includes('45')) return '6-weeks';
    if (s.includes('3') || s.includes('90')) return '3-months';
    if (s.includes('6') || s.includes('180')) return '6-months';
    return s;
  };

  window.setRegMode = function(mode) {
    window.currentRegMode = ['online', 'hybrid'].includes(mode) ? mode : 'offline';
    var hiddenInp = document.getElementById('regModeInput');
    if (hiddenInp) hiddenInp.value = window.currentRegMode;

    ['offline', 'online', 'hybrid'].forEach(function(value) {
      var card = document.getElementById('regModeCard' + value.charAt(0).toUpperCase() + value.slice(1));
      if (!card) return;
      var selected = window.currentRegMode === value;
      card.classList.toggle('is-active', selected);
      card.setAttribute('aria-pressed', String(selected));
    });
  };
  function setRegMode(mode) { window.setRegMode(mode); }

  (function () {
    const tracks = [
      { id:"01", title:"Web Design", category:"Design & Marketing", tech:["HTML","CSS","Responsive design"], eligibility:["B.Tech","BCA","Polytechnic"], summary:"Design attractive, mobile-friendly websites and turn layouts into polished pages.", modules:["Web layout, color, typography and visual hierarchy","HTML page structure and semantic content","CSS styling, responsive layouts and reusable components","Accessibility, browser checks and page refinement","Portfolio website, handoff notes and presentation"], project:"Design and build a responsive business website with a clear page structure and polished visual system." },
      { id:"02", title:"Web Development", category:"Development", tech:["JavaScript","Frontend","Backend basics"], eligibility:["B.Tech","BCA","Polytechnic"], summary:"Learn how websites work, add interactive features and build a working web application.", modules:["Web fundamentals, HTML, CSS and JavaScript","Interactive interfaces, forms and browser events","APIs, data handling and application structure","Validation, debugging and deployment workflow","Full project build, testing and portfolio presentation"], project:"Build a working web application with interactive forms, reusable pages and a connected data flow." },
      { id:"03", title:"SEO", category:"Design & Marketing", tech:["On-page SEO","Keyword research","Search Console"], eligibility:["BCA","Polytechnic","All streams"], summary:"Improve search visibility through research, on-page optimization and measurement.", modules:["Search intent, keyword research and competitor review","Technical and on-page SEO foundations","Content briefs, metadata and internal linking","Search Console, rankings and reporting","SEO audit, content plan and improvement presentation"], project:"Audit a sample business website and create an actionable keyword and on-page optimization plan." },
      { id:"04", title:"SEM & Google Ads", category:"Design & Marketing", tech:["Google Ads","Campaigns","Analytics"], eligibility:["BCA","Polytechnic","All streams"], summary:"Plan paid search campaigns, choose audiences and learn to read performance data.", modules:["Campaign goals, account structure and keyword planning","Ad groups, creative writing and landing-page match","Budget, bids, targeting and conversion tracking","Optimization, reporting and campaign experiments","Search campaign plan with measurable performance goals"], project:"Create a search advertising campaign plan with keywords, ad copy, budget and tracking strategy." },
      { id:"05", title:"Social Media Marketing", category:"Design & Marketing", tech:["SMM","Instagram","Facebook","Content strategy"], eligibility:["BCA","Polytechnic","All streams"], summary:"Build a consistent social presence with content planning and practical analytics.", modules:["Platform strategy, audience research and brand voice","Content pillars, calendars and creative formats","Community management, reach and engagement","Paid promotion and campaign measurement","Social media calendar and a campaign performance report"], project:"Create a one-month social campaign with a content calendar, sample posts and success metrics." },
      { id:"06", title:"UI/UX Design", category:"Design & Marketing", tech:["Figma","Wireframes","Prototyping"], eligibility:["B.Tech","BCA","Polytechnic"], summary:"Understand user needs and turn them into clear interface designs and prototypes.", modules:["User research, personas and problem framing","Information architecture and user flows","Wireframes, layout and interface patterns","Visual systems, prototypes and usability checks","UX case study and clickable product prototype"], project:"Design a mobile-friendly product flow and present the research, wireframes and interactive prototype." },
      { id:"07", title:"Data Analytics", category:"Data & Security", tech:["Excel","SQL","Power BI"], eligibility:["B.Tech","BCA","Polytechnic"], summary:"Clean, explore and present data using spreadsheets, SQL and interactive dashboards.", modules:["Data types, spreadsheet formulas and data cleanup","SQL queries, filtering and data relationships","Exploratory analysis and useful business metrics","Power BI models, charts and dashboard design","Interactive dashboard with findings and recommendations"], project:"Analyze a practical business dataset and deliver a clean, interactive dashboard with insights." },
      { id:"08", title:"Python with AI", category:"Development", tech:["Python","AI tools","Automation"], eligibility:["B.Tech","BCA","Polytechnic"], summary:"Learn Python fundamentals and use AI concepts to create useful small applications.", modules:["Python syntax, data types and problem solving","Functions, collections, files and reusable code","Working with APIs, libraries and structured data","AI concepts, model use and responsible prompting","Python application that automates a practical task"], project:"Build a Python tool that uses an AI capability or API to solve a practical workflow problem." },
      { id:"09", title:"Ethical Hacking", category:"Data & Security", tech:["Networking","Linux","Web security"], eligibility:["B.Tech","BCA"], summary:"Explore security testing in a controlled lab and learn responsible reporting practices.", modules:["Networking, Linux and security fundamentals","Reconnaissance and asset mapping in a lab","Common web vulnerabilities and safe testing","Risk prioritization, evidence and remediation","Documented vulnerability assessment in a sandbox"], project:"Complete a permission-based vulnerability assessment in a training lab and prepare a remediation report." },
      { id:"10", title:"Graphic Design", category:"Design & Marketing", tech:["Photoshop","Illustrator","Visual design"], eligibility:["BCA","Polytechnic","All streams"], summary:"Build visual communication skills and create consistent digital and print assets.", modules:["Composition, color, type and visual hierarchy","Raster and vector design tool foundations","Brand identity, image editing and layout","Social, print and presentation asset formats","Mini brand kit and a portfolio-ready design set"], project:"Create a mini brand identity with a logo direction, social graphics and a print-ready asset." },
      { id:"11", title:"AutoCAD", category:"Design & Marketing", tech:["2D drafting","3D modelling","Technical drawing"], eligibility:["B.Tech","Polytechnic"], summary:"Practice accurate technical drafting and build confidence with 2D and 3D workflows.", modules:["Workspace, units, coordinates and drawing setup","Precision tools, layers and 2D drafting","Dimensions, annotations and reusable blocks","3D modelling and drawing views","Annotated drawing set and a basic 3D model"], project:"Produce a dimensioned technical drawing set and a basic 3D model from a design brief." },
      { id:"12", title:"Data Science", category:"Data & Security", tech:["Python","Pandas","Machine learning"], eligibility:["B.Tech","BCA"], summary:"A three-month path through data preparation, statistics and applied machine learning.", longOnly:true, modules:["Python for data science, notebooks and data handling","Pandas cleanup, exploration and visualization","Statistics, feature design and model evaluation","Supervised learning and responsible model use","End-to-end predictive project, report and presentation"], project:"Build and explain a predictive model from a practical dataset, including evaluation and limitations." },
      { id:"13", title:"Digital Marketing — Complete Course", category:"Design & Marketing", tech:["SEO","SEM","SMM","Analytics"], eligibility:["BCA","Polytechnic","All streams"], summary:"A complete three-month digital marketing path from strategy through campaigns and reporting.", longOnly:true, modules:["Audience research, brand strategy and campaign planning","SEO: keywords, content, on-page and technical foundations","SEM: Google Ads, targeting, budgets and conversion tracking","SMM: content calendars, community and paid social","Analytics, optimization and integrated campaign portfolio"], project:"Plan and report an integrated campaign covering search, paid ads, social content and analytics." }
,
      { id:"14", title:"Generative AI", category:"Development", tech:["Prompt engineering","LLMs","AI APIs","RAG"], eligibility:["B.Tech","BCA","MCA","Polytechnic"], summary:"Learn to work with generative AI and build useful applications with prompts, language models and your own data.", modules:["Generative AI fundamentals, model capabilities and limitations","Prompt engineering, structured outputs and response evaluation","Connecting AI APIs and building a simple application","Retrieval-augmented generation with documents and source references","Responsible AI, privacy, testing and project presentation"], project:"Build a document-based AI assistant that answers questions with source references, handles uncertainty and protects sensitive information." }
    ];

    const icons = [
      '<path d="m8 7-5 5 5 5M16 7l5 5-5 5M14 4l-4 16"/>',
      '<path d="M8 8 4 12l4 4M16 8l4 4-4 4M14 5l-4 14"/>',
      '<path d="M4 19V5M4 19h17M8 15l4-4 3 2 5-7"/>',
      '<rect x="4" y="4" width="16" height="16" rx="2"/><path d="M8 16v-4M12 16V8M16 16v-6"/>',
      '<path d="M12 3 20 6v5c0 5-3.4 8.2-8 10-4.6-1.8-8-5-8-10V6l8-3Z"/><rect x="9" y="10" width="6" height="5" rx="1"/>',
      '<path d="m14 5 5 5M4 20l4.5-1 11-11a2.1 2.1 0 0 0-3-3l-11 11L4 20Z"/>',
      '<path d="m3 11 17-6-4 14-4-5-5 4v-6l-4-1Z"/>',
      '<path d="M4 19 12 4l8 15M7 14h10M9 10h6"/>',
      '<path d="M4 5h16v14H4zM8 9h8M8 13h8M8 17h4"/>',
      '<circle cx="12" cy="12" r="8"/><path d="m9 12 2 2 4-5"/>',
      '<path d="M4 19V5h16v14zM8 9h8M8 13h5"/>',
      '<path d="M5 20 19 6M7 6h12v12"/>'
    ];

    const section = document.getElementById("training-tracks");
    const grid = document.getElementById("tracksGrid");
    const searchInput = document.getElementById("searchInput");
    const durationButtons = [...section.querySelectorAll("[data-duration]")];
    const modal = document.getElementById("trackModal");
    const modalBox = modal.querySelector(".modal-box");
    const durationLabels = { "28": "4 Weeks", "45": "6 Weeks", "90": "3 Months", "180": "6 Months" };
    let duration = "28";
    let query = "";
    let lastFocus = null;

    function makeChip(text, eligibility = false) {
      const span = document.createElement("span");
      span.className = "chip";
      span.textContent = text;
      if (eligibility) {
        span.style.background = "#fff";
        span.style.border = "1px solid var(--line)";
      }
      return span;
    }

    function render() {
      const filtered = tracks.filter(track => {
        const available = !track.longOnly || duration === "90" || duration === "180";
        const searchable = [track.title, track.category, track.summary, ...track.tech, ...track.eligibility, ...track.modules].join(" ").toLowerCase();
        return available && searchable.includes(query.toLowerCase());
      });
      const durationLabel = durationLabels[duration];
      grid.replaceChildren();
      filtered.forEach((track) => {
        const originalIndex = Number(track.id) - 1;
        const card = document.createElement("article");
        card.className = "card";
        card.tabIndex = 0;
        card.setAttribute("role", "button");
        card.setAttribute("aria-label", `View details for ${track.title}`);

        const top = document.createElement("div");
        top.className = "card-top";
        const number = document.createElement("span");
        number.className = "number";
        number.textContent = `TRACK ${track.id}`;
        const icon = document.createElement("span");
        icon.className = "icon";
        icon.innerHTML = `<svg viewBox="0 0 24 24" aria-hidden="true">${(icons[originalIndex] || icons[7])}</svg>`;
        top.append(number, icon);

        const title = document.createElement("h2");
        title.textContent = track.title;
        const summary = document.createElement("p");
        summary.className = "card-summary";
        summary.textContent = track.summary;
        const durationBadge = document.createElement("span");
        durationBadge.className = "card-duration";
        durationBadge.textContent = durationLabel + " · practical track";
        const tech = document.createElement("div");
        tech.className = "chips";
        track.tech.forEach(item => tech.append(makeChip(item)));

        const bottom = document.createElement("div");
        bottom.className = "card-bottom";
        const eligibility = document.createElement("div");
        eligibility.className = "eligibility";
        track.eligibility.forEach(item => eligibility.append(makeChip(item, true)));
        const details = document.createElement("button");
        details.className = "details-btn";
        details.type = "button";
        details.innerHTML = 'Enquire Now <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7 17 17 7M7 7h10v10"/></svg>';
        details.addEventListener("click", e => { 
          e.stopPropagation(); 
          if (typeof window.selectTrackAndScroll === "function") {
            window.selectTrackAndScroll(track.title, duration);
          } else {
            openModal(track);
          }
        });
        bottom.append(eligibility, details);
        card.append(top, title, summary, durationBadge, tech, bottom);
        card.addEventListener("click", () => openModal(track));
        card.addEventListener("keydown", e => {
          if (e.key === "Enter" || e.key === " ") { e.preventDefault(); openModal(track); }
        });
        grid.append(card);
      });
      document.getElementById("resultCount").textContent = filtered.length;
      document.getElementById("durationSummary").textContent = duration === "28"
        ? "Build core skills and complete a guided hands-on project"
        : duration === "45"
          ? "Go deeper with extra practice, tools and a more complete project"
          : "Follow an extended course roadmap and build a portfolio-ready project";
      document.getElementById("emptyState").classList.toggle("show", filtered.length === 0);
    }

    durationButtons.forEach(button => button.addEventListener("click", () => {
      duration = button.dataset.duration;
      durationButtons.forEach(btn => {
        const active = btn === button;
        btn.classList.toggle("active", active);
        btn.setAttribute("aria-pressed", String(active));
      });
      render();
    }));
    searchInput.addEventListener("input", () => { query = searchInput.value.trim(); render(); });

    function openModal(track) {
      lastFocus = document.activeElement;
      const durationLabel = durationLabels[duration];
      const moduleCount = duration === "28" ? 3 : duration === "45" ? 4 : track.modules.length;
      const roadmap = track.modules.slice(0, moduleCount);
      document.getElementById("modalId").textContent = `TRACK ${track.id}`;
      document.getElementById("modalTitle").textContent = track.title;
      document.getElementById("modalCategory").textContent = `${durationLabel} · ${track.category}`;
      document.getElementById("modalOverview").textContent = `${track.summary} The ${durationLabel} plan includes ${moduleCount} focused roadmap stages, mentor-guided practice and a project you can present.`;
      document.getElementById("modalProject").textContent = duration === "28"
        ? `${track.project} Finish with a guided first version and a short walkthrough.`
        : duration === "45"
          ? `${track.project} Extend it with extra practice, refinement and a project review.`
          : `${track.project} Complete the extended build with documentation, testing and a portfolio presentation.`;
      const roadmapList = document.getElementById("modalRoadmap");
      roadmapList.replaceChildren(...roadmap.map((item, index) => {
        const li = document.createElement("li");
        li.textContent = `Stage ${index + 1}: ${item}`;
        return li;
      }));
      const tech = document.getElementById("modalTech");
      const eligibility = document.getElementById("modalEligibility");
      tech.replaceChildren(...track.tech.map(t => makeChip(t)));
      eligibility.replaceChildren(...track.eligibility.map(t => makeChip(t, true)));
      
      // Sync Form with Selected Track
      const formTrackTitle = document.getElementById("formTrackTitle");
      if (formTrackTitle) formTrackTitle.value = track.title;
      
      const tenureMap = { "28": "28_days", "45": "45_days", "90": "3_months", "180": "6_months" };
      const currentTenureKey = tenureMap[duration] || "45_days";
      const efTenureSelect = document.getElementById("efTenureSelect");
      if (efTenureSelect) efTenureSelect.value = currentTenureKey;
      if (typeof window.setEnrollTenure === "function") {
        window.setEnrollTenure(currentTenureKey);
      }

      const enrollLink = document.getElementById("enrollLink");
      if (enrollLink) {
        enrollLink.textContent = "Pre-Register for this Track ↓";
        enrollLink.onclick = function(e) {
          e.preventDefault();
          closeModal();
          if (typeof window.selectTrackAndScroll === "function") {
            window.selectTrackAndScroll(track.title, duration);
          }
        };
      }

      modal.classList.add("open");
      document.body.style.overflow = "hidden";
      document.getElementById("closeModal").focus();
    }
    function closeModal() {
      modal.classList.remove("open");
      document.body.style.overflow = "";
      if (lastFocus && lastFocus.focus) lastFocus.focus();
    }
    document.getElementById("closeModal").addEventListener("click", closeModal);
    document.getElementById("closeModalBtn").addEventListener("click", closeModal);
    modal.addEventListener("click", e => { if (e.target === modal) closeModal(); });
    document.addEventListener("keydown", e => { if (e.key === "Escape" && modal.classList.contains("open")) closeModal(); });
    modal.addEventListener("keydown", e => {
      if (e.key !== "Tab") return;
      const items = [...modalBox.querySelectorAll('button, a[href], input')].filter(el => !el.disabled);
      if (!items.length) return;
      const first = items[0];
      const last = items[items.length - 1];
      if (e.shiftKey && document.activeElement === first) { e.preventDefault(); last.focus(); }
      else if (!e.shiftKey && document.activeElement === last) { e.preventDefault(); first.focus(); }
    });
    render();
  })();


  // Registration helpers

  function scrollToRegistration() {
    const target = document.getElementById('registration');
    if (target) {
      target.scrollIntoView({ behavior: 'smooth', block: 'start' });
      const nameInp = document.getElementById('regFullName');
      if (nameInp) {
        setTimeout(() => nameInp.focus(), 600);
      }
    }
  }
  window.scrollToRegistration = scrollToRegistration;

  function selectPlan(duration, price, mode) {
    if (mode && typeof setRegMode === 'function') {
      setRegMode(mode);
    }
    const durSelect = document.getElementById('regDurationSelect');
    if (durSelect) {
      const d = String(duration || '').toLowerCase();
      if (d.includes('4-w') || d.includes('4 w') || d.includes('4w') || d.includes('28')) durSelect.value = '4-weeks';
      else if (d.includes('6-w') || d.includes('6 w') || d.includes('6w') || d.includes('45')) durSelect.value = '6-weeks';
      else if (d.includes('3') || d.includes('90')) durSelect.value = '3-months';
      else if (d.includes('6') || d.includes('180')) durSelect.value = '6-months';
    }
    
    scrollToRegistration();
  }
  window.selectPlan = selectPlan;

  function selectTrackAndScroll(trackTitle, durationKey) {
    const t = String(trackTitle || '').toLowerCase();
    const pref = document.getElementById('regPreferredCourse');
    if (pref) {
      if (t.includes('web design')) pref.value = 'Web Design';
      else if (t.includes('web dev') || t.includes('full stack') || t.includes('mern') || t.includes('php') || t.includes('02')) pref.value = 'Web Development';
      else if (t.includes('hack') || t.includes('cyber') || t.includes('security')) pref.value = 'Ethical Hacking';
      else if (t.includes('python') || t.includes('ai') || t.includes('machine') || t.includes('data science')) pref.value = 'Python with AI';
      else if (t.includes('ui') || t.includes('ux') || t.includes('figma')) pref.value = 'UI/UX Design';
      else if (t.includes('data') || t.includes('analytics') || t.includes('power bi')) pref.value = 'Data Analytics';
      else if (t.includes('marketing') || t.includes('seo') || t.includes('sem') || t.includes('social media')) pref.value = 'Social Media Marketing';
    }

    if (durationKey) {
      const dur = document.getElementById('regDurationSelect');
      if (dur) {
        const d = String(durationKey).toLowerCase();
        if (d === '28' || d.includes('4-w') || d.includes('4 w') || d.includes('4w') || d.includes('28')) dur.value = '4-weeks';
        else if (d === '45' || d.includes('6-w') || d.includes('6 w') || d.includes('6w') || d.includes('45')) dur.value = '6-weeks';
        else if (d === '90' || d.includes('3') || d.includes('90')) dur.value = '3-months';
        else if (d === '180' || d.includes('6') || d.includes('180')) dur.value = '6-months';
      }
    }

    
    scrollToRegistration();
  }
  window.selectTrackAndScroll = selectTrackAndScroll;


  // Hero Visual Interactive Browser Slider
  (function () {
    const heroVisual = document.querySelector(".hero-visual");
    if (!heroVisual) return;

    const slides = heroVisual.querySelectorAll(".hero-slide");
    const dots = heroVisual.querySelectorAll(".hero-dot");
    const urlDisplay = document.getElementById("heroPortfolioUrl");
    if (!slides.length) return;

    let current = 0;
    let timer = null;

    function showSlide(idx) {
      current = (idx + slides.length) % slides.length;
      slides.forEach((s, i) => s.classList.toggle("is-active", i === current));
      dots.forEach((d, i) => {
        d.classList.toggle("is-active", i === current);
        d.setAttribute("aria-pressed", String(i === current));
      });
      if (urlDisplay && slides[current]) {
        urlDisplay.innerHTML = '<i class="fa-solid fa-lock" aria-hidden="true"></i> ' + (slides[current].dataset.url || 'netcoder.in/training');
      }
    }

    dots.forEach((dot, idx) => {
      dot.addEventListener("click", () => {
        showSlide(idx);
        restartTimer();
      });
    });

    function startTimer() {
      timer = setInterval(() => showSlide(current + 1), 5000);
    }
    function restartTimer() {
      clearInterval(timer);
      startTimer();
    }

    heroVisual.addEventListener("mouseenter", () => clearInterval(timer));
    heroVisual.addEventListener("mouseleave", () => startTimer());

    startTimer();
  })();


  (function () {
    const root = document.getElementById("training-modes");
    if (!root) return;

    const fees = {
      "28":  { label: "4 weeks",  offline: "₹3,499",  online: "₹2,499",  save: "₹1,000" },
      "45":  { label: "6 weeks",  offline: "₹4,499",  online: "₹3,499",  save: "₹1,000" },
      "90":  { label: "3 months", offline: "₹14,999", online: "₹12,499", save: "₹2,500" },
      "180": { label: "6 months", offline: "₹24,999", online: "₹21,499", save: "₹3,500" }
    };

    const tabs = [...root.querySelectorAll(".tm-duration")];
    const rows = [...root.querySelectorAll("[data-tm-row]")];
    const cards = [...root.querySelectorAll("[data-tm-card]")];

    function setDuration(key) {
      const fee = fees[key];
      if (!fee) return;

      tabs.forEach(tab => {
        const active = tab.dataset.duration === key;
        tab.classList.toggle("is-active", active);
        tab.setAttribute("aria-pressed", String(active));
      });

      rows.forEach(row => row.classList.toggle("is-active", row.dataset.tmRow === key));

      cards.forEach(card => {
        const kind = card.dataset.tmCard;
        const mode = card.querySelector("[data-tm-mode]");
        const price = card.querySelector("[data-tm-price]");
        const note = card.querySelector("[data-tm-note]");
        const cta = card.querySelector("[data-tm-cta]");
        if (kind === "hybrid") {
          mode.textContent = "Hybrid · " + fee.label;
          price.textContent = "Ask a counsellor";
          note.textContent = "Get the fee on WhatsApp in 2 minutes.";
          if (cta) {
            cta.href = "#registration";
            cta.onclick = function(e) {
              e.preventDefault();
              if (typeof window.scrollToRegistration === "function") window.scrollToRegistration();
            };
          }
        } else if (kind === "offline") {
          mode.textContent = "Offline · " + fee.label;
          price.textContent = fee.offline;
          note.textContent = "Classroom + lab at our Dharamshala campus.";
          if (cta) {
            cta.href = "#registration";
            cta.onclick = function(e) {
              e.preventDefault();
              if (typeof window.selectPlan === "function") window.selectPlan(fee.label, fee.offline, 'offline');
            };
          }
        } else {
          mode.textContent = "Online · " + fee.label;
          price.textContent = fee.online;
          note.innerHTML = fee.save
            ? 'Live classes · <span class="tm-fee-save">save ' + fee.save + '</span> vs offline.'
            : "Live classes with the same project work.";
          if (cta) {
            cta.href = "#registration";
            cta.onclick = function(e) {
              e.preventDefault();
              if (typeof window.selectPlan === "function") window.selectPlan(fee.label, fee.online, 'online');
            };
          }
        }
      });
    }

    tabs.forEach(tab => tab.addEventListener("click", () => setDuration(tab.dataset.duration)));
    rows.forEach(row => row.addEventListener("click", () => {
      const d = row.dataset.tmRow;
      if (d) setDuration(d);
    }));
    setDuration("180");
  })();


  /* =========================================================
     PROOF TABS — keep ARIA state in sync with the radio group.
     The visible tab/panel switching is handled purely in CSS
     via :checked, so this script only improves accessibility.
     ========================================================= */
  (function () {
    var proof = document.querySelector(".ncx-proof");
    if (!proof) return;

    var radios = Array.prototype.slice.call(proof.querySelectorAll('input[name="ncxOutcome"]'));
    var tabs = Array.prototype.slice.call(proof.querySelectorAll(".ncx-proof-tab"));
    var panes = Array.prototype.slice.call(proof.querySelectorAll(".ncx-proof-pane"));
    if (!radios.length) return;

    function sync() {
      radios.forEach(function (radio, index) {
        var active = radio.checked;
        if (tabs[index]) tabs[index].setAttribute("aria-selected", String(active));
        if (panes[index]) panes[index].setAttribute("aria-hidden", String(!active));
      });
    }

    radios.forEach(function (radio) { radio.addEventListener("change", sync); });
    sync(); // set the correct initial ARIA state
  })();


  (function () {
    var carousel = document.querySelector(".alumni-carousel");
    if (!carousel) return;

    var track = carousel.querySelector(".alumni-carousel-track");
    var cards = Array.prototype.slice.call(track.querySelectorAll(".alumni-card"));
    var previous = carousel.querySelector(".alumni-previous");
    var next = carousel.querySelector(".alumni-next");
    if (!cards.length || !previous || !next) return;

    function updateControls() {
      previous.disabled = track.scrollLeft <= 1;
      next.disabled = track.scrollLeft + track.clientWidth >= track.scrollWidth - 1;
    }

    function scrollOneCard(direction) {
      var card = cards[0];
      var styles = window.getComputedStyle(track);
      var gap = parseFloat(styles.columnGap) || 0;
      var distance = card.getBoundingClientRect().width + gap;
      var reduceMotion = window.matchMedia("(prefers-reduced-motion: reduce)").matches;
      track.scrollBy({ left: direction * distance, behavior: reduceMotion ? "auto" : "smooth" });
    }

    previous.addEventListener("click", function () { scrollOneCard(-1); });
    next.addEventListener("click", function () { scrollOneCard(1); });
    track.addEventListener("scroll", updateControls, { passive: true });
    window.addEventListener("resize", updateControls);
    updateControls();
  })();


  // Scholarship Form Pre-Fill
  document.addEventListener('DOMContentLoaded', function() {
    try {
      var rawAttempt = localStorage.getItem('scholarship_attempt_data');
      if (rawAttempt) {
        var attempt = JSON.parse(rawAttempt);
        if (attempt) {
          var nameInput = document.getElementById('regFullName');
          if (nameInput && !nameInput.value && attempt.student_name) {
            nameInput.value = attempt.student_name;
          }
          var phoneInput = document.getElementById('regPhone');
          if (phoneInput && !phoneInput.value && attempt.student_phone) {
            phoneInput.value = attempt.student_phone;
          }
          var emailInput = document.getElementById('regEmail');
          if (emailInput && !emailInput.value && attempt.student_email) {
            emailInput.value = attempt.student_email;
          }
          var collegeInput = document.getElementById('regCollege');
          if (collegeInput && !collegeInput.value && attempt.college) {
            collegeInput.value = attempt.college;
          }
          if (attempt.mode && typeof window.setRegMode === 'function') {
            window.setRegMode(String(attempt.mode).toLowerCase().indexOf('online') !== -1 ? 'online' : 'offline');
          }
          if (attempt.duration && document.getElementById('regDurationSelect')) {
            var durKey = (typeof window.normalizeDurationKey === 'function') ? window.normalizeDurationKey(attempt.duration) : attempt.duration;
            if (durKey) {
              document.getElementById('regDurationSelect').value = durKey;
              
            }
          }
        }
      }
    } catch (e) {
      console.warn('Scholarship sync notice:', e);
    }
  });

// Progressively light the roadmap as each step reaches the reading line.
document.addEventListener('DOMContentLoaded', function () {
  const roadmap = document.querySelector('.timeline');
  if (!roadmap) return;

  const steps = Array.from(roadmap.querySelectorAll('.timeline-item'));
  const line = roadmap.querySelector('.timeline-line');
  const progress = roadmap.querySelector('.timeline-progress');
  if (!steps.length || !progress) return;

  let framePending = false;
  function updateRoadmapProgress() {
    framePending = false;
    const roadmapRect = roadmap.getBoundingClientRect();
    const firstCircle = steps[0].querySelector('.circle');
    const lastCircle = steps[steps.length - 1].querySelector('.circle');

    if (line && firstCircle && lastCircle) {
      const firstRect = firstCircle.getBoundingClientRect();
      const lastRect = lastCircle.getBoundingClientRect();
      const lineWidth = line.offsetWidth || 3;
      const centerX = (firstRect.left - roadmapRect.left) + (firstRect.width / 2) - (lineWidth / 2);
      const startY = (firstRect.top - roadmapRect.top) + (firstRect.height / 2);
      const endY = (lastRect.top - roadmapRect.top) + (lastRect.height / 2);
      line.style.left = Math.round(centerX) + 'px';
      line.style.top = Math.round(startY) + 'px';
      line.style.bottom = 'auto';
      line.style.height = Math.max(0, Math.round(endY - startY)) + 'px';
    }

    const triggerY = window.innerHeight * 0.62;
    let activeIndex = -1;

    steps.forEach(function (step, index) {
      const circle = step.querySelector('.circle');
      const refTop = circle
        ? (circle.getBoundingClientRect().top + circle.getBoundingClientRect().height / 2)
        : step.getBoundingClientRect().top;
      if (refTop <= triggerY) activeIndex = index;
    });

    if (window.scrollY + window.innerHeight >= document.documentElement.scrollHeight - 25) {
      activeIndex = steps.length - 1;
    }

    steps.forEach(function (step, index) {
      const reached = index <= activeIndex;
      step.classList.toggle('is-reached', reached);
      step.classList.toggle('is-active', index === activeIndex);
      const marker = step.querySelector('.circle');
      if (marker) {
        if (index === activeIndex) marker.setAttribute('aria-current', 'step');
        else marker.removeAttribute('aria-current');
      }
    });

    const percent = activeIndex < 1 ? 0 : (activeIndex / (steps.length - 1)) * 100;
    progress.style.setProperty('--roadmap-progress', percent + '%');
  }

  function scheduleRoadmapUpdate() {
    if (framePending) return;
    framePending = true;
    window.requestAnimationFrame(updateRoadmapProgress);
  }

  window.addEventListener('scroll', scheduleRoadmapUpdate, { passive: true });
  window.addEventListener('resize', scheduleRoadmapUpdate);
  updateRoadmapProgress();
});

document.addEventListener('DOMContentLoaded', function () {
  const faqSection = document.getElementById('itFaqSection');
  const faqItems = Array.from((faqSection || document).querySelectorAll('.accordion-item'));
  faqItems.forEach(function (item) {
    const header = item.querySelector('.accordion-header');
    const content = item.querySelector('.accordion-content');
    if (!header || !content) return;

    function toggleFaq(event) {
      if (event) {
        event.preventDefault();
        event.stopPropagation();
        if (typeof event.stopImmediatePropagation === 'function') {
          event.stopImmediatePropagation();
        }
      }
      const willOpen = !header.classList.contains('active');
      faqItems.forEach(function (otherItem) {
        const otherHeader = otherItem.querySelector('.accordion-header');
        const otherContent = otherItem.querySelector('.accordion-content');
        if (!otherHeader || !otherContent) return;
        const isOpen = otherItem === item && willOpen;
        otherHeader.classList.toggle('active', isOpen);
        otherHeader.setAttribute('aria-expanded', String(isOpen));
        otherContent.classList.toggle('show', isOpen);
        otherContent.style.maxHeight = isOpen ? 'none' : '';
        otherContent.setAttribute('aria-hidden', String(!isOpen));
      });
    }

    header.addEventListener('click', toggleFaq, true);
    header.addEventListener('keydown', function (event) {
      if (event.key === 'Enter' || event.key === ' ') {
        toggleFaq(event);
      }
    }, true);
  });

  const newsletterForm = document.getElementById('newsletterForm');
  const newsletterFeedback = document.getElementById('newsletterFeedback');
  if (newsletterForm && newsletterFeedback) {
    newsletterForm.addEventListener('submit', function (event) {
      event.preventDefault();
      newsletterFeedback.textContent = 'Newsletter signup is not connected on this standalone page.';
    });
  }
});


// Present the existing hero form in a native modal, preserving its fields and handlers.
(function () {
  const triggers = document.querySelectorAll('#heroJourneyButton, #learningJourneyButton');
  const panel = document.getElementById('registration');
  if (!triggers.length || !panel) return;
  const dialog = document.createElement('dialog');
  dialog.className = 'registration-popup';
  dialog.setAttribute('aria-label', 'Pre-register for training');
  const close = document.createElement('button');
  close.type = 'button';
  close.className = 'registration-popup-close';
  close.setAttribute('aria-label', 'Close registration form');
  close.textContent = '\u00d7';
  dialog.append(close);
  document.body.append(dialog);
  const placeholder = document.createElement('div');
  placeholder.className = 'registration-placeholder';
  let previousOverflow = '';
  let activeTrigger = null;
  triggers.forEach(trigger => trigger.addEventListener('click', function (event) {
    event.preventDefault();
    if (dialog.open) return;
    activeTrigger = trigger;
    placeholder.style.height = panel.getBoundingClientRect().height + 'px';
    panel.before(placeholder);
    dialog.append(panel);
    previousOverflow = document.body.style.overflow;
    document.body.style.overflow = 'hidden';
    dialog.showModal();
    close.focus();
  }));
  close.addEventListener('click', function () { dialog.close(); });
  dialog.addEventListener('click', function (event) {
    if (event.target !== dialog) return;
    const bounds = dialog.getBoundingClientRect();
    if (event.clientX < bounds.left || event.clientX > bounds.right ||
        event.clientY < bounds.top || event.clientY > bounds.bottom) dialog.close();
  });
  dialog.addEventListener('close', function () {
    placeholder.replaceWith(panel);
    document.body.style.overflow = previousOverflow;
    activeTrigger?.focus({ preventScroll: true });
  });
})();


/* ================================================================
   INDUSTRIAL TRAINING: FIREBASE PHONE OTP + DB SAVE + EMAILJS
   ================================================================ */
(function () {
  var form = document.getElementById('pageRegistrationForm');
  var phoneInput = document.getElementById('regPhone');
  if (!form || !phoneInput) return;

  phoneInput.addEventListener('input', function () {
    this.value = this.value.replace(/\D/g, '').slice(0, 10);
  });

  if (typeof window.setRegMode === 'function') {
    window.setRegMode('offline');
  }

  var modal = document.getElementById('itOtpModal');
  // Portal the overlay to <body> so page transforms/stacking contexts cannot trap it behind content.
  if (modal && modal.parentNode !== document.body) document.body.appendChild(modal);
  var closeBtn = document.getElementById('itOtpCloseBtn');
  var stepVerify = document.getElementById('itOtpStepVerify');
  var stepSuccess = document.getElementById('itOtpStepSuccess');
  var phoneLabel = document.getElementById('itOtpPhoneLabel');
  var statusEl = document.getElementById('itOtpStatus');
  var verifyBtn = document.getElementById('itOtpVerifyBtn');
  var resendBtn = document.getElementById('itOtpResendBtn');
  var timerSpan = document.getElementById('itOtpTimer');
  var digitInputs = Array.prototype.slice.call(document.querySelectorAll('.it-otp-digit'));
  var leadStatusEl = document.getElementById('leadFormStatus');

  var pendingPayload = null;
  var confirmationResult = null;
  var otpChannel = 'firebase'; // 'firebase' | 'email'
  var resendTimer = null;
  var isSubmitting = false;
  var previousBodyOverflow = '';
  var usingSharedNetcoderOtp = false;

  function mapDurationToBackend(val) {
    var v = String(val || '').toLowerCase().trim();
    if (v === '4-weeks' || v === '28_days' || v === '28-days') return '28_days';
    if (v === '6-weeks' || v === '45_days' || v === '45-days') return '45_days';
    if (v === '3-months' || v === '3_months') return '3_months';
    if (v === '6-months' || v === '6_months') return '6_months';
    return '45_days';
  }

  function setStatus(msg, type) {
    if (!statusEl) return;
    statusEl.textContent = msg || '';
    statusEl.className = 'it-otp-status' + (type ? ' is-' + type : '');
  }

  function resetDigits() {
    digitInputs.forEach(function (inp) {
      inp.value = '';
      inp.classList.remove('is-filled');
      inp.disabled = false;
    });
  }

  function getOtpCode() {
    return digitInputs.map(function (inp) { return inp.value.trim(); }).join('');
  }

  function startResendTimer(seconds) {
    if (resendTimer) clearInterval(resendTimer);
    var remaining = seconds || 15;
    if (resendBtn) resendBtn.disabled = true;
    if (timerSpan) timerSpan.textContent = ' (' + remaining + 's)';
    resendTimer = setInterval(function () {
      remaining--;
      if (remaining <= 0) {
        clearInterval(resendTimer);
        resendTimer = null;
        if (resendBtn) resendBtn.disabled = false;
        if (timerSpan) timerSpan.textContent = '';
      } else if (timerSpan) {
        timerSpan.textContent = ' (' + remaining + 's)';
      }
    }, 1000);
  }

  var webOtpAbort = null;
  function startWebOtpListener() {
    if (!('OTPCredential' in window) || !navigator.credentials) return;
    if (webOtpAbort) {
      try { webOtpAbort.abort(); } catch (e) {}
    }
    webOtpAbort = new AbortController();
    navigator.credentials.get({
      otp: { transport: ['sms'] },
      signal: webOtpAbort.signal
    }).then(function (otp) {
      if (otp && otp.code) {
        var code = String(otp.code).replace(/\D/g, '').slice(0, 6);
        for (var i = 0; i < digitInputs.length; i++) {
          digitInputs[i].value = code[i] || '';
          digitInputs[i].classList.toggle('is-filled', !!code[i]);
        }
        if (code.length === 6 && confirmationResult && !isSubmitting) {
          verifyOtpAndSave();
        }
      }
    }).catch(function () {});
  }

  function openOtpModal() {
    if (!modal) return;
    var regDialog = document.querySelector('dialog.registration-popup[open]');
    // Replace the form with OTP inside the same native popup.
    if (regDialog && modal.parentNode !== regDialog) regDialog.appendChild(modal);
    if (regDialog) regDialog.classList.add('is-otp-step');
    if (stepVerify) stepVerify.style.display = 'block';
    if (stepSuccess) stepSuccess.style.display = 'none';
    resetDigits();
    previousBodyOverflow = document.body.style.overflow;
    modal.setAttribute('aria-hidden', 'false');
    modal.classList.add('is-open');
    document.body.style.overflow = 'hidden';
    window.requestAnimationFrame(function () {
      if (digitInputs[0]) digitInputs[0].focus({ preventScroll: true });
    });
  }

  function closeOtpModal() {
    if (!modal) return;
    modal.classList.remove('is-open');
    modal.setAttribute('aria-hidden', 'true');
    document.body.style.overflow = previousBodyOverflow;
    if (resendTimer) {
      clearInterval(resendTimer);
      resendTimer = null;
    }
    if (stepSuccess && stepSuccess.style.display !== 'none') {
      var parentDialog = document.querySelector('dialog.registration-popup[open]');
      if (parentDialog) parentDialog.close();
    } else {
      var activeDialog = document.querySelector('dialog.registration-popup[open]');
      if (activeDialog) activeDialog.classList.remove('is-otp-step');
    }
  }

  if (closeBtn) closeBtn.addEventListener('click', closeOtpModal);
  if (modal) {
    modal.addEventListener('click', function (e) {
      if (e.target === modal) closeOtpModal();
    });
    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape' && modal.classList.contains('is-open')) closeOtpModal();
    });
  }
  var doneBtn = document.getElementById('itOtpDoneBtn');
  if (doneBtn) doneBtn.addEventListener('click', closeOtpModal);

  digitInputs.forEach(function (inp, idx) {
    inp.addEventListener('input', function () {
      var val = this.value.replace(/\D/g, '');
      this.value = val ? val.charAt(0) : '';
      this.classList.toggle('is-filled', !!this.value);
      if (this.value && idx < digitInputs.length - 1) {
        digitInputs[idx + 1].focus();
      }
      if (getOtpCode().length === 6 && confirmationResult && !isSubmitting) {
        verifyOtpAndSave();
      }
    });

    inp.addEventListener('keydown', function (e) {
      if (e.key === 'Backspace' && !this.value && idx > 0) {
        digitInputs[idx - 1].focus();
      } else if (e.key === 'Enter') {
        e.preventDefault();
        verifyOtpAndSave();
      }
    });

    inp.addEventListener('paste', function (e) {
      var pasted = (e.clipboardData || window.clipboardData).getData('text').replace(/\D/g, '').slice(0, 6);
      if (!pasted) return;
      e.preventDefault();
      for (var i = 0; i < digitInputs.length; i++) {
        digitInputs[i].value = pasted[i] || '';
        digitInputs[i].classList.toggle('is-filled', !!pasted[i]);
      }
      var nextIdx = Math.min(pasted.length, digitInputs.length - 1);
      digitInputs[nextIdx].focus();
      if (pasted.length === 6 && confirmationResult && !isSubmitting) {
        verifyOtpAndSave();
      }
    });
  });

  var IT_FIREBASE_CONFIG = {
    apiKey: "AIzaSyDhOFNMp-SpfKo28_Dse2mNpSYigxyTwxU",
    authDomain: "contactform-netcoder-website.firebaseapp.com",
    projectId: "contactform-netcoder-website",
    storageBucket: "contactform-netcoder-website.firebasestorage.app",
    messagingSenderId: "121917397761",
    appId: "1:121917397761:web:2d75b1a46fd02f4d211900",
    measurementId: "G-7HQZTWRZJ4"
  };

  function getItFirebaseApp(useAltFallback) {
    if (typeof firebase === 'undefined') return null;
    if (!useAltFallback) {
      return firebase.apps && firebase.apps.length ? firebase.app() : null;
    }
    try {
      return firebase.app('itAuthApp');
    } catch (e) {
      try {
        return firebase.initializeApp(IT_FIREBASE_CONFIG, 'itAuthApp');
      } catch (e2) {
        return firebase.apps && firebase.apps.length ? firebase.app() : null;
      }
    }
  }

  var recaptchaSeq = 0;
  function createFreshRecaptchaSlot() {
    var container = document.getElementById('it-recaptcha-container');
    if (!container) return null;
    container.innerHTML = '';
    recaptchaSeq += 1;
    var slot = document.createElement('div');
    slot.id = 'it-recaptcha-slot-' + recaptchaSeq;
    container.appendChild(slot);
    return slot.id;
  }

  function sendEmailOtpFallback(phoneDigits) {
    var sendOtpUrl = window.IT_SEND_OTP_URL || '/training-program/send-otp';
    var csrf = window.IT_CSRF_TOKEN || (document.querySelector('meta[name="csrf-token"]') && document.querySelector('meta[name="csrf-token"]').getAttribute('content')) || '';
    var studentEmail = pendingPayload ? pendingPayload.email : '';

    setStatus('Sending 6-digit verification code to ' + studentEmail + '...', '');
    if (verifyBtn) verifyBtn.disabled = true;

    fetch(sendOtpUrl, {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'Accept': 'application/json',
        'X-CSRF-TOKEN': csrf
      },
      body: JSON.stringify({
        phone: phoneDigits,
        email: studentEmail
      })
    }).then(function (res) {
      return res.json();
    }).then(function (data) {
      if (!data || !data.success || !data.test_otp) {
        throw new Error((data && data.message) ? data.message : 'Could not generate OTP.');
      }

      var otpCode = String(data.test_otp);
      otpChannel = 'email';
      confirmationResult = {
        confirm: function () {
          return Promise.resolve({ user: { uid: 'email-otp' } });
        }
      };

      var subEl = document.querySelector('#itOtpStepVerify .it-otp-sub');
      if (subEl && studentEmail) {
        subEl.innerHTML = 'We sent a 6-digit verification code to <strong>' + studentEmail + '</strong>.';
      }

      if (typeof emailjs !== 'undefined') {
        var otpParams = {
          name: pendingPayload ? pendingPayload.name : 'Student',
          email: studentEmail,
          phone: phoneDigits,
          number: phoneDigits,
          course: 'OTP Verification Code: ' + otpCode,
          address: 'Netcoder Industrial Training Verification',
          date: new Date().toLocaleDateString('en-IN'),
          slot: 'OTP: ' + otpCode,
          message: 'Your 6-digit Netcoder Industrial Training verification OTP is: ' + otpCode + ' (valid for 10 minutes).'
        };
        emailjs.send('service_fall03r', 'template_lvuwe08', otpParams).catch(function () {
          return emailjs.send('service_xukw6z4', 'template_ny7v7la', otpParams).catch(function () {});
        });
      }

      if (verifyBtn) verifyBtn.disabled = false;
      setStatus('6-digit OTP sent to your email (' + studentEmail + '). Please check your inbox/spam.', 'success');
      startResendTimer(15);
      if (digitInputs[0]) digitInputs[0].focus();
    }).catch(function (err) {
      if (verifyBtn) verifyBtn.disabled = false;
      setStatus(err && err.message ? err.message : 'Failed to send verification OTP. Please try again.', 'error');
    });
  }

  function sendFirebaseOtp(phoneDigits, useAltFallback) {
    if (otpChannel === 'email' && !useAltFallback) {
      sendEmailOtpFallback(phoneDigits);
      return;
    }

    if (typeof firebase === 'undefined' || !firebase.auth) {
      sendEmailOtpFallback(phoneDigits);
      return;
    }

    otpChannel = 'firebase';
    setStatus('Sending 6-digit OTP to +91 ' + phoneDigits + '...', '');
    if (verifyBtn) verifyBtn.disabled = true;
    startResendTimer(15);

    try {
      if (window.itRecaptchaVerifier) {
        try { window.itRecaptchaVerifier.clear(); } catch (e) {}
        window.itRecaptchaVerifier = null;
      }

      var freshSlotId = createFreshRecaptchaSlot();
      var targetApp = getItFirebaseApp(useAltFallback);
      var authInstance = targetApp ? targetApp.auth() : firebase.auth();

      if (!useAltFallback) {
        window.itRecaptchaVerifier = new firebase.auth.RecaptchaVerifier(
          freshSlotId || 'it-recaptcha-container',
          { size: 'invisible' }
        );
      } else {
        window.itRecaptchaVerifier = new firebase.auth.RecaptchaVerifier(
          freshSlotId || 'it-recaptcha-container',
          { size: 'invisible' },
          targetApp || undefined
        );
      }

      window.itRecaptchaVerifier.render().then(function () {
        return authInstance.signInWithPhoneNumber('+91' + phoneDigits, window.itRecaptchaVerifier);
      }).then(function (result) {
        confirmationResult = result;
        if (verifyBtn) verifyBtn.disabled = false;
        setStatus('OTP sent to +91 ' + phoneDigits + '! Enter the 6-digit code.', 'success');
        startWebOtpListener();
        if (digitInputs[0]) digitInputs[0].focus();
      }).catch(function (err) {
        console.error('Firebase OTP error:', err);
        if (window.itRecaptchaVerifier) {
          try { window.itRecaptchaVerifier.clear(); } catch (e) {}
          window.itRecaptchaVerifier = null;
        }
        var code = err && err.code ? err.code : '';
        var msg = err && err.message ? err.message : '';
        var isHostErr = (code === 'auth/captcha-check-failed' || code === 'auth/unauthorized-domain' || msg.indexOf('Hostname match not found') !== -1);
        if (isHostErr && !useAltFallback) {
          sendFirebaseOtp(phoneDigits, true);
          return;
        }
        if (isHostErr && useAltFallback) {
          sendEmailOtpFallback(phoneDigits);
          return;
        }
        if (verifyBtn) verifyBtn.disabled = false;
        setStatus(msg || 'Failed to send OTP. Please check your mobile number.', 'error');
      });
    } catch (err) {
      console.error('Firebase init error:', err);
      sendEmailOtpFallback(phoneDigits);
    }
  }

  function saveTrainingApplication(otpCode, firebaseUid) {
    var applyUrl = window.IT_APPLY_URL || '/training-program/apply';
    var csrf = window.IT_CSRF_TOKEN || (document.querySelector('meta[name="csrf-token"]') && document.querySelector('meta[name="csrf-token"]').getAttribute('content')) || '';

    return fetch(applyUrl, {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'Accept': 'application/json',
        'X-CSRF-TOKEN': csrf
      },
      body: JSON.stringify({
        name: pendingPayload.name,
        email: pendingPayload.email,
        phone: pendingPayload.phone,
        college: pendingPayload.college,
        qualification: pendingPayload.qualification,
        course_domain: pendingPayload.course_domain,
        duration: pendingPayload.duration_backend,
        mode: pendingPayload.mode,
        otp: otpCode,
        firebase_verified: otpChannel === 'firebase',
        firebase_uid: firebaseUid || ''
      })
    }).then(function (res) {
      return res.json().then(function (data) {
        return { ok: res.ok, data: data };
      });
    }).then(function (result) {
      if (!result.ok || !result.data || !result.data.success) {
        throw new Error((result.data && result.data.message) ? result.data.message : 'Could not save your registration.');
      }

      return result.data;
    });
  }

  function verifyOtpAndSave(verifiedCode, verifiedCredential) {
    if (isSubmitting) return;
    var code = verifiedCode || getOtpCode();
    var sharedOtpCredential = verifiedCredential && verifiedCredential.user ? verifiedCredential : null;
    if (code.length !== 6) {
      setStatus('Please enter all 6 digits of the OTP.', 'error');
      return;
    }
    if (!sharedOtpCredential && !confirmationResult) {
      setStatus('Please wait for the OTP to be sent or click Resend OTP.', 'error');
      return;
    }

    isSubmitting = true;
    if (verifyBtn) {
      verifyBtn.disabled = true;
      verifyBtn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Verifying &amp; Saving...';
    }
    setStatus('Verifying OTP and saving your registration...', '');

    var credentialPromise = sharedOtpCredential
      ? Promise.resolve(sharedOtpCredential)
      : confirmationResult.confirm(code);

    credentialPromise.then(function (cred) {
      var uid = cred && cred.user ? cred.user.uid : '';
      return saveTrainingApplication(code, uid);
    }).then(function (savedData) {
      var emailParams = {
        name: pendingPayload.name,
        email: pendingPayload.email,
        student_email: pendingPayload.email,
        reply_to: pendingPayload.email,
        phone: '+91 ' + pendingPayload.phone,
        number: pendingPayload.phone,
        college: pendingPayload.college || 'N/A',
        qualification: pendingPayload.qualification || 'Student',
        domain: pendingPayload.course_domain,
        course_domain: pendingPayload.course_domain,
        course: 'Industrial Training',
        duration: pendingPayload.duration_label,
        mode: pendingPayload.mode,
        application_no: savedData.application_no,
        application_id: savedData.application_no,
        date: new Date().toLocaleDateString('en-IN'),
        slot: 'Application ID: #' + savedData.application_no,
        message: 'Industrial Training Registration #' + savedData.application_no + ' | ' + pendingPayload.name + ' | ' + pendingPayload.email
      };
      return window.emailjs.send('service_lerzdx6', 'template_7o533bo', emailParams, {publicKey: 'Ljkb416M26fW2j4GE'})
        .then(function () { savedData.email_sent = true; return savedData; })
        .catch(function () { savedData.email_sent = false; return savedData; });
    }).then(function (savedData) {
      isSubmitting = false;
      if (verifyBtn) {
        verifyBtn.disabled = false;
        verifyBtn.innerHTML = '<i class="fa-solid fa-shield-check"></i> Verify &amp; Submit';
      }

      if (usingSharedNetcoderOtp) {
        usingSharedNetcoderOtp = false;
        if (leadStatusEl) {
          leadStatusEl.textContent = savedData.email_sent === false
            ? 'Registration saved (#' + savedData.application_no + '), but the confirmation email could not be sent.'
            : 'Registration submitted (#' + savedData.application_no + '). Confirmation email sent.';
          leadStatusEl.style.color = savedData.email_sent === false ? '#b45309' : '#059669';
        }
        form.reset();
        if (typeof window.setRegMode === 'function') window.setRegMode('offline');
        var completedDialog = document.querySelector('dialog.registration-popup[open]');
        if (completedDialog) completedDialog.close();
        return;
      }

      if (stepVerify) stepVerify.style.display = 'none';
      if (stepSuccess) stepSuccess.style.display = 'block';
      if (modal) {
        modal.classList.add('is-open');
        document.body.style.overflow = 'hidden';
      }

      var greetTitleEl = document.getElementById('itOtpGreetingTitle');
      var studentNameEl = document.getElementById('itOtpStudentName');
      if (greetTitleEl && pendingPayload && pendingPayload.name) {
        greetTitleEl.textContent = 'Welcome, ' + pendingPayload.name + '!';
      }
      if (studentNameEl && pendingPayload && pendingPayload.name) {
        studentNameEl.textContent = pendingPayload.name;
      }

      var appNoEl = document.getElementById('itOtpAppNo');
      if (appNoEl) appNoEl.textContent = '#' + (savedData.application_no || '');

      var summaryEl = document.getElementById('itOtpSummary');
      if (summaryEl && pendingPayload) {
        summaryEl.innerHTML =
          '<div><strong>Name:</strong> ' + pendingPayload.name + '</div>' +
          '<div><strong>Mobile:</strong> +91 ' + pendingPayload.phone + '</div>' +
          '<div><strong>Email:</strong> ' + pendingPayload.email + '</div>' +
          '<div><strong>Track:</strong> ' + pendingPayload.course_domain + '</div>' +
          '<div><strong>Duration &amp; Mode:</strong> ' + pendingPayload.duration_label + ' (' + pendingPayload.mode.toUpperCase() + ')</div>';
      }

      var waEl = document.getElementById('itOtpWaLink');
      if (waEl && pendingPayload) {
        var waMsg = 'Hello Netcoder, I just completed my Industrial Training registration (ID: #' +
          (savedData.application_no || '') + '). Name: ' + pendingPayload.name +
          ', Track: ' + pendingPayload.course_domain + ', Duration: ' + pendingPayload.duration_label +
          ', Mode: ' + pendingPayload.mode.toUpperCase() + '.';
        waEl.href = 'https://wa.me/917590832055?text=' + encodeURIComponent(waMsg);
      }

      if (leadStatusEl) {
        if (savedData.email_sent === false) {
          leadStatusEl.textContent = 'Registration saved (#' + (savedData.application_no || '') + '), but the notification email could not be sent. Please contact our team directly.';
          leadStatusEl.style.color = '#b45309';
        } else {
          leadStatusEl.textContent = 'Registration confirmed (#' + (savedData.application_no || '') + ')! Our Netcoder team will reach out to you shortly.';
          leadStatusEl.style.color = '#059669';
        }
      }

      form.reset();
      if (typeof window.setRegMode === 'function') window.setRegMode('offline');
    }).catch(function (err) {
      isSubmitting = false;
      if (verifyBtn) {
        verifyBtn.disabled = false;
        verifyBtn.innerHTML = '<i class="fa-solid fa-shield-check"></i> Verify &amp; Submit';
      }
      var msg = (err && err.code === 'auth/invalid-verification-code')
        ? 'Invalid OTP code. Please check and try again.'
        : (err && err.message ? err.message : 'Verification failed. Please try again.');
      if (sharedOtpCredential && leadStatusEl) {
        leadStatusEl.textContent = msg;
        leadStatusEl.style.color = '#dc2626';
      } else {
        setStatus(msg, 'error');
      }
    });
  }

  if (verifyBtn) {
    verifyBtn.addEventListener('click', verifyOtpAndSave);
  }

  if (resendBtn) {
    resendBtn.addEventListener('click', function () {
      if (pendingPayload && pendingPayload.phone) {
        sendFirebaseOtp(pendingPayload.phone);
      }
    });
  }

  form.addEventListener('submit', function (event) {
    event.preventDefault();
    if (!form.reportValidity()) return;

    var phone = phoneInput.value.replace(/\D/g, '');
    if (!/^\d{10}$/.test(phone)) {
      alert('Please enter a valid 10-digit WhatsApp/mobile number.');
      phoneInput.focus();
      return;
    }

    var durSelect = document.getElementById('regDurationSelect');
    var durRaw = durSelect ? durSelect.value : '6-weeks';
    var durLabel = durSelect && durSelect.selectedIndex >= 0 ? durSelect.options[durSelect.selectedIndex].text : durRaw;

    pendingPayload = {
      name: (document.getElementById('regFullName') ? document.getElementById('regFullName').value : '').trim(),
      phone: phone,
      email: (document.getElementById('regEmail') ? document.getElementById('regEmail').value : '').trim(),
      college: (document.getElementById('regCollege') ? document.getElementById('regCollege').value : '').trim(),
      qualification: (document.getElementById('regAcademicCourse') ? document.getElementById('regAcademicCourse').value : '').trim(),
      course_domain: (document.getElementById('regPreferredCourse') ? document.getElementById('regPreferredCourse').value : '').trim(),
      duration_backend: mapDurationToBackend(durRaw),
      duration_label: durLabel,
      mode: (document.getElementById('regModeInput') ? document.getElementById('regModeInput').value : 'offline') || 'offline'
    };

    otpChannel = 'firebase';
    confirmationResult = null;
    if (typeof window.triggerFirebasePhoneVerification === 'function') {
      usingSharedNetcoderOtp = true;
      var registrationDialog = document.querySelector('dialog.registration-popup[open]');
      if (registrationDialog) registrationDialog.close();
      window.triggerFirebasePhoneVerification({
        phone: phone,
        name: pendingPayload.name,
        onVerified: function (code, verified, credential) {
          if (verified) verifyOtpAndSave(code, credential);
        }
      });
      return;
    }
    usingSharedNetcoderOtp = false;
    var subEl = document.querySelector('#itOtpStepVerify .it-otp-sub');
    if (subEl) {
      subEl.innerHTML = 'We are sending a 6-digit verification code via SMS to <strong id="itOtpPhoneLabel">+91 ' + phone + '</strong>.';
    } else if (phoneLabel) {
      phoneLabel.textContent = '+91 ' + phone;
    }
    openOtpModal();
    sendFirebaseOtp(phone);
  });
})();
