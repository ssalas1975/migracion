<!–?php /* Template Name: videorecetas */ ?–>
<?php get_header(); ?>
<div class="vrecipes">
	<div class="vrecipes-search">
	<span class="item-title"><strong>Videorecetas Supersanos III Edición</strong></span>
		<div class="vrecipes-search-form">
			<form role="search" method="get" id="searchform" action="<?php echo home_url( '/' ); ?>">
				<input type="text" value="" name="s" id="s" />
				<input type="submit" id="searchsubmit" value="" />
			</form>
		</div>
	</div>
	<hr class="dotted-separator" />
	<div class="vrecipes-content">
		<div class="vrecipes-image">
			<img src="<?php echo get_stylesheet_directory_uri(); ?>/img/imagen-muestra.jpg" alt="Paris">
			<button class="btn btn-votar">Votar</button>
		</div>	
		<div class="vrecipes-description">
			<div class="titulo">
				<div class="titulo-des">
					<p>Guiso de Pollo con chorizo y	garbanzos</p>
				</div>
				<div class="titulo-des">
					<p class="titulodes">Por: Cucharas de Oro</p>
					<p class="titulodes">Subido el: 01/01/18</p>
				</div>
			</div>
			<div class="votos">
				<p>Votos</p>
				<span class="numvotos">999</span>
			</div>
			<div class="description">
				<p>Lorem ipsum dolor sit amet, consectetuer a dipiscing elit. Aenean commodo ligula eget dolor. Aenean massa. Cum sociis natoque penatibus et magnis dis parturient montes, nascetur ridiculus mus.</p>
				<a href="">Leer más</a>
			</div>
			<div class="compartir">
				<span> Compartir </span>
				<a class="face" href="https://www.facebook.com/sharer/sharer.php?u=<?php the_permalink(); ?> ">Share on Facebook</a>
				<a class="twit" href="https://twitter.com/home?status=<?php the_permalink(); ?>">Share on Twitter</a>
				<a class="mail" href="mailto:?&body=Mira%20esta%20receta%20supersana%20<?php the_permalink(); ?>">Send Email</a>
			</div>
		</div>
	</div>
	<hr class="dotted-separator" />
	<div class="vm">
		<span>VER MÁS</span>
	</div>
</div>

<div class="inscription-pat">
	<span class="item-title"><strong>Y todo, gracias a nuestro patrocinador.</strong></span>
	<div class="patrocinadores">
		<a class="logo-elpozo" href="//www.elpozo.es">elpozo</a>
		<a class="logo-tierra" href="//www.tierradesabor.es">tierra de sabor</a>
	</div>
</div>
<?php get_footer(); ?>