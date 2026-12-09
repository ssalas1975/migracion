<?php

/**
 * thim functions and definitions
 *
 * @package thim
 */
/**
 * Set the content width based on the theme's design and stylesheet.
 */
if (!isset($content_width)) {
    $content_width = 640; /* pixels */
}

if (!function_exists('thim_setup')) :
    /**
     * Sets up theme defaults and registers support for various WordPress features.
     *
     * Note that this function is hooked into the after_setup_theme hook, which
     * runs before the init hook. The init hook is too late for some features, such
     * as indicating support for post thumbnails.
     */
    function thim_setup()
    {

        /*
         * Make theme available for translation.
         * Translations can be filed in the /languages/ directory.
         * If you're building a theme based on thim, use a find and replace
         * to change 'thim' to the name of your theme in all the template files
         */
        load_theme_textdomain('thim', get_template_directory() . '/languages');

        // Add default posts and comments RSS feed links to head.
        add_theme_support('automatic-feed-links');

        /*
         * Enable support for Post Thumbnails on posts and pages.
         *
         * @link http://codex.wordpress.org/Function_Reference/add_theme_support#Post_Thumbnails
         */
        add_theme_support('post-thumbnails');
        // This theme uses wp_nav_menu() in one location.
        register_nav_menus(array(
            'primary' => __('Primary Menu', 'thim'),
        ));


        add_theme_support('woocommerce');

        /*
         * Switch default core markup for search form, comment form, and comments
         * to output valid HTML5.
         */
        add_theme_support('html5', array(
            'search-form', 'comment-form', 'comment-list', 'gallery', 'caption',
        ));

        /*
         * Enable support for Post Formats.
         * See http://codex.wordpress.org/Post_Formats
         */
        add_theme_support('post-formats', array(
            'aside', 'image', 'video', 'quote', 'link', 'gallery', 'audio'
        ));

        add_theme_support("title-tag");
        // Set up the WordPress core custom background feature.
        add_theme_support('custom-background', apply_filters('thim_custom_background_args', array(
            'default-color' => 'ffffff',
            'default-image' => '',
        )));
    }

endif; // thim_setup
add_action('after_setup_theme', 'thim_setup');

/**
 * Register widget area.
 *
 * @link http://codex.wordpress.org/Function_Reference/register_sidebar
 */

function thim_widgets_init()
{
    global $theme_options_data;
    register_sidebar(array(
        'name'          => __('Sidebar', 'thim'),
        'id'            => 'sidebar-1',
        'description'   => '',
        'before_widget' => '<aside id="%1$s" class="widget %2$s">',
        'after_widget'  => '</aside>',
        'before_title'  => '<h3 class="widget-title"><span>',
        'after_title'   => '</span></h3>',
    ));
    if (isset($theme_options_data['thim_header_style']) && $theme_options_data['thim_header_style'] == 'header_v2') {
        register_sidebar(array(
            'name'          => __('Menu Left', 'thim'),
            'id'            => 'menu_left',
            'description'   => 'header right using width header layout 02',
            'before_widget' => '<li id="%1$s" class="widget %2$s">',
            'after_widget'  => '</li>',
            'before_title'  => '<h3 class="widget-title">',
            'after_title'   => '</h3>',
        ));
    }
    register_sidebar(array(
        'name'          => 'Menu Right',
        'id'            => 'menu_right',
        'description'   => __('Menu Right', 'thim'),
        'before_widget' => '<li id="%1$s" class="widget %2$s">',
        'after_widget'  => '</li>',
        'before_title'  => '<h3>',
        'after_title'   => '</h3>',
    ));

    register_sidebar(array(
        'name'          => __('Offcanvas Sidebar', 'thim'),
        'id'            => 'offcanvas_sidebar',
        'description'   => 'Offcanvas Sidebar',
        'before_widget' => '<aside id="%1$s" class="widget %2$s">',
        'after_widget'  => '</aside>',
        'before_title'  => '<h3 class="widget-title">',
        'after_title'   => '</h3>',
    ));
    register_sidebar(array(
        'name'          => __('Main Bottom', 'thim'),
        'id'            => 'main-bottom',
        'description'   => '',
        'before_widget' => '<aside id="%1$s" class="widget %2$s">',
        'after_widget'  => '</aside>',
        'before_title'  => '<h3 class="widget-title">',
        'after_title'   => '</h3>',
    ));
    register_sidebar(array(
        'name'          => __('Footer', 'thim'),
        'id'            => 'footer',
        'description'   => '',
        'before_widget' => '<aside id="%1$s" class="widget %2$s">',
        'after_widget'  => '</aside>',
        'before_title'  => '<h3 class="widget-title">',
        'after_title'   => '</h3>',
    ));
}

add_action('widgets_init', 'thim_widgets_init');

/**
 * Enqueue scripts and styles.
 */
function thim_scripts()
{
    global $current_blog, $theme_options_data;
    wp_enqueue_style('thim-fonts', TP_THEME_URI . 'assets/fonts/fonts.css', array());
    wp_enqueue_style('thim-css-style', TP_THEME_URI . 'assets/css/custom-style.css', array());

    if (is_multisite()) {
        if (file_exists(TP_THEME_DIR . 'style-' . $current_blog->blog_id . '.css')) {
            wp_enqueue_style('thim-style', get_template_directory_uri() . '/style-' . $current_blog->blog_id . '.css', array());
        } else {
            wp_enqueue_style('thim-style', get_stylesheet_uri());
        }
    } else {
        wp_enqueue_style('thim-style', get_stylesheet_uri());
    }

    if (is_singular() && comments_open() && get_option('thread_comments')) {
        wp_enqueue_script('comment-reply');
    }

    if (isset($theme_options_data['thim_rtl_support']) && $theme_options_data['thim_rtl_support'] == '1') {
        wp_enqueue_style('resca-rtl', get_template_directory_uri() . '/rtl.css', array());
    }

    wp_enqueue_script('thim-main', TP_THEME_URI . 'assets/js/main.min.js', array(), '', true);
    wp_enqueue_script('thim-custom-script', TP_THEME_URI . 'assets/js/custom-script.js', array(), '', true);

    if (isset($theme_options_data['thim_preload']) && $theme_options_data['thim_preload'] == '1') {
        wp_enqueue_script('thim-classie-preload', TP_THEME_URI . 'js/classie-preload.js', array(), '', true);
        wp_enqueue_script('thim-pathLoader', TP_THEME_URI . 'js/pathLoader.js', array(), '', true);
        wp_enqueue_script('thim-main-preload', TP_THEME_URI . 'js/main-preload.js', array(), '', true);
    }
}

add_action('wp_enqueue_scripts', 'thim_scripts');

function thim_custom_admin_scripts()
{
    wp_enqueue_style('thim-custom-admin', TP_THEME_URI . 'assets/css/custom-admin.css', array());
}

add_action('admin_enqueue_scripts', 'thim_custom_admin_scripts');
/**
 * load framework
 */
require_once get_template_directory() . '/framework/tp-framework.php';


// require
require TP_THEME_DIR . 'inc/custom-functions.php';

/**
 * Custom template tags for this theme.
 */
require get_template_directory() . '/inc/template-tags.php';

/**
 * Custom functions that act independently of the theme templates.
 */
require get_template_directory() . '/inc/extras.php';

require TP_THEME_DIR . 'inc/aq_resizer.php';

/**
 * Customizer additions.
 */
require TP_THEME_DIR . 'inc/header/logo.php';

require TP_THEME_DIR . 'inc/admin/customize-options.php';

//
require TP_THEME_DIR . 'inc/widgets/widgets.php';

// tax meta
require TP_THEME_DIR . 'inc/tax-meta.php';

// edit params pixcodes
//require TP_THEME_DIR . 'templates/filter-shortcodes.php';

if (class_exists('WooCommerce')) {
    // Woocomerce
    //	WC_Post_types::register_taxonomies();
    require get_template_directory() . '/woocommerce/woocommerce.php';
}

if (is_admin()) {
    require TP_THEME_DIR . 'inc/admin/plugins-require.php';
}
//pannel Widget Group
function thim_widget_group($tabs)
{
    $tabs[] = array(
        'title'  => __('Thim Widget', 'thim'),
        'filter' => array(
            'groups' => array('thim_widget_group')
        )
    );
    return $tabs;
}

add_filter('siteorigin_panels_widget_dialog_tabs', 'thim_widget_group', 19);

function thim_row_style_fields($fields)
{
    $fields['parallax'] = array(
        'name'        => __('Parallax', 'thim'),
        'type'        => 'checkbox',
        'group'       => 'design',
        'description' => __('If enabled, the background image will have a parallax effect.', 'thim'),
        'priority'    => 8,
    );
    return $fields;
}

add_filter('siteorigin_panels_row_style_fields', 'thim_row_style_fields');

function thim_row_style_attributes($attributes, $args)
{
    if (!empty($args['parallax'])) {
        array_push($attributes['class'], 'article__parallax');
    }

    if (!empty($args['row_stretch']) && $args['row_stretch'] == 'full-stretched') {
        array_push($attributes['class'], 'thim-fix-stretched');
    }
    return $attributes;
}

add_filter('siteorigin_panels_row_style_attributes', 'thim_row_style_attributes', 10, 2);

function remove_post_custom_fields()
{
    remove_meta_box('erm_menu_shortcode', 'erm_menu', 'side');
    remove_meta_box('erm_footer_item', 'erm_menu', 'normal');
}

add_action('add_meta_boxes', 'remove_post_custom_fields');

add_action('init', 'thim_add_excerpts_to_pages');
function thim_add_excerpts_to_pages()
{
    add_post_type_support('page', 'excerpt');
}

//**
//* Funcionalidad para la analitica servisio cabecera y pies de abc
//**
function get_string_between($string, $start, $end)
{
    $string = ' ' . $string;
    $ini = strpos($string, $start);
    if ($ini == 0) {
        return '';
    }
    $ini += strlen($start);
    $len = strpos($string, $end, $ini) - $ini;
    return substr($string, $ini, $len);
}
function getUrlServicio()
{
    $urlServicioCabPie = 'https://www.abc.es/api/headers/skeleton.html?type=abc-multisite-desktop-wp&section=blog&device=desktop';
    $useragent = $_SERVER['HTTP_USER_AGENT'];
    if (preg_match("/mobile/i", $useragent)) {
        $urlServicioCabPie = 'https://www.abc.es/api/headers/skeleton.html?type=abc-multisite-desktop-wp&section=blog&device=mobile';
    } elseif (preg_match("/tablet/i", $useragent)) {
        $urlServicioCabPie = 'https://www.abc.es/api/headers/skeleton.html?type=abc-multisite-desktop-wp&section=blog&device=tablet';
    }
    return $urlServicioCabPie;
}

function setTagging($text)
{
    $slug = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . "://$_SERVER[HTTP_HOST]$_SERVER[REQUEST_URI]";
    global $post;
    $tipoDispositivo = (wp_is_mobile()) ? 'm' : '';


    $seccion = 'tarjeta-oro';
    $subseccion1 = '';
    $titular = 'portadilla';
    $tipoDominio = '1';
    $plataformaContenido = '';
    $tipoContenido = 'portadilla';
    $idNoticia = '';
    $idioma = 'es';
    $edicion = 'nacional';
    $slot = '';
    $sistemaPublicacion = 'wordpress';
    $scrollInfinito = 'false';
    $tipoContenidoA = 'noticia';

    echo '<!-- slug: ' . $slug . '-->';

    switch ($slug) {
        case "http://tarjeta-oro.sevilla.abc.es/":
            $seccion = 'tarjeta-oro';
            $subseccion1 = 'home';
            $titular = 'portadilla';
            $tipoDominio = '1';
            $plataformaContenido = $tipoDispositivo;
            $tipoContenido = 'portadilla';
            $idNoticia = $post->ID;
            $idioma = 'es';
            $edicion = 'nacional';
            $slot = '';
            $sistemaPublicacion = 'wordpress';
            $scrollInfinito = 'false';
            $tipoContenidoA = 'portadilla';
            break;
        case "http://tarjeta-oro.sevilla.abc.es/preguntas-frecuentes/":
            $seccion = 'tarjeta-oro';
            $subseccion1 = 'preguntas-frecuentas';
            $titular = 'portadilla';
            $tipoDominio = '1';
            $plataformaContenido = $tipoDispositivo;
            $tipoContenido = 'portadilla';
            $idNoticia = $post->ID;
            $idioma = 'es';
            $edicion = 'nacional';
            $slot = '';
            $sistemaPublicacion = 'wordpress';
            $scrollInfinito = 'false';
            $tipoContenidoA = 'portadilla';
            break;
        case "http://tarjeta-oro.sevilla.abc.es/contactenos/":
            $seccion = 'tarjeta-oro';
            $subseccion1 = 'contacto';
            $titular = 'portadilla';
            $tipoDominio = '1';
            $plataformaContenido = $tipoDispositivo;
            $tipoContenido = 'portadilla';
            $idNoticia = $post->ID;
            $idioma = 'es';
            $edicion = 'nacional';
            $slot = '';
            $sistemaPublicacion = 'wordpress';
            $scrollInfinito = 'false';
            $tipoContenidoA = 'portadilla';
            break;
    }


    $text = str_replace("'voc_se': ''", "'voc_se': '$seccion'", $text);
    $text = str_replace("'voc_s1': ''", "'voc_s1': '$subseccion1'", $text);
    $text = str_replace("'voc_tn': 'portadilla'", "'voc_tn': '$titular'", $text);
    $text = str_replace("'voc_pr': '1'", "'voc_pr': '$tipoDominio'", $text);
    $text = str_replace("'voc_pl': 'm-responsive'", "'voc_pl': '$plataformaContenido'", $text);
    $text = str_replace("'voc_tc': 'portadilla'", "'voc_tc': '$tipoContenido'", $text);
    $text = str_replace("'idNoticia': ''", "'idNoticia': '$idNoticia'", $text);
    $text = str_replace("'voc_idi': 'es'", "'voc_idi': '$idioma'", $text);
    $text = str_replace("'voc_ed': ''", "'voc_ed': '$edicion'", $text);
    $text = str_replace("'slot': ''", "'slot': '$slot'", $text);
    $text = str_replace("'voc_pu': 'methode'", "'voc_pu': '$sistemaPublicacion'", $text);
    $text = str_replace("'scrollInfinito': ''", "'scrollInfinito': '$scrollInfinito'", $text);
    $text = str_replace("'voc_tcnew': 'portadilla'", "'voc_tcnew': '$tipoContenidoA'", $text);

    return $text;
}

function analyticHeader()
{
    $fullstring = file_get_contents(getUrlServicio(), true);
    $head = get_string_between($fullstring, '<!-- init vocento config -->', '<!-- end vocento config -->');
    $head = str_replace('data-property-id="12ba40949f01152135ce95bd263f72f7d5ecfddd"', 'data-property-id="12ba40949f01152135ce95bd263f72f7d5ecfddd"', $head);
    $head = str_replace('data-legacy-krux="qsba75l5v"', 'data-legacy-krux="qwotbe87w"', $head);
    $head = setTagging($head);
    echo $head;
}
add_action('analytical_header', 'analyticHeader', 10, 0);

function analyticBody()
{
    $fullstring = file_get_contents(getUrlServicio(), true);
    $body = get_string_between($fullstring, '<!-- init trackingBody -->', '<!-- end trackingBody -->');
    $body = str_replace('vocabces,voces', 'vocabcdesevilla,voces', $body);
    echo $body;
}
add_action('analytical_body', 'analyticBody', 10, 0);

function analyticFooter()
{
    $fullstring = file_get_contents(getUrlServicio(), true);
    $footer = get_string_between($fullstring, '<!-- init jsFooter -->', '<!-- end jsFooter -->');
    echo $footer;
}
add_action('analytical_footer', 'analyticFooter', 10, 0);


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
