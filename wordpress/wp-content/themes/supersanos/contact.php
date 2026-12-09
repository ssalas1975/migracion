<!–?php /* Template Name: contacto */ ?–>
<?php get_header(); ?>
<div class="contact">
	<span class="item-title"><strong>Formulario de Contacto</strong></span>
</div>
<div class="contact-content">
<?php if ( have_posts() ) : while ( have_posts() ) : the_post();
the_content();
endwhile; else: ?>
<p>Contenido no encontrado.</p>
<?php endif; ?>
</div>
<?php get_footer(); ?>