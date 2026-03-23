<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
  <meta charset="<?php bloginfo('charset'); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>

<!-- TOP BAR -->
<div class="topbar">
  <div class="container topbar__inner">
    <div class="topbar__promo">
      <span class="topbar__promo-text">Free consultations for the month of October!</span>
      <a href="#" class="topbar__promo-link">I Want this Deal!</a>
    </div>

    <div class="topbar__meta">
      <div class="topbar__pill topbar__pill--location">
        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/topbar-location-icon.png" alt="" aria-hidden="true">
        <span>Plano, TX</span>
      </div>

      <div class="topbar__pill topbar__pill--phone">
        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/topbar-phone-icon.png" alt="" aria-hidden="true">
        <span>(508) 0000-0000</span>
      </div>
    </div>
  </div>
</div>

<!-- MAIN HEADER -->
<header class="site-header">
  <div class="container site-header__inner">

    <div class="site-logo">
      <img src="<?php echo get_template_directory_uri(); ?>/assets/images/logo.png" alt="Wonderland">
    </div>

    <nav class="site-nav">
      <a href="#">About Us</a>
      <a href="#">Our Services</a>
      <a href="#" class="active">Maintenance Packages</a>
    </nav>

    <div class="header-actions">
      <button class="btn btn--green js-open-modal">I Want a Quote</button>
    </div>

  </div>
</header>