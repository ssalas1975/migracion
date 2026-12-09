<?php get_header(); ?>
	
	<?php while ( have_posts() ) : the_post(); ?>
	
		<?php 
			$template_file = str_replace( get_site_url() , '', get_page_link() ); 
			$template_file = str_replace('/', '', $template_file );
			if( substr( $template_file, 0, strlen("configurador") ) === "configurador" ){
				$coche_url = explode('-', $template_file );
				array_shift( $coche_url );
				$coche_url = implode('-', $coche_url);
				require( dirname( __FILE__ ).'/page_templates/configurador.php' );
			}else{
				if( file_exists( dirname( __FILE__ ).'/page_templates/'.$template_file.'.php' ) ){
					require( dirname( __FILE__ ).'/page_templates/'.$template_file.'.php' );
				}else{
					require( dirname( __FILE__ ).'/page_templates/general.php' );
				}
			}
		?>

	<?php endwhile;	?>

<?php get_footer(); ?>