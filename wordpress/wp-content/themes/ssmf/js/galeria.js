	/*--GALERIA--*/
	
(() => {
  /************** CONFIG **************/
  const IMAGES = (typeof GALERIA_DATA !== 'undefined' && Array.isArray(GALERIA_DATA.images)) 
    ? GALERIA_DATA.images 
    : [];

  // const IMAGES = (typeof GALERIA_DATA !== 'undefined' && Array.isArray(GALERIA_DATA.images)) 
  // ? GALERIA_DATA.images.slice().reverse()
  // : [];  

  const BATCH_SIZE = 12;

  let cursor = 0, isLoading = false;

  const grid = document.getElementById('grid');
  const loadBtn = document.getElementById('loadMoreBtn');
  const controls = document.getElementById('controls');
  const loadingEl = document.getElementById('loading');
  const sentry = document.getElementById('sentry');

  const lightbox = document.getElementById('lightbox');
  const lightboxImg = document.getElementById('lightboxImg');
  const closeLightboxBtn = document.getElementById('closeLightbox');
  const navPrev = document.getElementById('navPrev');
  const navNext = document.getElementById('navNext');

  /* Orden visual actual (figures ordenados por top/left) */
  let visualOrder = [];
  /* Índice dentro de visualOrder de la imagen abierta */
  let currentIndex = -1;

  /************** MASONRY: alturas finas y spans **************/
  function exactTargetHeight(img, item){
    const w = item.clientWidth || img.getBoundingClientRect().width || 0;
    if (!w || !img.naturalWidth) return Math.round(img.getBoundingClientRect().height || 0);
    return Math.round(w * (img.naturalHeight / img.naturalWidth));
  }
  function setSpan(item){
    const img = item.querySelector('img'); if (!img) return;
    const targetH = exactTargetHeight(img, item);    // altura entera por ratio natural
    item.style.height = targetH + 'px';              // bloquea altura → sin huecos
    const row = 1, gap = 1;
    const span = Math.round((targetH + gap) / (row + gap));
    item.style.gridRowEnd = `span ${Math.max(span,1)}`;
  }

  /* Recalculo debounced para redimensionado fino */
  let ro;
  let resizeT = null;
  function scheduleRelayout(){
    cancelAnimationFrame(resizeT);
    resizeT = requestAnimationFrame(() => {
      const items = grid.querySelectorAll('.item');
      items.forEach(setSpan);
      computeVisualOrder();
      updateArrowsState();
    });
  }

  /************** ORDEN VISUAL (izda→dcha, arriba→abajo) **************/
  function computeVisualOrder(){
    const items = Array.from(grid.querySelectorAll('.item'));
    const eps = 2; // tolerancia px
    visualOrder = items
      .map(el => {
        const r = el.getBoundingClientRect();
        return { el, top: Math.round(r.top + window.scrollY), left: Math.round(r.left + window.scrollX) };
      })
      .sort((a,b)=>{
        if (Math.abs(a.top - b.top) > eps) return a.top - b.top;
        return a.left - b.left;
      })
      .map(x => x.el);
    // Si el lightbox está abierto, mantenemos la misma foto seleccionada por referencia
    if (lightbox.classList.contains('open') && currentIndex >= 0){
      const el = visualOrder.find(x => (x.querySelector('img').src === lightboxImg.src));
      if (el) currentIndex = visualOrder.indexOf(el);
    }
  }

  /************** RENDER **************/
  function createItem(src){
    const fig = document.createElement('figure');
    fig.className = 'item';
    fig.tabIndex = 0;

    const img = document.createElement('img');
    img.alt = 'Foto de la galería';
    img.decoding = 'async';
    img.loading = 'lazy';
    img.src = src;

    img.addEventListener('load', () => {
      // Doble rAF para asegurar layout antes de medir
      requestAnimationFrame(() => requestAnimationFrame(() => {
        setSpan(fig);
      }));
    }, {once:true});
    // Fallback por si ya está cacheada
    requestAnimationFrame(() => setSpan(fig));

    const open = () => openLightboxByElement(fig);
    img.addEventListener('click', open, {passive:true});
    fig.addEventListener('click', open, {passive:true});
    fig.addEventListener('keydown', (e) => {
      if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); open(); }
    });

    fig.appendChild(img);
    return fig;
  }

  async function loadBatch(){
    if (isLoading) return;
    if (cursor >= IMAGES.length){
      controls?.remove();
      observer && observer.disconnect();
      return;
    }
    isLoading = true;
    grid.setAttribute('aria-busy','true');
    loadingEl.style.display = 'inline-block';
    loadBtn.disabled = true;

    await new Promise(r => setTimeout(r, 60)); // mock latencia

    const slice = IMAGES.slice(cursor, cursor + BATCH_SIZE);
    const frag = document.createDocumentFragment();
    slice.forEach(src => frag.appendChild(createItem(src)));
    grid.appendChild(frag);
    cursor += slice.length;

    // Ajuste final de spans del lote y orden visual
    requestAnimationFrame(() => {
      const nuevos = Array.from(grid.querySelectorAll('.item')).slice(-slice.length);
      nuevos.forEach(setSpan);
      computeVisualOrder();
      updateArrowsState();
    });

    loadingEl.style.display = 'none';
    grid.setAttribute('aria-busy','false');
    isLoading = false;

    if (cursor >= IMAGES.length){
      controls?.remove();
      observer && observer.disconnect();
    } else {
      loadBtn.disabled = false;
    }
  }

  /************** LIGHTBOX + NAV (teclado, flechas, swipe) **************/
  function showAt(idx){
    if (!visualOrder.length) return;
    currentIndex = Math.max(0, Math.min(idx, visualOrder.length - 1));
    const el = visualOrder[currentIndex];
    const img = el.querySelector('img');
    lightboxImg.src = img.currentSrc || img.src;
    updateArrowsState();
  }
  function next(){ if (currentIndex < visualOrder.length - 1) showAt(currentIndex + 1); else bounce('left'); }
  function prev(){ if (currentIndex > 0) showAt(currentIndex - 1); else bounce('right'); }
  function updateArrowsState(){
    const atStart = currentIndex <= 0;
    const atEnd   = currentIndex >= visualOrder.length - 1;
    navPrev.toggleAttribute('disabled', atStart);
    navNext.toggleAttribute('disabled', atEnd);
  }
  function bounce(side){
    lightboxImg.style.transition = 'transform .12s ease';
    const dx = side === 'left' ? -40 : 40;
    lightboxImg.style.transform = `translateX(${dx}px)`;
    setTimeout(()=>{ lightboxImg.style.transform=''; }, 120);
  }

  function openLightboxByElement(el){
    computeVisualOrder();
    const idx = visualOrder.indexOf(el);
    if (idx === -1) return;
    showAt(idx);
    lightbox.classList.add('open');
    lightbox.hidden = false;
    document.body.style.overflow = 'hidden';
    navPrev.focus(); // foco en una flecha para accesibilidad
  }
  function closeLightbox(){
    lightbox.classList.remove('open');
    lightbox.hidden = true;
    document.body.style.overflow = '';
    currentIndex = -1;
  }

  // Botones flecha y cerrar
  navPrev.addEventListener('click', prev);
  navNext.addEventListener('click', next);
  closeLightboxBtn.addEventListener('click', closeLightbox);

  // Cerrar al hacer click fuera de la imagen/controles
  lightbox.addEventListener('click', (e) => {
    const insideControls = e.target === lightboxImg || e.target === navPrev || e.target === navNext || e.target === closeLightboxBtn;
    if (!insideControls && e.target === lightbox) closeLightbox();
  });

  // Teclado
  document.addEventListener('keydown', (e) => {
    if (!lightbox.classList.contains('open')) return;
    if (e.key === 'Escape') closeLightbox();
    if (e.key === 'ArrowRight') next();
    if (e.key === 'ArrowLeft')  prev();
  });

  // Swipe móvil
  let startX=0, startY=0, swiping=false;
  lightbox.addEventListener('touchstart', (e)=>{
    const t=e.touches[0]; startX=t.clientX; startY=t.clientY; swiping=false;
    lightboxImg.style.transition='transform .15s ease';
  }, {passive:true});
  lightbox.addEventListener('touchmove', (e)=>{
    const t=e.touches[0], dx=t.clientX-startX, dy=t.clientY-startY;
    if(!swiping && Math.abs(dx)>10 && Math.abs(dx)>Math.abs(dy)) swiping=true;
    if(swiping){ e.preventDefault(); lightboxImg.style.transform=`translateX(${dx}px)`; }
  }, {passive:false});
  lightbox.addEventListener('touchend', (e)=>{
    if(!swiping){ lightboxImg.style.transform=''; return; }
    const dx=e.changedTouches[0].clientX-startX;
    const thr=60;
    if(Math.abs(dx)>thr){
      const goNext = dx < 0;
      lightboxImg.style.transform = `translateX(${goNext?-120:120}px)`;
      setTimeout(()=>{
        if(goNext) next(); else prev();
        lightboxImg.style.transition='none';
        lightboxImg.style.transform=`translateX(${goNext?120:-120}px)`;
        requestAnimationFrame(()=>{ requestAnimationFrame(()=>{
          lightboxImg.style.transition='transform .22s ease'; lightboxImg.style.transform='';
        });});
      },90);
    }else{
      lightboxImg.style.transform='';
    }
    swiping=false;
  }, {passive:true});

  /************** OBSERVERS **************/
  const observer = new IntersectionObserver(es=>{
    if(es[0].isIntersecting && !isLoading) loadBatch();
  },{root:null, rootMargin:'600px', threshold:0});
  document.getElementById('loadMoreBtn').addEventListener('click', loadBatch);

  // ResizeObserver para relayout fino durante cambios de tamaño
  ro = new ResizeObserver(() => scheduleRelayout());
  ro.observe(grid);

  // Primera carga + observar sentinela
  loadBatch().then(()=> observer.observe(sentry));
})();
