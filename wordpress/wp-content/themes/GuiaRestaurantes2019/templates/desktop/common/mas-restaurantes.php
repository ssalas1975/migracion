<aside class="modulo mas-restaurantes">
    <h3 class="titulo-modulo">
        Más en &quot;<?php echo $title ?>&quot;
    </h3>
    <span class="restaurantes">

        <?php
        $aindex = 0;
        $markup = guiarestaurantes_get_analytic_markup();
        foreach ($the_posts as $the_post) {
            $aindex++;
            $analytics_params = "#vca=mod-sugeridos-p" . $aindex . "&vmc=relacionados&vso=mas-" . $term_slug . "&vli=" . $markup['voc_tcnew'] . "." . $markup['voc_se'];


            $src = guiarestaurantes_get_image($the_post, 'medium-home-desktop');

        ?>

            <article class="restaurante-portada">
                <?php
                if ($src) {
                ?>
                    <a class="imagen" href="<?php echo get_the_permalink($the_post) . $analytics_params ?>" title="<?php echo $the_post->post_title ?>">
                        <img class="lzld" src="<?php echo $src ?>" data-src="<?php echo $src ?>" alt="<?php echo $the_post->post_title ?>" />
                    </a>
                <?php }  ?>
                <span class="textos">
                    <span class="antetitulo">
                        <span></span>
                        <span class="valoracion">
                            <?php
                            $nota = get_post_meta($the_post->ID, 'nota', true);
                            if ($nota) {
                            ?>
                                <span class="numero">
                                    <?php echo $nota ?>
                                </span>/10
                            <?php
                            }
                            ?>
                        </span>
                    </span>

                    <h4 class="titular s">
                        <a href="<?php echo get_the_permalink($the_post) . $analytics_params ?>" title="<?php echo $the_post->post_title ?>">
                            <?php echo $the_post->post_title ?>
                        </a>

                    </h4>
                    <ul class="categorias">
                        <?php
                        foreach (wp_get_post_terms($the_post->ID, 'tipo-cocina') as $tipo_cocina) {
                            echo '<li><a href="' . get_term_link($tipo_cocina->term_id, 'tipo-cocina') . $analytics_params . '" title="' . $tipo_cocina->name . '">' . $tipo_cocina->name . '</a></li>';
                        }
                        ?>
                    </ul>
                </span>
            </article>

        <?php } ?>

    </span>
</aside>