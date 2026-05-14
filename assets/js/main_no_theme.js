// Premium UI enhancements: scroll reveal + gallery interactions

(function(){
  // Dark mode toggle was removed previously; keep this file theme-agnostic.
  // (Intentionally no light/dark switching.)

  // Scroll reveal

  const els = document.querySelectorAll('.fade-in');

  const io = new IntersectionObserver((entries)=>{
    entries.forEach(ent=>{
      if(ent.isIntersecting){
        ent.target.classList.add('is-visible');
        io.unobserve(ent.target);
      }
    })
  }, { threshold: 0.12 });

  els.forEach(el=>io.observe(el));

  // Product gallery thumb click (if present)
  document.addEventListener('click', (e)=>{
    const t = e.target.closest('[data-thumb]');
    if(!t) return;
    const src = t.getAttribute('data-thumb');
    const main = document.querySelector('[data-main-image]');
    if(main && src){ main.setAttribute('src', src); }
    const thumbs = document.querySelectorAll('[data-thumb]');
    thumbs.forEach(x=>x.style.outline='none');
    t.style.outline='2px solid rgba(255,255,255,.65)';
  })
})();

