
<aside class="modulo mas-restaurantes">
    <h3 class="titulo-modulo">
        Más en &quot;<?php echo $title?>&quot;
    </h3>
    <span class="restaurantes">

        <?php
        $aindex=0;
        $markup=guiarestaurantes_get_analytic_markup();
        foreach ($the_posts as $the_post) {
            $aindex++;
            $analytics_params="#vca=amp-mod-sugeridos-p".$aindex."&vmc=relacionados&vso=mas-".$term_slug."&vli=".$markup['voc_tcnew'].".".$markup['voc_se'];

            $src= guiarestaurantes_get_image($the_post, 'medium-home-desktop'); ?>

        <article class="restaurante-portada">
            <?php
                  if ($src) {
                      ?>
            <a class="imagen" href="<?php echo get_the_permalink($the_post).$analytics_params ?>" title="<?php echo $the_post->post_title ?>">
                <amp-img src="<?php echo $src ?>" alt="<?php echo $the_post->post_title ?>" layout="responsive" width="16" height="9"></amp-img>
            </a>
            <?php
                  } ?>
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
                  } ?>
                <span class="antetitulo">
                    <span></span>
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
                    <a href="<?php echo get_the_permalink($the_post).$analytics_params ?>" title=" <?php echo $the_post->post_title ?>">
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

        <?php
        } ?>

    </span>
</aside>