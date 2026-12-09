$(document).ready(function(){

    $.getScript(window.themeURI + '/js/swiper.jquery.min.js').done(function (script, textStatus) {

        var responsive_width = 849;

        var ww = $(window).width();

    	var swiper = new Swiper('.home-ultimas-videorecetas .swiper-container', {
            pagination: '.home-ultimas-videorecetas .swiper-pagination',
            paginationClickable: true,
            nextButton: '.home-ultimas-videorecetas .swiper-button-next',
            prevButton: '.home-ultimas-videorecetas .swiper-button-prev',
            spaceBetween: (ww>responsive_width)?80:0,
            slidesPerView: (ww>responsive_width)?3:1
        });

        var swiper2 = new Swiper('.home-last-news .swiper-container', {
            pagination: '.home-last-news .swiper-pagination',
            paginationClickable: true,
            nextButton: '.home-last-news .swiper-button-next',
            prevButton: '.home-last-news .swiper-button-prev',
            spaceBetween: (ww>responsive_width)?80:0,
            slidesPerView: (ww>responsive_width)?3:1
        });
        
        $(window).resize(function(){
          var ww = $(window).width();
          if (ww>responsive_width) {
            swiper.params.slidesPerView = 3;
            swiper2.params.slidesPerView = 3;
          } else  {
            swiper.params.slidesPerView = 1;
            swiper2.params.slidesPerView = 1;
          } 
          try {
              swiper.update();
              swiper2.update();
          } catch(err) {}
        });

    });

    $('#hamburger, #hamburgerbg').on('click', function(e){
        $('.menu-superior-header').toggleClass('is-opened');
        $('#hamburgerbg').toggle();
    });


    $('.page-template-inscription .wpcf7-submit').on('click', function( event ){
        if ($('body').hasClass('closed-votes')) {
            alert('Las votaciones ya han acabado. Gracias por su interes');
            event.preventDefault();
            return false;
        }
        if ( $('body').hasClass('js-unlogged-gigya') ) {
            alert('Debe registrarse para poder enviar una receta');
            $('.gigya-login-link').trigger('click');
            event.preventDefault();
            return false;
        }
    });
    
    $('.btn.btn-votar').on('click', function( event ){
        event.preventDefault();
        if ($('body').hasClass('closed-votes')) {
            alert('Las votaciones ya han sido desactivadas. Gracias por su interes');
            return false;
        }
        $(this).attr('disabled', 'disabled')

        var form_container = $('#vote_form').parents('.wpcf7').first();
        form_container.css('position','absolute');
        form_container.css('z-index','99');

        form_container.css( {'left':'16px', 'right':'16px','margin-top':'-4.9rem'});
        form_container.css('top', $(this).position().top );
        
        if ( $('body').hasClass('js-unlogged-gigya') ) {
            alert('Debe registrarse o acceder a su cuenta para poder votar');
            $('.gigya-login-link').trigger('click');
        } else {
            $('input[name="vote__email"]','#vote_form').val( window.profile.email );
            $('input[name="vote__username"]','#vote_form').val( window.profile.email );
            $('input[name="vote__userid"]','#vote_form').val( window.profile.zip );
            $('input[name="vote__postid"]','#vote_form').val( $(this).attr('data-id') );
            $('#vote_id_submit').trigger('click');
        }
        return false;
    });
    
    $('.js-registered').on('click', function( event ){
        $('.gigya-login-link').trigger('click');
    });

    if ($('body').hasClass('closed-votes')) {
        $('.btn.btn-votar').prop('disabled', true);
    }

});