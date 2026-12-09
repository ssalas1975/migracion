<footer id="footer">
	<div class="inner">
		<div class="menu-footer">
			<?php
				wp_nav_menu( array(
					'theme_location' => 'bottom-menu',
					'menu_class'     => 'bottom-menu',
				) );
			?>
		</div>
		<span class="site-title"><a href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home"><?php bloginfo( 'name' ); ?></a></span>
		<div class="widget-container">
			<?php dynamic_sidebar( 'sidebar-footer' ); ?>
		</div>
	</div>
	<hr class="bar" />
	<div class="inner-bottom">
		<div class="redes_sociales">
			<?php dynamic_sidebar( 'redes-sociales' ); ?>
		</div>
		<div class="copyright"><?php dynamic_sidebar( 'sidebar-copyright' ); ?></div>
	</div>
</footer>
<div id="popup-social-network" class="popup">
	<div class="inner">
		<i class="hide-xs fa-close fa"></i>
		<span class="redes-title">Compártelo en tu red favorita:</span>
		<?php dynamic_sidebar( 'redes-sociales' ); ?>
	</div>
</div>
<div id="graciasVotar">
	<i class="hide-xs fa-close fa"></i>
	<div class="block-graciasVotar">
		<?php dynamic_sidebar( 'sidebar-gracias-votar' ); ?>
	</div>
	<div class="block-sidebar">
		<?php dynamic_sidebar( 'sidebar-after-page' ); ?>
	</div>
</div>
<?php wp_footer(); ?>
<script>
	Voonto.ready.then(function(app) {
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