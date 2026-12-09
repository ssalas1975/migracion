<?php

//Setup data

global $post;
setup_postdata($post);
echo '<!-- single amp paywall folder -->';
?>
<main class="main estructura-ficha" role="main">
    <span class="bloque-principal">
        <?php guiarestaurantes_get_template_part("single/headline", ""); ?>
        <span class="cuerpo-restaurante">
            <?php guiarestaurantes_get_template_part("common/rrss", "tools"); ?>


            <?php
            if ((get_post_meta(get_the_ID(), 'mapa', true) && get_option('guiarestaurantes_use_gmaps', '')) || (get_post_meta(get_the_ID(), 'mapa_url', true) && !get_option('guiarestaurantes_use_gmaps', ''))) {
                ?>
            <input class="mostrar-mapa" id="mostrar_mapa" type="checkbox" name="mostrar_mapa" />
            <figure class="mapa-restaurante">
                <label class="cerrar-mapa" for="mostrar_mapa">
                    <svg class="icono" viewbox="0 0 24 24">
                        <path d="M19,6.41L17.59,5L12,10.59L6.41,5L5,6.41L10.59,12L5,17.59L6.41,19L12,13.41L17.59,19L19,17.59L13.41,12L19,6.41Z"></path>
                    </svg>
                </label>
                <span class="caja-mapa">
                    <amp-iframe src="<?php echo guiarestaurantes_get_map_url_single(get_the_ID()) ?>" width=300 height=300 layout="responsive" title="Mapa"
                        sandbox="allow-scripts"
                        frameborder="0">
                        <amp-img layout="fill" src="https://pre-static4.abc.es/assets/latest/img/guia-restaurantes/logo-guia-restaurantes.svg" placeholder></amp-img>
                    </amp-iframe>
                </span>
                <figcaption>
                    <strong class="titulo">
                        <?php the_title() ?>
                    </strong>
                    <span class="direccion">
                        <?php echo get_post_meta(get_the_ID(), 'calle', true)." ".get_post_meta(get_the_ID(), 'numero', true); ?>,<?php echo get_term(get_post_meta(get_the_ID(), 'localidad', true), 'localidad')->name ?>
                    </span>
                </figcaption>
            </figure>
            <?php
            } ?>

            <!--div amp-access="result='ALLOW_ACCESS'" amp-access-hide-->
                <?php
                // guiarestaurantes_content_amp_mobile_ads(apply_filters('the_content', get_the_content()));
                // $limit_characters_count = PayWallOptionsManagerFactory::getManager()->getOption("characters");
                // if ($limit_characters_count) {
                //     $content = get_the_content();
                //     $contetToInsert = apply_filters('the_content', $content);
                //     $contetToInsert = wp_strip_all_tags($contetToInsert);
                    
                //     $words = str_word_count($contetToInsert, 2, 'àèìòùáéíóú,.');
                //     $pos = array_keys($words);
                    
                //     $uno = $words[$pos[($limit_characters_count+0)]];
                //     $dos = $words[$pos[($limit_characters_count+1)]];
                //     $tres = $words[$pos[($limit_characters_count+2)]];
                //     $cadenaBuscar = $uno . ' ' . $dos . ' ' . $tres;
                //     $content = apply_filters('the_content', $content);
                //     $tags = array("<strong>", "</strong>");
                //     $content = str_replace($tags, "", $content);
                //     $content = str_replace($cadenaBuscar, '</p><div amp-access="result=\'ALLOW_ACCESS\'" amp-access-hide><span class="paywall"><p>'.$cadenaBuscar, $content);
                //     $content =  $content.'</span></div>FINFIN';
                // } else {
                //     $content = get_the_content();
                // }
                // $contenidoClassPaywall = apply_filters('paywall_spanPaywall_contnet_amp', $content);
                // guiarestaurantes_content_amp_mobile_ads($contenidoClassPaywall);

                // die();
                ?>
            <!--/div-->

            <?php
                // $json_decode = json_decode(file_get_contents('http://pre-api-content-abc.srv.vocento.in/content/literals?domain=pre-www.abc.es'), true);
                $json_decode = json_decode(file_get_contents(get_option('paywalloptions')["urlcarteles"]), true);

                echo '<!-- SINGLE AMP FOLDER PAYWALL ';
                echo ' PAYWALL_USER_TYPE ' . PAYWALL_USER_TYPE;
                echo ' EXTRA ' . get_post_meta($post->ID, "extra", true);
                echo ' REGISTER USER ' . get_post_meta($post->ID, 'registerUser', true);
                echo ' CLOSE TYPE ' . get_option('paywalloptions')["closeBlogUsertype"];
                echo ' -->';

                switch (get_option('paywalloptions')["closeBlogUsertype"]) {
                    case '0':
                        switch (PAYWALL_USER_TYPE) {
                            case 'anonimo':
                                if (get_post_meta($post->ID, 'registerUser', true) == 'Yes') {
                                    $contenidoClassPaywall = apply_filters('paywall_spanPaywall_contnet_amp', get_the_content());
                                    guiarestaurantes_content_amp_mobile_ads($contenidoClassPaywall);
                                    //registrado?>
                                    <span amp-access="result!='ALLOW_ACCESS'" amp-access-hide="">
                                    <aside class="cierre-suscripcion divRegister"><span class="caja-suscripcion">
                                    <amp-img class="logo-premium" src="https://static1.abc.es<?php echo $json_decode['content']['contenidoRegistrado']['imagenCabecera']; ?>" layout="fixed" width="198" height="24" alt="ABC Premium" style="width: 198px; height: 24px;"></amp-img>
                                    <h4 class="titulo"><?php echo $json_decode['content']['contenidoRegistrado']['tituloText']; ?></h4>
                                    <ul class="listado">
                                        <li><?php echo $json_decode['content']['contenidoRegistrado']['entradilla']; ?></li>
                                    </ul>
                                            <span class="boton accion-s esquinas"><span class="accion"><a href="<?php echo $json_decode['content']['contenidoRegistrado']['botonHref']; ?>" data-voc-vtm-id="btnmuropago" data-voc-vtm-info="registro" style="color:white;"><?php echo $json_decode['content']['contenidoRegistrado']['botonText']; ?></a></span>
                                            </span>
                                    <p class="texto"><span class="info"><?php echo $json_decode['content']['contenidoRegistrado']['logate']; ?>, <a href="https://secure.abc.es/login/login.html#vca=suscribete&amp;vso=abc&amp;vmc=on&amp;vli=cdn-ce-link-login" title="inicia aquí tu sesión" class="gigya-login-link" data-voc-vtm-id="comienzoSuscripcionON" data-voc-vtm-info="cdn-ce-link-login">Inicia sesión</a> </span></p>
                                    <p class="texto"><a href="<?php echo $json_decode['content']['contenidoRegistrado']['botonMasInfoHref']; ?>" title="Más información sobre ABCPremium"><?php echo $json_decode['content']['contenidoRegistrado']['botonMasInfoText']; ?></a></p></span></aside>
                                    </span>
                                    <?php
                                } elseif (get_post_meta($post->ID, "extra", true) == 'Yes') {
                                    $contenidoClassPaywall = apply_filters('paywall_spanPaywall_contnet_amp', get_the_content());
                                    guiarestaurantes_content_amp_mobile_ads($contenidoClassPaywall);
                                    //suscriptor?>
                                    <span amp-access="result!='ALLOW_ACCESS'" amp-access-hide="">
                                    <aside class="cierre-suscripcion divSuscriber"><span class="caja-suscripcion">
                                    <amp-img class="logo-premium" src="https://static1.abc.es<?php echo $json_decode['content']['contenidoPremium']['imagenCabecera']; ?>" layout="fixed" width="198" height="24" alt="ABC Premium" style="width: 198px; height: 24px;"></amp-img>
                                    <h4 class="titulo"><?php echo $json_decode['content']['contenidoPremium']['tituloText']; ?></h4>
                                    <ul class="listado">
                                        <li><?php echo $json_decode['content']['contenidoPremium']['entradilla']; ?></li>
                                    </ul>
                                            <span class="boton accion-s esquinas"><span class="accion"><a href="<?php echo $json_decode['content']['contenidoPremium']['botonSuscribeteHref']; ?>#vca=suscribete&amp;vso=abc&amp;vmc=on&amp;vli=cdn-ce-btn-flujo" data-voc-vtm-id="comienzoSuscripcionON" data-voc-vtm-info="cdn-ce-btn-flujo" style="color:white;"><?php echo $json_decode['content']['contenidoPremium']['botonSuscribeteText']; ?></a></span>
                                            </span>
                                    <p class="texto"><span class="info"><?php echo $json_decode['content']['contenidoPremium']['logate']; ?>, <a href="https://secure.abc.es/login/login.html#vca=suscribete&amp;vso=abc&amp;vmc=on&amp;vli=cdn-ce-link-login" title="inicia aquí tu sesión" class="gigya-login-link" data-voc-vtm-id="comienzoSuscripcionON" data-voc-vtm-info="cdn-ce-link-login">Inicia sesión</a></span></p>
                                    <p class="texto"><a href="<?php echo $json_decode['content']['contenidoPremium']['botonMasInfoHref']; ?>" title="Más información sobre ABCPremium"><?php echo $json_decode['content']['contenidoPremium']['botonMasInfoText']; ?></a></p></span></aside>
                                    </span>
                                    <?php
                                } else {
                                    guiarestaurantes_content_amp_mobile_ads(apply_filters('the_content', get_the_content()));
                                }
                            break;
                            case 'registrado':
                                if (get_post_meta($post->ID, "extra", true) == 'Yes') {
                                    $contenidoClassPaywall = apply_filters('paywall_spanPaywall_contnet_amp', get_the_content());
                                    guiarestaurantes_content_amp_mobile_ads($contenidoClassPaywall);
                                    //suscriptor?>
                                    <span amp-access="result!='ALLOW_ACCESS'" amp-access-hide="">
                                    <aside class="cierre-suscripcion divSuscriber"><span class="caja-suscripcion">
                                    <amp-img class="logo-premium" src="https://static1.abc.es<?php echo $json_decode['content']['contenidoPremium']['imagenCabecera']; ?>" layout="fixed" width="198" height="24" alt="ABC Premium" style="width: 198px; height: 24px;"></amp-img>
                                    <h4 class="titulo"><?php echo $json_decode['content']['contenidoPremium']['tituloText']; ?></h4>
                                    <ul class="listado">
                                        <li><?php echo $json_decode['content']['contenidoPremium']['entradilla']; ?></li>
                                    </ul>
                                            <span class="boton accion-s esquinas"><span class="accion"><a href="<?php echo $json_decode['content']['contenidoPremium']['botonSuscribeteHref']; ?>#vca=suscribete&amp;vso=abc&amp;vmc=on&amp;vli=cdn-ce-btn-flujo" data-voc-vtm-id="comienzoSuscripcionON" data-voc-vtm-info="cdn-ce-btn-flujo" style="color:white;"><?php echo $json_decode['content']['contenidoPremium']['botonSuscribeteText']; ?></a></span>
                                            </span>
                                    <p class="texto"><span class="info"><?php echo $json_decode['content']['contenidoPremium']['logate']; ?>, <a href="https://secure.abc.es/login/login.html#vca=suscribete&amp;vso=abc&amp;vmc=on&amp;vli=cdn-ce-link-login" title="inicia aquí tu sesión" class="gigya-login-link" data-voc-vtm-id="comienzoSuscripcionON" data-voc-vtm-info="cdn-ce-link-login">Inicia sesión</a></span></p>
                                    <p class="texto"><a href="<?php echo $json_decode['content']['contenidoPremium']['botonMasInfoHref']; ?>" title="Más información sobre ABCPremium"><?php echo $json_decode['content']['contenidoPremium']['botonMasInfoText']; ?></a></p></span></aside>
                                </span>
                                    <?php
                                } elseif (get_post_meta($post->ID, "registerUser", true) == 'Yes') {
                                    $contenidoClassPaywall = apply_filters('paywall_spanPaywall_contnet_amp', get_the_content());
                                    guiarestaurantes_content_amp_mobile_ads($contenidoClassPaywall);
                                } else {
                                    guiarestaurantes_content_amp_mobile_ads(apply_filters('the_content', get_the_content()));
                                }
                            break;
                            case 'suscriptor':
                                if (get_post_meta($post->ID, "extra", true) == 'Yes' || get_post_meta($post->ID, "registerUser", true) == 'Yes') {
                                    $contenidoClassPaywall = apply_filters('paywall_spanPaywall_contnet_amp', get_the_content());
                                    guiarestaurantes_content_amp_mobile_ads($contenidoClassPaywall);
                                } else {
                                    guiarestaurantes_content_amp_mobile_ads(apply_filters('the_content', get_the_content()));
                                }
                                break;
                            break;
                        }
                    break;
                    case '1':
                        switch (PAYWALL_USER_TYPE) {
                            case 'anonimo':
                                if (get_post_meta($post->ID, "extra", true) == 'No' || get_post_meta($post->ID, "registerUser", true) == 'No') {
                                    guiarestaurantes_content_amp_mobile_ads(apply_filters('the_content', get_the_content()));
                                } else {
                                    $contenidoClassPaywall = apply_filters('paywall_spanPaywall_contnet_amp', get_the_content());
                                    guiarestaurantes_content_amp_mobile_ads($contenidoClassPaywall);
                                    //suscriptor?>
                                    <span amp-access="result!='ALLOW_ACCESS'" amp-access-hide="">
                                    <aside class="cierre-suscripcion divSuscriber"><span class="caja-suscripcion">
                                    <amp-img class="logo-premium" src="https://static1.abc.es<?php echo $json_decode['content']['contenidoPremium']['imagenCabecera']; ?>" layout="fixed" width="198" height="24" alt="ABC Premium" style="width: 198px; height: 24px;"></amp-img>
                                    <h4 class="titulo"><?php echo $json_decode['content']['contenidoPremium']['tituloText']; ?></h4>
                                    <ul class="listado">
                                        <li><?php echo $json_decode['content']['contenidoPremium']['entradilla']; ?></li>
                                    </ul>
                                            <span class="boton accion-s esquinas"><span class="accion"><a href="<?php echo $json_decode['content']['contenidoPremium']['botonSuscribeteHref']; ?>#vca=suscribete&amp;vso=abc&amp;vmc=on&amp;vli=cdn-ce-btn-flujo" data-voc-vtm-id="comienzoSuscripcionON" data-voc-vtm-info="cdn-ce-btn-flujo" style="color:white;"><?php echo $json_decode['content']['contenidoPremium']['botonSuscribeteText']; ?></a></span>
                                            </span>
                                    <p class="texto"><span class="info"><?php echo $json_decode['content']['contenidoPremium']['logate']; ?>, <a href="https://secure.abc.es/login/login.html#vca=suscribete&amp;vso=abc&amp;vmc=on&amp;vli=cdn-ce-link-login" title="inicia aquí tu sesión" class="gigya-login-link" data-voc-vtm-id="comienzoSuscripcionON" data-voc-vtm-info="cdn-ce-link-login">Inicia sesión</a></span></p>
                                    <p class="texto"><a href="<?php echo $json_decode['content']['contenidoPremium']['botonMasInfoHref']; ?>" title="Más información sobre ABCPremium"><?php echo $json_decode['content']['contenidoPremium']['botonMasInfoText']; ?></a></p></span></aside>
                                    </span>
                                    <?php
                                }
                            break;
                            case 'registrado':
                                if (get_post_meta($post->ID, "extra", true) == 'No' || get_post_meta($post->ID, "registerUser", true) == 'No') {
                                    guiarestaurantes_content_amp_mobile_ads(apply_filters('the_content', get_the_content()));
                                } else {
                                    $contenidoClassPaywall = apply_filters('paywall_spanPaywall_contnet_amp', get_the_content());
                                    guiarestaurantes_content_amp_mobile_ads($contenidoClassPaywall);
                                    //suscriptor?>
                                    <span amp-access="result!='ALLOW_ACCESS'" amp-access-hide="">
                                    <aside class="cierre-suscripcion divSuscriber"><span class="caja-suscripcion">
                                    <amp-img class="logo-premium" src="https://static1.abc.es<?php echo $json_decode['content']['contenidoPremium']['imagenCabecera']; ?>" layout="fixed" width="198" height="24" alt="ABC Premium" style="width: 198px; height: 24px;"></amp-img>
                                    <h4 class="titulo"><?php echo $json_decode['content']['contenidoPremium']['tituloText']; ?></h4>
                                    <ul class="listado">
                                        <li><?php echo $json_decode['content']['contenidoPremium']['entradilla']; ?></li>
                                    </ul>
                                            <span class="boton accion-s esquinas"><span class="accion"><a href="<?php echo $json_decode['content']['contenidoPremium']['botonSuscribeteHref']; ?>#vca=suscribete&amp;vso=abc&amp;vmc=on&amp;vli=cdn-ce-btn-flujo" data-voc-vtm-id="comienzoSuscripcionON" data-voc-vtm-info="cdn-ce-btn-flujo" style="color:white;"><?php echo $json_decode['content']['contenidoPremium']['botonSuscribeteText']; ?></a></span>
                                            </span>
                                    <p class="texto"><span class="info"><?php echo $json_decode['content']['contenidoPremium']['logate']; ?>, <a href="https://secure.abc.es/login/login.html#vca=suscribete&amp;vso=abc&amp;vmc=on&amp;vli=cdn-ce-link-login" title="inicia aquí tu sesión" class="gigya-login-link" data-voc-vtm-id="comienzoSuscripcionON" data-voc-vtm-info="cdn-ce-link-login">Inicia sesión</a></span></p>
                                    <p class="texto"><a href="<?php echo $json_decode['content']['contenidoPremium']['botonMasInfoHref']; ?>" title="Más información sobre ABCPremium"><?php echo $json_decode['content']['contenidoPremium']['botonMasInfoText']; ?></a></p></span></aside>
                                </span>
                                    <?php
                                }
                            break;
                            case 'suscriptor':
                                if (get_post_meta($post->ID, "extra", true) == 'No' || get_post_meta($post->ID, "registerUser", true) == 'No') {
                                    guiarestaurantes_content_amp_mobile_ads(apply_filters('the_content', get_the_content()));
                                } else {
                                    $contenidoClassPaywall = apply_filters('paywall_spanPaywall_contnet_amp', get_the_content());
                                    guiarestaurantes_content_amp_mobile_ads($contenidoClassPaywall);
                                }
                            break;
                        }
                    break;
                    case '2':
                        switch (PAYWALL_USER_TYPE) {
                            case 'anonimo':
                                if (get_post_meta($post->ID, "extra", true) == 'No' || get_post_meta($post->ID, "registerUser", true) == 'No') {
                                    guiarestaurantes_content_amp_mobile_ads(apply_filters('the_content', get_the_content()));
                                } else {
                                    $contenidoClassPaywall = apply_filters('paywall_spanPaywall_contnet_amp', get_the_content());
                                    guiarestaurantes_content_amp_mobile_ads($contenidoClassPaywall);
                                    //registrado?>
                                    <span amp-access="result!='ALLOW_ACCESS'" amp-access-hide="">
                                    <aside class="cierre-suscripcion divRegister"><span class="caja-suscripcion">
                                    <amp-img class="logo-premium" src="https://static1.abc.es<?php echo $json_decode['content']['contenidoRegistrado']['imagenCabecera']; ?>" layout="fixed" width="198" height="24" alt="ABC Premium" style="width: 198px; height: 24px;"></amp-img>
                                    <h4 class="titulo"><?php echo $json_decode['content']['contenidoRegistrado']['tituloText']; ?></h4>
                                    <ul class="listado">
                                        <li><?php echo $json_decode['content']['contenidoRegistrado']['entradilla']; ?></li>
                                    </ul>
                                            <span class="boton accion-s esquinas"><span class="accion"><a href="<?php echo $json_decode['content']['contenidoRegistrado']['botonHref']; ?>" data-voc-vtm-id="btnmuropago" data-voc-vtm-info="registro" style="color:white;"><?php echo $json_decode['content']['contenidoRegistrado']['botonText']; ?></a></span>
                                            </span>
                                    <p class="texto"><span class="info"><?php echo $json_decode['content']['contenidoRegistrado']['logate']; ?>, <a href="https://secure.abc.es/login/login.html#vca=suscribete&amp;vso=abc&amp;vmc=on&amp;vli=cdn-ce-link-login" title="inicia aquí tu sesión" class="gigya-login-link" data-voc-vtm-id="comienzoSuscripcionON" data-voc-vtm-info="cdn-ce-link-login">Inicia sesión</a> </span></p>
                                    <p class="texto"><a href="<?php echo $json_decode['content']['contenidoRegistrado']['botonMasInfoHref']; ?>" title="Más información sobre ABCPremium"><?php echo $json_decode['content']['contenidoRegistrado']['botonMasInfoText']; ?></a></p></span></aside>
                                </span>
                                    <?php
                                }
                            break;
                            case 'registrado':
                                if (get_post_meta($post->ID, "extra", true) == 'No' || get_post_meta($post->ID, "registerUser", true) == 'No') {
                                    guiarestaurantes_content_amp_mobile_ads(apply_filters('the_content', get_the_content()));
                                } else {
                                    $contenidoClassPaywall = apply_filters('paywall_spanPaywall_contnet_amp', get_the_content());
                                    guiarestaurantes_content_amp_mobile_ads($contenidoClassPaywall);
                                }
                            break;
                            case 'suscriptor':
                                if (get_post_meta($post->ID, "extra", true) == 'No' || get_post_meta($post->ID, "registerUser", true) == 'No') {
                                    guiarestaurantes_content_amp_mobile_ads(apply_filters('the_content', get_the_content()));
                                } else {
                                    $contenidoClassPaywall = apply_filters('paywall_spanPaywall_contnet_amp', get_the_content());
                                    guiarestaurantes_content_amp_mobile_ads($contenidoClassPaywall);
                                }
                            break;
                        }
                    break;
                    default:
                        guiarestaurantes_content_amp_mobile_ads(apply_filters('the_content', get_the_content()));
                    break;
                }

                ?>

        </span>
    </span>
    <span class="bloque-lateral sidebar">

        <?php guiarestaurantes_get_sidebar('gr-post-desktop') ?>


    </span>

    <span class="bloque-inferior">
        <span class="primera-zona">
            <?php
            $term= get_term(get_post_meta(get_the_ID(), 'localidad', true), 'localidad');
            $wpquery=guiarestaurantes_get_post_taxonomy($term->term_id, 'localidad', 4);
            set_query_var('the_posts', $wpquery->posts);
            set_query_var('title', $term->name);
            guiarestaurantes_get_template_part("common/mas", "restaurantes");
            ?>
        </span>

        <span class="segunda-zona">
            <?php
            $term=wp_get_post_terms(get_the_ID(), 'tipo-cocina')[0];
            $wpquery=guiarestaurantes_get_post_taxonomy($term->term_id, 'tipo-cocina', 4);
            set_query_var('the_posts', $wpquery->posts);
            set_query_var('title', $term->name);
            guiarestaurantes_get_template_part("common/mas", "restaurantes");
            ?>
        </span>
    </span>

    <?php guiarestaurantes_get_template_part("common/sugerencias", ""); ?>

</main>