<?php

add_action('wp_enqueue_scripts', 'my_theme_enqueue_styles');
function my_theme_enqueue_styles()
{
	wp_enqueue_style('parent-style', get_template_directory_uri() . '/style.css');
}





//añade al path el dominio para la redirección
function CF_replace_domain($content)
{
	if (is_single() || is_page() || !is_admin()) {
		$urlpars = parse_url($content);

		if (strpos($content, 'www.elcomercio.es/carrerasasturias') <= 0) {

			if (strpos($urlpars["path"], "carrerasasturias") <= 0) {
				if ($urlpars["path"] == "/maps/api/js")
					return "//maps.googleapis.com/maps/api/js";

				if ($urlpars["path"] == "/3.0.10/highcharts.js")
					return "//code.highcharts.com/3.0.10/highcharts.js";

				return "http://www.elcomercio.es/carrerasasturias" . $urlpars["path"];
			} else {
				if ($urlpars["path"] == "/maps/api/js")
					return "//maps.googleapis.com/maps/api/js";

				if ($urlpars["path"] == "/3.0.10/highcharts.js")
					return "//code.highcharts.com/3.0.10/highcharts.js";

				return "http://www.elcomercio.es" . $urlpars["path"];
			}
		} else {
			return $content;
		}
	} else {
		return $content;
	}
}

function CF_replace_domain2($content)
{

	$urlpars = parse_url($content);

	if (strpos($urlpars["path"], "carrerasasturias") <= 0) {
		if ($urlpars["path"] == "/maps/api/js")
			return "//maps.googleapis.com/maps/api/js";

		if ($urlpars["path"] == "3.0.10/highcharts.js")
			return "//code.highcharts.com/3.0.10/highcharts.js";

		return "http://www.elcomercio.es/carrerasasturias" . $urlpars["path"];
	} else {
		if ($urlpars["path"] == "/maps/api/js")
			return "//maps.googleapis.com/maps/api/js";

		if ($urlpars["path"] == "/3.0.10/highcharts.js")
			return "//code.highcharts.com/3.0.10/highcharts.js";

		return "http://www.elcomercio.es" . $urlpars["path"];
	}
}

//add_filter('script_uri', 'CF_replace_domain');
//add_filter('stylesheet_uri', 'CF_replace_domain');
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
//add_filter('plugins_url', 'CF_replace_domain');
add_filter('bloginfo_rss', 'CF_replace_domain');
add_filter('home_url', 'CF_replace_domain');
//add_filter('script_loader_src', 'CF_replace_domain');
//add_filter('style_loader_src', 'CF_replace_domain');
//add_filter('stylesheet_directory_uri', 'CF_replace_domain');
add_filter('site_url', 'CF_replace_domain');
add_filter('template_directory_uri', 'CF_replace_domain');
add_filter('esc_url', 'CF_replace_domain');
add_filter('vcbc_video_host', 'cambiaURLBrightcove');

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
