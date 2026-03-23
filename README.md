# Wonderland Multi-step Form – WordPress Implementation

## Overview

This project is a custom WordPress implementation of a **multi-step form landing page**, based on a provided Figma design.

The goal was to recreate the UI faithfully while ensuring the solution is:

* Responsive
* Performant
* Maintainable
* CMS-friendly (non-technical editable)

---

## 🔧 Tech Stack

* WordPress (custom theme)
* Advanced Custom Fields Pro (ACF)
* Vanilla JavaScript (no frameworks)
* SendGrid (email delivery via API)
* Custom CSS (Figma-based design system)

---

## 🎯 Key Features

### 1. Multi-step Form (Custom Built)

* Fully custom multi-step form (no plugins)
* Step-by-step validation
* Smooth transitions between steps
* Final success state UI

### 2. AJAX Form Submission

* Form submits via `fetch()` to WordPress AJAX (`admin-ajax.php`)
* No page reload
* Handles loading, success, and error states

### 3. Secure Backend Handling

* Nonce validation implemented (`wp_verify_nonce`)
* Sanitization:

  * `sanitize_text_field`
  * `sanitize_email`
* Server-side validation

---

## 📩 Email System (SendGrid)

### Configuration

* SendGrid API used via WordPress SMTP setup
* Emails sent through `wp_mail()` (routed via SendGrid)

### Behavior

On submission:

1. **Internal email**

   * Sent to: `contact@historiaspradormir.com.br`
   * Contains submitted user data

2. **User confirmation email**

   * Sent to user’s email
   * Confirms receipt of request
   * Improves UX and trust

---

## 🧠 CMS Integration (ACF Pro)

ACF is used to make the page editable without code.

### Fields implemented:

* Hero background image
* Hero title
* Hero subtitle / highlight
* Modal title
* Modal description
* Button texts

### Fallback Strategy

All ACF fields include fallback values to ensure:

* No UI breaks if fields are empty
* Safe rendering in all cases

Example:

```php
$modal_title = !empty(get_field('modal_title'))
  ? get_field('modal_title')
  : "Don't wait any longer!";
```

---

## 🎨 Design Implementation

* Typography system based on Figma specs:

  * Montserrat (headings, nav, buttons)
  * Jost (supporting text)
* Pixel-aligned spacing and sizing
* Custom components:

  * Header with topbar
  * Hero section with overlay
  * CTA buttons
  * Review card
  * Modal form

---

## 📱 Responsiveness

* Mobile-first adjustments
* Flexible layouts using Flexbox
* Button stacking on smaller screens
* Topbar adapts to column layout on mobile

---

## ⚙️ Theme Structure

```
wonderland-custom/
│
├── assets/
│   ├── css/
│   ├── js/
│   └── images/
│
├── template-parts/
│   ├── header-hero.php
│   └── modal-form.php
│
├── functions.php
├── header.php
├── footer.php
├── style.css
└── screenshot.png
```

---

## 🧩 Notable Implementation Details

* Custom `wp_enqueue_script` + `wp_localize_script` for AJAX
* Nonce-based security for form submission
* Custom JS validation (email + phone)
* Phone input masking
* Accessibility considerations:

  * `aria-*` attributes
  * keyboard escape handling for modal

---

## 🚀 Performance Considerations

* Images optimized for web
* Minimal JS footprint (no external libraries)
* CSS structured for reuse
* Font loading via Google Fonts

---

## 🧪 Testing

* Form tested with:

  * Valid inputs
  * Missing fields
  * Invalid email formats
* Email delivery verified using WP Mail Logging
* Cross-device responsive checks

---

## 📌 Notes

* The implementation avoids heavy plugins for better performance and control
* Designed to be easily extendable (additional fields, CRM integration, etc.)
* Code structured to separate concerns (UI, logic, backend)

---

## ✨ Final Thoughts

This solution focuses on:

* Clean architecture
* Design fidelity
* Real-world production practices

If you have any questions about implementation decisions, I’d be happy to walk through them.

---

**Developed by Patricia Silva**
