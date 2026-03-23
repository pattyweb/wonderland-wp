<?php
$hero_bg = get_field('hero_background_image');
$hero_title = get_field('hero_title') ?: "As a Court Appointed Expert Witness in Mold-Related Cases, We’re Trusted Across Washington, DC";
$hero_highlight = get_field('hero_highlight_text') ?: "Contact Us for a Free Consultation";
$hero_desc = get_field('hero_description') ?: "Let our expertise guide you. Schedule a consultation to determine if on-site mold testing is the next step for you.";

$primary_btn = get_field('primary_button_text') ?: "Schedule a visit";
$secondary_btn = get_field('secondary_button_text') ?: "Call Us Now!";
?>

<section class="hero" style="background-image: url('<?php echo esc_url($hero_bg['url'] ?? ''); ?>');">
  <div class="hero__overlay"></div>

  <div class="container hero__content">
    <div class="hero__left">

      <h1><?php echo esc_html($hero_title); ?></h1>

      <h2 class="hero__highlight">
        <?php echo esc_html($hero_highlight); ?>
      </h2>

      <p class="hero__desc">
        <?php echo esc_html($hero_desc); ?>
      </p>

      <div class="hero__actions">
        <button class="btn btn--green js-open-modal">
          <?php echo esc_html($primary_btn); ?>
        </button>

        <button class="btn btn--light">
          <?php echo esc_html($secondary_btn); ?>
        </button>
      </div>

      <!-- REVIEW CARD -->
        <div class="review-card">
          <div class="review-card__icon">
            <img src="<?php echo get_template_directory_uri(); ?>/assets/images/review-leaf-icon.webp" alt="" aria-hidden="true">
          </div>
        
          <div class="review-card__content">
            <div class="review-card__top">
              <div class="review-card__stars">★★★★★</div>
              <span class="review-card__score">4.95/5.00</span>
            </div>
        
            <div class="review-card__text">
              Over 14.5k happy customers on <a href="#" target="_blank" rel="noopener">Yelp</a>
            </div>
          </div>
        </div>

    </div>
  </div>
</section>