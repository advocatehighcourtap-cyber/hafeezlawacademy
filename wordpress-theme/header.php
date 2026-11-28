<?php if (!defined('ABSPATH')) exit; ?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
  <meta charset="<?php bloginfo('charset'); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="theme-color" content="#9F1239">
  <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="screen-reader-text" href="#main">Skip to content</a>
<header class="site-header">
  <div class="ticker">
    <div class="container ticker-inner">
      <span class="breaking">Breaking</span>
      <div class="ticker-window">
        <div class="ticker-track">
          <span>Trap witness may be treated as an interested witness; uncorroborated testimony can be relied on only if the court finds him a witness of truth.</span>
          <span>Section 74 CGST: general allegations of fraud will not extend limitation; the show-cause notice must plead foundational facts.</span>
          <span>NEET-UG: Supreme Court to hear plea seeking alternative verification for candidates with disabilities.</span>
          <span>Trap witness may be treated as an interested witness; uncorroborated testimony can be relied on only if the court finds him a witness of truth.</span>
          <span>Section 74 CGST: general allegations of fraud will not extend limitation; the show-cause notice must plead foundational facts.</span>
        </div>
      </div>
    </div>
  </div>

  <div class="container masthead">
    <a class="brand" href="<?php echo esc_url(home_url('/')); ?>">
      <span class="brand-mark" aria-hidden="true">
        <svg viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="1.75">
          <path d="m16 16 3-8 3 8c-.87.65-1.92 1-3 1s-2.13-.35-3-1Z"/><path d="m2 16 3-8 3 8c-.87.65-1.92 1-3 1s-2.13-.35-3-1Z"/>
          <path d="M7 21h10M12 3v18M3 7h2c2 0 5-1 7-2 2 1 5 2 7 2h2"/>
        </svg>
      </span>
      <span>
        <span class="brand-name">National Law<br>Academy Center</span>
        <span class="brand-location">Nellore · Andhra Pradesh</span>
      </span>
    </a>

    <div class="search-wrap">
      <form class="search-form" role="search" method="get" action="<?php echo esc_url(home_url('/')); ?>">
        <input type="search" name="s" value="<?php echo esc_attr(get_search_query()); ?>" placeholder="Search courts, statutes, holdings">
      </form>
      <div class="icon-links">
        <a class="icon-link" href="https://www.youtube.com/@advocatehafeez1" target="_blank" rel="noopener" aria-label="YouTube channel">▶</a>
        <a class="icon-link" href="mailto:info@nlac.in" aria-label="Email the academy">✉</a>
        <a class="icon-link" href="<?php echo esc_url(home_url('/saved/')); ?>" aria-label="Saved reports">🔖</a>
        <button class="menu-toggle" type="button" aria-label="Open menu" aria-expanded="false">☰</button>
      </div>
    </div>
  </div>

  <nav class="nav">
    <div class="container">
      <?php
      if (has_nav_menu('primary')) {
          wp_nav_menu(array('theme_location'=>'primary','container'=>false,'menu_class'=>'nav-list'));
      } else {
          nlac_fallback_menu();
      }
      ?>
    </div>
  </nav>
  <div class="mobile-menu">
    <div class="container">
      <?php
      if (has_nav_menu('primary')) {
          wp_nav_menu(array('theme_location'=>'primary','container'=>false,'menu_class'=>'nav-list'));
      } else {
          nlac_fallback_menu();
      }
      ?>
    </div>
  </div>
</header>
