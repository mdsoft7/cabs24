/* =============================================
   CABX - Premium Cab Booking | script.js
   ============================================= */

/* ---- Loader ---- */
window.addEventListener('load', () => {
  setTimeout(() => {
    document.getElementById('loader').classList.add('hidden');
  }, 1900);
});

/* ---- Theme Toggle ---- */
const themeBtn = document.getElementById('theme-btn');
const body = document.body;
let darkMode = localStorage.getItem('theme') === 'dark';

function applyTheme() {
  if (darkMode) {
    body.setAttribute('data-theme', 'dark');
    themeBtn.innerHTML = '<i class="fas fa-sun"></i>';
  } else {
    body.removeAttribute('data-theme');
    themeBtn.innerHTML = '<i class="fas fa-moon"></i>';
  }
}
applyTheme();
themeBtn.addEventListener('click', () => {
  darkMode = !darkMode;
  localStorage.setItem('theme', darkMode ? 'dark' : 'light');
  applyTheme();
});

/* ---- Sticky Navbar ---- */
const navbar = document.getElementById('navbar');
window.addEventListener('scroll', () => {
  navbar.classList.toggle('scrolled', window.scrollY > 60);
  document.getElementById('scroll-top').classList.toggle('show', window.scrollY > 400);
});

/* ---- Hamburger Menu ---- */
const hamburger = document.getElementById('hamburger');
const navMenu = document.getElementById('nav-menu');
hamburger.addEventListener('click', () => {
  hamburger.classList.toggle('active');
  navMenu.classList.toggle('open');
});
navMenu.querySelectorAll('a').forEach(link => {
  link.addEventListener('click', () => {
    hamburger.classList.remove('active');
    navMenu.classList.remove('open');
  });
});

/* ---- Scroll to Top ---- */
document.getElementById('scroll-top').addEventListener('click', () => {
  window.scrollTo({ top: 0, behavior: 'smooth' });
});

/* ---- Particles ---- */
function createParticles() {
  const container = document.getElementById('particles');
  for (let i = 0; i < 18; i++) {
    const p = document.createElement('div');
    p.className = 'particle';
    const size = Math.random() * 60 + 10;
    p.style.cssText = `
      width: ${size}px; height: ${size}px;
      left: ${Math.random() * 100}%;
      bottom: -100px;
      animation-duration: ${Math.random() * 10 + 8}s;
      animation-delay: ${Math.random() * 8}s;
    `;
    container.appendChild(p);
  }
}
createParticles();

/* ---- Reveal on Scroll ---- */
const revealObserver = new IntersectionObserver((entries) => {
  entries.forEach((entry, i) => {
    if (entry.isIntersecting) {
      setTimeout(() => entry.target.classList.add('visible'), i * 80);
    }
  });
}, { threshold: 0.1 });

// Initial observation
document.querySelectorAll('.reveal').forEach(el => revealObserver.observe(el));

// Function to observe new elements
window.observeNewElements = function(parent) {
    parent.querySelectorAll('.reveal').forEach(el => revealObserver.observe(el));
};

/* ---- Animated Counters ---- */
function animateCounter(el, target, suffix = '') {
  let current = 0;
  const step = target / 60;
  const timer = setInterval(() => {
    current += step;
    if (current >= target) { current = target; clearInterval(timer); }
    el.textContent = Math.floor(current).toLocaleString() + suffix;
  }, 25);
}

const counterObserver = new IntersectionObserver((entries) => {
  entries.forEach(entry => {
    if (entry.isIntersecting) {
      entry.target.querySelectorAll('[data-count]').forEach(el => {
        animateCounter(el, parseInt(el.dataset.count), el.dataset.suffix || '');
      });
      counterObserver.unobserve(entry.target);
    }
  });
}, { threshold: 0.3 });
const statsBand = document.getElementById('stats-band');
if (statsBand) counterObserver.observe(statsBand);

/* ---- Testimonials Slider ---- */
let currentSlide = 0;
const track = document.getElementById('testimonials-track');
const dots = document.querySelectorAll('.dot');
const totalSlides = track ? track.children.length : 0;

function goToSlide(idx) {
  currentSlide = ((idx % totalSlides) + totalSlides) % totalSlides;
  track.style.transform = `translateX(-${currentSlide * 100}%)`;
  dots.forEach((d, i) => d.classList.toggle('active', i === currentSlide));
}

document.getElementById('slider-prev')?.addEventListener('click', () => goToSlide(currentSlide - 1));
document.getElementById('slider-next')?.addEventListener('click', () => goToSlide(currentSlide + 1));
dots.forEach((d, i) => d.addEventListener('click', () => goToSlide(i)));

// Auto-slide
setInterval(() => { if (totalSlides > 0) goToSlide(currentSlide + 1); }, 5500);

/* ---- Booking Confirmation Popup ---- */
function showPopup(bookingId) {
  const overlay = document.getElementById('booking-popup');
  document.getElementById('booking-id').textContent = 'Booking ID: #' + bookingId;
  overlay.classList.add('show');
}
document.getElementById('close-popup')?.addEventListener('click', function () {
  const redirectUrl = this.dataset.redirect;
  document.getElementById('booking-popup').classList.remove('show');
  if (redirectUrl) window.location.href = redirectUrl;
});
document.getElementById('booking-popup')?.addEventListener('click', function (e) {
  if (e.target === this) this.classList.remove('show');
});

/* ---- Form Validation ---- */
function validateEmail(email) {
  return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);
}
function validatePhone(phone) {
  return /^[0-9]{7,15}$/.test(phone.replace(/[\s\-\+]/g, ''));
}
function showError(fieldId, msg) {
  const field = document.getElementById(fieldId);
  const err = document.getElementById(fieldId + '-err');
  if (field) field.style.borderColor = '#e74c3c';
  if (err) { err.textContent = msg; err.classList.add('show'); }
}
function clearError(fieldId) {
  const field = document.getElementById(fieldId);
  const err = document.getElementById(fieldId + '-err');
  if (field) field.style.borderColor = '';
  if (err) err.classList.remove('show');
}

/* Contact Form */
document.getElementById('contact-form')?.addEventListener('submit', function (e) {
  e.preventDefault();
  let valid = true;
  const name = document.getElementById('c-name').value.trim();
  const email = document.getElementById('c-email').value.trim();
  const phone = document.getElementById('c-phone').value.trim();
  const msg = document.getElementById('c-message').value.trim();

  if (!name || name.length < 2) { showError('c-name', 'Please enter your full name.'); valid = false; }
  else clearError('c-name');
  if (!validateEmail(email)) { showError('c-email', 'Please enter a valid email.'); valid = false; }
  else clearError('c-email');
  if (phone && !validatePhone(phone)) { showError('c-phone', 'Enter a valid phone number.'); valid = false; }
  else clearError('c-phone');
  if (!msg || msg.length < 10) { showError('c-message', 'Message must be at least 10 characters.'); valid = false; }
  else clearError('c-message');

  if (valid) {
    const btn = this.querySelector('button[type="submit"]');
    btn.innerHTML = '<i class="fas fa-check"></i> Sent!';
    btn.style.background = '#27ae60';
    setTimeout(() => {
      btn.innerHTML = 'Send Message <i class="fas fa-paper-plane"></i>';
      btn.style.background = '';
      this.reset();
    }, 3000);
  }
});

/* Hero Quick Booking Form */
/* Hero Quick Booking Form - Handled Dynamically in welcome.blade.php */
/* 
document.getElementById('quick-book-form')?.addEventListener('submit', function (e) {
  // ... (Removed conflicting static logic)
});
*/

/* ---- Set min date to today ---- */
const dateInputs = document.querySelectorAll('input[type="date"]');
const today = new Date().toISOString().split('T')[0];
dateInputs.forEach(d => d.setAttribute('min', today));

/* ---- Cab card selection ---- */
/* ---- Cab card selection - Handled Dynamically where needed ---- */
/*
document.querySelectorAll('.cab-card').forEach(card => {
  card.addEventListener('click', function () {
    // ...
  });
});
*/
