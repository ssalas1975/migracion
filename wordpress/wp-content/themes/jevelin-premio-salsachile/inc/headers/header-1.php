<?php
	/* HEADER 1 */

	if ( ! function_exists( 'jevelin_nav_wrap' ) ) :
		function jevelin_nav_wrap() {
		    $wrap  = '<ul id="%1$s" class="%2$s">%3$s';
		    $wrap .= jevelin_nav_wrap_lang();
		    $wrap .= jevelin_nav_wrap_cart();
		    $wrap .= jevelin_nav_wrap_search();
		    $wrap .= jevelin_nav_wrap_social();
		    $wrap .= jevelin_nav_wrap_login();
		    $wrap .= '</ul>';

		    return $wrap;
		}
	endif;
?>

<?php /* Header */ ?>
<?php
	if( function_exists( 'jevelin_before_header_starts' ) ) :
		jevelin_before_header_starts();
	endif;
?>
<div class="sh-header-height">
	<div class="<?php jevelin_header_classes( 1 ); ?>">
		<div class="container">
			<div class="sh-table">
				<div class="sh-table-cell sh-group">

					<?php /* Header logo */ ?>
					<?php 
					  ob_start();
					  jevelin_header_logo();
					  $logo = ob_get_clean();
					  $logo = vcsc_filter_content($logo);
					  echo $logo;
					 ?>

				</div>
				<div class="sh-table-cell">

					<?php /* Header navigation */ ?>
					<nav id="header-navigation" class="header-standard-position">
						<?php if ( has_nav_menu( 'header' ) ) : ?>
							<?php
								global $blog_id;
								$current_blog_id = $blog_id;
								apply_filters( 'jevelin_before_header_nav', $current_blog_id );

								wp_nav_menu( array(
									'theme_location' => 'header',
									'depth' => 4,
									'container_class' => 'sh-nav-container',
									'menu_class' => 'sh-nav',
									'items_wrap' => jevelin_nav_wrap()
								));

				 				apply_filters( 'jevelin_after_header_nav', $current_blog_id );
							?>
						<?php else :
							jevelin_asign_menu();
						endif; ?>
					</nav>

				</div>
				<div class="site-header-banner-right">
    <div class="sponsor">
        Patrocinado por:
        <a href=""><img src="<?php echo get_option('vcsc_domain')."/wp-content/uploads/sites/27/2016/05/Logo_TierraSabor.svg" ?>" width="48"></a>
    </div>
</div>
			</div>
		</div>

		<?php
			/* Header popup search */
			get_template_part('inc/headers/header-search');
		?>
	</div>
</div>
