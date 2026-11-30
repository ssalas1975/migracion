<?php 
/* Template Name: Página Home*/
get_header(); ?>
<main>
    <?php
        $titulo   = get_field('titulo');
        $fechas_del_evento = get_field('fechas_del_evento');
        $imagen_de_apertura = get_field('imagen_de_apertura');
        $video_de_apertura = get_field('video_de_apertura');
    ?>
	<!--HERO-->
	<div class="hero home">
		<div class="content">
            <?php if ($fechas_del_evento): ?>
			<p class="date"><?php echo esc_html($fechas_del_evento); ?></p>
            <?php endif; ?>
            <?php if ($titulo): ?>
			<h1><?php echo esc_html($titulo); ?></h1>
			<?php endif; ?>
		</div>
		<div class="fondo">
          <?php if ($video_de_apertura): ?>
             
              <?php  
              
              echo('<div class="full-bg">
                      <video-js id="myPlayerID" 
                        data-playlist-id=""
                        data-video-id="'.$video_de_apertura.'" 	  
                        data-account="85688294001" 
                        data-player="BydbEATWt" 
                        data-embed="default" 
                        data-application-id 
                        autoplay 
                        muted 
                        style="position: absolute; top: 0px; right: 0px; bottom: 0px; left: 0px; width: 100%; height: 100%; object-fit: cover;">
                        </video-js>
                    </div>
                  <script src="https://players.brightcove.net/85688294001/BydbEATWt_default/index.min.js"></script>');
                                          
              ?>
          <?php else : ?>
              <img src="<?php echo esc_url($imagen_de_apertura['url']); ?>" alt="San Sebastián Moda Festival" title="San Sebastián Moda Festival"> 
          <?php endif; ?>
		   




		</div>
	</div>
	<!--FIN HERO-->

	<!--HOME-->
	<div class="ssmf home">
		
				
    <!-- BOTON SUPLEMENTO -->
    <?php get_template_part('includes/bloque', 'boton-suplemento'); ?>
    <!-- FIN BOTON SUPLEMENTO -->
		
		<!--MIGAS-->
		<div class="breadcrumb">
			<p><a href="<?php echo home_url(); ?>">SSMF</a></p>
		</div>
		<!--FIN MIGAS-->
		
		<!--MODULO NOTICIAS-->
        <?php get_template_part('includes/bloque', 'noticias'); ?>
    
		<!--FIN MODULO NOTICIAS-->
		
		<!--MODULO GALERÍA-->
            <?php get_template_part('includes/bloque', 'galeria'); ?>
		<!--FIN MODULO GALERÍA-->
		
		
		
	</div>
	<!--FIN HOME-->



    <?php //if (have_posts()) : while (have_posts()) : the_post(); ?>
        <!-- <h2><a href="<?php //the_permalink(); ?>"><?php //the_title(); ?></a></h2> -->
        <?php //the_excerpt(); ?>
    <?php //endwhile; else: ?>
        <!-- <p>No hay contenido disponible.</p> -->
    <?php //endif; ?>

<script>
    /*--GALERÍA--*/		
		
(() => {
  const IMAGES = (typeof GALERIA_DATA !== 'undefined' && Array.isArray(GALERIA_DATA.images)) 
  ? GALERIA_DATA.images.slice().reverse()
  : [];

  const grid = document.getElementById('grid');
  const overlay = document.getElementById('lightbox');
  const lbImg = document.getElementById('lightboxImg');
  const btnPrev = document.getElementById('navPrev');
  const btnNext = document.getElementById('navNext');
  const btnClose = document.getElementById('closeLightbox');

  /* Render dinámico: figures sin <a> */
  const figures = IMAGES.map(item => {
    const fig = document.createElement('figure');
    const img = document.createElement('img');
    img.decoding='async'; img.loading='lazy';
    img.src=item.src; img.alt=item.alt || 'Foto de la galería';
    fig.appendChild(img);

    const open = ()=> openLightboxByElement(fig);
    fig.addEventListener('click', open, {passive:true});
    fig.tabIndex=0;
    fig.addEventListener('keydown',(e)=>{ if(e.key==='Enter'||e.key===' '){ e.preventDefault(); open(); }});

    return fig;
  });
  grid.append(...figures);

  /* Orden visual y navegación */
  let visualOrder=[], currentIndex=-1;

  function computeVisualOrder(){
    const eps=2;
    visualOrder=Array.from(grid.querySelectorAll('figure'))
      .map(el=>{ const r=el.getBoundingClientRect(); return {el, top:Math.round(r.top+window.scrollY), left:Math.round(r.left+window.scrollX)}; })
      .sort((a,b)=> Math.abs(a.top-b.top)>eps? a.top-b.top : a.left-b.left)
      .map(x=>x.el);
    if(overlay.classList.contains('open') && currentIndex>=0){
      const el=visualOrder.find(x=>x.querySelector('img')?.src===lbImg.src);
      if(el) currentIndex=visualOrder.indexOf(el);
      updateArrows();
    }
  }
  function showAt(idx){
    if(!visualOrder.length) return;
    currentIndex=Math.max(0,Math.min(idx,visualOrder.length-1));
    const img=visualOrder[currentIndex].querySelector('img');
    if(img) lbImg.src=img.currentSrc||img.src;
    updateArrows();
  }
  function next(){ if(currentIndex<visualOrder.length-1) showAt(currentIndex+1); }
  function prev(){ if(currentIndex>0) showAt(currentIndex-1); }
  function updateArrows(){
    btnPrev.toggleAttribute('disabled', currentIndex<=0);
    btnNext.toggleAttribute('disabled', currentIndex>=visualOrder.length-1);
  }

  function openLightboxByElement(el){
    computeVisualOrder();
    const idx=visualOrder.indexOf(el);
    if(idx===-1) return;
    showAt(idx);
    overlay.classList.add('open');
    overlay.hidden=false;
    document.body.style.overflow='hidden';
  }
  function closeLightbox(){
    overlay.classList.remove('open');
    overlay.hidden=true;
    document.body.style.overflow='';
    currentIndex=-1;
  }

  btnPrev.addEventListener('click', prev);
  btnNext.addEventListener('click', next);
  btnClose.addEventListener('click', closeLightbox);
  overlay.addEventListener('click',(e)=>{ if(e.target===overlay) closeLightbox(); });
  document.addEventListener('keydown',(e)=>{
    if(!overlay.classList.contains('open')) return;
    if(e.key==='Escape') closeLightbox();
    if(e.key==='ArrowRight') next();
    if(e.key==='ArrowLeft') prev();
  });

  /* Swipe */
  let startX=0,startY=0,swiping=false;
  overlay.addEventListener('touchstart',e=>{
    if(!overlay.classList.contains('open')) return;
    const t=e.touches[0]; startX=t.clientX; startY=t.clientY; swiping=false;
    lbImg.style.transition='transform .15s ease';
  },{passive:true});
  overlay.addEventListener('touchmove',e=>{
    if(!overlay.classList.contains('open')) return;
    const t=e.touches[0],dx=t.clientX-startX,dy=t.clientY-startY;
    if(!swiping && Math.abs(dx)>10 && Math.abs(dx)>Math.abs(dy)) swiping=true;
    if(swiping){ e.preventDefault(); lbImg.style.transform=`translateX(${dx}px)`; }
  },{passive:false});
  overlay.addEventListener('touchend',e=>{
    if(!overlay.classList.contains('open')) return;
    if(!swiping){ lbImg.style.transform=''; return; }
    const dx=e.changedTouches[0].clientX-startX,thr=60;
    if(Math.abs(dx)>thr){ if(dx<0) next(); else prev(); }
    lbImg.style.transform='';
    swiping=false;
  },{passive:true});

  window.addEventListener('resize', computeVisualOrder);
  computeVisualOrder();
})();
</script>
    


</main>
<?php get_footer(); ?>