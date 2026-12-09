Voonto.ready.then(function (app) {
    var site_env = 'metrics.abc.es';
    if ('des' === window.vocento.site.env) {
        site_env = 'des.metrics.abc.es';
    } else if ('pre' === window.vocento.site.env) {
        site_env = 'pre.metrics.abc.es';
    }
    metrics_url = window.vocento.config.nibara.metricsUrl + '?id=' + wpmetric.id + '&edition=madrid&tags=' + wpmetric.tags + '&content_type=5&origin=web&url=' + escape(document.location) + '&section=fibabc&click_type=1&title=' + escape(wpmetric.title) + '&aux2='+ escape(wpmetric.blogTitle) + "&site="+site_env;
    $.ajax({ url: metrics_url, dataType: "jsonp", success: function (data) { } });
});

