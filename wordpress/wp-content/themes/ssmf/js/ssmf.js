(() => {
  const root = document.querySelector('.ponencias');
  if (!root) return;

  /** Utilidad: devuelve los nodos “panel” que se abren/cierran en un <article> */
  const getPanels = (art) => {
    const info = art.querySelector('.info');
    if (!info) return [];
    const panels = Array.from(info.children).filter(n => !(n.matches('h3')));
    const colaborador = art.querySelector('.colaborador');
    if (colaborador) panels.push(colaborador);
    return panels;
  };

  /** Accesibilidad: marca artículos como botones colapsables en mobile */
  const setInteractiveA11y = (art, enable) => {
    if (enable){
      art.setAttribute('role','button');
      art.setAttribute('tabindex','0');
      art.setAttribute('aria-expanded', art.classList.contains('active') ? 'true' : 'false');
    } else {
      art.removeAttribute('role');
      art.removeAttribute('tabindex');
      art.removeAttribute('aria-expanded');
      art.removeAttribute('aria-disabled');
    }
  };

  /** Medir y fijar altura exacta para animación */
  const setHeights = (art, open) => {
    const prefersReduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    const panels = getPanels(art);
    panels.forEach(el => {
      // Reset para medir correctamente
      el.style.transition = 'none';
      if (open){
        // Preparar: altura automática para medir
        el.style.height = 'auto';
        const h = el.scrollHeight;
        // Colocar altura colapsada a 0 -> forzar reflow -> expandir
        el.style.height = '0px';
        // Guardar paddings/margins originales (primer cálculo)
        if (!el.dataset._padSet){
          const cs = getComputedStyle(el);
          el.dataset._pt = "5px";
          el.dataset._pb = "5px";
          el.dataset._mt = "5px";
          el.dataset._mb = "5px";
          el.dataset._padSet = '1';
        }
        // Reflow
        void el.offsetHeight;
        // Aplicar transición si no se reduce movimiento
        if (!prefersReduced) el.style.transition = 'height 240ms ease';
        // Mostrar contenido real
        el.style.paddingTop = el.dataset._pt || '';
        el.style.paddingBottom = el.dataset._pb || '';
        el.style.marginTop = el.dataset._mt || '';
        el.style.marginBottom = el.dataset._mb || '';
        el.style.height = h + 'px';
        // Al terminar, dejar auto para layouts fluidos
        const onEnd = (ev) => {
          if (ev.propertyName === 'height'){
            el.style.transition = 'none';
            el.style.height = 'auto';
            el.removeEventListener('transitionend', onEnd);
            // limpiar transition para futuras animaciones
            void el.offsetHeight; // reflow
            el.style.transition = '';
          }
        };
        el.addEventListener('transitionend', onEnd);
        if (prefersReduced){ el.style.height = 'auto'; }
      } else {
        // Cerrar: si está en auto, primero fijar a su altura actual
        const currentH = el.offsetHeight;
        el.style.height = currentH + 'px';
        // Forzar reflow
        void el.offsetHeight;
        // Aplicar transición si procede
        if (!prefersReduced) el.style.transition = 'height 240ms ease';
        // Colapsar
        el.style.height = '0px';
        // Ocultar rellenos/márgenes para que quede compacto
        el.style.paddingTop = '0';
       el.style.paddingBottom = '0';
        el.style.marginTop = '0';
        el.style.marginBottom = '0';
        if (prefersReduced){
          el.style.transition = 'none';
        }
      }
    });
  };

  /** Abre una tarjeta y cierra las demás (modo estricto) */
  const openStrict = (art) => {
    const all = Array.from(root.querySelectorAll(':scope > article'));
    all.forEach(a => {
      const isTarget = a === art;
      const wasOpen = a.classList.contains('active');
      if (isTarget && !wasOpen){
        a.classList.add('active');
        a.setAttribute('aria-expanded','true');
        setHeights(a, true);
      } else if (!isTarget && wasOpen){
        a.classList.remove('active');
        a.setAttribute('aria-expanded','false');
        setHeights(a, false);
      }
    });
  };

  /** Toggle individual (usado por teclado/ratón en mobile) */
  const toggleArticle = (art) => {
    const isOpen = art.classList.contains('active');
    if (isOpen){
      art.classList.remove('active');
      art.setAttribute('aria-expanded','false');
      setHeights(art, false);
    } else {
      openStrict(art);
    }
  };

  /** Control responsive: activa acordeón en mobile, muestra todo en desktop */
  const mql = window.matchMedia('(max-width: 768px)');
  const setupMode = () => {
    const articles = Array.from(root.querySelectorAll(':scope > article'));
    if (mql.matches){
      // MOBILE: acordeón
      articles.forEach((art, idx) => {
        art.dataset._index = String(idx);
        setInteractiveA11y(art, true);
        // Garantiza estado colapsado
        if (!art.classList.contains('active')){
          const panels = getPanels(art);
          panels.forEach(el => {
            el.style.height = '0px';
            el.style.paddingTop = '0';
            el.style.paddingBottom = '0';
            el.style.marginTop = '0';
            el.style.marginBottom = '0';
          });
        }
      });
      // Delegación de eventos (click/teclado)
      if (!root.dataset._bound){
        root.addEventListener('click', (ev) => {
          // El trigger es el área “cabecera”: .hora, h3, h4, o el propio <article>
          const art = ev.target.closest('article');
          if (!art || !root.contains(art)) return;
          // Si se hace click en enlaces o controles dentro del contenido expandido, no togglear
          const withinContent = ev.target.closest('.ponentes, .colaborador, .info p, .info h4');
          if (withinContent && art.classList.contains('active')) return;
          toggleArticle(art);
        });
        root.addEventListener('keydown', (ev) => {
          const art = ev.target.closest('article');
          if (!art || !mql.matches) return;
          // Activación con Enter/Espacio
          if (ev.key === 'Enter' || ev.key === ' '){
            ev.preventDefault();
            toggleArticle(art);
          }
          // Navegación con flechas (arriba/abajo) entre artículos
          if (ev.key === 'ArrowDown' || ev.key === 'ArrowUp'){
            ev.preventDefault();
            const arts = Array.from(root.querySelectorAll(':scope > article'));
            const i = arts.indexOf(art);
            const next = (ev.key === 'ArrowDown') ? arts[i+1] : arts[i-1];
            if (next){ next.focus(); }
          }
        });
        root.dataset._bound = '1';
      }
    } else {
      // DESKTOP: mostrar todo y quitar a11y de botón
      const articles = Array.from(root.querySelectorAll(':scope > article'));
      articles.forEach(art => {
        art.classList.remove('active');
        setInteractiveA11y(art, false);
        // Limpiar estilos inline en panels
        getPanels(art).forEach(el => {
          el.style.height = '';
          el.style.paddingTop = '';
          el.style.paddingBottom = '';
          el.style.marginTop = '';
          el.style.marginBottom = '';
          el.style.transition = '';
        });
      });
    }
  };

  // Recalcular al cambiar el breakpoint
  mql.addEventListener ? mql.addEventListener('change', setupMode) : mql.addListener(setupMode);

  // Ajuste por imágenes: si cargan tras abrir, recalculamos alturas
  const attachImgHandlers = (scope) => {
    scope.querySelectorAll('img').forEach(img => {
      if (img.dataset._accHandled) return;
      img.dataset._accHandled = '1';
      img.addEventListener('load', () => {
        const art = img.closest('article.active');
        if (!art) return;
        setHeights(art, true);
      });
    });
  };
  attachImgHandlers(root);
  const mo = new MutationObserver(muts => {
    muts.forEach(m => {
      m.addedNodes && m.addedNodes.forEach(n => {
        if (n.nodeType === 1){
          if (n.matches('img')) attachImgHandlers(root);
          else attachImgHandlers(n);
        }
      });
    });
  });
  mo.observe(root, { childList: true, subtree: true });

  // Inicializar
  setupMode();
})();
		
		
		
  // MENU
		const isDesktop = () => window.matchMedia('(min-width:768px)').matches;
    const siteNav   = document.querySelector('.navigation.site-nav');
    const navToggle = document.getElementById('nav-toggle');
    const topSubs   = siteNav.querySelectorAll('.has-sub');
    const closeBtn  = siteNav.querySelector('.close-btn');
    const mql       = window.matchMedia('(min-width:768px)');

    const closeAllSubs = () => topSubs.forEach(li => li.classList.remove('open'));
    const setNavOffset = () => {
      const h = siteNav.offsetHeight || 0;
      document.documentElement.style.setProperty('--nav-offset', h + 'px');
    };

    // Acordeón móvil
    topSubs.forEach(li=>{
      const trigger = li.querySelector(':scope > a');
      trigger.addEventListener('click',(e)=>{
        if (isDesktop()) return;
        e.preventDefault();
        const was = li.classList.contains('open');
        closeAllSubs();
        if (!was) li.classList.add('open');
      });
    });

    // Desktop: abrir/cerrar submenús
    topSubs.forEach(li=>{
      const trigger = li.querySelector(':scope > a');
      trigger.addEventListener('click',(e)=>{
        if (!isDesktop()) return;
        e.preventDefault();
        const was = li.classList.contains('open');
        closeAllSubs();
        if (!was) li.classList.add('open');
      });
    });

    // Cerrar al hacer clic fuera (solo desktop)
    document.addEventListener('click',(e)=>{
      if (!isDesktop()) return;
      if (!siteNav.contains(e.target)) closeAllSubs();
    });

    // Esc para cerrar panel y submenús
    document.addEventListener('keydown',(e)=>{
      if (e.key === 'Escape'){
        closeAllSubs();
        if (navToggle) navToggle.checked = false;
      }
    });

    // Cerrar panel en enlaces hoja
    siteNav.querySelectorAll('.nav li:not(.has-sub) > a, .nav .submenu a').forEach(a=>{
      a.addEventListener('click',()=>{
        if (navToggle) navToggle.checked = false;
        closeAllSubs();
      });
    });

    // Aspa móvil
    if (closeBtn){
      closeBtn.addEventListener('click',()=>{
        if (navToggle) navToggle.checked = false;
        closeAllSubs();
      });
    }

    // Sincronizar estados
    if (navToggle){
      navToggle.addEventListener('change', ()=>{ closeAllSubs(); });
    }
    mql.addEventListener('change', ()=>{
      closeAllSubs();
      if (isDesktop() && navToggle) navToggle.checked = false;
      setNavOffset();
    });

    const recalcular=()=>{ setNavOffset(); if (!isDesktop()) closeAllSubs(); };
    window.addEventListener('load',recalcular);
    window.addEventListener('resize',recalcular);
    document.addEventListener('DOMContentLoaded',recalcular);

    const logo = siteNav.querySelector('.logo');
    if (logo && !logo.complete){ logo.addEventListener('load', setNavOffset, { once:true }); }

// Opacidad en nav
window.addEventListener('scroll', () => {
  const navbar = document.querySelector('.navigation');
  if (window.scrollY > 210) {
    navbar.classList.add('scrolled');
  } else {
    navbar.classList.remove('scrolled');
  }
});
