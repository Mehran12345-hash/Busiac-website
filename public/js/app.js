
document.addEventListener('DOMContentLoaded', () => {
  const loader = document.querySelector('.loader');
  window.addEventListener('load', () => setTimeout(() => loader?.classList.add('done'), 350));
  if (window.lucide) window.lucide.createIcons();

  const header = document.querySelector('.site-header');
  const topBtn = document.querySelector('.to-top');
  const onScroll = () => {
    header?.classList.toggle('scrolled', window.scrollY > 25);
    topBtn?.classList.toggle('visible', window.scrollY > 500);
  };
  onScroll(); window.addEventListener('scroll', onScroll, { passive: true });
  topBtn?.addEventListener('click', () => window.scrollTo({ top: 0, behavior: 'smooth' }));

  const toggle = document.querySelector('.menu-toggle');
  const nav = document.querySelector('.main-nav');
  toggle?.addEventListener('click', () => {
    const open = nav.classList.toggle('open');
    toggle.setAttribute('aria-expanded', String(open));
    toggle.setAttribute('aria-label', open ? 'Close menu' : 'Open menu');
  });
  nav?.querySelectorAll('a').forEach(a => a.addEventListener('click', () => nav.classList.remove('open')));

  const reveal = document.querySelectorAll('.reveal');
  if ('IntersectionObserver' in window) {
    const observer = new IntersectionObserver(entries => entries.forEach(entry => {
      if (entry.isIntersecting) { entry.target.classList.add('in-view'); observer.unobserve(entry.target); }
    }), { threshold: .12 });
    reveal.forEach(el => observer.observe(el));
  } else reveal.forEach(el => el.classList.add('in-view'));

  if (window.gsap && window.ScrollTrigger && !window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
    gsap.registerPlugin(ScrollTrigger);
    gsap.from('.hero-copy > *', { y: 22, opacity: 0, duration: .8, stagger: .12, ease: 'power3.out', delay: .15 });
    gsap.from('.hero-art > *', { scale: .92, opacity: 0, duration: 1, stagger: .12, ease: 'power2.out', delay: .35 });
  }

  document.querySelectorAll('.demo-form').forEach(form => form.addEventListener('submit', e => {
    e.preventDefault();
    if (!form.reportValidity()) return;
    const success = form.querySelector('.form-success');
    if (success) success.hidden = false;
    form.querySelectorAll('button[type="submit"]').forEach(b => b.disabled = true);
  }));

  const steps = [...document.querySelectorAll('.form-step')];
  if (steps.length) {
    let current = 0;
    const fill = document.querySelector('.progress-fill');
    const stepNo = document.querySelector('.step-current');
    const showStep = n => {
      current = n; steps.forEach((s,i) => s.classList.toggle('active', i === current));
      if (fill) fill.style.width = `${(current + 1) / steps.length * 100}%`;
      if (stepNo) stepNo.textContent = String(current + 1).padStart(2, '0');
    };
    document.querySelectorAll('.next-step').forEach(btn => btn.addEventListener('click', () => {
      const active = steps[current];
      const fields = [...active.querySelectorAll('input,select,textarea')];
      if (fields.some(f => !f.reportValidity())) return;
      showStep(Math.min(current + 1, steps.length - 1));
    }));
    document.querySelectorAll('.prev-step').forEach(btn => btn.addEventListener('click', () => showStep(Math.max(0, current - 1))));
  }

  const search = document.getElementById('blogSearch');
  search?.addEventListener('input', () => {
    const q = search.value.toLowerCase().trim();
    let shown = 0;
    document.querySelectorAll('.searchable-card').forEach(card => {
      const match = (card.dataset.search || '').includes(q);
      card.hidden = !match; if (match) shown++;
    });
    const empty = document.querySelector('.empty-search');
    if (empty) empty.hidden = shown !== 0;
  });
});
