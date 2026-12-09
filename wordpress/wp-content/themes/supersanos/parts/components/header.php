<script type="text/javascript">
	document.addEventListener("DOMContentLoaded", function() {
		var openedVotes = <?php echo is_active_vote()?"true":"false"; ?>;
		if(!openedVotes) {
			document.body.classList.add("closed-votes");
		} else {
			document.body.classList.add("opened-votes");
		}
	});
</script>
<header class="supersanos-header">
	<div class="inner">
		<a href="<?php bloginfo('url'); ?>" class="logo"><?php bloginfo('name'); ?></a>
		<div class="header-lema">Concurso de cocina saludable</div>
		<div class="header-patrocinadores">
			<span class="header-patr-title">Patrocinador:</span>
			<div class="patrocinadores">
				<?php 
					$patro = query_posts( 
						array( 'posts_per_page' => -1, 
							   'post_status' => 'publish',
							   'post_type' => 'patrocinadores'
						) 
					);
					if ( count( $patro ) ) : 
						foreach( $patro as $post_last ) : 
						setup_postdata($post_last); ?>
						<div class="patrocinador__img">
							<a href="<?php the_field('url_patrocinador', $post_last->ID); ?>"><?php echo get_the_post_thumbnail($post_last->ID); ?></a>
						</div>
						<?php wp_reset_postdata(); ?>
				<?php endforeach; endif;?>
				<?php wp_reset_query(); ?>
			</div>
		</div>
		<div id="header-user-info" class="gigya-login-link" style="cursor:pointer;">
			<img class="gigya-user-thumbnail avatar" style="width: 48px; height: 48px;">
		</div>
	</div>
	<div id="hamburger" class="js-toggler-menu"></div>
	<div id="hamburgerbg" class="js-toggler-menu-bg"></div>	
	<div class="menu-superior-header">
		<?php
			wp_nav_menu( array(
				'theme_location' => 'main-menu',
				'menu_class'     => 'main-menu',
			) );
		?>
	</div>
</header>