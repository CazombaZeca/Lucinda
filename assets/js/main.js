// Lucinda — interações (v2)
document.addEventListener('DOMContentLoaded', () => {

  // Header: sombra ao rolar
  const header = document.querySelector('.site-header');
  const onScroll = () => {
    if (window.scrollY > 8) header?.classList.add('scrolled');
    else header?.classList.remove('scrolled');
  };
  onScroll();
  window.addEventListener('scroll', onScroll, { passive: true });

  // Nav mobile (hamburguer)
  const toggle = document.querySelector('.nav-toggle');
  const navs   = document.querySelectorAll('.main-nav');
  toggle?.addEventListener('click', () => {
    toggle.classList.toggle('open');
    navs.forEach(n => n.classList.toggle('open'));
  });

  // Reveal on scroll
  const io = new IntersectionObserver((entries) => {
    entries.forEach(e => {
      if (e.isIntersecting) {
        e.target.classList.add('in');
        io.unobserve(e.target);
      }
    });
  }, { threshold: 0.12, rootMargin: '0px 0px -60px 0px' });

  document.querySelectorAll(
    '.product-card, .benefit, .cat-card, .test-card, .atelier .img-wrap, .atelier .text, .section-head, .hero-text, .hero-img, .frete-band .container > *, .insta .row a'
  ).forEach((el, i) => {
    el.classList.add('reveal');
    el.style.transitionDelay = `${Math.min(i * 40, 320)}ms`;
    io.observe(el);
  });

  // Qty +/- no PDP
  document.querySelectorAll('.qty').forEach(box => {
    const input = box.querySelector('input');
    box.querySelector('.minus')?.addEventListener('click', () => {
      input.value = Math.max(1, parseInt(input.value || '1') - 1);
    });
    box.querySelector('.plus')?.addEventListener('click', () => {
      input.value = parseInt(input.value || '1') + 1;
    });
  });
});
