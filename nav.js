// Scroll-aware nav (transparent over hero, solid when scrolled)
const nav = document.querySelector('nav');
function updateNav() {
  if (window.scrollY > 60) {
    nav.classList.remove('nav-transparent');
    nav.classList.add('nav-solid');
  } else {
    nav.classList.add('nav-transparent');
    nav.classList.remove('nav-solid');
  }
}
if (document.querySelector('.hero')) {
  nav.classList.add('nav-transparent');
  window.addEventListener('scroll', updateNav, { passive: true });
  updateNav();
} else {
  nav.classList.add('nav-solid');
}

// Mobile menu
function toggleMenu() {
  document.getElementById('navLinks').classList.toggle('open');
}
document.querySelectorAll('#navLinks a').forEach(a => {
  a.addEventListener('click', () => {
    if (window.innerWidth <= 768) document.getElementById('navLinks').classList.remove('open');
  });
});

// Fade-in / fade-left / fade-right on scroll
const fadeObserver = new IntersectionObserver((entries) => {
  entries.forEach(e => { if (e.isIntersecting) { e.target.classList.add('visible'); fadeObserver.unobserve(e.target); } });
}, { threshold: 0.12 });
document.querySelectorAll('.fade-in, .fade-left, .fade-right').forEach(el => fadeObserver.observe(el));

// Animated counters
function animateCounter(el) {
  const target = parseInt(el.dataset.target);
  const suffix = el.dataset.suffix || '';
  const duration = 1800;
  const start = performance.now();
  function step(now) {
    const progress = Math.min((now - start) / duration, 1);
    const eased = 1 - Math.pow(1 - progress, 3);
    el.textContent = Math.round(eased * target) + suffix;
    if (progress < 1) requestAnimationFrame(step);
  }
  requestAnimationFrame(step);
}
const counterObserver = new IntersectionObserver((entries) => {
  entries.forEach(e => { if (e.isIntersecting) { animateCounter(e.target); counterObserver.unobserve(e.target); } });
}, { threshold: 0.5 });
document.querySelectorAll('[data-target]').forEach(el => counterObserver.observe(el));

// Contact form
const form = document.getElementById('contactForm');
if (form) {
  form.addEventListener('submit', function(e) {
    e.preventDefault();
    const name = document.getElementById('name')?.value.trim();
    const email = document.getElementById('email')?.value.trim();
    const msg = document.getElementById('message')?.value.trim();
    const msgEl = document.getElementById('formMsg');
    if (!name || !email || !msg) {
      msgEl.style.cssText = 'display:block;background:#fef2f2;color:#991b1b;border:1px solid #fecaca;border-radius:8px;padding:0.875rem 1rem;font-size:0.875rem;margin-top:1rem';
      msgEl.textContent = 'Molimo ispunite sva obavezna polja.';
      return;
    }
    msgEl.style.cssText = 'display:block;background:#f0fdf4;color:#166534;border:1px solid #bbf7d0;border-radius:8px;padding:0.875rem 1rem;font-size:0.875rem;margin-top:1rem';
    msgEl.textContent = 'Hvala! Vaša poruka je primljena. Javit ćemo se u roku 24h.';
    form.reset();
  });
}
