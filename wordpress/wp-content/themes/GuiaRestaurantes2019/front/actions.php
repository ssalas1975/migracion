<?php

//add_filter('vcheadapi_after_load_header_desktop','guiarestaurantes_after_load_header_no_amp',1,1);
//add_filter('vcheadapi_after_load_header_mobile','guiarestaurantes_after_load_header_no_amp',1,1);
//add_filter('vcheadapi_after_load_header_tablet','guiarestaurantes_after_load_header_no_amp',1,1);

//add_filter('vcheadapi_after_load_footer_desktop','guiarestaurantes_after_load_footer_no_amp',1,1);
//add_filter('vcheadapi_after_load_footer_mobile','guiarestaurantes_after_load_footer_no_amp',1,1);
//add_filter('vcheadapi_after_load_footer_tablet','guiarestaurantes_after_load_footer_no_amp',1,1);


add_filter('the_content', 'guiarestaurantes_content_filter', 1);
add_filter('the_content', 'guiarestaurantes_add_layer_inpage', 10);
add_filter('the_content', 'guiarestaurantes_amp_replace_iframe', 90);
add_filter('the_content', 'guiarestaurantes_content_filter_amp', 90);
add_filter('home_url', 'GR_replace_domain', 1);
add_filter('content_sindicador', 'GR_replace_domain_synd', 1);
add_filter('images_sindicador', 'GR_replace_domain_img_synd', 1);
add_filter('script_uri', 'GR_replace_domain', 1);
add_filter('stylesheet_uri', 'GR_replace_domain', 1);
add_filter('bloginfo_url', 'GR_replace_domain', 1);
add_filter('bloginfo', 'GR_replace_domain', 1);
add_filter('post_link', 'GR_replace_domain', 1);
add_filter('category_link', 'GR_replace_domain', 1);
add_filter('category_feed_link', 'GR_replace_domain', 1);
add_filter('wp_get_attachment_url', 'GR_replace_img_domain', 1);
add_filter('wp_get_attachment_thumb_url', 'GR_replace_img_domain', 1);
add_filter('post_comments_feed_link', 'GR_replace_domain', 1);
add_filter('author_link', 'GR_replace_domain', 1);
add_filter('author_feed_link', 'GR_replace_domain', 1);
add_filter('plugins_url', 'GR_replace_domain', 1);
add_filter('bloginfo_rss', 'GR_replace_domain', 1);
add_filter('script_loader_src', 'GR_replace_domain', 1);
add_filter('style_loader_src', 'GR_replace_domain', 1);
add_filter('stylesheet_directory_uri', 'GR_replace_domain', 1);
add_filter('site_url', 'GR_replace_domain', 1);
add_filter('template_directory_uri', 'GR_replace_domain', 1);
add_filter('esc_url', 'GR_replace_domain', 1);
add_filter('site_url', 'GR_replace_domain', 1);
add_filter('the_permalink', 'GR_replace_domain', 1);
add_filter('post_link', 'GR_replace_domain', 1);
add_filter('get_site_url', 'GR_replace_domain', 1);
add_action('parse_request',  'guiarestaurantes_parse_sitemapxml_rules');
add_filter('template_redirect', 'guiarestaurantes_check404', 1);
add_action('pre_get_posts',  'guiarestaurantes_pre_get_posts', 10);
add_filter('the_content', 'guiarestaurantes_content_filter', 1);
add_filter('the_content', 'guiarestaurantes_add_layer_inpage', 10);
add_filter('the_content', 'guiarestaurantes_amp_replace_iframe', 90);
add_filter('guiarestaurantes_widget_execphp', 'guiarestaurantes_content_filter', 90);
add_filter('author_link', 'guiarestaurantes_author_link', 10, 2);
add_action('init', 'guiarestaurantes_rewrite');
add_filter('get_pagenum_link', 'guiarestaurantes_get_pagenum_link');
add_filter('sindicador_recid', 'guiarestaurantes_sindicador_recid');
add_filter('sindicador_blogid', 'guiarestaurantes_sindicador_recid');
add_filter('wpseo_sitemap_exclude_taxonomy', 'guiarestaurantes_sitemap_exclude_taxonomy', 10, 2);

//add_action( 'wp_enqueue_scripts', 'guiarestaurantes_add_customjs' );
add_action('after_setup_theme', 'guiarestaurantes_get_ads_widgets', 1);
add_filter('vcheadapi_after_load_block_vocento config', 'guiarestaurantes_analytic_markup_replace');
add_filter('user_trailingslashit', 'guiarestaurantes_trailslash', 10, 2);
add_filter('home_url', 'guiarestaurantes_add_trailslash', 10, 2);
add_filter('site_url', 'guiarestaurantes_add_trailslash', 10, 2);
add_filter('guiarestaurantes_pre_render_footer', 'guiarestaurantes_analytic_markup_replace_amp', 10, 1);
add_filter('post_thumbnail_html', 'remove_thumbnail_dimensions', 10);
add_filter('img_caption_shortcode', 'remove_thumbnail_dimensions');
add_filter('wp_caption', 'remove_thumbnail_dimensions', 10);
add_filter('caption', 'remove_thumbnail_dimensions', 10);
add_shortcode('wp_caption', 'guiarestaurantes_html5_caption');
add_shortcode('caption', 'guiarestaurantes_html5_caption');
add_filter('get_sidebars_in_home', 'guiarestaurantes_amp_limit_widgets_home', 1, 1);
add_filter('get_sidebars_in_post', 'guiarestaurantes_amp_limit_widgets_post', 1, 1);
add_filter('get_sidebars_in_category', 'guiarestaurantes_amp_limit_widgets_category', 1, 1);
add_filter('get_sidebars_in_tag', 'guiarestaurantes_amp_limit_widgets_tag', 1, 1);
add_filter('get_sidebars_in_page', 'guiarestaurantes_amp_limit_widgets_post', 1, 1);
add_filter('get_sidebars_in_tax', 'guiarestaurantes_amp_limit_widgets_tax', 1, 1);
add_filter('get_sidebars_in_search', 'guiarestaurantes_amp_limit_widgets_search', 1, 1);
add_filter('get_sidebars_in_404', 'guiarestaurantes_amp_limit_widgets_404', 1, 1);
add_filter('get_sidebars_in_generic', 'guiarestaurantes_amp_limit_widgets_generic', 1, 1);
add_filter('request', 'guiarestaurantes_process_post_locked_url');
add_filter('post_link', 'guiarestaurantes_post_link_filter', 10, 3);
add_filter('request', 'guiarestaurantes_check_taxonomy_url');


add_filter('amp_css_file', function ($file_path) {

    if (is_single())
        return $file_path . "estilos-wordpress.css";
    if (is_author())
        return $file_path . "estilos-wordpress-portada-autor.css";

    return $file_path . "estilos-wordpress-portada.css";
});

function guiarestaurantes_parse_sitemapxml_rules(&$wp)
{


    if ($wp->matched_query && (strpos($wp->matched_query, 'sitemap_news.xml') !== false || strpos($wp->matched_query, 'sitemap_news') !== false)) {
        header("Content-type:text/xml");
        echo '<?xml version="1.0" encoding="UTF-8"?><urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns:news="http://www.google.com/schemas/sitemap-news/0.9">';
        echo guiarestaurantes_gnews_sitemap();
        echo '</urlset>';
        exit();
    }
}





function guiarestaurantes_check_taxonomy_url($query_vars)
{

    //Miramos si es un tipo de cocina o rango de precio
    if ($query_vars['localidad']) {
        $is_tipoCocina = get_term_by('slug', $query_vars['localidad'], 'tipo-cocina');
        if ($is_tipoCocina) {
            $query_vars['tipo-cocina'] = $query_vars['localidad'];
            unset($query_vars['localidad']);
        }

        $is_rangoPrecio = get_term_by('slug', $query_vars['localidad'], 'rango-precio');
        if ($is_rangoPrecio) {
            $query_vars['rango-precio'] = $query_vars['localidad'];
            unset($query_vars['localidad']);
        }
    }

    return $query_vars;
}

function guiarestaurantes_content_filter($content)
{

    $content = guiarestaurantes_content_filter_common($content);

    if (guiarestaurantes_is_amp_endpoint()) {
        return guiarestaurantes_content_filter_amp($content);
    } else {
        return guiarestaurantes_content_filter_desktop($content);
    }
}

function guiarestaurantes_content_filter_common($content)
{


    //dominio
    $re = '/http:\/\//m';
    $replace = 'https://';
    $content = preg_replace($re, $replace, $content);

    $re = '/<blockquote(>|(.[^>]+)>)/m';
    $replace = '<figure class="sumario"><span class="texto-sumario">';
    $content = preg_replace($re, $replace, $content);


    $re = '/<\/blockquote>/m';
    $replace = '</span></figure>';
    $content = preg_replace($re, $replace, $content);

    return $content;

    $re = '/<p>&nbsp;<\/p>/ms';
    $replace = '';

    return preg_replace($re, $replace, $content);
}

function guiarestaurantes_content_filter_amp($content)
{

    if (!guiarestaurantes_is_amp_endpoint()) {
        return $content;
    }

    //Si no hay contenido seguimos
    if ($content == "")
        return $content;

    $content = guiarestaurantes_content_filter_amp_styles($content);
    $content = guiarestaurantes_content_filter_amp_scripts($content);
    $content = guiarestaurantes_content_filter_amp_image($content);
    $content = guiarestaurantes_amp_replace_iframe($content);
    $content = guiarestaurantes_content_filter_amp_generic($content);

    return $content;
}

function guiarestaurantes_content_filter_desktop($content)
{

    //$re = '/<(p|a)(.+)img(.[^>]+)>(<(.[^>]+)>)?/m';
    $re = '/<img(.[^>]+)>/m';


    preg_match_all($re, $content, $matches);


    foreach ($matches as $match) {
        foreach ($match as $match_image) {

            $re = '/class="(.[^\"]+)"/m';
            preg_match_all($re, $match_image, $matches_class);


            $figure_class = "";
            $span_image_class = "";
            $classes = $matches_class[1][0];
            $figure_class = "class='imagen completa'";


            if (strpos($classes, "alignnone") !== false) {
                $span_image_class = "class='imagen completa'";
            }

            if (strpos($classes, "alignright") !== false) {
                $figure_class = "class='derecha'";
                $span_image_class = "class='image'";
            }

            if (strpos($classes, "alignleft") !== false) {
                $figure_class = "class='izquierda'";
                $span_image_class = "class='image'";
            }

            if (strpos($classes, "aligncenter") !== false) {
                $span_image_class = "class='imagen completa'";
            }



            //switch($matches_class[1][0]){
            //    case 'alignnone':$span_image_class="class='imagen completa'"; break;
            //    case 'alignright':$figure_class="class='derecha'";$span_image_class="class='image'";break;
            //    case 'alignleft':$figure_class="class='izquierda'";$span_image_class="class='image'";break;
            //    case 'aligncenter':$span_image_class="class='imagen completa'";break;
            //    default:$figure_class="class='imagen completa'"; break;
            //}


            $re = '/src=\"(.[^\"]+)\"/m';
            preg_match_all($re, $match_image, $matches_src);

            if (count($matches_src) && $matches_src[1]) {
                $img_src = $matches_src[1][0];
                $html = '';
                $html .= '<figure ' . $figure_class . '>';
                $html .= '<span ' . $span_image_class . '>';
                $html .= '<img src="' . $img_src . '" alt="">';
                $html .= '</span>';
                //$html.='<figcaption class="pie-foto"></figcaption>';
                $html .= '</figure><p>';

                $content = str_replace($match_image, $html, $content);
            }
        }
    }

    return $content;
}



function guiarestaurantes_sindicador_recid($recid)
{
    return "gr" . $recid;
}

function guiarestaurantes_get_pagenum_link($page_link)
{

    return preg_replace('/\/\/([0-9]+)/m', '/${1}', $page_link);
}

function guiarestaurantes_add_layer_inpage($content)
{

    if (guiarestaurantes_get_device() == "desktop") {
        preg_match_all("/<p(.[^>]+)?>(.*)<\/p>/m", $content, $matches);
        if ($matches && count($matches) && count($matches[0]) >= 1) {
            $second_p = $matches[0][1];
            if ($second_p) {
                $second_replace = $second_p . '<aside class="roba-intercalado sin-fondo layer_inpage"><span class="creatividad cmv_intext" data-voc-vam data-voc-vam-position="layer_inpage" data-voc-vam-outofpage="true" id="layer_inpage-id"></span></aside>';
                $content = str_replace($second_p, $second_replace, $content);
            }
        }
    }
    return $content;
}

/**
 * Si la peticion es 404, se busca una url anterior asociada a algun post y hace 301
 */
function guiarestaurantes_process_post_locked_url($query_vars)
{

    global $wp_query;

    //$actual_link = "http://$_SERVER[HTTP_HOST]$_SERVER[REQUEST_URI]";
    $actual_uri = "$_SERVER[REQUEST_URI]";

    if ($wp_query->query["category_name"] != "scripts" &&  strpos($wp_query->query["category_name"], 'wp-content') === false) {



        $args = array(
            'posts_per_page' => 1,
            'meta_query' => array(
                'relation' => 'OR',
                array(
                    'key' => '_locked_slug',
                    'value' => $actual_uri,
                    'compare' => '='
                ),

                array(
                    'key' => '_locked_slug',
                    'value' => substr($actual_uri, 0, strlen($actual_uri) - 1),
                    'compare' => '='
                )
            )
        );


        $query = get_posts($args);
        $locked_found_post = $query;


        if ($locked_found_post && count($locked_found_post) > 0) {
            unset($query_vars['category_name']);
            $query_vars['p'] = $locked_found_post[0]->ID;
        }
    }
    return $query_vars;
}

function guiarestaurantes_post_link_filter($url, $post, $leavename = false)
{

    $_locked_slug = get_post_meta($post->ID, "_locked_slug", true);
    if ($_locked_slug) {
        $neturl = network_site_url();
        return substr($neturl, 0, strlen($neturl) - 1) . $_locked_slug;
    }

    return $url;
}

function guiarestaurantes_amp_limit_widgets_home($sidebars)
{
    return array(
        'gr-home-sidebar-top-desktop',
        'gr-home-middle-desktop',
        'gr-home-bottom-desktop'
    );
}

function guiarestaurantes_amp_limit_widgets_post($sidebars)
{
    return array(
        'gr-post-desktop'
    );
}

function guiarestaurantes_amp_limit_widgets_category($sidebars)
{
    return array();
}

function guiarestaurantes_amp_limit_widgets_tag($sidebars)
{
    return array();
}

function guiarestaurantes_amp_limit_widgets_tax($sidebars)
{
    return array(
        'gr-tax-sidebar-top',
        'gr-tax-sidebar-bottom'
    );
}

function guiarestaurantes_amp_limit_widgets_search($sidebars)
{
    return array(
        'gr-search-desktop'
    );
}

function guiarestaurantes_amp_limit_widgets_404($sidebars)
{
    return array(
        'gr-404-desktop'
    );
}

function guiarestaurantes_amp_limit_widgets_generic($sidebars)
{
    return array(
        'gr-general-desktop'
    );
}

function guiarestaurantes_analytic_markup_replace($header)
{

    $device = "desktop";
    if (guiarestaurantes_get_device() == "mobile")
        $device = "mobile";


    //OAS
    $OAS_FILE = file_get_contents("https://www.abc.es/2015/includes_gdp/" . $device . "/configGDPMedio.json");
    $header = str_replace("media: \"$$\"", "media: " . $OAS_FILE, $header);

    $blog = "/";
    if (get_current_blog_id() != 1)
        $blog = get_blog_details()->path;

    $OAS_FILE = file_get_contents("https://www.abc.es/2015/includes_gdp/" . $device . "/guia-restaurantes/configGDP.json");
    // $OAS_FILE=file_get_contents("https://www.abc.es/2015/includes_gdp/".$device."/externo/blogs".$blog."configGDP.json");
    $header = str_replace("options: \"$$\"", "options: " . $OAS_FILE, $header);


    $markup = guiarestaurantes_get_analytic_markup();
    $header = str_replace("'voc_se': ''", "'voc_se': '" . $markup['voc_se'] . "'", $header);
    $header = str_replace("'voc_s1': ''", "'voc_s1': '" . $markup['voc_s1'] . "'", $header);
    $header = str_replace("'voc_s2': ''", "'voc_s2': '" . $markup['voc_s2'] . "'", $header);
    $header = str_replace("'voc_pu': 'methode'", "'voc_pu': '" . $markup['voc_pu'] . "'", $header);
    $header = str_replace("'voc_pr': '1'", "'voc_pr': '" . $markup['voc_pr'] . "'", $header);
    $header = str_replace("'voc_pl': 'm-responsive'", "'voc_pl': '" . $markup['voc_pl'] . "'", $header);
    $header = str_replace("'voc_idi': 'es'", "'voc_idi': '" . $markup['voc_idi'] . "'", $header);
    $header = str_replace("'voc_ed': 'nacional'", "'voc_ed': '" . $markup['voc_ede'] . "'", $header);
    $header = str_replace("'slot': ''", "'slot': '" . $markup['slot'] . "'", $header);
    $header = str_replace("'voc_s3': ''", "'voc_s3': '" . $markup['voc_s3'] . "'", $header);
    $header = str_replace("'voc_s4': ''", "'voc_s4': '" . $markup['voc_s4'] . "'", $header);
    $header = str_replace("'voc_tn': 'portadilla'", "'voc_tn': '" . $markup['voc_tn'] . "'", $header);
    $header = str_replace("'voc_tc': 'portadilla'", "'voc_tc': '" . $markup['voc_tc'] . "'", $header);
    $header = str_replace("'voc_or': 'RL'", "'voc_or': '" . $markup['voc_or'] . "'", $header);
    $header = str_replace("'voc_au': ''", "'voc_au': '" . $markup['voc_au'] . "'", $header);
    $header = str_replace("'voc_top': ''", "'voc_top': '" . $markup['voc_top'] . "'", $header);
    $header = str_replace("'voc_fep': ''", "'voc_fep': '" . $markup['voc_fep'] . "'", $header);
    $header = str_replace("'voc_fem': ''", "'voc_fem': '" . $markup['voc_fem'] . "'", $header);
    $header = str_replace("'voc_tcnew': 'portadilla'", "'voc_tcnew': '" . $markup['voc_tcnew'] . "'", $header);
    $header = str_replace("'voc_ate': 'blogs'", "'voc_ate': '" . $markup['voc_ate'] . "'", $header);
    $header = str_replace("'objectMetricsId': '',", "'objectMetricsId': 'guiarestaurantes',", $header);


    $header = str_replace("'idNoticia': ''", "'idNoticia': '" . $markup['noticiaid'] . "'", $header);
    $header = str_replace("'noticiaid': ''", "'noticiaid': '" . $markup['noticiaid'] . "'", $header);

    return $header;
}

function guiarestaurantes_analytic_markup_replace_amp($header)
{
    if (guiarestaurantes_is_amp_endpoint()) {
        $markup = guiarestaurantes_get_analytic_markup();
        $header = str_replace("vtm_seccion=&", "vtm_seccion=" . $markup['voc_se'] . "&", $header);
        $header = str_replace("vtm_subseccion1=&", "vtm_subseccion1=" . $markup['voc_s1'] . "&", $header);
        $header = str_replace("vtm_subseccion2=&", "vtm_subseccion2=" . $markup['voc_s2'] . "&", $header);
        $header = str_replace("vtm_subseccion3=&", "vtm_subseccion3=" . $markup['voc_s3'] . "&", $header);
        $header = str_replace("vtm_subseccion4=&", "vtm_subseccion4=" . $markup['voc_s4'] . "&", $header);
        $header = str_replace("vtm_sistemaPublicacion=methode&", "vtm_sistemaPublicacion=" . $markup['voc_pu'] . "&", $header);
        $header = str_replace("vtm_tipoDominio=0&", "vtm_tipoDominio=" . $markup['voc_pr'] . "&", $header);
        $header = str_replace("vtm_plataformaContenido=&", "vtm_plataformaContenido=" . $markup['voc_pl'] . "&", $header);
        $header = str_replace("vtm_idioma=es&", "vtm_idioma=" . $markup['voc_idi'] . "&", $header);
        $header = str_replace("vtm_edicion=nacional&", "vtm_edicion=" . $markup['voc_ede'] . "&", $header);
        $header = str_replace("vtm_titular=portadilla&", "vtm_titular=" . $markup['voc_tn'] . "&", $header);
        $header = str_replace("vtm_tipoContenido=portadilla&", "vtm_tipoContenido=" . $markup['voc_tc'] . "&", $header);
        $header = str_replace("vtm_origenContenido=RL&", "vtm_origenContenido=" . $markup['voc_or'] . "&", $header);
        $header = str_replace("vtm_firmaAutor=&", "vtm_firmaAutor=" . $markup['voc_au'] . "&", $header);
        $header = str_replace("vtm_topics=&", "vtm_topics=" . $markup['voc_top'] . "&", $header);
        $header = str_replace("vtm_fechaPrimeraPublicacion=&", "vtm_fechaPrimeraPublicacion=" . $markup['voc_fep'] . "&", $header);
        $header = str_replace("vtm_fechaModificacion=&", "vtm_fechaModificacion=" . $markup['voc_fem'] . "&", $header);
        $header = str_replace("vtm_tipoContenidoA=portadilla&", "vtm_tipoContenidoA=" . $markup['voc_tcnew'] . "&", $header);
        $header = str_replace("vtm_contenidoPremium=no&", "vtm_contenidoPremium=" . $markup['voc_ate'] . "&", $header);
    }
    return $header;
}

function guiarestaurantes_get_ads_widgets()
{

    add_action('sidebars_widgets', 'guiarestaurantes_sidebars_widgets_ads', 2, 1);
    //do_action('sidebars_widgets');

}

function guiarestaurantes_sidebars_widgets_ads($sidebar_widgets)
{

    if (!$sidebar_widgets)
        return;

    global $ad_positions_widgets, $wp_registered_sidebars;

    $local_widget_options = get_option('widget_guiarestaurantes_widget_ads');

    $global_widget_options = get_option('widget_guiarestaurantes_widget_ads_global');


    $ad_positions = [];
    $sidebar_keys = [];
    $sidebar_widgets_zones = [];

    array_push($sidebar_keys, 'gr-post-desktop');
    array_push($sidebar_keys, 'gr-tax-sidebar-top');
    array_push($sidebar_keys, 'gr-tax-sidebar-bottom');
    array_push($sidebar_keys, 'gr-home-sidebar-top-desktop');
    array_push($sidebar_keys, 'gr-home-middle-desktop');
    array_push($sidebar_keys, 'gr-home-bottom-desktop');



    foreach ($sidebar_keys as $sidebar_key) {

        if (!array_key_exists($sidebar_key, $sidebar_widgets))
            continue;

        $sidebar_widgets_zones[$sidebar_key] = array();

        foreach ($sidebar_widgets[$sidebar_key] as $widget) {
            $index = explode('-', $widget);
            $index = $index[count($index) - 1];


            if ($local_widget_options[$index]['guiarestaurantes_widget_ad_name'])
                array_push($sidebar_widgets_zones[$sidebar_key], $local_widget_options[$index]['guiarestaurantes_widget_ad_name']);
        }

        //error_log('$default_positions linea 71 de actins/front');
        $default_positions = explode(",", "robapaginas_dos,robapaginas_tres,robapaginas_cuatro,robapaginas_cinco,robapaginas_seis,robapaginas_siete");

        $sidebar_widgets_zones[$sidebar_key] = array_merge($sidebar_widgets_zones[$sidebar_key], $default_positions);
        $unique_array = array_unique($sidebar_widgets_zones[$sidebar_key]);
        $sidebar_widgets_zones[$sidebar_key] = array_values($unique_array);

        //LayerinPage a pelo. Avisado tarde
        $array_with_lip = array();
        for ($i = 0; $i < count($sidebar_widgets_zones[$sidebar_key]); $i++) {

            if ($i == 2)
                array_push($array_with_lip, "layer_inpage");

            array_push($array_with_lip, $sidebar_widgets_zones[$sidebar_key][$i]);
        }
        $sidebar_widgets_zones[$sidebar_key] = $array_with_lip;
    }


    remove_action('sidebars_widgets', 'guiarestaurantes_sidebars_widgets_ads', 2);
    $ad_positions_widgets = $sidebar_widgets_zones;
    do_action('guiarestaurantes_ads_sidebar_loaded', $sidebar_widgets_zones);
}



function guiarestaurantes_add_customjs()
{
    //  wp_register_script( 'guiarestaurantes_modulesjs', get_template_directory_uri().'/assets/js/modules.js',array(),false,true );
    //  wp_enqueue_script( 'guiarestaurantes_modulesjs' );
}




function guiarestaurantes_author_link($link, $user_id = 0)
{
    return str_replace('author/', "autor/", $link);
}







function remove_thumbnail_dimensions($html)
{
    $html = preg_replace('/(width|height)=\"\d*\"\s/', "", $html);
    $html = preg_replace('/(width|height)=\"\d*\"\s/', "", $html);
    return $html;
}

function guiarestaurantes_html5_caption($attr, $content = null)
{

    $output = apply_filters('img_caption_shortcode', '', $attr, $content);
    if ($output != '')
        return $output;

    if (guiarestaurantes_is_amp_endpoint()) {

        return guiarestaurantes_caption_amp($attr, $content);
    } else {
        return guiarestaurantes_caption_desktop($attr, $content);
    }


    return $content;
}

function guiarestaurantes_caption_amp($attr, $content)
{


    extract(shortcode_atts(array(
        'id' => '',
        'align' => 'alignnone',
        'width' => '',
        'caption' => ''
    ), $attr));


    $figure_class = "";


    switch ($align) {
        case 'alignnone':
            $figure_class = "class='imagen completa'";
            break;
        case 'alignright':
            $figure_class = "class='imagen derecha'";
            break;
        case 'alignleft':
            $figure_class = "class='izquierda'";
            break;
        case 'aligncenter':
            $figure_class = "class='imagen completa'";
            break;
        default:
            $figure_class = "class='imagen completa'";
            break;
    }

    $re = '/src=\"(.[^\"]+)\"/m';
    $rew = '/width="(.[^\"]+)"/m';
    preg_match_all($rew, $content, $width_values);

    $reh = '/height="(.[^\"]+)"/m';
    preg_match_all($reh, $content, $height_values);


    $width = $width_values[1][0];
    $height = $height_values[1][0];

    if (!$width || !$height) {
        $width = 16;
        $height = 9;
    }


    preg_match_all($re, $content, $matches);
    if (count($matches) && $matches[1]) {
        if (!$caption) {
            $re = '/<(.+)>/m';
            $caption = preg_replace($re, "", $content);
        }

        $img_src = $matches[1][0];
        $html = '';
        $html .= '<figure ' . $figure_class . '>';
        $html .= ' <amp-img src="' . $img_src . '" layout="responsive" width="' . $width . '" height="' . $height . '"></amp-img>';
        if ($caption && $caption != "")
            $html .= '<figcaption class="pie-foto">' . $caption . '</figcaption>';
        $html .= '</figure>';
        return $html;
    }

    return $content;
}

function guiarestaurantes_caption_desktop($attr, $content)
{

    extract(shortcode_atts(array(
        'id' => '',
        'align' => 'alignnone',
        'width' => '',
        'caption' => ''
    ), $attr));


    $figure_class = "";
    $span_image_class = "";

    switch ($align) {
        case 'alignnone':
            $span_image_class = "class='imagen completa'";
            break;
        case 'alignright':
            $figure_class = "class='derecha'";
            $span_image_class = "class='image'";
            break;
        case 'alignleft':
            $figure_class = "class='izquierda'";
            $span_image_class = "class='image'";
            break;
        case 'aligncenter':
            $span_image_class = "class='imagen completa'";
            break;
        default:
            $figure_class = "class='imagen completa'";
            break;
    }

    $re = '/src=\"(.[^\"]+)\"/m';

    preg_match_all($re, $content, $matches);
    if (count($matches) && $matches[1]) {
        if (!$caption) {
            $re = '/<(.+)>/m';
            $caption = preg_replace($re, "", $content);
        }

        $img_src = $matches[1][0];
        $html = '';
        $html .= '<figure ' . $figure_class . '>';
        $html .= '<span ' . $span_image_class . '>';
        $html .= '<img src="' . $img_src . '" alt="">';
        $html .= '</span>';
        if ($caption && $caption != "")
            $html .= '<figcaption class="pie-foto">' . $caption . '</figcaption>';
        $html .= '</figure>';
        return $html;
    }

    return $content;
}

function guiarestaurantes_pre_get_posts($query)
{

    if (!is_admin() && (is_tax('tipo-cocina') && $query->is_main_query()) && !is_search()) {

        $query->set('tax_query', array(
            'relation' => 'AND',
            array(
                'taxonomy' => 'provincia',
                'field' => 'id',
                'terms' => guiarestaurantes_get_provincia_madrid_id(),
                'operator' => 'IN'
            )
        ));

        $query->set('order', 'DESC');
        $query->set('meta_key', 'nota');
        $query->set('orderby', 'meta_value_num');
    }

    return $query;
}

function guiarestaurantes_add_trailslash($url)
{
    if (!is_admin() && $GLOBALS['pagenow'] != 'wp-login.php') {
        if (substr($url, strlen($url) - 1, 1) != "/")
            $url .= "/";
    }
    return $url;
}

function guiarestaurantes_trailslash($url, $type)
{
    if ('single' === $type)
        return $url;

    return trailingslashit($url);
}

function guiarestaurantes_sitemap_exclude_taxonomy($value, $taxonomy)
{

    if ($taxonomy == "post_tag" || $taxonomy == "provincia")
        return true;



    return false;
}

function guiarestaurantes_sitemap_exclude_postype($value, $posttype)
{

    if ($posttype == "page")
        return true;



    return false;
}

function guiarestaurantes_sitemap_exclude_author($var)
{
    if (get_current_blog_id() != 1) {
        return $var;
    }

    return array();
}

function  guiarestaurantes_max_entries_per_sitemap()
{
    return 10000;
}

function guiarestaurantes_gnews_sitemap()
{
    $sitemap_custom_items = '';
    $krammerResults = KrammerHelper::getLatest(500, 'fecha:' . date('Y-m-d', strtotime('-2 days')) . '%3B' . date('Y-m-d'));
    //$krammerResults=KrammerHelper::getLatest(500,'fecha:2017-01-01;'.date('Y-m-d'));
    foreach ($krammerResults->entries as $result) {
        $sitemap_custom_items .= '<url>';
        $sitemap_custom_items .= '<loc>' . $result->href . '</loc>';
        $sitemap_custom_items .= '<news:news>';
        $sitemap_custom_items .= '<news:publication>';
        $sitemap_custom_items .= '<news:name>Blogs ABC.es</news:name>';
        $sitemap_custom_items .= '<news:language>es</news:language>';
        $sitemap_custom_items .= '</news:publication>';
        $sitemap_custom_items .= '<news:publication_date>' . $result->fecha . '</news:publication_date>';
        $sitemap_custom_items .= '<news:title>' . $result->titulo . '</news:title>';
        $sitemap_custom_items .= '<news:keywords>' . $result->keywords . '</news:keywords>';
        $sitemap_custom_items .= '</news:news>';
        $sitemap_custom_items .= '</url>';
    }

    return $sitemap_custom_items;
}

function guiarestaurantes_old_sitemap()
{
    global $wpdb;
    $sitemap_custom_items = '';

    $statement = "SELECT * FROM $wpdb->postmeta WHERE meta_key = '_post_old_url'";
    $metas_urls = $wpdb->get_results($statement, ARRAY_A);
    $bsae_url = substr(network_site_url(), 0, strlen(network_site_url()) - 1);

    foreach ($metas_urls as $meta_url) {
        $sitemap_custom_items .= '<sitemap>
		<loc>' . $bsae_url . $meta_url['meta_value'] . '</loc>
		<lastmod>' . date('Y-m-d\TH:i:s\Z') . '</lastmod>
	</sitemap>';
    }
    return $sitemap_custom_items;
}

function guiarestaurantes_rewrite()
{

    add_rewrite_rule(
        'cataluna/([0-9]+)/?$',
        'index.php?provincia=cataluna&post_type=provincia&paged=$matches[1]',
        'top'
    );

    add_rewrite_rule(
        'cataluna/?$',
        'index.php?provincia=cataluna&post_type=provincia',
        'top'
    );

    add_rewrite_rule(
        'toledo/([0-9]+)/?$',
        'index.php?provincia=toledo&post_type=provincia&paged=$matches[1]',
        'top'
    );

    add_rewrite_rule(
        'toledo/?$',
        'index.php?provincia=toledo&taxonomy=provincia&pagina=2',
        'top'
    );


    flush_rewrite_rules();
}


function guiarestaurantes_analytic_markup_add_custom_js($header)
{
    $markup = guiarestaurantes_get_analytic_markup();
    ob_start();

?>
    <script>
        window.vocento.tracking.comscore.voc_se = "<?php echo $markup['voc_se'] ?>";
        window.vocento.tracking.comscore.voc_s1 = "<?php echo $markup['voc_s1'] ?>";
        window.vocento.tracking.comscore.voc_s2 = "<?php echo $markup['voc_s2'] ?>";
        window.vocento.tracking.comscore.voc_pu = "<?php echo $markup['voc_pu'] ?>";
        window.vocento.tracking.comscore.scrollInfinito = "<?php echo $markup['scrollInfinito'] ?>";
        window.vocento.tracking.comscore.voc_pr = "<?php echo $markup['voc_pr'] ?>";
        window.vocento.tracking.comscore.voc_pl = "<?php echo $markup['voc_pl'] ?>";
        window.vocento.tracking.comscore.voc_idi = "<?php echo $markup['voc_idi'] ?>";
        window.vocento.tracking.comscore.voc_ede = "<?php echo $markup['voc_ede'] ?>";
        window.vocento.tracking.comscore.slot = "<?php echo $markup['slot'] ?>";
        window.vocento.tracking.comscore.voc_s3 = "<?php echo $markup['voc_s3'] ?>";
        window.vocento.tracking.comscore.voc_s4 = "<?php echo $markup['voc_s4'] ?>";
        window.vocento.tracking.comscore.voc_tn = "<?php echo $markup['voc_tn'] ?>";
        window.vocento.tracking.comscore.voc_tc = "<?php echo $markup['voc_tc'] ?>";
        window.vocento.tracking.comscore.voc_or = "<?php echo $markup['voc_or'] ?>";
        window.vocento.tracking.comscore.voc_au = "<?php echo $markup['voc_au'] ?>";
        window.vocento.tracking.comscore.voc_top = "<?php echo $markup['voc_top'] ?>";
        window.vocento.tracking.comscore.voc_fep = "<?php echo $markup['voc_fep'] ?>";
        window.vocento.tracking.comscore.voc_fem = "<?php echo $markup['voc_fem'] ?>";
        window.vocento.tracking.comscore.voc_tcnew = "<?php echo $markup['voc_tcnew'] ?>";
        window.vocento.tracking.comscore.voc_ate = "<?php echo $markup['voc_ate'] ?>";
        window.vocento.tracking.root.objectMetricsId = 'guiarestaurantes';
    </script>
<?php
    $out = ob_get_contents();
    ob_clean();
    $header .= $out;
    return $header;
}


/**
 * Funciones para realizar las redirecciones de dominio
 */
/*
function GR_replace_domain($content)
{

if(  is_single() || is_page() || is_home() || is_404() || is_archive() && !is_admin() ){

$urlpars=parse_url($content);

if(strpos($content, 'prems-abc.srv.vocento.in/guia-restaurantes') > 0 || strpos($content, 'pre-guia-restaurantes.abc.es') > 0)
{
return "pre-www.abc.es/guia-restaurantes".$urlpars["path"];

}else{
return $content;
}

}else{
return $content;
}

}

add_filter('script_uri', 'GR_replace_domain');
add_filter('stylesheet_uri', 'GR_replace_domain');
add_filter('bloginfo_url', 'GR_replace_domain');
add_filter('bloginfo', 'GR_replace_domain');
add_filter('post_link', 'GR_replace_domain');
add_filter('category_link', 'GR_replace_domain');
add_filter('category_feed_link', 'GR_replace_domain');
add_filter('wp_get_attachment_url', 'GR_replace_domain');
add_filter('wp_get_attachment_thumb_url', 'GR_replace_domain');
add_filter('post_comments_feed_link', 'GR_replace_domain');
add_filter('author_link', 'GR_replace_domain');
add_filter('author_feed_link', 'GR_replace_domain');
add_filter('plugins_url', 'GR_replace_domain');
add_filter('bloginfo_rss', 'GR_replace_domain');
add_filter('home_url', 'GR_replace_domain');
add_filter('script_loader_src', 'GR_replace_domain');
add_filter('style_loader_src', 'GR_replace_domain');
add_filter('stylesheet_directory_uri', 'GR_replace_domain');
add_filter('site_url', 'GR_replace_domain');
add_filter('template_directory_uri', 'GR_replace_domain');
add_filter('esc_url', 'GR_replace_domain');
 */