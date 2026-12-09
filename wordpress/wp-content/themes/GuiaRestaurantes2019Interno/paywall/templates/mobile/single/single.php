<?php

//Setup data

global $post;
setup_postdata($post);
set_query_var('post', $post);
echo '<!-- single mobile paywall folder -->';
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
                    <iframe src="<?php echo guiarestaurantes_get_map_url_single(get_the_ID()) ?>" width="100%" height="100%" frameborder="0" style="border:0" allowfullscreen></iframe>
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

            <?php
            // guiarestaurantes_content_amp_mobile_ads(apply_filters('the_content',get_the_content()));


            echo '<!-- ';
                echo 'BLOG_TYPE_VIÑETA ' . BLOG_TYPE_VINETA;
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
                                    echo apply_filters('paywall_content', get_the_content());
                                    $json_decode = json_decode(file_get_contents(get_option('paywalloptions')["urlcarteles"]), true);
                                    //suscriptor
                                    echo '
                                    <aside class="cierre-suscripcion divSuscriber"><span class="caja-suscripcion"><img class="logo-premium" src="https://static1.abc.es'.$json_decode['content']['contenidoPremium']['imagenCabecera'].'" alt="ABC Premium">
                                    <h4 class="titulo">'.$json_decode['content']['contenidoPremium']['tituloText'].'</h4>
                                    <ul class="listado">
                                    <li>'.$json_decode['content']['contenidoPremium']['entradilla'].'</li>
                                    </ul>
                                        <span class="boton accion-s esquinas"><span class="accion"><a href="'.$json_decode['content']['contenidoPremium']['botonSuscribeteHref'].'#vca=suscribete&amp;vso=abc&amp;vmc=on&amp;vli=cdn-ce-btn-flujo" data-voc-vtm-id="comienzoSuscripcionON" data-voc-vtm-info="cdn-ce-btn-flujo" style="color:white;">'.$json_decode['content']['contenidoPremium']['botonSuscribeteText'].'</a></span>
                                        </span>
                                    <p class="texto"><span class="info">'.$json_decode['content']['contenidoPremium']['logate'].', <a href="javascript:void(0)#vca=suscribete&amp;vso=abc&amp;vmc=on&amp;vli=cdn-ce-link-login" data-voc-vtm-id="comienzoSuscripcionON" data-voc-vtm-info="cdn-ce-link-login" class="gigya-login-link" title="inicia aquí tu sesión">Inicia sesión</a></span></p>
                                    <p class="texto"><a href="'.$json_decode['content']['contenidoPremium']['botonMasInfoHref'].'" title="Más información sobre ABCPremium">'.$json_decode['content']['contenidoPremium']['botonMasInfoText'].'</a></p></span></aside>
                                    ';
                                } elseif (get_post_meta($post->ID, "extra", true) == 'Yes') {
                                    echo apply_filters('paywall_content', get_the_content());
                                    $json_decode = json_decode(file_get_contents(get_option('paywalloptions')["urlcarteles"]), true);
                                    //registrado
                                    echo '
                                    <aside class="cierre-suscripcion divRegister"><span class="caja-suscripcion"><img class="logo-premium" src="https://static1.abc.es'.$json_decode['content']['contenidoRegistrado']['imagenCabecera'].'" alt="ABC Premium">
                                    <h4 class="titulo">'.$json_decode['content']['contenidoRegistrado']['tituloText'].'</h4>
                                    <ul class="listado">
                                    <li>'.$json_decode['content']['contenidoRegistrado']['entradilla'].'</li>
                                    </ul>
                                    <span class="boton accion-s esquinas"><span class="accion"><a href="'.$json_decode['content']['contenidoRegistrado']['botonHref'].'" data-voc-vtm-id="btnmuropago" data-voc-vtm-info="registro" style="color:white;">'.$json_decode['content']['contenidoRegistrado']['botonText'].'</a></span>
                                    </span>
                                    <p class="texto"><span class="info">'.$json_decode['content']['contenidoRegistrado']['logate'].', <a href="javascript:void(0)#vca=suscribete&amp;vso=abc&amp;vmc=on&amp;vli=cdn-ce-link-login" data-voc-vtm-id="comienzoSuscripcionON" data-voc-vtm-info="cdn-ce-link-login" class="gigya-login-link" title="inicia aquí tu sesión">Inicia sesión</a></span></p>
                                    <p class="texto"><a href="'.$json_decode['content']['contenidoRegistrado']['botonMasInfoHref'].'" title="Más información sobre ABCPremium">'.$json_decode['content']['contenidoRegistrado']['botonMasInfoText'].'</a></p></span></aside>
                                    ';
                                } else {
                                    guiarestaurantes_content_amp_mobile_ads(apply_filters('the_content', get_the_content()));
                                }
                            break;
                            case 'registrado':
                                if (get_post_meta($post->ID, "extra", true) == 'Yes') {
                                    echo apply_filters('paywall_content', get_the_content());
                                    $json_decode = json_decode(file_get_contents(get_option('paywalloptions')["urlcarteles"]), true);
                                    //suscriptor
                                    echo '
                                    <aside class="cierre-suscripcion divSuscriber"><span class="caja-suscripcion"><img class="logo-premium" src="https://static1.abc.es'.$json_decode['content']['contenidoPremium']['imagenCabecera'].'" alt="ABC Premium">
                                    <h4 class="titulo">'.$json_decode['content']['contenidoPremium']['tituloText'].'</h4>
                                    <ul class="listado">
                                    <li>'.$json_decode['content']['contenidoPremium']['entradilla'].'</li>
                                    </ul>
                                        <span class="boton accion-s esquinas"><span class="accion"><a href="'.$json_decode['content']['contenidoPremium']['botonSuscribeteHref'].'#vca=suscribete&amp;vso=abc&amp;vmc=on&amp;vli=cdn-ce-btn-flujo" data-voc-vtm-id="comienzoSuscripcionON" data-voc-vtm-info="cdn-ce-btn-flujo" style="color:white;">'.$json_decode['content']['contenidoPremium']['botonSuscribeteText'].'</a></span>
                                        </span>
                                    <p class="texto"><span class="info">'.$json_decode['content']['contenidoPremium']['logate'].', <a href="javascript:void(0)#vca=suscribete&amp;vso=abc&amp;vmc=on&amp;vli=cdn-ce-link-login" data-voc-vtm-id="comienzoSuscripcionON" data-voc-vtm-info="cdn-ce-link-login" class="gigya-login-link" title="inicia aquí tu sesión">Inicia sesión</a></span></p>
                                    <p class="texto"><a href="'.$json_decode['content']['contenidoPremium']['botonMasInfoHref'].'" title="Más información sobre ABCPremium">'.$json_decode['content']['contenidoPremium']['botonMasInfoText'].'</a></p></span></aside>
                                    ';
                                } elseif (get_post_meta($post->ID, "registerUser", true) == 'Yes') {
                                    $contenido = apply_filters('paywall_spanPaywall_content', get_the_content());
                                    guiarestaurantes_content_amp_mobile_ads($contenido);
                                } else {
                                    guiarestaurantes_content_amp_mobile_ads(apply_filters('the_content', get_the_content()));
                                }
                            break;
                            case 'suscriptor':
                                if (get_post_meta($post->ID, "extra", true) == 'Yes' || get_post_meta($post->ID, "registerUser", true) == 'Yes') {
                                    $contenido = apply_filters('paywall_spanPaywall_content', get_the_content());
                                    guiarestaurantes_content_amp_mobile_ads($contenido);
                                } else {
                                    guiarestaurantes_content_amp_mobile_ads(apply_filters('the_content', get_the_content()));
                                }
                            break;
                        }
                    break;

                    case '1':
                        switch (PAYWALL_USER_TYPE) {
                            case 'anonimo':
                                if (get_post_meta($post->ID, "extra", true) == 'No' || get_post_meta($post->ID, "registerUser", true) == 'No') {
                                    guiarestaurantes_content_amp_mobile_ads(apply_filters('the_content', get_the_content()));
                                } else {
                                    echo apply_filters('paywall_content', get_the_content());
                                    $json_decode = json_decode(file_get_contents(get_option('paywalloptions')["urlcarteles"]), true);
                                    //suscriptor
                                    echo '
                                    <aside class="cierre-suscripcion divSuscriber"><span class="caja-suscripcion"><img class="logo-premium" src="https://static1.abc.es'.$json_decode['content']['contenidoPremium']['imagenCabecera'].'" alt="ABC Premium">
                                    <h4 class="titulo">'.$json_decode['content']['contenidoPremium']['tituloText'].'</h4>
                                    <ul class="listado">
                                    <li>'.$json_decode['content']['contenidoPremium']['entradilla'].'</li>
                                    </ul>
                                        <span class="boton accion-s esquinas"><span class="accion"><a href="'.$json_decode['content']['contenidoPremium']['botonSuscribeteHref'].'#vca=suscribete&amp;vso=abc&amp;vmc=on&amp;vli=cdn-ce-btn-flujo" data-voc-vtm-id="comienzoSuscripcionON" data-voc-vtm-info="cdn-ce-btn-flujo" style="color:white;">'.$json_decode['content']['contenidoPremium']['botonSuscribeteText'].'</a></span>
                                        </span>
                                    <p class="texto"><span class="info">'.$json_decode['content']['contenidoPremium']['logate'].', <a href="javascript:void(0)#vca=suscribete&amp;vso=abc&amp;vmc=on&amp;vli=cdn-ce-link-login" data-voc-vtm-id="comienzoSuscripcionON" data-voc-vtm-info="cdn-ce-link-login" class="gigya-login-link" title="inicia aquí tu sesión">Inicia sesión</a></span></p>
                                    <p class="texto"><a href="'.$json_decode['content']['contenidoPremium']['botonMasInfoHref'].'" title="Más información sobre ABCPremium">'.$json_decode['content']['contenidoPremium']['botonMasInfoText'].'</a></p></span></aside>
                                    ';
                                }
                            break;
                            case 'registrado':
                                if (get_post_meta($post->ID, "extra", true) == 'No' || get_post_meta($post->ID, "registerUser", true) == 'No') {
                                    guiarestaurantes_content_amp_mobile_ads(apply_filters('the_content', get_the_content()));
                                } else {
                                    echo apply_filters('paywall_content', get_the_content());
                                    $json_decode = json_decode(file_get_contents(get_option('paywalloptions')["urlcarteles"]), true);
                                    //suscriptor
                                    echo '
                                    <aside class="cierre-suscripcion divSuscriber"><span class="caja-suscripcion"><img class="logo-premium" src="https://static1.abc.es'.$json_decode['content']['contenidoPremium']['imagenCabecera'].'" alt="ABC Premium">
                                    <h4 class="titulo">'.$json_decode['content']['contenidoPremium']['tituloText'].'</h4>
                                    <ul class="listado">
                                    <li>'.$json_decode['content']['contenidoPremium']['entradilla'].'</li>
                                    </ul>
                                        <span class="boton accion-s esquinas"><span class="accion"><a href="'.$json_decode['content']['contenidoPremium']['botonSuscribeteHref'].'#vca=suscribete&amp;vso=abc&amp;vmc=on&amp;vli=cdn-ce-btn-flujo" data-voc-vtm-id="comienzoSuscripcionON" data-voc-vtm-info="cdn-ce-btn-flujo" style="color:white;">'.$json_decode['content']['contenidoPremium']['botonSuscribeteText'].'</a></span>
                                        </span>
                                    <p class="texto"><span class="info">'.$json_decode['content']['contenidoPremium']['logate'].', <a href="javascript:void(0)#vca=suscribete&amp;vso=abc&amp;vmc=on&amp;vli=cdn-ce-link-login" data-voc-vtm-id="comienzoSuscripcionON" data-voc-vtm-info="cdn-ce-link-login" class="gigya-login-link" title="inicia aquí tu sesión">Inicia sesión</a></span></p>
                                    <p class="texto"><a href="'.$json_decode['content']['contenidoPremium']['botonMasInfoHref'].'" title="Más información sobre ABCPremium">'.$json_decode['content']['contenidoPremium']['botonMasInfoText'].'</a></p></span></aside>
                                    ';
                                }
                            break;
                            case 'suscriptor':
                                if (get_post_meta($post->ID, "extra", true) == 'No' || get_post_meta($post->ID, "registerUser", true) == 'No') {
                                    guiarestaurantes_content_amp_mobile_ads(apply_filters('the_content', get_the_content()));
                                } else {
                                    $contenido = apply_filters('paywall_spanPaywall_content', get_the_content());
                                    guiarestaurantes_content_amp_mobile_ads($contenido);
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
                                    echo apply_filters('paywall_content', get_the_content());
                                    $json_decode = json_decode(file_get_contents(get_option('paywalloptions')["urlcarteles"]), true);
                                    //registrado
                                    echo '
                                    <aside class="cierre-suscripcion divRegister"><span class="caja-suscripcion"><img class="logo-premium" src="https://static1.abc.es'.$json_decode['content']['contenidoRegistrado']['imagenCabecera'].'" alt="ABC Premium">
                                    <h4 class="titulo">'.$json_decode['content']['contenidoRegistrado']['tituloText'].'</h4>
                                    <ul class="listado">
                                    <li>'.$json_decode['content']['contenidoRegistrado']['entradilla'].'</li>
                                    </ul>
                                    <span class="boton accion-s esquinas"><span class="accion"><a href="'.$json_decode['content']['contenidoRegistrado']['botonHref'].'" data-voc-vtm-id="btnmuropago" data-voc-vtm-info="registro" style="color:white;">'.$json_decode['content']['contenidoRegistrado']['botonText'].'</a></span>
                                    </span>
                                    <p class="texto"><span class="info">'.$json_decode['content']['contenidoRegistrado']['logate'].', <a href="javascript:void(0)#vca=suscribete&amp;vso=abc&amp;vmc=on&amp;vli=cdn-ce-link-login" data-voc-vtm-id="comienzoSuscripcionON" data-voc-vtm-info="cdn-ce-link-login" class="gigya-login-link" title="inicia aquí tu sesión">Inicia sesión</a></span></p>
                                    <p class="texto"><a href="'.$json_decode['content']['contenidoRegistrado']['botonMasInfoHref'].'" title="Más información sobre ABCPremium">'.$json_decode['content']['contenidoRegistrado']['botonMasInfoText'].'</a></p></span></aside>
                                    ';
                                }
                            break;
                            case 'registrado':
                                if (get_post_meta($post->ID, "extra", true) == 'No' || get_post_meta($post->ID, "registerUser", true) == 'No') {
                                    guiarestaurantes_content_amp_mobile_ads(apply_filters('the_content', get_the_content()));
                                } else {
                                    $contenido = apply_filters('paywall_spanPaywall_content', get_the_content());
                                    guiarestaurantes_content_amp_mobile_ads($contenido);
                                }
                            break;
                            case 'suscriptor':
                                if (get_post_meta($post->ID, "extra", true) == 'No' || get_post_meta($post->ID, "registerUser", true) == 'No') {
                                    guiarestaurantes_content_amp_mobile_ads(apply_filters('the_content', get_the_content()));
                                } else {
                                    $contenido = apply_filters('paywall_spanPaywall_content', get_the_content());
                                    guiarestaurantes_content_amp_mobile_ads($contenido);
                                }
                            break;
                        }
                    break;

                    default:
                    guiarestaurantes_content_amp_mobile_ads(apply_filters('the_content', get_the_content()));
                    break;
                }



            // echo apply_filters('paywall_content', get_the_content());
            // // $json_decode = json_decode(file_get_contents('http://pre-api-content-abc.srv.vocento.in/content/literals?domain=pre-www.abc.es'), true);
            // $json_decode = json_decode(file_get_contents(get_option('paywalloptions')["urlcarteles"]), true);
            
            // if ((get_option('paywalloptions')["closeBlogUsertype"]) == '1') {
            //     //suscriptor
            //     echo '
            //     <aside class="cierre-suscripcion divSuscriber"><span class="caja-suscripcion"><img class="logo-premium" src="https://static1.abc.es'.$json_decode['content']['contenidoPremium']['imagenCabecera'].'" alt="ABC Premium">
            //     <h4 class="titulo">'.$json_decode['content']['contenidoPremium']['tituloText'].'</h4>
            //     <ul class="listado">
            //     <li>'.$json_decode['content']['contenidoPremium']['entradilla'].'</li>
            //     </ul>
            //         <span class="boton accion-s esquinas"><span class="accion"><a href="'.$json_decode['content']['contenidoPremium']['botonSuscribeteHref'].'#vca=suscribete&amp;vso=abc&amp;vmc=on&amp;vli=cdn-ce-btn-flujo" data-voc-vtm-id="comienzoSuscripcionON" data-voc-vtm-info="cdn-ce-btn-flujo" style="color:white;">'.$json_decode['content']['contenidoPremium']['botonSuscribeteText'].'</a></span>
            //         </span>
            //     <p class="texto"><span class="info">'.$json_decode['content']['contenidoPremium']['logate'].', <a href="javascript:void(0)#vca=suscribete&amp;vso=abc&amp;vmc=on&amp;vli=cdn-ce-link-login" data-voc-vtm-id="comienzoSuscripcionON" data-voc-vtm-info="cdn-ce-link-login" class="gigya-login-link" title="inicia aquí tu sesión">Inicia sesión</a></span></p>
            //     <p class="texto"><a href="'.$json_decode['content']['contenidoPremium']['botonMasInfoHref'].'" title="Más información sobre ABCPremium">'.$json_decode['content']['contenidoPremium']['botonMasInfoText'].'</a></p></span></aside>
            //     ';
            // } elseif ((get_option('paywalloptions')["closeBlogUsertype"]) == '2') {
            //     //registrado
            //     echo '
            //     <aside class="cierre-suscripcion divRegister"><span class="caja-suscripcion"><img class="logo-premium" src="https://static1.abc.es'.$json_decode['content']['contenidoRegistrado']['imagenCabecera'].'" alt="ABC Premium">
            //     <h4 class="titulo">'.$json_decode['content']['contenidoRegistrado']['tituloText'].'</h4>
            //     <ul class="listado">
            //     <li>'.$json_decode['content']['contenidoRegistrado']['entradilla'].'</li>
            //     </ul>
            //     <span class="boton accion-s esquinas"><span class="accion"><a href="'.$json_decode['content']['contenidoRegistrado']['botonHref'].'" data-voc-vtm-id="btnmuropago" data-voc-vtm-info="registro" style="color:white;">'.$json_decode['content']['contenidoRegistrado']['botonText'].'</a></span>
            //     </span>
            //     <p class="texto"><span class="info">'.$json_decode['content']['contenidoRegistrado']['logate'].', <a href="javascript:void(0)#vca=suscribete&amp;vso=abc&amp;vmc=on&amp;vli=cdn-ce-link-login" data-voc-vtm-id="comienzoSuscripcionON" data-voc-vtm-info="cdn-ce-link-login" class="gigya-login-link" title="inicia aquí tu sesión">Inicia sesión</a></span></p>
            //     <p class="texto"><a href="'.$json_decode['content']['contenidoRegistrado']['botonMasInfoHref'].'" title="Más información sobre ABCPremium">'.$json_decode['content']['contenidoRegistrado']['botonMasInfoText'].'</a></p></span></aside>
            //     ';
            // } else {
            //     if (get_post_meta($post->ID, 'registerUser', true) == 'Yes') {
            //         //registrado
            //         echo '
            //         <aside class="cierre-suscripcion divRegister"><span class="caja-suscripcion"><img class="logo-premium" src="https://static1.abc.es'.$json_decode['content']['contenidoRegistrado']['imagenCabecera'].'" alt="ABC Premium">
            //         <h4 class="titulo">'.$json_decode['content']['contenidoRegistrado']['tituloText'].'</h4>
            //         <ul class="listado">
            //         <li>'.$json_decode['content']['contenidoRegistrado']['entradilla'].'</li>
            //         </ul>
            //         <span class="boton accion-s esquinas"><span class="accion"><a href="'.$json_decode['content']['contenidoRegistrado']['botonHref'].'" data-voc-vtm-id="btnmuropago" data-voc-vtm-info="registro" style="color:white;">'.$json_decode['content']['contenidoRegistrado']['botonText'].'</a></span>
            //         </span>
            //         <p class="texto"><span class="info">'.$json_decode['content']['contenidoRegistrado']['logate'].', <a href="javascript:void(0)#vca=suscribete&amp;vso=abc&amp;vmc=on&amp;vli=cdn-ce-link-login" data-voc-vtm-id="comienzoSuscripcionON" data-voc-vtm-info="cdn-ce-link-login" class="gigya-login-link" title="inicia aquí tu sesión">Inicia sesión</a></span></p>
            //         <p class="texto"><a href="'.$json_decode['content']['contenidoRegistrado']['botonMasInfoHref'].'" title="Más información sobre ABCPremium">'.$json_decode['content']['contenidoRegistrado']['botonMasInfoText'].'</a></p></span></aside>
            //         ';
            //     } elseif (get_post_meta($post->ID, "extra", true) == 'Yes') {
            //         //suscriptor
            //         echo '
            //         <aside class="cierre-suscripcion divSuscriber"><span class="caja-suscripcion"><img class="logo-premium" src="https://static1.abc.es'.$json_decode['content']['contenidoPremium']['imagenCabecera'].'" alt="ABC Premium">
            //         <h4 class="titulo">'.$json_decode['content']['contenidoPremium']['tituloText'].'</h4>
            //         <ul class="listado">
            //         <li>'.$json_decode['content']['contenidoPremium']['entradilla'].'</li>
            //         </ul>
            //             <span class="boton accion-s esquinas"><span class="accion"><a href="'.$json_decode['content']['contenidoPremium']['botonSuscribeteHref'].'#vca=suscribete&amp;vso=abc&amp;vmc=on&amp;vli=cdn-ce-btn-flujo" data-voc-vtm-id="comienzoSuscripcionON" data-voc-vtm-info="cdn-ce-btn-flujo" style="color:white;">'.$json_decode['content']['contenidoPremium']['botonSuscribeteText'].'</a></span>
            //             </span>
            //         <p class="texto"><span class="info">'.$json_decode['content']['contenidoPremium']['logate'].', <a href="javascript:void(0)#vca=suscribete&amp;vso=abc&amp;vmc=on&amp;vli=cdn-ce-link-login" data-voc-vtm-id="comienzoSuscripcionON" data-voc-vtm-info="cdn-ce-link-login" class="gigya-login-link" title="inicia aquí tu sesión">Inicia sesión</a></span></p>
            //         <p class="texto"><a href="'.$json_decode['content']['contenidoPremium']['botonMasInfoHref'].'" title="Más información sobre ABCPremium">'.$json_decode['content']['contenidoPremium']['botonMasInfoText'].'</a></p></span></aside>
            //         ';
            //     }
            // }

            ?>
        </span>


        <?php  // guiarestaurantes_get_template_part('single/comments', '');?>


    </span>
    <span class="bloque-lateral sidebar">

        <?php guiarestaurantes_get_sidebar('gr-post-desktop') ?>


    </span>

    <span class="bloque-inferior">
        <span class="primera-zona">
            <?php
            $term= get_term(get_post_meta(get_the_ID(), 'localidad', true), 'localidad');
            $wpquery=guiarestaurantes_get_post_taxonomy($term->term_id, 'localidad', 4);
            set_query_var('title', $term->name);
            if ($wpquery->found_posts==0) {
                $wpquery=guiarestaurantes_get_post_taxonomy(guiarestaurantes_get_localidad_madrid_id(), 'localidad', 4);
                set_query_var('title', "Madrid");
            }

            set_query_var('the_posts', $wpquery->posts);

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