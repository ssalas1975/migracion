<?php get_header(); ?>
<div class="supersanos-content">
	<?php the_content() ?>
</div>
<div class="home-ultimas-videorecetas">
	<h2 class="item-title">Últimas Videorecetas</h2>
	<div class="swiper-container">
        <div class="swiper-wrapper">
        	<?php for($i = 0; $i < 10; $i++) : ?>
			<div class="swiper-slide last-videoreceta">
				<div class="img-destacada"></div>
				<h3 class="receta-name">
					<a href="#" class="receta-name-link">Nombre receta</a>
				</h3>
				<span class="receta-team">Nombre equipo</span>
				<span class="receta-votes"><span class="recetas-votes-number">999</span> votos</span>
				<button class="btn btn-votar">Votar</button>
			</div>
			<?php endfor; ?>
		</div>
		<!-- Add Pagination -->
        <!-- div class="swiper-pagination"></div -->
        <!-- Add Arrows -->
	</div>
    <div class="swiper-button-next"></div>
    <div class="swiper-button-prev"></div>
</div>
<hr class="dotted-separator" />
<div class="home-last-news">
	<h2 class="item-title">Últimas Noticias</h2>
	<div class="swiper-container">
		<div class="swiper-wrapper">
	    	<?php for($i = 0; $i < 10; $i++) : ?>
			<div class="swiper-slide last-news">
				<div class="img-destacada"></div>
				<h3 class="post-name">
					<a href="#" class="post-name-link">Lorem ipsum dolor sit amet</a>
				</h3>
				<span class="post-excerpt">Lorem ipsum dolor sit amet consectetur...</span>
			</div>
			<?php endfor; ?>
		</div>
	</div>
	<div class="swiper-button-next"></div>
    <div class="swiper-button-prev"></div>
    <a href="#" class="read-more">Ver más</a>
</div>
<?php get_footer(); ?>