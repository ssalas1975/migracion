<?php $options = get_option(SH_NAME.'_theme_options');?>
<?php if(meeton_set($options, 'whole_footer')):?>
<!--Main Footer-->
<footer class="main-footer">
	<?php if(meeton_set($options, 'upper_footer')):?>
	
	<!--Footer Upper-->
	<div class="footer-upper">
		<div class="auto-container">
			<div class="row clearfix">
			
			<?php if ( is_active_sidebar( 'footer-sidebar' ) ) { ?>
			
				<?php dynamic_sidebar( 'footer-sidebar' ); ?>
			
			<?php } ?>	
			
			</div>
		</div>
	</div>
	
	<?php endif;?>
	<?php if(meeton_set($options, 'lower_footer')):?>
	<!--Footer Lower-->
	<div class="footer-lower">
		<div class="auto-container">
			<div class="row clearfix">
				
				<!--Footer Logo-->
				<div class="col-md-4 col-sm-4 col-xs-12 footer-logo">
				
					<?php if(meeton_set($options, 'footer_logo_image')):?>
						<a href="<?php echo esc_url( home_url( '/' ) ); ?>"><img class="img-responsive" src="<?php echo esc_url(meeton_set($options, 'footer_logo_image'));?>" alt=""></a>
					<?php else:?>
						<a href="<?php echo esc_url( home_url( '/' ) ); ?>"><img class="img-responsive" src="<?php echo esc_url(get_template_directory_uri().'/images/logo.png');?>" alt=""></a>
					<?php endif;?>
				
				</div>
				
				<!--Footer Nav-->
				<div class="col-md-8 col-sm-8 col-xs-12 footer-nav">
					<ul>
						<?php wp_nav_menu( array( 'theme_location' => 'footer_menu', 'container_id' => 'navbar-collapse-1',
										'container_class'=>'navbar-collapse collapse navbar-right',
										'menu_class'=>'nav navbar-nav',
										'fallback_cb'=>false, 
										'items_wrap' => '%3$s', 
										'container'=>false, 
									) ); ?>
					</ul>
				</div>
				
			</div>
		</div>
	</div>
	<?php endif;?>
	
	<!--Footer Bottom-->
	<div class="footer-bottom">
		<div class="auto-container">
			<div class="row clearfix">
				<div class="col-md-12 col-sm-12 col-xs-12 footer-logo"><?php echo meeton_set($options, 'copy_right');?></div>
			</div>
		</div>
	</div>
	
</footer>

<?php endif;?>    

</div>
<!--End pagewrapper-->

<!--Scroll to top-->
<div class="scroll-to-top"></div>
<?php if(meeton_set($options, 'switcher')):?>
<div class="switcher">
        <i class="fa fa-cog"></i>
        <strong><?php esc_html_e('Layout', 'meeton');?></strong>
        <div class=""><a href="#" id="full"><?php esc_html_e('Full', 'meeton');?></a></div>
        <div class=""><a href="#" id="boxed"><?php esc_html_e('Box', 'meeton');?></a></div>
        <strong><?php esc_html_e('Main Color', 'meeton');?></strong>
        <i class="clearfix"></i>        
    	<div class="box" title="default" id="o_default" data-cat="main_orange_color" data-color="fc5a1b"><?php esc_html_e('default', 'meeton');?></div>
        <div class="box" title="Green" id="o_green" data-cat="main_orange_color" data-color="76c381"><?php esc_html_e('green', 'meeton');?></div>
        <div class="box" title="Orange" id="o_orange" data-cat="main_orange_color" data-color="d37b46"><?php esc_html_e('orange', 'meeton');?></div>
		<div class="box" title="purple" id="o_purple" data-cat="main_orange_color" data-color="e281ef"><?php esc_html_e('purple', 'meeton');?></div>
        <div class="box" title="yellow" id="o_yellow" data-cat="main_orange_color" data-color="f8ca00"><?php esc_html_e('yellow', 'meeton');?></div>
        <div class="box" title="teal" id="o_teal" data-cat="main_orange_color" data-color="008080"><?php esc_html_e('teal', 'meeton');?></div>
		<strong><?php esc_html_e('Light Blue', 'meeton');?></strong>
        <i class="clearfix"></i>        
        <div class="box" title="default" data-cat="main_light_blue" id="l_default" data-color="fc5a1b"><?php esc_html_e('default', 'meeton');?></div>
        <div class="box" title="Green" data-cat="main_light_blue" id="l_green" data-color="76c381"><?php esc_html_e('green', 'meeton');?></div>
        <div class="box" title="Orange" data-cat="main_light_blue" id="l_orange" data-color="d37b46"><?php esc_html_e('orange', 'meeton');?></div>
		<div class="box" title="purple" data-cat="main_light_blue" id="l_purple" data-color="e281ef"><?php esc_html_e('purple', 'meeton');?></div>
        <div class="box" title="yellow" data-cat="main_light_blue" id="l_yellow" data-color="f8ca00"><?php esc_html_e('yellow', 'meeton');?></div>
        <div class="box" title="teal" data-cat="main_light_blue" id="l_teal" data-color="008080"><?php esc_html_e('teal', 'meeton');?></div>
		<strong><?php esc_html_e('Blue Color', 'meeton');?></strong>
        <i class="clearfix"></i>  
		<div class="box" title="default" data-cat="main_blue" id="b_default" data-color="fc5a1b"><?php esc_html_e('default', 'meeton');?></div>
        <div class="box" title="Green" data-cat="main_blue" id="b_green" data-color="76c381"><?php esc_html_e('green', 'meeton');?></div>
        <div class="box" title="Orange" data-cat="main_blue" id="b_orange" data-color="d37b46"><?php esc_html_e('orange', 'meeton');?></div>
		<div class="box" title="purple" data-cat="main_blue" id="b_purple" data-color="e281ef"><?php esc_html_e('purple', 'meeton');?></div>
        <div class="box" title="yellow" data-cat="main_blue" id="b_yellow" data-color="f8ca00"><?php esc_html_e('yellow', 'meeton');?></div>
        <div class="box" title="teal" id="b_teal" data-cat="main_blue" data-color="008080"><?php esc_html_e('teal', 'meeton');?></div>
	</div>
<?php endif;?>
<?php wp_footer(); ?>

</body>

</html>