

  <!-- Loading Screen — Ramadona Tech Theme -->
  <div id="loader" class="loader-screen" aria-hidden="true" aria-label="Loading portfolio">
    <div class="loader-tech-grid" aria-hidden="true"></div>
    <div class="loader-scan-line" aria-hidden="true"></div>
    <div class="loader-content">
      <p class="loader-tag" >{{ __('portfolio.loader.init') }}</p>
      <div class="loader-orbit-ring" aria-hidden="true">
        <span class="loader-orbit-icon"><i class="fas fa-code"></i></span>
        <span class="loader-orbit-icon"><i class="fab fa-js-square"></i></span>
        <span class="loader-orbit-icon"><i class="fab fa-react"></i></span>
        <span class="loader-orbit-icon"><i class="fas fa-terminal"></i></span>
      </div>
      <h1 class="loader-brand" id="loaderBrand" aria-label="Ramadona">
        <span class="loader-char">R</span><span class="loader-char">a</span><span class="loader-char">m</span><span class="loader-char">a</span><span class="loader-char">d</span><span class="loader-char">o</span><span class="loader-char">n</span><span class="loader-char">a</span>
      </h1>
      <div class="loader-brackets" aria-hidden="true">&lt;<span>/</span>&gt;</div>
      <div class="loader-bar">
        <div class="loader-progress" id="loaderProgressBar"></div>
      </div>
      <p class="loader-status" id="loaderStatus" >{{ __('portfolio.loader.status') }}</p>
    </div>
  </div>

  <!-- Scroll Progress Bar -->
  <div id="scroll-progress" class="scroll-progress" role="progressbar" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100" aria-label="Page scroll progress"></div>

  <!-- Navigation -->
  <header>
    <nav id="navbar" class="navbar navbar-expand-lg fixed-top glass-nav" aria-label="Main navigation">
      <div class="container">
        <a class="navbar-brand brand-logo" href="#hero" aria-label="Alex Morgan Home">
          <span class="brand-icon">AM</span>
          <span class="brand-text">Alex<span class="gradient-text">Morgan</span></span>
        </a>

        <div class="lang-switcher navbar-toggler d-lg-none" role="group" aria-label="Language selector">
          <button class="lang-btn active" data-lang="en" aria-pressed="true">EN</button>
          <button class="lang-btn" data-lang="ar" aria-pressed="false">AR</button>
        </div>

        <div class="collapse navbar-collapse mobile-side-nav" id="navbarNav">
          <div class="mobile-side-nav-header d-lg-none">
            <div class="mobile-side-nav-brand">
              <span class="brand-icon">AM</span>
              <span >{{ __('portfolio.nav.menu') }}</span>
            </div>
            <button type="button" class="mobile-side-nav-close" id="mobileSideNavClose" aria-label="Close menu">
              <i class="fas fa-times" aria-hidden="true"></i>
            </button>
          </div>
          <ul class="navbar-nav mx-auto">
            <li class="nav-item"><a class="nav-link active" href="#hero" >{{ __('portfolio.nav.home') }}</a></li>
            <li class="nav-item"><a class="nav-link" href="#about" >{{ __('portfolio.nav.about') }}</a></li>
            <li class="nav-item"><a class="nav-link" href="#services" >{{ __('portfolio.nav.services') }}</a></li>
            <li class="nav-item"><a class="nav-link" href="#skills" >{{ __('portfolio.nav.skills') }}</a></li>
            <li class="nav-item"><a class="nav-link" href="#portfolio" >{{ __('portfolio.nav.portfolio') }}</a></li>
            <li class="nav-item"><a class="nav-link" href="#experience" >{{ __('portfolio.nav.experience') }}</a></li>
            <li class="nav-item"><a class="nav-link" href="#pricing" >{{ __('portfolio.nav.pricing') }}</a></li>
            <li class="nav-item"><a class="nav-link" href="#blog" >{{ __('portfolio.nav.blog') }}</a></li>
            <li class="nav-item"><a class="nav-link" href="#contact" >{{ __('portfolio.nav.contact') }}</a></li>
          </ul>

          <div class="nav-actions d-flex align-items-center gap-3">
            <!-- Language Switcher -->
            <div class="lang-switcher d-none d-lg-flex" role="group" aria-label="Language selector">
              <button class="lang-btn active" data-lang="en" aria-pressed="true">EN</button>
              <button class="lang-btn" data-lang="ar" aria-pressed="false">AR</button>
            </div>
            <a href="#contact" class="btn btn-primary btn-sm nav-cta" >{{ __('portfolio.nav.hire') }}</a>
          </div>
        </div>
      </div>
    </nav>
  </header>

  <div class="mobile-nav-overlay" id="mobileNavOverlay" aria-hidden="true"></div>

  <main>

    <!-- Hero Section -->
    <section id="hero" class="hero-section" aria-labelledby="hero-title">
      <canvas id="particles-canvas" aria-hidden="true"></canvas>
      <div class="hero-gradient-orb hero-orb-1" aria-hidden="true"></div>
      <div class="hero-gradient-orb hero-orb-2" aria-hidden="true"></div>

      <div class="container">
        <div class="row align-items-center min-vh-100">
          <div class="col-lg-6 order-lg-1 order-2" data-aos="fade-right" data-aos-duration="1000">
            <div class="hero-content">
              <span class="hero-badge glass-card" >{{ __('portfolio.hero.badge') }}</span>
              <h1 id="hero-title" class="hero-title">
                <span >{{ __('portfolio.hero.greeting') }}</span>
                <span class="gradient-text">Alex Morgan</span>
              </h1>
              <h2 class="hero-subtitle">
                <span id="typing-text" aria-live="polite"></span>
                <span class="typing-cursor" aria-hidden="true">|</span>
              </h2>
              <p class="hero-description" >{{ __('portfolio.hero.description') }}</p>
              <div class="hero-cta">
                <a href="#contact" class="btn btn-primary btn-lg btn-glow" >{{ __('portfolio.hero.hireBtn') }}<i class="fas fa-rocket me-2" aria-hidden="true"></i>Hire Me
                </a>
                <a href="{{ asset('assets/cv/resume.pdf') }}" class="btn btn-outline-light btn-lg" download >{{ __('portfolio.hero.cvBtn') }}<i class="fas fa-download me-2" aria-hidden="true"></i>Download CV
                </a>
              </div>
              <div class="hero-social">
                <a href="https://github.com/alexmorgan" target="_blank" rel="noopener noreferrer" aria-label="GitHub Profile"><i class="fab fa-github"></i></a>
                <a href="https://linkedin.com/in/alexmorgan" target="_blank" rel="noopener noreferrer" aria-label="LinkedIn Profile"><i class="fab fa-linkedin-in"></i></a>
                <a href="https://twitter.com/alexmorgan_dev" target="_blank" rel="noopener noreferrer" aria-label="Twitter Profile"><i class="fab fa-x-twitter"></i></a>
                <a href="https://dribbble.com/alexmorgan" target="_blank" rel="noopener noreferrer" aria-label="Dribbble Profile"><i class="fab fa-dribbble"></i></a>
              </div>
            </div>
          </div>

          <div class="col-lg-6 order-lg-2 order-1" data-aos="fade-left" data-aos-duration="1000">
            <div class="hero-image-wrapper">
              <div class="hero-image-ring" aria-hidden="true"></div>
              <div class="hero-image-glow" aria-hidden="true"></div>
              <img src="{{ asset('assets/images/profile.jpg') }}" alt="Alex Morgan - Full-Stack Developer professional headshot" class="hero-profile-img" width="500" height="500" loading="eager">
              <div class="floating-badge badge-1 glass-card">
                <i class="fas fa-code gradient-text" aria-hidden="true"></i>
                <span>150+ Projects</span>
              </div>
              <div class="floating-badge badge-2 glass-card">
                <i class="fas fa-star gradient-text" aria-hidden="true"></i>
                <span>4.9 Rating</span>
              </div>
              <div class="floating-badge badge-3 glass-card">
                <i class="fas fa-globe gradient-text" aria-hidden="true"></i>
                <span>30+ Countries</span>
              </div>
            </div>
          </div>
        </div>
      </div>

      <a href="#about" class="scroll-indicator" aria-label="Scroll to about section">
        <span class="scroll-mouse" aria-hidden="true"></span>
        <span >{{ __('portfolio.hero.scroll') }}</span>
      </a>
    </section>

    <!-- About Section -->
    <section id="about" class="section-padding" aria-labelledby="about-title">
      <div class="container">
        <div class="section-header text-center" data-aos="fade-up">
          <span class="section-badge" >{{ __('portfolio.about.badge') }}</span>
          <h2 id="about-title" class="section-title" >{{ __('portfolio.about.title') }}</h2>
          <p class="section-subtitle" >{{ __('portfolio.about.subtitle') }}</p>
        </div>

        <div class="row align-items-center g-5 mt-4">
          <div class="col-lg-5" data-aos="fade-right">
            <div class="about-image-wrapper">
              <img src="{{ asset('assets/images/about.jpg') }}" alt="Alex Morgan working on a laptop in a modern workspace" class="about-img" width="600" height="700" loading="lazy">
              <div class="about-experience-badge glass-card">
                <span class="exp-number">10+</span>
                <span class="exp-text" >{{ __('portfolio.about.yearsExp') }}</span>
              </div>
            </div>
          </div>

          <div class="col-lg-7" data-aos="fade-left">
            <div class="about-content">
              <h3 class="about-heading" >{{ __('portfolio.about.heading') }}</h3>
              <p >{{ __('portfolio.about.bio1') }}</p>
              <p >{{ __('portfolio.about.bio2') }}</p>

              <ul class="about-highlights">
                <li><i class="fas fa-check-circle" aria-hidden="true"></i><span >{{ __('portfolio.about.highlight1') }}</span></li>
                <li><i class="fas fa-check-circle" aria-hidden="true"></i><span >{{ __('portfolio.about.highlight2') }}</span></li>
                <li><i class="fas fa-check-circle" aria-hidden="true"></i><span >{{ __('portfolio.about.highlight3') }}</span></li>
                <li><i class="fas fa-check-circle" aria-hidden="true"></i><span >{{ __('portfolio.about.highlight4') }}</span></li>
              </ul>

              <a href="#contact" class="btn btn-primary" >{{ __('portfolio.about.cta') }}</a>
            </div>
          </div>
        </div>

        <!-- Statistics Counters -->
        <div class="row stats-row g-4 mt-5">
          <div class="col-6 col-md-3" data-aos="fade-up" data-aos-delay="100">
            <div class="stat-card glass-card text-center">
              <div class="stat-icon"><i class="fas fa-project-diagram" aria-hidden="true"></i></div>
              <span class="stat-number" data-count="150">0</span><span class="stat-suffix">+</span>
              <p class="stat-label" >{{ __('portfolio.stats.projects') }}</p>
            </div>
          </div>
          <div class="col-6 col-md-3" data-aos="fade-up" data-aos-delay="200">
            <div class="stat-card glass-card text-center">
              <div class="stat-icon"><i class="fas fa-users" aria-hidden="true"></i></div>
              <span class="stat-number" data-count="80">0</span><span class="stat-suffix">+</span>
              <p class="stat-label" >{{ __('portfolio.stats.clients') }}</p>
            </div>
          </div>
          <div class="col-6 col-md-3" data-aos="fade-up" data-aos-delay="300">
            <div class="stat-card glass-card text-center">
              <div class="stat-icon"><i class="fas fa-award" aria-hidden="true"></i></div>
              <span class="stat-number" data-count="12">0</span>
              <p class="stat-label" >{{ __('portfolio.stats.awards') }}</p>
            </div>
          </div>
          <div class="col-6 col-md-3" data-aos="fade-up" data-aos-delay="400">
            <div class="stat-card glass-card text-center">
              <div class="stat-icon"><i class="fas fa-coffee" aria-hidden="true"></i></div>
              <span class="stat-number" data-count="5000">0</span><span class="stat-suffix">+</span>
              <p class="stat-label" >{{ __('portfolio.stats.coffee') }}</p>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Services Section -->
    <section id="services" class="section-padding bg-section" aria-labelledby="services-title">
      <div class="container">
        <div class="section-header text-center" data-aos="fade-up">
          <span class="section-badge" >{{ __('portfolio.services.badge') }}</span>
          <h2 id="services-title" class="section-title" >{{ __('portfolio.services.title') }}</h2>
          <p class="section-subtitle" >{{ __('portfolio.services.subtitle') }}</p>
        </div>

        <div class="row g-4 mt-4">
          <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="100">
            <article class="service-card glass-card h-100">
              <div class="service-icon"><i class="fas fa-laptop-code" aria-hidden="true"></i></div>
              <h3 >{{ __('portfolio.services.web.title') }}</h3>
              <p >{{ __('portfolio.services.web.desc') }}</p>
              <ul class="service-features">
                <li >{{ __('portfolio.services.web.f1') }}</li>
                <li >{{ __('portfolio.services.web.f2') }}</li>
                <li >{{ __('portfolio.services.web.f3') }}</li>
              </ul>
              <a href="#contact" class="service-link" >{{ __('portfolio.services.learnMore') }}<i class="fas fa-arrow-right" aria-hidden="true"></i></a>
            </article>
          </div>

          <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="200">
            <article class="service-card glass-card h-100">
              <div class="service-icon"><i class="fas fa-palette" aria-hidden="true"></i></div>
              <h3 >{{ __('portfolio.services.design.title') }}</h3>
              <p >{{ __('portfolio.services.design.desc') }}</p>
              <ul class="service-features">
                <li >{{ __('portfolio.services.design.f1') }}</li>
                <li >{{ __('portfolio.services.design.f2') }}</li>
                <li >{{ __('portfolio.services.design.f3') }}</li>
              </ul>
              <a href="#contact" class="service-link" >{{ __('portfolio.services.learnMore') }}<i class="fas fa-arrow-right" aria-hidden="true"></i></a>
            </article>
          </div>

          <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="300">
            <article class="service-card glass-card h-100">
              <div class="service-icon"><i class="fas fa-search" aria-hidden="true"></i></div>
              <h3 >{{ __('portfolio.services.seo.title') }}</h3>
              <p >{{ __('portfolio.services.seo.desc') }}</p>
              <ul class="service-features">
                <li >{{ __('portfolio.services.seo.f1') }}</li>
                <li >{{ __('portfolio.services.seo.f2') }}</li>
                <li >{{ __('portfolio.services.seo.f3') }}</li>
              </ul>
              <a href="#contact" class="service-link" >{{ __('portfolio.services.learnMore') }}<i class="fas fa-arrow-right" aria-hidden="true"></i></a>
            </article>
          </div>

          <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="100">
            <article class="service-card glass-card h-100">
              <div class="service-icon"><i class="fas fa-mobile-alt" aria-hidden="true"></i></div>
              <h3 >{{ __('portfolio.services.mobile.title') }}</h3>
              <p >{{ __('portfolio.services.mobile.desc') }}</p>
              <ul class="service-features">
                <li >{{ __('portfolio.services.mobile.f1') }}</li>
                <li >{{ __('portfolio.services.mobile.f2') }}</li>
                <li >{{ __('portfolio.services.mobile.f3') }}</li>
              </ul>
              <a href="#contact" class="service-link" >{{ __('portfolio.services.learnMore') }}<i class="fas fa-arrow-right" aria-hidden="true"></i></a>
            </article>
          </div>

          <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="200">
            <article class="service-card glass-card h-100">
              <div class="service-icon"><i class="fas fa-cloud" aria-hidden="true"></i></div>
              <h3 >{{ __('portfolio.services.cloud.title') }}</h3>
              <p >{{ __('portfolio.services.cloud.desc') }}</p>
              <ul class="service-features">
                <li >{{ __('portfolio.services.cloud.f1') }}</li>
                <li >{{ __('portfolio.services.cloud.f2') }}</li>
                <li >{{ __('portfolio.services.cloud.f3') }}</li>
              </ul>
              <a href="#contact" class="service-link" >{{ __('portfolio.services.learnMore') }}<i class="fas fa-arrow-right" aria-hidden="true"></i></a>
            </article>
          </div>

          <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="300">
            <article class="service-card glass-card h-100">
              <div class="service-icon"><i class="fas fa-lightbulb" aria-hidden="true"></i></div>
              <h3 >{{ __('portfolio.services.consulting.title') }}</h3>
              <p >{{ __('portfolio.services.consulting.desc') }}</p>
              <ul class="service-features">
                <li >{{ __('portfolio.services.consulting.f1') }}</li>
                <li >{{ __('portfolio.services.consulting.f2') }}</li>
                <li >{{ __('portfolio.services.consulting.f3') }}</li>
              </ul>
              <a href="#contact" class="service-link" >{{ __('portfolio.services.learnMore') }}<i class="fas fa-arrow-right" aria-hidden="true"></i></a>
            </article>
          </div>
        </div>
      </div>
    </section>

    <!-- Skills Section -->
    <section id="skills" class="section-padding" aria-labelledby="skills-title">
      <div class="container">
        <div class="section-header text-center" data-aos="fade-up">
          <span class="section-badge" >{{ __('portfolio.skills.badge') }}</span>
          <h2 id="skills-title" class="section-title" >{{ __('portfolio.skills.title') }}</h2>
          <p class="section-subtitle" >{{ __('portfolio.skills.subtitle') }}</p>
        </div>

        <div class="row g-5 mt-4">
          <!-- Technical Skills -->
          <div class="col-lg-6" data-aos="fade-right">
            <h3 class="skills-category-title"><i class="fas fa-code me-2" aria-hidden="true"></i><span >{{ __('portfolio.skills.technical') }}</span></h3>
            <div class="skill-item">
              <div class="skill-header"><span>JavaScript / TypeScript</span><span class="skill-percent">95%</span></div>
              <div class="skill-bar"><div class="skill-progress" data-width="95"></div></div>
            </div>
            <div class="skill-item">
              <div class="skill-header"><span>React / Next.js</span><span class="skill-percent">92%</span></div>
              <div class="skill-bar"><div class="skill-progress" data-width="92"></div></div>
            </div>
            <div class="skill-item">
              <div class="skill-header"><span>Node.js / Express</span><span class="skill-percent">88%</span></div>
              <div class="skill-bar"><div class="skill-progress" data-width="88"></div></div>
            </div>
            <div class="skill-item">
              <div class="skill-header"><span>HTML5 / CSS3 / SASS</span><span class="skill-percent">98%</span></div>
              <div class="skill-bar"><div class="skill-progress" data-width="98"></div></div>
            </div>
            <div class="skill-item">
              <div class="skill-header"><span>Python / Django</span><span class="skill-percent">85%</span></div>
              <div class="skill-bar"><div class="skill-progress" data-width="85"></div></div>
            </div>
            <div class="skill-item">
              <div class="skill-header"><span>AWS / Docker / DevOps</span><span class="skill-percent">82%</span></div>
              <div class="skill-bar"><div class="skill-progress" data-width="82"></div></div>
            </div>
          </div>

          <!-- Soft Skills -->
          <div class="col-lg-6" data-aos="fade-left">
            <h3 class="skills-category-title"><i class="fas fa-brain me-2" aria-hidden="true"></i><span >{{ __('portfolio.skills.soft') }}</span></h3>
            <div class="skill-item">
              <div class="skill-header"><span >{{ __('portfolio.skills.communication') }}</span><span class="skill-percent">96%</span></div>
              <div class="skill-bar"><div class="skill-progress" data-width="96"></div></div>
            </div>
            <div class="skill-item">
              <div class="skill-header"><span >{{ __('portfolio.skills.problem') }}</span><span class="skill-percent">94%</span></div>
              <div class="skill-bar"><div class="skill-progress" data-width="94"></div></div>
            </div>
            <div class="skill-item">
              <div class="skill-header"><span >{{ __('portfolio.skills.leadership') }}</span><span class="skill-percent">90%</span></div>
              <div class="skill-bar"><div class="skill-progress" data-width="90"></div></div>
            </div>
            <div class="skill-item">
              <div class="skill-header"><span >{{ __('portfolio.skills.creativity') }}</span><span class="skill-percent">93%</span></div>
              <div class="skill-bar"><div class="skill-progress" data-width="93"></div></div>
            </div>
            <div class="skill-item">
              <div class="skill-header"><span >{{ __('portfolio.skills.time') }}</span><span class="skill-percent">91%</span></div>
              <div class="skill-bar"><div class="skill-progress" data-width="91"></div></div>
            </div>
            <div class="skill-item">
              <div class="skill-header"><span >{{ __('portfolio.skills.adaptability') }}</span><span class="skill-percent">95%</span></div>
              <div class="skill-bar"><div class="skill-progress" data-width="95"></div></div>
            </div>
          </div>
        </div>

        <!-- Tech Stack Icons -->
        <div class="tech-stack mt-5" data-aos="zoom-in">
          <div class="tech-stack-inner">
            <div class="tech-icon" title="HTML5"><i class="fab fa-html5"></i></div>
            <div class="tech-icon" title="CSS3"><i class="fab fa-css3-alt"></i></div>
            <div class="tech-icon" title="JavaScript"><i class="fab fa-js"></i></div>
            <div class="tech-icon" title="React"><i class="fab fa-react"></i></div>
            <div class="tech-icon" title="Node.js"><i class="fab fa-node-js"></i></div>
            <div class="tech-icon" title="Python"><i class="fab fa-python"></i></div>
            <div class="tech-icon" title="Git"><i class="fab fa-git-alt"></i></div>
            <div class="tech-icon" title="Docker"><i class="fab fa-docker"></i></div>
            <div class="tech-icon" title="Figma"><i class="fab fa-figma"></i></div>
            <div class="tech-icon" title="AWS"><i class="fab fa-aws"></i></div>
          </div>
        </div>
      </div>
    </section>

    <!-- Portfolio Section -->
    <section id="portfolio" class="section-padding bg-section" aria-labelledby="portfolio-title">
      <div class="container">
        <div class="section-header text-center" data-aos="fade-up">
          <span class="section-badge" >{{ __('portfolio.portfolio.badge') }}</span>
          <h2 id="portfolio-title" class="section-title" >{{ __('portfolio.portfolio.title') }}</h2>
          <p class="section-subtitle" >{{ __('portfolio.portfolio.subtitle') }}</p>
        </div>

        <!-- Portfolio Filter -->
        <div class="portfolio-filter text-center mt-4" data-aos="fade-up" role="group" aria-label="Portfolio filter">
          <button class="filter-btn active" data-filter="all" >{{ __('portfolio.portfolio.filter.all') }}</button>
          <button class="filter-btn" data-filter="web" >{{ __('portfolio.portfolio.filter.web') }}</button>
          <button class="filter-btn" data-filter="design" >{{ __('portfolio.portfolio.filter.design') }}</button>
          <button class="filter-btn" data-filter="mobile" >{{ __('portfolio.portfolio.filter.mobile') }}</button>
        </div>

        <div class="row g-4 mt-4 portfolio-grid">
          <div class="col-md-6 col-lg-4 portfolio-item" data-category="web" data-aos="fade-up" data-aos-delay="100">
            <article class="portfolio-card">
              <div class="portfolio-image">
                <a href="{{ route('projects.show', 'fintrack-pro') }}"><img src="{{ asset('assets/images/portfolio/project-1.jpg') }}" alt="FinTrack Pro - Financial dashboard web application" width="600" height="400" loading="lazy"></a>
                <div class="portfolio-overlay">
                  <div class="portfolio-links">
                    <a href="{{ route('projects.show', 'fintrack-pro') }}" aria-label="FinTrack Pro Details"><i class="fas fa-eye"></i></a>
                    <a href="https://demo.example.com/fintrack" target="_blank" rel="noopener noreferrer" aria-label="FinTrack Pro Live Demo"><i class="fas fa-external-link-alt"></i></a>
                    <a href="https://github.com/alexmorgan/fintrack" target="_blank" rel="noopener noreferrer" aria-label="FinTrack Pro GitHub"><i class="fab fa-github"></i></a>
                  </div>
                </div>
              </div>
              <div class="portfolio-content glass-card">
                <h3><a href="{{ route('projects.show', 'fintrack-pro') }}">FinTrack Pro</a></h3>
                <p >{{ __('portfolio.portfolio.p1.desc') }}</p>
                <div class="portfolio-tags">
                  <span>React</span><span>Node.js</span><span>MongoDB</span>
                </div>
                <a href="{{ route('projects.show', 'fintrack-pro') }}" class="portfolio-view-details" >{{ __('portfolio.detail.viewProject') }}<i class="fas fa-arrow-right"></i></a>
              </div>
            </article>
          </div>

          <div class="col-md-6 col-lg-4 portfolio-item" data-category="design" data-aos="fade-up" data-aos-delay="200">
            <article class="portfolio-card">
              <div class="portfolio-image">
                <a href="{{ route('projects.show', 'luxebrand') }}"><img src="{{ asset('assets/images/portfolio/project-2.jpg') }}" alt="LuxeBrand - Premium e-commerce design system" width="600" height="400" loading="lazy"></a>
                <div class="portfolio-overlay">
                  <div class="portfolio-links">
                    <a href="{{ route('projects.show', 'luxebrand') }}" aria-label="LuxeBrand Details"><i class="fas fa-eye"></i></a>
                    <a href="https://demo.example.com/luxebrand" target="_blank" rel="noopener noreferrer" aria-label="LuxeBrand Live Demo"><i class="fas fa-external-link-alt"></i></a>
                    <a href="https://github.com/alexmorgan/luxebrand" target="_blank" rel="noopener noreferrer" aria-label="LuxeBrand GitHub"><i class="fab fa-github"></i></a>
                  </div>
                </div>
              </div>
              <div class="portfolio-content glass-card">
                <h3><a href="{{ route('projects.show', 'luxebrand') }}">LuxeBrand</a></h3>
                <p >{{ __('portfolio.portfolio.p2.desc') }}</p>
                <div class="portfolio-tags">
                  <span>Next.js</span><span>Three.js</span><span>Stripe</span>
                </div>
                <a href="{{ route('projects.show', 'luxebrand') }}" class="portfolio-view-details" >{{ __('portfolio.detail.viewProject') }}<i class="fas fa-arrow-right"></i></a>
              </div>
            </article>
          </div>

          <div class="col-md-6 col-lg-4 portfolio-item" data-category="mobile" data-aos="fade-up" data-aos-delay="300">
            <article class="portfolio-card">
              <div class="portfolio-image">
                <a href="{{ route('projects.show', 'healthpulse') }}"><img src="{{ asset('assets/images/portfolio/project-3.jpg') }}" alt="HealthPulse - Mobile health tracking application" width="600" height="400" loading="lazy"></a>
                <div class="portfolio-overlay">
                  <div class="portfolio-links">
                    <a href="{{ route('projects.show', 'healthpulse') }}" aria-label="HealthPulse Details"><i class="fas fa-eye"></i></a>
                    <a href="https://demo.example.com/healthpulse" target="_blank" rel="noopener noreferrer" aria-label="HealthPulse Live Demo"><i class="fas fa-external-link-alt"></i></a>
                    <a href="https://github.com/alexmorgan/healthpulse" target="_blank" rel="noopener noreferrer" aria-label="HealthPulse GitHub"><i class="fab fa-github"></i></a>
                  </div>
                </div>
              </div>
              <div class="portfolio-content glass-card">
                <h3><a href="{{ route('projects.show', 'healthpulse') }}">HealthPulse</a></h3>
                <p >{{ __('portfolio.portfolio.p3.desc') }}</p>
                <div class="portfolio-tags">
                  <span>React Native</span><span>Firebase</span><span>HealthKit</span>
                </div>
                <a href="{{ route('projects.show', 'healthpulse') }}" class="portfolio-view-details" >{{ __('portfolio.detail.viewProject') }}<i class="fas fa-arrow-right"></i></a>
              </div>
            </article>
          </div>

          <div class="col-md-6 col-lg-4 portfolio-item" data-category="web" data-aos="fade-up" data-aos-delay="100">
            <article class="portfolio-card">
              <div class="portfolio-image">
                <a href="{{ route('projects.show', 'cloudsync') }}"><img src="{{ asset('assets/images/portfolio/project-4.jpg') }}" alt="CloudSync - SaaS collaboration platform" width="600" height="400" loading="lazy"></a>
                <div class="portfolio-overlay">
                  <div class="portfolio-links">
                    <a href="{{ route('projects.show', 'cloudsync') }}" aria-label="CloudSync Details"><i class="fas fa-eye"></i></a>
                    <a href="https://demo.example.com/cloudsync" target="_blank" rel="noopener noreferrer" aria-label="CloudSync Live Demo"><i class="fas fa-external-link-alt"></i></a>
                    <a href="https://github.com/alexmorgan/cloudsync" target="_blank" rel="noopener noreferrer" aria-label="CloudSync GitHub"><i class="fab fa-github"></i></a>
                  </div>
                </div>
              </div>
              <div class="portfolio-content glass-card">
                <h3><a href="{{ route('projects.show', 'cloudsync') }}">CloudSync</a></h3>
                <p >{{ __('portfolio.portfolio.p4.desc') }}</p>
                <div class="portfolio-tags">
                  <span>Vue.js</span><span>GraphQL</span><span>AWS</span>
                </div>
                <a href="{{ route('projects.show', 'cloudsync') }}" class="portfolio-view-details" >{{ __('portfolio.detail.viewProject') }}<i class="fas fa-arrow-right"></i></a>
              </div>
            </article>
          </div>

          <div class="col-md-6 col-lg-4 portfolio-item" data-category="design" data-aos="fade-up" data-aos-delay="200">
            <article class="portfolio-card">
              <div class="portfolio-image">
                <a href="{{ route('projects.show', 'artistry-hub') }}"><img src="{{ asset('assets/images/portfolio/project-5.jpg') }}" alt="Artistry Hub - Creative portfolio platform design" width="600" height="400" loading="lazy"></a>
                <div class="portfolio-overlay">
                  <div class="portfolio-links">
                    <a href="{{ route('projects.show', 'artistry-hub') }}" aria-label="Artistry Hub Details"><i class="fas fa-eye"></i></a>
                    <a href="https://demo.example.com/artistry" target="_blank" rel="noopener noreferrer" aria-label="Artistry Hub Live Demo"><i class="fas fa-external-link-alt"></i></a>
                    <a href="https://github.com/alexmorgan/artistry" target="_blank" rel="noopener noreferrer" aria-label="Artistry Hub GitHub"><i class="fab fa-github"></i></a>
                  </div>
                </div>
              </div>
              <div class="portfolio-content glass-card">
                <h3><a href="{{ route('projects.show', 'artistry-hub') }}">Artistry Hub</a></h3>
                <p >{{ __('portfolio.portfolio.p5.desc') }}</p>
                <div class="portfolio-tags">
                  <span>Figma</span><span>WordPress</span><span>PHP</span>
                </div>
                <a href="{{ route('projects.show', 'artistry-hub') }}" class="portfolio-view-details" >{{ __('portfolio.detail.viewProject') }}<i class="fas fa-arrow-right"></i></a>
              </div>
            </article>
          </div>

          <div class="col-md-6 col-lg-4 portfolio-item" data-category="mobile" data-aos="fade-up" data-aos-delay="300">
            <article class="portfolio-card">
              <div class="portfolio-image">
                <a href="{{ route('projects.show', 'foodiego') }}"><img src="{{ asset('assets/images/portfolio/project-6.jpg') }}" alt="FoodieGo - Food delivery mobile application" width="600" height="400" loading="lazy"></a>
                <div class="portfolio-overlay">
                  <div class="portfolio-links">
                    <a href="{{ route('projects.show', 'foodiego') }}" aria-label="FoodieGo Details"><i class="fas fa-eye"></i></a>
                    <a href="https://demo.example.com/foodiego" target="_blank" rel="noopener noreferrer" aria-label="FoodieGo Live Demo"><i class="fas fa-external-link-alt"></i></a>
                    <a href="https://github.com/alexmorgan/foodiego" target="_blank" rel="noopener noreferrer" aria-label="FoodieGo GitHub"><i class="fab fa-github"></i></a>
                  </div>
                </div>
              </div>
              <div class="portfolio-content glass-card">
                <h3><a href="{{ route('projects.show', 'foodiego') }}">FoodieGo</a></h3>
                <p >{{ __('portfolio.portfolio.p6.desc') }}</p>
                <div class="portfolio-tags">
                  <span>Flutter</span><span>Node.js</span><span>Redis</span>
                </div>
                <a href="{{ route('projects.show', 'foodiego') }}" class="portfolio-view-details" >{{ __('portfolio.detail.viewProject') }}<i class="fas fa-arrow-right"></i></a>
              </div>
            </article>
          </div>
        </div>
      </div>
    </section>

    <!-- Testimonials Section -->
    <section id="testimonials" class="section-padding" aria-labelledby="testimonials-title">
      <div class="container">
        <div class="section-header text-center" data-aos="fade-up">
          <span class="section-badge" >{{ __('portfolio.testimonials.badge') }}</span>
          <h2 id="testimonials-title" class="section-title" >{{ __('portfolio.testimonials.title') }}</h2>
          <p class="section-subtitle" >{{ __('portfolio.testimonials.subtitle') }}</p>
        </div>

        <div class="testimonial-slider-wrapper mt-5" data-aos="fade-up">
          <div class="testimonial-slider" id="testimonialSlider" aria-live="polite">
            <div class="testimonial-track">
              <!-- Slide 1 -->
              <div class="testimonial-slide active">
                <blockquote class="testimonial-card glass-card">
                  <div class="testimonial-rating" aria-label="5 out of 5 stars">
                    <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                  </div>
                  <p class="testimonial-text" >{{ __('portfolio.testimonials.t1.text') }}</p>
                  <footer class="testimonial-author">
                    <img src="{{ asset('assets/images/testimonials/client-1.jpg') }}" alt="Sarah Chen - CEO of TechVentures" width="60" height="60" loading="lazy">
                    <div>
                      <cite>Sarah Chen</cite>
                      <span >{{ __('portfolio.testimonials.t1.role') }}</span>
                    </div>
                  </footer>
                </blockquote>
              </div>

              <!-- Slide 2 -->
              <div class="testimonial-slide">
                <blockquote class="testimonial-card glass-card">
                  <div class="testimonial-rating" aria-label="5 out of 5 stars">
                    <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                  </div>
                  <p class="testimonial-text" >{{ __('portfolio.testimonials.t2.text') }}</p>
                  <footer class="testimonial-author">
                    <img src="{{ asset('assets/images/testimonials/client-2.jpg') }}" alt="Marcus Johnson - Founder of GrowthLab" width="60" height="60" loading="lazy">
                    <div>
                      <cite>Marcus Johnson</cite>
                      <span >{{ __('portfolio.testimonials.t2.role') }}</span>
                    </div>
                  </footer>
                </blockquote>
              </div>

              <!-- Slide 3 -->
              <div class="testimonial-slide">
                <blockquote class="testimonial-card glass-card">
                  <div class="testimonial-rating" aria-label="5 out of 5 stars">
                    <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                  </div>
                  <p class="testimonial-text" >{{ __('portfolio.testimonials.t3.text') }}</p>
                  <footer class="testimonial-author">
                    <img src="{{ asset('assets/images/testimonials/client-3.jpg') }}" alt="Emily Rodriguez - Marketing Director at BrandForge" width="60" height="60" loading="lazy">
                    <div>
                      <cite>Emily Rodriguez</cite>
                      <span >{{ __('portfolio.testimonials.t3.role') }}</span>
                    </div>
                  </footer>
                </blockquote>
              </div>
            </div>
          </div>

          <div class="testimonial-controls">
            <button class="testimonial-btn prev" id="testimonialPrev" aria-label="Previous testimonial"><i class="fas fa-chevron-left"></i></button>
            <div class="testimonial-dots" id="testimonialDots" role="tablist" aria-label="Testimonial navigation"></div>
            <button class="testimonial-btn next" id="testimonialNext" aria-label="Next testimonial"><i class="fas fa-chevron-right"></i></button>
          </div>
        </div>
      </div>
    </section>

    <!-- Experience Timeline Section -->
    <section id="experience" class="section-padding bg-section" aria-labelledby="experience-title">
      <div class="container">
        <div class="section-header text-center" data-aos="fade-up">
          <span class="section-badge" >{{ __('portfolio.experience.badge') }}</span>
          <h2 id="experience-title" class="section-title" >{{ __('portfolio.experience.title') }}</h2>
          <p class="section-subtitle" >{{ __('portfolio.experience.subtitle') }}</p>
        </div>

        <div class="timeline mt-5">
          <div class="timeline-item" data-aos="fade-up" data-aos-delay="100">
            <div class="timeline-dot"></div>
            <div class="timeline-content glass-card">
              <span class="timeline-date">2022 — Present</span>
              <h3 >{{ __('portfolio.experience.e1.title') }}</h3>
              <h4>Freelance / Remote</h4>
              <p >{{ __('portfolio.experience.e1.desc') }}</p>
            </div>
          </div>

          <div class="timeline-item" data-aos="fade-up" data-aos-delay="200">
            <div class="timeline-dot"></div>
            <div class="timeline-content glass-card">
              <span class="timeline-date">2019 — 2022</span>
              <h3 >{{ __('portfolio.experience.e2.title') }}</h3>
              <h4>InnovateTech Solutions</h4>
              <p >{{ __('portfolio.experience.e2.desc') }}</p>
            </div>
          </div>

          <div class="timeline-item" data-aos="fade-up" data-aos-delay="300">
            <div class="timeline-dot"></div>
            <div class="timeline-content glass-card">
              <span class="timeline-date">2016 — 2019</span>
              <h3 >{{ __('portfolio.experience.e3.title') }}</h3>
              <h4>DigitalCraft Agency</h4>
              <p >{{ __('portfolio.experience.e3.desc') }}</p>
            </div>
          </div>

          <div class="timeline-item" data-aos="fade-up" data-aos-delay="400">
            <div class="timeline-dot"></div>
            <div class="timeline-content glass-card">
              <span class="timeline-date">2015 — 2016</span>
              <h3 >{{ __('portfolio.experience.e4.title') }}</h3>
              <h4>StartUp Hub</h4>
              <p >{{ __('portfolio.experience.e4.desc') }}</p>
            </div>
          </div>

          <div class="timeline-item" data-aos="fade-up" data-aos-delay="500">
            <div class="timeline-dot timeline-dot-edu"></div>
            <div class="timeline-content glass-card">
              <span class="timeline-date">2011 — 2015</span>
              <h3 >{{ __('portfolio.experience.edu.title') }}</h3>
              <h4 >{{ __('portfolio.experience.edu.school') }}</h4>
              <p >{{ __('portfolio.experience.edu.desc') }}</p>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Pricing Section -->
    <section id="pricing" class="section-padding" aria-labelledby="pricing-title">
      <div class="container">
        <div class="section-header text-center" data-aos="fade-up">
          <span class="section-badge" >{{ __('portfolio.pricing.badge') }}</span>
          <h2 id="pricing-title" class="section-title" >{{ __('portfolio.pricing.title') }}</h2>
          <p class="section-subtitle" >{{ __('portfolio.pricing.subtitle') }}</p>
        </div>

        <div class="row g-4 mt-4 justify-content-center">
          <!-- Starter Plan -->
          <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="100">
            <article class="pricing-card glass-card h-100">
              <div class="pricing-header">
                <h3 >{{ __('portfolio.pricing.starter.title') }}</h3>
                <p class="pricing-desc" >{{ __('portfolio.pricing.starter.desc') }}</p>
              </div>
              <div class="pricing-price">
                <span class="currency">$</span>
                <span class="amount">999</span>
                <span class="period" >{{ __('portfolio.pricing.perProject') }}</span>
              </div>
              <ul class="pricing-features">
                <li><i class="fas fa-check" aria-hidden="true"></i><span >{{ __('portfolio.pricing.starter.f1') }}</span></li>
                <li><i class="fas fa-check" aria-hidden="true"></i><span >{{ __('portfolio.pricing.starter.f2') }}</span></li>
                <li><i class="fas fa-check" aria-hidden="true"></i><span >{{ __('portfolio.pricing.starter.f3') }}</span></li>
                <li><i class="fas fa-check" aria-hidden="true"></i><span >{{ __('portfolio.pricing.starter.f4') }}</span></li>
                <li><i class="fas fa-check" aria-hidden="true"></i><span >{{ __('portfolio.pricing.starter.f5') }}</span></li>
                <li class="disabled"><i class="fas fa-times" aria-hidden="true"></i><span >{{ __('portfolio.pricing.starter.f6') }}</span></li>
              </ul>
              <a href="#contact" class="btn btn-outline-light w-100" >{{ __('portfolio.pricing.getStarted') }}</a>
            </article>
          </div>

          <!-- Professional Plan (Popular) -->
          <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="200">
            <article class="pricing-card glass-card h-100 popular">
              <div class="popular-badge" >{{ __('portfolio.pricing.popular') }}</div>
              <div class="pricing-header">
                <h3 >{{ __('portfolio.pricing.pro.title') }}</h3>
                <p class="pricing-desc" >{{ __('portfolio.pricing.pro.desc') }}</p>
              </div>
              <div class="pricing-price">
                <span class="currency">$</span>
                <span class="amount">2,499</span>
                <span class="period" >{{ __('portfolio.pricing.perProject') }}</span>
              </div>
              <ul class="pricing-features">
                <li><i class="fas fa-check" aria-hidden="true"></i><span >{{ __('portfolio.pricing.pro.f1') }}</span></li>
                <li><i class="fas fa-check" aria-hidden="true"></i><span >{{ __('portfolio.pricing.pro.f2') }}</span></li>
                <li><i class="fas fa-check" aria-hidden="true"></i><span >{{ __('portfolio.pricing.pro.f3') }}</span></li>
                <li><i class="fas fa-check" aria-hidden="true"></i><span >{{ __('portfolio.pricing.pro.f4') }}</span></li>
                <li><i class="fas fa-check" aria-hidden="true"></i><span >{{ __('portfolio.pricing.pro.f5') }}</span></li>
                <li><i class="fas fa-check" aria-hidden="true"></i><span >{{ __('portfolio.pricing.pro.f6') }}</span></li>
              </ul>
              <a href="#contact" class="btn btn-primary w-100 btn-glow" >{{ __('portfolio.pricing.getStarted') }}</a>
            </article>
          </div>

          <!-- Enterprise Plan -->
          <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="300">
            <article class="pricing-card glass-card h-100">
              <div class="pricing-header">
                <h3 >{{ __('portfolio.pricing.enterprise.title') }}</h3>
                <p class="pricing-desc" >{{ __('portfolio.pricing.enterprise.desc') }}</p>
              </div>
              <div class="pricing-price">
                <span class="currency">$</span>
                <span class="amount">4,999</span>
                <span class="period" >{{ __('portfolio.pricing.perProject') }}</span>
              </div>
              <ul class="pricing-features">
                <li><i class="fas fa-check" aria-hidden="true"></i><span >{{ __('portfolio.pricing.enterprise.f1') }}</span></li>
                <li><i class="fas fa-check" aria-hidden="true"></i><span >{{ __('portfolio.pricing.enterprise.f2') }}</span></li>
                <li><i class="fas fa-check" aria-hidden="true"></i><span >{{ __('portfolio.pricing.enterprise.f3') }}</span></li>
                <li><i class="fas fa-check" aria-hidden="true"></i><span >{{ __('portfolio.pricing.enterprise.f4') }}</span></li>
                <li><i class="fas fa-check" aria-hidden="true"></i><span >{{ __('portfolio.pricing.enterprise.f5') }}</span></li>
                <li><i class="fas fa-check" aria-hidden="true"></i><span >{{ __('portfolio.pricing.enterprise.f6') }}</span></li>
              </ul>
              <a href="#contact" class="btn btn-outline-light w-100" >{{ __('portfolio.pricing.getStarted') }}</a>
            </article>
          </div>
        </div>
      </div>
    </section>

    <!-- Blog Preview Section -->
    <section id="blog" class="section-padding bg-section" aria-labelledby="blog-title">
      <div class="container">
        <div class="section-header text-center" data-aos="fade-up">
          <span class="section-badge" >{{ __('portfolio.blog.badge') }}</span>
          <h2 id="blog-title" class="section-title" >{{ __('portfolio.blog.title') }}</h2>
          <p class="section-subtitle" >{{ __('portfolio.blog.subtitle') }}</p>
        </div>

        <div class="row g-4 mt-4">
          <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="100">
            <article class="blog-card glass-card h-100">
              <a href="{{ route('blog.show', 'modern-web-performance') }}" class="blog-image-link">
                <img src="{{ asset('assets/images/blog/blog-1.jpg') }}" alt="Modern web performance optimization techniques illustration" width="600" height="350" loading="lazy">
                <span class="blog-category" >{{ __('portfolio.blog.cat.dev') }}</span>
              </a>
              <div class="blog-content">
                <time datetime="2026-05-15" class="blog-date">May 15, 2026</time>
                <h3><a href="{{ route('blog.show', 'modern-web-performance') }}" >{{ __('portfolio.blog.a1.title') }}</a></h3>
                <p >{{ __('portfolio.blog.a1.desc') }}</p>
                <a href="{{ route('blog.show', 'modern-web-performance') }}" class="blog-read-more" >{{ __('portfolio.blog.readMore') }}<i class="fas fa-arrow-right" aria-hidden="true"></i></a>
              </div>
            </article>
          </div>

          <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="200">
            <article class="blog-card glass-card h-100">
              <a href="{{ route('blog.show', 'ui-design-trends') }}" class="blog-image-link">
                <img src="{{ asset('assets/images/blog/blog-2.jpg') }}" alt="UI design trends for modern SaaS applications" width="600" height="350" loading="lazy">
                <span class="blog-category" >{{ __('portfolio.blog.cat.design') }}</span>
              </a>
              <div class="blog-content">
                <time datetime="2026-04-28" class="blog-date">April 28, 2026</time>
                <h3><a href="{{ route('blog.show', 'ui-design-trends') }}" >{{ __('portfolio.blog.a2.title') }}</a></h3>
                <p >{{ __('portfolio.blog.a2.desc') }}</p>
                <a href="{{ route('blog.show', 'ui-design-trends') }}" class="blog-read-more" >{{ __('portfolio.blog.readMore') }}<i class="fas fa-arrow-right" aria-hidden="true"></i></a>
              </div>
            </article>
          </div>

          <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="300">
            <article class="blog-card glass-card h-100">
              <a href="{{ route('blog.show', 'seo-strategies-freelancers') }}" class="blog-image-link">
                <img src="{{ asset('assets/images/blog/blog-3.jpg') }}" alt="SEO strategies for freelance developers and consultants" width="600" height="350" loading="lazy">
                <span class="blog-category" >{{ __('portfolio.blog.cat.seo') }}</span>
              </a>
              <div class="blog-content">
                <time datetime="2026-04-10" class="blog-date">April 10, 2026</time>
                <h3><a href="{{ route('blog.show', 'seo-strategies-freelancers') }}" >{{ __('portfolio.blog.a3.title') }}</a></h3>
                <p >{{ __('portfolio.blog.a3.desc') }}</p>
                <a href="{{ route('blog.show', 'seo-strategies-freelancers') }}" class="blog-read-more" >{{ __('portfolio.blog.readMore') }}<i class="fas fa-arrow-right" aria-hidden="true"></i></a>
              </div>
            </article>
          </div>
        </div>
      </div>
    </section>

    <!-- Contact Section -->
    <section id="contact" class="section-padding" aria-labelledby="contact-title">
      <div class="container">
        <div class="section-header text-center" data-aos="fade-up">
          <span class="section-badge" >{{ __('portfolio.contact.badge') }}</span>
          <h2 id="contact-title" class="section-title" >{{ __('portfolio.contact.title') }}</h2>
          <p class="section-subtitle" >{{ __('portfolio.contact.subtitle') }}</p>
        </div>

        <div class="row g-5 mt-4">
          <div class="col-lg-5" data-aos="fade-right">
            <div class="contact-info">
              <div class="contact-item glass-card">
                <div class="contact-icon"><i class="fas fa-envelope" aria-hidden="true"></i></div>
                <div>
                  <h3 >{{ __('portfolio.contact.email') }}</h3>
                  <a href="mailto:hello@alexmorgan.dev">hello@alexmorgan.dev</a>
                </div>
              </div>
              <div class="contact-item glass-card">
                <div class="contact-icon"><i class="fas fa-phone" aria-hidden="true"></i></div>
                <div>
                  <h3 >{{ __('portfolio.contact.phone') }}</h3>
                  <a href="tel:+155501234567">+1 (555) 012-3456</a>
                </div>
              </div>
              <div class="contact-item glass-card">
                <div class="contact-icon"><i class="fas fa-map-marker-alt" aria-hidden="true"></i></div>
                <div>
                  <h3 >{{ __('portfolio.contact.location') }}</h3>
                  <p>San Francisco, CA — Remote Worldwide</p>
                </div>
              </div>

              <div class="contact-social">
                <h3 >{{ __('portfolio.contact.follow') }}</h3>
                <div class="social-links">
                  <a href="https://github.com/alexmorgan" target="_blank" rel="noopener noreferrer" aria-label="GitHub"><i class="fab fa-github"></i></a>
                  <a href="https://linkedin.com/in/alexmorgan" target="_blank" rel="noopener noreferrer" aria-label="LinkedIn"><i class="fab fa-linkedin-in"></i></a>
                  <a href="https://twitter.com/alexmorgan_dev" target="_blank" rel="noopener noreferrer" aria-label="Twitter"><i class="fab fa-x-twitter"></i></a>
                  <a href="https://dribbble.com/alexmorgan" target="_blank" rel="noopener noreferrer" aria-label="Dribbble"><i class="fab fa-dribbble"></i></a>
                  <a href="https://behance.net/alexmorgan" target="_blank" rel="noopener noreferrer" aria-label="Behance"><i class="fab fa-behance"></i></a>
                </div>
              </div>
            </div>
          </div>

          <div class="col-lg-7" data-aos="fade-left">
            <form id="contactForm" class="contact-form glass-card" novalidate aria-label="Contact form">
              <div class="row g-3">
                <div class="col-md-6">
                  <label for="contactName" class="form-label" >{{ __('portfolio.contact.form.name') }}</label>
                  <input type="text" class="form-control" id="contactName" name="name" required autocomplete="name" data-i18n-placeholder="contact.form.namePlaceholder" placeholder="John Doe">
                </div>
                <div class="col-md-6">
                  <label for="contactEmail" class="form-label" >{{ __('portfolio.contact.form.email') }}</label>
                  <input type="email" class="form-control" id="contactEmail" name="email" required autocomplete="email" data-i18n-placeholder="contact.form.emailPlaceholder" placeholder="john@example.com">
                </div>
                <div class="col-md-6">
                  <label for="contactPhone" class="form-label" >{{ __('portfolio.contact.form.phone') }}</label>
                  <input type="tel" class="form-control" id="contactPhone" name="phone" autocomplete="tel" data-i18n-placeholder="contact.form.phonePlaceholder" placeholder="+1 (555) 000-0000">
                </div>
                <div class="col-md-6">
                  <label for="contactSubject" class="form-label" >{{ __('portfolio.contact.form.subject') }}</label>
                  <select class="form-select" id="contactSubject" name="subject" required>
                    <option value="" >{{ __('portfolio.contact.form.subjectDefault') }}</option>
                    <option value="web" >{{ __('portfolio.contact.form.subjectWeb') }}</option>
                    <option value="design" >{{ __('portfolio.contact.form.subjectDesign') }}</option>
                    <option value="seo" >{{ __('portfolio.contact.form.subjectSeo') }}</option>
                    <option value="consulting" >{{ __('portfolio.contact.form.subjectConsulting') }}</option>
                    <option value="other" >{{ __('portfolio.contact.form.subjectOther') }}</option>
                  </select>
                </div>
                <div class="col-12">
                  <label for="contactMessage" class="form-label" >{{ __('portfolio.contact.form.message') }}</label>
                  <textarea class="form-control" id="contactMessage" name="message" rows="5" required data-i18n-placeholder="contact.form.messagePlaceholder" placeholder="Tell me about your project..."></textarea>
                </div>
                <div class="col-12">
                  <button type="submit" class="btn btn-primary btn-lg btn-glow w-100" >{{ __('portfolio.contact.form.submit') }}<i class="fas fa-paper-plane me-2" aria-hidden="true"></i>Send Message
                  </button>
                </div>
              </div>
              <div id="formFeedback" class="form-feedback" role="alert" aria-live="polite"></div>
            </form>
          </div>
        </div>

        <!-- Google Maps Embed -->
        <div class="map-wrapper mt-5" data-aos="zoom-in">
          <iframe
            src="https://maps.google.com/maps?q=San+Francisco,+CA&output=embed"
            width="100%"
            height="100%"
            style="border:0;"
            allowfullscreen=""
            loading="lazy"
            referrerpolicy="no-referrer-when-downgrade"
            title="Office location map - San Francisco, California"
            aria-label="Google Maps showing San Francisco, California location">
          </iframe>
        </div>
      </div>
    </section>

  </main>

  <!-- Footer -->
  <footer class="site-footer" aria-label="Site footer">
    <div class="container">
      <div class="row g-5">
        <!-- Brand & Newsletter -->
        <div class="col-lg-4">
          <a class="footer-brand" href="#hero" aria-label="Alex Morgan Home">
            <span class="brand-icon">AM</span>
            <span>Alex<span class="gradient-text">Morgan</span></span>
          </a>
          <p class="footer-desc" >{{ __('portfolio.footer.desc') }}</p>

          <form id="newsletterForm" class="newsletter-form" aria-label="Newsletter subscription">
            <label for="newsletterEmail" class="visually-hidden" >{{ __('portfolio.footer.newsletter.label') }}</label>
            <div class="input-group">
              <input type="email" class="form-control" id="newsletterEmail" name="email" required placeholder="your@email.com" data-i18n-placeholder="footer.newsletter.placeholder">
              <button class="btn btn-primary" type="submit" aria-label="Subscribe to newsletter"><i class="fas fa-paper-plane"></i></button>
            </div>
            <div id="newsletterFeedback" class="form-feedback" role="alert" aria-live="polite"></div>
          </form>
        </div>

        <!-- Quick Links -->
        <div class="col-6 col-lg-2">
          <h3 class="footer-heading" >{{ __('portfolio.footer.quickLinks') }}</h3>
          <ul class="footer-links">
            <li><a href="#about" >{{ __('portfolio.nav.about') }}</a></li>
            <li><a href="#services" >{{ __('portfolio.nav.services') }}</a></li>
            <li><a href="#portfolio" >{{ __('portfolio.nav.portfolio') }}</a></li>
            <li><a href="#pricing" >{{ __('portfolio.nav.pricing') }}</a></li>
            <li><a href="#blog" >{{ __('portfolio.nav.blog') }}</a></li>
            <li><a href="#contact" >{{ __('portfolio.nav.contact') }}</a></li>
          </ul>
        </div>

        <!-- Services Links -->
        <div class="col-6 col-lg-2">
          <h3 class="footer-heading" >{{ __('portfolio.footer.services') }}</h3>
          <ul class="footer-links">
            <li><a href="#services" >{{ __('portfolio.services.web.title') }}</a></li>
            <li><a href="#services" >{{ __('portfolio.services.design.title') }}</a></li>
            <li><a href="#services" >{{ __('portfolio.services.seo.title') }}</a></li>
            <li><a href="#services" >{{ __('portfolio.services.mobile.title') }}</a></li>
            <li><a href="#services" >{{ __('portfolio.services.cloud.title') }}</a></li>
          </ul>
        </div>

        <!-- Contact Info -->
        <div class="col-lg-4">
          <h3 class="footer-heading" >{{ __('portfolio.footer.contactInfo') }}</h3>
          <ul class="footer-contact">
            <li><i class="fas fa-envelope" aria-hidden="true"></i><a href="mailto:hello@alexmorgan.dev">hello@alexmorgan.dev</a></li>
            <li><i class="fas fa-phone" aria-hidden="true"></i><a href="tel:+155501234567">+1 (555) 012-3456</a></li>
            <li><i class="fas fa-map-marker-alt" aria-hidden="true"></i><span>San Francisco, CA</span></li>
          </ul>
          <div class="footer-social">
            <a href="https://github.com/alexmorgan" target="_blank" rel="noopener noreferrer" aria-label="GitHub"><i class="fab fa-github"></i></a>
            <a href="https://linkedin.com/in/alexmorgan" target="_blank" rel="noopener noreferrer" aria-label="LinkedIn"><i class="fab fa-linkedin-in"></i></a>
            <a href="https://twitter.com/alexmorgan_dev" target="_blank" rel="noopener noreferrer" aria-label="Twitter"><i class="fab fa-x-twitter"></i></a>
            <a href="https://dribbble.com/alexmorgan" target="_blank" rel="noopener noreferrer" aria-label="Dribbble"><i class="fab fa-dribbble"></i></a>
          </div>
        </div>
      </div>

      <hr class="footer-divider">

      <div class="footer-bottom">
        <p>&copy; 2026 Alex Morgan. <span >{{ __('portfolio.footer.rights') }}</span></p>
        <div class="footer-legal">
          <a href="#" >{{ __('portfolio.footer.privacy') }}</a>
          <a href="#" >{{ __('portfolio.footer.terms') }}</a>
        </div>
      </div>
    </div>
  </footer>

  <!-- Back to Top Button -->
  <button id="backToTop" class="back-to-top" aria-label="Back to top" title="Back to top">
    <i class="fas fa-arrow-up" aria-hidden="true"></i>
  </button>

  <!-- Mobile Bottom Navigation -->
  <nav class="mobile-bottom-nav" id="mobileBottomNav" aria-label="Mobile app navigation">
    <div class="mobile-bottom-nav-inner">
      <a href="#hero" class="mobile-nav-item active" data-section="hero" data-i18n-aria="nav.home" aria-label="Home">
        <i class="fas fa-home" aria-hidden="true"></i>
        <span >{{ __('portfolio.nav.home') }}</span>
      </a>
      <a href="#portfolio" class="mobile-nav-item" data-section="portfolio" aria-label="Portfolio">
        <i class="fas fa-briefcase" aria-hidden="true"></i>
        <span >{{ __('portfolio.nav.portfolio') }}</span>
      </a>
      <a href="#blog" class="mobile-nav-item" data-section="blog" aria-label="Blog">
        <i class="fas fa-newspaper" aria-hidden="true"></i>
        <span >{{ __('portfolio.nav.blog') }}</span>
      </a>
      <a href="#contact" class="mobile-nav-item" data-section="contact" aria-label="Contact">
        <i class="fas fa-envelope" aria-hidden="true"></i>
        <span >{{ __('portfolio.nav.contact') }}</span>
      </a>
      <button type="button" class="mobile-nav-item" id="mobileMenuBtn" aria-label="Open menu" aria-expanded="false">
        <i class="fas fa-bars" aria-hidden="true"></i>
        <span >{{ __('portfolio.nav.menu') }}</span>
      </button>
    </div>
  </nav>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>

  <!-- AOS Animations -->
  <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>

  <!-- Custom Scripts -->
  <script src="{{ asset('js/script.js"></script>
