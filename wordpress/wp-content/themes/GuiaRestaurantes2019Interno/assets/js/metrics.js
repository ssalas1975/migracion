Voonto.ready.then(function (app) {
    metrics_url = window.vocento.config.nibara.metricsUrl + '?id=' + wpmetric.id + '&edition=madrid&tags=' + wpmetric.tags + '&content_type=5&origin=web&url=' + escape(document.location) + '&section=guiarestaurantes&click_type=1&title=' + escape(wpmetric.title) +"&site=pre.metrics.abc.es";
    $.ajax({ url: metrics_url, dataType: "jsonp", success: function (data) { } });
});

