
<span class="encabezado-restaurante">
    <span class="region">
        <?php echo get_term(get_post_meta(get_the_ID(),'localidad',true),'localidad')->name ?>
    </span>
    <span class="nombre-restaurante">
        <h1 class="nombre">
            <?php the_title() ?>
        </h1>
        <span class="valoracion">
            <?php
            $nota=get_post_meta(get_the_ID(),'nota',true);
            if($nota)
            {
            ?>
            <span class="numero">
                <?php echo $nota ?>
            </span>/10
            <?php
            }
            ?>
        </span>
    </span>

    <dl class="datos">

        <dt>Precio medio</dt>
        <dd>
            <?php echo get_post_meta(get_the_ID(),'precio',true); ?>€
        </dd>


        <dt>Dirección</dt>
        <dd>
            <?php echo get_post_meta(get_the_ID(),'calle',true).",".get_post_meta(get_the_ID(),'numero',true); ?>
            
            <?php
            if(get_post_meta(get_the_ID(),'mapa',true) || get_post_meta(get_the_ID(),'mapa_url',true)){
            ?>
            <label class="ver-mapa" for="mostrar_mapa">Mapa</label>
            <?php } ?>
        </dd>


        <?php
        $aparca_coches=get_post_meta(get_the_ID(),'aparca_coches',true);
         if($aparca_coches){
        ?>
        <dt>Aparcacoches</dt>
        <dd><?php echo ($aparca_coches)?"Si":"No"?></dd>
        <?php } ?>

       

        <?php
            $tel=get_post_meta(get_the_ID(),'telefono',true);
            if($tel){
        ?>
        <dt>Teléfono</dt>
        <dd>
            <?php echo $tel ?>
            <a class="llamar" href="tel:<?php echo $tel ?>" title="Llamar al restaurante">Llamar</a>
        </dd>
        <?php } ?>

        <?php
        $web=get_post_meta(get_the_ID(),'web',true);
        if($web){
        ?>
        <dt>Web</dt>
        <dd>
            <a href="<?php echo $web ?>" title="<?php echo $web ?>" target="_blank">
                <?php echo $web ?>
            </a>
        </dd>
        <?php } ?>

    </dl>

    <footer class="data">
        <span class="autor">
            <span class="avatar s ">
                <img src="<?php echo get_avatar_url($post->post_author) ?>" alt="  <?php echo get_the_author() ?>" />
            </span>
            <span>
                Publicado por
                <strong>
                    <?php echo get_the_author() ?>
                </strong>
            </span>
        </span>
        <ul class="categorias">
            <?php
            foreach(wp_get_post_terms( get_the_ID(), 'tipo-cocina' ) as $tipo_cocina)
            {
                echo '<li><a href="'.get_term_link($tipo_cocina->term_id,'tipo-cocina').'" title="'.$tipo_cocina->name.'">'.$tipo_cocina->name.'</a></li>';
            }
            ?>
        </ul>
    </footer>

    <?php
    $src=guiarestaurantes_get_image_detalle(get_the_ID(),'featured-home-desktop');
    if($src)
    {
    ?>

    <figure class="imagen-principal">
        <img src="<?php echo $src?>" alt=" <?php the_title() ?>" />
        <?php
        $captionimg=wp_get_attachment_caption(get_post_thumbnail_id());
        if($captionimg){
        ?>
        <figcaption class="pie-foto">
            <?php echo $captionimg ?>
        </figcaption>
        <?php } ?>
    </figure>
    <?php }  ?>
</span>