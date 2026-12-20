// Revela elementos ao rolar a página
const io = new IntersectionObserver((entries) => {
  entries.forEach((e) => {
    if (e.isIntersecting) { e.target.classList.add('in'); io.unobserve(e.target); }
  });
}, { threshold: 0.15 });
document.querySelectorAll('.reveal').forEach((el) => io.observe(el));

// Paralaxe leve nos posts do topo
const reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
const posts = document.querySelectorAll('.stack .post');
if (!reduce) {
  window.addEventListener('scroll', () => {
    const y = window.scrollY;
    posts.forEach((p) => {
      p.style.setProperty('--py', (y * parseFloat(p.dataset.speed)) + 'px');
    });
  }, { passive: true });
}
