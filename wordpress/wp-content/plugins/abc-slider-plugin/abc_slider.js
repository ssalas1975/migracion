jQuery(document).ready( function(){
	if( jQuery('#featured-promos').length > 0 ){
		jQuery('.category-promociones','#featured-promos').parent().owlCarousel({
		  rewindNav  : true,
		  navigation : true,
		  lazyLoad   : true,
		  singleItem:true,
		  navigationText: [
		    '<strong class="prev_button"></strong>',
		    '<strong class="next_button"></strong>'
		    ]
		});
	}
});