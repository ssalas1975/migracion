/**
 * Config Analitica JS
 */

Voonto.ready.then(function (app) {
    var vso = window.vocento.tracking.comscore.voc_tcnew + '.' + window.vocento.tracking.comscore.voc_se;
    var vmc = window.vocento.tracking.comscore.voc_site;

    var hrefFooterLogo = $('.footer-logo-wrap a').attr('href');
    hrefFooterLogo = hrefFooterLogo + '?vca=logo&vmc='+vmc+'&vso='+vso+'&vli=footer';
    $('.footer-logo-wrap a').attr('href', hrefFooterLogo);

    var hrefHeaderLogo = $('.td-header-sp-logo a').attr('href');
    hrefHeaderLogo = hrefHeaderLogo + '?vca=logo&vmc='+vmc+'&vso='+vso+'&vli=cabecera';
    $('.td-header-sp-logo a.td-main-logo').attr('href', hrefHeaderLogo);

    var hrefHeaderLogoSticky = $('a.td-header-logo.td-sticky-header').attr('href');
    hrefHeaderLogoSticky = hrefHeaderLogoSticky + '?vca=logo&vmc='+vmc+'&vso='+vso+'&vli=cabecera';
    $('a.td-header-logo.td-sticky-header').attr('href', hrefHeaderLogoSticky);
});