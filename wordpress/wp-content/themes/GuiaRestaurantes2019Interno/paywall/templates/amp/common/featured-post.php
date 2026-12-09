<?php
$src= guiarestaurantes_get_image($the_post, 'featured-home-desktop');

?>


<article class="restaurante-portada">
    <?php

    if ($src) {
        ?>
    <a class="imagen" href="<?php echo get_the_permalink($the_post) ?>" title="<?php echo $the_post->post_title ?>">
        <amp-img src="<?php echo $src ?>" alt="<?php echo $the_post->post_title ?>" layout="responsive" width="16" height="9"></amp-img>
    </a>
    <?php
    }  ?>

    <span class="textos">
    <?php
if ((get_option('paywalloptions')["closeBlogUsertype"]) == '1') {
        //suscriptor
        $tipes = get_option('paywalloptions')["posttypes"];
        if (in_array("post", $tipes)) {
            if (get_post_meta($recent_post->ID, "extra", true) == 'Yes' || get_post_meta($recent_post->ID, "extra", true) == null) {
                echo '<span class="antetitulo premium"><amp-img src="https://static1.abc.es/assets/latest/img/icono-premium.svg" alt="Contenido solo para suscriptores" layout="fixed" width="14" height="14"></amp-img>ABC Premium</span>';
            }
        } else {
            if (get_post_meta($recent_post->ID, "extra", true) == 'Yes') {
                echo '<span class="antetitulo premium"><amp-img src="https://static1.abc.es/assets/latest/img/icono-premium.svg" alt="Contenido solo para suscriptores" layout="fixed" width="14" height="14"></amp-img>ABC Premium</span>';
            }
        }
    } elseif ((get_option('paywalloptions')["closeBlogUsertype"]) == '2') {
        //registrado
        $tipes = get_option('paywalloptions')["posttypes"];
        if (in_array("post", $tipes)) {
            if (get_post_meta($recent_post->ID, 'registerUser', true) == 'Yes' || get_post_meta($recent_post->ID, 'registerUser', true) == null) {
                echo '<span class="antetitulo premium"><amp-img src="https://static1.abc.es/assets/latest/img/icono-premium.svg" alt="Contenido solo para suscriptores" layout="fixed" width="14" height="14"></amp-img>ABC Premium</span>';
            }
        } else {
            if (get_post_meta($recent_post->ID, 'registerUser', true) == 'Yes') {
                echo '<span class="antetitulo premium"><amp-img src="https://static1.abc.es/assets/latest/img/icono-premium.svg" alt="Contenido solo para suscriptores" layout="fixed" width="14" height="14"></amp-img>ABC Premium</span>';
            }
        }
    }

?>
        <span class="antetitulo">
            <span>
                <?php echo get_term(get_post_meta($the_post->ID, 'localidad', true), 'localidad')->name ?>
            </span>
            <span class="valoracion">
                <?php
                $nota=get_post_meta($the_post->ID, 'nota', true);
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
        
            <h2 class="titular xxl">
            <a href="<?php echo get_the_permalink($the_post) ?>" title="<?php echo $the_post->post_title ?>">
                <?php echo $the_post->post_title ?>
            </a>
        </h2>
        <p class="entradilla">
            <?php
            $entradilla=get_post_meta($the_post->ID, 'post_subtitle', true);
            if (!$entradilla) {
                $entradilla=wp_trim_words(strip_shortcodes($the_post->post_content), 40);
            }

            echo $entradilla;
            ?>
        </p>
        <ul class="categorias">
            <?php
            foreach (wp_get_post_terms($the_post->ID, 'tipo-cocina') as $tipo_cocina) {
                echo '<li><a href="'.get_term_link($tipo_cocina->term_id, 'tipo-cocina').'" title="'.$tipo_cocina->name.'">'.$tipo_cocina->name.'</a></li>';
            }
            ?>
        </ul>
    </span>
</article>