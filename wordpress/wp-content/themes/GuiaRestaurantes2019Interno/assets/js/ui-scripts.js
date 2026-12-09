function controlMenus(){
	var navID = $('body').data('seccion');
	$('.navegacion ul li').removeClass('activo');
	$('.navegacion ul li.' + navID).addClass('activo');
}

function carruselesRestaurantes(){
    jQuery('[data-carrusel]').each(function(){
		var nombreCarrusel = $(this).data('carrusel');
        nombreCarrusel = new Swiper($(this), {
            spaceBetween: 10,
            slidesPerView: 4,
            centeredSlides: true,
            loop: true,
            breakpoints: {
                660: {
                    spaceBetween: 10,
                    slidesPerView: 2,
                }
            },
            navigation: {
                nextEl: '.swiper-button-next',
                prevEl: '.swiper-button-prev',
            },
            pagination: {
                el: '.swiper-pagination',
                type: 'bullets',
            },
        })
	});
}

jQuery(document).ready(function() {
	//controlMenus();
	carruselesRestaurantes();
});