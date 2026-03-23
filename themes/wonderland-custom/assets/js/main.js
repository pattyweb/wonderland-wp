document.addEventListener('DOMContentLoaded', () => {
  const modal = document.getElementById('quoteModal');
  if (!modal) return;

  const openButtons = document.querySelectorAll('.js-open-modal');
  const closeButtons = document.querySelectorAll('.js-close-modal');

  const steps = modal.querySelectorAll('.form-step');
  const nextButtons = modal.querySelectorAll('.js-next');
  const prevButtons = modal.querySelectorAll('.js-prev');
  const submitButton = modal.querySelector('.js-submit');
  const dots = modal.querySelectorAll('.dot');
  const form = document.getElementById('multiStepForm');

  let currentStep = 0;

  // ---------------------------
  // Modal control
  // ---------------------------
  function openModal() {
    modal.classList.add('is-open');
    modal.setAttribute('aria-hidden', 'false');
    document.body.style.overflow = 'hidden';
    showStep(0);
  }

  function closeModal() {
    modal.classList.remove('is-open');
    modal.setAttribute('aria-hidden', 'true');
    document.body.style.overflow = '';
  }

  // ---------------------------
  // Step control
  // ---------------------------
  function showStep(index) {
    steps.forEach((step, i) => {
      step.classList.toggle('is-active', i === index);
    });

    dots.forEach((dot, i) => {
      dot.classList.remove('is-active', 'is-done');

      if (i < index) {
        dot.classList.add('is-done');
      } else if (i === index) {
        dot.classList.add('is-active');
      }
    });

    currentStep = index;
  }

  // ---------------------------
  // Validation
  // ---------------------------
  function validateCurrentStep() {
    const activeStep = steps[currentStep];
    const inputs = activeStep.querySelectorAll('input[required]');

    for (const input of inputs) {
      const value = input.value.trim();

      if (!value) {
        input.focus();
        input.setAttribute('aria-invalid', 'true');
        return false;
      }

      if (input.type === 'email') {
        const validEmail = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (!validEmail.test(value)) {
          input.focus();
          input.setAttribute('aria-invalid', 'true');
          return false;
        }
      }

      input.removeAttribute('aria-invalid');
    }

    return true;
  }

  // ---------------------------
  // Events
  // ---------------------------
  openButtons.forEach(btn => {
    btn.addEventListener('click', (e) => {
      e.preventDefault();
      openModal();
    });
  });

  closeButtons.forEach(btn => {
    btn.addEventListener('click', closeModal);
  });

  modal.addEventListener('click', (e) => {
    if (e.target === modal) closeModal();
  });

  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape' && modal.classList.contains('is-open')) {
      closeModal();
    }
  });

  // Next buttons
  nextButtons.forEach(btn => {
    btn.addEventListener('click', () => {
      if (!validateCurrentStep()) return;

      if (currentStep < 2) {
        showStep(currentStep + 1);
      }
    });
  });

  // Prev buttons
  prevButtons.forEach(btn => {
    btn.addEventListener('click', () => {
      if (currentStep > 0) {
        showStep(currentStep - 1);
      }
    });
  });

  // ---------------------------
  // SUBMIT (SendGrid via WP)
  // ---------------------------
  if (submitButton) {
    submitButton.addEventListener('click', () => {
      if (!validateCurrentStep()) return;

      const formData = new FormData(form);

      submitButton.disabled = true;
      submitButton.innerText = 'Sending...';

      fetch(wonderland_ajax.ajax_url, {
        method: 'POST',
        body: new URLSearchParams({
          action: 'submit_quote_form',
          nonce: formData.get('nonce'),
          full_name: formData.get('full_name'),
          email: formData.get('email'),
          phone: formData.get('phone')
        })
      })
        .then(res => res.json())
        .then(data => {
          if (data.success) {
            showStep(3); // success step
          } else {
            alert(data.data?.message || 'Error sending email');
          }
        })
        .catch(() => {
          alert('Network error. Please try again.');
        })
        .finally(() => {
          submitButton.disabled = false;
          submitButton.innerText = 'Submit';
        });
    });
  }

  // Prevent default submit
  form.addEventListener('submit', (e) => {
    e.preventDefault();
  });

  // Init
  showStep(0);
});