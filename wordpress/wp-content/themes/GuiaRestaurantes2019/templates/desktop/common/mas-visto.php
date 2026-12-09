<?php
if (!$ipp)
    $ipp = 5
?>
<aside class="modulo lo-mas">
    <h3 class="titulo-modulo">Los más vistos</h3>
    <ol>
        <?php
        $index = 0;
        $markup = guiarestaurantes_get_analytic_markup();
        foreach (ServiceResultWrapper::createFromStatsPostIds(StatsHelper::getMostViewed($ipp * 2, 'guiarestaurantes', 5, 'guiarestaurantes')) as $the_post) {



            if (!$the_post->post_id)
                continue;


            if ($index >= $ipp)
                continue;

            $index++;

            $analytics_params = "#vca=mod-lo-mas-p" . $index . "&vmc=visto&vso=guia-restaurantes&vli=" . $markup['voc_tcnew'] . "." . $markup['voc_se'] . "&vtm_loMas=si";


            $the_post = get_post($the_post->post_id);

            $src = guiarestaurantes_get_image($the_post, 'medium-home-desktop');

        ?>
            <li>
                <article class="restaurante-portada foto-derecha">
                    <?php
                    if ($src) {
                    ?>
                        <a class="imagen" href="<?php echo get_the_permalink($the_post) . $analytics_params ?>" title="<?php echo $the_post->post_title ?>">
                            <img class="lzld" src="<?php echo $src ?>" data-src="<?php echo $src ?>" alt="<?php echo $the_post->post_title ?>" />
                        </a>
                    <?php }  ?>

                    <span class="textos">
                        <span class="antetitulo">
                            <?php echo get_term(get_post_meta($the_post->ID, 'localidad', true), 'localidad')->name ?>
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
            </li>
        <?php
        }
        ?>
    </ol>
</aside>