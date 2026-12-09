
<?php
$actual_link = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . "://$_SERVER[HTTP_HOST]/guia-restaurantes$_SERVER[REQUEST_URI]";
$actual_link=GR_replace_domain_force($actual_link);
$markup=guiarestaurantes_get_analytic_markup();
$analytics_fb_params="#vca=rrss-inducido&vmc=abc-es&vso=fb&vli=".$markup['voc_tcnew'];
$analytics_tw_params="#vca=rrss-inducido&vmc=abc-es&vso=tw&vli=".$markup['voc_tcnew'];
$analytics_li_params="#vca=rrss-inducido&vmc=abc-es&vso=lk&vli=".$markup['voc_tcnew'];
$analytics_wh_params="#vca=rrss-inducido&vmc=abc-es&vso=wh&vli=".$markup['voc_tcnew'];
?>

<span class="herramientas">
    <span class="caja-herramientas">
        <span class="compartir">
            <svg class="icono" viewbox="0 0 24 24">
                <path d="M18,16.08C17.24,16.08 16.56,16.38 16.04,16.85L8.91,12.7C8.96,12.47 9,12.24 9,12C9,11.76 8.96,11.53 8.91,11.3L15.96,7.19C16.5,7.69 17.21,8 18,8A3,3 0 0,0 21,5A3,3 0 0,0 18,2A3,3 0 0,0 15,5C15,5.24 15.04,5.47 15.09,5.7L8.04,9.81C7.5,9.31 6.79,9 6,9A3,3 0 0,0 3,12A3,3 0 0,0 6,15C6.79,15 7.5,14.69 8.04,14.19L15.16,18.34C15.11,18.55 15.08,18.77 15.08,19C15.08,20.61 16.39,21.91 18,21.91C19.61,21.91 20.92,20.61 20.92,19A2.92,2.92 0 0,0 18,16.08Z"></path>
            </svg>
        </span>
        <!--a data-voc-vtm-id="compartirrrss" data-voc-vtm-info="fixed-facebook" class="facebook" href="https://www.facebook.com/sharer/sharer.php?u=<?php //echo $actual_link.$analytics_fb_params?>" title="Compartir en facebook">
            <svg class="icono" viewbox="0 0 24 24">
                <path d="M17,2V2H17V6H15C14.31,6 14,6.81 14,7.5V10H14L17,10V14H14V22H10V14H7V10H10V6A4,4 0 0,1 14,2H17Z"></path>
            </svg>
        </a-->
        <!--<a data-voc-vtm-id="compartirrrss" data-voc-vtm-info="sticky-facebook" class="facebook compartirrrss" data-href="https://www.facebook.com/sharer/sharer.php?u=<?php echo $actual_link.$analytics_fb_params?>" target="_blank" title="Compartelo en Facebook" rel="nofollow" onclick="ga('send', 'event', 'Social', 'Facebook', 'Internacionalizar una franquicia: parar para seguir');envioEventoRedSocial('facebook');">-->
        <a data-voc-vtm-id="compartirrrss" data-voc-vtm-info="sticky-facebook" class="facebook compartirrrss" data-href="https://www.facebook.com/sharer/sharer.php?u=<?php echo $actual_link.$analytics_fb_params?>" target="_blank" title="Compartelo en Facebook" rel="nofollow" >
            <svg class="icono" viewbox="0 0 24 24">
                <path d="M17,2V2H17V6H15C14.31,6 14,6.81 14,7.5V10H14L17,10V14H14V22H10V14H7V10H10V6A4,4 0 0,1 14,2H17Z"></path>
            </svg>
        </a>
        <!--a data-voc-vtm-id="compartirrrss" data-voc-vtm-info="fixed-twitter" class="twitter" href="https://twitter.com/home?status=<?php //echo urlencode( $post->post_title." ".$actual_link.$analytics_tw_params) ." via @abc_blogs "?>" title="Compartir en twitter">
            <svg class="icono" viewbox="0 0 24 24">
                <path d="M22.46,6C21.69,6.35 20.86,6.58 20,6.69C20.88,6.16 21.56,5.32 21.88,4.31C21.05,4.81 20.13,5.16 19.16,5.36C18.37,4.5 17.26,4 16,4C13.65,4 11.73,5.92 11.73,8.29C11.73,8.63 11.77,8.96 11.84,9.27C8.28,9.09 5.11,7.38 3,4.79C2.63,5.42 2.42,6.16 2.42,6.94C2.42,8.43 3.17,9.75 4.33,10.5C3.62,10.5 2.96,10.3 2.38,10C2.38,10 2.38,10 2.38,10.03C2.38,12.11 3.86,13.85 5.82,14.24C5.46,14.34 5.08,14.39 4.69,14.39C4.42,14.39 4.15,14.36 3.89,14.31C4.43,16 6,17.26 7.89,17.29C6.43,18.45 4.58,19.13 2.56,19.13C2.22,19.13 1.88,19.11 1.54,19.07C3.44,20.29 5.7,21 8.12,21C16,21 20.33,14.46 20.33,8.79C20.33,8.6 20.33,8.42 20.32,8.23C21.16,7.63 21.88,6.87 22.46,6Z"></path>
            </svg>
        </a-->
        <!--<a  data-voc-vtm-id="compartirrrss" data-voc-vtm-info="sticky-twitter" class="twitter compartirrrss" data-href="https://twitter.com/intent/tweet?text=<?php echo urlencode($post->post_title." ".$actual_link.$analytics_tw_params) ." via @abc_blogs "?>" onclick="ga('send', 'event', 'Social', 'Twitter', 'Internacionalizar una franquicia: parar para seguir');envioEventoRedSocial('twitter');" class="twitter" target="_blank" title="Compartelo en Twitter" rel="nofollow">-->
        <a  data-voc-vtm-id="compartirrrss" data-voc-vtm-info="sticky-twitter" class="twitter compartirrrss" data-href="https://twitter.com/intent/tweet?text=<?php echo urlencode($post->post_title." ".$actual_link.$analytics_tw_params) ." via @abc_blogs "?>" target="_blank" title="Compartelo en Twitter" rel="nofollow">
            <svg class="icono" viewbox="0 0 24 24">
                <path d="M22.46,6C21.69,6.35 20.86,6.58 20,6.69C20.88,6.16 21.56,5.32 21.88,4.31C21.05,4.81 20.13,5.16 19.16,5.36C18.37,4.5 17.26,4 16,4C13.65,4 11.73,5.92 11.73,8.29C11.73,8.63 11.77,8.96 11.84,9.27C8.28,9.09 5.11,7.38 3,4.79C2.63,5.42 2.42,6.16 2.42,6.94C2.42,8.43 3.17,9.75 4.33,10.5C3.62,10.5 2.96,10.3 2.38,10C2.38,10 2.38,10 2.38,10.03C2.38,12.11 3.86,13.85 5.82,14.24C5.46,14.34 5.08,14.39 4.69,14.39C4.42,14.39 4.15,14.36 3.89,14.31C4.43,16 6,17.26 7.89,17.29C6.43,18.45 4.58,19.13 2.56,19.13C2.22,19.13 1.88,19.11 1.54,19.07C3.44,20.29 5.7,21 8.12,21C16,21 20.33,14.46 20.33,8.79C20.33,8.6 20.33,8.42 20.32,8.23C21.16,7.63 21.88,6.87 22.46,6Z"></path>
            </svg>
        </a>
        <a data-voc-vtm-id="leerdespues" data-voc-vtm-info="fixed" class="boton" href="javascript:void(0)" title="guardar" data-voc-vtm-id="leerdespues" data-voc-vtm-info="fixed">
            <span class="icono leer-despues" data-module="starred" data-btn="starred" data-type="post" data-id="gr<?php echo get_current_blog_id().".".$post->ID ?>">
                <svg viewbox="0 0 24 24">
                    <path d="M17,3H7A2,2 0 0,0 5,5V21L12,18L19,21V5C19,3.89 18.1,3 17,3Z"></path>
                </svg>
            </span>
        </a>

        <a data-voc-vtm-id="compartirrrss" data-voc-vtm-info="fixed-whatsapp" class="whatsapp" href="whatsapp://send?text=<?php echo $actual_link.$analytics_wh_params?>" title="Compartir en whatsapp" data-action="share/whatsapp/share">
            <svg class="icono" viewbox="0 0 24 24">
                <path d="M16.75,13.96C17,14.09 17.16,14.16 17.21,14.26C17.27,14.37 17.25,14.87 17,15.44C16.8,16 15.76,16.54 15.3,16.56C14.84,16.58 14.83,16.92 12.34,15.83C9.85,14.74 8.35,12.08 8.23,11.91C8.11,11.74 7.27,10.53 7.31,9.3C7.36,8.08 8,7.5 8.26,7.26C8.5,7 8.77,6.97 8.94,7H9.41C9.56,7 9.77,6.94 9.96,7.45L10.65,9.32C10.71,9.45 10.75,9.6 10.66,9.76L10.39,10.17L10,10.59C9.88,10.71 9.74,10.84 9.88,11.09C10,11.35 10.5,12.18 11.2,12.87C12.11,13.75 12.91,14.04 13.15,14.17C13.39,14.31 13.54,14.29 13.69,14.13L14.5,13.19C14.69,12.94 14.85,13 15.08,13.08L16.75,13.96M12,2A10,10 0 0,1 22,12A10,10 0 0,1 12,22C10.03,22 8.2,21.43 6.65,20.45L2,22L3.55,17.35C2.57,15.8 2,13.97 2,12A10,10 0 0,1 12,2M12,4A8,8 0 0,0 4,12C4,13.72 4.54,15.31 5.46,16.61L4.5,19.5L7.39,18.54C8.69,19.46 10.28,20 12,20A8,8 0 0,0 20,12A8,8 0 0,0 12,4Z"></path>
            </svg>
        </a>
    </span>
</span>