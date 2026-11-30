	/*--GALERIA--*/
	
/* Galería Home - Lightbox básico */
(() => {
  const grid = document.getElementById('grid');
  const lightbox = document.getElementById('lightbox');
  const lightboxImg = document.getElementById('lightboxImg');
  const closeBtn = document.getElementById('closeLightbox');
  const navPrev = document.getElementById('navPrev');
  const navNext = document.getElementById('navNext');

  if (!grid || !lightbox) return;

  const items = Array.from(grid.querySelectorAll('figure.item'));
  let currentIndex = -1;

  function showAt(idx) {
    if (idx < 0 || idx >= items.length) return;
    currentIndex = idx;
    const img = items[idx].querySelector('img');
    lightboxImg.src = img.currentSrc || img.src;
    lightbox.classList.add('open');
    lightbox.hidden = false;
    document.body.style.overflow = 'hidden';
    updateArrows();
  }

  function closeLightbox() {
    lightbox.classList.remove('open');
    lightbox.hidden = true;
    document.body.style.overflow = '';
    currentIndex = -1;
  }

  function next() {
    if (currentIndex < items.length - 1) showAt(currentIndex + 1);
  }
  function prev() {
    if (currentIndex > 0) showAt(currentIndex - 1);
  }

  function updateArrows() {
    navPrev.toggleAttribute('disabled', currentIndex <= 0);
    navNext.toggleAttribute('disabled', currentIndex >= items.length - 1);
  }

  // Eventos
  items.forEach((fig, idx) => {
    fig.addEventListener('click', () => showAt(idx));
    fig.addEventListener('keydown', (e) => {
      if (e.key === 'Enter' || e.key === ' ') { 
        e.preventDefault(); 
        showAt(idx); 
      }
    });
  });

  closeBtn.addEventListener('click', closeLightbox);
  navPrev.addEventListener('click', prev);
  navNext.addEventListener('click', next);

  lightbox.addEventListener('click', (e) => {
    if (e.target === lightbox) closeLightbox();
  });

  document.addEventListener('keydown', (e) => {
    if (!lightbox.classList.contains('open')) return;
    if (e.key === 'Escape') closeLightbox();
    if (e.key === 'ArrowRight') next();
    if (e.key === 'ArrowLeft')  prev();
  });
})();
