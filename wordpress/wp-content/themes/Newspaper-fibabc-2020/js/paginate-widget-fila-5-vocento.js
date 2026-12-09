/**
 * Main Paginador/Widget_Vocento_Fila_Cinco
 * Gestionamos la paginación correspondiente al widget "Widget_Vocento_Fila_Cinco"
 * haciendo llamadas AJAX al script "/widgets/post-fila-cinco-widget.php"
 */

var isSearching = false;

jQuery(document).ready(function() {

    //comprobamos que haya alguna instancia del widget asociado - Widget_Vocento_Fila_Cinco
    if( jQuery('.fila-cinco-widget').length > 0 ){

        jQuery(document).on('click', 'a.fila-cinco-enlace-pagination', function() {

            //For debug
            //console.log('DEBUG-1');

            if( !jQuery(this).hasClass('ajax-page-disabled') ){

                //For debug
                //console.log('DEBUG-2');

                var widgetId = jQuery(this).data('widget-id');
                var postType = jQuery('#fila-cinco-widget-object-' + widgetId).data('post-type');
                var filterWidget = jQuery(this).data('td_filter_value');
                var pageWidget = jQuery('#fila-cinco-current-page-' + widgetId).val();

                //For debug
                // console.log('fila-cinco-enlace-pagination-->' + widgetId);
                // console.log('WIDGET-ID:' + widgetId);
                // console.log('WIDGET-postType:' + postType);
                // console.log('WIDGET-pageWidget:' + pageWidget);
                // console.log('WIDGET-filterWidget:' + filterWidget);

                if( jQuery(this).hasClass('vocento-td-ajax-next-page') ){
                    pageWidget = parseInt(pageWidget) + 1;

                    //For debug
                    //console.log('paginador es next a página:' + pageWidget);
                }else{
                    if( jQuery(this).hasClass('vocento-td-ajax-prev-page') ){
                        pageWidget = parseInt(pageWidget) - 1;

                        //For debug
                        //console.log('paginador es prev a página:' + pageWidget);
                    }
                }

                if(isSearching == false){
                    //For debug
                    //console.log('2-ajax-para-filterValue:' + filterWidget);
                    doPaginateFilaCincoWidget(widgetId, postType, filterWidget, pageWidget);
                }


            }else{
                //Si estamos en la primera página y se clicka en boton de prev ...no hacemos nada
                //Si estamos en la última página y se clicka en boton de next ...no hacemos nada

                //For debug
                //console.log('NO HARIAMOS NADA AQUI');
            }
        });

    }


});

/**
 * JavaScript doPaginateFilaCincoWidget(widgetId,, postType, filterWidget, pageWidget)
 *
 * @param String widgetId
 * @param String postType
 * @param String filterWidget
 * @param String pageWidget
 */
function doPaginateFilaCincoWidget(widgetId, postType, filterWidget, pageWidget){

    //For debug
    //console.log('DEBUG-3');

    //recogemos las variables para controlar que esten seteadas
    if( (typeof widgetId !== 'undefined') && (widgetId !== '') && (widgetId !== null)
        && (typeof postType !== 'undefined') && (postType !== '') && (postType !== null)
        && (typeof filterWidget !== 'undefined') && (filterWidget !== '') && (filterWidget !== null)
        && (typeof pageWidget !== 'undefined') && (pageWidget !== '') && (pageWidget !== null)){

        isSearching = true;

        //generamos el array de parametros para la llamada AJAX
        var parameters = {
            'widgetId': widgetId,
            'postType': postType,
            'secureParameter': true, //parametro de seguridad/control
            'pageWidget': pageWidget,
            'filterWidget': filterWidget
        };

        //obtenemos la altura del div contenedor de datos (como hace el componente original del theme) para que no haya saltos de altura
        var alturaContenedor = jQuery('#row-widget-fila-cinco-' + widgetId).height();

        //obtenemos el HTML del contenedor para reponerlo en caso de error (se repone quitando la img de loading y poniendo el HTML anterior)
        var contenidoHtmlAnterior = jQuery('#row-widget-fila-cinco-' + widgetId).html();

        //vaciamos el contenedor
        jQuery('#row-widget-fila-cinco-' + widgetId).html('');

        //metemos el HTML de la img de loading
        var urlLoadingSpinnerFilaCinco = jQuery('#hidden-imgLoadingFilaCinco').val();
        jQuery('#row-widget-fila-cinco-' + widgetId).html('<img id="imgLoadingFilaCinco" src="'+urlLoadingSpinnerFilaCinco+'" />');

        //establecemos la altura del div (que ahora tiene la img de loading) con la altura que tenia el div con contenido
        jQuery('#row-widget-fila-cinco-' + widgetId).css('height', alturaContenedor);

        //mostramos la img de loading
        jQuery('#imgLoadingFilaCinco').css('display', 'block');

        //hacemos el ajax para obtener los datos a pintar en el front del widget
        $.ajax({
            url: '/wp-content/themes/Newspaper-fibabc-2020/fibabac_includes/widgets/post-fila-cinco-widget.php',
            type: 'post',
            data: parameters,
            success: function( data, textStatus, jQxhr ){

                //For debug
                //console.log('ajax de fila-5 success');
                //console.log(data);

                if( data != ''){

                    //ocultamos la img de loading
                    jQuery('#imgLoadingFilaCinco').css('display', 'none');

                    //dejamos la height en auto y metemos el contenido HTML con los datos
                    jQuery('#row-widget-fila-cinco-' + widgetId).css('height', 'auto');
                    jQuery('#row-widget-fila-cinco-' + widgetId).html(data);

                    //actualizamos el input que nos indica en que numero de página en la que estamos
                    jQuery('#current-page-' + widgetId).val(pageWidget);

                    //si es la primera página...habilitamos o deshabilitamos (hay clase css en theme para eso)
                    if(parseInt(pageWidget) > 1){
                        if( jQuery('#fila-cinco-paginate-prev-' + widgetId).hasClass('ajax-page-disabled') ){
                            jQuery('#fila-cinco-paginate-prev-' + widgetId).removeClass('ajax-page-disabled');
                        }
                    }else{
                        if( !jQuery('#fila-cinco-paginate-prev-' + widgetId).hasClass('ajax-page-disabled') ){
                            jQuery('#fila-cinco-paginate-prev-' + widgetId).addClass('ajax-page-disabled');
                        }
                    }

                    //si es la última página......habilitamos o deshabilitamos (hay clase css en theme para eso)
                    var numPages = jQuery('#fila-cinco-numpages-page-' + widgetId).val();
                    if( parseInt(numPages) == parseInt(pageWidget) ){
                        if( !jQuery('#fila-cinco-paginate-next-' + widgetId).hasClass('ajax-page-disabled') ){
                            jQuery('#fila-cinco-paginate-next-' + widgetId).addClass('ajax-page-disabled');
                        }
                    }else{
                        if( jQuery('#fila-cinco-paginate-next-' + widgetId).hasClass('ajax-page-disabled') ){
                            jQuery('#fila-cinco-paginate-next-' + widgetId).removeClass('ajax-page-disabled');
                        }
                    }

                }else{
                    //si no hay data que mostrar no hariamos nada

                    //For debug
                    //console.log('success-NO-tiene-contenido-que mostrar');
                }

                isSearching = false;
            },
            error: function( jqXhr, textStatus, errorThrown ){
                console.log('AJAX-Fila-Cinco-Error:' + textStatus + '-' + errorThrown);

                //ocultamos la img de loading
                jQuery('#imgLoadingFilaCinco').css('display', 'none');

                //dejamos la height en auto y metemos el contenido HTML con los datos
                jQuery('#row-widget-fila-cinco-' + widgetId).css('height', 'auto');

                //reponemos el contenido HTML que había antes...
                jQuery('#row-widget-fila-cinco-' + widgetId).html(contenidoHtmlAnterior);

                isSearching = false;
            }
        });
    }
}