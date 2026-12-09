/**
 * Main Filtros Busqueda Widget js
 * Gestionamos los Filtros Busqueda
 */
var pageURL;
var ordenParam;
var paramsObject;
var hayParamOrden = false;

jQuery(document).ready(function() {

    jQuery("#td-header-search").on('change keyup', function() {
        if(!this.value){
            jQuery('a#a-cierre-filtros-lupa-header').css('display', 'none');
        }else{
            jQuery('a#a-cierre-filtros-lupa-header').css('display', 'block');
        }
    });
    jQuery('div.cierre-filtros-lupa-header').on('click', function() {
        deleteHeaderSearchBox();
    });

    if(jQuery('#td-header-search').val() == ''){
        jQuery('#a-cierre-filtros-lupa-header').css('display', 'none');
    }

    jQuery("#td-header-search-mob").on('change keyup', function() {
        if(!this.value){
            //console.log('#td-header-search-mob - none');
            jQuery('a#a-cierre-filtros-mob').css('display', 'none');
        }else{
            //console.log('#td-header-search-mob - block');
            jQuery('a#a-cierre-filtros-mob').css('display', 'block');
        }
    });
    jQuery('div.cierre-filtros-mob').on('click', function() {
        deleteHeaderSearchBoxMob();
    });
    if(jQuery('#td-header-search-mob').val() == ''){
        jQuery('a#a-cierre-filtros-mob').css('display', 'none');
    }

    jQuery('.boton-busqueda-mob').on('click', function() {
        sendFormMobile();
    });

    pageURL = jQuery(location).attr('href');
    if( (pageURL.indexOf('/listados/') !== -1) && (jQuery('select[name="orden"]').is(':visible'))  ){

        //opacity para la lupa del menu en esta página y deshabilitar el onclick de la misma
        jQuery('#td-header-search-button').css('opacity', '0.2');

        jQuery("#cajaTexto").on('change keyup', function() {
            if(!this.value){
                jQuery('a#a-cierre-filtros').css('display', 'none');
            }else{
                jQuery('a#a-cierre-filtros').css('display', 'block');
            }
        });

        if(jQuery("#cajaTexto").val() !== ''){
            jQuery('#cajaTexto').trigger('change');
        }

        jQuery('.filterResults').on('click', function() {
            showAllFilters();
        });

        jQuery('div.cierre-filtros').on('click', function() {
            deleteSearchBox();
        });

        jQuery('div.listados-filtro-cierre').on('click', function() {
            var filterToRemove = jQuery(this).data('filter');
            var filterType= jQuery(this).data('filter-type');
            deleteFilter(filterType, filterToRemove);
        });

        jQuery('div#listados-redesm').on('click', function() {
            var actionToSend = jQuery(this).data('action');
            window.location.href= actionToSend;
            return true;
        });

        jQuery('div#listados-redesf').on('click', function() {
            var left  = ($(window).width()/2)-(900/2);
            var top   = ($(window).height()/2)-(600/2);

            var actionToSend = jQuery(this).data('action');
            window.open(actionToSend, 'popup', 'height=600,width=900,toolbar=no,top=' + top + ', left=' + left);
            return true;
        });

        jQuery('div#listados-redest').on('click', function() {
            var left  = ($(window).width()/2)-(900/2);
            var top   = ($(window).height()/2)-(600/2);

            var actionToSend = jQuery(this).data('action');
            window.open(actionToSend, 'popup', 'height=600,width=900,toolbar=no,top=' + top + ', left=' + left);
            return true;
        });

        jQuery('div#listados-redesw').on('click', function() {
            if (/Android|webOS|iPhone|iPad|iPod|BlackBerry|IEMobile|Opera Mini/i.test(navigator.userAgent)) {
                var left  = ($(window).width()/2)-(900/2);
                var top   = ($(window).height()/2)-(600/2);
                var actionToSend = jQuery(this).data('action');
                window.open(actionToSend, 'popup', 'height=600,width=900,toolbar=no,top=' + top + ', left=' + left);
            }else{
                alert("Compartir en Whatsapp no está disponible.");
            }
            return true;
        });

        //gestionamos botón de "Borar todos los filtros"
        jQuery('a#clear-filters-link').on('click', function() {
            clearAllFilters();
        });

        //gestionamos las pastillas de los tipos de cortos
        jQuery('a.enlacePastilla').on('click', function() {
            marcarPastillaDiv(jQuery(this).data('href'));
        });

        jQuery("select[name='pais'], select[name='categoria']").on('change', function() {
            manageAutoFiltersCombos(this);
        });

        jQuery("input[type='checkbox'][name='genero[]']").change(function() {
            manageAutoFiltersCheckBox(this.value, this.value);
        });

        jQuery("input.filtros_mas[type='checkbox']").change(function() {
            var checked = this.checked;
            var name = jQuery(this).attr('name');
            manageAutoFiltersCheckBoxMas(checked, name);
        });

        jQuery('.boton-busqueda').on('click', function() {
            sendFormListado();
        });

        ordenParam = jQuery('input:hidden[name=orden]').val();
        jQuery('select[name="orden"]').on('change', function() {
            ordenParam = jQuery('input:hidden[name=orden]').val();
            manageFilterCombo(this.value);
        });

        var parametros = getUrlParameters();
        var paisSelected = '';
        for (var key in parametros) {
            if(key === 'pais'){
                paisSelected = parametros[key];
            }
        }

        if( (typeof paisSelected !== 'undefined') && (paisSelected !== '') && (paisSelected !== null) ){
            jQuery("select[name='pais']").find("option[value='"+paisSelected+"']").attr("selected", true);
        }else{
            jQuery("select[name='pais']").find("option[value='selecciona']").attr("selected", true);
        }
    }
});


/**
 * JavaScript manageAutoFiltersCheckBox(checked, value)
 *
 * @param boolean checked
 * @param string value
 * @param boolean
 */
function manageAutoFiltersCheckBox(checked, value){
    if(checked) {
        jQuery('.listados-filtro-caja[data-filter-type="genero"][data-filter="'+value+'"]').css('display', 'inline-block');
    }else{
        jQuery('.listados-filtro-caja[data-filter-type="genero"][data-filter="'+value+'"]').css('display', 'none');
    }
    jQuery(".boton-busqueda").trigger("click");
    return checked;
}


/**
 * JavaScript manageAutoFiltersCheckBoxMas(checked, value)
 *
 * @param boolean checked
 * @param string value
 * @param boolean
 */
function manageAutoFiltersCheckBoxMas(checked, name){
    if(checked) {
        jQuery('.listados-filtro-caja[data-filter-type="mas"][data-filter="'+name+'"]').css('display', 'inline-block');
    }else{
        jQuery('.listados-filtro-caja[data-filter-type="mas"][data-filter="'+name+'"]').css('display', 'none');
    }
    jQuery(".boton-busqueda").trigger("click");
    return checked;
}


/**
 * JavaScript manageAutoFiltersCombos(element)
 *
 * @param HTML element
 * @return boolean
 */
function manageAutoFiltersCombos(element){

    var nameSelect = jQuery(element).attr('name');
    var valueSelect = jQuery(element).val();
    var selectText = jQuery(element).find("option[value='"+valueSelect+"']").text();

    if(nameSelect == 'pais'){
        jQuery('.listados-filtro-caja[data-filter-type="'+nameSelect+'"]').attr('data-filter', valueSelect);
        jQuery('.listados-filtro-caja[data-filter-type="'+nameSelect+'"]').html('');
        jQuery('.listados-filtro-caja[data-filter-type="'+nameSelect+'"]').html('<div data-filter-type="' + nameSelect + '" data-filter="'+valueSelect+'" class="listados-filtro-cierre">X</div>' +selectText );
        jQuery('.listados-filtro-caja[data-filter-type="'+nameSelect+'"][data-filter="'+valueSelect+'"]').css('display', 'inline-block');
    }

    if(nameSelect == 'categoria'){
        jQuery('.listados-filtro-caja[data-filter-type="'+nameSelect+'"]').css('display', 'none');
        jQuery('.listados-filtro-caja[data-filter-type="'+nameSelect+'"][data-filter="'+valueSelect+'"]').css('display', 'inline-block');
    }
    jQuery(".boton-busqueda").trigger("click");
    return true;
}

/**
 * JavaScript showAllFilters()
 *
 * @return void
 */
function showAllFilters(){
    // var strVisibility = jQuery('#container-filtros-buscador').css('visibility');
    // if(strVisibility == 'visible'){
    //     jQuery('#container-filtros-buscador').css('visibility', 'hidden');
    // }else{
    //     jQuery('#container-filtros-buscador').css('visibility', 'visible');
    // }
    var strVisibility = jQuery('#container-filtros-buscador').css('display');
    if(strVisibility == 'block'){
        jQuery('#container-filtros-buscador').css('display', 'none');
    }else{
        jQuery('#container-filtros-buscador').css('display', 'block');
    }
}


/**
 * JavaScript deleteFilter(filterType, filterToRemove)
 *
 * @return boolean
 */
function deleteFilter(filterType, filterToRemove){

    var returnValue = false;
    switch(filterType){
        case "tipo":
            if(filterToRemove == '60seg' || filterToRemove == 'cortometrajes' || filterToRemove == 'icortos'){
                jQuery("select[name='tipo']").find("option[value='"+filterToRemove+"']").attr("selected", false);
                jQuery("div.pastilla.negro").each(function(index, element) {
                    jQuery(element).removeClass('negro');
                });
                jQuery('.pastilla-todos').addClass('negro');
                jQuery("select[name='tipo']").find("option[value='todos']").attr("selected", true);
            }
            jQuery('.listados-filtro-caja[data-filter-type="'+filterType+'"][data-filter="'+filterToRemove+'"]').css('display', 'none');
            jQuery(".boton-busqueda").trigger("click");
            returnValue = true;
            break;

        case "categoria":
            jQuery('.listados-filtro-caja[data-filter-type="'+filterType+'"][data-filter="'+filterToRemove+'"]').css('display', 'none');
            jQuery("select[name='categoria']").find("option[value='']").prop("selected", true);
            jQuery(".boton-busqueda").trigger("click");
            returnValue = true;
            break;

        case "genero":
            jQuery('.listados-filtro-caja[data-filter-type="'+filterType+'"][data-filter="'+filterToRemove+'"]').css('display', 'none');
            jQuery("input[type='checkbox'][name='genero[]'][value='"+filterToRemove+"']").prop('checked', false);
            jQuery(".boton-busqueda").trigger("click");
            returnValue = true;
            break;

        case "pais":
            jQuery('.listados-filtro-caja[data-filter-type="'+filterType+'"][data-filter="'+filterToRemove+'"]').css('display', 'none');
            jQuery("select[name='pais']").find("option[value='selecciona']").prop("selected", true);
            jQuery(".boton-busqueda").trigger("click");
            returnValue = true;
            break;

        case "mas":
            jQuery('.listados-filtro-caja[data-filter-type="'+filterType+'"][data-filter="'+filterToRemove+'"]').css('display', 'none');
            jQuery("input[type='checkbox'][name='"+filterToRemove+"']").prop('checked', false);
            jQuery(".boton-busqueda").trigger("click");
            returnValue = true;
            break;

        case "ranking":
            jQuery('.listados-filtro-caja[data-filter-type="'+filterType+'"][data-filter="'+filterToRemove+'"]').css('display', 'none');
            //console.log('quitamos la class ranking-marcado al li con id=#' + filterToRemove);
            if(jQuery('li#'+ filterToRemove).hasClass('ranking-marcado')){
                jQuery('li#'+ filterToRemove).removeClass('ranking-marcado');
            }
            jQuery(".boton-busqueda").trigger("click");
            returnValue = true;
            break;

        default:
            returnValue = false;
            break;
    }
    return returnValue;
}


/**
 * JavaScript clearAllFilters()
 *
 * @return boolean
 */
function clearAllFilters(){

    //limpiamos la caja de texto de busqueda
    jQuery("input[name='texto']").val('');

    //inicio: desmarcamos todas las pastillas de tipos (menos la de "ver todos")
    jQuery("div.pastilla.negro").each(function(index, element) {
        jQuery(element).removeClass('negro');
    });
    if(!jQuery('div.pastilla-todos').hasClass('negro')){
        jQuery('div.pastilla-todos').addClass('negro');
    }
    jQuery("select[name='tipo']").find("option[value='todos']").prop("selected", true);
    //fin: desmarcamos todas las pastillas de tipos (menos la de "ver todos")

    // desmarcamos select de categoria
    jQuery("select[name='categoria']").find("option[value='']").prop("selected", true);

    //checkboxes de Generos
    jQuery.each(jQuery("input[type='checkbox'][name='genero[]']:checked"), function(){
        jQuery(this).prop("checked", false);
    });

    // desmarcamos select de pais
    jQuery("select[name='pais']").find("option[value='selecciona']").prop("selected", true);

    //checkboxes de MAS
    jQuery('input.filtros_mas[type="checkbox"]').each(function(index, element) {
        jQuery(element).prop("checked", false);
    });

    //filtros automaticos
    jQuery('.listados-filtro-caja').css('display', 'none');

    jQuery(".boton-busqueda").trigger("click");
    return true;
}


/**
 * JavaScript marcarPastillaDiv(dataHref)
 *
 * @param String dataHref
 * @return void
 */
function marcarPastillaDiv(dataHref) {
    //desmarcamos todas...
    $("div.pastilla").each(function(index, element) {
        $(element).removeClass('negro');
    });
    //...y marcamos la pastilla seleccionada (y su option del select oculto)
    jQuery('div.pastilla-' + dataHref).toggleClass('negro');
    jQuery("select[name='tipo']").find("option[value='"+dataHref+"']").attr("selected", true);

    //en caso de marcar en "todos" deshabilitamos el option de 30_mas vistos
    //ABCFIB-135 - Deshabilitar filtro en ordenación de "30 más vistos" si está marcado "TODOS"
    if(dataHref == 'todos'){
        jQuery("select[name='orden']").find("option[value='30_mas_vistos']").prop("disabled", "disabled");
        jQuery("select[name='orden']").find("option[value='30_mas_vistos']").toggleClass("option-disabled");
    }else{
        jQuery("select[name='orden']").find("option[value='30_mas_vistos']").prop("disabled", "");
        jQuery("select[name='orden']").find("option[value='30_mas_vistos']").toggleClass("option-disabled");
    }

    //marcado de los items de filtros automaticos - listados-filtro-caja
    $("div.listados-filtro-caja").each(function(index, elemento) {
        $(elemento).css('display', 'none');
    });
    $("div.listados-filtro-caja[data-filter='"+dataHref+"']").css('display', 'inline-block');
    jQuery('.boton-busqueda').trigger('click');
}


/**
 * JavaScript manageFilterCombo(valueSelected)
 *
 * @param String valueSelected - Valor seleccionado del <select>
 * @return boolean
 */
function manageFilterCombo(valueSelected){

    var strOrden = 'orden=' + valueSelected;
    var paramsURL = jQuery('#url-params').val();
    var strFinalURL = '';

    var res = paramsURL.split("&");
    for (var key in res) {
        //console.log('key:' + key + '' + res[key]);
        if (res[key].includes('orden=')) {
            //si habia un orden seleccinado lo actualizamos
            res[key] = strOrden;
        }
        if( key == 0){
            strFinalURL += '?' + res[key];
        }else{
            strFinalURL += '&' + res[key];
        }
    }

    //si en este punto no habia un orden seleccinado lo añadimos con el seleccionado en este momento
    if(!strFinalURL.includes('orden=')){
        strFinalURL += '&' + strOrden;
    }
    //console.log('strFinalURL:'  + '/listados/' +   strFinalURL);
    window.location.href = '/listados/' +   strFinalURL;
    return true;
}


/**
 * JavaScript createURLSymbol(strAction, paramName, paramName)
 *
 * @param String strAction - String inicial (donde se concatenarán los params)
 * @param String paramName - Nombre del param
 * @param String|Int paramName - Valor del param
 * @return String
 */
function createURLSymbol(strAction, paramName, paramValue){
    if(strAction == '?'){
        strAction += paramName + '=' + paramValue;
    }else{
        strAction += '&' + paramName + '=' + paramValue;
    }
    return strAction;
}


/**
 * JavaScript deleteSearchBox()
 * @return void
 */
function deleteSearchBox(){
    jQuery('#cajaTexto').val('');
}

/**
 * JavaScript deleteHeaderSearchBox()
 * @return void
 */
function deleteHeaderSearchBox(){
    jQuery('#td-header-search').val('');
    jQuery('a#a-cierre-filtros-lupa-header').css('display', 'none');
}

/**
 * JavaScript deleteHeaderSearchBoxMob()
 * @return void
 */
function deleteHeaderSearchBoxMob(){
    jQuery('#td-header-search-mob').val('');
    jQuery('a#a-cierre-filtros-mob').css('display', 'none');
}

/**
 * JavaScript sendFormMobile () - Envía el form de búsqueda de lupa en mobile
 * @return boolean
 */
function sendFormMobile (){
    if(jQuery('#td-header-search-mob').val() !== ''){
        jQuery('#form-search-mob').prop('action', '/listados/?texto=' + jQuery('#td-header-search-mob').val());
        jQuery('#form-search-mob').submit();
    }
    return false;
}
/**
 * JavaScript sendFormListado () - Genera el query_string que se envía desde el form
 * @return boolean
 */
function sendFormListado (){

    var returnValue = false;
    var strAction = '?';
    var inputTexto = jQuery("#cajaTexto").val();
    var selectTipo = jQuery("select[name='tipo']").val();
    var selectCategoria = jQuery("select[name='categoria']").val();

    //añadimos el param del orden que esté seleccionado...
    strAction = createURLSymbol(strAction, 'orden', ordenParam);

    //recogemos los generos seleccionados...
    var generos = [];
    $.each($("input[type='checkbox'][name='genero[]']:checked"), function(){
        generos.push($(this).val());
    });
    var generosStr =  generos.join(",");

    //recogemos el pais+categoria+seccion-mas que esten seleccionados...
    var selectPais = jQuery("select[name='pais']").val();
    var americaLatina = jQuery("input[type='checkbox'][name='corto_america_latina']").prop('checked');
    var noEstrenadoEsp = jQuery("input[type='checkbox'][name='estrenado_en_espana']").prop('checked');
    var cortoEspFiccion = jQuery("input[type='checkbox'][name='corto_espanol_ficcion']").prop('checked');
    var cortoAnimacion = jQuery("input[type='checkbox'][name='corto_animacion']").prop('checked');
    // var editadoKinemaster = jQuery("input[type='checkbox'][name='editado_con_kinemaster']").prop('checked');

    //generamos la query_string necesaria con los valores seleccionados...
    if( (typeof inputTexto !== 'undefined') && (inputTexto !== '') && (inputTexto !== null) ){
        strAction = createURLSymbol(strAction, 'texto', inputTexto);
    }

    if( (typeof selectTipo !== 'undefined') && (selectTipo !== '') && (selectTipo !== null) ){
        strAction = createURLSymbol(strAction, 'tipo', selectTipo);
    }

    if( (typeof selectPais !== 'undefined') && (selectPais !== '') && (selectPais !== 'selecciona') && (selectPais !== null) ){
        strAction = createURLSymbol(strAction, 'pais', selectPais);
    }

    if( (typeof selectCategoria !== 'undefined') && (selectCategoria !== '') && (selectCategoria !== null) ){
        strAction = createURLSymbol(strAction, 'categoria', selectCategoria);
    }

    if( (typeof americaLatina !== 'undefined') && (americaLatina == true) ){
        strAction = createURLSymbol(strAction, 'corto_america_latina', 1);
    }

    if( (typeof noEstrenadoEsp !== 'undefined') && (noEstrenadoEsp == true) ){
        strAction = createURLSymbol(strAction, 'estrenado_en_espana', 1);
    }

    if( (typeof cortoEspFiccion !== 'undefined') && (cortoEspFiccion == true) ){
        strAction = createURLSymbol(strAction, 'corto_espanol_ficcion', 1);
    }

    if( (typeof cortoAnimacion !== 'undefined') && (cortoAnimacion == true) ){
        strAction = createURLSymbol(strAction, 'corto_animacion', 1);
    }

    // if( (typeof editadoKinemaster !== 'undefined') && (editadoKinemaster == true) ){
    //     strAction = createURLSymbol(strAction, 'editado_con_kinemaster', 1);
    // }

    if(generosStr != ''){
        strAction = createURLSymbol(strAction, 'genero', generosStr);
    }

    if( strAction !== '?'){
        window.location.href = '/listados/' + strAction;
        returnValue = true;
    }
    return returnValue;
}


/**
 * JavaScript getUrlParameters(property)
 *
 * @param String property - Parametro que se quiere obtener
 * @return String|Object Si se proporciona una property se devuleve el valor de la misma (si no...se devuelve un objeto con todos los params)
 */
function getUrlParameters( property ) {
    var params = {};
    var search = decodeURIComponent( window.location.href.slice( window.location.href.indexOf( '?' ) + 1 ) );
    var keyValues = search.split( '&' );
    keyValues.forEach( function( val, key ) {
        var partes = val.split( '=', 2 );
        params[ partes[ 0 ] ] = partes[ 1 ];
    } );
    return ( property && property in params ) ? params[ property ] : params;
}