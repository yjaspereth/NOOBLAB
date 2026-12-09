<?php
/**
 * Header Template
 */
?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
  <meta charset="<?php bloginfo( 'charset' ); ?>"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

  <!-- Scroll Progress -->
  <div id="scroll-bar"></div>

  <!-- ═══ NAVBAR ═══ -->
  <nav>
    <div class="nav-left">
      <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="nav-logo">nooblab<span>.</span></a>
      <div class="nav-label">Creative<br/>Technology Lab</div>
    </div>
    <ul class="nav-links">
      <li><a href="<?php echo esc_url( home_url( '/#top' ) ); ?>" class="<?php echo is_front_page() ? 'active' : ''; ?>">Home</a></li>
      <li><a href="<?php echo esc_url( home_url( '/#services' ) ); ?>">What We Do</a></li>
      <li><a href="<?php echo esc_url( home_url( '/#experiments' ) ); ?>">Experiments</a></li>
      <li><a href="<?php echo esc_url( home_url( '/#products' ) ); ?>">Products</a></li>
      <li>
        <a href="<?php echo esc_url( home_url( '/#process' ) ); ?>">
          Services
          <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="m6 9 6 6 6-6"/></svg>
        </a>
      </li>
      <li><a href="<?php echo esc_url( home_url( '/#work' ) ); ?>">Our Work</a></li>
      <li><a href="<?php echo esc_url( home_url( '/blog/' ) ); ?>" class="<?php echo ( is_home() || is_single() ) ? 'active' : ''; ?>">Insights</a></li>
      <li><a href="<?php echo esc_url( home_url( '/#about' ) ); ?>">About</a></li>
      <li><a href="<?php echo esc_url( home_url( '/#contact' ) ); ?>">Contact</a></li>
    </ul>
    <div class="nav-right">
      <button class="nav-search" aria-label="Search">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
      </button>
      <a href="#pricing" class="nav-cta" data-open-inquiry="General Project">
        Start a Project
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M7 17 17 7"/><path d="M7 7h10v10"/></svg>
      </a>
    </div>
  </nav>
