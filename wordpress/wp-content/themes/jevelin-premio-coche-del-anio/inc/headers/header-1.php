<?php
	/* HEADER 1 */

	$actual_link = (empty($_SERVER['HTTPS']) ? 'http' : 'https') . "://$_SERVER[HTTP_HOST]$_SERVER[REQUEST_URI]";

  $re = '/http(.+?)\\/\\/(.+?)\\/(.+?)\\//m';
  preg_match_all($re, $actual_link, $matches, PREG_SET_ORDER, 0);
  $menu_slug = 'Menu 1';

  if( $matches[0][3]) {
	  $menu_slug = $matches[0][3];
  }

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
								  'menu' => $menu_slug,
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
<?php echo apply_filters('salsa_chiles_analytic_tagging', VocentoHeaderAPI::LOAD_LOGING_BUTTON("desktop")); ?>
				</div>
			</div>
		</div>

		<?php
			/* Header popup search */
			get_template_part('inc/headers/header-search');
		?>
	</div>
</div>
