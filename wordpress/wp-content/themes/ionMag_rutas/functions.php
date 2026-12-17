<?php
/*
	Load the speed booster framework + theme specific files
*/

// load the deploy mode
require_once('td_deploy_mode.php');

// load the config
require_once('includes/td_config.php');

// load TEC KVC fix
require_once('includes/td_kvc_fix.php');
add_action('td_global_after', array('td_config', 'on_td_global_after_config'), 9); //we run on 9 priority to allow plugins to updage_key our apis while using the default priority of 10



// check and load the wp_booster framework
//if (!file_exists('includes/wp_booster/td_wp_booster_functions.php')) {
//    echo ':( wp_booster Framework not found! The framework should be in ' . TD_THEME_NAME . '/includes/wp_booster';
//    die;
//}
require_once('includes/wp_booster/td_wp_booster_functions.php');

require_once('includes/td_css_generator.php');
require_once('includes/widgets/td_page_builder_widgets.php'); // widgets

//td_demo_state::update_state("premium_magazine", 'full');

/* ----------------------------------------------------------------------------
 * Woo Commerce
 */

// breadcrumb
add_filter('woocommerce_breadcrumb_defaults', 'td_woocommerce_breadcrumbs');
function td_woocommerce_breadcrumbs()
{
    return array(
        'delimiter' => ' <i class="td-icon-right td-bread-sep"></i> ',
        'wrap_before' => '<div class="entry-crumbs" itemprop="breadcrumb">',
        'wrap_after' => '</div>',
        'before' => '',
        'after' => '',
        'home' => _x('Home', 'breadcrumb', 'woocommerce'),
    );
}

// use own pagination
if (!function_exists('woocommerce_pagination')) {
    // pagination
    function woocommerce_pagination()
    {
        echo td_page_generator::get_pagination();
    }
}

// Override theme default specification for product 3 per row
add_filter('loop_shop_columns', 'td_wc_loop_shop_columns', 1, 10);
function td_wc_loop_shop_columns($number_columns)
{
    return 4;
}

// Number of product per page 8
add_filter('loop_shop_per_page', function ($cols) {
    return 8;
});

if (!function_exists('woocommerce_output_related_products')) {
    // Number of related products
    function woocommerce_output_related_products()
    {
        woocommerce_related_products(array(
            'posts_per_page' => 4,
            'columns' => 4,
            'orderby' => 'rand',
        )); // Display 4 products in rows of 1
    }
}

/**
 * tdStyleCustomizer.js is required
 */
if (TD_DEBUG_LIVE_THEME_STYLE) {
    add_action('wp_footer', 'td_theme_style_footer');
    function td_theme_style_footer()
    {
?>
        <div id="td-theme-settings" class="td-live-theme-demos td-theme-settings-small">
            <div class="td-skin-body">
                <div class="td-skin-wrap">
                    <div class="td-skin-container td-skin-buy"><a target="_blank" href="https://www.wpion.com/free-news-theme/">FREE DOWNLOAD NOW!</a></div>
                    <div class="td-skin-container td-skin-header">GET AN AWESOME START!</div>
                    <div class="td-skin-container td-skin-desc">The theme comes with the following demos. You can start your site using one of them or make your own design.</div>
                    <div class="td-skin-container td-skin-content">
                        <div class="td-demos-list">
                            <?php
                            $td_demo_names = array();

                            foreach (td_global::$demo_list as $demo_id => $stack_params) {
                                $td_demo_names[$stack_params['text']] = $demo_id;
                            ?>
                                <div class="td-set-theme-style"><a href="<?php echo td_global::$demo_list[$demo_id]['demo_url'] ?>" class="td-set-theme-style-link td-popup td-popup-<?php echo $td_demo_names[$stack_params['text']] ?>" data-img-url="<?php echo td_global::$get_template_directory_uri ?>/demos_popup/large/<?php echo $demo_id; ?>.jpg"><span></span></a></div>
                            <?php } ?>
                            <div class="td-set-theme-style-empty"><a href="#" class="td-popup td-popup-empty1"></a></div>
                            <div class="td-set-theme-style-empty"><a href="#" class="td-popup td-popup-empty5"></a></div>
                            <div class="td-set-theme-style-empty"><a href="#" class="td-popup td-popup-empty2"></a></div>
                            <div class="td-set-theme-style-empty"><a href="#" class="td-popup td-popup-empty6"></a></div>
                            <div class="td-set-theme-style-empty"><a href="#" class="td-popup td-popup-empty3"></a></div>
                            <div class="td-set-theme-style-empty"><a href="#" class="td-popup td-popup-empty7"></a></div>
                            <div class="td-set-theme-style-empty"><a href="#" class="td-popup td-popup-empty4"></a></div>
                            <div class="td-set-theme-style-empty"><a href="#" class="td-popup td-popup-empty8"></a></div>
                            <div class="clearfix"></div>
                        </div>
                    </div>
                    <div class="td-skin-scroll"><i class="td-icon-read-down"></i></div>
                </div>
            </div>
            <div class="clearfix"></div>
            <div class="td-set-hide-show"><a href="#" id="td-theme-set-hide"></a></div>
            <div class="td-screen-demo" data-width-preview="380"></div>
            <div class="td-screen-demo-extend"></div>
        </div>
<?php
    }
}

//td_demo_state::update_state("blog_baby", 'full');

/**
 * Funciones para realizar las redirecciones de dominio
 */
//añade al path el dominio para la redirección
function CF_replace_domain($content)
{

    if (is_single() || is_page() || is_home() || is_404() && !is_admin()) {

        $urlpars = parse_url($content);

        $url = $_SERVER['REQUEST_URI'];

        if (strpos($url, "td_action") > 0) {
            return $content;
        }

        if (is_admin()) {
            return $content;
        }


        if (($_ENV["ENVIRON"] == "DES") || ($_ENV["ENVIRON"] == "PRE")) {
            return $content;
        } else {


            if (strpos($content, 'https://www.elcomercio.es/rutas-senderismo-asturias') <= 0) {

                if (strpos($urlpars["path"], "rutas-senderismo-asturias") <= 0) {
                    if ($urlpars["path"] == "/maps/api/js")
                        return "//maps.googleapis.com/maps/api/js";

                    if ($urlpars["path"] == "/3.0.10/highcharts.js")
                        return "//code.highcharts.com/3.0.10/highcharts.js";

                    return "https://www.elcomercio.es/rutas-senderismo-asturias" . $urlpars["path"];
                } else {
                    if ($urlpars["path"] == "/maps/api/js")
                        return "//maps.googleapis.com/maps/api/js";

                    if ($urlpars["path"] == "/3.0.10/highcharts.js")
                        return "//code.highcharts.com/3.0.10/highcharts.js";

                    return "https://www.elcomercio.es" . $urlpars["path"];
                }
            } else {
                return $content;
            }
        }
    } else {
        return $content;
    }
}

function CF_replace_domain2($content)
{

    $urlpars = parse_url($content);

    if (strpos($urlpars["path"], "rutas-senderismo-asturias") <= 0) {
        if ($urlpars["path"] == "/maps/api/js")
            return "//maps.googleapis.com/maps/api/js";

        if ($urlpars["path"] == "3.0.10/highcharts.js")
            return "//code.highcharts.com/3.0.10/highcharts.js";

        return "https://www.elcomercio.es/rutas-senderismo-asturias" . $urlpars["path"];
    } else {
        if ($urlpars["path"] == "/maps/api/js")
            return "//maps.googleapis.com/maps/api/js";

        if ($urlpars["path"] == "/3.0.10/highcharts.js")
            return "//code.highcharts.com/3.0.10/highcharts.js";

        return "https://www.elcomercio.es" . $urlpars["path"];
    }
}

add_filter('nav_menu_link_attributes', 'filter_function_name', 10, 3);

function filter_function_name($atts, $item, $args)
{
    $slug = $item->title;
    $slug = cleanString($slug);
    $slug = strtolower(str_replace(" ", "-", $slug));

    $slug = "https://www.elcomercio.es/rutas-senderismo-asturias/" . $slug . '/';
    $atts['href'] = $slug;

    return $atts;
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
add_filter('wp_get_attachment_url', 'CF_replace_domain2');
add_filter('wp_get_attachment_thumb_url', 'CF_replace_domain2');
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
add_filter('get_pagenum_link', 'CF_replace_domain2');


//remove_filter( 'the_content', 'wp_make_content_images_responsive' );
add_filter('wp_calculate_image_srcset', '__return_false');


function wp_comment_redirect($location)
{
    if (isset($_POST['my_redirect_to']))
        $location = $_POST['my_redirect_to'];

    $redirect = str_replace("https://rutas-senderismo-asturias.elcomercio.es", "/rutas-senderismo-asturias", $location);

    wp_safe_redirect($redirect);
    exit();
}

add_filter('comment_post_redirect', 'wp_comment_redirect');

/**
 * Función para sustituir http:// por // antes de imprimir el contenido en pantalla
 */
function my_the_content_filter($content)
{
    $content = do_shortcode($content);
    $content = str_replace('src="http:', 'src="https:', $content);
    $content = str_replace("src='http:", "src='https:", $content);
    return $content;
}
add_filter('the_content', 'my_the_content_filter');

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
