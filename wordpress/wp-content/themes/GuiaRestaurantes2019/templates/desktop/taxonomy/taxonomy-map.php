<section class="mapa-ciudad">
    <h4 class="titulo">Mapa de los restaurantes de <?php echo get_queried_object()->name ?></h4>
    <span class="mapa">
        <iframe src="<?php echo guiarestaurantes_get_map_url_localidad() ?>" width="100%" height="400" frameborder="0" style="border:0" allowfullscreen></iframe>
    </span>
</section>