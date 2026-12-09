
<span class="creatividad" data-voc-vam data-voc-vam-position="megabanner_dos"></span>

<?php
echo apply_filters('guiarestaurantes_pre_render_footer', VocentoHeaderAPI::LOAD_FOOTER(guiarestaurantes_get_device(), false));
?>


<?php

echo VocentoHeaderAPI::LOAD_CUSTOM_BLOCK(guiarestaurantes_get_device(), false, 'jsFooter');
?>
<script>
     Voonto.ready.then(function(app) {
        window.$ = window.jQuery;
        Voonto.require('jquery').then(($) => {
              app.load('/guia-restaurantes/wp-content/themes/GuiaRestaurantes2019/assets/js/swiper.min.js').then(($) => {
              app.load('/guia-restaurantes/wp-content/themes/GuiaRestaurantes2019/assets/js/ui-scripts.js')
              app.load('/guia-restaurantes/wp-content/themes/GuiaRestaurantes2019/assets/js/maps-helper.js')
    });
        });

    
});
</script>
<!--script src="/guia-restaurantes/wp-content/themes/GuiaRestaurantes2019/assets/js/socials.js"></script-->

<?php
wp_footer();
?>
</body>