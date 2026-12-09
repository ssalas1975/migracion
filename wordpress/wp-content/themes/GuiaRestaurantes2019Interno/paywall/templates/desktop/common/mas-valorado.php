<?php
if (!$ipp) {
    $ipp=5;
}
?>
<aside class="modulo lo-mas">
    <h3 class="titulo-modulo">Los más valorado</h3>
    <ol>
        <?php
        $index=0;
        $the_posts_val=get_posts(
            array(
                    'post_type'=>'post',
                    'order'     => 'DESC',
                    'meta_key' => 'nota',
                    'orderby'   => 'meta_value',
                    'posts_per_page'=>$ipp

            )
        );

        $aindex=0;
        $markup=guiarestaurantes_get_analytic_markup();
        foreach ($the_posts_val as $the_post) {
            $aindex++;
            $analytics_params="#vca=mod-lo-mas-p".$aindex."&vmc=valorado&vso=guia-restaurantes&vli=".$markup['voc_tcnew'].".".$markup['voc_se']."&vtm_loMas=si";


            $src= guiarestaurantes_get_image($the_post, 'medium-home-desktop'); ?>
        <li>
            <article class="restaurante-portada foto-derecha">
                <?php
            if ($src) {
                ?>
                <a class="imagen" href="<?php echo get_the_permalink($the_post).$analytics_params ?>" title="<?php echo $the_post->post_title ?>">
                    <img class="lzld" src="data:image/gif;base64,R0lGODlhAQABAAAAACH5BAEKAAEALAAAAAABAAEAAAICTAEAOw==" data-src="<?php echo $src ?>" alt="<?php echo $the_post->post_title ?>" />
                </a>
                <?php
            } ?>

                <span class="textos">
                <?php
if ((get_option('paywalloptions')["closeBlogUsertype"]) == '1') {
                //suscriptor
                $tipes = get_option('paywalloptions')["posttypes"];
                if (in_array("post", $tipes)) {
                    if (get_post_meta($the_post->ID, "extra", true) == 'Yes' || get_post_meta($the_post->ID, "extra", true) == null) {
                        echo '<span class="antetitulo premium"><img src="https://static1.abc.es/assets/latest/img/icono-premium.svg" alt="Contenido solo para suscriptores">ABC Premium</span>';
                    }
                } else {
                    if (get_post_meta($the_post->ID, "extra", true) == 'Yes') {
                        echo '<span class="antetitulo premium"><img src="https://static1.abc.es/assets/latest/img/icono-premium.svg" alt="Contenido solo para suscriptores">ABC Premium</span>';
                    }
                }
            } elseif ((get_option('paywalloptions')["closeBlogUsertype"]) == '2') {
                //registrado
                $tipes = get_option('paywalloptions')["posttypes"];
                if (in_array("post", $tipes)) {
                    if (get_post_meta($the_post->ID, 'registerUser', true) == 'Yes' || get_post_meta($the_post->ID, 'registerUser', true) == null) {
                        echo '<span class="antetitulo premium"><img src="https://static1.abc.es/assets/latest/img/icono-premium.svg" alt="Contenido solo para suscriptores">ABC Premium</span>';
                    }
                } else {
                    if (get_post_meta($the_post->ID, 'registerUser', true) == 'Yes') {
                        echo '<span class="antetitulo premium"><img src="https://static1.abc.es/assets/latest/img/icono-premium.svg" alt="Contenido solo para suscriptores">ABC Premium</span>';
                    }
                }
            } ?>
                    <span class="antetitulo">
                        <?php echo get_term(get_post_meta($the_post->ID, 'localidad', true), 'localidad')->name ?>
                        <span class="valoracion">
                            <?php
            $nota=get_post_meta($the_post->ID, 'nota', true);
            if ($nota) {
                ?>
                            <span class="numero">
                                <?php echo $nota ?>
                            </span>/10
                            <?php
            } ?>
                        </span>
                    </span>
                    
                    <h4 class="titular s">
                        <a href="<?php echo get_the_permalink($the_post).$analytics_params ?>" title="<?php echo $the_post->post_title ?>">
                            <?php echo $the_post->post_title ?>
                        </a>
                    </h4>
                    <ul class="categorias">
                        <?php
            foreach (wp_get_post_terms($the_post->ID, 'tipo-cocina') as $tipo_cocina) {
                echo '<li><a href="'.get_term_link($tipo_cocina->term_id, 'tipo-cocina').$analytics_params.'" title="'.$tipo_cocina->name.'">'.$tipo_cocina->name.'</a></li>';
            } ?>
                    </ul>
                </span>
            </article>
        </li>
        <?php
        }
        ?>
    </ol>
</aside>