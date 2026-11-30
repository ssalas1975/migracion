<?php

/**
 * ColorMag Child functions related to defining constants, adding files and WordPress core functionality.
 *
 * Defining some constants, loading all the required files and Adding some core functionality.
 * @uses add_theme_support() To add support for post thumbnails and automatic feed links.
 * @uses register_nav_menu() To add support for navigation menu.
 * @uses set_post_thumbnail_size() To set a custom post thumbnail size.
 *
 * @package ThemeGrill-Child
 * @subpackage ColorMag-Child
 * @since ColorMag 1.0
 */
add_action('wp_enqueue_scripts', 'my_theme_enqueue_styles');
function my_theme_enqueue_styles()
{
    wp_enqueue_style('parent-style', get_template_directory_uri() . '/style.css');
}

function colormag_footer_copyright()
{
    $site_link = '<a href="' . esc_url(home_url('/')) . '" title="' . esc_attr(get_bloginfo('name', 'display')) . '" ><span>' . get_bloginfo('name', 'display') . '</span></a>';

    $wp_link = '<a href="http://wordpress.org" target="_blank" title="' . esc_attr__('WordPress', 'colormag') . '"><span>' . __('WordPress', 'colormag') . '</span></a>';

    $tg_link =  '<a href="http://themegrill.com/themes/colormag" target="_blank" title="' . esc_attr__('ThemeGrill', 'colormag') . '" rel="designer"><span>' . __('ThemeGrill', 'colormag') . '</span></a>';

    $copy_enclase = '<p style="font-size:10px;">' . date('Y') . ' © Ideal Comunicación Digital SL Unipersonal</p><p style="font-size:10px;">Registro Mercantil de Granada, Tomo 924, Libro 0, Folio 64, Sección 8, Hoja GR17840, Inscripción 1ª C.I.F.: B18553883 Domicilio social en C/ Huelva 2, Polígono de ASEGRA 18210 Almuñécar (Granada) Correo electrónico de contacto: <a href="mailto:idealdigital@ideal.es">idealdigital@ideal.es</a> Copyright © Ideal Comunicación Digital S.L.U., Granada, 2008. Incluye contenidos de la empresa citada, del diario IDEAL editado por Corporación de Medios de Andalucía y en su caso, de otras empresas del grupo de la empresa o de terceros.</p>';

    $default_footer_value = sprintf(__('Copyright &copy; %1$s %2$s. All rights reserved.', 'colormag'), date('Y'), $site_link) . '<br>' . sprintf(__('Theme: %1$s by %2$s.', 'colormag'), 'ColorMag', $tg_link) . ' ' . sprintf(__('Powered by %s.', 'colormag'), $wp_link);

    $colormag_footer_copyright = '<div class="copyright">' . $copy_enclase . '</div>';
    echo $colormag_footer_copyright;
}

// add_action('admin_init', function () {
//     // Redirect any user trying to access comments page
//     global $pagenow;

//     if ($pagenow === 'edit-comments.php') {
//         wp_redirect(admin_url());
//         exit;
//     }

//     // Remove comments metabox from dashboard
//     remove_meta_box('dashboard_recent_comments', 'dashboard', 'normal');

//     // Disable support for comments and trackbacks in post types
//     foreach (get_post_types() as $post_type) {
//         if (post_type_supports($post_type, 'comments')) {
//             remove_post_type_support($post_type, 'comments');
//             remove_post_type_support($post_type, 'trackbacks');
//         }
//     }
// });

// // Close comments on the front-end
// add_filter('comments_open', '__return_false', 20, 2);
// add_filter('pings_open', '__return_false', 20, 2);

// // Hide existing comments
// add_filter('comments_array', '__return_empty_array', 10, 2);

// // Remove comments page in menu
// add_action('admin_menu', function () {
//     remove_menu_page('edit-comments.php');
// });

// // Remove comments links from admin bar
// add_action('init', function () {
//     if (is_admin_bar_showing()) {
//         remove_action('admin_bar_menu', 'wp_admin_bar_comments_menu', 60);
//     }
// });
