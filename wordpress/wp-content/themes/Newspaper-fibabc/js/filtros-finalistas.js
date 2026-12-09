/**
 * Main Filtros/Anclas - Finalistas
 * Gestionamos los Filtros/Anclas de Finalistas
 */
var pageURL;

jQuery(document).ready(function() {
    pageURL = jQuery(location).attr('href');
    if( pageURL.indexOf('/finalistas/') !== -1 ){

        //generamos el html del combo de filtros de cada concurso que se muestra
        jQuery(".titulo-conjunto-premios").each(function(index, element) {

                var strSelectCombo = '<span class="spanTextoSelect">Selecciona el premio:</span><select class="filter-select elemento-filtros">';
                var claveConcurso = jQuery(element).attr('id');

                strSelectCombo += '<option data-value-concurso="'+claveConcurso+'" value="todos">VER TODOS</option>';
                jQuery('.titulo-premio.' + claveConcurso).each(function(indice, elemento) {
                    var titlePremio = jQuery(elemento).data('title-premio');
                    var keyPremio = jQuery(elemento).attr('id');
                    strSelectCombo += '<option data-value-concurso="'+claveConcurso+'" value="' + keyPremio + '">' + titlePremio + '</option>';
                });

                strSelectCombo += '</select>';
                jQuery('span.spanFilterPlace.' + claveConcurso).html(strSelectCombo);
        });

        //asignamos un comportamiento en el onchange de los combos de filtros
        jQuery('select.filter-select').on('change', function() {
            var concurso = jQuery(this).find(":selected").data('value-concurso');
            //console.log('manage-concurso:' + concurso + '+' + this.value);
            manageFilterSelect(concurso, this.value);
        });

        //añadimos la clase titulo-bordeado a todos los titulos excepto al primero y a los que tengan la clase padding-menor (que estarán vacios)
        jQuery(".caja").each(function(index, element) {
            jQuery(element).find('.titulo-premio').each(function(indice, elemento)  {
                if(!jQuery(elemento).hasClass('padding-menor')){
                    if(indice > 0){
                        jQuery(elemento).addClass('titulo-bordeado');
                    }
                }
            });
        });
    }
});

/**
 * JavaScript manageFilterSelect(concurso, valueSelected)
 *
 * @param String concurso - Concurso
 * @param String valueSelected - Valor seleccionado del <select>
 * @return boolean
 */
function manageFilterSelect(concurso, valueSelected){

    if(valueSelected == 'todos'){
        jQuery('.td-block-span12.' + concurso).each(function(index, element) {
            jQuery(element).show();
        });
    }else{
        jQuery('.td-block-span12.' + concurso).each(function(index, element) {
            if(!jQuery(element).hasClass(valueSelected)){
                jQuery(element).hide();
            }else{
                jQuery(element).show();
            }
        });
    }
    return true;
}
