/**
 * Main Filtros/Destacados Widget
 * Gestionamos los Filtros (y paginación correspondiente) del widget "Destacados_Widget_Vocento"
 * haciendo llamadas AJAX al script "/widgets/post-destacados-widget.php"
 */

var isSearching = false;

jQuery(document).ready(function() {

    jQuery('a.enlace-mod-destacados').on('click', function() {

        var widgetId = jQuery(this).data('widget-id');
        //var filterValue = jQuery(this).data('td_filter_value');
        var filterValue = jQuery(this).attr('data-td_filter_value');
        var postType = jQuery('.widget_destacados_vocento_' + widgetId).data('post-type');
        var titleWidget = jQuery('.widget_destacados_vocento_title_' + widgetId).text();
        //cada filter elegido muestra elementos desde la página 1
        var pageWidget = 1;

        //For debug
        // console.log('enlace-mod-destacados-->' + widgetId);
        // console.log('WIDGET-ID:' + widgetId);
        // console.log('WIDGET-filterValue:' + filterValue);
        // console.log('WIDGET-postType:' + postType);
        // console.log('WIDGET-titleWidget:' + titleWidget);
        // console.log('WIDGET-pageWidget:' + pageWidget);

        //marcado en color del filtro seleccionado
        jQuery('.filter-destacados-' + widgetId).each(function(index, element) {
            if(filterValue == jQuery(element).attr('data-td_filter_value')){
                if(!jQuery(element).hasClass('filtroseleccionado')){
                    jQuery(element).addClass('filtroseleccionado');
                }
            }else{
                if(jQuery(element).hasClass('filtroseleccionado')){
                    jQuery(element).removeClass('filtroseleccionado')
                }
            }
        });

        if( filterValue == '30_mas_vistos' ){
            var postTypeNameForlistados = jQuery('.widget_destacados_vocento_' + widgetId).data('name-for-listados');
            //en este filter se redirige a listados
            window.location.href = '/novena-edicion/listados/?orden=' + filterValue + '&tipo=' + postTypeNameForlistados;
        }else{

            if(isSearching == false){
                //console.log('1-ajax-para-filterValue:' + filterValue);
                doFilterDestacadosWidget(widgetId, filterValue, postType, titleWidget, pageWidget);
            }


        }
    });

    jQuery(document).on('click', 'a.enlace-pagination-mod-destacados', function() {

        //For debug
        //console.log('DEBUG-1');

        if( !jQuery(this).hasClass('ajax-page-disabled') ){

            //For debug
            //console.log('DEBUG-2');

            var widgetId = jQuery(this).data('widget-id');
            //var filterValue = jQuery(this).data('td_filter_value');
            var filterValue = jQuery(this).attr('data-td_filter_value');
            var postType = jQuery('.widget_destacados_vocento_' + widgetId).data('post-type');
            var titleWidget = jQuery('.widget_destacados_vocento_title_' + widgetId).text();
            var pageWidget = jQuery('#current-page-' + widgetId).val();

            //For debug
            // console.log('enlace-pagination-mod-destacados-->' + widgetId);
            // console.log('WIDGET-ID:' + widgetId);
            // console.log('WIDGET-filterValue:' + filterValue);
            // console.log('WIDGET-postType:' + postType);
            // console.log('WIDGET-titleWidget:' + titleWidget);
            // console.log('WIDGET-pageWidget:' + pageWidget);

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
                //console.log('2-ajax-para-filterValue:' + filterValue);
                doFilterDestacadosWidget(widgetId, filterValue, postType, titleWidget, pageWidget);
            }


        }else{
            //Si estamos en la primera página y se clicka en boton de prev ...no hacemos nada
            //Si estamos en la última página y se clicka en boton de next ...no hacemos nada

            //For debug
            //console.log('NO HARIAMOS NADA AQUI');
        }
    });
});

/**
 * JavaScript doFilterDestacadosWidget(widgetId, filterValue, postType)
 *
 * @param String widgetId
 * @param String filterValue - Filtro seleccionado
 * @param String postType
 * @param String titleWidget
 * @param String pageWidget
 */
function doFilterDestacadosWidget(widgetId, filterValue, postType, titleWidget, pageWidget){

    //For debug
    //console.log('DEBUG-3');

    //recogemos las variables para controlar que esten seteadas
    if( (typeof widgetId !== 'undefined') && (widgetId !== '') && (widgetId !== null)
        && (typeof filterValue !== 'undefined') && (filterValue !== '') && (filterValue !== null)
        && (typeof postType !== 'undefined') && (postType !== '') && (postType !== null)
        && (typeof titleWidget !== 'undefined') && (titleWidget !== '') && (titleWidget !== null)
        && (typeof pageWidget !== 'undefined') && (pageWidget !== '') && (pageWidget !== null)){

        isSearching = true;

        var widgetName = '';
        if(jQuery('.widget_destacados_vocento_block_inner_' + widgetId).hasClass('filmoteca')){
            widgetName = 'filmoteca';
        }else{
            widgetName = 'destacados';
        }

        //generamos el array de parametros para la llamada AJAX
        var parameters = {
            'widgetId': widgetId,
            'filterValue': filterValue,
            'postType': postType,
            'widgetName' : widgetName,
            'secureParameter': true, //parametro de seguridad/control
            'titleWidget': titleWidget,
            'pageWidget': pageWidget
        };

        //obtenemos la altura del div contenedor de datos (como hace el componente original del theme) para que no haya saltos de altura
        var alturaContenedor = jQuery('.widget_destacados_vocento_block_inner_' + widgetId).height();

        //obtenemos el HTML del contenedor para reponerlo en caso de error (se repone quitando la img de loading y poniendo el HTML anterior)
        var contenidoHtmlAnterior = jQuery('.widget_destacados_vocento_block_inner_' + widgetId).html();

        //vaciamos el contenedor
        jQuery('.widget_destacados_vocento_block_inner_' + widgetId).html('');

        //metemos el HTML de la img de loading
        var urlLoadingSpinner = jQuery('#hidden-imgLoadingDestacados').val();
        jQuery('.widget_destacados_vocento_block_inner_' + widgetId).html('<img id="imgLoadingDestacados" src="'+urlLoadingSpinner+'" />');

        //establecemos la altura del div (que ahora tiene la img de loading) con la altura que tenia el div con contenido
        jQuery('.widget_destacados_vocento_block_inner_' + widgetId).css('height', alturaContenedor);

        //mostramos la img de loading
        jQuery('#imgLoadingDestacados').css('display', 'block');

        //hacemos el ajax para obtener los datos a pintar en el front del widget
        $.ajax({
            url: '/wp-content/themes/Newspaper-fibabc/fibabac_includes/widgets/post-destacados-widget.php',
            type: 'post',
            data: parameters,
            success: function( data, textStatus, jQxhr ){

                //For debug
                // console.log('ajax de destacados success');
                // console.log(data);

                if( data != ''){

                    //ocultamos la img de loading
                    jQuery('#imgLoadingDestacados').css('display', 'none');

                    //dejamos la height en auto y metemos el contenido HTML con los datos
                    jQuery('.widget_destacados_vocento_block_inner_' + widgetId).css('height', 'auto');
                    jQuery('.widget_destacados_vocento_block_inner_' + widgetId).html(data);

                    //actualizamos el input que nos indica en que numero de página en la que estamos
                    jQuery('#current-page-' + widgetId).val(pageWidget);

                    //si es la primera página...habilitamos o deshabilitamos (hay clase css en theme para eso)
                    if(parseInt(pageWidget) > 1){
                        if( jQuery('#paginate-prev-' + widgetId).hasClass('ajax-page-disabled') ){
                            jQuery('#paginate-prev-' + widgetId).removeClass('ajax-page-disabled');
                        }
                    }else{
                        if( !jQuery('#paginate-prev-' + widgetId).hasClass('ajax-page-disabled') ){
                            jQuery('#paginate-prev-' + widgetId).addClass('ajax-page-disabled');
                        }
                    }

                    //si es la última página......habilitamos o deshabilitamos (hay clase css en theme para eso)
                    var numPages = jQuery('#numpages-page-' + widgetId).val();
                    if( parseInt(numPages) == parseInt(pageWidget) ){
                        if( !jQuery('#paginate-next-' + widgetId).hasClass('ajax-page-disabled') ){
                            jQuery('#paginate-next-' + widgetId).addClass('ajax-page-disabled');
                        }
                    }else{
                        if( jQuery('#paginate-next-' + widgetId).hasClass('ajax-page-disabled') ){
                            jQuery('#paginate-next-' + widgetId).removeClass('ajax-page-disabled');
                        }
                    }

                    //actualizamos el filterValue que tenemos disponible en los paginadores
                    //para dar valor a la variable "filterValue" (necesaria en llamada AJAX para saber que filtro se está eligiendo o paginando)

                    //console.log('damos valor al paginador:' + filterValue);
                    jQuery('#paginate-next-' + widgetId).attr('data-td_filter_value', filterValue);
                    jQuery('#paginate-prev-' + widgetId).attr('data-td_filter_value', filterValue);

                    //console.log('hemos dado valor al paginador-' + filterValue + ' y es:' + jQuery('#paginate-next-' + widgetId).attr('data-td_filter_value') + ' y ' +jQuery('#paginate-prev-' + widgetId).attr('data-td_filter_value'));

                }else{
                    //si no hay data que mostrar no hariamos nada

                    //For debug
                    //console.log('success-NO-tiene-contenido-que mostrar');
                }

                isSearching = false;
            },
            error: function( jqXhr, textStatus, errorThrown ){
                console.log('AJAX-Destacados-Error:' + textStatus + '-' + errorThrown);

                //ocultamos la img de loading
                jQuery('#imgLoadingDestacados').css('display', 'none');

                //dejamos la height en auto y metemos el contenido HTML con los datos
                jQuery('.widget_destacados_vocento_block_inner_' + widgetId).css('height', 'auto');

                //reponemos el contenido HTML que había antes...
                jQuery('.widget_destacados_vocento_block_inner_' + widgetId).html(contenidoHtmlAnterior);

                isSearching = false;
            }
        });
    }
}