<?php
$modal_title = get_field('modal_title') ?: "Don't wait any longer!";
$modal_description = get_field('modal_description') ?: "Fill out this form and we'll create the landscape of your dreams.";
?>

<div class="modal-overlay" id="quoteModal" aria-hidden="true">
  <div class="modal-card" role="dialog" aria-modal="true" aria-labelledby="modal-title">
    
    <button class="modal-close js-close-modal" aria-label="Close modal">×</button>

    <div class="multi-form">
      <h2 id="modal-title"><?php echo esc_html($modal_title); ?></h2>
      <p class="modal-subtitle"><?php echo esc_html($modal_description); ?></p>

      <form id="multiStepForm" class="multi-form__form">

        <!-- ✅ NONCE (CRITICAL FOR AJAX) -->
        <input type="hidden" name="nonce" value="<?php echo wp_create_nonce('quote_form_nonce'); ?>">

        <!-- STEP 1 -->
        <div class="form-step is-active" data-step="1">
          <label for="full_name">First and last name</label>
          <input 
            type="text" 
            id="full_name" 
            name="full_name" 
            placeholder="e.g. Jane Doe" 
            autocomplete="name"
            required
          >

          <div class="step-actions">
            <button type="button" class="btn btn--green js-next">Next</button>
          </div>
        </div>

        <!-- STEP 2 -->
        <div class="form-step" data-step="2">
          <label for="email">Email*</label>
          <input 
            type="email" 
            id="email" 
            name="email" 
            placeholder="e.g. jane@email.com" 
            autocomplete="email"
            required
          >

          <small>
            By entering your email, you agree to receive communications.
          </small>

          <div class="step-actions">
            <button type="button" class="btn-link js-prev">Go back</button>
            <button type="button" class="btn btn--green js-next">Next</button>
          </div>
        </div>

        <!-- STEP 3 -->
        <div class="form-step" data-step="3">
          <label for="phone">Phone number*</label>
          <input 
            type="text" 
            id="phone" 
            name="phone" 
            placeholder="(123) 456-7890" 
            inputmode="tel"
            autocomplete="tel"
            required
          >

          <div class="step-actions">
            <button type="button" class="btn-link js-prev">Go back</button>
            <!-- ✅ IMPORTANT: js-submit -->
            <button type="button" class="btn btn--green js-submit">Submit</button>
          </div>
        </div>

        <!-- SUCCESS -->
        <div class="form-step" data-step="4">
          <div class="success-state">
            <div class="success-icon">✓</div>
            <div>
              <h3>Thank you!</h3>
              <p>We’ve received your information and we’ll get back to you.</p>
            </div>
          </div>
        </div>

        <!-- PROGRESS -->
        <div class="progressbar" aria-hidden="true">
          <span class="dot is-active"></span>
          <span class="dot"></span>
          <span class="dot"></span>
          <span class="dot"></span>
        </div>

      </form>
    </div>
  </div>
</div>