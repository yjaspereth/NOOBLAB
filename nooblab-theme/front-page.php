<?php
/**
 * Front Page Template — NOOBLAB Landing Page
 */
get_header();
?>

  <!-- ═══ HERO ═══ -->
  <section class="hero" id="top">
    <div class="hero-visual-wrap" id="heroVisual" aria-hidden="true">
      <svg width="0" height="0" style="position:absolute">
        <defs>
          <clipPath id="heroGlassClip" clipPathUnits="objectBoundingBox">
            <path d="M 0.99 0.01 L 0.27 0.21 C 0.20 0.23, 0.14 0.30, 0.08 0.37 C 0.01 0.47, 0.01 0.56, 0.06 0.65 C 0.12 0.74, 0.22 0.80, 0.38 0.85 L 0.99 0.99 Z"/>
          </clipPath>
        </defs>
      </svg>
      <img src="<?php echo esc_url( nooblab_asset_url( 'hero-visual.png' ) ); ?>" alt="NOOBLAB Creative Technology Lab Workspace"/>
      <div class="hero-glass-fx">
        <div class="hero-glass-sheen"></div>
      </div>
    </div>

    <div class="hero-left">
      <div class="hero-badge">
        <svg width="24" height="10" viewBox="0 0 24 10" fill="none">
          <path d="M2 6C5 2 8 2 11 5.5C14 9 17 9 22 4" stroke="#3da505" stroke-width="2" stroke-linecap="round"/>
        </svg>
        Creative Technology &amp; Digital Growth Agency
      </div>

      <h1 class="hero-h">
        We Build Digital<br/>
        Experiences That
        <span class="grn"><span id="heroTypeText">Grow Businesses.</span><span class="hero-type-cursor" aria-hidden="true"></span></span>
      </h1>

      <p class="hero-p">
        We help businesses grow through technology, creativity
        and intelligent digital solutions — from websites and AI
        automation to digital marketing and creative production.
      </p>

      <div class="hero-btns">
        <a href="#services" class="btn-green">
          Explore Our Services
          <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M7 17 17 7"/><path d="M7 7h10v10"/></svg>
        </a>
        <a href="#pricing" class="btn-outline" data-open-inquiry="General Project">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/><polyline points="3.27 6.96 12 12.01 20.73 6.96"/><line x1="12" y1="22.08" x2="12" y2="12"/></svg>
          Start a Project
        </a>
      </div>

      <div class="hero-stats">
        <div class="h-stat">
          <div class="h-stat-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M9 3h6"/><path d="M10 3v6l-4.5 9A2 2 0 0 0 7.3 21h9.4a2 2 0 0 0 1.8-3L14 9V3"/><path d="M7.5 14h9"/></svg></div>
          <div><div class="h-stat-num">50+</div><div class="h-stat-label">Experiments</div></div>
        </div>
        <div class="h-stat">
          <div class="h-stat-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/><polyline points="3.27 6.96 12 12.01 20.73 6.96"/><line x1="12" y1="22.08" x2="12" y2="12"/></svg></div>
          <div><div class="h-stat-num">20+</div><div class="h-stat-label">Products</div></div>
        </div>
        <div class="h-stat">
          <div class="h-stat-icon"><svg viewBox="0 0 24 24" fill="currentColor"><path d="M13 2 4.5 13.5H11L10 22l8.5-11.5H12L13 2z"/></svg></div>
          <div><div class="h-stat-num">100+</div><div class="h-stat-label">Client Deliveries</div></div>
        </div>
        <div class="h-stat">
          <div class="h-stat-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg></div>
          <div><div class="h-stat-num">25+</div><div class="h-stat-label">Businesses<br/>Empowered</div></div>
        </div>
      </div>
    </div>
  </section>

  <!-- ═══ WHAT WE DO (Services) ═══ -->
  <section class="services rv" id="services">
    <img src="<?php echo esc_url( nooblab_asset_url( 'svc-leaves.png' ) ); ?>" class="svc-leaves" alt="" aria-hidden="true"/>
    <div class="services-layout">
      <div class="svc-intro">
        <div class="svc-intro-badge">
          <svg width="24" height="10" viewBox="0 0 24 10" fill="none"><path d="M2 6C5 2 8 2 11 5.5C14 9 17 9 22 4" stroke="#3da505" stroke-width="2" stroke-linecap="round"/></svg>
          What We Do
        </div>
        <h2>Turning Ideas into Technology, Products and <span class="grn">Real Impact.</span></h2>
        <p>We combine technology, design and creativity to build digital products, automate work and help businesses grow.</p>
        <a href="#pricing" class="svc-intro-btn">
          Explore Our Services
          <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M7 17 17 7"/><path d="M7 7h10v10"/></svg>
        </a>
      </div>

      <div class="svc-grid">
        <article class="svc-card">
          <div>
            <div class="svc-head">
              <div class="svc-icon"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="16 18 22 12 16 6"/><polyline points="8 6 2 12 8 18"/></svg></div>
              <div class="svc-title">Web &amp; App<br/>Development</div>
            </div>
            <p class="svc-desc">Modern, scalable and high-performance web and mobile applications.</p>
          </div>
          <a href="#work" class="svc-arrow" aria-label="Web and App Development"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg></a>
          <img src="<?php echo esc_url( nooblab_asset_url( 'Web & App Development .png' ) ); ?>" class="svc-3d svc-3d--laptop" alt="Web and App Development"/>
        </article>

        <article class="svc-card">
          <div>
            <div class="svc-head">
              <div class="svc-icon"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2v4m0 12v4M4.93 4.93l2.83 2.83m8.48 8.48 2.83 2.83M2 12h4m12 0h4M4.93 19.07l2.83-2.83m8.48-8.48 2.83-2.83"/><circle cx="12" cy="12" r="3"/></svg></div>
              <div class="svc-title">AI &amp; Automation</div>
            </div>
            <p class="svc-desc">Custom AI solutions, workflows and intelligent agents to save time and increase productivity.</p>
          </div>
          <a href="#work" class="svc-arrow" aria-label="AI and Automation"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg></a>
          <img src="<?php echo esc_url( nooblab_asset_url( 'AI & Automation png.png' ) ); ?>" class="svc-3d" alt="AI and Automation"/>
        </article>

        <article class="svc-card">
          <div>
            <div class="svc-head">
              <div class="svc-icon"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polygon points="12 2 2 7 12 12 22 7 12 2"/><polyline points="2 17 12 22 22 17"/><polyline points="2 12 12 17 22 12"/></svg></div>
              <div class="svc-title">Product Design</div>
            </div>
            <p class="svc-desc">UI/UX design, design systems and product strategy for better user experiences.</p>
          </div>
          <a href="#work" class="svc-arrow" aria-label="Product Design"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg></a>
          <img src="<?php echo esc_url( nooblab_asset_url( 'Product Design png.png' ) ); ?>" class="svc-3d" alt="Product Design"/>
        </article>

        <article class="svc-card">
          <div>
            <div class="svc-head">
              <div class="svc-icon"><svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor"><rect x="3" y="13" width="3.5" height="7" rx="1"/><rect x="10" y="9" width="3.5" height="11" rx="1"/><rect x="17" y="4" width="3.5" height="16" rx="1"/></svg></div>
              <div class="svc-title">Growth &amp;<br/>Marketing</div>
            </div>
            <p class="svc-desc">SEO, performance marketing and digital growth systems that drive real results.</p>
          </div>
          <a href="#pricing" class="svc-arrow" aria-label="Growth and Marketing"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg></a>
          <img src="<?php echo esc_url( nooblab_asset_url( 'Growth & Marketing png.png' ) ); ?>" class="svc-3d" alt="Growth and Marketing"/>
        </article>

        <article class="svc-card">
          <div>
            <div class="svc-head">
              <div class="svc-icon"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polygon points="23 7 16 12 23 17 23 7"/><rect x="1" y="5" width="15" height="14" rx="2" ry="2"/></svg></div>
              <div class="svc-title">Creative<br/>Production</div>
            </div>
            <p class="svc-desc">Video, branding and visual storytelling that builds strong brands.</p>
          </div>
          <a href="#work" class="svc-arrow" aria-label="Creative Production"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg></a>
          <img src="<?php echo esc_url( nooblab_asset_url( 'Creative Production.png' ) ); ?>" class="svc-3d" alt="Creative Production"/>
        </article>

        <article class="svc-card">
          <div>
            <div class="svc-head">
              <div class="svc-icon"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/><polyline points="3.27 6.96 12 12.01 20.73 6.96"/><line x1="12" y1="22.08" x2="12" y2="12"/></svg></div>
              <div class="svc-title">Product Delivery</div>
            </div>
            <p class="svc-desc">End-to-end product development from idea, MVP to launch and scale.</p>
          </div>
          <a href="#process" class="svc-arrow" aria-label="Product Delivery"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg></a>
          <img src="<?php echo esc_url( nooblab_asset_url( 'Product Delivery png.png' ) ); ?>" class="svc-3d" alt="Product Delivery"/>
        </article>
      </div>
    </div>
  </section>

  <!-- ═══ OUR EXPERIMENTS ═══ -->
  <section class="experiments rv" id="experiments">
    <img src="<?php echo esc_url( nooblab_asset_url( 'exp-leaves.png' ) ); ?>" class="exp-leaves" alt="" aria-hidden="true"/>
    <div class="experiments-layout">
      <aside class="exp-sidebar">
        <div class="exp-eyebrow">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 3h6"/><path d="M10 3v6l-4.5 9A2 2 0 0 0 7.3 21h9.4a2 2 0 0 0 1.8-3L14 9V3"/><path d="M7.5 14h9"/></svg>
          OUR EXPERIMENTS
        </div>
        <h2 class="exp-title">Where<br/>Curiosity<br/>Becomes <span class="grn">Real<br/>Products.</span></h2>
        <p class="exp-lead">At NOOBLAB, we constantly experiment with ideas, technology and business models — turning promising experiments into real products and client solutions.</p>
        <a href="#work" class="exp-cta">Explore Our Products <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M7 17 17 7"/><path d="M7 7h10v10"/></svg></a>
        <div class="exp-stats">
          <div class="exp-stat">
            <div class="exp-stat-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"><path d="M9 3h6"/><path d="M10 3v6l-4.5 9A2 2 0 0 0 7.3 21h9.4a2 2 0 0 0 1.8-3L14 9V3"/><path d="M7.5 14h9"/></svg></div>
            <div><div class="exp-stat-val">50+</div><div class="exp-stat-lbl">Experiments</div></div>
          </div>
          <div class="exp-stat">
            <div class="exp-stat-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/><polyline points="3.27 6.96 12 12.01 20.73 6.96"/><line x1="12" y1="22.08" x2="12" y2="12"/></svg></div>
            <div><div class="exp-stat-val">5+</div><div class="exp-stat-lbl">Independent Products</div></div>
          </div>
          <div class="exp-stat">
            <div class="exp-stat-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg></div>
            <div><div class="exp-stat-val">3+</div><div class="exp-stat-lbl">Client Solutions</div></div>
          </div>
        </div>
      </aside>

      <div class="exp-main">
        <article class="exp-feat exp-feat--light">
          <div class="exp-feat-content">
            <span class="exp-feat-badge">CLIENT SOLUTION</span>
            <h3 class="exp-feat-title">Bright Petals</h3>
            <p class="exp-feat-desc">Autism therapy &amp; child development centre website built for trust, therapy discovery and appointment booking.</p>
            <div class="exp-feat-pills">
              <span class="exp-pill">Therapy Discovery</span>
              <span class="exp-pill">Booking System</span>
              <span class="exp-pill">Healthcare</span>
            </div>
            <a href="#work" class="exp-feat-btn">View Project <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M7 17 17 7"/><path d="M7 7h10v10"/></svg></a>
          </div>
          <div class="exp-feat-visual">
            <img src="<?php echo esc_url( nooblab_asset_url( 'exp-feat1.png' ) ); ?>" alt="Bright Petals Website"/>
          </div>
        </article>

        <article class="exp-feat exp-feat--dark">
          <div class="exp-feat-content">
            <span class="exp-feat-badge">CLIENT SOLUTION</span>
            <h3 class="exp-feat-title">AVI THE GYM</h3>
            <p class="exp-feat-desc">Gym and fitness management platform with membership tracking, workout insights and community engagement.</p>
            <div class="exp-feat-pills">
              <span class="exp-pill">Membership Management</span>
              <span class="exp-pill">Workout Insights</span>
              <span class="exp-pill">Community Engagement</span>
            </div>
            <a href="#work" class="exp-feat-btn">View Project <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M7 17 17 7"/><path d="M7 7h10v10"/></svg></a>
          </div>
          <div class="exp-feat-visual">
            <img src="<?php echo esc_url( nooblab_asset_url( 'AVI The Gym Fetaure image 1 use.png' ) ); ?>" alt="AVI THE GYM"/>
          </div>
        </article>

        <div class="exp-more-head">
          <h3>More Experiments &amp; Builds</h3>
          <a href="#products" class="exp-more-link">View All Experiments <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M7 17 17 7"/><path d="M7 7h10v10"/></svg></a>
        </div>

        <div class="exp-mini-grid" id="products">
          <article class="exp-mini-card">
            <div class="exp-mini-thumb"><img src="<?php echo esc_url( nooblab_asset_url( 'exp-chaiobar.png' ) ); ?>" alt="Chaiobar"/></div>
            <div class="exp-mini-body"><span class="exp-mini-badge">Product Build</span><h4 class="exp-mini-title">Chaiobar</h4><p class="exp-mini-desc">Food ordering and café management platform.</p></div>
            <a href="#work" class="exp-mini-arrow" aria-label="Chaiobar"><svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg></a>
          </article>
          <article class="exp-mini-card">
            <div class="exp-mini-thumb"><img src="<?php echo esc_url( nooblab_asset_url( 'exp-mithilakart.png' ) ); ?>" alt="MithilaKart"/></div>
            <div class="exp-mini-body"><span class="exp-mini-badge">Product Build</span><h4 class="exp-mini-title">MithilaKart</h4><p class="exp-mini-desc">A hyperlocal grocery and essentials platform.</p></div>
            <a href="#work" class="exp-mini-arrow" aria-label="MithilaKart"><svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg></a>
          </article>
          <article class="exp-mini-card">
            <div class="exp-mini-thumb"><img src="<?php echo esc_url( nooblab_asset_url( 'exp-catprep.png' ) ); ?>" alt="CAT Prep Mock Test"/></div>
            <div class="exp-mini-body"><span class="exp-mini-badge">Platform Build</span><h4 class="exp-mini-title">CAT Prep<br/>Mock Test</h4><p class="exp-mini-desc">Online mock test platform for CAT preparation.</p></div>
            <a href="#work" class="exp-mini-arrow" aria-label="CAT Prep Mock Test"><svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg></a>
          </article>
        </div>
      </div>
    </div>

    <div class="exp-strip">
      <div class="exp-strip-cell"><div class="exp-strip-ico"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="12" cy="12" r="2"/><ellipse cx="12" cy="12" rx="10" ry="4" transform="rotate(30 12 12)"/><ellipse cx="12" cy="12" rx="10" ry="4" transform="rotate(-30 12 12)"/></svg></div><div class="exp-strip-lead">From Experiment<br/>to <span class="grn">Real Impact.</span></div></div>
      <div class="exp-strip-cell"><div class="exp-strip-ico"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="16 18 22 12 16 6"/><polyline points="8 6 2 12 8 18"/></svg></div><div><div class="exp-strip-title">Build Quickly</div><div class="exp-strip-sub">From idea to prototype.</div></div></div>
      <div class="exp-strip-cell"><div class="exp-strip-ico"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 3h6"/><path d="M10 3v6l-4.5 9A2 2 0 0 0 7.3 21h9.4a2 2 0 0 0 1.8-3L14 9V3"/><path d="M7.5 14h9"/></svg></div><div><div class="exp-strip-title">Test &amp; Learn</div><div class="exp-strip-sub">Validate what works.</div></div></div>
      <div class="exp-strip-cell"><div class="exp-strip-ico"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 12a9 9 0 0 0-9-9 9.75 9.75 0 0 0-6.74 2.74L3 8"/><path d="M3 3v5h5"/><path d="M3 12a9 9 0 0 0 9 9 9.75 9.75 0 0 0 6.74-2.74L21 16"/><path d="M16 16h5v5"/></svg></div><div><div class="exp-strip-title">Iterate</div><div class="exp-strip-sub">Improve and explore again.</div></div></div>
      <div class="exp-strip-cell"><div class="exp-strip-ico"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4.5 16.5c-1.5 1.26-2 5-2 5s3.74-.5 5-2c.71-.84.7-2.13-.09-2.91a2.18 2.18 0 0 0-2.91-.09z"/><path d="m12 15-3-3a22 22 0 0 1 2-3.95A12.88 12.88 0 0 1 22 2c0 2.72-.78 7.5-6 11a22.35 22.35 0 0 1-4 2z"/></svg></div><div><div class="exp-strip-title">Turn into Product</div><div class="exp-strip-sub">Promising experiments become real products.</div></div></div>
    </div>
  </section>

  <!-- ═══ OUR WORK ═══ -->
  <section class="work rv" id="work">
    <div class="work-inner">
      <div class="work-hero">
        <div class="work-hero-left">
          <div class="work-eyebrow">OUR WORK</div>
          <h2 class="work-hero-h">Projects We’ve<br/>Built &amp; <span class="grn">Delivered.</span></h2>
          <p class="work-hero-p">A showcase of real products, client solutions and experiments — built with design, technology and purpose.</p>
          <div class="work-stats">
            <div class="work-stat"><div class="work-stat-ico"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"><polygon points="12 2 2 7 12 12 22 7 12 2"/><polyline points="2 17 12 22 22 17"/><polyline points="2 12 12 17 22 12"/></svg></div><div><div class="work-stat-num">5+</div><div class="work-stat-lbl">Projects</div></div></div>
            <div class="work-stat"><div class="work-stat-ico"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg></div><div><div class="work-stat-num">3+</div><div class="work-stat-lbl">Client Work</div></div></div>
            <div class="work-stat"><div class="work-stat-ico"><svg width="24" height="24" viewBox="0 0 24 24" fill="currentColor"><path d="M13 2 4.5 13.5H11L10 22l8.5-11.5H12L13 2z"/></svg></div><div><div class="work-stat-num">100%</div><div class="work-stat-lbl">Delivered</div></div></div>
          </div>
        </div>
        <div class="work-hero-visual">
          <img src="<?php echo esc_url( nooblab_asset_url( 'our work hero desien.png' ) ); ?>" alt="NOOBLAB Projects"/>
        </div>
      </div>

      <div class="work-toolbar">
        <div class="work-filters" role="group" aria-label="Filter projects">
          <button type="button" class="work-pill work-filter-btn is-active" data-filter="all" aria-pressed="true">All Projects (5)</button>
          <button type="button" class="work-pill work-filter-btn" data-filter="client" aria-pressed="false">Client Projects (2)</button>
          <button type="button" class="work-pill work-filter-btn" data-filter="product" aria-pressed="false">Products (3)</button>
        </div>
        <div class="work-sort-wrap" id="workSortWrap">
          <button type="button" class="work-sort-btn" id="workSortBtn" aria-expanded="false"><span>Sort by: <b id="workSortLabel">Newest</b></span></button>
          <div class="work-sort-menu" id="workSortMenu">
            <button type="button" class="work-sort-opt is-selected" data-sort="newest">Newest</button>
            <button type="button" class="work-sort-opt" data-sort="alpha">A – Z</button>
            <button type="button" class="work-sort-opt" data-sort="oldest">Oldest</button>
          </div>
        </div>
      </div>

      <div class="work-client-grid" id="workClientGrid">
        <article class="work-feat-card work-feat-card--lavender" data-category="client" data-order="1" data-name="Bright Petals">
          <div class="work-feat-media"><img src="<?php echo esc_url( nooblab_asset_url( 'exp-feat1.png' ) ); ?>" alt="Bright Petals"/></div>
          <div class="work-feat-body">
            <span class="work-badge work-badge--purple">Client Project</span>
            <h3 class="work-feat-title">Bright Petals ↗</h3>
            <p class="work-feat-desc">A dedicated autism therapy and development centre with a digital presence for better care and engagement.</p>
            <div class="work-feat-footer">
              <div class="work-tags"><span class="work-tag">Healthcare</span><span class="work-tag">Therapy</span><span class="work-tag">Website</span></div>
              <a href="#pricing" class="work-arrow" data-open-inquiry="Bright Petals Similar Project" aria-label="Inquire">→</a>
            </div>
          </div>
        </article>

        <article class="work-feat-card work-feat-card--warm" data-category="client" data-order="2" data-name="AVI THE GYM">
          <div class="work-feat-media"><img src="<?php echo esc_url( nooblab_asset_url( 'AVI The Gym Fetaure image 1 use.png' ) ); ?>" alt="AVI THE GYM"/></div>
          <div class="work-feat-body">
            <span class="work-badge work-badge--orange">Client Project</span>
            <h3 class="work-feat-title">AVI THE GYM ↗</h3>
            <p class="work-feat-desc">A complete gym and fitness management platform with memberships, workout insights and engagement.</p>
            <div class="work-feat-footer">
              <div class="work-tags"><span class="work-tag">Fitness</span><span class="work-tag">Membership</span><span class="work-tag">Management</span></div>
              <a href="#pricing" class="work-arrow" data-open-inquiry="AVI THE GYM Similar Project" aria-label="Inquire">→</a>
            </div>
          </div>
        </article>
      </div>

      <div class="work-product-grid" id="workProductGrid">
        <article class="work-prod-card work-prod-card--cream" data-category="product" data-order="3" data-name="Chaiobar">
          <div class="work-prod-thumb"><img src="<?php echo esc_url( nooblab_asset_url( 'exp-chaiobar.png' ) ); ?>" alt="Chaiobar"/></div>
          <div class="work-prod-body">
            <span class="work-badge work-badge--lime">Product Build</span>
            <h3 class="work-prod-title">Chaiobar ↗</h3>
            <p class="work-prod-desc">Food ordering and café management platform.</p>
            <div class="work-prod-footer"><div class="work-tags"><span class="work-tag">Food</span><span class="work-tag">Ordering</span><span class="work-tag">Web App</span></div><a href="#pricing" class="work-arrow" data-open-inquiry="Chaiobar Similar Project">→</a></div>
          </div>
        </article>
        <article class="work-prod-card work-prod-card--mint" data-category="product" data-order="4" data-name="MithilaKart">
          <div class="work-prod-thumb"><img src="<?php echo esc_url( nooblab_asset_url( 'exp-mithilakart.png' ) ); ?>" alt="MithilaKart"/></div>
          <div class="work-prod-body">
            <span class="work-badge work-badge--lime">Product Build</span>
            <h3 class="work-prod-title">MithilaKart ↗</h3>
            <p class="work-prod-desc">A hyperlocal grocery and essentials platform.</p>
            <div class="work-prod-footer"><div class="work-tags"><span class="work-tag">Grocery</span><span class="work-tag">Local</span><span class="work-tag">E-commerce</span></div><a href="#pricing" class="work-arrow" data-open-inquiry="MithilaKart Similar Project">→</a></div>
          </div>
        </article>
        <article class="work-prod-card work-prod-card--blue" data-category="product" data-order="5" data-name="CAT Prep">
          <div class="work-prod-thumb"><img src="<?php echo esc_url( nooblab_asset_url( 'exp-catprep.png' ) ); ?>" alt="CAT Prep"/></div>
          <div class="work-prod-body">
            <span class="work-badge work-badge--blue">Platform Build</span>
            <h3 class="work-prod-title">CAT Prep ↗</h3>
            <p class="work-prod-desc">Online mock test platform for CAT preparation.</p>
            <div class="work-prod-footer"><div class="work-tags"><span class="work-tag">EdTech</span><span class="work-tag">Mock Test</span><span class="work-tag">Dashboard</span></div><a href="#pricing" class="work-arrow" data-open-inquiry="CAT Prep Similar Project">→</a></div>
          </div>
        </article>
      </div>
    </div>
  </section>

  <!-- ═══ OUR PROCESS ═══ -->
  <section class="process-sec rv" id="process">
    <div class="proc-inner">
      <div class="proc-head">
        <div class="proc-eyebrow">OUR PROCESS</div>
        <h2 class="proc-h">From Idea to <span class="grn">Real Impact.</span></h2>
        <p class="proc-sub">Whether launching a new digital product or taking an offline business online, our step-by-step process makes your growth simple and scalable.</p>
      </div>
      <div class="roadmap">
        <article class="rm-item"><div class="rm-node">01</div><div class="rm-card"><div class="rm-body"><div class="rm-meta"><span class="rm-phase">PHASE 01</span><span class="rm-tag-pill">Discovery</span></div><h3 class="rm-title">Discover</h3><p class="rm-desc">Understand your business, customers and offline workflow to map the right digital shift.</p><div class="rm-chips"><span class="rm-chip">Business Audit</span><span class="rm-chip">Offline-to-Online</span></div></div><div class="rm-media"><img src="<?php echo esc_url( nooblab_asset_url( 'Discover.png' ) ); ?>" alt="Discover"/></div></div></article>
        <article class="rm-item"><div class="rm-node">02</div><div class="rm-card"><div class="rm-body"><div class="rm-meta"><span class="rm-phase">PHASE 02</span><span class="rm-tag-pill">Architecture</span></div><h3 class="rm-title">Plan &amp; Design</h3><p class="rm-desc">Design a clean storefront, booking flow or web platform your customers trust instantly.</p><div class="rm-chips"><span class="rm-chip">Brand Identity</span><span class="rm-chip">UI/UX System</span></div></div><div class="rm-media"><img src="<?php echo esc_url( nooblab_asset_url( 'plan desien.png' ) ); ?>" alt="Plan and Design"/></div></div></article>
        <article class="rm-item"><div class="rm-node">03</div><div class="rm-card"><div class="rm-body"><div class="rm-meta"><span class="rm-phase">PHASE 03</span><span class="rm-tag-pill">Engineering</span></div><h3 class="rm-title">Build</h3><p class="rm-desc">Develop your website, online ordering, CRM or automation with clean, scalable code.</p><div class="rm-chips"><span class="rm-chip">Web &amp; Mobile</span><span class="rm-chip">Automation</span></div></div><div class="rm-media"><img src="<?php echo esc_url( nooblab_asset_url( 'build.png' ) ); ?>" alt="Build"/></div></div></article>
        <article class="rm-item"><div class="rm-node">04</div><div class="rm-card"><div class="rm-body"><div class="rm-meta"><span class="rm-phase">PHASE 04</span><span class="rm-tag-pill">Verification</span></div><h3 class="rm-title">Test</h3><p class="rm-desc">Verify payments, speed and every customer journey so your digital launch runs smoothly.</p><div class="rm-chips"><span class="rm-chip">QA Checks</span><span class="rm-chip">Speed Tune</span></div></div><div class="rm-media"><img src="<?php echo esc_url( nooblab_asset_url( 'test.png' ) ); ?>" alt="Test"/></div></div></article>
        <article class="rm-item"><div class="rm-node">05</div><div class="rm-card"><div class="rm-body"><div class="rm-meta"><span class="rm-phase">PHASE 05</span><span class="rm-tag-pill">Go Live</span></div><h3 class="rm-title">Launch &amp; Grow</h3><p class="rm-desc">Take your business live online and scale reach with SEO, content and continuous growth.</p><div class="rm-chips"><span class="rm-chip">Deployment</span><span class="rm-chip">Growth Loop</span></div></div><div class="rm-media"><img src="<?php echo esc_url( nooblab_asset_url( 'Launch grow.png' ) ); ?>" alt="Launch and Grow"/></div></div></article>
      </div>
      <div class="proc-cta">
        <div class="proc-cta-left">
          <div class="proc-cta-icon"><svg width="24" height="24" viewBox="0 0 24 24" fill="#3f850a"><rect x="3" y="13" width="4" height="8" rx="1"/><rect x="10" y="9" width="4" height="12" rx="1"/><rect x="17" y="4" width="4" height="17" rx="1"/></svg></div>
          <div class="proc-cta-lead">Have an idea or an offline business? Let’s take it online.</div>
          <div class="proc-cta-divider"></div>
          <div class="proc-cta-sub">From traditional store to digital brand — we guide you every step.</div>
        </div>
        <a href="#pricing" class="proc-cta-btn" data-open-inquiry="Offline to Online Business">Start a Project ↗</a>
      </div>
    </div>
  </section>

  <!-- ═══ SERVICES & PRICING ═══ -->
  <section class="pricing-sec rv" id="pricing">
    <div class="pricing-inner">
      <div class="pricing-top">
        <div>
          <div class="pricing-eyebrow">SERVICES &amp; PRICING</div>
          <h2 class="pricing-h">Pricing <span class="grn">Packages</span></h2>
          <p class="pricing-sub">Choose a plan that fits your needs, or get a custom quote for a larger project.</p>
        </div>
        <div class="pricing-toggle">
          <button type="button" class="pt-btn is-active" data-pmode="all">Pricing Packages</button>
          <button type="button" class="pt-btn" data-pmode="custom">Custom Project</button>
        </div>
      </div>

      <div class="pricing-grid" id="pricingGrid">
        <article class="p-card">
          <div class="p-card-head"><div class="p-head-left"><div class="p-ico">💻</div><div><h3 class="p-name">Starter</h3><div class="p-subname">Website Package</div></div></div></div>
          <div class="p-price-row"><span class="p-price">₹19,999</span><span class="p-unit">/project</span></div>
          <ul class="p-list">
            <li><span class="p-chk">✓</span><span>Website <span class="p-inline-pill">Web or Mobile Version</span></span></li>
            <li><span class="p-chk">✓</span><span>Up to 5 pages</span></li>
            <li><span class="p-chk">✓</span><span>Contact form integration</span></li>
            <li><span class="p-chk">✓</span><span>5 blog posts (SEO-friendly)</span></li>
            <li><span class="p-chk">✓</span><span>3 months support</span></li>
            <li><span class="p-chk">✓</span><span>Any changes &amp; updates during support</span></li>
          </ul>
          <a href="#pricing" class="p-btn" data-open-inquiry="Starter (₹19,999)">Get Started ↗</a>
        </article>

        <article class="p-card p-card--featured">
          <div class="p-card-head"><div class="p-head-left"><div class="p-ico">📊</div><div><h3 class="p-name">Growth</h3><div class="p-subname">Business Growth Package</div></div></div><span class="p-pill">★ Popular</span></div>
          <div class="p-price-row"><span class="p-price">₹49,999</span><span class="p-unit">/project</span></div>
          <ul class="p-list">
            <li><span class="p-chk">✓</span><span>Custom website (tailored to your business)</span></li>
            <li><span class="p-chk">✓</span><span>Custom UI/UX design</span></li>
            <li><span class="p-chk">✓</span><span>Basic SEO setup &amp; optimization</span></li>
            <li><span class="p-chk">✓</span><span>Setup all blog platform (on your website)</span></li>
            <li><span class="p-chk">✓</span><span>1 blog per week for 6 months (SEO-based keywords for your company)</span></li>
            <li><span class="p-chk">✓</span><span>6 months support</span></li>
          </ul>
          <a href="#pricing" class="p-btn" data-open-inquiry="Growth (₹49,999)">Get Started ↗</a>
        </article>

        <article class="p-card">
          <div class="p-card-head"><div class="p-head-left"><div class="p-ico">👑</div><div><h3 class="p-name">Pro</h3><div class="p-subname">Complete Digital Growth</div></div></div></div>
          <div class="p-price-row"><span class="p-price">₹99,999</span><span class="p-unit">/project</span></div>
          <ul class="p-list">
            <li><span class="p-chk">✓</span><span><b>Website + Mobile Version</b> (both)</span></li>
            <li><span class="p-chk">✓</span><span><b>Advanced</b> UI/UX design</span></li>
            <li><span class="p-chk">✓</span><span>Full <b>integrations</b> (forms, payment, tools, etc.)</span></li>
            <li><span class="p-chk">✓</span><span>Complete SEO (on-page, off-page, technical)</span></li>
            <li><span class="p-chk">✓</span><span><b>Google ranking improvement</b> (targeted)</span></li>
            <li><span class="p-chk">✓</span><span>Social media management</span></li>
            <li><span class="p-chk">✓</span><span>Basic digital marketing (campaigns &amp; growth)</span></li>
            <li><span class="p-chk">✓</span><span><b>3 blog posts per week during support</b></span></li>
            <li><span class="p-chk">✓</span><span><b>8 months support</b></span></li>
          </ul>
          <a href="#pricing" class="p-btn" data-open-inquiry="Pro (₹99,999)">Get Started ↗</a>
        </article>

        <article class="p-card p-card--custom" id="customProjectCard">
          <div class="p-ico">🧱</div>
          <h3 class="p-name">Custom Project</h3>
          <p class="p-custom-desc">Need something different? Let’s build a solution as per your requirements.</p>
          <ul class="p-custom-list">
            <li><span class="p-custom-ico">⚙</span><span>Fully customised solution</span></li>
            <li><span class="p-custom-ico">🎛</span><span>Flexible features &amp; integrations</span></li>
            <li><span class="p-custom-ico">📅</span><span>Timeline &amp; budget as per your needs</span></li>
          </ul>
          <a href="#pricing" class="p-btn p-btn--dark" data-open-inquiry="Custom Project">Get a Custom Quote ↗</a>
        </article>
      </div>

      <div class="pricing-note-bar">
        <div class="pricing-note-left">
          <div class="pricing-note-ico">🪙</div>
          <div class="pricing-note-title">Additional Cost<br/>(Not Included)</div>
        </div>
        <div class="pricing-note-div"></div>
        <p class="pricing-note-text">Backend development, hosting, domain, third-party services (e.g., payment, SMS, email, etc.) are not included in the above packages and will be charged separately as per your requirement.</p>
      </div>
    </div>
  </section>

  <!-- ═══ ABOUT NOOBLAB ═══ -->
  <section class="about-sec rv" id="about">
    <div class="about-inner">
      <div class="ab-hero">
        <div class="ab-hero-left">
          <div class="ab-eyebrow">ABOUT NOOBLAB</div>
          <h2 class="ab-h1">
            I Don’t Know Everything.
            <span class="grn">That’s Exactly Why I Keep Exploring.</span>
          </h2>
          <p class="ab-lead">A creative technology lab built on curiosity, experimentation and real-world problem solving — where we build digital products, help businesses grow and explore what’s next in AI, Crypto and Technology.</p>
          <div class="ab-btns">
            <a href="#pricing" class="ab-btn-dark" data-open-inquiry="Work With Us">Work With Us ↗</a>
            <a href="#aboutJourney" class="ab-btn-light">Our Story</a>
          </div>
        </div>
        <div class="ab-hero-right">
          <div class="ab-portrait-stage">
            <div class="ab-blob" aria-hidden="true"></div>
            <div class="ab-portrait-wrap">
              <img src="<?php echo esc_url( nooblab_asset_url( 'myself.png' ) ); ?>" alt="Shubham Jha — Founder of NoobLab"/>
            </div>
          </div>
          <div class="ab-notes" aria-hidden="true">
            <svg class="ab-note-arrow" viewBox="0 0 48 36" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M44 4 C28 6, 16 14, 6 28"/><path d="M4 18 L6 29 L16 26"/></svg>
            <span class="ab-note-item">Tech Explorer</span>
            <span class="ab-note-item">Crypto Researcher</span>
            <span class="ab-note-item">Product Builder</span>
            <span class="ab-note-item">Experimenter</span>
            <span class="ab-note-pill">Still a Noob :)</span>
          </div>
        </div>
      </div>

      <div class="ab-stats">
        <div class="ab-stat"><div class="ab-stat-ico">📚</div><div><div class="ab-stat-num">1000+</div><div class="ab-stat-lbl">Crypto Projects Analysed</div></div></div>
        <div class="ab-stat"><div class="ab-stat-ico">🪂</div><div><div class="ab-stat-num">500+</div><div class="ab-stat-lbl">Airdrops Participated</div></div></div>
        <div class="ab-stat"><div class="ab-stat-ico">🚀</div><div><div class="ab-stat-num">50+</div><div class="ab-stat-lbl">IDOs Explored</div></div></div>
        <div class="ab-stat"><div class="ab-stat-ico">💻</div><div><div class="ab-stat-num">10+</div><div class="ab-stat-lbl">Products &amp; Experiments</div></div></div>
        <div class="ab-stat"><div class="ab-stat-ico">🤝</div><div><div class="ab-stat-num">8+</div><div class="ab-stat-lbl">Businesses Supported</div></div></div>
      </div>

      <div class="ab-main" id="aboutJourney">
        <div>
          <div class="ab-eyebrow">The Founder</div>
          <h3 class="ab-founder-h">Shubham <span class="grn">Jha</span></h3>
          <div class="ab-founder-role">Founder &amp; Builder, NoobLab</div>
          <p class="ab-founder-bio">I’m a curious mind from Sarisab, Benipatti (Bihar). I explore technology, crypto, AI, startups and digital products. I enjoy building websites and applications, solving real problems and turning ideas into useful products for people and businesses.</p>
        </div>

        <div>
          <div class="ab-eyebrow">My Journey</div>
          <div class="ab-timeline">
            <div class="ab-t-item"><div class="ab-t-node">🎓</div><h4>Early Curiosity</h4><p>Bachpan se technology ko le kar curiosity thi — kaise cheezein kaam karti hain aur unhe solve kaise kiya ja sakta hai.</p></div>
            <div class="ab-t-item"><div class="ab-t-node">₿</div><h4>2021 — Crypto Journey</h4><p>Crypto &amp; Blockchain me entry ki. 1,000+ projects ka deep analysis kiya, 500+ airdrops aur 50+ IDOs me participate kiya.</p></div>
            <div class="ab-t-item"><div class="ab-t-node">&lt;/&gt;</div><h4>Experiment &amp; Build</h4><p>AI tools, automation, startups aur digital products par continuously experiment kiya. Websites &amp; apps banana genuinely pasand hai.</p></div>
            <div class="ab-t-item"><div class="ab-t-node">🚀</div><h4>Today — NoobLab</h4><p>Ab NoobLab ke through clients ke liye digital solutions deliver karta hu, aur saath hi apne ideas — Chaiobar, MithilaKart, CAT Prep — par work aur experiments continue kar raha hu.</p></div>
          </div>
        </div>

        <div class="ab-right-stack">
          <div>
            <div class="ab-eyebrow">Few Things I’ve Built &amp; Worked On</div>
            <div class="ab-mini-grid">
              <div class="ab-proj-card"><div class="ab-proj-ico" style="background:#fff4e6;color:#d97706;">☕</div><div class="ab-proj-logo">Chaiobar</div><div class="ab-proj-sub">Food Ordering Platform</div></div>
              <div class="ab-proj-card"><div class="ab-proj-ico" style="background:#eaf8de;color:#2e8307;">🛒</div><div class="ab-proj-logo">MithilaKart</div><div class="ab-proj-sub">Local Grocery Platform</div></div>
              <div class="ab-proj-card"><div class="ab-proj-ico" style="background:#eef2ff;color:#3730a3;">📖</div><div class="ab-proj-logo">CAT Prep</div><div class="ab-proj-sub">Exam Prep Platform</div></div>
              <div class="ab-proj-card"><div class="ab-proj-ico" style="background:#fdf2f8;color:#db2777;">🌸</div><div class="ab-proj-logo">Bright Petals</div><div class="ab-proj-sub">Autism Support &amp; Therapy</div></div>
              <div class="ab-proj-card"><div class="ab-proj-ico" style="background:#f3f4f6;color:#111827;">🏋️</div><div class="ab-proj-logo">AVI THE GYM</div><div class="ab-proj-sub">Gym Website &amp; App</div></div>
            </div>
          </div>
          <div>
            <div class="ab-eyebrow">My Interests</div>
            <div class="ab-mini-grid">
              <div class="ab-int-card"><div class="ab-int-ico">🤖</div><div class="ab-int-lbl">AI &amp; Automation</div></div>
              <div class="ab-int-card"><div class="ab-int-ico">₿</div><div class="ab-int-lbl">Crypto &amp; Blockchain</div></div>
              <div class="ab-int-card"><div class="ab-int-ico">🚀</div><div class="ab-int-lbl">Startups &amp; Business</div></div>
              <div class="ab-int-card"><div class="ab-int-ico">💻</div><div class="ab-int-lbl">Web &amp; App Development</div></div>
              <div class="ab-int-card"><div class="ab-int-ico">📦</div><div class="ab-int-lbl">Digital Products &amp; Tools</div></div>
            </div>
          </div>
        </div>
      </div>

      <div class="ab-bottom">
        <div class="ab-manifesto">
          <div><div class="ab-eyebrow">Our Manifesto</div><h3>Experiment. Build. <span>Deliver.</span></h3></div>
          <p>We stay curious, experiment with new ideas, learn by building and give every project our 100% — for our clients, our products and our own growth.</p>
        </div>
        <div class="ab-cta-box">
          <div class="ab-cta-left">
            <div class="ab-cta-ico">🚀</div>
            <div><h4>Got an Idea?</h4><p>Let’s experiment, build and create something meaningful together.</p></div>
          </div>
          <a href="#pricing" class="ab-btn-dark" data-open-inquiry="Got an Idea">Start a Project ↗</a>
        </div>
      </div>
    </div>
  </section>

<?php get_footer(); ?>
