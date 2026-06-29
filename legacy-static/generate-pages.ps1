# Generates project and blog detail pages
$root = Split-Path -Parent $MyInvocation.MyCommand.Path

function Get-DetailHead {
  param($title, $desc, $canonical, $image, $type)
  $schema = if ($type -eq 'blog') { 'BlogPosting' } else { 'CreativeWork' }
  @"
<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>$title | Alex Morgan</title>
  <meta name="description" content="$desc">
  <meta name="robots" content="index, follow">
  <link rel="canonical" href="https://alexmorgan.dev/$canonical">
  <meta property="og:type" content="article">
  <meta property="og:title" content="$title">
  <meta property="og:description" content="$desc">
  <meta property="og:image" content="https://alexmorgan.dev/$image">
  <link rel="icon" type="image/svg+xml" href="../assets/images/favicon.svg">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Cairo:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" id="bootstrap-css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" crossorigin="anonymous">
  <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
  <link rel="stylesheet" href="../css/style.css">
  <link rel="stylesheet" href="../css/detail.css">
</head>
"@
}

function Get-DetailNav {
  param($active)
  @"
<body class="detail-page no-loader">
  <div id="scroll-progress" class="scroll-progress"></div>
  <header>
    <nav id="navbar" class="navbar navbar-expand-lg fixed-top glass-nav scrolled" aria-label="Main navigation">
      <div class="container">
        <a class="navbar-brand brand-logo" href="../index.html" aria-label="Alex Morgan Home">
          <span class="brand-icon">AM</span>
          <span class="brand-text">Alex<span class="gradient-text">Morgan</span></span>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-label="Toggle navigation">
          <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
          <ul class="navbar-nav mx-auto">
            <li class="nav-item"><a class="nav-link" href="../index.html#hero" data-i18n="nav.home">Home</a></li>
            <li class="nav-item"><a class="nav-link" href="../index.html#about" data-i18n="nav.about">About</a></li>
            <li class="nav-item"><a class="nav-link" href="../index.html#services" data-i18n="nav.services">Services</a></li>
            <li class="nav-item"><a class="nav-link$(if($active -eq 'portfolio'){' active'})" href="../index.html#portfolio" data-i18n="nav.portfolio">Portfolio</a></li>
            <li class="nav-item"><a class="nav-link$(if($active -eq 'blog'){' active'})" href="../index.html#blog" data-i18n="nav.blog">Blog</a></li>
            <li class="nav-item"><a class="nav-link" href="../index.html#contact" data-i18n="nav.contact">Contact</a></li>
          </ul>
          <div class="nav-actions d-flex align-items-center gap-3">
            <div class="lang-switcher" role="group" aria-label="Language selector">
              <button class="lang-btn active" data-lang="en">EN</button>
              <button class="lang-btn" data-lang="ar">AR</button>
            </div>
            <a href="../index.html#contact" class="btn btn-primary btn-sm nav-cta" data-i18n="nav.hire">Hire Me</a>
          </div>
        </div>
      </div>
    </nav>
  </header>
  <main>
"@
}

function Get-DetailFooter {
@"
  </main>
  <footer class="site-footer" aria-label="Site footer">
    <div class="container">
      <div class="footer-bottom justify-content-center">
        <p>&copy; 2026 Alex Morgan. <span data-i18n="footer.rights">All rights reserved.</span></p>
      </div>
    </div>
  </footer>
  <button id="backToTop" class="back-to-top visible" aria-label="Back to top"><i class="fas fa-arrow-up"></i></button>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
  <script src="../js/script.js"></script>
</body>
</html>
"@
}

# Project pages data
$projects = @(
  @{
    file='fintrack-pro'; slug='projects/fintrack-pro.html'; name='FinTrack Pro'; category='web'; catLabel='detail.cat.web'
    image='../assets/images/portfolio/project-1.jpg'; demo='https://demo.example.com/fintrack'; github='https://github.com/alexmorgan/fintrack'
    prefix='fintrack'; tags=@('React','Node.js','MongoDB','D3.js','AWS')
    related=@(@{link='cloudsync.html';img='../assets/images/portfolio/project-4.jpg';title='CloudSync';desc='portfolio.p4.desc'},@{link='luxebrand.html';img='../assets/images/portfolio/project-2.jpg';title='LuxeBrand';desc='portfolio.p2.desc'})
  },
  @{
    file='luxebrand'; slug='projects/luxebrand.html'; name='LuxeBrand'; category='design'; catLabel='detail.cat.design'
    image='../assets/images/portfolio/project-2.jpg'; demo='https://demo.example.com/luxebrand'; github='https://github.com/alexmorgan/luxebrand'
    prefix='luxebrand'; tags=@('Next.js','Three.js','Stripe','Tailwind')
    related=@(@{link='artistry-hub.html';img='../assets/images/portfolio/project-5.jpg';title='Artistry Hub';desc='portfolio.p5.desc'},@{link='fintrack-pro.html';img='../assets/images/portfolio/project-1.jpg';title='FinTrack Pro';desc='portfolio.p1.desc'})
  },
  @{
    file='healthpulse'; slug='projects/healthpulse.html'; name='HealthPulse'; category='mobile'; catLabel='detail.cat.mobile'
    image='../assets/images/portfolio/project-3.jpg'; demo='https://demo.example.com/healthpulse'; github='https://github.com/alexmorgan/healthpulse'
    prefix='healthpulse'; tags=@('React Native','Firebase','HealthKit','Redux')
    related=@(@{link='foodiego.html';img='../assets/images/portfolio/project-6.jpg';title='FoodieGo';desc='portfolio.p6.desc'},@{link='cloudsync.html';img='../assets/images/portfolio/project-4.jpg';title='CloudSync';desc='portfolio.p4.desc'})
  },
  @{
    file='cloudsync'; slug='projects/cloudsync.html'; name='CloudSync'; category='web'; catLabel='detail.cat.web'
    image='../assets/images/portfolio/project-4.jpg'; demo='https://demo.example.com/cloudsync'; github='https://github.com/alexmorgan/cloudsync'
    prefix='cloudsync'; tags=@('Vue.js','GraphQL','AWS','WebSocket')
    related=@(@{link='fintrack-pro.html';img='../assets/images/portfolio/project-1.jpg';title='FinTrack Pro';desc='portfolio.p1.desc'},@{link='healthpulse.html';img='../assets/images/portfolio/project-3.jpg';title='HealthPulse';desc='portfolio.p3.desc'})
  },
  @{
    file='artistry-hub'; slug='projects/artistry-hub.html'; name='Artistry Hub'; category='design'; catLabel='detail.cat.design'
    image='../assets/images/portfolio/project-5.jpg'; demo='https://demo.example.com/artistry'; github='https://github.com/alexmorgan/artistry'
    prefix='artistry'; tags=@('Figma','WordPress','PHP','GSAP')
    related=@(@{link='luxebrand.html';img='../assets/images/portfolio/project-2.jpg';title='LuxeBrand';desc='portfolio.p2.desc'},@{link='foodiego.html';img='../assets/images/portfolio/project-6.jpg';title='FoodieGo';desc='portfolio.p6.desc'})
  },
  @{
    file='foodiego'; slug='projects/foodiego.html'; name='FoodieGo'; category='mobile'; catLabel='detail.cat.mobile'
    image='../assets/images/portfolio/project-6.jpg'; demo='https://demo.example.com/foodiego'; github='https://github.com/alexmorgan/foodiego'
    prefix='foodiego'; tags=@('Flutter','Node.js','Redis','Google Maps')
    related=@(@{link='healthpulse.html';img='../assets/images/portfolio/project-3.jpg';title='HealthPulse';desc='portfolio.p3.desc'},@{link='cloudsync.html';img='../assets/images/portfolio/project-4.jpg';title='CloudSync';desc='portfolio.p4.desc'})
  }
)

New-Item -ItemType Directory -Force -Path "$root\projects" | Out-Null
New-Item -ItemType Directory -Force -Path "$root\blog" | Out-Null

foreach ($p in $projects) {
  $tagHtml = ($p.tags | ForEach-Object { "<span>$_</span>" }) -join ''
  $relatedHtml = ($p.related | ForEach-Object {
    @"
          <div class="col-md-6" data-aos="fade-up">
            <a href="$($_.link)" class="related-card glass-card">
              <img src="$($_.img)" alt="$($_.title)" loading="lazy">
              <div class="related-card-body">
                <h3>$($_.title)</h3>
                <p data-i18n="$($_.desc)">Project description</p>
              </div>
            </a>
          </div>
"@
  }) -join ''

  $html = @"
$(Get-DetailHead -title $p.name -desc "Case study: $($p.name) project by Alex Morgan" -canonical $p.slug -image ($p.image -replace '\.\./','') -type 'project')
$(Get-DetailNav -active 'portfolio')

    <div class="container detail-breadcrumb" data-aos="fade-up">
      <nav aria-label="Breadcrumb">
        <ol>
          <li><a href="../index.html" data-i18n="nav.home">Home</a></li>
          <li><a href="../index.html#portfolio" data-i18n="nav.portfolio">Portfolio</a></li>
          <li aria-current="page">$($p.name)</li>
        </ol>
      </nav>
    </div>

    <section class="detail-hero">
      <div class="container">
        <div class="detail-hero-image" data-aos="zoom-in">
          <img src="$($p.image)" alt="$($p.name) project showcase" width="1200" height="675">
        </div>
        <div class="detail-meta-row" data-aos="fade-up">
          <span class="detail-meta-badge"><i class="fas fa-folder"></i> <span data-i18n="$($p.catLabel)">Category</span></span>
          <span class="detail-meta-badge"><i class="fas fa-calendar"></i> <span data-i18n="project.$($p.prefix).year">2025</span></span>
          <span class="detail-meta-badge"><i class="fas fa-user"></i> <span data-i18n="detail.role">Lead Developer</span></span>
        </div>
        <h1 class="detail-title" data-aos="fade-up">$($p.name)</h1>
        <p class="detail-lead" data-aos="fade-up" data-i18n="portfolio.p$([array]::IndexOf(@('fintrack','luxebrand','healthpulse','cloudsync','artistry','foodiego'), $p.prefix)+1).desc">Project description</p>
        <div class="detail-actions" data-aos="fade-up">
          <a href="$($p.demo)" class="btn btn-primary btn-glow" target="_blank" rel="noopener"><i class="fas fa-external-link-alt me-2"></i><span data-i18n="detail.liveDemo">Live Demo</span></a>
          <a href="$($p.github)" class="btn btn-outline-light" target="_blank" rel="noopener"><i class="fab fa-github me-2"></i><span data-i18n="detail.viewGithub">View on GitHub</span></a>
        </div>
      </div>
    </section>

    <section class="detail-content-section">
      <div class="container">
        <div class="row g-5">
          <div class="col-lg-8">
            <div class="detail-block" data-aos="fade-up">
              <h2><i class="fas fa-info-circle"></i> <span data-i18n="detail.overview">Project Overview</span></h2>
              <p data-i18n="project.$($p.prefix).overview">Overview text</p>
            </div>
            <div class="detail-block" data-aos="fade-up">
              <h2><i class="fas fa-exclamation-triangle"></i> <span data-i18n="detail.challenge">The Challenge</span></h2>
              <p data-i18n="project.$($p.prefix).challenge">Challenge text</p>
            </div>
            <div class="detail-block" data-aos="fade-up">
              <h2><i class="fas fa-lightbulb"></i> <span data-i18n="detail.solution">The Solution</span></h2>
              <p data-i18n="project.$($p.prefix).solution">Solution text</p>
            </div>
            <div class="detail-block" data-aos="fade-up">
              <h2><i class="fas fa-star"></i> <span data-i18n="detail.features">Key Features</span></h2>
              <ul class="detail-list">
                <li><i class="fas fa-check"></i><span data-i18n="project.$($p.prefix).f1">Feature 1</span></li>
                <li><i class="fas fa-check"></i><span data-i18n="project.$($p.prefix).f2">Feature 2</span></li>
                <li><i class="fas fa-check"></i><span data-i18n="project.$($p.prefix).f3">Feature 3</span></li>
                <li><i class="fas fa-check"></i><span data-i18n="project.$($p.prefix).f4">Feature 4</span></li>
              </ul>
            </div>
            <div class="detail-block" data-aos="fade-up">
              <h2><i class="fas fa-chart-line"></i> <span data-i18n="detail.results">Results & Impact</span></h2>
              <p data-i18n="project.$($p.prefix).results">Results text</p>
              <div class="detail-results">
                <div class="detail-result-item glass-card"><span class="result-value" data-i18n="project.$($p.prefix).r1v">40%</span><span class="result-label" data-i18n="project.$($p.prefix).r1l">Metric</span></div>
                <div class="detail-result-item glass-card"><span class="result-value" data-i18n="project.$($p.prefix).r2v">2x</span><span class="result-label" data-i18n="project.$($p.prefix).r2l">Metric</span></div>
                <div class="detail-result-item glass-card"><span class="result-value" data-i18n="project.$($p.prefix).r3v">99%</span><span class="result-label" data-i18n="project.$($p.prefix).r3l">Metric</span></div>
              </div>
            </div>
          </div>
          <div class="col-lg-4">
            <div class="detail-sidebar">
              <div class="detail-info-card glass-card" data-aos="fade-left">
                <h3 data-i18n="detail.projectInfo">Project Info</h3>
                <div class="detail-info-item"><span data-i18n="detail.client">Client</span><span data-i18n="project.$($p.prefix).client">Client Name</span></div>
                <div class="detail-info-item"><span data-i18n="detail.duration">Duration</span><span data-i18n="project.$($p.prefix).duration">3 months</span></div>
                <div class="detail-info-item"><span data-i18n="detail.role">Role</span><span data-i18n="project.$($p.prefix).role">Lead Developer</span></div>
                <div class="detail-info-item"><span data-i18n="detail.industry">Industry</span><span data-i18n="project.$($p.prefix).industry">Industry</span></div>
              </div>
              <div class="detail-info-card glass-card" data-aos="fade-left" data-aos-delay="100">
                <h3 data-i18n="detail.techStack">Tech Stack</h3>
                <div class="detail-tech-tags">$tagHtml</div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <section class="detail-related bg-section">
      <div class="container">
        <div class="detail-related-header" data-aos="fade-up">
          <h2 data-i18n="detail.relatedProjects">Related Projects</h2>
        </div>
        <div class="row g-4">$relatedHtml</div>
      </div>
    </section>

    <section class="detail-cta">
      <div class="container">
        <div class="detail-cta-box glass-card" data-aos="zoom-in">
          <h2 data-i18n="detail.ctaTitle">Have a Similar Project?</h2>
          <p data-i18n="detail.ctaDesc">Let's discuss how I can help bring your vision to life with the same level of quality and attention to detail.</p>
          <a href="../index.html#contact" class="btn btn-primary btn-lg btn-glow" data-i18n="detail.ctaBtn">Start Your Project</a>
        </div>
      </div>
    </section>

$(Get-DetailFooter)
"@

  # Fix portfolio desc keys - the index mapping was wrong. Use explicit desc keys per project
  $descKeys = @{
    'fintrack'='portfolio.p1.desc'; 'luxebrand'='portfolio.p2.desc'; 'healthpulse'='portfolio.p3.desc'
    'cloudsync'='portfolio.p4.desc'; 'artistry'='portfolio.p5.desc'; 'foodiego'='portfolio.p6.desc'
  }
  $html = $html -replace 'data-i18n="portfolio\.p\d+\.desc"', "data-i18n=`"$($descKeys[$p.prefix])`""

  $outPath = Join-Path $root "projects\$($p.file).html"
  $html | Out-File -FilePath $outPath -Encoding utf8
  Write-Host "Created $outPath"
}

# Blog pages
$blogs = @(
  @{
    file='modern-web-performance'; title='10 Web Performance Tips for 2026'; cat='blog.cat.dev'; date='2026-05-15'; dateDisplay='May 15, 2026'
    image='../assets/images/blog/blog-1.jpg'; prefix='blog1'
    related=@(@{link='ui-design-trends.html';img='../assets/images/blog/blog-2.jpg';titleKey='blog.a2.title';descKey='blog.a2.desc'},@{link='seo-strategies-freelancers.html';img='../assets/images/blog/blog-3.jpg';titleKey='blog.a3.title';descKey='blog.a3.desc'})
  },
  @{
    file='ui-design-trends'; title='UI Design Trends Shaping SaaS in 2026'; cat='blog.cat.design'; date='2026-04-28'; dateDisplay='April 28, 2026'
    image='../assets/images/blog/blog-2.jpg'; prefix='blog2'
    related=@(@{link='modern-web-performance.html';img='../assets/images/blog/blog-1.jpg';titleKey='blog.a1.title';descKey='blog.a1.desc'},@{link='seo-strategies-freelancers.html';img='../assets/images/blog/blog-3.jpg';titleKey='blog.a3.title';descKey='blog.a3.desc'})
  },
  @{
    file='seo-strategies-freelancers'; title='SEO Strategies Every Freelancer Needs'; cat='blog.cat.seo'; date='2026-04-10'; dateDisplay='April 10, 2026'
    image='../assets/images/blog/blog-3.jpg'; prefix='blog3'
    related=@(@{link='modern-web-performance.html';img='../assets/images/blog/blog-1.jpg';titleKey='blog.a1.title';descKey='blog.a1.desc'},@{link='ui-design-trends.html';img='../assets/images/blog/blog-2.jpg';titleKey='blog.a2.title';descKey='blog.a2.desc'})
  }
)

foreach ($b in $blogs) {
  $relatedHtml = ($b.related | ForEach-Object {
    @"
          <div class="col-md-6" data-aos="fade-up">
            <a href="$($_.link)" class="related-card glass-card">
              <img src="$($_.img)" alt="Related article" loading="lazy">
              <div class="related-card-body">
                <h3 data-i18n="$($_.titleKey)">Title</h3>
                <p data-i18n="$($_.descKey)">Description</p>
              </div>
            </a>
          </div>
"@
  }) -join ''

  $html = @"
$(Get-DetailHead -title $b.title -desc "Read: $b.title" -canonical "blog/$($b.file).html" -image ($b.image -replace '\.\./','') -type 'blog')
$(Get-DetailNav -active 'blog')

    <div class="container detail-breadcrumb" data-aos="fade-up">
      <nav aria-label="Breadcrumb">
        <ol>
          <li><a href="../index.html" data-i-i18n="nav.home" data-i18n="nav.home">Home</a></li>
          <li><a href="../index.html#blog" data-i18n="nav.blog">Blog</a></li>
          <li aria-current="page" data-i18n="blog.$($b.prefix).title">$($b.title)</li>
        </ol>
      </nav>
    </div>

    <section class="blog-detail-hero">
      <div class="container">
        <div class="detail-hero-image" data-aos="zoom-in">
          <img src="$($b.image)" alt="$($b.title)" width="1200" height="675">
        </div>
        <div class="blog-detail-meta" data-aos="fade-up">
          <span class="blog-category-tag" data-i18n="$($b.cat)">Category</span>
          <span><i class="far fa-calendar"></i> <time datetime="$($b.date)">$($b.dateDisplay)</time></span>
          <span><i class="far fa-clock"></i> <span data-i18n="blog.$($b.prefix).readTime">8 min read</span></span>
          <span><i class="far fa-user"></i> Alex Morgan</span>
        </div>
        <h1 class="detail-title" data-aos="fade-up" data-i18n="blog.$($b.prefix).title">$($b.title)</h1>
        <p class="detail-lead" data-aos="fade-up" data-i18n="blog.$($b.prefix).intro">Intro text</p>
      </div>
    </section>

    <section class="blog-article">
      <div class="container">
        <article class="blog-article-content glass-card" style="padding:48px;" data-aos="fade-up">
          <h2 data-i18n="blog.$($b.prefix).h1">Heading 1</h2>
          <p data-i18n="blog.$($b.prefix).p1">Paragraph 1</p>
          <p data-i18n="blog.$($b.prefix).p2">Paragraph 2</p>
          <h2 data-i18n="blog.$($b.prefix).h2">Heading 2</h2>
          <p data-i18n="blog.$($b.prefix).p3">Paragraph 3</p>
          <ul>
            <li data-i18n="blog.$($b.prefix).l1">List item 1</li>
            <li data-i18n="blog.$($b.prefix).l2">List item 2</li>
            <li data-i18n="blog.$($b.prefix).l3">List item 3</li>
          </ul>
          <blockquote data-i18n="blog.$($b.prefix).quote">Quote text</blockquote>
          <p data-i18n="blog.$($b.prefix).p4">Paragraph 4</p>
          <div class="blog-tags">
            <span data-i18n="blog.$($b.prefix).tag1">Tag 1</span>
            <span data-i18n="blog.$($b.prefix).tag2">Tag 2</span>
            <span data-i18n="blog.$($b.prefix).tag3">Tag 3</span>
          </div>
          <div class="blog-author-box glass-card">
            <img src="../assets/images/profile.jpg" alt="Alex Morgan" width="64" height="64">
            <div>
              <cite>Alex Morgan</cite>
              <span data-i18n="blog.authorBio">Full-Stack Developer & Digital Strategist</span>
            </div>
          </div>
        </article>
      </div>
    </section>

    <section class="detail-related bg-section">
      <div class="container">
        <div class="detail-related-header" data-aos="fade-up">
          <h2 data-i18n="detail.relatedArticles">Related Articles</h2>
        </div>
        <div class="row g-4">$relatedHtml</div>
      </div>
    </section>

    <section class="detail-cta">
      <div class="container">
        <div class="detail-cta-box glass-card" data-aos="zoom-in">
          <h2 data-i18n="detail.blogCtaTitle">Need Help With Your Project?</h2>
          <p data-i18n="detail.blogCtaDesc">Let's turn these insights into real results for your business.</p>
          <a href="../index.html#contact" class="btn btn-primary btn-lg btn-glow" data-i18n="detail.ctaBtn">Start Your Project</a>
        </div>
      </div>
    </section>

$(Get-DetailFooter)
"@

  $html = $html -replace 'data-i-i18n="nav.home"', 'data-i18n="nav.home"'
  $outPath = Join-Path $root "blog\$($b.file).html"
  $html | Out-File -FilePath $outPath -Encoding utf8
  Write-Host "Created $outPath"
}

Write-Host "Done generating detail pages."
