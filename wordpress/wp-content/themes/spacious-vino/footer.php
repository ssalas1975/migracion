<?php 
/**
 * Theme Footer Section for our theme.
 * 
 * Displays all of the footer section and closing of the #main div.
 *
 * @package ThemeGrill
 * @subpackage Spacious
 * @since Spacious 1.0
 */
?>

		</div><!-- .inner-wrap -->
	</div><!-- #main -->	
	<?php do_action( 'spacious_before_footer' ); ?>
		<footer id="colophon" class="clearfix">	
			<?php get_sidebar( 'footer' ); ?>	
			<div class="footer-socket-wrapper clearfix">
				<div class="inner-wrap">
					<div class="footer-socket-area">
						<div class="copyright">
						<a href="/">Vinos de Granada</a> © Ideal Comunicación Digital SL Unipersonal Registro Mercantil de Granada, Tomo 924, Libro 0, Folio 64, Sección 8, Hoja GR17840, Inscripción 1ª C.I.F.: B18553883 Domicilio social en C/ Huelva 2, Polígono de ASEGRA 18210 Peligros (Granada)
						</div>
						<nav class="small-menu clearfix">
							<?php
								if ( has_nav_menu( 'footer' ) ) {									
										wp_nav_menu( array( 'theme_location' => 'footer',
																 'depth'           => -1
																 ) );
								}
							?>
		    			</nav>
					</div>
				</div>
			</div>			
		</footer>
		<a href="#masthead" id="scroll-up"></a>	
	</div><!-- #page -->
	<?php wp_footer(); ?>

	<script>
	Voonto.ready.then(function(app) {
		window.googletag.pubads().setRequestNonPersonalizedAds(1);
		app.when('consent:advertising').then(function(result) {
			window.googletag.pubads().setRequestNonPersonalizedAds(result ? 0 : 1);
		});
		app.on('consent:updated:advertising', function(event, result) {
			window.googletag.pubads().setRequestNonPersonalizedAds(result ? 0 : 1);
		});
	});
</script>
</body>
</html>
