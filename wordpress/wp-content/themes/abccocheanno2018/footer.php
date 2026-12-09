<footer id="footer">
    <div class="inner">
        <div class="menu-footer">
            <?php
            wp_nav_menu( array(
                'theme_location' => 'bottom-menu',
                'menu_class'     => 'bottom-menu',
            ) );
            ?>
        </div>
        <span class="site-title"><a href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home"><?php bloginfo( 'name' ); ?></a></span>
        <div class="widget-container">
            <?php dynamic_sidebar( 'sidebar-footer' ); ?>
        </div>
    </div>
    <hr class="bar" />
    <div class="inner-bottom">
        <div class="redes_sociales">
            <?php dynamic_sidebar( 'redes-sociales' ); ?>
        </div>
        <div class="copyright"><?php dynamic_sidebar( 'sidebar-copyright' ); ?></div>
    </div>
</footer>
<div id="popup-social-network" class="popup">
    <div class="inner">
        <i class="hide-xs fa-close fa"></i>
        <span class="redes-title">Compártelo en tu red favorita:</span>
        <?php dynamic_sidebar( 'redes-sociales' ); ?>
    </div>
</div>
<div id="graciasVotar">
    <i class="hide-xs fa-close fa"></i>
    <div class="block-graciasVotar">
        <?php dynamic_sidebar( 'sidebar-gracias-votar' ); ?>
    </div>
    <div class="block-sidebar">
        <?php dynamic_sidebar( 'sidebar-after-page' ); ?>
    </div>
</div>
<?php wp_footer(); ?>
<script src="//static.vocstatic.com/voonto2/latest/migrate.js" data-vendors="rsvp,cookies,jquery"></script>
<script src="<?php echo get_stylesheet_directory_uri(); ?>/js/jquery.inview.min.js"></script>

<?php
/* Obtencion cabecera y comprobamos cabecera Akamai */
$device = 'desktop';
$akamai = $_SERVER['HTTP_X_AKAMAI_DEVICE_CHARACTERISTICS'];
if (!$akamai) {
    if(wp_is_mobile()) {
        $device = 'mobile';
    }
} else {
    $akamaiTags = [];
    $pairs = explode(';', $akamai);
    foreach ($pairs as $pair) {
        $pair = explode('=', $pair);
        $akamaiTags[$pair[0]] = (('true' === strtolower($pair[1]) || 1 === (int) $pair[1]) ? true : false);
    }

    /*
     * Lógica de detección de device:
     *
     * akamai envia 2 variables: is_mobile, is_tablet
     *
     * Si los 2 son false, $device=desktop
     * Si is_tablet=true, $device=tablet
     * Si is_mobile=true & is_tablet=false, $device=mobile
     *
     */

    if (!$akamaiTags['is_mobile'] && !$akamaiTags['is_tablet']) {
        //desktop lo servimos como cadena vacía
        $device = 'desktop';
    } elseif ($akamaiTags['is_mobile']) {
        $device = 'mobile';
    }
}
$media = @file_get_contents("https://www.abc.es/2015/includes_gdp/". $device ."/configGDPMedio.json");
$options = @file_get_contents("https://www.abc.es/2015/includes_gdp/". $device ."/externo/mejorcoche/configGDP.json");
?>

<script>
    Voonto.ready.then(function(app) {
        var vocUserENV = ''; /* vacio PRO */
        var vocUserVersion = '201807101359';
        var vamVersion = '3.16.3';
        app
            .load('//' + vocUserENV + 'cabeceras.abc.es/vocuser/v4/resources/js/abc/loader/vocento-vocuser-preloader.js?v=' + vocUserVersion)
            .then(function() {
                window.$ = window.jQuery;
                window.vocento.config = window.vocento.config || {};
                window.vocento.config.vam = {
                    media: <?php echo $media; ?> || {},
                    options: <?php echo $options; ?> || {}
            };
                app.load('//static.vocstatic.com/vam/' + vamVersion + '/vam.js');
            });
    });
</script>
</body>
</html>