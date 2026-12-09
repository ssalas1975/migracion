<?php if (!defined('ABSPATH')) {
    die('Direct access forbidden.');
}

/**
 * Load framework
 */
require_once(trailingslashit(get_template_directory()) . '/inc/init.php');


/**
 * Setup Yellow Pencil Pro
 */
define('YP_THEME_MODE', "true");

require_once(__DIR__ . '/metabox.php');



function CF_replace_domain($content)
{
    if (!is_admin()) {
        $urlpars = parse_url($content);
        if (($_ENV["ENVIRON"] == "DES") || ($_ENV["ENVIRON"] == "PRE")) {
            if (strrpos($content, "pre-kioskoymas.abc.es") > 0) {
                return "/aniversario" . $urlpars["path"];
            }
        } else {
            if (strrpos($content, 'kioskoymas.abc.es') > 0) {
                return "/aniversario" . $urlpars["path"];
            }
        }

        if (strrpos($content, ".jpg") > 0) {
            return "/aniversario" . $urlpars["path"];
        } elseif (strrpos($content, ".png") > 0) {
            return "/aniversario" . $urlpars["path"];
        } elseif (strrpos($content, ".gif") > 0) {
            return "/aniversario" . $urlpars["path"];
        } else {
            return $content;
        }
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
