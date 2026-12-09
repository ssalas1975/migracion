<?php do_action('ampforwp_above_the_title',$this); ?>
<header class="page-title">
	<h1 > <?php 
		$ampforwp_title = $this->get( 'post_title' ) ;
		$ampforwp_title =  apply_filters('ampforwp_filter_single_title', $ampforwp_title);
		echo wp_kses_data( $ampforwp_title ); ?>
	</h1>
	<?php do_action('ampforwp_below_the_title',$this); ?>
</header>