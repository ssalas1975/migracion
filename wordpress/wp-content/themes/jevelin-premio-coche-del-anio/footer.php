<?php
/**
 * Footer
 */
wp_reset_postdata();
$footer_template = ( jevelin_option( 'footer_template' ) != 'default' ) ? jevelin_option( 'footer_template' ) : 'default';
$footer_template_id = intval( str_replace( 'footer-', '', $footer_template ) );

if( is_singular( 'fw-portfolio' ) ) :
	$page_layout = jevelin_option( 'portfolio_single_page_layout', 'default' );
elseif( jevelin_post_option( jevelin_page_id(), 'page_layout', 'default' ) != 'global_default' ) :
	$page_layout = jevelin_post_option( jevelin_page_id(), 'page_layout', 'default' );
else :
	$page_layout = jevelin_option( 'page_layout', 'default' );
endif;
?>

	<?php if( $page_layout != 'full' ) : ?>
		</div>
	<?php endif; ?>
	</div>
	</div>


	<?php
	echo VocentoHeaderAPI::LOAD_CUSTOM_BLOCK("desktop", false, 'htmlFooter');
	echo VocentoHeaderAPI::LOAD_CUSTOM_BLOCK("desktop", false, 'jsFooter');
	echo VocentoHeaderAPI::LOAD_CUSTOM_BLOCK("desktop", false, 'rtimBlock');
	?>

	<?php if( jevelin_post_option( get_the_ID(), 'back_to_top' ) != 'none' ) :

		/* Inlcude back to top button HTML */
		get_template_part('inc/templates/back_to_top' );

	endif; ?>
</div>

<div class="shadow-container" id="vcsc-modal" style="display:none">
    <div class="box">
      <img class="close" id="vcsc-modal-close" src="<?php echo get_option('vcsc_domain')."/wp-content/uploads/sites/37/2016/08/aspa.svg" ?>" width="40px" alt="">
      <img class="logo" src="<?php echo get_option('vcsc_domain')."/wp-content/uploads/sites/37/2016/08/mejordiseno.svg" ?>" width="230" alt="">
      <h1 class="text" id="message_popup_title"></h1>
      <h3 class="subtext" id="message_popup_text"></h3>
      <a class="btn" id="message_popup_button"></a>
    </div>
  </div>

  <?php
	echo  apply_filters('salsa_chiles_analytic_tagging', VocentoHeaderAPI::LOAD_CUSTOM_BLOCK_HTML("desktop",false,"footer", "<!-- endblock jsFooter -->"));

	echo get_template_part("template-parts/analytics");

	?>

<?php wp_footer(); ?>


</body>
</html>
