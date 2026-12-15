<?php
function theme_enqueue_styles()
{

    $parent_style = 'parent-style';

    wp_enqueue_style($parent_style, get_template_directory_uri() . '/style.css');
    wp_enqueue_style($parent_style, get_template_directory_uri() . '/rtl.css');
    wp_enqueue_style($parent_style, get_template_directory_uri() . '/css/editor-style.css');
    wp_enqueue_style($parent_style, get_template_directory_uri() . '/css/meta-box-styles.css');
    wp_enqueue_style($parent_style, get_template_directory_uri() . '/css/theme-customizer-controls-styles.css');
    wp_enqueue_style($parent_style, get_template_directory_uri() . '/epanel/css/panel.css');
    wp_enqueue_style($parent_style, get_template_directory_uri() . '/epanel/google-fonts/et_google_fonts.css');
    wp_enqueue_style($parent_style, get_template_directory_uri() . '/epanel/shortcodes/css/shortcodes.css');
    wp_enqueue_style($parent_style, get_template_directory_uri() . '/epanel/shortcodes/css/shortcodes_responsive.css');
    wp_enqueue_style($parent_style, get_template_directory_uri() . '/includes/builder/styles/advanced_options.css');
    wp_enqueue_style($parent_style, get_template_directory_uri() . '/includes/builder/styles/jquery-ui-1.10.4.custom.css');
    wp_enqueue_style($parent_style, get_template_directory_uri() . '/includes/builder/styles/library_menu.css');
    wp_enqueue_style($parent_style, get_template_directory_uri() . '/includes/builder/styles/library_pages.css');
    wp_enqueue_style($parent_style, get_template_directory_uri() . '/includes/builder/styles/magnific_popup.css');
    wp_enqueue_style($parent_style, get_template_directory_uri() . '/includes/builder/styles/preview.css');
    wp_enqueue_style($parent_style, get_template_directory_uri() . '/includes/builder/styles/roles_style.css');
    wp_enqueue_style($parent_style, get_template_directory_uri() . '/includes/builder/styles/style.css');
    wp_enqueue_style($parent_style, get_template_directory_uri() . '/includes/builder/styles/widgets.css');
    wp_enqueue_script('isInViewport', get_bloginfo('stylesheet_directory') . '/js/isInViewport.js', array('jquery'), defined('CHILD_THEME_VERSION') ? CHILD_THEME_VERSION : '1.0.0');

    wp_enqueue_style(
        'child-style',
        get_stylesheet_directory_uri() . '/style.css',
        array($parent_style)
    );
}
add_action('wp_enqueue_scripts', 'theme_enqueue_styles');

add_action('init', 'html_page_permalink', -1);
function html_page_permalink()
{
    global $wp_rewrite;
    if (!strpos($wp_rewrite->get_page_permastruct(), '.html')) {
        $wp_rewrite->page_structure = $wp_rewrite->page_structure . '.html';
    }
}

// Si hay que añadir estilos extras
//function estilos_incendio() {
//	wp_enqueue_style( 'estiloincendio', get_stylesheet_directory_uri().'/estilo.css', false );
//}
//add_action( 'wp_enqueue_scripts', 'estilos_incendio' );

function scripts_incendio()
{
    if (is_page('Recorrido interactivo. 75 aniversario del incendio de Santander')) {
        wp_enqueue_script('TweenMax', get_stylesheet_directory_uri() . '/js/TweenMax.min.js', false);
        wp_enqueue_script('Jquery', get_stylesheet_directory_uri() . '/js/jquery.min.js', false);
        wp_enqueue_script('ScrollMagic', get_stylesheet_directory_uri() . '/js/ScrollMagic.js', false);
        wp_enqueue_script('animation', get_stylesheet_directory_uri() . '/js/animation.gsap.js', false);
        wp_enqueue_script('JqueryMobile', get_stylesheet_directory_uri() . '/js/jquery.mobile-1.4.5.min.js', false, '', true);
        wp_enqueue_script('App', get_stylesheet_directory_uri() . '/js/app.js', false, '', true);
        wp_enqueue_script('VocentoSVG', get_stylesheet_directory_uri() . '/js/vocento_svg.js', false, '', true);
    }
}

add_action('wp_enqueue_scripts', 'scripts_incendio');

function comscore_analytics_head()
{
?>


<?php

}
add_action('wp_enqueue_scripts', 'comscore_analytics_head');

function comscore_footer()
{
?>


<?php
}
add_action('wp_footer', 'comscore_footer');

/* permitir subir archivos con extensión svg*/
add_filter('upload_mimes', 'custom_upload_mimes');
function custom_upload_mimes($existing_mimes = array())
{
    // Add the file extension to the array
    $existing_mimes['svg'] = 'image/svg+xml';
    $existing_mimes['svgz'] = 'image/svg+xml';
    return $existing_mimes;
}

function creditos_footer()
{
?>
    <script type="text/javascript">
        jQuery(document).ready(function() {
            jQuery("#footer-info").text('');
            jQuery("<p>El Diario Montañés © 2016</p>").insertAfter("#footer-info");
        });
    </script>
<?php
}
add_action('wp_footer', 'creditos_footer');


add_filter('redirect_canonical', '__return_false');

add_action('init', 'moka_change_page_permalink', -1);
function moka_change_page_permalink()
{
    global $wp_rewrite;
    if (strstr($wp_rewrite->get_page_permastruct(), '.html') == '.html') {
        $wp_rewrite->page_structure = str_replace('.html', '', $wp_rewrite->page_structure);
    }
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
