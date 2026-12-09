<!–?php /* Template Name: inscripcion */ ?–>
<?php get_header(); ?>
<div class="inscription">
	<span class="item-title"><strong>Inscríbete en Supersanos 3ª Edición</strong></span>
	<p>Para participar en la tercera edición de Supersanos debes rellenar el siguiente formulario con los datos del mayor de edad y del niño o los niños que participan en la receta, además de subir el vídeo.</p>
</div>
<div class="inscription-content">
	<div class="js-registered">Para poder enviar recetas debes estar <span class="js-trigger-registered">registrado</span> y acceder a tu cuenta con ABC</div>
	<?php if ( have_posts() ) : while ( have_posts() ) : the_post();
	the_content();
	endwhile; else: ?>
	<p>Contenido no encontrado.</p>
	<?php endif; ?>
</div>
<?php get_footer(); ?>