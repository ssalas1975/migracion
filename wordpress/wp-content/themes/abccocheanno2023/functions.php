<?php

global $MEJORCOCHE_DEVICE;

include_once get_stylesheet_directory() . '/helpers/AkamaiHelper.php';
include_once get_stylesheet_directory() . '/helpers/BrightCoveHelper.php';

function layout_config()
{
?>
    <!-- <?php get_page_template_slug(); ?> -->

    <!--Voonto-->
    <script src="//static.vocstatic.com/voonto2/latest/voonto.js" data-cmp="true" data-gdpr-migrate="cookie_20170731"></script>

<?php
}
add_action('wp_head', 'layout_config');

function getVocentoConfig()
{
    global $config;
    $mejorcoche_post_types = array('coche');

    $device = "desktop";
    if (mejorcoche_get_device() === "mobile") {
        $device = "mobile";
    }

    $config = VocentoHeaderAPI::LOAD_VOCENTO_SCRIPTS($device, false);

    $current_post_id = get_the_ID();
    $current_post_type = '';
    $video_id = '';

    if (empty($current_post_id)) {
        $current_post_id = '';
    } else {
        $current_post_type = get_post_type($current_post_id);
        if (in_array($current_post_type, $mejorcoche_post_types)) {
            $video_id = get_post_meta($current_post_id, 'brightcove_id', true);
        }
    }

    $content = 'content: {
                types: ' . json_encode($mejorcoche_post_types) . ',
                post: {
                    id: \'' . $current_post_id . '\',
                    type: \'' . $current_post_type . '\',
                    videoId: \'' . $video_id . '\'
                }
            }';
    $config = str_replace("content: \"$$\"", $content, $config);

    //OAS
    $OAS_FILE = file_get_contents("https://www.abc.es/2015/includes_gdp/" . $device . "/configGDPMedio.json");
    $config = str_replace("media: \"$$\"", "media: " . $OAS_FILE, $config);

    $OAS_FILE = file_get_contents("https://www.abc.es/2015/includes_gdp/" . $device . "/externo/mejorcoche/configGDP.json");
    $config = str_replace("options: \"$$\"", "options: " . $OAS_FILE, $config);

    $markup = mejorcoche_get_analytic_markup();
    $config = str_replace("'voc_se': 'motor'", "'voc_se': '" . $markup['voc_se'] . "'", $config);
    $config = str_replace("'voc_s1': 'coche-ano'", "'voc_s1': '" . $markup['voc_s1'] . "'", $config);
    $config = str_replace("'voc_s2': 'microsite'", "'voc_s2': '" . $markup['voc_s2'] . "'", $config);
    $config = str_replace("'voc_s3': ''", "'voc_s3': '" . $markup['voc_s3'] . "'", $config);
    $config = str_replace("'voc_s4': ''", "'voc_s4': '" . $markup['voc_s4'] . "'", $config);
    $config = str_replace("'voc_pu': 'methode'", "'voc_pu': '" . $markup['voc_pu'] . "'", $config);
    $config = str_replace("'voc_pr': '1'", "'voc_pr': '" . $markup['voc_pr'] . "'", $config);
    $config = str_replace("'voc_pl': 'm-responsive'", "'voc_pl': '" . $markup['voc_pl'] . "'", $config);
    $config = str_replace("'voc_idi': 'es'", "'voc_idi': '" . $markup['voc_idi'] . "'", $config);
    $config = str_replace("'voc_ed': ''", "'voc_ed': '" . $markup['voc_ed'] . "'", $config);
    $config = str_replace("'voc_tn': 'portadilla'", "'voc_tn': '" . $markup['voc_tn'] . "'", $config);
    $config = str_replace("'voc_tc': 'portadilla'", "'voc_tc': '" . $markup['voc_tc'] . "'", $config);
    $config = str_replace("'voc_or': 'RL'", "'voc_or': '" . $markup['voc_or'] . "'", $config);
    $config = str_replace("'voc_au': ''", "'voc_au': '" . $markup['voc_au'] . "'", $config);
    $config = str_replace("'voc_top': ''", "'voc_top': '" . $markup['voc_top'] . "'", $config);
    $config = str_replace("'voc_fep': ''", "'voc_fep': '" . $markup['voc_fep'] . "'", $config);
    $config = str_replace("'voc_fem': ''", "'voc_fem': '" . $markup['voc_fem'] . "'", $config);
    $config = str_replace("'voc_tcnew': 'portadilla'", "'voc_tcnew': '" . $markup['voc_tcnew'] . "'", $config);
    $config = str_replace("'voc_ate': ''", "'voc_ate': '" . $markup['voc_ate'] . "'", $config);

    echo $config;
}
add_action('wp_head', 'getVocentoConfig');

function getVocentoTrackingBody()
{
    $device = "desktop";
    if (mejorcoche_get_device() === "mobile") {
        $device = "mobile";
    }

    echo VocentoHeaderAPI::LOAD_CUSTOM_BLOCK($device, false, 'trackingBody');
}
//add_action('td_wp_booster_after_header', 'getVocentoTrackingBody');

function getJsFooter()
{
    echo VocentoHeaderAPI::LOAD_CUSTOM_BLOCK('desktop', false, 'jsFooter');
}

add_action('wp_footer', 'getJsFooter');

function register_my_menus()
{
    register_nav_menus(
        array(
            'main-menu'      => __('Menu de cabecera'),
            'hamburger-menu' => __('Hamburger Menu'),
            'bottom-menu'    => __('Menu footer')
        )
    );
}

function abccoche_widgets_init()
{
    register_sidebar(array(
        'name'          => __('Sidebar en menú', 'abccoche'),
        'id'            => 'sidebar-head',
        'description'   => __('Sidebar en menú.', 'abccoche'),
        'before_widget' => '<div id="%1$s" class="head-widget widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<span class="widget-title">',
        'after_title'   => '</span>',
    ));

    register_sidebar(array(
        'name'          => __('Sidebar después de página genérica', 'abccoche'),
        'id'            => 'sidebar-after-page',
        'description'   => __('Sidebar después de página genérica.', 'abccoche'),
        'before_widget' => '<div id="%1$s" class="head-widget widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<span class="widget-title">',
        'after_title'   => '</span>',
    ));

    register_sidebar(array(
        'name'          => __('Sidebar antes de página genérica', 'abccoche'),
        'id'            => 'sidebar-before-page',
        'description'   => __('Sidebar antes de página genérica.', 'abccoche'),
        'before_widget' => '<div id="%1$s" class="head-widget widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<span class="widget-title">',
        'after_title'   => '</span>',
    ));

    register_sidebar(array(
        'name'          => __('Cabecera: Patrocinadores', 'abccoche'),
        'id'            => 'sidebar-patrocinadores',
        'description'   => __('Justo después del logo', 'abccoche'),
        'before_widget' => '<span id="%1$s" class="patrocinador-widget widget %2$s">',
        'after_widget'  => '</span>',
        'before_title'  => '',
        'after_title'   => '',
    ));

    register_sidebar(array(
        'name'          => __('Detalle: Después del contenido', 'abccoche'),
        'id'            => 'sidebar-table-post',
        'description'   => __('Aparece después del detalle.', 'abccoche'),
        //        'before_widget' => '<div id="%1$s" class="rankingpersonalizado main-widget widget %2$s">',
        //        'after_widget'  => '</div>',
        'before_widget' => '',
        'after_widget'  => '',
        'before_title'  => '<span class="widget-title">',
        'after_title'   => '</span>',
    ));

    register_sidebar(array(
        'name'          => __('Home: Después del contenido', 'abccoche'),
        'id'            => 'sidebar-after-home',
        'description'   => __('', 'abccoche'),
        'before_widget' => '<div id="%1$s" class="main-widget widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<span class="widget-title">',
        'after_title'   => '</span>',
    ));

    register_sidebar(array(
        'name'          => __('Home: Después de la galería', 'abccoche'),
        'id'            => 'sidebar-after-gallery-home',
        'description'   => __('Appears after home content.', 'abccoche'),
        'before_widget' => '<div id="%1$s" class="main-widget widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<span class="widget-title">',
        'after_title'   => '</span>',
    ));

    register_sidebar(array(
        'name'          => __('Home: Slider', 'abccoche'),
        'id'            => 'rev-slider-page',
        'description'   => __('Slider para la home.', 'abccoche'),
        'before_widget' => '<div id="%1$s" class="main-widget widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<span class="widget-title">',
        'after_title'   => '</span>',
    ));

    register_sidebar(array(
        'name'          => __('Otras ediciones: Slider', 'abccoche'),
        'id'            => 'rev-slider-otras-ediciones',
        'description'   => __('Slider para otras ediciones.', 'abccoche'),
        'before_widget' => '<div id="%1$s" class="main-widget widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<span class="widget-title">',
        'after_title'   => '</span>',
    ));

    register_sidebar(array(
        'name'          => __('Home: After gallery Area', 'abccoche'),
        'id'            => 'sidebar-after-gallery-post',
        'description'   => __('Appears gallery posts.', 'abccoche'),
        'before_widget' => '<div id="%1$s" class="main-widget widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<span class="widget-title">',
        'after_title'   => '</span>',
    ));

    register_sidebar(array(
        'name'          => __('Otras ediciones: Sidebar debajo', 'abccoche'),
        'id'            => 'sidebar-after-otras-ediciones',
        'description'   => __('Sidebar bajo otras ediciones.', 'abccoche'),
        'before_widget' => '<div id="%1$s" class="main-widget widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<span class="widget-title">',
        'after_title'   => '</span>',
    ));

    register_sidebar(array(
        'name'          => __('Jurado: Sidebar debajo jurado', 'abccoche'),
        'id'            => 'sidebar-after-jurado',
        'description'   => __('Sidebar bajo jurado.', 'abccoche'),
        'before_widget' => '<div id="%1$s" class="main-widget widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<span class="widget-title">',
        'after_title'   => '</span>',
    ));

    register_sidebar(array(
        'name'          => __('Robapáginas sobre ranking', 'abccoche'),
        'id'            => 'sidebar-robapaginas-post',
        'description'   => __('Appears before ranking.', 'abccoche'),
        'before_widget' => '<div id="%1$s" class="main-widget widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<span class="widget-title">',
        'after_title'   => '</span>',
    ));

    register_sidebar(array(
        'name'          => __('Robapáginas bajo ranking', 'abccoche'),
        'id'            => 'sidebar-robapaginas-segundo-post',
        'description'   => __('Appears after ranking.', 'abccoche'),
        'before_widget' => '<div id="%1$s" class="main-widget widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<span class="widget-title">',
        'after_title'   => '</span>',
    ));

    register_sidebar(array(
        'name'          => __('Megabanner sobre ranking', 'abccoche'),
        'id'            => 'sidebar-megabanner-segundo-post',
        'description'   => __('Appears after posts.', 'abccoche'),
        'before_widget' => '<div id="%1$s" class="main-widget widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<span class="widget-title">',
        'after_title'   => '</span>',
    ));

    register_sidebar(array(
        'name'          => __('Megabanner bajo ranking', 'abccoche'),
        'id'            => 'sidebar-megabanner-tercero-post',
        'description'   => __('Appears after posts.', 'abccoche'),
        'before_widget' => '<div id="%1$s" class="main-widget widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<span class="widget-title">',
        'after_title'   => '</span>',
    ));

    register_sidebar(array(
        'name'          => __('After post Widget Area', 'abccoche'),
        'id'            => 'sidebar-after-post',
        'description'   => __('Appears after posts.', 'abccoche'),
        'before_widget' => '<div id="%1$s" class="main-widget widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<span class="widget-title">',
        'after_title'   => '</span>',
    ));

    register_sidebar(array(
        'name'          => __('Footer Widget Area', 'abccoche'),
        'id'            => 'sidebar-footer',
        'description'   => __('Appears in footer.', 'abccoche'),
        'before_widget' => '<div id="%1$s" class="footer-widget widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<span class="widget-title">',
        'after_title'   => '</span>',
    ));

    register_sidebar(array(
        'name'          => __('Footer Sociak Networks', 'abccoche'),
        'id'            => 'redes-sociales',
        'description'   => __('Appears in footer.', 'abccoche'),
        'before_widget' => '<div id="%1$s" class="footer-widget widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<span class="widget-title">',
        'after_title'   => '</span>',
    ));

    register_sidebar(array(
        'name'          => __('Candidatos: Sidebar página de candidatos', 'abccoche'),
        'id'            => 'sidebar-after-candidatos',
        'description'   => __('Barra para la página de candidatos.', 'abccoche'),
        'before_widget' => '<div id="%1$s" class="main-widget widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<span class="widget-title">',
        'after_title'   => '</span>',
    ));

    register_sidebar(array(
        'name'          => __('Votar: Sidebar página votar delante del listado', 'abccoche'),
        'id'            => 'sidebar-before-votar',
        'description'   => __('Contenidos para la página de votar.', 'abccoche'),
        'before_widget' => '<div id="%1$s" class="main-widget widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<span class="widget-title">',
        'after_title'   => '</span>',
    ));

    register_sidebar(array(
        'name'          => __('Votar: Sidebar página votar tras listado', 'abccoche'),
        'id'            => 'sidebar-after-votar',
        'description'   => __('Contenidos para la página de votar.', 'abccoche'),
        'before_widget' => '<div id="%1$s" class="main-widget widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<span class="widget-title">',
        'after_title'   => '</span>',
    ));


    register_sidebar(array(
        'name'          => __('Premio: Sidebar página premio antes contenido', 'abccoche'),
        'id'            => 'sidebar-before-premio',
        'description'   => __('Contenidos para la página de premio.', 'abccoche'),
        'before_widget' => '<div id="%1$s" class="main-widget widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<span class="widget-title">',
        'after_title'   => '</span>',
    ));

    register_sidebar(array(
        'name'          => __('Premio: Sidebar página premio después contenido', 'abccoche'),
        'id'            => 'sidebar-after-premio',
        'description'   => __('Contenidos para la página de premio.', 'abccoche'),
        'before_widget' => '<div id="%1$s" class="main-widget widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<span class="widget-title">',
        'after_title'   => '</span>',
    ));

    register_sidebar(array(
        'name'          => __('Premio: Sidebar página premio después contenido (blanco)', 'abccoche'),
        'id'            => 'sidebar-after-premio-white',
        'description'   => __('Contenidos para la página de premio.', 'abccoche'),
        'before_widget' => '<div id="%1$s" class="main-widget widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<span class="widget-title">',
        'after_title'   => '</span>',
    ));

    register_sidebar(array(
        'name'          => __('Sidebar patrocinadores top global movil', 'abccoche'),
        'id'            => 'sidebar-very-top',
        'description'   => __('Sidebar en el top.', 'abccoche'),
        'before_widget' => '<div id="%1$s" class="head-widget widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<span class="widget-title">',
        'after_title'   => '</span>',
    ));

    register_sidebar(array(
        'name'          => __('Parte copyright', 'abccoche'),
        'id'            => 'sidebar-copyright',
        'description'   => __('Parte copyright.', 'abccoche'),
        'before_widget' => '<span>',
        'after_widget'  => '</span>',
        'before_title'  => '<span class="widget-title">',
        'after_title'   => '</span>',
    ));

    register_sidebar(array(
        'name'          => __('Gracias por votar', 'abccoche'),
        'id'            => 'sidebar-gracias-votar',
        'description'   => __('Gracias por votar.', 'abccoche'),
        'before_widget' => '<span>',
        'after_widget'  => '</span>',
        'before_title'  => '<span class="widget-title">',
        'after_title'   => '</span>',
    ));
}

add_action('init', 'register_my_menus');
add_action('widgets_init', 'abccoche_widgets_init');

/* permitir subir archivos con extensión svg*/
add_filter('upload_mimes', 'custom_upload_mimes');
function custom_upload_mimes($existing_mimes = array())
{
    // Add the file extension to the array
    $existing_mimes['svg'] = 'image/svg+xml';
    $existing_mimes['svgz'] = 'image/svg+xml';
    return $existing_mimes;
}


/**
 * Funciones para realizar las redirecciones de dominio
 */
//añade al path el dominio para la redirección
//function CF_replace_domain($content) {
//    if(is_single() || is_page() || is_home() || (is_404() && !is_admin())){
//        $urlpars=parse_url($content);
//        if(strpos($content, 'pre-mejorcoche-2020.abc.es') > 0) {
//            return "https://pre-mejorcoche.abc.es/".$urlpars["path"];
//
//        }
//
//        if(strpos($content, 'mejorcoche-2020.abc.es') > 0) {
//
//            echo '<!--DEBUG CF_replace_domain()';
//            var_dump("https://mejorcoche.abc.es/".$urlpars["path"]);
//            var_dump("https://mejorcoche-2020.abc.es".$urlpars["path"]);
//            echo ' -->';
//
//            return "https://mejorcoche.abc.es/".$urlpars["path"];
//
//        }
//        return $content;
//    }
//
//    return $content;
//}

/*
function CF_replace_domain($content)
{
    if (!is_admin()) {
        $urlpars=parse_url($content);
        if ( ( isset($_ENV["ENVIRON"]) && ($_ENV["ENVIRON"] == "DES") ) || ( isset($_ENV["ENVIRON"]) && ($_ENV["ENVIRON"] == "PRE") ) ) {
            if (strpos($content, "pre-mejorcoche.abc.es") > 0) {
                return "https://pre-mejorcoche.abc.es".$urlpars["path"];
            }
        } else {
            // if (strpos($content, 'mejorcoche-2020.abc.es') > 0) {
            //     return "https://mejorcoche-2020.abc.es".$urlpars["path"];
            // }
            if (strpos($content, 'mejorcoche.abc.es') > 0) {
                return "https://mejorcoche.abc.es".$urlpars["path"];
            }
        }
        return $content;
    }
    return $content;
}
*/

function CF_replace_domain($content)
{
    if (!is_admin()) {
        $urlpars = parse_url($content);
        if ( ( isset($_ENV["ENVIRON"]) && ($_ENV["ENVIRON"] == "DES") ) || ( isset($_ENV["ENVIRON"]) && ($_ENV["ENVIRON"] == "PRE") ) ) {
            if (strpos($content, "pre-mejorcoche.abc.es") > 0) {
                return "https://pre-mejorcoche.abc.es" . $urlpars["path"];
            }
        } else {
            // if (strpos($content, 'mejorcoche-2020.abc.es') > 0) {
            //     return "https://mejorcoche-2020.abc.es".$urlpars["path"];
            // }
            if (strpos($content, 'mejorcoche.abc.es') > 0) {
                return "https://mejorcoche.abc.es" . $urlpars["path"];
            }
        }
        return $content;
    }
    return $content;
}

function cleanString($text)
{
    $utf8 = array(
        '/[áàâãªä]/u'   =>   'a',
        '/[ÁÀÂÃÄ]/u'    =>   'A',
        '/[ÍÌÎÏ]/u'     =>   'I',
        '/[íìîï]/u'     =>   'i',
        '/[éèêë]/u'     =>   'e',
        '/[ÉÈÊË]/u'     =>   'E',
        '/[óòôõºö]/u'   =>   'o',
        '/[ÓÒÔÕÖ]/u'    =>   'O',
        '/[úùûü]/u'     =>   'u',
        '/[ÚÙÛÜ]/u'     =>   'U',
        '/ç/'           =>   'c',
        '/Ç/'           =>   'C',
        '/ñ/'           =>   'n',
        '/Ñ/'           =>   'N',
        '/:/'           =>   '',
        '/_/'           =>   '-', // UTF-8 hyphen to "normal" hyphen
        '/[’‘‹›‚]/u'    =>   ' ', // Literally a single quote
        '/[“”«»„]/u'    =>   ' ', // Double quote
        '/ /'           =>   ' ', // nonbreaking space (equiv. to 0x160)
    );
    return preg_replace(array_keys($utf8), array_values($utf8), $text);
}

add_filter('script_uri', 'CF_replace_domain');
add_filter('stylesheet_uri', 'CF_replace_domain');
add_filter('bloginfo_url', 'CF_replace_domain');
add_filter('bloginfo', 'CF_replace_domain');
add_filter('post_link', 'CF_replace_domain');
add_filter('category_link', 'CF_replace_domain');
add_filter('category_feed_link', 'CF_replace_domain');
add_filter('wp_get_attachment_url', 'CF_replace_domain');
add_filter('wp_get_attachment_thumb_url', 'CF_replace_domain');
add_filter('post_comments_feed_link', 'CF_replace_domain');
add_filter('author_link', 'CF_replace_domain');
add_filter('author_feed_link', 'CF_replace_domain');
add_filter('plugins_url', 'CF_replace_domain');
add_filter('bloginfo_rss', 'CF_replace_domain');
add_filter('home_url', 'CF_replace_domain');
add_filter('script_loader_src', 'CF_replace_domain');
add_filter('style_loader_src', 'CF_replace_domain');
add_filter('stylesheet_directory_uri', 'CF_replace_domain');
add_filter('site_url', 'CF_replace_domain');
add_filter('template_directory_uri', 'CF_replace_domain');
add_filter('esc_url', 'CF_replace_domain');
add_filter('wp_calculate_image_srcset', 'return_false');
add_filter('nav_menu_link_attributes', 'filter_function_name', 10, 3);

function filter_function_name($atts, $item, $args)
{
    $slug = $atts['href'];
    //$slug = str_replace("mejorcoche-2020.abc.es", "mejorcoche.abc.es", $slug);
    $atts['href'] = $slug;

    if ($slug === "el-premio") {
        $atts['href'] = 'https://mejorcoche.abc.es/';
    }

    return $atts;
}


/**
 * Obtiene el device que ha realizado la petici�n de headers enviadas por Akamai o por el /amp de la url
 * @return mixed
 */
function mejorcoche_get_device()
{
    global $MEJORCOCHE_DEVICE;

    if ($MEJORCOCHE_DEVICE && isset($MEJORCOCHE_DEVICE)) {
        return $MEJORCOCHE_DEVICE;
    }

    if (mejorcoche_is_amp_endpoint()) {
        $device = "amp";
    } else {
        $device = AkamaiHelper::GET_DEVICE();
    }

    $MEJORCOCHE_DEVICE = $device;
    return $MEJORCOCHE_DEVICE;
}

/**
 * Comprueba si la peticion es AMP
 * @return boolean
 */
function mejorcoche_is_amp_endpoint()
{
    return false !== get_query_var(defined('MEJORCOCHE_AMP_QUERY_VAR') ? MEJORCOCHE_AMP_QUERY_VAR : 'amp', false);
}

if (!function_exists('getallheaders')) {
    function getallheaders()
    {
        $headers = [];
        foreach ($_SERVER as $name => $value) {
            if (substr($name, 0, 5) == 'HTTP_') {
                $headers[str_replace(' ', '-', ucwords(strtolower(str_replace('_', ' ', substr($name, 5)))))] = $value;
            }
        }
        return $headers;
    }
}


function mejorcoche_getUserIpAddr()
{
    if (!empty($_SERVER['HTTP_CLIENT_IP'])) {
        //ip from share internet
        $ip = $_SERVER['HTTP_CLIENT_IP'];
    } elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
        //ip pass from proxy
        $ip = $_SERVER['HTTP_X_FORWARDED_FOR'];
    } else {
        $ip = $_SERVER['REMOTE_ADDR'];
    }
    return $ip;
}


function mejorcoche_get_analytic_markup()
{
    global $post;
    global $wp_query;
    global $paged;
    global $wp;

    $meta_values    =   [];
    $voc_tn         =   'portadilla';
    $voc_tc         =   'portadilla';

    $meta_values['report_suite']    =   'vocabces,voces';
    $meta_values['voc_se']          =   'motor';
    $meta_values['voc_s1']          =   'coche-ano';
    $meta_values['voc_s2']          =   'microsite';
    $meta_values['voc_s3']          =   '';
    $meta_values['voc_s4']          =   '';
    $meta_values['voc_pu']          =   'wordpress';
    $meta_values['scrollInfinito']  =   'false';
    $meta_values['voc_pr']          =   '1';
    $meta_values['voc_pl']          =   'm-responsive';
    $meta_values['voc_idi']         =   'es';
    $meta_values['voc_ed']          =   'nacional';
    $meta_values['slot']            =   $paged;
    $meta_values['voc_ate']         =   'no';
    $meta_values['voc_tn']          =   $voc_tn;
    $meta_values['voc_tc']          =   $voc_tc;
    $meta_values['voc_or']          =   '';
    $meta_values['voc_au']          =   '';
    $meta_values['voc_top']         =   '';
    $meta_values['voc_tcnew']       =   $voc_tc;

    $slug = $post->post_name;

    if (is_single()) {
        $postType = get_post_type($post->ID);
        switch ($postType) {
            case 'coche':
                //                $meta_values['voc_fep' ]        =   get_the_time("YmdHis");
                //                $meta_values['voc_fem']         =   get_the_modified_time("YmdHis");
                $meta_values['voc_s3']      =   'candidatos';
                $meta_values['voc_tn']      =   $slug;
                $meta_values['voc_tc']      =   'ficha';
                $meta_values['voc_tcnew']   =   'ficha';
                break;
        }
    }

    if (is_404()) {
        $meta_values['voc_tn']              =   'failover';
        $meta_values['voc_tc']              =   'portadilla';
        $meta_values['voc_tcnew']           =   'error';
    }

    switch ($slug) {
        case 'coches-del-anyo':
            $meta_values['voc_s3'] = 'premiados';
            $meta_values['voc_tn'] = $voc_tn;
            $meta_values['voc_tc'] = $voc_tc;
            $meta_values['voc_tcnew'] = $voc_tc;
            break;

        case 'politica-de-privacidad':
            $meta_values['voc_s3'] = 'privacidad';
            $meta_values['voc_tn'] = $voc_tn;
            $meta_values['voc_tc'] = $voc_tc;
            $meta_values['voc_tcnew'] = $voc_tc;
            break;

        case 'gracias':
            $meta_values['voc_s3'] = 'gracias';
            $meta_values['voc_tn'] = $voc_tn;
            $meta_values['voc_tc'] = $voc_tc;
            $meta_values['voc_tcnew'] = $voc_tc;
            break;

        case 'votar':
        case 'candidatos':
        case 'comparador':
        case 'contacto':
        case 'bases':
        case 'jurado':
            $meta_values['voc_s3'] = $slug;
            $meta_values['voc_tn'] = $voc_tn;
            $meta_values['voc_tc'] = $voc_tc;
            $meta_values['voc_tcnew'] = $voc_tc;
            break;
    }

    return apply_filters('mejorcoche_meta_values', $meta_values);
}

function mejorcoche_first_category($mypost_id = false)
{
    global $post;
    if (class_exists('WPSEO_Primary_Term')) {
        $cat = new WPSEO_Primary_Term('category', $mypost_id);
        $cat = $cat->get_primary_term();
        if (isset($cat) && $cat) {
            return get_term($cat);
        }
    }
    return get_category(wp_get_post_categories($mypost_id, array('orderby' => 'term_id'))[0]);
}

//
//public function convertCsvToJsonAction () {
//
//    echo 'convertCsvToJsonAction';
//    $gold_card = 'https://www.abc.es/2018/includes/mejorcoche/gold_card_2019_trucado.csv';
//    $platinum_card = 'https://www.abc.es/2018/includes/mejorcoche/platinum_card_2019_trucado.csv';
//
//    $goldCard = csvToArray($gold_card, ',', 'gold');
//    $platinumCard = csvToArray($platinum_card, ',', 'platinum');
//
//    $csvsData = array(
//        "goldCar" => $goldCard,
//        "platinumCard" => $platinumCard
//    );
//
//    return $csvsData;
//}
//
//function csvToArray($file, $delimiter, $type) {
//
//    $handle = fopen($file, 'r');
//    //var_dump($handle);die();
//
//    if (($handle = fopen($file, 'r')) !== FALSE) {
//        while (($lineArray = fgetcsv($handle, 4000, $delimiter, '"')) !== FALSE) {
//            if ('platinum' === $type) {
//                $arrLine = explode(';',$lineArray[0]);
//                $arr['suscriptor']['id_'.$arrLine[0]] = $arrLine[1];
//                $arr['platinumCard'][$arrLine[1]] = $arrLine[1];
//            } else {
//                $arrLine = explode(';',$lineArray[0]);
//                $arr['goldCard'][$arrLine[0]] = $arrLine[0];
//            }
//        }
//        fclose($handle);
//    }
//    return $arr;
//}

add_filter('script_loader_tag', 'cargar_after_voonto', 10, 3);
function cargar_after_voonto($tag, $handle, $src)
{
    //    var_dump('<pre>',$tag);
    //    var_dump($handle);
    //    var_dump($src,'</pre>');
    //
    //    echo "<pre>";
    //    var_dump($handle);
    //    var_dump($src);
    //    echo "</pre>";

    //global $voontoScriptLoads;

    if (
        $handle === 'contact-form-7'
        || $handle === 'tp-tools'
        || $handle === 'revmin'
        || $handle === 'concurso_abc_js'
        || $handle === 'jquery-core'
        || $handle === 'jquery-migrate'
        || $handle === 'jquery-form'
        || $handle === 'wp-embed'
    ) {
        if (!is_admin()) {
            //$tag = '<script>Voonto.ready.then(function(app) { app.load( "' . esc_url( $src ) . '"); });</script>';

            wp_dequeue_script($handle);
            wp_deregister_script($handle);

            //$scriptTag = "<script type='text/javascript' src='$src'></script>";
            /*if (!array_key_exists($handle, $voontoScriptLoads)) {
                //$voontoScriptLoads[$handle] = $scriptTag;
                $voontoScriptLoads[$handle] = $src;


                $tag = '<script>Voonto.ready.then(function(app){';
                foreach($voontoScriptLoads as $key=>$value){
                    $tag .= 'app.load("'.$value.'");';
                }
                $tag .= '});</script>';
            }*/

            $tag = '';
        }
    }

    return $tag;
}

function cc_mime_types($mimes)
{
    $mimes['svg'] = 'image/svg+xml';
    return $mimes;
}
add_filter('upload_mimes', 'cc_mime_types');

add_theme_support('post-thumbnails');

function add_favicon()
{
    echo '<link rel="shortcut icon" type="image/png" href="' . get_template_directory_uri() . '/img/favicon.ico" />';
}

add_action('wp_head', 'add_favicon');

add_action('admin_init', function () {
    // Redirect any user trying to access comments page
    global $pagenow;

    if ($pagenow === 'edit-comments.php') {
        wp_redirect(admin_url());
        exit;
    }

    // Remove comments metabox from dashboard
    remove_meta_box('dashboard_recent_comments', 'dashboard', 'normal');

    // Disable support for comments and trackbacks in post types
    foreach (get_post_types() as $post_type) {
        if (post_type_supports($post_type, 'comments')) {
            remove_post_type_support($post_type, 'comments');
            remove_post_type_support($post_type, 'trackbacks');
        }
    }
});

// Close comments on the front-end
add_filter('comments_open', '__return_false', 20, 2);
add_filter('pings_open', '__return_false', 20, 2);

// Hide existing comments
add_filter('comments_array', '__return_empty_array', 10, 2);

// Remove comments page in menu
add_action('admin_menu', function () {
    remove_menu_page('edit-comments.php');
});

// Remove comments links from admin bar
add_action('init', function () {
    if (is_admin_bar_showing()) {
        remove_action('admin_bar_menu', 'wp_admin_bar_comments_menu', 60);
    }
});
