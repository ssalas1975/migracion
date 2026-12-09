/**
 * Main fibabc js
 * los paths provienen de la plantilla wp-content/themes/Newspaper/fibabac_includes/include_layout_config.php
 */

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

function initLogger() {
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
}

(function($) {
  $(document).ready(function() {
    /** logger init **/
    initLogger();


    const fibabcEndpoint = vocento.config.fibabc.fibabcPath;

    // ejemplo respuesta {"success":true,"items":{"412":{"post_id":412,"total_view":2,"today_view":1}}}
    const pageViewEndpoint = vocento.config.fibabc.pageViewCountPath;
    Logger.info('[fibabc] Page view counter endpoint: ' + pageViewEndpoint);

    var currentPostId = vocento.content.post.id || '';
    var $contadorAccesos = $('.td-review .accesos strong'),
        hasContadorAccesos = $contadorAccesos.length > 0;

    if(false === isEmpty(currentPostId)) {
      Logger.info('[fibabc] Registrando visita de página...');
      $.get(pageViewEndpoint + '/increase/' + currentPostId)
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
    var $contadorReproducciones = $('.td-review .reproducciones strong'),
        hasContadorReproducciones = $contadorReproducciones.length > 0;

    if(false === isEmpty(videoId) && hasContadorReproducciones) {
      Logger.info('[fibabc] Obteniendo reproducciones de BC. Video: ' + videoId);

      $.post(fibabcEndpoint + '/content/video_views', {id: videoId})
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

  });
})(jQuery);

