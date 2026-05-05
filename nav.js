// Fade-in on scroll
const observer = new IntersectionObserver(entries => {
  entries.forEach(e => { if(e.isIntersecting) e.target.classList.add('visible') });
}, {threshold: 0.08});
document.querySelectorAll('.fade-in').forEach(el => observer.observe(el));

// Mobile menu
function toggleMenu() {
  const nav = document.getElementById('navLinks');
  const open = nav.dataset.open === '1';
  if(open) {
    nav.removeAttribute('style');
    nav.dataset.open = '0';
  } else {
    Object.assign(nav.style, {
      display:'flex', flexDirection:'column', position:'absolute',
      top:'72px', left:'0', right:'0', background:'white',
      padding:'1.25rem 2rem', gap:'0.5rem',
      borderBottom:'1px solid #e2e8f0',
      boxShadow:'0 8px 32px rgba(30,58,138,0.1)'
    });
    nav.dataset.open = '1';
  }
}

// Close menu on link click
document.querySelectorAll('#navLinks a').forEach(a => {
  a.addEventListener('click', () => {
    const nav = document.getElementById('navLinks');
    if(window.innerWidth <= 768) { nav.removeAttribute('style'); nav.dataset.open = '0'; }
  });
});

// Contact form
const submitBtn = document.getElementById('submitBtn');
if(submitBtn) {
  submitBtn.addEventListener('click', function() {
    const name = document.getElementById('f-name')?.value.trim();
    const email = document.getElementById('f-email')?.value.trim();
    const msg = document.getElementById('f-msg')?.value.trim();
    if(name && email && msg) {
      this.textContent = '✓ Hvala! Javit ćemo se uskoro.';
      this.style.background = '#059669';
      setTimeout(() => { this.textContent = 'Pošaljite poruku'; this.style.background = ''; }, 4000);
    } else {
      this.textContent = '⚠ Ispunite sva polja';
      this.style.background = '#dc2626';
      setTimeout(() => { this.textContent = 'Pošaljite poruku'; this.style.background = ''; }, 2500);
    }
  });
}
