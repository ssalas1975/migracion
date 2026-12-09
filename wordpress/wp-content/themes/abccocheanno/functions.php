<?php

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
        'before_widget' => '<div id="%1$s" class="main-widget widget %2$s">',
        'after_widget'  => '</div>',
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
        'name'          => __('Robapáginas detalle', 'abccoche'),
        'id'            => 'sidebar-robapaginas-post',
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





//redirección para el dominio de coche del año 2017

/*add_filter( 'nav_menu_link_attributes', 'filter_function_name', 10, 3 );

function filter_function_name( $atts, $item, $args ) {
    $slug = $item->title;
    $slug = cleanString($slug);
    $slug = strtolower(str_replace(" ","-",$slug));

    if( $slug == "el-premio")
        $atts['href'] = 'http://mejorcochetest.abc.es/2017/';
    else
        $atts['href'] = 'http://mejorcochetest.abc.es/2017/'.$slug.'/';
    return $atts;
}


function cleanString($text) {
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
}*/

/**
 * Funciones para realizar las redirecciones de dominio
 */
//añade al path el dominio para la redirección
function CF_replace_domain($content)
{

    if (is_single() || is_page() || is_home() || is_404() && !is_admin()) {

        $urlpars = parse_url($content);

        if (strpos($content, 'mejorcoche-2017.abc.es') > 0) {
            return "//mejorcoche.abc.es/2017" . $urlpars["path"];
        } else {
            return $content;
        }
    } else {
        return $content;
    }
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
//add_filter('vcbc_video_host', 'cambiaURLBrightcove');


//remove_filter( 'the_content', 'wp_make_content_images_responsive' );
add_filter('wp_calculate_image_srcset', '__return_false');

add_filter('nav_menu_link_attributes', 'filter_function_name', 10, 3);

function filter_function_name($atts, $item, $args)
{

    $slug = $atts['href'];

    $slug = str_replace("mejorcoche-2017.abc.es", "mejorcoche.abc.es/2017", $slug);

    if ($slug == "/el-premio/")
        $atts['href'] = '//mejorcoche.abc.es/2017/el-premio/';
    else
        $atts['href'] = $slug;
    return $atts;
}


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
