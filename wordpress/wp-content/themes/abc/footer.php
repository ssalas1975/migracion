<footer role="contentinfo">
<?php 
	
	echo get_footer_custom();

?>


<?php 
	
	echo get_footer_copy();

?>
<?php do_action('analytical_footer'); ?>
</footer>
</div><!--end id=page-->




<script src="<?php echo get_template_directory_uri(); ?>/bootstrap.min.js"></script>

<script type="text/javascript">
jQuery(document).ready(function() {
	
	function close_accordion_section() {
		jQuery('.accordion .accordion-section-title').removeClass('active');
		jQuery('.accordion .accordion-section-content').slideUp(300).removeClass('open');
	}
	close_accordion_section();

	jQuery('.accordion-section-title').click(function(e) {
		// Grab current anchor value
				e.preventDefault();
				e.stopPropagation();
		var currentAttrValue = jQuery(this).attr('href');

		if(jQuery(e.target).is('.active')) {

		jQuery('.accordion-section-title[href="'+currentAttrValue+'"]').removeClass('active');
		jQuery('.accordion .accordion-section-content' + currentAttrValue).slideUp(300).removeClass('open');

		}else {
			// Add active class to section title
			jQuery('.accordion-section-title[href="'+currentAttrValue+'"]').addClass('active');
			// Open up the hidden content panel
			jQuery('.accordion ' + currentAttrValue).slideDown(300).addClass('open'); 
		}

	});



jQuery('.carousel').carousel();



jQuery('li.responsive').click(function(e){
	e.preventDefault();
	jQuery("ul#menu-principal").addClass('abierto');
});

jQuery('ul#menu-principal').mouseleave(function(){
	jQuery(this).removeClass('abierto');
});


});
</script>




<?php wp_footer(); ?>

<?php  do_action('vocento_analytics_before_body_end');?>
</body>
</html>
