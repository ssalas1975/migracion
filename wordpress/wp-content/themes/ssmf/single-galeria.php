<?php get_header(); ?>
<main>

    <?php while (have_posts()) : the_post(); ?>
	<!--JORNADAS-->
	<div class="ssmf galeria">
        <!-- BOTON SUPLEMENTO -->
        <?php get_template_part('includes/bloque', 'boton-suplemento'); ?>
        <!-- FIN BOTON SUPLEMENTO -->
		
		<!--MIGAS-->
		<div class="breadcrumb">
			<p><a href="<?php echo home_url(); ?>">SSMF</a> - GALERÍA</p>
		</div>
		<!--FIN MIGAS-->

        <div class="listado">
            <h1><?php the_title(); ?></h1>

            <main id="app">
                <section id="grid" class="grid" aria-live="polite" aria-busy="false"></section>

                <div class="controls" id="controls">
                    <button id="loadMoreBtn" class="btn">Cargar más</button>
                    <span id="loading" style="display:none" aria-hidden="true">
                        <span class="spinner"></span>
                    </span>
                </div>

                <div id="sentry" class="sentry" aria-hidden="true"></div>
            </main>

            <!-- LIGHTBOX -->
            <div id="lightbox" class="lightbox" role="dialog" aria-modal="true" aria-label="Visor de imagen" hidden>
                <button class="nav prev" id="navPrev" aria-label="Foto anterior">‹</button>
                <img id="lightboxImg" alt="">
                <button class="nav next" id="navNext" aria-label="Foto siguiente">›</button>
                <button class="close" id="closeLightbox" aria-label="Cerrar (Esc)">✕</button>
            </div>
            <!-- FIN LIGHTBOX -->
        </div>

	</div>
	<!--FIN JORNADAS-->
<?php endwhile; ?>
</main>




<?php get_footer(); ?>
