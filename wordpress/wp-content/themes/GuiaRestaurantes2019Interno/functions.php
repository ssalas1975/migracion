<?php

//globals & consts


//includes
include_once('helpers/AkamaiHelper.php');
include_once('helpers/AMPHelper.php');
include_once('helpers/StatsHelper.php');
include_once('helpers/KrammerHelper.php');
include_once('helpers/GigyaHelper.php');
include_once('helpers/ServiceResultWrapper.php');
include_once('helpers/ACFHelper.php');
include_once('front/walkers/GuiaRestaurantesMenuWalker.php');
include_once('admin/actions.php');
include_once('front/actions.php');

include_once(get_template_directory() . '/taxonomies.php');
include_once(get_template_directory() . '/widgets.php');
include_once(get_template_directory() . '/custom_fields.php');





//pagina
update_option('pagination_base', 'pagina');
$wp_rewrite->pagination_base = '';
$wp_rewrite->flush_rules();



add_theme_support('menus');
add_theme_support('post-thumbnails');
add_theme_support('html5');
add_theme_support('customize-selective-refresh-widgets');


add_image_size('featured-home-desktop', 560, 315, true);
add_image_size('medium-home-desktop', 238, 134, true);
add_image_size('icon', 30, 30, true);

add_filter('request', 'guiarestaurantes_parse_request');


function guiarestaurantes_parse_request($query_vars)
{
    if (strpos($query_vars['localidad'], ".html") !== false) {
        $query_vars['pagename'] = str_replace(".html", "", $query_vars['localidad']);
        unset($query_vars['localidad']);
    }

    return $query_vars;
}



function guiarestaurantes_get_search_by_rango_precio($rango_precio)
{
    if (!$rango_precio) {
        return false;
    }

    $paged = (get_query_var('paged')) ? get_query_var('paged') : 1;
    $args =     array(
        'paged' => $paged,
        'meta_query' => array(
            'relation' => 'AND',
            array(
                'key'     => 'provincia',
                'value'   => guiarestaurantes_get_provincia_madrid_id(),
                'compare' => '='
            )
        )
    );

    $desde = get_term_meta($rango_precio->term_id, 'desde', true);
    $hasta = get_term_meta($rango_precio->term_id, 'hasta', true);

    if ($desde && $hasta) {
        $mq = array(
            'key'     => 'precio',
            'value'   => array($desde, $hasta),
            'type'    => 'numeric',
            'compare' => 'BETWEEN',
        );

        array_push($args['meta_query'], $mq);
    }




    $wp_query = new WP_Query($args);
    return $wp_query;
}

function guiarestaurantes_get_search_wpquery($ppp = 11)
{
    $paged = (get_query_var('paged')) ? get_query_var('paged') : 1;
    $args =     array(
        'posts_per_page' => $ppp,
        'paged' => $paged,
        's' => $_GET['s'],
        'meta_query' => array(
            'relation' => 'AND',
            array(
                'key'     => 'provincia',
                'value'   => guiarestaurantes_get_provincia_madrid_id(),
                'compare' => '='
            )
        )
    );


    $has_meta_query = false;


    $tax_query_args = array(
        array(
            'relation' => 'AND'
        )
    );

    if ($_GET['l']) {
        $has_meta_query = true;
        array_push($tax_query_args, array(
            'taxonomy' => 'localidad',
            'field'    => 'term_id',
            'terms'    => $_GET['l']
        ));
    }

    if ($_GET['tc']) {
        $has_meta_query = true;
        array_push($tax_query_args, array(
            'taxonomy' => 'tipo-cocina',
            'field'    => 'term_id',
            'terms'    => $_GET['tc']
        ));
    }

    if ($_GET['rp']) {
        if (get_term($_GET['rp'], 'rango-precio')) {
            $desde = get_term_meta($_GET['rp'], 'desde', true);
            $hasta = get_term_meta($_GET['rp'], 'hasta', true);

            if ($desde && $hasta) {
                $mq = array(
                    'key'     => 'precio',
                    'value'   => array($desde, $hasta),
                    'type'    => 'numeric',
                    'compare' => 'BETWEEN',
                );

                array_push($args['meta_query'], $mq);
            }
        }
        //$has_meta_query=true;
        //array_push($tax_query_args,array(
        //            'taxonomy' => 'rango-precio',
        //            'field'    => 'term_id',
        //            'terms'    =>$_GET['rp']
        //      ));
    }

    if ($has_meta_query) {
        $args['tax_query'] = $tax_query_args;
    }


    $wp_query = new WP_Query($args);
    return $wp_query;
}


function guiarestaurantes_render_tax_grid($term_id, $taxonomy_name, $ipp = 4)
{
    set_query_var('term_id', $term_id);
    set_query_var('taxonomy_name', $taxonomy_name);
    set_query_var('ipp', $ipp);
    guiarestaurantes_get_template_part("common/grid", "");
}

function guiarestaurantes_render_tax_slider($term_id, $taxonomy_name, $ipp = 10)
{
    set_query_var('term_id', $term_id);
    set_query_var('taxonomy_name', $taxonomy_name);
    set_query_var('ipp', $ipp);
    guiarestaurantes_get_template_part("common/cocina", "slider");
}

function guiarestaurantes_get_provincia_madrid_id()
{
    $tid = term_exists('madrid', 'provincia');
    if (is_array($tid)) {
        return $tid['term_id'];
    }
    return $tid;
}

function guiarestaurantes_get_localidad_madrid_id()
{
    $tid = term_exists('madrid', 'localidad');
    if (is_array($tid)) {
        return $tid['term_id'];
    }
    return $tid;
}

function guiarestaurantes_get_post_taxonomy($term_id, $taxonomy_name, $ppp = 11)
{
    if ($taxonomy_name == 'rango-precio') {
        return guiarestaurantes_get_search_by_rango_precio(get_term($term_id, $taxonomy_name));
    }

    $paged = (get_query_var('paged')) ? get_query_var('paged') : 1;
    $args =     array(
        'posts_per_page' => $ppp,
        'paged' => $paged,
        'tax_query' => array(
            array(
                'taxonomy' => $taxonomy_name,
                'field' => 'term_id',
                'terms' => $term_id,
            )
        ),
        'meta_query' => array(
            array(
                'key'     => 'provincia',
                'value'   => guiarestaurantes_get_provincia_madrid_id(),
                'compare' => '='
            )
        )
    );
    $wp_query = new WP_Query($args);
    return $wp_query;
}

function guiarestaurantes_get_post_taxonomy_unlocked_provincia($term_id, $taxonomy_name, $ppp = 11)
{
    $paged = (get_query_var('paged')) ? get_query_var('paged') : 1;
    $args =     array(
        'posts_per_page' => $ppp,
        'paged' => $paged,
        'tax_query' => array(
            array(
                'taxonomy' => $taxonomy_name,
                'field' => 'term_id',
                'terms' => $term_id,
            )
        )
    );
    $wp_query = new WP_Query($args);
    return $wp_query;
}


function guiarestaurantes_exists_post_taxonomy_coordinates($term)
{
    $args =     array(
        'posts_per_page' => 1,

        'tax_query' => array(
            array(
                'taxonomy' => $term->taxonomy,
                'field' => 'term_id',
                'terms' => $term->term_id,
            )
        ),
        'meta_query' => array(
            'relation' => 'AND',
            array(
                'key'     => 'provincia',
                'value'   => guiarestaurantes_get_provincia_madrid_id(),
                'compare' => '='
            ),
            array(
                'key'     => 'mapa',
                'compare' => 'EXISTS'
            )
        )
    );
    $wp_query = new WP_Query($args);


    return $wp_query->found_posts > 0;
}




function guiarestaurantes_save_post_meta($meta_id, $object_id, $meta_key, $_meta_value)
{
    if ($meta_key == 'localidad') {
        wp_set_post_terms($object_id, $_meta_value, 'localidad', false);
    }

    if ($meta_key == 'provincia') {
        wp_set_post_terms($object_id, $_meta_value, 'provincia', false);
    }
}

add_action('updated_post_meta', 'guiarestaurantes_save_post_meta', 1, 4);


function guiarestaurantes_permalinks($post_link, $post)
{
    if (is_object($post)) {

        //provincia
        $terms = wp_get_object_terms($post->ID, 'provincia');
        if ($terms) {
            $post_link = str_replace('%provincia%', $terms[0]->slug, $post_link);
        } else {
            $post_link = str_replace('%provincia%', '', $post_link);
        }

        //localidad
        $term = get_term(get_post_meta($post->ID, 'localidad', true), 'localidad');
        if ($term) {
            $post_link = str_replace('%localidad%', $term->slug, $post_link);
        } else {
            $post_link = str_replace('%localidad%', '', $post_link);
        }
    }

    return $post_link;
}
add_filter('post_link', 'guiarestaurantes_permalinks', 1, 2);


add_action('init', 'guiarestaurantes_pages_permalink');
function guiarestaurantes_pages_permalink()
{
    global $wp_rewrite;
    $wp_rewrite->page_structure = '/%pagename%.html';
}

function guiarestaurantes_get_map_url_localidad()
{
    $gmaps_api_url = home_url() . "mapa.html?lid=" . get_queried_object()->term_id . "&tax=" . get_queried_object()->taxonomy;
    $gmaps_url = get_term_meta(get_queried_object()->term_id, 'mapa_url', true);

    $use_gmaps = get_option('guiarestaurantes_use_gmaps', '');
    if ($use_gmaps) {
        return $gmaps_api_url;
    } else {
        return $gmaps_url;
    }
}

function guiarestaurantes_get_map_url_single($postID)
{
    $gmaps_api_url = home_url() . "mapa.html?pid=" . $postID;
    $gmaps_url = get_post_meta($postID, 'mapa_url', true);

    $use_gmaps = get_option('guiarestaurantes_use_gmaps', '');
    if ($use_gmaps) {
        return $gmaps_api_url;
    } else {
        return $gmaps_url;
    }
}

function guiarestaurantes_acf_google_map_api($api)
{
    $api['key'] = get_option('guiarestaurantes_gmaps_key', '');
    //$api['key'] = 'AIzaSyDFhvIwyWopVn7ivDpeg1Ko2smGBrL91Dw';
    //$api['key'] = 'AIzaSyCFJzGGAHIeUrJlPvmpGCG68hdGriFCKpk';

    return $api;
}

add_filter('acf/fields/google_map/api', 'guiarestaurantes_acf_google_map_api');

function guiarestaurantes_get_tax_child_ajax()
{
    if ($_GET['tax_parent']) {
        foreach (get_terms($_GET['tax_parent'], array('hide_empty' => false)) as $tax_child) {
            echo "<option value='" . $tax_child->term_id . "'>" . $tax_child->name . "</option>";
        }
    }

    wp_die();
}

add_action('wp_ajax_load_child_tax', 'guiarestaurantes_get_tax_child_ajax');

/****************************************************************
 ***** Si creas un nuevo sidebar, registralo tambien en **********
 ***** guiarestaurantes_sidebars_widgets_ads de front/actions.php ********
 *****************************************************************/

function guiarestaurantes_register_sidebars()
{
    register_sidebar(array(
        'name'          => 'HOME: TOP Sidebar',
        'id'            => 'gr-home-sidebar-top-desktop'
    ));

    register_sidebar(array(
        'name'          => 'HOME: ROW #1',
        'id'            => 'gr-home-row-1-desktop'
    ));

    register_sidebar(array(
        'name'          => 'HOME: GRID #1',
        'id'            => 'gr-home-grid-1-desktop'
    ));


    register_sidebar(array(
        'name'          => 'HOME: GRID SIDEBAR #1',
        'id'            => 'gr-home-grid-sidebar-1-desktop'
    ));


    register_sidebar(array(
        'name'          => 'HOME: ROW #2',
        'id'            => 'gr-home-row-2-desktop'
    ));

    register_sidebar(array(
        'name'          => 'HOME: GRID #2',
        'id'            => 'gr-home-grid-2-desktop'
    ));


    register_sidebar(array(
        'name'          => 'HOME: GRID SIDEBAR #2',
        'id'            => 'gr-home-grid-sidebar-2-desktop'
    ));


    register_sidebar(array(
        'name'          => 'HOME: ROW #3',
        'id'            => 'gr-home-row-3-desktop'
    ));

    register_sidebar(array(
        'name'          => 'HOME: GRID #3',
        'id'            => 'gr-home-grid-3-desktop'
    ));


    register_sidebar(array(
        'name'          => 'HOME: GRID SIDEBAR #3',
        'id'            => 'gr-home-grid-sidebar-3-desktop'
    ));


    register_sidebar(array(
        'name'          => 'HOME: ROW #4',
        'id'            => 'gr-home-row-4-desktop'
    ));

    register_sidebar(array(
        'name'          => 'HOME: GRID #4',
        'id'            => 'gr-home-grid-4-desktop'
    ));


    register_sidebar(array(
        'name'          => 'HOME: GRID SIDEBAR #4',
        'id'            => 'gr-home-grid-sidebar-4-desktop'
    ));

    register_sidebar(array(
        'name'          => 'HOME: ROW #5',
        'id'            => 'gr-home-row-5-desktop'
    ));

    register_sidebar(array(
        'name'          => 'HOME: GRID #5',
        'id'            => 'gr-home-grid-5-desktop'
    ));


    register_sidebar(array(
        'name'          => 'HOME: GRID SIDEBAR #5',
        'id'            => 'gr-home-grid-sidebar-5-desktop'
    ));

    register_sidebar(array(
        'name'          => 'POST: SIDEBAR',
        'id'            => 'gr-post-desktop'
    ));


    register_sidebar(array(
        'name'          => 'TAX: TOP',
        'id'            => 'gr-tax-sidebar-top'
    ));

    register_sidebar(array(
        'name'          => 'TAX: BOTTOM',
        'id'            => 'gr-tax-sidebar-bottom'
    ));

    register_sidebar(array(
        'name'          => 'SEARCH',
        'id'            => 'gr-search-desktop'
    ));
}
add_action('widgets_init', 'guiarestaurantes_register_sidebars');



function guiarestaurantes_after_load_header_no_amp($header)
{
    return str_replace('</head>', '</head>' . guiarestaurantes_wp_head(), $header);
}

function guiarestaurantes_after_load_footer_no_amp($footer)
{
    return str_replace('<!-- block jsFooter -->', '<!-- block jsFooter -->' . guiarestaurantes_wp_footer(), $footer);
}


/**
 * Almacena el renderizado de la funci�n wp_head en una variable y la devuelve
 * @return string
 */
function guiarestaurantes_wp_head()
{
    ob_start();
    wp_head();
    return ob_get_clean();
}

/**
 * Almacena el renderizado de la funci�n wp_footer en una variable y la devuelve
 * @return string
 */
function guiarestaurantes_wp_footer()
{
    ob_start();
    wp_footer();
    return ob_get_clean();
}


/**
 * Carga los templates que corresponden en funcion del device enviado
 * @param mixed $slug
 * @param mixed $name
 */
function guiarestaurantes_get_template_part($slug, $name)
{

    //Se intenta cargar el template enviado por device
    $path = apply_filters("abcblogs_get_template_part", "templates/" . guiarestaurantes_get_device() . "/$slug");
    ob_start();
    get_template_part($path, $name);
    // get_template_part( "templates/".guiarestaurantes_get_device()."/$slug", $name );
    $out = ob_get_contents();
    ob_clean();

    //Si no hay del dispositivo, devolvemos el de desktop
    if ($out) {
        echo $out;
    } else {
        $path = apply_filters("abcblogs_get_template_part", "templates/desktop/$slug");
        get_template_part($path, $name);
        // get_template_part("templates/desktop/$slug",$name);
    }
}


add_filter("abcblogs_get_template_part", function ($slug) {
    if (defined('VOCENTO_PAYWALL__THEME_FOLDER')) {
        return '/paywall/' . $slug;
    } else {
        return $slug;
    }
});



/**
 * Obtiene el device que ha realizado la petici�n de headers enviadas por Akamai o por el /amp de la url
 * @return mixed
 */
function guiarestaurantes_get_device()
{
    global $guiarestaurantes_DEVICE;

    if ($guiarestaurantes_DEVICE && isset($guiarestaurantes_DEVICE)) {
        return $guiarestaurantes_DEVICE;
    }

    if (guiarestaurantes_is_amp_endpoint()) {
        $device = "amp";
    } else {
        $device = AkamaiHelper::GET_DEVICE();
    }

    $guiarestaurantes_DEVICE = $device;

    return $guiarestaurantes_DEVICE;
}


/**
 * Comprueba si la peticion es AMP
 * @return boolean
 */
function guiarestaurantes_is_amp_endpoint()
{
    return false !== get_query_var(guiarestaurantes_AMP_QUERY_VAR, false);
}





/**
 * Comprueba si piden categorias o posts en formato anterior
 */
function guiarestaurantes_check404()
{
    global $wp_query;


    if ($wp_query->is_404) {
        guiarestaurantes_process_post_redirection();
    }
}


/**
 * Si es una peticion de categoria, redirige al nuevo formato
 */
//function guiarestaurantes_process_category_redirection(){

//    global $wp_query;
//    $category=get_category_by_slug($wp_query->query_vars["category_name"]);
//    if($category)
//    {
//        status_header(301);
//        $wp_query->is_404=false;
//        header("Location: ".get_blog_details()->path.$category->slug);
//        die();
//    }
//    else{

//        $actual_uri = "$_SERVER[REQUEST_URI]";
//        $re = '/\/(category|temas)\/(.[^\/\?]+)/m';
//        preg_match_all($re, $actual_uri, $matches);

//        if($matches && count($matches)>=2)
//        {
//            $wp_query->is_404=false;
//            header("Location: ".get_blog_details()->path.$matches[2][0]);
//        }

//    }


//}

/**
 * Si la peticion es 404, se busca una url anterior asociada a algun post y hace 301
 */
function guiarestaurantes_process_post_redirection()
{
    global $wp_query;

    $actual_uri = "$_SERVER[REQUEST_URI]";


    if ($wp_query->is_404 && $wp_query->query["localidad"] != "guia-restaurantes-interno" && $wp_query->query["category_name"] != "guia-restaurantes-interno" && $wp_query->query["category_name"] != "scripts" &&  strpos($wp_query->query["category_name"], 'wp-content') === false) {
        $re = '/((.[^\/]+)\/)+\/?/m';
        preg_match_all($re, $actual_uri, $matches);
        $post_name = $matches[1][0];

        if (!$post_name) {
            return;
        }

        $args = array(
            'name'        => $post_name,
            'post_type'   => 'post',
            'post_status' => 'publish',
            'numberposts' => 1
        );

        $query = new WP_Query($args);
        $post = $query->posts;


        if ($post && count($post) > 0) {
            status_header(301);
            $wp_query->is_404 = false;
            header("Location: " . GR_replace_domain_force(get_the_permalink($post[0])));
            die();
        }
    }
}



/**
 * Devuelve las categorias marcadas como visibles
 * @return array|integer|WP_Error
 */


function guiarestaurantes_get_bloginfo($blog_id = false, $key)
{
    $value = "";
    if ($blog_id) {
        switch_to_blog($blog_id);
    }

    $value = get_bloginfo($key);

    if ($blog_id) {
        restore_current_blog();
    }

    return $value;
}

function guiarestaurantes_get_home_query_posts($ppp = 3)
{
    if (!$ppp) {
        $ppp = get_option('posts_per_page');
    }

    $paged = (get_query_var('paged')) ? get_query_var('paged') : 1;
    $args = array('post_type' => 'post', 'posts_per_page' => $ppp, 'paged' => $paged);
    $wp_query = new WP_Query($args);
    return $wp_query;
}

function guiarestaurantes_get_sidebar($name = false)
{
    if ($name) {
        do_action('get_sidebar', '');
        dynamic_sidebar($name);
    }
}

function guiarestaurantes_get_image($post, $size = 'post-thumbnail')
{
    $src = get_the_post_thumbnail_url($post, $size);

    if (!$src) {
        $src = get_post_meta($post->ID, 'imagen_detalle');
        if ($src) {
            $src = wp_get_attachment_url($src);
        }
    }

    $src = apply_filters('guiarestaurantes_replace_image_domain', $src);
    return $src;
}

function guiarestaurantes_get_image_detalle($post, $size = 'post-thumbnail')
{
    $src = get_post_meta($post, 'imagen_detalle', true);
    if ($src) {
        $src = wp_get_attachment_url($src);
    }

    if (!$src) {
        $src = get_the_post_thumbnail_url($post, $size);
    }

    $src = apply_filters('guiarestaurantes_replace_image_domain', $src);
    return $src;
}

function guiarestaurantes_extract_first_image($content)
{
    $host = str_replace(".", "\.", $_SERVER['HTTP_HOST']);
    //$re = '/http(s)?:\/\/'.$host.'(.[^\"]+)\.(jpg|png|gif|jpeg)/m';
    $re = '/http(s)?:\/\/(.[^\"]+)\.(jpg|png|gif|jpeg)/m';
    preg_match_all($re, $content, $matches);
    if (count($matches)) {
        return $matches[0][0];
    }
    return "";
}

function guiarestaurantes_extract_first_video($content)
{
    $re = '/\[(vcbc|bc_video|brightcove)(.[^\]]+)]/m';
    preg_match_all($re, $content, $matches);
    if (count($matches)) {
        return str_replace("]", " autostart=\"false\"]", $matches[0][0]);
    }
    return false;
}

function guiarestaurantes_print_ad_position($position_name)
{ ?>

    <span class="contenedor ancho-completo zona-publicidad">
        <aside class="publicidad-portada">
            <span class="creatividad top" data-voc-vam="" data-voc-vam-position="<?php echo $position_name ?>" data-voc-vam-outofpage="false"></span>
        </aside>
    </span>


<?php
}



function guiarestaurantes_get_meta_head()
{
    global $post;
    global $wp_query;
    global $paged;
    $meta_values = [];






    //Comunes
    $meta_values['blog_title'] = get_bloginfo('name');
    $meta_values['blog_description'] = get_bloginfo('description');
    $meta_values['blog_url'] = get_home_url();
    $meta_values['organization'] = false;
    $meta_values['robots'] = 'index,follow';
    $meta_values['ogtitle'] = 'La mejor guía de restaurantes de Madrid';
    $meta_values['ogdesc'] = 'Descubre de la mano de Carlos Maribona, crítico gastronómico de ABC, establecimientos para todos los gustos y bolsillos, desde las más modestas taquerías y sitios de tapas hasta los restaurantes más lujosos y los especializados en comida japonesa, mexicana, fusión, española y otras tendencias';
    if (!is_search()) {
        $meta_values['amp_url'] = guiarestaurantes_get_relative_amp_url();
    }

    $meta_values['date'] = date('Y-m-d\TH:i:s\Z');
    $meta_values['publish_date'] = date('Y-m-d\TH:i:s\Z');
    $meta_values['modified_date'] = date('Y-m-d\TH:i:s\Z');
    $meta_values['author'] = get_userdata($post->post_author)->display_name;
    $meta_values['author_link'] = get_author_posts_url($post->post_author);

    if (function_exists('vctopics_get_blog_main_topic')) {
        $meta_values['section'] = vctopics_get_blog_main_topic()->name;
    }


    $meta_values['robots'] = "index, follow";
    $meta_values['prev'] = false;
    $meta_values['next'] = false;


    if (get_previous_posts_link()) {
        $meta_values['prev'] = get_pagenum_link($paged - 1);
        if (substr($meta_values['prev'], strlen($meta_values['prev']) - 1) != '/') {
            $meta_values['prev'] .= '/';
        }
    }
    if (get_next_posts_link()) {
        $meta_values['next'] = get_pagenum_link($paged + 1);
        if (substr($meta_values['next'], strlen($meta_values['next']) - 1) != '/') {
            $meta_values['next'] .= '/';
        }
    }

    $log_src = guiarestaurantes_get_blog_image();

    if ($log_src) {
        $meta_values['blog_image'] = $log_src;
        $meta_values['image'] = $meta_values['blog_image'];
    } else {
        $src = get_option('defaul_share_image');
        $meta_values['blog_image'] = $src;
        $meta_values['image'] = $src;
    }

    if (is_single() || is_page()) {
        global $post;
        $meta_values['post_title'] = $post->post_title;
        $meta_values['url'] = get_the_permalink($post);




        $postimg = guiarestaurantes_get_image_detalle($post->ID, 'featured-home-desktop');
        if ($postimg) {
            $meta_values['image'] = $postimg;
        }
        if (!$postimg) {
            $postimg = guiarestaurantes_get_image($post, 'featured-home-desktop');
            if ($postimg) {
                $meta_values['image'] = $postimg;
            }
        }
        $meta_values['date'] = get_the_date('Y-m-d', $post);
        $meta_values['publish_date'] = get_the_date('Y-m-d\TH:i:s\Z', $post);
        $meta_values['modified_date'] = get_the_modified_date('Y-m-d\TH:i:s\Z', $post);
        $cat = guiarestaurantes_first_category($post->ID);
        if ($cat) {
            $meta_values['section'] = $cat->name;
        }

        $desc = get_post_meta($post->ID, 'post_subtitle', true);
        if (!$desc || $desc == "") {
            $desc = $post->post_content;
        }

        $desc = substr($desc, 0, 165);

        $meta_values['title'] = $post->post_title . " - " . get_bloginfo("name") . " | ABC Blogs";
        $meta_values['description'] = $desc;
        $meta_values['content'] = $post->post_content;
        $meta_values['author'] = get_the_author_meta('display_name', $post->post_author);
        $meta_values['author_link'] = get_author_posts_url($post->post_author);
        $meta_values['ogtitle'] =  $meta_values['title'];
        $meta_values['ogdesc'] = $meta_values['description'];
    }

    if (is_category()) {
        $queried_object = get_queried_object();
        $meta_values['url'] = get_category_link($queried_object->term_id);
        $meta_values['section'] = $queried_object->name;
        $meta_values['title'] = "Entradas de " . $queried_object->name . " - " . get_bloginfo("name") . " | ABC Blogs";
        $meta_values['description'] = "Descubre todos los posts de " . $queried_object->name . " en " . get_bloginfo("name") . ". Sigue las últimas entradas y noticias y no te pierdas ni un post sobre tus temas favoritos";
        $meta_values['organization'] = "Diario ABC, S.L.";
    }

    if (is_tag()) {
        $queried_object = get_queried_object();
        $meta_values['tag'] = $queried_object->name;
        $meta_values['url'] = get_tag_link($queried_object);
        $meta_values['title'] = "Entradas sobre " . $queried_object->name . " - " . get_bloginfo("name") . " | ABC Blogs";
        $meta_values['description'] = "Descubre todos los artículos sobre " . $queried_object->name . " en " . get_bloginfo("name") . ". Sigue las últimas entradas y noticias y no te pierdas ni un post sobre tus temas favoritos";
        $meta_values['robots'] = "index, follow";
        $meta_values['organization'] = "Diario ABC, S.L.";
        $meta_values['robots'] = "noindex,follow.";
    }

    if (is_home()) {
        $meta_values['url'] = get_home_url();
        $meta_values['title'] = "Críticas gastronómicas y recomendaciones de restaurantes en Madrid - ABC.es";
        $meta_values['description'] = "Entra ya y descubre las mejores recomendaciones y críticas gastronómicas de los mejores restaurantes de Madrid para que conozcas de antemano donde poder ir a comer.";


        if (is_paged()) {
            $paged = (get_query_var('paged')) ? get_query_var('paged') : 1;
            $meta_values['title'] = "Críticas gastronómicas y recomendaciones de restaurantes en Madrid, página  " . $paged . " - ABC.es";
            $meta_values['description'] = "Entra ya y descubre las mejores recomendaciones y críticas gastronómicas de los mejores restaurantes de Madrid para que conozcas de antemano donde poder ir a comer. Página " . $paged;
        }


        $postimg = guiarestaurantes_get_image_detalle($post->ID, 'featured-home-desktop');
        if ($postimg) {
            $meta_values['image'] = $postimg;
        }
        if (!$postimg) {
            $postimg = guiarestaurantes_get_image($post, 'featured-home-desktop');
            if ($postimg) {
                $meta_values['image'] = $postimg;
            }
        }
    }

    if (is_author()) {
    }

    if (is_search()) {
        $queried_object = get_search_query();
        $search_term = $queried_object;
        if (!$search_term) {
            $search_term = "Búsqueda";
        }

        $meta_values['robots'] = "noindex, follow";
        $meta_values['title'] = $search_term . " en Guía Restaurantes - ABC.es";
        $meta_values['description'] = "";
        $meta_values['url'] = false;
        $meta_values['amp_url'] = false;
    }


    if (is_tax()) {
        $queried_object = get_queried_object();
        $meta_values['organization'] = "Diario ABC, S.L.";
        $meta_values['url'] = get_term_link($queried_object);
        $taxnomy = get_queried_object();
        if ($taxnomy->taxonomy == "localidad" || $taxnomy->taxonomy == "provincia") {
            $meta_values['title'] = "Críticas gastronómicas de restaurantes en " . $taxnomy->name . " - ABC.es";
            $meta_values['description'] = "Las mejores recomendaciones de restaurantes y críticas gastronómicas de " . $taxnomy->name . " para que puedas disfrutar de los mejores restaurantes de la ciudad. No te lo pierdas";


            if (is_paged()) {
                $paged = (get_query_var('paged')) ? get_query_var('paged') : 1;
                $meta_values['title'] = "Críticas gastronómicas de restaurantes " . $taxnomy->name . ", página " . $paged . " - ABC.es";
                $meta_values['description'] = "Las mejores recomendaciones de restaurantes y críticas gastronómicas de " . $taxnomy->name . ", página " . $paged . " . Encuentra las reseñas que más se ajustan a tus necesidades. Entra ya.";
            }
        }

        if ($taxnomy->taxonomy == "tipo-cocina") {
            $meta_values['title'] = "Críticas gastronómicas de restaurantes " . $taxnomy->name . " en Madrid - ABC.es";
            $meta_values['description'] = "Las mejores recomendaciones de restaurantes y críticas gastronómicas de restaurantes " . $taxnomy->name . " en Madrid, página " . $paged . ". Encuentra las reseñas que más se ajustan a tus necesidades. Entra ya. ";


            if (is_paged()) {
                $paged = (get_query_var('paged')) ? get_query_var('paged') : 1;
                $meta_values['title'] = "Críticas gastronómicas de restaurantes " . $taxnomy->name . " en Madrid - ABC.es";
                $meta_values['description'] = "Las mejores recomendaciones de restaurantes y críticas gastronómicas de restaurantes " . $taxnomy->name . " en Madrid, página " . $paged . ". Encuentra las reseñas que más se ajustan a tus necesidades. Entra ya. ";
            }
        }
    }

    if (is_paged()) {
        $actual_link = home_url();
        $query_part = (explode('?', $_SERVER['REQUEST_URI'], 2)[0]);
        if (substr($query_part, 0, 1) == '/') {
            $query_part = substr($query_part, 1);
        }
        $actual_link .= $query_part;

        if (substr($actual_link, strlen($actual_link) - 1) != '/') {
            $actual_link .= '/';
        }

        $meta_values['url'] = $actual_link;
    }


    //Si hay menos de 4 elementos, no idexa el robots
    if ($wp_query->is_main_query() && !is_single()) {
        if ($wp_query->found_posts < 4) {
            $meta_values['robots'] = 'noindex,follow';
            $meta_values['amp_url'] = false;
        }
    }


    foreach ($meta_values as $key => $value) {
        $meta_values[$key] = htmlentities($value);
    }
    return $meta_values;
}

function guiarestaurantes_get_analytic_markup()
{
    global $post;
    global $wp_query;
    global $paged;
    $meta_values = [];


    //Comunes
    $meta_values['report_suite'] = 'abc-es';
    $meta_values['voc_se'] = 'viajar';
    $meta_values['voc_s1'] = 'gastronomia';
    $meta_values['voc_s2'] = "guia-restaurantes-interno";
    $meta_values['voc_pu'] = 'wordpress';
    $meta_values['scrollInfinito'] = 'false';
    $meta_values['voc_pr'] = '1';
    $meta_values['voc_pl'] = 'm-responsive';
    $meta_values['voc_idi'] = 'es';
    $meta_values['voc_ede'] = 'nacional';
    $meta_values['slot'] = $paged;
    $meta_values['voc_ate'] = 'no';


    //Resto
    $meta_values['voc_s3'] = '';
    $meta_values['voc_s4'] = '';
    $meta_values['voc_tn'] = 'portadilla';
    $meta_values['voc_tc'] = 'listado';
    $meta_values['voc_or'] = '';
    $meta_values['voc_au'] = '';
    $meta_values['voc_top'] = '';
    $meta_values['voc_fep'] = '';
    $meta_values['voc_fem'] = '';
    $meta_values['voc_tcnew'] = 'listado';

    if (is_single()) {
        global $post;
        $cat = guiarestaurantes_first_category($post->ID);
        if ($cat) {
            $meta_values['voc_s3'] = $cat->slug;
        }

        $meta_values['voc_tn'] = $post->post_name;
        $meta_values['voc_tc'] = 'noticia';
        $meta_values['voc_tcnew'] = 'noticia-post';
        $meta_values['voc_fep'] = str_replace(" ", "", str_replace(":", "", str_replace("-", "", $post->post_date_gmt)));
        $meta_values['voc_fem'] = str_replace(" ", "", str_replace(":", "", str_replace("-", "", $post->post_modified_gmt)));
        $meta_values['voc_au'] = get_userdata($post->post_author)->user_nicename;

        foreach (wp_get_post_tags($post->ID) as $post_tag) {
            $meta_values['voc_top'] .= $post_tag->slug . ",";
        }
        if (strlen($meta_values['voc_top']) > 0 && substr($meta_values['voc_top'], strlen($meta_values['voc_top']) - 1, 1) == ",") {
            $meta_values['voc_top'] = substr($meta_values['voc_top'], 0, strlen($meta_values['voc_top']) - 1);
        }


        $provincia = get_term(get_post_meta($post->ID, 'provincia', true), 'provincia');
        $localidad = get_term(get_post_meta($post->ID, 'localidad', true), 'localidad');

        $meta_values['voc_name'] = " viajar.gastronomia.guia-restaurantes-interno." . $provincia->slug . "." . $localidad->slug . "." . $post->post_name;
        $meta_values['voc_tc'] = 'noticia.ficha';
        $meta_values['voc_tcnew'] = 'noticia.ficha';
        $meta_values['voc_s3'] = $localidad->slug;
        $meta_values['voc_s4'] = '';
        $meta_values['voc_tn'] = $post->post_name;
    }

    if (is_category()) {
        $queried_object = get_queried_object();
        $meta_values['voc_tn'] = $queried_object->slug;
        $meta_values['voc_tc'] = 'listado';
        $meta_values['voc_tcnew'] = 'listado';
    }
    if (is_tag()) {
        $queried_object = get_queried_object();
        $meta_values['voc_tn'] = $queried_object->slug;
        $meta_values['voc_tc'] = 'listado';
        $meta_values['voc_tcnew'] = 'listado';
    }

    if (is_home()) {
        $meta_values['voc_tn'] = 'portadilla';
        $meta_values['voc_tc'] = 'portadilla';
        $meta_values['voc_tcnew'] = 'portadilla';
        //$cat=guiarestaurantes_first_category($post->ID);
        //if($cat)
        //    $meta_values['voc_s3']=$cat->name;
    }

    if (is_author()) {
        $queried_object = get_queried_object();
        $blog_author = get_userdata($queried_object->ID);
        $meta_values['voc_tn'] = $blog_author->user_nicename;
        $meta_values['voc_tc'] = 'listado';
        $meta_values['voc_tcnew'] = 'listado';
    }

    if (is_search()) {
        $localidad = "";
        if ($_GET['l']) {
            $localidad = get_term($_GET['l'], 'localidad');
            if ($localidad) {
                $localidad = $localidad->slug;
            } else {
                $localidad = "";
            }
        }
        $tipo = "";
        if ($_GET['tc']) {
            $tipo = get_term($_GET['tc'], 'tipo-cocina');
            if ($tipo) {
                $tipo = $tipo->slug;
            } else {
                $tipo = "";
            }
        }

        $rango = "";
        if ($_GET['rp']) {
            $rango = get_term($_GET['rp'], 'rango-precio');
            if ($rango) {
                $rango = $rango->slug;
            } else {
                $rango = "";
            }
        }

        $meta_values['voc_tn'] = sanitize_title(get_search_query());
        $meta_values['voc_tc'] = 'buscador';
        $meta_values['voc_tcnew'] = 'buscador';
        $meta_values['voc_s3'] = $localidad;
        $meta_values['voc_s4'] = $tipo;
        $meta_values['voc_tn'] = $rango;
        $meta_values['voc_name'] = " viajar.gastronomia.guia-restaurantes-interno." . $localidad . "." . $tipo . "." . $rango;
    }

    if (is_tax()) {
        $meta_values['voc_tc'] = 'portadilla-topic';
        $meta_values['voc_tcnew'] = 'portadilla-topic';


        $taxnomy = get_queried_object();

        if ($taxnomy->taxonomy == "localidad") {
            $provincia = get_term(get_term_meta($taxnomy->term_id, 'provincia', true), 'provincia');
            $meta_values['voc_name'] = " viajar.gastronomia.guia-restaurantes-interno." . $provincia->slug . "." . $taxnomy->slug;
            $meta_values['voc_tc'] = 'portadilla';
            $meta_values['voc_tcnew'] = 'portadilla';
            //$meta_values['voc_s3']= $provincia->slug;
            //$meta_values['voc_s4']=$taxnomy->slug;
            $meta_values['voc_s3'] = $taxnomy->slug;
        }

        if ($taxnomy->taxonomy == "tipo-cocina") {
            $meta_values['voc_name'] = " viajar.gastronomia.guia-restaurantes-interno." . $taxnomy->taxonomy;
            $meta_values['voc_s4'] = $taxnomy->slug;
        }
    }


    if (is_404()) {
        $meta_values['voc_tn'] = 'failover';
        $meta_values['voc_tc'] = 'portadilla';
        $meta_values['voc_tcnew'] = 'error';
    }

    return apply_filters('guiarestaurantes_meta_values', $meta_values);
}

function guiarestaurantes_first_category($mypost_id = false)
{
    global $post;
    if (class_exists('WPSEO_Primary_Term')) {
        $cat = new WPSEO_Primary_Term('category', $mypost_id);
        $cat = $cat->get_primary_term();
        if (isset($cat) && $cat) {
            return get_term($cat);
        }
    }
    return get_category(wp_get_post_categories($mypost_id)[0]);
}

function guiarestaurantes_get_relative_amp_url()
{
    $actual_link = home_url();
    $query_part = (explode('?', $_SERVER['REQUEST_URI'], 2)[0]);
    if (substr($query_part, 0, 1) == '/') {
        $query_part = substr($query_part, 1);
    }
    $actual_link .= $query_part;


    if (is_single()) {
        $actual_link = str_replace(".html", "_amp.html", $actual_link);
    } else {
        //Si es paginacion no añadimos el amp
        if (!is_paged()) {
            $lc = substr($actual_link, strlen($actual_link) - 1);
            if ($lc != "/") {
                $actual_link .= "/";
            }

            $actual_link = $actual_link . "index_amp.html";
        } else {
            return false;
        }
    }

    return $actual_link;
}

function guiarestaurantes_content_amp_mobile_ads($content)
{
    global $ad_positions_widgets;
    $paragraph_length = get_option('amp_ads_paragraph_length');
    $aux_content = $content;
    $paragraphs = [];
    $count = 0;
    $temp_p = "";
    $content = guiarestaurantes_generate_paragraphs($content);
    $ps = explode('</p>', $content);
    foreach ($ps as $p) {
        $temp_p .= $p . "</p>";
        //$count+= (int)str_word_count(strip_tags($temp_p));
        $count += (int)strlen(strip_tags($temp_p));
        if ($count > $paragraph_length) {
            $paragraphs[count($paragraphs)] = $temp_p;
            $temp_p = "";
            $count = 0;
        }
    }
    //Los parrafos que se hayan quedado fuera
    $paragraphs[count($paragraphs)] = $temp_p;

    $mobile_amp_pos =  $ad_positions_widgets['gr-post-desktop'];
    // error_log('$paragraphs_positions linea 720 de functions');

    $paragraphs_positions = explode(",", get_option('amp_ads_paragraphs_index'));
    $paragraphs_consumed = 0;
    for ($i = 0; $i < count($paragraphs); $i++) {
        if (in_array($i + 1, $paragraphs_positions) && count($mobile_amp_pos) > $paragraphs_consumed) {
            if (guiarestaurantes_is_amp_endpoint()) {
                $paragraphs[$i] .= guiarestaurantes_get_amp_ad($mobile_amp_pos[$paragraphs_consumed]);
            } else {
                $paragraphs[$i] .= guiarestaurantes_get_mobile_ad($mobile_amp_pos[$paragraphs_consumed]);
            }
            $paragraphs_consumed++;
        }
    }

    //Si tiene activo el plugin de bloqueo no pinta publi en el cuerpo
    if (function_exists('vocentolck_check_locked_content')) {
        $locked_ad = (guiarestaurantes_is_amp_endpoint()) ? guiarestaurantes_get_amp_ad($mobile_amp_pos[$paragraphs_consumed]) : guiarestaurantes_get_mobile_ad($mobile_amp_pos[$paragraphs_consumed]);
        echo $content . $locked_ad;
        return;
    }


    echo implode("", $paragraphs);
}


function guiarestaurantes_generate_paragraphs($content)
{
    $temp_content = $content;
    $content = str_replace("\n", "</p><p>", $content);
    return $content;

    //$content_parts=[];
    //while($temp_content)
    //{
    //    //array_push($content_parts,wp_trim_words($temp_content,50));
    //    //$temp_content=str_replace(wp_trim_words($temp_content,50),"",$temp_content);
    //    $part=wordwrap($content, 200);
    //    array_push($content_parts,$part);
    //    $temp_content=str_replace($part,"",$temp_content);

    //}
    //return $content_parts;
}


function guiarestaurantes_amp_mobile_position($position)
{
    if (guiarestaurantes_is_amp_endpoint()) {
        return guiarestaurantes_get_amp_ad($position);
    } else {
        return guiarestaurantes_get_mobile_ad($position);
    }
}

function guiarestaurantes_get_mobile_ad($position)
{
    return '
                <aside class="publicidad">
                <span class="creatividad top">
                <div class="voc-advertising voc-adver-header">
                <div id="' . $position . '">
                    <div data-voc-vam data-voc-vam-position="' . $position . '" data-voc-vam-outofpage="false"></div>
                </div>
                </div>
                </span>
                </aside>
        ';
}

function guiarestaurantes_calculate_OAS_pos()
{
    //Ñapa, pero han avisado 2 días antes de puesta en PRO
    //$blog_ids=array(46,76);

    $device = "vocento.abc";
    $page = "";
    $blog = "/";

    $OAS = '/4900/webm.ABC/AMP/blogs$$blog$$$$page$$';

    if (guiarestaurantes_get_device() == "mobile") {
        $device = "webm.ABC";
    }

    if (is_home()) {
        $page = "/portada";
    }

    //if(in_array(get_current_blog_id(),$blog_ids))

    if (get_current_blog_id() != 1) {
        $blog = "/" . str_replace("/", "", get_blog_details()->path);
    }

    $OAS = str_replace('$$device$$', $device, $OAS);
    $OAS = str_replace('$$page$$', $page, $OAS);
    $OAS = str_replace('$$blog$$', $blog, $OAS);

    return $OAS;
}

function guiarestaurantes_get_amp_ad($position)
{
    $amp_config = guiarestaurantes_get_ads_amp_mobile_config();
    $amp_config_position = $amp_config[$position];
    if ($amp_config_position) {
        $amp_html = '<aside class="publicidad"><span class="creatividad top"><amp-ad data-block-on-consent data-npa-on-unknown-consent="true" width="' . $amp_config_position['width'] . '" height="' . $amp_config_position['height'] . '" type="doubleclick" data-slot="' . guiarestaurantes_calculate_OAS_pos() . '" json=\'{"targeting":{"pos":"' . $position . '"}"\'';
        if ($amp_config_position['multi_size']) {
            $amp_html .= ' data-multi-size="' . $amp_config_position['multi_size'] . '" data-multi-size-validation="false" ';
        }

        if ($amp_config_position['time']) {
            $amp_html .= ' data-loading-strategy="' . $amp_config_position['time'] . '" ';
        }

        $amp_html .= '></amp-ad></span></aside>';
        return $amp_html;
    }
    return "";
}

function guiarestaurantes_get_next_closing_tag($p, $content)
{
    $p = str_replace("\\", "\\\\", $p);
    $p = str_replace("/", "\/", $p);
    $p = str_replace("^", "\^", $p);
    $p = str_replace(".", "\.", $p);
    $p = str_replace("$", "\$", $p);
    $p = str_replace("|", "\|", $p);
    $p = str_replace("(", "\(", $p);
    $p = str_replace(")", "\)", $p);
    $p = str_replace("[", "\[", $p);
    $p = str_replace("*", "\*", $p);
    $p = str_replace("^", "\^", $p);
    $p = str_replace("+", "\+", $p);
    $p = str_replace("?", "\?", $p);
    $p = str_replace("{", "\{", $p);
    $p = str_replace("}", "\}", $p);
    $re = '/' . $p . '(.[^<]+)<\/[a-z]+>/s';

    preg_match_all($re, $content, $matches);

    // Print the entire match result
    if ($matches && $matches[0]) {
        return  $matches[0][0];
    }

    return false;
}

function guiarestaurantes_get_ads_amp_mobile_config()
{
    return json_decode(get_option('vocento_amp_ads_positions'), true);
}

function guiarestaurantes_load_ads_amp_mobile_config_category()
{
    $categories_positions = json_decode(get_option('vocento_amp_ads_positions_category'), true);
    $amp_config = guiarestaurantes_get_ads_amp_mobile_config();

    foreach ($categories_positions as $cat_position_key => $value) {
        if (!array_key_exists($cat_position_key, $amp_config)) {
            unset($categories_positions[$cat_position_key]);
        }
    }
    return $categories_positions;
}

function guiarestaurantes_get_ads_amp_mobile_config_category()
{
    $category_configs = guiarestaurantes_load_ads_amp_mobile_config_category();
    $category_positions_index = [];
    $prev_index = 0;
    foreach ($category_configs as $category_config_key => $value) {
        $new_index = $prev_index + $value;
        $prev_index = $new_index;
        $category_positions_index[$new_index - 1] = $category_config_key;
    }

    return $category_positions_index;
}


remove_filter('template_redirect', 'guiarestaurantes_redirect_canonical');
add_filter('redirect_canonical', 'guiarestaurantes_redirect_canonical', 10, 2);
function guiarestaurantes_redirect_canonical($redirect_url, $requested_url)
{
    return $requested_url;
}








function guiarestaurantes_add_metrics()
{
    global $post;
    if (is_single() && !guiarestaurantes_is_amp_endpoint()  && get_post_status() == "publish") {
        wp_register_script('guiarestaurantes_metrics', '/guia-restaurantes-interno/wp-content/themes/GuiaRestaurantes2019/assets/js/metrics.js', array(), false, true);
        $tag = "guiarestaurantes";
        $wpmetric_array = array(
            'id' => get_current_blog_id() . "." . $post->ID,
            'title' => $post->post_title,
            'tags' => $tag . ",webabc"
        );
        wp_localize_script('guiarestaurantes_metrics', 'wpmetric', $wpmetric_array);
        wp_enqueue_script('guiarestaurantes_metrics');
    }
}
add_action('wp_enqueue_scripts', 'guiarestaurantes_add_metrics');



if (!function_exists('get_blog_details')) {
    function get_blog_details()
    {
        return [];
    }
}


function guiarestaurantes_get_blog_image()
{
    $url = false;


    $blog_image_id = get_option('guiarestaurantes_blog_image');

    if ($blog_image_id) {
        $url = wp_get_attachment_image_src($blog_image_id);
        if ($url && count($url)) {
            $url = $url[0];
        }
    } else {
        $url = "/guia-restaurantes-interno/wp-content/themes/GuiaRestaurantes2019/assets/img/carlos-maribona.png";
    }

    return $url;
}


//NGINX WORK AROUND
/*
 * En el motor NGINX no existe esta funcion, por lo que tenemos que definirla nosotros
 * */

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


/**
 * Funciones para realizar las redirecciones de dominio
 */
//añade al path el dominio para la redirección
function GR_replace_domain($content)
{
    $DOMAIN = "pre-www.abc.es";

    if (($_ENV["ENVIRON"] == "PRO")) {
        $DOMAIN = "new2-www.abc.es";
    }

    if ((is_front_page() ||  is_single() || is_page() || is_home() || is_404() || is_search() || is_archive()) && !is_admin()) {
        $final_url = preg_replace('/:\/\/(.[^\/]+)?/m', '://' . $DOMAIN, $content);
        return $final_url;
    } else {
        $content = str_replace("//wp", "/wp", $content);
        return $content;
    }
}

//añade al path el dominio para la redirección
function GR_replace_domain_force($content)
{
    $DOMAIN = "pre-www.abc.es";

    if (($_ENV["ENVIRON"] == "PRO")) {
        $DOMAIN = "new2-www.abc.es";
    }

    return preg_replace('/:\/\/(.[^\/]+)?/m', '://' . $DOMAIN, $content);
}

function GR_replace_domain_synd($content)
{
    if (($_ENV["ENVIRON"] == "PRO")) {
        $content = str_replace("ms-abc.srv.vocento.in", "new2-www.abc.es", $content);
    } else {
        $content = str_replace("prems-abc.srv.vocento.in", "pre-www.abc.es", $content);
    }

    return $content;
}

function GR_replace_domain_img_synd($url)
{
    if (substr($url, 0, 4) == "http") {
        return $url;
    } else {
        $DOMAIN = "pre-www.abc.es/guia-restaurantes-interno";

        if (($_ENV["ENVIRON"] == "PRO")) {
            $DOMAIN = "new2-www.abc.es";
        }

        return "https://" . $DOMAIN . $url;
    }
}

function GR_replace_img_domain($content)
{
    $DOMAIN = "pre-www.abc.es/guia-restaurantes-interno";

    if (($_ENV["ENVIRON"] == "PRO")) {
        $DOMAIN = "new2-www.abc.es";
    }

    $urlpars = parse_url($content);
    //$final_url= "https://".$DOMAIN.$urlpars["path"];
    $final_url = $urlpars["path"];
    return $final_url;
}

function GR_disable_srcset($sources)
{
    return false;
}

add_filter('wp_calculate_image_srcset', 'GR_disable_srcset');







/**
 * Modificar los enlaces de los menus
 */
add_filter('nav_menu_link_attributes', 'filter_function_name', 10, 3);
function filter_function_name($atts, $item, $args)
{
    $atts['href'] = str_replace("pre-guia-restaurantes-interno.abc.es", "pre-www.abc.es/guia-restaurantes-interno", $atts['href']);
    $atts['href'] = str_replace("guia-restaurantes-interno.abc.es", "new2-www.abc.es/guia-restaurantes-interno", $atts['href']);
    return $atts;
}



/**
 * Implementar los filters necesarios para plugin de paywall
 */
add_filter("paywall_article_id", function ($post) {
    $blogId = get_current_blog_id();
    $blog_name = get_bloginfo('url');
    $blog_name_r = preg_replace("/[^A-Za-z0-9 ]/", '', $blog_name);
    return $blogId . "-" . $blog_name_r . "-" . $post->ID;
});

add_filter('paywall_sindicator', function ($id_post) {
    $value = get_post_meta($id_post, 'paywall_post_override', true) ? 'No' : 'Si';
    echo '<premium>';
    echo $value;
    echo '</premium>' . "\n";
});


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
