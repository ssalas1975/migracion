<section class="mapa-ciudad">
    <h4 class="titulo">Mapa de los restaurantes de <?php echo get_queried_object()->name ?></h4>
    <span class="mapa">
        <amp-iframe width="600"
            height="400"
            title="Mapa"
            layout="responsive"
            sandbox="allow-scripts allow-top-navigation"
            frameborder="0"
            src="<?php echo guiarestaurantes_get_map_url_localidad() ?>">
            <amp-img layout="fill" src="/guia-restaurantes/wp-content/themes/GuiaRestaurantes2019/assets/img/icons/mapa-loader.png" placeholder></amp-img>
        </amp-iframe>
    </span>
</section>