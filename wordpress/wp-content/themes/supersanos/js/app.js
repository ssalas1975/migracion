(function(){function e(t,n,r){function s(o,u){if(!n[o]){if(!t[o]){var a=typeof require=="function"&&require;if(!u&&a)return a(o,!0);if(i)return i(o,!0);var f=new Error("Cannot find module '"+o+"'");throw f.code="MODULE_NOT_FOUND",f}var l=n[o]={exports:{}};t[o][0].call(l.exports,function(e){var n=t[o][1][e];return s(n?n:e)},l,l.exports,e,t,n,r)}return n[o].exports}var i=typeof require=="function"&&require;for(var o=0;o<r.length;o++)s(r[o]);return s}return e})()({1:[function(require,module,exports){
'use strict';

$(document).ready(function () {

    $.getScript(window.themeURI + '/js/swiper.jquery.min.js').done(function (script, textStatus) {

        var responsive_width = 849;

        var ww = $(window).width();

        var swiper = new Swiper('.home-ultimas-videorecetas .swiper-container', {
            pagination: '.home-ultimas-videorecetas .swiper-pagination',
            paginationClickable: true,
            nextButton: '.home-ultimas-videorecetas .swiper-button-next',
            prevButton: '.home-ultimas-videorecetas .swiper-button-prev',
            spaceBetween: ww > responsive_width ? 80 : 0,
            slidesPerView: ww > responsive_width ? 3 : 1
        });

        var swiper2 = new Swiper('.home-last-news .swiper-container', {
            pagination: '.home-last-news .swiper-pagination',
            paginationClickable: true,
            nextButton: '.home-last-news .swiper-button-next',
            prevButton: '.home-last-news .swiper-button-prev',
            spaceBetween: ww > responsive_width ? 80 : 0,
            slidesPerView: ww > responsive_width ? 3 : 1
        });

        $(window).resize(function () {
            var ww = $(window).width();
            if (ww > responsive_width) {
                swiper.params.slidesPerView = 3;
                swiper2.params.slidesPerView = 3;
            } else {
                swiper.params.slidesPerView = 1;
                swiper2.params.slidesPerView = 1;
            }
            try {
                swiper.update();
                swiper2.update();
            } catch (err) {}
        });
    });

    $('#hamburger, #hamburgerbg').on('click', function (e) {
        $('.menu-superior-header').toggleClass('is-opened');
        $('#hamburgerbg').toggle();
    });

    $('.page-template-inscription .wpcf7-submit').on('click', function (event) {
        if ($('body').hasClass('closed-votes')) {
            alert('Las votaciones ya han acabado. Gracias por su interes');
            event.preventDefault();
            return false;
        }
        if ($('body').hasClass('js-unlogged-gigya')) {
            alert('Debe registrarse para poder enviar una receta');
            $('.gigya-login-link').trigger('click');
            event.preventDefault();
            return false;
        }
    });

    $('.btn.btn-votar').on('click', function (event) {
        event.preventDefault();
        if ($('body').hasClass('closed-votes')) {
            alert('Las votaciones ya han sido desactivadas. Gracias por su interes');
            return false;
        }
        $(this).attr('disabled', 'disabled');

        var form_container = $('#vote_form').parents('.wpcf7').first();
        form_container.css('position', 'absolute');
        form_container.css('z-index', '99');

        form_container.css({ 'left': '16px', 'right': '16px', 'margin-top': '-4.9rem' });
        form_container.css('top', $(this).position().top);

        if ($('body').hasClass('js-unlogged-gigya')) {
            alert('Debe registrarse o acceder a su cuenta para poder votar');
            $('.gigya-login-link').trigger('click');
        } else {
            $('input[name="vote__email"]', '#vote_form').val(window.profile.email);
            $('input[name="vote__username"]', '#vote_form').val(window.profile.email);
            $('input[name="vote__userid"]', '#vote_form').val(window.profile.zip);
            $('input[name="vote__postid"]', '#vote_form').val($(this).attr('data-id'));
            $('#vote_id_submit').trigger('click');
        }
        return false;
    });

    $('.js-registered').on('click', function (event) {
        $('.gigya-login-link').trigger('click');
    });

    if ($('body').hasClass('closed-votes')) {
        $('.btn.btn-votar').prop('disabled', true);
    }
});

},{}]},{},[1])
//# sourceMappingURL=data:application/json;charset=utf-8;base64,eyJ2ZXJzaW9uIjozLCJzb3VyY2VzIjpbIm5vZGVfbW9kdWxlcy9icm93c2VyLXBhY2svX3ByZWx1ZGUuanMiLCJqcy9hcHAuanMiXSwibmFtZXMiOltdLCJtYXBwaW5ncyI6IkFBQUE7OztBQ0FBLEVBQUUsUUFBRixFQUFZLEtBQVosQ0FBa0IsWUFBVTs7QUFFeEIsTUFBRSxTQUFGLENBQVksT0FBTyxRQUFQLEdBQWtCLDBCQUE5QixFQUEwRCxJQUExRCxDQUErRCxVQUFVLE1BQVYsRUFBa0IsVUFBbEIsRUFBOEI7O0FBRXpGLFlBQUksbUJBQW1CLEdBQXZCOztBQUVBLFlBQUksS0FBSyxFQUFFLE1BQUYsRUFBVSxLQUFWLEVBQVQ7O0FBRUgsWUFBSSxTQUFTLElBQUksTUFBSixDQUFXLDhDQUFYLEVBQTJEO0FBQ2pFLHdCQUFZLCtDQURxRDtBQUVqRSxpQ0FBcUIsSUFGNEM7QUFHakUsd0JBQVksZ0RBSHFEO0FBSWpFLHdCQUFZLGdEQUpxRDtBQUtqRSwwQkFBZSxLQUFHLGdCQUFKLEdBQXNCLEVBQXRCLEdBQXlCLENBTDBCO0FBTWpFLDJCQUFnQixLQUFHLGdCQUFKLEdBQXNCLENBQXRCLEdBQXdCO0FBTjBCLFNBQTNELENBQWI7O0FBU0csWUFBSSxVQUFVLElBQUksTUFBSixDQUFXLG1DQUFYLEVBQWdEO0FBQzFELHdCQUFZLG9DQUQ4QztBQUUxRCxpQ0FBcUIsSUFGcUM7QUFHMUQsd0JBQVkscUNBSDhDO0FBSTFELHdCQUFZLHFDQUo4QztBQUsxRCwwQkFBZSxLQUFHLGdCQUFKLEdBQXNCLEVBQXRCLEdBQXlCLENBTG1CO0FBTTFELDJCQUFnQixLQUFHLGdCQUFKLEdBQXNCLENBQXRCLEdBQXdCO0FBTm1CLFNBQWhELENBQWQ7O0FBU0EsVUFBRSxNQUFGLEVBQVUsTUFBVixDQUFpQixZQUFVO0FBQ3pCLGdCQUFJLEtBQUssRUFBRSxNQUFGLEVBQVUsS0FBVixFQUFUO0FBQ0EsZ0JBQUksS0FBRyxnQkFBUCxFQUF5QjtBQUN2Qix1QkFBTyxNQUFQLENBQWMsYUFBZCxHQUE4QixDQUE5QjtBQUNBLHdCQUFRLE1BQVIsQ0FBZSxhQUFmLEdBQStCLENBQS9CO0FBQ0QsYUFIRCxNQUdRO0FBQ04sdUJBQU8sTUFBUCxDQUFjLGFBQWQsR0FBOEIsQ0FBOUI7QUFDQSx3QkFBUSxNQUFSLENBQWUsYUFBZixHQUErQixDQUEvQjtBQUNEO0FBQ0QsZ0JBQUk7QUFDQSx1QkFBTyxNQUFQO0FBQ0Esd0JBQVEsTUFBUjtBQUNILGFBSEQsQ0FHRSxPQUFNLEdBQU4sRUFBVyxDQUFFO0FBQ2hCLFNBYkQ7QUFlSCxLQXZDRDs7QUF5Q0EsTUFBRSwwQkFBRixFQUE4QixFQUE5QixDQUFpQyxPQUFqQyxFQUEwQyxVQUFTLENBQVQsRUFBVztBQUNqRCxVQUFFLHVCQUFGLEVBQTJCLFdBQTNCLENBQXVDLFdBQXZDO0FBQ0EsVUFBRSxjQUFGLEVBQWtCLE1BQWxCO0FBQ0gsS0FIRDs7QUFNQSxNQUFFLDBDQUFGLEVBQThDLEVBQTlDLENBQWlELE9BQWpELEVBQTBELFVBQVUsS0FBVixFQUFpQjtBQUN2RSxZQUFJLEVBQUUsTUFBRixFQUFVLFFBQVYsQ0FBbUIsY0FBbkIsQ0FBSixFQUF3QztBQUNwQyxrQkFBTSx1REFBTjtBQUNBLGtCQUFNLGNBQU47QUFDQSxtQkFBTyxLQUFQO0FBQ0g7QUFDRCxZQUFLLEVBQUUsTUFBRixFQUFVLFFBQVYsQ0FBbUIsbUJBQW5CLENBQUwsRUFBK0M7QUFDM0Msa0JBQU0sK0NBQU47QUFDQSxjQUFFLG1CQUFGLEVBQXVCLE9BQXZCLENBQStCLE9BQS9CO0FBQ0Esa0JBQU0sY0FBTjtBQUNBLG1CQUFPLEtBQVA7QUFDSDtBQUNKLEtBWkQ7O0FBY0EsTUFBRSxnQkFBRixFQUFvQixFQUFwQixDQUF1QixPQUF2QixFQUFnQyxVQUFVLEtBQVYsRUFBaUI7QUFDN0MsY0FBTSxjQUFOO0FBQ0EsWUFBSSxFQUFFLE1BQUYsRUFBVSxRQUFWLENBQW1CLGNBQW5CLENBQUosRUFBd0M7QUFDcEMsa0JBQU0saUVBQU47QUFDQSxtQkFBTyxLQUFQO0FBQ0g7QUFDRCxVQUFFLElBQUYsRUFBUSxJQUFSLENBQWEsVUFBYixFQUF5QixVQUF6Qjs7QUFFQSxZQUFJLGlCQUFpQixFQUFFLFlBQUYsRUFBZ0IsT0FBaEIsQ0FBd0IsUUFBeEIsRUFBa0MsS0FBbEMsRUFBckI7QUFDQSx1QkFBZSxHQUFmLENBQW1CLFVBQW5CLEVBQThCLFVBQTlCO0FBQ0EsdUJBQWUsR0FBZixDQUFtQixTQUFuQixFQUE2QixJQUE3Qjs7QUFFQSx1QkFBZSxHQUFmLENBQW9CLEVBQUMsUUFBTyxNQUFSLEVBQWdCLFNBQVEsTUFBeEIsRUFBK0IsY0FBYSxTQUE1QyxFQUFwQjtBQUNBLHVCQUFlLEdBQWYsQ0FBbUIsS0FBbkIsRUFBMEIsRUFBRSxJQUFGLEVBQVEsUUFBUixHQUFtQixHQUE3Qzs7QUFFQSxZQUFLLEVBQUUsTUFBRixFQUFVLFFBQVYsQ0FBbUIsbUJBQW5CLENBQUwsRUFBK0M7QUFDM0Msa0JBQU0seURBQU47QUFDQSxjQUFFLG1CQUFGLEVBQXVCLE9BQXZCLENBQStCLE9BQS9CO0FBQ0gsU0FIRCxNQUdPO0FBQ0gsY0FBRSwyQkFBRixFQUE4QixZQUE5QixFQUE0QyxHQUE1QyxDQUFpRCxPQUFPLE9BQVAsQ0FBZSxLQUFoRTtBQUNBLGNBQUUsOEJBQUYsRUFBaUMsWUFBakMsRUFBK0MsR0FBL0MsQ0FBb0QsT0FBTyxPQUFQLENBQWUsS0FBbkU7QUFDQSxjQUFFLDRCQUFGLEVBQStCLFlBQS9CLEVBQTZDLEdBQTdDLENBQWtELE9BQU8sT0FBUCxDQUFlLEdBQWpFO0FBQ0EsY0FBRSw0QkFBRixFQUErQixZQUEvQixFQUE2QyxHQUE3QyxDQUFrRCxFQUFFLElBQUYsRUFBUSxJQUFSLENBQWEsU0FBYixDQUFsRDtBQUNBLGNBQUUsaUJBQUYsRUFBcUIsT0FBckIsQ0FBNkIsT0FBN0I7QUFDSDtBQUNELGVBQU8sS0FBUDtBQUNILEtBMUJEOztBQTRCQSxNQUFFLGdCQUFGLEVBQW9CLEVBQXBCLENBQXVCLE9BQXZCLEVBQWdDLFVBQVUsS0FBVixFQUFpQjtBQUM3QyxVQUFFLG1CQUFGLEVBQXVCLE9BQXZCLENBQStCLE9BQS9CO0FBQ0gsS0FGRDs7QUFJQSxRQUFJLEVBQUUsTUFBRixFQUFVLFFBQVYsQ0FBbUIsY0FBbkIsQ0FBSixFQUF3QztBQUNwQyxVQUFFLGdCQUFGLEVBQW9CLElBQXBCLENBQXlCLFVBQXpCLEVBQXFDLElBQXJDO0FBQ0g7QUFFSixDQW5HRCIsImZpbGUiOiJnZW5lcmF0ZWQuanMiLCJzb3VyY2VSb290IjoiIiwic291cmNlc0NvbnRlbnQiOlsiKGZ1bmN0aW9uKCl7ZnVuY3Rpb24gZSh0LG4scil7ZnVuY3Rpb24gcyhvLHUpe2lmKCFuW29dKXtpZighdFtvXSl7dmFyIGE9dHlwZW9mIHJlcXVpcmU9PVwiZnVuY3Rpb25cIiYmcmVxdWlyZTtpZighdSYmYSlyZXR1cm4gYShvLCEwKTtpZihpKXJldHVybiBpKG8sITApO3ZhciBmPW5ldyBFcnJvcihcIkNhbm5vdCBmaW5kIG1vZHVsZSAnXCIrbytcIidcIik7dGhyb3cgZi5jb2RlPVwiTU9EVUxFX05PVF9GT1VORFwiLGZ9dmFyIGw9bltvXT17ZXhwb3J0czp7fX07dFtvXVswXS5jYWxsKGwuZXhwb3J0cyxmdW5jdGlvbihlKXt2YXIgbj10W29dWzFdW2VdO3JldHVybiBzKG4/bjplKX0sbCxsLmV4cG9ydHMsZSx0LG4scil9cmV0dXJuIG5bb10uZXhwb3J0c312YXIgaT10eXBlb2YgcmVxdWlyZT09XCJmdW5jdGlvblwiJiZyZXF1aXJlO2Zvcih2YXIgbz0wO288ci5sZW5ndGg7bysrKXMocltvXSk7cmV0dXJuIHN9cmV0dXJuIGV9KSgpIiwiJChkb2N1bWVudCkucmVhZHkoZnVuY3Rpb24oKXtcclxuXHJcbiAgICAkLmdldFNjcmlwdCh3aW5kb3cudGhlbWVVUkkgKyAnL2pzL3N3aXBlci5qcXVlcnkubWluLmpzJykuZG9uZShmdW5jdGlvbiAoc2NyaXB0LCB0ZXh0U3RhdHVzKSB7XHJcblxyXG4gICAgICAgIHZhciByZXNwb25zaXZlX3dpZHRoID0gODQ5O1xyXG5cclxuICAgICAgICB2YXIgd3cgPSAkKHdpbmRvdykud2lkdGgoKTtcclxuXHJcbiAgICBcdHZhciBzd2lwZXIgPSBuZXcgU3dpcGVyKCcuaG9tZS11bHRpbWFzLXZpZGVvcmVjZXRhcyAuc3dpcGVyLWNvbnRhaW5lcicsIHtcclxuICAgICAgICAgICAgcGFnaW5hdGlvbjogJy5ob21lLXVsdGltYXMtdmlkZW9yZWNldGFzIC5zd2lwZXItcGFnaW5hdGlvbicsXHJcbiAgICAgICAgICAgIHBhZ2luYXRpb25DbGlja2FibGU6IHRydWUsXHJcbiAgICAgICAgICAgIG5leHRCdXR0b246ICcuaG9tZS11bHRpbWFzLXZpZGVvcmVjZXRhcyAuc3dpcGVyLWJ1dHRvbi1uZXh0JyxcclxuICAgICAgICAgICAgcHJldkJ1dHRvbjogJy5ob21lLXVsdGltYXMtdmlkZW9yZWNldGFzIC5zd2lwZXItYnV0dG9uLXByZXYnLFxyXG4gICAgICAgICAgICBzcGFjZUJldHdlZW46ICh3dz5yZXNwb25zaXZlX3dpZHRoKT84MDowLFxyXG4gICAgICAgICAgICBzbGlkZXNQZXJWaWV3OiAod3c+cmVzcG9uc2l2ZV93aWR0aCk/MzoxXHJcbiAgICAgICAgfSk7XHJcblxyXG4gICAgICAgIHZhciBzd2lwZXIyID0gbmV3IFN3aXBlcignLmhvbWUtbGFzdC1uZXdzIC5zd2lwZXItY29udGFpbmVyJywge1xyXG4gICAgICAgICAgICBwYWdpbmF0aW9uOiAnLmhvbWUtbGFzdC1uZXdzIC5zd2lwZXItcGFnaW5hdGlvbicsXHJcbiAgICAgICAgICAgIHBhZ2luYXRpb25DbGlja2FibGU6IHRydWUsXHJcbiAgICAgICAgICAgIG5leHRCdXR0b246ICcuaG9tZS1sYXN0LW5ld3MgLnN3aXBlci1idXR0b24tbmV4dCcsXHJcbiAgICAgICAgICAgIHByZXZCdXR0b246ICcuaG9tZS1sYXN0LW5ld3MgLnN3aXBlci1idXR0b24tcHJldicsXHJcbiAgICAgICAgICAgIHNwYWNlQmV0d2VlbjogKHd3PnJlc3BvbnNpdmVfd2lkdGgpPzgwOjAsXHJcbiAgICAgICAgICAgIHNsaWRlc1BlclZpZXc6ICh3dz5yZXNwb25zaXZlX3dpZHRoKT8zOjFcclxuICAgICAgICB9KTtcclxuICAgICAgICBcclxuICAgICAgICAkKHdpbmRvdykucmVzaXplKGZ1bmN0aW9uKCl7XHJcbiAgICAgICAgICB2YXIgd3cgPSAkKHdpbmRvdykud2lkdGgoKTtcclxuICAgICAgICAgIGlmICh3dz5yZXNwb25zaXZlX3dpZHRoKSB7XHJcbiAgICAgICAgICAgIHN3aXBlci5wYXJhbXMuc2xpZGVzUGVyVmlldyA9IDM7XHJcbiAgICAgICAgICAgIHN3aXBlcjIucGFyYW1zLnNsaWRlc1BlclZpZXcgPSAzO1xyXG4gICAgICAgICAgfSBlbHNlICB7XHJcbiAgICAgICAgICAgIHN3aXBlci5wYXJhbXMuc2xpZGVzUGVyVmlldyA9IDE7XHJcbiAgICAgICAgICAgIHN3aXBlcjIucGFyYW1zLnNsaWRlc1BlclZpZXcgPSAxO1xyXG4gICAgICAgICAgfSBcclxuICAgICAgICAgIHRyeSB7XHJcbiAgICAgICAgICAgICAgc3dpcGVyLnVwZGF0ZSgpO1xyXG4gICAgICAgICAgICAgIHN3aXBlcjIudXBkYXRlKCk7XHJcbiAgICAgICAgICB9IGNhdGNoKGVycikge31cclxuICAgICAgICB9KTtcclxuXHJcbiAgICB9KTtcclxuXHJcbiAgICAkKCcjaGFtYnVyZ2VyLCAjaGFtYnVyZ2VyYmcnKS5vbignY2xpY2snLCBmdW5jdGlvbihlKXtcclxuICAgICAgICAkKCcubWVudS1zdXBlcmlvci1oZWFkZXInKS50b2dnbGVDbGFzcygnaXMtb3BlbmVkJyk7XHJcbiAgICAgICAgJCgnI2hhbWJ1cmdlcmJnJykudG9nZ2xlKCk7XHJcbiAgICB9KTtcclxuXHJcblxyXG4gICAgJCgnLnBhZ2UtdGVtcGxhdGUtaW5zY3JpcHRpb24gLndwY2Y3LXN1Ym1pdCcpLm9uKCdjbGljaycsIGZ1bmN0aW9uKCBldmVudCApe1xyXG4gICAgICAgIGlmICgkKCdib2R5JykuaGFzQ2xhc3MoJ2Nsb3NlZC12b3RlcycpKSB7XHJcbiAgICAgICAgICAgIGFsZXJ0KCdMYXMgdm90YWNpb25lcyB5YSBoYW4gYWNhYmFkby4gR3JhY2lhcyBwb3Igc3UgaW50ZXJlcycpO1xyXG4gICAgICAgICAgICBldmVudC5wcmV2ZW50RGVmYXVsdCgpO1xyXG4gICAgICAgICAgICByZXR1cm4gZmFsc2U7XHJcbiAgICAgICAgfVxyXG4gICAgICAgIGlmICggJCgnYm9keScpLmhhc0NsYXNzKCdqcy11bmxvZ2dlZC1naWd5YScpICkge1xyXG4gICAgICAgICAgICBhbGVydCgnRGViZSByZWdpc3RyYXJzZSBwYXJhIHBvZGVyIGVudmlhciB1bmEgcmVjZXRhJyk7XHJcbiAgICAgICAgICAgICQoJy5naWd5YS1sb2dpbi1saW5rJykudHJpZ2dlcignY2xpY2snKTtcclxuICAgICAgICAgICAgZXZlbnQucHJldmVudERlZmF1bHQoKTtcclxuICAgICAgICAgICAgcmV0dXJuIGZhbHNlO1xyXG4gICAgICAgIH1cclxuICAgIH0pO1xyXG4gICAgXHJcbiAgICAkKCcuYnRuLmJ0bi12b3RhcicpLm9uKCdjbGljaycsIGZ1bmN0aW9uKCBldmVudCApe1xyXG4gICAgICAgIGV2ZW50LnByZXZlbnREZWZhdWx0KCk7XHJcbiAgICAgICAgaWYgKCQoJ2JvZHknKS5oYXNDbGFzcygnY2xvc2VkLXZvdGVzJykpIHtcclxuICAgICAgICAgICAgYWxlcnQoJ0xhcyB2b3RhY2lvbmVzIHlhIGhhbiBzaWRvIGRlc2FjdGl2YWRhcy4gR3JhY2lhcyBwb3Igc3UgaW50ZXJlcycpO1xyXG4gICAgICAgICAgICByZXR1cm4gZmFsc2U7XHJcbiAgICAgICAgfVxyXG4gICAgICAgICQodGhpcykuYXR0cignZGlzYWJsZWQnLCAnZGlzYWJsZWQnKVxyXG5cclxuICAgICAgICB2YXIgZm9ybV9jb250YWluZXIgPSAkKCcjdm90ZV9mb3JtJykucGFyZW50cygnLndwY2Y3JykuZmlyc3QoKTtcclxuICAgICAgICBmb3JtX2NvbnRhaW5lci5jc3MoJ3Bvc2l0aW9uJywnYWJzb2x1dGUnKTtcclxuICAgICAgICBmb3JtX2NvbnRhaW5lci5jc3MoJ3otaW5kZXgnLCc5OScpO1xyXG5cclxuICAgICAgICBmb3JtX2NvbnRhaW5lci5jc3MoIHsnbGVmdCc6JzE2cHgnLCAncmlnaHQnOicxNnB4JywnbWFyZ2luLXRvcCc6Jy00LjlyZW0nfSk7XHJcbiAgICAgICAgZm9ybV9jb250YWluZXIuY3NzKCd0b3AnLCAkKHRoaXMpLnBvc2l0aW9uKCkudG9wICk7XHJcbiAgICAgICAgXHJcbiAgICAgICAgaWYgKCAkKCdib2R5JykuaGFzQ2xhc3MoJ2pzLXVubG9nZ2VkLWdpZ3lhJykgKSB7XHJcbiAgICAgICAgICAgIGFsZXJ0KCdEZWJlIHJlZ2lzdHJhcnNlIG8gYWNjZWRlciBhIHN1IGN1ZW50YSBwYXJhIHBvZGVyIHZvdGFyJyk7XHJcbiAgICAgICAgICAgICQoJy5naWd5YS1sb2dpbi1saW5rJykudHJpZ2dlcignY2xpY2snKTtcclxuICAgICAgICB9IGVsc2Uge1xyXG4gICAgICAgICAgICAkKCdpbnB1dFtuYW1lPVwidm90ZV9fZW1haWxcIl0nLCcjdm90ZV9mb3JtJykudmFsKCB3aW5kb3cucHJvZmlsZS5lbWFpbCApO1xyXG4gICAgICAgICAgICAkKCdpbnB1dFtuYW1lPVwidm90ZV9fdXNlcm5hbWVcIl0nLCcjdm90ZV9mb3JtJykudmFsKCB3aW5kb3cucHJvZmlsZS5lbWFpbCApO1xyXG4gICAgICAgICAgICAkKCdpbnB1dFtuYW1lPVwidm90ZV9fdXNlcmlkXCJdJywnI3ZvdGVfZm9ybScpLnZhbCggd2luZG93LnByb2ZpbGUuemlwICk7XHJcbiAgICAgICAgICAgICQoJ2lucHV0W25hbWU9XCJ2b3RlX19wb3N0aWRcIl0nLCcjdm90ZV9mb3JtJykudmFsKCAkKHRoaXMpLmF0dHIoJ2RhdGEtaWQnKSApO1xyXG4gICAgICAgICAgICAkKCcjdm90ZV9pZF9zdWJtaXQnKS50cmlnZ2VyKCdjbGljaycpO1xyXG4gICAgICAgIH1cclxuICAgICAgICByZXR1cm4gZmFsc2U7XHJcbiAgICB9KTtcclxuICAgIFxyXG4gICAgJCgnLmpzLXJlZ2lzdGVyZWQnKS5vbignY2xpY2snLCBmdW5jdGlvbiggZXZlbnQgKXtcclxuICAgICAgICAkKCcuZ2lneWEtbG9naW4tbGluaycpLnRyaWdnZXIoJ2NsaWNrJyk7XHJcbiAgICB9KTtcclxuXHJcbiAgICBpZiAoJCgnYm9keScpLmhhc0NsYXNzKCdjbG9zZWQtdm90ZXMnKSkge1xyXG4gICAgICAgICQoJy5idG4uYnRuLXZvdGFyJykucHJvcCgnZGlzYWJsZWQnLCB0cnVlKTtcclxuICAgIH1cclxuXHJcbn0pOyJdfQ==
