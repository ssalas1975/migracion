/**
 * Main fibabc js
 * Inicializamos Voonto, logger y vocuser
 * los paths provienen de la plantilla wp-content/themes/Newspaper/fibabac_includes/include_layout_config.php
 */

function initFormFiltrosListados() {
    var $form = Voonto.$('.filtros form'),
        $filtrosTipo = $form.find('.filtro-tipo'),
        $enlacesTipo = $filtrosTipo.find('a'),
        $hiddenTipo = $filtrosTipo.find('select')
    ;

    // Filtro por tipo
    $enlacesTipo.on('click', function(e) {
       e.stopPropagation();
       e.preventDefault();

       var $this = Voonto.$(this);
       var clickedTipo = $this.attr('href') || '';

       if(clickedTipo.indexOf('#') === 0) {
           clickedTipo = clickedTipo.substr(1);
       }

       $hiddenTipo.find('option[value="' + clickedTipo + '"]').prop('selected', true);
       $enlacesTipo.find('div.pastilla').removeClass('negro');

       $this.find('div.pastilla').addClass('negro');

       return false;
    });
}

Voonto.ready.then(function (app) {

    /** Function to get url query string */
    function getUrlParam(name) {
        var hashes = window.location.search.slice(1).split('&');
        var hash;
        for (var i = 0; i < hashes.length; i++) {
            hash = hashes[i].split('=');
            if (hash[0] === name) {
                return hash.length > 1 ? hash[1] : '';
            }
        }
        return null;
    }

    function isEmpty(value) {
        return typeof value === 'undefined' || value === null || value.replace(' ', '') === '';
    }

    /** Load logger */
    const loggerPath = app.lookup('window.vocento.config.fibabc').loggerPath;
    if (typeof loggerPath === 'undefined') {
        throw 'loggerPath in config is empty';
    } else {

        var loggerReady = new Voonto.RSVP.Promise(function (resolve, reject) {
            app.load(loggerPath).then(function () {
                /** logger init **/
                Logger.useDefaults();
                var myHandler = Logger.createDefaultHandler({
                    formatter: function (messages) {
                        messages.unshift('fibabc_debug::');
                    }
                });
                Logger.setHandler(function (messages, context) {
                    myHandler(messages, context);
                });

                /** Change level with require_debug param */
                Logger.setLevel(Logger.WARN);
                if (getUrlParam('fibabc_debug') === '1') {
                    Logger.setLevel(Logger.DEBUG);
                }
                Logger.info('fibabc debug enabled');
                resolve(Logger);
            });
        });
    }


    loggerReady.then(function (Logger) {

        /** load voc user preloader */
        const vocUserPath = app.lookup('window.vocento.config.nibara').vocUserPath;
        if (typeof vocUserPath === 'undefined') {
            Logger.error('[gigya] vocUserPath in config is empty');
        } else {
            app.load(vocUserPath).then(function () {
                Logger.info('[gigya] vocuser loaded');
            });
        }

        /** load comments */
        Logger.info('[comments] begin comments load');
        const commentsPath = app.lookup('window.vocento.config.nibara').commentsPath;
        if (typeof commentsPath === 'undefined') {
            Logger.error('[comments] commentsPath in config is empty');
        } else {
            Logger.info('[comments] script path: ' + commentsPath);
            app.when('vocuser:gigyaready').then(function () {
                Logger.info('[comments] gigya promise resolved');
                app.load(commentsPath).then(function () {
                    Logger.info('[comments] comments loaded');
                });

            });
        }

        const fibabcEndpoint = app.lookup('window.vocento.config.fibabc').fibabcPath;

        // ejemplo respuesta {"success":true,"items":{"412":{"post_id":412,"total_view":2,"today_view":1}}}
        const pageViewEndpoint = app.lookup('window.vocento.config.fibabc').pageViewCountPath;
        Logger.info('[fibabc] Page view counter endpoint: ' + pageViewEndpoint);

        var currentPostId = app.lookup('vocento.content.post').id || '';
        var $contadorAccesos = Voonto.$('.td-review .accesos strong'),
            hasContadorAccesos = $contadorAccesos.length > 0;

        if(false === isEmpty(currentPostId)) {
            Logger.info('[fibabc] Registrando visita de página...');
            Voonto.$.get(pageViewEndpoint + '/increase/' + currentPostId)
                .done(function(response) {
                    if(response.success === true) {
                        var accesos = response.items[currentPostId].total_view;
                        Logger.info('[fibabc] Visita de página registrada. Total visitas acumuladas: ' + accesos);

                        if(hasContadorAccesos) {
                            $contadorAccesos.html(accesos);
                        }
                    }else {
                        Logger.error('[fibabc] Ocurrió un error al registrar la visita a la página');
                    }

                })
                .fail(function(error) {
                    Logger.error('[fibabc] Ocurrió un error al registrar la visita a la página');
                });
        }

        var videoId = app.lookup('vocento.content.post').videoId;
        var $contadorReproducciones = Voonto.$('.td-review .reproducciones strong'),
            hasContadorReproducciones = $contadorReproducciones.length > 0;

        if(false === isEmpty(videoId) && hasContadorReproducciones) {
            Logger.info('[fibabc] Obteniendo reproducciones de BC. Video: ' + videoId);

            Voonto.$.post(fibabcEndpoint + '/content/video_views', {id: videoId})
                .done(function(response) {
                    if(response.status === 'success') {
                        var reproducciones = response.payload.views;

                        Logger.info('[fibabc] Total reproducciones obtenido: ' + reproducciones);

                        $contadorReproducciones.html(reproducciones);
                        return;
                    }

                  Logger.error('[fibabc] Ocurrió al obtener el número de reproducciones');
                })
                .fail(function(err) {
                  Logger.error('[fibabc] Ocurrió al obtener el número de reproducciones');
                });

        }

        initFormFiltrosListados();
    });



});