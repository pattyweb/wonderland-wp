<?php

// -----------------------------
// ENQUEUE ASSETS
// -----------------------------
function wonderland_enqueue_assets() {

    // CSS
    wp_enqueue_style(
        'wonderland-main',
        get_template_directory_uri() . '/assets/css/main.css',
        [],
        filemtime(get_template_directory() . '/assets/css/main.css')
    );
    
    wp_enqueue_style(
      'wonderland-fonts',
      'https://fonts.googleapis.com/css2?family=Montserrat:wght@400;700;800&display=swap',
      [],
      null
    );
    
    wp_enqueue_style(
    'wonderland-fonts-jost',
    'https://fonts.googleapis.com/css2?family=Jost:wght@400;500;600;700&display=swap',
    [],
    null
    );

    // JS
    wp_enqueue_script(
        'wonderland-main',
        get_template_directory_uri() . '/assets/js/main.js',
        [],
        filemtime(get_template_directory() . '/assets/js/main.js'),
        true
    );

    // AJAX URL (VERY IMPORTANT)
    wp_localize_script('wonderland-main', 'wonderland_ajax', [
        'ajax_url' => admin_url('admin-ajax.php')
    ]);
}
add_action('wp_enqueue_scripts', 'wonderland_enqueue_assets');


// -----------------------------
// THEME SETUP
// -----------------------------
function wonderland_theme_setup() {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('menus');
    add_theme_support('html5', ['search-form', 'comment-form', 'comment-list', 'gallery', 'caption']);
}
add_action('after_setup_theme', 'wonderland_theme_setup');


// -----------------------------
// AJAX FORM HANDLER (SENDGRID)
// -----------------------------
add_action('wp_ajax_submit_quote_form', 'handle_quote_form');
add_action('wp_ajax_nopriv_submit_quote_form', 'handle_quote_form');

function handle_quote_form() {

    if (!isset($_POST['nonce']) || !wp_verify_nonce($_POST['nonce'], 'quote_form_nonce')) {
        wp_send_json_error(['message' => 'Security check failed']);
    }

    $name = sanitize_text_field($_POST['full_name'] ?? '');
    $email = sanitize_email($_POST['email'] ?? '');
    $phone = sanitize_text_field($_POST['phone'] ?? '');

    if (!$name || !$email || !$phone) {
        wp_send_json_error(['message' => 'All fields are required']);
    }

    if (!is_email($email)) {
        wp_send_json_error(['message' => 'Invalid email']);
    }

    // -----------------------------
    // INTERNAL EMAIL
    // -----------------------------
    $to = 'contact@historiaspradormir.com.br';
    $subject = 'New Quote Request';

    $message = "New quote request received:\n\n";
    $message .= "Name: $name\n";
    $message .= "Email: $email\n";
    $message .= "Phone: $phone\n";
    $message .= "Submitted at: " . current_time('mysql') . "\n";

    $headers = [
        'Content-Type: text/plain; charset=UTF-8',
        'Reply-To: ' . $email
    ];

    $sent_internal = wp_mail($to, $subject, $message, $headers);

    // -----------------------------
    // AUTO-REPLY EMAIL
    // -----------------------------
    $user_subject = "We received your request ✔";

    $user_message = "
Hi $name,

Thanks for reaching out to Wonderland 🌿

We’ve received your request and our team will get back to you shortly.

Here’s what you submitted:
- Name: $name
- Phone: $phone

If you need anything urgent, feel free to reply to this email.

Best regards,  
Wonderland Team
";

    $user_headers = [
        'Content-Type: text/plain; charset=UTF-8',
        'Reply-To: contact@historiaspradormir.com.br'
    ];

    $sent_user = wp_mail($email, $user_subject, $user_message, $user_headers);

    // -----------------------------
    // RESPONSE
    // -----------------------------
    if ($sent_internal && $sent_user) {
        wp_send_json_success(['message' => 'Emails sent']);
    } else {
        wp_send_json_error(['message' => 'Failed to send email']);
    }
}