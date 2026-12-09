$(document).ready(function(){


	$('#hamburger-toggler, #menu-container .fa-close').on('click', function(){
		$('#hamburger-toggler').toggleClass('open');
		$('#hamburger-menu').fadeToggle();
	});

	$('#hamburger-toggler-xs').on('click', function(){
		$('#hamburger-toggler-xs').toggleClass('open');
		$('#menu-menu-principal').toggle();
	});

	$('.share-button').on('click', function( e ){
		e.preventDefault();
		$('#popup-social-network').fadeToggle(120);
	});

	$('#popup-social-network .fa-close').on('click', function(){
		$('#popup-social-network').fadeToggle(120)
	});

	$('#graciasVotar .fa-close').on('click', function(){
		$('#graciasVotar').fadeToggle(120);
	});

	var speed = 1.0;
	$(window).on('scroll', function() {
		$('.parallax').each( function(){
			var _position = (-window.pageXOffset/speed)+ "px "+(-window.pageYOffset/speed)+ "px" ;
			$(this).css('background-position', _position );
		});
		if( $(window).scrollTop() > 58 ){
			$('#blog-header').addClass('scrolled');
			$('#menu-menu-principal').addClass('scrolled');
		}else{
			$('#blog-header').removeClass('scrolled');
			$('#menu-menu-principal').removeClass('scrolled');
		}
	});

	$('#load-more-ficha').on('click', function( e ){
		e.preventDefault();
		$(this).fadeToggle(250);
		$('#ficha-avanzada').slideToggle(250);
	});

	var classCarousel = function (elem) {
		var current = this.currentItem;
		//console.log( current );
		var alt = elem.find(".owl-item").find("img").removeClass('seleccionada');
		var alt = elem.find(".owl-item.active").first().find("img").addClass('seleccionada');
		var alt = elem.find(".owl-item.active").last().find("img").addClass('seleccionada');
	}



	$('.gallery .gallery-icon a', '#content-detalle-coche').attr('data-featherlight', '');
	$('.gallery', '#content-detalle-coche').find('br').remove();
	$('.gallery .gallery-icon a','#content-detalle-coche').featherlight( '' ,{});
	$("#content-detalle-coche .gallery").owlCarousel( 
		{'items' : 3, 
		 'autoPlay' : false, 
		 'stopOnHover' : true, 
		 'navigation' : true, 
		 'addClassActive' : true,
		 'itemsDesktopSmall':	[1250,3],
		 navigationText: [
		    '<span class="prev_button"></span>',
		    '<span class="next_button"></span>'
		    ]
		 , afterInit : classCarousel
		 , afterMove : classCarousel
	} );

    $("#galeria-historia").owlCarousel(
        {
            'items': 3,
            'autoPlay' : false,
            'loop' : true,
            'stopOnHover' : true,
            'navigation' : true,
            'pagination' : true,
            'addClassActive' : true,
            'itemsDesktopSmall':	[1250,3],
            'itemsMobile':	[479,1],
            'lazyLoad' : true,
            navigationText: [
                '<span class="prev_button"></span>',
                '<span class="next_button"></span>'
            ]
            , afterInit : classCarousel
            , afterMove : classCarousel
        } );
});