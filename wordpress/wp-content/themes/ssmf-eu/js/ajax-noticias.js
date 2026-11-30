jQuery(document).ready(function($) {
    var button = $('#cargar-mas');

    button.on('click', function() {
        var $btn = $(this);
        var currentPage = parseInt( $btn.data('page') );
        var maxPages = parseInt( $btn.data('max') );
        var nextPage = currentPage + 1;

        // Seguridad: si ya no hay más, quitamos
        if ( nextPage > maxPages ) {
            $btn.remove();
            return;
        }

        $.ajax({
            url: ajaxNoticias.ajaxurl,
            type: 'POST',
            data: {
                action: 'cargar_mas_noticias',
                page: nextPage
            },
            beforeSend: function() {
                $btn.prop('disabled', true).text('Cargando...');
            },
            success: function(response) {
                if ( $.trim(response) !== '' ) {
                    $('#contenedor-noticias').append(response);

                    // Actualiza dato de la página actual
                    $btn.data('page', nextPage);

                    // Si hemos llegado al final, quitar el botón
                    if ( nextPage >= maxPages ) {
                        $btn.remove();
                    } else {
                        $btn.prop('disabled', false).text('Cargar más noticias');
                    }

                } else {
                    // no hay más resultados
                    $btn.remove();
                }
            },
            error: function() {
                $btn.prop('disabled', false).text('Error. Intentar de nuevo');
            }
        });
    });
});
